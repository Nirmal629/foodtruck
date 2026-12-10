{{-- resources/views/livewire/reports/product-performance-table.blade.php --}}

<div>
  <div class="order-summary-table-wrap">
    <div class="table-responsive">
      <table class="table table-centered mb-0">
        <thead>
          <tr>
            <th>Sl.</th>
            <th>Category</th>
            <th>Variant Name</th>

            @include('livewire.includes.datatable-header-sort', [
                'colName' => 'sku',
                'displayName' => 'SKU',
            ])

            @include('livewire.includes.datatable-header-sort', [
                'colName' => 'order_count',
                'displayName' => 'Orders',
            ])

            @include('livewire.includes.datatable-header-sort', [
                'colName' => 'total_sales',
                'displayName' => 'Revenue',
            ])
          </tr>
        </thead>

        <tbody>
          @if (count($products) > 0)
            @foreach ($products as $product)
              @php
                $variant = $product->variant;
                if (!$variant) {
                    continue;
                }

                $mainProduct = $variant->product ?? null;
                $hashedID = Hashids::encode($variant->id);
              @endphp

              <tr id="row_{{ $hashedID }}">
                <td>{{ $serialNumber++ }}</td>
                <td>{{ $mainProduct?->category?->title ?? 'N/A' }}</td>
                <td>{{ $variant->name }}</td>
                <td>{{ $variant->sku }}</td>
                <td>{{ $product->order_count }}</td>
                <td>{{ displayPrice($product->total_sales) }}</td>
              </tr>
            @endforeach
          @else
            <tr>
              <td colspan="6" class="table-empty-cell">
                <div class="table-empty-card">
                  <div class="table-empty-icon">
                    <i class="mdi mdi-food-outline"></i>
                  </div>
                  <h6 class="table-empty-title">No Products Found</h6>
                  <p class="table-empty-desc">No product performance records match the current date range or search filter.</p>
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
        {{ $products->links('vendor.livewire.bootstrap') }}
      </div>
    </div>
  </div>
</div>
