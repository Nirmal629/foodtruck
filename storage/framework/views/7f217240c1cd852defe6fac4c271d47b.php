<?php $__env->startPush('component-styles'); ?>
  <link rel="stylesheet" href="<?php echo e(asset('/public/backend/assetss/cropper/cropper.min.css')); ?>" />
  <script src="<?php echo e(asset('/public/backend/assetss/cropper/cropper.min.js')); ?>"></script>
<?php $__env->stopPush(); ?>

<div class="site-upload-pic">
  <label class="-label" for="file" title="Click to upload logo">
    <span><i class="mdi mdi-camera"></i> Change Logo</span>
  </label>
  <input id="file" type="file" accept="image/jpeg, image/png, image/webp" data-route="<?php echo e($route); ?>"
    style="display:none;" />
  <img id="cropped-image" src="<?php echo e($imageLink); ?>" alt="Store Logo" />
</div>
<span class="text-muted d-block mt-1" style="font-size: 12px;">
  Only JPG, PNG &amp; WebP (Max 2MB). Uploaded resolution &amp; aspect ratio are preserved cleanly.
</span>

<div id="cropper-modal" class="modal fade cropper-logo-modal" tabindex="-1" role="dialog"
  aria-labelledby="standard-modalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title d-flex align-items-center gap-2" id="standard-modalLabel">
          <i class="ri-image-edit-line font-18"></i>
          <span>Upload Store Logo</span>
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="cropper-logo-hint">
          <i class="ri-crop-line"></i>
          <span>Adjust the crop selection below or save the original image directly.</span>
        </div>
        <div class="component-img-container">
          <img id="image" src="" alt="Picture" />
        </div>
      </div>
      <div class="modal-footer justify-content-between">
        <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Cancel</button>
        <div class="d-flex align-items-center gap-2 flex-wrap">
          <button type="button" class="btn btn-sm btn-outline-secondary" id="upload-original-button">
            Use Original (Exact Size)
          </button>
          <button type="button" class="btn btn-sm btn-primary" id="crop-button">Crop &amp; Save</button>
        </div>
      </div>
    </div>
  </div>
</div>

<?php $__env->startPush('component-scripts'); ?>
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      let cropper;
      let currentSelectedFile = null;
      const fileInput = document.getElementById('file');
      const cropButton = document.getElementById('crop-button');
      const uploadOriginalButton = document.getElementById('upload-original-button');
      const croppedImage = document.getElementById('cropped-image');
      const modalElement = document.getElementById('cropper-modal');
      const imageElement = document.getElementById('image');

      if (!fileInput || !cropButton || !croppedImage || !modalElement || !imageElement) {
        return;
      }

      if (modalElement.parentElement !== document.body) {
        document.body.appendChild(modalElement);
      }

      const modal = new bootstrap.Modal(modalElement);
      const maxSizeKB = <?php echo e((int) ($max_size ?? 2048)); ?>;
      const targetWidth = <?php echo e(!empty($resolution[0]) ? (int) $resolution[0] : 'null'); ?>;
      const targetHeight = <?php echo e(!empty($resolution[1]) ? (int) $resolution[1] : 'null'); ?>;

      function uploadLogoBlob(blob, filename) {
        if (blob.size > maxSizeKB * 1024) {
          swalNotify(
            "Error!",
            `The image size exceeds ${maxSizeKB} KB. Please choose a smaller image file.`,
            "error"
          );
          return;
        }

        const route = fileInput.dataset.route;
        if (!route) {
          return;
        }

        const formData = new FormData();
        formData.append('image', blob, filename);
        formData.append('_token', "<?php echo e(csrf_token()); ?>");

        fetch(route, {
            method: 'POST',
            body: formData,
            headers: {
              'X-Requested-With': 'XMLHttpRequest',
            },
          })
          .then((response) => response.json())
          .then((data) => {
            if (data.success) {
              croppedImage.src = data.path;
              modal.hide();
              swalNotify("Success!", data.message, "success");
              document.querySelectorAll('.leftside-menu .logo-lg img, #header-logo').forEach(function(img) {
                img.src = data.path;
              });
            } else {
              swalNotify("Oops!", data.message, "error");
            }
          })
          .catch((error) => {
            console.error(error);
            swalNotify("Error!", error.message || "An unexpected error occurred.", "error");
          });
      }

      fileInput.addEventListener('change', function(event) {
        const file = event.target.files[0];
        if (!file) {
          return;
        }
        currentSelectedFile = file;
        const imageURL = URL.createObjectURL(file);
        imageElement.src = imageURL;

        imageElement.onload = () => {
          modal.show();
        };
      });

      modalElement.addEventListener('shown.bs.modal', function() {
        if (cropper) {
          cropper.destroy();
        }

        cropper = new Cropper(imageElement, {
          aspectRatio: NaN,
          viewMode: 1,
          autoCropArea: 1,
          responsive: true,
        });
      });

      modalElement.addEventListener('hidden.bs.modal', function() {
        if (cropper) {
          cropper.destroy();
          cropper = null;
        }
        fileInput.value = '';
      });

      if (uploadOriginalButton) {
        uploadOriginalButton.addEventListener('click', function() {
          if (!currentSelectedFile) {
            return;
          }
          uploadLogoBlob(currentSelectedFile, currentSelectedFile.name || 'logo.png');
        });
      }

      cropButton.addEventListener('click', function() {
        if (!cropper) {
          return;
        }

        const canvasOptions = {
          imageSmoothingEnabled: true,
          imageSmoothingQuality: 'high',
        };
        if (targetWidth && targetHeight) {
          canvasOptions.width = targetWidth;
          canvasOptions.height = targetHeight;
        }

        const croppedCanvas = cropper.getCroppedCanvas(canvasOptions);
        if (!croppedCanvas) {
          return;
        }

        const outputMime = currentSelectedFile && ['image/png', 'image/webp', 'image/jpeg'].includes(currentSelectedFile.type)
          ? currentSelectedFile.type
          : 'image/png';
        const ext = outputMime === 'image/jpeg' ? 'jpg' : (outputMime === 'image/webp' ? 'webp' : 'png');

        croppedCanvas.toBlob((blob) => {
          if (!blob) {
            return;
          }
          uploadLogoBlob(blob, 'logo.' + ext);
        }, outputMime, 0.96);
      });
    });
  </script>
<?php $__env->stopPush(); ?>
<?php /**PATH C:\xampp\htdocs\foodtruck\resources\views/components/image-uploader.blade.php ENDPATH**/ ?>