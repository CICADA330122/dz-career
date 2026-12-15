<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cv extends Model
{
    protected $fillable = ['title', 'language', 'personal_info', 'summary', 'template_id'];

    protected $casts = ['personal_info' => 'array'];

    public function sections()
    {
        return $this->hasMany(CvSection::class)->orderBy('sort_order')->orderBy('id');
    }
}
