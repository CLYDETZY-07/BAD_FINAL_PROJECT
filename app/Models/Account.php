<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Account extends Model
{
    use HasFactory;

    protected $table = 'accounts';
    protected $primaryKey = 'Account_ID';
    public $timestamps = false;

    protected $fillable = [
        'User_ID',
        'User_Type',
        'UserName',
        'password',
    ];
}
