@extends('backend.layouts.app')
@section('content')
  <x-breadcrumb :pageTitle="$pageTitle" :skipLevels="$homeMenu->id ? [1] : []" />
  <x-form-card :formTitle="$cardHeader" :backRoute="route('admin.home-menus')" :formId="'homeMenuForm'">
    <div class="home-menu-form-shell">
      <div class="row g-3 home-menu-form-grid">
        <div class="col-lg-8 col-md-12">
          <div class="home-menu-panel">
            <div class="home-menu-panel-head">
              <div>
                <h5 class="home-menu-panel-title">Dish Details</h5>
                <p class="home-menu-panel-subtitle">Set the dish title, pricing, display sequence, and storefront status.</p>
              </div>
            </div>

            <div class="row g-3">
              <div class="col-md-12">
                <div class="required">
                  <label for="name" class="form-label">Dish Name</label>
                  <input
                    type="text"
                    name="name"
                    id="name"
                    class="form-control"
                    placeholder="e.g. Classic Crispy Burger"
                    value="{{ $homeMenu->name ?? '' }}"
                    maxlength="150"
                    required
                  >
                  <div id="name-error-container" class="error"></div>
                </div>
              </div>

              <div class="col-md-4">
                <div class="required">
                  <label for="price" class="form-label">Price (₹)</label>
                  <div class="input-group">
                    <span class="input-group-text">₹</span>
                    <input
                      type="number"
                      name="price"
                      id="price"
                      class="form-control"
                      placeholder="e.g. 120"
                      value="{{ isset($homeMenu->price) ? (fmod((float) $homeMenu->price, 1.0) === 0.0 ? (int) $homeMenu->price : $homeMenu->price) : '' }}"
                      step="0.01"
                      min="0"
                      max="999999.99"
                      required
                    >
                  </div>
                  <div id="price-error-container" class="error"></div>
                </div>
              </div>

              <div class="col-md-3">
                <div>
                  <label for="sort_order" class="form-label">Sort Order</label>
                  <input
                    type="number"
                    name="sort_order"
                    id="sort_order"
                    class="form-control"
                    value="{{ $homeMenu->sort_order ?? 1 }}"
                    min="0"
                    max="99999"
                  >
                  <div id="sort_order-error-container" class="error"></div>
                </div>
              </div>

              <div class="col-md-5">
                <div class="required">
                  <label class="form-label d-block">Status</label>
                  <div class="home-menu-status-toggle" role="radiogroup" aria-label="Status">
                    <label class="home-menu-status-option is-active-option" for="menuStatusActive">
                      <input
                        type="radio"
                        name="status"
                        id="menuStatusActive"
                        value="1"
                        {{ (int) ($homeMenu->status ?? 1) === 1 ? 'checked' : '' }}
                        required
                      >
                      <span class="home-menu-status-dot"></span>
                      <span>Active</span>
                    </label>
                    <label class="home-menu-status-option is-inactive-option" for="menuStatusInactive">
                      <input
                        type="radio"
                        name="status"
                        id="menuStatusInactive"
                        value="0"
                        {{ (int) ($homeMenu->status ?? 1) === 0 ? 'checked' : '' }}
                        required
                      >
                      <span class="home-menu-status-dot"></span>
                      <span>Inactive</span>
                    </label>
                  </div>
                  <div id="status-error-container" class="error"></div>
                </div>
              </div>

              <div class="col-md-12">
                <div class="{{ $homeMenu->id ? 'not-required' : 'required' }}">
                  <label for="image" class="form-label">Dish Image</label>
                  <input
                    class="form-control"
                    type="file"
                    name="image"
                    id="image"
                    accept="image/jpeg,image/png,image/jpg,image/gif,image/webp"
                    {{ $homeMenu->id ? '' : 'required' }}
                  >
                  <span class="home-menu-upload-hint">
                    1:1 square image recommended • Max 2MB (JPG, PNG, GIF, WebP)
                  </span>
                  <div id="image-error-container" class="error"></div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="col-lg-4 col-md-12">
          <div class="home-menu-panel home-menu-preview-panel">
            <div class="home-menu-panel-head">
              <div>
                <h5 class="home-menu-panel-title">Slider Card Preview</h5>
                <p class="home-menu-panel-subtitle">Live circular preview as shown on the homepage menu slider.</p>
              </div>
            </div>

            <div class="home-menu-preview-stage">
              <div class="home-menu-preview-circle-placeholder {{ !empty($homeMenu->image) ? 'd-none' : '' }}" id="menuImagePlaceholder">
                <i class="ri-image-add-line"></i>
                <span>Upload 1:1 Image</span>
              </div>

              <div id="menu_image_preview_container" style="{{ !empty($homeMenu->image) ? '' : 'display:none;' }}">
                <img
                  src="{{ !empty($homeMenu->image) ? $homeMenu->image_url : '' }}"
                  alt="Dish Preview"
                  id="image_preview"
                  class="home-menu-preview-circle-img"
                >
              </div>

              <div class="home-menu-preview-caption">
                <span class="home-menu-preview-name" id="previewDishName">
                  {{ !empty($homeMenu->name) ? $homeMenu->name : 'Classic Crispy Burger' }}
                </span>
                <div class="d-flex align-items-center justify-content-center flex-wrap gap-2">
                  <span class="home-menu-preview-price" id="previewDishPrice">
                    ₹{{ isset($homeMenu->price) ? (fmod((float) $homeMenu->price, 1.0) === 0.0 ? (int) $homeMenu->price : $homeMenu->price) : '120' }}
                  </span>
                  <span class="home-menu-preview-status {{ (int) ($homeMenu->status ?? 1) === 1 ? 'is-active' : 'is-inactive' }}" id="previewDishStatus">
                    {{ (int) ($homeMenu->status ?? 1) === 1 ? 'Active' : 'Inactive' }}
                  </span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </x-form-card>
