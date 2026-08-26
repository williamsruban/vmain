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
// dd($start);
// $submenufeature = StaticController::fetchSubmenuFeature($slug);
// $plans = StaticController::fetchplan($slug);

$sliders = StaticController::fetchSliders('MAIN', $slug);
$technicals = StaticController::getTechList('WEB', $slug);
$assurance = StaticController::VnetAssurancelist('WEBHOSTING', $slug);
$menu = StaticController::fetch_all_menu();
$App_url = Env::get('APP_URL');
?>

@if (empty($seoData))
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
                    Domain name search – buy a domain in minutes
                </h2>
                <p class="text-center">It’s easy – simply enter your desired domain name and instantly check its
                    availability. Register it
                    before someone else will.</p>
            </div>
            <div class="searchdomainbtn">
                <div class="form-group">
                    <div class="row container d-flex justify-content-between align-items-center m-auto">
                        <div class="col-lg-10 col-md-8 col-sm-12 col-12">
                            <input type="text" name="domainsearch" id="domainsearch" class="form-control"
                                placeholder="Type in that perfect domain name" required>
                        </div>
                        <div class="col-lg-2 col-md-4 col-sm-12 col-12">
                            <button name="domainsearchbtn" id="domainsearchbtn"
                                class="form-control btn btn-primary">Search <i class="fa fa-search"></i></button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="domaincard">
                <div class="row container m-auto">
                    <div class="col-lg-2 col-md-4 col-sm-6 col-6 mt-2 mb-2">
                        <div class="card">
                            <div class="card-body">
                                <h4>.in</h4>
                                <p><del>$7.0</del></p>
                                <p>$1.5</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-2 col-md-4 col-sm-6 col-6 mt-2 mb-2">
                        <div class="card">
                            <div class="card-body">
                                <h4>.com</h4>
                                <p><del>$7.0</del></p>
                                <p>$1.5</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-2 col-md-4 col-sm-6 col-6 mt-2 mb-2">
                        <div class="card">
                            <div class="card-body">
                                <h4>.online</h4>
                                <p><del>$7.0</del></p>
                                <p>$1.5</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-2 col-md-4 col-sm-6 col-6 mt-2 mb-2">
                        <div class="card">
                            <div class="card-body">
                                <h4>.shop</h4>
                                <p><del>$7.0</del></p>
                                <p>$1.5</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-2 col-md-4 col-sm-6 col-6 mt-2 mb-2">
                        <div class="card">
                            <div class="card-body">
                                <h4>.org</h4>
                                <p><del>$7.0</del></p>
                                <p>$1.5</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-2 col-md-4 col-sm-6 col-6 mt-2 mb-2">
                        <div class="card">
                            <div class="card-body">
                                <h4>.xyz</h4>
                                <p><del>1.5</del></p>
                                <p>1.5</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="transfersection">
                <p>Already have a domain? <a href="javascript:void(0)"
                        style="border-bottom: 1px solid #03234d;">Transfer it</a></p>
            </div>
        </section>

        {{-- Benefits of Domain --}}
        <section class="banefitsofdomain">
            <div class="cus2-wrd-mn-container">
                <div class="cus2-wrd-hdrttl"><strong>BENEFITS OF OWNING A DOMAIN</strong></div>
                <div class="cus2-wrd-container">
                    <div class="cus2-wrd-rw">
                        <div class="cus2-wrd-srnmbx">
                            <div class="cus2-wrd-srnmbg cus2-wrd-srnmbg"></div>
                            <div class="cus2-wrd-srnm">01</div>
                        </div>
                        <div class="cus2-wrd-pntr-bx">
                            <div class="cus2-wrd-pntr-lin"></div>
                            <div class="cus2-wrd-pntr-round"></div>
                        </div>
                        <div class="cus2-wrd-content-bx">
                            <div class="cus2-wrd-ttl"><strong>Building a Professional Online Presence</strong></div>
                            <div class="cus2-wrd-dsc">Owning a domain gives your business or personal brand a more
                                professional and credible image. It ensures that your website is taken seriously by
                                potential customers or followers.</div>
                        </div>
                    </div>
                    <div class="cus2-wrd-rw">
                        <div class="cus2-wrd-srnmbx">
                            <div class="cus2-wrd-srnmbg cus2-wrd-srnmbg"></div>
                            <div class="cus2-wrd-srnm">02</div>
                        </div>
                        <div class="cus2-wrd-pntr-bx">
                            <div class="cus2-wrd-pntr-lin"></div>
                            <div class="cus2-wrd-pntr-round"></div>
                        </div>
                        <div class="cus2-wrd-content-bx">
                            <div class="cus2-wrd-ttl"><strong>Improved Search Engine Optimization (SEO)</strong></div>
                            <div class="cus2-wrd-dsc">Having a custom domain can improve your website's ranking on
                                search engines. Search engines tend to favor domain names that are unique and relevant
                                to the content they represent.</div>
                        </div>
                    </div>
                    <div class="cus2-wrd-rw">
                        <div class="cus2-wrd-srnmbx">
                            <div class="cus2-wrd-srnmbg cus2-wrd-srnmbg"></div>
                            <div class="cus2-wrd-srnm">03</div>
                        </div>
                        <div class="cus2-wrd-pntr-bx">
                            <div class="cus2-wrd-pntr-lin"></div>
                            <div class="cus2-wrd-pntr-round"></div>
                        </div>
                        <div class="cus2-wrd-content-bx">
                            <div class="cus2-wrd-ttl"><strong>Brand Identity and Recognition</strong></div>
                            <div class="cus2-wrd-dsc">A unique domain name strengthens your brand identity and makes it
                                easier for customers to remember your website. It helps distinguish your business from
                                competitors and builds trust.</div>
                        </div>
                    </div>
                    <div class="cus2-wrd-rw">
                        <div class="cus2-wrd-srnmbx">
                            <div class="cus2-wrd-srnmbg cus2-wrd-srnmbg"></div>
                            <div class="cus2-wrd-srnm">04</div>
                        </div>
                        <div class="cus2-wrd-pntr-bx">
                            <div class="cus2-wrd-pntr-lin"></div>
                            <div class="cus2-wrd-pntr-round"></div>
                        </div>
                        <div class="cus2-wrd-content-bx">
                            <div class="cus2-wrd-ttl"><strong>Full Control Over Your Online Content</strong></div>
                            <div class="cus2-wrd-dsc">Owning your domain gives you complete control over your website's
                                content, design, and structure, without being tied to third-party platforms or
                                subdomains.</div>
                        </div>
                    </div>
                    <div class="cus2-wrd-rw">
                        <div class="cus2-wrd-srnmbx">
                            <div class="cus2-wrd-srnmbg cus2-wrd-srnmbg"></div>
                            <div class="cus2-wrd-srnm">05</div>
                        </div>
                        <div class="cus2-wrd-pntr-bx">
                            <div class="cus2-wrd-pntr-lin"></div>
                            <div class="cus2-wrd-pntr-round"></div>
                        </div>
                        <div class="cus2-wrd-content-bx">
                            <div class="cus2-wrd-ttl"><strong>Email Address Personalization</strong></div>
                            <div class="cus2-wrd-dsc">With a domain, you can create custom email addresses (e.g.,
                                yourname@yourdomain.com), which enhances your professionalism and credibility in
                                communication with clients or business partners.</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Hosting Plan --}}
        <section class="hosting-plan">
            <div class="row.container m-auto">
                <h1 class="text-center">Looking for something else?</h1>
                <div class="row container m-auto">
                    <div class="col-lg-3 col-md-6 col-sm-6 col-12 mt-2 mb-2">
                        <div class="card p-4">
                            <img class="card-img-top w-50 m-auto" src="{{ asset('web/home/images/web.png') }}"
                                alt="Card image
                                cap">
                            <div class="card-body" style="padding-bottom: 0px;">
                                <div class="card-title">
                                    <h5 class="text-center">WEB HOSTING</h5>
                                </div>
                                <div class="card-text m-auto text-center">
                                    <a href="{{ url('web-hosting') }}" target="_blank"><button
                                            class="btn btn-primary" id="viewallplansbuttons">View All
                                            Plans</button></a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-6 col-sm-6 col-12 mt-2 mb-2">
                        <div class="card p-4">
                            <img class="card-img-top w-50 m-auto" src="{{ asset('web/home/images/reseller.png') }}"
                                alt="Card
                                image cap">
                            <div class="card-body" style="padding-bottom: 0px;">
                                <div class="card-title">
                                    <h5 class="text-center">RESELLER HOSTING</h5>
                                </div>
                                <div class="card-text m-auto text-center">
                                    <a href="{{ url('reseller-hosting') }}" target="_blank"><button
                                            class="btn btn-primary" id="viewallplansbuttons">View All
                                            Plans</button></a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-6 col-sm-6 col-12 mt-2 mb-2">
                        <div class="card p-4">
                            <img class="card-img-top w-50 m-auto" src="{{ asset('web/home/images/vps.png') }}"
                                alt="Card image
                                cap">
                            <div class="card-body" style="padding-bottom: 0px;">
                                <div class="card-title">
                                    <h5 class="text-center">VPS HOSTING</h5>
                                </div>
                                <div class="card-text m-auto text-center">
                                    <a href="{{ url('vps-hosting') }}" target="_blank"><button
                                            class="btn btn-primary" id="viewallplansbuttons">View All
                                            Plans</button></a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-6 col-sm-6 col-12 mt-2 mb-2">
                        <div class="card p-4">
                            <img class="card-img-top w-50 m-auto" src="{{ asset('web/home/images/dedicated.png') }}"
                                alt="Card image cap">
                            <div class="card-body" style="padding-bottom: 0px;">
                                <div class="card-title">
                                    <h5 class="text-center">DEDICATED SERVERS</h5>
                                </div>
                                <div class="card-text m-auto text-center">
                                    <a href="{{ url('dedicated-server') }}" target="_blank"><button
                                            class="btn btn-primary" id="viewallplansbuttons">View All
                                            Plans</button></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        {{-- Why Vnet-India Section --}}
        <section class="feature_area_13 section_padding_2">
            <div class="container">
                <div class="row justify-content-center ">
                    <div class="col-md-8">
                        <div class="section_main_6">
                            <h3 class="section-title text-center">Why Vnet-India</h3>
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
        </section>
    @endif
    {{-- Domain Search Section End --}}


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
