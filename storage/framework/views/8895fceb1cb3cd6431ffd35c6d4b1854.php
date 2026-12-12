<div>
  <div class="order-summary-table-wrap">
    <div class="table-responsive">
      <table class="table table-centered mb-0">
        <thead>
          <tr>
            <th class="">Sl.</th>
            <th class="">Action</th>
            <?php echo $__env->make('livewire.includes.datatable-header-sort', [
                'colName' => 'requested_at',
                'displayName' => 'Requested At',
            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php echo $__env->make('livewire.includes.datatable-header-sort', [
                'colName' => 'type',
                'displayName' => 'Request Type',
            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php echo $__env->make('livewire.includes.datatable-header-sort', [
                'colName' => 'order_id',
                'displayName' => 'Order Number',
            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php echo $__env->make('livewire.includes.datatable-header-sort', [
                'colName' => 'user_id',
                'displayName' => 'Customer Email',
            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php echo $__env->make('livewire.includes.datatable-header-sort', [
                'colName' => 'status',
                'displayName' => 'Status',
            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php echo $__env->make('livewire.includes.datatable-header-sort', [
                'colName' => 'reviewd_by',
                'displayName' => 'Reviewed By',
            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
          </tr>
        </thead>
        <tbody>
          <!--[if BLOCK]><![endif]--><?php $__empty_1 = true; $__currentLoopData = $orderReturn; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $return): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <?php $hashedID = Hashids::encode($return->id); ?>
            <tr id="row_<?php echo e($hashedID); ?>">
              <td class=""><?php echo e($serialNumber++); ?></td>
              <td class="table-action">
                <div class="d-flex">
                  <a href="<?php echo e(route('admin.return-requests.edit', $hashedID)); ?>" class="action-icon text-info"
                    title="Edit">
                    <i class="ri-pencil-line"></i>
                  </a>
                </div>
              </td>
              <td class="nowrap">
                <?php echo e(convertDateTimeHours($return->requested_at)); ?>

              </td>
              <td class="nowrap"><?php echo e($return->type ? ucfirst($return->type) : 'N/A'); ?>

                <i class="ri-information-line ms-1" data-bs-toggle="tooltip" data-bs-placement="bottom"
                  data-bs-title='<?php echo e(truncateNoWordBreak($return->reason ?? 'No Info', 250)); ?>'></i>
              </td>
              <td class="nowrap"><?php echo e($return->order?->order_number ?? 'N/A'); ?></td>
              <td class="nowrap"><?php echo e($return->user?->email ?? 'N/A'); ?></td>
              <td class="">
                <span
                  class="badge badge-<?php echo e($return->status === 'pending' ? 'warning' : ($return->status === 'approved' ? 'success' : 'danger')); ?>-lighten"
                  title="<?php echo e($return->status); ?>" id="status_<?php echo e($hashedID); ?>"
                  tabindex="0"><?php echo e(ucfirst($return->status)); ?></span>
              </td>
              <td class="updatedby">
                <div class="thumb">
                  <span class="account-user-avatar">
                    <img src=<?php echo e(userImageById('admin', $return->reviewed_by)['thumbnail']); ?> alt="user-image"
                      width="32" class="rounded-circle">
                  </span>
                  <div class="inf">
                    <?php echo e($return->reviewed_by ? userNameById('admin', $return->reviewed_by) : 'N/A'); ?>

                    <span><?php echo e(convertDateTimeHours($return->reviewed_at)); ?></span>
                  </div>
                </div>
              </td>
            </tr>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
              <td colspan="8" class="table-empty-cell">
                <div class="table-empty-card">
                  <div class="table-empty-icon">
                    <i class="mdi mdi-keyboard-return"></i>
                  </div>
                  <h6 class="table-empty-title">No Return Requests Found</h6>
                  <p class="table-empty-desc">No return request records match the current date range or search filter.</p>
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
        <?php echo e($orderReturn->links('vendor.livewire.bootstrap')); ?>

      </div>
    </div>
  </div>
</div>

<?php $__env->startPush('component-scripts'); ?>
  <script>
    function changeStatus(id) {
      url = `<?php echo e(route('admin.currencies.edit.status', ':id')); ?>`.replace(':id', id);
      changeStatusAjax(url, id);
    }

    function deleteRecord(id) {
      url = `<?php echo e(route('admin.currencies.delete', ':id')); ?>`.replace(':id', id);
      deleteAjax(url);
    }

    $("#deleteBtn").on("click", function() {
      deleteMultipleAjax(`<?php echo e(route('admin.currencies.delete.multiple')); ?>`);
    });
  </script>
<?php $__env->stopPush(); ?>
<?php /**PATH C:\xampp\htdocs\foodtruck\resources\views/livewire/order-manage/return-request-table.blade.php ENDPATH**/ ?>