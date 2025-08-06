<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QueryHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'query_text',
        'results',
        'embedding',
    ];

    protected $casts = [
        'results' => 'array',
        'embedding' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
