#!/usr/bin/env python3
"""Authenticate a private stage-1 backup; optionally recover into a NEW path."""
import argparse
import hashlib
import hmac
import os
from pathlib import Path
import subprocess
import sys
import tarfile


def main():
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument('backup', type=Path)
    parser.add_argument('--key', type=Path, required=True)
    output = parser.add_mutually_exclusive_group()
    output.add_argument('--restore-to', type=Path, help='New directory for a tar.gz.enc snapshot')
    output.add_argument('--decrypt-to', type=Path, help='New private file, e.g. for a SQL snapshot')
    args = parser.parse_args()
    os.umask(0o077)
    if not args.backup.is_file() or not args.key.is_file():
        raise ValueError('The encrypted backup or its recovery key is missing.')
    key = args.key.read_bytes().strip()
    if not key:
        raise ValueError('The recovery key is empty.')
    integrity_key = hmac.digest(key, b'concepcion-stage1-backup-integrity-v1', 'sha256')
    digest = hmac.new(integrity_key, digestmod='sha256')
    with args.backup.open('rb') as source:
        for block in iter(lambda: source.read(1024 * 1024), b''):
            digest.update(block)
    expected = args.backup.with_suffix(args.backup.suffix + '.hmac').read_text().strip()
    if not hmac.compare_digest(digest.hexdigest(), expected):
        raise ValueError('Backup authentication failed. Nothing was decrypted.')
    command = ['openssl', 'enc', '-d', '-aes-256-cbc', '-pbkdf2', '-iter', '600000', '-md', 'sha256', '-pass', 'file:' + str(args.key), '-in', str(args.backup)]
    if args.restore_to:
        if args.restore_to.exists() or args.restore_to.is_symlink():
            raise ValueError('Recovery requires a NEW directory; existing paths are never overwritten.')
        if not args.backup.name.endswith('.tar.gz.enc'):
            raise ValueError('Directory recovery requires a tar.gz.enc snapshot.')
        args.restore_to.mkdir(mode=0o700)
        process = subprocess.Popen(command, stdout=subprocess.PIPE, stderr=subprocess.PIPE)
        try:
            with tarfile.open(fileobj=process.stdout, mode='r|gz') as archive:
                archive.extractall(args.restore_to, filter='data')
            process.stderr.read()
            if process.wait():
                raise ValueError('Decryption failed.')
        except BaseException:
            process.kill()
            process.wait()
            raise
        print('PASS: authenticated backup restored into the new directory.')
    elif args.decrypt_to:
        with args.decrypt_to.open('xb') as target:
            result = subprocess.run(command, stdout=target, stderr=subprocess.PIPE)
        if result.returncode:
            raise ValueError('Decryption failed.')
        print('PASS: authenticated backup decrypted into the new private file.')
    else:
        print('PASS: encrypted backup authentication verified; no files restored.')


if __name__ == '__main__':
    try:
        main()
    except (OSError, ValueError, tarfile.TarError) as error:
        print('ERROR: ' + str(error), file=sys.stderr)
        raise SystemExit(1)
