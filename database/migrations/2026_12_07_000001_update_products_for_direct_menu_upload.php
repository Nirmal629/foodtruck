<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  /**
   * Run the migrations.
   */
  public function up(): void
  {
    $fkExists = DB::selectOne("
      SELECT CONSTRAINT_NAME
      FROM information_schema.TABLE_CONSTRAINTS
      WHERE TABLE_SCHEMA = DATABASE()
        AND TABLE_NAME = 'products'
        AND CONSTRAINT_NAME = 'products_category_id_foreign'
        AND CONSTRAINT_TYPE = 'FOREIGN KEY'
    ");

    Schema::table('products', function (Blueprint $table) use ($fkExists) {
      if ($fkExists) {
        $table->dropForeign('products_category_id_foreign');
      }

      $table->unsignedBigInteger('category_id')->nullable()->change();

      $table->foreign('category_id', 'products_category_id_foreign')
        ->references('id')
        ->on('product_categories')
        ->cascadeOnUpdate()
        ->nullOnDelete();

      if (!Schema::hasColumn('products', 'is_popular')) {
        $table->tinyInteger('is_popular')
          ->default(1)
          ->after('status')
          ->comment('1 = Show in Popular Dishes & Menu Page; 0 = Menu Page Only');
      }
    });

    $hasProdIdx = DB::selectOne("
      SELECT INDEX_NAME
      FROM information_schema.STATISTICS
      WHERE TABLE_SCHEMA = DATABASE()
        AND TABLE_NAME = 'products'
        AND INDEX_NAME = 'products_status_popular_id_idx'
    ");

    if (!$hasProdIdx) {
      Schema::table('products', function (Blueprint $table) {
        $table->index(['status', 'is_popular', 'id'], 'products_status_popular_id_idx');
      });
    }

    $hasVarIdx = DB::selectOne("
      SELECT INDEX_NAME
      FROM information_schema.STATISTICS
      WHERE TABLE_SCHEMA = DATABASE()
        AND TABLE_NAME = 'product_variants'
        AND INDEX_NAME = 'product_variants_status_id_idx'
    ");

    if (!$hasVarIdx) {
      Schema::table('product_variants', function (Blueprint $table) {
        $table->index(['status', 'id'], 'product_variants_status_id_idx');
      });
    }
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    $hasProdIdx = DB::selectOne("
      SELECT INDEX_NAME
      FROM information_schema.STATISTICS
      WHERE TABLE_SCHEMA = DATABASE()
        AND TABLE_NAME = 'products'
        AND INDEX_NAME = 'products_status_popular_id_idx'
    ");
    if ($hasProdIdx) {
      Schema::table('products', function (Blueprint $table) {
        $table->dropIndex('products_status_popular_id_idx');
      });
    }

    $hasVarIdx = DB::selectOne("
      SELECT INDEX_NAME
      FROM information_schema.STATISTICS
      WHERE TABLE_SCHEMA = DATABASE()
        AND TABLE_NAME = 'product_variants'
        AND INDEX_NAME = 'product_variants_status_id_idx'
    ");
    if ($hasVarIdx) {
      Schema::table('product_variants', function (Blueprint $table) {
        $table->dropIndex('product_variants_status_id_idx');
      });
    }

    if (Schema::hasColumn('products', 'is_popular')) {
      Schema::table('products', function (Blueprint $table) {
        $table->dropColumn('is_popular');
      });
    }
  }
};
