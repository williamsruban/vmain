<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserRecharge extends Model
{
    use HasFactory;

    public function services(){
        return $this->hasMany(UserRechargeProduct::class,'order_ref_id','id');
    }
}