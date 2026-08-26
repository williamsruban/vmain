<x-page-open title=" Refer and Earn | VNETINDIA  " description="" image="" url="https://vnetindia.com/" />
<!-- changeable -->
@include('web.custom.custom-link')

<!-- changeable -->
@include('web.vnet.vnet-links')
@include('web.vnet.navbar')

<!-- main body area start -->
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
    .feature_area_2 .slick-slide img {
        display: block;
        width: 40% !important;
    }
    .single_feature_item_2 {
        margin: 30px 30px 50px 0;
    }
    #Benefits-linux-reseller .service-wrap{
        padding: 30px 30px;
    }
    .feature_area_2 .slick-prev::before {
        font-family: FontAwesome;
        content: "\f053";
        color: #ffad03;
    }

    .feature_area_2 .slick-next::before  {
        font-family: FontAwesome;
        content: "\f054";
        color: #ffad03;
    }
    .feature_area_2 .slick-prev, .slick-next {
        border: 1px solid #03234d !important;
        width: 35px;
        height: 35px;
        z-index: 1;
    }
    p {
        font-size: 15px;
    }

    @media (max-width: 1024px) {
        .feature_area_2 .slick-prev {
            left: -12px;
        }
        #Benefits-linux-reseller .service-wrap{
            padding: 30px 30px;
        }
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
<page style="padding:0px 0px;margin:0px;display:block;width:100%;">
   
    <div class="wantfree">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <p>Join Our VNET Family, by signing up to our</p>
                    <h3 class="section-title" >Referral Partner Program</h3>
                    <p>
                        For we understand the need for one-stop Web Hosting Solution that simplifies things.
                    </p>
                    <a href="{{ url('/client/plancomparison') }}?submenu_slug=linux-vps"  target="_blank" class="talk btn-custom-primary btn-yellow"><i class="mi-ic_fluent_glance_20_filled"></i> Explore Features</a>
                    <a href="{{ url('/client/plancomparison') }}?submenu_slug=linux-vps" target="_blank" class="talk btn-custom-primary btn-yellow Programs_mt"><i class="mi-ic_fluent_megaphone_loud_24_filled"></i> Showcase Plans</a>
                </div>
                <div class="col-lg-6">
                        <img  src='{{ asset('web/images/Referral.png') }}' style="filter:hue-rotate(360deg);" alt="#">
                </div>
            </div>
        </div>
    </div> 
   
    <section class="feature_area_13 section_padding_2">
        <div class="container">
            <div class="row justify-content-center ">
                <div class="col-md-8">
                    <div class="section_main_6">
                        <h3 class="section-title text-center">What Makes Our Hosting Best</h3>
                        <p class="text-center" data-aos="fade-right">
                            VNET India provides highly reliable Web Hosting Solutions at the most affordable cost. Here you will find all the relevant reasons That why you should choose us for all your web hosting and development needs.
                        </p>
                    </div>
                </div>
            </div>
            <div class="row">
                    <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6">
                        <div class="single_feature_item_13 match-height-item" style="">
                            <i class="mi-user-plus choose_icon"></i>
                            <h3>Cost Benefits</h3>
                            <p>11 years ago, when we started with VNET India, we knew the frustration and urgent need for a one-stop hosting solution. We know that customers need a web hosting service that can take care of all their hosting needs in one place, so that they don’t have waste time trying to find support in ten different places. This is where VNET India thrives by providing everything under one umbrella.</p>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6">
                        <div class="single_feature_item_13 match-height-item" style="">
                            <i class="mi-mi-slader choose_icon" ></i>
                            <h3>Carrier Neutral</h3>
                            <p> It is said that if you want something done perfectly, do it yourself. We always take care of our customers which is why we have a dedicated 24/7/365 In-house customer support team. Support is the most important feature of a Web Hosting Provider so that the clients can get experts help when they need it.</p>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6">
                        <div class="single_feature_item_13 match-height-item" style="">
                            <i class="mi-ic_fluent_contact_card_ribbon_16_regular choose_icon"></i>
                            <h3>High Uptime </h3>
                            <p>Uptime is the duration that shows the availability of your website for accessibility across the globe. What if, the hosting server is down? Your website will be down and you would lose hard-earned credibility, and much more. Always choose a fast shared hosting server with good uptime performance. Enquire about server quality, maintenance schedule, data centers location, and more to be double sure about uptime.</p>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6">
                        <div class="single_feature_item_13 match-height-item" style="">
                            <i class="mi-shield-fill-check choose_icon"></i>
                            <h3>Multi-Layered Security </h3>
                            <p>Security is a major concern for many people especially when it comes to their data. The internet is full of hackers, malware, and viruses that can compromise the security of your stuff. There are limited efficient ways to protect your online identity and files. Tools such as VPN and Antivirus work well for people who want to protect their server from cyber attacks and other threats. But we provide these services and more to ensure the safety of your data.</p>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6">
                        <div class="single_feature_item_13 match-height-item" style="">
                            <i class="mi-hexagon-half choose_icon"></i>
                            <h3>Technical Advantage</h3>
                            <p>Our blazing fast servers makes us one of the best web hosting companies. We use the industry’s leading brand’s hardware for efficient and secure storage. We always ensure that we are using the best technology to provide you with a reliable Hosting Solution that will not let you down at any point. With our real-time monitoring in place, we ensure stability of all our hosting servers so that your only focus is your web development.</p>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6">
                        <div class="single_feature_item_13 match-height-item" style="">
                            <i class="mi-hexagon-half choose_icon"></i>
                            <h3>Years of Experience</h3>
                            <p>Our state-of-art-Data Center highly focuses on reliability & security, We provide best-in-class services and powerful servers tailored to fulfill your needs.Our Tier-3 Data center enables us to provide you with a guaranteed uptime of 99.99%. How? Because we have been providing web hosting solutions from more than 11 years by now and we've done exceptionally well with our client base. So why wait? Give us a chance, and see for yourself.</p>
                        </div>
                    </div>
            </div>
        </div>
    </section>

    <section class="feature_area_2">
        <div class="container">
            <div class="mb-3">
                <h3 class="section-title text-center" data-aos="fade-up"> Still not Satisfied? <span>
                    We got More.</span></h3>
                <p> VNET has been a significant player in the hosting industry for more than 10 years. Hence, our tech team has developed a sharp tech acumen into your business needs and offers you a holistic solution tailored to your requirements.</p>
            </div>
            <div class="row business_slider">
                <div class="col-lg-6 col-md-6">
                    <div class="single_feature_item_2 match-height-item">
                        <div class="feature_icon d-flex align-items-center justify-content-center">
                            <i class="mi-codesandbox"></i>
                        </div>
                        <h3>Cloudfare</h3>
                        <p>Provides CDN services, DDoS mitigation, Internet security, and distributed domain name server services.
                        <img src="{{ asset('web/home/images/star.png') }}" class='col-2 mt-2' style='float:right;'></p>
                        
                    </div>
                </div>
                <div class="col-lg-6 col-md-6">
                    <div class="single_feature_item_2 match-height-item">
                        <div class="feature_icon d-flex align-items-center justify-content-center">
                            <i class="mi-zap"></i>
                        </div>
                        <h3>Superfast Server</h3>
                        <p>20X faster page load speed with Litespeed technology and CDN minimum of 32GB of RAM for faster performance.  <img src="{{ asset('web/home/images/star.png') }}" class='col-2 mt-2' style='float:right;'></p>
                        
                    </div>
                </div>
                <div class="col-lg-6 col-md-6">
                    <div class="single_feature_item_2 match-height-item">
                        <div class="feature_icon d-flex align-items-center justify-content-center">
                            <i class="mi-coin"></i>
                        </div>
                        <h3>Competitive Prices</h3>
                        <p>Best in the industry, unmatched quality and support and services. Open to negotiate on price and offers.  <img src="{{ asset('web/home/images/star.png') }}" class='col-2 mt-2' style='float:right;'></p>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6">
                    <div class="single_feature_item_2 match-height-item">
                        <div class="feature_icon d-flex align-items-center justify-content-center">
                            <i class="mi-ic_fluent_tap_single_20_regular"></i>
                        </div>
                        <h3>Multi Channel Support</h3>
                        <p>>Available 24/7/365 to assist via Phone, Whatsapp, ticketing system, Live Chat, Email, and contact us page.  <img src="{{ asset('web/home/images/star.png') }}" class='col-2 mt-2' style='float:right;'></p>
                        
                    </div>
                </div>
                <div class="col-lg-6 col-md-6">
                    <div class="single_feature_item_2 match-height-item">
                        <div class="feature_icon d-flex align-items-center justify-content-center">
                            <i class="mi-shield-lock-fill"></i>
                        </div>
                        <h3>Data Protection</h3>
                        <p>Process of safeguarding your important information on our servers. <img src="{{ asset('web/home/images/star.png') }}" class='col-2 mt-2' style='float:right; margin-right: 5px; '></p>
                        
                    </div>
                </div>
                <div class="col-lg-6 col-md-6">
                    <div class="single_feature_item_2 match-height-item">
                        <div class="feature_icon d-flex align-items-center justify-content-center">
                            <i class="mi-ic_fluent_gauge_20_filled"></i>
                        </div>
                        <h3>Data Analysis</h3>
                        <p>Scan data for any malicious code, viruses, bugs, trogen, ransomware etc.  <br><img src="{{ asset('web/home/images/star.png') }}" class='col-2 mt-2' style='float:right;'></p>
                        
                    </div>
                </div>
                <div class="col-lg-6 col-md-6">
                    <div class="single_feature_item_2 match-height-item">
                        <div class="feature_icon d-flex align-items-center justify-content-center">
                            <i class="mi-ic_fluent_contact_card_ribbon_16_regular"></i>
                        </div>
                        <h3>Premium Licenses</h3>
                        <p>You can integrate the licensed software into your product with our premium licenses  <img src="{{ asset('web/home/images/star.png') }}" class='col-2 mt-2' style='float:right;'></p>
                        
                    </div>
                </div>
                <div class="col-lg-6 col-md-6">
                    <div class="single_feature_item_2 match-height-item">
                        <div class="feature_icon d-flex align-items-center justify-content-center">
                            <i class="mi-translate"></i>
                        </div>
                        <h3>Multi-Lingual Support</h3>
                        <p>Choose your language for support - English, Hindi, Tamil, Telugu, Bengali, Oriya.  <img src="{{ asset('web/home/images/star.png') }}" class='col-2 mt-2' style='float:right;'></p>
                        
                    </div>
                </div>
                <div class="col-lg-6 col-md-6">
                    <div class="single_feature_item_2 match-height-item">
                        <div class="feature_icon d-flex align-items-center justify-content-center">
                            <i class="mi-ic_fluent_gauge_20_filled"></i>
                        </div>
                        <h3>Real-Time Monitoring</h3>
                        <p>prevent cyber-attack, DDoS attacks, ransomware and unwanted access to your data.  <img src="{{ asset('web/home/images/star.png') }}" class='col-2 mt-2' style='float:right;'></p>
                        
                    </div>
                </div>
                <div class="col-lg-6 col-md-6">
                    <div class="single_feature_item_2 match-height-item">
                        <div class="feature_icon d-flex align-items-center justify-content-center">
                            <i class="mi-ic_fluent_rocket_16_filled"></i>
                        </div>
                        <h3>Easy &amp; Fast Setup</h3>
                        <p>With easier and faster Servers, our team will help you how to set up your hosting account easily.  <img src="{{ asset('web/home/images/star.png') }}" class='col-2 mt-2' style='float:right;'></p>
                        
                    </div>
                </div>
                <div class="col-lg-6 col-md-6">
                    <div class="single_feature_item_2 match-height-item">
                        <div class="feature_icon d-flex align-items-center justify-content-center">
                            <i class="mi-hexagon-half"></i>
                        </div>
                        <h3>Data Encryption</h3>
                        <p>Use SHA-256-bit encryption keys harder to decrypt for man-in-middle attacker.  <img src="{{ asset('web/home/images/star.png') }}" class='col-2 mt-2' style='float:right;'></p>
                        
                    </div>
                </div>
                <div class="col-lg-6 col-md-6">
                    <div class="single_feature_item_2 match-height-item">
                        <div class="feature_icon d-flex align-items-center justify-content-center">
                            <i class="mi-ic_fluent_pill_24_filled"></i>
                        </div>
                        <h3>Firewall Protection</h3>
                        <p>CSF firewall, Physical and Network layer firewall makes impossible to penetrate.  <img src="{{ asset('web/home/images/star.png') }}" class='col-2 mt-2' style='float:right;'></p>
                        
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
    {{-- <div style="padding: 51px 6%;background: #7599ff!important;padding-bottom:3%;color: #fff;">
        
    
    <sechead style="color:#fff;font-weight:700">Still not Satisfied? We got More.</sechead>
    <kila class="d-block" style="width:100%;"></kila></center><br><br>
    <center>
        <div class="row">
            <div class="boxFet col-lg-3"> <i class="mi-" style="color:purple"></i> <br><b></b> <br><des><small></small></des><img alt="VNET" src="assets/images/star.png" style="max-width:51px;padding-top:11px;display:block;"></div>
            <div class="boxFet col-lg-3"> <i class="mi-" style="color:#06f"></i> <br><b></b> <br><des><small></small></des><img alt="VNET" src="assets/images/star.png" style="max-width:51px;padding-top:11px;display:block;"></div>
            <div class="boxFet col-lg-3"> <i class="mi-" style="color:gold"></i> <br><b></b> <br><des><small></small></des><img alt="VNET" src="assets/images/star.png" style="max-width:51px;padding-top:11px;display:block;"></div>
            <div class="boxFet col-lg-3"> <i class="mi-" style="color:teal"></i> <br><b></b> <br><des><small</small></des><img alt="VNET" src="assets/images/star.png" style="max-width:51px;padding-top:11px;display:block;"></div>
        </div>
        <div class="row">
            <div class="boxFet col-lg-3"> <i class="mi-" style="color:green"></i> <br><b></b> <br><des><small></small></des><img alt="VNET" src="assets/images/star.png" style="max-width:51px;padding-top:11px;display:block;"></div>
            <div class="boxFet col-lg-3"> <i class="mi-" style="color:orange"></i> <br><b></b> <br><des><small></small></des><img alt="VNET" src="assets/images/star.png" style="max-width:51px;padding-top:11px;display:block;"></div>
            <div class="boxFet col-lg-3"> <i class="mi-" style="color:royalblue"></i> <br><b></b> <br><des><small></small></des><img alt="VNET" src="assets/images/star.png" style="max-width:51px;padding-top:11px;display:block;"></div>
            <div class="boxFet col-lg-3"> <i class="mi-" style="color:red"></i> <br><b></b> <br><des><small></small></des><img alt="VNET" src="assets/images/star.png" style="max-width:51px;padding-top:11px;display:block;"></div>
        </div>
        <div class="row hide" id="hideenMkFet">
            <div class="boxFet col-lg-3"> <i class="mi-" style="color:purple"></i> <br><b></b> <br><des><small> </small></des><img alt="VNET" src="assets/images/star.png" style="max-width:51px;padding-top:11px;display:block;"></div>
            <div class="boxFet col-lg-3"> <i class="mi-" style="color:#06f"></i> <br><b></b> <br><des><small></small></des><img alt="VNET" src="assets/images/star.png" style="max-width:51px;padding-top:11px;display:block;"></div>
            <div class="boxFet col-lg-3"> <i class="mi-" style="color:gold"></i> <br><b></b> <br><des><small></small></des><img alt="VNET" src="assets/images/star.png" style="max-width:51px;padding-top:11px;display:block;"></div>
            <div class="boxFet col-lg-3"> <i class="mi-" style="color:teal"></i> <br><b></b> <br><des><small></small></des><img alt="VNET" src="assets/images/star.png" style="max-width:51px;padding-top:11px;display:block;"></div>
        </div><br><button onclick="toggle('#hideenMkFet')" style="padding: 18px 28px;border: 0px;border-radius: 11px;background: cyan;color: #000;font-weight: 666;">Show/Hide More</button>
        
    </center>
    </div> --}}
    
    <section id="Benefits-linux-reseller">
        <div class="container">
            <div class="row ml-0">
                <div class="col-xl-12 text-center mb-4"  data-href='https://www.vnetindia.com/blog/8-important-points-to-consider-while-purchasing-best-web-hosting-2/'>
                    <div class="service-title">
                        <h3 class="section-title" data-aos="fade-up">Want to Keep Going? <span> Try our Blogs </span></h3>
                        <p data-aos="fade-left">Still Confused after all that? oh you're a tough one. Let us Help you Out with our Blog Posts that shows more about us and our services in details.</p>
                    </div>
                </div>
            </div>
            <div class="row ml-0">
                <div class="col-lg-4 col-md-6 text-center mb-3 match-height-item " data-href='https://www.vnetindia.com/blog/8-important-points-to-consider-while-purchasing-best-web-hosting-2/'>
                    <div class="service-wrap shadow match-height-item">
                        <div class="service-icon">
                            <img src="{{ asset('web/images/purchase_webhosting.png') }}">
                            {{-- <img src="https://techastrum.com/images/services/windowhosting.png"> --}}
                        </div>
                        <small><p class="mt-2">1 June , 2022</p> </small>
                        <h4>8 Important Points To Consider While Purchasing Best Web Hosting.</h4>
                        <small>Looking to start your online journey? You must need a reliable web hosting service for that. However, how will you decide the reliability of the hosting service? Surely, you need some checkpoints to consider.</small>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 text-center mb-3 match-height-item " data-href='https://www.vnetindia.com/blog/8-important-points-to-consider-while-purchasing-best-web-hosting-2/'>
                    <div class="service-wrap shadow match-height-item">
                        <div class="service-icon">
                            <img src="{{ asset('web/images/starting-business.jpg') }}">
                        </div>
                        <small><p class="mt-2">18 October , 2021</p> </small>
                        <h4>Looking forward to starting a new business website? Here is some useful information...</h4>
                        <small>Having a website in this digitally revolutionized world is the first and foremost thing for any business. It has become a part and parcel of business added with an opportunity instigator. When it comes to making websites, so many processes cross the path.</small>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 text-center mb-3 match-height-item " data-href='https://www.vnetindia.com/blog/8-important-points-to-consider-while-purchasing-best-web-hosting-2/'>
                    <div class="service-wrap shadow match-height-item">
                        <div class="service-icon">
                            <img src="{{ asset('web/images/secure.png') }}">
                        </div>
                        <small><p class="mt-2">27 September , 2021</p> </small>
                        <h4>How to secure your E-commerce website?</h4>
                        <small>Pandemic has changed the way the world actually was. People are afraid and do not prefer to go out for shopping. This has made an inclination towards online shopping.  Physical stores are also making a shift to online stores. Well, shifting from offline to online store or starting an online business might seem an exciting activity but managing e-commerce website is no fun at all.</small>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 text-center mb-3 match-height-item " data-href='https://www.vnetindia.com/blog/8-important-points-to-consider-while-purchasing-best-web-hosting-2/'>
                    <div class="service-wrap shadow match-height-item">
                        <div class="service-icon">
                            <img src="{{ asset('web/images/best_hosting.jpg') }}">
                        </div>
                        <small><p class="mt-2">19 June , 2021</p> </small>
                        <h4>How To Choose The Best Web Hosting Plan For Your Online Business Website?</h4>
                        <small>As time is passing things are moving towards digitalization. Likewise, Businesses are also recognizing the significance of websites and how they can influence overall growth. But before creating a website, you need to cover Web Hosting and Domain Name Registration because they are the main components.</small>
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
                            {{-- <img src="https://vnetindia.com/assets/images/bge-1.png" alt="#"
                                data-aos="fade-left" data-aos-duration="2000"> --}}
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
                        <a href="#tab_2" data-bs-toggle="tab" class="text-center bg-white rounded" aria-selected="false" tabindex="-1" role="tab">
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

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.matchHeight/0.7.2/jquery.matchHeight-min.js"></script>
<script>
    jQuery.noConflict();
    (function($) {
        $(document).ready(function() {
            $('.match-height-item').matchHeight();
        });
    })(jQuery);
</script>

<!-- main body Ends start -->
<!-- changeable -->
@include('web.vnet.footer')
@include('web.vnet.vnet-script')
@include('web.custom.custom-script')

<!-- changeable ends -->
