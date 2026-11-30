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
        Schema::create('master_user', function (Blueprint $table) {
            $table->increments('userID');
            $table->string('r_userID', 255)->unique();
            $table->string('email', 255)->unique();
            $table->string('firstName', 255);
            $table->string('lastName', 255);
            $table->string('site', 255);
            $table->string('departement', 255);
            $table->string('position', 255);
            $table->unsignedInteger('roleID');
            $table->string('status', 255)->default('Pending');
            $table->timestamp('requestDate')->useCurrent();
            $table->timestamp('approveDate')->nullable();
            $table->timestamp('modifyDate')->useCurrent();
            $table->string('modifyBy', 255)->nullable();
            $table->string('password', 255);
            $table->string('flagInitialChangePassword', 255)->nullable()->default('NO');
            $table->timestamp('dateLastChangePassword')->useCurrent();
            $table->rememberToken();

            $table->foreign('roleID')
                ->references('roleID')
                ->on('master_role')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('master_user');
    }
};
