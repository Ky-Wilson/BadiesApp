<?php

namespace App\Models;

use App\Models\Sale;
use App\Models\User;
use App\Models\Depense;
use App\Models\Product;
use App\Models\Category;
use App\Models\Purchases;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Magasin extends Model
{
    protected $guarded = [];

    public function manager() : BelongsTo
    {
        return $this->belongsTo(User::class, 'manager_id', 'id');
    }
    public function users() : HasMany
    {
        return $this->hasMany(User::class);
    }
    public function products() : HasMany
    {
        return $this->hasMany(Product::class);
    }
    public function sales() : HasMany
    {
        return $this->hasMany(Sale::class);
    }
    public function purchases() : HasMany
    {
        return $this->hasMany(Purchases::class);
    }
    public function depenses() : HasMany
    {
        return $this->hasMany(Depense::class);
    }
    public function categories() : HasMany
    {
        return $this->hasMany(Category::class);
    }
}
