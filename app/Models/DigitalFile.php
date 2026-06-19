<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DigitalFile extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'custom_name',
        'path',
        'extension',
        'size',
        'category_id',
        'location',
        'document_date',
        'tags',
        'description',
        'owner_name',
        'owner_identification',
    ];

    protected $casts = [
        'document_date' => 'date',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function getFormattedSizeAttribute()
    {
        $bytes = $this->size;
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        for ($i = 0; $bytes > 1024; $i++) {
            $bytes /= 1024;
        }
        return round($bytes, 2) . ' ' . $units[$i];
    }
}
