<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Http;

class DomainnamesSignleContent extends Model
{
    use HasFactory;
    protected $table = 'domain_single_contents';
    protected $fillable = [
        'slug'
    ];
}
