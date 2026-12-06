<div>
  <div class="d-flex filter-small justify-content-end align-items-center mb-2">
    <div class="d-flex me-2">
      <div class="input-group input-group-text font-14 bg-white" id="reportrange" wire:ignore>
        <i class="mdi mdi-calendar-range font-14 d-flex me-2"></i>
        <span class=""></span>
      </div>
    </div>
    <?php echo $__env->make('livewire.includes.datatable-search', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

  </div>
  <?php echo $__env->make('livewire.includes.datatable-pagecount', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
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
            <td class="table-action ">
              <div class="d-flex">
                <a href="<?php echo e(route('admin.return-requests.edit', $hashedID)); ?>" class="action-icon text-info"
                  title="Edit">
                  <i class="ri-pencil-line"></i></a>
              </div>
            </td>
            <td class="nowrap">
              <?php echo e(convertDateTimeHours($return->requested_at)); ?>

            </td>
            <td class="nowrap"><?php echo e($return->type ? ucfirst($return->type) : 'N/A'); ?>

              <i class="ri-information-line ms-1" data-bs-toggle="tooltip" data-bs-placement="bottom"
                data-bs-title='<?php echo e(truncateNoWordBreak($return->reason ?? 'No Info', 250)); ?>'></i>
            </td>
            <td class="nowrap"><?php echo e($return->order->order_number); ?> </td>
            <td class="nowrap"><?php echo e($return->user->email); ?></td>
            <td class="">
              <span
                class="badge badge-<?php echo e($return->status === 'pending' ? 'warning' : ($return->status === 'approved' ? 'success' : 'danger')); ?>-lighten"
                title="<?php echo e($return->status); ?>" id="status_<?php echo e($hashedID); ?>"
                tabindex="0"><?php echo e(ucfirst($return->status)); ?></span>
            </td>
            <td class=" updatedby">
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
            <td colspan="10" class="">
              <div role="alert" class="alert alert-danger text-center text-danger">
                No Return Request Found
              </div>
            </td>
          </tr>
        <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
      </tbody>
    </table>
  </div>
  <?php echo e($orderReturn->links('vendor.livewire.bootstrap')); ?>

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