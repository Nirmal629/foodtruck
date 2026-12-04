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
    Schema::create('home_menus', function (Blueprint $table) {
      $table->id();
      $table->string('name', 150);
      $table->decimal('price', 10, 2);
      $table->string('image', 255)->nullable();
      $table->unsignedInteger('sort_order')->default(0);
      $table->tinyInteger('status')->default(1)->comment('0 for Inactive; 1 for Active');
      $table->foreignId('created_by')->nullable()->constrained('admins')->cascadeOnUpdate()->nullOnDelete();
      $table->foreignId('updated_by')->nullable()->constrained('admins')->cascadeOnUpdate()->nullOnDelete();
      $table->foreignId('deleted_by')->nullable()->constrained('admins')->cascadeOnUpdate()->nullOnDelete();
      $table->softDeletes();
      $table->timestamps();

      $table->index(['status', 'sort_order'], 'home_menus_status_order_idx');
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists('home_menus');
  }
};
