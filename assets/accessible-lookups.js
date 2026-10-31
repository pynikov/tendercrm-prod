/* Keyboard/ARIA adapter; data loading and selection remain owned by each module. */
(() => {
  'use strict';
  const bindings = [
    ['customer_search', 'search-suggestions', ':scope > li'],
    ['customer-input', 'customer-suggestions', ':scope > .autocomplete-item'],
    ['tender-input', 'tender-suggestions', ':scope > .autocomplete-item'],
    ['customer_query', 'search_result', '.lookup-results > li > button', 'btnSearchCustomer'],
    ['platform_query', 'platform_result', '.lookup-results > li > button', 'btnSearchPlatform'],
  ];
  const init = () => {
    for (const [inputId, listId, selector, buttonId] of bindings) {
      const input = document.getElementById(inputId);
      const list = document.getElementById(listId);
      if (!input || !list || list.dataset.comboboxController) continue;
      const button = buttonId ? document.getElementById(buttonId) : null;
      const hasMessages = Boolean(buttonId);
      let active = -1;
      let sequence = 0;
      let awaitingFresh = false;
      let dismissed = false;
      const items = () => Array.from(list.querySelectorAll(selector));
      const label = input.labels?.[0]?.textContent.replace(/\s+/g, ' ').trim() || input.placeholder || 'Поиск';
      list.dataset.comboboxController = inputId;
      list.setAttribute('role', 'listbox');
      list.setAttribute('aria-label', 'Варианты: ' + label);
      input.setAttribute('role', 'combobox');
      input.setAttribute('aria-autocomplete', 'list');
      input.setAttribute('aria-haspopup', 'listbox');
      input.setAttribute('aria-controls', listId);
      input.setAttribute('aria-expanded', 'false');
      input.setAttribute('autocomplete', 'off');
      const status = document.createElement('span');
      status.className = 'sr-only';
      status.setAttribute('role', 'status');
      status.setAttribute('aria-live', 'polite');
      status.setAttribute('aria-atomic', 'true');
      input.insertAdjacentElement('afterend', status);

      const select = index => {
        const options = items();
        list.setAttribute('role', hasMessages && options.length === 0 ? 'status' : 'listbox');
        active = index >= 0 && index < options.length ? index : -1;
        options.forEach((option, optionIndex) => {
          option.setAttribute('aria-selected', String(optionIndex === active));
        });
        if (active >= 0) {
          input.setAttribute('aria-activedescendant', options[active].id);
          options[active].scrollIntoView({ block: 'nearest', inline: 'nearest' });
        } else input.removeAttribute('aria-activedescendant');
      };
      const hide = (userDismissed = true) => {
        if (userDismissed) dismissed = true;
        list.hidden = true;
        input.setAttribute('aria-expanded', 'false');
        select(-1);
        status.textContent = '';
      };
      const sync = records => {
        if (records?.some(record => record.type === 'childList')) awaitingFresh = false;
        const options = items();
        list.querySelectorAll('.lookup-results, .lookup-results > li').forEach(node => node.setAttribute('role', 'presentation'));
        options.forEach(option => {
          if (!option.id) option.id = listId + '-option-' + (++sequence);
          option.setAttribute('role', 'option');
          option.tabIndex = -1;
        });
        const expanded = options.length > 0 && !awaitingFresh && !dismissed && list.style.display !== 'none';
        // Button-driven lookups also render useful loading/empty/selected messages.
        const messageVisible = hasMessages && list.children.length > 0 && !awaitingFresh && !dismissed;
        list.hidden = !expanded && !messageVisible;
        input.setAttribute('aria-expanded', String(expanded));
        if (!expanded || active >= options.length) active = -1;
        select(active);
        const announcement = expanded ? 'Найдено вариантов: ' + options.length + '. Используйте стрелки и Enter для выбора.' : '';
        if (status.textContent !== announcement) status.textContent = announcement;
      };
      const observer = new MutationObserver(sync);
      // Our ARIA, ID, class and hidden changes are deliberately not observed.
      observer.observe(list, { childList: true, subtree: true, attributes: true, attributeFilter: ['style'] });
      input.addEventListener('input', () => {
        awaitingFresh = true;
        dismissed = false;
        hide(false);
      }, true);
      input.addEventListener('focus', () => {
        if (!awaitingFresh) { dismissed = false; sync(); }
      });
      input.addEventListener('blur', event => {
        if (!list.contains(event.relatedTarget)) hide();
      });
      input.addEventListener('keydown', event => {
        const options = items();
        if ((event.key === 'ArrowDown' || event.key === 'ArrowUp') && options.length && !awaitingFresh) {
          event.preventDefault();
          event.stopImmediatePropagation();
          dismissed = false;
          sync();
          if (input.getAttribute('aria-expanded') !== 'true') return;
          select(event.key === 'ArrowDown' ? (active + 1) % options.length : (active < 0 ? options.length - 1 : (active - 1 + options.length) % options.length));
        } else if (event.key === 'Enter' && input.getAttribute('aria-expanded') === 'true' && options.length && !awaitingFresh) {
          event.preventDefault();
          event.stopImmediatePropagation();
          options[active >= 0 ? active : 0].click();
          hide();
          input.focus({ preventScroll: true });
        } else if (event.key === 'Escape' && (!list.hidden || awaitingFresh)) {
          event.preventDefault();
          event.stopImmediatePropagation();
          hide();
        } else if (event.key === 'Tab') {
          // Leaving the field never confirms an unselected hidden identifier.
          hide();
        }
      }, true);
      list.addEventListener('mousedown', event => {
        if (items().some(option => option === event.target || option.contains(event.target))) event.preventDefault();
      });
      if (button) button.addEventListener('click', () => {
        dismissed = false;
        awaitingFresh = true;
        hide(false);
        input.focus({ preventScroll: true });
      }, true);
      document.addEventListener('pointerdown', event => {
        if (event.target !== input && !list.contains(event.target) && !button?.contains(event.target)) hide();
      });
      sync();
    }
  };
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init); else init();
})();
