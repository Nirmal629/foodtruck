<?php $__env->startSection('page-styles'); ?>
  <link href="<?php echo e(asset('/public/backend/assetss/select2/select2.min.css')); ?>" rel="stylesheet" />
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
  <?php
    $isEdit = !empty($blog->id);
    $hasExistingImage = !empty($blog->image);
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

  <div class="post-form-shell blog-form-shell">
    <div class="card card-h-100">
      <div class="card-header post-form-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div class="w-100">
          <div class="d-flex align-items-center flex-wrap gap-2">
            <h4 class="order-detail-title m-0"><?php echo e($cardHeader); ?></h4>
            <span class="badge order-status-badge <?php echo e($isEdit ? 'badge-info-lighten' : 'badge-success-lighten'); ?>">
              <?php echo e($isEdit ? 'Editing Blog' : 'New Blog'); ?>

            </span>
          </div>
          <div class="order-detail-meta mt-1">
            <span>Fill in the blog metadata, rich descriptions, publish schedule, and cover banner image.</span>
          </div>
        </div>
      </div>

      <form id="blogForm" enctype="multipart/form-data" novalidate>
        <?php echo csrf_field(); ?>
        <div class="card-body">
          <div class="row g-3">
            <div class="col-md-6 col-lg-4">
              <div class="required">
                <label for="title" class="form-label">Blog Title</label>
                <div class="shipment-input-icon-wrap">
                  <i class="ri-article-line shipment-field-icon"></i>
                  <input type="text" name="title" id="title" class="form-control"
                    placeholder="e.g. Behind Our Fresh Kitchen"
                    value="<?php echo e($blog->title ?? ''); ?>" required>
                </div>
                <div id="title-error-container"></div>
              </div>
            </div>

            <div class="col-md-6 col-lg-4">
              <div class="required">
                <label for="slug" class="form-label">Slug</label>
                <div class="shipment-input-icon-wrap">
                  <i class="ri-link shipment-field-icon"></i>
                  <input type="text" name="slug" id="slug" class="form-control lowercase-slug"
                    placeholder="e.g. behind-our-fresh-kitchen"
                    value="<?php echo e($blog->slug ?? ''); ?>" required>
                </div>
                <div class="post-field-hint">Lowercase letters, numbers, and hyphens only.</div>
                <div id="slug-error-container"></div>
              </div>
            </div>

            <div class="col-md-12 col-lg-4">
              <div class="required">
                <label for="post_id" class="form-label">Post</label>
                <select name="post_id" id="post_id" class="form-select select2">
                  <option value="">Select a Post</option>
                  <?php $__currentLoopData = $posts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($post->id); ?>" <?php echo e(($blog->post_id ?? '') == $post->id ? 'selected' : ''); ?>>
                      <?php echo e($post->title); ?>

                    </option>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <div id="post_id-error-container"></div>
              </div>
            </div>

            <div class="col-12">
              <div class="required">
                <div class="d-flex justify-content-between align-items-center mb-1">
                  <label for="short_description" class="form-label mb-0">Short Description</label>
                  <span class="post-field-hint mt-0">Brief intro shown on blog cards</span>
                </div>
                <div class="post-editor-wrap blog-editor-compact">
                  <textarea name="short_description" id="short_description" class="form-control" rows="4" required><?php echo e($blog->short_description ?? ''); ?></textarea>
                </div>
                <div id="short_description-error-container"></div>
              </div>
            </div>

            <div class="col-12">
              <div class="required">
                <div class="d-flex justify-content-between align-items-center mb-1">
                  <label for="long_description" class="form-label mb-0">Long Description</label>
                  <span class="post-field-hint mt-0">Full article body &amp; HTML source</span>
                </div>
                <div class="post-editor-wrap">
                  <textarea name="long_description" id="long_description" class="form-control" rows="6" required><?php echo e($blog->long_description ?? ''); ?></textarea>
                </div>
                <div id="long_description-error-container"></div>
              </div>
            </div>

            <div class="col-md-5">
              <div class="mb-3">
                <label for="published_at" class="form-label">Published At</label>
                <div class="shipment-input-icon-wrap">
                  <i class="mdi mdi-calendar-clock-outline shipment-field-icon"></i>
                  <input type="datetime-local" name="published_at" id="published_at" class="form-control blog-datetime-input"
                    value="<?php echo e($blog->published_at ? date('Y-m-d\TH:i', strtotime($blog->published_at)) : ''); ?>">
                </div>
                <div id="published_at-error-container"></div>
              </div>

              <div class="not-required">
                <label for="image" class="form-label">Cover Image</label>
                <input class="form-control" type="file" name="image" id="image" accept="image/*">
                <div class="post-field-hint">Preferred: 1360 &times; 500 px &middot; JPG, PNG, GIF or WebP (Max 2 MB)</div>
                <div id="image-error-container" class="text-danger small mt-1"></div>
              </div>
            </div>

            <div class="col-md-7">
              <label class="form-label">Cover Preview</label>
              <div class="blog-image-preview-box">
                <div id="blog_image_empty_state" class="blog-image-empty <?php echo e($hasExistingImage ? 'd-none' : ''); ?>">
                  <i class="mdi mdi-image-outline"></i>
                  <span>No cover image selected yet</span>
                </div>
                <div id="blog_image_preview_container" class="w-100 <?php echo e($hasExistingImage ? '' : 'd-none'); ?>"
                  style="<?php echo e($hasExistingImage ? '' : 'display: none;'); ?>">
                  <img
                    src="<?php echo e($hasExistingImage ? asset('/public/uploads/blogs/' . $blog->image) : ''); ?>"
                    alt="Blog cover preview"
                    class="blog-image-preview-img"
                    id="image_preview">
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="card-footer order-detail-footer d-flex justify-content-between align-items-center flex-wrap gap-2">
          <a href="<?php echo e(route('admin.blogs')); ?>"
            class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-1 order-footer-back-btn">
            <i class="ri-arrow-left-line font-15"></i>
            <span>Back</span>
          </a>
          <button type="submit" id="blogSubmitBtn"
            class="btn btn-sm btn-dark d-inline-flex align-items-center gap-1 post-submit-btn">
            <i class="ri-check-line font-15"></i>
            <span><?php echo e($isEdit ? 'Update Blog' : 'Save Blog'); ?></span>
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
  <script src="<?php echo e(asset('/public/backend/assetss/select2/select2.min.js')); ?>"></script>
  <script>
    const blogData = <?php echo json_encode($blog ?? [], 15, 512) ?>;
    let ckeditor5Instances = {};
    const editorFields = ['short_description', 'long_description'];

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
          editor.ui.view.editable.element.style.minHeight = field === 'short_description' ? '180px' : '300px';

          const existingContent = blogData[field] ?? '';
          editor.setData(existingContent);
        })
        .catch(error => {
          console.error(`CKEditor error on ${field}:`, error);
        });
      }
    });

    function reloadCKEditorDataFromProduct() {
      Object.keys(ckeditor5Instances).forEach(field => {
        const content = blogData[field] ?? '';
        ckeditor5Instances[field].setData(content);
      });
    }

    $(function() {
      const blogStoreUrl = `<?php echo e(rtrim(request()->getBaseUrl(), '/') . route('admin.blogs.store', [], false)); ?>`;
      const blogUpdateUrlTemplate = `<?php echo e(rtrim(request()->getBaseUrl(), '/') . route('admin.blogs.update', ':id', false)); ?>`;
      const formID = `<?php echo e(Hashids::encode($blog->id ?? '')); ?>`;

      if ($.fn.select2) {
        $('#post_id').select2({
          placeholder: 'Select a Post',
          width: '100%'
        }).on('change', function() {
          $(this).valid();
        });
      }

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

      $('#blogForm').validate({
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
          post_id: {
            required: true
          },
          short_description: {
            maxlength: 65535
          },
          long_description: {
            maxlength: 1000000
          },
          published_at: {
            date: true
          }
        },
        messages: {
          title: {
            required: "<?php echo e(__('validation.required', ['attribute' => 'Blog Title'])); ?>",
            minlength: "<?php echo e(__('validation.minlength', ['attribute' => 'Blog Title', 'min' => '3'])); ?>",
            maxlength: "<?php echo e(__('validation.maxlength', ['attribute' => 'Blog Title', 'max' => '255'])); ?>"
          },
          slug: {
            required: "<?php echo e(__('validation.required', ['attribute' => 'Slug'])); ?>",
            maxlength: "<?php echo e(__('validation.maxlength', ['attribute' => 'Slug', 'max' => '255'])); ?>",
            lowercase: "<?php echo e(__('validation.lowercase', ['attribute' => 'Slug'])); ?>"
          },
          post_id: {
            required: "<?php echo e(__('validation.required', ['attribute' => 'Post'])); ?>"
          },
          short_description: {
            maxlength: "<?php echo e(__('validation.maxlength', ['attribute' => 'Short Description', 'max' => '65535'])); ?>"
          },
          long_description: {
            maxlength: "<?php echo e(__('validation.maxlength', ['attribute' => 'Long Description', 'max' => '1000000'])); ?>"
          },
          published_at: {
            date: "<?php echo e(__('validation.date', ['attribute' => 'Published At'])); ?>"
          }
        },
        errorElement: "div",
        errorClass: "text-danger small mt-1",
        errorPlacement: function(error, element) {
          const errorContainer = $(`#${element.attr('id')}-error-container`);
          if (errorContainer.length) {
            errorContainer.empty().append(error);
          } else if (element.hasClass("select2-hidden-accessible")) {
            error.insertAfter(element.next(".select2-container"));
          } else {
            error.insertAfter(element);
          }
        },
        highlight: function(element) {
          if ($(element).hasClass("select2-hidden-accessible")) {
            $(element).next(".select2-container").addClass("is-invalid").removeClass("is-valid");
          } else {
            $(element).addClass("is-invalid").removeClass("is-valid");
          }
        },
        unhighlight: function(element) {
          if ($(element).hasClass("select2-hidden-accessible")) {
            $(element).next(".select2-container").removeClass("is-invalid").addClass("is-valid");
          } else {
            $(element).removeClass("is-invalid").addClass("is-valid");
          }
        },
        submitHandler: function(form) {
          editorFields.forEach(field => {
            if (ckeditor5Instances[field] && typeof ckeditor5Instances[field].updateSourceElement === 'function') {
              ckeditor5Instances[field].updateSourceElement();
            }
          });

          const url = formID ? blogUpdateUrlTemplate.replace(':id', formID) : blogStoreUrl;
          const formData = new FormData(form);
          const $btn = $('#blogSubmitBtn');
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
                  $('#post_id').val(null).trigger('change.select2');
                  editorFields.forEach(field => {
                    if (ckeditor5Instances[field]) ckeditor5Instances[field].setData('');
                  });
                  $('#blog_image_preview_container').addClass('d-none').hide();
                  $('#blog_image_empty_state').removeClass('d-none');
                  $('#image_preview').attr('src', '');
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

      $('#image').on('change', function() {
        const file = this.files && this.files[0];
        if (!file) {
          return;
        }
        const { type, size } = file;

        if (!['image/jpeg', 'image/png', 'image/gif', 'image/webp'].includes(type)) {
          $(this).val('');
          $('#image-error-container').text('Invalid image type. Only JPEG, PNG, GIF, and WebP images are allowed.');
          return;
        }

        if (size > 2e+6) {
          $(this).val('');
          $('#image-error-container').text('Image size should not exceed 2MB.');
          return;
        }

        $('#image-error-container').text('');
        const reader = new FileReader();
        reader.onload = () => {
          $('#image_preview').attr('src', reader.result);
          $('#blog_image_empty_state').addClass('d-none');
          $('#blog_image_preview_container').removeClass('d-none').show();
        };
        reader.readAsDataURL(file);
      });
    });
  </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('backend.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\foodtruck\resources\views/backend/pages/blog-manage/blogs/form.blade.php ENDPATH**/ ?>