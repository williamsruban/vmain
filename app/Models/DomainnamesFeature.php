<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DomainnamesFeature extends Model
{
    use HasFactory;
    protected $table = "domainnames_features";
    protected $fillable = [
        'data_position',
    ];
}
