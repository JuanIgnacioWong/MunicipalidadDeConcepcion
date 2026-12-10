#!/usr/bin/env python3
"""Run stage-4 integration in a recovered, disposable WordPress; never in the source database."""
import argparse
import datetime
import importlib.util
import json
import os
from pathlib import Path
import secrets
import subprocess
import tempfile

ROOT = Path(__file__).resolve().parents[2]


def main():
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument('--isolated', action='store_true', required=True)
    parser.add_argument('--snapshot', type=Path, required=True)
    args = parser.parse_args()
    snapshot = args.snapshot.resolve()
    if not snapshot.is_relative_to(ROOT / '.private') or not all((snapshot / name).is_file() for name in ['runtime-helper.py', 'runtime-before.private.json', 'database-before.private.json', 'wordpress-files-before.private.json', 'database-before.sql.enc', 'wordpress-before.tar.gz.enc', 'recovery.key']):
        raise ValueError('Use an authenticated private snapshot belonging to this checkout.')
    os.umask(0o077)
    specification = importlib.util.spec_from_file_location('stage4_snapshot', snapshot / 'runtime-helper.py')
    m = importlib.util.module_from_spec(specification)
    specification.loader.exec_module(m)
    m.ROOT, m.DEST, m.KEY = ROOT, snapshot, snapshot / 'recovery.key'
    runtime = json.loads((snapshot / 'runtime-before.private.json').read_text())
    source_before = m.database_state(m.DB)
    source_ids = {name: m.inspect(name)['Id'] for name in [m.WP, m.DB]}
    name = 'concepcion-stage4-' + datetime.datetime.now(datetime.timezone.utc).strftime('%Y%m%d%H%M%S') + '-' + secrets.token_hex(3)
    db, wp = name + '-db', name + '-wp'
    output = ROOT / '.private' / (name + '-results')
    output.mkdir(mode=0o700)
    started = []
    network_created = False
    outcome = {'status': 'running', 'scope': 'disposable recovered database; no published ports or source mounts'}
    try:
        m.docker('network', 'create', '--internal', name)
        network_created = True
        original_db = m.environment(runtime['database'])
        environment = dict(os.environ, MYSQL_ROOT_PASSWORD=secrets.token_hex(32), MYSQL_DATABASE=original_db['MYSQL_DATABASE'], MYSQL_USER=original_db['MYSQL_USER'], MYSQL_PASSWORD=original_db['MYSQL_PASSWORD'])
        m.docker('run', '-d', '--name', db, '--network', name, '--tmpfs', '/var/lib/mysql:rw,nosuid,size=512m', '-e', 'MYSQL_ROOT_PASSWORD', '-e', 'MYSQL_DATABASE', '-e', 'MYSQL_USER', '-e', 'MYSQL_PASSWORD', runtime['database']['Image'], env=environment)
        started.append(db)
        m.wait_mysql(db)
        with tempfile.TemporaryFile() as temporary:
            m.decrypt_stream(snapshot / 'database-before.sql.enc', temporary)
            temporary.seek(0)
            result = subprocess.run(['docker', 'exec', '-i', db, 'sh', '-c', 'MYSQL_PWD="$MYSQL_ROOT_PASSWORD" exec mysql -uroot'], stdin=temporary, capture_output=True)
            if result.returncode:
                raise RuntimeError('Disposable database recovery failed; details withheld.')
        assert m.database_state(db) == json.loads((snapshot / 'database-before.private.json').read_text()), 'Recovered database differs from the authenticated snapshot.'
        wp_environment = {key: value for key, value in m.environment(runtime['wordpress']).items() if key.startswith('WORDPRESS_')}
        wp_environment.update(WORDPRESS_DB_HOST=db + ':3306', SITIO_CERO_TEST_ENVIRONMENT='isolated')
        environment.update(wp_environment)
        command = ['run', '-d', '--name', wp, '--network', name]
        for key in sorted(wp_environment):
            command += ['-e', key]
        command += ['--entrypoint', 'sleep', runtime['wordpress']['Image'], '900']
        m.docker(*command, env=environment)
        started.append(wp)
        with tempfile.TemporaryFile() as temporary:
            m.decrypt_stream(snapshot / 'wordpress-before.tar.gz.enc', temporary)
            temporary.seek(0)
            result = subprocess.run(['docker', 'exec', '-i', wp, 'tar', '-C', '/var/www/html', '-xzf', '-'], stdin=temporary, capture_output=True)
            if result.returncode:
                raise RuntimeError('Disposable WordPress recovery failed; details withheld.')
        assert m.filesystem_state(wp) == json.loads((snapshot / 'wordpress-files-before.private.json').read_text()), 'Recovered files differ from the authenticated snapshot.'
        m.docker('cp', str(ROOT / 'wp-content/themes/sitio-cero') + '/.', wp + ':/var/www/html/wp-content/themes/sitio-cero/')
        m.docker('cp', str(ROOT / 'wp-content/mu-plugins') + '/.', wp + ':/var/www/html/wp-content/mu-plugins/')
        m.docker('exec', wp, 'touch', '/tmp/concepcion-stage4-isolated.marker')
        m.docker('cp', str(ROOT / 'scripts/tests/stage4-integration.php'), wp + ':/tmp/stage4-integration.php')
        result = subprocess.run(['docker', 'exec', wp, 'php', '/tmp/stage4-integration.php'], capture_output=True)
        (output / 'integration.private.json').write_bytes(result.stdout)
        if result.returncode:
            raise RuntimeError('Integration failed; private JSON retained at ' + str(output))
        outcome = json.loads(result.stdout)
        assert outcome['status'] == 'passed'
        print('Stage 4: ' + str(len(outcome['checks'])) + ' integration checks passed.', flush=True)
    finally:
        for container in reversed(started):
            m.docker('rm', '-fv', container)
        if network_created:
            m.docker('network', 'rm', name)
        source_after = m.database_state(m.DB)
        tables = [table for table in source_before['checksums'] if table != 'wp_options']
        assert all(source_before['checksums'][table] == source_after['checksums'][table] and source_before['rows'][table] == source_after['rows'][table] for table in tables), 'Source institutional data changed.'
        assert all(source_before[key] == source_after[key] for key in ['public_options', 'published_paths']), 'Source public configuration changed.'
        assert all(m.inspect(container)['Id'] == identity for container, identity in source_ids.items()), 'Source containers were recreated.'
        outcome['source_institutional_tables_unchanged'] = len(tables)
        outcome['source_configuration_and_container_identities_unchanged'] = True
        (output / 'results.json').write_text(json.dumps(outcome, indent=2) + '\n')
        print('Disposable stack removed; source data/configuration preserved. Evidence: ' + str(output), flush=True)


if __name__ == '__main__':
    main()
