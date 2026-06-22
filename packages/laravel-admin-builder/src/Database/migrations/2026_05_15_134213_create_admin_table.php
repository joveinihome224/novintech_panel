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
        Schema::create('admins', function (Blueprint $table) {
            $table->id();

            $table->string('first_name', 255)->nullable();
            $table->string('last_name', 255)->nullable();

            // Mobile number (supports international formats)
            $table->string('mobile', 15)->nullable();

            /**
             * login_type:
             * 0 = username/password login
             * 1 = mobile login
             */
            $table->unsignedTinyInteger('login_type')->default(0);

            // Username for login
            $table->string('username', 255);

            // Hashed password
            $table->string('password', 255);

            // Image ID (typically references a file/media table)
            $table->unsignedBigInteger('image')->nullable();

            // created_at & updated_at
            $table->timestamps();

            // deleted_at (Soft Delete support)
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('admins');
    }
};
