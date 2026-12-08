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
    <h4 class="header-title">Total Sales Overview
      <?php if($link): ?>
        <a href="<?php echo e(route('admin.sales-analytics')); ?>" title="Sales Analytics"><i class="ri-arrow-right-up-line"></i></a>
      <?php endif; ?>
    </h4>

    <?php if($filter): ?>
      <div class="dropdown ms-1">
        <div class="d-flex me-2">
          <div class="input-group input-group-text font-14 bg-white" id="salesStatusRange" wire:ignore>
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
        <a href="javascript:void(0);" class="dropdown-item" id="downloadPngSales">
          Download PNG
        </a>
        <a href="javascript:void(0);" class="dropdown-item" id="downloadCsvSales">
          Download CSV
        </a>
      </div>
    </div>
  </div>
  <div class="card-body">
    <div class="chart-summary-strip" id="salesStatusSummary">
      <div class="chart-summary-item">
        <span class="chart-summary-label">Total Revenue</span>
        <strong class="chart-summary-value" id="salesSummaryRevenue">--</strong>
      </div>
      <div class="chart-summary-item">
        <span class="chart-summary-label">Paid Orders</span>
        <strong class="chart-summary-value" id="salesSummaryOrders">--</strong>
      </div>
      <div class="chart-summary-item">
        <span class="chart-summary-label">Avg Order Value</span>
        <strong class="chart-summary-value" id="salesSummaryAov">--</strong>
      </div>
    </div>
    <div id="salesStatusChart"></div>
  </div>
</div>

