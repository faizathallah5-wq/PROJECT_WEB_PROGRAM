<?php
namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Payment;
use App\Models\Item;
use App\Services\MidtransService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class BookingController extends Controller
{
    protected $midtransService;

    public function __construct(MidtransService $midtransService)
    {
        $this->midtransService = $midtransService;
    }

    public function show($id)
    {
        $booking = Booking::with('item')->where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();
        return view('bookings.show', compact('booking'));
    }

    public function create(Request $request)
    {
        $request->validate([
            'item_id'    => 'required|exists:items,id',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date'   => 'required|date|after_or_equal:start_date',
        ]);

        $item = Item::findOrFail($request->item_id);
        $start = Carbon::parse($request->start_date);
        $end   = Carbon::parse($request->end_date);
        $days  = max(1, $start->diffInDays($end));

        $totalPrice = $item->rental_price_per_day * $days;
        
        // ✅ DIPERBAIKI: Hitung DP 30% dan Deposit dengan BENAR
        $dpAmount = $totalPrice * 0.30; 
        $depositAmount = $item->deposit_amount ?? 0;

        $booking = Booking::create([
            'user_id'          => Auth::id(),
            'item_id'          => $item->id,
            'start_date'       => $request->start_date,
            'end_date'         => $request->end_date,
            'total_rent_price' => $totalPrice,
            'dp_amount'        => $dpAmount,        // ✅ DIPERBAIKI
            'deposit_amount'   => $depositAmount,   // ✅ DIPERBAIKI (sebelumnya tidak ada!)
            'status'           => 'pending',
            'payment_status'   => 'unpaid',
        ]);

        return redirect()->route('booking.show', $booking->id)
            ->with('success', 'Booking berhasil dibuat! Silakan lakukan pembayaran.');
    }

    public function pay($id)
    {
        $booking = Booking::with(['item', 'user'])->findOrFail($id);

        if ($booking->user_id !== Auth::id()) abort(403, 'Unauthorized.');
        if (!in_array($booking->payment_status, ['unpaid', 'pending'])) {
            return redirect()->route('booking.show', $id)->with('error', 'Pembayaran sudah diproses.');
        }

        try {
            $snapToken = $this->midtransService->createSnapToken($booking);
            return view('bookings.payment', compact('booking', 'snapToken'));
        } catch (\Exception $e) {
            Log::error('Midtrans Snap Error: ' . $e->getMessage());
            return redirect()->route('booking.show', $id)->with('error', 'Gagal membuat pembayaran.');
        }
    }

    public function notification(Request $request)
    {
        $serverKey = config('services.midtrans.server_key') ?? env('MIDTRANS_SERVER_KEY');
        \Midtrans\Config::$serverKey = $serverKey;
        \Midtrans\Config::$isProduction = (bool) config('services.midtrans.is_production', false);
        \Midtrans\Config::$isSanitized = true;

        try {
            $notif = new \Midtrans\Notification();
            $transactionStatus = $notif->transaction_status;
            $fraudStatus = $notif->fraud_status ?? null;
            $orderId = $notif->order_id; 

            $parts = explode('-', $orderId);
            $bookingId = (count($parts) >= 2) ? $parts[1] : str_replace('BOOKING-', '', $orderId);
            
            $booking = Booking::findOrFail($bookingId);

            $paymentStatus = 'pending';
            if ($transactionStatus == 'capture') {
                $paymentStatus = ($fraudStatus == 'accept') ? 'verified' : 'challenge';
            } elseif ($transactionStatus == 'settlement') {
                $paymentStatus = 'verified';
            } elseif (in_array($transactionStatus, ['cancel', 'deny', 'expire'])) {
                $paymentStatus = 'failed';
            }

            Payment::updateOrCreate(
                ['booking_id' => $booking->id, 'midtrans_transaction_id' => $notif->transaction_id],
                [
                    'amount' => $notif->gross_amount,
                    'payment_type' => $notif->payment_type ?? 'midtrans',
                    'status' => $paymentStatus,
                ]
            );

            if ($paymentStatus === 'verified') {
                $booking->update([
                    'status' => 'active', 
                    'payment_status' => 'settlement',
                    'payment_method' => $notif->payment_type,
                    'transaction_id' => $notif->transaction_id,
                ]);
            } elseif (in_array($transactionStatus, ['cancel', 'deny', 'expire'])) {
                $booking->update(['status' => 'cancelled', 'payment_status' => 'failed']);
            }

            return response()->json(['status' => 'success']);
        } catch (\Exception $e) {
            Log::error('Midtrans Webhook Failed: ' . $e->getMessage());
            return response()->json(['status' => 'error'], 500);
        }
    }

    /**
     * ✅ METHOD BARU: Cek Status Manual untuk Localhost
     */
    public function checkPaymentStatus($id)
    {
        $booking = Booking::with('item')->where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if ($booking->payment_status == 'settlement') {
            return redirect()->route('booking.show', $id)
                ->with('info', 'Pembayaran sudah lunas.');
        }

        \Midtrans\Config::$serverKey = config('services.midtrans.server_key');
        \Midtrans\Config::$isProduction = false;

        try {
            $orderId = 'BOOKING-' . $booking->id;
            $status = \Midtrans\Transaction::status($orderId);

            Log::info('Midtrans Status Check:', ['order_id' => $orderId, 'status' => $status->transaction_status]);

            if (in_array($status->transaction_status, ['settlement', 'capture'])) {
                $booking->update([
                    'status' => 'paid',
                    'payment_status' => 'settlement',
                    'payment_method' => $status->payment_type ?? null,
                    'transaction_id' => $status->transaction_id ?? null,
                ]);

                Payment::updateOrCreate(
                    ['booking_id' => $booking->id, 'midtrans_transaction_id' => $status->transaction_id],
                    [
                        'amount' => $status->gross_amount,
                        'payment_type' => $status->payment_type ?? 'midtrans',
                        'status' => 'verified',
                    ]
                );

                return redirect()->route('booking.show', $id)
                    ->with('success', '✅ Status berhasil diperbarui!');
            }

            return redirect()->route('booking.show', $id)
                ->with('info', 'Status Midtrans: ' . $status->transaction_status);

        } catch (\Exception $e) {
            Log::error('Check Payment Error: ' . $e->getMessage());
            return redirect()->route('booking.show', $id)
                ->with('error', '❌ Gagal cek: ' . $e->getMessage());
        }
    }

    public function returnItem(Request $request, $id)
    {
        $booking = Booking::findOrFail($id);

        if (Auth::id() !== $booking->user_id && Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized.');
        }

        $booking->status = 'returned';
        $booking->return_date = now();
        $booking->save();

        if ($booking->item) {
            $booking->item->update(['is_available' => true]);
        }

        return redirect()->route('booking.show', $booking->id)
            ->with('success', 'Barang berhasil dikembalikan.');
    }

    /**
     * Daftar booking milik user yang sedang login
     */
    public function myBookings()
    {
        $bookings = Booking::with(['item'])
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('bookings.my-bookings', compact('bookings'));
    }
}