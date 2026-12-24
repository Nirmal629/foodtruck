@extends('frontend.layouts.app')
@push('styles')
  <link href="{{ asset('public/frontend/assets/dart-scss/account-profile.css') }}?ver={{ filemtime(public_path('frontend/assets/dart-scss/account-profile.css')) }}" rel="stylesheet">
  <link href="{{ asset('public/frontend/assets/dart-scss/orders-page.css') }}?ver={{ filemtime(public_path('frontend/assets/dart-scss/orders-page.css')) }}" rel="stylesheet">
  <style>
    .disabled-link {
      pointer-events: none;
      opacity: 0.6;
      cursor: not-allowed;
    }
  </style>
@endpush
@section('title', @$title)
@section('content')
  <section class="furniture_myaccount_wrap account-theme-section orders-page-section pt-3 pb-5">
    <div class="container-xxl">
      <div class="row mb-4">
        <div class="col-lg-12">
          <div class="account-page-header account-hero-bar d-flex align-items-center justify-content-between flex-wrap gap-3">
            <div>
              <span class="account-hero-eyebrow">
                <span class="material-symbols-outlined">receipt_long</span>
                Order History
              </span>
              <h1 class="fw-bold m-0 font28 text-dark mt-1">My Orders</h1>
              <p class="text-muted m-0 font14 mt-1">Track live delivery countdowns, view invoices, and manage your orders.</p>
            </div>
            <div class="d-flex align-items-center gap-2 flex-wrap">
              <a href="{{ route('profile') }}" class="btn account-btn-outline">
                <span class="material-symbols-outlined">arrow_back</span>
                Account Overview
              </a>
              <a href="{{ route('category.list') }}" class="btn account-btn-primary">
                <span class="material-symbols-outlined">restaurant_menu</span>
                Order Fresh Food
              </a>
            </div>
          </div>
        </div>
      </div>

      <div class="row">
        <div class="col-lg-12">
          <div class="my_account_wrap">
            @include('frontend.pages.user.includes.profile-sidebar')
            <div class="right_content">
              <div class="profile_details overflow-hidden border flow-rootX3 h-100">
                @php
                  $ordersTotalCount = $orders->count();
                  $ordersActiveCount = $orders->filter(fn($o) => !in_array((int) $o->order_status, [3, 5, 6, 7], true))->count();
                  $ordersDeliveredCount = $orders->where('order_status', 5)->count();
                @endphp
                <div class="heading border-bottom  d-flex align-items-center justify-content-between flex-wrap gap-2">
                  <div>
                    <h2 class="font20 fw-bold m-0 c--blackc">All Orders</h2>
                    <span class="font12 text-muted">Click any order to view full timeline &amp; invoice</span>
                  </div>
                  <div class="d-flex align-items-center gap-2 flex-wrap">
                    <span class="order-summary-chip">Total: <strong>{{ $ordersTotalCount }}</strong></span>
                    <span class="order-summary-chip is-active">Active: <strong>{{ $ordersActiveCount }}</strong></span>
                    <span class="order-summary-chip is-delivered">Delivered: <strong>{{ $ordersDeliveredCount }}</strong></span>
                  </div>
                </div>
                <div class="info ">
                  @forelse ($orders as $order)
                    @php
                      $statuses = getStatusesLog();
                      $statusIcons = [
                          1 => 'check', // Confirmed
                          2 => 'sync_problem', // Cancellation Initiated
                          3 => 'cancel', // Cancelled
                          4 => 'local_shipping', // Shipped
                          5 => 'house', // Delivered
                      ];
                      $currentStatus = $order['order_status'];
                      $returnType = $order->order_status > 4 ? 'Return' : 'Cancel';
                    @endphp
                    <div class="profile_order_return_box border">
                      <div class="order_status_wrap d-flex align-items-center justify-content-between flex-wrap gap-3">
                        <div class="status_wrap d-flex align-items-start gap-3">
                          <div class="icon active d-flex align-items-center justify-content-center" style="width: 42px; height: 42px; border-radius: 5px;">
                            <span class="material-symbols-outlined font22">{{ $statusIcons[$currentStatus] ?? 'help_outline' }}</span>
                          </div>
                          <div class="txts">
                            <div class="txt">
                              <div class="d-flex align-items-center flex-wrap gap-2 mb-1">
                                <h4 class="font16 mb-0 fw-bold c--blackc">
                                  {{ $statuses[$currentStatus] ?? 'Unknown Status' }}
                                </h4>
                                <span class="order-num-pill">#{{ $order['order_number'] }}</span>
                              </div>
                              <div class="date font13 text-muted">
                                Placed on {{ \Carbon\Carbon::parse($order['created_at'])->format('D, j M Y, h:i A') }}
                              </div>
                              @include('frontend.includes.order-eta-badge', [
                                'status' => $currentStatus,
                                'estimatedDeliveryAt' => $order['estimated_delivery_at'] ?? null,
                              ])
                            </div>
                          </div>
                        </div>
                        <div class="d-flex align-items-center gap-3 flex-wrap ms-auto">
                          <div class="text-end">
                            <span class="d-block font11 text-uppercase text-muted fw-semibold">Order Total</span>
                            <span class="font18 fw-bold text-dark">{{ displayPrice($order['net_total']) }}</span>
                          </div>
                          <div class="viewdetails">
                            <a href="{{ route('order.details', $order['order_number']) }}"
                              title="View Details" class="font14">
                              View Details
                            </a>
                          </div>
                        </div>
                      </div>

                      @foreach ($order->orderProducts as $item)
                        @php
                          $isHomeMenuItem = str_starts_with((string) ($item->variant->sku ?? ''), 'HM-');
                          $itemLink = $isHomeMenuItem ? route('home') : route('product.show', $item->variant->sku);
                          $defaultImage = $item->variant->images[0]->gallery->file_name ?? null;
                          $itemThumb = $defaultImage ? asset('public/uploads/media/products/images/' . $defaultImage) : null;
                          if (!$itemThumb && $isHomeMenuItem) {
                            $hmId = (int) str_replace('HM-', '', (string) $item->variant->sku);
                            $itemThumb = \App\Models\HomeMenu::find($hmId)?->thumbnail_url;
                          }
                          $itemThumb = $itemThumb ?: asset('public/backend/assetss/images/products/product_thumb.jpg');
                        @endphp
                        <div class="product_details py-3 px-4">
                          <a href="{{ $itemLink }}"
                            title="{{ $item->variant->name }}"></a>
                          <figure class="ratio ratio-1000x1000 mb-0" style="max-width: 84px; border-radius: 5px; overflow: hidden;"><img
                              src="{{ $itemThumb }}"
                              alt="{{ $item->variant->name }}" title="{{ $item->variant->name }}" /></figure>
                          <div class="details ps-3">
                            <h3 class="font18 fw-semibold c--blackc mb-1">
                              {{ $item->variant->name }}@if(!empty($item->plate_type)) ({{ ucfirst($item->plate_type) }} Plate)@endif
                            </h3>
                            <p class="font13 text-muted mb-0">Qty: {{ $item->quantity ?? 1 }} &bull; Price: {{ displayPrice($item->sell_price) }}</p>
                          </div>
                        </div>
                        @include('frontend.includes.review-items', [
                            'variantId' => $item->variant->id,
                            'variantName' => $item->variant->name,
                            'review' => $item->review,
                            'orderStatus' => $item->order->order_status,
                            'image' => $itemThumb,
                        ])
                      @endforeach

                      @if ($order->order_status != 3)
                        <div class="exchange border-top py-3 px-4 d-flex justify-content-between align-items-center flex-wrap gap-2 bg-light-subtle">
                          <span class="font14 text-muted">Need to modify or cancel this order?</span>
                          <a class="btn custom-submit-btn learnmore_btn order-action-btn" href="javascript:void(0);"
                            title="{{ $returnType }} Order"
                            onclick="needHelp('{{ Hashids::encode($order->id) }}', '{{ $returnType }}')">
                            {{ $returnType }} Order
                          </a>
                        </div>
                      @endif

                    </div>
                  @empty
                    <div class="empty-orders-card">
                      <span class="material-symbols-outlined empty-icon">receipt_long</span>
                      <h4 class="font22 fw-bold text-dark mb-2">No Orders Found</h4>
                      <p class="text-muted font14 mb-4">You have not placed any orders yet. Start shopping and explore our collections!</p>
                      <a href="{{ route('home') }}" class="btn custom-submit-btn learnmore_btn">
                        Start Shopping
                      </a>
                    </div>
                  @endforelse
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  @include('frontend.includes.review-modal')

  {{-- Help / Cancel Order Modal --}}
  <div class="modal genericmodal fade" id="HelpModal" tabindex="-1" aria-labelledby="HelpModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
      <div class="modal-content">
        <div class="modal-header review-modal-header">
          <div>
            <h5 class="modal-title font20 fw-bold mb-0"><span id="help_title"></span> Order</h5>
            <small class="text-muted">Please share your reason so our team can assist you</small>
          </div>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div id="newHelp" class="d-flex flex-column overflow-hidden flex-grow-1">
          <form id="helpForm" class="allForm d-flex flex-column overflow-hidden flex-grow-1">
            @csrf
            <div class="modal-body">


              <div class="form-element form-textarea mt-3">
                <label for="help_text" class="form-label font13 fw-semibold text-dark mb-2">Reason for Request</label>
                <textarea id="help_text" name="help_text" class="form-field form-control" rows="4"
                  placeholder="Write your cancellation or return reason here..."></textarea>
                <input type="hidden" name="order_type" id="order_type" value="">
                <div id="help-error-container" class="text-danger font12 mt-1"></div>
              </div>
            </div>
            <div class="modal-footer review-modal-actions d-flex align-items-center gap-2">
              <button type="button" class="btn modal-cancel-btn w-50" data-bs-dismiss="modal">Cancel</button>
              <button type="submit" class="btn modal-submit-btn w-50">Submit Request</button>
            </div>
          </form>
        </div>
        <div id="alreadyHelp" style="display: none" class="flex-column overflow-hidden flex-grow-1">
          <div class="modal-body">
            <div class="p-3 rounded border" style="background: #fffaf4; border-color: rgba(236, 97, 0, 0.2) !important; border-radius: 5px !important;">
              <h5 class="fw-bold font16 mb-3 text-dark">Previous Request Status</h5>
              <p class="font14 mb-1"><strong>Request Type:</strong> <span id="userRequest"></span></p>
              <p class="font14 mb-1"><strong>Your Reason:</strong> <span id="userReason"></span></p>
              <p class="font14 mb-1"><strong>Current Status:</strong> <span id="adminStatus" class="badge bg-warning text-dark"></span></p>
              <p class="font14 mb-0"><strong>Response:</strong> <span id="adminResponse"></span></p>
            </div>
          </div>
          <div class="modal-footer review-modal-actions d-flex align-items-center gap-2">
            <button type="button" class="btn modal-cancel-btn w-100" data-bs-dismiss="modal">Close</button>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection

