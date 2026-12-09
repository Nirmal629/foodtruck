<div>
  <div class="order-summary-table-wrap">
    <div class="table-responsive">
      <table class="table table-centered mb-0">
        @php
          $canEdit = hasUserPermission('admin.promotion.edit');
          $canDelete = hasUserPermission('admin.promotion.delete');
        @endphp
        <thead>
          <tr>
            <th>Sl.</th>
            <th>Action</th>
            @include('livewire.includes.datatable-header-sort', [
                'colName' => 'promotion_mode',
                'displayName' => 'Promotion Mode',
            ])
            @include('livewire.includes.datatable-header-sort', [
                'colName' => 'name',
                'displayName' => 'Promotion Name',
            ])
            @include('livewire.includes.datatable-header-sort', [
                'colName' => 'promotion_start_from',
                'displayName' => 'Promotion Start From',
            ])
            @include('livewire.includes.datatable-header-sort', [
                'colName' => 'promotion_end_to',
                'displayName' => 'Promotion End To',
            ])
            @include('livewire.includes.datatable-header-sort', [
                'colName' => 'status',
                'displayName' => 'Status',
            ])
            @include('livewire.includes.datatable-header-sort', [
                'colName' => 'created_by',
                'displayName' => 'Created By',
            ])
            @include('livewire.includes.datatable-header-sort', [
                'colName' => 'updated_by',
                'displayName' => 'Updated By',
            ])
          </tr>
        </thead>
        <tbody>
          @if ($promotions->count() > 0)
            @foreach ($promotions as $promotion)
              @php $hashedID = Hashids::encode($promotion->id); @endphp
              <tr id="row_{{ $hashedID }}">
                <td>{{ $serialNumber++ }}</td>
                <td class="table-action">
                  <div class="d-flex">
                    <a href="{{ $canEdit ? route('admin.promotion.edit', $hashedID) : 'javascript:void(0);' }}"
                      class="action-icon text-info {{ $canEdit ? '' : 'disabled-link' }}" title="Edit">
                      <i class="ri-pencil-line"></i>
                    </a>
                  </div>
                </td>
                <td>{{ $promotion->promotion_mode == 1 ? 'Product Wise' : 'Category Wise' }}</td>
                <td>{{ ucfirst($promotion->name) }}</td>
                <td>{{ convertDateTimeHours($promotion->promotion_start_from) }}</td>
                <td>{{ convertDateTimeHours($promotion->promotion_end_to) }}</td>
                <td>
                  <span class="badge badge-{{ $promotion->status ? 'success' : 'danger' }}-lighten"
                    title="{{ $promotion->status ? 'Active' : 'Inactive' }}" id="status_{{ $hashedID }}"
                    {{ $canEdit ? 'role=button tabindex=0 onclick=changeStatus("' . $hashedID . '")' : '' }}>
                    {{ $promotion->status ? 'Active' : 'Inactive' }}
                  </span>
                </td>
                <td class="updatedby">
                  <div class="thumb">
                    <span class="account-user-avatar">
                      <img src="{{ userImageById('admin', $promotion->created_by)['thumbnail'] }}" alt="user-image"
                        width="32" class="rounded-circle">
                    </span>
                    <div class="inf">
                      {{ userNameById('admin', $promotion->created_by) ?? 'N/A' }}
                      <span>{{ convertDateTimeHours($promotion->created_at) }}</span>
                    </div>
                  </div>
                </td>
                <td class="updatedby">
                  <div class="thumb">
                    <span class="account-user-avatar">
                      <img src="{{ userImageById('admin', $promotion->updated_by)['thumbnail'] }}" alt="user-image"
                        width="32" class="rounded-circle">
                    </span>
                    <div class="inf">
                      {{ userNameById('admin', $promotion->updated_by) ?? 'N/A' }}
                      <span>{{ convertDateTimeHours($promotion->updated_at) }}</span>
                    </div>
                  </div>
                </td>
              </tr>
            @endforeach
          @else
            <tr>
              <td colspan="9" class="table-empty-cell">
                <div class="table-empty-card">
                  <div class="table-empty-icon">
                    <i class="mdi mdi-tag-multiple-outline"></i>
                  </div>
                  <h6 class="table-empty-title">No Promotions Found</h6>
                  <p class="table-empty-desc">No promotion records match the current date range or search filter.</p>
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
        <select class="form-select w-auto" wire:model.live.delay="perPage">
          <option value="10">10</option>
          <option value="20">20</option>
          <option value="50">50</option>
          <option value="100">100</option>
        </select>
      </div>
      <div class="table-footer-pagination">
        {{ $promotions->links('vendor.livewire.bootstrap') }}
      </div>
    </div>
  </div>
</div>

@push('component-scripts')
  <script>
    function changeStatus(id) {
      let url = `{{ route('admin.promotion.edit.status', ':id') }}`.replace(':id', id);
      changeStatusAjax(url, id);
    }

    function deleteRecord(id) {
      let url = `{{ route('admin.coupons.delete', ':id') }}`.replace(':id', id);
      deleteAjax(url);
    }

    $("#deleteBtn").on("click", function() {
      deleteMultipleAjax(`{{ route('admin.coupons.delete.multiple') }}`);
    });
  </script>
@endpush
