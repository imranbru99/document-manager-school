<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentManagerSchoolSupply extends Model
{
    protected $table = 'b0362_supply';

    protected $fillable = ['contact_name', 'quality_ok', 'warehouse_name', 'pack_qty', 'lead_days', 'next_delivery'];

    protected $casts = ['quality_ok' => 'boolean', 'next_delivery' => 'date'];
}
