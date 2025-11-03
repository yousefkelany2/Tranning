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
        Schema::table('products', function (Blueprint $table) {
             $table->uuid('batch_id')->nullable()->after('id');
              $table->foreign('batch_id')
                  ->references('id')
                  ->on('job_batches')
                  ->onDelete('set null');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
             $table->dropForeign(['batch_id']);
            $table->dropColumn('batch_id');
        });
    }
};
