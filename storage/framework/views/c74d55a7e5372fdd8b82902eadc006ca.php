<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'category' => null,
]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter(([
    'category' => null,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
  // Cached active Popular Dishes uploaded from Admin -> Products (auto-cleared on save/delete/toggle)
  $featuredProducts = \Illuminate\Support\Facades\Cache::remember(
      \App\Models\Product::CACHE_POPULAR_DISHES,
      now()->addHours(2),
      static function () {
          return \App\Models\ProductVariant::where('status', 1)
              ->whereHas('product', static function ($q) {
                  $q->where('status', 1)
                    ->where('is_popular', 1)
                    ->whereNull('deleted_at');
              })
              ->with([
                  'product',
                  'images' => static function ($q) {
                      $q->orderByDesc('is_default')->orderBy('id')->with('gallery');
                  },
                  'inventory',
              ])
              ->orderByDesc('id')
              ->take(9)
              ->get();
      }
  );

  $fallbackDishes = [
      ['title' => 'Classic Crispy Burger', 'sub' => 'Double Cheese & Herb Patty', 'desc' => 'Toasted sesame bun layered with a crunchy veg patty, melted cheddar, and zesty house sauce.', 'price' => '₹120', 'img' => 'public/frontend/assets/img/menu/burger.jpg'],
      ['title' => 'Golden French Fries', 'sub' => 'Salted & Crispy Bucket', 'desc' => 'Hand-cut crispy potato fries tossed in sea salt and spices, served with rich tomato dip.', 'price' => '₹90', 'img' => 'public/frontend/assets/img/menu/fries.jpg'],
      ['title' => 'Veg Hakka Chowmein', 'sub' => 'Wok-Tossed Street Noodles', 'desc' => 'Smoky stir-fried noodles loaded with crunchy bell peppers, cabbage, carrots, and spring onions.', 'price' => '₹140', 'img' => 'public/frontend/assets/img/menu/chowmein.jpg'],
      ['title' => 'Steamed Veg Momos', 'sub' => 'Served With Chili Garlic Dip', 'desc' => 'Soft pleated dumplings stuffed with finely chopped spiced vegetables and fresh herbs.', 'price' => '₹110', 'img' => 'public/frontend/assets/img/menu/momos.jpg'],
      ['title' => 'Paneer Tikka Kathi Roll', 'sub' => 'Flaky Paratha Wrap', 'desc' => 'Char-grilled smoky paneer tikka wrapped inside a crisp paratha with mint chutney and onions.', 'price' => '₹160', 'img' => 'public/frontend/assets/img/menu/paneer-roll.jpg'],
      ['title' => 'Cheesy Grilled Sandwich', 'sub' => 'Bombay Street Style', 'desc' => 'Golden butter-grilled triple sandwich bursting with melted cheese, chutney, and crisp veggies.', 'price' => '₹130', 'img' => 'public/frontend/assets/img/menu/sandwich.jpg'],
      ['title' => 'Crispy Kurkure Momos', 'sub' => 'Crunchy Golden Platter', 'desc' => 'Extra-crunchy coated fried momos dusted with tangy chaat masala and creamy spicy mayo.', 'price' => '₹140', 'img' => 'public/frontend/assets/img/menu/fried-momos.jpg'],
      ['title' => 'Honey Chilli Potato', 'sub' => 'Sesame Glazed Fingers', 'desc' => 'Crisp potato strips glazed in sweet and spicy chilli sauce, topped with toasted sesame.', 'price' => '₹150', 'img' => 'public/frontend/assets/img/menu/chilli-potato.jpg'],
      ['title' => 'Loaded Street Burger', 'sub' => 'Chef Special Crunch', 'desc' => 'Double-layered street burger packed with crispy patty, melted cheese slice, and smoky mayo.', 'price' => '₹155', 'img' => 'public/frontend/assets/img/menu/burger.jpg'],
  ];
?>

<section class="furniture__products_scroller_wrap flow-rootX3 featured-category-section popular-dishes-section py-4 py-lg-5 my-4 my-lg-5">
  <div class="container-xxl">
    <div class="popular-dishes-header mb-4">
      <div class="popular-dishes-header-center text-center">
        <span class="popular-dishes-eyebrow">
          <span class="material-symbols-outlined">local_fire_department</span>
          Customer Favorites
        </span>
        <h2 class="popular-dishes-heading m-0">
          Popular <span class="popular-dishes-accent">Dishes</span>
        </h2>
        <p class="popular-dishes-subtitle mb-0 mt-2">
          Top-ordered street food &amp; freshly prepared specials ready for your cart
        </p>
      </div>

      <div class="filterswrap popular-dishes-viewall d-flex align-items-center justify-content-center">
        <a href="<?php echo e(route('category.list')); ?>" class="btn learnmore_btn" style="text-decoration: none;" title="View All Menu Items">
          View All
        </a>
      </div>
    </div>

    <div class="popular-dishes-grid eq-height" id="featured-product-scroller">
      <?php if(isset($featuredProducts) && $featuredProducts->count() > 0): ?>
        <?php echo $__env->make('frontend.includes.product-card', ['variants' => $featuredProducts], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
      <?php else: ?>
        <?php $__currentLoopData = $fallbackDishes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $dish): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <div class="swiper-slide">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100 product-card">
              <div class="main-image-wrap position-relative bg-light">
                <div class="showingbag position-absolute bottom-0 end-0 m-3 z-1">
                  <a href="<?php echo e(route('category.list')); ?>" class="add-to-cart-btn shadow-sm d-flex align-items-center justify-content-center bg-white" title="Order Now">
                    <span class="material-symbols-outlined" style="font-size: 20px; line-height: 1;">local_mall</span>
                  </a>
                </div>
                <a class="details_link" href="<?php echo e(route('category.list')); ?>">
                  <div class="image-container">
                    <img src="<?php echo e(asset($dish['img'])); ?>" class="active product-image" alt="<?php echo e($dish['title']); ?>" style="object-fit: cover;">
                  </div>
                </a>
              </div>

              <div class="card-body d-flex flex-column p-2 product-details">
                <div class="d-flex gap-2 justify-content-between align-items-start">
                  <div class="category m-0">
                    <h4 class="fw-normal mb-0">
                      <a href="<?php echo e(route('category.list')); ?>" title="<?php echo e($dish['title']); ?>" class="product_title_featured">
                        <?php echo e($dish['title']); ?>

                      </a>
                    </h4>
                  </div>
                </div>

                <div class="product_name mt-1 mb-1 flex-grow-1">
                  <h3 class="title_featured">
                    <a class="details_link text-dark text-decoration-none" href="<?php echo e(route('category.list')); ?>">
                      <?php echo e($dish['sub']); ?>

                    </a>
                  </h3>
                  <p class="description_featured">
                    <?php echo e($dish['desc']); ?>

                  </p>
                </div>

                <div class="d-flex justify-content-between align-items-center mt-auto">
                  <div class="price font18 fw-bold text-dark d-flex align-items-center flex-wrap gap-2">
                    <span class="fs-6"><?php echo e($dish['price']); ?></span>
                  </div>
                  <a href="<?php echo e(route('category.list')); ?>" class="viewbtn btn-sm rounded-pill px-3 details_link">View</a>
                </div>
              </div>
            </div>
          </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      <?php endif; ?>
    </div>

    <div class="featured-error-message"></div>
  </div>
</section>

<?php $__env->startPush('styles'); ?>
  <link
    href="<?php echo e(asset('public/frontend/assets/dart-scss/popular-dishes.css')); ?>?ver=<?php echo e(filemtime(public_path('frontend/assets/dart-scss/popular-dishes.css'))); ?>"
    rel="stylesheet">
<?php $__env->stopPush(); ?>
<?php /**PATH C:\xampp\htdocs\foodtruck\resources\views/frontend/includes/featured-category-slider.blade.php ENDPATH**/ ?>