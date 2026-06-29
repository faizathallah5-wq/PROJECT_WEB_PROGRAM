<?php
namespace App\Services;

use Midtrans\Config;
use Midtrans\Snap;

class MidtransService
{
    public function __construct()
    {
        Config::$serverKey    = config('services.midtrans.server_key');
        Config::$isProduction = config('services.midtrans.is_production');
        Config::$isSanitized  = config('services.midtrans.is_sanitized');
        Config::$is3ds        = config('services.midtrans.is_3ds');
    }

    public function createSnapToken($booking)
    {
        // Hitung total DP + Deposit
        $amount = (int) ($booking->dp_amount + $booking->deposit_amount);
        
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
                    'id'       => 'DP-' . $booking->id,
                    'price'    => (int) $booking->dp_amount,
                    'quantity' => 1,
                    'name'     => 'DP Sewa: ' . $booking->item->name,
                ],
                [
                    'id'       => 'DEP-' . $booking->id,
                    'price'    => (int) $booking->deposit_amount,
                    'quantity' => 1,
                    'name'     => 'Deposit: ' . $booking->item->name,
                ],
            ],
        ];

        try {
            return Snap::getSnapToken($transaction);
        } catch (\Exception $e) {
            throw new \Exception('Midtrans Error: ' . $e->getMessage());
        }
    }
}