<?php

use App\Http\Controllers\StaticController;
use App\Models\VpsFeature;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Env;

$client_url = Env::get('CLIENT_URL');
$App_url = Env::get('APP_URL');
$features = StaticController::fetchAllContent(new VpsFeature(), 'FEATURE', $slug);
$supports = StaticController::fetchAllContent(new VpsFeature(), 'SUPPORT', $slug);
$includes = StaticController::fetchAllContent(new VpsFeature(), 'INCLUDE', $slug);
$anytimes = StaticController::fetchAllContent(new VpsFeature(), 'ANYTIME', $slug);
$about = StaticController::fetchAllContent(new VpsFeature(), 'ABOUT', $slug);
$OS = StaticController::fetchAllContent(new VpsFeature(), 'OS', $slug);
$add_ons = StaticController::fetchAllContent(new VpsFeature(), 'ADDONS', $slug);
$database = StaticController::fetchAllContent(new VpsFeature(), 'DATABASE', $slug);
$migration = StaticController::fetchAllContent(new VpsFeature(), 'MIGRATION', $slug);
$panel = StaticController::getcpanelList('PANEL', $slug);
$faqs = StaticController::fetchFaqs($slug);
$sliders = StaticController::fetchSliders('VPS', $slug);
$technicals = StaticController::getTechList('VPS', $slug);
$seoData = StaticController::fetchAllContent(new VpsFeature(), 'SEO', $slug);
$plans = StaticController::fetchplan($slug);
// dd($plans->data[0]);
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
{{-- changeable --}}
@include('web.custom.custom-link')

{{-- changeable --}}
@include('web.vnet.vnet-links')
@include('web.vnet.navbar')
{{-- main-area --}}
<style>
    .mainDescp p {
        text-align: center !important;
    }

    .decrease-btn,
    .increase-btn {
        height: 25px !important;
        padding: 0px 10px !important;
    }


    .quantity {
        width: 50px !important;
        height: 25px !important;
        padding: 0px 10px !important;
        margin: 0px 5px !important;
        text-align: center;

    }

    .pricing-web #dropdownMenuButton::after {
        background-image: url({{ asset('web/vnet/images/arrow-down-sign.png') }})
    }

    input[type='number'] {
        -moz-appearance: textfield;
    }

    /* Hide the spin buttons in Chrome, Safari, Edge, and Opera */
    input[type='number']::-webkit-outer-spin-button,
    input[type='number']::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }

    .storageChangediv .storage-dropdown,
    .storageChangediv .storage-dropdowns {
        width: auto;
        display: inline-block;
        margin-left: 10px;
        padding: 2px 5px;
        font-size: 14px;
    }

    .arrow-down {
        background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path fill="currentColor" stroke="none" d="M15.6 7.6L10 13.2 4.4 7.6a.8.8 0 111.2-1.2L10 11.8l4.4-4.4a.8.8 0 111.2 1.2z"/></svg>');
        background-repeat: no-repeat;
        background-position: right 8px center;
        background-size: 14px;
        padding-right: 24px;
    }

    div#plan-btn-filter-section {
        display: flex;
        justify-content: center;
        align-items: center;
    }

    button.plan-filter-btn {
        color: #03234d;
        border: 1px solid #03234d;
        background: transparent;
        padding: 10px 20px;
    }

    button.plan-filter-btn.active {
        background: #03234d;
        color: #fff;
        transition: 0.3s linear;
    }

    button.plan-filter-btn:hover {
        background: #03234d;
        color: #fff;
        transition: 0.3s linear;
    }

    /* Plan Table Style Start */
    td.extraspacecolumn {
        height: 20px;
        border: 1px solid white;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 1rem;
        /* border: 1px solid #03234d; */
        margin-top: 10px;
        margin-bottom: 10px;
    }


    table thead tr th {
        padding: 10px;
        border: 1px solid #03234d;
        /* border-width: thin; */
    }

    td.tblcol,
    td.ramth {
        padding: 10px;
        border: 1px solid #03234d;
        /* border-width: thin; */
    }

    tr.item {
        display: block;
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

    td#pricebtnmonthly {
        width: 270px;
    }

    /* Default styles (for all screen sizes) */
    div#secondPlan {
        display: none;
        /* Hidden by default */
    }

    section#finalPlan {
        display: block;
        /* Displayed by default */
    }

    tr:hover {
        background-color: #f1f1f1;
        transition: background-color 0.3s ease;
        cursor: pointer;
    }

    tr.extraspacerow:hover {
        background: transparent;
        cursor: default;
    }



    .extraspacerow td {
        height: 20px;
        /* Adjust the height for the spacing */
        border: none;
    }

    /* For screen sizes between 200px and 1280px */
    @media (min-width: 200px) and (max-width: 1280px) {
        div#secondPlan {
            display: block !important;
        }

        section#finalPlan {
            display: none;
        }
    }

    /* For screen sizes greater than 1280px */
    @media (min-width: 1281px) {
        div#secondPlan {
            display: none;
            /* Hide secondPlan */
        }

        section#finalPlan {
            display: block;
            /* Show finalPlan */
        }
    }

    /*  @media (min-width: 1281px) and (max-width: 1399px) {
        td.downloadpdfbtn {
            width: 160px;
        }

        a.finalbtnpurchase {
            padding-right: 23px !important;
            padding-left: 23px !important;
            width: 133px;
        }

        td#specificationth {
            width: 211px;
        }

        td.ramth {
            width: 69px;
        }

        td#coreth {
            width: 73px;
        }

        td#pricebtnmonthly {
            width: 229px;
        }

        td#specificationtd {
            width: 193px;
        }

        button.custom-dropdown-toggle.storage-dropdowns {
            padding-left: 5px;
            padding-right: 7px;
        }

        div.custom-dropdown-item {
            padding-left: 10px;
            padding-right: 0px;
        }

        button#dropdownMenuButton {
            width: 213px !important;
        }

        table#plandetailtbl {
            width: 1069px;
        }
    } */

    @media (min-width: 1281px) and (max-width: 1399px) {
        td.downloadpdfbtn {
            width: 160px;
        }

        a.finalbtnpurchase {
            padding-right: 23px !important;
            padding-left: 23px !important;
            width: 133px;
        }

        td#specificationth {
            width: 211px;
        }

        td.ramth {
            width: 69px;
        }

        td#coreth {
            width: 73px;
        }

        td#pricebtnmonthly {
            width: 229px;
        }

        td#specificationtd {
            width: 193px;
        }

        button.custom-dropdown-toggle.storage-dropdowns {
            padding-left: 5px;
            padding-right: 7px;
        }

        div.custom-dropdown-item {
            padding-left: 10px;
            padding-right: 0px;
        }

        button#dropdownMenuButton {
            width: 213px !important;
        }

        table#plandetailtbl {
            width: 1069px;
        }
    }

    div.storage-dropdown-wrapper {
        transition: 1s ease-in;
    }

    .core-item {
        margin-bottom: 5px;
        /* Adjust space as needed */
    }

    .custom-dropdown-menu::-webkit-scrollbar {
        width: 6px;
    }


    /* Loader For Plan Start */
    .loader-container {
        display: flex;
        gap: 30px;
        justify-content: center;
        align-items: center;
        margin: 70px;
    }

    .loader {
        width: 50px;
        height: 50px;
        position: relative;
    }

    .spinner {
        border: 5px solid rgba(0, 0, 0, 0.1);
        border-top: 5px solid #03234d;
        border-radius: 50%;
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        0% {
            transform: rotate(0deg);
        }

        100% {
            transform: rotate(360deg);
        }
    }

    /* Loader For Plan End */


    /*Custom Dropdown Design End*/
    /* Plan Table Design End */
</style>

