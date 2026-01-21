<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $table='payment';
    protected $fillable=['user_id','payment_name','is_available','public_key','secret_key','environment'];

}