<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Property extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'slug',
        'description',
        'price',
        'land_area',
        'building_area',
        'bedrooms',
        'bathrooms',
        'floors',
        'address',
        'city',
        'province',
        'postal_code',
        'latitude',
        'longitude',
        'listing_status',
        'verification_status',
        'rejection_reason',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'land_area' => 'decimal:2',
            'building_area' => 'decimal:2',
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
            'published_at' => 'datetime',
        ];
    }

    // Pemilik properti
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Kategori properti
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Foto properti
    public function images()
    {
        return $this->hasMany(PropertyImage::class);
    }

    // Favorit
    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }

    // Calon pembeli
    public function inquiries()
    {
        return $this->hasMany(Inquiry::class);
    }

    // Riwayat verifikasi
    public function verifications()
    {
        return $this->hasMany(PropertyVerification::class);
    }
}