<?php

use App\Http\Controllers\StaticController;
use App\Models\SharedhostingFeature;
use App\Models\Checkout;

$features = StaticController::fetchAllContent(new SharedhostingFeature(), 'FEATURE');
$supports = StaticController::fetchAllContent(new SharedhostingFeature(), 'SUPPORT');
$addons = StaticController::fetchAllContent(new SharedhostingFeature(), 'ADDON'); //used for  BENEFIT Section
$includes = StaticController::fetchAllContent(new SharedhostingFeature(), 'INCLUDE');
$anytimes = StaticController::fetchAllContent(new SharedhostingFeature(), 'ANYTIME');
$plans = StaticController::fetchplan($slug);
$seoData = StaticController::fetchAllContent(new SharedhostingFeature(), 'SEO', $slug);
// dd($plans);
StaticController::fetchFaqs($slug);
$banners = StaticController::fetchSliders('SHARED');
?>
@foreach ($seoData as $seo)
    @if ($seo !== null)
        <x-page-open title="{{ $seo->title }} | VNET INDIA" description="{{ $seo->desc }}" />
    @else
        <x-page-open title="{{ $name }} | VNET INDIA" description="" />
    @endif
@endforeach
{{-- <x-page-open title="{{ $name }} | VNET INDIA" /> --}}

<!-- changeable -->
@include('web.custom.custom-link')
<!-- changeable -->
@include('web.vnet.vnet-links')
@include('web.vnet.navbar')

<!-- content begin -->
<!-- Banner  -->
<section class="banner-main" style="background-image: url('{{ asset('web/dummy/img/webhosting-banner.jpg') }}')">
    <div class="banner-div">
        <div class="container">
            <div class="row banner_slider">
                @if ($banners)

                    @foreach ($banners as $banner)
                        <div class="col-md-6 col-lg-6 col-12">
                            <div class="breadcrum">
                                <ul>
                                    <li><a href="/">Home</a></li>
                                    <li><a href="{{ $slug }}">{{ $name }}</a></li>
                                </ul>
                            </div>
                            <h1 class="main-heading text-white">{{ $banner->title }}</h1>
                            <p class="justify-text text-white">{{ $banner->subtitle }}</p>
                            <a href="{{ $banner->link }}" ype="button" class="btn btn-primary">View</a>
                        </div>
                    @endforeach
                @else
                    <div class="col-md-6 col-lg-6 col-12">
                        <div class="breadcrum">
                            <ul>
                                <li><a href="/">Home</a></li>
                                <li><a href="">/</a></li>
                                <li><a href="{{ $slug }}">Shared hosting</a></li>
                            </ul>
                        </div>
                        <h1 class="main-heading text-white">Shared hosting</h1>
                        <p class="justify-text text-white">Vnet India Provides The Best Shared Hosting at custom
                            configurations</p>

                    </div>
                @endif
            </div>
        </div>
    </div>

</section>

<!-- About product section  -->
<section id="about-section" class="about-section">
    <div class="container">
        <div class="row clearfix ">

            <!--Content Column-->
            <div class="content-column col-md-6 col-sm-12 col-xs-12">
                <div class="inner-column">
                    <div class="sec-title">
                        <div class="title">About {{ $name }}</div>

                    </div>
                    <div class="text">
                        <?php echo $single->banner_desc; ?>
                    </div>

                </div>
            </div>

            <!--Image Column-->
            <div class="image-column col-md-6 col-sm-12 col-xs-12">
                <div class="inner-column " data-wow-delay="0ms" data-wow-duration="1500ms">
                    <div class="image">
                        <img src="{{ asset('web/images/undraw_server_cluster.svg') }}" alt="#">
                        <!-- <img src="{{ asset('web/custom/images/shared_right.png') }}" alt="#"> -->

                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
<!-- Banner Ends-->

<!-- Plan And Pricing Section -->

