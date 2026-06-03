<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Province extends Model
{
    use HasFactory;

    protected $fillable = [
        'province',
        'description',
        'code_province',
        'old',
    ];

    protected $casts = [
        'old' => 'boolean',
    ];

    /*
    |-----------------------------------------
    | RELACIONAMENTOS
    |-----------------------------------------
    */

    public function municipalities()
    {
        return $this->hasMany(Municipality::class, 'province_id');
    }

    /*
    |-----------------------------------------
    | SCOPES (opcional mas muito útil)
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
}
