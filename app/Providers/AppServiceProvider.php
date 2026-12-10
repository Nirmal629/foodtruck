<?php

namespace App\Providers;

use App\Contracts\CommonServiceInterface;
use App\Models\CmsPage;
use App\Models\CustomBanner;
use App\Models\MenuItem;
use App\Models\ProductCategory;
use Illuminate\Support\ServiceProvider;
use App\Services\Backend\CommonService;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Route;
use App\Models\SiteSetting;
use App\Models\State;
use Illuminate\Support\Facades\View;
use Illuminate\Pagination\Paginator;
use PHPOpenSourceSaver\JWTAuth\Claims\Custom;

class AppServiceProvider extends ServiceProvider
{
  /**
   * Register any application services.
   */
  public function register(): void
  {
    $this->app->bind(CommonServiceInterface::class, CommonService::class);
  }

  /**
   * Bootstrap any application services.
   */
  public function boot(): void
  {
    Blade::if('routeExists', function ($routeName) {
      return Route::has($routeName);
    });
    View::composer('*', function ($view) {
      $request = request();
      $shared = $request?->attributes->get('__shared_view_globals');

      if ($shared === null) {
        $menus = ProductCategory::with(['children', 'children.children'])
          ->where('parent_id', 0)
          ->take(7)
          ->get(['id', 'title', 'slug', 'category_image']);

        $pages = CmsPage::whereNull('deleted_at')
          ->where('status', 1)
          ->where('slug', '!=', 'faqs')
          ->orderBy('title', 'asc')
          ->get()
          ->keyBy('slug');

        $siteSettings = SiteSetting::pluck('value', 'key')->toArray();
        $states = State::getIndianStates();

        $shared = [
          'navMenus' => $menus,
          'siteSettings' => $siteSettings,
          'states' => $states,
          'pages' => $pages,
          'privacy_policy_page' => $pages->get('privacy-policy'),
          'terms_and_conditions_page' => $pages->get('terms-of-use'),
        ];

        $request?->attributes->set('__shared_view_globals', $shared);
      }

      $view->with($shared);
    });

    Paginator::useBootstrap();
  }
}
