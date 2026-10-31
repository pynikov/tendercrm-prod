document.addEventListener('DOMContentLoaded', () => {
  const pairs = [['customer_search','customer_id'],['customer-input','customer_id'],['customer_query','customers_id'],['tender-input','tender_id'],['platform_query','torgovaya_ploshchadka_id']];
  for (const [inputId, hiddenId] of pairs) {
    const input = document.getElementById(inputId), hidden = document.getElementById(hiddenId);
    if (!input || !hidden) continue;
    input.addEventListener('input', () => {
      hidden.value = '';
      input.setCustomValidity('');
      if (inputId === 'customer-input' && document.getElementById('tender_id')) {
        document.getElementById('tender_id').value = '';
        document.getElementById('tender-input').value = '';
        const list = document.getElementById('tender-suggestions');
        if (list) { list.replaceChildren(); list.style.display = 'none'; }
      }
    }, true);
    input.form?.addEventListener('submit', event => {
      if (event.submitter?.name === '_save_draft' || input.form.querySelector('[name=record_state]')?.value === 'draft') { input.setCustomValidity(''); return; }
      if (input.value.trim() && !hidden.value) {
        input.setCustomValidity('Выберите запись из результатов поиска.');
        event.preventDefault(); input.reportValidity();
      } else input.setCustomValidity('');
    });
  }
  document.addEventListener('keydown', event => {
    const item = event.target.closest('.autocomplete-item,.search-suggestions li');
    if (item && !item.closest('[data-combobox-controller]') && ['Enter',' '].includes(event.key)) { event.preventDefault(); item.click(); }
    if (event.key === 'Escape') document.querySelectorAll('.autocomplete-list,.search-suggestions').forEach(list => list.style.display='none');
  });
  const improve = () => document.querySelectorAll('.autocomplete-item,.search-suggestions li').forEach(item => {
    if (item.closest('[data-combobox-controller]')) return;
    item.tabIndex=0; item.setAttribute('role','option');
  });
  const observer = new MutationObserver(improve);
  document.querySelectorAll('.autocomplete-list,.search-suggestions').forEach(list => { list.setAttribute('role','listbox'); observer.observe(list,{childList:true}); });
});

/* One form contract: drafts, explicit transfer and unsaved work. Nothing is persisted locally. */
document.addEventListener('DOMContentLoaded', () => {
  const forms=[...document.forms].filter(form=>form.querySelector('[name=_business_section]'));
  const entries=new Map();
  for(const form of forms){
    const identity=form.querySelector('[data-business-identity]')?.value;
    const state=form.querySelector('[name=record_state]');
    const fields=[...form.elements].filter(field=>field.name&&!['submit','button','reset'].includes(field.type)&&!['csrf_token','_revision','return_to','_business_section'].includes(field.name));
    const required=new Map(fields.map(field=>[field,field.required||field.hasAttribute('data-required-active')]));
    const value=field=>field.type==='file'?[...field.files||[]].map(file=>`${file.name}:${file.size}:${file.lastModified}`).join('|'):['checkbox','radio'].includes(field.type)?field.checked:field.value;
    const applyState=()=>{
      const draft=state?.value==='draft';
      for(const field of fields){field.required=field.name===identity||(!draft&&required.get(field));if(draft)field.setCustomValidity?.('');}
      if(identity){const target=form.elements.namedItem(identity);if(target)target.required=true;}
      const mode=form.querySelector('[name=identifier_mode]');
      if(mode)for(const name of ['inn','ogrn']){const field=form.elements.namedItem(name);if(field){field.required=!draft&&mode.value==='ru';field.disabled=mode.value!=='ru';}}
      const grant=form.querySelector('[data-account-grant]');
      if(grant)form.querySelectorAll('[data-account-grant-required]').forEach(field=>{field.required=grant.checked;field.disabled=!grant.checked;});
      const guarantee=form.querySelector('[name=guarantee_type]'),contract=form.querySelector('[name=contract_id]');
      if(guarantee){const needed=!draft&&(guarantee.value==='application'||!contract?.value);for(const field of form.querySelectorAll('#tender-input,#tender_id'))field.required=needed;}
      for(const field of fields)for(const label of field.labels||[])label.querySelectorAll('.required-star').forEach(star=>{star.hidden=!field.required||field.disabled;});
    };
    applyState();
    const original=new Map(fields.map(field=>[field,value(field)]));
    const rejected=Boolean(form.closest('.form-container')?.querySelector('.form-errors'));
    const entry={submitted:false,dirty:()=>rejected||fields.some(field=>original.get(field)!==value(field))};entries.set(form,entry);
    const refresh=()=>{form.dataset.unsavedChanges=String(entry.dirty());const notice=form.querySelector('[data-business-unsaved]');if(notice)notice.hidden=!entry.dirty();};
    form.addEventListener('input',refresh);form.addEventListener('change',()=>{applyState();refresh();});form.addEventListener('reset',()=>queueMicrotask(()=>{applyState();refresh();}));
    form.querySelector('[name=_save_draft]')?.addEventListener('click',()=>{if(state){state.value='draft';state.dispatchEvent(new Event('change',{bubbles:true}));}});
    const transfer=form.querySelector('[data-contact-transfer]'),company=form.querySelector('select[name=customer_id]'),fixed=form.querySelector('input[type=hidden][data-original-company]');
    if(transfer&&company&&fixed){const update=()=>{company.disabled=!transfer.checked;fixed.disabled=transfer.checked;if(!transfer.checked)company.value=fixed.value;refresh();};transfer.addEventListener('change',update);update();}
    const setValue=(selector,value)=>{const field=form.querySelector(selector);if(field)field.value=value??'';};
    form.querySelectorAll('.business-workflow-fields select[name=tender_id],.business-workflow-fields select[name=commercial_offer_id],.business-workflow-fields select[name=contract_id]').forEach(select=>select.addEventListener('change',()=>{
      const option=select.selectedOptions[0];if(!select.value||!option?.dataset.customerId)return;
      setValue('[name=customer_id]',option.dataset.customerId);setValue('[name=customers_id]',option.dataset.customerId);
      for(const id of ['customer_search','customer-input','customer_query'])setValue('#'+id,option.dataset.customerLabel);
      if(option.dataset.tenderId){setValue('[name=tender_id]',option.dataset.tenderId);setValue('#tender-input',option.dataset.tenderLabel);}
      applyState();form.dispatchEvent(new Event('input',{bubbles:true}));
    }));
    form.addEventListener('submit',event=>{
      if(transfer?.checked&&company?.value!==fixed?.value){const previous=form.querySelector('[data-original-company-name]')?.textContent||'исходной компании';const next=company.selectedOptions[0]?.textContent||'другой компании';if(!confirm(`Перенести контакт из «${previous.trim()}» в «${next.trim()}»? Связь будет изменена, запись и история сохранятся.`)){event.preventDefault();return;}}
      queueMicrotask(()=>{if(!event.defaultPrevented)entry.submitted=true;});
    });
    refresh();
  }
  window.addEventListener('beforeunload',event=>{if([...entries.values()].some(entry=>!entry.submitted&&entry.dirty())){event.preventDefault();event.returnValue='';}});
  document.querySelector('.nav-logout-form')?.addEventListener('submit',event=>{
    const dirty=[...entries.values()].filter(entry=>!entry.submitted&&entry.dirty());
    if(!dirty.length)return;
    if(!confirm('Есть несохранённые изменения. Выйти из аккаунта и отказаться от черновика?')){event.preventDefault();return;}
    dirty.forEach(entry=>{entry.submitted=true;});
  });
});
