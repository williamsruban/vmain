<?php

namespace App\Http\Controllers;

use App\Models\CloudSingleContent;
use App\Models\Contactus;
use App\Models\DedicatedSingleContent;
use App\Models\HomePage;
use App\Models\HomepageFeature;
use App\Models\Menu;
use App\Models\Submenu;
use App\Models\WebhostingFeature;
use App\Models\SharedhostingFeature;
use App\Models\ResellerFeature;
use App\Models\VpsFeature;
use App\Models\DedicatedFeature;
use App\Models\PrivateFeature;
use App\Models\CloudFeature;
use App\Models\MailserverFeatures;
use App\Models\SSLCertificateFeature;
use App\Models\MailserverSingleContents;
use App\Models\PrivateSingleContent;
use App\Models\ResellerSingleContent;
use App\Models\SharedhostingSingleContent;
use App\Models\Slider;
use App\Models\State;
use App\Models\Sitemap;
use App\Models\Faq;
use App\Models\Offer;
use App\Models\User;
use App\Models\UserMailingPrefrence;
use App\Models\VpsSingleContent;
use App\Models\WebhostingSingleContent;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Intervention\Image\Facades\Image;
use App\Models\SSLCertificateSingleContent;
use App\Http\Controllers\StaticController;
use App\Models\PolicyContent;
use App\Models\Post;

