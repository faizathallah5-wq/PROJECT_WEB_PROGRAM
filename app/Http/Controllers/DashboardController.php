<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        $bookings = Booking::with('item')
            ->where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $stats = [
            'total_bookings' => Booking::where('user_id', $user->id)->count(),
            'active_bookings' => Booking::where('user_id', $user->id)->where('status', 'active')->count(),
            'completed_bookings' => Booking::where('user_id', $user->id)->where('status', 'completed')->count(),
            'pending_bookings' => Booking::where('user_id', $user->id)->where('status', 'pending')->count(),
        ];

        return view('dashboard.index', compact('user', 'bookings', 'stats'));
    }

    public function profile()
    {
        return view('dashboard.profile', ['user' => Auth::user()]);
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'password' => 'nullable|min:6|confirmed',
            'ktp_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $user->name = $request->name;
        $user->phone = $request->phone;
        $user->address = $request->address;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        // Handle KTP upload
        if ($request->hasFile('ktp_image')) {
            // Hapus KTP lama jika ada
            if ($user->ktp_image) {
                Storage::disk('public')->delete($user->ktp_image);
            }
            
            $user->ktp_image = $request->file('ktp_image')->store('ktp_images', 'public');
            
            // Reset verifikasi jika upload KTP baru (jika kolom ktp_verified_at ada)
            if (Schema::hasColumn('users', 'ktp_verified_at')) {
                $user->ktp_verified_at = null;
            }
        }

        $user->save();

        return back()->with('success', 'Profil berhasil diperbarui.');
    }
}