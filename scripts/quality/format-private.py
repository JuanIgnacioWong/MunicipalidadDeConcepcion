#!/usr/bin/env python3
"""Format only a private candidate; revert a file if its PHP instructions change."""
from pathlib import Path
import argparse,json,subprocess
ROOT=Path(__file__).resolve().parents[2]
p=argparse.ArgumentParser(description=__doc__);p.add_argument('candidate',type=Path);args=p.parse_args();candidate=args.candidate.resolve()
if not candidate.is_relative_to(ROOT/'.private') or not (candidate/'wp-content').is_dir():raise ValueError('Use a private candidate, never the live source.')
files=list((candidate/'wp-content').rglob('*.php'));originals={str(f):f.read_bytes() for f in files}
def fingerprints():return json.loads(subprocess.check_output(['php',str(ROOT/'scripts/quality/php-fingerprint.php'),*[str(f) for f in files]],text=True))
before=fingerprints()
result=subprocess.run([str(ROOT/'vendor/bin/phpcbf'),'--standard=WordPress','--extensions=php','--exclude=Universal.Operators.DisallowStandalonePostIncrementDecrement',str(candidate/'wp-content')],capture_output=True)
(candidate.parent/'phpcbf.private.log').write_bytes(result.stdout+result.stderr)
after=fingerprints();reverted=[]
for file,digest in before.items():
 if digest!=after[file]:Path(file).write_bytes(originals[file]);reverted.append(file)
report={'php_files':len(files),'instruction_changes_accepted':0,'template_render_comparison_required':True,'reverted':reverted,'formatted':sum(Path(f).read_bytes()!=value for f,value in originals.items())}
(candidate.parent/'format-proof.json').write_text(json.dumps(report,indent=2)+'\n');print(json.dumps(report))
