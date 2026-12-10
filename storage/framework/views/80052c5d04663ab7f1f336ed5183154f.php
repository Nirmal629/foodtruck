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
    <h4 class="header-title">Revenue Overview
      
    </h4>

    <?php if($filter): ?>
      <div class="d-flex align-items-center ms-auto me-1">
        <label class="nowrap me-2">Date Range:</label>

        <div class="input-group input-group-text font-14 bg-white" id="revenuedateRange" wire:ignore>
          <i class="mdi mdi-calendar-range font-14 d-flex me-2"></i>
          <span></span>
        </div>

        <!-- Refresh Button -->
        <button type="button" class="btn btn-sm btn-outline-secondary dashboard-refresh-btn ms-2"
          id="refreshRevenueBtn" title="Refresh Revenue Overview" aria-label="Refresh Revenue Overview">
          <svg class="dashboard-refresh-icon" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M21 12a9 9 0 0 0-9-9 9.75 9.75 0 0 0-6.74 2.74L3 8" />
            <path d="M3 3v5h5" />
            <path d="M3 12a9 9 0 0 0 9 9 9.75 9.75 0 0 0 6.74-2.74L21 16" />
            <path d="M16 16h5v5" />
          </svg>
        </button>

      </div>
    <?php endif; ?>

    <div class="dropdown ms-1">
      <a href="#" class="dropdown-toggle arrow-none card-drop" data-bs-toggle="dropdown" aria-expanded="false">
        <i class="mdi mdi-dots-vertical"></i>
      </a>
      <div class="dropdown-menu dropdown-menu-end">
        <a href="javascript:void(0);" class="dropdown-item" id="downloadPngRevenue">
          Download PNG
        </a>
        <a href="javascript:void(0);" class="dropdown-item" id="downloadCsvRevenue">
          Download CSV
        </a>
      </div>
    </div>
  </div>
  <div class="card-body">
    <div id="revenueChart"></div>
  </div>
</div>

<?php $__env->startPush('component-scripts'); ?>
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const chartElement = document.getElementById("revenueChart");
      let chart = null;

      const fetchChartData = (start, end) => {
        fetch('<?php echo e(route('admin.revenue-overview-json')); ?>', {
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
            const isDaily = options.meta?.granularity === 'daily';

            const hasData = Array.isArray(options.series) && options.series.some(
              s => Array.isArray(s.data) && s.data.some(v => getPointVal(v) > 0)
            );
            if (!hasData) {
              if (chart) {
                chart.destroy();
                chart = null;
              }
              chartElement.innerHTML = '<div class="dashboard-chart-empty"><i class="mdi mdi-currency-inr"></i><span>No revenue data for selected period</span></div>';
              return;
            }
            chartElement.innerHTML = '';
            options.colors = ['#182230', '#0f766e'];
            options.chart = Object.assign({}, options.chart || {}, {
              height: 340,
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
                title: { text: 'Order Count' },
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

      const startOfYear = moment().startOf('year');
      const today = moment();

      <?php if($filter): ?>
        let picker = $('#revenuedateRange').daterangepicker({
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
          $('#revenuedateRange span').html(`${start.format('MMMM D, YYYY')} - ${end.format('MMMM D, YYYY')}`);
          fetchChartData(start.format('YYYY-MM-DD'), end.format('YYYY-MM-DD'));
        });

        $('#revenuedateRange span').html(`${startOfYear.format('MMMM D, YYYY')} - ${today.format('MMMM D, YYYY')}`);
        fetchChartData(startOfYear.format('YYYY-MM-DD'), today.format('YYYY-MM-DD'));

        // Refresh Button Functionality
        const refreshBtn = document.getElementById('refreshRevenueBtn');
        if (refreshBtn) {
          refreshBtn.addEventListener('click', () => {
            const currentMonthStart = moment().startOf('month');
            const currentMonthEnd = moment().endOf('month');

            // Update picker
            picker.data('daterangepicker').setStartDate(currentMonthStart);
            picker.data('daterangepicker').setEndDate(currentMonthEnd);
            $('#revenuedateRange span').html(
              `${currentMonthStart.format('MMMM D, YYYY')} - ${currentMonthEnd.format('MMMM D, YYYY')}`
            );

            // Fetch current month data
            fetchChartData(currentMonthStart.format('YYYY-MM-DD'), currentMonthEnd.format('YYYY-MM-DD'));
          });
        }
      <?php else: ?>
        fetchChartData(startOfYear.format('YYYY-MM-DD'), today.format('YYYY-MM-DD'));
      <?php endif; ?>

      // PNG Download
      document.getElementById('downloadPngRevenue').addEventListener('click', () => {
        if (chart) {
          chart.dataURI().then(({
            imgURI
          }) => {
            const link = document.createElement("a");
            const timestamp = new Date().toLocaleString('sv-SE').replace(/[: ]/g, '-');
            link.href = imgURI;
            link.download = `revenue-overview-${timestamp}.png`;
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
          });
        }
      });

      // CSV Download
      document.getElementById('downloadCsvRevenue').addEventListener('click', () => {
        if (chart) {
          chart.exportToCSV();
        }
      });
    });
  </script>
<?php $__env->stopPush(); ?>
<?php /**PATH C:\xampp\htdocs\foodtruck\resources\views/backend/includes/revenue-overview.blade.php ENDPATH**/ ?>