<section id="price-plan-5">
    <div class="container">
        <div class="row text-center">
            <div class="col-12">
                <h2 class="webtext text-center text-white main-heading">{{ $single->price_title }} <strong>
                        {{ $name }}
                    </strong> India </h2>
                <p class=" text-white para">{!! nl2br($single->price_desc) !!}</p>
            </div>
            <div class="webtext text-center mt-4 country_radio" data-aos="fade-up">
                <p class=" text-white para">Change Server Location</p>
                <ul>
                    <li><input type="radio" class="country_radio_btn" name="server_location" id="sl1" checked
                            data-country="United Kingdom" />
                        <label for="sl1"
                            style="background-image: url('https://pricing.vnetindia.com/storage/flags/Country_216.png')"
                            title="United Kingdom"></label>
                    </li>
                    <li><input type="radio" class="country_radio_btn" name="server_location" id="sl2"
                            data-country="United States" />
                        <label for="sl2"
                            style="background-image: url('https://pricing.vnetindia.com/storage/flags/Country_217.png')"
                            title="United State"></label>
                    </li>
                    <li><input type="radio" class="country_radio_btn" name="server_location" id="sl3"
                            data-country="Germany" />
                        <label for="sl3"
                            style="background-image: url('https://pricing.vnetindia.com/storage/flags/Country_77.png')"
                            title="Germany"></label>
                    </li>
                    <li><input type="radio" class="country_radio_btn" name="server_location" id="sl4"
                            data-country="India" />
                        <label for="sl4"
                            style="background-image: url('https://pricing.vnetindia.com/storage/flags/Country_97.png')"
                            title="India"></label>
                    </li>
                </ul>
            </div>
        </div>
        <div class="wrapper ">
            <div class="row price-slider-5">
                @foreach ($plans->data as $plan)
                    <div class="col-md-4">
                        <div class="table basic">
                            <div class="package-name" data-text="{{ $plan->plan_name }}">
                                @foreach ($plan->serverlocation as $list)
                                    <input type="hidden" name="{{ $list->server_location_country ?? '' }}"
                                        class="{{ $plan->plan_name ?? '' }}"
                                        data-value="{{ $list->final_amount ?? '' }}">
                                @endforeach
                            </div>
                            <button class="row plain" id="billing_shared_hosting">
                                <select class="form-select plain" aria-label="Default select example"
                                    id="billing_of_shared">
                                    @foreach ($plan->plan_pricing as $billingCycle)
                                        <option value="{{ $billingCycle->id ?? '' }}"
                                            data-billingText="{{ $billingCycle->Years }}"
                                            data-amount="{{ $billingCycle->price }}">
                                            {{ $billingCycle->final_string ?? '' }} + GST</option>
                                    @endforeach
                                </select>
                            </button>
                            <ul class="features">
                                {{-- Domain --}}
                                @foreach ($plan->domain_calc as $domain_calc)
                                    <li>
                                        <span
                                            class="list-name">{{ $domain_calc->storage == null ? '' : 'Domain - ' . $domain_calc->storage }}</span>
                                        <span class="icon check"><i class="fas fa-check"></i></span>
                                    </li>
                                @endforeach
                                {{-- Storage --}}
                                @foreach ($plan->storage_calc as $storage_calc)
                                    <li>
                                        <span
                                            class="list-name">{{ $storage_calc->storage == null ? '' : 'Storage - ' . $storage_calc->storage . ' ' . 'GB' }}</span>
                                        <span class="icon check"><i class="fas fa-check"></i></span>
                                    </li>
                                @endforeach
                                {{-- Specification --}}
                                @foreach ($plan->specifications as $specification)
                                    <li>
                                        <span class="list-name">{{ $specification }}</span>
                                        <span class="icon check"><i class="fas fa-check"></i></span>
                                    </li>
                                @endforeach
                            </ul>
                            <div class="accordion-div accordion-fix" id="shared_acco">
                                @php $i=1; @endphp
                                @foreach ($plan->features as $key => $value)
                                    <button
                                        class="accordion @if ($i > 1) {{ 'collapsed' }} @endif "
                                        type="button" data-bs-toggle="collapse"
                                        data-bs-target="#{{ $key ?? '' }}"
                                        aria-expanded="@if ($i === 1) {{ 'true' }} @else {{ 'false' }} @endif"
                                        aria-controls="{{ $key ?? '' }}" style="box-shadow: inherit !important;">
                                        {{ str_replace('_', ' ', $key) ?? '' }}
                                    </button>
                                    <div class="accordion-content" id="{{ $key ?? '' }}"
                                        aria-labelledby="heading{{ $i ?? '' }}"
                                        data-bs-parent="#accordionExample">
                                        <div class="accordion-body">
                                            <ul class="shared_ul_style">
                                                @foreach ($value as $list)
                                                    <li> {{ $list ?? '' }} </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    </div>
                                    @php $i++; @endphp
                                @endforeach
                            </div>
                            <div class="btn">
                                <input type="checkbox" name="chksupport" id="chksupport<?php echo $plan->id; ?>" />
                                <label for="chksupport<?php echo $plan->id; ?>">Support</label>
                            </div>
                            <div class="btn"><button>Purchase</button></div>
                            <div class="d-flex justify-content-between">
                                <div class="btn"><button>Compare</button></div>
                                <div class="btn"><button>Wishlist</button></div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
