<?php

namespace App\Http\Controllers;

use Session;
use App\Models\Faq;
use App\Models\User;
use App\Models\Cart;
use App\Models\cPanel;
use App\Models\DomainnamesFeature;
use App\Models\DomainnamesSignleContent;
use App\Models\MakeMoney;
use App\Models\Menu;
use App\Models\MigrateUs;
use App\Models\Slider;
use App\Models\Submenu;
use App\Models\Ticket;
use App\Models\TechSpec;
use App\Models\VnetAssurance;
use App\Models\UserHosting;
use Illuminate\Support\Env;
use App\Models\UserRecharge;
use Illuminate\Http\Request;
use App\Models\UserRegistrationInfo;
use Illuminate\Support\Facades\Http;
use Illuminate\Database\Eloquent\Model;
use App\Models\UserRechargeProductHasKeyfeature;
use App\Models\UserRechargeProductHasSpecification;
use App\Models\UserRechargeProductHasResourcefeature;
use App\Models\Sections;
use Psy\Readline\Hoa\Console;
use PDF;
use Auth;


class StaticController extends Controller
{

    public static function api_validation()
    {
        $api_validation = Http::post(VNET_INFINITY_SOFTECH_API_URL . 'login', [
            'email' => Env::get('PLAN_API_LOGIN'),
            'password' => Env::get('PLAN_API_PASSWORD'),
        ]);
        $validation_data = json_decode($api_validation);
        return $validation_data->data->token;
    }
    static function fetchAllContent(Model $model, $type, $slug)
    {
        $data = $model::where('feature_type', $type)->where('slug', $slug)->orderByRaw('CAST(data_position AS UNSIGNED)')->get();
        // dd($data);
        return $data;
    }
    static function fetchFaqs($slug)
    {
        $data = Faq::where('slug', $slug)->where('status', 1)->get();
        return $data;
    }

    static function fetchSliders($type, $slug)
    {
        return  $data = Slider::with('Sliderlist')->where('menu_type', $type)->where('slug', $slug)->orderByRaw('CAST(data_position AS UNSIGNED)')->get();
        
    }
    static function fetchSectionOrder($type, $slug)
    {
        return $data = Sections::where('menu_type', $type)->where('slug', $slug)->orderByRaw('CAST(section_order AS UNSIGNED)')->get();
    }
    static function fetchplan($slug)
    {
        $api_internal_validation = Http::post(env('MENU_API') . '/api/websubmenuid', [
            'email' => 'dev@vnetindia.in',
            'apikey' => '$2y$10$xK8UXXHWaxj7w6QxsTZSW.Foad3TQ9/3zJQ2n4L6A5peP0DZ44BKu',
            'slug' => $slug,
        ]);

        $submenu = json_decode($api_internal_validation);
        if ($submenu) {
            $submenuid = $submenu->data->id ?? '';
            $token = VNET_INFINITY_SOFTECH_API_TOKEN;
            $response = Http::withToken($token)->post(VNET_INFINITY_SOFTECH_API_URL . 'finalplan', [
                'submenu_id' =>  $submenuid,
            ]);

            // $response = Http::withToken($token)->post(VNET_INFINITY_SOFTECH_API_URL . 'plan', [
            //     'submenu_id' =>  $submenuid,
            // ]);
            // dd($submenuid);
            return json_decode($response);
        }
        return false;
    }
    static function fetchSubmenuFeature($slug)
    {
        $api_internal_validation = Http::post(env('MENU_API') . '/api/websubmenuid', [
            'email' => 'dev@vnetindia.in',
            'apikey' => '$2y$10$xK8UXXHWaxj7w6QxsTZSW.Foad3TQ9/3zJQ2n4L6A5peP0DZ44BKu',
            'slug' => $slug,
        ]);

        $submenu = json_decode($api_internal_validation);
        if ($submenu) {
            $submenuid = $submenu->data->id ?? '';
            $token = VNET_INFINITY_SOFTECH_API_TOKEN;
            $response = Http::withToken($token)->post(VNET_INFINITY_SOFTECH_API_URL . 'submenuFeature', [
                'submenu_id' =>  $submenuid,
                'slug' => $slug,
            ]);
            return json_decode($response);
        }
        return false;
    }

