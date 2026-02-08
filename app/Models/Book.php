<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
        'isbn',
        'title',
        'author',
        'publisher',
        'cover_url',
        'genre',
        'slug',
    ];

    protected $casts = [
        'genre' => 'array',
    ];

    public function userBooks()
    {
        return $this->hasMany(UserBook::class);
    }
}
