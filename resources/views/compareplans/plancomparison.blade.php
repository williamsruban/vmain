{{-- changeable --}}
@include('web.custom.custom-link')
{{-- changeable --}}
@include('web.vnet.vnet-links')
@include('web.vnet.navbar')
<meta content="width=device-width, initial-scale=1" name="viewport" />
<?php
use Illuminate\Support\Env;
$client_url = Env::get('CLIENT_URL');
if (!function_exists('serachSpeci')) {
    function serachSpeci($substring, $array)
    {
        foreach ($array as $key => $item) {
            if (strpos($item->name, $substring) !== false) {
                return $key;
            }
        }
        return false;
    }
}
?>
<style>
    .fixheadplan {
        position: fixed;
        top: 65;
        z-index: 99999999999;
    }
</style>
<main class="mainbody-area">
    <div class="container mb-5">
        @if ($response->success)
            <div class="stkthead stkthead-2">
                <div class="webtext text-center">
                    <h3 class="text-capitalize mt-5 mb-3"> <strong>Plans </strong>Comparison</h3>
                </div>

                <div class="plntbl plntbl_4">
                    <div class="d-flex">
                        <div class="w-25">
                            <div class="plan_heading_first">
                            </div>
                            <div class="fe-2row">
                                <span class="plntbl-pric-mo text-center"></span>

                                <div class="plntbl-price-wrapr">
                                    <span class="plntbl-pric-num plntbl-pric-num-wght500"
                                        data-krsn-plan-price-original="yes" data-krsn-pric-3yr="100"
                                        data-krsn-pric-1yr="200" data-krsn-pric-1mo="500"></span>
                                </div>
                                <span class="plntbl-pric-mo text-center"></span>
                            </div>
                        </div>
                        <div class="w-75">
                            <div class="billing_slider">
                                @foreach ($response->data as $plan)
                                    <div class="w-30">
                                        <div class="plan_heading">
                                            {{ $plan->plan_name }}
                                        </div>
                                        <div class="fe-2row plntbl_border">
                                            @if (!empty($plan->pricing) && isset($plan->pricing[0]))
                                                @if ($plan->pricing[0]->billing_cycle == null)
                                                    <span class="plntbl-pric-mo">{{ $plan->pricing[0]->Months }}</span>
                                                @else
                                                    <span
                                                        class="plntbl-pric-mo text-center">{{ $plan->pricing[0]->billing_cycle }}
                                                        Year at</span>
                                                @endif
                                                <div class="plntbl-price-wrapr">
                                                    <span class="plntbl-pric-num plntbl-pric-num-wght500"
                                                        data-krsn-plan-price-original="yes" data-krsn-pric-3yr="100"
                                                        data-krsn-pric-1yr="200" data-krsn-pric-1mo="500"> ₹
                                                        {{ $plan->pricing[0]->price }}</span>
                                                </div>
                                                {{-- <span class="plntbl-pric-mo text-center">INR</span> --}}
                                                <div class=" add_to_cart m-10"><a
                                                        class="btnpurchase template-btn  rounded-pill btn-custom-primary">Add
                                                        to Cart</a>
                                                </div>
                                            @else
                                                <p>No pricing information available for this plan.</p>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="comparision">
                <div class="row comparision_bg">
                    <h4 class="heading_padding"> Specifications</h4>
                    <div class="col-xl-3 col-lg-3 col-md-3 col-sm-3 col-6 p-0">
                        <ul class="text-sm text-left p-0">
                            @foreach ($allSpecs as $spec)
                                <li class="comparision_border border_bottom p-4 card" style="height: 30px;">
                                    <small>{{ $spec ?? '' }}</small>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="col-xl-9 col-lg-9 col-md-9 col-sm-9 col-6 p-0">
                        @if ($data->data)
                            <div class="d-flex plan_compare_slider mr-5">
                                @foreach ($data->data as $plan)
                                    <div class="text-center mb-4">
                                        <div>
                                            <ul class="text-sm text-center">
                                                @foreach ($allSpecs as $index => $spec)
                                                    @php $temp = serachSpeci($spec, $plan->specifications); @endphp
                                                    @if ($temp !== false)
                                                        <li class="comparision_border border_bottom p-4 border_bottom card"
                                                            style="height: 30px;">
                                                            @php $name = $plan->specifications[$temp]->name; @endphp
                                                            @if (str_contains($name, '-'))
                                                                @php $result = trim(strstr($name, "-"), "-"); @endphp
                                                                <small>{{ $result ?? '' }}</small>
                                                            @else
                                                                <small><img class="ml-80"
                                                                        src="{{ asset('web/vnet/images/green-right.png') }}"
                                                                        alt="# " width="20px"
                                                                        height="20px"></small>
                                                            @endif
                                                        </li>
                                                    @else
                                                        <li class="comparision_border border_bottom p-4 border_bottom card"
                                                            style="height: 30px;">
                                                            <small><img class="ml-80"
                                                                    src="{{ asset('web/vnet/images/red-wrong.png') }}"
                                                                    alt="# " width="20px" height="20px"></small>
                                                        </li>
                                                    @endif
                                                @endforeach
                                            </ul>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-center text-white mx-2">No Plans Found</p>
                        @endif
                    </div>
                </div>
            </div>
            @foreach ($response->features as $feature)
                <div class="comparision">
                    <div class="row comparision_bg">
                        <h4 class="heading_padding">{{ $feature->featured_cat_name }}</h4>
                        <div class="col-xl-3 col-lg-3 col-md-3 col-sm-3 col-6 p-0">
                            <ul class="text-sm text-left p-0">
                                @foreach ($feature->children as $key => $child)
                                    <li class="comparision_border border_bottom p-4 card" style="height: 30px;">
                                        <small>{{ $child->name ?? '' }}</small>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                        <div class="col-xl-9 col-lg-9 col-md-9 col-sm-9 col-6 p-0">
                            @if ($data->data)
                                <div class="d-flex plan_compare_slider mr-5">
                                    @foreach ($response->data as $index => $plan)
                                        <div class="text-center mb-4">
                                            <div>
                                                <ul class="text-sm text-center">
                                                    @foreach ($feature->children as $key => $child)
                                                        @if (in_array($child->id, explode(",",$plan->featured_sub_category)))
                                                            <li class="comparision_border border_bottom p-4 border_bottom card"
                                                                style="height: 30px;">
                                                                <small><img class="ml-80"
                                                                        src="{{ asset('web/vnet/images/green-right.png') }}"
                                                                        alt="# " width="20px"
                                                                        height="20px"></small>
                                                            </li>
                                                        @else
                                                            <li class="comparision_border border_bottom p-4 border_bottom card"
                                                                style="height: 30px;">
                                                                <small><img class="ml-80"
                                                                        src="{{ asset('web/vnet/images/red-wrong.png') }}"
                                                                        alt="# " width="20px" height="20px"></small>
                                                            </li>
                                                        @endif
                                                    @endforeach
                                                </ul>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-center text-white mx-2">No Plans Found</p>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        @endif
    </div>
    </div>
