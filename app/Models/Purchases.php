<?php

namespace App\Models;

use App\Models\User;
use App\Models\Magasin;
use App\Models\Fournisseur;
use App\Models\PurchasesDetail;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Purchases extends Model
{
    protected $guarded = [];

    public function user() : BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
    public function fournisseur() : BelongsTo
    {
        return $this->belongsTo(Fournisseur::class, 'fournisseur_id', 'id');
    }
    public function magasin() : BelongsTo
    {
        return $this->belongsTo(Magasin::class, 'magasin_id', 'id');
    }
    public function details() : HasMany
    {
        return $this->hasMany(PurchasesDetail::class);
    }
}
