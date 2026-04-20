<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    protected $table = 'Room';
    protected $primaryKey = 'RoomID';
    public $timestamps = false;

    protected $fillable = [
        'RoomNumber',
        'Capacity',
        'Floor',
        'Status'
    ];
    public function occupancy()
    {
        return $this->hasOne(RoomOccupancy::class, 'RoomID', 'RoomID');
    }

}
