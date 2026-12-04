<div>
  <style>
    /* ==========================================================================
       SEARCH MODAL — THEME-BASED CENTERED MODAL DESIGN (NO OUTER SCROLL)
       ========================================================================== */
    #searchModal,
    div#searchModal {
      z-index: 10560 !important;
      overflow: hidden !important;
      overflow-y: hidden !important;
      overflow-x: hidden !important;
      overscroll-behavior: none !important;
    }

    #searchModal .modal-dialog {
      max-width: 620px !important;
      margin: 1.25rem auto !important;
      min-height: calc(100% - 2.5rem) !important;
      height: auto !important;
      max-height: calc(100vh - 2.5rem) !important;
      display: flex !important;
      flex-direction: column !important;
      justify-content: center !important;
      align-items: center !important;
      padding: 0 12px !important;
    }

    #searchModal .modal-content {
      width: 100% !important;
      border-radius: 22px !important;
      border: 1px solid rgba(236, 97, 0, 0.18) !important;
      box-shadow: 0 28px 60px -16px rgba(35, 20, 13, 0.3) !important;
      overflow: hidden !important;
      background: #ffffff !important;
      max-height: calc(100vh - 2.5rem) !important;
      display: flex !important;
      flex-direction: column !important;
      position: relative !important;
    }

    #searchModal .modal-content::before {
      content: "" !important;
      position: absolute !important;
      top: 0 !important;
      left: 0 !important;
      right: 0 !important;
      height: 4px !important;
      background: linear-gradient(90deg, var(--primary-glow, #f99603) 0%, var(--primary, #ec6100) 55%, var(--accent, #cc2823) 100%) !important;
      z-index: 5 !important;
      pointer-events: none !important;
    }

    /* Matching Theme Modal Header */
    #searchModal .search-modal-header {
      padding: 18px 24px !important;
      background: linear-gradient(135deg, #fff8ef 0%, #ffebd6 100%) !important;
      border-bottom: 1px solid rgba(236, 97, 0, 0.16) !important;
      display: flex !important;
      align-items: center !important;
      justify-content: space-between !important;
      gap: 12px !important;
      flex-shrink: 0 !important;
    }

    #searchModal .search-modal-header-icon {
      width: 40px !important;
      height: 40px !important;
      border-radius: 50% !important;
      background: linear-gradient(135deg, var(--primary-glow, #f99603) 0%, var(--primary, #ec6100) 50%, var(--accent, #cc2823) 100%) !important;
      color: #ffffff !important;
      display: inline-flex !important;
      align-items: center !important;
      justify-content: center !important;
      flex-shrink: 0 !important;
      box-shadow: 0 6px 14px -4px rgba(236, 97, 0, 0.42) !important;
    }

    #searchModal .search-modal-header-icon .material-symbols-outlined {
      font-size: 20px !important;
      line-height: 1 !important;
      color: #ffffff !important;
    }

    #searchModal .search-modal-title {
      color: #23140d !important;
      font-size: 17px !important;
      font-weight: 800 !important;
      margin: 0 !important;
      line-height: 1.25 !important;
      letter-spacing: -0.015em !important;
    }

    #searchModal .search-modal-subtitle {
      color: #6b4e3d !important;
      font-size: 12.5px !important;
      font-weight: 500 !important;
      margin: 2px 0 0 0 !important;
    }

    #searchModal .btn-close-modal {
      position: static !important;
      background: #ffffff !important;
      border: 1px solid rgba(236, 97, 0, 0.22) !important;
      border-radius: 50% !important;
      width: 34px !important;
      height: 34px !important;
      display: inline-flex !important;
      align-items: center !important;
      justify-content: center !important;
      color: #5b4031 !important;
      cursor: pointer !important;
      transition: all 0.22s ease !important;
      flex-shrink: 0 !important;
      padding: 0 !important;
    }

    #searchModal .btn-close-modal:hover {
      background: linear-gradient(135deg, var(--primary-glow, #f99603) 0%, var(--primary, #ec6100) 55%, var(--accent, #cc2823) 100%) !important;
      color: #ffffff !important;
      border-color: transparent !important;
      transform: rotate(90deg) !important;
    }

    #searchModal .btn-close-modal .material-symbols-outlined {
      font-size: 18px !important;
      line-height: 1 !important;
    }

    #searchModal .modal-body {
      padding: 0 !important;
      max-height: none !important;
      overflow: hidden !important;
      overflow-y: hidden !important;
      overflow-x: hidden !important;
      display: flex !important;
      flex-direction: column !important;
      flex: 1 1 auto !important;
      background: #ffffff !important;
    }

    /* Searchable Input Bar */
    #searchModal .searchable-input-bar {
      padding: 16px 20px !important;
      background: #fffcf8 !important;
      border-bottom: 1px solid rgba(236, 97, 0, 0.12) !important;
      flex-shrink: 0 !important;
    }

    #searchModal .searchable-input-wrapper {
      position: relative !important;
      padding: 10px 14px !important;
      border: 1.5px solid #edd9c8 !important;
      border-radius: 9999px !important;
      display: flex !important;
      align-items: center !important;
      gap: 10px !important;
      background: #ffffff !important;
      transition: border-color 0.22s ease, box-shadow 0.22s ease !important;
    }

    #searchModal .searchable-input-wrapper:focus-within {
      border-color: var(--primary, #ec6100) !important;
      box-shadow: 0 0 0 4px rgba(236, 97, 0, 0.12) !important;
    }

    #searchModal .search-main-icon {
      position: static !important;
      transform: none !important;
      font-size: 22px !important;
      color: var(--primary, #ec6100) !important;
      line-height: 1 !important;
      flex-shrink: 0 !important;
    }

    #searchModal .searchcontent {
      border: none !important;
      box-shadow: none !important;
      font-size: 15.5px !important;
      font-weight: 500 !important;
      width: 100% !important;
      outline: none !important;
      background: transparent !important;
      color: #23140d !important;
      padding: 0 !important;
    }

    #searchModal .searchcontent::placeholder {
      color: #9a7d6b !important;
      font-weight: 400 !important;
      font-size: 14.5px !important;
    }

    #searchModal .clear-search-btn {
      background: #fff1df !important;
      border: 1px solid rgba(236, 97, 0, 0.2) !important;
      border-radius: 50% !important;
      width: 28px !important;
      height: 28px !important;
      display: inline-flex !important;
      align-items: center !important;
      justify-content: center !important;
      color: #c2410c !important;
      cursor: pointer !important;
      transition: all 0.2s ease !important;
      flex-shrink: 0 !important;
      padding: 0 !important;
    }

    #searchModal .clear-search-btn:hover {
      background: var(--primary, #ec6100) !important;
      border-color: transparent !important;
      color: #ffffff !important;
    }

    /* Searchable Dropdown Menu Container */
    #searchModal .searchable-dropdown-menu {
      max-height: min(50vh, calc(100vh - 15rem)) !important;
      overflow-y: auto !important;
      overflow-x: hidden !important;
      padding: 10px 16px 14px !important;
      background: #ffffff !important;
    }

    #searchModal .dropdown-section-header {
      padding: 6px 6px 10px 6px !important;
      display: flex !important;
      align-items: center !important;
      justify-content: space-between !important;
      font-size: 12px !important;
      font-weight: 700 !important;
      color: #7c5c49 !important;
      text-transform: uppercase !important;
      letter-spacing: 0.5px !important;
    }

    #searchModal .dropdown-section-header .header-label {
      display: inline-flex !important;
      align-items: center !important;
      gap: 6px !important;
    }

    #searchModal .dropdown-section-header .material-symbols-outlined {
      font-size: 16px !important;
      color: var(--primary, #ec6100) !important;
    }

    /* Searchable Dropdown Items */
    #searchModal .searchable-dropdown-list {
      list-style: none !important;
      padding: 0 !important;
      margin: 0 !important;
      display: flex !important;
      flex-direction: column !important;
      gap: 8px !important;
    }

    #searchModal .searchable-dropdown-item {
      border-radius: 14px !important;
      border: 1px solid rgba(236, 97, 0, 0.14) !important;
      background: #ffffff !important;
      transition: all 0.2s ease !important;
      overflow: hidden !important;
    }

    #searchModal .searchable-dropdown-item:hover {
      background: #fff9f2 !important;
      border-color: var(--primary, #ec6100) !important;
      transform: translateY(-1px) !important;
      box-shadow: 0 8px 18px -8px rgba(236, 97, 0, 0.26) !important;
    }

    #searchModal .searchable-dropdown-link {
      display: flex !important;
      align-items: center !important;
      padding: 10px 12px !important;
      text-decoration: none !important;
      color: inherit !important;
      gap: 12px !important;
      width: 100% !important;
    }

    /* Image Box in Dropdown */
    #searchModal .searchable-med-image {
      width: 54px !important;
      height: 54px !important;
      flex-shrink: 0 !important;
      border-radius: 12px !important;
      overflow: hidden !important;
      border: 1px solid rgba(236, 97, 0, 0.14) !important;
      background: #fff9f2 !important;
      display: flex !important;
      align-items: center !important;
      justify-content: center !important;
      padding: 4px !important;
    }

    #searchModal .searchable-med-image img {
      width: 100% !important;
      height: 100% !important;
      object-fit: contain !important;
      border-radius: 8px !important;
    }

    /* Item Info in Dropdown */
    #searchModal .searchable-med-info {
      flex: 1 !important;
      min-width: 0 !important;
    }

    #searchModal .searchable-med-name {
      font-size: 14.5px !important;
      color: #23140d !important;
      font-weight: 700 !important;
      margin-bottom: 4px !important;
      line-height: 1.3 !important;
      white-space: nowrap !important;
      overflow: hidden !important;
      text-overflow: ellipsis !important;
      transition: color 0.2s ease !important;
    }

    #searchModal .searchable-dropdown-item:hover .searchable-med-name {
      color: var(--primary, #ec6100) !important;
    }

    #searchModal .searchable-med-meta {
      display: flex !important;
      align-items: center !important;
      flex-wrap: wrap !important;
      gap: 6px !important;
    }

    #searchModal .searchable-category-badge {
      font-size: 11px !important;
      font-weight: 700 !important;
      padding: 3px 9px !important;
      border-radius: 9999px !important;
      background: #fff3e4 !important;
      color: #c2410c !important;
      border: 1px solid rgba(236, 97, 0, 0.22) !important;
      display: inline-flex !important;
      align-items: center !important;
      gap: 4px !important;
      text-transform: capitalize !important;
    }

    #searchModal .searchable-category-badge .material-symbols-outlined {
      font-size: 13px !important;
    }

    #searchModal .searchable-price-badge {
      font-size: 11.5px !important;
      font-weight: 700 !important;
      padding: 3px 9px !important;
      border-radius: 9999px !important;
      background: rgba(204, 40, 35, 0.09) !important;
      color: var(--accent, #cc2823) !important;
      border: 1px solid rgba(204, 40, 35, 0.2) !important;
    }

    #searchModal .dropdown-item-arrow {
      color: #c2b0a3 !important;
      font-size: 18px !important;
      transition: all 0.2s ease !important;
      flex-shrink: 0 !important;
    }

    #searchModal .searchable-dropdown-item:hover .dropdown-item-arrow {
      color: var(--primary, #ec6100) !important;
      transform: translateX(3px) !important;
    }

    /* History Items in Dropdown */
    #searchModal .history-dropdown-item {
      display: flex !important;
      align-items: center !important;
      justify-content: space-between !important;
      background: #fffaf4 !important;
      border: 1px solid rgba(236, 97, 0, 0.14) !important;
      border-radius: 12px !important;
      padding: 9px 12px !important;
      transition: all 0.2s ease !important;
      margin-bottom: 8px !important;
    }

    #searchModal .history-dropdown-item:last-child {
      margin-bottom: 0 !important;
    }

    #searchModal .history-dropdown-item:hover {
      background: #fff4e4 !important;
      border-color: var(--primary, #ec6100) !important;
      box-shadow: 0 4px 12px -6px rgba(236, 97, 0, 0.25) !important;
    }

    #searchModal .history-dropdown-link {
      text-decoration: none !important;
      color: inherit !important;
      min-width: 0 !important;
    }

    #searchModal .history-dropdown-link .text-warning {
      color: var(--primary, #ec6100) !important;
    }

    #searchModal .history-dropdown-link:hover .history-med-name {
      color: var(--primary, #ec6100) !important;
    }

    #searchModal .history-med-name {
      font-size: 14px !important;
      font-weight: 600 !important;
      color: #23140d !important;
      white-space: nowrap !important;
      overflow: hidden !important;
      text-overflow: ellipsis !important;
    }

    #searchModal .history-delete-btn {
      background: transparent !important;
      border: none !important;
      color: #8c6d5c !important;
      cursor: pointer !important;
      padding: 3px !important;
      display: inline-flex !important;
      align-items: center !important;
      justify-content: center !important;
      border-radius: 50% !important;
      width: 24px !important;
      height: 24px !important;
      transition: all 0.2s ease !important;
      flex-shrink: 0 !important;
    }

    #searchModal .history-delete-btn:hover {
      color: var(--accent, #cc2823) !important;
      background: #fff1f2 !important;
    }

    #searchModal .history-delete-btn .material-symbols-outlined {
      font-size: 15px !important;
    }

    #searchModal .btn-clear-history {
      background: #fff5ea !important;
      border: 1px solid rgba(236, 97, 0, 0.18) !important;
      color: #7c5c49 !important;
      font-size: 11.5px !important;
      font-weight: 600 !important;
      cursor: pointer !important;
      padding: 4px 10px !important;
      display: inline-flex !important;
      align-items: center !important;
      gap: 4px !important;
      transition: all 0.2s ease !important;
      border-radius: 9999px !important;
    }

    #searchModal .btn-clear-history:hover {
      color: var(--accent, #cc2823) !important;
      background: #fff1f2 !important;
      border-color: rgba(204, 40, 35, 0.28) !important;
    }

    #searchModal .btn-clear-history .material-symbols-outlined {
      font-size: 14px !important;
    }

    /* No Results State in Dropdown */
    #searchModal .dropdown-no-results {
      padding: 30px 20px !important;
      text-align: center !important;
    }

    #searchModal .no-results-icon-wrap {
      width: 52px !important;
      height: 52px !important;
      border-radius: 50% !important;
      background: #fff1df !important;
      border: 1px solid rgba(236, 97, 0, 0.22) !important;
      color: var(--primary, #ec6100) !important;
      display: inline-flex !important;
      align-items: center !important;
      justify-content: center !important;
      margin-bottom: 10px !important;
    }

    #searchModal .no-results-icon-wrap .material-symbols-outlined {
      font-size: 24px !important;
    }

    #searchModal .no-results-text {
      font-size: 15px !important;
      font-weight: 700 !important;
      color: #23140d !important;
      margin-bottom: 4px !important;
    }

    #searchModal .no-results-subtext {
      font-size: 13px !important;
      color: #6b4e3d !important;
      margin-bottom: 0 !important;
    }

    /* Custom Theme Scrollbar */
    #searchModal .searchable-dropdown-menu::-webkit-scrollbar {
      width: 6px !important;
    }

    #searchModal .searchable-dropdown-menu::-webkit-scrollbar-track {
      background: transparent !important;
    }

    #searchModal .searchable-dropdown-menu::-webkit-scrollbar-thumb {
      background: rgba(236, 97, 0, 0.25) !important;
      border-radius: 10px !important;
    }

    #searchModal .searchable-dropdown-menu::-webkit-scrollbar-thumb:hover {
      background: rgba(236, 97, 0, 0.45) !important;
    }

    @media (max-width: 576px) {
      #searchModal .modal-dialog {
        margin: 0.75rem auto !important;
        min-height: calc(100% - 1.5rem) !important;
        max-width: 96% !important;
        max-height: calc(100vh - 1.5rem) !important;
        padding: 0 6px !important;
      }

      #searchModal .modal-content {
        border-radius: 18px !important;
        max-height: calc(100vh - 1.5rem) !important;
      }

      #searchModal .search-modal-header {
        padding: 14px 16px !important;
      }

      #searchModal .searchable-input-bar {
        padding: 12px 14px !important;
      }

      #searchModal .searchable-dropdown-menu {
        max-height: calc(100vh - 13rem) !important;
        padding: 8px 12px 12px !important;
      }

      #searchModal .history-dropdown-item {
        padding: 8px 10px !important;
      }
    }
  </style>

  <div class="modal fade" id="searchModal" tabindex="-1" aria-labelledby="searchModalLabel" aria-hidden="true" wire:ignore.self>
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header search-modal-header" wire:ignore>
          <div class="d-flex align-items-center gap-3">
            <div class="search-modal-header-icon">
              <span class="material-symbols-outlined">search</span>
            </div>
            <div>
              <h5 class="modal-title search-modal-title" id="searchModalLabel">Search Menu</h5>
              <p class="search-modal-subtitle">Find your favorite items quickly by name or category</p>
            </div>
          </div>
          <button type="button" class="btn-close-modal" data-bs-dismiss="modal" aria-label="Close" title="Close">
            <span class="material-symbols-outlined">close</span>
          </button>
        </div>

        <div class="modal-body">
          <form class="allForm m-0" wire:submit.prevent>
            <!-- Searchable Input Bar -->
            <div class="searchable-input-bar">
              <div class="searchable-input-wrapper">
                <span class="material-symbols-outlined search-main-icon">search</span>
                <input name="search" type="text" class="searchcontent" id="mainSearchInput"
                  placeholder="Search medicine by name or category..."
                  wire:model.live.debounce.250ms="search_products"
                  autocomplete="off">

                <!--[if BLOCK]><![endif]--><?php if(!empty($search_products)): ?>
                  <button type="button" class="clear-search-btn" wire:click="clearSearch" title="Clear input">
                    <span class="material-symbols-outlined" style="font-size: 15px;">close</span>
                  </button>
                <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
              </div>
            </div>

            <!-- Searchable Dropdown Menu -->
            <div class="searchable-dropdown-menu">
              <!-- When Search Query is Active -->
              <!--[if BLOCK]><![endif]--><?php if(!empty($search_products)): ?>
                <!--[if BLOCK]><![endif]--><?php if($variants->isNotEmpty()): ?>
                  <div class="dropdown-section-header">
                    <span class="header-label">
                      <span class="material-symbols-outlined">medication</span>
                      <span>Medicines Found (<?php echo e($variants->count()); ?>)</span>
                    </span>
                    <span class="text-muted" style="font-size: 11px; text-transform: none;">Click to view details</span>
                  </div>
                  <ul class="searchable-dropdown-list">
                    <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $variants; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $variant): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                      <li class="searchable-dropdown-item">
                        <!-- Clickable Dropdown Link wrapping Medicine Image, Name, and Category -->
                        <a href="<?php echo e($this->generateSearchUrl($variant)); ?>" class="searchable-dropdown-link"
                          onclick="saveMedicineToLocal({ sku: '<?php echo e(addslashes($variant->sku)); ?>', name: '<?php echo e(addslashes($variant->name ?? $variant->product_name)); ?>', category: '<?php echo e(addslashes($variant->category_name)); ?>', url: '<?php echo e(addslashes($variant->url ?? $this->generateSearchUrl($variant))); ?>' });">
                          <!-- Medicine Image Thumbnail -->
                          <figure class="searchable-med-image mb-0">
                            <img src="<?php echo e(get_default_variant_image($variant)); ?>"
                              alt="<?php echo e($variant->name ?? 'Medicine Image'); ?>"
                              title="<?php echo e($variant->name ?? 'Medicine'); ?>"
                              onerror="this.src='<?php echo e(asset('public/frontend/assets/img/home/search.png')); ?>'" />
                          </figure>

                          <!-- Medicine Name and Category -->
                          <div class="searchable-med-info">
                            <h5 class="searchable-med-name mb-1">
                              <?php echo e($variant->name ?? $variant->product_name); ?>

                            </h5>
                            <div class="searchable-med-meta">
                              <span class="searchable-category-badge">
                                <span class="material-symbols-outlined">category</span>
                                <?php echo e($variant->category_name); ?>

                              </span>
                              <!--[if BLOCK]><![endif]--><?php if(!empty($variant->sale_price)): ?>
                                <span class="searchable-price-badge">₹<?php echo e(number_format($variant->sale_price, 2)); ?></span>
                              <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                            </div>
                          </div>

                          <!-- Navigation Arrow -->
                          <span class="material-symbols-outlined dropdown-item-arrow">arrow_forward</span>
                        </a>
                      </li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                  </ul>
                <?php else: ?>
                  <!-- No Results Dropdown State -->
                  <div class="dropdown-no-results">
                    <div class="no-results-icon-wrap">
                      <span class="material-symbols-outlined">search_off</span>
                    </div>
                    <h6 class="no-results-text">No medicines found</h6>
                    <p class="no-results-subtext">No matches found for "<strong><?php echo e($search_products); ?></strong>".</p>
                  </div>
                <?php endif; ?><!--[if ENDBLOCK]><![endif]-->

              <!-- When Input is Empty: Show Recent Search History Dropdown -->
              <?php elseif(!empty($searchHistory) && count($searchHistory) > 0): ?>
                <div class="dropdown-section-header">
                  <span class="header-label">
                    <span class="material-symbols-outlined">history</span>
                    <span>Recent Searches</span>
                  </span>
                  <button type="button" class="btn-clear-history" wire:click="clearSearchHistory" title="Clear all history">
                    <span class="material-symbols-outlined">delete_sweep</span>
                    <span>Clear History</span>
                  </button>
                </div>
                <div class="history-dropdown-list">
                  <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $searchHistory; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="history-dropdown-item">
                      <!-- Clickable area => goes to details page -->
                      <a href="<?php echo e($item['url'] ?? (!empty($item['sku']) ? route('product.show', ['variant' => $item['sku']]) : '#')); ?>"
                        class="history-dropdown-link flex-grow-1 d-flex align-items-center justify-content-between"
                        onclick="saveMedicineToLocal({ sku: '<?php echo e(addslashes($item['sku'] ?? '')); ?>', name: '<?php echo e(addslashes($item['name'] ?? '')); ?>', category: '<?php echo e(addslashes($item['category'] ?? '')); ?>', url: '<?php echo e(addslashes($item['url'] ?? '')); ?>' });">
                        <div class="d-flex align-items-center gap-2 overflow-hidden">
                          <span class="material-symbols-outlined text-warning" style="font-size: 17px;">history</span>
                          <span class="history-med-name"><?php echo e($item['name']); ?></span>
                        </div>
                        <span class="searchable-category-badge flex-shrink-0 ms-2">
                          <span class="material-symbols-outlined">category</span>
                          <?php echo e($item['category'] ?? 'General Medicine'); ?>

                        </span>
                      </a>
                      <!-- Delete single item from history -->
                      <button type="button" class="history-delete-btn ms-2"
                        wire:click.stop="removeSearchHistory('<?php echo e(addslashes($item['sku'] ?: $item['name'])); ?>')"
                        title="Remove from history">
                        <span class="material-symbols-outlined">close</span>
                      </button>
                    </div>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                </div>
              <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
            </div>

          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<?php $__env->startPush('component-scripts'); ?>
  <script>
    const LOCAL_MED_HISTORY_KEY = 'fortier_medicine_search_history_items';

    function getLocalMedicineHistory() {
      try {
        const stored = localStorage.getItem(LOCAL_MED_HISTORY_KEY);
        return stored ? JSON.parse(stored) : [];
      } catch (e) {
        return [];
      }
    }

    function saveMedicineToLocal(item) {
      if (!item || !item.name) return;
      try {
        let history = getLocalMedicineHistory();
        const itemSku = (item.sku || '').toLowerCase().trim();
        const itemName = (item.name || '').toLowerCase().trim();
        history = history.filter(h => {
          const hSku = (h.sku || '').toLowerCase().trim();
          const hName = (h.name || '').toLowerCase().trim();
          return (itemSku ? hSku !== itemSku : true) && hName !== itemName;
        });
        history.unshift({
          sku: item.sku || '',
          name: item.name || '',
          category: item.category || 'General Medicine',
          url: item.url || ''
        });
        if (history.length > 8) history = history.slice(0, 8);
        localStorage.setItem(LOCAL_MED_HISTORY_KEY, JSON.stringify(history));
      } catch (e) {}
    }

    function removeMedicineFromLocal(identifier) {
      try {
        const id = (identifier || '').toLowerCase().trim();
        let history = getLocalMedicineHistory();
        history = history.filter(h => {
          const hSku = (h.sku || '').toLowerCase().trim();
          const hName = (h.name || '').toLowerCase().trim();
          return hSku !== id && hName !== id;
        });
        localStorage.setItem(LOCAL_MED_HISTORY_KEY, JSON.stringify(history));
      } catch (e) {}
    }

    function clearLocalMedicineHistory() {
      try {
        localStorage.removeItem(LOCAL_MED_HISTORY_KEY);
      } catch (e) {}
    }

    document.addEventListener('livewire:initialized', () => {
      const searchModal = document.getElementById('searchModal');
      const searchInput = searchModal ? searchModal.querySelector('.searchcontent') : null;

      // Sync local history with Livewire on load
      const localHistory = getLocalMedicineHistory();
      if (localHistory && localHistory.length > 0) {
        Livewire.dispatch('sync-local-medicine-history', { localHistory: localHistory });
      }

      if (searchModal) {
        searchModal.addEventListener('shown.bs.modal', () => {
          if (searchInput) searchInput.focus();
        });

        searchModal.addEventListener('hidden.bs.modal', () => {
          Livewire.dispatch('clearSearch');
        });
      }

      if (searchInput) {
        searchInput.addEventListener('keydown', (event) => {
          if (event.key === 'Enter') {
            event.preventDefault();
            const firstResult = searchModal.querySelector('.searchable-dropdown-item a.searchable-dropdown-link');
            if (firstResult && firstResult.href) {
              firstResult.click();
            }
          }
        });
      }

      // Listen for Livewire events
      Livewire.on('save-local-medicine-history', (event) => {
        const item = event.item || (Array.isArray(event) && event[0] ? event[0].item : null);
        if (item) saveMedicineToLocal(item);
      });

      Livewire.on('remove-local-medicine-history', (event) => {
        const identifier = event.identifier || (Array.isArray(event) && event[0] ? event[0].identifier : null);
        if (identifier) removeMedicineFromLocal(identifier);
      });

      Livewire.on('clear-local-medicine-history', () => {
        clearLocalMedicineHistory();
      });
    });
  </script>
<?php $__env->stopPush(); ?>
<?php /**PATH C:\xampp\htdocs\foodtruck\resources\views/livewire/frontend-search.blade.php ENDPATH**/ ?>