<!-- Plan And Pricing Section End -->




<!-- Feature Section End -->
<section id="Technical-Specification-4">
    <div class="container">
        <div class="row" data-aos="fade-up">
            <h2 class="section-heading"> {{ $single->feature_title }} <span> {{ $name }}</span></h2>
            <p class="para"> {!! nl2br($single->feature_desc) !!} </p>
        </div>
        <div class="row">
            @foreach ($features as $item)

                <div class="col-md-4 column" data-aos="fade-right">
                    <div class="card">
                        <div class="icon-wrapper">
                            <?php echo $item->icon; ?>
                        </div>
                        <h3>{{ $item->title }}</h3>
                        <p>{!! nl2br($item->desc) !!}</p>

                    </div>
                </div>
            @endforeach
        </div>
    </div>

</section>
<!-- Feature Section End -->


<!-- customer supoort section -->
<section id="design supoport-main" class="design" data-aos="flip-left" data-aos-easing="ease-out-cubic"
    data-aos-duration="2000">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-5 col-md-5 col-sm-12 text-left">
                <img src="https://media.mktg.workday.com/is/image/workday/illustration-people-on-bar-charts-9?fmt=png-alpha&wid=1300"
                    class="img-fluid img-none" alt="support">
            </div>

            <div class="col-lg-7 col-md-7 col-sm-12 text-left">
                <div class="stats-text">
                    <div class="home-text">
                        <h3 class="main-heading mt-3 mb-3 text-white"><span class="text-yellow">Get Free
                            </span>Migration Now</h3>
                        <a href="tel:+91313001199"><button class="btn btn-primary">Call us</button></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- recover code -->
