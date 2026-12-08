<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('music_instruments', function (Blueprint $table) {
            $table->id('Instrument_ID');
            $table->foreignId('Sound_ID')->nullable()->constrained('instrument_sounds', 'Sound_ID')->nullOnDelete();
            $table->foreignId('Sound_ID_2')->nullable()->constrained('instrument_sounds', 'Sound_ID')->nullOnDelete();
            $table->foreignId('Photo_ID')->nullable()->constrained('photo_instruments', 'Photo_ID')->nullOnDelete();
            $table->foreignId('Photo_ID_2')->nullable()->constrained('photo_instruments', 'Photo_ID')->nullOnDelete();
            $table->foreignId('Tag_ID')->nullable()->constrained('tags', 'Tag_ID')->nullOnDelete();
            $table->foreignId('Category_ID')->nullable()->constrained('categories', 'Category_ID')->nullOnDelete();
            $table->text('Description')->nullable();
            $table->string('Name');
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('music_instruments');
    }
};
