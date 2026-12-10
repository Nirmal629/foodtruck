<div>
  <div class="order-summary-table-wrap">
    <div class="table-responsive">
      <table class="table table-centered mb-0">
        @php
          $canEdit = hasUserPermission('admin.product-reviews.edit');
          $canDelete = hasUserPermission('admin.product-reviews.delete');
        @endphp
        <thead>
          <tr>
            <th class="">Sl.</th>

            @include('livewire.includes.datatable-header-sort', [
                'colName' => 'user_id',
                'displayName' => 'Customer Name',
            ])
            @include('livewire.includes.datatable-header-sort', [
                'colName' => 'user_id',
                'displayName' => 'Customer Email',
            ])
            @include('livewire.includes.datatable-header-sort', [
                'colName' => 'variant_id',
                'displayName' => 'Product',
            ])
            @include('livewire.includes.datatable-header-sort', [
                'colName' => 'rating',
                'displayName' => 'Rating',
            ])
            <th class="">Comment</th>
            @include('livewire.includes.datatable-header-sort', [
                'colName' => 'status',
                'displayName' => 'Status',
            ])
            @include('livewire.includes.datatable-header-sort', [
                'colName' => 'created_at',
                'displayName' => 'Added On',
            ])
          </tr>
        </thead>
        <tbody>
          @php $sl = 1; @endphp
          @if (count($productRevews) > 0)
            @foreach ($productRevews as $productRevew)
              @php $hashedID = Hashids::encode($productRevew->id); @endphp
              <tr id="row_{{ $hashedID }}">
                <td class="">{{ $serialNumber++ }}</td>
                <td>
                  {{ $productRevew->user ? trim("{$productRevew->user->first_name} {$productRevew->user->middle_name} {$productRevew->user->last_name}") : 'N/A' }}
                </td>
                <td>
                  {{ $productRevew->user ? trim("{$productRevew->user->email}") : 'N/A' }}
                </td>
                <td class="">{{ $productRevew->variant->name ?? 'N/A' }}</td>
                <td class="">{{ number_format($productRevew->rating ?? 0, 1) }}</td>
                <td class="">{!! \Illuminate\Support\Str::limit($productRevew->productreview ?? 'N/A', 50) !!}</td>
                <td class="">
                  <span class="badge badge-{{ $productRevew->status ? 'success' : 'danger' }}-lighten"
                    title="{{ $productRevew->status ? 'Active' : 'Inactive' }}" id="status_{{ $hashedID }}"
                    {{ $canEdit ? 'role=button tabindex=0 onclick=changeStatus("' . $hashedID . '")' : '' }}>
                    {{ $productRevew->status ? 'Active' : 'Inactive' }}
                  </span>
                </td>
                <td class=" updatedby">
                  <div class="thumb">
                    <div class="inf">
                      <span>{{ convertDateTimeHours($productRevew->created_at) }}</span>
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
                    <i class="mdi mdi-star-outline"></i>
                  </div>
                  <h6 class="table-empty-title">No Product Reviews Found</h6>
                  <p class="table-empty-desc">No product review records match the current variant, date range, or search filter.</p>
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
        {{ $productRevews->links('vendor.livewire.bootstrap') }}
      </div>
    </div>
  </div>

  {{-- Filter Product Reviews Modal --}}
  <div wire:ignore>
    <div class="modal fade submodule-filter-modal" id="productReviewFilterModal" tabindex="-1"
      aria-labelledby="productReviewFilterModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title d-flex align-items-center gap-2" id="productReviewFilterModalLabel">
              <i class="ri-filter-3-line font-18"></i>
              <span>Filter Product Reviews</span>
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="mb-3">
              <div class="d-flex justify-content-between align-items-center mb-1">
                <label class="form-label mb-0 fw-semibold" for="reviewDateRange">Select Date</label>
                <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none d-none"
                  id="clearReviewDateBtn">Clear</button>
              </div>
              <div class="input-group input-group-text font-14 bg-white w-100 justify-content-between submodule-date-trigger"
                id="reviewDateRange" role="button" tabindex="0">
                <span class="d-inline-flex align-items-center gap-2">
                  <i class="mdi mdi-calendar-range font-15"></i>
                  <span class="js-review-date-label">Select a Date</span>
                </span>
                <i class="mdi mdi-chevron-down font-15 text-muted"></i>
              </div>
            </div>

            <div class="mb-1">
              <label class="form-label fw-semibold" for="variant_list">Filter by Product Variant</label>
              <select class="form-select select2" name="variant_list" id="variant_list">
                <option value="">All Product Variants</option>
                @foreach ($productVariants as $productVariant)
                  <option value="{{ Hashids::encode($productVariant->id) }}">
                    {{ $productVariant->name }}
                  </option>
                @endforeach
              </select>
            </div>
          </div>
          <div class="modal-footer justify-content-between">
            <button type="button" class="btn btn-sm btn-outline-secondary" id="resetReviewFilterBtn">Reset</button>
            <div class="d-flex align-items-center gap-2">
              <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Cancel</button>
              <button type="button" class="btn btn-sm btn-dark" id="applyReviewFilterBtn">Apply Filter</button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

