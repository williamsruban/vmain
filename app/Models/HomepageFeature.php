<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HomepageFeature extends Model
{
    use HasFactory;
    protected $table = "homepage_features";
    protected $fillable = [
        'data_position',
    ];
}
