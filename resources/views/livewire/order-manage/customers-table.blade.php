<div>
  <div class="order-summary-table-wrap">
    <div class="table-responsive">
      <table class="table table-centered mb-0">
        <thead>
          <tr>
            <th class="sl-col">
              <div class="form-check">
                <input type="checkbox" class="form-check-input {{ $canDeleteRow ? '' : 'disabled-link' }}"
                  id="{{ $canDeleteRow ? 'maincheck' : '' }}" {{ $canDeleteRow ? '' : 'disabled' }}>
                <label class="form-check-label" for="{{ $canDeleteRow ? 'maincheck' : '' }}"></label>
              </div>
            </th>
            <th class="">Sl.</th>
            <th class="">Action</th>
            @php
              $sortHeaders = [
                  'first_name' => 'Name',
                  'email' => 'Email',
                  'phone' => 'Phone',
                  'status' => 'Status',
                  'last_login' => 'Last Login',
                  'created_at' => 'Joined Date',
              ];
            @endphp
            @foreach ($sortHeaders as $colName => $displayName)
              <th style="cursor: pointer;" wire:click="sortByCol('{{ $colName }}')">
                <div class="d-flex align-items-center">
                  {{ $displayName }}
                  @if ($sortColumn != $colName)
                    <i class="ri-arrow-up-down-line ms-1" style="font-size: 15px; color: lightgray"></i>
                  @elseif ($sortDirection == 'ASC')
                    <i class="ri-arrow-up-line ms-1" style="font-size: 15px"></i>
                  @else
                    <i class="ri-arrow-down-line ms-1" style="font-size: 15px"></i>
                  @endif
                </div>
              </th>
            @endforeach
          </tr>
        </thead>
        <tbody>
          @if (count($customers) > 0)
            @foreach ($customers as $customer)
              @php
                $hashedID = Hashids::encode($customer->id);
                $fullName = trim(($customer->first_name ?? '') . ' ' . ($customer->middle_name ?? '') . ' ' . ($customer->last_name ?? ''));
                $fullNameTitle = $fullName !== '' ? $fullName : 'N/A';
                if (!empty($customer->avatar)) {
                  $avatarSrc = asset('public/uploads/profile/thumbnail/' . ltrim($customer->avatar, '/'));
                } else {
                  $initials = strtoupper(mb_substr($customer->first_name ?? 'N', 0, 1) . (!empty($customer->last_name) ? mb_substr($customer->last_name, 0, 1) : ''));
                  $svg = base64_encode("<svg xmlns='http://www.w3.org/2000/svg' width='100' height='100'><rect width='100%' height='100%' fill='#555'/><text x='50%' y='50%' font-size='34' font-family='Arial' font-weight='bold' fill='#ffffff' text-anchor='middle' dy='.3em'>{$initials}</text></svg>");
                  $avatarSrc = "data:image/svg+xml;base64,{$svg}";
                }
              @endphp
              <tr id="row_{{ $hashedID }}" wire:key="customer-row-{{ $hashedID }}">
                <td>
                  <div class="form-check">
                    <input type="checkbox" class="form-check-input {{ $canDeleteRow ? 'customer-row-check' : 'disabled-link' }}"
                      {!! $canDeleteRow ? 'id="check_' . $hashedID . '"' : 'disabled' !!}>
                    <label class="form-check-label" for="check_{{ $hashedID }}"></label>
                  </div>
                </td>
                <td>{{ $serialNumber++ }}</td>
                <td class="table-action">
                  <div class="d-flex">
                    <a href="{{ $canEditRow ? route('admin.customers.edit', $hashedID) : 'javascript:void(0);' }}"
                      class="action-icon text-info {{ $canEditRow ? '' : 'disabled-link' }}" title="Edit">
                      <i class="ri-pencil-line"></i>
                    </a>
                    <a href="javascript:void(0);"
                      class="action-icon text-danger {{ $canDeleteRow ? '' : 'disabled-link' }}" title="Remove"
                      {!! $canDeleteRow ? 'onclick="deleteRecord(\'' . $hashedID . '\')"' : '' !!}>
                      <i class="ri-delete-bin-line"></i>
                    </a>
                  </div>
                </td>
                <td class="updatedby">
                  <div class="thumb">
                    <span class="account-user-avatar">
                      <img src="{{ $avatarSrc }}" alt="{{ $fullNameTitle }}"
                        title="{{ $fullNameTitle }}" class="rounded-circle" />
                    </span>
                    <div class="inf">
                      {{ $customer->first_name }} {{ $customer->last_name }}
                    </div>
                  </div>
                </td>
                <td class="nowrap">{{ $customer->email }}</td>
                <td class="nowrap">{{ $customer->phone ?? 'N/A' }}</td>

                <td>
                  <span class="badge badge-{{ $customer->status == 1 ? 'success' : 'danger' }}-lighten"
                    title="{{ $customer->status == 1 ? 'Active' : 'Revoked' }}" id="status_{{ $hashedID }}"
                    {!! $canEditRow ? "role='button' tabindex='0' onclick='changeStatus(\"$hashedID\")'" : '' !!}>
                    {{ __($customer->status == 1 ? 'Active' : 'Revoked') }}
                  </span>

                </td>
                <td class="nowrap">
                  {{ $customer->last_login ? convertDateTimeHours($customer->last_login) : 'N/A' }}
                </td>
                <td class="updatedby">
                  @php
                    $joinedFormatted = convertDateTimeHours($customer->created_at);
                    [$joinedDate, $joinedTime] = $joinedFormatted ? array_pad(explode(' ', $joinedFormatted, 2), 2, '') : ['N/A', ''];
                  @endphp
                  <div class="inf" style="white-space: nowrap;">
                    <div>{{ $joinedDate }}</div>
                    @if ($joinedTime !== '')
                      <span style="display: block; font-size: .8rem; color: var(--ct-gray-700);">{{ $joinedTime }}</span>
                    @endif
                  </div>
                </td>

              </tr>
            @endforeach
          @else
            <tr>
              <td colspan="9" class="table-empty-cell">
                <div class="table-empty-card">
                  <div class="table-empty-icon">
                    <i class="mdi mdi-account-group-outline"></i>
                  </div>
                  <h6 class="table-empty-title">No Customers Found</h6>
                  <p class="table-empty-desc">No customer records match the current date range or search filter.</p>
                </div>
              </td>
            </tr>
          @endif
        </tbody>
      </table>
    </div>
    <div class="table-footer-bar">
      <div class="table-footer-rows" wire:key="customers-per-page-wrap">
        <label for="customersPerPage" class="mb-0 fw-semibold">Show rows:</label>
        <select id="customersPerPage" class="form-select w-auto" wire:model.live="perPage" wire:key="customers-per-page-select">
          <option value="10">10</option>
          <option value="20">20</option>
          <option value="50">50</option>
          <option value="100">100</option>
        </select>
        @if ($canDeleteRow)
          <button type="button" id="deleteBtn" class="btn btn-sm btn-danger ms-2" style="display: none;">Delete</button>
          <button type="button" id="deleteAllBtn" class="btn btn-sm btn-danger ms-2" style="display: none;">Delete All</button>
        @endif
      </div>
      <div class="table-footer-pagination">
        {{ $customers->links('vendor.livewire.customers-bootstrap') }}
      </div>
    </div>
  </div>
