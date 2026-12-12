<?php $__env->startPush('component-styles'); ?>
  <link rel="stylesheet" href="<?php echo e(asset('/public/backend/assetss/daterangepicker.css')); ?>">
<?php $__env->stopPush(); ?>
<div class="row min-VH js-list-card-root" data-export-url="<?php echo e($exportUrl ? route($exportUrl) : ''); ?>">
  <div class="col-xl-12 col-lg-12">
    <div class="card card-h-100">
      <div class="d-flex card-header justify-content-between align-items-center flex-wrap gap-2">
        <?php if($headerFilters): ?>
          <div class="d-flex filter-small align-items-center flex-wrap gap-2 mb-0">
            <?php if($filterModalTarget !== ''): ?>
              <div class="d-flex">
                <button type="button"
                  class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-1 js-list-card-filter-btn"
                  data-bs-toggle="modal"
                  data-bs-target="<?php echo e($filterModalTarget); ?>"
                  id="openFilterModalBtn">
                  <i class="ri-filter-3-line font-15"></i>
                  <span>Filter</span>
                  <span class="badge rounded-pill js-filter-active-count d-none">0</span>
                </button>
              </div>
            <?php elseif(isset($headerFilterSlot)): ?>
              <?php echo e($headerFilterSlot); ?>

            <?php else: ?>
              <div class="d-flex">
                <div class="input-group input-group-text font-14 bg-white" id="reportrange" data-picker-opens="right" wire:ignore>
                  <i class="mdi mdi-calendar-range font-14 d-flex me-2"></i>
                  <span class=""></span>
                </div>
              </div>
            <?php endif; ?>
            <div class="d-flex">
              <div class="input-group">
                <input type="text" class="form-control font-14 js-list-card-search" placeholder="Search..." aria-label="Search...">
                <button class="btn btn-dark btn-sm js-list-card-search-btn" type="button" aria-label="Search"><i class="ri-search-2-line font-18"></i></button>
              </div>
            </div>
          </div>
        <?php elseif($cardHeader !== ''): ?>
          <h4 class="header-title mb-0"><?php echo e($cardHeader); ?> </h4>
        <?php else: ?>
          <div></div>
        <?php endif; ?>
        <div class="d-flex align-items-center">
          <?php if($addBtnShow): ?>
            <?php if(hasUserPermission($addBtn)): ?>
              <a href="<?php echo e(route($addBtn)); ?>" id="addBtn"
                class="btn d-flex align-items-center btn-success btn-sm gap-1 me-2">Add
                New <i class="mdi mdi-plus ms-1 font-16"></i></a>
            <?php else: ?>
              <a href="javascript:void(0);"
                class="btn d-flex align-items-center btn-success btn-sm gap-1 me-2 disabled-link" id="addBtn">Add
                New <i class="mdi mdi-plus ms-1 font-16"></i></a>
            <?php endif; ?>
          <?php endif; ?>
          <button type="button" class="btn btn-sm btn-outline-secondary dashboard-refresh-btn me-2"
            id="refresh" title="Refresh <?php echo e($cardHeader); ?>" aria-label="Refresh <?php echo e($cardHeader); ?>">
            <svg class="dashboard-refresh-icon" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M21 12a9 9 0 0 0-9-9 9.75 9.75 0 0 0-6.74 2.74L3 8" />
              <path d="M3 3v5h5" />
              <path d="M3 12a9 9 0 0 0 9 9 9.75 9.75 0 0 0 6.74-2.74L21 16" />
              <path d="M16 16h5v5" />
            </svg>
          </button>

          <div class="dropdown ms-1">
            <a href="#" class="dropdown-toggle arrow-none card-drop" data-bs-toggle="dropdown"
              aria-expanded="false">
              <i class="mdi mdi-dots-vertical"></i>
            </a>
            <div class="dropdown-menu dropdown-menu-end">
              
              <?php if(hasUserPermission($exportUrl)): ?>
                <a href="javascript:void(0);" class="dropdown-item" onclick="exportTableCSV(true, false, this)">Export
                  Visible to CSV</a>
                <a href="javascript:void(0);" class="dropdown-item" onclick="exportTableCSV(false, true, this)">Export All to
                  CSV</a>
              <?php else: ?>
                <a href="javascript:void(0);" class="dropdown-item disabled-link">Export Visible to CSV</a>
                <a href="javascript:void(0);" class="dropdown-item disabled-link">Export All to CSV</a>
              <?php endif; ?>
            </div>
          </div>
        </div>

      </div>
      <div class="card-body">
        <?php echo e($slot); ?>

      </div>
    </div>
  </div>
</div>

