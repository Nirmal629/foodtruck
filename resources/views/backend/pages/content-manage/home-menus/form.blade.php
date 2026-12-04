@extends('backend.layouts.app')
@section('content')
  <x-breadcrumb :pageTitle="$pageTitle" :skipLevels="$homeMenu->id ? [1] : []" />
  <x-form-card :formTitle="$cardHeader" :backRoute="route('admin.home-menus')" :formId="'homeMenuForm'">
    <div class="row">
      <div class="col-md-5">
        <div class="mb-3 required">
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

      <div class="col-md-3">
        <div class="mb-3 required">
          <label for="price" class="form-label">Price (₹)</label>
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
          <div id="price-error-container" class="error"></div>
        </div>
      </div>

      <div class="col-md-2">
        <div class="mb-3">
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

      <div class="col-md-2">
        <div class="mb-3 required">
          <label for="status" class="form-label">Status</label>
          <select name="status" id="status" class="form-select" required>
            <option value="1" {{ (int) ($homeMenu->status ?? 1) === 1 ? 'selected' : '' }}>Active</option>
            <option value="0" {{ (int) ($homeMenu->status ?? 1) === 0 ? 'selected' : '' }}>Inactive</option>
          </select>
          <div id="status-error-container" class="error"></div>
        </div>
      </div>

      <div class="col-md-6">
        <div class="mb-3 {{ $homeMenu->id ? 'not-required' : 'required' }}">
          <label for="image" class="form-label">Dish Image</label>
          <input
            class="form-control"
            type="file"
            name="image"
            id="image"
            accept="image/jpeg,image/png,image/jpg,image/gif,image/webp"
            {{ $homeMenu->id ? '' : 'required' }}
          >
          <span class="text-muted small d-block mt-1">
            Preferred: 1:1 square image for circular slider card (Max 2MB — JPG, PNG, GIF, WebP)
          </span>
          <div id="image-error-container" class="error"></div>
        </div>
      </div>

      <div class="col-md-6" id="menu_image_preview_container" style="{{ !empty($homeMenu->image) ? '' : 'display:none;' }}">
        <div class="mb-3">
          <label class="form-label d-block">Circle Preview</label>
          <img
            src="{{ !empty($homeMenu->image) ? $homeMenu->image_url : '' }}"
            alt="Dish Preview"
            id="image_preview"
            style="width: 130px; height: 130px; object-fit: cover; border-radius: 50%; border: 3px solid #ec6100; padding: 3px; background: #fff;"
          >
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
        if (errorContainer.length) {
          error.appendTo(errorContainer);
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
      $('#menu_image_preview_container').show();
      reader.onload = () => $('#image_preview').attr('src', reader.result);
      reader.readAsDataURL(file);
    });
  </script>
@endsection
