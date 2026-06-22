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
        Schema::table('admins', function (Blueprint $table) {

            // email
            $table->string('email')->unique()->after('mobile');

            // email verification timestamp
            $table->timestamp('email_verify')->nullable()->after('email');

            // mobile verification timestamp
            $table->timestamp('mobile_verify')->nullable()->after('mobile');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('admins', function (Blueprint $table) {
            $table->dropColumn([
                'email',
                'email_verify',
                'mobile_verify'
            ]);
        });
    }
};
