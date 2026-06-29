<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function catalog(Request $request)
    {
        $query = Item::with('category'); // Eager load category

        // Filter kategori berdasarkan category_id
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // Search
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Sort
        if ($request->filled('sort')) {
            switch ($request->sort) {
                case 'price_low':
                    $query->orderBy('rental_price_per_day', 'asc');
                    break;
                case 'price_high':
                    $query->orderBy('rental_price_per_day', 'desc');
                    break;
                case 'newest':
                default:
                    $query->orderBy('created_at', 'desc');
                    break;
            }
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $items = $query->paginate(12)->withQueryString();

        return view('items.catalog', compact('items'));
    }

    public function show($id)
    {
        // Tambahkan with('category') agar di view bisa panggil $item->category->name
        $item = Item::with('category')->findOrFail($id);
        
        // PERBAIKAN: Gunakan category_id, bukan category
        $relatedItems = Item::with('category')
            ->where('category_id', $item->category_id) 
            ->where('id', '!=', $id)
            ->where('stock', '>', 0)
            ->limit(4)
            ->get();

        return view('items.show', compact('item', 'relatedItems'));
    }

    public function deals()
    {
        // Tambahkan with('category') untuk optimasi
        $items = Item::with('category')
            ->where('rental_price_per_day', '<', 100000)
            ->where('stock', '>', 0)
            ->orderBy('rental_price_per_day', 'asc')
            ->paginate(12);

        return view('items.deals', compact('items'));
    }
}