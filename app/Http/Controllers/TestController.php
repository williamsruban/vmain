<?php

namespace App\Http\Controllers;

use Illuminate\Support\Env;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class TestController extends Controller
{

    function api_validation()
    {
        $api_validation = Http::post(env('API_URL').'/api/login', [
            'email' => Env::get('PLAN_API_LOGIN'),
            'password' => Env::get('PLAN_API_PASSWORD'),
        ]);
        $validation_data = json_decode($api_validation);
        return $validation_data->data->token;
    }
    function pricing()
    {
        // $token = $this->api_validation();

        // $response = Http::withToken($token)->post(env('API_URL').'/api/plan', [
        //     'submenu_id' => 28,
        // ]);


        // $decode_data = json_decode($response);

        // dd($decode_data);
        
    }
    public function menu(){
        return view('web.pages.test');

    }
}