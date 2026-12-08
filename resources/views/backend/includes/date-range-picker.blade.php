<div class="d-flex align-items-center ms-1">
  <label class="nowrap me-2">Sort By:</label>

  <div class="input-group input-group-text font-14 bg-white" id="customDatePicker" wire:ignore>
    <i class="mdi mdi-calendar-range font-14 d-flex me-2"></i>
    <span></span>
  </div>

  <!-- Refresh Button -->
  <button type="button" class="btn btn-sm btn-outline-secondary dashboard-refresh-btn dashboard-refresh-btn--labeled ms-2"
    id="refreshDashboard" title="Refresh" aria-label="Refresh">
    <svg class="dashboard-refresh-icon" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
      <path d="M21 12a9 9 0 0 0-9-9 9.75 9.75 0 0 0-6.74 2.74L3 8" />
      <path d="M3 3v5h5" />
      <path d="M3 12a9 9 0 0 0 9 9 9.75 9.75 0 0 0 6.74-2.74L21 16" />
      <path d="M16 16h5v5" />
    </svg>
    <span class="d-none d-sm-inline">Refresh</span>
  </button>

</div>
