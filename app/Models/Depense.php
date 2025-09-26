<?php

namespace App\Models;

use App\Models\Magasin;
use App\Models\DepensesCategory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Depense extends Model
{
    protected $guarded = [];
    
    public function magasin() : BelongsTo
    {
        return $this->belongsTo(Magasin::class, 'magasin_id', 'id');
    }
    public function user() : BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
    public function category() : BelongsTo
    {
        return $this->belongsTo(DepensesCategory::class, 'category_id', 'id');
    }
}
