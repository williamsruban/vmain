<?php
use App\Http\Controllers\StaticController;
use App\Models\OfferFeature;

    $seoData = StaticController::fetchAllContent(new OfferFeature(), 'SEO', 'offer');
?>
@foreach ($seoData as $seo)
    @if ($seo !== null)
        <x-page-open title="{{ $seo->title }}"  description="{{ $seo->desc }}" image="" url="https://vnetindia.com/"/>
    @else
        <x-page-open
        title="OFFER | VNETINDIA"
        description=""
        image=""
        url="https://vnetindia.com/"
        />
    @endif
@endforeach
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
     .incorporatesbox img{
        width:70%;
        height: 70%;
        margin-left: 0px;
        margin-bottom: 15px;
     }
     .incorporatesbox h3{
        font-weight: 600;
     }
     .incorporatesbox {
        padding: 30px 30px 10px 30px;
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
<section class="technical_specifications" style="background:#03234d;">
    <div class="container">
        <div class="white-text">
            <h3 class="text-white section-title" data-aos="fade-up"><span>OFFERS</span></h3>
            <p class="text-center">
                You can provide detailed information about the offer, its benefits, and any terms and conditions.
            </p>
        </div>
        <div class="standard-features-row">
            <div class="row pt-5 row_gap">
                @foreach ($data as $key => $item)
                    @if( $item->status == 'active')
                    <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12 col-12 tech_mb" data-aos="fade-up"
                    data-aos-duration="1000">
                        <div class="incorporatesbox shadow match-height-item Programs_mt">
                                <img src="{{ asset('web/images/offers/' . $item->offer_image) }}" alt=" #">
                                <h3 class="text-center text-capitalize">{{ $item->offer }}</h3>
                        </div>
                    </div>
                    @endif
                @endforeach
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
                                            <i class="mi-ic_fluent_call_exclamation_20_filled" style=""></i>
                                            <h4><span class="text-capitalize">  On Call Support</span>
                                            </h4>
                                        </a>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12 col-12 text-center"
                                    data-aos="fade-down" data-aos-duration="2000">
                                    <div class="support-col match-height-item">
                                        <a href="#">
                                            <i class="mi-ic_fluent_mail_unread_16_regular" style=""></i>
                                            <h4><span class="text-capitalize"> Email Support</span>
                                            </h4>
                                        </a>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12 col-12 text-center"
                                    data-aos="fade-down" data-aos-duration="2000">
                                    <div class="support-col match-height-item">
                                        <a href="#">
                                            <i class="mi-whatsapp1" style=""></i>
                                            <h4><span class="text-capitalize"> Whatsapp Support</span>
                                            </h4>
                                        </a>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12 col-12 text-center"
                                    data-aos="fade-down" data-aos-duration="2000">
                                    <div class="support-col match-height-item">
                                        <a href="#">
                                            <i class="mi-easel2-fill" style=""></i>
                                            <h4><span class="text-capitalize"> Ticketing Support</span>
                                            </h4>
                                        </a>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12 col-12 text-center"
                                    data-aos="fade-down" data-aos-duration="2000">
                                    <div class="support-col match-height-item">
                                        <a href="#">
                                            <i class="mi-airplay1" style=""></i>
                                            <h4><span class="text-capitalize"> Remote Support</span>
                                            </h4>
                                        </a>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12 col-12 text-center"
                                    data-aos="fade-down" data-aos-duration="2000">
                                    <div class="support-col match-height-item">
                                        <a href="#">
                                            <i class="mi-user" style=""></i>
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
                    </div>
                </div>
            </div>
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

<!-- main body Ends start -->
<!-- changeable -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.matchHeight/0.7.2/jquery.matchHeight-min.js"></script>
<script>
    jQuery.noConflict();
    (function($) {
        $(document).ready(function() {
            $('.match-height-item').matchHeight();
        });
    })(jQuery);
    $('#faq_toggle_section').hide();
    $('#faq_toggle_button').click(function() {
        $('#faq_toggle_section').slideToggle();
    });
</script>

<!-- main body Ends start -->
<!-- changeable -->
@include('web.vnet.footer')
@include('web.vnet.vnet-script')
@include('web.custom.custom-script')

<!-- changeable ends -->

<!-- changeable ends -->
