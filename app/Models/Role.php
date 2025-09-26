<?php

namespace App\Models;

use App\Models\User;
use App\Models\Permission;
use Illuminate\Database\Eloquent\Model;
use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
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

    public function permissions(){
        return $this->belongsTomany(Permission::class,'roles_permissions');
    }
    public function users() : HasMany
    {
        return $this->hasMany(User::class);
    }
}
