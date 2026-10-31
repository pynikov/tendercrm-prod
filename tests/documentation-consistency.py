#!/usr/bin/env python3
"""Local documentation checks; no network, database, credentials or deployment."""
import html
import hashlib
import importlib.util
import json
from pathlib import Path
import re
import sys
from urllib.parse import unquote, urlsplit
import xml.etree.ElementTree as ET


ROOT = Path(__file__).resolve().parents[1]


def check_repository_inventory(root, errors):
    path=root/'docs/REPOSITORY_INVENTORY.json'
    if not path.is_file():errors.append('Missing docs/REPOSITORY_INVENTORY.json');return
    spec=importlib.util.spec_from_file_location('public_release_policy',ROOT/'bin/build-release.py')
    policy=importlib.util.module_from_spec(spec);spec.loader.exec_module(policy)
    public,_=policy.inventory(root)
    if (root/'RELEASE-MANIFEST.json').is_file():public['RELEASE-MANIFEST.json']=(root/'RELEASE-MANIFEST.json').read_bytes()
    names=set(public);data=json.loads(path.read_bytes());recorded=data['files']
    if data['version']!=(root/'VERSION').read_text().strip():errors.append('Repository inventory VERSION mismatch')
    if data['files_count']!=len(names) or len(recorded)!=len(names) or {item['path']for item in recorded}!=names:
        errors.append('Repository inventory does not cover exactly all public source files')
    self_excluded={'docs/REPOSITORY_INVENTORY.json','RELEASE-MANIFEST.json'}
    if set(data['self_excluded_paths'])!=self_excluded:errors.append('Unexpected repository inventory self exclusions')
    for item in recorded:
        name=item['path']
        if name in self_excluded:
            if item['bytes']is not None or item['sha256']is not None:errors.append('Self-referential inventory hashes must be null')
        elif name in public and (item['bytes']!=len(public[name]) or item['sha256']!=hashlib.sha256(public[name]).hexdigest()):
            errors.append('Stale repository inventory bytes/SHA256: '+name)
    directories={parent.as_posix()for name in names for parent in Path(name).parents if parent.as_posix()!='.'}
    if data['directories_count']!=len(directories):errors.append('Repository directory total mismatch')
    rows=data['directories'];by_name={item['path']:item for item in rows}
    if len(rows)!=len(directories)+1 or set(by_name)!=directories|{'.'}:
        errors.append('Repository directory registry must include every directory plus one root row')
    for name,row in by_name.items():
        prefix=''if name=='.'else name+'/'
        expected={
            'files_direct':sum(Path(file).parent.as_posix()==name for file in names),
            'subdirectories_direct':sum(Path(directory).parent.as_posix()==name for directory in directories),
            'files_recursive':sum(file.startswith(prefix)for file in names),
            'subdirectories_recursive':sum(directory.startswith(prefix)for directory in directories if directory!=name),
        }
        if any(row[key]!=value for key,value in expected.items()):errors.append('Repository directory counts mismatch: '+name)


def anchors(text):
    result = set(re.findall(r'\b(?:id|name)=["\']([^"\']+)', text, re.I))
    occurrences = {}
    for match in re.finditer(r'^#{1,6}\s+(.+?)\s*#*$', text, re.M):
        value = re.sub(r'<[^>]*>', '', html.unescape(match.group(1)))
        value = ''.join(c for c in value.lower().replace(' ', '-') if c.isalnum() or c in ('-', '_'))
        duplicate = occurrences.get(value, 0);occurrences[value] = duplicate+1
        result.add(value if not duplicate else value+'-'+str(duplicate))
    return result


def links(text):
    text = re.sub(r'^```[^\n]*\n.*?^```\s*$', '', text, flags=re.M | re.S)
    values = re.findall(r'!?\[[^\]]*\]\(\s*(<?[^\s)>]+>?)', text)
    values += re.findall(r'\b(?:href|src)=["\']([^"\']+)', text, re.I)
    return [html.unescape(value.strip('<>')) for value in values]


