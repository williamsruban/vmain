<?php

use App\Http\Controllers\StaticController;
use App\Models\DedicatedFeature;
use Illuminate\Support\Env;

$client_url = Env::get('CLIENT_URL');
$App_url = Env::get('APP_URL');
$advances = StaticController::fetchAllContent(new DedicatedFeature(), 'ADVANCE', $slug);
$features = StaticController::fetchAllContent(new DedicatedFeature(), 'FEATURE', $slug);
$about = StaticController::fetchAllContent(new DedicatedFeature(), 'ABOUT', $slug);
$supports = StaticController::fetchAllContent(new DedicatedFeature(), 'SUPPORT', $slug);
$addons = StaticController::fetchAllContent(new DedicatedFeature(), 'ADDON', $slug);
$includes = StaticController::fetchAllContent(new DedicatedFeature(), 'INCLUDE', $slug);
$anytimes = StaticController::fetchAllContent(new DedicatedFeature(), 'ANYTIME', $slug);
$migration = StaticController::fetchAllContent(new DedicatedFeature(), 'MIGRATION', $slug);
$seoData = StaticController::fetchAllContent(new DedicatedFeature(), 'SEO', $slug);
$faqs = StaticController::fetchFaqs($slug);
$plans = StaticController::fetchplan($slug);
// dd($plans);
if ($plans) {
    $floatingPlans = collect($plans->data)
        ->filter(function ($plan) {
            return $plan->plan_type === 'floating';
        })
        ->toArray();

    $fixedPlans = collect($plans->data)
        ->filter(function ($plan) {
            return $plan->plan_type === 'fixed';
        })
        ->toArray();
}
// dd($fixedPlans);
$banners = StaticController::fetchSliders('DEDICATED', $slug);
$technicals = StaticController::getTechList('DEDICATED', $slug);

