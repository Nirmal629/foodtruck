<?php $__env->startSection('page-styles'); ?>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
  <?php if (isset($component)) { $__componentOriginal269900abaed345884ce342681cdc99f6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal269900abaed345884ce342681cdc99f6 = $attributes; } ?>
<?php $component = App\View\Components\Breadcrumb::resolve(['pageTitle' => $pageTitle,'skipLevels' => $payment_gateway->id ? [0, 2] : [0]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
  <?php if (isset($component)) { $__componentOriginal010d7f86e3f33f397845e24b9949ed37 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal010d7f86e3f33f397845e24b9949ed37 = $attributes; } ?>
<?php $component = App\View\Components\FormCard::resolve(['formTitle' => $cardHeader,'backRoute' => route('admin.payments'),'formId' => 'payment_gatewayForm'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\FormCard::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <div class="row">
      <div class="col-md-4">
        <div class="mb-3 required">
          <label class="form-label">Gateway Name</label>
          <input class="form-control" type="text" name="gatewayname" id="gatewayname"
            value="<?php echo e($payment_gateway->gateway_name); ?>" readonly>
          <div id="gatewayname-error-container"></div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="mb-3 required">
          <label class="form-label">Gateway Mode</label>
          <input class="form-control" type="text" name="gatewaymode" id="gatewaymode"
            value="<?php echo e($payment_gateway->gateway_mode); ?>" readonly>
          <div id="gatewaymode-error-container"></div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="mb-3">
          <label class="form-label">Gateway Key </label>
          <input class="form-control" type="text" name="gatewaykey" id="gatewaykey"
            value="<?php echo e($payment_gateway->gateway_key); ?>">
          <div id="gatewaykey-error-container"></div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="mb-3">
          <label class="form-label">Gateway Secret </label>
          <input class="form-control" type="text" name="gatewaysecret" id="gatewaysecret"
            value="<?php echo e($payment_gateway->gateway_secret); ?>">
          <div id="gatewaysecret-error-container"></div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="mb-3">
          <label class="form-label">Gateway Other Info </label>
          <input class="form-control" type="text" name="other_info" id="other_info"
            value="<?php echo e($payment_gateway->gateway_other); ?>">
          <div id="other_info-error-container"></div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="mb-3 required">
          <label class="form-label">Status </label>
          <select name="status" id="div_status" class="form-select">
            <option value="1" <?php echo e($payment_gateway->status === 1 ? 'selected' : ''); ?>>Active</option>
            <option value="0" <?php echo e($payment_gateway->status === 0 ? 'selected' : ''); ?>>Inactive</option>
          </select>
        </div>
      </div>
    </div>
   <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal010d7f86e3f33f397845e24b9949ed37)): ?>
<?php $attributes = $__attributesOriginal010d7f86e3f33f397845e24b9949ed37; ?>
<?php unset($__attributesOriginal010d7f86e3f33f397845e24b9949ed37); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal010d7f86e3f33f397845e24b9949ed37)): ?>
<?php $component = $__componentOriginal010d7f86e3f33f397845e24b9949ed37; ?>
<?php unset($__componentOriginal010d7f86e3f33f397845e24b9949ed37); ?>
<?php endif; ?>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('page-scripts'); ?>
  <script src="<?php echo e(asset('/public/backend/assetss/js/jquery.validate.min.js')); ?>"></script>
  <script>
    $(document).ready(function() {
      $('#payment_gatewayForm').validate({
        rules: {
          gatewayname: {
            required: true,
            maxlength: 30
          },
          gatewaymode: {
            required: true,
            maxlength: 30
          },
          gatewaykey: {
            // required: true,
            maxlength: 255
          },
          gatewaysecret: {
            // required: true,
            maxlength: 255
          },
          status: {
            required: true
          }
        },
        messages: {
          gatewayname: {
            required: "<?php echo e(__('validation.required', ['attribute' => 'Gateway Name'])); ?>",
            maxlength: "<?php echo e(__('validation.maxlength', ['attribute' => 'Gateway Name', 'max' => '30'])); ?>"
          },
          gatewaymode: {
            required: "<?php echo e(__('validation.required', ['attribute' => 'Gateway Mode'])); ?>",
            maxlength: "<?php echo e(__('validation.maxlength', ['attribute' => 'Gateway Mode', 'max' => '30'])); ?>"
          },
          gatewaykey: {
            required: "<?php echo e(__('validation.required', ['attribute' => 'Gateway Key'])); ?>",
            maxlength: "<?php echo e(__('validation.maxlength', ['attribute' => 'Gateway Key', 'max' => '255'])); ?>"
          },
          gatewaysecret: {
            required: "<?php echo e(__('validation.required', ['attribute' => 'Gateway Secret'])); ?>",
            maxlength: "<?php echo e(__('validation.maxlength', ['attribute' => 'Gateway Secret', 'max' => '255'])); ?>"
          },
          status: {
            required: "<?php echo e(__('validation.required', ['attribute' => 'Status'])); ?>"
          }
        },
        errorElement: "div",
        errorPlacement: function(error, element) {
          let errorContainer = $(`#${element.attr('id')}-error-container`);
          if (errorContainer.length) {
            error.appendTo(errorContainer);
          } else {
            error.insertAfter(element); // Fallback
          }
        },
        highlight: function(element) {
          $(element).addClass("is-invalid").removeClass("is-valid");
        },
        unhighlight: function(element) {
          $(element).removeClass("is-invalid").addClass("is-valid");
        },
        submitHandler: function(form) {
          let formID = '<?php echo e(Hashids::encode($payment_gateway->id ?? '')); ?>'
          let url = "<?php echo e(route('admin.payments.store')); ?>"
          if (formID)
            url = `<?php echo e(route('admin.payments.update', ':id')); ?>`.replace(':id', formID);

          $.ajax({
            type: "POST",
            url: url,
            data: $('#payment_gatewayForm').serialize(),
            success: function(response) {
              if (response.success) {
                $('.is-valid').removeClass('is-valid')
                swalNotify("Success!", response.message, "success");
                if (!formID) {
                  $('#payment_gatewayForm')[0].reset();
                }
              } else {
                swalNotify("Oops!", response.message, "error");
              }
            },
            error: function(error) {
              swalNotify("Error!", error.responseJSON.message, "error");
            }
          })
        }
      });
    });
  </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('backend.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\foodtruck\resources\views/backend/pages/system/payments/form.blade.php ENDPATH**/ ?>