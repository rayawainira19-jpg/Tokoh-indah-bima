<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index()
    {
        return view('owner.categories', [
            'categories' => Category::withCount('products')->orderBy('sort_order')->get(),
        ]);
    }

    public function store(Request $request)
    {
        Category::create($this->data($request));

        return back()->with('success', 'Kategori ditambahkan.');
    }

    public function update(Request $request, Category $category)
    {
        $category->update($this->data($request, $category));

        return back()->with('success', 'Kategori diperbarui.');
    }

    public function destroy(Category $category)
    {
        // Produk yang sudah dihapus (soft delete) juga masih terikat pada kategorinya.
        if ($category->products()->withTrashed()->exists()) {
            return back()->withErrors(['name' => 'Kategori yang pernah memiliki produk tidak bisa dihapus.']);
        }

        $category->delete();

        return back()->with('success', 'Kategori dihapus.');
    }

    private function data(Request $request, ?Category $category = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:60', Rule::unique('categories')->ignore($category?->id)],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
        ]);

        $slug = Str::slug($data['name']);

        if (Category::where('slug', $slug)->whereKeyNot($category?->id ?? 0)->exists()) {
            $slug .= '-'.Str::lower(Str::random(4));
        }

        return ['name' => $data['name'], 'slug' => $slug, 'sort_order' => $data['sort_order'] ?? 0];
    }
}
