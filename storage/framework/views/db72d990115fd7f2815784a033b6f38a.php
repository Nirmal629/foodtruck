

<div>
  <div class="order-summary-table-wrap">
    <div class="table-responsive">
      <table class="table table-centered mb-0">
        <thead>
          <tr>
            <th>Sl.</th>
            <th>Category</th>
            <th>Variant Name</th>

            <?php echo $__env->make('livewire.includes.datatable-header-sort', [
                'colName' => 'sku',
                'displayName' => 'SKU',
            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

            <?php echo $__env->make('livewire.includes.datatable-header-sort', [
                'colName' => 'order_count',
                'displayName' => 'Orders',
            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

            <?php echo $__env->make('livewire.includes.datatable-header-sort', [
                'colName' => 'total_sales',
                'displayName' => 'Revenue',
            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
          </tr>
        </thead>

        <tbody>
          <!--[if BLOCK]><![endif]--><?php if(count($products) > 0): ?>
            <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <?php
                $variant = $product->variant;
                if (!$variant) {
                    continue;
                }

                $mainProduct = $variant->product ?? null;
                $hashedID = Hashids::encode($variant->id);
              ?>

              <tr id="row_<?php echo e($hashedID); ?>">
                <td><?php echo e($serialNumber++); ?></td>
                <td><?php echo e($mainProduct?->category?->title ?? 'N/A'); ?></td>
                <td><?php echo e($variant->name); ?></td>
                <td><?php echo e($variant->sku); ?></td>
                <td><?php echo e($product->order_count); ?></td>
                <td><?php echo e(displayPrice($product->total_sales)); ?></td>
              </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
          <?php else: ?>
            <tr>
              <td colspan="6" class="table-empty-cell">
                <div class="table-empty-card">
                  <div class="table-empty-icon">
                    <i class="mdi mdi-food-outline"></i>
                  </div>
                  <h6 class="table-empty-title">No Products Found</h6>
                  <p class="table-empty-desc">No product performance records match the current date range or search filter.</p>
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
        <?php echo e($products->links('vendor.livewire.bootstrap')); ?>

      </div>
    </div>
  </div>
</div>
<?php /**PATH C:\xampp\htdocs\foodtruck\resources\views/livewire/reports/product-performance-table.blade.php ENDPATH**/ ?>