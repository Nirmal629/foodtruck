<?php

use App\Models\Admin;
use App\Models\AdminRole;
use App\Models\RolePermission;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Vinkla\Hashids\Facades\Hashids;
use App\Models\Product;
use Jenssegers\Agent\Agent;


if (! function_exists('_commonHasTable')) {
  function _commonHasTable(string $table): bool
  {
    $req = app()->bound('request') ? request() : null;
    $key = '_ch_table:' . $table;
    if ($req && $req->attributes->has($key)) {
      return (bool) $req->attributes->get($key);
    }
    $exists = Schema::hasTable($table);
    if ($req) {
      $req->attributes->set($key, $exists);
    }
    return $exists;
  }
}

if (! function_exists('_commonUserRecord')) {
  function _commonUserRecord($guard, $id)
  {
    if (empty($id) || !_commonHasTable('admins')) {
      return null;
    }

    $normalizedGuard = $guard === 'admin' ? 'admin' : 'web';
    $key = '_ch_rec:' . $normalizedGuard . ':' . (int) $id;
    $req = app()->bound('request') ? request() : null;
    if ($req && $req->attributes->has($key)) {
      return $req->attributes->get($key);
    }

    $adminCols = ['id', 'first_name', 'middle_name', 'last_name', 'email', 'phone', 'status', 'avatar'];
    $userCols = ['id', 'first_name', 'middle_name', 'last_name', 'email', 'phone', 'status', 'avatar', 'image'];
    $record = $normalizedGuard === 'admin'
      ? Admin::where('id', $id)->first($adminCols)
      : User::where('id', $id)->first($userCols);

    if ($req) {
      $req->attributes->set($key, $record);
    }

    return $record;
  }
}

if (! function_exists('user')) {
  function user($guard = null)
  {
    if (!_commonHasTable('admins'))
      return null;

    $authUser = auth()->guard($guard)->user();
    if (!$authUser) {
      return null;
    }

    $req = app()->bound('request') ? request() : null;
    $key = '_ch_auth:' . ($guard ?? 'default') . ':' . $authUser->id;
    if ($req && $req->attributes->has($key)) {
      return $req->attributes->get($key);
    }

    $role = AdminRole::getRole($authUser->id);
    $authUser->role_id = $role->id ?? null;
    $authUser->role_name = $role->name ?? null;

    if ($req) {
      $req->attributes->set($key, $authUser);
    }

    return $authUser;
  }
}

if (!function_exists('getUserAgentInfo')) {
  function getUserAgentInfo(): array
  {
    $userAgentService = new \App\Services\UserAgentService(new Agent());

    $browser = $userAgentService->getUserBrowser() . ' v' . $userAgentService->getBrowserVersion();
    $ip = request()->header('X-Forwarded-For') ?: request()->ip();
    $location = ($ip != '::1' && $ip != '127.0.0.1') ? $userAgentService->getLocation($ip) : 'Localhost';
    $device = $userAgentService->getDeviceType();
    $os = $userAgentService->getUserOS();

    return [
      'browser' => $browser,
      'ip' => $ip,
      'location' => $location,
      'device' => $device,
      'os' => $os
    ];
  }
}

if (! function_exists('userNameById')) {
  function userNameById($guard = null, $id = 0)
  {
    $name = _commonUserRecord($guard, $id);
    if (!$name) {
      return 'N/A';
    }

    $fullName = trim($name->first_name . ' ' . ($name->middle_name ?? '') . ' ' . ($name->last_name ?? ''));
    return !empty($fullName) ? $fullName : 'N/A';
  }
}

if (! function_exists('userDetailById')) {
  function userDetailById($guard = null, $id = 0)
  {
    return _commonUserRecord($guard, $id);
  }
}

if (!function_exists('siteLogo')) {
  function siteLogo()
  {
    if (!_commonHasTable('site_settings')) {
      return null; // Return a default value instead of crashing
    }
    $req = app()->bound('request') ? request() : null;
    if ($req && $req->attributes->has('_ch_site_logo')) {
      $logo = $req->attributes->get('_ch_site_logo');
    } else {
      $logo = SiteSetting::where('key', 'site_logo')->value('value');
      if ($req) {
        $req->attributes->set('_ch_site_logo', $logo);
      }
    }
    return $logo ? asset('public/uploads/site/logo/' . $logo) : asset('public/frontend/assets/img/New_World.png');
  }
}
if (!function_exists('siteNewLogo')) {
  function siteNewLogo()
  {
    if (!_commonHasTable('site_settings')) {
      return asset('public/frontend/assets/img/New_World.png');
    }

    $req = app()->bound('request') ? request() : null;
    if ($req && $req->attributes->has('_ch_site_logo')) {
      $logo = $req->attributes->get('_ch_site_logo');
    } else {
      $logo = SiteSetting::where('key', 'site_logo')->value('value');
      if ($req) {
        $req->attributes->set('_ch_site_logo', $logo);
      }
    }

    return $logo
      ? asset('public/uploads/site/logo/' . $logo)
      : asset('public/frontend/assets/img/New_World.png');
  }
}

