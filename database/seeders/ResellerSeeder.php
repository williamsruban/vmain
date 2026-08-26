<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Generator as Faker;

class ResellerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(Faker $faker)
    {
        DB::table('reseller_single_contents')->insert([
        
            'banner_desc'  => $faker->paragraph(),
 
            'price_title' => 'Plan and Price ',
 
            'price_desc' => $faker->paragraph(),

            'technical_title' => 'Technical Specification',

            'feature_title' => 'Feature',
 
            'feature_desc' => $faker->paragraph(),       

            'why_vnet_title' => 'Why Choose',
 
            'why_vnet_desc' => $faker->paragraph(),

            'benefit_title' => 'Benefits',
 
            'benefit_desc' => $faker->paragraph(),       
             

            'support_title' =>  'support on VNET',
 
            'support_desc' => $faker->paragraph(),     
 
            'created_at' => Carbon::now('asia/kolkata'),
            'updated_at' => Carbon::now('asia/kolkata'),
        ]);
    }
}