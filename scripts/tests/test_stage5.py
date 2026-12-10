#!/usr/bin/env python3
"""Run stage-5 integration in a recovered, disposable WordPress; never in the source database."""
import argparse
import datetime
import importlib.util
import json
import os
from pathlib import Path
import secrets
import subprocess
import tempfile
import re
from urllib.parse import urlencode
from http_role_matrix import run as run_http_role_matrix
from presentation import normalized

ROOT = Path(__file__).resolve().parents[2]


def main():
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument('--isolated', action='store_true', required=True)
    parser.add_argument('--snapshot', type=Path, required=True)
    parser.add_argument('--candidate', type=Path, default=ROOT)
    args = parser.parse_args()
    candidate = args.candidate.resolve()
    if candidate != ROOT and not candidate.is_relative_to(ROOT / '.private'):
        raise ValueError('Use this checkout or its private candidate.')
    snapshot = args.snapshot.resolve()
    if not snapshot.is_relative_to(ROOT / '.private') or not all((snapshot / name).is_file() for name in ['runtime-helper.py', 'runtime-before.private.json', 'database-before.private.json', 'wordpress-files-before.private.json', 'database-before.sql.enc', 'wordpress-before.tar.gz.enc', 'recovery.key']):
        raise ValueError('Use an authenticated private snapshot belonging to this checkout.')
    os.umask(0o077)
    specification = importlib.util.spec_from_file_location('stage5_snapshot', snapshot / 'runtime-helper.py')
    m = importlib.util.module_from_spec(specification)
    specification.loader.exec_module(m)
    m.ROOT, m.DEST, m.KEY = ROOT, snapshot, snapshot / 'recovery.key'
    runtime = json.loads((snapshot / 'runtime-before.private.json').read_text())
    source_before = m.database_state(m.DB)
    source_ids = {name: m.inspect(name)['Id'] for name in [m.WP, m.DB]}
    name = 'concepcion-stage5-' + datetime.datetime.now(datetime.timezone.utc).strftime('%Y%m%d%H%M%S') + '-' + secrets.token_hex(3)
    db, wp = name + '-db', name + '-wp'
    output = ROOT / '.private' / (name + '-results')
    output.mkdir(mode=0o700)
    started = []
    network_created = False
    outcome = {'status': 'running', 'scope': 'disposable recovered database; no published ports or source mounts'}
    results = {}
    def record(key, value):
        results[key] = value
        (output / 'checks.private.json').write_text(json.dumps(results, indent=2) + '\n')

    def request(path, method='GET', data=None, cookie=''):
        php = r'''$in=json_decode(stream_get_contents(STDIN),true);$headers="Host: localhost:8080\r\n";if($in['cookie']){$headers.='Cookie: '.$in['cookie']."\r\n";}$headers.="Content-Type: application/x-www-form-urlencoded\r\n";$ctx=stream_context_create(['http'=>['method'=>$in['method'],'header'=>$headers,'content'=>$in['data'],'ignore_errors'=>true,'follow_location'=>0,'timeout'=>30]]);$body=@file_get_contents('http://127.0.0.1'.$in['path'],false,$ctx);$response=$http_response_header??[];preg_match('/\s(\d{3})\s/',$response[0]??'',$m);echo json_encode(['status'=>(int)($m[1]??0),'body'=>(string)$body],JSON_THROW_ON_ERROR);'''
        return json.loads(m.docker('exec', '-i', wp, 'php', '-r', php, input=json.dumps({'path': path, 'method': method, 'data': urlencode(data or {}), 'cookie': cookie}).encode()))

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
        m.docker('exec', '-d', wp, 'apache2-foreground')
        m.ready_http(wp)
        paths = [path for path in m.runtime_checks(wp)['urls'] if not path.startswith('/wp-')]
        baseline = {path: request(path) for path in paths}
        m.docker('cp', str(candidate / 'wp-content/themes/sitio-cero') + '/.', wp + ':/var/www/html/wp-content/themes/sitio-cero/')
        m.docker('cp', str(candidate / 'wp-content/mu-plugins') + '/.', wp + ':/var/www/html/wp-content/mu-plugins/')
        m.docker('exec', wp, 'touch', '/tmp/concepcion-stage5-isolated.marker', '/tmp/concepcion-stage4-isolated.marker', '/tmp/concepcion-stage3-isolated.marker', '/tmp/concepcion-stage2-isolated.marker')
        m.docker('exec', wp, 'apache2ctl', '-k', 'graceful')
        m.ready_http(wp)
        comparison = []
        for path, before in baseline.items():
            after = request(path)
            same = before['status'] == after['status'] == 200 and normalized(before['body']) == normalized(after['body'])
            comparison.append({'path': path, 'same_body': same})
        record('public_presentation', comparison)
        assert all(row['same_body'] for row in comparison), 'Public content/structure changed.'
        direct = []
        for file in (candidate / 'wp-content').rglob('*.php'):
            path = '/' + str(file.relative_to(candidate))
            response = request(path)
            assert response['body'] == '', 'Direct template access rendered content: ' + path
            direct.append({'path': path, 'empty': True})
        record('direct_php_access', direct)
        for stage in [2, 3, 4, 5]:
            content = (ROOT / ('scripts/tests/stage' + str(stage) + '-integration.php')).read_text()
            for pattern in ['stage[23]', 'stage3', 'stage4']:
                content = content.replace('/^concepcion-' + pattern + '-', '/^concepcion-stage5-')
            temporary = output / ('stage' + str(stage) + '.php')
            temporary.write_text(content)
            m.docker('cp', str(temporary), wp + ':/tmp/stage' + str(stage) + '-integration.php')
        outcome = {'status': 'passed'}
        for stage, mode in [(5, 'full'), (3, 'full')]:
            result = subprocess.run(['docker', 'exec', wp, 'php', '/tmp/stage' + str(stage) + '-integration.php', mode], capture_output=True)
            (output / ('stage' + str(stage) + '.private.json')).write_bytes(result.stdout)
            assert result.returncode == 0, 'Stage ' + str(stage) + ' failed; private JSON retained.'
            parsed = json.loads(result.stdout)
            record('stage' + str(stage), parsed)
            print('Stage ' + str(stage) + ': ' + str(len(parsed['checks'])) + ' checks passed.', flush=True)
        record('http_roles', run_http_role_matrix(m, db, wp, request, record, output))
        m.docker('exec', wp, 'php', '/tmp/stage3-integration.php', 'switch-theme')
        alternate = json.loads(m.docker('exec', wp, 'php', '/tmp/stage3-integration.php', 'check-alternate-theme'))
        assert alternate['status'] == 'passed'
        record('alternate_theme', alternate)
        for stage, mode in [(2, 'full'), (2, 'autosave'), (4, 'full')]:
            result = subprocess.run(['docker', 'exec', wp, 'php', '/tmp/stage' + str(stage) + '-integration.php', mode], capture_output=True)
            (output / ('stage' + str(stage) + '-' + mode + '.private.json')).write_bytes(result.stdout)
            assert result.returncode == 0, 'Stage ' + str(stage) + ' ' + mode + ' failed; private JSON retained.'
            parsed = json.loads(result.stdout)
            record('stage' + str(stage) + '_' + mode, parsed)
            print('Stage ' + str(stage) + ' ' + mode + ': ' + str(len(parsed['checks'])) + ' checks passed.', flush=True)
        outcome['results'] = results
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
