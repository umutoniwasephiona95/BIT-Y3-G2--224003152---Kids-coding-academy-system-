// Kids Coding Academy - vanilla JS: validation, Fetch/JSON live search, inline progress update.
(() => {
  'use strict';
  const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';

  // ---------- Fetch wrapper: one definition of success ----------
  async function api(url, options = {}) {
    const response = await fetch(url, { ...options, headers: { Accept: 'application/json', ...(options.headers || {}) } });
    let body = {};
    try { body = await response.json(); } catch (_) { /* non-JSON body */ }
    if (!response.ok) throw new Error(body.message || `Request failed (${response.status})`);
    return body;
  }

  // ---------- Mobile nav ----------
  const toggle = document.querySelector('.nav-toggle');
  toggle?.addEventListener('click', () => {
    const open = document.getElementById('main-nav').classList.toggle('open');
    toggle.setAttribute('aria-expanded', String(open));
  });

  // ---------- Client-side validation (server still re-validates everything) ----------
  document.querySelectorAll('form[data-validate]').forEach((form) => {
    form.noValidate = true;
    const check = (field) => {
      field.setCustomValidity('');
      if (field.dataset.match) {
        const other = form.elements[field.dataset.match];
        if (other && field.value !== other.value) field.setCustomValidity('Passwords do not match.');
      }
      if (field.name === 'password' && field.value && field.minLength > 0 && !(/[A-Za-z]/.test(field.value) && /\d/.test(field.value))) {
        field.setCustomValidity('Password must contain a letter and a digit.');
      }
      const msg = field.checkValidity() ? '' : field.validationMessage;
      field.classList.toggle('invalid', msg !== '');
      const slot = field.closest('.field')?.querySelector('.field-error');
      if (slot) slot.textContent = msg;
      return msg === '';
    };
    form.addEventListener('submit', (ev) => {
      let ok = true;
      form.querySelectorAll('input:not([type=hidden]), select, textarea').forEach((f) => { if (!check(f)) ok = false; });
      if (!ok) { ev.preventDefault(); form.querySelector('.invalid')?.focus(); }
    });
    form.addEventListener('blur', (ev) => { if (ev.target.matches?.('input, select, textarea')) check(ev.target); }, true);
  });

  // ---------- Confirm destructive actions (works for dynamically added forms too) ----------
  document.addEventListener('submit', (ev) => {
    const msg = ev.target.dataset?.confirm;
    if (msg && !window.confirm(msg)) ev.preventDefault();
  });

  // ---------- DOM helpers (textContent only: no HTML injection) ----------
  function el(tag, attrs = {}, ...children) {
    const node = document.createElement(tag);
    for (const [k, v] of Object.entries(attrs)) {
      if (k === 'class') node.className = v; else node.setAttribute(k, v);
    }
    children.forEach((c) => node.append(c));
    return node;
  }
  const link = (text, route, id, cls = '') => el('a', { href: `index.php?route=${route}&id=${encodeURIComponent(id)}`, ...(cls ? { class: cls } : {}) }, text);
  function deleteForm(route, field, id, confirmText, label = 'Delete') {
    return el('form', { class: 'inline', method: 'post', action: `index.php?route=${route}`, 'data-confirm': confirmText },
      el('input', { type: 'hidden', name: 'csrf', value: csrf }),
      el('input', { type: 'hidden', name: field, value: id }),
      el('button', { class: 'btn btn-sm btn-danger', type: 'submit' }, label));
  }
  const emptyRow = (cols, text) => el('tr', {}, el('td', { colspan: String(cols), class: 'empty' }, text));

  const renderers = {
    courses: (rows) => rows.length ? rows.map((c) => el('tr', {},
      el('td', {}, link(c.title, 'course-show', c.course_id)),
      el('td', {}, c.age_group), el('td', {}, c.instructor), el('td', {}, String(c.enrolled)),
      el('td', { class: 'actions' },
        link('View', 'course-show', c.course_id, 'btn btn-sm btn-ghost'),
        ...(c.can_edit ? [link('Edit', 'course-form', c.course_id, 'btn btn-sm btn-ghost'),
          deleteForm('course-delete', 'course_id', c.course_id, 'Delete this course and its enrolments?')] : [])))) : [emptyRow(5, 'No courses found.')],

    students: (rows) => rows.length ? rows.map((s) => el('tr', {},
      el('td', {}, link(s.full_name, 'student-show', s.student_id)),
      el('td', {}, s.dob), el('td', {}, s.parent_phone), el('td', {}, String(s.enrolled)),
      el('td', { class: 'actions' },
        link('Edit', 'student-form', s.student_id, 'btn btn-sm btn-ghost'),
        ...(s.can_delete ? [deleteForm('student-delete', 'student_id', s.student_id, 'Delete this student and their enrolments?')] : [])))) : [emptyRow(5, 'No students found.')],

    enrolments: (rows) => rows.length ? rows.map((r) => el('tr', {},
      el('td', {}, link(r.student_name, 'student-show', r.student_id)),
      el('td', {}, link(r.course_title, 'course-show', r.course_id)),
      el('td', {}, String(r.enrolled_at).slice(0, 10)),
      el('td', {},
        el('input', { class: 'progress-range', type: 'range', min: '0', max: '100', step: '5', value: String(r.progress_pct), 'data-id': r.enrolment_id, 'data-saved': r.progress_pct, 'aria-label': 'Progress', ...(r.can_manage ? {} : { disabled: '' }) }),
        el('output', {}, `${r.progress_pct}%`)),
      el('td', { class: 'actions' },
        ...(r.can_manage ? [link('Edit', 'enrolment-form', r.enrolment_id, 'btn btn-sm btn-ghost'),
          deleteForm('enrolment-delete', 'enrolment_id', r.enrolment_id, 'Remove this enrolment?', 'Remove')]
          : [el('span', { class: 'muted' }, 'View only')])))) : [emptyRow(5, 'No enrolments found.')],
  };

  // ---------- Live search: debounce + AbortController + loading/success/error states ----------
  const input = document.querySelector('input[data-live]');
  if (input) {
    const status = document.getElementById('live-status');
    const target = document.querySelector(input.dataset.target);
    const table = target.closest('table');
    const render = renderers[input.dataset.render];
    let timer, controller;
    const say = (text, type = '') => { status.textContent = text; status.className = `status ${type}`.trim(); };

    input.addEventListener('input', () => {
      clearTimeout(timer);
      timer = setTimeout(async () => {
        controller?.abort();                       // ignore obsolete requests
        controller = new AbortController();
        table.classList.add('loading');
        say('Searching...');
        try {
          const result = await api(`index.php?route=${input.dataset.endpoint}&q=${encodeURIComponent(input.value.trim())}`, { signal: controller.signal });
          target.replaceChildren(...render(result.data));
          say(`${result.meta.count} result${result.meta.count === 1 ? '' : 's'}`, 'success');
        } catch (err) {
          if (err.name === 'AbortError') return;
          say(err.message, 'error');
        } finally {
          table.classList.remove('loading');
        }
      }, 300);
    });
  }

  // ---------- Inline progress update (POST JSON + CSRF header) ----------
  document.addEventListener('input', (ev) => {
    if (ev.target.matches('.progress-range')) ev.target.nextElementSibling.textContent = `${ev.target.value}%`;
  });
  document.addEventListener('change', async (ev) => {
    const range = ev.target;
    if (!range.matches('.progress-range')) return;
    const status = document.getElementById('live-status');
    const out = range.nextElementSibling;
    try {
      const result = await api('index.php?route=api-progress', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': csrf },
        body: JSON.stringify({ enrolment_id: Number(range.dataset.id), progress_pct: Number(range.value) }),
      });
      range.dataset.saved = result.data.progress_pct;
      if (status) { status.textContent = 'Progress saved.'; status.className = 'status success'; }
    } catch (err) {
      range.value = range.dataset.saved;           // roll back the UI
      out.textContent = `${range.value}%`;
      if (status) { status.textContent = err.message; status.className = 'status error'; }
    }
  });
})();