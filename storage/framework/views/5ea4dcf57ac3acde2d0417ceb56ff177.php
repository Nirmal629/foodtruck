<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['filter' => true, 'link' => false]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter((['filter' => true, 'link' => false]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<div class="card card-h-100">
  <div class="d-flex card-header justify-content-between align-items-center">
    <h4 class="header-title">Sales Trends
      <?php if($link): ?>
        <a href="<?php echo e(route('admin.sales-analytics')); ?>" title="Sales Analytics"><i class="ri-arrow-right-up-line"></i></a>
      <?php endif; ?>
    </h4>
    <?php if($filter): ?>
      <div class="dropdown ms-1">
        <div class="d-flex me-2">
          <div class="input-group input-group-text font-14 bg-white" id="topSellingProductsRange" wire:ignore>
            <i class="mdi mdi-calendar-range font-14 d-flex me-2"></i>
            <span></span>
          </div>
        </div>
      </div>
    <?php endif; ?>
    <div class="dropdown ms-1">
      <a href="#" class="dropdown-toggle arrow-none card-drop" data-bs-toggle="dropdown" aria-expanded="false">
        <i class="mdi mdi-dots-vertical"></i>
      </a>
      <div class="dropdown-menu dropdown-menu-end">
        <a href="javascript:void(0);" class="dropdown-item" id="downloadPngTop">
          Download PNG
        </a>
        <a href="javascript:void(0);" class="dropdown-item" id="downloadCsvTop">
          Download CSV
        </a>
      </div>
    </div>
  </div>
  <div class="card-body">
    <div class="chart-summary-strip" id="salesTrendsSummary">
      <div class="chart-summary-item">
        <span class="chart-summary-label">Top Item</span>
        <strong class="chart-summary-value" id="trendsSummaryTop">--</strong>
      </div>
      <div class="chart-summary-item">
        <span class="chart-summary-label">Total Units Sold</span>
        <strong class="chart-summary-value" id="trendsSummaryUnits">--</strong>
      </div>
      <div class="chart-summary-item">
        <span class="chart-summary-label">Product Sales</span>
        <strong class="chart-summary-value" id="trendsSummaryRevenue">--</strong>
      </div>
    </div>
    <div id="topSellingProductsChart"></div>
  </div>
</div>
<?php $__env->startPush('component-scripts'); ?>
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const chartElement = document.getElementById("topSellingProductsChart");
      let chart = null;
      document.getElementById('downloadPngTop').addEventListener('click', () => {
        if (chart) {
          chart.dataURI().then(({
            imgURI
          }) => {
            const link = document.createElement("a");
            const timestamp = new Date().toLocaleString('sv-SE').replace(/[: ]/g, '-');
            link.href = imgURI;
            link.download = `top-selling-products-${timestamp}.png`;
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
          });
        }
      });

      document.getElementById('downloadCsvTop').addEventListener('click', () => {
        if (chart) {
          chart.exportToCSV();
        }
      });

      const fetchChartData = (start, end) => {
        fetch('<?php echo e(route('admin.reports.top-selling-products-json')); ?>', {
            method: 'POST',
            headers: {
              'Content-Type': 'application/json',
              'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
            },
            body: JSON.stringify({
              start_date: start,
              end_date: end
            })
          })
          .then(r => r.ok ? r.json() : Promise.reject(r))
          .then(options => {
            const topEl = document.getElementById('trendsSummaryTop');
            const unitsEl = document.getElementById('trendsSummaryUnits');
            const revEl = document.getElementById('trendsSummaryRevenue');
            const unitsArr = (options.series && options.series[0] && Array.isArray(options.series[0].data)) ? options.series[0].data : [];
            const catsArr = (options.xaxis && Array.isArray(options.xaxis.categories)) ? options.xaxis.categories : [];
            const revenuesArr = (options.meta && Array.isArray(options.meta.revenues)) ? options.meta.revenues : [];
            const totalUnits = unitsArr.reduce((acc, v) => acc + Number(v || 0), 0);
            const totalProdRev = revenuesArr.reduce((acc, v) => acc + Number(v || 0), 0);

            if (topEl) topEl.textContent = catsArr.length ? catsArr[0] : '--';
            if (unitsEl) unitsEl.textContent = totalUnits.toLocaleString('en-IN');
            if (revEl) revEl.textContent = '₹ ' + totalProdRev.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

            const hasData = Array.isArray(options.series) && options.series.some(
              s => Array.isArray(s.data) && s.data.some(v => Number(v) > 0)
            );
            if (!hasData) {
              if (chart) {
                chart.destroy();
                chart = null;
              }
              chartElement.innerHTML = '<div class="dashboard-chart-empty"><i class="mdi mdi-chart-bar"></i><span>No product sales in selected period</span></div>';
              return;
            }
            chartElement.innerHTML = '';
            options.colors = ['#182230', '#0f766e', '#0369a1', '#d97706', '#475467', '#334155'];
            options.chart = Object.assign({}, options.chart || {}, { height: 315 });

            options.dataLabels = {
              enabled: true,
              formatter: val => Number(val) === 1 ? '1 unit' : `${Number(val).toLocaleString('en-IN')} units`,
              style: { fontSize: '11px', fontWeight: 600 }
            };

            if (options.xaxis?.categories) {
              options.xaxis.categories = options.xaxis.categories.map(name =>
                name.length > 32 ? name.slice(0, 29) + '...' : name
              );
            }
            options.xaxis = Object.assign({}, options.xaxis || {}, {
              title: { text: 'Units Sold' },
              labels: {
                formatter: val => Number.isInteger(Number(val)) ? Number(val).toLocaleString('en-IN') : ''
              }
            });
            options.yaxis = Object.assign({}, options.yaxis || {}, {
              labels: { maxWidth: 165 }
            });

            options.tooltip = {
              y: {
                formatter: (val, { dataPointIndex }) => {
                  const unitsLabel = Number(val) === 1 ? '1 unit' : `${Number(val).toLocaleString('en-IN')} units`;
                  const rev = revenuesArr[dataPointIndex];
                  return typeof rev === 'number'
                    ? `${unitsLabel} · ₹ ${rev.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`
                    : unitsLabel;
                }
              }
            };
            options.plotOptions = {
              bar: {
                horizontal: true,
                barHeight: '64%',
                distributed: true,
                borderRadius: 4
              }
            };

            if (chart) chart.destroy();
            chart = new ApexCharts(chartElement, options);
            chart.render();
          })
          .catch(err => console.error('Chart load failed', err));
      };

      const startOfYear = moment().startOf('year').format('YYYY-MM-DD');
      const today = moment().format('YYYY-MM-DD');

      <?php if($filter): ?>
        const picker = $('#topSellingProductsRange').daterangepicker({
          startDate: startOfYear,
          endDate: today,
          opens: 'left',
          locale: {
            format: 'YYYY-MM-DD'
          },
          ranges: {
            'Today': [moment(), moment()],
            'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
            'Last 7 Days': [moment().subtract(6, 'days'), moment()],
            'Last 30 Days': [moment().subtract(29, 'days'), moment()],
            'This Month': [moment().startOf('month'), moment().endOf('month')],
            'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf(
              'month')],
            'This Year': [moment().startOf('year'), moment().endOf('year')]
          }
        }, (start, end) => {
          $('#topSellingProductsRange span').html(
            `${start.format('MMMM D, YYYY')} - ${end.format('MMMM D, YYYY')}`);
          fetchChartData(start.format('YYYY-MM-DD'), end.format('YYYY-MM-DD'));
        });

        $('#topSellingProductsRange span').html(
          `${moment(startOfYear).format('MMMM D, YYYY')} - ${moment(today).format('MMMM D, YYYY')}`);
        fetchChartData(startOfYear, today);
      <?php else: ?>
        fetchChartData(startOfYear, today);
      <?php endif; ?>
    });
  </script>
<?php $__env->stopPush(); ?>
<?php /**PATH C:\xampp\htdocs\foodtruck\resources\views/backend/includes/top-selling-product.blade.php ENDPATH**/ ?>