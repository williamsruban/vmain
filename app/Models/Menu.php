<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory;

    protected $fillable = ['menu_order'];

    public function submenu()
    {
        // return $this->hasMany(Submenu::class, 'menu_id', 'id')->where('status', 'ACTIVE');
        return $this->hasMany(Submenu::class, 'menu_id', 'id')->where('status', 'ACTIVE')->orderby('submenu_order');
    }
}
