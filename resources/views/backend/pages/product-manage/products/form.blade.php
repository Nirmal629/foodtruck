@extends('backend.layouts.app')

@section('page-styles')
  <style>
    :root {
      --dish-accent: #182230;
      --dish-accent-dark: #0c111d;
      --dish-accent-soft: #f2f4f7;
      --dish-warm: #b54708;
      --dish-warm-soft: #fffaeb;
      --dish-border: #e4e7ec;
      --dish-surface: #ffffff;
      --dish-bg-subtle: #f8f9fb;
      --dish-text: #101828;
      --dish-muted: #667085;
    }

    .dish-workspace-header {
      background: #ffffff;
      border: 1px solid var(--dish-border);
      border-radius: 5px;
      padding: 0.8rem 1rem;
      margin-bottom: 10px;
      box-shadow: 0 1px 2px rgba(16, 24, 40, 0.04);
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 0.75rem;
      flex-wrap: wrap;
    }

    .dish-split-layout {
      display: flex;
      flex-direction: row;
      align-items: flex-start;
      gap: 10px;
      width: 100%;
    }

    .dish-split-left {
      flex: 0 0 calc(60% - 5px);
      width: calc(60% - 5px);
      max-width: calc(60% - 5px);
      min-width: 0;
    }

    .dish-split-right {
      flex: 0 0 calc(40% - 5px);
      width: calc(40% - 5px);
      max-width: calc(40% - 5px);
      min-width: 0;
    }

    @media (max-width: 991.98px) {
      .dish-split-layout {
        flex-direction: column;
        gap: 10px;
      }

      .dish-split-left,
      .dish-split-right {
        flex: 0 0 100%;
        width: 100%;
        max-width: 100%;
      }
    }

    .dish-header-actions {
      display: flex;
      align-items: center;
      gap: 10px;
      flex-shrink: 0;
      flex-wrap: wrap;
    }

    .dish-action-btn {
      height: 38px !important;
      min-height: 38px !important;
      border-radius: 5px !important;
      padding: 0 16px !important;
      display: inline-flex !important;
      align-items: center !important;
      justify-content: center !important;
      gap: 6px !important;
      font-size: 0.85rem !important;
      font-weight: 600 !important;
      line-height: 1 !important;
      white-space: nowrap !important;
      text-decoration: none !important;
      transition: transform 0.15s ease, box-shadow 0.2s ease, background-color 0.2s ease, border-color 0.2s ease, opacity 0.2s ease !important;
    }

    .dish-action-btn i {
      font-size: 16px;
      line-height: 1;
    }

    .dish-btn-back {
      background: #ffffff !important;
      border: 1px solid #d0d5dd !important;
      color: #344054 !important;
    }

    .dish-btn-back:hover {
      background: #f9fafb !important;
      border-color: #98a2b3 !important;
      color: #101828 !important;
    }

    .dish-btn-secondary {
      background: #ffffff !important;
      border: 1px solid #d0d5dd !important;
      color: #182230 !important;
    }

    .dish-btn-secondary:hover:not(:disabled) {
      background: #f2f4f7 !important;
      border-color: #98a2b3 !important;
      color: #0c111d !important;
    }

    .dish-btn-primary {
      background: #182230 !important;
      border: 1px solid #182230 !important;
      color: #ffffff !important;
      box-shadow: 0 1px 2px rgba(16, 24, 40, 0.08) !important;
    }

    .dish-btn-primary:hover:not(:disabled) {
      background: #0c111d !important;
      border-color: #0c111d !important;
      box-shadow: 0 2px 6px rgba(16, 24, 40, 0.14) !important;
      color: #ffffff !important;
    }

    .dish-btn-primary:disabled,
    .dish-btn-secondary:disabled {
      opacity: 0.72;
      cursor: not-allowed;
    }

    .dish-card {
      background: var(--dish-surface);
      border: 1px solid var(--dish-border);
      border-radius: 5px;
      box-shadow: 0 1px 2px rgba(16, 24, 40, 0.04);
      margin-bottom: 10px;
      overflow: hidden;
    }

    .dish-split-left .dish-card:last-child,
    .dish-split-right .dish-card:last-child {
      margin-bottom: 0;
    }

    .dish-card-header {
      padding: 0.72rem 1rem;
      background: #ffffff;
      border-bottom: 1px solid #eef0f4;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 0.75rem;
      flex-wrap: wrap;
    }

    .dish-card-title {
      font-size: 0.94rem;
      font-weight: 600;
      color: var(--dish-text);
      margin: 0;
    }

    .dish-card-body {
      padding: 1rem;
    }

    .dish-name-sku-row {
      --ct-gutter-x: 1rem;
      --ct-gutter-y: 1rem;
      --bs-gutter-x: 1rem;
      --bs-gutter-y: 1rem;
    }

    .dish-label-row {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 8px;
      margin-bottom: 0.45rem;
    }

    .dish-label-row .form-label {
      margin-bottom: 0;
      font-weight: 600;
      font-size: 0.85rem;
      color: #334155;
    }

    .dish-char-counter {
      font-size: 0.73rem;
      color: #94a3b8;
      font-variant-numeric: tabular-nums;
    }

    .dish-char-counter.is-near-limit {
      color: #d97706;
      font-weight: 600;
    }

    .dish-input {
      border-radius: 10px !important;
      border-color: #dbe2ec !important;
      padding: 0.56rem 0.85rem !important;
      font-size: 0.9rem !important;
      transition: border-color 0.2s ease, box-shadow 0.2s ease !important;
    }

    .dish-select {
      border-radius: 10px !important;
      border-color: #dbe2ec !important;
      padding: 0.56rem 2.5rem 0.56rem 0.85rem !important;
      font-size: 0.9rem !important;
      transition: border-color 0.2s ease, box-shadow 0.2s ease !important;
    }

    .dish-status-pill {
      display: inline-flex;
      align-items: center;
      gap: 5px;
      padding: 4px 10px;
      border-radius: 999px;
      font-size: 0.74rem;
      font-weight: 700;
      line-height: 1.1;
      letter-spacing: 0.01em;
    }

    .dish-pill-live {
      background: #ecfdf3;
      color: #067647;
      border: 1px solid #abefc6;
    }

    .dish-pill-draft {
      background: #f2f4f7;
      color: #344054;
      border: 1px solid #d0d5dd;
    }

    .dish-pill-warning {
      background: #fffaeb;
      color: #b54708;
      border: 1px solid #fedf89;
    }

    .dish-pill-info {
      background: #f2f4f7;
      color: #344054;
      border: 1px solid #eaecf0;
    }

    .dish-status-grid {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 10px;
    }

    .dish-status-option {
      border: 1.5px solid #dbe2ec;
      border-radius: 6px;
      background: #ffffff;
      padding: 0.72rem 0.85rem;
      text-align: left;
      display: flex;
      align-items: center;
      gap: 10px;
      cursor: pointer;
      transition: border-color 0.2s ease, background-color 0.2s ease, box-shadow 0.2s ease;
    }

    .dish-status-option:hover {
      border-color: #94a3b8;
      background: #f8fafc;
    }

    .dish-status-option-icon {
      width: 32px;
      height: 32px;
      border-radius: 8px;
      background: #f1f5f9;
      color: #64748b;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 16px;
      flex-shrink: 0;
    }

    .dish-status-option-title {
      font-size: 0.85rem;
      font-weight: 700;
      color: #1e293b;
      line-height: 1.2;
    }

    .dish-status-option-sub {
      font-size: 0.72rem;
      color: #64748b;
      line-height: 1.2;
      margin-top: 2px;
    }

    .dish-status-option.is-active-selected {
      border-color: #10b981;
      background: #ecfdf5;
      box-shadow: 0 6px 16px -10px rgba(16, 185, 129, 0.55);
    }

    .dish-status-option.is-active-selected .dish-status-option-icon {
      background: #10b981;
      color: #ffffff;
    }

    .dish-status-option.is-active-selected .dish-status-option-title {
      color: #065f46;
    }

    .dish-status-option.is-inactive-selected {
      border-color: #64748b;
      background: #f1f5f9;
      box-shadow: 0 6px 16px -10px rgba(71, 85, 105, 0.35);
    }

    .dish-status-option.is-inactive-selected .dish-status-option-icon {
      background: #475569;
      color: #ffffff;
    }

    .dish-status-option.is-inactive-selected .dish-status-option-title {
      color: #0f172a;
    }

    .dish-input:focus,
    .dish-select:focus {
      border-color: #667085 !important;
      box-shadow: 0 0 0 3px rgba(24, 34, 48, 0.08) !important;
    }

    .dish-input-group .input-group-text {
      background: #f8fafc;
      border-color: #dbe2ec;
      color: #475569;
      font-weight: 600;
      border-radius: 10px 0 0 10px;
    }

    .dish-input-group .form-control {
      border-radius: 0 10px 10px 0 !important;
    }

    .dish-sku-group .form-control {
      border-radius: 0 !important;
    }

    .dish-sku-group .btn {
      border-radius: 0 10px 10px 0 !important;
      border-color: #dbe2ec;
    }

    .dish-upload-zone {
      border: 1.5px dashed #d0d5dd;
      border-radius: 10px;
      padding: 1.6rem 1.25rem;
      text-align: center;
      background: #f9fafb;
      cursor: pointer;
      transition: border-color 0.2s ease, background 0.2s ease;
    }

    .dish-upload-zone:hover,
    .dish-upload-zone.is-dragover {
      border-color: #667085;
      background: #f2f4f7;
    }

    .dish-upload-circle {
      width: 48px;
      height: 48px;
      border-radius: 50%;
      background: #eaecf0;
      color: #344054;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 22px;
      margin-bottom: 0.6rem;
    }

    .dish-format-chip {
      display: inline-block;
      font-size: 0.72rem;
      font-weight: 600;
      color: #475569;
      background: #eef2f7;
      padding: 2px 8px;
      border-radius: 999px;
      margin: 2px 2px 0;
    }

    .dish-preview-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
      gap: 14px;
      margin-top: 14px;
    }

    .dish-preview-item {
      position: relative;
      border: 1.5px solid #e2e8f0;
      border-radius: 12px;
      overflow: hidden;
      background: #ffffff;
      padding: 7px;
      transition: border-color 0.2s ease, box-shadow 0.2s ease, transform 0.15s ease;
    }

    .dish-preview-item:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 18px -10px rgba(15, 23, 42, 0.2);
    }

    .dish-preview-item.is-primary {
      border-color: #182230;
      box-shadow: 0 2px 8px rgba(16, 24, 40, 0.1);
      background: #f8f9fb;
    }

    .dish-primary-ribbon {
      position: absolute;
      top: 13px;
      left: 13px;
      z-index: 2;
      background: #182230;
      color: #ffffff;
      font-size: 0.68rem;
      font-weight: 600;
      padding: 2px 8px;
      border-radius: 999px;
      box-shadow: 0 2px 6px rgba(16, 24, 40, 0.18);
      display: none;
    }

    .dish-preview-item.is-primary .dish-primary-ribbon {
      display: inline-flex;
      align-items: center;
      gap: 3px;
    }

    .dish-preview-thumb {
      width: 100%;
      height: 118px;
      object-fit: cover;
      border-radius: 8px;
      display: block;
      background: #f1f5f9;
    }

    .dish-preview-meta {
      font-size: 0.71rem;
      color: #64748b;
      margin-top: 6px;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }

    .dish-preview-actions {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 6px;
      margin-top: 6px;
    }

    .dish-preview-actions .btn-primary-pick {
      font-size: 0.72rem;
      padding: 3px 8px;
      border-radius: 7px;
      font-weight: 600;
      flex: 1;
    }

    .dish-preview-actions .btn-remove-pick {
      font-size: 0.76rem;
      padding: 3px 7px;
      border-radius: 7px;
    }

    .dish-savings-box {
      border-radius: 10px;
      padding: 0.65rem 0.85rem;
      font-size: 0.82rem;
      font-weight: 600;
      background: #f1f5f9;
      color: #475569;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 8px;
      margin-top: 0.35rem;
    }

    .dish-savings-box.has-discount {
      background: #ecfdf5;
      color: #047857;
      border: 1px solid #a7f3d0;
    }

    .dish-quick-stock-btn {
      font-size: 0.72rem;
      font-weight: 600;
      padding: 2px 9px;
      border-radius: 999px;
      border: 1px solid #dbe2ec;
      background: #f8fafc;
      color: #475569;
      cursor: pointer;
      transition: all 0.15s ease;
    }

    .dish-quick-stock-btn:hover {
      border-color: #182230;
      color: #101828;
      background: #eaecf0;
    }

    .dish-popular-card {
      border: 1px solid #fedf89;
      border-radius: 6px;
      padding: 0.9rem 1rem;
      background: #fffaeb;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
      transition: border-color 0.2s ease, background 0.2s ease;
    }

    .dish-popular-card.is-menu-only {
      border-color: #e4e7ec;
      background: #f9fafb;
    }

    /* Live Frontend Menu Card Preview */
    .dish-live-preview-card {
      border: 1px solid #eef2f7;
      border-radius: 16px;
      overflow: hidden;
      background: #ffffff;
      box-shadow: 0 10px 26px -14px rgba(15, 23, 42, 0.25);
      max-width: 340px;
      margin: 0 auto;
    }

    .dish-live-img-wrap {
      position: relative;
      height: 175px;
      background: #f1f5f9;
      overflow: hidden;
    }

    .dish-live-img-wrap img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
    }

    .dish-live-badge {
      position: absolute;
      top: 10px;
      left: 10px;
      border-radius: 999px;
      padding: 3px 10px;
      font-size: 0.72rem;
      font-weight: 700;
      color: #ffffff;
      background: #ec6100;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.18);
    }

    .dish-live-badge.is-oos {
      background: #dc3545;
    }

    .dish-live-cart-dot {
      position: absolute;
      bottom: 10px;
      right: 10px;
      width: 34px;
      height: 34px;
      border-radius: 50%;
      background: #ffffff;
      color: #ec6100;
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.16);
      font-size: 16px;
    }

    .dish-live-body {
      padding: 0.9rem 1rem 1rem;
    }

    .dish-live-eyebrow {
      font-size: 0.72rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.04em;
      color: #ec6100;
      margin-bottom: 2px;
    }

    .dish-live-title {
      font-size: 0.96rem;
      font-weight: 700;
      color: #1e293b;
      margin-bottom: 4px;
      line-height: 1.3;
    }

    .dish-live-desc {
      font-size: 0.78rem;
      color: #64748b;
      margin-bottom: 10px;
      min-height: 1.15rem;
    }

    .dish-live-price-row {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 8px;
      padding-top: 8px;
      border-top: 1px dashed #e2e8f0;
    }

    .dish-live-view-pill {
      font-size: 0.74rem;
      font-weight: 600;
      padding: 4px 12px;
      border-radius: 999px;
      background: #ec6100;
      color: #ffffff;
    }

    .dish-bottom-bar {
      background: #ffffff;
      border: 1px solid var(--dish-border);
      border-radius: 10px;
      padding: 0.95rem 1.35rem;
      box-shadow: 0 1px 3px rgba(16, 24, 40, 0.04);
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 1rem;
      flex-wrap: wrap;
      margin-top: 10px;
    }

    @media (max-width: 575.98px) {
      .dish-workspace-header {
        padding: 1rem;
      }
      .dish-card-body {
        padding: 1rem;
      }
    }
  </style>
