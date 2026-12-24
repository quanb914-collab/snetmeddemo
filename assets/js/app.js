(() => {
  const CFG = window.SNETMED_CONFIG || {};

  const SVG_ICONS = {
    hero: '<circle cx="62" cy="54" r="24" fill="#fff" opacity=".92"/><path d="M24 116c6-22 24-34 38-34s32 12 38 34" fill="#fff" opacity=".92"/><rect x="128" y="34" width="66" height="66" rx="16" fill="#fff" opacity=".18"/><path d="M161 48v38M142 67h38" stroke="#fff" stroke-width="8" stroke-linecap="round"/>',
    'noi-tong-quat': '<path d="M56 38v28a26 26 0 0 0 52 0V38" fill="none" stroke="#0058c6" stroke-width="7" stroke-linecap="round"/><circle cx="136" cy="76" r="16" fill="#0d9488" opacity=".85"/>',
    'ngoai-khoa': '<rect x="44" y="42" width="132" height="68" rx="16" fill="#fff" opacity=".75"/><path d="M110 54v44M88 76h44" stroke="#0058c6" stroke-width="8" stroke-linecap="round"/>',
    'nhi-khoa': '<circle cx="110" cy="68" r="34" fill="#fff" opacity=".85"/><circle cx="98" cy="62" r="4" fill="#0e2954"/><circle cx="122" cy="62" r="4" fill="#0e2954"/><path d="M96 78q14 12 28 0" fill="none" stroke="#0d9488" stroke-width="5" stroke-linecap="round"/>',
    'san-phu-khoa': '<path d="M110 108s-36-22-36-46a20 20 0 0 1 36-12 20 20 0 0 1 36 12c0 24-36 46-36 46z" fill="#0058c6" opacity=".85"/>',
    news: '<rect x="52" y="34" width="116" height="82" rx="12" fill="#fff" opacity=".85"/><line x1="72" y1="58" x2="148" y2="58" stroke="#0058c6" stroke-width="6" stroke-linecap="round"/><line x1="72" y1="78" x2="132" y2="78" stroke="#0d9488" stroke-width="6" stroke-linecap="round"/>',
    map: '<path d="M110 26c-22 0-38 16-38 37 0 28 38 61 38 61s38-33 38-61c0-21-16-37-38-37z" fill="#0058c6"/><circle cx="110" cy="62" r="13" fill="#fff"/>'
  };

  function renderArt() {
    document.querySelectorAll('[data-art]').forEach((el) => {
      const kind = el.dataset.art || 'noi-tong-quat';
      const label = el.dataset.label || '';
      const body = SVG_ICONS[kind] || SVG_ICONS['noi-tong-quat'];
      el.innerHTML = `<div class="svg-wrap"><svg viewBox="0 0 220 140" role="img">${body}</svg>${label ? `<span class="svg-caption">${label}</span>` : ''}</div>`;
    });
  }

  function renderConfigInfo() {
    const contactBox = document.getElementById('contact-info-box');
    if (contactBox) {
      contactBox.innerHTML = `
        <strong>Văn phòng đại diện ${CFG.company || 'Snettech'} tại Việt Nam</strong>
        <p class="card-text">${CFG.address || ''}</p>
        <p class="card-text">Hotline: ${CFG.hotlineVN || ''} · JP: ${CFG.hotlineJP || ''}</p>
        <p class="card-text">${CFG.email || ''} · ${CFG.website || ''} · ${CFG.facebook || ''}</p>
      `;
    }

    const selectEl = document.getElementById('specialty-select');
    if (selectEl && Array.isArray(CFG.specialties)) {
      const current = selectEl.value;
      selectEl.innerHTML = '<option value="">Chọn chuyên khoa</option>' +
        CFG.specialties.map((s) => `<option value="${s}">${s}</option>`).join('');
      if (current) selectEl.value = current;
    }

    const params = new URLSearchParams(location.search);
    const preSpec = params.get('chuyen-khoa');
    if (preSpec && selectEl) {
      for (const opt of selectEl.options) {
        if (opt.value === preSpec) { selectEl.value = preSpec; break; }
      }
    }
  }

  function initNav() {
    const btn = document.querySelector('.nav-toggle');
    const nav = document.querySelector('.nav');
    if (btn && nav) btn.addEventListener('click', () => nav.classList.toggle('open'));
  }

  function initFilters() {
    document.querySelectorAll('.filters').forEach((bar) => {
      const grid = document.getElementById(bar.dataset.target);
      if (!grid) return;
      const buttons = bar.querySelectorAll('.filter-btn');
      const cards = grid.querySelectorAll('.card');
      buttons.forEach((btn) => {
        btn.addEventListener('click', () => {
          buttons.forEach((b) => b.classList.remove('active'));
          btn.classList.add('active');
          const filter = btn.dataset.filter;
          cards.forEach((card) => {
            card.style.display = (filter === 'all' || card.dataset.category === filter) ? '' : 'none';
          });
        });
      });
    });
  }

  function initSpecialtyDetail() {
    const box = document.getElementById('specialty-detail-text');
    if (!box) return;
    document.querySelectorAll('[data-detail]').forEach((btn) => {
      btn.addEventListener('click', () => {
        box.innerHTML = `<strong>${btn.dataset.title}:</strong> ${btn.dataset.detail}`;
      });
    });
  }

  function initBooking() {
    const form = document.getElementById('booking-form');
    const listEl = document.getElementById('booking-list');
    const statusEl = document.getElementById('booking-status');
    const STORAGE_KEY = CFG.storageKey || 'snetmed_demo_bookings';

    const renderList = () => {
      if (!listEl) return;
      const items = JSON.parse(localStorage.getItem(STORAGE_KEY) || '[]');
      listEl.innerHTML = items.slice().reverse().map((it) =>
        `<div class="booking-item"><strong>${it.fullname}</strong> · ${it.phone} · ${it.specialty || 'Chưa chọn khoa'} · ${it.date || ''} ${it.time || ''}</div>`
      ).join('');
    };

    renderList();
    if (!form) return;

    form.addEventListener('submit', (e) => {
      e.preventDefault();
      const fd = new FormData(form);
      const items = JSON.parse(localStorage.getItem(STORAGE_KEY) || '[]');
      items.push({
        fullname: String(fd.get('fullname') || '').trim(),
        phone: String(fd.get('phone') || '').trim(),
        specialty: String(fd.get('specialty') || '').trim(),
        date: String(fd.get('date') || '').trim(),
        time: String(fd.get('time') || '').trim(),
        note: String(fd.get('note') || '').trim()
      });
      localStorage.setItem(STORAGE_KEY, JSON.stringify(items));
      if (statusEl) statusEl.textContent = 'Đã lưu lịch tạm trên trình duyệt (demo tĩnh).';
      form.reset();
      renderList();
    });
  }

  renderArt();
  renderConfigInfo();
  initNav();
  initFilters();
  initSpecialtyDetail();
  initBooking();
})();