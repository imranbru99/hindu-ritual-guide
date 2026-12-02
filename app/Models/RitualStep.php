<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RitualStep extends Model
{
    protected $table = 'ritual_steps';

    protected $fillable = ['step_name', 'samskara', 'done_on', 'performer', 'completed', 'family_name', 'note'];

    protected $casts = ['done_on' => 'date', 'completed' => 'boolean'];
}
