<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  public function up(): void
  {
    if (!Schema::hasTable('website_popups')) {
      Schema::create('website_popups', function (Blueprint $table) {
        $table->id();
        $table->string('title', 160);
        $table->string('device_type', 20)->default('web')->comment('web = Tablet/Laptop/Desktop (>=768px); app = Mobile (<768px)');
        $table->string('image')->nullable();
        $table->text('description')->nullable();
        $table->string('button_text', 80)->nullable();
        $table->string('button_url', 255)->nullable();
        $table->unsignedInteger('duration_seconds')->default(30);
        $table->tinyInteger('status')->default(1)->comment('1 = Enabled, 0 = Disabled');
        $table->unsignedBigInteger('created_by')->nullable();
        $table->unsignedBigInteger('updated_by')->nullable();
        $table->unsignedBigInteger('deleted_by')->nullable();
        $table->timestamps();
        $table->softDeletes();

        $table->index(['device_type', 'status', 'deleted_at'], 'idx_website_popups_device_status');
      });
    }
  }

  public function down(): void
  {
    Schema::dropIfExists('website_popups');
  }
};
