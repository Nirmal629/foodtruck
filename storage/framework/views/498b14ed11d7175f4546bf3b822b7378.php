<div>
  <div class="order-summary-table-wrap">
    <div class="table-responsive">
      <table class="table table-centered mb-0">
        <thead>
          <tr>
            <th class="sl-col">
              <div class="form-check">
                <input type="checkbox" class="form-check-input" id="maincheck">
                <label class="form-check-label" for="customCheck1"></label>
              </div>
            </th>
            <th class="">Sl.</th>
            <th class="">Action</th>
            <?php echo $__env->make('livewire.includes.datatable-header-sort', [
                'colName' => 'module_id',
                'displayName' => 'Module',
            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php echo $__env->make('livewire.includes.datatable-header-sort', [
                'colName' => 'name',
                'displayName' => 'Submodule',
            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

            <?php echo $__env->make('livewire.includes.datatable-header-sort', [
                'colName' => 'sequence',
                'displayName' => 'Sequence',
            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php echo $__env->make('livewire.includes.datatable-header-sort', [
                'colName' => 'status',
                'displayName' => 'Status',
            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php echo $__env->make('livewire.includes.datatable-header-sort', [
                'colName' => 'created_by',
                'displayName' => 'Created By',
            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php echo $__env->make('livewire.includes.datatable-header-sort', [
                'colName' => 'updated_by',
                'displayName' => 'Updated By',
            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
          </tr>
        </thead>
        <tbody>
          <!--[if BLOCK]><![endif]--><?php if(count($submodules) > 0): ?>
            <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $submodules; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $submodule): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <?php $hashedID = Hashids::encode($submodule->id); ?>
              <tr id="row_<?php echo e($hashedID); ?>">
                <td>
                  <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="check_<?php echo e($hashedID); ?>">
                    <label class="form-check-label"></label>
                  </div>
                </td>
                <td><?php echo e($serialNumber++); ?></td>
                <td class="table-action ">
                  <div class="d-flex">
                    <a href="<?php echo e(route('admin.submodules.edit', $hashedID)); ?>" class="action-icon text-info"
                      title="Edit">
                      <i class="ri-pencil-line"></i></a>
                    <a href="javascript: void(0);" class="action-icon text-danger" title="Remove"
                      onclick="deleteRecord('<?php echo e($hashedID); ?>')"> <i class="ri-delete-bin-line"></i></a>
                  </div>
                </td>
                <td>
                  <?php echo e($submodule->module ? $submodule->module->name : 'N/A'); ?>

                </td>
                <td>
                  <div class="d-flex justify-content-start align-items-center">
                    <i class="<?php echo e($submodule->icon); ?> font-24 me-1"></i>
                    <?php echo e($submodule->name); ?>

                  </div>
                </td>
                <td><?php echo e($submodule->sequence); ?></td>
                <td>
                  <span class="badge badge-<?php echo e($submodule->status ? 'success' : 'danger'); ?>-lighten"
                    title="<?php echo e($submodule->status ? 'Active' : 'Inactive'); ?>" id="status_<?php echo e($hashedID); ?>"
                    role="button" tabindex="0" onclick="changeStatus('<?php echo e($hashedID); ?>')">
                    <?php echo e($submodule->status ? 'Active' : 'Inactive'); ?>

                  </span>
                </td>
                <td class=" updatedby">
                  <div class="thumb">
                    <span class="account-user-avatar">
                      <img src=<?php echo e(userImageById('admin', $submodule->created_by)['thumbnail']); ?> alt="user-image"
                        width="32" class="rounded-circle">
                    </span>
                    <div class="inf">
                      <?php echo e($submodule->created_by ? userNameById('admin', $submodule->created_by) : 'N/A'); ?>

                      <span><?php echo e(convertDateTimeHours($submodule->created_at)); ?></span>
                    </div>
                  </div>
                </td>
                <td class=" updatedby">
                  <div class="thumb">
                    <span class="account-user-avatar">
                      <img src=<?php echo e(userImageById('admin', $submodule->updated_by)['thumbnail']); ?> alt="user-image"
                        width="32" class="rounded-circle">
                    </span>
                    <div class="inf">
                      <?php echo e($submodule->updated_by ? userNameById('admin', $submodule->updated_by) : 'N/A'); ?>

                      <span><?php echo e(convertDateTimeHours($submodule->updated_at)); ?></span>
                    </div>
                  </div>
                </td>

              </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
          <?php else: ?>
            <tr>
              <td colspan="9" class="table-empty-cell">
                <div class="table-empty-card">
                  <div class="table-empty-icon">
                    <i class="mdi mdi-file-tree-outline"></i>
                  </div>
                  <h6 class="table-empty-title">No SubModules Found</h6>
                  <p class="table-empty-desc">No submodule records match the selected module, date range, or search filter.</p>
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
        <?php echo e($submodules->links('vendor.livewire.bootstrap')); ?>

      </div>
    </div>
  </div>

  <div wire:ignore>
    <div class="modal fade submodule-filter-modal" id="submoduleFilterModal" tabindex="-1"
      aria-labelledby="submoduleFilterModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title d-flex align-items-center gap-2" id="submoduleFilterModalLabel">
              <i class="ri-filter-3-line font-18"></i>
              <span>Filter Submodules</span>
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="mb-3">
              <div class="d-flex justify-content-between align-items-center mb-1">
                <label class="form-label mb-0 fw-semibold" for="submoduleDateRange">Select Date</label>
                <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none d-none"
                  id="clearSubmoduleDateBtn">Clear</button>
              </div>
              <div class="input-group input-group-text font-14 bg-white w-100 justify-content-between submodule-date-trigger"
                id="submoduleDateRange" role="button" tabindex="0">
                <span class="d-inline-flex align-items-center gap-2">
                  <i class="mdi mdi-calendar-range font-15"></i>
                  <span class="js-submodule-date-label">Select a Date</span>
                </span>
                <i class="mdi mdi-chevron-down font-15 text-muted"></i>
              </div>
            </div>

            <div class="mb-1">
              <label class="form-label fw-semibold" for="module_list">Filter by Module</label>
              <select class="form-select select2" name="module_list" id="module_list">
                <option value="">All Modules</option>
                <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $modules; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $module): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <option value="<?php echo e(Hashids::encode($module['id'])); ?>"><?php echo e($module['name']); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
              </select>
            </div>
          </div>
          <div class="modal-footer justify-content-between">
            <button type="button" class="btn btn-sm btn-outline-secondary" id="resetSubmoduleFilterBtn">Reset</button>
            <div class="d-flex align-items-center gap-2">
              <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Cancel</button>
              <button type="button" class="btn btn-sm btn-dark" id="applySubmoduleFilterBtn">Apply Filter</button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<?php $__env->startPush('component-scripts'); ?>
  <script>
    function initSubmoduleFilterModal() {
      const modalEl = document.getElementById('submoduleFilterModal');
      if (!modalEl || modalEl.dataset.filterModalInit === '1') return;
      modalEl.dataset.filterModalInit = '1';

      const $modal = $(modalEl);
      const $dateTrigger = $('#submoduleDateRange');
      const $dateLabel = $dateTrigger.find('.js-submodule-date-label');
      const $clearDateBtn = $('#clearSubmoduleDateBtn');
      const $moduleSelect = $('#module_list');
      const $applyBtn = $('#applySubmoduleFilterBtn');
      const $resetBtn = $('#resetSubmoduleFilterBtn');
      const cardRoot = modalEl.closest('.js-list-card-root');

      const committed = {
        moduleId: '',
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
        if (!cardRoot) return;
        const filterBtn = cardRoot.querySelector('.js-list-card-filter-btn');
        const badgeEl = cardRoot.querySelector('.js-filter-active-count');
        const count = (committed.moduleId ? 1 : 0) + (committed.start && committed.end ? 1 : 0);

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

      if ($moduleSelect.length && $.fn.select2) {
        $moduleSelect.select2({
          placeholder: 'Filter by Module',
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
          parentEl: '#submoduleFilterModal',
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
        if ($moduleSelect.length) {
          $moduleSelect.val(committed.moduleId || '').trigger('change.select2');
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
        committed.moduleId = $moduleSelect.val() || '';
        committed.start = pending.start;
        committed.end = pending.end;
        committed.startMoment = pending.startMoment ? pending.startMoment.clone() : null;
        committed.endMoment = pending.endMoment ? pending.endMoment.clone() : null;
        updateFilterBadge();

        const comp = getWireComponent();
        if (comp) {
          comp.call('applyFilters', committed.moduleId || null, committed.start, committed.end);
        }
        hideFilterModal();
      });

      function resetAllFilters(dispatchLivewire) {
        committed.moduleId = '';
        committed.start = null;
        committed.end = null;
        committed.startMoment = null;
        committed.endMoment = null;
        setPendingDate(null, null);
        if ($moduleSelect.length) {
          $moduleSelect.val('').trigger('change.select2');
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

    $(function() {
      initSubmoduleFilterModal();
    });

    document.addEventListener('livewire:navigated', function() {
      initSubmoduleFilterModal();
    });

    function changeStatus(id) {
      url = `<?php echo e(route('admin.submodules.edit.status', ':id')); ?>`.replace(':id', id);
      changeStatusAjax(url, id);
    }

    function deleteRecord(id) {
      url = `<?php echo e(route('admin.submodules.delete', ':id')); ?>`.replace(':id', id);
      deleteAjax(url);
    }

    $("#deleteBtn").on("click", function() {
      deleteMultipleAjax(`<?php echo e(route('admin.submodules.delete.multiple')); ?>`);
    });
  </script>
<?php $__env->stopPush(); ?>
<?php /**PATH C:\xampp\htdocs\foodtruck\resources\views/livewire/system/sub-module-table.blade.php ENDPATH**/ ?>