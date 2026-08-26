<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SharedhostingFeature extends Model
{
    use HasFactory;
    protected $table = "sharedhosting_features";
    protected $fillable = [
        'data_position',
    ];
}
