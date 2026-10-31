const {test,expect}=require('@playwright/test');const {session,db}=require('./helpers');
test('SEO supports existing operation page keys and rejects invalid input without corrupting metadata',async({playwright})=>{
 const {api,csrf}=await session(playwright);const key='qa_operation_'+Date.now();
 db('INSERT INTO seo_settings (page_key,page_title,h1_heading,meta_description,meta_keywords) VALUES (?,?,?,?,?)',[key,'Before','Before heading','','']);
 const state=()=>db('SELECT page_title,h1_heading,meta_description,meta_keywords FROM seo_settings WHERE page_key=?',[key]).rows[0];
 try{
  let r=await api.post('/settings.php',{form:{action:'update_seo',page_key:key,page_title:'После «обновления»',h1_heading:'Новый заголовок',meta_description:'Описание',meta_keywords:'тест, метаданные',csrf_token:csrf},maxRedirects:0});expect(r.status()).toBe(303);
  expect(state()).toEqual({page_title:'После «обновления»',h1_heading:'Новый заголовок',meta_description:'Описание',meta_keywords:'тест, метаданные'});
  const before=state();for(const invalid of [{page_title:''},{page_title:'x'.repeat(256)},{'page_title[]':'array',page_title:undefined},{page_key:'../../config'},{page_key:'qa_unknown_not_registered'}]){
   const form={action:'update_seo',page_key:key,page_title:'Changed',h1_heading:'Changed',meta_description:'',meta_keywords:'',csrf_token:csrf,...invalid};for(const k of Object.keys(form))if(form[k]===undefined)delete form[k];
   await api.post('/settings.php',{form,maxRedirects:0});expect(state()).toEqual(before);
  }
 }finally{db('DELETE FROM seo_settings WHERE page_key=?',[key]);await api.dispose();}
});
