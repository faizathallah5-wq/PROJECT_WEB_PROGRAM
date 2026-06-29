<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\ReturnLog;
use App\Models\User;
use App\Models\Category;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    /**
     * Admin Dashboard
     */
    public function dashboard()
    {
        $stats = [
            'total_items' => Item::count(),
            'active_bookings' => Booking::where('status', 'active')->count(),
            'pending_payments' => Payment::where('status', 'pending')->count(),
            'total_revenue' => Payment::where('status', 'verified')->sum('amount'),
        ];

        $recentBookings = Booking::with(['user', 'item'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentBookings'));
    }

    /**
     * Items Management - List
     */
    public function items()
    {
        $items = Item::orderBy('created_at', 'desc')->paginate(15);
        return view('admin.items', compact('items'));
    }

    /**
     * Items Management - Store
     */
    public function storeItem(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'required|string',
            'rental_price_per_day' => 'required|numeric|min:0',
            'deposit_amount' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->except('image');

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('items', 'public');
        }

        Item::create($data);

        return back()->with('success', 'Item berhasil ditambahkan.');
    }

    /**
     * Items Management - Update
     */
    public function updateItem(Request $request, $id)
    {
        $item = Item::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'required|string',
            'rental_price_per_day' => 'required|numeric|min:0',
            'deposit_amount' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->except('image');

        if ($request->hasFile('image')) {
            // Hapus gambar lama
            if ($item->image) {
                Storage::disk('public')->delete($item->image);
            }
            $data['image'] = $request->file('image')->store('items', 'public');
        }

        $item->update($data);

        return back()->with('success', 'Item berhasil diperbarui.');
    }

    /**
     * Items Management - Delete
     */
    public function deleteItem($id)
    {
        $item = Item::findOrFail($id);

        // Hapus gambar jika ada
        if ($item->image) {
            Storage::disk('public')->delete($item->image);
        }

        $item->delete();

        return back()->with('success', 'Item berhasil dihapus.');
    }

    /**
     * Bookings Management - List
     */
    public function bookings()
    {
        $bookings = Booking::with(['user', 'item'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('admin.bookings', compact('bookings'));
    }

    /**
     * Bookings Management - Update Status
     */
    public function updateBooking(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,active,returned,completed',
        ]);

        $booking = Booking::findOrFail($id);
        $booking->status = $request->status;
        $booking->save();

        return back()->with('success', 'Status booking berhasil diperbarui.');
    }

    /**
     * Payments Management - List
     */
    public function payments()
    {
        $payments = Payment::with(['booking.user', 'booking.item'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('admin.payments', compact('payments'));
    }

    /**
     * Payments Management - Update Status
     */
    public function updatePayment(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,verified,failed',
        ]);

        $payment = Payment::findOrFail($id);
        $payment->status = $request->status;
        $payment->save();

        // Jika payment verified, update booking status
        if ($request->status === 'verified') {
            $booking = $payment->booking;
            if ($booking->status === 'pending') {
                $booking->update(['status' => 'active']);
            }
        }

        return back()->with('success', 'Status pembayaran berhasil diperbarui.');
    }

    /**
     * Returns Management - List
     */
    public function returns()
    {
        $returns = ReturnLog::with(['booking.user', 'booking.item'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('admin.returns', compact('returns'));
    }

    /**
     * Returns Management - Update
     */
    public function updateReturn(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending_inspection,inspected,resolved',
            'admin_notes' => 'nullable|string',
            'fine_amount' => 'nullable|numeric|min:0',
        ]);

        $returnLog = ReturnLog::findOrFail($id);
        $returnLog->status = $request->status;
        $returnLog->admin_notes = $request->admin_notes;
        $returnLog->fine_amount = $request->fine_amount ?? 0;
        $returnLog->save();

        // Update booking jika resolved
        $booking = $returnLog->booking;
        
        if ($request->status === 'resolved') {
            $booking->update([
                'status' => 'completed',
                'late_fee' => $request->fine_amount ?? 0,
                'is_deposit_returned' => true,
                'condition_notes' => $request->admin_notes,
            ]);

            // Kembalikan stok
            $booking->item->increment('stock');
        }

        return back()->with('success', 'Return log berhasil diperbarui.');
    }
    public function categories()
    {
        $categories = Category::withCount('items')->orderBy('name')->get();
        return view('admin.categories', compact('categories'));
    }

    /**
     * Categories Management - Store
     */
    public function storeCategory(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
            'icon' => 'nullable|string|max:50',
            'description' => 'nullable|string',
        ]);

        Category::create($request->all());

        return back()->with('success', 'Kategori berhasil ditambahkan.');
    }

    /**
     * Categories Management - Update
     */
    public function updateCategory(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $id,
            'icon' => 'nullable|string|max:50',
            'description' => 'nullable|string',
        ]);

        $category->update($request->all());

        return back()->with('success', 'Kategori berhasil diperbarui.');
    }

    /**
     * Categories Management - Delete
     */
    public function deleteCategory($id)
    {
        $category = Category::findOrFail($id);

        // Check jika ada item yang menggunakan kategori ini
        if ($category->items()->count() > 0) {
            return back()->withErrors(['error' => 'Tidak dapat menghapus kategori yang masih memiliki item.']);
        }

        $category->delete();

        return back()->with('success', 'Kategori berhasil dihapus.');
    }
    /**
     * Get categories as JSON (untuk AJAX)
     */
    /**
 * Get categories as JSON (untuk AJAX)
 */
    public function getCategoriesJson()
    {
        $categories = Category::withCount('items')->orderBy('name')->get();
        return response()->json($categories);
    }

    /**
     * Categories Management - Store (JSON response)
     */
    public function storeCategoryJson(Request $request)
    {
        try {
            $request->validate([
                'name' => 'required|string|max:255|unique:categories,name',
                'icon' => 'nullable|string|max:50',
                'description' => 'nullable|string',
            ]);

            $category = Category::create($request->all());
            $category->loadCount('items');

            return response()->json([
                'success' => true,
                'message' => 'Kategori berhasil ditambahkan',
                'category' => $category
            ], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Categories Management - Update (JSON response)
     */
    public function updateCategoryJson(Request $request, $id)
    {
        try {
            $category = Category::findOrFail($id);

            $request->validate([
                'name' => 'required|string|max:255|unique:categories,name,' . $id,
                'icon' => 'nullable|string|max:50',
                'description' => 'nullable|string',
            ]);

            $category->update($request->all());
            $category->loadCount('items');

            return response()->json([
                'success' => true,
                'message' => 'Kategori berhasil diupdate',
                'category' => $category
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Categories Management - Delete (JSON response)
     */
    public function deleteCategoryJson($id)
    {
        try {
            $category = Category::findOrFail($id);
            
            // Check jika ada item yang menggunakan kategori ini
            if ($category->items()->count() > 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak dapat menghapus kategori yang masih memiliki item.'
                ], 422);
            }
            
            $category->delete();

            return response()->json([
                'success' => true,
                'message' => 'Kategori berhasil dihapus'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    public function ktpVerification()
    {
        // Ambil user yang sudah upload KTP (ktp_image ada) tapi belum diverifikasi (ktp_verified_at null)
        $users = User::whereNotNull('ktp_image')
                     ->whereNull('ktp_verified_at')
                     ->paginate(10);

        return view('admin.ktp-verification', compact('users'));
    }

    /**
     * Approve / Setujui KTP User
     */
    public function approveKtp($id)
    {
        $user = User::findOrFail($id);
        $user->update([
            'ktp_verified_at' => now(),
        ]);

        return redirect()->route('admin.ktp-verification')->with('success', 'KTP atas nama ' . $user->name . ' berhasil diverifikasi.');
    }

    /**
     * Reject / Tolak KTP User
     */
    public function rejectKtp($id)
    {
        $user = User::findOrFail($id);
        $user->update([
            'ktp_verified_at' => null,
            'ktp_image' => null, // Hapus gambar agar user bisa upload ulang
        ]);

        return redirect()->route('admin.ktp-verification')->with('success', 'KTP ditolak. User diminta untuk upload ulang.');
    }
}