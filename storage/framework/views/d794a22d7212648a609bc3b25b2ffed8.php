<div>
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
                'colName' => 'order_number',
                'displayName' => 'Order Number',
            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php echo $__env->make('livewire.includes.datatable-header-sort', [
                'colName' => 'order_status',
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
          <!--[if BLOCK]><![endif]--><?php if(count($orders) > 0): ?>
            <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <?php $hashedID = Hashids::encode($order->id); ?>
              <tr id="row_<?php echo e($hashedID); ?>">
                <td class=""><?php echo e($serialNumber++); ?></td>
                <td class="table-action">
                  <?php
                    $isEditable = $canEdit && $order->order_status != 0;
                  ?>
                  <div class="d-flex">
                    <a href="<?php echo e($isEditable ? route('admin.shipment-management.edit', $hashedID) : 'javascript:void(0);'); ?>"
                      class="action-icon text-info <?php echo e($isEditable ? '' : 'disabled-link'); ?>" title="Edit">
                      <i class="ri-pencil-line"></i>
                    </a>
                  </div>
                </td>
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
                <td class="updatedby">
                  <div class="thumb">
                    <span class="account-user-avatar">
                      <img src=<?php echo e(userImageById('user', $order->created_by)['thumbnail']); ?> alt="user-image"
                        width="32" class="rounded-circle">
                    </span>
                    <div class="inf">
                      <?php echo e($order->created_by ? userNameById('user', $order->created_by) : 'N/A'); ?>

                      <span><?php echo e(convertDateTimeHours($order->created_at)); ?></span>
                    </div>
                  </div>
                </td>
                <td class="updatedby">
                  <div class="thumb">
                    <span class="account-user-avatar">
                      <img src=<?php echo e(userImageById('admin', $order->updated_by)['thumbnail']); ?> alt="user-image"
                        width="32" class="rounded-circle">
                    </span>
                    <div class="inf">
                      <?php echo e($order->updated_by ? userNameById('admin', $order->updated_by) : 'N/A'); ?>

                      <span><?php echo e(convertDateTimeHours($order->updated_at)); ?></span>
                    </div>
                  </div>
                </td>
              </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
          <?php else: ?>
            <tr>
              <td colspan="6" class="table-empty-cell">
                <div class="table-empty-card">
                  <div class="table-empty-icon">
                    <i class="mdi mdi-truck-delivery-outline"></i>
                  </div>
                  <h6 class="table-empty-title">No Shipments Found</h6>
                  <p class="table-empty-desc">No shipment records match the current date range or search filter.</p>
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
        <?php echo e($orders->links('vendor.livewire.bootstrap')); ?>

      </div>
    </div>
  </div>
</div>

<?php $__env->startPush('component-scripts'); ?>
  <script>
    function changeStatus(id) {
      url = `<?php echo e(route('admin.orders.edit.status', ':id')); ?>`.replace(':id', id);
      changeStatusAjax(url, id);
    }

    function deleteRecord(id) {
      url = `<?php echo e(route('admin.orders.delete', ':id')); ?>`.replace(':id', id);
      deleteAjax(url);
    }

    $("#deleteBtn").on("click", function() {
      deleteMultipleAjax(`<?php echo e(route('admin.orders.delete.multiple')); ?>`);
    });
  </script>
<?php $__env->stopPush(); ?>
<?php /**PATH C:\xampp\htdocs\foodtruck\resources\views/livewire/order-manage/shipping-table.blade.php ENDPATH**/ ?>