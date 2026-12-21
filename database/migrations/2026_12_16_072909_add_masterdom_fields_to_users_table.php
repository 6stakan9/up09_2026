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
        Schema::table('users', function (Blueprint $table) {
            $table->string('fio')->nullable();
            $table->string('login')->unique()->nullable();
            $table->string('phone')->nullable();
            $table->string('role')->default('customer');
            $table->boolean('is_blocked')->default(false);
            $table->string('moderation_status')->default('none');
            $table->text('moderation_comment')->nullable();
            $table->string('organization_name')->nullable();
            $table->string('city')->nullable();
            $table->text('description')->nullable();
            $table->string('avatar')->nullable();
            $table->foreignId('primary_category_id')->nullable()->constrained('categories')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('primary_category_id');
            $table->dropColumn([
                'fio','login','phone','role','is_blocked','moderation_status',
                'moderation_comment','organization_name','city','description','avatar',
            ]);
        });
    }
};
