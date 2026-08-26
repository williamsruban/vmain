<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Generator as Faker;
use Illuminate\Support\Carbon;


class HomepageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(Faker $faker)
    {
        DB::table('home_pages')->insert([
         
            'product_title' => $faker->sentence(),
 
            'product_desc' => $faker->paragraph(),

            'offer_title' => $faker->sentence(),
            'offer_desc' => $faker->paragraph(),

            'backup_title' => $faker->paragraph(),

            'backup_desc' => $faker->sentence(),
       
            'tech_spec_title' => $faker->sentence(),
 
            'addon_title' => $faker->sentence(),
 
            'addon_desc' => $faker->paragraph(),

            'extra_promise_title' => $faker->sentence(),
 
            'extra_promise_desc' => $faker->paragraph(),  

            'testimonial_title' =>  $faker->sentence(),
 
            'testimonial_desc' => $faker->paragraph(),     

            'success_title' =>  $faker->sentence(),
 
            'success_desc' => $faker->paragraph(),     

            'created_at' => Carbon::now('asia/kolkata'),
            'updated_at' => Carbon::now('asia/kolkata'),
        ]);
    }
}