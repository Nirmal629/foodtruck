<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  private const DISABLED_ROUTES = [
    'admin.product-categories',
    'admin.product-attributes',
    'admin.product-attribute-values',
  ];

  /**
   * Run the migrations.
   */
  public function up(): void
  {
    if (Schema::hasTable('sub_modules')) {
      DB::table('sub_modules')
        ->whereIn('route_name', self::DISABLED_ROUTES)
        ->update([
          'status'     => 0,
          'updated_at' => now(),
        ]);
    }
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    if (Schema::hasTable('sub_modules')) {
      DB::table('sub_modules')
        ->whereIn('route_name', self::DISABLED_ROUTES)
        ->update([
          'status'     => 1,
          'updated_at' => now(),
        ]);
    }
  }
};
