<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  private const ROUTE_NAME = 'admin.food-truck-videos';

  /**
   * Run the migrations.
   */
  public function up(): void
  {
    Schema::create('food_truck_videos', function (Blueprint $table) {
      $table->id();
      $table->string('badge', 60);
      $table->string('tag', 80);
      $table->string('title', 150);
      $table->string('description', 500);
      $table->string('video', 255);
      $table->string('poster', 255)->nullable();
      $table->unsignedInteger('sort_order')->default(0);
      $table->tinyInteger('status')->default(1)->comment('0 for Inactive; 1 for Active');
      $table->foreignId('created_by')->nullable()->constrained('admins')->cascadeOnUpdate()->nullOnDelete();
      $table->foreignId('updated_by')->nullable()->constrained('admins')->cascadeOnUpdate()->nullOnDelete();
      $table->foreignId('deleted_by')->nullable()->constrained('admins')->cascadeOnUpdate()->nullOnDelete();
      $table->softDeletes();
      $table->timestamps();

      $table->index(['status', 'sort_order'], 'food_truck_videos_status_order_idx');
    });

    $now = now();

    DB::table('food_truck_videos')->insert([
      [
        'badge'       => 'Live On Wheels',
        'tag'         => 'Food Truck Vibe',
        'title'       => 'Inside Ting Tong Thela',
        'description' => 'Experience the hustle, aroma, and glowing street-side energy of our food truck in action.',
        'video'       => 'frontend/assets/videos/foodtruck-reel.mp4',
        'poster'      => 'uploads/banners/1796281269_6b1113b54f4f9.png',
        'sort_order'  => 1,
        'status'      => 1,
        'created_at'  => $now,
        'updated_at'  => $now,
      ],
      [
        'badge'       => 'Hot Kitchen',
        'tag'         => 'Chef In Motion',
        'title'       => 'Sizzling Kitchen & Grill',
        'description' => 'Hygienic live cooking, wok-tossed noodles, and fresh sizzling preparation to order.',
        'video'       => 'frontend/assets/videos/kitchen-action.mp4',
        'poster'      => 'frontend/assets/img/menu/chowmein.jpg',
        'sort_order'  => 2,
        'status'      => 1,
        'created_at'  => $now,
        'updated_at'  => $now,
      ],
      [
        'badge'       => 'Sharp Craft',
        'tag'         => 'Custom Dish Prep',
        'title'       => 'Signature Layered Dishes',
        'description' => 'Sharp crisp textures, melted cheddar, and handmade street sauces plated to perfection.',
        'video'       => 'frontend/assets/videos/custom-dish.mp4',
        'poster'      => 'frontend/assets/img/menu/burger.jpg',
        'sort_order'  => 3,
        'status'      => 1,
        'created_at'  => $now,
        'updated_at'  => $now,
      ],
    ]);

    if (Schema::hasTable('sub_modules') && Schema::hasTable('modules')) {
      $contentModuleId = DB::table('modules')->where('name', 'Content Management')->value('id') ?? 3;
      $subModuleId = DB::table('sub_modules')->where('route_name', self::ROUTE_NAME)->value('id');

      if (!$subModuleId) {
        $nextSeq = (int) DB::table('sub_modules')->where('module_id', $contentModuleId)->max('sequence') + 1;
        $subModuleId = DB::table('sub_modules')->insertGetId([
          'name'        => 'Food Truck Videos',
          'route_name'  => self::ROUTE_NAME,
          'module_id'   => $contentModuleId,
          'sequence'    => $nextSeq,
          'icon'        => 'ri-video-line',
          'status'      => 1,
          'description' => 'Manage homepage Inside Our Food Truck video reels',
          'created_at'  => $now,
          'updated_at'  => $now,
        ]);
      }

      if ($subModuleId && Schema::hasTable('permissions') && Schema::hasTable('submodule_permissions')) {
        $permIds = DB::table('permissions')->where('status', 1)->pluck('id');
        foreach ($permIds as $permId) {
          $exists = DB::table('submodule_permissions')
            ->where('sub_module_id', $subModuleId)
            ->where('permission_id', $permId)
            ->exists();

          if (!$exists) {
            DB::table('submodule_permissions')->insert([
              'sub_module_id' => $subModuleId,
              'permission_id' => $permId,
              'created_at'    => $now,
              'updated_at'    => $now,
            ]);
          }
        }

        // Mirror permissions from Content Management's Home Menu submodule for non-superadmin roles
        if (Schema::hasTable('role_permissions')) {
          $homeMenuSubId = DB::table('sub_modules')->where('route_name', 'admin.home-menus')->value('id');
          $roleIds = $homeMenuSubId
            ? DB::table('role_permissions')->where('sub_module_id', $homeMenuSubId)->distinct()->pluck('role_id')
            : collect([2, 4]);

          foreach ($roleIds as $roleId) {
            foreach ($permIds as $permId) {
              $roleHas = DB::table('role_permissions')
                ->where('role_id', $roleId)
                ->where('sub_module_id', $subModuleId)
                ->where('permission_id', $permId)
                ->exists();

              if (!$roleHas) {
                DB::table('role_permissions')->insert([
                  'role_id'       => $roleId,
                  'sub_module_id' => $subModuleId,
                  'permission_id' => $permId,
                  'created_at'    => $now,
                  'updated_at'    => $now,
                ]);
              }
            }
          }
        }
      }
    }
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    if (Schema::hasTable('sub_modules')) {
      $subModuleId = DB::table('sub_modules')->where('route_name', self::ROUTE_NAME)->value('id');
      if ($subModuleId) {
        if (Schema::hasTable('role_permissions')) {
          DB::table('role_permissions')->where('sub_module_id', $subModuleId)->delete();
        }
        if (Schema::hasTable('submodule_permissions')) {
          DB::table('submodule_permissions')->where('sub_module_id', $subModuleId)->delete();
        }
        DB::table('sub_modules')->where('id', $subModuleId)->delete();
      }
    }

    Schema::dropIfExists('food_truck_videos');
  }
};