@push('scripts')
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/additional-methods.min.js"></script>

  <script>
    window.addEventListener('load', () => {
      const stars = document.querySelectorAll('.star');

      stars.forEach((star, index) => {
        star.addEventListener('click', () => {
          stars.forEach((s, i) => {
            if (i <= index) {
              s.setAttribute('name', 'star'); // filled icon
              s.classList.add('active'); // add filled style
            } else {
              s.setAttribute('name', 'star-outline'); // outline icon
              s.classList.remove('active'); // remove filled style
            }
          });
        });
      });
    });




    let imgArray = []; // Global array to hold all selected images

    function ImgUpload() {
      $('.upload__inputfile').each(function() {
        $(this).on('change', function(e) {
          let imgWrap = $(this).closest('.upload__box').find('.upload__img-wrap');
          let maxLength = parseInt($(this).attr('data-max_length')) || 10;

          let files = e.target.files;
          let filesArr = Array.prototype.slice.call(files);

          filesArr.forEach(function(file) {
            if (!file.type.match('image.*')) return;

            if (imgArray.length >= maxLength) {
              iziNotify("Error!", "You can only upload up to " + maxLength + " images.", "error");
              return;
            }

            // Prevent duplicates by file name
            if (imgArray.some(f => f.name === file.name)) {
              iziNotify("Info", "Duplicate file skipped: " + file.name, "info");
              return;
            }

            imgArray.push(file);

            let reader = new FileReader();
            reader.onload = function(e) {
              let html = `
        <div class='upload__img-box'>
          <div class='img-bg' style='background-image: url(${e.target.result})' data-file='${file.name}'>
            <div class='upload__img-close'></div>
          </div>
        </div>`;
              imgWrap.append(html);
            };
            reader.readAsDataURL(file);
          });

          // Clear input so re-selection works
          $(this).val('');
        });
      });

      // Remove image on close click
      $('body').on('click', ".upload__img-close", function() {
        let fileName = $(this).parent().data("file");

        imgArray = imgArray.filter(file => file.name !== fileName);

        $(this).closest('.upload__img-box').remove();
      });
    }

    jQuery(document).ready(function() {
      ImgUpload();
    });

    $(document).ready(function() {
      let selectedRating = 0;
      const rememberCheckbox = $('#submitting');
      // Open modal and populate data
      $('.open-review-modal').on('click', function() {
        let that = this;

        let variantId = $(that).data('variant-id');
        let name = $(that).data('variant-name');
        let image = $(that).data('image');
        let reviewId = $(that).data('review-id') || '';
        // let reviewId = $(that).data('review-id') || '';

        // Reset form
        $('#reviewForm')[0].reset();
        $('#modal_variant_id').val(variantId);
        $('#modal_variant_name').text(name);
        $('#modal_variant_image').attr('src', image);
        $('#WriteReviewModal .star').attr('name', 'star-outline').removeClass('active');
        selectedRating = 0;
        $('#review_id').remove();
        $('#WriteReviewModal .modal-title').text(reviewId !== '' ? 'Edit Review' : 'Write Review');


        if (reviewId !== '') {
          $.ajax({
            url: "{{ route('user.get-review') }}",
            type: "GET",
            data: {
              review_id: reviewId
            },
            success: function(response) {
              if (response.success) {
                $('#productreview').val(response.data.productreview || '');
                selectedRating = response.data.rating;

                // ⭐ Update modal stars
                $('#WriteReviewModal .star').each(function(index) {
                  $(this)
                    .toggleClass('active', index < selectedRating)
                    .attr('name', index < selectedRating ? 'star' : 'star-outline');
                });

                // ⭐ Update anchor stars (clicked one)
                $(that).find('.star').each(function(index) {
                  $(this)
                    .toggleClass('active', index < selectedRating)
                    .attr('name', index < selectedRating ? 'star' : 'star-outline');
                });

                // ✅ Inject existing images dynamically
                const container = $('.upload__img-wrap');
                container.empty(); // Clear old previews
                (response.data.images || []).forEach((url, index) => {
                  const filename = url.split('/').pop();
                  const imgBox = `
      <div class="upload__img-box">
        <div class="img-bg" style="background-image: url(${url})"
             data-number="${index}" data-file="${filename}">
          <div class="upload__img-close"></div>
        </div>
      </div>`;
                  container.append(imgBox);
                });

                $('#reviewForm').append(
                  '<input type="hidden" id="review_id" name="review_id" value="' +
                  reviewId +
                  '">'
                );
              }
            },
            error: function() {
              iziNotify('Error!', 'Failed to fetch review data.', 'error');
            },
          });
        }

        $('#WriteReviewModal').modal('show');
      });

      $('.star').on('click', function() {
        selectedRating = $(this).index() + 1;
        $('.star').each(function(index) {
          $(this).attr('name', index < selectedRating ? 'star' : 'star-outline');
        });
      });

      $('#reviewForm').validate({
        ignore: [],
        rules: {
          // productreview: {
          //   // required: true,
          //   maxlength: 10
          // },
          'images[]': {
            extension: "jpg|jpeg|png|webp"
          },
          consent: {
            required: true
          }
        },
        messages: {
          // productreview: {
          //   // required: "Please write your review.",
          //   maxlength: "Review must be at least 10 characters."
          // },
          'images[]': {
            extension: "Only JPG, JPEG, PNG, or WEBP files are allowed."
          },
          consent: {
            required: "You must agree before submitting."
          }
        },
        errorElement: "i",
        errorPlacement: function(error, element) {
          let errorContainer = $(`#${element.attr('id')}-error-container`);
          if (errorContainer.length) {
            error.appendTo(errorContainer);
          } else {
            error.insertAfter(element);
          }
        },
        submitHandler: function(form, event) {
          event.preventDefault(); // ⛔ prevent default redirect

          if (selectedRating === 0) {
            iziNotify("Error!", "Please select a rating.", "error");
            return false;
          }

          let formData = new FormData(form);
          formData.append('rating', selectedRating);

          // Append all selected images
          imgArray.forEach((file, index) => {
            formData.append('images[]', file);
          });

          $.ajax({
            url: '{{ route('user.submit-review') }}', // ✅ your backend route
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            success: function(response) {
              if (response.success) {
                $('#WriteReviewModal').modal('hide');
                iziNotify("", response.message, "success");
                window.location.reload();
              } else {
                iziNotify("Oops!", response.message, "error");
              }
            },
            error: function(xhr) {
              if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                // Laravel validation error format
                let firstError = Object.values(xhr.responseJSON.errors)[0][0]; // Get first error message
                iziNotify("Validation Error!", firstError, "error");
              } else if (xhr.responseJSON && xhr.responseJSON.message) {
                // Custom error message from service
                iziNotify("Error!", xhr.responseJSON.message, "error");
              } else {
                iziNotify("Error!", "Something went wrong. Please try again.", "error");
              }
            }
          });
        }
      });
    });

    function needHelp(id, type) {
      const helpModalEl = document.getElementById('HelpModal');
      const helpModal = bootstrap.Modal.getOrCreateInstance(helpModalEl);

      // Prepare & open modal immediately (0ms perceived delay)
      $('#help_title').text(type);
      $('#order_type').val(id + '_' + type);
      $('#help_text').val('');
      $('#help-error-container').empty();
      $('#newHelp').show();
      $('#alreadyHelp').hide();
      helpModal.show();

      $.ajax({
        url: '{{ route('order.return') }}',
        type: 'POST',
        data: {
          _token: "{{ csrf_token() }}",
          value: id
        },
        success: function(response) {
          if (response && response.success && response.current_status) {
            $('#userRequest').text(response.type || '');
            $('#userReason').text(response.user_reason || '');
            $('#adminStatus').text(response.current_status || '');
            $('#adminResponse').text(response.response || 'Pending review');
            $('#newHelp').hide();
            $('#alreadyHelp').css('display', 'flex');
          }
        },
        error: function(xhr) {
          const msg = xhr?.responseJSON?.message || 'Unable to check previous request status.';
          iziNotify("Error!", msg, "error");
        }
      });
    }

    $('#helpForm').validate({
      rules: {
        help_text: {
          required: true,
          maxlength: 255
        },
      },
      messages: {
        help_text: {
          required: "Please write your query.",
          maxlength: "Query must be at least 255 characters."
        },
      },
      errorElement: "div",
      errorPlacement: function(error, element) {
        let errorContainer = $(`#${element.attr('id')}-error-container`);
        if (errorContainer.length) {
          error.appendTo(errorContainer);
        } else {
          error.insertAfter(element);
        }
      },
      submitHandler: function(form, event) {
        event.preventDefault();
        $.ajax({
          url: '{{ route('order.return.save') }}',
          type: 'POST',
          data: $(form).serialize(),
          success: function(response) {
            if (response.success) {
              $('#HelpModal').modal('hide');
              iziNotify("", response.message, "success");
            } else {
              iziNotify("Oops!", response.message, "error");
            }
          },
          error: function() {
            iziNotify("Error!", error.responseJSON.message, "error");
          }
        });
      }
    });
  </script>
  @include('frontend.includes.order-eta-script')
  <script src="https://unpkg.com/ionicons@4.2.4/dist/ionicons.js"></script>
@endpush
