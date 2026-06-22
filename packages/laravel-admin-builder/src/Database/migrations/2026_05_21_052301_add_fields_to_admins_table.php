<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('admins', function (Blueprint $table) {
            // sort: numeric, default 0
            $table->integer('sort')->default(0)->nullable(false)->after("image");
            // status: 0=pending, 1=active, 2=inactive (Example logic)
            // Default 1 (active)
            $table->tinyInteger('status')->default(1)->nullable(false)->after("sort");

        });
    }

    public function down(): void
    {
        Schema::table('admins', function (Blueprint $table) {
            $table->dropColumn(['status', 'sort']);
        });
    }
};
