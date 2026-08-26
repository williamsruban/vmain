<?php

use App\Http\Controllers\StaticController;
use App\Models\HomepageFeature;

$products = StaticController::fetchAllContent(new HomepageFeature(), 'PRODUCT', 'home');
$features = StaticController::fetchAllContent(new HomepageFeature(), 'FEATURE', 'home');
$cpanels = StaticController::fetchAllContent(new HomepageFeature(), 'CPANEL', 'home');
$addons = StaticController::fetchAllContent(new HomepageFeature(), 'ADDON', 'home');
$promises = StaticController::fetchAllContent(new HomepageFeature(), 'PROMISE', 'home');
$testims = StaticController::fetchAllContent(new HomepageFeature(), 'TESTIM', 'home');
$globals = StaticController::fetchAllContent(new HomepageFeature(), 'GLOBAL', 'home');
$success = StaticController::fetchAllContent(new HomepageFeature(), 'SUCCESS', 'home');
$offers = StaticController::fetchAllContent(new HomepageFeature(), 'OFFER', 'home');
$differents = StaticController::fetchAllContent(new HomepageFeature(), 'DIFFERENT', 'home');
$money = StaticController::getMoneyList('HOME');
$migration = StaticController::fetchAllContent(new HomepageFeature(), 'MIGRATION', 'home');
$advantage = StaticController::fetchAllContent(new HomepageFeature(), 'ADVANTAGE', 'home');
$sliders = StaticController::fetchSliders('HOME', 'home');
$migration_slider = StaticController::fetchSliders('MIGRATEUS', 'home');
$general_faq = StaticController::fetchAllContent(new HomepageFeature(), 'GENERALFAQ', 'home');
$reguard_faq = StaticController::fetchAllContent(new HomepageFeature(), 'REGUARDFAQ', 'home');
$support_faq = StaticController::fetchAllContent(new HomepageFeature(), 'SUPPORTFAQ', 'home');
$why_us = StaticController::fetchAllContent(new HomepageFeature(), 'WHYCHOOSE', 'home');
$migrateus = StaticController::getMigrateUsList('HOME');
$seoData = StaticController::fetchAllContent(new HomepageFeature(), 'SEO', 'home');
?>
@foreach ($seoData as $seo)
    @if ($seo !== null)
        <x-page-open title="{{ $seo->title }}" description="{{ $seo->desc }}" image=""
            url="https://vnetindia.com/" />
    @else
        <x-page-open title="VNETINDIA HOSTING" description="" image="" url="https://vnetindia.com/" />
    @endif
@endforeach
{{-- changeable --}}
@include('web.custom.custom-link')
{{-- changeable --}}
@include('web.vnet.vnet-links')
@include('web.vnet.navbar')
{{-- main body area start --}}

<style>
    div.offerContain br {
        display: none;
    }

    div.offerContain p {
        text-align: justify;
    }

    div.webtext.text-center br {
        display: none;
    }

    div.webtext.text-center p {
        text-align: center;     
    }
    @media (max-width: 1079px) {
        .banner__slider .slider .slide__content_img.slide__content_img_right {
            right: -25% !important;
        }
    }
    
    @media (max-width: 768px) {
        .desktop-content { 
            display: none; 
        }
        
        .mobile-content {
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
            width: 100%;
            height: 52vh;
        }

        .mobile-content img {
            max-width: 100%;
            height: auto;
            display: block;
        }
    }

    @media (min-width: 769px) {
        .mobile-content {
            display: none;
        }
    }

</style>

