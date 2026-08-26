<x-page-open title=" Reseller | VNETINDIA  " description="" image="" url="https://vnetindia.com/" />
<!-- changeable -->
@include('web.custom.custom-link')

<!-- changeable -->
@include('web.vnet.vnet-links')
@include('web.vnet.navbar')
<style>
    .os-slider .cu-rating {
        color: #000 !important;
    }

    .wantfree {
        padding: 40px 0 !important;
    }

    /* #Technical-Specification-4 .btn-custom-primary.btn-yellow:hover{
        background-color: #03234d !important;
        color: #ffffff !important;
    } */
    .feature_area_2 .slick-slide img {
        display: block;
        width: 40% !important;
    }

    .single_feature_item_2 {
        margin: 30px 30px 50px 0;
    }

    .feature_area_2 .slick-slide img {
        display: block;
        width: 40% !important;
        float: right;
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
    }

    p {
        font-size: 15px;
    }

    @media (max-width: 1050px) {
        .feature_area_2 .slick-prev {
            left: -12px;
        }

        .feature_area_2 .slick-slide img {
            float: left;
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
</style>
<!-- main body area start -->
<page style="padding:0px;margin:0px;">
    <div class="wantfree">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <p>MAKE MONEY ONLINE WITH US!</p>
                    <h3 class="section-title">Powerful reseller hosting made easy</h3>
                    <p>
                        Sell our hosting, earn some cash. Create your own hosting business and run it any way you like.
                    </p>
                    <a href="{{ url('/client/plancomparison') }}?submenu_slug=linux-reseller-hosting" target="_blank"
                        class="talk btn-custom-primary btn-yellow"><i class="mi-ic_fluent_glance_20_filled"></i> Let's
                        Get Started</a>
                </div>
                <div class="col-lg-6">
                    <img src='{{ asset('web/images/reseller_hosting.png') }}' style="filter:hue-rotate(360deg);"
                        alt="#">
                </div>
            </div>
        </div>
    </div>

    <section class="feature_area_2">
        <div class="container">
            <div class="mainDescp mb-3">
                <h3 class="section-title text-center" data-aos="fade-up"> Pick the perfect Option for<span>
                        your business</span></h3>
            </div>
            <div class="row business_slider">
                <div class="col-lg-6 col-md-6" data-href='https://vnetindia.com/cpanel-reseller-hosting'>
                    <div class="single_feature_item_2 match-height-item">
                        <div class="feature_icon d-flex align-items-center justify-content-center">
                            <i class="mi-ic_fluent_sparkle_16_filled"></i>
                        </div>
                        <h3>cPanel Reseller Hosting</h3>
                        <p>cPanel Reseller Hosting - Our server is 10 times quicker & can handle more than 5 times as
                            much traffic. VNET delivers the best cpanel reseller hosting...</p>
                        <img src="{{ asset('web/home/images/star.png') }}" class='col-2'>
                        <a href="javascript:void(0)" style='color:#ffad03'><small>Click to Explore</small></a>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6" data-href='https://vnetindia.com/2-in-1-reseller-hosting'>
                    <div class="single_feature_item_2 match-height-item">
                        <div class="feature_icon d-flex align-items-center justify-content-center">
                            <i class="mi-ic_fluent_sparkle_16_filled"></i>
                        </div>
                        <h3>2 in 1 reseller hosting</h3>
                        <p>Best 2 in 1 reseller hosting services provider in India. Avail unlimited 2 in 1 reseller
                            solution with PHP &amp; Asp.net language support, My-SQL &amp;...</p>
                        <img src="{{ asset('web/home/images/star.png') }}" class='col-2'>
                        <a href="javascript:void(0)" style='color:#ffad03'><small>Click to Explore</small></a>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6" data-href='https://vnetindia.com/asp.net-hosting'>
                    <div class="single_feature_item_2 match-height-item">
                        <div class="feature_icon d-flex align-items-center justify-content-center">
                            <i class="mi-ic_fluent_sparkle_16_filled"></i>
                        </div>
                        <h3>Asp.Net Hosting</h3>
                        <p>The best and cheap Windows web hosting solutions. We provide Asp.net hosting plans equipped
                            with a Plesk control panel and Ms-SQL database. Also, enjoy...</p>
                        <img src="{{ asset('web/home/images/star.png') }}" class='col-2'>
                        <a href="javascript:void(0)" style='color:#ffad03'><small>Click to Explore</small></a>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6" data-href='https://vnetindia.com/plesk-reseller-hosting'>
                    <div class="single_feature_item_2 match-height-item">
                        <div class="feature_icon d-flex align-items-center justify-content-center">
                            <i class="mi-ic_fluent_sparkle_16_filled"></i>
                        </div>
                        <h3>Plesk Reseller Hosting</h3>
                        <p>The best reseller hosting plesk system is offered by VNET, which enables you to host infinite
                            websites. Rich in features cpanel for managing & organisi...</p>
                        <img src="{{ asset('web/home/images/star.png') }}" class='col-2'>
                        <a href="javascript:void(0)" style='color:#ffad03'><small>Click to Explore</small></a>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6" data-href='https://vnetindia.com/multi-platform-reseller-hosting'>
                    <div class="single_feature_item_2 match-height-item">
                        <div class="feature_icon d-flex align-items-center justify-content-center">
                            <i class="mi-ic_fluent_sparkle_16_filled"></i>
                        </div>
                        <h3>Multiplatform Reseller Hosting</h3>
                        <p>Fully-managed multiplatform reseller hosting solutions. Get hands-on with unmetered
                            bandwidth, unlimited disk space, Dual Hexa Core processor, and Soft...</p>
                        <img src="{{ asset('web/home/images/star.png') }}" class='col-2'>
                        <a href="javascript:void(0)" style='color:#ffad03'><small>Click to Explore</small></a>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6" data-href='https://vnetindia.com/whm-reseller-hosting'>
                    <div class="single_feature_item_2 match-height-item">
                        <div class="feature_icon d-flex align-items-center justify-content-center">
                            <i class="mi-ic_fluent_sparkle_16_filled"></i>
                        </div>
                        <h3>WHM Reseller Hosting</h3>
                        <p>Get affordable WHM Reseller Hosting Plans in India with all the needed features. Start your
                            own web hosting business &amp; earn more. See hosting packa...</p>
                        <img src="{{ asset('web/home/images/star.png') }}" class='col-2'>
                        <a href="javascript:void(0)" style='color:#ffad03'><small>Click to Explore</small></a>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6" data-href='https://vnetindia.com/ssd-linux-reseller-hosting'>
                    <div class="single_feature_item_2 match-height-item">
                        <div class="feature_icon d-flex align-items-center justify-content-center">
                            <i class="mi-ic_fluent_sparkle_16_filled"></i>
                        </div>
                        <h3>SSD Linux Reseller Hosting</h3>
                        <p>Start your hosting Plan with SSD Linux Reseller hosting at an affordable cost with VNET
                            INDIA. Best VPS hosting solution with unlimited storage, high b...</p>
                        <img src="{{ asset('web/home/images/star.png') }}" class='col-2'>
                        <a href="javascript:void(0)" style='color:#ffad03'><small>Click to Explore</small></a>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6" data-href='https://vnetindia.com/linux-reseller-hosting'>
                    <div class="single_feature_item_2 match-height-item">
                        <div class="feature_icon d-flex align-items-center justify-content-center">
                            <i class="mi-ic_fluent_sparkle_16_filled"></i>
                        </div>
                        <h3>Linux Reseller Hosting</h3>
                        <p>Start your own Linux hosting business with an optimized hosting platform and make a profit by
                            selecting the best plan from various affordable Reseller ...</p>
                        <img src="{{ asset('web/home/images/star.png') }}" class='col-2'>
                        <a href="javascript:void(0)" style='color:#ffad03'><small>Click to Explore</small></a>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6" data-href='https://vnetindia.com/direct-admin-reseller'>
                    <div class="single_feature_item_2 match-height-item">
                        <div class="feature_icon d-flex align-items-center justify-content-center">
                            <i class="mi-ic_fluent_sparkle_16_filled"></i>
                        </div>
                        <h3>Direct Admin Reseller Hosting</h3>
                        <p>The Best Reseller Hosting for 2022, with a Direct Admin Control Panel and a graphical user
                            interface. 99.99% uptime guarantee, unlimited domains and un...</p>
                        <img src="{{ asset('web/home/images/star.png') }}" class='col-2'>
                        <a href="javascript:void(0)" style='color:#ffad03'><small>Click to Explore</small></a>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6" data-href='https://vnetindia.com/3-in-1-reseller-hosting'>
                    <div class="single_feature_item_2 match-height-item">
                        <div class="feature_icon d-flex align-items-center justify-content-center">
                            <i class="mi-ic_fluent_sparkle_16_filled"></i>
                        </div>
                        <h3>3 In 1 Reseller Hosting</h3>
                        <p>The Best, cheap and reliable 3 in 1 reseller solutions. Avail PHP, Asp.net, and Java language
                            support in a single package.Utilize both My-SQL and Ms...</p>
                        <img src="{{ asset('web/home/images/star.png') }}" class='col-2'>
                        <a href="javascript:void(0)" style='color:#ffad03'><small>Click to Explore</small></a>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6" data-href='https://vnetindia.com/asp.net-reseller-hosting'>
                    <div class="single_feature_item_2 match-height-item">
                        <div class="feature_icon d-flex align-items-center justify-content-center">
                            <i class="mi-ic_fluent_sparkle_16_filled"></i>
                        </div>
                        <h3>ASP.Net Reseller Hosting</h3>
                        <p>The best and cheap Windows web hosting solutions. We provide Asp.net hosting plans equipped
                            with a Plesk control panel and Ms-SQL database. Also, enjoy...</p>
                        <img src="{{ asset('web/home/images/star.png') }}" class='col-2'>
                        <a href="javascript:void(0)" style='color:#ffad03'><small>Click to Explore</small></a>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6" data-href='https://vnetindia.com/hybrid-reseller-hosting'>
                    <div class="single_feature_item_2 match-height-item">
                        <div class="feature_icon d-flex align-items-center justify-content-center">
                            <i class="mi-ic_fluent_sparkle_16_filled"></i>
                        </div>
                        <h3>JHybrid Reseller Hosting</h3>
                        <p>Reliable, secured and high-performance hybrid reseller solutions. Avail single hybrid
                            reseller at affordable prices and sell cPanel and Plesk panel acc...</p>
                        <img src="{{ asset('web/home/images/star.png') }}" class='col-2'>
                        <a href="javascript:void(0)" style='color:#ffad03'><small>Click to Explore</small></a>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6" data-href='https://vnetindia.com/jvm-tomcat-reseller-hosting'>
                    <div class="single_feature_item_2 match-height-item">
                        <div class="feature_icon d-flex align-items-center justify-content-center">
                            <i class="mi-ic_fluent_sparkle_16_filled"></i>
                        </div>
                        <h3>JVM TomCat Reseller Hosting</h3>
                        <p>The Best JVM TomCat Reseller Hosting Provider| VNET India...</p>
                        <img src="{{ asset('web/home/images/star.png') }}" class='col-2'>
                        <a href="javascript:void(0)" style='color:#ffad03'><small>Click to Explore</small></a>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6" data-href='https://vnetindia.com/basic-reseller-hosting'>
                    <div class="single_feature_item_2 match-height-item">
                        <div class="feature_icon d-flex align-items-center justify-content-center">
                            <i class="mi-ic_fluent_sparkle_16_filled"></i>
                        </div>
                        <h3>Basic Reseller Hosting</h3>
                        <p>You require better technical support, unmetered bandwidth, and secured servers when it comes
                            to reseller web hosting. Become a reseller with the larges...</p>
                        <img src="{{ asset('web/home/images/star.png') }}" class='col-2'>
                        <a href="javascript:void(0)" style='color:#ffad03'><small>Click to Explore</small></a>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6" data-href='https://vnetindia.com/windows-reseller-hosting'>
                    <div class="single_feature_item_2 match-height-item">
                        <div class="feature_icon d-flex align-items-center justify-content-center">
                            <i class="mi-ic_fluent_sparkle_16_filled"></i>
                        </div>
                        <h3>Windows Reseller Hosting</h3>
                        <p>Start your own Windows Reseller Hosting business with our highly
                            affordable hosting plans and scale anytime with easy upgrades with
                            unlimited disk sp...</p>
                        <img src="{{ asset('web/home/images/star.png') }}" class='col-2'>
                        <a href="javascript:void(0)" style='color:#ffad03'><small>Click to Explore</small></a>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6" data-href='https://vnetindia.com/alpha-reseller-hosting'>
                    <div class="single_feature_item_2 match-height-item">
                        <div class="feature_icon d-flex align-items-center justify-content-center">
                            <i class="mi-ic_fluent_sparkle_16_filled"></i>
                        </div>
                        <h3>Alpha Reseller Hosting</h3>
                        <p>The best web hosting service provider India. Get a high-performance server with 99.99%
                            uptime, tight security, SSD drives &amp; unbeatable support at u...</p>
                        <img src="{{ asset('web/home/images/star.png') }}" class='col-2'>
                        <a href="javascript:void(0)" style='color:#ffad03'><small>Click to Explore</small></a>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6" data-href='https://vnetindia.com/master-reseller-hosting'>
                    <div class="single_feature_item_2 match-height-item">
                        <div class="feature_icon d-flex align-items-center justify-content-center">
                            <i class="mi-ic_fluent_sparkle_16_filled"></i>
                        </div>
                        <h3>Master Reseller Hosting</h3>
                        <p>Cheap Master reseller hosting, India&rsquo;s best hosting service provider, master reseller
                            hosting India, cPanel control panel, reseller hosting, best...</p>
                        <img src="{{ asset('web/home/images/star.png') }}" class='col-2'>
                        <a href="javascript:void(0)" style='color:#ffad03'><small>Click to Explore</small></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="services advantages" id="databese">
        <div class="container">
            <div class="section-header">
                <h3 class="section-title" data-aos="fade-up"> Manage your hosting business like a <span> total
                        boss.</span></h3>
                <p data-aos="fade-left"></p>
            </div>
            <div class="row boxes">
                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12 col-12">
                    <div class="box-a match-height-item">
                        <i class="mi-layers-half"></i>
                        <h3 class="mt-3">Powerful tools</h3>
                        <p>We've got the goods — from WHM to billing software to the cPanel control panel.
                        </p>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12 col-12">
                    <div class="box-a match-height-item">
                        <i class="mi-strava"></i>
                        <h3 class="mt-3">Super Flexible</h3>
                        <p>Resource allocation, payment methods, & any other client services are up to you.
                        </p>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12 col-12">
                    <div class="box-a match-height-item">
                        <i class="mi-compass"></i>
                        <h3 class="mt-3">Fully Scalable</h3>
                        <p>Free & simple upgrades make it easy to scale hosting as business grows.
                        </p>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12 col-12">
                    <div class="box-a match-height-item">
                        <i class="mi-command1"></i>
                        <h3 class="mt-3">Free Billing Software</h3>
                        <p>WHMCS facilitates the billing of customers, & comes automatically installed.
                        </p>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12 col-12">
                    <div class="box-a match-height-item">
                        <i class="mi-ui-checks-grid"></i>
                        <h3 class="mt-3">And Much More</h3>
                        <p>Unlimited websites, email accounts, MySQL databases, FTP accounts, & more.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="os-slider" id="os-slider-vps">
        <div class="os-div">
            <div class="container">
                <div class="row justify-content-center text-center">
                    <h3 class="section-title">Proudly Hosting Over <span> 70,000</span> Since 2010.<br> Serving <span>
                            1400+ </span>Clients PAN India.</h3>
                    <div class="row dedicated_os_slider">
                        <div class="col-md-6 col-lg-6 col-12">
                            <div class="breadcrum">
                                <div class="wrapper">
                                    <div class="client_img d-flex justify-content-center align-items-center">
                                        <ul>
                                            <li class="slider_img"><img alt="Google"
                                                    src="{{ asset('web/images/google.png') }}">
                                            </li>
                                            <li>
                                                <div class="cu-google">
                                                    <a href="javascript:void(0)">
                                                        <div class="cu-trust-logo">
                                                            <svg version="1.1" xmlns="http://www.w3.org/2000/svg"
                                                                xmlns:xlink="http://www.w3.org/1999/xlink" x="0px"
                                                                y="0px" viewBox="0 0 200 36.08"
                                                                style="enable-background:new 0 0 200 36.08;"
                                                                xml:space="preserve">
                                                                <style type="text/css">
                                                                    .st0_stars_rect_bg_color_901 {
                                                                        clip-path: url(#SVGID_2_starsRatingFeb21Google);
                                                                        fill: #FFAD33;
                                                                    }

                                                                    .st1_stars_rect_bg_color_901 {
                                                                        clip-path: url(#SVGID_4_starsRatingFeb21Google);
                                                                        fill: #FFAD33;
                                                                    }

                                                                    .st2_stars_rect_bg_color_901 {
                                                                        clip-path: url(#SVGID_6_starsRatingFeb21Google);
                                                                        fill: #FFAD33;
                                                                    }

                                                                    .st3_stars_rect_bg_color_901 {
                                                                        clip-path: url(#SVGID_8_starsRatingFeb21Google);
                                                                        fill: #FFAD33;
                                                                    }

                                                                    .st4_stars_rect_bg_color_901 {
                                                                        clip-path: url(#SVGID_10_starsRatingFeb21Google);
                                                                        fill: #FFAD33;
                                                                    }

                                                                    .st5_stars_rect_bg_color_901 {
                                                                        clip-path: url(#SVGID_10_starsRatingFeb21Google);
                                                                        fill: #FFAD33;
                                                                    }
                                                                </style>
                                                                <g id="Layer_1_starsRatingFeb21Google">
                                                                    <g>
                                                                        <defs>
                                                                            <polygon
                                                                                id="SVGID_1_starsRatingFeb21Google"
                                                                                points="37.47,13.77 23.86,12.89 18.72,0 13.58,12.89 0,13.77 10.42,22.64 7,36.08 18.72,28.66 30.44,36.08 27.02,22.64">
                                                                            </polygon>
                                                                        </defs>
                                                                        <clipPath id="SVGID_2_starsRatingFeb21Google">
                                                                            <use xlink:href="#SVGID_1_starsRatingFeb21Google"
                                                                                style="overflow:visible;"></use>
                                                                        </clipPath>
                                                                        <rect x="0" y="0"
                                                                            class="st0_stars_rect_bg_color_901"
                                                                            width="90%" height="36.08"></rect>
                                                                    </g>
                                                                    <g>
                                                                        <defs>
                                                                            <polygon id="SVGID_3_StarRatingFeb21Google"
                                                                                points="78.1,13.77 64.49,12.89 59.35,0 54.22,12.89 40.63,13.77 51.05,22.64 47.63,36.08 59.35,28.66 71.08,36.08 67.65,22.64">
                                                                            </polygon>
                                                                        </defs>
                                                                        <clipPath id="SVGID_4_starsRatingFeb21Google">
                                                                            <use xlink:href="#SVGID_3_StarRatingFeb21Google"
                                                                                style="overflow:visible;"></use>
                                                                        </clipPath>
                                                                        <rect x="0" y="0"
                                                                            class="st1_stars_rect_bg_color_901"
                                                                            width="90%" height="36.08"></rect>
                                                                    </g>
                                                                    <g>
                                                                        <defs>
                                                                            <polygon id="SVGID_5_StarRatingFeb21Google"
                                                                                points="118.73,13.77 105.12,12.89 99.99,0 94.85,12.89 81.27,13.77 91.69,22.64 88.26,36.08 99.99,28.66 111.71,36.08 108.28,22.64">
                                                                            </polygon>
                                                                        </defs>
                                                                        <clipPath id="SVGID_6_starsRatingFeb21Google">
                                                                            <use xlink:href="#SVGID_5_StarRatingFeb21Google"
                                                                                style="overflow:visible;"></use>
                                                                        </clipPath>
                                                                        <rect x="0" y="0"
                                                                            class="st2_stars_rect_bg_color_901"
                                                                            width="90%" height="36.08"></rect>
                                                                    </g>
                                                                    <g>
                                                                        <defs>
                                                                            <polygon id="SVGID_7_StarRatingFeb21Google"
                                                                                points="159.37,13.77 145.76,12.89 140.62,0 135.48,12.89 121.9,13.77 132.32,22.64 128.89,36.08 140.62,28.66 152.34,36.08 148.92,22.64">
                                                                            </polygon>
                                                                        </defs>
                                                                        <clipPath id="SVGID_8_starsRatingFeb21Google">
                                                                            <use xlink:href="#SVGID_7_StarRatingFeb21Google"
                                                                                style="overflow:visible;"></use>
                                                                        </clipPath>
                                                                        <rect x="0" y="0"
                                                                            class="st3_stars_rect_bg_color_901"
                                                                            width="90%" height="36.08"></rect>
                                                                    </g>
                                                                    <g>
                                                                        <defs>
                                                                            <polygon id="SVGID_9_StarRatingFeb21Google"
                                                                                points="200,13.77 186.39,12.89 181.25,0 176.11,12.89 162.53,13.77 172.95,22.64 169.53,36.08 181.25,28.66 192.97,36.08 189.55,22.64">
                                                                            </polygon>
                                                                        </defs>
                                                                        <clipPath id="SVGID_10_starsRatingFeb21Google">
                                                                            <use xlink:href="#SVGID_9_StarRatingFeb21Google"
                                                                                style="overflow:visible;"></use>
                                                                        </clipPath>
                                                                        <rect x="0" y="0"
                                                                            class="st4_stars_rect_bg_color_901"
                                                                            width="90%" height="36.08"></rect>
                                                                    </g>
                                                                </g>
                                                                <g id="Layer_1_starsRatingFeb21_copy_2Google">
                                                                    <path class="st5_stars_rect_bg_color_901"
                                                                        d="M18.72,2.7l4.21,10.56l0.23,0.59l0.63,0.04l11.14,0.72l-8.56,7.27l-0.48,0.4l0.15,0.61l2.8,11l-9.6-6.08 l-0.53-0.34l-0.53,0.34l-9.6,6.08l2.8-11l0.15-0.6l-0.47-0.4l-8.54-7.27l11.12-0.72l0.63-0.04l0.23-0.59L18.72,2.7 M18.72,0 l-5.14,12.89L0,13.77l10.42,8.87L7,36.08l11.72-7.42l11.72,7.42l-3.42-13.44l10.45-8.87l-13.61-0.88L18.72,0L18.72,0z">
                                                                    </path>
                                                                    <path class="st5_stars_rect_bg_color_901"
                                                                        d="M59.35,2.7l4.21,10.56l0.23,0.59l0.63,0.04l11.14,0.72L67,21.88l-0.48,0.4l0.15,0.61l2.8,11l-9.6-6.08 l-0.53-0.34l-0.53,0.34l-9.6,6.08l2.8-11l0.15-0.6l-0.47-0.4l-8.54-7.27l11.12-0.72l0.63-0.04l0.23-0.59L59.35,2.7 M59.35,0 l-5.14,12.89l-13.58,0.88l10.42,8.87l-3.42,13.44l11.72-7.42l11.72,7.42l-3.42-13.44l10.45-8.87l-13.61-0.88L59.35,0L59.35,0z">
                                                                    </path>
                                                                    <path class="st5_stars_rect_bg_color_901"
                                                                        d="M99.99,2.7l4.21,10.56l0.23,0.59l0.63,0.04l11.14,0.72l-8.56,7.27l-0.48,0.4l0.15,0.61l2.8,11l-9.6-6.08 l-0.53-0.34l-0.53,0.34l-9.6,6.08l2.8-11l0.15-0.6l-0.47-0.4l-8.54-7.27l11.12-0.72l0.63-0.04l0.23-0.59L99.99,2.7 M99.99,0 l-5.14,12.89l-13.58,0.88l10.42,8.87l-3.42,13.44l11.72-7.42l11.72,7.42l-3.42-13.44l10.45-8.87l-13.61-0.88L99.99,0L99.99,0z">
                                                                    </path>
                                                                    <path class="st5_stars_rect_bg_color_901"
                                                                        d="M140.62,2.7l4.21,10.56l0.23,0.59l0.63,0.04l11.14,0.72l-8.56,7.27l-0.48,0.4l0.15,0.61l2.8,11l-9.6-6.08 l-0.53-0.34l-0.53,0.34l-9.6,6.08l2.8-11l0.15-0.6l-0.47-0.4l-8.54-7.27l11.12-0.72l0.63-0.04l0.23-0.59L140.62,2.7 M140.62,0 l-5.14,12.89l-13.58,0.88l10.42,8.87l-3.42,13.44l11.72-7.42l11.72,7.42l-3.42-13.44l10.45-8.87l-13.61-0.88L140.62,0L140.62,0z">
                                                                    </path>
                                                                    <path class="st5_stars_rect_bg_color_901"
                                                                        d="M181.25,2.7l4.21,10.56l0.23,0.59l0.63,0.04l11.14,0.72l-8.56,7.27l-0.48,0.4l0.15,0.61l2.8,11l-9.6-6.08 l-0.53-0.34l-0.53,0.34l-9.6,6.08l2.8-11l0.15-0.6l-0.47-0.4l-8.54-7.27l11.12-0.72l0.63-0.04l0.23-0.59L181.25,2.7 M181.25,0 l-5.14,12.89l-13.58,0.88l10.42,8.87l-3.42,13.44l11.72-7.42l11.72,7.42l-3.42-13.44L200,13.77l-13.61-0.88L181.25,0L181.25,0z">
                                                                    </path>
                                                                </g>
                                                            </svg>
                                                        </div>
                                                        <div class="cu-rating"><span>4.5/5</span> Google reviews</div>
                                                    </a>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-6 col-12">
                            <div class="breadcrum">
                                <div class="wrapper">
                                    <div class="client_img d-flex justify-content-center align-items-center">
                                        <ul>
                                            <li class="slider_img"><img alt="Host Advice"
                                                    src="{{ asset('web/images/hostadvice.jpg') }}">
                                            </li>
                                            <li>
                                                <div class="cu-google">
                                                    <a href="javascript:void(0)">
                                                        <div class="cu-trust-logo">
                                                            <svg version="1.1" xmlns="http://www.w3.org/2000/svg"
                                                                xmlns:xlink="http://www.w3.org/1999/xlink" x="0px"
                                                                y="0px" viewBox="0 0 200 36.08"
                                                                style="enable-background:new 0 0 200 36.08;"
                                                                xml:space="preserve">
                                                                <style type="text/css">
                                                                    .st0_stars_rect_bg_color_901 {
                                                                        clip-path: url(#SVGID_2_starsRatingFeb21Google);
                                                                        fill: #FFAD33;
                                                                    }

                                                                    .st1_stars_rect_bg_color_901 {
                                                                        clip-path: url(#SVGID_4_starsRatingFeb21Google);
                                                                        fill: #FFAD33;
                                                                    }

                                                                    .st2_stars_rect_bg_color_901 {
                                                                        clip-path: url(#SVGID_6_starsRatingFeb21Google);
                                                                        fill: #FFAD33;
                                                                    }

                                                                    .st3_stars_rect_bg_color_901 {
                                                                        clip-path: url(#SVGID_8_starsRatingFeb21Google);
                                                                        fill: #FFAD33;
                                                                    }

                                                                    .st4_stars_rect_bg_color_901 {
                                                                        clip-path: url(#SVGID_10_starsRatingFeb21Google);
                                                                        fill: #FFAD33;
                                                                    }

                                                                    .st5_stars_rect_bg_color_901 {
                                                                        clip-path: url(#SVGID_10_starsRatingFeb21Google);
                                                                        fill: #FFAD33;
                                                                    }
                                                                </style>
                                                                <g id="Layer_1_starsRatingFeb21Google">
                                                                    <g>
                                                                        <defs>
                                                                            <polygon
                                                                                id="SVGID_1_starsRatingFeb21Google"
                                                                                points="37.47,13.77 23.86,12.89 18.72,0 13.58,12.89 0,13.77 10.42,22.64 7,36.08 18.72,28.66 30.44,36.08 27.02,22.64">
                                                                            </polygon>
                                                                        </defs>
                                                                        <clipPath id="SVGID_2_starsRatingFeb21Google">
                                                                            <use xlink:href="#SVGID_1_starsRatingFeb21Google"
                                                                                style="overflow:visible;"></use>
                                                                        </clipPath>
                                                                        <rect x="0" y="0"
                                                                            class="st0_stars_rect_bg_color_901"
                                                                            width="90%" height="36.08"></rect>
                                                                    </g>
                                                                    <g>
                                                                        <defs>
                                                                            <polygon id="SVGID_3_StarRatingFeb21Google"
                                                                                points="78.1,13.77 64.49,12.89 59.35,0 54.22,12.89 40.63,13.77 51.05,22.64 47.63,36.08 59.35,28.66 71.08,36.08 67.65,22.64">
                                                                            </polygon>
                                                                        </defs>
                                                                        <clipPath id="SVGID_4_starsRatingFeb21Google">
                                                                            <use xlink:href="#SVGID_3_StarRatingFeb21Google"
                                                                                style="overflow:visible;"></use>
                                                                        </clipPath>
                                                                        <rect x="0" y="0"
                                                                            class="st1_stars_rect_bg_color_901"
                                                                            width="90%" height="36.08"></rect>
                                                                    </g>
                                                                    <g>
                                                                        <defs>
                                                                            <polygon id="SVGID_5_StarRatingFeb21Google"
                                                                                points="118.73,13.77 105.12,12.89 99.99,0 94.85,12.89 81.27,13.77 91.69,22.64 88.26,36.08 99.99,28.66 111.71,36.08 108.28,22.64">
                                                                            </polygon>
                                                                        </defs>
                                                                        <clipPath id="SVGID_6_starsRatingFeb21Google">
                                                                            <use xlink:href="#SVGID_5_StarRatingFeb21Google"
                                                                                style="overflow:visible;"></use>
                                                                        </clipPath>
                                                                        <rect x="0" y="0"
                                                                            class="st2_stars_rect_bg_color_901"
                                                                            width="90%" height="36.08"></rect>
                                                                    </g>
                                                                    <g>
                                                                        <defs>
                                                                            <polygon id="SVGID_7_StarRatingFeb21Google"
                                                                                points="159.37,13.77 145.76,12.89 140.62,0 135.48,12.89 121.9,13.77 132.32,22.64 128.89,36.08 140.62,28.66 152.34,36.08 148.92,22.64">
                                                                            </polygon>
                                                                        </defs>
                                                                        <clipPath id="SVGID_8_starsRatingFeb21Google">
                                                                            <use xlink:href="#SVGID_7_StarRatingFeb21Google"
                                                                                style="overflow:visible;"></use>
                                                                        </clipPath>
                                                                        <rect x="0" y="0"
                                                                            class="st3_stars_rect_bg_color_901"
                                                                            width="90%" height="36.08"></rect>
                                                                    </g>
                                                                    <g>
                                                                        <defs>
                                                                            <polygon id="SVGID_9_StarRatingFeb21Google"
                                                                                points="200,13.77 186.39,12.89 181.25,0 176.11,12.89 162.53,13.77 172.95,22.64 169.53,36.08 181.25,28.66 192.97,36.08 189.55,22.64">
                                                                            </polygon>
                                                                        </defs>
                                                                        <clipPath id="SVGID_10_starsRatingFeb21Google">
                                                                            <use xlink:href="#SVGID_9_StarRatingFeb21Google"
                                                                                style="overflow:visible;"></use>
                                                                        </clipPath>
                                                                        <rect x="0" y="0"
                                                                            class="st4_stars_rect_bg_color_901"
                                                                            width="90%" height="36.08"></rect>
                                                                    </g>
                                                                </g>
                                                                <g id="Layer_1_starsRatingFeb21_copy_2Google">
                                                                    <path class="st5_stars_rect_bg_color_901"
                                                                        d="M18.72,2.7l4.21,10.56l0.23,0.59l0.63,0.04l11.14,0.72l-8.56,7.27l-0.48,0.4l0.15,0.61l2.8,11l-9.6-6.08 l-0.53-0.34l-0.53,0.34l-9.6,6.08l2.8-11l0.15-0.6l-0.47-0.4l-8.54-7.27l11.12-0.72l0.63-0.04l0.23-0.59L18.72,2.7 M18.72,0 l-5.14,12.89L0,13.77l10.42,8.87L7,36.08l11.72-7.42l11.72,7.42l-3.42-13.44l10.45-8.87l-13.61-0.88L18.72,0L18.72,0z">
                                                                    </path>
                                                                    <path class="st5_stars_rect_bg_color_901"
                                                                        d="M59.35,2.7l4.21,10.56l0.23,0.59l0.63,0.04l11.14,0.72L67,21.88l-0.48,0.4l0.15,0.61l2.8,11l-9.6-6.08 l-0.53-0.34l-0.53,0.34l-9.6,6.08l2.8-11l0.15-0.6l-0.47-0.4l-8.54-7.27l11.12-0.72l0.63-0.04l0.23-0.59L59.35,2.7 M59.35,0 l-5.14,12.89l-13.58,0.88l10.42,8.87l-3.42,13.44l11.72-7.42l11.72,7.42l-3.42-13.44l10.45-8.87l-13.61-0.88L59.35,0L59.35,0z">
                                                                    </path>
                                                                    <path class="st5_stars_rect_bg_color_901"
                                                                        d="M99.99,2.7l4.21,10.56l0.23,0.59l0.63,0.04l11.14,0.72l-8.56,7.27l-0.48,0.4l0.15,0.61l2.8,11l-9.6-6.08 l-0.53-0.34l-0.53,0.34l-9.6,6.08l2.8-11l0.15-0.6l-0.47-0.4l-8.54-7.27l11.12-0.72l0.63-0.04l0.23-0.59L99.99,2.7 M99.99,0 l-5.14,12.89l-13.58,0.88l10.42,8.87l-3.42,13.44l11.72-7.42l11.72,7.42l-3.42-13.44l10.45-8.87l-13.61-0.88L99.99,0L99.99,0z">
                                                                    </path>
                                                                    <path class="st5_stars_rect_bg_color_901"
                                                                        d="M140.62,2.7l4.21,10.56l0.23,0.59l0.63,0.04l11.14,0.72l-8.56,7.27l-0.48,0.4l0.15,0.61l2.8,11l-9.6-6.08 l-0.53-0.34l-0.53,0.34l-9.6,6.08l2.8-11l0.15-0.6l-0.47-0.4l-8.54-7.27l11.12-0.72l0.63-0.04l0.23-0.59L140.62,2.7 M140.62,0 l-5.14,12.89l-13.58,0.88l10.42,8.87l-3.42,13.44l11.72-7.42l11.72,7.42l-3.42-13.44l10.45-8.87l-13.61-0.88L140.62,0L140.62,0z">
                                                                    </path>
                                                                    <path class="st5_stars_rect_bg_color_901"
                                                                        d="M181.25,2.7l4.21,10.56l0.23,0.59l0.63,0.04l11.14,0.72l-8.56,7.27l-0.48,0.4l0.15,0.61l2.8,11l-9.6-6.08 l-0.53-0.34l-0.53,0.34l-9.6,6.08l2.8-11l0.15-0.6l-0.47-0.4l-8.54-7.27l11.12-0.72l0.63-0.04l0.23-0.59L181.25,2.7 M181.25,0 l-5.14,12.89l-13.58,0.88l10.42,8.87l-3.42,13.44l11.72-7.42l11.72,7.42l-3.42-13.44L200,13.77l-13.61-0.88L181.25,0L181.25,0z">
                                                                    </path>
                                                                </g>
                                                            </svg>
                                                        </div>
                                                        <div class="cu-rating"><span>4.5/5</span>Host Advice reviews
                                                        </div>
                                                    </a>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-6 col-12">
                            <div class="breadcrum">
                                <div class="wrapper">
                                    <div class="client_img d-flex justify-content-center align-items-center">
                                        <ul>
                                            <li class="slider_img"><img alt="Host Search"
                                                    src="{{ asset('web/images/hostsearch.png') }}">
                                            </li>
                                            <li>
                                                <div class="cu-google">
                                                    <a href="javascript:void(0)">
                                                        <div class="cu-trust-logo">
                                                            <svg version="1.1" xmlns="http://www.w3.org/2000/svg"
                                                                xmlns:xlink="http://www.w3.org/1999/xlink" x="0px"
                                                                y="0px" viewBox="0 0 200 36.08"
                                                                style="enable-background:new 0 0 200 36.08;"
                                                                xml:space="preserve">
                                                                <style type="text/css">
                                                                    .st0_stars_rect_bg_color_901 {
                                                                        clip-path: url(#SVGID_2_starsRatingFeb21Google);
                                                                        fill: #FFAD33;
                                                                    }

                                                                    .st1_stars_rect_bg_color_901 {
                                                                        clip-path: url(#SVGID_4_starsRatingFeb21Google);
                                                                        fill: #FFAD33;
                                                                    }

                                                                    .st2_stars_rect_bg_color_901 {
                                                                        clip-path: url(#SVGID_6_starsRatingFeb21Google);
                                                                        fill: #FFAD33;
                                                                    }

                                                                    .st3_stars_rect_bg_color_901 {
                                                                        clip-path: url(#SVGID_8_starsRatingFeb21Google);
                                                                        fill: #FFAD33;
                                                                    }

                                                                    .st4_stars_rect_bg_color_901 {
                                                                        clip-path: url(#SVGID_10_starsRatingFeb21Google);
                                                                        fill: #FFAD33;
                                                                    }

                                                                    .st5_stars_rect_bg_color_901 {
                                                                        clip-path: url(#SVGID_10_starsRatingFeb21Google);
                                                                        fill: #FFAD33;
                                                                    }
                                                                </style>
                                                                <g id="Layer_1_starsRatingFeb21Google">
                                                                    <g>
                                                                        <defs>
                                                                            <polygon
                                                                                id="SVGID_1_starsRatingFeb21Google"
                                                                                points="37.47,13.77 23.86,12.89 18.72,0 13.58,12.89 0,13.77 10.42,22.64 7,36.08 18.72,28.66 30.44,36.08 27.02,22.64">
                                                                            </polygon>
                                                                        </defs>
                                                                        <clipPath id="SVGID_2_starsRatingFeb21Google">
                                                                            <use xlink:href="#SVGID_1_starsRatingFeb21Google"
                                                                                style="overflow:visible;"></use>
                                                                        </clipPath>
                                                                        <rect x="0" y="0"
                                                                            class="st0_stars_rect_bg_color_901"
                                                                            width="90%" height="36.08"></rect>
                                                                    </g>
                                                                    <g>
                                                                        <defs>
                                                                            <polygon id="SVGID_3_StarRatingFeb21Google"
                                                                                points="78.1,13.77 64.49,12.89 59.35,0 54.22,12.89 40.63,13.77 51.05,22.64 47.63,36.08 59.35,28.66 71.08,36.08 67.65,22.64">
                                                                            </polygon>
                                                                        </defs>
                                                                        <clipPath id="SVGID_4_starsRatingFeb21Google">
                                                                            <use xlink:href="#SVGID_3_StarRatingFeb21Google"
                                                                                style="overflow:visible;"></use>
                                                                        </clipPath>
                                                                        <rect x="0" y="0"
                                                                            class="st1_stars_rect_bg_color_901"
                                                                            width="90%" height="36.08"></rect>
                                                                    </g>
                                                                    <g>
                                                                        <defs>
                                                                            <polygon id="SVGID_5_StarRatingFeb21Google"
                                                                                points="118.73,13.77 105.12,12.89 99.99,0 94.85,12.89 81.27,13.77 91.69,22.64 88.26,36.08 99.99,28.66 111.71,36.08 108.28,22.64">
                                                                            </polygon>
                                                                        </defs>
                                                                        <clipPath id="SVGID_6_starsRatingFeb21Google">
                                                                            <use xlink:href="#SVGID_5_StarRatingFeb21Google"
                                                                                style="overflow:visible;"></use>
                                                                        </clipPath>
                                                                        <rect x="0" y="0"
                                                                            class="st2_stars_rect_bg_color_901"
                                                                            width="90%" height="36.08"></rect>
                                                                    </g>
                                                                    <g>
                                                                        <defs>
                                                                            <polygon id="SVGID_7_StarRatingFeb21Google"
                                                                                points="159.37,13.77 145.76,12.89 140.62,0 135.48,12.89 121.9,13.77 132.32,22.64 128.89,36.08 140.62,28.66 152.34,36.08 148.92,22.64">
                                                                            </polygon>
                                                                        </defs>
                                                                        <clipPath id="SVGID_8_starsRatingFeb21Google">
                                                                            <use xlink:href="#SVGID_7_StarRatingFeb21Google"
                                                                                style="overflow:visible;"></use>
                                                                        </clipPath>
                                                                        <rect x="0" y="0"
                                                                            class="st3_stars_rect_bg_color_901"
                                                                            width="90%" height="36.08"></rect>
                                                                    </g>
                                                                    <g>
                                                                        <defs>
                                                                            <polygon id="SVGID_9_StarRatingFeb21Google"
                                                                                points="200,13.77 186.39,12.89 181.25,0 176.11,12.89 162.53,13.77 172.95,22.64 169.53,36.08 181.25,28.66 192.97,36.08 189.55,22.64">
                                                                            </polygon>
                                                                        </defs>
                                                                        <clipPath id="SVGID_10_starsRatingFeb21Google">
                                                                            <use xlink:href="#SVGID_9_StarRatingFeb21Google"
                                                                                style="overflow:visible;"></use>
                                                                        </clipPath>
                                                                        <rect x="0" y="0"
                                                                            class="st4_stars_rect_bg_color_901"
                                                                            width="90%" height="36.08"></rect>
                                                                    </g>
                                                                </g>
                                                                <g id="Layer_1_starsRatingFeb21_copy_2Google">
                                                                    <path class="st5_stars_rect_bg_color_901"
                                                                        d="M18.72,2.7l4.21,10.56l0.23,0.59l0.63,0.04l11.14,0.72l-8.56,7.27l-0.48,0.4l0.15,0.61l2.8,11l-9.6-6.08 l-0.53-0.34l-0.53,0.34l-9.6,6.08l2.8-11l0.15-0.6l-0.47-0.4l-8.54-7.27l11.12-0.72l0.63-0.04l0.23-0.59L18.72,2.7 M18.72,0 l-5.14,12.89L0,13.77l10.42,8.87L7,36.08l11.72-7.42l11.72,7.42l-3.42-13.44l10.45-8.87l-13.61-0.88L18.72,0L18.72,0z">
                                                                    </path>
                                                                    <path class="st5_stars_rect_bg_color_901"
                                                                        d="M59.35,2.7l4.21,10.56l0.23,0.59l0.63,0.04l11.14,0.72L67,21.88l-0.48,0.4l0.15,0.61l2.8,11l-9.6-6.08 l-0.53-0.34l-0.53,0.34l-9.6,6.08l2.8-11l0.15-0.6l-0.47-0.4l-8.54-7.27l11.12-0.72l0.63-0.04l0.23-0.59L59.35,2.7 M59.35,0 l-5.14,12.89l-13.58,0.88l10.42,8.87l-3.42,13.44l11.72-7.42l11.72,7.42l-3.42-13.44l10.45-8.87l-13.61-0.88L59.35,0L59.35,0z">
                                                                    </path>
                                                                    <path class="st5_stars_rect_bg_color_901"
                                                                        d="M99.99,2.7l4.21,10.56l0.23,0.59l0.63,0.04l11.14,0.72l-8.56,7.27l-0.48,0.4l0.15,0.61l2.8,11l-9.6-6.08 l-0.53-0.34l-0.53,0.34l-9.6,6.08l2.8-11l0.15-0.6l-0.47-0.4l-8.54-7.27l11.12-0.72l0.63-0.04l0.23-0.59L99.99,2.7 M99.99,0 l-5.14,12.89l-13.58,0.88l10.42,8.87l-3.42,13.44l11.72-7.42l11.72,7.42l-3.42-13.44l10.45-8.87l-13.61-0.88L99.99,0L99.99,0z">
                                                                    </path>
                                                                    <path class="st5_stars_rect_bg_color_901"
                                                                        d="M140.62,2.7l4.21,10.56l0.23,0.59l0.63,0.04l11.14,0.72l-8.56,7.27l-0.48,0.4l0.15,0.61l2.8,11l-9.6-6.08 l-0.53-0.34l-0.53,0.34l-9.6,6.08l2.8-11l0.15-0.6l-0.47-0.4l-8.54-7.27l11.12-0.72l0.63-0.04l0.23-0.59L140.62,2.7 M140.62,0 l-5.14,12.89l-13.58,0.88l10.42,8.87l-3.42,13.44l11.72-7.42l11.72,7.42l-3.42-13.44l10.45-8.87l-13.61-0.88L140.62,0L140.62,0z">
                                                                    </path>
                                                                    <path class="st5_stars_rect_bg_color_901"
                                                                        d="M181.25,2.7l4.21,10.56l0.23,0.59l0.63,0.04l11.14,0.72l-8.56,7.27l-0.48,0.4l0.15,0.61l2.8,11l-9.6-6.08 l-0.53-0.34l-0.53,0.34l-9.6,6.08l2.8-11l0.15-0.6l-0.47-0.4l-8.54-7.27l11.12-0.72l0.63-0.04l0.23-0.59L181.25,2.7 M181.25,0 l-5.14,12.89l-13.58,0.88l10.42,8.87l-3.42,13.44l11.72-7.42l11.72,7.42l-3.42-13.44L200,13.77l-13.61-0.88L181.25,0L181.25,0z">
                                                                    </path>
                                                                </g>
                                                            </svg>
                                                        </div>
                                                        <div class="cu-rating"><span>4.5/5</span>Host Search reviews
                                                        </div>
                                                    </a>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-6 col-12">
                            <div class="breadcrum">
                                <div class="wrapper">
                                    <div class="client_img d-flex justify-content-center align-items-center">
                                        <ul>
                                            <li class="slider_img"><img alt="Trust Pilot"
                                                    src="{{ asset('web/images/trustpilot.png') }}">
                                            </li>
                                            <li>
                                                <div class="cu-google">
                                                    <a href="javascript:void(0)">
                                                        <div class="cu-trust-logo">
                                                            <svg version="1.1" xmlns="http://www.w3.org/2000/svg"
                                                                xmlns:xlink="http://www.w3.org/1999/xlink" x="0px"
                                                                y="0px" viewBox="0 0 200 36.08"
                                                                style="enable-background:new 0 0 200 36.08;"
                                                                xml:space="preserve">
                                                                <style type="text/css">
                                                                    .st0_stars_rect_bg_color_901 {
                                                                        clip-path: url(#SVGID_2_starsRatingFeb21Google);
                                                                        fill: #FFAD33;
                                                                    }

                                                                    .st1_stars_rect_bg_color_901 {
                                                                        clip-path: url(#SVGID_4_starsRatingFeb21Google);
                                                                        fill: #FFAD33;
                                                                    }

                                                                    .st2_stars_rect_bg_color_901 {
                                                                        clip-path: url(#SVGID_6_starsRatingFeb21Google);
                                                                        fill: #FFAD33;
                                                                    }

                                                                    .st3_stars_rect_bg_color_901 {
                                                                        clip-path: url(#SVGID_8_starsRatingFeb21Google);
                                                                        fill: #FFAD33;
                                                                    }

                                                                    .st4_stars_rect_bg_color_901 {
                                                                        clip-path: url(#SVGID_10_starsRatingFeb21Google);
                                                                        fill: #FFAD33;
                                                                    }

                                                                    .st5_stars_rect_bg_color_901 {
                                                                        clip-path: url(#SVGID_10_starsRatingFeb21Google);
                                                                        fill: #FFAD33;
                                                                    }
                                                                </style>
                                                                <g id="Layer_1_starsRatingFeb21Google">
                                                                    <g>
                                                                        <defs>
                                                                            <polygon
                                                                                id="SVGID_1_starsRatingFeb21Google"
                                                                                points="37.47,13.77 23.86,12.89 18.72,0 13.58,12.89 0,13.77 10.42,22.64 7,36.08 18.72,28.66 30.44,36.08 27.02,22.64">
                                                                            </polygon>
                                                                        </defs>
                                                                        <clipPath id="SVGID_2_starsRatingFeb21Google">
                                                                            <use xlink:href="#SVGID_1_starsRatingFeb21Google"
                                                                                style="overflow:visible;"></use>
                                                                        </clipPath>
                                                                        <rect x="0" y="0"
                                                                            class="st0_stars_rect_bg_color_901"
                                                                            width="90%" height="36.08"></rect>
                                                                    </g>
                                                                    <g>
                                                                        <defs>
                                                                            <polygon id="SVGID_3_StarRatingFeb21Google"
                                                                                points="78.1,13.77 64.49,12.89 59.35,0 54.22,12.89 40.63,13.77 51.05,22.64 47.63,36.08 59.35,28.66 71.08,36.08 67.65,22.64">
                                                                            </polygon>
                                                                        </defs>
                                                                        <clipPath id="SVGID_4_starsRatingFeb21Google">
                                                                            <use xlink:href="#SVGID_3_StarRatingFeb21Google"
                                                                                style="overflow:visible;"></use>
                                                                        </clipPath>
                                                                        <rect x="0" y="0"
                                                                            class="st1_stars_rect_bg_color_901"
                                                                            width="90%" height="36.08"></rect>
                                                                    </g>
                                                                    <g>
                                                                        <defs>
                                                                            <polygon id="SVGID_5_StarRatingFeb21Google"
                                                                                points="118.73,13.77 105.12,12.89 99.99,0 94.85,12.89 81.27,13.77 91.69,22.64 88.26,36.08 99.99,28.66 111.71,36.08 108.28,22.64">
                                                                            </polygon>
                                                                        </defs>
                                                                        <clipPath id="SVGID_6_starsRatingFeb21Google">
                                                                            <use xlink:href="#SVGID_5_StarRatingFeb21Google"
                                                                                style="overflow:visible;"></use>
                                                                        </clipPath>
                                                                        <rect x="0" y="0"
                                                                            class="st2_stars_rect_bg_color_901"
                                                                            width="90%" height="36.08"></rect>
                                                                    </g>
                                                                    <g>
                                                                        <defs>
                                                                            <polygon id="SVGID_7_StarRatingFeb21Google"
                                                                                points="159.37,13.77 145.76,12.89 140.62,0 135.48,12.89 121.9,13.77 132.32,22.64 128.89,36.08 140.62,28.66 152.34,36.08 148.92,22.64">
                                                                            </polygon>
                                                                        </defs>
                                                                        <clipPath id="SVGID_8_starsRatingFeb21Google">
                                                                            <use xlink:href="#SVGID_7_StarRatingFeb21Google"
                                                                                style="overflow:visible;"></use>
                                                                        </clipPath>
                                                                        <rect x="0" y="0"
                                                                            class="st3_stars_rect_bg_color_901"
                                                                            width="90%" height="36.08"></rect>
                                                                    </g>
                                                                    <g>
                                                                        <defs>
                                                                            <polygon id="SVGID_9_StarRatingFeb21Google"
                                                                                points="200,13.77 186.39,12.89 181.25,0 176.11,12.89 162.53,13.77 172.95,22.64 169.53,36.08 181.25,28.66 192.97,36.08 189.55,22.64">
                                                                            </polygon>
                                                                        </defs>
                                                                        <clipPath id="SVGID_10_starsRatingFeb21Google">
                                                                            <use xlink:href="#SVGID_9_StarRatingFeb21Google"
                                                                                style="overflow:visible;"></use>
                                                                        </clipPath>
                                                                        <rect x="0" y="0"
                                                                            class="st4_stars_rect_bg_color_901"
                                                                            width="90%" height="36.08"></rect>
                                                                    </g>
                                                                </g>
                                                                <g id="Layer_1_starsRatingFeb21_copy_2Google">
                                                                    <path class="st5_stars_rect_bg_color_901"
                                                                        d="M18.72,2.7l4.21,10.56l0.23,0.59l0.63,0.04l11.14,0.72l-8.56,7.27l-0.48,0.4l0.15,0.61l2.8,11l-9.6-6.08 l-0.53-0.34l-0.53,0.34l-9.6,6.08l2.8-11l0.15-0.6l-0.47-0.4l-8.54-7.27l11.12-0.72l0.63-0.04l0.23-0.59L18.72,2.7 M18.72,0 l-5.14,12.89L0,13.77l10.42,8.87L7,36.08l11.72-7.42l11.72,7.42l-3.42-13.44l10.45-8.87l-13.61-0.88L18.72,0L18.72,0z">
                                                                    </path>
                                                                    <path class="st5_stars_rect_bg_color_901"
                                                                        d="M59.35,2.7l4.21,10.56l0.23,0.59l0.63,0.04l11.14,0.72L67,21.88l-0.48,0.4l0.15,0.61l2.8,11l-9.6-6.08 l-0.53-0.34l-0.53,0.34l-9.6,6.08l2.8-11l0.15-0.6l-0.47-0.4l-8.54-7.27l11.12-0.72l0.63-0.04l0.23-0.59L59.35,2.7 M59.35,0 l-5.14,12.89l-13.58,0.88l10.42,8.87l-3.42,13.44l11.72-7.42l11.72,7.42l-3.42-13.44l10.45-8.87l-13.61-0.88L59.35,0L59.35,0z">
                                                                    </path>
                                                                    <path class="st5_stars_rect_bg_color_901"
                                                                        d="M99.99,2.7l4.21,10.56l0.23,0.59l0.63,0.04l11.14,0.72l-8.56,7.27l-0.48,0.4l0.15,0.61l2.8,11l-9.6-6.08 l-0.53-0.34l-0.53,0.34l-9.6,6.08l2.8-11l0.15-0.6l-0.47-0.4l-8.54-7.27l11.12-0.72l0.63-0.04l0.23-0.59L99.99,2.7 M99.99,0 l-5.14,12.89l-13.58,0.88l10.42,8.87l-3.42,13.44l11.72-7.42l11.72,7.42l-3.42-13.44l10.45-8.87l-13.61-0.88L99.99,0L99.99,0z">
                                                                    </path>
                                                                    <path class="st5_stars_rect_bg_color_901"
                                                                        d="M140.62,2.7l4.21,10.56l0.23,0.59l0.63,0.04l11.14,0.72l-8.56,7.27l-0.48,0.4l0.15,0.61l2.8,11l-9.6-6.08 l-0.53-0.34l-0.53,0.34l-9.6,6.08l2.8-11l0.15-0.6l-0.47-0.4l-8.54-7.27l11.12-0.72l0.63-0.04l0.23-0.59L140.62,2.7 M140.62,0 l-5.14,12.89l-13.58,0.88l10.42,8.87l-3.42,13.44l11.72-7.42l11.72,7.42l-3.42-13.44l10.45-8.87l-13.61-0.88L140.62,0L140.62,0z">
                                                                    </path>
                                                                    <path class="st5_stars_rect_bg_color_901"
                                                                        d="M181.25,2.7l4.21,10.56l0.23,0.59l0.63,0.04l11.14,0.72l-8.56,7.27l-0.48,0.4l0.15,0.61l2.8,11l-9.6-6.08 l-0.53-0.34l-0.53,0.34l-9.6,6.08l2.8-11l0.15-0.6l-0.47-0.4l-8.54-7.27l11.12-0.72l0.63-0.04l0.23-0.59L181.25,2.7 M181.25,0 l-5.14,12.89l-13.58,0.88l10.42,8.87l-3.42,13.44l11.72-7.42l11.72,7.42l-3.42-13.44L200,13.77l-13.61-0.88L181.25,0L181.25,0z">
                                                                    </path>
                                                                </g>
                                                            </svg>
                                                        </div>
                                                        <div class="cu-rating"><span>4.5/5</span>Trust Pilot reviews
                                                        </div>
                                                    </a>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-6 col-12">
                            <div class="breadcrum">
                                <div class="wrapper">
                                    <div class="client_img d-flex justify-content-center align-items-center">
                                        <ul>
                                            <li class="slider_img"><img alt="Searchen"
                                                    src="{{ asset('web/images/seaechen.png') }}">
                                            </li>
                                            <li>
                                                <div class="cu-google">
                                                    <a href="javascript:void(0)">
                                                        <div class="cu-trust-logo">
                                                            <svg version="1.1" xmlns="http://www.w3.org/2000/svg"
                                                                xmlns:xlink="http://www.w3.org/1999/xlink" x="0px"
                                                                y="0px" viewBox="0 0 200 36.08"
                                                                style="enable-background:new 0 0 200 36.08;"
                                                                xml:space="preserve">
                                                                <style type="text/css">
                                                                    .st0_stars_rect_bg_color_901 {
                                                                        clip-path: url(#SVGID_2_starsRatingFeb21Google);
                                                                        fill: #FFAD33;
                                                                    }

                                                                    .st1_stars_rect_bg_color_901 {
                                                                        clip-path: url(#SVGID_4_starsRatingFeb21Google);
                                                                        fill: #FFAD33;
                                                                    }

                                                                    .st2_stars_rect_bg_color_901 {
                                                                        clip-path: url(#SVGID_6_starsRatingFeb21Google);
                                                                        fill: #FFAD33;
                                                                    }

                                                                    .st3_stars_rect_bg_color_901 {
                                                                        clip-path: url(#SVGID_8_starsRatingFeb21Google);
                                                                        fill: #FFAD33;
                                                                    }

                                                                    .st4_stars_rect_bg_color_901 {
                                                                        clip-path: url(#SVGID_10_starsRatingFeb21Google);
                                                                        fill: #FFAD33;
                                                                    }

                                                                    .st5_stars_rect_bg_color_901 {
                                                                        clip-path: url(#SVGID_10_starsRatingFeb21Google);
                                                                        fill: #FFAD33;
                                                                    }
                                                                </style>
                                                                <g id="Layer_1_starsRatingFeb21Google">
                                                                    <g>
                                                                        <defs>
                                                                            <polygon
                                                                                id="SVGID_1_starsRatingFeb21Google"
                                                                                points="37.47,13.77 23.86,12.89 18.72,0 13.58,12.89 0,13.77 10.42,22.64 7,36.08 18.72,28.66 30.44,36.08 27.02,22.64">
                                                                            </polygon>
                                                                        </defs>
                                                                        <clipPath id="SVGID_2_starsRatingFeb21Google">
                                                                            <use xlink:href="#SVGID_1_starsRatingFeb21Google"
                                                                                style="overflow:visible;"></use>
                                                                        </clipPath>
                                                                        <rect x="0" y="0"
                                                                            class="st0_stars_rect_bg_color_901"
                                                                            width="90%" height="36.08"></rect>
                                                                    </g>
                                                                    <g>
                                                                        <defs>
                                                                            <polygon id="SVGID_3_StarRatingFeb21Google"
                                                                                points="78.1,13.77 64.49,12.89 59.35,0 54.22,12.89 40.63,13.77 51.05,22.64 47.63,36.08 59.35,28.66 71.08,36.08 67.65,22.64">
                                                                            </polygon>
                                                                        </defs>
                                                                        <clipPath id="SVGID_4_starsRatingFeb21Google">
                                                                            <use xlink:href="#SVGID_3_StarRatingFeb21Google"
                                                                                style="overflow:visible;"></use>
                                                                        </clipPath>
                                                                        <rect x="0" y="0"
                                                                            class="st1_stars_rect_bg_color_901"
                                                                            width="90%" height="36.08"></rect>
                                                                    </g>
                                                                    <g>
                                                                        <defs>
                                                                            <polygon id="SVGID_5_StarRatingFeb21Google"
                                                                                points="118.73,13.77 105.12,12.89 99.99,0 94.85,12.89 81.27,13.77 91.69,22.64 88.26,36.08 99.99,28.66 111.71,36.08 108.28,22.64">
                                                                            </polygon>
                                                                        </defs>
                                                                        <clipPath id="SVGID_6_starsRatingFeb21Google">
                                                                            <use xlink:href="#SVGID_5_StarRatingFeb21Google"
                                                                                style="overflow:visible;"></use>
                                                                        </clipPath>
                                                                        <rect x="0" y="0"
                                                                            class="st2_stars_rect_bg_color_901"
                                                                            width="90%" height="36.08"></rect>
                                                                    </g>
                                                                    <g>
                                                                        <defs>
                                                                            <polygon id="SVGID_7_StarRatingFeb21Google"
                                                                                points="159.37,13.77 145.76,12.89 140.62,0 135.48,12.89 121.9,13.77 132.32,22.64 128.89,36.08 140.62,28.66 152.34,36.08 148.92,22.64">
                                                                            </polygon>
                                                                        </defs>
                                                                        <clipPath id="SVGID_8_starsRatingFeb21Google">
                                                                            <use xlink:href="#SVGID_7_StarRatingFeb21Google"
                                                                                style="overflow:visible;"></use>
                                                                        </clipPath>
                                                                        <rect x="0" y="0"
                                                                            class="st3_stars_rect_bg_color_901"
                                                                            width="90%" height="36.08"></rect>
                                                                    </g>
                                                                    <g>
                                                                        <defs>
                                                                            <polygon id="SVGID_9_StarRatingFeb21Google"
                                                                                points="200,13.77 186.39,12.89 181.25,0 176.11,12.89 162.53,13.77 172.95,22.64 169.53,36.08 181.25,28.66 192.97,36.08 189.55,22.64">
                                                                            </polygon>
                                                                        </defs>
                                                                        <clipPath id="SVGID_10_starsRatingFeb21Google">
                                                                            <use xlink:href="#SVGID_9_StarRatingFeb21Google"
                                                                                style="overflow:visible;"></use>
                                                                        </clipPath>
                                                                        <rect x="0" y="0"
                                                                            class="st4_stars_rect_bg_color_901"
                                                                            width="90%" height="36.08"></rect>
                                                                    </g>
                                                                </g>
                                                                <g id="Layer_1_starsRatingFeb21_copy_2Google">
                                                                    <path class="st5_stars_rect_bg_color_901"
                                                                        d="M18.72,2.7l4.21,10.56l0.23,0.59l0.63,0.04l11.14,0.72l-8.56,7.27l-0.48,0.4l0.15,0.61l2.8,11l-9.6-6.08 l-0.53-0.34l-0.53,0.34l-9.6,6.08l2.8-11l0.15-0.6l-0.47-0.4l-8.54-7.27l11.12-0.72l0.63-0.04l0.23-0.59L18.72,2.7 M18.72,0 l-5.14,12.89L0,13.77l10.42,8.87L7,36.08l11.72-7.42l11.72,7.42l-3.42-13.44l10.45-8.87l-13.61-0.88L18.72,0L18.72,0z">
                                                                    </path>
                                                                    <path class="st5_stars_rect_bg_color_901"
                                                                        d="M59.35,2.7l4.21,10.56l0.23,0.59l0.63,0.04l11.14,0.72L67,21.88l-0.48,0.4l0.15,0.61l2.8,11l-9.6-6.08 l-0.53-0.34l-0.53,0.34l-9.6,6.08l2.8-11l0.15-0.6l-0.47-0.4l-8.54-7.27l11.12-0.72l0.63-0.04l0.23-0.59L59.35,2.7 M59.35,0 l-5.14,12.89l-13.58,0.88l10.42,8.87l-3.42,13.44l11.72-7.42l11.72,7.42l-3.42-13.44l10.45-8.87l-13.61-0.88L59.35,0L59.35,0z">
                                                                    </path>
                                                                    <path class="st5_stars_rect_bg_color_901"
                                                                        d="M99.99,2.7l4.21,10.56l0.23,0.59l0.63,0.04l11.14,0.72l-8.56,7.27l-0.48,0.4l0.15,0.61l2.8,11l-9.6-6.08 l-0.53-0.34l-0.53,0.34l-9.6,6.08l2.8-11l0.15-0.6l-0.47-0.4l-8.54-7.27l11.12-0.72l0.63-0.04l0.23-0.59L99.99,2.7 M99.99,0 l-5.14,12.89l-13.58,0.88l10.42,8.87l-3.42,13.44l11.72-7.42l11.72,7.42l-3.42-13.44l10.45-8.87l-13.61-0.88L99.99,0L99.99,0z">
                                                                    </path>
                                                                    <path class="st5_stars_rect_bg_color_901"
                                                                        d="M140.62,2.7l4.21,10.56l0.23,0.59l0.63,0.04l11.14,0.72l-8.56,7.27l-0.48,0.4l0.15,0.61l2.8,11l-9.6-6.08 l-0.53-0.34l-0.53,0.34l-9.6,6.08l2.8-11l0.15-0.6l-0.47-0.4l-8.54-7.27l11.12-0.72l0.63-0.04l0.23-0.59L140.62,2.7 M140.62,0 l-5.14,12.89l-13.58,0.88l10.42,8.87l-3.42,13.44l11.72-7.42l11.72,7.42l-3.42-13.44l10.45-8.87l-13.61-0.88L140.62,0L140.62,0z">
                                                                    </path>
                                                                    <path class="st5_stars_rect_bg_color_901"
                                                                        d="M181.25,2.7l4.21,10.56l0.23,0.59l0.63,0.04l11.14,0.72l-8.56,7.27l-0.48,0.4l0.15,0.61l2.8,11l-9.6-6.08 l-0.53-0.34l-0.53,0.34l-9.6,6.08l2.8-11l0.15-0.6l-0.47-0.4l-8.54-7.27l11.12-0.72l0.63-0.04l0.23-0.59L181.25,2.7 M181.25,0 l-5.14,12.89l-13.58,0.88l10.42,8.87l-3.42,13.44l11.72-7.42l11.72,7.42l-3.42-13.44L200,13.77l-13.61-0.88L181.25,0L181.25,0z">
                                                                    </path>
                                                                </g>
                                                            </svg>
                                                        </div>
                                                        <div class="cu-rating"><span>4.5/5</span>Searchen reviews</div>
                                                    </a>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-6 col-12">
                            <div class="breadcrum">
                                <div class="wrapper">
                                    <div class="client_img d-flex justify-content-center align-items-center">
                                        <ul>
                                            <li class="slider_img"><img alt="HostReview"
                                                    src="{{ asset('web/images/hosting.png') }}">
                                            </li>
                                            <li>
                                                <div class="cu-google">
                                                    <a href="javascript:void(0)">
                                                        <div class="cu-trust-logo">
                                                            <svg version="1.1" xmlns="http://www.w3.org/2000/svg"
                                                                xmlns:xlink="http://www.w3.org/1999/xlink" x="0px"
                                                                y="0px" viewBox="0 0 200 36.08"
                                                                style="enable-background:new 0 0 200 36.08;"
                                                                xml:space="preserve">
                                                                <style type="text/css">
                                                                    .st0_stars_rect_bg_color_901 {
                                                                        clip-path: url(#SVGID_2_starsRatingFeb21Google);
                                                                        fill: #FFAD33;
                                                                    }

                                                                    .st1_stars_rect_bg_color_901 {
                                                                        clip-path: url(#SVGID_4_starsRatingFeb21Google);
                                                                        fill: #FFAD33;
                                                                    }

                                                                    .st2_stars_rect_bg_color_901 {
                                                                        clip-path: url(#SVGID_6_starsRatingFeb21Google);
                                                                        fill: #FFAD33;
                                                                    }

                                                                    .st3_stars_rect_bg_color_901 {
                                                                        clip-path: url(#SVGID_8_starsRatingFeb21Google);
                                                                        fill: #FFAD33;
                                                                    }

                                                                    .st4_stars_rect_bg_color_901 {
                                                                        clip-path: url(#SVGID_10_starsRatingFeb21Google);
                                                                        fill: #FFAD33;
                                                                    }

                                                                    .st5_stars_rect_bg_color_901 {
                                                                        clip-path: url(#SVGID_10_starsRatingFeb21Google);
                                                                        fill: #FFAD33;
                                                                    }
                                                                </style>
                                                                <g id="Layer_1_starsRatingFeb21Google">
                                                                    <g>
                                                                        <defs>
                                                                            <polygon
                                                                                id="SVGID_1_starsRatingFeb21Google"
                                                                                points="37.47,13.77 23.86,12.89 18.72,0 13.58,12.89 0,13.77 10.42,22.64 7,36.08 18.72,28.66 30.44,36.08 27.02,22.64">
                                                                            </polygon>
                                                                        </defs>
                                                                        <clipPath id="SVGID_2_starsRatingFeb21Google">
                                                                            <use xlink:href="#SVGID_1_starsRatingFeb21Google"
                                                                                style="overflow:visible;"></use>
                                                                        </clipPath>
                                                                        <rect x="0" y="0"
                                                                            class="st0_stars_rect_bg_color_901"
                                                                            width="90%" height="36.08"></rect>
                                                                    </g>
                                                                    <g>
                                                                        <defs>
                                                                            <polygon id="SVGID_3_StarRatingFeb21Google"
                                                                                points="78.1,13.77 64.49,12.89 59.35,0 54.22,12.89 40.63,13.77 51.05,22.64 47.63,36.08 59.35,28.66 71.08,36.08 67.65,22.64">
                                                                            </polygon>
                                                                        </defs>
                                                                        <clipPath id="SVGID_4_starsRatingFeb21Google">
                                                                            <use xlink:href="#SVGID_3_StarRatingFeb21Google"
                                                                                style="overflow:visible;"></use>
                                                                        </clipPath>
                                                                        <rect x="0" y="0"
                                                                            class="st1_stars_rect_bg_color_901"
                                                                            width="90%" height="36.08"></rect>
                                                                    </g>
                                                                    <g>
                                                                        <defs>
                                                                            <polygon id="SVGID_5_StarRatingFeb21Google"
                                                                                points="118.73,13.77 105.12,12.89 99.99,0 94.85,12.89 81.27,13.77 91.69,22.64 88.26,36.08 99.99,28.66 111.71,36.08 108.28,22.64">
                                                                            </polygon>
                                                                        </defs>
                                                                        <clipPath id="SVGID_6_starsRatingFeb21Google">
                                                                            <use xlink:href="#SVGID_5_StarRatingFeb21Google"
                                                                                style="overflow:visible;"></use>
                                                                        </clipPath>
                                                                        <rect x="0" y="0"
                                                                            class="st2_stars_rect_bg_color_901"
                                                                            width="90%" height="36.08"></rect>
                                                                    </g>
                                                                    <g>
                                                                        <defs>
                                                                            <polygon id="SVGID_7_StarRatingFeb21Google"
                                                                                points="159.37,13.77 145.76,12.89 140.62,0 135.48,12.89 121.9,13.77 132.32,22.64 128.89,36.08 140.62,28.66 152.34,36.08 148.92,22.64">
                                                                            </polygon>
                                                                        </defs>
                                                                        <clipPath id="SVGID_8_starsRatingFeb21Google">
                                                                            <use xlink:href="#SVGID_7_StarRatingFeb21Google"
                                                                                style="overflow:visible;"></use>
                                                                        </clipPath>
                                                                        <rect x="0" y="0"
                                                                            class="st3_stars_rect_bg_color_901"
                                                                            width="90%" height="36.08"></rect>
                                                                    </g>
                                                                    <g>
                                                                        <defs>
                                                                            <polygon id="SVGID_9_StarRatingFeb21Google"
                                                                                points="200,13.77 186.39,12.89 181.25,0 176.11,12.89 162.53,13.77 172.95,22.64 169.53,36.08 181.25,28.66 192.97,36.08 189.55,22.64">
                                                                            </polygon>
                                                                        </defs>
                                                                        <clipPath id="SVGID_10_starsRatingFeb21Google">
                                                                            <use xlink:href="#SVGID_9_StarRatingFeb21Google"
                                                                                style="overflow:visible;"></use>
                                                                        </clipPath>
                                                                        <rect x="0" y="0"
                                                                            class="st4_stars_rect_bg_color_901"
                                                                            width="90%" height="36.08"></rect>
                                                                    </g>
                                                                </g>
                                                                <g id="Layer_1_starsRatingFeb21_copy_2Google">
                                                                    <path class="st5_stars_rect_bg_color_901"
                                                                        d="M18.72,2.7l4.21,10.56l0.23,0.59l0.63,0.04l11.14,0.72l-8.56,7.27l-0.48,0.4l0.15,0.61l2.8,11l-9.6-6.08 l-0.53-0.34l-0.53,0.34l-9.6,6.08l2.8-11l0.15-0.6l-0.47-0.4l-8.54-7.27l11.12-0.72l0.63-0.04l0.23-0.59L18.72,2.7 M18.72,0 l-5.14,12.89L0,13.77l10.42,8.87L7,36.08l11.72-7.42l11.72,7.42l-3.42-13.44l10.45-8.87l-13.61-0.88L18.72,0L18.72,0z">
                                                                    </path>
                                                                    <path class="st5_stars_rect_bg_color_901"
                                                                        d="M59.35,2.7l4.21,10.56l0.23,0.59l0.63,0.04l11.14,0.72L67,21.88l-0.48,0.4l0.15,0.61l2.8,11l-9.6-6.08 l-0.53-0.34l-0.53,0.34l-9.6,6.08l2.8-11l0.15-0.6l-0.47-0.4l-8.54-7.27l11.12-0.72l0.63-0.04l0.23-0.59L59.35,2.7 M59.35,0 l-5.14,12.89l-13.58,0.88l10.42,8.87l-3.42,13.44l11.72-7.42l11.72,7.42l-3.42-13.44l10.45-8.87l-13.61-0.88L59.35,0L59.35,0z">
                                                                    </path>
                                                                    <path class="st5_stars_rect_bg_color_901"
                                                                        d="M99.99,2.7l4.21,10.56l0.23,0.59l0.63,0.04l11.14,0.72l-8.56,7.27l-0.48,0.4l0.15,0.61l2.8,11l-9.6-6.08 l-0.53-0.34l-0.53,0.34l-9.6,6.08l2.8-11l0.15-0.6l-0.47-0.4l-8.54-7.27l11.12-0.72l0.63-0.04l0.23-0.59L99.99,2.7 M99.99,0 l-5.14,12.89l-13.58,0.88l10.42,8.87l-3.42,13.44l11.72-7.42l11.72,7.42l-3.42-13.44l10.45-8.87l-13.61-0.88L99.99,0L99.99,0z">
                                                                    </path>
                                                                    <path class="st5_stars_rect_bg_color_901"
                                                                        d="M140.62,2.7l4.21,10.56l0.23,0.59l0.63,0.04l11.14,0.72l-8.56,7.27l-0.48,0.4l0.15,0.61l2.8,11l-9.6-6.08 l-0.53-0.34l-0.53,0.34l-9.6,6.08l2.8-11l0.15-0.6l-0.47-0.4l-8.54-7.27l11.12-0.72l0.63-0.04l0.23-0.59L140.62,2.7 M140.62,0 l-5.14,12.89l-13.58,0.88l10.42,8.87l-3.42,13.44l11.72-7.42l11.72,7.42l-3.42-13.44l10.45-8.87l-13.61-0.88L140.62,0L140.62,0z">
                                                                    </path>
                                                                    <path class="st5_stars_rect_bg_color_901"
                                                                        d="M181.25,2.7l4.21,10.56l0.23,0.59l0.63,0.04l11.14,0.72l-8.56,7.27l-0.48,0.4l0.15,0.61l2.8,11l-9.6-6.08 l-0.53-0.34l-0.53,0.34l-9.6,6.08l2.8-11l0.15-0.6l-0.47-0.4l-8.54-7.27l11.12-0.72l0.63-0.04l0.23-0.59L181.25,2.7 M181.25,0 l-5.14,12.89l-13.58,0.88l10.42,8.87l-3.42,13.44l11.72-7.42l11.72,7.42l-3.42-13.44L200,13.77l-13.61-0.88L181.25,0L181.25,0z">
                                                                    </path>
                                                                </g>
                                                            </svg>
                                                        </div>
                                                        <div class="cu-rating"><span>4.5/5</span>Host Reviews</div>
                                                    </a>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- <section class="cd-cta ds-bg pb-50">
        <div class="container">
            <div class="cd-cta-wrapper bg-primary-gradient rounded-10 p-4">
                <div class="row align-items-center justify-content-between">
                    <div class="col-lg-6 order-2 order-lg-1 ">
                        <div class="cd-cta-left mt-4 mt-lg-0 text-white">
                            <h3 class="section-title title-white">Any Questions?<span></span></h3>
                            <p class="text-white">Let's chat about it; we're always willing to assist.</p>
                            <button class="talk btn-custom-primary btn-yellow">Contact Us</button>
                        </div>
                    </div>
                    <div class="col-lg-5 order-1 order-lg-2">
                        <div class="cd-cta-right">
                            <img class="img-fluid text-center w-75" src="{{ asset('web/images/any_question.png') }}" alt="#">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section> --}}

    <section id="Technical-Specification-4" id="mainprofile">
        <div class="container">
            <h3 class="section-title text-center">Why choose VNET as your <span> hosting Partner ?</span></h3>
            <div>
                <div class="grid-x small-up-1 medium-up-2 large-up-2 grid-padding-x grid-padding-y" id="features">
                    <div class="cell mt-25">
                        <div class="left-section-icon hide-for-small-only">
                            <div class="icon-wrapper">
                                <i class="mi-ic_fluent_emoji_sparkle_16_regular"></i>
                            </div>
                        </div>
                        <div class="right-home-advantages">
                            <h3 class="alt-font font20 primary-text text-left font-weight-500">
                                NGet a Personal Refer & Earn Manager</h3>
                            <hr>
                            <div class="dark-gray-text font15  text-justify">A referral manager dedicated to you that
                                answers all your queries.</div>
                        </div>
                    </div>
                    <div class="cell mt-25">
                        <div class="left-section-icon hide-for-small-only">
                            <div class="icon-wrapper">
                                <i class="mi-ic_fluent_chat_bubbles_question_20_filled"></i>
                            </div>
                        </div>
                        <div class="right-home-advantages">
                            <h3 class="alt-font font20 primary-text text-left font-weight-500">
                                24x7 Support for all your Needs</h3>
                            <hr>
                            <div class="dark-gray-text font15  text-justify">BWherever you are or whenever you need,
                                get in touch and resolve your issues.</div>
                        </div>
                    </div>
                    <div class="cell mt-25">
                        <div class="left-section-icon hide-for-small-only">
                            <div class="icon-wrapper">
                                <i class="mi-coin"></i>
                            </div>
                        </div>
                        <div class="right-home-advantages">
                            <h3 class="alt-font font20 primary-text text-left font-weight-500">
                                Simple to Maintain & Earn more</h3>
                            <hr>
                            <div class="dark-gray-text font15  text-justify">Get properly and professionally designed
                                ad banners, a proper and in-depth online guide, and much more to increase the rate of
                                conversions.</div>
                        </div>
                    </div>
                    <div class="cell mt-25">
                        <div class="left-section-icon hide-for-small-only">
                            <div class="icon-wrapper">
                                <i class="mi-ic_fluent_cursor_click_24_regular"></i>
                            </div>
                        </div>
                        <div class="right-home-advantages">
                            <h3 class="alt-font font20 primary-text text-left font-weight-500">
                                Maximum Conversion Rate</h3>
                            <hr>
                            <div class="dark-gray-text font15  text-justify">The quality of our service and the number
                                of options that we provide makes sure that the traffic you generate for VNET will
                                convert.</div>
                        </div>
                    </div>
                </div>
                {{-- <div class="text-center">
                    <h3 class="mt-3 text-center">Want to know More? Let's See </h3><br>

                    <button class="btn-custom-primary btn-yellow mb-5" data-href='https://vnetindia.com/why-vnet'><i class="mi-ic_fluent_glance_20_filled"></i> Why Choose VNET </button>
                    <button class="btn-custom-primary btn-yellow mb-5" data-href='https://vnetindia.com/partners'><i class="mi-ic_fluent_glance_20_filled"></i> VNET Partners </button>
                </div> --}}
            </div>
        </div>
    </section>

    <section class="hm9-feedback bg-white ptb-120 overflow-hidden" id="reviewList" data-aos="fade-left">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-8">
                    <div class="text-center">
                        <h3 class="section-title">What Do Our Customers Say?</h3>
                    </div>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="row client_slider ml-20">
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
                                    <img src="{{ asset('web/images/global.jpg') }}" alt="not found"
                                        class="img-fluid rounded-circle clients_img">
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
                                    <h6>Lalita Chahal</h6>
                                    <small>Global Agro Group</small>
                                    <ul class="rating-info">
                                        <li>
                                            <img src="{{ asset('web/home/images/star.png') }}" alt="#">
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <p class="p-8 mb-3 mt-20">Best hosting provider and valuable customer support. Actively
                                response with on-time solutions. </p>
                        </div>
                    </div>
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
                                    <img src="{{ asset('web/images/mask.png') }}" alt="not found"
                                        class="img-fluid rounded-circle clients_img">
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
                                    <h6>Bhagwat Patil</h6>
                                    <small>Mask Group</small>
                                    <ul class="rating-info">
                                        <li>
                                            <img src="{{ asset('web/home/images/star.png') }}" alt="#">
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <p class="p-8 mb-3 mt-20">we are getting services from last 10 years , excellent really
                                appreciate. Thanks</p>
                        </div>
                    </div>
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
                                    <img src="{{ asset('web/images/spl.png') }}" alt="not found"
                                        class="img-fluid rounded-circle clients_img">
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
                                    <h6>Sarvap Solution</h6>
                                    <small>SPL Group</small>
                                    <ul class="rating-info">
                                        <li>
                                            <img src="{{ asset('web/home/images/star.png') }}" alt="#">
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <p class="p-8 mb-3 mt-20">Vnet india serves the purpose very well. The tech support team is
                                very prompt. Good Service</p>
                        </div>
                    </div>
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
                                    <img src="{{ asset('web/images/spa.jpg') }}" alt="not found"
                                        class="img-fluid rounded-circle clients_img">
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
                                    <h6>Pondy Spa &amp; Massage</h6>
                                    <small>Pondy Massage(Spa)</small>
                                    <ul class="rating-info">
                                        <li>
                                            <img src="{{ asset('web/home/images/star.png') }}" alt="#">
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <p class="p-8 mb-3 mt-20">My website running 100% uptime. I'm put my 5star rating for best
                                service *VNET INDIA* TEAM.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="ptb-120 faq_bg" data-aos="fade-right">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-7">
                    <div class="text-center">
                        <h3 class="section-title">FAQ'S</h3>
                    </div>
                </div>
            </div>
            <div class="hm10-faq-tab">
                <ul class="mt-4 d-none nav nav-tabs border-0 hm10-tab-control gap-4 justify-content-center"
                    role="tablist">
                    <li>
                        <a href="#tab_1" data-bs-toggle="tab" class="text-center bg-white rounded active"
                            aria-selected="false" tabindex="-1" role="tab">
                            <i class="mi-coin" style="font-size: 25px;"></i>
                            <h6 class="mb-0 mt-3 text_color">Affiliate</h6>
                        </a>
                    </li>
                    <li>
                        <a href="#tab_2" data-bs-toggle="tab" class="text-center bg-white rounded"
                            aria-selected="false" tabindex="-1" role="tab">
                            <i class="mi-coin" style="font-size: 25px;"></i>
                            <h6 class="mb-0 mt-3 text_color">Reseller</h6>
                        </a>
                    </li>
                    <li>
                        <a href="#tab_3" data-bs-toggle="tab" class="text-center bg-white rounded"
                            aria-selected="false" tabindex="-1" role="tab">
                            <i class="mi-coin" style="font-size: 25px;"></i>
                            <h6 class="mb-0 mt-3 text_color">Refer n Earn</h6>
                        </a>
                    </li>
                </ul>
                <div class="tab-content">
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
                                    <div class="accordion-item pt-0">
                                        <div class="accordion-header">
                                            <a href="#1" data-bs-toggle="collapse" class="collapsed"
                                                role="button">What is Affiliate Referral Program?</a>
                                        </div>
                                        <div class="accordion-collapse collapse" id="1"
                                            data-bs-parent="#accordion_1">
                                            <div class="accordion-body">
                                                <p class="mb-0">In a affiliate referral program, a company gives
                                                    rewards or pays commissions to the referrer for each visitor or
                                                    customer brought by the marketing efforts of the referrals.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="accordion-item pt-0">
                                        <div class="accordion-header">
                                            <a href="#2" data-bs-toggle="collapse" class="collapsed"
                                                role="button">How does VNET's Affiliate Marketing Program Work?</a>
                                        </div>
                                        <div class="accordion-collapse collapse" id="2"
                                            data-bs-parent="#accordion_1">
                                            <div class="accordion-body">
                                                <p class="mb-0">Once you join VNET affiliate marketing program, you
                                                    immediately earn a bonus that is added into your referral account.
                                                    You can choose the banners or text link ad as per your requirement
                                                    and add them on your website/blog. When a visitor clicks on the
                                                    banner/text link ad, it will redirect the visitor to our company
                                                    website and whenever the visitor orders our hosting service through
                                                    the link the referrer is rewarded or paid a commission for the same.
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="accordion-item pt-0">
                                        <div class="accordion-header">
                                            <a href="#3" data-bs-toggle="collapse" class="collapsed"
                                                role="button">Do I need to pay to join the referral program?</a>
                                        </div>
                                        <div class="accordion-collapse collapse" id="3"
                                            data-bs-parent="#accordion_1">
                                            <div class="accordion-body">
                                                <p class="mb-0">As our company cares for its referrals and wants them
                                                    to earn extra money, there is no registration fee assigned to join
                                                    our program. We offer completely free web hosting affiliate program.
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="accordion-item pt-0">
                                        <div class="accordion-header">
                                            <a href="#4" data-bs-toggle="collapse" class="collapsed"
                                                role="button">What is your commission structure?</a>
                                        </div>
                                        <div class="accordion-collapse collapse" id="4"
                                            data-bs-parent="#accordion_1">
                                            <div class="accordion-body">
                                                <p class="mb-0">There are over 70+ hosting plans to choose from, with
                                                    commissions ranging from ₹1000 to ₹5000 per referral.</p>
                                            </div>
                                        </div>
                                    </div>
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
                                    <div class="accordion-item pt-0">
                                        <div class="accordion-header">
                                            <a href="#5" data-bs-toggle="collapse" class="collapsed"
                                                role="button">Build &amp; Launch Your Website</a>
                                        </div>
                                        <div class="accordion-collapse collapse" id="5"
                                            data-bs-parent="#accordion_1">
                                            <div class="accordion-body">
                                                <p class="mb-0">Setup your website and get the instant account from
                                                    us to launch your website immediately.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="accordion-item pt-0">
                                        <div class="accordion-header">
                                            <a href="#6" data-bs-toggle="collapse" class="collapsed"
                                                role="button">Build &amp; Launch Your Website</a>
                                        </div>
                                        <div class="accordion-collapse collapse" id="6"
                                            data-bs-parent="#accordion_1">
                                            <div class="accordion-body">
                                                <p class="mb-0">Setup your website and get the instant account from
                                                    us to launch your website immediately.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="accordion-item pt-0">
                                        <div class="accordion-header">
                                            <a href="#7" data-bs-toggle="collapse" class="collapsed"
                                                role="button">Build &amp; Launch Your Website</a>
                                        </div>
                                        <div class="accordion-collapse collapse" id="7"
                                            data-bs-parent="#accordion_1">
                                            <div class="accordion-body">
                                                <p class="mb-0">Setup your website and get the instant account from
                                                    us to launch your website immediately.</p>
                                            </div>
                                        </div>
                                    </div>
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
                                    <div class="accordion-item pt-0">
                                        <div class="accordion-header">
                                            <a href="#8" data-bs-toggle="collapse" class="collapsed"
                                                role="button">Build &amp; Launch Your Website</a>
                                        </div>
                                        <div class="accordion-collapse collapse" id="8"
                                            data-bs-parent="#accordion_1">
                                            <div class="accordion-body">
                                                <p class="mb-0">Setup your website and get the instant account from
                                                    us to launch your website immediately.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="accordion-item pt-0">
                                        <div class="accordion-header">
                                            <a href="#9" data-bs-toggle="collapse" class="collapsed"
                                                role="button">Build &amp; Launch Your Website</a>
                                        </div>
                                        <div class="accordion-collapse collapse" id="9"
                                            data-bs-parent="#accordion_1">
                                            <div class="accordion-body">
                                                <p class="mb-0">Setup your website and get the instant account from
                                                    us to launch your website immediately.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="accordion-item pt-0">
                                        <div class="accordion-header">
                                            <a href="#10" data-bs-toggle="collapse" class="collapsed"
                                                role="button">Build &amp; Launch Your Website</a>
                                        </div>
                                        <div class="accordion-collapse collapse" id="10"
                                            data-bs-parent="#accordion_1">
                                            <div class="accordion-body">
                                                <p class="mb-0">Setup your website and get the instant account from
                                                    us to launch your website immediately.</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

</page>


<!-- main body Ends start -->
<!-- changeable -->
@include('web.vnet.footer')
@include('web.vnet.vnet-script')
@include('web.custom.custom-script')
<!-- changeable ends -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.matchHeight/0.7.2/jquery.matchHeight-min.js"></script>

<script>
    $('#faq_toggle_section').hide();
    $('#faq_toggle_button').click(function() {
        $('#faq_toggle_section').slideToggle();
    });

    $(document).ready(function() {
        $('.match-height-item').matchHeight();
    });
</script>
