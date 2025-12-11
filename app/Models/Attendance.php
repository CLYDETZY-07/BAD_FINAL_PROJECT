<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

    protected $table = 'attendances';
    protected $primaryKey = 'Attendance_ID';
    public $timestamps = false;

    protected $fillable = [
        'Participant_ID',
        'Session_ID',
        'status',
    ];

    public function participant()
    {
        return $this->belongsTo(\App\Models\Participant::class, 'Participant_ID', 'Participant_ID');
    }

    public function session()
    {
        return $this->belongsTo(\App\Models\TrainingSession::class, 'Session_ID', 'Session_ID');
    }
}
