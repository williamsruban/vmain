<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class WebhostingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('webhosting_single_contents')->insert([
        
            'banner_desc'  => " We understand Linux is the
            preferred choice for most website owners regarding usability, scalability and
            reliability. Yes! Our Linux VPS is made for the website for heavy traffic and
            hosting your professional, health or personal blog.<br>It sways everyone's heart
            with it's high performance and less cost. Moreover, it is suitable for everyone as
            we activate it instantly as you choose to plan with us",
 
            'price_title' => "Compare The Plans And Pricing Of Our Affordable Linux VPS",
 
            'price_desc' => "We provide complete assistance and configure VPS according to your
            need.
            Browse our plans!",
            'why_vnet_title' => "Compare The Plans And Pricing Of Our Affordable Linux VPS",
 
            'why_vnet_desc' => "We provide complete assistance and configure VPS according to your
            need.
            Browse our plans!",
 
            'feature_title' => "Features Of",
 
            'feature_desc' => "From Professional to Enterprise. We have got you covered!",
 
            'support_title' => "Support You Get From VNET",
 
            'support_desc' => "We support you at every stage of your business.",
 
            'server_title' => "Secure, Reliable And Powerful",
 
            'server_desc' => "We understand vps
            is
            the preferred choice for most
            website owners regarding usability, scalability and reliability. Yes! Our vps
            is
            made for the website for heavy traffic and hosting your professional, health or personal
            blog.<br>It sways everyone's heart with it's high performance and less cost. Moreover,
            it is suitable for everyone as we activate it instantly as you choose to plan with us.",

            'tech_spec_title' => "Secure, Reliable And Powerful",
 
            'created_at' => Carbon::now('asia/kolkata'),
            'updated_at' => Carbon::now('asia/kolkata'),
        ]);
    }
}