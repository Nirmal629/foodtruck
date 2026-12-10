<div>
  <div class="order-summary-table-wrap">
    <div class="table-responsive">
      <table class="table table-centered mb-0">
        @php
          $canEdit = hasUserPermission('admin.pincode.edit');
          $canDelete = hasUserPermission('admin.pincode.delete');
        @endphp
        <thead>
          <tr>
            <th class="sl-col">
              <div class="form-check">
                <input type="checkbox" class="form-check-input {{ $canDelete ? '' : 'disabled-link' }}"
                  id="{{ $canDelete ? 'maincheck' : '' }}" {{ $canDelete ? '' : 'disabled' }}>
                <label class="form-check-label" for="{{ $canDelete ? 'maincheck' : '' }}"></label>
              </div>
            </th>
            <th class="">Sl.</th>
            <th class="">Action</th>
            @include('livewire.includes.datatable-header-sort', [
                'colName' => 'code',
                'displayName' => 'Pincode',
            ])
            @include('livewire.includes.datatable-header-sort', [
                'colName' => 'estimate_days',
                'displayName' => 'Estimate Days',
            ])
            @include('livewire.includes.datatable-header-sort', [
                'colName' => 'status',
                'displayName' => 'Status',
            ])
            @include('livewire.includes.datatable-header-sort', [
                'colName' => 'created_at',
                'displayName' => 'Added On',
            ])
          </tr>
        </thead>
        <tbody>
          @if (count($pincodes) > 0)
            @foreach ($pincodes as $pincode)
              @php $hashedID = Hashids::encode($pincode->id); @endphp
              <tr id="row_{{ $hashedID }}" wire:key="pincode-row-{{ $hashedID }}">
                <td>
                  <div class="form-check">
                    <input type="checkbox" class="form-check-input {{ $canDelete ? 'pincode-row-check' : 'disabled-link' }}"
                      {!! $canDelete ? 'id="check_' . $hashedID . '"' : 'disabled' !!}>
                    <label class="form-check-label" for="{{ $canDelete ? 'check_' . $hashedID : '' }}"></label>
                  </div>
                </td>
                <td class="">{{ $serialNumber++ }}</td>
                <td class="table-action">
                  <div class="d-flex">
                    <a href="{{ $canEdit ? route('admin.pincode.edit', $hashedID) : 'javascript:void(0);' }}"
                      class="action-icon text-info {{ $canEdit ? '' : 'disabled-link' }}" title="Edit">
                      <i class="ri-pencil-line"></i>
                    </a>
                    <a href="javascript:void(0);"
                      class="action-icon text-danger {{ $canDelete ? '' : 'disabled-link' }}" title="Remove"
                      {!! $canDelete ? 'onclick="deleteRecord(\'' . $hashedID . '\')"' : '' !!}>
                      <i class="ri-delete-bin-line"></i>
                    </a>
                  </div>
                </td>
                <td class="fw-semibold">{{ $pincode->code }}</td>
                <td class="">{{ $pincode->estimate_days }}</td>
                <td class="">
                  <div class="d-flex justify-content-start align-items-center">
                    <span class="badge badge-{{ $pincode->status ? 'success' : 'danger' }}-lighten"
                      title="{{ $pincode->status ? 'Active' : 'Inactive' }}" id="status_{{ $hashedID }}"
                      {{ $canEdit ? 'role=button tabindex=0 onclick=changeStatus("' . $hashedID . '")' : '' }}>
                      {{ $pincode->status ? 'Active' : 'Inactive' }}
                    </span>
                  </div>
                </td>
                <td>{{ convertDate($pincode->created_at) }}</td>
              </tr>
            @endforeach
          @else
            <tr>
              <td colspan="7" class="table-empty-cell">
                <div class="table-empty-card">
                  <div class="table-empty-icon">
                    <i class="mdi mdi-map-marker-radius-outline"></i>
                  </div>
                  <h6 class="table-empty-title">No Pincodes Found</h6>
                  <p class="table-empty-desc">No pincode records match the current date range or search filter.</p>
                </div>
              </td>
            </tr>
          @endif
        </tbody>
      </table>
    </div>
    <div class="table-footer-bar">
      <div class="table-footer-rows">
        <label class="mb-0 fw-semibold">Show rows:</label>
        <select class="form-select w-auto" wire:model.live="perPage">
          <option value="10">10</option>
          <option value="20">20</option>
          <option value="50">50</option>
          <option value="100">100</option>
        </select>
        @if ($canDelete)
          <button type="button" id="deleteBtn" class="btn btn-sm btn-danger ms-2" style="display: none;">Delete</button>
          <button type="button" id="deleteAllBtn" class="btn btn-sm btn-danger ms-2" style="display: none;">Delete All</button>
        @endif
      </div>
      <div class="table-footer-pagination">
        {{ $pincodes->links('vendor.livewire.bootstrap') }}
      </div>
    </div>
  </div>
