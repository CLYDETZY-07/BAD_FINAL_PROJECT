<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TrainingSession extends Model
{
    use HasFactory;

    protected $table = 'training_sessions';
    protected $primaryKey = 'Session_ID';
    public $timestamps = false;

    protected $fillable = [
        'Coordinator_ID',
        'title',
        'date',
        'location',
    ];

    public function coordinator()
    {
        return $this->belongsTo(\App\Models\Coordinator::class, 'Coordinator_ID', 'Coordinator_ID');
    }

    public function attendances()
    {
        return $this->hasMany(\App\Models\Attendance::class, 'Session_ID', 'Session_ID');
    }
}
