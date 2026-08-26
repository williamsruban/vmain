<?php

use App\Http\Controllers\StaticController;
use App\Models\MainmenuFeature;
use Illuminate\Support\Env;

$features = StaticController::fetchAllContent(new MainmenuFeature(), 'FEATURE', $slug);
$supports = StaticController::fetchAllContent(new MainmenuFeature(), 'SUPPORT', $slug);
$anytimes = StaticController::fetchAllContent(new MainmenuFeature(), 'ANYTIME', $slug);
$includes = StaticController::fetchAllContent(new MainmenuFeature(), 'INCLUDE', $slug);
$benefitration = StaticController::fetchAllContent(new MainmenuFeature(), 'BENEFITRATION', $slug);
$about = StaticController::fetchAllContent(new MainmenuFeature(), 'ABOUT', $slug);
$benefits = StaticController::fetchAllContent(new MainmenuFeature(), 'BENEFITS', $slug);
$migration = StaticController::fetchAllContent(new MainmenuFeature(), 'MIGRATION', $slug);
$section_order = StaticController::fetchSectionOrder('WEB', $slug);
$seoData = StaticController::fetchAllContent(new MainmenuFeature(), 'SEO', $slug);
// dd($seoData);
$webhosting = StaticController::fetchAllContent(new MainmenuFeature(), 'WEBHOSTING', $slug);
$explore = StaticController::fetchAllContent(new MainmenuFeature(), 'EXPLORE', $slug);
$start = StaticController::fetchAllContent(new MainmenuFeature(), 'START', $slug);
$testims = StaticController::fetchAllContent(new MainmenuFeature(), 'TESTIM', $slug);
$faqs = StaticController::fetchFaqs($slug);
$planList = StaticController::fetchAllContent(new MainmenuFeature(), 'PLAN', $slug);
$domainpList = StaticController::fetchAllContent(new MainmenuFeature(), 'DOMAIN', $slug);
$whyvnetCard = StaticController::fetchAllContent(new MainmenuFeature(), 'WHYVNET', $slug);
// dd($start);
// $submenufeature = StaticController::fetchSubmenuFeature($slug);
// $plans = StaticController::fetchplan($slug);

$sliders = StaticController::fetchSliders('MAIN', $slug);
$technicals = StaticController::getTechList('WEB', $slug);
$assurance = StaticController::VnetAssurancelist('WEBHOSTING', $slug);
$menu = StaticController::fetch_all_menu();
$App_url = Env::get('APP_URL');
?>

@if (empty($seoData) || $slug == 'domain-names')
    <x-page-open title="{{ $slug }}" description="" image="" url="https://vnetindia.com/" />
@else
    @foreach ($seoData as $seo)
        <x-page-open title="{{ $seo->title }}" description="{{ $seo->desc }}" image=""
            url="https://vnetindia.com/" />
    @endforeach
@endif


{{-- changeable --}}
@include('web.custom.custom-link')
@include('web.vnet.vnet-links')
@include('web.vnet.navbar')

