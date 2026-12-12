<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cv extends Model
{
    protected $fillable = ['title', 'language', 'personal_info', 'summary'];

    protected $casts = ['personal_info' => 'array'];
}