def check(root=ROOT):
    errors = []
    version = (root/'VERSION').read_text().strip()
    check_repository_inventory(root,errors)
    if not re.fullmatch(r'\d+\.\d+\.\d+', version):errors.append('VERSION is not a plain product version')
    documents = [root/name for name in ['README.md','INSTALL.html','CHANGELOG.md','SECURITY.md']]
    documents += sorted((root/'docs').rglob('*.md'))
    for document in documents:
        if not document.is_file():errors.append('Missing document: '+document.relative_to(root).as_posix());continue
        text = document.read_text(encoding='utf-8-sig')
        for link in links(text):
            parsed = urlsplit(link)
            if parsed.scheme or parsed.netloc or not link:continue
            target = ((root/unquote(parsed.path).lstrip('/')) if parsed.path.startswith('/') else
                      (document.parent/unquote(parsed.path))) if parsed.path else document
            target = target.resolve()
            if not target.is_relative_to(root):errors.append('Link escapes repository: '+document.relative_to(root).as_posix());continue
            if not target.exists():errors.append('Missing link target in '+document.relative_to(root).as_posix()+': '+link);continue
            if parsed.fragment and target.suffix.lower() in ('.md','.html') and target.is_file():
                if unquote(parsed.fragment) not in anchors(target.read_text(encoding='utf-8-sig')):
                    errors.append('Missing anchor in '+document.relative_to(root).as_posix()+': '+link)
    readme = (root/'README.md').read_text(encoding='utf-8-sig')
    if version not in readme:errors.append('README does not identify the current VERSION')
    for path in (root/'assets/docs').rglob('*.svg'):
        try:
            node = ET.fromstring(path.read_text(encoding='utf-8-sig'))
            if not node.get('viewBox'):errors.append('SVG lacks viewBox: '+path.relative_to(root).as_posix())
            for child in node.iter():
                for key,value in child.attrib.items():
                    if key.endswith('href') and value.startswith(('http:', 'https:', '//')):
                        errors.append('SVG embeds an external resource: '+path.relative_to(root).as_posix())
        except ET.ParseError:errors.append('Invalid SVG: '+path.relative_to(root).as_posix())
    schema_file = root/'docs/SCHEMA_CATALOG.json'
    if schema_file.is_file():
        catalog = json.loads(schema_file.read_text(encoding='utf-8-sig'))
        actual = set(re.findall(r'CREATE\s+TABLE\s+(?:IF\s+NOT\s+EXISTS\s+)?`?([A-Za-z0-9_]+)',
                               (root/'database/schema.sql').read_text(), re.I))
        names = [table['name'] for table in catalog['tables']]
        if set(names) != actual or len(names) != len(set(names)):errors.append('Schema catalog does not match all CREATE TABLE statements')
    else:errors.append('Missing docs/SCHEMA_CATALOG.json')
    routes_file = root/'docs/ROUTE_CATALOG.json'
    if routes_file.is_file():
        catalog = json.loads(routes_file.read_text(encoding='utf-8-sig'))
        for row in catalog.get('routes', []):
            if not (root/row['file']).is_file():errors.append('Route references a missing PHP file: '+row['file'])
        for row in catalog.get('php_files', []):
            if not row.get('classification') or not (root/row['file']).is_file():errors.append('Unclassified or missing PHP source in route inventory')
    else:errors.append('Missing docs/ROUTE_CATALOG.json')
    checklist_file = root/'docs/CHECKLIST.md'
    if checklist_file.is_file():
        ids = set(re.findall(r'(?<!\d)(\d{3})(?!\d)', checklist_file.read_text()))
        if not {f'{number:03}' for number in range(1,114)}.issubset(ids):errors.append('Release checklist must account for all113 items')
    else:errors.append('Missing docs/CHECKLIST.md')
    return {'status':'failed' if errors else 'passed','version':version,'documents_checked':len(documents),'errors':errors}


if __name__ == '__main__':
    try:
        report = check()
    except (OSError, ValueError, KeyError, TypeError) as error:
        report = {'status':'failed','errors':['Invalid or incomplete documentation inventory: '+type(error).__name__]}
    print(json.dumps(report,ensure_ascii=False,indent=2))
    raise SystemExit(report['status'] != 'passed')
