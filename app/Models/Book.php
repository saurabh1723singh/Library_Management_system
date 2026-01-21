<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = ['image', 'title', 'author', 'isbn', 'quantity_total', 'quantity_available'];

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
