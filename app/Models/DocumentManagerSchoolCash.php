<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentManagerSchoolCash extends Model
{
    protected $table = 'b0362_cash';

    protected $fillable = ['reference_code', 'receipt_sent', 'due_on', 'net_amount', 'paid_amount', 'method_name'];

    protected $casts = ['receipt_sent' => 'boolean', 'due_on' => 'date', 'net_amount' => 'decimal:2', 'paid_amount' => 'decimal:2'];
}
