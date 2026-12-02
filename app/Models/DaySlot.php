<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DaySlot extends Model
{
    protected $table = 'day_slots';

    protected $fillable = ['start_at', 'label', 'happened', 'note'];

    protected $casts = ['happened' => 'boolean'];
}
