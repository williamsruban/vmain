<meta content="width=device-width, initial-scale=1" name="viewport" />
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous">
</script>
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
    @import url('https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap');

    .font_family {
        font-family: 'Poppins';
    }

    * {
        margin: 0px;
        padding: 0px;
        box-sizing: border-box;
        font-family: 'Poppins';
    }

    body {
        padding: 20px;
    }

    div.card {
        padding: 20px;
        border: none;
    }

    div.card-body {
        padding-left: 20px;
        padding-right: 10px;
    }

    div.main {
        /* border: 1px solid black; */
        /* border: 1px solid #7f7f7f;
        height: 99%; */

        /* background-color: #fff; */
        background-clip: border-box;
        border: 1px solid rgba(0, 0, 0, .125);
        border-radius: .25rem;
        height: 99%;
    }

    div.webtext h3 {
        font-size: 45px;
        font-weight: 700;
        color: #232241;
    }

    .right-home-advantages hr {
        width: 60px;
        height: 3px;
        border: none;
        transition: all .5s ease 0s;
        background: #FFAD33;
        margin: 10px 0;
        text-align: left;
        opacity: 1;
    }

    .h4,
    h4 {
        font-size: 1.5rem;
    }

    ul.tecnical_ul_ml li {
        width: 1000px;
        padding: 20px;
        list-style: none;
    }

    .price .planPrice .price-content {
        border: 2px solid #FFAD33;
        background: #ffffff;
        color: #03234d !important;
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

    .price .planPrice input[type="radio"] {
        position: absolute;
        opacity: 0;
    }

    .country_radio ul {
        list-style-type: none;
    }

    .country_radio li {
        display: inline-block;
    }

    .country_radio input[type="radio"][id^="sl"] {
        display: none;
    }

    .country_radio :checked+label {
        border-color: #ddd;
        opacity: 1.0;
        filter: brightness(1.25), contrast(2) !important;
    }

    .country_radio label {
        border: 0px solid #fff;
        padding: 0;
        display: block;
        position: relative;
        margin: 10px;
        cursor: pointer;
        width: 35px;
        height: 25px;
        background-size: cover;
        background-position: -1px;
        opacity: 0.5;
        filter: brightness(2.25), contrast(2);
        object-fit: scale-down;
    }

    .comparision_border {
        border: 1px solid #daeaff !important;
    }

    /* .plans {
        display: -webkit-box;
        display: -ms-flexbox;
        display: flex;
        -webkit-box-pack: justify;
        -ms-flex-pack: justify;
        justify-content: space-between;
        max-width: 970px;
        padding: 20px 30px 30px 30px;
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
    } */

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

    .plans .plan input[type="radio"] {
        position: absolute;
        opacity: 0;
    }

    .addon_price {
        FONT-SIZE: 16PX;
        font-weight: 500;
        font-family: 'Poppins';
    }

    /* #imageServer {
        width: 99px !important;
        height: 50px;
        margin-top: 0px;
        margin-bottom: 0px;
    } */


    /* .main {
        overflow-y: auto;
        transition: height 0.5s;
    }

    @media only screen and (max-height: 768px) {
        .main {
            height: 768px;
            overflow-y: auto;
        }
    }

    @media only screen and (max-height: 1024px) {
        .main {
            height: 1024px;
            overflow-y: auto;
        }
    } */

    /* Add more media queries for different screen sizes */
</style>
@foreach ($data->data as $plan)
    <title>Plan {{ $plan->plan_name }}</title>
@endforeach

{{-- @dd($data->data); --}}

@if (!empty($data->data))
    <div class="container-fluid">
        <div class="col-12">
            <div class="card">
                <div class="main">
                    <div class="card-header">
                        @foreach ($data->data as $plan)
                            <div class="webtext">
                                <table style="width: 100%;">
                                    <tr>
                                        <td><img src="{{ asset('web/vnet/images/logo_vnet.png') }}" alt="Logo"
                                                width="40%"></td>
                                        <td>

                                            <h3
                                                style="margin: 0; text-transform: capitalize; text-align:right; font-size:18px;">
                                                <span>{{ $plan->submenu }} - {{ $plan->plan_name }}</span>
                                                {{-- <strong>Plan</strong> --}}
                                                {{-- {{ $plan->plan_name }} --}}
                                            </h3>
                                        </td>
                                    </tr>
                                </table>


                            </div>
                        @endforeach
                    </div>

                    <div class="card-body">
                        @foreach ($data->data as $plan)
                            <div data-planid="{{ $plan->id }}" data-plan_type="{{ $plan->plan_type }}"></div>
                            {{-- @if (!empty($plan->serverlocation))
                            <div class="d-flex">
                                <div class="our_box">
                                    <div class="right-home-advantages">
                                        <h4 class="heading_padding"> Server locations</h4>
                                        <hr>
                                    </div>

                                    @foreach ($data->data as $plan)
                                        @foreach ($plan->serverlocation as $serverlocation)
                                            <ul class="tecnical_ul_ml"
                                                style="   color: #ffffff !important;  border: 1px solid #ddd !important;
                                            font-size: 14px !important;
                                            border-radius: 4px !important;
                                            box-shadow: 0px 8px 16px 0px rgba(0, 0, 0, 0.2) !important; width:640px !important;">
                                                <li class="justify-content-flex-start circle_icon"
                                                    style="color: #FFAD33;">
                                                    @if (!empty($serverlocation) && isset($serverlocation))
                                                        <div class="text-black"> Base Country: <span class="text-black">
                                                                {{ $serverlocation->base_country }}
                                                                <span>
                                                        </div>
                                                        @if ($serverlocation->server_location_country == null)
                                                            {{ $serverlocation->server_location_country }}
                                                        @else
                                                            <div class="text-black"> Server Location Country:
                                                                <span
                                                                    class="text-black">{{ $serverlocation->server_location_country }}
                                                                </span>
                                                                <span>
                                                                    @foreach ($finalServerLocs as $i => $sl)
                                                                        @if ($serverlocation->server_location_country == $sl->server_location_country)
                                                                            <img src="{{ $sl->flag }}"
                                                                                height="20" width="50"
                                                                                class="mt-3"
                                                                                style="object-fit: contain;">
                                                                        @endif
                                                                    @endforeach
                                                                </span>
                                                            </div>
                                                        @endif
                                                    @else
                                                        <p class="text-black">No server location information available
                                                            for
                                                            this plan.</p>
                                                    @endif
                                                    </span>
                                                </li>
                                            </ul>
                                        @endforeach
                                    @endforeach
                                </div>
                            </div>
                        @endif --}}


                            @if (!empty($allSpecs))
                                {{-- <div>
                                <div class="row">
                                    <div class="right-home-advantages" style="margin-top:15px; margin-bottom:25px;">
                                        <h4 class="heading_padding text-start"> Specifications</h4>
                                        <hr>
                                    </div>

                                    <div class="d-flex" style="display: flex; justify-content: space-between;">
                                        <div class="p-0" style="float: left !important;width: 50% !important;">
                                            <ul class="text-sm text-left p-0">
                                                @foreach ($allSpecs as $spec)
                                                    <li class="comparision_border border_bottom p-3 card"
                                                        style="height: 25px;">
                                                        <small>{{ $spec ?? '' }}</small>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                        <div class="p-0" style=" float: right !important; width: 50% !important;">
                                            @if ($data->data)
                                                <div class="d-flex mr-5">
                                                    @foreach ($data->data as $plan)
                                                        <div class="text-center mb-4">
                                                            <div>
                                                                <ul class="text-sm text-center">
                                                                    @foreach ($allSpecs as $index => $spec)
                                                                        @php $temp = serachSpeci($spec, $plan->specifications); @endphp
                                                                        @if ($temp !== false)
                                                                            <li class="comparision_border border_bottom p-3 border_bottom card"
                                                                                style="height: 25px;">
                                                                                @php $name = $plan->specifications[$temp]->name; @endphp
                                                                                @if (str_contains($name, '-'))
                                                                                    @php $result = trim(strstr($name, "-"), "-"); @endphp
                                                                                    <small>{{ $result ?? '' }}</small>
                                                                                @else
                                                                                    <small><img class="ml-80"
                                                                                            src="{{ asset('web/vnet/images/green-right.png') }}"
                                                                                            alt="# "
                                                                                            width="20px"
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
                            </div> --}}

                                @if (strpos($plan->submenu, 'VPS') == true)
                                    <div>
                                        <div class="row">
                                            <div class="right-home-advantages"
                                                style="margin-top:15px; margin-bottom:25px;">
                                                <h4 class="heading_padding text-start">Specifications</h4>
                                                <hr>
                                            </div>

                                            <table class="table table-bordered" style="width: 90%; margin:auto;">
                                                <tbody>
                                                    <tr>

                                                        <td style="border: 1px solid #daeaff !important; padding:12px;">
                                                            Core</td>


                                                        @foreach ($plan->core as $key => $core)
                                                            <td
                                                                style="border: 1px solid #daeaff !important; padding:12px;">
                                                                {{ $core->no_of_core }} Core</td>
                                                        @endforeach
                                                    </tr>
                                                    <tr>
                                                        <td style="border: 1px solid #daeaff !important; padding:12px;">
                                                            Ram</td>


                                                        @foreach ($plan->ram as $key => $ram)
                                                            <td
                                                                style="border: 1px solid #daeaff !important; padding:12px;">
                                                                {{ $ram->ram_in_gb }} GB</td>
                                                        @endforeach
                                                    </tr>

                                                    <tr>
                                                        <td style="border: 1px solid #daeaff !important; padding:12px;">
                                                            Storage</td>


                                                        @foreach ($plan->plan_storage as $key => $storage)
                                                            <td
                                                                style="border: 1px solid #daeaff !important; padding:12px;">
                                                                @php
                                                                    // Explode the value by a comma to get each storage size
                                                                    $storageValues = explode(
                                                                        ',',
                                                                        $storage->minimum_storage,
                                                                    );
                                                                    $countValues = count($storageValues); // Get total number of storage values
                                                                @endphp

                                                                @foreach ($storageValues as $index => $value)
                                                                    {{ trim($value) }} GB
                                                                    @if ($index < $countValues - 1)
                                                                        , <!-- Add comma if not the last value -->
                                                                    @endif
                                                                @endforeach
                                                            </td>
                                                        @endforeach


                                                    </tr>

                                                    @foreach ($allSpecs as $spec)
                                                        <tr>
                                                            <td
                                                                style="border: 1px solid #daeaff !important; padding:12px;">
                                                                {{ $spec }}</td>
                                                            @foreach ($data->data as $plan)
                                                                @php $temp = serachSpeci($spec, $plan->specifications); @endphp
                                                                <td
                                                                    style="border: 1px solid #daeaff !important; padding:12px;">
                                                                    @if ($temp !== false)
                                                                        @php $name = $plan->specifications[$temp]->name; @endphp
                                                                        @if (str_contains($name, '-'))
                                                                            @php $result = trim(strstr($name, "-"), "-"); @endphp
                                                                            {{ $result }}
                                                                        @else
                                                                            <img src="{{ asset('web/vnet/images/green-right.png') }}"
                                                                                alt="# " width="20px"
                                                                                height="20px">
                                                                        @endif
                                                                    @else
                                                                        <img src="{{ asset('web/vnet/images/red-wrong.png') }}"
                                                                            alt="# " width="20px"
                                                                            height="20px">
                                                                    @endif
                                                                </td>
                                                            @endforeach
                                                        </tr>
                                                    @endforeach

                                                </tbody>
                                            </table>

                                            @if (empty($data->data))
                                                <p class="text-center text-white mx-2">No Plans Found</p>
                                            @endif
                                        </div>
                                    </div>
                                @else
                                    {{-- Check if sumenu not cloud and dedicated server --}}
                                    @if (strpos($plan->submenu, 'Cloud') == false && strpos($plan->submenu, 'Dedicated Server') == false)
                                        <div>
                                            <div class="row">
                                                <div class="right-home-advantages"
                                                    style="margin-top:15px; margin-bottom:25px;">
                                                    <h4 class="heading_padding text-start">Specifications</h4>
                                                    <hr>
                                                </div>

                                                <table class="table table-bordered">
                                                    <thead
                                                        style="border: 1px solid #daeaff !important; width:90%; margin:auto;">
                                                        {{-- <tr>
                                            <th style="border: 1px solid #daeaff !important; padding:12px;">
                                                Specification</th>
                                            <th style="border: 1px solid #daeaff !important; padding:12px;">
                                                Specification</th>
                                            @foreach ($data->data as $plan)
                                                <th class="text-center">{{ $plan->name }}</th>
                                            @endforeach
                                        </tr> --}}
                                                    </thead>
                                                    <tbody>
                                                        @foreach ($allSpecs as $spec)
                                                            <tr>
                                                                <td
                                                                    style="border: 1px solid #daeaff !important; padding:12px;">
                                                                    {{ $spec }}</td>
                                                                @foreach ($data->data as $plan)
                                                                    @php $temp = serachSpeci($spec, $plan->specifications); @endphp
                                                                    <td class="text-center"
                                                                        style="border: 1px solid #daeaff !important; padding:12px;">
                                                                        @if ($temp !== false)
                                                                            @php $name = $plan->specifications[$temp]->name; @endphp
                                                                            @if (str_contains($name, '-'))
                                                                                @php $result = trim(strstr($name, "-"), "-"); @endphp
                                                                                {{ $result }}
                                                                            @else
                                                                                <img src="{{ asset('web/vnet/images/green-right.png') }}"
                                                                                    alt="# " width="20px"
                                                                                    height="20px">
                                                                            @endif
                                                                        @else
                                                                            <img src="{{ asset('web/vnet/images/red-wrong.png') }}"
                                                                                alt="# " width="20px"
                                                                                height="20px">
                                                                        @endif
                                                                    </td>
                                                                @endforeach
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>

                                                @if (empty($data->data))
                                                    <p class="text-center text-white mx-2">No Plans Found</p>
                                                @endif
                                            </div>
                                        </div>
                                    @endif
                                @endif
                            @endif

                            {{-- If Dedicated server than print --}}
                            @if (strpos($plan->submenu, 'Dedicated Server') == true)
                                <div>
                                    <div class="row">
                                        <div class="right-home-advantages" style="margin-top:15px; margin-bottom:25px;">
                                            <h4 class="heading_padding text-start">Specifications</h4>
                                            <hr>
                                        </div>
                                    </div>
                                    <table class="table table-bordered" style="width: 90%; margin:auto;">
                                        <tbody>
                                            <tr>
                                                <td style="border: 1px solid #daeaff !important; padding:12px;">
                                                    Processor</td>

                                                @if (!empty($plan->core))
                                                    @foreach ($plan->core as $item)
                                                        <td style="border: 1px solid #daeaff !important; padding:12px;">
                                                            <span>{{ $item->processor_type ?? '' }}
                                                            </span>
                                                            <span>{{ $item->generation ?? '' }}
                                                            </span><br>
                                                            <strong>{{ $item->no_of_core }}C/{{ $item->total_number_of_threads }}T</strong>
                                                        </td>
                                                    @endforeach
                                                @else
                                                    <td style="border: 1px solid #daeaff !important; padding:12px;">
                                                    </td>
                                                @endif
                                            </tr>
                                            <tr>
                                                <td style="border: 1px solid #daeaff !important; padding:12px;">
                                                    Ram</td>
                                                @if (!empty($plan->ram))
                                                    @foreach ($plan->ram as $key => $ram)
                                                        <td style="border: 1px solid #daeaff !important; padding:12px;">
                                                            {{ $ram->ram_in_gb ?? '' }} GB</td>
                                                    @endforeach
                                                @else
                                                    <td style="border: 1px solid #daeaff !important; padding:12px;">
                                                    </td>
                                                @endif
                                            </tr>

                                            <tr>
                                                <td style="border: 1px solid #daeaff !important; padding:12px;">
                                                    Storage</td>


                                                @if (!empty($plan->storage_ssd))
                                                    @foreach ($plan->storage_ssd as $key => $storage)
                                                        <td style="border: 1px solid #daeaff !important; padding:12px;">
                                                            @php
                                                                // Explode the value by a comma to get each storage size
                                                                $storageValues = explode(',', $storage->storage_in_gb);
                                                                $countValues = count($storageValues); // Get total number of storage values
                                                            @endphp

                                                            @foreach ($storageValues as $index => $value)
                                                                {{ trim($value) ?? '' }} GB
                                                                @if ($index < $countValues - 1)
                                                                    , <!-- Add comma if not the last value -->
                                                                @endif
                                                            @endforeach
                                                        </td>
                                                    @endforeach
                                                @else
                                                    <td style="border: 1px solid #daeaff !important; padding:12px;">
                                                    </td>
                                                @endif
                                            </tr>
                                            <tr>
                                                <td style="border: 1px solid #daeaff !important; padding:12px;">
                                                    Server Speed</td>

                                                @if (!empty($plan->server_speed))
                                                    @foreach ($plan->server_speed as $key => $serverspeed)
                                                        <td style="border: 1px solid #daeaff !important; padding:12px;">
                                                            {{ $serverspeed->plan_server_speed ?? '' }}
                                                            {{ $serverspeed->unit ?? '' }}
                                                        </td>
                                                    @endforeach
                                                @else
                                                    <td style="border: 1px solid #daeaff !important; padding:12px;">
                                                    </td>
                                                @endif

                                            </tr>
                                            <tr>
                                                <td style="border: 1px solid #daeaff !important; padding:12px;">
                                                    Bandwith</td>

                                                @if (!empty($plan->bandwidth))
                                                    @foreach ($plan->bandwidth as $key => $bandwidth)
                                                        <td style="border: 1px solid #daeaff !important; padding:12px;">
                                                            {{ $bandwidth->bandwidth ?? '' }}
                                                            {{ $bandwidth->unit ?? '' }}
                                                        </td>
                                                    @endforeach
                                                @else
                                                    <td style="border: 1px solid #daeaff !important; padding:12px;">
                                                    </td>
                                                @endif

                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            @endif

                            {{-- If Cloud than print --}}
                            @if (strpos($plan->submenu, 'Cloud') == true)
                                <div>
                                    <div class="row">
                                        <div class="right-home-advantages" style="margin-top:15px; margin-bottom:25px;">
                                            <h4 class="heading_padding text-start">Specifications</h4>
                                            <hr>
                                        </div>
                                    </div>
                                    <table class="table table-bordered" style="width: 90%; margin:auto;">
                                        <tbody>
                                            <tr>
                                                <td style="border: 1px solid #daeaff !important; padding:12px;">
                                                    Processor</td>
                                                @foreach ($plan->core as $item)
                                                    <td style="border: 1px solid #daeaff !important; padding:12px;">
                                                        <span>{{ $item->processor_type }}
                                                        </span>
                                                        <span>{{ $item->generation }}
                                                        </span><br>
                                                        <strong>{{ $item->no_of_core }}C/{{ $item->total_number_of_threads }}T</strong>
                                                    </td>
                                                @endforeach
                                            </tr>
                                            <tr>
                                                <td style="border: 1px solid #daeaff !important; padding:12px;">
                                                    Storage</td>
                                                @foreach ($plan->storage_ssd as $key => $storage)
                                                    <td style="border: 1px solid #daeaff !important; padding:12px;">
                                                        @php
                                                            // Explode the value by a comma to get each storage size
                                                            $storageValues = explode(',', $storage->storage_in_gb);
                                                            $countValues = count($storageValues); // Get total number of storage values
                                                        @endphp

                                                        @foreach ($storageValues as $index => $value)
                                                            {{ trim($value) }} GB
                                                            @if ($index < $countValues - 1)
                                                                , <!-- Add comma if not the last value -->
                                                            @endif
                                                        @endforeach
                                                    </td>
                                                @endforeach
                                            </tr>

                                            <tr>
                                                <td style="border: 1px solid #daeaff !important; padding:12px;">
                                                    Ram</td>
                                                @foreach ($plan->ram as $key => $ram)
                                                    <td style="border: 1px solid #daeaff !important; padding:12px;">
                                                        {{ $ram->ram_in_gb }} GB</td>
                                                @endforeach
                                            </tr>


                                            <tr>
                                                <td style="border: 1px solid #daeaff !important; padding:12px;">
                                                    Server Speed</td>
                                                @foreach ($plan->server_speed as $key => $serverspeed)
                                                    <td style="border: 1px solid #daeaff !important; padding:12px;">
                                                        {{ $serverspeed->plan_server_speed }} {{ $serverspeed->unit }}
                                                    </td>
                                                @endforeach
                                            </tr>
                                            <tr>
                                                <td style="border: 1px solid #daeaff !important; padding:12px;">
                                                    Bandwith</td>
                                                @foreach ($plan->bandwidth as $key => $bandwidth)
                                                    <td style="border: 1px solid #daeaff !important; padding:12px;">
                                                        {{ $bandwidth->bandwidth }} {{ $bandwidth->unit }}
                                                    </td>
                                                @endforeach
                                            </tr>
                                            <tr>
                                                <td style="border: 1px solid #daeaff !important; padding:12px;">
                                                    Price (Billed Hourly)</td>

                                                <td style="border: 1px solid #daeaff !important; padding:12px;">
                                                    @foreach ($plan->plan_pricing as $key => $billingCycle)
                                                        @php
                                                            $price = intval($billingCycle->price); // Convert price to an integer
                                                            $months = intval($billingCycle->Months);
                                                            $converMonths = $months * 30;
                                                            $final = $price / $converMonths;
                                                            $totalFinal = $final / 24;
                                                        @endphp

                                                        @if ($loop->last)
                                                            Rs {{ round($totalFinal, 2) }} / Hour
                                                        @else
                                                            Rs {{ round($totalFinal, 2) }} / Hour,
                                                        @endif
                                                    @endforeach
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            @endif

                            @if (!empty($plan->plan_pricing))
                                @if (!empty($plan->serverlocation))
                                    <div class="pricing-web">
                                        <div>
                                            <div class="right-home-advantages">
                                                <h4 class="heading_padding" style="margin-top: 30px;">Billing</h4>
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
                                            {{-- @foreach ($data->data as $plan)
                                        <div class="price mt-5 mb-2">
                                            <div id="planpriceselect">
                                                @foreach ($plan->plan_pricing as $pricing)
                                                    <label class="planPrice basic-plan">
                                                        @if (!empty($pricing) && isset($pricing))
                                                            <input type="radio" name="selectedPlanPriceId"
                                                                data-pid="{{ $pricing->id }}" />
                                                            <div class="price-content text-center">
                                                                @if ($pricing->billing_cycle_year == null)
                                                                    {{ $pricing->Months }}
                                                                @else
                                                                    {{ $pricing->billing_cycle_year }}
                                                                    Year at
                                                                @endif
                                                                <span class="price_amount">{{ $pricing->price }}</span>
                                                            </div>
                                                        @endif
                                                    </label>
                                                @endforeach
                                            </div>
                                            @if (!empty($storedata))
                                                <div class="d-flex storageChangediv mt-3">
                                                    <input type="hidden" name="minimum_storage" class="minimum_storage"
                                                        value="{{ $minimum_storage ?? '' }}">
                                                    <input type="hidden" name="maximum_storage" class="maximum_storage"
                                                        value="{{ $maximum_storage ?? '' }}">
                                                    <input type="hidden" name="multiple_into" class="multiple_into"
                                                        value="{{ $multiple_into ?? '' }}">
                                                    <input type="hidden" name="price_per_unit" class="price_per_unit"
                                                        value="{{ $price_per_unit ?? '' }}">
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach --}}

                                            <table class="table mt-4 mb-0"
                                                style="border: 1px solid #daeaff !important; width:90%; margin:auto;">
                                                <thead>
                                                    <tr>
                                                        <th
                                                            style="border: 1px solid #daeaff !important; padding:12px;">
                                                            Billing
                                                            Cycle</th>
                                                        <th
                                                            style="border: 1px solid #daeaff !important; padding:12px;">
                                                            Price
                                                        </th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($data->data as $plan)
                                                        @php
                                                            $plan->plan_pricing = collect($plan->plan_pricing)->sortBy(
                                                                'billing_cycle_year',
                                                            );
                                                        @endphp
                                                        @foreach ($plan->plan_pricing as $pricing)
                                                            <tr>
                                                                <td class="text-start"
                                                                    style="border: 1px solid #daeaff !important; padding:12px;">
                                                                    @if (!empty($pricing) && isset($pricing))
                                                                        @if ($pricing->billing_cycle_year == null)
                                                                            {{ $pricing->Months }}
                                                                        @else
                                                                            {{ $pricing->billing_cycle_year }} Year
                                                                        @endif
                                                                    @endif
                                                                </td>
                                                                <td class="text-start"
                                                                    style="border: 1px solid #daeaff !important; padding:12px;">
                                                                    <span class="price_amount">Rs
                                                                        {{ $pricing->price }}
                                                                        /-</span>
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    @endforeach
                                                </tbody>
                                            </table>

                                            @if (!empty($storedata))
                                                <div class="d-flex storageChangediv mt-3">
                                                    <input type="hidden" name="minimum_storage"
                                                        class="minimum_storage" value="{{ $minimum_storage ?? '' }}">
                                                    <input type="hidden" name="maximum_storage"
                                                        class="maximum_storage" value="{{ $maximum_storage ?? '' }}">
                                                    <input type="hidden" name="multiple_into" class="multiple_into"
                                                        value="{{ $multiple_into ?? '' }}">
                                                    <input type="hidden" name="price_per_unit"
                                                        class="price_per_unit" value="{{ $price_per_unit ?? '' }}">
                                                </div>
                                            @endif


                                        </div>
                                    </div>
                                @else
                                    <div class="pricing-web">
                                        <div>
                                            <div class="right-home-advantages">
                                                <h4 class="heading_padding">Billing</h4>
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

                                            <table class="table mt-4 mb-2"
                                                style="border: 1px solid #daeaff !important; width:90%; margin:auto;">
                                                <thead>
                                                    <tr>
                                                        <th
                                                            style="border: 1px solid #daeaff !important; padding:12px;">
                                                            Billing
                                                            Cycle</th>
                                                        <th
                                                            style="border: 1px solid #daeaff !important; padding:12px;">
                                                            Price
                                                        </th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($data->data as $plan)
                                                        @php
                                                            $plan->plan_pricing = collect($plan->plan_pricing)->sortBy(
                                                                'billing_cycle_year',
                                                            );
                                                        @endphp
                                                        @foreach ($plan->plan_pricing as $pricing)
                                                            <tr>
                                                                <td class="text-start"
                                                                    style="border: 1px solid #daeaff !important; padding:12px;">
                                                                    @if (!empty($pricing) && isset($pricing))
                                                                        @if ($pricing->billing_cycle_year == null)
                                                                            {{ $pricing->Months }}
                                                                        @else
                                                                            {{ $pricing->billing_cycle_year }} Year
                                                                        @endif
                                                                    @endif
                                                                </td>
                                                                <td class="text-start"
                                                                    style="border: 1px solid #daeaff !important; padding:12px;">
                                                                    <span class="price_amount">Rs
                                                                        {{ $pricing->price }}
                                                                        /-</span>
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    @endforeach
                                                </tbody>
                                            </table>

                                            @if (!empty($storedata))
                                                <div class="d-flex storageChangediv mt-3">
                                                    <input type="hidden" name="minimum_storage"
                                                        class="minimum_storage" value="{{ $minimum_storage ?? '' }}">
                                                    <input type="hidden" name="maximum_storage"
                                                        class="maximum_storage" value="{{ $maximum_storage ?? '' }}">
                                                    <input type="hidden" name="multiple_into" class="multiple_into"
                                                        value="{{ $multiple_into ?? '' }}">
                                                    <input type="hidden" name="price_per_unit"
                                                        class="price_per_unit" value="{{ $price_per_unit ?? '' }}">
                                                </div>
                                            @endif


                                        </div>
                                    </div>
                                @endif
                            @endif

                            {{-- @if (!empty($plan->serverlocation))
                            <div class="mt-0 mb-5">
                                <div class="webtext mt-4 country_radio">
                                    <div>
                                        <div class="right-home-advantages">
                                            <h4 class="heading_padding"> Change Server
                                                Location</h4>
                                            <hr>
                                        </div>
                                        <ul class="float-start
                                            mt-3">
                                            @foreach ($finalServerLocs as $i => $sl)
                                                <li>
                                                    <input type="radio" class="country_radio_btn"
                                                        name="server_location" id="sl{{ $i + 1 }}"
                                                        <?php echo $sl->server_location_country == $sl->base_country ? 'checked' : ''; ?>
                                                        data-country="{{ $sl->server_location_country }}" />
                                                    <label for="sl{{ $i + 1 }}"
                                                        style="background-image: url('{{ $sl->flag }}')"
                                                        title="{{ $sl->server_location_country }}"></label>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        @endif --}}



                            @if (!empty($plan->serverlocation))
                                <div class="mt-2 mb-2">
                                    <div class="webtext country_radio">
                                        <div>
                                            <div class="right-home-advantages">
                                                <h4 class="heading_padding">Server locations</h4>
                                                <hr>
                                            </div>
                                            <ul class="float-start
                                            mt-4"
                                                style="
                                            margin-bottom: 0px;
                                        ">
                                                @foreach ($finalServerLocs as $i => $sl)
                                                    <li>
                                                        <input type="radio" class="country_radio_btn"
                                                            name="server_location" id="sl{{ $i + 1 }}"
                                                            <?php echo $sl->server_location_country == $sl->base_country ? 'checked' : ''; ?>
                                                            data-country="{{ $sl->server_location_country }}" />






                                                        @if ($sl->server_location_country == 'United Kingdom')
                                                            <label for="sl{{ $i + 1 }}"
                                                                style="background-image: url('{{ $sl->flag }}');
                                                       margin:auto;
                                                       width: 35px !important;
                                                       height: 25px !important;"
                                                                title="{{ $sl->server_location_country }}"
                                                                id="imageServer">
                                                            </label>
                                                        @else
                                                            <label for="sl{{ $i + 1 }}"
                                                                style="background-image: url('{{ $sl->flag }}'); margin:auto; width:35px !important; height:25px !important;"
                                                                title="{{ $sl->server_location_country }}"
                                                                id="imageServer"></label>
                                                        @endif
                                                        <label for=""
                                                            style="width: auto; margin-top:0px; margin-bottom:0px; opacity: 1;">{{ $sl->server_location_country }}</label>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <div class="d-none">{{ '' }}</div>
                            @endif
                        @endforeach


                    </div>
                </div>
            </div>

            @if (!empty($plan->addon))
                <div class="card">
                    <div class="main">
                        <div class="card-body">
                            {{-- @if (!empty($plan->serverlocation))
                        <div class="mt-4 mb-5">
                            <div class="webtext mt-4 country_radio">
                                <div>
                                    <div class="right-home-advantages">
                                        <h4 class="heading_padding"> Change Server
                                            Location</h4>
                                        <hr>
                                    </div>
                                    <ul class="float-start
                                            mt-3">
                                        @foreach ($finalServerLocs as $i => $sl)
                                            <li>
                                                <input type="radio" class="country_radio_btn" name="server_location"
                                                    id="sl{{ $i + 1 }}" <?php echo $sl->server_location_country == $sl->base_country ? 'checked' : ''; ?>
                                                    data-country="{{ $sl->server_location_country }}" />
                                                <label for="sl{{ $i + 1 }}"
                                                    style="background-image: url('{{ $sl->flag }}')"
                                                    title="{{ $sl->server_location_country }}"></label>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    @endif --}}


                            {{-- @if (!empty($allSpecs))
                        <div>
                            <div class="row">
                                <div class="right-home-advantages" style="margin-top:30px;">
                                    <h4 class="heading_padding text-start"> Specifications</h4>
                                    <hr>
                                </div>

                                <div class="d-flex" style="display: flex; justify-content: space-between;">
                                    <div class="p-0" style="float: left !important;width: 50% !important;">
                                        <ul class="text-sm text-left p-0">
                                            @foreach ($allSpecs as $spec)
                                                <li class="comparision_border border_bottom p-4 card"
                                                    style="height: 30px;">
                                                    <small>{{ $spec ?? '' }}</small>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                    <div class="p-0" style=" float: right !important; width: 50% !important;">
                                        @if ($data->data)
                                            <div class="d-flex mr-5">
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
                        </div>
                    @endif --}}



                            <div class="col-12">
                                <div>
                                    <div class="right-home-advantages">
                                        <h4 class="heading_padding"> Addons</h4>
                                        <hr>
                                    </div>
                                    {{-- @foreach ($plan->addon as $key => $addons)
                                    @if ($loop->iteration == 1)
                                        @if (!empty($addons) && isset($addons))
                                            @if (isset($addons->subaddons) && is_array($addons->subaddons) && count($addons->subaddons) > 0)
                                                <h5 class="mt-3">{{ ucwords($addons->addon) }}</h5>
                                                <div class="plans mb-2">
                                                    @foreach ($addons->subaddons as $sub_addon)
                                                        <label class="plan basic-plan"
                                                            for="{{ $sub_addon->addons_name }}" style="width: 100%;">
                                                            <input type="radio" name="selectAddons"
                                                                data-addon="{{ $sub_addon->addons_name }}"
                                                                id="{{ $sub_addon->addons_name }}" />
                                                            <div class="plan-content mb-2">
                                                                <span>{{ $sub_addon->addons_name }}</span>
                                                                <div>
                                                                    <span class="addon_price">
                                                                        {{ $sub_addon->addons_price }} For
                                                                        {{ $sub_addon->billing_cycle }}
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </label>
                                                    @endforeach

                                                </div>
                                            @endif
                                        @endif
                                    @endif
                                @endforeach --}}

                                    @foreach ($plan->addon as $key => $addons)
                                        {{-- @if ($loop->iteration == 1) --}}
                                        @if ($loop->iteration = 1 && $loop->iteration <= 3)
                                            @if (!empty($addons) && isset($addons))
                                                @if (isset($addons->subaddons) && is_array($addons->subaddons) && count($addons->subaddons) > 0)
                                                    <h5 class="mt-3">{{ ucwords($addons->addon) }}</h5>

                                                    <table class="table mt-4 mb-5"
                                                        style="border: 1px solid #daeaff !important; width:90%; margin:auto;">
                                                        <thead>
                                                            <tr>
                                                                <th style="border: 1px solid #daeaff !important; padding:12px;"
                                                                    class="bg-secondary text-light">
                                                                    Add-on Name
                                                                </th>
                                                                <th style="border: 1px solid #daeaff !important; padding:12px;"
                                                                    class="bg-secondary text-light">
                                                                    Price
                                                                </th>
                                                                <th style="border: 1px solid #daeaff !important; padding:12px;"
                                                                    class="bg-secondary text-light">
                                                                    Billing Cycle
                                                                </th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @foreach ($addons->subaddons as $sub_addon)
                                                                <tr>
                                                                    <td class="text-start"
                                                                        style="border: 1px solid #daeaff !important; padding:12px;">
                                                                        <label class="plan basic-plan"
                                                                            for="{{ $sub_addon->addons_name }}"
                                                                            style="width: 100%;">

                                                                            <span>{{ ucwords($sub_addon->addons_name) }}</span>
                                                                        </label>
                                                                    </td>
                                                                    <td class="text-start"
                                                                        style="border: 1px solid #daeaff !important; padding:12px;">
                                                                        <span class="addon_price">Rs
                                                                            {{ $sub_addon->addons_price }} /-</span>
                                                                    </td>
                                                                    <td class="text-start"
                                                                        style="border: 1px solid #daeaff !important; padding:12px;">
                                                                        <span>{{ $sub_addon->billing_cycle }}</span>
                                                                    </td>
                                                                </tr>
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                @endif
                                            @endif
                                        @endif
                                    @endforeach


                                </div>
                            </div>


                        </div>
                    </div>
                </div>
            @endif


            @if (!empty($plan->addon))
                <div class="card">
                    <div class="main">
                        <div class="card-body">
                            <div class="col-12">
                                <div>
                                    @foreach ($plan->addon as $key => $addons)
                                        {{-- @if ($loop->iteration != 1 && $loop->iteration <= 3) --}}
                                        @if ($loop->iteration >= 4 && $loop->iteration <= 8)
                                            @if (!empty($addons) && isset($addons))
                                                @if (isset($addons->subaddons) && is_array($addons->subaddons) && count($addons->subaddons) > 0)
                                                    <h5 class="mt-3">{{ ucwords($addons->addon) }}</h5>
                                                    <div class="plans mb-5">
                                                        {{-- @foreach ($addons->subaddons as $sub_addon)
                                                        <label class="plan basic-plan"
                                                            for="{{ $sub_addon->addons_name }}" style="width: 100%;">
                                                            <input type="radio" name="selectAddons"
                                                                data-addon="{{ $sub_addon->addons_name }}"
                                                                id="{{ $sub_addon->addons_name }}" />
                                                            <div class="plan-content mb-2">
                                                                <span>{{ $sub_addon->addons_name }}</span>
                                                                <div>
                                                                    <span class="addon_price">
                                                                        {{ $sub_addon->addons_price }} For
                                                                        {{ $sub_addon->billing_cycle }}
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </label>
                                                    @endforeach --}}

                                                        <table class="table mt-3 mb-3"
                                                            style="border: 1px solid #daeaff !important; width:90%; margin:auto;">
                                                            <thead>
                                                                <tr>
                                                                    <th style="border: 1px solid #daeaff !important; padding:12px;"
                                                                        class="bg-secondary text-light">
                                                                        Add-on Name
                                                                    </th>
                                                                    <th style="border: 1px solid #daeaff !important; padding:12px;"
                                                                        class="bg-secondary text-light">
                                                                        Price
                                                                    </th>
                                                                    <th style="border: 1px solid #daeaff !important; padding:12px;"
                                                                        class="bg-secondary text-light">
                                                                        Billing Cycle
                                                                    </th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                @foreach ($addons->subaddons as $sub_addon)
                                                                    <tr>
                                                                        <td class="text-start"
                                                                            style="border: 1px solid #daeaff !important; padding:12px;">
                                                                            <span>{{ ucwords($sub_addon->addons_name) }}</span>
                                                                        </td>
                                                                        <td class="text-start"
                                                                            style="border: 1px solid #daeaff !important; padding:12px;">
                                                                            <span class="addon_price">Rs
                                                                                {{ $sub_addon->addons_price }}
                                                                                /-</span>
                                                                        </td>
                                                                        <td class="text-start"
                                                                            style="border: 1px solid #daeaff !important; padding:12px;">
                                                                            <span>{{ $sub_addon->billing_cycle }}</span>
                                                                        </td>
                                                                    </tr>
                                                                @endforeach
                                                            </tbody>
                                                        </table>


                                                    </div>
                                                @endif
                                            @endif
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            @if (!empty($plan->addon))
                <div class="card">
                    <div class="main">
                        <div class="card-body">
                            <div class="col-12">
                                <div>
                                    @foreach ($plan->addon as $key => $addons)
                                        {{-- @if ($loop->iteration >= 4 && $loop->iteration <= 7) --}}
                                        @if ($loop->iteration >= 9 && $loop->iteration <= 12)
                                            @if (!empty($addons) && isset($addons))
                                                @if (isset($addons->subaddons) && is_array($addons->subaddons) && count($addons->subaddons) > 0)
                                                    <h5 class="mt-3">{{ ucwords($addons->addon) }}</h5>
                                                    <div class="plans mb-4">
                                                        {{-- @foreach ($addons->subaddons as $sub_addon)
                                                        <label class="plan basic-plan"
                                                            for="{{ $sub_addon->addons_name }}" style="width: 100%;">
                                                            <input type="radio" name="selectAddons"
                                                                data-addon="{{ $sub_addon->addons_name }}"
                                                                id="{{ $sub_addon->addons_name }}" />
                                                            <div class="plan-content mb-2">
                                                                <span>{{ $sub_addon->addons_name }}</span>
                                                                <div>
                                                                    <span class="addon_price">
                                                                        {{ $sub_addon->addons_price }} For
                                                                        {{ $sub_addon->billing_cycle }}
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </label>
                                                    @endforeach --}}

                                                        <table class="table mt-2 mb-4"
                                                            style="border: 1px solid #daeaff !important; width:90%; margin:auto;">
                                                            <thead>
                                                                <tr>
                                                                    <th style="border: 1px solid #daeaff !important; padding:12px;"
                                                                        class="bg-secondary text-light">
                                                                        Add-on Name
                                                                    </th>
                                                                    <th style="border: 1px solid #daeaff !important; padding:12px;"
                                                                        class="bg-secondary text-light">
                                                                        Price
                                                                    </th>
                                                                    <th style="border: 1px solid #daeaff !important; padding:12px;"
                                                                        class="bg-secondary text-light">
                                                                        Billing Cycle
                                                                    </th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                @foreach ($addons->subaddons as $sub_addon)
                                                                    <tr>
                                                                        <td class="text-start"
                                                                            style="border: 1px solid #daeaff !important; padding:12px;">
                                                                            <span>{{ ucwords($sub_addon->addons_name) }}</span>
                                                                        </td>
                                                                        <td class="text-start"
                                                                            style="border: 1px solid #daeaff !important; padding:12px;">
                                                                            <span class="addon_price">Rs
                                                                                {{ $sub_addon->addons_price }}
                                                                                /-</span>
                                                                        </td>
                                                                        <td class="text-start"
                                                                            style="border: 1px solid #daeaff !important; padding:12px;">
                                                                            <span>{{ $sub_addon->billing_cycle }}</span>
                                                                        </td>
                                                                    </tr>
                                                                @endforeach
                                                            </tbody>
                                                        </table>

                                                    </div>
                                                @endif
                                            @endif
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            @if (!empty($plan->addon))
                <div class="card">
                    <div class="main">
                        <div class="card-body">
                            <div class="col-12" style="margin-bottom:-55px;">
                                <div>
                                    @foreach ($plan->addon as $key => $addons)
                                        @if ($loop->iteration >= 13 && $loop->iteration <= 14)
                                            @if (!empty($addons) && isset($addons))
                                                @if (isset($addons->subaddons) && is_array($addons->subaddons) && count($addons->subaddons) > 0)
                                                    <h5 class="mt-3">{{ ucwords($addons->addon) }}</h5>
                                                    <div class="plans mb-5">
                                                        {{-- @foreach ($addons->subaddons as $sub_addon)
                                                        <label class="plan basic-plan"
                                                            for="{{ $sub_addon->addons_name }}" style="width: 100%;">
                                                            <input type="radio" name="selectAddons"
                                                                data-addon="{{ $sub_addon->addons_name }}"
                                                                id="{{ $sub_addon->addons_name }}" />
                                                            <div class="plan-content mb-2">
                                                                <span>{{ $sub_addon->addons_name }}</span>
                                                                <div>
                                                                    <span class="addon_price">
                                                                        {{ $sub_addon->addons_price }} For
                                                                        {{ $sub_addon->billing_cycle }}
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </label>
                                                    @endforeach --}}

                                                        <table class="table mt-3 mb-2"
                                                            style="border: 1px solid #daeaff !important; width:90%; margin:auto;">
                                                            <thead>
                                                                <tr>
                                                                    <th style="border: 1px solid #daeaff !important; padding:12px;"
                                                                        class="bg-secondary text-light">
                                                                        Add-on Name
                                                                    </th>
                                                                    <th style="border: 1px solid #daeaff !important; padding:12px;"
                                                                        class="bg-secondary text-light">
                                                                        Price
                                                                    </th>
                                                                    <th style="border: 1px solid #daeaff !important; padding:12px;"
                                                                        class="bg-secondary text-light">
                                                                        Billing Cycle
                                                                    </th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                @foreach ($addons->subaddons as $sub_addon)
                                                                    <tr>
                                                                        <td class="text-start"
                                                                            style="border: 1px solid #daeaff !important; padding:12px;">
                                                                            <span>{{ ucwords($sub_addon->addons_name) }}</span>
                                                                        </td>
                                                                        <td class="text-start"
                                                                            style="border: 1px solid #daeaff !important; padding:12px;">
                                                                            <span class="addon_price">Rs
                                                                                {{ $sub_addon->addons_price }}
                                                                                /-</span>
                                                                        </td>
                                                                        <td class="text-start"
                                                                            style="border: 1px solid #daeaff !important; padding:12px;">
                                                                            <span>{{ $sub_addon->billing_cycle }}</span>
                                                                        </td>
                                                                    </tr>
                                                                @endforeach
                                                            </tbody>
                                                        </table>

                                                    </div>
                                                @endif
                                            @endif
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            {{-- @if (!empty($plan->addon))
            <div class="card">
                <div class="main">
                    <div class="card-body">
                        <div class="col-12" style="margin-bottom:-50px;">
                            <div>
                                @foreach ($plan->addon as $key => $addons)
                                    @if ($loop->iteration >= 11 && $loop->iteration <= 13)
                                        @if (!empty($addons) && isset($addons))
                                            @if (isset($addons->subaddons) && is_array($addons->subaddons) && count($addons->subaddons) > 0)
                                                <h5 class="mt-3">{{ ucwords($addons->addon) }}</h5>
                                                <div class="plans mb-5">
                                                    @foreach ($addons->subaddons as $sub_addon)
                                                        <label class="plan basic-plan"
                                                            for="{{ $sub_addon->addons_name }}" style="width: 100%;">
                                                            <input type="radio" name="selectAddons"
                                                                data-addon="{{ $sub_addon->addons_name }}"
                                                                id="{{ $sub_addon->addons_name }}" />
                                                            <div class="plan-content mb-2">
                                                                <span>{{ $sub_addon->addons_name }}</span>
                                                                <div>
                                                                    <span class="addon_price">
                                                                        {{ $sub_addon->addons_price }} For
                                                                        {{ $sub_addon->billing_cycle }}
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </label>
                                                    @endforeach

                                                    <table class="table mt-3 mb-2"
                                                        style="border: 1px solid #daeaff !important; width:90%; margin:auto;">
                                                        <thead>
                                                            <tr>
                                                                <th style="border: 1px solid #daeaff !important; padding:12px;"
                                                                    class="bg-secondary text-light">
                                                                    Add-on Name
                                                                </th>
                                                                <th style="border: 1px solid #daeaff !important; padding:12px;"
                                                                    class="bg-secondary text-light">
                                                                    Price
                                                                </th>
                                                                <th style="border: 1px solid #daeaff !important; padding:12px;"
                                                                    class="bg-secondary text-light">
                                                                    Billing Cycle
                                                                </th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @foreach ($addons->subaddons as $sub_addon)
                                                                <tr>
                                                                    <td class="text-start"
                                                                        style="border: 1px solid #daeaff !important; padding:12px;">
                                                                        <span>{{ ucwords($sub_addon->addons_name) }}</span>
                                                                    </td>
                                                                    <td class="text-start"
                                                                        style="border: 1px solid #daeaff !important; padding:12px;">
                                                                        <span class="addon_price">Rs
                                                                            {{ $sub_addon->addons_price }} /-</span>
                                                                    </td>
                                                                    <td class="text-start"
                                                                        style="border: 1px solid #daeaff !important; padding:12px;">
                                                                        <span>{{ $sub_addon->billing_cycle }}</span>
                                                                    </td>
                                                                </tr>
                                                            @endforeach
                                                        </tbody>
                                                    </table>

                                                </div>
                                            @endif
                                        @endif
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif --}}


            @if (count($plan->addon) >= 15)
                @if (!empty($plan->addon))
                    <div class="card">
                        <div class="main">
                            <div class="card-body">
                                @if (!empty($plan->addon))
                                    <div class="col-12" style="margin-bottom:0px;">
                                        <div>
                                            @foreach ($plan->addon as $key => $addons)
                                                @if ($loop->iteration >= 14)
                                                    @if (!empty($addons) && isset($addons))
                                                        @if (isset($addons->subaddons) && is_array($addons->subaddons) && count($addons->subaddons) > 0)
                                                            <h5 class="mt-3">{{ ucwords($addons->addon) }}</h5>
                                                            <div class="plans mb-5">
                                                                {{-- @foreach ($addons->subaddons as $sub_addon)
                                                                <label class="plan basic-plan"
                                                                    for="{{ $sub_addon->addons_name }}"
                                                                    style="width: 100%;">
                                                                    <input type="radio" name="selectAddons"
                                                                        data-addon="{{ $sub_addon->addons_name }}"
                                                                        id="{{ $sub_addon->addons_name }}" />
                                                                    <div class="plan-content mb-2">
                                                                        <span>{{ $sub_addon->addons_name }}</span>
                                                                        <div>
                                                                            <span class="addon_price">
                                                                                {{ $sub_addon->addons_price }} For
                                                                                {{ $sub_addon->billing_cycle }}
                                                                            </span>
                                                                        </div>
                                                                    </div>
                                                                </label>
                                                            @endforeach --}}

                                                                <table class="table mt-3 mb-2"
                                                                    style="border: 1px solid #daeaff !important; width:90%; margin:auto;">
                                                                    <thead>
                                                                        <tr>
                                                                            <th style="border: 1px solid #daeaff !important; padding:12px;"
                                                                                class="bg-secondary text-light">
                                                                                Add-on Name
                                                                            </th>
                                                                            <th style="border: 1px solid #daeaff !important; padding:12px;"
                                                                                class="bg-secondary text-light">
                                                                                Price
                                                                            </th>
                                                                            <th style="border: 1px solid #daeaff !important; padding:12px;"
                                                                                class="bg-secondary text-light">
                                                                                Billing Cycle
                                                                            </th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        @foreach ($addons->subaddons as $sub_addon)
                                                                            <tr>
                                                                                <td class="text-start"
                                                                                    style="border: 1px solid #daeaff !important; padding:12px;">
                                                                                    <span>{{ ucwords($sub_addon->addons_name) }}</span>
                                                                                </td>
                                                                                <td class="text-start"
                                                                                    style="border: 1px solid #daeaff !important; padding:12px;">
                                                                                    <span class="addon_price">Rs
                                                                                        {{ $sub_addon->addons_price }}
                                                                                        /-</span>
                                                                                </td>
                                                                                <td class="text-start"
                                                                                    style="border: 1px solid #daeaff !important; padding:12px;">
                                                                                    <span>{{ $sub_addon->billing_cycle }}</span>
                                                                                </td>
                                                                            </tr>
                                                                        @endforeach
                                                                    </tbody>
                                                                </table>

                                                            </div>
                                                        @endif
                                                    @endif
                                                @endif
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endif
            @endif

        </div>
    </div>
@else
    No Plan Data Found
@endif


{{-- <script>
    // Get the content area
    const contentArea = document.querySelector('.main');

    // Get the page number
    let pageNumber = 1;

    // Function to check if the content overflows
    function checkOverflow() {
        // Get the height of the content area
        const contentHeight = contentArea.offsetHeight;

        // Get the height of the viewport
        const viewportHeight = window.innerHeight;

        // Check if the content overflows
        if (contentHeight > viewportHeight) {
            // Redirect to the next page
            window.location.href = `page-${pageNumber + 1}.html`;
        } else {
            // Resize the content area
            contentArea.style.height = `${viewportHeight}px`;
        }
    }

    // Call the function to check for overflow
    checkOverflow();

    // Add an event listener to the window to check for overflow on resize
    window.addEventListener('resize', checkOverflow);
</script> --}}
