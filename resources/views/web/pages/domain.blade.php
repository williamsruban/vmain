<?php

use App\Http\Controllers\StaticController;
use App\Models\MainmenuFeature;
use App\Models\DomainnamesFeature;
use App\Models\DomainnamesSignleContent;
$domainpList = StaticController::fetchAllContent(new MainmenuFeature(), 'DOMAIN', 'domain-names');
$sliders = StaticController::fetchSliders('DOMAIN', $slug);
$cardTitle = StaticController::getsupportdisplayData($slug);
$supportcard = StaticController::fetchcardContent($slug, 'ANYTIME');
$whyvnetCard = StaticController::fetchcardContent($slug, 'SUPPORT');
$renewdomainCard = StaticController::fetchcardContent($slug, 'RENEWDOMAIN');
$domainpList = StaticController::fetchcardContent($slug, 'DOMAIN');
$perfectDomainList = StaticController::fetchcardContent($slug, 'PERFECTDOMAIN');

$image = DomainnamesFeature::where('slug', $slug)->where('feature_type', 'ABOUT')->first();
$costofDomain = StaticController::fetchcardContent($slug, 'DOMAINCOST');
$transferDomain = StaticController::fetchcardContent($slug, 'TRANSFERDOMAIN');
$faqs = StaticController::fetchFaqs($slug);

$whoisLookupDetails = StaticController::fetchcardContent($slug, 'PERFECTDOMAIN');
$popularDomain = StaticController::fetchcardContent($slug, 'POPULARDOMAIN');
$moreDomain = StaticController::fetchcardContent($slug, 'MOREDOMAIN');

// dd($moreDomain);
// dd($slug);

// dd($supportcard);

?>
<x-page-open title="{{ $slug }}" description="" image="" url="" />
<!-- changeable -->

@include('web.custom.custom-link')


<!-- changeable -->
@include('web.vnet.vnet-links')
@include('web.vnet.navbar')


{{-- banner section start --}}
<section class="banner__slider" style="background: white !important;">
    {{-- sider --}}
    <div class="slider stick-dots">
        @if (count($sliders))
            @foreach ($sliders as $slide)
            <div class="slide" style="background: {{ $slide->bg_color ?? '' }} @if ($slide->slider_bg) url('{{ asset('web/images/slider/' . $slide->slider_bg) }}') @endif no-repeat center center; background-size: cover;">
                <div class="slide__content {{ $slide->text_position ?? 'slide__content__left' }}">
                    <div class="slide__content--headings">
                        <h2 class="animated top-title" data-animation-in="fadeInUp" data-delay-in="0.3" style="color:{{ $slide->title_color ?? '#ffad33' }};">
                            {{ $slide->title ?? '' }} 
                        </h2>
                        <p class="animated title" data-animation-in="fadeInUp" style="color:{{ $slide->sub_title_color ?? '#03234d' }};">
                            {{ $slide->subtitle ?? '' }}
                        </p>
        
                        @if (!empty($slide->Sliderlist))
                            @php 
                                $columns = $slide->column_number ?? 1; // Default to 1 column if not set
                                $itemsPerColumn = ceil(count($slide->Sliderlist) / $columns);
                            @endphp
        
                            <div class="row">
                                @for ($i = 0; $i < $columns; $i++)
                                    <div class="col-md-{{ 6 / $columns }}">
                                        <ul class="animated" data-animation-in="fadeInUp">
                                            @foreach ($slide->Sliderlist->slice($i * $itemsPerColumn, $itemsPerColumn) as $item)
                                                <li style="color:{{ $slide->list_color ?? '#ffad33' }};">
                                                    <i class="fa fa-check" style="color:{{ $slide->list_color ?? '#ffad33' }}"></i> 
                                                    {{ $item->list ?? '' }}
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endfor
                            </div>
                        @endif
        
                        @if ($slide->title || $slide->subtitle)                                    
                            <a href="{{ url('/client/plancomparison') }}?submenu_slug={{ @lastSegment(request()->path()) }}" 
                            class=" btn button-custom animated" 
                            data-animation-in="fadeInUp" 
                            target="_blank" 
                            style="background-color: {{ $slide->btn_clr ?? '#ffad33' }};
                                  color: {{ $slide->btn_text_clr ?? '#ffffff' }};
                                  border-radius: 35px; ">
                                Explore Plans
                            </a>
                        @endif

                    </div>
                </div>
        
                @if ($slide->pic && $slide->pic != "" && $slide->pic != 'null' && $slide->pic != null)
                    <div class="slide__content_img slide__content_img_right" style="display: flex; justify-content:end;">
                        <img class="animated top-title" data-animation-in="fadeInRight" data-delay-in="0.3" src="{{ asset('web/images/slider/' . $slide->pic) }}" alt="{{ $slide->pic ?? '' }}">
                    </div>
                @endif
            </div>
            @endforeach
        @else
            <div class="slide">
                <div class="slide__content slide__content__left">
                    <div class="slide__content--headings text-left">
                        {{-- <p class="animated top-title" data-animation-in="fadeInUp" data-delay-in="0.3"> Test</p>
                        <h2 class="animated title" data-animation-in="fadeInUp">Testtt</h2> --}}
                        <h2 class="animated top-title" data-animation-in="fadeInUp" data-delay-in="0.3"
                            style="font-size:1.5rem !important; font-weight:700 !important;">
                            Test </h2>
                        <p class="animated title" data-animation-in="fadeInUp"
                            style="font-size:1rem !important; font-weight:600 !important;" id="subtitleparagraph">
                            Testtt</p>
                        <ul class="animated" data-animation-in="fadeInUp">
                            <li><i class="fa fa-check"></i> 9 Data Centres across 5 countries</li>
                            <li><i class="fa fa-check"></i> Quickest Response time - 15 minutes</li>
                            <li><i class="fa fa-check"></i> Multilingual support - 7+ Regional Languages</li>
                        </ul>
                        <a href="{{ url('/client/plancomparison') }}?submenu_slug={{ @lastSegment(request()->path()) }}"
                            class="btn-light btn button-custom animated btn-custom-primary mt-1"
                            data-animation-in="fadeInUp" target="_blank">Explore Plans</a>
                        <a href="#Technical-Specification-2"
                            class="btn-light btn button-custom animated btn-custom-primary mt-1"
                            data-animation-in="fadeInDown">View All Submenu</a>
                    </div>
                </div>
                <div class="slide__content_img slide__content_img_right col-xl-6 col-lg-6 col-md-6 col-sm-12 col"
                    style="display: flex;justify-content: end;">
                    <img class="animated top-title" data-animation-in="fadeInRight" data-delay-in="0.3"
                        src="{{ asset('web/home/images/web-migrations.png') }}" alt="#">
                </div>
            </div>
        @endif
    </div>
    <svg xmlns="http://www.w3.org/2000/svg" style="display: none;">
        <symbol xmlns="http://www.w3.org/2000/svg" viewBox="0 0 44 44" width="44px" height="44px" id="circle"
            fill="none" stroke="currentColor">
            <circle r="20" cy="22" cx="22" id="test">
        </symbol>
    </svg>
