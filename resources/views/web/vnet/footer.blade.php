<?php
// $placeId = 'YOUR_GOOGLE_PLACE_ID'; // Replace with your actual Place ID
// $apiKey = 'YOUR_GOOGLE_API_KEY'; // Replace with your API key

// $client = new Client();
// $response = $client->get("https://maps.googleapis.com/maps/api/place/details/json?place_id=$placeId&key=$apiKey");

// $data = json_decode($response->getBody(), true);
// $rating = $data['result']['rating'] ?? null;
?>
{{-- <i class="fa fa-dot-circle-o" aria-hidden="true"></i> --}}
<!-- ====== Footer Start ====== -->
<style>
    .navbar-fixed-bottom {
        position: fixed;
        bottom: 0;
        width: 100%;
        background-color: #03234D; /* Adjust to your preferred background color */
        box-shadow: 0 -2px 5px rgba(0, 0, 0, 0.1); /* Optional: Adds a shadow above the footer */
        z-index: 9999; /* Ensures the footer stays on top */
        padding: 3px 0; /* Adds padding for better spacing */
    }

    .container_of_fixed_bottom {
        display: flex;
        justify-content: center;
        align-items: center;
        text-align: center;
    }

    .i2k2-bottom-box span {
        margin: 0 15px; /* Adds spacing between items */
        font-size: 14px; /* Adjust font size as needed */
        color: #333; /* Adjust text color as needed */
    }

    .i2k2-bottom-box a {
        text-decoration: none;
        color: inherit; /* Ensures links use the same color as the text */
    }

    .i2k2-bottom-box a:hover {
        text-decoration: underline; /* Adds underline on hover */
    }
    .i2k2-bottom-box {
        display: flex;
        justify-content: space-around;
        align-items: center;
        width: 100%;
        gap: 200px;
    }

    .contact-right {
        order: 3;
    }

    .contact-center {
        order: 2;
    }

    .contact-left {
        order: 1;
    }

    .i2k2-bottom-box span {
        color: white;
        font-size: 16px;
    }
    @media (max-width: 768px) {
        .i2k2-bottom-box {
            flex-direction: column;
            gap: 10px;
            text-align: center;
        }
    }

    @media (max-width: 480px) {
        .i2k2-bottom-box span {
            font-size: 14px;
        }
    }
</style>
<div class="navbar-fixed-bottom i2k2-bottom">
    <div class="container_of_fixed_bottom">
        <div class="i2k2-bottom-box">
            <span class="contact-left">
                <i class="fa fa-phone" aria-hidden="true"></i>
                <a href="tel:+917303431199"><b>Billing: +91-7303-43-1199</b></a>
            </span>
            <span class="contact-center">
                <i class="fa fa-phone" aria-hidden="true"></i>
                <a href="tel:+919313001199"><b>Sales: +91-9313-00-1199</b></a>
            </span>
            <span class="contact-right">
                <i class="fa fa-phone" aria-hidden="true"></i>
                <a href="tel:+919429691727"><b>Support: +91-9429-69-1727</b></a>
            </span>
        </div>
    </div>
</div>

