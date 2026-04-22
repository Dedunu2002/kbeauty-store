// =============================================
// 🌸 HanBoSi Korean Fashion Store - Main JS
// =============================================

const SITE_URL = document.querySelector('meta[name="site-url"]')?.content || '';

// ---- Header Scroll Effect ----
const header = document.getElementById('header');
if (header) {
  window.addEventListener('scroll', () => {
    header.classList.toggle('scrolled', window.scrollY > 50);
  });
}

// ---- Mobile Menu ----
const menuToggle = document.getElementById('menuToggle');
const mainNav = document.getElementById('mainNav');
const navOverlay = document.getElementById('navOverlay');

if (menuToggle) {
  menuToggle.addEventListener('click', () => {
    mainNav.classList.toggle('open');
    navOverlay.classList.toggle('open');
    document.body.style.overflow = mainNav.classList.contains('open') ? 'hidden' : '';
  });

  navOverlay?.addEventListener('click', closeMenu);

  function closeMenu() {
    mainNav.classList.remove('open');
    navOverlay.classList.remove('open');
    document.body.style.overflow = '';
  }
}

// ---- Search Overlay ----
const searchToggle = document.getElementById('searchToggle');
const searchOverlay = document.getElementById('searchOverlay');
const searchClose = document.getElementById('searchClose');

searchToggle?.addEventListener('click', () => {
  searchOverlay.classList.toggle('active');
  if (searchOverlay.classList.contains('active')) {
    searchOverlay.querySelector('.search-input')?.focus();
  }
});

searchClose?.addEventListener('click', () => {
  searchOverlay.classList.remove('active');
});

// Close search on Escape
document.addEventListener('keydown', (e) => {
  if (e.key === 'Escape') {
    searchOverlay?.classList.remove('active');
    closeModal();
  }
});

// ---- Top Banner Rotation ----
const bannerItems = document.querySelectorAll('.banner-item');
if (bannerItems.length > 1) {
  let current = 0;
  setInterval(() => {
    bannerItems[current].classList.remove('active');
    current = (current + 1) % bannerItems.length;
    bannerItems[current].classList.add('active');
  }, 3500);
}

// ---- Scroll Reveal Animation ----
const revealObserver = new IntersectionObserver((entries) => {
  entries.forEach((entry, index) => {
    if (entry.isIntersecting) {
      setTimeout(() => {
        entry.target.classList.add('visible');
      }, index * 80);
      revealObserver.unobserve(entry.target);
    }
  });
}, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });

document.querySelectorAll('.reveal').forEach(el => revealObserver.observe(el));

// ---- Toast Notifications ----
function showToast(message, type = 'success', duration = 3500) {
  const container = document.getElementById('toastContainer');
  if (!container) return;

  const icons = {
    success: '🎀',
    error: '😢',
    info: 'ℹ️',
    cart: '🛍️'
  };

  const toast = document.createElement('div');
  toast.className = `toast toast-${type}`;
  toast.innerHTML = `
    <span class="toast-icon">${icons[type] || icons.success}</span>
    <span>${message}</span>
  `;

  container.appendChild(toast);

  setTimeout(() => {
    toast.classList.add('hiding');
    setTimeout(() => toast.remove(), 300);
  }, duration);
}

// ---- Add to Cart ----
async function addToCart(productId, quantity = 1, size = '', color = '') {
  try {
    const response = await fetch(`${SITE_URL}/api/cart.php`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ action: 'add', product_id: productId, quantity, size, color })
    });

    const data = await response.json();

    if (data.success) {
      showToast('Added to your bag! 🛍️', 'cart');
      updateCartCount(data.cart_count);
    } else if (data.redirect) {
      window.location.href = data.redirect;
    } else {
      showToast(data.message || 'Something went wrong', 'error');
    }
  } catch (err) {
    showToast('Could not add to cart. Please try again.', 'error');
  }
}

// ---- Update Cart Count Badge ----
function updateCartCount(count) {
  const cartBtn = document.querySelector('.cart-btn');
  if (!cartBtn) return;

  let badge = cartBtn.querySelector('.cart-count');

  if (count > 0) {
    if (!badge) {
      badge = document.createElement('span');
      badge.className = 'cart-count';
      cartBtn.appendChild(badge);
    }
    badge.textContent = count;
    badge.style.animation = 'none';
    requestAnimationFrame(() => {
      badge.style.animation = '';
    });
  } else if (badge) {
    badge.remove();
  }
}

// ---- Toggle Wishlist ----
async function toggleWishlist(productId, btn) {
  try {
    const response = await fetch(`${SITE_URL}/api/wishlist.php`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ action: 'toggle', product_id: productId })
    });

    const data = await response.json();

    if (data.success) {
      const icon = btn.querySelector('i');
      if (data.wishlisted) {
        icon.className = 'fas fa-heart';
        btn.classList.add('wishlisted');
        showToast('Saved to wishlist 💗', 'success');
      } else {
        icon.className = 'far fa-heart';
        btn.classList.remove('wishlisted');
        showToast('Removed from wishlist', 'info');
      }
    } else if (data.redirect) {
      window.location.href = data.redirect;
    }
  } catch (err) {
    showToast('Could not update wishlist', 'error');
  }
}

