<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Municipality extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'old',
        'province_id',
    ];

    protected $casts = [
        'old' => 'boolean',
    ];

    /*
    |-----------------------------------------
    | RELACIONAMENTOS
    |-----------------------------------------
    */

    public function province()
    {
        return $this->belongsTo(Province::class, 'province_id');
    }

    public function communes()
    {
        return $this->hasMany(Commune::class, 'municipality_id');
    }

    /*
    |-----------------------------------------
    | SCOPES
    |-----------------------------------------
    */

    public function scopeOld($query)
    {
        return $query->where('old', true);
    }

    public function scopeRecent($query)
    {
        return $query->latest();
    }

    public function scopeSearch($query, $term)
    {
        return $query->where(function ($q) use ($term) {
            $q->where('name', 'like', "%{$term}%")
                ->orWhere('code', 'like', "%{$term}%");
        });
    }
}