</main>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(window).scroll(function() {
        const scrollPos = $(window).scrollTop();
        if (scrollPos >= 180) {
            $('#forStickyHeader').addClass('fixhead container');
        } else {
            $('#forStickyHeader').removeClass('fixhead container');
        }
    });

    $(window).scroll(function() {
        const scrollPos = $(window).scrollTop();
        if (scrollPos >= 360) {
            $('.forStickyHeaderplan').addClass('fixheadplan');
        } else {
            $('.forStickyHeaderplan').removeClass('fixheadplan');
        }
    });

    $(".headlink").hover(
        function() {
            var hsX = $(this).data("target");
            $(hsX).css("display", "flex");
        },
        function() {
            var hsX = $(this).data("target");
            $(hsX).hide();
        });
    $(document).ready(function() {
        $('.btnpurchase').click(function() {

            const selectedCountry = $("input[name='server_location']:checked").data('country');
            const planId = $(this).closest('.item').data('planid');
            const selectedPlanPriceId = $(this).closest('.item').find('.planPrice').data('pid');
            const support = false;
            const plan_type = $(this).closest('.item').data('plan_type');

            $.ajax({
                url: `{{ route('saveSessionValue') }}`,
                method: 'POST',
                data: {
                    _token: `{{ csrf_token() }}`,
                    selectedCountry: selectedCountry,
                    planId: planId,
                    selectedPlanPriceId: selectedPlanPriceId,
                    support: support,
                    plan_type: plan_type
                },
                success: function(response) {
                    let lastInsertedId = response.lastInsertedId;
                    window.location.href = "{{ $client_url }}/checkout?cartid=" +
                    lastInsertedId  + "&is_login=no";
                },
                error: function(err) {
                    console.log("err=", err.responseText);
                }
            });
        })
    });
    var currentScroll = 1;

    function sPmenu() {
        var crolly = document.getElementById("crolly");
        var screenVisibleWidth = document.documentElement.clientWidth;
        var crollyWidth = crolly.scrollWidth;

        // Calculate the number of times to scroll
        var numScrolls = Math.ceil(crollyWidth / screenVisibleWidth);
        var scrollAmount = screenVisibleWidth - 125;

        // Scroll to the right if not at the end
        if (currentScroll < numScrolls) {
            crolly.scrollTo({
                left: currentScroll * scrollAmount,
                behavior: 'smooth'
            });
            currentScroll++;
        } else {
            // Reset to the beginning if at the end
            currentScroll = 1;
            crolly.scrollTo({
                left: 0,
                behavior: 'smooth'
            });
        }
    }
</script>

{{-- @include('web.vnet.footer')
@include('web.vnet.vnet-script')
@include('web.custom.custom-script') --}}
@include('web.vnet.footer')

<!-- changeable -->
@include('web.custom.custom-link')
@include('web.custom.custom-script')
