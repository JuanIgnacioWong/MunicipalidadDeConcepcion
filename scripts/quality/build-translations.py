#!/usr/bin/env python3
"""Rebuild interface catalogs; stored WordPress content is never modified."""
from pathlib import Path
import argparse,subprocess,json,re,tempfile,shutil
ROOT=Path(__file__).resolve().parents[2]
p=argparse.ArgumentParser(description=__doc__);p.add_argument('--root',type=Path,default=ROOT);args=p.parse_args();root=args.root.resolve()
if root!=ROOT and not root.is_relative_to(ROOT/'.private'):raise ValueError('Use the current checkout or its private candidate.')
source=root/'wp-content';target=source/'mu-plugins/sitio-cero-content/languages';target.mkdir(exist_ok=True)
wp=['php','-d','error_reporting=8191',str(ROOT/'vendor/wp-cli/wp-cli/php/boot-fs.php')]
subprocess.run(wp+['i18n','make-pot',str(source),str(target/'sitio-cero.pot'),'--domain=sitio-cero','--slug=sitio-cero','--package-name=Sitio Cero','--exclude=mu-plugins/sitio-cero-content/languages','--skip-audit'],check=True)
pot=target/'sitio-cero.pot'
text=pot.read_text();text=re.sub(r'POT-Creation-Date: [^\\]*\\n',lambda _: 'POT-Creation-Date: 2026-11-17 00:00+0000'+r'\n',text);pot.write_text(text)
result=subprocess.check_output(['php',str(ROOT/'scripts/quality/compile-catalog.php'),str(target/'sitio-cero.pot'),str(ROOT/'resources/translations/en_US.json'),str(target/'sitio-cero-en_US')],text=True);print(result)
# WordPress hashes paths relative to each theme/plugin root, not wp-content.
paths={str(file.relative_to(source)):'assets/js/'+file.name for directory in [source/'mu-plugins/sitio-cero-content/assets/js',source/'themes/sitio-cero/assets/js'] for file in directory.glob('*.js')}
with tempfile.TemporaryDirectory(prefix='translation-build-',dir=ROOT/'.private') as temporary:
    staging=Path(temporary)
    subprocess.run(wp+['i18n','make-json',str(target/'sitio-cero-en_US.po'),str(staging),'--pretty-print','--use-map='+json.dumps(paths)],check=True)
    generated={file.name for file in staging.glob('*.json')}
    for file in target.glob('sitio-cero-en_US-*.json'):
        if re.fullmatch(r'sitio-cero-en_US-[a-f0-9]{32}\.json',file.name) and file.name not in generated:file.unlink()
    for file in staging.glob('*.json'):shutil.copyfile(file,target/file.name)

