<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Document extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'path',
    ];

    public function pages()
    {
        return $this->hasMany(DocumentPage::class);
    }
}
