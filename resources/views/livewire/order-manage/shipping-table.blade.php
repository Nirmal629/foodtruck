<div>
  <div class="order-summary-table-wrap">
    <div class="table-responsive">
      <table class="table table-centered mb-0">
        @php
          $canEdit = hasUserPermission('admin.orders.edit');
          $canDelete = hasUserPermission('admin.orders.delete');
        @endphp
        <thead>
          <tr>
            <th class="">Sl.</th>
            <th class="">Action</th>
            @include('livewire.includes.datatable-header-sort', [
                'colName' => 'order_number',
                'displayName' => 'Order Number',
            ])
            @include('livewire.includes.datatable-header-sort', [
                'colName' => 'order_status',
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
          @if (count($orders) > 0)
            @foreach ($orders as $order)
              @php $hashedID = Hashids::encode($order->id); @endphp
              <tr id="row_{{ $hashedID }}">
                <td class="">{{ $serialNumber++ }}</td>
                <td class="table-action">
                  @php
                    $isEditable = $canEdit && $order->order_status != 0;
                  @endphp
                  <div class="d-flex">
                    <a href="{{ $isEditable ? route('admin.shipment-management.edit', $hashedID) : 'javascript:void(0);' }}"
                      class="action-icon text-info {{ $isEditable ? '' : 'disabled-link' }}" title="Edit">
                      <i class="ri-pencil-line"></i>
                    </a>
                  </div>
                </td>
                <td class="nowrap">
                  <div class="d-flex justify-content-start align-items-center">
                    {{ $order->order_number }}
                  </div>
                </td>
                <td class="">
                  <div class="d-flex justify-content-start align-items-center">
                    <span class="badge {{ $statusColor[$order->order_status] }} text-white">
                      {{ $orderStatus[$order->order_status] }}
                    </span>
                  </div>
                </td>
                <td class="updatedby">
                  <div class="thumb">
                    <span class="account-user-avatar">
                      <img src={{ userImageById('user', $order->created_by)['thumbnail'] }} alt="user-image"
                        width="32" class="rounded-circle">
                    </span>
                    <div class="inf">
                      {{ $order->created_by ? userNameById('user', $order->created_by) : 'N/A' }}
                      <span>{{ convertDateTimeHours($order->created_at) }}</span>
                    </div>
                  </div>
                </td>
                <td class="updatedby">
                  <div class="thumb">
                    <span class="account-user-avatar">
                      <img src={{ userImageById('admin', $order->updated_by)['thumbnail'] }} alt="user-image"
                        width="32" class="rounded-circle">
                    </span>
                    <div class="inf">
                      {{ $order->updated_by ? userNameById('admin', $order->updated_by) : 'N/A' }}
                      <span>{{ convertDateTimeHours($order->updated_at) }}</span>
                    </div>
                  </div>
                </td>
              </tr>
            @endforeach
          @else
            <tr>
              <td colspan="6" class="table-empty-cell">
                <div class="table-empty-card">
                  <div class="table-empty-icon">
                    <i class="mdi mdi-truck-delivery-outline"></i>
                  </div>
                  <h6 class="table-empty-title">No Shipments Found</h6>
                  <p class="table-empty-desc">No shipment records match the current date range or search filter.</p>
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
        {{ $orders->links('vendor.livewire.bootstrap') }}
      </div>
    </div>
  </div>
</div>

@push('component-scripts')
  <script>
    function changeStatus(id) {
      url = `{{ route('admin.orders.edit.status', ':id') }}`.replace(':id', id);
      changeStatusAjax(url, id);
    }

    function deleteRecord(id) {
      url = `{{ route('admin.orders.delete', ':id') }}`.replace(':id', id);
      deleteAjax(url);
    }

    $("#deleteBtn").on("click", function() {
      deleteMultipleAjax(`{{ route('admin.orders.delete.multiple') }}`);
    });
  </script>
@endpush
