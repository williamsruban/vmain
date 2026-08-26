<?php

use App\Http\Controllers\StaticController;
use Illuminate\Support\Env;
use App\Models\SSLCertificateFeature;

$App_url = Env::get('APP_URL');
$client_url = Env::get('CLIENT_URL');
$sliders = StaticController::fetchSliders('SSL', $slug);
$pricing = StaticController::fetchAllContent(new SSLCertificateFeature(), 'PRICING', $slug);
// dd($pricing);
$benefits = StaticController::fetchAllContent(new SSLCertificateFeature(), 'BENEFITS', $slug);
$certificates = StaticController::fetchAllContent(new SSLCertificateFeature(), 'CERTIFICATES', $slug);
$supports = StaticController::fetchAllContent(new SSLCertificateFeature(), 'SUPPORT', $slug);
$installations = StaticController::fetchAllContent(new SSLCertificateFeature(), 'INSTALLATION', $slug);
$anytimes = StaticController::fetchAllContent(new SSLCertificateFeature(), 'ANYTIME', $slug);
$faqs = StaticController::fetchFaqs($slug);
$plans = StaticController::fetchSSLPlan($slug);
$seoData = StaticController::fetchAllContent(new SSLCertificateFeature(), 'SEO', $slug);
$plan = StaticController::fetchplan($slug);
// dd($plan);
// if ($plans->success) {
//     $sslplansdata = [];
//     $ssl_plan_type = $plans->data->ssl_type;

//     $ssl_plan = $plans->data->ssl_plan;
//     foreach ($ssl_plan as $key => $value) {
//         $sslplansdata[$key]['id'] = $value->id;
//         $sslplansdata[$key]['ssl_plan_name'] = $value->ssl_plan_name;
//         $sslplansdata[$key]['price'] = $value->price;
//         $sslplansdata[$key]['billing_id'] = $value->billing_id;
//         $sslplansdata[$key]['billing_cycle'] = $value->billing_cycle;
//         $sslplansdata[$key]['billing'] = $value->billing;
//         $sslplansdata[$key]['brand_name'] = $value->brand_name;
//         $sslplansdata[$key]['type'] = $value->type;
//     }

//     $spec = [];
//     $specification_specs = $plans->data->specification;
//     foreach ($specification_specs as $key => $value) {
//         $spec[$key]['spec_name'] = $value->spec_name;
//         $spec[$key]['spec_note'] = $value->spec_note;
//     }
// }
// // dd($spec);

// $tempCountries = [];
// $finalServerLocs = [];
// $plan = [];
// if ($plans->success) {
//     foreach ($plans->data as $plan) {
//         if (isset($plan->serverlocation)) {
//             foreach ($plan->serverlocation as $sl) {
//                 if (!in_array($sl->server_location_country, $tempCountries)) {
//                     array_push($finalServerLocs, $sl);
//                 }
//                 array_push($tempCountries, $sl->server_location_country);
//             }
//         }
//     }
// }

// dd($plan);
if ($plan->success) {
    $sslplansdata = [];
    $spec = [];
    $data = $plan->data;
    $lastKey = count($data) - 1;
    foreach ($data as $key => $value) {
        $sslplansdata[$key]['id'] = $value->id;
        $sslplansdata[$key]['ssl_plan_name'] = $value->plan_name;
        $sslplansdata[$key]['plan_type'] = $value->plan_type;
        $sslplansdata[$key]['plan_price'] = $value->plan_pricing;
        $sslplansdata[$key]['specifications'] = $value->specifications;
        $sslplansdata[$key]['sslPlan'] = $value->sslPlan;

        // $sslplansdata[$key]['type'] = $value->sslPlan['type']; // Set 'brand' only for the last element
        // $sslplansdata[$key]['type'] = $key === $lastKey ? 'brand' : $value->sslPlan->type; // Set 'brand' only for the last element
    }

    // dd($sslplansdata, $plan, $plans);
    // dd($plan);
}
// dd($sslplansdata);
?>
@foreach ($seoData as $seo)
    @if ($seo !== null)
        <x-page-open title="{{ $seo->title }} | VNET INDIA" description="{{ $seo->desc }}"
            image="https://vhmcs.vnetindia.com/logo/vnetcompanylogo.png" url="https://vnetindia.com/" />
    @else
        <x-page-open title="{{ $name }} | VNET INDIA" description=""
            image="https://vhmcs.vnetindia.com/logo/vnetcompanylogo.png" url="https://vnetindia.com/" />
    @endif
@endforeach
{{-- Card style --}}

{{-- Card style end --}}
{{-- changeable --}}
@include('web.custom.custom-link')
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
{{-- changeable --}}
@include('web.vnet.vnet-links')
@include('web.vnet.navbar')

