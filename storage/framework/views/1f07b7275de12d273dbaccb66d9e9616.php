<div>
  <div class="order-summary-table-wrap">
    <div class="table-responsive">
      <table class="table table-centered mb-0">
        <?php
          $canEdit = hasUserPermission('admin.home-menus.edit');
          $canDelete = hasUserPermission('admin.home-menus.delete');
        ?>
        <thead>
          <tr>
            <th>Sl.</th>
            <th>Action</th>
            <th>Dish Image</th>
            <?php echo $__env->make('livewire.includes.datatable-header-sort', [
                'colName' => 'name',
                'displayName' => 'Dish Name',
            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php echo $__env->make('livewire.includes.datatable-header-sort', [
                'colName' => 'price',
                'displayName' => 'Price',
            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php echo $__env->make('livewire.includes.datatable-header-sort', [
                'colName' => 'sort_order',
                'displayName' => 'Order',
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
          <!--[if BLOCK]><![endif]--><?php if($menuItems->count() > 0): ?>
            <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $menuItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <?php $hashedID = Hashids::encode($item->id); ?>
              <tr id="row_<?php echo e($hashedID); ?>">
                <td><?php echo e($serialNumber++); ?></td>
                <td class="table-action">
                  <div class="d-flex">
                    <a href="<?php echo e($canEdit ? route('admin.home-menus.edit', $hashedID) : 'javascript:void(0);'); ?>"
                      class="action-icon text-info <?php echo e($canEdit ? '' : 'disabled-link'); ?>" title="Edit">
                      <i class="ri-pencil-line"></i>
                    </a>
                    <a href="javascript:void(0);" class="action-icon text-danger <?php echo e($canDelete ? '' : 'disabled-link'); ?>"
                      title="Delete" onclick="<?php echo e($canDelete ? 'deleteRecord(' . json_encode($hashedID) . ')' : ''); ?>">
                      <i class="ri-delete-bin-line"></i>
                    </a>
                  </div>
                </td>
                <td>
                  <img
                    src="<?php echo e($item->thumbnail_url); ?>"
                    alt="<?php echo e($item->name); ?>"
                    style="width: 52px; height: 52px; object-fit: cover; border-radius: 50%; border: 2px solid #f1f5f9;"
                  />
                </td>
                <td class="fw-semibold"><?php echo e($item->name); ?></td>
                <td class="fw-bold text-dark"><?php echo e($item->formatPrice()); ?></td>
                <td><?php echo e($item->sort_order); ?></td>
                <td>
                  <div class="d-flex justify-content-start align-items-center">
                    <span
                      class="badge badge-<?php echo e($item->status ? 'success' : 'danger'); ?>-lighten"
                      title="<?php echo e($item->status ? 'Active' : 'Inactive'); ?>"
                      id="status_<?php echo e($hashedID); ?>"
                      <?php if($canEdit): ?>
                        role="button"
                        tabindex="0"
                        onclick="changeStatus('<?php echo e($hashedID); ?>')"
                      <?php endif; ?>
                    >
                      <?php echo e($item->status ? 'Active' : 'Inactive'); ?>

                    </span>
                  </div>
                </td>
                <td class="updatedby">
                  <div class="thumb">
                    <span class="account-user-avatar">
                      <img src="<?php echo e(userImageById('admin', $item->created_by)['thumbnail']); ?>" alt="user-image"
                        width="32" class="rounded-circle">
                    </span>
                    <div class="inf">
                      <?php echo e($item->created_by ? userNameById('admin', $item->created_by) : 'System'); ?>

                      <span><?php echo e(convertDateTimeHours($item->created_at)); ?></span>
                    </div>
                  </div>
                </td>
                <td class="updatedby">
                  <div class="thumb">
                    <span class="account-user-avatar">
                      <img src="<?php echo e(userImageById('admin', $item->updated_by)['thumbnail']); ?>" alt="user-image"
                        width="32" class="rounded-circle">
                    </span>
                    <div class="inf">
                      <?php echo e($item->updated_by ? userNameById('admin', $item->updated_by) : 'System'); ?>

                      <span><?php echo e(convertDateTimeHours($item->updated_at)); ?></span>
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
                    <i class="mdi mdi-silverware-fork-knife"></i>
                  </div>
                  <h6 class="table-empty-title">No Home Menu Items Found</h6>
                  <p class="table-empty-desc">No home menu records match the current date range or search filter.</p>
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
      </div>
      <div class="table-footer-pagination">
        <?php echo e($menuItems->links('vendor.livewire.bootstrap')); ?>

      </div>
    </div>
  </div>
</div>

<?php $__env->startPush('component-scripts'); ?>
  <script>
    function changeStatus(id) {
      const url = `<?php echo e(route('admin.home-menus.edit.status', ':id')); ?>`.replace(':id', id);
      changeStatusAjax(url, id);
    }

    function deleteRecord(id) {
      const url = `<?php echo e(route('admin.home-menus.delete', ':id')); ?>`.replace(':id', id);
      deleteAjax(url);
    }
  </script>
<?php $__env->stopPush(); ?>
<?php /**PATH C:\xampp\htdocs\foodtruck\resources\views/livewire/content-manage/home-menu-table.blade.php ENDPATH**/ ?>