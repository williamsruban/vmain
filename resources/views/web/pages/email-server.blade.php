<?php

use App\Http\Controllers\StaticController;
use App\Models\MailserverFeatures;
use Illuminate\Support\Env;

$client_url = Env::get('CLIENT_URL');
$faq = StaticController::fetchAllContent(new MailserverFeatures(), 'FAQ', $slug);
$products = StaticController::fetchAllContent(new MailserverFeatures(), 'PRODUCT', $slug);
$select_us = StaticController::fetchAllContent(new MailserverFeatures(), 'SUPPORT', $slug);
$about = StaticController::fetchAllContent(new MailserverFeatures(), 'ABOUT', $slug);
$features = StaticController::fetchAllContent(new MailserverFeatures(), 'FEATURE', $slug);
$advantage = StaticController::fetchAllContent(new MailserverFeatures(), 'ADVANTAGES', $slug);
$chat = StaticController::fetchAllContent(new MailserverFeatures(), 'CHAT', $slug);
$migration = StaticController::fetchAllContent(new MailserverFeatures(), 'MIGRATION', $slug);
$supports = StaticController::fetchAllContent(new MailserverFeatures(), 'SUPPORT', $slug);
$faqs = StaticController::fetchFaqs($slug);
$seoData = StaticController::fetchAllContent(new MailserverFeatures(), 'SEO', $slug);
$sliders = StaticController::fetchSliders('MAILSERVER', $slug);
$plans = StaticController::fetchEmailPlan($slug);
// dd($products);
$tempemailServer = [];
$tempDiscount = [];

if ($plans) {
    $plan_id = $plans->data->id;
    $email_server = $plans->data->email_server;
    foreach ($email_server as $key => $value) {
        $tempemailServer[$key]['id'] = $value->id;
        $tempemailServer[$key]['storage'] = $value->storage;
        $tempemailServer[$key]['no_of_email'] = $value->no_of_email;
        $tempemailServer[$key]['billing_id'] = $value->billing_id;
        $tempemailServer[$key]['price'] = $value->price;
        $tempemailServer[$key]['total_price'] = $value->total_price;
        $tempemailServer[$key]['billing_cycle'] = $value->billing_cycle;
    }
    $email_discount = $plans->data->emmail_discount;
    foreach ($email_discount as $key => $value) {
        $tempDiscount[$key]['no_of_months'] = $value->no_of_months;
        $tempDiscount[$key]['discount_precentage'] = $value->discount_precentage;
        $tempDiscount[$key]['upgrade_downgrade'] = $value->upgrade_downgrade;
    }
}
?>
{{-- {{ dd($slug) }} --}}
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
<style>
    p a {
        text-transform: uppercase;
        text-decoration: none;
        display: inline-block;
        color: #fff;
        padding: 5px 10px;
        margin: 0 5px;
        background-color: #03234d;
        -moz-transition: all 0.2s ease-in;
        -o-transition: all 0.2s ease-in;
        -webkit-transition: all 0.2s ease-in;
        transition: all 0.2s ease-in;
    }

    p a:hover {
        background-color: #03234d;
    }

    .select-hidden {
        display: none;
        visibility: hidden;
        padding-right: 10px;
    }

    .select {
        cursor: pointer;
        display: inline-block;
        position: relative;
        font-size: 16px;
        color: #fff;
        width: 100%;
        height: 40px;
    }

    .select-styled {
        background-color: transparent;
        border: solid 1px #FFAD33;
        padding: 8px 15px;
        -moz-transition: all 0.2s ease-in;
        -o-transition: all 0.2s ease-in;
        -webkit-transition: all 0.2s ease-in;
        transition: all 0.2s ease-in;
        color: #FFAD33;
        border-radius: 10px;
    }

    .select-styled:after {
        content: "";
        width: 0;
        height: 0;
        border: 7px solid transparent;
        border-color: #FFAD33 transparent transparent transparent;
        position: absolute;
        top: 16px;
        right: 10px;
    }

    .select-styled:active:after,
    .select-styled.active:after {
        top: 9px;
        border-color: transparent transparent #FFAD33 transparent;
        z-index: 1;
    }

    .select-options {
        display: none;
        position: absolute;
        top: 100%;
        right: 0;
        left: 0;
        z-index: 1;
        margin: 0;
        padding: 0;
        list-style: none;
        background-color: #03234d;
        box-shadow: rgba(0, 0, 0, 0.35) 0px 5px 15px;
    }

    .select-options li {
        margin: 0;
        padding: 12px 0;
        text-indent: 15px;
        border-top: 1px solid #FFAD33;
        -moz-transition: all 0.15s ease-in;
        -o-transition: all 0.15s ease-in;
        -webkit-transition: all 0.15s ease-in;
        transition: all 0.15s ease-in;
    }

    .select-options li:hover,
    .select-options li.is-selected {
        color: #FFAD33;
        background: #fff;
    }

    .select-options li[rel="hide"] {
        display: none;
    }

    .ready_to_get_started,
    .whyvnetmailserver {
        background-image: url(../../home/images/bg.png);
    }

    .email_plan_label {
        font-size: 16px;
        /* font-size: calc(10px + (16 - 10) * ((100vw - 320px) / (1920 - 320))); */
        font-family: 'Poppins';
        font-weight: 500;
        margin-bottom: 5px;
        color: #03234d;
        display: block;
        text-align: left;
    }

    .email_plan_input {
        width: 100%;
        height: 40px;
        padding: 5px 10px;
        border: solid 1px #FFAD33;
        border-radius: 10px;
        color: #FFAD33;
    }

    .total_price_para {
        color: #03234d;
        font-family: 'Poppins';
        font-weight: 600;
        margin-left: 3px;
        font-size: 18px;
        line-height: 28px;
        padding: 5px 0px;
    }

    @media (max-width: 1199px) {
        .email_plan_label {
            font-size: 14px;
        }
    }

    @media (max-width: 991px) {
        .email_plan_label {
            font-size: 12px;
        }
    }
