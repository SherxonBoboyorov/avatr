<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SeoMeta extends Model
{
    protected $fillable = [
        'page_path',
        'page_name',
        'title',
        'description',
        'keywords',
        'og_title',
        'og_description',
        'og_image',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
