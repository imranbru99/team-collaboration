<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HuddleNote extends Model
{
    protected $table = 'huddle_notes';

    protected $fillable = ['decision', 'who', 'on_date', 'detail'];

    protected $casts = ['on_date' => 'date'];
}
