<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    public const STATUSES = [
        'confirmed' => 'Transaksi diterima',
        'processing' => 'Sedang diproses',
        'ready' => 'Siap diambil',
        'completed' => 'Selesai',
        'cancelled' => 'Dibatalkan',
    ];

    public const TRANSITIONS = [
        'confirmed' => ['processing'],
        'processing' => ['ready'],
        'ready' => ['completed'],
        'completed' => [],
        'cancelled' => [],
    ];

    public const SERVICES = [
        'pickup' => 'Diambil di toko',
        'delivery' => 'Diantar kurir',
    ];

    protected $fillable = [
        'code', 'created_by', 'promotion_id', 'source', 'service_type', 'status',
        'note', 'subtotal', 'discount', 'total',
    ];

    protected function casts(): array
    {
        return [
            'subtotal' => 'integer',
            'discount' => 'integer',
            'total' => 'integer',
        ];
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function transaction()
    {
        return $this->hasOne(Transaction::class);
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function serviceLabel(): string
    {
        return self::SERVICES[$this->service_type] ?? $this->service_type;
    }

    public function isPaid(): bool
    {
        return $this->transaction !== null;
    }

    public function nextStatuses(): array
    {
        return array_values(array_filter(
            self::TRANSITIONS[$this->status] ?? [],
            fn (string $status) => $status !== 'completed' || $this->isPaid(),
        ));
    }
}
