document.addEventListener('DOMContentLoaded', () => {
  const name=document.getElementById('fio_otvetstvennogo');
  const position=document.getElementById('dolzhnost');
  const form=name?.form;
  if (!form || !position || position.form!==form) return;
  const customer=form.querySelector('select[name="customer_id"]');
  const fields=[[name,'error_fio','Укажите ФИО контактного лица.'],[position,'error_dolzhnost','Укажите должность.']];
  if(customer)fields.push([customer,'error_customer','Выберите заказчика.']);

  function validate(field,errorId,message) {
    const invalid=!field.disabled&&field.required&&(field.value.trim()==='' || (field.tagName==='SELECT' && field.value==='0'));
    let error=form.querySelector('#'+errorId);
    if(!error){error=document.createElement('div');error.id=errorId;error.className='error-message';error.textContent=message;field.insertAdjacentElement('afterend',error);}
    error.setAttribute('aria-live','polite');error.hidden=!invalid;error.classList.toggle('show',invalid);
    field.classList.toggle('error',invalid);
    const descriptions=new Set((field.getAttribute('aria-describedby')||'').split(/\s+/).filter(Boolean));
    if(invalid){field.setAttribute('aria-invalid','true');descriptions.add(errorId);}
    else{field.removeAttribute('aria-invalid');descriptions.delete(errorId);}
    if(descriptions.size)field.setAttribute('aria-describedby',[...descriptions].join(' '));else field.removeAttribute('aria-describedby');
    return !invalid;
  }
  for(const [field,errorId,message] of fields){
    field.addEventListener('blur',()=>validate(field,errorId,message));
    field.addEventListener('invalid',()=>validate(field,errorId,message));
    const clear=()=>{if(field.getAttribute('aria-invalid')==='true')validate(field,errorId,message);};
    field.addEventListener('input',clear);field.addEventListener('change',clear);
  }
  form.addEventListener('submit',event=>{
    let first;
    for(const [field,errorId,message] of fields)if(!validate(field,errorId,message))first ||= field;
    if(first){event.preventDefault();first.focus();first.scrollIntoView({behavior:'smooth',block:'center'});}
  });
});