class WebController extends Controller
{
    function index()
    {
        $home = HomePage::find(1);
        // dd($home);
        $seo = HomepageFeature::where("feature_type", "SEO")->get();
        return view('web.pages.home', ['single' => $home, "seo" => $seo]);
    }
    function sitemapindex()
    {
        $posts = Post::all();
        return response()->view('sitemap', [
            'posts' => $posts
        ])->header('Content-Type', 'text/xml');
    }
    function dynamicRoute($slug)
    {
        // dd($slug);
        $menu = StaticController::fetch_all_menu();
        
        foreach ($menu as $item) {
            if ($slug == $item->slug) {
                return view('web.menu.mainmenu-list', ['slug' => $slug]);
            }

            foreach ($item->submenu as $row) {
                if ($slug == $row->slug) {
                    $api_internal_validation = Http::post(env('MENU_API') . '/api/websubmenuid', [
                        'email' => 'dev@vnetindia.in',
                        'apikey' => '$2y$10$xK8UXXHWaxj7w6QxsTZSW.Foad3TQ9/3zJQ2n4L6A5peP0DZ44BKu',
                        'slug' => $slug,
                    ]);

                    $submenu = json_decode($api_internal_validation);
                    // Create a new menu item


                    // Add the new item to the menu

                    $submenuecommercedata = array(
                        "data" => array(
                            "id" => 11,
                            "menu_id" => 2,
                            "slug" => 'ecommerce-web-hosting',
                            "menu" => array(
                                "id" => 2,
                                "slug" => "web-hosting",
                                "menu_fname" => "Web",
                                "menu_lname" => "Hosting"
                            )
                        ),

                    );
                    $submenubusinessdata = array(
                        "data" => array(
                            "id" => 12,
                            "menu_id" => 2,
                            "slug" => 'business-web-hosting',
                            "menu" => array(
                                "id" => 2,
                                "slug" => "web-hosting",
                                "menu_fname" => "Web",
                                "menu_lname" => "Hosting"
                            )
                        ),

                    );
                    $submenutopdata = array(
                        "data" => array(
                            "id" => 13,
                            "menu_id" => 2,
                            "slug" => 'top-10-web-hosting',
                            "menu" => array(
                                "id" => 2,
                                "slug" => "web-hosting",
                                "menu_fname" => "Web",
                                "menu_lname" => "Hosting"
                            )
                        ),

                    );
                    $submenuwordpressdata = array(
                        "data" => array(
                            "id" => 14,
                            "menu_id" => 2,
                            "slug" => 'wordpress-web-hosting',
                            "menu" => array(
                                "id" => 2,
                                "slug" => "web-hosting",
                                "menu_fname" => "Web",
                                "menu_lname" => "Hosting"
                            )
                        ),

                    );
                    $submenuindustrydata = array(
                        "data" => array(
                            "id" => 15,
                            "menu_id" => 2,
                            "slug" => 'web-hosting-industry',
                            "menu" => array(
                                "id" => 2,
                                "slug" => "web-hosting",
                                "menu_fname" => "Web",
                                "menu_lname" => "Hosting"
                            )
                        ),

                    );

                    if ($slug == "ecommerce-web-hosting") {
                        $mergedData = array_merge((array)$submenu, $submenuecommercedata);
                    }
                    if ($slug == "business-web-hosting") {
                        $mergedData = array_merge((array)$submenu, $submenubusinessdata);
                    }
                    if ($slug == "top-10-web-hosting") {
                        $mergedData = array_merge((array)$submenu, $submenutopdata);
                    }
                    if ($slug == "wordpress-web-hosting") {
                        $mergedData = array_merge((array)$submenu, $submenuwordpressdata);
                    }
                    if ($slug == "web-hosting-industry") {
                        $mergedData = array_merge((array)$submenu, $submenuindustrydata);
                    }


                    $mergedData = array_merge((array)$submenu, $submenuecommercedata, $submenubusinessdata, $submenutopdata, $submenuwordpressdata, $submenuindustrydata);


                    if ($slug == "ecommerce-web-hosting" || $slug == "business-web-hosting" || $slug == "top-10-web-hosting" || $slug == "wordpress-web-hosting" || $slug == "web-hosting-industry") {
                        if ($mergedData) {
                            $menu_fname = $mergedData['data']['menu']['menu_fname'];
                            $menu_lname = $mergedData['data']['menu']['menu_lname'];
                            $menu_name = $menu_fname . ' ' . $menu_lname;
                        }
                    } elseif ($submenu) {
                        $menu_fname = $submenu->data->menu->menu_fname;
                        $menu_lname = $submenu->data->menu->menu_lname;
                        $menu_name = $menu_fname . ' ' . $menu_lname;
                    } else {
                        $menu_name = '';
                    }



                    if ($menu_name == "Web Hosting") {
                        $name = str_replace("-", " ", $slug);
                        $single = WebhostingSingleContent::where('slug', $slug)->first();
                        $seo = WebhostingFeature::where("slug", $slug)->where("feature_type", "SEO")->first();
                        // dd($seo);
                        return view('web.pages.webhosting', ['single' => $single, 'slug' => $slug, 'name' => $name, "seo" => $seo]);
                    } elseif ($menu_name == "Shared Hosting") {
                        $name = str_replace("-", " ", $slug);
                        $single = SharedhostingSingleContent::where('slug', $slug)->first();
                        $seo = SharedhostingFeature::where("slug", $slug)->where("feature_type", "SEO")->first();
                        return view('web.pages.sharedhosting', ['single' => $single, 'slug' => $slug, 'name' => $name, "seo" => $seo]);
                    } elseif ($menu_name == "Reseller Hosting") {
                        $name = str_replace("-", " ", $slug);
                        $single = ResellerSingleContent::where('slug', $slug)->first();
                        $seo = ResellerFeature::where("slug", $slug)->where("feature_type", "SEO")->first();
                        $planName = "";
                        return view('web.pages.resellerhosting', ['single' => $single, 'slug' => $slug, 'name' => $name, "seo" => $seo, "planName" => $planName]);
                    } elseif ($menu_name == "VPS Hosting") {
                        $name = str_replace("-", " ", $slug);
                        $vps_single = VpsSingleContent::where('slug', $slug)->first();
                        $seo = VpsFeature::where("slug", $slug)->where("feature_type", "SEO")->first();
                        return view('web.pages.vps', ['single' => $vps_single, 'slug' => $slug, 'name' => $name, "seo" => $seo]);
                    } elseif ($menu_name == "Dedicated Server") {
                        $name = str_replace("-", " ", $slug);
                        $single = DedicatedSingleContent::where('slug', $slug)->first();
                        $seo = DedicatedFeature::where("slug", $slug)->where("feature_type", "SEO")->first();
                        return view('web.pages.dedicated', ['single' => $single, 'slug' => $slug, 'name' => $name, "seo" => $seo]);
                    } elseif ($menu_name == "Cloud Hosting") {
                        $name = str_replace("-", " ", $slug);
                        $single = CloudSingleContent::where('slug', $slug)->first();
                        $seo = CloudFeature::where("slug", $slug)->where("feature_type", "SEO")->first();
                        return view('web.pages.cloud', ['single' => $single, 'slug' => $slug, 'name' => $name, "seo" => $seo]);
                    } elseif ($menu_name == "Private Server") {
                        $name = str_replace("-", " ", $slug);
                        $single = PrivateSingleContent::find(1);
                        $seo = PrivateFeature::where("slug", $slug)->where("feature_type", "SEO")->first();
                        return view('web.pages.private-hosting', ['single' => $single, 'slug' => $slug, 'name' => $name, "seo" => $seo]);
                    } elseif ($menu_name == "Email Server") {
                        $name = str_replace("-", " ", $slug);
                        $single = MailserverSingleContents::where('slug', $slug)->first();
                        $seo = MailserverFeatures::where("slug", $slug)->where("feature_type", "SEO")->first();
                        return view('web.pages.email-server', ['single' => $single, 'slug' => $slug, 'name' => $name, "seo" => $seo]);
                    } elseif ($menu_name == "Domain Names") {
                        $name = str_replace("-", " ", $slug);
                        return view('web.pages.domain', ["slug" => $slug]);
                        // return view('web.pages.domain');
                    } elseif ($menu_name == "SSL Certificate") {
                        $single = SSLCertificateSingleContent::where('slug', $slug)->first();
                        $seo = SSLCertificateFeature::where("slug", $slug)->where("feature_type", "SEO")->first();
                        // dd($single);
                        // if($single == "brand"){
                        $name = str_replace("-", " ", $slug);
                        return view('web.pages.brand_ssl', ['single' => $single, 'slug' => $slug, 'name' => $name, "seo" => $seo]);
                        // }
                        // elseif($single == "product"){
                        //     $name = str_replace("-"," ",$slug);
                        //     return view('web.pages.product_ssl',['single'=>$single,'slug'=>$slug,'name'=>$name,"seo" => $seo]);
                        // }
                    } else {
                        $home = HomePage::find(1);
                        return view('web.pages.home', ['single' => $home]);
                    }
                }
            }
        }
        $data = Sitemap::with('children')->whereNull('parent_id')->get();
        return view('web.company.sitemap', compact('data', "data"));
    }
    function menuroutes($slug)
    {
        return view('web.menu.mainmenu-list', ['slug' => $slug]);
    }
    function register()
    {
        return view('auth.register');
    }
    function login()
    {
        return view('auth.login');
    }
    //State List
    function fetchStateList(Request $request)
    {
        $data =  State::where('country_id', $request->country_Id)->orderby('name', 'ASC')->get();
        if ($data) {
            return $data;
        } else {
            return response()->json(404);
        }
    }
    function forgot_password()
    {
        return view('auth.forgot-password');
    }
    //COMPANY DETAILS....................
    function whyvnet()
    {
        return view('web.company.why-vnet');
    }
    function legalinfo()
    {
        // $content = PolicyContent::where('slug', $query)->first();
        $allContent = PolicyContent::all();
        $name = [];
        foreach ($allContent as $item) {
            $name[] = ucwords(str_replace('-', ' ', $item->slug));
        }
        return view('web.company.legal-info', compact('allContent', 'name'));
    }
    function contactus()
    {
        return view('web.company.contact-us');
    }
    function contactusform()
    {
        $menus = Menu::get();
        return view('web.company.contact-us-form' , compact('menus'));
    }
    function contactusformsubmit(Request $request)
    {
        // dd($request->all());
        $name = $request->name;
        $email = $request->email;
        $product = $request->product;
        $date = $request->date;
        $time = $request->time;
        
        Contactus::create([
            'name' => $name,
            'email' =>$email,
            'product' =>$product,
            'date' =>$date,
            'time' =>$time,
        ]);
        return response()->json(['message' => "details submitted successfully"]);
    }
    function blogfaq()
    {
        return view('web.company.blog-faq');
    }
    function partner()
    {
        return view('web.company.partner');
    }
    function refer_earn()
    {
        return view('web.company.refer-earn');
    }
    function reseller()
    {
        return view('web.company.reseller');
    }
    function aboutus()
    {
        return view('web.company.about-us');
    }
    function affiliate()
    {
        return view('web.company.affiliate');
    }
    function faq()
    {
        $data = Faq::get();
        $faqs = $data->groupBy('hosting_type')->toArray();
        return view('web.company.faq', compact('data', "faqs"));
    }
    function offers()
    {
        $data = Offer::get();
        return view('web.company.offers', compact('data', "data"));
    }
    function data_center()
    {
        return view('web.company.data-center');
    }
    // function sitemap(){
    //     $data = Sitemap::with('children')->whereNull('parent_id')->get();
    //     return view('web.company.sitemap',compact('data', "data"));
    // }
    function webhosting()
    {

        return view('web.company.web_hosting');
    }
    function sharedhosting()
    {
        return view('web.company.shared_hosting');
    }
    function resellerhosting()
    {
        return view('web.company.reseller_hosting');
    }
    function vpshosting()
    {
        return view('web.company.vps_hosting');
    }
    function dedicatedserver()
    {
        return view('web.company.dedicated_server');
    }
    function cloudhosting()
    {
        return view('web.company.cloud_hosting');
    }
    function privateserver()
    {
        return view('web.company.private_server');
    }
    function databasehosting()
    {
        return view('web.company.database_hosting');
    }
    function applicationhosting()
    {
        return view('web.company.application_hosting');
    }
    function advancedhosting()
    {
        return view('web.company.advance_hosting');
    }
    function devloperhosting()
    {
        return view('web.company.devloper_hosting');
    }
    function sslcertificate()
    {
        return view('web.company.ssl_certificate');
    }
    function emailserver()
    {
        return view('web.company.email-server');
    }
    function backupserver()
    {
        return view('web.company.backup-server');
    }
    function storageserver()
    {
        return view('web.company.storage-server');
    }
    function wpcmsserver()
    {
        return view('web.company.wp-cms-server');
    }
    function ecommerceserver()
    {
        return view('web.company.ecommerce-server');
    }
    function mediacdn()
    {
        return view('web.company.media-cdn');
    }
    function vnetcloud()
    {
        return view('web.company.vnet-cloud');
    }
    function businesshosting()
    {
        return view('web.company.business-hosting');
    }
    function enterprisehosting()
    {
        return view('web.company.enterprise-hosting');
    }
    function cloudbrands()
    {
        return view('web.company.cloud-brands');
    }

