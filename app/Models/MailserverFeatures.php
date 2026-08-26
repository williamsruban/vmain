<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MailserverFeatures extends Model
{
    use HasFactory;
    protected $table = "mailserver_features";
    protected $fillable = [
        'data_position',
    ];
}
