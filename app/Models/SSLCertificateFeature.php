<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SSLCertificateFeature extends Model
{
    use HasFactory;
    protected $table = 'sslcertificate_features';
    protected $fillable = [
        'data_position',
    ];
}
