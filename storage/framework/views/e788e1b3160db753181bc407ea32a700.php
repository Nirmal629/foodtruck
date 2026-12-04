<?php
  $currentSlug = request()->route('slug') ?? (isset($page) && is_object($page) ? $page->slug : '');

  $isHomeActive = request()->routeIs('home') || request()->is('/') || request()->path() === '/' || request()->path() === '';
  $isMenuActive = request()->routeIs('category.list') || request()->routeIs('category.slug') || request()->routeIs('product.show') || request()->routeIs('search.product') || request()->routeIs('base.search') || request()->is('*categories*') || request()->is('*category*') || request()->is('*product*') || request()->is('*products*') || request()->is('*search*');
  $isNewsActive = request()->routeIs('blogs') || request()->routeIs('blog.*') || request()->is('*blogs*') || request()->is('*blog*');
  $isContactActive = $currentSlug === 'contact-us' || request()->is('*contact-us*') || request()->is('*contact*');
?>

<header class="furniture__header custom-old-header unified-modern-header">
  <div class="furniture__logowrap top-header-area">
    <div class="container-xxl">
      <div class="row">
        <div class="col-lg-12">
          <div class="furniture_logowrap header-main-bar d-flex justify-content-between align-items-center">

            
            <div class="furniture__headerlogo d-flex align-items-center">
              <a href="<?php echo e(route('home')); ?>" title="<?php echo e($siteSettings['sitename'] ?? 'Fortier Healthcare'); ?>" class="header-logo-link d-inline-flex align-items-center flex-shrink-0">
                <img src="<?php echo e(siteLogo()); ?>" alt="<?php echo e($siteSettings['sitename'] ?? 'Fortier Healthcare'); ?>" title="<?php echo e($siteSettings['sitename'] ?? 'Fortier Healthcare'); ?>" class="header-brand-img" />
              </a>
            </div>

            
            <nav class="menubar_box" aria-label="Main navigation">
              <ul class="navber_wrap d-flex m-0 align-items-center">
                <li class="<?php echo e($isHomeActive ? 'current-menu-item' : ''); ?>">
                  <a href="<?php echo e(route('home')); ?>" class="nav_link">Home</a>
                </li>
                <li class="<?php echo e($isMenuActive ? 'current-menu-item' : ''); ?>">
                  <a href="<?php echo e(route('category.list')); ?>" class="nav_link">Menu</a>
                </li>
                <li class="<?php echo e($isNewsActive ? 'current-menu-item' : ''); ?>">
                  <a href="<?php echo e(route('blogs')); ?>" class="nav_link">News</a>
                </li>
                <li class="<?php echo e($isContactActive ? 'current-menu-item' : ''); ?>">
                  <a href="<?php echo e(route('cms.page', 'contact-us')); ?>" class="nav_link">Contact</a>
                </li>
              </ul>
            </nav>

            
            <div class="header-right-actions d-flex align-items-center">
              <div class="itemswrp d-flex align-items-center">
                <div class="top-nav-item search-icon d-flex align-items-center">
                  <a href="javascript:void(0);" title="Search" aria-label="Search" data-bs-toggle="modal" data-bs-target="#searchModal">
                    <span class="material-symbols-outlined custom-text-white">search</span>
                  </a>
                </div>

                <div class="top-nav-item cart-icon d-flex align-items-center">
                  <a href="<?php echo e(route('cart.index')); ?>" title="Shopping Cart" aria-label="Shopping Cart">
                    <span class="material-symbols-outlined custom-text-white">local_mall</span>
                    <div class="cart-number <?php echo e(cartCount() > 0 ? '' : 'd-none'); ?>"><?php echo e(cartCount()); ?></div>
                  </a>
                </div>
              </div>

              <div class="top_accounts_wrap d-flex align-items-center">
                <div class="buttons-inline align-items-center d-flex">
                  <?php if(auth()->guard('web')->check()): ?>
                    <?php
                      $headerUser = auth()->guard('web')->user();
                      $headerUserImg = userImageById('web', $headerUser->id);
                      $headerAvatar = $headerUserImg ? $headerUserImg['image'] : asset('public/frontend/assets/img/home/top_user_thumb.jpg');
                      $headerUserName = trim($headerUser->first_name . ' ' . $headerUser->last_name) ?: 'My Account';
                    ?>
                    <div class="dropdown user-header-dropdown">
                      <button class="btn user-profile-circle-btn d-flex align-items-center justify-content-center p-0 border-0 bg-transparent rounded-circle" type="button" id="headerUserProfileDropdown" aria-expanded="false" title="<?php echo e($headerUserName); ?>">
                        <figure class="m-0 d-flex align-items-center justify-content-center rounded-circle user-circle-figure">
                          <img src="<?php echo e($headerAvatar); ?>"
                               alt="<?php echo e($headerUserName); ?>"
                               title="<?php echo e($headerUserName); ?>"
                               class="imageFit rounded-circle header-profile-avatar" />
                        </figure>
                      </button>

                      <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 header-profile-menu py-0 mt-2" aria-labelledby="headerUserProfileDropdown">
                        <li class="user-menu-info border-bottom">
                          <div class="d-flex align-items-center justify-content-between mb-1">
                            <div class="fw-bold text-dark font14 text-truncate" style="max-width: 145px;"><?php echo e($headerUserName); ?></div>
                            <span class="user-member-badge">Member</span>
                          </div>
                          <div class="text-muted font12 text-truncate"><?php echo e($headerUser->email); ?></div>
                        </li>

                        <li class="pt-2 pb-1">
                          <a class="dropdown-item d-flex align-items-center gap-2 px-3 py-2 font14" href="<?php echo e(route('profile')); ?>">
                            <span class="material-symbols-outlined profile-item-icon">person</span>
                            <span>My Profile</span>
                          </a>
                        </li>
                        <li class="pb-1">
                          <a class="dropdown-item d-flex align-items-center gap-2 px-3 py-2 font14" href="<?php echo e(route('orders')); ?>">
                            <span class="material-symbols-outlined profile-item-icon">receipt_long</span>
                            <span>My Orders</span>
                          </a>
                        </li>

                        <li><hr class="dropdown-divider my-1"></li>

                        <li class="pb-2">
                          <button type="button" class="dropdown-item d-flex align-items-center gap-2 px-3 py-2 text-danger font14 bg-transparent border-0 w-100 text-start btn-trigger-logout" style="cursor: pointer;" onclick="promptLogoutConfirmation(event)">
                            <span class="material-symbols-outlined font20 text-danger">logout</span>
                            <span>Log Out</span>
                          </button>
                        </li>
                      </ul>
                    </div>

                    <form id="header-logout-form" action="<?php echo e(route('logout')); ?>" method="POST" class="d-none">
                      <?php echo csrf_field(); ?>
                    </form>
                  <?php else: ?>
                    <a class="btn modern-header-login-btn d-inline-flex align-items-center gap-2" href="<?php echo e(route('signuplogin')); ?>" title="Login / Register">
                      <span class="material-symbols-outlined">person</span>
                      <span>Login</span>
                    </a>
                  <?php endif; ?>
                </div>
              </div>

              
              <button type="button" class="header-sidebar-toggle-btn" id="headerSidebarOpenBtn" onclick="openCustomMobileSidebar()" aria-label="Open navigation sidebar">
                <span class="material-symbols-outlined">menu</span>
              </button>
            </div>

          </div>
        </div>
      </div>
    </div>
  </div>

  
