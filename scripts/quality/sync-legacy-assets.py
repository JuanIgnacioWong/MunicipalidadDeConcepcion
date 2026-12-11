#!/usr/bin/env python3
"""Keep existing theme asset URLs as generated compatibility copies of MU assets."""
from pathlib import Path
import argparse,hashlib,json
ROOT=Path(__file__).resolve().parents[2]
p=argparse.ArgumentParser(description=__doc__);p.add_argument('--root',type=Path,default=ROOT);p.add_argument('--check',action='store_true');args=p.parse_args();root=args.root.resolve()
if root!=ROOT and not root.is_relative_to(ROOT/'.private'):raise ValueError('Use this checkout or its private candidate.')
legacy=root/'wp-content/themes/sitio-cero/assets';canonical=root/'wp-content/mu-plugins/sitio-cero-content/assets';records=[];errors=[]
for folder in ['css','js']:
 for destination in sorted((legacy/folder).glob('admin-*')):
  source=canonical/folder/destination.name
  if not source.is_file():raise ValueError('Missing canonical asset: '+str(source))
  content=source.read_bytes()
  if folder=='js' and b'wp.i18n.' in content:
   # Old URLs may be used by an older theme/page without the new package dependencies.
   prefix=r"""(function () {
    const scTranslate = (message, domain) => window.wp?.i18n ? window.wp.i18n.__(message, domain) : message;
    const scFormat = (format, ...values) => window.wp?.i18n ? window.wp.i18n.sprintf(format, ...values) : format.replace(/%[sd]/g, () => String(values.shift()));
    const scEscape = (value) => window.wp?.escapeHtml ? window.wp.escapeHtml.escapeAttribute(value) : String(value).replace(/[&<>"']/g, (char) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[char]));
"""
   body=content.decode().replace('wp.i18n.__(', 'scTranslate(').replace('wp.i18n.sprintf(', 'scFormat(').replace('wp.escapeHtml.escapeAttribute(', 'scEscape(')
   content=(prefix+body+'\n})();\n').encode()
  same=destination.read_bytes()==content
  if not same:
   if args.check:errors.append(str(destination.relative_to(root)))
   else:destination.write_bytes(content)
  records.append({'legacy':str(destination.relative_to(root)),'canonical':str(source.relative_to(root)),'source_sha256':hashlib.sha256(source.read_bytes()).hexdigest(),'generated_sha256':hashlib.sha256(content).hexdigest()})
if args.check:
 if errors:raise SystemExit('Compatibility assets differ: '+', '.join(errors))
else:
 target=ROOT/'resources/quality/compatibilidad-assets.json';target.write_text(json.dumps({'policy':'Generated compatibility copies; edit canonical MU assets and rerun this command. Existing URLs are preserved.','assets':records},indent=2)+'\n')
print(str(len(records))+' compatibility assets '+('verified' if args.check else 'synchronized')+'.')
