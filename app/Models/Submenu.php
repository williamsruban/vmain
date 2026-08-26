<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Submenu extends Model
{
    use HasFactory;

    protected $fillable = ['submenu_order'];

    public function menu()
    {
        return $this->belongsTo(Menu::class);
    }
}