</header>

<!-- Mobile Navigation Sidebar Overlay & Drawer -->
<div class="custom-mobile-sidebar-backdrop" id="customSidebarBackdrop" onclick="closeCustomMobileSidebar()"></div>
<aside class="custom-mobile-sidebar-drawer" id="customMobileSidebar" aria-label="Mobile navigation sidebar">
  <!-- Drawer Header -->
  <div class="sidebar-drawer-header d-flex justify-content-between align-items-center">
    <div class="sidebar-brand d-flex align-items-center" style="gap: 10px;">
      <a href="<?php echo e(route('home')); ?>" class="d-flex align-items-center text-decoration-none" style="gap: 10px;">
        <img src="<?php echo e(siteLogo()); ?>" alt="<?php echo e($siteSettings['sitename'] ?? 'Fortier Healthcare'); ?>" style="max-height: 40px; object-fit: contain; border-radius: 4px;" />
      </a>
    </div>
    <button type="button" class="sidebar-close-btn" id="customSidebarCloseBtn" onclick="closeCustomMobileSidebar()" aria-label="Close sidebar">
      <span class="material-symbols-outlined">close</span>
    </button>
  </div>

  <!-- Drawer Body Navigation -->
  <div class="sidebar-drawer-body">
    <ul class="sidebar-menu-list">
      <li class="sidebar-menu-item <?php echo e($isHomeActive ? 'active' : ''); ?>">
        <a href="<?php echo e(route('home')); ?>" class="sidebar-menu-link">
          <div class="d-flex align-items-center gap-3">
            <span class="material-symbols-outlined menu-icon">home</span>
            <span>Home</span>
          </div>
        </a>
      </li>

      <li class="sidebar-menu-item <?php echo e($isMenuActive ? 'active' : ''); ?>">
        <a href="<?php echo e(route('category.list')); ?>" class="sidebar-menu-link">
          <div class="d-flex align-items-center gap-3">
            <span class="material-symbols-outlined menu-icon">restaurant_menu</span>
            <span>Menu</span>
          </div>
        </a>
      </li>

      <li class="sidebar-menu-item <?php echo e($isNewsActive ? 'active' : ''); ?>">
        <a href="<?php echo e(route('blogs')); ?>" class="sidebar-menu-link">
          <div class="d-flex align-items-center gap-3">
            <span class="material-symbols-outlined menu-icon">newspaper</span>
            <span>News</span>
          </div>
        </a>
      </li>

      <li class="sidebar-menu-item <?php echo e($isContactActive ? 'active' : ''); ?>">
        <a href="<?php echo e(route('cms.page', 'contact-us')); ?>" class="sidebar-menu-link">
          <div class="d-flex align-items-center gap-3">
            <span class="material-symbols-outlined menu-icon">support_agent</span>
            <span>Contact</span>
          </div>
        </a>
      </li>
    </ul>

    <!-- Quick Links & Accounts in Sidebar Footer -->
    <div class="sidebar-drawer-footer mt-auto pt-3 border-top">
      <div class="sidebar-footer-links d-flex flex-column gap-1">
        <a href="javascript:void(0);" class="sidebar-footer-item" data-bs-toggle="modal" data-bs-target="#searchModal" onclick="closeCustomMobileSidebar()">
          <span class="material-symbols-outlined">search</span>
          <span>Search</span>
        </a>
        <a href="<?php echo e(route('cart.index')); ?>" class="sidebar-footer-item">
          <span class="material-symbols-outlined">local_mall</span>
          <span>Shopping Cart (<?php echo e(cartCount()); ?>)</span>
        </a>
        <?php if(auth()->guard('web')->check()): ?>
          <a href="<?php echo e(route('profile')); ?>" class="sidebar-footer-item">
            <span class="material-symbols-outlined">person</span>
            <span>My Profile</span>
          </a>
          <a href="<?php echo e(route('orders')); ?>" class="sidebar-footer-item">
            <span class="material-symbols-outlined">receipt_long</span>
            <span>My Orders</span>
          </a>
          <button type="button" class="sidebar-footer-item text-danger border-0 bg-transparent w-100 text-start p-2 d-flex align-items-center gap-2" style="font-size: 0.92rem; cursor: pointer;" onclick="promptLogoutConfirmation(event)">
            <span class="material-symbols-outlined">logout</span>
            <span>Log Out</span>
          </button>
        <?php else: ?>
          <a href="<?php echo e(route('signuplogin')); ?>" class="sidebar-footer-item">
            <span class="material-symbols-outlined">login</span>
            <span>Login / Register</span>
          </a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</aside>

<!-- Embedded Styles to Guarantee Instant Reflection on All Browsers -->
<style>
/* Toggle Button in Header */
.header-sidebar-toggle-btn {
  display: none;
  background-color: #ffffff !important;
  border: 1.5px solid #d1d5db !important;
  border-radius: 8px !important;
  padding: 6px 10px !important;
  color: #111827 !important;
  cursor: pointer !important;
  align-items: center !important;
  justify-content: center !important;
  transition: all 0.2s ease !important;
  outline: none !important;
  line-height: 1 !important;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08) !important;
  z-index: 10 !important;
}

.header-sidebar-toggle-btn:hover,
.header-sidebar-toggle-btn:focus {
  background-color: #f3f4f6 !important;
  color: #f0b334 !important;
  border-color: #f0b334 !important;
}

.header-sidebar-toggle-btn .material-symbols-outlined {
  font-size: 28px !important;
  line-height: 1 !important;
  display: block !important;
}

/* Backdrop */
.custom-mobile-sidebar-backdrop {
  position: fixed !important;
  top: 0 !important;
  left: 0 !important;
  width: 100vw !important;
  height: 100vh !important;
  background: rgba(15, 23, 42, 0.65) !important;
  backdrop-filter: blur(4px) !important;
  -webkit-backdrop-filter: blur(4px) !important;
  z-index: 999998 !important;
  opacity: 0 !important;
  visibility: hidden !important;
  pointer-events: none !important;
  transition: opacity 0.35s ease, visibility 0.35s ease !important;
}

