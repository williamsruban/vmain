<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PolicyContent extends Model
{
    use HasFactory;

    protected $table = 'policy_page_contents';
    protected $fillable = ['contents', 'slug', 'file', 'created_at', 'updated_at'];
}
