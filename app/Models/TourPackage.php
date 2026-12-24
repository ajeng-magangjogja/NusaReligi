<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TourPackage extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'duration',
        'route',
        'price',
        'facilities',
        'exclusions',
        'is_published',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'price' => 'decimal:2',
    ];

    public function destinations()
    {
        return $this->belongsToMany(Destination::class, 'destination_package');
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }
}