<!-- <section class="services section-bg" id="databese">
    <div class="container">
        <div class="row text-center">
            <div class="col-12">
                <div class="section-header">
                    <h2 class="main-heading">Support You Get From VNET</h2>
                    <p class="para">We support you at every stage of your business.</p>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 col-lg-4">
                    <div class="box">
                        <div class="icon" style="background: #000;">
                            <i class="fa fa-briefcase service-icon" style="color: #ff9933;"></i>
                            <div class="icon">
                                <i class="fa fa-briefcase service-icon"></i>
                            </div>

                            <h4 class="title"><a href="">Service 1</a></h4>

                            <p class="description">Laudem latine persequeris id sed, ex fabulas delectus quo. No vel
                                partiendo
                                abhorreant vituperatoribus.</p>
                            abhorreant vituperatoribus.<span id="dots">...</span><span id="more"></span></p>

                            <button onclick="myFunction()" id="myBtn" class="Read-more-btn">Read more</button>

                        </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="box">
                        <div class="icon" style="background: #000;">
                            <i class="fa fa-clipboard service-icon" style="color: #ff9933;"></i>
                            <div class="icon">
                                <i class="fa fa-clipboard service-icon"></i>
                            </div>

                            <h4 class="title"><a href="">Service 2</a></h4>

                            <p class="description">Laudem latine persequeris id sed, ex fabulas delectus quo. No vel
                                partiendo
                                abhorreant vituperatoribus.</p>
                            abhorreant vituperatoribus.<span id="dots2">...</span><span id="more2"></span></p>

                            <button onclick="myFunction2()" id="myBtn2" class="Read-more-btn">Read more</button>
                        </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="box">
                        <div class="icon" style="background: #000;">
                            <i class="fa fa-chart-bar service-icon" style="color: #ff9933;"></i>
                            <div class="icon">
                                <i class="fa fa-chart-bar service-icon"></i>
                            </div>

                            <h4 class="title"><a href="">Service 3</a></h4>

                            <p class="description">Laudem latine persequeris id sed, ex fabulas delectus quo. No
                                vel partiendo
                                abhorreant vituperatoribus.</p>
                            abhorreant vituperatoribus.<span id="dots3">...</span><span id="more3"></span></p>

                            <button onclick="myFunction3()" id="myBtn3" class="Read-more-btn">Read more</button>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="box">
                        <div class="icon" style="background: #000;">
                            <i class="fa fa-binoculars service-icon" style="color: #ff9933;"></i>
                            <div class="icon">
                                <i class="fa fa-binoculars service-icon"></i>
                            </div>

                            <h4 class="title"><a href="">Service 4</a></h4>

                            <p class="description">Laudem latine persequeris id sed, ex fabulas delectus
                                quo. No vel partiendo
                                abhorreant vituperatoribus.</p>
                            abhorreant vituperatoribus.<span id="dots4">...</span><span id="more4"></span>
                            </p>

                            <button onclick="myFunction4()" id="myBtn4" class="Read-more-btn">Read
                                more</button>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="box">
                        <div class="icon" style="background: #000;">
                            <i class="fa fa-cog service-icon" style="color:#ff9933;"></i>
                            <div class="icon">
                                <i class="fa fa-cog service-icon"></i>
                            </div>

                            <h4 class="title"><a href="">Service 5</a></h4>

                            <p class="description">Laudem latine persequeris id sed, ex fabulas delectus
                                quo. No vel partiendo
                                abhorreant vituperatoribus.</p>
                            abhorreant vituperatoribus.<span id="dots5">...</span><span id="more5"></span>
                            </p>

                            <button onclick="myFunction5()" id="myBtn5" class="Read-more-btn">Read
                                more</button>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="box">
                        <div class="icon" style="background: #000;">
                            <i class="fa fa-calendar-alt service-icon" style="color: #ff9933;"></i>
                            <div class="icon">
                                <i class="fa fa-calendar-alt service-icon"></i>
                            </div>

                            <h4 class="title"><a href="">Service 6</a></h4>

                            <p class="description">Laudem latine persequeris id sed, ex fabulas delectus
                                quo. No vel partiendo
                                abhorreant vituperatoribus.</p>
                            abhorreant vituperatoribus.<span id="dots6">...</span><span id="more6"></span>
                            </p>

                            <button onclick="myFunction6()" id="myBtn6" class="Read-more-btn">Read
                                more</button>
                        </div>
                    </div>

                </div>
                       </div>
</section> -->



