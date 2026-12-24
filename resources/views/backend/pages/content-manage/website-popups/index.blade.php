@extends('backend.layouts.app')
@section('content')
  <x-breadcrumb :pageTitle="$pageTitle" :skipLevels=[] />
  <x-list-card :cardHeader="''" :baseRoute="'admin.website-popups'" :headerFilters="true">
    <livewire:content-manage.website-popup-table />
  </x-list-card>
@endsection
@push('component-scripts')
  <script>
    function changeStatus(id) {
      const url = `{{ route('admin.website-popups.edit.status', ':id') }}`.replace(':id', id);
      swalConfirm("Are you sure to change status?", "").then(async (result) => {
        if (!result.isConfirmed) return;
        const response = await ajaxPostCall(url);
        if (response && response.success) {
          swalNotify("Success!", response.message, "success");
          const isEnabled = Number(response.newStatus) === 1;
          const badge = document.getElementById('status_' + id);
          if (badge) {
            badge.classList.toggle('badge-success-lighten', isEnabled);
            badge.classList.toggle('badge-danger-lighten', !isEnabled);
            badge.innerHTML = `<i class="${isEnabled ? 'ri-checkbox-circle-line' : 'ri-close-circle-line'}"></i><span>${isEnabled ? 'Enabled' : 'Disabled'}</span>`;
            badge.title = 'Click to ' + (isEnabled ? 'Disable' : 'Enable');
          }
          if (window.Livewire) {
            window.Livewire.dispatch('refreshComponent');
          }
        } else if (response) {
          swalNotify("Oops!", response.message, "error");
        }
      });
    }

    function deleteRecord(id) {
      const url = `{{ route('admin.website-popups.delete', ':id') }}`.replace(':id', id);
      deleteAjax(url);
    }
  </script>
@endpush
