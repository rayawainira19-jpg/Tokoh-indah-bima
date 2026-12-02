<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Promotion;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function home()
    {
        return view('public.home', [
            'favorites' => Product::with('images')->where('is_featured', true)->orderable()->orderBy('name')->limit(6)->get(),
            'categories' => Category::withCount('products')->orderBy('sort_order')->get(),
            'promotions' => Promotion::running()->orderBy('ends_at')->get(),
            'testimonials' => Testimonial::with('user')->where('is_approved', true)->latest()->limit(3)->get(),
        ]);
    }

    public function about()
    {
        return view('public.about');
    }

    public function menu(Request $request)
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'string', 'max:80'],
            'max_price' => ['nullable', 'integer', 'min:0'],
            'available' => ['nullable', 'boolean'],
            'sort' => ['nullable', 'in:name,price_asc,price_desc,newest,popular'],
        ]);

        $query = Product::with(['images', 'category'])
            ->when($filters['q'] ?? null, fn ($q, $term) => $q->where('name', 'like', '%'.$term.'%'))
            ->when($filters['category'] ?? null, fn ($q, $slug) => $q->whereHas('category', fn ($c) => $c->where('slug', $slug)))
            ->when($filters['max_price'] ?? null, fn ($q, $price) => $q->where('price', '<=', $price))
            ->when($filters['available'] ?? false, fn ($q) => $q->orderable());

        match ($filters['sort'] ?? 'name') {
            'price_asc' => $query->orderBy('price'),
            'price_desc' => $query->orderByDesc('price'),
            'newest' => $query->latest(),
            'popular' => $query->orderByDesc(
                OrderItem::selectRaw('COALESCE(SUM(quantity), 0)')->whereColumn('order_items.product_id', 'products.id')
            ),
            default => $query->orderBy('name'),
        };

        return view('public.menu', [
            'products' => $query->paginate(12)->withQueryString(),
            'categories' => Category::orderBy('sort_order')->get(),
            'filters' => $filters,
        ]);
    }

    public function product(Product $product)
    {
        return view('public.product', ['product' => $product->load(['images', 'category'])]);
    }
}