<style>
    .Clients section {
        padding: 25px 0 !important;
    }

    .single_feature_item_13:hover i {
        color: #fff;
    }

    .os-slider .cu-rating {
        color: #000 !important;
    }

    .wantfree {
        padding: 40px 0 !important;
    }

    .our_box .tecnical_ul_ml li span {
        margin-left: 80px;
    }

    .technical_specifications table {
        width: 50%;
    }

    .cr_head {
        background: #fff;
        box-shadow: 0 3px 6px #00000029;
        color: #03234d;
        justify-content: center;
        border: 1px solid #fff;
    }

    .cr_head th {
        border: 1px solid #fff;
    }

    thead tr {
        border: 1px solid #fff;
    }

    tbody tr {
        border: 1px solid #fff;
    }

    tbody td {
        border: 1px solid #fff;
    }

    .cr_head th {
        background-color: #fff;
        color: #03234d;
        padding: 10px;
        border-right: 1px solid #03234d;
    }

    tbody tr td {
        padding: 10px;
    }

    p {
        color: #333;
        font-size: 18px;
    }

    .feature_area_2 .slick-slide img {
        display: block;
        width: 40% !important;
        float: right;
    }

    .single_feature_item_2 {
        margin: 30px 30px 50px 0;
    }

    #Benefits-linux-reseller .service-wrap {
        padding: 30px 30px;
    }

    .feature_area_2 .slick-prev::before {
        font-family: FontAwesome;
        content: "\f053";
        color: #ffad03;
    }

    .feature_area_2 .slick-next::before {
        font-family: FontAwesome;
        content: "\f054";
        color: #ffad03;
    }

    .feature_area_2 .slick-prev,
    .slick-next {
        border: 1px solid #03234d !important;
        width: 35px;
        height: 35px;
        z-index: 1;
    }

    .icon_color {
        margin-right: 5px;
        color: #FFAD33;
        font-weight: 900;
    }

    .list_data {
        color: #03234d;
        font-family: 'Poppins';
        font-weight: 600;
        line-height: 28px;
        padding: 5px 0px;
    }

    p {
        font-size: 15px;
    }

    .jslink {
        cursor: pointer;
    }

    #Benefits-linux-reseller .jslink p:hover {
        color: #FFAD33 !important;
    }

    .btn-primary {
        margin: 10px !important;
        padding: 10px 21px !important;
        background-color: #03234d !important;
        border-color: #03234d !important;
    }

    .blog_img {
        height: 220px;
        width: 100%;
        object-fit: cover;
    }

    .menu-item {
        background-color: #03234d;
        border-radius: 5px;
        padding: 15px;
        text-align: center;
        color: #fff;
        transition: background-color 0.3s ease;
        height: 65px !important;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .menu-item i {
        font-size: 17px;
        margin-right: 5px;
    }

    .menu-item:hover {
        background-color: #FFAD33;
    }

    .why-choose-cloudy {
        background-image: none;
    }

    .data-security .box-a {
        background-color: #0066ff3b;
    }

    .data-security .box-a h3 {
        color: #03234d;
    }

    .data-security .box-a p {
        font-weight: 500;
        color: #813b00 !important;
        text-align: center;
    }

    @media (max-width: 1024px) {

        .feature_area_2 .slick-prev,
        .slick-next {
            margin-left: -15px;
        }
    }

    @media (max-width: 991px) {
        .technical_specifications table {
            width: 100%;
        }

        .wantfree_mb {
            margin-bottom: 1rem;
        }
    }

    @media (max-width: 767px) {
        .whyarewe {
            display: block;
        }

        #Technical-Specification-4 .icon-wrapper {
            margin: 0;
        }
    }

    @media (max-width: 348px) {
        .hm9-feedback-single {
            margin: 0 15px 50px;
        }

        .clients_info {
            margin: 80px 10px 20px auto;
        }
    }

    @media (min-width: 320px) and (max-width: 360px) {

        body .banner__slider .slider,
        body .banner__slider .slide {
            height: 70vh;
        }
    }

    @media (min-width: 320px) and (max-width: 1024px) {

        div#subtitleparagraph {
            font-size: 1rem !important;
        }
    }
