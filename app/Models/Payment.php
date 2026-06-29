<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'booking_id', 'amount', 'payment_type', 'payment_proof', 
        'status', 'midtrans_transaction_id'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function isVerified(): bool
    {
        return $this->status === 'success' || $this->status === 'verified';
    }

    public function scopeType($query, $type)
    {
        if ($type) {
            return $query->where('payment_type', $type);
        }
        return $query;
    }
}