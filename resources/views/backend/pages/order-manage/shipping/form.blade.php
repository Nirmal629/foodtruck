@extends('backend.layouts.app')
@section('page-styles')
  <link href="{{ asset('/public/backend/assetss/select2/select2.min.css') }}" rel="stylesheet" />
  <link href="{{ asset('/public/backend/assetss/daterangepicker.css') }}" rel="stylesheet" />
@endsection
@section('content')
  @php
    $hashedOrderId = Hashids::encode($order->id ?? '');
    $orderUser = $order->user ?? null;
    $shippingAddress = is_string($order->shipping_address ?? null)
      ? json_decode($order->shipping_address)
      : (is_array($order->shipping_address ?? null) ? (object) $order->shipping_address : null);
    $customerName = $orderUser
      ? trim(($orderUser->first_name ?? '') . ' ' . ($orderUser->middle_name ?? '') . ' ' . ($orderUser->last_name ?? ''))
      : '';
    if ($customerName === '') {
      $customerName = $shippingAddress?->name ?? 'N/A';
    }

    $currentStatusBadge = match ((int) ($order->order_status ?? 0)) {
      1, 4, 5 => 'badge-success-lighten',
      2, 6 => 'badge-warning-lighten',
      7 => 'badge-info-lighten',
      default => 'badge-danger-lighten',
    };
  @endphp

  <x-breadcrumb :pageTitle="$pageTitle" :skipLevels="$order->id ? [1] : []" />

  <div class="shipment-edit-shell">
    <div class="card card-h-100 mb-3">
      <div class="card-header shipment-edit-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
          <div class="d-flex align-items-center flex-wrap gap-2">
            <h4 class="order-detail-title mb-0">{{ $cardHeader }}</h4>
            <span class="badge order-status-badge {{ $currentStatusBadge }}" id="shipmentCurrentStatusBadge">
              {{ $order->order_status_text ?? ($shippingStatus[$order->order_status ?? 0] ?? 'Unknown') }}
            </span>
          </div>
          <div class="order-detail-meta d-flex align-items-center flex-wrap gap-2 mt-1">
            <span class="order-meta-item">
              <i class="ri-hashtag"></i>
              <span>Order #{{ $order->order_number ?? 'N/A' }}</span>
            </span>
            <span class="order-meta-sep" aria-hidden="true">&bull;</span>
            <span class="order-meta-item">
              <i class="ri-user-3-line"></i>
              <span>{{ $customerName }}</span>
            </span>
            <span class="order-meta-sep" aria-hidden="true">&bull;</span>
            <span class="order-meta-item">
              <i class="mdi mdi-credit-card-outline"></i>
              <span>{{ $order->payment_method_display ?? 'N/A' }}</span>
            </span>
          </div>
        </div>
      </div>

      <form id="shipmentForm" novalidate>
        @csrf
        <div class="card-body">
          <div class="row g-3">
            <div class="col-md-6">
              <div class="required">
                <label for="order_number_display" class="form-label">Order No</label>
                <div class="shipment-input-icon-wrap">
                  <i class="ri-hashtag shipment-field-icon"></i>
                  <input type="text" id="order_number_display" class="form-control shipment-readonly-input" readonly
                    value="{{ $order->order_number ?? '' }}">
                </div>
                <div id="order_number-error-container"></div>
              </div>
            </div>

            <div class="col-md-6">
              <div class="required">
                <label for="order_status" class="form-label">Order Status</label>
                <select name="order_status" id="order_status" class="form-select select2">
                  @foreach ($shippingStatus as $key => $status)
                    @if ($key > 0)
                      <option value="{{ Hashids::encode($key) }}" data-status-code="{{ $key }}"
                        {{ ($order->order_status ?? null) == $key ? 'selected' : '' }}>
                        {{ $status }}
                      </option>
                    @endif
                  @endforeach
                </select>
                <div id="order_status-error-container"></div>
              </div>
            </div>

            <div class="col-md-6">
              <div class="required">
                <label for="scheduled_date" class="form-label">Scheduled Date</label>
                <div class="shipment-input-icon-wrap">
                  <i class="mdi mdi-calendar-range shipment-field-icon"></i>
                  <input type="text" class="form-control shipment-date-input" name="scheduled_date" id="scheduled_date"
                    value="{{ $scheduledDate ? $scheduledDate : now()->format('d/m/Y') }}"
                    placeholder="DD/MM/YYYY" autocomplete="off" readonly>
                </div>
                <div id="scheduled_date-error-container" class="shipment-error-msg"></div>
              </div>
            </div>

            <div class="col-md-6">
              <div class="required">
                <label for="scheduled_time" class="form-label">Scheduled Time</label>
                <div class="shipment-input-icon-wrap">
                  <i class="ri-time-line shipment-field-icon"></i>
                  <input type="time" class="form-control shipment-time-input" name="scheduled_time" id="scheduled_time"
                    value="{{ $scheduledTime ? $scheduledTime : now()->format('H:i') }}">
                </div>
                <div id="scheduled_time-error-container" class="shipment-error-msg"></div>
              </div>
            </div>

            @php
              $prefillEtaMinutes = '';
              if (!empty($order->estimated_delivery_at)) {
                $remainingSec = now()->diffInSeconds($order->estimated_delivery_at, false);
                $prefillEtaMinutes = $remainingSec > 0 ? (int) ceil($remainingSec / 60) : ($order->estimated_delivery_minutes ?? '');
              } elseif (!empty($order->estimated_delivery_minutes)) {
                $prefillEtaMinutes = (int) $order->estimated_delivery_minutes;
              }
            @endphp
            <div class="col-md-6">
              <div class="not-required">
                <label for="estimated_delivery_minutes" class="form-label">Estimated Delivery Time (Minutes)</label>
                <div class="shipment-input-icon-wrap">
                  <i class="ri-timer-line shipment-field-icon"></i>
                  <input type="number" min="1" max="10080" step="1"
                    class="form-control"
                    style="padding-left: 2.35rem;"
                    name="estimated_delivery_minutes"
                    id="estimated_delivery_minutes"
                    value="{{ $prefillEtaMinutes }}"
                    placeholder="Enter delivery time in minutes (e.g. 30)">
                </div>
                <small class="text-muted d-block mt-1">
                  @if (!empty($order->estimated_delivery_at))
                    Current ETA: <strong>{{ $order->estimated_delivery_at->format('d M Y, h:i A') }}</strong> (clear to show "Your order is processing").
                  @else
                    Leave empty to show <strong>"Your order is processing"</strong> on customer's order profile.
                  @endif
                </small>
                <div id="estimated_delivery_minutes-error-container" class="shipment-error-msg"></div>
              </div>
            </div>

            <div class="col-12">
              <div class="not-required">
                <label for="description" class="form-label">Description / Shipment Note</label>
                <textarea rows="3" class="form-control" name="description" id="description"
                  placeholder="Add tracking details, courier remarks, or delivery notes..."></textarea>
                <div id="description-error-container"></div>
              </div>
            </div>
          </div>
        </div>

        <div class="card-footer order-detail-footer d-flex justify-content-between align-items-center flex-wrap gap-2">
          <a href="{{ route('admin.shipment-management') }}"
            class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-1 order-footer-back-btn">
            <i class="ri-arrow-left-line font-15"></i>
            <span>Back</span>
          </a>
          <button type="submit" id="shipmentSubmitBtn"
            class="btn btn-sm btn-dark d-inline-flex align-items-center gap-1 shipment-submit-btn">
            <i class="ri-check-line font-15"></i>
            <span>Update Shipment</span>
          </button>
        </div>
      </form>
    </div>

    <div class="card card-h-100 shipment-history-card">
      <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div class="d-flex align-items-center gap-2">
          <i class="mdi mdi-timeline-text-outline font-18 text-muted"></i>
          <h4 class="header-title mb-0">Order Status History</h4>
        </div>
        <span class="order-section-count">Timeline</span>
      </div>
      <div class="card-body">
        <livewire:order-manage.order-history-table :order="$order" />
      </div>
    </div>
  </div>