.custom-mobile-sidebar-backdrop.active {
  opacity: 1 !important;
  visibility: visible !important;
  pointer-events: auto !important;
}

/* Sidebar Drawer */
.custom-mobile-sidebar-drawer {
  position: fixed !important;
  top: 0 !important;
  right: 0 !important;
  width: 330px !important;
  max-width: 86vw !important;
  height: 100vh !important;
  height: 100dvh !important;
  background: #ffffff !important;
  z-index: 999999 !important;
  box-shadow: -10px 0 35px rgba(0, 0, 0, 0.2) !important;
  transform: translateX(100%) !important;
  transition: transform 0.38s cubic-bezier(0.16, 1, 0.3, 1) !important;
  display: flex !important;
  flex-direction: column !important;
  overflow-y: auto !important;
  overflow-x: hidden !important;
}

.custom-mobile-sidebar-drawer.active {
  transform: translateX(0) !important;
}

body.sidebar-open {
  overflow: hidden !important;
}

/* Logout Confirmation Modal Layering */
#logoutConfirmModal {
  z-index: 1000005 !important;
}

#logoutConfirmModal.show {
  display: block !important;
}

/* body.modal-open .modal-backdrop,
.modal-backdrop.logout-modal-backdrop {
  z-index: 1000000 !important;
} */

/* Sidebar Header */
.sidebar-drawer-header {
  padding: 1.2rem 1.25rem !important;
  border-bottom: 1px solid #f1f5f9 !important;
  background: #ffffff !important;
  position: sticky !important;
  top: 0 !important;
  z-index: 2 !important;
}

.sidebar-close-btn {
  background: #f8fafc !important;
  border: 1px solid #e2e8f0 !important;
  border-radius: 50% !important;
  width: 38px !important;
  height: 38px !important;
  display: flex !important;
  align-items: center !important;
  justify-content: center !important;
  color: #64748b !important;
  cursor: pointer !important;
  transition: all 0.25s ease !important;
  outline: none !important;
}

.sidebar-close-btn:hover {
  background: #fee2e2 !important;
  color: #ef4444 !important;
  border-color: #fca5a5 !important;
  transform: rotate(90deg) !important;
}

.sidebar-close-btn .material-symbols-outlined {
  font-size: 20px !important;
}

/* Sidebar Body */
.sidebar-drawer-body {
  padding: 1.25rem !important;
  flex: 1 !important;
  display: flex !important;
  flex-direction: column !important;
}

.sidebar-menu-list {
  list-style: none !important;
  padding: 0 !important;
  margin: 0 !important;
  display: flex !important;
  flex-direction: column !important;
  gap: 6px !important;
}

.sidebar-menu-item {
  border-radius: 12px !important;
  overflow: hidden !important;
}

.sidebar-menu-link {
  display: flex !important;
  align-items: center !important;
  justify-content: space-between !important;
  padding: 12px 14px !important;
  color: #334155 !important;
  text-decoration: none !important;
  font-weight: 500 !important;
  font-size: 1rem !important;
  border-radius: 12px !important;
  transition: all 0.2s ease !important;
}

.sidebar-menu-link:hover,
.sidebar-menu-item.active > .sidebar-menu-link {
  background: #f0b334 !important;
  color: #ffffff !important;
  font-weight: 600 !important;
}

.sidebar-menu-link .menu-icon {
  font-size: 22px !important;
  color: #94a3b8 !important;
  transition: color 0.2s ease !important;
}

.sidebar-menu-link:hover .menu-icon,
.sidebar-menu-item.active > .sidebar-menu-link .menu-icon {
  color: #ffffff !important;
}

/* Submenu */
.sidebar-dropdown-toggle .dropdown-arrow {
  font-size: 20px !important;
  color: #94a3b8 !important;
  transition: transform 0.3s ease !important;
}

.sidebar-dropdown-toggle.expanded .dropdown-arrow {
  transform: rotate(180deg) !important;
  color: #f0b334 !important;
}

.sidebar-submenu {
  list-style: none !important;
  padding: 0 0 0 2.5rem !important;
  margin: 0 !important;
  max-height: 0 !important;
  overflow: hidden !important;
  opacity: 0 !important;
  transition: max-height 0.35s ease, opacity 0.25s ease !important;
}

.sidebar-submenu.open {
  max-height: 200px !important;
  opacity: 1 !important;
  padding-top: 4px !important;
  padding-bottom: 6px !important;
}

.sidebar-submenu-link {
  display: flex !important;
  align-items: center !important;
  gap: 10px !important;
  padding: 8px 12px !important;
  color: #64748b !important;
  text-decoration: none !important;
  font-size: 0.95rem !important;
  font-weight: 500 !important;
  border-radius: 8px !important;
  transition: all 0.2s ease !important;
}

.sidebar-submenu-link:hover {
  color: #f0b334 !important;
  background: #f8fafc !important;
}

.sidebar-submenu-link .submenu-dot {
  width: 6px !important;
  height: 6px !important;
  border-radius: 50% !important;
  background: #cbd5e1 !important;
  transition: background 0.2s ease !important;
}

.sidebar-submenu-link:hover .submenu-dot {
  background: #f0b334 !important;
}

/* Footer Links */
.sidebar-drawer-footer {
  margin-top: auto !important;
}

.sidebar-footer-item {
  display: flex !important;
  align-items: center !important;
  gap: 10px !important;
  padding: 10px 12px !important;
  color: #64748b !important;
  text-decoration: none !important;
  font-size: 0.92rem !important;
  font-weight: 500 !important;
  border-radius: 8px !important;
  transition: all 0.2s ease !important;
}

.sidebar-footer-item:hover {
  color: #f0b334 !important;
  background: #f1f5f9 !important;
}

.sidebar-footer-item .material-symbols-outlined {
  font-size: 20px !important;
}

/* =========================================================
   UNIFIED MODERN HEADER DESIGN
   ========================================================= */
:root {
  --primary-glow: #f99603;
  --primary: #ec6100;
  --accent: #cc2823;
}

@supports (color: oklch(76% .17 65)) {
  :root {
    --primary-glow: oklch(76% .17 65);
    --primary: oklch(66% .19 45);
    --accent: oklch(55% .2 28);
  }
}

html,
body {
  overflow-x: clip !important;
}

body {
  padding-top: 0 !important;
}

