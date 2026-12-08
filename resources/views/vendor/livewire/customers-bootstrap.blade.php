<div>
  @if ($paginator->total() > 0)
    @php
      $currentPage = $paginator->currentPage();
      $lastPage = $paginator->lastPage();
      $pageName = $paginator->getPageName();
      $windowSize = 5;

      if ($lastPage <= $windowSize) {
          $startPage = 1;
          $endPage = $lastPage;
      } else {
          $endPage = min($lastPage, max($windowSize, $currentPage));
          $startPage = max(1, $endPage - $windowSize + 1);
      }
    @endphp

    <div class="pagination mt-3 mb-1 d-flex justify-content-between align-items-center">
      <div class="showing">
        <p class="small text-muted">
          {!! __('Showing') !!}
          <span class="fw-semibold">{{ $paginator->firstItem() }}</span>
          {!! __('to') !!}
          <span class="fw-semibold">{{ $paginator->lastItem() }}</span>
          {!! __('of') !!}
          <span class="fw-semibold">{{ $paginator->total() }}</span>
          {!! __('results') !!}
        </p>
      </div>

      <nav aria-label="Customers pagination">
        <ul class="pagination pagination-sm mb-0">
          {{-- Previous Page Link --}}
          <li class="page-item {{ $paginator->onFirstPage() ? 'disabled' : '' }}" wire:key="cust-page-{{ $pageName }}-prev">
            <button type="button" class="page-link"
              wire:click="previousPage('{{ $pageName }}')"
              wire:loading.attr="disabled"
              {{ $paginator->onFirstPage() ? 'disabled' : '' }}>
              @lang('pagination.previous')
            </button>
          </li>

          {{-- Jump back to page 1 when window moves past page 2 --}}
          @if ($startPage > 1)
            <li class="page-item" wire:key="cust-page-{{ $pageName }}-first">
              <button type="button" class="page-link"
                wire:click="gotoPage(1, '{{ $pageName }}')"
                wire:loading.attr="disabled">
                1
              </button>
            </li>
            @if ($startPage > 2)
              <li class="page-item disabled" wire:key="cust-page-{{ $pageName }}-dots-start"><span class="page-link">...</span></li>
            @endif
          @endif

          {{-- Sliding 5-Page Window --}}
          @for ($page = $startPage; $page <= $endPage; $page++)
            <li class="page-item {{ $page === $currentPage ? 'active' : '' }}"
              wire:key="cust-page-{{ $pageName }}-{{ $page }}">
              <button type="button" class="page-link"
                wire:click="gotoPage({{ $page }}, '{{ $pageName }}')"
                wire:loading.attr="disabled">
                {{ $page }}
              </button>
            </li>
          @endfor

          {{-- Trailing Ellipsis & Last Page --}}
          @if ($endPage < $lastPage)
            @if ($lastPage - $endPage > 1)
              <li class="page-item disabled" wire:key="cust-page-{{ $pageName }}-dots-end"><span class="page-link">...</span></li>
            @endif
            <li class="page-item" wire:key="cust-page-{{ $pageName }}-last">
              <button type="button" class="page-link"
                wire:click="gotoPage({{ $lastPage }}, '{{ $pageName }}')"
                wire:loading.attr="disabled">
                {{ $lastPage }}
              </button>
            </li>
          @endif

          {{-- Next Page Link --}}
          <li class="page-item {{ $paginator->hasMorePages() ? '' : 'disabled' }}" wire:key="cust-page-{{ $pageName }}-next">
            <button type="button" class="page-link"
              wire:click="nextPage('{{ $pageName }}')"
              wire:loading.attr="disabled"
              {{ $paginator->hasMorePages() ? '' : 'disabled' }}>
              @lang('pagination.next')
            </button>
          </li>
        </ul>
      </nav>
    </div>
  @endif
</div>
