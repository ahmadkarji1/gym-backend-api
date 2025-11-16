<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    use HasFactory;

    // تحديد الحقول التي يمكن تعبئتها بكميات كبيرة (Mass Assignment)
    protected $fillable = [
        'name',
        'phone',
        'email',
        'join_date',
        'expiry_date',
        'membership_type',
    ];
}