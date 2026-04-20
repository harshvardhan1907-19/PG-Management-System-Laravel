<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RoomAllocation extends Model
{
    protected $table = 'RoomAllocation';
    protected $primaryKey = 'AllocationID';
    public $timestamps = false;

    protected $fillable = [
        'MemberID',
        'RoomID',
        'AllocationDate',
        'ReleaseDate',
        'Status'
    ];

    //  Relationships
    public function member()
    {
        return $this->belongsTo(PGMember::class, 'MemberID', 'MemberID');
    }

    public function room()
    {
        return $this->belongsTo(Room::class, 'RoomID', 'RoomID');
    }

    

}
