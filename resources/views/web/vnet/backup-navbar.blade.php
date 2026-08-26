
<?php
use App\Http\Controllers\StaticController;
// use App\Models\Menu;
// $data = Menu::with(['submenu'=>function($q){
// $q->orderby('submenu_order','ASC');
// }])->where('status','ACTIVE')->orderby('menu_order','ASC')->get();
$menu = StaticController::fetch_all_menu();
?>
     <style>
        .plansboxo {
            height: auto;
        }

        .hide {
            display: none !important;
        }

        .jslink {
            cursor: pointer;
        }

        .jslink:hover {
            color: #06f;
        }

        #subclix li {
            margin: 8px 0px;
        }

        .client-set , .Support-set{
            display: none;
        } 
      
        /* css by vikash */
        .subcli {
            transition: 0.5s;
            top: 170px;
            transform:scale(0)
            /* margin-top: 0px !important; */
        }

        .subcli-hover:hover .subcli {
            top: 65px;
            transform: translateY(20px);
        }
        a:link {
            text-decoration :none;
         }

        @media (max-width: 768px){
            button.plain.dhide {
                display: none;
            }
            button.w-20.plain.t-left {
                width: 100%;
            }
        }
    </style>
<body>
    @include('extras.alert')
    <div class="wraper-v2-inner">
        <!-- ====== Header Starts ====== -->
        <header style='display:grid;' class='fixhead'>
            <div class="block bxnav small a-white" style='height: 40px;'>
                <div class='lg-w-30 noy noya f-right md-hidden' style='font-size: 80%;'>
                    <m class='link' style='border-right:1px solid;margin-right:5px;width:101px;'><a
                            href='callto:93 1300 1199'><b style='font-size:121%'>Sales </b><br>
                            <b> 93 1300 1199</b></a></m>
                    <m class='link' style='border-right:0px solid;margin-left:5px;width:101px;'><a
                            href='callto:63 7418 0749'><b style='font-size:121%'>Support</b><br>
                            <b> 63 7418 0749</b></a></m>
                </div>
                <div class='lg-w-30 noy f-left md-hidden'>
                    <m class='link' style='border-right:1px solid;'><a href="{{url('company/about-us')}}" name="About Us">About Us</a><a href="#"
                            name="Contact Us">Contact Us</a></m>
                    <m class='link' style='border-right:1px solid;'><a href="{{url('company/why-vnet')}}">Why<br>
                            VNET</a> </m>
                    <m class='link' style='border-right:1px solid;display:none;'><a href="#">Data<br>
                            Center</a> </m>
                    <m class='link' style='border-right:1px solid;'><a href="{{url('company/legal-info')}}">Legal <br>
                            Info</a> </m>
                    <m class='link'><a href="{{url('company/blog-faq')}}" name="Our Blog" class='nb link'> Blog</a> <a href="#">FAQ</a></m>
                </div>
                <div class='mblock dhide row'>
                    <div class='col-2'></div>
                    <div class='col-12'>
                        <v style='display:flex;padding:5px 0px;'><a href='callto:9313001199' class='col-6'
                                style='text-align:left;'>Sales: 9313001199</a><a href='callto:6374180749' class='col-6'
                                style='padding-right:8px;text-align:right;'>Support: 6374180749</a></v>
                        <m class='flex' style='margin:8px 0px;font-size:84%;'><a href="#" class='col'>About Us</a><a
                                href="#" class='col'>Why VNET</a> <a href="#" class='col'>Contact Us</a> <a href="#"
                                class='col'>Legal Info</a> <a href="#" class='hide'>Data Centers</a> <a
                                onclick="toggle('#widg')" class='col' name="Our Blog"> Show More</a></m>
                    </div>
                </div>
                <center>
                    <form method='get' action='#'>
                        <div class='w-30 md-hidden'>
                            <div class='w-100 md-w-100 jivasi flex' style='border:2px solid #fff;'>
                                <button class='f-right ordr-2 plain'
                                    style="padding: 0px 2%;margin-left: 1%;color:inherit;"><i
                                        style='color:inherit;font-size:151%;' class='mi-mif-search'></i></button>
                                <input type='text' class='w-85 plain' style='text-indent:11px;color:inherit;'
                                    placeholder="Try Searching 'VPS' Hosting"
                                    placeholderx='Search Products / Services / Plans' value='' name='q'>
                            </div>
                        </div>
                    </form>
                </center>
            </div>
            <!-- <div class="block bznav small a-white">
                <div class='xl-w-25 lg-w-25 noiy f-right md-hidden'>
                    <div class='iblock' href="#" name="Client Area" id="nsx1" onclick="toggle('#subcli')"> <i
                            class='mi-ic_fluent_chat_multiple_16_filled hide'></i><a>Client Area <i
                                class='mi-caret-down-fill' style='display:inline-block!important;'></i></a>
                        <div class='row collapse hide' id='subcli'
                            style='display:block;position: absolute;z-index: 999;left: 0;right: 0;margin: 0;margin-top: 21px;border-radius: 0px;'>
                            <div class="col-12 row ">
                                <div class="col-lg-8 row" style="color:#333;">
                                    <div class="col-8 p-0 row" style="padding: 0px!important;margin: 0px;">
                                        <li class='jslink col-lg-6' data-href=''>Manage Your Services</li>
                                        <li class='jslink col-lg-6' data-href=''>Deals & Offers</li>
                                        <li class='jslink col-lg-6' data-href=''>Raise a Support Ticket</li>
                                        <li class='jslink col-lg-6' data-href=''>Contact Us Page</li>
                                    </div>
                                    <v class='col'></v>
                                </div>
                                <div class="col row"></div>
                                <div class="col-lg-3 row"><br>
                                    <br>
                                    <k class="col-12 row">
                                        <button data-href="https://web.vnetdev.host/client/login"
                                            style='transform:scale(0.8);color:#fff;'
                                            class='jslink btn btn-success col-6'>Login</button>
                                        <button data-href="{{url('register')}}" style='color:#fff;transform:scale(0.8);'
                                            class='jslink btn btn-primary col-6'>Register</button>
                                        <button data-href="{{url('forgot-password')}}"
                                            style='transform:scale(0.9);color:#fff;'
                                            class='jslink btn btn-warning col-12'>Forgot Password</button>
                                    </k>
                                </div>
                            </div>
                            <k style="min-height: 11px;cursor:pointer;display:block;padding: 0px 11px;color:#ff0000;"
                                onclick="toggle('#subcli')" class="col-12">
                                <k onclick="toggle('#subcli')" style="font-weight:800;font-size:75%;"> X Close This
                                    Popup</k>
                            </k>
                        </div>
                    </div>
                    <div class='iblock' href="#" name="Support Page" id="nsx2" onclick="toggle('#subclix')"> <i
                            class='mi-ic_fluent_chat_multiple_16_filled hide'></i><a>24*7 Support <i
                                class='mi-caret-down-fill' style='display:inline-block!important;'></i></a>
                        <div class='collapse hide' id='subclix'
                            style='display:block;position: absolute;z-index: 999;left: 0;right: 0;margin: 0;margin-top: 21px;border-radius: 0px;'>
                            <div class="col-12 row ">
                                <button class='w-20 plain t-left'
                                    style='font-size: 151%;padding: 21px 18px;border: 1px solid #dbdbdb;border-radius: 14px;background: #f1f1f1;transform: scale(0.9);'>
                                    <h1><i class="mi-ic_fluent_mail_unread_16_regular" style="color: #ff005c;"></i><br>
                                        <small style='margin-top:6px;display:block;font-weight:500;font-size:44%;'>EMAIL
                                            SUPPORT</small>
                                    </h1>
                                    <small><small>Mail us at below email ids, if you are not our register customer. <br>
                                            <box style='text-align:left;display:block;margin-top:6px;'>
                                                <k class='jslink' data-href='mailto:support@vnetindia.com'>Support :
                                                    support@vnetindia.com</k>
                                                <br>
                                                <k class='jslink' data-href='mailto:billing@vnetindia.com'>Billing :
                                                    billing@vnetindia.com</k>
                                                <br>
                                                <k class='jslink' data-href='mailto:sales@vnetindia.com'>Sales:
                                                    sales@vnetindia.com</k>
                                            </box>
                                        </small></small>
                                </button>
                                <button class='w-20 plain t-left'
                                    style='font-size: 151%;padding: 21px 18px;border: 1px solid #dbdbdb;border-radius: 14px;background: #f1f1f1;transform: scale(0.9);'>
                                    <h1><i class="mi-ic_fluent_call_exclamation_20_filled"
                                            style="color:#0c9d0c;"></i><br>
                                        <small style='margin-top:6px;display:block;font-weight:500;font-size:44%;'>PHONE
                                            SUPPORT</small>
                                    </h1>
                                    <small><small>Call us at below number 24x7, for support keep your ticket number
                                            handy.
                                            <box style='text-align:left;display:block;margin-top:6px;'>
                                                <k class='jslink' data-href='callto:+916374180749'>Support : +91 6374
                                                    180 749</k>
                                                <br>
                                                <k class='jslink' data-href='callto:+916374180749'>Billing : +91 93 1311
                                                    0099</k>
                                                <br>
                                                <k class='jslink' data-href='mailto:+918056771199'>Sales: +91 93 1300
                                                    1199</k>
                                            </box>
                                        </small></small>
                                </button>
                                <button class='w-20 plain t-left'
                                    style='font-size: 151%;padding: 21px 18px;border: 1px solid #dbdbdb;border-radius: 14px;background: #f1f1f1;transform: scale(0.9);'>
                                    <h1><i class="mi-ic_fluent_chat_multiple_16_filled" style="color:#0066ff;"></i><br>
                                        <small style='margin-top:6px;display:block;font-weight:500;font-size:44%;'>LIVE
                                            CHAT</small>
                                    </h1>
                                    <small><small>Chat with our sales/support/billing team. Support are available
                                            24x7.</small></small><br>
                                    <br>
                                    <k class='btn btn-primary' onclick="Tawk_API.toggle()">Start Live Chat</k>
                                </button>
                                <button class='w-20 plain t-left'
                                    style='font-size: 151%;padding: 21px 18px;border: 1px solid #dbdbdb;border-radius: 14px;background: #f1f1f1;transform: scale(0.9);'>
                                    <h1><i class="mi-ic_fluent_gift_card_money_24_regular"
                                            style="color:orange;"></i><br>
                                        <small
                                            style='margin-top:6px;display:block;font-weight:500;font-size:44%;'>SUBMIT A
                                            TICKET</small>
                                    </h1>
                                    <small><small>The fastest way to resolve your issue submit ticket from client
                                            area.</small></small><br>
                                    <br>
                                    <k class='btn btn-primary jslink' style='color:#fff!important' data-href="#">Submit
                                        A Ticket</k>
                                </button>
                                <button class='w-20 plain t-left'
                                    style='font-size: 151%;padding: 21px 18px;border: 1px solid #dbdbdb;border-radius: 14px;background: #f1f1f1;transform: scale(0.9);'>
                                    <h1><i class="mi-whatsapp" style="color:#0c9d0c;"></i><br>
                                        <small
                                            style='margin-top:6px;display:block;font-weight:500;font-size:44%;'>WHATSAPP
                                            SUPPORT</small>
                                    </h1>
                                    <small><small>Message us at our whatsapp number, by clicking the button below, we're
                                            happy to help 24x7.</small></small><br>
                                    <br>
                                    <k class='btn btn-primary jslink' style='color:#fff!important'
                                        data-href="https://wa.me/+916374180749">Click here to Start</k>
                                </button>
                            </div>
                            <k style="min-height: 11px;cursor:pointer;display:block;padding: 0px 11px;color:#ff0000;"
                                onclick="toggle('#subclix')" class="col-12">
                                <k onclick="toggle('#subclix')" style="font-weight:800;font-size:75%;"> X Close This
                                    Popup</k>
                            </k>
                        </div>
                    </div>
                    <a onclick="Tawk_API.toggle()" class="no-border border-0"><i class='mi-cart2'></i> Live Chat </a> <a
                        onclick="Tawk_API.toggle()" class="no-border border-0" style="margin-right: 0;"><i
                            class='mi-cart2'></i></a>
                </div>
                <div class='xl-w-25 lg-w-25 noiy f-left md-hidden'> <a href="#"><i
                            class='mi-ic_fluent_sanitize_20_filled'></i> Partners </a> <a href="#"><i
                            class='mi-ic_fluent_building_20_filled'></i> Resellers </a> <a href="#"><i
                            class='mi-ic_fluent_star_12_filled'></i> Afiiliate </a> <a href="#" class="no-border border-0"><i
                            class='mi-ic_fluent_star_12_filled'></i> Refer & Earn </a> </div>
                <center>
                    <div class='xl-w-25 lg-w-30 md-w-100'>
                        <button class="loliya dhide" style="float: left;margin-top:18px;margin-left:5px;"
                            onclick="toggle('#lohead')"><i class='mi-list' style='margin-left:4px;'></i>ALL</button>
                        <button class="plain dhide"
                            style="float:left;opacity:0;pointer-events:none;color:#fff;padding:11px;font-size: 151%;"
                            onclick="toggle('#lohead')"><i class='mi-ic_fluent_align_left_16_filled'></i></button>
                        <button class="plain dhide" style="float:right;color:#fff;padding: 26px 15px;font-size: 151%;"
                            onclick="toggle('#lohead')"><i class='mi-ic_fluent_align_left_16_filled'></i></button>
                        <a href='./'><img alt="VNET Logo" src="{{asset('web/vnet/images/logo.png')}}"
                                style="height:60px;margin-left:11px;"></a>
                    </div>
                </center>
            </div> -->

    <!-- code by vikash -->
    <div class="block bznav small a-white">
                <div class='xl-w-25 lg-w-25 noiy f-right md-hidden'>
                    <div class='iblock' href="#" name="Client Area"><a href="#" class="subcli-hover">Client Area <i
                                class='mi-caret-down-fill' style='display:inline-block!important;'></i>
                        <div class='row subcli' id='subcli'
                            style=';position: absolute;z-index: 999;left: 0;right: 0;margin: 0;border-radius: 0px;'>
                            <div class="col-12 row ">
                                <div class="col-lg-8 row" style="color:#333;">
                                    <div class="col-8 p-0 row" style="padding: 0px!important;margin: 0px;">
                                        <li class='jslink col-lg-6' data-href=''>Manage Your Services</li>
                                        <li class='jslink col-lg-6' data-href=''>Deals & Offers</li>
                                        <li class='jslink col-lg-6' data-href=''>Raise a Support Ticket</li>
                                        <li class='jslink col-lg-6' data-href=''>Contact Us Page</li>
                                    </div>
                                    <v class='col'></v>
                                </div>
                                <div class="col row"></div>
                                <div class="col-lg-3 row"><br>
                                    <br>
                                    <k class="col-12 row">
                                        <button data-href="{{url('client/login')}}"
                                            style='transform:scale(0.8);color:#fff;'
                                            class='jslink btn btn-success col-6'>Login</button>
                                        <button data-href="{{url('register')}}" style='color:#fff;transform:scale(0.8);'
                                            class='jslink btn btn-primary col-6'>Register</button>
                                        <button data-href="{{url('forgot-password')}}"
                                            style='transform:scale(0.9);color:#fff;'
                                            class='jslink btn btn-warning col-12'>Forgot Password</button>
                                    </k>
                                </div>
                            </div>
                            <k style="min-height: 11px;cursor:pointer;display:block;padding: 0px 11px;color:#ff0000;"
                                onclick="toggle('#subcli')" class="col-12">
                                <k onclick="toggle('#subcli')" style="font-weight:800;font-size:75%;"> X Close This
                                    Popup</k>
                            </k>
                        </div>
                            </a>
                 
                    </div>
                    <div class='iblock' name="SupportPage"><a href="#" class="subcli-hover">24*7 Support <i
                                class='mi-caret-down-fill' style='display:inline-block!important;'></i>
                    <div class='subcli' id='subclix'
                            style='position: absolute;z-index: 999;left: 0;right: 0;margin: 0;border-radius: 0px;'>
                            <div class="col-12 row ">
                                <button class='w-20 plain t-left'
                                    style='font-size: 151%;padding: 21px 18px;border: 1px solid #dbdbdb;border-radius: 14px;background: #f1f1f1;transform: scale(0.9);'>
                                    <h1><i class="mi-ic_fluent_mail_unread_16_regular" style="color: #ff005c;"></i><br>
                                        <small style='margin-top:6px;display:block;font-weight:500;font-size:44%;'>EMAIL
                                            SUPPORT</small>
                                    </h1>
                                    <small><small>Mail us at below email ids, if you are not our register customer. <br>
                                            <box style='text-align:left;display:block;margin-top:6px;'>
                                                <k class='jslink' data-href='mailto:support@vnetindia.com'>Support :
                                                    support@vnetindia.com</k>
                                                <br>
                                                <k class='jslink' data-href='mailto:billing@vnetindia.com'>Billing :
                                                    billing@vnetindia.com</k>
                                                <br>
                                                <k class='jslink' data-href='mailto:sales@vnetindia.com'>Sales:
                                                    sales@vnetindia.com</k>
                                            </box>
                                        </small></small>
                                </button>
                                <button class='w-20 plain t-left'
                                    style='font-size: 151%;padding: 21px 18px;border: 1px solid #dbdbdb;border-radius: 14px;background: #f1f1f1;transform: scale(0.9);'>
                                    <h1><i class="mi-ic_fluent_call_exclamation_20_filled"
                                            style="color:#0c9d0c;"></i><br>
                                        <small style='margin-top:6px;display:block;font-weight:500;font-size:44%;'>PHONE
                                            SUPPORT</small>
                                    </h1>
                                    <small><small>Call us at below number 24x7, for support keep your ticket number
                                            handy.
                                            <box style='text-align:left;display:block;margin-top:6px;'>
                                                <k class='jslink' data-href='callto:+916374180749'>Support : +91 6374
                                                    180 749</k>
                                                <br>
                                                <k class='jslink' data-href='callto:+916374180749'>Billing : +91 93 1311
                                                    0099</k>
                                                <br>
                                                <k class='jslink' data-href='mailto:+918056771199'>Sales: +91 93 1300
                                                    1199</k>
                                            </box>
                                        </small></small>
                                </button>
                                <button class='w-20 plain t-left'
                                    style='font-size: 151%;padding: 21px 18px;border: 1px solid #dbdbdb;border-radius: 14px;background: #f1f1f1;transform: scale(0.9);'>
                                    <h1><i class="mi-ic_fluent_chat_multiple_16_filled" style="color:#0066ff;"></i><br>
                                        <small style='margin-top:6px;display:block;font-weight:500;font-size:44%;'>LIVE
                                            CHAT</small>
                                    </h1>
                                    <small><small>Chat with our sales/support/billing team. Support are available
                                            24x7.</small></small><br>
                                    <br>
                                    <k class='btn btn-primary' onclick="Tawk_API.toggle()">Start Live Chat</k>
                                </button>
                                <button class='w-20 plain t-left'
                                    style='font-size: 151%;padding: 21px 18px;border: 1px solid #dbdbdb;border-radius: 14px;background: #f1f1f1;transform: scale(0.9);'>
                                    <h1><i class="mi-ic_fluent_gift_card_money_24_regular"
                                            style="color:orange;"></i><br>
                                        <small
                                            style='margin-top:6px;display:block;font-weight:500;font-size:44%;'>SUBMIT A
                                            TICKET</small>
                                    </h1>
                                    <small><small>The fastest way to resolve your issue submit ticket from client
                                            area.</small></small><br>
                                    <br>
                                    <k class='btn btn-primary jslink' style='color:#fff!important' data-href="#">Submit
                                        A Ticket</k>
                                </button>
                                <button class='w-20 plain t-left'
                                    style='font-size: 151%;padding: 21px 18px;border: 1px solid #dbdbdb;border-radius: 14px;background: #f1f1f1;transform: scale(0.9);'>
                                    <h1><i class="mi-whatsapp" style="color:#0c9d0c;"></i><br>
                                        <small
                                            style='margin-top:6px;display:block;font-weight:500;font-size:44%;'>WHATSAPP
                                            SUPPORT</small>
                                    </h1>
                                    <small><small>Message us at our whatsapp number, by clicking the button below, we're
                                            happy to help 24x7.</small></small><br>
                                    <br>
                                    <k class='btn btn-primary jslink' style='color:#fff!important'
                                        data-href="https://wa.me/+916374180749">Click here to Start</k>
                                </button>
                            </div>
                            <k style="min-height: 11px;cursor:pointer;display:block;padding: 0px 11px;color:#ff0000;"
                                onclick="toggle('#subclix')" class="col-12">
                                <k onclick="toggle('#subclix')" style="font-weight:800;font-size:75%;"> X Close This
                                    Popup</k>
                            </k>
                        </div>
                            </a>
                   
                    </div>
                    <a onclick="Tawk_API.toggle()" class="no-border border-0"><i class='mi-cart2'></i> Live Chat </a> <a
                        onclick="Tawk_API.toggle()" class="no-border border-0" style="margin-right: 0;"><i
                            class='mi-cart2'></i></a>
                </div>
                <div class='xl-w-25 lg-w-25 noiy f-left md-hidden'> <a href="{{url('company/partner')}}"><i
                            class='mi-ic_fluent_sanitize_20_filled'></i> Partners </a> <a href="{{url('company/reseller')}}"><i
                            class='mi-ic_fluent_building_20_filled'></i> Resellers </a> <a href="{{url('company/affiliate')}}"><i
                            class='mi-ic_fluent_star_12_filled'></i> Afiiliate </a> <a href="{{url('company/refer-and-earn')}}" class="no-border border-0"><i
                            class='mi-ic_fluent_star_12_filled'></i> Refer & Earn </a> </div>
                <center>
                    <div class='xl-w-25 lg-w-30 md-w-100'>
                        <button class="loliya dhide" style="float: left;margin-top:18px;margin-left:5px;"
                            onclick="toggle('#lohead')"><i class='mi-list' style='margin-left:4px;'></i>ALL</button>
                        <button class="plain dhide"
                            style="float:left;opacity:0;pointer-events:none;color:#fff;padding:11px;font-size: 151%;"
                            onclick="toggle('#lohead')"><i class='mi-ic_fluent_align_left_16_filled'></i></button>
                        <button class="plain dhide" style="float:right;color:#fff;padding: 26px 15px;font-size: 151%;"
                            onclick="toggle('#lohead')"><i class='mi-ic_fluent_align_left_16_filled'></i></button>
                        <a href='./'><img alt="VNET Logo" src="{{asset('web/vnet/images/logo.png')}}"
                                style="height:60px;margin-left:11px;"></a>
                    </div>
                </center>
            </div>

            <div class='mblock dhide row a-white' style='background: #0e2f93;padding:8px 16px;font-size:75%;'> <a
                    href='#' class='col-4 client-area' style='text-align:center;'>Client Area <i
                    class='mi-caret-down-fill' style='display:inline-block!important;'></i></a>
                    <div class='row   client-set' id='subcli'
                    style='position: absolute;z-index: 999;left: 0;right: 0;margin: 0;margin-top: 21px;border-radius: 0px;'>
                    <div class="col-12 row ">
                        <div class="col-lg-8 row" style="color:#333;">
                            <div class="col-8 p-0 row" style="padding: 0px!important;margin: 0px;">
                                <li class='jslink col-lg-6' data-href=''>Manage Your Services</li>
                                <li class='jslink col-lg-6' data-href=''>Deals & Offers</li>
                                <li class='jslink col-lg-6' data-href=''>Raise a Support Ticket</li>
                                <li class='jslink col-lg-6' data-href=''>Contact Us Page</li>
                            </div>
                            <v class='col'></v>
                        </div>
                        <div class="col row"></div>
                        <div class="col-lg-3 row"><br>
                            <br>
                            <k class="col-12 row">

                            @if(session()->has('USER'))

                            <button data-href="{{url('client/dashboard')}}"
                                            style='transform:scale(0.8);color:#fff;'
                                            class='jslink btn btn-primary col-6'>Dashboard</button>
                            @else
                                <button data-href="https://web.vnetdev.host/client/login"
                                    style='transform:scale(0.8);color:#fff;'
                                    class='jslink btn btn-success col-6'>Login</button>
                                <button data-href="{{url('client/register')}}" style='color:#fff;transform:scale(0.8);'
                                    class='jslink btn btn-primary col-6'>Register</button>
                                <button data-href="{{url('client/forgot-password')}}"
                                    style='transform:scale(0.9);color:#fff;'
                                    class='jslink btn btn-warning col-12'>Forgot Password</button>
                            @endif
                            </k>
                        </div>
                    </div>
                    <k style="min-height: 11px;cursor:pointer;display:block;padding: 0px 11px;color:#ff0000;"
                        onclick="toggle('#subcli')" class="col-12">
                        <k onclick="toggle('#subcli')" style="font-weight:800;font-size:75%;"> X Close This
                            Popup</k>
                    </k>
                </div>
                     <a href='#' class='col-4 Support'style='text-align:center;'>24*7 Support <i
                        class='mi-caret-down-fill' style='display:inline-block!important;'></i>
                    </a>

                    <div class='collapse Support-set' id='subclix'
                    style='position: absolute;z-index: 999;left: 0;right: 0;margin: 0;margin-top: 21px;border-radius: 0px;'>
                    <div class="col-12 row ">
                        <button class='w-20 plain t-left'
                            style='font-size: 151%;padding: 21px 18px;border: 1px solid #dbdbdb;border-radius: 14px;background: #f1f1f1;transform: scale(0.9);'>
                            <h1><i class="mi-ic_fluent_mail_unread_16_regular" style="color: #ff005c;"></i><br>
                                <small style='margin-top:6px;display:block;font-weight:500;font-size:44%;'>EMAIL
                                    SUPPORT</small>
                            </h1>
                            <small><small>Mail us at below email ids, if you are not our register customer. <br>
                                    <box style='text-align:left;display:block;margin-top:6px;'>
                                        <k class='jslink' data-href='mailto:support@vnetindia.com'>Support :
                                            support@vnetindia.com</k>
                                        <br>
                                        <k class='jslink' data-href='mailto:billing@vnetindia.com'>Billing :
                                            billing@vnetindia.com</k>
                                        <br>
                                        <k class='jslink' data-href='mailto:sales@vnetindia.com'>Sales:
                                            sales@vnetindia.com</k>
                                    </box>
                                </small></small>
                        </button>
                        <button class='w-20 plain t-left'
                            style='font-size: 151%;padding: 21px 18px;border: 1px solid #dbdbdb;border-radius: 14px;background: #f1f1f1;transform: scale(0.9);'>
                            <h1><i class="mi-ic_fluent_call_exclamation_20_filled"
                                    style="color:#0c9d0c;"></i><br>
                                <small style='margin-top:6px;display:block;font-weight:500;font-size:44%;'>PHONE
                                    SUPPORT</small>
                            </h1>
                            <small><small>Call us at below number 24x7, for support keep your ticket number
                                    handy.
                                    <box style='text-align:left;display:block;margin-top:6px;'>
                                        <k class='jslink' data-href='callto:+916374180749'>Support : +91 6374
                                            180 749</k>
                                        <br>
                                        <k class='jslink' data-href='callto:+916374180749'>Billing : +91 93 1311
                                            0099</k>
                                        <br>
                                        <k class='jslink' data-href='mailto:+918056771199'>Sales: +91 93 1300
                                            1199</k>
                                    </box>
                                </small></small>
                        </button>
                        <button class='w-20 plain t-left'
                            style='font-size: 151%;padding: 21px 18px;border: 1px solid #dbdbdb;border-radius: 14px;background: #f1f1f1;transform: scale(0.9);'>
                            <h1><i class="mi-ic_fluent_chat_multiple_16_filled" style="color:#0066ff;"></i><br>
                                <small style='margin-top:6px;display:block;font-weight:500;font-size:44%;'>LIVE
                                    CHAT</small>
                            </h1>
                            <small><small>Chat with our sales/support/billing team. Support are available
                                    24x7.</small></small><br>
                            <br>
                            <k class='btn btn-primary' onclick="Tawk_API.toggle()">Start Live Chat</k>
                        </button>
                        <button class='w-20 plain t-left'
                            style='font-size: 151%;padding: 21px 18px;border: 1px solid #dbdbdb;border-radius: 14px;background: #f1f1f1;transform: scale(0.9);'>
                            <h1><i class="mi-ic_fluent_gift_card_money_24_regular"
                                    style="color:orange;"></i><br>
                                <small
                                    style='margin-top:6px;display:block;font-weight:500;font-size:44%;'>SUBMIT A
                                    TICKET</small>
                            </h1>
                            <small><small>The fastest way to resolve your issue submit ticket from client
                                    area.</small></small><br>
                            <br>
                            <k class='btn btn-primary jslink' style='color:#fff!important' data-href="#">Submit
                                A Ticket</k>
                        </button>
                        <button class='w-20 plain t-left'
                            style='font-size: 151%;padding: 21px 18px;border: 1px solid #dbdbdb;border-radius: 14px;background: #f1f1f1;transform: scale(0.9);'>
                            <h1><i class="mi-whatsapp" style="color:#0c9d0c;"></i><br>
                                <small
                                    style='margin-top:6px;display:block;font-weight:500;font-size:44%;'>WHATSAPP
                                    SUPPORT</small>
                            </h1>
                            <small><small>Message us at our whatsapp number, by clicking the button below, we're
                                    happy to help 24x7.</small></small><br>
                            <br>
                            <k class='btn btn-primary jslink' style='color:#fff!important'
                                data-href="https://wa.me/+916374180749">Click here to Start</k>
                        </button>
                    </div>
                    <k style="min-height: 11px;cursor:pointer;display:block;padding: 0px 11px;color:#ff0000;"
                        onclick="toggle('#subclix')" class="col-12">
                        <k onclick="toggle('#subclix')" style="font-weight:800;font-size:75%;"> X Close This
                            Popup</k>
                    </k>
                </div>

                     <a href='#' class='col-4'
                    style='text-align:center;'>Live
                    Chat</a> </div>
            <div class=" bnnav small a-white md-hidden row" id='woahAttr'
                style="max-width: 100%;width: 100%;height:40px;padding:0px 1%;margin:0px;box-shadow: 0px 11px 21px -4px #00000021;">
                <button class="loliya"
                    style="float: left;position: absolute;margin-top:0px;margin-left:-11px;display: flex;z-index:99; width: 50px;"
                    onclick="toggle('#lohead')"> ALL</button>
                <button class="loliya" id="addMenu"
                    style="position: absolute;margin-left:0px;margin-top:0px;width:50px;right: 0px;"
                    onclick="sPmenu()">More
                </button>
                <button class="loliya" id="remMenu"
                    style="position: absolute;margin-left:0px;margin-top:0px;width:50px;right: 0px;display:none;"
                    onclick="sMmenu()">More </button>
                  <scroll id="scroll"
                        style="display: flex;margin-top:0px;padding: 0px;margin-left:2%;width: -webkit-fill-available;">
                        <?php $sl=1;?>
                        @foreach($menu as $key => $item)
                        <?php $menu_name = $item->menu_fname.$item->menu_lname?>
                        <div class='headlink' data-toggle='collapse' aria-expanded='false' data-target='#{{$menu_name}}' num='{{$menu_name}}'>
                            <a data-href='#' class='recua jslink'>{{$item->menu_fname}}<br>{{$item->menu_lname}}</a>
                            <div class='row collapse subhead' id='{{$menu_name}}{{$key + 1}}' style='display:none;'>
                                <div class='col-lg-12 rightmsubhead' style='pointer-events:none;height:auto;'>



                                    <vscroll class='row'>
                                        @foreach ($item->submenu as $row)
                                        <div class='' style='width:16.5%;padding:0;margin:0;'>

                                            <a style='' href='{{url(strtolower($row->slug))}}'
                                                class='vibbak relv-2' >
                                                <kv>{{$row->submenu}}</kv>
                                            </a>
                                          

                                        </div>

                                        @endforeach

                                    </vscroll>




                                </div>
                            </div>
                        </div>
                        @endforeach
                    </scroll>
            </div>
        </header>
          <lohead id='lohead' class='hide'>
            <div id="accordion">
                <?php $sl=1;?>
                @foreach($menu as $item)
                <?php $menu_name =  $item->menu_fname.$item->menu_lname?>
                <div class="card">
                  <div class="card-header" id="headingOne">
                    <h5 class="mb-0">
                      <button class="text-dark"  data-toggle="collapse" data-target="#{{strtolower($menu_name)}}" aria-expanded="true" aria-controls="collapseOne">
                        {{$item->menu_fname}}   {{$item->menu_lname}}
                      </button>
                    </h5>
                  </div>

                  <div id="{{strtolower($menu_name)}}" class="collapse " aria-labelledby="headingOne" data-parent="#accordion">
                    <button onclick="toggle('#lohead')" style="position:absolute;margin-left: 80%;background: #fff;"><i class="fa fa-close"></i></button>
                    <hr>
                    @foreach ($item->submenu as $sub)

                    <div class="card-body">

                     <a href="{{url(strtolower($sub->slug))}}"><span class="mx-3">{{$sub->submenu}}</span></a>
                    </div><hr>
                    @endforeach
                  </div>
                </div>
                @endforeach
              </div>

        </lohead>
        <!-- ====== Header End ====== -->

        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

        <script>
            $(document).ready(function(){
              $(".client-area").click(function(){
                $(".client-set").toggle();
              });
            });
            </script>
        <script>
            $(document).ready(function(){
              $(".Support").click(function(){
                $(".Support-set").toggle();
              });
            });
         </script>