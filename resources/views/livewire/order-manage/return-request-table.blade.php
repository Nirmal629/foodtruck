<div>
  <div class="order-summary-table-wrap">
    <div class="table-responsive">
      <table class="table table-centered mb-0">
        <thead>
          <tr>
            <th class="">Sl.</th>
            <th class="">Action</th>
            @include('livewire.includes.datatable-header-sort', [
                'colName' => 'requested_at',
                'displayName' => 'Requested At',
            ])
            @include('livewire.includes.datatable-header-sort', [
                'colName' => 'type',
                'displayName' => 'Request Type',
            ])
            @include('livewire.includes.datatable-header-sort', [
                'colName' => 'order_id',
                'displayName' => 'Order Number',
            ])
            @include('livewire.includes.datatable-header-sort', [
                'colName' => 'user_id',
                'displayName' => 'Customer Email',
            ])
            @include('livewire.includes.datatable-header-sort', [
                'colName' => 'status',
                'displayName' => 'Status',
            ])
            @include('livewire.includes.datatable-header-sort', [
                'colName' => 'reviewd_by',
                'displayName' => 'Reviewed By',
            ])
          </tr>
        </thead>
        <tbody>
          @forelse ($orderReturn as $return)
            @php $hashedID = Hashids::encode($return->id); @endphp
            <tr id="row_{{ $hashedID }}">
              <td class="">{{ $serialNumber++ }}</td>
              <td class="table-action">
                <div class="d-flex">
                  <a href="{{ route('admin.return-requests.edit', $hashedID) }}" class="action-icon text-info"
                    title="Edit">
                    <i class="ri-pencil-line"></i>
                  </a>
                </div>
              </td>
              <td class="nowrap">
                {{ convertDateTimeHours($return->requested_at) }}
              </td>
              <td class="nowrap">{{ $return->type ? ucfirst($return->type) : 'N/A' }}
                <i class="ri-information-line ms-1" data-bs-toggle="tooltip" data-bs-placement="bottom"
                  data-bs-title='{{ truncateNoWordBreak($return->reason ?? 'No Info', 250) }}'></i>
              </td>
              <td class="nowrap">{{ $return->order?->order_number ?? 'N/A' }}</td>
              <td class="nowrap">{{ $return->user?->email ?? 'N/A' }}</td>
              <td class="">
                <span
                  class="badge badge-{{ $return->status === 'pending' ? 'warning' : ($return->status === 'approved' ? 'success' : 'danger') }}-lighten"
                  title="{{ $return->status }}" id="status_{{ $hashedID }}"
                  tabindex="0">{{ ucfirst($return->status) }}</span>
              </td>
              <td class="updatedby">
                <div class="thumb">
                  <span class="account-user-avatar">
                    <img src={{ userImageById('admin', $return->reviewed_by)['thumbnail'] }} alt="user-image"
                      width="32" class="rounded-circle">
                  </span>
                  <div class="inf">
                    {{ $return->reviewed_by ? userNameById('admin', $return->reviewed_by) : 'N/A' }}
                    <span>{{ convertDateTimeHours($return->reviewed_at) }}</span>
                  </div>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="8" class="table-empty-cell">
                <div class="table-empty-card">
                  <div class="table-empty-icon">
                    <i class="mdi mdi-keyboard-return"></i>
                  </div>
                  <h6 class="table-empty-title">No Return Requests Found</h6>
                  <p class="table-empty-desc">No return request records match the current date range or search filter.</p>
                </div>
              </td>
            </tr>
          @endforelse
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
        {{ $orderReturn->links('vendor.livewire.bootstrap') }}
      </div>
    </div>
  </div>
</div>

@push('component-scripts')
  <script>
    function changeStatus(id) {
      url = `{{ route('admin.currencies.edit.status', ':id') }}`.replace(':id', id);
      changeStatusAjax(url, id);
    }

    function deleteRecord(id) {
      url = `{{ route('admin.currencies.delete', ':id') }}`.replace(':id', id);
      deleteAjax(url);
    }

    $("#deleteBtn").on("click", function() {
      deleteMultipleAjax(`{{ route('admin.currencies.delete.multiple') }}`);
    });
  </script>
@endpush
