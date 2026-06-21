<?php

namespace App\Models;

use App\Models\Schedule;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'slug', 'description', 'facilities', 'itinerary',
        'price_per_person', 'min_persons', 'max_persons', 'duration_hours',
        'image', 'category', 'is_active',
    ];

    protected $casts = [
        'price_per_person' => 'decimal:2',
        'is_active' => 'boolean',
        'facilities' => 'array',
        'itinerary' => 'array',
    ];

    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }

    public function getFormattedPriceAttribute(): string
    {
        return 'Rp ' . number_format($this->price_per_person, 0, ',', '.');
    }

    public function getAvailableSchedules()
    {
        return $this->schedules()
            ->where('visit_date', '>=', today())
            ->where('status', 'open')
            ->orderBy('visit_date')
            ->get();
    }
}