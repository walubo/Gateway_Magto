<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class User extends Model
{
    // Point to your specific table name in phpMyAdmin
    protected $table = 'tbluser';

    // The columns that can be filled via the API
    protected $fillable = [
        'username', 
        'password', 
        'gender',
        'job_id' // ADD THIS LINE
    ];

    /**
     * Disable default Laravel timestamps (created_at/updated_at)
     * because Activity 6 usually doesn't use them.
     */
    public $timestamps = false;

    // Define the primary key
    protected $primaryKey = 'id';
}