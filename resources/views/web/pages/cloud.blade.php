<?php

use App\Http\Controllers\StaticController;
use App\Models\CloudFeature;
use Illuminate\Support\Env;

$App_url = Env::get('APP_URL');
$client_url = Env::get('CLIENT_URL');
$products = StaticController::fetchAllContent(new CloudFeature(), 'PRODUCT', $slug);
$features = StaticController::fetchAllContent(new CloudFeature(), 'FEATURE', $slug);
$about = StaticController::fetchAllContent(new CloudFeature(), 'ABOUT', $slug);
$techs = StaticController::fetchAllContent(new CloudFeature(), 'CPANEL', $slug);
$addons = StaticController::fetchAllContent(new CloudFeature(), 'ADDON', $slug);
$promises = StaticController::fetchAllContent(new CloudFeature(), 'PROMISE', $slug);
$testims = StaticController::fetchAllContent(new CloudFeature(), 'TESTIM', $slug);
$OS = StaticController::fetchAllContent(new CloudFeature(), 'OS', $slug);
$AIO = StaticController::fetchAllContent(new CloudFeature(), 'AIO', $slug);
$service = StaticController::fetchAllContent(new CloudFeature(), 'SERVICE', $slug);
$popular = StaticController::fetchAllContent(new CloudFeature(), 'POPULAR', $slug);
$anytimes = StaticController::fetchAllContent(new CloudFeature(), 'SUPPORT', $slug);

