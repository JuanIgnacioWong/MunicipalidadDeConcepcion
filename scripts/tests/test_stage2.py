#!/usr/bin/env python3
"""Recover a snapshot into an isolated Docker stack and test the stage-2 candidate."""
import argparse
import datetime
import hashlib
import importlib.util
import json
import os
from pathlib import Path
import re
import secrets
import subprocess
import tempfile
import time
from html.parser import HTMLParser
from urllib.parse import urlencode

ROOT = Path(__file__).resolve().parents[2]


class PresentationParser(HTMLParser):
    """Compare structure/text while decoding WordPress's randomized email entities."""
    def __init__(self):
        super().__init__(convert_charrefs=True)
        self.events = []

    def handle_starttag(self, tag, attrs):
        self.events.append(('start', tag, tuple(sorted(attrs))))

    def handle_startendtag(self, tag, attrs):
        self.events.append(('single', tag, tuple(sorted(attrs))))

    def handle_endtag(self, tag):
        self.events.append(('end', tag))

    def handle_data(self, data):
        text = re.sub(r'\s+', ' ', data).strip()
        if text:
            self.events.append(('text', text))


def normalized_presentation(body):
    parser = PresentationParser()
    parser.feed(body)
    parser.close()
    return parser.events


def main():
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument('--isolated', action='store_true', required=True)
    parser.add_argument('--snapshot', type=Path, required=True)
    parser.add_argument('--theme', type=Path, required=True)
    args = parser.parse_args()
    snapshot = args.snapshot.resolve()
    theme = args.theme.resolve()
    if not snapshot.is_relative_to(ROOT / '.private') or not (snapshot / 'runtime-helper.py').is_file():
        raise ValueError('Use the private stage-2 snapshot for this checkout.')
    if not (theme / 'inc/content-integrity.php').is_file():
        raise ValueError('The candidate theme is incomplete.')
    os.umask(0o077)
    spec = importlib.util.spec_from_file_location('stage2_runtime', snapshot / 'runtime-helper.py')
    m = importlib.util.module_from_spec(spec)
    spec.loader.exec_module(m)
    m.DEST, m.KEY, m.ROOT = snapshot, snapshot / 'recovery.key', ROOT
    original_runtime = json.loads((snapshot / 'runtime-before.private.json').read_text())
    original_database = json.loads((snapshot / 'database-before.private.json').read_text())
    original_files = json.loads((snapshot / 'wordpress-files-before.private.json').read_text())
    source_before = m.database_state(m.DB)
    source_ids = {name: m.inspect(name)['Id'] for name in [m.WP, m.DB]}
    stamp = datetime.datetime.now(datetime.timezone.utc).strftime('%Y%m%d%H%M%S')
    network = 'concepcion-stage2-' + stamp
    db, wp = network + '-db', network + '-wp'
    started = []
    network_created = False
    results = {'status': 'running', 'scope': 'disposable isolated stack only'}
    candidate_hashes = {str(p.relative_to(theme)): hashlib.sha256(p.read_bytes()).hexdigest() for p in theme.rglob('*') if p.is_file()}
    results['candidate_sha256'] = candidate_hashes

    def record(name, value):
        results[name] = value
        (snapshot / 'integration-result.json').write_text(json.dumps(results, indent=2) + '\n')

    def request(path, method='GET', data=None, cookie=''):
        php = r'''$in=json_decode(stream_get_contents(STDIN),true);$headers="Host: localhost:8080\r\n";if($in['cookie']){$headers.='Cookie: '.$in['cookie']."\r\n";}$headers.="Content-Type: application/x-www-form-urlencoded\r\n";$ctx=stream_context_create(['http'=>['method'=>$in['method'],'header'=>$headers,'content'=>$in['data'],'ignore_errors'=>true,'follow_location'=>0,'timeout'=>30]]);$body=@file_get_contents('http://127.0.0.1'.$in['path'],false,$ctx);$response=$http_response_header??[];preg_match('/\s(\d{3})\s/',$response[0]??'',$m);echo json_encode(['status'=>(int)($m[1]??0),'body'=>(string)$body],JSON_THROW_ON_ERROR);'''
        return json.loads(m.docker('exec', '-i', wp, 'php', '-r', php, input=json.dumps({'path': path, 'method': method, 'data': urlencode(data or {}), 'cookie': cookie}).encode()))

    try:
        m.docker('network', 'create', '--internal', network)
        network_created = True
        db_env = m.environment(original_runtime['database'])
        env = dict(os.environ, MYSQL_ROOT_PASSWORD=secrets.token_hex(24), MYSQL_DATABASE=db_env['MYSQL_DATABASE'], MYSQL_USER=db_env['MYSQL_USER'], MYSQL_PASSWORD=db_env['MYSQL_PASSWORD'])
        m.docker('run', '-d', '--name', db, '--network', network, '--tmpfs', '/var/lib/mysql:rw,nosuid,size=512m', '-e', 'MYSQL_ROOT_PASSWORD', '-e', 'MYSQL_DATABASE', '-e', 'MYSQL_USER', '-e', 'MYSQL_PASSWORD', original_runtime['database']['Image'], env=env)
        started.append(db)
        m.wait_mysql(db)
        with tempfile.TemporaryFile() as temporary:
            m.decrypt_stream(snapshot / 'database-before.sql.enc', temporary)
            temporary.seek(0)
            command = 'MYSQL_PWD="$MYSQL_ROOT_PASSWORD" exec mysql -uroot'
            r = subprocess.run(['docker', 'exec', '-i', db, 'sh', '-c', command], stdin=temporary, capture_output=True)
            if r.returncode:
                raise RuntimeError('Snapshot database recovery failed.')
        if m.database_state(db) != original_database:
            raise RuntimeError('Snapshot table counts/checksums do not match.')
        record('restored_database_tables', len(original_database['rows']))
        wp_env = {key: value for key, value in m.environment(original_runtime['wordpress']).items() if key.startswith('WORDPRESS_')}
        wp_env['WORDPRESS_DB_HOST'] = db + ':3306'
        wp_env['SITIO_CERO_TEST_ENVIRONMENT'] = 'isolated'
        env.update(wp_env)
        command = ['run', '-d', '--name', wp, '--network', network]
        for key in sorted(wp_env):
            command += ['-e', key]
        command += ['--entrypoint', 'sleep', original_runtime['wordpress']['Image'], '1800']
        m.docker(*command, env=env)
        started.append(wp)
        with tempfile.TemporaryFile() as temporary:
            m.decrypt_stream(snapshot / 'wordpress-before.tar.gz.enc', temporary)
            temporary.seek(0)
            r = subprocess.run(['docker', 'exec', '-i', wp, 'tar', '-C', '/var/www/html', '-xzf', '-'], stdin=temporary, capture_output=True)
            if r.returncode:
                raise RuntimeError('WordPress file recovery failed.')
        if m.filesystem_state(wp) != original_files:
            raise RuntimeError('Restored WordPress file hashes do not match.')
        record('restored_wordpress_files', len(original_files))
        m.docker('exec', '-d', wp, 'apache2-foreground')
        m.ready_http(wp)
        baseline_runtime = m.runtime_checks(wp)
        paths = baseline_runtime['urls']
        baseline_http = m.http_checks(wp, paths)
        if any(row['status'] != 200 for row in baseline_http):
            raise RuntimeError('A baseline route failed before loading the candidate.')
        baseline_bodies = {path: request(path) for path in paths if path in ['/', '/?s=concepcion'] or not path.startswith('/wp-')}
        content_plugins = theme.parents[1] / 'mu-plugins'
        if (content_plugins / 'sitio-cero-content.php').is_file():
            m.docker('cp', str(content_plugins), wp + ':/var/www/html/wp-content/')
        m.docker('cp', str(theme) + '/.', wp + ':/var/www/html/wp-content/themes/sitio-cero/')
        m.docker('cp', str(ROOT / 'scripts/tests/stage2-integration.php'), wp + ':/tmp/stage2-integration.php')
        m.docker('exec', wp, 'touch', '/tmp/concepcion-stage2-isolated.marker')
        m.docker('exec', wp, 'apache2ctl', '-k', 'graceful')
        time.sleep(2)
        m.ready_http(wp)
        candidate_http = m.http_checks(wp, paths)
        record('public_routes', candidate_http)
        if any(row['status'] != 200 or row['fatal'] for row in candidate_http):
            raise RuntimeError('A candidate route failed.')
        presentation = []
        for path, before in baseline_bodies.items():
            after = request(path)
            same = before['status'] == after['status'] and normalized_presentation(before['body']) == normalized_presentation(after['body'])
            presentation.append({'path': path, 'same_normalized_html': same})
            if not same:
                name = re.sub(r'[^a-zA-Z0-9_-]', '_', path).strip('_') or 'home'
                (snapshot / (name + '-before.private.html')).write_text(before['body'])
                (snapshot / (name + '-after.private.html')).write_text(after['body'])
        record('presentation_comparison', presentation)
        if not all(row['same_normalized_html'] for row in presentation):
            raise RuntimeError('Existing public presentation changed unexpectedly.')
        after_runtime = m.runtime_checks(wp)
        admin_paths = ['/wp-admin/', '/wp-admin/edit.php?post_type=noticia', '/wp-admin/tools.php?page=sitio-cero-content-setup']
        admin = m.http_checks(wp, admin_paths, after_runtime['cookie'])
        record('authenticated_admin', admin)
        if any(row['status'] != 200 or row['fatal'] for row in admin):
            raise RuntimeError('Authenticated administration failed.')
        metas = m.meta_checks(wp)
        record('meta_box_rendering', metas)
        if not all(row['rendered'] and row['nonce'] for row in metas):
            raise RuntimeError('A meta box failed to render.')
        before_invalid = m.database_state(db)
        anonymous = request('/wp-admin/admin-post.php', 'POST', {'action': 'sitio_cero_content_setup', 'operation': 'topbar'})
        invalid_nonce = request('/wp-admin/admin-post.php', 'POST', {'action': 'sitio_cero_content_setup', 'operation': 'topbar', '_wpnonce': 'invalid'}, after_runtime['cookie'])
        unknown = request('/wp-admin/admin-post.php', 'POST', {'action': 'sitio_cero_content_setup', 'operation': 'unknown'}, after_runtime['cookie'])
        record('http_authorization', {'anonymous_status': anonymous['status'], 'invalid_nonce_status': invalid_nonce['status'], 'unknown_operation_status': unknown['status']})
        if any(row['status'] < 400 for row in [anonymous, invalid_nonce, unknown]):
            raise RuntimeError('An invalid administrative request was accepted.')
        after_invalid = m.database_state(db)
        if any(before_invalid['checksums'][table] != after_invalid['checksums'][table] for table in before_invalid['checksums'] if table != 'wp_options'):
            raise RuntimeError('Invalid administrative requests changed data.')
        form_page = request('/wp-admin/tools.php?page=sitio-cero-content-setup', cookie=after_runtime['cookie'])
        valid_payload = None
        for form in re.findall(r'<form\b[^>]*>(.*?)</form>', form_page['body'], re.S):
            fields = dict(re.findall(r'<input\b[^>]*name="([^"]+)"[^>]*value="([^"]*)"', form))
            if fields.get('action') == 'sitio_cero_content_setup' and fields.get('operation') == 'topbar':
                valid_payload = fields
                break
        if not valid_payload or '_wpnonce' not in valid_payload:
            raise RuntimeError('The real administrative form is incomplete.')
        valid = request('/wp-admin/admin-post.php', 'POST', valid_payload, after_runtime['cookie'])
        state_php = "require '/var/www/html/wp-load.php';echo json_encode(get_option('_sitio_cero_setup_topbar'),JSON_THROW_ON_ERROR);"
        state = json.loads(m.docker('exec', wp, 'php', '-r', state_php))
        if valid['status'] != 302 or state.get('status') != 'complete' or not state.get('preserved'):
            raise RuntimeError('A valid administrative form did not preserve existing content.')
        record('valid_administrative_form', {'status': valid['status'], 'existing_content_preserved': True})
        prep = json.loads(m.docker('exec', wp, 'php', '/tmp/stage2-integration.php', 'prepare-visits'))
        before_visits = m.database_state(db)
        for unused in range(2):
            m.http_checks(wp, paths)
        after_visits = m.database_state(db)
        if any(before_visits['checksums'][table] != after_visits['checksums'][table] for table in before_visits['checksums'] if table != 'wp_options'):
            raise RuntimeError('Anonymous visits changed institutional content.')
        remaining = m.sql(db, "SELECT option_name FROM wp_options WHERE option_name LIKE 'sitio_cero_%' AND (option_name LIKE '%seed%' OR option_name LIKE '%normaliz%' OR option_name LIKE '%migrat%' OR option_name LIKE '%rewrite_flushed%');")
        if remaining.strip():
            raise RuntimeError('Visits recreated installation/migration markers.')
        record('anonymous_visits', {'repeated_routes': len(paths) * 2, 'legacy_markers_removed': len(prep['removed_legacy_markers']), 'content_unchanged': True, 'legacy_markers_not_recreated': True})
        for mode in ['full', 'autosave']:
            r = subprocess.run(['docker', 'exec', wp, 'php', '/tmp/stage2-integration.php', mode], capture_output=True)
            try:
                outcome = json.loads(r.stdout)
            except ValueError:
                (snapshot / ('failed-' + mode + '.private.log')).write_bytes(r.stdout + r.stderr)
                raise RuntimeError('Integration output was invalid; private log retained.')
            record('php_' + mode, outcome)
            if r.returncode or outcome['status'] != 'passed':
                raise RuntimeError('Integration failed: ' + outcome.get('failed_test', mode))
            print(mode + ': ' + str(len(outcome['checks'])) + ' checks passed.', flush=True)
        after_source = m.database_state(m.DB)
        protected_tables = [table for table in source_before['checksums'] if table != 'wp_options']
        content_preserved = all(source_before[key][table] == after_source[key][table] for key in ['rows', 'checksums'] for table in protected_tables)
        public_configuration_preserved = all(source_before[key] == after_source[key] for key in ['public_options', 'published_paths'])
        if not content_preserved or not public_configuration_preserved or any(source_ids[name] != m.inspect(name)['Id'] for name in source_ids):
            raise RuntimeError('The source content, public configuration or containers changed during isolated tests.')
        record('source_validation', {'institutional_tables_unchanged': len(protected_tables), 'public_configuration_and_paths_unchanged': True, 'container_identities_unchanged': True, 'operational_options_changed': source_before['checksums'].get('wp_options') != after_source['checksums'].get('wp_options')})
        if candidate_hashes != {str(p.relative_to(theme)): hashlib.sha256(p.read_bytes()).hexdigest() for p in theme.rglob('*') if p.is_file()}:
            raise RuntimeError('The candidate changed during the isolated test.')
        record('status', 'passed')
        print('PASS: recovery, presentation, authorization, repeated visits, partial saves and retry/rollback validated in isolation.', flush=True)
    except BaseException as error:
        record('status', 'failed')
        record('error', str(error))
        raise
    finally:
        for name in reversed(started):
            subprocess.run(['docker', 'rm', '-fv', name], stdout=subprocess.DEVNULL, stderr=subprocess.DEVNULL)
        if network_created:
            subprocess.run(['docker', 'network', 'rm', network], stdout=subprocess.DEVNULL, stderr=subprocess.DEVNULL)


if __name__ == '__main__':
    main()
