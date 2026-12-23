@extends('backend.layouts.app')

@section('page-styles')
  <link rel="stylesheet" href="{{ asset('/public/backend/assetss/css/website-popup-form.css') }}?v={{ filemtime(public_path('backend/assetss/css/website-popup-form.css')) }}">
@endsection

@section('content')
  <x-breadcrumb :pageTitle="$pageTitle" :skipLevels="$websitePopup->id ? [1] : []" />
  <x-form-card :formTitle="$cardHeader" :backRoute="route('admin.website-popups')" :formId="'websitePopupForm'">
    @php
      $selectedDevice = $websitePopup->device_type ?? 'web';
      $currentDuration = (int) ($websitePopup->duration_seconds ?? 30);
      $currentStatus = (int) ($websitePopup->status ?? 1);
    @endphp

    <div class="row g-3 mb-3 align-items-start">
      <div class="col-lg-7 col-md-12">
        <div class="card wp-admin-card mb-0">
          <div class="card-body p-3 p-md-4">
            <div class="wp-section-head">
              <span class="wp-section-icon">
                <i class="ri-window-2-line"></i>
              </span>
              <div>
                <h5 class="mb-0 fw-bold">Popup Banner Settings</h5>
                <p class="text-muted font-13 mb-0">Upload a promotional banner and choose where and how long it displays.</p>
              </div>
            </div>

            <div class="wp-field-block">
              <div class="required">
                <label for="title" class="form-label fw-semibold">Popup Title (Admin Reference)</label>
                <input
                  type="text"
                  name="title"
                  id="title"
                  class="form-control"
                  placeholder="e.g. Weekend Street Food Festival Banner"
                  value="{{ $websitePopup->title ?? '' }}"
                  maxlength="160"
                  required
                >
                <div id="title-error-container" class="error"></div>
              </div>
            </div>

            <div class="wp-field-block">
              <div class="required">
                <label class="form-label fw-semibold">Target Screen</label>
              </div>
              <div class="wp-device-grid">
                <label class="wp-device-option">
                  <input
                    type="radio"
                    name="device_type"
                    value="web"
                    {{ $selectedDevice === 'web' ? 'checked' : '' }}
                    required
                  >
                  <span class="wp-device-box">
                    <span class="wp-device-icon"><i class="ri-computer-line"></i></span>
                    <span>
                      <span class="d-block fw-bold text-dark font-13">Web Popup</span>
                      <span class="d-block text-muted font-12">Tablet, Laptop &amp; Desktop (&ge; 768px)</span>
                    </span>
                  </span>
                </label>

                <label class="wp-device-option">
                  <input
                    type="radio"
                    name="device_type"
                    value="app"
                    {{ $selectedDevice === 'app' ? 'checked' : '' }}
                    required
                  >
                  <span class="wp-device-box">
                    <span class="wp-device-icon"><i class="ri-smartphone-line"></i></span>
                    <span>
                      <span class="d-block fw-bold text-dark font-13">App / Mobile Popup</span>
                      <span class="d-block text-muted font-12">Mobile Screens (&lt; 768px)</span>
                    </span>
                  </span>
                </label>
              </div>
              <div id="device_type-error-container" class="error"></div>
            </div>

            <div class="wp-field-block">
              <div class="row g-3 align-items-start">
                <div class="col-md-6">
                  <div class="required">
                    <label for="duration_seconds" class="form-label fw-semibold">Auto-Close Duration (Seconds)</label>
                    <div class="input-group wp-duration-group">
                      <input
                        type="number"
                        name="duration_seconds"
                        id="duration_seconds"
                        class="form-control"
                        value="{{ $currentDuration }}"
                        min="5"
                        max="300"
                        required
                      >
                      <span class="input-group-text">sec</span>
                    </div>
                    <div id="duration_seconds-error-container" class="error"></div>
                  </div>
                </div>

                <div class="col-md-6">
                  <div class="required">
                    <label for="statusToggle" class="form-label fw-semibold">Visibility Status</label>
                    <input type="hidden" name="status" id="status" value="{{ $currentStatus }}" autocomplete="off">
                    <div class="wp-status-box" id="statusToggleBox">
                      <span
                        id="statusToggleText"
                        class="fw-semibold font-13 {{ $currentStatus === 1 ? 'text-success' : 'text-muted' }}"
                      >
                        {{ $currentStatus === 1 ? 'Enabled' : 'Disabled' }}
                      </span>
                      <div class="form-check form-switch mb-0">
                        <input
                          class="form-check-input wp-status-switch-input"
                          type="checkbox"
                          role="switch"
                          id="statusToggle"
                          autocomplete="off"
                          {{ $currentStatus === 1 ? 'checked' : '' }}
                        >
                      </div>
                    </div>
                    <div id="status-error-container" class="error"></div>
                  </div>
                </div>
              </div>
            </div>

            <div class="wp-field-block">
              <div class="{{ $websitePopup->id ? 'not-required' : 'required' }}">
                <label for="image" class="form-label fw-semibold">
                  Popup Banner Image
                  @if ($websitePopup->id)
                    <span class="text-muted fw-normal font-12">(Leave empty to keep current banner)</span>
                  @endif
                </label>
                <div class="wp-dropzone" id="popupUploadDropzone">
                  <input
                    class="wp-dropzone-input"
                    type="file"
                    name="image"
                    id="image"
                    accept="image/jpeg,image/png,image/jpg,image/gif,image/webp"
                    {{ $websitePopup->id ? '' : 'required' }}
                  >
                  <div class="wp-dropzone-icon">
                    <i class="ri-upload-cloud-2-line"></i>
                  </div>
                  <div class="fw-semibold text-dark font-14">Click to browse or drag &amp; drop banner image</div>
                  <div class="text-muted font-12 mt-1">JPG, PNG, GIF, or WebP &bull; Max 2MB &bull; Recommended 600&times;360 (Web) / 480&times;480 (App)</div>
                  <div id="popupSelectedFileChip" class="wp-file-chip d-none">
                    <i class="ri-image-line"></i>
                    <span id="popupSelectedFileName"></span>
                  </div>
                </div>
                <div id="image-error-container" class="error mt-1"></div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-5 col-md-12">
        <div class="card wp-admin-card wp-preview-sticky mb-0">
          <div class="card-body p-3">
            <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
              <div class="d-flex align-items-center gap-2">
                <span class="wp-section-icon">
                  <i class="ri-eye-line"></i>
                </span>
                <div>
                  <h5 class="mb-0 fw-bold">Banner Preview</h5>
                  <p class="text-muted font-12 mb-0">Live visitor popup appearance</p>
                </div>
              </div>
              <span class="badge bg-warning-subtle text-dark px-2 py-1" id="previewDeviceBadge">
                {{ $selectedDevice === 'app' ? 'App (< 768px)' : 'Web (≥ 768px)' }} &bull; {{ $currentDuration }}s
              </span>
            </div>

            <div class="wp-preview-stage">
              <div
                class="wp-preview-frame {{ $selectedDevice === 'app' ? 'is-app-frame' : '' }}"
                id="popupPreviewFrame"
              >
                <span class="wp-preview-timer">
                  <i class="ri-timer-line text-warning"></i>
                  <span id="previewTimerText">{{ $currentDuration }}s</span>
                </span>
                <span class="wp-preview-close" title="Close">&times;</span>

                <div id="popupPreviewImgWrap" class="{{ !empty($websitePopup->image_url) ? '' : 'd-none' }}">
                  <img
                    id="popup_image_preview"
                    src="{{ $websitePopup->image_url ?? '' }}"
                    alt="Popup Banner Preview"
                    class="wp-preview-img"
                  >
                </div>

                <div
                  id="popupPreviewPlaceholder"
                  class="text-center p-4 text-muted {{ !empty($websitePopup->image_url) ? 'd-none' : '' }}"
                >
                  <i class="ri-image-add-line fs-1 d-block mb-2 text-secondary"></i>
                  <div class="fw-semibold text-dark small">No Banner Selected</div>
                  <div class="font-12">Upload a banner image to preview it here.</div>
                </div>

                <div class="wp-preview-progress"></div>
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
    const formID = `{{ $websitePopup->id ? Hashids::encode($websitePopup->id) : '' }}`;
    const listUrl = `{{ route('admin.website-popups') }}`;

    $('#websitePopupForm').validate({
      rules: {
        title: { required: true, minlength: 2, maxlength: 160 },
        device_type: { required: true },
        duration_seconds: { required: true, digits: true, min: 5, max: 300 },
        status: { required: true },
        image: { required: !formID }
      },
      errorElement: "div",
      errorPlacement: function(error, element) {
        const errorContainer = $(`#${element.attr('id') || element.attr('name')}-error-container`);
        if (errorContainer.length) {
          error.appendTo(errorContainer);
        } else {
          error.insertAfter(element);
        }
      },
      submitHandler: function(form) {
        const url = formID
          ? `{{ route('admin.website-popups.update', ':id') }}`.replace(':id', formID)
          : `{{ route('admin.website-popups.store') }}`;

        const formData = new FormData(form);
        formData.set('status', $('#statusToggle').is(':checked') ? '1' : '0');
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

    const $dropzone = $('#popupUploadDropzone');
    $dropzone.on('dragover dragenter', function(e) {
      e.preventDefault();
      $(this).addClass('is-dragover');
    }).on('dragleave drop', function() {
      $(this).removeClass('is-dragover');
    });

    $('#image').on('change', function() {
      const file = this.files[0];
      if (!file) return;

      if (file.size > 2 * 1024 * 1024) {
        swalNotify("File Too Large", "Please choose an image smaller than 2MB.", "error");
        $(this).val('');
        return;
      }

      const sizeKb = Math.max(1, Math.round(file.size / 1024));
      $('#popupSelectedFileName').text(`${file.name} (${sizeKb} KB)`);
      $('#popupSelectedFileChip').removeClass('d-none');

      const reader = new FileReader();
      reader.onload = () => {
        $('#popup_image_preview').attr('src', reader.result);
        $('#popupPreviewImgWrap').removeClass('d-none');
        $('#popupPreviewPlaceholder').addClass('d-none');
      };
      reader.readAsDataURL(file);
    });

    function syncPopupPreview() {
      const selectedDevice = $('input[name="device_type"]:checked').val() || 'web';
      const isApp = selectedDevice === 'app';
      const devLabel = isApp ? 'App (< 768px)' : 'Web (≥ 768px)';
      const sec = Math.max(5, Math.min(300, Number($('#duration_seconds').val() || 30)));

      $('#previewDeviceBadge').text(`${devLabel} • ${sec}s`);
      $('#previewTimerText').text(`${sec}s`);
      $('#popupPreviewFrame').toggleClass('is-app-frame', isApp);
    }

    function syncStatusSwitchUi() {
      const enabled = $('#statusToggle').is(':checked');
      $('#status').val(enabled ? '1' : '0');
      $('#statusToggleText')
        .text(enabled ? 'Enabled' : 'Disabled')
        .toggleClass('text-success', enabled)
        .toggleClass('text-muted', !enabled);
    }

    $('#statusToggleBox').on('click', function(e) {
      if (e.target.id !== 'statusToggle') {
        const $toggle = $('#statusToggle');
        $toggle.prop('checked', !$toggle.is(':checked')).trigger('change');
      }
    });

    $('#statusToggle').on('change', syncStatusSwitchUi);

    $('#duration_seconds').on('input', syncPopupPreview);
    $('input[name="device_type"]').on('change', syncPopupPreview);
  </script>
@endsection
