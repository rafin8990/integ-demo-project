<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DimLoan extends Model
{
    use HasFactory;

     protected $fillable = [
        'loan_id',
        'borrower_id',
        'sector',
        'sanctioned_amount',
        'interest_rate',
        'tenure_months',
        'secured_flag',

    ];

     public function borrower()
    {
        return $this->belongsTo(DimBorrower::class, 'borrower_id', 'borrower_id');
    }
}