// ---- Cart Quantity Update ----
async function updateCartQty(itemId, newQty) {
  if (newQty < 1) return removeCartItem(itemId);

  try {
    const response = await fetch(`${SITE_URL}/api/cart.php`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ action: 'update', cart_id: itemId, quantity: newQty })
    });

    const data = await response.json();

    if (data.success) {
      updateCartCount(data.cart_count);
      updateCartTotals(data.totals);
    }
  } catch (err) {
    showToast('Could not update cart', 'error');
  }
}

// ---- Remove Cart Item ----
async function removeCartItem(itemId) {
  try {
    const response = await fetch(`${SITE_URL}/api/cart.php`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ action: 'remove', cart_id: itemId })
    });

    const data = await response.json();

    if (data.success) {
      const item = document.querySelector(`[data-cart-id="${itemId}"]`);
      if (item) {
        item.style.opacity = '0';
        item.style.transform = 'translateX(20px)';
        item.style.transition = 'all 0.3s ease';
        setTimeout(() => {
          item.remove();
          updateCartCount(data.cart_count);
          updateCartTotals(data.totals);
          checkEmptyCart();
        }, 300);
      }
      showToast('Removed from bag', 'info');
    }
  } catch (err) {
    showToast('Could not remove item', 'error');
  }
}

// ---- Update Cart Totals on Page ----
function updateCartTotals(totals) {
  if (!totals) return;
  const setEl = (id, val) => {
    const el = document.getElementById(id);
    if (el) el.textContent = val;
  };
  setEl('cart-subtotal', totals.subtotal_fmt);
  setEl('cart-discount', totals.discount_fmt);
  setEl('cart-total', totals.total_fmt);
}

function checkEmptyCart() {
  const items = document.querySelectorAll('.cart-item');
  if (items.length === 0) {
    location.reload();
  }
}

// ---- Apply Coupon ----
async function applyCoupon() {
  const input = document.getElementById('couponInput');
  const code = input?.value.trim().toUpperCase();
  if (!code) return showToast('Please enter a coupon code', 'info');

  try {
    const response = await fetch(`${SITE_URL}/api/coupon.php`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ code })
    });

    const data = await response.json();

    if (data.success) {
      showToast(`Coupon applied! You saved ${data.discount_fmt} 🎉`, 'success');
      updateCartTotals(data.totals);
    } else {
      showToast(data.message || 'Invalid coupon code', 'error');
    }
  } catch (err) {
    showToast('Could not apply coupon', 'error');
  }
}

// ---- Quick View Modal ----
async function quickView(productId) {
  const overlay = document.getElementById('quickViewModal');
  const body = document.getElementById('quickViewBody');

  if (!overlay || !body) return;

  overlay.classList.add('active');
  document.body.style.overflow = 'hidden';
  body.innerHTML = `<div style="text-align:center;padding:40px;"><div class="loading-spinner">🌸</div></div>`;

  try {
    const response = await fetch(`${SITE_URL}/api/product.php?id=${productId}&view=quick`);
    const html = await response.text();
    body.innerHTML = html;
  } catch (err) {
    body.innerHTML = '<p style="text-align:center;padding:40px;color:#e86b8a;">Could not load product details.</p>';
  }
}

function closeModal() {
  const overlay = document.getElementById('quickViewModal');
  overlay?.classList.remove('active');
  document.body.style.overflow = '';
}

// ---- Product Gallery ----
function switchGalleryImage(src, thumb) {
  const mainImg = document.getElementById('galleryMain');
  if (mainImg) mainImg.src = src;

  document.querySelectorAll('.gallery-thumb').forEach(t => t.classList.remove('active'));
  thumb.classList.add('active');
}

// ---- Size Selector ----
document.addEventListener('click', (e) => {
  if (e.target.classList.contains('size-btn')) {
    document.querySelectorAll('.size-btn').forEach(b => b.classList.remove('active'));
    e.target.classList.add('active');
  }
});

// ---- Color Selector ----
document.addEventListener('click', (e) => {
  if (e.target.classList.contains('color-swatch')) {
    document.querySelectorAll('.color-swatch').forEach(s => s.classList.remove('active'));
    e.target.classList.add('active');
  }
});

// ---- Quantity Controls ----
function changeQty(btn, direction) {
  const input = btn.parentElement.querySelector('.qty-input');
  if (!input) return;
  const min = parseInt(input.min || 1);
  const max = parseInt(input.max || 99);
  let val = parseInt(input.value) || 1;
  val = Math.min(max, Math.max(min, val + direction));
  input.value = val;

  // If in cart page, update server
  const cartId = btn.closest('[data-cart-id]')?.dataset.cartId;
  if (cartId) {
    updateCartQty(cartId, val);
  }
}

