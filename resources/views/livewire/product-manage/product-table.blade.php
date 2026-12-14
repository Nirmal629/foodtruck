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
                    <input type="checkbox" class="form-check-input {{ $canDelete ? 'product-row-check' : 'disabled-link' }}"
                      {!! $canDelete ? 'id="check_' . $hashedID . '"' : 'disabled' !!}>
                    <label class="form-check-label" for="{{ $canDelete ? 'check_' . $hashedID : '' }}"></label>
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
                    @if ($variant->hasPlatePricing())
                      <div class="d-flex flex-column gap-1">
                        <span class="fw-semibold text-dark" style="font-size: 12px;">Half: ₹{{ number_format((float) $variant->half_plate_price, 2) }}</span>
                        <span class="fw-semibold text-dark" style="font-size: 12px;">Full: ₹{{ number_format((float) $variant->full_plate_price, 2) }}</span>
                      </div>
                    @elseif ($salePrice !== null && $salePrice < $regPrice)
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
        @if ($canDelete)
          <button type="button" id="deleteBtn" class="btn btn-sm btn-danger ms-2" style="display: none;">Delete</button>
          <button type="button" id="deleteAllBtn" class="btn btn-sm btn-danger ms-2" style="display: none;">Delete All</button>
        @endif
      </div>
      <div class="table-footer-pagination">
        {{ $products->links('vendor.livewire.bootstrap') }}
      </div>
    </div>
  </div>
</div>

@push('component-scripts')
  <script>
    const productStatusUrlTemplate = `{{ rtrim(request()->getBaseUrl(), '/') . route('admin.products.edit.status', ':id', false) }}`;
    const productDeleteUrlTemplate = `{{ rtrim(request()->getBaseUrl(), '/') . route('admin.products.delete', ':id', false) }}`;
    const productMultiDeleteUrl = `{{ rtrim(request()->getBaseUrl(), '/') . route('admin.products.delete.multiple', [], false) }}`;

    function changeStatus(id) {
      changeStatusAjax(productStatusUrlTemplate.replace(':id', id), id);
    }

    function deleteRecord(id) {
      deleteAjax(productDeleteUrlTemplate.replace(':id', id));
    }

    function deleteMultipleRecords() {
      if ($('tbody .product-row-check:checked').length === 0) return;
      deleteMultipleAjax(productMultiDeleteUrl);
    }

    function syncProductCheckboxes(fromHeader = false) {
      const $rows = $('tbody .product-row-check');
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
      $('tbody .product-row-check').prop('checked', false);
      $('#deleteBtn').hide();
      $('#deleteAllBtn').hide();
    };

    $(function() {
      $('#maincheck').off('change');
      $('#deleteBtn').off('click');
      $('tbody .form-check-input[id]').off('change');
    });

    $(document)
      .off('change.prodBulk', '#maincheck')
      .on('change.prodBulk', '#maincheck', function() {
        const $rows = $('tbody .product-row-check');
        if ($rows.length > 0) {
          $rows.prop('checked', this.checked);
        } else {
          $(this).prop('checked', false);
        }
        syncProductCheckboxes(true);
      })
      .off('change.prodBulk', 'tbody .product-row-check')
      .on('change.prodBulk', 'tbody .product-row-check', function() {
        syncProductCheckboxes(false);
      })
      .off('click.prodBulk', '#deleteBtn')
      .on('click.prodBulk', '#deleteBtn', deleteMultipleRecords)
      .off('click.prodBulk', '#deleteAllBtn')
      .on('click.prodBulk', '#deleteAllBtn', function() {
        swalConfirm(
          "Delete all products?",
          "This will remove all product records from the table and database. You won't be able to revert this!"
        ).then(async (result) => {
          if (result.isConfirmed) {
            const response = await ajaxPostCall(productMultiDeleteUrl, { delete_all: 1 });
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
