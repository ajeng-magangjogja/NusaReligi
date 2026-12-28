<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Destination extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'slug', 'figure_name', 'description', 'history',
        'opening_hours', 'maps_url',
        'location', 'city', 'province', 'island', 'category',
        'image', 'gallery', 'is_published',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'gallery' => 'array',
    ];

    protected $appends = ['image_url'];

    public function getImageUrlAttribute(): ?string
    {
        if (!$this->image) {
            return null;
        }
        if (preg_match('#^https?://#i', $this->image)) {
            return $this->image;
        }
        // public path (e.g. images/destinations/xxx.svg)
        if (file_exists(public_path($this->image))) {
            return asset($this->image);
        }
        // legacy storage path (e.g. destinations/xxx.jpg)
        if (file_exists(storage_path('app/public/' . $this->image))) {
            return asset('storage/' . $this->image);
        }
        return null;
    }

    public function deleteImageFile(): void
    {
        if (!$this->image) {
            return;
        }
        foreach ([public_path($this->image), storage_path('app/public/' . $this->image)] as $path) {
            if (is_file($path)) {
                @unlink($path);
            }
        }
    }

    public function deleteGalleryFiles(): void
    {
        if (empty($this->gallery) || !is_array($this->gallery)) {
            return;
        }
        foreach ($this->gallery as $img) {
            foreach ([public_path($img), storage_path('app/public/' . $img)] as $path) {
                if (is_file($path)) {
                    @unlink($path);
                }
            }
        }
    }

    public function tourPackages()
    {
        return $this->belongsToMany(TourPackage::class, 'destination_package');
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }
}