<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DimBorrower extends Model
{
    use HasFactory;

    protected $fillable = [
        'borrower_id',
        'borrower_type',
        'annual_income',
        'internal_rating',
        'country',

    ];

     public function loanSnapshots()
    {
        return $this->hasMany(FactLoanSnapshot::class, 'borrower_id', 'borrower_id');
    }
}
