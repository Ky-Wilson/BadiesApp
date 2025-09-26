<?php

namespace App\Models;

use App\Models\User;
use App\Models\Client;
use App\Models\Magasin;
use App\Models\SalesDetail;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Sale extends Model
{
    protected $guarded = [];

    public function user() : BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
    public function magasin() : BelongsTo
    {
        return $this->belongsTo(Magasin::class, 'magasin_id', 'id');
    }
    public function client() : BelongsTo
    {
        return $this->belongsTo(Client::class, 'client_id', 'id');
    }
    public function details() : HasMany
    {
        return $this->hasMany(SalesDetail::class);
    }
    public function saleDetails(): HasMany
    {
        return $this->hasMany(SalesDetail::class);
    }
}
