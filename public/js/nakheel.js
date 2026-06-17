/* ═══════════════════════════════════════════════════════
   NAKHEEL COMPOUND — Main JavaScript
   ═══════════════════════════════════════════════════════ */

document.addEventListener('DOMContentLoaded', function () {

  // ── NAVBAR SCROLL EFFECT ──
  const nav = document.getElementById('mainNav');
  if (nav) {
    window.addEventListener('scroll', () => {
      nav.style.background = window.scrollY > 50
        ? 'rgba(13,13,11,0.97)'
        : 'rgba(13,13,11,0.88)';
    });
  }

  // ── GALLERY THUMBNAIL SYNC ──
  const thumbs = document.querySelectorAll('.nk-thumb');
  const mainCarousel = document.getElementById('mainGallery');
  if (mainCarousel && thumbs.length) {
    mainCarousel.addEventListener('slid.bs.carousel', (e) => {
      thumbs.forEach(t => t.classList.remove('active'));
      const active = document.querySelector(`.nk-thumb[data-bs-slide-to="${e.to}"]`);
      if (active) active.classList.add('active');
    });
    thumbs.forEach(thumb => {
      thumb.addEventListener('click', () => {
        thumbs.forEach(t => t.classList.remove('active'));
        thumb.classList.add('active');
      });
    });
  }

  // ── FAVORITE AJAX TOGGLE ──
  document.querySelectorAll('[data-favorite]').forEach(btn => {
    btn.addEventListener('click', async function (e) {
      e.preventDefault();
      const propertyId = this.dataset.favorite;
      try {
        const res = await fetch(`/favorites/${propertyId}`, {
          method: 'POST',
          headers: {
            'X-CSRF-TOKEN': window.CSRF_TOKEN,
            'Accept': 'application/json',
          }
        });
        const data = await res.json();
        const icon = this.querySelector('i');
        if (data.status === 'added') {
          icon.classList.replace('bi-heart', 'bi-heart-fill');
          icon.style.color = '#E8C97A';
        } else {
          icon.classList.replace('bi-heart-fill', 'bi-heart');
          icon.style.color = '';
        }
        showToast(data.status === 'added' ? 'تم الحفظ في المفضلة ♡' : 'تم الحذف من المفضلة', 'success');
      } catch (err) {
        console.error('Favorite error:', err);
      }
    });
  });

  // ── COMPARE COUNTER ──
  document.querySelectorAll('[data-compare-add]').forEach(btn => {
    btn.addEventListener('click', async function (e) {
      e.preventDefault();
      const propertyId = this.dataset.compareAdd;
      try {
        const res = await fetch(`/compare/add/${propertyId}`, {
          method: 'POST',
          headers: {
            'X-CSRF-TOKEN': window.CSRF_TOKEN,
            'Accept': 'application/json',
          }
        });
        const data = await res.json();
        const badge = document.querySelector('.nk-compare-count');
        if (badge) badge.textContent = data.count;
        showToast('تمت إضافة الوحدة للمقارنة', 'success');
      } catch (err) {
        showToast('يمكنك مقارنة 3 وحدات كحد أقصى', 'error');
      }
    });
  });

  // ── TOAST HELPER ──
  window.showToast = function (message, type = 'success') {
    const existing = document.querySelector('.nk-toast');
    if (existing) existing.remove();

    const toast = document.createElement('div');
    toast.className = `nk-toast nk-toast-${type}`;
    toast.style.cssText = `
      position:fixed;bottom:1.5rem;left:50%;transform:translateX(-50%);
      padding:0.75rem 1.5rem;border-radius:10px;font-family:'Cairo',sans-serif;
      font-size:0.88rem;font-weight:600;z-index:9999;
      box-shadow:0 8px 24px rgba(0,0,0,0.4);
      animation:slideUp 0.3s ease;white-space:nowrap;
      ${type === 'success'
        ? 'background:#1B4332;border:0.5px solid #52B788;color:#95D5B2;'
        : 'background:#3D1A14;border:0.5px solid #E76F51;color:#F4A261;'}
    `;
    toast.textContent = message;
    document.body.appendChild(toast);
    setTimeout(() => toast.remove(), 3500);
  };

  // ── AUTO-DISMISS FLASH TOASTS ──
  document.querySelectorAll('.alert-toast').forEach(el => {
    setTimeout(() => {
      el.style.opacity = '0';
      el.style.transition = 'opacity 0.4s';
      setTimeout(() => el.remove(), 400);
    }, 3500);
  });

  // ── FILTER FORM AUTO-SUBMIT ON SELECT CHANGE (properties page) ──
  const filterForm = document.getElementById('filterForm');
  if (filterForm) {
    filterForm.querySelectorAll('select').forEach(sel => {
      // Only auto-submit for some selects, not all (UX choice)
      // filterForm.submit();
    });
  }

  // ── NUMBER FORMATTING INPUTS ──
  document.querySelectorAll('input[data-format="currency"]').forEach(input => {
    input.addEventListener('blur', function () {
      const val = parseFloat(this.value.replace(/,/g, ''));
      if (!isNaN(val)) this.value = val.toLocaleString('ar-EG');
    });
  });

  // ── PRICE RANGE SLIDER SYNC ──
  const minPrice = document.getElementById('minPrice');
  const maxPrice = document.getElementById('maxPrice');
  if (minPrice && maxPrice) {
    minPrice.addEventListener('input', () => {
      if (parseInt(minPrice.value) > parseInt(maxPrice.value)) {
        maxPrice.value = minPrice.value;
      }
    });
  }

  // ── SMOOTH SCROLL FOR ANCHOR LINKS ──
  document.querySelectorAll('a[href^="#"]').forEach(a => {
    a.addEventListener('click', function (e) {
      const target = document.querySelector(this.getAttribute('href'));
      if (target) {
        e.preventDefault();
        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
    });
  });

  // ── IMAGE UPLOAD DRAG & DROP ──
  const uploadZone = document.getElementById('uploadZone');
  const imageInput = document.getElementById('imageInput');
  if (uploadZone && imageInput) {
    uploadZone.addEventListener('dragover', e => {
      e.preventDefault();
      uploadZone.style.borderColor = '#C9A84C';
      uploadZone.style.background = 'rgba(201,168,76,0.06)';
    });
    uploadZone.addEventListener('dragleave', () => {
      uploadZone.style.borderColor = '';
      uploadZone.style.background = '';
    });
    uploadZone.addEventListener('drop', e => {
      e.preventDefault();
      uploadZone.style.borderColor = '';
      uploadZone.style.background = '';
      imageInput.files = e.dataTransfer.files;
      imageInput.dispatchEvent(new Event('change'));
    });
  }

  // ── SHARE BUTTON FALLBACK ──
  document.querySelectorAll('[data-share]').forEach(btn => {
    btn.addEventListener('click', () => {
      if (navigator.share) {
        navigator.share({ title: document.title, url: window.location.href });
      } else {
        navigator.clipboard.writeText(window.location.href).then(() => {
          showToast('تم نسخ الرابط', 'success');
        });
      }
    });
  });

});
