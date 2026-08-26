<?php

use App\Http\Controllers\StaticController;
use App\Models\PrivateFeature;

$products = StaticController::fetchAllContent(new PrivateFeature(), 'PRODUCT');
$features = StaticController::fetchAllContent(new PrivateFeature(), 'FEATURE');
$techs = StaticController::fetchAllContent(new PrivateFeature(), 'CPANEL');
$addons = StaticController::fetchAllContent(new PrivateFeature(), 'ADDON');
$promises = StaticController::fetchAllContent(new PrivateFeature(), 'PROMISE');
$testims = StaticController::fetchAllContent(new PrivateFeature(), 'TESTIM');

$supports = StaticController::fetchAllContent(new PrivateFeature(), 'SUPPORT');
$includes = StaticController::fetchAllContent(new PrivateFeature(), 'INCLUDE');
$success = StaticController::fetchAllContent(new PrivateFeature(), 'SUCCESS');
$seoData = StaticController::fetchAllContent(new PrivateFeature(), 'SEO');
$faqs = StaticController::fetchFaqs('PRIVATE');
$sliders = StaticController::fetchSliders('PRIVATE');

$plans = StaticController::fetchplan($slug);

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

<!-- changeable -->

@include('web.custom.custom-link')


<!-- changeable -->
@include('web.vnet.vnet-links')
@include('web.vnet.navbar-new
')

<!-- banner area start -->
<section class="banner-main" style="background-image: url('{{ asset('web/images/private-bg.png') }}')">
    <div class="banner-div">
        <div class="container">
            <div class="row banner_slider">
                <div class="col-md-6 col-lg-6 col-12">
                    <div class="breadcrum">
                        <ul>
                            <li><a href="index.html">Home</a></li>
                            <li><a href="">/</a></li>
                            <li><a href="javascript:void(0);">linux dedicated server</a></li>
                        </ul>
                    </div>
                    <h1 class="main-heading text-white">linux dedicated server</h1>
                    <p class="justify-text text-white">Consequatur rerum libero illum occaecati dolorem. Et
                        asperiores debitis ea quos. Vero sint distinctio illum placeat officia. Aut quaerat iure
                        nihil.</p>
                    <a type="button" class="btn btn-primary reseller-btn">Compare plan</a>
                </div>
                <div class="col-md-6 col-lg-6 col-12">
                    <div class="breadcrum">
                        <ul>
                            <li><a href="index.html">Home</a></li>
                            <li><a href="">/</a></li>
                            <li><a href="javascript:void(0);">linux dedicated server</a></li>
                        </ul>
                    </div>
                    <h1 class="main-heading text-white">linux dedicated server</h1>
                    <p class="justify-text text-white">Consequatur rerum libero illum occaecati dolorem. Et
                        asperiores debitis ea quos. Vero sint distinctio illum placeat officia. Aut quaerat iure
                        nihil.</p>
                    <a type="button" class="btn btn-primary reseller-btn">Compare plan</a>
                </div>
                <div class="col-md-6 col-lg-6 col-12">
                    <div class="breadcrum">
                        <ul>
                            <li><a href="index.html">Home</a></li>
                            <li><a href="">/</a></li>
                            <li><a href="javascript:void(0);">linux dedicated server</a></li>
                        </ul>
                    </div>
                    <h1 class="main-heading text-white">linux dedicated server</h1>
                    <p class="justify-text text-white">Consequatur rerum libero illum occaecati dolorem. Et
                        asperiores debitis ea quos. Vero sint distinctio illum placeat officia. Aut quaerat iure
                        nihil.</p>
                    <a type="button" class="btn btn-primary reseller-btn">Compare plan</a>
                </div>
            </div>
        </div>
    </div>

</section>


<!-- banner area stop -->


<!-- about area start -->

<div id="private-about" class="about-us-area ">
    <div class="container">
        <div class="row text-center">
            <div class="col-12">
                <h2 class="main-heading">What More We <span>Offer</span></h2>
                <p class="para">We meet everyone’s business and professional needs! Yes, we got you covered whether
                    you are a web developer, a designer, or an administrator. Choose from the lineup of solutions.</p>
            </div>
        </div>
        <div class="row align-items-center">
            <div class="col-lg-6 order-lg-1 order-2">
                <div class="about-us-wrap">
                    <div class="section-title ">
                        <h3>Backup <span>Solutions </span> </h3>
                        <p class="para">We meet everyone’s business and professional needs! Yes, we got you covered
                            whether you are a web developer, a designer, or an administrator. Choose from the lineup of
                            solutions.</p>
                    </div>

                    <div class="about-us-content">
                        <p>
                            It is a long established fact that a reader will be distracted by the readable content of a
                            page when looking at its layout.
                            The point of using Lorem Ipsum is that it has a more-or-less normal distribution of
                            letters,page when looking at its layout.
                            The point of using
                        </p>
                        <p>It is a long established fact that a reader will be distracted by the readable content of a
                            page when looking at its layout.</p>
                        <ul>
                            <li>Content of a page when looking at its layout. </li>
                            <li>Content of a page when looking at its layout azer duskam. </li>
                            <li>Content of a page when looking at its layout azer</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-lg-5 offset-lg-1 order-lg-2 order-1">
                <div class="about-us-image ">
                    <img src="{{ asset('web/custom/images/private_about.png') }}" alt="">
                </div>
            </div>
        </div>
    </div>
</div>
<!--about area stop  -->

<!-- flip box area start -->


<section id="private-box">
    <div class="container">
        <div class="row text-center">
            <div class="col-12">
                <h2 class="main-heading"><span> Our </span> Popular Products</h2>
                <p class="para">Harness the potential of our servers and get the absolute privilege of
                    state-of-the-art hardware resources, complete server control,
                    and flawless maintenance. Get a blazing fast hosting experience at an unbeatable price!</p>
            </div>
        </div>
        <div class="services-box">


            <div class="service">
                <div class="flip-box">
                    <div class="flip-box-inner">
                        <div class="flip-box-front">
                            <img src="https://i.ibb.co/KXXzgvm/greeting-card.png">
                            <h2>Front Side</h2>
                        </div>
                        <div class="flip-box-back">
                            <p>We provide unique gifting ideas & products that will have a long-lasting impact on
                                customers.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="service">
                <div class="flip-box">
                    <div class="flip-box-inner">
                        <div class="flip-box-front">
                            <img src="https://i.ibb.co/KXXzgvm/greeting-card.png">
                            <h2>Front Side</h2>
                        </div>
                        <div class="flip-box-back">
                            <p>We provide unique gifting ideas & products that will have a long-lasting impact on
                                customers.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="service">
                <div class="flip-box">
                    <div class="flip-box-inner">
                        <div class="flip-box-front">
                            <img src="https://i.ibb.co/KXXzgvm/greeting-card.png">
                            <h2>Front Side</h2>
                        </div>
                        <div class="flip-box-back">
                            <p>We provide unique gifting ideas & products that will have a long-lasting impact on
                                customers.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="service">
                <div class="flip-box">
                    <div class="flip-box-inner">
                        <div class="flip-box-front">
                            <img src="https://i.ibb.co/KXXzgvm/greeting-card.png">
                            <h2>Front Side</h2>
                        </div>
                        <div class="flip-box-back">
                            <p>We provide unique gifting ideas & products that will have a long-lasting impact on
                                customers.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="service">
                <div class="flip-box">
                    <div class="flip-box-inner">
                        <div class="flip-box-front">
                            <img src="https://i.ibb.co/KXXzgvm/greeting-card.png">
                            <h2>Front Side</h2>
                        </div>
                        <div class="flip-box-back">
                            <p>We provide unique gifting ideas & products that will have a long-lasting impact on
                                customers.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="service">
                <div class="flip-box">
                    <div class="flip-box-inner">
                        <div class="flip-box-front">
                            <img src="https://i.ibb.co/KXXzgvm/greeting-card.png">
                            <h2>Front Side</h2>
                        </div>
                        <div class="flip-box-back">
                            <p>We provide unique gifting ideas & products that will have a long-lasting impact on
                                customers.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="service">
                <div class="flip-box">
                    <div class="flip-box-inner">
                        <div class="flip-box-front">
                            <img src="https://i.ibb.co/KXXzgvm/greeting-card.png">
                            <h2>Front Side</h2>
                        </div>
                        <div class="flip-box-back">
                            <p>We provide unique gifting ideas & products that will have a long-lasting impact on
                                customers.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="service">
                <div class="flip-box">
                    <div class="flip-box-inner">
                        <div class="flip-box-front">
                            <img src="https://i.ibb.co/KXXzgvm/greeting-card.png">
                            <h2>Front Side</h2>
                        </div>
                        <div class="flip-box-back">
                            <p>We provide unique gifting ideas & products that will have a long-lasting impact on
                                customers.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</section>


<!-- flip box area stop -->

<!-- cloud pricing area start -->

<section id="cloud-pricing" class="demo">
    <div class="container">
        <div class="row text-center">
            <div class="col-12">
                <h2 class="main-heading">About <span> cloud hosting </span> plan</h2>
                <p class="para">Lorem ipsum dolor sit amet consectetur adipisicing elit. Eum, asperiores.</p>
            </div>
        </div>
        <div class="row cloud-pricing-slider">
            <div class="col-md-3 col-sm-12">
                <div class="pricingTable">
                    <div class="pricingTable-header">
                        <i class="fa fa-adjust"></i>
                        <div class="price-value"> $10.00 <span class="month">per month</span> </div>
                    </div>
                    <select class="form-select" aria-label="Default select example">
                        <option selected>Open this select menu</option>
                        <option value="1">1 Year(s) at 2230.2/- INR</option>
                        <option value="2">2 Year(s) at 4014.36/- INR</option>
                        <option value="3">3 Year(s) at 5017.95/- INR</option>
                    </select>
                    <h3 class="heading">Standard</h3>

                    <div class="pricing-content">
                        <ul>
                            <li><b>50GB</b> Disk Space</li>
                            <li><b>50</b> Email Accounts</li>
                            <li><b>50GB</b> Monthly Bandwidth</li>
                            <li><b>10</b> subdomains</li>
                            <li><b>15</b> Domains</li>
                        </ul>
                    </div>
                    <div class="accordion-div accordion-fix">
                        <button class="accordion">View Key Features</button>
                        <div class="accordion-content">
                            <p>
                                Lorem ipsum dolor sit amet.
                            </p>
                        </div>

                        <button class="accordion">View Additional Features</button>
                        <div class="accordion-content">
                            <p>
                                Lorem ipsum dolor sit amet.
                            </p>
                        </div>

                        <button class="accordion">View resource Limits</button>
                        <div class="accordion-content">
                            <p>
                                Lorem ipsum dolor sit amet.
                            </p>
                        </div>
                    </div>
                    <div class="pricingTable-btn">
                        <div class="pricingTable-signup">
                            <a href="javascript:void(0)" class="order-btn">Order Now</a>
                        </div>

                        <div class="d-flex justify-content-between pricingTable-signup">
                            <a href="javascript:void(0)" class="mr-10">Compare</a>
                            <a href="javascript:void(0)">Wishlist</a>

                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3 col-sm-12">
                <div class="pricingTable green">
                    <div class="pricingTable-header">
                        <i class="fa fa-briefcase"></i>
                        <div class="price-value"> $20.00 <span class="month">per month</span> </div>
                    </div>
                    <select class="form-select" aria-label="Default select example">
                        <option selected>Open this select menu</option>
                        <option value="1">1 Year(s) at 2230.2/- INR</option>
                        <option value="2">2 Year(s) at 4014.36/- INR</option>
                        <option value="3">3 Year(s) at 5017.95/- INR</option>
                    </select>
                    <h3 class="heading">Business</h3>
                    <div class="pricing-content">
                        <ul>
                            <li><b>60GB</b> Disk Space</li>
                            <li><b>60</b> Email Accounts</li>
                            <li><b>60GB</b> Monthly Bandwidth</li>
                            <li><b>15</b> subdomains</li>
                            <li><b>20</b> Domains</li>
                        </ul>
                    </div>
                    <div class="accordion-div">
                        <button class="accordion accordion2">View Key Features</button>
                        <div class="accordion-content">
                            <p>
                                Lorem ipsum dolor sit amet.
                            </p>
                        </div>

                        <button class="accordion">View Additional Features</button>
                        <div class="accordion-content">
                            <p>
                                Lorem ipsum dolor sit amet.
                            </p>
                        </div>

                        <button class="accordion">View resource Limits</button>
                        <div class="accordion-content">
                            <p>
                                Lorem ipsum dolor sit amet.
                            </p>
                        </div>
                    </div>
                    <div class="pricingTable-btn">
                        <div class="pricingTable-signup">
                            <a href="javascript:void(0)" class="order-btn">Order Now</a>
                        </div>

                        <div class="d-flex justify-content-between pricingTable-signup">
                            <a href="javascript:void(0)" class="mr-10">Compare</a>
                            <a href="javascript:void(0)">Wishlist</a>

                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-12">
                <div class="pricingTable blue">
                    <div class="pricingTable-header">
                        <i class="fa fa-diamond"></i>
                        <div class="price-value"> $30.00 <span class="month">per month</span> </div>
                    </div>
                    <select class="form-select" aria-label="Default select example">
                        <option selected>Open this select menu</option>
                        <option value="1">1 Year(s) at 2230.2/- INR</option>
                        <option value="2">2 Year(s) at 4014.36/- INR</option>
                        <option value="3">3 Year(s) at 5017.95/- INR</option>
                    </select>
                    <h3 class="heading">Premium</h3>
                    <div class="pricing-content">
                        <ul>
                            <li><b>70GB</b> Disk Space</li>
                            <li><b>70</b> Email Accounts</li>
                            <li><b>70GB</b> Monthly Bandwidth</li>
                            <li><b>20</b> subdomains</li>
                            <li><b>25</b> Domains</li>
                        </ul>
                    </div>
                    <div class="accordion-div">
                        <button class="accordion accordion3">View Key Features</button>
                        <div class="accordion-content">
                            <p>
                                Lorem ipsum dolor sit amet.
                            </p>
                        </div>

                        <button class="accordion">View Additional Features</button>
                        <div class="accordion-content">
                            <p>
                                Lorem ipsum dolor sit amet.
                            </p>
                        </div>

                        <button class="accordion">View resource Limits</button>
                        <div class="accordion-content">
                            <p>
                                Lorem ipsum dolor sit amet.
                            </p>
                        </div>
                    </div>
                    <div class="pricingTable-btn">
                        <div class="pricingTable-signup">
                            <a href="javascript:void(0)" class="order-btn">Order Now</a>
                        </div>

                        <div class="d-flex justify-content-between pricingTable-signup">
                            <a href="javascript:void(0)" class="mr-10">Compare</a>
                            <a href="javascript:void(0)">Wishlist</a>

                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-12">
                <div class="pricingTable red">
                    <div class="pricingTable-header">
                        <i class="fa fa-cube"></i>
                        <div class="price-value"> $40.00 <span class="month">per month</span> </div>
                    </div>
                    <select class="form-select" aria-label="Default select example">
                        <option selected>Open this select menu</option>
                        <option value="1">1 Year(s) at 2230.2/- INR</option>
                        <option value="2">2 Year(s) at 4014.36/- INR</option>
                        <option value="3">3 Year(s) at 5017.95/- INR</option>
                    </select>
                    <h3 class="heading">Extra</h3>
                    <div class="pricing-content">
                        <ul>
                            <li><b>80GB</b> Disk Space</li>
                            <li><b>80</b> Email Accounts</li>
                            <li><b>80GB</b> Monthly Bandwidth</li>
                            <li><b>25</b> subdomains</li>
                            <li><b>30</b> Domains</li>
                        </ul>
                    </div>
                    <div class="accordion-div">
                        <button class="accordion accordion4">View Key Features</button>
                        <div class="accordion-content">
                            <p>
                                Lorem ipsum dolor sit amet.
                            </p>
                        </div>

                        <button class="accordion">View Additional Features</button>
                        <div class="accordion-content">
                            <p>
                                Lorem ipsum dolor sit amet.
                            </p>
                        </div>

                        <button class="accordion">View resource Limits</button>
                        <div class="accordion-content">
                            <p>
                                Lorem ipsum dolor sit amet.
                            </p>
                        </div>
                    </div>
                    <div class="pricingTable-btn">
                        <div class="pricingTable-signup">
                            <a href="javascript:void(0)" class="order-btn">Order Now</a>
                        </div>

                        <div class="d-flex justify-content-between pricingTable-signup">
                            <a href="javascript:void(0)" class="mr-10">Compare</a>
                            <a href="javascript:void(0)">Wishlist</a>

                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="pricingTable">
                    <div class="pricingTable-header">
                        <i class="fa fa-adjust"></i>
                        <div class="price-value"> $10.00 <span class="month">per month</span> </div>
                    </div>
                    <select class="form-select" aria-label="Default select example">
                        <option selected>Open this select menu</option>
                        <option value="1">1 Year(s) at 2230.2/- INR</option>
                        <option value="2">2 Year(s) at 4014.36/- INR</option>
                        <option value="3">3 Year(s) at 5017.95/- INR</option>
                    </select>
                    <h3 class="heading">Standard</h3>
                    <div class="pricing-content">
                        <ul>
                            <li><b>50GB</b> Disk Space</li>
                            <li><b>50</b> Email Accounts</li>
                            <li><b>50GB</b> Monthly Bandwidth</li>
                            <li><b>10</b> subdomains</li>
                            <li><b>15</b> Domains</li>
                        </ul>
                    </div>
                    <div class="accordion-div">
                        <button class="accordion accordion5">View Key Features</button>
                        <div class="accordion-content">
                            <p>
                                Lorem ipsum dolor sit amet.
                            </p>
                        </div>

                        <button class="accordion">View Additional Features</button>
                        <div class="accordion-content">
                            <p>
                                Lorem ipsum dolor sit amet.
                            </p>
                        </div>

                        <button class="accordion">View resource Limits</button>
                        <div class="accordion-content">
                            <p>
                                Lorem ipsum dolor sit amet.
                            </p>
                        </div>
                    </div>
                    <div class="pricingTable-btn">
                        <div class="pricingTable-signup">
                            <a href="javascript:void(0)" class="order-btn">Order Now</a>
                        </div>

                        <div class="d-flex justify-content-between pricingTable-signup">
                            <a href="javascript:void(0)" class="mr-10">Compare</a>
                            <a href="javascript:void(0)">Wishlist</a>

                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3 col-sm-6">
                <div class="pricingTable green">
                    <div class="pricingTable-header">
                        <i class="fa fa-briefcase"></i>
                        <div class="price-value"> $20.00 <span class="month">per month</span> </div>
                    </div>
                    <select class="form-select" aria-label="Default select example">
                        <option selected>Open this select menu</option>
                        <option value="1">1 Year(s) at 2230.2/- INR</option>
                        <option value="2">2 Year(s) at 4014.36/- INR</option>
                        <option value="3">3 Year(s) at 5017.95/- INR</option>
                    </select>
                    <h3 class="heading">Business</h3>
                    <div class="pricing-content">
                        <ul>
                            <li><b>60GB</b> Disk Space</li>
                            <li><b>60</b> Email Accounts</li>
                            <li><b>60GB</b> Monthly Bandwidth</li>
                            <li><b>15</b> subdomains</li>
                            <li><b>20</b> Domains</li>
                        </ul>
                    </div>
                    <div class="accordion-div">
                        <button class="accordion accordion5">View Key Features</button>
                        <div class="accordion-content">
                            <p>
                                Lorem ipsum dolor sit amet.
                            </p>
                        </div>

                        <button class="accordion">View Additional Features</button>
                        <div class="accordion-content">
                            <p>
                                Lorem ipsum dolor sit amet.
                            </p>
                        </div>

                        <button class="accordion">View resource Limits</button>
                        <div class="accordion-content">
                            <p>
                                Lorem ipsum dolor sit amet.
                            </p>
                        </div>
                    </div>
                    <div class="pricingTable-btn">
                        <div class="pricingTable-signup">
                            <a href="javascript:void(0)" class="order-btn">Order Now</a>
                        </div>

                        <div class="d-flex justify-content-between pricingTable-signup">
                            <a href="javascript:void(0)" class="mr-10">Compare</a>
                            <a href="javascript:void(0)">Wishlist</a>

                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="pricingTable blue">
                    <div class="pricingTable-header">
                        <i class="fa fa-diamond"></i>
                        <div class="price-value"> $30.00 <span class="month">per month</span> </div>
                    </div>
                    <select class="form-select" aria-label="Default select example">
                        <option selected>Open this select menu</option>
                        <option value="1">1 Year(s) at 2230.2/- INR</option>
                        <option value="2">2 Year(s) at 4014.36/- INR</option>
                        <option value="3">3 Year(s) at 5017.95/- INR</option>
                    </select>
                    <h3 class="heading">Premium</h3>
                    <div class="pricing-content">
                        <ul>
                            <li><b>70GB</b> Disk Space</li>
                            <li><b>70</b> Email Accounts</li>
                            <li><b>70GB</b> Monthly Bandwidth</li>
                            <li><b>20</b> subdomains</li>
                            <li><b>25</b> Domains</li>
                        </ul>
                    </div>
                    <div class="accordion-div">
                        <button class="accordion accordion6">View Key Features</button>
                        <div class="accordion-content">
                            <p>
                                Lorem ipsum dolor sit amet.
                            </p>
                        </div>

                        <button class="accordion">View Additional Features</button>
                        <div class="accordion-content">
                            <p>
                                Lorem ipsum dolor sit amet.
                            </p>
                        </div>

                        <button class="accordion">View resource Limits</button>
                        <div class="accordion-content">
                            <p>
                                Lorem ipsum dolor sit amet.
                            </p>
                        </div>
                    </div>
                    <div class="pricingTable-btn">
                        <div class="pricingTable-signup">
                            <a href="javascript:void(0)" class="order-btn">Order Now</a>
                        </div>

                        <div class="d-flex justify-content-between pricingTable-signup">
                            <a href="javascript:void(0)" class="mr-10">Compare</a>
                            <a href="javascript:void(0)">Wishlist</a>

                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="pricingTable red">
                    <div class="pricingTable-header">
                        <i class="fa fa-cube"></i>
                        <div class="price-value"> $40.00 <span class="month">per month</span> </div>
                    </div>
                    <select class="form-select" aria-label="Default select example">
                        <option selected>Open this select menu</option>
                        <option value="1">1 Year(s) at 2230.2/- INR</option>
                        <option value="2">2 Year(s) at 4014.36/- INR</option>
                        <option value="3">3 Year(s) at 5017.95/- INR</option>
                    </select>
                    <h3 class="heading">Extra</h3>
                    <div class="pricing-content">
                        <ul>
                            <li><b>80GB</b> Disk Space</li>
                            <li><b>80</b> Email Accounts</li>
                            <li><b>80GB</b> Monthly Bandwidth</li>
                            <li><b>25</b> subdomains</li>
                            <li><b>30</b> Domains</li>
                        </ul>
                    </div>
                    <div class="accordion-div">
                        <button class="accordion accordion7">View Key Features</button>
                        <div class="accordion-content">
                            <p>
                                Lorem ipsum dolor sit amet.
                            </p>
                        </div>

                        <button class="accordion">View Additional Features</button>
                        <div class="accordion-content">
                            <p>
                                Lorem ipsum dolor sit amet.
                            </p>
                        </div>

                        <button class="accordion">View resource Limits</button>
                        <div class="accordion-content">
                            <p>
                                Lorem ipsum dolor sit amet.
                            </p>
                        </div>
                    </div>
                    <div class="pricingTable-btn">
                        <div class="pricingTable-signup">
                            <a href="javascript:void(0)" class="order-btn">Order Now</a>
                        </div>

                        <div class="d-flex justify-content-between pricingTable-signup">
                            <a href="javascript:void(0)" class="mr-10">Compare</a>
                            <a href="javascript:void(0)">Wishlist</a>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- cloud pricing area stop -->

<!--  area start -->




<!--  area stop -->

<!-- why-choose-vnet area start -->
<!-- <section id="why-choose-vnet" class="why_choose">
    <div class="container">
        <div class="row">
            <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                <div class="why_choose_head">
                    <h1>Our<span> Cpanels </span>includes</h1>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-sm-4 col-md-4 col-lg-4 col-xl-4 top">
                <div class="text-down">
                    <img src="https://images.unsplash.com/photo-1620327086389-d8b0c2357e94?ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&ixlib=rb-1.2.1&auto=format&fit=crop&w=947&q=80"
                        alt="PN">
                    <div class="textbox">
                        <p class="details">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod
                            tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis ...</p>
                        <p class="view-more"><a href="javascript:void(0)"><button class="btn-success btn btn-sm">View More</button></a>
                        </p>
                        <p class="text">Lorem ipsum dolor</p>
                    </div>
                </div>
            </div>

            <div class="col-sm-4 col-md-4 col-lg-4 col-xl-4 top">
                <div class="text-down">
                    <img src="https://images.unsplash.com/photo-1498568715259-5c1dc96aa8e7?ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&ixlib=rb-1.2.1&auto=format&fit=crop&w=1050&q=80"
                        alt="PN">
                    <div class="textbox">
                        <p class="details">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod
                            tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis ...</p>
                        <p class="view-more"><a href="javascript:void(0)"><button class="btn-success btn btn-sm">View More</button></a>
                        </p>
                        <p class="text">Lorem ipsum dolor</p>
                    </div>
                </div>
            </div>

            <div class="col-sm-4 col-md-4 col-lg-4 col-xl-4 top">
                <div class="text-down">
                    <img src="https://images.unsplash.com/photo-1619804751098-fdb088171d89?ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&ixlib=rb-1.2.1&auto=format&fit=crop&w=925&q=80"
                        alt="PN">
                    <div class="textbox">
                        <p class="details">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod
                            tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis ...</p>
                        <p class="view-more"><a href="javascript:void(0)"><button class="btn-success btn btn-sm">View More</button></a>
                        </p>
                        <p class="text">Lorem ipsum dolor</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-sm-4 col-md-4 col-lg-4 col-xl-4 top">
                <div class="text-down">
                    <img src="https://images.unsplash.com/photo-1511102183964-65e900cd6a62?ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&ixlib=rb-1.2.1&auto=format&fit=crop&w=1050&q=80"
                        alt="PN">
                    <div class="textbox">
                        <p class="details">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod
                            tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis ...</p>
                        <p class="view-more"><a href="javascript:void(0)"><button class="btn-success btn btn-sm">View More</button></a>
                        </p>
                        <p class="text">Lorem ipsum dolor</p>
                    </div>
                </div>
            </div>
            <div class="col-sm-4 col-md-4 col-lg-4 col-xl-4 top">
                <div class="text-down">
                    <img src="https://images.unsplash.com/photo-1509376642819-55dd03bd83a8?ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&ixlib=rb-1.2.1&auto=format&fit=crop&w=1050&q=80"
                        alt="PN">
                    <div class="textbox">
                        <p class="details">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod
                            tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis ...</p>
                        <p class="view-more"><a href="javascript:void(0)"><button class="btn-success btn btn-sm">View More</button></a>
                        </p>
                        <p class="text">Lorem ipsum dolor</p>
                    </div>
                </div>
            </div>
            <div class="col-sm-4 col-md-4 col-lg-4 col-xl-4 top">
                <div class="text-down">
                    <img src="https://images.unsplash.com/photo-1591035903277-22dbaf845677?ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&ixlib=rb-1.2.1&auto=format&fit=crop&w=1051&q=80"
                        alt="PN">
                    <div class="textbox">
                        <p class="details">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod
                            tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis ...</p>
                        <p class="view-more"><a href="javascript:void(0)"><button class="btn-success btn btn-sm">View More</button></a>
                        </p>
                        <p class="text">Lorem ipsum dolor</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section> -->

<!-- why-choose-vnet area stop -->
<!-- featured area start -->
<section id="cloud-feature" class="private-cloud-feature">
    <div class="container">
        <div class="services-container">
            <div class="inner-width">
                <h1 class="services-title">What Makes Our <span>Hosting Best</span> </h1>
                <p class="para text-center">VNET has been a significant player in the hosting industry for more than 10
                    years. Hence, our tech team has developed a sharp tech acumen into your business needs and offers
                    you a holistic solution tailored to your requirements.</p>
                <div class="services-border"></div>
                <div class="services-content">
                    <a href="javascript:void(0)" class="services-content--box">
                        <div class="services-content__icon">
                            <i class="fas fa-file-pdf"></i>
                        </div>
                        <div class="services-content__title">
                            Convert PDF to HTML-CSS
                        </div>
                        <div class="services-content__desc">
                            Lorem ipsum dolor sit amet, consectetur adipiscing elit. Duis in consequat justo. Aenean non
                            suscipit eros, vitae hendrerit quam. Nulla facilisi. Nulla placerat ultricies lectus, vel
                            interdum lacus elementum eu.
                        </div>
                    </a>
                    <a class="services-content--box">
                        <div class="services-content__icon">
                            <i class="fas fa-paint-brush"></i>
                        </div>
                        <div class="services-content__title">
                            Web Design
                        </div>
                        <div class="services-content__desc">
                            Lorem ipsum dolor sit amet, consectetur adipiscing elit. Duis in consequat justo. Aenean non
                            suscipit eros, vitae hendrerit quam. Nulla facilisi. Nulla placerat ultricies lectus, vel
                            interdum lacus elementum eu.
                        </div>
                    </a>
                    <a class="services-content--box">
                        <div class="services-content__icon">
                            <i class="fas fa-code"></i>
                        </div>
                        <div class="services-content__title">
                            Web Development
                        </div>
                        <div class="services-content__desc">
                            Lorem ipsum dolor sit amet, consectetur adipiscing elit. Duis in consequat justo. Aenean non
                            suscipit eros, vitae hendrerit quam. Nulla facilisi. Nulla placerat ultricies lectus, vel
                            interdum lacus elementum eu.
                        </div>
                    </a>
                    <a class="services-content--box">
                        <div class="services-content__icon">
                            <i class="fas fa-stream"></i>
                        </div>
                        <div class="services-content__title">
                            Responsive Design
                        </div>
                        <div class="services-content__desc">
                            Lorem ipsum dolor sit amet, consectetur adipiscing elit. Duis in consequat justo. Aenean non
                            suscipit eros, vitae hendrerit quam. Nulla facilisi. Nulla placerat ultricies lectus, vel
                            interdum lacus elementum eu.
                        </div>
                    </a>
                    <a class="services-content--box">
                        <div class="services-content__icon">
                            <i class="fas fa-edit"></i>
                        </div>
                        <div class="services-content__title">
                            Customize and Edit Sections
                        </div>
                        <div class="services-content__desc">
                            Lorem ipsum dolor sit amet, consectetur adipiscing elit. Duis in consequat justo. Aenean non
                            suscipit eros, vitae hendrerit quam. Nulla facilisi. Nulla placerat ultricies lectus, vel
                            interdum lacus elementum eu.
                        </div>
                    </a>
                    <a class="services-content--box">
                        <div class="services-content__icon">
                            <i class="fas fa-bug"></i>
                        </div>
                        <div class="services-content__title">
                            Debug and Fix Sections
                        </div>
                        <div class="services-content__desc">
                            Lorem ipsum dolor sit amet, consectetur adipiscing elit. Duis in consequat justo. Aenean non
                            suscipit eros, vitae hendrerit quam. Nulla facilisi. Nulla placerat ultricies lectus, vel
                            interdum lacus elementum eu.
                        </div>
                    </a>
                </div>


            </div>
        </div>
    </div>
</section>

<!-- featured area stop -->



<!-- 8.	ADDOn Section area start -->


<section id="Technical-Specification-2" class="Technical-cloud">
    <div class="container">
        <div class="agenda">
            <div class="agenda-top">
                <h2>Standard Addon Features </h2>
                <ul>
                    <li><button class="active">Day 1, June 15</button></li>
                    <li><button>Day 1, June 15</button></li>
                    <li><button>Day 1, June 15</button></li>
                </ul>
            </div>
            <div class="agenda-down">
                <div class="reception">

                    <div class="reception-text">
                        <h2>Celebratory Reception</h2>
                        <p>Enjoy a live acoustic guitar performance by Tim Bond and an inventive, multi-course
                            dinner menu curated by Top Chef Masters alum, Chef Monica Pope.…</p>
                    </div>
                </div>

                <div class="reception">

                    <div class="reception-text">
                        <div class="reception-down">
                            <div class="reception-left">
                                <h2>CONFERENCE OPENING</h2>
                                <h3>David Humber, CEO - DSS</h3>
                            </div>
                            <div class="reception-right">
                                <ul>
                                    <li><img src="images/circle.png" alt="none"></li>
                                    <li><img src="images/circle.png" alt="none"></li>
                                </ul>
                            </div>
                        </div>
                        <p>Pride &amp; Predudice: developing a three-year, three-continent, multichannel marketing
                            campaign with global reach yet taking account of local and regional sensitivities </p>
                        <h4>Room No - 04</h4>
                    </div>
                </div>

                <div class="reception">

                    <div class="reception-text">
                        <h2>Celebratory Reception</h2>
                        <p>Enjoy a live acoustic guitar performance by Tim Bond and an inventive, multi-course
                            dinner menu curated by Top Chef Masters alum, Chef Monica Pope.…</p>
                        <h5>David Humber, Marketing Director, Digital Engagement, The Economist</h5>
                    </div>
                </div>

                <div class="reception">

                    <div class="reception-text">
                        <h2>Main Stage Panel Discussions</h2>
                        <p>Pride &amp; Predudice: developing a three-year, three-continent, multichannel marketing
                            campaign with global reach yet taking account of local and regional sensitivities
                        </p>

                    </div>
                </div>

                <div class="reception">

                    <div class="reception-text">
                        <h2>Celebratory Reception</h2>
                        <p>Enjoy a live acoustic guitar performance by Tim Bond and an inventive, multi-course
                            dinner menu curated by Top Chef Masters alum, Chef Monica Pope.…</p>
                        <h5>David Humber, Marketing Director, Digital Engagement, The Economist</h5>
                    </div>
                </div>

                <div class="reception">

                    <div class="reception-text">
                        <h2>Celebratory Reception</h2>
                        <p>Enjoy a live acoustic guitar performance by Tim Bond and an inventive, multi-course
                            dinner menu curated by Top Chef Masters alum, Chef Monica Pope.…</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 	ADDOn Section area stop -->


<section id="design supoport-main" class=" expert-support-area">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-5 col-md-5 col-sm-12 text-left">
                <img src="http://localhost:8000/web/custom/images/private_lock_server.png" class="img-fluid img-none"
                    alt="support">
            </div>
            <div class="col-lg-7 col-md-7 col-sm-12 text-left">
                <div class="stats-text">
                    <div class="home-text">
                        <h3 class="main-heading mt-3 mb-3 text-white"><span class="text-yellow">Want</span> Free
                            Website Migration? We got you covered.</h3>
                        <p class="sub-heading mb-3 text-justify">Switch to VNET INdia! We, at VNET offer free website
                            migration service for all our clients. So It's easier transferring your website files from
                            your existing host to Our faster and better server. And Yes, we will do it for free and no
                            downtime of course! Do you want to inquire more about it in depth ?
                        </p>
                        <div class="expert-support-btn">
                            <a href="javascript:void(0)" class="btn support-btn">Talk to our team</a>
                        </div>
                    </div>
                </div>
            </div>



        </div>

        <section id="vnet-feature-cloud" class="feature privete-feat">
            <div class="container">
                <div class="row">
                    <div class="heading">
                        <h2 class="main-heading text-white">More to Explore</h2>
                        <p class="para">Aliqua Put A Bird On It Squid Single-Origin Coffee Nulla Assumenda.</p>
                        <div class="separator"></div>
                    </div>
                    <div class="col-md-4 col-xs-12 col-sm-4 col-lg-4">
                        <div class="feature-main">

                            <div class="feature-head">
                                <h3>Mobile Apps</h3>
                                <p>cupidatat skateboard dolor brunch food truck quinoaew nesciunt laborum eiusmod brunch
                                    3 wolf
                                    moon tempor, sunt aliqua puta bird on faucibus dolor origin coffee.</p>
                                <a href="javascript:void(0)">Learn More<i class="fa fa-angle-double-right"
                                        aria-hidden="true"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 col-xs-12 col-sm-4 col-lg-4">
                        <div class="feature-main">

                            <div class="feature-head">
                                <h3>Web Designing</h3>
                                <p>cupidatat skateboard dolor brunch food truck quinoaew nesciunt laborum eiusmod brunch
                                    3 wolf
                                    moon tempor, sunt aliqua puta bird on faucibus dolor origin coffee.</p>
                                <a href="javascript:void(0)">Learn More<i class="fa fa-angle-double-right"
                                        aria-hidden="true"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 col-xs-12 col-sm-4 col-lg-4">
                        <div class="feature-main">

                            <div class="feature-head">
                                <h3>Marketing</h3>
                                <p>cupidatat skateboard dolor brunch food truck quinoaew nesciunt laborum eiusmod brunch
                                    3 wolf
                                    moon tempor, sunt aliqua puta bird on faucibus dolor origin coffee.</p>
                                <a href="javascript:void(0)">Learn More<i class="fa fa-angle-double-right"
                                        aria-hidden="true"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

</section>


<!---- Vnet Promise Section  start-------------->
<section id="Vnet-Promise" class="service-section py-5">
    <div class="container">
        <div class="row justify-content-center py-3">
            <div class="col-md-8 col-12 text-center">
                <p class="service-main-heading">Vnet Promise</p>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 col-lg-6 col-12">
                <div class="icon-box">
                    <i class="fa fa-briefcase service-icon"></i>
                    <p class="service-title"><a href="javascript:void(0)">Lorem Ipsum</a></p>
                    <p class="service-para">Voluptatum deleniti atque corrupti quos dolores et quas molestias excepturi
                        sint occaecati cupiditate non provident</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-6 col-12 mt-4 mt-md-0">
                <div class="icon-box">
                    <i class="fa fa-clipboard service-icon"></i>
                    <p class="service-title"><a href="javascript:void(0)">Dolor Sitema</a></p>
                    <p class="service-para">Minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex
                        ea commodo consequat tarad limino ata</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-6 col-12 mt-4 mt-md-0">
                <div class="icon-box">
                    <i class="fa fa-chart-bar service-icon"></i>
                    <p class="service-title"><a href="javascript:void(0)">Sed ut perspiciatis</a></p>
                    <p class="service-para">Duis aute irure dolor in reprehenderit in voluptate velit esse cillum
                        dolore
                        eu fugiat nulla pariatur</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-6 col-12 mt-4 mt-md-0">
                <div class="icon-box">
                    <i class="fa fa-binoculars service-icon"></i>
                    <p class="service-title"><a href="javascript:void(0)">Nemo Enim</a></p>
                    <p class="service-para">Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia
                        deserunt mollit anim id est laborum</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-6 col-12 mt-4 mt-md-0">
                <div class="icon-box">
                    <i class="fa fa-cog service-icon"></i>
                    <p class="service-title"><a href="javascript:void(0)">Magni Dolore</a></p>
                    <p class="service-para">At vero eos et accusamus et iusto odio dignissimos ducimus qui blanditiis
                        praesentium voluptatum deleniti atque</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-6 col-12 mt-4 mt-md-0">
                <div class="icon-box">
                    <i class="fa fa-calendar-alt service-icon"></i>
                    <p class="service-title"><a href="javascript:void(0)">Eiusmod Tempor</a></p>
                    <p class="service-para">Et harum quidem rerum facilis est et expedita distinctio. Nam libero
                        tempore, cum soluta nobis est eligendi</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!---- Vnet promise section stop-------------->

<!-- 	Hosting Best area start -->

<section class="services section-bg" id="databese">
    <div class="container">
        <div class="row text-center">
            <div class="col-12">
                <div class="section-header">
                    <h2 class="main=heading">What Makes Our Hosting Best</h2>
                    <p class="para">VNET has been a significant player in the hosting industry for more than 10
                        years. Hence, our tech team has developed a sharp tech acumen into your business needs and
                        offers you a holistic solution tailored to your requirements.</p>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 col-lg-4">
                <div class="box">
                    <div class="icon" style="background: #000;">
                        <i class="fa fa-briefcase service-icon" style="color: #ff9933;"></i>
                    </div>

                    <h4 class="title"><a href="">Service 1</a></h4>

                    <p class="description">Laudem latine persequeris id sed, ex fabulas delectus quo. No vel partiendo
                        abhorreant vituperatoribus.</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="box">
                    <div class="icon" style="background: #000;">
                        <i class="fa fa-clipboard service-icon" style="color: #ff9933;"></i>
                    </div>

                    <h4 class="title"><a href="">Service 2</a></h4>

                    <p class="description">Laudem latine persequeris id sed, ex fabulas delectus quo. No vel partiendo
                        abhorreant vituperatoribus.</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="box">
                    <div class="icon" style="background: #000;">
                        <i class="fa fa-chart-bar service-icon" style="color: #ff9933;"></i>
                    </div>

                    <h4 class="title"><a href="">Service 3</a></h4>

                    <p class="description">Laudem latine persequeris id sed, ex fabulas delectus quo. No vel partiendo
                        abhorreant vituperatoribus.</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="box">
                    <div class="icon" style="background: #000;">
                        <i class="fa fa-binoculars service-icon" style="color: #ff9933;"></i>
                    </div>

                    <h4 class="title"><a href="">Service 4</a></h4>

                    <p class="description">Laudem latine persequeris id sed, ex fabulas delectus quo. No vel partiendo
                        abhorreant vituperatoribus.</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="box">
                    <div class="icon" style="background: #000;">
                        <i class="fa fa-cog service-icon" style="color:#ff9933;"></i>
                    </div>

                    <h4 class="title"><a href="">Service 5</a></h4>

                    <p class="description">Laudem latine persequeris id sed, ex fabulas delectus quo. No vel partiendo
                        abhorreant vituperatoribus.</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="box">
                    <div class="icon" style="background: #000;">
                        <i class="fa fa-calendar-alt service-icon" style="color: #ff9933;"></i>
                    </div>

                    <h4 class="title"><a href="">Service 6</a></h4>

                    <p class="description">Laudem latine persequeris id sed, ex fabulas delectus quo. No vel partiendo
                        abhorreant vituperatoribus.</p>
                </div>
            </div>


        </div>
    </div>
</section>

<!-- Hosting Best area stop -->

<!--VNET Features area start -->

<section id="vnet-feature-cloud" class="feature privete-feat">
    <div class="container">
        <div class="row">
            <div class="heading">
                <h2 class="main-heading">Our Cpanels Includes</h2>
                <p class="para">Aliqua Put A Bird On It Squid Single-Origin Coffee Nulla Assumenda.</p>
                <div class="separator"></div>
            </div>
            <div class="col-md-4 col-xs-12 col-sm-4 col-lg-4">
                <div class="feature-main">

                    <div class="feature-head">
                        <h3>Mobile Apps</h3>
                        <p>cupidatat skateboard dolor brunch food truck quinoaew nesciunt laborum eiusmod brunch 3 wolf
                            moon tempor, sunt aliqua puta bird on faucibus dolor origin coffee.</p>
                        <a href="javascript:void(0)">Learn More<i class="fa fa-angle-double-right"></i></a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-xs-12 col-sm-4 col-lg-4">
                <div class="feature-main">

                    <div class="feature-head">
                        <h3>Web Designing</h3>
                        <p>cupidatat skateboard dolor brunch food truck quinoaew nesciunt laborum eiusmod brunch 3 wolf
                            moon tempor, sunt aliqua puta bird on faucibus dolor origin coffee.</p>
                        <a href="javascript:void(0)">Learn More<i class="fa fa-angle-double-right"></i></a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-xs-12 col-sm-4 col-lg-4">
                <div class="feature-main">

                    <div class="feature-head">
                        <h3>Marketing</h3>
                        <p>cupidatat skateboard dolor brunch food truck quinoaew nesciunt laborum eiusmod brunch 3 wolf
                            moon tempor, sunt aliqua puta bird on faucibus dolor origin coffee.</p>
                        <a href="javascript:void(0)">Learn More<i class="fa fa-angle-double-right"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!--VNET Features area stop -->


<section id="design supoport-main" class=" expert-support-area private-support">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-7 col-md-7 col-sm-12 text-left">
                <div class="stats-text">
                    <div class="home-text">
                        <h6><small>VNET's Earning Options for You</small></h6>
                        <h3 class="main-heading mt-3 mb-3 text-white"><span class="text-yellow">Do you want to make
                            </span> <br> money on the go?</h3>
                        <p class="sub-heading mb-3 text-justify">Voluptate laboriosam voluptatem enim maiores unde
                            nobis. Quisquam ipsa consequuntur et ut et. Blanditiis hic dolor eos. Quam tempora
                            aspernatur reprehenderit ab et tenetur labore.
                        </p>

                        <div class="Choose">
                            <h2>Choose from all these options:</h2>
                            <ul>
                                <li><a href="javascript:void(0)"><i class="mi-mi-friends"></i> VNET Partner</a></li>
                                <li><a href="javascript:void(0)"><i class="mi-mi-friends"></i> VNET Partner</a></li>
                                <li><a href="javascript:void(0)"><i class="mi-mi-friends"></i> VNET Partner</a></li>
                                <li><a href="javascript:void(0)"><i class="mi-mi-friends"></i> VNET Partner</a></li>
                                <li><a href="javascript:void(0)"><i class="mi-mi-friends"></i> VNET Partner</a></li>
                                <li><a href="javascript:void(0)"><i class="mi-mi-friends"></i> VNET Partner</a></li>
                            </ul>
                        </div>
                        <div class="expert-support-btn">
                            <a href="javascript:void(0)" class="btn support-btn"> Get Started</a>
                            <a href="javascript:void(0)" class="btn support-btn Explore-btn"> Explore Plans</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-5 col-md-5 col-sm-12 text-left">
                <img src="http://localhost:8000/web/custom/images/private_support.png" class="img-fluid img-none"
                    alt="support">
            </div>


        </div>
    </div>

</section>

<!-- Client Testmonial   Section area start-->

<section id="testimonial-main-cloud">
    <div class="container">
        <div class="sd_master_wrapper">
            <div class="sdtestBg2"></div>
            <div class="sdtestBg3"></div>
            <div class="slideshow">

                <div class="content"> <!-- slide 1 -->
                    <div class="thumbnail">
                        <img src="https://i.ibb.co/hKgs8gm/profile.jpg">
                    </div>
                    <div class="btnNtxt">
                        <div class="sdAllContent">

                            <div class="sd_scroll">
                                <h1 class="sdCustomSliderHeadig">Lorem ipsum dolor sit amet consectetur adipisicing
                                    elit. Quisquam illo modi sequi cum sapiente cumque suscipit dolorem pariatur beatae,
                                    amet blanditiis quae nemo officiis non earum quasi consectetur laboriosam, hic,
                                    quaerat similique omnis voluptatibus. Sint minus officiis quisquam modi quam nemo
                                    deleniti quae, sapiente nulla quia dolore commodi ipsam quaerat.</h1>
                            </div>
                            <p class="SdClientName">John Doe</p>
                            <p class="SdClientDesc">CPF India</p>
                        </div>
                    </div>
                </div>

                <div class="content"> <!-- slide 2 -->
                    <div class="thumbnail">
                        <img src="https://i.ibb.co/hKgs8gm/profile.jpg">
                    </div>
                    <div class="btnNtxt">
                        <div class="sdAllContent">

                            <div class="sd_scroll">
                                <h1 class="sdCustomSliderHeadig">Lorem ipsum dolor sit amet consectetur adipisicing
                                    elit. Fugit ut et, quibusdam a nostrum, optio sint quis minus eius adipisci
                                    aspernatur laborum tenetur harum, sapiente ab provident quod! Amet quisquam incidunt
                                    eum labore aliquid cumque alias, magnam voluptatum sint rerum laboriosam culpa
                                    maiores beatae illum dolores, doloremque libero accusantium molestiae!</h1>
                            </div>
                            <p class="SdClientName">John Doe</p>
                            <p class="SdClientDesc">Mushahi Auto Parts</p>
                        </div>
                    </div>
                </div>

                <div class="content"> <!-- slide 3 -->
                    <div class="thumbnail">
                        <img src="https://i.ibb.co/hKgs8gm/profile.jpg">
                    </div>
                    <div class="btnNtxt">
                        <div class="sdAllContent">

                            <div class="sd_scroll">
                                <h1 class="sdCustomSliderHeadig">Lorem ipsum dolor sit amet, consectetur adipisicing
                                    elit. Unde non reprehenderit libero voluptatibus eligendi nihil quia earum quasi
                                    assumenda, exercitationem in tenetur et ea! Cupiditate explicabo corrupti qui
                                    excepturi omnis dolorem consequuntur rerum temporibus officia hic quae debitis
                                    doloribus facere, accusantium quo repellendus sunt quos cum natus. Sed, atque iste!
                                </h1>
                            </div>
                            <p class="SdClientName">John Doe</p>
                            <p class="SdClientDesc">Schneider Electric</p>
                        </div>
                    </div>
                </div>

                <div class="content"> <!-- slide 4 -->
                    <div class="thumbnail">
                        <img src="https://i.ibb.co/hKgs8gm/profile.jpg">
                    </div>
                    <div class="btnNtxt">
                        <div class="sdAllContent">
                            <div class="sd_scroll">
                                <h1 class="sdCustomSliderHeadig">Lorem ipsum dolor, sit amet consectetur adipisicing
                                    elit. Atque placeat assumenda a odit eum excepturi ducimus. Quos, tenetur
                                    reprehenderit! Illum dolores vero, odio dolorem sequi, autem maxime similique
                                    eveniet possimus sit consequuntur tempore esse voluptatem cumque tempora ipsa vel.
                                    Quibusdam possimus eligendi quaerat, nesciunt cumque mollitia libero incidunt autem
                                    a.</h1>
                            </div>
                            <p class="SdClientName">General Manager – Administration Head</p>
                            <p class="SdClientDesc">Honda R&D (India) Pvt. Ltd. </p>
                        </div>
                    </div>
                </div>


            </div>
        </div>
        <div class="spacer"></div>
    </div>
</section>




<!-- Client Testmonial   Section area stop-->


<!--Partner Success Section   Section area start-->


<section id="partner-success" class="section-services private-page">
    <div class="container">
        <div class="row justify-content-center text-center">
            <div class="col-md-10 col-lg-8">
                <div class="header-section">
                    <h2 class="title">Our Success Is Tied To Your<span> Success</span></h2>
                    <p class="description">Let Us Know Who You Are and Where You Want to Go, and We’ll Get You There.
                    </p>
                </div>
            </div>
        </div>
        <div class="row">
            <!-- Start Single Service -->
            <div class="col-md-6 col-lg-4">
                <div class="single-service">
                    <div class="part-1">
                        <i class="fab fa-500px"></i>
                        <h3 class="title">Express delivery innovative Design service</h3>
                    </div>
                    <div class="part-2">
                        <p class="description">Express delivery inno service effective logistics solution for delivery
                            of small cargo delivery service.</p>
                        <a href="javascript:void(0)"><i class="fas fa-arrow-circle-right"></i>Read More</a>
                    </div>
                </div>
            </div>
            <!-- / End Single Service -->
            <!-- Start Single Service -->
            <div class="col-md-6 col-lg-4">
                <div class="single-service">
                    <div class="part-1">
                        <i class="fab fa-angellist"></i>
                        <h3 class="title">Online chat may refer to any kind communication</h3>
                    </div>
                    <div class="part-2">
                        <p class="description">Express delivery inno service effective logistics solution for delivery
                            of small cargo delivery service.</p>
                        <a href="javascript:void(0)"><i class="fas fa-arrow-circle-right"></i>Read More</a>
                    </div>
                </div>
            </div>
            <!-- / End Single Service -->
            <!-- Start Single Service -->
            <div class="col-md-6 col-lg-4">
                <div class="single-service">
                    <div class="part-1">
                        <i class="fas fa-award"></i>
                        <h3 class="title">Service provider provide organizations consulting</h3>
                    </div>
                    <div class="part-2">
                        <p class="description">Express delivery inno service effective logistics solution for delivery
                            of small cargo delivery service.</p>
                        <a href="javascript:void(0)"><i class="fas fa-arrow-circle-right"></i>Read More</a>
                    </div>
                </div>
            </div>
            <!-- / End Single Service -->
            <!-- Start Single Service -->
            <div class="col-md-6 col-lg-4">
                <div class="single-service">
                    <div class="part-1">
                        <i class="fab fa-asymmetrik"></i>
                        <h3 class="title">Express delivery innovative Design service</h3>
                    </div>
                    <div class="part-2">
                        <p class="description">Express delivery inno service effective logistics solution for delivery
                            of small cargo delivery service.</p>
                        <a href="javascript:void(0)"><i class="fas fa-arrow-circle-right"></i>Read More</a>
                    </div>
                </div>
            </div>
            <!-- / End Single Service -->
            <!-- Start Single Service -->
            <div class="col-md-6 col-lg-4">
                <div class="single-service">
                    <div class="part-1">
                        <i class="fas fa-broadcast-tower"></i>
                        <h3 class="title">Provide solutions and services to end users</h3>
                    </div>
                    <div class="part-2">
                        <p class="description">Express delivery inno service effective logistics solution for delivery
                            of small cargo delivery service.</p>
                        <a href="javascript:void(0)"><i class="fas fa-arrow-circle-right"></i>Read More</a>
                    </div>
                </div>
            </div>
            <!-- / End Single Service -->
            <!-- Start Single Service -->
            <div class="col-md-6 col-lg-4">
                <div class="single-service">
                    <div class="part-1">
                        <i class="fab fa-canadian-maple-leaf"></i>
                        <h3 class="title">This broad term incorporates all IT businesses</h3>
                    </div>
                    <div class="part-2">
                        <p class="description">Express delivery inno service effective logistics solution for delivery
                            of small cargo delivery service.</p>
                        <a href="javascript:void(0)"><i class="fas fa-arrow-circle-right"></i>Read More</a>
                    </div>
                </div>
            </div>
            <!-- / End Single Service -->
        </div>
    </div>
</section>


<!-- Partner Success Section   Section area stop-->




<!---- Faq strat-------------->


<!---- Faq stop-------------->


@include('web.vnet.footer')

<!-- changeable -->

@include('web.custom.custom-script')

<!-- changeable ends -->

@include('web.vnet.vnet-script')
