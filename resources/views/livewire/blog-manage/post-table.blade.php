<div>
  <div class="order-summary-table-wrap">
    <div class="table-responsive">
      <table class="table table-centered mb-0">
        @php
          $canEdit = hasUserPermission('admin.post.edit');
          $canDelete = hasUserPermission('admin.post.delete');
        @endphp
        <thead>
          <tr>
            <th class="">Sl.</th>
            <th class="">Action</th>
            @include('livewire.includes.datatable-header-sort', [
                'colName' => 'title',
                'displayName' => 'Post Title',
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
          @if (count($posts) > 0)
            @foreach ($posts as $post)
              @php $hashedID = Hashids::encode($post->id); @endphp
              <tr id="row_{{ $hashedID }}">
                <td class="">{{ $serialNumber++ }}</td>
                <td class="table-action">
                  <div class="d-flex">
                    <a href="{{ $canEdit ? route('admin.posts.edit', $hashedID) : 'javascript:void(0);' }}"
                      class="action-icon text-info {{ $canEdit ? '' : 'disabled-link' }}" title="Edit">
                      <i class="ri-pencil-line"></i>
                    </a>
                    <a href="javascript:void(0);" class="action-icon text-danger {{ $canDelete ? '' : 'disabled-link' }}"
                      title="Remove" onclick="{{ $canDelete ? 'deleteRecord(' . json_encode($hashedID) . ')' : '' }}">
                      <i class="ri-delete-bin-line"></i>
                    </a>
                  </div>
                </td>
                <td class="">{{ $post->title }}</td>
                <td class="">
                  <div class="d-flex justify-content-start align-items-center">
                    <span class="badge badge-{{ $post->status ? 'success' : 'danger' }}-lighten"
                      title="{{ $post->status ? 'Active' : 'Inactive' }}" id="status_{{ $hashedID }}"
                      {{ $canEdit ? 'role=button tabindex=0 onclick=changeStatus("' . $hashedID . '")' : '' }}>
                      {{ $post->status ? 'Active' : 'Inactive' }}
                    </span>
                  </div>
                </td>
                <td class="updatedby">
                  <div class="thumb">
                    <span class="account-user-avatar">
                      <img src={{ userImageById('admin', $post->created_by)['thumbnail'] }} alt="user-image"
                        width="32" class="rounded-circle">
                    </span>
                    <div class="inf">
                      {{ $post->created_by ? userNameById('admin', $post->created_by) : 'N/A' }}
                      <span>{{ convertDateTimeHours($post->created_at) }}</span>
                    </div>
                  </div>
                </td>
                <td class="updatedby">
                  <div class="thumb">
                    <span class="account-user-avatar">
                      <img src={{ userImageById('admin', $post->updated_by)['thumbnail'] }} alt="user-image"
                        width="32" class="rounded-circle">
                    </span>
                    <div class="inf">
                      {{ $post->updated_by ? userNameById('admin', $post->updated_by) : 'N/A' }}
                      <span>{{ convertDateTimeHours($post->updated_at) }}</span>
                    </div>
                  </div>
                </td>
              </tr>
            @endforeach
          @else
            <tr>
              <td colspan="6" class="table-empty-cell">
                <div class="table-empty-card">
                  <div class="table-empty-icon">
                    <i class="mdi mdi-file-document-outline"></i>
                  </div>
                  <h6 class="table-empty-title">No Posts Found</h6>
                  <p class="table-empty-desc">No post records match the current date range or search filter.</p>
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
        {{ $posts->links('vendor.livewire.bootstrap') }}
      </div>
    </div>
  </div>
</div>

@push('component-scripts')
  <script>
    function changeStatus(id) {
      url = `{{ route('admin.posts.edit.status', ':id') }}`.replace(':id', id);
      changeStatusAjax(url, id);
    }
    function deleteRecord(id) {
      url = `{{ route('admin.posts.delete', ':id') }}`.replace(':id', id);
      deleteAjax(url);
    }
  </script>
@endpush
