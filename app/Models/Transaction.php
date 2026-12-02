<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = ['order_id', 'cashier_id', 'invoice_number', 'total', 'paid_at'];

    protected function casts(): array
    {
        return ['total' => 'integer', 'paid_at' => 'datetime'];
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function cashier()
    {
        return $this->belongsTo(User::class, 'cashier_id');
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }
}
