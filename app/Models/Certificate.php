<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Certificate extends Model
{
    protected $fillable = [
        'title',
        'issuer',
        'slug',
        'issued_at',
        'description',
        'credential_url',
        'image_url',
        'is_featured',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'issued_at' => 'date',
            'is_featured' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Certificate $certificate): void {
            if (! $certificate->slug) {
                $certificate->slug = Str::slug($certificate->title);
            }
        });
    }
}
