/* Keep GET filter forms usable without JavaScript; enhance their existing DOM in place. */
(() => {
  'use strict';

  const enhanceFilters = () => {
    const query = new URLSearchParams(window.location.search);
    const selector = '.filters-form, form.filter-form, form.filters-form-inner, form.executors-filters-form, form.contracts-filters-form, form.bankg-filters-form';
    let sequence = 0;

    document.querySelectorAll(selector).forEach(panel => {
      // An outer .filters-form contains its form: disclose the entire panel once.
      if (panel.closest('.filter-disclosure') || panel.parentElement?.closest(selector)) return;
      const form = panel.matches('form') ? panel : panel.querySelector('form');
      if (!form || form.method.toLowerCase() !== 'get') return;

      const activeNames = new Set();
      for (const field of form.elements) {
        const name = field.name;
        if (!name || field.disabled || !query.has(name)) continue;
        // Sorting/pagination and "all months" do not restrict the result set.
        if (/^(?:sort(?:_|$)|page$|per_page$|csrf_token$|show_all_months$)/.test(name)) continue;
        if (!field.matches('input, select, textarea') || /^(?:hidden|submit|reset|button|image|file)$/.test(field.type)) continue;
        if (/^(?:checkbox|radio)$/.test(field.type) && !field.checked) continue;
        // The applied URL remains authoritative even if an archived dictionary
        // option is no longer rendered, or the user has entered an unsaved draft.
        if (query.getAll(name).some(value => value !== '')) activeNames.add(name);
      }

      const disclosure = document.createElement('div');
      disclosure.className = 'filter-disclosure';
      const button = document.createElement('button');
      button.type = 'button';
      button.className = 'filter-toggle ui-btn';
      button.textContent = activeNames.size ? `Фильтры · ${activeNames.size}` : 'Фильтры';
      do { sequence += 1; } while (document.getElementById(`registry-filter-panel-${sequence}`));
      if (!panel.id) panel.id = `registry-filter-panel-${sequence}`;
      button.setAttribute('aria-controls', panel.id);
      button.setAttribute('aria-expanded', 'false');

      panel.before(disclosure);
      disclosure.append(button, panel);
      panel.classList.add('filter-panel');
      panel.hidden = true;
      panel.inert = true;

      button.addEventListener('click', () => {
        const expanded = button.getAttribute('aria-expanded') !== 'true';
        panel.hidden = !expanded;
        panel.inert = !expanded;
        button.setAttribute('aria-expanded', String(expanded));
      });
      // Native buttons already support Enter/Space. Escape returns focus safely.
      panel.addEventListener('keydown', event => {
        if (event.key !== 'Escape' || event.defaultPrevented) return;
        panel.hidden = true;
        panel.inert = true;
        button.setAttribute('aria-expanded', 'false');
        button.focus();
        event.preventDefault();
      });
    });
  };

  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', enhanceFilters, {once: true});
  else enhanceFilters();
})();