{{-- @dd($why_us); --}}
<main class="mainbody-area homepageMain">
    {{-- banner area start --}}
    <section class="banner__slider">
        <div class="slider stick-dots">
            @if (count($sliders))
                @foreach ($sliders as $slide)
                <div class="slide" style="background: {{ $slide->bg_color ?? '' }} @if ($slide->slider_bg) url('{{ asset('web/images/slider/' . $slide->slider_bg) }}') @endif no-repeat center center; background-size: cover;">
    
                    <!-- Desktop Content -->
                    <div class="slide__content {{ $slide->text_position ?? 'slide__content__left' }} desktop-content">
                        <div class="slide__content--headings">
                            <h2 class="animated top-title" data-animation-in="fadeInUp" data-delay-in="0.3" style="color:{{ $slide->title_color ?? '#ffad33' }}; line-height: normal !important;">
                                {!! $slide->title ?? '' !!} 
                            </h2>
                            <p class="animated title" data-animation-in="fadeInUp" style="color:{{ $slide->sub_title_color ?? '#03234d' }};">
                                {{ $slide->subtitle ?? '' }}
                            </p>
                            
                            @if (!empty($slide->Sliderlist))
                                @php 
                                    $columns = $slide->column_number ?? 1;
                                    $itemsPerColumn = ceil(count($slide->Sliderlist) / $columns);
                                @endphp
                
                                <div class="row">
                                    @for ($i = 0; $i < $columns; $i++)
                                        <div class="col-md-{{ 12 / $columns }}">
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
                                <a href="{{ $slide->link ?? 'https://clientarea.vnetindia.com/register' }}" 
                                class=" btn button-custom animated" 
                                data-animation-in="fadeInUp" 
                                target="_blank" 
                                style="background-color: {{ $slide->btn_clr ?? '#ffad33' }};
                                      color: {{ $slide->btn_text_clr ?? '#ffffff' }};
                                      border-radius: 35px; ">
                                     {{ $slide->btn_text ?? 'Explore Plans' }}
                                </a>
                            @endif
                        </div>
                    </div>
                
                    <!-- Mobile Image -->
                    @if (!empty($slide->responsive_img))
                        <div class="mobile-content">
                            <img src="{{ asset('web/images/slider/' . $slide->responsive_img) }}" alt="Mobile Slide">
                        </div>
                    @endif
                
                </div>
                
                @endforeach
            @else
                <div class="slide">
                    <div class="slide__content slide__content__left">
                        <div class="slide__content--headings text-left">
                            {{-- <p class="animated top-title" data-animation-in="fadeInUp" data-delay-in="0.3">
                                Test</p> --}}
                            <h2 class="animated top-title" data-animation-in="fadeInUp" data-delay-in="0.3"
                                style="font-size:1.5rem !important; font-weight:700 !important;">
                                Test</h2>
                            {{-- <h2 class="animated title" data-animation-in="fadeInUp">Testtt</h2> --}}
                            <p class="animated title" style="font-size:1.3rem !important; font-weight:600 !important;"
                                data-animation-in="fadeInUp">Testtt
                            </p>
                            <ul class="animated" data-animation-in="fadeInUp">
                                <li><i class="fa fa-check"></i> 9 Data Centres across 5 countries</li>
                                <li><i class="fa fa-check"></i> Quickest Response time - 15 minutes</li>
                                <li><i class="fa fa-check"></i> Multilingual support - 7+ Regional Languages</li>
                            </ul>
                            <button class="btn-light btn button-custom animated btn-custom-primary"
                                data-animation-in="fadeInUp">Explore Plans</button>
                            <button onclick="Tawk_API.toggle()"
                                class="btn-light btn button-custom animated btn-custom-primary"
                                data-animation-in="fadeInUp">Chat With Us</button>
                        </div>
                    </div>
                    <div class="slide__content_img slide__content_img_right">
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

    {{-- popular product area start --}}
    <section class="popular-product-area" data-aos="fade-right">
        <div class="container">
            <div class="webtext text-center">
                <h3 class="section-title">{{ $single->product_title ?? '' }}
                    <span>{{ $single->product_orange_title ?? '' }}</span>
                </h3>
                <p>{!! nl2br($single != null ? $single->product_desc : '') !!} </p>
            </div>
            <div
                class="row row-cols-2 row-cols-sm-2 row-cols-md-2 row-cols-lg-3 row-cols-xl-4 row-cols-xxl-4 justify-content-center">
                @if (count($products))
                  
                    @foreach ($products as $product)
                        <div class="col">
                            <a href="{{ $product->link }}" class="w-100">
                                <div class="d-flex align-items-center popularproduct-box match-height-item">
                                    <div class="flex-shrink-0 d-flex align-items-center icon-box">
                                        <img src="{{ asset('web/images/home/' . $product->pic) }}" alt="Product-Image"
                                            title="Product">
                                    </div>
                                    <div class="flex-grow-1 popularproduct-body">
                                        <h5>{{ $product->title }}</h5>
                                    </div>
                                </div>
                            </a>
                        </div>
                    @endforeach
                @else
                    <h5 class="text-center">NO PRODUCT SHOWCASE </h5>
                @endif
            </div>
        </div>
    </section>
    {{-- populer product area stop --}}

    {{-- offer area start --}}
    <section class="offer-area pt-90 pb-90 data_center" data-aos="fade-down">
        <div class="container">
            <div class="offer-body">
                <div class="webtext text-center">
                    {{-- @php $lastWord = explode(" ", $single->offer_title);
                    $offer_title= preg_replace('/\W\w+\s*(\W*)$/', '$2', $single->offer_title);
                    //  dd($lastWord[count($lastWord)-4]);
                    @endphp
                    <h3 class="section-title">{{ $offer_title ?? '' }} <span>{{$lastWord[count($lastWord)-1] ?? ""}}</span></h3> --}}
                    <h3 class="section-title">{{ $single->offer_title ?? '' }}
                        <span>{{ $single->offer_orange_title ?? '' }}</span>
                    </h3>
                    <p>{!! nl2br($single != null ? $single->offer_desc : '') !!}
                    </p>
                </div>
                <div class="tab-area">
                    <nav class="nav nav-tabs" id="nav-tab" role="tablist">
                        @foreach ($offers as $key => $offer)
                            <a class="nav-link @if ($key == 0) {{ 'active' }} @endif "
                                id="nav-home-tab{{ $key + 1 }}" data-bs-toggle="tab"
                                href="#{{ $offer->id }}" role="tab" aria-controls="{{ $offer->id }}">
                                <img src="{{ asset('web/images/home/' . $offer->pic) }}" alt="#"
                                    title="">
                            </a>
                        @endforeach
                    </nav>
                    <div class="tab-content" id="nav-tabContent">
                        @foreach ($offers as $key => $offer)
                            <div class="tab-pane fade show @if ($key == 0) {{ 'active' }} @endif"
                                id="{{ $offer->id }}" role="tabpanel"
                                aria-labelledby="nav-home-tab{{ $key + 1 }}">
                                <div class="row">

                                    <div class="col-lg-4 col-md-4 order-lg-2">
                                        <figure class="offerContain-img">
                                            <img src="{{ asset('web/vnet/images/offer-img1.png') }}" alt="#"
                                                title="">
                                        </figure>
                                    </div>
                                    <div class="col-lg-8 col-md-8 order-lg-1">
                                        <div class="offerContain">
                                            <h3>{{ $offer->title }}</h3>
                                            <p>
                                                {!! nl2br($offer->desc) !!}
                                            </p>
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
    {{-- offer area stop --}}

    {{-- Why choose vnet section start --}}
    <section class="why_choose_vnet" data-aos="fade-right">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h3 class="section-title text-center">{{ $single->why_us_title ?? '' }}
                        <span>{{ $single->why_us_orange_title ?? '' }}</span>
                    </h3>
                </div>
                <div class="col-md-6">
                    <p class="mb-70">{!! nl2br($single != null ? $single->why_us_desc : '') !!} </p>
                </div>
            </div>
            <div class="row align-stretch dis_block">
                <div class="column order-2 order-lg-1">
                    <div class="row why_choose_inner_row">
                        @foreach ($why_us as $key => $item)
                            <div class="col-md-6">
                                <div class="why_choose_inner_content">
                                    <img class="icon" src="{{ asset('web/images/home/' . $item->pic) }}"
                                        alt="#">
                                    <h6 class="title">{{ $item->title }}</h6>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="column order-1 order-lg-2">
                    <div class="payout-feature-heading cards-container">
                        <img src="{{ asset('web/images/migrate_to_us_new.png') }}" alt="wp hosting" class="me-3">
                    </div>
                </div>
            </div>
        </div>
    </section>
    {{--  Why choose vnet section end --}}

    {{-- Why are We Different strat --}}
    <section class="whyarewe" data-aos="fade-left">
        <div class="container">
            <h3 class="section-title">
                {{ $single->different_title ?? '' }}<span>{{ $single->different_orange_title ?? '' }}</span></h3>

            <div class="differraea">
                <div class="whyare-text">
                    <div class="row align-items-center justify-content-center">
                        <div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12">
                            @foreach ($differents as $key => $item)
                                @if ($key % 2 == 0)
                                    <div class="d-flex align-items-center whyarewe-box com_cls mb-20">
                                        <div class="flex-grow-1 whyarewe-body right_text">
                                            <h5>{{ $item->desc }}</h5>
                                            <h6>{{ $item->title }}</h6>
                                        </div>
                                        <div class="flex-shrink-0 d-flex align-items-center whyarewe-box text-right">
                                            <img class="icon_width"
                                                src="{{ asset('web/images/home/' . $item->pic) }}" alt="#"
                                                title="">
                                        </div>

                                    </div>
                                @endif
                            @endforeach
                        </div>
                        <div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12">
                            {{-- <div class="whybox">
                                <div class="whyimg"> --}}
                            <img src="{{ asset('web/images/whywedefferent.gif') }}" alt=" ">
                            {{-- </div>
                            </div> --}}
                        </div>
                        <div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12">
                            @foreach ($differents as $key => $item)
                                @if ($key % 2 == 1)
                                    <div class="d-flex align-items-center whyarewe-box com_cls mb-20">
                                        <div class="flex-shrink-0 d-flex align-items-center whyarewe-box">
                                            <img class="icon_width"
                                                src="{{ asset('web/images/home/' . $item->pic) }}" alt="#"
                                                title="">
                                        </div>
                                        <div class="flex-grow-1 whyarewe-body">
                                            <h5>{{ $item->desc }}</h5>
                                            <h6>{{ $item->title }}</h6>
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="whyarewe_mobile">
        <div class="container">
            <h3 class="section-title">
                {{ $single->different_title ?? '' }}<span>{{ $single->different_orange_title ?? '' }}</span></h3>

            <div class="differraea">
                <div class="whyare-text">
                    <div class="row align-items-center justify-content-center">
                        <div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12">
                            @foreach ($differents as $key => $item)
                                @if ($key % 2 == 0)
                                    <div class="d-flex align-items-center whyarewe-box com_cls mb-20">
                                        <div class="flex-shrink-0 d-flex align-items-center whyarewe-box text-right">
                                            <img class="icon_width"
                                                src="{{ asset('web/images/home/' . $item->pic) }}" alt="#"
                                                title="">
                                        </div>
                                        <div class="whyarewe-body right_text">
                                            <h5>{{ $item->desc }}</h5>
                                            <h6>{{ $item->title }}</h6>
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                        <div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12">
                            {{-- <div class="whybox">
                                <div class="whyimg"> --}}
                            <img src="{{ asset('web/images/whywedefferent.gif') }}" alt=" ">
                            {{-- </div>
                            </div> --}}
                        </div>
                        <div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12">
                            @foreach ($differents as $key => $item)
                                @if ($key % 2 == 1)
                                    <div class="d-flex align-items-center whyarewe-box com_cls mb-20">
                                        <div class="d-flex align-items-center whyarewe-box">
                                            <img class="icon_width"
                                                src="{{ asset('web/images/home/' . $item->pic) }}" alt="#"
                                                title="">
                                        </div>
                                        <div class="flex-grow-1 whyarewe-body">
                                            <h5>{{ $item->desc }}</h5>
                                            <h6>{{ $item->title }}</h6>
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    {{-- Why are We Different stop --}}

    {{-- Data Centers Over strat --}}
    <section class="data-center bg-primary-gradient" data-aos="fade-down">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-6 col-lg-8">
                    <div class="section-title text-center">
                        <h3 class="text-white section-title title-white">9 Data Centers Over <span>5+</span> Global
                            Locations</h3>
                        <p class="text-white">With failover to 9 different locations across the globe, we make sure
                            your customers get high redundancy,
                            low latency and peak performance.</p>
                    </div>
                </div>
            </div>
            <div class="data-center-location mt-5">
                <div class="row justify-content-center">
                    <div class="col-lg-9">
                        <div class="map-location position-relative">
                            <img src="{{ asset('web/images/map.png') }}" alt="map" class="img-fluid">
                            <ul class="ct-location">
                                <li>
                                    <span class="d-none d-md-block">Canada</span>
                                    <button class="d-block d-md-none" data-bs-toggle="tooltip"
                                        data-bs-placement="top" aria-label="Canada, USA"
                                        data-bs-original-title="Canada, USA"></button>
                                </li>
                                <li>
                                    <span class="d-none d-md-block">USA</span>
                                    <button class="d-block d-md-none" data-bs-toggle="tooltip"
                                        data-bs-placement="top" aria-label="USA"
                                        data-bs-original-title="USA"></button>
                                </li>
                                <span class="d-gm-block">
                                    <li>
                                        <span class="d-none d-md-block">Germany</span>
                                        <button class="d-block d-md-none" data-bs-toggle="tooltip"
                                            data-bs-placement="top" aria-label="Germany"
                                            data-bs-original-title="Germany"></button>
                                    </li>
                                </span>

                                <li>
                                    <span class="d-none d-md-block">India</span>
                                    <button class="d-block d-md-none" data-bs-toggle="tooltip"
                                        data-bs-placement="top" aria-label="India"
                                        data-bs-original-title="India"></button>
                                </li>
                                <span class="d-uk-block">
                                    <li>
                                        <span class="d-none d-md-block">UK</span>
                                        <button class="d-block d-md-none" data-bs-toggle="tooltip"
                                            data-bs-placement="top" aria-label="UK"
                                            data-bs-original-title="UK"></button>
                                    </li>
                                </span>
                                <li>
                                    <span class="d-none d-md-block">Singapore</span>
                                    <button class="d-block d-md-none" data-bs-toggle="tooltip"
                                        data-bs-placement="top" aria-label="Singapore"
                                        data-bs-original-title="Singapore"></button>
                                </li>
                                <span class="d-france-block">
                                    <li>
                                        <span class="d-none d-md-block">France</span>
                                        <button class="d-block d-md-none" data-bs-toggle="tooltip"
                                            data-bs-placement="top" aria-label="France"
                                            data-bs-original-title="France"></button>
                                    </li>
                                </span>
                                <li>
                                    <span class="d-none d-md-block">Finland</span>
                                    <button class="d-block d-md-none" data-bs-toggle="tooltip"
                                        data-bs-placement="top" aria-label="Finland"
                                        data-bs-original-title="Finland"></button>
                                </li>
                                <li>
                                    <span class="d-none d-md-block">Netherland</span>
                                    <button class="d-block d-md-none" data-bs-toggle="tooltip"
                                        data-bs-placement="top" aria-label="Netherland"
                                        data-bs-original-title="Netherland"></button>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    {{-- Data Centers Over stop --}}

    {{-- cpanel area start --}}
    <section class="hm2-applications overflow-hidden" data-aos="fade-left">
        <div class="container position-relative zindex-1">
            <img src="{{ asset('web/images/app-shape.svg') }}" alt="not found" class="position-absolute app-shape">
            <div class="row justify-content-center">
                <div class="col-lg-12">
                    <div class="section-title text-center">
                        <h3 class="text-white section-title">{{ $single->tech_spec_title ?? '' }}
                            <span>{{ $single->tech_spec_orange_title ?? '' }}</span>
                        </h3>
                    </div>
                </div>
            </div>
            <div class="app-wrapper mt-30">
                <div class="row g-4 justify-content-center ml-0">
                    @foreach ($cpanels as $item)
                        <div class="col-xl-6 col-lg-6 col-md-6 col-sm-10">
                            <div class="hm2-app-item bg-white deep-shadow rounded-2 match-height-item">
                                <div class="app-content mt-2">
                                    <h3 class="h6">{{ $item->title ?? '' }}</h3>
                                    <p> {!! nl2br($item->desc ?? '') !!}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="client_area_4 swiper-container swiper-container-horizontal">
                <div class="cpanel_slider">
                    <div class="wrapper">
                        <div class="client_img d-flex justify-content-center align-items-center">
                            <a href="javascript:void(0)"><img src="{{ asset('web/home/images/panel1.png') }}"
                                    alt=" client image"></a>
                        </div>
                    </div>
                    <div class="wrapper">
                        <div class="client_img d-flex justify-content-center align-items-center">
                            <a href="javascript:void(0)"><img src="{{ asset('web/home/images/panel2.png') }}"
                                    alt=" client image"></a>
                        </div>
                    </div>
                    <div class="wrapper">
                        <div class="client_img d-flex justify-content-center align-items-center">
                            <a href="javascript:void(0)"><img src="{{ asset('web/home/images/panel3.png') }}"
                                    alt=" client image"></a>
                        </div>
                    </div>
                    <div class="wrapper">
                        <div class="client_img d-flex justify-content-center align-items-center">
                            <a href="javascript:void(0)"><img src="{{ asset('web/home/images/panel4.png') }}"
                                    alt=" client image"></a>
                        </div>
                    </div>
                    <div class="wrapper">
                        <div class="client_img d-flex justify-content-center align-items-center">
                            <a href="javascript:void(0)"><img src="{{ asset('web/home/images/panel5.png') }}"
                                    alt=" client image"></a>
                        </div>
                    </div>
                    <div class="wrapper">
                        <div class="client_img d-flex justify-content-center align-items-center">
                            <a href="javascript:void(0)"><img src="{{ asset('web/home/images/panel1.png') }}"
                                    alt=" client image"></a>
                        </div>
                    </div>
                    <div class="wrapper">
                        <div class="client_img d-flex justify-content-center align-items-center">
                            <a href="javascript:void(0)"><img src="{{ asset('web/home/images/panel2.png') }}"
                                    alt=" client image"></a>
                        </div>
                    </div>
                    <div class="wrapper">
                        <div class="client_img d-flex justify-content-center align-items-center">
                            <a href="javascript:void(0)"><img src="{{ asset('web/home/images/panel3.png') }}"
                                    alt=" client image"></a>
                        </div>
                    </div>
                    <div class="wrapper">
                        <div class="client_img d-flex justify-content-center align-items-center">
                            <a href="javascript:void(0)"><img src="{{ asset('web/home/images/panel4.png') }}"
                                    alt=" client image"></a>
                        </div>
                    </div>
                    <div class="wrapper">
                        <div class="client_img d-flex justify-content-center align-items-center">
                            <a href="javascript:void(0)"><img src="{{ asset('web/home/images/panel5.png') }}"
                                    alt=" client image"></a>
                        </div>
                    </div>
                    <div class="wrapper">
                        <div class="client_img d-flex justify-content-center align-items-center">
                            <a href="javascript:void(0)"><img src="{{ asset('web/home/images/panel5.png') }}"
                                    alt=" client image"></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    {{-- cpanel area stop --}}

    {{-- Hosting Best strat --}}
    <section class="hostingbest" data-aos="fade-down">
        <div class="container">
            <h3 class="section-title">{{ $single->addon_title ?? '' }}
                <span>{{ $single->addon_orange_title ?? '' }}</span>
            </h3>
            <p>{!! nl2br($single != null ? $single->addon_desc : '') !!}</p>
            <div class="hostarea">
                <div class="row align-items-center">
                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 mr-5">
                        <div class="hostright">
                            <div class="host-box">
                                <div class="accordion accordion-flush" id="accordionFlushExample">
                                    @foreach ($addons as $key => $item)
                                        @if ($key % 2 == 0)
                                            <div class="row align-items-center">
                                        @endif
                                        <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                                            <div class="accordion-item">
                                                <h2 class="accordion-header" id="flush-{{ $item->id }}">
                                                    <button class="accordion-button collapsed text-white"
                                                        type="button" data-bs-toggle="collapse"
                                                        data-bs-target="#flush-{{ $key + 1 }}"
                                                        aria-expanded="false"
                                                        aria-controls="flush-{{ $key + 1 }}">
                                                        <img src="{{ asset('web/images/home/' . $item->pic) }}"
                                                            alt="img" title="">
                                                        {{ $item->title }}
                                                    </button>
                                                </h2>
                                                <div id="flush-{{ $key + 1 }}"
                                                    class="accordion-collapse collapse"
                                                    aria-labelledby="flush-{{ $item->id }}"
                                                    data-bs-parent="#accordionFlushExample">
                                                    <div class="accordion-body">
                                                        <p>{!! nl2br($item->desc) !!}</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        @if ($key % 2 == 1 || $key == count($addons) - 1)
                                            {{-- Close the row after every odd-numbered item (including the last item). --}}
                                </div>
                                @endif
                                @endforeach
                            </div>
                        </div>
                        {{-- <div class="flex-shrink-0 d-flex align-items-center icon-box"> <img
                                        src="{{ asset('web/images/home/' . $item->pic) }}" alt="img"
                                title=">
                            </div>
                            <div class="flex-grow-1 host-body">
                                <h5>{{ $item->title }}</h5>
                                <p>{{ $item->desc }}</p>
                                <ul>
                                    <li><i class="fa-solid fa-star"></i></li>
                                    <li><i class="fa-solid fa-star"></i></li>
                                    <li><i class="fa-solid fa-star"></i></li>
                                    <li><i class="fa-solid fa-star"></i></li>
                                    <li><i class="fa-solid fa-star"></i></li>
                                </ul>
                            </div> --}}
                    </div>
                </div>
            </div>
        </div>
        </div>
    </section>
    {{-- Hosting Best stop --}}

    {{-- Why migrate to us start --}}
    <section class="why_migrate_us" data-aos="fade-right">
        <div class="container">
            <h3 class="text-center section-title">{{ $single->why_mig_us_title ?? '' }}<span>
                    {{ $single->why_mig_us_orange_title ?? '' }}</span></h3>
            <p class="text-center">
                {!! nl2br($single->why_mig_us_desc) !!}
            </p>
            <div class="row align-stretch flex-wrap mt-70 dis_block">
                <div class="column">
                    <div class="why_migrate_to_us_slider">
                        <div class="swiper-wrapper">
                            @if (count($migration_slider))
                                @foreach ($migration_slider as $slide)
                                    <div class="swiper-slide">
                                        <div class="big-tiles-gradient-container p-absolute"></div>
                                        <img src="{{ asset('web/images/slider/' . $slide->pic) }}"
                                            alt="migrate image">
                                        <div class="p-absolut px-lg-48 slider_title">{{ $slide->subtitle ?? '' }}
                                        </div>
                                    </div>
                                @endforeach
                            @endif
                        </div>
                        <div class="swiper-pagination"></div>
                    </div>
                </div>
                <div class="solutions-items column">
                    <div class="row why_choose_inner_row">
                        @foreach ($migrateus as $key => $mig_us)
                            <div class="col-md-6">
                                <div class="small-tile-inner p-24 bg-w1 br-3 p-relative match-height-item">
                                    <div class="why_migrate_inner_content">
                                        <div class="img_width">
                                            <img class="solutions-icon"
                                                src="{{ asset('web/images/home/' . $mig_us->pic) }}" alt="">
                                        </div>
                                        <div class="title_width">
                                            <h5 class="small-tile-headline heading-5 ff-ossb fs-18 mb-24 ">
                                                {{ $mig_us->title ?? '' }}</h5>
                                        </div>
                                    </div>
                                    @foreach ($mig_us->migrateuslist as $key => $data)
                                        <div class="small-tile-link text-start">
                                            <ul>
                                                <li> {{ $data->list ?? '' }}</li>
                                            </ul>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>
    {{-- Why migrate to us stop --}}

    {{-- make money strat --}}
    <section class="sh-about-section overflow-hidden position-relative zindex-1" data-aos="fade-up">
        <img src="{{ asset('web/images/sh-about-right.png') }}" alt="shape"
            class="position-absolute right-bottom logo-dark">
        <img src="{{ asset('web/images/sh-about-circle-small.png') }}" alt="shape"
            class="position-absolute sh-about-circle-small">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <div class="sh-about-img">
                        <img src="{{ asset('web/home/images/hosting-about.jpg') }}" alt="money"
                            class="img-fluid rounded">
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="sh-about-content">
                        <h3 class="section-title">{{ $single->money_title ?? '' }}
                            <span>{{ $single->money_orange_title ?? '' }}</span>
                        </h3>
                        <p class="mb-20">{!! nl2br($single->money_desc ?? '') !!}</p>
                        <h6 class="makemoney">Choose from all these options:</h6>
                        @foreach ($money as $mon)
                            <div class="sh-feature-list text-start">
                                <ul>
                                    <li><i class="fa fa-dot-circle-o"></i> {{ $mon->title }}</li>
                                </ul>
                            </div>
                        @endforeach

                        {{-- <a href="{{ $single->link }}" class="template-btn  rounded-pill btn-custom-primary m-10">Get Started</a> --}}
                        <a href="{{ url('company/refer-and-earn') }}"
                            class="template-btn  rounded-pill btn-custom-primary m-10">Get
                            Started</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    {{-- make money stop --}}

    {{-- Our Success strat --}}
    <section class="oursuccess" data-aos="fade-left">
        <div class="container">
            <h3 class="section-title">{{ $single->success_title ?? '' }}
                <span>{{ $single->success_orange_title ?? '' }}</span>
            </h3>
            <p>{!! nl2br($single->success_desc ?? '') !!}</p>
            <div class="row mt-5 ml-0">
                @foreach ($success as $item)
                    <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
                        <div class="ourbox shadow">
                            <div class="ouricon">
                                <img src="{{ asset('web/images/home/' . $item->pic) }}" alt=" #"
                                    style="width:50%;height:50%">
                            </div>
                            <h4>{{ $item->title ?? '' }}</h4>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    {{-- Our Success stop --}}

    {{-- Website Migration strat --}}
    <section class="wantfree" data-aos="fade-down">
        <div class="container">
            <div class="row align-items-center">
                @foreach ($migration as $mig)
                    <div class="col-lg-6">
                        <h3 class="section-title">{{ $mig->title ?? '' }} <span>{{ $mig->orange_title ?? '' }}</span>
                        </h3>
                        <p>
                            {!! nl2br($mig->desc) !!}
                        </p>
                        <a href="javascript:void(0)" onclick="Tawk_API.toggle()"
                            class="talk btn-custom-primary btn-yellow">Talk to our Team</a>
                    </div>
                    <div class="col-lg-6">
                        <div class="wantright">
                            <div class="wantrightimg">
                                <img src="{{ asset('web/images/home/' . $mig->pic) }}" alt="#">
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    {{-- Website Migration stop --}}

    {{-- Advantages strat --}}

    <section class="advantages" data-aos="fade-right">
        <div class="container">
            <h3 class="section-title">{{ $single->advantage_title ?? '' }}
                <span>{{ $single->advantage_orange_title ?? '' }}</span>
            </h3>
            <p class="description">{!! nl2br($single->advantage_desc) !!}</p>
            <div class="row boxes">
                @foreach ($advantage as $item)
                    <div class="col-lg-6 col-md-12">
                        <div class="box-a match-height-item">
                            {!! nl2br($item->icon ?? '') !!}
                            <h3>{{ $item->title }}</h3>
                            <p>{!! nl2br($item->desc) !!}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    {{-- Advantages stop --}}

    {{-- VNET Promise area start --}}
    <section class="vnet-promise"
        style="background:url({{ asset('web/home/images/blue-light-bg.png') }}) center no-repeat;"
        data-aos="fade-up">
        <div class="container">
            <div class="white-text">
                <h3 class="section-title">{{ $single->extra_promise_title ?? '' }} <span class="text-capitalize">
                        {{ $single->extra_promise_orange_title ?? '' }}</span></h3>
                <p class="description">{!! nl2br($single->extra_promise_desc ?? '') !!}</p>
            </div>
            <div class="standard-features-row stdftrboxmain">
                <div class="row pt-4 justify-content-center">
                    @foreach ($promises as $item)
                        <div class="col-xxl-2 col-xl-2 col-lg-3 col-md-4 col-sm-6 col-6 box">
                            <div class="standard-features-col stdftrbox match-height-item">
                                <h3>
                                    <img src="{{ asset('web/images/home/' . $item->pic) }}" alt=" img"
                                        title="">
                                </h3>
                                <h5 class="text-white">{{ $item->title ?? '' }} </h5>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
    {{-- VNET Promise area Ends --}}

    {{-- Clients Say Over strat --}}
    <section class="hm9-feedback bg-white ptb-120 overflow-hidden" data-aos="fade-left">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-8">
                    <div class="text-center">
                        <h3 class="section-title">{{ $single->testimonial_title ?? '' }}
                            <span>{{ $single->testimonial_orange_title ?? '' }}</span>
                        </h3>
                        <p class="mb-80">{!! nl2br($single->testimonial_desc ?? '') !!}</p>
                    </div>
                </div>
            </div>
            <div class="row justify-content-center g-5">
                <div class="row client_slider ml-20">
                    @foreach ($testims as $testimonial)
                        <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12 p-40">
                            <div class="hm9-feedback-single position-relative match-height-item">
                                <span class="quote-icon position-absolute">
                                    <svg width="41" height="30" viewBox="0 0 41 30" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M17.9135 3.15789V20.5263C17.9135 23.0389 16.9288 25.4486 15.176 27.2252C13.4233 29.0019 11.0461 30 8.56731 30C8.15418 30 7.75798 29.8336 7.46585 29.5375C7.17373 29.2414 7.00962 28.8398 7.00962 28.4211C7.00962 28.0023 7.17373 27.6007 7.46585 27.3046C7.75798 27.0085 8.15418 26.8421 8.56731 26.8421C10.2182 26.8369 11.8001 26.1698 12.9675 24.9865C14.1348 23.8032 14.7929 22.1998 14.7981 20.5263V18.9474H3.11538C2.28913 18.9474 1.49672 18.6147 0.912475 18.0224C0.328227 17.4302 0 16.627 0 15.7895V3.15789C0 2.32037 0.328227 1.51715 0.912475 0.924926C1.49672 0.332706 2.28913 0 3.11538 0H14.7981C15.6243 0 16.4167 0.332706 17.001 0.924926C17.5852 1.51715 17.9135 2.32037 17.9135 3.15789ZM37.3846 0H25.7019C24.8757 0 24.0833 0.332706 23.499 0.924926C22.9148 1.51715 22.5865 2.32037 22.5865 3.15789V15.7895C22.5865 16.627 22.9148 17.4302 23.499 18.0224C24.0833 18.6147 24.8757 18.9474 25.7019 18.9474H37.3846V20.5263C37.3795 22.1998 36.7214 23.8032 35.554 24.9865C34.3866 26.1698 32.8048 26.8369 31.1538 26.8421C30.7407 26.8421 30.3445 27.0085 30.0524 27.3046C29.7603 27.6007 29.5962 28.0023 29.5962 28.4211C29.5962 28.8398 29.7603 29.2414 30.0524 29.5375C30.3445 29.8336 30.7407 30 31.1538 30C33.6326 30 36.0098 29.0019 37.7626 27.2252C39.5153 25.4486 40.5 23.0389 40.5 20.5263V3.15789C40.5 2.32037 40.1718 1.51715 39.5875 0.924926C39.0033 0.332706 38.2109 0 37.3846 0Z"
                                            fill="#E2E2E2" fill-opacity="0.3"></path>
                                    </svg>
                                </span>

                                <div class="d-flex align-items-center gap-5 justify-content-between">
                                    <div class="client_thumb position-relative zindex-1">
                                        <img src="{{ asset('web/images/home/' . $testimonial->pic) }}"
                                            alt="not found" class="img-fluid rounded-circle clients_img">
                                        <span class="position-absolute cap-shape zindex--1">
                                            <svg width="164" height="213" viewBox="0 0 164 213" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path
                                                    d="M23.6863 0.500128L133.426 0.81977C117.882 6.6063 107.856 18.2974 107.856 31.2788V120.675C107.856 131.333 101.904 141.026 92.194 148.074C82.4841 155.121 69.0457 159.495 54.1808 159.495C39.3131 159.497 25.8733 155.124 16.1628 148.078C6.45179 141.031 0.5 131.338 0.5 120.68V17.1247C0.5 12.5828 3.04292 8.42949 7.2381 5.39721C11.4327 2.36537 17.2489 0.482162 23.6862 0.500127C23.6862 0.500127 23.6863 0.500128 23.6863 0.500128Z"
                                                    fill="white" stroke="#7E7E8F"></path>
                                                <path
                                                    d="M109.525 25.1767C109.813 11.6627 121.747 0.729492 136.51 0.729492C151.273 0.729492 163.207 11.6627 163.495 25.1767H109.525Z"
                                                    fill="white" stroke="#7E7E8F"></path>
                                            </svg>
                                        </span>
                                    </div>
                                    <div class="clients_info">
                                        <h6>{{ $testimonial->title ?? '' }}</h6>
                                        <ul class="rating-info">
                                            <li>
                                                <img src="{{ asset('web/home/images/star.png') }}" alt="#">
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <p class="p-8 mb-3 mt-20">{!! nl2br($testimonial->desc ?? '') !!}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
    {{-- Clients Say Over stop --}}

    {{-- more to explore section start --}}
    <section class="expore_more" data-aos="fade-down">
        <div class="container">
            <h3 class="section-title title-white">More to <span>Explore</span></h3>
            <p>Along with everything else at VNET Here are a few more things we'd like for you to
                check out.</p>
            <div class="row explor_more_row">
                <div class="col-xl-3 col-lg-3 col-md-3 col-sm-3 col-3 text-center">
                    <a href="https://blog.vnetindia.com/" target="_blank">
                        <img src="{{ asset('web/home/images/our-blog.png') }}" alt="our-blog">
                        Our Blog
                    </a>
                </div>
                <div class="col-xl-3 col-lg-3 col-md-3 col-sm-3 col-3 text-center">
                    <a href="https://clientareas.vnetindia.com/tickets" target="_blank">
                        <img src="{{ asset('web/home/images/support-ticket.png') }}" alt="support-ticket">
                        Support Tickets
                    </a>
                </div>
                <div class="col-xl-3 col-lg-3 col-md-3 col-sm-3 col-3 text-center">
                    <a href="javascript:void(0);" onclick="Tawk_API.toggle()">
                        <img src="{{ asset('web/home/images/live-support.png') }}" alt="live-support">
                        Live Support
                    </a>
                </div>
            </div>
        </div>
    </section>
    {{-- more to explore secion end --}}

    {{-- faq section start --}}
    <section class="ptb-120 faq_bg" data-aos="fade-right">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-7">
                    <div class="text-center">
                        <h3 class="section-title">Frequently Asked <span>Question</span></h3>
                    </div>
                </div>
            </div>
            <div class="hm10-faq-tab">
                <ul class="mt-4 nav nav-tabs border-0 hm10-tab-control gap-4 justify-content-center" role="tablist">
                    <li>
                        <a href="#tab_1" data-bs-toggle="tab" class="text-center bg-white rounded active"
                            aria-selected="false" tabindex="-1" role="tab">
                            <img src="{{ asset('web/images/home/' . $single->reguard_faq_img) }}" alt="search"
                                class="img-fluid">
                            <h6 class="mb-0 mt-3 text_color">{{ $single->reguard_faq_title ?? '' }}</h6>
                        </a>
                    </li>
                    <li>
                        <a href="#tab_2" data-bs-toggle="tab" class="text-center bg-white rounded"
                            aria-selected="false" tabindex="-1" role="tab">
                            <img src="{{ asset('web/images/home/' . $single->general_faq_img) }}" alt="search"
                                class="img-fluid">
                            <h6 class="mb-0 mt-3 text_color">{{ $single->general_faq_title ?? '' }}</h6>
                        </a>
                    </li>
                    <li>
                        <a href="#tab_3" data-bs-toggle="tab" class="text-center bg-white rounded"
                            aria-selected="false" tabindex="-1" role="tab">
                            <img src="{{ asset('web/images/home/' . $single->support_faq_img) }}" alt="search"
                                class="img-fluid">
                            <h6 class="mb-0 mt-3 text_color">{{ $single->support_faq_title ?? '' }}</h6>
                        </a>
                    </li>
                </ul>
                <div class="tab-content mt-40">
                    <div class="tab-pane fade bg-white rounded hm10-faq-box active show" id="tab_1"
                        role="tabpanel">
                        <div class="row g-4">
                            <div class="col-xl-4 col-lg-4">
                                <div class="img-wrapper">
                                    <img src="{{ asset('web/images/home-faq-blue.png') }}" alt="not found"
                                        class="rounded img-fluid">
                                </div>
                            </div>
                            <div class="col-xl-8 col-lg-8">
                                <div class="accordion hm2-accordion rounded-2 p-0 bg-white" id="accordion_1">
                                    @foreach ($reguard_faq as $item)
                                        <div class="accordion-item pt-0">
                                            <div class="accordion-header">
                                                <a href="#{{ $item->id }}" data-bs-toggle="collapse"
                                                    class="collapsed" role="button">{{ $item->title }}</a>
                                            </div>
                                            <div class="accordion-collapse collapse" id="{{ $item->id }}"
                                                data-bs-parent="#accordion_1">
                                                <div class="accordion-body">
                                                    <p class="mb-0">{!! nl2br($item->desc) !!}</p>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade bg-white rounded hm10-faq-box" id="tab_2" role="tabpanel">
                        <div class="row g-4">
                            <div class="col-xl-4 col-lg-4">
                                <div class="img-wrapper">
                                    <img src="{{ asset('web/images/home-faq-blue.png') }}" alt="not found"
                                        class="rounded img-fluid">
                                </div>
                            </div>
                            <div class="col-xl-8 col-lg-8">
                                <div class="accordion hm2-accordion rounded-2 p-0 bg-white" id="accordion_2">
                                    @foreach ($general_faq as $item)
                                        <div class="accordion-item pt-0">
                                            <div class="accordion-header">
                                                <a href="#{{ $item->id }}" data-bs-toggle="collapse"
                                                    class="collapsed" role="button">{{ $item->title }}</a>
                                            </div>
                                            <div class="accordion-collapse collapse" id="{{ $item->id }}"
                                                data-bs-parent="#accordion_1">
                                                <div class="accordion-body">
                                                    <p class="mb-0">{!! nl2br($item->desc) !!}</p>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade bg-white rounded hm10-faq-box" id="tab_3" role="tabpanel">
                        <div class="row g-4">
                            <div class="col-xl-4 col-lg-4">
                                <div class="img-wrapper">
                                    <img src="{{ asset('web/images/home-faq-blue.png') }}" alt="not found"
                                        class="rounded img-fluid">
                                </div>
                            </div>
                            <div class="col-xl-8 col-lg-8">
                                <div class="accordion hm2-accordion rounded-2 p-0 bg-white" id="accordion_3">
                                    @foreach ($support_faq as $item)
                                        <div class="accordion-item pt-0">
                                            <div class="accordion-header">
                                                <a href="#{{ $item->id }}" data-bs-toggle="collapse"
                                                    class="collapsed" role="button">{{ $item->title }}</a>
                                            </div>
                                            <div class="accordion-collapse collapse" id="{{ $item->id }}"
                                                data-bs-parent="#accordion_1">
                                                <div class="accordion-body">
                                                    <p class="mb-0">{!! nl2br($item->desc) !!}</p>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- faq section end --}}
    <script type="text/javascript">
        $('#faq_toggle_section').hide();
        $('#faq_toggle_button').click(function() {
            $('#faq_toggle_section').slideToggle();
        });
        const tabs = document.querySelectorAll('[data-tab-value]')
        const tabInfos = document.querySelectorAll('[data-tab-info]')

        tabs.forEach(tab => {
            tab.addEventListener('click', () => {
                const target = document
                    .querySelector(tab.dataset.tabValue);

                tabInfos.forEach(tabInfo => {
                    tabInfo.classList.remove('active')
                })
                target.classList.add('active');
            })
        })
        $(document).ready(function() {
            // Swiper: Slider
            new Swiper('.swiper-container', {
                loop: true,
                nextButton: '.swiper-button-next',
                prevButton: '.swiper-button-prev',
                slidesPerView: 1,
                paginationClickable: true,
                spaceBetween: 20,
                breakpoints: {
                    1920: {
                        slidesPerView: 3,
                        spaceBetween: 30
                    },
                    1028: {
                        slidesPerView: 2,
                        spaceBetween: 30
                    },
                    480: {
                        slidesPerView: 1,
                        spaceBetween: 10
                    }
                }
            });
        });

        var swiper = new Swiper('.why_migrate_to_us_slider', {
            slidesPerView: 1,
            slidesPerGroup: 1,
            loop: true,
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            }
        });
    </script>
</main>

{{-- changeable --}}
@include('web.vnet.footer')
@include('web.custom.custom-script')
@include('web.vnet.vnet-script')
{{-- changeable ends --}}
