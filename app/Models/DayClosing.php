<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DayClosing extends Model
{
    protected $fillable = [
        'date',
        'total_sales',
        'total_orders',
        'cash_total',
        'card_total',
        'transfer_total',
        'notes',
        'user_id',
        'closed_at',
    ];

    protected function casts(): array
    {
        return [
            'date'           => 'date',
            'total_sales'    => 'decimal:2',
            'cash_total'     => 'decimal:2',
            'card_total'     => 'decimal:2',
            'transfer_total' => 'decimal:2',
            'closed_at'      => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
