<?php

use App\Http\Controllers\StaticController;
use App\Models\WebhostingFeature;
use Illuminate\Support\Env;

$client_url = Env::get('CLIENT_URL');
$App_url = Env::get('APP_URL');
$multifeatures = StaticController::fetchAllContent(new WebhostingFeature(), 'FEATURE', $slug);
$supports = StaticController::fetchAllContent(new WebhostingFeature(), 'SUPPORT', $slug);
$includes = StaticController::fetchAllContent(new WebhostingFeature(), 'INCLUDE', $slug);
$anytimes = StaticController::fetchAllContent(new WebhostingFeature(), 'ANYTIME', $slug);
$faqs = StaticController::fetchFaqs($slug);
$sliders = StaticController::fetchSliders('WEB', $slug);
// dd($sliders);
$plans = StaticController::fetchplan($slug);
// dd($plans);
$submenufeature = StaticController::fetchSubmenuFeature($slug);
$technicals = StaticController::getTechList('WEB', $slug);
$migration = StaticController::fetchAllContent(new WebhostingFeature(), 'MIGRATION', $slug);
$benefits = StaticController::fetchAllContent(new WebhostingFeature(), 'BENEFITS', $slug);
$about = StaticController::fetchAllContent(new WebhostingFeature(), 'ABOUT', $slug);
$assurance = StaticController::VnetAssurancelist('WEBHOSTING', $slug);
$seoData = StaticController::fetchAllContent(new WebhostingFeature(), 'SEO', $slug);
$tempCountries = [];
$finalServerLocs = [];
$plan = [];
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
$feature = [];
$featureName = [];
$featureNote = [];

