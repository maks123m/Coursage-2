<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\InstrumentSound;
use App\Models\PhotoInstrument;
use App\Models\Category;
use App\Models\Tag;

class MusicInstrument extends Model
{
    use HasFactory;

    protected $table = 'music_instruments';
    protected $primaryKey = 'Instrument_ID';
     protected $fillable = ['Sound_ID', 'Sound_ID_2', 'Photo_ID', 'Photo_ID_2', 'Tag_ID', 'Category_ID', 'Description', 'Name'];

    

    public function sound()
    {
        return $this->belongsTo(InstrumentSound::class, 'Sound_ID', 'Sound_ID');
    }

    public function sound2()
    {
        return $this->belongsTo(InstrumentSound::class, 'Sound_ID_2', 'Sound_ID');
    }
    public function photo()
    {
        return $this->belongsTo(\App\Models\PhotoInstrument::class, 'Photo_ID', 'Photo_ID');
    }

    public function photo2()
    {
        return $this->belongsTo(\App\Models\PhotoInstrument::class, 'Photo_ID_2', 'Photo_ID');
    }

    public function favorite()
    {
        return $this->hasMany(Favorite::class, 'Instrument_ID', 'Instrument_ID');
    }
    public function category()
    {
        return $this->belongsTo(Category::class, 'Category_ID', 'Category_ID');
    }
    public function tag()
    {
        return $this->belongsTo(Tag::class, 'Tag_ID', 'Tag_ID');
    }

    public function groups()
    {
        return $this->belongsToMany(
            MusicGroup::class,
            'group_instruments',
            'Instrument_ID',
            'Group_ID'
        );
    }

}