const {request}=require('@playwright/test');
const fs=require('node:fs');const path=require('node:path');
const {session}=require('./e2e/helpers');const {payload,create,baseline}=require('./e2e/fixtures');
(async()=>{
 const {api,csrf}=await session({request});
 try{
  const refs=await baseline(api,csrf);
  const document={name:'UI-проверка.txt',mimeType:'text/plain',buffer:Buffer.from('Synthetic TenderCRM document for layout verification.\n')};
  for(const section of ['responsible_persons','contracts','bank_guarantees','commercial_offers']){
   const record=await create(api,csrf,section,payload(section,refs),section==='responsible_persons'?{}:{'files[]':document});
   refs[section]=record.id;
  }
  fs.writeFileSync(path.join(__dirname,'.qa-ux-records.json'),JSON.stringify(refs,null,2));
  console.log(JSON.stringify({syntheticBaseline:refs}));
 }finally{await api.dispose();}
})().catch(error=>{console.error(error.message);process.exitCode=1;});