</style>
{{-- main body area start --}}
<main class="mainbody-area email_server">
    {{-- SLIDER --}}
    {{-- <div class="banner-inner EmailServerBanner">
        <div class="owl-carousel banner_carousel" id="bannercarousel">
            @if (count($sliders))
                @foreach ($sliders as $slide)
                <div class="banner-contain">
                    <div class="container">
                        <div class="banner-containner">
                            <div class="bannertbox banner-inner-content">
                                <h1> {{ $slide->title ?? '' }} </h1>
                                <h5> {{ $slide->subtitle ?? '' }} </h5>
                                <div class="button-area">
                                    <a href="{{ url('/client/plancomparison') }}?submenu_slug={{ @lastSegment(request()->path()) }}" target="_blank" class="btn btn-primary">Explore Plans</a>
                                </div>
                            </div>
                            <div class="banner-inner-thumb">
                                <img src="{{ asset('web/images/slider/' . $slide->pic) }}"alt="#">
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            @else
                <div class="banner-contain">
                    <div class="container">
                        <div class="banner-containner">
                            <div class="bannertbox banner-inner-content">
                                <h1> About {{ $name ?? '' }} </h1>
                                <h5> Gain Domain Authority with our Single Website Hosting Plan. </h5>
                                <div class="button-area">
                                    <a href="#" class="btn btn-primary">Explore Plans</a>
                                    <a href="#" class="btn btn-compare"> Compare Plans </a>
                                </div>
                                <span class="trusted-img"> <img src="images/trusted-img.png" alt="#"> </span>
                            </div>
                            <div class="banner-inner-thumb"> <img src="images/emailbannerbg.jpg" alt="#">
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div> --}}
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
    {{-- SLIDER END --}}
    {{-- ABOUT --}}
    <section class="email_about">
        <div class="makemoney">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-12 d-flex flex_wrap">
                        <div class="col-xl-5 col-lg-5 col-md-12 col-sm-12 col-12 p-5 d-flex align-items-center"
                            data-aos="fade-right">
                            @foreach ($about as $item)
                                <img src="{{ asset('web/images/mailserver/' . $item->pic) }}" alt="aboutemailserver">
                            @endforeach
                        </div>
                        <div class="col-xl-7 col-lg-7 col-md-12 col-sm-12 col-12 p-5">
                            <h3 class="section-title" data-aos="fade-up"> {{ $item->title ?? '' }}<span>
                                    {{ $item->orange_title ?? '' }}</span></h3>
                            <p data-aos="fade-left"> {!! nl2br($item->desc ?? '') !!}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    {{-- ABOUT END --}}
    {{-- WHAT YOU GET? --}}
    <section class="you_get_this">
        <div class="container">
            <div class="card align-items-center">
                <div class="row ">
                    @foreach ($products as $item)
                        <div class="col-lg-12 mt-5 mb-3">
                            <div class="col-lg-12" data-aos="fade-top">
                                <h3 class="section-title text-center">
                                    {{ $item->title ?? '' }}
                                    <span>{{ $item->orange_title ?? '' }}</span>
                                </h3>
                            </div>
                            <div class="row align-items-center">
                                <div class="col-lg-6 order-2 order-lg-1">
                                    {!! nl2br($item->desc ?? '') !!}
                                </div>
                                <div class="col-lg-6 order-1 order-lg-2 mb-40">
                                    {{-- <img src="{{ asset('web/images/email_hosting.png') }}" alt="#"> --}}
                                    <img src="{{ asset('web/images/mailserver/' . $item->pic) }}" alt="#">
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
    {{-- END WHAT YOU GET? --}}
    {{-- Plan n pricing section start --}}
    <section class="email_plan_section">
        <div class="container">
            <h3 class="section-title text-center" data-aos="fade-up"> {{ $single->why_vnet_title ?? '' }}<span>
                    {{ $single->why_vnet_orange_title ?? '' }}</span></h3>
            <p class="text-center" data-aos="fade-left"> {!! nl2br($single->why_vnet_desc ?? '') !!}</p>
            @if (count($tempemailServer) > 0)
                <div class="row justify-content-center pt-5 data_of_email">
                    <input type="hidden" class="plan_id" id="plan_id" value="{{ $plan_id ?? '' }}">
                    @foreach ($tempemailServer as $list)
                        <div class="col-xl-10 col-lg-10 col-md-12 col-sm-12 col-12 d-flex mb-5 align-items-center email_plan_container item"
                            data-planid="{{ $list['id'] }}" data-plan_type="email_server">
                            <input type="hidden" class="billing_id" id="billing_id"
                                value="{{ $list['billing_id'] }}">
                            <div class="col px-2">
                                <p class="email_plan_label">Storage In GB</p>
                                <input type="text" readonly value="{{ $list['storage'] }}" name="storage"
                                    class="email_plan_input storage">
                            </div>
                            <div class="col px-2 no_of_email_par">
                                <p class="email_plan_label">No Of Emails</p>
                                <input type="number" name="no_of_email" class="email_plan_input no_of_email"
                                    id="{{ $list['id'] }}">
                            </div>
                            <div class="col px-2 billing_cycle_par">
                                <p class="email_plan_label">Select Billing Cycle</p>
                                <select id="billing_cycle" class="billing_cycle">
                                    <option value="{{ $list['billing_cycle'] }}" id="{{ $list['billing_id'] }}">
                                        {{ $list['billing_cycle'] }}</option>
                                </select>
                            </div>
                            <div class="col px-2 price_par">
                                <p class="email_plan_label">Price</p>
                                <input type="text" name="price" readonly value="{{ $list['price'] }}"
                                    class="email_plan_input price">
                            </div>
                            <div class="col px-2 total_price_par">
                                <p class="email_plan_label">Total</p>
                                <input type="text" name="total" readonly class="email_plan_input total_price">
                            </div>
                        </div>
                    @endforeach
                    <div class="col-md-12 text-center">
                        <p class="text-danger buy_now_erorr"></p>
                        <p class="total_price_para">Total Amount : <span class="total_sum"> ₹ 0</span></p>
                        <button class="template-btn  rounded-pill btn-custom-primary buy_produc_data"> Proceed to Buy
                        </button>
                    </div>
                </div>
            @endif
        </div>
    </section>
    {{-- Plan n pricing section end --}}
    {{-- WHY VNET? --}}
    <section class="whyvnetmailserver sections-space">
        <div class="container">
            <div class="title-center ss-reasons-pb">
                @php
                    $words = explode(' ', $single->why_vnet_title);
                    $wordCount = count($words);
                    if ($wordCount >= 2) {
                        $lastTwoWords = $words[$wordCount - 2] . ' ' . $words[$wordCount - 1];
                        $test = array_slice($words, 0, -2);
                        $restOfTitle = implode(' ', $test);
                    } else {
                        $lastTwoWords = '';
                        $restOfTitle = $single->why_vnet_title ?? '';
                    }
                @endphp
                <h3 class="section-title">
                    {{ $restOfTitle ?? '' }}
                    <span>{{ $lastTwoWords ?? '' }}</span>
                </h3>
                <p>{!! nl2br($single->why_vnet_desc ?? '') !!}</p>
            </div>
            <div class="whyvnetbox">
                <div class="row pt-22 justify-content-center">
                    @foreach ($select_us as $item)
                        <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12 col-12">
                            <div class="whyvnetbox-1 match-height-item">
                                <div class="why-choose-email-img">
                                    <img src="{{ asset('web/images/mailserver/' . $item->pic) }}" alt="#"
                                        width="100" class="img-fluid ss-reasons-imgwh">
                                </div>
                                <div class="wv-h4 pb-16">{{ $item->title ?? '' }}</div>
                                <p class="wv-h4-p">{!! nl2br($item->desc ?? '') !!}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
    {{-- END WHY VNET --}}
    {{-- features of email section start --}}
    <section class="email_features">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="section-title text-center mb-40">
                        <h3 class="text-center section-title">{{ $single->feature_title ?? '' }}
                            <span>{{ $single->feature_orange_title ?? '' }}</span>
                        </h3>
                        <p> {!! nl2br($single->feature_desc ?? '') !!}</p>
                    </div>
                </div>
            </div>
            <div class="row justify-content-center g-4 ml-0">
                @foreach ($features as $item)
                    <div class="col-xl-6 col-lg-6 col-sm-6">
                        <div class="dm-pp-domain-item position-relative overflow-hidden zindex-1 match-height-item">
                            {{-- <div class="icon-wrapper">
                                    <i class="@php echo $item->icon; @endphp"></i>
                                </div> --}}
                            <h3 class="mt-4">{{ $item->title ?? '' }}</h3>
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
    {{-- features of email section end --}}
    {{-- advantage section --}}
    <section class="email_advantages">
        <div class="container">
            <h3 class="section-title text-center" data-aos="fade-up"> {{ $single->advantage_title ?? '' }}<span>
                    {{ $single->advantage_orange_title ?? '' }}</span></h3>
            <p data-aos="fade-left"> {!! nl2br($single->advantage_desc ?? '') !!}</p>
            <div class="row">
                @foreach ($advantage as $key => $support)
                    <div class="col-md-12">
                        <div class="match-height-item">
                            @if ($key % 2 == 0)
                                <div class="d-flex main_div flex_wrap align-items-center">
                                    <div class="width_100 text-center">
                                        <img src="{{ asset('web/images/mailserver/' . $support->pic) }}"
                                            class="rounded" alt=""></li>
                                    </div>
                                    <div class="width_100 title_and_description">
                                        <h3 class="title">{{ $support->title ?? '' }}</h3>
                                        <p class="description">{!! nl2br($support->desc ?? '') !!}</p>
                                    </div>
                                </div>
                            @else
                                <div class="d-flex main_div flex_wrap align-items-center">
                                    <div class="width_100 title_and_description">
                                        <h3 class="title">{{ $support->title ?? '' }}</h3>
                                        <p class="description">{!! nl2br($support->desc ?? '') !!}</p>
                                    </div>
                                    <div class="width_100 text-center">
                                        <img src="{{ asset('web/images/mailserver/' . $support->pic) }}"
                                            class="rounded" alt=""></li>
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
    {{-- end advantage section --}}
    {{-- migration section of start --}}
    <section class="migrate-hosting email_migration bg-primary-gradient position-relative zindex-1">
        <div class="container">
            <div class="row justify-content-between align-items-center">
                @foreach ($migration as $data)
                    <div class="col-xl-5 col-lg-6 order-2 order-lg-1">
                        <div class="migrate-content">
                            {{-- <h2 class="mb-4">{{ $data->title ?? '' }}</h2>
                                <p class="mb-50 text-white">{!! nl2br($data->desc ?? '') !!} </p> --}}
                            <h3 class="section-title" data-aos="fade-up"> {{ $data->title ?? '' }}<span>
                                    {{ $data->orange_title ?? '' }}</span></h3>
                            <p class="mb-50 text-white">{!! nl2br($data->desc ?? '') !!} </p>
                            <a href="{{ $data->link ?? '' }}"><button class="talk btn-custom-primary btn-yellow">Call
                                    us</button></a>
                        </div>
                    </div>
                    <div class="col-lg-5 order-1 order-lg-2">
                        <div class="migrate-feature-img mb-5 mb-lg-0">
                            <img src="{{ asset('web/images/mailserver/' . $data->pic) }}" class="rounded"
                                alt="">
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    {{-- migration section of end --}}
    {{-- chat with us section srart --}}
    <section class="ready_to_get_started">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <img src="{{ asset('web/vnet/images/email_support.png') }}" alt="email_support">
                </div>
                <div class="col-md-6">
                    <h3 class="section-title">
                        {{ $chat[0]->title ?? '' }}
                        <span>{{ $chat[0]->orange_title ?? '' }}</span>
                    </h3>
                    <p> {!! nl2br($chat[0]->desc ?? '') !!} </p>

                    @foreach ($chat as $data)

                        <div class="sh-feature-list text-start mb-40">
                            {!! nl2br($data->list ?? '') !!}
                        </div>
                        <a class="template-btn  rounded-pill btn-custom-primary" href="{{ $data->link }}">Get
                            Started</a>
                        {{-- <a class="template-btn rounded-pill btn-custom-primary" href="{{$data->link_one}}">Chat With Us</a> --}}
                        <button onclick="Tawk_API.toggle()" class="ttemplate-btn rounded-pill btn-custom-primary">Chat
                            With Us</button>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
    {{-- chat with us section end --}}


    {{-- FAQ section start --}}
    <section class="email_faq sh-control-panel position-relative overflow-hidden zindex-1">
        <div class="bg-cloud-faq">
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
                    @foreach ($faq as $img)
                        <div class="col-lg-6">
                            <div class="sh-cp-right position-relative zindex-1">
                                <img src="{{ asset('web/images/mailserver/' . $img->pic) }}" alt="notfound">
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
    {{-- FAQ section end --}}
