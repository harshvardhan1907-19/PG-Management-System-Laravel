<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $table = 'Payment';
    protected $primaryKey = 'PaymentID';
    public $timestamps = false;

    protected $fillable = [
        'MemberID',
        'Month',
        'RentAmount',
        'FineAmount',
        'TotalAmount',
        'PaymentDate',
        'PaymentMode',
        'Status'
    ];

    // relations
    public function member()
    {
        return $this->belongsTo(PGMember::class, 'MemberID', 'MemberID');
    }

    
}