$supports = StaticController::fetchAllContent(new CloudFeature(), 'SUPPORT', $slug);
$includes = StaticController::fetchAllContent(new CloudFeature(), 'INCLUDE', $slug);
$success = StaticController::fetchAllContent(new CloudFeature(), 'SUCCESS', $slug);
$faqs = StaticController::fetchFaqs($slug);
$banners = StaticController::fetchSliders('CLOUD', $slug);
$technicals = StaticController::getTechList('CLOUD', $slug);
$seoData = StaticController::fetchAllContent(new CloudFeature(), 'SEO', $slug);
$plans = StaticController::fetchplan($slug);
// dd($plans);
$tempCountries = [];
$finalServerLocs = [];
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
{{-- changeable --}}
@include('web.custom.custom-link')
{{-- changeable --}}
@include('web.vnet.vnet-links')
@include('web.vnet.navbar')
<main class="mainbody-area cloud_hosting">

    <style>
        .spacial_feature h2:after {
            background-image: url(../public/web/images/heading_after.png);
        }

        .pricing-web #dropdownMenuButton::after {
            background-image: url({{ asset('web/vnet/images/arrow-down-sign.png') }})
        }

        .cloud_plan_pricing .cloud_plan .pricing-web #dropdownMenuButton::after {
            right: -15px;
            top: 12px;
        }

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
            font-size: 15px;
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


        /* General table styling */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 1rem;
        }

        table thead {
            display: none;
            /* Hide table headers on smaller screens */
        }

        table tbody tr {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            /* Two columns: one for label, one for value */
            grid-gap: 10px;
            margin-bottom: 10px;
            border-bottom: 1px solid #ddd;
            padding-bottom: 10px;
        }

        /* Styling for table cells */
        table tbody td {
            display: grid;
            grid-template-columns: auto 1fr;
            align-items: center;
            padding: 8px 0;
            border-bottom: none;
        }

        /* Label styling */
        table tbody td::before {
            content: attr(data-label);
            font-weight: bold;
            text-transform: uppercase;
            margin-right: 10px;
            justify-self: start;
        }

        /* Value styling */
        table tbody td span {
            justify-self: end;
        }

        /* Responsive adjustments */
        @media (min-width: 992px) {
            table thead {
                display: table-header-group;
                /* Show headers on larger screens */
            }

            table tbody tr {
                display: table-row;
                /* Default row layout */
            }

            table tbody td {
                display: table-cell;
                padding: 0px;
            }

            table tbody td::before {
                content: none;
                /* Hide the labels before content on larger screens */
            }


        }

        /* Add horizontal scrolling for tables on small screens */
        @media (max-width: 991px) {
            .table-responsive {
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
            }

            button#dropdownMenuButton {
                padding-right: 15px !important;
                padding-left: 15px !important;
                display: flex;
                justify-content: start;
                align-content: center;
            }

            .custom-dropdown-item {
                text-align: start;
            }
        }

        div#listexplore {
            margin-bottom: -80px !important;
        }

        div.ptable-features.ptable-description {
            position: relative;
            z-index: 1;
        }

        @media screen and (max-width: 1154px) {
            div#listexplore {
                margin-bottom: 0px !important;
            }
        }

        div#pricecolumn {
            justify-content: start !important;
            flex-flow: unset !important;
        }

        td.downloadpdfbtn.th-right {
            width: 197px;
        }

        div.ptable-features.ptable-description {
            position: absolute;
            width: 180px;
        }

        ul#billingCycleDropdown {
            margin-right: -26px;
        }

        @media screen and (min-width: 300px) and (max-width: 1280px) {
            ul#billingCycleDropdown {
                margin-right: -7px;
            }
        }
    </style>
    {{-- start-banner section --}}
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
                                Test</h2>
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
                    <div class="slide__content_img slide__content_img_right col-xl-6 col-lg-6 col-md-6 col-sm-12 col" style="display: flex; justify-content:end;">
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
    {{-- banner section end --}}

    {{-- ABOUT SECTION --}}
    <div class="makemoney">
        <div class="container">
            <div class="row align-items-center">
                @foreach ($about as $item)
                    <div class="col-lg-12 d-flex flex_wrap">
                        <div class="col-xl-5 col-lg-5 col-md-12 col-sm-12 col-12 p-5 d-flex align-items-center"
                            data-aos="fade-right">
                            <img src="{{ asset('web/images/cloud/' . $item->pic) }}" alt="aboutcloud">
                        </div>
                        <div class="col-xl-7 col-lg-7 col-md-12 col-sm-12 col-12 p-5">
                            <h3 class="section-title" data-aos="fade-up"> {{ $item->title ?? '' }}<span>
                                    {{ $item->orange_title ?? '' }}</span></h3>
                            <p data-aos="fade-left"> {!! nl2br($item->desc ?? '') !!}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    {{-- END OF ABOUT SECTION --}}

    {{-- The cloud plan pricing section --}}
    <section class="cloud_plan_pricing">
        <div class="cloud_plan">
            <div class="pricing-table">
                <div class="container">
                    <div class="pricing-table-heading-wrapper">
                        <div class="pricing-table-heading text-capitalize text-center">
                            <h3 class="section-title">{{ $single->price_title ?? '' }}
                                <span>{{ $single->price_orange_title ?? '' }}</span>
                            </h3>
                            <p data-aos="fade-right">
                                {!! nl2br($single->price_desc ?? '') !!}
                            </p>
                        </div>
                    </div>
                    <div class="webtext text-center mt-4 country_radio" data-aos="fade-up">
                        <p class="font20 primary-text font-weight-500 mb-2">Change Server Location</p>
                        <ul class="mb-4">
                            @foreach ($finalServerLocs as $i => $sl)
                                <li>
                                    <input type="radio" class="country_radio_btn" name="server_location"
                                        id="sl{{ $i + 1 }}" <?php echo $sl->server_location_country == $sl->base_country ? 'checked' : ''; ?>
                                        data-country="{{ $sl->server_location_country }}" />
                                    <label for="sl{{ $i + 1 }}"
                                        style="background-image: url('{{ $sl->flag }}')"
                                        title="{{ $sl->server_location_country }}"></label>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    <table>
                        <thead>
                            <tr>
                                <th class="products_pricing_text is-column-heading th_left">Plan</th>
                                <th class="products_pricing_text is-column-heading">vCPUs</th>
                                <th class="products_pricing_text is-column-heading">Disk Space</th>
                                <th class="products_pricing_text is-column-heading">Dedicated RAM</th>
                                <th class="products_pricing_text is-column-heading">Server Speed</th>
                                <th class="products_pricing_text is-column-heading">Bandwidth</th>
                                <th class="products_pricing_text is-column-heading">Price (Billed Hourly)</th>
                                <th class="products_pricing_text is-column-heading">Price (Billed Monthly)</th>
                                <th class="products_pricing_text is-column-heading"></th>
                                <th class="products_pricing_text is-column-heading th_right"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($plans->data as $plan)
                                <tr class="item" data-planid="{{ $plan->id }}"
                                    data-plan_type="{{ $plan->plan_type }}">
                                    <td data-label="Plan" id="plan">
                                        <a href="{{ url('/client/plan') }}/{{ $plan->id }}"
                                            class="plantable-item w-100" data-animation-in="fadeInUp"
                                            target="_blank">
                                            {{ $plan->plan_name ?? '' }}
                                        </a>
                                    </td>
                                    <td data-label="vCPUs">
                                        @foreach ($plan->core as $item)
                                            <strong>{{ $item->no_of_core ?? '' }}C/{{ $item->total_number_of_threads ?? '' }}T</strong><br>
                                            <span>{{ $item->processor_type ?? '' }} </span>
                                            <span>{{ $item->generation ?? '' }} </span>
                                        @endforeach
                                    </td>
                                    {{-- <td data-label="Disk Space">
                                        @foreach ($plan->storage_ssd as $item)
                                            <select name="storage_ssd" class="form-control">
                                                @foreach (explode(',', $item->storage_in_gb) as $storage)
                                                    <option value="{{ $storage }}">
                                                        {{ $storage }} GB
                                                    </option>
                                                @endforeach
                                            </select>
                                            <div id="final">
                                                <span id="one">{{ $item->storage_type ?? '' }} </span>
                                                <span id="two">Raid {{ $item->raid ?? '' }} </span>
                                            </div>
                                        @endforeach
                                    </td> --}}
                                    <td data-label="Disk Space">
                                        <div class="custom-dropdown">

                                            <input type="hidden" name="storage_ssd" id="storage_ssd" value="500 GB">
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
                                            @foreach ($plan->storage_ssd as $item)
                                                <div id="final">
                                                    <span id="one">{{ $item->storage_type ?? '' }}</span>
                                                    <span id="two">Raid
                                                        {{ $item->raid ?? '' }}</span>
                                                </div>
                                            @endforeach
                                        </div>
                                    </td>
                                    <td data-label="Dedicated RAM">
                                        @foreach ($plan->ram as $item)
                                            <strong>{{ $item->ram_in_gb ?? '' }}GB</strong><br>
                                            <span>{{ $item->ram_type ?? '' }} </span>
                                        @endforeach
                                    </td>
                                    <td data-label="Server Speed">
                                        @foreach ($plan->server_speed as $item)
                                            <span>{{ $item->plan_server_speed ?? '' }} {{ $item->unit ?? '' }}</span>
                                        @endforeach
                                    </td>
                                    <td data-label="Bandwidth">
                                        @foreach ($plan->bandwidth as $item)
                                            <span>{{ $item->bandwidth ?? '' }} {{ $item->unit ?? '' }}</span>
                                        @endforeach
                                    </td>
                                    <td data-label="Price (Billed Hourly)" id="price">
                                        <div class="pricing-web">
                                            <div class="products_pricing_item">
                                                <div class="products_pricing_text">
                                                    <div class="products_pricing_text is-blue-bold">
                                                        <!-- The hourly price will be displayed here -->
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td data-label="Price (Billed Monthly)" id="pricebtnmonthly">
                                        <center>
                                            <div class="pricing-web">
                                                {{-- <div class="products_pricing_item" id="pricecolumn"> --}}
                                                <div class="products_pricing_item" id="pricecolumn"
                                                    style="padding:0rem 0.6rem;">
                                                    <div class="products_pricing_text">
                                                        <div class="products_pricing_text billing_cyclce"
                                                            data-amount="">
                                                            <div class="wdith_100 findServerLocs">
                                                                @foreach ($plan->serverlocation as $list)
                                                                    <input type="hidden"
                                                                        name="{{ $list->server_location_country ?? '' }}"
                                                                        class="serverlocs {{ $plan->plan_name ?? '' }}"
                                                                        data-value="{{ $list->final_amount ?? '' }}"
                                                                        data-per="{{ $list->percentage ?? '' }}"
                                                                        data-grade="{{ $list->upgrade_downgrade ?? '' }}">
                                                                @endforeach
                                                                <div class="price-middle-box">
                                                                    <div class="pricingbox">
                                                                        <div class="plain">
                                                                            <div class="dropdown">
                                                                                <button class="dropdown-toggle"
                                                                                    id="dropdownMenuButton"
                                                                                    data-toggle="dropdown"
                                                                                    aria-haspopup="true"
                                                                                    aria-expanded="false">
                                                                                    @foreach ($plan->plan_pricing as $key => $billingCycle)
                                                                                        @if ($key == 0)
                                                                                            <li class="dropdown-item"
                                                                                                id="pricebtndropdown"
                                                                                                data-billingtext="{{ $billingCycle->Months ?? '' }}"
                                                                                                data-amount="{{ $billingCycle->price ?? '' }}"
                                                                                                style="padding-left: 0px;">
                                                                                                <span class="d-block">
                                                                                                    {{ $billingCycle->Months ?? '' }}
                                                                                                    at
                                                                                                </span>
                                                                                                <span class="d-block">
                                                                                                    {{ $billingCycle->price ?? '' }}
                                                                                                    ₹
                                                                                                </span>
                                                                                                <span> + GST</span>
                                                                                            </li>
                                                                                        @endif
                                                                                    @endforeach
                                                                                </button>
                                                                                <ul class="dropdown-menu"
                                                                                    style="left:0px;"
                                                                                    aria-labelledby="dropdownMenuButton"
                                                                                    id="billingCycleDropdown">
                                                                                    @foreach ($plan->plan_pricing as $billingCycle)
                                                                                        <li class="dropdown-item subitems planPrice"
                                                                                            per
                                                                                            data-pid="{{ $billingCycle->id ?? '' }}"
                                                                                            data-billingtext="{{ $billingCycle->Months ?? '' }}"
                                                                                            data-amount="{{ $billingCycle->price ?? '' }}">
                                                                                            <span class="d-block">
                                                                                                {{ $billingCycle->Months ?? '' }}
                                                                                                at
                                                                                            </span>
                                                                                            <span class="d-block">
                                                                                                {{ $billingCycle->price ?? '' }}
                                                                                                ₹
                                                                                            </span>
                                                                                            <span> + GST</span>
                                                                                        </li>
                                                                                    @endforeach
                                                                                </ul>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </center>
                                    </td>
                                    <td data-label="">
                                        <a class="template-btn rounded-pill btn-custom-primary btnpurchase">Purchase
                                            Now</a>
                                    </td>

                                    <td class="downloadpdfbtn th-right">
                                        <div style="position: relative; display: inline-block; width: 100%;">
                                            <a href="javascript:void(0)" class="subpage_explore"
                                                style="border: 1px solid black; padding:10px; margin-top:0px !important;"
                                                data-plan-id="{{ $plan->id }}">
                                                Explore More <i class="fa fa-angle-down"></i>
                                            </a>
                                        </div>

                                        <div class="ptable-features ptable-description"
                                            id="features-{{ $plan->id }}"
                                            style="display: none; opacity: 0; transform: translateY(-10px); transition: all 0.3s ease; padding-left:0px; padding-right:0px; margin-bottom:0px;">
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
                                                                    <div class="dropdown-content" id="senMailBox"
                                                                        style="background-color: #ffffff; top: 28px; text-align: start; padding-top:8px; padding-bottom:0px;">
                                                                        <a
                                                                            href="mailto:shwetaa@vmail.in.net?subject=Send Plan-{{ $plan->id }} Link&body={{ $App_url }}client/plan/{{ $plan->id }}">
                                                                            <i class="fa fa-envelope"
                                                                                aria-hidden="true"
                                                                                style="color:#ffad03"></i>
                                                                            Mail
                                                                        </a>
                                                                        {{-- <a href="javascript:void(0)" class="copy-link"
                                                                            onclick="copyToClipboard('{{ $App_url }}client/plan/{{ $plan->id }}')"
                                                                            data-link="{{ $App_url }}client/plan/{{ $plan->id }}"
                                                                            title="Copied">
                                                                            <i class="fa-solid fa-copy mr-2"
                                                                                style="color:#ffad03"></i>
                                                                            Copy Link
                                                                        </a> --}}

                                                                        <a href="javascript:void(0)" class="copy-link"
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
                                                                    target="_blank" class="d-flex specification_name">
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
                        </tbody>
                    </table>
                    @foreach ($plans->data as $key => $plan)
                        @if ($key == 0)
                            <div class="cloud_plan">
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
        </div>
    </section>
    {{-- The cloud plan pricing section End --}}

    {{-- The VNET Differance section Start --}}
    <section class="feature_area_13 section_padding_2">
        <div class="container">
            <div class="row justify-content-center ">
                <div class="col-md-8">
                    <div class="section_title_main_6">
                        <h3 class="section-title">{{ $single->different_title ?? '' }}
                            <span>{{ $single->different_orange_title ?? '' }}</span>
                        </h3>
                        <p data-aos="fade-right">
                            {!! nl2br($single->different_desc ?? '') !!}
                        </p>
                    </div>
                </div>
            </div>
            <div class="row">
                @foreach ($products as $data)
                    <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6">
                        <div class="single_feature_item_13 match-height-item">
                            <div class="feature_img">
                                <img src="{{ asset('web/images/cloud/' . $data->pic) }}" alt="">
                            </div>
                            <h3>{{ $data->title ?? '' }}</h3>
                            <p>{!! nl2br($data->desc ?? '') !!}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    {{-- The VNET Differance section end --}}

    {{-- Feature Section Start --}}
    <section class="whyarewe"
        style="background:url({{ asset('web/home/images/blue-light-bg.png') }}) center no-repeat">
        <div class="container">
            <div class="white-text">
                <h3 class="section-title title-white">{{ $single->feature_title ?? '' }}
                    <span>{{ $single->feature_orange_title ?? '' }}</span>
                </h3>
                <p data-aos="fade-right">
                    {!! nl2br($single->feature_desc ?? '') !!}
                </p>
            </div>
            <div class="standard-features-row stdftrboxmain" data-aos="fade-up">
                <div class="row pt-5">
                    @foreach ($features as $item)
                        <div class="col-xl-3 col-lg-3 col-md-3 col-sm-6 col-12 box">
                            <div class="standard-features-col stdftrbox match-height-item">
                                <h3 class="text-white">{!! nl2br($item->icon ?? '') !!}</h3>
                                <h5>{{ $item->title ?? '' }} </h5>
                                <p class="text-white">{!! nl2br($item->desc ?? '') !!}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
    {{-- Feature Section End --}}

    {{-- All-in-One Solution section --}}
    <section class="hostim-platform solution bg_white pt-50 pb-80">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-12">
                    <div class="hm7-title text-center mb-5">
                        <h3 class="section-title">{{ $single->allinone_title ?? '' }}
                            <span>{{ $single->allinone_orange_title ?? '' }}</span>
                        </h3>
                        <p data-aos="fade-right">
                            {!! nl2br($single->allinone_desc ?? '') !!}
                        </p>
                    </div>
                </div>
            </div>
            <div class="row g-4 justify-content-center">
                @foreach ($AIO as $key => $data)
                    @if ($key % 2 == 0)
                        <div class="col-xl-5 col-lg-5 col-md-12 col-sm-12 col-12 ">
                            <div class="site_builder site_builder2 match-height-item shadow">
                                <div class="feature-img text-center mb-30">
                                    <img class="img-fluid" src="{{ asset('web/images/cloud/' . $data->pic) }}"
                                        alt="">
                                </div>
                                <h3 class="mb-3">{{ $data->title ?? '' }}</h3>
                                <ul class="mb-4 p-0">
                                    <li>{{ $data->desc ?? '' }}</li>
                                </ul>
                            </div>
                        </div>
                    @else
                        <div class="col-xl-5 col-lg-5 col-md-12 col-sm-12 col-12">
                            <div class="site_builder match-height-item shadow">
                                <h3 class="mb-3">{{ $data->title ?? '' }}</h3>
                                <ul class="mb-4 p-0">
                                    <li>{{ $data->desc ?? '' }}</li>
                                </ul>
                                <div class="feature-img text-center mb-30">
                                    <img class="img-fluid" src="{{ asset('web/images/cloud/' . $data->pic) }}"
                                        alt="">
                                </div>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
    </section>
    {{-- All-in-One Solution section end --}}

    {{-- Do you have question section --}}
    <section class="cd-cta ds-bg pb-50">
        <div class="container">
            <div class="cd-cta-wrapper bg-primary-gradient rounded-10 p-4">
                <div class="row align-items-center justify-content-between">
                    @foreach ($service as $data)
                        <div class="col-lg-6 order-2 order-lg-1 ">
                            <div class="cd-cta-left mt-4 mt-lg-0 text-white">
                                <h3 class="section-title title-white">{{ $data->title ?? '' }}
                                    <span>{{ $data->orange_title ?? '' }}</span>
                                </h3>

                                <p class="text-white">{!! nl2br($data->desc) !!}</p>
                                {{-- <a href="{{$data->link ?? ''}}" onclick="Tawk_API.toggle()" class="talk btn-custom-primary btn-yellow">Live Chat With
                                    Sales</a> --}}
                                <button onclick="Tawk_API.toggle()" class="talk btn-custom-primary btn-yellow">Live
                                    Chat With
                                    Sales</button>

                            </div>
                        </div>
                        <div class="col-lg-5 order-1 order-lg-2">
                            <div class="cd-cta-right">
                                <img class="img-fluid text-center w-75"
                                    src="{{ asset('web/images/cloud/' . $data->pic) }}" alt="">
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
    {{-- Do you have question section end --}}

    {{--   Popular Apps You Love, Optimized for Full Performance section --}}
    <section class="feature_area_6 section_padding">
        <div class="container">
            <div class="row align-items-center">
                @foreach ($popular as $data)
                    <div class="col-md-8 offset-md-2 col-lg-6 offset-lg-0 text-center text-lg-left">
                        <div class="spacial_feature">
                            @php
                                $lastWord = explode(' ', $data->title);
                                $pop_title = preg_replace('/\W\w+\s*(\W*)$/', '$2', $data->title);
                            @endphp
                            <h3 class="text-left section-title">{{ $data->title ?? '' }}
                                <span>{{ $data->orange_title ?? '' }}</span>
                            </h3>
                            <p class="text-left" data-aos="fade-right">
                                {!! nl2br($data->desc ?? '') !!}
                            </p>
                            <div class="service_list text-center">
                                {!! nl2br($data->list ?? '') !!}
                            </div>
                        </div>
                    </div>
                @endforeach
                <div class="col-lg-6 col-sm-12 wrapper">
                    <div class="row">
                        <div class="col-sm-5 col-md-5 ml">
                            <div class="single_feature_item_6 blue_bg">
                                <div class="feature_icon">
                                    <img src="{{ asset('web/images/WordPress.png') }}" alt="wordpress"
                                        style="filter: contrast(5.5);">
                                </div>
                            </div>
                            <div class="single_feature_item_6 red_bg laravel">
                                <div class="feature_icon">
                                    <img src="{{ asset('web/images/laravel.png') }}" alt="laravel">
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-5 col-md-5 ml">
                            <div class="single_feature_item_6 red_bg second">
                                <div class="feature_icon">
                                    <img src="{{ asset('web/images/magento.png') }}" alt="magento">
                                </div>
                            </div>
                            <div class="single_feature_item_6 blue_bg">
                                <div class="feature_icon">
                                    <img src="{{ asset('web/images/node_js.png') }}" alt="node"
                                        style="filter: contrast(5.5);">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    {{--  Popular Apps You Love, Optimized for Full Performance section end --}}
    {{-- 24x7 anytime section --}}
    <section id="design supoport-main" class=" expert-support-area">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-xl-7 col-lg-7 col-md-12 col-sm-12 text-left order-2 order-lg-1">
                    <div class="stats-text">
                        <div class="home-text" data-aos="fade-right">
                            <h3 class="section-title mt-3 mb-3 title-white support_24_h3">
                                {{ $single->support_title ?? '' }} <span>{{ $single->support_orange_title ?? '' }}
                                </span> </h3>
                            <p class="sub-heading mb-3 text-justify support_24_p">{!! nl2br($single->support_desc ?? '') !!}
                            </p>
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
                    <img src="{{ asset('web/images//24-7-support.png') }}" class="img-fluid" alt="support">
                </div>
            </div>
        </div>
    </section>
    {{-- OS --}}
    <section class="os-slider" id="os-slider-vps">
        <div class="os-div">
            <div class="container">
                <div class="row justify-content-center text-center">
                    <h3 class="section-title">{{ $single->os_title ?? '' }}
                        <span>{{ $single->os_orange_title ?? '' }}</span>
                    </h3>
                    <p data-aos="fade-right"> {!! nl2br($single->os_desc ?? '') !!} </p>
                    <div class="row dedicated_os_slider">
                        @foreach ($OS as $item)
                            <div class="col-md-6 col-lg-6 col-12">
                                <div class="breadcrum">
                                    <div class="wrapper">
                                        <div class="client_img d-flex justify-content-center align-items-center">
                                            <ul>
                                                <li class="slider_img"><img
                                                        src="{{ asset('web/images/cloud/' . $item->pic) }}"
                                                        alt="">
                                                </li>
                                                <li>
                                                    <h1 class="main-heading mb-5">{{ $item->title ?? '' }}</h1>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>
    {{-- cloud hosting feq section --}}
    <section class="sh-control-panel bg-cloud-faq pt-60 pb-60 position-relative overflow-hidden zindex-1">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-5">
                    <div class="sh-section-title text-center">
                        <h3 class="section-title">Cloud Hosting <span>FAQs</span></h3>
                    </div>
                </div>
            </div>
            <div class="row mt-5 align-items-center">
                <div class="col-lg-6">
                    <div class="sh-cp-left position-relative zindex-1 mb-5 mb-lg-0">
                        <div class="accordion cp-accordion" id="cp_accordion">
                            <div class="accordion-single">
                                <div class="accordion-header">
                                    <a href="#one" data-bs-toggle="collapse" aria-expanded="false"
                                        class="collapsed">
                                        <h6 class="text-white mb-0">What is Cloud Hosting?</h6>
                                    </a>
                                </div>
                                <div class="accordion-collapse collapse" id="one"
                                    data-bs-parent="#cp_accordion" style="">
                                    <div class="accordion-body">
                                        <p>Basically, cloud hosting is the combination of full power and reliability
                                            of
                                            a VPS with the simplicity of a shared hosting platform to create an
                                            optimized hosting environment. On the contrary to traditional hosting,
                                            cloud
                                            hosting uses an interconnected network of servers to deliver higher
                                            availability, security and faster performance to websites and
                                            applications.
                                        </p>
                                        <p>It’s perhaps the best solution for small to large-scale businesses
                                            looking to
                                            take their online presence to the next level.</p>
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-single">
                                <div class="accordion-header">
                                    <a href="#two" data-bs-toggle="collapse" aria-expanded="false"
                                        class="collapsed">
                                        <h6 class="text-white mb-0">When is the right time to opt for cloud hosting?
                                        </h6>
                                    </a>
                                </div>
                                <div class="accordion-collapse collapse" id="two"
                                    data-bs-parent="#cp_accordion" style="">
                                    <div class="accordion-body">
                                        <p>Cloud hosting is apt for a range of business needs. If you have a website
                                            that needs super-fast performance and speed, here: say, you have a
                                            high-traffic, or a large website, or a fully-blown eCommerce store,
                                            cloud
                                            hosting works the best. You can enjoy blazing-fast speed, high-class
                                            security and everything you need for a smooth cloud journey.
                                        </p>
                                        <p>Cloud servers offer excellent scalability and security, guaranteeing that
                                            your site remains unaffected by traffic spikes or suspicious activities
                                            from
                                            other sites. In short, opting for cloud hosting can help your website
                                            and
                                            overall business succeed online.</p>
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-single">
                                <div class="accordion-header">
                                    <a href="#three" data-bs-toggle="collapse" aria-expanded="false"
                                        class="collapsed">
                                        <h6 class="text-white mb-0">What are the key benefits of cloud hosting?</h6>
                                    </a>
                                </div>
                                <div class="accordion-collapse collapse" id="three"
                                    data-bs-parent="#cp_accordion" style="">
                                    <div class="accordion-body">
                                        <p>With cloud hosting, you’ve got covered with a range of benefits:</p>
                                        <p><b>Fully Managed:</b> You can spend time focusing on your business while
                                            we
                                            take care of the server management, monitoring and more for you.</p>
                                        <p><b>Enjoy Simplicity:</b> You can easily manage your cloud server with the
                                            powerful control panel included with our cloud web hosting plans.</p>
                                        <p><b>Premium Features:</b> We include all the premium features like, SSL,
                                            domain name, backups, LiteSpeed + LSCache, CDN and 24/7 expert support.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-single">
                                <div class="accordion-header">
                                    <a href="#four" data-bs-toggle="collapse" aria-expanded="false"
                                        class="collapsed">
                                        <h6 class="text-white mb-0">How is the infrastructure of MilesWeb’s cloud
                                            hosting?
                                        </h6>
                                    </a>
                                </div>
                                <div class="accordion-collapse collapse" id="four"
                                    data-bs-parent="#cp_accordion" style="">
                                    <div class="accordion-body">
                                        <p>Being one of the top cloud hosting providers, we use CloudLinux with LVE
                                            containers combined with the industry’s latest technology. The
                                            functioning
                                            is such that each account gets a dedicated container and is served from
                                            there.
                                        </p>
                                        <p>The benefit of cloud computing technology is, every container has a
                                            resource
                                            limit to ensure your website remains up and running online 24/7, even if
                                            any
                                            of the accounts on the server is affected by a breach or attack.</p>
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-single">
                                <div class="accordion-header">
                                    <a href="#five" data-bs-toggle="collapse" aria-expanded="false"
                                        class="collapsed">
                                        <h6 class="text-white mb-0">Do you offer a control panel with cloud hosting?
                                        </h6>
                                    </a>
                                </div>
                                <div class="accordion-collapse collapse" id="five"
                                    data-bs-parent="#cp_accordion" style="">
                                    <div class="accordion-body">
                                        <p>Yes! We offer a powerful control panel to make your cloud management a
                                            breeze. Through a single, user-friendly dashboard, you can manage your
                                            websites, emails, databases, install softwares and more with ease. We
                                            aim to
                                            make cloud hosting simple and efficient for you!</p>
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-single">
                                <div class="accordion-header">
                                    <a href="#six" data-bs-toggle="collapse" aria-expanded="false"
                                        class="collapsed">
                                        <h6 class="text-white mb-0">How can I get assistance with my cloud hosting
                                            plan?
                                        </h6>
                                    </a>
                                </div>
                                <div class="accordion-collapse collapse" id="six"
                                    data-bs-parent="#cp_accordion" style="">
                                    <div class="accordion-body">
                                        <p>If you have any questions, our dedicated cloud experts are here to help
                                            you
                                            24/7. Being the best cloud hosting service provider, we’re committed to
                                            ensuring top-notch hosting experience to our customers. You can simply
                                            get
                                            in touch with our team on email, live chat or phone and get the answers
                                            of
                                            your queries shortly.</p>
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-single">
                                <div class="accordion-header">
                                    <a href="#seven" data-bs-toggle="collapse" aria-expanded="false"
                                        class="collapsed">
                                        <h6 class="text-white mb-0">Can I get a free domain with a cloud hosting plan?
                                        </h6>
                                    </a>
                                </div>
                                <div class="accordion-collapse collapse" id="seven"
                                    data-bs-parent="#cp_accordion" style="">
                                    <div class="accordion-body">
                                        <p>Yes. We offer a free domain with WHOIS protection with all our cloud
                                            hosting
                                            plans. But, the domain name is free for the first year, and you have to
                                            pay
                                            the renewal cost from the second year.</p>
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-single">
                                <div class="accordion-header">
                                    <a href="#ten" data-bs-toggle="collapse" aria-expanded="false"
                                        class="collapsed">
                                        <h6 class="text-white mb-0">Which storage do you use for cloud server hosting?
                                        </h6>
                                    </a>
                                </div>
                                <div class="accordion-collapse collapse" id="ten"
                                    data-bs-parent="#cp_accordion" style="">
                                    <div class="accordion-body">
                                        <p>We utilize SSD NVMe storage with our cloud hosting plans. This way, you
                                            get
                                            faster loading times, performance and reliability for your website or
                                            application.
                                        </p>
                                        <p>You can experience an instant performance boost with our 100% SSD-NVMe
                                            based
                                            cloud servers, CDN, LiteSpeed + LSCache and more.</p>
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-single">
                                <div class="accordion-header">
                                    <a href="#eleven" data-bs-toggle="collapse" aria-expanded="false"
                                        class="collapsed">
                                        <h6 class="text-white mb-0">What is the difference between shared hosting and
                                            cloud
                                            hosting?</h6>
                                    </a>
                                </div>
                                <div class="accordion-collapse collapse" id="eleven"
                                    data-bs-parent="#cp_accordion" style="">
                                    <div class="accordion-body">
                                        <p>The main difference between these two hosting types is, in cloud hosting,
                                            you
                                            get dedicated resources like CPU, RAM, bandwidth for your website/app.
                                            Alternatively, in shared hosting you need to share these resources with
                                            multiple users. This makes cloud hosting more powerful and top-notch
                                            hosting
                                            option.
                                        </p>
                                        <p> Shared hosting is ideal for small to medium-sized websites, blogs, while
                                            cloud hosting is perhaps the best choice for large-volume businesses
                                            that
                                            need more resources, flexibility, scalability and room for growth.</p>
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-single">
                                <div class="accordion-header">
                                    <a href="#twelve" data-bs-toggle="collapse" aria-expanded="false"
                                        class="collapsed">
                                        <h6 class="text-white mb-0">How do VPS hosting and cloud hosting differ?</h6>
                                    </a>
                                </div>
                                <div class="accordion-collapse collapse" id="twelve"
                                    data-bs-parent="#cp_accordion" style="">
                                    <div class="accordion-body">
                                        <p>Undoubtedly, both of these services are highly powerful and offer
                                            dedicated
                                            resources to hosting websites and applications. However, the main
                                            difference
                                            is, with VPS, you get root access, providing full control over the
                                            server,
                                            whereas with cloud server hosting it does not.
                                        </p>
                                        <p> Further, opting for VPS requires more technical know-how, but managed
                                            cloud
                                            hosting is much simpler and user-friendly. You get a scalable and
                                            best-in-class hosting platform to manage your website.</p>
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-single">
                                <div class="accordion-header">
                                    <a href="#thirteen" data-bs-toggle="collapse" aria-expanded="false"
                                        class="collapsed">
                                        <h6 class="text-white mb-0">What is the main difference between cloud server
                                            and
                                            cloud hosting?</h6>
                                    </a>
                                </div>
                                <div class="accordion-collapse collapse" id="thirteen"
                                    data-bs-parent="#cp_accordion" style="">
                                    <div class="accordion-body">
                                        <p>Certainly, both of these are based on the cloud computing technology for
                                            storing, managing and processing data on a network of remote servers.
                                            However, they differentiate in terms of cost, performance and control.
                                        </p>
                                        <p> Cloud server is a kind of hosting service that’s based on the
                                            virtualization
                                            technology to create a dedicated server environment. With cloud servers,
                                            you
                                            get root access wherein you can control the server in the way you like.
                                            But
                                            the point is, it costs much higher and needs good technical skills and
                                            knowledge.
                                        </p>
                                        <p> Alternatively, cloud hosting is wherein, hosting providers (MilesWeb),
                                            offer
                                            the optimized cloud environment with the required scalability,
                                            availability
                                            for hosting your websites and applications. The entire cloud
                                            infrastructure
                                            is managed for you, so you can get back to scaling your business.</p>
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-single">
                                <div class="accordion-header">
                                    <a href="#fourteen" data-bs-toggle="collapse" aria-expanded="false"
                                        class="collapsed">
                                        <h6 class="text-white mb-0">Can I upgrade from my shared hosting plan to cloud
                                            hosting?</h6>
                                    </a>
                                </div>
                                <div class="accordion-collapse collapse" id="fourteen"
                                    data-bs-parent="#cp_accordion" style="">
                                    <div class="accordion-body">
                                        <p>Absolutely yes! You can simply upgrade from your shared hosting plan to
                                            cloud
                                            server hosting. All you have to do is pay the difference amount, and our
                                            team will take care of the upgrades for you.
                                        </p>
                                        <p>Alternatively, if your website is currently hosted by another provider
                                            and
                                            you think that you need a powerful plan, you can anytime purchase and
                                            upgrade to a cloud hosting plan through our free migration service.
                                            Switch
                                            to us for a better and faster hosting experience!</p>
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-single">
                                <div class="accordion-header">
                                    <a href="#fifteen" data-bs-toggle="collapse" aria-expanded="false"
                                        class="collapsed">
                                        <h6 class="text-white mb-0">Do your cloud servers support Node.js?</h6>
                                    </a>
                                </div>
                                <div class="accordion-collapse collapse" id="fifteen"
                                    data-bs-parent="#cp_accordion" style="">
                                    <div class="accordion-body">
                                        <p>Yes! You can easily host your Node.js website or application on our cloud
                                            servers.</p>
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-single">
                                <div class="accordion-header">
                                    <a href="#sixteen" data-bs-toggle="collapse" aria-expanded="false"
                                        class="collapsed">
                                        <h6 class="text-white mb-0">Is there a money-back guarantee?</h6>
                                    </a>
                                </div>
                                <div class="accordion-collapse collapse" id="sixteen"
                                    data-bs-parent="#cp_accordion" style="">
                                    <div class="accordion-body">
                                        <p>Yes! We do offer a 30-day money-back guarantee with our cloud hosting
                                            plans.
                                            If we do not meet your expectations, you can ask for a refund within the
                                            first 30-days of your purchase.</p>
                                    </div>
                                </div>
                            </div>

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
    {{-- cloud hosting feq section end --}}
