<div class="row">
    <div class="col-lg-6 ds-pricing-main mb-4 pricing-web item" data-planid="{{ $plan->id }}"
        data-plan_type="{{ $plan->plan_type }}">
        <div class="ds-pricing-item bg-white shadow rounded-10">
            <a href="{{ url('/client/plan') }}/{{ $plan->id }}" class="plantable-item w-100"
                data-animation-in="fadeInUp" target="_blank">
                <h4 class="px-4 pt-3">{{ $plan->plan_name ?? '' }}</h4>
            </a>
            <hr>
            <div class="row px-4">
                <div class="col-sm-6 basicFeaturTab">
                    <ul class="ds-pricing-list ">
                        <li>
                            <span class="me-3"><i class="fa-solid fa-rocket"></i></span>
                            {{-- core --}}
                            @foreach ($plan->core as $core)
                                <div class="d-flex">
                                    <p class="text-black"><b>Core</b></p>
                                    <p class="text-black ms-3">
                                        {{ $core->no_of_core == null ? '' : $core->no_of_core . ' Core' }}
                                    </p>
                                </div>
                            @endforeach
                        </li>
                        <li>
                            <span class="me-3"><i class="fa-solid fa-database"></i></span>
                            {{-- ram --}}
                            @foreach ($plan->ram as $ram)
                                <div class="d-flex">
                                    <p class="text-black"><b>RAM</b></p>
                                    <p class="text-black ms-3 me-3">
                                        {{ $ram->ram_in_gb == null ? '' : $ram->ram_in_gb . ' GB' }}
                                    </p>


                                </div>

                                {{-- <div class="checkout"> --}}
                                {{-- <p class="price" data-price="21">$21 per month</p>
                            <p class="description">Quantity:</p> --}}

                                {{-- <p class="total">Total: <span id="total">$21</span>
                            </p> --}}
                                {{-- </div> --}}
                            @endforeach
                        </li>
                        @php
                            $storedata = [];
                            foreach ($plan->plan_storage as $store) {
                                $storedata = $store;
                                $minimum_storage = $store->minimum_storage;
                                $maximum_storage = $store->maximum_storage;
                                $multiple_into = $store->multiple_into;
                                $price_per_unit = $store->price_per_unit;
                            }
                        @endphp
                        <li>
                            <span class="me-3"><i class="fa-solid fa-globe"></i></span>
                            {{-- ssd --}}

                            @foreach ($plan->storage_ssd as $storage)
                                <div class="d-flex">
                                    <p class="text-black"><b>Storage</b></p>
                                    <p class="text-black ms-3">
                                        {{ $storage->storage_in_gb == null ? '' : $storage->storage_in_gb . ' GB' }}
                                    </p>
                                    {{-- <button type="button" class="btn btn-primary decrease-btn"><b>-</b></button>
                            <input type="number" class="form-control quantity" value="1" min="1" max="5">
                            <button type="button" class="btn btn-primary increase-btn"><b>+</b></button> --}}

                                </div>

                                @if (!empty($storedata))
                                    <div class="d-flex storageChangediv">
                                        <input type="hidden" name="minimum_storage" class="minimum_storage"
                                            value="{{ $minimum_storage ?? '' }}">
                                        <input type="hidden" name="maximum_storage" class="maximum_storage"
                                            value="{{ $maximum_storage ?? '' }}">
                                        <input type="hidden" name="multiple_into" class="multiple_into"
                                            value="{{ $multiple_into ?? '' }}">
                                        <input type="hidden" name="price_per_unit" class="price_per_unit"
                                            value="{{ $price_per_unit ?? '' }}">
                                        <button type="button" class="btn btn-primary decrease-btn"><b>-</b></button>
                                        <input type="number" class="quantity" value="{{ $multiple_into ?? '' }}">
                                        <button type="button" class="btn btn-primary increase-btn"><b>+</b></button>
                                        {{-- <p class="price" data-price="21">$21 per month</p>
                                <p class="description">Quantity:</p>
                                <p class="total">Total: <span id="total">$21</span></p> --}}
                                    </div>
                                @endif
                            @endforeach
                        </li>
                        {{-- <li>
                    @foreach ($plan->storage_ssd as $storage)

                    @endforeach
                </li> --}}
                    </ul>
                </div>

                <div class="col-sm-6">
                    {{-- specificaion --}}
                    <div class="ds-pricing-list border-left ">
                        @foreach ($plan->specifications as $specification)
                            <p class="text-black mb-2">
                                <span class="me-3"><i class="fa-solid fa-hand-point-right"></i></span>
                                <span>{{ $specification->name ?? '' }}</span>
                            </p>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="row px-4">
                <div class="item-bottom d-flex pricingbox align-items-center flex-wrap mt-2">
                    <div class="col-md-8 col-sm-12 col-12 item-price-amount findServerLocs">
                        @foreach ($plan->serverlocation as $list)
                            <input type="hidden" name="{{ $list->server_location_country ?? '' }}"
                                class="serverlocs {{ $plan->plan_name ?? '' }}"
                                data-value="{{ $list->final_amount ?? '' }}" data-per="{{ $list->percentage ?? '' }}"
                                data-grade="{{ $list->upgrade_downgrade ?? '' }}">
                        @endforeach
                        {{-- <div class="price-middle-box">
                    <div class="pricingbox">
                        <div class="plain">
                            <div class="dropdown">
                                <button class="dropdown-toggle" id="dropdownMenuButton"
                                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    @foreach ($plan->plan_pricing as $key => $billingCycle)
                                        @if ($key == 0)
                                            <li class="dropdown-item"
                                                data-billingtext="{{ $billingCycle->Months ?? '' }}"
                                                data-amount="{{ $billingCycle->price ?? '' }}">
                                                <span class="d-block">
                                                    {{ $billingCycle->Months ?? '' }} at
                                                </span>
                                                <span class="d-block">
                                                    {{ $billingCycle->price ?? '' }} ₹
                                                </span>
                                                <span> + GST</span>
                                            </li>
                                        @endif
                                    @endforeach
                                </button>
                                <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                    @foreach ($plan->plan_pricing as $billingCycle)
                                        <li class="dropdown-item subitems planPrice" per
                                            data-pid="{{ $billingCycle->id ?? '' }}"
                                            data-billingtext="{{ $billingCycle->Months ?? '' }}"
                                            data-amount="{{ $billingCycle->price ?? '' }}">
                                            <span class="d-block">
                                                {{ $billingCycle->Months ?? '' }} at
                                            </span>
                                            <span class="d-block">
                                                {{ $billingCycle->price ?? '' }} ₹
                                            </span>
                                            <span> + GST</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                </div> --}}

                        <div class="price-middle-box">
                            <div class="pricingbox">
                                <div class="plain">
                                    <div class="dropdown" id="planpriceselectbox">
                                        <button class="dropdown-toggle" id="dropdownMenuButton" data-toggle="dropdown"
                                            aria-haspopup="true" aria-expanded="false">
                                            @foreach ($plan->plan_pricing as $key => $billingCycle)
                                                @if ($key == 0)
                                                    <li class="dropdown-item"
                                                        data-billingtext="{{ $billingCycle->Months ?? '' }}"
                                                        data-amount="{{ $billingCycle->price ?? '' }}">
                                                        <span class="d-block">
                                                            {{ $billingCycle->Months ?? '' }}
                                                            at
                                                        </span>
                                                        <span class="d-inline-block price_amount">
                                                            {{ $billingCycle->price ?? '' }} ₹
                                                        </span>
                                                        <span> + GST </span>
                                                    </li>
                                                @endif
                                            @endforeach
                                        </button>
                                        <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                            @foreach ($plan->plan_pricing as $key => $billingCycle)
                                                <li class="dropdown-item subitems planPrice"
                                                    data-pid="{{ $billingCycle->id ?? '' }}"
                                                    data-billingtext="{{ $billingCycle->Months ?? '' }}"
                                                    data-amount="{{ $billingCycle->price ?? '' }}">
                                                    <span class="d-block">
                                                        {{ $billingCycle->Months ?? '' }} at
                                                    </span>
                                                    <span class="d-inline-block price_amount">
                                                        {{ $billingCycle->price ?? '' }} ₹
                                                    </span>
                                                    <span> + GST</span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-12 col-12 purchace-button-vps text-right">
                        <a class="template-btn  rounded-pill btn-custom-primary btnpurchase">Purchase
                            Now</a>
                    </div>


                </div>
            </div>
            <hr>
            <div class="row px-4">
                <div class="col-xl-4 col-lg-12 col-md-4 col-sm-12 col-12">
                    <button class="explore_more">Explore More</button>
                </div>
                <div class="col-xl-8 col-lg-12 col-md-8 col-sm-12 col-12">
                    <div class="box" style="display: none;">
                        <div class="box-inner">
                            <a>
                                <a class="mr-10" href="{{ $client_url ?? '' }}/wishlist/{{ $plan->id ?? '' }}">Save
                                    For
                                    Later</a>
                                <a href="{{ route('download-plan', $plan->id) }}" target="_blank"> Download PDF</a>
                                <span class="dropdown" style="width: 15% !important;">
                                    <a class="mr-10 dropbtn" style="color:black !important;" alt="# ">Send
                                        to</a>
                                    <div class="dropdown-content"
                                        style="background-color: #ffffff !important;top: 28px !important;text-align:left;">
                                        {{-- <a href="https://wa.me/9173839999?text={{ urlencode($App_url . '/client/plan/plan/' . $plan->id) }}" target="_blank"><i class="fa fa-whatsapp mr-2" aria-hidden="true"></i> WhatsApp</a> --}}
                                        <a
                                            href="mailto:shwetaa@vmail.in.net?subject=Send Plan-{{ $plan->id }} Link&body={{ $App_url }}client/plan/{{ $plan->id }}"><i
                                                class="fa fa-envelope" aria-hidden="true" style="color:#ffad03"></i>
                                            Mail</a>
                                        {{-- <a href="javascript:void(0)"
                                            onclick="copyToClipboard('{{ $App_url }}client/plan/{{ $plan->id }}')"><i
                                                class="fa-solid fa-copy  mr-2" style="color:#ffad03"></i> Copy
                                            Link</a> --}}

                                        <a href="javascript:void(0)" class="copy-link"
                                            onclick="copyToClipboard('{{ $App_url }}client/plan/{{ $plan->id }}')"
                                            data-link="{{ $App_url }}client/plan/{{ $plan->id }}"
                                            data-toggle="tooltip" data-placement="bottom" data-container="body"
                                            data-trigger="click" data-html="true" title="Copied">
                                            <i class="fa-solid fa-copy mr-2" style="color:#ffad03"></i>
                                            Copy Link
                                        </a>
                                    </div>
                                </span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
    $(document).ready(function() {
        // Initialize tooltips for all copy links
        $('.copy-link').tooltip({
            trigger: 'manual' // Set to manual to control tooltip display
        });

        // When clicking on the copy link, show tooltip and copy the link to clipboard
        $('.copy-link').on('click', function() {
            var $this = $(this);
            var link = $this.data('link');

            // Copy link to clipboard
            navigator.clipboard.writeText(link).then(function() {
                // Show tooltip after copying
                $this.tooltip('show');

                // Hide tooltip after 2 seconds
                setTimeout(function() {
                    $this.tooltip('hide');
                }, 2000);
            });
        });
    });

    function copyToClipboard(text) {
        // Create a temporary input element
        var tempInput = document.createElement("input");
        tempInput.value = text;
        document.body.appendChild(tempInput);
        tempInput.select();
        document.execCommand("copy");
        document.body.removeChild(tempInput);

        // Change the tooltip text to 'Copied!'
        $('#copy-link').attr('title', 'Copied!').tooltip('show');

        // Reset the tooltip text after a timeout
        setTimeout(function() {
            $('#copy-link').attr('title', 'Copy Link').tooltip('hide');
        }, 2000);
    }
</script>
