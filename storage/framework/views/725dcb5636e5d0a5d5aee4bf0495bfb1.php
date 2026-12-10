<!-- ========== Left Sidebar Start ========== -->
<style>
  .leftside-menu {
    display: flex !important;
    flex-direction: column !important;
    padding-bottom: 0 !important;
    background: #ffffff !important;
    border-right: 1px solid #e4e7ec !important;
    box-shadow: 1px 0 3px rgba(16, 24, 40, 0.04) !important;
  }

  .leftside-menu .sidebar-brand-bar {
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    gap: 8px !important;
    padding: 10px 12px 10px 16px !important;
    height: 70px !important;
    min-height: 70px !important;
    width: 100% !important;
    flex-shrink: 0 !important;
    border-bottom: 1px solid #e4e7ec !important;
    background: #ffffff !important;
  }

  .leftside-menu .logo.admin-single-logo {
    position: relative !important;
    flex: 1 1 auto !important;
    min-width: 0 !important;
    padding: 0 !important;
    height: auto !important;
    min-height: 0 !important;
    width: auto !important;
    display: flex !important;
    align-items: center !important;
    justify-content: flex-start !important;
    border-bottom: none !important;
    background: transparent !important;
    text-decoration: none !important;
  }

  .leftside-menu .sidebar-toggle-btn {
    width: 34px !important;
    height: 34px !important;
    min-width: 34px !important;
    padding: 0 !important;
    border-radius: 5px !important;
    border: 1px solid #e4e7ec !important;
    background: #ffffff !important;
    color: #344054 !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    flex-shrink: 0 !important;
    font-size: 18px !important;
    line-height: 1 !important;
    cursor: pointer !important;
    transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease !important;
  }

  .leftside-menu .sidebar-toggle-btn:hover {
    background: #f2f4f7 !important;
    border-color: #d0d5dd !important;
    color: #101828 !important;
  }

  .leftside-menu .sidebar-toggle-btn .icon-sidebar-close {
    display: inline-block !important;
  }

  .leftside-menu .sidebar-toggle-btn .icon-sidebar-open {
    display: none !important;
  }

  .leftside-menu .logo.admin-single-logo span.logo-lg {
    width: auto !important;
    height: auto !important;
    max-width: 170px !important;
    max-height: 50px !important;
    padding: 3px 6px !important;
    border-radius: 6px !important;
    background: #ffffff !important;
    border: 1px solid #eaecf0 !important;
    box-shadow: 0 1px 2px rgba(16, 24, 40, 0.05) !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: flex-start !important;
  }

  .leftside-menu .logo.admin-single-logo span.logo-lg img {
    width: auto !important;
    height: auto !important;
    max-width: 154px !important;
    max-height: 42px !important;
    object-fit: contain !important;
    display: block !important;
  }

  .leftside-menu .logo.admin-single-logo span.logo-sm {
    display: none !important;
  }

  .leftside-menu .logo.admin-single-logo span.logo-sm img {
    width: auto !important;
    height: auto !important;
    max-width: 34px !important;
    max-height: 34px !important;
    object-fit: contain !important;
    border-radius: 5px !important;
    display: block !important;
  }

  #leftside-menu-container {
    flex: 1 1 auto !important;
    height: calc(100% - 70px) !important;
    min-height: 0 !important;
    padding: 12px 10px 24px !important;
    overflow-y: auto !important;
    overflow-x: hidden !important;
  }

  #leftside-menu-container::-webkit-scrollbar {
    width: 5px;
  }

  #leftside-menu-container::-webkit-scrollbar-track {
    background: transparent;
  }

  #leftside-menu-container::-webkit-scrollbar-thumb {
    background: rgba(100, 116, 139, 0.25);
    border-radius: 999px;
  }

  .leftside-menu .side-nav {
    padding: 0 !important;
    margin: 0 !important;
  }

  .leftside-menu .side-nav .side-nav-title {
    padding: 6px 12px 8px !important;
    font-size: 0.68rem !important;
    font-weight: 700 !important;
    letter-spacing: 0.08em !important;
    text-transform: uppercase !important;
    color: #94a3b8 !important;
    opacity: 1 !important;
  }

  .leftside-menu .side-nav .side-nav-item {
    margin-bottom: 3px !important;
  }

  .leftside-menu .side-nav .side-nav-link {
    display: flex !important;
    align-items: center !important;
    gap: 10px !important;
    padding: 9px 32px 9px 12px !important;
    border-radius: 8px !important;
    font-size: 0.855rem !important;
    font-weight: 500 !important;
    line-height: 1.35 !important;
    color: #334155 !important;
    white-space: normal !important;
    background: transparent !important;
    transition: background-color 0.18s ease, color 0.18s ease, box-shadow 0.18s ease !important;
  }

  .leftside-menu .side-nav .side-nav-link i {
    width: 22px !important;
    min-width: 22px !important;
    font-size: 1.12rem !important;
    line-height: 1 !important;
    text-align: center !important;
    color: #64748b !important;
    transition: color 0.18s ease !important;
  }

  .leftside-menu .side-nav .side-nav-link span:not(.menu-arrow):not(.badge) {
    flex: 1 1 auto !important;
    min-width: 0 !important;
  }

  .leftside-menu .side-nav .side-nav-link:hover {
    background: #f2f4f7 !important;
    color: #101828 !important;
  }

  .leftside-menu .side-nav .side-nav-link:hover i {
    color: #182230 !important;
  }

  .leftside-menu .side-nav .side-nav-link[aria-expanded="true"] {
    background: #f8f9fb !important;
    color: #101828 !important;
    font-weight: 600 !important;
  }

  .leftside-menu .side-nav .side-nav-link[aria-expanded="true"] i {
    color: #182230 !important;
  }

  .leftside-menu .side-nav .menuitem-active > .side-nav-link,
  .leftside-menu .side-nav .side-nav-link.active {
    background: #182230 !important;
    color: #ffffff !important;
    font-weight: 600 !important;
    box-shadow: 0 1px 3px rgba(16, 24, 40, 0.14) !important;
  }

  .leftside-menu .side-nav .menuitem-active > .side-nav-link i,
  .leftside-menu .side-nav .side-nav-link.active i {
    color: #ffffff !important;
  }

  html .leftside-menu .side-nav .side-nav-item .menu-arrow,
  .leftside-menu .side-nav .side-nav-item .menu-arrow {
    position: absolute !important;
    top: 50% !important;
    right: 14px !important;
    width: 18px !important;
    height: 18px !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    transform: translateY(-50%) !important;
    color: #94a3b8 !important;
    transition: transform 0.2s ease, color 0.18s ease !important;
  }

  html .leftside-menu .side-nav .side-nav-item .menu-arrow::before,
  .leftside-menu .side-nav .side-nav-item .menu-arrow::before {
    content: "" !important;
    font-family: inherit !important;
    display: block !important;
    width: 7px !important;
    height: 7px !important;
    border-right: 1.8px solid currentColor !important;
    border-bottom: 1.8px solid currentColor !important;
    transform: rotate(-45deg) !important;
    transition: transform 0.2s ease !important;
  }

  html .leftside-menu .side-nav .side-nav-item > .side-nav-link:hover .menu-arrow,
  html .leftside-menu .side-nav .side-nav-item > .side-nav-link[aria-expanded="true"] .menu-arrow {
    color: #344054 !important;
  }

  html .leftside-menu .side-nav .side-nav-item > .side-nav-link[aria-expanded="true"] > .menu-arrow {
    transform: translateY(-50%) rotate(90deg) !important;
  }

  html .leftside-menu .side-nav .side-nav-item.menuitem-active > .side-nav-link .menu-arrow,
  html .leftside-menu .side-nav .side-nav-item > .side-nav-link.active .menu-arrow {
    color: #ffffff !important;
  }

  .leftside-menu .side-nav .menuitem-active .collapse {
    background: transparent !important;
  }

  .leftside-menu .side-nav .side-nav-second-level {
    margin: 4px 0 8px 12px !important;
    padding: 2px 0 2px 8px !important;
    border-left: 2px solid #e4e7ec !important;
  }

  .leftside-menu .side-nav .menuitem-active .side-nav-second-level {
    border-left-color: #98a2b3 !important;
  }

  .leftside-menu .side-nav .side-nav-second-level li {
    padding: 0 !important;
    margin: 0 0 2px 0 !important;
    text-align: left !important;
  }

  .leftside-menu .side-nav .side-nav-second-level li a {
    display: flex !important;
    align-items: flex-start !important;
    justify-content: flex-start !important;
    text-align: left !important;
    width: 100% !important;
    gap: 10px !important;
    padding: 7px 10px !important;
    padding-inline-start: 10px !important;
    border-radius: 6px !important;
    font-size: 0.815rem !important;
    font-weight: 500 !important;
    line-height: 1.4 !important;
    color: #475569 !important;
    white-space: normal !important;
    word-break: normal !important;
    overflow-wrap: break-word !important;
    text-decoration: none !important;
    transition: background-color 0.16s ease, color 0.16s ease !important;
  }

  .leftside-menu .side-nav .side-nav-second-level li a::before {
    content: "" !important;
    position: static !important;
    inset: auto !important;
    margin: 6px 0 0 0 !important;
    padding: 0 !important;
    display: inline-block !important;
    width: 6px !important;
    height: 6px !important;
    flex: 0 0 6px !important;
    border-radius: 50% !important;
    border: none !important;
    background: #cbd5e1 !important;
    opacity: 1 !important;
    transform: none !important;
    transition: background-color 0.16s ease, box-shadow 0.16s ease !important;
  }

  .leftside-menu .side-nav .side-nav-second-level li a:hover,
  .leftside-menu .side-nav .side-nav-second-level li a:focus {
    background: #f8f9fb !important;
    color: #101828 !important;
    padding-inline-start: 10px !important;
  }

  .leftside-menu .side-nav .side-nav-second-level li a:hover::before {
    background: #475467 !important;
  }

  .leftside-menu .side-nav .side-nav-second-level li.active > a,
  .leftside-menu .side-nav .side-nav-second-level li a.active {
    background: #f2f4f7 !important;
    color: #101828 !important;
    font-weight: 600 !important;
  }

  .leftside-menu .side-nav .side-nav-second-level li.active > a::before,
  .leftside-menu .side-nav .side-nav-second-level li a.active::before {
    background: #b54708 !important;
    box-shadow: 0 0 0 3px rgba(181, 71, 8, 0.14) !important;
  }

  /* Dark / Brand Sidebar Compatibility */
  html[data-menu-color=dark] .leftside-menu,
  html[data-bs-theme=dark] .leftside-menu {
    background: #1e293b !important;
    border-right-color: rgba(255, 255, 255, 0.08) !important;
  }

  html[data-menu-color=dark] .leftside-menu .sidebar-brand-bar,
  html[data-bs-theme=dark] .leftside-menu .sidebar-brand-bar,
  html[data-menu-color=dark] .leftside-menu .logo.admin-single-logo,
  html[data-bs-theme=dark] .leftside-menu .logo.admin-single-logo {
    background: #1e293b !important;
    border-bottom-color: rgba(255, 255, 255, 0.08) !important;
  }

  html[data-menu-color=dark] .leftside-menu .sidebar-toggle-btn,
  html[data-bs-theme=dark] .leftside-menu .sidebar-toggle-btn {
    background: rgba(255, 255, 255, 0.06) !important;
    border-color: rgba(255, 255, 255, 0.14) !important;
    color: #e2e8f0 !important;
  }

  html[data-menu-color=dark] .leftside-menu .side-nav .side-nav-link,
  html[data-bs-theme=dark] .leftside-menu .side-nav .side-nav-link {
    color: #cbd5e1 !important;
  }

  html[data-menu-color=dark] .leftside-menu .side-nav .side-nav-second-level,
  html[data-bs-theme=dark] .leftside-menu .side-nav .side-nav-second-level {
    border-left-color: rgba(255, 255, 255, 0.12) !important;
  }

  html[data-menu-color=dark] .leftside-menu .side-nav .side-nav-second-level li a,
  html[data-bs-theme=dark] .leftside-menu .side-nav .side-nav-second-level li a {
    color: #94a3b8 !important;
  }

  /* Condensed / Hover Collapsed Sidebar Mode */
  html[data-sidenav-size=condensed]:not([data-layout=topnav]) .wrapper .leftside-menu .sidebar-brand-bar,
  html[data-sidenav-size=sm-hover]:not([data-layout=topnav]) .wrapper .leftside-menu:not(:hover) .sidebar-brand-bar {
    flex-direction: column !important;
    justify-content: center !important;
    align-items: center !important;
    height: auto !important;
    min-height: 82px !important;
    padding: 8px 4px !important;
    gap: 6px !important;
  }

  html[data-sidenav-size=condensed]:not([data-layout=topnav]) .wrapper .leftside-menu .logo.admin-single-logo,
  html[data-sidenav-size=sm-hover]:not([data-layout=topnav]) .wrapper .leftside-menu:not(:hover) .logo.admin-single-logo {
    width: 100% !important;
    flex: 0 0 auto !important;
    justify-content: center !important;
    padding: 0 !important;
  }

  html[data-sidenav-size=condensed]:not([data-layout=topnav]) .wrapper .leftside-menu .sidebar-toggle-btn,
  html[data-sidenav-size=sm-hover]:not([data-layout=topnav]) .wrapper .leftside-menu:not(:hover) .sidebar-toggle-btn {
    width: 38px !important;
    height: 30px !important;
    min-width: 38px !important;
  }

  html[data-sidenav-size=condensed]:not([data-layout=topnav]) .wrapper .leftside-menu .sidebar-toggle-btn .icon-sidebar-close,
  html[data-sidenav-size=sm-hover]:not([data-layout=topnav]) .wrapper .leftside-menu:not(:hover) .sidebar-toggle-btn .icon-sidebar-close {
    display: none !important;
  }

  html[data-sidenav-size=condensed]:not([data-layout=topnav]) .wrapper .leftside-menu .sidebar-toggle-btn .icon-sidebar-open,
  html[data-sidenav-size=sm-hover]:not([data-layout=topnav]) .wrapper .leftside-menu:not(:hover) .sidebar-toggle-btn .icon-sidebar-open {
    display: inline-block !important;
  }

  html[data-sidenav-size=condensed]:not([data-layout=topnav]) .wrapper .leftside-menu .logo.admin-single-logo span.logo-lg,
  html[data-sidenav-size=sm-hover]:not([data-layout=topnav]) .wrapper .leftside-menu:not(:hover) .logo.admin-single-logo span.logo-lg {
    display: none !important;
  }

  html[data-sidenav-size=condensed]:not([data-layout=topnav]) .wrapper .leftside-menu .logo.admin-single-logo span.logo-sm,
  html[data-sidenav-size=sm-hover]:not([data-layout=topnav]) .wrapper .leftside-menu:not(:hover) .logo.admin-single-logo span.logo-sm {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    padding: 2px !important;
    border-radius: 6px !important;
    background: #ffffff !important;
    border: 1px solid #eef2f7 !important;
  }

  html[data-sidenav-size=condensed]:not([data-layout=topnav]) .wrapper .leftside-menu .logo.admin-single-logo span.logo-sm img,
  html[data-sidenav-size=sm-hover]:not([data-layout=topnav]) .wrapper .leftside-menu:not(:hover) .logo.admin-single-logo span.logo-sm img {
    max-width: 32px !important;
    max-height: 32px !important;
  }

  html[data-sidenav-size=condensed]:not([data-layout=topnav]) .wrapper .leftside-menu .side-nav .side-nav-title,
  html[data-sidenav-size=sm-hover]:not([data-layout=topnav]) .wrapper .leftside-menu:not(:hover) .side-nav .side-nav-title {
    display: none !important;
  }

  html[data-sidenav-size=condensed]:not([data-layout=topnav]) .wrapper .leftside-menu,
  html[data-sidenav-size=condensed]:not([data-layout=topnav]) .wrapper .leftside-menu #leftside-menu-container,
  html[data-sidenav-size=condensed]:not([data-layout=topnav]) .wrapper .leftside-menu .simplebar-wrapper,
  html[data-sidenav-size=condensed]:not([data-layout=topnav]) .wrapper .leftside-menu .simplebar-mask,
  html[data-sidenav-size=condensed]:not([data-layout=topnav]) .wrapper .leftside-menu .simplebar-offset,
  html[data-sidenav-size=condensed]:not([data-layout=topnav]) .wrapper .leftside-menu .simplebar-content-wrapper,
  html[data-sidenav-size=condensed]:not([data-layout=topnav]) .wrapper .leftside-menu .simplebar-content {
    overflow: visible !important;
  }

  html[data-sidenav-size=condensed]:not([data-layout=topnav]) .wrapper .leftside-menu #leftside-menu-container {
    height: calc(100% - 86px) !important;
    padding: 8px 0 20px !important;
  }

  html[data-sidenav-size=condensed]:not([data-layout=topnav]) .wrapper .leftside-menu .side-nav .side-nav-item {
    position: relative !important;
    margin-bottom: 4px !important;
  }

  html[data-sidenav-size=condensed]:not([data-layout=topnav]) .wrapper .leftside-menu .side-nav .side-nav-link,
  html[data-sidenav-size=sm-hover]:not([data-layout=topnav]) .wrapper .leftside-menu:not(:hover) .side-nav .side-nav-link {
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    width: 38px !important;
    height: 38px !important;
    margin: 0 auto !important;
    padding: 0 !important;
    border-radius: 5px !important;
    text-align: center !important;
    white-space: nowrap !important;
  }

  html[data-sidenav-size=condensed]:not([data-layout=topnav]) .wrapper .leftside-menu .side-nav .side-nav-link i,
  html[data-sidenav-size=sm-hover]:not([data-layout=topnav]) .wrapper .leftside-menu:not(:hover) .side-nav .side-nav-link i {
    margin: 0 !important;
    width: 22px !important;
    min-width: 22px !important;
    line-height: 1 !important;
  }

  html[data-sidenav-size=condensed]:not([data-layout=topnav]) .wrapper .leftside-menu .side-nav .side-nav-item:not(:hover) > .side-nav-link span,
  html[data-sidenav-size=sm-hover]:not([data-layout=topnav]) .wrapper .leftside-menu:not(:hover) .side-nav .side-nav-link span {
    display: none !important;
  }

  html[data-sidenav-size=condensed]:not([data-layout=topnav]) .wrapper .leftside-menu .side-nav .side-nav-item:not(:hover) > .collapse {
    display: none !important;
  }

  html[data-sidenav-size=condensed]:not([data-layout=topnav]) .wrapper .leftside-menu .side-nav .side-nav-item:hover > .side-nav-link {
    position: relative !important;
    display: flex !important;
    align-items: center !important;
    justify-content: flex-start !important;
    gap: 10px !important;
    width: var(--ct-leftbar-width) !important;
    height: auto !important;
    min-height: 38px !important;
    margin: 0 !important;
    padding: 10px 32px 10px 13px !important;
    text-align: left !important;
    white-space: normal !important;
    border-radius: 0 5px 5px 0 !important;
    background: #182230 !important;
    color: #ffffff !important;
    box-shadow: 0 4px 12px -4px rgba(16, 24, 40, 0.28) !important;
    z-index: 1060 !important;
  }

  html[data-sidenav-size=condensed]:not([data-layout=topnav]) .wrapper .leftside-menu .side-nav .side-nav-item:hover > .side-nav-link i {
    color: #ffffff !important;
  }

  html[data-sidenav-size=condensed]:not([data-layout=topnav]) .wrapper .leftside-menu .side-nav .side-nav-item:hover > .side-nav-link span:not(.menu-arrow) {
    display: block !important;
    visibility: visible !important;
    margin-left: 0 !important;
    color: #ffffff !important;
  }

  html[data-sidenav-size=condensed]:not([data-layout=topnav]) .wrapper .leftside-menu .side-nav .side-nav-item:hover > .side-nav-link .menu-arrow {
    display: inline-flex !important;
    visibility: visible !important;
    right: 12px !important;
    color: #ffffff !important;
    transform: translateY(-50%) rotate(90deg) !important;
  }

  html[data-sidenav-size=condensed]:not([data-layout=topnav]) .wrapper .leftside-menu .side-nav .side-nav-item.flyout-up:hover > .side-nav-link {
    border-radius: 0 0 5px 0 !important;
  }

  html[data-sidenav-size=condensed]:not([data-layout=topnav]) .wrapper .leftside-menu .side-nav .side-nav-item.flyout-up:hover > .side-nav-link .menu-arrow {
    transform: translateY(-50%) rotate(-90deg) !important;
  }

  html[data-sidenav-size=condensed]:not([data-layout=topnav]) .wrapper .leftside-menu .side-nav .side-nav-item:hover > .collapse,
  html[data-sidenav-size=condensed]:not([data-layout=topnav]) .wrapper .leftside-menu .side-nav .side-nav-item:hover > .collapsing {
    display: block !important;
    height: auto !important;
    max-height: 75vh !important;
    overflow-y: auto !important;
    position: absolute !important;
    top: 100% !important;
    bottom: auto !important;
    left: 100% !important;
    width: calc(var(--ct-leftbar-width) - var(--ct-leftbar-width-sm)) !important;
    margin: 0 !important;
    padding: 0 !important;
    z-index: 1065 !important;
  }

  html[data-sidenav-size=condensed]:not([data-layout=topnav]) .wrapper .leftside-menu .side-nav .side-nav-item.flyout-up:hover > .collapse,
  html[data-sidenav-size=condensed]:not([data-layout=topnav]) .wrapper .leftside-menu .side-nav .side-nav-item.flyout-up:hover > .collapsing {
    top: auto !important;
    bottom: 100% !important;
  }

  html[data-sidenav-size=condensed]:not([data-layout=topnav]) .wrapper .leftside-menu .side-nav .side-nav-item:hover > .collapse > ul,
  html[data-sidenav-size=condensed]:not([data-layout=topnav]) .wrapper .leftside-menu .side-nav .side-nav-item:hover > .collapsing > ul {
    display: block !important;
    position: static !important;
    left: auto !important;
    width: 100% !important;
    margin: 0 !important;
    padding: 6px !important;
    background: #ffffff !important;
    border: 1px solid #e4e7ec !important;
    border-left: 2px solid #98a2b3 !important;
    border-radius: 0 0 8px 8px !important;
    box-shadow: 0 10px 24px -8px rgba(16, 24, 40, 0.16) !important;
  }

  html[data-sidenav-size=condensed]:not([data-layout=topnav]) .wrapper .leftside-menu .side-nav .side-nav-item.flyout-up:hover > .collapse > ul,
  html[data-sidenav-size=condensed]:not([data-layout=topnav]) .wrapper .leftside-menu .side-nav .side-nav-item.flyout-up:hover > .collapsing > ul {
    border-radius: 8px 8px 0 0 !important;
  }

  html[data-sidenav-size=condensed]:not([data-layout=topnav]) .wrapper .leftside-menu .side-nav .side-nav-item:hover > .collapse > ul li a,
  html[data-sidenav-size=condensed]:not([data-layout=topnav]) .wrapper .leftside-menu .side-nav .side-nav-item:hover > .collapsing > ul li a {
    display: flex !important;
    align-items: flex-start !important;
    justify-content: flex-start !important;
    text-align: left !important;
    width: 100% !important;
    gap: 10px !important;
    padding: 7px 10px !important;
    padding-inline-start: 10px !important;
    border-radius: 6px !important;
    color: #475569 !important;
    background: transparent !important;
    white-space: normal !important;
  }

  html[data-sidenav-size=condensed]:not([data-layout=topnav]) .wrapper .leftside-menu .side-nav .side-nav-item:hover > .collapse > ul li a::before,
  html[data-sidenav-size=condensed]:not([data-layout=topnav]) .wrapper .leftside-menu .side-nav .side-nav-item:hover > .collapsing > ul li a::before {
    display: inline-block !important;
    width: 6px !important;
    height: 6px !important;
    margin: 6px 0 0 0 !important;
    background: #cbd5e1 !important;
  }

  html[data-sidenav-size=condensed]:not([data-layout=topnav]) .wrapper .leftside-menu .side-nav .side-nav-item:hover > .collapse > ul li a:hover,
  html[data-sidenav-size=condensed]:not([data-layout=topnav]) .wrapper .leftside-menu .side-nav .side-nav-item:hover > .collapsing > ul li a:hover {
    background: #f8f9fb !important;
    color: #101828 !important;
  }

  html[data-sidenav-size=condensed]:not([data-layout=topnav]) .wrapper .leftside-menu .side-nav .side-nav-item:hover > .collapse > ul li a:hover::before,
  html[data-sidenav-size=condensed]:not([data-layout=topnav]) .wrapper .leftside-menu .side-nav .side-nav-item:hover > .collapsing > ul li a:hover::before {
    background: #475467 !important;
  }

  html[data-sidenav-size=condensed]:not([data-layout=topnav]) .wrapper .leftside-menu .side-nav .side-nav-item:hover > .collapse > ul li.active > a,
  html[data-sidenav-size=condensed]:not([data-layout=topnav]) .wrapper .leftside-menu .side-nav .side-nav-item:hover > .collapse > ul li a.active {
    background: #f2f4f7 !important;
    color: #101828 !important;
    font-weight: 600 !important;
  }

  html[data-sidenav-size=condensed]:not([data-layout=topnav]) .wrapper .leftside-menu .side-nav .side-nav-item:hover > .collapse > ul li.active > a::before,
  html[data-sidenav-size=condensed]:not([data-layout=topnav]) .wrapper .leftside-menu .side-nav .side-nav-item:hover > .collapse > ul li a.active::before {
    background: #b54708 !important;
  }

  html[data-sidenav-size=condensed][data-menu-color=dark]:not([data-layout=topnav]) .wrapper .leftside-menu .side-nav .side-nav-item:hover > .collapse > ul,
  html[data-sidenav-size=condensed][data-bs-theme=dark]:not([data-layout=topnav]) .wrapper .leftside-menu .side-nav .side-nav-item:hover > .collapse > ul {
    background: #1e293b !important;
    border-color: rgba(255, 255, 255, 0.12) !important;
  }