<main class="mainbody-area basicssl">
    <style>
        .browser-bar-section {
            background: #03234d;
            margin-top: 40px;
        }

        .browser-bar-section .browser-main {
            margin: auto;
            display: block;
            float: none;
            max-width: 1100px;
            width: 100%;
            display: flex;
            align-items: center;
        }

        .browser-bar-section .browser-actions {
            max-width: 170px;
            display: flex;
            align-items: center;
            width: 100%;
            flex: 0 0 137px;
        }

        .browser-bar-section .browser-actions .left-key:before {
            height: 23px;
            width: 30px;
            content: "";
            background: url({{ asset('web/vnet/images/left-key-icon.png') }});
            background-size: cover;
            display: block;
        }

        .browser-bar-section .browser-actions>div {
            flex: 0 0 30px;
            max-width: 30px;
            width: 100%;
            margin-right: 18px;
        }

        .browser-bar-section .browser-actions .right-key:before {
            height: 23px;
            width: 30px;
            content: "";
            background: url({{ asset('web/vnet/images/right-key-icon.png') }});
            background-size: cover;
            display: block;
            opacity: .5;
        }

        .browser-bar-section .browser-actions .refresh-key:before {
            height: 27px;
            width: 27px;
            content: "";
            background-image: url({{ asset('web/vnet/images/refresh-icon.png') }}) !important;
            background-size: cover;
            display: block;
        }

        .browser-bar-section .address-bar {
            background: #fff;
            border-radius: 40px;
            padding: 15px 30px;
            font-size: 28px;
            line-height: 1;
            letter-spacing: 0;
            display: flex;
            align-items: center;
            flex: 0 0 calc(100% - 170px);
        }

        .browser-bar-section .address-bar .verified-txt {
            padding: 0 10px;
        }

        .browser-bar-section .address-bar .domain-txt {
            padding: 0 0 0 15px;
            position: relative;
        }

        .browser-bar-section .address-bar .domain-txt:before {
            position: absolute;
            content: "";
            background: #d8d6d7;
            height: 34px;
            width: 1px;
            left: 4px;
            top: -3px;
        }

        .features-list-li div {
            float: left;
            width: 50%;
            padding: 7px 0 7px 0px;

        }

        .brand-detail-section .margin_bottom10 {
            margin-bottom: 10px;
        }

        .brand-detail-section .brandlogos {
            filter: grayscale(100%) !important;
            opacity: .7 !important;
        }

        .image-left-content .col-5 {
            text-align: center;
        }

        .post-list-popup-close a {
            position: absolute;
            right: -10px;
            width: 17px;
            height: 17px;
            text-indent: 9999px;
            overflow: hidden;
            background: url({{ asset('web/vnet/images/close-icon.png') }});

        }

        .brand-image {
            display: none;
        }

        .btn-custom-primary {
            background: #ffad33 !important;
            color: #ffffff !important;
        }

        .btn-custom-primary:hover {
            background: #03234d !important;
            color: #ffffff !important;
        }


        /* Price Tab button design start  */
        button#nav-space-wise-tab.nav-link.active {
            background-color: #03234d;
            color: white;
            position: relative;
        }

        button#nav-space-wise-tab.nav-link.active::after {
            content: "";
            position: absolute;
            bottom: -20px;
            left: 50%;
            transform: translateX(-50%);
            border: 10px solid transparent;
            border-top-color: #03234d;
            z-index: -1;
        }

        button#nav-space-wise-tab.nav-link {
            border: 3px solid #03234d;
            color: #03234d;
        }



        button#nav-space-wise-tab.nav-link:hover {
            color: #ffffff;
            background-color: #03234d;
            transition: 0.5s ease-in-out;
        }


        button#nav-domain-wise-tab.nav-link.active {
            background-color: #03234d;
            color: white;
            position: relative;
        }

        button#nav-domain-wise-tab.nav-link {
            border: 3px solid #03234d;
            color: #03234d;
        }

        button#nav-domain-wise-tab.nav-link::after {
            content: "";
            position: absolute;
            bottom: -20px;
            left: 50%;
            transform: translateX(-50%);
            border: 10px solid transparent;
            border-top-color: #03234d;
            z-index: -1;
        }

        button#nav-domain-wise-tab.nav-link:hover {
            background-color: #03234d;
            color: white;
            transition: 0.5s ease-in-out;
        }

        .post-list-inner {
            box-shadow: 0px 0px px rgba(0, 0, 0, 0.297);
        }

        #spec-list li:nth-child(n+5) {
            display: none;
        }

        #spec-list.show-all li:nth-child(n+5) {
            display: block;
        }

        li#explore-more-btn button {
            background-color: #ffad33;
            color: white;
            border-radius: 30px;
        }

        li#explore-less-btn button {
            background-color: #ffad33;
            color: white;
            border-radius: 30px;
        }

        div.dropdown {
            position: relative;
            display: block;
            width: 100%;
        }

        div.dropdown button.dropdown-toggle {
            background-color: transparent;
            border: 0px #FFAD33 solid;
            padding: 0;
            cursor: pointer;
            border-radius: 3px;
            width: 100%;
            margin: 4px 0 0 !important;
        }

        button.dropdown-toggle li.dropdown-item {
            padding: 10px;
            border: 1px solid #FFAD33;
            border-radius: 1px;
            position: relative;
        }

        button.dropdown-toggle div.pricing-dropdown-title {
            display: flex;
            align-items: center;
            justify-content: flex-start;
            column-gap: 5px;
            margin-bottom: 0px;
        }

        li span.price-save.d-block.mx-auto.text-center {
            position: absolute;
            right: 0;
            z-index: 2;
            border-radius: 0;
            bottom: 6px;
            padding: 4px 5px;
            margin: 0;
            background: #0c9d0c26;
            background: #0c9d0c;
            width: auto;
            color: #ffffff;
            font-size: 12px;
            line-height: 12px;
        }

        div.dropdown button#dropdownMenuButton::after {
            content: '\f078';
            font-family: 'Font Awesome 5 Free';
            font-weight: bold;
            color: #03234d;
            float: right;
            border: none;
            position: absolute;
            width: 17px;
            height: 17px;
            background-size: cover;
            top: 31%;
            right: 10px;
            display: block;
            z-index: 10;
            background-repeat: no-repeat;
        }

        div.dropdown button#dropdownMenuButton:hover::after {
            color: white;
        }

        ul.dropdown-menu {
            display: none;
            position: absolute;
            background-color: #fff;
            border: none;
            padding: 0;
            list-style: none;
            width: 100%;
            left: 0;
            right: 0;
            margin: 0 auto;
            box-shadow: rgba(0, 0, 0, 0.35) 0px 5px 15px;
        }

        ul li.dropdown-item.subitems {
            border: 1px solid #FFAD33;
            border-top: none;
        }

        li div.pricing-dropdown-title {
            display: flex;
            align-items: center;
            justify-content: flex-start;
            column-gap: 5px;
            margin-bottom: 0px;
        }

        /* @media only screen and(max-width: 576px) and(min-height: 768px) {
            div.col-lg-3.col-md-6.col-sm-6.col-12.post-list.popular-post.item {
                width: 100%;
            }

            div.row.post-list-main {
                flex-direction: column;
                column-gap: 100px;
            }
        }

        @media only screen and(max-width: 768) {
            div.col-lg-3.col-md-6.col-sm-6.col-12.post-list.popular-post.item {
                width: 50%;
            }
        } */

        @media only screen and(max-width: 576px) {

            div#fpost div.col-lg-3.col-md-6.col-sm-6.col-12.post-list.popular-post.item {
                flex: 0 0 auto;
                width: 50%;
            }

            div#fpost div.col-lg-3.col-md-6.col-sm-6.col-12.post-list.popular-post.item {
                flex: 0 0 auto;
                width: 100%;
            }
        }

        @media only screen and(max-width: 768px) {
            div#fpost div.col-lg-3.col-md-6.col-sm-6.col-12.post-list.popular-post.item {
                flex: 0 0 auto;
                width: 50%;
            }
        }


        /* Price button design end */


        .subpage_explore:after {
            content: "\f078";
            color: #03234d;
            font-weight: bold;
            float: right;
            margin-left: 156px;
            font-family: "Font Awesome 5 Free";
        }

        @media only screen and (max-width: 1400px) {
            .subpage_explore:after {
                margin-left: 110px !important;
            }
        }

        @media only screen and (max-width: 1200px) {
            .subpage_explore:after {
                margin-left: 65px !important;
            }
        }

        @media only screen and (max-width: 991px) {
            .subpage_explore:after {
                margin-left: 180px !important;
            }
        }

        @media only screen and (max-width: 767px) {
            .subpage_explore:after {
                margin-left: 89px !important;
            }
        }


        @media only screen and (max-width: 540px) {
            .subpage_explore:after {
                margin-left: 348px !important;
            }
        }

        @media only screen and (max-width: 430px) {
            .subpage_explore:after {
                margin-left: 237px !important;
            }
        }

        @media only screen and (max-width: 412px) {
            .subpage_explore:after {
                margin-left: 220px !important;
            }
        }

        @media only screen and (max-width: 414px) {
            .subpage_explore:after {
                margin-left: 220px !important;
            }
        }

        @media only screen and (max-width: 390px) {
            .subpage_explore:after {
                margin-left: 198px !important;
            }
        }

        @media only screen and (max-width: 375px) {
            .subpage_explore:after {
                margin-left: 183px !important;
            }
        }

        @media only screen and (max-width: 360px) {
            .subpage_explore:after {
                margin-left: 167px !important;
            }
        }

        @media only screen and (max-width: 344px) {
            .subpage_explore:after {
                margin-left: 152px !important;
            }
        }

        @media only screen and (min-width: 344px) and (max-width:1280px) {
            div#SendEmailBox {
                right: -60px !important;
            }
        }
    </style>

    {{-- banner area start --}}


    <section class="banner__slider">
        <div class="slider stick-dots">
            @if (count($sliders))
                @foreach ($sliders as $slide)
                <div class="slide" style="background: {{ $slide->bg_color ?? '' }} @if ($slide->slider_bg) url('{{ asset('web/images/slider/' . $slide->slider_bg) }}') @endif no-repeat center center; background-size: cover;">
                    <div class="slide__content {{ $slide->text_position ?? 'slide__content__left' }}">
                        <div class="slide__content--headings">
                            <h2 class="animated top-title" data-animation-in="fadeInUp" data-delay-in="0.3" style="color:{{ $slide->title_color ?? '#ffad33' }};">
                                {{ $slide->title ?? '' }} 
                            </h2>
                            <p class="animated title" data-animation-in="fadeInUp" style="color:{{ $slide->sub_title_color ?? '#03234d' }};">
                                {{ $slide->subtitle ?? '' }}
                            </p>
            
                            @if (!empty($slide->Sliderlist))
                                @php 
                                    $columns = $slide->column_number ?? 1; // Default to 1 column if not set
                                    $itemsPerColumn = ceil(count($slide->Sliderlist) / $columns);
                                @endphp
            
                                <div class="row">
                                    @for ($i = 0; $i < $columns; $i++)
                                        <div class="col-md-{{ 6 / $columns }}">
                                            <ul class="animated" data-animation-in="fadeInUp">
                                                @foreach ($slide->Sliderlist->slice($i * $itemsPerColumn, $itemsPerColumn) as $item)
                                                    <li style="color:{{ $slide->list_color ?? '#ffad33' }};">
                                                        <i class="fa fa-check" style="color:{{ $slide->list_color ?? '#ffad33' }}"></i> 
                                                        {{ $item->list ?? '' }}
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endfor
                                </div>
                            @endif
            
                            @if ($slide->title || $slide->subtitle)                                    
                                <a href="{{ url('/client/plancomparison') }}?submenu_slug={{ @lastSegment(request()->path()) }}" 
                                class=" btn button-custom animated" 
                                data-animation-in="fadeInUp" 
                                target="_blank" 
                                style="background-color: {{ $slide->btn_clr ?? '#ffad33' }};
                                      color: {{ $slide->btn_text_clr ?? '#ffffff' }};
                                      border-radius: 35px; ">
                                    Explore Plans
                                </a>
                            @endif

                        </div>
                    </div>
            
                    @if ($slide->pic && $slide->pic != "" && $slide->pic != 'null' && $slide->pic != null)
                        <div class="slide__content_img slide__content_img_right" style="display: flex; justify-content:end;">
                            <img class="animated top-title" data-animation-in="fadeInRight" data-delay-in="0.3" src="{{ asset('web/images/slider/' . $slide->pic) }}" alt="{{ $slide->pic ?? '' }}">
                        </div>
                    @endif
                </div>
                @endforeach
            @else
                <div class="slide">
                    <div class="slide__content slide__content__left">
                        <div class="slide__content--headings text-left">
                            {{-- <p class="animated top-title" data-animation-in="fadeInUp" data-delay-in="0.3"> Test</p>
                            <h2 class="animated title" data-animation-in="fadeInUp">Testtt</h2> --}}

                            <h2 class="animated top-title" data-animation-in="fadeInUp" data-delay-in="0.3"
                                style="font-size:1.5rem !important; font-weight:700 !important;">
                                Test </h2>
                            <p class="animated title" data-animation-in="fadeInUp"
                                style="font-size:1.3rem !important; font-weight:600 !important;">
                                Testtt</p>
                            <ul class="animated" data-animation-in="fadeInUp">
                                <li><i class="fa fa-check"></i> 9 Data Centres across 5 countries</li>
                                <li><i class="fa fa-check"></i> Quickest Response time - 15 minutes</li>
                                <li><i class="fa fa-check"></i> Multilingual support - 7+ Regional Languages</li>
                            </ul>
                            <a href="{{ url('/client/plancomparison') }}?submenu_slug={{ @lastSegment(request()->path()) }}"
                                class="btn-light btn button-custom animated btn-custom-primary"
                                data-animation-in="fadeInUp" target="_blank">Explore Plans</a>
                        </div>
                    </div>
                    <div class="slide__content_img slide__content_img_right col-xl-6 col-lg-6 col-md-6 col-sm-12 col"
                        style="display: flex; justify-content:end;">
                        <img class="animated top-title" data-animation-in="fadeInRight" data-delay-in="0.3"
                            src="{{ asset('web/home/images/web-migrations.png') }}" alt="#">
                    </div>
                </div>
            @endif
        </div>
        <svg xmlns="http://www.w3.org/2000/svg" style="display: none;">
            <symbol xmlns="http://www.w3.org/2000/svg" viewBox="0 0 44 44" width="44px" height="44px" id="circle"
                fill="none" stroke="currentColor">
                <circle r="20" cy="22" cx="22" id="test"></circle>
            </symbol>
        </svg>
    </section>
    {{-- banner area stop --}}

    {{-- Benefits of SSL/TLS Certificates Start --}}

    <section class="popular-product-area vnetarea vnet-sction" style="padding: 50px 0px 80px;">
        <div class="container">
            <h3 class="section-title">{{ $single->benefits_title ?? '' }} <span>
                    {{ $single->benefits_orange_title ?? '' }}</span></h3>
            <center>
                <p>{!! nl2br($single->benefits_desc ?? '') !!}</p>
            </center>
            <div class="row justify-content-center g-4 ml-0">
                @foreach ($benefits as $item)
                    <div class="col-xl-6 col-lg-6 col-sm-12 col-12">
                        <div class="dm-pp-domain-item position-relative overflow-hidden zindex-1 match-height-item">
                            <div class="d-flex align-items-center">
                                <div class="icon-wrapper">
                                    <img class="benifit_icon" src="{{ asset('web/images/ssl/' . $item->pic) }}"
                                        alt="#">
                                </div>
                                <h3 class="text-capitalize">{{ $item->title ?? '' }}</h3>
                            </div>
                            <span class="subtitle">{{ $item->desc ?? '' }}</span>
                            <span class="circle-small position-absolute"></span>
                            <span class="circle-shape shape-1 position-absolute"></span>
                            <span class="circle-shape shape-2 position-absolute"></span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Benefits of SSL/TLS Certificates stop --}}

    <section class="browser-bar-section">
        <div class="container">
            <div class="browser-main">
                <div class="browser-actions">
                    <div class="left-key"></div>
                    <div class="right-key"></div>
                    <div class="refresh-key"></div>
                </div>
                <div class="address-bar"><span class="lock-icon"><img width="27" height="36"
                            decoding="async" src="https://www.ssl2buy.com/wp-content/uploads/2021/12/lock-icon.png"
                            alt="lock"
                            data-lazy-src="https://www.ssl2buy.com/wp-content/uploads/2021/12/lock-icon.png"
                            data-ll-status="loaded" class="entered lazyloaded"><noscript><img width="27"
                                height="36" decoding="async"
                                src="https://www.ssl2buy.com/wp-content/uploads/2021/12/lock-icon.png"
                                alt="lock" /></noscript></span><span class="verified-txt">Verified Business
                        [US]</span><span class="domain-txt">https://www.domain.com</span>
                </div>
            </div>
        </div>
        {{-- </div> --}}
    </section>



    {{-- plan section start --}}
    @if ($plan->success)
        <section class="ssl_plan">
            {{-- {{ dd($plan->success) }} --}}
            <div class="container">
                @if (!empty($pricing) && $pricing->isNotEmpty())
                    <p class="text-center">{{ $pricing->first()->desc ?? '' }}</p>
                @else
                    <p class="text-center">Buy SSL certificates at lowest price <span
                            style="color: #50aa27; text-transform: uppercase; font-weight: 800;">save up to
                            85%</span>
                    </p>
                @endif

                <nav class="nav nav-pills nav-justified d-flex justify-content-center align-items-center">
                    <div class="nav nav-items mb-30" id="nav-tab" role="tablist">
                        <button class="nav-link active mx-2" id="nav-space-wise-tab" data-bs-toggle="tab"
                            data-bs-target="#nav-space-wise" type="button" role="tab"
                            aria-controls="nav-spacewise" aria-selected="true">Product wise</button>
                        <button class="nav-link mx-2" id="nav-domain-wise-tab" data-bs-toggle="tab"
                            data-bs-target="#nav-domain-wise" type="button" role="tab"
                            aria-controls="nav-domainwise" aria-selected="false">Brand wise</button>
                    </div>
                </nav>
                <div id="fpost">
                    {{-- <input type="hidden" name="QuickLimit" id="QuickLimit" value="1">
                    <input type="hidden" name="IsScroll" id="IsScroll" value="0"> --}}
                    <div id="fpost">
                        {{-- <input type="hidden" name="QuickLimit" id="QuickLimit" value="1">
                        <input type="hidden" name="IsScroll" id="IsScroll" value="0"> --}}
                        <div id="fpost" class="row post-list-main">
                            @php
                                $totalItems = count($sslplansdata);
                                // dd($sslplansdata);
                            @endphp
                            @foreach ($sslplansdata as $list)
                                @foreach ($list['sslPlan'] as $key => $type)
                                    @if ($loop->iteration != $totalItems + 1)
                                        <div class="col-lg-3 col-md-6 col-sm-6 col-12 post-list popular-post item"
                                            data-planid="{{ $list['sslPlan'][0]->id }}" data-plan_type="SSL"
                                            data-type="{{ $type->type }}" id="sslplan">
                                            <div class="post-list-inner">
                                                <div class="post-list-top p-3">
                                                    <small style="color: #666; font-size:14px;">
                                                        {{ $list['sslPlan'][$key]->brand_name ?? 'Brand name' }}
                                                    </small>
                                                    <h3 class="entry-title">

                                                        <a href="javascript:void(0)"
                                                            style="color: #03234d; font-weight:bolder; font-size:22px;"
                                                            class="mt-1">{{ Str::upper($list['ssl_plan_name']) }}</a>

                                                    </h3>
                                                    <div class="post-list-price">
                                                        <div class="dropdown">
                                                            <button class="dropdown-toggle" id="dropdownMenuButton"
                                                                data-toggle="dropdown" aria-haspopup="true"
                                                                aria-expanded="false">
                                                                <ul>
                                                                    @foreach ($list['plan_price'] as $key => $price)
                                                                        @if ($loop->iteration == 1)
                                                                            <li class="dropdown-item p-2"
                                                                                data-billingtext={{ $price->Years }}
                                                                                data-amount="{{ $price->price }}"
                                                                                data-billing_discount="{{ $price->billing_discount }}">
                                                                                @if ($price->billing_discount != 0)
                                                                                    <div
                                                                                        class="pricing-dropdown-billing-title text-left mb-3 mt-1">
                                                                                        <span
                                                                                            class="customtooltiptext">
                                                                                            <sub> Orignal Price:
                                                                                                <span
                                                                                                    class="orignalstrikethroughprice"
                                                                                                    data-id=""
                                                                                                    style="text-decoration: line-through !important; margin-left: 5px;">{{ $price->price }}</span>
                                                                                            </sub>
                                                                                        </span>
                                                                                    </div>
                                                                                @else
                                                                                    {{ '' }}
                                                                                @endif

                                                                                <div class="pricing-dropdown-title"
                                                                                    style="font-weight: bolder;"><span
                                                                                        class="d-block">
                                                                                        {{ $price->Years }} @
                                                                                    </span><span
                                                                                        class="d-inline-block price_amount"
                                                                                        data-amount="{{ $price->price }}"
                                                                                        data-discount="{{ $price->billing_discount }}"
                                                                                        style="color:#FFAD33;">₹{{ round($price->price - ($price->price * $price->billing_discount) / 100) }}</span>
                                                                                </div>
                                                                                @if ($price->billing_discount != 0)
                                                                                    <span
                                                                                        class="price-save d-block mx-auto text-center"
                                                                                        style="width: 50px; line-height: 10px; font-size: 10px;">Save
                                                                                        {{ $price->billing_discount . '%' }}
                                                                                    </span>
                                                                                @else
                                                                                    {{ '' }}
                                                                                @endif
                                                                            </li>
                                                                        @endif
                                                                    @endforeach
                                                                </ul>
                                                            </button>
                                                            <ul class="dropdown-menu"
                                                                aria-labelledby="dropdownMenuButton"
                                                                style="display: none !important;">
                                                                @foreach ($list['plan_price'] as $key => $price)
                                                                    <li class="dropdown-item subitems planPrice p-2"
                                                                        data-pid=""
                                                                        data-billingtext="{{ $price->Years }}"
                                                                        data-amount="1125"
                                                                        data-billing_discount="{{ $price->billing_discount }}">
                                                                        @if ($price->billing_discount != 0)
                                                                            <div
                                                                                class="pricing-dropdown-billing-title text-left mb-3 mt-1">
                                                                                <span class="customtooltiptext">
                                                                                    <sub>Orignal
                                                                                        Price:
                                                                                        <span
                                                                                            class="orignalstrikethroughprice"
                                                                                            data-id=""
                                                                                            style="text-decoration: line-through !important; margin-left: 5px;">{{ $price->price }}</span></sub></span>
                                                                            </div>
                                                                        @else
                                                                            {{ '' }}
                                                                        @endif
                                                                        <div class="pricing-dropdown-title"
                                                                            style="font-weight: bolder;"><span
                                                                                class="d-block">
                                                                                {{ $price->Years }} @ </span><span
                                                                                class="d-inline-block price_amount"
                                                                                data-amount="{{ $price->price }}"
                                                                                data-discount="{{ $price->billing_discount }}"
                                                                                style="color:#ffad33;">{{ round($price->price - ($price->price * $price->billing_discount) / 100) }}</span>
                                                                        </div>
                                                                        @if ($price->billing_discount != 0)
                                                                            <span
                                                                                class="price-save d-block mx-auto text-center"
                                                                                style="width: 50px; line-height: 10px; font-size: 10px;">Save
                                                                                {{ $price->billing_discount . '%' }}</span>
                                                                        @else
                                                                            {{ '' }}
                                                                        @endif
                                                                    </li>
                                                                @endforeach

                                                            </ul>
                                                        </div>
                                                    </div>
                                                    <div id="post-list-button" class="post-list-button"
                                                        style="font-size:10px;">
                                                        <span
                                                            class="template-btn rounded-pill btn-custom-primary btnpurchase p-2 m-0"
                                                            style="width:80px;">
                                                            <font style="font-size: 12px;">Buy Now</font>
                                                        </span>
                                                    </div>
                                                </div>

                                                <div class="post-list-bottom p-3" style="margin-top: -17px;">
                                                    <ul class="spec-list">
                                                        @foreach ($list['specifications'] as $index => $item)
                                                            @if ($index > 3)
                                                                <li class="justify-content-start"
                                                                    style="display: none;"><i
                                                                        class="fa-solid fa-check hidecontent"
                                                                        style="color:#00af91; margin-right:3px"></i>
                                                                    {!! nl2br(e($item->name)) !!}
                                                                </li>
                                                            @else
                                                                <li class="d-flex justify-content-start">
                                                                    <i class="fa-solid fa-check"
                                                                        style="color:#00af91; margin-right:3px"></i>
                                                                    {!! nl2br(e($item->name)) !!}
                                                                </li>
                                                            @endif
                                                        @endforeach

                                                        <li id="explore-more-btn" class="explore-more-btn"
                                                            style="display: block;" onclick="showMoreSpecs(this)">
                                                            <div
                                                                class="group-btn d-flex justify-content-between align-items center mt-2 nav-link-view show">
                                                                <a href="javascript:void(0);">View
                                                                    More Features</a>
                                                                <i class="fa fa-angle-down mx-2 less-icon"></i>
                                                            </div>
                                                        </li>
                                                        <li id="explore-less-btn" class="explore-less-btn"
                                                            onclick="showLessSpecs(this)" style="display: none;">
                                                            <div
                                                                class="group-btn d-flex justify-content-between align-items center mt-2 nav-link-view hide">
                                                                <a href="javascript:void(0);">View
                                                                    Less Features</a>
                                                                <i class="fa fa-angle-up mx-2 less-icon"></i>
                                                            </div>
                                                        </li>
                                                        {{-- Explore More Button End --}}
                                                        <li>
                                                            <div class="ptable-description"
                                                                style="padding-left: 0px;padding-right: 0px;">
                                                                <a href="javascript:void(0)"
                                                                    class="subpage_explore">Explore More</a>
                                                            </div>
                                                        </li>
                                                        <div class="ptable-features ptable-description">
                                                            <div class="subpage-exp-content">
                                                                <div class="explore-more-sec">
                                                                    <div class="explore-more-content mb-15"
                                                                        style="display: none;">
                                                                        <ul class="subpage_exp_mt">
                                                                            <li
                                                                                class="d-flex justify-content-between mt-2 mb-3">
                                                                                <span class="dropdown">
                                                                                    <a class="d-flex specification_name dropbtn"
                                                                                        style="color:black !important;"><img
                                                                                            src="{{ asset('web/vnet/images/share.png') }}"
                                                                                            alt="# ">Send to</a>
                                                                                    <div class="dropdown-content"
                                                                                        id="SendEmailBox"
                                                                                        style="background-color: #ffffff !important;top: 28px !important;text-align:left;">

                                                                                        <a
                                                                                            href="mailto:shwetaa@vmail.in.net?subject=Send Plan-{{ $list['sslPlan'][0]->id }} Link&body={{ $App_url }}client/plan/{{ $list['sslPlan'][0]->id }}"><i
                                                                                                class="fa fa-envelope"
                                                                                                aria-hidden="true"style="color:#ffad03"></i>
                                                                                            Mail</a>

                                                                                        {{-- <a href="javascript:void(0)"
                                                                                            class="copy-link"
                                                                                            data-link="{{ $App_url }}client/plan/{{ $list['sslPlan'][0]->id }}"
                                                                                            data-toggle="tooltip"
                                                                                            data-placement="bottom"
                                                                                            data-container="body"
                                                                                            data-trigger="click"
                                                                                            data-html="true"
                                                                                            title="Copied">
                                                                                            <i class="fa-solid fa-copy mr-2"
                                                                                                style="color:#ffad03"></i>
                                                                                            Copy Link
                                                                                        </a> --}}
                                                                                        <a href="javascript:void(0)"
                                                                                            class="copy-link"
                                                                                            data-link="{{ $App_url }}client/plan/{{ $list['sslPlan'][0]->id }}">
                                                                                            <i class="fa-solid fa-copy mr-2"
                                                                                                style="color:#ffad03"></i>
                                                                                            Copy Link
                                                                                        </a>

                                                                                    </div>
                                                                                </span>
                                                                            </li>
                                                                            <li
                                                                                class="d-flex justify-content-between mt-2 mb-3">
                                                                                <a href="{{ $client_url }}/wishlist/{{ $list['sslPlan'][0]->id }}"
                                                                                    class="d-flex specification_name"><img
                                                                                        src="{{ asset('web/vnet/images/save-instagram.png') }}"
                                                                                        alt="# "> Save for
                                                                                    Later</a>
                                                                            </li>
                                                                            <li
                                                                                class="d-flex justify-content-between mt-2 mb-3">
                                                                                <a href="{{ route('download-plan', $list['sslPlan'][0]->id) }}"
                                                                                    target="_blank"
                                                                                    class="d-flex specification_name"><img
                                                                                        src="{{ asset('web/vnet/images/download.png') }}"
                                                                                        alt="# "> Download
                                                                                    PDF</a>
                                                                            </li>
                                                                        </ul>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        {{-- Explore More Button End --}}
                                                    </ul>
                                                </div>
                                                <div id="post-list-popup" class="post-list-popup">
                                                    <div id="post-list-popup-close" class="post-list-popup-close">
                                                        <a href="javascript:void(0);">Close</a>
                                                    </div>
                                                    <div class="post-list-popup-main">
                                                        <div class="post-list-popup-left">
                                                            <div class="post-list-popup-subscription">
                                                                <span>Validity:</span>
                                                                <select id="subyear">
                                                                    @foreach ($list['plan_price'] as $price)
                                                                        <option
                                                                            value="{{ isset($price->billing_cycle_year) ? $price->billing_cycle_year : '' }}">
                                                                            {{ isset($price->billing_cycle_year) ? $price->billing_cycle_year : '' }}
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                            <div class="post-list-popup-price"><span>INR</span> ₹
                                                                @foreach ($list['plan_price'] as $price)
                                                                    <option value="{{ $price->price }}">
                                                                        {{ $price->price }}</option>
                                                                @endforeach
                                                            </div>
                                                        </div>
                                                        <div class="post-list-popup-right">
                                                            <div class="post-list-popup-button">
                                                                <a href="https://store.ssl2buy.com/configuration/addtocart/301/5/1/0"
                                                                    class="template-btn rounded-pill btn-custom-primary m-10 front-addcart-tracking front-addcart-301-track">Add
                                                                    To Cart</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    @endif
                                @endforeach
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @else
        <section class="ssl_plan">
            <div class="container">
                <p class="text-center">Buy SSL certificates at lowest price <span
                        style="color: #50aa27; text-transform: uppercase; font-weight: 800;">save up to
                        85%</span>
                </p>
                <nav class="nav nav-pills nav-justified d-flex justify-content-center align-items-center">
                    <div class="nav nav-items mb-30" id="nav-tab" role="tablist">
                        <button class="nav-link active mx-2" id="nav-space-wise-tab" data-bs-toggle="tab"
                            data-bs-target="#nav-space-wise" type="button" role="tab"
                            aria-controls="nav-spacewise" aria-selected="true">Product wise</button>
                        <button class="nav-link mx-2" id="nav-domain-wise-tab" data-bs-toggle="tab"
                            data-bs-target="#nav-domain-wise" type="button" role="tab"
                            aria-controls="nav-domainwise" aria-selected="false">Brand wise</button>
                    </div>
                </nav>
                <div id="fpost">
                    <input type="hidden" name="QuickLimit" id="QuickLimit" value="1">
                    <input type="hidden" name="IsScroll" id="IsScroll" value="0">
                    <div id="fpost" class="row post-list-main">
                        <div class="post-list col-xl-3 col-lg-4 col-md-6 col-sm-12 col-12 popular-post item"
                            data-planid=1 data-plan_type="SSL">
                            <div class="post-list-inner">
                                <div class="post-list-top">
                                    <div class="post_img"><img
                                            src="https://www.ssl2buy.com/wp-content/plugins/quickssl_finder/images/brand-comodo.svg"
                                            class="attachment-post-thumbnail wp-post-image entered lazyloaded"
                                            alt="comodo" width="118" height="25"
                                            data-lazy-src="https://www.ssl2buy.com/wp-content/plugins/quickssl_finder/images/brand-comodo.svg"
                                            data-ll-status="loaded"><noscript><img
                                                src="https://www.ssl2buy.com/wp-content/plugins/quickssl_finder/images/brand-comodo.svg"
                                                class="attachment-post-thumbnail wp-post-image" alt="comodo"
                                                width="118" height="25" /></noscript></div>
                                    <h3 class="entry-title"><a
                                            href="https://www.ssl2buy.com/comodo-positive-ssl.php">SSL</a>
                                    </h3>
                                    <div class="post-list-price">
                                        <span class="rrp_price"></span>
                                        <input type="hidden" class="billing_id" id="billing_id" value=1>
                                        <span class="main_price planPrice">₹ 1000</span>
                                    </div>

                                </div>
                                <div class="post-list-bottom">
                                    <ul>
                                        <li>
                                            <i class="fa fa-dot-circle-o" style="color:#ffad33; margin-right:3px"></i>
                                            Easy to install
                                        </li>
                                    </ul>
                                </div>

                                <div id="post-list-popup" class="post-list-popup">
                                    <div id="post-list-popup-close" class="post-list-popup-close"><a
                                            href="javascript:void(0);">Close</a></div>
                                    <div class="post-list-popup-main">
                                        <div class="post-list-popup-left">
                                            <div class="post-list-popup-subscription">
                                                <span>Validity:</span>
                                                <select id="subyear">
                                                    {{-- <option value="{{ $list['billing_cycle'] }}">
                                                {{ $list['billing_cycle'] }}</option> --}}
                                                </select>
                                            </div>
                                            <div class="post-list-popup-price"><span>INR</span> ₹
                                                1000</div>
                                        </div>
                                        <div class="post-list-popup-right">
                                            <div class="post-list-popup-button"><a
                                                    href="https://store.ssl2buy.com/configuration/addtocart/301/5/1/0"
                                                    class="template-btn rounded-pill btn-custom-primary m-10 front-addcart-tracking front-addcart-301-track">Add
                                                    To Cart</a></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif


    {{-- plan section stop --}}

    {{-- SSL Installation Start --}}
    <section
        class="elementor-section elementor-top-section elementor-element elementor-element-52e6a53 elementor-section-boxed elementor-section-height-default elementor-section-height-default"
        data-id="52e6a53" data-element_type="section"
        data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
        <div class="container">
            <div class="elementor-container elementor-column-gap-default">
                <div class="elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-d4bda67"
                    data-id="d4bda67" data-element_type="column">
                    <div class="d-flex elementor-widget-wrap elementor-element-populated">
                        <section
                            class="elementor-inner-section elementor-element elementor-element-dd86245 elementor-section-boxed elementor-section-height-default elementor-section-height-default"
                            data-id="dd86245" data-element_type="section">
                            <div class="d-flex container elementor-container elementor-column-gap-default">
                                <div class="elementor-column elementor-col-50 elementor-inner-column elementor-element elementor-element-217559b"
                                    data-id="217559b" data-element_type="column">
                                    <div class="elementor-widget-wrap elementor-element-populated">
                                        <div class="elementor-element elementor-element-be82703 elementor-widget elementor-widget-restly_image"
                                            data-id="be82703" data-element_type="widget"
                                            data-widget_type="restly_image.default">
                                            <div class="elementor-widget-container">
                                                {{-- <div class="restly-image-wrapper">
                                                    <div class="shape image-shape2"></div>
                                                    <div class="image-shape"></div>
                                                    <div class="restly-image">
                                                        @foreach ($installations as $item)
                                                        <img fetchpriority="high" width="465" height="504"
                                                            src="https://wptf.themepul.co/restly/wp-content/uploads/2021/04/about.png"
                                                            class="attachment-full size-full wp-image-33"
                                                            alt="" decoding="async">
                                                            <img class="attachment-full size-full wp-image-33" width="465" height="504" src="{{ asset('web/images/ssl/' . $item->pic) }}" alt="#">
                                                        @endforeach

                                                    </div>
                                                </div> --}}
                                                <div class="video-wrapper">
                                                    {{-- <p><img decoding="async" src="https://www.ssl2buy.com/wp-content/uploads/2021/12/laptop-screen.png"
                                                            alt="laptop" width="938" height="501"
                                                            data-lazy-src="https://www.ssl2buy.com/wp-content/uploads/2021/12/laptop-screen.png"
                                                            data-ll-status="loaded" class="entered lazyloaded"><noscript><img decoding="async"
                                                                src="https://www.ssl2buy.com/wp-content/uploads/2021/12/laptop-screen.png" alt="laptop"
                                                                width="938" height="501" /></noscript>

                                                            </p> --}}
                                                    <p class="mt-5"><img decoding="async"
                                                            src="https://www.ssl2buy.com/wp-content/uploads/2021/12/laptop-screen.png"
                                                            alt="laptop" width="500" height="100"
                                                            data-lazy-src="https://www.ssl2buy.com/wp-content/uploads/2021/12/laptop-screen.png"
                                                            data-ll-status="loaded"
                                                            class="entered lazyloaded"><noscript><img decoding="async"
                                                                src="https://www.ssl2buy.com/wp-content/uploads/2021/12/laptop-screen.png"
                                                                alt="laptop" width="500"
                                                                height="100" /></noscript>

                                                    </p>
                                                    <div class="video-box">
                                                        <p><img class="video_logo" decoding="async"
                                                                src="{{ asset('web/vnet/images/logo.png') }}"
                                                                alt="video" width="609" height="391"
                                                                data-lazy-src="https://www.ssl2buy.com/wp-content/uploads/2021/12/video-thumb.png"
                                                                data-ll-status="loaded"
                                                                class="entered lazyloaded"><noscript><img
                                                                    decoding="async"
                                                                    src="https://www.ssl2buy.com/wp-content/uploads/2021/12/video-thumb.png"
                                                                    alt="video" width="609"
                                                                    height="391" /></noscript></p>
                                                        <div class="play-button"><img decoding="async"
                                                                src="https://www.ssl2buy.com/wp-content/uploads/2021/12/play-icon.png"id="cover"
                                                                alt="play" width="33" height="37"
                                                                data-lazy-src="https://www.ssl2buy.com/wp-content/uploads/2021/12/play-icon.png"
                                                                data-ll-status="loaded"
                                                                class="entered lazyloaded"><noscript><img
                                                                    decoding="async"
                                                                    src="https://www.ssl2buy.com/wp-content/uploads/2021/12/play-icon.png"
                                                                    alt="play" width="33"
                                                                    height="37" /></noscript></div>
                                                        <p> <iframe class="vdo-poster" width="560" height="315"
                                                                src="https://www.youtube.com/embed/-CZLMV2FrCM?rel=0&playlist=-CZLMV2FrCM&loop=1"
                                                                frameborder="0"
                                                                allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture"
                                                                id="player"></iframe></p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="elementor-column elementor-col-50 elementor-inner-column elementor-element elementor-element-514a3f5"
                                    data-id="514a3f5" data-element_type="column">
                                    <div class="elementor-widget-wrap elementor-element-populated">
                                        <div class="elementor-element elementor-element-bbf1b30 elementor-widget elementor-widget-restly_about"
                                            data-id="bbf1b30" data-element_type="widget"
                                            data-widget_type="restly_about.default">
                                            <div class="elementor-widget-container">
                                                <div class="restly-about-wrapper">
                                                    @foreach ($installations as $item)
                                                        <div class="restly-about-content text-left">

                                                            <h6 class="restly-about-stitle">
                                                                <span>{{ $item->title ?? '' }}</span>
                                                            </h6>

                                                            <h3 class="restly-about-title">
                                                                {{ $single->ssl_installation_title ?? '' }}
                                                                <span>{{ $single->ssl_installation_orange_title ?? '' }}</span>
                                                            </h3>
                                                            <div class="restly-about-dec">
                                                                <p>{!! nl2br($item->desc ?? '') !!}</p>
                                                                <ul>
                                                                    {!! str($item->list ?? '') !!}
                                                                </ul>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                    </div>
                </div>
            </div>
        </div>
    </section>
    {{-- SSL Installation Stop --}}

    <section class="brand-detail-section">
        <div class="container">
            <h3 class="section-title text-center" data-aos="fade-up">
                {{ $single->ssl_certificate_title ?? '' }}<span>
                    {{ $single->ssl_certificate_orange_title ?? '' }}</span></h3>

            <center>
                <p>{!! nl2br($single->ssl_certificate_desc ?? '') !!}</p>
            </center>
            <div class="row image-left-content">
                @foreach ($certificates as $item)
                    <div class="col-xl-7 col-lg-7 col-md-12 col-sm-12 col-12">
                        <p data-aos="fade-left"> {!! nl2br($item->desc ?? '') !!}</p>
                        <span class="features-list-li">
                            {!! str($item->list ?? '') !!}
                        </span>
                    </div>
                    <div class="col-xl-5 col-lg-5 col-md-12 col-sm-12 col-12">
                        <h5 class="margint-10">{{ $item->title ?? '' }}</h5>
                        <p><img class="brandlogos entered lazyloaded" width="525" height="287"
                                src="{{ asset('web/images/ssl/' . $item->pic) }}" alt="#"></p>
                    </div>
                @endforeach
            </div>
    </section>

    {{-- SSL vedio Start --}}
    {{-- <section class="home-video-main">
        <div class="container pt-0">
            <div class="video-wrapper">
                <p><img decoding="async" src="https://www.ssl2buy.com/wp-content/uploads/2021/12/laptop-screen.png"
                        alt="laptop" width="938" height="501"
                        data-lazy-src="https://www.ssl2buy.com/wp-content/uploads/2021/12/laptop-screen.png"
                        data-ll-status="loaded" class="entered lazyloaded"><noscript><img decoding="async"
                            src="https://www.ssl2buy.com/wp-content/uploads/2021/12/laptop-screen.png" alt="laptop"
                            width="938" height="501" /></noscript>

                        </p>
                        <p><img decoding="async" src="https://www.ssl2buy.com/wp-content/uploads/2021/12/laptop-screen.png"
                            alt="laptop" width="500" height="100"
                            data-lazy-src="https://www.ssl2buy.com/wp-content/uploads/2021/12/laptop-screen.png"
                            data-ll-status="loaded" class="entered lazyloaded"><noscript><img decoding="async"
                                src="https://www.ssl2buy.com/wp-content/uploads/2021/12/laptop-screen.png" alt="laptop"
                                width="500" height="100" /></noscript>

                            </p>
                <div class="video-box">
                    <p><img class="video_logo" decoding="async" src="{{ asset('web/vnet/images/logo.png') }}" alt="video" width="609" height="391" data-lazy-src="https://www.ssl2buy.com/wp-content/uploads/2021/12/video-thumb.png" data-ll-status="loaded" class="entered lazyloaded"><noscript><img decoding="async" src="https://www.ssl2buy.com/wp-content/uploads/2021/12/video-thumb.png" alt="video" width="609" height="391" /></noscript></p>
                    <div class="play-button"><img decoding="async"
                            src="https://www.ssl2buy.com/wp-content/uploads/2021/12/play-icon.png"id="cover" alt="play"
                            width="33" height="37"
                            data-lazy-src="https://www.ssl2buy.com/wp-content/uploads/2021/12/play-icon.png"
                            data-ll-status="loaded" class="entered lazyloaded"><noscript><img decoding="async"
                                src="https://www.ssl2buy.com/wp-content/uploads/2021/12/play-icon.png" alt="play"
                                width="33" height="37" /></noscript></div>
                    <p> <iframe class="vdo-poster" width="560" height="315" src="https://www.youtube.com/embed/-CZLMV2FrCM?rel=0&playlist=-CZLMV2FrCM&loop=1" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" id="player"></iframe></p>
                </div>
            </div>
        </div>
    </section> --}}
    {{-- SSL vedio Stop --}}


    {{-- Support Start --}}
    <section id="design supoport-main" class=" expert-support-area">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-xl-7 col-lg-7 col-md-12 col-sm-12 text-left order-2 order-lg-1">
                    <div class="stats-text">
                        <div class="home-text" data-aos="fade-right">
                            <h3 class="section-title mt-3 mb-3 title-white support_24_h3">
                                {{ $single->support_title ?? '' }}
                                <span>{{ $single->support_orange_title ?? '' }}
                                </span>
                            </h3>
                            <p class="sub-heading mb-3 text-justify support_24_p">{!! nl2br($single->support_desc ?? '') !!}
                            </p>
                            @foreach ($anytimes as $item)
                                <a href="{{ $item->link ?? '' }}"
                                    class="expert-support-btn mb-2 support-btn talk btn-custom-primary btn-yellow text-center">
                                    <span class="mr-8"><?php echo $item->icon; ?></span> {{ $item->title }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="col-xl-5 col-lg-5 col-md-12 col-sm-12 text-left align-self-end feature-img order-1 order-lg-2"
                    data-aos="fade-left">
                    <img src="{{ asset('web/images/24-7-support.png') }}" class="img-fluid" alt="support">
                </div>
            </div>
        </div>
    </section>
    {{-- Support  End --}}

    {{-- Faq start --}}

    <section class="sh-control-panel bg-cloud-faq position-relative overflow-hidden zindex-1">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-5">
                    <div class="sh-section-title text-center">
                        <h3 class="section-title">Frequently Asked <span>Questions</span></h3>
                    </div>
                </div>
            </div>
            <div class="row mt-5 align-items-center">
                <div class="col-lg-6">
                    <div class="sh-cp-left position-relative zindex-1 mb-5 mb-lg-0">
                        <div class="accordion cp-accordion" id="cp_accordion">
                            @forelse ($faqs as $key => $faq)
                                @if ($key == 0)
                                    <div class="accordion-single">
                                        <div class="accordion-header">
                                            <a href="#one" data-bs-toggle="collapse" aria-expanded="false"
                                                class="collapsed">
                                                <h6 class="text-white">{{ $faq->question }}</h6>
                                            </a>
                                        </div>
                                        <div class="accordion-collapse collapse" id="one"
                                            data-bs-parent="#cp_accordion" style="">
                                            <div class="accordion-body">
                                                <p><?php echo $faq->answer; ?></p>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                @if ($key == 1)
                                    <div class="accordion-single">
                                        <div class="accordion-header">
                                            <a href="#two" data-bs-toggle="collapse" aria-expanded="false"
                                                class="collapsed">
                                                <h6 class="text-white">{{ $faq->question }}</h6>
                                            </a>
                                        </div>
                                        <div class="accordion-collapse collapse" id="two"
                                            data-bs-parent="#cp_accordion" style="">
                                            <div class="accordion-body">
                                                <p><?php echo $faq->answer; ?></p>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                @if ($key == 2)
                                    <div class="accordion-single">
                                        <div class="accordion-header">
                                            <a href="#three" data-bs-toggle="collapse" aria-expanded="false"
                                                class="collapsed">
                                                <h6 class="text-white">{{ $faq->question }}</h6>
                                            </a>
                                        </div>
                                        <div class="accordion-collapse collapse" id="three"
                                            data-bs-parent="#cp_accordion" style="">
                                            <div class="accordion-body">
                                                <p><?php echo $faq->answer; ?></p>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                @if ($key == 3)
                                    <div class="accordion-single">
                                        <div class="accordion-header">
                                            <a href="#four" data-bs-toggle="collapse" aria-expanded="false"
                                                class="collapsed">
                                                <h6 class="text-white">{{ $faq->question }}</h6>
                                            </a>
                                        </div>
                                        <div class="accordion-collapse collapse" id="four"
                                            data-bs-parent="#cp_accordion" style="">
                                            <div class="accordion-body">
                                                <p><?php echo $faq->answer; ?></p>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                @if ($key == 4)
                                    <div class="accordion-single">
                                        <div class="accordion-header">
                                            <a href="#five" data-bs-toggle="collapse" aria-expanded="false"
                                                class="collapsed">
                                                <h6 class="text-white">{{ $faq->question }}</h6>
                                            </a>
                                        </div>
                                        <div class="accordion-collapse collapse" id="five"
                                            data-bs-parent="#cp_accordion" style="">
                                            <div class="accordion-body">
                                                <p><?php echo $faq->answer; ?></p>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                @if ($key == 5)
                                    <div class="accordion-single">
                                        <div class="accordion-header">
                                            <a href="#six" data-bs-toggle="collapse" aria-expanded="false"
                                                class="collapsed">
                                                <h6 class="text-white">{{ $faq->question }}</h6>
                                            </a>
                                        </div>
                                        <div class="accordion-collapse collapse" id="six"
                                            data-bs-parent="#cp_accordion" style="">
                                            <div class="accordion-body">
                                                <p><?php echo $faq->answer; ?></p>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                @if ($key == 6)
                                    <div class="accordion-single">
                                        <div class="accordion-header">
                                            <a href="#seven" data-bs-toggle="collapse" aria-expanded="false"
                                                class="collapsed">
                                                <h6 class="text-white">{{ $faq->question }}</h6>
                                            </a>
                                        </div>
                                        <div class="accordion-collapse collapse" id="seven"
                                            data-bs-parent="#cp_accordion" style="">
                                            <div class="accordion-body">
                                                <p><?php echo $faq->answer; ?></p>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="sh-cp-right position-relative zindex-1">
                        <img src="{{ asset('web/images/Safe-cuate.png') }}" alt="not found" class="img-fluid">
                    </div>
                </div>
            </div>
        </div>
    </section>
    {{-- Faq stop --}}

</main>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    // $(document).ready(function() {
    //     // Initialize tooltips for all copy links
    //     $('.copy-link').tooltip({
    //         trigger: 'manual',
    //         placement: 'bottom' // Set to manual to control tooltip display
    //     });

    //     // When clicking on the copy link, show tooltip and copy the link to clipboard
    //     $('.copy-link').on('click', function() {
    //         var $this = $(this);
    //         var link = $this.data('link');

    //         navigator.clipboard.writeText(link).then(function() {
    //             // Show tooltip after copying
    //             $this.tooltip('show');
    //             // Hide tooltip after 2 seconds
    //             setTimeout(function() {
    //                 $this.tooltip('hide');
    //             }, 2000);
    //         });
    //     });
    // });

    $(document).ready(function() {
        // Destroy any pre-initialized tooltips globally
        $('[data-toggle="tooltip"]').tooltip('dispose');

        // When clicking on the copy link, show tooltip and copy the link to clipboard
        $('.copy-link').on('click', function() {
            var $this = $(this);
            var link = $this.data('link');

            // Ensure any previous tooltip is removed
            $this.tooltip('dispose');

            // Copy the link to the clipboard
            navigator.clipboard.writeText(link).then(function() {
                // Update the tooltip text to "Copied"
                $this.attr('data-bs-original-title', 'Copied');

                // Initialize the tooltip with the updated text and show it
                $this.tooltip({
                    trigger: 'manual',
                    placement: 'bottom'
                }).tooltip('show');

                // Hide the tooltip after 2 seconds
                setTimeout(function() {
                    $this.tooltip('hide');
                }, 2000);
            });
        });
    });





    jQuery('.subpage_explore').click(function(e) {
        e.preventDefault();
        var $exploreContent = jQuery(this).closest('#sslplan').find('.explore-more-content');
        $exploreContent.slideToggle('slow');
        jQuery(this).each(function() {
            var $button = jQuery(this);
            // $button.text($button.text() == 'Explore Less' ? 'Explore More' : 'Explore Less');
        });
    });



    // open popup
    // $(".post-list-button").click(function () {
    //     $(this).closest('.post-list').addClass('active');
    //     // $(this).parent().parent().parent('.post-list').addClass('active');
    // });

    $(".post-list-popup-close").click(function() {
        $(this).closest('.post-list').removeClass('active');
        // $(this).parent().parent().parent('.post-list').removeClass('active');
    });




    // for plan select option then change value
    $(document).on("change", "#subyear", function() {
        var selectedOption = $(this).val();
        // var priceText = $(this).text();
        var selected = $(this).find('option:selected');
        var price = selected.data('price');
        var year = selected.data('year');
        var mainprice = (year * price).toFixed(2);

        var mainPrice = $(this).closest('.post-list').find(".main_price");
        var popupPrice = $(this).closest('.post-list').find(".post-list-popup-price");

        mainPrice.html("₹" + price);
        popupPrice.html("<span>INR</span> " + "₹" + mainprice);
    });

    $(document).ready(function() {
        $('.btnpurchase').click(function() {
            // const selectedCountry = 'india';
            const planId = $(this).closest('.item').data('planid');
            const selectedPlanPriceId = $('#billing_id').val();
            const support = false;
            const plan_type = $(this).closest('.item').data('plan_type');

            $.ajax({
                url: `{{ route('saveSessionValue') }}`,
                method: 'POST',
                data: {
                    _token: `{{ csrf_token() }}`,
                    // selectedCountry: selectedCountry,
                    planId: planId,
                    selectedPlanPriceId: selectedPlanPriceId,
                    support: support,
                    plan_type: plan_type
                },
                success: function(response) {
                    let lastInsertedId = response.lastInsertedId;
                    window.location.href = "{{ $client_url }}/checkout?cartid=" +
                        lastInsertedId + "&is_login=no";
                },
                error: function(err) {
                    console.log("err=", err.responseText);
                }
            });
        });
    });
    document.addEventListener('DOMContentLoaded', function() {
        const productWiseTab = document.getElementById('nav-space-wise-tab');
        const brandWiseTab = document.getElementById('nav-domain-wise-tab');
        const postListItems = document.querySelectorAll('.post-list');

        productWiseTab.addEventListener('click', function() {
            filterPosts('product');
        });

        brandWiseTab.addEventListener('click', function() {
            filterPosts('brand');
        });

        function filterPosts(type) {
            postListItems.forEach(item => {
                const isBrandType = (type === 'brand');
                item.style.display = (item.dataset.type === type) ? 'block' : 'none';
                const brandImage = item.querySelector('.brand-image');
                if (brandImage) {
                    brandImage.style.display = isBrandType ? 'block' : 'none';
                }
            });
        }

        // Initial filter to show only products
        filterPosts('product');
    });


    // Price tab script start
    function showMoreSpecs(button) {
        var ul = button.closest('.spec-list');


        var liElements = ul.querySelectorAll('li:not(.explore-more-btn):not(.explore-less-btn)');


        liElements.forEach(function(li) {
            li.style.display = 'flex';
        });


        button.closest('.explore-more-btn').style.display = 'none';


        ul.querySelector('.explore-less-btn').style.display = 'block';
    }

    function showLessSpecs(button) {

        var ul = button.closest('.spec-list');


        var liElements = ul.querySelectorAll('li:not(.explore-more-btn):not(.explore-less-btn)');


        liElements.forEach(function(li, index) {
            if (index > 3) {
                li.style.display = 'none';
            }
        });


        ul.querySelector('.explore-more-btn').style.display = 'block';

        button.closest('.explore-less-btn').style.display = 'none';
    }

    // Price tab script end
</script>

@include('web.vnet.footer')
@include('web.custom.custom-script')
@include('web.custom.custom-link')
@include('web.vnet.vnet-script')
