<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  public function up(): void
{
    Schema::table('product_variables', function (Blueprint $table) {
        if (!Schema::hasColumn('product_variables', 'writer_id')) {
            $table->string('writer_id')->nullable();
        }
        if (!Schema::hasColumn('product_variables', 'publisher_id')) {
            $table->string('publisher_id')->nullable();
        }
        if (!Schema::hasColumn('product_variables', 'subject_id')) {
            $table->string('subject_id')->nullable();
        }
    });
}

public function down(): void
{
    Schema::table('product_variables', function (Blueprint $table) {
        if (Schema::hasColumn('product_variables', 'writer_id')) {
            $table->dropColumn('writer_id');
        }
        if (Schema::hasColumn('product_variables', 'publisher_id')) {
            $table->dropColumn('publisher_id');
        }
        if (Schema::hasColumn('product_variables', 'subject_id')) {
            $table->dropColumn('subject_id');
        }
    });
}

};
