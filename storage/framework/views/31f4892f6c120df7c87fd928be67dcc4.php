  <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <li class="dd-item" data-id="<?php echo e($item->id); ?>" data-name="<?php echo e($item->title); ?>" data-slug="<?php echo e($item->slug); ?>"
      data-new="0" data-deleted="0">
      <div class="dd-handle"><?php echo e($item->title); ?></div>
      <span class="button-edit btn btn-success btn-sm" title="Edit" data-owner-id="<?php echo e($item->id); ?>">
        <i class="ri-pencil-line"></i>
      </span>
      <span class="button-delete btn btn-danger btn-sm" title="Delete" data-owner-id="<?php echo e($item->id); ?>">
        <i class="ri-delete-bin-line"></i>
      </span>
      <?php if($item->children->count()): ?>
        <ol class="dd-list">
          <?php echo $__env->make('backend.pages.content-manage.menu-builder.menu-item', ['items' => $item->children], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </ol>
      <?php endif; ?>
    </li>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php /**PATH C:\xampp\htdocs\foodtruck\resources\views/backend/pages/content-manage/menu-builder/menu-item.blade.php ENDPATH**/ ?>