<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MakeMoney extends Model
{
    use HasFactory;

    protected $table = "make_money";
    protected $fillable = [
        'data_position',
    ];

    public function moneylist(){
        return $this->hasMany(MakeMoneyList::class,'title_id','id');
    }
}
