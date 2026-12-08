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
          @include('livewire.includes.datatable-header-sort', [
              'colName' => 'customer_name',
              'displayName' => 'Customer Name',
          ])
          @include('livewire.includes.datatable-header-sort', [
              'colName' => 'order_number',
              'displayName' => 'Order Number',
          ])
          @include('livewire.includes.datatable-header-sort', [
              'colName' => 'order_status',
              'displayName' => 'Shipping Status',
          ])
          @include('livewire.includes.datatable-header-sort', [
              'colName' => 'created_at',
              'displayName' => 'Delivery Date',
          ])
          @include('livewire.includes.datatable-header-sort', [
              'colName' => 'shipping_address',
              'displayName' => 'Shipping Address',
          ])
        </tr>
      </thead>
      <tbody>
        @php $sl = 1; @endphp
        @if (count($orders) > 0)
          @foreach ($orders as $order)
            @php $hashedID = Hashids::encode($order->id); @endphp
            <tr id="row_{{ $hashedID }}">
              <td class="">{{ $serialNumber++ }}</td>
              <td class="updatedby">
                  <div class="thumb">
                    <span class="account-user-avatar">
                      <img src="{{ userImageById('user', $order->user_id)['thumbnail'] }}" alt="user-image"
                      width="32" height="32" style="object-fit: cover;" class="rounded-circle">
                    </span>
                    <div class="inf">
                      {{ userNameById('', $order->user_id) }}
                    </div>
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
              <td class=" updatedby">
                <span>{{ convertDateTimeHours($order->created_at) }}</span>
              </td>
              <td>
                @php
                    $shipping_address_obj = json_decode($order->shipping_address);
                    $shipping_name    = data_get($shipping_address_obj, 'name');
                    $shipping_address = data_get($shipping_address_obj, 'address');
                    $shipping_phone   = data_get($shipping_address_obj, 'phone');
                @endphp
                @if ($shipping_name || $shipping_address || $shipping_phone)
                  @if ($shipping_name)<div>{{ $shipping_name }}</div>@endif
                  @if ($shipping_address)<div>{{ $shipping_address }}</div>@endif
                  @if ($shipping_phone)<div>{{ $shipping_phone }}</div>@endif
                @else
                  <span class="text-muted">N/A</span>
                @endif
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
                <h6 class="table-empty-title">No Shipping Orders Found</h6>
                <p class="table-empty-desc">No matching shipping or delivery records were found for the selected date range or search filter.</p>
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
        <button id="deleteBtn" class="btn btn-sm btn-danger ms-2" style="display: none;">Delete</button>
      </div>
      <div class="table-footer-pagination">
        {{ $orders->links('vendor.livewire.bootstrap') }}
      </div>
    </div>
  </div>
</div>

@push('component-scripts')
  <script src="{{ asset('/public/backend/assetss/select2/select2.min.js') }}"></script>
  <script>

  </script>
@endpush
