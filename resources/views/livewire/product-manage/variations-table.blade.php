<div>
  <div class="order-summary-table-wrap">
    <div class="table-responsive">
      <table class="table table-centered mb-0">
        @php
          $canEdit = hasUserPermission('admin.products.edit');
          $canDelete = hasUserPermission('admin.products.delete');
        @endphp
        <thead>
          <tr>
            <th class="">Sl.</th>
            <th class="">Action</th>
            @include('livewire.includes.datatable-header-sort', [
                'colName' => 'name',
                'displayName' => 'Name',
            ])
            @include('livewire.includes.datatable-header-sort', [
                'colName' => 'sku',
                'displayName' => 'SKU',
            ])
            @include('livewire.includes.datatable-header-sort', [
                'colName' => 'regular_price',
                'displayName' => 'Price',
            ])
            <th class="">Images</th>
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
          @php $sl = 1; @endphp
          @if (count($productVariants) > 0)
            @foreach ($productVariants as $product)
              @php $hashedID = Hashids::encode($product->id); @endphp
              <tr id="row_{{ $hashedID }}">
                <td class="">{{ $serialNumber++ }}</td>
                <td class="table-action ">
                  <div class="d-flex">
                    @if ($canEdit)
                      <a href="javascript:void(0);" onclick="fetchVariant('{{ $hashedID }}')"
                        class="action-icon text-info" title="Edit"><i class="ri-pencil-line"></i></a>
                    @else
                      <a href="javascript:void(0);" class="action-icon text-info disabled-link" title="Edit"><i
                          class="ri-pencil-line"></i></a>
                    @endif
                    @if ($canDelete)
                      <a href="javascript:void(0);" onclick="deleteRecord('{{ $hashedID }}')"
                        class="action-icon text-danger" title="Delete"><i class="ri-delete-bin-line"></i></a>
                    @else
                      <a href="javascript:void(0);" class="action-icon text-danger disabled-link" title="Delete"><i
                          class="ri-delete-bin-line"></i></a>
                    @endif
                  </div>
                </td>
                <td class="nowrap">
                  <div class="d-flex justify-content-start align-items-center">
                    <i class="{{ $product->icon }} font-24 me-1"></i> {{ $product->name }}
                  </div>
                </td>
                <td class="nowrap">{{ $product->sku }}</td>
                <td class="nowrap">
                  <span> {{ displayPrice($product->regular_price) }}</span>
                </td>
                <td class="">
                  <div class="product_media_stack">
                    @if ($product->images->isEmpty())
                      <div class="imgblk">
                        <img src="{{ asset('public/backend/assetss/images/products/product_thumb.jpg') }}"
                          alt="Product Placeholder">
                      </div>
                      <div class="icn">0</div>
                    @else
                      <div class="imgblk">
                        @php
                          $firstImage = $product->images->first();
                          $mediaPath =
                              $basePath .
                              ($firstImage->gallery->file_type === 'video/mp4' ? '/videos/' : '/images/') .
                              $firstImage->gallery->file_name;
                        @endphp
                        @if ($firstImage->gallery->file_type === 'video/mp4')
                          <video src="{{ $mediaPath }}" width="78px" />
                        @else
                          <img src="{{ $mediaPath }}" alt="{{ $product->name ?? 'Product Image' }}" />
                        @endif
                      </div>
                      <div class="icn">{{ $product->images->count() }}</div>
                    @endif
                  </div>
                </td>
                <td class="">
                  <span class="badge badge-{{ $product->status ? 'success' : 'danger' }}-lighten"
                    title="{{ $product->status ? 'Active' : 'Inactive' }}" id="status_{{ $hashedID }}"
                    {{ $canEdit ? 'role=button tabindex=0 onclick=changeStatus("' . $hashedID . '")' : '' }}>
                    {{ $product->status ? 'Active' : 'Inactive' }}
                  </span>
                </td>
                <td class=" updatedby">
                  <div class="thumb">
                    <span class="account-user-avatar">
                      <img src={{ userImageById('admin', $product->created_by)['thumbnail'] }} alt="user-image"
                        width="32" class="rounded-circle">
                    </span>
                    <div class="inf">
                      {{ $product->created_by ? userNameById('admin', $product->created_by) : 'N/A' }}
                      <span>{{ convertDateTimeHours($product->created_at) }}</span>
                    </div>
                  </div>
                </td>
                <td class=" updatedby">
                  <div class="thumb">
                    <span class="account-user-avatar">
                      <img src={{ userImageById('admin', $product->updated_by)['thumbnail'] }} alt="user-image"
                        width="32" class="rounded-circle">
                    </span>
                    <div class="inf">
                      {{ $product->updated_by ? userNameById('admin', $product->updated_by) : 'N/A' }}
                      <span>{{ convertDateTimeHours($product->updated_at) }}</span>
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
                    <i class="mdi mdi-layers-triple-outline"></i>
                  </div>
                  <h6 class="table-empty-title">No Product Variations Found</h6>
                  <p class="table-empty-desc">No product variation records match the current product or search filter.</p>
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
        {{ $productVariants->links('vendor.livewire.bootstrap') }}
      </div>
    </div>
  </div>
</div>

@push('component-scripts')
  <script>
    $('#product_list').on('change', function() {
      var productId = $(this).val();
      Livewire.dispatch('updateValue', [productId]);
    });

    function changeStatus(id) {
      url = `{{ route('admin.product-variations.edit.status', ':id') }}`.replace(':id', id);
      changeStatusAjax(url, id);
    }

    function deleteRecord(id) {
      url = `{{ route('admin.product-variations.delete', ':id') }}`.replace(':id', id);
      deleteAjax(url);
    }

    $("#deleteBtn").on("click", function() {
      deleteMultipleAjax(`{{ route('admin.product-variations.delete.multiple') }}`);
    });
  </script>
@endpush