    function searchPlan($query)
    {
        $chunked_submenus = [
            0 => [],
            1 => []
        ];
        $response = Http::withHeaders([
            "Authorization" => "Bearer eyJ0eXAiOiJKV1QiLCJhbGciOiJSUzI1NiJ9.eyJhdWQiOiIxIiwianRpIjoiN2FkNzdjYjBiMWIzNDNlM2Y4YTRiOGM1OWY2ZTk4ODUzODIxYjFmNDQ5OTIzZjU2ZWI3ZWM1ZjMyY2EzMTZiMDI0MDBjYWM5YjQ1MjAzYzciLCJpYXQiOjE3MDg0MzU3NTguMjA0ODk5LCJuYmYiOjE3MDg0MzU3NTguMjA0OTAxLCJleHAiOjE3NDAwNTgxNTguMTgyNjM5LCJzdWIiOiIxIiwic2NvcGVzIjpbXX0.Pol7mjBzq895fgnqpFj83ptfkV3_nRD-2kmGqOLwfk2Ax9RIUgMpS03CHKrbB19kan1dkokYZLvZbpYb1TVzNCu5HrUfFb-OIjb0gHyMfofBW4zK5sfwP6TI3pDMNAVmhE3uLA97KjeUEH15nMherswvmsZKhe1QvjLT9O7F48G4h4WAkoTV7utk3N_Tf1dXzdayhK5iOsFmoCclyMkXSyULBusQZfpOtCAVcA7aslKa5ezGhxpC5CBekZUilITb1TFI4pLGeYviSsz7JvyeuuTJZCpM2rGppGFmeOf_eBmgeed1YS1X76sCTEJ8vFasoJZfztFQPeGbrXdu513xVxgSWLJFjXvZADcyjWAJgLaKFiH0oSTaJCMs9wRYFuhgXspH4zQHd1uqZDtQ8R80YMq3dwVTJ--Y61FFnL5lEjNIfqwxeGoFRS972Rz41f21JP6ilDmIX0pQvIk3wu5IAqjLmVCNZaJXqqyk1Qfn38U_5fYm5ymV-Z5mEh-b3Sc7dc6KcEptx-xVdoJpekF7RHf8beavZqPsKfPaBcIlYldYr_3_h5slXv5QOo6q5oao0_NR4QExn0Orp1Tueh8tqtT1tue30tJa25UBdXFdLkp0foBDZ6yuyTDRHDlrzygnlTMUYNs-xXflH0TLRLNGnPVHY8XJCrju204kaeWFy_g"
        ])->post(env('API_URL') . "/api/search?query=$query");
        $plans = $response->json();

        $response = Http::post(env('API_URL') . "/api/search?q=$query");
        // dd($plans);
        if ($response->successful() && isset($response['data'])) {
            $submenus = $response['data'];
        } else {
            $submenus = [];
        }
        if (!empty($submenus)) {
            if (count($submenus) === 1) {
                $chunked_submenus[0] = $submenus;
            } else {
                $chunked_submenus = array_chunk($submenus, ceil(count($submenus) / 2), true);
            }
        }
        return view("web.pages.plan-search", compact("plans", "chunked_submenus"));
    }
    private function planWise($slug, $planName)
    {
        $name = str_replace("-", " ", $slug);
        $single = ResellerSingleContent::where('slug', $slug)->first();
        $seo = ResellerFeature::where("slug", $slug)->where("feature_type", "SEO")->first();

        return view('web.pages.resellerhostingplan', [
            'single' => $single,
            'slug' => $slug,
            'name' => $name,
            'seo' => $seo,
            'planName' => $planName
        ]);
    }

    // Function for spacewise plan
    public function spaceWise($slug)
    {
        return $this->planWise($slug, "spacewise");
    }

    // Function for domainwise plan
    public function domainWise($slug)
    {
        return $this->planWise($slug, "domainwise");
    }

    // Function for unlimited plan
    public function unlimitedWise($slug)
    {
        return $this->planWise($slug, "unlimited");
    }

    // Function for panelwise plan
    public function panelWise($slug)
    {
        return $this->planWise($slug, 'panelwise');
    }
}
