<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Book;

class SwapMatch extends Model
{
    protected $fillable = [
        'user_a_id',
        'user_b_id',
        'book_a_id',
        'book_b_id',
        'match_score',
        'status',
    ];

    public function userA()
    {
        return $this->belongsTo(User::class, 'user_a_id');
    }

    public function userB()
    {
        return $this->belongsTo(User::class, 'user_b_id');
    }

    public function bookA()
    {
        return $this->belongsTo(Book::class, 'book_a_id');
    }

    public function bookB()
    {
        return $this->belongsTo(Book::class, 'book_b_id');
    }
}
