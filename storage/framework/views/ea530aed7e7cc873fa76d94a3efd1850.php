<div class="row">
  <?php $__empty_1 = true; $__currentLoopData = $blogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <div class="col-lg-4 mb-4">
      <figure class="pb-2">
        <img
          src="<?php echo e(!empty($item->image) ? asset('public/uploads/blogs/' . $item->image) : asset('public/backend/assetss/images/products/product_thumb.jpg')); ?>"
          alt="<?php echo e($item->title); ?>" title="<?php echo e($item->title); ?>" class="" />
      </figure>
      <div class="info">
        <div class="author">
          <span class="font16"><strong>Author:</strong> <?php echo e(userNameById('admin', $item->created_by)); ?>, </span>
          <br>
          <span class="font16"><strong>Created On:</strong>
            <?php echo e(formatDate($item->created_at, 'd M, Y')); ?></span>
        </div>
        <h5 class="fw-normal c--blackc font25 mb-0 py-4"><?php echo e($item->title); ?></h5>
        <p class="font16">
          <?php
            $description = $item->short_description ?? '';
            $description =
                !empty($description) && strlen($description) > 100
                    ? substr($description, 0, 100) . '...'
                    : $description;
          ?>
          <?php echo $description; ?>

        </p>
        <a href="<?php echo e(route('blog.details', $item->slug)); ?>" class="btn btn-outline-dark">Read More</a>
      </div>
    </div>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <div class="col-12"><p>No blogs found.</p></div>
  <?php endif; ?>
</div>

<div class="col-12">
  <div class="d-flex justify-content-center mt-4">
    <?php echo e($blogs->appends(request()->query())->links()); ?>

  </div>
</div>
<?php /**PATH C:\xampp\htdocs\foodtruck\resources\views/frontend/pages/blog/blog-list.blade.php ENDPATH**/ ?>