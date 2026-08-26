<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DedicatedFeature extends Model
{
    use HasFactory;
    protected $table = "dedicated_features";
    protected $fillable = [
        'data_position',
    ];
}
