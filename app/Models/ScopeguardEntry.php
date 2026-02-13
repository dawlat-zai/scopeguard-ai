<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScopeguardEntry extends Model
{
    protected $fillable = [
        'input_text',
        'ai_response',
        'risk_level',
    ];

    protected $casts = [
        'ai_response' => 'array',
    ];
}