// ---- Newsletter ----
function subscribeNewsletter(e) {
  e.preventDefault();
  const email = e.target.querySelector('input[type=email]').value;
  showToast(`Thank you! Welcome to HanBoSi family 🌸 We'll email ${email} soon.`, 'success', 5000);
  e.target.reset();
}

// ---- Password Toggle ----
document.querySelectorAll('.input-toggle').forEach(btn => {
  btn.addEventListener('click', () => {
    const input = btn.previousElementSibling;
    if (!input) return;
    const isPassword = input.type === 'password';
    input.type = isPassword ? 'text' : 'password';
    btn.className = `input-toggle fas fa-eye${isPassword ? '-slash' : ''}`;
  });
});

// ---- Shop Filter Toggle (Mobile) ----
const filterToggleBtn = document.getElementById('filterToggle');
const shopSidebar = document.getElementById('shopSidebar');

filterToggleBtn?.addEventListener('click', () => {
  shopSidebar?.classList.toggle('open');
});

// ---- Shop View Toggle ----
document.querySelectorAll('.view-btn').forEach(btn => {
  btn.addEventListener('click', () => {
    document.querySelectorAll('.view-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    const grid = document.getElementById('productsGrid');
    if (grid) {
      if (btn.dataset.view === 'list') {
        grid.style.gridTemplateColumns = '1fr';
      } else {
        grid.style.gridTemplateColumns = '';
      }
    }
  });
});

// ---- Image Placeholder Fallback ----
document.querySelectorAll('img').forEach(img => {
  img.addEventListener('error', function () {
    this.style.background = 'linear-gradient(135deg, #FFE4EC, #EDE4FF)';
    this.removeEventListener('error', arguments.callee);
  });
});

// ---- Smooth Scroll to section ----
document.querySelectorAll('a[href^="#"]').forEach(link => {
  link.addEventListener('click', (e) => {
    const id = link.getAttribute('href').slice(1);
    const target = document.getElementById(id);
    if (target) {
      e.preventDefault();
      target.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
  });
});

// ---- Auth Form Handling ----
const loginForm = document.getElementById('loginForm');
if (loginForm) {
  loginForm.addEventListener('submit', async (e) => {
    e.preventDefault();
    const btn = loginForm.querySelector('[type=submit]');
    const originalText = btn.innerHTML;
    btn.innerHTML = '🌸 Signing in...';
    btn.disabled = true;

    const formData = new FormData(loginForm);

    try {
      const response = await fetch(`${SITE_URL}/auth/login.php`, {
        method: 'POST',
        body: formData
      });

      const data = await response.json();

      if (data.success) {
        showToast('Welcome back! 🌸', 'success');
        setTimeout(() => window.location.href = data.redirect || `${SITE_URL}/index.php`, 800);
      } else {
        showToast(data.message || 'Invalid credentials', 'error');
        btn.innerHTML = originalText;
        btn.disabled = false;
      }
    } catch (err) {
      showToast('Login failed. Please try again.', 'error');
      btn.innerHTML = originalText;
      btn.disabled = false;
    }
  });
}

const registerForm = document.getElementById('registerForm');
if (registerForm) {
  registerForm.addEventListener('submit', async (e) => {
    e.preventDefault();
    const btn = registerForm.querySelector('[type=submit]');
    const originalText = btn.innerHTML;
    const pass = registerForm.querySelector('[name=password]').value;
    const confirmPass = registerForm.querySelector('[name=confirm_password]')?.value;

    if (confirmPass !== undefined && pass !== confirmPass) {
      showToast('Passwords do not match', 'error');
      return;
    }

    btn.innerHTML = '🌸 Creating account...';
    btn.disabled = true;

    const formData = new FormData(registerForm);

    try {
      const response = await fetch(`${SITE_URL}/auth/register.php`, {
        method: 'POST',
        body: formData
      });

      const data = await response.json();

      if (data.success) {
        showToast('Account created! Welcome to HanBoSi 🎀', 'success');
        setTimeout(() => window.location.href = data.redirect || `${SITE_URL}/index.php`, 1000);
      } else {
        showToast(data.message || 'Registration failed', 'error');
        btn.innerHTML = originalText;
        btn.disabled = false;
      }
    } catch (err) {
      showToast('Registration failed. Please try again.', 'error');
      btn.innerHTML = originalText;
      btn.disabled = false;
    }
  });
}

// ---- Close modal on backdrop click ----
document.getElementById('quickViewModal')?.addEventListener('click', (e) => {
  if (e.target.id === 'quickViewModal') closeModal();
});

console.log('🌸 HanBoSi Store loaded successfully!');
