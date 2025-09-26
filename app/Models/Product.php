<?php

namespace App\Models;

use App\Models\Unit;
use App\Models\User;
use App\Models\Brand;
use App\Models\Magasin;
use App\Models\Category;
use App\Models\Fournisseur;
use App\Models\PurchasesDetail;
use Illuminate\Database\Eloquent\Model;
use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    use Sluggable;
    
    protected $guarded = [];
    
    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'name'
            ]
        ];
    }
    
    public function user() : BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
    public function unit() : BelongsTo
    {
        return $this->belongsTo(Unit::class, 'unit_id', 'id');
    }
    public function category() : BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id', 'id');
    }
    public function brand() : BelongsTo
    {
        return $this->belongsTo(Brand::class, 'brand_id', 'id');
    }
    public function magasin() : BelongsTo
    {
        return $this->belongsTo(Magasin::class, 'magasin_id', 'id');
    }
    public function fournisseur() : BelongsTo
    {
        return $this->belongsTo(Fournisseur::class, 'fournisseur_id', 'id');
    }
    public function purchases_details() : HasMany
    {
        return $this->hasMany(PurchasesDetail::class);
    }
}