</section>
{{-- banner section ends --}}

@if (
    $slug == 'domain-search' ||
        $slug == 'cheapest-com' ||
        $slug == 'cheapest-in-coin' ||
        $slug == 'acin-eduin' ||
        $slug == 'domain-registration')
    {{-- Domain Search --}}
    <section class="domain-names">
        <div class="topdescription">
            @if ($slug == 'domain-search')
                <h2 class="text-center" style="font-weight:bolder;">
                    {{ $cardTitle->domain_title }} <span
                        style="color: #ffad33;">{{ $cardTitle->domain_orange_title ?? '' }}</span>
                </h2>
                <p class="text-center">{{ $cardTitle->domain_desc ?? '' }}</p>
            @elseif($slug == 'cheapest-com')
                <h2 class="text-center" style="font-weight:bolder;">
                    {{ $cardTitle->domain_title ?? '' }} <span
                        style="color: #ffad33;">{{ $cardTitle->domain_orange_title ?? '' }}</span>
                </h2>
            @elseif($slug == 'cheapest-in-coin')
                <h2 class="text-center" style="font-weight:bolder;">
                    {{ $cardTitle->domain_title ?? '' }} <span
                        style="color: #ffad33;">{{ $cardTitle->domain_orange_title ?? '' }}</span>
                </h2>
            @elseif($slug == 'acin-eduin')
                <h2 class="text-center" style="font-weight:bolder;">
                    {{ $cardTitle->domain_title ?? '' }} <span
                        style="color: #ffad33;">{{ $cardTitle->domain_orange_title ?? '' }}</span>
                </h2>
            @elseif($slug == 'domain-registration')
                <h2 class="text-center" style="font-weight:bolder;">
                    {{ $cardTitle->domain_title ?? '' }} <span
                        style="color: #ffad33;">{{ $cardTitle->domain_orange_title ?? '' }}</span>
                </h2>
                <p class="text-center">{{ $cardTitle->domain_desc ?? '' }}</p>
            @endif


        </div>
        <div class="searchdomainbtn container">
            <div class="form-group">
                <div class="row container d-flex justify-content-between align-items-center m-auto">
                    <div class="col-lg-10 col-md-8 col-sm-12 col-12 mt-1 mb-1">
                        <input type="text" name="domainsearch" id="domainsearch" class="form-control"
                            placeholder="Type in that perfect domain name" required>
                    </div>
                    <div class="col-lg-2 col-md-4 col-sm-12 col-12 mt-1 mb-1">
                        <button name="domainsearchbtn" id="domainsearchbtn" class="form-control btn">Search</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="domaincard">
            <div class="row container m-auto d-flex justify-content-center">
                @foreach ($domainpList as $item)
                    <div class="col-lg-2 col-md-4 col-sm-4 col-6 mt-2 mb-2 d-flex justify-content-center w-auto">
                        <div class="card">
                            <div class="card-body" id="domainlistcard">
                                <h4>{{ $item->title }}</h4>
                                <h6 class="text-center">₹{{ $item->desc }}</h6>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        <div class="transfersection">
            <p>Already have a domain? <a href="{{ url('transfer-domain') }}"
                    style="border-bottom: 1px solid #03234d;">Transfer
                    it</a></p>
        </div>
    </section>

    {{-- Perfect Domain Name --}}
    <section class="perfectdomainname">
        <div class="row container m-auto">
            <div class="titleperfectdomainname">
                <h1 style="font-size: 34px; text-align:center; font-weight:bold; color: #03234d;">
                    {{ $cardTitle->perfect_domain_title ?? '' }} <span
                        style="color: #ffad33;">{{ $cardTitle->perfect_domain_orange_title ?? '' }}</span>
                </h1>
            </div>

            <div class="row container m-auto">
                @foreach ($perfectDomainList as $item)
                    <div class="col-lg-4 col-md-6 col-sm-12 col-12 mt-4 mb-4">
                        <div class="card" id="perfectdomainnamecard">
                            <i class="{{ $item->icon }} card-image-top"></i>
                            <div class="card-body">
                                <div class="card-title">
                                    <h4>{{ $item->title }}</h4>
                                </div>
                                <div class="card-text">{{ $item->desc }}</div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Domain Transfer Section --}}

    <section class="domaintransfer" style="background: #ebedf4;">
        <div class="row container m-auto d-flex justify-content-center align-items-center">
            <div class="col-lg-6 col-md-12 col-sm-12 col-12">
                <h2>{{ $cardTitle->addon_title ?? '' }} <span
                        style="color: #ffad33;">{{ $cardTitle->addon_orange_title ?? '' }}</span></h2>
                <p class="mt-4 mb-2">{{ $cardTitle->addon_desc ?? '' }}</p>
                <p><a href="javascript:void(0)">Transfer your domain</a></p>
            </div>
            <div class="col-lg-6 col-md-12 col-sm-12 col-12">
                <img src="{{ asset('web/images/' . ($image->pic ?? 'default-image.jpg')) }}" alt="Image"
                    class="w-75" style="mix-blend-mode: multiply;">
            </div>
        </div>
    </section>

