<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class cpanel extends Model
{
    use HasFactory;

    protected $table = "cpanels";
    protected $fillable = [
        'data_position',
    ];
    public function panellist(){
        return $this->hasMany(cpanellist::class,'title_id','id');
    }
}
