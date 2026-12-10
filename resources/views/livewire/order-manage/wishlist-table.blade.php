<div>
  <div class="order-summary-table-wrap">
    <div class="table-responsive">
      <table class="table table-centered mb-0">
        <thead>
          <tr>
            <th class="">Sl.</th>
            @include('livewire.includes.datatable-header-sort', [
                'colName' => 'userDetails->first_name',
                'displayName' => 'Customer Name',
            ])
            @include('livewire.includes.datatable-header-sort', [
                'colName' => 'userDetails->email',
                'displayName' => 'Email',
            ])
            <th class="">Product</th>
            @include('livewire.includes.datatable-header-sort', [
                'colName' => 'updated_at',
                'displayName' => 'Added On',
            ])
          </tr>
        </thead>
        <tbody>
          @if (count($wishlists) > 0)
            @foreach ($wishlists as $wishlist)
              @php
                $hashedID = Hashids::encode($wishlist->id);
                $wishlistImg = $wishlist->productVariant?->images?->first()?->gallery?->file_name ?? null;
                $thumbUrl = $wishlistImg
                  ? asset('public/uploads/media/products/images/' . $wishlistImg)
                  : asset('public/backend/assetss/images/products/product_thumb.jpg');
              @endphp
              <tr id="row_{{ $hashedID }}">
                <td class="">{{ $serialNumber++ }}</td>
                <td class="">{{ userNameById('', $wishlist->user_id) }}</td>
                <td class="nowrap">
                  <div class="d-flex justify-content-start align-items-center">
                    {{ userDetailById('', $wishlist->user_id)?->email ?? 'N/A' }}
                  </div>
                </td>
                <td class="nowrap">
                  <div class="d-flex align-items-center gap-2">
                    <div class="flex-shrink-0">
                      <img src="{{ $thumbUrl }}" alt="{{ $wishlist->productVariant->name ?? '' }}"
                        style="width: 52px; height: 52px; object-fit: cover; border-radius: 10px; border: 1px solid #e2e8f0;">
                    </div>
                    <div class="fw-semibold">
                      {{ $wishlist->productVariant->name ?? 'N/A' }}
                    </div>
                  </div>
                </td>
                <td>{{ convertDate($wishlist->updated_at) }}</td>
              </tr>
            @endforeach
          @else
            <tr>
              <td colspan="5" class="table-empty-cell">
                <div class="table-empty-card">
                  <div class="table-empty-icon">
                    <i class="mdi mdi-heart-outline"></i>
                  </div>
                  <h6 class="table-empty-title">No Wishlist Items Found</h6>
                  <p class="table-empty-desc">No wishlist records match the current date range or search filter.</p>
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
        {{ $wishlists->links('vendor.livewire.bootstrap') }}
      </div>
    </div>
  </div>
</div>

@push('component-scripts')
<script>
  $(document).ready(function() {

    $('#customer_list').select2({
      placeholder: 'Filter by Customer',
      allowClear: true,
    });


    $('#customer_list').on('change', function() {
      var userId = $(this).val();
      Livewire.dispatch('moduleChangedComponent', [userId]);
    });
      })

</script>
@endpush
