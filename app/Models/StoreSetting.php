<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StoreSetting extends Model
{
    public const DEFAULTS = [
        'name' => 'INDAH BIMA',
        'address' => 'Isi alamat toko di menu Pengaturan',
        'opening_hours' => 'Senin - Sabtu, 08.00 - 17.00',
    ];

    protected $fillable = ['key', 'value'];

    public static function map(): array
    {
        $saved = static::query()->pluck('value', 'key')->map(fn ($value) => (string) $value)->all();

        return array_merge(self::DEFAULTS, $saved);
    }
}