</style>

<div class="leftside-menu">

  <!-- Logo & Sidebar Toggle -->
  <div class="sidebar-brand-bar">
    <a href="<?php echo e(route('admin.dashboard')); ?>" class="logo admin-single-logo">
      <span class="logo-lg">
        <img src="<?php echo e(siteLogo()); ?>" alt="logo">
      </span>
      <span class="logo-sm">
        <img src="<?php echo e(siteLogo()); ?>" alt="small logo">
      </span>
    </a>

    <button type="button" class="button-toggle-menu sidebar-toggle-btn" title="Close / Open Sidebar" aria-label="Toggle Sidebar">
      <i class="ri-menu-fold-line icon-sidebar-close"></i>
      <i class="ri-menu-unfold-line icon-sidebar-open"></i>
    </button>
  </div>

  <!-- Sidebar -->
  <div class="h-100" id="leftside-menu-container" data-simplebar>

    <!-- User -->
    <div class="leftbar-user">
      <a href="javascript:">
        <img src="<?php echo e(asset('/public/backend/assetss/images/users/avatar-1.jpg')); ?>" class="rounded-circle shadow-sm"
          height="42">
        <span class="leftbar-user-name mt-2">Dominic Keller</span>
      </a>
    </div>

    <ul class="side-nav">
      <li class="side-nav-title">Navigation</li>

      <!-- Dashboard -->
      <li class="side-nav-item <?php echo e(request()->routeIs('admin.dashboard') ? 'menuitem-active' : ''); ?>">
        <a href="<?php echo e(route('admin.dashboard')); ?>"
          class="side-nav-link <?php echo e(request()->routeIs('admin.dashboard') ? 'active' : ''); ?>">
          <i class="ri-dashboard-line"></i>
          <span>Dashboard</span>
        </a>
      </li>

      
      <?php if(isset($menus) && (is_array($menus) || $menus instanceof \Traversable)): ?>
        <?php
          $currentRoute = optional(request()->route())->getName() ?? '';
        ?>
        <?php $__currentLoopData = $menus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $menu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <?php
            $isParentActive = false;

            if (!empty($menu['submodules'])) {
                foreach ($menu['submodules'] as $submodule) {
                    $subPath = (string) ($submodule['path'] ?? '');
                    if ($subPath !== '' && ($currentRoute === $subPath || \Illuminate\Support\Str::startsWith($currentRoute, $subPath . '.'))) {
                        $isParentActive = true;
                        break;
                    }
                }
            }
          ?>

          <li class="side-nav-item <?php echo e($isParentActive ? 'menuitem-active' : ''); ?>">

            <!-- Parent Menu -->
            <a data-bs-toggle="collapse" href="#sidebar<?php echo e($menu['id']); ?>"
              class="side-nav-link <?php echo e($isParentActive ? 'active' : ''); ?>"
              aria-expanded="<?php echo e($isParentActive ? 'true' : 'false'); ?>">

              <i class="<?php echo e($menu['icon']); ?>"></i>
              <span><?php echo e($menu['name']); ?></span>

              <?php if(!empty($menu['submodules'])): ?>
                <span class="menu-arrow"></span>
              <?php endif; ?>
            </a>

            <!-- Submenus -->
            <?php if(!empty($menu['submodules'])): ?>
              <div class="collapse <?php echo e($isParentActive ? 'show' : ''); ?>" id="sidebar<?php echo e($menu['id']); ?>">

                <ul class="side-nav-second-level">

                  <?php $__currentLoopData = $menu['submodules']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $submodule): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                      $subPath = (string) ($submodule['path'] ?? '');
                      $isActive = $subPath !== '' && ($currentRoute === $subPath || \Illuminate\Support\Str::startsWith($currentRoute, $subPath . '.'));
                    ?>

                    <li class="<?php echo e($isActive ? 'active' : ''); ?>">
                      <?php if (\Illuminate\Support\Facades\Blade::check('routeExists', $submodule['path'])): ?>
                        <a href="<?php echo e(route($submodule['path'])); ?>" class="<?php echo e($isActive ? 'active' : ''); ?>">
                          <?php echo e($submodule['name']); ?>

                        </a>
                      <?php else: ?>
                        <a href="<?php echo e(route('coming-soon')); ?>">
                          <?php echo e($submodule['name']); ?>

                        </a>
                      <?php endif; ?>
                    </li>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                </ul>
              </div>
            <?php endif; ?>

          </li>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      <?php endif; ?>

    </ul>
  </div>

  <div class="clearfix"></div>
