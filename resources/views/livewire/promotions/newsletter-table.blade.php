<div>
  <div class="order-summary-table-wrap">
    <div class="table-responsive">
      <table class="table table-centered mb-0">
        @php
          $canEdit = hasUserPermission('admin.newsletter.edit');
          $canDelete = hasUserPermission('admin.newsletter.delete');
        @endphp
        <thead>
          <tr>
            <th class="">Sl.</th>
            @include('livewire.includes.datatable-header-sort', [
                'colName' => 'email',
                'displayName' => 'Email',
            ])
            @include('livewire.includes.datatable-header-sort', [
                'colName' => 'is_subscribe',
                'displayName' => 'Is Subscribed',
            ])
            @include('livewire.includes.datatable-header-sort', [
                'colName' => 'created_at',
                'displayName' => 'Created At',
            ])
          </tr>
        </thead>
        <tbody>
          @if (count($newsletters) > 0)
            @foreach ($newsletters as $newsletter)
              @php $hashedID = Hashids::encode($newsletter->id); @endphp
              <tr id="row_{{ $hashedID }}">
                <td class="">{{ $serialNumber++ }}</td>
                <td>
                  {{ $newsletter->email ?? 'N/A' }}
                </td>
                <td>
                  @if ($newsletter->is_subscribe == 1)
                    <span class="badge badge-success-lighten">Subscribed</span>
                  @elseif($newsletter->is_subscribe == 0)
                    <span class="badge badge-danger-lighten">Pending</span>
                  @else
                    <span class="badge badge-secondary-lighten">N/A</span>
                  @endif
                </td>
                <td class="">
                  {{ convertDateTimeHours($newsletter->created_at) }}
                </td>
              </tr>
            @endforeach
          @else
            <tr>
              <td colspan="4" class="table-empty-cell">
                <div class="table-empty-card">
                  <div class="table-empty-icon">
                    <i class="mdi mdi-email-newsletter"></i>
                  </div>
                  <h6 class="table-empty-title">No Newsletters Found</h6>
                  <p class="table-empty-desc">No newsletter records match the current date range or search filter.</p>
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
        {{ $newsletters->links('vendor.livewire.bootstrap') }}
      </div>
    </div>
  </div>
</div>

@push('component-scripts')
  {{-- <script>
    function changeStatus(id) {
      url = `{{ route('admin.cms-pages.edit.status', ':id') }}`.replace(':id', id);
      changeStatusAjax(url, id);
    }

    function deleteRecord(id) {
      url = `{{ route('admin.cms-pages.delete', ':id') }}`.replace(':id', id);
      deleteAjax(url);
    }

    $("#deleteBtn").on("click", function() {
      deleteMultipleAjax(`{{ route('admin.cms-pages.delete.multiple') }}`);
    });
  </script> --}}
@endpush
