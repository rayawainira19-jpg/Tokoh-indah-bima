<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Promotion;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PromotionController extends Controller
{
    public function index()
    {
        return view('owner.promotions', ['promotions' => Promotion::latest()->latest('id')->get()]);
    }

    public function store(Request $request)
    {
        Promotion::create($this->data($request));

        return back()->with('success', 'Promo ditambahkan.');
    }

    public function update(Request $request, Promotion $promotion)
    {
        $promotion->update($this->data($request, $promotion));

        return back()->with('success', 'Promo diperbarui.');
    }

    public function destroy(Promotion $promotion)
    {
        $promotion->delete();

        return back()->with('success', 'Promo dihapus.');
    }

    private function data(Request $request, ?Promotion $promotion = null): array
    {
        $request->merge(['code' => Str::upper(trim((string) $request->input('code')))]);

        $data = $request->validate([
            'code' => ['required', 'alpha_dash', 'max:30', Rule::unique('promotions')->ignore($promotion?->id)],
            'title' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:255'],
            'type' => ['required', 'in:percent,fixed'],
            'value' => ['required', 'integer', 'min:1', $request->input('type') === 'percent' ? 'max:100' : 'max:10000000'],
            'min_order' => ['nullable', 'integer', 'min:0'],
            'max_discount' => ['nullable', 'integer', 'min:0'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['required', 'date', 'after_or_equal:starts_at'],
        ]);

        $data['min_order'] ??= 0;
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
