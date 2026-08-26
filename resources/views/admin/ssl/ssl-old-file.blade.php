<?php

use App\Http\Controllers\StaticController;
use App\Models\SSLCertificateFeature;
use App\Models\SSLCertificateSingleContent;

$sliders = StaticController::fetchSliders('SSL', $slug);
$benefits = StaticController::fetchAllContent(new SSLCertificateFeature(), 'BENEFITS', $slug);
$certificates = StaticController::fetchAllContent(new SSLCertificateFeature(), 'CERTIFICATES', $slug);
$dvcertificates = StaticController::fetchAllContent(new SSLCertificateFeature(), 'DVCERTIFICATES', $slug);
$installations = StaticController::fetchAllContent(new SSLCertificateFeature(), 'INSTALLATION', $slug);
$plans = StaticController::fetchAllContent(new SSLCertificateFeature(), 'PLAN', $slug);
$supports = StaticController::fetchAllContent(new SSLCertificateFeature(), 'SUPPORT', $slug);
$anytimes = StaticController::fetchAllContent(new SSLCertificateFeature(), 'ANYTIME', $slug);
$seoData = StaticController::fetchAllContent(new SSLCertificateFeature(), 'SEO', $slug);


?>
<style>
    .popup-link {
        display: flex;
        flex-wrap: wrap;
    }

    .popup-link a {
        background: #333;
        color: #fff;
        padding: 10px 30px;
        border-radius: 5px;
        font-size: 17px;
        cursor: pointer;
        margin: 20px;
        text-decoration: none;
    }

    .popup-container {
        visibility: hidden;
        opacity: 0;
        transition: all 0.3s ease-in-out;
        transform: scale(1.3);
        position: fixed;
        z-index: 1;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(21, 17, 17, 0.61);
        display: flex;
        align-items: center;
    }

    .popup-content {
        background-color: #fefefe;
        margin: auto;
        padding: 20px;
        border: 1px solid #888;
        width: 55%;
    }

    .popup-content p {
        font-size: 17px;
        padding: 10px;
        line-height: 20px;
    }

    .popup-content a.close {
        color: #aaaaaa;
        float: right;
        font-size: 28px;
        font-weight: bold;
        background: none;
        padding: 0;
        margin: 0;
        text-decoration: none;
    }

    .popup-content a.close:hover {
        color: #333;
    }

    .popup-content span:hover,
    .popup-content span:focus {
        color: #000;
        text-decoration: none;
        cursor: pointer;
    }

    .popup-container:target {
        visibility: visible;
        opacity: 1;
        transform: scale(1);
    }

    .popup-container h3 {
        margin: 10px;
    }

    .popup-content .card .form-control {
        height: auto !important;
        font-size: 13px !important;
        border-radius: 3px !important;
    }

    #sortable {
        cursor: move;
    }
