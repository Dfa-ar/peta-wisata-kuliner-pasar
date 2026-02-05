<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Place extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'description',
        'address',
        'latitude',
        'longitude',
        'opening_hours',
        'image',
    ];

    
    protected $casts = [
        'latitude' => 'float',
        'longitude' => 'float',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class)->latest();
    }

    
    public function getAverageRatingAttribute()
    {
        return $this->reviews()->avg('rating') ?? 0;
    }

    
    public function favoritedBy(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'favorites', 'place_id', 'user_id')
                    ->withTimestamps();
    }

    
    /**
     * Relasi: Tempat punya banyak Event (Semua history).
     */
    public function events(): HasMany
    {
        return $this->hasMany(Event::class);
    }

    /**
     * Relasi Khusus: Hanya mengambil Event yang SEDANG BERLANGSUNG.
     * Logic: Ambil event dimana tanggal berakhirnya (end_date) >= Hari ini.
     * Diurutkan dari yang tanggal mulainya paling dekat.
     */
    public function activeEvents(): HasMany
    {
        return $this->hasMany(Event::class)
                    ->where('end_date', '>=', now()) // Filter tanggal
                    ->orderBy('start_date', 'asc');  // Urutkan
    }

    public function place()
    {
        return $this->belongsTo(Place::class);
    }
}