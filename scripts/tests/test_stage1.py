#!/usr/bin/env python3
"""Regression checks against disposable fixtures; never deploys to a real site."""
import hashlib
import os
from pathlib import Path
import shutil
import subprocess
import tarfile
import tempfile
import unittest

ROOT = Path(__file__).resolve().parents[2]


def hashes(root):
    return {
        p.relative_to(root).as_posix(): hashlib.sha256(p.read_bytes()).hexdigest()
        for p in sorted(root.rglob('*')) if p.is_file() and not p.is_symlink()
    }


class DeploymentTests(unittest.TestCase):
    def setUp(self):
        self.temporary = tempfile.TemporaryDirectory(prefix='concepcion-stage1-test-')
        self.base = Path(self.temporary.name)
        self.repo = self.base / 'repo'
        self.site = self.base / 'site'
        scripts = self.repo / 'scripts/cpanel'
        scripts.mkdir(parents=True)
        for name in ['deploy.sh', 'package-code.sh', 'package-full-deploy.sh', 'validate-code.php']:
            shutil.copyfile(ROOT / 'scripts/cpanel' / name, scripts / name)
        self.source = self.repo / 'wp-content/themes/sitio-cero'
        self.target = self.site / 'wp-content/themes/sitio-cero'
        self.mu = self.site / 'wp-content/mu-plugins'
        self.write(self.source / 'style.css', '/* Theme Name: Test */\n')
        self.write(self.source / 'functions.php', '<?php\n// Syntax-safe fixture.\n')
        self.write(self.source / 'assets/main.js', 'window.fixture = 2;\n')
        self.write(self.repo / 'wp-content/mu-plugins/cpt-menu-alpha-order.php', '<?php\n// Owned fixture.\n')
        self.write(self.repo / 'wp-content/mu-plugins/sitio-cero-content.php', '<?php\n// Content loader fixture.\n')
        self.write(self.repo / 'wp-content/mu-plugins/sitio-cero-content/model/post-types.php', '<?php\n// Content model fixture.\n')
        self.write(self.repo / 'wp-content/mu-plugins/sitio-cero-content/config/fields.json', '{"modules":["model/post-types"],"handlers":{},"metadata":{}}\n')
        self.write(self.site / 'wp-load.php', '<?php\n')
        self.write(self.site / 'wp-includes/version.php', "<?php\n$wp_version = '6.9.1';\n")
        self.write(self.site / 'wp-config.php', 'configuration must stay unchanged\n')
        self.write(self.site / '.htaccess', 'server rules must stay unchanged\n')
        self.write(self.site / 'database.sql', 'existing data must stay unchanged\n')
        self.write(self.site / 'wp-content/uploads/retained.jpg', 'media must stay unchanged\n')
        self.write(self.target / 'functions.php', '<?php\n// Previous code.\n')
        self.write(self.target / 'site-only.css', '/* Existing customization */\n')
        self.write(self.mu / 'cpt-menu-alpha-order.php', '<?php\n// Previous owned plugin.\n')
        self.write(self.mu / 'sitio-cero-content.php', '<?php\n// Previous content loader.\n')
        self.write(self.mu / 'sitio-cero-content/model/post-types.php', '<?php\n// Previous model.\n')
        self.write(self.mu / 'sitio-cero-content/config/fields.json', '{"previous":true}\n')
        self.write(self.mu / 'third-party.php', '<?php\n// Preserve other plugin.\n')

    def tearDown(self):
        self.temporary.cleanup()

    @staticmethod
    def write(path, text):
        path.parent.mkdir(parents=True, exist_ok=True)
        path.write_text(text)

    def deploy(self, *args, success=True, **overrides):
        env = dict(os.environ)
        env.update(DEPLOYPATH=str(self.site), FULL_DEPLOY_PACKAGE='', IMPORT_DB_ON_DEPLOY='0')
        env.pop('DEPLOY_BACKUP_ROOT', None)
        env.update(overrides)
        result = subprocess.run(['/bin/bash', str(self.repo / 'scripts/cpanel/deploy.sh'), *args], env=env, capture_output=True, text=True)
        self.assertEqual(result.returncode == 0, success, result.stdout + result.stderr)
        return result

    def test_preserves_database_core_configuration_uploads_and_other_plugins(self):
        before = hashes(self.site)
        self.deploy()
        after = hashes(self.site)
        for name, value in before.items():
            if name not in ['wp-content/themes/sitio-cero/functions.php', 'wp-content/mu-plugins/cpt-menu-alpha-order.php', 'wp-content/mu-plugins/sitio-cero-content.php'] and not name.startswith('wp-content/mu-plugins/sitio-cero-content/'):
                self.assertEqual(after[name], value, name)

    def test_publishes_exact_owned_source(self):
        self.deploy()
        for name, value in hashes(self.source).items():
            self.assertEqual(hashes(self.target)[name], value)

    def test_dry_run_changes_nothing(self):
        before = hashes(self.base)
        self.deploy('--dry-run')
        self.assertEqual(hashes(self.base), before)
        self.assertFalse((self.repo / '.private').exists())

    def test_rejects_full_snapshot_without_changes(self):
        before = hashes(self.base)
        self.deploy(success=False, FULL_DEPLOY_PACKAGE='old-full-snapshot.tar.gz')
        self.assertEqual(hashes(self.base), before)

    def test_rejects_database_import_without_changes(self):
        before = hashes(self.base)
        self.deploy(success=False, IMPORT_DB_ON_DEPLOY='1')
        self.assertEqual(hashes(self.base), before)

    def test_rejects_non_wordpress_destination(self):
        other = self.base / 'other'
        other.mkdir()
        self.deploy(success=False, DEPLOYPATH=str(other))
        self.assertEqual(list(other.iterdir()), [])

    def test_rejects_root_destination(self):
        self.deploy(success=False, DEPLOYPATH='/')

    def test_rejects_relative_destination(self):
        self.deploy(success=False, DEPLOYPATH='relative/path')

    def test_rejects_bad_php_before_writing(self):
        self.write(self.source / 'functions.php', '<?php function broken( {\n')
        before = hashes(self.site)
        self.deploy(success=False)
        self.assertEqual(hashes(self.site), before)
        self.assertFalse((self.repo / '.private').exists())

    def test_missing_owned_plugin_does_not_partially_publish_theme(self):
        (self.repo / 'wp-content/mu-plugins/cpt-menu-alpha-order.php').unlink()
        before = hashes(self.site)
        self.deploy(success=False)
        self.assertEqual(hashes(self.site), before)

    def test_rejects_source_symlink(self):
        (self.source / 'outside.txt').symlink_to(self.site / 'wp-config.php')
        before = hashes(self.site)
        self.deploy(success=False)
        self.assertEqual(hashes(self.site), before)

    def test_rejects_destination_plugin_symlink(self):
        target = self.mu / 'cpt-menu-alpha-order.php'
        target.unlink()
        target.symlink_to(self.site / 'wp-config.php')
        before = hashes(self.site)
        self.deploy(success=False)
        self.assertEqual(hashes(self.site), before)

    def test_rejects_public_recovery_directory_before_writing(self):
        before = hashes(self.site)
        public = self.site / 'recovery'
        self.deploy(success=False, DEPLOY_BACKUP_ROOT=str(public))
        self.assertEqual(hashes(self.site), before)
        self.assertFalse(public.exists())

    def test_rejects_recovery_symlink_into_public_site(self):
        linked = self.base / 'linked-public'
        linked.symlink_to(self.site, target_is_directory=True)
        before = hashes(self.site)
        self.deploy(success=False, DEPLOY_BACKUP_ROOT=str(linked / 'new-copy'))
        self.assertEqual(hashes(self.site), before)
        self.assertFalse((self.site / 'new-copy').exists())

    def test_code_backup_restores_previous_owned_files(self):
        before = hashes(self.site)
        self.deploy()
        archive = next((self.repo / '.private/deploy-backups').glob('*/code-before.tar.gz'))
        shutil.move(str(self.target), str(self.base / 'published-theme'))
        (self.mu / 'cpt-menu-alpha-order.php').unlink()
        with tarfile.open(archive) as source:
            source.extractall(self.site, filter='data')
        self.assertEqual(hashes(self.site), before)
        self.assertEqual(archive.stat().st_mode & 0o777, 0o600)

    def test_repeated_publish_is_idempotent(self):
        self.deploy()
        before = hashes(self.site)
        self.deploy()
        self.assertEqual(hashes(self.site), before)

    def test_new_public_code_is_readable(self):
        self.deploy()
        self.assertEqual((self.target / 'assets').stat().st_mode & 0o777, 0o755)
        self.assertEqual((self.target / 'assets/main.js').stat().st_mode & 0o777, 0o644)

    def test_does_not_publish_unowned_mu_plugins(self):
        self.write(self.repo / 'wp-content/mu-plugins/not-owned.php', '<?php\n')
        self.deploy()
        self.assertFalse((self.mu / 'not-owned.php').exists())

    def test_content_model_is_published_exactly(self):
        self.deploy()
        source = self.repo / 'wp-content/mu-plugins/sitio-cero-content'
        self.assertEqual(hashes(source), hashes(self.mu / 'sitio-cero-content'))

    def test_destination_only_content_model_file_is_preserved(self):
        self.write(self.mu / 'sitio-cero-content/local-only.php', '<?php // Local customization\n')
        before = (self.mu / 'sitio-cero-content/local-only.php').read_bytes()
        self.deploy()
        self.assertEqual(before, (self.mu / 'sitio-cero-content/local-only.php').read_bytes())

    def test_missing_content_module_prevents_partial_publication(self):
        (self.repo / 'wp-content/mu-plugins/sitio-cero-content/model/post-types.php').unlink()
        before = hashes(self.site)
        self.deploy(success=False)
        self.assertEqual(before, hashes(self.site))

    def test_invalid_content_manifest_prevents_partial_publication(self):
        self.write(self.repo / 'wp-content/mu-plugins/sitio-cero-content/config/fields.json', '{ invalid JSON')
        before = hashes(self.site)
        self.deploy(success=False)
        self.assertEqual(before, hashes(self.site))

    def test_content_manifest_rejects_path_traversal(self):
        self.write(self.repo / 'wp-content/mu-plugins/sitio-cero-content/config/fields.json', '{"modules":["../../wp-config"],"handlers":{},"metadata":{}}')
        before = hashes(self.site)
        self.deploy(success=False)
        self.assertEqual(before, hashes(self.site))

    def test_unsupported_wordpress_prevents_partial_publication(self):
        self.write(self.site / 'wp-includes/version.php', "<?php $wp_version = '6.3.5';\n")
        before = hashes(self.site)
        self.deploy(success=False)
        self.assertEqual(before, hashes(self.site))

    def test_unverifiable_wordpress_prevents_partial_publication(self):
        self.write(self.site / 'wp-includes/version.php', '<?php // Version unavailable\n')
        before = hashes(self.site)
        self.deploy(success=False)
        self.assertEqual(before, hashes(self.site))

    def test_rejects_source_content_model_symlink(self):
        (self.repo / 'wp-content/mu-plugins/sitio-cero-content/model/linked.php').symlink_to(self.site / 'wp-config.php')
        before = hashes(self.site)
        self.deploy(success=False)
        self.assertEqual(before, hashes(self.site))

    def test_rejects_destination_content_model_symlink(self):
        (self.mu / 'sitio-cero-content/model/linked.php').symlink_to(self.site / 'wp-config.php')
        before = hashes(self.site)
        self.deploy(success=False)
        self.assertEqual(before, hashes(self.site))

    def package(self, script):
        output = self.base / 'packages'
        env = dict(os.environ, OUTPUT_DIR=str(output))
        result = subprocess.run(['/bin/bash', str(self.repo / 'scripts/cpanel' / script)], env=env, capture_output=True, text=True)
        self.assertEqual(result.returncode, 0, result.stdout + result.stderr)
        archive = sorted(output.rglob('*.tar.gz'))[-1]
        with tarfile.open(archive) as source:
            names = source.getnames()
        self.assertTrue(names)
        self.assertTrue(all(name.startswith('wp-content/themes/sitio-cero') or name in ['wp-content/mu-plugins/cpt-menu-alpha-order.php', 'wp-content/mu-plugins/sitio-cero-content.php', 'wp-content/mu-plugins/sitio-cero-content'] or name.startswith('wp-content/mu-plugins/sitio-cero-content/') for name in names))
        self.assertFalse(any(name.endswith(('.sql', '.env', 'wp-config.php')) for name in names))
        return archive

    def test_package_contains_only_project_code(self):
        self.package('package-code.sh')

    def test_legacy_packaging_also_excludes_database_and_configuration(self):
        self.package('package-full-deploy.sh')

    def test_repeated_packaging_keeps_both_artifacts(self):
        first = self.package('package-code.sh')
        before = hashlib.sha256(first.read_bytes()).hexdigest()
        self.package('package-code.sh')
        self.assertEqual(len(list((self.base / 'packages').rglob('*.tar.gz'))), 2)
        self.assertEqual(hashlib.sha256(first.read_bytes()).hexdigest(), before)


if __name__ == '__main__':
    unittest.main(verbosity=2)
