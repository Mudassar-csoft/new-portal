<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OldRegistration extends Model
{
    use HasFactory;

    protected $table = 'old_registrations';

    public $incrementing = false;

    protected $keyType = 'int';

    protected $fillable = [
        'id',
        'name',
        'user_id',
        'registration_number',
        'primary_contact',
        'guardian_name',
        'guardian_contact',
        'cnic',
        'email',
        'address',
        'dob',
        'gender',
        'education',
        'remarks',
        'campus_id',
        'lead_id',
        'status',
        'created_at',
        'updated_at',
    ];

    protected $casts = [
        'dob' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}
