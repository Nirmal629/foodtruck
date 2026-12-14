<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  public function up(): void
  {
    Schema::table('orders', function (Blueprint $table) {
      if (!Schema::hasColumn('orders', 'estimated_delivery_minutes')) {
        $table->unsignedInteger('estimated_delivery_minutes')->nullable()->after('order_status');
      }
      if (!Schema::hasColumn('orders', 'estimated_delivery_at')) {
        $table->timestamp('estimated_delivery_at')->nullable()->after('estimated_delivery_minutes');
      }
    });
  }

  public function down(): void
  {
    Schema::table('orders', function (Blueprint $table) {
      $columns = array_values(array_filter([
        Schema::hasColumn('orders', 'estimated_delivery_minutes') ? 'estimated_delivery_minutes' : null,
        Schema::hasColumn('orders', 'estimated_delivery_at') ? 'estimated_delivery_at' : null,
      ]));

      if (!empty($columns)) {
        $table->dropColumn($columns);
      }
    });
  }
};
