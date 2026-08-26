<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CloudFeature extends Model
{
    use HasFactory;
    protected $table = "cloud_features";
    protected $fillable = [
        'data_position',
    ];
}
