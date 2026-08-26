<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\CartData;
use PDF;

class PlanController extends Controller
{
    function show(Request $request, $id)
    {
        $plan_id = $id;
        $token = VNET_INFINITY_SOFTECH_API_TOKEN;
        $api_internal_validation = Http::withToken($token)->post(VNET_INFINITY_SOFTECH_API_URL . 'singlePlan', [
            'plan_id' =>  $plan_id,
        ]);

        $data = json_decode($api_internal_validation);
        $allSpecs = [];
        foreach ($data->data as $one) {
            foreach ($one->specifications as $two) {
                if (str_contains($two->name, '-')) {
                    array_push($allSpecs, strstr($two->name, "-", true));
                } else {
                    array_push($allSpecs, $two->name);
                }
            }
        }
        $tempCountries = [];
        $finalServerLocs = [];
        if ($data) {
            foreach ($data->data as $plan) {
                if (isset($plan->serverlocation)) {
                    foreach ($plan->serverlocation as $sl) {
                        if (!in_array($sl->server_location_country, $tempCountries)) {
                            array_push($finalServerLocs, $sl);
                        }
                        array_push($tempCountries, $sl->server_location_country);
                    }
                }
            }
        }
        return view('compareplans.plan', ['data' => $data, 'allSpecs' => array_unique($allSpecs), 'finalServerLocs' => $finalServerLocs]);
    }
    // Download Plan
    public function downloadPlan($id)
    {
        // $html = Http::get($app_url.'client/plan/'. $plan_id)->body();
        $plan_id = $id;
        $token = VNET_INFINITY_SOFTECH_API_TOKEN;
        $api_internal_validation = Http::withToken($token)->post(VNET_INFINITY_SOFTECH_API_URL . 'singlePlan', [
            'plan_id' =>  $plan_id,
        ]);

        $data = json_decode($api_internal_validation);
        $allSpecs = [];
        foreach ($data->data as $one) {
            foreach ($one->specifications as $two) {
                if (str_contains($two->name, '-')) {
                    array_push($allSpecs, strstr($two->name, "-", true));
                } else {
                    array_push($allSpecs, $two->name);
                }
            }
        }
        $tempCountries = [];
        $finalServerLocs = [];
        if ($data) {
            foreach ($data->data as $plan) {
                if (isset($plan->serverlocation)) {
                    foreach ($plan->serverlocation as $sl) {
                        if (!in_array($sl->server_location_country, $tempCountries)) {
                            array_push($finalServerLocs, $sl);
                        }
                        array_push($tempCountries, $sl->server_location_country);
                    }
                }
            }
        }
        // dd($data);
        // dd(is_null($data->data));
        foreach ($data->data as $plan) {
            $planName = "Plan " . $plan->plan_name;
        }



        // return view('compareplans.planPdf', ['data' => $data, 'allSpecs' => array_unique($allSpecs), 'finalServerLocs' => $finalServerLocs]);
        // Generate PDF from HTML
        $pdf = PDF::loadView('compareplans.planPdf', ['data' => $data, 'allSpecs' => array_unique($allSpecs), 'finalServerLocs' => $finalServerLocs])->setPaper("A4", "portrait");

        // Download the PDF or return it as a response

        if (!empty($planName)) {
            return $pdf->stream($planName . ".pdf");
        } else {
            return $pdf->stream('demo' . ".pdf");
        }
    }
}
