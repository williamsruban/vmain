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

    .plans {
        display: -webkit-box;
        display: -ms-flexbox;
        display: flex;
        -webkit-box-pack: justify;
        -ms-flex-pack: justify;
        justify-content: space-between;
        max-width: 970px;
        padding: 30px 30px;
        -webkit-box-sizing: border-box;
        box-sizing: border-box;
        background: #fff;
        border-radius: 20px;
        -webkit-box-shadow: 0px 8px 10px 0px #d8dfeb;
        box-shadow: 0px 8px 10px 0px #d8dfeb;
        -webkit-box-align: center;
        -ms-flex-align: center;
        align-items: center;
        -ms-flex-wrap: wrap;
        flex-wrap: wrap;
    }

    .plans .plan input[type="radio"] {
        position: absolute;
        opacity: 0;
    }

    .plans .plan {
        cursor: pointer;
        width: 48.5%;
    }

    .plans .subplan {
        width: 100.5% !important;
    }

    .plans .plan .plan-content {
        padding: 20px;
        -webkit-box-sizing: border-box;
        box-sizing: border-box;
        border: 2px solid #e1e2e7;
        border-radius: 10px;
        -webkit-transition: -webkit-box-shadow 0.4s;
        transition: -webkit-box-shadow 0.4s;
        -o-transition: box-shadow 0.4s;
        transition: box-shadow 0.4s;
        transition: box-shadow 0.4s, -webkit-box-shadow 0.4s;
        position: relative;
    }

    .plans .plan .plan-content:hover {
        -webkit-box-shadow: 0px 3px 5px 0px #e8e8e8;
        box-shadow: 0px 3px 5px 0px #e8e8e8;
    }

    .plans .plan input[type="radio"]:checked+.plan-content:after {
        content: "";
        position: absolute;
        height: 10px;
        width: 10px;
        background: #216fe0;
        right: 20px;
        top: 20px;
        border-radius: 100%;
        border: 2px solid #fff;
        -webkit-box-shadow: 0px 0px 0px 2px #0066ff;
        box-shadow: 0px 0px 0px 2px #0066ff;
    }

    .plans .plan input[type="radio"]:checked+.plan-content {
        border: 2px solid #216ee0;
        background: #eaf1fe !important;
        -webkit-transition: ease-in 0.3s;
        -o-transition: ease-in 0.3s;
        transition: ease-in 0.3s;
    }

    @media screen and (max-width: 991px) {
        .plans {
            margin: 0 20px;
            -webkit-box-orient: vertical;
            -webkit-box-direction: normal;
            -ms-flex-direction: column;
            flex-direction: column;
            -webkit-box-align: start;
            -ms-flex-align: start;
            align-items: flex-start;
            padding: 40px;
        }

        .plans .plan {
            width: 100%;
        }

        .plan.complete-plan {
            margin-top: 20px;
        }

        .plans .plan input[type="radio"]:checked+.plan-content:after {
            top: 45%;
            -webkit-transform: translate(-50%);
            -ms-transform: translate(-50%);
            transform: translate(-50%);
        }
    }

    @media screen and (max-width: 767px) {
        .plans .plan .plan-content .plan-details {
            width: 60%;
            display: inline-block;
        }
    }

    @media screen and (max-width: 540px) {

        .plans .plan input[type="radio"]:checked+.plan-content:after {
            top: 20px;
            right: 10px;
        }

        .plans .plan .plan-content {
            padding: 20px;
            -webkit-box-orient: vertical;
            -webkit-box-direction: normal;
            -ms-flex-direction: column;
            flex-direction: column;
            -webkit-box-align: baseline;
            -ms-flex-align: baseline;
            align-items: baseline;
        }
    }

    .addon_price {
        FONT-SIZE: 16PX;
        font-weight: 500;
        font-family: 'Poppins';
    }
    .price{
      margin-left: 10px;
    }

    .price .planPrice input[type="radio"]:checked+.price-content{
        background: #FFAD33;
        color: #ffffff !important;
        border-radius: 25px !important;
        -webkit-transition: ease-in 0.3s;
        -o-transition: ease-in 0.3s;
        transition: ease-in 0.3s;
    }
    .price .planPrice input[type="radio"] {
        position: absolute;
        opacity: 0;
    }

    .price .planPrice input[type="radio"]:hover:not(:checked) + .price-content {
        background: #FFAD33;
        color: #ffffff !important;
    }

    .price .planPrice .price-content {
        border: 2px solid #FFAD33;
        background: #ffffff;
        color:#03234d !important;
        font-size: 14px !important;
        border-radius: 4px !important;
        box-shadow: 0px 8px 16px 0px rgba(0, 0, 0, 0.2);
        -webkit-transition: all .3s ease-in;
        transition: all .3s ease-in;
        border-radius: 25px !important;
        padding: 15px 30px;
        font-family: 'Poppins';
        font-weight: 500;
        position: relative;
    }
    .decrease-btn,
    .increase-btn {
        height: 25px !important;
        padding: 0px 10px !important;
    }


    .quantity {
        width: 50px !important;
        height: 25px !important;
        padding: 0px 10px !important;
        margin: 0px 5px !important;
        text-align: center;

    }
    .pricing-web .price_amount {
        font-size: 14px;
    }