@endsection
@section('page-scripts')
  <script src="{{ asset('/public/backend/assetss/js/jquery.validate.min.js') }}"></script>
  <script src="{{ asset('/public/backend/assetss/select2/select2.min.js') }}"></script>
  <script src="{{ asset('/public/backend/assetss/js/moment.min.js') }}"></script>
  <script src="{{ asset('/public/backend/assetss/js/daterangepicker.js') }}"></script>
  <script src="{{ asset('/public/common/js/custom_input.js?v=' . time()) }}"></script>
  <script>
    $(function() {
      const shipmentUpdateUrlTemplate = `{{ rtrim(request()->getBaseUrl(), '/') . route('admin.shipment-management.update', ':id', false) }}`;
      const hashedOrderId = '{{ $hashedOrderId }}';

      if ($.fn.select2) {
        $('#order_status').select2({
          placeholder: 'Select Status',
          width: '100%'
        });
      }

      if ($.fn.daterangepicker && typeof moment !== 'undefined') {
        const $dateInput = $('#scheduled_date');
        const initialMoment = moment($dateInput.val(), 'DD/MM/YYYY', true).isValid()
          ? moment($dateInput.val(), 'DD/MM/YYYY')
          : moment();

        $dateInput.daterangepicker({
          singleDatePicker: true,
          showDropdowns: true,
          autoApply: true,
          startDate: initialMoment,
          locale: {
            format: 'DD/MM/YYYY'
          }
        }, function(start) {
          $dateInput.val(start.format('DD/MM/YYYY')).valid();
        });
      }

      $.validator.addMethod("dateFormat", function(value, element) {
        return this.optional(element) || /^\d{2}\/\d{2}\/\d{4}$/.test(value);
      }, "Please enter a valid date in the format dd/mm/yyyy.");

      $('#shipmentForm').validate({
        rules: {
          order_status: {
            required: true
          },
          scheduled_date: {
            required: true,
            dateFormat: true
          },
          scheduled_time: {
            required: true
          },
          estimated_delivery_minutes: {
            digits: true,
            min: 1,
            max: 10080
          }
        },
        messages: {
          order_status: {
            required: "{{ __('validation.required', ['attribute' => 'Order Status']) }}"
          },
          scheduled_date: {
            required: "{{ __('validation.required', ['attribute' => 'Schedule Date']) }}"
          },
          scheduled_time: {
            required: "{{ __('validation.required', ['attribute' => 'Schedule Time']) }}"
          },
          estimated_delivery_minutes: {
            digits: "Please enter whole minutes (e.g. 30).",
            min: "Estimated delivery time must be at least 1 minute.",
            max: "Estimated delivery time cannot exceed 10080 minutes."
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
          if (!hashedOrderId) return false;
          const url = shipmentUpdateUrlTemplate.replace(':id', hashedOrderId);
          const $btn = $('#shipmentSubmitBtn');
          $btn.prop('disabled', true);

          $.ajax({
            type: "POST",
            url: url,
            data: $('#shipmentForm').serialize(),
            success: function(response) {
              if (response.success) {
                swalNotify("Success!", response.message, "success");
                $(form).find(".is-valid, .is-invalid").removeClass("is-valid is-invalid");
                $('#description').val('');

                const $selectedOpt = $('#order_status option:selected');
                const statusLabel = $.trim($selectedOpt.text());
                const statusCode = Number($selectedOpt.data('status-code') || 0);
                const $badge = $('#shipmentCurrentStatusBadge');
                if ($badge.length && statusLabel) {
                  $badge.removeClass('badge-success-lighten badge-warning-lighten badge-info-lighten badge-danger-lighten');
                  if ([1, 4, 5].includes(statusCode)) $badge.addClass('badge-success-lighten');
                  else if ([2, 6].includes(statusCode)) $badge.addClass('badge-warning-lighten');
                  else if (statusCode === 7) $badge.addClass('badge-info-lighten');
                  else $badge.addClass('badge-danger-lighten');
                  $badge.text(statusLabel);
                }

                if (window.Livewire) {
                  Livewire.dispatch('refreshComponent');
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
@endsection
