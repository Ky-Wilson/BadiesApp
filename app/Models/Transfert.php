<?php

namespace App\Models;

use App\Models\User;
use App\Models\Magasin;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transfert extends Model
{
    protected $guarded = [];

    public function user() : BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
    public function source() : BelongsTo
    {
        return $this->belongsTo(Magasin::class, 'source_id', 'id');
    }
    public function destination() : BelongsTo
    {
        return $this->belongsTo(Magasin::class, 'destination_id', 'id');
    }
}
