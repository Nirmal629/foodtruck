<div>
  <div class="order-summary-table-wrap">
    <div class="table-responsive">
      <table class="table table-centered mb-0 product-table-grid">
        <?php
          $canEdit = hasUserPermission('admin.products.edit');
          $canDelete = hasUserPermission('admin.products.delete');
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
            <th>Image</th>
            <?php echo $__env->make('livewire.includes.datatable-header-sort', [
                'colName' => 'name',
                'displayName' => 'Dish Name',
            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php echo $__env->make('livewire.includes.datatable-header-sort', [
                'colName' => 'sku',
                'displayName' => 'SKU',
            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <th>Price</th>
            <th>Stock</th>
            <?php echo $__env->make('livewire.includes.datatable-header-sort', [
                'colName' => 'is_popular',
                'displayName' => 'Placement',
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
          <!--[if BLOCK]><![endif]--><?php if(count($products) > 0): ?>
            <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <?php
                $hashedID = Hashids::encode($product->id);
                $variant = $product->primaryVariant;
                $imgFile = $variant?->images?->first()?->gallery?->file_name;
                $thumbUrl = $imgFile && file_exists(public_path('uploads/media/products/images/thumbnail/' . $imgFile))
                  ? asset('public/uploads/media/products/images/thumbnail/' . $imgFile)
                  : ($imgFile ? asset('public/uploads/media/products/images/' . $imgFile) : asset('public/backend/assetss/images/products/product_thumb.jpg'));
                $stockQty = $variant?->inventory?->quantity ?? 0;
                $regPrice = $variant ? (float) $variant->regular_price : 0;
                $salePrice = ($variant && $variant->sale_price !== null) ? (float) $variant->sale_price : null;
              ?>
              <tr id="row_<?php echo e($hashedID); ?>">
                <td>
                  <div class="form-check">
                    <input type="checkbox" class="form-check-input <?php echo e($canDelete ? 'product-row-check' : 'disabled-link'); ?>"
                      <?php echo $canDelete ? 'id="check_' . $hashedID . '"' : 'disabled'; ?>>
                    <label class="form-check-label" for="<?php echo e($canDelete ? 'check_' . $hashedID : ''); ?>"></label>
                  </div>
                </td>
                <td><?php echo e($serialNumber++); ?></td>
                <td class="table-action">
                  <div class="d-flex">
                    <a href="<?php echo e($canEdit ? route('admin.products.edit', $hashedID) : 'javascript:void(0);'); ?>"
                      class="action-icon text-info <?php echo e($canEdit ? '' : 'disabled-link'); ?>" title="Edit">
                      <i class="ri-pencil-line"></i>
                    </a>
                    <a href="javascript:void(0);" class="action-icon text-danger <?php echo e($canDelete ? '' : 'disabled-link'); ?>"
                      title="Remove" onclick="<?php echo e($canDelete ? 'deleteRecord(' . json_encode($hashedID) . ')' : ''); ?>">
                      <i class="ri-delete-bin-line"></i>
                    </a>
                  </div>
                </td>
                <td>
                  <img
                    src="<?php echo e($thumbUrl); ?>"
                    alt="<?php echo e($product->name); ?>"
                    loading="lazy"
                    style="width: 52px; height: 52px; object-fit: cover; border-radius: 10px; border: 1px solid #e2e8f0;"
                  />
                </td>
                <td class="product-col-name">
                  <div class="fw-semibold text-dark product-name-ellipsis" title="<?php echo e($product->name); ?>"><?php echo e($product->name); ?></div>
                  <!--[if BLOCK]><![endif]--><?php if($variant && $variant->name && $variant->name !== $product->name): ?>
                    <small class="text-muted d-block product-variant-ellipsis" title="<?php echo e($variant->name); ?>"><?php echo e($variant->name); ?></small>
                  <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                </td>
                <td class="product-col-sku">
                  <code class="product-sku-ellipsis" title="<?php echo e($product->sku); ?>"><?php echo e($product->sku); ?></code>
                </td>
                <td>
                  <!--[if BLOCK]><![endif]--><?php if($variant): ?>
                    <!--[if BLOCK]><![endif]--><?php if($salePrice !== null && $salePrice < $regPrice): ?>
                      <span class="fw-bold text-dark">₹<?php echo e(number_format($salePrice, 2)); ?></span>
                      <small class="text-muted text-decoration-line-through ms-1">₹<?php echo e(number_format($regPrice, 2)); ?></small>
                    <?php else: ?>
                      <span class="fw-bold text-dark">₹<?php echo e(number_format($regPrice, 2)); ?></span>
                    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                  <?php else: ?>
                    <span class="text-muted">—</span>
                  <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                </td>
                <td>
                  <!--[if BLOCK]><![endif]--><?php if($stockQty > 0): ?>
                    <span class="badge badge-success-lighten"><?php echo e($stockQty); ?></span>
                  <?php else: ?>
                    <span class="badge badge-danger-lighten">Out</span>
                  <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                </td>
                <td>
                  <!--[if BLOCK]><![endif]--><?php if((int) ($product->is_popular ?? 1) === 1): ?>
                    <span class="badge bg-warning-subtle text-warning border border-warning-subtle">Popular &amp; Menu</span>
                  <?php else: ?>
                    <span class="badge bg-light text-secondary border">Menu Only</span>
                  <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                </td>
                <td>
                  <span class="badge badge-<?php echo e($product->status ? 'success' : 'danger'); ?>-lighten"
                    title="<?php echo e($product->status ? 'Active' : 'Inactive'); ?>" id="status_<?php echo e($hashedID); ?>"
                    <?php if($canEdit): ?>
                      role="button"
                      tabindex="0"
                      onclick="changeStatus('<?php echo e($hashedID); ?>')"
                    <?php endif; ?>
                  >
                    <?php echo e($product->status ? 'Active' : 'Inactive'); ?>

                  </span>
                </td>
                <td class="updatedby">
                  <div class="thumb">
                    <span class="account-user-avatar">
                      <img src="<?php echo e(userImageById('admin', $product->created_by)['thumbnail']); ?>" alt="user-image"
                        width="32" class="rounded-circle">
                    </span>
                    <div class="inf">
                      <?php echo e(userNameById('admin', $product->created_by)); ?>

                      <span><?php echo e(convertDateTimeHours($product->created_at)); ?></span>
                    </div>
                  </div>
                </td>
                <td class="updatedby">
                  <div class="thumb">
                    <span class="account-user-avatar">
                      <img src="<?php echo e(userImageById('admin', $product->updated_by)['thumbnail']); ?>" alt="user-image"
                        width="32" class="rounded-circle">
                    </span>
                    <div class="inf">
                      <?php echo e(userNameById('admin', $product->updated_by)); ?>

                      <span><?php echo e(convertDateTimeHours($product->updated_at)); ?></span>
                    </div>
                  </div>
                </td>
              </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
          <?php else: ?>
            <tr>
              <td colspan="12" class="table-empty-cell">
                <div class="table-empty-card">
                  <div class="table-empty-icon">
                    <i class="mdi mdi-food-outline"></i>
                  </div>
                  <h6 class="table-empty-title">No Products Found</h6>
                  <p class="table-empty-desc">No product records match the current date range or search filter.</p>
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
        <!--[if BLOCK]><![endif]--><?php if($canDelete): ?>
          <button type="button" id="deleteBtn" class="btn btn-sm btn-danger ms-2" style="display: none;">Delete</button>
          <button type="button" id="deleteAllBtn" class="btn btn-sm btn-danger ms-2" style="display: none;">Delete All</button>
        <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
      </div>
      <div class="table-footer-pagination">
        <?php echo e($products->links('vendor.livewire.bootstrap')); ?>

      </div>
    </div>
  </div>
</div>

<?php $__env->startPush('component-scripts'); ?>
  <script>
    const productStatusUrlTemplate = `<?php echo e(rtrim(request()->getBaseUrl(), '/') . route('admin.products.edit.status', ':id', false)); ?>`;
    const productDeleteUrlTemplate = `<?php echo e(rtrim(request()->getBaseUrl(), '/') . route('admin.products.delete', ':id', false)); ?>`;
    const productMultiDeleteUrl = `<?php echo e(rtrim(request()->getBaseUrl(), '/') . route('admin.products.delete.multiple', [], false)); ?>`;

    function changeStatus(id) {
      changeStatusAjax(productStatusUrlTemplate.replace(':id', id), id);
    }

    function deleteRecord(id) {
      deleteAjax(productDeleteUrlTemplate.replace(':id', id));
    }

    function deleteMultipleRecords() {
      if ($('tbody .product-row-check:checked').length === 0) return;
      deleteMultipleAjax(productMultiDeleteUrl);
    }

    function syncProductCheckboxes(fromHeader = false) {
      const $rows = $('tbody .product-row-check');
      const checkedCount = $rows.filter(':checked').length;

      if (!fromHeader) {
        $('#maincheck').prop('checked', false);
      }

      const headerDeleteAllActive = fromHeader && $('#maincheck').is(':checked') && $rows.length > 0;
      $('#deleteAllBtn').toggle(headerDeleteAllActive);
      $('#deleteBtn').toggle(!headerDeleteAllActive && checkedCount > 0);
    }

    window.clearCheckbox = function() {
      $('#maincheck').prop('checked', false);
      $('tbody .product-row-check').prop('checked', false);
      $('#deleteBtn').hide();
      $('#deleteAllBtn').hide();
    };

    $(function() {
      $('#maincheck').off('change');
      $('#deleteBtn').off('click');
      $('tbody .form-check-input[id]').off('change');
    });

    $(document)
      .off('change.prodBulk', '#maincheck')
      .on('change.prodBulk', '#maincheck', function() {
        const $rows = $('tbody .product-row-check');
        if ($rows.length > 0) {
          $rows.prop('checked', this.checked);
        } else {
          $(this).prop('checked', false);
        }
        syncProductCheckboxes(true);
      })
      .off('change.prodBulk', 'tbody .product-row-check')
      .on('change.prodBulk', 'tbody .product-row-check', function() {
        syncProductCheckboxes(false);
      })
      .off('click.prodBulk', '#deleteBtn')
      .on('click.prodBulk', '#deleteBtn', deleteMultipleRecords)
      .off('click.prodBulk', '#deleteAllBtn')
      .on('click.prodBulk', '#deleteAllBtn', function() {
        swalConfirm(
          "Delete all products?",
          "This will remove all product records from the table and database. You won't be able to revert this!"
        ).then(async (result) => {
          if (result.isConfirmed) {
            const response = await ajaxPostCall(productMultiDeleteUrl, { delete_all: 1 });
            if (response && response.success) {
              swalNotify("Success!", response.message, "success");
              clearCheckbox();
              Livewire.dispatch("refreshComponent");
            } else if (response) {
              swalNotify("Oops!", response.message, "error");
            }
          }
        });
      });

    document.addEventListener('livewire:init', () => {
      if (window.Livewire && typeof Livewire.hook === 'function') {
        Livewire.hook('commit', ({ succeed }) => {
          succeed(() => {
            requestAnimationFrame(clearCheckbox);
          });
        });
      }
    });
  </script>
<?php $__env->stopPush(); ?>
<?php /**PATH C:\xampp\htdocs\foodtruck\resources\views/livewire/product-manage/product-table.blade.php ENDPATH**/ ?>