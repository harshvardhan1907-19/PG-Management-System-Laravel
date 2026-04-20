<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PGMember extends Model
{
    protected $table = 'pgmember';
    protected $primaryKey = 'MemberID';
    public $timestamps = false;

    protected $fillable = [
        'Name',
        'Email',
        'AdhaarNumber',
        'Password',
        'Phone',
        'ParentsMobile',
        'Course',
        'DOB',
        'Gender',
        'Address',
        'Pincode',
        'RoomID',
        'JoinDate'
    ];

    //relations
    public function currentRoom()
    {
        return $this->hasOne(\App\Models\RoomAllocation::class, 'MemberID', 'MemberID')
            ->whereNull('ReleaseDate');
    }

    public function room()
    {
        return $this->belongsTo(Room::class, 'RoomID', 'RoomID');
    }

    public function allocations()
    {
        return $this->hasMany(RoomAllocation::class, 'MemberID', 'MemberID');
    }

    public function activeAllocation()
    {
        return $this->hasOne(RoomAllocation::class, 'MemberID', 'MemberID')
            ->where('Status', 'Active');
    }

    public function roomAllocations()
    {
        return $this->hasMany(RoomAllocation::class, 'MemberID');
    }
    public function payments()
    {
        return $this->hasMany(Payment::class, 'MemberID', 'MemberID');
    }
}
