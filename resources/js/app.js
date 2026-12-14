// ListIt - single codebase front end.
// No token is stored in localStorage. Auth uses httpOnly cookie sessions.
document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('[data-confirm]').forEach((el) => {
    el.addEventListener('click', (event) => {
      if (!window.confirm(el.getAttribute('data-confirm'))) {
        event.preventDefault();
      }
    });
  });
  // Phase 3: filter drawer on tablet and phone. On desktop the drawer
  // is always visible, so the button is hidden by CSS and does nothing.
  document.querySelectorAll('[data-filter-toggle]').forEach((button) => {
    button.addEventListener('click', () => {
      const drawer = document.getElementById(button.getAttribute('aria-controls') || 'filter-drawer');
      if (!drawer) {
        return;
      }
      const open = drawer.classList.toggle('open');
      button.setAttribute('aria-expanded', open ? 'true' : 'false');
      button.textContent = open ? 'Hide Filters' : 'Filters';
    });
  });
  // Phase 3: gallery thumbnails switch the main photo on the detail page.
  document.querySelectorAll('.gallery-thumbs img').forEach((thumb) => {
    thumb.addEventListener('click', () => {
      const main = document.querySelector('.gallery-main');
      if (main) {
        main.src = thumb.src;
        main.alt = thumb.alt;
      }
      document.querySelectorAll('.gallery-thumbs img').forEach((img) => img.classList.remove('thumb-active'));
      thumb.classList.add('thumb-active');
    });
  });
});
