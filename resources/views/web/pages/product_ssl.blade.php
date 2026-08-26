<?php

use App\Http\Controllers\StaticController;
use App\Models\SSLCertificateFeature;
use Illuminate\Support\Env;

$client_url = Env::get('CLIENT_URL');
$sliders = StaticController::fetchSliders('SSL', $slug);
$benefits = StaticController::fetchAllContent(new SSLCertificateFeature(), 'BENEFITS', $slug);
$faqs = StaticController::fetchFaqs($slug);
$certificates = StaticController::fetchAllContent(new SSLCertificateFeature(), 'CERTIFICATES', $slug);
$dvcertificates = StaticController::fetchAllContent(new SSLCertificateFeature(), 'DVCERTIFICATES', $slug);
$installations = StaticController::fetchAllContent(new SSLCertificateFeature(), 'INSTALLATION', $slug);
$supports = StaticController::fetchAllContent(new SSLCertificateFeature(), 'SUPPORT', $slug);
$anytimes = StaticController::fetchAllContent(new SSLCertificateFeature(), 'ANYTIME', $slug);
$seoData = StaticController::fetchAllContent(new SSLCertificateFeature(), 'SEO', $slug);
$plans = StaticController::fetchSSLPlan($slug);

$sslplansdata = [];
$ssl_plan_type = $plans->data->ssl_type;
if ($plans) {
    $ssl_plan = $plans->data->ssl_plan;
    foreach ($ssl_plan as $key => $value) {
        $sslplansdata[$key]['id'] = $value->id;
        $sslplansdata[$key]['ssl_plan_name'] = $value->ssl_plan_name;
        $sslplansdata[$key]['price'] = $value->price;
        $sslplansdata[$key]['billing_id'] = $value->billing_id;
        $sslplansdata[$key]['billing_cycle'] = $value->billing_cycle;
        $sslplansdata[$key]['billing'] = $value->billing;
    }
}
$spec = [];
$specification_specs = $plans->data->specification;
foreach ($specification_specs as $key => $value) {
    $spec[$key]['spec_name'] = $value->spec_name;
    $spec[$key]['spec_note'] = $value->spec_note;
}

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
    {{-- banner area stop --}}

    {{-- Benefits of SSL/TLS Certificates Start --}}
    <section class="popular-product-area vnetarea vnet-sction benefits">
        <div class="container">
            <h3 class="section-title">{{ $single->benefits_title ?? '' }} <span>
                    {{ $single->benefits_orange_title ?? '' }}</span></h3>
            {{-- @php
            $lastWord = explode(' ', $single->benefits_title ?? '');
            $title =  preg_replace('/\w+\s+\w+\s*$/', '', $single->benefits_title ?? '');
            @endphp
            <h3 class="section-title">{{ $title ?? '' }}<span> {{ $lastWord[count($lastWord) - 2?? '']}} {{ $lastWord[count($lastWord) - 1] ?? '' }}</span></h3> --}}
            <center>
                <p>{{ $single->benefits_desc ?? '' }}</p>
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

    {{-- plan section start --}}
    <section class="ssl_plan">
        <div class="container">
            <h3 class="text-capitalize section-title text-center"> {{ $single->price_title ?? '' }} <span>
                    {{ $single->price_orange_title ?? '' }} </span> </h3>
            <p class="text-center">Buy SSL certificates at lowest price <span
                    style="color: #50aa27; text-transform: uppercase; font-weight: 800;">save up to 85%</span></p>
            <div id="fpost">
                <input type="hidden" name="QuickLimit" id="QuickLimit" value="1">
                <input type="hidden" name="IsScroll" id="IsScroll" value="0">
                <div id="fpost" class="row post-list-main">
                    @if ($ssl_plan_type == 'product')
                        @foreach ($sslplansdata as $list)
                            <div class="post-list col-xl-3 col-lg-4 col-md-6 col-sm-12 col-12 popular-post item"
                                data-planid="{{ $list['id'] }}" data-plan_type="SSL">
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
                                                href="https://www.ssl2buy.com/comodo-positive-ssl.php">{{ $list['ssl_plan_name'] }}</a>
                                        </h3>
                                        <div class="post-list-price">
                                            <span class="rrp_price"></span>
                                            <input type="hidden" class="billing_id" id="billing_id"
                                                value="{{ $list['billing_id'] }}">
                                            <span class="main_price planPrice">₹ {{ $list['price'] }}</span>
                                        </div>
                                        <div id="post-list-button" class="post-list-button"><span
                                                class="template-btn rounded-pill btn-custom-primary btnpurchase">Buy
                                                Now</span></div>

                                    </div>
                                    <div class="post-list-bottom">
                                        {{-- @dd($spec); --}}
                                        <ul>
                                            @foreach ($spec as $item)
                                                <li><i class="fa fa-dot-circle-o"
                                                        style="color:#ffad33; margin-right:3px"></i>
                                                    {{ $item['spec_name'] }} </li>
                                            @endforeach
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
                                                        <option value="{{ $list['billing_cycle'] }}">
                                                            {{ $list['billing_cycle'] }}</option>
                                                    </select>
                                                </div>
                                                <div class="post-list-popup-price"><span>INR</span> ₹
                                                    {{ $list['price'] }}</div>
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
                        @endforeach
                    @endif
                    {{--  <div class="post-list col-xl-3 col-lg-4 col-md-6 col-sm-12 col-12 popular-post" id="301">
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
                                        href="https://www.ssl2buy.com/comodo-positive-ssl.php">Comodo PositiveSSL
                                        Certificate</a></h3>
                                <div class="post-list-price">
                                    <span class="rrp_price">₹ 39.20</span>
                                    <span class="main_price">₹ 8</span>
                                </div>
                                <div id="post-list-button" class="post-list-button"><span
                                        class="template-btn rounded-pill btn-custom-primary btnpurchase">Buy Now</span></div>

                            </div>
                            <div class="post-list-bottom">
                                <ul>
                                    <li><i class="fa fa-dot-circle-o" style="color:#ffad33; margin-right:3px"></i> 1 Domain </li>
                                    <li><i class="fa fa-dot-circle-o" style="color:#ffad33; margin-right:3px"></i> Quick Validation</li>
                                    <li><i class="fa fa-dot-circle-o" style="color:#ffad33; margin-right:3px"></i> 256-bit Encryption</li>
                                    <li><i class="fa fa-dot-circle-o" style="color:#ffad33; margin-right:3px"></i> Fast SSL Issuance</li>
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
                                                <option value="5" data-price="8" data-year="5">5 year @ ₹ 8/yr.</option>
                                                <option value="4" data-price="8.38" data-year="4">4 year @ ₹ 8.38/yr.</option>
                                                <option value="3" data-price="8.67" data-year="3">3 year @ ₹ 8.67/yr.</option>
                                                <option value="2" data-price="9" data-year="2">2 year @ ₹ 9/yr.</option>
                                                <option value="1" data-price="10" data-year="1">1 year @ ₹ 10/yr.</option>
                                            </select>
                                        </div>
                                        <div class="post-list-popup-price"><span>INR</span> ₹ 40</div>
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
                    </div> --}}
                </div>
            </div>
        </div>
    </section>
    {{-- plan section stop --}}

    {{-- Our Best SSL Certificate Start --}}
    <section class="brand-detail-section">
        <div class="container">
            <h3 class="section-title text-center" data-aos="fade-up">{{ $single->ssl_certificate_title ?? '' }}<span>
                    {{ $single->ssl_certificate_orange_title ?? '' }}</span></h3>
            {{-- @php
            $lastWord = explode(' ', $single->ssl_certificate_title ?? '');
            $title =  preg_replace('/\w+\s+\w+\s*$/', '', $single->ssl_certificate_title ?? '');
            @endphp
            <h3 class="section-title text-center" data-aos="fade-up">{{ $title ?? '' }}<span> {{ $lastWord[count($lastWord) - 2] ?? ''}} {{ $lastWord[count($lastWord) - 1] ?? '' }}</span></h3> --}}
            <center>
                <p>{!! nl2br($single->ssl_certificate_desc ?? '') !!}</p>
            </center>
            <div class="row image-left-content">
                @foreach ($certificates as $item)

                    <div class="col-xl-7 col-lg-7 col-md-7 col-sm-12 col-12">
                        <p data-aos="fade-left"> {!! nl2br($item->desc ?? '') !!}</p>
                        <span class="features-list-li">
                            {!! nl2br($item->list ?? '') !!}
                        </span>
                    </div>
                    <div class="col-xl-5 col-lg-5 col-md-5 col-sm-12 col-12">
                        <h5>{{ $item->title ?? '' }}</h5>
                        <p><img class="brandlogos entered lazyloaded" width="525" height="287"
                                src="{{ asset('web/images/ssl/' . $item->pic) }}" alt="#"></p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    {{-- Our Best SSL Certificate Stop --}}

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
                                                                    {!! nl2br($item->list ?? '') !!}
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

    {{-- dv certificate start --}}
    <section class="dv_certificate">
        <div class="container">
            <h3 class="section-title text-center" data-aos="fade-up">{{ $single->ssl_dvcertificate_title ?? '' }}
                <span>{{ $single->ssl_dvcertificate_orange_title ?? '' }}
                </span>
            </h3>
            <center>
                <p>{{ $single->ssl_dvcertificate_desc ?? '' }}</p>
            </center>
            <div class="row image-left-content">
                @foreach ($dvcertificates as $item)
                    <div class="col-xl-7 col-lg-7 col-md-7 col-sm-12 col-12">
                        <p data-aos="fade-left">{!! nl2br($item->desc ?? '') !!}</p>
                        <span class="features-list-li">
                            {!! nl2br($item->list ?? '') !!}
                        </span>
                    </div>
                    <div class="col-xl-5 col-lg-5 col-md-5 col-sm-12 col-12">
                        <h5>{{ $item->title ?? '' }}</h5>
                        <p><img width="400" height="402" src="{{ asset('web/images/ssl/' . $item->pic) }}"
                                alt="#"></p>
                    </div>

                @endforeach
            </div>
        </div>
    </section>
    {{-- dv certificate stop --}}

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
                                {{ $single->support_title ?? '' }} <span>{{ $single->support_orange_title ?? '' }}
                                </span></h3>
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
    // for video
    setInterval(function() {
        if (document.activeElement instanceof HTMLIFrameElement) {
            document.getElementById('cover').style.opacity = 0;
            document.getElementById('player').style.opacity = 1;
        }
    }, 50);

    // open popup
    $(".post-list-button").click(function() {
        $(this).closest('.post-list').addClass('active');
        // $(this).parent().parent().parent('.post-list').addClass('active');
    });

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
</script>

@include('web.vnet.footer')
@include('web.custom.custom-script')
@include('web.custom.custom-link')
@include('web.vnet.vnet-script')
