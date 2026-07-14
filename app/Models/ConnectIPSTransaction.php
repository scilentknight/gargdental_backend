<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConnectIPSTransaction extends Model
{
      protected $table = 'connectips_transactions';
   protected $fillable = [
        'merchant_id','app_id','reference_id',
        'txn_amt','token','status','status_desc','response_payload'
    ];
    protected $casts = ['response_payload' => 'array'];
}
