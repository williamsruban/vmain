<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use Faker\Generator as Faker;


class CloudSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(Faker $faker)
    {
        DB::table('cloud_single_contents')->insert([
        
            'banner_desc'  => $faker->paragraph(),
 
            'price_title' => 'PLAN AND PRICE',
 
            'price_desc' => $faker->paragraph(),

            'product_title' => 'CLOUD PRODUCTS',
 
            'product_desc' => $faker->paragraph(),

            'why_vnet_title' =>'WHY CHOOSE US',

            'why_vnet_desc' => $faker->paragraph(),

            'feature_title' => 'FEATURES OF',
 
            'feature_desc' => $faker->paragraph(),        

            'tech_spec_title' => 'TECHNICAL SPECIFICATION',
 
            'addon_title' => 'Add-ons',
 
            'addon_desc' => $faker->paragraph(),

            'extra_promise_title' => 'Promise Section',
 
            'extra_promise_desc' => $faker->paragraph(),
         
            'support_title' =>  '24x7 Support from vnet',
 
            'support_desc' => $faker->paragraph(),     

            'testimonial_title' =>  'Client Testimonial',
 
            'testimonial_desc' => $faker->paragraph(),     

            'success_title' =>  'Success Story',
 
            'success_desc' => $faker->paragraph(),     

            'created_at' => Carbon::now('asia/kolkata'),
            'updated_at' => Carbon::now('asia/kolkata'),
        ]);
    }
}