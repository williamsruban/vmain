<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SSLCertificateSingleContent extends Model
{
    protected $table = 'sslcertifiacte_single_contents';
    use HasFactory;
    protected $fillable = [
        'slug'   
    ];
}
