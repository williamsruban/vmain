<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WebhostingFeature extends Model
{
    use HasFactory;
    protected $table = "webhosting_features";
    protected $fillable = [
        'data_position',
    ];
}
