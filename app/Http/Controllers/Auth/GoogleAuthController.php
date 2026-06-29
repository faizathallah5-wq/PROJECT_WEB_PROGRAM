<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Str;

class GoogleAuthController extends Controller
{
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    public function callback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();

            // Cek apakah user sudah ada
            $user = User::where('email', $googleUser->getEmail())->first();

            if (!$user) {
                // Register otomatis jika belum ada
                $user = User::create([
                    'name' => $googleUser->getName(),
                    'email' => $googleUser->getEmail(),
                    'password' => bcrypt(Str::random(24)), // Password random
                    'google_id' => $googleUser->getId(), // Pastikan ada kolom ini
                    'avatar' => $googleUser->getAvatar(), // Opsional
                ]);
            } else {
                // Update google_id jika belum ada
                if (!$user->google_id) {
                    $user->update([
                        'google_id' => $googleUser->getId(),
                    ]);
                }
            }

            // Login user
            Auth::login($user, true); // true = remember me

            // Redirect ke halaman home atau dashboard
            return redirect()->intended('/'); // atau '/dashboard'

        } catch (\Exception $e) {
            // Jika ada error, redirect kembali ke login dengan pesan error
            return redirect()->route('login')
                ->with('error', 'Login gagal: ' . $e->getMessage());
        }
    }
}