</div>

@push('component-scripts')
  <script>
    const customerStatusUrlTemplate = `{{ rtrim(request()->getBaseUrl(), '/') . route('admin.customers.edit.status', ':id', false) }}`;
    const customerDeleteUrlTemplate = `{{ rtrim(request()->getBaseUrl(), '/') . route('admin.customers.delete', ':id', false) }}`;
    const customerMultiDeleteUrl = `{{ rtrim(request()->getBaseUrl(), '/') . route('admin.customers.delete.multiple', [], false) }}`;

    function changeStatus(id) {
      changeStatusAjax(customerStatusUrlTemplate.replace(':id', id), id);
    }

    function deleteRecord(id) {
      deleteAjax(customerDeleteUrlTemplate.replace(':id', id));
    }

    function syncCustomerCheckboxes(fromHeader = false) {
      const $rows = $('tbody .customer-row-check');
      const checkedCount = $rows.filter(':checked').length;

      if (!fromHeader) {
        $('#maincheck').prop('checked', false);
      }

      const headerDeleteAllActive = fromHeader && $('#maincheck').is(':checked') && $rows.length > 0;
      $('#deleteAllBtn').toggle(headerDeleteAllActive);
      $('#deleteBtn').toggle(!headerDeleteAllActive && checkedCount > 0);
    }

    window.clearCheckbox = function() {
      $('#maincheck').prop('checked', false);
      $('tbody .customer-row-check').prop('checked', false);
      $('#deleteBtn').hide();
      $('#deleteAllBtn').hide();
    };

    $(function() {
      $('#maincheck').off('change');
      $('#deleteBtn').off('click');
      $('tbody .form-check-input[id]').off('change');
    });

    $(document)
      .off('change.custBulk', '#maincheck')
      .on('change.custBulk', '#maincheck', function() {
        const $rows = $('tbody .customer-row-check');
        if ($rows.length > 0) {
          $rows.prop('checked', this.checked);
        } else {
          $(this).prop('checked', false);
        }
        syncCustomerCheckboxes(true);
      })
      .off('change.custBulk', 'tbody .customer-row-check')
      .on('change.custBulk', 'tbody .customer-row-check', function() {
        syncCustomerCheckboxes(false);
      })
      .off('click.custBulk', '#deleteBtn')
      .on('click.custBulk', '#deleteBtn', function() {
        if ($('tbody .customer-row-check:checked').length === 0) return;
        deleteMultipleAjax(customerMultiDeleteUrl);
      })
      .off('click.custBulk', '#deleteAllBtn')
      .on('click.custBulk', '#deleteAllBtn', function() {
        swalConfirm(
          "Delete all customers?",
          "This will permanently delete all customer records from the table and database. You won't be able to revert this!"
        ).then(async (result) => {
          if (result.isConfirmed) {
            const response = await ajaxPostCall(customerMultiDeleteUrl, { delete_all: 1 });
            if (response && response.success) {
              swalNotify("Success!", response.message, "success");
              clearCheckbox();
              Livewire.dispatch("refreshComponent");
            } else if (response) {
              swalNotify("Oops!", response.message, "error");
            }
          }
        });
      });

    document.addEventListener('livewire:init', () => {
      if (window.Livewire && typeof Livewire.hook === 'function') {
        Livewire.hook('commit', ({ succeed }) => {
          succeed(() => {
            requestAnimationFrame(clearCheckbox);
          });
        });
      }
    });

    function resendLoginMail(id) {
      const url = `{{ rtrim(request()->getBaseUrl(), '/') . route('admin.users.mail.resend', ':id', false) }}`.replace(':id', id);
      $.post(url, {
        _token: "{{ csrf_token() }}"
      }, (response) => {
        swalNotify(response.success ? "Success!" : "Oops!", response.message, response.success ? "success" : "error");
      });
    }
  </script>
@endpush