</div>

@push('component-scripts')
  <script>
    const pincodeStatusUrlTemplate = `{{ rtrim(request()->getBaseUrl(), '/') . route('admin.pincode.edit.status', ':id', false) }}`;
    const pincodeDeleteUrlTemplate = `{{ rtrim(request()->getBaseUrl(), '/') . route('admin.pincode.delete', ':id', false) }}`;
    const pincodeMultiDeleteUrl = `{{ rtrim(request()->getBaseUrl(), '/') . route('admin.pincode.delete.multiple', [], false) }}`;

    function changeStatus(id) {
      changeStatusAjax(pincodeStatusUrlTemplate.replace(':id', id), id);
    }

    function deleteRecord(id) {
      deleteAjax(pincodeDeleteUrlTemplate.replace(':id', id));
    }

    function syncPincodeCheckboxes(fromHeader = false) {
      const $rows = $('tbody .pincode-row-check');
      const checkedCount = $rows.filter(':checked').length;

      if (!fromHeader) {
        $('#maincheck').prop('checked', false);
      }

      const headerDeleteAllActive = fromHeader && $('#maincheck').is(':checked') && $rows.length > 0;
      $('#deleteAllBtn').toggle(headerDeleteAllActive);
      $('#deleteBtn').toggle(!headerDeleteAllActive && checkedCount > 0);
    }

    window.clearCheckbox = function() {
      $('#maincheck').prop('checked', false);
      $('tbody .pincode-row-check').prop('checked', false);
      $('#deleteBtn').hide();
      $('#deleteAllBtn').hide();
    };

    $(function() {
      $('#maincheck').off('change');
      $('#deleteBtn').off('click');
      $('tbody .form-check-input[id]').off('change');
    });

    $(document)
      .off('change.pincodeBulk', '#maincheck')
      .on('change.pincodeBulk', '#maincheck', function() {
        const $rows = $('tbody .pincode-row-check');
        if ($rows.length > 0) {
          $rows.prop('checked', this.checked);
        } else {
          $(this).prop('checked', false);
        }
        syncPincodeCheckboxes(true);
      })
      .off('change.pincodeBulk', 'tbody .pincode-row-check')
      .on('change.pincodeBulk', 'tbody .pincode-row-check', function() {
        syncPincodeCheckboxes(false);
      })
      .off('click.pincodeBulk', '#deleteBtn')
      .on('click.pincodeBulk', '#deleteBtn', function() {
        if ($('tbody .pincode-row-check:checked').length === 0) return;
        deleteMultipleAjax(pincodeMultiDeleteUrl);
      })
      .off('click.pincodeBulk', '#deleteAllBtn')
      .on('click.pincodeBulk', '#deleteAllBtn', function() {
        swalConfirm(
          "Delete all pincodes?",
          "This will permanently delete all pincode records from the table and database. You won't be able to revert this!"
        ).then(async (result) => {
          if (result.isConfirmed) {
            const response = await ajaxPostCall(pincodeMultiDeleteUrl, { delete_all: 1 });
            if (response && response.success) {
              swalNotify("Success!", response.message, "success");
              clearCheckbox();
              Livewire.dispatch("refreshComponent");
            } else if (response) {
              swalNotify("Oops!", response.message, "error");
            }
          }
        });
      });

    document.addEventListener('livewire:init', () => {
      if (window.Livewire && typeof Livewire.hook === 'function') {
        Livewire.hook('commit', ({ succeed }) => {
          succeed(() => {
            requestAnimationFrame(clearCheckbox);
          });
        });
      }
    });
  </script>
@endpush
