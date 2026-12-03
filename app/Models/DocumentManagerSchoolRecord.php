<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentManagerSchoolRecord extends Model
{
    protected $table = 'b0362_record';

    protected $fillable = ['student_code', 'course_name', 'session_on', 'present_flag', 'owner_name', 'channel_name'];

    protected $casts = ['session_on' => 'date', 'present_flag' => 'boolean'];
}
