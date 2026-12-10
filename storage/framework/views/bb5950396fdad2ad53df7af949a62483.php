<div>
  <!--[if BLOCK]><![endif]--><?php if($showInnerToolbar): ?>
    <div class="d-flex filter-small justify-content-end align-items-center flex-wrap gap-2 mb-2">
      <?php echo $__env->make('livewire.includes.datatable-search', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
      <button type="button"
        class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-1 js-list-card-filter-btn <?php echo e(($activeFilterCount ?? 0) > 0 ? 'has-active-filters' : ''); ?>"
        data-bs-toggle="modal"
        data-bs-target="#orderSummaryFilterModal"
        id="openOrderSummaryFilterModalBtn">
        <i class="ri-filter-3-line font-15"></i>
        <span>Filter</span>
        <span class="badge rounded-pill js-filter-active-count <?php echo e(($activeFilterCount ?? 0) > 0 ? '' : 'd-none'); ?>"><?php echo e($activeFilterCount ?? 0); ?></span>
      </button>
    </div>
  <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
  <div class="order-summary-table-wrap">
    <div class="table-responsive">
    <table class="table table-centered mb-0">
      <?php
        $canEdit = hasUserPermission('admin.orders.edit');
        $canDelete = hasUserPermission('admin.orders.delete');
      ?>
      <thead>
        <tr>
          <th class="">Sl.</th>
          <th class="">Action</th>
          <?php echo $__env->make('livewire.includes.datatable-header-sort', [
              'colName' => 'created_at',
              'displayName' => 'Purchase Date',
          ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
          <?php echo $__env->make('livewire.includes.datatable-header-sort', [
              'colName' => 'order_number',
              'displayName' => 'Order Number',
          ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
          <?php echo $__env->make('livewire.includes.datatable-header-sort', [
              'colName' => 'order_status',
              'displayName' => 'Status',
          ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
          <?php echo $__env->make('livewire.includes.datatable-header-sort', [
              'colName' => 'order_total',
              'displayName' => 'Amount',
          ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
          <?php echo $__env->make('livewire.includes.datatable-header-sort', [
              'colName' => 'user_id',
              'displayName' => 'Customer',
          ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
          <th class="">Email</th>

          <?php echo $__env->make('livewire.includes.datatable-header-sort', [
              'colName' => 'payment_method',
              'displayName' => 'Payment Method',
          ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        </tr>
      </thead>
      <tbody>
        <?php $sl = 1; ?>
        <!--[if BLOCK]><![endif]--><?php if(count($orders) > 0): ?>
          <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php $hashedID = Hashids::encode($order->id); ?>
            <tr id="row_<?php echo e($hashedID); ?>">
              <td class=""><?php echo e($serialNumber++); ?></td>
              <td class="table-action ">
                <div class="d-flex">
                  <a href="<?php echo e($canEdit ? route('admin.orders.edit', $hashedID) : 'javascript:void(0);'); ?>"
                    class="action-icon text-info <?php echo e($canEdit ? '' : 'disabled-link'); ?>" title="Edit">
                    <i class="ri-pencil-line"></i>
                  </a>
                </div>
              </td>
              <td class=""><?php echo e(convertDate($order->created_at)); ?></td>
              <td class="nowrap">
                <div class="d-flex justify-content-start align-items-center">
                  <?php echo e($order->order_number); ?>

                </div>
              </td>
              <td class="">
                <div class="d-flex justify-content-start align-items-center">
                  <span class="badge <?php echo e($statusColor[$order->order_status]); ?> text-white">
                    <?php echo e($orderStatus[$order->order_status]); ?>

                  </span>
                </div>
              </td>
              <td class=""><?php echo e(displayPrice($order->net_total)); ?></td>
              <?php
                $orderUser = $order->user;
                $orderCustomerName = $orderUser
                  ? trim(($orderUser->first_name ?? '') . ' ' . ($orderUser->middle_name ?? '') . ' ' . ($orderUser->last_name ?? ''))
                  : '';
                $orderCustomerEmail = $orderUser?->email ?? '';
                if ($orderCustomerName === '' || $orderCustomerEmail === '') {
                  $billingInfo = is_string($order->billing_address) ? json_decode($order->billing_address, true) : null;
                  $shippingInfo = is_string($order->shipping_address) ? json_decode($order->shipping_address, true) : null;
                  if ($orderCustomerName === '') {
                    $orderCustomerName = $billingInfo['name'] ?? $shippingInfo['name'] ?? 'N/A';
                  }
                  if ($orderCustomerEmail === '') {
                    $orderCustomerEmail = $billingInfo['email'] ?? $shippingInfo['email'] ?? 'N/A';
                  }
                }
              ?>
              <td class="nowrap"><?php echo e($orderCustomerName !== '' ? $orderCustomerName : 'N/A'); ?></td>
              <td class=""><?php echo e($orderCustomerEmail !== '' ? $orderCustomerEmail : 'N/A'); ?></td>
              <td class=""><?php echo e($order->payment_method_display); ?></td>
            </tr>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
        <?php else: ?>
          <tr>
            <td colspan="9" class="table-empty-cell">
              <div class="table-empty-card">
                <div class="table-empty-icon">
                  <i class="mdi mdi-cart-outline"></i>
                </div>
                <h6 class="table-empty-title">No Orders Found</h6>
                <p class="table-empty-desc">No matching order records were found for the selected status, date range, or search filter.</p>
              </div>
            </td>
          </tr>
        <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
      </tbody>
    </table>
    </div>
    <div class="table-footer-bar">
      <div class="table-footer-rows">
        <label class="mb-0 fw-semibold">Show rows:</label>
        <select class="form-select w-auto" wire:model.live.delay="perPage">
          <option value="10">10</option>
          <option value="20">20</option>
          <option value="50">50</option>
          <option value="100">100</option>
        </select>
        <button id="deleteBtn" class="btn btn-sm btn-danger ms-2" style="display: none;">Delete</button>
      </div>
      <div class="table-footer-pagination">
        <?php echo e($orders->links('vendor.livewire.bootstrap')); ?>

      </div>
    </div>
  </div>

  
  <div wire:ignore>
    <div class="modal fade submodule-filter-modal" id="orderSummaryFilterModal" tabindex="-1"
      aria-labelledby="orderSummaryFilterModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title d-flex align-items-center gap-2" id="orderSummaryFilterModalLabel">
              <i class="ri-filter-3-line font-18"></i>
              <span>Filter Order Summary</span>
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="mb-3">
              <div class="d-flex justify-content-between align-items-center mb-1">
                <label class="form-label mb-0 fw-semibold" for="orderSummaryDateRange">Select Date</label>
                <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none d-none"
                  id="clearOrderDateBtn">Clear</button>
              </div>
              <div class="input-group input-group-text font-14 bg-white w-100 justify-content-between submodule-date-trigger"
                id="orderSummaryDateRange" role="button" tabindex="0">
                <span class="d-inline-flex align-items-center gap-2">
                  <i class="mdi mdi-calendar-range font-15"></i>
                  <span class="js-order-date-label">Select a Date</span>
                </span>
                <i class="mdi mdi-chevron-down font-15 text-muted"></i>
              </div>
            </div>

            <div class="mb-1">
              <label class="form-label fw-semibold" for="order_status">Filter by Status</label>
              <select class="form-select select2" name="order_status" id="order_status">
                <option value="">All Statuses</option>
                <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $orderStatus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $statusLabel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <option value="<?php echo e(Hashids::encode($key)); ?>">
                    <?php echo e($statusLabel); ?>

                  </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
              </select>
            </div>
          </div>
          <div class="modal-footer justify-content-between">
            <button type="button" class="btn btn-sm btn-outline-secondary" id="resetOrderFilterBtn">Reset</button>
            <div class="d-flex align-items-center gap-2">
              <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Cancel</button>
              <button type="button" class="btn btn-sm btn-dark" id="applyOrderFilterBtn">Apply Filter</button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<?php $__env->startPush('component-scripts'); ?>
  <script src="<?php echo e(asset('/public/backend/assetss/select2/select2.min.js')); ?>"></script>
  <script>
    function initOrderSummaryFilterModal() {
      const modalEl = document.getElementById('orderSummaryFilterModal');
      if (!modalEl || modalEl.dataset.filterModalInit === '1') return;
      modalEl.dataset.filterModalInit = '1';

      const $modal = $(modalEl);
      const $dateTrigger = $('#orderSummaryDateRange');
      const $dateLabel = $dateTrigger.find('.js-order-date-label');
      const $clearDateBtn = $('#clearOrderDateBtn');
      const $statusSelect = $('#order_status');
      const $applyBtn = $('#applyOrderFilterBtn');
      const $resetBtn = $('#resetOrderFilterBtn');
      const cardRoot = modalEl.closest('.js-list-card-root');

      const committed = {
        status: '',
        start: null,
        end: null,
        startMoment: null,
        endMoment: null
      };

      const pending = {
        start: null,
        end: null,
        startMoment: null,
        endMoment: null
      };

      function getWireComponent() {
        const wireEl = modalEl.closest('[wire\\:id]');
        return wireEl && window.Livewire ? window.Livewire.find(wireEl.getAttribute('wire:id')) : null;
      }

      function updateFilterBadge() {
        const filterBtn = (cardRoot ? cardRoot.querySelector('.js-list-card-filter-btn') : null)
          || document.getElementById('openOrderSummaryFilterModalBtn')
          || document.getElementById('openFilterModalBtn');
        const badgeEl = filterBtn ? filterBtn.querySelector('.js-filter-active-count') : null;
        const count = (committed.status ? 1 : 0) + (committed.start && committed.end ? 1 : 0);

        if (filterBtn) {
          filterBtn.classList.toggle('has-active-filters', count > 0);
        }
        if (badgeEl) {
          badgeEl.textContent = String(count);
          badgeEl.classList.toggle('d-none', count === 0);
        }
      }

      function setPendingDate(startMoment, endMoment) {
        if (startMoment && endMoment) {
          pending.startMoment = startMoment.clone();
          pending.endMoment = endMoment.clone();
          pending.start = startMoment.format('YYYY-MM-DD 00:00:00');
          pending.end = endMoment.format('YYYY-MM-DD 23:59:59');
          $dateLabel.text(startMoment.format('MMMM D, YYYY') + ' - ' + endMoment.format('MMMM D, YYYY'));
          $clearDateBtn.removeClass('d-none');
        } else {
          pending.startMoment = null;
          pending.endMoment = null;
          pending.start = null;
          pending.end = null;
          $dateLabel.text('Select a Date');
          $clearDateBtn.addClass('d-none');
          const drp = $dateTrigger.data('daterangepicker');
          if (drp) {
            drp.setStartDate(moment());
            drp.setEndDate(moment());
          }
        }
      }

      if ($statusSelect.length && $.fn.select2) {
        $statusSelect.select2({
          placeholder: 'Filter by Status',
          allowClear: true,
          width: '100%',
          dropdownParent: $modal
        });
      }

      if ($dateTrigger.length && $.fn.daterangepicker && typeof moment !== 'undefined') {
        $dateTrigger.daterangepicker({
          startDate: moment(),
          endDate: moment(),
          maxDate: moment(),
          opens: 'right',
          parentEl: '#orderSummaryFilterModal',
          ranges: {
            Today: [moment(), moment()],
            Yesterday: [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
            'Last 7 Days': [moment().subtract(6, 'days'), moment()],
            'Last 30 Days': [moment().subtract(29, 'days'), moment()],
            'This Month': [moment().startOf('month'), moment().endOf('month')],
            'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')],
            'This Year': [moment().startOf('year'), moment()]
          }
        });

        $dateTrigger.on('apply.daterangepicker', function(ev, picker) {
          setPendingDate(picker.startDate, picker.endDate);
        });

        $dateTrigger.on('cancel.daterangepicker', function() {
          setPendingDate(null, null);
        });
      }

      $clearDateBtn.on('click', function() {
        setPendingDate(null, null);
      });

      $modal.on('show.bs.modal', function() {
        setPendingDate(committed.startMoment, committed.endMoment);
        if (committed.startMoment && committed.endMoment) {
          const drp = $dateTrigger.data('daterangepicker');
          if (drp) {
            drp.setStartDate(committed.startMoment.clone());
            drp.setEndDate(committed.endMoment.clone());
          }
        }
        if ($statusSelect.length) {
          $statusSelect.val(committed.status || '').trigger('change.select2');
        }
      });

      function hideFilterModal() {
        if (window.bootstrap && window.bootstrap.Modal) {
          window.bootstrap.Modal.getOrCreateInstance(modalEl).hide();
        } else {
          $modal.modal('hide');
        }
      }

      $applyBtn.on('click', function() {
        committed.status = $statusSelect.val() || '';
        committed.start = pending.start;
        committed.end = pending.end;
        committed.startMoment = pending.startMoment ? pending.startMoment.clone() : null;
        committed.endMoment = pending.endMoment ? pending.endMoment.clone() : null;
        updateFilterBadge();

        const comp = getWireComponent();
        if (comp) {
          comp.call('applyFilters', committed.status || null, committed.start, committed.end);
        }
        hideFilterModal();
      });

      function resetAllFilters(dispatchLivewire) {
        committed.status = '';
        committed.start = null;
        committed.end = null;
        committed.startMoment = null;
        committed.endMoment = null;
        setPendingDate(null, null);
        if ($statusSelect.length) {
          $statusSelect.val('').trigger('change.select2');
        }
        updateFilterBadge();

        if (dispatchLivewire) {
          const comp = getWireComponent();
          if (comp) {
            comp.call('applyFilters', null, null, null);
          }
        }
      }

      $resetBtn.on('click', function() {
        resetAllFilters(true);
        hideFilterModal();
      });

      if (cardRoot) {
        cardRoot.addEventListener('list-card:refresh', function() {
          resetAllFilters(false);
        });
      }
    }

    function changeStatus(id) {
      const url = `<?php echo e(rtrim(request()->getBaseUrl(), '/') . route('admin.orders.edit.status', ':id', false)); ?>`.replace(':id', id);
      changeStatusAjax(url, id);
    }

    function deleteRecord(id) {
      const url = `<?php echo e(rtrim(request()->getBaseUrl(), '/') . route('admin.orders.delete', ':id', false)); ?>`.replace(':id', id);
      deleteAjax(url);
    }

    $(function() {
      initOrderSummaryFilterModal();

      $("#deleteBtn").off("click.orderBulk").on("click.orderBulk", function() {
        deleteMultipleAjax(`<?php echo e(rtrim(request()->getBaseUrl(), '/') . route('admin.orders.delete.multiple', [], false)); ?>`);
      });
    });

    document.addEventListener('livewire:navigated', initOrderSummaryFilterModal);
  </script>
<?php $__env->stopPush(); ?>
<?php /**PATH C:\xampp\htdocs\foodtruck\resources\views/livewire/order-manage/orders-table.blade.php ENDPATH**/ ?>