<main class="mainbody-area vps_hosting">
    {{-- start-banner section --}}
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
                            <p class="animated top-title" data-animation-in="fadeInUp" data-delay-in="0.3"> Test</p>
                            <h2 class="animated title" data-animation-in="fadeInUp">Testtt</h2>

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
                        style="display:flex; justify-content:end;">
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

    {{-- About Product section start --}}
    <div class="makemoney">
        <div class="container">
            <div class="row align-items-center">
                @foreach ($about as $item)
                    <div class="col-lg-12 d-flex flex_wrap">
                        <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12p-5" data-aos="fade-right">
                            <img src="{{ asset('web/images/VPS/' . $item->pic) }}" alt="aboutvps">
                        </div>
                        <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12 p-5">
                            <h3 class="section-title" data-aos="fade-up"> {{ $item->title ?? '' }}<span>
                                    {{ $item->orange_title ?? '' }}</span></h3>
                            <p data-aos="fade-left"> {!! nl2br($item->desc ?? '') !!}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    {{-- About Product section end --}}

    @if ($plans)
        @php
            $plansArray = $plans->data; // Get the array of plans

            usort($plansArray, function ($a, $b) {
                // If 'core' is different, sort based on 'core'
                if ($a->core !== $b->core) {
                    return $a->core <=> $b->core; // Sort by core
                }

                // If 'core' is the same, fall back to sorting by 'sorting_order'
                if (is_null($a->sorting_order) && is_null($b->sorting_order)) {
                    return 0; // No change needed if both are null
                }
                if (is_null($a->sorting_order)) {
                    return 1; // Null values come after
                }
                if (is_null($b->sorting_order)) {
                    return -1; // Null values come after
                }

                return $a->sorting_order <=> $b->sorting_order; // Sort by sorting_order
            });
        @endphp

        @php
            $groupedPlans = [];
            foreach ($plansArray as $plan) {
                foreach ($plan->core as $core) {
                    if (!is_null($core->no_of_core)) {
                        $groupedPlans[$core->no_of_core][] = $plan;
                    }
                }
            }

            foreach ($groupedPlans as $coreValue => &$plans) {
                usort($plans, function ($a, $b) {
                    return $a->sorting_order <=> $b->sorting_order;
                });
            }
            unset($plans);
        @endphp

        <section class="ds-pricing ptb-120 ds-bg" id="finalPlan">
            <div class="container">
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
                                        <input type="radio" class="country_radio_btn" name="server_locations"
                                            id="sl{{ $i + 1 }}" <?php echo $sl->server_location_country == $sl->base_country ? 'checked' : ''; ?>
                                            data-country="{{ $sl->server_location_country ?? '' }}"
                                            data-per="{{ $sl->percentage ?? '' }}"
                                            data-grade="{{ $sl->upgrade_downgrade ?? '' }}" />
                                        <label for="sl{{ $i + 1 }}"
                                            style="background-image: url('{{ $sl->flag }}')"
                                            title="{{ $sl->server_location_country ?? '' }}"></label>
                                    </li>
                                @endforeach

                            </ul>
                        </div>
                        <div class="row">
                            <div class="col-lg-12 col-12" id="plan-btn-filter-section">
                                @if ($slug == 'linux-vps' || $slug == 'whm-cpanel-vps' || $slug == 'windows-vps')
                                    <button class="plan-filter-btn active mx-1"
                                        data-filter="unmanaged">Un-Managed</button>
                                    <button class="plan-filter-btn mx-1" data-filter="fullymanagd">Fully
                                        Managed</button>
                                @endif

                                @if ($slug == 'basic-vps' || $slug == 'un-managed-vps' || $slug == 'fully-managed-vps')
                                    <button class="plan-filter-btn active mx-1" data-filter="windows">Windows</button>
                                    <button class="plan-filter-btn mx-1" data-filter="linux">Linux</button>
                                @endif
                            </div>
                        </div>

                        <div class="loader-container" id="loader-container">
                            <div class="loader spinner"></div>
                        </div>
                        <table id="plandetailtbl" style="display: none;">
                            <thead>
                                <tr>
                                    <th class="products_pricing_text is-column-heading">Plan</th>
                                    <th class="products_pricing_text is-column-heading">Core</th>
                                    <th class="products_pricing_text is-column-heading">Ram</th>
                                    <th class="products_pricing_text is-column-heading">Storage</th>
                                    <th class="products_pricing_text is-column-heading" id="specificationth"> Specification</th>
                                    <th class="products_pricing_text is-column-heading">Billing Cycle</th>
                                    <th class="products_pricing_text is-column-heading">Purchase Now</th>
                                    <th class="products_pricing_text is-column-heading">Explore More</th>
                                </tr>
                            </thead>
                            <tbody>
                                {{-- @php
                                    // Initialize an array to hold the plans grouped by core values
                                    $groupedPlans = [];

                                    // Group plans by their core values
                                    foreach ($plansArray as $plan) {
                                        foreach ($plan->core as $core) {
                                            if (!is_null($core->no_of_core)) {
                                                $groupedPlans[$core->no_of_core][] = $plan;
                                            }
                                        }
                                    }
                                @endphp --}}

                                @php
                                    $groupedPlans = [];
                                    foreach ($plansArray as $plan) {
                                        foreach ($plan->core as $core) {
                                            if (!is_null($core->no_of_core)) {
                                                $groupedPlans[$core->no_of_core][] = $plan;
                                            }
                                        }
                                    }

                                    foreach ($groupedPlans as $coreValue => &$plans) {
                                        usort($plans, function ($a, $b) {
                                            return $a->sorting_order <=> $b->sorting_order;
                                        });
                                    }
                                    unset($plans);
                                @endphp


                                @foreach ($groupedPlans as $coreValue => $plans)
                                    @php
                                        $fullyManagedCount = 0;
                                        $unmanagedCount = 0;
                                    @endphp
                                    @foreach ($plans as $plan)
                                        @if ($plan->vps_plan_support_type == 'fullymanagd')
                                            @php
                                                $fullyManagedCount++;
                                            @endphp
                                        @endif
                                        @if ($plan->vps_plan_support_type == 'unmanaged')
                                            @php
                                                $unmanagedCount++;
                                            @endphp
                                        @endif
                                        @if ($slug == 'linux-vps' || $slug == 'whm-cpanel-vps' || $slug == 'windows-vps')
                                            <tr class="item" data-planid="{{ $plan->id }}"
                                                data-plan_type="{{ $plan->plan_type }}"
                                                data-support-type="{{ $plan->vps_plan_support_type !== null && $plan->vps_plan_support_type !== 'null' ? $plan->vps_plan_support_type : 'unmanaged' }}">
                                                <td data-label="Plan" id="plan" class="tblcol">
                                                    <a href="{{ url('/client/plan') }}/{{ $plan->id }}"
                                                        class="plantable-item w-100" data-animation-in="fadeInUp"
                                                        target="_blank">
                                                        {{ $plan->plan_name ?? '' }}
                                                    </a>
                                                </td>


                                                <td data-label="Core" id="coreth" class="tblcol">
                                                    @foreach ($plan->core as $core)
                                                        {{ $coreValue . ' Core' }}
                                                    @endforeach
                                                </td>




                                                <td data-label="Ram" class="ramth" class="tblcol">
                                                    @foreach ($plan->ram as $ram)
                                                        {{ $ram->ram_in_gb == null ? '' : $ram->ram_in_gb . ' GB' }}
                                                    @endforeach
                                                </td>


                                                {{-- Custom Storage Dropdown Design Start --}}
                                                <td data-label="Storage" class="tblcol">
                                                    @php
                                                        $storedata = [];
                                                        foreach ($plan->plan_storage as $store) {
                                                            $storedata = $store;
                                                            $minimum_storage = $store->minimum_storage;
                                                            $maximum_storage = $store->maximum_storage;
                                                            $multiple_into = $store->multiple_into;
                                                            $price_per_unit = $store->price_per_unit;
                                                        }

                                                        $storages = !empty($plan->storage_ssd)
                                                            ? $plan->storage_ssd
                                                            : $plan->plan_storage;

                                                        $isPlanStorageSelected = empty($plan->storage_ssd);
                                                        $defaultStorage = $isPlanStorageSelected
                                                            ? (isset($storedata->minimum_storage)
                                                                ? explode(',', $storedata->minimum_storage)[0] . ' GB'
                                                                : '0 GB')
                                                            : $storages[0]->storage_in_gb . ' GB' ?? '0 GB';
                                                    @endphp

                                                    @if ($plan->type == 'auto' || $plan->type == null)
                                                        <div class="custom-dropdown">
                                                            <!-- Hidden input for the selected storage -->
                                                            <input type="hidden" name="storage_ssd" id="storage_ssd" value="{{ $plan->selected_storage ?? '0 GB' }}">
                                                            <!-- Dropdown toggle button -->
                                                            <button class="custom-dropdown-toggle storage-dropdowns" id="ssd_storage">                                          
                                                                {{ $defaultStorage }}
                                                            </button>

                                                            <!-- Dropdown menu -->
                                                            <div class="custom-dropdown-menu">

                                                                @if (!empty($storedata))
                                                                    @foreach ($storages as $storage)
                                                                        @foreach (explode(',', $storage->minimum_storage) as $storage_value)
                                                                            <div class="custom-dropdown-item"
                                                                                data-value="{{ $storage_value }}"
                                                                                data-priceprunit="{{ $storage->price_per_unit ?? '' }}">
                                                                                {{ $storage_value }} GB
                                                                            </div>
                                                                        @endforeach
                                                                    @endforeach
                                                                @endif

                                                            </div>
                                                        </div>
                                                    @elseif ($plan->type == 'manual')
                                                        <div style="margin-left:14px; font-weight:bold;">
                                                            {{ $plan->selected_storage }} GB
                                                        </div>
                                                        <select class="storage-dropdowns" style="display: none;">
                                                            <option value="{{ $plan->selected_storage }}">
                                                                {{ $plan->selected_storage }} GB</option>
                                                        </select>
                                                    @endif

                                                    <!-- Hidden inputs for manual type and selected storage -->
                                                    <input type="hidden" name="planManualType" id="planManualType" class="planManualType" value="{{ $plan->type }}">
                                                    <input type="hidden" name="selected_storage" id="selected_storage" class="selected_storage" value="{{ $plan->selected_storage }}">
                                                </td>
                                                {{-- Custom Storage Dropdown Design End --}}


                                                <td data-label="Specification" class="tblcol"
                                                    style="text-align: start;">
                                                    @foreach ($plan->specifications as $specification)
                                                        <p class="mb-1" style="color: #6f7173;">
                                                            <span>{{ $specification->name ?? '' }}</span>
                                                        </p>
                                                    @endforeach
                                                </td>

                                                <td class="tblcol" data-label="Price (Billed Monthly)"
                                                    id="pricebtnmonthly">
                                                    @php
                                                        $base_billing_price = isset($plan->base_price[0])
                                                            ? $plan->base_price[0]->billing_amount
                                                            : 0;

                                                        $plan_storage = isset($plan->plan_storage[0])
                                                            ? $plan->plan_storage[0]->minimum_storage
                                                            : '';
                                                        $first_storage_option = $plan_storage
                                                            ? explode(',', $plan_storage)
                                                            : [];

                                                        $tteemmpp = isset($first_storage_option[0])
                                                            ? $first_storage_option[0]
                                                            : 0;

                                                        $price_per_unit = isset($plan->plan_storage[0])
                                                            ? $plan->plan_storage[0]->price_per_unit
                                                            : 0;
                                                        $base_storage_price = $price_per_unit * $tteemmpp;
                                                        $base_price_without_storage =
                                                            $base_billing_price - $base_storage_price;
                                                    @endphp


                                                    <input type="hidden" name="price_without_storage"
                                                        class="price_without_storage"
                                                        value="{{ $base_price_without_storage ?? 0 }}">
                                                    <center>
                                                        <div class="pricing-web">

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
                                                                            <input type="hidden"
                                                                                name="price_without_storage"
                                                                                class="price_without_storage"
                                                                                value="{{ $base_price_without_storage ?? 0 }}">
                                                                            <div class="price-middle-box">
                                                                                <div class="pricingbox">
                                                                                    <div class="plain">
                                                                                        <div class="dropdown"
                                                                                            id="planpriceselectbox">
                                                                                            {{-- {{ var_dump($plan->plan_pricing) }} --}}
                                                                                            <button
                                                                                                class="dropdown-toggle"
                                                                                                id="dropdownMenuButton"
                                                                                                data-toggle="dropdown"
                                                                                                aria-haspopup="true"
                                                                                                aria-expanded="false">

                                                                                                @foreach ($plan->plan_pricing as $key => $billingCycle)
                                                                                                    @if ($key == 0)
                                                                                                        <li class="dropdown-item"
                                                                                                            data-billingtext="{{ $billingCycle->Months ?? '' }}"
                                                                                                            data-amount="{{ $billingCycle->price ?? '' }}"
                                                                                                            data-base-price-amount="{{ $base_price_without_storage }}"
                                                                                                            data-plan_type="{{ $billingCycle->type }}"
                                                                                                            data-pr="{{ $billingCycle->prcentage ?? '' }}"
                                                                                                            data-billing_discount="{{ $billingCycle->billing_discount ?? '' }}"
                                                                                                            data-type="{{ $billingCycle->type }}">
                                                                                                            <span
                                                                                                                class="d-block">
                                                                                                                {{ $billingCycle->Months ?? '' }}
                                                                                                                at
                                                                                                            </span>
                                                                                                            <span
                                                                                                                class="d-block">
                                                                                                                {{ $billingCycle->price ?? '' }}
                                                                                                                ₹
                                                                                                            </span>
                                                                                                            <span> +
                                                                                                                GST</span>
                                                                                                        </li>
                                                                                                    @endif
                                                                                                @endforeach
                                                                                            </button>
                                                                                            <ul class="dropdown-menu"
                                                                                                style="left:0px; z-index:11;"
                                                                                                aria-labelledby="dropdownMenuButton"
                                                                                                id="billingCycleDropdown">
                                                                                                @foreach ($plan->plan_pricing as $billingCycle)
                                                                                                    <li class="dropdown-item subitems planPrice"
                                                                                                        data-pid="{{ $billingCycle->id ?? '' }}"
                                                                                                        data-billingtext="{{ $billingCycle->Months ?? '' }}"
                                                                                                        data-amount="{{ $billingCycle->price ?? '' }}"
                                                                                                        data-base-price-amount="{{ $base_price_without_storage }}"
                                                                                                        data-plan_type="{{ $billingCycle->type }}"
                                                                                                        data-pr="{{ $billingCycle->prcentage ?? '' }}"
                                                                                                        data-billing_discount="{{ $billingCycle->billing_discount ?? '' }}"
                                                                                                        data-type="{{ $billingCycle->type }}">
                                                                                                        <span
                                                                                                            class="d-block">
                                                                                                            {{ $billingCycle->Months ?? '' }}
                                                                                                            at
                                                                                                        </span>
                                                                                                        <span
                                                                                                            class="d-block">
                                                                                                            {{ $billingCycle->price ?? '' }}
                                                                                                            ₹
                                                                                                        </span>
                                                                                                        <span> +
                                                                                                            GST</span>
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




                                                <td class="tblcol" data-label="Purchase Now">
                                                    <a
                                                        class="template-btn rounded-pill btn-custom-primary finalbtnpurchase">Purchase
                                                        Now</a>
                                                </td>
                                                <td class="tblcol" data-label="Explore More"
                                                    class="downloadpdfbtn th-right">
                                                    <div
                                                        style="position: relative; display: inline-block; width: 100%; z-index: 1;">
                                                        <a href="javascript:void(0)" class="subpage_explore"
                                                            style="border: 1px solid black; padding:10px; margin-top:0px !important;"
                                                            data-plan-id="{{ $plan->id }}">
                                                            Explore More <i class="fa fa-angle-down"></i>
                                                        </a>
                                                    </div>

                                                    <div class="ptable-features ptable-description"
                                                        id="features-{{ $plan->id }}"
                                                        style="display: none; opacity: 0; transform: translateY(-10px); transition: all 0.3s ease; padding-left:0px; padding-right:0px; margin-bottom:0px; z-index:111;">
                                                        <div class="subpage-exp-content">
                                                            <div class="explore-more-sec"
                                                                style="position: absolute; width:100%;">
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
                                                                                    id="senMailBox"
                                                                                    style="background-color: #ffffff; top: 28px; text-align: start; padding-top:8px; padding-bottom:0px;">
                                                                                    <a
                                                                                        href="mailto:shwetaa@vmail.in.net?subject=Send Plan-{{ $plan->id }} Link&body={{ $App_url }}client/plan/{{ $plan->id }}">
                                                                                        <i class="fa fa-envelope"
                                                                                            aria-hidden="true"
                                                                                            style="color:#ffad03"></i>
                                                                                        Mail
                                                                                    </a>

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
                                        @endif
                                        @if ($slug == 'basic-vps' || $slug == 'un-managed-vps' || $slug == 'fully-managed-vps')
                                            <tr class="item" data-planid="{{ $plan->id }}"
                                                data-plan_type="{{ $plan->plan_type }}"
                                                data-support-type="{{ $plan->vps_plan_support_type !== null && $plan->vps_plan_support_type !== 'null' ? $plan->vps_plan_support_type : 'windows' }}">
                                                <td data-label="Plan" id="plan" class="tblcol">
                                                    <a href="{{ url('/client/plan') }}/{{ $plan->id }}"
                                                        class="plantable-item w-100" data-animation-in="fadeInUp"
                                                        target="_blank">
                                                        {{ $plan->plan_name ?? '' }}
                                                    </a>
                                                </td>


                                                <td data-label="Core" id="coreth" class="tblcol">
                                                    @foreach ($plan->core as $core)
                                                        {{ $coreValue . ' Core' }}
                                                    @endforeach
                                                </td>




                                                <td data-label="Ram" class="ramth" class="tblcol">
                                                    @foreach ($plan->ram as $ram)
                                                        {{ $ram->ram_in_gb == null ? '' : $ram->ram_in_gb . ' GB' }}
                                                    @endforeach
                                                </td>


                                                {{-- Custom Storage Dropdown Design Start --}}
                                                <td data-label="Storage" class="tblcol">
                                                    @php
                                                        $storedata = [];
                                                        foreach ($plan->plan_storage as $store) {
                                                            $storedata = $store;
                                                            $minimum_storage = $store->minimum_storage;
                                                            $maximum_storage = $store->maximum_storage;
                                                            $multiple_into = $store->multiple_into;
                                                            $price_per_unit = $store->price_per_unit;
                                                        }

                                                        $storages = !empty($plan->storage_ssd)
                                                            ? $plan->storage_ssd
                                                            : $plan->plan_storage;

                                                        $isPlanStorageSelected = empty($plan->storage_ssd);
                                                        $defaultStorage = $isPlanStorageSelected
                                                            ? (isset($storedata->minimum_storage)
                                                                ? explode(',', $storedata->minimum_storage)[0] . ' GB'
                                                                : '0 GB')
                                                            : $storages[0]->storage_in_gb . ' GB' ?? '0 GB';
                                                    @endphp

                                                    @if ($plan->type == 'auto' || $plan->type == null)
                                                        <div class="custom-dropdown">
                                                            <!-- Hidden input for the selected storage -->
                                                            <input type="hidden" name="storage_ssd" id="storage_ssd"
                                                                value="{{ $plan->selected_storage ?? '0 GB' }}">

                                                            <!-- Dropdown toggle button -->
                                                            <button class="custom-dropdown-toggle storage-dropdowns"
                                                                id="ssd_storage"
                                                                value="{{ preg_replace('/\D/', '', $defaultStorage) }}">
                                                                {{ $defaultStorage }}
                                                            </button>

                                                            <!-- Dropdown menu -->
                                                            <div class="custom-dropdown-menu">

                                                                @if (!empty($storedata))
                                                                    @foreach ($storages as $storage)
                                                                        @foreach (explode(',', $storage->minimum_storage) as $storage_value)
                                                                            <div class="custom-dropdown-item"
                                                                                data-value="{{ $storage_value }}"
                                                                                data-priceprunit="{{ $storage->price_per_unit ?? '' }}">
                                                                                {{ $storage_value }} GB
                                                                            </div>
                                                                        @endforeach
                                                                    @endforeach
                                                                @endif

                                                            </div>
                                                        </div>
                                                    @elseif ($plan->type == 'manual')
                                                        <div style="margin-left:14px; font-weight:bold;">
                                                            {{ $plan->selected_storage }} GB
                                                        </div>
                                                    @endif

                                                    <!-- Hidden inputs for manual type and selected storage -->
                                                    <input type="hidden" name="planManualType" id="planManualType"
                                                        class="planManualType" value="{{ $plan->type }}">
                                                    <input type="hidden" name="selected_storage"
                                                        id="selected_storage" class="selected_storage"
                                                        value="{{ $plan->selected_storage }}">
                                                </td>
                                                {{-- Custom Storage Dropdown Design End --}}


                                                <td data-label="Specification" class="tblcol"
                                                    style="text-align: start;">
                                                    @foreach ($plan->specifications as $specification)
                                                        <p class="mb-1" style="color: #6f7173;">
                                                            <span>{{ $specification->name ?? '' }}</span>
                                                        </p>
                                                    @endforeach
                                                </td>

                                                <td class="tblcol" data-label="Price (Billed Monthly)"
                                                    id="pricebtnmonthly">
                                                    @php
                                                        $base_billing_price = isset($plan->base_price[0])
                                                            ? $plan->base_price[0]->billing_amount
                                                            : 0;

                                                        $plan_storage = isset($plan->plan_storage[0])
                                                            ? $plan->plan_storage[0]->minimum_storage
                                                            : '';
                                                        $first_storage_option = $plan_storage
                                                            ? explode(',', $plan_storage)
                                                            : [];

                                                        $tteemmpp = isset($first_storage_option[0])
                                                            ? $first_storage_option[0]
                                                            : 0;

                                                        $price_per_unit = isset($plan->plan_storage[0])
                                                            ? $plan->plan_storage[0]->price_per_unit
                                                            : 0;
                                                        $base_storage_price = $price_per_unit * $tteemmpp;
                                                        $base_price_without_storage =
                                                            $base_billing_price - $base_storage_price;
                                                    @endphp

                                                    <input type="hidden" name="price_without_storage"
                                                        class="price_without_storage"
                                                        value="{{ $base_price_without_storage ?? 0 }}">
                                                    <center>
                                                        <div class="pricing-web">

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
                                                                            <input type="hidden"
                                                                                name="price_without_storage"
                                                                                class="price_without_storage"
                                                                                value="{{ $base_price_without_storage ?? 0 }}">
                                                                            <div class="price-middle-box">
                                                                                <div class="pricingbox">
                                                                                    <div class="plain">
                                                                                        <div class="dropdown"
                                                                                            id="planpriceselectbox">
                                                                                            <button
                                                                                                class="dropdown-toggle"
                                                                                                id="dropdownMenuButton"
                                                                                                data-toggle="dropdown"
                                                                                                aria-haspopup="true"
                                                                                                aria-expanded="false">
                                                                                                @foreach ($plan->plan_pricing as $key => $billingCycle)
                                                                                                    @if ($key == 0)
                                                                                                        <li class="dropdown-item"
                                                                                                            data-billingtext="{{ $billingCycle->Months ?? '' }}"
                                                                                                            data-amount="{{ $billingCycle->price ?? '' }}"
                                                                                                            data-base-price-amount="{{ $base_price_without_storage }}"
                                                                                                            data-plan_type="{{ $billingCycle->type }}"
                                                                                                            data-pr="{{ $billingCycle->prcentage ?? '' }}"
                                                                                                            data-billing_discount="{{ $billingCycle->billing_discount ?? '' }}"
                                                                                                            data-type="{{ $billingCycle->type }}">
                                                                                                            <span
                                                                                                                class="d-block">
                                                                                                                {{ $billingCycle->Months ?? '' }}
                                                                                                                at
                                                                                                            </span>
                                                                                                            <span
                                                                                                                class="d-block">
                                                                                                                {{ $billingCycle->price ?? '' }}
                                                                                                                ₹
                                                                                                            </span>
                                                                                                            <span> +
                                                                                                                GST</span>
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
                                                                                                        data-pid="{{ $billingCycle->id ?? '' }}"
                                                                                                        data-billingtext="{{ $billingCycle->Months ?? '' }}"
                                                                                                        data-amount="{{ $billingCycle->price ?? '' }}"
                                                                                                        data-base-price-amount="{{ $base_price_without_storage }}"
                                                                                                        data-plan_type="{{ $billingCycle->type }}"
                                                                                                        data-pr="{{ $billingCycle->prcentage ?? '' }}"
                                                                                                        data-billing_discount="{{ $billingCycle->billing_discount ?? '' }}"
                                                                                                        data-type="{{ $billingCycle->type }}">
                                                                                                        <span
                                                                                                            class="d-block">
                                                                                                            {{ $billingCycle->Months ?? '' }}
                                                                                                            at
                                                                                                        </span>
                                                                                                        <span
                                                                                                            class="d-block">
                                                                                                            {{ $billingCycle->price ?? '' }}
                                                                                                            ₹
                                                                                                        </span>
                                                                                                        <span> +
                                                                                                            GST</span>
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




                                                <td class="tblcol" data-label="Purchase Now">
                                                    <a
                                                        class="template-btn rounded-pill btn-custom-primary finalbtnpurchase">Purchase
                                                        Now</a>
                                                </td>
                                                <td class="tblcol" data-label="Explore More"
                                                    class="downloadpdfbtn th-right">
                                                    <div
                                                        style="position: relative; display: inline-block; width: 100%; z-index: 1;">
                                                        <a href="javascript:void(0)" class="subpage_explore"
                                                            style="border: 1px solid black; padding:10px; margin-top:0px !important;"
                                                            data-plan-id="{{ $plan->id }}">
                                                            Explore More <i class="fa fa-angle-down"></i>
                                                        </a>
                                                    </div>

                                                    <div class="ptable-features ptable-description"
                                                        id="features-{{ $plan->id }}"
                                                        style="display: none; opacity: 0; transform: translateY(-10px); transition: all 0.3s ease; padding-left:0px; padding-right:0px; margin-bottom:0px; z-index:111;">
                                                        <div class="subpage-exp-content">
                                                            <div class="explore-more-sec"
                                                                style="position: absolute; width:100%;">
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
                                                                                    id="senMailBox"
                                                                                    style="background-color: #ffffff; top: 28px; text-align: start; padding-top:8px; padding-bottom:0px;">
                                                                                    <a
                                                                                        href="mailto:shwetaa@vmail.in.net?subject=Send Plan-{{ $plan->id }} Link&body={{ $App_url }}client/plan/{{ $plan->id }}">
                                                                                        <i class="fa fa-envelope"
                                                                                            aria-hidden="true"
                                                                                            style="color:#ffad03"></i>
                                                                                        Mail
                                                                                    </a>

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
                                        @endif
                                    @endforeach
                                    <!-- Add a space after each group of plans -->

                                    @if (!$loop->last)
                                        <tr class="extraspacerow" data-core="{{ $coreValue }}">
                                            <td colspan="8" class="extraspacecolumn">
                                            </td>
                                            {{-- <td colspan="8" class="extraspacecolumn">
                                        </td> --}}
                                        </tr>
                                    @endif
                                @endforeach
                            </tbody>
                        </table>

                        {{-- @foreach ($plans->data as $key => $plan) --}}
                        @foreach ($plans as $key => $plan)
                            @if ($key == 0)
                                <div class="vps_plan">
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
    @endif


    {{-- Mobile Plan Section Start  --}}

    <div class="secondPlan" id="secondPlan" style="display: none;">
        @if ($plans)
            <section class="ds-pricing ptb-120 ds-bg">
                <div class="container">
                    <div class="row text-center">
                        <div class="col-12">
                            <h3 class="section-title" data-aos="fade-up"> {{ $single->price_title ?? '' }}<span>
                                    {{ $single->price_orange_title ?? '' }}</span></h3>
                            <p data-aos="fade-left"> {!! nl2br($single->price_desc ?? '') !!}</p>
                        </div>
                    </div>
                    <div class="webtext text-center mt-4 country_radio" data-aos="fade-up">
                        <p class="font20 primary-text font-weight-500 mb-2">Change Server Location</p>
                        <ul class="mb-4">
                            @foreach ($finalServerLocs as $i => $sl)
                                <li>
                                    <input type="radio" class="country_radio_btn" name="server_location"
                                        id="sl{{ $i + 1 }}" <?php echo $sl->server_location_country == $sl->base_country ? 'checked' : ''; ?>
                                        data-country="{{ $sl->server_location_country ?? '' }}" />
                                    <label for="sl{{ $i + 1 }}"
                                        style="background-image: url('{{ $sl->flag }}')"
                                        title="{{ $sl->server_location_country ?? '' }}"></label>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="row">
                        <div class="col-lg-12 col-12" id="plan-btn-filter-section">
                            @if ($slug == 'linux-vps' || $slug == 'whm-cpanel-vps' || $slug == 'windows-vps')
                                <button class="plan-filter-btn active mx-1"
                                    data-filter="unmanaged">Un-Managed</button>
                                <button class="plan-filter-btn mx-1" data-filter="fullymanagd">Fully
                                    Managed</button>
                            @endif

                            @if ($slug == 'basic-vps' || $slug == 'un-managed-vps' || $slug == 'fully-managed-vps')
                                <button class="plan-filter-btn active mx-1" data-filter="windows">Windows</button>
                                <button class="plan-filter-btn mx-1" data-filter="linux">Linux</button>
                            @endif
                        </div>
                    </div>

                    <div class="tab-price">
                        <div class="pricing-table">
                            <div class="row product-wrapper" style="width: 100%;">
                                {{-- @dd($plansArray); --}}
                                @php
                                    $groupedPlans = [];
                                    foreach ($plansArray as $plan) {
                                        foreach ($plan->core as $core) {
                                            if (!is_null($core->no_of_core)) {
                                                $groupedPlans[$core->no_of_core][] = $plan;
                                            }
                                        }
                                    }

                                    foreach ($groupedPlans as $coreValue => &$plans) {
                                        usort($plans, function ($a, $b) {
                                            return $a->sorting_order <=> $b->sorting_order;
                                        });
                                    }
                                    unset($plans);
                                @endphp
                                {{-- @dd($groupedPlans); --}}
                                {{-- @foreach ($plansArray as $key => $plan) --}}
                                @foreach ($groupedPlans as $coreValue => $plans)
                                    @foreach ($plans as $plan)
                                        @if ($slug == 'linux-vps' || $slug == 'whm-cpanel-vps' || $slug == 'windows-vps')
                                            <div class="col-xxl-3 col-xl-3 col-lg-4 col-md-6 col-sm-12 ds-pricing-main mb-4 pricing-web item"
                                                data-planid="{{ $plan->id }}"
                                                data-plan_type="{{ $plan->plan_type }}"
                                                data-support-type="{{ $plan->vps_plan_support_type !== null && $plan->vps_plan_support_type !== 'null' ? $plan->vps_plan_support_type : 'unmanaged' }}">
                                                <div class="product-line row-fluid tab-product-line">
                                                    <div class="package span3">
                                                        <div class="name">
                                                            <a href="{{ url('/client/plan') }}/{{ $plan->id }}"
                                                                class="plantable-item w-100"
                                                                data-animation-in="fadeInUp" target="_blank">
                                                                <h4 class="mb-0">{{ $plan->plan_name ?? '' }}</h4>
                                                            </a>
                                                        </div>
                                                        <div class="price">
                                                            <strong>
                                                                <div class="price-middle-box">
                                                                    <div class="pricingbox">
                                                                        <div class="plain">
                                                                            <div class="pricingbox">
                                                                                <div
                                                                                    class=" item-price-amount findServerLocs">
                                                                                    @foreach ($plan->serverlocation as $list)
                                                                                        <input type="hidden"
                                                                                            name="{{ $list->server_location_country ?? '' }}"
                                                                                            class="serverlocs {{ $plan->plan_name ?? '' }}"
                                                                                            data-value="{{ $list->final_amount ?? '' }}"
                                                                                            data-per="{{ $list->percentage ?? '' }}"
                                                                                            data-grade="{{ $list->upgrade_downgrade ?? '' }}">
                                                                                    @endforeach
                                                                                    @php
                                                                                        usort(
                                                                                            $plan->plan_pricing,
                                                                                            function ($a, $b) {
                                                                                                $monthsA = intval(
                                                                                                    explode(
                                                                                                        ' ',
                                                                                                        $a->Months,
                                                                                                    )[0],
                                                                                                );
                                                                                                $monthsB = intval(
                                                                                                    explode(
                                                                                                        ' ',
                                                                                                        $b->Months,
                                                                                                    )[0],
                                                                                                );
                                                                                                return $monthsA -
                                                                                                    $monthsB;
                                                                                            },
                                                                                        );
                                                                                    @endphp

                                                                                    @php
                                                                                        $base_billing_price = isset(
                                                                                            $plan->base_price[0],
                                                                                        )
                                                                                            ? $plan->base_price[0]
                                                                                                ->billing_amount
                                                                                            : 0;

                                                                                        $plan_storage = isset(
                                                                                            $plan->plan_storage[0],
                                                                                        )
                                                                                            ? $plan->plan_storage[0]
                                                                                                ->minimum_storage
                                                                                            : '';
                                                                                        $first_storage_option = $plan_storage
                                                                                            ? explode(
                                                                                                ',',
                                                                                                $plan_storage,
                                                                                            )
                                                                                            : [];

                                                                                        $tteemmpp = isset(
                                                                                            $first_storage_option[0],
                                                                                        )
                                                                                            ? $first_storage_option[0]
                                                                                            : 0;

                                                                                        $price_per_unit = isset(
                                                                                            $plan->plan_storage[0],
                                                                                        )
                                                                                            ? $plan->plan_storage[0]
                                                                                                ->price_per_unit
                                                                                            : 0;
                                                                                        $base_storage_price =
                                                                                            $price_per_unit * $tteemmpp;
                                                                                        $base_price_without_storage =
                                                                                            $base_billing_price -
                                                                                            $base_storage_price;
                                                                                    @endphp

                                                                                    <input type="hidden"
                                                                                        name="price_without_storage"
                                                                                        class="price_without_storage"
                                                                                        value="{{ $base_price_without_storage ?? 0 }}">
                                                                                    <div class="dropdown"
                                                                                        id="planpriceselectbox">
                                                                                        <button class="dropdown-toggle"
                                                                                            id="dropdownMenuButton"
                                                                                            data-toggle="dropdown"
                                                                                            aria-haspopup="true"
                                                                                            aria-expanded="false">
                                                                                            @foreach ($plan->plan_pricing as $key => $billingCycle)
                                                                                                @if ($key == 0)
                                                                                                    <input
                                                                                                        type="hidden"
                                                                                                        class="hiddenfield"
                                                                                                        value="{{ $billingCycle->price ?? '' }}">
                                                                                                    <li class="dropdown-item"
                                                                                                        data-billingtext="{{ $billingCycle->Months ?? '' }}"
                                                                                                        data-amount="{{ $billingCycle->price ?? '' }}"
                                                                                                        data-plan_type="{{ $billingCycle->type }}"
                                                                                                        data-pr="{{ $billingCycle->prcentage ?? '' }}"
                                                                                                        data-billing_discount="{{ $billingCycle->billing_discount ?? '' }}">
                                                                                                        <span
                                                                                                            class="d-block">
                                                                                                            {{ $billingCycle->Months ?? '' }}
                                                                                                            at
                                                                                                        </span>
                                                                                                        <span
                                                                                                            class="d-inline-block price_amount test"
                                                                                                            data-amount={{ $billingCycle->price ?? '' }}>
                                                                                                            {{ $billingCycle->price ?? '' }}
                                                                                                            ₹
                                                                                                        </span>
                                                                                                        <span> + GST
                                                                                                        </span>
                                                                                                    </li>
                                                                                                @endif
                                                                                            @endforeach
                                                                                        </button>
                                                                                        <ul class="dropdown-menu"
                                                                                            aria-labelledby="dropdownMenuButton">
                                                                                            @foreach ($plan->plan_pricing as $key => $billingCycle)
                                                                                                <li class="dropdown-item subitems planPrice"
                                                                                                    data-pid="{{ $billingCycle->id ?? '' }}"
                                                                                                    data-billingtext="{{ $billingCycle->Months ?? '' }}"
                                                                                                    data-amount="{{ $billingCycle->price ?? '' }}"
                                                                                                    data-plan_type="{{ $billingCycle->type }}"
                                                                                                    data-pr="{{ $billingCycle->prcentage ?? '' }}"
                                                                                                    data-billing_discount="{{ $billingCycle->billing_discount ?? '' }}">
                                                                                                    <span
                                                                                                        class="d-blo  ck">
                                                                                                        {{ $billingCycle->Months ?? '' }}
                                                                                                        at
                                                                                                    </span>
                                                                                                    <span
                                                                                                        class="d-inline-block price_amount test"
                                                                                                        data-amount={{ $billingCycle->price ?? '' }}>
                                                                                                        {{ round($billingCycle->price) ?? '' }}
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
                                                            </strong>
                                                        </div>
                                                        <div class="trial btnpurchase">
                                                            <span class="">purchase Now</span>
                                                        </div>
                                                        <div class="plan_data">
                                                            <ul class="basicFeaturTab">
                                                                <li>
                                                                    <i class="fa-solid fa-rocket"></i>
                                                                    @foreach ($plan->core as $core)
                                                                        <strong>Core</strong>
                                                                        {{ $core->no_of_core == null ? '' : $core->no_of_core . ' Core' }}
                                                                    @endforeach
                                                                </li>
                                                                <li>
                                                                    <i class="fa-solid fa-database"></i>
                                                                    @foreach ($plan->ram as $ram)
                                                                        <strong>RAM</strong>
                                                                        {{ $ram->ram_in_gb == null ? '' : $ram->ram_in_gb . ' GB' }}
                                                                    @endforeach
                                                                </li>
                                                                @php
                                                                    $storedata = [];
                                                                    foreach ($plan->plan_storage as $store) {
                                                                        $storedata = $store;
                                                                        $minimum_storage = $store->minimum_storage;
                                                                        $maximum_storage = $store->maximum_storage;
                                                                        $multiple_into = $store->multiple_into;
                                                                        $price_per_unit = $store->price_per_unit;
                                                                    }
                                                                @endphp
                                                                <li>
                                                                    @php
                                                                        $storages = !empty($plan->storage_ssd)
                                                                            ? $plan->storage_ssd
                                                                            : $plan->plan_storage;
                                                                        $isPlanStorageSelected = empty(
                                                                            $plan->storage_ssd
                                                                        );
                                                                    @endphp
                                                                    <i class="fa-solid fa-globe"></i>
                                                                    @foreach ($storages as $storage)
                                                                        <strong>Storage</strong>

                                                                        @if ($plan->type == 'auto' || $plan->type == null)
                                                                            @if (!empty($storedata))
                                                                                <div class="storageChangediv"
                                                                                    style="display: inline-block;">
                                                                                    <input type="hidden"
                                                                                        name="minimum_storage"
                                                                                        class="minimum_storage"
                                                                                        value="{{ $minimum_storage ?? '' }}">
                                                                                    <input type="hidden"
                                                                                        name="maximum_storage"
                                                                                        class="maximum_storage"
                                                                                        value="{{ $maximum_storage ?? '' }}">
                                                                                    <input type="hidden"
                                                                                        name="multiple_into"
                                                                                        class="multiple_into"
                                                                                        value="{{ $multiple_into ?? '' }}">
                                                                                    <input type="hidden"
                                                                                        name="price_per_unit"
                                                                                        class="price_per_unit"
                                                                                        value="{{ $price_per_unit ?? '' }}">
                                                                                    <select
                                                                                        class="form-control storage-dropdown arrow-down"
                                                                                        style="width: 75px; display: inline-block; height:30px; margin-left: 10px;">
                                                                                        @foreach (explode(',', $minimum_storage) as $storage_value)
                                                                                            <option
                                                                                                value="{{ $storage_value }}">
                                                                                                {{ $storage_value }}
                                                                                                GB
                                                                                            </option>
                                                                                        @endforeach
                                                                                    </select>
                                                                                </div>
                                                                            @endif
                                                                        @elseif ($plan->type == 'manual')
                                                                            <div style="display: inline-block;">
                                                                                {{ $plan->selected_storage }} GB
                                                                            </div>
                                                                        @endif
                                                                    @endforeach
                                                                    <input type="hidden" name="planManualType"
                                                                        id="planManualType" class="planManualType"
                                                                        value="{{ $plan->type }}">
                                                                    <input type="hidden" name="selected_storage"
                                                                        id="selected_storage" class="selected_storage"
                                                                        value="{{ $plan->selected_storage }}">
                                                                </li>
                                                                <hr>
                                                                <li>
                                                                    @foreach ($plan->specifications as $specification)
                                                                        <p class="mb-1" style="color: #6f7173;">
                                                                            <span class="me-2"><i
                                                                                    class="fa-solid fa-hand-point-right"></i></span>
                                                                            <span>{{ $specification->name ?? '' }}</span>
                                                                        </p>
                                                                    @endforeach
                                                                </li>
                                                                <hr>
                                                                <li>
                                                                    <div class="ptable-description">

                                                                        <a href="javascript:void(0)"
                                                                            class="subpage_explore"
                                                                            id="exploreMorebtn">
                                                                            Explore More <i
                                                                                class="fa fa-angle-down"></i>
                                                                        </a>
                                                                    </div>
                                                                </li>
                                                                <div class="ptable-features ptable-description">
                                                                    <div class="subpage-exp-content">
                                                                        <div class="explore-more-sec">
                                                                            <div class="explore-more-content mb-15"
                                                                                style="display: none;">
                                                                                <ul class="subpage_exp_mt">
                                                                                    <li
                                                                                        class="d-flex justify-content-between">


                                                                                        <span class="dropdown">
                                                                                            <a class="d-flex specification_name dropbtn"
                                                                                                style="color:black !important;"><img
                                                                                                    src="{{ asset('web/vnet/images/share.png') }}"
                                                                                                    alt="# ">Send
                                                                                                to</a>
                                                                                            <div class="dropdown-content"
                                                                                                style="background-color: #ffffff !important;top: 28px !important;text-align:left;">
                                                                                                <a
                                                                                                    href="mailto:shwetaa@vmail.in.net?subject=Send Plan-{{ $plan->id }} Link&body={{ $App_url }}client/plan/{{ $plan->id }}"><i
                                                                                                        class="fa fa-envelope"
                                                                                                        aria-hidden="true"style="color:#ffad03"></i>
                                                                                                    Mail</a>


                                                                                                <a href="javascript:void(0)"
                                                                                                    class="copy-link"
                                                                                                    onclick="copyToClipboard('{{ $App_url }}client/plan/{{ $plan->id }}')"
                                                                                                    data-link="{{ $App_url }}client/plan/{{ $plan->id }}"
                                                                                                    data-toggle="tooltip"
                                                                                                    data-placement="bottom"
                                                                                                    data-container="body"
                                                                                                    data-trigger="click"
                                                                                                    data-html="true"
                                                                                                    title="Copied">
                                                                                                    <i class="fa-solid fa-copy mr-2"
                                                                                                        style="color:#ffad03"></i>
                                                                                                    Copy Link
                                                                                                </a>
                                                                                            </div>


                                                                                        </span>
                                                                                    </li>
                                                                                    <li
                                                                                        class="d-flex justify-content-between">
                                                                                        <a href="{{ $client_url }}/wishlist/{{ $plan->id }}"
                                                                                            class="d-flex specification_name"><img
                                                                                                src="{{ asset('web/vnet/images/save-instagram.png') }}"
                                                                                                alt="# "> Save
                                                                                            for
                                                                                            Later</a>
                                                                                    </li>
                                                                                    <li
                                                                                        class="d-flex justify-content-between">
                                                                                        <a href="{{ route('download-plan', $plan->id) }}"
                                                                                            target="_blank"
                                                                                            class="d-flex specification_name"><img
                                                                                                src="{{ asset('web/vnet/images/download.png') }}"
                                                                                                alt="# ">
                                                                                            Download
                                                                                            PDF</a>
                                                                                    </li>
                                                                                </ul>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </ul>
                                                        </div>

                                                    </div>
                                                    <hr>
                                                </div>
                                            </div>
                                        @endif
                                        @if ($slug == 'basic-vps' || $slug == 'un-managed-vps' || $slug == 'fully-managed-vps')
                                            <div class="col-xxl-3 col-xl-3 col-lg-4 col-md-6 col-sm-12 ds-pricing-main mb-4 pricing-web item"
                                                data-planid="{{ $plan->id }}"
                                                data-plan_type="{{ $plan->plan_type }}"
                                                data-support-type="{{ $plan->vps_plan_support_type !== null && $plan->vps_plan_support_type !== 'null' ? $plan->vps_plan_support_type : 'windows' }}">
                                                <div class="product-line row-fluid tab-product-line">
                                                    <div class="package span3">
                                                        <div class="name">
                                                            <a href="{{ url('/client/plan') }}/{{ $plan->id }}"
                                                                class="plantable-item w-100"
                                                                data-animation-in="fadeInUp" target="_blank">
                                                                <h4 class="mb-0">{{ $plan->plan_name ?? '' }}</h4>
                                                            </a>
                                                        </div>
                                                        <div class="price">
                                                            <strong>
                                                                <div class="price-middle-box">
                                                                    <div class="pricingbox">
                                                                        <div class="plain">
                                                                            <div class="pricingbox">
                                                                                <div
                                                                                    class=" item-price-amount findServerLocs">
                                                                                    @foreach ($plan->serverlocation as $list)
                                                                                        <input type="hidden"
                                                                                            name="{{ $list->server_location_country ?? '' }}"
                                                                                            class="serverlocs {{ $plan->plan_name ?? '' }}"
                                                                                            data-value="{{ $list->final_amount ?? '' }}"
                                                                                            data-per="{{ $list->percentage ?? '' }}"
                                                                                            data-grade="{{ $list->upgrade_downgrade ?? '' }}">
                                                                                    @endforeach
                                                                                    @php
                                                                                        usort(
                                                                                            $plan->plan_pricing,
                                                                                            function ($a, $b) {
                                                                                                $monthsA = intval(
                                                                                                    explode(
                                                                                                        ' ',
                                                                                                        $a->Months,
                                                                                                    )[0],
                                                                                                );
                                                                                                $monthsB = intval(
                                                                                                    explode(
                                                                                                        ' ',
                                                                                                        $b->Months,
                                                                                                    )[0],
                                                                                                );
                                                                                                return $monthsA -
                                                                                                    $monthsB;
                                                                                            },
                                                                                        );
                                                                                    @endphp

                                                                                    @php
                                                                                        $base_billing_price = isset(
                                                                                            $plan->base_price[0],
                                                                                        )
                                                                                            ? $plan->base_price[0]
                                                                                                ->billing_amount
                                                                                            : 0;

                                                                                        $plan_storage = isset(
                                                                                            $plan->plan_storage[0],
                                                                                        )
                                                                                            ? $plan->plan_storage[0]
                                                                                                ->minimum_storage
                                                                                            : '';
                                                                                        $first_storage_option = $plan_storage
                                                                                            ? explode(
                                                                                                ',',
                                                                                                $plan_storage,
                                                                                            )
                                                                                            : [];

                                                                                        $tteemmpp = isset(
                                                                                            $first_storage_option[0],
                                                                                        )
                                                                                            ? $first_storage_option[0]
                                                                                            : 0;

                                                                                        $price_per_unit = isset(
                                                                                            $plan->plan_storage[0],
                                                                                        )
                                                                                            ? $plan->plan_storage[0]
                                                                                                ->price_per_unit
                                                                                            : 0;
                                                                                        $base_storage_price =
                                                                                            $price_per_unit * $tteemmpp;
                                                                                        $base_price_without_storage =
                                                                                            $base_billing_price -
                                                                                            $base_storage_price;
                                                                                    @endphp

                                                                                    <input type="hidden"
                                                                                        name="price_without_storage"
                                                                                        class="price_without_storage"
                                                                                        value="{{ $base_price_without_storage ?? 0 }}">
                                                                                    <div class="dropdown"
                                                                                        id="planpriceselectbox">
                                                                                        <button class="dropdown-toggle"
                                                                                            id="dropdownMenuButton"
                                                                                            data-toggle="dropdown"
                                                                                            aria-haspopup="true"
                                                                                            aria-expanded="false">
                                                                                            @foreach ($plan->plan_pricing as $key => $billingCycle)
                                                                                                @if ($key == 0)
                                                                                                    <input
                                                                                                        type="hidden"
                                                                                                        class="hiddenfield"
                                                                                                        value="{{ $billingCycle->price ?? '' }}">
                                                                                                    <li class="dropdown-item"
                                                                                                        data-billingtext="{{ $billingCycle->Months ?? '' }}"
                                                                                                        data-amount="{{ $billingCycle->price ?? '' }}"
                                                                                                        data-plan_type="{{ $billingCycle->type }}"
                                                                                                        data-pr="{{ $billingCycle->prcentage ?? '' }}"
                                                                                                        data-billing_discount="{{ $billingCycle->billing_discount ?? '' }}">
                                                                                                        <span
                                                                                                            class="d-block">
                                                                                                            {{ $billingCycle->Months ?? '' }}
                                                                                                            at
                                                                                                        </span>
                                                                                                        <span
                                                                                                            class="d-inline-block price_amount test"
                                                                                                            data-amount={{ $billingCycle->price ?? '' }}>
                                                                                                            {{ $billingCycle->price ?? '' }}
                                                                                                            ₹
                                                                                                        </span>
                                                                                                        <span> + GST
                                                                                                        </span>
                                                                                                    </li>
                                                                                                @endif
                                                                                            @endforeach
                                                                                        </button>
                                                                                        <ul class="dropdown-menu"
                                                                                            aria-labelledby="dropdownMenuButton">
                                                                                            @foreach ($plan->plan_pricing as $key => $billingCycle)
                                                                                                <li class="dropdown-item subitems planPrice"
                                                                                                    data-pid="{{ $billingCycle->id ?? '' }}"
                                                                                                    data-billingtext="{{ $billingCycle->Months ?? '' }}"
                                                                                                    data-amount="{{ $billingCycle->price ?? '' }}"
                                                                                                    data-plan_type="{{ $billingCycle->type }}"
                                                                                                    data-pr="{{ $billingCycle->prcentage ?? '' }}"
                                                                                                    data-billing_discount="{{ $billingCycle->billing_discount ?? '' }}">
                                                                                                    <span
                                                                                                        class="d-blo  ck">
                                                                                                        {{ $billingCycle->Months ?? '' }}
                                                                                                        at
                                                                                                    </span>
                                                                                                    <span
                                                                                                        class="d-inline-block price_amount test"
                                                                                                        data-amount={{ $billingCycle->price ?? '' }}>
                                                                                                        {{ round($billingCycle->price) ?? '' }}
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
                                                            </strong>
                                                        </div>
                                                        <div class="trial btnpurchase">
                                                            <span class="">purchase Now</span>
                                                        </div>
                                                        <div class="plan_data">
                                                            <ul class="basicFeaturTab">
                                                                <li>
                                                                    <i class="fa-solid fa-rocket"></i>
                                                                    @foreach ($plan->core as $core)
                                                                        <strong>Core</strong>
                                                                        {{ $core->no_of_core == null ? '' : $core->no_of_core . ' Core' }}
                                                                    @endforeach
                                                                </li>
                                                                <li>
                                                                    <i class="fa-solid fa-database"></i>
                                                                    @foreach ($plan->ram as $ram)
                                                                        <strong>RAM</strong>
                                                                        {{ $ram->ram_in_gb == null ? '' : $ram->ram_in_gb . ' GB' }}
                                                                    @endforeach
                                                                </li>
                                                                @php
                                                                    $storedata = [];
                                                                    foreach ($plan->plan_storage as $store) {
                                                                        $storedata = $store;
                                                                        $minimum_storage = $store->minimum_storage;
                                                                        $maximum_storage = $store->maximum_storage;
                                                                        $multiple_into = $store->multiple_into;
                                                                        $price_per_unit = $store->price_per_unit;
                                                                    }
                                                                @endphp
                                                                <li>
                                                                    @php
                                                                        $storages = !empty($plan->storage_ssd)
                                                                            ? $plan->storage_ssd
                                                                            : $plan->plan_storage;
                                                                        $isPlanStorageSelected = empty(
                                                                            $plan->storage_ssd
                                                                        );
                                                                    @endphp
                                                                    <i class="fa-solid fa-globe"></i>
                                                                    @foreach ($storages as $storage)
                                                                        <strong>Storage</strong>

                                                                        @if ($plan->type == 'auto' || $plan->type == null)
                                                                            @if (!empty($storedata))
                                                                                <div class="storageChangediv"
                                                                                    style="display: inline-block;">
                                                                                    <input type="hidden"
                                                                                        name="minimum_storage"
                                                                                        class="minimum_storage"
                                                                                        value="{{ $minimum_storage ?? '' }}">
                                                                                    <input type="hidden"
                                                                                        name="maximum_storage"
                                                                                        class="maximum_storage"
                                                                                        value="{{ $maximum_storage ?? '' }}">
                                                                                    <input type="hidden"
                                                                                        name="multiple_into"
                                                                                        class="multiple_into"
                                                                                        value="{{ $multiple_into ?? '' }}">
                                                                                    <input type="hidden"
                                                                                        name="price_per_unit"
                                                                                        class="price_per_unit"
                                                                                        value="{{ $price_per_unit ?? '' }}">
                                                                                    <select
                                                                                        class="form-control storage-dropdown arrow-down"
                                                                                        style="width: 75px; display: inline-block; height:30px; margin-left: 10px;">
                                                                                        @foreach (explode(',', $minimum_storage) as $storage_value)
                                                                                            <option
                                                                                                value="{{ $storage_value }}">
                                                                                                {{ $storage_value }}
                                                                                                GB
                                                                                            </option>
                                                                                        @endforeach
                                                                                    </select>
                                                                                </div>
                                                                            @endif
                                                                        @elseif ($plan->type == 'manual')
                                                                            <div style="display: inline-block;">
                                                                                {{ $plan->selected_storage }} GB
                                                                            </div>
                                                                        @endif
                                                                    @endforeach
                                                                    <input type="hidden" name="planManualType"
                                                                        id="planManualType" class="planManualType"
                                                                        value="{{ $plan->type }}">
                                                                    <input type="hidden" name="selected_storage"
                                                                        id="selected_storage" class="selected_storage"
                                                                        value="{{ $plan->selected_storage }}">
                                                                </li>
                                                                <hr>
                                                                <li>
                                                                    @foreach ($plan->specifications as $specification)
                                                                        <p class="mb-1" style="color: #6f7173;">
                                                                            <span class="me-2"><i
                                                                                    class="fa-solid fa-hand-point-right"></i></span>
                                                                            <span>{{ $specification->name ?? '' }}</span>
                                                                        </p>
                                                                    @endforeach
                                                                </li>
                                                                <hr>
                                                                <li>
                                                                    <div class="ptable-description">

                                                                        <a href="javascript:void(0)"
                                                                            class="subpage_explore"
                                                                            id="exploreMorebtn">
                                                                            Explore More <i
                                                                                class="fa fa-angle-down"></i>
                                                                        </a>
                                                                    </div>
                                                                </li>
                                                                <div class="ptable-features ptable-description">
                                                                    <div class="subpage-exp-content">
                                                                        <div class="explore-more-sec">
                                                                            <div class="explore-more-content mb-15"
                                                                                style="display: none;">
                                                                                <ul class="subpage_exp_mt">
                                                                                    <li
                                                                                        class="d-flex justify-content-between">


                                                                                        <span class="dropdown">
                                                                                            <a class="d-flex specification_name dropbtn"
                                                                                                style="color:black !important;"><img
                                                                                                    src="{{ asset('web/vnet/images/share.png') }}"
                                                                                                    alt="# ">Send
                                                                                                to</a>
                                                                                            <div class="dropdown-content"
                                                                                                style="background-color: #ffffff !important;top: 28px !important;text-align:left;">
                                                                                                <a
                                                                                                    href="mailto:shwetaa@vmail.in.net?subject=Send Plan-{{ $plan->id }} Link&body={{ $App_url }}client/plan/{{ $plan->id }}"><i
                                                                                                        class="fa fa-envelope"
                                                                                                        aria-hidden="true"style="color:#ffad03"></i>
                                                                                                    Mail</a>


                                                                                                <a href="javascript:void(0)"
                                                                                                    class="copy-link"
                                                                                                    onclick="copyToClipboard('{{ $App_url }}client/plan/{{ $plan->id }}')"
                                                                                                    data-link="{{ $App_url }}client/plan/{{ $plan->id }}"
                                                                                                    data-toggle="tooltip"
                                                                                                    data-placement="bottom"
                                                                                                    data-container="body"
                                                                                                    data-trigger="click"
                                                                                                    data-html="true"
                                                                                                    title="Copied">
                                                                                                    <i class="fa-solid fa-copy mr-2"
                                                                                                        style="color:#ffad03"></i>
                                                                                                    Copy Link
                                                                                                </a>
                                                                                            </div>


                                                                                        </span>
                                                                                    </li>
                                                                                    <li
                                                                                        class="d-flex justify-content-between">
                                                                                        <a href="{{ $client_url }}/wishlist/{{ $plan->id }}"
                                                                                            class="d-flex specification_name"><img
                                                                                                src="{{ asset('web/vnet/images/save-instagram.png') }}"
                                                                                                alt="# "> Save
                                                                                            for
                                                                                            Later</a>
                                                                                    </li>
                                                                                    <li
                                                                                        class="d-flex justify-content-between">
                                                                                        <a href="{{ route('download-plan', $plan->id) }}"
                                                                                            target="_blank"
                                                                                            class="d-flex specification_name"><img
                                                                                                src="{{ asset('web/vnet/images/download.png') }}"
                                                                                                alt="# ">
                                                                                            Download
                                                                                            PDF</a>
                                                                                    </li>
                                                                                </ul>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </ul>
                                                        </div>

                                                    </div>
                                                    <hr>
                                                </div>
                                            </div>
                                        @endif
                                    @endforeach
                                @endforeach
                            </div>
                        </div>

                        @foreach ($plans as $key => $plan)
                            @if ($key == 0)
                                <div class="vps_plan">
                                    <div class="compare">
                                        <a class="btn-custom-primary btn-yellow"
                                            href="{{ url('/client/plancomparison') }}?submenu_slug={{ $plan->submenu_slug }}"
                                            target="_blank">View Detailed Feature
                                        </a>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>
            </section>
        @endif
    </div>
    {{-- Mobile Plan Section End  --}}
    {{-- pricing-area-end --}}

    {{-- Features-area --}}
    <section id="Technical-Specification-4">
        <div class="container">
            <div class="row mainDescp" data-aos="fade-up">
                <h3 class="section-title text-center" data-aos="fade-up"> {{ $single->feature_title ?? '' }}<span>
                        {{ $single->feature_orange_title ?? '' }}</span></h3>
                <p class="text-center" data-aos="fade-left"> {!! nl2br($single->feature_desc ?? '') !!}</p>
            </div>
            <div>
                <div class="grid-x small-up-1 medium-up-2 large-up-2 grid-padding-x grid-padding-y">
                    @foreach ($features as $feature)
                        <div class="cell mt-25">
                            <div class="left-section-icon hide-for-small-only">
                                <div class="icon-wrapper">
                                    {!! nl2br($feature->icon ?? '') !!}
                                </div>
                            </div>
                            <div class="right-home-advantages">
                                <h3 class="alt-font font20 primary-text text-left font-weight-500">
                                    {{ $feature->title ?? '' }}</h3>
                                <hr>
                                <div class="dark-gray-text font15  text-justify">{{ $feature->desc ?? '' }}</div>
                            </div>

                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
    {{-- Features--area-end --}}

    {{-- Support-area --}}
    {{-- START SECTION SERVICES --}}
    <section id="exclusive-service" class="section-services">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-md-10 col-lg-8">
                    <div class="header-section">
                        <h3 class="section-title" data-aos="fade-up"> {{ $single->support_title ?? '' }}<span>
                                {{ $single->support_orange_title ?? '' }}</span></h3>
                        <p data-aos="fade-left"> {!! nl2br($single->support_desc ?? '') !!}</p>
                    </div>
                </div>
            </div>
            <div class="row boxes">
                @foreach ($supports as $support)
                    <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6 col-12">
                        <div class="box-a match-height-item">
                            {!! nl2br($support->icon ?? '') !!}
                            <h3>{{ $support->title ?? '' }}</h3>
                            <p>{!! nl2br($support->desc ?? '') !!}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- START SECTION OS --}}
    <section class="os-slider" id="os-slider-vps">
        <div class="os-div">
            <div class="container">
                <div class="row justify-content-center text-center">
                    <div class="col-md-10 col-lg-8">
                        <div class="header-section">
                            <h3 class="section-title mb-30" data-aos="fade-up"> {{ $single->os_title ?? '' }}<span>
                                    {{ $single->os_orange_title ?? '' }}</span></h3>
                            <p data-aos="fade-left"> {!! nl2br($single->os_desc ?? '') !!}</p>
                        </div>
                    </div>
                </div>
                <div class="row mt-5">
                    <div class="row os_slider">
                        @if ($OS)
                            @foreach ($OS as $slider)
                                <div class="col-md-6 col-lg-6 col-12">
                                    <div class="breadcrum">
                                        <ul>
                                            <li class="os_img"><img
                                                    src="{{ asset('web/images/VPS/' . $slider->pic) }}"
                                                    alt=""></li>
                                            <li>
                                                <h1 class="main-heading">{{ $slider->title ?? '' }}</h1>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            @endforeach
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- START PANEL SECTION --}}
    <section id="c_panel_section_vps">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-md-10 col-lg-8">
                    <div class="header-section">
                        <h3 class="section-title" data-aos="fade-up"> {{ $single->cpanel_title ?? '' }}<span>
                                {{ $single->cpanel_orange_title ?? '' }}</span></h3>
                        <p data-aos="fade-left"> {!! nl2br($single->cpanel_desc ?? '') !!}</p>
                    </div>
                </div>
            </div>
            <div class="standard-features-row">
                <div class="row pt-5 row_gap">
                    @foreach ($panel as $item)
                        <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12 col-12 tech_mb" data-aos="fade-up"
                            data-aos-duration="1000">
                            <div class="our_box shadow match-height-item mb-45">
                                <h5 class="text-center"> {{ $item->title ?? '' }} </h5>
                                @foreach ($item->panellist as $key => $data)
                                    <ul class="tecnical_ul_ml">
                                        <li> <i class="fa fa-dot-circle-o"></i><span>{{ $data->list ?? '' }}</span>
                                        </li>
                                    </ul>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            {{-- <div class="row">
                @foreach ($panel as $item)
                    <div class="col-md-12">
                        <ul class="item-list">
                            <li class="item">
                                <input type="radio" name="point" id="slide1">
                                <label for="slide1" class="label">
                                    <div class="d-flex">
                                        <span class="icon_cpanel_vps"> <img
                                                src="{{ asset('web/images/VPS/point.png') }}" alt=""></span>
                                        <h4 class="head">{{ $item->title ?? '' }}</h4>
                                        <span class="control"> </span>
                                    </div>
                                    @foreach ($item->panellist as $key => $data)
                                        <div class="slider">
                                            <span class="icon_cpanel_slider d-flex"> <img
                                                    src="{{ asset('web/images/VPS/arrow.png') }}" alt="">
                                                <h5> {{ $data->list ?? '' }}</h5>
                                            </span>
                                        </div>
                                    @endforeach
                                </label>
                            </li>
                        </ul>
                    </div>
                @endforeach
            </div> --}}
        </div>
    </section>

    {{-- DATABASE SECTION --}}
    <section class="database_service_vps">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-md-10 col-lg-8">
                    <div class="header-section">
                        <h3 class="section-title" data-aos="fade-up"> {{ $single->database_title ?? '' }}<span>
                                {{ $single->database_orange_title ?? '' }}</span></h3>
                        <p data-aos="fade-left"> {!! nl2br($single->database_desc ?? '') !!}</p>
                    </div>
                </div>
            </div>

            <div class="row text-center database mt-3">
                @foreach ($database as $data)
                    <div class="col-lg-4 col-md-6 ">
                        <div class="single_service_item_8 match-height-item">
                            <div class="service_img">
                                <img src="{{ asset('web/images/VPS/' . $data->pic) }}"alt="">
                            </div>
                            <h3>{{ $data->title ?? '' }}</h3>
                            <p>{!! nl2br($data->desc ?? '') !!}</p>

                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- MIGRATION --}}
    <section class="technical_specifications migrate-hosting bg-primary-gradient position-relative zindex-1">
        <div class="container">
            <div class="row justify-content-between align-items-center">
                @foreach ($migration as $data)
                    <div class="col-xl-5 col-lg-6 order-2 order-lg-1">
                        <div class="migrate-content">
                            @php
                                $lastWord = explode(' ', $data->title);
                                $mig_title = preg_replace('/\W\w+\s*(\W*)$/', '$1', $data->title);
                            @endphp
                            <h3 class="section-title" data-aos="fade-up"> {{ $data->title ?? '' }}<span>
                                    {{ $data->orange_title ?? '' }}</span></h3>
                            <p data-aos="fade-left"> {!! nl2br($data->desc ?? '') !!}</p>
                            <a href="{{ $data->link ?? '' }}"><button
                                    class="talk btn-custom-primary btn-yellow">Call
                                    us</button></a>
                        </div>
                    </div>
                    <div class="col-lg-5 order-1 order-lg-2">
                        <div class="migrate-feature-img ">
                            <img src="{{ asset('web/images/VPS/' . $data->pic) }}" class="rounded" alt="">
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- START ADDONS SECTION  --}}
    <section id="powerful_addons">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-md-10 col-lg-8">
                    <div class="header-section">
                        <h3 class="section-title" data-aos="fade-up"> {{ $single->addon_title ?? '' }}<span>
                                {{ $single->addon_orange_title ?? '' }}</span></h3>
                        <p data-aos="fade-left"> {!! nl2br($single->addon_desc ?? '') !!}</p>
                    </div>
                </div>
            </div>
            <div class="row">
                @foreach ($add_ons as $key => $support)
                    <div class="col-md-12">
                        <div class="match-height-item">
                            @if ($key % 2 == 0)
                                <div class="d-flex main_div flex_wrap">
                                    <div class="width_100 text-center">
                                        <img src="{{ asset('web/images/VPS/' . $support->pic) }}" class="rounded"
                                            alt=""></li>
                                    </div>
                                    <div class="width_100 title_and_description">
                                        <h3 class="title">{{ $support->title ?? '' }}</h3>
                                        <p class="description">{!! nl2br($support->desc ?? '') !!}</p>
                                    </div>
                                </div>
                            @else
                                <div class="d-flex main_div flex_wrap">
                                    <div class="width_100 title_and_description">
                                        <h3 class="title">{{ $support->title ?? '' }}</h3>
                                        <p class="description">{!! nl2br($support->desc ?? '') !!}</p>
                                    </div>
                                    <div class="width_100 text-center">
                                        <img src="{{ asset('web/images/VPS/' . $support->pic) }}" class="rounded"
                                            alt=""></li>
                                    </div>
                                </div>
                            @endif
                            <span class="circle-before"></span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 24x7-area-start --}}
    <section id="design supoport-main" class=" expert-support-area">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-xl-7 col-lg-7 col-md-12 col-sm-12 text-left order-2 order-lg-1">
                    <div class="stats-text">
                        <div class="home-text" data-aos="fade-right">
                            @php
                                if ($single !== null) {
                                    $lastWord = explode(' ', $single->support_title);
                                    $support_title = preg_replace('/\W\w+\s*(\W*)$/', '$1', $single->support_title);
                                } else {
                                    $lastWord = [];
                                    $support_title = '';
                                }
                            @endphp
                            <h3 class="section-title mt-3 mb-3 title-white support_24_h3">{{ $support_title ?? '' }}
                                <span> {{ $lastWord[count($lastWord) - 1] ?? '' }}</span>
                            </h3>
                            <p class="sub-heading mb-3 text-justify support_24_p">{!! nl2br($single->support_desc ?? '') !!}</p>
                            @foreach ($anytimes as $item)
                                <a href="{{ $item->link ?? '' }}"
                                    class="expert-support-btn mb-2 support-btn talk btn-custom-primary btn-yellow text-center">
                                    <span class="mr-8"><?php echo $item->icon; ?></span> {{ $item->title }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="col-xl-5 col-lg-5 col-md-12 col-sm-12 text-left align-self-end feature-img  order-1 order-lg-2"
                    data-aos="fade-left">
                    <img src="{{ asset('web/images/24-7-support.png') }}" class="img-fluid" alt="support">
                </div>
            </div>
        </div>
    </section>
    {{-- 24x7-area-end --}}

    {{-- FAQ start --}}
    <section class="sh-control-panel bg-cloud-faq position-relative overflow-hidden zindex-1">
        {{-- <img src="{{ asset('web/images/cpanel-building.png') }}" alt="building"
            class="position-absolute building-shape"> --}}
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-5">
                    <div class="sh-section-title text-center">
                        <h3 class="section-title">Frequently Asked<span> Questions</span></h3>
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
                                                <h6 class="text-white">{{ $faq->question ?? '' }}</h6>
                                            </a>
                                        </div>
                                        <div class="accordion-collapse collapse" id="one"
                                            data-bs-parent="#cp_accordion" style="">
                                            <div class="accordion-body">
                                                <p><?php echo $faq->answer ?? ''; ?></p>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                @if ($key == 1)
                                    <div class="accordion-single">
                                        <div class="accordion-header">
                                            <a href="#two" data-bs-toggle="collapse" aria-expanded="false"
                                                class="collapsed">
                                                <h6 class="text-white">{{ $faq->question ?? '' }}</h6>
                                            </a>
                                        </div>
                                        <div class="accordion-collapse collapse" id="two"
                                            data-bs-parent="#cp_accordion" style="">
                                            <div class="accordion-body">
                                                <p><?php echo $faq->answer ?? ''; ?></p>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                @if ($key == 2)
                                    <div class="accordion-single">
                                        <div class="accordion-header">
                                            <a href="#three" data-bs-toggle="collapse" aria-expanded="false"
                                                class="collapsed">
                                                <h6 class="text-white">{{ $faq->question ?? '' }}</h6>
                                            </a>
                                        </div>
                                        <div class="accordion-collapse collapse" id="three"
                                            data-bs-parent="#cp_accordion" style="">
                                            <div class="accordion-body">
                                                <p><?php echo $faq->answer ?? ''; ?></p>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                @if ($key == 3)
                                    <div class="accordion-single">
                                        <div class="accordion-header">
                                            <a href="#four" data-bs-toggle="collapse" aria-expanded="false"
                                                class="collapsed">
                                                <h6 class="text-white">{{ $faq->question ?? '' }}</h6>
                                            </a>
                                        </div>
                                        <div class="accordion-collapse collapse" id="four"
                                            data-bs-parent="#cp_accordion" style="">
                                            <div class="accordion-body">
                                                <p><?php echo $faq->answer ?? ''; ?></p>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                    <div class="sh-cp-left position-relative zindex-1 mb-5 mb-lg-0">
                        <div class="accordion cp-accordion" id="cp_accordion1">
                            @forelse ($faqs as $key => $faq)
                                @if ($key == 5)
                                    <div class="accordion-single">
                                        <div class="accordion-header">
                                            <a href="#five" data-bs-toggle="collapse" aria-expanded="false"
                                                class="collapsed">
                                                <h6 class="text-white">{{ $faq->question ?? '' }}</h6>
                                            </a>
                                        </div>
                                        <div class="accordion-collapse collapse" id="five"
                                            data-bs-parent="#cp_accordion1" style="">
                                            <div class="accordion-body">
                                                <p><?php echo $faq->answer ?? ''; ?></p>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                @if ($key == 6)
                                    <div class="accordion-single">
                                        <div class="accordion-header">
                                            <a href="#six" data-bs-toggle="collapse" aria-expanded="false"
                                                class="collapsed">
                                                <h6 class="text-white">{{ $faq->question ?? '' }}</h6>
                                            </a>
                                        </div>
                                        <div class="accordion-collapse collapse" id="six"
                                            data-bs-parent="#cp_accordion1" style="">
                                            <div class="accordion-body">
                                                <p><?php echo $faq->answer ?? ''; ?></p>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                @if ($key == 7)
                                    <div class="accordion-single">
                                        <div class="accordion-header">
                                            <a href="#seven" data-bs-toggle="collapse" aria-expanded="false"
                                                class="collapsed">
                                                <h6 class="text-white">{{ $faq->question ?? '' }}</h6>
                                            </a>
                                        </div>
                                        <div class="accordion-collapse collapse" id="seven"
                                            data-bs-parent="#cp_accordion1" style="">
                                            <div class="accordion-body">
                                                <p><?php echo $faq->answer ?? ''; ?></p>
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
    {{-- Faq stop --}}
</main>
{{-- Support-area-end --}}
@include('web.vnet.footer')
{{-- changeable --}}
@include('web.custom.custom-script')
@include('web.custom.custom-link')
{{-- changeable ends --}}
@include('web.vnet.vnet-script')
{{-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script> --}}
<script>
    /*For total*/
    $(document).ready(function() {
        function updateStorageDisplay(element) {
            var quantity = $(element).parents('.pricing-web').find('.basicFeaturTab').find('.storageChangediv')
                .find(".storage-dropdown").val();
            var displayElement = $(element).parents('.pricing-web').find('.storage-display');
            displayElement.text(quantity + ' GB');
        }

        function getPricePerUnit(element) {
            return parseInt($(element).parent(".storageChangediv").find('.price_per_unit').val());
        }

        const processedDataIds = new Set();
        const uniqueValues = {};

        // Mobile Plan Update Billing Amounts
        function updateBillingAmounts(element, old_price, new_price) {
            var firstCurrentAmount = null;
            $(element).parents('.pricing-web').find('.pricingbox .price_amount').each(function(index) {
                let baseprice_without_storage = $(element).parents('.pricing-web').find(
                    '.price_without_storage').val();
                console.log(baseprice_without_storage);
                var $priceAmount = $(this);
                let baseprice = $priceAmount.data('amount');
                let new_final_total = parseInt(baseprice_without_storage) + parseInt(new_price);

                var discountPr = parseInt($priceAmount.attr('data-discount')) || 0;

                var $strikethroughPrice = $priceAmount.closest('.price-middle-box').find(
                    '.orignalstrikethroughprice[data-id="' + index + '"]');
                var $dropdownItems = $priceAmount.closest('.pricing-web').find(
                    '.dropdown-menu .dropdown-item').add($priceAmount.closest('.pricing-web').find(
                    '.dropdown-toggle li.dropdown-item'));

                var $dropdownItem = $dropdownItems.eq(index);
                var discountPredsrea = parseInt($dropdownItem.attr('data-pr')) || 0;
                var months = parseInt($dropdownItem.attr('data-billingtext')) || 0;
                var planType = $dropdownItem.attr('data-plan_type');

                let monthlyTotal = new_final_total * months;
                let typePr, finalAmount;
                // console.log(baseprice_without_storage);
                if (planType === 'upgrade') {
                    typePr = (monthlyTotal * discountPredsrea) / 100;
                    finalAmount = monthlyTotal + typePr;

                } else if (planType === 'downgrade') {
                    typePr = (monthlyTotal * discountPredsrea) / 100;
                    finalAmount = monthlyTotal - typePr;

                } else if (planType === 'none') {
                    finalAmount = monthlyTotal;
                }

                if (discountPr > 0) {
                    $strikethroughPrice.text('₹' + finalAmount);
                    var discountAmount = (finalAmount * discountPr) / 100;
                    finalAmount -= discountAmount;

                }
                var roundedNewAmount = Math.round(finalAmount);

                $priceAmount.text('₹' + roundedNewAmount);
                $priceAmount.attr('data-amount', roundedNewAmount);

                if (months !== 1) {
                    $j = 0
                    var $vpsMonthsDisplay = $(element).parents('.pricing-web').find(
                        '.vpsmonthsdisplay[data-id="' + index + '"]');
                    var $vpsMonthsDisplays = $(element).parents('.pricing-web').find(
                        '.vpsmonthsdisplay[data-id="' + $j + '"]');
                    if ($vpsMonthsDisplay.length || $vpsMonthsDisplays.length) {
                        $vpsMonthsDisplay.data('amount', roundedNewAmount);
                        $vpsMonthsDisplay.attr('data-amount', roundedNewAmount);
                        $vpsMonthsDisplays.attr('data-amount', roundedNewAmount);
                        var monthlyDisplayValue = (roundedNewAmount / months).toFixed(2);
                        $vpsMonthsDisplay.text(`Per Month @ ₹${parseInt(monthlyDisplayValue)}`);
                        $vpsMonthsDisplays.text(`Per Month @ ₹${parseInt(monthlyDisplayValue)}`);
                    }
                }
            });
        }

        // Desktop Plan Update Billing Amount
        function finalupdateBillingAmounts(element, old_price, new_price) {
            var $pricingWeb = $(element).closest('tr').find('.pricing-web');
            var baseprice_without_storage = parseInt($pricingWeb.find('.price_without_storage').val());

            $($pricingWeb).find('.pricingbox .price_amount').each(function(index) {
                var $priceAmount = $(this);
                let baseprice = parseInt($priceAmount.closest('li').data('base-price-amount'));
                if (isNaN(baseprice)) {
                    baseprice = 0;
                }
                const selectedRadio = $('input[name="server_locations"]:checked');
                const percentage = parseInt(selectedRadio.data('per')) || 0;
                const grade = selectedRadio.data('grade') || 'none';

                let new_final_total = baseprice_without_storage + new_price;

                let serverPr;
                if (grade === 'upgrade') {
                    serverPr = (new_final_total * percentage) / 100;
                    new_final_total = new_final_total + serverPr;
                } else if (grade === 'downgrade') {
                    serverPr = (new_final_total * percentage) / 100;
                    new_final_total = new_final_total - serverPr;
                } else {
                    new_final_total = new_final_total;
                }

                var discountPr = parseInt($priceAmount.attr('data-discount')) || 0;
                var $strikethroughPrice = $priceAmount.closest('.price-middle-box').find(
                    '.orignalstrikethroughprice[data-id="' + index + '"]');

                var $dropdownItems = $pricingWeb.find('.dropdown-menu .dropdown-item').add($pricingWeb
                    .find('.dropdown-toggle li.dropdown-item'));
                var $dropdownItem = $dropdownItems.eq(index);

                var discountPredsrea = parseInt($dropdownItem.attr('data-pr')) || 0;
                var months = parseInt($dropdownItem.attr('data-billingtext')) || 0;
                var planType = $dropdownItem.attr('data-plan_type');

                let monthlyTotal = new_final_total * months;
                let typePr, finalAmount;

                if (planType === 'upgrade') {
                    typePr = (monthlyTotal * discountPredsrea) / 100;
                    finalAmount = monthlyTotal + typePr;
                } else if (planType === 'downgrade') {
                    typePr = (monthlyTotal * discountPredsrea) / 100;
                    finalAmount = monthlyTotal - typePr;
                } else if (planType === 'none') {
                    finalAmount = monthlyTotal;
                }

                if (discountPr > 0) {
                    $strikethroughPrice.text('₹' + finalAmount);
                    var discountAmount = (finalAmount * discountPr) / 100;
                    finalAmount -= discountAmount;
                }

                var roundedNewAmount = Math.round(finalAmount);
                $priceAmount.text('₹' + roundedNewAmount);
                $priceAmount.attr('data-amount', roundedNewAmount);


                if (months !== 1) {
                    var $vpsMonthsDisplay = $pricingWeb.find('.vpsmonthsdisplay[data-id="' + index +
                        '"]');
                    if ($vpsMonthsDisplay.length) {
                        $vpsMonthsDisplay.data('amount', roundedNewAmount);
                        $vpsMonthsDisplay.attr('data-amount', roundedNewAmount);
                        var monthlyDisplayValue = (roundedNewAmount / months).toFixed(2);
                        $vpsMonthsDisplay.text(`Per Month @ ₹${parseInt(monthlyDisplayValue)}`);
                    }
                }
            });
        }


        // Mobile Plan Storage Dropdown
        $('.storage-dropdown').change(function() {
            var $dropdown = $(this);
            var newQuantity = parseInt($dropdown.val(), 10);
            var currentIndex = $dropdown.prop('selectedIndex');
            var previousIndex = $dropdown.data('previousIndex') || 0;
            var previousValue = $dropdown.find('option').eq(previousIndex).val();
            // Update the previous value to the new value
            $dropdown.data('previousIndex',
                currentIndex); // Store the current index as the new previous index

            var pricePerUnit = getPricePerUnit(this);
            // console.log('pricePerUnit', pricePerUnit);

            var old_price = previousValue * pricePerUnit;
            var new_price = newQuantity * pricePerUnit;


            updateStorageDisplay(this);
            updateBillingAmounts(this, old_price, new_price);
        });

        // Desktop Plan Storage Dropdown
        // $('.storage-dropdowns').change(function() {
        //     var $dropdown = $(this);
        //     var newQuantity = parseInt($dropdown.val(), 10);
        //     var currentIndex = $dropdown.prop('selectedIndex');
        //     var previousIndex = $dropdown.data('previousIndex') || 0;
        //     var previousValue = $dropdown.find('option').eq(previousIndex).val();
        //     // Update the previous value to the new value
        //     $dropdown.data('previousIndex',
        //         currentIndex); // Store the current index as the new previous index

        //     var pricePerUnit = getPricePerUnit(this);
        //     // console.log('pricePerUnit', pricePerUnit);

        //     var old_price = previousValue * pricePerUnit;
        //     var new_price = newQuantity * pricePerUnit;


        //     updateStorageDisplay(this);
        //     finalupdateBillingAmounts(this, old_price, new_price);
        // });



        $('.custom-dropdown-toggle').on('click', function() {
            $(this).siblings('.custom-dropdown-menu').toggle();
        });

        $('.custom-dropdown-item').on('click', function() {
            var $item = $(this);
            var $dropdown = $item.closest('.custom-dropdown');
            var $toggle = $dropdown.find('.custom-dropdown-toggle');

            var selectedValue = $item.data('value');
            var pricePerUnit = $item.data('priceprunit') || 0;

            $toggle.text(selectedValue + ' GB');

            $('#storage_ssd').val(selectedValue);

            var previousValue = parseInt($dropdown.data('previousValue') || 0, 10);
            var oldPrice = previousValue * pricePerUnit;
            var newPrice = parseInt(selectedValue, 10) * pricePerUnit;

            $dropdown.data('previousValue', selectedValue);

            updateStorageDisplay(selectedValue, pricePerUnit);
            finalupdateBillingAmounts($item, oldPrice, newPrice);

            $dropdown.find('.custom-dropdown-menu').hide();
        });

        $(document).on('click', function(e) {
            if (!$(e.target).closest('.custom-dropdown').length) {
                $('.custom-dropdown-menu').hide();
            }
        });
    });



    $(document).ready(function() {
        $('.subpage_explore').on('click', function() {
            const icon = this.querySelector('i');
            if (icon.classList.contains('fa-angle-down')) {
                icon.classList.remove('fa-angle-down');
                icon.classList.add('fa-angle-up');
            } else {
                icon.classList.remove('fa-angle-up');
                icon.classList.add('fa-angle-down');
            }
        });
    });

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
        // Mobile Plan purchase button
        $('.btnpurchase').click(function() {

            const card = $(this).closest('.item');
            const selectedCountry = $("input[name='server_location']:checked").data('country');
            console.log('selectedCountry', selectedCountry);
            const planId = $(this).closest('.item').data('planid');
            const selectedPlanPriceId = $(this).closest('.item').find('.planPrice').data('pid');
            const support = false;
            const plan_type = $(this).closest('.item').data('plan_type');
            // var selectplanPrice = $('#planpriceselectbox');
            const selectplanPrice = card.find('#planpriceselectbox');
            const selectedStorage = $(this).closest('.item').find('.storage-dropdown').val();
            const planManualType = $(this).closest('.item').find('.planManualType').val();
            const selected_storage = $(this).closest('.item').find('.selected_storage').val();

            // Get the selected value (numeric part) from the dropdown
            var storagedropdownvalue = $(this).closest('.item').find('.storage-dropdown').val();

            // Get the full selected value with "GB"
            // var storagedropdownvalue = $('.storage-dropdown option:selected').text();
            // console.log(storagedropdownvalue);


            function setCookie(name, value, days) {
                var expires = "";
                if (days) {
                    var date = new Date();
                    date.setTime(date.getTime() + (days * 24 * 60 * 60 * 1000));
                    expires = "; expires=" + date.toUTCString();
                }
                document.cookie = name + "=" + (value || "") + expires + "; path=/";
            }
            setCookie('selectedCountry', selectedCountry, 7);
            // console.log(selectedStorage);
            var planPrice = [];
            // selectplanPrice.find('.planPrice').each(function(){
            //     planPrice.push($(this).val());
            // });
            selectplanPrice.find('.planPrice').each(function() {
                var priceAmount = $(this).find('.price_amount').text();
                planPrice.push(priceAmount);
            });
            console.log(planPrice);
            // $.ajax({
            //     url: `{{ route('saveSessionValue') }}`,
            //     method: 'POST',
            //     data: {
            //         _token: `{{ csrf_token() }}`,
            //         selectedCountry: selectedCountry,
            //         planId: planId,
            //         selectedPlanPriceId: selectedPlanPriceId,
            //         support: support,
            //         storeage: selectedStorage,
            //         plan_type: plan_type,
            //         planPrice: JSON.stringify(planPrice),
            //         planManualType: planManualType,
            //         selected_storage: selected_storage,
            //         storagedropdownvalue: storagedropdownvalue,
            //     },
            //     success: function(response) {
            //         let lastInsertedId = response.lastInsertedId;
            //         window.location.href = "{{ $client_url }}/checkout?cartid=" +
            //             lastInsertedId + "&is_login=no";
            //     },
            //     error: function(err) {
            //         console.log("err=", err.responseText);
            //     }
            // });
        })
    })
    jQuery('.subpage_explore').click(function(e) {
        e.preventDefault();
        var $exploreContent = jQuery(this).closest('.ds-pricing-main').find('.explore-more-content');
        $exploreContent.slideToggle('slow');
        jQuery(this).each(function() {
            var $button = jQuery(this);
            // $button.text($button.text() == 'Explore Less' ? 'Explore More' : 'Explore Less');
        });
    });

    // Desktop Plan
    $('.finalbtnpurchase').click(function() {
        const card = $(this).closest('.item');
        const selectedCountry = $("input[name='server_locations']:checked").data('country');
        const planId = $(this).closest('.item').data('planid');
        const selectedPlanPriceId = $(this).closest('.item').find('.planPrice').data('pid');
        const support = false;
        const plan_type = $(this).closest('.item').data('plan_type');
        const selectplanPrice = card.find('#planpriceselectbox');
        const selectedStorage = $(this).closest('.item').find('.storage-dropdowns').val();
        const planManualType = $(this).closest('.item').find('.planManualType').val();

        // const selected_storage = $(this).closest('.item').find('.selected_storage').val();
        const selected_storage = $(this).closest('.item').find('.storage-dropdowns').text();
        const numericValue = selected_storage.match(/\d+/)[0];
        // console.log(numericValue);

        function setCookie(name, value, days) {
            var expires = "";
            if (days) {
                var date = new Date();
                date.setTime(date.getTime() + (days * 24 * 60 * 60 * 1000));
                expires = "; expires=" + date.toUTCString();
            }
            document.cookie = name + "=" + (value || "") + expires + "; path=/";
        }
        setCookie('selectedCountry', selectedCountry, 7);

        var planPrice = [];
        selectplanPrice.find('.planPrice').each(function() {
            var priceAmount = $(this).find('.price_amount').text();
            planPrice.push(priceAmount);
        });
        planPrice.sort(function(a, b) {
            var priceA = parseInt(a.replace('₹', '').trim(), 10);
            var priceB = parseInt(b.replace('₹', '').trim(), 10);
            return priceA - priceB;
        });

        $.ajax({
            url: `{{ route('saveSessionValue') }}`,
            method: 'POST',
            data: {
                _token: `{{ csrf_token() }}`,
                selectedCountry: selectedCountry,
                planId: planId,
                selectedPlanPriceId: selectedPlanPriceId,
                support: support,
                storeage: selectedStorage,
                plan_type: plan_type,
                planPrice: JSON.stringify(planPrice),
                planManualType: planManualType,

                selected_storage: numericValue,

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


    function copyToClipboard(text) {
        // Create a temporary input element
        var tempInput = document.createElement("input");
        tempInput.value = text;
        document.body.appendChild(tempInput);
        tempInput.select();
        document.execCommand("copy");
        document.body.removeChild(tempInput);

        // Change the tooltip text to 'Copied!'
        $('#copy-link').attr('title', 'Copied!').tooltip('show');

        // Reset the tooltip text after a timeout
        setTimeout(function() {
            $('#copy-link').attr('title', 'Copied').tooltip('hide');
        }, 2000);
    }
</script>

<script>
    $(document).ready(function() {
        const defaultFilter = $('.plan-filter-btn.active').data('filter');
        console.log('defaultFilter', defaultFilter);
        if (defaultFilter) {
            $('.plan-filter-btn').removeClass('active');
            $(`[data-filter="${defaultFilter}"]`).addClass('active');
            $('.item').hide().filter(`[data-support-type="${defaultFilter}"]`).show();
        }
        $('.plan-filter-btn').on('click', function() {
            const filter = $(this).data('filter');
            $('.plan-filter-btn').removeClass('active');
            $(this).addClass('active');

            $('.item').hide().filter(`[data-support-type="${filter}"]`).show();
        });
    });
</script>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        // Attach click event to the Explore More button
        document.querySelectorAll('.subpage_explore').forEach(button => {
            button.addEventListener('click', function() {
                // Get the parent container of the button
                const parentContainer = this.closest('td');
                // Find the corresponding features section within the same parent
                const featuresSection = parentContainer.querySelector('.explore-more-content');

                if (featuresSection) {
                    // Toggle visibility
                    if (featuresSection.style.display === 'none' || featuresSection.style
                        .display === '') {
                        featuresSection.style.display = 'block';
                        this.innerHTML =
                            'Explore Less <i class="fa fa-angle-up"></i>'; // Update button text/icon
                    } else {
                        featuresSection.style.display = 'none';
                        this.innerHTML =
                            'Explore More <i class="fa fa-angle-down"></i>'; // Reset button text/icon
                    }
                }
            });
        });
    });
</script>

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
    document.addEventListener("DOMContentLoaded", function() {
        // Select all "Explore More" links
        const exploreLinks = document.querySelectorAll(".subpage_explore");

        exploreLinks.forEach(link => {
            link.addEventListener("click", function(e) {
                e.preventDefault();

                // Get the plan ID from the data attribute
                const planId = this.getAttribute("data-plan-id");

                // Find the corresponding feature container
                const featureContainer = document.getElementById(`features-${planId}`);

                if (featureContainer) {
                    // Toggle display and animation styles
                    const isVisible = featureContainer.style.display === "block";

                    if (isVisible) {
                        featureContainer.style.opacity = "0";
                        featureContainer.style.transform = "translateY(-10px)";
                        setTimeout(() => {
                            featureContainer.style.display = "none";
                        }, 300); // Matches the transition duration
                    } else {
                        featureContainer.style.display = "block";
                        setTimeout(() => {
                            featureContainer.style.opacity = "1";
                            featureContainer.style.transform = "translateY(0)";
                        }, 10); // Delay to allow CSS to apply
                    }
                }
            });
        });
    });

    // document.addEventListener("DOMContentLoaded", function() {
    //     function togglePlanRows() {
    //         const finalPlan = document.querySelector("#finalPlan");
    //         // const rows = document.querySelectorAll("tr.item");
    //         const rows = document.querySelectorAll('tr.item[data-support-type="unmanaged"]');

    //         if (window.getComputedStyle(finalPlan).display === "block") {
    //             rows.forEach(row => {
    //                 row.style.display = "table-row";
    //             });
    //         } else {
    //             rows.forEach(row => {
    //                 row.style.display = "none";
    //             });
    //         }
    //     }

    //     // Initial check
    //     togglePlanRows();

    //     // Add an event listener to handle window resize
    //     window.addEventListener("resize", togglePlanRows);
    // });

    // document.addEventListener("DOMContentLoaded", function() {
    //     function togglePlanRows(filterType) {
    //         const unmanagedRows = document.querySelectorAll('tr.item[data-support-type="unmanaged"]');
    //         const fullyManagedRows = document.querySelectorAll('tr.item[data-support-type="fullymanagd"]');

    //         if (filterType === "unmanaged") {
    //             // Show only unmanaged rows
    //             unmanagedRows.forEach(row => {
    //                 row.style.display = "table-row";
    //             });
    //             fullyManagedRows.forEach(row => {
    //                 row.style.display = "none";
    //             });
    //         } else if (filterType === "fullymanagd") {
    //             // Show only fully managed rows
    //             unmanagedRows.forEach(row => {
    //                 row.style.display = "none";
    //             });
    //             fullyManagedRows.forEach(row => {
    //                 row.style.display = "table-row";
    //             });
    //         }
    //     }

    //     // Add event listeners to the buttons
    //     const unmanagedButton = document.querySelector('button[data-filter="unmanaged"]');
    //     const fullyManagedButton = document.querySelector('button[data-filter="fullymanagd"]');

    //     unmanagedButton.addEventListener("click", function() {
    //         togglePlanRows("unmanaged");
    //     });

    //     fullyManagedButton.addEventListener("click", function() {
    //         togglePlanRows("fullymanagd");
    //     });

    //     // Initial check (set default filter on page load)
    //     togglePlanRows("unmanaged");
    // });
</script>

{{-- Loader For Plan Script Start --}}
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Ensure loader hides only when the table is fully loaded
        const planTable = document.getElementById("plandetailtbl");
        const loaderContainer = document.getElementById("loader-container");

        // Check if the table is loaded
        if (planTable) {
            planTable.addEventListener("load", function() {
                loaderContainer.style.display = "none"; // Hide loader
                planTable.style.display = "table"; // Show table
            });

            // Fallback to hide loader after a short delay (if no explicit 'load' event)
            setTimeout(function() {
                loaderContainer.style.display = "none";
                planTable.style.display = "table";
            }, 500); // Adjust fallback time as needed
        } else {
            console.error("Table element not found!");
        }
    });
</script>
{{-- Loader For Plan Script End --}}



@if ($slug == 'linux-vps' || $slug == 'whm-cpanel-vps' || $slug == 'windows-vps')
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            function togglePlanRows(filterType) {
                const unmanagedRows = document.querySelectorAll('tr.item[data-support-type="unmanaged"]');
                const fullyManagedRows = document.querySelectorAll('tr.item[data-support-type="fullymanagd"]');

                if (filterType === "unmanaged") {
                    // Show only unmanaged rows
                    unmanagedRows.forEach(row => {
                        row.style.display = "table-row";
                    });
                    fullyManagedRows.forEach(row => {
                        row.style.display = "none";
                    });
                } else if (filterType === "fullymanagd") {
                    // Show only fully managed rows
                    unmanagedRows.forEach(row => {
                        row.style.display = "none";
                    });
                    fullyManagedRows.forEach(row => {
                        row.style.display = "table-row";
                    });
                }
            }

            // Add event listeners to the buttons
            const unmanagedButton = document.querySelector('button[data-filter="unmanaged"]');
            const fullyManagedButton = document.querySelector('button[data-filter="fullymanagd"]');

            unmanagedButton.addEventListener("click", function() {
                togglePlanRows("unmanaged");
            });

            fullyManagedButton.addEventListener("click", function() {
                togglePlanRows("fullymanagd");
            });

            // Initial check (set default filter on page load)
            togglePlanRows("unmanaged");
        });
    </script>
