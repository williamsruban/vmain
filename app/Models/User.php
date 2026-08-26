<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

 
    public function billing(){
        return $this->hasOne(UserRegistrationInfo::class,'user_id','id');
    }

    public function link(){
        return $this->hasOne(UserLink::class,'user_id','id');
    }
    public function reseller(){
        return $this->hasOne(UserHasRole::class,'user_id','id');
    }
    public function mailing_pref(){
        return $this->hasOne(UserMailingPrefrence::class,'user_id','id');
    }
    public function domain(){
         return $this->hasMany(UserDomain::class,'userid','id');
    }
    public function hosting(){
         return $this->hasMany(UserHosting::class,'userid','id');
    }
}