</style>
<x-admin-header title="SSL Certificate EDIT" />
<meta name="csrf-token" content="{{ csrf_token() }}">
@include('admin.include.navbar')
@include('admin.include.sidebar')
<div class="main-content">
    <section class="section">
        <div class="accordion" id="accordionExample">
            <h1 class="mb-5">SSL Certificate | {{ $slug ?? '' }}</h1>
            <!-- <div id="sections-container">
                <div id="sortable"> -->
                     {{-- SEO --}}
                     <div class="card shadow">
                        <div class="card-header" id="headingSeo">
                            <h5 class="mb-0">
                                <button class="btn btn-link collapsed" type="button" data-toggle="collapse"
                                    data-target="#collapseSeo" aria-expanded="false" aria-controls="collapseSeo">
                                    SEO
                                </button>
                            </h5>
                        </div>
                        <div id="collapseSeo" class="collapse" aria-labelledby="headingSeo"
                            data-parent="#accordionExample">
                            <div class="card-body">
                                <form method="post" data-id="cid">
                                    <input type="hidden" id="cid" class="cid" value="0" name="cid">
                                    <input type="hidden" name="slug" class="slug" value="{{ $slug ?? '' }}">
                                    @csrf
                                    <div class="card p-2">
                                        <h3>ADD SEO</h3>
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <label for="" class="text-dark"> Title </label>
                                                <input type="text" name="title" id="title" class="form-control title" required>
                                            </div>
                                            <div class="col-lg-6">
                                                <label for="" class="text-dark"> Desc </label>
                                                <textarea name="desc" id="desc" class="form-control desc" required></textarea>
                                            </div>
                                            <div class="col-lg-6">
                                                <label for="" class="text-dark"> Keyword </label>
                                                <input type="text" name="keyword" id="keyword" class="form-control keyword" required>
                                            </div>
                                            <div class="col-lg-2">
                                                <button id="addseo" class="btn btn-primary mt-3 addseo">ADD</button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                                <div  id="showseo" class="row showseo">
                                    @foreach ($seoData as $seo)
                                        <div class="col-lg-3">
                                            <div class="card shadow">
                                                <div class="card-header">
                                                    <a>
                                                        <button data-id="{{$seo->id}}" data-slug="{{$slug}}" id="deleteseobtn" class="btn btn-danger deleteseobtn"><i class="fa fa-trash"></i></button>
                                                    </a>
                                                    <a href="#{{ $seo->id }}"><button data-id="{{$seo->id}}" class="btn btn-primary updbtn"><i
                                                                class="fas fa-edit"></i></button></a>
                                                    {{-- POPUP --}}
                                                    <div id="{{ $seo->id }}" class="popup-container">
                                                        <div class="popup-content">
                                                            <a href="#" class="close">&times;</a>
                                                            <form
                                                                method="post" enctype="multipart/form-data" id="post-form"
                                                                data-id="cid">
                                                                <input type="hidden" id="cid" class="cid"
                                                                    value="{{ $seo->id }}" name="cid">
                                                                    <input type="hidden" name="slug" class="slug" value="{{ $slug ?? '' }}">
                                                                @csrf
                                                                <div class="card p-2">
                                                                    <h3>UPDATE SEO CARD</h3>
                                                                    <div class="row">
                                                                        <div class="col-lg-6">
                                                                            <label for="" class="text-dark"> Title </label>
                                                                            <input type="text" name="title" id="updatetitle" class="form-control updatetitle" value="{{$seo->title ?? ''}}">
                                                                        </div>
                                                                        <div class="col-lg-6">
                                                                            <label for="" class="text-dark"> Desc </label>
                                                                            <textarea name="desc" id="updatedesc" class="form-control updatedesc">{{$seo->desc ?? ''}}</textarea>
                                                                        </div>
                                                                        <div class="col-lg-6">
                                                                            <label for="" class="text-dark"> Keyword </label>
                                                                            <input type="text" name="keyword" id="updatekayword" class="form-control updatekayword" value="{{$seo->keyword ?? ''}}">
                                                                        </div>
                                                                        <div class="col-lg-2">
                                                                            <button id="updateseobtn" data-id="{{ $seo->id }}"  class="btn btn-primary mt-3 updateseobtn">Update</button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                    {{-- End popup --}}

                                                </div>
                                                <div class="card-body">
                                                    <h4>Title : {{ $seo->title }}</h4>
                                                    <p>Desc : {{ $seo->desc }}</p>
                                                    <h6>Keyword : {{ $seo->keyword }}</h6>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Brand or Product --}}
                    <div class="card shadow">
                        <div class="card-header" id="headingSlider">
                            <h5 class="mb-0">
                                <button class="btn btn-link" type="button" data-toggle="collapse"
                                    data-target="#collapseRadio" aria-expanded="false" aria-controls="collapseRadio">
                                    CHOOSE BRAND OR PRODUCT
                                </button>
                            </h5>
                        </div>
                        <div id="collapseRadio" class="collapse" aria-labelledby="headingAboutsec"
                            data-parent="#accordionExample">
                            <div class="card-body">
                                <form id="AddSSLpage" method="post" data-slug ="{{ $slug }}"
                                    enctype="multipart/form-data" id="post-form" data-id="cid">
                                    @csrf
                                    <input type="hidden" id="cid" class="cid" value="{{ $single->id ?? '0' }}"
                                        name="cid">
                                    <input type="hidden" name="slug" class="slug" value="{{ $slug ?? '' }}">
                                    @php
                                        $ssl_page = $single->ssl_page ?? '';
                                    @endphp
                                    <div class="card p-2 showsslpage">
                                        <h3>Choose Page</h3>
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="ssl_page"
                                                        id="brand" value="brand"
                                                        {{ $ssl_page == 'brand' ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="brand">
                                                        Brand
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="ssl_page"
                                                        id="product" value="product"
                                                        {{ $ssl_page == 'product' ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="product">
                                                        Product
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-lg-1">
                                                <button id="addssl_page" class="btn btn-primary mt-3 addssl_page">submit</button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    {{-- @dd($ssl_page); --}}
                    @if ($ssl_page == 'brand')
                        {{-- SLIDER --}}
                        <div class="card shadow ui-state-default sortsection" data-id="1">
                            <div class="card-header" id="headingOne">
                                <h5 class="mb-0">
                                    <button class="btn btn-link" type="button" data-toggle="collapse"
                                        data-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne">
                                        SLIDER
                                    </button>
                                </h5>
                            </div>
                            <div id="collapseOne" class="collapse " aria-labelledby="headingOne"
                                data-parent="#accordionExample">
                                <div class="card-body">
                                    <h4>ADD SLIDER </h4>
                                    <div class="card-wrap">
                                        <form action="{{ url('admin/ssl/add-slider') }}" method="post"
                                            enctype="multipart/form-data" id="post-form" data-id="cid">
                                            <input type="hidden" id="cid" class="cid" value="0"
                                                name="cid">
                                            @foreach ($sliders as $item)
                                                <input type="hidden" id="old_pic" class="old_pic"
                                                    value="{{ $item->pic ?? '' }}" name="old_pic">
                                            @endforeach
                                            @csrf
                                            <input type="hidden" name="slug" value="{{ $slug ?? '' }}">
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col-lg-6">
                                                        <input type="text" name="title" placeholder="Title..."
                                                            class="form-control">
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <textarea name="subtitle" class="form-control" placeholder="sub title ...."></textarea>
                                                    </div>
                                                    <div class="col-lg-6 mt-2">
                                                        <input type="text" name="link"
                                                            placeholder="Button Link URL..." class="form-control">
                                                    </div>
                                                    <div class="col-lg-6 mt-2">
                                                        <input type="file" name="pic" class="form-control">
                                                    </div>
                                                    <div class="col-lg-3 mt-2">
                                                        <input type="color" name="bg_color"
                                                            placeholder="Background Color ...." class="form-control"
                                                            value = "#fff5c0">
                                                    </div>
                                                    <button type="submit" class="btn btn-primary mt-3 mx-3"
                                                        id="submit-btn">SUBMIT</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="col-lg-6">
                                        <h3>ADD SLIDER LIST</h3>
                                        <form action="{{ url('admin/ssl/add-slider-list') }}"
                                            method="post" data-id="cid">
                                            <input type="hidden" id="cid" class="cid"
                                                value="0" name="cid">
                                            <input type="hidden" name="slug"
                                                value="{{ $slug ?? '' }}">
                                            @csrf
                                            <label for="" class="text-dark"> Select Card </label>
                                            <select name="card_id" class="form-control">
                                                @foreach ($sliders as $item)
                                                    <option value="{{ $item->id ?? '' }}">
                                                        {{ $item->title ?? '' }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <input type="text" name="list" class="form-control mt-2"
                                                placeholder="list item...">
                                            <button class="btn btn-primary mt-3">ADD</button>
                                        </form>
                                    </div>
                                </div>
                                <div class="row" id="sortslider">
                                    @foreach ($sliders as $item)
                                        <div class="col-lg-4 col-md-4 col-sm-12">
                                            <div class="card shadow sliderdata" id="{{ $item->id }}">
                                                <div class="card-body">
                                                    <img src="{{ asset('web/images/slider/' . $item->pic) }}"
                                                        class="responsive" alt="" width="200">
                                                    <p>Heading : {{ $item->title }}</p>
                                                    <p>Sub Heading : {{ $item->subtitle }}</p>
                                                    <p>Button Link : <a href="{{ $item->link }}"
                                                            target="_blank">{{ $item->link }}</a></p>
                                                    <h4 class="text-center"><?php echo $item->icon; ?></h4>
                                                    @foreach ($item->Sliderlist as $item)
                                                        <p>
                                                            {{ $item->list }}
                                                            <span class="mx-5">
                                                                <a href="{{ url('admin/ssl/delete-slider-list/' . $item->id) }}"
                                                                    id="custom-a"> <button class="btn btn-danger"><i
                                                                        class="fa fa-trash"></i></button></a>
                                                            </span>
                                                        </p>
                                                        <a href="#{{ $item->list }}"><button
                                                                class="btn btn-primary"><i
                                                                    class="fas fa-edit"></i></button></a>
                                                        {{-- POPUP LIST --}}
                                                        <div id="{{ $item->list }}" class="popup-container">
                                                            <div class="popup-content">
                                                                <a href="#" class="close">&times;</a>
                                                                <form
                                                                    action="{{ url('admin/ssl/add-slider-list') }}"
                                                                    method="post" enctype="multipart/form-data"
                                                                    id="post-form" data-id="cid">
                                                                    <input type="hidden" id="cid"
                                                                        class="cid"
                                                                        value="{{ $item->id }}"
                                                                        name="cid">
                                                                    <input type="hidden" id="title_id"
                                                                        class="title_id"
                                                                        value="{{ $item->title_id }}"
                                                                        name="title_id">
                                                                    <input type="hidden" name="slug"
                                                                        value="{{ $slug ?? '' }}">
                                                                    @csrf
    
                                                                    <div class="card p-2">
                                                                        <h3>UPDATE SLIDER LIST</h3>
                                                                        <div class="row">
                                                                            <div class="col-lg-8">
                                                                                <label for=""
                                                                                    class="text-dark">
                                                                                    list
                                                                                </label>
                                                                                <input type="text"
                                                                                    name="list"
                                                                                    class="form-control"
                                                                                    value="{{ $item->list }}"
                                                                                    required>
                                                                            </div>
                                                                            <div class="col-lg-1">
                                                                                <button
                                                                                    class="btn btn-primary mt-3">Update</button>
                                                                            </div>
                                                                        </div>
    
                                                                    </div>
                                                                </form>
    
                                                            </div>
                                                        </div>
                                                        {{-- End popup LIST --}}
                                                    @endforeach
                                                    <p>Background Color : {{ $item->bg_color }}</p>
                                                    <a href="{{ url('admin/ssl/delete-slider/' . $item->id) }}">
                                                        <button class="btn btn-danger"><i
                                                                class="fa fa-trash"></i></button></a>
    
                                                    <a href="# {{ $item->id }}"><button class="btn btn-primary"><i
                                                                class="fas fa-edit"></i></button></a>
                                                    {{-- POPUP --}}
                                                    <div id=" {{ $item->id }}" class="popup-container">
                                                        <div class="popup-content">
                                                            <a href="#" class="close">&times;</a>
                                                            <form action="{{ url('admin/ssl/add-slider') }}"
                                                                method="post" enctype="multipart/form-data" id="post-form"
                                                                data-id="cid">
                                                                <input type="hidden" id="erp-id" class="erp-id"
                                                                    value="{{ $item->id }}" name="cid">
                                                                <input type="hidden" id="old_pic" class="old_pic"
                                                                    value="{{ $item->pic }}" name="old_pic">
                                                                @csrf
                                                                <input type="hidden" name="slug"
                                                                value="{{ $slug ?? '' }}">
                                                                <div class="card-body banner_card">
                                                                    <div class="row">
                                                                        <input type="hidden"
                                                                            value="{{ $item->id }}">
                                                                        <div class="col-lg-6">
                                                                            <input type="text" name="title"
                                                                                value="{{ $item->title }}"
                                                                                class="form-control">
                                                                        </div>
                                                                        <div class="col-lg-6">
                                                                            <textarea name="subtitle" class="form-control">{{ $item->subtitle }}</textarea>
                                                                        </div>
                                                                        <div class="col-lg-6 mt-2">
                                                                            <input type="text" name="link"
                                                                                value="{{ $item->link }}"
                                                                                class="form-control">
                                                                        </div>
                                                                        <div class="col-lg-6 mt-2">
                                                                            <input type="file" name="pic"
                                                                                class="form-control">
                                                                            <img src="{{ asset('web/images/slider/' . $item->pic) }}"
                                                                                class="responsive" alt=""
                                                                                width="100">
                                                                        </div>
                                                                        <div class="w-25 mt-2">
                                                                            <input type="color" name="bg_color"
                                                                                value="{{ $item->bg_color ?? '' }}"
                                                                                class="form-control">
                                                                        </div>
                                                                        <button type="submit"
                                                                            class="btn btn-primary mt-3 mx-3"
                                                                            id="submit-btn">SUBMIT</button>
                                                                    </div>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                    {{-- End popup --}}
                                                 
                                                </div>
                                                
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        {{-- Benefits of SSL --}}
                        <div class="card shadow">
                            <div class="card-header" id="headingFour">
                                <h5 class="mb-0">
                                    <button class="btn btn-link collapsed" type="button" data-toggle="collapse"
                                        data-target="#collapsebenefits" aria-expanded="false"
                                        aria-controls="collapsebenefits">
                                        BENEFITS OF SSL
                                    </button>
                                </h5>
                            </div>
                            <div id="collapsebenefits" class="collapse" aria-labelledby="headingFour"
                                data-parent="#accordionExample">
                                <div class="card-body">
                                    <form action="{{ url('admin/ssl/update-benefits-heading') }}" method="post">
                                        @csrf
                                        <input type="hidden" name="slug" value="{{ $slug ?? '' }}">
                                        <div class="card p-2">
                                            <label for="" class="text-dark">Default Title </label>
                                            <input type="text" name="title" class="form-control"
                                                value="{{ $single->benefits_title ?? '' }}">

                                            <label for="" class="text-dark">Orange Title</label>
                                            <input type="text" name="orange_title" class="form-control"
                                                value="{{ $single->benefits_orange_title ?? '' }}">

                                            <label for="" class="text-dark"> <b>Sub Title</b> </label>
                                            <textarea name="desc" class="form-control editor">{{ $single->benefits_desc ?? '' }}</textarea>

                                            <button class="btn btn-primary mt-3">Update</button>
                                        </div>
                                    </form>

                                    <form action="{{ url('admin/ssl/add-benefits') }}" method="post" data-id="cid"
                                        enctype="multipart/form-data">
                                        <input type="hidden" id="cid" class="cid" value="0"
                                            name="cid">
                                        @csrf
                                        <input type="hidden" name="slug" value="{{ $slug ?? '' }}">
                                        <div class="card p-2">
                                            <h3>ADD SSL BENEFITS CARD</h3>
                                            <div class="row">

                                                <div class="col-lg-6">
                                                    <label for="" class="text-dark"> Title </label>
                                                    <input type="text" name="title" class="form-control"
                                                        required>
                                                </div>

                                                <div class="col-lg-6">
                                                    <label for="" class="text-dark"> Desc </label>
                                                    <textarea name="desc" class="form-control editor"></textarea>
                                                </div>
                                                <div class="col-lg-6">
                                                    <label for="" class="text-dark"> Upload Image </label>
                                                    <input type="file" name="pic" class="form-control"
                                                        required>
                                                </div>
                                                <div class="col-lg-6">
                                                    <button class="btn btn-primary mt-3">ADD</button>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                    <div class="row" id="sortbenefit">
                                        @foreach ($benefits as $benefit)
                                            <div class="col-lg-4">
                                                <div class="card shadow benefitdata" id="{{ $benefit->id }}">
                                                    <div class="card-header">
                                                        <a
                                                            href="{{ url('admin/ssl/delete-benefits-feature/' . $benefit->id . '/' . $slug) }}">
                                                            <button class="btn btn-danger"><i
                                                                    class="fa fa-trash"></i></button>
                                                        </a>
                                                        <a href="# {{ $benefit->id }}"><button
                                                                class="btn btn-primary"><i
                                                                    class="fas fa-edit"></i></button></a>
                                                        {{-- POPUP --}}
                                                        <div id=" {{ $benefit->id }}" class="popup-container">
                                                            <div class="popup-content">
                                                                <a href="#" class="close">&times;</a>
                                                                <form action="{{ url('admin/ssl/add-benefits') }}"
                                                                    method="post" enctype="multipart/form-data"
                                                                    id="post-form" data-id="cid">
                                                                    <input type="hidden" id="cid"
                                                                        class="cid" value="{{ $benefit->id }}"
                                                                        name="cid">
                                                                    @csrf
                                                                    <input type="hidden" name="slug"
                                                                        value="{{ $slug ?? '' }}">
                                                                    <div class="card p-2">
                                                                        <h3>UPDATE ADD SSL BENEFITS CARD </h3>

                                                                        <div class="row">

                                                                            <div class="col-lg-6">
                                                                                <label for=""
                                                                                    class="text-dark"> Title
                                                                                </label>
                                                                                <input type="text" name="title"
                                                                                    class="form-control"
                                                                                    value="{{ $benefit->title ?? '' }}"
                                                                                    required>
                                                                            </div>

                                                                            <div class="col-lg-6">
                                                                                <label for=""
                                                                                    class="text-dark"> Desc
                                                                                </label>
                                                                                <textarea name="desc" class="form-control editor">{{ $benefit->desc ?? '' }}</textarea>
                                                                            </div>
                                                                            <div class="col-lg-6">
                                                                                <label for=""
                                                                                    class="text-dark">
                                                                                    Upload
                                                                                    Image </label>
                                                                                <input type="file" name="pic"
                                                                                    class="form-control">
                                                                                <img src="{{ asset('web/images/ssl/' . $benefit->pic) }}"
                                                                                    alt="#" width="100">
                                                                            </div>
                                                                            <div class="col-lg-6">
                                                                                <button
                                                                                    class="btn btn-primary mt-3">Update</button>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </form>
                                                            </div>
                                                        </div>
                                                        {{-- End popup --}}
                                                    </div>
                                                    <div class="card-body">
                                                        <h4 class="text-center"> <img
                                                                src="{{ asset('web/images/ssl/' . $benefit->pic) }}"
                                                                alt="#" width="100"></h4>
                                                        <h3>{{ $benefit->title ?? '' }}</h3>
                                                        <p>{{ $benefit->desc ?? '' }}</p>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- AFFORDABLE PRICING --}}
                        <div class="card shadow">
                            <div class="card-header" id="headingTwo">
                                <h5 class="mb-0">
                                    <button class="btn btn-link collapsed" type="button" data-toggle="collapse"
                                        data-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                        AFFORDABLE PRICING
                                    </button>
                                </h5>
                            </div>
                            <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo"
                                data-parent="#accordionExample">
                                <div class="card-body">
                                    <form method="post" id="updatePricingForm">
                                        @csrf
                                        <input type="hidden" name="slug" class="title" value="{{ $slug ?? '' }}">
                                        <div class="card p-2 showprice">
                                            <label for="" class="text-dark">Default Title</label>
                                            <input type="text" name="title" class="form-control title"
                                                value="{{ $single->price_title ?? '' }}">
                                            <label for="" class="text-dark">Orange Title</label>
                                            <input type="text" name="orange_title" class="form-control orange_title"
                                                value="{{ $single->price_orange_title ?? '' }}">
                                            <label for="" class="text-dark"> <b>Sub Title</b> </label>
                                            <textarea name="desc" class="form-control desc">{{ $single->price_desc ?? '' }} </textarea>

                                            <button class="btn btn-primary mt-3">Update</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        {{-- SSL Installation --}}
                        <div class="card shadow">
                            <div class="card-header" id="headingFour">
                                <h5 class="mb-0">
                                    <button class="btn btn-link collapsed" type="button" data-toggle="collapse"
                                        data-target="#sslinstallation" aria-expanded="false"
                                        aria-controls="sslinstallation">
                                        SSL INSTALLATION
                                    </button>
                                </h5>
                            </div>
                            <div id="sslinstallation" class="collapse" aria-labelledby="headingFour"
                                data-parent="#accordionExample">
                                <div class="card-body">
                                    <form action="{{ url('admin/ssl/update-installation-heading') }}" method="post">
                                        @csrf
                                        <input type="hidden" name="slug" value="{{ $slug ?? '' }}">
                                        <div class="card p-2">
                                            <label for="" class="text-dark">Default Title </label>
                                            <input type="text" name="title" class="form-control"
                                                value="{{ $single->ssl_installation_title ?? '' }}">

                                            <label for="" class="text-dark">Orange Title</label>
                                            <input type="text" name="orange_title" class="form-control"
                                                value="{{ $single->ssl_installation_orange_title ?? '' }}">

                                            <label for="" class="text-dark"> <b>Sub Title</b> </label>
                                            <textarea name="desc" class="form-control editor">{{ $single->ssl_installation_desc ?? '' }}</textarea>

                                            <button class="btn btn-primary mt-3">Update</button>
                                        </div>
                                    </form>

                                    <form action="{{ url('admin/ssl/add-installation') }}" method="post"
                                        data-id="cid" enctype="multipart/form-data">
                                        <input type="hidden" id="cid" class="cid" value="0"
                                            name="cid">
                                        @csrf
                                        <input type="hidden" name="slug" value="{{ $slug ?? '' }}">
                                        <div class="card p-2">
                                            <h3>ADD SSL INSTALLATION CARD</h3>
                                            <div class="row">

                                                <div class="col-lg-6">
                                                    <label for="" class="text-dark"> Title </label>
                                                    <input type="text" name="title" class="form-control"
                                                        required>
                                                </div>
                                                <div class="col-lg-6">
                                                    <label for="" class="text-dark"> Desc </label>
                                                    <textarea name="desc" class="form-control editor"></textarea>
                                                </div>
                                                <div class="col-lg-6">
                                                    <label for="" class="text-dark"> Upload Image </label>
                                                    <input type="file" name="pic" class="form-control"
                                                        required>
                                                </div>
                                                <div class="col-lg-6">
                                                    <label for="" class="text-dark"> List </label>
                                                    <textarea name="list" class="form-control"></textarea>
                                                </div>
                                                <div class="col-lg-6">
                                                    <button class="btn btn-primary mt-3">ADD</button>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                    <div class="row" id="sortinstallation">
                                        @foreach ($installations as $installation)
                                            <div class="col-lg-4">
                                                <div class="card shadow installationdata" id="{{ $installation->id }}">
                                                    <div class="card-header">
                                                        <a
                                                            href="{{ url('admin/ssl/delete-installation-feature/' . $installation->id . '/' . $slug) }}">
                                                            <button class="btn btn-danger"><i
                                                                    class="fa fa-trash"></i></button>
                                                        </a>
                                                        <a href="# {{ $installation->id }}"><button
                                                                class="btn btn-primary"><i
                                                                    class="fas fa-edit"></i></button></a>
                                                        {{-- POPUP --}}
                                                        <div id=" {{ $installation->id }}" class="popup-container">
                                                            <div class="popup-content">
                                                                <a href="#" class="close">&times;</a>
                                                                <form
                                                                    action="{{ url('admin/ssl/add-installation') }}"
                                                                    method="post" enctype="multipart/form-data"
                                                                    id="post-form" data-id="cid">
                                                                    <input type="hidden" id="cid"
                                                                        class="cid"
                                                                        value="{{ $installation->id }}"
                                                                        name="cid">
                                                                    @csrf
                                                                    <input type="hidden" name="slug"
                                                                        value="{{ $slug ?? '' }}">
                                                                    <div class="card p-2">
                                                                        <h3>UPDATE INSTALLATION </h3>

                                                                        <div class="row">
                                                                            <div class="col-lg-6">
                                                                                <label for=""
                                                                                    class="text-dark"> Title
                                                                                </label>
                                                                                <input type="text" name="title"
                                                                                    class="form-control"
                                                                                    value="{{ $installation->title ?? '' }}"
                                                                                    required>
                                                                            </div>
                                                                            <div class="col-lg-6">
                                                                                <label for=""
                                                                                    class="text-dark"> List
                                                                                </label>
                                                                                <textarea type="text" name="list" class="form-control" required>{{ $installation->list ?? '' }}</textarea>
                                                                            </div>

                                                                            <div class="col-lg-6">
                                                                                <label for=""
                                                                                    class="text-dark"> Desc
                                                                                </label>
                                                                                <textarea name="desc" class="form-control editor">{{ $installation->desc ?? '' }}</textarea>
                                                                            </div>
                                                                            <div class="col-lg-6">
                                                                                <label for=""
                                                                                    class="text-dark">
                                                                                    Upload
                                                                                    Image </label>
                                                                                <input type="file" name="pic"
                                                                                    class="form-control">
                                                                                <img src="{{ asset('web/images/ssl/' . $installation->pic) }}"
                                                                                    alt="#" width="100">
                                                                            </div>
                                                                            <div class="col-lg-6">
                                                                                <button
                                                                                    class="btn btn-primary mt-3">Update</button>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </form>
                                                            </div>
                                                        </div>
                                                        {{-- End popup --}}
                                                    </div>
                                                    <div class="card-body">
                                                        <h4 class="text-center"> <img
                                                                src="{{ asset('web/images/ssl/' . $installation->pic) }}"
                                                                alt="#" width="100"></h4>
                                                        <h3>{{ $installation->title ?? '' }}</h3>
                                                        <p>{{ $installation->desc ?? '' }}</p>
                                                        <p>{{ $installation->list ?? '' }}</p>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- SSL Certificate --}}
                        <div class="card shadow">
                            <div class="card-header" id="headingFour">
                                <h5 class="mb-0">
                                    <button class="btn btn-link collapsed" type="button" data-toggle="collapse"
                                        data-target="#collapsecertificate" aria-expanded="false"
                                        aria-controls="collapsecertificate">
                                        BUY OUR BEST SSL CERTIFICATE
                                    </button>
                                </h5>
                            </div>
                            <div id="collapsecertificate" class="collapse" aria-labelledby="headingFour"
                                data-parent="#accordionExample">
                                <div class="card-body">
                                    <form action="{{ url('admin/ssl/update-certificate-heading') }}" method="post">
                                        @csrf
                                        <input type="hidden" name="slug" value="{{ $slug ?? '' }}">
                                        <div class="card p-2">
                                            <label for="" class="text-dark">Default Title </label>
                                            <input type="text" name="title" class="form-control"
                                                value="{{ $single->ssl_certificate_title ?? '' }}">

                                            <label for="" class="text-dark">Orange Title</label>
                                            <input type="text" name="orange_title" class="form-control"
                                                value="{{ $single->ssl_certificate_orange_title ?? '' }}">

                                            <label for="" class="text-dark"> <b>Sub Title</b> </label>
                                            <textarea name="desc" class="form-control editor">{{ $single->ssl_certificate_desc ?? '' }}</textarea>

                                            <button class="btn btn-primary mt-3">Update</button>
                                        </div>
                                    </form>

                                    <form action="{{ url('admin/ssl/add-certificate') }}" method="post"
                                        data-id="cid" enctype="multipart/form-data">
                                        <input type="hidden" id="cid" class="cid" value="0"
                                            name="cid">
                                        @csrf
                                        <input type="hidden" name="slug" value="{{ $slug ?? '' }}">
                                        <div class="card p-2">
                                            <h3>ADD Best SSL CERTIFICATE CARD</h3>
                                            <div class="row">

                                                <div class="col-lg-6">
                                                    <label for="" class="text-dark"> Title </label>
                                                    <input type="text" name="title" class="form-control"
                                                        required>
                                                </div>

                                                <div class="col-lg-6">
                                                    <label for="" class="text-dark"> Desc </label>
                                                    <textarea name="desc" class="form-control editor"></textarea>
                                                </div>
                                                <div class="col-lg-6">
                                                    <label for="" class="text-dark"> Upload Image </label>
                                                    <input type="file" name="pic" class="form-control"
                                                        required>
                                                </div>
                                                <div class="col-lg-6">
                                                    <label for="" class="text-dark"> List </label>
                                                    <textarea name="list" class="form-control"></textarea>
                                                </div>
                                                <div class="col-lg-6">
                                                    <button class="btn btn-primary mt-3">ADD</button>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                    <div class="row" id="sortcertificate">
                                        @foreach ($certificates as $certificate)
                                            <div class="col-lg-4">
                                                <div class="card shadow certificatedata" id="{{ $certificate->id }}">
                                                    <div class="card-header">
                                                        <a
                                                            href="{{ url('admin/ssl/delete-certificate-feature/' . $certificate->id . '/' . $slug) }}">
                                                            <button class="btn btn-danger"><i
                                                                    class="fa fa-trash"></i></button>
                                                        </a>
                                                        <a href="# {{ $certificate->id }}"><button
                                                                class="btn btn-primary"><i
                                                                    class="fas fa-edit"></i></button></a>
                                                        {{-- POPUP --}}
                                                        <div id=" {{ $certificate->id }}" class="popup-container">
                                                            <div class="popup-content">
                                                                <a href="#" class="close">&times;</a>
                                                                <form action="{{ url('admin/ssl/add-certificate') }}"
                                                                    method="post" enctype="multipart/form-data"
                                                                    id="post-form" data-id="cid">
                                                                    <input type="hidden" id="cid"
                                                                        class="cid" value="{{ $certificate->id }}"
                                                                        name="cid">
                                                                    @csrf
                                                                    <input type="hidden" name="slug"
                                                                        value="{{ $slug ?? '' }}">
                                                                    <div class="card p-2">
                                                                        <h3>UPDATE ADD WHY WE CHOOSE VNET </h3>

                                                                        <div class="row">
                                                                            <div class="col-lg-6">
                                                                                <label for=""
                                                                                    class="text-dark"> Title
                                                                                </label>
                                                                                <input type="text" name="title"
                                                                                    class="form-control"
                                                                                    value="{{ $certificate->title ?? '' }}"
                                                                                    required>
                                                                            </div>
                                                                            <div class="col-lg-6">
                                                                                <label for=""
                                                                                    class="text-dark"> List
                                                                                </label>
                                                                                <textarea type="text" name="list" class="form-control" required>{{ $certificate->list ?? '' }}</textarea>
                                                                            </div>

                                                                            <div class="col-lg-6">
                                                                                <label for=""
                                                                                    class="text-dark"> Desc
                                                                                </label>
                                                                                <textarea name="desc" class="form-control editor">{{ $certificate->desc ?? '' }}</textarea>
                                                                            </div>
                                                                            <div class="col-lg-6">
                                                                                <label for=""
                                                                                    class="text-dark">
                                                                                    Upload
                                                                                    Image </label>
                                                                                <input type="file" name="pic"
                                                                                    class="form-control">
                                                                                <img src="{{ asset('web/images/ssl/' . $certificate->pic) }}"
                                                                                    alt="#" width="100">
                                                                            </div>
                                                                            <div class="col-lg-6">
                                                                                <button
                                                                                    class="btn btn-primary mt-3">Update</button>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </form>
                                                            </div>
                                                        </div>
                                                        {{-- End popup --}}
                                                    </div>
                                                    <div class="card-body">
                                                        <h4 class="text-center"> <img
                                                                src="{{ asset('web/images/ssl/' . $certificate->pic) }}"
                                                                alt="#" width="100"></h4>
                                                        <h3>{{ $certificate->title ?? '' }}</h3>
                                                        <p>{{ $certificate->desc ?? '' }}</p>
                                                        <p>{{ $certificate->list ?? '' }}</p>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- 24*7-->
                        <div class="card shadow">
                            <div class="card-header" id="headingSix">
                                <h5 class="mb-0">
                                    <button class="btn btn-link collapsed" type="button" data-toggle="collapse"
                                        data-target="#collapseSix" aria-expanded="false" aria-controls="collapseSix">
                                        24*7
                                    </button>
                                </h5>
                            </div>
                            <div id="collapseSix" class="collapse" aria-labelledby="headingSix"
                                data-parent="#accordionExample">
                                <div class="card-body">
                                    <form action="{{ url('admin/ssl/update-support-heading') }}" method="post">
                                        @csrf
                                        <input type="hidden" name="slug" value="{{ $slug ?? '' }}">
                                        <div class="card p-2">
                                            <label for="" class="text-dark">Default Title </label>
                                            <input type="text" name="title" class="form-control"
                                                value="{{ $single->support_title ?? '' }}">

                                            <label for="" class="text-dark">Orange Title</label>
                                            <input type="text" name="orange_title" class="form-control"
                                                value="{{ $single->support_orange_title ?? '' }}">

                                            <label for="" class="text-dark"> <b>Sub Title</b> </label>
                                            <textarea name="desc" class="form-control editor">{{ $single->syupport_desc ?? '' }}</textarea>
                                            <button class="btn btn-primary mt-3">Update</button>
                                        </div>
                                    </form>
                                    <form action="{{ url('admin/ssl/add-anytime-card') }}" method="post"
                                        data-id="cid">
                                        <input type="hidden" id="cid" class="cid" value="0"
                                            name="cid">
                                        @csrf
                                        <input type="hidden" name="slug" value="{{ $slug ?? '' }}">
                                        <div class="card p-2">
                                            <h3>ADD 24*7 CARD</h3>
                                            <a href="https://fontawesome.com/icons" target="_blank">View Icon List</a>
                                            <div class="row">
                                                <div class="col-lg-6">
                                                    <label for="" class="text-dark"> Title </label>
                                                    <input type="text" name="title" class="form-control"
                                                        required>
                                                </div>
                                                <div class="col-lg-6">
                                                    <label for="" class="text-dark"> Icon </label>
                                                    <input type="text" name="icon" class="form-control">
                                                    <a href="https://fontawesome.com/icons" target="_blank">View Icon
                                                        List</a>
                                                </div>
                                                <div class="col-lg-6">
                                                    <label for="" class="text-dark"> Link </label>
                                                    <input type="text" name="link" class="form-control">
                                                </div>
                                                <div class="col-lg-1">
                                                    <button class="btn btn-primary mt-3">ADD</button>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                    <div class="row" id="sortanytime">
                                        @foreach ($anytimes as $anytime)
                                            <div class="col-lg-3">
                                                <div class="card shadow anytimedata" id="{{ $anytime->id }}">
                                                    <div class="card-header">
                                                        <a
                                                            href="{{ url('admin/ssl/delete-ssl-feature/' . $anytime->id . '/' . $slug) }}">
                                                            <button class="btn btn-danger"><i
                                                                    class="fa fa-trash"></i></button>
                                                        </a>
                                                        <a href="#{{ $anytime->title }}"><button
                                                                class="btn btn-primary"><i
                                                                    class="fas fa-edit"></i></button></a>
                                                        {{-- POPUP --}}
                                                        <div id="{{ $anytime->title }}" class="popup-container">
                                                            <div class="popup-content">
                                                                <a href="#" class="close">&times;</a>
                                                                <form action="{{ url('admin/ssl/add-anytime-card') }}"
                                                                    method="post" enctype="multipart/form-data"
                                                                    id="post-form" data-id="cid">
                                                                    <input type="hidden" id="cid"
                                                                        class="cid" value="{{ $anytime->id }}"
                                                                        name="cid">
                                                                    @csrf
                                                                    <input type="hidden" name="slug"
                                                                        value="{{ $slug ?? '' }}">
                                                                    <div class="card p-2">
                                                                        <h3>UPDATE 24*7</h3>
                                                                        <a href="https://fontawesome.com/icons"
                                                                            target="_blank">View Icon List</a>

                                                                        <div class="row">

                                                                            <div class="col-lg-5">
                                                                                <label for=""
                                                                                    class="text-dark"> Title
                                                                                </label>
                                                                                <input type="text" name="title"
                                                                                    class="form-control"
                                                                                    value="{{ $anytime->title }}"
                                                                                    required>
                                                                            </div>
                                                                            <div class="col-lg-6">
                                                                                <label for=""
                                                                                    class="text-dark"> Link
                                                                                </label>
                                                                                <input type="text" name="link"
                                                                                    class="form-control"
                                                                                    value="{{ $anytime->link ?? '' }}">
                                                                            </div>
                                                                            <div class="col-lg-5">
                                                                                <label for=""
                                                                                    class="text-dark"> Icon
                                                                                </label>
                                                                                <input type="text" name="icon"
                                                                                    class="form-control"
                                                                                    value="{{ $anytime->icon }}">
                                                                            </div>
                                                                            <div class="col-lg-3">
                                                                                <button
                                                                                    class="btn btn-primary mt-3">update</button>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </form>
                                                            </div>
                                                        </div>
                                                        {{-- End popup --}}
                                                    </div>
                                                    <div class="card-body">
                                                        <h4 class="text-center"><?php echo $anytime->icon; ?></h4>
                                                        </h4>
                                                        <h3>Title : {{ $anytime->title ?? '' }}</h3>
                                                        <p>Desc : {{ $anytime->desc ?? '' }}</p>
                                                        <p>Link : {{ $anytime->link ?? '' }}</p>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @else
                        {{-- SLIDER --}}
                        <div class="card shadow ui-state-default sortsection" data-id="1">
                            <div class="card-header" id="headingOne">
                                <h5 class="mb-0">
                                    <button class="btn btn-link" type="button" data-toggle="collapse"
                                        data-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne">
                                        SLIDER
                                    </button>
                                </h5>
                            </div>
                            <div id="collapseOne" class="collapse " aria-labelledby="headingOne"
                                data-parent="#accordionExample">
                                <div class="card-body">
                                    <h4>ADD SLIDER </h4>
                                    <div class="card-wrap">
                                        <form action="{{ url('admin/ssl/add-slider') }}" method="post"
                                            enctype="multipart/form-data" id="post-form" data-id="cid">
                                            <input type="hidden" id="cid" class="cid" value="0"
                                                name="cid">
                                            @foreach ($sliders as $item)
                                                <input type="hidden" id="old_pic" class="old_pic"
                                                    value="{{ $item->pic ?? '' }}" name="old_pic">
                                            @endforeach
                                            @csrf
                                            <input type="hidden" name="slug" value="{{ $slug ?? '' }}">
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col-lg-6">
                                                        <input type="text" name="title" placeholder="Title..."
                                                            class="form-control">
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <textarea name="subtitle" class="form-control" placeholder="sub title ...."></textarea>
                                                    </div>
                                                    <div class="col-lg-6 mt-2">
                                                        <input type="text" name="link"
                                                            placeholder="Button Link URL..." class="form-control">
                                                    </div>
                                                    <div class="col-lg-6 mt-2">
                                                        <input type="file" name="pic" class="form-control">
                                                    </div>
                                                    <div class="col-lg-3 mt-2">
                                                        <input type="color" name="bg_color"
                                                            placeholder="Background Color ...." class="form-control"
                                                            value = "#fff5c0">
                                                    </div>
                                                    <button type="submit" class="btn btn-primary mt-3 mx-3"
                                                        id="submit-btn">SUBMIT</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="col-lg-6">
                                        <h3>ADD SLIDER LIST</h3>
                                        <form action="{{ url('admin/ssl/add-slider-list') }}"
                                            method="post" data-id="cid">
                                            <input type="hidden" id="cid" class="cid"
                                                value="0" name="cid">
                                            <input type="hidden" name="slug"
                                                value="{{ $slug ?? '' }}">
                                            @csrf
                                            <label for="" class="text-dark"> Select Card </label>
                                            <select name="card_id" class="form-control">
                                                @foreach ($sliders as $item)
                                                    <option value="{{ $item->id ?? '' }}">
                                                        {{ $item->title ?? '' }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <input type="text" name="list" class="form-control mt-2"
                                                placeholder="list item...">
                                            <button class="btn btn-primary mt-3">ADD</button>
                                        </form>
                                    </div>
                                </div>
                                <div class="row" id="sortslider">
                                    @foreach ($sliders as $item)
                                        <div class="col-lg-4 col-md-4 col-sm-12">
                                            <div class="card shadow sliderdata" id="{{ $item->id }}">
                                                <div class="card-body">
                                                    <img src="{{ asset('web/images/slider/' . $item->pic) }}"
                                                        class="responsive" alt="" width="200">
                                                    <p>Heading : {{ $item->title }}</p>
                                                    <p>Sub Heading : {{ $item->subtitle }}</p>
                                                    <p>Button Link : <a href="{{ $item->link }}"
                                                            target="_blank">{{ $item->link }}</a></p>
                                                    <h4 class="text-center"><?php echo $item->icon; ?></h4>
                                                    @foreach ($item->Sliderlist as $data)
                                                        <p>
                                                            {{ $data->list }}
                                                            <span class="mx-5">
                                                                <a href="{{ url('admin/ssl/delete-slider-list/' . $data->id) }}"
                                                                    id="custom-a"> <button class="btn btn-danger"><i
                                                                        class="fa fa-trash"></i></button></a>
                                                            </span>
                                                        </p>
                                                        <a href="#{{ $data->list }}"><button
                                                                class="btn btn-primary"><i
                                                                    class="fas fa-edit"></i></button></a>
                                                        {{-- POPUP LIST --}}
                                                        <div id="{{ $data->list }}" class="popup-container">
                                                            <div class="popup-content">
                                                                <a href="#" class="close">&times;</a>
                                                                <form
                                                                    action="{{ url('admin/ssl/add-slider-list') }}"
                                                                    method="post" enctype="multipart/form-data"
                                                                    id="post-form" data-id="cid">
                                                                    <input type="hidden" id="cid"
                                                                        class="cid"
                                                                        value="{{ $data->id }}"
                                                                        name="cid">
                                                                    <input type="hidden" id="title_id"
                                                                        class="title_id"
                                                                        value="{{ $data->title_id }}"
                                                                        name="title_id">
                                                                    <input type="hidden" name="slug"
                                                                        value="{{ $slug ?? '' }}">
                                                                    @csrf
    
                                                                    <div class="card p-2">
                                                                        <h3>UPDATE SLIDER LIST</h3>
                                                                        <div class="row">
                                                                            <div class="col-lg-8">
                                                                                <label for=""
                                                                                    class="text-dark">
                                                                                    list
                                                                                </label>
                                                                                <input type="text"
                                                                                    name="list"
                                                                                    class="form-control"
                                                                                    value="{{ $data->list }}"
                                                                                    required>
                                                                            </div>
                                                                            <div class="col-lg-1">
                                                                                <button
                                                                                    class="btn btn-primary mt-3">Update</button>
                                                                            </div>
                                                                        </div>
    
                                                                    </div>
                                                                </form>
    
                                                            </div>
                                                        </div>
                                                        {{-- End popup LIST --}}
                                                    @endforeach
                                                    <p>Background Color : {{ $item->bg_color }}</p>
                                                    <a href="{{ url('admin/ssl/delete-slider/' . $item->id) }}">
                                                        <button class="btn btn-danger"><i
                                                                class="fa fa-trash"></i></button></a>
    
                                                    <a href="# {{ $item->id }}"><button class="btn btn-primary"><i
                                                                class="fas fa-edit"></i></button></a>
                                                    {{-- POPUP --}}
                                                    <div id=" {{ $item->id }}" class="popup-container">
                                                        <div class="popup-content">
                                                            <a href="#" class="close">&times;</a>
                                                            <form action="{{ url('admin/ssl/slider') }}"
                                                                method="post" enctype="multipart/form-data" id="post-form"
                                                                data-id="cid">
                                                                <input type="hidden" id="erp-id" class="erp-id"
                                                                    value="{{ $item->id }}" name="cid">
                                                                <input type="hidden" id="old_pic" class="old_pic"
                                                                    value="{{ $item->pic }}" name="old_pic">
                                                                @csrf
                                                                <div class="card-body banner_card">
                                                                    <div class="row">
                                                                        <input type="hidden"
                                                                            value="{{ $item->id }}">
                                                                        <div class="col-lg-6">
                                                                            <input type="text" name="title"
                                                                                value="{{ $item->title }}"
                                                                                class="form-control">
                                                                        </div>
                                                                        <div class="col-lg-6">
                                                                            <textarea name="subtitle" class="form-control">{{ $item->subtitle }}</textarea>
                                                                        </div>
                                                                        <div class="col-lg-6 mt-2">
                                                                            <input type="text" name="link"
                                                                                value="{{ $item->link }}"
                                                                                class="form-control">
                                                                        </div>
                                                                        <div class="col-lg-6 mt-2">
                                                                            <input type="file" name="pic"
                                                                                class="form-control">
                                                                            <img src="{{ asset('web/images/slider/' . $item->pic) }}"
                                                                                class="responsive" alt=""
                                                                                width="100">
                                                                        </div>
                                                                        <div class="w-25 mt-2">
                                                                            <input type="color" name="bg_color"
                                                                                value="{{ $item->bg_color ?? '' }}"
                                                                                class="form-control">
                                                                        </div>
                                                                        <button type="submit"
                                                                            class="btn btn-primary mt-3 mx-3"
                                                                            id="submit-btn">SUBMIT</button>
                                                                    </div>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                    {{-- End popup --}}
                                                 
                                                </div>
                                                
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        {{-- Benefits of SSL --}}
                        <div class="card shadow">
                            <div class="card-header" id="headingFour">
                                <h5 class="mb-0">
                                    <button class="btn btn-link collapsed" type="button" data-toggle="collapse"
                                        data-target="#collapsebenefits" aria-expanded="false"
                                        aria-controls="collapsebenefits">
                                        BENEFITS OF SSL
                                    </button>
                                </h5>
                            </div>
                            <div id="collapsebenefits" class="collapse" aria-labelledby="headingFour"
                                data-parent="#accordionExample">
                                <div class="card-body">
                                    <form action="{{ url('admin/ssl/update-benefits-heading') }}" method="post">
                                        @csrf
                                        <input type="hidden" name="slug" value="{{ $slug ?? '' }}">
                                        <div class="card p-2">
                                            <label for="" class="text-dark">Default Title </label>
                                            <input type="text" name="title" class="form-control"
                                                value="{{ $single->benefits_title ?? '' }}">

                                            <label for="" class="text-dark">Orange Title</label>
                                            <input type="text" name="orange_title" class="form-control"
                                                value="{{ $single->benefits_orange_title ?? '' }}">

                                            <label for="" class="text-dark"> <b>Sub Title</b> </label>
                                            <textarea name="desc" class="form-control editor">{{ $single->benefits_desc ?? '' }}</textarea>

                                            <button class="btn btn-primary mt-3">Update</button>
                                        </div>
                                    </form>

                                    <form action="{{ url('admin/ssl/add-benefits') }}" method="post" data-id="cid"
                                        enctype="multipart/form-data">
                                        <input type="hidden" id="cid" class="cid" value="0"
                                            name="cid">
                                        @csrf
                                        <input type="hidden" name="slug" value="{{ $slug ?? '' }}">
                                        <div class="card p-2">
                                            <h3>ADD SSL BENEFITS CARD</h3>
                                            <div class="row">

                                                <div class="col-lg-6">
                                                    <label for="" class="text-dark"> Title </label>
                                                    <input type="text" name="title" class="form-control"
                                                        required>
                                                </div>

                                                <div class="col-lg-6">
                                                    <label for="" class="text-dark"> Desc </label>
                                                    <textarea name="desc" class="form-control editor"></textarea>
                                                </div>
                                                <div class="col-lg-6">
                                                    <label for="" class="text-dark"> Upload Image </label>
                                                    <input type="file" name="pic" class="form-control"
                                                        required>
                                                </div>
                                                <div class="col-lg-6">
                                                    <button class="btn btn-primary mt-3">ADD</button>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                    <div class="row" id="sortbenefit">
                                        @foreach ($benefits as $benefit)
                                            <div class="col-lg-4">
                                                <div class="card shadow benefitdata" id="{{ $benefit->id }}">
                                                    <div class="card-header">
                                                        <a
                                                            href="{{ url('admin/ssl/delete-benefits-feature/' . $benefit->id . '/' . $slug) }}">
                                                            <button class="btn btn-danger"><i
                                                                    class="fa fa-trash"></i></button>
                                                        </a>
                                                        <a href="# {{ $benefit->id }}"><button
                                                                class="btn btn-primary"><i
                                                                    class="fas fa-edit"></i></button></a>
                                                        {{-- POPUP --}}
                                                        <div id=" {{ $benefit->id }}" class="popup-container">
                                                            <div class="popup-content">
                                                                <a href="#" class="close">&times;</a>
                                                                <form action="{{ url('admin/ssl/add-benefits') }}"
                                                                    method="post" enctype="multipart/form-data"
                                                                    id="post-form" data-id="cid">
                                                                    <input type="hidden" id="cid"
                                                                        class="cid" value="{{ $benefit->id }}"
                                                                        name="cid">
                                                                    @csrf
                                                                    <input type="hidden" name="slug"
                                                                        value="{{ $slug ?? '' }}">
                                                                    <div class="card p-2">
                                                                        <h3>UPDATE ADD SSL BENEFITS CARD </h3>

                                                                        <div class="row">

                                                                            <div class="col-lg-6">
                                                                                <label for=""
                                                                                    class="text-dark"> Title
                                                                                </label>
                                                                                <input type="text" name="title"
                                                                                    class="form-control"
                                                                                    value="{{ $benefit->title ?? '' }}"
                                                                                    required>
                                                                            </div>

                                                                            <div class="col-lg-6">
                                                                                <label for=""
                                                                                    class="text-dark"> Desc
                                                                                </label>
                                                                                <textarea name="desc" class="form-control editor">{{ $benefit->desc ?? '' }}</textarea>
                                                                            </div>
                                                                            <div class="col-lg-6">
                                                                                <label for=""
                                                                                    class="text-dark">
                                                                                    Upload
                                                                                    Image </label>
                                                                                <input type="file" name="pic"
                                                                                    class="form-control">
                                                                                <img src="{{ asset('web/images/ssl/' . $benefit->pic) }}"
                                                                                    alt="#" width="100">
                                                                            </div>
                                                                            <div class="col-lg-6">
                                                                                <button
                                                                                    class="btn btn-primary mt-3">Update</button>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </form>
                                                            </div>
                                                        </div>
                                                        {{-- End popup --}}
                                                    </div>
                                                    <div class="card-body">
                                                        <h4 class="text-center"> <img
                                                                src="{{ asset('web/images/ssl/' . $benefit->pic) }}"
                                                                alt="#" width="100"></h4>
                                                        <h3>{{ $benefit->title ?? '' }}</h3>
                                                        <p>{{ $benefit->desc ?? '' }}</p>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- AFFORDABLE PRICING --}}
                        <div class="card shadow">
                            <div class="card-header" id="headingTwo">
                                <h5 class="mb-0">
                                    <button class="btn btn-link collapsed" type="button" data-toggle="collapse"
                                        data-target="#collapseTwo" aria-expanded="false"
                                        aria-controls="collapseTwo">
                                        AFFORDABLE PRICING
                                    </button>
                                </h5>
                            </div>
                            <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo"
                                data-parent="#accordionExample">
                                <div class="card-body">
                                    <form action="{{ url('admin/ssl/update-price-heading') }}" method="post">
                                        @csrf
                                        <input type="hidden" name="slug" value="{{ $slug ?? '' }}">
                                        <div class="card p-2">
                                            <label for="" class="text-dark">Default Title</label>
                                            <input type="text" name="title" class="form-control"
                                                value="{{ $single->price_title ?? '' }}">
                                            <label for="" class="text-dark">Orange Title</label>
                                            <input type="text" name="orange_title" class="form-control"
                                                value="{{ $single->price_orange_title ?? '' }}">
                                            <label for="" class="text-dark"> <b>Sub Title</b> </label>
                                            <textarea name="desc" class="form-control editor">{{ $single->price_desc ?? '' }}</textarea>

                                            <button class="btn btn-primary mt-3">Update</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        {{-- SSL Certificate --}}
                        <div class="card shadow">
                            <div class="card-header" id="headingFour">
                                <h5 class="mb-0">
                                    <button class="btn btn-link collapsed" type="button" data-toggle="collapse"
                                        data-target="#collapsecertificate" aria-expanded="false"
                                        aria-controls="collapsecertificate">
                                        BUY OUR BEST SSL CERTIFICATE
                                    </button>
                                </h5>
                            </div>
                            <div id="collapsecertificate" class="collapse" aria-labelledby="headingFour"
                                data-parent="#accordionExample">
                                <div class="card-body">
                                    <form action="{{ url('admin/ssl/update-certificate-heading') }}" method="post">
                                        @csrf
                                        <input type="hidden" name="slug" value="{{ $slug ?? '' }}">
                                        <div class="card p-2">
                                            <label for="" class="text-dark">Default Title </label>
                                            <input type="text" name="title" class="form-control"
                                                value="{{ $single->ssl_certificate_title ?? '' }}">

                                            <label for="" class="text-dark">Orange Title</label>
                                            <input type="text" name="orange_title" class="form-control"
                                                value="{{ $single->ssl_certificate_orange_title ?? '' }}">

                                            <label for="" class="text-dark"> <b>Sub Title</b> </label>
                                            <textarea name="desc" class="form-control editor">{{ $single->ssl_certificate_desc ?? '' }}</textarea>

                                            <button class="btn btn-primary mt-3">Update</button>
                                        </div>
                                    </form>

                                    <form action="{{ url('admin/ssl/add-certificate') }}" method="post"
                                        data-id="cid" enctype="multipart/form-data">
                                        <input type="hidden" id="cid" class="cid" value="0"
                                            name="cid">
                                        @csrf
                                        <input type="hidden" name="slug" value="{{ $slug ?? '' }}">
                                        <div class="card p-2">
                                            <h3>ADD Best SSL CERTIFICATE CARD</h3>
                                            <div class="row">

                                                <div class="col-lg-6">
                                                    <label for="" class="text-dark"> Title </label>
                                                    <input type="text" name="title" class="form-control"
                                                        required>
                                                </div>

                                                <div class="col-lg-6">
                                                    <label for="" class="text-dark"> Desc </label>
                                                    <textarea name="desc" class="form-control editor"></textarea>
                                                </div>
                                                <div class="col-lg-6">
                                                    <label for="" class="text-dark"> Upload Image </label>
                                                    <input type="file" name="pic" class="form-control"
                                                        required>
                                                </div>
                                                <div class="col-lg-6">
                                                    <label for="" class="text-dark"> List </label>
                                                    <textarea name="list" class="form-control"></textarea>
                                                </div>
                                                <div class="col-lg-6">
                                                    <button class="btn btn-primary mt-3">ADD</button>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                    <div class="row" id="sortcertificate">
                                        @foreach ($certificates as $certificate)
                                            <div class="col-lg-4">
                                                <div class="card shadow certificatedata" id="{{ $certificate->id }}">
                                                    <div class="card-header">
                                                        <a
                                                            href="{{ url('admin/ssl/delete-certificate-feature/' . $certificate->id . '/' . $slug) }}">
                                                            <button class="btn btn-danger"><i
                                                                    class="fa fa-trash"></i></button>
                                                        </a>
                                                        <a href="# {{ $certificate->id }}"><button
                                                                class="btn btn-primary"><i
                                                                    class="fas fa-edit"></i></button></a>
                                                        {{-- POPUP --}}
                                                        <div id=" {{ $certificate->id }}" class="popup-container">
                                                            <div class="popup-content">
                                                                <a href="#" class="close">&times;</a>
                                                                <form action="{{ url('admin/ssl/add-certificate') }}"
                                                                    method="post" enctype="multipart/form-data"
                                                                    id="post-form" data-id="cid">
                                                                    <input type="hidden" id="cid"
                                                                        class="cid" value="{{ $certificate->id }}"
                                                                        name="cid">
                                                                    @csrf
                                                                    <input type="hidden" name="slug"
                                                                        value="{{ $slug ?? '' }}">
                                                                    <div class="card p-2">
                                                                        <h3>UPDATE ADD WHY WE CHOOSE VNET </h3>

                                                                        <div class="row">
                                                                            <div class="col-lg-6">
                                                                                <label for=""
                                                                                    class="text-dark"> Title
                                                                                </label>
                                                                                <input type="text" name="title"
                                                                                    class="form-control"
                                                                                    value="{{ $certificate->title ?? '' }}"
                                                                                    required>
                                                                            </div>
                                                                            <div class="col-lg-6">
                                                                                <label for=""
                                                                                    class="text-dark"> List
                                                                                </label>
                                                                                <textarea type="text" name="list" class="form-control" required>{{ $certificate->list ?? '' }}</textarea>
                                                                            </div>

                                                                            <div class="col-lg-6">
                                                                                <label for=""
                                                                                    class="text-dark"> Desc
                                                                                </label>
                                                                                <textarea name="desc" class="form-control editor">{{ $certificate->desc ?? '' }}</textarea>
                                                                            </div>
                                                                            <div class="col-lg-6">
                                                                                <label for=""
                                                                                    class="text-dark">
                                                                                    Upload
                                                                                    Image </label>
                                                                                <input type="file" name="pic"
                                                                                    class="form-control">
                                                                                <img src="{{ asset('web/images/ssl/' . $certificate->pic) }}"
                                                                                    alt="#" width="100">
                                                                            </div>
                                                                            <div class="col-lg-6">
                                                                                <button
                                                                                    class="btn btn-primary mt-3">Update</button>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </form>
                                                            </div>
                                                        </div>
                                                        {{-- End popup --}}
                                                    </div>
                                                    <div class="card-body">
                                                        <h4 class="text-center"> <img
                                                                src="{{ asset('web/images/ssl/' . $certificate->pic) }}"
                                                                alt="#" width="100"></h4>
                                                        <h3>{{ $certificate->title ?? '' }}</h3>
                                                        <p>{{ $certificate->desc ?? '' }}</p>
                                                        <p>{{ $certificate->list ?? '' }}</p>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- SSL Installation --}}
                        <div class="card shadow">
                            <div class="card-header" id="headingFour">
                                <h5 class="mb-0">
                                    <button class="btn btn-link collapsed" type="button" data-toggle="collapse"
                                        data-target="#sslinstallation" aria-expanded="false"
                                        aria-controls="sslinstallation">
                                        SSL INSTALLATION
                                    </button>
                                </h5>
                            </div>
                            <div id="sslinstallation" class="collapse" aria-labelledby="headingFour"
                                data-parent="#accordionExample">
                                <div class="card-body">
                                    <form action="{{ url('admin/ssl/update-installation-heading') }}" method="post">
                                        @csrf
                                        <input type="hidden" name="slug" value="{{ $slug ?? '' }}">
                                        <div class="card p-2">
                                            <label for="" class="text-dark">Default Title </label>
                                            <input type="text" name="title" class="form-control"
                                                value="{{ $single->ssl_installation_title ?? '' }}">

                                            <label for="" class="text-dark">Orange Title</label>
                                            <input type="text" name="orange_title" class="form-control"
                                                value="{{ $single->ssl_installation_orange_title ?? '' }}">

                                            <label for="" class="text-dark"> <b>Sub Title</b> </label>
                                            <textarea name="desc" class="form-control editor">{{ $single->ssl_installation_desc ?? '' }}</textarea>

                                            <button class="btn btn-primary mt-3">Update</button>
                                        </div>
                                    </form>

                                    <form action="{{ url('admin/ssl/add-installation') }}" method="post"
                                        data-id="cid" enctype="multipart/form-data">
                                        <input type="hidden" id="cid" class="cid" value="0"
                                            name="cid">
                                        @csrf
                                        <input type="hidden" name="slug" value="{{ $slug ?? '' }}">
                                        <div class="card p-2">
                                            <h3>ADD SSL INSTALLATION CARD</h3>
                                            <div class="row">

                                                <div class="col-lg-6">
                                                    <label for="" class="text-dark"> Title </label>
                                                    <input type="text" name="title" class="form-control"
                                                        required>
                                                </div>
                                                <div class="col-lg-6">
                                                    <label for="" class="text-dark"> Desc </label>
                                                    <textarea name="desc" class="form-control editor"></textarea>
                                                </div>
                                                <div class="col-lg-6">
                                                    <label for="" class="text-dark"> Upload Image </label>
                                                    <input type="file" name="pic" class="form-control"
                                                        required>
                                                </div>
                                                <div class="col-lg-6">
                                                    <label for="" class="text-dark"> List </label>
                                                    <textarea name="list" class="form-control"></textarea>
                                                </div>
                                                <div class="col-lg-6">
                                                    <button class="btn btn-primary mt-3">ADD</button>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                    <div class="row" id="sortinstallation">
                                        @foreach ($installations as $installation)
                                            <div class="col-lg-4">
                                                <div class="card shadow installationdata" id="{{ $installation->id }}">
                                                    <div class="card-header">
                                                        <a
                                                            href="{{ url('admin/ssl/delete-installation-feature/' . $installation->id . '/' . $slug) }}">
                                                            <button class="btn btn-danger"><i
                                                                    class="fa fa-trash"></i></button>
                                                        </a>
                                                        <a href="# {{ $installation->id }}"><button
                                                                class="btn btn-primary"><i
                                                                    class="fas fa-edit"></i></button></a>
                                                        {{-- POPUP --}}
                                                        <div id=" {{ $installation->id }}" class="popup-container">
                                                            <div class="popup-content">
                                                                <a href="#" class="close">&times;</a>
                                                                <form
                                                                    action="{{ url('admin/ssl/add-installation') }}"
                                                                    method="post" enctype="multipart/form-data"
                                                                    id="post-form" data-id="cid">
                                                                    <input type="hidden" id="cid"
                                                                        class="cid"
                                                                        value="{{ $installation->id }}"
                                                                        name="cid">
                                                                    @csrf
                                                                    <input type="hidden" name="slug"
                                                                        value="{{ $slug ?? '' }}">
                                                                    <div class="card p-2">
                                                                        <h3>UPDATE INSTALLATION </h3>

                                                                        <div class="row">
                                                                            <div class="col-lg-6">
                                                                                <label for=""
                                                                                    class="text-dark"> Title
                                                                                </label>
                                                                                <input type="text" name="title"
                                                                                    class="form-control"
                                                                                    value="{{ $installation->title ?? '' }}"
                                                                                    required>
                                                                            </div>
                                                                            <div class="col-lg-6">
                                                                                <label for=""
                                                                                    class="text-dark"> List
                                                                                </label>
                                                                                <textarea type="text" name="list" class="form-control" required>{{ $installation->list ?? '' }}</textarea>
                                                                            </div>

                                                                            <div class="col-lg-6">
                                                                                <label for=""
                                                                                    class="text-dark"> Desc
                                                                                </label>
                                                                                <textarea name="desc" class="form-control editor">{{ $installation->desc ?? '' }}</textarea>
                                                                            </div>
                                                                            <div class="col-lg-6">
                                                                                <label for=""
                                                                                    class="text-dark">
                                                                                    Upload
                                                                                    Image </label>
                                                                                <input type="file" name="pic"
                                                                                    class="form-control">
                                                                                <img src="{{ asset('web/images/ssl/' . $installation->pic) }}"
                                                                                    alt="#" width="100">
                                                                            </div>
                                                                            <div class="col-lg-6">
                                                                                <button
                                                                                    class="btn btn-primary mt-3">Update</button>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </form>
                                                            </div>
                                                        </div>
                                                        {{-- End popup --}}
                                                    </div>
                                                    <div class="card-body">
                                                        <h4 class="text-center"> <img
                                                                src="{{ asset('web/images/ssl/' . $installation->pic) }}"
                                                                alt="#" width="100"></h4>
                                                        <h3>{{ $installation->title ?? '' }}</h3>
                                                        <p>{{ $installation->desc ?? '' }}</p>
                                                        <p>{{ $installation->list ?? '' }}</p>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- DV Certificate --}}
                        <div class="card shadow">
                            <div class="card-header" id="headingFour">
                                <h5 class="mb-0">
                                    <button class="btn btn-link collapsed" type="button" data-toggle="collapse"
                                        data-target="#collapsedvcertificate" aria-expanded="false"
                                        aria-controls="collapsedvcertificate">
                                        DV CERTIFICATE
                                    </button>
                                </h5>
                            </div>
                            <div id="collapsedvcertificate" class="collapse" aria-labelledby="headingFour"
                                data-parent="#accordionExample">
                                <div class="card-body">
                                    <form action="{{ url('admin/ssl/update-dvcertificate-heading') }}"
                                        method="post">
                                        @csrf
                                        <input type="hidden" name="slug" value="{{ $slug ?? '' }}">
                                        <div class="card p-2">
                                            <label for="" class="text-dark">Default Title </label>
                                            <input type="text" name="title" class="form-control"
                                                value="{{ $single->ssl_dvcertificate_title ?? '' }}">

                                            <label for="" class="text-dark">Orange Title</label>
                                            <input type="text" name="orange_title" class="form-control"
                                                value="{{ $single->ssl_dvcertificate_orange_title ?? '' }}">

                                            <label for="" class="text-dark"> <b>Sub Title</b> </label>
                                            <textarea name="desc" class="form-control editor">{{ $single->ssl_dvcertificate_desc ?? '' }}</textarea>

                                            <button class="btn btn-primary mt-3">Update</button>
                                        </div>
                                    </form>

                                    <form action="{{ url('admin/ssl/add-dvcertificate') }}" method="post"
                                        data-id="cid" enctype="multipart/form-data">
                                        <input type="hidden" id="cid" class="cid" value="0"
                                            name="cid">
                                        @csrf
                                        <input type="hidden" name="slug" value="{{ $slug ?? '' }}">
                                        <div class="card p-2">
                                            <h3>ADD DV CERTIFICATE CARD</h3>
                                            <div class="row">
                                                <div class="col-lg-6">
                                                    <label for="" class="text-dark"> Desc </label>
                                                    <textarea name="desc" class="form-control editor"></textarea>
                                                </div>
                                                <div class="col-lg-6">
                                                    <label for="" class="text-dark"> Upload Image </label>
                                                    <input type="file" name="pic" class="form-control"
                                                        required>
                                                </div>
                                                <div class="col-lg-6">
                                                    <label for="" class="text-dark"> List </label>
                                                    <textarea name="list" class="form-control"></textarea>
                                                </div>
                                                <div class="col-lg-6">
                                                    <button class="btn btn-primary mt-3">ADD</button>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                    <div class="row" id="sortdvcertificate">
                                        @foreach ($dvcertificates as $dvcertificate)
                                            <div class="col-lg-4">
                                                <div class="card shadow dvcertificatedata" id="{{ $dvcertificate->id }}">
                                                    <div class="card-header">
                                                        <a
                                                            href="{{ url('admin/ssl/delete-dvcertificate-feature/' . $dvcertificate->id . '/' . $slug) }}">
                                                            <button class="btn btn-danger"><i
                                                                    class="fa fa-trash"></i></button>
                                                        </a>
                                                        <a href="# {{ $dvcertificate->id }}"><button
                                                                class="btn btn-primary"><i
                                                                    class="fas fa-edit"></i></button></a>
                                                        {{-- POPUP --}}
                                                        <div id=" {{ $dvcertificate->id }}"
                                                            class="popup-container">
                                                            <div class="popup-content">
                                                                <a href="#" class="close">&times;</a>
                                                                <form
                                                                    action="{{ url('admin/ssl/add-dvcertificate') }}"
                                                                    method="post" enctype="multipart/form-data"
                                                                    id="post-form" data-id="cid">
                                                                    <input type="hidden" id="cid"
                                                                        class="cid"
                                                                        value="{{ $dvcertificate->id }}"
                                                                        name="cid">
                                                                    @csrf
                                                                    <input type="hidden" name="slug"
                                                                        value="{{ $slug ?? '' }}">
                                                                    <div class="card p-2">
                                                                        <h3>UPDATE ADD WHY WE CHOOSE VNET </h3>

                                                                        <div class="row">
                                                                            <div class="col-lg-6">
                                                                                <label for=""
                                                                                    class="text-dark">
                                                                                    List
                                                                                </label>
                                                                                <textarea type="text" name="list" class="form-control" required>{{ $dvcertificate->list ?? '' }}</textarea>
                                                                            </div>

                                                                            <div class="col-lg-6">
                                                                                <label for=""
                                                                                    class="text-dark">
                                                                                    Desc
                                                                                </label>
                                                                                <textarea name="desc" class="form-control editor">{{ $dvcertificate->desc ?? '' }}</textarea>
                                                                            </div>
                                                                            <div class="col-lg-6">
                                                                                <label for=""
                                                                                    class="text-dark">
                                                                                    Upload
                                                                                    Image </label>
                                                                                <input type="file" name="pic"
                                                                                    class="form-control">
                                                                                <img src="{{ asset('web/images/ssl/' . $dvcertificate->pic) }}"
                                                                                    alt="#" width="100">
                                                                            </div>
                                                                            <div class="col-lg-6">
                                                                                <button
                                                                                    class="btn btn-primary mt-3">Update</button>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </form>
                                                            </div>
                                                        </div>
                                                        {{-- End popup --}}
                                                    </div>
                                                    <div class="card-body">
                                                        <h4 class="text-center"> <img
                                                                src="{{ asset('web/images/ssl/' . $dvcertificate->pic) }}"
                                                                alt="#" width="100"></h4>
                                                        <p>{{ $dvcertificate->desc ?? '' }}</p>
                                                        <p>{{ $dvcertificate->list ?? '' }}</p>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>

                        </div>
                        {{-- 24*7 --}}
                        <div class="card shadow">
                            <div class="card-header" id="headingSix">
                                <h5 class="mb-0">
                                    <button class="btn btn-link collapsed" type="button" data-toggle="collapse"
                                        data-target="#collapseSix" aria-expanded="false" aria-controls="collapseSix">
                                        24*7
                                    </button>
                                </h5>
                            </div>
                            <div id="collapseSix" class="collapse" aria-labelledby="headingSix"
                                data-parent="#accordionExample">
                                <div class="card-body">
                                    <form action="{{ url('admin/ssl/update-support-heading') }}" method="post">
                                        @csrf
                                        <input type="hidden" name="slug" value="{{ $slug ?? '' }}">
                                        <div class="card p-2">
                                            <label for="" class="text-dark">Default Title </label>
                                            <input type="text" name="title" class="form-control"
                                                value="{{ $single->support_title ?? '' }}">

                                            <label for="" class="text-dark">Orange Title</label>
                                            <input type="text" name="orange_title" class="form-control"
                                                value="{{ $single->support_orange_title ?? '' }}">

                                            <label for="" class="text-dark"> <b>Sub Title</b> </label>
                                            <textarea name="desc" class="form-control editor">{{ $single->syupport_desc ?? '' }}</textarea>
                                            <button class="btn btn-primary mt-3">Update</button>
                                        </div>
                                    </form>
                                    <form action="{{ url('admin/ssl/add-anytime-card') }}" method="post"
                                        data-id="cid">
                                        <input type="hidden" id="cid" class="cid" value="0"
                                            name="cid">
                                        @csrf
                                        <input type="hidden" name="slug" value="{{ $slug ?? '' }}">
                                        <div class="card p-2">
                                            <h3>ADD 24*7 CARD</h3>
                                            <a href="https://fontawesome.com/icons" target="_blank">View Icon List</a>
                                            <div class="row">
                                                <div class="col-lg-6">
                                                    <label for="" class="text-dark"> Title </label>
                                                    <input type="text" name="title" class="form-control"
                                                        required>
                                                </div>
                                                <div class="col-lg-6">
                                                    <label for="" class="text-dark"> Icon </label>
                                                    <input type="text" name="icon" class="form-control">
                                                    <a href="https://fontawesome.com/icons" target="_blank">View Icon
                                                        List</a>
                                                </div>
                                                <div class="col-lg-6">
                                                    <label for="" class="text-dark"> Link </label>
                                                    <input type="text" name="link" class="form-control">
                                                </div>
                                                <div class="col-lg-1">
                                                    <button class="btn btn-primary mt-3">ADD</button>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                    <div class="row" id="sortanytime">
                                        @foreach ($anytimes as $anytime)
                                            <div class="col-lg-3">
                                                <div class="card shadow anytimedata" id="{{ $anytime->id }}">
                                                    <div class="card-header">
                                                        <a
                                                            href="{{ url('admin/ssl/delete-ssl-feature/' . $anytime->id . '/' . $slug) }}">
                                                            <button class="btn btn-danger"><i
                                                                    class="fa fa-trash"></i></button>
                                                        </a>
                                                        <a href="#{{ $anytime->title }}"><button
                                                                class="btn btn-primary"><i
                                                                    class="fas fa-edit"></i></button></a>
                                                        {{-- POPUP --}}
                                                        <div id="{{ $anytime->title }}" class="popup-container">
                                                            <div class="popup-content">
                                                                <a href="#" class="close">&times;</a>
                                                                <form action="{{ url('admin/ssl/add-anytime-card') }}"
                                                                    method="post" enctype="multipart/form-data"
                                                                    id="post-form" data-id="cid">
                                                                    <input type="hidden" id="cid"
                                                                        class="cid" value="{{ $anytime->id }}"
                                                                        name="cid">
                                                                    @csrf
                                                                    <input type="hidden" name="slug"
                                                                        value="{{ $slug ?? '' }}">
                                                                    <div class="card p-2">
                                                                        <h3>UPDATE 24*7</h3>
                                                                        <a href="https://fontawesome.com/icons"
                                                                            target="_blank">View Icon List</a>

                                                                        <div class="row">

                                                                            <div class="col-lg-5">
                                                                                <label for=""
                                                                                    class="text-dark"> Title
                                                                                </label>
                                                                                <input type="text" name="title"
                                                                                    class="form-control"
                                                                                    value="{{ $anytime->title }}"
                                                                                    required>
                                                                            </div>
                                                                            <div class="col-lg-6">
                                                                                <label for=""
                                                                                    class="text-dark"> Link
                                                                                </label>
                                                                                <input type="text" name="link"
                                                                                    class="form-control"
                                                                                    value="{{ $anytime->link ?? '' }}">
                                                                            </div>
                                                                            <div class="col-lg-5">
                                                                                <label for=""
                                                                                    class="text-dark"> Icon
                                                                                </label>
                                                                                <input type="text" name="icon"
                                                                                    class="form-control"
                                                                                    value="{{ $anytime->icon }}">
                                                                            </div>
                                                                            <div class="col-lg-3">
                                                                                <button
                                                                                    class="btn btn-primary mt-3">update</button>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </form>
                                                            </div>
                                                        </div>
                                                        {{-- End popup --}}
                                                    </div>
                                                    <div class="card-body">
                                                        <h4 class="text-center"><?php echo $anytime->icon; ?></h4>
                                                        </h4>
                                                        <h3>Title : {{ $anytime->title ?? '' }}</h3>
                                                        <p>Desc : {{ $anytime->desc ?? '' }}</p>
                                                        <p>Link : {{ $anytime->link ?? '' }}</p>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                <!-- </div>
            </div> -->
        </div>
    </section>
