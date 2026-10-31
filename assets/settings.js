/* Unsaved settings remain in the current page until the user explicitly leaves. No storage. */
(() => {
  'use strict';
  const root=document.querySelector('.settings-workspace');
  if(!root)return;
  if(root.dataset.settingsReadonly==='1'){
    root.querySelectorAll('form[method="post"] input,form[method="post"] select,form[method="post"] textarea,form[method="post"] button,.btn-add-dict-item,.btn-icon-dict').forEach(control=>control.disabled=true);
    return;
  }
  const originals=new WeakMap(),submitted=new WeakSet(),notice=root.querySelector('[data-settings-unsaved]');
  let leaving=false;
  const fields=()=>Array.from(root.querySelectorAll('input:not([type=hidden]):not([type=submit]):not([type=button]),textarea,select')).filter(field=>!field.matches('.per-page-select,[name=per_page]')&&(field.closest('form[method="post"]')||field.closest('.dictionary-block')));
  const value=field=>field.type==='file'?Boolean(field.files?.length):field.type==='password'?Boolean(field.value):['checkbox','radio'].includes(field.type)?field.checked:field.multiple?JSON.stringify(Array.from(field.selectedOptions,option=>option.value)):field.value;
  const record=field=>{if(!originals.has(field))originals.set(field,value(field));};
  const dirty=()=>fields().some(field=>{record(field);return !field.closest('[hidden]')&&!field.hidden&&!submitted.has(field.form)&&originals.get(field)!==value(field);});
  const refresh=()=>{
    const changed=dirty();root.dataset.unsavedChanges=String(changed);
    if(notice&&notice.hidden===changed)notice.hidden=!changed;
  };
  fields().forEach(record);
  root.addEventListener('input',refresh);
  root.addEventListener('change',refresh);
  root.addEventListener('reset',()=>queueMicrotask(refresh));
  root.addEventListener('submit',event=>{
    // Dictionary forms prevent native submission; only a successful request clears them.
    if(event.defaultPrevented||!(event.target instanceof HTMLFormElement))return;
    queueMicrotask(()=>{if(!event.defaultPrevented){submitted.add(event.target);refresh();}});
  });
  root.addEventListener('settings:dictionary-saved',event=>{
    const block=Array.from(root.querySelectorAll('[data-dictionary]')).find(element=>element.dataset.dictionary===event.detail?.table);
    if(block)block.querySelectorAll('input,textarea,select').forEach(field=>originals.set(field,value(field)));
    refresh();
  });
  new MutationObserver(refresh).observe(root,{subtree:true,childList:true,attributes:true,attributeFilter:['hidden']});
  document.addEventListener('submit',event=>{if(event.target.matches('.nav-logout-form')&&dirty()){if(!confirm('Есть несохранённые изменения. Выйти и потерять их?')){event.preventDefault();event.stopImmediatePropagation();}else leaving=true;}},true);
  window.addEventListener('beforeunload',event=>{if(!leaving&&dirty()){event.preventDefault();event.returnValue='';}});
  refresh();
})();
