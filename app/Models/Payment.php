<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = ['transaction_id', 'method', 'amount', 'amount_received', 'change_amount'];

    protected function casts(): array
    {
        return ['amount' => 'integer', 'amount_received' => 'integer', 'change_amount' => 'integer'];
    }
}
