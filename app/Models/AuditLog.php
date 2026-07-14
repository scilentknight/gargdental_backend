<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    protected $fillable = [
        'admin_id', 'action', 'module', 'model_type', 
        'model_id', 'old_data', 'new_data', 'ip', 'user_agent'
    ];

    // This ensures JSON columns are treated as arrays in PHP
    protected $casts = [
        'old_data' => 'array',
        'new_data' => 'array',
    ];

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'admin_id');
    }
}
