<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DimSector extends Model
{
    use HasFactory;


     protected $fillable = [
        'sector_name',
        'cyclical_flag',
        'regulatory_risk_weight',
    ];
}