@endif

@if ($slug == 'basic-vps' || $slug == 'un-managed-vps' || $slug == 'fully-managed-vps')
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            function togglePlanRows(filterType) {
                const unmanagedRows = document.querySelectorAll('tr.item[data-support-type="windows"]');
                const fullyManagedRows = document.querySelectorAll('tr.item[data-support-type="linux"]');

                if (filterType === "windows") {
                    // Show only unmanaged rows
                    unmanagedRows.forEach(row => {
                        row.style.display = "table-row";
                    });
                    fullyManagedRows.forEach(row => {
                        row.style.display = "none";
                    });
                } else if (filterType === "linux") {
                    // Show only fully managed rows
                    unmanagedRows.forEach(row => {
                        row.style.display = "none";
                    });
                    fullyManagedRows.forEach(row => {
                        row.style.display = "table-row";
                    });
                }
            }

            // Add event listeners to the buttons
            const unmanagedButton = document.querySelector('button[data-filter="windows"]');
            const fullyManagedButton = document.querySelector('button[data-filter="linux"]');

            unmanagedButton.addEventListener("click", function() {
                togglePlanRows("windows");
            });

            fullyManagedButton.addEventListener("click", function() {
                togglePlanRows("linux");
            });

            // Initial check (set default filter on page load)
            togglePlanRows("windows");
        });
    </script>
@endif

{{-- Update Custom Dropdown Storage Value --}}
<script>
    $(document).on('click', '.custom-dropdown-item', function() {
        const selectedValue = $(this).data('value'); // Get the storage value from the clicked item
        const dropdown = $(this).closest('.custom-dropdown'); // Get the parent dropdown container

        // Update the button text
        dropdown.find('.custom-dropdown-toggle').text(`${selectedValue} GB`);

        // Update the button value attribute
        dropdown.find('.custom-dropdown-toggle').val(`${selectedValue}`);
    });
</script>