</style>
<main class="mainbody-area">
    <div class="container mb-5">
        <div class="card shadow">
            <div class="card-header">
                @foreach ($data->data as $plan)
                    <div class="webtext text-center">
                        <h3 class="text-capitalize mt-5 mb-3"> <strong>Plan </strong>{{ $plan->plan_name }}</h3>
                    </div>
                @endforeach
            </div>
            <div class="card-body">
                <div class="row">
                    @foreach ($data->data as $plan)
                    <div data-planid="{{ $plan->id }}" data-plan_type="{{ $plan->plan_type }}"></div>
                        @if (!empty($plan->serverlocation))
                            <div class="col-md-6">
                                <div class="our_box ">
                                    <div class="right-home-advantages">
                                        <h4 class="heading_padding"> Server locations</h4>
                                        <hr>
                                    </div>

                                    @foreach ($data->data as $plan)
                                        @foreach ($plan->serverlocation as $serverlocation)
                                            <ul class="tecnical_ul_ml">
                                                <li class="justify-content-flex-start circle_icon">
                                                    @if (!empty($serverlocation) && isset($serverlocation))
                                                        <div class="text-black"> Base Country: <span class="text-black"> {{ $serverlocation->base_country }}
                                                                <span>
                                                        </div>
                                                        @if ($serverlocation->server_location_country == null)
                                                            {{ $serverlocation->server_location_country }}
                                                        @else
                                                            <div class="text-black"> Server Location Country:
                                                                <span class="text-black">{{ $serverlocation->server_location_country }}
                                                                    <span>
                                                            </div>
                                                        @endif
                                                        <div class="text-black"> Final Amount: <span class="text-black"> ₹ {{ $serverlocation->final_amount }}
                                                                <span>
                                                        </div>
                                                    @else
                                                        <p class="text-black">No server location information available for this plan.</p>
                                                    @endif
                                                    </span>
                                                </li>
                                            </ul>
                                        @endforeach
                                    @endforeach
                                </div>
                            </div>
                        @endif
                        @if (!empty($allSpecs))
                            <div class="col-md-6 mt-4">
                                <div class="row">
                                    <div class="right-home-advantages">
                                        <h4 class="heading_padding"> Specifications</h4>
                                        <hr>
                                    </div>
                                    {{-- <div class="col-xl-3 col-lg-3 col-md-3 col-sm-3 col-6 p-0 w-40"> --}}
                                    <div class="col-xl-5 col-lg-5 col-md-5 col-sm-5 col-6 p-0 w-40">
                                        <ul class="text-sm text-left p-0">
                                            @foreach ($allSpecs as $spec)
                                                <li class="comparision_border border_bottom p-4 card"
                                                    style="height: 30px;">
                                                    <small>{{ $spec ?? '' }}</small>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                    {{-- <div class="col-xl-9 col-lg-9 col-md-9 col-sm-9 col-6 p-0"> --}}
                                    <div class="col-xl-7 col-lg-7 col-md-7 col-sm-7 col-6 p-0">
                                        @if ($data->data)
                                            <div class="d-flex mr-5">
                                                @foreach ($data->data as $plan)
                                                    <div class="text-center mb-4 w-50">
                                                        {{-- <div class="card comparision_border border_bottom">
                                            <h3 class="text-xl font-semibold mb-2 sticky-plan"
                                                id="forStickyHeaderplan">
                                                {{ $plan->plan_name }}</h3>
                                            <p class="text-gray-500" style="">
                                                {{ $plan->plan_pricing->final_string }}</p>
                                        </div> --}}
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
                                                                                    alt="# " width="20px"
                                                                                    height="20px"></small>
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
                        @endif
                        @if (!empty($plan->plan_pricing))
                            <div class="col-md-6 mt-4 pricing-web">
                                <div style="margin-left:30px;">
                                    <div class="right-home-advantages">
                                        <h4 class="heading_padding"> Billing</h4>
                                        <hr>
                                    </div>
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
                                   @foreach ($data->data as $plan)
                                        <div class="price mb-2">
                                            <div id="planpriceselect">
                                                @foreach ($plan->plan_pricing as $pricing)
                                                    <label class="planPrice basic-plan">
                                                        @if (!empty($pricing) && isset($pricing))
                                                        <input type="radio" name="selectedPlanPriceId" data-pid="{{ $pricing->id }}" />
                                                            <div class="price-content text-center">
                                                                @if ($pricing->billing_cycle_year == null)
                                                                {{ $pricing->Months }}
                                                            @else
                                                                {{ $pricing->billing_cycle_year }}
                                                                Year at
                                                            @endif
                                                            <span class="price_amount">₹{{ $pricing->price }}</span>
                                                            </div>
                                                        @endif
                                                    </label>

                                                @endforeach
                                            </div>
                                            @if (!empty($storedata))
                                                <div class="d-flex storageChangediv mt-3">
                                                    <input type="hidden" name="minimum_storage"
                                                        class="minimum_storage"
                                                        value="{{ $minimum_storage ?? '' }}">
                                                    <input type="hidden" name="maximum_storage"
                                                        class="maximum_storage"
                                                        value="{{ $maximum_storage ?? '' }}">
                                                    <input type="hidden" name="multiple_into"
                                                        class="multiple_into"
                                                        value="{{ $multiple_into ?? '' }}">
                                                    <input type="hidden" name="price_per_unit"
                                                        class="price_per_unit"
                                                        value="{{ $price_per_unit ?? '' }}">
                                                    <p class="text-md" style="margin-right:5px;"> Storage </p>
                                                    <button type="button"
                                                        class="btn btn-primary decrease-btn"><b>-</b></button>
                                                    <input type="number" class="quantity"
                                                        value="{{ $multiple_into ?? '' }}">
                                                    <button type="button"
                                                        class="btn btn-primary increase-btn"><b>+</b></button>
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                        @if (!empty($plan->serverlocation))
                        <div class="col-md-6 mt-4">
                        <div class="webtext text-center mt-4 country_radio">
                            <div class="right-home-advantages">
                                <h4 class="heading_padding"> Change Server Location</h4>
                                <hr>
                            </div>
                            <ul class="float-start">
                                @foreach ($finalServerLocs as $i => $sl)
                                    <li>
                                        <input type="radio" class="country_radio_btn" name="server_location" id="sl{{ $i + 1 }}" <?php echo $sl->server_location_country == $sl->base_country ? 'checked' : ''; ?> data-country="{{ $sl->server_location_country }}" />
                                        <label for="sl{{ $i + 1 }}" style="background-image: url('{{ $sl->flag }}')" title="{{ $sl->server_location_country }}"></label>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                        </div>
                        @endif
                        @if (!empty($plan->addon))
                            <div class="col-12 mt-4">
                                <div style="margin-left:30px;">
                                    <div class="right-home-advantages">
                                        <h4 class="heading_padding"> Addons</h4>
                                        <hr>
                                    </div>
                                    @foreach ($plan->addon as $key => $addons)
                                        @if (!empty($addons) && isset($addons))
                                            @if (isset($addons->subaddons) && is_array($addons->subaddons) && count($addons->subaddons) > 0)
                                                <h5 class="mt-3">{{ $addons->addon }}</h5>
                                                <div class="plans mb-2">
                                                    @foreach ($addons->subaddons as $sub_addon)
                                                        <label class="plan basic-plan"
                                                            for="{{ $sub_addon->addons_name }}">
                                                            @if (!empty($sub_addon) && isset($sub_addon))
                                                                <input type="radio" name="selectAddons" data-addon="{{ $sub_addon->addons_name }}"  id="{{ $sub_addon->addons_name }}" />
                                                                <div class="plan-content mb-2">
                                                                    <span>{{ $sub_addon->addons_name }}</span>
                                                                    <div>
                                                                        <span class="addon_price"> ₹ {{ $sub_addon->addons_price }} For {{ $sub_addon->billing_cycle }}</span>
                                                                    </div>
                                                                </div>
                                                            @endif
                                                        </label>
                                                    @endforeach
                                                </div>
                                            @endif
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>
                <div class="add_to_cart m-10 float-end cursor-pointer"><a
                        class="btnpurchase template-btn  rounded-pill btn-custom-primary">Add to
                        Cart</a>
                </div>
            </div>
        </div>
    </div>
