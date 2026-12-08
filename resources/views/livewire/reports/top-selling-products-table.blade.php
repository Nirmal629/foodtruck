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
                'displayName' => 'Order Count',
            ])
            @include('livewire.includes.datatable-header-sort', [
                'colName' => 'total_sales',
                'displayName' => 'Total Sales',
            ])
          </tr>
        </thead>

        <tbody>
          @php $renderedRows = 0; @endphp
          @foreach ($products as $product)
            @php
              $variant = $product->variant;
              if (!$variant || $variant == null) {
                  continue;
              }
              $renderedRows++;
              $mainProduct = $variant->product ?? null;
              $hashedID = Hashids::encode($variant->id);
            @endphp
            <tr id="row_{{ $hashedID }}">
              <td class="">{{ $serialNumber++ }}</td>
              <td>{{ $mainProduct->category->title ?? 'N/A' }}</td>
              <td>{{ $variant->name }}</td>
              <td>{{ $variant->sku }}</td>
              <td>
                {{ $product->order_count }}
              </td>
              <td>
                {{ displayPrice($product->total_sales) }}
              </td>
            </tr>
          @endforeach
          @if ($renderedRows === 0)
            <tr>
              <td colspan="6" class="table-empty-cell">
                <div class="table-empty-card">
                  <div class="table-empty-icon">
                    <i class="mdi mdi-package-variant-closed"></i>
                  </div>
                  <h6 class="table-empty-title">No Top Selling Products Found</h6>
                  <p class="table-empty-desc">No product sales records match the current date range or search filter.</p>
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
