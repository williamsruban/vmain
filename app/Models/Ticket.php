<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    use HasFactory;

    public function images(){
        return $this->hasOne(TicketHasImage::class,'ticket_ref','id');
    }
    public function user(){
        return $this->hasOne(User::class,'id','user_id');

    }
    public function reply(){
        return $this->hasMany(TicketResponse::class,'ticket_ref','id');
    }
    public function ticketype(){
        return $this->hasOne(TicketType::class,'id','ticket_type');
    }
}