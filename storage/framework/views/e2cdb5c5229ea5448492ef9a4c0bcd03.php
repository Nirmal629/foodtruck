<?php $__env->startSection('page-styles'); ?>
  <link rel="stylesheet" href="<?php echo e(asset('/public/common/css/nestable.min.css')); ?>">
  <link href="<?php echo e(asset('/public/backend/assetss/select2/select2.min.css')); ?>" rel="stylesheet" />
  <style>
    .hotspot-editor {
      position: relative;
      display: inline-block;
    }

    .hotspot-editor .hotspot {
      width: 18px;
      height: 18px;
      border-radius: 50%;
      border: 2px solid #fff;
      background: rgba(17, 17, 17, 0.5);
      position: absolute;
      transform: translate(-50%, -50%);
      cursor: pointer;
    }

    .hotspot-editor .hotspot::before {
      content: "";
      position: absolute;
      left: 50%;
      top: 50%;
      width: 8px;
      height: 8px;
      border-radius: 50%;
      background: white;
      transform: translate(-50%, -50%);
    }
  </style>
<?php $__env->stopSection(); ?>
<?php
  $firstSettings = json_decode($customBannerSpeed->settings ?? '{}', true);
  $globalSpeed = $firstSettings['speed'] ?? '';
  $fourHoverCardSettings = json_decode($customBannerFourHoverCard->settings ?? '{}', true);
  $globalFourHoverCartTitle = $fourHoverCardSettings['title'] ?? '';
  $bannerType = $bannerConfig['banner_type'] ?? 'web';
  $platformLabel = $bannerType === 'both' ? 'Web & App' : ucfirst($bannerType);
  $shouldHideButton =
      ($key === 'hover_card' && $customBanners->count() > 2) ||
      ($key === 'block_wrap' && $customBanners->count() > 0) ||
      ($key === 'subscribe_banner' && $customBanners->count() > 0) ||
      ($key === 'sale_block_fullwidth' && $customBanners->count() > 0) ||
      ($key === 'flow_banner' && $customBanners->count() > 0) ||
      ($key === 'shop_details_page_banner' && $customBanners->count() > 6) ||
      ($key === 'category_page_banner' && $customBanners->count() > 0) ||
      ($key === 'category_sale_block' && $customBanners->count() > 0) ||
      ($key === 'hot_deals_category_banner' && $customBanners->count() > 3) ||
      ($key === 'login_page_banner' && $customBanners->count() > 0) ||
      ($key === 'category_page_headline_banner' && $customBanners->count() > 0) ||
      ($key === 'app_splash_logo' && $customBanners->count() > 0) ||
      ($key === 'app_journey_screen' && $customBanners->count() > 0) ||
      ($key === 'app_home_landing_inner_banner' && $customBanners->count() > 2) ||
      ($key === 'home_page_top_category_banner' && $customBanners->count() > 0) ||
      ($key === 'blog_page_banner' && $customBanners->count() > 0) ||
      ($key === 'mega_menu_banner' && $customBanners->count() > 6) ||
      ($key === 'book_collection_banner' && $customBanners->count() > 0);
?>
<?php $__env->startSection('content'); ?>
  <?php if (isset($component)) { $__componentOriginal269900abaed345884ce342681cdc99f6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal269900abaed345884ce342681cdc99f6 = $attributes; } ?>
