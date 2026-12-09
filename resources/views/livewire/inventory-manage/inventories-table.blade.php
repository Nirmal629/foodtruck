<div>
  @if ($showInnerToolbar)
    <div class="d-flex filter-small justify-content-end align-items-center mb-2">
      <div class="d-flex me-2">
        <div class="input-group input-group-text font-14 bg-white" id="reportrange" wire:ignore>
          <i class="mdi mdi-calendar-range font-14 d-flex me-2"></i>
          <span class=""></span>
        </div>
      </div>

      @include('livewire.includes.datatable-search')
    </div>
  @endif

  <div class="order-summary-table-wrap">
    <div class="table-responsive">
      <table class="table table-centered mb-0">
        @php
          $canEdit = hasUserPermission('admin.inventory.edit');
        @endphp
        <thead>
          <tr>
            <th class="">Sl.</th>
            <th class="">Action</th>
            @include('livewire.includes.datatable-header-sort', [
                'colName' => 'product_id',
                'displayName' => 'Product Name',
            ])
            @include('livewire.includes.datatable-header-sort', [
                'colName' => 'product_variant_id',
                'displayName' => 'Product variant SKU',
            ])
            @include('livewire.includes.datatable-header-sort', [
                'colName' => 'quantity',
                'displayName' => 'Stock',
            ])
            @include('livewire.includes.datatable-header-sort', [
                'colName' => 'threshold',
                'displayName' => 'Threshold',
            ])
            @include('livewire.includes.datatable-header-sort', [
                'colName' => 'max_selling_quantity',
                'displayName' => 'Max Selling Quantity',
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
          @if (count($inventories) > 0)
            @foreach ($inventories as $inventory)
              @php $hashedID = Hashids::encode($inventory->id); @endphp
              <tr id="row_{{ $hashedID }}">
                <td class="">{{ $serialNumber++ }}</td>
                <td class="table-action">
                  <div class="d-flex">
                    <a href="{{ $canEdit ? route('admin.inventory.edit', $hashedID) : 'javascript:void(0);' }}"
                      class="action-icon text-info {{ $canEdit ? '' : 'disabled-link' }}" title="Edit">
                      <i class="ri-pencil-line"></i>
                    </a>
                  </div>
                </td>
                <td>
                  {{ $inventory->product_id ? ($inventory->product?->name ?? 'N/A') : 'N/A' }}
                </td>
                <td>
                  {{ $inventory->product_variant_id ? ($inventory->variant?->sku ?? 'N/A') : 'N/A' }}
                </td>
                <td class="">{{ $inventory->quantity ?? 'N/A' }}</td>
                <td class="">{{ $inventory->threshold ?? 'N/A' }}</td>
                <td class="">{{ $inventory->max_selling_quantity ?? 'N/A' }}</td>
                <td class="updatedby">
                  <div class="thumb">
                    <span class="account-user-avatar">
                      <img src={{ userImageById('admin', $inventory->created_by)['thumbnail'] }} alt="user-image"
                        width="32" class="rounded-circle">
                    </span>
                    <div class="inf">
                      {{ $inventory->created_by ? userNameById('admin', $inventory->created_by) : 'N/A' }}
                      <span>{{ convertDateTimeHours($inventory->created_at) }}</span>
                    </div>
                  </div>
                </td>
                <td class="updatedby">
                  <div class="thumb">
                    <span class="account-user-avatar">
                      <img src={{ userImageById('admin', $inventory->updated_by)['thumbnail'] }} alt="user-image"
                        width="32" class="rounded-circle">
                    </span>
                    <div class="inf">
                      {{ $inventory->updated_by ? userNameById('admin', $inventory->updated_by) : 'N/A' }}
                      <span>{{ convertDateTimeHours($inventory->updated_at) }}</span>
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
                    <i class="mdi mdi-package-variant"></i>
                  </div>
                  <h6 class="table-empty-title">No Inventories Found</h6>
                  <p class="table-empty-desc">No inventory records match the current date range or search filter.</p>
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
        {{ $inventories->links('vendor.livewire.bootstrap') }}
      </div>
    </div>
  </div>
</div>

@push('component-scripts')
@endpush