if (!function_exists('siteName')) {
  function siteName()
  {
    $defaultName = config('app.name', 'TingTong Thela');
    if (empty($defaultName) || $defaultName === 'Laravel') {
      $defaultName = 'TingTong Thela';
    }
    if (!_commonHasTable('site_settings')) {
      return $defaultName;
    }
    $req = app()->bound('request') ? request() : null;
    if ($req && $req->attributes->has('_ch_site_name')) {
      $name = $req->attributes->get('_ch_site_name');
    } else {
      $name = SiteSetting::where('key', 'sitename')->value('value');
      if ($req) {
        $req->attributes->set('_ch_site_name', $name);
      }
    }
    return !empty($name) ? $name : $defaultName;
  }
}

if (!function_exists('getStatuses')) {
  function getStatuses()
  {
    return [
      0 => 'Pending',
      1 => 'Confirmed',
      2 => 'Cancellation Initiated',
      3 => 'Cancelled',
      4 => 'Shipped',
      5 => 'Delivered',
      6 => 'Return Accepted',
      7 => 'Refund Done'
    ];
  }
}
if (!function_exists('getStatusesLog')) {
  function getStatusesLog()
  {
    return [
      1 => 'Confirmed',
      2 => 'Cancellation Initiated',
      3 => 'Cancelled',
      4 => 'Shipped',
      5 => 'Delivered',
      6 => 'Return Accepted',
      7 => 'Refund Done'
    ];
  }
}

if (!function_exists('dashboardSmallLogo')) {
  function dashboardSmallLogo()
  {
    if (!_commonHasTable('site_settings')) {
      return null; // Return a default value instead of crashing
    }
    $req = app()->bound('request') ? request() : null;
    if ($req && $req->attributes->has('_ch_dash_small_logo')) {
      $logo = $req->attributes->get('_ch_dash_small_logo');
    } else {
      $logo = SiteSetting::where('key', 'dashboard_small_logo')->value('value');
      if ($req) {
        $req->attributes->set('_ch_dash_small_logo', $logo);
      }
    }
    return $logo ? url('public/uploads/site/logo/' . $logo) : asset('public/backend/assetss/images/logo-dark-sm.png');
  }
}