</div>

<script>
  (function () {
    const htmlEl = document.documentElement;
    const sidebarEl = document.querySelector('.leftside-menu');
    if (!sidebarEl) return;

    function clearFlyouts() {
      sidebarEl.querySelectorAll('.side-nav-item.flyout-up').forEach(function (el) {
        el.classList.remove('flyout-up');
      });
      sidebarEl.querySelectorAll('.side-nav-item > .collapse').forEach(function (col) {
        col.style.maxHeight = '';
      });
    }

    sidebarEl.querySelectorAll('.side-nav-item').forEach(function (item) {
      const collapse = item.querySelector(':scope > .collapse');
      const list = collapse ? collapse.querySelector(':scope > ul') : null;
      if (!collapse || !list) return;

      item.addEventListener('mouseenter', function () {
        if (htmlEl.getAttribute('data-sidenav-size') !== 'condensed') return;

        const rect = item.getBoundingClientRect();
        const spaceBelow = Math.max(0, window.innerHeight - rect.bottom - 10);
        const spaceAbove = Math.max(0, rect.top - 10);

        const prevMax = collapse.style.maxHeight;
        collapse.style.maxHeight = 'none';
        const measuredH = (list.scrollHeight || 0) + 4;
        collapse.style.maxHeight = prevMax;

        const neededH = measuredH > 10 ? measuredH : (list.children.length * 36 + 16);
        const openUp = spaceBelow < neededH && spaceAbove > spaceBelow;

        item.classList.toggle('flyout-up', openUp);
        const available = openUp ? spaceAbove : spaceBelow;
        collapse.style.maxHeight = Math.max(140, Math.floor(available)) + 'px';
      });

      item.addEventListener('mouseleave', function () {
        item.classList.remove('flyout-up');
        collapse.style.maxHeight = '';
      });
    });

    if (typeof MutationObserver !== 'undefined') {
      new MutationObserver(function () {
        if (htmlEl.getAttribute('data-sidenav-size') !== 'condensed') {
          clearFlyouts();
        }
      }).observe(htmlEl, { attributes: true, attributeFilter: ['data-sidenav-size'] });
    }
  })();
</script>
<?php /**PATH C:\xampp\htdocs\foodtruck\resources\views/backend/includes/sidebar.blade.php ENDPATH**/ ?>