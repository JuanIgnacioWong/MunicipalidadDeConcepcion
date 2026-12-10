#!/usr/bin/env python3
"""Read-only source checks. WPCS baseline is debt, not certification of compliance."""
import argparse
import ast
from collections import Counter
import json
from pathlib import Path
import subprocess
import sys

ROOT = Path(__file__).resolve().parents[2]


def run(command):
    return subprocess.run(command, cwd=ROOT, text=True, capture_output=True)


def main():
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument('--strict-standards', action='store_true', help='Fail on all existing WPCS debt too.')
    parser.add_argument('--integration', action='store_true')
    parser.add_argument('--snapshot', type=Path)
    args = parser.parse_args()
    failures = []
    files = [ROOT / name for name in subprocess.check_output(['rg', '--files', '--hidden', '-g', '!.git', '-g', '!.agents', '-g', '!.codex'], cwd=ROOT, text=True).splitlines()]
    for extension, command in [('.php', ['php', '-d', 'error_reporting=-1', '-l']), ('.js', ['node', '--check']), ('.sh', ['bash', '-n'])]:
        selected = [file for file in files if file.suffix == extension]
        for file in selected:
            result = run(command + [str(file)])
            if result.returncode or 'Warning:' in result.stdout + result.stderr or 'Deprecated:' in result.stdout + result.stderr:
                failures.append('Syntax: ' + str(file.relative_to(ROOT)))
        print('Syntax ' + extension + ': ' + str(len(selected)) + ' files', flush=True)
    python_files = [file for file in files if file.suffix == '.py']
    for file in python_files:
        try:
            ast.parse(file.read_text(), filename=str(file))
        except SyntaxError:
            failures.append('Python syntax: ' + str(file.relative_to(ROOT)))
    print('Python AST: ' + str(len(python_files)) + ' files', flush=True)
    for file in (ROOT / 'wp-content').rglob('*.php'):
        if not __import__('re').search(r"defined\s*\(\s*['\"]ABSPATH['\"]\s*\)", file.read_text()):
            failures.append('Missing ABSPATH guard: ' + str(file.relative_to(ROOT)))
    for command in [
        ['python3', '-B', 'scripts/quality/sync-legacy-assets.py', '--check'],
        ['composer', 'validate', '--no-check-publish'],
        ['python3', '-B', 'scripts/security/scan-secrets.py', '--history'],
        ['node', 'scripts/tests/test_stage4_carousels.cjs'],
        ['python3', '-B', 'scripts/tests/test_stage1.py'],
    ]:
        result = run(command)
        print(result.stdout.strip(), flush=True)
        if result.returncode:
            failures.append('Command failed: ' + ' '.join(command))
            print(result.stderr[-1000:], file=sys.stderr)
    report = run(['vendor/bin/phpcs', '--standard=phpcs.xml.dist', '--report=json', '-q'])
    try:
        data = json.loads(report.stdout)
        counts = Counter()
        for path, details in data['files'].items():
            relative = str(Path(path).resolve().relative_to(ROOT))
            for message in details['messages']:
                counts['|'.join([relative, message['source'], message['type']])] += 1
        baseline = json.loads((ROOT / 'docs/security/etapa-5/wpcs-baseline.json').read_text())['counts']
        increases = {key: value - baseline.get(key, 0) for key, value in counts.items() if value > baseline.get(key, 0)}
        print('Full WPCS: ' + str(data['totals']['errors']) + ' errors, ' + str(data['totals']['warnings']) + ' warnings; increases=' + str(sum(increases.values())), flush=True)
        if increases or (args.strict_standards and counts):
            failures.append('WPCS debt increased or strict compliance requested.')
    except (ValueError, KeyError, OSError):
        failures.append('WPCS report/baseline unavailable.')
        print(report.stderr[-1000:], file=sys.stderr)
    if args.integration:
        if not args.snapshot:
            failures.append('--integration requires --snapshot; original WordPress must never be used as a test database.')
        else:
            command = ['python3', '-B', 'scripts/tests/test_stage5.py', '--isolated', '--snapshot', str(args.snapshot)]
            result = subprocess.run(command, cwd=ROOT)
            if result.returncode:
                failures.append('Disposable integration failed.')
    print(json.dumps({'status': 'failed' if failures else 'passed_with_documented_wpcs_debt', 'failures': failures}, ensure_ascii=False), flush=True)
    return bool(failures)


if __name__ == '__main__':
    sys.exit(main())
