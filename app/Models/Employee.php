<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'department_id', 'role_id', 'first_name', 'last_name',
        'email', 'gender', 'dob', 'joining_date', 'address', 'phone',
        'photo', 'national_id', 'emergency_contact', 'bank_account_number', 'status'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function fingerprints()
    {
        return $this->hasMany(Fingerprint::class);
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }
}
