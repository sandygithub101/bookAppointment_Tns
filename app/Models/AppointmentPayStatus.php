<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AppointmentPayStatus extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'appointment_id',
        'amount',
        'status',
        'clover_transaction_id',
        'clover_ref_num',
        'clover_token_id',
        'clover_transaction_dump',
        'clover_transaction_created',
        'date',
        'time',
    ];
}
