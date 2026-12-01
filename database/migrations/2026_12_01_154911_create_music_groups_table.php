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
        Schema::create('music_groups', function (Blueprint $table) {
            $table->id('Group_ID');
            $table->foreignId('Media_group_ID')->nullable()->constrained('media_groups', 'Media_group_ID')->nullOnDelete();
            $table->foreignId('Genre_ID')->nullable()->constrained('genres', 'Genre_ID')->nullOnDelete();
            $table->text('Group_composition')->nullable();
            $table->text('Description')->nullable();
            $table->string('Name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('music_groups');
    }
};
