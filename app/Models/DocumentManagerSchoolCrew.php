<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentManagerSchoolCrew extends Model
{
    protected $table = 'b0362_crew';

    protected $fillable = ['phone_no', 'active_crew', 'skill_name', 'crew_note', 'language_name', 'hourly_rate'];

    protected $casts = ['active_crew' => 'boolean', 'hourly_rate' => 'decimal:2'];
}
