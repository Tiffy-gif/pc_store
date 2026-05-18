/* GearUp — app.js */

// Gallery image switcher (detail page)
function switchImg(url, btn) {
  const mainImg = document.getElementById('mainImg');
  if (mainImg) mainImg.src = url;
  document.querySelectorAll('.thumb-btn').forEach(b => b.classList.remove('active'));
  if (btn) btn.classList.add('active');
}

// Quantity control (detail page)
function changeQty(delta) {
  const display = document.getElementById('qty');
  const hidden = document.getElementById('cart-qty');
  if (!display) return;
  let current = parseInt(display.textContent) || 1;
  current = Math.max(1, Math.min(99, current + delta));
  display.textContent = current;
  if (hidden) hidden.value = current;
}

// Variant selection
function selectVariant(btn, variantId) {
  document.querySelectorAll('.variant-btn').forEach(b => b.classList.remove('active'));
  btn.classList.add('active');
  const variantInput = document.getElementById('variant-id');
  if (variantInput) variantInput.value = variantId;
}

// Sort select — auto-submit on change
document.addEventListener('DOMContentLoaded', () => {
  const sortSelect = document.querySelector('.sort-select');
  const sortForm = document.getElementById('sort-form');
  if (sortSelect && sortForm) {
    sortSelect.addEventListener('change', () => {
      const hiddenSort = document.createElement('input');
      hiddenSort.type = 'hidden';
      hiddenSort.name = 'sort';
      hiddenSort.value = sortSelect.value;
      sortForm.appendChild(hiddenSort);
      sortForm.submit();
    });
  }

  // Smooth add-to-cart feedback
  const cartForm = document.querySelector('.cart-form');
  if (cartForm) {
    cartForm.addEventListener('submit', function(e) {
      const btn = cartForm.querySelector('.btn-cart');
      if (btn) {
        btn.textContent = 'Added ✓';
        btn.style.background = '#2e7d32';
        setTimeout(() => {
          btn.textContent = 'Add to Cart';
          btn.style.background = '';
        }, 1600);
      }
    });
  }

  // Active tab scroll into view
  const activeTab = document.querySelector('.tab.active');
  if (activeTab) {
    activeTab.scrollIntoView({ behavior: 'smooth', inline: 'center', block: 'nearest' });
  }

  // Mobile Menu Toggle
  const menuToggle = document.getElementById('menuToggle');
  const menuClose = document.getElementById('menuClose');
  const mobileMenu = document.getElementById('mobileMenu');
  const body = document.body;

  if (menuToggle && mobileMenu) {
    menuToggle.addEventListener('click', () => {
      mobileMenu.classList.add('active');
      body.classList.add('menu-open');
    });
  }

  if (menuClose && mobileMenu) {
    menuClose.addEventListener('click', () => {
      mobileMenu.classList.remove('active');
      body.classList.remove('menu-open');
    });
  }

  // Global Search Toggle
  const searchToggle = document.getElementById('searchToggle');
  const searchOverlay = document.getElementById('searchOverlay');
  const searchOverlayClose = document.getElementById('searchOverlayClose');
  const searchOverlayInput = document.getElementById('searchOverlayInput');

  if (searchToggle && searchOverlay) {
    searchToggle.addEventListener('click', () => {
      searchOverlay.classList.add('active');
      setTimeout(() => searchOverlayInput.focus(), 300);
    });
  }

  if (searchOverlayClose && searchOverlay) {
    searchOverlayClose.addEventListener('click', () => {
      searchOverlay.classList.remove('active');
    });
  }
});
