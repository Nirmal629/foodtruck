<div>
  <div class="order-summary-table-wrap">
    <div class="table-responsive">
      <table class="table table-centered mb-0">
        @php
          $canEdit = hasUserPermission('admin.blog.edit');
          $canDelete = hasUserPermission('admin.blog.delete');
        @endphp
        <thead>
          <tr>
            <th class="">Sl.</th>
            <th class="">Action</th>
            @include('livewire.includes.datatable-header-sort', [
                'colName' => 'title',
                'displayName' => 'Blog Title',
            ])
            <th class="">Post Title</th>
            @include('livewire.includes.datatable-header-sort', [
                'colName' => 'status',
                'displayName' => 'Status',
            ])
            <th class="">Image</th>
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
          @if (count($blogs) > 0)
            @foreach ($blogs as $blog)
              @php $hashedID = Hashids::encode($blog->id); @endphp
              <tr id="row_{{ $hashedID }}">
                <td class="">{{ $serialNumber++ }}</td>
                <td class="table-action">
                  <div class="d-flex">
                    <a href="{{ $canEdit ? route('admin.blogs.edit', $hashedID) : 'javascript:void(0);' }}"
                      class="action-icon text-info {{ $canEdit ? '' : 'disabled-link' }}" title="Edit">
                      <i class="ri-pencil-line"></i>
                    </a>
                    <a href="javascript:void(0);" class="action-icon text-danger {{ $canDelete ? '' : 'disabled-link' }}"
                      title="Remove" onclick="{{ $canDelete ? 'deleteRecord(' . json_encode($hashedID) . ')' : '' }}">
                      <i class="ri-delete-bin-line"></i>
                    </a>
                  </div>
                </td>
                <td class="">{{ $blog->title }}</td>
                <td class="">{{ $blog->post?->title ?? 'N/A' }}</td>
                <td class="">
                  <div class="d-flex justify-content-start align-items-center">
                    <span class="badge badge-{{ $blog->status ? 'success' : 'danger' }}-lighten"
                      title="{{ $blog->status ? 'Active' : 'Inactive' }}" id="status_{{ $hashedID }}"
                      {{ $canEdit ? 'role=button tabindex=0 onclick=changeStatus("' . $hashedID . '")' : '' }}>
                      {{ $blog->status ? 'Active' : 'Inactive' }}
                    </span>
                  </div>
                </td>
                <td class="nowrap">
                  <img
                    src="{{ !empty($blog->image) ? asset('public/uploads/blogs/' . $blog->image) : asset('public/backend/assetss/images/products/product_thumb.jpg') }}"
                    alt="{{ $blog->title ?? 'Blog' }}"
                    style="width: 52px; height: 52px; object-fit: cover; border-radius: 10px; border: 1px solid #e2e8f0;">
                </td>
                <td class="updatedby">
                  <div class="thumb">
                    <span class="account-user-avatar">
                      <img src={{ userImageById('admin', $blog->created_by)['thumbnail'] }} alt="user-image"
                        width="32" class="rounded-circle">
                    </span>
                    <div class="inf">
                      {{ $blog->created_by ? userNameById('admin', $blog->created_by) : 'N/A' }}
                      <span>{{ convertDateTimeHours($blog->created_at) }}</span>
                    </div>
                  </div>
                </td>
                <td class="updatedby">
                  <div class="thumb">
                    <span class="account-user-avatar">
                      <img src={{ userImageById('admin', $blog->updated_by)['thumbnail'] }} alt="user-image"
                        width="32" class="rounded-circle">
                    </span>
                    <div class="inf">
                      {{ $blog->updated_by ? userNameById('admin', $blog->updated_by) : 'N/A' }}
                      <span>{{ convertDateTimeHours($blog->updated_at) }}</span>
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
                    <i class="mdi mdi-post-outline"></i>
                  </div>
                  <h6 class="table-empty-title">No Blogs Found</h6>
                  <p class="table-empty-desc">No blog records match the current date range or search filter.</p>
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
        {{ $blogs->links('vendor.livewire.bootstrap') }}
      </div>
    </div>
  </div>
</div>

@push('component-scripts')
  <script>
    function changeStatus(id) {
      url = `{{ route('admin.blogs.edit.status', ':id') }}`.replace(':id', id);
      changeStatusAjax(url, id);
    }
    function deleteRecord(id) {
      url = `{{ route('admin.blogs.delete', ':id') }}`.replace(':id', id);
      deleteAjax(url);
    }
  </script>
@endpush
