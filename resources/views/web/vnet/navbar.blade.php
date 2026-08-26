<link rel="stylesheet" href="{{ asset('web/custom/css/new-menu.css') }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Kalam&family=Urbanist&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/3.7.2/animate.min.css">
<link rel="stylesheet" href="{{ asset('web/custom/css/responsive.css') }}">

<script src="https://alexandrebuffet.fr/codepen/slider/slick-animation.min.js"></script>


{{-- @dd($menu); --}}
@include('web.custom.custom-link')
<style>
    @media (max-width: 2560px) {
        #woahAttr #crolly {
            width: 94.3% !important;
            margin: 0 auto;
            margin-left: 73px;
        }
    }

    @media (max-width: 1920px) {
        #woahAttr #crolly {
            width: 94.4% !important;
            margin: 0 auto;
            margin-left: 58px;
        }
    }

    @media (max-width: 1876px) {
        #woahAttr #crolly {
            width: 92% !important;
            margin: 0 auto;
            margin-left: 75px;
        }
    }


    @media (max-width: 1870px) {
        #woahAttr #crolly {
            width: 94% !important;
            margin: 0 auto;
            margin-left: 59px;
        }
    }

    @media (max-width: 1536px) {
        #woahAttr #crolly {
            width: 93.3% !important;
            margin: 0 auto;
            margin-left: 58px;
        }
    }

    @media (max-width: 1440px) {
        #woahAttr #crolly {
            width: 92.8% !important;
            margin: 0 auto;
            margin-left: 58px;
        }
    }

    @media (max-width: 1366px) {
        #woahAttr #crolly {
            width: 92.3% !important;
            margin: 0 auto;
            margin-left: 58px;
        }
    }

    @media (max-width: 1280px) {
        #woahAttr #crolly {
            width: 91.5% !important;
            margin: 0 auto;
            margin-left: 58px;
        }
    }

    @media (max-width: 1025px) {
        #woahAttr #crolly {
            width: 85.4% !important;
            margin: 0 auto;
            margin-left: 74px;
        }
    }
    .search-container{
        display: flex;
        margin: 15px;
    }
    .search-wrapper {
        position: relative;
        width: 100%;
    }
    .search-icon{
        position: absolute;
        top: 50%;
        left: 15px; /* Adjust spacing between the icon and input field */
        transform: translateY(-50%);
        color: #888; /* Icon color */
        font-size: 18px; /* Adjust icon size */
        pointer-events: none; /* Prevent the icon from blocking input clicks */
    }
    .search-input{
        width: 90%;
        padding: 10px 10px 10px 45px;
        border: 1px solid #ccc;
        /* border-radius: 4px; */
        font-size: 16px;
        outline: none;
        display:block;
    }
    .results-container{
        display: none;
        /* display: block; */
        position: absolute;
        z-index: 1000;
        background-color: whitesmoke;
        border: 1px solid #ccc;
        /* border-radius: 5px; */
        max-height: 300px;
        color:black;
        overflow-y: auto;
        width: 90%;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        /* padding: 15px; */
        text-transform: capitalize;
    }
    .search-result{
        font-weight: bold;
        padding: 15px 30px;
        display: flex;
        justify-content: space-between;
        border-bottom: 1px solid #ccc;
        align-items: center;
    }
    .search-result:last-child{
        border-bottom: none;
    }
    .search-result .submenu-span a,
    .search-result .parent-menu-span {
        font-weight: bold;
        font-size: 16px;
        text-decoration: none;
        padding:0;
    }
    .search-result .submenu-span a:hover {
        color: #ffad33!important;
        transition: color 0.3s ease;
    }
    


</style>
<?php

use App\Http\Controllers\StaticController;

$menu = StaticController::fetch_all_menu();

// dd($menu);         
// dd($menu);

?>
<style>
    @media screen and (max-width: 1284px) {
        .skype_btn {
            margin-top: 48px !important; /* Adjust as needed */
        }
        .livechat_btn {
            margin-top: 91px !important; /* Adjust as needed */
        }
        .ticket_btn {
            margin-top: 65px !important; /* Adjust as needed */
        }
        .fb_btn {
            margin-top: 25px !important; /* Adjust as needed */
        }
    }
    
</style>

