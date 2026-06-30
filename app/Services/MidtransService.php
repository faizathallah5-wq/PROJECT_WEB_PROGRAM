<?php
namespace App\Services;

use App\Models\Booking;
use Midtrans\Config;
use Midtrans\Snap;

class MidtransService
{
    public function __construct()
    {
        Config::$serverKey    = config('services.midtrans.server_key');
        Config::$isProduction = (bool) config('services.midtrans.is_production');
        Config::$isSanitized  = (bool) config('services.midtrans.is_sanitized');
        Config::$is3ds        = (bool) config('services.midtrans.is_3ds');
    }

    public function createSnapToken(Booking $booking): string
    {
        $amount = (int) $booking->total_rent_price;

        $transaction = [
            'transaction_details' => [
                'order_id'     => 'BOOKING-' . $booking->id,
                'gross_amount' => $amount,
            ],
            'customer_details' => [
                'first_name' => $booking->user->name ?? 'Customer',
                'email'      => $booking->user->email ?? '',
            ],
            'item_details' => [
                [
                    'id'       => 'RENT-' . $booking->id,
                    'price'    => $amount,
                    'quantity' => 1,
                    'name'     => 'Sewa: ' . ($booking->item->name ?? 'Item'),
                ],
            ],
        ];

        try {
            return Snap::getSnapToken($transaction);
        } catch (\Exception $e) {
            throw new \RuntimeException('Midtrans Error: ' . $e->getMessage(), previous: $e);
        }
    }
}