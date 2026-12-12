<?php $__env->startSection('page-styles'); ?>
  <link rel="stylesheet" href="<?php echo e(asset('/public/common/css/nestable.min.css')); ?>">
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
  <?php if (isset($component)) { $__componentOriginal269900abaed345884ce342681cdc99f6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal269900abaed345884ce342681cdc99f6 = $attributes; } ?>
<?php $component = App\View\Components\Breadcrumb::resolve(['pageTitle' => $pageTitle,'skipLevels' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
  <?php if (isset($component)) { $__componentOriginaldf2bb9eed5bc9ae97b9974feef3c4a24 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginaldf2bb9eed5bc9ae97b9974feef3c4a24 = $attributes; } ?>
<?php $component = App\View\Components\BasicCard::resolve(['cardHeader' => $cardHeader] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('basic-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\BasicCard::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <div class="menu-builder-shell">
      <div class="row g-3 menu-builder-grid">
        <div class="col-lg-4 col-md-12">
          <div class="menu-builder-panel">
            <form id="menu-add">
              <div class="menu-builder-panel-head">
                <div>
                  <h5 class="menu-builder-panel-title">Add Menu Item</h5>
                  <p class="menu-builder-panel-subtitle">Create a custom link or select an active category.</p>
                </div>
              </div>

              <div class="menu-builder-type-toggle mb-3">
                <label class="menu-builder-radio-card" for="radioCustom">
                  <input class="form-check-input" type="radio" name="radioDefault" id="radioCustom" checked>
                  <span>Custom Link</span>
                </label>
                <label class="menu-builder-radio-card" for="radioCategory">
                  <input class="form-check-input" type="radio" name="radioDefault" id="radioCategory">
                  <span>Category</span>
                </label>
              </div>

              <div id="addCustomContainer">
                <div class="mb-3 required">
                  <label for="addInputName" class="form-label">Name</label>
                  <input type="text" class="form-control" id="addInputName" placeholder="e.g. Featured Deals">
                </div>
                <div class="mb-3 required">
                  <label for="addInputSlug" class="form-label">Link</label>
                  <input type="text" class="form-control" id="addInputSlug" placeholder="e.g. featured-deals">
                </div>
              </div>

              <div class="mb-3" id="addCategoryContainer" style="display: none;">
                <label for="parent_category" class="form-label">Parent Category</label>
                <select name="parent_category" id="parent_category" class="form-select select2">
                  <option value="">Select Category</option>
                  <?php echo renderCategoryOptions($categories, 0); ?>

                </select>
                <div id="parent_id-error-container"></div>
              </div>

              <button type="submit" class="btn btn-primary btn-sm w-100 menu-builder-submit-btn">
                <i class="ri-add-line me-1"></i>Add Item
              </button>
            </form>

            <form id="menu-editor" style="display: none;">
              <div class="menu-builder-panel-head">
                <div>
                  <h5 class="menu-builder-panel-title">
                    Editing <span id="currentEditName" class="menu-builder-editing-badge"></span>
                  </h5>
                  <p class="menu-builder-panel-subtitle">Update the label or URL slug and click Save.</p>
                </div>
              </div>
              <div class="mb-3 required">
                <label for="editInputName" class="form-label">Name</label>
                <input type="text" class="form-control" id="editInputName" placeholder="Item name" required>
              </div>
              <div class="mb-3 required">
                <label for="editInputSlug" class="form-label">Link</label>
                <input type="text" class="form-control" id="editInputSlug" placeholder="item-link">
              </div>
              <div class="d-flex align-items-center gap-2">
                <button type="submit" class="btn btn-primary btn-sm px-3">
                  <i class="ri-check-line me-1"></i>Save
                </button>
                <button type="button" class="btn btn-light btn-sm px-3" id="cancelEdit">Cancel</button>
              </div>
            </form>
          </div>
        </div>

        <div class="col-lg-8 col-md-12">
          <div class="menu-builder-panel menu-builder-tree-panel">
            <div class="menu-builder-panel-head d-flex justify-content-between align-items-start flex-wrap gap-2">
              <div>
                <h5 class="menu-builder-panel-title">Menu Structure</h5>
                <p class="menu-builder-panel-subtitle">Drag items to reorder or nest up to 3 levels deep.</p>
              </div>
              <span class="menu-builder-limit-badge">
                <i class="ri-information-line"></i>
                <span>Only Top 7 Menus will be displayed</span>
              </span>
            </div>

            <div class="menu-builder-tree-body">
              <div class="loading menu-builder-loading">
                <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                <span>Loading menu...</span>
              </div>

              <div id="menuEmptyState" class="menu-builder-empty d-none">
                <div class="table-empty-card">
                  <div class="table-empty-icon">
                    <i class="ri-menu-add-line"></i>
                  </div>
                  <h6 class="table-empty-title">No Menu Items Yet</h6>
                  <p class="table-empty-desc">Use the form on the left to add a custom link or category to your navigation menu.</p>
                </div>
              </div>

              <div class="cf nestable-lists">
                <div class="dd" id="nestable">
                  <ol class="dd-list"></ol>
                </div>
              </div>
            </div>

            <div class="output-container menu-builder-tree-footer">
              <textarea id="nestable-output" class="form-control" style="display: none"></textarea>
              <span class="menu-builder-footer-hint">Changes take effect on the storefront after saving.</span>
              <button id="save-menu" class="btn btn-primary btn-sm px-3">
                <i class="ri-save-line me-1"></i>Save Menu
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
   <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginaldf2bb9eed5bc9ae97b9974feef3c4a24)): ?>
<?php $attributes = $__attributesOriginaldf2bb9eed5bc9ae97b9974feef3c4a24; ?>
<?php unset($__attributesOriginaldf2bb9eed5bc9ae97b9974feef3c4a24); ?>
<?php endif; ?>
<?php if (isset($__componentOriginaldf2bb9eed5bc9ae97b9974feef3c4a24)): ?>
<?php $component = $__componentOriginaldf2bb9eed5bc9ae97b9974feef3c4a24; ?>
<?php unset($__componentOriginaldf2bb9eed5bc9ae97b9974feef3c4a24); ?>
<?php endif; ?>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('page-scripts'); ?>
  <script src="<?php echo e(asset('/public/common/js/custom_input.js?v=' . time())); ?>"></script>
  <script src="<?php echo e(asset('/public/common/js/nestable.min.js?v=' . time())); ?>"></script>
  <script>
    $(() => {
      const $nestable = $('#nestable');
      const $output = $('#nestable-output');
      const $menuAdd = $('#menu-add');
      const $menuEditor = $('#menu-editor');
      const $editInputName = $('#editInputName');
      const $editInputSlug = $('#editInputSlug');
      const $currentEditName = $('#currentEditName');
      const $loading = $('.loading');
      let newIdCount = 1;
      let categoryList = <?php echo $categories; ?>;

      $('input[name="radioDefault"]').on('click', function() {
        const isCategory = this.id === 'radioCategory';
        $('#addCategoryContainer').toggle(isCategory);
        $('#addCustomContainer').toggle(!isCategory);
        $('#addInputName, #addInputSlug').prop('disabled', isCategory);
      });

      const syncEmptyState = () => {
        $('#menuEmptyState').toggleClass('d-none', $nestable.find('.dd-item').length > 0);
      };

      const updateOutput = () => {
        syncEmptyState();
        return window.JSON ?
          $output.val(JSON.stringify($nestable.nestable('serialize'))) :
          swalNotify('Error', 'JSON not supported', 'error');
      };

      const initNestable = () => {
        $nestable.nestable({
          maxDepth: 3
        }).on('change', updateOutput);
        $nestable.off('click', '.button-delete, .button-edit')
          .on('click', '.button-delete', e => deleteItem($(e.currentTarget).data('owner-id')))
          .on('click', '.button-edit', e => prepareEdit($(e.currentTarget).data('owner-id')));
        updateOutput();
      };

      const loadMenuItems = () => $.get("<?php echo e(route('admin.menu-builder.items')); ?>")
        .done(response => {
          $('#nestable > .dd-list').html(response);
          $loading.hide();
          initNestable();
        })
        .fail(xhr => {
          console.error('Load failed:', xhr.responseText);
          swalNotify('Error', 'Failed to load menu items', 'error');
          $loading.hide();
        });

      const deleteItem = ownerId => {
        const $target = $nestable.find(`[data-id="${ownerId}"]`);
        if (!$target.length) return console.error('Target not found:', ownerId);
        swalConfirm("Are you sure?", "This will delete sub-menu items too").then(
          result => result.isConfirmed && $target.fadeOut(() => $target.remove() && updateOutput())
        );
      };

      const prepareEdit = ownerId => {
        const $target = $nestable.find(`[data-id="${ownerId}"]`);
        $menuAdd.hide();
        $editInputName.val($target.data('name'));
        $editInputSlug.val($target.data('slug'));
        $currentEditName.text($target.data('name'));
        $menuEditor.data('owner-id', ownerId).fadeIn();
      };

      const editItem = e => {
        e.preventDefault();
        const $target = $nestable.find(`[data-id="${$menuEditor.data('owner-id')}"]`);
        $target.data({
            name: $editInputName.val(),
            slug: $editInputSlug.val()
          })
          .find('> .dd-handle').text($editInputName.val());
        $menuEditor.hide();
        $menuAdd.show();
        updateOutput();
        swalNotify('Success', 'Menu item updated', 'success');
      };

      const addItem = e => {
        e.preventDefault();
        const isCustom = $('#radioCustom').is(':checked');
        $('#addInputName, #addInputSlug').prop('disabled', !isCustom);

        const topLevelItems = $nestable.find('.dd-list').first().children('.dd-item').length;
        if (topLevelItems >= 7) {
          swalNotify('Error', 'Only 7 top-level Menus will appear', 'error');
        }
        let newName, newSlug;
        if (isCustom) {
          newName = $('#addInputName').val().trim();
          newSlug = $('#addInputSlug').val().trim();
          if (!newName || !newSlug) return swalNotify('Error', 'Name and Link is required', 'error');
          if (isDuplicate(newName, newSlug)) return swalNotify('Error', 'Name and Slug must be unique', 'error');
        } else {
          const $selected = $('#parent_category option:selected');
          newName = cleanText($selected.text());
          newSlug = $selected.data('slug');
          if (!newSlug) return swalNotify('Error', 'Select a category', 'error');
          if (isDuplicate(newName, newSlug)) return swalNotify('Error', 'Name and Slug must be unique', 'error');
        }

        const findCategoryBySlug = (slug, categories) =>
          categories.reduce((found, cat) =>
            found || (cat.slug === slug ? cat : cat.children ? findCategoryBySlug(slug, cat.children) : null),
            null
          );

        const generateCategoryHtml = (category, isNew = true) => {
          const newId = `new-${newIdCount++}`;
          let html = `
            <li class="dd-item" data-id="${newId}" data-name="${category.title}" data-slug="${category.slug}" data-new="${isNew ? 1 : 0}" data-deleted="0">
              <div class="dd-handle">${category.title}</div>
              <span class="button-edit btn btn-success btn-sm" title="Edit" data-owner-id="${newId}"><i class="ri-pencil-line"></i></span>
              <span class="button-delete btn btn-danger btn-sm" title="Delete" data-owner-id="${newId}"><i class="ri-delete-bin-line"></i></span>
          `;
          if (category.children?.length) {
            html += '<ol class="dd-list">' + category.children.map(child => generateCategoryHtml(child, isNew))
              .join('') + '</ol>';
          }
          return html + '</li>';
        };

        const category = isCustom ? {
          title: newName,
          slug: newSlug,
          children: []
        } : findCategoryBySlug(newSlug, categoryList);
        if (!category) return swalNotify('Error', 'Category not found', 'error');

        $nestable.find('.dd-list').first().append(generateCategoryHtml(category));
        initNestable();
        $menuAdd[0].reset();
        if (!isCustom) $('#radioCategory').prop('checked', true).trigger('change');
        swalNotify('Success', 'Menu item added', 'success');
      };

      const cleanText = text => text.replace(/^(\s| )*-+(\s| )+/, '').replace(/\s*\(.*?\)\s*$/, '').trim();

      const isDuplicate = (name, slug) => {
        let isDuplicate = false;
        $nestable.find('.dd-item').each((_, item) => {
          const $item = $(item);
          if ($item.data('name') === name || $item.data('slug') === slug) {
            isDuplicate = true;
            return false;
          }
        });
        return isDuplicate;
      };

      const saveMenu = () => $.ajax({
        url: "<?php echo e(route('admin.menu-builder.save')); ?>",
        method: 'POST',
        data: {
          _token: '<?php echo e(csrf_token()); ?>',
          menu: JSON.stringify($nestable.nestable('serialize'))
        },
        success: () => {
          swalNotify('Success', 'Menu saved', 'success');
          loadMenuItems();
        },
        error: () => swalNotify('Error', 'Failed to save menu', 'error')
      });

      $('#cancelEdit').on('click', () => $menuEditor.hide() && $menuAdd.show());
      $menuEditor.on('submit', editItem);
      $menuAdd.on('submit', addItem);
      $('#save-menu').on('click', saveMenu);
      loadMenuItems();
    });
  </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('backend.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\foodtruck\resources\views/backend/pages/content-manage/menu-builder/index.blade.php ENDPATH**/ ?>