.unified-modern-header,
.unified-modern-header.custom-old-header {
  position: sticky !important;
  top: 0 !important;
  left: 0 !important;
  width: 100% !important;
  z-index: 1030 !important;
  background: rgb(255, 246, 231) !important;
  backdrop-filter: blur(12px) !important;
  -webkit-backdrop-filter: blur(12px) !important;
  border-bottom: 1px solid rgba(15, 23, 42, 0.08) !important;
  box-shadow: 0 2px 16px rgba(15, 23, 42, 0.04) !important;
  animation: none !important;
  transform: none !important;
  transition: box-shadow 0.25s ease, background-color 0.25s ease !important;
}

.unified-modern-header.sticky,
.unified-modern-header.custom-old-header.sticky {
  position: sticky !important;
  top: 0 !important;
  left: 0 !important;
  width: 100% !important;
  z-index: 1030 !important;
  background: rgba(255, 250, 243, 0.97) !important;
  box-shadow: 0 10px 28px rgba(42, 24, 16, 0.09) !important;
  animation: none !important;
  transform: none !important;
}

.unified-modern-header .top-header-area {
  padding: 12px 0 !important;
  border-bottom: none !important;
  background: transparent !important;
}

.unified-modern-header .header-main-bar {
  gap: 1.5rem !important;
  min-height: 54px !important;
}

/* Brand Logo (Always Visible Across All Breakpoints) */
.unified-modern-header .furniture__headerlogo,
.furniture__logowrap .furniture__headerlogo {
  display: flex !important;
  align-items: center !important;
  background: transparent !important;
  box-shadow: none !important;
  border-radius: 0 !important;
  padding: 0 !important;
  margin: 0 !important;
  flex-shrink: 0 !important;
}

.unified-modern-header .header-logo-link {
  display: inline-flex !important;
  align-items: center !important;
  text-decoration: none !important;
  transition: transform 0.25s ease, opacity 0.25s ease !important;
}

.unified-modern-header .header-logo-link:hover {
  transform: scale(1.02) !important;
  opacity: 0.92 !important;
}

.unified-modern-header .furniture__headerlogo .header-brand-img {
  max-height: 54px !important;
  width: auto !important;
  object-fit: contain !important;
  border-radius: 6px !important;
  display: block !important;
}

/* Center Navigation (Home, Menu, News, Contact) */
.unified-modern-header .menubar_box {
  display: flex !important;
  align-items: center !important;
  justify-content: center !important;
  flex: 1 1 auto !important;
}

.unified-modern-header .navber_wrap {
  display: flex !important;
  align-items: center !important;
  justify-content: center !important;
  list-style: none !important;
  padding: 0 !important;
  margin: 0 !important;
  gap: 8px !important;
}

.unified-modern-header .navber_wrap li {
  list-style: none !important;
  position: relative !important;
  margin: 0 !important;
}

.unified-modern-header .navber_wrap li > a.nav_link {
  position: relative !important;
  display: inline-flex !important;
  align-items: center !important;
  justify-content: center !important;
  font-family: 'Rubik', system-ui, -apple-system, sans-serif !important;
  font-size: 15px !important;
  font-weight: 500 !important;
  letter-spacing: 0.2px !important;
  text-transform: capitalize !important;
  text-decoration: none !important;
  color: #334155 !important;
  padding: 5px 20px !important;
  border-radius: 9999px !important;
  background: transparent !important;
  text-shadow: none !important;
  transition: color 0.22s ease, background-color 0.22s ease, transform 0.22s ease !important;
}

.unified-modern-header .navber_wrap li > a.nav_link::after {
  content: "" !important;
  position: absolute !important;
  bottom: 4px !important;
  left: 50% !important;
  transform: translateX(-50%) scaleX(0) !important;
  width: 22px !important;
  height: 2.5px !important;
  border-radius: 999px !important;
  background-color: #f0b334 !important;
  transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1) !important;
  display: block !important;
}

.unified-modern-header .navber_wrap li:hover > a.nav_link {
  color: #c98806 !important;
  background-color: rgba(240, 179, 52, 0.1) !important;
}

.unified-modern-header .navber_wrap li:hover > a.nav_link::after {
  transform: translateX(-50%) scaleX(1) !important;
}

.unified-modern-header .navber_wrap li.current-menu-item > a.nav_link {
  color: #b87900 !important;
  background-color: rgba(240, 179, 52, 0.14) !important;
  font-weight: 600 !important;
  text-shadow: none !important;
}

.unified-modern-header .navber_wrap li.current-menu-item > a.nav_link::after {
  transform: translateX(-50%) scaleX(1) !important;
  width: 26px !important;
  background-color: #f0b334 !important;
}

/* Right Action Cluster (Search, Cart, Login / Profile, Mobile Toggle) */
.unified-modern-header .header-right-actions {
  display: flex !important;
  align-items: center !important;
  gap: 12px !important;
  flex-shrink: 0 !important;
}

.unified-modern-header .header-right-actions .itemswrp {
  display: flex !important;
  align-items: center !important;
  gap: 10px !important;
}

.unified-modern-header .top_accounts_wrap {
  position: relative !important;
  padding-left: 12px !important;
  border-left: 1px solid #e2e8f0 !important;
}

/* Search & Cart Icon Buttons */
.unified-modern-header .top-nav-item.search-icon,
.unified-modern-header .top-nav-item.cart-icon,
.unified-modern-header .top-nav-item.wish-icon {
  position: relative !important;
  display: inline-flex !important;
  align-items: center !important;
  justify-content: center !important;
}

.unified-modern-header .top-nav-item.search-icon a,
.unified-modern-header .top-nav-item.cart-icon a,
.unified-modern-header .top-nav-item.wish-icon a {
  display: inline-flex !important;
  align-items: center !important;
  justify-content: center !important;
  width: 40px !important;
  height: 40px !important;
  min-width: 40px !important;
  min-height: 40px !important;
  max-width: 40px !important;
  max-height: 40px !important;
  border-radius: 50% !important;
  background-color: #f8fafc !important;
  border: 1.5px solid #e2e8f0 !important;
  color: #1e293b !important;
  text-decoration: none !important;
  position: relative !important;
  box-shadow: 0 1px 3px rgba(15, 23, 42, 0.05) !important;
  transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1) !important;
  padding: 0 !important;
  margin: 0 !important;
  cursor: pointer !important;
  aspect-ratio: 1 / 1 !important;
  box-sizing: border-box !important;
  outline: none !important;
}

