<?php

namespace App\Models;

use App\Models\Reservation;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'package_id',
        'visit_date',
        'start_time',
        'end_time',
        'available_slots',
        'booked_slots',
        'status',
        'notes',
    ];

    protected $casts = [
        'visit_date' => 'date',
    ];

    public function package()
    {
        return $this->belongsTo(Package::class);
    }

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }

    public function getRemainingSlots()
    {
        return $this->available_slots - $this->booked_slots;
    }

    public function isAvailable($numPersons)
    {
        return $this->getRemainingSlots() >= $numPersons && $this->status !== 'closed';
    }

}