$tempCountries = [];
$finalServerLocs = [];
if ($plans) {
    foreach ($plans->data as $plan) {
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

<!-- changeable -->
@include('web.custom.custom-link')

<!-- changeable -->
@include('web.vnet.vnet-links')
@include('web.vnet.navbar')
<main class="mainbody-area dedicated_server_main">

    <style>
        .dt-sc-tabs-container.type2 ul.dt-sc-tabs li {
            display: inline-block;
            float: none;
            margin: 0 -2px;
            padding: 0;

        }

        .dt-sc-tabs-container {
            clear: both;
            float: left;
            margin: 0;
            padding: 0;
            width: 100%;
        }

        .dt-sc-tabs-container.type2 ul.dt-sc-tabs li a.current {
            border-bottom-color: #5d6b81;
        }

        .dt-sc-tabs-container.type2 ul.dt-sc-tabs li a {
            border-style: solid;
            border-width: 1px 0 2px 1px;
            font-size: 16px;
            line-height: 50px;
            padding: 0 20px;
            border-color: #e8edf2;
            color: #121212;
        }

        ul.dt-sc-tabs li a {
            display: inline-block;
            line-height: 40px;
            position: relative;
        }

        .dt-sc-tabs-container.type2 .dt-sc-tabs-content {
            background: #fff;
            display: block;
        }

        .dt-sc-tabs-container.type2 ul.dt-sc-tabs {
            border: none;
            text-align: center;
        }

        .dt-sc-tabs-container.type2 .dt-sc-tabs-content {
            background: #fff;
            display: block;
        }

        .column.first {
            margin-left: 0;
        }

        .dt-sc-two-third {
            width: 66%;
        }

        .dt-sc-hr-invisible {
            clear: both;
            display: block;
            float: left;
            margin: 25px 0;
            width: 100%;
        }

        .dt-sc-clear {
            clear: both;
            float: none;
            margin: 0;
            padding: 0;
        }

        .column {
            float: left;
            margin: 0 0 0 2%;
            min-height: 1px;
            position: relative;
        }

        .single_pakege_2 .pakege_service_list li:nth-child(2n + 1) {
            background: -webkit-linear-gradient(left, rgba(18, 23, 201, 0) 0%, rgba(19, 174, 255, 7%) 47%, rgba(19, 172, 255, 7%) 48%, rgba(24, 45, 238, 0) 100%);
            background: -o-linear-gradient(left, rgba(18, 23, 201, 0) 0%, rgba(19, 174, 255, 7%) 47%, rgba(19, 172, 255, 7%) 48%, rgba(24, 45, 238, 0) 100%);
            background: -webkit-gradient(linear, left top, right top, from(rgba(18, 23, 201, 7%)), color-stop(47%, rgba(19, 174, 255, 7%)), color-stop(48%, rgba(19, 172, 255, 0)), to(rgba(24, 45, 238, 0)));
            background: linear-gradient(to right, rgba(18, 23, 201, 0) 0%, rgb(19 174 255 / 7%) 47%, rgb(19 172 255 / 7%) 48%, rgba(24, 45, 238, 0) 100%);
        }

        .single_pakege_2 .pakege_service_list li {
            margin-bottom: 15px;
            padding: 5px 0;
            color: #363bff;
            margin-left: -30px;
        }

        .single_pakege_2 {
            height: 45rem;
            text-align: center;
            position: relative;
            z-index: 1;
            padding: 170px 65px;
            border-radius: 40px;
            top: 0;
            background: #fff;
            background-image: url(../public/web/images/pricing_footer.png);
            background-repeat: no-repeat;
            background-size: contain;
            background-position: center bottom;
            -webkit-transition: all 0.3s ease-in-out;
            -moz-transition: all 0.3s ease-in-out;
            -ms-transition: all 0.3s ease-in-out;
            -o-transition: all 0.3s ease-in-out;
            transition: all 0.3s ease-in-out;
            -webkit-box-shadow: 0px 3px 12px 0px rgba(12, 186, 252, 0.3);
            -moz-box-shadow: 0px 3px 12px 0px rgba(12, 186, 252, 0.3);
            box-shadow: 0px 3px 12px 0px rgba(12, 186, 252, 0.3);
        }

        .single_pakege_2 .sticker {
            font-size: 50px;
            color: #ffff;
            text-transform: uppercase;
            background: -webkit-linear-gradient(bottom, #1317d1 0%, #07164e 100%);
            background: -o-linear-gradient(top, #1317d1 0%, #07164e 100%);
            background: -moz-linear-gradient(to top, #1317d1 0%, #07164e 100%);
            background: -webkit-gradient(linear, left bottom, left top, from(#1317d1), to(#07164e));
            background: -o-linear-gradient(bottom, #1317d1 0%, #07164e 100%);
            background: linear-gradient(to top, #1317d1 0%, #07164e 100%);
            /* background: #03234d; */
            font-weight: 700;
            font-family: 'Fira Sans', sans-serif;
            top: 0;
            width: 150px;
            padding: 40px 10px 65px;
            border-radius: 0 0 100px 100px;
            left: 50%;
            position: absolute;
            -webkit-transform: translateX(-50%);
            -ms-transform: translateX(-50%);
            transform: translateX(-50%);
        }

        .single_pakege_2:hover {
            -webkit-box-shadow: 0px 10px 20px 0px rgba(0, 3, 111, 0.3);
            -moz-box-shadow: 0px 10px 20px 0px rgba(0, 3, 111, 0.3);
            box-shadow: 0px 10px 20px 0px rgba(0, 3, 111, 0.3);
            /* box-shadow: 0px 10px 20px 0px rgb(111 69 0 / 30%); */
            top: -10px;
        }

        p {
            line-height: 24px;
            font-family: 'Poppins', sans-serif;
            font-size: 15px;
            font-weight: 400;
            padding: 0;
            margin: 0;
            color: #64647f;
        }

        .text_color {
            color: #0066ff;
        }

        .dd-pricing-single {
            padding: 40px 45px !important;
        }

        .bg-white {
            --bs-bg-opacity: 1 !important;
            background-color: rgba(var(--bs-white-rgb), var(--bs-bg-opacity)) !important;
        }

        .dd-section-bg {
            background-color: #03234d !important;
        }

        .dd-pricing-single .feature-list li {
            color: #7e7e8f;
            font-size: 14px;
        }

        .pricing-web #dropdownMenuButton::after {
            background-image: url({{ asset('web/vnet/images/arrow-down-sign.png') }})
        }

        /* css for control panel 22-08-2023 */
        @media (max-width: 767px) {
            .single_pakege_2 {
                padding: 173px 33px;
            }

            .dedicated_server_main .cmp-dedicated-pricing table {
                margin-left: -16px !important;
            }
        }

        .mainDescp p {
            text-align: center !important;
        }

        .ss-reasons-pb p {
            color: #fff;
        }

        div.dropdown.mb-3 button.dropdown-toggle {
            outline: none;
            box-shadow: none;
            background-color: none;
        }
        /* div.dropdown.fixedplan button.dropdown-toggle:hover,
        div.dropdown.fixedplan button.dropdown-toggle:focus
        {
            outline: none !important;
            background-color: #03234d !important;
            color: #ffad33 !important;
        } */
        div.dropdown.fixedplan button.dropdown-toggle a:active {
            outline: none;
            background-color: #fff;
            color: #03234d;
        }
        .dropdown-item{
            border:none !important;
        }
    
        div.dropdown.fixedplan button.dropdown-toggle:hover,
        div.dropdown.fixedplan button.dropdown-toggle:focus {
            outline: none !important; 
            background-color: #03234d !important;
            color: #ffad33 !important; 
        }

        div.dropdown.fixedplan button.dropdown-toggle:hover li {
            color: #ffad33 !important; 
        }


        /* div.dropdown button.dropdown-toggle:active {
            background-color: #03234d;
        } */

        div.dropdown button.dropdown-toggle:active~.fixedplan li.dropdown-item {
            color: #ffad33 !important;
        }



        /* div.dropdown.fixedplan li.dropdown-item:active,
        div.dropdown.fixedplan li.dropdown-item:hover {
            color: #FFAD33 ;
        } */

        /*Custom Dropdown Design Start*/

        .custom-dropdown {
            position: relative;
            display: inline-block;
            width: 100%;
        }

        .custom-dropdown-toggle {
            width: 100%;
            background-color: #f8f9fa;
            border: 1px solid #03234d !important;
            border: none;
            color: #03234d;
            padding: 10px 15px;
            font-size: 16px;
            font-weight: bold;
            text-align: left;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;

            /* border-radius: 4px; */
            transition: background-color 0.3s ease;
        }

        .custom-dropdown-toggle:hover {
            background-color: #03234d;
            color: #dd8f1c;
        }

        .custom-dropdown-toggle:hover::after {
            color: #dd8f1c;
        }



        .custom-dropdown-toggle::after {
            content: '\f107';
            font-family: 'Font Awesome 5 Free';
            font-weight: bold;
            font-size: 25px;
            color: #03234d;
            margin-top: -4px !important;
        }

        .custom-dropdown-menu {
            display: none;
            opacity: 0;
            transition: opacity 0.3s ease, transform 0.3s ease;
            position: absolute;
            background-color: #fff;
            width: 100%;
            border: 1px solid #dd8f1c;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
            z-index: 1;
            max-height: 200px;
            overflow-y: auto;
        }

        .custom-dropdown-item {
            padding: 10px 15px;
            font-size: 16px;
            font-weight: bold;
            color: #03234d;
            cursor: pointer;
            transition: background-color 0.2s ease;
        }

        .custom-dropdown-item:hover {
            background-color: #03234d;
            color: #dd8f1c;
        }

        .custom-dropdown.open .custom-dropdown-menu {
            display: block;
            opacity: 1;
            /* Make it visible */
            transform: translateY(0);
            /* Move to the final position */
        }

        /*Custom Dropdown Design End*/

        /* .explore-more-content {
            position: relative;
            background-color: #ffffff;
            border: 1px solid #dee2e6;
            padding: 10px;
            z-index: 1000;
            bottom: 0;
            top: -320px;
            width: 150px;
            left: 1150;
        } */
        /* .pricing-table .ptable-status,
        .pricing-table .ptable-title,
        .pricing-table .ptable-price,
        .pricing-table .ptable-description,
        .pricing-table .ptable-action {
            position: relative;
            width: 100%;
            text-align: center;
        } */

        div#listexplore {
            margin-bottom: -80px !important;
        }

        div#dropdowncombain {
            margin-left: 0px;
        }

        div.dropdown_width.findServerLocs {
            width: 57%;
        }

        /* Responsive Card Start */
        @media screen and (max-width: 1154px) {
            div.cmp-pricing-title.d-flex.align-items-center h5 {
                text-align: end;
            }

            table thead {
                display: none;
            }

            table tbody tr {
                display: block;
                margin-bottom: 1rem;
            }

            table tbody td {
                display: block;
                text-align: right;
                padding-left: 50%;
                position: relative;
                border: none;
                display: flex;
                justify-content: end;
                align-items: center;
                /* border-bottom: 1px solid black; */
            }

            table tbody td::before {
                content: attr(data-label);
                position: absolute;
                left: 0;
                width: 100%;
                padding-left: 15px;
                font-weight: bold;
                text-align: left;
                display: flex;
                justify-content: space-between;
                align-items: center;
            }

            td.info.pricingbox {
                display: flex;
                justify-content: end;
                align-items: center;
            }

            div.btn-width {
                display: flex;
                justify-content: center;
                align-items: center;
                width: 100%;
            }

            a.d-flex.specification_name.dropbtn {
                text-align: start;
            }

            a.d-flex.specification_name {
                text-align: start;
            }

            /* div.ram {
                display: flex;
                justify-content: center;
                align-items: center;
            }

            td#ramcol {
                display: flex;
                justify-content: end;
                align-items: center;
            } */

            div#planName {
                justify-content: end;
            }

            td.downloadpdfbtn {
                display: inline-block;
            }

            div#listexplore {
                margin-bottom: -10px !important;
            }

        }

        @media screen and (max-width: 865px) {
            .dedicated_server_main .cmp-dedicated-pricing tr {
                display: inline-block !important;
                width: 100% !important;
            }
        }

        @media screen and (min-width: 1155px) and (max-width: 1280px) {
            .dedicated_server_main .cmp-dedicated-pricing tr td {
                padding: 10px;
            }

            .dedicated_server_main .cmp-dedicated-pricing tr {
                font-size: 12px !important;
            }

            a.subpage_explore {
                padding: 3px !important;
            }

            td#buybtn,
            td#serverspeed,
            td#bandwidth {
                padding: 0 !important;
            }
        }

        /* Responsive Card End */
        div.ptable-features.ptable-description {
            position: absolute;
            width: auto;
        }
        .dedicated_fixed_plan_card {
            display: flex;
            flex-direction: column; /* Stacks elements vertically */
        }

        .pricing-title {
            order: 0; /* Ensures this section is always first */
            width: 100%;
            text-align: start;
            margin-bottom: 1rem; /* Adds space below the title */
        }

        .d-flex.justify-content-between {
            display: flex;
            flex-wrap: wrap; /* Ensures responsive layout */
            justify-content: space-between;
        }

        .pricing-features {
            flex: 0 0 80%; /* Takes 70% of the width */
        }
        
        .pricing-amount {
            flex: 0 0 20%; /* Takes 30% of the width */
            text-align: right;
        }
        .dedicated_fixed_plan .pricing-title {
            padding: 0px;
            border-radius: 10px;
        }
        .flag-column {
            display: flex;
            flex-direction: column; 
            align-items: flex-start; 
            gap: 15px; 
            padding: 10px;
            flex: 0 0 20%;
        }

        .flag-item {
            display: flex;
            flex-direction: column; 
            align-items: center; 
            justify-content: center; 
            width: 100%; 
        }

        .flag-image {
            width: 100px; 
            height: 60px;
            object-fit: cover; 
            /* border-radius: 5px;  */
            margin-bottom: 5px;
        }

        .flag-text {
            font-size: 14px; 
            color: #333; 
            text-align: center; 
            margin: 0;
        }
        /* .checkmark {
            font-size: 20px;
            color: #52c02b;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        } */
        .flag-radio.checked {
            position: relative;
            opacity: 1;
        }

        .flag-radio.checked::after {
            content: "✓";
            color: #52c02b;
            font-size: 30px;
            position: absolute;
            top: 80%;
            left: -10px;
            width: 18px;
            height: 18px;
            color: white;
            background: #52c02b;
            border-radius: 50%;
            line-height: 19px;
            text-align: center;
            font-size: 14px;
        }
       
        .storage-dropdown {
            border: 1px solid #03234d !important;
            border-radius: 0px !important;
            padding: 5px;
        }

       
    </style>

    {{-- Banner --}}
    <section class="banner__slider">
        <div class="slider stick-dots">
            @if (count($banners))
                @foreach ($banners as $slide)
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
                    <div class="slide__content_img slide__content_img_right col-xl-6 col-lg-6 col-md-6 col-sm-12 col" style="display:flex; justify-content:end;">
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
    {{-- Banner End --}}
    {{-- About  --}}
    <section>
        <div class="makemoney">
            <div class="container">
                <div class="row align-items-center">
                    @foreach ($about as $item)
                        <div class="col-lg-12 d-flex flex_wrap">
                            <div class="col-xl-5 col-lg-5 col-md-12 col-sm-12 col-12 d-flex align-items-center"
                                data-aos="fade-right">
                                <img src="{{ asset('web/images/dedicated/' . $item->pic) }}" alt="aboutdedicated">
                            </div>
                            <div class="col-xl-7 col-lg-7 col-md-12 col-sm-12 col-12 p-5">
                                <h3 class="section-title" data-aos="fade-up"> {{ $item->title ?? '' }}<span>
                                        {{ $item->orange_title ?? '' }}</span></h3>
                                <p data-aos="fade-left">{!! nl2br($item->desc ?? '') !!}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
    {{-- About End --}}
    <!-- Pricing start -->
    <section class="dedicated_plan">
        <div class="container-fluid">
            <div class="w-90 mx-auto">
                <div class="row text-center">
                    <div class="col-12">
                        <h3 class="section-title" data-aos="fade-up"> {{ $single->price_title ?? '' }}<span>
                                {{ $single->price_orange_title ?? '' }}</span></h3>
                        <p data-aos="fade-left"> {!! nl2br($single->price_desc ?? '') !!}</p>
                    </div>
                </div>

                {{-- Switch For plan change --}}
                <div class="row justify-content-center plan_switch">
                    <div class="col-lg-6">
                        <div class="shosting-plan-toggle text-center">
                            <label class="toggler toggler--is-active" id="filt-floating">Configurable Plans</label>
                            <div class="toggle">
                                <input type="checkbox" id="switcher" class="check">
                                <b class="b switch"></b>
                            </div>
                            <label class="toggler" id="filt-fixed">Fixed Plans</label>
                        </div>
                    </div>
                </div>

                {{-- server location --}}
                <div class="webtext text-center mt-4 country_radio" data-aos="fade-up">
                    <p class="font20 primary-text font-weight-500 mb-2">Change Server Location</p>
                    <ul class="mb-4">
                        @foreach ($finalServerLocs as $i => $sl)
                            <li>
                                <input type="radio" class="country_radio_btn" name="server_location"
                                    id="sl{{ $i + 1 }}" <?php echo $sl->server_location_country == $sl->base_country ? 'checked' : ''; ?>
                                    data-country="{{ $sl->server_location_country }}"
                                    data-price="{{ $sl->final_amount }}" data-type="{{ $sl->upgrade_downgrade }}"
                                    data-percentage={{ $sl->percentage }}>
                                <label for="sl{{ $i + 1 }}"
                                    style="background-image: url('{{ $sl->flag }}')"
                                    title="{{ $sl->server_location_country }}"></label>
                            </li>
                        @endforeach
                    </ul>
                </div>

                
                <div class="cmp-dedicated-pricing mt-5 wrapper-full">
                    {{-- floating plans start --}}
                    <div class="cmp-dedicated-pricing mt-5 wrapper-full" id="floating">
                        <div class="pricing-table">
                            <table>
                                <tbody>
                                    @if ($floatingPlans)
                                        @foreach ($floatingPlans as $plan)
                                            <tr class="shadow rounded-10 pricing-web item"
                                                data-planid="{{ $plan->id }}"
                                                data-plan_type="{{ $plan->plan_type }}">
                                                <td class="plan-title" data-label="Plan Name">
                                                    <a href="{{ url('/client/plan') }}/{{ $plan->id }}"
                                                        class="plantable-item w-100" data-animation-in="fadeInUp"
                                                        target="_blank">
                                                        <div class="cmp-pricing-title d-flex align-items-center"
                                                            id="planName">
                                                            <h5>{{ $plan->plan_name ?? '' }}</h5>
                                                        </div>
                                                    </a>
                                                </td>
                                                <td class="info" data-label="Processor">
                                                    @foreach ($plan->core as $item)
                                                        <div>
                                                            <span>{{ $item->processor_type ?? '' }}
                                                            </span>
                                                            <span>{{ $item->generation ?? '' }}
                                                            </span>
                                                            <span class="core-price"
                                                                data-core-price="{{ $item->final_price_core ?? 0 }}"></span>
                                                            <strong>{{ $item->no_of_core ?? '' }}C/{{ $item->total_number_of_threads ?? '' }}T</strong>
                                                        </div>
                                                    @endforeach
                                                </td>
                                                <td class="info" id="ramcol" data-label="Ram">
                                                    @foreach ($plan->ram as $item)
                                                        <div class="ram">
                                                            <span>{{ $item->ram_type ?? '' }}
                                                            </span>
                                                            <span class="ram-price"
                                                                data-ram-price="{{ $item->final_ram_price ?? 0 }}"></span>
                                                            <strong>{{ $item->ram_in_gb ?? '' }}GB</strong>
                                                        </div>
                                                    @endforeach
                                                </td>
                                                <td class="info">
                                                    @foreach ($plan->storage_ssd as $item)
                                                        <span>{{ $item->storage_type ?? '' }} </span>
                                                        <span>Raid {{ $item->raid ?? '' }} </span>
                                                        <select name="storage_ssd" class="form-control storage-dropdown"
                                                            data-priceprunit="{{ $item->storage_price_per_gb }}">
                                                            @foreach (explode(',', $item->storage_in_gb) as $storage)
                                                                <option value="{{ $storage }}">
                                                                    {{ $storage }} GB
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                        
                                                    @endforeach
                                                </td>

                                                {{-- New Dropdown Menu --}}
                                                {{-- <td class="info dropdownnew" data-label="SSD" style="width: 182px;">
                                                    <div class="custom-dropdown">
                                                        @foreach ($plan->storage_ssd as $item)
                                                            <span>{{ $item->storage_type ?? '' }}</span>
                                                            <span>Raid
                                                                {{ $item->raid ?? '' }}</span>
                                                        @endforeach
                                                        <input type="hidden" name="storage_ssd" id="storage_ssd"
                                                            value="500 GB">
                                                        <button class="custom-dropdown-toggle" name="ssd_storage"
                                                            id="ssd_storage" onchange="changeSSD()">
                                                            @foreach ($plan->storage_ssd as $item)
                                                                @foreach (explode(',', $item->storage_in_gb) as $storage)
                                                                    @if ($loop->first)
                                                                        {{ $storage }} GB
                                                                    @endif
                                                                @endforeach
                                                            @endforeach
                                                        </button>
                                                        <div class="custom-dropdown-menu">
                                                            @foreach ($plan->storage_ssd as $item)
                                                                @foreach (explode(',', $item->storage_in_gb) as $storage)
                                                                    <div class="custom-dropdown-item"
                                                                        data-value="{{ $storage }}"
                                                                        data-priceprunit="{{ $item->storage_price_per_gb }}">
                                                                        {{ $storage }} GB
                                                                    </div>
                                                                @endforeach
                                                            @endforeach
                                                        </div>
                                                    </div>

                                                </td> --}}
                                                {{-- New Dropdown End --}}

                                                <td class="info" id="serverspeed" data-label="Server Speed">
                                                    @foreach ($plan->server_speed as $item)
                                                        <div>
                                                            <span>{{ $item->plan_server_speed ?? 'Server Speed' }}
                                                                {{ $item->unit ?? 'Server Speed' }}
                                                            </span>
                                                            <strong>Server Speed</strong>
                                                        </div>
                                                    @endforeach
                                                </td>
                                                <td class="info" data-label="Bandwidth" id="bandwidth">
                                                    @foreach ($plan->bandwidth as $item)
                                                        <div>
                                                            <span>{{ $item->bandwidth ?? '' }}
                                                                {{ $item->unit ?? '' }} </span>
                                                            <strong>Bandwidth</strong>
                                                        </div>
                                                    @endforeach
                                                </td>
                                                <td class="info pricingbox" data-label="Price" style="padding-left: 26px;">
                                                    <div class="price-middle-box">
                                                        <div class="pricingbox">
                                                            <div class="plain">
                                                                <div class="pricing-data plan_ml d-flex flex_wrap align-items-center justify-content-between"
                                                                    id="dropdowncombain">
                                                                    <div class="dropdown_width findServerLocs">
                                                                        @foreach ($plan->serverlocation as $list)
                                                                            <input type="hidden"
                                                                                name="{{ $list->server_location_country ?? '' }}"
                                                                                class="serverlocs {{ $plan->plan_name ?? '' }}"
                                                                                data-value="{{ $list->final_amount ?? '' }}"
                                                                                data-per="{{ $list->percentage ?? '' }}"
                                                                                data-grade="{{ $list->upgrade_downgrade ?? '' }}">
                                                                        @endforeach
                                                                        <div class="dropdown"
                                                                            style="margin-left: 5px;">
                                                                            <button
                                                                                class="dropdown-toggle floatingplanbtn"
                                                                                id="dropdownMenuButton"
                                                                                data-toggle="dropdown"
                                                                                aria-haspopup="true"
                                                                                aria-expanded="false"
                                                                                style="padding-left: 0px; border: 1px solid #03234d !important; border-radius: 0;">
                                                                                @foreach ($plan->plan_pricing as $key => $billingCycle)
                                                                                    @if ($key == 0)
                                                                                        <li class="dropdown-item"
                                                                                            data-billingtext="{{ $billingCycle->Months ?? '' }}"
                                                                                            data-amount="{{ $billingCycle->price ?? '' }}"
                                                                                            data-type="{{ $billingCycle->type ?? '' }}"
                                                                                            data-pr="{{ $billingCycle->prcentage ?? '' }}">
                                                                                            <span class="d-block">
                                                                                                {{ $billingCycle->Months ?? '' }}
                                                                                                at
                                                                                            </span>
                                                                                            <span
                                                                                                class="d-block price_amount">
                                                                                                {{ $billingCycle->price ?? '' }}
                                                                                                ₹
                                                                                            </span>
                                                                                            <span> + GST</span>
                                                                                        </li>
                                                                                    @endif
                                                                                @endforeach
                                                                            </button>
                                                                            <ul class="dropdown-menu"
                                                                                aria-labelledby="dropdownMenuButton"
                                                                                style="width:133% !important; margin-left: 0px; margin-right: 0px;">
                                                                                @foreach ($plan->plan_pricing as $billingCycle)
                                                                                    <div class="plan_subitems">
                                                                                        <li class="dropdown-item subitems planPrice"
                                                                                            per
                                                                                            data-pid="{{ $billingCycle->id ?? '' }}"
                                                                                            data-billingtext="{{ $billingCycle->Months ?? '' }}"
                                                                                            data-amount="{{ $billingCycle->price ?? '' }}"
                                                                                            data-type="{{ $billingCycle->type ?? '' }}"
                                                                                            data-pr="{{ $billingCycle->prcentage ?? '' }}">
                                                                                            <span class="d-block">
                                                                                                {{ $billingCycle->Months ?? '' }}
                                                                                                at
                                                                                            </span>
                                                                                            <span
                                                                                                class="d-block price_amount" data-billingtext="{{ $billingCycle->Months ?? '' }}">
                                                                                                {{ $billingCycle->price ?? '' }}
                                                                                                ₹
                                                                                            </span>
                                                                                            <span> + GST</span>
                                                                                        </li>
                                                                                    </div>
                                                                                @endforeach
                                                                            </ul>
                                                                        </div>
                                                                    </div>
                                                                    {{-- <div class="btn-width">
                                                                    <a
                                                                        class="template-btn  rounded-pill btn-custom-primary btnpurchase">Buy
                                                                        Now</a>
                                                                </div> --}}
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td id="buybtn">
                                                    <div class="btn-width">
                                                        <a
                                                            class="template-btn  rounded-pill btn-custom-primary btnpurchase">Buy
                                                            Now</a>
                                                    </div>
                                                </td>

                                                <td class="downloadpdfbtn">
                                                    <div
                                                        style="position: relative; display: inline-block; width: 100%;">
                                                        <a href="javascript:void(0)" class="subpage_explore"
                                                            style="border: 1px solid black; padding:10px; margin-top:0px !important;"
                                                            data-plan-id="{{ $plan->id }}">
                                                            Explore More <i class="fa fa-angle-down"></i>
                                                        </a>
                                                    </div>

                                                    <div class="ptable-features ptable-description"
                                                        id="features-{{ $plan->id }}"
                                                        style="display: none; opacity: 0; transform: translateY(-10px); transition: all 0.3s ease; padding-left:0px; padding-right:0px; z-index:1;">
                                                        <div class="subpage-exp-content">
                                                            <div class="explore-more-sec">
                                                                <div class="explore-more-content" id="listexplore"
                                                                    style="position: relative; top:0px; background-color:white; box-shadow: 0px 0px 3px #0000004f; ">
                                                                    <ul class="subpage_exp_mt" style="padding: 10px;">
                                                                        <li class="d-flex justify-content-between">
                                                                            <span class="dropdown">
                                                                                <a class="d-flex specification_name dropbtn"
                                                                                    style="color:black !important;">
                                                                                    <img src="{{ asset('web/vnet/images/share.png') }}"
                                                                                        alt="# "> Send to
                                                                                </a>
                                                                                <div class="dropdown-content"
                                                                                    style="background-color: #ffffff; top: 28px; text-align: start; padding-top:8px; padding-bottom:8px;">
                                                                                    <a
                                                                                        href="mailto:shwetaa@vmail.in.net?subject=Send Plan-{{ $plan->id }} Link&body={{ $App_url }}client/plan/{{ $plan->id }}">
                                                                                        <i class="fa fa-envelope"
                                                                                            aria-hidden="true"
                                                                                            style="color:#ffad03"></i>
                                                                                        Mail
                                                                                    </a>
                                                                                    {{-- <a href="javascript:void(0)"
                                                                                        class="copy-link"
                                                                                        onclick="copyToClipboard('{{ $App_url }}client/plan/{{ $plan->id }}')"
                                                                                        data-link="{{ $App_url }}client/plan/{{ $plan->id }}"
                                                                                        title="Copied">
                                                                                        <i class="fa-solid fa-copy mr-2"
                                                                                            style="color:#ffad03"></i>
                                                                                        Copy Link
                                                                                    </a> --}}
                                                                                    <a href="javascript:void(0)"
                                                                                        class="copy-link"
                                                                                        data-link="{{ $App_url }}client/plan/{{ $plan->id }}">
                                                                                        <i class="fa-solid fa-copy mr-2"
                                                                                            style="color:#ffad03"></i>
                                                                                        Copy Link
                                                                                    </a>
                                                                                </div>
                                                                            </span>
                                                                        </li>
                                                                        <li class="d-flex justify-content-between">
                                                                            <a href="{{ $client_url }}/wishlist/{{ $plan->id }}"
                                                                                class="d-flex specification_name">
                                                                                <img src="{{ asset('web/vnet/images/save-instagram.png') }}"
                                                                                    alt="# "> Save for Later
                                                                            </a>
                                                                        </li>
                                                                        <li class="d-flex justify-content-between">
                                                                            <a href="{{ route('download-plan', $plan->id) }}"
                                                                                target="_blank"
                                                                                class="d-flex specification_name">
                                                                                <img src="{{ asset('web/vnet/images/download.png') }}"
                                                                                    alt="# "> Download PDF
                                                                            </a>
                                                                        </li>
                                                                    </ul>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>

                                            </tr>
                                        @endforeach
                                    @endif
                                </tbody>
                            </table>

                            @foreach ($floatingPlans as $key => $plan)
                                @if ($key == 0)
                                    <div class="dedicated_plan">
                                        <div class="compare">
                                            <a class="btn-custom-primary btn-yellow"
                                                href="{{ url('/client/plancomparison') }}?submenu_slug={{ $plan->submenu_slug }}"
                                                target="_blank">View Detailed Feature</a>
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                    {{-- floating plans end --}}

                    {{-- Fixed Plan start --}}
                    <div class="dedicated_fixed_plan mt-5 wrapper-full hide" id="fixed">
                        <div class="container-fluid">
                            @if ($fixedPlans)
                                @foreach ($fixedPlans as $plan)
                                    <div class="d-flex flex-column mx-auto dedicated_fixed_plan_card item mt-3 mb-2"
                                    style="width: 100%;" data-planid="{{ $plan->id }}"
                                        data-plan_type="{{ $plan->plan_type }}">
                                        <div class="pricing-title w-100 text-center" style="margin-top: -20px; margin-bottom: -50px;">
                                            <h5 class="mt-3">{{ $plan->plan_name ?? '' }}</h5>
                                        </div>
                                        <div class="d-flex justify-content-between w-100">
                                            <ul class="pricing-features">
                                                @foreach ($plan->fixed_plan_show_details as $key => $item)
                                                    @if ($key !== 'price')
                                                        <li class="text-capitalize"><i class="fa-solid fa-circle-check me-2"></i>{{ str_replace('_', ' ', $key) ?? '' }} - {{ $item ?? '' }}</li>
                                                    @endif
                                                @endforeach
                                                @foreach ($plan->server_speed as $key => $item)
                                                    <li><i class="fa-solid fa-circle-check me-2"></i>
                                                        {{ $item->plan_server_speed ?? '' }}
                                                        {{ $item->unit ?? '' }}
                                                        Server
                                                        Speed</li>
                                                @endforeach
                                                @foreach ($plan->bandwidth as $key => $item)
                                                    <li><i class="fa-solid fa-circle-check me-2"></i>Bandwidth
                                                        {{ $item->bandwidth ?? '' }} {{ $item->unit ?? '' }}</li>
                                                @endforeach
                                            </ul>
                                            <div class="flag-column">
                                                @foreach ($plan->ServerLocationFixedPlan as $index =>$location)
                                                    <div class="flag-item text-center">
                                                        <label>
                                                            <input type="radio" name="serverLocation" value="{{ $location->server_location_country }}" 
                                                            data-price="{{ $location->final_amount }}" 
                                                            data-billing="{{ json_encode($plan->plan_pricing) }}" 
                                                            style="display: none;" >
                                                            <div class="flag-radio" style="background-image: url('{{ $location->flag }}'); background-size: cover;width:49px;height:34px;cursor: pointer;border: 2px solid rgb(82, 192, 43);position: relative;opacity: 1;background-repeat: no-repeat;"></div>
                                                        </label>  
                                                    </div>
                                                @endforeach
                                                
                                            </div>
                                            
                                            <div class="pricing-amount">
                                                @php
                                                    $priceString = $plan->fixed_plan_show_details->price ?? '';
    
                                                    if (preg_match('/(\d+)/', $priceString, $matches)) {
                                                        $price = $matches[1];
                                                    } else {
                                                        $price = '';
                                                    }
    
                                                    if (preg_match('/per month/i', $priceString, $matches)) {
                                                        $perMonth = $matches[0];
                                                    } else {
                                                        $perMonth = '';
                                                    }
    
                                                @endphp
                                                @php
                                                    $firstBillingCycle = reset($plan->plan_pricing);
                                                @endphp
                                                <div class="dropdown fixedplan" id="fixedplanbtn">
                                                    <button type="button" class="dropdown-toggle"
                                                        id="dropdownMenuButton" data-toggle="dropdown"
                                                        aria-haspopup="true" aria-expanded="false">
                                                        @foreach ($plan->plan_pricing as $key => $billingCycle)
                                                            @if ($key == 0)
                                                                <li class="dropdown-item"
                                                                    data-billingtext="{{ $billingCycle->Months ?? '' }}"
                                                                    data-amount="{{ $billingCycle->price ?? '' }}">
                                                                    {{ $billingCycle->Months ?? '' }} -
                                                                    {{ $billingCycle->price ?? '' }} ₹
                                                                </li>
                                                            @endif
                                                        @endforeach
                                                    </button>
                                                    <ul class="dropdown-menu w-100" aria-labelledby="dropdownMenuButton">
                                                        @foreach ($plan->plan_pricing as $billingCycle)
                                                            <div class="plan_subitems">
                                                                <li><a class="dropdown-item" href="javascript: void(0)"
                                                                        data-billingtext="{{ $billingCycle->Months ?? '' }}"
                                                                        data-amount="{{ $billingCycle->price ?? '' }}">
                                                                        {{ $billingCycle->Months ?? '' }} -
                                                                        {{ $billingCycle->price ?? '' }} ₹
                                                                    </a></li>
                                                            </div>
                                                        @endforeach
    
                                                    </ul>
                                                </div>
                                                <a href="javascript:void(0);"
                                                    class="dedicated_fixed_plan_btn btnpurchase">Buy
                                                    Now</a>
                                                <a href="javascript:void(0)" class="subpage_explore mt-2"
                                                    style="margin-top: 0px; border:1px solid black; padding:5px;"
                                                    data-plan-id="{{ $plan->id }}">
                                                    Explore More <i class="fa fa-angle-down"></i>
                                                </a>
                                                <div class="ptable-features ptable-description"
                                                    id="features-{{ $plan->id }}"
                                                    style="display: none; opacity: 1; transform: translateY(0); padding-right:0px; padding-left:0px; position: absolute; width: auto; z-index:1;">
                                                    <div class="subpage-exp-content">
                                                        <div class="explore-more-sec">
                                                            <div class="explore-more-content mb-15">
                                                                <ul class="subpage_exp_mt"
                                                                    style=" margin-top: 0px; width: 160px; margin-left:0px; background-color:white; box-shadow:0px 0px 5px rgba(0, 0, 0, 0.216); padding:10px;">
                                                                    <li class="d-flex justify-content-between"
                                                                        style="padding-bottom: 0px;">
                                                                        <span class="dropdown">
                                                                            <a class="d-flex specification_name dropbtn"
                                                                                style="color:black !important;"><img
                                                                                    src="{{ asset('web/vnet/images/share.png') }}"
                                                                                    alt="# ">Send to</a>
                                                                            <div class="dropdown-content"
                                                                                style="background-color: #ffffff !important;top: 28px !important;text-align:left;">
    
                                                                                <a
                                                                                    href="mailto:shwetaa@vmail.in.net?subject=Send Plan-{{ $plan->id }} Link&body={{ $App_url }}client/plan/{{ $plan->id }}"><i
                                                                                        class="fa fa-envelope"
                                                                                        aria-hidden="true"style="color:#ffad03"></i>
                                                                                    Mail</a>
                                                                                <a href="javascript:void(0)"
                                                                                    class="copy-link"
                                                                                    data-link="{{ $App_url }}client/plan/{{ $plan->id }}">
                                                                                    <i class="fa-solid fa-copy mr-2"
                                                                                        style="color:#ffad03"></i>
                                                                                    Copy Link
                                                                                </a>
                                                                            </div>
                                                                        </span>
                                                                    </li>
                                                                    <li class="d-flex justify-content-between"
                                                                        style="padding-bottom: 0px;">
                                                                        <a href="{{ $client_url }}/wishlist/{{ $plan->id }}"
                                                                            class="d-flex specification_name"><img
                                                                                src="{{ asset('web/vnet/images/save-instagram.png') }}"
                                                                                alt="# "> Save for
                                                                            Later</a>
                                                                    </li>
                                                                    <li class="d-flex justify-content-between"
                                                                        style="padding-bottom: 0px;">
                                                                        <a href="{{ route('download-plan', $plan->id) }}"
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
                                            </div>
                                        </div>     
                                    </div>
                                @endforeach
                            @endif
                        </div>
                    </div>                               
                    {{-- fixed plans ends --}}
                </div>
            </div>
    </section>
    {{-- Pricing End --}}

    <!---- What You Get From VnetIndia Features Section  ---->
    @if ($supports)
        <section class="ss-reasons sections-space">
            <div class="container">
                <div class="section-head title-center ss-reasons-pb">
                    <h3 class="section-title title-white">{{ $single->why_vnet_title ?? '' }}
                        <span>{{ $single->why_vnet_orange_title ?? '' }}
                    </h3>
                    <p class="para wv-p title-white">{!! nl2br($single->why_vnet_desc ?? '') !!}</p>
                </div>

                <div class="ss-reasons-box">
                    <div class="wv-row pt-22">
                        @foreach ($supports as $item)
                            <div class="wv-col-4">
                                <div class="ss-reasons-box-1">
                                    <div class="ss-reasons-img">
                                        <span class="item img-fluid ss-reasons-imgwh"><?php echo $item->icon; ?></span>
                                    </div>
                                    <div class="wv-h4 pb-16">{{ $item->title }}</div>
                                    <p class="wv-h4-p">
                                        {!! nl2br($item->desc) !!}
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    @endif
    <!---- End What You Get From VnetIndia Features Section  ---->

    <!---- Advance Feature-------------->
    <section class="dm-pp-domain position-relative overflow-hidden">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="section-title text-center mb-40 ">
                        <h3 class="section-title" data-aos="fade-up"> {{ $single->adv_feature_title ?? '' }}<span>
                                {{ $single->adv_feature_orange_title ?? '' }}</span></h3>
                        <p data-aos="fade-left"> {!! nl2br($single->adv_feature_desc ?? '') !!}</p>
                    </div>
                </div>
            </div>
            <div class="row justify-content-center g-4 ml-0">
                @foreach ($advances as $item)
                    <div class="col-xl-6 col-lg-6 col-sm-6">
                        <div class="dm-pp-domain-item position-relative overflow-hidden zindex-1 match-height-item">
                            <div class="icon-wrapper">
                                <?php echo $item->icon; ?>
                            </div>
                            <h3 class="text-capitalize">{{ $item->title ?? '' }}</h3>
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
    <!----End Advance Feature-------------->
    {{-- MIGRATION Start --}}
    <section class="technical_specifications migrate-hosting bg-primary-gradient position-relative zindex-1"
        id="dedicated_migration">
        <div class="container">
            <div class="row justify-content-between align-items-center">
                @foreach ($migration as $data)
                    <div class="col-xl-5 col-lg-6 order-2 order-lg-1">
                        <div class="migrate-content">
                            <h3 class="section-title title-white">{{ $data->title ?? '' }}
                                <span>{{ $data->orange_title ?? '' }}
                            </h3>
                            <p class="mb-50">{!! nl2br($data->desc ?? '') !!} </p>
                            <a href="{{ $data->link ?? '' }}"><button
                                    class="talk btn-custom-primary btn-yellow">Call
                                    us</button></a>
                        </div>
                    </div>
                    <div class="col-lg-5 order-1 order-lg-2">
                        <div class="migrate-feature-img mb-5 mb-lg-0">
                            <img src="{{ asset('web/images/dedicated/' . $data->pic) }}" class="rounded"
                                alt="">
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    {{-- MIGRATION END --}}

    <!---- Features Section  ---->
    @if (count($features))
        <section class="feature_area_2">
            <div class="container">
                <div class="mainDescp">
                    <h3 class="section-title text-center" data-aos="fade-up">
                        {{ $single->feature_title ?? '' }}<span>
                            {{ $single->feature_orange_title ?? '' }}</span></h3>
                    <p class="text-center" data-aos="fade-left text-center"> {!! nl2br($single->feature_desc ?? '') !!}</p>
                </div>
                <div class="row">
                    @foreach ($features as $feature)
                        <div class="col-md-6 col-lg-4">
                            <div class="single_feature_item_2 match-height-item">
                                <div class="feature_icon d-flex align-items-center justify-content-center">
                                    <?php echo $feature->icon; ?>
                                </div>
                                <h3>{{ $feature->title }}</h3>
                                <p>{!! nl2br($feature->desc) !!}</p>

                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- Tech include  section -->
    <section class="technical_specifications dedicated-pricing dd-section-bg ptb-120">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="site-heading text-center mb-5">
                        <h3 class="section-title text-center" data-aos="fade-up">
                            {{ $single->tech_spec_title ?? '' }}<span>
                                {{ $single->tech_spec_orange_title ?? '' }}</span></h3>
                        <p class="text-center" data-aos="fade-left text-center"> {!! nl2br($single->tech_spec_desc ?? '') !!}</p>
                    </div>
                </div>
            </div>
            <div class="standard-features-row">
                <div class="row pt-5">
                    @foreach ($technicals as $tech)
                        <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12 col-12 tech_mb" data-aos="fade-up"
                            data-aos-duration="1000">
                            <div class="our_box shadow match-height-item mb-45">
                                <h5>{{ $tech->title ?? '' }}</h5>
                                @foreach ($tech->techlist as $item)
                                    <ul class="tecnical_ul_ml">
                                        <li> <img src="{{ asset('web/images/Spanel.png') }}" alt="not found">
                                            <span>{{ $item->list ?? '' }}</span>
                                        </li>
                                    </ul>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
    <!-- Tech include  section  end-->

    <!--  DATA SECURITY| Addon section -->
    <section class="h5-features pb-121 ds-bg">
        <div class="container">
            <div class="row align-items-center justify-content-between">
                <div class="col-lg-5">
                    <div class="h5-feature-left">
                        <img src="{{ asset('web/images/data_centre_security.png') }}" alt="not found"
                            class="img-fluid">
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="h5-feature-rights mt-5 mt-lg-0">
                        <h3 class="section-title">{{ $single->addon_title ?? '' }}
                            <span>{{ $single->addon_orange_title ?? '' }}
                        </h3>
                        <p class="para wv-p">{!! nl2br($single->addon_desc ?? '') !!}</p>
                        <div class="h5-feature-tab">
                            <ul class="nav nav-tabs h5-tab-controls" role="tablist">
                                @foreach ($addons as $key => $item)
                                    @if ($key == 0)
                                        <li><a href="#nav-cooling-tab" data-bs-toggle="tab" class="active"
                                                aria-selected="false" role="tab"
                                                tabindex="-1">{{ $item->title }}</a></li>
                                    @endif
                                    @if ($key == 1)
                                        <li><a href="#nav-network-tab" data-bs-toggle="tab" aria-selected="false"
                                                role="tab" tabindex="-1">{{ $item->title }}</a></li>
                                    @endif
                                    @if ($key == 2)
                                        <li><a href="#nav-security-tab" data-bs-toggle="tab" aria-selected="false"
                                                role="tab" tabindex="-1">{{ $item->title }}</a></li>
                                    @endif
                                    @if ($key == 3)
                                        <li><a href="#nav-power-tab" data-bs-toggle="tab" aria-selected="false"
                                                role="tab" tabindex="-1">{{ $item->title }}</a></li>
                                    @endif
                                    @if ($key == 4)
                                        <li><a href="#nav-fire-tab" data-bs-toggle="tab" aria-selected="false"
                                                role="tab" tabindex="-1">{{ $item->title }}</a></li>
                                    @endif
                                    @if ($key == 5)
                                        <li><a href="#nav-backup-tab" data-bs-toggle="tab" aria-selected="false"
                                                role="tab" tabindex="-1">{{ $item->title }}</a></li>
                                    @endif
                                @endforeach
                            </ul>
                            <div class="tab-content mt-30">
                                @foreach ($addons as $key => $item)
                                    @if ($key == 0)
                                        <div class="tab-pane fade show active" id="nav-cooling-tab" role="tabpanel">
                                            <p class="mb-4">{!! nl2br($item->desc) !!}</p>
                                        </div>
                                    @endif
                                    @if ($key == 1)
                                        <div class="tab-pane fade" id="nav-network-tab" role="tabpanel">
                                            <p class="mb-4">{!! nl2br($item->desc) !!}</p>
                                        </div>
                                    @endif
                                    @if ($key == 2)
                                        <div class="tab-pane fade" id="nav-security-tab" role="tabpanel">
                                            <p class="mb-4">{!! nl2br($item->desc) !!}</p>
                                        </div>
                                    @endif
                                    @if ($key == 3)
                                        <div class="tab-pane fade" id="nav-power-tab" role="tabpanel">
                                            <p class="mb-4">{!! nl2br($item->desc) !!}</p>
                                        </div>
                                    @endif
                                    @if ($key == 4)
                                        <div class="tab-pane fade" id="nav-fire-tab" role="tabpanel">
                                            <p class="mb-4">{!! nl2br($item->desc) !!}</p>
                                        </div>
                                    @endif
                                    @if ($key == 5)
                                        <div class="tab-pane fade" id="nav-backup-tab" role="tabpanel">
                                            <p class="mb-4">{!! nl2br($item->desc) !!}</p>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Addon section ends-->
    <!--24x7 ANYTIME SECTION -->
    <section id="design supoport-main" class=" expert-support-area">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-xl-7 col-lg-7 col-md-12 col-sm-12 text-left order-2 order-lg-1">
                    <div class="stats-text">
                        <div class="home-text" data-aos="fade-right">
                            {{-- @php
                                if ($single !== null) {
                                    $lastWord2 = explode(" ", $single->addon_title);
                                    $addon_title= preg_replace('/\W\w+\s*(\W*)$/', '$1', $single->addon_title);
                                    $string = $single->support_title;
                                    $words = explode(' ', $string);
                                    $firstThreeWords = implode(' ', array_slice($words, 0, 2));
                                    $string = $single->support_title;
                                    $words = explode(' ', $string);
                                    $remainingWords = implode(' ', array_slice($words, 2));
                                } else {
                                    $firstThreeWords = '';
                                    $remainingWords = '';
                                }
                            @endphp --}}
                            <h3 class="section-title mt-3 mb-3 title-white support_24_h3">
                                {{ $single->support_title ?? '' }} <span>{{ $single->support_orange_title ?? '' }}
                                </span> </h3>
                            <p class="sub-heading mb-3 text-justify support_24_p">{!! nl2br($single->support_desc ?? '') !!}</p>
                            @foreach ($anytimes as $item)
                                <a href="{{ $item->link }}"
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
    {{-- End24*7 --}}

    {{-- FAQ --}}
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
                                @if ($key == 1)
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
                                @if ($key == 2)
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
                                @if ($key == 3)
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
                                @if ($key == 4)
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
                                @if ($key == 5)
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
                                @if ($key == 6)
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
                                @if ($key == 7)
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
                        <img src="{{ asset('web/images/faq.png') }}" alt="not found" class="img-fluid">
                    </div>
                </div>
            </div>
        </div>
    </section>
    {{-- END FAQ --}}
</main>

@include('web.vnet.footer')

<!-- changeable -->
@include('web.custom.custom-script')
<!-- changeable ends -->
@include('web.custom.custom-link')

@include('web.vnet.vnet-script')


<script>
    // calculation of fixed card server location 
    $(document).ready(function () {
        $('input[name="serverLocation"]').on('change', function () {
            const billingValues = $(this).data('billing');
            const price = $(this).data('price');
            const $radioButton = $(this);
            const $pricingDropdown = $radioButton.closest('.flag-column').siblings('.pricing-amount').find('#fixedplanbtn');
            // Example: Loop through billing values if needed
            billingValues.forEach(function (billingCycle, index) {
                // console.log(`Months: ${billingCycle.Months}, Price: ${billingCycle.price} , price: ${price}`);
                const amount = (parseInt(price) === 0) ? parseInt(billingCycle.price) : parseInt(price);
                const month = parseInt(billingCycle.Months);
                const monthlyAmount = amount * month;
                const grade = billingCycle.type;
                const percentage = billingCycle.prcentage;
                // console.log(amount , month , grade , percentage);


                let adjustedAmount;
                if(price === 0){
                    adjustedAmount = parseInt(billingCycle.price);
                }else{
                    if (grade === 'upgrade') {
                        adjustedAmount = monthlyAmount + (monthlyAmount * percentage / 100);
                    } else if (grade === 'downgrade') {
                        adjustedAmount = monthlyAmount - (monthlyAmount * percentage / 100);
                    } else {
                        adjustedAmount = monthlyAmount; // No adjustment if grade is neither
                    }
                }
                
                if (index === 0) {
                    $pricingDropdown.find('button').html(`${month} Months - ${adjustedAmount.toFixed(2)} ₹`);
                }
                const dropdownItem = $pricingDropdown.find(`ul.dropdown-menu .plan_subitems:nth-child(${index + 1}) .dropdown-item`);
                dropdownItem.attr('data-amount', adjustedAmount.toFixed(2));
                dropdownItem.html(`${month} Months - ${adjustedAmount.toFixed(2)} ₹`);
            });
        });

        // Add visual indication of selected item
        // $('.flag-radio').on('click', function () {
        //     const $thisCard = $(this).closest('.flag-column'); // Get the closest card (flag-column)

        //     // Reset the border for all radio buttons within the same card
        //     $thisCard.find('.flag-radio').css('border', '2px solid transparent');

        //     // Apply the border to the clicked radio button
        //     $(this).css('border', '2px solid #007bff');
        // });
        // $('.flag-column').each(function () {
        // // For each .flag-column, select the first radio button inside it and trigger the click
        //     $(this).find('.flag-radio:first').trigger('click');
        // });

        $('.flag-radio').on('click', function () {
            const $thisFlag = $(this); // The flag that was clicked
            const $thisCard = $(this).closest('.flag-column'); // Get the closest flag column

            // Reset the border for all flags in this column and remove 'checked' class
            $thisCard.find('.flag-radio').css('border', '2px solid transparent').removeClass('checked');

            // Apply the border and add 'checked' class to the clicked flag
            $thisFlag.css('border', '2px solid #52c02b').addClass('checked');

            // Add the green checkmark (inline CSS) when the flag is selected
            $thisFlag.css({
            'position': 'relative',
            'opacity': '1'
            });
        });
        $('.flag-column').each(function () {
            $(this).find('.flag-radio:first').trigger('click');
        });

        

       
        
    });
</script>



<script>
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
</script>
<script>
    // $(document).ready(function() {
    //     $('.subpage_explore').click(function() {
    //         var planId = $(this).data('plan-id');
    //         var featuresDiv = $('#features-' + planId);

    //         // Toggle visibility of the dropdown
    //         if (featuresDiv.css('display') === 'none') {
    //             featuresDiv.css({
    //                 'display': 'block',
    //                 'opacity': '1',
    //                 'transform': 'translateY(0)'
    //             });
    //         } else {
    //             featuresDiv.css({
    //                 'display': 'none',
    //                 'opacity': '0',
    //                 'transform': 'translateY(-10px)',
    //             });
    //         }
    //     });
    // });

    $(document).ready(function() {
        $('.subpage_explore').click(function() {
            var planId = $(this).data('plan-id');
            var featuresDiv = $('#features-' + planId);

            // Apply the transition properties directly in jQuery
            featuresDiv.css({
                'transition': 'opacity 0.3s ease, transform 0.3s ease', // Smooth transition
            });

            // Toggle visibility of the dropdown
            if (featuresDiv.css('opacity') == 0 || featuresDiv.css('display') == 'none') {
                // First, ensure the display is block for visibility
                featuresDiv.css({
                    'display': 'block',
                    'opacity': '0', // Start from 0 opacity for fade-in effect
                    'transform': 'translateY(-10px)' // Start with slight upward movement
                });

                // Trigger the transition to fade in and translate down
                setTimeout(function() {
                    featuresDiv.css({
                        'opacity': '1', // Fully visible
                        'transform': 'translateY(0)' // Move to its original position
                    });
                }, 10); // Small delay to ensure display: block applies first
            } else {
                // Animate hiding by fading out and translating upward
                featuresDiv.css({
                    'opacity': '0', // Fade out
                    'transform': 'translateY(-10px)' // Move slightly upwards
                });

                // After the transition ends, set display to none
                setTimeout(function() {
                    featuresDiv.css('display', 'none');
                }, 300); // Matches the duration of the transition
            }
        });
    });




    // Copy link script start
    $(document).ready(function() {
        // Initialize tooltips for all copy links
        $('.copy-link').tooltip({
            trigger: 'manual' // Set to manual to control tooltip display
        });

        // When clicking on the copy link, show tooltip and copy the link to clipboard
        $('.copy-link').on('click', function() {
            var $this = $(this);
            var link = $this.data('link');

            // Copy link to clipboard
            navigator.clipboard.writeText(link).then(function() {
                // Show tooltip after copying
                $this.tooltip('show');

                // Hide tooltip after 2 seconds
                setTimeout(function() {
                    $this.tooltip('hide');
                }, 2000);
            });
        });
    });
    // Copy link script End
</script>

<script>
    // Server Location JQ
    $(document).ready(function() {
        // Get the initial plan type from local storage
        let planType = localStorage.getItem('planType');

        // If plan type is not set, default to floating
        if (planType === null) {
            planType = 'floating';
        }

        // Update the plan type UI based on the stored value
        if (planType === 'fixed') {
            $('#fixed').removeClass('hide');
            $('#floating').addClass('hide');
            $('#switcher').prop('checked', true);
            $('.country_radio').hide();
        } else {
            $('#fixed').addClass('hide');
            $('#floating').removeClass('hide');
            $('#switcher').prop('checked', false);
            $('.country_radio').show();
        }

        $('.btnpurchase').click(function(e) {
            e.preventDefault();

            const selectedCountry = $("input[name='server_location']:checked").data('country');
            const planId = $(this).closest('.item').data('planid');
            const selectedPlanPriceId = $(this).closest('.item').find('.planPrice').data('pid');
            const support = false;
            const plan_type = $(this).closest('.item').data('plan_type');

            // Update the plan type in local storage
            localStorage.setItem('planType', plan_type);

            $.ajax({
                url: `{{ route('saveSessionValue') }}`,
                method: 'POST',
                data: {
                    _token: `{{ csrf_token() }}`,
                    selectedCountry: selectedCountry,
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

        // SWITCH JS
        var e = document.getElementById("filt-floating"),
            d = document.getElementById("filt-fixed"),
            t = document.getElementById("switcher"),
            m = document.getElementById("fixed"),
            y = document.getElementById("floating");

        t.addEventListener("click", function() {
            d.classList.toggle("toggler--is-active");
            e.classList.toggle("toggler--is-active");
            m.classList.toggle("hide");
            y.classList.toggle("hide");

            // Update the plan type in local storage
            if (t.checked) {
                localStorage.setItem('planType', 'fixed');
            } else {
                localStorage.setItem('planType', 'floating');
            }
        });

        // Server Location Hide And Show Code
        $('#switcher').change(function() {
            if (this.checked) {
                $('.country_radio').hide();
            } else {
                $('.country_radio').show();
            }
        });
    });

    $(document).ready(function() {
        $('.storage-dropdown').on('change', function() {

            // var previousStorage = $(this).data('previous');
            var selectedStorage = $(this).val();

            var priceprunit = $(this).data('priceprunit');
            var $priceAmounts = $(this).closest('tr').find('.price_amount');

            var checkedRadio = $('.country_radio_btn:checked');
            var selectedType = checkedRadio.data('type');
            var selectedPercentage = checkedRadio.data('percentage');

            $priceAmounts.each(function() {
                var $priceAmount = $(this);

                var basePrice = parseFloat($priceAmount.data('amount'));
                var months = parseFloat($priceAmount.data('month'));
                
                var type = $priceAmount.data('plan_type');
                var plan_pr = parseFloat($priceAmount.data('pr'));

                var baseCorePrice = parseFloat($priceAmount.closest('tr').find('.core-price').data('core-price')) || 0;
                var baseRamPrice = parseFloat($priceAmount.closest('tr').find('.ram-price').data('ram-price')) || 0;
                
                var currentprice = priceprunit * selectedStorage;

                const fixedprice = baseCorePrice + baseRamPrice;
                const changedprice = fixedprice + currentprice;

                let finalPrice = changedprice * months;
                if (type == 'downgrade') {
                    let percentagePrice = (finalPrice * plan_pr) / 100;
                    finalPrice = finalPrice - percentagePrice;
                }
                if (type == 'upgrade') {
                    let percentagePrice = (finalPrice * plan_pr) / 100;
                    finalPrice = finalPrice + percentagePrice;
                }
                if(selectedType == 'downgrade') {
                    var discount = (finalPrice * selectedPercentage) / 100;
                    finalPrice -= discount;
                }if(selectedType == 'upgrade') {
                    var discount = (finalPrice * selectedPercentage) / 100;
                    finalPrice += discount;
                }
                finalPrice = finalPrice.toFixed(2);
                $priceAmount.text('₹ ' + finalPrice);
            });
        });
    });
</script>
{{-- Custom Dropdown Script Start --}}

{{-- <script>
    document.addEventListener('DOMContentLoaded', function() {
        const dropdowns = document.querySelectorAll('.custom-dropdown');

        dropdowns.forEach(function(dropdown) {
            const dropdownToggle = dropdown.querySelector('.custom-dropdown-toggle');
            const dropdownMenu = dropdown.querySelector('.custom-dropdown-menu');
            const items = dropdown.querySelectorAll('.custom-dropdown-item');

            dropdownToggle.addEventListener('click', function() {
                dropdown.classList.toggle('open');
            });

            document.addEventListener('click', function(e) {
                if (!dropdown.contains(e.target)) {
                    dropdown.classList.remove('open');
                }
            });

            items.forEach(function(item) {
                item.addEventListener('click', function() {
                    dropdownToggle.textContent = item
                        .textContent;
                    dropdown.classList.remove('open');
                });
            });
        });
    });
</script> --}}

{{-- <script>
    document.addEventListener('DOMContentLoaded', function() {
        const dropdowns = document.querySelectorAll('.custom-dropdown');

        dropdowns.forEach(function(dropdown) {
            const dropdownToggle = dropdown.querySelector('.custom-dropdown-toggle');
            const dropdownMenu = dropdown.querySelector('.custom-dropdown-menu');
            const items = dropdown.querySelectorAll('.custom-dropdown-item');

            dropdownToggle.addEventListener('click', function(event) {
                event.stopPropagation(); // Prevent event from bubbling up
                dropdown.classList.toggle('open');
            });

            document.addEventListener('click', function(e) {
                if (!dropdown.contains(e.target)) {
                    dropdown.classList.remove('open');
                }
            });

            items.forEach(function(item) {
                item.addEventListener('click', function() {
                    dropdownToggle.textContent = item
                        .textContent; // Update button text with selected item
                    dropdown.classList.remove('open'); // Close dropdown
                });
            });
        });
    });
</script> --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const dropdowns = document.querySelectorAll('.custom-dropdown');

        dropdowns.forEach(function(dropdown) {
            const dropdownToggle = dropdown.querySelector('.custom-dropdown-toggle');
            const dropdownMenu = $(dropdown).find(
                '.custom-dropdown-menu'); // Use jQuery for dropdown menu
            const items = dropdown.querySelectorAll('.custom-dropdown-item');

            dropdownToggle.addEventListener('click', function(event) {
                event.stopPropagation(); // Prevent event from bubbling up
                if (dropdown.classList.contains('open')) {
                    dropdownMenu.stop(true, true).slideUp(
                        300); // jQuery slideUp with smooth transition
                    dropdown.classList.remove('open');
                } else {
                    dropdownMenu.stop(true, true).slideDown(
                        300); // jQuery slideDown with smooth transition
                    dropdown.classList.add('open');
                }
            });

            document.addEventListener('click', function(e) {
                if (!dropdown.contains(e.target)) {
                    if (dropdown.classList.contains('open')) {
                        dropdownMenu.stop(true, true).slideUp(
                            300); // Close dropdown smoothly if clicked outside
                        dropdown.classList.remove('open');
                    }
                }
            });

            items.forEach(function(item) {
                item.addEventListener('click', function() {
                    dropdownToggle.textContent = item
                        .textContent; // Update button text with selected item
                    dropdownMenu.stop(true, true).slideUp(
                        300); // Smoothly close the dropdown
                    dropdown.classList.remove('open');
                });
            });
        });
    });
</script>
<script>
    const dropdownItems = document.querySelectorAll('.custom-dropdown-item');
    dropdownItems.forEach(item => {
        item.addEventListener('click', () => {
            const ssdStorageInput = document.getElementById('storage_ssd');
            ssdStorageInput.value = item.getAttribute('data-value') + ' GB';
        });
    });
</script>
{{-- Custom Dropdown Script End --}}
