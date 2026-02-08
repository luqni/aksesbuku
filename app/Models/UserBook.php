<?php

namespace App\Models;

use App\Models\User;
use App\Models\Book;
use Illuminate\Database\Eloquent\Model;

class UserBook extends Model
{
    protected $fillable = [
        'user_id',
        'book_id',
        'condition',
        'description',
        'images',
        'status',
        'is_barterable',
    ];

    protected $casts = [
        'images' => 'array',
        'is_barterable' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function book()
    {
        return $this->belongsTo(Book::class);
    }
}
