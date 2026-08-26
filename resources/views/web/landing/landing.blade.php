{{-- changeable --}}
@include('web.custom.custom-link')
{{-- changeable --}}
@include('web.vnet.vnet-links')
@include('web.vnet.navbar')
{{-- main body area start --}}
<x-page-open title=" Landing | VNETINDIA  " description="" image="" url="https://vnetindia.com/" />
<!-- changeable -->
@include('web.custom.custom-link')
<!-- main body area start -->
<style>
    h4{
        text-align: left;
    }
    .default_footer{
        text-align: left;
    }
    p{
        text-align: left;
    }
    .section-title {
        font-size: 2rem;
        margin-bottom: 2rem;
    }

    .icon-wrapper {
        text-align: center;
        margin-bottom: 1rem;
    }

    .dark-gray-text {
        color: #333;
    }

    .alt-font {
        font-family: 'Alternate Font', sans-serif;
    }

    .font20 {
        font-size: 20px;
    }

    .font-weight-500 {
        font-weight: 500;
    }

    .hg-steps-text {
        text-align: left;
    }

    .hg-steps-content {
        text-align: left;
    }

    .hg-steps-cont {
        display: flex;
        align-items: flex-start;
        margin-bottom: 20px;
    }

    .hg-steps-img {
        flex: 0 0 auto;
        margin-right: 15px;
    }

    .hg-steps-info {
        flex: 1;
    }

    .steps-divider {
        display: flex;
        justify-content: center;
        margin-bottom: 20px;
    }

    .steps-divider img {
        width: 50px;
        height: 50px;
    }

    @media (max-width: 767px) {
        .hg-steps-cont {
            flex-direction: column;
            align-items: center;
        }

        .hg-steps-img {
            margin-bottom: 10px;
            display: none;
        }

        .steps-divider {
            justify-content: center;
        }
    }

    .sap-box {
        box-shadow: #ddd 0 4px 13px;
        padding: 9%;
        height: 100%;
        transition: all 350ms;
        border-bottom: #de5327 3px solid;
    }

    body {
        background-color: #F4F5F8;
    }

    .container {
        width: 1280px;
        max-width: 96%;
        margin: 0 auto;
        text-align: center;
    }

    .choose-windows-section,
    .available-windows-section {
        padding: 80px 0;
    }

    .choose-windows {
        margin-bottom: 16px;
    }

    .choose-windows .heading h2 {
        font-size: 2.5em;
        font-weight: 700;
        color: #323C46;
        line-height: 1.2;
        margin-bottom: 0.4em !important;
        margin: 0;
    }

    .choose-windows .content p {
        font-size: 1.5em;
        font-weight: 300;
        color: #5A6473;
        margin: 0;
    }

    .choose-windows-service {
        background-color: #fff;
        box-shadow: 0px 2px 2px #00000010;
        border-radius: 16px;
        padding: 32px;
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        grid-gap: 32px;
    }

    .box .box-img img {
        object-fit: contain;
        background-position: top;
        height: 100%;
        max-width: 100%;
        max-height: 90px;
    }

    .box .box-heading p {
        font-size: 20px;
        line-height: 22px;
        color: #323C46;
        font-weight: bold;
        text-align: center;
    }

    .box .box-para p {
        font-size: 16px;
        line-height: 1.5;
        color: #323c46;
        font-weight: 400;
        margin: 0;
        text-align: center
    }

    .box .box-heading h2 {
        font-size: 1.5em;
        line-height: 1.2;
        margin-bottom: 24px !important;
        font-weight: 900;
        margin: 0;
    }

    .available-windows-service {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        column-gap: 1em;
        row-gap: 2em;
        text-align: left;
    }

    .available-windows-service .box {
        background-color: #fff;
        border-radius: 10px;
        padding: 24px;
        border: 2px solid #B4C3CD;
        box-shadow: 0px 5px 5px #323c4626;
    }

    .available-windows-service ul {
        padding: 0;
        margin: 0;
    }

    .available-windows-service li {
        list-style-type: none;
        display: flex;
        align-items: center;
        margin: 16px 0;
    }

    .available-windows-service .window-server-points ul li::before {
        content: "";
        display: inline-block;
        height: 18px;
        width: 18px;
        background-image: url('{{ asset('web/images/yellow-checkmark.svg') }}');
        background-size: contain;
        background-repeat: no-repeat;
        margin-right: 0.5em;
        margin-top: 0.25em;
        flex-shrink: 0;
    }

    @media only screen and (max-width: 1024px) {
        .box .box-heading h2 {
            height: 55px;
        }

        .available-windows-service li {
            height: 30px;
        }
    }

    @media only screen and (max-width: 913px) {
        .box .box-heading p {
            height: 35px;
        }
    }

    @media only screen and (max-width: 824px) {
        .box .box-heading h2 {
            height: 0px;
            margin-bottom: 45px !important;
        }

        .available-windows-service {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media only screen and (max-width: 767px) {
        .choose-windows-section {
            padding: 0 16px;
        }

        .choose-windows .heading h2 {
            font-size: 1.8rem;
        }

        .choose-windows-service {
            grid-template-columns: repeat(2, 1fr);
        }

        .available-windows-service {
            grid-template-columns: repeat(1, 1fr);
        }
    }

    @media only screen and (max-width: 540px) {
        .box .box-heading p {
            height: 35px;
        }

        .choose-windows-service {
            grid-template-columns: repeat(1, 1fr);
        }
    }

    @media only screen and (max-width: 381px) {
        .box .box-heading h2 {
            height: 55px;
            margin-bottom: 0px !important;
        }
    }
    .footerSocial div{
        text-align: left;
    }
</style>
<page style="padding:0px;margin:0px;">
    <div class="container">
        <div class="choose-windows-section">
            <div class="choose-windows">
                <div class="heading">
                    <h2>Why Choose Windows Bare Metal servers?</h2>
                </div>
                <div class="content">
                    <p>From enhancing data capabilities to supporting essential applications, here are just a few ways
                        these
                        servers provide targeted solutions for your business.</p>
                </div>
            </div>
            <div class="choose-windows-service">
                <div class="box">
                    <div class="box-img">
                        <img src="{{ asset('web/images/icon_expert-windows.svg') }}" alt="icon_expert-windows">
                    </div>
                    <div class="box-heading">
                        <p>Leverage Windows Expertise</p>
                    </div>
                    <div class="box-para">
                        <p>Utilize your team's existing Windows knowledge to maximize operational efficiency. This
                            approach
                            simplifies server management and enhances security, keeping your infrastructure reliable.
                        </p>
                    </div>
                </div>
                <div class="box">
                    <div class="box-img">
                        <img src="{{ asset('web/images/icon_remote-desktop.svg') }}" alt="icon_remote-desktop">
                    </div>
                    <div class="box-heading">
                        <p>Remote Desktop Services</p>
                    </div>
                    <div class="box-para">
                        <p>Enhance Remote Desktop security with integrated Active Directory services. This combination
                            simplifies identity management and access, supporting the remote work environment.</p>
                    </div>
                </div>
                <div class="box">
                    <div class="box-img">
                        <img src="{{ asset('web/images/icon_compability.svg') }}" alt="icon_compability">
                    </div>
                    <div class="box-heading">
                        <p>Compatibility</p>
                    </div>
                    <div class="box-para">
                        <p>Seamlessly execute .NET and ASP.NET applications. This compatibility ensures your development
                            and deployment processes are streamlined, maintaining high performance and reliability.</p>
                    </div>
                </div>
                <div class="box">
                    <div class="box-img">
                        <img src="{{ asset('web/images/icon_scaling.svg') }}" alt="icon_scaling">
                    </div>
                    <div class="box-heading">
                        <p>Extend Resources</p>
                    </div>
                    <div class="box-para">
                        <p>Effectively scale your SharePoint and Exchange Server resources. This ensures you can expand
                            your data and collaboration capabilities without a hitch, providing a solid foundation for
                            growth.</p>
                    </div>
                </div>
                <div class="box">
                    <div class="box-img">
                        <img src="{{ asset('web/images/icon_application.svg') }}" alt="icon_application">
                    </div>
                    <div class="box-heading">
                        <p>Legacy Application Support</p>
                    </div>
                    <div class="box-para">
                        <p>Run legacy applications that demand a Windows environment. Keep your critical software
                            operational and avoid the complexities of migrating to new platforms, ensuring business
                            continuity.</p>
                    </div>
                </div>
                <div class="box">
                    <div class="box-img">
                        <img src="{{ asset('web/images/icon_database.svg') }}" alt="icon_database">
                    </div>
                    <div class="box-heading">
                        <p>System Consistency</p>
                    </div>
                    <div class="box-para">
                        <p>Achieve unmatched consistency in your database operations, ensuring seamless integration.
                            This allows your data-driven applications to run optimally, leveraging the full features of
                            SQL Server.</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="d-flex align-item-center justify-content-center">
            <a href="https://clientarea.vnetindia.com/login" target="blank" class="btn-custom-primary"> Login </a>
            <a href="https://clientarea.vnetindia.com/register" target="blank" class="btn-custom-primary ms-3"> Register </a>
        </div>
        <div class="available-windows-section">
            <div class="choose-windows">
                <div class="heading">
                    <h2>Available Windows Distributions</h2>
                </div>
                <div class="content">
                    <p>We offer the following preinstalled Windows Server Standard versions across all our servers.</p>
                </div>
            </div>
            <div class="available-windows-service">
                <div class="box">
                    <div class="box-heading">
                        <h2>Leverage Windows Expertise</h2>
                    </div>
                    <div class="window-server-points">
                        <ul>
                            <li>
                                All Windows Server 2016 Features
                            </li>
                            <li>
                                All Windows Server 2019 Features
                            </li>
                            <li>
                                Secured-Core-Technology
                            </li>
                            <li>
                                DNS-over-HTTPS (DoH)
                            </li>
                            <li>
                                Microsoft Edge browser
                            </li>
                            <li>
                                Upgraded Hyper V Manager
                            </li>
                            <li>
                                Enhanced Storage Replication
                            </li>

                        </ul>
                    </div>
                </div>
                <div class="box">
                    <div class="box-heading">
                        <h2>Remote Desktop Services</h2>
                    </div>
                    <div class="window-server-points">
                        <ul>
                            <li>
                                All Windows Server 2012R2 Features
                            </li>
                            <li>
                                All Windows Server 2016 Features
                            </li>
                            <li>
                                Advanced Thread Protection
                            </li>
                            <li>
                                Windows Admin Center
                            </li>
                            <li>
                                Kubernetes support
                            </li>
                            <li>
                                Device Guard
                            </li>
                            <li>
                                Kernel soft reboot
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="box">
                    <div class="box-heading">
                        <h2>Compatibility</h2>
                    </div>
                    <div class="window-server-points">
                        <ul>
                            <li>
                                All Windows Server 2012R2 Features
                            </li>
                            <li>
                                Windows Defender
                            </li>
                            <li>
                                Windows Powershell 5.0
                            </li>
                            <li>
                                Network Controller
                            </li>
                            <li>
                                IP Address Management (IPAM)
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- shared server security  --}}
    <div class="container mt-3 py-5">
        <div class="row">
            <div class="col-12 text-center">
                <h3 class="h5">Strengthening Windows Shared Server Security – Essential Measures and Advanced Tools
                </h3>
            </div>
        </div>
        <div class="row pb-4">
            <div class="col-12 col-md-6 col-lg-3">
                <div class="sap-box text-center">
                    <img src="https://image.hostingraja.in/images/icons/In-Memory-Computing.webp" alt="CSF Firewall"
                        width="50px" height="50px" class="mb-3">
                    <div class="paragraph-strong-title h4"><b>Regular Updates and Patching</b></div>
                    <p class="paragraph-content-area">Regular updates and patching are essential practices for
                        maintaining the security and stability of Windows Server environments. Updates and patches help
                        address security vulnerabilities, improve system performance, and ensure compatibility with the
                        latest software and hardware.</p>
                </div>
            </div>
            <div class="col-12 col-md-6 col-lg-3">
                <div class="sap-box text-center">
                    <img src="https://image.hostingraja.in/images/icons/Real-Time-Analytics.webp"
                        alt="imunify360 setup" width="50px" height="50px" class="mb-3">
                    <div class="paragraph-strong-title h4"><strong>Strong Authentication</strong></div>
                    <p class="paragraph-content-area">Strong authentication, known as multi-factor authentication (MFA)
                        or two-factor authentication (2FA), requires users to provide multiple forms of verification,
                        adding an extra layer of protection beyond passwords. This safeguards against attacks like
                        phishing, brute force, and credential stuffing.</p>
                </div>
            </div>
            <div class="col-12 col-md-6 col-lg-3">
                <div class="sap-box text-center">
                    <img src="https://image.hostingraja.in/images/icons/In-Memory-Computing.webp"
                        alt="php execution log" width="50px" height="50px" class="mb-3">
                    <div class="paragraph-strong-title h4"><strong>Windows Firewall </strong></div>
                    <p class="paragraph-content-area">The Windows Firewall in Microsoft Windows OS is an essential
                        built-in security feature that controls inbound and outbound network traffic, safeguarding
                        against potential threats. It acts as a barrier against unauthorized access while enabling
                        authorized communication effectively.</p>
                </div>
            </div>
            <div class="col-12 col-md-6 col-lg-3">
                <div class="sap-box text-center">
                    <img src="https://image.hostingraja.in/images/icons/High-Speed-Data-Integration.webp"
                        alt="Secure Upload" width="50px" height="50px" class="mb-3">
                    <div class="paragraph-strong-title h4"><strong>Disable Unnecessary Services</strong></div>
                    <p class="paragraph-content-area">Disabling unnecessary services is crucial for enhancing the
                        security and performance of your computer or server. Unneeded services can introduce attack
                        vectors and consume system resources, potentially leading to vulnerabilities and degraded
                        performance.</p>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-12 col-md-6 col-lg-3">
                <div class="sap-box text-center">
                    <img src="https://image.hostingraja.in/images/icons/Scalability-and-Flexibility.webp"
                        alt="WAF (Apache mod security)" width="50px" height="50px" class="mb-3">
                    <div class="paragraph-strong-title h4"><strong>Mod Security enabled</strong></div>
                    <p class="paragraph-content-area">Install and configure ModSecurity to protect against common web
                        application attacks like SQL injection and cross-site scripting (XSS). While ModSecurity comes
                        with a default set of rules, it can be customized to fit the specific security requirements of
                        an application.</p>
                </div>
            </div>
            <div class="col-12 col-md-6 col-lg-3">
                <div class="sap-box text-center">
                    <img src="https://image.hostingraja.in/images/icons/Application-Development.webp"
                        alt="Security Log" width="50px" height="50px" class="mb-3">
                    <div class="paragraph-strong-title h4"><strong>Disabled SMB File sharing</strong></div>
                    <p class="paragraph-content-area">Disabling SMB (Server Message Block) sharing enhances overall
                        network security, especially if not needed for your network environment or if vulnerabilities
                        exist. SMB is a protocol utilized for sharing files, printers, and resources between networked
                        computers.</p>
                </div>
            </div>
            <div class="col-12 col-md-6 col-lg-3">
                <div class="sap-box text-center">
                    <img src="https://image.hostingraja.in/images/icons/Application-Development.webp"
                        alt="maldet Scanner(panel)" width="50px" height="50px" class="mb-3">
                    <div class="paragraph-strong-title h4"><strong>Plesk Administrator access restricted to our IP
                            address</strong></div>
                    <p class="paragraph-content-area">Restricting Plesk administrator access to a specific IP address
                        is a good security practice that can help prevent unauthorized access to the Plesk control
                        panel.By allowing access only from a known IP address, you add an extra layer of security to
                        your Plesk environment.</p>
                </div>
            </div>
            <div class="col-12 col-md-6 col-lg-3">
                <div class="sap-box text-center">
                    <img src="https://image.hostingraja.in/images/icons/Application-Development.webp"
                        alt="unblock Spam mail" width="50px" height="50px" class="mb-3">
                    <div class="paragraph-strong-title h4"><strong>windows defender</strong></div>
                    <p class="paragraph-content-area">Windows Defender is the built-in antivirus and anti-malware
                        solution provided by Microsoft for Windows operating systems. It offers real-time protection
                        against various types of threats, including viruses, malware, spyware, and other malicious
                        software</p>
                </div>
            </div>
        </div>
    </div>
    {{-- why choose vnet  --}}
    <section id="Technical-Specification-4" class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-8">
                    <div class="text-center">
                        <h3 class="section-title">Why choose VNET as your <span>hosting Partner?</span></h3>
                    </div>
                </div>
            </div>
            <div class="row" id="features">
                <div class="col-md-6 col-lg-6 mb-4">
                    <div class="d-flex">
                        <div class="me-3 d-none d-md-block">
                            <div class="icon-wrapper">
                                <i class="mi-ic_fluent_emoji_sparkle_16_regular"></i>
                            </div>
                        </div>
                        <div>
                            <h3 class="alt-font font20 primary-text text-left font-weight-500">
                                Get a Personal Refer & Earn Manager</h3>
                            <hr>
                            <div class="dark-gray-text font15 text-justify">A referral manager dedicated to you that
                                answers all your queries.</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-6 mb-4">
                    <div class="d-flex">
                        <div class="me-3 d-none d-md-block">
                            <div class="icon-wrapper">
                                <i class="mi-ic_fluent_chat_bubbles_question_20_filled"></i>
                            </div>
                        </div>
                        <div>
                            <h3 class="alt-font font20 primary-text text-left font-weight-500">
                                24x7 Support for all your Needs</h3>
                            <hr>
                            <div class="dark-gray-text font15 text-justify">Wherever you are or whenever you need, get
                                in touch and resolve your issues.</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-6 mb-4">
                    <div class="d-flex">
                        <div class="me-3 d-none d-md-block">
                            <div class="icon-wrapper">
                                <i class="mi-coin"></i>
                            </div>
                        </div>
                        <div>
                            <h3 class="alt-font font20 primary-text text-left font-weight-500">
                                Simple to Maintain & Earn more</h3>
                            <hr>
                            <div class="dark-gray-text font15 text-justify">Get properly and professionally designed ad
                                banners, a proper and in-depth online guide, and much more to increase the rate of
                                conversions.</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-6 mb-4">
                    <div class="d-flex">
                        <div class="me-3 d-none d-md-block">
                            <div class="icon-wrapper">
                                <i class="mi-ic_fluent_cursor_click_24_regular"></i>
                            </div>
                        </div>
                        <div>
                            <h3 class="alt-font font20 primary-text text-left font-weight-500">
                                Maximum Conversion Rate</h3>
                            <hr>
                            <div class="dark-gray-text font15 text-justify">The quality of our service and the number
                                of options that we provide makes sure that the traffic you generate for VNET will
                                convert.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- get your site online  --}}
    <div class="container pb-3">
        <div id="online-steps" class="anchor-link_tag"></div>
        <div class="row">
            <div class="col-md-6 pt-4">
                <h2 class="hg-why hg-why-steps1" style="text-align: left;">Get Your Website Online <br>In Three Easy
                    Steps</h2>
                <div class="hg-steps-textinfo" style="text-align: left;">We help you get your business online. From
                    domain names to affordable
                    hosting plans, get everything you need to set up your website.</div>
            </div>
            <div class="col-md-6 order-0 order-md-1">
                <div class="hg-steps-cont d-flex align-items-start mb-3">
                    <div class="hg-steps-img">
                        <img src="{{ asset('web/images/global.jpg') }}" width="50" height="50"
                            alt="Choose A Web Hosting Plan">
                    </div>
                    <div class="hg-steps-info ms-3">
                        <h3 class="hg-steps-text">Step 1: Choose A Web Hosting Plan in India</h3>
                        <div class="hg-steps-content">Select the right website hosting plan for your business. Need
                            help? Get in touch with our hosting experts at 1800-209-8833</div>
                    </div>
                </div>
                <div class="hg-steps-cont d-flex align-items-start mb-3">
                    <div class="hg-steps-img">
                        <img src="{{ asset('web/images/mask.png') }}" width="50" height="50"
                            alt="Select A Domain Name">
                    </div>
                    <div class="hg-steps-info ms-3">
                        <h3 class="hg-steps-text">Step 2: Select and Buy Domain Names</h3>
                        <div class="hg-steps-content">Pick a suitable domain name for your business that is simple, and
                            memorable.</div>
                    </div>
                </div>
                <div class="hg-steps-cont d-flex align-items-start">
                    <div class="hg-steps-img">
                        <img src="{{ asset('web/images/spl.png') }}" width="50" height="50"
                            alt="Upload Your Website Files" title="Upload Your Website Files | HostGator India">
                    </div>
                    <div class="hg-steps-info ms-3">
                        <h3 class="hg-steps-text">Step 3: Upload Your Website Files</h3>
                        <div class="hg-steps-content">Upload your files or create a new website using a CMS like
                            WordPress. Simply modify your domain name servers to get your site online.</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
     {{-- customer section --}}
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
                        <div class="hm9-feedback-single position-relative match-height-item" style="height: 355px;">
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
                        <div class="hm9-feedback-single position-relative match-height-item" style="height: 355px;">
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
                        <div class="hm9-feedback-single position-relative match-height-item" style="height: 355px;">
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
                        <div class="hm9-feedback-single position-relative match-height-item" style="height: 355px;">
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
</page>
<!-- main body Ends start -->
{{-- changeable --}}
@include('web.vnet.footer')
@include('web.custom.custom-script')
@include('web.vnet.vnet-script')
