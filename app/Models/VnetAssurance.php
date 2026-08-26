<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VnetAssurance extends Model
{
    use HasFactory;
    protected $table = "vnet_assurances";
    protected $fillable = [
        'data_position',
    ];

    public function VnetAssurancelist(){
        return $this->hasMany(VnetAssuranceLists::class,'title_id','id');
    }
}
