const menuTrigger = document.querySelector('.hh-menu-small');
const menuDialog = document.getElementById('hh-mobile-navigation');

if (menuTrigger && typeof menuDialog?.showModal === 'function') {
  const summary = menuTrigger.querySelector('summary');
  const mobile = window.matchMedia('(max-width: 740px)');

  // The original disclosure remains usable when modal dialogs or JavaScript are unavailable.
  menuDialog.append(menuTrigger.querySelector('nav'));
  summary.setAttribute('aria-haspopup', 'dialog');
  summary.setAttribute('aria-controls', menuDialog.id);

  menuTrigger.addEventListener('toggle', () => {
    if (mobile.matches && menuTrigger.open && !menuDialog.open) {
      menuDialog.showModal();
    }
  });

  menuDialog.addEventListener('close', () => {
    menuTrigger.open = false;
  });

  menuDialog.addEventListener('click', (event) => {
    if (event.target.closest('a[href]')) menuDialog.close();
  });

  mobile.addEventListener('change', () => {
    if (!mobile.matches && menuDialog.open) menuDialog.close();
  });
}
