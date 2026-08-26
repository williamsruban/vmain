<x-page-open title=" Sitemap | VNETINDIA  " description="" image="" url="https://vnetindia.com/" />
<!-- changeable -->
@include('web.custom.custom-link')

<!-- changeable -->
@include('web.vnet.vnet-links')
@include('web.vnet.navbar')

<style>
        /* body {
            font-family: Calibri, Segoe, "Segoe UI", "Gill Sans", "Gill Sans MT", sans-serif;
        }

        It's supposed to look like a tree diagram
        .tree, .tree ul, .tree li {
            list-style: none;
            margin: 0;
            padding: 0;
            position: relative;
        }

        .tree {
            margin: 0 0 1em;
            text-align: center;
        }

        .tree,
        .tree ul {
            display: table;
            width: 100%;
        }

        .tree ul {
            width: 100%;
        }

        .tree li {
            display: table-cell;
            padding: .5em 0;
            vertical-align: top;
        }

        _________
        .tree li:before {
            outline: solid 1px #03234d;
            content: "";
            left: 0;
            position: absolute;
            right: 0;
            top: 0;
        }

        .tree li:first-child:before {
            left: 50%;
        }

        .tree li:last-child:before {
            right: 50%;
        }

        .tree code,
        .tree span {
            border: solid .1em #ffad03;
            border-radius: .2em;
            display: inline-block;
            margin: 0 .2em .5em;
            padding: .2em .5em;
            position: relative;
            font-size: calc(14px + (17 - 14) * ((100vw - 300px) / (1600 - 300)));
        }

        If the tree represents DOM structure
        .tree code {
            font-family: monaco, Consolas, 'Lucida Console', monospace;
        }

        |
        .tree ul:before,
        .tree code:before,
        .tree span:before {
            outline: solid 1px #03234d;
            content: "";
            height: .5em;
            left: 50%;
            position: absolute;
        }

        .tree ul:before {
            top: -.5em;
        }

        .tree code:before,
        .tree span:before {
            top: -.55em;
        }

        The root node doesn't connect upwards
        .tree > li {
            margin-top: 0;
        }

        .tree > li:before,
        .tree > li:after,
        .tree > li > code:before,
        .tree > li > span:before {
            outline: none;
        }
        .sitemap_scroll{
            overflow-x: scroll;
        } */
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
        body {
            font-family: "Rubik", sans-serif;
            margin: 0; /* Reset default body margin */
            padding: 0; /* Reset default body padding */
        }

        /* Center the section horizontally */
        section {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
        }

        /* Your existing vertical tree styles */

        .vertical-tree ul {
            padding-left: 30px;
        }

        .vertical-tree li {
            margin: 0px 0;
            list-style-type: none;
            position: relative;
            padding: 20px 5px 0px 5px;
        }

        .vertical-tree li::before {
            content: '';
            position: absolute;
            top: 0;
            width: 1px;
            height: 100%;
            right: auto;
            left: -20px;
            border-left: 2px solid #03234d;
            bottom: 50px;
        }

        .vertical-tree li::after {
            content: '';
            position: absolute;
            top: 34px;
            width: 25px;
            height: 20px;
            right: auto;
            left: -20px;
            border-top: 2px solid #03234d;
        }

        .vertical-tree li span {
            display: inline-block;
            padding: 8px 30px;
            text-decoration: none;
            background-color: #e1eafc;
            color: #03234d;
            border: 1px solid #e1eafc;
            font-size: calc(13px + (17 - 13) * ((100vw - 300px) / (1600 - 300)));
            border-radius: 4px;
        }

        .vertical-tree > ul > li::before,
        .vertical-tree > ul > li::after {
            border: 0;
        }

        .vertical-tree li:last-child::before {
            height: 34px;
        }

        .vertical-tree li span:hover,
        .vertical-tree li span:hover+ul li span {
            background-color: #03234d;
            color: #fff;
            border: 1px solid #03234d;
        }

        .vertical-tree li span:hover+ul li::after,
        .vertical-tree li span:hover+ul li::before,
        .vertical-tree li span:hover+ul::before,
        .vertical-tree li span:hover+ul ul::before {
            border-color: #fbba00;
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
        
        @media (max-width: 768px) {
            .sitemap_scroll{
                overflow: scroll;
            }
        }
        @media (max-width: 767px) {
         .whyarewe {
             display: block;
         }
     }
</style>
<page style="padding:0px;margin:0px;">
    <body>
        {{-- <section>
            <div class="row ml-0">
                <div class="col-xl-12 text-center mb-4">
                    <div class="service-title">
                        <h3 class="section-title" data-aos="fade-up"> Sitemap</h3>
                    </div>
                </div>
            </div>
            <center class="sitemap_scroll">
                <ul class="tree">
                    @foreach ($data as $node)
                        <li><span class="text-capitalize">{{ $node->title }}</span>
                            @if ($node->children->count() > 0)
                                @include('web.company.child', ['children' => $node->children])
                            @endif
                        </li>
                    @endforeach
                </ul>
            </center>
        </section> --}}
        <section>
            <div class="row ml-0">
                <div class="col-xl-12 text-center">
                    <div class="service-title">
                        <h3 class="section-title" data-aos="fade-up"> Sitemap</h3>
                    </div>
                </div>
            </div>
            <div class="vertical-tree">
                <ul>
                    @foreach ($data as $node)
                    <li>
                    <span class="text-capitalize">{{ $node->title }}</span>
                    @if ($node->children->count() > 0)
                            @include('web.company.child', ['children' => $node->children])
                        @endif
                    </li>
                    @endforeach
                </ul>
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

    </body>
</page>
   

<!-- main body Ends start -->
<!-- changeable -->
@include('web.vnet.footer')
@include('web.vnet.vnet-script')
@include('web.custom.custom-script')
<!-- changeable ends -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.matchHeight/0.7.2/jquery.matchHeight-min.js"></script>

<script>

    $(document).ready(function() {
        $('.match-height-item').matchHeight();
    });
</script>