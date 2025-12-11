<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Participant extends Model
{
    use HasFactory;

    protected $table = 'participants';
    protected $primaryKey = 'Participant_ID';
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'contact_details',
        'address',
    ];

    // Relationships
    public function attendances()
    {
        return $this->hasMany(\App\Models\Attendance::class, 'Participant_ID', 'Participant_ID');
    }
}
