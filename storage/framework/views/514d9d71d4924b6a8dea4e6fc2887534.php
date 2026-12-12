<div>
  <div class="order-summary-table-wrap">
    <div class="table-responsive">
      <table class="table table-centered mb-0">
        <thead>
          <tr>
            <th class="sl-col">
              <div class="form-check">
                <input type="checkbox" class="form-check-input" id="maincheck">
                <label class="form-check-label" for="customCheck1"></label>
              </div>
            </th>
            <th class="">Sl.</th>
            <th class="">Action</th>
            <?php echo $__env->make('livewire.includes.datatable-header-sort', [
                'colName' => 'country_id',
                'displayName' => 'Country',
            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

            <?php echo $__env->make('livewire.includes.datatable-header-sort', [
                'colName' => 'name',
                'displayName' => 'State Name',
            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            
            <?php echo $__env->make('livewire.includes.datatable-header-sort', [
                'colName' => 'created_by',
                'displayName' => 'Created By',
            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php echo $__env->make('livewire.includes.datatable-header-sort', [
                'colName' => 'updated_by',
                'displayName' => 'Updated By',
            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
          </tr>
        </thead>
        <tbody>
          <!--[if BLOCK]><![endif]--><?php if($locations->count() > 0): ?>
            <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $locations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $location): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <?php $hashedID = Hashids::encode($location->id); ?>
              <tr id="row_<?php echo e($hashedID); ?>">
                <td>
                  <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="check_<?php echo e($hashedID); ?>">
                    <label class="form-check-label"></label>
                  </div>
                </td>
                <td class=""><?php echo e($serialNumber++); ?></td>
                <td class="table-action ">
                  <div class="d-flex">
                    <a href="<?php echo e(route('admin.states.edit', $hashedID)); ?>" class="action-icon text-info" title="Edit">
                      <i class="ri-pencil-line"></i></a>
                    <a href="javascript: void(0);" class="action-icon text-danger" title="Remove"
                      onclick="deleteRecord('<?php echo e($hashedID); ?>')"> <i class="ri-delete-bin-line"></i></a>
                  </div>
                </td>
                <td class=""><?php echo e($location->country->name); ?> (<?php echo e($location->country->code); ?>)</td>
                <td class=""><?php echo e($location->name); ?></td>
                
                <td class=" updatedby">
                  <div class="thumb">
                    <span class="account-user-avatar">
                      <img src=<?php echo e(userImageById('admin', $location->created_by)['thumbnail']); ?> alt="user-image"
                        width="32" class="rounded-circle">
                    </span>
                    <div class="inf">
                      <?php echo e($location->created_by ? userNameById('admin', $location->created_by) : 'N/A'); ?>

                      <span><?php echo e(convertDateTimeHours($location->created_at)); ?></span>
                    </div>
                  </div>
                </td>
                <td class=" updatedby">
                  <div class="thumb">
                    <span class="account-user-avatar">
                      <img src=<?php echo e(userImageById('admin', $location->updated_by)['thumbnail']); ?> alt="user-image"
                        width="32" class="rounded-circle">
                    </span>
                    <div class="inf">
                      <?php echo e($location->updated_by ? userNameById('admin', $location->updated_by) : 'N/A'); ?>

                      <span><?php echo e(convertDateTimeHours($location->updated_at)); ?></span>
                    </div>
                  </div>
                </td>

              </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
          <?php else: ?>
            <tr>
              <td colspan="7" class="table-empty-cell">
                <div class="table-empty-card">
                  <div class="table-empty-icon">
                    <i class="mdi mdi-map-marker-outline"></i>
                  </div>
                  <h6 class="table-empty-title">No States Found</h6>
                  <p class="table-empty-desc">No state records match the selected country or search filter.</p>
                </div>
              </td>
            </tr>
          <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
        </tbody>
      </table>
    </div>
    <div class="table-footer-bar">
      <div class="table-footer-rows">
        <label class="mb-0 fw-semibold">Show rows:</label>
        <select class="form-select w-auto" wire:model.live.delay="perPage">
          <option value="10">10</option>
          <option value="20">20</option>
          <option value="50">50</option>
          <option value="100">100</option>
        </select>
        <button id="deleteBtn" class="btn btn-sm btn-danger ms-2" style="display: none;">Delete</button>
      </div>
      <div class="table-footer-pagination">
        <?php echo e($locations->links('vendor.livewire.bootstrap')); ?>

      </div>
    </div>
  </div>
</div>

<?php $__env->startPush('component-scripts'); ?>
  <script>
    function initStateCountryFilter() {
      const countryEl = document.getElementById('country');
      if (!countryEl || countryEl.dataset.countrySelectInit === '1' || !window.jQuery || !$.fn.select2) return;
      countryEl.dataset.countrySelectInit = '1';

      const $country = $(countryEl);
      $country.select2({
        placeholder: 'Filter by Country',
        allowClear: true,
        width: '100%',
      });

      $country.on('change', function() {
        const countryId = $(this).val();
        const cardRoot = countryEl.closest('.js-list-card-root');
        const wireEl = cardRoot ? cardRoot.querySelector('.card-body [wire\\:id]') : null;
        const comp = wireEl && window.Livewire ? window.Livewire.find(wireEl.getAttribute('wire:id')) : null;
        if (comp) {
          comp.call('countryChanged', countryId || '');
        } else if (window.Livewire) {
          window.Livewire.dispatch('countryChangedComponent', [countryId]);
        }
      });

      const cardRoot = countryEl.closest('.js-list-card-root');
      if (cardRoot) {
        cardRoot.addEventListener('list-card:refresh', function() {
          $country.val('').trigger('change.select2');
        });
      }
    }

    $(function() {
      initStateCountryFilter();
    });

    document.addEventListener('livewire:navigated', function() {
      initStateCountryFilter();
    });

    function changeStatus(id) {
      url = `<?php echo e(route('admin.states.edit.status', ':id')); ?>`.replace(':id', id);
      changeStatusAjax(url, id);
    }

    function deleteRecord(id) {
      url = `<?php echo e(route('admin.states.delete', ':id')); ?>`.replace(':id', id);
      deleteAjax(url);
    }

    $("#deleteBtn").on("click", function() {
      deleteMultipleAjax(`<?php echo e(route('admin.states.delete.multiple')); ?>`);
    });
  </script>
<?php $__env->stopPush(); ?>
<?php /**PATH C:\xampp\htdocs\foodtruck\resources\views/livewire/system/location-table.blade.php ENDPATH**/ ?>