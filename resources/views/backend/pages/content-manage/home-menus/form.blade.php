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

              @php
                $hasPlateOptions = (bool) ($homeMenu->has_plate_options ?? false);
                $formatNumericValue = static fn($val) => isset($val) && $val !== ''
                  ? (fmod((float) $val, 1.0) === 0.0 ? (int) $val : $val)
                  : '';
              @endphp

              <div class="col-md-12">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 p-3 rounded-3 border bg-light-subtle">
                  <div>
                    <label class="form-label mb-0 fw-semibold" for="has_plate_options">Half Plate &amp; Full Plate Pricing</label>
                    <small class="d-block text-muted">Turn ON to set Half Plate and Full Plate prices; turn OFF for a single Price.</small>
                  </div>
                  <div class="form-check form-switch form-switch-lg m-0">
                    <input
                      class="form-check-input"
                      type="checkbox"
                      role="switch"
                      name="has_plate_options"
                      id="has_plate_options"
                      value="1"
                      {{ $hasPlateOptions ? 'checked' : '' }}
                    >
                  </div>
                </div>
              </div>

              <div class="col-md-4 {{ $hasPlateOptions ? 'd-none' : '' }}" id="singlePriceCol">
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
                      value="{{ $formatNumericValue($homeMenu->price ?? null) }}"
                      step="0.01"
                      min="0"
                      max="999999.99"
                      {{ $hasPlateOptions ? '' : 'required' }}
                    >
                  </div>
                  <div id="price-error-container" class="error"></div>
                </div>
              </div>

              <div class="col-md-4 {{ $hasPlateOptions ? '' : 'd-none' }}" id="halfPlateCol">
                <div class="required">
                  <label for="half_plate_price" class="form-label">Half Plate Price (₹)</label>
                  <div class="input-group">
                    <span class="input-group-text">₹</span>
                    <input
                      type="number"
                      name="half_plate_price"
                      id="half_plate_price"
                      class="form-control"
                      placeholder="e.g. 70"
                      value="{{ $formatNumericValue($homeMenu->half_plate_price ?? null) }}"
                      step="0.01"
                      min="0"
                      max="999999.99"
                      {{ $hasPlateOptions ? 'required' : '' }}
                    >
                  </div>
                  <div id="half_plate_price-error-container" class="error"></div>
                </div>
              </div>

              <div class="col-md-4 {{ $hasPlateOptions ? '' : 'd-none' }}" id="fullPlateCol">
                <div class="required">
                  <label for="full_plate_price" class="form-label">Full Plate Price (₹)</label>
                  <div class="input-group">
                    <span class="input-group-text">₹</span>
                    <input
                      type="number"
                      name="full_plate_price"
                      id="full_plate_price"
                      class="form-control"
                      placeholder="e.g. 130"
                      value="{{ $formatNumericValue($homeMenu->full_plate_price ?? null) }}"
                      step="0.01"
                      min="0"
                      max="999999.99"
                      {{ $hasPlateOptions ? 'required' : '' }}
                    >
                  </div>
                  <div id="full_plate_price-error-container" class="error"></div>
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
                    @if ($hasPlateOptions)
                      Half ₹{{ $formatNumericValue($homeMenu->half_plate_price ?? 70) }} | Full ₹{{ $formatNumericValue($homeMenu->full_plate_price ?? 130) }}
                    @else
                      ₹{{ isset($homeMenu->price) ? (fmod((float) $homeMenu->price, 1.0) === 0.0 ? (int) $homeMenu->price : $homeMenu->price) : '120' }}
                    @endif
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
          required: function() {
            return !$('#has_plate_options').is(':checked');
          },
          number: true,
          min: 0
        },
        half_plate_price: {
          required: function() {
            return $('#has_plate_options').is(':checked');
          },
          number: true,
          min: 0
        },
        full_plate_price: {
          required: function() {
            return $('#has_plate_options').is(':checked');
          },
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
        half_plate_price: {
          required: "{{ __('validation.required', ['attribute' => 'Half Plate Price']) }}",
          number: "Please enter a valid numeric half plate price.",
          min: "Half plate price must be 0 or greater."
        },
        full_plate_price: {
          required: "{{ __('validation.required', ['attribute' => 'Full Plate Price']) }}",
          number: "Please enter a valid numeric full plate price.",
          min: "Full plate price must be 0 or greater."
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

    function syncHomeMenuPricePreview() {
      const isPlate = $('#has_plate_options').is(':checked');
      if (isPlate) {
        const half = $('#half_plate_price').val().trim();
        const full = $('#full_plate_price').val().trim();
        $('#previewDishPrice').text(`Half ₹${half !== '' ? half : '70'} | Full ₹${full !== '' ? full : '130'}`);
      } else {
        const val = $('#price').val().trim();
        $('#previewDishPrice').text('₹' + (val !== '' ? val : '120'));
      }
    }

    function toggleHomeMenuPlatePricing() {
      const isPlate = $('#has_plate_options').is(':checked');
      $('#singlePriceCol').toggleClass('d-none', isPlate);
      $('#halfPlateCol, #fullPlateCol').toggleClass('d-none', !isPlate);
      $('#price').prop('required', !isPlate);
      $('#half_plate_price, #full_plate_price').prop('required', isPlate);
      syncHomeMenuPricePreview();
    }

    $('#has_plate_options').on('change', toggleHomeMenuPlatePricing);
    $('#price, #half_plate_price, #full_plate_price').on('input', syncHomeMenuPricePreview);
    toggleHomeMenuPlatePricing();

    $('input[name="status"]').on('change', function() {
      const isActive = $(this).val() === '1';
      $('#previewDishStatus')
        .toggleClass('is-active', isActive)
        .toggleClass('is-inactive', !isActive)
        .text(isActive ? 'Active' : 'Inactive');
    });
  </script>
@endsection
