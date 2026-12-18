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
@php
  // pd($orders);
@endphp
@section('content')
  <section class="furniture_myaccount_wrap account-theme-section orders-page-section pt-3 pb-5">
    <div class="container-xxl">
      <div class="row mb-4">
        <div class="col-lg-12">
          <div class="account-page-header account-hero-bar d-flex align-items-center justify-content-between flex-wrap gap-3">
            <div>
              <span class="account-hero-eyebrow">
                <span class="material-symbols-outlined">receipt_long</span>
                Order #{{ $order['order_number'] }}
              </span>
              <h1 class="fw-bold m-0 font28 text-dark mt-1">Order Details</h1>
              <p class="text-muted m-0 font14 mt-1">View order items, live delivery countdown, status timeline, and invoice.</p>
            </div>
            <div class="d-flex align-items-center gap-2 flex-wrap">
              <a href="{{ route('orders') }}" class="btn account-btn-outline">
                <span class="material-symbols-outlined">arrow_back</span>
                Back to Orders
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
                <div class="heading border-bottom px-4 py-3 d-flex align-items-center justify-content-between flex-wrap gap-2">
                  <div>
                    <h2 class="font20 fw-bold m-0 c--blackc">Order Overview</h2>
                    <span class="font12 text-muted">Placed on {{ \Carbon\Carbon::parse($order['created_at'])->format('D, j M Y, h:i A') }}</span>
                  </div>
                  <span class="order-num-pill">#{{ $order['order_number'] }}</span>
                </div>
                @php
                  use App\Enums\OrderStatus;

                  $labels = OrderStatus::labels();

                  $statusIcons = [
                      OrderStatus::CONFIRMED => 'check_circle', // 1
                      OrderStatus::CANCELLATION_INITIATED => 'sync_problem', // 2
                      OrderStatus::CANCELLED => 'cancel', // 3
                      OrderStatus::SHIPPED => 'local_shipping', // 4
                      OrderStatus::DELIVERED => 'home', // 5
                      OrderStatus::RETURN_ACCEPTED => 'assignment_return', // 6
                      OrderStatus::REFUND_DONE => 'paid', // 7
                  ];

                  $expectedFlow = [OrderStatus::CONFIRMED, OrderStatus::SHIPPED, OrderStatus::DELIVERED];

                  $history = $order->orderHistories->sortBy('created_at');
                  $finalStatuses = [];
                  $existingStatusIds = [];
                  $cutOff = false;

                  foreach ($history as $entry) {
                      $statusId = $entry->status;

                      if ($cutOff) {
                          break;
                      }

                      $finalStatuses[] = [
                          'id' => $statusId,
                          'label' => $labels[$statusId] ?? 'Unknown',
                          'icon' => $statusIcons[$statusId] ?? 'info',
                          'datetime' => \Carbon\Carbon::parse(
                              $entry->scheduled_date . ' ' . $entry->scheduled_time,
                          )->format('M j, Y \a\t g:iA'),
                          'active' => true,
                      ];

                      $existingStatusIds[] = $statusId;

                      if ($statusId == OrderStatus::CANCELLED) {
                          $cutOff = true;
                      }
                  }

                  // If not cancelled, show future steps (from expectedFlow) as inactive
                  if (!$cutOff) {
                      foreach ($expectedFlow as $statusId) {
                          if (!in_array($statusId, $existingStatusIds)) {
                              $finalStatuses[] = [
                                  'id' => $statusId,
                                  'label' => $labels[$statusId] ?? 'Unknown',
                                  'icon' => $statusIcons[$statusId] ?? 'info',
                                  'datetime' => null,
                                  'active' => false,
                              ];
                          }
                      }
                  }

                  // For optional View All logic
                  $totalLogCount = count($finalStatuses);
                  $initialLimit = 3;

                  $latestStatusLog = $order->orderHistories->sortByDesc('created_at')->first();
                  $currentStatus = $latestStatusLog->status ?? null;
                  //pd($statuses[$currentStatus]);
                  //pd($statusIcons[$currentStatus]);

                  // Get latest 3 history entries based on created_at
                  // Latest 3 status IDs
                  // Filter statuses to only those present in orderHistories
                  // $statuses = array_intersect_key($statuses, $historyMap->toArray());

                  // // Latest 3 statuses by created_at
                  // $latestStatusIds = $order->orderHistories->sortBy('created_at')->take(3)->pluck('status')->toArray();
                @endphp

                <div class="info flow-rootX2 p-3 p-md-4">
                  <div class="profile_order_return_box border mb-0">
                    <div class="order_status_wrap d-flex align-items-center justify-content-between flex-wrap gap-3">
                      <div class="status_wrap d-flex align-items-center gap-3">
                        <div class="icon active d-flex align-items-center justify-content-center" style="width: 42px; height: 42px; border-radius: 5px;">
                          <span class="material-symbols-outlined font22">{{ $statusIcons[$currentStatus] ?? 'help_outline' }}</span>
                        </div>
                        <div class="txts">
                          <div class="txt">
                            <div class="d-flex align-items-center flex-wrap gap-2 mb-1">
                              <h4 class="font16 mb-0 fw-bold c--blackc">
                                {{ $labels[$currentStatus] ?? 'Unknown Status' }}
                              </h4>
                              <span class="order-num-pill">#{{ $order['order_number'] }}</span>
                            </div>
                            <div class="date font13 text-muted">
                              Updated on {{ \Carbon\Carbon::parse($latestStatusLog->created_at ?? $order['created_at'])->format('D, j M Y, h:i A') }}
                            </div>
                            @include('frontend.includes.order-eta-badge', [
                              'status' => $currentStatus,
                              'estimatedDeliveryAt' => $order['estimated_delivery_at'] ?? null,
                            ])
                          </div>
                        </div>
                      </div>
                      <div class="text-end ms-auto">
                        <span class="d-block font11 text-uppercase text-muted fw-semibold">Order Total</span>
                        <span class="font18 fw-bold text-dark">{{ displayPrice($order['net_total']) }}</span>
                      </div>
                    </div>

                    @foreach ($items as $item)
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
                      <div class="product_details">
                        <a href="{{ $itemLink }}" title="{{ $item->variant->name }}"></a>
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
                    <div class="delivery_address px-4 py-3 flow-rootX border-top">
                      @php
                        $shippingAddress = json_decode($order->shipping_address, true);
                      @endphp

                      <h4 class="font16 fw-normal text-capital c--gry">Delivery Address</h4>
                      <address>
                        @isset($shippingAddress['name'])
                          <p class="mb-0 fw-semibold">{{ $shippingAddress['name'] }}</p>
                        @endisset

                        @isset($shippingAddress['address'])
                          <p class="mb-0">{{ $shippingAddress['address'] }}</p>
                        @endisset

                        @isset($shippingAddress['state'])
                          <p class="mb-0">{{ $shippingAddress['state'] }}</p>
                        @endisset

                        @isset($shippingAddress['phone'])
                          <p class="mb-0">Phone: {{ $shippingAddress['phone'] }}</p>
                        @endisset
                      </address>

                    </div>
                    <div class="profile_trak_wrap border-top px-4 py-3 flow-rootX">
                      <div class="track_card_wrap">
                        @foreach ($finalStatuses as $index => $status)
                          <div
                            class="track_card {{ $status['active'] ? 'active' : '' }} {{ $index >= $initialLimit ? 'd-none track-toggle' : '' }}">
                            <div class="blk">
                              <div class="icon">
                                <span class="material-symbols-outlined c--whitec">{{ $status['icon'] }}</span>
                              </div>
                              <div class="txt">
                                <h4 class="fw-normal font16">{{ $status['label'] }}</h4>
                                @if ($status['datetime'])
                                  <p class="font14 c--gry">{{ $status['datetime'] }}</p>
                                @endif
                              </div>
                            </div>
                          </div>
                        @endforeach
                      </div>

                      {{-- View All Updates Toggle --}}
                      @if ($totalLogCount > $initialLimit)
                        <div class="viewupdates mt-3">
                          <a href="javascript:void(0)" class="font16 d-inline-flex gap-2 align-items-center"
                            id="toggleTrackLog" title="View All Updates">
                            View All Updates
                            <span class="material-symbols-outlined">expand_more</span>
                          </a>
                        </div>
                      @endif
                    </div>



                    <div class="total_item_wrap border-top px-4 py-3 d-flex align-items-center justify-content-between">
                      <h4 class="font17 fw-semibold c--blackc mb-0">Total Order Price</h4>
                      <h3 class="font22 fw-bold c--blackc mb-0">{{ displayPrice($order['net_total']) }}
                      </h3>
                    </div>
                    <div class="download_invoicewrap border-top px-4 py-3 bg-light-subtle d-flex align-items-center justify-content-between flex-wrap gap-2">
                      <div class="payment_method font16 c--success">
                        {{ $order['payment_method_display'] }}:
                        {{ displayPrice($order['net_total']) }}</div>

                      <div class="download">
                        <a href="{{ route('order-invoice.download', Hashids::encode($order['id'])) }}"
                          class="btn custom-submit-btn learnmore_btn order-action-btn"
                          title="Download Invoice">
                          Download Invoice</a>
                      </div>
                    </div>
                  </div>
                </div>

              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  @include('frontend.includes.review-modal')

@endsection

@push('scripts')
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/additional-methods.min.js"></script>

  <script>
    document.getElementById('toggleTrackLog')?.addEventListener('click', function() {
      document.querySelectorAll('.track-toggle').forEach(el => el.classList.toggle('d-none'));
      const btn = this.querySelector('.material-symbols-outlined');
      btn.textContent = btn.textContent === 'expand_more' ? 'expand_less' : 'expand_more';
      this.innerHTML = btn.textContent === 'expand_less' ?
        'Hide Updates <span class="material-symbols-outlined">expand_less</span>' :
        'View All Updates <span class="material-symbols-outlined">expand_more</span>';
    });
  </script>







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
        let that = this; // ✅ Fix: define 'that' at the top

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

      // $(document).on('click', '.star', function() {
      //   selectedRating = $(this).index() + 1;

      //   $('.star').each(function(index) {
      //     $(this)
      //       .toggleClass('active', index < selectedRating)
      //       .attr('name', index < selectedRating ? 'star' : 'star-outline');
      //   });
      // });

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
  </script>
  @include('frontend.includes.order-eta-script')
  <script src="https://unpkg.com/ionicons@4.2.4/dist/ionicons.js"></script>
@endpush
