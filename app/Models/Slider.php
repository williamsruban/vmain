<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Slider extends Model
{
    use HasFactory;
    protected $table = "sliders";
    protected $fillable = [
        'data_position',
    ];
    public function Sliderlist(){
        return $this->hasMany(SliderList::class,'title_id','id');
    }
}
