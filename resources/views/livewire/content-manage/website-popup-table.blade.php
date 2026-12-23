<div>
  <div class="order-summary-table-wrap">
    <div class="table-responsive">
      <table class="table table-centered mb-0">
        <thead>
          <tr>
            <th>Sl.</th>
            <th>Action</th>
            <th>Preview</th>
            @include('livewire.includes.datatable-header-sort', [
                'colName' => 'title',
                'displayName' => 'Popup Title',
            ])
            @include('livewire.includes.datatable-header-sort', [
                'colName' => 'device_type',
                'displayName' => 'Target Screen',
            ])
            @include('livewire.includes.datatable-header-sort', [
                'colName' => 'duration_seconds',
                'displayName' => 'Auto Close',
            ])
            @include('livewire.includes.datatable-header-sort', [
                'colName' => 'status',
                'displayName' => 'Status',
            ])
            @include('livewire.includes.datatable-header-sort', [
                'colName' => 'updated_by',
                'displayName' => 'Updated By',
            ])
          </tr>
        </thead>
        <tbody>
          @if ($popups->count() > 0)
            @foreach ($popups as $item)
              @php $hashedID = Hashids::encode($item->id); @endphp
              <tr id="row_{{ $hashedID }}">
                <td>{{ $serialNumber++ }}</td>
                <td class="table-action">
                  <div class="d-flex">
                    <a href="{{ route('admin.website-popups.edit', $hashedID) }}"
                      class="action-icon text-info" title="Edit">
                      <i class="ri-pencil-line"></i>
                    </a>
                    <a href="javascript:void(0);" class="action-icon text-danger"
                      title="Delete" onclick="deleteRecord({{ json_encode($hashedID) }})">
                      <i class="ri-delete-bin-line"></i>
                    </a>
                  </div>
                </td>
                <td>
                  @if ($item->image_url)
                    <img
                      src="{{ $item->image_url }}"
                      alt="{{ $item->title }}"
                      style="width: 56px; height: 42px; object-fit: cover; border-radius: 5px; border: 1px solid #e2e8f0;"
                    />
                  @else
                    <span class="badge bg-light text-muted border">No Banner</span>
                  @endif
                </td>
                <td class="fw-semibold">
                  <div>{{ $item->title }}</div>
                </td>
                <td>
                  @if ($item->device_type === 'app')
                    <span class="badge badge-info-lighten d-inline-flex align-items-center gap-1">
                      <i class="ri-smartphone-line"></i> App (&lt; 768px)
                    </span>
                  @else
                    <span class="badge badge-primary-lighten d-inline-flex align-items-center gap-1">
                      <i class="ri-computer-line"></i> Web (&ge; 768px)
                    </span>
                  @endif
                </td>
                <td>
                  <span class="fw-semibold">{{ (int) ($item->duration_seconds ?: 30) }}s</span>
                </td>
                <td>
                  <div class="d-flex justify-content-start align-items-center">
                    <span
                      class="badge badge-{{ $item->status ? 'success' : 'danger' }}-lighten d-inline-flex align-items-center gap-1"
                      style="cursor: pointer; user-select: none;"
                      title="Click to {{ $item->status ? 'Disable' : 'Enable' }}"
                      id="status_{{ $hashedID }}"
                      role="button"
                      tabindex="0"
                      onclick="changeStatus('{{ $hashedID }}')"
                    >
                      <i class="{{ $item->status ? 'ri-checkbox-circle-line' : 'ri-close-circle-line' }}"></i>
                      <span>{{ $item->status ? 'Enabled' : 'Disabled' }}</span>
                    </span>
                  </div>
                </td>
                <td class="updatedby">
                  <div class="thumb">
                    <span class="account-user-avatar">
                      <img src="{{ userImageById('admin', $item->updated_by)['thumbnail'] }}" alt="user-image"
                        width="32" class="rounded-circle">
                    </span>
                    <div class="inf">
                      {{ $item->updated_by ? userNameById('admin', $item->updated_by) : 'System' }}
                      <span>{{ convertDateTimeHours($item->updated_at) }}</span>
                    </div>
                  </div>
                </td>
              </tr>
            @endforeach
          @else
            <tr>
              <td colspan="8" class="table-empty-cell">
                <div class="table-empty-card">
                  <div class="table-empty-icon">
                    <i class="ri-window-2-line"></i>
                  </div>
                  <h6 class="table-empty-title">No Website Popups Found</h6>
                  <p class="table-empty-desc">Create a Web (&ge; 768px) or App (&lt; 768px) popup to greet visitors for 30 seconds.</p>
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
        {{ $popups->links('vendor.livewire.bootstrap') }}
      </div>
    </div>
  </div>
</div>
