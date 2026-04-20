<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Complain extends Model
{
    protected $table = 'Complain';
    protected $primaryKey = 'ComplainID';
    public $timestamps = false;

    public function member()
    {
        return $this->belongsTo(PGMember::class, 'MemberID');
    }

    public function staff()
    {
        return $this->belongsTo(Staff::class, 'StaffID');
    }

}
