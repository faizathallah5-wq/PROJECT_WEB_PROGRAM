<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     * (Tambahkan kolom phone, address, role, dll agar bisa diisi massal)
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'google_id',
        'avatar',
        'phone',
        'address',
        'role',
        'ktp_image',
        'ktp_verified_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'ktp_verified_at' => 'datetime',
    ];

    // ==========================================
    // ROLE CHECKING METHODS
    // ==========================================

    /**
     * Cek apakah user adalah Admin
     */
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    /**
     * Cek apakah user adalah Customer
     * (Perhatikan huruf 'C' besar pada 'Customer' sesuai dengan ENUM di database Anda)
     */
    public function isCustomer()
    {
        return $this->role === 'Customer'; 
    }

    /**
     * Cek apakah user adalah Tenant
     */
    public function isTenant()
    {
        return $this->role === 'tenant';
    }
}