<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('group_instruments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('Group_ID')->constrained('music_groups', 'Group_ID')->cascadeOnDelete();
            $table->foreignId('Instrument_ID')->constrained('music_instruments', 'Instrument_ID')->cascadeOnDelete();
            $table->unique(['Group_ID', 'Instrument_ID']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('group_instruments');
    }

};
