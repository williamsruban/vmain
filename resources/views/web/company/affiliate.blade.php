<x-page-open title=" AFFILIATE | VNETINDIA  " description="" image="" url="https://vnetindia.com/" />
<!-- changeable -->
@include('web.custom.custom-link')

<!-- changeable -->
@include('web.vnet.vnet-links')
@include('web.vnet.navbar')
<style>
    .os-slider .cu-rating {
        color: #000 !important;
    }
    .wantfree{
        padding: 40px 0 !important;
    }
    /* #Technical-Specification-4 .btn-custom-primary.btn-yellow:hover{
        background-color: #03234d !important;
        color: #ffffff !important;
    } */
    .single_feature_item_2 {
        margin: 15px 30px 50px 0;
    }
    .icon_color{
        margin-right: 10px;
        color: #FFAD33;
        font-weight: 900;
    }
    .our_box .tecnical_ul_ml li span
    {
        margin-left: 80px;
    }
    .technical_specifications table{
        width:50%;
    }
    .cr_head {
        background: #fff;
        box-shadow: 0 3px 6px #00000029;
        color: #03234d;
        justify-content: center;
        border:  1px solid #fff;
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
   .feature_area_2 .slick-prev:before, .slick-next:before {
        color: #ffad03;
    }
    p {
        font-size: 15px;
    }
    @media (max-width: 991px) {
        .technical_specifications table{
            width:100%;
        }
    }
    @media (max-width: 767px) {
        .whyarewe {
            display: block;
        }
        #Technical-Specification-4 .icon-wrapper{
            margin: 0;
        }
    }
    @media (max-width: 348px) {
        .hm9-feedback-single{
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
                    <p>Lets Do It Together!</p>
                    <h3 class="section-title" >Team Up With India's No.1 Web Hosting Company</h3>
                    <p>
                        And Earn upto ₹ 50000/- Monthly
                    </p>
                    <a href="{{ url('/client/plancomparison') }}?submenu_slug=1-website-hosting" target="_blank" class="talk btn-custom-primary btn-yellow"><i class="mi-ic_fluent_glance_20_filled"></i> Get Started</a>
                </div>
                <div class="col-lg-6">
                        <img  src='{{ asset('web/images/webhosting_team.png') }}' style="filter:hue-rotate(360deg);" alt="#">
                </div>
            </div>
        </div>
    </div> 

    <section id="Benefits-linux-reseller">
        <div class="container">
            <div class="row ml-0">
                <div class="col-xl-12 text-center mb-4">
                    <div class="service-title">
                        <h3 class="section-title" data-aos="fade-up"> Make Money Online by Joining our Web Hosting <span> Affiliate Program </span></h3>
                        <p data-aos="fade-left">Signing up takes only a few minutes and is completely free. Know more about how to make money online effortlessly.</p>
                    </div>
                </div>
            </div>
            <div class="row ml-0">
                <div class="col-lg-4 col-md-6 text-center mb-3">
                    <div class="service-wrap shadow match-height-item">
                        <div class="service-icon">
                            <i class="mi-user-plus"></i>
                        </div>
                        <h4>Sign Up</h4>
                        <p>Sign-up within a minute and get access to your personal VNET referral program account.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 text-center mb-3">
                    <div class="service-wrap shadow match-height-item">
                        <div class="service-icon">
                            <i class="mi-ic_fluent_megaphone_loud_24_filled"></i>
                        </div>
                        <h4>Promote Us</h4>
                        <p>Share VNET's referral links or banners using your blogs, website or social media channels.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 text-center mb-3">
                    <div class="service-wrap shadow match-height-item">
                        <div class="service-icon">
                            <i class="mi-coin"></i>
                        </div>
                        <h4>Start Earning</h4>
                        <p>Start earning commissions on each sale you make.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>


{{-- <section >

    <center>
        <h3 class="section-title"> <span></span></h3>
        <p class='col-lg-8'></p></center>
    
    
    <center><div class="col-lg-8 row tbx" style="line-height:44px;"><br>
        <div class="col-lg-6"><B>Signups Per Month</B></div>
        <div class="col-lg-6"><b>Commission Per Signup</b></div>
        <hr>
        
        <div class="col-lg-6">1-5</div>
        <div class="col-lg-6">₹ 1000</div>
        <hr>
        
        <div class="col-lg-6">6-10</div>
        <div class="col-lg-6">₹ 1500</div>
        <hr>
        
        <div class="col-lg-6">11-15</div>
        <div class="col-lg-6">₹ 2000</div>
        <hr>
        
        <div class="col-lg-6">16-20</div>
        <div class="col-lg-6">₹ 2500</div>
        <hr>
        
        <div class="col-lg-6">21+</div>
        <div class="col-lg-6">₹ 5000</div>
    <hr></div><br>
    <p>There are over 70+ hosting plans to choose from, with commissions ranging from ₹1000 to ₹5000 on each referral. Get 24x7 assistance for any of your queries or doubts. We've got your back! So what are you waiting for? Refer now & start making tons of profits!</p>
    </center>
</section> --}}
    <section id="data-security" class="why-choose-cloudy">
        <div class="container">
            <div class="data-security">
                <div class="text-center">
                    <h3 class="section-title " data-aos="fade-up"> Earn Money Online with These Perks from <span> VNET</span></h3>
                    <p data-aos="fade-left">For you, as our partner, we have the best options to look out for. Let us show you the best way to earn money online with our highest paying affiliate program.</p>
                </div>
                <div class="row boxes">
                    <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6 col-12">
                        <div class="box-a box-a_i match-height-item" style="">
                            <img src='{{ asset('web/images/free_register.png') }}' class='img-fluid' style='transform:scale(0.9)'>
                            <h3>Free Registrations</h3>
                            <p>Anyone can register and start earning with our 100% free refer & earn program, which has no registration fees or hidden charges.</p>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6 col-12">
                        <div class="box-a box-a_i match-height-item" style="">
                            <img src='{{ asset('web/images/bonus.png') }}' class='img-fluid' style='transform:scale(0.9)'>
                            <h3>Immediate Sign-up bonus</h3>
                            <p>When you register for our web hosting affiliate program, you will receive an immediate signup bonus of ₹1000.</p>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6 col-12">
                        <div class="box-a box-a_i match-height-item" style="">
                            <img src='{{ asset('web/images/commission.png') }}' class='img-fluid' style='transform:scale(0.9)'>
                            <h3>Best in class Commition</h3>
                            <p>With commissions ranging from ₹1000 to ₹5000 per referral, get a fixed commission with every sale made and multiply your earnings.</p>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6 col-12">
                        <div class="box-a box-a_i match-height-item" style="">
                            <img src='{{ asset('web/images/conservation.png') }}' class='img-fluid' style='transform:scale(0.9)'>
                            <h3>24x7 Conversion Support</h3>
                            <p>You only need to identify potential customers; our affiliate team will assist you with the conversion process, and you will receive your full commission once the sale is completed.</p>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6 col-12">
                        <div class="box-a box-a_i match-height-item" style="">
                            <img src='{{ asset('web/images/payout.png') }}' class='img-fluid' style='transform:scale(0.9)'>
                            <h3>Easy Payout</h3>
                            <p>Get your Money in your bank account every time when your balance reaches ₹2000</p>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6 col-12">
                        <div class="box-a box-a_i match-height-item" style="">
                            <img src='{{ asset('web/images/sales.png') }}' class='img-fluid' style='transform:scale(0.9)'>
                            <h3>Sales Booming Banners</h3>
                            <p>Attractive banners to boost conversion rates, with creatives customized to your needs.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="os-slider" id="os-slider-vps">
        <div class="os-div">
            <div class="container">
                <div class="row justify-content-center text-center">
                    <h3 class="section-title">What Our Clients Say <span> About Us</span></h3>
                    <p>roudly Hosting Over 70,000 Websites Since 2010. Serving 1400+ Clients PAN India.</p>
                    <div class="row dedicated_os_slider">
                        <div class="col-md-6 col-lg-6 col-12">
                            <div class="breadcrum">
                                <div class="wrapper">
                                    <div class="client_img d-flex justify-content-center align-items-center">
                                        <ul>
                                            <li class="slider_img"><img alt="Google" src="{{ asset('web/images/google.png') }}">
                                            </li>
                                            <li>
                                                <div class="cu-google">
                                                    <a href="#">
                                                    <div class="cu-trust-logo">
                                                        <svg version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 200 36.08" style="enable-background:new 0 0 200 36.08;" xml:space="preserve">
                                                            <style type="text/css">
                                                                .st0_stars_rect_bg_color_901{clip-path:url(#SVGID_2_starsRatingFeb21Google);fill:#FFAD33;}
                                                                .st1_stars_rect_bg_color_901{clip-path:url(#SVGID_4_starsRatingFeb21Google);fill:#FFAD33;}
                                                                .st2_stars_rect_bg_color_901{clip-path:url(#SVGID_6_starsRatingFeb21Google);fill:#FFAD33;}
                                                                .st3_stars_rect_bg_color_901{clip-path:url(#SVGID_8_starsRatingFeb21Google);fill:#FFAD33;}
                                                                .st4_stars_rect_bg_color_901{clip-path:url(#SVGID_10_starsRatingFeb21Google);fill:#FFAD33;}
                                                                .st5_stars_rect_bg_color_901{clip-path:url(#SVGID_10_starsRatingFeb21Google);fill:#FFAD33;}
                                                            </style>
                                                            <g id="Layer_1_starsRatingFeb21Google">
                                                                <g>
                                                                    <defs>
                                                                        <polygon id="SVGID_1_starsRatingFeb21Google" points="37.47,13.77 23.86,12.89 18.72,0 13.58,12.89 0,13.77 10.42,22.64 7,36.08 18.72,28.66 30.44,36.08 27.02,22.64"></polygon>
                                                                    </defs>
                                                                    <clipPath id="SVGID_2_starsRatingFeb21Google">
                                                                        <use xlink:href="#SVGID_1_starsRatingFeb21Google" style="overflow:visible;"></use>
                                                                    </clipPath>
                                                                    <rect x="0" y="0" class="st0_stars_rect_bg_color_901" width="90%" height="36.08"></rect>
                                                                </g>
                                                                <g>
                                                                    <defs>
                                                                        <polygon id="SVGID_3_StarRatingFeb21Google" points="78.1,13.77 64.49,12.89 59.35,0 54.22,12.89 40.63,13.77 51.05,22.64 47.63,36.08 59.35,28.66 71.08,36.08 67.65,22.64"></polygon>
                                                                    </defs>
                                                                    <clipPath id="SVGID_4_starsRatingFeb21Google">
                                                                        <use xlink:href="#SVGID_3_StarRatingFeb21Google" style="overflow:visible;"></use>
                                                                    </clipPath>
                                                                    <rect x="0" y="0" class="st1_stars_rect_bg_color_901" width="90%" height="36.08"></rect>
                                                                </g>
                                                                <g>
                                                                    <defs>
                                                                        <polygon id="SVGID_5_StarRatingFeb21Google" points="118.73,13.77 105.12,12.89 99.99,0 94.85,12.89 81.27,13.77 91.69,22.64 88.26,36.08 99.99,28.66 111.71,36.08 108.28,22.64"></polygon>
                                                                    </defs>
                                                                    <clipPath id="SVGID_6_starsRatingFeb21Google">
                                                                        <use xlink:href="#SVGID_5_StarRatingFeb21Google" style="overflow:visible;"></use>
                                                                    </clipPath>
                                                                    <rect x="0" y="0" class="st2_stars_rect_bg_color_901" width="90%" height="36.08"></rect>
                                                                </g>
                                                                <g>
                                                                    <defs>
                                                                        <polygon id="SVGID_7_StarRatingFeb21Google" points="159.37,13.77 145.76,12.89 140.62,0 135.48,12.89 121.9,13.77 132.32,22.64 128.89,36.08 140.62,28.66 152.34,36.08 148.92,22.64"></polygon>
                                                                    </defs>
                                                                    <clipPath id="SVGID_8_starsRatingFeb21Google">
                                                                        <use xlink:href="#SVGID_7_StarRatingFeb21Google" style="overflow:visible;"></use>
                                                                    </clipPath>
                                                                    <rect x="0" y="0" class="st3_stars_rect_bg_color_901" width="90%" height="36.08"></rect>
                                                                </g>
                                                                <g>
                                                                    <defs>
                                                                        <polygon id="SVGID_9_StarRatingFeb21Google" points="200,13.77 186.39,12.89 181.25,0 176.11,12.89 162.53,13.77 172.95,22.64 169.53,36.08 181.25,28.66 192.97,36.08 189.55,22.64"></polygon>
                                                                    </defs>
                                                                    <clipPath id="SVGID_10_starsRatingFeb21Google">
                                                                        <use xlink:href="#SVGID_9_StarRatingFeb21Google" style="overflow:visible;"></use>
                                                                    </clipPath>
                                                                    <rect x="0" y="0" class="st4_stars_rect_bg_color_901" width="90%" height="36.08"></rect>
                                                                </g>
                                                            </g>
                                                            <g id="Layer_1_starsRatingFeb21_copy_2Google">
                                                                <path class="st5_stars_rect_bg_color_901" d="M18.72,2.7l4.21,10.56l0.23,0.59l0.63,0.04l11.14,0.72l-8.56,7.27l-0.48,0.4l0.15,0.61l2.8,11l-9.6-6.08 l-0.53-0.34l-0.53,0.34l-9.6,6.08l2.8-11l0.15-0.6l-0.47-0.4l-8.54-7.27l11.12-0.72l0.63-0.04l0.23-0.59L18.72,2.7 M18.72,0 l-5.14,12.89L0,13.77l10.42,8.87L7,36.08l11.72-7.42l11.72,7.42l-3.42-13.44l10.45-8.87l-13.61-0.88L18.72,0L18.72,0z"></path>
                                                                <path class="st5_stars_rect_bg_color_901" d="M59.35,2.7l4.21,10.56l0.23,0.59l0.63,0.04l11.14,0.72L67,21.88l-0.48,0.4l0.15,0.61l2.8,11l-9.6-6.08 l-0.53-0.34l-0.53,0.34l-9.6,6.08l2.8-11l0.15-0.6l-0.47-0.4l-8.54-7.27l11.12-0.72l0.63-0.04l0.23-0.59L59.35,2.7 M59.35,0 l-5.14,12.89l-13.58,0.88l10.42,8.87l-3.42,13.44l11.72-7.42l11.72,7.42l-3.42-13.44l10.45-8.87l-13.61-0.88L59.35,0L59.35,0z"></path>
                                                                <path class="st5_stars_rect_bg_color_901" d="M99.99,2.7l4.21,10.56l0.23,0.59l0.63,0.04l11.14,0.72l-8.56,7.27l-0.48,0.4l0.15,0.61l2.8,11l-9.6-6.08 l-0.53-0.34l-0.53,0.34l-9.6,6.08l2.8-11l0.15-0.6l-0.47-0.4l-8.54-7.27l11.12-0.72l0.63-0.04l0.23-0.59L99.99,2.7 M99.99,0 l-5.14,12.89l-13.58,0.88l10.42,8.87l-3.42,13.44l11.72-7.42l11.72,7.42l-3.42-13.44l10.45-8.87l-13.61-0.88L99.99,0L99.99,0z"></path>
                                                                <path class="st5_stars_rect_bg_color_901" d="M140.62,2.7l4.21,10.56l0.23,0.59l0.63,0.04l11.14,0.72l-8.56,7.27l-0.48,0.4l0.15,0.61l2.8,11l-9.6-6.08 l-0.53-0.34l-0.53,0.34l-9.6,6.08l2.8-11l0.15-0.6l-0.47-0.4l-8.54-7.27l11.12-0.72l0.63-0.04l0.23-0.59L140.62,2.7 M140.62,0 l-5.14,12.89l-13.58,0.88l10.42,8.87l-3.42,13.44l11.72-7.42l11.72,7.42l-3.42-13.44l10.45-8.87l-13.61-0.88L140.62,0L140.62,0z"></path>
                                                                <path class="st5_stars_rect_bg_color_901" d="M181.25,2.7l4.21,10.56l0.23,0.59l0.63,0.04l11.14,0.72l-8.56,7.27l-0.48,0.4l0.15,0.61l2.8,11l-9.6-6.08 l-0.53-0.34l-0.53,0.34l-9.6,6.08l2.8-11l0.15-0.6l-0.47-0.4l-8.54-7.27l11.12-0.72l0.63-0.04l0.23-0.59L181.25,2.7 M181.25,0 l-5.14,12.89l-13.58,0.88l10.42,8.87l-3.42,13.44l11.72-7.42l11.72,7.42l-3.42-13.44L200,13.77l-13.61-0.88L181.25,0L181.25,0z"></path>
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
                                            <li class="slider_img"><img alt="Host Advice" src="{{ asset('web/images/hostadvice.jpg') }}">
                                            </li>
                                            <li>
                                                <div class="cu-google">
                                                    <a href="#">
                                                    <div class="cu-trust-logo">
                                                        <svg version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 200 36.08" style="enable-background:new 0 0 200 36.08;" xml:space="preserve">
                                                            <style type="text/css">
                                                                .st0_stars_rect_bg_color_901{clip-path:url(#SVGID_2_starsRatingFeb21Google);fill:#FFAD33;}
                                                                .st1_stars_rect_bg_color_901{clip-path:url(#SVGID_4_starsRatingFeb21Google);fill:#FFAD33;}
                                                                .st2_stars_rect_bg_color_901{clip-path:url(#SVGID_6_starsRatingFeb21Google);fill:#FFAD33;}
                                                                .st3_stars_rect_bg_color_901{clip-path:url(#SVGID_8_starsRatingFeb21Google);fill:#FFAD33;}
                                                                .st4_stars_rect_bg_color_901{clip-path:url(#SVGID_10_starsRatingFeb21Google);fill:#FFAD33;}
                                                                .st5_stars_rect_bg_color_901{clip-path:url(#SVGID_10_starsRatingFeb21Google);fill:#FFAD33;}
                                                            </style>
                                                            <g id="Layer_1_starsRatingFeb21Google">
                                                                <g>
                                                                    <defs>
                                                                        <polygon id="SVGID_1_starsRatingFeb21Google" points="37.47,13.77 23.86,12.89 18.72,0 13.58,12.89 0,13.77 10.42,22.64 7,36.08 18.72,28.66 30.44,36.08 27.02,22.64"></polygon>
                                                                    </defs>
                                                                    <clipPath id="SVGID_2_starsRatingFeb21Google">
                                                                        <use xlink:href="#SVGID_1_starsRatingFeb21Google" style="overflow:visible;"></use>
                                                                    </clipPath>
                                                                    <rect x="0" y="0" class="st0_stars_rect_bg_color_901" width="90%" height="36.08"></rect>
                                                                </g>
                                                                <g>
                                                                    <defs>
                                                                        <polygon id="SVGID_3_StarRatingFeb21Google" points="78.1,13.77 64.49,12.89 59.35,0 54.22,12.89 40.63,13.77 51.05,22.64 47.63,36.08 59.35,28.66 71.08,36.08 67.65,22.64"></polygon>
                                                                    </defs>
                                                                    <clipPath id="SVGID_4_starsRatingFeb21Google">
                                                                        <use xlink:href="#SVGID_3_StarRatingFeb21Google" style="overflow:visible;"></use>
                                                                    </clipPath>
                                                                    <rect x="0" y="0" class="st1_stars_rect_bg_color_901" width="90%" height="36.08"></rect>
                                                                </g>
                                                                <g>
                                                                    <defs>
                                                                        <polygon id="SVGID_5_StarRatingFeb21Google" points="118.73,13.77 105.12,12.89 99.99,0 94.85,12.89 81.27,13.77 91.69,22.64 88.26,36.08 99.99,28.66 111.71,36.08 108.28,22.64"></polygon>
                                                                    </defs>
                                                                    <clipPath id="SVGID_6_starsRatingFeb21Google">
                                                                        <use xlink:href="#SVGID_5_StarRatingFeb21Google" style="overflow:visible;"></use>
                                                                    </clipPath>
                                                                    <rect x="0" y="0" class="st2_stars_rect_bg_color_901" width="90%" height="36.08"></rect>
                                                                </g>
                                                                <g>
                                                                    <defs>
                                                                        <polygon id="SVGID_7_StarRatingFeb21Google" points="159.37,13.77 145.76,12.89 140.62,0 135.48,12.89 121.9,13.77 132.32,22.64 128.89,36.08 140.62,28.66 152.34,36.08 148.92,22.64"></polygon>
                                                                    </defs>
                                                                    <clipPath id="SVGID_8_starsRatingFeb21Google">
                                                                        <use xlink:href="#SVGID_7_StarRatingFeb21Google" style="overflow:visible;"></use>
                                                                    </clipPath>
                                                                    <rect x="0" y="0" class="st3_stars_rect_bg_color_901" width="90%" height="36.08"></rect>
                                                                </g>
                                                                <g>
                                                                    <defs>
                                                                        <polygon id="SVGID_9_StarRatingFeb21Google" points="200,13.77 186.39,12.89 181.25,0 176.11,12.89 162.53,13.77 172.95,22.64 169.53,36.08 181.25,28.66 192.97,36.08 189.55,22.64"></polygon>
                                                                    </defs>
                                                                    <clipPath id="SVGID_10_starsRatingFeb21Google">
                                                                        <use xlink:href="#SVGID_9_StarRatingFeb21Google" style="overflow:visible;"></use>
                                                                    </clipPath>
                                                                    <rect x="0" y="0" class="st4_stars_rect_bg_color_901" width="90%" height="36.08"></rect>
                                                                </g>
                                                            </g>
                                                            <g id="Layer_1_starsRatingFeb21_copy_2Google">
                                                                <path class="st5_stars_rect_bg_color_901" d="M18.72,2.7l4.21,10.56l0.23,0.59l0.63,0.04l11.14,0.72l-8.56,7.27l-0.48,0.4l0.15,0.61l2.8,11l-9.6-6.08 l-0.53-0.34l-0.53,0.34l-9.6,6.08l2.8-11l0.15-0.6l-0.47-0.4l-8.54-7.27l11.12-0.72l0.63-0.04l0.23-0.59L18.72,2.7 M18.72,0 l-5.14,12.89L0,13.77l10.42,8.87L7,36.08l11.72-7.42l11.72,7.42l-3.42-13.44l10.45-8.87l-13.61-0.88L18.72,0L18.72,0z"></path>
                                                                <path class="st5_stars_rect_bg_color_901" d="M59.35,2.7l4.21,10.56l0.23,0.59l0.63,0.04l11.14,0.72L67,21.88l-0.48,0.4l0.15,0.61l2.8,11l-9.6-6.08 l-0.53-0.34l-0.53,0.34l-9.6,6.08l2.8-11l0.15-0.6l-0.47-0.4l-8.54-7.27l11.12-0.72l0.63-0.04l0.23-0.59L59.35,2.7 M59.35,0 l-5.14,12.89l-13.58,0.88l10.42,8.87l-3.42,13.44l11.72-7.42l11.72,7.42l-3.42-13.44l10.45-8.87l-13.61-0.88L59.35,0L59.35,0z"></path>
                                                                <path class="st5_stars_rect_bg_color_901" d="M99.99,2.7l4.21,10.56l0.23,0.59l0.63,0.04l11.14,0.72l-8.56,7.27l-0.48,0.4l0.15,0.61l2.8,11l-9.6-6.08 l-0.53-0.34l-0.53,0.34l-9.6,6.08l2.8-11l0.15-0.6l-0.47-0.4l-8.54-7.27l11.12-0.72l0.63-0.04l0.23-0.59L99.99,2.7 M99.99,0 l-5.14,12.89l-13.58,0.88l10.42,8.87l-3.42,13.44l11.72-7.42l11.72,7.42l-3.42-13.44l10.45-8.87l-13.61-0.88L99.99,0L99.99,0z"></path>
                                                                <path class="st5_stars_rect_bg_color_901" d="M140.62,2.7l4.21,10.56l0.23,0.59l0.63,0.04l11.14,0.72l-8.56,7.27l-0.48,0.4l0.15,0.61l2.8,11l-9.6-6.08 l-0.53-0.34l-0.53,0.34l-9.6,6.08l2.8-11l0.15-0.6l-0.47-0.4l-8.54-7.27l11.12-0.72l0.63-0.04l0.23-0.59L140.62,2.7 M140.62,0 l-5.14,12.89l-13.58,0.88l10.42,8.87l-3.42,13.44l11.72-7.42l11.72,7.42l-3.42-13.44l10.45-8.87l-13.61-0.88L140.62,0L140.62,0z"></path>
                                                                <path class="st5_stars_rect_bg_color_901" d="M181.25,2.7l4.21,10.56l0.23,0.59l0.63,0.04l11.14,0.72l-8.56,7.27l-0.48,0.4l0.15,0.61l2.8,11l-9.6-6.08 l-0.53-0.34l-0.53,0.34l-9.6,6.08l2.8-11l0.15-0.6l-0.47-0.4l-8.54-7.27l11.12-0.72l0.63-0.04l0.23-0.59L181.25,2.7 M181.25,0 l-5.14,12.89l-13.58,0.88l10.42,8.87l-3.42,13.44l11.72-7.42l11.72,7.42l-3.42-13.44L200,13.77l-13.61-0.88L181.25,0L181.25,0z"></path>
                                                            </g>
                                                        </svg>
                                                    </div>
                                                    <div class="cu-rating"><span>4.5/5</span>Host Advice reviews</div>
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
                                            <li class="slider_img"><img alt="Host Search" src="{{ asset('web/images/hostsearch.png') }}">
                                            </li>
                                            <li>
                                                <div class="cu-google">
                                                    <a href="#">
                                                    <div class="cu-trust-logo">
                                                        <svg version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 200 36.08" style="enable-background:new 0 0 200 36.08;" xml:space="preserve">
                                                            <style type="text/css">
                                                                .st0_stars_rect_bg_color_901{clip-path:url(#SVGID_2_starsRatingFeb21Google);fill:#FFAD33;}
                                                                .st1_stars_rect_bg_color_901{clip-path:url(#SVGID_4_starsRatingFeb21Google);fill:#FFAD33;}
                                                                .st2_stars_rect_bg_color_901{clip-path:url(#SVGID_6_starsRatingFeb21Google);fill:#FFAD33;}
                                                                .st3_stars_rect_bg_color_901{clip-path:url(#SVGID_8_starsRatingFeb21Google);fill:#FFAD33;}
                                                                .st4_stars_rect_bg_color_901{clip-path:url(#SVGID_10_starsRatingFeb21Google);fill:#FFAD33;}
                                                                .st5_stars_rect_bg_color_901{clip-path:url(#SVGID_10_starsRatingFeb21Google);fill:#FFAD33;}
                                                            </style>
                                                            <g id="Layer_1_starsRatingFeb21Google">
                                                                <g>
                                                                    <defs>
                                                                        <polygon id="SVGID_1_starsRatingFeb21Google" points="37.47,13.77 23.86,12.89 18.72,0 13.58,12.89 0,13.77 10.42,22.64 7,36.08 18.72,28.66 30.44,36.08 27.02,22.64"></polygon>
                                                                    </defs>
                                                                    <clipPath id="SVGID_2_starsRatingFeb21Google">
                                                                        <use xlink:href="#SVGID_1_starsRatingFeb21Google" style="overflow:visible;"></use>
                                                                    </clipPath>
                                                                    <rect x="0" y="0" class="st0_stars_rect_bg_color_901" width="90%" height="36.08"></rect>
                                                                </g>
                                                                <g>
                                                                    <defs>
                                                                        <polygon id="SVGID_3_StarRatingFeb21Google" points="78.1,13.77 64.49,12.89 59.35,0 54.22,12.89 40.63,13.77 51.05,22.64 47.63,36.08 59.35,28.66 71.08,36.08 67.65,22.64"></polygon>
                                                                    </defs>
                                                                    <clipPath id="SVGID_4_starsRatingFeb21Google">
                                                                        <use xlink:href="#SVGID_3_StarRatingFeb21Google" style="overflow:visible;"></use>
                                                                    </clipPath>
                                                                    <rect x="0" y="0" class="st1_stars_rect_bg_color_901" width="90%" height="36.08"></rect>
                                                                </g>
                                                                <g>
                                                                    <defs>
                                                                        <polygon id="SVGID_5_StarRatingFeb21Google" points="118.73,13.77 105.12,12.89 99.99,0 94.85,12.89 81.27,13.77 91.69,22.64 88.26,36.08 99.99,28.66 111.71,36.08 108.28,22.64"></polygon>
                                                                    </defs>
                                                                    <clipPath id="SVGID_6_starsRatingFeb21Google">
                                                                        <use xlink:href="#SVGID_5_StarRatingFeb21Google" style="overflow:visible;"></use>
                                                                    </clipPath>
                                                                    <rect x="0" y="0" class="st2_stars_rect_bg_color_901" width="90%" height="36.08"></rect>
                                                                </g>
                                                                <g>
                                                                    <defs>
                                                                        <polygon id="SVGID_7_StarRatingFeb21Google" points="159.37,13.77 145.76,12.89 140.62,0 135.48,12.89 121.9,13.77 132.32,22.64 128.89,36.08 140.62,28.66 152.34,36.08 148.92,22.64"></polygon>
                                                                    </defs>
                                                                    <clipPath id="SVGID_8_starsRatingFeb21Google">
                                                                        <use xlink:href="#SVGID_7_StarRatingFeb21Google" style="overflow:visible;"></use>
                                                                    </clipPath>
                                                                    <rect x="0" y="0" class="st3_stars_rect_bg_color_901" width="90%" height="36.08"></rect>
                                                                </g>
                                                                <g>
                                                                    <defs>
                                                                        <polygon id="SVGID_9_StarRatingFeb21Google" points="200,13.77 186.39,12.89 181.25,0 176.11,12.89 162.53,13.77 172.95,22.64 169.53,36.08 181.25,28.66 192.97,36.08 189.55,22.64"></polygon>
                                                                    </defs>
                                                                    <clipPath id="SVGID_10_starsRatingFeb21Google">
                                                                        <use xlink:href="#SVGID_9_StarRatingFeb21Google" style="overflow:visible;"></use>
                                                                    </clipPath>
                                                                    <rect x="0" y="0" class="st4_stars_rect_bg_color_901" width="90%" height="36.08"></rect>
                                                                </g>
                                                            </g>
                                                            <g id="Layer_1_starsRatingFeb21_copy_2Google">
                                                                <path class="st5_stars_rect_bg_color_901" d="M18.72,2.7l4.21,10.56l0.23,0.59l0.63,0.04l11.14,0.72l-8.56,7.27l-0.48,0.4l0.15,0.61l2.8,11l-9.6-6.08 l-0.53-0.34l-0.53,0.34l-9.6,6.08l2.8-11l0.15-0.6l-0.47-0.4l-8.54-7.27l11.12-0.72l0.63-0.04l0.23-0.59L18.72,2.7 M18.72,0 l-5.14,12.89L0,13.77l10.42,8.87L7,36.08l11.72-7.42l11.72,7.42l-3.42-13.44l10.45-8.87l-13.61-0.88L18.72,0L18.72,0z"></path>
                                                                <path class="st5_stars_rect_bg_color_901" d="M59.35,2.7l4.21,10.56l0.23,0.59l0.63,0.04l11.14,0.72L67,21.88l-0.48,0.4l0.15,0.61l2.8,11l-9.6-6.08 l-0.53-0.34l-0.53,0.34l-9.6,6.08l2.8-11l0.15-0.6l-0.47-0.4l-8.54-7.27l11.12-0.72l0.63-0.04l0.23-0.59L59.35,2.7 M59.35,0 l-5.14,12.89l-13.58,0.88l10.42,8.87l-3.42,13.44l11.72-7.42l11.72,7.42l-3.42-13.44l10.45-8.87l-13.61-0.88L59.35,0L59.35,0z"></path>
                                                                <path class="st5_stars_rect_bg_color_901" d="M99.99,2.7l4.21,10.56l0.23,0.59l0.63,0.04l11.14,0.72l-8.56,7.27l-0.48,0.4l0.15,0.61l2.8,11l-9.6-6.08 l-0.53-0.34l-0.53,0.34l-9.6,6.08l2.8-11l0.15-0.6l-0.47-0.4l-8.54-7.27l11.12-0.72l0.63-0.04l0.23-0.59L99.99,2.7 M99.99,0 l-5.14,12.89l-13.58,0.88l10.42,8.87l-3.42,13.44l11.72-7.42l11.72,7.42l-3.42-13.44l10.45-8.87l-13.61-0.88L99.99,0L99.99,0z"></path>
                                                                <path class="st5_stars_rect_bg_color_901" d="M140.62,2.7l4.21,10.56l0.23,0.59l0.63,0.04l11.14,0.72l-8.56,7.27l-0.48,0.4l0.15,0.61l2.8,11l-9.6-6.08 l-0.53-0.34l-0.53,0.34l-9.6,6.08l2.8-11l0.15-0.6l-0.47-0.4l-8.54-7.27l11.12-0.72l0.63-0.04l0.23-0.59L140.62,2.7 M140.62,0 l-5.14,12.89l-13.58,0.88l10.42,8.87l-3.42,13.44l11.72-7.42l11.72,7.42l-3.42-13.44l10.45-8.87l-13.61-0.88L140.62,0L140.62,0z"></path>
                                                                <path class="st5_stars_rect_bg_color_901" d="M181.25,2.7l4.21,10.56l0.23,0.59l0.63,0.04l11.14,0.72l-8.56,7.27l-0.48,0.4l0.15,0.61l2.8,11l-9.6-6.08 l-0.53-0.34l-0.53,0.34l-9.6,6.08l2.8-11l0.15-0.6l-0.47-0.4l-8.54-7.27l11.12-0.72l0.63-0.04l0.23-0.59L181.25,2.7 M181.25,0 l-5.14,12.89l-13.58,0.88l10.42,8.87l-3.42,13.44l11.72-7.42l11.72,7.42l-3.42-13.44L200,13.77l-13.61-0.88L181.25,0L181.25,0z"></path>
                                                            </g>
                                                        </svg>
                                                    </div>
                                                    <div class="cu-rating"><span>4.5/5</span>Host Search reviews</div>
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
                                            <li class="slider_img"><img alt="Trust Pilot" src="{{ asset('web/images/trustpilot.png') }}">
                                            </li>
                                            <li>
                                                <div class="cu-google">
                                                    <a href="#">
                                                    <div class="cu-trust-logo">
                                                        <svg version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 200 36.08" style="enable-background:new 0 0 200 36.08;" xml:space="preserve">
                                                            <style type="text/css">
                                                                .st0_stars_rect_bg_color_901{clip-path:url(#SVGID_2_starsRatingFeb21Google);fill:#FFAD33;}
                                                                .st1_stars_rect_bg_color_901{clip-path:url(#SVGID_4_starsRatingFeb21Google);fill:#FFAD33;}
                                                                .st2_stars_rect_bg_color_901{clip-path:url(#SVGID_6_starsRatingFeb21Google);fill:#FFAD33;}
                                                                .st3_stars_rect_bg_color_901{clip-path:url(#SVGID_8_starsRatingFeb21Google);fill:#FFAD33;}
                                                                .st4_stars_rect_bg_color_901{clip-path:url(#SVGID_10_starsRatingFeb21Google);fill:#FFAD33;}
                                                                .st5_stars_rect_bg_color_901{clip-path:url(#SVGID_10_starsRatingFeb21Google);fill:#FFAD33;}
                                                            </style>
                                                            <g id="Layer_1_starsRatingFeb21Google">
                                                                <g>
                                                                    <defs>
                                                                        <polygon id="SVGID_1_starsRatingFeb21Google" points="37.47,13.77 23.86,12.89 18.72,0 13.58,12.89 0,13.77 10.42,22.64 7,36.08 18.72,28.66 30.44,36.08 27.02,22.64"></polygon>
                                                                    </defs>
                                                                    <clipPath id="SVGID_2_starsRatingFeb21Google">
                                                                        <use xlink:href="#SVGID_1_starsRatingFeb21Google" style="overflow:visible;"></use>
                                                                    </clipPath>
                                                                    <rect x="0" y="0" class="st0_stars_rect_bg_color_901" width="90%" height="36.08"></rect>
                                                                </g>
                                                                <g>
                                                                    <defs>
                                                                        <polygon id="SVGID_3_StarRatingFeb21Google" points="78.1,13.77 64.49,12.89 59.35,0 54.22,12.89 40.63,13.77 51.05,22.64 47.63,36.08 59.35,28.66 71.08,36.08 67.65,22.64"></polygon>
                                                                    </defs>
                                                                    <clipPath id="SVGID_4_starsRatingFeb21Google">
                                                                        <use xlink:href="#SVGID_3_StarRatingFeb21Google" style="overflow:visible;"></use>
                                                                    </clipPath>
                                                                    <rect x="0" y="0" class="st1_stars_rect_bg_color_901" width="90%" height="36.08"></rect>
                                                                </g>
                                                                <g>
                                                                    <defs>
                                                                        <polygon id="SVGID_5_StarRatingFeb21Google" points="118.73,13.77 105.12,12.89 99.99,0 94.85,12.89 81.27,13.77 91.69,22.64 88.26,36.08 99.99,28.66 111.71,36.08 108.28,22.64"></polygon>
                                                                    </defs>
                                                                    <clipPath id="SVGID_6_starsRatingFeb21Google">
                                                                        <use xlink:href="#SVGID_5_StarRatingFeb21Google" style="overflow:visible;"></use>
                                                                    </clipPath>
                                                                    <rect x="0" y="0" class="st2_stars_rect_bg_color_901" width="90%" height="36.08"></rect>
                                                                </g>
                                                                <g>
                                                                    <defs>
                                                                        <polygon id="SVGID_7_StarRatingFeb21Google" points="159.37,13.77 145.76,12.89 140.62,0 135.48,12.89 121.9,13.77 132.32,22.64 128.89,36.08 140.62,28.66 152.34,36.08 148.92,22.64"></polygon>
                                                                    </defs>
                                                                    <clipPath id="SVGID_8_starsRatingFeb21Google">
                                                                        <use xlink:href="#SVGID_7_StarRatingFeb21Google" style="overflow:visible;"></use>
                                                                    </clipPath>
                                                                    <rect x="0" y="0" class="st3_stars_rect_bg_color_901" width="90%" height="36.08"></rect>
                                                                </g>
                                                                <g>
                                                                    <defs>
                                                                        <polygon id="SVGID_9_StarRatingFeb21Google" points="200,13.77 186.39,12.89 181.25,0 176.11,12.89 162.53,13.77 172.95,22.64 169.53,36.08 181.25,28.66 192.97,36.08 189.55,22.64"></polygon>
                                                                    </defs>
                                                                    <clipPath id="SVGID_10_starsRatingFeb21Google">
                                                                        <use xlink:href="#SVGID_9_StarRatingFeb21Google" style="overflow:visible;"></use>
                                                                    </clipPath>
                                                                    <rect x="0" y="0" class="st4_stars_rect_bg_color_901" width="90%" height="36.08"></rect>
                                                                </g>
                                                            </g>
                                                            <g id="Layer_1_starsRatingFeb21_copy_2Google">
                                                                <path class="st5_stars_rect_bg_color_901" d="M18.72,2.7l4.21,10.56l0.23,0.59l0.63,0.04l11.14,0.72l-8.56,7.27l-0.48,0.4l0.15,0.61l2.8,11l-9.6-6.08 l-0.53-0.34l-0.53,0.34l-9.6,6.08l2.8-11l0.15-0.6l-0.47-0.4l-8.54-7.27l11.12-0.72l0.63-0.04l0.23-0.59L18.72,2.7 M18.72,0 l-5.14,12.89L0,13.77l10.42,8.87L7,36.08l11.72-7.42l11.72,7.42l-3.42-13.44l10.45-8.87l-13.61-0.88L18.72,0L18.72,0z"></path>
                                                                <path class="st5_stars_rect_bg_color_901" d="M59.35,2.7l4.21,10.56l0.23,0.59l0.63,0.04l11.14,0.72L67,21.88l-0.48,0.4l0.15,0.61l2.8,11l-9.6-6.08 l-0.53-0.34l-0.53,0.34l-9.6,6.08l2.8-11l0.15-0.6l-0.47-0.4l-8.54-7.27l11.12-0.72l0.63-0.04l0.23-0.59L59.35,2.7 M59.35,0 l-5.14,12.89l-13.58,0.88l10.42,8.87l-3.42,13.44l11.72-7.42l11.72,7.42l-3.42-13.44l10.45-8.87l-13.61-0.88L59.35,0L59.35,0z"></path>
                                                                <path class="st5_stars_rect_bg_color_901" d="M99.99,2.7l4.21,10.56l0.23,0.59l0.63,0.04l11.14,0.72l-8.56,7.27l-0.48,0.4l0.15,0.61l2.8,11l-9.6-6.08 l-0.53-0.34l-0.53,0.34l-9.6,6.08l2.8-11l0.15-0.6l-0.47-0.4l-8.54-7.27l11.12-0.72l0.63-0.04l0.23-0.59L99.99,2.7 M99.99,0 l-5.14,12.89l-13.58,0.88l10.42,8.87l-3.42,13.44l11.72-7.42l11.72,7.42l-3.42-13.44l10.45-8.87l-13.61-0.88L99.99,0L99.99,0z"></path>
                                                                <path class="st5_stars_rect_bg_color_901" d="M140.62,2.7l4.21,10.56l0.23,0.59l0.63,0.04l11.14,0.72l-8.56,7.27l-0.48,0.4l0.15,0.61l2.8,11l-9.6-6.08 l-0.53-0.34l-0.53,0.34l-9.6,6.08l2.8-11l0.15-0.6l-0.47-0.4l-8.54-7.27l11.12-0.72l0.63-0.04l0.23-0.59L140.62,2.7 M140.62,0 l-5.14,12.89l-13.58,0.88l10.42,8.87l-3.42,13.44l11.72-7.42l11.72,7.42l-3.42-13.44l10.45-8.87l-13.61-0.88L140.62,0L140.62,0z"></path>
                                                                <path class="st5_stars_rect_bg_color_901" d="M181.25,2.7l4.21,10.56l0.23,0.59l0.63,0.04l11.14,0.72l-8.56,7.27l-0.48,0.4l0.15,0.61l2.8,11l-9.6-6.08 l-0.53-0.34l-0.53,0.34l-9.6,6.08l2.8-11l0.15-0.6l-0.47-0.4l-8.54-7.27l11.12-0.72l0.63-0.04l0.23-0.59L181.25,2.7 M181.25,0 l-5.14,12.89l-13.58,0.88l10.42,8.87l-3.42,13.44l11.72-7.42l11.72,7.42l-3.42-13.44L200,13.77l-13.61-0.88L181.25,0L181.25,0z"></path>
                                                            </g>
                                                        </svg>
                                                    </div>
                                                    <div class="cu-rating"><span>4.5/5</span>Trust Pilot reviews</div>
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
                                            <li class="slider_img"><img alt="Searchen" src="{{ asset('web/images/seaechen.png') }}" >
                                            </li>
                                            <li>
                                                <div class="cu-google">
                                                    <a href="#">
                                                    <div class="cu-trust-logo">
                                                        <svg version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 200 36.08" style="enable-background:new 0 0 200 36.08;" xml:space="preserve">
                                                            <style type="text/css">
                                                                .st0_stars_rect_bg_color_901{clip-path:url(#SVGID_2_starsRatingFeb21Google);fill:#FFAD33;}
                                                                .st1_stars_rect_bg_color_901{clip-path:url(#SVGID_4_starsRatingFeb21Google);fill:#FFAD33;}
                                                                .st2_stars_rect_bg_color_901{clip-path:url(#SVGID_6_starsRatingFeb21Google);fill:#FFAD33;}
                                                                .st3_stars_rect_bg_color_901{clip-path:url(#SVGID_8_starsRatingFeb21Google);fill:#FFAD33;}
                                                                .st4_stars_rect_bg_color_901{clip-path:url(#SVGID_10_starsRatingFeb21Google);fill:#FFAD33;}
                                                                .st5_stars_rect_bg_color_901{clip-path:url(#SVGID_10_starsRatingFeb21Google);fill:#FFAD33;}
                                                            </style>
                                                            <g id="Layer_1_starsRatingFeb21Google">
                                                                <g>
                                                                    <defs>
                                                                        <polygon id="SVGID_1_starsRatingFeb21Google" points="37.47,13.77 23.86,12.89 18.72,0 13.58,12.89 0,13.77 10.42,22.64 7,36.08 18.72,28.66 30.44,36.08 27.02,22.64"></polygon>
                                                                    </defs>
                                                                    <clipPath id="SVGID_2_starsRatingFeb21Google">
                                                                        <use xlink:href="#SVGID_1_starsRatingFeb21Google" style="overflow:visible;"></use>
                                                                    </clipPath>
                                                                    <rect x="0" y="0" class="st0_stars_rect_bg_color_901" width="90%" height="36.08"></rect>
                                                                </g>
                                                                <g>
                                                                    <defs>
                                                                        <polygon id="SVGID_3_StarRatingFeb21Google" points="78.1,13.77 64.49,12.89 59.35,0 54.22,12.89 40.63,13.77 51.05,22.64 47.63,36.08 59.35,28.66 71.08,36.08 67.65,22.64"></polygon>
                                                                    </defs>
                                                                    <clipPath id="SVGID_4_starsRatingFeb21Google">
                                                                        <use xlink:href="#SVGID_3_StarRatingFeb21Google" style="overflow:visible;"></use>
                                                                    </clipPath>
                                                                    <rect x="0" y="0" class="st1_stars_rect_bg_color_901" width="90%" height="36.08"></rect>
                                                                </g>
                                                                <g>
                                                                    <defs>
                                                                        <polygon id="SVGID_5_StarRatingFeb21Google" points="118.73,13.77 105.12,12.89 99.99,0 94.85,12.89 81.27,13.77 91.69,22.64 88.26,36.08 99.99,28.66 111.71,36.08 108.28,22.64"></polygon>
                                                                    </defs>
                                                                    <clipPath id="SVGID_6_starsRatingFeb21Google">
                                                                        <use xlink:href="#SVGID_5_StarRatingFeb21Google" style="overflow:visible;"></use>
                                                                    </clipPath>
                                                                    <rect x="0" y="0" class="st2_stars_rect_bg_color_901" width="90%" height="36.08"></rect>
                                                                </g>
                                                                <g>
                                                                    <defs>
                                                                        <polygon id="SVGID_7_StarRatingFeb21Google" points="159.37,13.77 145.76,12.89 140.62,0 135.48,12.89 121.9,13.77 132.32,22.64 128.89,36.08 140.62,28.66 152.34,36.08 148.92,22.64"></polygon>
                                                                    </defs>
                                                                    <clipPath id="SVGID_8_starsRatingFeb21Google">
                                                                        <use xlink:href="#SVGID_7_StarRatingFeb21Google" style="overflow:visible;"></use>
                                                                    </clipPath>
                                                                    <rect x="0" y="0" class="st3_stars_rect_bg_color_901" width="90%" height="36.08"></rect>
                                                                </g>
                                                                <g>
                                                                    <defs>
                                                                        <polygon id="SVGID_9_StarRatingFeb21Google" points="200,13.77 186.39,12.89 181.25,0 176.11,12.89 162.53,13.77 172.95,22.64 169.53,36.08 181.25,28.66 192.97,36.08 189.55,22.64"></polygon>
                                                                    </defs>
                                                                    <clipPath id="SVGID_10_starsRatingFeb21Google">
                                                                        <use xlink:href="#SVGID_9_StarRatingFeb21Google" style="overflow:visible;"></use>
                                                                    </clipPath>
                                                                    <rect x="0" y="0" class="st4_stars_rect_bg_color_901" width="90%" height="36.08"></rect>
                                                                </g>
                                                            </g>
                                                            <g id="Layer_1_starsRatingFeb21_copy_2Google">
                                                                <path class="st5_stars_rect_bg_color_901" d="M18.72,2.7l4.21,10.56l0.23,0.59l0.63,0.04l11.14,0.72l-8.56,7.27l-0.48,0.4l0.15,0.61l2.8,11l-9.6-6.08 l-0.53-0.34l-0.53,0.34l-9.6,6.08l2.8-11l0.15-0.6l-0.47-0.4l-8.54-7.27l11.12-0.72l0.63-0.04l0.23-0.59L18.72,2.7 M18.72,0 l-5.14,12.89L0,13.77l10.42,8.87L7,36.08l11.72-7.42l11.72,7.42l-3.42-13.44l10.45-8.87l-13.61-0.88L18.72,0L18.72,0z"></path>
                                                                <path class="st5_stars_rect_bg_color_901" d="M59.35,2.7l4.21,10.56l0.23,0.59l0.63,0.04l11.14,0.72L67,21.88l-0.48,0.4l0.15,0.61l2.8,11l-9.6-6.08 l-0.53-0.34l-0.53,0.34l-9.6,6.08l2.8-11l0.15-0.6l-0.47-0.4l-8.54-7.27l11.12-0.72l0.63-0.04l0.23-0.59L59.35,2.7 M59.35,0 l-5.14,12.89l-13.58,0.88l10.42,8.87l-3.42,13.44l11.72-7.42l11.72,7.42l-3.42-13.44l10.45-8.87l-13.61-0.88L59.35,0L59.35,0z"></path>
                                                                <path class="st5_stars_rect_bg_color_901" d="M99.99,2.7l4.21,10.56l0.23,0.59l0.63,0.04l11.14,0.72l-8.56,7.27l-0.48,0.4l0.15,0.61l2.8,11l-9.6-6.08 l-0.53-0.34l-0.53,0.34l-9.6,6.08l2.8-11l0.15-0.6l-0.47-0.4l-8.54-7.27l11.12-0.72l0.63-0.04l0.23-0.59L99.99,2.7 M99.99,0 l-5.14,12.89l-13.58,0.88l10.42,8.87l-3.42,13.44l11.72-7.42l11.72,7.42l-3.42-13.44l10.45-8.87l-13.61-0.88L99.99,0L99.99,0z"></path>
                                                                <path class="st5_stars_rect_bg_color_901" d="M140.62,2.7l4.21,10.56l0.23,0.59l0.63,0.04l11.14,0.72l-8.56,7.27l-0.48,0.4l0.15,0.61l2.8,11l-9.6-6.08 l-0.53-0.34l-0.53,0.34l-9.6,6.08l2.8-11l0.15-0.6l-0.47-0.4l-8.54-7.27l11.12-0.72l0.63-0.04l0.23-0.59L140.62,2.7 M140.62,0 l-5.14,12.89l-13.58,0.88l10.42,8.87l-3.42,13.44l11.72-7.42l11.72,7.42l-3.42-13.44l10.45-8.87l-13.61-0.88L140.62,0L140.62,0z"></path>
                                                                <path class="st5_stars_rect_bg_color_901" d="M181.25,2.7l4.21,10.56l0.23,0.59l0.63,0.04l11.14,0.72l-8.56,7.27l-0.48,0.4l0.15,0.61l2.8,11l-9.6-6.08 l-0.53-0.34l-0.53,0.34l-9.6,6.08l2.8-11l0.15-0.6l-0.47-0.4l-8.54-7.27l11.12-0.72l0.63-0.04l0.23-0.59L181.25,2.7 M181.25,0 l-5.14,12.89l-13.58,0.88l10.42,8.87l-3.42,13.44l11.72-7.42l11.72,7.42l-3.42-13.44L200,13.77l-13.61-0.88L181.25,0L181.25,0z"></path>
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
                                            <li class="slider_img"><img alt="HostReview" src="{{ asset('web/images/hosting.png') }}">
                                            </li>
                                            <li>
                                                <div class="cu-google">
                                                    <a href="#">
                                                    <div class="cu-trust-logo">
                                                        <svg version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 200 36.08" style="enable-background:new 0 0 200 36.08;" xml:space="preserve">
                                                            <style type="text/css">
                                                                .st0_stars_rect_bg_color_901{clip-path:url(#SVGID_2_starsRatingFeb21Google);fill:#FFAD33;}
                                                                .st1_stars_rect_bg_color_901{clip-path:url(#SVGID_4_starsRatingFeb21Google);fill:#FFAD33;}
                                                                .st2_stars_rect_bg_color_901{clip-path:url(#SVGID_6_starsRatingFeb21Google);fill:#FFAD33;}
                                                                .st3_stars_rect_bg_color_901{clip-path:url(#SVGID_8_starsRatingFeb21Google);fill:#FFAD33;}
                                                                .st4_stars_rect_bg_color_901{clip-path:url(#SVGID_10_starsRatingFeb21Google);fill:#FFAD33;}
                                                                .st5_stars_rect_bg_color_901{clip-path:url(#SVGID_10_starsRatingFeb21Google);fill:#FFAD33;}
                                                            </style>
                                                            <g id="Layer_1_starsRatingFeb21Google">
                                                                <g>
                                                                    <defs>
                                                                        <polygon id="SVGID_1_starsRatingFeb21Google" points="37.47,13.77 23.86,12.89 18.72,0 13.58,12.89 0,13.77 10.42,22.64 7,36.08 18.72,28.66 30.44,36.08 27.02,22.64"></polygon>
                                                                    </defs>
                                                                    <clipPath id="SVGID_2_starsRatingFeb21Google">
                                                                        <use xlink:href="#SVGID_1_starsRatingFeb21Google" style="overflow:visible;"></use>
                                                                    </clipPath>
                                                                    <rect x="0" y="0" class="st0_stars_rect_bg_color_901" width="90%" height="36.08"></rect>
                                                                </g>
                                                                <g>
                                                                    <defs>
                                                                        <polygon id="SVGID_3_StarRatingFeb21Google" points="78.1,13.77 64.49,12.89 59.35,0 54.22,12.89 40.63,13.77 51.05,22.64 47.63,36.08 59.35,28.66 71.08,36.08 67.65,22.64"></polygon>
                                                                    </defs>
                                                                    <clipPath id="SVGID_4_starsRatingFeb21Google">
                                                                        <use xlink:href="#SVGID_3_StarRatingFeb21Google" style="overflow:visible;"></use>
                                                                    </clipPath>
                                                                    <rect x="0" y="0" class="st1_stars_rect_bg_color_901" width="90%" height="36.08"></rect>
                                                                </g>
                                                                <g>
                                                                    <defs>
                                                                        <polygon id="SVGID_5_StarRatingFeb21Google" points="118.73,13.77 105.12,12.89 99.99,0 94.85,12.89 81.27,13.77 91.69,22.64 88.26,36.08 99.99,28.66 111.71,36.08 108.28,22.64"></polygon>
                                                                    </defs>
                                                                    <clipPath id="SVGID_6_starsRatingFeb21Google">
                                                                        <use xlink:href="#SVGID_5_StarRatingFeb21Google" style="overflow:visible;"></use>
                                                                    </clipPath>
                                                                    <rect x="0" y="0" class="st2_stars_rect_bg_color_901" width="90%" height="36.08"></rect>
                                                                </g>
                                                                <g>
                                                                    <defs>
                                                                        <polygon id="SVGID_7_StarRatingFeb21Google" points="159.37,13.77 145.76,12.89 140.62,0 135.48,12.89 121.9,13.77 132.32,22.64 128.89,36.08 140.62,28.66 152.34,36.08 148.92,22.64"></polygon>
                                                                    </defs>
                                                                    <clipPath id="SVGID_8_starsRatingFeb21Google">
                                                                        <use xlink:href="#SVGID_7_StarRatingFeb21Google" style="overflow:visible;"></use>
                                                                    </clipPath>
                                                                    <rect x="0" y="0" class="st3_stars_rect_bg_color_901" width="90%" height="36.08"></rect>
                                                                </g>
                                                                <g>
                                                                    <defs>
                                                                        <polygon id="SVGID_9_StarRatingFeb21Google" points="200,13.77 186.39,12.89 181.25,0 176.11,12.89 162.53,13.77 172.95,22.64 169.53,36.08 181.25,28.66 192.97,36.08 189.55,22.64"></polygon>
                                                                    </defs>
                                                                    <clipPath id="SVGID_10_starsRatingFeb21Google">
                                                                        <use xlink:href="#SVGID_9_StarRatingFeb21Google" style="overflow:visible;"></use>
                                                                    </clipPath>
                                                                    <rect x="0" y="0" class="st4_stars_rect_bg_color_901" width="90%" height="36.08"></rect>
                                                                </g>
                                                            </g>
                                                            <g id="Layer_1_starsRatingFeb21_copy_2Google">
                                                                <path class="st5_stars_rect_bg_color_901" d="M18.72,2.7l4.21,10.56l0.23,0.59l0.63,0.04l11.14,0.72l-8.56,7.27l-0.48,0.4l0.15,0.61l2.8,11l-9.6-6.08 l-0.53-0.34l-0.53,0.34l-9.6,6.08l2.8-11l0.15-0.6l-0.47-0.4l-8.54-7.27l11.12-0.72l0.63-0.04l0.23-0.59L18.72,2.7 M18.72,0 l-5.14,12.89L0,13.77l10.42,8.87L7,36.08l11.72-7.42l11.72,7.42l-3.42-13.44l10.45-8.87l-13.61-0.88L18.72,0L18.72,0z"></path>
                                                                <path class="st5_stars_rect_bg_color_901" d="M59.35,2.7l4.21,10.56l0.23,0.59l0.63,0.04l11.14,0.72L67,21.88l-0.48,0.4l0.15,0.61l2.8,11l-9.6-6.08 l-0.53-0.34l-0.53,0.34l-9.6,6.08l2.8-11l0.15-0.6l-0.47-0.4l-8.54-7.27l11.12-0.72l0.63-0.04l0.23-0.59L59.35,2.7 M59.35,0 l-5.14,12.89l-13.58,0.88l10.42,8.87l-3.42,13.44l11.72-7.42l11.72,7.42l-3.42-13.44l10.45-8.87l-13.61-0.88L59.35,0L59.35,0z"></path>
                                                                <path class="st5_stars_rect_bg_color_901" d="M99.99,2.7l4.21,10.56l0.23,0.59l0.63,0.04l11.14,0.72l-8.56,7.27l-0.48,0.4l0.15,0.61l2.8,11l-9.6-6.08 l-0.53-0.34l-0.53,0.34l-9.6,6.08l2.8-11l0.15-0.6l-0.47-0.4l-8.54-7.27l11.12-0.72l0.63-0.04l0.23-0.59L99.99,2.7 M99.99,0 l-5.14,12.89l-13.58,0.88l10.42,8.87l-3.42,13.44l11.72-7.42l11.72,7.42l-3.42-13.44l10.45-8.87l-13.61-0.88L99.99,0L99.99,0z"></path>
                                                                <path class="st5_stars_rect_bg_color_901" d="M140.62,2.7l4.21,10.56l0.23,0.59l0.63,0.04l11.14,0.72l-8.56,7.27l-0.48,0.4l0.15,0.61l2.8,11l-9.6-6.08 l-0.53-0.34l-0.53,0.34l-9.6,6.08l2.8-11l0.15-0.6l-0.47-0.4l-8.54-7.27l11.12-0.72l0.63-0.04l0.23-0.59L140.62,2.7 M140.62,0 l-5.14,12.89l-13.58,0.88l10.42,8.87l-3.42,13.44l11.72-7.42l11.72,7.42l-3.42-13.44l10.45-8.87l-13.61-0.88L140.62,0L140.62,0z"></path>
                                                                <path class="st5_stars_rect_bg_color_901" d="M181.25,2.7l4.21,10.56l0.23,0.59l0.63,0.04l11.14,0.72l-8.56,7.27l-0.48,0.4l0.15,0.61l2.8,11l-9.6-6.08 l-0.53-0.34l-0.53,0.34l-9.6,6.08l2.8-11l0.15-0.6l-0.47-0.4l-8.54-7.27l11.12-0.72l0.63-0.04l0.23-0.59L181.25,2.7 M181.25,0 l-5.14,12.89l-13.58,0.88l10.42,8.87l-3.42,13.44l11.72-7.42l11.72,7.42l-3.42-13.44L200,13.77l-13.61-0.88L181.25,0L181.25,0z"></path>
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

    <section class="technical_specifications" style="background:#03234d;">
        <div class="container">
            <div class="white-text">
                <h3 class="text-white section-title" data-aos="fade-up"> Make Money Online with the Top Paying <span>
                    Affiliate Program</span></h3>
                <p data-aos="fade-right">The amount of earnings you can make is unlimited. Refer as many people as you want, we won't weigh you down. </p>
                
            </div>
            <div class="standard-features-row">
             
                <div class="row pt-5">
                    <div class="col-lg-12" data-aos="fade-up" data-aos-duration="1000">
                        <center class="mb-5">
                            <table class="text-white text-center">
                                <thead class="cr_head">
                                    <tr>
                                        <th>Signups Per Month</th>
                                        <th>Commission Per Signup</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1-5</td>
                                        <td>₹ 1000</td>
                                    </tr>
                                    <tr>
                                        <td>6-10</td>
                                        <td>₹ 1500</td>
                                    </tr>
                                    <tr>
                                        <td>11-15</td>
                                        <td>₹ 2000</td>
                                    </tr>
                                    <tr>
                                        <td>16-20</td>
                                        <td>₹ 2500</td>
                                    </tr>
                                    <tr>
                                        <td>21+</td>
                                        <td>₹ 5000</td>
                                    </tr>
                                </tbody>
                            </table>
                        </center>
                        <p>There are over 70+ hosting plans to choose from, with commissions ranging from ₹1000 to ₹5000 on each referral. Get 24x7 assistance for any of your queries or doubts. We've got your back! So what are you waiting for? Refer now & start making tons of profits!</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="Clients">
        <section class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card border-0 shadow-lg rounded p-5 text-center">
                            <h3 class="section-title">How to Promote <span> VNET? </span></h3>
                            <p class="mb-4">Promote VNET on various platforms to ensure more conversions.</p>
                            <div class="row">
                                <div class="col-md-6 col-sm-12">
                                <p class="text-start"><i class="fa fa-dot-circle-o icon_color"></i> Place VNET Designer banners on your website</p>
                                <p class="text-start"><i class="fa fa-dot-circle-o icon_color"></i> Share the referral link on all possible social media platforms and messaging apps.</p>
                                <p class="text-start"><i class="fa fa-dot-circle-o icon_color"></i> SWrite relative content and promote us through content marketing.</p>
                                </div>
                                <div class="col-md-6 col-sm-12">
                                <p class="text-start"><i class="fa fa-dot-circle-o icon_color"></i>For further details <a href='mailto:affiliate@vnetindia.com'>contact our experts.</a></p>
                                <p class="text-start"><i class="fa fa-dot-circle-o icon_color"></i> SPlace your referral link in the description of every V-log you make and Promote Us.</p>
                                <p class="text-start"><i class="fa fa-dot-circle-o icon_color"></i> Add your referral link in the call-to-action button in e-mail marketing.</p>
                                </div>
                            </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <section id="Technical-Specification-4" id="mainprofile">
        <div class="container">
            <h3 class="section-title text-center">Prioritized Refer &  <span> Earn Marketing</span></h3>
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
                                Get a Personal Refer & Earn Manager</h3>
                            <hr>
                            <div class="dark-gray-text font15  text-justify">A referral manager dedicated to you that answers all your queries.</div>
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
                            <div class="dark-gray-text font15  text-justify">BWherever you are or whenever you need, get in touch and resolve your issues.</div>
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
                            <div class="dark-gray-text font15  text-justify">Get properly and professionally designed ad banners, a proper and in-depth online guide, and much more to increase the rate of conversions.</div>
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
                            <div class="dark-gray-text font15  text-justify">UThe quality of our service and the number of options that we provide makes sure that the traffic you generate for VNET will convert.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- <div class="wantfree">
        <div class="container">
            <h3 class="section-title">Banners for You to <span>Start With</h3>
                <div class='col-lg-12 row'>
                    <img src='{{ asset('web/images/services1.png') }}' class='col-4' style='transform:scale(0.9)'>
                    <img src='{{ asset('web/images/services2.jpg') }}' class='col-4' style='transform:scale(0.9)'>
                    <img src='{{ asset('web/images/services3.jpg') }}' class='col-4' style='transform:scale(0.9)'>
                    
                    <center class="col-12"><br><button class='btn-custom-primary btn-yellow'>Show More</button></center>
                </div>
        </div>
    </div>  --}}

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
                <ul class="mt-4 d-none nav nav-tabs border-0 hm10-tab-control gap-4 justify-content-center" role="tablist">
                    <li>
                        <a href="#tab_1" data-bs-toggle="tab" class="text-center bg-white rounded active" aria-selected="false" tabindex="-1" role="tab">
                            <i class="mi-coin" style="font-size: 25px;"></i>
                            <h6 class="mb-0 mt-3 text_color">Section 1</h6>
                        </a>
                    </li>
                    <li>
                        <a href="#tab_2" data-bs-toggle="tab" class="text-center bg-white rounded" aria-selected="false" tabindex="-1" role="tab">
                            <i class="mi-coin" style="font-size: 25px;"></i>
                            <h6 class="mb-0 mt-3 text_color">Section 2</h6>
                        </a>
                    </li>
                    <li>
                        <a href="#tab_3" data-bs-toggle="tab" class="text-center bg-white rounded" aria-selected="false" tabindex="-1" role="tab">
                            <i class="mi-coin" style="font-size: 25px;"></i>
                            <h6 class="mb-0 mt-3 text_color">Section 3</h6>
                        </a>
                    </li>
                </ul>
                <div class="tab-content">
                    <div class="tab-pane fade bg-white rounded hm10-faq-box active show" id="tab_1" role="tabpanel">
                        <div class="row g-4">
                            <div class="col-xl-4 col-lg-4">
                                <div class="img-wrapper">
                                    <img src="{{ asset('web/images/home-faq-blue.png') }}" alt="not found" class="rounded img-fluid">
                                </div>
                            </div>
                            <div class="col-xl-8 col-lg-8">
                                <div class="accordion hm2-accordion rounded-2 p-0 bg-white" id="accordion_1">
                                        <div class="accordion-item pt-0">
                                            <div class="accordion-header">
                                                <a href="#1" data-bs-toggle="collapse" class="collapsed" role="button">What is Affiliate Referral Program?</a>
                                            </div>
                                            <div class="accordion-collapse collapse" id="1" data-bs-parent="#accordion_1">
                                                <div class="accordion-body">
                                                    <p class="mb-0">In a affiliate referral program, a company gives rewards or pays commissions to the referrer for each visitor or customer brought by the marketing efforts of the referrals.</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="accordion-item pt-0">
                                            <div class="accordion-header">
                                                <a href="#2" data-bs-toggle="collapse" class="collapsed" role="button">How does VNET's Affiliate Marketing Program Work?</a>
                                            </div>
                                            <div class="accordion-collapse collapse" id="2" data-bs-parent="#accordion_1">
                                                <div class="accordion-body">
                                                    <p class="mb-0">Once you join VNET affiliate marketing program, you immediately earn a bonus that is added into your referral account. You can choose the banners or text link ad as per your requirement and add them on your website/blog. When a visitor clicks on the banner/text link ad, it will redirect the visitor to our company website and whenever the visitor orders our hosting service through the link the referrer is rewarded or paid a commission for the same.</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="accordion-item pt-0">
                                            <div class="accordion-header">
                                                <a href="#3" data-bs-toggle="collapse" class="collapsed" role="button">Do I need to pay to join the referral program?</a>
                                            </div>
                                            <div class="accordion-collapse collapse" id="3" data-bs-parent="#accordion_1">
                                                <div class="accordion-body">
                                                    <p class="mb-0">As our company cares for its referrals and wants them to earn extra money, there is no registration fee assigned to join our program. We offer completely free web hosting affiliate program.</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="accordion-item pt-0">
                                            <div class="accordion-header">
                                                <a href="#4" data-bs-toggle="collapse" class="collapsed" role="button">What is your commission structure?</a>
                                            </div>
                                            <div class="accordion-collapse collapse" id="4" data-bs-parent="#accordion_1">
                                                <div class="accordion-body">
                                                    <p class="mb-0">There are over 70+ hosting plans to choose from, with commissions ranging from ₹1000 to ₹5000 per referral.</p>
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
                                    <img src="{{ asset('web/images/home-faq-blue.png') }}" alt="not found" class="rounded img-fluid">
                                </div>
                            </div>
                            <div class="col-xl-8 col-lg-8">
                                <div class="accordion hm2-accordion rounded-2 p-0 bg-white" id="accordion_2">
                                        <div class="accordion-item pt-0">
                                            <div class="accordion-header">
                                                <a href="#5" data-bs-toggle="collapse" class="collapsed" role="button">Build &amp; Launch Your Website</a>
                                            </div>
                                            <div class="accordion-collapse collapse" id="5" data-bs-parent="#accordion_1">
                                                <div class="accordion-body">
                                                    <p class="mb-0">Setup your website and get the instant account from us to launch your website immediately.</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="accordion-item pt-0">
                                            <div class="accordion-header">
                                                <a href="#6" data-bs-toggle="collapse" class="collapsed" role="button">Build &amp; Launch Your Website</a>
                                            </div>
                                            <div class="accordion-collapse collapse" id="6" data-bs-parent="#accordion_1">
                                                <div class="accordion-body">
                                                    <p class="mb-0">Setup your website and get the instant account from us to launch your website immediately.</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="accordion-item pt-0">
                                            <div class="accordion-header">
                                                <a href="#7" data-bs-toggle="collapse" class="collapsed" role="button">Build &amp; Launch Your Website</a>
                                            </div>
                                            <div class="accordion-collapse collapse" id="7" data-bs-parent="#accordion_1">
                                                <div class="accordion-body">
                                                    <p class="mb-0">Setup your website and get the instant account from us to launch your website immediately.</p>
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
                                    <img src="{{ asset('web/images/home-faq-blue.png') }}" alt="not found" class="rounded img-fluid">
                                </div>
                            </div>
                            <div class="col-xl-8 col-lg-8">
                                <div class="accordion hm2-accordion rounded-2 p-0 bg-white" id="accordion_3">
                                    <div class="accordion-item pt-0">
                                        <div class="accordion-header">
                                            <a href="#8" data-bs-toggle="collapse" class="collapsed" role="button">Build &amp; Launch Your Website</a>
                                        </div>
                                        <div class="accordion-collapse collapse" id="8" data-bs-parent="#accordion_1">
                                            <div class="accordion-body">
                                                <p class="mb-0">Setup your website and get the instant account from us to launch your website immediately.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="accordion-item pt-0">
                                        <div class="accordion-header">
                                            <a href="#9" data-bs-toggle="collapse" class="collapsed" role="button">Build &amp; Launch Your Website</a>
                                        </div>
                                        <div class="accordion-collapse collapse" id="9" data-bs-parent="#accordion_1">
                                            <div class="accordion-body">
                                                <p class="mb-0">Setup your website and get the instant account from us to launch your website immediately.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="accordion-item pt-0">
                                        <div class="accordion-header">
                                            <a href="#10" data-bs-toggle="collapse" class="collapsed" role="button">Build &amp; Launch Your Website</a>
                                        </div>
                                        <div class="accordion-collapse collapse" id="10" data-bs-parent="#accordion_1">
                                            <div class="accordion-body">
                                                <p class="mb-0">Setup your website and get the instant account from us to launch your website immediately.</p>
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