@push('component-scripts')
  <script>
    function initProductReviewFilterModal() {
      const modalEl = document.getElementById('productReviewFilterModal');
      if (!modalEl || modalEl.dataset.filterModalInit === '1') return;
      modalEl.dataset.filterModalInit = '1';

      const $modal = $(modalEl);
      const $dateTrigger = $('#reviewDateRange');
      const $dateLabel = $dateTrigger.find('.js-review-date-label');
      const $clearDateBtn = $('#clearReviewDateBtn');
      const $variantSelect = $('#variant_list');
      const $applyBtn = $('#applyReviewFilterBtn');
      const $resetBtn = $('#resetReviewFilterBtn');
      const cardRoot = modalEl.closest('.js-list-card-root');

      const committed = {
        variantId: '',
        start: null,
        end: null,
        startMoment: null,
        endMoment: null
      };

      const pending = {
        start: null,
        end: null,
        startMoment: null,
        endMoment: null
      };

      function getWireComponent() {
        const wireEl = modalEl.closest('[wire\\:id]');
        return wireEl && window.Livewire ? window.Livewire.find(wireEl.getAttribute('wire:id')) : null;
      }

      function updateFilterBadge() {
        if (!cardRoot) return;
        const filterBtn = cardRoot.querySelector('.js-list-card-filter-btn');
        const badgeEl = cardRoot.querySelector('.js-filter-active-count');
        const count = (committed.variantId ? 1 : 0) + (committed.start && committed.end ? 1 : 0);

        if (filterBtn) {
          filterBtn.classList.toggle('has-active-filters', count > 0);
        }
        if (badgeEl) {
          badgeEl.textContent = String(count);
          badgeEl.classList.toggle('d-none', count === 0);
        }
      }

      function setPendingDate(startMoment, endMoment) {
        if (startMoment && endMoment) {
          pending.startMoment = startMoment.clone();
          pending.endMoment = endMoment.clone();
          pending.start = startMoment.format('YYYY-MM-DD 00:00:00');
          pending.end = endMoment.format('YYYY-MM-DD 23:59:59');
          $dateLabel.text(startMoment.format('MMMM D, YYYY') + ' - ' + endMoment.format('MMMM D, YYYY'));
          $clearDateBtn.removeClass('d-none');
        } else {
          pending.startMoment = null;
          pending.endMoment = null;
          pending.start = null;
          pending.end = null;
          $dateLabel.text('Select a Date');
          $clearDateBtn.addClass('d-none');
          const drp = $dateTrigger.data('daterangepicker');
          if (drp) {
            drp.setStartDate(moment());
            drp.setEndDate(moment());
          }
        }
      }

      if ($variantSelect.length && $.fn.select2) {
        $variantSelect.select2({
          placeholder: 'Filter by Product Variant',
          allowClear: true,
          width: '100%',
          dropdownParent: $modal
        });
      }

      if ($dateTrigger.length && $.fn.daterangepicker && typeof moment !== 'undefined') {
        $dateTrigger.daterangepicker({
          startDate: moment(),
          endDate: moment(),
          maxDate: moment(),
          opens: 'right',
          parentEl: '#productReviewFilterModal',
          ranges: {
            Today: [moment(), moment()],
            Yesterday: [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
            'Last 7 Days': [moment().subtract(6, 'days'), moment()],
            'Last 30 Days': [moment().subtract(29, 'days'), moment()],
            'This Month': [moment().startOf('month'), moment().endOf('month')],
            'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')],
            'This Year': [moment().startOf('year'), moment()]
          }
        });

        $dateTrigger.on('apply.daterangepicker', function(ev, picker) {
          setPendingDate(picker.startDate, picker.endDate);
        });

        $dateTrigger.on('cancel.daterangepicker', function() {
          setPendingDate(null, null);
        });
      }

      $clearDateBtn.on('click', function() {
        setPendingDate(null, null);
      });

      $modal.on('show.bs.modal', function() {
        setPendingDate(committed.startMoment, committed.endMoment);
        if (committed.startMoment && committed.endMoment) {
          const drp = $dateTrigger.data('daterangepicker');
          if (drp) {
            drp.setStartDate(committed.startMoment.clone());
            drp.setEndDate(committed.endMoment.clone());
          }
        }
        if ($variantSelect.length) {
          $variantSelect.val(committed.variantId || '').trigger('change.select2');
        }
      });

      function hideFilterModal() {
        if (window.bootstrap && window.bootstrap.Modal) {
          window.bootstrap.Modal.getOrCreateInstance(modalEl).hide();
        } else {
          $modal.modal('hide');
        }
      }

      $applyBtn.on('click', function() {
        committed.variantId = $variantSelect.val() || '';
        committed.start = pending.start;
        committed.end = pending.end;
        committed.startMoment = pending.startMoment ? pending.startMoment.clone() : null;
        committed.endMoment = pending.endMoment ? pending.endMoment.clone() : null;
        updateFilterBadge();

        const comp = getWireComponent();
        if (comp) {
          comp.call('applyFilters', committed.variantId || null, committed.start, committed.end);
        }
        hideFilterModal();
      });

      function resetAllFilters(dispatchLivewire) {
        committed.variantId = '';
        committed.start = null;
        committed.end = null;
        committed.startMoment = null;
        committed.endMoment = null;
        setPendingDate(null, null);
        if ($variantSelect.length) {
          $variantSelect.val('').trigger('change.select2');
        }
        updateFilterBadge();

        if (dispatchLivewire) {
          const comp = getWireComponent();
          if (comp) {
            comp.call('applyFilters', null, null, null);
          }
        }
      }

      $resetBtn.on('click', function() {
        resetAllFilters(true);
        hideFilterModal();
      });

      if (cardRoot) {
        cardRoot.addEventListener('list-card:refresh', function() {
          resetAllFilters(false);
        });
      }
    }

    $(function() {
      initProductReviewFilterModal();
    });

    document.addEventListener('livewire:navigated', function() {
      initProductReviewFilterModal();
    });

    function changeStatus(id) {
      url = `{{ route('admin.product-reviews.edit.status', ':id') }}`.replace(':id', id);
      changeStatusAjax(url, id);
    }

    function deleteRecord(id) {
      url = `{{ route('admin.products.delete', ':id') }}`.replace(':id', id);
      deleteAjax(url);
    }

    $("#deleteBtn").on("click", function() {
      deleteMultipleAjax(`{{ route('admin.products.delete.multiple') }}`);
    });
  </script>
@endpush
