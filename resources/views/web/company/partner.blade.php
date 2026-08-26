<?php
use Illuminate\Support\Env;

$app_url = Env::get('APP_URL');
$client_url = Env::get('CLIENT_URL');
$vhmcs_url = Env::get('VHMCS_URL');
?>
<x-page-open title=" Partners | VNETINDIA  " description="" image="" url="https://vnetindia.com/" />
<!-- changeable -->
@include('web.custom.custom-link')

<!-- changeable -->
@include('web.vnet.vnet-links')
@include('web.vnet.navbar')
<style>
   .Clients section {
        padding: 25px 0 !important;
    }
    .single_feature_item_13:hover i{
        color: #fff;
    }
    .os-slider .cu-rating {
        color: #000 !important;
    }
    .wantfree{
        padding: 40px 0 !important;
    }
    .single_feature_item_13 {
        height: 275px;
    }
 
    @media (max-width: 1024px) {
        .single_feature_item_13 {
            height: 300px;
        }
            
        #Benefits-linux-reseller .service-wrap{
            padding: 30px 30px;
        }
    }
    @media (max-width: 767px) {
        .whyarewe {
            display: block;
        }
    }
    @media (max-width: 348px) {
        .hm9-feedback-single{
            margin: 0 15px 50px;
        }
        .clients_info {
            margin: 80px 10px 20px auto;
        }
        .single_feature_item_13 {
            height: auto;
        }
    }
</style>