</main>


@include('web.vnet.footer')
@include('web.custom.custom-script')
@include('web.custom.custom-link')
@include('web.vnet.vnet-script')

<script>
    /*$(document).ready(function() {
        $('.subpage_explore').click(function() {
            var planId = $(this).data('plan-id');
            var featuresDiv = $('#features-' + planId);

            // Toggle visibility of the dropdown
            if (featuresDiv.css('display') === 'none') {
                featuresDiv.css({
                    'display': 'block',
                    'opacity': '1',
                    'transform': 'translateY(0)'
                });
            } else {
                featuresDiv.css({
                    'display': 'none',
                    'opacity': '0',
                    'transform': 'translateY(-10px)',
                });
            }
        });
    });*/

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

    //         // Copy link to clipboard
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
    // Copy link script End
</script>

<script>
    $(document).ready(function() {
        $('.vps_specification').hide();
        $('.vps_explore_more').click(function(e) {
            e.preventDefault();
            $(this).toggleClass('active');
            $(this).parent().parent().parent().siblings('.vps_specification').slideToggle();
        });
    });

    var section = $("li");

    function toggleAccordion() {
        section.removeClass("active");
        $(this).addClass("active");
    }
    section.on("click", toggleAccordion);

    $(document).ready(function() {
        $('.btnpurchase').click(function(e) {
            e.preventDefault();

            const selectedCountry = $("input[name='server_location']:checked").data('country');
            const planId = $(this).closest('.item').data('planid');
            const selectedPlanPriceId = $(this).closest('.item').find('.planPrice').data('pid');
            const support = false;
            const plan_type = $(this).closest('.item').data('plan_type');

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
        })
    })
