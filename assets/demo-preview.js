/* Public demonstration: inspect ordinary forms without enabling mutations. */
document.addEventListener('DOMContentLoaded', () => {
  if (document.body.dataset.demoPreview !== '1') return;
  for (const form of document.querySelectorAll('form[method="post"]')) {
    const action = new URL(form.action, location.href);
    if (action.origin === location.origin && action.pathname === '/logout.php') continue;
    if (form.querySelector('fieldset[data-demo-readonly]')) continue;
    const fieldset = document.createElement('fieldset');
    fieldset.disabled = true;
    fieldset.dataset.demoReadonly = '1';
    fieldset.style.cssText = 'min-width:0;width:100%;border:0;padding:0;margin:0';
    while (form.firstChild) fieldset.append(form.firstChild);
    form.append(fieldset);
  }
});
