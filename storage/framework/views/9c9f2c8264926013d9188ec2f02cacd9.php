<?php $__env->startSection('page-styles'); ?>
  <link href="<?php echo e(asset('/public/backend/assetss/select2/select2.min.css')); ?>" rel="stylesheet" />
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
  <?php
    $isEdit = !empty($post->id);
  ?>

  <?php if (isset($component)) { $__componentOriginal269900abaed345884ce342681cdc99f6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal269900abaed345884ce342681cdc99f6 = $attributes; } ?>
<?php $component = App\View\Components\Breadcrumb::resolve(['pageTitle' => $pageTitle,'skipLevels' => $isEdit ? [1] : []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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

  <div class="post-form-shell">
    <div class="card card-h-100">
      <div class="card-header post-form-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div class="w-100">
          <div class="d-flex align-items-center flex-wrap gap-2">
            <h4 class="order-detail-title m-0"><?php echo e($cardHeader); ?></h4>
            <span class="badge order-status-badge <?php echo e($isEdit ? 'badge-info-lighten' : 'badge-success-lighten'); ?>">
              <?php echo e($isEdit ? 'Editing Post' : 'New Draft'); ?>

            </span>
          </div>
          <div class="order-detail-meta mt-1">
            <span>Compose a clean title, URL-friendly lowercase slug, and rich article content.</span>
          </div>
        </div>
      </div>

      <form id="postForm" novalidate>
        <?php echo csrf_field(); ?>
        <div class="card-body">
          <div class="row g-3">
            <div class="col-md-6">
              <div class="required">
                <label for="title" class="form-label">Post Title</label>
                <div class="shipment-input-icon-wrap">
                  <i class="ri-article-line shipment-field-icon"></i>
                  <input type="text" name="title" id="title" class="form-control"
                    placeholder="e.g. Top 5 Street Food Tacos"
                    value="<?php echo e($post->title ?? ''); ?>" required>
                </div>
                <div id="title-error-container"></div>
              </div>
            </div>

            <div class="col-md-6">
              <div class="required">
                <label for="slug" class="form-label">Slug</label>
                <div class="shipment-input-icon-wrap">
                  <i class="ri-link shipment-field-icon"></i>
                  <input type="text" name="slug" id="slug" class="form-control lowercase-slug"
                    placeholder="e.g. top-5-street-food-tacos"
                    value="<?php echo e($post->slug ?? ''); ?>" required>
                </div>
                <div class="post-field-hint">Lowercase letters, numbers, and hyphens only.</div>
                <div id="slug-error-container"></div>
              </div>
            </div>

            <div class="col-12">
              <div>
                <div class="d-flex justify-content-between align-items-center mb-1">
                  <label for="content" class="form-label mb-0">Content</label>
                  <span class="post-field-hint mt-0">Rich text &amp; HTML source supported</span>
                </div>
                <div class="post-editor-wrap">
                  <textarea name="content" id="content" class="form-control" rows="8"><?php echo e($post->content ?? ''); ?></textarea>
                </div>
                <div id="content-error-container"></div>
              </div>
            </div>
          </div>
        </div>

        <div class="card-footer order-detail-footer d-flex justify-content-between align-items-center flex-wrap gap-2">
          <a href="<?php echo e(route('admin.posts')); ?>"
            class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-1 order-footer-back-btn">
            <i class="ri-arrow-left-line font-15"></i>
            <span>Back</span>
          </a>
          <button type="submit" id="postSubmitBtn"
            class="btn btn-sm btn-dark d-inline-flex align-items-center gap-1 post-submit-btn">
            <i class="ri-check-line font-15"></i>
            <span><?php echo e($isEdit ? 'Update Post' : 'Save Post'); ?></span>
          </button>
        </div>
      </form>
    </div>
  </div>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('page-scripts'); ?>
  <script src="<?php echo e(asset('/public/backend/assetss/js/jquery.validate.min.js')); ?>"></script>
  <script src="<?php echo e(asset('/public/common/js/custom_input.js?v=1' . time())); ?>"></script>
  <script src="<?php echo e(asset('/public/backend/assetss/js/ckeditor5.js')); ?>"></script>
  <script>
    const postData = <?php echo json_encode($post ?? [], 15, 512) ?>;
    let ckeditor5Instances = {};
    const editorFields = ['content'];

    editorFields.forEach(field => {
      const el = document.getElementById(field);
      if (el && typeof ClassicEditor !== 'undefined') {
        ClassicEditor.create(el, {
          toolbar: [
            'heading', '|',
            'bold', 'italic', 'link', 'bulletedList', 'numberedList', '|',
            'blockQuote', 'insertTable', 'undo', 'redo', '|',
            'sourceEditing'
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
        })
        .then(editor => {
          ckeditor5Instances[field] = editor;
          editor.ui.view.editable.element.style.minHeight = '320px';

          const existingContent = postData[field] ?? '';
          editor.setData(existingContent);
        })
        .catch(error => {
          console.error(`CKEditor error on ${field}:`, error);
        });
      }
    });

    function reloadCKEditorDataFromProduct() {
      Object.keys(ckeditor5Instances).forEach(field => {
        const content = postData[field] ?? '';
        ckeditor5Instances[field].setData(content);
      });
    }

    $(function() {
      const postStoreUrl = `<?php echo e(rtrim(request()->getBaseUrl(), '/') . route('admin.posts.store', [], false)); ?>`;
      const postUpdateUrlTemplate = `<?php echo e(rtrim(request()->getBaseUrl(), '/') . route('admin.posts.update', ':id', false)); ?>`;
      const formID = `<?php echo e(Hashids::encode($post->id ?? '')); ?>`;

      // Auto-fill slug cleanly on create until admin manually edits slug
      const $titleInput = $('#title');
      const $slugInput = $('#slug');
      let slugManuallyEdited = Boolean($.trim($slugInput.val()));

      $slugInput.on('input', function() {
        slugManuallyEdited = $.trim($(this).val()).length > 0;
      });

      $titleInput.on('input', function() {
        if (formID || slugManuallyEdited) return;
        const generated = $(this).val()
          .toLowerCase()
          .trim()
          .replace(/[^a-z0-9\s-]/g, '')
          .replace(/\s+/g, '-')
          .replace(/-+/g, '-');
        $slugInput.val(generated);
      });

      $.validator.addMethod("lowercase", function(value, element) {
        return this.optional(element) || /^[a-z0-9-]+$/.test(value);
      }, "<?php echo e(__('validation.lowercase', ['attribute' => 'Slug'])); ?>");

      $('#postForm').validate({
        rules: {
          title: {
            required: true,
            minlength: 3,
            maxlength: 255
          },
          slug: {
            required: true,
            maxlength: 255,
            lowercase: true
          },
          content: {
            maxlength: 1000000
          }
        },
        messages: {
          title: {
            required: "<?php echo e(__('validation.required', ['attribute' => 'Post Title'])); ?>",
            minlength: "<?php echo e(__('validation.minlength', ['attribute' => 'Post Title', 'min' => '3'])); ?>",
            maxlength: "<?php echo e(__('validation.maxlength', ['attribute' => 'Post Title', 'max' => '255'])); ?>"
          },
          slug: {
            required: "<?php echo e(__('validation.required', ['attribute' => 'Slug'])); ?>",
            maxlength: "<?php echo e(__('validation.maxlength', ['attribute' => 'Slug', 'max' => '255'])); ?>",
            lowercase: "<?php echo e(__('validation.lowercase', ['attribute' => 'Slug'])); ?>"
          },
          content: {
            maxlength: "<?php echo e(__('validation.maxlength', ['attribute' => 'Long Description', 'max' => '1000000'])); ?>"
          }
        },
        errorElement: "div",
        errorClass: "text-danger small mt-1",
        errorPlacement: function(error, element) {
          const errorContainer = $(`#${element.attr('id')}-error-container`);
          if (errorContainer.length) {
            errorContainer.empty().append(error);
          } else {
            error.insertAfter(element);
          }
        },
        highlight: function(element) {
          $(element).addClass("is-invalid").removeClass("is-valid");
        },
        unhighlight: function(element) {
          $(element).removeClass("is-invalid").addClass("is-valid");
        },
        submitHandler: function(form) {
          if (ckeditor5Instances.content && typeof ckeditor5Instances.content.updateSourceElement === 'function') {
            ckeditor5Instances.content.updateSourceElement();
          }

          const url = formID ? postUpdateUrlTemplate.replace(':id', formID) : postStoreUrl;
          const formData = new FormData(form);
          const $btn = $('#postSubmitBtn');
          $btn.prop('disabled', true);

          $.ajax({
            type: "POST",
            url: url,
            data: formData,
            contentType: false,
            processData: false,
            success: function(response) {
              if (response.success) {
                swalNotify("Success!", response.message, "success");
                $(form).find(".is-valid, .is-invalid").removeClass("is-valid is-invalid");
                if (!formID) {
                  form.reset();
                  slugManuallyEdited = false;
                  if (ckeditor5Instances.content) {
                    ckeditor5Instances.content.setData('');
                  }
                }
              } else {
                swalNotify("Oops!", response.message, "error");
              }
            },
            error: function(error) {
              const msg = error?.responseJSON?.message || "Something went wrong. Please try again.";
              swalNotify("Error!", msg, "error");
            },
            complete: function() {
              $btn.prop('disabled', false);
            }
          });
        }
      });
    });
  </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('backend.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\foodtruck\resources\views/backend/pages/blog-manage/posts/form.blade.php ENDPATH**/ ?>