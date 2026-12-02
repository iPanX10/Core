<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(Request $request): View
    {
        $query = Product::query()->with('category');

        // Pencarian berdasarkan nama atau deskripsi
        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Filter berdasarkan slug kategori
        if ($request->filled('category')) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->input('category'));
            });
        }

        // Urutkan berdasarkan harga efektif (memperhitungkan diskon aktif) atau terbaru
        match ($request->input('sort')) {
            'price_asc' => $query->orderByRaw('CASE WHEN discount_active = 1 AND discount_percentage > 0 THEN price * (1 - discount_percentage / 100) ELSE price END ASC'),
            'price_desc' => $query->orderByRaw('CASE WHEN discount_active = 1 AND discount_percentage > 0 THEN price * (1 - discount_percentage / 100) ELSE price END DESC'),
            default => $query->latest(),
        };

        $products = $query->get();
        $categories = Category::withCount('products')->orderBy('name')->get();

        return view('home.index', compact('products', 'categories'));
    }
}