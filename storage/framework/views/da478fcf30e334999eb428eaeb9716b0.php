<script src=<?php echo e(asset('/public/backend/assetss/js/vendor.min.js')); ?>></script>

<script src=<?php echo e(asset('/public/backend/assetss/js/app.min.js')); ?>></script>
<script src="<?php echo e(asset('/public/common/js/custom_sweet_alert.js')); ?>"></script>
<script src="<?php echo e(asset('/public/backend/assetss/js/apexcharts.min.js')); ?>"></script>
<script>
  (function () {
    const html = document.documentElement;
    const chartRegistry = [];

    function isDarkTheme() {
      return html.getAttribute('data-bs-theme') === 'dark';
    }

    function themeChartOptions(baseOpts, dark) {
      const textColor = dark ? '#cbd5e1' : '#667085';
      const gridColor = dark ? '#263244' : '#e4e7ec';
      const mappedColors = Array.isArray(baseOpts.colors)
        ? baseOpts.colors.map((c) => {
            if (typeof c !== 'string') return c;
            const norm = c.trim().toLowerCase();
            if (dark && (norm === '#182230' || norm === '#0c111d')) return '#38bdf8';
            return c;
          })
        : baseOpts.colors;

      const patch = {
        theme: Object.assign({}, baseOpts.theme || {}, { mode: dark ? 'dark' : 'light' }),
        chart: Object.assign({}, baseOpts.chart || {}, { background: 'transparent', foreColor: textColor }),
        grid: Object.assign({}, baseOpts.grid || {}, { borderColor: gridColor }),
        tooltip: Object.assign({}, baseOpts.tooltip || {}, { theme: dark ? 'dark' : 'light' }),
        legend: Object.assign({}, baseOpts.legend || {}, {
          labels: Object.assign({}, (baseOpts.legend && baseOpts.legend.labels) || {}, { colors: textColor })
        }),
        dataLabels: Object.assign({}, baseOpts.dataLabels || {}, {
          style: Object.assign({}, (baseOpts.dataLabels && baseOpts.dataLabels.style) || {}, {
            colors: dark ? ['#e2e8f0'] : (baseOpts.dataLabels && baseOpts.dataLabels.style && baseOpts.dataLabels.style.colors) || undefined
          })
        })
      };
      if (mappedColors) patch.colors = mappedColors;
      if (baseOpts.xaxis) {
        patch.xaxis = Object.assign({}, baseOpts.xaxis, {
          labels: Object.assign({}, baseOpts.xaxis.labels || {}, {
            style: Object.assign({}, (baseOpts.xaxis.labels && baseOpts.xaxis.labels.style) || {}, { colors: textColor })
          }),
          axisBorder: Object.assign({}, baseOpts.xaxis.axisBorder || {}, { color: gridColor }),
          axisTicks: Object.assign({}, baseOpts.xaxis.axisTicks || {}, { color: gridColor })
        });
      }
      if (Array.isArray(baseOpts.yaxis)) {
        patch.yaxis = baseOpts.yaxis.map((y) => Object.assign({}, y, {
          labels: Object.assign({}, y.labels || {}, {
            style: Object.assign({}, (y.labels && y.labels.style) || {}, { colors: textColor })
          }),
          title: y.title ? Object.assign({}, y.title, {
            style: Object.assign({}, y.title.style || {}, { color: textColor })
          }) : y.title
        }));
      } else if (baseOpts.yaxis) {
        patch.yaxis = Object.assign({}, baseOpts.yaxis, {
          labels: Object.assign({}, baseOpts.yaxis.labels || {}, {
            style: Object.assign({}, (baseOpts.yaxis.labels && baseOpts.yaxis.labels.style) || {}, { colors: textColor })
          })
        });
      }
      return patch;
    }

    if (typeof window.ApexCharts === 'function') {
      const OrigApexCharts = window.ApexCharts;
      window.ApexCharts = function (el, options) {
        const rawSnapshot = Object.assign({}, options || {});
        const themed = Object.assign({}, options || {}, themeChartOptions(rawSnapshot, isDarkTheme()));
        const instance = new OrigApexCharts(el, themed);
        chartRegistry.push({ el, instance, rawSnapshot });
        return instance;
      };
      Object.assign(window.ApexCharts, OrigApexCharts);
      window.ApexCharts.prototype = OrigApexCharts.prototype;
    }

    function syncThemeUI() {
      const theme = isDarkTheme() ? 'dark' : 'light';
      html.setAttribute('data-topbar-color', theme);
      html.setAttribute('data-menu-color', theme);
      try {
        localStorage.setItem('__DASH_THEME__', theme);
        if (window.config) {
          window.config.theme = theme;
          window.config.topbar = Object.assign({}, window.config.topbar || {}, { color: theme });
          window.config.menu = Object.assign({}, window.config.menu || {}, { color: theme });
          sessionStorage.setItem('__DASH_CONFIG__', JSON.stringify(window.config));
        }
      } catch (e) {}

      const btn = document.getElementById('light-dark-mode');
      const icon = btn ? btn.querySelector('.js-theme-toggle-icon') : null;
      if (icon) {
        icon.className = (theme === 'dark' ? 'ri-sun-line' : 'ri-moon-line') + ' font-20 js-theme-toggle-icon';
      }
      if (btn) {
        const nextLabel = theme === 'dark' ? 'Switch to Light Mode' : 'Switch to Dark Mode';
        btn.setAttribute('title', nextLabel);
        btn.setAttribute('data-bs-original-title', nextLabel);
      }

      for (let i = chartRegistry.length - 1; i >= 0; i--) {
        const entry = chartRegistry[i];
        if (!entry.el || !document.body.contains(entry.el)) {
          chartRegistry.splice(i, 1);
          continue;
        }
        try {
          entry.instance.updateOptions(themeChartOptions(entry.rawSnapshot, theme === 'dark'), false, false);
        } catch (e) {}
      }
    }

    document.addEventListener('DOMContentLoaded', syncThemeUI);
    if (typeof MutationObserver !== 'undefined') {
      new MutationObserver(syncThemeUI).observe(html, { attributes: true, attributeFilter: ['data-bs-theme'] });
    }
  })();
</script>
<script>
  $(document).ready((function() {
    $(document).ajaxStart((function() {
      if ($("#full-page-spinner").length === 0) {
        $("body").append(
          '\n      <div id="full-page-spinner" style="position: fixed; top: 0; left: 0; right: 0; bottom: 0; background-color: rgba(0, 0, 0, 0.5); z-index: 9999;">\n          <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%);">\n              <div class="bouncing-loader">\n                  <div></div>\n                  <div></div>\n                  <div></div>\n              </div>\n          </div>\n      </div>\n  '
        )
      }
    })).ajaxStop((function() {
      $("#full-page-spinner").remove()
    }))
  }));
</script>
<?php echo $__env->yieldContent('page-scripts'); ?>
<?php echo $__env->yieldPushContent('component-scripts'); ?>
<?php /**PATH C:\xampp\htdocs\foodtruck\resources\views/backend/includes/foot.blade.php ENDPATH**/ ?>