    static function fetchEmailPlan($slug)
    {
        $api_internal_validation = Http::post(env('MENU_API') . '/api/websubmenuid', [
            'email' => 'dev@vnetindia.in',
            'apikey' => '$2y$10$xK8UXXHWaxj7w6QxsTZSW.Foad3TQ9/3zJQ2n4L6A5peP0DZ44BKu',
            'slug' => $slug,
        ]);

        $submenu = json_decode($api_internal_validation);

        $submenuid = $submenu->data->id ?? '';

        $token = VNET_INFINITY_SOFTECH_API_TOKEN;

        $response = Http::withToken($token)->post(VNET_INFINITY_SOFTECH_API_URL . 'emailPlans', [
            'submenu_id' =>  $submenuid,
        ]);

        return json_decode($response);
    }
    static function fetchSSLPlan($slug)
    {
        $api_internal_validation = Http::post(env('MENU_API') . '/api/websubmenuid', [
            'email' => 'dev@vnetindia.in',
            'apikey' => '$2y$10$xK8UXXHWaxj7w6QxsTZSW.Foad3TQ9/3zJQ2n4L6A5peP0DZ44BKu',
            'slug' => $slug,
        ]);

        $submenu = json_decode($api_internal_validation);

        $submenuid = $submenu->data->id ?? '';

        $token = VNET_INFINITY_SOFTECH_API_TOKEN;

        $response = Http::withToken($token)->post(VNET_INFINITY_SOFTECH_API_URL . 'sslPlans', [
            'submenu_id' =>  $submenuid,
        ]);
        // dd($response->json());
        return json_decode($response);
    }

    static function fetchresellerplan($slug, $sorting_category)
    {
        $api_internal_validation = Http::post(env('MENU_API') . '/api/websubmenuid', [
            'email' => 'dev@vnetindia.in',
            'apikey' => '$2y$10$xK8UXXHWaxj7w6QxsTZSW.Foad3TQ9/3zJQ2n4L6A5peP0DZ44BKu 	',
            'slug' => $slug,
        ]);

        $submenu = json_decode($api_internal_validation);
        if ($submenu) {
            $submenuid = $submenu->data->id ?? '';
            $token = VNET_INFINITY_SOFTECH_API_TOKEN;
            // $response = Http::withToken($token)->post(VNET_INFINITY_SOFTECH_API_URL . 'plan', [
            //     'submenu_id' =>  $submenuid,
            //     'sorting_category' => $sorting_category
            // ]);
            $response = Http::withToken($token)->post(VNET_INFINITY_SOFTECH_API_URL . 'finalplan', [
                'submenu_id' =>  $submenuid,
                'sorting_category' => $sorting_category
            ]);
            return json_decode($response);
        }
        return false;
    }


    static function fetch_plan_id($id)
    {
        $token = VNET_INFINITY_SOFTECH_API_TOKEN;

        $response = Http::withToken($token)->post(VNET_INFINITY_SOFTECH_API_URL . 'singlePlan', [
            'plan_id' => $id
        ]);
        return json_decode($response);
    }

    static function fetch_plan_pricing($plan_id, $pricing_id)
    {
        $token = VNET_INFINITY_SOFTECH_API_TOKEN;
        $response = Http::withToken($token)->post(VNET_INFINITY_SOFTECH_API_URL . 'singlePlanPricing', [
            'plan_id' => $plan_id,
            'pricing_id' => $pricing_id
        ]);
        return json_decode($response);
    }



    static function fetch_product_specification($id)
    {

        return UserRechargeProductHasSpecification::where('ref_id', $id)->get();
    }

    static function fetch_product_keyfeature($id)
    {

        return  UserRechargeProductHasKeyfeature::where('ref_id', $id)->get();
    }

    static function fetch_product_resourcefeature($id)
    {
        return UserRechargeProductHasResourcefeature::where('ref_id', $id)->get();
    }



    //ADMIN ......................................................

    static function fetch_all_orders()
    {
        return UserRecharge::where('razorpay_id', '!=', null)->count();
    }

    static function fetch_total_revenue()
    {
        return UserRecharge::where('razorpay_id', '!=', null)->sum('amount');
    }

    static function fetch_all_clients()
    {
        return User::where('role_type', 'USER')->count();
    }

    static function fetch_all_reseller()
    {
        return User::where('role_type', 'USER')->whereHas('reseller', function ($q) {
            $q->where('role_type', 'RESELLER');
            $q->where('status', 'ACTIVE');
        })->count();
    }