@endsection

@section('page-scripts')
  <script src="{{ asset('/public/backend/assetss/js/jquery.validate.min.js') }}"></script>
  <script>
    const formID = `{{ $homeMenu->id ? Hashids::encode($homeMenu->id) : '' }}`;
    const listUrl = `{{ route('admin.home-menus') }}`;

    $('#homeMenuForm').validate({
      rules: {
        name: {
          required: true,
          minlength: 2,
          maxlength: 150
        },
        price: {
          required: true,
          number: true,
          min: 0
        },
        sort_order: {
          digits: true,
          min: 0
        },
        status: {
          required: true
        },
        image: {
          required: !formID
        }
      },
      messages: {
        name: {
          required: "{{ __('validation.required', ['attribute' => 'Dish Name']) }}",
          minlength: "{{ __('validation.minlength', ['attribute' => 'Dish Name', 'min' => '2']) }}",
          maxlength: "{{ __('validation.maxlength', ['attribute' => 'Dish Name', 'max' => '150']) }}"
        },
        price: {
          required: "{{ __('validation.required', ['attribute' => 'Price']) }}",
          number: "Please enter a valid numeric price.",
          min: "Price must be 0 or greater."
        },
        image: {
          required: "{{ __('validation.required', ['attribute' => 'Dish Image']) }}"
        }
      },
      errorElement: "div",
      errorPlacement: function(error, element) {
        const errorContainer = $(`#${element.attr('id')}-error-container`);
        const nameContainer = $(`#${element.attr('name')}-error-container`);
        if (errorContainer.length) {
          error.appendTo(errorContainer);
        } else if (nameContainer.length) {
          error.appendTo(nameContainer);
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
        const url = formID
          ? `{{ route('admin.home-menus.update', ':id') }}`.replace(':id', formID)
          : `{{ route('admin.home-menus.store') }}`;

        const formData = new FormData(form);
        const submitBtn = $(form).find('button[type="submit"]');
        submitBtn.prop('disabled', true);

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
              setTimeout(function() {
                window.location.href = listUrl;
              }, 900);
            } else {
              submitBtn.prop('disabled', false);
              swalNotify("Oops!", response.message, "error");
            }
          },
          error: function(xhr) {
            submitBtn.prop('disabled', false);
            const msg = xhr.responseJSON?.message || "Something went wrong. Please try again.";
            swalNotify("Error!", msg, "error");
          }
        });
      }
    });

    $('#image').on('change', function() {
      const file = this.files[0];
      if (!file) {
        return;
      }

      if (!['image/jpeg', 'image/png', 'image/jpg', 'image/gif', 'image/webp'].includes(file.type)) {
        $(this).val('');
        $('#image-error-container').text('Invalid image type. Only JPEG, PNG, GIF, and WebP images are allowed.');
        return;
      }

      if (file.size > 2 * 1024 * 1024) {
        $(this).val('');
        $('#image-error-container').text('Image size should not exceed 2MB.');
        return;
      }

      $('#image-error-container').text('');
      const reader = new FileReader();
      $('#menuImagePlaceholder').addClass('d-none');
      $('#menu_image_preview_container').show();
      reader.onload = () => $('#image_preview').attr('src', reader.result);
      reader.readAsDataURL(file);
    });

    $('#name').on('input', function() {
      const val = $(this).val().trim();
      $('#previewDishName').text(val || 'Classic Crispy Burger');
    });

    $('#price').on('input', function() {
      const val = $(this).val().trim();
      $('#previewDishPrice').text('₹' + (val !== '' ? val : '120'));
    });

    $('input[name="status"]').on('change', function() {
      const isActive = $(this).val() === '1';
      $('#previewDishStatus')
        .toggleClass('is-active', isActive)
        .toggleClass('is-inactive', !isActive)
        .text(isActive ? 'Active' : 'Inactive');
    });
  </script>
@endsection
