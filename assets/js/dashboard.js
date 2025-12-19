document.addEventListener('DOMContentLoaded', function () {
  function showView(name) {
    document.querySelectorAll('.view').forEach(v => v.classList.remove('active'));
    const el = document.getElementById('view-' + name);
    if (el) el.classList.add('active');
    document.querySelectorAll('[data-view]').forEach(b => b.classList.toggle('active', b.dataset.view === name));
  }

  const hasViews = document.querySelectorAll('.view').length > 0;

  document.querySelectorAll('[data-view]').forEach(btn => {
    btn.addEventListener('click', function (e) {
      const view = this.dataset.view;
      if (!view) return;

      // If current page has module views, just switch.
      if (hasViews) {
        e.preventDefault();
        showView(view);
        return;
      }

      // No views on this page (e.g. settings or other page) — navigate to index and request the view.
      // Use location.href so user lands on the dashboard with requested view.
      const target = 'index.php?view=' + encodeURIComponent(view);
      window.location.href = target;
    });
  });

  // On load, if a view is requested via ?view=NAME or hash, show it when views exist.
  const params = new URLSearchParams(window.location.search);
  const requested = params.get('view') || (window.location.hash ? window.location.hash.replace('#', '') : null);
  if (requested && hasViews) {
    showView(requested);
  }

  // default
  if (hasViews && !document.querySelector('.view.active')) showView('dashboard');
});
