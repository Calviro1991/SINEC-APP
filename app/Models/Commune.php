<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;
use App\Models\Neighborhood;
use App\Models\Municipality;

class Commune extends Model
{
    protected $fillable = [
        'name',
        'code',
        'old',
        'municipality_id',
    ];

    public function municipality()
    {
        return $this->belongsTo(Municipality::class);
    }

    public function neighborhoods()
    {
        return $this->hasMany(Neighborhood::class);
    }
}