<!-- <section class="services section-bg" id="databese" data-aos="fade-up">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="section-header">
                    <h3 class="text-center"> {{ $single->why_vnet_title }}</h3>
                    <p>{{ $single->why_vnet_desc }}</p>
                </div>
            </div>
        </div>

        <div class="row">
            <style>
                .box>.icon i {
                    color: #ff9933;
                }
            </style>
            @foreach ($supports as $item)
            <div class="col-md-6 col-lg-4">
                <div class="box" style=" border-radius: 20%;">

                    <div class="icon" style="background: #000;">

                        <i class="fa fa-briefcase service-icon"></i>
                    </div>

                    <h4 class="title"><a href="">{{ $item->title }}</a></h4>

                    <p class="description">{{ $item->desc }}</p>
                </div>
            </div>
            @endforeach


        </div>
    </div>
</section>  -->




<section class="services section-bg" id="databese">
    <div class="container">
        <div class="section-header">
            <h2 class="main-heading">The Popular Databases We Use With Linux VPS</h2>
            <p class="para">Laudem latine persequeris id sed, ex fabulas delectus quo. No vel partiendo abhorreant
                vituperatoribus.</p>
        </div>
        <div class="row">
            <div class="col-md-6 col-lg-4">
                <div class="box">
                    <div class="icon" style="background: #000;">
                        <i class="fa fa-briefcase service-icon" style="color: #ff9933;"></i>
                    </div>

                    <h4 class="title"><a href="">Service 1</a></h4>
                    <p class="description">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus
                        imperdiet,
                        nulla et dictum interdum, <span id="dots">...</span><span id="more">erisque enim
                            ligula
                            venenatis dolor. </span></p>
                    <button onclick="myFunction()" id="myBtn" class="Read-more-btn">Read more</button>

                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="box">
                    <div class="icon" style="background: #000;">
                        <i class="fa fa-clipboard service-icon" style="color: #ff9933;"></i>
                    </div>

                    <h4 class="title"><a href="">Service 2</a></h4>

                    <p class="description">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus
                        imperdiet,
                        nulla et dictum interdum, <span id="dots2">...</span><span id="more2">erisque enim
                            ligula
                            venenatis dolor. </span></p>
                    <button onclick="myFunction2()" id="myBtn2" class="Read-more-btn">Read more</button>

                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="box">
                    <div class="icon" style="background: #000;">
                        <i class="fa fa-chart-bar service-icon" style="color: #ff9933;"></i>
                    </div>

                    <h4 class="title"><a href="">Service 3</a></h4>

                    <p class="description">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus
                        imperdiet,
                        nulla et dictum interdum, <span id="dots3">...</span><span id="more3">erisque enim
                            ligula
                            venenatis dolor. </span></p>
                    <button onclick="myFunction3()" id="myBtn3" class="Read-more-btn">Read more</button>

                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="box">
                    <div class="icon" style="background: #000;">
                        <i class="fa fa-binoculars service-icon" style="color: #ff9933;"></i>
                    </div>

                    <h4 class="title"><a href="">Service 4</a></h4>

                    <p class="description">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus
                        imperdiet,
                        nulla et dictum interdum, <span id="dots4">...</span><span id="more4">erisque enim
                            ligula
                            venenatis dolor. </span></p>
                    <button onclick="myFunction4()" id="myBtn4" class="Read-more-btn">Read more</button>

                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="box">
                    <div class="icon" style="background: #000;">
                        <i class="fa fa-cog service-icon" style="color:#ff9933;"></i>
                    </div>

                    <h4 class="title"><a href="">Service 5</a></h4>

                    <p class="description">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus
                        imperdiet,
                        nulla et dictum interdum, <span id="dots5">...</span><span id="more5">erisque enim
                            ligula
                            venenatis dolor. </span></p>
                    <button onclick="myFunction5()" id="myBtn5" class="Read-more-btn">Read more</button>

                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="box">
                    <div class="icon" style="background: #000;">
                        <i class="fa fa-calendar-alt service-icon" style="color: #ff9933;"></i>
                    </div>

                    <h4 class="title"><a href="">Service 6</a></h4>

                    <p class="description">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus
                        imperdiet,
                        nulla et dictum interdum, <span id="dots6">...</span><span id="more6">erisque enim
                            ligula
                            venenatis dolor. </span></p>
                    <button onclick="myFunction6()" id="myBtn6" class="Read-more-btn">Read more</button>

                </div>
            </div>


        </div>
    </div>
