<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentManagerSchoolDiary extends Model
{
    protected $table = 'b0362_diary';

    protected $fillable = ['owner_name', 'follow_up_on', 'severity', 'minutes_spent', 'next_step', 'diary_note'];

    protected $casts = ['follow_up_on' => 'date'];
}
