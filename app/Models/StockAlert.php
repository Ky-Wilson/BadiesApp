<?php

namespace App\Models;

use App\Models\Magasin;
use App\Models\Product;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockAlert extends Model
{
    protected $guarded = [];

    public function product() : BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }
    public function magasin() : BelongsTo
    {
        return $this->belongsTo(Magasin::class, 'magasin_id', 'id');
    }
}