</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script>
    // For Slider data drag and drop
    $(function() {
        $("#sortslider").sortable({
            connectWith: ".sliderdata",
            helper: "clone",
            zIndex: 999990,
            stop: function() {
                var selectedData = new Array();
                $('.sliderdata').each(function() {
                    selectedData.push($(this).attr("id"));
                });
                updateOrder(selectedData);
            }
        }).disableSelection();

        function updateOrder(data) {
            $.ajax({
                url: "{{ route('sections.store-sliderdata-order') }}",
                type: 'post',
                data: {
                    "_token": "{{ csrf_token() }}",
                    data_position: data
                },
                success: function() {
                    Swal.fire({
                        title: "",
                        text: "Slider Data Order Updated successfully!",
                        icon: "success"
                    }); 
                }
            })
        }
        var $tab_items = $(".sliderdata").droppable({
            accept: ".sliderdata",
            hoverClass: "ui-state-hover",
            drop: function(event, ui) {
                return false;
            }
        });
    });

    // For Benefits of ssl data drag and drop
    $(function () {
        $("#sortbenefit").sortable({
            connectWith: ".benefitdata",
            helper: "clone",
            zIndex: 999990,
            stop: function() {
                var selectedData = new Array();
                $('.benefitdata').each(function() {
                    selectedData.push($(this).attr("id"));
                });
                updateOrder(selectedData);
            }
        }).disableSelection();

        function updateOrder(data) {
            $.ajax({
                url: "{{ route('sections.store-ssldata-order') }}",
                type: 'post',
                data: {
                    "_token": "{{ csrf_token() }}",
                    data_position: data
                },
                success: function() {
                    swal.fire({
                        title: "",
                        text: "section data order updated successfully!",
                        icon: "success"
                    });
                }
            })
        }
        var $tab_items = $(".benefitdata").droppable({
            accept: ".benefitdata",
            hoverClass: "ui-state-hover",
            drop: function(event, ui) {
                return false;
            }
        });
    });

    // For SSL Certificate data drag and drop
    $(function () {
        $("#sortcertificate").sortable({
            connectWith: ".certificatedata",
            helper: "clone",
            zIndex: 999990,
            stop: function() {
                var selectedData = new Array();
                $('.certificatedata').each(function() {
                    selectedData.push($(this).attr("id"));
                });
                updateOrder(selectedData);
            }
        }).disableSelection();

        function updateOrder(data) {
            $.ajax({
                url: "{{ route('sections.store-ssldata-order') }}",
                type: 'post',
                data: {
                    "_token": "{{ csrf_token() }}",
                    data_position: data
                },
                success: function() {
                    swal.fire({
                        title: "",
                        text: "section data order updated successfully!",
                        icon: "success"
                    });
                }
            })
        }
        var $tab_items = $(".certificatedata").droppable({
            accept: ".certificatedata",
            hoverClass: "ui-state-hover",
            drop: function(event, ui) {
                return false;
            }
        });
    });

    // For DV Certificate data drag and drop
    $(function () {
        $("#sortdvcertificate").sortable({
            connectWith: ".dvcertificatedata",
            helper: "clone",
            zIndex: 999990,
            stop: function() {
                var selectedData = new Array();
                $('.dvcertificatedata').each(function() {
                    selectedData.push($(this).attr("id"));
                });
                updateOrder(selectedData);
            }
        }).disableSelection();

        function updateOrder(data) {
            $.ajax({
                url: "{{ route('sections.store-ssldata-order') }}",
                type: 'post',
                data: {
                    "_token": "{{ csrf_token() }}",
                    data_position: data
                },
                success: function() {
                    swal.fire({
                        title: "",
                        text: "section data order updated successfully!",
                        icon: "success"
                    });
                }
            })
        }
        var $tab_items = $(".dvcertificatedata").droppable({
            accept: ".dvcertificatedata",
            hoverClass: "ui-state-hover",
            drop: function(event, ui) {
                return false;
            }
        });
    });

    // For 24*7 data drag and drop
    $(function () {
        $("#sortanytime").sortable({
            connectWith: ".anytimedata",
            helper: "clone",
            zIndex: 999990,
            stop: function() {
                var selectedData = new Array();
                $('.anytimedata').each(function() {
                    selectedData.push($(this).attr("id"));
                });
                updateOrder(selectedData);
            }
        }).disableSelection();

        function updateOrder(data) {
            $.ajax({
                url: "{{ route('sections.store-ssldata-order') }}",
                type: 'post',
                data: {
                    "_token": "{{ csrf_token() }}",
                    data_position: data
                },
                success: function() {
                    swal.fire({
                        title: "",
                        text: "section data order updated successfully!",
                        icon: "success"
                    });
                }
            })
        }
        var $tab_items = $(".anytimedata").droppable({
            accept: ".anytimedata",
            hoverClass: "ui-state-hover",
            drop: function(event, ui) {
                return false;
            }
        });
    });

    // For Installation data drag and drop
    $(function () {
        $("#sortinstallation").sortable({
            connectWith: ".installationdata",
            helper: "clone",
            zIndex: 999990,
            stop: function() {
                var selectedData = new Array();
                $('.installationdata').each(function() {
                    selectedData.push($(this).attr("id"));
                });
                updateOrder(selectedData);
            }
        }).disableSelection();

        function updateOrder(data) {
            $.ajax({
                url: "{{ route('sections.store-ssldata-order') }}",
                type: 'post',
                data: {
                    "_token": "{{ csrf_token() }}",
                    data_position: data
                },
                success: function() {
                    swal.fire({
                        title: "",
                        text: "section data order updated successfully!",
                        icon: "success"
                    });
                }
            })
        }
        var $tab_items = $(".installationdata").droppable({
            accept: ".installationdata",
            hoverClass: "ui-state-hover",
            drop: function(event, ui) {
                return false;
            }
        });
    });
   // for ck editor in false drag and drop
   const editor = ClassicEditor
    .create(document.querySelector('#editor'), {
        // Other configurations...
        dragAndDrop: true, // Enable drag and drop initially
        // More configurations...
    })
    .catch(error => {
        console.error(error);
    });

// Get the editor's editable element
const editorElement = editor.editing.view.document.getRoot();

// Disable drag and drop on click
editorElement.on('click', () => {
    editor.config.set('dragAndDrop', false);
});
</script>
<script src="https://code.jquery.com/jquery-3.6.0.js"></script>
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>
@include('admin.include.footer')
@include('admin.ssl.ssl-script')
