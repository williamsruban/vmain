{{-- @if ($seo !== null)
<x-page-open
title="{{ $name }} | VNET INDIA"
description="{{$seo->desc}}"
image="https://vhmcs-new.vnetindia.in/logo/vnetcompanylogo.png"
url="https://vnetindia.in/"
/>
@else
<x-page-open
title="{{ $name }} | VNET INDIA"
description=""
image="https://vhmcs-new.vnetindia.in/logo/vnetcompanylogo.png"
url="https://vnetindia.in/"
/>
@endif --}}
<!-- changeable -->
@include('web.custom.custom-link')
<!-- changeable -->
@include('web.vnet.vnet-links')
@include('web.vnet.navbar')

<style>
    .search-wrapper {
        display: flex;
        justify-content: center
    }

    body .specifications {
        /* height: 200px; */
        overflow: auto;
        scrollbar-width: thin;
        scrollbar-color: #999 transparent;
    }

    body .plan-card {
        box-shadow: rgba(145, 158, 171, 0.2) 0px 0px 2px 0px, rgba(145, 158, 171, 0.12) 0px 12px 24px -4px;
        border-radius: 11px;
        width: 48%
    }

    .visiting-page-card {
        border-radius: 11px;
        box-shadow: rgba(145, 158, 171, 0.2) 0px 0px 2px 0px, rgba(145, 158, 171, 0.12) 0px 12px 24px -4px;
        padding: 15px;
    }

    .vnet-link {
        color: green;
        font-size: 12px;
        margin-top: 2px;
    }

    body .search-input {
        border: none;
        outline: none;
        border-radius: 0;
        box-shadow: none;
        padding-right: 40px;
        background-color: transparent;
    }

    body .search-input:focus {
        border: none;
        box-shadow: none;
        outline: none;
        background-color: transparent;
    }

    body #search-plan-form {
        background: ghostwhite;
        border-radius: 3px;
        padding: 0px 10px;
    }

    .bg-transparent {
        background-color: transparent;
    }
</style>

<section>
    <div class="container">
        <div class="search-wrapper">
            <div>
                <h4 class="mb-3">Showing result for {{ $plans['query'] ?? '' }}</h4>
                <div>
                    <form id="search-plan-form">
                        <div class="d-flex align-items-center">
                            <input type="text" class="form-control search-input" placeholder="Search..."
                                value="{{ $plans['query'] ?? '' }}">
                            <button type="submit" class="border-0 bg-transparent">
                                <span class="search-icon"><i class="mi mi-search"></i></span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="d-flex my-5 gap-5">
            <div class="col-md-3">
                @if (count($chunked_submenus[0]) > 0)
                    <div>
                        <h5 class="mb-3">Try Visiting These Pages</h5>
                    </div>
                    <div class="d-flex flex-column gap-3">
                            @foreach ($chunked_submenus[0] as $submenu)
                                <div class="visiting-page-card">
                                    <div>
                                        <a href="{{ url("/{$submenu['slug']}") }}"
                                            class="fs-5">{{ $submenu['submenu'] ?? '' }}</a>
                                        <small class="d-block vnet-link">
                                            <i class="mi-shield-fill-check"></i>
                                            {{ url('/') }}
                                        </small>
                                    </div>
                                </div>
                            @endforeach
                    </div>
                @endif
            </div>
            <div class="col-md-6">
                <div>
                    <h5 class="mb-3 fs-3 font-weight-bold">Plans You Might be searching for "{{ $plans['query'] ?? '' }}"</h5>
                </div>
                <div class="d-flex gap-5 flex-wrap">
                    @if (count($plans['data']['plan']) > 0)
                        @foreach ($plans['data']['plan'] as $plan)
                            <div class="py-2 px-3 plan-card w-100">
                                <div class="border-bottom py-3">
                                    <a class="m-0 fs-5"
                                        href="{{ url("/client/plan/{$plan['id']}") }}">{{ $plan['plan_name'] ?? '' }}</a>
                                    {{-- <a class="m-0 fs-5" href="/{{ $plan['slug'] ?? '' }}">{{ $plan['plan_name'] ?? '' }}</a> --}}
                                </div>
                                <div class="py-3 specifications">
                                    @if ($plan['ram'] ?? '')
                                        <p>
                                            <i class="mi-device-ssd-fill"></i>
                                            RAM : {{ $plan['ram']['ram'] ?? '' }}GB
                                        </p>
                                    @endif
                                    @if ($plan['ssd'] ?? '')
                                        <p>
                                            <i class="mi-inboxes-fill"></i>
                                            STORAGE : {{ $plan['ssd']['ssd'] ?? '' }}SSD
                                        </p>
                                    @endif
                                    @if ($plan['specifications'] ?? '')
                                        <div class="d-flex flex-wrap">
                                            @foreach ($plan['specifications'] as $specification)
                                                <p class="m-0 col-md-5">{{ $specification['spec_name'] }}</p>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                                <div class="pb-3 mt-3 d-flex justify-content-end">
                                    <a class="btn-custom-primary py-2 px-3"
                                        href="{{ url("/client/plan/{$plan['id']}") }}">View
                                        Details</a>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div>
                            <h5>No Result Found</h5>
                        </div>
                    @endif

                </div>
            </div>
            <div class="col-md-3">
                @if (count($chunked_submenus[1]) > 0)
                    <div>
                        <h5 class="mb-3">Try Visiting These Pages</h5>
                    </div>
                    <div class="d-flex flex-column gap-3">
                        @foreach ($chunked_submenus[1] as $submenu)
                            <div class="visiting-page-card">
                                <div>
                                    <a href="{{ url("/{$submenu['slug']}") }}"
                                        class="fs-5">{{ $submenu['submenu'] ?? '' }}</a>
                                    <small class="d-block vnet-link">
                                        <i class="mi-shield-fill-check"></i>
                                        {{ url('/') }}
                                    </small>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>

@include('web.vnet.footer')

<!-- changeable -->
@include('web.custom.custom-link')
@include('web.custom.custom-script')

<!-- changeable ends -->

@include('web.vnet.vnet-script')

<script>
    const searchPlanForm = document.getElementById("search-plan-form");
    searchPlanForm.addEventListener("submit", function(e) {
        e.preventDefault();
        let plan = this.querySelector("input").value;
        let searchRoute = "{{ route('search', ['query' => ':plan']) }}";
        window.location.href = searchRoute.replace(':plan', plan);
    });
</script>
