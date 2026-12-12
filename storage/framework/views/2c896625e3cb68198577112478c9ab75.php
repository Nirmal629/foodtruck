<div>
  <!--[if BLOCK]><![endif]--><?php if($showInnerToolbar): ?>
    <div class="d-flex filter-small justify-content-end align-items-center mb-2">
      <div class="d-flex me-2">
        <div class="input-group input-group-text font-14 bg-white" id="reportrange" wire:ignore>
          <i class="mdi mdi-calendar-range font-14 d-flex me-2"></i>
          <span class=""></span>
        </div>
      </div>

      <?php echo $__env->make('livewire.includes.datatable-search', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </div>
  <?php endif; ?><!--[if ENDBLOCK]><![endif]-->

  <div class="order-summary-table-wrap">
    <div class="table-responsive">
      <table class="table table-centered mb-0">
        <?php
          $canEdit = hasUserPermission('admin.inventory.edit');
        ?>
        <thead>
          <tr>
            <th class="">Sl.</th>
            <th class="">Action</th>
            <?php echo $__env->make('livewire.includes.datatable-header-sort', [
                'colName' => 'product_id',
                'displayName' => 'Product Name',
            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php echo $__env->make('livewire.includes.datatable-header-sort', [
                'colName' => 'product_variant_id',
                'displayName' => 'Product variant SKU',
            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php echo $__env->make('livewire.includes.datatable-header-sort', [
                'colName' => 'quantity',
                'displayName' => 'Stock',
            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php echo $__env->make('livewire.includes.datatable-header-sort', [
                'colName' => 'threshold',
                'displayName' => 'Threshold',
            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php echo $__env->make('livewire.includes.datatable-header-sort', [
                'colName' => 'max_selling_quantity',
                'displayName' => 'Max Selling Quantity',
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
          <!--[if BLOCK]><![endif]--><?php if(count($inventories) > 0): ?>
            <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $inventories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $inventory): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <?php $hashedID = Hashids::encode($inventory->id); ?>
              <tr id="row_<?php echo e($hashedID); ?>">
                <td class=""><?php echo e($serialNumber++); ?></td>
                <td class="table-action">
                  <div class="d-flex">
                    <a href="<?php echo e($canEdit ? route('admin.inventory.edit', $hashedID) : 'javascript:void(0);'); ?>"
                      class="action-icon text-info <?php echo e($canEdit ? '' : 'disabled-link'); ?>" title="Edit">
                      <i class="ri-pencil-line"></i>
                    </a>
                  </div>
                </td>
                <td>
                  <?php echo e($inventory->product_id ? ($inventory->product?->name ?? 'N/A') : 'N/A'); ?>

                </td>
                <td>
                  <?php echo e($inventory->product_variant_id ? ($inventory->variant?->sku ?? 'N/A') : 'N/A'); ?>

                </td>
                <td class=""><?php echo e($inventory->quantity ?? 'N/A'); ?></td>
                <td class=""><?php echo e($inventory->threshold ?? 'N/A'); ?></td>
                <td class=""><?php echo e($inventory->max_selling_quantity ?? 'N/A'); ?></td>
                <td class="updatedby">
                  <div class="thumb">
                    <span class="account-user-avatar">
                      <img src=<?php echo e(userImageById('admin', $inventory->created_by)['thumbnail']); ?> alt="user-image"
                        width="32" class="rounded-circle">
                    </span>
                    <div class="inf">
                      <?php echo e($inventory->created_by ? userNameById('admin', $inventory->created_by) : 'N/A'); ?>

                      <span><?php echo e(convertDateTimeHours($inventory->created_at)); ?></span>
                    </div>
                  </div>
                </td>
                <td class="updatedby">
                  <div class="thumb">
                    <span class="account-user-avatar">
                      <img src=<?php echo e(userImageById('admin', $inventory->updated_by)['thumbnail']); ?> alt="user-image"
                        width="32" class="rounded-circle">
                    </span>
                    <div class="inf">
                      <?php echo e($inventory->updated_by ? userNameById('admin', $inventory->updated_by) : 'N/A'); ?>

                      <span><?php echo e(convertDateTimeHours($inventory->updated_at)); ?></span>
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
                    <i class="mdi mdi-package-variant"></i>
                  </div>
                  <h6 class="table-empty-title">No Inventories Found</h6>
                  <p class="table-empty-desc">No inventory records match the current date range or search filter.</p>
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
        <?php echo e($inventories->links('vendor.livewire.bootstrap')); ?>

      </div>
    </div>
  </div>
</div>

<?php $__env->startPush('component-scripts'); ?>
<?php $__env->stopPush(); ?>
<?php /**PATH C:\xampp\htdocs\foodtruck\resources\views/livewire/inventory-manage/inventories-table.blade.php ENDPATH**/ ?>