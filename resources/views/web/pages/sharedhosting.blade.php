<?php

use App\Http\Controllers\StaticController;
use App\Models\SharedhostingFeature;
use Illuminate\Support\Env;

$client_url = Env::get('CLIENT_URL');
$App_url = Env::get('APP_URL');
$multifeatures = StaticController::fetchAllContent(new SharedhostingFeature(), 'FEATURE', $slug);
$supports = StaticController::fetchAllContent(new SharedhostingFeature(), 'SUPPORT', $slug);
$addons = StaticController::fetchAllContent(new SharedhostingFeature(), 'ADDON', $slug);
$includes = StaticController::fetchAllContent(new SharedhostingFeature(), 'INCLUDE', $slug);
$anytimes = StaticController::fetchAllContent(new SharedhostingFeature(), 'ANYTIME', $slug);
$migration = StaticController::fetchAllContent(new SharedhostingFeature(), 'MIGRATION', $slug);
$databse = StaticController::fetchAllContent(new SharedhostingFeature(), 'DATABASE', $slug);
$plans = StaticController::fetchplan($slug);
$submenufeature = StaticController::fetchSubmenuFeature($slug);
$faqs = StaticController::fetchFaqs($slug);
$banners = StaticController::fetchSliders('SHARED', $slug);
$about = StaticController::fetchAllContent(new SharedhostingFeature(), 'ABOUT', $slug);
$seoData = StaticController::fetchAllContent(new SharedhostingFeature(), 'SEO', $slug);
$assurance = StaticController::VnetAssurancelist('SHAREDHOSTING', $slug);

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
{{-- changeable --}}
@include('web.custom.custom-link')
{{-- changeable --}}
@include('web.vnet.vnet-links')
@include('web.vnet.navbar')
<main class="mainbody-area">
    <style>
        .assuranceDesc p,
        .featuresTopDesc p,
        .cloudFeturesMainhead p {
            text-align: center !important;
        }

        .pricing-web #dropdownMenuButton::after {
            background-image: url({{ asset('web/vnet/images/arrow-down-sign-to-navigate.png') }})
        }
    </style>
    {{-- content begin --}}

    {{-- Banner done --}}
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
    {{-- Banner End  --}}

    {{-- About product section done --}}
    <section id="about-section" class="about-section">
        <div class="makemoney">
            <div class="container">
                <div class="row align-items-center">
                    @foreach ($about as $item)
                        <div class="col-lg-12 d-flex flex_wrap">
                            <div class="col-xl-5 col-lg-5 col-md-12 col-sm-12 col-12 p-5 d-flex align-items-center"
                                data-aos="fade-right">
                                <img src="{{ asset('web/images/sharedhosting/' . $item->pic) }}"
                                    alt="aboutsharedhosting">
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
    </section>
    {{-- Banner Ends --}}

    {{-- Plan And Pricing Section done --}}
    <section class="offer-area price-area pt-90 pb-90">
        <div class="container">
            <div class="offer-body hosting-body">
                <div class="webtext text-center" data-aos="fade-up">
                    {{-- <h3 class="text-capitalize section-title title-white"> {{ $single->price_title ?? '' }} <span>
                            {{ $name ?? '' }}
                        </span> India </h3> --}}
                    <h3 class="text-capitalize section-title title-white"> {{ $single->price_title ?? '' }} <span>
                            {{ $single->price_orange_title ?? '' }}
                        </span> </h3>
                    <p> {!! nl2br($single->price_desc ?? '') !!}</p>
                </div>
                <div class="webtext text-center mt-4 country_radio" data-aos="fade-up">
                    <p class=" text-white font20 font-weight-500">Change Server Location</p>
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
                <div class="tab-price">
                    @if ($plans)
                        {{-- end of tab-menu --}}
                        <div class="pricing-table mt-4 pricing-web">
                            <div class="row">
                                @foreach ($plans->data as $plan)
                                    <div class="col-lg-3 col-md-6 mb-4">
                                        <div class="item" data-planid="{{ $plan->id }}"
                                            data-plan_type="{{ $plan->plan_type }}">
                                            <div class="ptable-item">
                                                <div class="findServerLocs ptable-single match-height-item">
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
                                                                    <button class="dropdown-toggle"
                                                                        id="dropdownMenuButton" data-toggle="dropdown"
                                                                        aria-haspopup="true" aria-expanded="false">
                                                                        @foreach ($plan->plan_pricing as $key => $billingCycle)
                                                                            @if ($key == 0)
                                                                                <li class="dropdown-item"
                                                                                    data-billingtext="{{ $billingCycle->Years ?? '' }}"
                                                                                    data-amount="{{ $billingCycle->price ?? '' }}">
                                                                                    <span class="d-block">
                                                                                        {{ $billingCycle->Years ?? '' }} at
                                                                                    </span>
                                                                                    <span
                                                                                        class="d-inline-block price_amount">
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
                                                                            <li class="dropdown-item subitems planPrice"
                                                                                data-pid="{{ $billingCycle->id ?? '' }}"
                                                                                data-billingtext="{{ $billingCycle->Years ?? '' }}"
                                                                                data-amount="{{ $billingCycle->price ?? '' }}">
                                                                                <span class="d-block">
                                                                                    {{ $billingCycle->Years ?? '' }} at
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
                                                        <p class="text-center"> {!! nl2br($plan->plan_renewal ?? '') !!} ₹ when you
                                                            renew </p>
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
                                                                @foreach ($plan->domain_calc as $domain_calc)
                                                                    <li>
                                                                        <img src="{{ asset('web/vnet/images/check-mark-green.png') }}"
                                                                            alt="# ">
                                                                            {{ $domain_calc->storage == null ? '' : 'Domain - ' . $domain_calc->storage }}
                                                                        </li>
                                                                    @endforeach
                                                                    {{-- storage --}}
                                                                    @foreach ($plan->storage_calc as $storage_calc)
                                                                        <li>
                                                                            <img src="{{ asset('web/vnet/images/check-mark-green.png') }}"
                                                                                alt="# ">
                                                                            {{ $storage_calc->storage == null ? '' : 'Storage - ' . $storage_calc->storage . ' GB' }}
                                                                        </li>
                                                                    @endforeach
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
                                                            {{-- <a href="javascript:void(0)" class="subpage_explore">Explore
                                                                More</a> --}}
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
                                                                                        {{-- <a href="javascript:void(0)"
                                                                                            onclick="copyToClipboard('{{ $App_url }}client/plan/{{ $plan->id }}')"><i
                                                                                                class="fa-solid fa-copy  mr-2"style="color:#ffad03"></i>
                                                                                            Copy Link</a> --}}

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
                                                        {{-- <button class="subpage-readmore-btn">Explore More</button> --}}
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
    {{-- Plan And Pricing Section End --}}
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
            <div class="row text-center assuranceDesc">
                <h3 class="section-title">{{ $single->assurance_title ?? '' }} <span>
                        {{ $single->assurance_orange_title ?? '' }}</span></h3>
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
    {{-- Feature Section End done --}}
    <section id="Technical-Specification-4">
        <div class="container">
            <div class="row featuresTopDesc" data-aos="fade-up">
                <h3 class="text-center section-title"> {{ $single->feature_title ?? '' }}
                    <span>{{ $single->feature_orange_title ?? '' }}</span>
                </h3>
                <p class="text-center">{!! nl2br($single->feature_desc ?? '') !!} </p>
            </div>
            <div>
                <div class="grid-x small-up-1 medium-up-2 large-up-2 grid-padding-x grid-padding-y">
                    @foreach ($multifeatures as $item)
                        <div class="cell mt-25">
                            <div class="left-section-icon hide-for-small-only">
                                <div class="icon-wrapper">
                                    <?php echo $item->icon; ?>
                                </div>
                            </div>
                            <div class="right-home-advantages">
                                <h3 class="alt-font font20 primary-text text-left font-weight-500">
                                    {{ $item->title ?? '' }}</h3>
                                <hr>
                                <div class="dark-gray-text font15  text-justify">{{ strip_tags($item->desc ?? '') }}
                                </div>
                            </div>

                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
    {{-- Feature Section End --}}

    {{-- MIGRATION --}}
    <section id="design supoport-main" class="design supoport-main">
        <div class="container">
            <div class="row align-items-center">
                @foreach ($migration as $mig)
                    <div class="col-xl-5 col-lg-5 col-md-12 col-sm-12 col-12 text-left" data-aos="fade-right">
                        <img src="{{ asset('web/images/sharedhosting/' . $mig->pic) }}" class="img-fluid"
                            alt="support">
                    </div>
                @endforeach
                @foreach ($migration as $mig)
                    <div class="col-xl-7 col-lg-7 col-md-12 col-sm-12 text-left" data-aos="fade-left">
                        <div class="stats-text">
                            <div class="home-text">
                                <h3 class="section-title white_text" data-aos="fade-up"> {{ $mig->title ?? '' }}
                                    <span> {{ $mig->orange_title ?? '' }}</span>
                                </h3>
                                <p class="para">{!! nl2br($mig->desc) !!}</p>
                                <a href="{{ $mig->link ?? '' }}"><button
                                        class="talk btn-custom-primary btn-yellow">Call
                                        us</button></a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    {{-- END MIGRATION --}}

    {{-- POPULAR DATABASE --}}
    <section class="services advantages" id="databese">
        <div class="container">
            <div class="section-header">
                <h3 class="section-title" data-aos="fade-up"> {{ $single->database_title ?? '' }} <span>
                        {{ $single->database_orange_title ?? '' }}</span></h3>
                <p data-aos="fade-left"> {!! nl2br($single->database_desc ?? '') !!}</p>
            </div>
            <div class="row boxes">
                @foreach ($databse as $data)
                    <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12 col-12">
                        <div class="box-a match-height-item">
                            <img class="mb-30" src="{{ asset('web/images/sharedhosting/' . $data->pic) }}"
                                alt="not found">
                            <h3>{{ $data->title }}</h3>
                            <p>{!! nl2br($data->desc) !!}
                                {{-- <span id="dots" style="display: none;">...</span>
                            <span id="more">erisque enim ligula venenatis dolor. </span> --}}
                            </p>
                            {{-- <button onclick="myFunction()" id="myBtn"
                            class="talk btn-custom-primary btn-yellow mt-3">Read more</button> --}}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    {{-- END POPULAR DATABASE --}}

    {{-- ADDON | Benefit CARD ENDED --}}
    <section id="cloud-feature" class="private-cloud-feature">
        <div class="container">
            <div class="services-container">
                <div class="inner-width cloudFeturesMainhead">
                    <h3 class="text-center section-title">{{ $single->addon_title ?? '' }}<span>
                            {{ $single->addon_orange_title ?? '' }}
                        </span>
                    </h3>
                    <p class="text-center"> {!! nl2br($single->addon_desc ?? '') !!} </p>
                </div>
                <div class="row mt-5">
                    @foreach ($addons as $item)
                        <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12 col-12">
                            <div class="single_feature_item_2 match-height-item">
                                <div class="feature_icon d-flex align-items-center justify-content-center">
                                    <?php echo $item->icon; ?>
                                </div>
                                <h3> {{ $item->title ?? '' }}</h3>
                                <p>{!! nl2br($item->desc ?? '') !!}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
    {{-- ADDON | Benefit CARD ENDED --}}

    {{-- INCORPORATES  --}}
    <section id="Technical-Specification-2">
        <div class="container">
            <div class="agenda">
                <div class="agenda-top">
                    <h3 class="section-title">{{ $single->incorporate_title ?? '' }}
                        <span>{{ $single->incorporate_orange_title ?? '' }}</span>
                    </h3>
                </div>
            </div>
            {{-- <div class="lwt-col-2"> --}}
            <div class="row mt-3 ml-0" data-aos="fade-up">
                @foreach ($includes as $item)
                    <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
                        <div class="incorporatesbox shadow">
                            {{-- <div class="ouricon"> --}}
                            <img src="{{ asset('web/images/sharedhosting/' . $item->pic) }}" alt=" #">
                            {{-- </div> --}}
                            <h4>{{ $item->title }}</h4>
                        </div>
                    </div>
                @endforeach
            </div>
            {{-- </div> --}}
        </div>
    </section>
    {{-- INCORPORATES ENDS --}}
    {{-- Support Start --}}
    <section id="design supoport-main" class=" expert-support-area">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-xl-7 col-lg-7 col-md-12 col-sm-12 text-left order-2 order-lg-1">
                    <div class="stats-text">
                        <div class="home-text" data-aos="fade-right">
                            <h3 class="section-title title-white support_24_h3">{{ $single->support_title ?? '' }}
                                <span>{{ $single->support_orange_title ?? '' }} </span>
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

    {{-- Faq strat --}}
    <section class="FrequentlyAsked">
        <div class="container">
            <div class="row align-items-center justify-content-center">
                <div class="col-lg-12 col-sm-12 text-center">
                    <div class="home-text text-black">
                        <h3 class="section-title mb-5"><span>Frequently </span>Asked Questions</h3>
                    </div>
                </div>

            </div>
            <div class="row align-items-center">
                <div class="col-lg-12">
                    <div class="faq-col">
                        <ul class="accordion-list">
                            @foreach ($faqs as $key => $faq)
                                <li>
                                    <div class="toggle"> {{ $faq->question }} <i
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
    {{-- Faq stop --}}

    <script>
        $(document).ready(function() {
            $('#exploreMorebtn').on('click', function() {
                const icon = $(this).find('i');

                if (icon.hasClass('fa-angle-down')) {
                    icon.removeClass('fa-angle-down').addClass('fa-angle-up');
                } else {
                    icon.removeClass('fa-angle-up').addClass('fa-angle-down');
                }
            });
        });
    </script>
