<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentManagerSchoolParty extends Model
{
    protected $table = 'b0362_party';

    protected $fillable = ['learner_name', 'guardian_name', 'attendance_pct', 'enrolled_on', 'location_name', 'window_start'];

    protected $casts = ['enrolled_on' => 'date', 'window_start' => 'datetime'];
}
