<?php

use App\Http\Controllers\StaticController;
use App\Models\ResellerFeature;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Env;

$client_url = Env::get('CLIENT_URL');
$App_url = Env::get('APP_URL');
$multifeatures = StaticController::fetchAllContent(new ResellerFeature(), 'FEATURE', $slug);
$supports = StaticController::fetchAllContent(new ResellerFeature(), 'SUPPORT', $slug);
$anytimes = StaticController::fetchAllContent(new ResellerFeature(), 'ANYTIME', $slug);
$benefits = StaticController::fetchAllContent(new ResellerFeature(), 'BENEFIT', $slug);
$about = StaticController::fetchAllContent(new ResellerFeature(), 'ABOUT', $slug);
$faqs = StaticController::fetchFaqs($slug);
$sliders = StaticController::fetchSliders('RESELLER', $slug);
$technicals = StaticController::getTechList('RESELLER', $slug);
$lrs = StaticController::fetchresellerplan($slug, 'spacewise');
$lrd = StaticController::fetchresellerplan($slug, 'domainwise');
$lru = StaticController::fetchresellerplan($slug, 'unlimited');
$lrp = StaticController::fetchresellerplan($slug, 'panelwise');
$assurance = StaticController::VnetAssurancelist('RESELLER', $slug);
$seoData = StaticController::fetchAllContent(new ResellerFeature(), 'SEO', $slug);
$submenufeature = StaticController::fetchSubmenuFeature($slug);
// dd($lrs);
$tempCountries = [];
$finalServerLocs = [];
if ($lrs) {
    foreach ($lrs->data as $plan) {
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

if ($lrd) {
    foreach ($lrd->data as $plan) {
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

// dd($lrd);
if ($lru) {
    foreach ($lru->data as $plan) {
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
// dd($lru);
if ($lrp) {
    foreach ($lrp->data as $plan) {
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
$feature = [];
$featureName = [];
$featureNote = [];

if ($submenufeature) {
    foreach ($submenufeature->data as $key => $feature) {
        if (isset($feature->featured_cat_name)) {
            $featureName[] = ['id' => $feature->id, 'feature_act_name' => $feature->featured_cat_name];
            $feturename = str_replace(' ', '_', $feature->featured_cat_name) ?? '';

            // Check if the property exists before accessing it
            if (property_exists($feature, $feturename) && is_array($feature->$feturename)) {
                foreach ($feature->$feturename as $data) {
                    $featureNote[] = ['id' => $feature->id, 'name' => $data->name, 'note' => $data->note];
                }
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
<style>
    .mainDescp p {
        text-align: center !important;
    }

    .pricing-web #dropdownMenuButton::after {
        background-image: url({{ asset('web/vnet/images/arrow-down-sign-to-navigate.png') }})
    }

    .active-card {
        opacity: 1;
        /* Adjust opacity or any other styles */
        transition: opacity 0.3s ease;
        /* Smooth transition */
    }

    .remove-card {
        opacity: 0.1;
        /* Adjust opacity or any other styles */
        transition: opacity 0.3s ease;
        /* Smooth transition */
    }


    .nav-links:not(.active)::after {
        background-color: white;
        content: '';
        display: block;
        width: 150px !important;
        height: 50px !important;
        border-radius: 5px !important;
        justify-content: center !important;

        position: absolute;
        animation: blink 1s infinite;
        margin-top: -50px;
    }

    .nav-link:hover {
        color: white;
    }

    /* @keyframes blink {
        0% {
            background-color: transparent;
        }

        50% {
            background-color: rgba(255, 255, 255, 0.438);
            box-shadow: 5px 5px 5px rgba(255, 255, 255, 0.319);
        }

        100% {
            background-color: transparent;
        }
    } */

    .nav-link[data-bs-toggle="tooltip"] {
        z-index: -1;
        /* Ensure the tooltip is above everything */
    }


    @keyframes blink {
        0% {
            transform: scale3d(1, 1, 1);
            opacity: 0.8;
        }

        100% {
            transform: scale3d(1.1, 1.3, 1.1);
            opacity: 0;
        }
    }


    .nav-link.active {
        animation: none;
    }

    span.d-flex.specification_name {
        text-align: start;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    @media (min-width: 550px) and (max-width: 709px) {
        div#nav-tab {
            display: block;
        }

        nav#dynamicNav {
            display: flex;
            justify-content: center;
        }
    }

    @media (max-width: 550px) {
        div#nav-tab {
            width: 70%;
        }
    }

    @media (min-width: 650px) and (max-width: 709px) {
        div#nav-tab {
            width: 70%;
        }
    }

    @media (min-width: 559px) and (max-width: 649px) {
        div#nav-tab {
            width: 70%;
        }
    }

    @media (min-width: 540px) and (max-width: 550px) {
        nav#dynamicNav {
            display: flex;
            justify-content: center;
        }
    }

    @media (min-width: 768px) and (max-width: 990px) {
        nav#dynamicNav {
            display: flex;
            justify-content: center;
            width: 100%;
        }

        div#nav-tab {
            display: flex;
            width: 68%;
            padding: 10px;
            gap: 10px;
        }
    }

    @media (min-width: 991px) and (max-width: 1199px) {
        div#nav-tab {
            display: flex;
            width: 100%;
            padding: 10px;
            gap: 10px;
        }

        nav#dynamicNav {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 100%;
        }
    }

    @media (min-width: 320px) and (max-width: 540px) {
        nav#dynamicNav {
            display: flex;
            justify-content: center;
        }
    }

    @media (min-width: 1200px) and (max-width: 1400px) {
        div.compare a.btn-custom-primary.btn-yellow {
            padding-left: 20px !important;
            padding-right: 20px !important;
        }
    }
</style>

<main class="mainbody-area">

    {{-- SLIDER --}}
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
                                Testt</p>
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

    {{-- ABOUT --}}
    <section class="about-section">
        <div class="makemoney">
            <div class="container">
                <div class="row align-items-center">
                    @foreach ($about as $item)
                        <div class="col-lg-12 d-flex flex_wrap">
                            <div class="col-xl-5 col-lg-5 col-md-12 col-sm-12 col-12 p-5 d-flex align-items-center"
                                data-aos="fade-right">
                                <img src="{{ asset('web/images/reseller/' . $item->pic) }}" alt="aboutreseller">
                            </div>
                            <div class="col-xl-7 col-lg-7 col-md-12 col-sm-12 col-12 p-5">
                                <h3 class="section-title" data-aos="fade-up"> {{ $item->title ?? '' }} <span>
                                        {{ $item->orange_title ?? '' }}</span></h3>
                                <p data-aos="fade-left"> {!! nl2br($item->desc ?? '') !!}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- PLAN PRICING --}}
    <section class="offer-area price-area pt-90 pb-90">
        <div class="container">
            <div class="offer-body hosting-body">

                <div class="webtext text-center" data-aos="fade-up">
                    <h3 class="section-title" data-aos="fade-up"> {{ $single->price_title ?? '' }}
                        <span>{{ $single->price_orange_title ?? '' }}</span>
                    </h3>
                    <p data-aos="fade-left"> {!! nl2br($single->price_desc ?? '') !!}</p>
                </div>

                <div class="tab-content" id="nav-tabContent">
                    <div class="webtext text-center mt-4 country_radio" data-aos="fade-up">
                        <p class="text-white font20 font-weight-500">Change Server Location</p>
                        <ul>
                            @foreach ($finalServerLocs as $i => $sl)
                                <li><input type="radio" class="country_radio_btn" name="server_location"
                                        id="sl{{ $i + 1 }}" <?php echo $sl->server_location_country == $sl->base_country ? 'checked' : ''; ?>
                                        data-country="{{ $sl->server_location_country }}" />
                                    <label for="sl{{ $i + 1 }}"
                                        style="background-image: url('{{ $sl->flag }}')"
                                        title="{{ $sl->server_location_country }}"></label>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    {{-- <nav>
                        <div class="nav nav-tabs" id="nav-tab" role="tablist"
                            style="justify-content: space-around !important;">
                            <button class="nav-link" id="nav-space-wise-tab" data-bs-toggle="tab"
                                data-bs-target="#nav-space-wises" type="button" role="tab"
                                aria-controls="nav-spacewise" aria-selected="true"
                                onclick="window.location.href='{{ route('space-wise-reseller', ['slug' => $slug]) }}';">Space
                                wise</button>
                            <button class="nav-link" id="nav-domain-wise-tab" data-bs-toggle="tab"
                                data-bs-target="#nav-domain-wises" type="button" role="tab"
                                aria-controls="nav-domainwise" aria-selected="false"
                                onclick="window.location.href='{{ route('domain-wise-reseller', ['slug' => $slug]) }}';">Domain
                                wise</button>
                            <button class="nav-link" id="nav-unlimited-tab" data-bs-toggle="tab"
                                data-bs-target="#nav-unlimiteds" type="button" role="tab"
                                aria-controls="nav-unlimited" aria-selected="false"
                                onclick="window.location.href='{{ route('unlimited-wise-reseller', ['slug' => $slug]) }}';">Unlimited</button>
                        </div>
                    </nav> --}}
                    <nav class="container-fluid" style="padding-left:0px; padding-right:0px;" id="dynamicNav">
                        <div class="nav nav-tabs" id="nav-tab" role="tablist"
                            style="justify-content: space-around !important; ">
                            <a href="{{ route('space-wise-reseller', ['slug' => $slug]) }}"
                                class="nav-links {{ $planName == 'spacewise' ? 'active' : '' }}"
                                data-bs-toggle="tooltip" data-target="0">
                                <button class="nav-link {{ $planName == 'spacewise' ? 'active' : '' }}"
                                    id="nav-space-wise-tab" data-target="0" data-bs-toggle="tab"
                                    data-bs-target="#nav-space-wises" type="button" role="tab"
                                    aria-controls="nav-spacewise" aria-selected="true"
                                    onclick="window.location.href='{{ route('space-wise-reseller', ['slug' => $slug]) }}';"
                                    data-bs-toggle="tooltip" title="Go to Space Wise Plan">Space wise</button>
                            </a>

                            <a href="{{ route('domain-wise-reseller', ['slug' => $slug]) }}"
                                class="nav-links {{ $planName == 'domainwise' ? 'active' : '' }}"
                                data-bs-toggle="tooltip" data-target="1">
                                <button class="nav-link {{ $planName == 'domainwise' ? 'active' : '' }}"
                                    id="nav-domain-wise-tab" data-target="1" data-bs-toggle="tab"
                                    data-bs-target="#nav-domain-wises" type="button" role="tab"
                                    aria-controls="nav-domainwise" aria-selected="false"
                                    onclick="window.location.href='{{ route('domain-wise-reseller', ['slug' => $slug]) }}';"
                                    data-bs-toggle="tooltip" title="Go to Domain Wise Plan">Domain wise</button>
                            </a>

                            <a href="{{ route('unlimited-wise-reseller', ['slug' => $slug]) }}"
                                class="nav-links {{ $planName == 'unlimited' ? 'active' : '' }}"
                                data-bs-toggle="tooltip" data-target="2">
                                <button class="nav-link {{ $planName == 'unlimited' ? 'active' : '' }}"
                                    id="nav-unlimited-tab" data-target="2" data-bs-toggle="tab"
                                    data-bs-target="#nav-unlimiteds" type="button" role="tab"
                                    aria-controls="nav-unlimited" aria-selected="false"
                                    onclick="window.location.href='{{ route('unlimited-wise-reseller', ['slug' => $slug]) }}';"
                                    data-bs-toggle="tooltip" title="Go to Unlimited Wise Plan">Unlimited</button>
                            </a>

                            <a href="{{ route('panel-wise-reseller', ['slug' => $slug]) }}"
                                class="nav-links {{ $planName == 'panelwise' ? 'active' : '' }}"
                                data-bs-toggle="tooltip" data-target="3">
                                <button class="nav-link {{ $planName == 'panelwise' ? 'active' : '' }}"
                                    id="nav-panel-wise-tab" data-target="3" data-bs-toggle="tab"
                                    data-bs-target="#nav-panelwise" type="button" role="tab"
                                    aria-controls="nav-panelwise" aria-selected="false"
                                    onclick="window.location.href='{{ route('panel-wise-reseller', ['slug' => $slug]) }}';"
                                    data-bs-toggle="tooltip" title="Go to Panel Wise Plan">Panel Wise</button>
                            </a>
                        </div>
                    </nav>


                    {{-- LRS --}}
                    <div class="tab-pane show fade active pricing-table mt-4 pricing-web " id="nav-space-wise"
                        role="tabpanel" aria-labelledby="nav-space-wise-tab">
                        <div class="owl-carousel price_carousel" id="pricecarousels">
                            @if ($lrs && !empty($lrs->data))
                                @php
                                    $plansArray = $lrs->data;

                                    usort($plansArray, function ($a, $b) {
                                        return $a->sorting_order <=> $b->sorting_order;
                                    });

                                    // Check if the array is not empty before accessing the first element
                                    $plan = !empty($plansArray) ? $plansArray[0] : null;
                                @endphp

                                <div class="item spacewise" data-planid="{{ $plan->id }}"
                                    data-plan_type="{{ $plan->plan_type }}" id="spacewise">
                                    <div class="ptable-item-lrs">
                                        <div class="findServerLocs ptable-single match-height-item">
                                            <a href="{{ url('/client/plan') }}/{{ $plan->id }}"
                                                class="plantable-item w-100" data-animation-in="fadeInUp"
                                                target="_blank">
                                                <div class="ptable-header">
                                                    <div class="ptable-title lrsplantitle">
                                                        <h2> {{ $plan->plan_name ?? '' }} </h2>
                                                        @foreach ($plan->serverlocation as $list)
                                                            <input type="hidden"
                                                                name="{{ $list->server_location_country ?? '' }}"
                                                                class="serverlocs {{ $plan->plan_name ?? '' }}"
                                                                data-value="{{ $list->final_amount ?? '' }}"
                                                                data-per="{{ $list->percentage ?? '' }}"
                                                                data-grade="{{ $list->upgrade_downgrade ?? '' }}"
                                                                data-dis_per="{{ $plan->discount_percentage ?? '' }} ">
                                                        @endforeach
                                                    </div>
                                                </div>
                                            </a>
                                            <div class="price-middle-box">
                                                <div class="pricingbox">
                                                    <div class="plain">

                                                        <div class="dropdown">
                                                            <button class="dropdown-toggle plan-dropdown"
                                                                id="dropdownMenuButton" data-toggle="dropdown"
                                                                aria-haspopup="true" aria-expanded="false">
                                                                @foreach ($plan->plan_pricing as $key => $billingCycle)
                                                                    @if ($key == 0)
                                                                        <li class="dropdown-item"
                                                                            data-billingtext="{{ $billingCycle->Months ?? '' }}"
                                                                            data-type="{{ $billingCycle->type ?? '' }}"
                                                                            data-prcentage="{{ $billingCycle->prcentage ?? '' }}"
                                                                            data-amount="{{ $billingCycle->price ?? '' }}">
                                                                            <span class="d-block">
                                                                                {{ $billingCycle->Months ?? '' }} at
                                                                            </span>
                                                                            <span
                                                                                class="d-inline-block price_amountlrs">
                                                                                {{ $billingCycle->price ?? '' }} ₹
                                                                            </span>
                                                                            <span> + GST </span>
                                                                        </li>
                                                                    @endif
                                                                @endforeach
                                                            </button>
                                                            <ul class="dropdown-menu"
                                                                aria-labelledby="dropdownMenuButton">
                                                                @foreach ($plan->plan_pricing as $billingCycle)
                                                                    <li class="dropdown-item subitems planPricelrs"
                                                                        data-pid="{{ $billingCycle->id ?? '' }}"
                                                                        data-billingtext="{{ $billingCycle->Months ?? '' }}"
                                                                        data-prcentage="{{ $billingCycle->prcentage ?? '' }}"
                                                                        data-type="{{ $billingCycle->type ?? '' }}"
                                                                        data-amount="{{ $billingCycle->price ?? '' }}">
                                                                        <span class="d-block">
                                                                            {{ $billingCycle->Months ?? '' }} at
                                                                        </span>
                                                                        <span class="d-inline-block price_amount">
                                                                            {{ $billingCycle->price ?? '' }} ₹
                                                                        </span>
                                                                        <span> + GST</span>
                                                                    </li>
                                                                @endforeach
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            @if ($plan->plan_renewal)
                                                <p class="text-center"> {!! nl2br($plan->plan_renewal ?? '') !!} ₹ when you renew
                                                </p>
                                            @endif
                                            <div class="ptable-action add_to_cart">
                                                <a class="btnpurchase btn-custom-primary"> Add To Cart </a>
                                            </div>
                                            <div class="ptable-body match-height-item">
                                                {{-- Specifications --}}
                                                <div class="ptable-description">
                                                    {{-- <p>Specification</p> --}}
                                                    <ul>
                                                        {{-- domain --}}
                                                        {{-- @if (isset($plan->domain_calc) && count($plan->domain_calc) > 0)
                                                            <li>
                                                                <img src="{{ asset('web/vnet/images/check-mark-green.png') }}" alt="#">
                                                                Domain -
                                                                <select class="domain-dropdown"
                                                                    id="domainDropdownlrs">
                                                                    @foreach ($plan->domain_calc as $domain_calc)
                                                                        <option
                                                                            value="{{ $domain_calc->storage_price }}">
                                                                            {{ $domain_calc->storage == null ? '' : $domain_calc->storage }}
                                                                        </option>
                                                                        <input type="hidden" name="price"
                                                                            id="domain_pricelrs"
                                                                            class="domain_pricelrs"
                                                                            value="{{ $domain_calc->storage_price }}">
                                                                    @endforeach
                                                                </select>
                                                            </li>
                                                        @endif --}}
                                                        {{-- storage --}}
                                                        {{-- @if (isset($plan->storage_calc) && count($plan->storage_calc) > 0)
                                                            <li>
                                                                <img src="{{ asset('web/vnet/images/check-mark-green.png') }}"
                                                                    alt="#">
                                                                Storage -
                                                                <select class="storage-dropdown"
                                                                    id="storageDropdownlrs">
                                                                    @foreach ($plan->storage_calc as $storage_calc)
                                                                        <option value="{{ $storage_calc->price }}">
                                                                            {{ $storage_calc->storage == null ? '' : $storage_calc->storage . ' GB' }}
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                            </li>
                                                        @endif --}}
                                                        @if (isset($plan->StorageAndDomain) && count($plan->StorageAndDomain) > 0)
                                                            <input type="hidden" name="valueofdomaindropdown" class="valueofdomaindropdown" id="valueofdomaindropdown" value="{{ json_encode($plan->StorageAndDomain) }}">
                                                            <li>
                                                                <img src="{{ asset('web/vnet/images/check-mark-green.png') }}" alt="#">
                                                                <b>Storage - </b>
                                                                <select class="storage-dropdown" id="storageDropdownlrs">
                                                                    @foreach ($plan->StorageAndDomain as $index => $storage)
                                                                        <option value="{{ $storage->price }}" data-index="{{ $index }}" data-price="{{ $storage->price }}" {{ $loop->first ? 'selected' : '' }}>
                                                                            {{ $storage->storage }} GB
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                            </li>

                                                            <li>
                                                                <img src="{{ asset('web/vnet/images/check-mark-green.png') }}" alt="#">
                                                                <b>Domain - </b>
                                                                <select class="domain-dropdown" id="domainDropdownlrs"></select>
                                                            </li>

                                                            <div id="parentChildrenContainer">
                                                                <!-- Dynamic Parent & Children Dropdowns will be appended here -->
                                                            </div>
                                                        @endif

                                                        @if (isset($plan->number_of_panel) && count($plan->number_of_panel) > 0)
                                                            <li>
                                                                <img src="{{ asset('web/vnet/images/check-mark-green.png') }}" alt="#">
                                                                No of Panel -
                                                                <select class="database-dropdown" id="dbDropdown">
                                                                    @if(is_array($plan->number_of_panel) || is_object($plan->number_of_panel))
                                                                        @foreach ($plan->number_of_panel as $panel)
                                                                            <option value="{{ $panel->price }}"> {{ $panel->number }} </option>
                                                                        @endforeach
                                                                    @endif
                                                                </select>
                                                            </li>
                                                        @endif
                                                        {{-- @if (isset($plan->dynamic_plan_details) &&
                                                                is_array($plan->dynamic_plan_details) &&
                                                                count($plan->dynamic_plan_details) > 0)
                                                            @foreach ($plan->dynamic_plan_details as $detail)
                                                                <li>
                                                                    <img src="{{ asset('web/vnet/images/check-mark-green.png') }}"
                                                                        alt="#">
                                                                    {{ Str::upper($detail->name) }} -
                                                                    @php
                                                                        $slug = Str::slug($detail->name, '-');
                                                                    @endphp
                                                                    <select
                                                                        class="{{ $slug }}-dropdown common-dropdown-lrs"
                                                                        id="{{ $slug }}-dropdown">
                                                                        @foreach ($detail->submenus as $submenu)
                                                                            <option value="{{ $submenu->name }}"
                                                                                data-price="{{ $submenu->price }}">
                                                                                {{ $submenu->name }}
                                                                            </option>
                                                                        @endforeach
                                                                    </select>
                                                                </li>
                                                            @endforeach
                                                        @endif --}}
                                                        {{-- specification --}}
                                                        @foreach ($plan->specifications as $specification)
                                                            <li class="d-flex justify-content-between">
                                                                <span class="d-flex specification_name">
                                                                    <img src="{{ asset('web/vnet/images/check-mark-green.png') }}" alt="#"> {{ $specification->name ?? '' }}
                                                                </span>
                                                                @if ($specification->note)
                                                                    <span class="hover_me_for_tooltip">
                                                                        <i class="fa fa-question-circle" aria-hidden="true"></i>
                                                                        <span class="specToolTip">{{ $specification->note ?? '' }}</span>
                                                                    </span>
                                                                @endif
                                                            </li>
                                                        @endforeach
                                                    </ul>
                                                    <a href="javascript:void(0)" class="subpage_explore"
                                                        id="exploreMorebtn">
                                                        Explore More <i class="fa fa-angle-down"></i>
                                                    </a>
                                                </div>
                                                <div class="ptable-features ptable-description">
                                                    <div class="subpage-exp-content">
                                                        <div class="explore-more-sec">
                                                            <div class="explore-more-content mb-15"
                                                                style="display: none;">
                                                                <ul class="subpage_exp_mt">
                                                                    <li class="d-flex justify-content-between">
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
                                                                                    onclick="copyToClipboard('{{ $App_url }}client/plan/{{ $plan->id }}')"
                                                                                    data-link="{{ $App_url }}client/plan/{{ $plan->id }}"
                                                                                    data-toggle="tooltip"
                                                                                    data-placement="bottom"
                                                                                    data-container="body"
                                                                                    data-trigger="click"
                                                                                    data-html="true" title="Copied">
                                                                                    <i class="fa-solid fa-copy mr-2"
                                                                                        style="color:#ffad03"></i>
                                                                                    Copy Link
                                                                                </a>
                                                                            </div>
                                                                        </span>
                                                                    </li>
                                                                    <li class="d-flex justify-content-between">
                                                                        <a href="{{ $client_url }}/wishlist/{{ $plan->id }}"
                                                                            class="d-flex specification_name"><img
                                                                                src="{{ asset('web/vnet/images/save-instagram.png') }}"
                                                                                alt="# "> Save for Later</a>
                                                                    </li>
                                                                    <li class="d-flex justify-content-between">
                                                                        <a href="{{ route('download-plan', $plan->id) }}"
                                                                            target="_blank"
                                                                            class="d-flex specification_name"><img
                                                                                src="{{ asset('web/vnet/images/download.png') }}"
                                                                                alt="# "> Download PDF</a>
                                                                    </li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                {{-- <button class="subpage-readmore-btn">View More</button> --}}
                                                <div class="compare">
                                                    <a class="btn-custom-primary btn-yellow"
                                                        href="{{ url('/client/plancomparison') }}?submenu_slug={{ $plan->submenu_slug }}"
                                                        target="_blank">View Detailed Feature</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <p class="text-center text-white mx-2">No Plans Found</p>
                            @endif

                            @if ($lrd && !empty($lrd->data))
                                @php
                            
                                    $plansArray = $lrd->data;

                                    usort($plansArray, function ($a, $b) {
                                        return $a->sorting_order <=> $b->sorting_order;
                                    });
                                    $plan = $plansArray[0];
                                @endphp

                                <div class="item domainwise" data-planid="{{ $plan->id }}"
                                    data-plan_type="{{ $plan->plan_type }}">
                                    <div class="ptable-item-lrd"style="padding-left: 15px;">
                                        <div class="findServerLocs ptable-single match-height-item">
                                            <div class="ptable-header">
                                                <div class="ptable-title">
                                                    <h2> {{ $plan->plan_name ?? '' }} </h2>
                                                    @foreach ($plan->serverlocation as $list)
                                                        <input type="hidden"
                                                            name="{{ $list->server_location_country ?? '' }}"
                                                            class="serverlocs {{ $plan->plan_name ?? '' }}"
                                                            data-value="{{ $list->final_amount ?? '' }}"
                                                            data-per="{{ $list->percentage ?? '' }}"
                                                            data-grade="{{ $list->upgrade_downgrade ?? '' }}"
                                                            data-dis_per="{{ $plan->discount_percentage ?? '' }} ">
                                                    @endforeach
                                                </div>
                                            </div>
                                            <div class="price-middle-box">
                                                <div class="pricingbox">
                                                    <div class="plain">

                                                        <div class="dropdown">
                                                            <button class="dropdown-toggle plan-dropdown"
                                                                id="dropdownMenuButton" data-toggle="dropdown"
                                                                aria-haspopup="true" aria-expanded="false">
                                                                @foreach ($plan->plan_pricing as $key => $billingCycle)
                                                                    @if ($key == 0)
                                                                        <li class="dropdown-item"
                                                                            data-billingtext="{{ $billingCycle->Months ?? '' }}"
                                                                            data-type="{{ $billingCycle->type ?? '' }}"
                                                                            data-prcentage="{{ $billingCycle->prcentage ?? '' }}"
                                                                            data-amount="{{ $billingCycle->price ?? '' }}">
                                                                            <span class="d-block">
                                                                                {{ $billingCycle->Months ?? '' }} at
                                                                            </span>
                                                                            <span class="d-inline-block price_amount">
                                                                                {{ $billingCycle->price ?? '' }} ₹
                                                                            </span>
                                                                            <span> + GST </span>
                                                                        </li>
                                                                    @endif
                                                                @endforeach
                                                            </button>
                                                            <ul class="dropdown-menu"
                                                                aria-labelledby="dropdownMenuButton">
                                                                @foreach ($plan->plan_pricing as $billingCycle)
                                                                    <li class="dropdown-item subitems planPricelrd"
                                                                        data-pid="{{ $billingCycle->id ?? '' }}"
                                                                        data-type="{{ $billingCycle->type ?? '' }}"
                                                                        data-prcentage="{{ $billingCycle->prcentage ?? '' }}"
                                                                        data-billingtext="{{ $billingCycle->Months ?? '' }}"
                                                                        data-amount="{{ $billingCycle->price ?? '' }}">
                                                                        <span class="d-block">
                                                                            {{ $billingCycle->Months ?? '' }} at
                                                                        </span>
                                                                        <span class="d-inline-block price_amount">
                                                                            {{ $billingCycle->price ?? '' }} ₹
                                                                        </span>
                                                                        <span> + GST</span>
                                                                    </li>
                                                                @endforeach
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            @if ($plan->plan_renewal)
                                                <p class="text-center"> {!! nl2br($plan->plan_renewal ?? '') !!} ₹ when you renew </p>
                                            @endif
                                            <div class="ptable-action add_to_cart">
                                                <a class="btnpurchase btn-custom-primary"> Add To Cart </a>
                                            </div>
                                            <div class="ptable-body match-height-item">
                                                {{-- Specifications --}}
                                                <div class="ptable-description">
                                                    <ul>
                                                        {{-- domain --}}
                                                        {{-- @if (isset($plan->domain_calc) && count($plan->domain_calc) > 0)
                                                            <li>
                                                                <img src="{{ asset('web/vnet/images/check-mark-green.png') }}" alt="#">
                                                                <b>Domain -</b>
                                                                <select class="storage-dropdown"
                                                                    id="domainDropdownlrd">
                                                                    @foreach ($plan->domain_calc as $domain_calc)
                                                                        <option
                                                                            value="{{ $domain_calc->storage_price }}">
                                                                            {{ $domain_calc->storage == null ? '' : $domain_calc->storage }}
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                            </li>
                                                        @endif --}}
                                                        {{-- storage --}}
                                                        {{-- @if (isset($plan->storage_calc) && count($plan->storage_calc) > 0)
                                                            <li>
                                                                <img src="{{ asset('web/vnet/images/check-mark-green.png') }}" alt="#">
                                                                <b>Storage -</b>
                                                                <select class="storage-dropdown" id="storageDropdown">
                                                                    @foreach ($plan->storage_calc as $storage_calc)
                                                                        <option value="{{ $storage_calc->price }}">
                                                                            {{ $storage_calc->storage == null ? '' : $storage_calc->storage . ' GB' }}
                                                                        </option>
                                                                        <input type="hidden" name="price"
                                                                            id="storage_pricelrd"
                                                                            class="storage_pricelrd"
                                                                            value="{{ $storage_calc->price }}">
                                                                    @endforeach
                                                                </select>
                                                            </li>
                                                        @endif --}}
                                                        @if (isset($plan->DomainAndStorage) && count($plan->DomainAndStorage) > 0)
                                                            <input type="hidden" name="valueofstoragedropdown" class="valueofstoragedropdown" id="valueofstoragedropdown" value="{{ json_encode($plan->DomainAndStorage) }}">
                                                            <li>
                                                                <img src="{{ asset('web/vnet/images/check-mark-green.png') }}" alt="#">
                                                                <b>Domain - </b>
                                                                <select class="domain-dropdown" id="domainDropdownlrd">
                                                                    @foreach ($plan->DomainAndStorage as $index => $storage)
                                                                        <option value="{{ $storage->price }}" data-index="{{ $index }}" data-price="{{ $storage->price }}" {{ $loop->first ? 'selected' : '' }}>
                                                                            {{ $storage->storage }} GB
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                            </li>

                                                            <li>
                                                                <img src="{{ asset('web/vnet/images/check-mark-green.png') }}" alt="#">
                                                                <b>Storage - </b>
                                                                <select class="storage-dropdown" id="storageDropdownlrd"></select>
                                                            </li>

                                                            <div id="parentChildrenContainerlrd">
                                                                <!-- Dynamic Parent & Children Dropdowns will be appended here -->
                                                            </div>
                                                        @endif
                                                        {{-- @if (isset($plan->dynamic_plan_details) &&
                                                                is_array($plan->dynamic_plan_details) &&
                                                                count($plan->dynamic_plan_details) > 0)
                                                            @foreach ($plan->dynamic_plan_details as $detail)
                                                                <li>
                                                                    <img src="{{ asset('web/vnet/images/check-mark-green.png') }}"
                                                                        alt="#">
                                                                    {{ Str::upper($detail->name) }} -
                                                                    @php
                                                                        $slug = Str::slug($detail->name, '-');
                                                                    @endphp
                                                                    <select
                                                                        class="{{ $slug }}-dropdown common-dropdown-lrd"
                                                                        id="{{ $slug }}-dropdown">
                                                                        @foreach ($detail->submenus as $submenu)
                                                                            <option value="{{ $submenu->name }}"
                                                                                data-price="{{ $submenu->price }}">
                                                                                {{ $submenu->name }}
                                                                            </option>
                                                                        @endforeach
                                                                    </select>
                                                                </li>
                                                            @endforeach
                                                        @endif --}}
                                                        {{-- specification --}}
                                                        @foreach ($plan->specifications as $specification)
                                                            <li class="d-flex justify-content-between">
                                                                <span class="d-flex specification_name"><img
                                                                        src="{{ asset('web/vnet/images/check-mark-green.png') }}"
                                                                        alt="# ">
                                                                    {{ $specification->name ?? '' }}</span>
                                                                @if ($specification->note)
                                                                    <span class="hover_me_for_tooltip"><i
                                                                            class="fa fa-question-circle"
                                                                            aria-hidden="true"></i>
                                                                        <span
                                                                            class="specToolTip">{{ $specification->note ?? '' }}</span>
                                                                    </span>
                                                                @endif
                                                            </li>
                                                        @endforeach
                                                    </ul>
                                                    <a href="javascript:void(0)" class="subpage_explore">Explore
                                                        More</a>
                                                </div>
                                                <div class="ptable-features ptable-description">
                                                    <div class="subpage-exp-content">
                                                        <div class="explore-more-sec">
                                                            <div class="explore-more-content mb-15"
                                                                style="display: none;">
                                                                <ul class="subpage_exp_mt">
                                                                    <li class="d-flex justify-content-between">
                                                                        <span class="dropdown">
                                                                            <a class="d-flex specification_name dropbtn"
                                                                                style="color:black !important;"><img
                                                                                    src="{{ asset('web/vnet/images/share.png') }}"
                                                                                    alt="# ">Send to</a>
                                                                            <div class="dropdown-content"
                                                                                style="background-color: #ffffff !important;top: 28px !important;text-align:left;">
                                                                                {{-- <a href="https://wa.me/9173839999?text={{ urlencode($App_url . '/client/plan/plan/' . $plan->id) }}" target="_blank"><i class="fa fa-whatsapp mr-2" aria-hidden="true"></i> WhatsApp</a> --}}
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
                                                                                    data-html="true" title="Copied">
                                                                                    <i class="fa-solid fa-copy mr-2"
                                                                                        style="color:#ffad03"></i>
                                                                                    Copy Link
                                                                                </a>
                                                                            </div>
                                                                        </span>
                                                                    </li>
                                                                    <li class="d-flex justify-content-between">
                                                                        <a href="{{ $client_url }}/wishlist/{{ $plan->id }}"
                                                                            class="d-flex specification_name"><img
                                                                                src="{{ asset('web/vnet/images/save-instagram.png') }}"
                                                                                alt="# "> Save for Later</a>
                                                                    </li>
                                                                    <li class="d-flex justify-content-between">
                                                                        <a href="{{ route('download-plan', $plan->id) }}"
                                                                            target="_blank"class="d-flex specification_name"><img
                                                                                src="{{ asset('web/vnet/images/download.png') }}"
                                                                                alt="# "> Download PDF</a>
                                                                    </li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="compare">
                                                    <a class="btn-custom-primary btn-yellow"
                                                        href="{{ url('/client/plancomparison') }}?submenu_slug={{ $plan->submenu_slug }}"
                                                        target="_blank">View Detailed Feature</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <p class="text-center text-white mx-2">No Plans Found</p>
                            @endif

                            @if ($lru && !empty($lru->data))
                                @php
                                    $plansArray = $lru->data;

                                    usort($plansArray, function ($a, $b) {
                                        return $a->sorting_order <=> $b->sorting_order;
                                    });
                                    $plan = $plansArray[0];
                                @endphp

                                <div class="item unlimited" data-planid="{{ $plan->id }}"
                                    data-plan_type="{{ $plan->plan_type }}">
                                    <div class="ptable-item-lru" style="padding-left: 15px;">
                                        <div class="findServerLocs ptable-single match-height-item">
                                            <div class="ptable-header">
                                                <div class="ptable-title">
                                                    <h2> {{ $plan->plan_name ?? '' }} </h2>
                                                    @foreach ($plan->serverlocation as $list)
                                                        <input type="hidden"
                                                            name="{{ $list->server_location_country ?? '' }}"
                                                            class="serverlocs {{ $plan->plan_name ?? '' }}"
                                                            data-value="{{ $list->final_amount ?? '' }}"
                                                            data-per="{{ $list->percentage ?? '' }}"
                                                            data-grade="{{ $list->upgrade_downgrade ?? '' }}"
                                                            data-dis_per="{{ $plan->discount_percentage ?? '' }} ">
                                                    @endforeach
                                                </div>
                                            </div>
                                            <div class="price-middle-box">
                                                <div class="pricingbox">
                                                    <div class="plain">

                                                        <div class="dropdown">
                                                            <button class="dropdown-toggle plan-dropdown"
                                                                id="dropdownMenuButton" data-toggle="dropdown"
                                                                aria-haspopup="true" aria-expanded="false">
                                                                @foreach ($plan->plan_pricing as $key => $billingCycle)
                                                                    @if ($key == 0)
                                                                        <li class="dropdown-item"
                                                                            data-billingtext="{{ $billingCycle->Months ?? '' }}"
                                                                            data-prcentage="{{ $billingCycle->prcentage ?? '' }}"
                                                                            data-type="{{ $billingCycle->type ?? '' }}"
                                                                            data-amount="{{ $billingCycle->price ?? '' }}">
                                                                            <span class="d-block">
                                                                                {{ $billingCycle->Months ?? '' }}
                                                                                at
                                                                            </span>
                                                                            <span class="d-inline-block price_amount">
                                                                                {{ $billingCycle->price ?? '' }} ₹
                                                                            </span>
                                                                            <span> + GST </span>
                                                                        </li>
                                                                    @endif
                                                                @endforeach
                                                            </button>
                                                            <ul class="dropdown-menu"
                                                                aria-labelledby="dropdownMenuButton">
                                                                @foreach ($plan->plan_pricing as $billingCycle)
                                                                    <li class="dropdown-item subitems planPricelru"
                                                                        data-pid="{{ $billingCycle->id ?? '' }}"
                                                                        data-billingtext="{{ $billingCycle->Months ?? '' }}"
                                                                        data-prcentage="{{ $billingCycle->prcentage ?? '' }}"
                                                                        data-type="{{ $billingCycle->type ?? '' }}"
                                                                        data-amount="{{ $billingCycle->price ?? '' }}">
                                                                        <span class="d-block">
                                                                            {{ $billingCycle->Months ?? '' }} at
                                                                        </span>
                                                                        <span class="d-inline-block price_amount">
                                                                            {{ $billingCycle->price ?? '' }} ₹
                                                                        </span>
                                                                        <span> + GST</span>
                                                                    </li>
                                                                @endforeach
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            @if ($plan->plan_renewal)
                                                <p class="text-center"> {!! nl2br($plan->plan_renewal ?? '') !!} ₹ when you renew </p>
                                            @endif
                                            <div class="ptable-action add_to_cart">
                                                <a class="btnpurchase btn-custom-primary"> Add To Cart </a>
                                            </div>
                                            <div class="ptable-body match-height-item">
                                                {{-- Specifications --}}
                                                <div class="ptable-description">
                                                    <p>Specification</p>
                                                    <ul>
                                                        {{-- domain --}}
                                                        @if (isset($plan->domain_calc) && count($plan->domain_calc) > 0)
                                                            <li>
                                                                <img src="{{ asset('web/vnet/images/check-mark-green.png') }}"
                                                                    alt="#">
                                                                Domain -
                                                                <select class="domain-dropdown-lru">
                                                                    @foreach ($plan->domain_calc as $domain_calc)
                                                                        <option
                                                                            value="{{ $domain_calc->storage_price }}">
                                                                            {{ $domain_calc->storage == null ? '' : $domain_calc->storage }}
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                            </li>
                                                        @endif
                                                        {{-- storage --}}
                                                        @if (isset($plan->storage_calc) && count($plan->storage_calc) > 0)
                                                            <li>
                                                                <img src="{{ asset('web/vnet/images/check-mark-green.png') }}"
                                                                    alt="#">
                                                                Storage -
                                                                <select class="storage-dropdown-lru">
                                                                    @foreach ($plan->storage_calc as $storage_calc)
                                                                        <option value="{{ $storage_calc->price }}">
                                                                            {{ $storage_calc->storage == null ? '' : $storage_calc->storage . ' GB' }}
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                            </li>
                                                        @endif
                                                        @if (isset($plan->dynamic_plan_details) &&
                                                                is_array($plan->dynamic_plan_details) &&
                                                                count($plan->dynamic_plan_details) > 0)
                                                            @foreach ($plan->dynamic_plan_details as $detail)
                                                                <li>
                                                                    <img src="{{ asset('web/vnet/images/check-mark-green.png') }}"
                                                                        alt="#">
                                                                    {{ Str::upper($detail->name) }} -
                                                                    @php
                                                                        $slug = Str::slug($detail->name, '-');
                                                                    @endphp
                                                                    <select
                                                                        class="{{ $slug }}-dropdown common-dropdown"
                                                                        id="{{ $slug }}-dropdown">
                                                                        @foreach ($detail->submenus as $submenu)
                                                                            <option value="{{ $submenu->name }}"
                                                                                data-price="{{ $submenu->price }}">
                                                                                {{ $submenu->name }}
                                                                            </option>
                                                                        @endforeach
                                                                    </select>
                                                                </li>
                                                            @endforeach
                                                        @endif

                                                        {{-- specification --}}
                                                        @foreach ($plan->specifications as $specification)
                                                            <li class="d-flex justify-content-between">
                                                                <span class="d-flex specification_name"><img
                                                                        src="{{ asset('web/vnet/images/check-mark-green.png') }}"
                                                                        alt="# ">
                                                                    {{ $specification->name ?? '' }}</span>
                                                                @if ($specification->note)
                                                                    <span class="hover_me_for_tooltip"><i
                                                                            class="fa fa-question-circle"
                                                                            aria-hidden="true"></i>
                                                                        <span
                                                                            class="specToolTip">{{ $specification->note ?? '' }}</span>
                                                                    </span>
                                                                @endif
                                                            </li>
                                                        @endforeach
                                                    </ul>
                                                    <a href="javascript:void(0)" class="subpage_explore">Explore
                                                        More</a>
                                                </div>
                                                <div class="ptable-features ptable-description">
                                                    <div class="subpage-exp-content">
                                                        <div class="explore-more-sec">
                                                            <div class="explore-more-content mb-15"
                                                                style="display: none;">
                                                                <ul class="subpage_exp_mt">
                                                                    <li class="d-flex justify-content-between">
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
                                                                                    onclick="copyToClipboard('{{ $App_url }}client/plan/{{ $plan->id }}')"><i
                                                                                        class="fa-solid fa-copy  mr-2"style="color:#ffad03"></i>
                                                                                    Copy Link</a>
                                                                            </div>
                                                                        </span>
                                                                    </li>
                                                                    <li class="d-flex justify-content-between">
                                                                        <a href="{{ $client_url }}/wishlist/{{ $plan->id }}"
                                                                            class="d-flex specification_name"><img
                                                                                src="{{ asset('web/vnet/images/save-instagram.png') }}"
                                                                                alt="# "> Save for Later</a>
                                                                    </li>
                                                                    <li class="d-flex justify-content-between">
                                                                        <a href="{{ route('download-plan', $plan->id) }}"
                                                                            target="_blank"
                                                                            class="d-flex specification_name"><img
                                                                                src="{{ asset('web/vnet/images/download.png') }}"
                                                                                alt="# "> Download PDF</a>
                                                                    </li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="compare">
                                                    <a class="btn-custom-primary btn-yellow"
                                                        href="{{ url('/client/plancomparison') }}?submenu_slug={{ $plan->submenu_slug }}"
                                                        target="_blank">View Detailed Feature</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <p class="text-center text-white mx-2">No Plans Found</p>
                            @endif

                            @if ($lrp && !empty($lrp->data))
                                @php
                                    $plansArray = $lrp->data;

                                    usort($plansArray, function ($a, $b) {
                                        return $a->sorting_order <=> $b->sorting_order;
                                    });
                                    $plan = $plansArray[0];
                                @endphp

                                <div class="item panelwise" data-planid="{{ $plan->id }}"
                                    data-plan_type="{{ $plan->plan_type }}">
                                    <div class="ptable-item-lrp" style="padding-left: 15px;">
                                        <div class="findServerLocs ptable-single match-height-item">
                                            <div class="ptable-header">
                                                <div class="ptable-title">
                                                    <h2> {{ $plan->plan_name ?? '' }} </h2>
                                                    @foreach ($plan->serverlocation as $list)
                                                        <input type="hidden"
                                                            name="{{ $list->server_location_country ?? '' }}"
                                                            class="serverlocs {{ $plan->plan_name ?? '' }}"
                                                            data-value="{{ $list->final_amount ?? '' }}"
                                                            data-per="{{ $list->percentage ?? '' }}"
                                                            data-grade="{{ $list->upgrade_downgrade ?? '' }}"
                                                            data-dis_per="{{ $plan->discount_percentage ?? '' }} ">
                                                    @endforeach
                                                </div>
                                            </div>
                                            <div class="price-middle-box">
                                                <div class="pricingbox">
                                                    <div class="plain">

                                                        <div class="dropdown">
                                                            <button class="dropdown-toggle plan-dropdown"
                                                                id="dropdownMenuButton" data-toggle="dropdown"
                                                                aria-haspopup="true" aria-expanded="false">
                                                                @foreach ($plan->plan_pricing as $key => $billingCycle)
                                                                    @if ($key == 0)
                                                                        <li class="dropdown-item"
                                                                            data-billingtext="{{ $billingCycle->Months ?? '' }}"
                                                                            data-prcentage="{{ $billingCycle->prcentage ?? '' }}"
                                                                            data-type="{{ $billingCycle->type ?? '' }}"
                                                                            data-amount="{{ $billingCycle->price ?? '' }}">
                                                                            <span class="d-block">
                                                                                {{ $billingCycle->Months ?? '' }}
                                                                                at
                                                                            </span>
                                                                            <span class="d-inline-block price_amount">
                                                                                {{ $billingCycle->price ?? '' }} ₹
                                                                            </span>
                                                                            <span> + GST </span>
                                                                        </li>
                                                                    @endif
                                                                @endforeach
                                                            </button>
                                                            <ul class="dropdown-menu"
                                                                aria-labelledby="dropdownMenuButton">
                                                                @foreach ($plan->plan_pricing as $billingCycle)
                                                                    <li class="dropdown-item subitems planPricelrp"
                                                                        data-pid="{{ $billingCycle->id ?? '' }}"
                                                                        data-billingtext="{{ $billingCycle->Months ?? '' }}"
                                                                        data-prcentage="{{ $billingCycle->prcentage ?? '' }}"
                                                                        data-type="{{ $billingCycle->type ?? '' }}"
                                                                        data-amount="{{ $billingCycle->price ?? '' }}">
                                                                        <span class="d-block">
                                                                            {{ $billingCycle->Months ?? '' }} at
                                                                        </span>
                                                                        <span class="d-inline-block price_amount">
                                                                            {{ $billingCycle->price ?? '' }} ₹
                                                                        </span>
                                                                        <span> + GST</span>
                                                                    </li>
                                                                @endforeach
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            @if ($plan->plan_renewal)
                                                <p class="text-center"> {!! nl2br($plan->plan_renewal ?? '') !!} ₹ when you renew </p>
                                            @endif
                                            <div class="ptable-action add_to_cart">
                                                <a class="btnpurchase btn-custom-primary"> Add To Cart </a>
                                            </div>
                                            <div class="ptable-body match-height-item">
                                                {{-- Specifications --}}
                                                <div class="ptable-description">
                                                    <p>Specification</p>
                                                    <ul>
                                                        {{-- panel --}}
                                                        @if (isset($plan->number_of_panel) && count($plan->number_of_panel) > 0)
                                                        <input type="hidden" name="valueofpanelropdown" class="valueofpanelropdown" id="valueofpanelropdown" value="{{ json_encode($plan->number_of_panel) }}">
                                                            <li>
                                                                <img src="{{ asset('web/vnet/images/check-mark-green.png') }}" alt="#">
                                                                <b>Panel - </b>
                                                                <select class="panelDropdownlrp" id="panelDropdownlrp">
                                                                    @foreach ($plan->number_of_panel as $index => $panel)
                                                                        <option value="{{ $panel->price }}" data-index="{{ $index }}">
                                                                            {{ $panel->number == null ? '' : $panel->number }}
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                            </li>
                                                            <div id="parentChildrenContainerlrp">
                                                                <!-- Dynamic Parent & Children Dropdowns will be appended here -->
                                                            </div>
                                                        @endif

                                                        {{-- domain --}}
                                                        {{-- @if (isset($plan->domain_calc) && count($plan->domain_calc) > 0)
                                                            <li>
                                                                <img src="{{ asset('web/vnet/images/check-mark-green.png') }}"
                                                                    alt="#">
                                                                Domain -
                                                                <select class="domain-dropdown-lru">
                                                                    @foreach ($plan->domain_calc as $domain_calc)
                                                                        <option
                                                                            value="{{ $domain_calc->storage_price }}">
                                                                            {{ $domain_calc->storage == null ? '' : $domain_calc->storage }}
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                            </li>
                                                        @endif --}}
                                                        {{-- storage --}}
                                                        {{-- @if (isset($plan->storage_calc) && count($plan->storage_calc) > 0)
                                                            <li>
                                                                <img src="{{ asset('web/vnet/images/check-mark-green.png') }}"
                                                                    alt="#">
                                                                Storage -
                                                                <select class="storage-dropdown-lru">
                                                                    @foreach ($plan->storage_calc as $storage_calc)
                                                                        <option value="{{ $storage_calc->price }}">
                                                                            {{ $storage_calc->storage == null ? '' : $storage_calc->storage . ' GB' }}
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                            </li>
                                                        @endif --}}
                                                        {{-- subdomain --}}
                                                        @if (isset($plan->subdomain) && count($plan->subdomain) > 0)
                                                            <li>
                                                                <img src="{{ asset('web/vnet/images/check-mark-green.png') }}"
                                                                    alt="#">
                                                                Subdomain -
                                                                <select class="storage-dropdown-lru">
                                                                    @foreach ($plan->subdomain as $subdomains)
                                                                        <!-- Outer array -->
                                                                        @foreach ($subdomains as $subdomain)
                                                                            <!-- Inner array -->
                                                                            <option
                                                                                value="{{ $subdomain->subdomain }}">
                                                                                {{ $subdomain->subdomain ?? '' }}
                                                                            </option>
                                                                        @endforeach
                                                                    @endforeach
                                                                </select>
                                                            </li>
                                                        @endif



                                                        {{-- @if (isset($plan->dynamic_plan_details) &&
                                                                is_array($plan->dynamic_plan_details) &&
                                                                count($plan->dynamic_plan_details) > 0)
                                                            @foreach ($plan->dynamic_plan_details as $detail)
                                                                <li>
                                                                    <img src="{{ asset('web/vnet/images/check-mark-green.png') }}"
                                                                        alt="#">
                                                                    {{ Str::upper($detail->name) }} -
                                                                    @php
                                                                        $slug = Str::slug($detail->name, '-');
                                                                    @endphp
                                                                    <select
                                                                        class="{{ $slug }}-dropdown common-dropdown"
                                                                        id="{{ $slug }}-dropdown">
                                                                        @foreach ($detail->submenus as $submenu)
                                                                            <option value="{{ $submenu->name }}"
                                                                                data-price="{{ $submenu->price }}">
                                                                                {{ $submenu->name }}
                                                                            </option>
                                                                        @endforeach
                                                                    </select>
                                                                </li>
                                                            @endforeach
                                                        @endif --}}

                                                        {{-- specification --}}
                                                        @foreach ($plan->specifications as $specification)
                                                            <li class="d-flex justify-content-between">
                                                                <span class="d-flex specification_name"><img
                                                                        src="{{ asset('web/vnet/images/check-mark-green.png') }}"
                                                                        alt="# ">
                                                                    {{ $specification->name ?? '' }}</span>
                                                                @if ($specification->note)
                                                                    <span class="hover_me_for_tooltip"><i
                                                                            class="fa fa-question-circle"
                                                                            aria-hidden="true"></i>
                                                                        <span
                                                                            class="specToolTip">{{ $specification->note ?? '' }}</span>
                                                                    </span>
                                                                @endif
                                                            </li>
                                                        @endforeach

                                                    </ul>
                                                    <a href="javascript:void(0)" class="subpage_explore">Explore
                                                        More</a>
                                                </div>
                                                <div class="ptable-features ptable-description">
                                                    <div class="subpage-exp-content">
                                                        <div class="explore-more-sec">
                                                            <div class="explore-more-content mb-15"
                                                                style="display: none;">
                                                                <ul class="subpage_exp_mt">
                                                                    <li class="d-flex justify-content-between">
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
                                                                                    onclick="copyToClipboard('{{ $App_url }}client/plan/{{ $plan->id }}')"><i
                                                                                        class="fa-solid fa-copy  mr-2"style="color:#ffad03"></i>
                                                                                    Copy Link</a>
                                                                            </div>
                                                                        </span>
                                                                    </li>
                                                                    <li class="d-flex justify-content-between">
                                                                        <a href="{{ $client_url }}/wishlist/{{ $plan->id }}"
                                                                            class="d-flex specification_name"><img
                                                                                src="{{ asset('web/vnet/images/save-instagram.png') }}"
                                                                                alt="# "> Save for Later</a>
                                                                    </li>
                                                                    <li class="d-flex justify-content-between">
                                                                        <a href="{{ route('download-plan', $plan->id) }}"
                                                                            target="_blank"
                                                                            class="d-flex specification_name"><img
                                                                                src="{{ asset('web/vnet/images/download.png') }}"
                                                                                alt="# "> Download PDF</a>
                                                                    </li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="compare">
                                                    <a class="btn-custom-primary btn-yellow"
                                                        href="{{ url('/client/plancomparison') }}?submenu_slug={{ $plan->submenu_slug }}"
                                                        target="_blank">View Detailed Feature</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <p class="text-center text-white mx-2">No Plans Found</p>
                            @endif
                        </div>
                    </div>
                    {{-- End Of LRS --}}
                </div>
            </div>
        </div>
        {{-- end of container --}}
    </section>

    {{-- plan common feature start --}}
    <section class="plan_common_feature">
        <div class="container">
            <h3 class="text-capitalize text-center my-4 section-title">With All <span> {{ $name ?? '' }} </span>
                Plans You Get</h3>
            {{-- @if ($plan)
                @php
                    $i = 0; $j = 0;
                @endphp
                <div class="row all_features_row">
                    @foreach ($plan->features as $key => $value)
                        @if ($i < 4)
                            <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12">
                                <h4 class="all_features_title match-height-item">{{ str_replace("_"," ",$key) ?? '' }}</h4>
                                <ul class="all_features">
                                    @foreach ($value as $list)
                                        @if ($j < 5)
                                            <li>
                                                <img src="{{ asset('web/vnet/images/green_check-mark.png') }}" alt="# "> <span>{{ $list->name ?? '' }}</span>
                                                @if ($list->note)
                                                    <span class="hover_me_for_tooltip"><i class="fa fa-question-circle" aria-hidden="true"></i>
                                                        <span class="specToolTip">{{ $list->note ?? '' }}</span>
                                                    </span>
                                                @endif
                                            </li>
                                        @endif
                                        @php $j++; @endphp
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        @php $i++; $j = 0; @endphp
                    @endforeach
                </div>
                <button type="button" class="template-btn rounded-pill btn-custom-primary all_features_btn" data-bs-toggle="modal" data-bs-target="#exampleModal">
                    View All Details
                </button>
                popup for all common feature
                <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-xl modal-dialog-scrollable">
                        <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title all_features_popup_title" id="exampleModalLabel">All Feature of {{ $name ?? '' }}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row all_features_row">
                                @foreach ($plan->features as $key => $value)
                                    <div class="col-md-3">
                                        <h4 class="all_features_title match-height-item">{{ str_replace("_"," ",$key) ?? '' }}</h4>
                                        <ul class="all_features">
                                            @foreach ($value as $list)
                                                <li>
                                                    <img src="{{ asset('web/vnet/images/green_check-mark.png') }}" alt="# "> <span>{{ $list->name ?? '' }}</span>
                                                    @if ($list->note)
                                                        <span class="hover_me_for_tooltip"><i class="fa fa-question-circle" aria-hidden="true"></i>
                                                            <span class="specToolTip">{{ $list->note ?? '' }}</span>
                                                        </span>
                                                    @endif
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="template-btn rounded-pill btn-custom-primary all_features_btn" data-bs-dismiss="modal">Close</button>
                        </div>
                        </div>
                    </div>
                </div>
            @endif --}}
            @php
                $i = 0;
                $j = 0;
            @endphp
            <div class="row all_features_row">
                @foreach ($featureName as $key => $value)
                    @if ($i < 4)
                        <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12">
                            <h4 class="all_features_title match-height-item">{{ $value['feature_act_name'] ?? '' }}
                            </h4>
                            <ul class="all_features">
                                @foreach ($featureNote as $noteKey => $features)
                                    @if ($value['id'] === $features['id'])
                                        @php
                                            $featurename = $features['name'];
                                            $note = $features['note'];
                                        @endphp
                                        <li>
                                            <img src="{{ asset('web/vnet/images/green_check-mark.png') }}"
                                                alt="# "> <span
                                                class="span_weight">{{ $featurename ?? '' }}</span>
                                            @if ($note)
                                                <span class="hover_me_for_tooltip"><i class="fa fa-question-circle"
                                                        aria-hidden="true"></i>
                                                    <span class="specToolTip">{{ $note ?? '' }}</span>
                                                </span>
                                            @endif
                                        </li>
                                    @endif
                                    @php $j++; @endphp
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    @php
                        $i++;
                        $j = 0;
                    @endphp
                @endforeach
            </div>
            <button type="button" class="template-btn rounded-pill btn-custom-primary all_features_btn"
                data-bs-toggle="modal" data-bs-target="#exampleModal">
                View All Details
            </button>
            {{-- popup for all common feature --}}
            <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel"
                aria-hidden="true">
                <div class="modal-dialog modal-xl modal-dialog-scrollable">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title all_features_popup_title" id="exampleModalLabel">All Feature of
                                {{ $name ?? '' }}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row all_features_row">
                                @foreach ($featureName as $key => $value)
                                    <div class="col-md-3">
                                        <h4 class="all_features_title match-height-item">
                                            {{ $value['feature_act_name'] ?? '' }}</h4>
                                        <ul class="all_features">
                                            @foreach ($featureNote as $noteKey => $features)
                                                @if ($value['id'] === $features['id'])
                                                    @php
                                                        $featurename = $features['name'];
                                                        $note = $features['note'];
                                                    @endphp
                                                    <li>
                                                        <img src="{{ asset('web/vnet/images/green_check-mark.png') }}"
                                                            alt="# "> <span
                                                            class="span_weight">{{ $featurename ?? '' }}</span>
                                                        @if ($note)
                                                            <span class="hover_me_for_tooltip"><i
                                                                    class="fa fa-question-circle"
                                                                    aria-hidden="true"></i>
                                                                <span class="specToolTip">{{ $note ?? '' }}</span>
                                                            </span>
                                                        @endif
                                                    </li>
                                                @endif
                                            @endforeach
                                        </ul>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button"
                                class="template-btn rounded-pill btn-custom-primary all_features_btn"
                                data-bs-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    {{-- plan common feature end --}}

    {{-- VNET ASSURANCE strat --}}
    <section id="Technical-Specification-4" class="linux-reseller">
        <div class="container mainDescp">
            <div class="row text-center">
                <h3 class="section-title">{{ $single->assurance_title ?? '' }}
                    <span>{{ $single->assurance_orange_title ?? '' }}</span>
                </h3>
                <p class="text-center" data-aos="fade-left"> {!! nl2br($single->assurance_desc ?? '') !!}</p>
            </div>
            <div class="row mt-4">
                @foreach ($assurance as $tech)
                    <div class="col-md-6 col-lg-4 column">
                        <div class="card card1">
                            <div class="icon-wrapper">
                                <?php echo $tech->icon; ?>
                            </div>
                            <h3>{{ $tech->title }}</h3>
                            <div class="p_margin">
                                @foreach ($tech->VnetAssurancelist as $item)
                                    <p> <i class="fa fa-dot-circle-o circle_icon"></i>{!! nl2br($item->list) !!}</p>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

    </section>
    {{-- VNET ASSURANCE stop --}}

    <!--Technical Specs area start ss -->
    <section id="Technical-Specification" class="linux-reseller" style="background:#03234d;">
        <div class="container">
            <div class="row text-center">
                <div class="white-text">
                    <h3 class="section-title title-white" data-aos="fade-up"> {{ $single->technical_title ?? '' }}
                        <span>{{ $single->technical_orange_title ?? '' }}</span>
                    </h3>
                    <p class="text-center" data-aos="fade-left"> {!! nl2br($single->technical_desc ?? '') !!}</p>
                </div>
            </div>
            <div class="standard-features-row">
                <div class="row pt-5 row_gap">
                    @foreach ($technicals as $tech)
                        {{-- <div class="col-md-6 col-lg-4 column">
                            <div class="card card1">
                                <div class="icon-wrapper">
                                    <?php echo $tech->icon; ?>
                                </div>
                                <h3>{{ $tech->title }}</h3>
                                <div class="p_margin">
                                @foreach ($tech->techlist as $item)
                                    <p> <i class="fa fa-dot-circle-o circle_icon"></i>{{ $item->list }}</p>
                                @endforeach
                                </div>
                            </div>
                        </div> --}}
                        <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12 col-12 tech_mb" data-aos="fade-up"
                            data-aos-duration="1000">
                            <div class="our_box shadow match-height-item mb-45">
                                <h5 class="text-center"> {{ $tech->title }}</h5>
                                @foreach ($tech->techlist as $item)
                                    <ul class="tecnical_ul_ml">
                                        <li class="justify-content-flex-start circle_icon"> <?php echo $tech->icon; ?>
                                            <span>{{ $item->list }}</span>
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

    <!-- Features area start -->
    <section id="feature_area_13 section_padding_2">
        <div class="container">
            <div class="agenda">
                <div class="agenda-top mainDescp">
                    <h3 class="section-title text-center" data-aos="fade-up"> {{ $single->feature_title ?? '' }}
                        <span>{{ $single->feature_orange_title ?? '' }}</span>
                    </h3>
                    <p class="text-center mb-30" data-aos="fade-left"> {!! nl2br($single->feature_desc ?? '') !!}</p>
                </div>
                <div class="row">
                    @foreach ($multifeatures as $item)
                        <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6">
                            <div class="single_feature_item_12 match-height-item">
                                <div class="feature_icon">
                                    <?php echo $item->icon; ?>
                                </div>
                                <h3>{{ $item->title ?? '' }}</h3>
                                <p>{!! nl2br($item->desc ?? '') !!}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <!-- WHY CHOOSE -->
    <section id="data-security" class="why-choose-cloudy">
        <div class="container">
            <div class="data-security">
                <div class="text-center">
                    <h3 class="section-title " data-aos="fade-up"> {{ $single->why_vnet_title ?? '' }}
                        <span>{{ $single->why_vnet_orange_title ?? '' }}</span>
                    </h3>
                    <p data-aos="fade-left"> {!! nl2br($single->why_vnet_desc ?? '') !!}</p>
                </div>
                <div class="row boxes">
                    @foreach ($supports as $support)
                        <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6 col-12">
                            <div class="box-a box-a_i match-height-item">
                                <?php echo $support->icon; ?>
                                <h3>{{ $support->title ?? '' }}</h3>
                                <p> {!! nl2br($support->desc ?? '') !!}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <!--  Benefits of Hosting Linux Reseller  -->
    <section id="Benefits-linux-reseller">
        <div class="container">
            <div class="row ml-0">
                <div class="col-xl-12 text-center mb-4">
                    <div class="service-title">
                        <h3 class="section-title" data-aos="fade-up"> {{ $single->benefit_title ?? '' }}
                            <span>{{ $single->benefit_orange_title ?? '' }}</span>
                        </h3>
                        <p data-aos="fade-left"> {!! nl2br($single->benefit_desc ?? '') !!}</p>
                    </div>
                </div>
            </div>
            <div class="row ml-0">
                @foreach ($benefits as $benefit)
                    <div class="col-lg-4 col-md-6 text-center mb-3">
                        <div class="service-wrap shadow match-height-item">
                            <div class="service-icon">
                                <?php echo $benefit->icon; ?>
                            </div>
                            <h4>{{ $benefit->title ?? '' }}</h4>
                            <p>{!! nl2br($benefit->desc ?? '') !!}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!--24x7 ANYTIME SECTION -->
    <section id="design supoport-main" class=" expert-support-area">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-xl-7 col-lg-7 col-md-12 col-sm-12 text-left order-2 order-lg-1">
                    <div class="stats-text">
                        <div class="home-text" data-aos="fade-right">
                            <h3 class="section-title mt-3 mb-3 title-white support_24_h3">
                                {{ $single->support_title ?? '' }}
                                <span>{{ $single->support_orange_title ?? '' }}</span>
                            </h3>
                            <p class="sub-heading mb-3 text-justify support_24_p">{!! nl2br($single->support_desc ?? '') !!}
                            </p>
                            @foreach ($anytimes as $item)
                                <a href="{{ $item->link }}"
                                    class="expert-support-btn mb-2 support-btn talk btn-custom-primary btn-yellow text-center">
                                    <span class="mr-8"><?php echo $item->icon; ?></span> {{ $item->title ?? '' }}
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

    <!---- Faq strat-------------->
    <section class="FrequentlyAsked">
        <div class="container">
            <div class="row align-items-center justify-content-center">
                <div class="col-lg-12 col-sm-12 text-center">
                    <div class="home-text text-black">
                        <h3 class="section-title"><span>Frequently </span>Asked Questions</h3>
                    </div>
                </div>

            </div>

            <div class="row align-items-center">
                <div class="col-lg-12">
                    <div class="faq-col">
                        <ul class="accordion-list">
                            @foreach ($faqs as $key => $faq)
                                <li>
                                    <div class="toggle"> {{ $faq->question ?? '' }} <i
                                            class="fa fa-angle-down float-end"></i></div>
                                    <div class="answer">
                                        <p>{!! nl2br($faq->answer) !!}</p>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

