<?php

namespace App\Models;

use App\Models\Product;
use App\Models\Purchases;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PurchasesDetail extends Model
{
    protected $guarded = [];

    public function purchase() : BelongsTo
    {
        return $this->belongsTo(Purchases::class, 'purchase_id', 'id');
    }
    public function product() : BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }
}
