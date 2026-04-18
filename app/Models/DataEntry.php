<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DataEntry extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'record_type', 'data_payload', 'status'];

    protected $casts = [
        'data_payload' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
