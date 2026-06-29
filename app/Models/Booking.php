<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Booking extends Model
{
    protected $fillable = [
        'user_id', 'item_id', 'start_date', 'end_date', 
        'total_rent_price', 'dp_amount', 'deposit_amount', 
        'status', 'payment_status', 'payment_method', 'transaction_id', 
        'returned_at', 'late_fee'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'returned_at' => 'datetime',
        'total_rent_price' => 'decimal:2',
        'dp_amount' => 'decimal:2',
        'deposit_amount' => 'decimal:2',
        'late_fee' => 'decimal:2',
    ];

    // Relasi
    public function user() { return $this->belongsTo(User::class); }
    public function item() { return $this->belongsTo(Item::class); }
    public function payments() { return $this->hasMany(Payment::class); }
    public function returnLog() { return $this->hasOne(ReturnLog::class); }

    // Hitung durasi sewa (minimal 1 hari)
    public function getDurationDays(): int
    {
        return max(1, Carbon::parse($this->start_date)->diffInDays(Carbon::parse($this->end_date)));
    }

    // Cek apakah sudah terlambat
    public function isLate(): bool
    {
        $endDate = Carbon::parse($this->end_date)->endOfDay();
        $checkDate = $this->returned_at ? Carbon::parse($this->returned_at) : Carbon::now();
        return $checkDate->gt($endDate);
    }

    // Hitung hari keterlambatan
    public function getLateDays(): int
    {
        if (!$this->isLate()) return 0;
        $endDate = Carbon::parse($this->end_date)->endOfDay();
        $checkDate = $this->returned_at ? Carbon::parse($this->returned_at) : Carbon::now();
        return max(0, $checkDate->diffInDays($endDate, false));
    }

    // Total kewajiban bayar (Sewa + Deposit + Denda)
    public function getTotalObligation(): float
    {
        return (float) $this->total_rent_price + (float) $this->deposit_amount + (float) $this->late_fee;
    }
    
    // Cek apakah DP + Deposit sudah lunas
    public function isInitialPaymentPaid(): bool
    {
        return in_array($this->payment_status, ['dp_paid', 'paid']);
    }
}