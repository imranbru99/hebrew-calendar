<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LuachDay extends Model
{
    protected $table = 'luach_days';

    protected $fillable = ['civil_label', 'civil_on', 'hebrew_date', 'parasha', 'festival', 'candle_note', 'erev', 'note'];

    protected $casts = ['civil_on' => 'date', 'erev' => 'boolean'];
}
