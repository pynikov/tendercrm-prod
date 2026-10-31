const {test,expect}=require('@playwright/test');
const fs=require('fs');const path=require('path');const zlib=require('zlib');const {execFileSync}=require('child_process');
const {session,db}=require('./helpers');
const root=path.join(__dirname,'../..');
const storage=()=>execFileSync('php',['-r',"require 'config.php'; echo storage_path();"],{cwd:root,encoding:'utf8'}).trim();
function crc32(buffer){let crc=0xffffffff;for(const byte of buffer){crc^=byte;for(let i=0;i<8;i++)crc=(crc>>>1)^((crc&1)?0xedb88320:0);}return (crc^0xffffffff)>>>0;}
function png(width=1,height=1){
 const chunk=(type,data)=>{const name=Buffer.from(type),size=Buffer.alloc(4),crc=Buffer.alloc(4);size.writeUInt32BE(data.length);crc.writeUInt32BE(crc32(Buffer.concat([name,data])));return Buffer.concat([size,name,data,crc]);};
 const header=Buffer.alloc(13);header.writeUInt32BE(width,0);header.writeUInt32BE(height,4);header[8]=8;header[9]=6;
 const pixels=Buffer.alloc((width*4+1)*height);for(let row=0;row<height;row++)for(let col=0;col<width;col++){const i=row*(width*4+1)+1+col*4;pixels[i]=22;pixels[i+1]=100;pixels[i+2]=190;pixels[i+3]=255;}
 return Buffer.concat([Buffer.from([137,80,78,71,13,10,26,10]),chunk('IHDR',header),chunk('IDAT',zlib.deflateSync(pixels)),chunk('IEND',Buffer.alloc(0))]);
}
const settings=()=>db("SELECT `key`,value FROM app_settings WHERE `key` IN ('company_name','favicon_path','favicon_file') ORDER BY `key`").rows;
function currentFavicon(){return db("SELECT value FROM app_settings WHERE `key`='favicon_file'").rows[0]?.value;}

test('favicon accepts a genuine PNG and rejects SVG, spoofed content, oversized bytes and dimensions without losing the current image',async({playwright})=>{
 test.setTimeout(180000);const admin=await session(playwright),base=storage(),before=settings();
 const old=before.find(x=>x.key==='favicon_file')?.value;const oldFile=old?path.join(base,old):null;const oldBytes=oldFile&&fs.existsSync(oldFile)?fs.readFileSync(oldFile):null;const created=new Set();
 const company=before.find(x=>x.key==='company_name')?.value||'QA Favicon Company';
 async function upload(name,buffer,mimeType){
  const response=await admin.api.post('/settings.php',{multipart:{action:'update_platform',company_name:company,csrf_token:admin.csrf,favicon:{name,buffer,mimeType}},maxRedirects:0});
  expect(response.status()).toBe(303);const value=currentFavicon();if(value&&value!==old)created.add(value);return admin.api.get('/settings.php?tab=platform');
 }
 try{
  const image=png();let page=await upload('qa-valid.png',image,'image/png');expect(page.status()).toBe(200);expect((await page.text()).includes('Настройки платформы сохранены')).toBe(true);
  const accepted=currentFavicon();expect(accepted).toMatch(/^branding\/favicon_[a-f0-9]+\.png$/);expect(fs.readFileSync(path.join(base,accepted))).toEqual(image);
  const response=await admin.api.get('/favicon.php');expect(response.status()).toBe(200);expect(response.headers()['content-type']).toContain('image/png');expect(response.headers()['x-content-type-options']).toBe('nosniff');expect(await response.body()).toEqual(image);
  const large=Buffer.alloc(1024*1024+1);image.copy(large);
  for(const [name,buffer,mimeType,message] of [
   ['qa-active.svg',Buffer.from('<svg xmlns="http://www.w3.org/2000/svg"><script>alert(1)</script></svg>'),'image/svg+xml','Выберите PNG'],
   ['qa-spoofed.png',Buffer.from('Plain text, not an image.'),'image/png','Выберите PNG'],
   ['qa-large.png',large,'image/png','1 МБ'],
   ['qa-wide.png',png(2049,1),'image/png','2048'],
   ['qa-empty.png',Buffer.alloc(0),'image/png','1 МБ']
  ]){
   const frozen=settings();page=await upload(name,buffer,mimeType);expect((await page.text()).includes(message),name+' validation feedback').toBe(true);expect(settings()).toEqual(frozen);expect(currentFavicon()).toBe(accepted);expect(fs.readFileSync(path.join(base,accepted))).toEqual(image);
  }
 }finally{
  // Preserve the QA site's exact branding values and any previous image bytes.
  db("DELETE FROM app_settings WHERE `key` IN ('company_name','favicon_path','favicon_file')");
  for(const entry of before)db('INSERT INTO app_settings (`key`,value) VALUES (?,?)',[entry.key,entry.value]);
  for(const relative of created)fs.rmSync(path.join(base,relative),{force:true});
  if(oldFile&&oldBytes){fs.mkdirSync(path.dirname(oldFile),{recursive:true});fs.writeFileSync(oldFile,oldBytes);fs.chmodSync(oldFile,0o640);}
  await admin.api.dispose();
 }
});
