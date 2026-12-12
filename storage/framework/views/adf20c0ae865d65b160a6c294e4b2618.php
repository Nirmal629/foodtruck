<div>
  <div class="order-summary-table-wrap">
    <div class="table-responsive">
      <table class="table table-centered mb-0">
        <?php
          $canEdit = hasUserPermission('admin.blog.edit');
          $canDelete = hasUserPermission('admin.blog.delete');
        ?>
        <thead>
          <tr>
            <th class="">Sl.</th>
            <th class="">Action</th>
            <?php echo $__env->make('livewire.includes.datatable-header-sort', [
                'colName' => 'title',
                'displayName' => 'Blog Title',
            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <th class="">Post Title</th>
            <?php echo $__env->make('livewire.includes.datatable-header-sort', [
                'colName' => 'status',
                'displayName' => 'Status',
            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <th class="">Image</th>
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
          <!--[if BLOCK]><![endif]--><?php if(count($blogs) > 0): ?>
            <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $blogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $blog): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <?php $hashedID = Hashids::encode($blog->id); ?>
              <tr id="row_<?php echo e($hashedID); ?>">
                <td class=""><?php echo e($serialNumber++); ?></td>
                <td class="table-action">
                  <div class="d-flex">
                    <a href="<?php echo e($canEdit ? route('admin.blogs.edit', $hashedID) : 'javascript:void(0);'); ?>"
                      class="action-icon text-info <?php echo e($canEdit ? '' : 'disabled-link'); ?>" title="Edit">
                      <i class="ri-pencil-line"></i>
                    </a>
                    <a href="javascript:void(0);" class="action-icon text-danger <?php echo e($canDelete ? '' : 'disabled-link'); ?>"
                      title="Remove" onclick="<?php echo e($canDelete ? 'deleteRecord(' . json_encode($hashedID) . ')' : ''); ?>">
                      <i class="ri-delete-bin-line"></i>
                    </a>
                  </div>
                </td>
                <td class=""><?php echo e($blog->title); ?></td>
                <td class=""><?php echo e($blog->post?->title ?? 'N/A'); ?></td>
                <td class="">
                  <div class="d-flex justify-content-start align-items-center">
                    <span class="badge badge-<?php echo e($blog->status ? 'success' : 'danger'); ?>-lighten"
                      title="<?php echo e($blog->status ? 'Active' : 'Inactive'); ?>" id="status_<?php echo e($hashedID); ?>"
                      <?php echo e($canEdit ? 'role=button tabindex=0 onclick=changeStatus("' . $hashedID . '")' : ''); ?>>
                      <?php echo e($blog->status ? 'Active' : 'Inactive'); ?>

                    </span>
                  </div>
                </td>
                <td class="nowrap">
                  <img
                    src="<?php echo e(!empty($blog->image) ? asset('public/uploads/blogs/' . $blog->image) : asset('public/backend/assetss/images/products/product_thumb.jpg')); ?>"
                    alt="<?php echo e($blog->title ?? 'Blog'); ?>"
                    style="width: 52px; height: 52px; object-fit: cover; border-radius: 10px; border: 1px solid #e2e8f0;">
                </td>
                <td class="updatedby">
                  <div class="thumb">
                    <span class="account-user-avatar">
                      <img src=<?php echo e(userImageById('admin', $blog->created_by)['thumbnail']); ?> alt="user-image"
                        width="32" class="rounded-circle">
                    </span>
                    <div class="inf">
                      <?php echo e($blog->created_by ? userNameById('admin', $blog->created_by) : 'N/A'); ?>

                      <span><?php echo e(convertDateTimeHours($blog->created_at)); ?></span>
                    </div>
                  </div>
                </td>
                <td class="updatedby">
                  <div class="thumb">
                    <span class="account-user-avatar">
                      <img src=<?php echo e(userImageById('admin', $blog->updated_by)['thumbnail']); ?> alt="user-image"
                        width="32" class="rounded-circle">
                    </span>
                    <div class="inf">
                      <?php echo e($blog->updated_by ? userNameById('admin', $blog->updated_by) : 'N/A'); ?>

                      <span><?php echo e(convertDateTimeHours($blog->updated_at)); ?></span>
                    </div>
                  </div>
                </td>
              </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
          <?php else: ?>
            <tr>
              <td colspan="8" class="table-empty-cell">
                <div class="table-empty-card">
                  <div class="table-empty-icon">
                    <i class="mdi mdi-post-outline"></i>
                  </div>
                  <h6 class="table-empty-title">No Blogs Found</h6>
                  <p class="table-empty-desc">No blog records match the current date range or search filter.</p>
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
        <?php echo e($blogs->links('vendor.livewire.bootstrap')); ?>

      </div>
    </div>
  </div>
</div>

<?php $__env->startPush('component-scripts'); ?>
  <script>
    function changeStatus(id) {
      url = `<?php echo e(route('admin.blogs.edit.status', ':id')); ?>`.replace(':id', id);
      changeStatusAjax(url, id);
    }
    function deleteRecord(id) {
      url = `<?php echo e(route('admin.blogs.delete', ':id')); ?>`.replace(':id', id);
      deleteAjax(url);
    }
  </script>
<?php $__env->stopPush(); ?>
<?php /**PATH C:\xampp\htdocs\foodtruck\resources\views/livewire/blog-manage/blog-table.blade.php ENDPATH**/ ?>