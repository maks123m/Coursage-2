<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('music_instruments', function (Blueprint $table) {
            $table->foreignId('Sound_ID_2')->nullable()->after('Sound_ID')
                ->constrained('instrument_sounds', 'Sound_ID')->nullOnDelete();
            $table->foreignId('Photo_ID_2')->nullable()->after('Photo_ID')
                ->constrained('photo_instruments', 'Photo_ID')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('music_instruments', function (Blueprint $table) {
            $table->dropForeign(['Sound_ID_2']);
            $table->dropForeign(['Photo_ID_2']);
            $table->dropColumn(['Sound_ID_2', 'Photo_ID_2']);
        });
    }
};
