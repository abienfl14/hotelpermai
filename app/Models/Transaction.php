<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Room;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'room_id',
        'check_in',
        'many_room',
        'check_out',
        'status',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATION USER
    |--------------------------------------------------------------------------
    */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /*
    |--------------------------------------------------------------------------
    | RELATION CUSTOMER
    |--------------------------------------------------------------------------
    */
    public function customer()
    {
        return $this->hasOne(Customer::class, 'transaction_id');
    }

    /*
    |--------------------------------------------------------------------------
    | RELATION PAYMENT
    |--------------------------------------------------------------------------
    */
    public function payment()
    {
        return $this->hasOne(Payment::class, 'transaction_id');
    }

    /*
    |--------------------------------------------------------------------------
    | GET ALL ROOMS
    |--------------------------------------------------------------------------
    */
    public function rooms()
    {
        if (!$this->room_id) {
            return collect();
        }

        $ids = explode(', ', $this->room_id);

        return Room::whereIn('id', $ids)->get();
    }

    /*
    |--------------------------------------------------------------------------
    | GET FIRST ROOM
    |--------------------------------------------------------------------------
    */
    public function firstRoom()
    {
        return $this->rooms()->first();
    }

    /*
    |--------------------------------------------------------------------------
    | GET ROOM NUMBERS
    |--------------------------------------------------------------------------
    */
    public function roomNumbers()
    {
        return $this->rooms()->pluck('number')->implode(', ');
    }
}