#!/usr/bin/env python3
"""Report potential credentials by location only; never print or persist their values."""
from pathlib import Path
import argparse,subprocess,re,json
ROOT=Path(__file__).resolve().parents[2]
RULES=[
 ('private-key',re.compile(r'-----BEGIN (?:RSA |EC |OPENSSH )?PRIVATE KEY-----')),
 ('service-token',re.compile(r'\b(?:gh[pousr]_[A-Za-z0-9]{30,}|github_pat_[A-Za-z0-9_]{40,}|AKIA[A-Z0-9]{16}|sk-(?:proj-)?[A-Za-z0-9_-]{32,})\b')),
 ('literal-credential',re.compile(r'''(?i)\b(?:MYSQL_(?:ROOT_)?PASSWORD|WORDPRESS_DB_PASSWORD|CPANEL_DB_PASSWORD|DB_PASSWORD|AUTH_KEY|SECURE_AUTH_KEY|LOGGED_IN_KEY|NONCE_KEY|AUTH_SALT|SECURE_AUTH_SALT|LOGGED_IN_SALT|NONCE_SALT)\b["']?\s*[:=]\s*["']?([A-Za-z0-9!@%&*+?./_-]{4,})''')),
]
TEXT={'.php','.py','.js','.css','.json','.yml','.yaml','.md','.xml','.sh','.example','.env','.txt','.html','.lock','.dist'}
PLACEHOLDERS=('change_me','replace','example','redacted','oculto','placeholder','false','true','getenv','wp_generate','required')
def inspect(data,name,scope):
 out=[]
 for line_no,line in enumerate(data.splitlines(),1):
  for code,rule in RULES:
   match=rule.search(line)
   if not match:continue
   if code=='literal-credential':
    value=match[1].lower()
    if any(token in value for token in PLACEHOLDERS):continue
    if any(token in line for token in ['${','getenv(', 'os.environ', 'wp_generate_password(']):continue
   out.append({'scope':scope,'file':name,'line':line_no,'rule':code})
 return out

def git(*args):return subprocess.check_output(['git',*args],cwd=ROOT)
def run(history=False):
 findings=[];indexed=git('ls-files','-z').decode().split('\0');untracked=git('ls-files','--others','--exclude-standard','-z').decode().split('\0')
 for name in sorted(set(indexed+untracked)-{''}):
  path=ROOT/name
  if path.suffix not in TEXT and path.name not in ['.gitignore','.cpanel.yml']:continue
  if path.is_file():
   try:data=path.read_text()
   except UnicodeError:continue
   findings+=inspect(data,name,'working-tree')
  if name in indexed:
   try:data=git('show',':'+name).decode()
   except (subprocess.CalledProcessError,UnicodeError):continue
   findings+=inspect(data,name,'index')
 historical=[]
 if history:
  # The initial audit identified these tracked configuration paths. Inspect every
  # reachable unique version, without extracting archives or exposing any values.
  seen=set()
  for name in ['.cpanel.yml','docker-compose.yml','projects/sitio-cero/docker-compose.yml','projects/sitio-cero/.env']:
   for commit in git('rev-list','--all','--',name).decode().splitlines():
    try:
     blob=git('rev-parse',commit+':'+name).decode().strip()
     if (name,blob) in seen:continue
     seen.add((name,blob));data=git('show',commit+':'+name).decode()
    except (subprocess.CalledProcessError,UnicodeError):continue
    historical+=inspect(data,name,'reachable-history')
 return {'scope':'pattern-based inspection; values omitted; history limited to previously identified configuration paths','current_findings':findings,'historical_findings':historical}
if __name__=='__main__':
 p=argparse.ArgumentParser(description=__doc__);p.add_argument('--history',action='store_true');p.add_argument('--report',type=Path);args=p.parse_args();result=run(args.history)
 if args.report:
  if not args.report.resolve().is_relative_to(ROOT/'.private'):raise ValueError('Reports belong in .private.')
  args.report.parent.mkdir(parents=True,exist_ok=True);args.report.write_text(json.dumps(result,indent=2)+'\n')
 print(json.dumps({'current_findings':len(result['current_findings']),'historical_findings':len(result['historical_findings']),'values_disclosed':False}))
 raise SystemExit(1 if result['current_findings'] else 0)
