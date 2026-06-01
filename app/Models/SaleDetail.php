<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SaleDetail extends Model
{
    protected $fillable = [
        'sale_id',
        'product_id',
        'qty',
        'harga_jual',
        'harga_modal',
        'subtotal',
        'keuntungan',
    ];

    protected function casts(): array
    {
        return [
            'qty' => 'integer',
            'harga_jual' => 'decimal:2',
            'harga_modal' => 'decimal:2',
            'subtotal' => 'decimal:2',
            'keuntungan' => 'decimal:2',
        ];
    }

    public function sale(): BelongsTo
    {
        return $this->belongsTo(Sale::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