</main>


@include('web.vnet.footer')

<!-- changeable -->
@include('web.custom.custom-link')
@include('web.custom.custom-script')

<!-- changeable ends -->

<script>
    //lrs plan dropdowns
    $(document).ready(function () {
        const StorageAndDomain = JSON.parse($('.valueofdomaindropdown').val());

        if (!StorageAndDomain || StorageAndDomain.length === 0) {
            console.error('StorageAndDomain data is empty or invalid!');
            return;
        }

        // Function to populate the domain dropdown
        function populateDomainDropdown(index) {
            const domainDropdown = $('#domainDropdownlrs');
            domainDropdown.empty();

            const selectedStorage = StorageAndDomain[index];
            if (selectedStorage && selectedStorage.afterFinalStorage) {
                $.each(selectedStorage.afterFinalStorage, function (i, item) {
                    domainDropdown.append(
                        $('<option>', {
                            class: 'domain_pricelrs',
                            value: item.price,
                            text: item.storage,
                            'data-price': item.price,
                        })
                    );
                });
            } else {
                console.warn('No afterFinalStorage data found for index:', index);
            }
        }

        // Function to dynamically create Parent & Children dropdowns
        function populateParentAndChildren(index) {
            const container = $('#parentChildrenContainer');
            container.empty(); // Clear existing content

            const selectedStorage = StorageAndDomain[index];
            const planName = selectedStorage && selectedStorage.plan_name && selectedStorage.plan_name.trim() !== "" ? selectedStorage.plan_name : "{{ $plan->plan_name ?? '' }}";
            $('.ptable-header .lrsplantitle h2').text(planName);
            if (selectedStorage && selectedStorage.parentAndChildren) {
                $.each(selectedStorage.parentAndChildren, function (i, parent) {
                    // Create a label and dropdown for each parent
                    const img = $('<img>', {
                        src: "{{ asset('web/vnet/images/check-mark-green.png') }}",
                        alt: '#',
                    });
                    const label = $('<span>').text(parent.name + ' - ');
                    const dropdown = $('<select>', {
                        class: 'children-dropdown',
                        id: `childrenDropdown_${parent.id}`,
                    });

                    // Populate the children dropdown
                    if (parent.children && parent.children.length > 0) {
                        $.each(parent.children, function (j, child) {
                            dropdown.append(
                                $('<option>', {
                                    value: child.price,
                                    text: child.name,
                                })
                            );
                        });
                    } else {
                        dropdown.append(
                            $('<option>', {
                                text: 'No children available',
                                disabled: true,
                            })
                        );
                    }

                    // Append the label and dropdown to the container
                    const listItem = $('<li>').append(img, label, dropdown);
                    container.append(listItem);
                });
            } else {
                console.warn('No parentAndChildren data found for index:', index);
            }
        }

        // Get the initially selected index and populate the dropdowns
        const initialIndex = $('#storageDropdownlrs option:selected').data('index');
        populateDomainDropdown(initialIndex);
        populateParentAndChildren(initialIndex);

        // Handle change event for the storage dropdown
        $('#storageDropdownlrs').on('change', function () {
            const selectedIndex = $(this).find('option:selected').data('index');
            populateDomainDropdown(selectedIndex);
            populateParentAndChildren(selectedIndex);
        });
    });

    //lrd plan dropdowns
    $(document).ready(function () {
        const StorageAndDomain = JSON.parse($('.valueofstoragedropdown').val());

        if (!StorageAndDomain || StorageAndDomain.length === 0) {
            console.error('StorageAndDomain data is empty or invalid!');
            return;
        }

        // Function to populate the domain dropdown
        function populateDomainDropdown(index) {
            const domainDropdown = $('#storageDropdownlrd');
            domainDropdown.empty();

            const selectedStorage = StorageAndDomain[index];
            if (selectedStorage && selectedStorage.afterFinalStorage) {
                $.each(selectedStorage.afterFinalStorage, function (i, item) {
                    domainDropdown.append(
                        $('<option>', {
                            class: 'storage_pricelrd',
                            value: item.price,
                            text: item.storage,
                            'data-price': item.price,
                        })
                    );
                });
            } else {
                console.warn('No afterFinalStorage data found for index:', index);
            }
        }

        // Function to dynamically create Parent & Children dropdowns
        function populateParentAndChildren(index) {
            const container = $('#parentChildrenContainerlrd');
            container.empty(); // Clear existing content

            const selectedStorage = StorageAndDomain[index];
            const planName = selectedStorage && selectedStorage.plan_name && selectedStorage.plan_name.trim() !== "" ? selectedStorage.plan_name : "{{ $plan->plan_name ?? '' }}";
            // $('.ptable-header .ptable-title h2').text(planName);
            if (selectedStorage && selectedStorage.parentAndChildren) {
                $.each(selectedStorage.parentAndChildren, function (i, parent) {
                    // Create a label and dropdown for each parent
                    const img = $('<img>', {
                        src: "{{ asset('web/vnet/images/check-mark-green.png') }}",
                        alt: '#',
                    });
                    const label = $('<span>').text(parent.name + ' - ');
                    const dropdown = $('<select>', {
                        class: 'children-dropdown-lrd',
                        id: `childrenDropdown_${parent.id}`,
                    });

                    // Populate the children dropdown
                    if (parent.children && parent.children.length > 0) {
                        $.each(parent.children, function (j, child) {
                            dropdown.append(
                                $('<option>', {
                                    value: child.price,
                                    text: child.name,
                                })
                            );
                        });
                    } else {
                        dropdown.append(
                            $('<option>', {
                                text: 'No children available',
                                disabled: true,
                            })
                        );
                    }

                    // Append the label and dropdown to the container
                    const listItem = $('<li>').append(img, label, dropdown);
                    container.append(listItem);
                });
            } else {
                console.warn('No parentAndChildren data found for index:', index);
            }
        }

        // Get the initially selected index and populate the dropdowns
        const initialIndex = $('#domainDropdownlrd option:selected').data('index');
        populateDomainDropdown(initialIndex);
        populateParentAndChildren(initialIndex);

        // Handle change event for the storage dropdown
        $('#domainDropdownlrd').on('change', function () {
            const selectedIndex = $(this).find('option:selected').data('index');
            populateDomainDropdown(selectedIndex);
            populateParentAndChildren(selectedIndex);
        });
    });

    //lrp plan dropdowns
    $(document).ready(function () {
        const StorageAndDomain = JSON.parse($('.valueofpanelropdown').val());

        if (!StorageAndDomain || StorageAndDomain.length === 0) {
            console.error('StorageAndDomain data is empty or invalid!');
            return;
        }

        // Function to dynamically create Parent & Children dropdowns
        function populateParentAndChildrenlrp(index) {
            const container = $('#parentChildrenContainerlrp');
            container.empty(); // Clear existing content

            const selectedStorage = StorageAndDomain[index];
            const planName = selectedStorage && selectedStorage.plan_name && selectedStorage.plan_name.trim() !== "" ? selectedStorage.plan_name : "{{ $plan->plan_name ?? '' }}";

            // $('.ptable-header .ptable-title h2').text(planName);
            if (selectedStorage && selectedStorage.parentAndChildren) {
                $.each(selectedStorage.parentAndChildren, function (i, parent) {
                    // Create a label and dropdown for each parent
                    const img = $('<img>', {
                        src: "{{ asset('web/vnet/images/check-mark-green.png') }}",
                        alt: '#',
                    });
                    const label = $('<span>').text(parent.name + ' - ');
                    const dropdown = $('<select>', {
                        class: 'children-dropdown-lrp',
                        id: `childrenDropdown_${parent.id}`,
                    });

                    // Populate the children dropdown
                    if (parent.children && parent.children.length > 0) {
                        $.each(parent.children, function (j, child) {
                            dropdown.append(
                                $('<option>', {
                                    value: child.price,
                                    text: child.name,
                                })
                            );
                        });
                    } else {
                        dropdown.append(
                            $('<option>', {
                                text: 'No children available',
                                disabled: true,
                            })
                        );
                    }

                    // Append the label and dropdown to the container
                    const listItem = $('<li>').append(img, label, dropdown);
                    container.append(listItem);
                });
            } else {
                console.warn('No parentAndChildren data found for index:', index);
            }
        }

        // Get the initially selected index and populate the dropdowns
        const initialIndex = $('#panelDropdownlrp option:selected').data('index');
        // console.log('working');
        // populatepanelDropdown(initialIndex);
        populateParentAndChildrenlrp(initialIndex);

        // Handle change event for the storage dropdown
        $('#panelDropdownlrp').on('change', function () {
            const selectedIndex = $(this).find('option:selected').data('index');
            // populatepanelDropdown(selectedIndex);
            populateParentAndChildrenlrp(selectedIndex);
        });
    });
