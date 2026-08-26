<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MigrateUs extends Model
{
    use HasFactory;
    protected $table = "migrate_us";
    protected $fillable = [
        'data_position',
    ];

    public function migrateuslist(){
        return $this->hasMany(MigrateUsList::class,'title_id','id');
    }
}