@endif

@if ($slug == 'transfer-domain')
    {{-- Transfer Domain Search --}}
    <section class="domain-names">
        <div class="topdescription">
            <h2 class="text-center">
                {{ $cardTitle->domain_title }} <span
                    style="color:#ffad33;">{{ $cardTitle->domain_orange_title }}</span>
            </h2>
        </div>
        <div class="searchdomainbtn container">
            <div class="form-group">
                <div class="row container d-flex justify-content-between align-items-center m-auto">
                    <div class="col-lg-10 col-md-8 col-sm-12 col-12 mt-1 mb-1">
                        <input type="text" name="domainsearch" id="domainsearch" class="form-control"
                            placeholder="Enter the domain you want to transfer" required>
                    </div>
                    <div class="col-lg-2 col-md-4 col-sm-12 col-12 mt-1 mb-1">
                        <button name="domainsearchbtn" id="domainsearchbtn" class="form-control btn">Search</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="transfersection">
            <p>{{ $cardTitle->domain_desc }}<a href="{{ url('domain-search') }}" target="_blank"
                    style="border-bottom: 1px solid #03234d;">Try
                    domain checker</a></p>
        </div>
    </section>

    {{-- Steps For Transfer Domain --}}
    {{-- <section class="steps-transfer-domain">
        <div class="container text-center">
            <h2 class="mb-4">{{ $cardTitle->transfer_title }}<span
                    style="color:#ffad33;">{{ $cardTitle->transfer_domain_orange_title }}</span>
            </h2>

            <div class="stepper">
                <!-- Step 1 -->
                <div class="step active" id="step1" onclick="changeContent(1)">
                    <div class="circle">
                        <i class="fas fa-globe"></i>
                    </div>
                    <div class="label">Step 1</div>
                </div>

                <!-- Step 2 -->
                <div class="step" id="step2" onclick="changeContent(2)">
                    <div class="circle">
                        <i class="fas fa-lock"></i>
                    </div>
                    <div class="label">Step 2</div>
                </div>

                <!-- Step 3 -->
                <div class="step" id="step3" onclick="changeContent(3)">
                    <div class="circle">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                    <div class="label">Step 3</div>
                </div>

                <!-- Step 4 -->
                <div class="step" id="step4" onclick="changeContent(4)">
                    <div class="circle">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div class="label">Step 4</div>
                </div>
            </div>

            <!-- Description for the active step -->
            <h4 id="step-title">Enter the Domain Name You Want to Transfer</h4>
            <p id="step-description">Simply enter your domain name and click on Transfer.</p>
        </div>
    </section> --}}
    <section class="steps-transfer-domain">
        <div class="container text-center">
            <h2 class="mb-4">{{ $cardTitle->transfer_title }}<span
                    style="color:#ffad33;">{{ $cardTitle->transfer_domain_orange_title }}</span></h2>

            <div class="stepper">
                @foreach ($transferDomain as $index => $domain)
                    <!-- Step {{ $index + 1 }} -->
                    <div class="step {{ $index === 0 ? 'active' : '' }}" id="step{{ $index + 1 }}"
                        onclick="changeContent({{ $index + 1 }})">
                        <div class="circle">
                            <i class="fas fa-check-circle"></i>
                            <!-- You can change the icon based on the step if needed -->
                        </div>
                        <div class="label">Step {{ $index + 1 }}</div>
                    </div>
                @endforeach
            </div>

            <!-- Description for the active step -->
            <h4 id="step-title">{{ $transferDomain[0]->title ?? '' }}</h4>
            <p id="step-description">{{ $transferDomain[0]->desc ?? '' }}</p>
        </div>
    </section>


    {{-- Transfer Domain Smoothly Section --}}
    <section class="transfer-domain-section">
        <div class="row m-auto container d-flex justify-content-center align-items-center">
            <div class="col-lg-6 col-md-12 col-sm-12 col-12">
                <h2>{{ $cardTitle->addon_title }} <span
                        style="color: #ffad33;">{{ $cardTitle->addon_orange_title }}</span></h2>
                <p style="color: #03234d;">{{ $cardTitle->addon_desc }}</p>
            </div>
            <div class="col-lg-6 col-md-12 col-sm-12 col-12">
                <img src="{{ isset($image->pic) ? asset('web/images/' . $image->pic) : '' }}" alt="Image">
            </div>
        </div>
    </section>
@endif

