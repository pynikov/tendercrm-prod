#!/usr/bin/env python3
"""Rebuild the public source-tree documentation inventory. No network or database access."""
import argparse,datetime,hashlib,json,subprocess,re,importlib.util
from pathlib import Path

def git_identity(root, public_files):
    """Name HEAD only when every public path and raw byte equals that commit."""
    branch=None
    def git(*args, input=None):
        return subprocess.run(['git',*args],cwd=root,input=input,capture_output=True,check=True,timeout=30).stdout
    try:
        if Path(git('rev-parse','--show-toplevel').decode().strip()).resolve()!=root.resolve():return None,None
        branch=git('branch','--show-current').decode().strip() or None
        commit=git('rev-parse','HEAD').decode().strip()
        names=set(git('ls-tree','-r','--name-only','-z','HEAD').decode('utf-8').split('\0'))-{''}
        if names!=set(public_files):return branch,None
        output=git('cat-file','--batch',input=''.join('HEAD:'+name+'\n' for name in public_files).encode('utf-8'))
        offset=0
        for name,data in public_files.items():
            end=output.index(b'\n',offset);header=output[offset:end].split()
            if len(header)!=3 or header[1]!=b'blob':return branch,None
            size=int(header[2]);offset=end+1
            if output[offset:offset+size]!=data:return branch,None
            offset+=size
            if output[offset:offset+1]!=b'\n':return branch,None
            offset+=1
        return (branch,commit) if offset==len(output) else (branch,None)
    except (OSError,ValueError,subprocess.CalledProcessError,subprocess.TimeoutExpired):return branch,None

def inventory(root):
    self_excluded=['docs/REPOSITORY_INVENTORY.json','RELEASE-MANIFEST.json']
    target=root/self_excluded[0];target.parent.mkdir(exist_ok=True);target.touch(exist_ok=True)
    spec=importlib.util.spec_from_file_location('tender_release_policy',root/'bin/build-release.py')
    if not spec or not spec.loader:raise RuntimeError('Release inventory policy unavailable')
    builder=importlib.util.module_from_spec(spec);spec.loader.exec_module(builder)
    public_files,excluded=builder.inventory(root)
    names=set(public_files)
    if (root/'RELEASE-MANIFEST.json').is_file():names.add('RELEASE-MANIFEST.json')
    paths=[root/name for name in sorted(names)]
    excluded_dirs=builder.SKIP_DIRS
    excluded_files=builder.PRIVATE_PATHS
    directories=sorted({d for p in paths for d in p.relative_to(root).parents if str(d)!='.'},key=str)
    files=[]
    for p in paths:
        name=p.relative_to(root).as_posix();skip=name in self_excluded
        files.append({'path':name,'bytes':None if skip else p.stat().st_size,'sha256':None if skip else hashlib.sha256(p.read_bytes()).hexdigest()})
    rows=[]
    for d in [Path('.'),*directories]:
        rows.append({'path':d.as_posix(),'files_direct':sum(p.relative_to(root).parent==d for p in paths),'subdirectories_direct':sum(x.parent==d for x in directories),'files_recursive':sum(d==Path('.')or d in p.relative_to(root).parents for p in paths),'subdirectories_recursive':sum(d==Path('.')or d in x.parents for x in directories)})
    branch,commit=git_identity(root,{p.relative_to(root).as_posix():p.read_bytes() for p in paths})
    version=(root/'VERSION').read_text(encoding='utf-8').strip()
    data={'version':version,'source_branch':branch,'source_commit':commit,'count_scope':'Exact bin/build-release.py inventory(root) allowlist plus existing RELEASE-MANIFEST.json. Includes source tests, CI, docs and screenshots; private/ignored paths follow the builder policy. Git tracked equivalence is checked separately after staging. Root is a separate row, not an extra directory.','excluded_directories':sorted(excluded_dirs),'excluded_filenames':sorted(excluded_files),'self_excluded_paths':self_excluded,'files_count':len(files),'directories_count':len(directories),'files':files,'directories':rows}
    target.write_bytes((json.dumps(data,ensure_ascii=False,indent=2)+'\n').encode('utf-8'))
    source_note=f'Источник: ветка `{branch}`, состав выпуска {version}. Точное соответствие Git-индексу проверяет сборщик.' if branch else f'Источник: состав выпуска {version}. Точное соответствие Git-индексу проверяет сборщик.'
    if commit:source_note+=f' Исходный коммит перед пересчётом: `{commit}`.'
    html=['# Структура TenderCRM '+version,'','Источник чисел — публичное исходное дерево. Корень приведён отдельной строкой и не входит в число каталогов. Исключены .git, установленные зависимости, рабочие хранилища и приватные тестовые файлы. Архив для хостинга имеет отдельный состав.','',f'**Файлы: {len(files)} · Каталоги: {len(directories)} · Строки реестра с корнем: {len(rows)}.**','',source_note,'','SHA256 и размер самого REPOSITORY_INVENTORY.json и RELEASE-MANIFEST.json намеренно равны null: иначе возникает самоссылка. Эти файлы входят в количества, если существуют. Сборщик отдельно проверяет реестр выпуска и SHA-256 готового ZIP.','','<table width="100%"><thead><tr><th align="left">Каталог</th><th>Файлы прямо</th><th>Подкаталоги прямо</th><th>Файлы рекурсивно</th><th>Подкаталоги рекурсивно</th></tr></thead><tbody>']
    for r in rows:html.append('<tr><td><code>'+r['path']+'</code></td>'+''.join('<td>'+str(r[k])+'</td>'for k in ['files_direct','subdirectories_direct','files_recursive','subdirectories_recursive'])+'</tr>')
    html+=['</tbody></table>','','[Машинный реестр](REPOSITORY_INVENTORY.json) · [К README](../README.md#structure)','']
    (root/'docs/STRUCTURE.md').write_bytes('\n'.join(html).encode('utf-8'))
    readme=root/'README.md'
    if readme.exists():
        text=readme.read_text(encoding='utf-8')
        text=re.sub(r'<!-- inventory-summary:start -->.*?<!-- inventory-summary:end -->',f'<!-- inventory-summary:start -->\n<p><strong>Файлы: {len(files)} · Каталоги: {len(directories)}.</strong> Корень учтён отдельно; границы подсчёта и SHA-256 приведены в реестре.</p>\n<!-- inventory-summary:end -->',text,flags=re.S)
        readme.write_bytes(text.encode('utf-8'))
    graphic=root/'assets/docs/structure.svg'
    if graphic.exists():
        text=graphic.read_text(encoding='utf-8')
        text=re.sub(r'(<text id="inventory-counts"[^>]*>).*?(</text>)',lambda m:m[1]+f'Файлы: {len(files)} · Каталоги: {len(directories)} · корень отдельно'+m[2],text)
        graphic.write_bytes(text.encode('utf-8'))
    # Refresh every generated presentation entry after writing, avoiding stale byte hashes.
    for f in data['files']:
        if f['path'] in ['docs/STRUCTURE.md','README.md','assets/docs/structure.svg']:
            p=root/f['path'];f['bytes']=p.stat().st_size;f['sha256']=hashlib.sha256(p.read_bytes()).hexdigest()
    target.write_bytes((json.dumps(data,ensure_ascii=False,indent=2)+'\n').encode('utf-8'))
    return data

if __name__=='__main__':
    parser=argparse.ArgumentParser();parser.add_argument('--root',type=Path,default=Path(__file__).resolve().parents[1]);args=parser.parse_args()
    result=inventory(args.root.resolve());print(json.dumps({k:result[k]for k in ['version','files_count','directories_count','source_commit']},ensure_ascii=False))