<?php $__env->startPush('component-scripts'); ?>
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const chartElement = document.getElementById("salesStatusChart");
      let chart = null;

      document.getElementById('downloadPngSales').addEventListener('click', () => {
        if (chart) {
          chart.dataURI().then(({
            imgURI
          }) => {
            const link = document.createElement("a");
            const timestamp = new Date().toLocaleString('sv-SE').replace(/[: ]/g, '-');
            link.href = imgURI;
            link.download = `sales-status-${timestamp}.png`;
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
          });
        }
      });

      document.getElementById('downloadCsvSales').addEventListener('click', () => {
        if (chart) {
          chart.exportToCSV();
        }
      });

      const fetchChartData = (start, end) => {
        fetch('<?php echo e(route('admin.reports.sale-status-json')); ?>', {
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
            const getPointVal = v => Array.isArray(v) ? Number(v[1] || 0) : Number(v || 0);
            const revEl = document.getElementById('salesSummaryRevenue');
            const ordEl = document.getElementById('salesSummaryOrders');
            const aovEl = document.getElementById('salesSummaryAov');
            const salesArr = (options.series && options.series[0] && Array.isArray(options.series[0].data)) ? options.series[0].data : [];
            const ordersArr = (options.series && options.series[1] && Array.isArray(options.series[1].data)) ? options.series[1].data : [];
            const totalRev = salesArr.reduce((acc, v) => acc + getPointVal(v), 0);
            const totalOrders = ordersArr.reduce((acc, v) => acc + getPointVal(v), 0);
            const avgOrder = totalOrders > 0 ? (totalRev / totalOrders) : 0;
            const isDaily = options.meta?.granularity === 'daily';

            if (revEl) revEl.textContent = '₹ ' + totalRev.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            if (ordEl) ordEl.textContent = totalOrders.toLocaleString('en-IN');
            if (aovEl) aovEl.textContent = '₹ ' + avgOrder.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

            const hasData = Array.isArray(options.series) && options.series.some(
              s => Array.isArray(s.data) && s.data.some(v => getPointVal(v) > 0)
            );
            if (!hasData) {
              if (chart) {
                chart.destroy();
                chart = null;
              }
              chartElement.innerHTML = '<div class="dashboard-chart-empty"><i class="mdi mdi-chart-line"></i><span>No sales recorded in selected period</span></div>';
              return;
            }
            chartElement.innerHTML = '';
            if (options.series[0]) options.series[0].name = 'Revenue (₹)';
            if (options.series[1]) options.series[1].name = 'Paid Orders';
            options.colors = ['#182230', '#0f766e'];
            options.chart = Object.assign({}, options.chart || {}, {
              height: 315,
              zoom: {
                enabled: true,
                type: 'x',
                autoScaleYaxis: false
              },
              toolbar: Object.assign({}, options.chart?.toolbar || {}, {
                show: true,
                offsetY: -2,
                autoSelected: 'zoom',
                export: Object.assign({}, options.chart?.toolbar?.export || {}, {
                  csv: Object.assign({}, options.chart?.toolbar?.export?.csv || {}, {
                    headerCategory: isDaily ? 'Date' : 'Month',
                    dateFormatter: ts => isDaily ? moment.utc(ts).format('YYYY-MM-DD') : moment.utc(ts).format('MMM YYYY')
                  })
                }),
                tools: {
                  download: false,
                  selection: true,
                  zoom: true,
                  zoomin: true,
                  zoomout: true,
                  pan: true,
                  reset: true
                }
              })
            });
            options.xaxis = Object.assign({}, options.xaxis || {}, {
              type: 'datetime',
              tooltip: { enabled: false },
              labels: {
                datetimeUTC: true,
                datetimeFormatter: {
                  year: 'yyyy',
                  month: 'MMM',
                  day: 'dd MMM',
                  hour: 'dd MMM'
                }
              }
            });
            options.plotOptions = Object.assign({}, options.plotOptions || {}, {
              bar: { columnWidth: isDaily ? '58%' : '46%', borderRadius: 4 }
            });
            options.dataLabels = {
              enabled: true,
              enabledOnSeries: [0, 1],
              formatter: (val, { seriesIndex }) => {
                const num = Number(val || 0);
                if (num <= 0) return '';
                return seriesIndex === 0
                  ? '₹' + num.toLocaleString('en-IN', { maximumFractionDigits: 0 })
                  : num.toLocaleString('en-IN', { maximumFractionDigits: 0 });
              }
            };
            options.yaxis = [
              {
                title: { text: 'Revenue (₹)' },
                min: 0,
                labels: {
                  formatter: val => '₹' + Number(val).toLocaleString('en-IN', { maximumFractionDigits: 0 })
                }
              },
              {
                opposite: true,
                title: { text: 'Paid Orders' },
                min: 0,
                labels: {
                  formatter: val => Number(val).toLocaleString('en-IN', { maximumFractionDigits: 0 })
                }
              }
            ];
            options.tooltip = {
              shared: true,
              intersect: false,
              x: {
                format: isDaily ? 'dd MMM yyyy' : 'MMMM yyyy'
              },
              y: {
                formatter: (val, { seriesIndex }) => seriesIndex === 0
                  ? '₹ ' + Number(val || 0).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 })
                  : Number(val || 0).toLocaleString('en-IN', { maximumFractionDigits: 0 }) + ' orders'
              }
            };
            options.legend = Object.assign({}, options.legend || {}, {
              position: 'top',
              horizontalAlign: 'left',
              offsetY: 2
            });
            if (chart) chart.destroy();
            chart = new ApexCharts(chartElement, options);
            chart.render();
          });
      };

      const startOfYear = moment().startOf('year').format('YYYY-MM-DD');
      const today = moment().format('YYYY-MM-DD');

      <?php if($filter): ?>
        const picker = $('#salesStatusRange').daterangepicker({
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
          $('#salesStatusRange span').html(`${start.format('MMMM D, YYYY')} - ${end.format('MMMM D, YYYY')}`);
          fetchChartData(start.format('YYYY-MM-DD'), end.format('YYYY-MM-DD'));
        });

        $('#salesStatusRange span').html(
          `${moment(startOfYear).format('MMMM D, YYYY')} - ${moment(today).format('MMMM D, YYYY')}`);
        fetchChartData(startOfYear, today);
      <?php else: ?>
        fetchChartData(startOfYear, today);
      <?php endif; ?>
    });
  </script>
<?php $__env->stopPush(); ?>
<?php /**PATH C:\xampp\htdocs\foodtruck\resources\views/backend/includes/sale-status.blade.php ENDPATH**/ ?>