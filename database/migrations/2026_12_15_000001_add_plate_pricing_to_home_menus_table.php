<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  public function up(): void
  {
    Schema::table('home_menus', function (Blueprint $table) {
      if (!Schema::hasColumn('home_menus', 'has_plate_options')) {
        $table->tinyInteger('has_plate_options')
          ->default(0)
          ->after('price')
          ->comment('0 = Single price; 1 = Half / Full plate pricing');
      }
      if (!Schema::hasColumn('home_menus', 'half_plate_price')) {
        $table->decimal('half_plate_price', 10, 2)
          ->nullable()
          ->after('has_plate_options');
      }
      if (!Schema::hasColumn('home_menus', 'full_plate_price')) {
        $table->decimal('full_plate_price', 10, 2)
          ->nullable()
          ->after('half_plate_price');
      }
    });
  }

  public function down(): void
  {
    Schema::table('home_menus', function (Blueprint $table) {
      $columns = array_values(array_filter([
        Schema::hasColumn('home_menus', 'full_plate_price') ? 'full_plate_price' : null,
        Schema::hasColumn('home_menus', 'half_plate_price') ? 'half_plate_price' : null,
        Schema::hasColumn('home_menus', 'has_plate_options') ? 'has_plate_options' : null,
      ]));

      if (!empty($columns)) {
        $table->dropColumn($columns);
      }
    });
  }
};
