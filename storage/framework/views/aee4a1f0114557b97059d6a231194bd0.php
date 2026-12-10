<?php $__env->startPush('component-styles'); ?>
  <style>
    #inventory-donut-chart {
      padding-top: 10px;
      padding-bottom: 10px;
    }

    #inventory-stats>div {
      font-size: 14px;
    }

    #inventory-stats span:last-child {
      white-space: nowrap;
    }
  </style>
<?php $__env->stopPush(); ?>

<div class="col-xl-12 col-lg-12">
  <div class="card card-h-100">
    <div class="d-flex card-header justify-content-between align-items-center">
      <h4 class="header-title">Order Status Breakdown</h4>
      <div class="dropdown ms-1">
        <a href="#" class="dropdown-toggle arrow-none card-drop" data-bs-toggle="dropdown" aria-expanded="false">
          <i class="mdi mdi-dots-vertical"></i>
        </a>
        <div class="dropdown-menu dropdown-menu-end">

          <a href="<?php echo e(route('admin.inventory-export-csv')); ?>" class="dropdown-item">Export to CSV</a>
        </div>
      </div>
    </div>

    <div class="card-body">
      <div class="row align-items-center">
        <div class="col-lg-4 col-md-5 text-center mb-3 mb-md-0">
          <div id="inventory-donut-chart" style="height: 200px; margin: 0 auto;"></div>
          <h2 id="inventory-total" class="fw-bold mt-2">--</h2>
          <p class="text-muted mb-0">
            Total Order Items <span class="text-success" id="inventory-new">+-- New</span><br>
            <span class="text-info" id="inventory-month-label"><?php echo e(\Carbon\Carbon::now()->format('F Y')); ?></span>
          </p>
        </div>

        <div class="col-lg-8 col-md-7">
          <div class="row g-2" id="inventory-stats">
            <div class="col-sm-6">
              <div class="order-breakdown-stat">
                <div class="order-breakdown-label">
                  <span class="badge rounded-circle" style="background-color: #0f766e;">&nbsp;</span>
                  <span>Completed</span>
                </div>
                <strong class="order-breakdown-val"><span id="completed-count">--</span> Items</strong>
              </div>
            </div>
            <div class="col-sm-6">
              <div class="order-breakdown-stat">
                <div class="order-breakdown-label">
                  <span class="badge rounded-circle" style="background-color: #1d4ed8;">&nbsp;</span>
                  <span>In Transit</span>
                </div>
                <strong class="order-breakdown-val"><span id="in-transit-count">--</span> Items</strong>
              </div>
            </div>
            <div class="col-sm-6">
              <div class="order-breakdown-stat">
                <div class="order-breakdown-label">
                  <span class="badge rounded-circle" style="background-color: #d97706;">&nbsp;</span>
                  <span>In Cart</span>
                </div>
                <strong class="order-breakdown-val"><span id="in-cart-count">--</span> Items</strong>
              </div>
            </div>
            <div class="col-sm-6">
              <div class="order-breakdown-stat">
                <div class="order-breakdown-label">
                  <span class="badge rounded-circle" style="background-color: #dc2626;">&nbsp;</span>
                  <span>Cancelled</span>
                </div>
                <strong class="order-breakdown-val"><span id="cancelled-count">--</span> Items</strong>
              </div>
            </div>
          </div>

          <div class="mt-3 d-flex justify-content-end">
            <a class="btn btn-outline-secondary btn-sm" href="<?php echo e(route('admin.orders')); ?>">View All</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>



<?php $__env->startPush('component-scripts'); ?>
  <script>
    document.addEventListener("DOMContentLoaded", function() {
      fetch("<?php echo e(route('admin.inventory-overview-json')); ?>")
        .then(res => res.json())
        .then(data => {
          // Update summary text
          document.getElementById('inventory-total').textContent = data.total;
          document.getElementById('inventory-new').textContent = `+${data.new} New`;

          // Update counts
          document.getElementById('completed-count').textContent = data.counts['Completed'] || 0;
          document.getElementById('in-transit-count').textContent = data.counts['In Transit'] || 0;
          document.getElementById('in-cart-count').textContent = data.counts['In Cart'] || 0;
          document.getElementById('cancelled-count').textContent = data.counts['Cancelled'] || 0;

          // Safe checks
          const series = Array.isArray(data.series) ? data.series : [];
          const labels = Array.isArray(data.labels) ? data.labels : [];

          const isAllZero = series.length === 0 || series.every(val => val === 0);
          const now = new Date();
          const monthYear = now.toLocaleString('default', {
            month: 'long',
            year: 'numeric'
          }); // e.g., "July 2025"
          const options = {
            chart: {
              type: 'donut',
              height: 200
            },
            labels: isAllZero ? ['No Data'] : labels,
            series: isAllZero ? [1] : series,
            colors: isAllZero ? ['#e4e7ec'] : ['#0f766e', '#1d4ed8', '#d97706', '#dc2626'],
            tooltip: {
              enabled: !isAllZero
            },
            legend: {
              show: false
            },
            dataLabels: {
              enabled: false
            },
            plotOptions: {
              pie: {
                donut: {
                  size: '75%',
                  labels: {
                    show: true,
                    name: {
                      show: true,
                      fontSize: '12px',
                      color: '#667085',
                      offsetY: -10,
                      formatter: function() {
                        return isAllZero ? 'No Activity' : 'Month';
                      }
                    },
                    value: {
                      show: true,
                      fontSize: '15px',
                      fontWeight: 600,
                      color: '#101828',
                      offsetY: 10,
                      formatter: function() {
                        return monthYear;
                      }
                    }
                  }
                }
              }
            }
          };

          const chart = new ApexCharts(document.querySelector("#inventory-donut-chart"), options);
          chart.render();
        })
        .catch(err => console.error('Inventory data error:', err));
    });
  </script>
<?php $__env->stopPush(); ?>
<?php /**PATH C:\xampp\htdocs\foodtruck\resources\views/backend/includes/inventory.blade.php ENDPATH**/ ?>