</style>
{{-- main body area start --}}
<main class="mainbody-area webHostingMain">
    {{-- banner section start --}}
    <section class="banner__slider">
        {{-- sider --}}
        <div class="slider stick-dots">
            @if (count($sliders))
                @foreach ($sliders as $slide)
                    <div class="slide" style="background:{{ $slide->bg_color ?? '' }}">
                        <div class="slide__content slide__content__left col-xl-6 col-lg-6 col-md-6 col-sm-12 col">
                            <div class="slide__content--headings text-left">
                                {{-- <p class="animated top-title" data-animation-in="fadeInUp" data-delay-in="0.3">
                                    {{ $slide->title ?? '' }} </p> --}}
                                <h2 class="animated top-title" data-animation-in="fadeInUp" data-delay-in="0.3"
                                    style="font-size:1.5rem !important; font-weight:700 !important;">
                                    {{ $slide->title ?? '' }} </h2>
                                <p class="animated title" data-animation-in="fadeInUp"
                                    style="font-size:1rem !important; font-weight:600 !important;"
                                    id="subtitleparagraph">
                                    {{ $slide->subtitle ?? '' }}</p>
                                {{-- <h2 class="animated title" data-animation-in="fadeInUp">{{ $slide->subtitle ?? '' }}
                                </h2> --}}
                                <ul class="animated" data-animation-in="fadeInUp">
                                    @foreach ($slide->Sliderlist as $item)
                                        <li><i class="fa fa-check"></i> {{ $item->list ?? '' }}</li>
                                    @endforeach
                                </ul>

                                @if ($slug !== 'vps-hosting')
                                    <a href="{{ url('/client/plancomparison') }}?submenu_slug={{ @lastSegment(request()->path()) }}"
                                        class="btn-light btn button-custom animated btn-custom-primary mt-1"
                                        data-animation-in="fadeInUp" target="_blank">Explore Plans</a>

                                    <a href="#Technical-Specification-2"
                                        class="btn-light btn button-custom animated btn-custom-primary mt-1"
                                        data-animation-in="fadeInDown">View All Submenu</a>
                                @endif
                            </div>
                        </div>
                        <div class="slide__content_img slide__content_img_right col-xl-6 col-lg-6 col-md-6 col-sm-12 col"
                            style="display: flex;justify-content: end;">
                            <img class="animated top-title" data-animation-in="fadeInRight" data-delay-in="0.3"
                                src="{{ asset('web/images/slider/' . $slide->pic) }}" alt="#">
                        </div>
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
                                style="font-size:1rem !important; font-weight:600 !important;" id="subtitleparagraph">
                                Testtt</p>
                            <ul class="animated" data-animation-in="fadeInUp">
                                <li><i class="fa fa-check"></i> 9 Data Centres across 5 countries</li>
                                <li><i class="fa fa-check"></i> Quickest Response time - 15 minutes</li>
                                <li><i class="fa fa-check"></i> Multilingual support - 7+ Regional Languages</li>
                            </ul>
                            <a href="{{ url('/client/plancomparison') }}?submenu_slug={{ @lastSegment(request()->path()) }}"
                                class="btn-light btn button-custom animated btn-custom-primary mt-1"
                                data-animation-in="fadeInUp" target="_blank">Explore Plans</a>
                            <a href="#Technical-Specification-2"
                                class="btn-light btn button-custom animated btn-custom-primary mt-1"
                                data-animation-in="fadeInDown">View All Submenu</a>
                        </div>
                    </div>
                    <div class="slide__content_img slide__content_img_right col-xl-6 col-lg-6 col-md-6 col-sm-12 col"
                        style="display: flex;justify-content: end;">
                        <img class="animated top-title" data-animation-in="fadeInRight" data-delay-in="0.3"
                            src="{{ asset('web/home/images/web-migrations.png') }}" alt="#">
                    </div>
                </div>
            @endif
        </div>
        <svg xmlns="http://www.w3.org/2000/svg" style="display: none;">
            <symbol xmlns="http://www.w3.org/2000/svg" viewBox="0 0 44 44" width="44px" height="44px" id="circle"
                fill="none" stroke="currentColor">
                <circle r="20" cy="22" cx="22" id="test">
            </symbol>
        </svg>
    </section>
    {{-- banner section ends --}}

    {{-- Domain Search Section Start --}}
    @if ($slug == 'domain-names')
        {{-- Domain Search --}}
        <section class="domain-names">
            <div class="topdescription">
                <h2 class="text-center">
                    Domain name search –
                    <span style="color:#ffad33; ">buy a domain in minutes</span>
                </h2>
                <p class="text-center">It’s easy – simply enter your desired domain name and instantly check its
                    availability. Register it before someone else will.</p>
            </div>
            <div class="searchdomainbtn container">
                <div class="form-group">
                    <div class="row container d-flex justify-content-between align-items-center m-auto">
                        <div class="col-lg-10 col-md-8 col-sm-12 col-12 mt-1 mb-1">
                            <input type="text" name="domainsearch" id="domainsearch" class="form-control"
                                placeholder="Type in that perfect domain name" required>
                        </div>
                        <div class="col-lg-2 col-md-4 col-sm-12 col-12 mt-1 mb-1">
                            <button name="domainsearchbtn" id="domainsearchbtn" class="form-control btn">Search</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="domaincard">
                <div class="row container m-auto d-flex justify-content-center">
                    @if ($domainpList && $domainpList->isNotEmpty())
                        @foreach ($domainpList as $item)
                            <div
                                class="col-lg-2 col-md-4 col-sm-4 col-6 mt-2 mb-2 d-flex justify-content-center w-auto">
                                <div class="card">
                                    <div class="card-body domain-list-card">
                                        <h4 class="card-title">{{ $item->title }}</h4>
                                        <h6 class="card-subtitle mb-2 text-center">₹{{ $item->desc }}</h6>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="col-lg-2 col-md-4 col-sm-4 col-6 mt-2 mb-2 d-flex justify-content-center w-auto">
                            <div class="card">
                                <div class="card-body domain-list-card">
                                    <h4 class="card-title">No Domains Available</h4>
                                    <h6 class="card-subtitle mb-2 text-center">Please check back later.</h6>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <div class="transfersection">
                <p>Already have a domain? <a href="javascript:void(0)"
                        style="border-bottom: 1px solid #03234d;">Transfer
                        it</a></p>
            </div>
        </section>

        {{-- Benefits of Domain --}}
        <section class="banefitsofdomain">
            <div class="cus2-wrd-mn-container">
                <div class="cus2-wrd-hdrttl"><strong>BENEFITS OF OWNING A <span
                            style="color:#ffad33; ">DOMAIN</span></strong></div>
                @if ($domainpList && $domainpList->isNotEmpty())
                    <div class="cus2-wrd-container">

                        @foreach ($benefits as $item)
                            <div class="cus2-wrd-rw">
                                <div class="cus2-wrd-srnmbx">
                                    <div class="cus2-wrd-srnmbg cus2-wrd-srnmbg"></div>
                                    <div class="cus2-wrd-srnm">{{ $loop->iteration }}</div>
                                </div>
                                <div class="cus2-wrd-pntr-bx">
                                    <div class="cus2-wrd-pntr-lin"></div>
                                    <div class="cus2-wrd-pntr-round"></div>
                                </div>
                                <div class="cus2-wrd-content-bx">
                                    <div class="cus2-wrd-ttl"><strong>{{ $item->title }}</strong>
                                    </div>
                                    <div class="cus2-wrd-dsc">{{ $item->desc }}</div>
                                </div>
                            </div>
                        @endforeach

                    </div>
                @else
                    <div class="cu2-wrd-container">test</div>
                @endif
            </div>
        </section>

        {{-- Hosting Plan --}}
        <section class="hosting-plan">
            <div class="row.container m-auto">
                <h1 class="text-center">Looking for <span style="color :#ffad33;">something</span> else?</h1>
                <div class="row container m-auto">
                    @if ($domainpList && $domainpList->isNotEmpty())
                        @foreach ($planList as $item)
                            <div class="col-lg-3 col-md-6 col-sm-6 col-12 mt-2 mb-2">
                                <div class="card p-4" style="border: 1px solid #03234d">
                                    <img class="card-img-top w-50 m-auto"
                                        src="{{ asset('web/images/' . $item->pic) }}" alt="Hosting Plan Image">
                                    <div class="card-body" style="padding-bottom: 0px;">
                                        <div class="card-title">
                                            <h5 class="text-center">{{ $item->title }}</h5>
                                        </div>
                                        <div class="card-text m-auto text-center">
                                            <a href="{{ url($item->link) }}" target="_blank">
                                                <button class="btn btn-primary" id="viewallplansbuttons"
                                                    style="padding: 6px !important;">
                                                    View All Plans
                                                </button>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="test">test</div>
                    @endif
                </div>
            </div>
        </section>

        {{-- Why Vnet-India Section --}}
        {{-- <section class="feature_area_13 section_padding_2">
            <div class="container">
                <div class="row justify-content-center ">
                    <div class="col-md-8">
                        <div class="section_main_6">
                            <h3 class="section-title text-center">Why <span style="color: #ffad33;">Vnet-India</span>
                                ?</h3>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6">
                        <div class="single_feature_item_13 match-height-item" style="">
                            <i class="mi-ic_fluent_contact_card_ribbon_16_regular choose_icon"></i>
                            <h3>High Uptime </h3>
                            <p>Uptime is the duration that shows the availability of your website for accessibility
                                across
                                the globe. What if, the hosting server is down? Your website will be down and you would
                                lose
                                hard-earned credibility, and much more. Always choose a fast shared hosting server with
                                good
                                uptime performance. Enquire about server quality, maintenance schedule, data centers
                                location, and more to be double sure about uptime.</p>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6">
                        <div class="single_feature_item_13 match-height-item" style="">
                            <i class="mi-shield-fill-check choose_icon"></i>
                            <h3>Multi-Layered Security </h3>
                            <p>Security is a major concern for many people especially when it comes to their data. The
                                internet is full of hackers, malware, and viruses that can compromise the security of
                                your
                                stuff. There are limited efficient ways to protect your online identity and files. Tools
                                such as VPN and Antivirus work well for people who want to protect their server from
                                cyber
                                attacks and other threats. But we provide these services and more to ensure the safety
                                of
                                your data.</p>
                        </div>
                    </div>

                    <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6">
                        <div class="single_feature_item_13 match-height-item" style="">
                            <i class="mi-hexagon-half choose_icon"></i>
                            <h3>Years of Experience</h3>
                            <p>Our state-of-art-Data Center highly focuses on reliability & security, We provide
                                best-in-class services and powerful servers tailored to fulfill your needs.Our Tier-3
                                Data
                                center enables us to provide you with a guaranteed uptime of 99.99%. How? Because we
                                have
                                been providing web hosting solutions from more than 11 years by now and we've done
                                exceptionally well with our client base. So why wait? Give us a chance, and see for
                                yourself.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section> --}}

        <section class="feature_area_13 section_padding_2">
            <div class="container">
                <div class="row justify-content-center ">
                    <div class="col-md-8">
                        <div class="section_main_6">
                            <h3 class="section-title text-center">Why <span style="color: #ffad33;">Vnet-India</span>
                                ?</h3>
                        </div>
                    </div>
                </div>
                <div class="row">
                    @foreach ($whyvnetCard as $items)
                        <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6">
                            <div class="single_feature_item_13 match-height-item" style="">
                                <i class="{{ $items->icon }}"></i>
                                <h3>{{ $items->title ?? '' }}</h3>
                                <p>{{ $items->desc ?? '' }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

    @endif
    {{-- Domain Search Section End --}}

    @if ($slug != 'domain-names')
        {{-- perfact start section start --}}
        {{-- <div style="padding:2% 36px;background:#ccedff" class="row">
            @if (count($start))
                @foreach ($start as $item)
                    <div class="col-lg-6">
                        <img src="{{ asset('web/images/start/' . $item->pic) }}" class="img-fluid">
                    </div>
                    <div class="col-lg-6" style="padding:51px 2%;">
                        <h1>{{ $item->title }}</h1>
                        <p>{{ $item->desc }}</p><br>
                        <button class=""
                            style="padding:16px 32px;border-radius:6px;background:teal;color:#fff;border:0;">Get
                            Started</button>
                        <button class=""
                            style="padding:16px 32px;border-radius:6px;margin:0px 11px;background:#fff;color:#000;border:0;">Explore
                            Plans</button>
                    </div>
                @endforeach
            @else
                <div class="col-lg-6">
                    <img src="{{ asset('web/images/start/1712062931_images.jpg') }}" class="img-fluid">
                </div>
                <div class="col-lg-6" style="padding:51px 2%;">
                    <h1>Perfact Start</h1>
                    <p>Descryption</p><br>
                    <button class="" style="padding:16px 32px;border-radius:6px;background:teal;color:#fff;border:0;">Get Started</button>
                    <button class="" style="padding:16px 32px;border-radius:6px;margin:0px 11px;background:#fff;color:#000;border:0;">Explore Plans</button>
            @endif

                </div>

        </div> --}}
        {{-- <section>
            @if (count($start))
                @foreach ($start as $item)
                    <div class="makemoney">
                        <div class="container">
                            <div class="row align-items-center">
                                <div class="col-lg-12 d-flex flex_wrap">
                                    <div class="col-xl-5 col-lg-5 col-md-12 col-sm-12 col-12 d-flex align-items-center aos-init aos-animate"
                                        data-aos="fade-right">
                                        <img src="{{ asset('web/images/start/' . $item->pic) }}" alt="aboutwebhosting">
                                    </div>
                                    <div class="col-xl-7 col-lg-7 col-md-12 col-sm-12 col-12 p-5">
                                        <h3 class="section-title aos-init aos-animate" data-aos="fade-up">
                                            {{ $item->title }}</h3>
                                        <p data-aos="fade-left" class="aos-init"> </p>
                                        <p>{{ $item->desc }}</p>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="makemoney">
                    <div class="container">
                        <div class="row align-items-center">
                            <div class="col-lg-12 d-flex flex_wrap">
                                <div class="col-xl-5 col-lg-5 col-md-12 col-sm-12 col-12 d-flex align-items-center aos-init aos-animate"
                                    data-aos="fade-right">
                                    <img src="http://localhost/vnet-frontend/public/web/images/webhosting/1695627834_webhosting.jpg"
                                        alt="aboutwebhosting">
                                </div>
                                <div class="col-xl-7 col-lg-7 col-md-12 col-sm-12 col-12 p-5">
                                    <h3 class="section-title aos-init aos-animate" data-aos="fade-up"> One<span>
                                            Website Hosting</span></h3>
                                    <p data-aos="fade-left" class="aos-init"> </p>
                                    <p>Single Website Hosting is the best choice for you if you want to bring all your
                                        products and services to one platform.</p>
                                    <p>It helps provide better Domain Authority, Link Building and Home page Authority.
                                    </p>
                                    <p>And if you are looking to host your Single Website, why go elsewhere when you
                                        have the most promising hosting provider in India, which has been serving its
                                        client for more than 10 years with its beyond compare services?</p>
                                    <p>Our servers are the actual and the most desirable option for you. We maintain
                                        that we offer the best-in-class servers that provide full root access and
                                        complete control of your domain.</p>
                                    <p>We are among the topmost hosting providers in India and ensure game-changing
                                        results through our services. You get 100% customized and highly optimized
                                        hosting services because we know fixed components resource is not an option for
                                        you.</p>
                                    <p></p>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            @endif

        </section> --}}
        <section class="sh-about-section overflow-hidden position-relative zindex-1" data-aos="fade-up">
            @if (count($start))
                @foreach ($start as $item)
                    <div class="container">
                        <div class="row align-items-center g-5">
                            <div class="col-lg-6">
                                <div class="sh-about-img">
                                    <img src="{{ asset('web/images/start/' . $item->pic) }}" alt="aboutwebhosting"
                                        class="img-fluid rounded">
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="sh-about-content">
                                    <h3 class="section-title"> {{ $item->title }}</h3>
                                    @foreach (explode("\n", $item->desc ?? '') as $paragraph)
                                        <p class="mb-20">{{ $paragraph ?? '' }}</p>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="makemoney">
                    <div class="container">
                        <div class="row align-items-center">
                            <div class="col-lg-12 d-flex flex_wrap">
                                <div class="col-xl-5 col-lg-5 col-md-12 col-sm-12 col-12 d-flex align-items-center aos-init aos-animate"
                                    data-aos="fade-right">
                                    <img src="http://localhost/vnet-frontend/public/web/images/webhosting/1695627834_webhosting.jpg"
                                        alt="aboutwebhosting">
                                </div>
                                <div class="col-xl-7 col-lg-7 col-md-12 col-sm-12 col-12 p-5">
                                    <h3 class="section-title aos-init aos-animate" data-aos="fade-up"> One<span>
                                            Website Hosting</span></h3>
                                    <p data-aos="fade-left" class="aos-init"> </p>
                                    <p>Single Website Hosting is the best choice for you if you want to bring all your
                                        products and services to one platform.</p>
                                    <p>It helps provide better Domain Authority, Link Building and Home page Authority.
                                    </p>
                                    <p>And if you are looking to host your Single Website, why go elsewhere when you
                                        have the most promising hosting provider in India, which has been serving its
                                        client for more than 10 years with its beyond compare services?</p>
                                    <p>Our servers are the actual and the most desirable option for you. We maintain
                                        that we offer the best-in-class servers that provide full root access and
                                        complete control of your domain.</p>
                                    <p>We are among the topmost hosting providers in India and ensure game-changing
                                        results through our services. You get 100% customized and highly optimized
                                        hosting services because we know fixed components resource is not an option for
                                        you.</p>
                                    <p></p>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </section>
        {{-- perfact start section end --}}

        {{-- about card start --}}
        {{-- <div class="row" style="margin-top:2% 0px;margin-left: 30px;margin-right: 30px;">
            @if (count($about))
            @foreach ($about as $item)
            <div class="col-lg-4 jslink hoverxn" data-href="{{$item->link}}">
                <img src="{{ asset('web/images/start/' . $item->pic) }}" style="height:250px;width:100%;object-fit:cover;"><hr style="border:2px solid;color: #06f;background: #06f;width:45%;border-radius:8px;">
                <button style="float:right;margin:10px;padding:10px 21px;" class="btn btn-primary">&gt;</button>
                <h3 style="color:#0066ff;">{{$item->title}}</h3>
                <p>{{$item->desc}}</p>
            </div>
            @endforeach
            @else
            <div class="col-lg-4 jslink hoverxn" data-href="https://www.vnetindia.co.in/">
                <img src="{{ asset('web/images/start/1712063142_images.jpg') }}" style="height:250px;width:100%;object-fit:cover;"><hr style="border:2px solid;color: #06f;background: #06f;width:45%;border-radius:8px;">
                <button style="float:right;margin:10px;padding:10px 21px;" class="btn btn-primary">&gt;</button>
                <h3 style="color:#0066ff;">Why should you choose VNET India?</h3>
                <p>Click here to start reading...</p>
            </div>
            @endif
        </div> --}}
        <section id="data-security" class="why-choose-cloudy">
            @if (count($about))
                <div class="container">
                    @foreach ($about as $item)
                        <h3 class="section-title text-center">{{ $item->heading }}</h3>
                    @endforeach
                    <div class="data-security">
                        <div class="row boxes">
                            @foreach ($about as $item)
                                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6 col-12">
                                    <a href="{{ $item->link ?? '' }}">
                                        <div class="box-a box-a_i match-height-item" style="height: 480.391px;">
                                            <img src="{{ asset('web/images/start/' . $item->pic) }}"
                                                class="img-fluid">
                                            <h4 style="color: #03234d">{{ $item->title }}</h4>
                                            <p>{{ $item->desc }}</p>
                                        </div>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @else
                <div class="container">
                    <div class="data-security">
                        <div class="row boxes">
                            <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6 col-12">
                                <div class="box-a box-a_i match-height-item" style="height: 480.391px;">
                                    <h3>Free Registrations</h3>
                                    <img src="https://vnetindia.com/web/images/free_register.png" height="10"
                                        class="img-fluid" style="transform:scale(0.9)">
                                    <h4 style="color: #03234d">Free Registrations</h4>
                                    <p>Anyone can register and start earning with our 100% free refer &amp; earn
                                        program, which has no registration fees or hidden charges.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </section>
        {{-- about card end --}}

        {{-- What You Getting start --}}
        <section class="whyarewe support-row whyarewe_bg_color">
            <div class="container">
                @foreach ($anytimes as $item)
                    <h3 class="section-title text-center title-white">{{ $item->heading ?? '' }}</h3>
                @endforeach
                <div class="text-center text-white" data-aos="fade-down"></div>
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
                            @foreach ($anytimes as $item)
                                <div
                                    class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12  order-1 order-lg-2 support_img_div">
                                    <img src="{{ asset('web/images/start/' . $item->pic) }}" class="img-fluid">
                                    {{-- <img src="https://vnetindia.com/assets/images/bge-1.png" alt="#"
                                    data-aos="fade-left" data-aos-duration="2000"> --}}
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

            </div>
        </section>
        {{-- What You Getting end --}}

        {{-- what is your client say about us start --}}
        {{-- <section class="hm9-feedback bg-white ptb-120 overflow-hidden" data-aos="fade-left">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-xl-8">
                        <div class="text-center">
                            <h3 class="section-title">What do our customer say?</h3>
                            <p class="mb-80"></p>
                        </div>
                    </div>
                </div>
                <div class="row justify-content-center g-5">
                    <div class="row client_slider ml-20">
                        @foreach ($testims as $testimonial)
                        <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12 p-40">
                            <div class="hm9-feedback-single position-relative match-height-item">
                                <span class="quote-icon position-absolute">
                                    <svg width="41" height="30" viewBox="0 0 41 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M17.9135 3.15789V20.5263C17.9135 23.0389 16.9288 25.4486 15.176 27.2252C13.4233 29.0019 11.0461 30 8.56731 30C8.15418 30 7.75798 29.8336 7.46585 29.5375C7.17373 29.2414 7.00962 28.8398 7.00962 28.4211C7.00962 28.0023 7.17373 27.6007 7.46585 27.3046C7.75798 27.0085 8.15418 26.8421 8.56731 26.8421C10.2182 26.8369 11.8001 26.1698 12.9675 24.9865C14.1348 23.8032 14.7929 22.1998 14.7981 20.5263V18.9474H3.11538C2.28913 18.9474 1.49672 18.6147 0.912475 18.0224C0.328227 17.4302 0 16.627 0 15.7895V3.15789C0 2.32037 0.328227 1.51715 0.912475 0.924926C1.49672 0.332706 2.28913 0 3.11538 0H14.7981C15.6243 0 16.4167 0.332706 17.001 0.924926C17.5852 1.51715 17.9135 2.32037 17.9135 3.15789ZM37.3846 0H25.7019C24.8757 0 24.0833 0.332706 23.499 0.924926C22.9148 1.51715 22.5865 2.32037 22.5865 3.15789V15.7895C22.5865 16.627 22.9148 17.4302 23.499 18.0224C24.0833 18.6147 24.8757 18.9474 25.7019 18.9474H37.3846V20.5263C37.3795 22.1998 36.7214 23.8032 35.554 24.9865C34.3866 26.1698 32.8048 26.8369 31.1538 26.8421C30.7407 26.8421 30.3445 27.0085 30.0524 27.3046C29.7603 27.6007 29.5962 28.0023 29.5962 28.4211C29.5962 28.8398 29.7603 29.2414 30.0524 29.5375C30.3445 29.8336 30.7407 30 31.1538 30C33.6326 30 36.0098 29.0019 37.7626 27.2252C39.5153 25.4486 40.5 23.0389 40.5 20.5263V3.15789C40.5 2.32037 40.1718 1.51715 39.5875 0.924926C39.0033 0.332706 38.2109 0 37.3846 0Z" fill="#E2E2E2" fill-opacity="0.3"></path>
                                    </svg>
                                </span>

                                <div class="d-flex align-items-center gap-5 justify-content-between">
                                    <div class="client_thumb position-relative zindex-1">
                                        <img src="{{ asset('web/images/start/' . $testimonial->pic) }}" alt="not found" class="img-fluid rounded-circle clients_img">
                                        <span class="position-absolute cap-shape zindex--1">
                                            <svg width="164" height="213" viewBox="0 0 164 213" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M23.6863 0.500128L133.426 0.81977C117.882 6.6063 107.856 18.2974 107.856 31.2788V120.675C107.856 131.333 101.904 141.026 92.194 148.074C82.4841 155.121 69.0457 159.495 54.1808 159.495C39.3131 159.497 25.8733 155.124 16.1628 148.078C6.45179 141.031 0.5 131.338 0.5 120.68V17.1247C0.5 12.5828 3.04292 8.42949 7.2381 5.39721C11.4327 2.36537 17.2489 0.482162 23.6862 0.500127C23.6862 0.500127 23.6863 0.500128 23.6863 0.500128Z" fill="white" stroke="#7E7E8F"></path>
                                                <path d="M109.525 25.1767C109.813 11.6627 121.747 0.729492 136.51 0.729492C151.273 0.729492 163.207 11.6627 163.495 25.1767H109.525Z" fill="white" stroke="#7E7E8F"></path>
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
                                <p class="p-8 mb-3 mt-20">{!! nl2br( $testimonial->desc ?? '') !!}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section> --}}
        {{-- what is your client say about us end --}}
    @endif

    {{-- explore more section start --}}
    {{-- <center>
            @if (count($explore))
                @foreach ($explore as $item)
                    <h1>{{ $item->title }}</h1>
                    <p style="max-width:900px;margin-bottom:0rem">{{ $item->desc }}</p>
                    <h2 style="color:#f00;transform: rotate(90deg);font-size: 350%;font-weight: bolder;">⦚</h2>
                @endforeach
            @else
                <h1>Explore More, With All our Options</h1>
                <p style="max-width:900px;margin-bottom:0rem">Whether you are creating your first website or you are
                    already a pro we have everything for everybody. <br> Check out our affordable plans!</p>
                <h2 style="color:#f00;transform: rotate(90deg);font-size: 350%;font-weight: bolder;">⦚</h2>
            @endif
        </center> --}}
    @if (count($explore))
        <section id="Technical-Specification-2">
            <div class="container">
                @foreach ($explore as $item)
                    <div class="agenda">
                        <div class="agenda-top">
                            <h3 class="section-title">{{ $item->title ?? '' }}</span></h3>
                            <p data-aos="fade-right">{{ $item->desc ?? '' }}</p>
                        </div>
                    </div>
                @endforeach
                <div class="row mt-3 ml-0" data-aos="fade-up">
                    @if ($menu)
                        @foreach ($menu as $item)
                            @php
                                $menu_name = $item->menu_fname . $item->menu_lname;
                                $menu_name_with_space = $item->menu_fname . ' ' . $item->menu_lname;
                                $menu_name_with_small =
                                    strtolower($item->menu_fname) . '-' . strtolower($item->menu_lname);
                            @endphp
                            @if ($menu_name_with_small == $slug)
                                @foreach ($item->submenu as $row)
                                    <div class="col-lg-3 col-md-6 col-sm-6 mb-4 jslink"
                                        data-href="{{ $App_url }}{{ $row->slug }}">
                                        <div class="menu-item match-height-item">
                                            <i class="fa-solid fa-globe mr-2"></i>
                                            <span>{{ ucwords($row->slug) }}</span>
                                        </div>
                                    </div>
                                @endforeach
                            @endif
                        @endforeach
                    @endif
                </div>
            </div>
        </section>
    @else
        <section id="Technical-Specification-2">
            <div class="container">
                <div class="agenda">
                    <div class="agenda-top">
                        <h3 class="section-title">Explore More, With <span> All our Options </span></h3>
                        <p data-aos="fade-right">Whether you are creating your first website or you are already a pro
                            we have
                            everything for everybody. Check out our affordable plans!</p>
                    </div>
                    <div class="row mt-3 ml-0" data-aos="fade-up">
                        @if ($menu)
                            @foreach ($menu as $item)
                                @php
                                    $menu_name = $item->menu_fname . $item->menu_lname;
                                    $menu_name_with_space = $item->menu_fname . ' ' . $item->menu_lname;
                                    $menu_name_with_small =
                                        strtolower($item->menu_fname) . '-' . strtolower($item->menu_lname);
                                @endphp
                                @if ($menu_name_with_small == $slug)
                                    @foreach ($item->submenu as $row)
                                        <div class="col-lg-3 col-md-6 col-sm-6 mb-4 jslink"
                                            data-href="{{ $App_url }}/{{ $row->slug }}">
                                            <div class="menu-item match-height-item">
                                                <i class="fa-solid fa-globe mr-2"></i>
                                                <span>{{ ucwords($row->slug) }}</span>
                                            </div>
                                        </div>
                                    @endforeach
                                @endif
                            @endforeach
                        @endif
                    </div>
                </div>
            </div>
        </section>
    @endif
    {{-- explore more section end --}}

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
                            @foreach ($faqs as $key => $faq)
                                <div class="accordion-single">
                                    <div class="accordion-header">
                                        <a href="#collapse{{ $key }}" data-bs-toggle="collapse"
                                            aria-expanded="false" class="collapsed">
                                            <h6 class="text-white">{{ $faq->question }}</h6>
                                        </a>
                                    </div>
                                    <div class="accordion-collapse collapse" id="collapse{{ $key }}"
                                        data-bs-parent="#cp_accordion" style="">
                                        <div class="accordion-body">
                                            <p>{{ $faq->answer }}</p>
                                        </div>
                                    </div>
                                </div>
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
    </section {{-- END FAQ --}} </main>
    {{-- main body area end --}}
    @include('web.vnet.footer')
    @include('web.custom.custom-script')
    @include('web.vnet.vnet-script')
