<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Faker\Generator as Faker;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class PrivateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(Faker $faker)
    {
        DB::table('private_single_contents')->insert([
        
            'banner_desc'  => $faker->paragraph(),
 
            'product_title' => $faker->sentence(),
 
            'product_desc' => $faker->paragraph(),

            'why_vnet_title' => $faker->sentence(),

            'why_vnet_desc' => $faker->paragraph(),

            'feature_title' => $faker->sentence(),
 
            'feature_desc' => $faker->paragraph(),        

            'tech_spec_title' => $faker->sentence(),
 
            'addon_title' => $faker->sentence(),
 
            'addon_desc' => $faker->paragraph(),

            'extra_promise_title' => $faker->sentence(),
 
            'extra_promise_desc' => $faker->paragraph(),
         
            'support_title' =>  $faker->sentence(),
 
            'support_desc' => $faker->paragraph(),     

            'testimonial_title' =>  $faker->sentence(),
 
            'testimonial_desc' => $faker->paragraph(),     

            'success_title' =>  $faker->sentence(),
 
            'success_desc' => $faker->paragraph(),     

            'created_at' => Carbon::now('asia/kolkata'),
            'updated_at' => Carbon::now('asia/kolkata'),
        ]);
    }
}