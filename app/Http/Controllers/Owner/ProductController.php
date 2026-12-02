<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductRequest;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        return view('owner.products.index', [
            'products' => Product::with(['category', 'images'])
                ->when($request->query('q'), fn ($q, $term) => $q->where('name', 'like', '%'.$term.'%'))
                ->orderBy('name')->paginate(20)->withQueryString(),
        ]);
    }

    public function create()
    {
        return $this->form(new Product);
    }

    public function edit(Product $product)
    {
        return $this->form($product->load('images'));
    }

    public function store(ProductRequest $request)
    {
        $product = Product::create($this->data($request));
        $this->savePhotos($request, $product);

        return redirect()->route('owner.products.index')->with('success', 'Produk ditambahkan.');
    }

    public function update(ProductRequest $request, Product $product)
    {
        $product->update($this->data($request));
        $this->savePhotos($request, $product);

        return redirect()->route('owner.products.index')->with('success', 'Produk diperbarui.');
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return back()->with('success', 'Produk dihapus. Riwayat transaksi tetap tersimpan.');
    }

    public function destroyImage(ProductImage $image)
    {
        Storage::disk('public')->delete($image->path);
        $image->delete();

        return back()->with('success', 'Foto dihapus.');
    }

    private function form(Product $product)
    {
        return view('owner.products.form', [
            'product' => $product,
            'categories' => Category::orderBy('sort_order')->get(),
        ]);
    }

    private function data(ProductRequest $request): array
    {
        $data = $request->safe()->except('photos');
        $data['is_available'] = $request->boolean('is_available');
        $data['is_featured'] = $request->boolean('is_featured');

        return $data;
    }

    private function savePhotos(ProductRequest $request, Product $product): void
    {
        foreach ($request->file('photos', []) as $photo) {
            $product->images()->create(['path' => $photo->store('products', 'public')]);
        }
    }
}
