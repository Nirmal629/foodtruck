<div>
  <div class="permission-caution-banner" role="alert">
    <span class="permission-caution-icon" aria-hidden="true">
      <i class="ri-alert-line"></i>
    </span>
    <p class="permission-caution-text mb-0">
      Modifying any <span class="fw-semibold text-decoration-underline">Permission Slug</span> will affect system. Proceed with caution
    </p>
  </div>

  <div class="order-summary-table-wrap">
    <div class="table-responsive">
      <table class="table table-centered mb-0">
        <thead>
          <tr>
            <th class="sl-col">
              <div class="form-check">
                <input type="checkbox" class="form-check-input <?php echo e($checkBoxFlag ? '' : 'disabled-link'); ?>"
                  id="<?php echo e($checkBoxFlag ? 'maincheck' : ''); ?>">
                <label class="form-check-label" for="customCheck1"></label>
              </div>
            </th>
            <th class="">Sl.</th>
            <th class="">Action</th>
            <?php echo $__env->make('livewire.includes.datatable-header-sort', [
                'colName' => 'name',
                'displayName' => 'Name',
            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

            <?php echo $__env->make('livewire.includes.datatable-header-sort', [
                'colName' => 'slug',
                'displayName' => 'Slug',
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
          <!--[if BLOCK]><![endif]--><?php if(count($permissions) > 0): ?>
            <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $permissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $permission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <?php
                $hashedID = Hashids::encode($permission->id);
                $canDelete = !in_array($permission->slug, $defaultSlugs);
                $canEdit = !in_array($permission->slug, $defaultSlugs);
              ?>
              <tr id="row_<?php echo e($hashedID); ?>">
                <td>
                  <input type="checkbox" class="form-check-input <?php echo e($canDelete ? '' : 'disabled-link'); ?>"
                    <?php echo $canDelete ? 'id="check_' . $hashedID . '"' : ''; ?>>
                  <label class="form-check-label"></label>
                </td>
                <td class=""><?php echo e($serialNumber++); ?></td>
                <td class="table-action ">
                  <div class="d-flex">
                    <a href="<?php echo e($canEdit ? route('admin.permissions.edit', $hashedID) : 'javascript:void(0);'); ?>"
                      class="action-icon text-info <?php echo e($canEdit ? '' : 'disabled-link'); ?>" title="Edit">
                      <i class="ri-pencil-line"></i>
                    </a>
                    <a href="javascript:void(0);" class="action-icon text-danger <?php echo e($canDelete ? '' : 'disabled-link'); ?>"
                      title="Remove" onclick="<?php echo e($canDelete ? 'deleteRecord(' . json_encode($hashedID) . ')' : ''); ?>">
                      <i class="ri-delete-bin-line"></i>
                    </a>
                  </div>
                </td>
                <td class=""> <?php echo e($permission->name); ?> </td>

                <td class=""><?php echo e($permission->slug); ?></td>
                <td class="">
                  <span class="badge badge-<?php echo e($permission->status ? 'success' : 'danger'); ?>-lighten"
                    title="<?php echo e($permission->status ? 'Active' : 'Inactive'); ?>" id="status_<?php echo e($hashedID); ?>"
                    role="button" tabindex="0" onclick="changeStatus('<?php echo e($hashedID); ?>')">
                    <?php echo e($permission->status ? 'Active' : 'Inactive'); ?>

                  </span>
                </td>
                <td class=" updatedby">
                  <div class="thumb">
                    <span class="account-user-avatar">
                      <img src=<?php echo e(userImageById('admin', $permission->created_by)['thumbnail']); ?> alt="user-image"
                        width="32" class="rounded-circle">
                    </span>
                    <div class="inf">
                      <?php echo e($permission->created_by ? userNameById('admin', $permission->created_by) : 'N/A'); ?>

                      <span><?php echo e(convertDateTimeHours($permission->created_at)); ?></span>
                    </div>
                  </div>
                </td>
                <td class=" updatedby">
                  <div class="thumb">
                    <span class="account-user-avatar">
                      <img src=<?php echo e(userImageById('admin', $permission->updated_by)['thumbnail']); ?> alt="user-image"
                        width="32" class="rounded-circle">
                    </span>
                    <div class="inf">
                      <?php echo e($permission->updated_by ? userNameById('admin', $permission->updated_by) : 'N/A'); ?>

                      <span><?php echo e(convertDateTimeHours($permission->updated_at)); ?></span>
                    </div>
                  </div>
                </td>

              </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
          <?php else: ?>
            <tr>
              <td colspan="8" class="table-empty-cell">
                <div class="table-empty-card">
                  <div class="table-empty-icon">
                    <i class="mdi mdi-shield-key-outline"></i>
                  </div>
                  <h6 class="table-empty-title">No Permissions Found</h6>
                  <p class="table-empty-desc">No permission records match the current date range or search filter.</p>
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
        <?php echo e($permissions->links('vendor.livewire.bootstrap')); ?>

      </div>
    </div>
  </div>
</div>

<?php $__env->startPush('component-scripts'); ?>
  <script>
    function changeStatus(id) {
      url = `<?php echo e(route('admin.permissions.edit.status', ':id')); ?>`.replace(':id', id);
      changeStatusAjax(url, id);
    }

    function deleteRecord(id) {
      url = `<?php echo e(route('admin.permissions.delete', ':id')); ?>`.replace(':id', id);
      deleteAjax(url);
    }

    $("#deleteBtn").on("click", function() {
      deleteMultipleAjax(`<?php echo e(route('admin.permissions.delete.multiple')); ?>`);
    });
  </script>
<?php $__env->stopPush(); ?>
<?php /**PATH C:\xampp\htdocs\foodtruck\resources\views/livewire/system/permission-table.blade.php ENDPATH**/ ?>