<div>
  <div class="order-summary-table-wrap">
    <div class="table-responsive">
      <table class="table table-centered mb-0">
        <?php
          $canEdit = hasUserPermission('admin.newsletter.edit');
          $canDelete = hasUserPermission('admin.newsletter.delete');
        ?>
        <thead>
          <tr>
            <th class="">Sl.</th>
            <?php echo $__env->make('livewire.includes.datatable-header-sort', [
                'colName' => 'email',
                'displayName' => 'Email',
            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php echo $__env->make('livewire.includes.datatable-header-sort', [
                'colName' => 'is_subscribe',
                'displayName' => 'Is Subscribed',
            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php echo $__env->make('livewire.includes.datatable-header-sort', [
                'colName' => 'created_at',
                'displayName' => 'Created At',
            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
          </tr>
        </thead>
        <tbody>
          <!--[if BLOCK]><![endif]--><?php if(count($newsletters) > 0): ?>
            <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $newsletters; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $newsletter): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <?php $hashedID = Hashids::encode($newsletter->id); ?>
              <tr id="row_<?php echo e($hashedID); ?>">
                <td class=""><?php echo e($serialNumber++); ?></td>
                <td>
                  <?php echo e($newsletter->email ?? 'N/A'); ?>

                </td>
                <td>
                  <!--[if BLOCK]><![endif]--><?php if($newsletter->is_subscribe == 1): ?>
                    <span class="badge badge-success-lighten">Subscribed</span>
                  <?php elseif($newsletter->is_subscribe == 0): ?>
                    <span class="badge badge-danger-lighten">Pending</span>
                  <?php else: ?>
                    <span class="badge badge-secondary-lighten">N/A</span>
                  <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                </td>
                <td class="">
                  <?php echo e(convertDateTimeHours($newsletter->created_at)); ?>

                </td>
              </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
          <?php else: ?>
            <tr>
              <td colspan="4" class="table-empty-cell">
                <div class="table-empty-card">
                  <div class="table-empty-icon">
                    <i class="mdi mdi-email-newsletter"></i>
                  </div>
                  <h6 class="table-empty-title">No Newsletters Found</h6>
                  <p class="table-empty-desc">No newsletter records match the current date range or search filter.</p>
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
        <?php echo e($newsletters->links('vendor.livewire.bootstrap')); ?>

      </div>
    </div>
  </div>
</div>

<?php $__env->startPush('component-scripts'); ?>
  
<?php $__env->stopPush(); ?>
<?php /**PATH C:\xampp\htdocs\foodtruck\resources\views/livewire/promotions/newsletter-table.blade.php ENDPATH**/ ?>