(() => {
  document.querySelectorAll('form[data-confirm]').forEach((form) => {
    form.addEventListener('submit', (e) => {
      const msg = form.getAttribute('data-confirm') || 'Confirmer cette action ?';
      if (!window.confirm(msg)) {
        e.preventDefault();
      }
    });
  });

  const searchInput = document.getElementById('boFilterInput');
  const table = document.getElementById('boFilterTable');
  if (searchInput && table) {
    searchInput.addEventListener('input', () => {
      const q = searchInput.value.trim().toLowerCase();
      table.querySelectorAll('tbody tr').forEach((tr) => {
        const txt = tr.textContent.toLowerCase();
        tr.style.display = (!q || txt.includes(q)) ? '' : 'none';
      });
    });
  }
})();