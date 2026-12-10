 <!-- end page title -->
 @props(['filter' => true])
 <div class="row">
   <div class="col-xl-12 col-lg-12">
     <div class="card border-0 dashboard-quicklinks">
       <div class="d-flex card-header justify-content-between align-items-center border-0 pb-0">
         <h4 class="header-title">Customer Overview</h4>
         @if ($filter)
           <div class="d-flex align-items-center ms-1">
             <label class="nowrap me-2">Date Range:</label>

             <div class="input-group input-group-text font-14 bg-white" id="customerOverviewDatePicker" wire:ignore>
               <i class="mdi mdi-calendar-range font-14 d-flex me-2"></i>
               <span></span>
             </div>

             <!-- Refresh Button -->
             <button type="button" class="btn btn-sm btn-outline-secondary dashboard-refresh-btn ms-2"
               id="refreshDashboard" title="Refresh Customer Overview" aria-label="Refresh Customer Overview">
               <svg class="dashboard-refresh-icon" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                 <path d="M21 12a9 9 0 0 0-9-9 9.75 9.75 0 0 0-6.74 2.74L3 8" />
                 <path d="M3 3v5h5" />
                 <path d="M3 12a9 9 0 0 0 9 9 9.75 9.75 0 0 0 6.74-2.74L21 16" />
                 <path d="M16 16h5v5" />
               </svg>
             </button>

           </div>
         @endif
       </div>
       <div class="card-body pt-1">
         <div class="row">
           <div class="col-md-3">
             <div class="dashboardquickbox">
               <a href="{{ route('admin.customers') }}" title="View Details"></a>
               <div class="left">
                 <div class="iconbox p-1 d-flex justify-content-center align-items-center"
                   style="background-color:#7AA5EB;"><img
                     src="{{ asset('public/backend/assetss/images/dashboard/total_customers.svg') }}" alt="">
                 </div>
                 <div class="txt">
                   <p>Total Customers</p>
                   <h4 class="font-20 fw-medium" data-count="customers">{{ $dashboardData['customersCount'] ?? 0 }}</h4>
                 </div>
               </div>
               {{-- <div class="arrow"><img
                  src="{{ asset('public/backend/assetss/images/dashboard/dashboard_arrow.svg') }}" alt="">
              </div> --}}
             </div>
           </div>
           <div class="col-md-3">
             <div class="dashboardquickbox">
               <a href="{{ route('admin.customers') }}" title="View Details"></a>
               <div class="left">
                 <div class="iconbox p-1 d-flex justify-content-center align-items-center"
                   style="background-color:#DE7F88;"><img
                     src="{{ asset('public/backend/assetss/images/dashboard/new_customer.svg') }}" alt="">
                 </div>
                 <div class="txt">
                   <p>New Customers</p>
                   <h4 class="font-20 fw-medium" data-count="new">{{ $dashboardData['customersCount'] ?? 0 }}</h4>
                 </div>
               </div>
               {{-- <div class="arrow"><img
                  src="{{ asset('public/backend/assetss/images/dashboard/dashboard_arrow.svg') }}" alt="">
              </div> --}}
             </div>
           </div>
           <div class="col-md-3">
             <div class="dashboardquickbox">
               <a href="{{ route('admin.customers') }}" title="View Details"></a>
               <div class="left">
                 <div class="iconbox p-1 d-flex justify-content-center align-items-center"
                   style="background-color:#7AD6EB;"><img
                     src="{{ asset('public/backend/assetss/images/dashboard/active_customer.svg') }}" alt="">
                 </div>
                 <div class="txt">
                   <p>Active Customers</p>
                   <h4 class="font-20 fw-medium" data-count="active">{{ $dashboardData['activecustomersCount'] ?? 0 }}
                   </h4>

                 </div>
               </div>
               {{-- <div class="arrow"><img
                  src="{{ asset('public/backend/assetss/images/dashboard/dashboard_arrow.svg') }}" alt="">
              </div> --}}
             </div>
           </div>
           <div class="col-md-3">
             <div class="dashboardquickbox">
               <a href="{{ route('admin.customers') }}" title="View Details"></a>
               <div class="left">
                 <div class="iconbox p-1 d-flex justify-content-center align-items-center"
                   style="background-color:#8BC988;"><img
                     src="{{ asset('public/backend/assetss/images/dashboard/inactive_customer.svg') }}" alt="">
                 </div>
                 <div class="txt">
                   <p>Inactive Customers</p>
                   <h4 class="font-20 fw-medium" data-count="inactive">
                     {{ $dashboardData['inactivecustomersCount'] ?? 0 }}</h4>

                 </div>
               </div>
               {{-- <div class="arrow"><img
                  src="{{ asset('public/backend/assetss/images/dashboard/dashboard_arrow.svg') }}" alt="">
              </div> --}}
             </div>
           </div>
         </div>
       </div> <!-- end card body -->
     </div> <!-- end card -->
   </div> <!-- end col -->
 </div>
 <!-- end row -->
