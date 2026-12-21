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
        Schema::table('order_stages', function (Blueprint $table) {
            $table->json('photos')->nullable()->after('rework_reason');
        });
    }

    public function down(): void
    {
        Schema::table('order_stages', function (Blueprint $table) {
            $table->dropColumn('photos');
        });
    }
};
