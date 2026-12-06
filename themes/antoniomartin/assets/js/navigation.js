(() => {
  const nav = document.querySelector('.site-header nav');
  if (!nav) return;
  const entries = [];
  function close(entry) {
    entry.li.classList.remove('is-open');
    entry.button.setAttribute('aria-expanded', 'false');
    entries.filter(e => entry.li !== e.li && entry.li.contains(e.li)).forEach(e => {
      e.li.classList.remove('is-open');
      e.button.setAttribute('aria-expanded', 'false');
    });
  }
  nav.querySelectorAll('li.menu-item-has-children').forEach((li, index) => {
    const menu = li.querySelector(':scope > .sub-menu');
    const link = li.querySelector(':scope > a');
    if (!menu || !link) return;
    menu.id = `am-submenu-${index}`;
    const button = document.createElement('button');
    button.type = 'button';
    button.className = 'submenu-toggle';
    button.setAttribute('aria-label', `Toggle submenu: ${link.textContent.trim()}`);
    button.setAttribute('aria-controls', menu.id);
    button.setAttribute('aria-expanded', 'false');
    button.innerHTML = '<svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m3 6 5 5 5-5"/></svg>';
    li.insertBefore(button, menu);
    const entry = {li, button};
    entries.push(entry);
    button.addEventListener('click', () => {
      if (li.classList.contains('is-open')) return close(entry);
      entries.filter(e => e.li !== li && !e.li.contains(li)).forEach(close);
      li.classList.add('is-open');
      button.setAttribute('aria-expanded', 'true');
    });
  });
  document.addEventListener('click', e => {
    if (!nav.contains(e.target)) entries.forEach(close);
  });
  nav.addEventListener('keydown', e => {
    if (e.key !== 'Escape') return;
    const entry = [...entries].reverse().find(x => x.li.contains(e.target) && x.li.classList.contains('is-open'));
    if (entry) { close(entry); entry.button.focus(); e.preventDefault(); }
  });
})();
