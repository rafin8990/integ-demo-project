<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FactPayment extends Model
{
    use HasFactory;

    protected $fillable = [

        'loan_id',
        'payment_date',
        'amount_due',
        'amount_paid',
        'days_past_due',
    ];
}
