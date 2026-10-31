const {test,expect}=require('@playwright/test');
const fs=require('fs');const path=require('path');
const {session,db}=require('./helpers');const {payload,keys,archiveRecord,purgeFixtures}=require('./fixtures');
const {execFileSync}=require('node:child_process');
const refs=()=>JSON.parse(fs.readFileSync(path.join(__dirname,'../.qa-records.json'),'utf8'));
const root=path.join(__dirname,'../..');
function storage(){return execFileSync('php',['-r',"require 'config.php';echo storage_path();"],{cwd:root,encoding:'utf8'}).trim();}
function documents(raw){if(!raw)return [];try{const result=JSON.parse(raw);if(Array.isArray(result))return result;}catch{}return raw.split(/[|,]/).filter(Boolean);}
function disk(relative){return path.join(storage(),...relative.split('/'));}
function matchingFiles(marker){const found=[];function walk(dir){if(!fs.existsSync(dir))return;for(const item of fs.readdirSync(dir,{withFileTypes:true})){const full=path.join(dir,item.name);if(item.isDirectory())walk(full);else if(item.name.includes(marker))found.push(full);}}walk(storage());return found;}
function crc32(buffer){let crc=0xffffffff;for(const byte of buffer){crc^=byte;for(let i=0;i<8;i++)crc=(crc>>>1)^((crc&1)?0xedb88320:0);}return (crc^0xffffffff)>>>0;}
function zip(entries){let offset=0;const locals=[],central=[];for(const [name,content] of Object.entries(entries)){const n=Buffer.from(name),b=Buffer.from(content),crc=crc32(b),h=Buffer.alloc(30);h.writeUInt32LE(0x04034b50,0);h.writeUInt16LE(20,4);h.writeUInt32LE(crc,14);h.writeUInt32LE(b.length,18);h.writeUInt32LE(b.length,22);h.writeUInt16LE(n.length,26);locals.push(h,n,b);const c=Buffer.alloc(46);c.writeUInt32LE(0x02014b50,0);c.writeUInt16LE(20,4);c.writeUInt16LE(20,6);c.writeUInt32LE(crc,16);c.writeUInt32LE(b.length,20);c.writeUInt32LE(b.length,24);c.writeUInt16LE(n.length,28);c.writeUInt32LE(offset,42);central.push(c,n);offset+=h.length+n.length+b.length;}const directory=Buffer.concat(central),end=Buffer.alloc(22);end.writeUInt32LE(0x06054b50,0);end.writeUInt16LE(Object.keys(entries).length,8);end.writeUInt16LE(Object.keys(entries).length,10);end.writeUInt32LE(directory.length,12);end.writeUInt32LE(offset,16);return Buffer.concat([...locals,directory,end]);}
const archive=zip({'synthetic.txt':'Synthetic TenderCRM upload regression.\n'});
const docx=zip({'[Content_Types].xml':'<?xml version="1.0"?><Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"><Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/><Override PartName="/word/document.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.document.main+xml"/></Types>','_rels/.rels':'<?xml version="1.0"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="word/document.xml"/></Relationships>','word/document.xml':'<?xml version="1.0"?><w:document xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main"><w:body><w:p><w:r><w:t>Synthetic QA document</w:t></w:r></w:p></w:body></w:document>'});
const pdf=Buffer.from('%PDF-1.4\n1 0 obj<</Type/Catalog/Pages 2 0 R>>endobj\n2 0 obj<</Type/Pages/Kids[3 0 R]/Count 1>>endobj\n3 0 obj<</Type/Page/Parent 2 0 R/MediaBox[0 0 100 100]>>endobj\ntrailer<</Root 1 0 R>>\n%%EOF\n');
const file=(field,name,buffer=pdf,mime='application/pdf')=>({field,name,buffer,mime});
async function multipart(api,url,values,files){const edit=url.match(/^\/(tenders|contracts|bank_guarantees|commercial_offers)\/edit\.php\?id=(\d+)/);if(edit&&!Object.hasOwn(values,'_revision'))values={...values,_revision:String(db(`SELECT revision FROM ${edit[1]} WHERE id=?`,[edit[2]]).rows[0].revision)};const boundary='TenderQa'+Math.random().toString(16).slice(2),parts=[];for(const [key,value] of Object.entries(values)){for(const item of Array.isArray(value)?value:[value])parts.push(Buffer.from(`--${boundary}\r\nContent-Disposition: form-data; name="${key}"\r\n\r\n${item}\r\n`));}for(const f of files){parts.push(Buffer.from(`--${boundary}\r\nContent-Disposition: form-data; name="${f.field}"; filename="${f.name.replace(/"/g,'_')}"\r\nContent-Type: ${f.mime}\r\n\r\n`),f.buffer,Buffer.from('\r\n'));}parts.push(Buffer.from(`--${boundary}--\r\n`));return api.post(url,{data:Buffer.concat(parts),headers:{'Content-Type':`multipart/form-data; boundary=${boundary}`},maxRedirects:0,timeout:120000});}
function row(section,data){return db(`SELECT * FROM ${section} WHERE ${keys[section]}=? ORDER BY id DESC LIMIT 1`,[data[keys[section]]]).rows[0];}
async function remove(api,csrf,section,id){return archiveRecord(api,csrf,section,id);}

