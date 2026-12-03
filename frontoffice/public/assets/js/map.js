(() => {
  const data = window.WIN_MAP_DATA || { vehicles: [], stops: [], baseUrl: '' };
  const svg = document.getElementById('svg');
  const mchips = document.getElementById('mchips');
  const vc = document.getElementById('vc');
  const updEl = document.getElementById('upd');

  if (!svg || !vc) return;

  const W = 900;
  const H = 600;
  let vehicles = Array.isArray(data.vehicles) ? data.vehicles : [];
  let selectedIndex = 0;
  let filterType = '';

  const esc = (value) => String(value ?? '').replace(/[&<>"']/g, (ch) => ({
    '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
  }[ch]));
  const safeType = (t) => (['bus', 'metro', 'train', 'louage'].includes(t) ? t : 'bus');

  const statusColors = { A: '#0F9488', D: '#E59A00', S: '#E70013' };
  const statusNames = { A: 'Active', D: 'Disrupted', S: 'Suspended' };
  const badgeClasses = { A: 'ok', D: 'warn', S: 'bad' };

  function renderChips() {
    if (!mchips) return;
    const items = [['', 'All'], ['bus', 'Bus'], ['metro', 'Metro'], ['train', 'Train'], ['louage', 'Louage']];
    mchips.innerHTML = items.map(([k, t]) =>
      `<button class="chip ${filterType === k ? 'on' : ''}" data-f="${k}">${t}</button>`
    ).join('');
  }

  function renderMap() {
    let s = `<rect width="${W}" height="${H}" fill="var(--land)"/>`;
    s += `<path d="M${0.86 * W} 0H${W}V${H}H${0.8 * W}C${0.83 * W} ${0.7 * H} ${0.92 * W} ${0.4 * H} ${0.86 * W} 0Z" fill="var(--water)"/>`;
    [[0.12, 0.12, 0.14, 0.12], [0.42, 0.52, 0.08, 0.08], [0.66, 0.3, 0.06, 0.1], [0.08, 0.7, 0.16, 0.14]].forEach(([x, y, w, h]) => {
      s += `<rect x="${x * W}" y="${y * H}" width="${w * W}" height="${h * H}" rx="18" fill="var(--park)"/>`;
    });

    const filtered = vehicles.filter((v) => !filterType || v.transport_type === filterType);
    let vSvg = '';

    filtered.forEach((v) => {
      const idx = vehicles.indexOf(v);
      const t = Math.max(0, Math.min(1, Number(v.progress_t) || 0.2));
      const x = (0.18 + t * 0.62) * W;
      const y = (0.2 + ((idx * 19) % 55) / 100) * H;
      const col = statusColors[v.line_status] || '#0F9488';
      const isSel = idx === selectedIndex;

      vSvg += `<g class="veh" data-i="${idx}" transform="translate(${x},${y})">`;
      if (isSel) vSvg += `<circle r="30" fill="#0F9488" fill-opacity=".2"/>`;
      vSvg += `<circle r="${isSel ? 21 : 17}" fill="#fff"/>`;
      vSvg += `<circle r="${isSel ? 18 : 14}" fill="#0B2545" stroke="${col}" stroke-width="3"/>`;
      vSvg += `<use href="#g-${safeType(v.transport_type)}" x="-9" y="-9" width="18" height="18" fill="none" stroke="#fff" stroke-width="1.9"/>`;
      vSvg += `<rect x="14" y="-26" width="66" height="19" rx="9.5" fill="#fff"/>`;
      vSvg += `<text x="21" y="-13" font-family="Poppins" font-weight="700" font-size="11" fill="#0B2545">${Math.round(Number(v.speed_kmh) || 0)} km/h</text>`;
      vSvg += `</g>`;
    });

    svg.innerHTML = s + `<g id="veh">${vSvg}</g>`;
    renderCard();
  }

  function renderCard() {
    if (!vehicles.length) {
      vc.innerHTML = '<div>No active vehicles found.</div>';
      return;
    }
    const v = vehicles[selectedIndex] || vehicles[0];
    const st = v.line_status || 'A';
    const bClass = badgeClasses[st] || 'ok';
    const bText = statusNames[st] || 'Active';
    const speed = Math.max(1, Number(v.speed_kmh) || 25);
    const dist = Number(v.distance_km) || 10;
    const t = Number(v.progress_t) || 0;
    const dir = Number(v.direction) || 1;
    const leftKm = (dir > 0 ? (1 - t) : t) * dist;
    const eta = Math.max(1, Math.round((leftKm / speed) * 60));

    vc.innerHTML = `
      <div class="row">
        <span class="tile"><svg class="gl"><use href="#g-${safeType(v.transport_type)}"/></svg></span>
        <div>
          <h3 style="font-size:17px">${esc(v.line_name)} · ${esc(v.label)}</h3>
          <small style="color:var(--muted);font-weight:600;font-size:12.5px">${esc(v.origin_stop)} -&gt; ${esc(v.destination_stop)}</small>
        </div>
        <span class="badge ${bClass}">${bText}</span>
      </div>
      <div class="st3">
        <div><small>Speed</small><b>${Math.round(speed)} km/h</b></div>
        <div><small>Next stop</small><b>${esc(v.next_stop)}</b></div>
        <div><small>Arrives in</small><b>${eta} min</b></div>
      </div>
      <div class="pg"><i style="width:${(dir > 0 ? t : 1 - t) * 100}%"></i></div>
      <a class="btn sm" href="${esc(data.baseUrl)}/tickets/buy/${Number(v.line_id) || 0}">Buy ticket</a>
    `;
  }

  svg.addEventListener('pointerdown', (e) => {
    const g = e.target.closest('[data-i]');
    if (g) {
      selectedIndex = Number(g.dataset.i);
      renderMap();
    }
  });

  if (mchips) {
    mchips.addEventListener('click', (e) => {
      const btn = e.target.closest('[data-f]');
      if (!btn) return;
      filterType = btn.dataset.f || '';
      if (filterType && vehicles[selectedIndex]?.transport_type !== filterType) {
        const found = vehicles.findIndex((x) => x.transport_type === filterType);
        if (found >= 0) selectedIndex = found;
      }
      renderChips();
      renderMap();
    });
  }

  setInterval(async () => {
    if (!data.baseUrl) return;
    try {
      const res = await fetch(`${data.baseUrl}/api/map/positions`);
      if (!res.ok) return;
      const json = await res.json();
      if (Array.isArray(json.vehicles)) {
        vehicles = json.vehicles;
        if (updEl && json.updatedAt) updEl.textContent = `updated ${json.updatedAt}`;
        renderMap();
      }
    } catch (_) {}
  }, 2500);

  renderChips();
  renderMap();
})();