</section>

<!--ADDON | Benefit CARD ENDED -->
<section id="cloud-feature" class="private-cloud-feature">
    <div class="container">
        <div class="services-container">
            <div class="inner-width">
                <h1 class="services-title"> {{ $single->addon_title }} <span>{{ $name }}</span> </h1>
                <p class="para text-center"> {!! nl2br($single->addon_desc) !!} </p>
                <div class="services-border"></div>
                <div class="services-content">
                    @foreach ($addons as $item)
                        <a href="javascript:void(0)" class="services-content--box">
                            <div class="services-content__icon">
                                <?php echo $item->icon; ?>
                            </div>
                            <div class="services-content__title">
                                {{ $item->title }}
                            </div>
                            <div class="services-content__desc">
                                {{ $item->desc }}
                            </div>
                        </a>
                    @endforeach

                </div>


            </div>
        </div>
    </div>
</section>
<!--ADDON | Benefit CARD ENDED -->
<!--
    *******************
Tech INCLUDE SECTION    -->
<section id="Technical-Specification-2" class="Technical-cloud">
    <div class="container">
        <div class="agenda">
            <div class="agenda-top aos-init aos-animate" data-aos="fade-down">
                <h2>Incorporates </h2>

            </div>
            <div class="agenda-down">
                @foreach ($includes as $item)
                    <div class="reception aos-init aos-animate" data-aos="fade-up">


                        <div class="reception-text">
                            <div class="reception-down">
                                <div class="reception-left">
                                    <h2>tech Spec Includes</h2>
                                    <h3>{{ $item->title }}</h3>
                                </div>
                                <div class="reception-right">
                                    <ul>
                                        <li><i class="fa fa-cog"></i></li>
                                    </ul>
                                </div>
                            </div>

                        </div>

                    </div>

                @endforeach


            </div>
        </div>
    </div>
</section>
<!--
    *******************
Tech INCLUDE SECTION ENDS   -->

<!--24x7 ANYTIME SECTION -->

<section id="design supoport-main" class=" expert-support-area">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-7 col-md-7 col-sm-12 text-left">
                <div class="stats-text">
                    <div class="home-text" data-aos="fade-right">
                        <h3 class="main-heading mt-3 mb-3 text-white">{{ $single->support_title }} <span
                                class="text-yellow">24x7
                            </span></h3>
                        <p class="sub-heading mb-3 text-justify">{!! nl2br($single->support_desc) !!}
                        </p>
                        @foreach ($anytimes as $item)
                            <div class="expert-support-btn mb-2">
                                <a href="javascript:void(0)" class="btn support-btn">
                                    <?php echo $item->icon; ?> {{ $item->title }}
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="col-lg-5 col-md-5 col-sm-12 text-left" data-aos="fade-left">
                <img src="{{ asset('web/custom/images/support_img2.png') }}" class="img-fluid img-none"
                    alt="support">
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
                    <h3 class="main-heading mb-5"><span class="text-yellow">Frequently</span>Asked Questions</h3>
                </div>
            </div>

        </div>

        <div class="boxaccordion">
            <div class="containerwidth">
                @forelse ($faqs as $faq)
                    <div class="wrapper">
                        <button class="toggle">{{ $faq->question }}<i class="fas fa-plus icon"></i></button>
                        <div class="content">
                            <p>
                                <?php echo $faq->answer; ?>
                            </p>
                        </div>
                    </div>
                @endforeach

            </div>
        </div>
    </div>
</section>

<!---- Faq stop-------------->


@include('web.vnet.footer')

<!-- changeable -->
@include('web.custom.custom-script')
<!-- changeable ends -->

@include('web.vnet.vnet-script')