</script>

<script>
    $(document).ready(function() {
        const currentDate = new Date();

        function getTotalHoursForMonths(monthOffset) {
            let totalDays = 0;

            for (let i = 0; i < monthOffset; i++) {
                const futureDate = new Date(currentDate.getFullYear(), currentDate.getMonth() + i + 1, 0);
                totalDays += futureDate.getDate();
            }

            return totalDays * 24;
        }

        function updateHourlyPrice(element, monthOffset) {
            const totalHours = getTotalHoursForMonths(monthOffset);
            const totalAmount = parseFloat($(element).data('amount'));
            const hourlyPrice = (totalAmount / totalHours).toFixed(2);
            $(element).closest('tr').find('.products_pricing_text.is-blue-bold').text('₹ ' + hourlyPrice +
                '/Hour');
        }

        // Initial load
        $('.products_pricing_text.billing_cyclce').each(function() {
            updateHourlyPrice($(this).find('.dropdown-item:first'), 1);
        });

        // Dropdown change event
        $('.dropdown-menu').on('click', '.dropdown-item', function() {
            const selectedItem = $(this);
            const billingText = selectedItem.data('billingtext');
            const monthOffset = parseInt(billingText, 10);
            updateHourlyPrice(selectedItem, monthOffset);
        });
    });
