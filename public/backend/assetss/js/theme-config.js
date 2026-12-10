!function () {
  var sessionRaw = sessionStorage.getItem("__DASH_CONFIG__");
  var savedTheme = localStorage.getItem("__DASH_THEME__");
  var html = document.getElementsByTagName("html")[0];
  var defaultCfg = {
    theme: "light",
    nav: "vertical",
    layout: { mode: "fluid", position: "fixed" },
    topbar: { color: "light" },
    menu: { color: "light" },
    sidenav: { size: "default", user: false }
  };

  var attrTheme = html.getAttribute("data-bs-theme");
  var attrNav = html.getAttribute("data-layout");
  var attrMode = html.getAttribute("data-layout-mode");
  var attrPos = html.getAttribute("data-layout-position");
  var attrTopbar = html.getAttribute("data-topbar-color");
  var attrSidenav = html.getAttribute("data-sidenav-size");
  var attrUser = html.getAttribute("data-sidenav-user");
  var attrMenu = html.getAttribute("data-menu-color");

  var config = JSON.parse(JSON.stringify(defaultCfg));
  if (attrTheme) config.theme = attrTheme;
  if (attrNav) config.nav = attrNav === "topnav" ? "horizontal" : "vertical";
  if (attrMode) config.layout.mode = attrMode;
  if (attrPos) config.layout.position = attrPos;
  if (attrTopbar) config.topbar.color = attrTopbar;
  if (attrSidenav) config.sidenav.size = attrSidenav;
  if (attrUser !== null) config.sidenav.user = true;
  if (attrMenu) config.menu.color = attrMenu;

  window.defaultConfig = JSON.parse(JSON.stringify(config));

  if (sessionRaw) {
    try { config = Object.assign({}, config, JSON.parse(sessionRaw)); } catch (e) {}
  }

  if (savedTheme === "dark" || savedTheme === "light") {
    config.theme = savedTheme;
    config.topbar = config.topbar || {};
    config.menu = config.menu || {};
    config.topbar.color = savedTheme;
    config.menu.color = savedTheme;
  }

  window.config = config;
  html.setAttribute("data-layout", html.getAttribute("data-layout") === "topnav" ? "topnav" : "vertical");

  if (config) {
    html.setAttribute("data-bs-theme", config.theme);
    html.setAttribute("data-layout-mode", config.layout.mode);
    html.setAttribute("data-menu-color", config.theme === "dark" ? "dark" : config.menu.color);
    html.setAttribute("data-topbar-color", config.theme === "dark" ? "dark" : config.topbar.color);
    html.setAttribute("data-layout-position", config.layout.position);
    if (config.nav === "vertical") {
      var size = config.sidenav.size;
      if (window.innerWidth <= 767) {
        size = "full";
      } else if (window.innerWidth <= 1140 && size !== "full" && size !== "fullscreen") {
        size = "condensed";
      }
      html.setAttribute("data-sidenav-size", size);
      if (config.sidenav.user && config.sidenav.user.toString() === "true") {
        html.setAttribute("data-sidenav-user", "true");
      } else {
        html.removeAttribute("data-sidenav-user");
      }
    }
  }
}();
