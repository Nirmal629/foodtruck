<?php

namespace Database\Seeders;

use App\Models\HomeMenu;
use App\Models\Permission;
use App\Models\RolePermission;
use App\Models\Roles;
use App\Models\SubModule;
use App\Models\SubmodulePermission;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class HomeMenuSeeder extends Seeder
{
  /**
   * Seed initial home menu items and register the admin sidebar submodule.
   */
  public function run(): void
  {
    $this->seedAdminSubmodule();
    $this->seedInitialMenuItems();
  }

  protected function seedAdminSubmodule(): void
  {
    $subModule = SubModule::withTrashed()->firstOrCreate(
      ['route_name' => 'admin.home-menus'],
      [
        'name'        => 'Home Menu',
        'module_id'   => 3, // Content Management
        'sequence'    => 6,
        'icon'        => 'ri-restaurant-line',
        'status'      => 1,
        'description' => 'Manage homepage circular menu slider items',
      ]
    );

    if ($subModule->trashed()) {
      $subModule->restore();
    }

    $subModule->update([
      'name'   => 'Home Menu',
      'status' => 1,
    ]);

    $permissionIds = Permission::pluck('id');
    foreach ($permissionIds as $permissionId) {
      SubmodulePermission::firstOrCreate([
        'sub_module_id' => $subModule->id,
        'permission_id' => $permissionId,
      ]);
    }

    $adminRoles = Roles::whereIn('name', ['Admin', 'Super Admin 1'])->pluck('id');
    foreach ($adminRoles as $roleId) {
      foreach ($permissionIds as $permissionId) {
        RolePermission::firstOrCreate([
          'role_id'       => $roleId,
          'sub_module_id' => $subModule->id,
          'permission_id' => $permissionId,
        ]);
      }
    }
  }

  protected function seedInitialMenuItems(): void
  {
    $sourceDir = public_path('frontend/assets/img/menu');
    $targetDir = public_path('uploads/home-menus');

    if (!File::isDirectory($targetDir)) {
      File::makeDirectory($targetDir, 0755, true);
    }

    $defaults = [
      ['name' => 'Classic Crispy Burger', 'price' => 120.00, 'image' => 'burger.jpg', 'sort_order' => 1],
      ['name' => 'Golden French Fries', 'price' => 90.00, 'image' => 'fries.jpg', 'sort_order' => 2],
      ['name' => 'Veg Hakka Chowmein', 'price' => 140.00, 'image' => 'chowmein.jpg', 'sort_order' => 3],
      ['name' => 'Steamed Veg Momos', 'price' => 110.00, 'image' => 'momos.jpg', 'sort_order' => 4],
      ['name' => 'Paneer Tikka Kathi Roll', 'price' => 160.00, 'image' => 'paneer-roll.jpg', 'sort_order' => 5],
      ['name' => 'Cheesy Grilled Sandwich', 'price' => 130.00, 'image' => 'sandwich.jpg', 'sort_order' => 6],
      ['name' => 'Crispy Kurkure Momos', 'price' => 140.00, 'image' => 'fried-momos.jpg', 'sort_order' => 7],
      ['name' => 'Honey Chilli Potato', 'price' => 150.00, 'image' => 'chilli-potato.jpg', 'sort_order' => 8],
    ];

    foreach ($defaults as $item) {
      $srcPath = $sourceDir . DIRECTORY_SEPARATOR . $item['image'];
      $destPath = $targetDir . DIRECTORY_SEPARATOR . $item['image'];

      if (File::exists($srcPath) && !File::exists($destPath)) {
        File::copy($srcPath, $destPath);
      }

      HomeMenu::withTrashed()->firstOrCreate(
        ['name' => $item['name']],
        [
          'price'      => $item['price'],
          'image'      => $item['image'],
          'sort_order' => $item['sort_order'],
          'status'     => 1,
        ]
      );
    }
  }
}
