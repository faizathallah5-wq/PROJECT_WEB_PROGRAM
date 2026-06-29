<?php
namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    // Menampilkan halaman upload bukti transfer (Fallback jika Midtrans gagal/tidak dipakai)
    public function create(string $id)
    {
        $booking = Booking::with('item')->findOrFail($id);
        
        if ($booking->user_id !== Auth::id() || $booking->payment_status !== 'unpaid') {
            abort(403, 'Akses tidak diizinkan atau pembayaran sudah diproses.');
        }

        $totalBill = $booking->dp_amount + $booking->deposit_amount;
        return view('payments.manual-form', compact('booking', 'totalBill'));
    }

    // Memproses foto bukti transfer yang diunggah
    public function store(Request $request, string $id)
    {
        $request->validate([
            'payment_proof' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ], [
            'payment_proof.required' => 'Mohon unggah foto bukti transfer.',
            'payment_proof.image' => 'File harus berupa gambar.',
            'payment_proof.max' => 'Ukuran foto maksimal 2MB.',
        ]);

        $booking = Booking::findOrFail($id);

        // Simpan foto ke storage/app/public/payments
        $imagePath = $request->file('payment_proof')->store('payments', 'public');

        // Rekam ke tabel payments dengan status pending (menunggu verifikasi admin)
        Payment::create([
            'booking_id' => $booking->id,
            'amount' => $booking->dp_amount + $booking->deposit_amount,
            'payment_type' => 'dp_deposit',
            'payment_proof' => $imagePath,
            'status' => 'pending', 
        ]);

        // Opsional: Update status booking agar admin tahu ada yang perlu dicek
        $booking->update(['status' => 'waiting_admin_verification']);

        return redirect()->route('booking.show', $booking->id)
            ->with('success', 'Bukti pembayaran berhasil diunggah! Mohon tunggu verifikasi dari Admin.');
    }
}