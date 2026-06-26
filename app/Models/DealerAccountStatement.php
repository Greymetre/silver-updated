<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DealerAccountStatement extends Model
{
    use HasFactory;

    protected $table = 'dealer_account_statements';

    protected $fillable = [
        'info',
        'a_c',
        'serial',
        'date',
        'code',
        'name',
        'billno',
        'bill_date',
        'cheque',
        'debit',
        'credit',
        'balance',
        'd_c',
        'narration',
        'adjusted_bill_no',
        'adjusted_bill_date',
        'adj_amount',
        'num',
        'created_date',
        'sno',
        'user_id',
        'branch_id',
        'bp_code',
        'opening_amount'
    ];

    public function customer()
    {
        return $this->belongsTo(Customers::class, 'bp_code', 'sap_code');
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class, 'branch_id', 'id');
    }
}
