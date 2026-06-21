<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    use HasFactory;

    protected $fillable = [
        'reservation_id', 'ticket_code', 'qr_code_path', 'status', 'used_at',
    ];

    protected $casts = [
        'used_at' => 'datetime',
    ];

    public function reservation()
    {
        return $this->belongsTo(Reservation::class);
    }

    public static function generateTicketCode(): string
    {
        $random = strtoupper(substr(md5(uniqid()), 0, 8));
        return "TKT-{$random}";
    }
}