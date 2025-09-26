<?php

namespace App\Models;

use App\Models\Magasin;
use App\Models\Purchases;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Fournisseur extends Model
{
    protected $guarded = [];

    public function purchases() : HasMany
    {
        return $this->hasMany(Purchases::class);
    }
    public function magasin() : BelongsTo
    {
        return $this->belongsTo(Magasin::class, 'magasin_id', 'id');
    }
}