</main>
{{-- changeable --}}
@include('web.custom.custom-link')
{{-- changeable ends --}}
@include('web.vnet.footer')
{{-- changeable --}}
@include('web.custom.custom-script')
{{-- changeable ends --}}
@include('web.vnet.vnet-script')

<script>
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



    // document.querySelector('.subpage_explore.exploreicon').addEventListener('click', function() {
    //     const icon = this.querySelector('i');
    //     alert(icon);
    //     if (icon.classList.contains('fa-plus')) {
    //         icon.classList.remove('fa-plus');
    //         icon.classList.add('fa-minus');
    //     } else {
    //         icon.classList.remove('fa-minus');
    //         icon.classList.add('fa-plus');
    //     }
    // });




    // document.addEventListener("DOMContentLoaded", function() {
    //     const toggleElements = document.querySelectorAll(".toggle");

    //     toggleElements.forEach(function(toggleElement) {
    //         toggleElement.addEventListener("click", function() {
    //             // Find the Font Awesome icon inside the clicked element
    //             const iconElement = toggleElement.querySelector(".fa");

    //             // Toggle the icon by changing its class
    //             if (iconElement.classList.contains("fa-angle-down")) {
    //                 iconElement.classList.remove("fa-angle-down");
    //                 iconElement.classList.add("fa-angle-up");
    //             } else {
    //                 iconElement.classList.remove("fa-angle-up");
    //                 iconElement.classList.add("fa-angle-down");
    //             }
    //         });
    //     });
    // });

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
        })
    })

    // function copyToClipboard(text) {
    //     var textarea = document.createElement("textarea");
    //     textarea.textContent = text;
    //     textarea.style.position = "fixed"; // Prevent scrolling to bottom of page in MS Edge.
    //     document.body.appendChild(textarea);
    //     textarea.select();
    //     try {
    //         return document.execCommand("copy"); // Security exception may be thrown by some browsers.
    //     } catch (ex) {
    //         console.warn("Copy to clipboard failed.", ex);
    //         return false;
    //     } finally {
    //         document.body.removeChild(textarea);
    //     }
    // }


    // $(document).ready(function() {
    //     $('#copy-link').tooltip();
    // });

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
            $('#copy-link').attr('title', 'Copied').tooltip('hide');
        });
    }
</script>
