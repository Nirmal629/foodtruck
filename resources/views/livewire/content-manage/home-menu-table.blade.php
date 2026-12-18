<div>
  <div class="order-summary-table-wrap">
    <div class="table-responsive">
      <table class="table table-centered mb-0">
        @php
          $canEdit = hasUserPermission('admin.home-menus.edit');
          $canDelete = hasUserPermission('admin.home-menus.delete');
        @endphp
        <thead>
          <tr>
            <th>Sl.</th>
            <th>Action</th>
            <th>Dish Image</th>
            @include('livewire.includes.datatable-header-sort', [
                'colName' => 'name',
                'displayName' => 'Dish Name',
            ])
            @include('livewire.includes.datatable-header-sort', [
                'colName' => 'price',
                'displayName' => 'Price',
            ])
            @include('livewire.includes.datatable-header-sort', [
                'colName' => 'sort_order',
                'displayName' => 'Order',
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
          @if ($menuItems->count() > 0)
            @foreach ($menuItems as $item)
              @php $hashedID = Hashids::encode($item->id); @endphp
              <tr id="row_{{ $hashedID }}">
                <td>{{ $serialNumber++ }}</td>
                <td class="table-action">
                  <div class="d-flex">
                    <a href="{{ $canEdit ? route('admin.home-menus.edit', $hashedID) : 'javascript:void(0);' }}"
                      class="action-icon text-info {{ $canEdit ? '' : 'disabled-link' }}" title="Edit">
                      <i class="ri-pencil-line"></i>
                    </a>
                    <a href="javascript:void(0);" class="action-icon text-danger {{ $canDelete ? '' : 'disabled-link' }}"
                      title="Delete" onclick="{{ $canDelete ? 'deleteRecord(' . json_encode($hashedID) . ')' : '' }}">
                      <i class="ri-delete-bin-line"></i>
                    </a>
                  </div>
                </td>
                <td>
                  <img
                    src="{{ $item->thumbnail_url }}"
                    alt="{{ $item->name }}"
                    style="width: 52px; height: 52px; object-fit: cover; border-radius: 50%; border: 2px solid #f1f5f9;"
                  />
                </td>
                <td class="fw-semibold">{{ $item->name }}</td>
                <td class="fw-bold text-dark">
                  @if ($item->hasPlateOptions())
                    <div class="d-flex flex-column gap-1">
                      @if ($item->formatHalfPrice() !== null)
                        <span class="badge bg-warning-subtle text-dark border">Half: {{ $item->formatHalfPrice() }}</span>
                      @endif
                      @if ($item->formatFullPrice() !== null)
                        <span class="badge bg-success-subtle text-dark border">Full: {{ $item->formatFullPrice() }}</span>
                      @endif
                    </div>
                  @else
                    {{ $item->formatPrice() }}
                  @endif
                </td>
                <td>{{ $item->sort_order }}</td>
                <td>
                  <div class="d-flex justify-content-start align-items-center">
                    <span
                      class="badge badge-{{ $item->status ? 'success' : 'danger' }}-lighten"
                      title="{{ $item->status ? 'Active' : 'Inactive' }}"
                      id="status_{{ $hashedID }}"
                      @if ($canEdit)
                        role="button"
                        tabindex="0"
                        onclick="changeStatus('{{ $hashedID }}')"
                      @endif
                    >
                      {{ $item->status ? 'Active' : 'Inactive' }}
                    </span>
                  </div>
                </td>
                <td class="updatedby">
                  <div class="thumb">
                    <span class="account-user-avatar">
                      <img src="{{ userImageById('admin', $item->created_by)['thumbnail'] }}" alt="user-image"
                        width="32" class="rounded-circle">
                    </span>
                    <div class="inf">
                      {{ $item->created_by ? userNameById('admin', $item->created_by) : 'System' }}
                      <span>{{ convertDateTimeHours($item->created_at) }}</span>
                    </div>
                  </div>
                </td>
                <td class="updatedby">
                  <div class="thumb">
                    <span class="account-user-avatar">
                      <img src="{{ userImageById('admin', $item->updated_by)['thumbnail'] }}" alt="user-image"
                        width="32" class="rounded-circle">
                    </span>
                    <div class="inf">
                      {{ $item->updated_by ? userNameById('admin', $item->updated_by) : 'System' }}
                      <span>{{ convertDateTimeHours($item->updated_at) }}</span>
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
                    <i class="mdi mdi-silverware-fork-knife"></i>
                  </div>
                  <h6 class="table-empty-title">No Home Menu Items Found</h6>
                  <p class="table-empty-desc">No home menu records match the current date range or search filter.</p>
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
        {{ $menuItems->links('vendor.livewire.bootstrap') }}
      </div>
    </div>
  </div>
</div>

@push('component-scripts')
  <script>
    function changeStatus(id) {
      const url = `{{ route('admin.home-menus.edit.status', ':id') }}`.replace(':id', id);
      changeStatusAjax(url, id);
    }

    function deleteRecord(id) {
      const url = `{{ route('admin.home-menus.delete', ':id') }}`.replace(':id', id);
      deleteAjax(url);
    }
  </script>
@endpush
