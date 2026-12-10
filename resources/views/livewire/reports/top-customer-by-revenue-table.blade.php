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
                        @include('livewire.includes.datatable-header-sort', [
                            'colName' => 'user_name',
                            'displayName' => 'Customer Name',
                        ])
                        @include('livewire.includes.datatable-header-sort', [
                            'colName' => 'total_order_amount',
                            'displayName' => 'Order Amount',
                        ])
                        @include('livewire.includes.datatable-header-sort', [
                            'colName' => 'order_count',
                            'displayName' => 'Order Count',
                        ])
                    </tr>
                </thead>

                <tbody>
                    @if (count($customers) > 0)
                        @foreach ($customers as $customer)
                            <tr id="row_{{ $customer->user_id }}">
                                <td>{{ $serialNumber++ }}</td>
                                {{-- <td>{{ userNameById('', $customer->user_id) }}</td> --}}
                                <td>
                                    <a href="{{ route('admin.reports.customer-order-list', ['user_id' => Hashids::encode($customer->user_id)]) }}">{{ $customer->user_name }}</a>
                                </td>
                                <td>{{ displayPrice($customer->total_order_amount) }}</td>
                                <td>{{ $customer->order_count }}</td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="4" class="table-empty-cell">
                                <div class="table-empty-card">
                                    <div class="table-empty-icon">
                                        <i class="mdi mdi-account-search-outline"></i>
                                    </div>
                                    <h6 class="table-empty-title">No Customers Found</h6>
                                    <p class="table-empty-desc">No matching customer revenue records were found for the selected date range or search filter.</p>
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
                {{ $customers->links('vendor.livewire.bootstrap') }}
            </div>
        </div>
    </div>
</div>
