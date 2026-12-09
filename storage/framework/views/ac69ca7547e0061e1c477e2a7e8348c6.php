<?php $__env->startSection('page-styles'); ?>
  <link href="<?php echo e(asset('/public/backend/assetss/select2/select2.min.css')); ?>" rel="stylesheet" />
  <link href="<?php echo e(asset('/public/backend/assetss/daterangepicker.css')); ?>" rel="stylesheet" />
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
  <?php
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
  ?>

  <?php if (isset($component)) { $__componentOriginal269900abaed345884ce342681cdc99f6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal269900abaed345884ce342681cdc99f6 = $attributes; } ?>
<?php $component = App\View\Components\Breadcrumb::resolve(['pageTitle' => $pageTitle,'skipLevels' => $order->id ? [1] : []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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

  <div class="shipment-edit-shell">
    <div class="card card-h-100 mb-3">
      <div class="card-header shipment-edit-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
          <div class="d-flex align-items-center flex-wrap gap-2">
            <h4 class="order-detail-title mb-0"><?php echo e($cardHeader); ?></h4>
            <span class="badge order-status-badge <?php echo e($currentStatusBadge); ?>" id="shipmentCurrentStatusBadge">
              <?php echo e($order->order_status_text ?? ($shippingStatus[$order->order_status ?? 0] ?? 'Unknown')); ?>

            </span>
          </div>
          <div class="order-detail-meta d-flex align-items-center flex-wrap gap-2 mt-1">
            <span class="order-meta-item">
              <i class="ri-hashtag"></i>
              <span>Order #<?php echo e($order->order_number ?? 'N/A'); ?></span>
            </span>
            <span class="order-meta-sep" aria-hidden="true">&bull;</span>
            <span class="order-meta-item">
              <i class="ri-user-3-line"></i>
              <span><?php echo e($customerName); ?></span>
            </span>
            <span class="order-meta-sep" aria-hidden="true">&bull;</span>
            <span class="order-meta-item">
              <i class="mdi mdi-credit-card-outline"></i>
              <span><?php echo e($order->payment_method_display ?? 'N/A'); ?></span>
            </span>
          </div>
        </div>
      </div>

      <form id="shipmentForm" novalidate>
        <?php echo csrf_field(); ?>
        <div class="card-body">
          <div class="row g-3">
            <div class="col-md-6">
              <div class="required">
                <label for="order_number_display" class="form-label">Order No</label>
                <div class="shipment-input-icon-wrap">
                  <i class="ri-hashtag shipment-field-icon"></i>
                  <input type="text" id="order_number_display" class="form-control shipment-readonly-input" readonly
                    value="<?php echo e($order->order_number ?? ''); ?>">
                </div>
                <div id="order_number-error-container"></div>
              </div>
            </div>

            <div class="col-md-6">
              <div class="required">
                <label for="order_status" class="form-label">Order Status</label>
                <select name="order_status" id="order_status" class="form-select select2">
                  <?php $__currentLoopData = $shippingStatus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if($key > 0): ?>
                      <option value="<?php echo e(Hashids::encode($key)); ?>" data-status-code="<?php echo e($key); ?>"
                        <?php echo e(($order->order_status ?? null) == $key ? 'selected' : ''); ?>>
                        <?php echo e($status); ?>

                      </option>
                    <?php endif; ?>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
                    value="<?php echo e($scheduledDate ? $scheduledDate : now()->format('d/m/Y')); ?>"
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
                    value="<?php echo e($scheduledTime ? $scheduledTime : now()->format('H:i')); ?>">
                </div>
                <div id="scheduled_time-error-container" class="shipment-error-msg"></div>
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
          <a href="<?php echo e(route('admin.shipment-management')); ?>"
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
        <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('order-manage.order-history-table', ['order' => $order]);

$__html = app('livewire')->mount($__name, $__params, 'lw-175173849-0', $__slots ?? [], get_defined_vars());

echo $__html;

unset($__html);
unset($__name);
unset($__params);
unset($__split);
if (isset($__slots)) unset($__slots);
?>
      </div>
    </div>
  </div>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('page-scripts'); ?>
  <script src="<?php echo e(asset('/public/backend/assetss/js/jquery.validate.min.js')); ?>"></script>
  <script src="<?php echo e(asset('/public/backend/assetss/select2/select2.min.js')); ?>"></script>
  <script src="<?php echo e(asset('/public/backend/assetss/js/moment.min.js')); ?>"></script>
  <script src="<?php echo e(asset('/public/backend/assetss/js/daterangepicker.js')); ?>"></script>
  <script src="<?php echo e(asset('/public/common/js/custom_input.js?v=' . time())); ?>"></script>
  <script>
    $(function() {
      const shipmentUpdateUrlTemplate = `<?php echo e(rtrim(request()->getBaseUrl(), '/') . route('admin.shipment-management.update', ':id', false)); ?>`;
      const hashedOrderId = '<?php echo e($hashedOrderId); ?>';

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
          }
        },
        messages: {
          order_status: {
            required: "<?php echo e(__('validation.required', ['attribute' => 'Order Status'])); ?>"
          },
          scheduled_date: {
            required: "<?php echo e(__('validation.required', ['attribute' => 'Schedule Date'])); ?>"
          },
          scheduled_time: {
            required: "<?php echo e(__('validation.required', ['attribute' => 'Schedule Time'])); ?>"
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
<?php $__env->stopSection(); ?>

<?php echo $__env->make('backend.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\foodtruck\resources\views/backend/pages/order-manage/shipping/form.blade.php ENDPATH**/ ?>