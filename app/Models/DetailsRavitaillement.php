<?php

namespace App\Models;

use App\Models\Product;
use App\Models\Ravitaillement;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailsRavitaillement extends Model
{
    protected $guarded = [];

    public function ravitaillement() : BelongsTo
    {
        return $this->belongsTo(Ravitaillement::class, 'ravitaillement_id', 'id');
    }
    public function product() : BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }
}