.unified-modern-header .top-nav-item.search-icon a:hover,
.unified-modern-header .top-nav-item.cart-icon a:hover,
.unified-modern-header .top-nav-item.wish-icon a:hover,
.unified-modern-header .top-nav-item.search-icon a:focus-visible,
.unified-modern-header .top-nav-item.cart-icon a:focus-visible,
.unified-modern-header .top-nav-item.wish-icon a:focus-visible {
  background-color: #ec6100 !important;
  background-image: linear-gradient(135deg, #f99603, #ec6100 45%, #cc2823) !important;
  background-image: linear-gradient(135deg, var(--primary-glow, #f99603), var(--primary, #ec6100) 45%, var(--accent, #cc2823)) !important;
  background-origin: border-box !important;
  border-color: transparent !important;
  color: #ffffff !important;
  transform: translateY(-2px) !important;
  box-shadow: 0 6px 18px rgba(236, 97, 0, 0.38) !important;
}

.unified-modern-header .top-nav-item.search-icon a:active,
.unified-modern-header .top-nav-item.cart-icon a:active,
.unified-modern-header .top-nav-item.wish-icon a:active {
  transform: translateY(0) scale(0.95) !important;
}

.unified-modern-header .top-nav-item.search-icon a .material-symbols-outlined,
.unified-modern-header .top-nav-item.cart-icon a .material-symbols-outlined,
.unified-modern-header .top-nav-item.wish-icon a .material-symbols-outlined,
.unified-modern-header .top-nav-item .custom-text-white {
  font-size: 20px !important;
  color: #1e293b !important;
  line-height: 1 !important;
  display: block !important;
  transition: color 0.22s ease, transform 0.22s ease !important;
}

.unified-modern-header .top-nav-item.search-icon a:hover .material-symbols-outlined,
.unified-modern-header .top-nav-item.cart-icon a:hover .material-symbols-outlined,
.unified-modern-header .top-nav-item.wish-icon a:hover .material-symbols-outlined,
.unified-modern-header .top-nav-item.search-icon a:focus-visible .material-symbols-outlined,
.unified-modern-header .top-nav-item.cart-icon a:focus-visible .material-symbols-outlined {
  color: #ffffff !important;
  transform: scale(1.06) !important;
}

/* Cart Number Badge */
.unified-modern-header .top-nav-item.cart-icon .cart-number,
.unified-modern-header .top-nav-item.wish-icon .wishlist-number {
  position: absolute !important;
  top: -5px !important;
  right: -5px !important;
  background-color: #ec6100 !important;
  background-image: linear-gradient(135deg, #f99603, #ec6100 45%, #cc2823) !important;
  background-image: linear-gradient(135deg, var(--primary-glow, #f99603), var(--primary, #ec6100) 45%, var(--accent, #cc2823)) !important;
  background-origin: border-box !important;
  color: #ffffff !important;
  font-size: 11px !important;
  font-weight: 700 !important;
  font-family: 'Rubik', system-ui, -apple-system, sans-serif !important;
  min-width: 20px !important;
  height: 20px !important;
  line-height: 16px !important;
  border-radius: 999px !important;
  padding: 0 5px !important;
  display: flex !important;
  align-items: center !important;
  justify-content: center !important;
  border: 2px solid #ffffff !important;
  box-shadow: 0 2px 6px rgba(15, 23, 42, 0.22) !important;
  pointer-events: none !important;
  user-select: none !important;
  z-index: 5 !important;
  animation: cartBadgePop 0.35s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards !important;
}

@keyframes cartBadgePop {
  0% {
    transform: scale(0.4);
    opacity: 0;
  }
  70% {
    transform: scale(1.22);
    opacity: 1;
  }
  100% {
    transform: scale(1);
    opacity: 1;
  }
}

@keyframes cartIconBump {
  0% { transform: scale(1); }
  25% { transform: scale(1.2) translateY(-3px); }
  50% { transform: scale(0.92) translateY(1px); }
  75% { transform: scale(1.08) translateY(-1px); }
  100% { transform: scale(1) translateY(0); }
}

.top-nav-item.cart-icon.cart-bump a {
  animation: cartIconBump 0.55s cubic-bezier(0.34, 1.56, 0.64, 1) !important;
}

/* Login CTA Button */
.unified-modern-header a.btn.modern-header-login-btn,
.unified-modern-header .modern-header-login-btn {
  background-color: #ec6100 !important;
  background-image: linear-gradient(135deg, #f99603, #ec6100 45%, #cc2823) !important;
  background-image: linear-gradient(135deg, var(--primary-glow, #f99603), var(--primary, #ec6100) 45%, var(--accent, #cc2823)) !important;
  color: #ffffff !important;
  font-family: 'Rubik', system-ui, -apple-system, sans-serif !important;
  font-size: 14px !important;
  font-weight: 600 !important;
  letter-spacing: 0.25px !important;
  padding: 9px 22px !important;
  border-radius: 9999px !important;
  border: none !important;
  box-shadow: 0 4px 15px rgba(236, 97, 0, 0.34) !important;
  transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1) !important;
  text-decoration: none !important;
  line-height: 1.2 !important;
  white-space: nowrap !important;
}

.unified-modern-header a.btn.modern-header-login-btn .material-symbols-outlined,
.unified-modern-header .modern-header-login-btn .material-symbols-outlined {
  font-size: 18px !important;
  line-height: 1 !important;
  color: #ffffff !important;
}

.unified-modern-header a.btn.modern-header-login-btn:hover,
.unified-modern-header a.btn.modern-header-login-btn:focus-visible,
.unified-modern-header .modern-header-login-btn:hover,
.unified-modern-header .modern-header-login-btn:focus-visible {
  background-color: #cc2823 !important;
  background-image: linear-gradient(135deg, #f99603, #ec6100 45%, #cc2823) !important;
  background-image: linear-gradient(135deg, var(--primary-glow, #f99603), var(--primary, #ec6100) 45%, var(--accent, #cc2823)) !important;
  filter: brightness(1.06) saturate(1.06) !important;
  color: #ffffff !important;
  transform: translateY(-2px) !important;
  box-shadow: 0 8px 22px rgba(204, 40, 35, 0.42) !important;
}

.unified-modern-header a.btn.modern-header-login-btn:active,
.unified-modern-header .modern-header-login-btn:active {
  transform: translateY(0) scale(0.97) !important;
  filter: brightness(0.98) !important;
}

/* User Profile Circle and Dropdown */
.unified-modern-header .user-header-dropdown {
  position: relative !important;
  display: inline-flex !important;
  align-items: center !important;
  justify-content: center !important;
  width: 40px !important;
  height: 40px !important;
  min-width: 40px !important;
  max-width: 40px !important;
  min-height: 40px !important;
  max-height: 40px !important;
  flex-shrink: 0 !important;
  box-sizing: border-box !important;
}

.unified-modern-header .user-header-dropdown .dropdown-toggle::after {
  display: none !important;
}

.unified-modern-header .user-profile-circle-btn {
  width: 40px !important;
  height: 40px !important;
  min-width: 40px !important;
  max-width: 40px !important;
  min-height: 40px !important;
  max-height: 40px !important;
  border-radius: 50% !important;
  padding: 0 !important;
  margin: 0 !important;
  display: flex !important;
  align-items: center !important;
  justify-content: center !important;
  border: 2px solid var(--primary, #ec6100) !important;
  background: #ffffff !important;
  cursor: pointer !important;
  box-shadow: 0 4px 14px -2px rgba(236, 97, 0, 0.34) !important;
  transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1) !important;
  overflow: hidden !important;
  outline: none !important;
  flex-shrink: 0 !important;
  box-sizing: border-box !important;
  line-height: 1 !important;
  aspect-ratio: 1 / 1 !important;
}

.unified-modern-header .user-profile-circle-btn:hover,
.unified-modern-header .user-profile-circle-btn:focus,
.unified-modern-header .user-profile-circle-btn[aria-expanded="true"],
.unified-modern-header .user-profile-circle-btn.show,
.unified-modern-header .user-header-dropdown.show .user-profile-circle-btn {
  border-color: var(--accent, #cc2823) !important;
  box-shadow: 0 0 0 3px rgba(236, 97, 0, 0.16), 0 8px 18px -4px rgba(236, 97, 0, 0.42) !important;
  transform: translateY(-1px) scale(1.04) !important;
}

.unified-modern-header .user-profile-circle-btn:active {
  transform: translateY(0) scale(0.96) !important;
}

.unified-modern-header .user-circle-figure {
  width: 100% !important;
  height: 100% !important;
  margin: 0 !important;
  padding: 0 !important;
  border-radius: 50% !important;
  overflow: hidden !important;
  display: flex !important;
  align-items: center !important;
  justify-content: center !important;
  aspect-ratio: 1 / 1 !important;
}

.unified-modern-header .header-profile-avatar {
  width: 100% !important;
  height: 100% !important;
  object-fit: cover !important;
  border-radius: 50% !important;
  display: block !important;
}

.header-profile-menu {
  position: absolute !important;
  top: calc(100% + 10px) !important;
  right: 0 !important;
  left: auto !important;
  min-width: 252px !important;
  max-width: calc(100vw - 24px) !important;
  background-color: #ffffff !important;
  border: 1px solid rgba(236, 97, 0, 0.18) !important;
  border-top: none !important;
  border-radius: 18px !important;
  box-shadow: 0 22px 48px -12px rgba(35, 20, 13, 0.24), 0 8px 18px -4px rgba(236, 97, 0, 0.14) !important;
  margin: 0 !important;
  padding: 4px 0 2px !important;
  overflow: hidden !important;
  z-index: 1100 !important;
  transform-origin: top right !important;
  display: none !important;
}

.header-profile-menu::before {
  content: "" !important;
  position: absolute !important;
  top: 0 !important;
  left: 0 !important;
  right: 0 !important;
  height: 4px !important;
  background: linear-gradient(90deg, var(--primary-glow, #f99603) 0%, var(--primary, #ec6100) 55%, var(--accent, #cc2823) 100%) !important;
  pointer-events: none !important;
  z-index: 2 !important;
}

.user-header-dropdown:hover > .header-profile-menu:not(.show),
.user-header-dropdown.hover-open > .header-profile-menu:not(.show) {
  display: none !important;
  opacity: 0 !important;
  visibility: hidden !important;
  pointer-events: none !important;
}

.header-profile-menu.show,
.user-header-dropdown.show > .header-profile-menu {
  display: block !important;
  opacity: 1 !important;
  visibility: visible !important;
  transform: translateY(0) scale(1) !important;
  pointer-events: auto !important;
  animation: profileMenuFadeIn 0.2s cubic-bezier(0.16, 1, 0.3, 1) !important;
}

.header-profile-menu .user-menu-info {
  background: linear-gradient(135deg, #fffaf3 0%, #fff1df 100%) !important;
  border-bottom: 1px solid rgba(236, 97, 0, 0.14) !important;
  padding: 14px 16px !important;
}

.header-profile-menu .user-menu-info .text-dark {
  color: #23140d !important;
  font-weight: 800 !important;
}

.header-profile-menu .user-menu-info .text-muted {
  color: #7c5c49 !important;
}

.user-member-badge {
  font-size: 10.5px !important;
  font-weight: 700 !important;
  color: #c2410c !important;
  background-color: #fff0dd !important;
  border: 1px solid rgba(236, 97, 0, 0.26) !important;
  padding: 2px 9px !important;
  border-radius: 9999px !important;
  text-transform: uppercase !important;
  letter-spacing: 0.5px !important;
}

@keyframes profileMenuFadeIn {
  from {
    opacity: 0;
    transform: translateY(8px) scale(0.97);
  }
  to {
    opacity: 1;
    transform: translateY(0) scale(1);
  }
}

.header-profile-menu .dropdown-divider {
  border-top: 1px solid rgba(236, 97, 0, 0.12) !important;
  margin: 4px 12px !important;
  opacity: 1 !important;
}

.header-profile-menu .dropdown-item {
  transition: all 0.2s ease !important;
  border-radius: 10px !important;
  margin: 3px 8px !important;
  width: calc(100% - 16px) !important;
  padding: 9px 12px !important;
  font-size: 13.5px !important;
  font-weight: 600 !important;
  color: #3f271b !important;
}

.header-profile-menu .dropdown-item:hover {
  background: linear-gradient(135deg, #fff6ea 0%, #ffeed9 100%) !important;
  color: var(--primary, #ec6100) !important;
  font-weight: 700 !important;
  padding-left: 16px !important;
  transform: translateX(2px) !important;
}

.header-profile-menu .dropdown-item .profile-item-icon {
  font-size: 20px !important;
  color: #8c6d5c !important;
  transition: all 0.2s ease !important;
}

.header-profile-menu .dropdown-item:hover .profile-item-icon {
  color: var(--primary, #ec6100) !important;
}

.header-profile-menu .dropdown-item.text-danger {
  color: #5b4031 !important;
}

.header-profile-menu .dropdown-item.text-danger .material-symbols-outlined {
  color: var(--accent, #cc2823) !important;
}

.header-profile-menu .dropdown-item.text-danger:hover {
  background: #fff1f2 !important;
  background-color: #fff1f2 !important;
  color: var(--accent, #cc2823) !important;
  font-weight: 700 !important;
}

.header-profile-menu .dropdown-item.text-danger:hover .material-symbols-outlined {
  color: var(--accent, #cc2823) !important;
}

/* Responsive Media Queries */
@media (max-width: 991.98px) {
  .unified-modern-header .menubar_box {
    display: none !important;
  }
  .unified-modern-header .header-sidebar-toggle-btn {
    display: inline-flex !important;
  }
  .unified-modern-header .header-right-actions {
    gap: 8px !important;
  }
  section, .section, .py-5, .py-lg-5, .modern-about-section, .welcomeText, .yearsexprience, .businessExcellence {
    padding-top: 2.25rem !important;
    padding-bottom: 2.25rem !important;
  }
  .living__home-hero, .living__home-hero--media, .about_hero_banner, .about_hero_banner .living__home-hero--media {
    height: 360px !important;
    max-height: 360px !important;
  }
  .about-image-wrapper img {
    height: 320px !important;
  }
}

@media (max-width: 575.98px) {
  .container, .container-fluid, .container-xxl {
    padding-left: 14px !important;
    padding-right: 14px !important;
  }
  section, .section, .py-5, .py-lg-5, .modern-about-section, .welcomeText, .yearsexprience, .businessExcellence {
    padding-top: 1.6rem !important;
    padding-bottom: 1.6rem !important;
  }
  .unified-modern-header .top-header-area {
    padding: 10px 0 !important;
  }
  .unified-modern-header .furniture__headerlogo .header-brand-img {
    max-height: 40px !important;
  }
  .unified-modern-header .top_accounts_wrap {
    padding-left: 8px !important;
  }
  .unified-modern-header .modern-header-login-btn {
    padding: 7px 14px !important;
    font-size: 13px !important;
  }
  .unified-modern-header .top-nav-item.search-icon a,
  .unified-modern-header .top-nav-item.cart-icon a {
    width: 36px !important;
    height: 36px !important;
    min-width: 36px !important;
    min-height: 36px !important;
    max-width: 36px !important;
    max-height: 36px !important;
  }
  .living__home-hero, .living__home-hero--media, .about_hero_banner, .about_hero_banner .living__home-hero--media {
    height: 240px !important;
    max-height: 240px !important;
  }
  .about-image-wrapper img {
    height: 220px !important;
  }
}

@media (min-width: 992px) {
  .header-sidebar-toggle-btn {
    display: none !important;
  }
  .custom-mobile-sidebar-drawer,
  .custom-mobile-sidebar-backdrop {
    display: none !important;
  }
}
</style>

<!-- Reliable Global Script Handlers -->
<script>
  function openCustomMobileSidebar() {
    var sidebar = document.getElementById('customMobileSidebar');
    var backdrop = document.getElementById('customSidebarBackdrop');
    if (backdrop) {
      backdrop.style.opacity = '';
      backdrop.style.visibility = '';
      backdrop.style.pointerEvents = '';
      backdrop.classList.add('active');
    }
    if (sidebar) sidebar.classList.add('active');
    document.body.classList.add('sidebar-open');
  }

  function closeCustomMobileSidebar() {
    var sidebar = document.getElementById('customMobileSidebar');
    var backdrop = document.getElementById('customSidebarBackdrop');
    if (sidebar) sidebar.classList.remove('active');
    if (backdrop) {
      backdrop.classList.remove('active');
      backdrop.style.opacity = '0';
      backdrop.style.visibility = 'hidden';
      backdrop.style.pointerEvents = 'none';
    }
    document.body.classList.remove('sidebar-open');
  }

  function toggleSidebarServices(e) {
    if (e) {
      e.preventDefault();
      e.stopPropagation();
    }
    var toggle = document.getElementById('sidebarServicesToggle');
    var submenu = document.getElementById('sidebarServicesSubmenu');
    if (toggle && submenu) {
      toggle.classList.toggle('expanded');
      submenu.classList.toggle('open');
    }
  }

  window.openCustomMobileSidebar = openCustomMobileSidebar;
  window.closeCustomMobileSidebar = closeCustomMobileSidebar;
  window.toggleSidebarServices = toggleSidebarServices;

  // Additional keyboard & link event listeners
  document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
      closeCustomMobileSidebar();
      closeLogoutConfirmModal();
    }
  });

  document.addEventListener('click', function(e) {
    var target = e.target.closest('.custom-mobile-sidebar-drawer a:not(.sidebar-dropdown-toggle), .custom-mobile-sidebar-drawer button:not(.sidebar-dropdown-toggle):not(.sidebar-close-btn)');
    if (target && !target.classList.contains('sidebar-footer-item')) {
      closeCustomMobileSidebar();
    }
  });

  function closeHeaderProfileDropdown() {
    var dropdowns = document.querySelectorAll('.user-header-dropdown');
    dropdowns.forEach(function(dd) {
      dd.classList.remove('show', 'hover-open');
      var btn = dd.querySelector('#headerUserProfileDropdown, .user-profile-circle-btn');
      if (btn) {
        btn.classList.remove('show');
        btn.setAttribute('aria-expanded', 'false');
        if (window.bootstrap && window.bootstrap.Dropdown) {
          try {
            var bsDropdown = window.bootstrap.Dropdown.getInstance(btn);
            if (bsDropdown && typeof bsDropdown.hide === 'function') {
              bsDropdown.hide();
            }
          } catch (err) {}
        }
      }
      var menu = dd.querySelector('.header-profile-menu');
      if (menu) {
        menu.classList.remove('show');
      }
    });
  }

  function ensureLogoutModalInBody() {
    var modalEl = document.getElementById('logoutConfirmModal');
    if (modalEl && modalEl.parentNode !== document.body) {
      document.body.appendChild(modalEl);
    }
    return modalEl;
  }

  function promptLogoutConfirmation(e) {
    if (e) {
      if (typeof e.preventDefault === 'function') e.preventDefault();
      if (typeof e.stopPropagation === 'function') e.stopPropagation();
    }

    // 1. Immediately close the user profile dropdown
    closeHeaderProfileDropdown();
    if (typeof closeUserProfileDropdown === 'function') {
      closeUserProfileDropdown();
    }

    // 2. Immediately close mobile sidebar drawer & backdrop without delay
    closeCustomMobileSidebar();

    // 3. Ensure modal is in body to avoid any parent container stacking context or transform trapping
    var modalEl = ensureLogoutModalInBody();
    if (!modalEl) {
      if (confirm('Are you sure you want to log out?')) {
        submitHeaderLogout();
      }
      return;
    }

    // 4. Open modal via Bootstrap 5 getOrCreateInstance / new instance
    try {
      if (window.bootstrap && window.bootstrap.Modal) {
        var modalInstance = (typeof window.bootstrap.Modal.getOrCreateInstance === 'function')
          ? window.bootstrap.Modal.getOrCreateInstance(modalEl)
          : (window.bootstrap.Modal.getInstance(modalEl) || new window.bootstrap.Modal(modalEl));
        modalInstance.show();
        return;
      }
    } catch (err) {
      console.warn('Bootstrap modal open error:', err);
    }

    // 5. Fallback via jQuery modal
    if (window.jQuery && typeof window.jQuery(modalEl).modal === 'function') {
      window.jQuery(modalEl).modal('show');
      return;
    }

    // 6. Native DOM Fallback
    modalEl.classList.add('show');
    modalEl.style.display = 'block';
    modalEl.setAttribute('aria-modal', 'true');
    modalEl.removeAttribute('aria-hidden');
    document.body.classList.add('modal-open');
    if (!document.querySelector('.modal-backdrop')) {
      var bd = document.createElement('div');
      bd.className = 'modal-backdrop fade show logout-modal-backdrop';
      bd.id = 'manualLogoutBackdrop';
      bd.onclick = closeLogoutConfirmModal;
      document.body.appendChild(bd);
    }
  }

  function closeLogoutConfirmModal() {
    var modalEl = document.getElementById('logoutConfirmModal');
    if (!modalEl) return;

    try {
      if (window.bootstrap && window.bootstrap.Modal) {
        var inst = (typeof window.bootstrap.Modal.getInstance === 'function')
          ? window.bootstrap.Modal.getInstance(modalEl)
          : null;
        if (inst) {
          inst.hide();
          return;
        }
      }
    } catch (e) {}

    if (window.jQuery && typeof window.jQuery(modalEl).modal === 'function') {
      window.jQuery(modalEl).modal('hide');
      return;
    }

    modalEl.classList.remove('show');
    modalEl.style.display = 'none';
    modalEl.setAttribute('aria-hidden', 'true');
    modalEl.removeAttribute('aria-modal');
    document.body.classList.remove('modal-open');
    var bds = document.querySelectorAll('.modal-backdrop, #manualLogoutBackdrop');
    bds.forEach(function(b) { b.remove(); });
  }

  function submitHeaderLogout() {
    var form = document.getElementById('header-logout-form');
    if (form) {
      form.submit();
    }
  }

  function initHeaderProfileDropdown() {
    if (typeof initUserProfileDropdown === 'function') {
      initUserProfileDropdown();
    }
  }

  function initLogoutModalBackdropWatcher() {
    var logoutModalEl = document.getElementById('logoutConfirmModal');
    if (logoutModalEl) {
      logoutModalEl.addEventListener('show.bs.modal', function() {
        closeHeaderProfileDropdown();
        if (typeof closeUserProfileDropdown === 'function') {
          closeUserProfileDropdown();
        }
        setTimeout(function() {
          var backdrops = document.querySelectorAll('.modal-backdrop');
          if (backdrops.length) {
            backdrops[backdrops.length - 1].classList.add('logout-modal-backdrop');
            backdrops[backdrops.length - 1].style.zIndex = '1000000';
          }
        }, 10);
      });
      logoutModalEl.addEventListener('hidden.bs.modal', function() {
        document.querySelectorAll('.logout-modal-backdrop, #manualLogoutBackdrop').forEach(function(b) {
          b.remove();
        });
        if (document.querySelectorAll('.modal.show').length === 0) {
          document.body.classList.remove('modal-open');
          document.documentElement.classList.remove('modal-open');
          document.body.style.overflow = '';
        }
      });
      logoutModalEl.addEventListener('click', function(e) {
        if (e.target === logoutModalEl) {
          closeLogoutConfirmModal();
        }
      });
    }
  }

  function initHeaderComponents() {
    initHeaderProfileDropdown();
    ensureLogoutModalInBody();
    initLogoutModalBackdropWatcher();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initHeaderComponents);
  } else {
    initHeaderComponents();
  }
  window.addEventListener('load', ensureLogoutModalInBody);

  window.openCustomMobileSidebar = openCustomMobileSidebar;
  window.closeCustomMobileSidebar = closeCustomMobileSidebar;
  window.toggleSidebarServices = toggleSidebarServices;
  window.initHeaderProfileDropdown = initHeaderProfileDropdown;
  window.closeHeaderProfileDropdown = closeHeaderProfileDropdown;
  window.promptLogoutConfirmation = promptLogoutConfirmation;
  window.closeLogoutConfirmModal = closeLogoutConfirmModal;
  window.ensureLogoutModalInBody = ensureLogoutModalInBody;
  window.submitHeaderLogout = submitHeaderLogout;
</script>

<?php if(auth()->guard('web')->check() || auth()->check()): ?>
<!-- Logout Confirmation Modal -->
<div class="modal fade" id="logoutConfirmModal" tabindex="-1" aria-labelledby="logoutConfirmModalLabel" aria-hidden="true" style="z-index: 1000005;">
  <div class="modal-dialog modal-dialog-centered" style="max-width: 380px;">
    <div class="modal-content border-0 shadow-lg" style="border-radius: 12px; overflow: hidden; background: #ffffff;">
      <div class="modal-body text-center p-4">
        <div class="mb-3 d-inline-flex align-items-center justify-content-center rounded-circle" style="width: 60px; height: 60px; background-color: #fee2e2; color: #dc2626;">
          <span class="material-symbols-outlined" style="font-size: 32px;">logout</span>
        </div>
        <h5 class="fw-bold text-dark mb-2 font18" id="logoutConfirmModalLabel">Log Out</h5>
        <p class="text-muted mb-4 font14">Are you sure you want to log out?</p>
        <div class="d-flex justify-content-center gap-2">
          <button type="button" class="btn btn-light px-4 py-2 fw-semibold text-secondary" data-bs-dismiss="modal" onclick="closeLogoutConfirmModal()" style="border-radius: 0 !important; font-size: 14px; min-width: 105px; border: 1px solid #e2e8f0;">Cancel</button>
          <button type="button" class="btn btn-danger px-4 py-2 fw-semibold" id="confirmLogoutModalBtn" onclick="submitHeaderLogout()" style="border-radius: 0 !important; font-size: 14px; min-width: 105px; background-color: #dc2626; border-color: #dc2626;">Yes</button>
        </div>
      </div>
    </div>
  </div>
</div>
<?php endif; ?>

<?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('frontend-search');

$__html = app('livewire')->mount($__name, $__params, 'lw-821414493-0', $__slots ?? [], get_defined_vars());

echo $__html;

unset($__html);
unset($__name);
unset($__params);
unset($__split);
if (isset($__slots)) unset($__slots);
?>
<?php /**PATH C:\xampp\htdocs\foodtruck\resources\views/frontend/layouts/includes/header.blade.php ENDPATH**/ ?>