</script>

<script>
    //update price for lrs plan
    $(document).ready(function() {
        // Function to update pricing for the current plan
        function updatePlanPricingStorage($currentPlan) {
            // console.log('nice');
            var currentStoragePrice = parseFloat($currentPlan.find('#storageDropdownlrs').val());
            var domainPrice = parseFloat($currentPlan.find('#domainDropdownlrs option:selected').data('price')) || 0;
            var parentChildrenTotalPrice = 0;
            $currentPlan.find('#parentChildrenContainer .children-dropdown').each(function () {
                var selectedPrice = parseFloat($(this).find('option:selected').val()) || 0;
                parentChildrenTotalPrice += selectedPrice;
            });
            var dynamicPrices = 0;
            $currentPlan.find('.common-dropdown-lrs').each(function() {
                var selectedOption = $(this).find('option:selected');
                var dynamicPrice = parseFloat(selectedOption.data('price')) || 0;
                dynamicPrices += dynamicPrice;
            });
            // Loop through each billing cycle and update its total price
            $currentPlan.find('.planPricelrs').each(function() {
                var billingCycleText = $(this).data('billingtext') || '0';
                var type = $(this).data('type');
                var prcentage = $(this).data('prcentage');

                var checkedRadio = $('.country_radio_btn:checked');
                var selectedType = checkedRadio.data('type');
                var selectedPercentage = checkedRadio.data('percentage');

                var billingCyclePrice = parseFloat(billingCycleText.match(/\d+/)) || 0;
                var totalPrice = (currentStoragePrice + domainPrice + dynamicPrices + parentChildrenTotalPrice) * billingCyclePrice;
                // console.log(checkedRadio);
                if (type === 'downgrade') {
                    var discount = (totalPrice * prcentage) / 100; 
                    totalPrice -= discount;
                }if(type === 'upgrade'){
                    var discount = (totalPrice * prcentage) / 100; 
                    totalPrice += discount;
                }
                console.log(selectedType , selectedPercentage);
                if(selectedType == 'downgrade') {
                    var discount = (totalPrice * selectedPercentage) / 100;
                    totalPrice -= discount;
                }if(selectedType == 'upgrade') {
                    var discount = (totalPrice * selectedPercentage) / 100;
                    totalPrice += discount;
                }
                $(this).attr('data-amount', totalPrice.toFixed(2));
                $(this).find('.price_amount').text('₹' + totalPrice);
            });

            $(document).on('change', '.common-dropdown-lrs', function() {
                var $currentPlan = $(this).closest('.ptable-item-lrs');
                updatePlanPricingStorage($currentPlan);
            });
            // Update the currently selected (displayed) price in the dropdown button
            var selectedPrice = $currentPlan.find('.planPricelrs:first .price_amount').text();
            let finalprice = selectedPrice.replace(/[^\d.]/g, '');
            $currentPlan.find('.plan-dropdown .price_amount').text(selectedPrice);
            $currentPlan.find('.plan-dropdown .price_amount').attr('data-amount', finalprice);
            $currentPlan.find('.plan-dropdown .dropdown-item').attr('data-amount', finalprice);
            $currentPlan.find('.plan-dropdown .price_amount').attr('data-amount', finalprice);
        }

        // Apply the pricing logic to all plans on page load
        $('.ptable-item-lrs').each(function() {
            var $currentPlan = $(this);
            updatePlanPricingStorage($currentPlan);
        });
        $('.country_radio_btn').change(function() {
            $('.ptable-item-lrs').each(function() {
                var $currentPlan = $(this);
                updatePlanPricingStorage($currentPlan);
            });
        });
        // When the storage dropdown changes, update pricing
        $(document).on('change', '#storageDropdownlrs', function() {
            var $currentPlan = $(this).closest('.ptable-item-lrs');
            updatePlanPricingStorage($currentPlan);
        });

        $(document).on('change', '#domainDropdownlrs', function() {
            var $currentPlan = $(this).closest('.ptable-item-lrs');
            updatePlanPricingStorage($currentPlan);
        });
        $(document).on('change', '.children-dropdown', function() {
            var $currentPlan = $(this).closest('.ptable-item-lrs');
            updatePlanPricingStorage($currentPlan);
        });
    });

    //update price for lrd plan
    $(document).ready(function() {
        // Function to update pricing for the current plan
        function updatePlanPricing($currentPlan) {
            var currentStoragePrice = parseFloat($currentPlan.find('#storageDropdownlrd').val()) || 0;
            var domainPrice = parseFloat($currentPlan.find('#domainDropdownlrd').val()) || 0;
            var parentChildrenTotalPrice = 0;
            $currentPlan.find('#parentChildrenContainer .children-dropdown-lrd').each(function () {
                var selectedPrice = parseFloat($(this).find('option:selected').val()) || 0;
                parentChildrenTotalPrice += selectedPrice;
            });
            var dynamicPrices = 0;
            $currentPlan.find('.common-dropdown-lrd').each(function() {
                var selectedOption = $(this).find('option:selected');
                var dynamicPrice = parseFloat(selectedOption.data('price')) || 0;
                dynamicPrices += dynamicPrice;
            });
            // Loop through each billing cycle and update its total price
            $currentPlan.find('.planPricelrd').each(function() {
                var billingCycleText = $(this).data('billingtext') || '0';
                var type = $(this).data('type');
                var prcentage = $(this).data('prcentage');

                var checkedRadio = $('.country_radio_btn:checked');
                var selectedType = checkedRadio.data('type');
                var selectedPercentage = checkedRadio.data('percentage');

                var billingCyclePrice = parseFloat(billingCycleText.match(/\d+/)) || 0;
                var totalPrice = (dynamicPrices + currentStoragePrice + domainPrice + parentChildrenTotalPrice) * billingCyclePrice;
                if (type === 'downgrade') {
                    var discount = (totalPrice * prcentage) / 100;
                    totalPrice -= discount;
                }if(type === 'upgrade'){
                    var discount = (totalPrice * prcentage) / 100; 
                    totalPrice += discount;
                }
                if(selectedType == 'downgrade') {
                    var discount = (totalPrice * selectedPercentage) / 100;
                    totalPrice -= discount;
                }if(selectedType == 'upgrade') {
                    var discount = (totalPrice * selectedPercentage) / 100;
                    totalPrice += discount;
                }
                console.log('lrd price ' , dynamicPrices , currentStoragePrice , domainPrice , parentChildrenTotalPrice);
                $(this).attr('data-amount', totalPrice.toFixed(2));
                $(this).find('.price_amount').text('₹' + totalPrice);
            });

            // Update the currently selected (displayed) price in the dropdown button
            var selectedPrice = $currentPlan.find('.planPricelrd:first .price_amount').text();
            let finalprice = selectedPrice.replace(/[^\d.]/g, '');
            $currentPlan.find('.plan-dropdown .price_amount').text(selectedPrice);
            $currentPlan.find('.plan-dropdown .price_amount').attr('data-amount', finalprice);
            $currentPlan.find('.plan-dropdown .dropdown-item').attr('data-amount', finalprice);
            $currentPlan.find('.plan-dropdown .price_amount').attr('data-amount', finalprice);
        }

        // Apply the pricing logic to all plans on page load
        $('.ptable-item-lrd').each(function() {
            var $currentPlan = $(this);
            updatePlanPricing($currentPlan);
        });
        $(document).on('change', '.common-dropdown-lrd', function() {
            var $currentPlan = $(this).closest('.ptable-item-lrd');
            updatePlanPricing($currentPlan);
        });
        $('.country_radio_btn').change(function() {
            $('.ptable-item-lrd').each(function() {
                var $currentPlan = $(this);
                updatePlanPricing($currentPlan);
            });
        });

        // When the storage dropdown changes, update pricing
        $(document).on('change', '#storageDropdownlrd', function() {
            var $currentPlan = $(this).closest('.ptable-item-lrd');
            updatePlanPricing($currentPlan);
        });

        $(document).on('change', '#domainDropdownlrd', function() {
            var $currentPlan = $(this).closest('.ptable-item-lrd');
            updatePlanPricing($currentPlan);
        });
        
        $(document).on('change', '.children-dropdown-lrd', function() {
            var $currentPlan = $(this).closest('.ptable-item-lrd');
            updatePlanPricing($currentPlan);
        });
    });

    //update price for lru plan
    $(document).ready(function() {
        // Function to update pricing for the current plan
        function updatePlanPricing($currentPlan) {
            // Get the domain price and storage price within the current plan
            var domainPrice = parseFloat($currentPlan.find('.domain-dropdown-lru').val()) || 0;
            var storagePrice = parseFloat($currentPlan.find('.storage-dropdown-lru').val()) || 0;
            var dynamicPrices = 0;
            $currentPlan.find('.common-dropdown').each(function() {
                var selectedOption = $(this).find('option:selected');
                var dynamicPrice = parseFloat(selectedOption.data('price')) || 0;
                dynamicPrices += dynamicPrice;
            });
            var $planContainer = $currentPlan.closest('.item');

            $planContainer.find('.planPricelru').each(function() {
                var billingCycleText = $(this).data('billingtext') || '0';
                var type = $(this).data('type');
                var prcentage = $(this).data('prcentage');

                var billingCyclePrice = parseFloat(billingCycleText.match(/\d+/)) || 0;
                var totalPrice = (storagePrice + domainPrice + dynamicPrices) * billingCyclePrice;
                if (type === 'downgrade') {
                    var discount = (totalPrice * prcentage) / 100; // Calculate the discount amount
                    totalPrice -= discount; // Apply the discount
                }
                $(this).attr('data-amount', totalPrice.toFixed(2));
                $(this).find('.price_amount').text('₹' + totalPrice);
            });
            var selectedPrice = $planContainer.find('.planPricelru:first .price_amount').text();
            $planContainer.find('.plan-dropdown .price_amount').text(selectedPrice);
            let finalprice = selectedPrice.replace(/[^\d.]/g, '');
            $currentPlan.find('.plan-dropdown .price_amount').text(selectedPrice);
            $currentPlan.find('.plan-dropdown .price_amount').attr('data-amount', finalprice);
            $currentPlan.find('.plan-dropdown .dropdown-item').attr('data-amount', finalprice);
            $currentPlan.find('.plan-dropdown .price_amount').attr('data-amount', finalprice);
        }
        $('.ptable-item-lru').each(function() {
            var $currentPlan = $(this);
            updatePlanPricing($currentPlan);
        });
        // When the storage dropdown changes, update pricing
        $(document).on('change', '.domain-dropdown-lru', function() {
            var $currentPlan = $(this).closest('.ptable-item-lru');
            updatePlanPricing($currentPlan);
        });
        $(document).on('change', '.common-dropdown', function() { // Use common class here
            var $currentPlan = $(this).closest('.ptable-item-lru');
            updatePlanPricing($currentPlan);
        });
        $(document).on('change', '.storage-dropdown-lru', function() {
            var $currentPlan = $(this).closest('.ptable-item-lru');
            updatePlanPricing($currentPlan);
        });
    });

    //update price for lrp plan
    $(document).ready(function() {
        // Function to update pricing for the current plan
        function updatePlanPricing($currentPlan) {
            var currentStoragePrice = parseFloat($currentPlan.find('#panelDropdownlrp').val());
            var domainPrice = parseFloat($currentPlan.find('.storage_pricelrd').val()) || 0;
            var parentChildrenTotalPrice = 0;
            $currentPlan.find('#parentChildrenContainer .children-dropdown-lrp').each(function () {
                var selectedPrice = parseFloat($(this).find('option:selected').val()) || 0;
                parentChildrenTotalPrice += selectedPrice;
            });
            // Loop through each billing cycle and update its total price
            $currentPlan.find('.planPricelrp').each(function() {
                var billingCycleText = $(this).data('billingtext') || '0';
                var type = $(this).data('type');
                var prcentage = $(this).data('prcentage');

                var checkedRadio = $('.country_radio_btn:checked');
                var selectedType = checkedRadio.data('type');
                var selectedPercentage = checkedRadio.data('percentage');

                var billingCyclePrice = parseFloat(billingCycleText.match(/\d+/)) || 0;
                var totalPrice = (currentStoragePrice + domainPrice + parentChildrenTotalPrice) * billingCyclePrice;
                if (type === 'downgrade') {
                    var discount = (totalPrice * prcentage) / 100;
                    totalPrice -= discount;
                }if(type === 'upgrade'){
                    var discount = (totalPrice * prcentage) / 100; 
                    totalPrice += discount;
                }
                if(selectedType == 'downgrade') {
                    var discount = (totalPrice * selectedPercentage) / 100;
                    totalPrice -= discount;
                }if(selectedType == 'upgrade') {
                    var discount = (totalPrice * selectedPercentage) / 100;
                    totalPrice += discount;
                }
                // console.log('lrp price ' , totalPrice);
                $(this).attr('data-amount', totalPrice.toFixed(2));
                $(this).find('.price_amount').text('₹' + totalPrice);
            });

            // Update the currently selected (displayed) price in the dropdown button
            var selectedPrice = $currentPlan.find('.planPricelrp:first .price_amount').text();
            let finalprice = selectedPrice.replace(/[^\d.]/g, '');
            $currentPlan.find('.plan-dropdown .price_amount').text(selectedPrice);
            $currentPlan.find('.plan-dropdown .price_amount').attr('data-amount', finalprice);
            $currentPlan.find('.plan-dropdown .dropdown-item').attr('data-amount', finalprice);
            $currentPlan.find('.plan-dropdown .price_amount').attr('data-amount', finalprice);
        }

        // Apply the pricing logic to all plans on page load
        $('.ptable-item-lrp').each(function() {
            var $currentPlan = $(this);
            updatePlanPricing($currentPlan);
        });
        // $(document).on('change', '.common-dropdown-lrd', function() {
        //     var $currentPlan = $(this).closest('.ptable-item-lrp');
        //     updatePlanPricing($currentPlan);
        // });
        $('.country_radio_btn').change(function() {
            $('.ptable-item-lrp').each(function() {
                var $currentPlan = $(this);
                updatePlanPricing($currentPlan);
            });
        });

        // When the storage dropdown changes, update pricing
        $(document).on('change', '#panelDropdownlrp', function() {
            var $currentPlan = $(this).closest('.ptable-item-lrp');
            updatePlanPricing($currentPlan);
        });
        
        $(document).on('change', '.children-dropdown-lrd', function() {
            var $currentPlan = $(this).closest('.ptable-item-lrp');
            updatePlanPricing($currentPlan);
        });
    });


    $(document).ready(function() {
        $('.accordion-list > li > .answer').hide();

        $('.accordion-list > li').click(function() {
            if ($(this).hasClass("active")) {
                $(this).removeClass("active").find(".answer").slideUp();
            } else {
                $(".accordion-list > li.active .answer").slideUp();
                $(".accordion-list > li.active").removeClass("active");
                $(this).addClass("active").find(".answer").slideDown();
            }
            return false;
        });

    });

    document.addEventListener("DOMContentLoaded", function() {
        const toggleElements = document.querySelectorAll(".toggle");

        toggleElements.forEach(function(toggleElement) {
            toggleElement.addEventListener("click", function() {
                // Find the Font Awesome icon inside the clicked element
                const iconElement = toggleElement.querySelector(".fa");

                // Toggle the icon by changing its class
                if (iconElement.classList.contains("fa-angle-down")) {
                    iconElement.classList.remove("fa-angle-down");
                    iconElement.classList.add("fa-angle-up");
                } else {
                    iconElement.classList.remove("fa-angle-up");
                    iconElement.classList.add("fa-angle-down");
                }
            });
        });
    });
    $(document).ready(function() {
        $('.btnpurchase').click(function() {
            const selectedCountry = $("input[name='server_location']:checked").data('country');
            console.log(selectedCountry);
            const planId = $(this).closest('.item').data('planid');
            console.log(planId);

            const $item = $(this).closest('.item');
            console.log($item);


            // First, try to get planPricelrs
            let selectedPlanPriceId = $item.find('.planPricelrs').data('pid');
            console.log(selectedPlanPriceId);


            // If planPricelrs doesn't have a value, fall back to planPricelrd
            if (!selectedPlanPriceId) {
                selectedPlanPriceId = $item.find('.planPricelrd').data('pid');
            }
            if (!selectedPlanPriceId) {
                selectedPlanPriceId = $item.find('.planPricelru').data('pid');
            }

            const support = false;
            console.log(support);

            const plan_type = $(this).closest('.item').data('plan_type');
            console.log(plan_type);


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
        // Initialize tooltips for all copy links
        $('.copy-link').tooltip({
            trigger: 'manual',
            placement: 'bottom' // Set to manual to control tooltip display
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
            $('#copy-link').attr('title', 'Copy Link').tooltip('hide');
        }, 2000);
    }
</script>
@include('web.vnet.vnet-script')
<script>
    $(document).ready(function() {
        // Function to handle tab clicks
        function handleTabClick(activeClass, removeClasses) {
            // Remove the active-card class and add remove-card class to all items first
            $('.item').each(function() {
                $(this).removeClass('active-card').addClass('remove-card');
            });

            // Then, add active-card to the specified items
            $('.item.' + activeClass).each(function() {
                $(this).removeClass('remove-card').addClass('active-card');
            });
        }

        $('#nav-space-wise-tab').click(function() {
            handleTabClick('spacewise', ['domainwise', 'unlimited']);
        });

        $('#nav-domain-wise-tab').click(function() {
            handleTabClick('domainwise', ['spacewise', 'unlimited']);
        });

        $('#nav-unlimited-tab').click(function() {
            handleTabClick('unlimited', ['spacewise', 'domainwise']);
        });
    });
</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
<script>
    let isCarouselDisabled = true; // Set to true to disable

    $('#pricecarousels').owlCarousel({
        navigation: false,
        autoplay: false,
        autoplayTimeout: 5000,
        loop: false,
        margin: 0,
        nav: false,
        dots: false,
        responsive: {
            0: {
                items: 1
            },
            480: {
                items: 1
            },
            640: {
                items: 1
            },
            768: {
                items: 2
            },
            991: {
                items: 2
            },
            1199: {
                items: 4
            },
        }
    });

    // Prevent scrolling by disabling navigation and dots
    $('#pricecarousels').on('click', '.owl-nav, .owl-dot', function(e) {
        if (isCarouselDisabled) {
            e.preventDefault(); // Prevent default action
        }
    });
</script>

<script>
    $(document).ready(function() {
        // Function to handle tab clicks
        function handleTabClick(activeClass, removeClasses) {
            // Remove the active-card class and add remove-card class to all items first
            $('.item').each(function() {
                $(this).removeClass('active-card').addClass('remove-card');
            });

            // Then, add active-card to the specified items
            $('.item.' + activeClass).each(function() {
                $(this).removeClass('remove-card').addClass('active-card');
            });
        }
        // Check the initial planName and set the active card accordingly
        var initialPlan = "{{ $planName }}";
        if (initialPlan === 'spacewise') {
            handleTabClick('spacewise', ['domainwise', 'unlimited']);
        } else if (initialPlan === 'domainwise') {
            handleTabClick('domainwise', ['spacewise', 'unlimited']);
        } else if (initialPlan === 'unlimited') {
            handleTabClick('unlimited', ['spacewise', 'domainwise']);
        }

        $('#nav-space-wise-tab').click(function() {
            handleTabClick('spacewise', ['domainwise', 'unlimited']);
        });

        $('#nav-domain-wise-tab').click(function() {
            handleTabClick('domainwise', ['spacewise', 'unlimited']);
        });

        $('#nav-unlimited-tab').click(function() {
            handleTabClick('unlimited', ['spacewise', 'domainwise']);
        });
    });
</script>

<script>
    // Initialize tooltips when the page is ready
    document.addEventListener('DOMContentLoaded', function() {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.forEach(function(tooltipTriggerEl) {
            new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });
</script>

<script>
    $(document).ready(function() {
        $('.nav-links').on('click', function(e) {
            e.preventDefault();
            var newIndex = $(this).data('target');
            $('#pricecarousels').trigger('to.owl.carousel', [newIndex, 300]);
            localStorage.setItem('carouselIndex', newIndex);
            var targetHref = $(this).closest('a').attr('href');
            setTimeout(() => {
                window.location.href = targetHref;
            }, 500);
        });
        if (targetIndex === '0') {
            $('#pricecarousels').trigger('to.owl.carousel', [0, 300]);
        }
    });

    function updateNavClass() {
        const nav = document.getElementById('dynamicNav');
        if (window.innerWidth <= 1500) {
            nav.classList.remove('container');
            nav.classList.add('container-fluid');
        } else {
            nav.classList.remove('container-fluid');
            nav.classList.add('container');
        }
    }
    updateNavClass();
    window.addEventListener('resize', updateNavClass);
</script>