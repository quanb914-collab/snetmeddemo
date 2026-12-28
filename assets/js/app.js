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
      const cards = Array.from(grid.querySelectorAll('.card'));

      const emptyMsg = document.createElement('div');
      emptyMsg.className = 'empty-filter';
      emptyMsg.textContent = 'Không có mục phù hợp với danh mục đã chọn.';
      emptyMsg.style.display = 'none';
      grid.appendChild(emptyMsg);

      buttons.forEach((btn) => {
        btn.addEventListener('click', () => {
          buttons.forEach((b) => b.classList.remove('active'));
          btn.classList.add('active');
          const filter = btn.dataset.filter;
          let visibleCount = 0;

          cards.forEach((card) => {
            const match = filter === 'all' || card.dataset.category === filter;
            card.style.display = match ? '' : 'none';
            if (match) visibleCount++;
          });

          emptyMsg.style.display = visibleCount === 0 ? '' : 'none';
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

    const setStatus = (type, text) => {
      if (!statusEl) return;
      statusEl.className = `form-status show ${type}`;
      statusEl.textContent = text;
    };

    const setFieldError = (input, msg) => {
      if (!input) return;
      const wrap =
        input.closest('.field, .form-group, .form-field, .input-group') ||
        (input.parentElement?.tagName === 'LABEL' ? input.parentElement : null) ||
        input.parentElement;

      input.style.borderColor = msg ? '#dc2626' : '';
      input.style.background = msg ? '#fef2f2' : '';

      if (!wrap) return;
      let err = wrap.querySelector('.field-error');
      if (!err) {
        err = document.createElement('span');
        err.className = 'field-error';
        err.style.display = 'block';
        err.style.marginTop = '4px';
        wrap.appendChild(err);
      }
      wrap.classList.toggle('error', Boolean(msg));
      err.textContent = msg || '';
    };

    const renderList = () => {
      if (!listEl) return;
      const items = JSON.parse(localStorage.getItem(STORAGE_KEY) || '[]');
      listEl.innerHTML = items.slice().reverse().map((it) =>
        `<div class="booking-item"><strong>${it.fullname}</strong> · ${it.phone} · ${it.specialty || 'Chưa chọn khoa'} · ${it.date || ''} ${it.time || ''}</div>`
      ).join('');
    };

    renderList();
    if (!form) return;

    const dateInput = form.querySelector('[name="date"]');
    if (dateInput) {
      dateInput.min = new Date().toISOString().split('T')[0];
    }

    form.addEventListener('submit', (e) => {
      e.preventDefault();

      const nameEl = form.querySelector('[name="fullname"]');
      const phoneEl = form.querySelector('[name="phone"]');
      const specEl = form.querySelector('[name="specialty"]');
      const timeEl = form.querySelector('[name="time"]');
      const noteEl = form.querySelector('[name="note"]');

      const fullname = (nameEl?.value || '').trim();
      const phone = (phoneEl?.value || '').trim().replace(/[\s.-]/g, '');
      const specialty = (specEl?.value || '').trim();
      const date = (dateInput?.value || '').trim();
      const time = (timeEl?.value || '').trim();
      const note = (noteEl?.value || '').trim();

      let isValid = true;

      if (fullname.length < 2) {
        setFieldError(nameEl, 'Vui lòng nhập họ và tên (tối thiểu 2 ký tự).');
        isValid = false;
      } else {
        setFieldError(nameEl, '');
      }

      const phoneRegex = /^(0|\+84)(3|5|7|8|9)\d{8}$/;
      if (!phoneRegex.test(phone)) {
        setFieldError(phoneEl, 'Số điện thoại không hợp lệ (ví dụ: 0383697284).');
        isValid = false;
      } else {
        setFieldError(phoneEl, '');
      }

      if (specEl && !specialty) {
        setFieldError(specEl, 'Vui lòng chọn chuyên khoa.');
        isValid = false;
      } else if (specEl) {
        setFieldError(specEl, '');
      }

      const todayStr = new Date().toISOString().split('T')[0];
      if (!date) {
        setFieldError(dateInput, 'Vui lòng chọn ngày khám.');
        isValid = false;
      } else if (date < todayStr) {
        setFieldError(dateInput, 'Không thể chọn ngày trong quá khứ.');
        isValid = false;
      } else {
        setFieldError(dateInput, '');
      }

      if (timeEl && !time) {
        setFieldError(timeEl, 'Vui lòng chọn khung giờ.');
        isValid = false;
      } else if (timeEl) {
        setFieldError(timeEl, '');
      }

      if (!isValid) {
        setStatus('error', 'Vui lòng kiểm tra lại các trường thông tin màu đỏ.');
        return;
      }

      const items = JSON.parse(localStorage.getItem(STORAGE_KEY) || '[]');
      items.push({ fullname, phone, specialty, date, time, note, createdAt: new Date().toISOString() });
      localStorage.setItem(STORAGE_KEY, JSON.stringify(items));

      setStatus('success', `Đặt lịch thành công cho ${fullname} (${specialty}) vào ${date} lúc ${time}. Dữ liệu đã lưu tạm trên trình duyệt.`);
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