test.describe('Private document uploads and lifecycle',()=>{
 test('three tender archive groups download byte-for-byte and all remain available after archive',async({playwright})=>{
  const {api,csrf}=await session(playwright);const data=payload('tenders',refs());let record;
  try{
   const response=await multipart(api,'/tenders/create.php',{...data,csrf_token:csrf},['tekhnicheskaya_file','podacha_file','protokoly_file'].map((field,i)=>file(field,`Документ ${i}, версия.zip`,archive,'application/zip')));expect(response.status()).toBe(303);record=row('tenders',data);expect(record).toBeTruthy();
   const paths=['tekhnicheskaya_dokumentatsiya','dokumenty_podachi','protokoly_podvedeniya_itogov'].map(c=>record[c]);
   for(const relative of paths){expect(fs.existsSync(disk(relative))).toBeTruthy();expect(fs.existsSync(path.join(root,relative))).toBeFalsy();const download=await api.get('/download.php?file='+encodeURIComponent(relative));expect(download.status()).toBe(200);expect(await download.body()).toEqual(archive);expect(download.headers()['content-disposition']).toContain('attachment');expect(download.headers()['x-content-type-options']).toBe('nosniff');}
   expect((await remove(api,csrf,'tenders',record.id)).status()).toBe(303);for(const relative of paths){expect(fs.existsSync(disk(relative))).toBeTruthy();expect((await api.get('/download.php?file='+encodeURIComponent(relative))).status()).toBe(200);}
  }finally{if(record)purgeFixtures([['tenders',record.id]]);await api.dispose();}
 });
 for(const section of ['contracts','bank_guarantees','commercial_offers']){
  test(`${section}: multiple PDF/DOCX uploads, replacement, stable selected removal, retained history and archive`,async({playwright})=>{
   const {api,csrf}=await session(playwright);const data=payload(section,refs());let record;
   try{
    expect((await multipart(api,`/${section}/create.php`,{...data,csrf_token:csrf},[file('files[]','Договор, первый.pdf'),file('files[]','Предложение.docx',docx,'application/vnd.openxmlformats-officedocument.wordprocessingml.document')])).status()).toBe(303);
    record=row(section,data);const original=documents(record.dokumenty);expect(original).toHaveLength(2);expect(JSON.parse(record.dokumenty)).toHaveLength(2);
    for(const relative of original){expect(fs.existsSync(disk(relative))).toBeTruthy();const r=await api.get('/download.php?file='+encodeURIComponent(relative));expect(r.status()).toBe(200);expect(await r.body()).toEqual(relative.endsWith('.docx')?docx:pdf);}
    const removal=section==='contracts'?{'delete_files[]':original[0]}:{'delete_old[]':original[0]};const uploadField=section==='contracts'?'new_files[]':'files[]';
    expect((await multipart(api,`/${section}/edit.php?id=${record.id}`,{...data,...removal,csrf_token:csrf},[file(uploadField,'Замена.pdf')])).status()).toBe(303);
    const updated=db(`SELECT dokumenty FROM ${section} WHERE id=?`,[record.id]).rows[0];const final=documents(updated.dokumenty);expect(final).toHaveLength(2);expect(final).toContain(original[1]);expect(final).not.toContain(original[0]);expect(fs.existsSync(disk(original[0]))).toBeTruthy();expect((await api.get('/download.php?file='+encodeURIComponent(original[0]))).status()).toBe(404);const event=db('SELECT id FROM audit_events WHERE section=? AND record_id=? AND action=?',[section,record.id,'create']).rows[0].id;const historical=await api.get('/download.php?event='+event+'&record='+record.id+'&file='+encodeURIComponent(original[0]));expect(historical.status()).toBe(200);expect(await historical.body()).toEqual(pdf);
    expect((await remove(api,csrf,section,record.id)).status()).toBe(303);for(const relative of final)expect(fs.existsSync(disk(relative))).toBeTruthy();
   }finally{if(record)purgeFixtures([[section,record.id]]);await api.dispose();}
  });
 }
 test('tender edit detaches archives from all three groups while preserving historical files',async({playwright})=>{
  const {api,csrf}=await session(playwright);const data=payload('tenders',refs());let record;
  try{
   expect((await multipart(api,'/tenders/create.php',{...data,csrf_token:csrf},['tekhnicheskaya_file','podacha_file','protokoly_file'].map(field=>file(field,'test.zip',archive,'application/zip')))).status()).toBe(303);record=row('tenders',data);
   const old=['tekhnicheskaya_dokumentatsiya','dokumenty_podachi','protokoly_podvedeniya_itogov'].map(c=>record[c]);
   expect((await multipart(api,`/tenders/edit.php?id=${record.id}`,{...data,csrf_token:csrf,'del_tech[]':old[0],'del_pod[]':old[1],'del_protokoly[]':old[2]},[])).status()).toBe(303);
   const after=db('SELECT * FROM tenders WHERE id=?',[record.id]).rows[0];for(const column of ['tekhnicheskaya_dokumentatsiya','dokumenty_podachi','protokoly_podvedeniya_itogov'])expect(after[column]).toBe('');for(const p of old)expect(fs.existsSync(disk(p))).toBeTruthy();
  }finally{if(record)purgeFixtures([['tenders',record.id]]);await api.dispose();}
 });
 test('extension/MIME spoofing, executable names, empty files and excess counts reject without records or orphan files',async({playwright})=>{
  const {api,csrf}=await session(playwright);const marker='rejected_'+Date.now();
  const cases=[
   [file('files[]',marker+'.php',Buffer.from('<?php echo 1; ?>'),'application/octet-stream')],
   [file('files[]',marker+'.svg',Buffer.from('<svg/>'),'image/svg+xml')],
   [file('files[]',marker+'.pdf',Buffer.from('plain text with forged MIME'),'application/pdf')],
   [file('files[]',marker+'.pdf',Buffer.alloc(0),'application/pdf')],
   Array.from({length:21},(_,i)=>file('files[]',marker+i+'.pdf')),
   [file('files[]',marker+'_first.pdf'),file('files[]',marker+'_bad.php',Buffer.from('<?php ?>'),'application/octet-stream')]
  ];
  try{for(const files of cases){const data=payload('contracts',refs());const response=await multipart(api,'/contracts/create.php',{...data,csrf_token:csrf},files);const unexpected=row('contracts',data);try{expect([413,422]).toContain(response.status());expect(unexpected).toBeFalsy();expect(matchingFiles(marker)).toHaveLength(0);}finally{if(unexpected)await remove(api,csrf,'contracts',unexpected.id);}}}
  finally{await api.dispose();}
 });
 test('per-file size limit rejects a 20 MB+1 document',async({playwright})=>{
  const {api,csrf}=await session(playwright);const data=payload('contracts',refs()),marker='oversize_'+Date.now();const buffer=Buffer.alloc(20*1024*1024+1,32);pdf.copy(buffer);
  try{const response=await multipart(api,'/contracts/create.php',{...data,csrf_token:csrf},[file('files[]',marker+'.pdf',buffer)]);expect([413,422]).toContain(response.status());expect(row('contracts',data)).toBeFalsy();expect(matchingFiles(marker)).toHaveLength(0);}finally{await api.dispose();}
 });
 test('twenty-one uploads split across tender groups are rejected before moving any files',async({playwright})=>{
  const {api,csrf}=await session(playwright);const data=payload('tenders',refs()),marker='groups_'+Date.now();
  const files=['tekhnicheskaya_file[]','podacha_file[]','protokoly_file[]'].flatMap(field=>Array.from({length:7},(_,i)=>file(field,marker+i+'.zip',archive,'application/zip')));
  try{const response=await multipart(api,'/tenders/create.php',{...data,csrf_token:csrf},files);expect(response.status()).toBe(422);expect(row('tenders',data)).toBeFalsy();expect(matchingFiles(marker)).toHaveLength(0);}finally{await api.dispose();}
 });
 test('the full twenty-file allowance supports long Unicode names without truncating JSON paths',async({playwright})=>{
  const {api,csrf}=await session(playwright);const data=payload('contracts',refs());let record;
  try{
   const files=Array.from({length:20},(_,i)=>file('files[]','Длинное_имя_документа_'.repeat(4)+i+'.pdf'));
   expect((await multipart(api,'/contracts/create.php',{...data,csrf_token:csrf},files)).status()).toBe(303);record=row('contracts',data);const paths=JSON.parse(record.dokumenty);expect(paths).toHaveLength(20);expect(new Set(paths).size).toBe(20);for(const relative of paths)expect(fs.existsSync(disk(relative))).toBeTruthy();
  }finally{if(record)purgeFixtures([['contracts',record.id]]);await api.dispose();}
 });
 test('a later tender group upload failure also cleans archives moved by earlier groups',async({playwright})=>{
  const {api,csrf}=await session(playwright);const data=payload('tenders',refs()),marker='groupfailed_'+Date.now();
  try{const response=await multipart(api,'/tenders/create.php',{...data,csrf_token:csrf},[file('tekhnicheskaya_file',marker+'.zip',archive,'application/zip'),file('podacha_file',marker+'.zip',Buffer.from('forged zip'),'application/zip')]);expect(response.status()).toBe(422);expect(row('tenders',data)).toBeFalsy();expect(matchingFiles(marker)).toHaveLength(0);}finally{await api.dispose();}
 });
 test('Unicode, traversal-shaped client names and same-name files remain confined with collision-free storage keys',async({playwright})=>{
  const {api,csrf}=await session(playwright);const data=payload('contracts',refs());let record;
  try{
   expect((await multipart(api,'/contracts/create.php',{...data,csrf_token:csrf},[file('files[]','../../Документ, версия.pdf'),file('files[]','same.pdf'),file('files[]','same.pdf'),file('files[]','report..final.pdf')])).status()).toBe(303);record=row('contracts',data);const paths=documents(record.dokumenty);expect(paths).toHaveLength(4);expect(new Set(paths).size).toBe(4);
   for(const relative of paths){expect(relative).toMatch(/^contracts\/dogovora\/[^/]+\.pdf$/);expect(relative).not.toContain('..');expect(fs.existsSync(disk(relative))).toBeTruthy();}
  }finally{if(record)purgeFixtures([['contracts',record.id]]);await api.dispose();}
 });
 test('late database write failure rolls back and removes newly moved documents',async({playwright})=>{
  const {api,csrf}=await session(playwright);const data=payload('contracts',refs()),suffix=Date.now().toString(),trigger='qa_upload_failure_'+suffix,marker='forced_'+suffix;
  db(`CREATE TRIGGER ${trigger} BEFORE INSERT ON contracts FOR EACH ROW BEGIN IF NEW.nomer_dogovora='${data.nomer_dogovora}' THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Synthetic QA upload write failure'; END IF; END`);
  try{
   const response=await multipart(api,'/contracts/create.php',{...data,csrf_token:csrf},[file('files[]',marker+'.pdf')]);expect(response.status()).toBe(409);expect(row('contracts',data)).toBeFalsy();expect(matchingFiles(marker)).toHaveLength(0);
  }finally{db(`DROP TRIGGER IF EXISTS ${trigger}`);await api.dispose();}
 });
 test('failed edit preserves existing documents and rolls back newly uploaded replacements',async({playwright})=>{
  const {api,csrf}=await session(playwright);const data=payload('contracts',refs()),suffix=Date.now().toString(),trigger='qa_upload_edit_failure_'+suffix,marker='editfailed_'+suffix;let record;
  try{
   expect((await multipart(api,'/contracts/create.php',{...data,csrf_token:csrf},[file('files[]','keep.pdf')])).status()).toBe(303);record=row('contracts',data);const original=documents(record.dokumenty)[0];
   db(`CREATE TRIGGER ${trigger} BEFORE UPDATE ON contracts FOR EACH ROW BEGIN IF NEW.id=${record.id} THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Synthetic QA upload edit failure'; END IF; END`);
   const response=await multipart(api,`/contracts/edit.php?id=${record.id}`,{...data,'delete_files[]':original,csrf_token:csrf},[file('new_files[]',marker+'.pdf')]);expect(response.status()).toBe(409);expect(documents(db('SELECT dokumenty FROM contracts WHERE id=?',[record.id]).rows[0].dokumenty)).toEqual([original]);expect(fs.existsSync(disk(original))).toBeTruthy();expect(matchingFiles(marker)).toHaveLength(0);
  }finally{db(`DROP TRIGGER IF EXISTS ${trigger}`);if(record)purgeFixtures([['contracts',record.id]]);await api.dispose();}
 });
});
