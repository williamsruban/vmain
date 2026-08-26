<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use Faker\Generator as Faker;

class DedicatedSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(Faker $faker)
    {
        DB::table('dedicated_single_contents')->insert([
        
            'banner_desc'  => $faker->paragraph(),
 
            'price_title' => 'Plan and Pricing',
 
            'price_desc' => $faker->paragraph(),

            'adv_feature_title' => 'Advance Feature',

            'adv_feature_desc' => $faker->sentence(),

            'feature_title' => 'Features',
 
            'feature_desc' => $faker->paragraph(),        

            'why_vnet_title' => 'Use Cases',

            'why_vnet_desc' => $faker->paragraph(),
 
            'addon_title' => 'Data Section',
 
            'addon_desc' => $faker->paragraph(),
 
            'tech_spec_title' => 'Control or Technical Specification',

            'support_title' =>  $faker->sentence(),
 
            'support_desc' => $faker->paragraph(),     
 
            'created_at' => Carbon::now('asia/kolkata'),
            'updated_at' => Carbon::now('asia/kolkata'),
        ]);
    }
}