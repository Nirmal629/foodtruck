<div>
  <div class="order-summary-table-wrap">
    <div class="table-responsive">
      <table class="table table-centered mb-0">
        @php
          $canEdit = hasUserPermission('admin.food-truck-videos.edit');
          $canDelete = hasUserPermission('admin.food-truck-videos.delete');
        @endphp
        <thead>
          <tr>
            <th>Sl.</th>
            <th>Action</th>
            <th>Preview</th>
            @include('livewire.includes.datatable-header-sort', [
                'colName' => 'title',
                'displayName' => 'Title',
            ])
            @include('livewire.includes.datatable-header-sort', [
                'colName' => 'badge',
                'displayName' => 'Badge / Tag',
            ])
            @include('livewire.includes.datatable-header-sort', [
                'colName' => 'sort_order',
                'displayName' => 'Order',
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
          @if ($videos->count() > 0)
            @foreach ($videos as $item)
              @php $hashedID = Hashids::encode($item->id); @endphp
              <tr id="row_{{ $hashedID }}">
                <td>{{ $serialNumber++ }}</td>
                <td class="table-action">
                  <div class="d-flex">
                    <a href="{{ $canEdit ? route('admin.food-truck-videos.edit', $hashedID) : 'javascript:void(0);' }}"
                      class="action-icon text-info {{ $canEdit ? '' : 'disabled-link' }}" title="Edit">
                      <i class="ri-pencil-line"></i>
                    </a>
                    <a href="javascript:void(0);" class="action-icon text-danger {{ $canDelete ? '' : 'disabled-link' }}"
                      title="Delete" onclick="{{ $canDelete ? 'deleteRecord(' . json_encode($hashedID) . ')' : '' }}">
                      <i class="ri-delete-bin-line"></i>
                    </a>
                  </div>
                </td>
                <td>
                  <button
                    type="button"
                    class="btn p-0 border-0 position-relative rounded overflow-hidden js-admin-video-preview"
                    style="width: 78px; height: 52px; background: #1a0f0a;"
                    data-video-url="{{ $item->video_url }}"
                    data-poster-url="{{ $item->poster_url }}"
                    data-video-title="{{ $item->title }}"
                    title="Preview Video"
                  >
                    <img
                      src="{{ $item->poster_thumbnail_url }}"
                      alt="{{ $item->title }}"
                      loading="lazy"
                      style="width: 100%; height: 100%; object-fit: cover; opacity: 0.88;"
                    />
                    <span
                      class="position-absolute top-50 start-50 translate-middle d-inline-flex align-items-center justify-content-center rounded-circle text-white"
                      style="width: 24px; height: 24px; background: rgba(236, 97, 0, 0.92);"
                    >
                      <i class="ri-play-fill" style="font-size: 13px; margin-left: 1px;"></i>
                    </span>
                  </button>
                </td>
                <td>
                  <div class="fw-semibold text-dark">{{ $item->title }}</div>
                  <small class="text-muted d-block text-truncate" style="max-width: 240px;">
                    {{ $item->description }}
                  </small>
                </td>
                <td>
                  <span class="badge bg-light text-dark border mb-1">{{ $item->badge }}</span>
                  <div class="small text-muted">{{ $item->tag }}</div>
                </td>
                <td>{{ $item->sort_order }}</td>
                <td>
                  <div class="d-flex justify-content-start align-items-center">
                    <span
                      class="badge badge-{{ $item->status ? 'success' : 'danger' }}-lighten"
                      title="{{ $item->status ? 'Active' : 'Inactive' }}"
                      id="status_{{ $hashedID }}"
                      @if ($canEdit)
                        role="button"
                        tabindex="0"
                        onclick="changeStatus('{{ $hashedID }}')"
                      @endif
                    >
                      {{ $item->status ? 'Active' : 'Inactive' }}
                    </span>
                  </div>
                </td>
                <td class="updatedby">
                  <div class="thumb">
                    <span class="account-user-avatar">
                      <img src="{{ userImageById('admin', $item->created_by)['thumbnail'] }}" alt="user-image"
                        width="32" class="rounded-circle">
                    </span>
                    <div class="inf">
                      {{ $item->created_by ? userNameById('admin', $item->created_by) : 'System' }}
                      <span>{{ convertDateTimeHours($item->created_at) }}</span>
                    </div>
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
              <td colspan="9" class="table-empty-cell">
                <div class="table-empty-card">
                  <div class="table-empty-icon">
                    <i class="mdi mdi-video-outline"></i>
                  </div>
                  <h6 class="table-empty-title">No Food Truck Videos Found</h6>
                  <p class="table-empty-desc">No video records match the current date range or search filter.</p>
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
        {{ $videos->links('vendor.livewire.bootstrap') }}
      </div>
    </div>
  </div>

  {{-- On-Demand Video Preview Modal (Zero video preloading in table rows) --}}
  <div class="modal fade" id="adminFoodTruckVideoPreviewModal" tabindex="-1" aria-hidden="true" wire:ignore>
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content bg-dark text-white border-0">
        <div class="modal-header border-secondary">
          <h5 class="modal-title" id="adminPreviewVideoTitle">Video Preview</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body p-0 bg-black">
          <div class="ratio ratio-16x9">
            <video id="adminPreviewVideoPlayer" controls playsinline preload="none"></video>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

@push('component-scripts')
  <script>
    function changeStatus(id) {
      const url = `{{ route('admin.food-truck-videos.edit.status', ':id') }}`.replace(':id', id);
      changeStatusAjax(url, id);
    }

    function deleteRecord(id) {
      const url = `{{ route('admin.food-truck-videos.delete', ':id') }}`.replace(':id', id);
      deleteAjax(url);
    }

    (function () {
      const modalEl = document.getElementById('adminFoodTruckVideoPreviewModal');
      const player = document.getElementById('adminPreviewVideoPlayer');
      const titleEl = document.getElementById('adminPreviewVideoTitle');

      document.addEventListener('click', function (e) {
        const trigger = e.target.closest('.js-admin-video-preview');
        if (!trigger || !modalEl || !player) {
          return;
        }
        const videoUrl = trigger.getAttribute('data-video-url');
        const posterUrl = trigger.getAttribute('data-poster-url');
        const videoTitle = trigger.getAttribute('data-video-title') || 'Video Preview';
        if (!videoUrl) {
          return;
        }
        if (titleEl) {
          titleEl.textContent = videoTitle;
        }
        player.poster = posterUrl || '';
        player.src = videoUrl;
        player.load();
        const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
        modal.show();
        const p = player.play();
        if (p && typeof p.catch === 'function') {
          p.catch(function () {});
        }
      });

      if (modalEl && player) {
        modalEl.addEventListener('hidden.bs.modal', function () {
          player.pause();
          player.removeAttribute('src');
          player.removeAttribute('poster');
          player.load();
        });
      }
    })();
  </script>
@endpush
