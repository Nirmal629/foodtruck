<div>
  <div class="order-summary-table-wrap">
    <div class="table-responsive">
      <table class="table table-centered mb-0">
        <thead>
          <tr>
            <th class="">Sl.</th>
            <?php echo $__env->make('livewire.includes.datatable-header-sort', [
                'colName' => 'userDetails->first_name',
                'displayName' => 'Customer Name',
            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php echo $__env->make('livewire.includes.datatable-header-sort', [
                'colName' => 'userDetails->email',
                'displayName' => 'Email',
            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <th class="">Product</th>
            <th class="">Quantity</th>
            <?php echo $__env->make('livewire.includes.datatable-header-sort', [
                'colName' => 'created_at',
                'displayName' => 'Added On',
            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
          </tr>
        </thead>
        <tbody>
          <!--[if BLOCK]><![endif]--><?php if(count($carts) > 0): ?>
            <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $carts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cart): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <?php
                $hashedID = Hashids::encode($cart->id);
                $cartImg = $cart->productVariant?->images?->first()?->gallery?->file_name ?? null;
                $thumbUrl = $cartImg
                  ? asset('public/uploads/media/products/images/' . $cartImg)
                  : asset('public/backend/assetss/images/products/product_thumb.jpg');
              ?>
              <tr id="row_<?php echo e($hashedID); ?>">
                <td class=""><?php echo e($serialNumber++); ?></td>
                <td class=""><?php echo e(userNameById('', $cart->user_id)); ?></td>
                <td class="nowrap">
                  <div class="d-flex justify-content-start align-items-center">
                    <?php echo e(userDetailById('', $cart->user_id)?->email ?? 'N/A'); ?>

                  </div>
                </td>
                <td class="nowrap">
                  <div class="d-flex align-items-center gap-2">
                    <div class="flex-shrink-0">
                      <img src="<?php echo e($thumbUrl); ?>" alt="<?php echo e($cart->productVariant->name ?? ''); ?>"
                        style="width: 52px; height: 52px; object-fit: cover; border-radius: 10px; border: 1px solid #e2e8f0;">
                    </div>
                    <div class="fw-semibold">
                      <?php echo e($cart->productVariant->name ?? 'N/A'); ?>

                    </div>
                  </div>
                </td>
                <td><?php echo e($cart->quantity ?? 0); ?></td>
                <td><?php echo e(convertDate($cart->updated_at)); ?></td>
              </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
          <?php else: ?>
            <tr>
              <td colspan="6" class="table-empty-cell">
                <div class="table-empty-card">
                  <div class="table-empty-icon">
                    <i class="mdi mdi-cart-outline"></i>
                  </div>
                  <h6 class="table-empty-title">No Cart Items Found</h6>
                  <p class="table-empty-desc">No cart records match the current date range or search filter.</p>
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
        <?php echo e($carts->links('vendor.livewire.bootstrap')); ?>

      </div>
    </div>
  </div>
</div>

<?php $__env->startPush('component-scripts'); ?>
  <script>
    $(document).ready(function() {

      $('#customer_list').select2({
        placeholder: 'Filter by Customer',
        allowClear: true,
      });


      $('#customer_list').on('change', function() {
        var userId = $(this).val();
        Livewire.dispatch('moduleChangedComponent', [userId]);
      });
    })
  </script>
<?php $__env->stopPush(); ?>
<?php /**PATH C:\xampp\htdocs\foodtruck\resources\views/livewire/order-manage/cart-table.blade.php ENDPATH**/ ?>