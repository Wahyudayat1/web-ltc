<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Column extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'excerpt',
        'content',
        'image',
        'published_date',
        'is_active',
    ];

    protected $casts = [
        'published_date' => 'date',
        'is_active' => 'boolean',
    ];

    /**
     * Boot method untuk auto-generate slug
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($column) {
            if (empty($column->slug)) {
                $column->slug = Str::slug($column->title);
            }
        });

        static::updating(function ($column) {
            if ($column->isDirty('title') && empty($column->slug)) {
                $column->slug = Str::slug($column->title);
            }
        });
    }

    /**
     * Scope untuk kolom yang aktif
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope untuk urutan berdasarkan tanggal publish
     */
    public function scopeLatest($query)
    {
        return $query->orderBy('published_date', 'desc');
    }

    /**
     * Get formatted date
     */
    public function getFormattedDateAttribute()
    {
        return $this->published_date->translatedFormat('d F Y');
    }
}