<header class="header-section main-header header-gradient sticky-header">
    <div class="topbar">
        <div class="container-fluid">
            {{-- <div class="d-flex align-items-center justify-content-between">
                <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col">
                    <div class="topbar-left text-white">
                        <a href="{{ url('company/about-us') }}"
                            class="{{ request()->is('company/about-us*') ? 'active' : '' }}">About</a>
                        <a href="{{ url('company/why-vnet') }}"
                            class="{{ request()->is('company/why-vnet*') ? 'active' : '' }}">Why VNET</a>
                        <a href="{{ url('company/data-center') }}"
                            class="{{ request()->is('company/data-center*') ? 'active' : '' }}">Data Center</a>
                        <a href="{{ url('company/legal-info') }}"
                            class="{{ request()->is('company/legal-info*') ? 'active' : '' }}">Legal</a>
                        <a href="{{ url('https://blog.vnetindia.com/') }}" class='nb link' target="_blank"> Blog</a>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-3 col-md-3 col-sm-3 col d-flex gap-3 align-items-center">
                    <div class="header-search position-relative dropdown next d-inline-block w-100">
                        <div class="bg-transparent">
                            <div class="header-search-form">
                                <input type="text" placeholder="Search...." id="search-plan"
                                    class="bg-transparent w-100 searchInput">
                                <button type="button" class="px-2" id="search-btn">
                                    <svg width="16" height="16" viewBox="0 0 19 19" fill="#03234d"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path style="fill:white;"
                                            d="M0.421875 7.58979C0.421875 7.27212 0.421875 6.95874 0.421875 6.64107C0.451875 6.43501 0.473304 6.22466 0.507589 6.0186C0.794732 4.31433 1.5833 2.8891 2.88188 1.75149C3.82902 0.918674 4.93045 0.382065 6.16473 0.137372C6.46045 0.0772716 6.76473 0.0429287 7.06473 0C7.38188 0 7.69902 0 8.01188 0C8.2133 0.0257572 8.41902 0.0472216 8.61616 0.0815645C10.279 0.360601 11.6976 1.09897 12.8204 2.36537C14.3376 4.06964 14.9162 6.06582 14.5604 8.31958C14.3847 9.43573 13.939 10.4488 13.2619 11.3546C13.2019 11.4319 13.1462 11.5135 13.0519 11.638C13.1162 11.6809 13.1847 11.7109 13.2319 11.7582C14.8176 13.3379 16.399 14.9177 17.9762 16.5061C18.1433 16.6778 18.2676 16.8881 18.4133 17.0856C18.4133 17.1929 18.4133 17.296 18.4133 17.4033C18.3062 17.5578 18.2247 17.7467 18.079 17.8583C17.7704 18.1073 17.3847 18.0343 17.059 17.7081C15.4304 16.0811 13.8019 14.4541 12.1776 12.8271C12.1262 12.7756 12.0962 12.6983 12.0533 12.6339C11.9933 12.6854 11.9804 12.6897 11.9719 12.694C11.9119 12.7369 11.8519 12.7842 11.7876 12.8271C9.71759 14.2995 7.46759 14.6773 5.08473 13.793C2.68902 12.9044 1.20616 11.1572 0.589018 8.68018C0.511875 8.32387 0.481875 7.95469 0.421875 7.58979ZM13.1719 7.13475C13.159 4.04388 10.6862 1.52826 7.57473 1.5068C4.51473 1.48533 1.95616 3.95373 1.92188 7.09611C1.88759 10.1655 4.41188 12.7369 7.53616 12.7412C10.6176 12.7498 13.1376 10.2943 13.1719 7.13475Z"
                                            fill="#fff"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col">
                    <div class="topbar-right text-end">
                         <a href="javascript:void(0)" class="menu-button"><i class="fa fa-bars menu_mr"
                                aria-hidden="true"></i> All</a>
                        <a href="{{ url('company/offers') }}"
                            class="{{ request()->is('company/offers*') ? 'active' : '' }}">Offers</a>

                        <a href='tel:+918056771199'>Sales : +91
                            9313001199</a>

                        <a href="{{ url('company/contact-us') }}"
                            class="{{ request()->is('company/contact-us*') ? 'active' : '' }}">Contact</a>
                        <a href="{{ url('company/legal-info') }}"
                            class="{{ request()->is('company/legal-info*') ? 'active' : '' }}">Legal</a>
                        <a href="{{ url('company/faq') }}"
                            class="{{ request()->is('company/faq*') ? 'active' : '' }}">FAQ</a>

                         @if (session()->has('USER'))
                            <a href="https://clientareas.vnetindia.com/client/dashboard">Dashboard</a>
                        @else
                            <a href="https://clientarea.vnetindia.in">Login</a>
                            <a href="https://clientarea.vnetindia.com/register">Register</a>
                        @endif
                    </div>
                </div>
            </div> --}}
            <div class="d-flex align-items-center justify-content-between row">
                <div class="col-xxl-3 col-xl-3 col-lg-3 col-md-8" style="padding: 0px; width:auto;" id="aboutMenu">
                    <div class="topbar-left text-white">
                        <a href="{{ url('company/about-us') }}"
                            class="{{ request()->is('company/about-us*') ? 'active' : '' }}">About</a>
                        <a href="{{ url('company/why-vnet') }}"
                            class="{{ request()->is('company/why-vnet*') ? 'active' : '' }}">Why VNET</a>
                        {{-- <a href="{{ url('company/data-center') }}"
                            class="{{ request()->is('company/data-center*') ? 'active' : '' }}">Data Center</a> --}}
                        {{-- <a href="{{ url('company/legal-info') }}"
                            class="{{ request()->is('company/legal-info*') ? 'active' : '' }}">Legal</a> --}}
                        <a href="{{ url('https://blog.vnetindia.com/') }}" class='nb link' target="_blank"> Blog</a>
                    </div>
                </div>
                {{-- <div class="col-xxl-2 col-xl-2 col-lg-1 col-md-4"
                    style="padding: 0px;display: flex;justify-content: center; align-items:center; width:auto;"
                    id="allMenu">
                    <a href="javascript:void(0)" class="menu-button"><i class="fa fa-bars menu_mr"
                            aria-hidden="true"></i> All</a>
                </div> --}}
                <div class="col-xxl-2 col-xl-2 col-lg-3 col-md-9 d-flex gap-3 align-items-center"
                    style="padding: 0px; width:auto; margin-left: -39px;" id="searchMenu">
                    <a href="javascript:void(0)" class="menu-button">
                        <div class="d-flex justify-content-betwen align-items-center">
                            <i class="fa fa-bars menu_mr" aria-hidden="true"></i> All
                        </div>
                    </a>
                    <div class="header-search position-relative dropdown next d-inline-block w-100">
                        <div class="bg-transparent">
                            <div class="header-search-form">
                                <input type="text" placeholder="Search...." id="search-plan"
                                    class="bg-transparent w-100 searchInput">
                                <button type="button" class="px-2" id="search-btn">
                                    <svg width="16" height="16" viewBox="0 0 19 19" fill="#03234d"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path style="fill:white;"
                                            d="M0.421875 7.58979C0.421875 7.27212 0.421875 6.95874 0.421875 6.64107C0.451875 6.43501 0.473304 6.22466 0.507589 6.0186C0.794732 4.31433 1.5833 2.8891 2.88188 1.75149C3.82902 0.918674 4.93045 0.382065 6.16473 0.137372C6.46045 0.0772716 6.76473 0.0429287 7.06473 0C7.38188 0 7.69902 0 8.01188 0C8.2133 0.0257572 8.41902 0.0472216 8.61616 0.0815645C10.279 0.360601 11.6976 1.09897 12.8204 2.36537C14.3376 4.06964 14.9162 6.06582 14.5604 8.31958C14.3847 9.43573 13.939 10.4488 13.2619 11.3546C13.2019 11.4319 13.1462 11.5135 13.0519 11.638C13.1162 11.6809 13.1847 11.7109 13.2319 11.7582C14.8176 13.3379 16.399 14.9177 17.9762 16.5061C18.1433 16.6778 18.2676 16.8881 18.4133 17.0856C18.4133 17.1929 18.4133 17.296 18.4133 17.4033C18.3062 17.5578 18.2247 17.7467 18.079 17.8583C17.7704 18.1073 17.3847 18.0343 17.059 17.7081C15.4304 16.0811 13.8019 14.4541 12.1776 12.8271C12.1262 12.7756 12.0962 12.6983 12.0533 12.6339C11.9933 12.6854 11.9804 12.6897 11.9719 12.694C11.9119 12.7369 11.8519 12.7842 11.7876 12.8271C9.71759 14.2995 7.46759 14.6773 5.08473 13.793C2.68902 12.9044 1.20616 11.1572 0.589018 8.68018C0.511875 8.32387 0.481875 7.95469 0.421875 7.58979ZM13.1719 7.13475C13.159 4.04388 10.6862 1.52826 7.57473 1.5068C4.51473 1.48533 1.95616 3.95373 1.92188 7.09611C1.88759 10.1655 4.41188 12.7369 7.53616 12.7412C10.6176 12.7498 13.1376 10.2943 13.1719 7.13475Z"
                                            fill="#fff"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                    <a href="{{ url('company/offers') }}" class="{{ request()->is('company/offers*') ? 'active' : '' }}"
                        id="offerMenu">
                        <div class="d-flex justify-content-between align-items-center">
                            <i class="fa fa-gift menu_mr" aria-hidden="true"></i>Offers
                        </div>
                    </a>
                </div>
                {{-- <div class="col-xxl-2 col-xl-2 col-lg-1 col-md-3"
                    style="padding: 0px;display: flex;justify-content: center; align-items:center; width:auto;"
                    id="offerMenu">
                    <a href="{{ url('company/offers') }}"
                        class="{{ request()->is('company/offers*') ? 'active' : '' }}"><i class="fa fa-gift menu_mr"
                            aria-hidden="true"></i>Offers</a>
                </div> --}}
                <div class="col-xxl-3 col-xl-3 col-lg-4 col-12" style="padding: 0px; width:auto;" id="lastMenu">
                    <div class="topbar-right text-end">
                        {{-- <a href="javascript:void(0)" class="menu-button"><i class="fa fa-bars menu_mr"
                                aria-hidden="true"></i> All</a>
                        <a href="{{ url('company/offers') }}"
                            class="{{ request()->is('company/offers*') ? 'active' : '' }}">Offers</a> --}}

                        <a href="{{ url('company/contact-us') }}"
                            class="{{ request()->is('company/contact-us*') ? 'active' : '' }}">Contact</a>
                        {{-- <a href="{{ url('company/legal-info') }}"
                            class="{{ request()->is('company/legal-info*') ? 'active' : '' }}">Legal</a> --}}
                        <a href="{{ url('company/faq') }}"
                            class="{{ request()->is('company/faq*') ? 'active' : '' }}">FAQ</a>

                        {{-- @if (session()->has('USER'))
                            <a href="https://clientareas.vnetindia.com/client/dashboard">Dashboard</a>
                        @else
                            <a href="https://clientarea.vnetindia.in">Login</a>
                            <a href="https://clientarea.vnetindia.com/register">Register</a>
                        @endif --}}
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="header-nav">
        <div class="container-fluid bg_white" style="padding-left: 9px !important; padding-right:9px !important;">
            <div class="nav-menu">
                <div class="d-flex align-items-center">
                    <div class="col-xl-5 col-lg-5 col-md-4 col-sm-3 col-2">
                        <div class="nav-wrapper">
                            <button class="loliya mobile_all all_btn">
                                <i class="mi-list"></i>
                                <i class="fa-solid fa-xmark d-none"></i>
                            </button>
                            <nav class="vent_partner_nav">
                                <ul>
                                    {{-- <li>
                                        <a href="javascript:void(0)" class="menu-button" id="allmenubtn">
                                            <i class="fa fa-bars menu_mr" aria-hidden="true"></i> All
                                        </a>
                                    </li> --}}
                                    <li><a href="{{ url('company/partner') }}"
                                            class="{{ request()->is('company/partner*') ? 'active' : '' }}"> Partners
                                        </a> </li>
                                    <li> <a class="next {{ request()->is('company/reseller*') ? 'active' : '' }}"
                                            href="{{ url('company/reseller') }}"> Resellers </a></li>
                                    <li> <a class="next {{ request()->is('company/affiliate*') ? 'active' : '' }}"
                                            href="{{ url('company/affiliate') }}">
                                            Afiiliate </a></li>
                                    {{-- <li><a class="next no-border border-0 {{ request()->is('company/refer-and-earn*') ? 'active' : '' }}"
                                            href="{{ url('company/refer-and-earn') }}">
                                            Refer &amp; Earn </a></li> --}}
                                </ul>
                            </nav>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-4 col-sm-6 col-6 text-center">
                        <div class="logo-wrapper logo-left">
                            <a href='{{ url('/') }}'><img class="vnet_logo" alt="VNET Logo"
                                    src="{{ asset('web/vnet/images/logo.png') }}"></a>
                        </div>
                    </div>
                    <div class="col-xl-5 col-lg-5 col-md-4 col-sm-3 col-4">
                        <div class="header-right d-flex align-items-center ">
                            {{-- Sales Mobile Number --}}
                            {{-- <div class="block sales_number small a-white">
                                <div class="header-search next">
                                    <span class="text-white">Sales :</span> <a href='tel:+918056771199'>+91
                                        9313001199</a>
                                </div>
                            </div> --}}
                            {{-- 24*7 Support --}}
                            <div class="topbar-burger-menu">
                                <button class="burger-button">
                                    <i class="fa-solid fa-bars"></i>
                                    <i class="fa-solid fa-xmark d-none"></i>
                                </button>
                            </div>
                            <div class="block  small a-white">
                                <div class='iblock' id="nsx2">
                                    <i class='mi-ic_fluent_chat_multiple_16_filled hide'></i>
                                    <a class="support-link support_btn"><span onclick="toggle('#subclix')"
                                            class="support-account">24/7
                                            Support <i class="ti ti-caret-down-filled"></i></span><span
                                            class="support-account-icon"><i
                                                class="fa fa-question-circle ml-20"></i></span></a>
                                    <div class='support-content hide' id='subclix' style='display: flex; flex-wrap: wrap; gap: 10px;'>
                                        <div class="col-12 row " style="flex: 1;">
                                            <div class='w-20 plain t-left'
                                                style='flex: 1; font-size: 151%; padding: 21px 18px; border: none; border-radius: 4px; background: #0066ff1f; transform: scale(0.9);'>
                                                <i class="mi-skype" style="color:#0066ff;"></i>
                                                <div class="mega-menu-options">
                                                    <h2>SKYPE SUPPORT</h2>
                                                    <p>Message us at our skype, by clicking the button below,
                                                        we're happy to help 24x7.</p>
                                                    <a class='btn btn-primary btn-custom-primary skype_btn'
                                                        style='color:#fff!important' target="_blank"
                                                        href="">Start</a>
                                                </div>
                                            </div>
                                            <div class='w-20 plain t-left'
                                                style='flex: 1; font-size: 151%; padding: 21px 18px; border: none; border-radius: 4px; background: #ffa5002e; transform: scale(0.9);'>
                                                <i class="mi-facebook" style="color:#0066ff;"></i>
                                                <div class="mega-menu-options">
                                                    <h2>FACEBOOK SUPPORT</h2>
                                                    <p>Message us at our facebook page, by clicking the button below,
                                                        we're happy to help 24x7.</p>
                                                    <a class='btn btn-primary btn-custom-primary fb_btn'
                                                        style='color:#fff!important' target="_blank"
                                                        href="https://www.facebook.com/vnetindia">Start</a>
                                                </div>
                                            </div>
                                            <div class='w-20 plain t-left'
                                                style='flex: 1; font-size: 151%; padding: 21px 18px; border: none; border-radius: 4px; background: #ff005c1a; transform: scale(0.9);'>
                                                <i class="mi-ic_fluent_mail_unread_16_regular"
                                                    style="color: #ff005c;"></i>
                                                <div class="mega-menu-options"
                                                    style='text-align:left; display:block; margin-top:6px; font-size: 13px;'>
                                                    <h2>EMAIL SUPPORT</h2>
                                                    <p>Mail us at below email ids, if you are not our register customer.
                                                    </p>
                                                    <div>
                                                        <label><span>Support : </span><a
                                                                href='mailto:support@vnetindia.com'>support@vnetindia.com</a></label>
                                                        <label><span>Billing : </span><a
                                                                href='mailto:billing@vnetindia.com'>billing@vnetindia.com</a></label>
                                                        <label><span>Sales : </span><a
                                                                href='mailto:sales@vnetindia.com'>sales@vnetindia.com</a></label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class='w-20 plain t-left'
                                                style='flex: 1; font-size: 151%; padding: 21px 18px; border: none; border-radius: 4px; background: #0066ff1f; transform: scale(0.9);'>
                                                <i class="mi-ic_fluent_chat_multiple_16_filled"
                                                    style="color:#0066ff;"></i>
                                                <div class="mega-menu-options">
                                                    <h2>LIVE CHAT</h2>
                                                    <p>Chat with our sales/support/billing team. Support are available
                                                        24x7.</p>
                                                    <a class='btn btn-primary btn-custom-primary livechat_btn'
                                                        onclick="Tawk_API.toggle()">Start</a>
                                                </div>
                                            </div>
                                            <div class='w-20 plain t-left'
                                                style='flex: 1; font-size: 151%; padding: 21px 18px; border: none; border-radius: 4px; background: #0c9d0c26; transform: scale(0.9);'>
                                                <i class="mi-ic_fluent_call_exclamation_20_filled"
                                                    style="color:#0c9d0c;"></i>
                                                <div class="mega-menu-options"
                                                    style='text-align:left; display:block; margin-top:6px; font-size: 13px;'>
                                                    <h2>PHONE SUPPORT</h2>
                                                    <p>Call us at below number 24x7, for support keep your ticket number
                                                        handy.</p>
                                                    <div>
                                                        <label><span>Support : </span><a href='tel:+919790016009'>+91
                                                                97-900-16-009</a></label>
                                                        <label><span>Billing : </span><a href='tel:+917303431199'>+91
                                                                73-0343-1199</a></label>
                                                        <label><span>Sales : </span><a href='tel:+919313001199'>+91
                                                                9313-00-1199</a></label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class='w-20 plain t-left'
                                                style='flex: 1; font-size: 151%; padding: 21px 18px; border: none; border-radius: 4px; background: #ffa5002e; transform: scale(0.9);'>
                                                <i class="mi-ic_fluent_gift_card_money_24_regular"
                                                    style="color:orange;"></i>
                                                <div class="mega-menu-options">
                                                    <h2>SUBMIT A TICKET</h2>
                                                    <p>The fastest way to resolve your issue submit ticket from client
                                                        area.</p>
                                                    <a class='btn btn-primary btn-custom-primary ticket_btn'
                                                        style='color:#fff!important' target="_blank"
                                                        href="https://support.vnetindia.com/ticket/viewticket"
                                                        data-href="#">Start</a>
                                                </div>
                                            </div>
                                            <div class='w-20 plain t-left'
                                                style='flex: 1; font-size: 151%; padding: 21px 18px; border: none; border-radius: 4px; background: #0c9d0c26; transform: scale(0.9);'>
                                                <i class="mi-whatsapp" style="color:#0c9d0c;"></i>
                                                <div class="mega-menu-options">
                                                    <h2>WHATSAPP SUPPORT</h2>
                                                    <p>Message us at our whatsapp number, by clicking the button below,
                                                        we're happy to help 24x7.</p>
                                                    {{-- <a class='btn btn-primary btn-custom-primary'
                                                        style='color:#fff!important' target="_blank"
                                                        href="https://wa.me/+916374180749">Click here to Start</a> --}}
                                                    <a class='btn btn-primary btn-custom-primary'
                                                        style='color:#fff!important' target="_blank"
                                                        href="https://wa.me/+919429691727">Start</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            {{-- my-account --}}
                            <div class="block  small a-white" id="mobileDropdown">
                                <div class="header-search position-relative dropdown next">
                                    <div class="dropdown">
                                        <button class="dropbtn"><span class="support-account">My Account <i
                                                    class="ti ti-caret-down-filled"></i></span>
                                            <span class="support-account-icon"><i class="fa fa-user"></i></span>
                                        </button>
                                        <div class="dropdown-content bg-white" id="accountMenuItem">
                                            <a href="https://clientarea.vnetindia.com/login">Login</a>
                                            <a href="https://clientarea.vnetindia.com/domainorder"> Your Order</a>
                                            <a href="https://clientarea.vnetindia.com/wishlist">Your Wishlist</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            {{-- cart icon --}}
                            <div class="block product-cart small a-white" style="padding-right:0px !important;">
                                <div class="next">
                                    <a href="https://clientarea.vnetindia.com/register">
                                        Register
                                    </a>
                                </div>
                            </div>
                            <div class="block small a-white  mobile-search">
                                <div class="header-search position-relative dropdown next">
                                    <div class="dropdown">
                                        <button type="button" class="dropbtn">
                                            <svg width="16" height="16" viewBox="0 0 19 19" fill="#03234d"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path style="fill:white;"
                                                    d="M0.421875 7.58979C0.421875 7.27212 0.421875 6.95874 0.421875 6.64107C0.451875 6.43501 0.473304 6.22466 0.507589 6.0186C0.794732 4.31433 1.5833 2.8891 2.88188 1.75149C3.82902 0.918674 4.93045 0.382065 6.16473 0.137372C6.46045 0.0772716 6.76473 0.0429287 7.06473 0C7.38188 0 7.69902 0 8.01188 0C8.2133 0.0257572 8.41902 0.0472216 8.61616 0.0815645C10.279 0.360601 11.6976 1.09897 12.8204 2.36537C14.3376 4.06964 14.9162 6.06582 14.5604 8.31958C14.3847 9.43573 13.939 10.4488 13.2619 11.3546C13.2019 11.4319 13.1462 11.5135 13.0519 11.638C13.1162 11.6809 13.1847 11.7109 13.2319 11.7582C14.8176 13.3379 16.399 14.9177 17.9762 16.5061C18.1433 16.6778 18.2676 16.8881 18.4133 17.0856C18.4133 17.1929 18.4133 17.296 18.4133 17.4033C18.3062 17.5578 18.2247 17.7467 18.079 17.8583C17.7704 18.1073 17.3847 18.0343 17.059 17.7081C15.4304 16.0811 13.8019 14.4541 12.1776 12.8271C12.1262 12.7756 12.0962 12.6983 12.0533 12.6339C11.9933 12.6854 11.9804 12.6897 11.9719 12.694C11.9119 12.7369 11.8519 12.7842 11.7876 12.8271C9.71759 14.2995 7.46759 14.6773 5.08473 13.793C2.68902 12.9044 1.20616 11.1572 0.589018 8.68018C0.511875 8.32387 0.481875 7.95469 0.421875 7.58979ZM13.1719 7.13475C13.159 4.04388 10.6862 1.52826 7.57473 1.5068C4.51473 1.48533 1.95616 3.95373 1.92188 7.09611C1.88759 10.1655 4.41188 12.7369 7.53616 12.7412C10.6176 12.7498 13.1376 10.2943 13.1719 7.13475Z"
                                                    fill="#fff"></path>
                                            </svg>
                                        </button>
                                        <div class="dropdown-content bg-white" style="min-width: 225px">
                                            <div class="header-search-form">
                                                <input type="text" placeholder="Search...."
                                                    id="mobile-search-plan" class="bg-transparent w-100 searchInput">
                                                <button type="button" class="px-2" id="mobile-search-btn">
                                                    <svg width="16" height="16" viewBox="0 0 19 19"
                                                        fill="#03234d" xmlns="http://www.w3.org/2000/svg">
                                                        <path style="fill:white;"
                                                            d="M0.421875 7.58979C0.421875 7.27212 0.421875 6.95874 0.421875 6.64107C0.451875 6.43501 0.473304 6.22466 0.507589 6.0186C0.794732 4.31433 1.5833 2.8891 2.88188 1.75149C3.82902 0.918674 4.93045 0.382065 6.16473 0.137372C6.46045 0.0772716 6.76473 0.0429287 7.06473 0C7.38188 0 7.69902 0 8.01188 0C8.2133 0.0257572 8.41902 0.0472216 8.61616 0.0815645C10.279 0.360601 11.6976 1.09897 12.8204 2.36537C14.3376 4.06964 14.9162 6.06582 14.5604 8.31958C14.3847 9.43573 13.939 10.4488 13.2619 11.3546C13.2019 11.4319 13.1462 11.5135 13.0519 11.638C13.1162 11.6809 13.1847 11.7109 13.2319 11.7582C14.8176 13.3379 16.399 14.9177 17.9762 16.5061C18.1433 16.6778 18.2676 16.8881 18.4133 17.0856C18.4133 17.1929 18.4133 17.296 18.4133 17.4033C18.3062 17.5578 18.2247 17.7467 18.079 17.8583C17.7704 18.1073 17.3847 18.0343 17.059 17.7081C15.4304 16.0811 13.8019 14.4541 12.1776 12.8271C12.1262 12.7756 12.0962 12.6983 12.0533 12.6339C11.9933 12.6854 11.9804 12.6897 11.9719 12.694C11.9119 12.7369 11.8519 12.7842 11.7876 12.8271C9.71759 14.2995 7.46759 14.6773 5.08473 13.793C2.68902 12.9044 1.20616 11.1572 0.589018 8.68018C0.511875 8.32387 0.481875 7.95469 0.421875 7.58979ZM13.1719 7.13475C13.159 4.04388 10.6862 1.52826 7.57473 1.5068C4.51473 1.48533 1.95616 3.95373 1.92188 7.09611C1.88759 10.1655 4.41188 12.7369 7.53616 12.7412C10.6176 12.7498 13.1376 10.2943 13.1719 7.13475Z"
                                                            fill="#fff"></path>
                                                    </svg>
                                                </button>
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
    </div>
    <div class="mblock bottom_bar row a-white" style="padding:8px 16px;font-size:75%;">
        <a href="https://clientarea.vnetindia.com/login" target="_blank" class="col-4"
            style="text-align:center;">Client Area</a>
        <a href="https://support.vnetindia.com" target="_blank" class="col-4"
            style="text-align:center;">24*7 Support</a>
        <a href="javascript:void(0)" onclick="Tawk_API.toggle()" class="col-4" style="text-align:center;">Live
            Chat</a>
    </div>

    {{-- main big menu --}}
    <div class="bnnav small a-white md-hidden row align-items-center" id='woahAttr'>
        <button class="loliya all_btn ofcanvus-btn menu-button" id="menuButton"><i class="fa fa-bars menu_mr"
                aria-hidden="true"></i> All</button>

                <button class="loliya prev_btn" id="menuButtons" onclick="Prevmenu()">
                    <span>Prev</span> 
                    <i class="fa-solid fa-angles-left" id="menuIcon" aria-hidden="true"></i>
                </button>
                

        <button class="loliya" id="addMenu" onclick="sPmenu()">
            <i class="fa-solid fa-angles-right" id="menuIcon" aria-hidden="true"></i>
            Next</button>


            {{-- <button class="loliya prev_btn" id="menuButtons" onclick="Prevmenu()">
                <i class="fa-solid fa-angles-left" id="menuIcon" aria-hidden="true"></i>
                Prev</button>
    
            <button class="loliya" id="addMenu" onclick="sPmenu()">
                <i class="fa-solid fa-angles-right" id="menuIcon" aria-hidden="true"></i>
                Next</button> --}}
        {{-- <button class="loliya" id="addMenu" onclick="sPmenu()">
            <i class="fa-solid fa-chevron-right"
                id="menuIcon" aria-hidden="true"></i> <i class="fa-solid fa-angles-right" id="menuIcon"
                aria-hidden="true"></i>More</button> --}}
        <div id="crolly" class="koilu">
            <scroll id="scroll"
                style="display: flex;margin-top:0px;padding: 0px;margin-left:1%;width: -webkit-fill-available;">
                <?php $sl = 1; ?>
                @if ($menu)
                    @foreach ($menu as $item)
                        <?php $menu_name = $item->menu_fname . $item->menu_lname; ?>
                        @if (!empty($menu_name))
                            <div class='headlink' data-toggle='collapse' aria-expanded='false'
                                data-target='#{{ $menu_name }}' num='{{ $menu_name }}'>

                                <div class="menu" id="mainMenu">
                                    <a href='{{ url(strtolower($item->slug)) }}' id='menu_{{ $menu_name }}'
                                        class="{{ request()->is($item->slug . '*') ? 'active' : '' }} recua jslink support_btn">{{ $item->menu_fname }}<br>{{ $item->menu_lname }}
                                    </a>
                                </div>



                                <div class='row collapse subhead subMenuName' id='{{ $menu_name }}' style='display:none;'>
                                    <div class='col-lg-12 rightmsubhead'>
                                        <div class="d-flex flex-wrap" style="display: flex; justify-content: flex-start; align-items: flex-start; gap: 10px;">
                                            @foreach ($item->submenu as $index => $row)
                                                @if ($index % 10 == 0)
                                                    <div class='new_submenu_items col-xl-6 col-lg-6 col-md-12 col-sm-12' style='pointer-events:none; height:auto; flex: 1 0 22%;'>
                                                @endif
                                
                                                <a data-menu-id='menu_{{ $menu_name }}' data-parent-menu-id='{{ $menu_name }}' href='{{ url(strtolower($row->slug)) }}' class='vibbak relv-2' style='margin-bottom: 10px;'> <!-- Added margin-bottom -->
                                                    @php 
                                                        $color = ($row->link_color == 'DEFAULT' || $row->link_color == 'GREEN') ? '#ffffff' : '';
                                                    @endphp
                                                    @if ($row->icon == null)
                                                        <i class="fa-solid fa-server"></i>
                                                    @else
                                                        <i class="{{ $row->icon }}"></i>
                                                    @endif
                                                    <span class="{{ request()->is($row->slug . '*') ? 'active' : '' }}" style='color:{{ $color }}; font-weight:600;'>
                                                        {{ $row->submenu }}
                                                    </span>
                                                </a>
                                
                                                @if ($index % 10 == 9 || $loop->last)
                                                    </div>
                                                @endif
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                                
                            </div>

                            @if (!$loop->last)
                                <hr
                                    style="border-right: 2px solid #03234d; margin: 10px 0px; height:30px; opacity:0.8 !important;">
                            @endif
                        @endif
                    @endforeach
                @else
                    <p>Please Refresh the page</p>
                @endif
            </scroll>
        </div>
    </div>



    <div class="offcanvas-menu d-none desktop_view">
        <div class="close-mega-icon"><i class="fa-solid fa-xmark"></i></div>
        <div class="container-fluid">
            <!-- Menu Items -->
            <div class="menu-items">
                <div class="row g-3">
                    @foreach ($menu as $item)
                        @php
                            $menu_name = $item->menu_fname . $item->menu_lname;
                            $menu_name_with_space = $item->menu_fname . ' ' . $item->menu_lname;
                        @endphp
                        <div class="col-lg-12" data-menus-id="{{ $item->id }}">
                            @if ($item->menu_fname !== null && $item->menu_lname !== null)
                                <div role="menu-bar" id="menu-bar">
                                    <div class="mega-menu-item" data-toggle="collapse" aria-expanded="false"
                                        data-target="#EcommerceServer">
                                        <a href="#" class="mg-item">
                                            <div class="mg-item-wrapper d-flex align-items-center">
                                                <span class="icon-wrapper">
                                                    @if ($item->icon == null)
                                                        <i class="fa-solid fa-server"></i>
                                                    @else
                                                        <i class="{{ $item->icon }}"></i>
                                                    @endif
                                                </span>
                                                <div class="mg-item-content-right ms-2">
                                                    <h6 class="mb-0 text_color">
                                                        {{ $item->menu_fname }}
                                                        {{ $item->menu_lname }}</h6>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                    <i class="fa-solid fa-chevron-right text-orange"></i>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Submenu Items -->
            <div class="sub-menu-items">
                <div class="search-container">
                    <div class="search-wrapper">
                        <i class="fa fa-search search-icon"></i>
                        <input type="text" placeholder="Search..." class="search-input" id="Search-Menu" autocomplete="off">
                        <div id="resultsContainer" class="results-container"></div>
                    </div>
                </div>
                <div class="active-menu-name"><span id="activeMenuName"></span></div>
                <div class="row rightmsubheads new_submenus">
                    @foreach ($menu as $item)
                        @php $count = 0; @endphp
                        @foreach ($item->submenu as $row)
                            @if ($count % 10 == 0)
                                <div class="sub_menu_items_none col-lg-3 col-md-4 col-sm-6">
                            @endif
                            <div class="new_sub_menu_items" data-parent-id="{{ $item->id }}">
                                <a href="{{ url(strtolower($row->slug)) }}" class="vibbak relv-2">
                                    <span
                                        class="{{ request()->is($row->slug . '*') ? 'active' : '' }} megasubmenu">{{ $row->submenu }}</span>
                                </a>
                            </div>
                            @php $count++; @endphp
                            @if ($count % 10 == 0)
                                </div>
                            @endif
                        @endforeach
                        @if ($count % 10 != 0)
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <div class="offcanvas-menu  mobile_view">
    <div class="container-fluid">
        
        <div class="menu-items">
            <div class="row g-3">
                @foreach ($menu as $item)
                    <div class="col-12" data-menus-id="{{ $item->id }}">
                        <!-- Main Menu Item -->
                        <div class="menu-bar">
                            <div class="mega-menu-item">
                                <a href="#" class="mg-item">
                                    <div class="mg-item-wrapper d-flex align-items-center">
                                        <span class="icon-wrapper">
                                            @if ($item->icon == null)
                                                <i class="fa-solid fa-server"></i>
                                            @else
                                                <i class="{{ $item->icon }}"></i>
                                            @endif
                                        </span>
                                        <div class="mg-item-content-right ms-2">
                                            <h6 class="mb-0 text_color">
                                                {{ $item->menu_fname }} {{ $item->menu_lname }}
                                            </h6>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <i class="fa-solid fa-chevron-right toggle-icon"></i>
                        </div>
    
                        <!-- Submenu -->
                        
                        <div class="new_sub_menu_items" data-parent-id="{{ $item->id }}">
                            @foreach ($item->submenu as $row)
                                <a href="{{ url(strtolower($row->slug)) }}" class="vibbak relv-2">
                                    <span class="megasubmenu">{{ $row->submenu }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    </div>

    <div class="burger-menu-items">
        <div class="container-fluid">
            <div class="row g-3">
                <div class="col-12">
                    <div class="burger-items">
                        <a href="{{ url('company/about-us') }}"
                        class="{{ request()->is('company/about-us*') ? 'active' : '' }}">About</a>
                    </div>
                </div>
                <div class="col-12">
                    <div class="burger-items">
                        <a href="{{ url('company/why-vnet') }}"
                            class="{{ request()->is('company/why-vnet*') ? 'active' : '' }}">Why VNET</a>
                    </div>
                </div>
                <div class="col-12">
                    <div class="burger-items">
                        <a href="{{ url('https://blog.vnetindia.com/') }}" class='nb link' target="_blank"> Blog</a>
                    </div>
                </div>
                <div class="col-12">
                    <div class="burger-items">
                        <a href="{{ url('company/offers') }}" class="{{ request()->is('company/offers*') ? 'active' : '' }}"
                            id="offerMenu">
                            <div class="d-flex justify-content-between align-items-center">
                                Offers
                            </div>
                        </a>
                    </div>
                </div>
                <div class="col-12">
                    <div class="burger-items">
                        <a href='tel:+918056771199'>Sales : +919313001199</a>
                    </div>
                </div>
                <div class="col-12">
                    <div class="burger-items">
                        <a href="{{ url('company/contact-us') }}"
                        class="{{ request()->is('company/contact-us*') ? 'active' : '' }}">Contact</a>
                    </div>
                </div>
                <div class="col-12">
                    <div class="burger-items">
                        <a href="{{ url('company/faq') }}"
                            class="{{ request()->is('company/faq*') ? 'active' : '' }}">FAQ</a>
                    </div>
                </div>
            </div>   
        </div>
    </div>
</header>
<button
    style="position:fixed;z-index:9999999;bottom: 25px;left: 25px;width:51px;height:51px;padding:5px;font-size:151%;border-radius:1111px;color:#fff;box-shadow: 0px 0px 69px #000;"
    class="bgs5" onclick="toggle('widg')">
    <p
        style="position: absolute;margin-left: -38px;text-align: initial;margin-top: -43px;font-size: 1rem;width: 121px; filter: brightness(1) invert(1);">
        <img src="{{ asset('web/images/24xbgnn.png') }}">
    </p>
    <i class="mi-ic_fluent_comment_multiple_32_regular" id="widgi"></i>
    <i class="mi-x-circle1 hide" id="widgi2"></i>
</button>
<widget id="widg" class="bgl5 hide" style="z-index:9999999;color:#000;">
    <nscroll>
        <h5><b>Welcome to VNet</b></h5>
        <b><small>We're happy to help you !</small></b><br><br>
        <div class="row">
            <div class="d-flex">
                <button class="jiva jslink" data-href="mailto:support@vnetindia.com"><i
                        class="d-block mi-gmail"></i>Email Support</button>
                <button class="jiva jslink" data-href="https://support.vnetindia.com/"><i
                        class="d-block mi-ic_fluent_megaphone_loud_24_regular"></i>Raise Ticket</button>
            </div>
        </div>
        <div class="row">
            <div class="d-flex">
                <button class="jiva " onclick="Tawk_API.toggle()"><i class="d-block mi-signal"></i>Live
                    Chat</button>
                {{-- <button class="jiva jslink" data-href="https://wa.me/+916374180749"><i
                        class="d-block mi-whatsapp"></i>Whatsapp</button> --}}
                <button class="jiva jslink" data-href="https://wa.me/+919429691727"><i
                        class="d-block mi-whatsapp"></i>Whatsapp</button>
            </div>
        </div>
        <div class="row">
            <div class="d-flex">
                <button class="jiva jslink" data-href=""><i class="d-block mi-skype"></i>Skype</button>
                <button class="jiva jslink" data-href="https://www.facebook.com/vnetindia"><i
                        class="d-block mi-facebook"></i>Facebook Messenger</button>
            </div>
        </div>
    </nscroll>
</widget>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
    // Session Storage Code
    $(document).ready(function() {

        var currentPath = window.location.pathname;

        var savedMenuId = sessionStorage.getItem('activeMenu');
        var savedSubmenuId = sessionStorage.getItem('activeSubmenu');

        if (currentPath === '/vnet-frontend/public/' || currentPath === '/index.html' || currentPath ===
            '/vnetindia.com') {
            // Clear submenu from sessionStorage
            sessionStorage.removeItem('activeSubmenu');
            sessionStorage.removeItem('activeMenu');
        } else {
            // If on a submenu page, activate both the submenu and its parent main menu
            if (savedSubmenuId) {
                var $savedSubmenu = $('#' + savedSubmenuId);
                $savedSubmenu.addClass('active');

                // Also activate the parent main menu
                var parentMenuId = $savedSubmenu.data('parent-menu-id');
                $('#' + parentMenuId).addClass('active');
            }
            // If no submenu is active, activate the main menu as a fallback
            else if (savedMenuId) {
                $('#' + savedMenuId).addClass('active');
            } else {
                $('#mainMenu').addClass('active');
            }
        }

        // Handle click event for menu and submenu items
        $('a[data-menu-id]').click(function() {
            var menuId = $(this).data('menu-id');
            var parentMenuId = $(this).data('parent-menu-id');

            // Remove 'active' class from all menus and submenus
            $('.headlink').removeClass('active');

            // If it's a submenu, activate both the submenu and its parent main menu
            if (parentMenuId) {
                $('#' + menuId).addClass('active'); // Submenu
                $('#' + parentMenuId).addClass('active'); // Main menu

                // Save both the main menu and submenu to sessionStorage
                sessionStorage.setItem('activeMenu', parentMenuId);
                sessionStorage.setItem('activeSubmenu', menuId);
            }
            // If it's a main menu, just activate the main menu and remove any saved submenu
            else {
                $('#' + menuId).addClass('active');
                sessionStorage.setItem('activeMenu', menuId);
                sessionStorage.removeItem('activeSubmenu');
            }
        });

        // Handle the case when the main menu is clicked, ensuring submenu gets cleared
        $('#mainMenu a').on('click', function() {
            sessionStorage.removeItem('activeSubmenu');
        });
    });
</script>
<script>

document.addEventListener("DOMContentLoaded", function () {
    const toggleButton = document.querySelector(".mobile_all.all_btn");
    const desktopMenu = document.querySelector(".offcanvas-menu.desktop_view");
    const mobileMenu = document.querySelector(".offcanvas-menu.mobile_view");
    const xMarkIcon = document.querySelector(".fa-xmark");

    // Initially hide the mobile menu
    // mobileMenu.classList.add("d-none");

    // Add the active class to the first submenu on page load
    const firstSubMenu = mobileMenu.querySelector(".new_sub_menu_items");
    if (firstSubMenu) {
        firstSubMenu.classList.add("active");
        firstSubMenu.style.display = "block"; // Ensure the first submenu is visible
        const parentMenuBar = firstSubMenu.parentElement.querySelector(".menu-bar");
        if (parentMenuBar) {
            const toggleIcon = parentMenuBar.querySelector(".toggle-icon");
            if (toggleIcon) {
                toggleIcon.classList.add("open"); // Arrow points down for the first submenu
            }
        }
    }

    // Toggle between desktop and mobile menus
    toggleButton.addEventListener("click", function () {
        const isMobile = window.innerWidth <= 768;
        if (isMobile) {
            mobileMenu.classList.toggle("d-none"); 
            mobileMenu.classList.toggle("d-block");
             // Toggle button state
            toggleButton.classList.toggle("open");

            // Reset all submenus and arrows when mobile menu is toggled
            const subMenus = mobileMenu.querySelectorAll(".new_sub_menu_items");
            subMenus.forEach(submenu => {
                submenu.classList.remove("active");
                submenu.style.display = "none"; // Hide submenu by default
                const parentMenuBar = submenu.parentElement.querySelector(".menu-bar");
                if (parentMenuBar) {
                    const toggleIcon = parentMenuBar.querySelector(".toggle-icon");
                    if (toggleIcon) {
                        toggleIcon.classList.remove("open"); // Reset arrow
                    }
                }
            });

            // Optionally, re-apply the active class to the first submenu again
            const firstSubMenu = mobileMenu.querySelector(".new_sub_menu_items");
            if (firstSubMenu) {
                firstSubMenu.classList.add("active");
                firstSubMenu.style.display = "block";
                const parentMenuBar = firstSubMenu.parentElement.querySelector(".menu-bar");
                if (parentMenuBar) {
                    const toggleIcon = parentMenuBar.querySelector(".toggle-icon");
                    if (toggleIcon) {
                        toggleIcon.classList.add("open"); // Arrow points down
                    }
                }
            }

        } else {
            desktopMenu.classList.toggle("d-none");
        }
    });

    xMarkIcon.addEventListener("click", function (event) {
        event.stopPropagation(); // Prevent the event from bubbling up to the button
        mobileMenu.classList.remove("d-block");
        mobileMenu.classList.add("d-none");
        toggleButton.classList.remove("open");
    });

    const menuBars = document.querySelectorAll(".offcanvas-menu.mobile_view .menu-bar");

    // Toggle submenu on menu bar click (for mobile view)
    menuBars.forEach(menuBar => {
        menuBar.addEventListener("click", function () {
            const parentId = menuBar.parentElement.getAttribute("data-menus-id");
            const submenu = menuBar.parentElement.querySelector(`.new_sub_menu_items[data-parent-id="${parentId}"]`);
            const toggleIcon = menuBar.querySelector(".toggle-icon");

            const isActive = submenu.classList.contains("active");

            // Close all submenus and reset arrows
            document.querySelectorAll(".new_sub_menu_items").forEach(item => {
                item.classList.remove("active");
                item.style.display = "none"; // Hide submenu
            });
            document.querySelectorAll(".toggle-icon").forEach(icon => {
                icon.classList.remove("open"); // Reset arrow
            });

            // Open the current submenu if it was not active
            if (!isActive) {
                submenu.classList.add("active");
                submenu.style.display = "block"; // Show submenu
                if (toggleIcon) {
                    toggleIcon.classList.add("open"); // Open arrow (down)
                }
            }
        });
    });
});



// burger buttton toggle code 
    document.addEventListener("DOMContentLoaded", function() {
       const  burgerButton =  document.querySelector(".burger-button");
       const  burgerMenuItems = document.querySelector(".burger-menu-items");
       const  barsIcon = burgerButton.querySelector(".fa-bars");
       const  xmarkIcon = burgerButton.querySelector(".fa-xmark");

       burgerButton.addEventListener("click", function(event) {
            event.preventDefault();
            if (burgerMenuItems.style.display === 'none' || burgerMenuItems.style.display === '') {
                burgerMenuItems.style.display = 'block';
                barsIcon.classList.add("d-none");
                xmarkIcon.classList.remove("d-none");
        } else {
                burgerMenuItems.style.display = 'none';
                barsIcon.classList.remove("d-none");
                xmarkIcon.classList.add("d-none");
        }
        });
    });

    document.addEventListener("DOMContentLoaded", function() {
        const ofcanvasMenu = document.querySelector(".ofcanvus-menu");

        // Function to toggle the menu
        function toggleMenu(event) {
            event.preventDefault();
            ofcanvasMenu.classList.toggle("active");
        }

        const buttons = document.querySelectorAll("#menuButton");

        buttons.forEach(function(button) {
            button.addEventListener("click", toggleMenu);
        });
    });

    document.addEventListener("DOMContentLoaded", function() {
        const closeButton = document.getElementById("closeButton");
        const ofcanvusMenu = document.querySelector(".ofcanvus-menu");

        closeButton.addEventListener("click", function(event) {
            event.preventDefault();
            ofcanvusMenu.classList.remove("active");
        });
    });

    // Show Menu And Submenu List When All Products Button Hover Script Start
    document.addEventListener("DOMContentLoaded", function() {
        const ofcanvasMenu = document.querySelector(".offcanvas-menu");
        const headerNav = document.querySelector(".sticky-header");
        const selectNav = document.querySelector("#mainMenu");
        const nav_wrapper = document.querySelector('.nav-wrapper');

        // Function to toggle the menu
        function toggleMenu() {
            ofcanvasMenu.classList.toggle("d-block");
            ofcanvasMenu.classList.toggle("d-none");
        }

        // Adding event listeners for click
        const buttons = document.querySelectorAll("#menuButton");
        buttons.forEach(function(button) {
            button.addEventListener("click", toggleMenu);
        });

        // Optional: Close button functionality
        const closeButton = document.getElementById("closeButton");
        closeButton.addEventListener("click", function(event) {
            event.preventDefault();
            ofcanvasMenu.classList.remove("d-block");
            ofcanvasMenu.classList.add("d-none");
        });

        // Remove hover event listeners
        // headerNav.removeEventListener("mouseenter", showMenu);
        // headerNav.removeEventListener("mouseleave", hideMenu);
        // selectNav.removeEventListener("mouseenter", hideMenu);
    });

    $(document).ready(function() {
        // $('.nav-wrapper').on('mouseenter', function() {
        //     const ofcanvasMenu = $(".offcanvas-menu");
        //     ofcanvasMenu.removeClass("d-none").addClass("d-block");
        // });

        $('.nav-wrapper').on('click', function() {
            const ofcanvasMenu = $(".offcanvas-menu");
            ofcanvasMenu.removeClass("d-none").addClass("d-block");
        });

        $('.close-mega-icon').on('click', function() {
            const ofcanvasMenu = $(".offcanvas-menu");
            ofcanvasMenu.removeClass("d-block").addClass("d-none");
        });
        // $('.mobile_all ').on('click', function() {
        //     const ofcanvasMenu = $(".offcanvas-menu");
        //     ofcanvasMenu.removeClass("d-block").addClass("d-none");
        // });
    });

    document.addEventListener("DOMContentLoaded", function () {
        const menuItems = document.querySelectorAll(".menu-items .col-lg-12");
        const submenuItems = document.querySelectorAll(".new_sub_menu_items");
        const submenuItemsDiv = document.querySelectorAll(".sub_menu_items_none");
        const menuBarElements = document.querySelectorAll("#menu-bar");
        const activeMenuName = document.getElementById("activeMenuName");

        // Function to check if all submenu items are hidden
        function updateSubMenuVisibility() {
            submenuItemsDiv.forEach((submenuDiv) => {
                const submenuChildren = submenuDiv.querySelectorAll(".new_sub_menu_items");
                let hasVisibleItems = false;

                submenuChildren.forEach((submenu) => {
                    if (submenu.style.display !== "none") {
                        hasVisibleItems = true;
                    }
                });

                // Hide or show the parent div based on the visibility of submenu items
                submenuDiv.style.display = hasVisibleItems ? "block" : "none";
            });
        }

        // Ensure all submenus are hidden and remove active class on page load
        submenuItems.forEach((submenu) => {
            submenu.style.pointerEvents = "none";
            submenu.style.display = "none";
        });

        function setActiveMenuName(menuName) {
            activeMenuName.textContent = menuName;
        }

        function showFirstSubmenu() {
            const firstMenuItem = menuItems[0];
            const firstMenuId = firstMenuItem.getAttribute("data-menus-id");
            const menuName = firstMenuItem.querySelector(".mg-item-content-right h6").textContent.trim();

            submenuItems.forEach((submenu) => {
                if (submenu.getAttribute("data-parent-id") === firstMenuId) {
                    submenu.style.pointerEvents = "auto";
                    submenu.style.display = "block";
                }
            });

            // Set active menu name
            setActiveMenuName(menuName);

            // Add active class to the first #menu-bar element
            menuBarElements.forEach((menuBar) => {
                if (menuBar.parentElement.getAttribute("data-menus-id") === firstMenuId) {
                    menuBar.classList.add("active");
                }
            });

            updateSubMenuVisibility(); // Update submenu visibility
        }

        showFirstSubmenu();

        menuItems.forEach((menuItem) => {
            menuItem.classList.remove("active"); // Remove active class on page load

            menuItem.addEventListener("mouseenter", function () {
                const menuId = menuItem.getAttribute("data-menus-id");
                const menuName = menuItem.querySelector(".mg-item-content-right h6").textContent.trim();

                // Hide all submenus and remove active class from all menu items
                submenuItems.forEach((submenu) => {
                    submenu.style.pointerEvents = "none";
                    submenu.style.display = "none";
                });

                menuItems.forEach((item) => item.classList.remove("active"));

                // Show the corresponding submenu and add active class
                let submenuVisible = false;
                submenuItems.forEach((submenu) => {
                    if (submenu.getAttribute("data-parent-id") === menuId) {
                        submenu.style.pointerEvents = "auto";
                        submenu.style.display = "block";
                        menuItem.classList.add("active"); // Add active class
                        submenuVisible = true;
                    }
                });

                // Set active menu name
                setActiveMenuName(menuName);

                // Add active class to the corresponding #menu-bar element
                menuBarElements.forEach((menuBar) => {
                    if (submenuVisible && menuBar.parentElement.getAttribute("data-menus-id") === menuId) {
                        menuBar.classList.add("active");
                    } else {
                        menuBar.classList.remove("active");
                    }
                });

                updateSubMenuVisibility(); // Update submenu visibility
            });
        });

        updateSubMenuVisibility(); // Initial check
    });


    // menu bar search functionality
    document.addEventListener("DOMContentLoaded", function() {
        // console.log("DOM fully loaded");
        const searchInput  = document.getElementById("Search-Menu");
        const resultsContainer = document.getElementById("resultsContainer");
        const submenuItems = document.querySelectorAll(".new_sub_menu_items");

        searchInput.addEventListener("input", function() {
            // console.log("Search term entered: ", searchInput.value);
            const searchTerm = searchInput.value.toLowerCase().trim();
            resultsContainer.innerHTML = ""; // Clear previous results
            if (searchTerm === "") {
                resultsContainer.style.display = "none"; // Hide if input is empty
                return;
            }

            let found = false;
            submenuItems.forEach((submenu) => {
                const submenutextElement = submenu.querySelector(".megasubmenu");
                // console.log(submenutext);
                if(submenutextElement)
                {
                    const submenutext = submenutextElement.textContent.toLowerCase();
                    console.log(submenutext);
                    const menuId = submenu.getAttribute("data-parent-id");
                    const parentMenu = document.querySelector(`.menu-items .col-lg-12[data-menus-id="${menuId}"] .mg-item-content-right h6`);
                    if(parentMenu){
                    const parentMenuName = parentMenu.textContent.trim();
                    // console.log("Parent Menu Name:", parentMenuName);
                        if (submenutext.includes(searchTerm)) {
                            const link = submenu.querySelector("a");
                            // console.log(link);
                            found = true;
                            const resultDiv = document.createElement("div");
                            resultDiv.className = "search-result";

                            const submenuspan = document.createElement("span");
                            submenuspan.className = "submenu-span";
                            // submenuspan.textContent = submenutext;
                            const clonedLink = link.cloneNode(true); // Clone the existing <a> tag
                            clonedLink.textContent = submenutext;
                            submenuspan.appendChild(clonedLink);
                        
                            const parentmenuspan = document.createElement("span");
                            parentmenuspan.className = "parent-menu-span";
                            parentmenuspan.textContent = parentMenuName;

                            resultDiv.appendChild(submenuspan);
                            // resultDiv.appendChild(clonedLink);
                            resultDiv.appendChild(parentmenuspan);  

                            resultsContainer.appendChild(resultDiv);
                        }   
                    }
                }
                else {
                        console.warn("megasubmenu element not found in submenu:", submenu);
                }
                
                
                // console.log(parentMenu);
            });
            if (found) {
                resultsContainer.style.display = "block";
            } else {
                resultsContainer.style.display = "none"; // Hide if no results are found
            }
        });
    });





    // for the sticky menu on the top
    document.addEventListener('DOMContentLoaded', function() {
        var mainHeader = document.querySelector('.main-header');
        var topbar = document.querySelector('.topbar');

        if (!mainHeader || !topbar) {
            return; // Check if elements exist on the page
        }

        window.addEventListener('scroll', function() {
            var scrollTop = window.pageYOffset || document.documentElement.scrollTop;
            var headerHeight = topbar.offsetHeight;

            if (scrollTop > headerHeight) {
                mainHeader.classList.add('sticky');
                document.body.classList.add('sticky-active');
            } else {
                mainHeader.classList.remove('sticky');
                document.body.classList.remove('sticky-active');
            }
        });
    });
    // on click submenu
    document.addEventListener("DOMContentLoaded", function() {
        const mgItems = document.querySelectorAll('.mg-item');
        const submenuWrappers = document.querySelectorAll('.submenu-wrapper');
        const ofcanvusMenu = document.querySelector('.offcanvas-menu');

        mgItems.forEach(function(mgItem, index) {
            mgItem.addEventListener('click', function(event) {
                event.preventDefault();
                if (ofcanvusMenu.classList.contains('active')) {
                    submenuWrappers.forEach(function(wrapper, i) {
                        if (i === index) {
                            wrapper.classList.toggle('show');
                        } else {
                            wrapper.classList.remove('show');
                        }
                    });
                }
            });
        });

        // Listen for changes to the 'active' class on the 'ofcanvus-menu' element
        const observer = new MutationObserver(function(mutationsList) {
            for (let mutation of mutationsList) {
                if (mutation.type === 'attributes' && mutation.attributeName === 'class') {
                    if (!ofcanvusMenu.classList.contains('active')) {
                        submenuWrappers.forEach(function(wrapper) {
                            wrapper.classList.remove('show');
                        });
                    }
                }
            }
        });

        observer.observe(ofcanvusMenu, {
            attributes: true
        });
    });

    // document.addEventListener("DOMContentLoaded", function() {
    // let iblock = document.querySelector(".iblock");
    // const supportLink = document.querySelector(".support-link");
    // const supportContent = document.querySelector(".support-content");
    // supportLink.addEventListener("mouseenter", function() {
    // supportContent.style.display = "block";
    // });

    // supportLink.addEventListener("mouseleave", function() {
    // supportContent.style.display = "none";
    // });
    // });

    function livechat() {
        var Tawk_API = Tawk_API || {},
            Tawk_LoadStart = new Date();
        (function() {
            var s1 = document.createElement("script"),
                s0 = document.getElementsByTagName("script")[0];
            s1.async = true;
            s1.src = 'https://embed.tawk.to/6502e3550f2b18434fd87cab/1ha9kg1mq';
            s1.charset = 'UTF-8';
            s1.setAttribute('crossorigin', '*');
            s0.parentNode.insertBefore(s1, s0);
        })();
    }
    document.addEventListener('DOMContentLoaded', function() {
        "use strict";
        livechat();
    });

    document.addEventListener("DOMContentLoaded", function() {
        $('.searchInput').keypress(function(event) {
            if (event.which === 13) {
                $('#search-btn').click();
                $('#mobile-search-btn').click();
            }
        });
        const searchBtn = document.getElementById("search-btn");
        searchBtn.addEventListener("click", function(e) {
            e.preventDefault();
            let plan = document.getElementById("search-plan").value;
            let searchRoute = "{{ route('search', ['query' => ':plan']) }}";

            if (plan.trim() !== "") {
                window.location.href = searchRoute.replace(':plan', plan);
            }
        });

        document.getElementById("mobile-search-btn").addEventListener("click", function(e) {
            e.preventDefault();
            let plan = document.getElementById("mobile-search-plan").value;
            let searchRoute = "{{ route('search', ['query' => ':plan']) }}";

            if (plan.trim() !== "") {
                window.location.href = searchRoute.replace(':plan', plan);
            }
        })
    });

    function toggle(elementId) {
        var element = document.getElementById(elementId);
        if (element.style.display === "none") {
            element.style.display = "block";
        } else {
            element.style.display = "none";
        }
    }

    // Change Icon Script Start
    // $(document).ready(function() {
    //     $('#addMenu').click(function() {
    //         var menuIcon = $('#menuIcon');
    //         if (menuIcon.hasClass('fa-chevron-right')) {
    //             menuIcon.removeClass('fa-chevron-right').addClass('fa-chevron-left');
    //         } else {
    //             menuIcon.removeClass('fa-chevron-left').addClass('fa-chevron-right');
    //         }
    //     });
    // });
    // Change Icon Script End
</script>