</main>
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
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
        $('.btnpurchase').on('click', function(e) {
            e.preventDefault();
            const selectedCountry = $("input[name='server_location']:checked").data('country');
            const planId = $('[data-planid]').data('planid');
            const selectedPlanPriceId =  $("input[name='selectedPlanPriceId']:checked").data('pid');
            const support = false;
            const plan_type = $('[data-plan_type]').data('plan_type');
            const selectedAddon = $("input[name='selectAddons']:checked").data('addon');
            var selectplanPrice = $('#planpriceselect');
            var planPrice = [];
            selectplanPrice.find('.planPrice').each(function(){
                var priceAmount = $(this).find('.price_amount').text();
                planPrice.push(priceAmount);
            });
            $.ajax({
                url: `{{ route('saveSessionValue') }}`,
                method: 'POST',
                data: {
                    _token: `{{ csrf_token() }}`,
                    selectedCountry: selectedCountry,
                    planId: planId,
                    selectedPlanPriceId: selectedPlanPriceId,
                    support: support,
                    plan_type: plan_type,
                    selectedAddon:selectedAddon,
                    planPrice: JSON.stringify(planPrice),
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
    $(document).ready(function() {
        $('.plan input[type="radio"]').on('click', function() {
            $(this).closest('.plans').find('input[type="radio"]').not(this).prop('checked', false);
        });
    });
    $(document).ready(function() {
        $('.planPrice input[type="radio"]').on('click', function() {
            $(this).closest('.btn-yellow').find('input[type="radio"]').not(this).prop('checked', false);
        });
    });
    /*For total*/
    $(document).ready(function() {

        $(".quantity").on("input", function() {
            var price = $(this).parents('.pricing-web').find('.basicFeaturTab').find('.storageChangediv').find(".price_per_unit").val();
            var quantity = $(this).val();
            var total = price * quantity;
        })
        // Fetch Buttons
        var $buttonPlus = $('.increase-btn');
        var $buttonMin = $('.decrease-btn');

        /*For plus buttons*/
        $buttonPlus.click(function() {
            var $quantity = $(this).parents('.pricing-web').find('.price').find('.storageChangediv').find('.quantity');
            var step_up = $(this).parents('.pricing-web').find('.price').find('.storageChangediv').find('.multiple_into').val();
            var minValue = $(this).parents('.pricing-web').find('.price').find('.storageChangediv').find('.maximum_storage').val();
            $quantity[0].stepUp(step_up);
            $quantity.val(Math.min(parseInt($quantity.val()) + 0, minValue)).trigger('input');

            // Change Billing Value
            var newPrice = $(this).parents('.pricing-web').find('.price_amount');
            var price = $(this).parents('.pricing-web').find('.price').find('.storageChangediv').find(".price_per_unit").val();
            var quantity = $(this).parents('.pricing-web').find('.price').find('.storageChangediv').find(".multiple_into").val();
            var total = price * quantity;
            var billingCycle = $(this).parents('.pricing-web').find('.price_amount').each(function() {

                var oldPrice = $(this).text();
                var newNum = oldPrice.replace(/₹/g, "");
                var finalPrice = parseInt(newNum) + parseInt(total);
                $(this).text('₹'+finalPrice);
            });
            // Disable Button
            if(minValue == $quantity.val()){
                $(this).parents('.pricing-web').find('.price').find('.storageChangediv').find(".increase-btn").prop("disabled", true);
            }else{
                $(this).parents('.pricing-web').find('.price').find('.storageChangediv').find(".decrease-btn").prop("disabled", false);
            }
        });
        /*For Minus buttons*/
        $buttonMin.click(function() {
            var $quantity = $(this).parents('.pricing-web').find('.price').find('.storageChangediv').find('.quantity');
            var step_up = $(this).parents('.pricing-web').find('.price').find('.storageChangediv').find('.multiple_into').val();
            var maxValue = step_up;
            $quantity[0].stepDown(step_up);
            $quantity.val(Math.max(parseInt($quantity.val()) + 0, maxValue)).trigger('input');

            // Change Billing Value

            var newPrice = $(this).parents('.pricing-web').find('.price_amount');
            var price = $(this).parents('.pricing-web').find('.price').find('.storageChangediv').find(".price_per_unit").val();
            var quantity = $(this).parents('.pricing-web').find('.price').find('.storageChangediv').find(".multiple_into").val();
            var total = price * quantity;

            var billingCycle = $(this).parents('.pricing-web').find('.price_amount').each(function() {
                var oldPrice = $(this).text();
                var newNum = oldPrice.replace(/₹/g, "");
                var finalPrice = parseInt(newNum) - parseInt(total);
                $(this).text('₹'+finalPrice);
            });
            // Disable Button
            if(step_up == $quantity.val()){
                $(this).parents('.pricing-web').find('.price').find('.storageChangediv').find(".decrease-btn").prop("disabled", true);
            }else{
                $(this).parents('.pricing-web').find('.price').find('.storageChangediv').find(".increase-btn").prop("disabled", false);
            }

        });
    });
</script>
@include('web.vnet.footer')

<!-- changeable -->
@include('web.custom.custom-link')
@include('web.custom.custom-script')
