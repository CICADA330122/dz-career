<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CvSection extends Model
{
    public const TYPES = [
        'education' => 'Formation',
        'experience' => 'Expérience',
        'projects' => 'Projets',
        'skills' => 'Compétences',
        'languages' => 'Langues',
        'certifications' => 'Certifications',
    ];

    protected $fillable = ['section_type', 'title', 'content'];

    protected $casts = ['content' => 'array'];
}
