<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SwapRequest extends Model
{
    protected $fillable = [
        'requester_id',
        'receiver_id',
        'offered_user_book_id',
        'requested_user_book_id',
        'status',
        'shipping_method',
        'tracking_number',
    ];

    public function requester()
    {
        return $this->belongsTo(User::class, 'requester_id');
    }

    public function receiver()
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }

    public function offeredUserBook()
    {
        return $this->belongsTo(UserBook::class, 'offered_user_book_id');
    }

    public function requestedUserBook()
    {
        return $this->belongsTo(UserBook::class, 'requested_user_book_id');
    }
}
