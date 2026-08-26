<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sitemap extends Model
{
    use HasFactory;
    protected $table = 'sitemap';
    protected $fillable = [
        'title', 
        'parent_id', 
        'data_position'
    ];

    public function children()
    {
        return $this->hasMany(Sitemap::class, 'parent_id', 'id');
    }
}
