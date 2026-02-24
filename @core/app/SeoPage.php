<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class SeoPage extends Model
{
    protected $fillable = [
        'page_key',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'og_image',
        'noindex',
    ];

    protected $casts = [
        'noindex' => 'boolean',
    ];
}
