<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('favorites', function (Blueprint $table) {
            $table->id('Favorite_ID');
            $table->foreignId('User_ID')->constrained('users')->cascadeOnDelete();
            $table->foreignId('Group_ID')->nullable()->constrained('music_groups', 'Group_ID')->cascadeOnDelete();
            $table->foreignId('Instrument_ID')->nullable()->constrained('music_instruments', 'Instrument_ID')->cascadeOnDelete();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('favorites');
    }
};
