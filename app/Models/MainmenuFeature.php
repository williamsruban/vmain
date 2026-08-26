<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MainmenuFeature extends Model
{
    use HasFactory;
    protected $table = 'mainmanu_features';
    protected $fillable = [
        'data_position',
    ];
}
