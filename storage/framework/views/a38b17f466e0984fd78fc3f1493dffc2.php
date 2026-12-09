<div>
  <div class="order-summary-table-wrap">
    <div class="table-responsive">
      <table class="table table-centered mb-0">
        <thead>
          <tr>
            <th>Sl.</th>
            <th>Status</th>
            <th>Scheduled Date &amp; Time</th>
            <th>Description</th>
          </tr>
        </thead>
        <tbody>
          <?php
            $statuses = getStatuses();
          ?>
          <!--[if BLOCK]><![endif]--><?php $__empty_1 = true; $__currentLoopData = $orderHistory; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $history): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <?php
              $statusBadgeClass = match ((int) $history->status) {
                1, 4, 5 => 'badge-success-lighten',
                2, 6 => 'badge-warning-lighten',
                7 => 'badge-info-lighten',
                default => 'badge-danger-lighten',
              };
            ?>
            <tr>
              <td><?php echo e($serialNumber++); ?></td>
              <td>
                <span class="badge <?php echo e($statusBadgeClass); ?>">
                  <?php echo e($statuses[$history->status] ?? 'Unknown'); ?>

                </span>
              </td>
              <td class="nowrap">
                <div class="d-inline-flex align-items-center gap-2">
                  <span><?php echo e(convertDate($history->scheduled_date)); ?></span>
                  <span class="text-muted"><?php echo e(\Carbon\Carbon::parse($history->scheduled_time)->format('h:i A')); ?></span>
                </div>
              </td>
              <td><?php echo e($history->description ? $history->description : 'N/A'); ?></td>
            </tr>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
              <td colspan="4" class="table-empty-cell">
                <div class="table-empty-card">
                  <div class="table-empty-icon">
                    <i class="mdi mdi-timeline-clock-outline"></i>
                  </div>
                  <h6 class="table-empty-title">No Status History Yet</h6>
                  <p class="table-empty-desc">Updates to shipment status and schedule will appear in this timeline.</p>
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
        <?php echo e($orderHistory->links('vendor.livewire.bootstrap')); ?>

      </div>
    </div>
  </div>
</div>

<?php $__env->startPush('component-scripts'); ?>
<?php $__env->stopPush(); ?>
<?php /**PATH C:\xampp\htdocs\foodtruck\resources\views/livewire/order-manage/order-history-table.blade.php ENDPATH**/ ?>