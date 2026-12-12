<div>
  <div class="order-summary-table-wrap">
    <div class="table-responsive">
      <table class="table table-centered mb-0">
        <?php
          $canEdit = hasUserPermission('admin.coupons.edit');
          $canDelete = hasUserPermission('admin.coupons.delete');
        ?>
        <thead>
          <tr>
            <th class="sl-col">
              <div class="form-check">
                <input type="checkbox" class="form-check-input <?php echo e($canDelete ? '' : 'disabled-link'); ?>"
                  id="<?php echo e($canDelete ? 'maincheck' : ''); ?>">
                <label class="form-check-label" for="customCheck1"></label>
              </div>
            </th>
            <th>Sl.</th>
            <th>Action</th>
            <?php echo $__env->make('livewire.includes.datatable-header-sort', [
                'colName' => 'code',
                'displayName' => 'Coupon Code',
            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php echo $__env->make('livewire.includes.datatable-header-sort', [
                'colName' => 'type',
                'displayName' => 'Type',
            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php echo $__env->make('livewire.includes.datatable-header-sort', [
                'colName' => 'discount_amount',
                'displayName' => 'Discount Amount',
            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php echo $__env->make('livewire.includes.datatable-header-sort', [
                'colName' => 'min_order_value',
                'displayName' => 'Min Order Value',
            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php echo $__env->make('livewire.includes.datatable-header-sort', [
                'colName' => 'max_uses',
                'displayName' => 'Max Uses',
            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php echo $__env->make('livewire.includes.datatable-header-sort', [
                'colName' => 'per_user_limit',
                'displayName' => 'Per User Limit',
            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php echo $__env->make('livewire.includes.datatable-header-sort', [
                'colName' => 'valid_from',
                'displayName' => 'Validity',
            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php echo $__env->make('livewire.includes.datatable-header-sort', [
                'colName' => 'is_active',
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
          <!--[if BLOCK]><![endif]--><?php if($coupons->count() > 0): ?>
            <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $coupons; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $coupon): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <?php $hashedID = Hashids::encode($coupon->id); ?>
              <tr id="row_<?php echo e($hashedID); ?>">
                <td>
                  <div class="form-check">
                    <input type="checkbox" class="form-check-input <?php echo e($canDelete ? '' : 'disabled-link'); ?>"
                      <?php echo $canDelete ? 'id="check_' . $hashedID . '"' : ''; ?>>
                  </div>
                </td>
                <td><?php echo e($serialNumber++); ?></td>
                <td class="table-action">
                  <div class="d-flex">
                    <a href="<?php echo e($canEdit ? route('admin.coupons.edit', $hashedID) : 'javascript:void(0);'); ?>"
                      class="action-icon text-info <?php echo e($canEdit ? '' : 'disabled-link'); ?>" title="Edit">
                      <i class="ri-pencil-line"></i>
                    </a>
                    <a href="javascript:void(0);" class="action-icon text-danger <?php echo e($canDelete ? '' : 'disabled-link'); ?>"
                      title="Remove" onclick="<?php echo e($canDelete ? 'deleteRecord(' . json_encode($hashedID) . ')' : ''); ?>">
                      <i class="ri-delete-bin-line"></i>
                    </a>
                  </div>
                </td>
                <td><?php echo e($coupon->code); ?></td>
                <td><?php echo e(ucfirst($coupon->type)); ?></td>
                <td>
                  <?php echo e($coupon->type == 'Percentage' ? $coupon->discount_amount . '%' : formatPrice($coupon->discount_amount)); ?><br />
                  <?php echo e($coupon->type == 'Percentage' && $coupon->max_discount ? 'Max Discount : ' . formatPrice($coupon->max_discount) : ''); ?>

                </td>
                <td><?php echo e($coupon->min_order_value != 0 ? formatPrice($coupon->min_order_value) : 'N/A'); ?></td>
                <td><?php echo e($coupon->max_uses ? $coupon->max_uses : 'N/A'); ?></td>
                <td><?php echo e($coupon->per_user_limit ? $coupon->per_user_limit : 'N/A'); ?></td>
                <td class="nowrap"><?php echo e($coupon->valid_from); ?> - <?php echo e($coupon->valid_to); ?></td>
                <td>
                  <span class="badge badge-<?php echo e($coupon->is_active ? 'success' : 'danger'); ?>-lighten"
                    title="<?php echo e($coupon->is_active ? 'Active' : 'Inactive'); ?>" id="status_<?php echo e($hashedID); ?>"
                    <?php echo e($canEdit ? 'role=button tabindex=0 onclick=changeStatus("' . $hashedID . '")' : ''); ?>>
                    <?php echo e($coupon->is_active ? 'Active' : 'Inactive'); ?>

                  </span>
                </td>
                <td class="updatedby">
                  <div class="thumb">
                    <span class="account-user-avatar">
                      <img src="<?php echo e(userImageById('admin', $coupon->created_by)['thumbnail']); ?>" alt="user-image"
                        width="32" class="rounded-circle">
                    </span>
                    <div class="inf">
                      <?php echo e(userNameById('admin', $coupon->created_by) ?? 'N/A'); ?>

                      <span><?php echo e(convertDateTimeHours($coupon->created_at)); ?></span>
                    </div>
                  </div>
                </td>
                <td class="updatedby">
                  <div class="thumb">
                    <span class="account-user-avatar">
                      <img src="<?php echo e(userImageById('admin', $coupon->updated_by)['thumbnail']); ?>" alt="user-image"
                        width="32" class="rounded-circle">
                    </span>
                    <div class="inf">
                      <?php echo e(userNameById('admin', $coupon->updated_by) ?? 'N/A'); ?>

                      <span><?php echo e(convertDateTimeHours($coupon->updated_at)); ?></span>
                    </div>
                  </div>
                </td>
              </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
          <?php else: ?>
            <tr>
              <td colspan="13" class="table-empty-cell">
                <div class="table-empty-card">
                  <div class="table-empty-icon">
                    <i class="mdi mdi-ticket-percent-outline"></i>
                  </div>
                  <h6 class="table-empty-title">No Coupons Found</h6>
                  <p class="table-empty-desc">No coupon records match the current date range or search filter.</p>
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
        <?php echo e($coupons->links('vendor.livewire.bootstrap')); ?>

      </div>
    </div>
  </div>
</div>

<?php $__env->startPush('component-scripts'); ?>
  <script>
    function changeStatus(id) {
      let url = `<?php echo e(route('admin.coupons.edit.status', ':id')); ?>`.replace(':id', id);
      changeStatusAjax(url, id);
    }

    function deleteRecord(id) {
      let url = `<?php echo e(route('admin.coupons.delete', ':id')); ?>`.replace(':id', id);
      deleteAjax(url);
    }

    $("#deleteBtn").on("click", function() {
      deleteMultipleAjax(`<?php echo e(route('admin.coupons.delete.multiple')); ?>`);
    });
  </script>
<?php $__env->stopPush(); ?>
<?php /**PATH C:\xampp\htdocs\foodtruck\resources\views/livewire/promotions/coupon-table.blade.php ENDPATH**/ ?>