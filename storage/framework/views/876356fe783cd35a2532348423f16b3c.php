<div>
  <!--[if BLOCK]><![endif]--><?php if($paginator->total() > 0): ?>
    <?php
      $currentPage = $paginator->currentPage();
      $lastPage = $paginator->lastPage();
      $pageName = $paginator->getPageName();
      $windowSize = 5;

      if ($lastPage <= $windowSize) {
          $startPage = 1;
          $endPage = $lastPage;
      } else {
          $endPage = min($lastPage, max($windowSize, $currentPage));
          $startPage = max(1, $endPage - $windowSize + 1);
      }
    ?>

    <div class="pagination mt-3 mb-1 d-flex justify-content-between align-items-center">
      <div class="showing">
        <p class="small text-muted">
          <?php echo __('Showing'); ?>

          <span class="fw-semibold"><?php echo e($paginator->firstItem()); ?></span>
          <?php echo __('to'); ?>

          <span class="fw-semibold"><?php echo e($paginator->lastItem()); ?></span>
          <?php echo __('of'); ?>

          <span class="fw-semibold"><?php echo e($paginator->total()); ?></span>
          <?php echo __('results'); ?>

        </p>
      </div>

      <nav aria-label="Customers pagination">
        <ul class="pagination pagination-sm mb-0">
          
          <li class="page-item <?php echo e($paginator->onFirstPage() ? 'disabled' : ''); ?>" wire:key="cust-page-<?php echo e($pageName); ?>-prev">
            <button type="button" class="page-link"
              wire:click="previousPage('<?php echo e($pageName); ?>')"
              wire:loading.attr="disabled"
              <?php echo e($paginator->onFirstPage() ? 'disabled' : ''); ?>>
              <?php echo app('translator')->get('pagination.previous'); ?>
            </button>
          </li>

          
          <!--[if BLOCK]><![endif]--><?php if($startPage > 1): ?>
            <li class="page-item" wire:key="cust-page-<?php echo e($pageName); ?>-first">
              <button type="button" class="page-link"
                wire:click="gotoPage(1, '<?php echo e($pageName); ?>')"
                wire:loading.attr="disabled">
                1
              </button>
            </li>
            <!--[if BLOCK]><![endif]--><?php if($startPage > 2): ?>
              <li class="page-item disabled" wire:key="cust-page-<?php echo e($pageName); ?>-dots-start"><span class="page-link">...</span></li>
            <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
          <?php endif; ?><!--[if ENDBLOCK]><![endif]-->

          
          <!--[if BLOCK]><![endif]--><?php for($page = $startPage; $page <= $endPage; $page++): ?>
            <li class="page-item <?php echo e($page === $currentPage ? 'active' : ''); ?>"
              wire:key="cust-page-<?php echo e($pageName); ?>-<?php echo e($page); ?>">
              <button type="button" class="page-link"
                wire:click="gotoPage(<?php echo e($page); ?>, '<?php echo e($pageName); ?>')"
                wire:loading.attr="disabled">
                <?php echo e($page); ?>

              </button>
            </li>
          <?php endfor; ?><!--[if ENDBLOCK]><![endif]-->

          
          <?php if($endPage < $lastPage): ?>
            <!--[if BLOCK]><![endif]--><?php if($lastPage - $endPage > 1): ?>
              <li class="page-item disabled" wire:key="cust-page-<?php echo e($pageName); ?>-dots-end"><span class="page-link">...</span></li>
            <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
            <li class="page-item" wire:key="cust-page-<?php echo e($pageName); ?>-last">
              <button type="button" class="page-link"
                wire:click="gotoPage(<?php echo e($lastPage); ?>, '<?php echo e($pageName); ?>')"
                wire:loading.attr="disabled">
                <?php echo e($lastPage); ?>

              </button>
            </li>
          <?php endif; ?><!--[if ENDBLOCK]><![endif]-->

          
          <li class="page-item <?php echo e($paginator->hasMorePages() ? '' : 'disabled'); ?>" wire:key="cust-page-<?php echo e($pageName); ?>-next">
            <button type="button" class="page-link"
              wire:click="nextPage('<?php echo e($pageName); ?>')"
              wire:loading.attr="disabled"
              <?php echo e($paginator->hasMorePages() ? '' : 'disabled'); ?>>
              <?php echo app('translator')->get('pagination.next'); ?>
            </button>
          </li>
        </ul>
      </nav>
    </div>
  <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
</div>
<?php /**PATH C:\xampp\htdocs\foodtruck\resources\views/vendor/livewire/customers-bootstrap.blade.php ENDPATH**/ ?>