<!-- main body area start -->
<page style="padding:0px 0px;margin:0px;display:block;width:100%;">
    <div class="wantfree">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h3 class="section-title" >VNET's Partner Programs</h3>
                    <p>
                        Do you love VNET India and want to shout our name from the rooftops? Or, at least, share it with your friends? Earn cash or hosting credit for every new customer you refer to with our Partner Programs & Join our VNET family.
                    </p>
                    <a href="{{ url('/client/plancomparison') }}?submenu_slug=single-domain-shared-hosting" target="_blank" class="talk btn-custom-primary btn-yellow"><i class="mi-ic_fluent_glance_20_filled"></i> Explore Features</a>
                    <a href="{{ $vhmcs_url }}/register"  target="_blank"  class="talk btn-custom-primary btn-yellow Programs_mt"><i class="mi-ic_fluent_megaphone_loud_24_filled"></i> Sign Up</a>
                </div>
                <div class="col-lg-6">
                            <img  src='{{ asset('web/images/partner_prog.png') }}' style="filter:hue-rotate(360deg);" alt="#">
                            {{-- <img  src='{{ asset('web/vnet/images/support_customer_care.png') }}' style="filter:hue-rotate(360deg);" alt="#"> --}}
                </div>
            </div>
        </div>
    </div>

    <section class="feature_area_13 section_padding_2">
        <div class="container">
            <div class="row justify-content-center ">
                <div class="col-md-8">
                    <div class="section_main_6">
                        <h3 class="section-title text-center">Choose the Right Option for Yourself</h3>
                        <p class="text-center" data-aos="fade-right">
                            Questions? Contact us: <a href="mailto:support@vnetindia.com">support@vnetindia.com</a>
                        </p>
                    </div>
                </div>
            </div>
            <div class="row">
                    <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12 col-12">
                        <div class="single_feature_item_13 match-height-item">
                            <i class="mi-user-plus choose_icon"></i>
                            <h3>Affiliate</h3>
                            <p>As an affiliate, you earn cash for referring new customers to VNET. You’ll have access to a library of banner ads and links to promote VNET’s products, and when someone orders through your link, you’ll get paid! Earn upto Rs. 5000+ per sale.</p>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12 col-12">
                        <div class="single_feature_item_13 match-height-item">
                            <i class="mi-mi-slader choose_icon" ></i>
                            <h3>Resellers</h3>
                            <p>Our Reseller Hosting Program makes it easy to start or grow your web hosting business. Whether you’re purchasing a VPS or Dedicated server to sell shared hosting accounts, or using our free WHMCS plugin to sell Cloud VPS or Cloud Dedicated products, reselling VNET India is easy.</p>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12 col-12">
                        <div class="single_feature_item_13 match-height-item">
                            <i class="mi-ic_fluent_contact_card_ribbon_16_regular choose_icon"></i>
                            <h3>Refer & Earn </h3>
                            <p>If you’re a current customer of VNET India, you can refer your friends and receive hosting credit added directly to your VNET account. You will receive Rs. 100 for each referral on all hosting plans. No additional login required. Contact us to get your personal link.</p>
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
                        <h3 class="section-title">It Pays to Refer <span> Clients to Us</span></h3>
                        <p class="mb-4">Do you love Vnet India and want to shout it from the rooftops? Or, 
                            at least, share it with your friends? Earn cash or hosting credit for every new customer you refer to Vnet India with the web hosting industry’s most lucrative affiliate 
                            and refer a friend program.</p>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <section class="whyarewe" style="background:url({{ asset('web/home/images/blue-light-bg.png') }}) center no-repeat">
        <div class="container">
            <div class="white-text">
                <h3 class="section-title title-white">Pick your perfect web hosting plan.<span> We got 'em all.</span></h3>
                <p data-aos="fade-right">
                </p>
            </div>
            <div class="standard-features-row stdftrboxmain" data-aos="fade-up">
                <div class="row pt-5">
                        <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 col-12 box">
                            <div class="standard-features-col stdftrbox match-height-item" data-href='{{ $app_url }}/menu/domain-names'>
                                <h3 class="text-white">  <i class='mi-broadcast'></i></h3>
                                <h5>Domain Names </h5>
                                <a href="{{ $app_url }}/menu/domain-names"><p  class="text-white">Click Here to Learn More</p></a>
                            </div>
                        </div>
                        <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 col-12 box">
                            <div class="standard-features-col stdftrbox match-height-item" data-href='{{ $app_url }}/menu/web-hosting'>
                                <h3 class="text-white">  <i class='mi-cpu-fill'></i></h3>
                                <h5>Web Hosting </h5>
                                <a href="{{ $app_url }}/menu/web-hosting"><p  class="text-white">Click Here to Learn More</p></a>
                            </div>
                        </div>
                        <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 col-12 box">
                            <div class="standard-features-col stdftrbox match-height-item" data-href='{{ $app_url }}/menu/shared-hosting'>
                                <h3 class="text-white">  <i class='mi-people-fill'></i></h3>
                                <h5>Shared Hosting </h5>
                                <a href="{{ $app_url }}/menu/shared-hosting"><p  class="text-white">Click Here to Learn More</p></a>
                            </div>
                        </div>
                        <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 col-12 box">
                            <div class="standard-features-col stdftrbox match-height-item" data-href='{{ $app_url }}/menu/reseller-hosting'>
                                <h3 class="text-white">  <i class='mi-award-fill'></i></h3>
                                <h5>Reseller Hosting </h5>
                                <a href="{{ $app_url }}/menu/reseller-hosting"><p  class="text-white">Click Here to Learn More</p></a>
                            </div>
                        </div>
                        <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 col-12 box">
                            <div class="standard-features-col stdftrbox match-height-item" data-href='{{ $app_url }}/menu/vps-hosting'>
                                <h3 class="text-white">  <i class='mi-diagram-2'></i></h3>
                                <h5>VPS Hosting </h5>
                                <a href="{{ $app_url }}/menu/vps-hosting"><p  class="text-white">Click Here to Learn More</p></a>
                            </div>
                        </div>
                        <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 col-12 box">
                            <div class="standard-features-col stdftrbox match-height-item" data-href='{{ $app_url }}/menu/dedicated-server'>
                                <h3 class="text-white">  <i class='mi-device-ssd-fill'></i></h3>
                                <h5>Dedicated Hosting </h5>
                                <a href="{{ $app_url }}/menu/dedicated-server"><p  class="text-white">Click Here to Learn More</p></a>
                            </div>
                        </div>
                        <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 col-12 box">
                            <div class="standard-features-col stdftrbox match-height-item" data-href='{{ $app_url }}/menu/cloud-hosting'>
                                <h3 class="text-white">  <i class='mi-ic_fluent_rocket_16_regular'></i></h3>
                                <h5>Cloud Hosting </h5>
                                <a href="{{ $app_url }}/menu/cloud-hosting"><p  class="text-white">Click Here to Learn More</p></a>
                            </div>
                        </div>
                        <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 col-12 box">
                            <div class="standard-features-col stdftrbox match-height-item" data-href='{{ $app_url }}/menu/vnet-cloud'>
                                <h3 class="text-white">  <i class='mi-diagram-2'></i></h3>
                                <h5>Vnet's Cloud </h5>
                                <a href="{{ $app_url }}/menu/vnet-cloud"><p  class="text-white">Click Here to Learn More</p></a>
                            </div>
                        </div>
                </div>
            </div>
        </div>
    </section>

    <div class="row partner_program">
        <div class="col-lg-12 webtext">
            <p>Unsure How to make money? Here's a quick guide of</p>
            <h3 class="partner_heading">How to Generate Commissions</h3>
            <p>Once you choose a platform and join our program, you'll have access to our links. You can use these links on your website, and when a visitor clicks one and completes a sale, you’ll be credited for the commission. You can track your commission amount by logging into your account.</p>
            <p>You can refer customers to us in numerous ways, some of which include:</p>
            <div class="row mb-3">
                <div class="col-lg-12">
                    <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 col-12">
                        <button class="plain col t-left" ><i class="mi-ic_fluent_cursor_click_24_regular" style="margin-right:8px;"></i> <small>Affiliate Links on Your Website</small></button>
                    </div>
                    <div class="ccol-xl-3 col-lg-3 col-md-4 col-sm-6 col-12">
                        <button class="plain col t-left" ><i class="mi-ic_fluent_cursor_click_24_regular" style="margin-right:8px;"></i> <small>Refer a Business Associate</small></button>
                    </div>
                    <div class="ccol-xl-3 col-lg-3 col-md-4 col-sm-6 col-12">
                        <button class="plain col t-left" ><i class="mi-ic_fluent_cursor_click_24_regular" style="margin-right:8px;"></i> <small>Refer Your Clients</small></button>
                    </div>
                    <div class="ccol-xl-3 col-lg-3 col-md-4 col-sm-6 col-12">
                    <button class="plain col t-left" ><i class="mi-ic_fluent_cursor_click_24_regular" style="margin-right:8px;"></i> <small>Place a "Powered by VNET" Logo</small></button>
                    </div>
                </div>
            </div>
            <a href="{{ url('/single-domain-shared-hosting') }}"  target="_blank" class="btn-light btn button-custom btn-custom-primary fadeInUp animated">Get Started</a>
            <a  href="{{ url('/client/plancomparison') }}?submenu_slug=single-domain-shared-hosting"  target="_blank" class="btn-light btn button-custom btn-custom-primary fadeInUp animated Programs_mt"> Explore Plans</a>
        </div>
    </div>
   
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
                        <div class="hm9-feedback-single position-relative match-height-item" style="height: 355px;" >
                            <span class="quote-icon position-absolute">
                                <svg width="41" height="30" viewBox="0 0 41 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M17.9135 3.15789V20.5263C17.9135 23.0389 16.9288 25.4486 15.176 27.2252C13.4233 29.0019 11.0461 30 8.56731 30C8.15418 30 7.75798 29.8336 7.46585 29.5375C7.17373 29.2414 7.00962 28.8398 7.00962 28.4211C7.00962 28.0023 7.17373 27.6007 7.46585 27.3046C7.75798 27.0085 8.15418 26.8421 8.56731 26.8421C10.2182 26.8369 11.8001 26.1698 12.9675 24.9865C14.1348 23.8032 14.7929 22.1998 14.7981 20.5263V18.9474H3.11538C2.28913 18.9474 1.49672 18.6147 0.912475 18.0224C0.328227 17.4302 0 16.627 0 15.7895V3.15789C0 2.32037 0.328227 1.51715 0.912475 0.924926C1.49672 0.332706 2.28913 0 3.11538 0H14.7981C15.6243 0 16.4167 0.332706 17.001 0.924926C17.5852 1.51715 17.9135 2.32037 17.9135 3.15789ZM37.3846 0H25.7019C24.8757 0 24.0833 0.332706 23.499 0.924926C22.9148 1.51715 22.5865 2.32037 22.5865 3.15789V15.7895C22.5865 16.627 22.9148 17.4302 23.499 18.0224C24.0833 18.6147 24.8757 18.9474 25.7019 18.9474H37.3846V20.5263C37.3795 22.1998 36.7214 23.8032 35.554 24.9865C34.3866 26.1698 32.8048 26.8369 31.1538 26.8421C30.7407 26.8421 30.3445 27.0085 30.0524 27.3046C29.7603 27.6007 29.5962 28.0023 29.5962 28.4211C29.5962 28.8398 29.7603 29.2414 30.0524 29.5375C30.3445 29.8336 30.7407 30 31.1538 30C33.6326 30 36.0098 29.0019 37.7626 27.2252C39.5153 25.4486 40.5 23.0389 40.5 20.5263V3.15789C40.5 2.32037 40.1718 1.51715 39.5875 0.924926C39.0033 0.332706 38.2109 0 37.3846 0Z" fill="#E2E2E2" fill-opacity="0.3"></path>
                                </svg>
                            </span>

                            <div class="d-flex align-items-center gap-5 justify-content-between">
                                <div class="client_thumb position-relative zindex-1">
                                    <img src="{{ asset('web/images/global.jpg') }}" alt="not found" class="img-fluid rounded-circle clients_img">
                                    <span class="position-absolute cap-shape zindex--1">
                                        <svg width="164" height="213" viewBox="0 0 164 213" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M23.6863 0.500128L133.426 0.81977C117.882 6.6063 107.856 18.2974 107.856 31.2788V120.675C107.856 131.333 101.904 141.026 92.194 148.074C82.4841 155.121 69.0457 159.495 54.1808 159.495C39.3131 159.497 25.8733 155.124 16.1628 148.078C6.45179 141.031 0.5 131.338 0.5 120.68V17.1247C0.5 12.5828 3.04292 8.42949 7.2381 5.39721C11.4327 2.36537 17.2489 0.482162 23.6862 0.500127C23.6862 0.500127 23.6863 0.500128 23.6863 0.500128Z" fill="white" stroke="#7E7E8F"></path>
                                            <path d="M109.525 25.1767C109.813 11.6627 121.747 0.729492 136.51 0.729492C151.273 0.729492 163.207 11.6627 163.495 25.1767H109.525Z" fill="white" stroke="#7E7E8F"></path>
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
                            <p class="p-8 mb-3 mt-20">Best hosting provider and valuable customer support. Actively response with on-time solutions. </p>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12 p-40">
                        <div class="hm9-feedback-single position-relative match-height-item" style="height: 355px;" >
                            <span class="quote-icon position-absolute">
                                <svg width="41" height="30" viewBox="0 0 41 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M17.9135 3.15789V20.5263C17.9135 23.0389 16.9288 25.4486 15.176 27.2252C13.4233 29.0019 11.0461 30 8.56731 30C8.15418 30 7.75798 29.8336 7.46585 29.5375C7.17373 29.2414 7.00962 28.8398 7.00962 28.4211C7.00962 28.0023 7.17373 27.6007 7.46585 27.3046C7.75798 27.0085 8.15418 26.8421 8.56731 26.8421C10.2182 26.8369 11.8001 26.1698 12.9675 24.9865C14.1348 23.8032 14.7929 22.1998 14.7981 20.5263V18.9474H3.11538C2.28913 18.9474 1.49672 18.6147 0.912475 18.0224C0.328227 17.4302 0 16.627 0 15.7895V3.15789C0 2.32037 0.328227 1.51715 0.912475 0.924926C1.49672 0.332706 2.28913 0 3.11538 0H14.7981C15.6243 0 16.4167 0.332706 17.001 0.924926C17.5852 1.51715 17.9135 2.32037 17.9135 3.15789ZM37.3846 0H25.7019C24.8757 0 24.0833 0.332706 23.499 0.924926C22.9148 1.51715 22.5865 2.32037 22.5865 3.15789V15.7895C22.5865 16.627 22.9148 17.4302 23.499 18.0224C24.0833 18.6147 24.8757 18.9474 25.7019 18.9474H37.3846V20.5263C37.3795 22.1998 36.7214 23.8032 35.554 24.9865C34.3866 26.1698 32.8048 26.8369 31.1538 26.8421C30.7407 26.8421 30.3445 27.0085 30.0524 27.3046C29.7603 27.6007 29.5962 28.0023 29.5962 28.4211C29.5962 28.8398 29.7603 29.2414 30.0524 29.5375C30.3445 29.8336 30.7407 30 31.1538 30C33.6326 30 36.0098 29.0019 37.7626 27.2252C39.5153 25.4486 40.5 23.0389 40.5 20.5263V3.15789C40.5 2.32037 40.1718 1.51715 39.5875 0.924926C39.0033 0.332706 38.2109 0 37.3846 0Z" fill="#E2E2E2" fill-opacity="0.3"></path>
                                </svg>
                            </span>

                            <div class="d-flex align-items-center gap-5 justify-content-between">
                                <div class="client_thumb position-relative zindex-1">
                                    <img src="{{ asset('web/images/mask.png') }}" alt="not found" class="img-fluid rounded-circle clients_img">
                                    <span class="position-absolute cap-shape zindex--1">
                                        <svg width="164" height="213" viewBox="0 0 164 213" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M23.6863 0.500128L133.426 0.81977C117.882 6.6063 107.856 18.2974 107.856 31.2788V120.675C107.856 131.333 101.904 141.026 92.194 148.074C82.4841 155.121 69.0457 159.495 54.1808 159.495C39.3131 159.497 25.8733 155.124 16.1628 148.078C6.45179 141.031 0.5 131.338 0.5 120.68V17.1247C0.5 12.5828 3.04292 8.42949 7.2381 5.39721C11.4327 2.36537 17.2489 0.482162 23.6862 0.500127C23.6862 0.500127 23.6863 0.500128 23.6863 0.500128Z" fill="white" stroke="#7E7E8F"></path>
                                            <path d="M109.525 25.1767C109.813 11.6627 121.747 0.729492 136.51 0.729492C151.273 0.729492 163.207 11.6627 163.495 25.1767H109.525Z" fill="white" stroke="#7E7E8F"></path>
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
                            <p class="p-8 mb-3 mt-20">we are getting services from last 10 years , excellent really appreciate. Thanks</p>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12 p-40">
                        <div class="hm9-feedback-single position-relative match-height-item" style="height: 355px;" >
                            <span class="quote-icon position-absolute">
                                <svg width="41" height="30" viewBox="0 0 41 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M17.9135 3.15789V20.5263C17.9135 23.0389 16.9288 25.4486 15.176 27.2252C13.4233 29.0019 11.0461 30 8.56731 30C8.15418 30 7.75798 29.8336 7.46585 29.5375C7.17373 29.2414 7.00962 28.8398 7.00962 28.4211C7.00962 28.0023 7.17373 27.6007 7.46585 27.3046C7.75798 27.0085 8.15418 26.8421 8.56731 26.8421C10.2182 26.8369 11.8001 26.1698 12.9675 24.9865C14.1348 23.8032 14.7929 22.1998 14.7981 20.5263V18.9474H3.11538C2.28913 18.9474 1.49672 18.6147 0.912475 18.0224C0.328227 17.4302 0 16.627 0 15.7895V3.15789C0 2.32037 0.328227 1.51715 0.912475 0.924926C1.49672 0.332706 2.28913 0 3.11538 0H14.7981C15.6243 0 16.4167 0.332706 17.001 0.924926C17.5852 1.51715 17.9135 2.32037 17.9135 3.15789ZM37.3846 0H25.7019C24.8757 0 24.0833 0.332706 23.499 0.924926C22.9148 1.51715 22.5865 2.32037 22.5865 3.15789V15.7895C22.5865 16.627 22.9148 17.4302 23.499 18.0224C24.0833 18.6147 24.8757 18.9474 25.7019 18.9474H37.3846V20.5263C37.3795 22.1998 36.7214 23.8032 35.554 24.9865C34.3866 26.1698 32.8048 26.8369 31.1538 26.8421C30.7407 26.8421 30.3445 27.0085 30.0524 27.3046C29.7603 27.6007 29.5962 28.0023 29.5962 28.4211C29.5962 28.8398 29.7603 29.2414 30.0524 29.5375C30.3445 29.8336 30.7407 30 31.1538 30C33.6326 30 36.0098 29.0019 37.7626 27.2252C39.5153 25.4486 40.5 23.0389 40.5 20.5263V3.15789C40.5 2.32037 40.1718 1.51715 39.5875 0.924926C39.0033 0.332706 38.2109 0 37.3846 0Z" fill="#E2E2E2" fill-opacity="0.3"></path>
                                </svg>
                            </span>

                            <div class="d-flex align-items-center gap-5 justify-content-between">
                                <div class="client_thumb position-relative zindex-1">
                                    <img src="{{ asset('web/images/spl.png') }}" alt="not found" class="img-fluid rounded-circle clients_img">
                                    <span class="position-absolute cap-shape zindex--1">
                                        <svg width="164" height="213" viewBox="0 0 164 213" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M23.6863 0.500128L133.426 0.81977C117.882 6.6063 107.856 18.2974 107.856 31.2788V120.675C107.856 131.333 101.904 141.026 92.194 148.074C82.4841 155.121 69.0457 159.495 54.1808 159.495C39.3131 159.497 25.8733 155.124 16.1628 148.078C6.45179 141.031 0.5 131.338 0.5 120.68V17.1247C0.5 12.5828 3.04292 8.42949 7.2381 5.39721C11.4327 2.36537 17.2489 0.482162 23.6862 0.500127C23.6862 0.500127 23.6863 0.500128 23.6863 0.500128Z" fill="white" stroke="#7E7E8F"></path>
                                            <path d="M109.525 25.1767C109.813 11.6627 121.747 0.729492 136.51 0.729492C151.273 0.729492 163.207 11.6627 163.495 25.1767H109.525Z" fill="white" stroke="#7E7E8F"></path>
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
                            <p class="p-8 mb-3 mt-20">Vnet india serves the purpose very well. The tech support team is very prompt. Good Service</p>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12 p-40">
                        <div class="hm9-feedback-single position-relative match-height-item" style="height: 355px;" >
                            <span class="quote-icon position-absolute">
                                <svg width="41" height="30" viewBox="0 0 41 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M17.9135 3.15789V20.5263C17.9135 23.0389 16.9288 25.4486 15.176 27.2252C13.4233 29.0019 11.0461 30 8.56731 30C8.15418 30 7.75798 29.8336 7.46585 29.5375C7.17373 29.2414 7.00962 28.8398 7.00962 28.4211C7.00962 28.0023 7.17373 27.6007 7.46585 27.3046C7.75798 27.0085 8.15418 26.8421 8.56731 26.8421C10.2182 26.8369 11.8001 26.1698 12.9675 24.9865C14.1348 23.8032 14.7929 22.1998 14.7981 20.5263V18.9474H3.11538C2.28913 18.9474 1.49672 18.6147 0.912475 18.0224C0.328227 17.4302 0 16.627 0 15.7895V3.15789C0 2.32037 0.328227 1.51715 0.912475 0.924926C1.49672 0.332706 2.28913 0 3.11538 0H14.7981C15.6243 0 16.4167 0.332706 17.001 0.924926C17.5852 1.51715 17.9135 2.32037 17.9135 3.15789ZM37.3846 0H25.7019C24.8757 0 24.0833 0.332706 23.499 0.924926C22.9148 1.51715 22.5865 2.32037 22.5865 3.15789V15.7895C22.5865 16.627 22.9148 17.4302 23.499 18.0224C24.0833 18.6147 24.8757 18.9474 25.7019 18.9474H37.3846V20.5263C37.3795 22.1998 36.7214 23.8032 35.554 24.9865C34.3866 26.1698 32.8048 26.8369 31.1538 26.8421C30.7407 26.8421 30.3445 27.0085 30.0524 27.3046C29.7603 27.6007 29.5962 28.0023 29.5962 28.4211C29.5962 28.8398 29.7603 29.2414 30.0524 29.5375C30.3445 29.8336 30.7407 30 31.1538 30C33.6326 30 36.0098 29.0019 37.7626 27.2252C39.5153 25.4486 40.5 23.0389 40.5 20.5263V3.15789C40.5 2.32037 40.1718 1.51715 39.5875 0.924926C39.0033 0.332706 38.2109 0 37.3846 0Z" fill="#E2E2E2" fill-opacity="0.3"></path>
                                </svg>
                            </span>

                            <div class="d-flex align-items-center gap-5 justify-content-between">
                                <div class="client_thumb position-relative zindex-1">
                                    <img src="{{ asset('web/images/spa.jpg') }}" alt="not found" class="img-fluid rounded-circle clients_img">
                                    <span class="position-absolute cap-shape zindex--1">
                                        <svg width="164" height="213" viewBox="0 0 164 213" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M23.6863 0.500128L133.426 0.81977C117.882 6.6063 107.856 18.2974 107.856 31.2788V120.675C107.856 131.333 101.904 141.026 92.194 148.074C82.4841 155.121 69.0457 159.495 54.1808 159.495C39.3131 159.497 25.8733 155.124 16.1628 148.078C6.45179 141.031 0.5 131.338 0.5 120.68V17.1247C0.5 12.5828 3.04292 8.42949 7.2381 5.39721C11.4327 2.36537 17.2489 0.482162 23.6862 0.500127C23.6862 0.500127 23.6863 0.500128 23.6863 0.500128Z" fill="white" stroke="#7E7E8F"></path>
                                            <path d="M109.525 25.1767C109.813 11.6627 121.747 0.729492 136.51 0.729492C151.273 0.729492 163.207 11.6627 163.495 25.1767H109.525Z" fill="white" stroke="#7E7E8F"></path>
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
                            <p class="p-8 mb-3 mt-20">My website running 100% uptime. I'm put my 5star rating for best service *VNET INDIA* TEAM.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="whyarewe support-row whyarewe_bg_color">
        <div class="container">
            <h3 class="section-title title-white">Still unsure? Talk to our sales team & <span>
                Let them help you choose. </span></h3>
            <div class="text-center text-white" data-aos="fade-down">We, at VNET are ready 24*7*365 to provide you with best customer support in 7 Languages. </div>
            <div class="differraea">
                <div class="whyare-text">
                    <div class="row align-items-center ml-10">
                        <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12  order-2 order-lg-1">
                            <div class="row">
                                    <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12 col-12 text-center"
                                        data-aos="fade-down" data-aos-duration="2000">
                                        <div class="support-col match-height-item">
                                            <a href="#">
                                                <i class="mi-ic_fluent_call_exclamation_20_filled" ></i>
                                                <h4><span class="text-capitalize">  On Call Support</span>
                                                </h4>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12 col-12 text-center"
                                        data-aos="fade-down" data-aos-duration="2000">
                                        <div class="support-col match-height-item">
                                            <a href="#">
                                                <i class="mi-ic_fluent_mail_unread_16_regular" ></i>
                                                <h4><span class="text-capitalize"> Email Support</span>
                                                </h4>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12 col-12 text-center"
                                        data-aos="fade-down" data-aos-duration="2000">
                                        <div class="support-col match-height-item">
                                            <a href="#">
                                                <i class="mi-whatsapp1" ></i>
                                                <h4><span class="text-capitalize"> Whatsapp Support</span>
                                                </h4>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12 col-12 text-center"
                                        data-aos="fade-down" data-aos-duration="2000">
                                        <div class="support-col match-height-item">
                                            <a href="#">
                                                <i class="mi-easel2-fill" ></i>
                                                <h4><span class="text-capitalize"> Ticketing Support</span>
                                                </h4>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12 col-12 text-center"
                                        data-aos="fade-down" data-aos-duration="2000">
                                        <div class="support-col match-height-item">
                                            <a href="#">
                                                <i class="mi-airplay1" ></i>
                                                <h4><span class="text-capitalize"> Remote Support</span>
                                                </h4>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12 col-12 text-center"
                                        data-aos="fade-down" data-aos-duration="2000">
                                        <div class="support-col match-height-item">
                                            <a href="#">
                                                <i class="mi-user" ></i>
                                                <h4><span class="text-capitalize"> Account manager</span>
                                                </h4>
                                            </a>
                                        </div>
                                    </div>
                                    <a href="callto:9313001199"><p class="text-white mt-5" style="font-size:121%">Click Here to connect with our Sales Team On Call.</p></a>
                            </div>
                        </div>
                        <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12  order-1 order-lg-2 support_img_div">
                            <img src="{{ asset('web/vnet/images/support_customer_care.png') }}" alt="#"
                                data-aos="fade-left" data-aos-duration="2000">
                            {{-- <img src="{{ $app_url }}/menu/assets/images/bge-1.png" alt="#"
                                data-aos="fade-left" data-aos-duration="2000"> --}}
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
                    <h3 class="section-title">Proudly Hosting Over <span> 70,000</span> Since 2010. <br>Serving <span> 1400+ </span>Clients PAN India.</h3>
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
                            <h6 class="mb-0 mt-3 text_color">Affiliate</h6>
                        </a>
                    </li>
                    <li>
                        <a href="#tab_2" data-bs-toggle="tab" class="text-center bg-white d-none rounded" aria-selected="false" tabindex="-1" role="tab">
                            <i class="mi-coin" style="font-size: 25px;"></i>
                            <h6 class="mb-0 mt-3 text_color">Reseller</h6>
                        </a>
                    </li>
                    <li>
                        <a href="#tab_3" data-bs-toggle="tab" class="text-center bg-white rounded" aria-selected="false" tabindex="-1" role="tab">
                            <i class="mi-coin" style="font-size: 25px;"></i>
                            <h6 class="mb-0 mt-3 text_color">Refer n Earn</h6>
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

<!-- main body Ends start -->
<!-- changeable -->
@include('web.vnet.footer')
@include('web.vnet.vnet-script')
@include('web.custom.custom-script')

<!-- changeable ends -->