<?php $component = App\View\Components\Breadcrumb::resolve(['pageTitle' => $pageTitle,'skipLevels' => [1]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('breadcrumb'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Breadcrumb::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal269900abaed345884ce342681cdc99f6)): ?>
<?php $attributes = $__attributesOriginal269900abaed345884ce342681cdc99f6; ?>
<?php unset($__attributesOriginal269900abaed345884ce342681cdc99f6); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal269900abaed345884ce342681cdc99f6)): ?>
<?php $component = $__componentOriginal269900abaed345884ce342681cdc99f6; ?>
<?php unset($__componentOriginal269900abaed345884ce342681cdc99f6); ?>
<?php endif; ?>

  <div class="card card-h-100 banner-edit-card">
    <div class="d-flex card-header justify-content-between align-items-center flex-wrap gap-2">
      <div class="banner-edit-header-left">
        <div class="banner-edit-title-group">
          <div class="d-flex align-items-center flex-wrap gap-2">
            <h4 class="header-title mb-0"><?php echo e($bannerConfig['display_name'] ?? $cardHeader); ?></h4>
            <span class="banner-edit-meta-pill"><?php echo e($platformLabel); ?></span>
            <span class="banner-slot-count <?php echo e($customBanners->count() > 0 ? 'is-populated' : ''); ?>">
              <?php echo e($customBanners->count()); ?> <?php echo e($customBanners->count() === 1 ? 'item' : 'items'); ?>

            </span>
          </div>
          <?php if(!empty($bannerConfig['default_image_size']) || !empty($bannerConfig['default_hover_image_size'])): ?>
            <div class="banner-edit-subtitle">
              <?php if(!empty($bannerConfig['default_image_size'])): ?>
                <span>Image Size: <?php echo e($bannerConfig['default_image_size']); ?></span>
              <?php endif; ?>
              <?php if(!empty($bannerConfig['default_hover_image_size'])): ?>
                <span>Hover Image Size: <?php echo e($bannerConfig['default_hover_image_size']); ?></span>
              <?php endif; ?>
            </div>
          <?php endif; ?>
        </div>
      </div>
      <div class="d-flex align-items-center gap-2">
        <a id="toggleFormBtn" class="btn btn-sm btn-success <?php echo e($shouldHideButton ? 'd-none' : ''); ?>">
          <i class="ri-add-line me-1"></i>Add Banner</a>
      </div>
    </div>
    <div class="card-body">
      <?php if($key === 'ticker'): ?>
        <form id="globalSpeedForm" class="banner-edit-subpanel mb-3">
          <?php echo csrf_field(); ?>
          <input type="hidden" name="position" value="ticker_speed">
          <div class="row g-3 align-items-end">
            <div class="col-md-4 required">
              <label class="form-label" for="globalSpeedInput">Global Speed (In Seconds)</label>
              <input type="text" class="form-control only-integers" name="speed" id="globalSpeedInput" min="1"
                max="10" step="1"
                value="<?php echo e(!empty($globalSpeed) ? $globalSpeed / 1000 : $banner_config_speed); ?>">
            </div>
            <div class="col-auto">
              <button type="submit" class="btn btn-primary btn-sm">Save Speed</button>
            </div>
          </div>
        </form>
      <?php elseif($key === 'four_hover_cards'): ?>
        <form id="globalFourHoverTitleForm" class="banner-edit-subpanel mb-3">
          <?php echo csrf_field(); ?>
          <input type="hidden" name="position" value="four_hover_card_title">
          <div class="row g-3 align-items-end">
            <div class="col-md-5 required">
              <label class="form-label" for="globalTitleInput">Main Title</label>
              <input type="text" class="form-control" name="title" id="globalTitleInput"
                value="<?php echo e(!empty($globalFourHoverCartTitle) ? $globalFourHoverCartTitle : ''); ?>">
            </div>
            <div class="col-auto">
              <button type="submit" class="btn btn-primary btn-sm">Save Title</button>
            </div>
          </div>
        </form>
      <?php endif; ?>

      
      <form id="addBannerForm" class="banner-edit-form-panel mb-4 d-none" enctype="multipart/form-data">
        <div class="banner-edit-form-head">
          <div>
            <h5 class="banner-edit-form-title">Banner Item Configuration</h5>
            <p class="banner-edit-form-subtitle">Configure text, media, and action settings for this banner slot.</p>
          </div>
        </div>
        <input type="hidden" name="position" value="<?php echo e($key); ?>">
        <input type="hidden" name="id" id="bannerId">
        <input type="hidden" name="custom_order" id="customOrderInput">
        <?php if($key === 'book_collection_banner'): ?>
          <div class="col-md-12 mb-3">
            <label class="form-label"><strong>Upload Image &amp; Add Hotspots (Product SKUs)</strong></label>

            
            <input type="file" name="coordinates_image" id="bannerImageInput_book_collection_banner" accept="image/*"
              class="form-control mb-3">

            
            <div class="hotspot-editor border rounded position-relative d-inline-block" style="display:none;">
              <img id="bannerImagePreview" src="<?php echo e(!empty($banner->image) ? asset('storage/' . $banner->image) : ''); ?>"
                alt="Banner Preview" class="img-fluid" style="cursor: crosshair; max-width: 100%; height: auto;">
              <div id="hotspotContainer"></div>
            </div>

            
            <input type="hidden" name="coordinates[hotspots]" id="hotspotData" value='<?php echo json_encode($banner->settings['coordinates']['hotspots'] ?? [], 15, 512) ?>'>

            <p class="text-muted mt-2 mb-0 font-12">
              Click anywhere on the image to add a Product SKU hotspot. Right-click on a point to remove it.
            </p>
          </div>
        <?php endif; ?>

        <div class="row g-3 mb-3">
          <?php
            $fields = [
                'title' => ['type' => 'text', 'label' => 'Title', 'id' => 'titleInput', 'col' => 'col-md-4 required'],
                'sub_title' => [
                    'type' => 'text',
                    'label' => 'Sub Title',
                    'id' => 'subTitleInput',
                    'col' => 'col-md-4 required',
                ],
                'hyper_link' => [
                    'type' => 'url',
                    'label' => 'Hyperlink',
                    'id' => 'hyperlinkInput',
                    'col' => 'col-md-4',
                ],
                'image' => [
                    'type' => 'file',
                    'label' => 'Image',
                    'id' => 'imageInput',
                    'col' => 'col-md-4',
                    'extra' => !empty($bannerConfig['default_image_size'])
                        ? "data-size=\"{$bannerConfig['default_image_size']}\""
                        : '',
                ],
                'hover_image' => [
                    'type' => 'file',
                    'label' => 'Hover Image',
                    'id' => 'hoverImageInput',
                    'col' => 'col-md-4',
                    'extra' => !empty($bannerConfig['default_hover_image_size'])
                        ? "data-size=\"{$bannerConfig['default_hover_image_size']}\""
                        : '',
                ],
                'alt_text' => ['type' => 'text', 'label' => 'Alt Text', 'id' => 'altTextInput', 'col' => 'col-md-4'],
            ];

            $specialFields = [
                'hover_card' => ['product_sku', 'btn_text', 'btn_color', 'content'],
                'four_hover_cards' => ['product_sku', 'btn_text', 'btn_color', 'content'],
                'block_wrap' => ['btn_text', 'btn_color', 'content'],
                'sale_block_fullwidth' => ['btn_text', 'btn_color', 'content'],
                'category_sale_block' => ['btn_text', 'btn_color', 'content'],
                'subscribe_banner' => ['content'],
                'flow_banner' => ['content'],
                'hero' => ['btn_text'],
                'category_page_banner' => ['content'],
                'login_page_banner' => ['content'],
                'app_journey_screen' => ['btn_text', 'btn_color', 'skip_btn_text', 'skip_btn_color'],
                'app_splash_logo' => ['bg_color'],
                'home_page_top_category_banner' => ['option'],
                'book_collection_banner' => ['sub_title'],
                'shop_details_page_banner' => ['single_option'],
                'mega_menu_banner' => ['single_option'],
                'About_banners' => ['content'],
                // 'category_page_headline_banner' => ['content'],
            ];

            $specialInputs = [
                'product_sku' => [
                    'type' => 'text',
                    'label' => 'Product SKU',
                    'id' => 'productSkuInput',
                    'col' => 'col-md-4',
                ],
                'btn_text' => ['type' => 'text', 'label' => 'Button Text', 'id' => 'btnTextInput', 'col' => 'col-md-4'],
                'btn_color' => [
                    'type' => 'color',
                    'label' => 'Button Color',
                    'id' => 'btnColorInput',
                    'value' => '#000000',
                    'class' => 'form-control-color',
                    'col' => 'col-md-4',
                ],
                'skip_btn_text' => [
                    'type' => 'text',
                    'label' => 'Skip Button Text',
                    'id' => 'skipbtnTextInput',
                    'col' => 'col-md-4',
                ],
                'skip_btn_color' => [
                    'type' => 'color',
                    'label' => 'Skip Button Color',
                    'id' => 'skipbtnColorInput',
                    'value' => '#000000',
                    'class' => 'form-control-color',
                    'col' => 'col-md-4',
                ],
                'content' => [
                    'type' => 'textarea',
                    'label' => 'Content',
                    'id' => 'content',
                    'rows' => 3,
                    'col' => 'col-md-12',
                ],
                'bg_color' => [
                    'type' => 'color',
                    'label' => 'Background Color',
                    'id' => 'backgroundColorInput',
                    'value' => '#000000',
                    'class' => 'form-control-color',
                    'col' => 'col-md-4',
                ],
                'option' => [
                    'type' => 'select',
                    'label' => 'Top Categories',
                    'id' => 'optionInput',
                    'name' => 'option[]',
                    'col' => 'col-md-8',
                    'multiple' => true,
                    'class' => 'form-select select2',
                    'options' => $categories,
                ],
                'sub_title' => [
                    'type' => 'text',
                    'label' => 'Sub Title',
                    'id' => 'subTitleInput',
                    'col' => 'col-md-4',
                ],
                'single_option' => [
                    'type' => 'select',
                    'label' => 'Select Category',
                    'id' => 'singleOptionInput',
                    'name' => 'single_option',
                    'col' => 'col-md-4',
                    'multiple' => false,
                    'class' => 'form-select select2',
                    'options' => $key === 'mega_menu_banner' ? $menu_items : $parent_categories,
                ],
            ];
          ?>

          <?php $__currentLoopData = $fields; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $name => $config): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php if(!empty($bannerConfig[$name])): ?>
              <div class="<?php echo e($config['col'] ?? 'col-md-6'); ?>">
                <label class="form-label" for="<?php echo e($config['id'] ?? $name); ?>">
                  <?php echo e($config['label'] ?? ucfirst($name)); ?>


                  
                  <?php if($name === 'image' && !empty($bannerConfig['default_image_size'])): ?>
                    <span class="banner-size-hint">(<?php echo e($bannerConfig['default_image_size']); ?>)</span>
                  <?php elseif($name === 'hover_image' && !empty($bannerConfig['default_hover_image_size'])): ?>
                    <span class="banner-size-hint">(<?php echo e($bannerConfig['default_hover_image_size']); ?>)</span>
                  <?php endif; ?>
                </label>

                
                <?php if($name === 'image'): ?>
                  <input type="file" class="form-control <?php echo e($config['class'] ?? ''); ?>" name="image"
                    id="<?php echo e($config['id'] ?? 'imageInput'); ?>" <?php echo e($config['extra'] ?? ''); ?>>

                  <input type="hidden" name="image_existing" id="imageExistingInput">

                  <div id="imagePreviewWrapper" class="banner-upload-preview-box mt-2" style="display:none;">
                    <img id="imagePreview" src="" alt="Preview">
                  </div>

                  
                <?php elseif($name === 'hover_image'): ?>
                  <input type="file" class="form-control <?php echo e($config['class'] ?? ''); ?>" name="hover_image"
                    id="<?php echo e($config['id'] ?? 'hoverImageInput'); ?>" <?php echo e($config['extra'] ?? ''); ?>>

                  <input type="hidden" name="hover_image_existing" id="hoverImageExistingInput">

                  <div id="hoverImagePreviewWrapper" class="banner-upload-preview-box mt-2" style="display:none;">
                    <img id="hoverImagePreview" src="" alt="Hover Preview">
                  </div>

                  
                <?php else: ?>
                  <input type="<?php echo e($config['type'] ?? 'text'); ?>" class="form-control <?php echo e($config['class'] ?? ''); ?>"
                    name="<?php echo e($name); ?>" id="<?php echo e($config['id'] ?? $name); ?>"
                    value="<?php echo e($config['value'] ?? ''); ?>">
                <?php endif; ?>
              </div>
            <?php endif; ?>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

          <?php if(!empty($specialFields[$key])): ?>
            <?php $__currentLoopData = $specialFields[$key]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $name): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <div class="<?php echo e($specialInputs[$name]['col']); ?>">
                <label class="form-label" for="<?php echo e($specialInputs[$name]['id']); ?>"><?php echo e($specialInputs[$name]['label']); ?></label>
                <?php if($specialInputs[$name]['type'] === 'textarea'): ?>
                  <textarea class="form-control" name="<?php echo e($name); ?>" id="<?php echo e($specialInputs[$name]['id']); ?>"
                    rows="<?php echo e($specialInputs[$name]['rows']); ?>"></textarea>
                <?php elseif($specialInputs[$name]['type'] === 'select'): ?>
                  <select name="<?php echo e($specialInputs[$name]['name'] ?? $name); ?>" id="<?php echo e($specialInputs[$name]['id']); ?>"
                    class="<?php echo e($specialInputs[$name]['class'] ?? 'form-control'); ?>"
                    <?php if(!empty($specialInputs[$name]['multiple'])): ?> multiple="multiple" <?php endif; ?>>
                    <?php $__currentLoopData = $specialInputs[$name]['options']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                      <option value="<?php echo e($value); ?>"><?php echo e($label); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                  </select>
                <?php else: ?>
                  <input type="<?php echo e($specialInputs[$name]['type']); ?>"
                    class="form-control <?php echo e($specialInputs[$name]['class'] ?? ''); ?>" name="<?php echo e($name); ?>"
                    id="<?php echo e($specialInputs[$name]['id']); ?>"
                    <?php if(!empty($specialInputs[$name]['value'])): ?> value="<?php echo e($specialInputs[$name]['value']); ?>" <?php endif; ?>>
                <?php endif; ?>
              </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          <?php endif; ?>
        </div>

        <div class="banner-edit-form-actions">
          <button type="submit" class="btn btn-primary btn-sm px-3">
            <i class="ri-save-line me-1"></i>Save Banner
          </button>
          <button type="button" id="cancelFormBtn" class="btn btn-light btn-sm px-3">Cancel</button>
        </div>
      </form>

      <?php if($customBanners->isEmpty()): ?>
        <div class="banner-edit-empty-wrap">
          <div class="table-empty-card">
            <span class="table-empty-icon">
              <i class="ri-image-add-line"></i>
            </span>
            <h5 class="table-empty-title">No Banners Configured</h5>
            <p class="table-empty-text">Click Add Banner above to create an item for <?php echo e($bannerConfig['display_name'] ?? 'this slot'); ?>.</p>
          </div>
        </div>
      <?php endif; ?>

      <div class="dd" id="bannerListContainer">
        <ol class="dd-list list-group banner-edit-list" id="bannerList">
          <?php $__currentLoopData = $customBanners; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $banner): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
              $settings = json_decode($banner->settings, true) ?: [];
              $itemTitle = '';
              if ($key == 'home_page_top_category_banner') {
                  $itemTitle = 'Top Categories';
              } elseif ($key != 'hero' && $key != 'four_hover_cards') {
                  $itemTitle = $banner->title ?: ($settings['alt_text'] ?? 'Banner Item #' . $loop->iteration);
              } else {
                  $itemTitle = $settings['alt_text'] ?? ($settings['btn_text'] ?? 'Banner Item #' . $loop->iteration);
              }
            ?>
            <li class="dd-item list-group-item banner-edit-item"
              data-id="<?php echo e(Hashids::encode($banner->id)); ?>" data-settings="<?php echo e(htmlentities(json_encode($settings))); ?>">
              <div class="dd-handle banner-edit-handle">
                <span class="banner-drag-grip" title="Drag to reorder">
                  <i class="ri-drag-move-2-line"></i>
                </span>
                <span class="banner-item-index">#<?php echo e($loop->iteration); ?></span>
                <div class="banner-item-thumb">
                  <?php if(!empty($settings['image'])): ?>
                    <img src="<?php echo e(asset("public/uploads/banners/{$settings['image']}")); ?>"
                      alt="<?php echo e($settings['alt_text'] ?? 'Banner'); ?>">
                  <?php elseif(!empty($settings['coordinates_image'])): ?>
                    <img src="<?php echo e(asset("public/uploads/banners/{$settings['coordinates_image']}")); ?>"
                      alt="<?php echo e($settings['alt_text'] ?? 'Banner'); ?>">
                  <?php else: ?>
                    <i class="ri-image-line banner-item-thumb-placeholder"></i>
                  <?php endif; ?>
                </div>
                <div class="banner-item-info">
                  <strong class="banner-title"><?php echo e($itemTitle); ?></strong>
                  <?php if(!empty($banner->sub_title) || !empty($settings['hyper_link']) || !empty($settings['btn_text']) || !empty($settings['product_sku'])): ?>
                    <div class="banner-item-meta">
                      <?php if(!empty($banner->sub_title)): ?>
                        <span><?php echo e($banner->sub_title); ?></span>
                      <?php endif; ?>
                      <?php if(!empty($settings['btn_text'])): ?>
                        <span class="banner-item-meta-pill">Button: <?php echo e($settings['btn_text']); ?></span>
                      <?php endif; ?>
                      <?php if(!empty($settings['product_sku'])): ?>
                        <span class="banner-item-meta-pill">SKU: <?php echo e($settings['product_sku']); ?></span>
                      <?php endif; ?>
                      <?php if(!empty($settings['hyper_link'])): ?>
                        <span class="banner-item-link" title="<?php echo e($settings['hyper_link']); ?>"><?php echo e($settings['hyper_link']); ?></span>
                      <?php endif; ?>
                    </div>
                  <?php endif; ?>
                </div>
              </div>
              <div class="banner-item-actions">
                <span class="btn btn-outline-primary btn-sm banner-item-action-btn button-edit"
                  title="Edit Banner"
                  data-id="<?php echo e(Hashids::encode($banner->id)); ?>"
                  data-title="<?php echo e($banner->title ?? ''); ?>" data-sub_title="<?php echo e($banner->sub_title ?? ''); ?>"
                  data-hyper="<?php echo e($settings['hyper_link'] ?? ''); ?>" data-alt="<?php echo e($settings['alt_text'] ?? ''); ?>"
                  data-image="<?php echo e($settings['image'] ?? ''); ?>" data-hoverimage="<?php echo e($settings['hover_image'] ?? ''); ?>"
                  data-product_sku="<?php echo e($settings['product_sku'] ?? ''); ?>"
                  data-content="<?php echo e($settings['content'] ?? ''); ?>" data-btn_text="<?php echo e($settings['btn_text'] ?? ''); ?>"
                  data-btn_color="<?php echo e($settings['btn_color'] ?? ''); ?>"
                  data-skip_btn_text="<?php echo e($settings['skip_btn_text'] ?? ''); ?>"
                  data-skip_btn_color="<?php echo e($settings['skip_btn_color'] ?? ''); ?>"
                  data-bg_color="<?php echo e($settings['bg_color'] ?? ''); ?>" data-custom_order="<?php echo e($banner->custom_order); ?>"
                  data-option="<?php echo e(json_encode($settings['options'] ?? [])); ?>"
                  data-single_option="<?php echo e($settings['single_option'] ?? ''); ?>">
                  <i class="ri-pencil-line"></i>
                </span>
                <span class="btn btn-outline-danger btn-sm banner-item-action-btn button-delete"
                  title="Delete Banner"
                  data-id="<?php echo e(Hashids::encode($banner->id)); ?>">
                  <i class="ri-delete-bin-line"></i>
                </span>
              </div>
            </li>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ol>
      </div>

      <div class="banner-edit-footer">
        <a href="<?php echo e(route('admin.banners')); ?>" title="Back"
          class="btn btn-light btn-sm d-inline-flex align-items-center gap-1">
          <i class="ri-arrow-left-line"></i>
          <span>Back to Banners</span>
        </a>
        <?php if($customBanners->count() > 2): ?>
          <button id="saveOrderBtn" class="btn btn-primary btn-sm px-3">
            <i class="ri-sort-desc me-1"></i>Save Order
          </button>
        <?php endif; ?>
      </div>
    </div>
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-scripts'); ?>
  <script src="<?php echo e(asset('/public/common/js/custom_input.js?v=' . time())); ?>"></script>
  <script src="<?php echo e(asset('/public/backend/assetss/js/jquery.validate.min.js')); ?>"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/additional-methods.min.js"></script>
  <script src="<?php echo e(asset('/public/common/js/nestable.min.js?v=' . time())); ?>"></script>
  <script src="<?php echo e(asset('/public/backend/assetss/js/ckeditor5.js')); ?>"></script>
  <script src="<?php echo e(asset('/public/backend/assetss/select2/select2.min.js')); ?>"></script>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const input = document.getElementById('bannerImageInput_book_collection_banner');
      const preview = document.getElementById('bannerImagePreview');
      const editor = document.querySelector('.hotspot-editor');
      const container = document.getElementById('hotspotContainer');
      const hotspotData = document.getElementById('hotspotData');
      if (!input || !preview || !editor || !container || !hotspotData) return;
      let hotspots = [];

      // Preview the image on change
      input.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (!file) return;

        const reader = new FileReader();
        reader.onload = function(event) {
          preview.src = event.target.result;
          editor.style.display = 'inline-block';
          hotspots = []; // reset hotspots when new image is chosen
          container.innerHTML = '';
          hotspotData.value = '';
        };
        reader.readAsDataURL(file);
      });

      // Add hotspot on image click
      preview.addEventListener('click', function(e) {
        const rect = preview.getBoundingClientRect();
        const x = e.clientX - rect.left;
        const y = e.clientY - rect.top;

        const leftPercent = (x / rect.width) * 100;
        const topPercent = (y / rect.height) * 100;

        const sku = prompt('Enter Product SKU:');
        if (!sku) return;

        const spot = {
          product_sku: sku,
          top: topPercent.toFixed(2) + '%',
          left: leftPercent.toFixed(2) + '%'
        };

        hotspots.push(spot);
        updateHotspots();
      });

      // Update hotspot display and hidden input
      function updateHotspots() {
        container.innerHTML = '';
        hotspots.forEach((spot, index) => {
          const div = document.createElement('div');
          div.className = 'hotspot';
          div.style.top = spot.top;
          div.style.left = spot.left;
          div.title = `SKU: ${spot.product_sku}`;
          div.addEventListener('contextmenu', function(e) {
            e.preventDefault();
            hotspots.splice(index, 1);
            updateHotspots();
          });
          container.appendChild(div);
        });
        hotspotData.value = JSON.stringify(hotspots);
      }

      // Restore saved hotspots when editing an existing banner
      const existing = hotspotData.value ? JSON.parse(hotspotData.value) : null;
      if (existing && Array.isArray(existing) && existing.length > 0) {
        editor.style.display = 'inline-block';
        hotspots = existing;
        updateHotspots();
      }
    });



    $('#optionInput').select2({
      placeholder: 'Select Categories',
      // maximumSelectionLength: 4 // Restrict to 4 selections
    });

    $('#singleOptionInput').select2({
      placeholder: 'Select Category',
      // maximumSelectionLength: 4 // Restrict to 4 selections
    });
    $.validator.addMethod("imageSize", (value, element, param) => {
      if (!element.files.length || !$(element).data('size')) return true;
      const [width, height] = $(element).data('size').split('x').map(s => parseInt(s.trim()));
      const file = element.files[0];
      const img = new Image();
      const deferred = $.Deferred();
      img.onload = () => deferred.resolve(img.width === width && img.height === height);
      img.onerror = () => deferred.resolve(false);
      img.src = URL.createObjectURL(file);
      return deferred.promise();
    }, (params, element) => `Image size must be exactly ${$(element).data('size')}`);

    const ckeditor5Instances = {};
    const contentElement = document.querySelector('#content');
    if (contentElement) {
      ClassicEditor.create(contentElement, {
        toolbar: ['heading', '|', 'bold', 'italic', 'link', 'bulletedList', 'numberedList', '|', 'blockQuote',
          'insertTable', 'undo', 'redo', '|', 'sourceEditing'
        ],
        sourceEditing: {
          allowedTags: true
        },
        htmlSupport: {
          allow: [{
            name: /.*/,
            attributes: true,
            classes: true,
            styles: true
          }]
        }
      }).then(editor => {
        ckeditor5Instances.content = editor;
        editor.ui.view.editable.element.style.height = '300px';
      }).catch(error => console.error('CKEditor error:', error));
    }

    const imageInput = document.getElementById('imageInput');
    if (imageInput) {
      imageInput.addEventListener('change', ({
        target: {
          files
        }
      }) => {
        const wrapper = document.getElementById('imagePreviewWrapper');
        const preview = document.getElementById('imagePreview');
        if (files[0]) {
          const reader = new FileReader();
          reader.onload = ({
            target: {
              result
            }
          }) => {
            preview.src = result;
            wrapper.style.display = 'block';
          };
          reader.readAsDataURL(files[0]);
        } else {
          wrapper.style.display = 'none';
        }
      });
    }

    const hoverImageInput = document.getElementById('hoverImageInput');
    if (hoverImageInput) {
      hoverImageInput.addEventListener('change', ({
        target: {
          files
        }
      }) => {
        const wrapper = document.getElementById('hoverImagePreviewWrapper');
        const preview = document.getElementById('hoverImagePreview');
        if (files[0]) {
          const reader = new FileReader();
          reader.onload = ({
            target: {
              result
            }
          }) => {
            preview.src = result;
            wrapper.style.display = 'block';
          };
          reader.readAsDataURL(files[0]);
        } else {
          wrapper.style.display = 'none';
        }
      });
    }

    document.addEventListener('DOMContentLoaded', () => {
      const form = document.getElementById('addBannerForm');
      const toggleBtn = document.getElementById('toggleFormBtn');
      const cancelBtn = document.getElementById('cancelFormBtn');

      toggleBtn.addEventListener('click', () => {
        form.classList.toggle('d-none');
        form.reset();
        $('#bannerId, #customOrderInput, #imagePreviewWrapper, #hoverImagePreviewWrapper, #imageExistingInput, #hoverImageExistingInput')
          .val('').hide();
        <?php if(!empty($bannerConfig['speed'])): ?>
          document.getElementById('globalSpeedInput').value = '<?php echo e($globalSpeed); ?>';
        <?php endif; ?>
        if (ckeditor5Instances.content) ckeditor5Instances.content.setData('');
        else $('#content').val('');
      });

      cancelBtn.addEventListener('click', () => {
        form.classList.add('d-none');
        form.reset();
        $('#imagePreviewWrapper').hide();
        $('#hoverImagePreviewWrapper').hide();
        $('#imagePreview, #imageExistingInput, #hoverImagePreview, #hoverImageExistingInput').val('');
        if (ckeditor5Instances.content) ckeditor5Instances.content.setData('');
        else $('#content').val('');
      });

      $("#addBannerForm").validate({
        rules: {
          <?php if(!empty($bannerConfig['title'])): ?>
            title: {
              required: true,
              maxlength: 255
            },
          <?php endif; ?>
          <?php if(!empty($bannerConfig['sub_title'])): ?>
            sub_title: {
              required: true,
              maxlength: 255
            },
          <?php endif; ?>
          <?php if(!empty($bannerConfig['hyper_link'])): ?>
            hyper_link: {
              url: true
            },
          <?php endif; ?>
          <?php if(!empty($bannerConfig['image'])): ?>
            image: {
              <?php if(empty($customBanners->first())): ?>
                required: true,
              <?php endif; ?>
              extension: "jpg|jpeg|png|webp|gif",
              imageSize: false
            },
          <?php endif; ?>
          <?php if(!empty($bannerConfig['hover_image'])): ?>
            hover_image: {
              <?php if(empty($customBanners->first())): ?>
                required: true,
              <?php endif; ?>
              extension: "jpg|jpeg|png|webp|gif",
              imageSize: false
            },
          <?php endif; ?>
          <?php if(!empty($bannerConfig['alt_text'])): ?>
            alt_text: {
              maxlength: 255
            },
          <?php endif; ?>
          <?php if(in_array($key, ['hover_card', 'four_hover_cards'])): ?>
            product_sku: {
              maxlength: 100
            },
            btn_text: {
              maxlength: 100
            },
            content: {
              minlength: 10
            },
          <?php elseif(in_array($key, ['block_wrap', 'sale_block_fullwidth'])): ?>
            btn_text: {
                maxlength: 100
              },
              content: {
                minlength: 10
              },
          <?php elseif(in_array($key, ['subscribe_banner', 'flow_banner', 'hero', 'About_banners'])): ?>
            content: {
                minlength: 10
              },
          <?php elseif(in_array($key, ['app_journey_screen'])): ?>
            skip_btn_text: {
                maxlength: 100
              },
          <?php endif; ?>
          'option[]': {
            required: true,
            maxlength: 4
          },
          single_option: {
            required: true
          }
        },
        messages: {
          'option[]': {
            required: "Please select at least one category",
            maxlength: "You can select up to 4 categories only"
          },
          'single_option': {
            required: "Please select a category",

          },
          title: {
            required: "Title is required",
            maxlength: "Title cannot exceed 255 characters"
          },
          sub_title: {
            required: "Sub Title is required",
            maxlength: "Sub Title cannot exceed 255 characters"
          },
          hyper_link: {
            url: "Please enter a valid URL"
          },
          image: {
            required: "Please upload an image.",
            extension: "Only jpg, jpeg, png, webp, gif files allowed."
          },
          alt_text: {
            maxlength: "Alt Text cannot exceed 255 characters"
          },
          product_sku: {
            maxlength: "Product SKU cannot exceed 100 characters"
          },
          btn_text: {
            maxlength: "Button Text cannot exceed 100 characters"
          },
          skip_btn_text: {
            maxlength: "Skip Button Text cannot exceed 100 characters"
          },
          content: {
            minlength: "Content must be at least 10 characters long"
          }
        },
        errorElement: 'span',
        errorClass: 'text-danger',
        highlight: element => $(element).addClass('is-invalid'),
        unhighlight: element => $(element).removeClass('is-invalid'),
        errorPlacement: function(error, element) {
          if (element.attr("name") === "option[]") {
            error.insertAfter(element.next('.select2-container'));
          } else {
            error.insertAfter(element.type === "file" ? element.parent() : element);
          }
        },

        submitHandler: form => {
          fetch(`<?php echo e(route('admin.banners.store')); ?>`, {
              method: 'POST',
              headers: {
                'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                'Accept': 'application/json'
              },
              body: new FormData(form)
            })
            .then(async res => {
              let data;

              try {
                data = await res.clone().json();
              } catch (err) {
                const html = await res.text();
                console.error('Non-JSON response:', html);
                swalNotify('Error', 'Unexpected server response. Please reload the page.', 'error');
                return;
              }

              if (!res.ok) {
                if (res.status === 422) {
                  const errors = data.errors;

                  $(form).find('.is-invalid').removeClass('is-invalid');
                  $(form).find('.invalid-feedback').remove();

                  // Display field errors
                  for (const field in errors) {
                    const input = $(`[name="${field}"]`);
                    input.addClass('is-invalid');

                    if (input.next('.invalid-feedback').length === 0) {
                      input.after(`<span class="invalid-feedback d-block">${errors[field][0]}</span>`);
                    }
                  }

                  swalNotify('Validation Error', Object.values(errors).flat()[0], 'error');
                } else {
                  swalNotify('Error', data.message || 'Something went wrong', 'error');
                }

                throw new Error('Request failed');
              }

              swalNotify('Success', data.message, 'success');
              location.reload();
            })
            .catch(err => {
              console.error(err);
            });
        }
      });



      $('.button-edit').on('click', function() {
        const btn = $(this);
        const settings = btn.data('settings') ? JSON.parse(btn.attr('data-settings')) : {};
        const key = '<?php echo e($key); ?>';
        // Handle coordinates image preview

        $('#bannerId').val(btn.data('id'));
        $('#titleInput').val(btn.data('title'));
        $('#subTitleInput').val(btn.data('sub_title'));
        $('#hyperlinkInput').val(btn.data('hyper'));
        // $('#globalSpeedInput').val(btn.data('speed'));
        $('#altTextInput').val(btn.data('alt'));
        $('#customOrderInput').val(btn.data('custom_order'));
        $('#productSkuInput').val(btn.data('product_sku') ?? '');
        $('#btnTextInput').val(btn.data('btn_text') ?? '');
        $('#btnColorInput').val(btn.data('btn_color') ?? '#000000');
        $('#skipbtnTextInput').val(btn.data('skip_btn_text') ?? '');
        $('#skipbtnColorInput').val(btn.data('skip_btn_color') ?? '#000000');
        $('#backgroundColorInput').val(btn.data('bg_color') ?? '#000000');
        if (ckeditor5Instances.content) ckeditor5Instances.content.setData(btn.data('content') ?? '');
        else $('#content').val(btn.data('content') ?? '');

        // Handle Select2 for categories
        const options = btn.data('option') || [];
        $('#optionInput').val(options).trigger('change');
        $('#singleOptionInput').val(btn.data('single_option')).trigger('change');

        const imageName = btn.data('image');
        const hoverImageName = btn.data('hoverimage');
        if (imageName) {
          $('#imagePreview').attr('src', `<?php echo e(asset('public/uploads/banners')); ?>/${imageName}`);
          $('#imagePreviewWrapper, #imageExistingInput').val(imageName).show();
        } else {
          $('#imagePreviewWrapper, #imageExistingInput').val('').hide();
        }
        if (hoverImageName) {
          $('#hoverImagePreview').attr('src', `<?php echo e(asset('public/uploads/banners')); ?>/${hoverImageName}`);
          $('#hoverImagePreviewWrapper, #hoverImageExistingInput').val(hoverImageName).show();
        } else {
          $('#hoverImagePreviewWrapper, #hoverImageExistingInput').val('').hide();
        }
        $('#addBannerForm').removeClass('d-none');
        document.getElementById('addBannerForm')?.scrollIntoView({
          behavior: 'smooth',
          block: 'nearest'
        });
      });

      $('.button-delete').on('click', function() {
        swalConfirm("Are you sure?", "You won't be able to revert this!").then(result => {
          if (result.isConfirmed) {
            $.ajax({
              url: '<?php echo e(route('admin.banners.delete', ':id')); ?>'.replace(':id', $(this).data(
                'id')),
              method: 'POST',
              data: {
                id: $(this).data('id'),
                _token: '<?php echo e(csrf_token()); ?>'
              },
              success: ({
                message
              }) => {
                swalNotify('Success', message || 'Banner deleted successfully.', 'success');
                location.reload();
              },
              error: () => swalNotify('Error', 'Failed to delete banner.', 'error')
            });
          }
        });
      });

      const globalSpeedForm = document.getElementById('globalSpeedForm');



      $("#globalSpeedForm").validate({
        rules: {
          <?php if(!empty($banner_config_speed)): ?>
            speed: {
              required: true,
              digits: true,
              min: 1,
              max: 10,
              pattern: /^[1-9]$|^10$/
            },
          <?php endif; ?>
        },

        messages: {
          speed: {
            required: "Speed is required",
            digits: "Speed must be a number",
            min: "Minimum value is 1.",
            max: "Maximum value is 10.",
            pattern: "Leading zeros are not allowed."
          },
        },
        errorElement: 'span',
        errorClass: 'text-danger',
        highlight: element => $(element).addClass('is-invalid'),
        unhighlight: element => $(element).removeClass('is-invalid'),
        errorPlacement: (error, element) => error.insertAfter(element.type === "file" ? element.parent() :
          element),
        submitHandler: form => {
          const formData = new FormData(form);

          fetch("<?php echo e(route('admin.banners.save-speed')); ?>", {
              method: 'POST',
              headers: {
                'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
              },
              body: formData
            })
            .then(response => response.json())
            .then(data => {
              swalNotify('Success', 'Banner speed updated.', 'success');
            })
            .catch(error => {
              swalNotify('Error', 'Banner speed update failed.', 'error');
            });
        }
      });



      const globalFourHoverTitleForm = document.getElementById('globalFourHoverTitleForm');



      $("#globalFourHoverTitleForm").validate({
        rules: {
          <?php if(!empty($banner_four_hover_card_title)): ?>
            title: {
              required: true,

              maxlength: 255
              // min: 1,
              // max: 10,
              // pattern: /^[1-9]$|^10$/
            },
          <?php endif; ?>
        },

        messages: {
          title: {
            required: "Title is required",
            maxlength: "Title cannot exceed 255 characters"
          },
        },
        errorElement: 'span',
        errorClass: 'text-danger',
        highlight: element => $(element).addClass('is-invalid'),
        unhighlight: element => $(element).removeClass('is-invalid'),
        errorPlacement: (error, element) => error.insertAfter(element.type === "file" ? element.parent() :
          element),
        submitHandler: form => {
          const formData = new FormData(form);

          fetch("<?php echo e(route('admin.banners.save-global-title')); ?>", {
              method: 'POST',
              headers: {
                'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
              },
              body: formData
            })
            .then(response => response.json())
            .then(data => {
              swalNotify('Success', 'Main Title updated.', 'success');
            })
            .catch(error => {
              swalNotify('Error', 'Main Title update failed.', 'error');
            });
        }
      });



      $('#bannerListContainer').nestable({
        maxDepth: 1
      });

      $('#saveOrderBtn').on('click', () => {
        const order = $('#bannerListContainer').nestable('serialize').map(item => item.id);
        $.ajax({
          url: '<?php echo e(route('admin.banners.update-order')); ?>',
          method: 'POST',
          headers: {
            'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
          },
          data: {
            custom_order: order
          },
          success: () => swalNotify('Success', 'Banner order updated.', 'success'),
          error: () => swalNotify('Error', 'Order update failed.', 'error')
        });
      });
    });
  </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('backend.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\foodtruck\resources\views/backend/pages/content-manage/custom-banners/show.blade.php ENDPATH**/ ?>