@endsection

@section('content')
  @php
    $isEdit = !empty($product->id);
    $subtitleVal = $primaryVariant->name ?? '';
    if ($isEdit && $subtitleVal === ($product->name ?? '')) {
      $subtitleVal = '';
    }
    $regularVal = isset($primaryVariant->regular_price) && $primaryVariant->regular_price !== ''
      ? (fmod((float) $primaryVariant->regular_price, 1.0) === 0.0 ? (int) $primaryVariant->regular_price : $primaryVariant->regular_price)
      : '';
    $saleVal = isset($primaryVariant->sale_price) && $primaryVariant->sale_price !== null && $primaryVariant->sale_price !== ''
      ? (fmod((float) $primaryVariant->sale_price, 1.0) === 0.0 ? (int) $primaryVariant->sale_price : $primaryVariant->sale_price)
      : '';
    $hasPlateOptions = (bool) ($primaryVariant->has_plate_options ?? false);
    $halfPlateVal = isset($primaryVariant->half_plate_price) && $primaryVariant->half_plate_price !== null && $primaryVariant->half_plate_price !== ''
      ? (fmod((float) $primaryVariant->half_plate_price, 1.0) === 0.0 ? (int) $primaryVariant->half_plate_price : $primaryVariant->half_plate_price)
      : '';
    $fullPlateVal = isset($primaryVariant->full_plate_price) && $primaryVariant->full_plate_price !== null && $primaryVariant->full_plate_price !== ''
      ? (fmod((float) $primaryVariant->full_plate_price, 1.0) === 0.0 ? (int) $primaryVariant->full_plate_price : $primaryVariant->full_plate_price)
      : '';

    $initialPrimaryExisting = $galleryImages->firstWhere('is_default', 1) ?? $galleryImages->first();
    $initialPrimaryExistingHash = $initialPrimaryExisting ? Hashids::encode($initialPrimaryExisting->id) : '';
    $initialPreviewImg = asset('public/backend/assetss/images/products/product_thumb.jpg');
    if ($initialPrimaryExisting && $initialPrimaryExisting->gallery?->file_name) {
      $fn = $initialPrimaryExisting->gallery->file_name;
      $initialPreviewImg = file_exists(public_path('uploads/media/products/images/thumbnail/' . $fn))
        ? asset('public/uploads/media/products/images/thumbnail/' . $fn)
        : asset('public/uploads/media/products/images/' . $fn);
    }
  @endphp

  <x-breadcrumb :pageTitle="$pageTitle" :skipLevels="$isEdit ? [1] : []" />

  <form id="dishProductForm" enctype="multipart/form-data" novalidate>
    @csrf

    {{-- Top Workspace Header & Quick Publish Bar --}}
    <div class="dish-workspace-header">
      <h4 class="mb-0 fw-bold text-dark">{{ $cardHeader }}</h4>

      <div class="dish-header-actions">
        <a href="{{ route('admin.products') }}" class="btn dish-action-btn dish-btn-back">
          <i class="ri-arrow-left-line"></i>
          <span>Back</span>
        </a>
        @if (!$isEdit)
          <button type="button" id="topSaveAndAnotherBtn" class="btn dish-action-btn dish-btn-secondary js-save-and-another">
            <i class="ri-add-circle-line"></i>
            <span>Save &amp; Add Another</span>
          </button>
        @endif
        <button type="submit" id="topSaveDishBtn" class="btn dish-action-btn dish-btn-primary js-submit-dish-btn">
          <i class="{{ $isEdit ? 'ri-save-3-line' : 'ri-upload-cloud-2-line' }}"></i>
          <span>{{ $isEdit ? 'Update Dish' : 'Publish Dish' }}</span>
        </button>
      </div>
    </div>

    <div class="dish-split-layout">
      {{-- Left Column (60%): Identity, Descriptions, Photos --}}
      <div class="dish-split-left">

        {{-- Card 1: Dish & Display Identity --}}
        <div class="dish-card">
          <div class="dish-card-header">
            <h5 class="dish-card-title">Dish &amp; Display Identity</h5>
            <span class="badge bg-light text-secondary border">Step 1 of 4</span>
          </div>

          <div class="dish-card-body">
            <div class="row dish-name-sku-row">
              <div class="col-12">
                <div class="required">
                  <div class="dish-label-row">
                    <label for="product_name" class="form-label">Dish Name</label>
                    <span class="dish-char-counter" data-counter-for="product_name">0 / 100</span>
                  </div>
                  <input
                    type="text"
                    name="product_name"
                    id="product_name"
                    class="form-control dish-input"
                    placeholder="e.g. Classic Crispy Burger"
                    value="{{ $product->name ?? '' }}"
                    maxlength="100"
                    required
                  >
                  <div id="product_name-error-container" class="error"></div>
                </div>
              </div>

              <div class="col-12">
                <div class="required">
                  <div class="dish-label-row">
                    <label for="SKU" class="form-label">Dish SKU</label>
                    <span class="dish-char-counter">Unique Code</span>
                  </div>
                  <div class="input-group dish-input-group dish-sku-group">
                    <span class="input-group-text"><i class="ri-barcode-box-line"></i></span>
                    <input
                      type="text"
                      name="SKU"
                      id="SKU"
                      class="form-control dish-input uppercase-slug"
                      placeholder="CRISPY-BURGER"
                      value="{{ $product->sku ?? '' }}"
                      maxlength="100"
                      required
                    >
                    <button
                      type="button"
                      class="btn btn-light border"
                      id="regenerateSkuBtn"
                      title="Generate SKU from Dish Name"
                    >
                      <i class="ri-refresh-line"></i>
                    </button>
                  </div>
                  <div id="SKU-error-container" class="error"></div>
                </div>
              </div>

              <div class="col-12">
                <div class="not-required">
                  <div class="dish-label-row">
                    <label for="subtitle" class="form-label">Card Subtitle / Tagline</label>
                    <span class="dish-char-counter" data-counter-for="subtitle">0 / 150</span>
                  </div>
                  <input
                    type="text"
                    name="subtitle"
                    id="subtitle"
                    class="form-control dish-input"
                    placeholder="e.g. Double Cheese &amp; Herb Patty (Optional — defaults to Dish Name)"
                    value="{{ $subtitleVal }}"
                    maxlength="150"
                  >
                  <small class="text-muted d-block mt-1">
                    Displayed directly underneath the Dish Name on Popular Dishes &amp; Menu cards.
                  </small>
                  <div id="subtitle-error-container" class="error"></div>
                </div>
              </div>
            </div>
          </div>
        </div>

        {{-- Card 2: Descriptions --}}
        <div class="dish-card">
          <div class="dish-card-header">
            <h5 class="dish-card-title">Descriptions &amp; Food Info</h5>
            <span class="badge bg-light text-secondary border">Step 2 of 4</span>
          </div>

          <div class="dish-card-body">
            <div class="row g-3">
              <div class="col-12">
                <div class="not-required">
                  <div class="dish-label-row">
                    <label for="product_desc" class="form-label">Short Description (Menu &amp; Popular Card)</label>
                    <span class="dish-char-counter" data-counter-for="product_desc">0 / 1000</span>
                  </div>
                  <textarea
                    name="product_desc"
                    id="product_desc"
                    class="form-control dish-input"
                    rows="3"
                    maxlength="1000"
                    placeholder="Toasted sesame bun layered with a crunchy veg patty, melted cheddar, and zesty house sauce..."
                  >{{ $product->description ?? '' }}</textarea>
                  <div id="product_desc-error-container" class="error"></div>
                </div>
              </div>

              <div class="col-12">
                <div class="not-required">
                  <div class="dish-label-row">
                    <label for="product_details" class="form-label">Detailed Food Info (Dish Details Page)</label>
                    <span class="dish-char-counter" data-counter-for="product_details">0 / 5000</span>
                  </div>
                  <textarea
                    name="product_details"
                    id="product_details"
                    class="form-control dish-input"
                    rows="4"
                    maxlength="5000"
                    placeholder="Ingredients, portion size, spice level, allergen info, or combo inclusions..."
                  >{{ strip_tags((string) ($product->product_details ?? '')) }}</textarea>
                  <div id="product_details-error-container" class="error"></div>
                </div>
              </div>
            </div>
          </div>
        </div>

        {{-- Card 3: Dish Images --}}
        <div class="dish-card">
          <div class="dish-card-header">
            <h5 class="dish-card-title">Dish Gallery &amp; Cover Photo</h5>
            <span class="dish-status-pill dish-pill-warning" id="dishPhotoCountBadge">
              {{ $galleryImages->count() }} / 6 photos
            </span>
          </div>

          <div class="dish-card-body">
            <div class="{{ $isEdit && $galleryImages->count() > 0 ? 'not-required' : 'required' }}">
              <div class="dish-label-row mb-2">
                <label class="form-label">Upload Dish Photos</label>
                <span class="small text-muted">Click <strong>Set Primary</strong> on any photo for card cover</span>
              </div>

              <div class="dish-upload-zone" id="dishImageDropZone" tabindex="0" role="button" aria-label="Upload dish photos">
                <div class="dish-upload-circle">
                  <i class="ri-upload-cloud-2-line"></i>
                </div>
                <div class="fw-bold text-dark fs-6">Drag &amp; drop dish photos here, or click to browse</div>
                <div class="mt-2">
                  <span class="dish-format-chip">JPG</span>
                  <span class="dish-format-chip">PNG</span>
                  <span class="dish-format-chip">GIF</span>
                  <span class="dish-format-chip">WebP</span>
                  <span class="dish-format-chip">Max 3MB / photo</span>
                  <span class="dish-format-chip">Up to 6 photos</span>
                </div>
                <input
                  type="file"
                  id="dish_images_input"
                  accept="image/jpeg,image/png,image/jpg,image/gif,image/webp"
                  multiple
                  class="d-none"
                >
              </div>
              <div id="product_images-error-container" class="error mt-2"></div>
            </div>

            <input type="hidden" name="default_image_index" id="default_image_index" value="">
            <input type="hidden" name="existing_default_image_id" id="existing_default_image_id" value="{{ $initialPrimaryExistingHash }}">
            <div id="removeImagesHiddenInputs"></div>

            @if ($galleryImages->count() > 0)
              <div class="mt-3 pt-2 border-top" id="existingImagesSection">
                <div class="d-flex align-items-center justify-content-between mb-1">
                  <span class="fw-semibold small text-dark">Uploaded Photos</span>
                  <span class="small text-muted">Changes apply when you click Update Dish</span>
                </div>
                <div class="dish-preview-grid" id="existingImagesGrid">
                  @foreach ($galleryImages as $img)
                    @php
                      $hashedImgId = Hashids::encode($img->id);
                      $fileName = $img->gallery?->file_name;
                      $thumbUrl = $fileName && file_exists(public_path('uploads/media/products/images/thumbnail/' . $fileName))
                        ? asset('public/uploads/media/products/images/thumbnail/' . $fileName)
                        : ($fileName ? asset('public/uploads/media/products/images/' . $fileName) : asset('public/backend/assetss/images/products/product_thumb.jpg'));
                      $isPrim = (bool) $img->is_default;
                    @endphp
                    <div class="dish-preview-item {{ $isPrim ? 'is-primary' : '' }}" data-existing-id="{{ $hashedImgId }}" data-preview-src="{{ $thumbUrl }}">
                      <span class="dish-primary-ribbon"><i class="ri-star-fill"></i> Primary</span>
                      <img src="{{ $thumbUrl }}" alt="Dish image" class="dish-preview-thumb" loading="lazy">
                      <div class="dish-preview-meta" title="{{ $fileName ?? 'Saved Photo' }}">{{ $fileName ?? 'Saved Dish Photo' }}</div>
                      <div class="dish-preview-actions">
                        <button
                          type="button"
                          class="btn btn-xs btn-primary-pick {{ $isPrim ? 'btn-dark text-white' : 'btn-outline-secondary' }} js-set-existing-primary"
                          data-id="{{ $hashedImgId }}"
                        >
                          {{ $isPrim ? 'Primary' : 'Set Primary' }}
                        </button>
                        <button
                          type="button"
                          class="btn btn-xs btn-outline-danger btn-remove-pick js-remove-existing-img"
                          data-id="{{ $hashedImgId }}"
                          title="Remove photo"
                        >
                          <i class="ri-delete-bin-line"></i>
                        </button>
                      </div>
                    </div>
                  @endforeach
                </div>
              </div>
            @endif

            <div class="mt-3 pt-2 border-top d-none" id="newImagesSection">
              <div class="fw-semibold small text-dark mb-1">Ready to Upload</div>
              <div class="dish-preview-grid" id="newImagesPreviewGrid"></div>
            </div>

            <div class="mt-3 p-3 rounded-3 bg-light border" id="dishUploadProgressWrap" style="display: none;">
              <div class="d-flex justify-content-between align-items-center small mb-2">
                <span class="fw-semibold text-dark">
                  <i class="ri-loader-4-line ri-spin text-warning me-1"></i>
                  <span id="dishUploadProgressStatus">Uploading dish &amp; optimizing WebP images...</span>
                </span>
                <span id="dishUploadProgressText" class="fw-bold text-primary">0%</span>
              </div>
              <div class="progress" style="height: 8px; border-radius: 999px;">
                <div
                  id="dishUploadProgressBar"
                  class="progress-bar progress-bar-striped progress-bar-animated bg-dark"
                  style="width: 0%;"
                ></div>
              </div>
            </div>
          </div>
        </div>
      </div>

      {{-- Right Column (40%): Pricing, Stock, Placement & Live Preview --}}
      <div class="dish-split-right">

        {{-- Card 4: Pricing --}}
        <div class="dish-card">
          <div class="dish-card-header">
            <h5 class="dish-card-title">Pricing</h5>
            <span id="liveDiscountBadge" class="dish-status-pill dish-pill-live d-none"></span>
          </div>

          <div class="dish-card-body">
            <div class="dish-toggle-card mb-3">
              <div>
                <div class="fw-semibold text-dark" style="font-size: 0.85rem;">Half / Full Plate Pricing</div>
                <small class="text-muted">Enable if this dish is sold in Half Plate &amp; Full Plate portions.</small>
              </div>
              <div class="form-check form-switch m-0">
                <input
                  class="form-check-input"
                  type="checkbox"
                  role="switch"
                  id="has_plate_options_switch"
                  name="has_plate_options"
                  value="1"
                  {{ $hasPlateOptions ? 'checked' : '' }}
                  style="width: 2.5rem; height: 1.25rem; cursor: pointer;"
                >
              </div>
            </div>

            <div class="row g-3 {{ $hasPlateOptions ? 'd-none' : '' }}" id="standardPricingFields">
              <div class="col-sm-6">
                <div class="required">
                  <div class="dish-label-row">
                    <label for="regular_price" class="form-label">Regular Price</label>
                  </div>
                  <div class="input-group dish-input-group">
                    <span class="input-group-text">₹</span>
                    <input
                      type="number"
                      name="regular_price"
                      id="regular_price"
                      class="form-control dish-input"
                      placeholder="150"
                      value="{{ $regularVal }}"
                      step="0.01"
                      min="0"
                      max="999999.99"
                      {{ $hasPlateOptions ? 'disabled' : 'required' }}
                    >
                  </div>
                  <div id="regular_price-error-container" class="error"></div>
                </div>
              </div>

              <div class="col-sm-6">
                <div class="not-required">
                  <div class="dish-label-row">
                    <label for="sale_price" class="form-label">Sale Price</label>
                  </div>
                  <div class="input-group dish-input-group">
                    <span class="input-group-text">₹</span>
                    <input
                      type="number"
                      name="sale_price"
                      id="sale_price"
                      class="form-control dish-input"
                      placeholder="Optional"
                      value="{{ $saleVal }}"
                      step="0.01"
                      min="0"
                      max="999999.99"
                      {{ $hasPlateOptions ? 'disabled' : '' }}
                    >
                  </div>
                  <div id="sale_price-error-container" class="error"></div>
                </div>
              </div>
            </div>

            <div class="row g-3 {{ $hasPlateOptions ? '' : 'd-none' }}" id="platePricingFields">
              <div class="col-sm-6">
                <div class="required">
                  <div class="dish-label-row">
                    <label for="half_plate_price" class="form-label">Half Plate Price</label>
                  </div>
                  <div class="input-group dish-input-group">
                    <span class="input-group-text">₹</span>
                    <input
                      type="number"
                      name="half_plate_price"
                      id="half_plate_price"
                      class="form-control dish-input"
                      placeholder="80"
                      value="{{ $halfPlateVal }}"
                      step="0.01"
                      min="0"
                      max="999999.99"
                      {{ $hasPlateOptions ? 'required' : 'disabled' }}
                    >
                  </div>
                  <div id="half_plate_price-error-container" class="error"></div>
                </div>
              </div>

              <div class="col-sm-6">
                <div class="required">
                  <div class="dish-label-row">
                    <label for="full_plate_price" class="form-label">Full Plate Price</label>
                  </div>
                  <div class="input-group dish-input-group">
                    <span class="input-group-text">₹</span>
                    <input
                      type="number"
                      name="full_plate_price"
                      id="full_plate_price"
                      class="form-control dish-input"
                      placeholder="140"
                      value="{{ $fullPlateVal }}"
                      step="0.01"
                      min="0"
                      max="999999.99"
                      {{ $hasPlateOptions ? 'required' : 'disabled' }}
                    >
                  </div>
                  <div id="full_plate_price-error-container" class="error"></div>
                </div>
              </div>
            </div>

            <div class="row g-3 mt-1">
              <div class="col-12">
                <div class="dish-savings-box" id="liveSavingsSummary">
                  <span><i class="ri-information-line me-1"></i>Enter regular price</span>
                  <span id="liveSellingTag">—</span>
                </div>
              </div>
            </div>
          </div>
        </div>

        {{-- Card 5: Inventory & Placement --}}
        <div class="dish-card">
          <div class="dish-card-header">
            <h5 class="dish-card-title">Stock &amp; Visibility</h5>
          </div>

          <div class="dish-card-body">
            <div class="row g-3">
              <div class="col-sm-6">
                <div class="required">
                  <div class="dish-label-row">
                    <label for="stock" class="form-label">Stock Qty</label>
                  </div>
                  <input
                    type="number"
                    name="stock"
                    id="stock"
                    class="form-control dish-input"
                    value="{{ $inventory->quantity ?? 100 }}"
                    min="0"
                    max="999999"
                    required
                  >
                  <div id="stock-error-container" class="error"></div>
                </div>
              </div>

              <div class="col-sm-6">
                <div class="not-required">
                  <div class="dish-label-row">
                    <label for="max_selling_quantity" class="form-label">Max Qty / Order</label>
                  </div>
                  <input
                    type="number"
                    name="max_selling_quantity"
                    id="max_selling_quantity"
                    class="form-control dish-input"
                    value="{{ $inventory->max_selling_quantity ?? 0 }}"
                    min="0"
                    max="9999"
                  >
                  <small class="text-muted d-block mt-1">0 = Unlimited</small>
                  <div id="max_selling_quantity-error-container" class="error"></div>
                </div>
              </div>

              <div class="col-12">
                <div class="d-flex flex-wrap gap-2 align-items-center pt-1">
                  <span class="small text-muted me-1">Quick stock:</span>
                  <button type="button" class="dish-quick-stock-btn js-quick-stock" data-qty="25">25</button>
                  <button type="button" class="dish-quick-stock-btn js-quick-stock" data-qty="50">50</button>
                  <button type="button" class="dish-quick-stock-btn js-quick-stock" data-qty="100">100</button>
                  <button type="button" class="dish-quick-stock-btn js-quick-stock" data-qty="250">250</button>
                  <button type="button" class="dish-quick-stock-btn js-quick-stock" data-qty="0">Out (0)</button>
                </div>
              </div>

              <div class="col-12">
                <div class="required">
                  <div class="dish-label-row">
                    <label for="status" class="form-label">Dish Status</label>
                    <span id="statusBadgeIndicator" class="dish-status-pill {{ (int) ($product->status ?? 1) === 1 ? 'dish-pill-live' : 'dish-pill-draft' }}">
                      <i class="{{ (int) ($product->status ?? 1) === 1 ? 'ri-checkbox-circle-fill' : 'ri-eye-off-line' }}"></i>
                      <span>{{ (int) ($product->status ?? 1) === 1 ? 'Live on Website' : 'Hidden Draft' }}</span>
                    </span>
                  </div>
                  <input type="hidden" name="status" id="status" value="{{ (int) ($product->status ?? 1) }}">
                  <div class="dish-status-grid" role="radiogroup" aria-label="Dish Status">
                    <button
                      type="button"
                      class="dish-status-option js-status-choice {{ (int) ($product->status ?? 1) === 1 ? 'is-active-selected' : '' }}"
                      data-status="1"
                      aria-checked="{{ (int) ($product->status ?? 1) === 1 ? 'true' : 'false' }}"
                    >
                      <span class="dish-status-option-icon"><i class="ri-checkbox-circle-line"></i></span>
                      <span>
                        <span class="dish-status-option-title d-block">Active</span>
                        <span class="dish-status-option-sub d-block">Visible on store</span>
                      </span>
                    </button>
                    <button
                      type="button"
                      class="dish-status-option js-status-choice {{ (int) ($product->status ?? 1) === 0 ? 'is-inactive-selected' : '' }}"
                      data-status="0"
                      aria-checked="{{ (int) ($product->status ?? 1) === 0 ? 'true' : 'false' }}"
                    >
                      <span class="dish-status-option-icon"><i class="ri-eye-off-line"></i></span>
                      <span>
                        <span class="dish-status-option-title d-block">Inactive</span>
                        <span class="dish-status-option-sub d-block">Hidden draft</span>
                      </span>
                    </button>
                  </div>
                  <div id="status-error-container" class="error"></div>
                </div>
              </div>

              <div class="col-12">
                <div class="dish-popular-card {{ (int) ($product->is_popular ?? 1) === 1 ? '' : 'is-menu-only' }}" id="popularToggleCard">
                  <div>
                    <div class="fw-bold text-dark d-flex align-items-center gap-1">
                      <i class="ri-fire-fill text-warning"></i>
                      <span>Feature in Popular Dishes</span>
                    </div>
                    <small class="text-muted d-block mt-1" id="popularHelpText">
                      {{ (int) ($product->is_popular ?? 1) === 1
                        ? 'Appears in Home Popular Dishes + Menu Page.'
                        : 'Appears on the Menu Page only.' }}
                    </small>
                  </div>
                  <div class="form-check form-switch form-switch-lg m-0 flex-shrink-0">
                    <input
                      class="form-check-input"
                      type="checkbox"
                      id="is_popular_switch"
                      style="cursor: pointer;"
                      {{ (int) ($product->is_popular ?? 1) === 1 ? 'checked' : '' }}
                    >
                    <input type="hidden" name="is_popular" id="is_popular" value="{{ (int) ($product->is_popular ?? 1) }}">
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        {{-- Card 6: Live Frontend Card Preview --}}
        <div class="dish-card">
          <div class="dish-card-header">
            <h5 class="dish-card-title">Live Menu Card Preview</h5>
            <span id="previewPlacementBadge" class="dish-status-pill dish-pill-warning">Popular + Menu</span>
          </div>

          <div class="dish-card-body bg-light bg-opacity-50">
            <div class="dish-live-preview-card">
              <div class="dish-live-img-wrap">
                <span class="dish-live-badge d-none" id="previewCardBadge"></span>
                <img
                  src="{{ $initialPreviewImg }}"
                  alt="Dish Preview"
                  id="previewCardImage"
                  data-fallback="{{ asset('public/backend/assetss/images/products/product_thumb.jpg') }}"
                >
                <div class="dish-live-cart-dot" id="previewCartDot" title="Add to cart">
                  <i class="ri-shopping-bag-3-line"></i>
                </div>
              </div>

              <div class="dish-live-body">
                <div class="dish-live-eyebrow" id="previewCardEyebrow">Freshly Prepared</div>
                <div class="dish-live-title text-truncate" id="previewCardHeadline">Your Dish Name</div>
                <div class="dish-live-desc text-truncate" id="previewCardDesc">Short appetite-inducing teaser appears here...</div>
                <div class="dish-live-price-row">
                  <div class="d-flex align-items-baseline gap-2 flex-wrap" id="previewPriceWrap">
                    <span class="fw-bold text-dark fs-6" id="previewFinalPrice">₹0</span>
                    <span class="text-muted text-decoration-line-through small d-none" id="previewOldPrice"></span>
                  </div>
                  <span class="dish-live-view-pill">View</span>
                </div>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>

    {{-- Bottom Action Bar --}}
    <div class="dish-bottom-bar mb-3">
      <a href="{{ route('admin.products') }}" class="btn dish-action-btn dish-btn-back">
        <i class="ri-arrow-left-line"></i>
        <span>Back to Dishes</span>
      </a>

      <div class="dish-header-actions">
        @if (!$isEdit)
          <button type="button" id="bottomSaveAndAnotherBtn" class="btn dish-action-btn dish-btn-secondary js-save-and-another">
            <i class="ri-add-circle-line"></i>
            <span>Save &amp; Add Another</span>
          </button>
        @endif
        <button type="submit" id="bottomSaveDishBtn" class="btn dish-action-btn dish-btn-primary js-submit-dish-btn">
          <i class="{{ $isEdit ? 'ri-save-3-line' : 'ri-upload-cloud-2-line' }}"></i>
          <span>{{ $isEdit ? 'Update Dish' : 'Publish Dish' }}</span>
        </button>
      </div>
    </div>
  </form>