</script>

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
                    dropdownToggle.textContent = item.textContent; // Update button text with selected item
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
            const dropdownMenu = $(dropdown).find('.custom-dropdown-menu'); // Use jQuery for dropdown menu
            const items = dropdown.querySelectorAll('.custom-dropdown-item');

            dropdownToggle.addEventListener('click', function(event) {
                event.stopPropagation(); // Prevent event from bubbling up
                if (dropdown.classList.contains('open')) {
                    dropdownMenu.stop(true, true).slideUp(300); // jQuery slideUp with smooth transition
                    dropdown.classList.remove('open');
                } else {
                    dropdownMenu.stop(true, true).slideDown(300); // jQuery slideDown with smooth transition
                    dropdown.classList.add('open');
                }
            });

            document.addEventListener('click', function(e) {
                if (!dropdown.contains(e.target)) {
                    if (dropdown.classList.contains('open')) {
                        dropdownMenu.stop(true, true).slideUp(300); // Close dropdown smoothly if clicked outside
                        dropdown.classList.remove('open');
                    }
                }
            });

            items.forEach(function(item) {
                item.addEventListener('click', function() {
                    dropdownToggle.textContent = item.textContent; // Update button text with selected item
                    dropdownMenu.stop(true, true).slideUp(300); // Smoothly close the dropdown
                    dropdown.classList.remove('open');
                });
            });
        });
    });
</script>