@if ($slug == 'whois-lookup')
    {{-- Transfer Domain Search --}}
    <section class="whois-lookup">
        <div class="topdescription">
            <h2 class="text-center" style="color: #03234d; font-weight:bolder;">
                {{ $cardTitle->domain_title }}<span style="color:#ffad33;">
                    {{ $cardTitle->domain_orange_title }}</span>
            </h2>
            <p class="text-center">{{ $cardTitle->domain_desc }}</p>
        </div>
        <div class="searchdomainbtn container">
            <div class="form-group">
                <div class="row container d-flex justify-content-between align-items-center m-auto">
                    <div class="col-lg-10 col-md-8 col-sm-12 col-12 mt-1 mb-1">
                        <input type="text" name="whoislookupsearch" id="whoislookupsearch" class="form-control"
                            placeholder="Enter the domain name to search" required>
                    </div>
                    <div class="col-lg-2 col-md-4 col-sm-12 col-12 mt-1 mb-1">
                        <button name="domainsearchbtn" id="domainsearchbtn" class="form-control btn">Search</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="transfersection">
            <p>Looking for a new domain name? <a href="{{ url('domain-search') }}" target="_blank"
                    style="border-bottom: 1px solid #03234d;">Try
                    domain checker</a></p>
        </div>
    </section>

    {{-- How to use whoise-lookup --}}
    <section class="whoise-lookupuse">
        <div class="row m-auto container">
            @foreach ($whoisLookupDetails as $item)
                <div class="col-lg-4 col-md-6 col-sm-12 col-12">
                    <div class="card">
                        <i class="{{ $item->icon }} card-img-top"></i>
                        <div class="card-body">
                            <div class="card-title">
                                <h5>{{ $item->title }}</h5>
                            </div>
                            <div class="card-text">
                                <p>{{ $item->desc }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach

        </div>
    </section>
@endif

@if ($slug == 'new-domain-price')
    {{-- Popular Domain Price Section Start --}}
    <section class="popular-domain-price">
        <div class="row container m-auto">
            <div class="col-lg-12 col-12">
                <div class="card" style="border: none;">
                    <div class="card-body">
                        <div class="card-title">
                            <h1>{{ $cardTitle->price_title ?? '' }} <span
                                    style="color:#ffad33; ">{{ $cardTitle->price_orange_title ?? '' }}</span></h1>
                        </div>
                        <div class="card-text">
                            <p>{{ $cardTitle->price_orange_title }}</p>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-custom">
                                <thead>
                                    <tr>
                                        <th>Domain Extension</th>
                                        <th>Price Per Year</th>
                                        <th>Domain Extension</th>
                                        <th>Price Per Year</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($popularDomain as $index => $item)
                                        @if ($index % 2 == 0)
                                            <!-- Check if the index is even -->
                                            <tr>
                                                <td>{{ $item->domain_extension ?? '' }}</td>
                                                <td>{{ $item->domain_new_price ?? '' }}/year</td>
                                                <!-- Display the next item if it exists -->
                                                @if (isset($popularDomain[$index + 1]))
                                                    <td>{{ $popularDomain[$index + 1]->domain_extension ?? '' }}</td>
                                                    <td>{{ $popularDomain[$index + 1]->domain_new_price ?? '' }}/year
                                                    </td>
                                                @else
                                                    <td></td>
                                                    <td></td>
                                                @endif
                                            </tr>
                                        @endif
                                    @endforeach

                                </tbody>

                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    {{-- Popular Domain Price Section End --}}

    {{-- More Extension Pricing Section Start --}}
    <section class="more-extension-price">
        <div class="row container m-auto">
            <div class="col-lg-12 col-12">
                <div class="card" style="border: none;">
                    <div class="card-body">
                        <div class="card-title">
                            <h1>{{ $cardTitle->more_domain_title }} <span
                                    style="color:#ffad33; ">{{ $cardTitle->more_domain_orange_title ?? '' }}</span>
                            </h1>
                        </div>
                        <div class="card-text">
                            <p>{{ $cardTitle->more_domain_desc }}</p>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-custom">
                                <thead>
                                    <tr>
                                        <th>Domain Extension</th>
                                        <th>Price Per Year</th>
                                        <th>Domain Extension</th>
                                        <th>Price Per Year</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($moreDomain as $index => $item)
                                        @if ($index % 2 == 0)
                                            <!-- Check if the index is even -->
                                            <tr>
                                                <td>{{ $item->domain_extension ?? '' }}</td>
                                                <td>{{ $item->domain_new_price ?? '' }}/year</td>
                                                <!-- Display the next item if it exists -->
                                                @if (isset($moreDomain[$index + 1]))
                                                    <td>{{ $moreDomain[$index + 1]->domain_extension ?? '' }}</td>
                                                    <td>{{ $moreDomain[$index + 1]->domain_new_price ?? '' }}/year
                                                    </td>
                                                @else
                                                    <td></td>
                                                    <td></td>
                                                @endif
                                            </tr>
                                        @endif
                                    @endforeach
                                </tbody>

                            </table>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    {{-- More Extension Pricing Section End --}}

    {{-- Domain Search Section Start --}}
    <section class="domain-names">
        <div class="topdescription">
            <h2 class="text-center">
                {{ $cardTitle->domain_title }}<span
                    style="color:#ffad33; ">{{ $cardTitle->domain_orange_title }}</span>

            </h2>
            <p class="text-center">{{ $cardTitle->desc }}</p>
        </div>
        <div class="searchdomainbtn container">
            <div class="form-group">
                <div class="row container d-flex justify-content-between align-items-center m-auto">
                    <div class="col-lg-10 col-md-8 col-sm-12 col-12 mt-1 mb-1">
                        <input type="text" name="domainsearch" id="domainsearch" class="form-control"
                            placeholder="Type in that perfect domain name" required>
                    </div>
                    <div class="col-lg-2 col-md-4 col-sm-12 col-12 mt-1 mb-1">
                        <button name="domainsearchbtn" id="domainsearchbtn" class="form-control btn">Search</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="domaincard">
            <div class="row container m-auto d-flex justify-content-center">
                @foreach ($domainpList as $item)
                    <div class="col-lg-2 col-md-4 col-sm-4 col-6 mt-2 mb-2 d-flex justify-content-center w-auto">
                        <div class="card">
                            <div class="card-body" id="domainlistcard">
                                <h4>{{ $item->title }}</h4>
                                <h6 class="text-center">₹{{ $item->desc }}</h6>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        <div class="transfersection">
            <p>Already have a domain? <a href="{{ url('transfer-domain') }}"
                    style="border-bottom: 1px solid #03234d;">Transfer
                    it</a></p>
        </div>
    </section>
    {{-- Domain Search Section End --}}
@endif

@if ($slug == 'renewal-price')
    {{-- Popular Domain Price Section Start --}}
    <section class="popular-domain-price">
        <div class="row container m-auto">
            <div class="col-lg-12 col-12">
                <div class="card" style="border: none;">
                    <div class="card-body">
                        <div class="card-title">
                            <h1>{{ $cardTitle->price_title ?? '' }} <span
                                    style="color:#ffad33; ">{{ $cardTitle->price_orange_title ?? '' }}</span></h1>
                        </div>
                        <div class="card-text">
                            <p>{{ $cardTitle->price_orange_title }}</p>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-custom">
                                <thead>
                                    <tr>
                                        <th>Domain Extension</th>
                                        <th>Price Per Year</th>
                                        <th>Domain Extension</th>
                                        <th>Price Per Year</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($popularDomain as $index => $item)
                                        @if ($index % 2 == 0)
                                            <!-- Check if the index is even -->
                                            <tr>
                                                <td>{{ $item->domain_extension ?? '' }}</td>
                                                <td>{{ $item->domain_renew_price ?? '' }}/year</td>
                                                <!-- Display the next item if it exists -->
                                                @if (isset($popularDomain[$index + 1]))
                                                    <td>{{ $popularDomain[$index + 1]->domain_extension ?? '' }}</td>
                                                    <td>{{ $popularDomain[$index + 1]->domain_renew_price ?? '' }}/year
                                                    </td>
                                                @else
                                                    <td></td>
                                                    <td></td>
                                                @endif
                                            </tr>
                                        @endif
                                    @endforeach

                                </tbody>

                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    {{-- Popular Domain Price Section End --}}

    {{-- More Extension Pricing Section Start --}}
    <section class="more-extension-price">
        <div class="row container m-auto">
            <div class="col-lg-12 col-12">
                <div class="card" style="border: none;">
                    <div class="card-body">
                        <div class="card-title">
                            <h1>{{ $cardTitle->more_domain_title }} <span
                                    style="color:#ffad33; ">{{ $cardTitle->more_domain_orange_title ?? '' }}</span>
                            </h1>
                        </div>
                        <div class="card-text">
                            <p>{{ $cardTitle->more_domain_desc }}</p>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-custom">
                                <thead>
                                    <tr>
                                        <th>Domain Extension</th>
                                        <th>Price Per Year</th>
                                        <th>Domain Extension</th>
                                        <th>Price Per Year</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($moreDomain as $index => $item)
                                        @if ($index % 2 == 0)
                                            <!-- Check if the index is even -->
                                            <tr>
                                                <td>{{ $item->domain_extension ?? '' }}</td>
                                                <td>{{ $item->domain_renew_price ?? '' }}/year</td>
                                                <!-- Display the next item if it exists -->
                                                @if (isset($moreDomain[$index + 1]))
                                                    <td>{{ $moreDomain[$index + 1]->domain_extension ?? '' }}</td>
                                                    <td>{{ $moreDomain[$index + 1]->domain_renew_price ?? '' }}/year
                                                    </td>
                                                @else
                                                    <td></td>
                                                    <td></td>
                                                @endif
                                            </tr>
                                        @endif
                                    @endforeach
                                </tbody>

                            </table>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    {{-- More Extension Pricing Section End --}}

    {{-- Domain Search Section Start --}}
    <section class="domain-names">
        <div class="topdescription">
            <h2 class="text-center" style="font-weight:bolder;">
                {{ $cardTitle->domain_title ?? '' }} <span
                    style="color: #ffad33;">{{ $cardTitle->domain_orange_title ?? '' }}</span>
                <p class="text-center">{{ $cardTitle->desc ?? '' }}</p>
        </div>
        <div class="searchdomainbtn container">
            <div class="form-group">
                <div class="row container d-flex justify-content-between align-items-center m-auto">
                    <div class="col-lg-10 col-md-8 col-sm-12 col-12 mt-1 mb-1">
                        <input type="text" name="domainsearch" id="domainsearch" class="form-control"
                            placeholder="Type in that perfect domain name" required>
                    </div>
                    <div class="col-lg-2 col-md-4 col-sm-12 col-12 mt-1 mb-1">
                        <button name="domainsearchbtn" id="domainsearchbtn" class="form-control btn">Search</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="domaincard">
            <div class="row container m-auto d-flex justify-content-center">
                @foreach ($domainpList as $item)
                    <div class="col-lg-2 col-md-4 col-sm-4 col-6 mt-2 mb-2 d-flex justify-content-center w-auto">
                        <div class="card">
                            <div class="card-body" id="domainlistcard">
                                <h4>{{ $item->title }}</h4>
                                <h6 class="text-center">₹{{ $item->desc }}</h6>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        <div class="transfersection">
            <p>Already have a domain? <a href="{{ url('transfer-domain') }}"
                    style="border-bottom: 1px solid #03234d;">Transfer
                    it</a></p>
        </div>
    </section>
    {{-- Domain Search Section End --}}
@endif

@if ($slug == 'transfer-price')
    {{-- Popular Domain Price Section Start --}}
    <section class="popular-domain-price">
        <div class="row container m-auto">
            <div class="col-lg-12 col-12">
                <div class="card" style="border: none;">
                    <div class="card-body">
                        <div class="card-title">
                            <h1>{{ $cardTitle->price_title ?? '' }} <span
                                    style="color:#ffad33; ">{{ $cardTitle->price_orange_title ?? '' }}</span></h1>
                        </div>
                        <div class="card-text">
                            <p>{{ $cardTitle->price_orange_title ?? '' }}</p>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-custom">
                                <thead>
                                    <tr>
                                        <th>Domain Extension</th>
                                        <th>Price Per Year</th>
                                        <th>Domain Extension</th>
                                        <th>Price Per Year</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($popularDomain as $index => $item)
                                        @if ($index % 2 == 0)
                                            <!-- Check if the index is even -->
                                            <tr>
                                                <td>{{ $item->domain_extension ?? '' }}</td>
                                                <td>{{ $item->domain_transfer_price ?? '' }}/year</td>
                                                <!-- Display the next item if it exists -->
                                                @if (isset($popularDomain[$index + 1]))
                                                    <td>{{ $popularDomain[$index + 1]->domain_extension ?? '' }}</td>
                                                    <td>{{ $popularDomain[$index + 1]->domain_transfer_price ?? '' }}/year
                                                    </td>
                                                @else
                                                    <td></td>
                                                    <td></td>
                                                @endif
                                            </tr>
                                        @endif
                                    @endforeach

                                </tbody>

                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    {{-- Popular Domain Price Section End --}}

    {{-- More Extension Pricing Section Start --}}
    <section class="more-extension-price">
        <div class="row container m-auto">
            <div class="col-lg-12 col-12">
                <div class="card" style="border: none;">
                    <div class="card-body">
                        <div class="card-title">
                            <h1>{{ $cardTitle->more_domain_title ?? '' }} <span
                                    style="color:#ffad33; ">{{ $cardTitle->more_domain_orange_title ?? '' }}</span>
                            </h1>
                        </div>
                        <div class="card-text">
                            <p>{{ $cardTitle->more_domain_desc ?? '' }}</p>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-custom">
                                <thead>
                                    <tr>
                                        <th>Domain Extension</th>
                                        <th>Price Per Year</th>
                                        <th>Domain Extension</th>
                                        <th>Price Per Year</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($moreDomain as $index => $item)
                                        @if ($index % 2 == 0)
                                            <!-- Check if the index is even -->
                                            <tr>
                                                <td>{{ $item->domain_extension ?? '' }}</td>
                                                <td>{{ $item->domain_transfer_price ?? '' }}/year</td>
                                                <!-- Display the next item if it exists -->
                                                @if (isset($moreDomain[$index + 1]))
                                                    <td>{{ $moreDomain[$index + 1]->domain_extension ?? '' }}</td>
                                                    <td>{{ $moreDomain[$index + 1]->domain_transfer_price ?? '' }}/year
                                                    </td>
                                                @else
                                                    <td></td>
                                                    <td></td>
                                                @endif
                                            </tr>
                                        @endif
                                    @endforeach
                                </tbody>

                            </table>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    {{-- More Extension Pricing Section End --}}

    {{-- Domain Search Section Start --}}
    <section class="domain-names">
        <div class="topdescription">
            <h2 class="text-center">
                {{ $cardTitle->domain_title }}
                <span style="color:#ffad33; ">{{ $cardTitle->domain_orange_title }}</span>
            </h2>
            <p class="text-center">{{ $cardTitle->domain_desc }}</p>
        </div>
        <div class="searchdomainbtn container">
            <div class="form-group">
                <div class="row container d-flex justify-content-between align-items-center m-auto">
                    <div class="col-lg-10 col-md-8 col-sm-12 col-12 mt-1 mb-1">
                        <input type="text" name="domainsearch" id="domainsearch" class="form-control"
                            placeholder="Type in that perfect domain name" required>
                    </div>
                    <div class="col-lg-2 col-md-4 col-sm-12 col-12 mt-1 mb-1">
                        <button name="domainsearchbtn" id="domainsearchbtn" class="form-control btn">Search</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="domaincard">
            <div class="row container m-auto d-flex justify-content-center">
                @foreach ($domainpList as $item)
                    <div class="col-lg-2 col-md-4 col-sm-4 col-6 mt-2 mb-2 d-flex justify-content-center w-auto">
                        <div class="card">
                            <div class="card-body" id="domainlistcard">
                                <h4>{{ $item->title }}</h4>
                                <h6 class="text-center">₹{{ $item->desc }}</h6>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        <div class="transfersection">
            <p>Already have a domain? <a href="{{ url('transfer-domain') }}"
                    style="border-bottom: 1px solid #03234d;">Transfer
                    it</a></p>
        </div>
    </section>
    {{-- Domain Search Section End --}}
@endif

@if ($slug == 'domain-renewal')
    {{-- Domain Renewal Steps Start --}}
    <section class="domain-renewalsteps">
        <div class="row container m-auto">
            <div class="col-lg-12 col-12">
                <h1 class="text-center" style="font-weight: bolder; color:#03234d;">
                    {{ $cardTitle->renew_domain_title ?? '' }}<span style="color:#ffad33; ">
                        {{ $cardTitle->renew_domain_orange_title ?? '' }}</span></h1>
                <p class="text-center">{{ $cardTitle->renew_domain_desc ?? '' }}</p>
            </div>
            <div class="row container m-auto">

                @foreach ($renewdomainCard as $item)
                    <div class="col-lg-3 col-md-6 col-sm-12 col-12 mt-2 mb-2">
                        <div class="card">
                            <div class="card-title p-3"
                                style="font-size: 36px; font-weight:bolder; padding-top:0px !important; padding-bottom:0px !important; margin-top:10px;">
                                <div style="background: #03234d; color:white; width:25%; text-align:center;">
                                    {{ $loop->iteration }}</div>
                            </div>
                            <div class="card-body">
                                <div class="card-text">
                                    <h4>{{ $item->title }}</h4>
                                    <p>{{ $item->desc }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach


                <div class="col-lg-12 col-12 mt-2 mb-2" style="margin:auto; text-align:center;">
                    <button class="btn btn-primary"
                        style="background:#03234d; color:white; border-outline:none; border:none;">Start
                        Renewing</button>
                </div>

            </div>
        </div>
    </section>
    {{-- Domain Renewal Steps End --}}

    <section class="domain-names">
        <div class="topdescription">
            <h2 class="text-center" style="font-weight:bolder;">
                {{ $cardTitle->domain_title }} <span
                    style="color: #ffad33;">{{ $cardTitle->domain_orange_title }}</span>
            </h2>


            <p class="text-center">{{ $cardTitle->domain_desc }}</p>
        </div>
        <div class="searchdomainbtn container">
            <div class="form-group">
                <div class="row container d-flex justify-content-between align-items-center m-auto">
                    <div class="col-lg-10 col-md-8 col-sm-12 col-12 mt-1 mb-1">
                        <input type="text" name="domainsearch" id="domainsearch" class="form-control"
                            placeholder="Type in that perfect domain name" required>
                    </div>
                    <div class="col-lg-2 col-md-4 col-sm-12 col-12 mt-1 mb-1">
                        <button name="domainsearchbtn" id="domainsearchbtn" class="form-control btn">Search</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="domaincard">
            <div class="row container m-auto d-flex justify-content-center">
                @foreach ($domainpList as $item)
                    <div class="col-lg-2 col-md-4 col-sm-4 col-6 mt-2 mb-2 d-flex justify-content-center w-auto">
                        <div class="card">
                            <div class="card-body" id="domainlistcard">
                                <h4>{{ $item->title }}</h4>
                                <h6 class="text-center">₹{{ $item->desc }}</h6>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        <div class="transfersection">
            <p>Already have a domain? <a href="{{ url('transfer-domain') }}"
                    style="border-bottom: 1px solid #03234d;">Transfer
                    it</a></p>
        </div>
    </section>

    {{-- Support --}}
    <section class="whyarewe support-row whyarewe_bg_color">
        <div class="container">
            @if ($cardTitle)
                <h3 class="section-title title-white">{{ $cardTitle->support_title }}<span>
                        {{ $cardTitle->support_orange_title }} </span></h3>
                <div class="text-center text-white" data-aos="fade-down">{{ $cardTitle->support_desc }} </div>
                <div class="differraea">
                    <div class="whyare-text">
                        <div class="row align-items-center ml-10">
                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12  order-2 order-lg-1">
                                <div class="row">

                                    @foreach ($supportcard as $item)
                                        <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12 col-12 text-center"
                                            data-aos="fade-down" data-aos-duration="2000">
                                            <div class="support-col match-height-item">
                                                <a href="{{ $item->link }}">
                                                    <i class="{{ $item->icon }}" style=""></i>
                                                    <h4><span class="text-capitalize"> {{ $item->title }}</span>
                                                    </h4>
                                                </a>
                                            </div>
                                        </div>
                                    @endforeach

                                    <a href="callto:9313001199">
                                        <p class="text-white mt-5" style="font-size:121%">Click Here to connect with
                                            our
                                            Sales Team On Call.</p>
                                    </a>
                                </div>
                            </div>
                            <div
                                class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12  order-1 order-lg-2 support_img_div">
                                <img src="{{ asset('web/vnet/images/support_customer_care.png') }}" alt="#"
                                    data-aos="fade-left" data-aos-duration="2000">
                                {{-- <img src="https://vnetindia.com/assets/images/bge-1.png" alt="#"
                            data-aos="fade-left" data-aos-duration="2000"> --}}
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <h3 class="section-title title-white">Test</h3>
            @endif

        </div>
    </section>

    {{-- Why Vnet-India Section --}}
    <section class="feature_area_13 section_padding_2">
        <div class="container">
            <div class="row justify-content-center ">
                <div class="col-md-12">
                    <div class="section_main_6">
                        <h3 class="text-center" style="font-weight: bolder;">{{ $cardTitle->why_vnet_title }}
                            With <span style="color: #ffad33;">{{ $cardTitle->why_vnet_orange_title }}</span>
                        </h3>
                        <p class="text-center">{{ $cardTitle->why_vnet_desc }}</p>
                    </div>
                </div>
            </div>
            <div class="row">

                @foreach ($whyvnetCard as $items)
                    <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6">
                        <div class="single_feature_item_13 match-height-item" style="">
                            <i class="{{ $items->icon }}"></i>
                            <h3>{{ $items->title }}</h3>
                            <p>{{ $items->desc }}</p>
                        </div>
                    </div>
                @endforeach

            </div>
        </div>
    </section>
@endif

@if ($slug != 'new-domain-price' && $slug != 'renewal-price' && $slug != 'transfer-price' && $slug != 'domain-renewal')
    {{-- Domain Price List Section Start --}}
    <section id="Product-Section-3" class="domain-price-list">

        <div class="container">
            <div class="row text-center">
                <div class="col-12">
                    <h2 class="main-heading ">{{ $cardTitle->cost_of_domain_title ?? '' }} <span
                            style="color: #ffad33;">{{ $cardTitle->cost_of_domain_orange_title ?? '' }} </span></h2>

                    <p class="para">{{ $cardTitle->cost_of_domain_desc ?? '' }}</p>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12 col-12">
                    <div class="table-responsive">
                        <table class="table table-striped-even">
                            <thead>
                                <tr>
                                    <th style="border: none;">Extensions (TLD)</th>
                                    <th style="border: none;">Register</th>
                                    <th style="border: none;">Transfer</th>
                                    <th style="border: none;">Renew</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($costofDomain as $item)
                                    <tr>
                                        <td>{{ $item->domain_extension }}</td>
                                        <td>₹{{ $item->domain_new_price }}</td>
                                        <td>₹{{ $item->domain_renew_price }}</td>
                                        <td>₹{{ $item->domain_transfer_price }}</td>
                                    </tr>
                                @endforeach


                            </tbody>
                        </table>

                    </div>
                </div>
            </div>
        </div>
    </section>
@endif


{{-- Why Vnet-India Section --}}
{{-- <section class="feature_area_13 section_padding_2">
    <div class="container">
        <div class="row justify-content-center ">
            <div class="col-md-12">
                <div class="section_main_6">
                    <h3 class="text-center" style="font-weight: bolder;">{{ $cardTitle->why_vnet_title }}
                        With <span style="color: #ffad33;">{{ $cardTitle->why_vnet_orange_title }}</span>
                    </h3>
                    <p class="text-center">{{ $cardTitle->why_vnet_desc }}</p>
                </div>
            </div>
        </div>
        <div class="row">

            @foreach ($whyvnetCard as $items)
                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6">
                    <div class="single_feature_item_13 match-height-item" style="">
                        <i class="{{ $items->icon }}"></i>
                        <h3>{{ $items->title }}</h3>
                        <p>{{ $items->desc }}</p>
                    </div>
                </div>
            @endforeach

        </div>
    </div>
</section> --}}

<!------------ Start FrequentlyAsked section ---------->
{{-- <section class="FrequentlyAsked">
    <div class="container">
        <div class="row align-items-center justify-content-center">
            <div class="col-lg-12 col-sm-12 text-center">
                <div class="home-text text-black">
                    <h3 class="main-heading mb-5"><span class="text-yellow">Frequently</span>Asked Questions</h3>
                </div>
            </div>

        </div>

        <div class="boxaccordion">
            <div class="containerwidth">
                <div class="wrapper">
                    <button class="toggle">How FAQs Accordion help us to rank our website?<i
                            class="fas fa-plus icon"></i></button>
                    <div class="content">
                        <p>FAQs accordion is a great way to help you build authority and trust, and at the same time
                            bestow a bit of personality on the website. It also helps you answer frequently asked
                            questions, produce additional content quickly, and reduce bounce rates.</p>
                    </div>
                </div>
                <div class="wrapper">
                    <button class="toggle">What is the benefits of FAQs Accordion in blogger?<i
                            class="fas fa-plus icon"></i></button>
                    <div class="content">
                        <p>Benefit of FAQs accordion for blogger is that it helps your blog visitors to find what they
                            are looking for in less time.</p>
                    </div>
                </div>
                <div class="wrapper">
                    <button class="toggle">Does FAQs Scheme Help Us to Rank our Site in Top Position?<i
                            class="fas fa-plus icon"></i></button>
                    <div class="content">
                        <p> Yes, Frequently Asked Questions scheme will make your website more popular and increase your
                            search engine ranking position.</p>
                    </div>
                </div>
                <div class="wrapper">
                    <button class="toggle">Does FAQs Scheme Help Us to Rank our Site in Top Position?<i
                            class="fas fa-plus icon"></i></button>
                    <div class="content">
                        <p> Yes, Frequently Asked Questions scheme will make your website more popular and increase your
                            search engine ranking position.</p>
                    </div>
                </div>
                <div class="wrapper">
                    <button class="toggle">Does FAQs Scheme Help Us to Rank our Site in Top Position?<i
                            class="fas fa-plus icon"></i></button>
                    <div class="content">
                        <p> Yes, Frequently Asked Questions scheme will make your website more popular and increase your
                            search engine ranking position.</p>
                    </div>
                </div>
                <div class="wrapper">
                    <button class="toggle">Does FAQs Scheme Help Us to Rank our Site in Top Position?<i
                            class="fas fa-plus icon"></i></button>
                    <div class="content">
                        <p> Yes, Frequently Asked Questions scheme will make your website more popular and increase your
                            search engine ranking position.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section> --}}

{{-- FAQ --}}
<section class="sh-control-panel bg-cloud-faq position-relative overflow-hidden zindex-1">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5">
                <div class="sh-section-title text-center">
                    <h3 class="section-title">Frequently Asked <span>Questions</span></h3>
                </div>
            </div>
        </div>
        <div class="row mt-5 align-items-center">
            <div class="col-lg-6">
                <div class="sh-cp-left position-relative zindex-1 mb-5 mb-lg-0">
                    <div class="accordion cp-accordion" id="cp_accordion">
                        @foreach ($faqs as $key => $faq)
                            <div class="accordion-single">
                                <div class="accordion-header">
                                    <a href="#collapse{{ $key }}" data-bs-toggle="collapse"
                                        aria-expanded="false" class="collapsed">
                                        <h6 class="text-white">{{ $faq->question }}</h6>
                                    </a>
                                </div>
                                <div class="accordion-collapse collapse" id="collapse{{ $key }}"
                                    data-bs-parent="#cp_accordion" style="">
                                    <div class="accordion-body">
                                        <p>{{ $faq->answer }}</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="sh-cp-right position-relative zindex-1">
                    <img src="{{ asset('web/images/faq.png') }}" alt="not found" class="img-fluid">
                </div>
            </div>
        </div>
    </div>
</section {{-- END FAQ --}} <!---- Faq stop-------------->


@include('web.vnet.footer')

<!-- changeable -->


@include('web.custom.custom-script')

<!-- changeable ends -->

@include('web.vnet.vnet-script')
