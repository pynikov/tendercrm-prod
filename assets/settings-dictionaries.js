/* Dictionary editors keep focus, field state and failures in the current view. */
(() => {
  'use strict';
  const section = document.querySelector('[data-dictionary-endpoint]');
  if (!section) return;
  const byId = id => document.getElementById(id);
  const row = (table, id) => byId(`row-${table}-${id}`);
  const feedback = (table, message = '', error = false) => {
    const area = byId(`dict-feedback-${table}`);
    area.textContent = message;
    area.hidden = !message;
    area.classList.toggle('is-error', error);
    area.setAttribute('role', error ? 'alert' : 'status');
  };
  const editor = (table, id, editing) => {
    const target = row(table, id);
    if (!target) return;
    for (const prefix of ['name', 'order']) byId(`${prefix}-${table}-${id}`).hidden = editing;
    for (const prefix of ['edit', 'edit-order']) byId(`${prefix}-${table}-${id}`).hidden = !editing;
    const terminal=byId(`terminal-${table}-${id}`),terminalInput=byId(`edit-terminal-${table}-${id}`);
    if(terminal)terminal.hidden=editing;if(terminalInput)terminalInput.hidden=!editing;
    for (const name of ['save', 'cancel']) byId(`${name}-${table}-${id}`).hidden = !editing;
    for (const name of ['edit', 'toggle', 'delete']) target.querySelector(`.btn-${name}`).hidden = editing;
    target.classList.toggle('is-editing', editing);
  };
  const request = async (table, payload) => {
    const block = section.querySelector(`[data-dictionary="${table}"]`);
    if (block.getAttribute('aria-busy') === 'true') return;
    const buttons = Array.from(block.querySelectorAll('button'));
    feedback(table);
    block.setAttribute('aria-busy', 'true');
    buttons.forEach(button => { button.disabled = true; });
    try {
      const response = await fetch(section.dataset.dictionaryEndpoint, {
        method: 'POST', credentials: 'same-origin',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': document.querySelector('meta[name=csrf-token]').content },
        body: JSON.stringify({ table, ...payload })
      });
      const data = await response.json();
      if (!response.ok || !data.success) throw new Error(data.error || 'Не удалось сохранить изменения. Повторите попытку.');
      section.dispatchEvent(new CustomEvent('settings:dictionary-saved', { bubbles: true, detail: { table } }));
      location.reload();
    } catch (error) {
      feedback(table, error instanceof SyntaxError || error instanceof TypeError ? 'Нет ответа от сервера. Проверьте соединение и повторите попытку.' : error.message, true);
    } finally {
      block.removeAttribute('aria-busy');
      buttons.forEach(button => { button.disabled = false; });
    }
  };
  window.showAddForm = table => {
    byId(`add-form-${table}`).hidden = false;
    byId(`add-button-${table}`).setAttribute('aria-expanded', 'true');
    byId(`new-name-${table}`).focus();
    feedback(table);
  };
  window.hideAddForm = table => {
    const form = byId(`add-form-${table}`);
    form.hidden = true;
    form.reset();
    byId(`add-button-${table}`).setAttribute('aria-expanded', 'false');
    byId(`add-button-${table}`).focus();
    feedback(table);
  };
  window.addDictItem = table => {
    const field = byId(`new-name-${table}`);
    if (!field.value.trim()) { field.setCustomValidity('Введите название'); field.reportValidity(); return; }
    field.setCustomValidity('');
    const terminal=byId(`new-terminal-${table}`);
    request(table, { action: 'add', name: field.value.trim(),...(terminal?{is_terminal:terminal.checked?1:0}:{}) });
  };
  window.editDictItem = (table, id) => {
    const target = row(table, id);
    target.dataset.originalName = byId(`edit-${table}-${id}`).value;
    target.dataset.originalOrder = byId(`edit-order-${table}-${id}`).value;
    const terminal=byId(`edit-terminal-${table}-${id}`);if(terminal)target.dataset.originalTerminal=String(terminal.checked);
    editor(table, id, true);
    byId(`edit-${table}-${id}`).focus();
    feedback(table);
  };
  window.cancelEdit = (table, id) => {
    const target = row(table, id);
    byId(`edit-${table}-${id}`).value = target.dataset.originalName;
    byId(`edit-order-${table}-${id}`).value = target.dataset.originalOrder;
    const terminal=byId(`edit-terminal-${table}-${id}`);if(terminal)terminal.checked=target.dataset.originalTerminal==='true';
    editor(table, id, false);
    target.querySelector('.btn-edit').focus();
    feedback(table);
  };
  window.saveDictItem = (table, id) => {
    const field = byId(`edit-${table}-${id}`);
    const order = byId(`edit-order-${table}-${id}`);
    field.setCustomValidity(field.value.trim() ? '' : 'Введите название');
    if (!field.reportValidity() || !order.reportValidity()) return;
    const terminal=byId(`edit-terminal-${table}-${id}`);
    request(table, { action: 'update', id, name: field.value.trim(), sort_order: order.value,...(terminal?{is_terminal:terminal.checked?1:0}:{}) });
  };
  window.toggleDictItem = (table, id, is_active) => request(table, { action: 'toggle', id, is_active });
  window.deleteDictItem = (table, id) => {
    if (confirm('Удалить значение справочника? Значение, используемое в записях, удалить нельзя.')) request(table, { action: 'delete', id });
  };
  section.addEventListener('input', event => { if (event.target instanceof HTMLInputElement) event.target.setCustomValidity(''); });
  section.addEventListener('keydown', event => {
    const block = event.target.closest('[data-dictionary]');
    if (!block) return;
    const table = block.dataset.dictionary;
    const editing = event.target.closest('tr.is-editing');
    if (event.key === 'Escape') {
      if (editing) { event.preventDefault(); cancelEdit(table, editing.id.split('-').at(-1)); }
      else if (event.target.closest('.dict-add-form')) { event.preventDefault(); hideAddForm(table); }
    } else if (event.key === 'Enter' && editing && event.target.matches('input')) {
      event.preventDefault(); saveDictItem(table, editing.id.split('-').at(-1));
    }
  });
})();
