<?php

namespace App\Models;

use App\Models\Ticket;
use App\Models\Payment;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_code', 'user_id', 'package_id', 'schedule_id',
        'num_persons', 'contact_name', 'contact_phone', 'contact_email',
        'institution', 'special_request', 'subtotal', 'tax_amount',
        'total_amount', 'status', 'qr_code_path', 'expires_at', 'checked_in_at',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'checked_in_at' => 'datetime',
        'subtotal' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function package()
    {
        return $this->belongsTo(Package::class);
    }

    public function schedule()
    {
        return $this->belongsTo(Schedule::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function ticket()
    {
        return $this->hasOne(Ticket::class);
    }


    public static function generateBookingCode(): string
    {
        $prefix = 'KP';
        $year = date('Y');
        $random = strtoupper(substr(md5(uniqid()), 0, 6));
        return "{$prefix}-{$year}-{$random}";
    }

    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'pending'    => '<span class="badge bg-warning text-dark">Menunggu Pembayaran</span>',
            'paid'       => '<span class="badge bg-info">Menunggu Konfirmasi</span>',
            'confirmed'  => '<span class="badge bg-primary">Dikonfirmasi</span>',
            'checked_in' => '<span class="badge bg-success">Check-In</span>',
            'completed'  => '<span class="badge bg-secondary">Selesai</span>',
            'cancelled'  => '<span class="badge bg-danger">Dibatalkan</span>',
            'expired'    => '<span class="badge bg-dark">Kadaluarsa</span>',
            default      => '<span class="badge bg-secondary">'.$this->status.'</span>',
        };
    }

    public function getFormattedTotalAttribute(): string
    {
        return 'Rp ' . number_format($this->total_amount, 0, ',', '.');
    }
    public function latestPayment()
{
    return $this->hasOne(Payment::class)->latestOfMany('id');
}
}