<footer class="inner index-2">
    <div class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-2 col-md-4 col-sm-6 col-6 default_footer">
                    <h4>Support</h4>
                    <ul class="footer_links_list">
                        <li><a href="{{ url('company/faq') }}"
                                class="{{ request()->is('company/faq*') ? 'active' : '' }}"><svg
                                    xmlns="http://www.w3.org/2000/svg" width="15" height="24" viewbox="0 0 24 24"
                                    fill="none" stroke="currentcolor" stroke-width="3" stroke-linecap="round"
                                    stroke-linejoin="round"
                                    class="icon icon-tabler icons-tabler-outline icon-tabler-circle-dot">
                                    <path stroke="none" d="m0 0h24v24h0z" fill="none" />
                                    <path d="m12 12m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0" />
                                    <path d="m12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" />
                                </svg> FAQ</a></li>
                        <li><a href="#"><svg xmlns="http://www.w3.org/2000/svg" width="15" height="24"
                                    viewbox="0 0 24 24" fill="none" stroke="currentcolor" stroke-width="3"
                                    stroke-linecap="round" stroke-linejoin="round"
                                    class="icon icon-tabler icons-tabler-outline icon-tabler-circle-dot">
                                    <path stroke="none" d="m0 0h24v24h0z" fill="none" />
                                    <path d="m12 12m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0" />
                                    <path d="m12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" />
                                </svg> CPanel Help</a></li>
                        <li><a href="#"><svg xmlns="http://www.w3.org/2000/svg" width="15" height="24"
                                    viewbox="0 0 24 24" fill="none" stroke="currentcolor" stroke-width="3"
                                    stroke-linecap="round" stroke-linejoin="round"
                                    class="icon icon-tabler icons-tabler-outline icon-tabler-circle-dot">
                                    <path stroke="none" d="m0 0h24v24h0z" fill="none" />
                                    <path d="m12 12m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0" />
                                    <path d="m12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" />
                                </svg> FTP Help</a></li>
                        <li><a href="#"><svg xmlns="http://www.w3.org/2000/svg" width="15" height="24"
                                    viewbox="0 0 24 24" fill="none" stroke="currentcolor" stroke-width="3"
                                    stroke-linecap="round" stroke-linejoin="round"
                                    class="icon icon-tabler icons-tabler-outline icon-tabler-circle-dot">
                                    <path stroke="none" d="m0 0h24v24h0z" fill="none" />
                                    <path d="m12 12m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0" />
                                    <path d="m12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" />
                                </svg> Plesk Help</a></li>
                        <li><a href="#"><svg xmlns="http://www.w3.org/2000/svg" width="15" height="24"
                                    viewbox="0 0 24 24" fill="none" stroke="currentcolor" stroke-width="3"
                                    stroke-linecap="round" stroke-linejoin="round"
                                    class="icon icon-tabler icons-tabler-outline icon-tabler-circle-dot">
                                    <path stroke="none" d="m0 0h24v24h0z" fill="none" />
                                    <path d="m12 12m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0" />
                                    <path d="m12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" />
                                </svg> WordPress guide</a></li>
                        <li><a href="#"><svg xmlns="http://www.w3.org/2000/svg" width="15" height="24"
                                    viewbox="0 0 24 24" fill="none" stroke="currentcolor" stroke-width="3"
                                    stroke-linecap="round" stroke-linejoin="round"
                                    class="icon icon-tabler icons-tabler-outline icon-tabler-circle-dot">
                                    <path stroke="none" d="m0 0h24v24h0z" fill="none" />
                                    <path d="m12 12m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0" />
                                    <path d="m12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" />
                                </svg> Outlook Setup</a></li>
                    </ul>
                </div>
                <div class="col-lg-2 col-md-4 col-sm-6 col-6 default_footer">
                    <h4>Company</h4>
                    <ul class="footer_links_list">
                        <li><a href="{{ url('company/about-us') }}"
                                class="{{ request()->is('company/about-us*') ? 'active' : '' }}"><svg
                                    xmlns="http://www.w3.org/2000/svg" width="15" height="24" viewbox="0 0 24 24"
                                    fill="none" stroke="currentcolor" stroke-width="3" stroke-linecap="round"
                                    stroke-linejoin="round"
                                    class="icon icon-tabler icons-tabler-outline icon-tabler-circle-dot">
                                    <path stroke="none" d="m0 0h24v24h0z" fill="none" />
                                    <path d="m12 12m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0" />
                                    <path d="m12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" />
                                </svg> About Us</a></li>
                        <li><a href="{{ url('company/contact-us') }}"
                                class="{{ request()->is('company/contact-us*') ? 'active' : '' }}"><svg
                                    xmlns="http://www.w3.org/2000/svg" width="15" height="24"
                                    viewbox="0 0 24 24" fill="none" stroke="currentcolor" stroke-width="3"
                                    stroke-linecap="round" stroke-linejoin="round"
                                    class="icon icon-tabler icons-tabler-outline icon-tabler-circle-dot">
                                    <path stroke="none" d="m0 0h24v24h0z" fill="none" />
                                    <path d="m12 12m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0" />
                                    <path d="m12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" />
                                </svg> Contact Us</a></li>
                        <li><a href="#"><svg xmlns="http://www.w3.org/2000/svg" width="15" height="24"
                                    viewbox="0 0 24 24" fill="none" stroke="currentcolor" stroke-width="3"
                                    stroke-linecap="round" stroke-linejoin="round"
                                    class="icon icon-tabler icons-tabler-outline icon-tabler-circle-dot">
                                    <path stroke="none" d="m0 0h24v24h0z" fill="none" />
                                    <path d="m12 12m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0" />
                                    <path d="m12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" />
                                </svg> Features</a></li>
                        <li><a href="{{ url('https://blog.vnetindia.com/') }}"><svg xmlns="http://www.w3.org/2000/svg"
                                    width="15" height="24" viewbox="0 0 24 24" fill="none"
                                    stroke="currentcolor" stroke-width="3" stroke-linecap="round"
                                    stroke-linejoin="round"
                                    class="icon icon-tabler icons-tabler-outline icon-tabler-circle-dot">
                                    <path stroke="none" d="m0 0h24v24h0z" fill="none" />
                                    <path d="m12 12m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0" />
                                    <path d="m12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" />
                                </svg> Blog</a></li>
                        <li><a href="#"><svg xmlns="http://www.w3.org/2000/svg" width="15" height="24"
                                    viewbox="0 0 24 24" fill="none" stroke="currentcolor" stroke-width="3"
                                    stroke-linecap="round" stroke-linejoin="round"
                                    class="icon icon-tabler icons-tabler-outline icon-tabler-circle-dot">
                                    <path stroke="none" d="m0 0h24v24h0z" fill="none" />
                                    <path d="m12 12m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0" />
                                    <path d="m12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" />
                                </svg> Career with us</a></li>
                    </ul>
                </div>
                <div class="col-lg-2 col-md-4 col-sm-6 col-6 default_footer">
                    <h4>Resources</h4>
                    <ul class="footer_links_list">
                        <li><a href="#"><svg xmlns="http://www.w3.org/2000/svg" width="15" height="24"
                                    viewbox="0 0 24 24" fill="none" stroke="currentcolor" stroke-width="3"
                                    stroke-linecap="round" stroke-linejoin="round"
                                    class="icon icon-tabler icons-tabler-outline icon-tabler-circle-dot">
                                    <path stroke="none" d="m0 0h24v24h0z" fill="none" />
                                    <path d="m12 12m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0" />
                                    <path d="m12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" />
                                </svg> Announcements</a></li>
                        <li><a href="https://www.youtube.com/channel/UCCg8T7067jaGOcO11mfkRwQ" target="_blank"><svg
                                    xmlns="http://www.w3.org/2000/svg" width="15" height="24"
                                    viewbox="0 0 24 24" fill="none" stroke="currentcolor" stroke-width="3"
                                    stroke-linecap="round" stroke-linejoin="round"
                                    class="icon icon-tabler icons-tabler-outline icon-tabler-circle-dot">
                                    <path stroke="none" d="m0 0h24v24h0z" fill="none" />
                                    <path d="m12 12m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0" />
                                    <path d="m12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" />
                                </svg> Video Tutorials</a></li>
                        <li><a href="#"><svg xmlns="http://www.w3.org/2000/svg" width="15" height="24"
                                    viewbox="0 0 24 24" fill="none" stroke="currentcolor" stroke-width="3"
                                    stroke-linecap="round" stroke-linejoin="round"
                                    class="icon icon-tabler icons-tabler-outline icon-tabler-circle-dot">
                                    <path stroke="none" d="m0 0h24v24h0z" fill="none" />
                                    <path d="m12 12m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0" />
                                    <path d="m12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" />
                                </svg> Network status</a></li>
                        <li><a href="#"><svg xmlns="http://www.w3.org/2000/svg" width="15" height="24"
                                    viewbox="0 0 24 24" fill="none" stroke="currentcolor" stroke-width="3"
                                    stroke-linecap="round" stroke-linejoin="round"
                                    class="icon icon-tabler icons-tabler-outline icon-tabler-circle-dot">
                                    <path stroke="none" d="m0 0h24v24h0z" fill="none" />
                                    <path d="m12 12m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0" />
                                    <path d="m12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" />
                                </svg> Uptime Monitor</a></li>
                        <li><a href="#"><svg xmlns="http://www.w3.org/2000/svg" width="15" height="24"
                                    viewbox="0 0 24 24" fill="none" stroke="currentcolor" stroke-width="3"
                                    stroke-linecap="round" stroke-linejoin="round"
                                    class="icon icon-tabler icons-tabler-outline icon-tabler-circle-dot">
                                    <path stroke="none" d="m0 0h24v24h0z" fill="none" />
                                    <path d="m12 12m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0" />
                                    <path d="m12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" />
                                </svg> Knowledge Base</a></li>
                        <li><a href="{{ url(strtolower('sitemap')) }}" target="_blank"><svg
                                    xmlns="http://www.w3.org/2000/svg" width="15" height="24"
                                    viewbox="0 0 24 24" fill="none" stroke="currentcolor" stroke-width="3"
                                    stroke-linecap="round" stroke-linejoin="round"
                                    class="icon icon-tabler icons-tabler-outline icon-tabler-circle-dot">
                                    <path stroke="none" d="m0 0h24v24h0z" fill="none" />
                                    <path d="m12 12m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0" />
                                    <path d="m12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" />
                                </svg> Site Map</a></li>
                    </ul>
                </div>
                <div class="col-lg-2 col-md-4 col-sm-6 col-6 default_footer">
                    <h4>Policies</h4>
                    <ul class="footer_links_list">
                        <li><a href="{{ url('company/policies') }}"><svg
                                    xmlns="http://www.w3.org/2000/svg" width="15" height="24"
                                    viewbox="0 0 24 24" fill="none" stroke="currentcolor" stroke-width="3"
                                    stroke-linecap="round" stroke-linejoin="round"
                                    class="icon icon-tabler icons-tabler-outline icon-tabler-circle-dot">
                                    <path stroke="none" d="m0 0h24v24h0z" fill="none" />
                                    <path d="m12 12m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0" />
                                    <path d="m12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" />
                                </svg> Service Level Agreement</a></li>
                        <li><a href="{{ url('company/policies') }}"><svg
                                    xmlns="http://www.w3.org/2000/svg" width="15" height="24"
                                    viewbox="0 0 24 24" fill="none" stroke="currentcolor" stroke-width="3"
                                    stroke-linecap="round" stroke-linejoin="round"
                                    class="icon icon-tabler icons-tabler-outline icon-tabler-circle-dot">
                                    <path stroke="none" d="m0 0h24v24h0z" fill="none" />
                                    <path d="m12 12m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0" />
                                    <path d="m12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" />
                                </svg> Terms & Conditions</a></li>
                        <li><a href="{{ url('company/policies') }}"><svg xmlns="http://www.w3.org/2000/svg"
                                    width="15" height="24" viewbox="0 0 24 24" fill="none"
                                    stroke="currentcolor" stroke-width="3" stroke-linecap="round"
                                    stroke-linejoin="round"
                                    class="icon icon-tabler icons-tabler-outline icon-tabler-circle-dot">
                                    <path stroke="none" d="m0 0h24v24h0z" fill="none" />
                                    <path d="m12 12m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0" />
                                    <path d="m12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" />
                                </svg> Privacy Policy</a></li>
                        <li><a href="{{ url('company/policies') }}"><svg xmlns="http://www.w3.org/2000/svg"
                                    width="15" height="24" viewbox="0 0 24 24" fill="none"
                                    stroke="currentcolor" stroke-width="3" stroke-linecap="round"
                                    stroke-linejoin="round"
                                    class="icon icon-tabler icons-tabler-outline icon-tabler-circle-dot">
                                    <path stroke="none" d="m0 0h24v24h0z" fill="none" />
                                    <path d="m12 12m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0" />
                                    <path d="m12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" />
                                </svg> Refund Policy</a></li>
                        <li><a href="{{ url('company/policies') }}"><svg xmlns="http://www.w3.org/2000/svg"
                                    width="15" height="24" viewbox="0 0 24 24" fill="none"
                                    stroke="currentcolor" stroke-width="3" stroke-linecap="round"
                                    stroke-linejoin="round"
                                    class="icon icon-tabler icons-tabler-outline icon-tabler-circle-dot">
                                    <path stroke="none" d="m0 0h24v24h0z" fill="none" />
                                    <path d="m12 12m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0" />
                                    <path d="m12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" />
                                </svg> Backup Policy</a></li>
                        <li><a href="{{ url('company/policies') }}"><svg
                                    xmlns="http://www.w3.org/2000/svg" width="15" height="24"
                                    viewbox="0 0 24 24" fill="none" stroke="currentcolor" stroke-width="3"
                                    stroke-linecap="round" stroke-linejoin="round"
                                    class="icon icon-tabler icons-tabler-outline icon-tabler-circle-dot">
                                    <path stroke="none" d="m0 0h24v24h0z" fill="none" />
                                    <path d="m12 12m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0" />
                                    <path d="m12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" />
                                </svg> Data Request Policy</a></li>
                        <li><a href="{{ url('company/policies') }}"><svg
                                    xmlns="http://www.w3.org/2000/svg" width="15" height="24"
                                    viewbox="0 0 24 24" fill="none" stroke="currentcolor" stroke-width="3"
                                    stroke-linecap="round" stroke-linejoin="round"
                                    class="icon icon-tabler icons-tabler-outline icon-tabler-circle-dot">
                                    <path stroke="none" d="m0 0h24v24h0z" fill="none" />
                                    <path d="m12 12m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0" />
                                    <path d="m12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" />
                                </svg> Copyright Infringement Policy</a></li>
                    </ul>
                </div>
                <div class="col-lg-4 col-md-8 col-sm-12 col-12 default_footer why_us">
                    <div class="choose">
                        <h4>Why Us</h4>
                        <ul class="footer_links_list mb-3">
                            <li><a href="{{ url('company/why-vnet') }}"
                                    class="{{ request()->is('company/why-vnet*') ? 'active' : '' }}"><svg
                                        xmlns="http://www.w3.org/2000/svg" width="15" height="24"
                                        viewbox="0 0 24 24" fill="none" stroke="currentcolor" stroke-width="3"
                                        stroke-linecap="round" stroke-linejoin="round"
                                        class="icon icon-tabler icons-tabler-outline icon-tabler-circle-dot">
                                        <path stroke="none" d="m0 0h24v24h0z" fill="none" />
                                        <path d="m12 12m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0" />
                                        <path d="m12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" />
                                    </svg> Why Choose VNET</a></li>
                        </ul>
                    </div>
                    <div class="partners">
                        <h4>For Partners</h4>
                        <ul class="footer_links_list">
                            <li><a href="{{ url('company/partner') }}"
                                    class="{{ request()->is('company/partner*') ? 'active' : '' }}"><svg
                                        xmlns="http://www.w3.org/2000/svg" width="15" height="24"
                                        viewbox="0 0 24 24" fill="none" stroke="currentcolor" stroke-width="3"
                                        stroke-linecap="round" stroke-linejoin="round"
                                        class="icon icon-tabler icons-tabler-outline icon-tabler-circle-dot">
                                        <path stroke="none" d="m0 0h24v24h0z" fill="none" />
                                        <path d="m12 12m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0" />
                                        <path d="m12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" />
                                    </svg> VNET Partners</a></li>
                            <li><a href="{{ url('company/affiliate') }}"
                                    class="{{ request()->is('company/affiliate*') ? 'active' : '' }}"><svg
                                        xmlns="http://www.w3.org/2000/svg" width="15" height="24"
                                        viewbox="0 0 24 24" fill="none" stroke="currentcolor" stroke-width="3"
                                        stroke-linecap="round" stroke-linejoin="round"
                                        class="icon icon-tabler icons-tabler-outline icon-tabler-circle-dot">
                                        <path stroke="none" d="m0 0h24v24h0z" fill="none" />
                                        <path d="m12 12m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0" />
                                        <path d="m12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" />
                                    </svg> Affiliate Partners</a></li>
                            <li><a href="{{ url('company/reseller') }}"
                                    class="{{ request()->is('company/reseller*') ? 'active' : '' }}"><svg
                                        xmlns="http://www.w3.org/2000/svg" width="15" height="24"
                                        viewbox="0 0 24 24" fill="none" stroke="currentcolor" stroke-width="3"
                                        stroke-linecap="round" stroke-linejoin="round"
                                        class="icon icon-tabler icons-tabler-outline icon-tabler-circle-dot">
                                        <path stroke="none" d="m0 0h24v24h0z" fill="none" />
                                        <path d="m12 12m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0" />
                                        <path d="m12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" />
                                    </svg> Reseller Partner</a></li>
                            <li><a href="{{ url('company/refer-and-earn') }}"
                                    class="{{ request()->is('company/refer-and-earn*') ? 'active' : '' }}"><svg
                                        xmlns="http://www.w3.org/2000/svg" width="15" height="24"
                                        viewbox="0 0 24 24" fill="none" stroke="currentcolor" stroke-width="3"
                                        stroke-linecap="round" stroke-linejoin="round"
                                        class="icon icon-tabler icons-tabler-outline icon-tabler-circle-dot">
                                        <path stroke="none" d="m0 0h24v24h0z" fill="none" />
                                        <path d="m12 12m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0" />
                                        <path d="m12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" />
                                    </svg> Refer & Earn</a></li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="row mt-5">
                <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12 col-12">
                    <div class="subscribe">
                        <h3>Subscribe to our newsletter</h3>
                        <p>Get latest news, articles, resources and trends delivered to your inbox weekly.</p>
                        <div class="form-group">
                            <input type="text" class="form-control" id="emailInput"
                                placeholder="Enter Your Email">
                            <input style="top:2px;right:2px" type="submit" class="btn-submit btn-custom-primary"
                                id="subscribeButton" value="Subscribe">
                        </div>
                    </div>
                    <span style="color: white" id="message_span"></span>
                </div>
                <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-12">
                    <div class="footerContact">
                        <h4>Connect with us</h4>
                        <p>Stay up to date and follow us on Social Media.</p>
                        <ul class="footerSocial">
                            <div>
                                <li><a href="https://www.facebook.com/vnetindia" target="_blank"><i
                                            class="fa-brands fa-facebook"></i></a></li>
                                {{-- <li><a href="https://api.whatsapp.com/send/?phone=%2B916374180749&text&type=phone_number&app_absent=0"
                                        target="_blank"><i class="fa-brands fa-whatsapp"></i></a></li> --}}
                                <li><a href="https://api.whatsapp.com/send/?phone=%2B919429691727&text&type=phone_number&app_absent=0"
                                        target="_blank"><i class="fa-brands fa-whatsapp"></i></a></li>
                                <li><a href="https://www.instagram.com/vnetindia/" target="_blank"><i
                                            class="fa-brands fa-instagram"></i></a></li>
                            </div>
                            <div>
                                <li><a href="https://twitter.com/vnetindia" target="_blank"><i
                                            class="fa-brands fa-twitter"></i></a></li>
                                <li><a href="https://www.linkedin.com/company/vnetindia" target="_blank"><i
                                            class="fa-brands fa-linkedin-in"></i></a></li>
                                <li><a href="https://www.youtube.com/channel/UCCg8T7067jaGOcO11mfkRwQ"
                                        target="_blank"><i class="fa-brands fa-youtube"></i></a></li>
                            </div>
                        </ul>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-12">
                    <div class="footerContact">
                        <h4>Reach us</h4>
                        <ul class="footerContactList">
                            <li><i class="fa-solid fa-headset"></i> <a href="tel:04132331199">0413 - 2331199</a></li>
                            <li><i class="fa-solid fa-location-dot"></i> <a
                                    href="https://www.google.com/maps/search/?api=1&query={{ urlencode('VNET Kamatchi Amman Kovil Street, White Town, Puducherry, 605001') }}"
                                    target="_blank">
                                    <p>First Floor, 32, Kamatchi
                                        Amman,</p>
                                    <p> Kovil Street, White Town,</p>
                                    <p> Puducherry, 605001.</p>
                                </a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-xl-2 col-lg-6 col-md-6 col-sm-6 col-12">
                    <div id="google-rating">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="copyright">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <div class="payment">
                    <ul>
                        <li>Payment we accept:</li>
                        <li><img src="{{ asset('web/vnet/images/payments.png') }}" alt="#" title="">
                        </li>
                    </ul>
                </div>
                <div class="copyright-text">
                    <p>© Copyright
                        <script>
                            document.write(new Date().getFullYear())
                        </script> - <a href="{{ url('/') }}">VNET India.</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</footer>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    // Your Google Places API Key
    const apiKey = 'AIzaSyAWrAsToLKL1hI0Pa26ua19IlODCZTasiE';
    // Google Place ID of the location you want to fetch ratings for
    const placeId = 'ChIJNaZLo0FjUzoRxHIjHnOEDsw';

    // Fetch Google Ratings
    // fetch(`https://maps.googleapis.com/maps/api/place/details/json?place_id=${placeId}&fields=rating,user_ratings_total,review_summary&key=${apiKey}`)
    fetch(
            `https://places.googleapis.com/v1/places/ChIJNaZLo0FjUzoRxHIjHnOEDsw?fields=id,displayName&key=AIzaSyAWrAsToLKL1hI0Pa26ua19IlODCZTasiE`
        )
        .then(response => response.json())
        .then(data => {
            if (data.result) {
                const rating = data.result.rating;
                const totalReviews = data.result.user_ratings_total;
                const reviewSummary = data.result.review_summary;

                const ratingText = `${rating.toFixed(1)}/5 | ${totalReviews} reviews`;

                const googleRatingDiv = document.getElementById('google-rating');
                googleRatingDiv.innerHTML = `
                <div class="footerContact">
                    <h4>Google Review</h4>
                    <a href="https://www.google.com/search?q=vnet+india&sca_esv=81641a5f77b75c25&rlz=1C1YTUH_enIN1056IN1056&sxsrf=ADLYWIJBPXtYW2QTQ2o3oX-H0IVn_-VR8Q%3A1715411872138&ei=oBs_ZuuHCK3vseMP4_OLqAM&gs_ssp=eJzj4tVP1zc0zMqOLzBLqyw0YLRSNagwTjQ1NjM2MUw0NklKNDM2tTKoSE42SLUwMTc2TDUyNjdKNvHiKstLLVHIzEvJTAQAaasS2A&oq=vnet+&gs_lp=Egxnd3Mtd2l6LXNlcnAiBXZuZXQgKgIIATIEECMYJzIQEC4YgAQYxwEYJxiKBRivATIKEAAYgAQYQxiKBTIKEAAYgAQYQxiKBTIKEAAYgAQYQxiKBTIFEAAYgAQyChAAGIAEGEMYigUyChAAGIAEGEMYigUyBRAAGIAEMgUQABiABEioCFDoAljoAnABeAGQAQCYAZsBoAGbAaoBAzAuMbgBAcgBAPgBAZgCAqACqQHCAgcQIxiwAxgnwgINEC4YsAMYxwEYJxivAcICChAAGLADGNYEGEeYAwCIBgGQBgqSBwMxLjGgB4cK&sclient=gws-wiz-serp#lrd=0x3a536341a34ba635:0xcc0e84731e2372c4,1,,,,"  target="_blank">
                    <div class="google-rating">
                        ${getStars(rating)}
                    </div>
                    <p>${ratingText}</p>
                    <p class="review-summary">${reviewSummary}</p>
                    </a>
                </div>
                `;
            } else {
                // document.getElementById('google-rating').innerHTML = 'No rating available.';
                const element = document.getElementById('google-rating');
                element.innerHTML = `<div class="footerContact">
                            <h4>Google Review</h4>
                            <div class="cu-google">
                                <a href="https://www.google.com/search?q=vnet+india&sca_esv=81641a5f77b75c25&rlz=1C1YTUH_enIN1056IN1056&sxsrf=ADLYWIJBPXtYW2QTQ2o3oX-H0IVn_-VR8Q%3A1715411872138&ei=oBs_ZuuHCK3vseMP4_OLqAM&gs_ssp=eJzj4tVP1zc0zMqOLzBLqyw0YLRSNagwTjQ1NjM2MUw0NklKNDM2tTKoSE42SLUwMTc2TDUyNjdKNvHiKstLLVHIzEvJTAQAaasS2A&oq=vnet+&gs_lp=Egxnd3Mtd2l6LXNlcnAiBXZuZXQgKgIIATIEECMYJzIQEC4YgAQYxwEYJxiKBRivATIKEAAYgAQYQxiKBTIKEAAYgAQYQxiKBTIKEAAYgAQYQxiKBTIFEAAYgAQyChAAGIAEGEMYigUyChAAGIAEGEMYigUyBRAAGIAEMgUQABiABEioCFDoAljoAnABeAGQAQCYAZsBoAGbAaoBAzAuMbgBAcgBAPgBAZgCAqACqQHCAgcQIxiwAxgnwgINEC4YsAMYxwEYJxivAcICChAAGLADGNYEGEeYAwCIBgGQBgqSBwMxLjGgB4cK&sclient=gws-wiz-serp#lrd=0x3a536341a34ba635:0xcc0e84731e2372c4,1,,,," target="_blank">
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
                                                <rect x="0" y="0" class="st4_stars_rect_bg_color_901" width="98%" height="36.08"></rect>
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
                                <div class="cu-rating text-white"><span>4.8/5</span> | <span>265</span> reviews</div>
                                </a>
                            </div>
                        </div>`;
            }
        })
        .catch(error => {
            console.error('Error fetching Google ratings:', error);
        });

    // Helper function to generate star icons
    function getStars(rating) {
        const starCount = 5;
        const fullStars = Math.floor(rating);
        const halfStars = Math.ceil(rating - fullStars);

        let starsHTML = '';

        for (let i = 0; i < fullStars; i++) {
            starsHTML += '<i class="fas fa-star"></i> ';
        }

        if (halfStars) {
            starsHTML += '<i class="fas fa-star-half-alt"></i> ';
        }

        for (let i = 0; i < starCount - (fullStars + halfStars); i++) {
            starsHTML += '<i class="far fa-star"></i> ';
        }

        return starsHTML;
    }
    //add newsletter ajax
    $(document).ready(function() {
        $('#subscribeButton').click(function() {
            var email = $('#emailInput').val();
            $.ajax({
                type: 'POST',
                url: "https://www.vnetindia.com/addSubscription",
                data: {
                    "_token": "{{ csrf_token() }}",
                    email: email
                },
                success: function(data) {
                    $('#message_span').text(data.message);
                    $('#emailInput').val('');
                    //clear the message
                    setTimeout(function() {
                        $('#message_span').text('');
                    }, 3000);
                },
                error: function(err) {
                    if (err.responseJSON.errors) {
                        var errorMessage = '';
                        $.each(err.responseJSON.errors, function(key, value) {
                            errorMessage += value + ' ';
                        });
                        $('#message_span').text(errorMessage);
                    } else {
                        console.log(err);
                    }
                }
            });
        });
    });
</script>
