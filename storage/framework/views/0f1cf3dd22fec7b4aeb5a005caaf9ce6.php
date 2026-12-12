<div>
  <div class="order-summary-table-wrap">
    <div class="table-responsive">
      <table class="table table-centered mb-0">
        <?php
          $canEdit = hasUserPermission('admin.products.edit');
          $canDelete = hasUserPermission('admin.products.delete');
        ?>
        <thead>
          <tr>
            <th class="">Sl.</th>
            <th class="">Action</th>
            <?php echo $__env->make('livewire.includes.datatable-header-sort', [
                'colName' => 'name',
                'displayName' => 'Name',
            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php echo $__env->make('livewire.includes.datatable-header-sort', [
                'colName' => 'sku',
                'displayName' => 'SKU',
            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php echo $__env->make('livewire.includes.datatable-header-sort', [
                'colName' => 'regular_price',
                'displayName' => 'Price',
            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <th class="">Images</th>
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
          <?php $sl = 1; ?>
          <!--[if BLOCK]><![endif]--><?php if(count($productVariants) > 0): ?>
            <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $productVariants; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <?php $hashedID = Hashids::encode($product->id); ?>
              <tr id="row_<?php echo e($hashedID); ?>">
                <td class=""><?php echo e($serialNumber++); ?></td>
                <td class="table-action ">
                  <div class="d-flex">
                    <!--[if BLOCK]><![endif]--><?php if($canEdit): ?>
                      <a href="javascript:void(0);" onclick="fetchVariant('<?php echo e($hashedID); ?>')"
                        class="action-icon text-info" title="Edit"><i class="ri-pencil-line"></i></a>
                    <?php else: ?>
                      <a href="javascript:void(0);" class="action-icon text-info disabled-link" title="Edit"><i
                          class="ri-pencil-line"></i></a>
                    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                    <!--[if BLOCK]><![endif]--><?php if($canDelete): ?>
                      <a href="javascript:void(0);" onclick="deleteRecord('<?php echo e($hashedID); ?>')"
                        class="action-icon text-danger" title="Delete"><i class="ri-delete-bin-line"></i></a>
                    <?php else: ?>
                      <a href="javascript:void(0);" class="action-icon text-danger disabled-link" title="Delete"><i
                          class="ri-delete-bin-line"></i></a>
                    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                  </div>
                </td>
                <td class="nowrap">
                  <div class="d-flex justify-content-start align-items-center">
                    <i class="<?php echo e($product->icon); ?> font-24 me-1"></i> <?php echo e($product->name); ?>

                  </div>
                </td>
                <td class="nowrap"><?php echo e($product->sku); ?></td>
                <td class="nowrap">
                  <span> <?php echo e(displayPrice($product->regular_price)); ?></span>
                </td>
                <td class="">
                  <div class="product_media_stack">
                    <!--[if BLOCK]><![endif]--><?php if($product->images->isEmpty()): ?>
                      <div class="imgblk">
                        <img src="<?php echo e(asset('public/backend/assetss/images/products/product_thumb.jpg')); ?>"
                          alt="Product Placeholder">
                      </div>
                      <div class="icn">0</div>
                    <?php else: ?>
                      <div class="imgblk">
                        <?php
                          $firstImage = $product->images->first();
                          $mediaPath =
                              $basePath .
                              ($firstImage->gallery->file_type === 'video/mp4' ? '/videos/' : '/images/') .
                              $firstImage->gallery->file_name;
                        ?>
                        <!--[if BLOCK]><![endif]--><?php if($firstImage->gallery->file_type === 'video/mp4'): ?>
                          <video src="<?php echo e($mediaPath); ?>" width="78px" />
                        <?php else: ?>
                          <img src="<?php echo e($mediaPath); ?>" alt="<?php echo e($product->name ?? 'Product Image'); ?>" />
                        <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                      </div>
                      <div class="icn"><?php echo e($product->images->count()); ?></div>
                    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                  </div>
                </td>
                <td class="">
                  <span class="badge badge-<?php echo e($product->status ? 'success' : 'danger'); ?>-lighten"
                    title="<?php echo e($product->status ? 'Active' : 'Inactive'); ?>" id="status_<?php echo e($hashedID); ?>"
                    <?php echo e($canEdit ? 'role=button tabindex=0 onclick=changeStatus("' . $hashedID . '")' : ''); ?>>
                    <?php echo e($product->status ? 'Active' : 'Inactive'); ?>

                  </span>
                </td>
                <td class=" updatedby">
                  <div class="thumb">
                    <span class="account-user-avatar">
                      <img src=<?php echo e(userImageById('admin', $product->created_by)['thumbnail']); ?> alt="user-image"
                        width="32" class="rounded-circle">
                    </span>
                    <div class="inf">
                      <?php echo e($product->created_by ? userNameById('admin', $product->created_by) : 'N/A'); ?>

                      <span><?php echo e(convertDateTimeHours($product->created_at)); ?></span>
                    </div>
                  </div>
                </td>
                <td class=" updatedby">
                  <div class="thumb">
                    <span class="account-user-avatar">
                      <img src=<?php echo e(userImageById('admin', $product->updated_by)['thumbnail']); ?> alt="user-image"
                        width="32" class="rounded-circle">
                    </span>
                    <div class="inf">
                      <?php echo e($product->updated_by ? userNameById('admin', $product->updated_by) : 'N/A'); ?>

                      <span><?php echo e(convertDateTimeHours($product->updated_at)); ?></span>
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
                    <i class="mdi mdi-layers-triple-outline"></i>
                  </div>
                  <h6 class="table-empty-title">No Product Variations Found</h6>
                  <p class="table-empty-desc">No product variation records match the current product or search filter.</p>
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
        <?php echo e($productVariants->links('vendor.livewire.bootstrap')); ?>

      </div>
    </div>
  </div>
</div>

<?php $__env->startPush('component-scripts'); ?>
  <script>
    $('#product_list').on('change', function() {
      var productId = $(this).val();
      Livewire.dispatch('updateValue', [productId]);
    });

    function changeStatus(id) {
      url = `<?php echo e(route('admin.product-variations.edit.status', ':id')); ?>`.replace(':id', id);
      changeStatusAjax(url, id);
    }

    function deleteRecord(id) {
      url = `<?php echo e(route('admin.product-variations.delete', ':id')); ?>`.replace(':id', id);
      deleteAjax(url);
    }

    $("#deleteBtn").on("click", function() {
      deleteMultipleAjax(`<?php echo e(route('admin.product-variations.delete.multiple')); ?>`);
    });
  </script>
<?php $__env->stopPush(); ?>
<?php /**PATH C:\xampp\htdocs\foodtruck\resources\views/livewire/product-manage/variations-table.blade.php ENDPATH**/ ?>