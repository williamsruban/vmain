<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ComparePlansController extends Controller
{
    function show(Request $request)
    {
        $submenu_slug = $request->query('submenu_slug');
        $api_internal_validation = Http::post(env('MENU_API').'/api/websubmenuid', [
            'email' => 'dev@vnetindia.in',
            'apikey' => '$2y$10$xK8UXXHWaxj7w6QxsTZSW.Foad3TQ9/3zJQ2n4L6A5peP0DZ44BKu',
            'slug' => $submenu_slug,
        ]);

        $submenu = json_decode($api_internal_validation);
        $submenuid = $submenu->data->id;
        $token = VNET_INFINITY_SOFTECH_API_TOKEN;

        $data = json_decode(Http::withToken($token)->post(VNET_INFINITY_SOFTECH_API_URL . 'plan', [
            'submenu_id' =>  $submenuid,
        ]));


        $response = json_decode(Http::withHeaders([
            "Authorization" => "Bearer ". $token
        ])->post(VNET_INFINITY_SOFTECH_API_URL. "plan-comparison/".$submenu_slug));

        $allSpecs = [];

        foreach ($response->data as $one) {
            foreach ($one->specification as $two) {
                if (str_contains($two->spec_name, '-')) {
                    array_push($allSpecs, strstr($two->spec_name, "-", true));
                } else {
                    array_push($allSpecs, $two->spec_name);
                }
            }
        }

        return view('compareplans.plancomparison', [
            'data' => $data,
            'allSpecs' => array_unique($allSpecs),
            "response" => $response
        ]);
    }
}
