(function () {
  'use strict';

  const CFG = window.POPSET_DATA || {};
  const state = {
    fandom: 'all',
    filter: 'all',
    page: 1,
    wishlist: loadWishlist(),
    qvProduct: null,
    qvSelected: {},
    sfFit: 'regular',
  };

  /* --------------------------------------------------------------------------
   * Helpers: Persian Digits, Toman Formatting, AJAX, Toast, Confetti
   * -------------------------------------------------------------------------- */
  function toFaDigits(input) {
    const map = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'];
    return String(input).replace(/\d/g, (d) => map[Number(d)]);
  }

  function formatToman(num) {
    const formatted = Math.max(0, Math.round(Number(num) || 0))
      .toString()
      .replace(/\B(?=(\d{3})+(?!\d))/g, '٬');
    return toFaDigits(formatted) + ' تومان';
  }

  async function postAjax(action, params = {}) {
    const body = new URLSearchParams();
    body.append('action', action);
    body.append('nonce', CFG.nonce || '');

    Object.entries(params).forEach(([key, val]) => {
      if (Array.isArray(val)) {
        val.forEach((v) => body.append(key + '[]', v));
      } else if (val && typeof val === 'object') {
        Object.entries(val).forEach(([subKey, subVal]) => {
          body.append(`${key}[${subKey}]`, subVal);
        });
      } else if (val !== undefined && val !== null) {
        body.append(key, val);
      }
    });

    const res = await fetch(CFG.ajaxUrl, {
      method: 'POST',
      credentials: 'same-origin',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
      body: body.toString(),
    });
    return res.json();
  }

  let toastTimer = null;
  function showToast(msg) {
    const el = document.getElementById('popset-toast');
    if (!el) return;
    el.textContent = msg;
    el.classList.add('is-visible');
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => el.classList.remove('is-visible'), 2600);
  }

  function burstConfetti(originX, originY) {
    if (!CFG.enableConfetti) return;
    const colors = [
      getComputedStyle(document.documentElement).getPropertyValue('--fandom-primary').trim() || '#4f46e5',
      '#10b981',
      '#f59e0b',
      '#ec4899',
      '#8b5cf6',
    ];
    const cx = originX || window.innerWidth / 2;
    const cy = originY || window.innerHeight * 0.65;

    for (let i = 0; i < 22; i++) {
      const piece = document.createElement('span');
      piece.className = 'confetti-piece';
      const angle = (Math.PI * 2 * i) / 22 + (Math.random() - 0.5) * 0.4;
      const dist = 60 + Math.random() * 110;
      piece.style.left = cx + 'px';
      piece.style.top = cy + 'px';
      piece.style.backgroundColor = colors[i % colors.length];
      piece.style.setProperty('--dx', Math.cos(angle) * dist + 'px');
      piece.style.setProperty('--dy', Math.sin(angle) * dist - 40 + 'px');
      piece.style.setProperty('--rot', (Math.random() * 520 - 260) + 'deg');
      document.body.appendChild(piece);
      setTimeout(() => piece.remove(), 950);
    }
  }

  /* --------------------------------------------------------------------------
   * Native <dialog> Bottom Sheet Manager
   * -------------------------------------------------------------------------- */
  function openSheet(id) {
    const dlg = document.getElementById(id);
    if (!dlg || typeof dlg.showModal !== 'function') return;
    if (!dlg.open) dlg.showModal();

    if (id === 'popset-cart-sheet') refreshCart();
    if (id === 'popset-wishlist-sheet') renderWishlistSheet();
    if (id === 'popset-search-sheet') {
      const input = document.getElementById('popset-live-search-input');
      if (input) setTimeout(() => input.focus(), 100);
    }
  }

  function closeSheet(dlg) {
    if (dlg && dlg.open) dlg.close();
  }

  document.addEventListener('click', (e) => {
    const openTrigger = e.target.closest('[data-open-sheet]');
    if (openTrigger) {
      e.preventDefault();
      openSheet(openTrigger.dataset.openSheet);
      return;
    }

    const closeTrigger = e.target.closest('[data-close-sheet]');
    if (closeTrigger) {
      closeSheet(closeTrigger.closest('dialog'));
      return;
    }

    // Backdrop click to dismiss dialog
    if (e.target.tagName === 'DIALOG' && e.target.classList.contains('popset-sheet')) {
      closeSheet(e.target);
    }
  });

  /* --------------------------------------------------------------------------
   * Dynamic Fandom Story Switching + Theme Morphing + AJAX Catalog
   * -------------------------------------------------------------------------- */
  function applyFandomTheme(slug) {
    const fandomList = CFG.fandoms || [];
    const target = slug === 'all'
      ? CFG.defaultTheme
      : (fandomList.find((f) => f.slug === slug) || CFG.defaultTheme);

    if (!target) return;

    const root = document.documentElement;
    root.style.setProperty('--fandom-primary', target.primary_color);
    root.style.setProperty('--fandom-secondary', target.secondary_color);
    root.style.setProperty('--fandom-surface', target.surface_color);
    document.body.dataset.fandomStyle = target.style_preset || 'kawaii';

    const metaTheme = document.querySelector('meta[name="theme-color"]');
    if (metaTheme) metaTheme.setAttribute('content', target.primary_color);

    // Morph Hero Capsule
    const eyebrow = document.getElementById('hero-eyebrow');
    const title = document.getElementById('hero-title');
    const desc = document.getElementById('hero-desc');
    const media = document.getElementById('hero-media');
    const bannerImg = document.getElementById('hero-banner-img');
    const heading = document.getElementById('catalog-heading');

    if (eyebrow) {
      eyebrow.textContent = slug === 'all'
        ? target.hero_eyebrow
        : `${target.emoji || '✨'} دنیای ${target.name}`;
    }
    if (title) {
      title.textContent = target.hero_title || `کالکشن اختصاصی ${target.name}`;
    }
    if (desc) {
      desc.textContent = target.hero_subtitle || CFG.defaultTheme.hero_subtitle;
    }
    if (media && bannerImg) {
      if (target.hero_banner) {
        bannerImg.src = target.hero_banner;
        bannerImg.alt = target.name;
        media.classList.add('has-image');
      } else {
        media.classList.remove('has-image');
      }
    }
    if (heading) {
      heading.textContent = slug === 'all'
        ? 'جدیدترین ست‌ها و پوشاک فانتزی'
        : `محصولات فندوم ${target.name}`;
    }
  }

  async function fetchProducts(append = false) {
    const grid = document.getElementById('popset-products-grid');
    const loadWrap = document.getElementById('popset-load-more-wrap');
    const loadBtn = document.getElementById('popset-load-more-btn');
    if (!grid) return;

    grid.classList.add('is-loading');
    try {
      const json = await postAjax('popset_filter_products', {
        fandom: state.fandom,
        filter: state.filter,
        page: state.page,
      });

      if (json.success && json.data) {
        if (append) {
          grid.insertAdjacentHTML('beforeend', json.data.html);
        } else {
          grid.innerHTML = json.data.html;
        }
        syncWishlistButtons();

        if (loadWrap && loadBtn) {
          const max = Number(json.data.max_pages || 1);
          loadBtn.dataset.page = String(state.page);
          loadBtn.dataset.max = String(max);
          loadWrap.style.display = state.page < max ? 'block' : 'none';
        }
      }
    } catch (err) {
      showToast(CFG.i18n?.errorGeneric || 'خطا در بارگذاری محصولات');
    } finally {
      grid.classList.remove('is-loading');
    }
  }

  // Story Bar Click
  document.addEventListener('click', (e) => {
    const storyBtn = e.target.closest('[data-fandom-slug]');
    if (!storyBtn) return;

    document.querySelectorAll('[data-fandom-slug]').forEach((b) => b.classList.remove('is-active'));
    storyBtn.classList.add('is-active');

    state.fandom = storyBtn.dataset.fandomSlug;
    state.page = 1;
    applyFandomTheme(state.fandom);
    fetchProducts(false);
  });

  // Filter Chips Click
  document.addEventListener('click', (e) => {
    const chip = e.target.closest('#popset-filter-chips [data-filter]');
    if (!chip) return;

    document.querySelectorAll('#popset-filter-chips [data-filter]').forEach((c) => c.classList.remove('is-active'));
    chip.classList.add('is-active');

    state.filter = chip.dataset.filter;
    state.page = 1;
    fetchProducts(false);
  });

  // Load More Button
  const loadMoreBtn = document.getElementById('popset-load-more-btn');
  if (loadMoreBtn) {
    loadMoreBtn.addEventListener('click', () => {
      state.page += 1;
      fetchProducts(true);
    });
  }

  /* --------------------------------------------------------------------------
   * Quick-Add / Quick-View Bottom Sheet (Simple & Variable Products)
   * -------------------------------------------------------------------------- */
  document.addEventListener('click', async (e) => {
    const qvBtn = e.target.closest('[data-quick-view]');
    if (!qvBtn) return;

    const pid = Number(qvBtn.dataset.quickView);
    const body = document.getElementById('popset-qv-body');
    if (!pid || !body) return;

    body.innerHTML = `<p style="text-align:center; padding:24px 0; color:var(--text-muted);">${CFG.i18n?.loading || 'در حال بارگذاری...'}</p>`;
    openSheet('popset-quick-sheet');

    try {
      const json = await postAjax('popset_quick_view', { product_id: pid });
      if (!json.success || !json.data) {
        body.innerHTML = '<p style="text-align:center;">اطلاعات محصول در دسترس نیست.</p>';
        return;
      }
      state.qvProduct = json.data;
      state.qvSelected = {};
      renderQuickView(json.data);
    } catch (err) {
      body.innerHTML = '<p style="text-align:center;">خطا در ارتباط با سرور.</p>';
    }
  });

  function renderQuickView(p) {
    const body = document.getElementById('popset-qv-body');
    if (!body) return;

    let attrsHtml = '';
    if (p.type === 'variable' && p.attributes.length) {
      attrsHtml = p.attributes.map((attr) => {
        const pills = attr.options.map((opt) =>
          `<button type="button" class="option-pill" data-qv-attr="${attr.name}" data-qv-val="${opt.value}">${opt.label}</button>`
        ).join('');
        return `
          <div class="attr-group">
            <div class="attr-label">
              <span>${attr.label}</span>
              <button type="button" style="background:none;border:0;color:var(--fandom-primary);font-size:0.75rem;font-weight:800;cursor:pointer;" data-open-sheet="popset-size-sheet">سایز من چنده؟</button>
            </div>
            <div class="pill-options">${pills}</div>
          </div>`;
      }).join('');
    }

    const specs = [p.fabric, p.fit].filter(Boolean).join(' • ');

    body.innerHTML = `
      <div class="qv-hero">
        <img id="qv-img" class="qv-thumb" src="${p.thumb}" alt="${p.name}">
        <div>
          ${p.is_set ? '<span class="pill-badge is-set" style="margin-bottom:6px;">ست کامل</span>' : ''}
          <h4 class="qv-title"><a href="${p.url}">${p.name}</a></h4>
          <div id="qv-price" class="qv-price">${p.price_html}</div>
          ${specs ? `<div style="font-size:0.74rem; color:var(--text-muted); margin-top:4px;">${specs}</div>` : ''}
        </div>
      </div>
      ${attrsHtml}
      <div style="display:flex; gap:10px; margin-top:16px;">
        <button type="button" id="qv-add-btn" class="btn btn-primary btn-block" ${!p.in_stock ? 'disabled' : ''}>
          ${p.in_stock ? 'افزودن به سبد خرید' : 'ناموجود'}
        </button>
        <a href="${p.url}" class="btn btn-outline">جزئیات</a>
      </div>
    `;

    // Pre-select first option if there's only 1 option per attribute
    if (p.type === 'variable') {
      p.attributes.forEach((attr) => {
        if (attr.options.length === 1) {
          state.qvSelected[attr.name] = attr.options[0].value;
          const btn = body.querySelector(`[data-qv-attr="${attr.name}"][data-qv-val="${attr.options[0].value}"]`);
          if (btn) btn.classList.add('is-selected');
        }
      });
    }
  }

  function findMatchingVariation(product, selected) {
    if (!product || product.type !== 'variable') return null;
    const reqKeys = product.attributes.map((a) => a.name);
    if (reqKeys.some((k) => !selected[k])) return null;

    return product.variations.find((v) =>
      reqKeys.every((k) => !v.attributes[k] || v.attributes[k] === selected[k])
    ) || null;
  }

  document.addEventListener('click', async (e) => {
    // Select Variation Pill in Quick View
    const pill = e.target.closest('[data-qv-attr]');
    if (pill && state.qvProduct) {
      const attr = pill.dataset.qvAttr;
      const val = pill.dataset.qvVal;
      state.qvSelected[attr] = val;

      const group = pill.closest('.pill-options');
      if (group) group.querySelectorAll('.option-pill').forEach((b) => b.classList.remove('is-selected'));
      pill.classList.add('is-selected');

      const matched = findMatchingVariation(state.qvProduct, state.qvSelected);
      const priceEl = document.getElementById('qv-price');
      const imgEl = document.getElementById('qv-img');
      const addBtn = document.getElementById('qv-add-btn');

      if (matched) {
        if (priceEl && matched.price_html) priceEl.innerHTML = matched.price_html;
        if (imgEl && matched.image) imgEl.src = matched.image;
        if (addBtn) {
          addBtn.disabled = !matched.is_in_stock;
          addBtn.textContent = matched.is_in_stock ? 'افزودن به سبد خرید' : 'این گزینه ناموجود است';
        }
      }
      return;
    }

    // Submit Quick Add to Cart
    if (e.target.id === 'qv-add-btn' && state.qvProduct) {
      const btn = e.target;
      const p = state.qvProduct;
      let variationId = 0;

      if (p.type === 'variable') {
        const matched = findMatchingVariation(p, state.qvSelected);
        if (!matched) {
          showToast(CFG.i18n?.selectOptions || 'لطفاً سایز را انتخاب کنید.');
          return;
        }
        variationId = matched.variation_id;
      }

      btn.disabled = true;
      btn.textContent = 'در حال افزودن...';

      try {
        const json = await postAjax('popset_add_to_cart', {
          product_id: p.id,
          quantity: 1,
          variation_id: variationId,
          variation: state.qvSelected,
        });

        if (json.success && json.data?.cart) {
          updateCartUI(json.data.cart);
          const rect = btn.getBoundingClientRect();
          burstConfetti(rect.left + rect.width / 2, rect.top);
          closeSheet(document.getElementById('popset-quick-sheet'));
          showToast(`✨ ${p.name} به سبد خرید اضافه شد!`);
          setTimeout(() => openSheet('popset-cart-sheet'), 260);
        } else {
          showToast(json.data?.message || 'خطا در افزودن به سبد خرید');
          btn.disabled = false;
          btn.textContent = 'افزودن به سبد خرید';
        }
      } catch (err) {
        showToast(CFG.i18n?.errorGeneric || 'خطا در ارتباط');
        btn.disabled = false;
        btn.textContent = 'افزودن به سبد خرید';
      }
    }
  });

  /* --------------------------------------------------------------------------
   * Gamified Mini-Cart + Free Shipping Progress Bar
   * -------------------------------------------------------------------------- */
  function updateCartBadges(count) {
    document.querySelectorAll('[data-cart-count]').forEach((el) => {
      el.textContent = toFaDigits(count);
      el.classList.toggle('is-zero', count <= 0);
      el.classList.remove('pop');
      void el.offsetWidth;
      if (count > 0) el.classList.add('pop');
    });
  }

  function updateCartUI(cart) {
    updateCartBadges(cart.count || 0);

    const list = document.getElementById('popset-cart-items');
    const footer = document.getElementById('popset-cart-footer');
    const subtotalEl = document.getElementById('popset-cart-subtotal');
    const meter = document.getElementById('popset-shipping-meter');
    const meterText = document.getElementById('popset-shipping-text');
    const meterFill = document.getElementById('popset-shipping-fill');

    // Free Shipping Gamification Bar
    const threshold = Number(CFG.freeShippingThreshold || 0);
    if (meter && meterText && meterFill && threshold > 0) {
      const sub = Number(cart.subtotal || 0);
      const pct = Math.min(100, Math.round((sub / threshold) * 100));
      meterFill.style.width = pct + '%';

      if (sub >= threshold) {
        meter.classList.add('is-unlocked');
        meterText.textContent = '🎉 تبریک! ارسال رایگان برای سفارش شما فعال شد!';
      } else {
        meter.classList.remove('is-unlocked');
        const rem = threshold - sub;
        meterText.textContent = `🚚 فقط ${formatToman(rem)} دیگر تا ارسال رایگان!`;
      }
    }

    if (!list) return;

    if (!cart.items || !cart.items.length) {
      list.innerHTML = `<p style="text-align:center; padding:26px 0; color:var(--text-muted); font-size:0.88rem;">${CFG.i18n?.emptyCart || 'سبد خرید خالی است.'}</p>`;
      if (footer) footer.style.display = 'none';
      return;
    }

    list.innerHTML = cart.items.map((item) => `
      <div class="cart-row">
        <img src="${item.thumb}" alt="${item.name}">
        <div>
          <h4 class="cart-row-title"><a href="${item.url}">${item.name}</a></h4>
          ${item.meta ? `<div class="cart-row-meta">${item.meta}</div>` : ''}
          <div class="cart-row-bottom">
            <div class="qty-stepper">
              <button type="button" data-cart-qty="${item.key}" data-next-qty="${item.qty - 1}" aria-label="کاهش تعداد">−</button>
              <span>${toFaDigits(item.qty)}</span>
              <button type="button" data-cart-qty="${item.key}" data-next-qty="${item.qty + 1}" aria-label="افزایش تعداد">+</button>
            </div>
            <strong style="font-size:0.86rem;">${item.line_total}</strong>
          </div>
        </div>
      </div>
    `).join('');

    if (subtotalEl) subtotalEl.innerHTML = cart.subtotalHtml;
    if (footer) footer.style.display = 'block';
  }

  async function refreshCart() {
    try {
      const json = await postAjax('popset_get_cart');
      if (json.success && json.data?.cart) {
        updateCartUI(json.data.cart);
      }
    } catch (e) {}
  }

  document.addEventListener('click', async (e) => {
    const qtyBtn = e.target.closest('[data-cart-qty]');
    if (!qtyBtn) return;

    const key = qtyBtn.dataset.cartQty;
    const nextQty = Number(qtyBtn.dataset.nextQty);
    qtyBtn.disabled = true;

    try {
      const json = await postAjax('popset_update_cart_item', { key, qty: nextQty });
      if (json.success && json.data?.cart) {
        updateCartUI(json.data.cart);
      }
    } catch (e) {
      qtyBtn.disabled = false;
    }
  });

  /* --------------------------------------------------------------------------
   * Persistent Wishlist (localStorage)
   * -------------------------------------------------------------------------- */
  function loadWishlist() {
    try {
      const raw = JSON.parse(localStorage.getItem('popset_wishlist') || '[]');
      return Array.isArray(raw) ? raw.map(Number).filter(Boolean) : [];
    } catch {
      return [];
    }
  }

  function saveWishlist() {
    localStorage.setItem('popset_wishlist', JSON.stringify(state.wishlist));
    syncWishlistButtons();
  }

  function syncWishlistButtons() {
    const count = state.wishlist.length;
    document.querySelectorAll('[data-wishlist-count]').forEach((el) => {
      el.textContent = toFaDigits(count);
      el.classList.toggle('is-zero', count <= 0);
    });
    document.querySelectorAll('[data-wishlist-toggle]').forEach((btn) => {
      const id = Number(btn.dataset.wishlistToggle);
      btn.classList.toggle('is-liked', state.wishlist.includes(id));
    });
  }

  document.addEventListener('click', (e) => {
    const wBtn = e.target.closest('[data-wishlist-toggle]');
    if (!wBtn) return;
    const id = Number(wBtn.dataset.wishlistToggle);
    if (!id) return;

    const idx = state.wishlist.indexOf(id);
    if (idx > -1) {
      state.wishlist.splice(idx, 1);
      showToast('از علاقه‌مندی‌ها حذف شد.');
    } else {
      state.wishlist.push(id);
      showToast('❤️ به لیست علاقه‌مندی‌ها اضافه شد!');
    }
    saveWishlist();
  });

  async function renderWishlistSheet() {
    const container = document.getElementById('popset-wishlist-body');
    if (!container) return;

    if (!state.wishlist.length) {
      container.innerHTML = `<p style="text-align:center; padding:24px 0; color:var(--text-muted);">${CFG.i18n?.emptyWishlist}</p>`;
      return;
    }

    container.innerHTML = `<p style="text-align:center; color:var(--text-muted);">${CFG.i18n?.loading}</p>`;
    try {
      const json = await postAjax('popset_get_wishlist', { ids: state.wishlist });
      const items = json.success && json.data ? json.data.items : [];
      if (!items.length) {
        container.innerHTML = `<p style="text-align:center; color:var(--text-muted);">${CFG.i18n?.emptyWishlist}</p>`;
        return;
      }
      container.innerHTML = items.map((item) => `
        <div class="search-result-item">
          <img src="${item.thumb}" alt="${item.name}">
          <div style="flex:1;">
            <a href="${item.url}" style="display:block; font-weight:800; font-size:0.86rem;">${item.name}</a>
            <div style="font-size:0.8rem; color:var(--fandom-primary); font-weight:800;">${item.price_html}</div>
          </div>
          <button type="button" class="btn btn-primary btn-sm" data-quick-view="${item.id}">خرید</button>
        </div>
      `).join('');
    } catch (e) {
      container.innerHTML = '<p style="text-align:center;">خطا در بارگذاری علاقه‌مندی‌ها.</p>';
    }
  }

  /* --------------------------------------------------------------------------
   * Smart Persian Size Finder ("سایز من چنده؟")
   * -------------------------------------------------------------------------- */
  const sizeForm = document.getElementById('popset-size-form');
  if (sizeForm) {
    document.addEventListener('click', (e) => {
      const fitBtn = e.target.closest('#sf-fit-options [data-fit]');
      if (!fitBtn) return;
      document.querySelectorAll('#sf-fit-options [data-fit]').forEach((b) => b.classList.remove('is-selected'));
      fitBtn.classList.add('is-selected');
      state.sfFit = fitBtn.dataset.fit;
    });

    sizeForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const h = Number(document.getElementById('sf-height').value || 168);
      const w = Number(document.getElementById('sf-weight').value || 64);

      const sizes = ['S', 'M', 'L', 'XL', '2XL'];
      // Base score from weight + height factor
      let idx = 0;
      if (w < 56) idx = 0;
      else if (w < 67) idx = 1;
      else if (w < 78) idx = 2;
      else if (w < 90) idx = 3;
      else idx = 4;

      if (h >= 182 && idx < 4) idx += 1;
      if (h <= 156 && idx > 0 && w < 64) idx -= 1;

      if (state.sfFit === 'oversize' && idx < 4) idx += 1;
      if (state.sfFit === 'slim' && idx > 0) idx -= 1;

      const rec = sizes[idx];
      const fitLabels = { slim: 'جذب و فیت', regular: 'نرمال و راحت', oversize: 'لش و اورسایز' };

      document.getElementById('sf-size-badge').textContent = rec;
      document.getElementById('sf-size-desc').textContent =
        `برای قد ${toFaDigits(h)} و وزن ${toFaDigits(w)} کیلوگرم با تن‌خور ${fitLabels[state.sfFit]}، سایز ${rec} بهترین انتخاب شماست.`;
      document.getElementById('sf-result').style.display = 'block';
    });
  }

  /* --------------------------------------------------------------------------
   * Debounced Live AJAX Search
   * -------------------------------------------------------------------------- */
  const searchInput = document.getElementById('popset-live-search-input');
  let searchDebounce = null;
  if (searchInput) {
    searchInput.addEventListener('input', () => {
      clearTimeout(searchDebounce);
      const q = searchInput.value.trim();
      const out = document.getElementById('popset-search-results');
      if (!out) return;

      if (q.length < 2) {
        out.innerHTML = '<p style="font-size:0.82rem; color:var(--text-muted); text-align:center;">حداقل ۲ حرف تایپ کنید...</p>';
        return;
      }

      out.innerHTML = `<p style="text-align:center; color:var(--text-muted);">${CFG.i18n?.loading}</p>`;
      searchDebounce = setTimeout(async () => {
        try {
          const json = await postAjax('popset_live_search', { q });
          if (!json.success || !json.data) return;

          const { fandoms = [], products = [] } = json.data;
          if (!fandoms.length && !products.length) {
            out.innerHTML = `<p style="text-align:center; color:var(--text-muted);">${CFG.i18n?.noResults}</p>`;
            return;
          }

          let html = '';
          if (fandoms.length) {
            html += '<div style="display:flex; flex-wrap:wrap; gap:8px; margin-bottom:6px;">' +
              fandoms.map((f) => `<a class="pill-badge" style="background:${f.color}; color:#fff; padding:6px 12px; font-size:0.78rem;" href="${f.url}">${f.emoji || '✨'} ${f.name}</a>`).join('') +
              '</div>';
          }
          html += products.map((p) => `
            <a class="search-result-item" href="${p.url}">
              <img src="${p.thumb}" alt="${p.name}">
              <div style="flex:1;">
                <strong style="display:block; font-size:0.86rem;">${p.name}</strong>
                <span style="font-size:0.8rem; color:var(--fandom-primary); font-weight:800;">${p.price_html}</span>
              </div>
            </a>
          `).join('');
          out.innerHTML = html;
        } catch (e) {
          out.innerHTML = '<p style="text-align:center;">خطا در جستجو.</p>';
        }
      }, 280);
    });
  }

  /* --------------------------------------------------------------------------
   * Single Product Page: Gallery Sync, Variation Pills, Sticky CTA, AJAX Cart
   * -------------------------------------------------------------------------- */
  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
  const scrollBehavior = () => (reduceMotion.matches ? 'auto' : 'smooth');

  // Rect delta works for both RTL scrollLeft conventions and never scrolls the page itself
  function scrollChildIntoStrip(strip, child, center = false) {
    const s = strip.getBoundingClientRect();
    const c = child.getBoundingClientRect();
    if (!center && c.left >= s.left && c.right <= s.right) return;
    const offset = center ? (s.width - c.width) / 2 : 0;
    strip.scrollBy({ left: c.left - s.left - offset, behavior: scrollBehavior() });
  }

  const pdpSlider = document.getElementById('popset-pdp-slider');
  const pdpThumbs = document.getElementById('popset-pdp-thumbs');
  const pdpCurrent = document.getElementById('popset-pdp-current');
  const pdpSlides = pdpSlider ? Array.from(pdpSlider.children) : [];

  function goToSlide(idx) {
    const slide = pdpSlides[idx];
    if (slide) scrollChildIntoStrip(pdpSlider, slide);
  }

  if (pdpSlides.length > 1) {
    const thumbs = pdpThumbs ? Array.from(pdpThumbs.querySelectorAll('.pdp-thumb')) : [];

    const slideObserver = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        const idx = pdpSlides.indexOf(entry.target);
        if (pdpCurrent) pdpCurrent.textContent = toFaDigits(idx + 1);
        thumbs.forEach((t, i) => {
          if (i === idx) t.setAttribute('aria-current', 'true');
          else t.removeAttribute('aria-current');
        });
        if (thumbs[idx]) scrollChildIntoStrip(pdpThumbs, thumbs[idx], true);
      });
    }, { root: pdpSlider, threshold: 0.6 });
    pdpSlides.forEach((s) => slideObserver.observe(s));

    if (pdpThumbs) {
      pdpThumbs.addEventListener('click', (e) => {
        const btn = e.target.closest('[data-slide-index]');
        if (btn) goToSlide(Number(btn.dataset.slideIndex));
      });
    }
  }

  const pdpCartWrap = document.getElementById('popset-pdp-cart-form');
  const pdpPrice = document.getElementById('popset-pdp-price');
  const pdpStickyPrice = document.getElementById('popset-pdp-sticky-price');
  const pdpDefaultPrice = pdpPrice ? pdpPrice.innerHTML : '';

  function setPdpPrice(html) {
    const value = html || pdpDefaultPrice;
    if (pdpPrice) pdpPrice.innerHTML = value;
    if (pdpStickyPrice) pdpStickyPrice.innerHTML = value;
  }

  function flashVariations() {
    const table = pdpCartWrap?.querySelector('.variations');
    if (!table) return;
    table.classList.remove('needs-attention');
    void table.offsetWidth;
    table.classList.add('needs-attention');
    setTimeout(() => table.classList.remove('needs-attention'), 1200);
  }

  // Upgrade WooCommerce variation <select>s into pills that mirror the select's live state
  const wcVarForm = pdpCartWrap?.querySelector('.variations_form');
  if (wcVarForm) {
    const selects = Array.from(wcVarForm.querySelectorAll('.variations select'));
    wcVarForm.classList.add('popset-enhanced-variations');

    const renderPills = (select) => {
      let wrap = select.nextElementSibling;
      if (!wrap || !wrap.classList.contains('pill-options')) {
        wrap = document.createElement('div');
        wrap.className = 'pill-options';
        wrap.setAttribute('role', 'group');
        const label = wcVarForm.querySelector(`label[for="${CSS.escape(select.id)}"]`);
        if (label) wrap.setAttribute('aria-label', label.textContent.trim());
        select.after(wrap);
      }

      const options = Array.from(select.options).filter((o) => o.value);
      const current = Array.from(wrap.children);
      const unchanged = current.length === options.length
        && current.every((btn, i) => btn.dataset.value === options[i].value);

      if (!unchanged) {
        wrap.replaceChildren(...options.map((opt) => {
          const btn = document.createElement('button');
          btn.type = 'button';
          btn.className = 'option-pill';
          btn.textContent = opt.textContent;
          btn.dataset.value = opt.value;
          return btn;
        }));
      }

      let selectedText = '';
      Array.from(wrap.children).forEach((btn, i) => {
        const opt = options[i];
        const isSelected = select.value === opt.value;
        if (isSelected) selectedText = opt.textContent;
        btn.disabled = opt.disabled;
        btn.setAttribute('aria-pressed', String(isSelected));
      });

      const th = select.closest('tr')?.querySelector('th.label');
      if (th) {
        let badge = th.querySelector('.popset-selected-label');
        if (!badge) {
          badge = document.createElement('span');
          badge.className = 'popset-selected-label';
          th.appendChild(badge);
        }
        badge.textContent = selectedText ? `: ${selectedText}` : '';
      }
    };

    selects.forEach(renderPills);

    wcVarForm.addEventListener('click', (e) => {
      const pill = e.target.closest('.variations .option-pill');
      if (!pill || pill.disabled) return;
      const select = pill.parentElement.previousElementSibling;
      if (!select || select.tagName !== 'SELECT') return;
      select.value = select.value === pill.dataset.value ? '' : pill.dataset.value;
      select.dispatchEvent(new Event('change', { bubbles: true }));
      renderPills(select);
    });

    const firstSlideImg = pdpSlides[0]?.querySelector('img');
    const firstSlideOriginal = firstSlideImg
      ? { src: firstSlideImg.src, srcset: firstSlideImg.srcset }
      : null;

    const restoreFirstSlide = () => {
      if (!firstSlideImg || !firstSlideOriginal || firstSlideImg.src === firstSlideOriginal.src) return;
      firstSlideImg.srcset = firstSlideOriginal.srcset;
      firstSlideImg.src = firstSlideOriginal.src;
    };

    const showVariationImage = (variation) => {
      if (!variation || !variation.image_id) return;
      const idx = pdpSlides.findIndex((s) => Number(s.dataset.imageId) === Number(variation.image_id));
      if (idx > -1) {
        restoreFirstSlide();
        goToSlide(idx);
      } else if (firstSlideImg && variation.image?.src) {
        firstSlideImg.srcset = variation.image.srcset || '';
        firstSlideImg.src = variation.image.src;
        goToSlide(0);
      }
    };

    // WooCommerce fires these through jQuery only, so they can't be heard with addEventListener
    const jq = window.jQuery;
    if (jq) {
      jq(wcVarForm)
        .on('woocommerce_update_variation_values', () => selects.forEach(renderPills))
        .on('found_variation', (e, variation) => {
          setPdpPrice(variation.price_html);
          showVariationImage(variation);
        })
        .on('reset_data', () => {
          setPdpPrice('');
          restoreFirstSlide();
          selects.forEach(renderPills);
        });
    }
  }

  const pdpCartForm = pdpCartWrap?.querySelector('form.cart');
  const isAjaxableForm = pdpCartForm
    && !pdpCartForm.classList.contains('grouped_form')
    && pdpCartForm.method.toLowerCase() === 'post';

  if (pdpCartForm) {
    // Replace WooCommerce's window.alert() for incomplete selections with inline feedback
    pdpCartForm.addEventListener('click', (e) => {
      const btn = e.target.closest('.single_add_to_cart_button');
      if (!btn || !btn.classList.contains('disabled')) return;
      e.preventDefault();
      e.stopPropagation();
      if (btn.classList.contains('wc-variation-is-unavailable')) {
        showToast('این ترکیب موجود نیست. گزینه دیگری انتخاب کنید.');
      } else {
        showToast(CFG.i18n?.selectOptions || 'لطفاً گزینه‌ها را انتخاب کنید.');
        flashVariations();
      }
    }, true);
  }

  if (isAjaxableForm) {
    pdpCartForm.addEventListener('submit', async (e) => {
      const btn = pdpCartForm.querySelector('.single_add_to_cart_button');
      const fd = new FormData(pdpCartForm);
      if (e.submitter?.name) fd.set(e.submitter.name, e.submitter.value);

      const productId = Number(fd.get('product_id') || fd.get('add-to-cart'));
      if (!productId) return;
      e.preventDefault();

      const variation = {};
      for (const [key, val] of fd) {
        if (key.startsWith('attribute_')) variation[key] = val;
      }

      btn?.classList.add('is-loading');
      try {
        const json = await postAjax('popset_add_to_cart', {
          product_id: productId,
          quantity: Number(fd.get('quantity') || 1),
          variation_id: Number(fd.get('variation_id') || 0),
          variation,
        });

        if (json.success && json.data?.cart) {
          updateCartUI(json.data.cart);
          if (btn) {
            const rect = btn.getBoundingClientRect();
            burstConfetti(rect.left + rect.width / 2, rect.top);
          }
          showToast(CFG.i18n?.addedToCart || 'به سبد خرید اضافه شد!');
          setTimeout(() => openSheet('popset-cart-sheet'), 260);
        } else {
          showToast(json.data?.message || CFG.i18n?.errorGeneric || 'خطا در افزودن به سبد خرید');
        }
      } catch (err) {
        if (!pdpCartForm.querySelector('input[name="add-to-cart"]')) {
          const hidden = document.createElement('input');
          hidden.type = 'hidden';
          hidden.name = 'add-to-cart';
          hidden.value = String(productId);
          pdpCartForm.appendChild(hidden);
        }
        HTMLFormElement.prototype.submit.call(pdpCartForm);
      } finally {
        btn?.classList.remove('is-loading');
      }
    });
  }

  function openTabForHash(hash) {
    if (!hash || hash.length < 2) return;
    let target = null;
    try { target = document.querySelector(hash); } catch (err) { return; }
    const tab = target?.closest('.pdp-tab');
    if (!tab) return;
    tab.open = true;
    requestAnimationFrame(() => target.scrollIntoView({ behavior: scrollBehavior(), block: 'start' }));
  }

  if (document.querySelector('.pdp-tab')) {
    openTabForHash(location.hash);
    window.addEventListener('hashchange', () => openTabForHash(location.hash));
    document.addEventListener('click', (e) => {
      const link = e.target.closest('a[href^="#"]');
      if (link && link.getAttribute('href') === location.hash) openTabForHash(location.hash);
    });
  }

  const pdpSticky = document.getElementById('popset-pdp-sticky');
  const pdpStickyCta = document.getElementById('popset-pdp-sticky-cta');
  if (pdpSticky && pdpCartWrap) {
    new IntersectionObserver(([entry]) => {
      pdpSticky.classList.toggle('is-hidden', entry.isIntersecting);
    }, { rootMargin: '0px 0px -140px 0px' }).observe(pdpCartWrap);
  }

  if (pdpStickyCta && pdpCartWrap) {
    pdpStickyCta.addEventListener('click', () => {
      const submitBtn = pdpCartWrap.querySelector('.single_add_to_cart_button');
      if (submitBtn && !submitBtn.disabled && !submitBtn.classList.contains('disabled')) {
        submitBtn.click();
        return;
      }
      pdpCartWrap.scrollIntoView({ behavior: scrollBehavior(), block: 'start' });
      flashVariations();
    });
  }

  // Initial sync
  syncWishlistButtons();
})();
