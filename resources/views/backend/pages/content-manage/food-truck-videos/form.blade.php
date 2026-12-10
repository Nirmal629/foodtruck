@extends('backend.layouts.app')
@section('content')
  <x-breadcrumb :pageTitle="$pageTitle" :skipLevels="$foodTruckVideo->id ? [1] : []" />
  <x-form-card :formTitle="$cardHeader" :backRoute="route('admin.food-truck-videos')" :formId="'foodTruckVideoForm'">
    <div class="video-form-shell">
      <div class="row g-3 video-form-grid">
        <div class="col-lg-8 col-md-12">
          <div class="home-menu-panel">
            <div class="home-menu-panel-head">
              <div>
                <h5 class="home-menu-panel-title">Reel Details &amp; Media</h5>
                <p class="home-menu-panel-subtitle">Configure title, badge, category tag, story copy, status, and media files.</p>
              </div>
            </div>

            <div class="row g-3">
              <div class="col-md-12">
                <div class="required">
                  <label for="title" class="form-label">Video Title</label>
                  <input
                    type="text"
                    name="title"
                    id="title"
                    class="form-control"
                    placeholder="e.g. Inside Ting Tong Thela"
                    value="{{ $foodTruckVideo->title ?? '' }}"
                    maxlength="150"
                    required
                  >
                  <div id="title-error-container" class="error"></div>
                </div>
              </div>

              <div class="col-md-6">
                <div class="required">
                  <label for="badge" class="form-label">Badge Label</label>
                  <input
                    type="text"
                    name="badge"
                    id="badge"
                    class="form-control"
                    placeholder="e.g. Live On Wheels"
                    value="{{ $foodTruckVideo->badge ?? '' }}"
                    maxlength="60"
                    required
                  >
                  <div id="badge-error-container" class="error"></div>
                </div>
              </div>

              <div class="col-md-6">
                <div class="required">
                  <label for="tag" class="form-label">Category Tag</label>
                  <input
                    type="text"
                    name="tag"
                    id="tag"
                    class="form-control"
                    placeholder="e.g. Food Truck Vibe"
                    value="{{ $foodTruckVideo->tag ?? '' }}"
                    maxlength="80"
                    required
                  >
                  <div id="tag-error-container" class="error"></div>
                </div>
              </div>

              <div class="col-md-12">
                <div class="required">
                  <label for="description" class="form-label">Short Description</label>
                  <textarea
                    name="description"
                    id="description"
                    class="form-control"
                    rows="3"
                    maxlength="500"
                    placeholder="Short catchy story displayed below the video title..."
                    required
                  >{{ $foodTruckVideo->description ?? '' }}</textarea>
                  <div id="description-error-container" class="error"></div>
                </div>
              </div>

              <div class="col-md-4">
                <div>
                  <label for="sort_order" class="form-label">Sort Order</label>
                  <input
                    type="number"
                    name="sort_order"
                    id="sort_order"
                    class="form-control"
                    value="{{ $foodTruckVideo->sort_order ?? 1 }}"
                    min="0"
                    max="99999"
                  >
                  <div id="sort_order-error-container" class="error"></div>
                </div>
              </div>

              <div class="col-md-8">
                <div class="required">
                  <label class="form-label d-block">Status</label>
                  <div class="home-menu-status-toggle" role="radiogroup" aria-label="Status">
                    <label class="home-menu-status-option is-active-option" for="videoStatusActive">
                      <input
                        type="radio"
                        name="status"
                        id="videoStatusActive"
                        value="1"
                        {{ (int) ($foodTruckVideo->status ?? 1) === 1 ? 'checked' : '' }}
                        required
                      >
                      <span class="home-menu-status-dot"></span>
                      <span>Active</span>
                    </label>
                    <label class="home-menu-status-option is-inactive-option" for="videoStatusInactive">
                      <input
                        type="radio"
                        name="status"
                        id="videoStatusInactive"
                        value="0"
                        {{ (int) ($foodTruckVideo->status ?? 1) === 0 ? 'checked' : '' }}
                        required
                      >
                      <span class="home-menu-status-dot"></span>
                      <span>Inactive</span>
                    </label>
                  </div>
                  <div id="status-error-container" class="error"></div>
                </div>
              </div>

              <div class="col-md-6">
                <div class="{{ $foodTruckVideo->id ? 'not-required' : 'required' }}">
                  <label for="poster" class="form-label">Poster Thumbnail Image</label>
                  <input
                    class="form-control"
                    type="file"
                    name="poster"
                    id="poster"
                    accept="image/jpeg,image/png,image/jpg,image/gif,image/webp"
                    {{ $foodTruckVideo->id ? '' : 'required' }}
                  >
                  <span class="home-menu-upload-hint">
                    Auto-optimized to WebP • Max 3MB (JPG, PNG, GIF, WebP)
                  </span>
                  <div id="poster-error-container" class="error"></div>
                </div>
              </div>

              <div class="col-md-6">
                <div class="{{ $foodTruckVideo->id ? 'not-required' : 'required' }}">
                  <label for="video" class="form-label">Reel Video File</label>
                  <input
                    class="form-control"
                    type="file"
                    name="video"
                    id="video"
                    accept="video/mp4,video/webm,video/quicktime"
                    {{ $foodTruckVideo->id ? '' : 'required' }}
                  >
                  <span class="home-menu-upload-hint">
                    MP4 (H.264 recommended), WebM, or MOV • Max 35MB
                  </span>
                  <div id="video-error-container" class="error"></div>
                </div>
              </div>

              <div class="col-12" id="upload_progress_wrapper" style="display: none;">
                <div class="video-upload-progress-box">
                  <div class="d-flex justify-content-between align-items-center small mb-2">
                    <span class="fw-semibold">Uploading video &amp; optimizing poster...</span>
                    <span id="upload_progress_text" class="fw-bold">0%</span>
                  </div>
                  <div class="progress" style="height: 8px;">
                    <div
                      id="upload_progress_bar"
                      class="progress-bar progress-bar-striped progress-bar-animated bg-success"
                      role="progressbar"
                      style="width: 0%;"
                    ></div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="col-lg-4 col-md-12">
          <div class="home-menu-panel home-menu-preview-panel">
            <div class="home-menu-panel-head">
              <div>
                <h5 class="home-menu-panel-title">Live Reel Preview</h5>
                <p class="home-menu-panel-subtitle">Preview poster thumbnail, video playback, and card copy.</p>
              </div>
            </div>

            <div class="video-preview-stage">
              <div class="video-preview-block">
                <span class="video-preview-label">Poster Thumbnail</span>
                <div class="video-preview-placeholder {{ !empty($foodTruckVideo->poster) ? 'd-none' : '' }}" id="videoPosterPlaceholder">
                  <i class="ri-image-2-line"></i>
                  <span>No poster image selected</span>
                </div>
                <div id="poster_preview_container" style="{{ !empty($foodTruckVideo->poster) ? '' : 'display:none;' }}">
                  <img
                    src="{{ !empty($foodTruckVideo->poster) ? $foodTruckVideo->poster_url : '' }}"
                    alt="Poster Preview"
                    id="poster_preview"
                    class="video-preview-poster-img"
                  >
                </div>
              </div>

              <div class="video-preview-block">
                <span class="video-preview-label">Reel Video Player</span>
                <div class="video-preview-placeholder {{ !empty($foodTruckVideo->video) ? 'd-none' : '' }}" id="videoFilePlaceholder">
                  <i class="ri-video-add-line"></i>
                  <span>No video file selected</span>
                </div>
                <div id="video_preview_container" style="{{ !empty($foodTruckVideo->video) ? '' : 'display:none;' }}">
                  <video
                    id="video_preview"
                    controls
                    playsinline
                    preload="none"
                    poster="{{ !empty($foodTruckVideo->poster) ? $foodTruckVideo->poster_url : '' }}"
                    src="{{ !empty($foodTruckVideo->video) ? $foodTruckVideo->video_url : '' }}"
                    class="video-preview-player"
                  ></video>
                </div>
              </div>

              <div class="video-preview-meta-box">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-1 mb-2">
                  <span class="video-preview-badge" id="previewVideoBadge">
                    {{ !empty($foodTruckVideo->badge) ? $foodTruckVideo->badge : 'Live On Wheels' }}
                  </span>
                  <span class="home-menu-preview-status {{ (int) ($foodTruckVideo->status ?? 1) === 1 ? 'is-active' : 'is-inactive' }}" id="previewVideoStatus">
                    {{ (int) ($foodTruckVideo->status ?? 1) === 1 ? 'Active' : 'Inactive' }}
                  </span>
                </div>
                <div class="video-preview-tag" id="previewVideoTag">
                  {{ !empty($foodTruckVideo->tag) ? $foodTruckVideo->tag : 'Food Truck Vibe' }}
                </div>
                <div class="video-preview-title" id="previewVideoTitle">
                  {{ !empty($foodTruckVideo->title) ? $foodTruckVideo->title : 'Inside Ting Tong Thela' }}
                </div>
                <p class="video-preview-desc" id="previewVideoDesc">
                  {{ !empty($foodTruckVideo->description) ? $foodTruckVideo->description : 'Short catchy story displayed below the video title...' }}
                </p>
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
    const formID = `{{ $foodTruckVideo->id ? Hashids::encode($foodTruckVideo->id) : '' }}`;
    const listUrl = `{{ route('admin.food-truck-videos') }}`;
    let activeObjectUrl = null;

    $('#foodTruckVideoForm').validate({
      rules: {
        title: {
          required: true,
          minlength: 2,
          maxlength: 150
        },
        badge: {
          required: true,
          minlength: 2,
          maxlength: 60
        },
        tag: {
          required: true,
          minlength: 2,
          maxlength: 80
        },
        description: {
          required: true,
          minlength: 5,
          maxlength: 500
        },
        sort_order: {
          digits: true,
          min: 0
        },
        status: {
          required: true
        },
        poster: {
          required: !formID
        },
        video: {
          required: !formID
        }
      },
      messages: {
        title: {
          required: "{{ __('validation.required', ['attribute' => 'Video Title']) }}",
          minlength: "{{ __('validation.minlength', ['attribute' => 'Video Title', 'min' => '2']) }}",
          maxlength: "{{ __('validation.maxlength', ['attribute' => 'Video Title', 'max' => '150']) }}"
        },
        badge: {
          required: "{{ __('validation.required', ['attribute' => 'Badge Label']) }}"
        },
        tag: {
          required: "{{ __('validation.required', ['attribute' => 'Category Tag']) }}"
        },
        description: {
          required: "{{ __('validation.required', ['attribute' => 'Short Description']) }}"
        },
        poster: {
          required: "{{ __('validation.required', ['attribute' => 'Poster Thumbnail']) }}"
        },
        video: {
          required: "{{ __('validation.required', ['attribute' => 'Video File']) }}"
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
          ? `{{ route('admin.food-truck-videos.update', ':id') }}`.replace(':id', formID)
          : `{{ route('admin.food-truck-videos.store') }}`;

        const formData = new FormData(form);
        const submitBtn = $(form).find('button[type="submit"]');
        submitBtn.prop('disabled', true);
        $('#upload_progress_wrapper').show();

        $.ajax({
          type: "POST",
          url: url,
          data: formData,
          contentType: false,
          processData: false,
          xhr: function() {
            const xhr = new window.XMLHttpRequest();
            xhr.upload.addEventListener("progress", function(evt) {
              if (evt.lengthComputable) {
                const percent = Math.round((evt.loaded / evt.total) * 100);
                $('#upload_progress_bar').css('width', percent + '%');
                $('#upload_progress_text').text(percent + '%');
              }
            }, false);
            return xhr;
          },
          success: function(response) {
            if (response.success) {
              swalNotify("Success!", response.message, "success");
              $(form).find(".is-valid, .is-invalid").removeClass("is-valid is-invalid");
              setTimeout(function() {
                window.location.href = listUrl;
              }, 850);
            } else {
              submitBtn.prop('disabled', false);
              $('#upload_progress_wrapper').hide();
              swalNotify("Oops!", response.message, "error");
            }
          },
          error: function(xhr) {
            submitBtn.prop('disabled', false);
            $('#upload_progress_wrapper').hide();
            const msg = xhr.responseJSON?.message || "Something went wrong. Please try again.";
            swalNotify("Error!", msg, "error");
          }
        });
      }
    });

    $('#poster').on('change', function() {
      const file = this.files[0];
      if (!file) {
        return;
      }

      if (!['image/jpeg', 'image/png', 'image/jpg', 'image/gif', 'image/webp'].includes(file.type)) {
        $(this).val('');
        $('#poster-error-container').text('Invalid image type. Only JPEG, PNG, GIF, and WebP are allowed.');
        return;
      }

      if (file.size > 3 * 1024 * 1024) {
        $(this).val('');
        $('#poster-error-container').text('Poster image size should not exceed 3MB.');
        return;
      }

      $('#poster-error-container').text('');
      const reader = new FileReader();
      $('#videoPosterPlaceholder').addClass('d-none');
      $('#poster_preview_container').show();
      reader.onload = () => {
        $('#poster_preview').attr('src', reader.result);
        $('#video_preview').attr('poster', reader.result);
      };
      reader.readAsDataURL(file);
    });

    $('#video').on('change', function() {
      const file = this.files[0];
      if (!file) {
        return;
      }

      const allowedTypes = ['video/mp4', 'video/webm', 'video/quicktime'];
      if (file.type && !allowedTypes.includes(file.type)) {
        $(this).val('');
        $('#video-error-container').text('Only MP4, WebM, and MOV video files are allowed.');
        return;
      }

      if (file.size > 35 * 1024 * 1024) {
        $(this).val('');
        $('#video-error-container').text('Video file size should not exceed 35MB.');
        return;
      }

      $('#video-error-container').text('');
      if (activeObjectUrl) {
        URL.revokeObjectURL(activeObjectUrl);
      }
      activeObjectUrl = URL.createObjectURL(file);
      $('#videoFilePlaceholder').addClass('d-none');
      $('#video_preview_container').show();
      const player = document.getElementById('video_preview');
      if (player) {
        player.src = activeObjectUrl;
        player.load();
      }
    });

    $('#title').on('input', function() {
      const val = $(this).val().trim();
      $('#previewVideoTitle').text(val || 'Inside Ting Tong Thela');
    });

    $('#badge').on('input', function() {
      const val = $(this).val().trim();
      $('#previewVideoBadge').text(val || 'Live On Wheels');
    });

    $('#tag').on('input', function() {
      const val = $(this).val().trim();
      $('#previewVideoTag').text(val || 'Food Truck Vibe');
    });

    $('#description').on('input', function() {
      const val = $(this).val().trim();
      $('#previewVideoDesc').text(val || 'Short catchy story displayed below the video title...');
    });

    $('input[name="status"]').on('change', function() {
      const isActive = $(this).val() === '1';
      $('#previewVideoStatus')
        .toggleClass('is-active', isActive)
        .toggleClass('is-inactive', !isActive)
        .text(isActive ? 'Active' : 'Inactive');
    });
  </script>
@endsection