if ($submenufeature->data ?? '') {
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
        <x-page-open title="{{ $seo->title }} | VNET INDIA" description="{{ $seo->desc }}" image="https://vhmcs.vnetindia.com/logo/vnetcompanylogo.png" url="https://vnetindia.com/" />
    @else
        <x-page-open title="{{ $name }} | VNET INDIA" description="" image="https://vhmcs.vnetindia.com/logo/vnetcompanylogo.png" url="https://vnetindia.com/" />
    @endif
@endforeach
{{-- changeable --}}
@include('web.custom.custom-link')
{{-- changeable --}}
@include('web.vnet.vnet-links')
@include('web.vnet.navbar')

{{-- @dd($plans->data); --}}
{{-- main body area start --}}
<style>
    .slide__content--headings p {
        max-width: 60%;
        word-wrap: break-word;
        overflow-wrap: break-word;
    }
    .pricing-table .row {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        align-items: stretch; /* Ensures all child elements stretch to the same height */
    }

    .pricing-table .col-lg-3 {
        display: flex;
    }

    .ptable-item {
        display: flex;
        flex-direction: column;
        height: 100%; /* Ensures equal height */
    }

    .match-height-item {
        flex-grow: 1; /* Expands to fill available space */
        display: flex;
        flex-direction: column;
        justify-content: space-between; /* Keeps content spaced properly */
    }
    .pricing-table .row {
        display: flex;
        flex-wrap: wrap;
        justify-content: flex-start; /* Aligns cards from the start */
        align-items: stretch; /* Ensures all cards stretch to the same height */
    }


</style>
<main class="mainbody-area webHostingMain">
    {{-- banner area start --}}
    <section class="banner__slider">
        <div class="slider stick-dots">
            @if (count($sliders) > 0)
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
                            <h2 class="animated top-title" data-animation-in="fadeInUp" data-delay-in="0.3" style="font-size:1.5rem !important; font-weight:700 !important;">{{ $name }}</h2>
                            <p class="animated title" data-animation-in="fadeInUp" style="font-size:1.3rem !important; font-weight:600 !important;">Vnet | Best Hosting Provider</p>
                            <ul class="animated" data-animation-in="fadeInUp">
                                <li><i class="fa fa-check"></i> 9 Data Centres across 5 countries</li>
                                <li><i class="fa fa-check"></i> Quickest Response time - 15 minutes</li>
                                <li><i class="fa fa-check"></i> Multilingual support - 7+ Regional Languages</li>
                            </ul>
                            <a href="{{ url('/client/plancomparison') }}?submenu_slug={{ @lastSegment(request()->path()) }}" class="btn-light btn button-custom animated btn-custom-primary" data-animation-in="fadeInUp" target="_blank">Explore Plans</a>
                        </div>
                    </div>
                    <div class="slide__content_img slide__content_img_right col-xl-6 col-lg-6 col-md-6 col-sm-12 col" style="display: flex; justify-content:end;">
                        <img class="animated top-title" data-animation-in="fadeInRight" data-delay-in="0.3" src="{{ asset('web/home/images/web-migrations.png') }}" alt="Web Migrations">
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
    {{-- banne section ends --}}
    {{-- make money section starts --}}
    <section>
        <div class="makemoney">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-12 d-flex flex_wrap">
                        @foreach ($about as $item)
                            <div class="col-xl-5 col-lg-5 col-md-12 col-sm-12 col-12 d-flex align-items-center"
                                data-aos="fade-right">
                                <img src="{{ asset('web/images/webhosting/' . $item->pic) }}" alt="aboutwebhosting">
                            </div>
                            <div class="col-xl-7 col-lg-7 col-md-12 col-sm-12 col-12 p-5">
                                <h3 class="section-title" data-aos="fade-up"> {{ $item->title ?? '' }}<span>
                                        {{ $item->orange_title ?? '' }}</span></h3>
                                <p data-aos="fade-left"> {!! str($item->desc ?? '') !!}</p>
                            </div>
                            {{-- <div class="w-40 d-flex align-items-center" data-aos="fade-right">
                                <img src="{{ asset('web/images/webhosting/' . $item->pic) }}" alt="aboutwebhosting">
                            </div>
                            <div class="w-60 p-5">
                                <div class="w-100">
                                    @php
                                        $lastWord = explode(' ', $item->title);
                                        $title =  preg_replace('/\w+\s+\w+\s*$/', '', $item->title);
                                    @endphp
                                    <h3 class="section-title" data-aos="fade-up"> {{ $title ?? '' }}<span> {{ $lastWord[count($lastWord) - 2]}} {{ $lastWord[count($lastWord) - 1] ?? '' }}</span></h3>
                                    <p data-aos="fade-left"> {!! nl2br($item->desc ?? '') !!}</p>
                                </div>
                            </div> --}}
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>
    {{-- Vnet About stop --}}
    {{-- Pricing start --}}
    <section class="offer-area price-area pt-90 pb-90">
        <div class="container">
            <div class="offer-body hosting-body">
                <div class="webtext text-center" data-aos="fade-up">
                    <h3 class="text-capitalize section-title title-white"> {{ $single->price_title ?? '' }} <span>
                            {{ $single->price_orange_title ?? '' }} </span> </h3>
                    <p> {!! nl2br($single->price_desc ?? '') !!}</p>
                </div>
                <div class="webtext text-center mt-4 country_radio" data-aos="fade-up">
                    <p class="text-white font20 font-weight-500">Change Server Location</p>
                    <ul>
                        @foreach ($finalServerLocs as $i => $sl)
                            <li>
                                <input type="radio" class="country_radio_btn" name="server_location"
                                    id="sl{{ $i + 1 }}" <?php echo $sl->server_location_country == $sl->base_country ? 'checked' : ''; ?>
                                    data-country="{{ $sl->server_location_country }}"
                                    data-price="{{ $sl->final_amount }}" data-type="{{ $sl->upgrade_downgrade }}"
                                    data-percentage={{ $sl->percentage }} />
                                <label for="sl{{ $i + 1 }}"
                                    style="background-image: url('{{ $sl->flag }}')"
                                    title="{{ $sl->server_location_country }}"></label>
                            </li>
                        @endforeach
                    </ul>
                </div>
                <style>
                    .pricing-web #dropdownMenuButton::after {
                        background-image: url({{ asset('web/vnet/images/arrow-down-sign.png') }})
                    }
                </style>
                <div class="tab-price">
                    @if ($plans)
                        @php
                            $plansArray = $plans->data;

                            usort($plansArray, function ($a, $b) {
                                if (is_null($a->sorting_order) && is_null($b->sorting_order)) {
                                    return 0;
                                }
                                if (is_null($a->sorting_order)) {
                                    return 1;
                                }
                                if (is_null($b->sorting_order)) {
                                    return -1;
                                }

                                return $a->sorting_order <=> $b->sorting_order;
                            });
                        @endphp
                        {{-- end of tab-menu --}}
                        <div class="pricing-table mt-4 pricing-web">
                            <input type="hidden" name="webhostingplan" id="webhostingplan" value="webhostingplan">
                            <div class="row">
                                @foreach ($plansArray as $plan)
                                    <div class="col-lg-3 col-md-6 mb-4">
                                        <div class="item" data-planid="{{ $plan->id }}"
                                            data-plan_type="{{ $plan->plan_type }}">
                                            <div class="ptable-item">
                                                <div class="findServerLocs ptable-single match-height-item">
                                                    {{-- <span class="combo-offer">Combo</span> --}}
                                                    <span class="combo-offer combo">Combo </span>
                                                    <span class="comboToolTip combonote"> It is a long established fact
                                                        that a reader will be distracted by the readable content of a page
                                                        when looking at its layout.
                                                        The point of using Lorem Ipsum is that it has a more-or-less normal
                                                        distribution of letters,page when looking at its layout.
                                                        The point of using</span>
                                                    <a href="{{ url('/client/plan') }}/{{ $plan->id }}"
                                                        class="plantable-item w-100" data-animation-in="fadeInUp"
                                                        target="_blank">
                                                        <div class="ptable-header">
                                                            <div class="ptable-title">
                                                                <h2> {{ $plan->plan_name ?? '' }} </h2>
                                                                @foreach ($plan->serverlocation as $list)
                                                                    <input type="hidden"
                                                                        name="{{ $list->server_location_country ?? '' }}"
                                                                        class="serverlocs {{ $plan->plan_name ?? '' }}"
                                                                        data-value="{{ $list->final_amount ?? '' }}"
                                                                        data-per="{{ $list->percentage ?? '' }}"
                                                                        data-grade="{{ $list->upgrade_downgrade ?? '' }}">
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
                                                                                    data-billingtext="{{ $billingCycle->Years ?? '' }}"
                                                                                    data-amount="{{ $billingCycle->price ?? '' }}"
                                                                                    data-type="{{ $billingCycle->type ?? '' }}"
                                                                                    data-prcentage="{{ $billingCycle->prcentage ?? '' }}"
                                                                                    data-billing_discount="{{ $billingCycle->billing_discount ?? '' }}">
                                                                                    <span
                                                                                        class="d-block">{{ $billingCycle->Years ?? '' }}
                                                                                        at</span>
                                                                                    <span
                                                                                        class="d-inline-block price_amount">{{ $billingCycle->price ?? '' }}
                                                                                        ₹</span>
                                                                                    <span> + GST </span>
                                                                                </li>
                                                                            @endif
                                                                        @endforeach
                                                                    </button>
                                                                        <ul class="dropdown-menu"
                                                                            aria-labelledby="dropdownMenuButton">
                                                                            @foreach ($plan->plan_pricing as $key => $billingCycle)
                                                                                <li class="dropdown-item subitems planPrice"
                                                                                    data-pid="{{ $billingCycle->id ?? '' }}"
                                                                                    data-billingtext="{{ $billingCycle->Years ?? '' }}"
                                                                                    data-amount="{{ $billingCycle->price ?? '' }}"
                                                                                    data-type="{{ $billingCycle->type ?? '' }}"
                                                                                    data-prcentage="{{ $billingCycle->prcentage ?? '' }}"
                                                                                    @if ($key == 0) data-billing_discount="{{ $billingCycle->billing_discount ?? '' }}"
                                                                                    @else data-billing_discount="{{ $billingCycle->billing_discount ?? '' }}" @endif>
                                                                                    <span
                                                                                        class="d-block">{{ $billingCycle->Years ?? '' }}
                                                                                        at</span>
                                                                                    <span
                                                                                        class="d-inline-block price_amount">{{ $billingCycle->price ?? '' }}
                                                                                        ₹</span>
                                                                                    <span> + GST</span>
                                                                                </li>
                                                                            @endforeach
                                                                        </ul>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    @if ($plan->plan_renewal)
                                                        <p class="text-center"> {{ $plan->plan_renewal ?? '' }} ₹ when you
                                                            renew </p>
                                                    @endif
                                                    <div class="ptable-action add_to_cart">
                                                        <a class="btnpurchase btn-custom-primary"> Purchase Now </a>
                                                    </div>
                                                    <div class="ptable-body match-height-item">
                                                        {{-- Specifications --}}
                                                        <div class="ptable-description">
                                                            <p>Specification</p>
                                                            <ul>
                                                                {{-- domain --}}
                                                                @foreach ($plan->domain_calc as $domain_calc)
                                                                    <li>
                                                                        <input type="hidden" name="price" id="domain_price" class="domain_price" value="{{ $domain_calc->storage_price }}">
                                                                        <img src="{{ asset('web/vnet/images/check-mark-green.png') }}" alt="# ">
                                                                        {{ $domain_calc->storage == null ? '' : 'Domain - ' . $domain_calc->storage }}
                                                                    </li>
                                                                @endforeach
                                                                {{-- storage --}}
                                                                @if (isset($plan->storage_calc) && count($plan->storage_calc) > 0)
                                                                    <li>
                                                                        <img src="{{ asset('web/vnet/images/check-mark-green.png') }}" alt="#">
                                                                        Storage -
                                                                        <select class="storage-dropdown"
                                                                            id="storageDropdown" style="width: 85px">
                                                                            @foreach ($plan->storage_calc as $storage_calc)
                                                                                <option value="{{ $storage_calc->price }}">
                                                                                    {{ $storage_calc->storage == null ? '' : $storage_calc->storage }}
                                                                                </option>
                                                                            @endforeach
                                                                        </select>
                                                                    </li>
                                                                @endif
                                                                {{-- storage --}}
                                                                @if (isset($plan->number_of_db) && count($plan->number_of_db) > 0)
                                                                    <li>
                                                                        <img src="{{ asset('web/vnet/images/check-mark-green.png') }}" alt="#">
                                                                        No of Database -
                                                                        <select class="database-dropdown" id="dbDropdown">
                                                                            @foreach ($plan->number_of_db as $database)
                                                                                <option value="{{ $database }}"> {{ $database }}</option>
                                                                            @endforeach
                                                                        </select>
                                                                    </li>
                                                                @endif

                                                                {{-- specification --}}
                                                                @foreach ($plan->specifications as $specification)
                                                                    <li class="d-flex justify-content-between">
                                                                        <span class="d-flex specification_name">
                                                                            <img src="{{ asset('web/vnet/images/check-mark-green.png') }}" alt="# ">
                                                                            {{ $specification->name ?? '' }}
                                                                        </span>
                                                                        @if ($specification->note)
                                                                            <span class="hover_me_for_tooltip"><i class="fa fa-question-circle" aria-hidden="true"></i>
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
                                                                                            data-html="true"
                                                                                            title="Copied">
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
                                                        <div class="compare">
                                                            <a class="btn-custom-primary btn-yellow"
                                                                href="{{ url('/client/plancomparison') }}?submenu_slug={{ $plan->submenu_slug }}"
                                                                target="_blank">View Detailed Feature</a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        {{-- end of tab one --}}
                    @else
                        <p class="text-center text-white mx-2">No Plans Found</p>
                    @endif
                </div>
            </div>
        </div>
        {{-- end of container --}}
    </section>
    {{-- Pricing stop --}}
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
                                                <img src="{{ asset('web/vnet/images/green_check-mark.png') }}" alt="# "> <span class="span_weight">{{ $list->name ?? '' }}</span>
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
        <div class="container">
            <div class="row text-center">
                <h3 class="section-title">{{ $single->assurance_title ?? '' }}
                    <span>{{ $single->assurance_orange_title ?? '' }}</span>
                </h3>
                <p class="text-center" data-aos="fade-left"> {!! nl2br($single->assurance_desc ?? '') !!}</p>
            </div>
            <div class="row mt-4">
                @foreach ($assurance as $tech)
                    <div class="col-md-6 col-lg-4 column mt-15">
                        <div class="card card1">
                            <div class="icon-wrapper">
                                <?php echo $tech->icon; ?>
                            </div>
                            <h3>{{ $tech->title }}</h3>
                            <div class="p_margin">
                                @foreach ($tech->VnetAssurancelist as $item)
                                    <p> <i class="fa fa-dot-circle-o circle_icon"></i>{{ $item->list }}</p>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

    </section>
    {{-- VNET ASSURANCE stop --}}


    {{-- MIGRATION START --}}
    <!-- <section class="technical_specifications migrate-hosting bg-primary-gradient position-relative zindex-1" id="web_migration">
        <div class="container">
            <div class="row align-items-center">
                @foreach ($migration as $data)
                    <div class="col-xl-5 col-lg-5 col-md-12 col-sm-12 col-12 text-left order-2 order-lg-1">
                        <div class="migrate-content">
                                @php
                                    if ($data !== null) {
                                        $string = $data->title;
                                        $words = explode(' ', $string);

                                        // Get the first three words
                                        $firstThreeWords = implode(' ', array_slice($words, 0, 3));
                                        $string = $data->title;
                                        $words = explode(' ', $string);

                                        $remainingWords = implode(' ', array_slice($words, 3));
                                    } else {
                                        $firstThreeWords = '';
                                        $remainingWords = '';
                                    }

                                @endphp --}}
                                {{-- <h3 class="section-title title-white">{{ $firstThreeWords ?? '' }} <span> {{ $remainingWords ?? ''}} </span></h3> --}}
                                {{-- @php $lastWord = explode(" ", $data->title);
                                $title= preg_replace('/\W\w+\s*(\W*)$/', ' ', $data->title);
                                @endphp --}}
                                <h3 class="section-title title-white">{{ $data->title ?? '' }} <span>{{ $data->orange_title ?? '' }}</h3>
                                <p class="mb-50 text-white">{!! nl2br($data->desc ?? '') !!} </p>
                                <a href="{{ $data->link ?? '' }}"><button class="talk btn-custom-primary btn-yellow">Call
                                    us</button></a>
                            </div>
                        </div>
                        <div class="col-xl-7 col-lg-7 col-md-12 col-sm-12 text-left order-1 order-lg-2">
                            <div class="migrate-feature-img mb-5 mb-lg-0">
                                <img src="{{ asset('web/images/webhosting/' . $data->pic) }}" class="rounded"
                                    alt="">
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section> -->
    <section id="design supoport-main" class="design supoport-main">
        <div class="container">
            <div class="row align-items-center">
                @foreach ($migration as $mig)
                    <div class="col-xl-7 col-lg-7 col-md-12 col-sm-12 text-left" data-aos="fade-left">
                        <div class="stats-text">
                            <div class="home-text">

                                <h3 class="section-title title-white">{{ $mig->title ?? '' }}
                                    <span>{{ $mig->orange_title ?? '' }}
                                </h3>
                                <p class="mb-50 text-white">{!! nl2br($mig->desc ?? '') !!} </p>
                                <a href="{{ $mig->link ?? '' }}"><button
                                        class="talk btn-custom-primary btn-yellow">Call
                                        us</button></a>
                            </div>
                        </div>
                    </div>
                @endforeach
                @foreach ($migration as $mig)
                    <div class="col-xl-5 col-lg-5 col-md-12 col-sm-12 col-12 text-left" data-aos="fade-right">
                        <img src="{{ asset('web/images/webhosting/' . $mig->pic) }}" class="img-fluid"
                            alt="support">
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    {{-- MIGRATION END --}}

    {{-- Why Choose VNET area start --}}
    <section class="popular-product-area vnetarea vnet-sction" style="padding: 50px 0px 80px;">
        <div class="container">
            <h3 class="section-title">{{ $single->why_vnet_title ?? '' }} <span class="text-capitalize">
                    {{ $single->why_vnet_orange_title ?? '' }} </span> </h3>
            <center>
                {{-- <p>{{ $single->why_vnet_desc ?? '' }}</p> --}}
                <p>{!! nl2br($single->why_vnet_desc ?? '') !!}</p>
            </center>
            <div
                class="row row-cols-1 row-cols-sm-1 row-cols-md-2 row-cols-lg-2 row-cols-xxl-3 justify-content-center mt-5">
                @foreach ($supports as $item)
                    <div class="col">
                        <div class="why-vnet-hosting match-height-item">
                            <span class="why-vnet-img">
                                {!! nl2br($item->icon ?? '') !!}
                            </span>
                            <div class="why-vnet-content">
                                {{-- <h5> {{ $item->title ?? '' }}</h5> --}}
                                <h5>{!! nl2br($item->title ?? '') !!}</h5>
                                {{-- <p> {{ $item->desc ?? '' }}</p> --}}
                                <p> {!! nl2br($item->desc ?? '') !!}</p>
                            </div>
                        </div>
                    </div>
                @endforeach

            </div>
        </div>
    </section>
    {{-- Why Choose VNET area stop --}}
    {{-- Features strat --}}
    <section class="whyarewe"
        style="background:url({{ asset('web/home/images/blue-light-bg.png') }}) center no-repeat">
        <div class="container">
            <div class="white-text">

                <h3 class="text-white" data-aos="fade-up"> {{ $single->feature_title ?? '' }}<span>
                        {{ $single->feature_orange_title ?? '' }}</span></h3>

                <p data-aos="fade-right">{!! nl2br($single->feature_desc ?? '') !!} </p>

            </div>
            <div class="standard-features-row stdftrboxmain" data-aos="fade-up">
                <div class="row pt-5">
                    @foreach ($multifeatures as $item)
                        <div class="col-xl-3 col-lg-3 col-md-3 col-sm-6 col-12 box">
                            <div class="standard-features-col stdftrbox match-height-item">
                                <h3>{!! nl2br($item->icon ?? '') !!}</h3>
                                <h5>{{ $item->title ?? '' }} </h5>
                                <p class="text-white">{!! nl2br($item->desc ?? '') !!}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
    {{-- Features stop --}}
    {{-- DataCenter strat --}}
    <section class="oursuccess">
        <div class="container">
            <!-- @php
                if ($single !== null) {
                    $lastWord = explode(' ', $single->server_title);
                    $server_title = preg_replace('/\W\w+\s*(\W*)$/', '$1', $single->server_title);
                } else {
                    $lastWord = [];
                    $feature_title = '';
                }
            @endphp -->
            <h3 class="section-title" data-aos="fade-up"> {{ $single->server_title ?? '' }}<span>
                    {{ $single->server_orange_title ?? '' }}</span></h3>
            <p data-aos="fade-right">{!! nl2br($single->server_desc ?? '') !!} </p>
            {{-- <p data-aos="fade-right">{{ $single->server_desc ?? '' }}</p> --}}
            <div class="row mt-5 ml-0" data-aos="fade-up">
                @foreach ($includes as $item)
                    <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12 col-12 mb-4">
                        <div class="ourbox web-hosting-box shadow match-height-item">
                            <div class="ouricon"><img src="{{ asset('web/images/webhosting/' . $item->pic) }}"
                                    alt="#"></div>
                            <h4> {{ $item->title ?? '' }} </h4>
                            <p> {!! nl2br($item->desc ?? '') !!} </p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    {{-- DataCenter stop --}}
    {{-- Technical Specifications strat --}}
    <section class="technical_specifications" style="background:#03234d;">
        <div class="container">
            <div class="white-text">
                <h3 class="text-white section-title" data-aos="fade-up"> {{ $single->tech_title ?? '' }}<span>
                        {{ $single->tech_orange_title ?? '' }}</span></h3>
                <p data-aos="fade-right">{!! nl2br($single->tech_desc ?? '') !!} </p>
            </div>
            <div class="standard-features-row">
                <div class="row pt-5 row_gap">
                    @foreach ($technicals as $technical)
                        <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12 col-12 tech_mb" data-aos="fade-up"
                            data-aos-duration="1000">
                            <div class="our_box shadow match-height-item mb-45">
                                <h5 class="text-center"> {{ $technical->title }} </h5>
                                @foreach ($technical->techlist as $item)
                                    <ul class="tecnical_ul_ml">
                                        <li> <img src="{{ asset('web/images/webhosting/' . $item->pic) }}"
                                                alt="not found"> <span>{{ $item->list }}</span></li>
                                    </ul>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
    {{-- Technical Specifications stop --}}

    {{-- BENEFITS START --}}
    {{-- <section class="makemoney migration">
        <div class="container">
            <div class="row align-items-center">
                @foreach ($migration as $mig)
                <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                    <div class="makeleft">
                        <div class="makeleftimg" data-aos="fade-left">
                            <img src="{{ asset('web/images/webhosting/' . $mig->pic) }}" alt="web moigration">
                        </div>
                    </div>
                </div>
                @endforeach
                @foreach ($migration as $mig)
                <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12" data-aos="fade-right"
                    data-aos-duration="3000">
                    @php
                        $lastWord = explode(' ', $mig->title);
                        $mig_title = preg_replace('/\w+\s+\w+\s*$/', '', $mig->title);
                    @endphp
                    <h3 class="text-white section-title" data-aos="fade-up"> {{ $mig_title ?? '' }}<span>
                        {{ $lastWord[count($lastWord) - 2] ?? '' }}  {{ $lastWord[count($lastWord) - 1] ?? '' }}</span></h3>
                    <p>{{$mig->desc}} </p>
                    <div class="btnarea mt-25">
                        <a href="{{$mig->link}}" class="btn-custom-primary mr-10">Talk to our team</a>
                        <a href="{{$mig->link_one}}" class="btn-custom-primary mt-15">Contact Us</a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section> --}}

    <section class="benefits">
        <div class="makemoney">
            <div class="container">
                <div class="row align-items-center">
                    <h3 class="section-title text-center" data-aos="fade-up"> {{ $single->benefits_title ?? '' }}
                        <span> {{ $single->benefits_orange_title ?? '' }}</span>
                    </h3>
                    @foreach ($benefits as $benefit)
                        <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12" data-aos="fade-right"
                            data-aos-duration="3000">
                            <div class="benefitbox shadow match-height-item mt-3">
                                <div class="d-flex align-items-center">
                                    <div><img src="{{ asset('web/images/webhosting/' . $benefit->pic) }}"
                                            alt="web moigration"> </div>
                                    <div>
                                        <h6> {!! nl2br($benefit->desc ?? '') !!}</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
    {{-- BENEFITS END --}}

    {{-- What You Get --}}
    <section class="whyarewe support-row whyarewe_bg_color">
        <div class="container">
            <h3 class="section-title title-white">{{ $single->support_title ?? '' }} <span>
                    {{ $single->support_orange_title ?? '' }} </span></h3>
            {{-- <h3 class="section-title title-white" data-aos="fade-up"><span> {{ $support_title ?? '' }}</span> {{ $lastWord2[count($lastWord2) - 2] ?? '' }} {{ $lastWord2[count($lastWord2) - 1] ?? '' }} </h3>             --}}
            <div class="text-center text-white" data-aos="fade-down">{!! nl2br($single->support_desc ?? '') !!} </div>
            <div class="differraea">
                <div class="whyare-text">
                    <div class="row align-items-center ml-10">
                        <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12  order-2 order-lg-1">
                            <div class="row">

                                @foreach ($anytimes as $item)
                                    <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12 col-12 text-center"
                                        data-aos="fade-down" data-aos-duration="2000">
                                        <div class="support-col match-height-item">
                                            <a href="{{ $item->link ?? '' }}">
                                                {!! nl2br($item->icon ?? '') !!}
                                                <h4><span class="text-capitalize"> {{ $item->title ?? '' }}</span>
                                                </h4>
                                            </a>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12  order-1 order-lg-2 support_img_div">
                            <img src="{{ asset('web/vnet/images/support_customer_care.png') }}" alt="#"
                                data-aos="fade-left" data-aos-duration="2000">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    {{-- What You get stop --}}
    <div class="arrowSeperator">&nbsp;</div>
    {{-- Faq strat --}}
    <section class="advantages pt-90 pb-90" data-aos="fade-down" data-aos-duration="2000">
        <div class="container">
            <h3 class="section-title"> Frequently Asked <span> Questions </span> </h3>
            <p class="text-center"> Most common questions customers have and is useful to customers at all stages of
                the customer journey.
            </p>
            <div class="row pt-5">
                <div class="col-md-5" data-aos="fade-right">
                    <img src="{{ asset('web/vnet/images/faq-hosting.jpg') }}" alt="#" title="">
                </div>
                <div class="col-md-7" data-aos="fade-left">
                    <div class="faq-col">
                        {{-- <div class="accordion" id="faqAccordion">
                            <ul>
                                @foreach ($faqs as $key => $faq)
                                    <li itemscope itemprop="mainEntity">
                                        <div class="accordian-item">
                                            <div class="accordian-header" id="heading{{ $key }}">
                                                <div data-bs-toggle="collapse" class="toggle-acc collapsed"
                                                    type="button" data-bs-target="#faq{{ $faq->id }}"
                                                    aria-expanded="false" aria-controls="faq{{ $faq->id }}">
                                                    {{ $faq->question }}<i class="fas fa-chevron-down"></i>
                                                </div>
                                            </div>

                                            <div id="faq{{ $faq->id }}"
                                                aria-labelledby="heading{{ $key }}" class="collapse"
                                                data-bs-parent="#faqAccordion">
                                                <div class="accordion-body">
                                                    <p>
                                                        {!! $faq->answer !!}
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        </div> --}}
                        <ul class="accordion-list">
                            @foreach ($faqs as $key => $faq)
                                <li>
                                    <div class="toggle-acc"> {{ $faq->question }} <i
                                            class="fa fa-angle-down float-end"></i></div>
                                    <div class="answer">
                                        <p>{!! $faq->answer !!}</p>

                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    {{-- Faq stop --}}
