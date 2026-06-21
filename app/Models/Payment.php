<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
    'reservation_id',
    'payment_code',
    'midtrans_order_id',
    'midtrans_transaction_id',
    'amount',
    'payment_method',
    'proof_image',
    'status',
    'payment_data',
    'snap_token',
    'paid_at',
    'expired_at',
];

    protected $casts = [
        'amount' => 'decimal:2',
        'payment_data' => 'array',
        'paid_at' => 'datetime',
        'expired_at' => 'datetime',
    ];

    public function reservation()
    {
        return $this->belongsTo(Reservation::class);
    }

    public static function generatePaymentCode(): string
    {
        $random = strtoupper(substr(md5(uniqid()), 0, 8));
        return "PAY-{$random}";
    }

    public function getPaymentMethodLabelAttribute(): string
    {
        return match($this->payment_method) {
            'bca_va'    => 'BCA Virtual Account',
            'bni_va'    => 'BNI Virtual Account',
            'bri_va'    => 'BRI Virtual Account',
            'mandiri_va'=> 'Mandiri Virtual Account',
            'gopay'     => 'GoPay',
            'shopeepay' => 'ShopeePay',
            'qris'      => 'QRIS',
            'credit_card' => 'Kartu Kredit',
            default     => $this->payment_method ?? '-',
        };
    }
}