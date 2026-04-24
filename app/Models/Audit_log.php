<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Audit_Log extends Model
{
    protected $table = 'audit_logs';

    protected $fillable = [
        'user_id',
        'action',
        'model_type',
        'model_id',
        'avant',
        'apres',
        'ip_address',
    ];

    protected $casts = [
        'avant' => 'array',
        'apres' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}