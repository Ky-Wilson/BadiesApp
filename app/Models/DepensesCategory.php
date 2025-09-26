<?php

namespace App\Models;

use App\Models\Depense;
use Illuminate\Database\Eloquent\Model;
use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DepensesCategory extends Model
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
    
    public function depenses() : HasMany
    {
        return $this->hasMany(Depense::class);
    }
}
