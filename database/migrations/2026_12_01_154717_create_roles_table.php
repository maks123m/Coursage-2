<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('roles', function (Blueprint $table) {
            $table->id('Role_ID');
            $table->string('Role');
        });
        Schema::table('users', function (Blueprint $table) {
            $table->foreign('Role_ID')->references('Role_ID')->on('roles');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('roles');
    }
};
