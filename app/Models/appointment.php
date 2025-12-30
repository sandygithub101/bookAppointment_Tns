<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class appointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'master_appointment_id',
        'service_categorie',
        'clover_transaction_id',
        'service',
        'add_on_service',
        'appointment_date',
        'appointment_time',
        'date',
        'time',
    ];
}
