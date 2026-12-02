<form method="post" class="sheet row g-2 mx-0 mb-2" action="{{ $promo->exists ? route('owner.promotions.update', $promo) : route('owner.promotions.store') }}">
    @csrf
    @if($promo->exists) @method('put') @endif
    <label class="col-md-2">Kode<input class="form-control" name="code" value="{{ $promo->code }}" required></label>
    <label class="col-md-4">Judul<input class="form-control" name="title" value="{{ $promo->title }}" required></label>
    <label class="col-md-6">Keterangan<input class="form-control" name="description" value="{{ $promo->description }}"></label>
    <label class="col-md-2">Jenis
        <select class="form-select" name="type">
            <option value="percent" @selected($promo->type === 'percent')>Persen</option>
            <option value="fixed" @selected($promo->type === 'fixed')>Nominal</option>
        </select>
    </label>
    <label class="col-md-2">Nilai<input class="form-control" type="number" min="1" name="value" value="{{ $promo->value }}" required></label>
    <label class="col-md-2">Min. belanja<input class="form-control" type="number" min="0" name="min_order" value="{{ $promo->min_order }}"></label>
    <label class="col-md-2">Maks. potongan<input class="form-control" type="number" min="0" name="max_discount" value="{{ $promo->max_discount }}"></label>
    <label class="col-md-2">Mulai<input class="form-control" type="date" name="starts_at" value="{{ $promo->starts_at?->format('Y-m-d') }}" required></label>
    <label class="col-md-2">Berakhir<input class="form-control" type="date" name="ends_at" value="{{ $promo->ends_at?->format('Y-m-d') }}" required></label>
    <label class="col-6"><input type="checkbox" name="is_active" value="1" @checked($promo->is_active)> Aktif</label>
    <div class="col-6 text-end"><button class="btn btn-brick">Simpan</button></div>
</form>