</main>
{{-- changeable --}}
@include('web.custom.custom-link')
{{-- changeable ends --}}
{{-- changeable --}}
@include('web.vnet.footer')
@include('web.custom.custom-script')
@include('web.vnet.vnet-script')
{{-- changeable ends --}}
<script>
    $(document).ready(function() {
        // Function to update pricing for the current plan
        function updatePlanPricing($currentPlan) {
            var currentStoragePrice = parseFloat($currentPlan.find('#storageDropdown').val());
            var domainPrice = parseFloat($currentPlan.find('.domain_price').val()) || 0;
            var checkedRadio = $('.country_radio_btn:checked');
            var selectedType = checkedRadio.data('type');
            var selectedPercentage = checkedRadio.data('percentage');
            // console.log('Type:', selectedType);
            // console.log('Percentage:', selectedPercentage);

            $currentPlan.find('.planPrice').each(function() {
                var billingCycleText = $(this).data('billingtext') || '0';
                var type = $(this).data('type');
                var prcentage = $(this).data('prcentage');
                // console.log(type , prcentage);
                var billingCyclePrice = parseFloat(billingCycleText.match(/\d+/)) || 0;
                var totalPrice = (currentStoragePrice + domainPrice) * billingCyclePrice;
                // console.log(totalPrice);
                if (type === 'downgrade') {
                    // console.log(1);
                    var discount = (totalPrice * prcentage) /100;
                    totalPrice -= discount;
                }
                if (type == 'upgrade') {
                    console.log(2);
                    var discount = (totalPrice * prcentage) / 100;
                    totalPrice += discount;
                }
                if (type == 'none') {
                    totalPrice = totalPrice;
                }

                if(selectedType == 'downgrade') {
                    var discount = (totalPrice * selectedPercentage) / 100;
                    totalPrice -= discount;
                }if(selectedType == 'upgrade') {
                    var discount = (totalPrice * selectedPercentage) / 100;
                    totalPrice += discount;
                }
                // console.log(totalPrice);
                $(this).attr('data-amount', totalPrice);
                $(this).find('.price_amount').text('₹' + totalPrice);
            });
            var selectedPrice = $currentPlan.find('.planPrice:first .price_amount').text();
            $currentPlan.find('.plan-dropdown .price_amount').text(selectedPrice);
        }

        // Apply the pricing logic to all plans on page load
        $('.ptable-item').each(function() {
            var $currentPlan = $(this);
            updatePlanPricing($currentPlan);
        });

        // When the storage dropdown changes, update pricing
        $(document).on('change', '#storageDropdown', function() {
            var $currentPlan = $(this).closest('.ptable-item');
            updatePlanPricing($currentPlan);
        });

        // ServerLocation Change Than Use This Function
        // function updatePlanPricingServerLocation($currentPlan, selectedPercentage, selectedType) {
        //     var currentStoragePrice = parseFloat($currentPlan.find('#storageDropdown').val());
        //     var domainPrice = parseFloat($currentPlan.find('.domain_price').val()) || 0;


        //     // Loop through each billing cycle and update its total price
        //     $currentPlan.find('.planPrice').each(function() {
        //         var billingCycleText = $(this).data('billingtext') || '0';
        //         var type = selectedType;
        //         var prcentage = selectedPercentage;
        //         var billingCyclePrice = parseFloat(billingCycleText.match(/\d+/)) || 0;
        //         var plantype = $(this).data('type');
        //         var planprcentage = $(this).data('prcentage');


        //         var totalPrice = (currentStoragePrice + domainPrice) * billingCyclePrice;
        //         if (type === 'downgrade') {
        //             var discount = (totalPrice * prcentage) / 100; 
        //             totalPrice -= discount;
        //         }
        //         if (type == 'upgrade') {
        //             var discount = (totalPrice * prcentage) / 100;
        //             totalPrice += discount;
        //         }
        //         if (type == 'none') {
        //             totalPrice = totalPrice;
        //         }
        //         $(this).find('.price_amount').text('₹' + totalPrice);
        //     });

        //     // Update the currently selected (displayed) price in the dropdown button
        //     var selectedPrice = $currentPlan.find('.planPrice:first .price_amount').text();
        //     $currentPlan.find('.plan-dropdown .price_amount').text(selectedPrice);
        // }
        // ServerLocation Change Than Select This
        $('.country_radio_btn').change(function() {
            $('.ptable-item').each(function() {
                var $currentPlan = $(this);
                updatePlanPricing($currentPlan);
            });
        });

        $('.country_radio_btn').click(function() {
            // Get the data attributes from the selected radio button
            let selectedPercentage = $(this).data('percentage'); // Get percentage
            let selectedType = $(this).data('type'); // Get type

            $('.ptable-item').each(function() {
                var $currentPlan = $(this);
                console.log($currentPlan);
                updatePlanPricingServerLocation($currentPlan, selectedPercentage, selectedType);
            });

            $(document).on('change', '#storageDropdown', function() {
                var $currentPlan = $(this).closest('.ptable-item');
                updatePlanPricingServerLocation($currentPlan, selectedPercentage, selectedType)
            });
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
    document.addEventListener("DOMContentLoaded", function() {
        const toggleElements = document.querySelectorAll(".toggle-acc");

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
        });
    });

    $(document).ready(function() {
        $('.combo').click(function() {
            var combonote = $(this).closest('.ptable-single').find(".combonote");
            if (combonote.css('visibility') === 'hidden') {
                combonote.css('visibility', 'visible');
            } else {
                combonote.css('visibility', 'hidden');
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
