<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    use HasFactory;

    protected $table = 'reports';
    protected $primaryKey = 'Report_ID';
    public $timestamps = false;

    protected $fillable = [
        'Generated_Date',
        'Coordinator_ID',
    ];

    public function coordinator()
    {
        return $this->belongsTo(\App\Models\Coordinator::class, 'Coordinator_ID', 'Coordinator_ID');
    }
}
