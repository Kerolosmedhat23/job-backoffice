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
            $table->timestamp('last_active')->nullable();
        });
        Schema::table('job_vacancies', function (Blueprint $table) {
            $table->integer('view_count')->default(0);
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('last_active');
        });
        Schema::table('job_vacancies', function (Blueprint $table) {
            $table->dropColumn('view_count');
        });
    }
};
