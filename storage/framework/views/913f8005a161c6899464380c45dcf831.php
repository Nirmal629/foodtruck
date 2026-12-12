<div>
  <div class="order-summary-table-wrap">
    <div class="table-responsive">
      <table class="table table-centered mb-0">
        <?php
          $canEdit = hasUserPermission('admin.pincode.edit');
          $canDelete = hasUserPermission('admin.pincode.delete');
        ?>
        <thead>
          <tr>
            <th class="sl-col">
              <div class="form-check">
                <input type="checkbox" class="form-check-input <?php echo e($canDelete ? '' : 'disabled-link'); ?>"
                  id="<?php echo e($canDelete ? 'maincheck' : ''); ?>" <?php echo e($canDelete ? '' : 'disabled'); ?>>
                <label class="form-check-label" for="<?php echo e($canDelete ? 'maincheck' : ''); ?>"></label>
              </div>
            </th>
            <th class="">Sl.</th>
            <th class="">Action</th>
            <?php echo $__env->make('livewire.includes.datatable-header-sort', [
                'colName' => 'code',
                'displayName' => 'Pincode',
            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php echo $__env->make('livewire.includes.datatable-header-sort', [
                'colName' => 'estimate_days',
                'displayName' => 'Estimate Days',
            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php echo $__env->make('livewire.includes.datatable-header-sort', [
                'colName' => 'status',
                'displayName' => 'Status',
            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php echo $__env->make('livewire.includes.datatable-header-sort', [
                'colName' => 'created_at',
                'displayName' => 'Added On',
            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
          </tr>
        </thead>
        <tbody>
          <!--[if BLOCK]><![endif]--><?php if(count($pincodes) > 0): ?>
            <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $pincodes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pincode): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <?php $hashedID = Hashids::encode($pincode->id); ?>
              <tr id="row_<?php echo e($hashedID); ?>" wire:key="pincode-row-<?php echo e($hashedID); ?>">
                <td>
                  <div class="form-check">
                    <input type="checkbox" class="form-check-input <?php echo e($canDelete ? 'pincode-row-check' : 'disabled-link'); ?>"
                      <?php echo $canDelete ? 'id="check_' . $hashedID . '"' : 'disabled'; ?>>
                    <label class="form-check-label" for="<?php echo e($canDelete ? 'check_' . $hashedID : ''); ?>"></label>
                  </div>
                </td>
                <td class=""><?php echo e($serialNumber++); ?></td>
                <td class="table-action">
                  <div class="d-flex">
                    <a href="<?php echo e($canEdit ? route('admin.pincode.edit', $hashedID) : 'javascript:void(0);'); ?>"
                      class="action-icon text-info <?php echo e($canEdit ? '' : 'disabled-link'); ?>" title="Edit">
                      <i class="ri-pencil-line"></i>
                    </a>
                    <a href="javascript:void(0);"
                      class="action-icon text-danger <?php echo e($canDelete ? '' : 'disabled-link'); ?>" title="Remove"
                      <?php echo $canDelete ? 'onclick="deleteRecord(\'' . $hashedID . '\')"' : ''; ?>>
                      <i class="ri-delete-bin-line"></i>
                    </a>
                  </div>
                </td>
                <td class="fw-semibold"><?php echo e($pincode->code); ?></td>
                <td class=""><?php echo e($pincode->estimate_days); ?></td>
                <td class="">
                  <div class="d-flex justify-content-start align-items-center">
                    <span class="badge badge-<?php echo e($pincode->status ? 'success' : 'danger'); ?>-lighten"
                      title="<?php echo e($pincode->status ? 'Active' : 'Inactive'); ?>" id="status_<?php echo e($hashedID); ?>"
                      <?php echo e($canEdit ? 'role=button tabindex=0 onclick=changeStatus("' . $hashedID . '")' : ''); ?>>
                      <?php echo e($pincode->status ? 'Active' : 'Inactive'); ?>

                    </span>
                  </div>
                </td>
                <td><?php echo e(convertDate($pincode->created_at)); ?></td>
              </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
          <?php else: ?>
            <tr>
              <td colspan="7" class="table-empty-cell">
                <div class="table-empty-card">
                  <div class="table-empty-icon">
                    <i class="mdi mdi-map-marker-radius-outline"></i>
                  </div>
                  <h6 class="table-empty-title">No Pincodes Found</h6>
                  <p class="table-empty-desc">No pincode records match the current date range or search filter.</p>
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
        <select class="form-select w-auto" wire:model.live="perPage">
          <option value="10">10</option>
          <option value="20">20</option>
          <option value="50">50</option>
          <option value="100">100</option>
        </select>
        <!--[if BLOCK]><![endif]--><?php if($canDelete): ?>
          <button type="button" id="deleteBtn" class="btn btn-sm btn-danger ms-2" style="display: none;">Delete</button>
          <button type="button" id="deleteAllBtn" class="btn btn-sm btn-danger ms-2" style="display: none;">Delete All</button>
        <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
      </div>
      <div class="table-footer-pagination">
        <?php echo e($pincodes->links('vendor.livewire.bootstrap')); ?>

      </div>
    </div>
  </div>
</div>

<?php $__env->startPush('component-scripts'); ?>
  <script>
    const pincodeStatusUrlTemplate = `<?php echo e(rtrim(request()->getBaseUrl(), '/') . route('admin.pincode.edit.status', ':id', false)); ?>`;
    const pincodeDeleteUrlTemplate = `<?php echo e(rtrim(request()->getBaseUrl(), '/') . route('admin.pincode.delete', ':id', false)); ?>`;
    const pincodeMultiDeleteUrl = `<?php echo e(rtrim(request()->getBaseUrl(), '/') . route('admin.pincode.delete.multiple', [], false)); ?>`;

    function changeStatus(id) {
      changeStatusAjax(pincodeStatusUrlTemplate.replace(':id', id), id);
    }

    function deleteRecord(id) {
      deleteAjax(pincodeDeleteUrlTemplate.replace(':id', id));
    }

    function syncPincodeCheckboxes(fromHeader = false) {
      const $rows = $('tbody .pincode-row-check');
      const checkedCount = $rows.filter(':checked').length;

      if (!fromHeader) {
        $('#maincheck').prop('checked', false);
      }

      const headerDeleteAllActive = fromHeader && $('#maincheck').is(':checked') && $rows.length > 0;
      $('#deleteAllBtn').toggle(headerDeleteAllActive);
      $('#deleteBtn').toggle(!headerDeleteAllActive && checkedCount > 0);
    }

    window.clearCheckbox = function() {
      $('#maincheck').prop('checked', false);
      $('tbody .pincode-row-check').prop('checked', false);
      $('#deleteBtn').hide();
      $('#deleteAllBtn').hide();
    };

    $(function() {
      $('#maincheck').off('change');
      $('#deleteBtn').off('click');
      $('tbody .form-check-input[id]').off('change');
    });

    $(document)
      .off('change.pincodeBulk', '#maincheck')
      .on('change.pincodeBulk', '#maincheck', function() {
        const $rows = $('tbody .pincode-row-check');
        if ($rows.length > 0) {
          $rows.prop('checked', this.checked);
        } else {
          $(this).prop('checked', false);
        }
        syncPincodeCheckboxes(true);
      })
      .off('change.pincodeBulk', 'tbody .pincode-row-check')
      .on('change.pincodeBulk', 'tbody .pincode-row-check', function() {
        syncPincodeCheckboxes(false);
      })
      .off('click.pincodeBulk', '#deleteBtn')
      .on('click.pincodeBulk', '#deleteBtn', function() {
        if ($('tbody .pincode-row-check:checked').length === 0) return;
        deleteMultipleAjax(pincodeMultiDeleteUrl);
      })
      .off('click.pincodeBulk', '#deleteAllBtn')
      .on('click.pincodeBulk', '#deleteAllBtn', function() {
        swalConfirm(
          "Delete all pincodes?",
          "This will permanently delete all pincode records from the table and database. You won't be able to revert this!"
        ).then(async (result) => {
          if (result.isConfirmed) {
            const response = await ajaxPostCall(pincodeMultiDeleteUrl, { delete_all: 1 });
            if (response && response.success) {
              swalNotify("Success!", response.message, "success");
              clearCheckbox();
              Livewire.dispatch("refreshComponent");
            } else if (response) {
              swalNotify("Oops!", response.message, "error");
            }
          }
        });
      });

    document.addEventListener('livewire:init', () => {
      if (window.Livewire && typeof Livewire.hook === 'function') {
        Livewire.hook('commit', ({ succeed }) => {
          succeed(() => {
            requestAnimationFrame(clearCheckbox);
          });
        });
      }
    });
  </script>
<?php $__env->stopPush(); ?>
<?php /**PATH C:\xampp\htdocs\foodtruck\resources\views/livewire/order-manage/pincode-table.blade.php ENDPATH**/ ?>