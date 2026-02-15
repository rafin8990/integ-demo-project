<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LoanSnapshot extends Model
{
    use HasFactory;

       protected $fillable = [
        'snapshot_date',
        'loan_id',
        'borrower_id',
        'sector',
        'borrower_type',
        'sanctioned_amount',
        'outstanding_principal',
        'emi_amount',
        'days_past_due',
        'max_dpd_12m',
        'num_missed_payments_6m',
        'repayment_ratio',
        'utilization_ratio',
        'restructuring_flag',
        'writeoff_flag',
        'default_class',
    ];
}