    static function getTechList($type, $slug)
    {
        return $data = TechSpec::with('techlist')->where('menu_type', $type)->where('slug', $slug)->orderByRaw('CAST(data_position AS UNSIGNED)')->get();
    }
    static function getMoneyList($type)
    {
        return $data = MakeMoney::with('moneylist')->where('menu_type', $type)->orderByRaw('CAST(data_position AS UNSIGNED)')->get();
    }
    static function VnetAssurancelist($type, $slug)
    {
        return $data = VnetAssurance::with('VnetAssurancelist')->where('menu_type', $type)->where('slug', $slug)->orderByRaw('CAST(data_position AS UNSIGNED)')->get();
    }
    static function getMigrateUsList($type)
    {
        return $data = MigrateUs::with('migrateuslist')->where('menu_type', $type)->orderByRaw('CAST(data_position AS UNSIGNED)')->get();
    }

    static function fetch_all_menu()
    {
        // $api_validation = Http::post(env('MENU_API').'/api/webmenu', [
        //     'email' => 'dev@vnetindia.in',
        //     'apikey' => '$2y$10$xK8UXXHWaxj7w6QxsTZSW.Foad3TQ9/3zJQ2n4L6A5peP0DZ44BKu 	',
        // ]);
        // $menu = json_decode($api_validation);
        $test_menu = Menu::with('submenu')->orderby('menu_order')->get();
        $array = $test_menu->toArray();
        $object = json_decode(json_encode($array));
        // dd($object);
        return $object;
    }

    static function fetch_all_sub_menu()
    {
        $api_validation = Http::post(env('MENU_API') . '/api/allsubmenu', [
            'email' => 'dev@vnetindia.in',
            'apikey' => '$2y$10$xK8UXXHWaxj7w6QxsTZSW.Foad3TQ9/3zJQ2n4L6A5peP0DZ44BKu 	',
        ]);
        $menu = json_decode($api_validation);
        return $menu;
    }

    static function saveSessionValue(Request $request)
    {
        $selectedCountry = $request->input('selectedCountry');
        $planId =  $request->input('planId');
        $selectedPlanPriceId =  $request->input('selectedPlanPriceId');
        $support =  $request->input('support');
        $plan_type =  $request->input('plan_type');
        $no_of_emails =  $request->input('no_of_emails');
        $selectedAddon = $request->input('selectedAddon');
        $planPrice = $request->input('planPrice');
        $storeage = $request->input('storeage');
        $storage_type = $request->input('planManualType');
        $selected_storage = $request->input('selected_storage');

        $planApiUrl = "https://pricing.vnetindia.com/api/singlePlan";
        $accessToken = VNET_INFINITY_SOFTECH_API_TOKEN;
        $planRes = [];
        try {
            $planRes = Http::withHeaders([
                'Authorization' => 'Bearer ' . $accessToken,
            ])->post($planApiUrl, [
                'plan_id' => $planId,
            ]);
        } catch (\Exception $e) {
            dd($e);
        }

        $cart = new Cart();
        $cart->selectedCountry = $selectedCountry;
        $cart->planId = $planId;
        $cart->plan_name = $planRes['data'][0]['submenu'] . ' - ' . $planRes['data'][0]['plan_name'];
        $cart->selectedPlanPriceId = $selectedPlanPriceId;
        $cart->support = $support;
        $cart->plan_type = $plan_type;
        $cart->no_of_emails = $no_of_emails;
        $cart->selectedAddon = $selectedAddon;
        $cart->planPrice = $planPrice;
        $cart->storage = $storeage;
        $cart->storage_type = $storage_type ?? '';
        $cart->selected_storage = $selected_storage ?? '';
        $cart->save();
        $lastInsertedId = $cart->id;
        return response()->json(['status' => 'success', 'message' => 'Inserted successfully', 'lastInsertedId' => $lastInsertedId]);
    }
    static function getcpanelList($type, $slug)
    {
        return $data = cpanel::with('panellist')->where('menu_type', $type)->where('slug', $slug)->orderByRaw('CAST(data_position AS UNSIGNED)')->get();
    }

    static function getsupportdisplayData($slug)
    {
        return $data = DomainnamesSignleContent::where('slug', $slug)->first();
    }

    static function fetchcardContent($slug, $type)
    {
        return $data = DomainnamesFeature::where('slug', $slug)->where('feature_type', $type)->get();
    }
}