if (!function_exists('userImageById')) {
  function userImageById($guard = null, $id = 0)
  {
    if (!_commonHasTable('admins')) {
      return [
        'image'     => asset('public/backend/assetss/images/users/avatar-1.jpg'),
        'thumbnail' => asset('public/backend/assetss/images/users/avatar-1.jpg'),
      ];
    }

    $user = _commonUserRecord($guard, $id);

    $imageName = $user ? $user->avatar : null;

    if ($imageName) {
      $imagePath = 'public/uploads/' . $guard . '/profile/' . $imageName;
      $thumbnailPath = 'public/uploads/' . $guard . '/profile/thumbnail/' . $imageName;

      return [
        'image'     => url($imagePath),
        'thumbnail' => url($thumbnailPath),
      ];
    } else {
      // Handle initials if image not found
      $firstName = $user ? $user->first_name : 'N';
      $lastName = $user ? $user->last_name : null;

      $initials = strtoupper(mb_substr($firstName ?? 'N', 0, 1));
      if (!empty($lastName)) {
        $initials .= strtoupper(mb_substr($lastName, 0, 1));
      }

      $svg = base64_encode("
        <svg xmlns='http://www.w3.org/2000/svg' width='100' height='100'>
          <rect width='100%' height='100%' fill='#555'/>
          <text x='50%' y='50%' font-size='34' font-family='Arial' font-weight='bold' fill='#ffffff' text-anchor='middle' dy='.3em'>$initials</text>
        </svg>
      ");

      return [
        'image'     => "data:image/svg+xml;base64,{$svg}",
        'thumbnail' => "data:image/svg+xml;base64,{$svg}",
      ];
    }
  }
}

if (!function_exists('userAvtarImageById')) {
  function userAvtarImageById($guard = null, $id = 0)
  {
    if (!_commonHasTable('admins')) {
      return [
        'image'     => asset('public/backend/assetss/images/users/avatar-1.jpg'),
        'thumbnail' => asset('public/backend/assetss/images/users/avatar-1.jpg'),
      ];
    }

    $user = _commonUserRecord($guard, $id);

    $imageName = $user ? $user->image : null;

    if ($imageName) {
      $imagePath = 'public/uploads/' . $guard . '/profile/' . $imageName;
      $thumbnailPath = 'public/uploads/' . $guard . '/profile/thumbnail/' . $imageName;

      return [
        'image'     => url($imagePath),
        'thumbnail' => url($thumbnailPath),
      ];
    } else {
      // Handle initials if image not found
      $firstName = $user ? $user->first_name : 'N';
      $lastName = $user ? $user->last_name : null;

      $initials = strtoupper(mb_substr($firstName ?? 'N', 0, 1));
      if (!empty($lastName)) {
        $initials .= strtoupper(mb_substr($lastName, 0, 1));
      }

      $svg = base64_encode("
        <svg xmlns='http://www.w3.org/2000/svg' width='100' height='100'>
          <rect width='100%' height='100%' fill='#555'/>
          <text x='50%' y='50%' font-size='34' font-family='Arial' font-weight='bold' fill='#ffffff' text-anchor='middle' dy='.3em'>$initials</text>
        </svg>
      ");

      return [
        'image'     => "data:image/svg+xml;base64,{$svg}",
        'thumbnail' => "data:image/svg+xml;base64,{$svg}",
      ];
    }
  }
}


if (!function_exists('hasUserPermission')) {
  function hasUserPermission($routeName)
  {
    $user = user('admin'); // Get the authenticated admin user
    if (!$user) {
      return false;
    }
    $currentUserRoleId = $user->role_id ?? AdminRole::getRole($user->id)->id ?? null;
    if (!$currentUserRoleId) {
      return false;
    }
    if ((int) $currentUserRoleId === 1) {
      return true;
    }

    $req = app()->bound('request') ? request() : null;
    $key = '_ch_perm:' . $currentUserRoleId . ':' . $routeName;
    if ($req && $req->attributes->has($key)) {
      return (bool) $req->attributes->get($key);
    }

    $allowed = RolePermission::hasPermission($currentUserRoleId, $routeName);
    if ($req) {
      $req->attributes->set($key, $allowed);
    }

    return $allowed;
  }
}

function truncateNoWordBreak($text, $limit = 250, $end = '...')
{
  if (Str::length($text) <= $limit) {
    return $text;
  }

  $truncated = Str::limit($text, $limit, '');
  return preg_replace('/\s+?(\S+)?$/', '', $truncated) . $end;
}

if (!function_exists('renderCategoryOptions')) {
  function renderCategoryOptions($categories, $selectedID = null, $level = 0, $html = '', $path = '')
  {
    foreach ($categories as $category) {
      $indent = str_repeat('&nbsp;', $level * 2);

      $currentPath = $path ? $path . ' > ' . $category['title'] : $category['title'];

      $displayTitle = $indent . str_repeat('-', $level) . ' ' . $category['title'] . ' (' . $currentPath . ')';

      $html .= '<option data-slug="' . $category['slug'] . '" value="' . Hashids::encode($category['id']) . '" ' .
        ($selectedID == $category['id'] ? 'selected' : '') . '>' .
        $displayTitle . '</option>';

      if (!empty($category['children']) && collect($category['children'])->isNotEmpty()) {
        $html = renderCategoryOptions($category['children'], $selectedID, $level + 1, $html, $currentPath);
      }
    }
    return $html;
  }
}

if (!function_exists('adminMailsByRoleID')) {
  function adminMailsByRoleID(array $roleIDs): array // If no user is found the superadmins mail will be returned
  {
    return Admin::where('status', 1)->whereHas('roles', fn($q) => $q->whereIn('roles.id', $roleIDs))
      ->pluck('email')
      ->whenEmpty(fn() => Admin::whereHas('roles', fn($q) => $q->where('roles.id', 1))->pluck('email'))
      ->toArray();
  }
}

if (!function_exists('product_image_url')) {
  function product_image_url($image): ?string
  {
    // return $image?->file_name
    //   ? asset("public/storage/uploads/media/products/images/{$image->file_name}")
    //   : null;
     return $image?->file_name
      ? asset("public/uploads/media/products/images/{$image->file_name}")
      : null;
  }
}

if (!function_exists('get_default_product_image')) {
  function get_default_product_image(Product $product, $matchedVariant = null): string
  {
    $image = $matchedVariant?->relationLoaded('images')
      ? $matchedVariant->images->firstWhere('is_default', 1)?->gallery
      : null;

    if ($url = product_image_url($image)) return $url;

    foreach ($product->variants as $variant) {
      if ($url = product_image_url($variant->images->firstWhere('is_default', 1)?->gallery)) {
        return $url;
      }
    }

    return asset('public/backend/assetss/images/products/sofa.jpg');
  }
}

if (!function_exists('get_default_variant_image')) {
  function get_default_variant_image($variant): string
  {
    return product_image_url($variant->images->first()?->gallery)
      ?? asset('public/backend/assetss/images/products/sofa.jpg');
  }
}


if (!function_exists('pd')) {
  function pd(...$array)
  {
    echo "<body style='height:5px;background:gray'>";
    foreach ($array as $value) {
      echo "<pre style='background:#18171B;color:#56DB3A;padding:10px'>";
      print_r(json_decode(json_encode($value), true));
      echo "</pre>";
    }
    die("</body>");
  }
}
if (!function_exists('getProductNames')) {
  function getProductNames($productIds)
  {
    // Assuming you have a Product model
    $products = Product::whereIn('id', $productIds)->pluck('name')->toArray();
    return $products ?? ['Unknown Products'];
  }
}
