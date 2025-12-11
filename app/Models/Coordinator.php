<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Coordinator extends Model
{
    use HasFactory;

    protected $table = 'coordinators';
    protected $primaryKey = 'Coordinator_ID';
    public $timestamps = false;

    protected $fillable = [
        'name',
        'contact_details',
        'address',
    ];

    public function trainingSessions()
    {
        return $this->hasMany(\App\Models\TrainingSession::class, 'Coordinator_ID', 'Coordinator_ID');
    }

    public function reports()
    {
        return $this->hasMany(\App\Models\Report::class, 'Coordinator_ID', 'Coordinator_ID');
    }
}
