(() => {
  const cfg = window.WIN_PURCHASE || { fare: 0, initialQty: 1 };
  const baseUrl = cfg.baseUrl ?? (window.WIN_APP && window.WIN_APP.baseUrl) ?? '';
  const mnBtn = document.getElementById('mn');
  const plBtn = document.getElementById('pl');
  const qvEl = document.getElementById('qv');
  const qtyInput = document.getElementById('quantity');
  const calcEl = document.getElementById('calc');
  const ttEl = document.getElementById('tt');
  const form = document.getElementById('buyForm');

  if (!mnBtn || !plBtn || !qvEl || !qtyInput) return;

  let qty = Number(cfg.initialQty) || 1;
  const fare = Number(cfg.fare) || 0;

  function updateUI() {
    qvEl.textContent = String(qty);
    qtyInput.value = String(qty);
    if (calcEl) calcEl.textContent = `${fare.toFixed(3)} x ${qty}`;
    if (ttEl) ttEl.textContent = `${(fare * qty).toFixed(3)} TND`;
  }

  mnBtn.addEventListener('click', () => {
    qty = Math.max(1, qty - 1);
    updateUI();
  });

  plBtn.addEventListener('click', () => {
    qty = Math.min(10, qty + 1);
    updateUI();
  });

  if (form && window.fetch) {
    form.addEventListener('submit', async (e) => {
      const dateVal = document.getElementById('travel_date')?.value || '';
      const checked = form.querySelector('input[name="confirm_date"]')?.checked || false;
      const lineId = Number(form.querySelector('input[name="line_id"]')?.value || 0);
      if (!dateVal || !checked || qty < 1 || qty > 10) return;

      e.preventDefault();
      try {
        const res = await fetch(`${baseUrl}/api/tickets`, {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ line_id: lineId, travel_date: dateVal, quantity: qty })
        });
        if (res.ok) {
          const data = await res.json();
          if (data.ticket && data.ticket.ticket_code) {
            window.location.href = `${baseUrl}/tickets/${encodeURIComponent(data.ticket.ticket_code)}`;
            return;
          }
        }
      } catch (_) {}
      form.submit();
    });
  }

  updateUI();
})();