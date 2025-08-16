<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Form extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'fields',
        'user_id',
        'finalized',
    ];

    protected $casts = [
        'fields' => 'array',
        'finalized' => 'boolean',
    ];

    public function responses()
    {
        return $this->hasMany(FormResponse::class);
    }

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }
}
