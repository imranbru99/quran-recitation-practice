<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TajweedDrill extends Model
{
    protected $table = 'tajweed_drills';

    protected $fillable = ['surah_name', 'rule_name', 'drilled_on', 'teacher_name', 'correction', 'passed', 'minutes', 'note'];

    protected $casts = ['drilled_on' => 'date', 'passed' => 'boolean'];
}