<?php $__env->startPush('component-scripts'); ?>
  <?php if (! $__env->hasRenderedOnce('5a16d5a4-3da2-4cd1-8a61-ff07e1d2dd97')): $__env->markAsRenderedOnce('5a16d5a4-3da2-4cd1-8a61-ff07e1d2dd97'); ?>
    <script src="<?php echo e(asset('/public/backend/assetss/js/moment.min.js')); ?>"></script>
    <script src="<?php echo e(asset('/public/backend/assetss/js/daterangepicker.js')); ?>"></script>
    <script src="<?php echo e(asset('/public/common/js/ajax.js?v=3' . time())); ?>"></script>
    <script>
      function getListCardWireComponent(cardEl) {
        if (!cardEl || !window.Livewire) return null;
        const wireEl = cardEl.querySelector('.card-body [wire\\:id]');
        if (!wireEl) return null;
        return window.Livewire.find(wireEl.getAttribute('wire:id'));
      }

      function exportTableCSV(o = !1, exportAll = !1, triggerEl = null) {
        const cardEl = triggerEl ? triggerEl.closest('.js-list-card-root') : document.querySelector('.js-list-card-root');
        const targetExportUrl = cardEl ? cardEl.getAttribute('data-export-url') : '';
        if (!targetExportUrl) return;
        $.ajax({
          url: targetExportUrl,
          method: "GET",
          data: {
            _token: "<?php echo e(csrf_token()); ?>"
          },
          success: function() {
            const comp = getListCardWireComponent(cardEl);
            if (comp) {
              comp.call('exportToCSV', Boolean(o));
            } else if (window.Livewire) {
              window.Livewire.dispatch("exportCSVComponent", [o]);
            }
          },
          error: function(err) {
            403 === err.status && swalNotify("Error!", "You do not have permission to export this data.", "error");
          }
        });
      }

      function updateBadgeStatus(id, t) {
        const isActive = t == true || t == 1;
        const status = (t == 2) ? "Revoked" : (isActive) ? "Active" : "Inactive";
        const addClass = (isActive) ? "badge-success-lighten" : "badge-danger-lighten";
        const removeClass = (isActive) ? "badge-danger-lighten" : "badge-success-lighten";

        $("#status_" + id).removeClass(removeClass).addClass(addClass).text(status);
      }

      function clearCheckbox() {
        if (typeof mainCheckbox !== 'undefined') mainCheckbox.prop("checked", !1);
        if (typeof checkboxes !== 'undefined') checkboxes.prop("checked", !1);
        if (typeof deleteBtn !== 'undefined') deleteBtn.hide();
      }

      function initDashboardListCards() {
        if (!window.jQuery || !$.fn.daterangepicker || typeof moment === 'undefined') return;

        $('.js-list-card-root').each(function() {
          const cardEl = this;
          if (cardEl.dataset.listCardInitialized === '1') return;
          cardEl.dataset.listCardInitialized = '1';

          const $card = $(cardEl);
          const $picker = $card.find('[id="reportrange"]');
          const $refreshBtn = $card.find('[id="refresh"]');
          const $searchInput = $card.find('.js-list-card-search');
          const $searchBtn = $card.find('.js-list-card-search-btn');
          let searchTimer = null;

          function applyCardSearch() {
            const comp = getListCardWireComponent(cardEl);
            if (comp) {
              comp.set('search', $searchInput.val() || '');
            }
          }

          function applyCardDateRange(start, end, shouldDispatch) {
            if (!$picker.length) return;
            let formattedStart = null;
            let formattedEnd = null;

            if (start && end) {
              $picker.find('span').html(start.format("MMMM D, YYYY") + " - " + end.format("MMMM D, YYYY"));
              formattedStart = start.format("YYYY-MM-DD 00:00:00");
              formattedEnd = end.format("YYYY-MM-DD 23:59:59");
            } else {
              $picker.find('span').html("Select a Date");
            }

            if (shouldDispatch) {
              const comp = getListCardWireComponent(cardEl);
              if (comp) {
                comp.call('updateDateRange', formattedStart, formattedEnd);
              } else if (window.Livewire) {
                window.Livewire.dispatch("updateDateRangeComponent", {
                  start: formattedStart,
                  end: formattedEnd
                });
              }
            }
          }

          if ($picker.length) {
            $picker.daterangepicker({
              startDate: moment(),
              endDate: moment(),
              maxDate: moment(),
              opens: $picker.data('picker-opens') || 'left',
              ranges: {
                Today: [moment(), moment()],
                Yesterday: [moment().subtract(1, "days"), moment().subtract(1, "days")],
                "Last 7 Days": [moment().subtract(6, "days"), moment()],
                "Last 30 Days": [moment().subtract(29, "days"), moment()],
                "This Month": [moment().startOf("month"), moment().endOf("month")],
                "Last Month": [moment().subtract(1, "month").startOf("month"), moment().subtract(1, "month").endOf("month")],
                "This Year": [moment().startOf("year"), moment()]
              }
            });

            applyCardDateRange(null, null, false);

            $picker.on("apply.daterangepicker", function(ev, picker) {
              applyCardDateRange(picker.startDate, picker.endDate, true);
            });

            $picker.on("cancel.daterangepicker", function() {
              applyCardDateRange(null, null, true);
            });
          }

          if ($searchInput.length) {
            $searchInput.on('input', function() {
              clearTimeout(searchTimer);
              searchTimer = setTimeout(applyCardSearch, 300);
            });
            $searchInput.on('keydown', function(e) {
              if (e.key === 'Enter') {
                e.preventDefault();
                clearTimeout(searchTimer);
                applyCardSearch();
              }
            });
          }

          if ($searchBtn.length) {
            $searchBtn.on('click', function() {
              clearTimeout(searchTimer);
              applyCardSearch();
            });
          }

          if ($refreshBtn.length) {
            $refreshBtn.on("click", function() {
              clearTimeout(searchTimer);
              if ($searchInput.length) {
                $searchInput.val('');
              }
              if ($picker.length) {
                $picker.find('span').html("Select a Date");
                const drp = $picker.data('daterangepicker');
                if (drp) {
                  drp.setStartDate(moment());
                  drp.setEndDate(moment());
                }
              }
              cardEl.dispatchEvent(new CustomEvent('list-card:refresh'));
              const comp = getListCardWireComponent(cardEl);
              if (comp) {
                comp.call('refresh');
              } else if (window.Livewire) {
                window.Livewire.dispatch("refreshComponent");
              }
            });
          }
        });
      }

      $(function() {
        initDashboardListCards();
      });

      document.addEventListener('livewire:navigated', function() {
        initDashboardListCards();
      });
    </script>
  <?php endif; ?>
<?php $__env->stopPush(); ?>
<?php /**PATH C:\xampp\htdocs\foodtruck\resources\views/components/list-card.blade.php ENDPATH**/ ?>