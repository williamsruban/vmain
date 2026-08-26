<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory;

    protected $table = 'cartdata';

    protected $fillable = [
        'selectedCountry',
        'planId',
        'selectedPlanPriceId',
        'support',
        'plan_type',
        'selectedAddon',
        'storage',
        'discount_price',
        'storage_type',
        'selected_storage',
    ];
}
