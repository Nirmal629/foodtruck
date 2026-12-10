<div>
  <div class="order-summary-table-wrap">
    <div class="table-responsive">
      <table class="table table-centered mb-0">
        <thead>
          <tr>
            {{-- <th class="sl-col">
              <div class="form-check">
                <input type="checkbox" class="form-check-input" id="maincheck">
                <label class="form-check-label" for="customCheck1"></label>
              </div>
            </th> --}}
            <th class="">Sl.</th>
            <th class="">Action</th>
            @include('livewire.includes.datatable-header-sort', [
                'colName' => 'gateway_name',
                'displayName' => 'Name',
            ])
            <th class="">Logo</th>
            @include('livewire.includes.datatable-header-sort', [
                'colName' => 'gateway_mode',
                'displayName' => 'Mode',
            ])
            @include('livewire.includes.datatable-header-sort', [
                'colName' => 'gateway_key',
                'displayName' => 'Key',
            ])
            <th class="">Secret</th>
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
          @if (count($payment_gateways) > 0)
            @foreach ($payment_gateways as $payment_gateway)
              @php $hashedID = Hashids::encode($payment_gateway->id); @endphp
              <tr id="row_{{ $hashedID }}">
                {{-- <td>
                  <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="check_{{ $hashedID }}">
                    <label class="form-check-label"></label>
                  </div>
                </td> --}}
                <td class="">{{ $serialNumber++ }}</td>
                <td class="table-action ">
                  <div class="d-flex">
                    <a href="{{ route('admin.payments.edit', $hashedID) }}" class="action-icon text-info" title="Edit">
                      <i class="ri-pencil-line"></i></a>
                    <a href="javascript: void(0);" class="action-icon text-muted pe-none" title="Remove"> <i
                        class="ri-delete-bin-line"></i></a>
                  </div>
                </td>
                <td class="">{{ $payment_gateway->gateway_name }} </td>
                <td class=""><img src={{ asset('/public/common/images/gateway_logos/' . $payment_gateway->logo) }}
                    alt="logo" width="100" /> </td>
                <td class="">{{ $payment_gateway->gateway_mode }}</td>
                <td class="">{{ truncateNoWordBreak($payment_gateway->gateway_key, 20) ?? 'N/A' }}</td>
                <td class="">
                  {{ $payment_gateway->gateway_secret ? str_repeat('*', 10) : 'N/A' }}
                </td>
                <td class="">
                  <div class="actinact">
                    <span role="button" tabindex="0" id="status_{{ $hashedID }}"
                      class="badge badge-{{ $payment_gateway->status ? 'success' : 'danger' }}-lighten"
                      title="{{ $payment_gateway->status ? 'Active' : 'Inactive' }}"
                      onclick="changeStatus('{{ $hashedID }}')">{{ $payment_gateway->status ? 'Active' : 'Inactive' }}</span>
                  </div>
                </td>
                <td class=" updatedby">
                  <div class="thumb">
                    <span class="account-user-avatar">
                      <img src={{ userImageById('admin', $payment_gateway->created_by)['thumbnail'] }} alt="user-image"
                        width="32" class="rounded-circle">
                    </span>
                    <div class="inf">
                      {{ $payment_gateway->created_by ? userNameById('admin', $payment_gateway->created_by) : 'N/A' }}
                      <span>{{ convertDateTimeHours($payment_gateway->created_at) }}</span>
                    </div>
                  </div>
                </td>
                <td class=" updatedby">
                  <div class="thumb">
                    <span class="account-user-avatar">
                      <img src={{ userImageById('admin', $payment_gateway->updated_by)['thumbnail'] }} alt="user-image"
                        width="32" class="rounded-circle">
                    </span>
                    <div class="inf">
                      {{ $payment_gateway->updated_by ? userNameById('admin', $payment_gateway->updated_by) : 'N/A' }}
                      <span>{{ convertDateTimeHours($payment_gateway->updated_at) }}</span>
                    </div>
                  </div>
                </td>

              </tr>
            @endforeach
          @else
            <tr>
              <td colspan="10" class="table-empty-cell">
                <div class="table-empty-card">
                  <div class="table-empty-icon">
                    <i class="mdi mdi-credit-card-outline"></i>
                  </div>
                  <h6 class="table-empty-title">No Payment Options Found</h6>
                  <p class="table-empty-desc">No payment gateway records match the current date range or search filter.</p>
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
        {{ $payment_gateways->links('vendor.livewire.bootstrap') }}
      </div>
    </div>
  </div>
</div>

@push('component-scripts')
  <script>
    $('#addBtn').attr('style', 'display: none !important');

    function changeStatus(id) {
      url = `{{ route('admin.payments.edit.status', ':id') }}`.replace(':id', id);
      changeStatusAjax(url, id);
    }

    function deleteRecord(id) {
      url = `{{ route('admin.payments.delete', ':id') }}`.replace(':id', id);
      deleteAjax(url);
    }

    $("#deleteBtn").on("click", function() {
      deleteMultipleAjax(`{{ route('admin.payments.delete.multiple') }}`);
    });
  </script>
@endpush
