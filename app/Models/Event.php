<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Event extends Model
{
    use HasFactory;

    
    protected $guarded = [];

    
    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    
    public function place()
    {
        return $this->belongsTo(Place::class);
    }

    
    public function getIsActiveAttribute()
    {
        return Carbon::now()->between($this->start_date, $this->end_date);
    }
}