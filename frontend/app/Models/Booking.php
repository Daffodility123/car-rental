<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'car_id',
        'full_name',
        'contact_number',
        'email',
        'pickup_date',
        'return_date',
        'status',
        'payment_method',
        'total_amount',
        'notes',
    ];

    protected $casts = [
        'pickup_date' => 'date',
        'return_date' => 'date',
        'total_amount' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function car()
    {
        return $this->belongsTo(Car::class);
    }

    public function calculateTotalAmount()
    {
        $days = $this->pickup_date->diffInDays($this->return_date) + 1;
        return $this->car->price * $days;
    }
}
