<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  /**
   * Run the migrations.
   */
  public function up(): void
  {
    Schema::table('product_variants', function (Blueprint $table) {
      if (!Schema::hasColumn('product_variants', 'has_plate_options')) {
        $table->tinyInteger('has_plate_options')
          ->default(0)
          ->after('sale_price')
          ->comment('0 = Standard single price; 1 = Half / Full plate pricing');
      }
      if (!Schema::hasColumn('product_variants', 'half_plate_price')) {
        $table->decimal('half_plate_price', 10, 2)
          ->nullable()
          ->after('has_plate_options');
      }
      if (!Schema::hasColumn('product_variants', 'full_plate_price')) {
        $table->decimal('full_plate_price', 10, 2)
          ->nullable()
          ->after('half_plate_price');
      }
    });

    Schema::table('carts', function (Blueprint $table) {
      if (!Schema::hasColumn('carts', 'plate_type')) {
        $table->string('plate_type', 20)
          ->nullable()
          ->after('quantity')
          ->comment('half or full when plate pricing is enabled');
      }
    });

    Schema::table('order_products', function (Blueprint $table) {
      if (!Schema::hasColumn('order_products', 'plate_type')) {
        $table->string('plate_type', 20)
          ->nullable()
          ->after('quantity')
          ->comment('half or full when ordered with plate option');
      }
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::table('product_variants', function (Blueprint $table) {
      foreach (['full_plate_price', 'half_plate_price', 'has_plate_options'] as $col) {
        if (Schema::hasColumn('product_variants', $col)) {
          $table->dropColumn($col);
        }
      }
    });

    Schema::table('carts', function (Blueprint $table) {
      if (Schema::hasColumn('carts', 'plate_type')) {
        $table->dropColumn('plate_type');
      }
    });

    Schema::table('order_products', function (Blueprint $table) {
      if (Schema::hasColumn('order_products', 'plate_type')) {
        $table->dropColumn('plate_type');
      }
    });
  }
};
