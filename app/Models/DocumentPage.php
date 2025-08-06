<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Pgvector\Laravel\Vector;

class DocumentPage extends Model
{
    use HasFactory;

    protected $fillable = [
        'document_id',
        'page_number',
        'content',
        'embedding',
    ];

    protected $casts = [
        'embedding' => Vector::class,
    ];

    public function document()
    {
        return $this->belongsTo(Document::class);
    }
}
