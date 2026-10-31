/* Progressive enhancements: the application remains navigable without JavaScript. */
(() => {
  'use strict';
  document.documentElement.classList.add('js-enabled');
  const ready = () => {
    const toggle = document.querySelector('.nav-toggle');
    const nav = document.getElementById('primary-navigation');
    if (toggle && nav) {
      const close = () => { nav.classList.remove('is-open'); toggle.setAttribute('aria-expanded', 'false'); };
      toggle.addEventListener('click', () => {
        const open = !nav.classList.contains('is-open');
        nav.classList.toggle('is-open', open);
        toggle.setAttribute('aria-expanded', String(open));
      });
      document.addEventListener('keydown', event => {
        if (event.key === 'Escape' && nav.classList.contains('is-open')) { close(); toggle.focus(); }
      });
      nav.addEventListener('click', event => { if (event.target.closest('a')) close(); });
    }
    let sequence = 0;
    document.querySelectorAll('label:not([for])').forEach(label => {
      if (label.querySelector('input, select, textarea')) return;
      const row = label.closest('.form-row, .form-group, .filter-group') || label.parentElement;
      const field = row?.querySelector('input:not([type=hidden]), select, textarea');
      if (!field) return;
      if (!field.id) field.id = `app-field-${++sequence}`;
      label.htmlFor = field.id;
    });
    document.querySelectorAll('input[required]:not([type=hidden]), select[required], textarea[required]').forEach(field => {
      for (const label of field.labels || []) {
      if (!label.querySelector('.required-star') && !label.textContent.includes('*')) {
        const required = document.createElement('span');
        required.className = 'required-star';
        required.setAttribute('aria-hidden', 'true');
        required.textContent = ' *';
        label.append(required);
      }
      }
    });
    document.querySelectorAll('button[title], a[title]').forEach(control => {
      if (!control.textContent.trim() && !control.hasAttribute('aria-label')) control.setAttribute('aria-label', control.title);
    });
    document.querySelectorAll('input[type=file]').forEach(input => {
      input.style.display = 'block';
      input.classList.add('native-file-input');
      const wrappingLabel = input.closest('label.file-upload-button');
      if (wrappingLabel) {
        wrappingLabel.classList.remove('file-upload-button');
        wrappingLabel.classList.add('native-file-label');
        wrappingLabel.querySelectorAll('span').forEach(span => { span.hidden = true; });
      } else if (input.id) {
        document.querySelectorAll('label.file-upload-button').forEach(label => {
          if (label.htmlFor === input.id) label.hidden = true;
        });
      }
    });
    document.querySelectorAll('table').forEach(table => {
      table.querySelectorAll('thead th:not([scope])').forEach(th => th.scope = 'col');
      if (table.closest('.dashboard-chart')) return;
      const headings = Array.from(table.querySelectorAll('thead tr:first-child th')).map(th => th.textContent.trim());
      table.querySelectorAll('tbody tr').forEach(row => Array.from(row.cells).forEach((cell, index) => {
        if (cell.colSpan === 1 && !cell.hasAttribute('data-label') && headings[index]) cell.dataset.label = headings[index];
      }));
      const existing = table.closest('.table-region,.table-scroll');
      let wrapper;
      if (existing) {
        existing.classList.remove('table-scroll');
        existing.classList.add('table-region');
        existing.removeAttribute('tabindex');
        existing.setAttribute('aria-label', 'Таблица данных');
        wrapper = existing;
      } else {
        wrapper = document.createElement('div');
        wrapper.className = 'table-region';
        wrapper.setAttribute('role', 'region');
        wrapper.setAttribute('aria-label', 'Таблица данных');
        table.before(wrapper);
        wrapper.append(table);
      }
      table.classList.add('crm-table', 'crm-table--cards');
      // Keep every field visible. Switch the whole record to labelled blocks only
      // when the table cannot fit at a readable width; never hide columns or scroll.
      const wrapLongTokens = () => {
        const nodes = [];
        const walker = document.createTreeWalker(table, NodeFilter.SHOW_TEXT);
        let node;
        while ((node = walker.nextNode())) {
          const parent = node.parentElement;
          if (!parent?.closest('td.col-note,td.col-name,td.col-title,td.col-address')) continue;
          if (parent.closest('.long-token,a,button,input,textarea,select,option,script,style,svg,[role="button"]')) continue;
          if (/\S{33,}/u.test(node.textContent)) nodes.push(node);
        }
        for (const text of nodes) {
          const fragment = document.createDocumentFragment();
          for (const part of text.textContent.split(/(\S{33,})/u)) {
            if (/^\S{33,}$/u.test(part)) {
              const token = document.createElement('span');
              token.className = 'long-token';
              token.textContent = part;
              fragment.append(token);
            } else fragment.append(document.createTextNode(part));
          }
          text.replaceWith(fragment);
        }
      };
      let pending = false;
      const fit = () => {
        pending = false;
        if (wrapper.clientWidth < 1) return;
        table.querySelectorAll('tbody tr').forEach(row => Array.from(row.cells).forEach((cell, index) => {
          if (cell.colSpan === 1 && !cell.hasAttribute('data-label') && headings[index]) cell.dataset.label = headings[index];
        }));
        wrapLongTokens();
        table.classList.remove('is-card-layout');
        if (window.matchMedia('(max-width:1100px)').matches || table.scrollWidth > wrapper.clientWidth + 1) {
          table.classList.add('is-card-layout');
        }
      };
      const schedule = () => { if (!pending) { pending = true; requestAnimationFrame(fit); } };
      let previousWidth = -1;
      if (window.ResizeObserver) new ResizeObserver(entries => {
        const width = entries[0].contentRect.width;
        if (Math.abs(width - previousWidth) > 1) { previousWidth = width; schedule(); }
      }).observe(wrapper);
      else window.addEventListener('resize', schedule);
      if (window.MutationObserver) new MutationObserver(schedule).observe(table, {childList:true,subtree:true,characterData:true});
      if (document.fonts) document.fonts.ready.then(schedule);
      fit();
    });
    document.querySelectorAll('.error-message, .error-list, .alert-danger').forEach(el => { el.setAttribute('role', 'alert'); });
    document.querySelectorAll('.success-message, .alert-success').forEach(el => { el.setAttribute('role', 'status'); });
    document.querySelectorAll('pre').forEach(el => { el.tabIndex = 0; });
    document.querySelectorAll('form[data-confirm]').forEach(form => form.addEventListener('submit', event => {
      if (!window.confirm(form.dataset.confirm)) event.preventDefault();
    }));
  };
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', ready); else ready();
})();
