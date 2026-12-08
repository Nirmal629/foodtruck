<div>
  <div class="order-summary-table-wrap">
    <div class="table-responsive">
      <table class="table table-centered mb-0 product-table-grid">
        @php
          $canEdit = hasUserPermission('admin.products.edit');
          $canDelete = hasUserPermission('admin.products.delete');
        @endphp
        <thead>
          <tr>
            <th class="sl-col">
              <div class="form-check">
                <input type="checkbox" class="form-check-input {{ $canDelete ? '' : 'disabled-link' }}"
                  id="{{ $canDelete ? 'maincheck' : '' }}">
                <label class="form-check-label" for="customCheck1"></label>
              </div>
            </th>
            <th>Sl.</th>
            <th>Action</th>
            <th>Image</th>
            @include('livewire.includes.datatable-header-sort', [
                'colName' => 'name',
                'displayName' => 'Dish Name',
            ])
            @include('livewire.includes.datatable-header-sort', [
                'colName' => 'sku',
                'displayName' => 'SKU',
            ])
            <th>Price</th>
            <th>Stock</th>
            @include('livewire.includes.datatable-header-sort', [
                'colName' => 'is_popular',
                'displayName' => 'Placement',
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
          @if (count($products) > 0)
            @foreach ($products as $product)
              @php
                $hashedID = Hashids::encode($product->id);
                $variant = $product->primaryVariant;
                $imgFile = $variant?->images?->first()?->gallery?->file_name;
                $thumbUrl = $imgFile && file_exists(public_path('uploads/media/products/images/thumbnail/' . $imgFile))
                  ? asset('public/uploads/media/products/images/thumbnail/' . $imgFile)
                  : ($imgFile ? asset('public/uploads/media/products/images/' . $imgFile) : asset('public/backend/assetss/images/products/product_thumb.jpg'));
                $stockQty = $variant?->inventory?->quantity ?? 0;
                $regPrice = $variant ? (float) $variant->regular_price : 0;
                $salePrice = ($variant && $variant->sale_price !== null) ? (float) $variant->sale_price : null;
              @endphp
              <tr id="row_{{ $hashedID }}">
                <td>
                  <div class="form-check">
                    <input type="checkbox" class="form-check-input {{ $canDelete ? '' : 'disabled-link' }}"
                      {!! $canDelete ? 'id="check_' . $hashedID . '"' : '' !!}>
                    <label class="form-check-label"></label>
                  </div>
                </td>
                <td>{{ $serialNumber++ }}</td>
                <td class="table-action">
                  <div class="d-flex">
                    <a href="{{ $canEdit ? route('admin.products.edit', $hashedID) : 'javascript:void(0);' }}"
                      class="action-icon text-info {{ $canEdit ? '' : 'disabled-link' }}" title="Edit">
                      <i class="ri-pencil-line"></i>
                    </a>
                    <a href="javascript:void(0);" class="action-icon text-danger {{ $canDelete ? '' : 'disabled-link' }}"
                      title="Remove" onclick="{{ $canDelete ? 'deleteRecord(' . json_encode($hashedID) . ')' : '' }}">
                      <i class="ri-delete-bin-line"></i>
                    </a>
                  </div>
                </td>
                <td>
                  <img
                    src="{{ $thumbUrl }}"
                    alt="{{ $product->name }}"
                    loading="lazy"
                    style="width: 52px; height: 52px; object-fit: cover; border-radius: 10px; border: 1px solid #e2e8f0;"
                  />
                </td>
                <td class="product-col-name">
                  <div class="fw-semibold text-dark product-name-ellipsis" title="{{ $product->name }}">{{ $product->name }}</div>
                  @if ($variant && $variant->name && $variant->name !== $product->name)
                    <small class="text-muted d-block product-variant-ellipsis" title="{{ $variant->name }}">{{ $variant->name }}</small>
                  @endif
                </td>
                <td class="product-col-sku">
                  <code class="product-sku-ellipsis" title="{{ $product->sku }}">{{ $product->sku }}</code>
                </td>
                <td>
                  @if ($variant)
                    @if ($salePrice !== null && $salePrice < $regPrice)
                      <span class="fw-bold text-dark">₹{{ number_format($salePrice, 2) }}</span>
                      <small class="text-muted text-decoration-line-through ms-1">₹{{ number_format($regPrice, 2) }}</small>
                    @else
                      <span class="fw-bold text-dark">₹{{ number_format($regPrice, 2) }}</span>
                    @endif
                  @else
                    <span class="text-muted">—</span>
                  @endif
                </td>
                <td>
                  @if ($stockQty > 0)
                    <span class="badge badge-success-lighten">{{ $stockQty }}</span>
                  @else
                    <span class="badge badge-danger-lighten">Out</span>
                  @endif
                </td>
                <td>
                  @if ((int) ($product->is_popular ?? 1) === 1)
                    <span class="badge bg-warning-subtle text-warning border border-warning-subtle">Popular &amp; Menu</span>
                  @else
                    <span class="badge bg-light text-secondary border">Menu Only</span>
                  @endif
                </td>
                <td>
                  <span class="badge badge-{{ $product->status ? 'success' : 'danger' }}-lighten"
                    title="{{ $product->status ? 'Active' : 'Inactive' }}" id="status_{{ $hashedID }}"
                    @if ($canEdit)
                      role="button"
                      tabindex="0"
                      onclick="changeStatus('{{ $hashedID }}')"
                    @endif
                  >
                    {{ $product->status ? 'Active' : 'Inactive' }}
                  </span>
                </td>
                <td class="updatedby">
                  <div class="thumb">
                    <span class="account-user-avatar">
                      <img src="{{ userImageById('admin', $product->created_by)['thumbnail'] }}" alt="user-image"
                        width="32" class="rounded-circle">
                    </span>
                    <div class="inf">
                      {{ userNameById('admin', $product->created_by) }}
                      <span>{{ convertDateTimeHours($product->created_at) }}</span>
                    </div>
                  </div>
                </td>
                <td class="updatedby">
                  <div class="thumb">
                    <span class="account-user-avatar">
                      <img src="{{ userImageById('admin', $product->updated_by)['thumbnail'] }}" alt="user-image"
                        width="32" class="rounded-circle">
                    </span>
                    <div class="inf">
                      {{ userNameById('admin', $product->updated_by) }}
                      <span>{{ convertDateTimeHours($product->updated_at) }}</span>
                    </div>
                  </div>
                </td>
              </tr>
            @endforeach
          @else
            <tr>
              <td colspan="12" class="table-empty-cell">
                <div class="table-empty-card">
                  <div class="table-empty-icon">
                    <i class="mdi mdi-food-outline"></i>
                  </div>
                  <h6 class="table-empty-title">No Products Found</h6>
                  <p class="table-empty-desc">No product records match the current date range or search filter.</p>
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
        {{ $products->links('vendor.livewire.bootstrap') }}
      </div>
    </div>
  </div>
</div>

@push('component-scripts')
  <script>
    function changeStatus(id) {
      const url = `{{ route('admin.products.edit.status', ':id') }}`.replace(':id', id);
      changeStatusAjax(url, id);
    }

    function deleteRecord(id) {
      const url = `{{ route('admin.products.delete', ':id') }}`.replace(':id', id);
      deleteAjax(url);
    }

    function deleteMultipleRecords() {
      const url = `{{ route('admin.products.delete.multiple') }}`;
      deleteMultipleAjax(url);
    }
  </script>
@endpush