</main>

@include('web.vnet.footer')

<!-- changeable -->
@include('web.custom.custom-script')
<!-- changeable ends -->
@include('web.custom.custom-link')

@include('web.vnet.vnet-script')
<script>
    // select dropdown design change
    $('select').each(function() {
        var $this = $(this),
            numberOfOptions = $(this).children('option').length;
        $this.addClass('select-hidden');
        $this.wrap('<div class="select"></div>');
        $this.after('<div class="select-styled"></div>');
        var $styledSelect = $this.next('div.select-styled');
        $styledSelect.text($this.children('option').eq(0).text());
        var $list = $('<ul />', {
            'class': 'select-options'
        }).insertAfter($styledSelect);
        for (var i = 0; i < numberOfOptions; i++) {
            $('<li />', {
                text: $this.children('option').eq(i).text(),
                rel: $this.children('option').eq(i).val()
            }).appendTo($list);
            if ($this.children('option').eq(i).is(':selected')) {
                $('li[rel="' + $this.children('option').eq(i).val() + '"]').addClass('is-selected')
            }
        }

        var $listItems = $list.children('li');
        $styledSelect.click(function(e) {
            e.stopPropagation();
            $('div.select-styled.active').not(this).each(function() {
                $(this).removeClass('active').next('ul.select-options').hide();
            });
            $(this).toggleClass('active').next('ul.select-options').toggle();
        });

        $listItems.click(function(e) {
            e.stopPropagation();
            $styledSelect.text($(this).text()).removeClass('active');
            $this.val($(this).attr('rel'));
            $list.find('li.is-selected').removeClass('is-selected');
            $list.find('li[rel="' + $(this).attr('rel') + '"]').addClass('is-selected');
            $list.hide();
        });

        $(document).click(function() {
            $styledSelect.removeClass('active');
            $list.hide();
        });
    });

    function calculate_total_amount($container) {
        let no_of_email = $container.find('.no_of_email').val();
        let closestPriceElement = $container.find('.price');
        let total = parseFloat(no_of_email) * parseFloat(closestPriceElement.val());
        $container.find('.total_price').val(total);
        update_total_sum();
    }

    function update_total_sum() {
        let totalSum = 0;
        $('.total_price').each(function() {
            let totalValue = parseFloat($(this).val());
            if (!isNaN(totalValue)) {
                totalSum += totalValue;
            }
        });
        $('.total_sum').text('₹ ' + totalSum);
    }

    $(document).on("keyup", ".no_of_email", function() {
        let $container = $(this).closest('.email_plan_container');
        calculate_total_amount($container);
    });

    // Onclick Buy now buton
    $(document).on("click", ".buy_produc_data", function() {
        var allInputsEmpty = true;
        $('.no_of_email').each(function() {
            if ($(this).val() !== '') {
                allInputsEmpty = false;
                return false;
            }
        });
        if (allInputsEmpty) {
            $('.buy_now_erorr').text('Please Choose At least one Plan to Proceed');
        } else {
            var email_plan_arr = [];
            $(".email_plan_container").each(function() {
                var traous = $(this).children().siblings('.price_par').siblings().children().siblings(
                    '.no_of_email').val();
                if (traous != '') {
                    const planId = $(this).data('planid');
                    var storage = $(this).children().siblings('.no_of_email_par').siblings().children()
                        .siblings('.storage').val();
                    var no_of_email = $(this).children().siblings('.price_par').siblings().children()
                        .siblings('.no_of_email').val();
                    var total_price = $(this).children().siblings('.total_price_par').children(
                        '.total_price').val();
                    var billing_cycle = $(this).children().siblings('.billing_cycle_par').children('p')
                        .siblings().find('.billing_cycle option:selected').val();
                    var billing_id = $(this).children().siblings('.billing_cycle_par').children('p')
                        .siblings().find('.billing_cycle option:selected').attr("id");
                    var price = $(this).children().siblings('.price_par').children('.price').val();

                    var plan_data = {
                        storage: storage,
                        billing_cycle: billing_cycle,
                        no_of_email: no_of_email,
                        price: price,
                        total_price: total_price,
                        billing_id: billing_id,
                        planId: planId,
                    };
                    email_plan_arr.push(plan_data);
                }
            });

            var billingIds = email_plan_arr.map(function(item) {
                return item.billing_id;
            }).join(',');

            var planIds = email_plan_arr.map(function(item) {
                return item.planId;
            }).join(',');

            var no_of_emails = email_plan_arr.map(function(item) {
                return item.no_of_email;
            }).join(',');

            const support = false;
            const plan_type = $('.item').data('plan_type');
            // Store Data in cartdata Table of clientarea and 4redirect Client area
            $.ajax({
                url: `{{ route('saveSessionValue') }}`,
                method: 'POST',
                data: {
                    _token: `{{ csrf_token() }}`,
                    planId: planIds,
                    selectedPlanPriceId: billingIds,
                    support: support,
                    plan_type: plan_type,
                    no_of_emails: no_of_emails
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


            console.log('Billing Ids in sting : ', billingIds);
            console.log('plan Ids in sting : ', planIds);
            console.log('No of emails in sting : ', no_of_emails);
            console.log('full obejct : ', email_plan_arr);
        }
        return true;
    });
</script>
