<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FactLoanSnapshot extends Model
{
    use HasFactory;

      protected $fillable = [
        'snapshot_date',
        'loan_id',
        'borrower_id',
        'outstanding_principal',
        'days_past_due',
        'default_class',
    ];

   public function loan()
{
    return $this->belongsTo(DimLoan::class, 'loan_id', 'loan_id');
}

public function borrower()
{
    return $this->belongsTo(DimBorrower::class, 'borrower_id', 'borrower_id');
}
}
