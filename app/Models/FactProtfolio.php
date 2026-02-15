<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FactProtfolio extends Model
{
    use HasFactory;

        protected $fillable = [

        'snapshot_date',
        'sector',
        'total_outstanding',
        'number_of_loans',
        'npl_ratio',
    ];
}
