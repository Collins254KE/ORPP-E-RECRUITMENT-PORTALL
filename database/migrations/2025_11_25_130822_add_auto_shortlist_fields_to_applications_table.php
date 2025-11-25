<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('applications', function (Blueprint $table) {
            $table->boolean('auto_shortlisted')->default(false);
            $table->float('experience_years')->nullable();
            $table->integer('qualification_level')->nullable();
            $table->float('score')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('applications', function (Blueprint $table) {
            $table->dropColumn(['auto_shortlisted', 'experience_years', 'qualification_level', 'score']);
        });
    }
};