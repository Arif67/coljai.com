<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  public function up(): void
    {
        Schema::table('order_details', function (Blueprint $table) {
            $table->string('writer_id')->nullable()->after('id'); 
            $table->string('publisher_id')->nullable()->after('writer_id'); 
            $table->string('subject_id')->nullable()->after('publisher_id'); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('order_details', function (Blueprint $table) {
            $table->dropColumn(['writer_id', 'publisher_id', 'subject_id']);
        });
    }
};
