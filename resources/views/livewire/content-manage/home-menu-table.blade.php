<div>
  <div class="d-flex filter-small justify-content-end align-items-center mb-2">
    <div class="d-flex me-2">
      <div class="input-group input-group-text font-14 bg-white" id="reportrange" wire:ignore>
        <i class="mdi mdi-calendar-range font-14 d-flex me-2"></i>
        <span class=""></span>
      </div>
    </div>

    @include('livewire.includes.datatable-search')
  </div>

  @include('livewire.includes.datatable-pagecount')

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
              <td class="fw-bold text-dark">{{ $item->formatPrice() }}</td>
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
            <td colspan="9">
              <div role="alert" class="alert alert-warning text-center mb-0">
                No Home Menu items found.
              </div>
            </td>
          </tr>
        @endif
      </tbody>
    </table>
  </div>

  {{ $menuItems->links('vendor.livewire.bootstrap') }}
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
