<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('roles', function (Blueprint $table) {
            // sort: numeric, default 0
            $table->integer('sort')->default(0)->after("guard_name");
            // is_active: boolean
            $table->boolean('is_active')->default(true)->after("sort");
        });
    }

    public function down(): void
    {
        Schema::table('roles', function (Blueprint $table) {
            $table->dropColumn(['is_active', 'sort']);
        });
    }
};
