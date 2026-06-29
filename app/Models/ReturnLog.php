<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReturnLog extends Model
{
    protected $fillable = [
        'booking_id',
        'return_date',
        'tenant_photo_proof',
        'admin_notes',
        'fine_amount',
        'status',
    ];

    protected $casts = [
        'return_date' => 'date',
        'fine_amount' => 'decimal:2',
    ];

    // Relasi
    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    // Check jika sudah diinspeksi
    public function isInspected(): bool
    {
        return in_array($this->status, ['inspected', 'resolved']);
    }

    // Check jika sudah resolved
    public function isResolved(): bool
    {
        return $this->status === 'resolved';
    }
}