@endsection

@section('page-scripts')
  <script src="{{ asset('/public/backend/assetss/js/jquery.validate.min.js') }}"></script>
  <script>
    (function () {
      const formID = `{{ $product->id ? Hashids::encode($product->id) : '' }}`;
      const isEdit = Boolean(formID);
      const listUrl = `{{ route('admin.products') }}`;
      const fallbackPreviewSrc = `{{ asset('public/backend/assetss/images/products/product_thumb.jpg') }}`;

      let selectedNewFiles = [];
      let defaultNewIndex = null;
      let removedExistingIds = new Set();
      let skuManuallyEdited = Boolean(formID || $('#SKU').val().trim());
      let stayOnPageAfterSave = false;

      function escapeHtml(text) {
        return String(text ?? '')
          .replace(/&/g, '&amp;')
          .replace(/</g, '&lt;')
          .replace(/>/g, '&gt;')
          .replace(/"/g, '&quot;')
          .replace(/'/g, '&#039;');
      }

      function formatBytes(bytes) {
        if (!bytes && bytes !== 0) return '';
        if (bytes < 1024) return bytes + ' B';
        if (bytes < 1024 * 1024) return Math.round(bytes / 1024) + ' KB';
        return (bytes / (1024 * 1024)).toFixed(2) + ' MB';
      }

      function formatInr(num) {
        const val = parseFloat(num);
        if (isNaN(val)) return '₹0';
        return Number.isInteger(val) ? '₹' + val : '₹' + val.toFixed(2);
      }

      function generateSkuFromName(rawName) {
        return String(rawName || '')
          .toUpperCase()
          .trim()
          .replace(/[^A-Z0-9]+/g, '-')
          .replace(/^-+|-+$/g, '')
          .slice(0, 60);
      }

      // Live character counters
      function updateCounter(inputEl) {
        const id = inputEl.id;
        const max = parseInt(inputEl.getAttribute('maxlength') || '0', 10);
        const $counter = $(`[data-counter-for="${id}"]`);
        if (!$counter.length || !max) return;
        const len = (inputEl.value || '').length;
        $counter.text(`${len} / ${max}`);
        $counter.toggleClass('is-near-limit', len >= Math.floor(max * 0.85));
      }

      ['product_name', 'subtitle', 'product_desc', 'product_details'].forEach(function (id) {
        const el = document.getElementById(id);
        if (el) {
          updateCounter(el);
          el.addEventListener('input', function () {
            updateCounter(el);
            updateLivePreview();
          });
        }
      });

      // SKU sync & manual regenerate
      $('#SKU').on('input', function () {
        skuManuallyEdited = true;
        this.value = this.value.toUpperCase().replace(/[^A-Z0-9_-]/g, '-');
      });

      $('#product_name').on('input', function () {
        if (!skuManuallyEdited) {
          $('#SKU').val(generateSkuFromName(this.value));
        }
        updateLivePreview();
      });

      $('#regenerateSkuBtn').on('click', function () {
        const generated = generateSkuFromName($('#product_name').val());
        if (generated) {
          $('#SKU').val(generated).valid();
          skuManuallyEdited = false;
        } else {
          $('#product_name').trigger('focus');
        }
      });

      // Quick stock presets
      $(document).on('click', '.js-quick-stock', function () {
        const qty = $(this).attr('data-qty');
        $('#stock').val(qty).trigger('input').valid();
      });

      // Visibility & Popularity state
      function syncVisibilityIndicators() {
        const isActive = parseInt($('#status').val(), 10) === 1;
        const isPopular = $('#is_popular_switch').is(':checked');

        $('#is_popular').val(isPopular ? 1 : 0);
        $('#popularToggleCard').toggleClass('is-menu-only', !isPopular);
        $('#popularHelpText').text(
          isPopular
            ? 'Appears in Home Popular Dishes + Menu Page.'
            : 'Appears on the Menu Page only.'
        );

        const $activeBtn = $('.js-status-choice[data-status="1"]');
        const $inactiveBtn = $('.js-status-choice[data-status="0"]');
        $activeBtn.toggleClass('is-active-selected', isActive).attr('aria-checked', isActive ? 'true' : 'false');
        $inactiveBtn.toggleClass('is-inactive-selected', !isActive).attr('aria-checked', !isActive ? 'true' : 'false');

        const $statusBadge = $('#statusBadgeIndicator');
        if (isActive) {
          $statusBadge
            .attr('class', 'dish-status-pill dish-pill-live')
            .html('<i class="ri-checkbox-circle-fill"></i><span>Live on Website</span>');
        } else {
          $statusBadge
            .attr('class', 'dish-status-pill dish-pill-draft')
            .html('<i class="ri-eye-off-line"></i><span>Hidden Draft</span>');
        }

        const $placementBadge = $('#previewPlacementBadge');
        if (!isActive) {
          $placementBadge.attr('class', 'dish-status-pill dish-pill-draft').text('Hidden Draft');
        } else if (isPopular) {
          $placementBadge.attr('class', 'dish-status-pill dish-pill-warning').text('Popular + Menu');
        } else {
          $placementBadge.attr('class', 'dish-status-pill dish-pill-info').text('Menu Page Only');
        }
      }

      $(document).on('click', '.js-status-choice', function () {
        const nextVal = $(this).attr('data-status');
        $('#status').val(nextVal).trigger('change');
      });

      $('#status, #is_popular_switch').on('change', function () {
        syncVisibilityIndicators();
        updateLivePreview();
      });

      function syncPlatePricingFields() {
        const usePlates = $('#has_plate_options_switch').is(':checked');
        $('#standardPricingFields').toggleClass('d-none', usePlates);
        $('#platePricingFields').toggleClass('d-none', !usePlates);

        $('#regular_price').prop('disabled', usePlates).prop('required', !usePlates);
        $('#sale_price').prop('disabled', usePlates);
        $('#half_plate_price').prop('disabled', !usePlates).prop('required', usePlates);
        $('#full_plate_price').prop('disabled', !usePlates).prop('required', usePlates);

        if (usePlates) {
          $('#regular_price, #sale_price').removeClass('is-invalid is-valid');
          $('#regular_price-error-container, #sale_price-error-container').empty();
        } else {
          $('#half_plate_price, #full_plate_price').removeClass('is-invalid is-valid');
          $('#half_plate_price-error-container, #full_plate_price-error-container').empty();
        }
      }

      $('#has_plate_options_switch').on('change', function () {
        syncPlatePricingFields();
        updateLivePreview();
      });

      // Live pricing, savings & preview sync
      function updateLivePreview() {
        const dishName = ($('#product_name').val() || '').trim();
        const subtitle = ($('#subtitle').val() || '').trim();
        const desc = ($('#product_desc').val() || '').trim();
        const usePlates = $('#has_plate_options_switch').is(':checked');
        const reg = parseFloat($('#regular_price').val());
        const sale = parseFloat($('#sale_price').val());
        const halfPrice = parseFloat($('#half_plate_price').val());
        const fullPrice = parseFloat($('#full_plate_price').val());
        const stock = parseInt($('#stock').val(), 10);

        const hasDistinctSubtitle = subtitle.length > 0 && subtitle.toLowerCase() !== dishName.toLowerCase();
        $('#previewCardEyebrow').text(hasDistinctSubtitle ? (dishName || 'Dish Name') : 'Freshly Prepared');
        $('#previewCardHeadline').text(hasDistinctSubtitle ? subtitle : (dishName || 'Your Dish Name'));
        $('#previewCardDesc').text(desc ? (desc.length > 62 ? desc.slice(0, 62) + '...' : desc) : 'Short appetite-inducing teaser appears here...');

        // Pricing & discount
        const $badge = $('#liveDiscountBadge');
        const $savings = $('#liveSavingsSummary');
        const $cardBadge = $('#previewCardBadge');
        const $finalPrice = $('#previewFinalPrice');
        const $oldPrice = $('#previewOldPrice');
        const $cartDot = $('#previewCartDot');

        const hasReg = !isNaN(reg) && reg >= 0;
        const hasValidSale = hasReg && reg > 0 && !isNaN(sale) && sale >= 0 && sale < reg;
        const hasHalf = !isNaN(halfPrice) && halfPrice >= 0;
        const hasFull = !isNaN(fullPrice) && fullPrice >= 0;
        const isOutOfStock = !isNaN(stock) && stock < 1;

        if (usePlates) {
          $badge.addClass('d-none').text('');
          if (hasHalf || hasFull) {
            const halfTxt = hasHalf ? formatInr(halfPrice) : '—';
            const fullTxt = hasFull ? formatInr(fullPrice) : '—';
            $savings.removeClass('has-discount').html(
              `<span><i class="ri-restaurant-line me-1"></i>Plate Pricing Active</span><span>Half: ${halfTxt} &bull; Full: ${fullTxt}</span>`
            );
          } else {
            $savings.removeClass('has-discount').html(
              `<span><i class="ri-information-line me-1"></i>Enter Half &amp; Full Plate prices</span><span>—</span>`
            );
          }
        } else if (hasValidSale) {
          const pct = Math.round(((reg - sale) / reg) * 100);
          const diff = reg - sale;
          $badge.text(pct + '% OFF').removeClass('d-none');
          $savings.addClass('has-discount').html(
            `<span><i class="ri-discount-percent-line me-1"></i>Customer saves ${formatInr(diff)} (${pct}% OFF)</span><span>${formatInr(sale)}</span>`
          );
        } else {
          $badge.addClass('d-none').text('');
          if (hasReg) {
            $savings.removeClass('has-discount').html(
              `<span><i class="ri-price-tag-3-line me-1"></i>Standard Menu Price</span><span>${formatInr(reg)}</span>`
            );
          } else {
            $savings.removeClass('has-discount').html(
              `<span><i class="ri-information-line me-1"></i>Enter regular price</span><span>—</span>`
            );
          }
        }

        if (isOutOfStock) {
          $cardBadge.attr('class', 'dish-live-badge is-oos').text('Out of Stock');
          $cartDot.addClass('d-none');
          $finalPrice.attr('class', 'fw-bold text-danger small').text('Currently Unavailable');
          $oldPrice.addClass('d-none').text('');
        } else {
          $cartDot.removeClass('d-none');
          if (usePlates) {
            $cardBadge.addClass('d-none').text('');
            const halfLabel = hasHalf ? `Half ${formatInr(halfPrice)}` : '';
            const fullLabel = hasFull ? `Full ${formatInr(fullPrice)}` : '';
            const combined = [halfLabel, fullLabel].filter(Boolean).join(' · ') || '₹0';
            $finalPrice.attr('class', 'fw-bold text-dark small').text(combined);
            $oldPrice.addClass('d-none').text('');
          } else if (hasValidSale) {
            const pct = Math.round(((reg - sale) / reg) * 100);
            $cardBadge.attr('class', 'dish-live-badge').text(pct + '% Off');
            $finalPrice.attr('class', 'fw-bold text-dark fs-6').text(formatInr(sale));
            $oldPrice.removeClass('d-none').text(formatInr(reg));
          } else {
            $cardBadge.addClass('d-none').text('');
            $finalPrice.attr('class', 'fw-bold text-dark fs-6').text(hasReg ? formatInr(reg) : '₹0');
            $oldPrice.addClass('d-none').text('');
          }
        }

        // Sync primary preview photo
        let primarySrc = '';
        if (defaultNewIndex !== null && selectedNewFiles[defaultNewIndex]) {
          primarySrc = selectedNewFiles[defaultNewIndex].previewUrl;
        } else {
          const $existingPrim = $('#existingImagesGrid .dish-preview-item:visible.is-primary').first();
          if ($existingPrim.length) {
            primarySrc = $existingPrim.attr('data-preview-src') || '';
          } else {
            const $anyExisting = $('#existingImagesGrid .dish-preview-item:visible').first();
            if ($anyExisting.length) {
              primarySrc = $anyExisting.attr('data-preview-src') || '';
            } else if (selectedNewFiles[0]) {
              primarySrc = selectedNewFiles[0].previewUrl;
            }
          }
        }
        $('#previewCardImage').attr('src', primarySrc || fallbackPreviewSrc);
      }

      $('#regular_price, #sale_price, #half_plate_price, #full_plate_price, #stock').on('input', function () {
        updateLivePreview();
      });

      // Photo management
      const dropZone = document.getElementById('dishImageDropZone');
      const fileInput = document.getElementById('dish_images_input');
      const newGrid = document.getElementById('newImagesPreviewGrid');

      function updatePhotoCountBadge() {
        const existingCount = $('#existingImagesGrid .dish-preview-item:visible').length;
        const total = existingCount + selectedNewFiles.length;
        $('#dishPhotoCountBadge').text(`${total} / 6 photos`);
        if (existingCount === 0 && $('#existingImagesSection').length) {
          $('#existingImagesSection').addClass('d-none');
        }
        $('#newImagesSection').toggleClass('d-none', selectedNewFiles.length === 0);
      }

      function ensurePrimarySelected() {
        const $visibleExisting = $('#existingImagesGrid .dish-preview-item:visible');
        const hasExistingPrimary = $visibleExisting.filter('.is-primary').length > 0;

        if (hasExistingPrimary) {
          const primId = $visibleExisting.filter('.is-primary').first().attr('data-existing-id') || '';
          $('#existing_default_image_id').val(primId);
          defaultNewIndex = null;
          return;
        }

        if (defaultNewIndex !== null && selectedNewFiles[defaultNewIndex]) {
          $('#existing_default_image_id').val('');
          return;
        }

        if ($visibleExisting.length > 0) {
          const $first = $visibleExisting.first();
          const firstId = $first.attr('data-existing-id') || '';
          $first.addClass('is-primary');
          $first.find('.js-set-existing-primary')
            .removeClass('btn-outline-secondary')
            .addClass('btn-dark text-white')
            .text('Primary');
          $('#existing_default_image_id').val(firstId);
          defaultNewIndex = null;
        } else if (selectedNewFiles.length > 0) {
          $('#existing_default_image_id').val('');
          defaultNewIndex = 0;
        } else {
          $('#existing_default_image_id').val('');
          defaultNewIndex = null;
        }
      }

      if (dropZone && fileInput) {
        dropZone.addEventListener('click', () => fileInput.click());
        dropZone.addEventListener('keydown', (e) => {
          if (e.key === 'Enter' || e.key === ' ') {
            e.preventDefault();
            fileInput.click();
          }
        });
        dropZone.addEventListener('dragover', (e) => {
          e.preventDefault();
          dropZone.classList.add('is-dragover');
        });
        dropZone.addEventListener('dragleave', () => dropZone.classList.remove('is-dragover'));
        dropZone.addEventListener('drop', (e) => {
          e.preventDefault();
          dropZone.classList.remove('is-dragover');
          if (e.dataTransfer && e.dataTransfer.files) {
            handleIncomingFiles(e.dataTransfer.files);
          }
        });
        fileInput.addEventListener('change', () => {
          handleIncomingFiles(fileInput.files);
          fileInput.value = '';
        });
      }

      function handleIncomingFiles(fileList) {
        const allowed = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif', 'image/webp'];
        const existingVisible = $('#existingImagesGrid .dish-preview-item:visible').length;
        let lastErr = '';

        for (const file of Array.from(fileList)) {
          if (existingVisible + selectedNewFiles.length >= 6) {
            lastErr = 'Maximum 6 images allowed per dish.';
            break;
          }
          if (!allowed.includes(file.type)) {
            lastErr = 'Only JPG, PNG, GIF, and WebP images are allowed.';
            continue;
          }
          if (file.size > 3 * 1024 * 1024) {
            lastErr = `Image "${file.name}" exceeds the 3MB size limit.`;
            continue;
          }
          selectedNewFiles.push({
            file: file,
            previewUrl: URL.createObjectURL(file)
          });
        }

        $('#product_images-error-container').text(lastErr);
        ensurePrimarySelected();
        renderNewPreviews();
        updatePhotoCountBadge();
        updateLivePreview();
      }

      function renderNewPreviews() {
        if (!newGrid) return;
        newGrid.innerHTML = '';
        $('#default_image_index').val(defaultNewIndex !== null ? defaultNewIndex : '');

        selectedNewFiles.forEach((item, idx) => {
          const isPrimary = defaultNewIndex === idx;
          const card = document.createElement('div');
          card.className = 'dish-preview-item' + (isPrimary ? ' is-primary' : '');
          const safeName = escapeHtml(item.file.name);
          const sizeLabel = formatBytes(item.file.size);
          card.innerHTML = `
            <span class="dish-primary-ribbon"><i class="ri-star-fill"></i> Primary</span>
            <img src="${item.previewUrl}" class="dish-preview-thumb" alt="${safeName}">
            <div class="dish-preview-meta" title="${safeName}">${safeName} (${sizeLabel})</div>
            <div class="dish-preview-actions">
              <button type="button" class="btn btn-xs btn-primary-pick ${isPrimary ? 'btn-dark text-white' : 'btn-outline-secondary'} js-new-primary" data-idx="${idx}">
                ${isPrimary ? 'Primary' : 'Set Primary'}
              </button>
              <button type="button" class="btn btn-xs btn-outline-danger btn-remove-pick js-new-remove" data-idx="${idx}" title="Remove photo">
                <i class="ri-delete-bin-line"></i>
              </button>
            </div>
          `;
          newGrid.appendChild(card);
        });
      }

      $(document).on('click', '.js-new-primary', function () {
        const idx = parseInt($(this).attr('data-idx'), 10);
        defaultNewIndex = idx;
        $('#existing_default_image_id').val('');
        $('#existingImagesGrid .dish-preview-item').removeClass('is-primary');
        $('#existingImagesGrid .js-set-existing-primary').removeClass('btn-dark text-white').addClass('btn-outline-secondary').text('Set Primary');
        renderNewPreviews();
        updateLivePreview();
      });

      $(document).on('click', '.js-new-remove', function () {
        const idx = parseInt($(this).attr('data-idx'), 10);
        if (selectedNewFiles[idx]) {
          URL.revokeObjectURL(selectedNewFiles[idx].previewUrl);
          selectedNewFiles.splice(idx, 1);
        }
        if (defaultNewIndex === idx) {
          defaultNewIndex = null;
        } else if (defaultNewIndex !== null && defaultNewIndex > idx) {
          defaultNewIndex -= 1;
        }
        ensurePrimarySelected();
        renderNewPreviews();
        updatePhotoCountBadge();
        updateLivePreview();
      });

      $(document).on('click', '.js-set-existing-primary', function () {
        const id = $(this).attr('data-id');
        $('#existing_default_image_id').val(id);
        defaultNewIndex = null;
        $('#existingImagesGrid .dish-preview-item').removeClass('is-primary');
        $('#existingImagesGrid .js-set-existing-primary').removeClass('btn-dark text-white').addClass('btn-outline-secondary').text('Set Primary');

        const $card = $(this).closest('.dish-preview-item');
        $card.addClass('is-primary');
        $(this).removeClass('btn-outline-secondary').addClass('btn-dark text-white').text('Primary');
        renderNewPreviews();
        updateLivePreview();
      });

      $(document).on('click', '.js-remove-existing-img', function () {
        const id = $(this).attr('data-id');
        removedExistingIds.add(id);
        if ($('#existing_default_image_id').val() === id) {
          $('#existing_default_image_id').val('');
        }
        const $card = $(this).closest('.dish-preview-item');
        $card.removeClass('is-primary').hide();

        const $hidden = $('#removeImagesHiddenInputs');
        $hidden.empty();
        removedExistingIds.forEach(function (remId) {
          $hidden.append(`<input type="hidden" name="remove_image_ids[]" value="${remId}">`);
        });

        ensurePrimarySelected();
        renderNewPreviews();
        updatePhotoCountBadge();
        updateLivePreview();
      });

      // Custom validation rule: Sale Price <= Regular Price
      $.validator.addMethod('lteRegularPrice', function (value) {
        if (value === '' || value === null) return true;
        const reg = parseFloat($('#regular_price').val());
        const sale = parseFloat(value);
        if (isNaN(reg) || isNaN(sale)) return true;
        return sale <= reg;
      }, 'Sale Price cannot exceed Regular Price.');

      function resetFormForNextDish() {
        selectedNewFiles.forEach((item) => URL.revokeObjectURL(item.previewUrl));
        selectedNewFiles = [];
        defaultNewIndex = null;
        removedExistingIds.clear();
        skuManuallyEdited = false;

        const formEl = document.getElementById('dishProductForm');
        formEl.reset();
        $('#stock').val('100');
        $('#max_selling_quantity').val('0');
        $('#status').val('1');
        $('#is_popular_switch').prop('checked', true);
        $('#is_popular').val('1');
        $('#default_image_index').val('');
        $('#existing_default_image_id').val('');
        $('#removeImagesHiddenInputs').empty();
        $('.is-valid, .is-invalid').removeClass('is-valid is-invalid');
        $('div.error').empty();

        ['product_name', 'subtitle', 'product_desc', 'product_details'].forEach(function (id) {
          const el = document.getElementById(id);
          if (el) updateCounter(el);
        });

        renderNewPreviews();
        updatePhotoCountBadge();
        syncVisibilityIndicators();
        updateLivePreview();
        window.scrollTo({ top: 0, behavior: 'smooth' });
        $('#product_name').trigger('focus');
      }

      function setSubmittingState(isSubmitting) {
        const $submitBtns = $('.js-submit-dish-btn');
        const $anotherBtns = $('.js-save-and-another');
        $submitBtns.prop('disabled', isSubmitting);
        $anotherBtns.prop('disabled', isSubmitting);

        if (isSubmitting) {
          $submitBtns.find('span').text(isEdit ? 'Updating...' : 'Publishing...');
        } else {
          $submitBtns.find('span').text(isEdit ? 'Update Dish' : 'Publish Dish');
        }
      }

      $(document).on('click', '.js-save-and-another', function () {
        stayOnPageAfterSave = true;
        $('#dishProductForm').trigger('submit');
      });

      $('.js-submit-dish-btn').on('click', function () {
        stayOnPageAfterSave = false;
      });

      $('#dishProductForm').validate({
        rules: {
          product_name: { required: true, minlength: 2, maxlength: 100 },
          SKU: { required: true, maxlength: 100 },
          regular_price: { required: function () { return !$('#has_plate_options_switch').is(':checked'); }, number: true, min: 0 },
          sale_price: { number: true, min: 0, lteRegularPrice: true },
          half_plate_price: { required: function () { return $('#has_plate_options_switch').is(':checked'); }, number: true, min: 0 },
          full_plate_price: { required: function () { return $('#has_plate_options_switch').is(':checked'); }, number: true, min: 0 },
          stock: { required: true, digits: true, min: 0 },
          status: { required: true }
        },
        errorElement: 'div',
        errorPlacement: function (error, element) {
          const container = $(`#${element.attr('id')}-error-container`);
          if (container.length) {
            error.appendTo(container);
          } else {
            error.insertAfter(element);
          }
        },
        highlight: function (element) {
          $(element).addClass('is-invalid').removeClass('is-valid');
        },
        unhighlight: function (element) {
          $(element).removeClass('is-invalid').addClass('is-valid');
        },
        submitHandler: function (form) {
          const existingCount = $('#existingImagesGrid .dish-preview-item:visible').length;
          if (existingCount + selectedNewFiles.length === 0) {
            $('#product_images-error-container').text('Please upload at least one dish image.');
            document.getElementById('dishImageDropZone')?.scrollIntoView({ behavior: 'smooth', block: 'center' });
            stayOnPageAfterSave = false;
            return false;
          }

          const url = formID
            ? `{{ route('admin.products.update', ':id') }}`.replace(':id', formID)
            : `{{ route('admin.products.store') }}`;

          const formData = new FormData(form);
          selectedNewFiles.forEach((item) => {
            formData.append('product_images[]', item.file);
          });

          setSubmittingState(true);
          $('#dishUploadProgressBar').css('width', '0%');
          $('#dishUploadProgressText').text('0%');
          $('#dishUploadProgressStatus').text('Uploading dish & optimizing WebP images...');
          $('#dishUploadProgressWrap').show();

          $.ajax({
            type: 'POST',
            url: url,
            data: formData,
            contentType: false,
            processData: false,
            global: false,
            xhr: function () {
              const xhr = new window.XMLHttpRequest();
              xhr.upload.addEventListener('progress', function (evt) {
                if (evt.lengthComputable) {
                  const pct = Math.round((evt.loaded / evt.total) * 100);
                  $('#dishUploadProgressBar').css('width', pct + '%');
                  $('#dishUploadProgressText').text(pct + '%');
                  if (pct === 100) {
                    $('#dishUploadProgressStatus').text('Processing & saving dish to menu...');
                  }
                }
              }, false);
              return xhr;
            },
            success: function (response) {
              if (response.success) {
                swalNotify('Success!', response.message, 'success');
                if (stayOnPageAfterSave && !isEdit) {
                  setSubmittingState(false);
                  $('#dishUploadProgressWrap').hide();
                  stayOnPageAfterSave = false;
                  resetFormForNextDish();
                } else {
                  setTimeout(function () {
                    window.location.href = listUrl;
                  }, 700);
                }
              } else {
                setSubmittingState(false);
                $('#dishUploadProgressWrap').hide();
                stayOnPageAfterSave = false;
                swalNotify('Oops!', response.message, 'error');
              }
            },
            error: function (xhr) {
              setSubmittingState(false);
              $('#dishUploadProgressWrap').hide();
              stayOnPageAfterSave = false;

              const errors = xhr.responseJSON?.errors;
              if (errors && typeof errors === 'object') {
                $('div.error').empty();
                let firstFieldEl = null;
                let firstErr = '';

                Object.keys(errors).forEach(function (key) {
                  const msg = errors[key]?.[0] || '';
                  if (!firstErr && msg) firstErr = msg;
                  const normalizedKey = key.startsWith('product_images') ? 'product_images' : key;
                  const $container = $(`#${normalizedKey}-error-container`);
                  if ($container.length) {
                    $container.text(msg);
                  }
                  const $input = $(`#${normalizedKey}`);
                  if ($input.length) {
                    $input.addClass('is-invalid').removeClass('is-valid');
                    if (!firstFieldEl) firstFieldEl = $input[0];
                  } else if (normalizedKey === 'product_images' && !firstFieldEl) {
                    firstFieldEl = document.getElementById('dishImageDropZone');
                  }
                });

                if (firstFieldEl) {
                  firstFieldEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
                if (firstErr) {
                  swalNotify('Validation Error', firstErr, 'error');
                  return;
                }
              }

              const fallbackMsg = xhr.responseJSON?.message || 'Validation failed. Please check fields and try again.';
              swalNotify('Error!', fallbackMsg, 'error');
            }
          });
        }
      });

      // Initialize UI state on page load
      ensurePrimarySelected();
      updatePhotoCountBadge();
      syncVisibilityIndicators();
      updateLivePreview();
    })();
  </script>
@endsection
