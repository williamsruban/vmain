<?php

use App\Http\Controllers\StaticController;
use App\Models\DomainnamesFeature;

$features = StaticController::fetchAllContent(new DomainnamesFeature(), 'FEATURE', $slug);
$supports = StaticController::fetchAllContent(new DomainnamesFeature(), 'SUPPORT', $slug);
$addons = StaticController::fetchAllContent(new DomainnamesFeature(), 'ADDON', $slug);
$includes = StaticController::fetchAllContent(new DomainnamesFeature(), 'INCLUDE', $slug);
$databse = StaticController::fetchAllContent(new DomainnamesFeature(), 'DATABASE', $slug);
$migration = StaticController::fetchAllContent(new DomainnamesFeature(), 'MIGRATION', $slug);
$anytimes = StaticController::fetchAllContent(new DomainnamesFeature(), 'ANYTIME', $slug);
$sliders = StaticController::fetchSliders('DOMAIN', $slug);
$about = StaticController::fetchAllContent(new DomainnamesFeature(), 'ABOUT', $slug);
$assurance = StaticController::VnetAssurancelist('DOMAIN', $slug);
$seoData = StaticController::fetchAllContent(new DomainnamesFeature(), 'SEO', $slug);
$renewSupports = StaticController::fetchAllContent(new DomainnamesFeature(), 'RENEWDOMAIN', $slug);
$domainList = StaticController::fetchAllContent(new DomainnamesFeature(), 'DOMAIN', $slug);
$populardomainList = StaticController::fetchAllContent(new DomainnamesFeature(), 'POPULARDOMAIN', $slug);
$haveaDomain = StaticController::fetchAllContent(new DomainnamesFeature(), 'ABOUT', $slug);
$perfectDomain = StaticController::fetchAllContent(new DomainnamesFeature(), 'PERFECTDOMAIN', $slug);
$costofDomain = StaticController::fetchAllContent(new DomainnamesFeature(), 'DOMAINCOST', $slug);
$transferDomain = StaticController::fetchAllContent(new DomainnamesFeature(), 'TRANSFERDOMAIN', $slug);
$showmoredomaindata = StaticController::fetchAllContent(new DomainnamesFeature(), 'MOREDOMAIN', $slug);
?>
{{-- @dd($slug); --}}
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
<x-admin-header title="DOMAIN NAMES EDIT" />
<meta name="csrf-token" content="{{ csrf_token() }}">
@include('admin.include.navbar')
@include('admin.include.sidebar')
<div class="main-content">
    <section class="section">
        <div class="accordion" id="accordionExample">
            <h1 class="mb-5">DOMAIN NAMES | {{ $slug ?? '' }}</h1>

            {{-- SLIDER --}}
            <div class="card shadow">
                <div class="card-header" id="headingOne">
                    <h5 class="mb-0">
                        <button class="btn btn-link" type="button" data-toggle="collapse" data-target="#collapseOne"
                            aria-expanded="false" aria-controls="collapseOne">
                            SLIDER
                        </button>
                    </h5>
                </div>
                <div id="collapseOne" class="collapse " aria-labelledby="headingOne" data-parent="#accordionExample">
                    <div class="card-body">
                        <h4>ADD SLIDER</h4>
                        <div class="card-wrap">
                            <form id="addSliderForm" method="post" enctype="multipart/form-data" id="post-form"
                                data-id="cid">
                                <input type="hidden" id="cid" class="cid" value="0" name="cid">
                                @csrf
                                <input type="hidden" name="slug" class="slug" value="{{ $slug ?? '' }}">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <label>Title</label>
                                            <input type="text" name="title" placeholder="Title..."
                                                class="form-control slidertitle">
                                        </div>
                                        <div class="col-lg-6">
                                            <label>Sub Title</label>
                                            <textarea name="subtitle" class="form-control subtitle" placeholder="sub title ...."></textarea>
                                        </div>
                                        <div class="col-lg-6 mt-2">
                                            <label>Link</label>
                                            <input type="text" name="link" placeholder="Button Link URL..." class="form-control link">
                                        </div>
                                        <div class="col-lg-6 mt-2">
                                            <label>Slider Image</label>
                                            <input type="file" name="pic" class="form-control pic">
                                        </div>
                                        <div class="col-lg-3 mt-2">
                                            <label>Color</label>
                                            <input type="color" name="bg_color" id="sliderbgcolor" placeholder="Background Color ...." class="form-control sliderbgcolor" value = "#fff5c0">
                                        </div>
                                        <div class="col-lg-6 mt-2">
                                            <label for="slider_bg">Slider BG</label>
                                            <input type="file" name="slider_bg" class="form-control slider_bg">
                                        </div>
                                        <div class="col-lg-6 mt-2">
                                            <label for="text_position">Text Position</label><br>
                                            <input type="radio" name="text_position" class="text_position" value="slide__content__left" checked> Left
                                            <input type="radio" name="text_position" class="text_position" value="slide__content__right"> Right
                                            <input type="radio" name="text_position" class="text_position" value="slide__content__center"> Center
                                        </div>
                                        <div class="col-lg-6 mt-2">
                                            <label>Title Color</label>
                                            <input type="color" name="title_color" placeholder="Background Color ...." class="form-control title_color" value = "#ffad33">
                                        </div>
                                        <div class="col-lg-6 mt-2">
                                            <label>Sub-Title Color</label>
                                            <input type="color" name="sub_title_color" placeholder="Background Color ...." class="form-control sub_title_color" value = "#03234d">
                                        </div>
                                        <div class="col-lg-6 mt-2">
                                            <label>List Color</label>
                                            <input type="color" name="list_color" placeholder="Background Color ...." class="form-control list_color" value = "#03234d">
                                        </div>
                                        <div class="col-lg-6 mt-2">
                                            <label>Button Color</label>
                                            <input type="color" name="button_color" placeholder="Background Color ...." class="form-control button_color" value = "#03234d">
                                        </div>
                                        <div class="col-lg-6 mt-2">
                                            <label>Button text Color</label>
                                            <input type="color" name="button_text_color" placeholder="Background Color ...." class="form-control button_text_color" value = "#03234d">
                                        </div>
                                        <div class="col-lg-6 mt-2">
                                            <label>Column number</label>
                                            <input type="number" name="column_number" placeholder="enter number of column for bullet points" class="form-control column_number">
                                        </div>
                                        <div class="col-lg-6 mt-2">
                                            <label for="slider_bg">Responsive image</label>
                                            <input type="file" name="responsive_img" class="form-control responsive_img">
                                        </div>
                                        <button id="addslider" class="btn btn-primary mt-3 addslider">ADD</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="col-lg-6">
                            <h3>ADD SLIDER LIST</h3>
                            <form method="post" data-id="cid">
                                <input type="hidden" id="cid" class="cid" value="0" name="cid">
                                <input type="hidden" name="slug" class="slug" value="{{ $slug ?? '' }}">
                                @csrf
                                <label for="" class="text-dark"> Select Card </label>
                                <select name="card_id" class="form-control card_id selectslidertitle"
                                    id="selectslidertitle">
                                    @foreach ($sliders as $item)
                                        <option value="{{ $item->id ?? '' }}">
                                            {{ $item->title ?? '' }}
                                        </option>
                                    @endforeach
                                </select>
                                <input type="text" name="list" class="form-control mt-2 list"
                                    placeholder="list item...">
                                <button id="addsliderlist" class="btn btn-primary mt-3 addsliderlist">ADD</button>
                            </form>
                        </div>
                    </div>

                    <div id="sortslider" class="row showslider">
                        @foreach ($sliders as $item)
                            <div class="col-lg-4 col-md-4 col-sm-12">
                                <div class="card shadow sliderdata" id="{{ $item->id }}">
                                    <div class="card-body">
                                        <img src="{{ asset('web/images/slider/' . $item->pic) }}" class="responsive"
                                            alt="" width="200">
                                        <p class="slidertitle">Heading : {{ $item->title }}</p>
                                        <p class="slidersubtitle">Sub Heading : {{ $item->subtitle }}</p>
                                        <p class="sliderlink">Button Link : <a href="{{ $item->link }}"
                                                target="_blank">{{ $item->link }}</a></p>
                                        <h4 class="text-center"><?php echo $item->icon; ?></h4>
                                        <div class="showsliderlist-{{ $item->id }}" id="showsliderlist">
                                            @foreach ($item->Sliderlist as $data)
                                                <div class="listdata">
                                                    <p class="sliderlist">
                                                        {{ $data->list }}
                                                    </p>
                                                    <a> <button data-id="{{ $data->id }}"
                                                            data-slug="{{ $slug }}" id="deletesliderlistbtn"
                                                            class="btn btn-danger deletesliderlistbtn"><i
                                                                class="fa fa-trash"></i></button></a>
                                                    <a href="#{{ $data->id }}"><button
                                                            class="btn btn-primary updsliderlistbtn" id=""><i
                                                                class="fas fa-edit"></i></button></a>
                                                    {{-- POPUP LIST --}}
                                                    <div id="{{ $data->id }}" class="popup-container">
                                                        <div class="popup-content">
                                                            <a href="#" class="close">&times;</a>
                                                            <form method="post" enctype="multipart/form-data"
                                                                id="post-form" data-id="cid">
                                                                <input type="hidden" id="cid" class="cid"
                                                                    value="{{ $data->id }}" name="cid">
                                                                <input type="hidden" id="title_id" class="title_id"
                                                                    value="{{ $data->title_id }}" name="title_id">
                                                                <input type="hidden" name="slug" class="slug"
                                                                    value="{{ $slug ?? '' }}">
                                                                @csrf

                                                                <div class="card p-2">
                                                                    <h3>UPDATE SLIDER LIST</h3>
                                                                    <div class="row">
                                                                        <div class="col-lg-8">
                                                                            <label for="" class="text-dark">
                                                                                list
                                                                            </label>
                                                                            <input type="text" name="list"
                                                                                id="updatelist"
                                                                                class="form-control updatelist"
                                                                                value="{{ $data->list }}" required>
                                                                        </div>
                                                                        <div class="col-lg-1">
                                                                            <button id="updatesliderlistbtn"
                                                                                data-id="{{ $data->id }}"
                                                                                class="btn btn-primary mt-3 updatesliderlistbtn">Update</button>
                                                                        </div>
                                                                    </div>

                                                                </div>
                                                            </form>

                                                        </div>
                                                    </div>
                                                    {{-- End popup LIST --}}
                                                </div>
                                            @endforeach
                                        </div>
                                        <p class="sliderbgcolor">Background Color : {{ $item->bg_color }}</p>
                                        <a
                                            href="{{ url('admin/sharedhosting/delete-slider/' . $item->id . '/' . $slug) }}">
                                            <button data-id="{{ $item->id }}" data-slug="{{ $slug }}"
                                                id="deletesliderbtn" class="btn btn-danger deletesliderbtn"><i
                                                    class="fa fa-trash"></i></button></a>

                                        <a href="# {{ $item->id }}"><button data-id="{{ $item->id }}"
                                                class="btn btn-primary updsliderbtn"><i
                                                    class="fas fa-edit"></i></button></a>
                                        {{-- POPUP --}}
                                        <div id=" {{ $item->id }}" class="popup-container">
                                            <div class="popup-content">
                                                <a href="#" class="close">&times;</a>
                                                <form method="post" enctype="multipart/form-data" data-id="cid" class="updateSliderForm">
                                                    <input type="hidden" id="erp-id" class="erp-id" value="{{ $item->id }}" name="cid">
                                                    <input type="hidden" id="old_pic" class="old_pic" value="{{ $item->pic }}" name="old_pic">
                                                    <input type="hidden" id="old_slider_bg" class="old_slider_bg" value="{{ $item->slider_bg }}" name="old_slider_bg">
                                                    @csrf
                                                    <input type="hidden" name="slug" class="slug" value="{{ $slug ?? '' }}">
                                                    <div class="card-body banner_card">
                                                        <div class="row">
                                                            {{-- <input type="hidden" value="{{ $item->id }}" name="cid"> --}}
                                                            <div class="col-lg-6">
                                                                <label for="text_position">Title</label>
                                                                <input type="text" name="title" value="{{ $item->title }}" id="updatetitle" class="form-control updatetitle">
                                                            </div>
                                                            <div class="col-lg-6">
                                                                <label for="text_position">Sub Title</label>
                                                                <textarea name="subtitle" id="updatesubtitle" class="form-control updatesubtitle">{{ $item->subtitle }}</textarea>
                                                            </div>
                                                            <div class="col-lg-6 mt-2">
                                                                <label for="text_position">Link</label>
                                                                <input type="text" name="link" value="{{ $item->link }}" id="updatelink" class="form-control updatelink">
                                                            </div>
                                                            <div class="col-lg-6 mt-2">
                                                                <label for="text_position">Slider Image</label>
                                                                <input type="file" name="pic" id="updatepic" class="form-control updatepic">
                                                                @if ($item->pic && $item->pic != "" && $item->pic != 'null' && $item->pic != null)
                                                                    <img src="{{ asset('web/images/slider/' . $item->pic) }}" class="responsive" alt="" width="100">                                                                                
                                                                @endif                                                                            
                                                            </div>
                                                            <div class="col-lg-6 mt-2">
                                                                <label for="text_position">Slider BG</label>
                                                                <input type="file" name="slider_bg" id="updateslider_bg" class="form-control updateslider_bg">
                                                                @if ($item->slider_bg && $item->slider_bg != "" && $item->slider_bg != 'null' && $item->slider_bg != null)                                                                                
                                                                    <img src="{{ asset('web/images/slider/' . $item->slider_bg) }}" class="responsive" alt="" width="100">
                                                                @endif
                                                            </div>
                                                            <div class="col-lg-6 mt-2">
                                                                <label for="text_position">Color</label>
                                                                <input type="color" name="bg_color" value="{{ $item->bg_color ?? '' }}" id="updatebg_color" class="form-control updatebg_color">
                                                            </div>
                                                            <div class="col-lg-6 mt-2">
                                                                <label for="text_position">Text Position</label><br>
                                                                <input type="radio" name="text_position" class="text_position" value="slide__content__left" @checked($item->text_position == 'slide__content__left')> Left
                                                                <input type="radio" name="text_position" class="text_position" value="slide__content__right" @checked($item->text_position == 'slide__content__right')> Right
                                                                <input type="radio" name="text_position" class="text_position" value="slide__content__center" @checked($item->text_position == 'slide__content__center')> Center                                                        
                                                            </div>
                                                            <div class="col-lg-6 mt-2">
                                                                <label>Title Color</label>
                                                                <input type="color" name="title_color" placeholder="Background Color ...." class="form-control title_color" value="{{ $item->title_color ?? '' }}">
                                                            </div>
                                                            <div class="col-lg-6 mt-2">
                                                                <label>Sub-Title Color</label>
                                                                <input type="color" name="sub_title_color" placeholder="Background Color ...." class="form-control sub_title_color" value="{{ $item->sub_title_color ?? '' }}">
                                                            </div>
                                                            <div class="col-lg-6 mt-2">
                                                                <label>List Color</label>
                                                                <input type="color" name="list_color" placeholder="Background Color ...." class="form-control list_color" value="{{ $item->list_color ?? '' }}">
                                                            </div>
                                                            <div class="col-lg-6 mt-2">
                                                                <label>Column number</label>
                                                                <input type="number" name="column_number" placeholder="enter number of column for bullet points" class="form-control column_number" value="{{ $item->column_number ?? '' }}">
                                                            </div>
                                                            <div class="col-lg-6 mt-2">
                                                                <label>Button Color</label>
                                                                <input type="color" name="button_color" placeholder="Background Color ...." class="form-control button_color" value="{{ $item->btn_clr ?? '' }}">
                                                            </div>
                                                            <div class="col-lg-6 mt-2">
                                                                <label>Button text Color</label>
                                                                <input type="color" name="button_text_color" placeholder="Background Color ...." class="form-control button_text_color" value="{{ $item->btn_text_clr ?? '' }}">
                                                            </div>
                                                            <div class="col-lg-6 mt-2">
                                                                <label for="slider_bg">Responsive image</label>
                                                                <input type="file" name="responsive_img" class="form-control responsive_img">
                                                            </div>
                                                            <div class="col-lg-6 mt-2">                                                                            
                                                                <button id="updatesliderbtn" data-id="{{ $item->id }}"  class="btn btn-primary mt-3 updatesliderbtn">Update</button>
                                                            </div>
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

            {{-- Domain Add --}}
            @if ($slug !== 'whois-lookup' && $slug !== 'transfer-domain')
                <div class="card shadow ui-state-default sortsection" data-id="1">
                    <div class="card-header" id="headingOne">
                        <h5 class="mb-0">
                            <button class="btn btn-link" type="button" data-toggle="collapse"
                                data-target="#domainlist" aria-expanded="false" aria-controls="domainlist">
                                Domain List
                            </button>
                        </h5>
                    </div>
                    <div id="domainlist" class="collapse " aria-labelledby="headingOne" data-parent="#domainlist">
                        <div class="card-body">
                            <h4>Add Domain</h4>
                            <div class="card-wrap">
                                <form id="updateDomaintitleForm" method="post">
                                    @csrf
                                    <input type="hidden" class="slug" name="slug"
                                        value="{{ $slug ?? '' }}">
                                    <div class="card p-2">
                                        <label for="" class="text-dark">Default Title </label>
                                        <input type="text" name="title" class="form-control"
                                            value="{{ $single->domain_title ?? '' }}">

                                        <label for="" class="text-dark">Orange Title</label>
                                        <input type="text" name="orange_title" class="form-control"
                                            value="{{ $single->domain_orange_title ?? '' }}">

                                        <label for="" class="text-dark"> <b>Sub Title</b> </label>
                                        <textarea name="desc" class="form-control editor">{{ $single->domain_desc ?? '' }}</textarea>
                                        <button class="btn btn-primary mt-3">Update</button>
                                    </div>
                                </form>
                            </div>
                            <form method="post" id="addDomainForm" enctype="multipart/form-data" id="post-form"
                                data-id="cid">
                                <input type="hidden" id="cid" class="cid" value="0" name="cid">
                                @csrf
                                <input type="hidden" class="slug" name="slug" value="{{ $slug ?? '' }}">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <input type="text" name="title" id="title"
                                                placeholder="Domain Name..." class="form-control title">
                                        </div>
                                        <div class="col-lg-6">
                                            <input type="text" name="price" id="price"
                                                placeholder="Domain Price..." class="form-control price">
                                        </div>

                                        <button id="addDomain" class="btn btn-primary mt-3 addDomain">ADD</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="row" class="collapse" id="domaindata">
                            @foreach ($domainList as $items)
                                <div class="col-lg-4">
                                    <div class="card shadow">
                                        <div class="card-header">
                                            <button data-id="{{ $items->id }}" data-slug="{{ $items->slug }}"
                                                id="delete_domain_list_card"
                                                class="btn btn-danger delete_domain_list_card">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                            <a href="#{{ $items->id }}"><button class="btn btn-primary"><i
                                                        class="fas fa-edit"></i></button></a>
                                            {{-- POPUP --}}
                                            <div id="{{ $items->id }}" class="popup-container">
                                                <div class="popup-content">
                                                    <a href="#" class="close">&times;</a>
                                                    <form method="post" enctype="multipart/form-data"
                                                        class="product_update_form" id="post-form" data-id="cid">
                                                        <input type="hidden" id="slug" class="slug"
                                                            value="{{ $items->slug }}" name="slug">
                                                        <input type="hidden" id="cid" class="cid"
                                                            value="{{ $items->id }}" name="cid">
                                                        @csrf
                                                        <div class="card p-2">
                                                            <h3>UPDATE DOMAIN LIST CARDS</h3>
                                                            <div class="row">
                                                                <div class="col-lg-6">
                                                                    <label for="" class="text-dark">
                                                                        Domain Name </label>
                                                                    <input type="text" name="title"
                                                                        class="form-control title"
                                                                        value="{{ $items->title }}" required>
                                                                </div>

                                                                <div class="col-lg-6">
                                                                    <label for="" class="text-dark">
                                                                        Domain Price</label>
                                                                    <textarea name="price" class="form-control price" id="price" placeholder="Domain Price ....">{{ $items->desc }}</textarea>
                                                                </div>

                                                                <div class="col-lg-2">
                                                                    <button
                                                                        class="btn btn-primary mt-3 updatedomainList"
                                                                        data-id="{{ $items->id }}">Update</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                            {{-- End popup --}}
                                        </div>
                                        <div class="card-body">
                                            <h3>{{ $items->title }}</h3>
                                            <p>{{ $items->desc }}</p>
                                        </div>

                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>


                </div>
            @endif

            @if ($slug == 'domain-renewal')
                {{-- RENEW DOMAIN SECTION --}}
                <div class="card shadow ui-state-default sortsection" data-id="4">
                    <div class="card-header" id="headingRenewDomain">
                        <h5 class="mb-0">
                            <button class="btn btn-link collapsed" type="button" data-toggle="collapse"
                                data-target="#collapseRenewDomain" aria-expanded="false"
                                aria-controls="collapseRenewDomain">
                                RENEW DOMAIN STEPS?
                            </button>
                        </h5>
                    </div>
                    <div id="collapseRenewDomain" class="collapse" aria-labelledby="headingRenewDomain"
                        data-parent="#accordionExample">
                        <div class="card-body">
                            <div class="renewdomain-data" id="renewdomain-data">
                                <form id="updaterenewdomainForm" method="post">
                                    @csrf
                                    <input type="hidden" name="slug" class="slug"
                                        value="{{ $slug ?? '' }}">
                                    <div class="card p-2 showrenewdomaindata">
                                        <label for="" class="text-dark"> Default Title </label>
                                        <input type="text" name="title" class="form-control title"
                                            value="{{ $single->renew_domain_title ?? '' }}">
                                        <label for="" class="text-dark">Orange Title</label>
                                        <input type="text" name="orange_title" class="form-control orange_title"
                                            value="{{ $single->renew_domain_orange_title ?? '' }}">
                                        <label for="" class="text-dark"> <b>Sub Title</b> </label>
                                        <textarea name="desc" class="form-control desc editor">{{ $single->renew_domain_desc ?? '' }}</textarea>

                                        <button type="submit" class="btn btn-primary mt-3">Update</button>
                                    </div>
                                </form>
                            </div>

                            <form method="post" id="addRenewDomainForm">
                                @csrf
                                <input type="hidden" name="slug" class="slug" value="{{ $slug ?? '' }}">
                                <div class="card p-2">
                                    <h3>ADD RENEW DOMAIN CARD</h3>
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <label for="" class="text-dark"> Title </label>
                                            <input type="text" id="renewdomaintitle" name="title"
                                                class="form-control renewdomaintitle" required>
                                        </div>

                                        {{-- <div class="col-lg-6">
                                        <label for="" class="text-dark"> Sub Title </label>
                                        <input type="text" id="renewdomainsubtitle" name="subtitle"
                                            class="form-control renewdomainsubtitle">
                                    </div> --}}

                                        <div class="col-lg-12">
                                            <label for="" class="text-dark"> Description </label>
                                            <textarea name="desc" id="renewdomaindesc" class="form-control renewdomaindesc"></textarea>
                                        </div>

                                        <div class="col-lg-12">
                                            <button type="submit" id="addrenewdomain"
                                                class="btn btn-primary mt-3">ADD</button>
                                        </div>
                                    </div>
                                </div>
                            </form>


                            <div class="row showrenewdomaindata" id="showrenewdomaindata">
                                @foreach ($renewSupports as $renew)
                                    <div class="col-lg-4">
                                        <div class="card shadow renewdata" id="renew-card-{{ $renew->id }}">
                                            <div class="card-header">
                                                <button data-id="{{ $renew->id }}" id="deleterenewdomainbtn"
                                                    class="btn btn-danger deleterenewdomainbtn">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                                <button data-id="{{ $renew->id }}"
                                                    class="btn btn-primary updrenewdomainbtn" data-toggle="modal"
                                                    data-target="#updateRenewDomainModal-{{ $renew->id }}">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                {{-- POPUP --}}
                                                <div id=" {{ $renew->id }}" class="popup-container">
                                                    <div class="popup-content">
                                                        <a href="#" class="close">&times;</a>
                                                        <form method="post" enctype="multipart/form-data"
                                                            id="post-form" data-id="cid">
                                                            <input type="hidden" id="cid" class="cid"
                                                                value="{{ $renew->id }}" name="cid">
                                                            @csrf
                                                            <input type="hidden" name="slug" class="slug"
                                                                value="{{ $slug ?? '' }}">
                                                            <div class="card p-2">
                                                                <h3>UPDATE 24*7</h3>
                                                                <div class="row">
                                                                    <div class="col-lg-6">
                                                                        <label for="" class="text-dark"> Title
                                                                        </label>
                                                                        <input type="text" name="title"
                                                                            id="updatetitle"
                                                                            class="form-control updatetitle"
                                                                            value="{{ $renew->title }}" required>
                                                                    </div>
                                                                    <div class="col-lg-12">
                                                                        <label for="" class="text-dark">
                                                                            Description </label>
                                                                        <textarea name="desc" id="renewdomaindesc" class="form-control renewdomaindesc"></textarea>
                                                                    </div>
                                                                    <div class="col-lg-3">
                                                                        <button id="updatesupportbtn"
                                                                            data-id="{{ $renew->id }}"
                                                                            class="btn btn-primary mt-3 updatesupportbtn">update</button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                                {{-- End popup --}}
                                            </div>
                                            <div class="card-body">
                                                <h3>{{ $renew->title ?? '' }}</h3>
                                                {{-- <h4>{{ $renew->subtitle ?? '' }}</h4> --}}
                                                <p>{{ $renew->desc ?? '' }}</p>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <div class="row showrenewdomaindata" id="showrenewdomaindata">
                                @foreach ($renewSupports as $renew)
                                    <div class="col-lg-4">
                                        <div class="card shadow renewdata" id="renew-card-{{ $renew->id }}">
                                            <div class="card-header">
                                                <button data-id="{{ $renew->id }}"
                                                    class="btn btn-danger deleterenewdomainbtn">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                                <button data-id="{{ $renew->id }}"
                                                    class="btn btn-primary updrenewdomainbtn" data-toggle="modal"
                                                    data-target="#updateRenewDomainModal-{{ $renew->id }}">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                            </div>

                                            {{-- Popup --}}
                                            <div id="updateRenewDomainModal-{{ $renew->id }}" class="modal fade"
                                                tabindex="-1" role="dialog"
                                                aria-labelledby="updateRenewDomainModalLabel-{{ $renew->id }}"
                                                aria-hidden="true">
                                                <div class="modal-dialog" role="document">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title"
                                                                id="updateRenewDomainModalLabel-{{ $renew->id }}">
                                                                Update Domain</h5>
                                                            <button type="button" class="close"
                                                                data-dismiss="modal" aria-label="Close">
                                                                <span aria-hidden="true">&times;</span>
                                                            </button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <form method="post" enctype="multipart/form-data"
                                                                id="post-form">
                                                                <input type="hidden" id="cid" class="cid"
                                                                    value="{{ $renew->id }}" name="cid">
                                                                @csrf
                                                                <input type="hidden" name="slug" class="slug"
                                                                    value="{{ $slug ?? '' }}">
                                                                <div class="form-group">
                                                                    <label for="updatetitle"
                                                                        class="text-dark">Title</label>
                                                                    <input type="text" name="title"
                                                                        id="updatetitle"
                                                                        class="form-control updatetitle"
                                                                        value="{{ $renew->title }}" required>
                                                                </div>
                                                                <div class="form-group">
                                                                    <label for="renewdomaindesc"
                                                                        class="text-dark">Description</label>
                                                                    <textarea name="desc" id="renewdomaindesc" class="form-control renewdomaindesc">{{ $renew->desc ?? '' }}</textarea>
                                                                </div>
                                                                <div class="form-group">
                                                                    <button id="updatesupportbtn"
                                                                        data-id="{{ $renew->id }}"
                                                                        class="btn btn-primary updatesupportbtn">Update</button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            {{-- End Popup --}}

                                            <div class="card-body">
                                                <h3>{{ $renew->title ?? '' }}</h3>
                                                <p>{{ $renew->desc ?? '' }}</p>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>



                        </div>
                    </div>
                </div>

                {{-- SUPPORT --}}
                <div class="card shadow">
                    <div class="card-header" id="headingSix">
                        <h5 class="mb-0">
                            <button class="btn btn-link collapsed" type="button" data-toggle="collapse"
                                data-target="#collapseSix" aria-expanded="false" aria-controls="collapseSix">
                                SUPPORT
                            </button>
                        </h5>
                    </div>
                    <div id="collapseSix" class="collapse" aria-labelledby="headingSix"
                        data-parent="#accordionExample">
                        <div class="card-body">
                            <div class="Supportdata" id="Supportdata">
                                <form id="updateSupporttitleForm" method="post">
                                    @csrf
                                    <input type="hidden" class="slug" name="slug"
                                        value="{{ $slug ?? '' }}">
                                    <div class="card p-2">
                                        <label for="" class="text-dark">Default Title </label>
                                        <input type="text" name="title" class="form-control"
                                            value="{{ $single->support_title ?? '' }}">

                                        <label for="" class="text-dark">Orange Title</label>
                                        <input type="text" name="orange_title" class="form-control"
                                            value="{{ $single->support_orange_title ?? '' }}">

                                        <label for="" class="text-dark"> <b>Sub Title</b> </label>
                                        <textarea name="desc" class="form-control editor">{{ $single->support_desc ?? '' }}</textarea>
                                        <button class="btn btn-primary mt-3">Update</button>
                                    </div>
                                </form>
                            </div>
                            <form method="post" data-id="cid">
                                <input type="hidden" id="cid" class="cid" value="0" name="cid">
                                @csrf
                                <input type="hidden" class="slug" name="slug" value="{{ $slug ?? '' }}">
                                <div class="card p-2">
                                    <h3>ADD 24*7 CARD</h3>
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <label for="" class="text-dark"> Title </label>
                                            <input type="text" name="title" id="supporttitle"
                                                class="form-control supporttitle" required>
                                        </div>
                                        <div class="col-lg-6">
                                            <label for="" class="text-dark"> Icon </label>
                                            <input type="text" name="icon" id="supporticon"
                                                class="form-control supporticon">
                                            <a href="https://fontawesome.com/icons" target="_blank">View
                                                Icon List</a>
                                        </div>
                                        <div class="col-lg-6">
                                            <label for="" class="text-dark"> Link </label>
                                            <input type="text" name="link" id="supportlink"
                                                class="form-control supportlink">
                                        </div>
                                        <div class="col-lg-1">
                                            <button id="addsupport"
                                                class="btn btn-primary mt-3 addsupport">ADD</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                            <div class="row showsupport" id="sortanytime">
                                @foreach ($anytimes as $anytime)
                                    <div class="col-lg-3">
                                        <div class="card shadow anytimedata" id="{{ $anytime->id }}">
                                            <div class="card-header">
                                                <a
                                                    href="{{ url('admin/sharedhosting/delete-feature/' . $anytime->id . '/' . $slug) }}">
                                                    <button data-id="{{ $anytime->id }}"
                                                        data-slug="{{ $slug }}" id="deletesupportbtn"
                                                        class="btn btn-danger deletesupportbtn"><i
                                                            class="fa fa-trash"></i></button>
                                                </a>
                                                <a href="# {{ $anytime->title }}"><button
                                                        data-id="{{ $anytime->id }}"
                                                        class="btn btn-primary updsupportbtn"><i
                                                            class="fas fa-edit"></i></button></a>
                                                {{-- POPUP --}}
                                                <div id=" {{ $anytime->title }}" class="popup-container">
                                                    <div class="popup-content">
                                                        <a href="#" class="close">&times;</a>
                                                        <form method="post" enctype="multipart/form-data"
                                                            id="post-form" data-id="cid">
                                                            <input type="hidden" id="cid" class="cid"
                                                                value="{{ $anytime->id }}" name="cid">
                                                            @csrf
                                                            <input type="hidden" name="slug" class="slug"
                                                                value="{{ $slug ?? '' }}">
                                                            <div class="card p-2">
                                                                <h3>UPDATE 24*7</h3>
                                                                <div class="row">
                                                                    <div class="col-lg-6">
                                                                        <label for="" class="text-dark"> Title
                                                                        </label>
                                                                        <input type="text" name="title"
                                                                            id="updatetitle"
                                                                            class="form-control updatetitle"
                                                                            value="{{ $anytime->title }}" required>
                                                                    </div>
                                                                    <div class="col-lg-6">
                                                                        <label for="" class="text-dark"> Icon
                                                                        </label>
                                                                        <input type="text" name="icon"
                                                                            id="updateicon"
                                                                            class="form-control updateicon"
                                                                            value="{{ $anytime->icon }}">
                                                                    </div>
                                                                    <div class="col-lg-6">
                                                                        <label for="" class="text-dark"> Link
                                                                        </label>
                                                                        <input type="text" name="link"
                                                                            id="updatelink"
                                                                            class="form-control updatelink"
                                                                            value="{{ $anytime->link ?? '' }}">
                                                                    </div>
                                                                    <div class="col-lg-3">
                                                                        <button id="updatesupportbtn"
                                                                            data-id="{{ $anytime->id }}"
                                                                            class="btn btn-primary mt-3 updatesupportbtn">update</button>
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
                                                <h3>{{ $anytime->title ?? '' }}</h3>
                                                <p>{{ $anytime->link ?? '' }}</p>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                {{-- WHY WE CHOSE VNET --}}
                <div class="card shadow ui-state-default sortsection" data-id="4">
                    <div class="card-header" id="headingFour">
                        <h5 class="mb-0">
                            <button class="btn btn-link collapsed" type="button" data-toggle="collapse"
                                data-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                                WHY WE CHOSE VNET?
                            </button>
                        </h5>
                    </div>
                    <div id="collapseFour" class="collapse" aria-labelledby="headingFour"
                        data-parent="#accordionExample">
                        <div class="card-body">
                            <div class="supportsdata" id="supportsdata">
                                <form id="updatewhyvnetForm" method="post">
                                    @csrf
                                    <input type="hidden" name="slug" class="slug"
                                        value="{{ $slug ?? '' }}">
                                    <div class="card p-2 showsupportdata">
                                        <label for="" class="text-dark"> Default Title </label>
                                        <input type="text" name="title" class="form-control title"
                                            value="{{ $single->why_vnet_title ?? '' }}">
                                        <label for="" class="text-dark">Orange Title</label>
                                        <input type="text" name="orange_title" class="form-control orange_title"
                                            value="{{ $single->why_vnet_orange_title ?? '' }}">
                                        <label for="" class="text-dark"> <b>Sub Title</b> </label>
                                        <textarea name="desc" class="form-control desc editor">{{ $single->why_vnet_desc ?? '' }}</textarea>

                                        <button class="btn btn-primary mt-3">Update</button>
                                    </div>
                                </form>
                            </div>
                            <form method="post" data-id="cid">
                                <input type="hidden" id="cid" class="cid" value="0" name="cid">
                                @csrf
                                <input type="hidden" name="slug" class="slug" value="{{ $slug ?? '' }}">
                                <div class="card p-2">
                                    <h3>ADD WHY WE CHOOSE VNET? CARD</h3>
                                    <div class="row">

                                        <div class="col-lg-6">
                                            <label for="" class="text-dark"> Title </label>
                                            <input type="text" id="whyvnettitle" name="title"
                                                class="form-control whyvnettitle" required>
                                        </div>

                                        <div class="col-lg-6">
                                            <label for="" class="text-dark"> Desc </label>
                                            <textarea name="desc" id="whyvnetdesc" class="form-control whyvnetdesc"></textarea>
                                        </div>
                                        <div class="col-lg-6">
                                            <a href="https://fontawesome.com/icons" target="_blank">View Icon
                                                List</a><br>
                                            <label for="" class="text-dark"> Icon </label>
                                            <input type="text" id="whyvneticon" name="icon"
                                                class="form-control whyvneticon">
                                        </div>
                                        <div class="col-lg-6">
                                            <button id="addsupport"
                                                class="btn btn-primary mt-3 addwhyvnetbtn">ADD</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                            <div class="row showwhyvnetdata" id="showwhyvnetdata">
                                @foreach ($supports as $support)
                                    <div class="col-lg-4">
                                        <div class="card shadow supportdata" id="{{ $support->id }}">
                                            <div class="card-header">
                                                <button data-id="{{ $support->id }}"
                                                    data-slug="{{ $slug }}" id="deletewhyvnetbtn"
                                                    class="btn btn-danger deletewhyvnetbtn"><i
                                                        class="fa fa-trash"></i></button>
                                                <a href="# {{ $support->id }}"><button
                                                        data-id="{{ $support->id }}"
                                                        class="btn btn-primary updsupportbtn" id=""><i
                                                            class="fas fa-edit"></i></button></a>
                                                {{-- POPUP --}}
                                                <div id=" {{ $support->id }}" class="popup-container">
                                                    <div class="popup-content">
                                                        <a href="#" class="close">&times;</a>
                                                        <form method="post" enctype="multipart/form-data"
                                                            id="post-form" data-id="cid">
                                                            <input type="hidden" id="cid" class="cid"
                                                                value="{{ $support->id }}" name="cid">
                                                            @csrf
                                                            <input type="hidden" name="slug" class="slug"
                                                                value="{{ $slug ?? '' }}">
                                                            <div class="card p-2">
                                                                <h3>UPDATE ADD WHY WE CHOOSE VNET </h3>

                                                                <div class="row">

                                                                    <div class="col-lg-6">
                                                                        <label for="" class="text-dark"> Title
                                                                        </label>
                                                                        <input type="text" name="title"
                                                                            id="updatewhyvnettitle"
                                                                            class="form-control updatewhyvnettitle"
                                                                            value="{{ $support->title ?? '' }}"
                                                                            required>
                                                                    </div>

                                                                    <div class="col-lg-6">
                                                                        <label for="" class="text-dark"> Desc
                                                                        </label>
                                                                        <textarea name="desc" id="updatewhyvnetdesc" class="form-control updatewhyvnetdesc editor">{{ $support->desc ?? '' }}</textarea>
                                                                    </div>
                                                                    <div class="col-lg-6">
                                                                        <a href="https://fontawesome.com/icons"
                                                                            target="_blank">View
                                                                            Icon
                                                                            List</a><br>
                                                                        <label for="" class="text-dark"> Icon
                                                                        </label>
                                                                        <input type="text" name="icon"
                                                                            id="updatewhyvneticon"
                                                                            class="form-control updatewhyvneticon"
                                                                            value="{{ $support->icon }}">
                                                                    </div>
                                                                    <div class="col-lg-6">
                                                                        <button id="updatewhyvnetbtn"
                                                                            data-id="{{ $support->id }}"
                                                                            class="btn btn-primary mt-3 updatewhyvnetbtn">Update</button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                                {{-- End popup --}}
                                            </div>
                                            <div class="card-body">
                                                <h4 class="text-center"><?php echo $support->icon; ?></h4>
                                                <h3>{{ $support->title ?? '' }}</h3>
                                                <p>{{ $support->desc ?? '' }}</p>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            @if ($slug == 'new-domain-price')
                {{-- POPULAR DOMAIN PRICE --}}
                <div class="card shadow ui-state-default sortsection" data-id="1">
                    <div class="card-header" id="headingOne">
                        <h5 class="mb-0">
                            <button class="btn btn-link" type="button" data-toggle="collapse"
                                data-target="#populardomain" aria-expanded="false" aria-controls="populardomain">
                                POPULAR DOMAIN PRICE
                            </button>
                        </h5>
                    </div>
                    <div id="populardomain" class="collapse " aria-labelledby="headingOne"
                        data-parent="#populardomain">
                        <div class="card-body">
                            <div class="card-wrap">
                                <form id="populardomainForm" method="post">
                                    @csrf
                                    <input type="hidden" class="slug" name="slug"
                                        value="{{ $slug ?? '' }}">
                                    <div class="card p-2">
                                        <label for="title" class="text-dark">Default Title</label>
                                        <input type="text" name="title" class="form-control"
                                            value="{{ $single->price_title ?? '' }}" id="title">

                                        <label for="orange_title" class="text-dark">Orange Title</label>
                                        <input type="text" name="orange_title" class="form-control"
                                            value="{{ $single->price_orange_title ?? '' }}" id="orange_title">

                                        <label for="desc" class="text-dark"><b>Sub Title</b></label>
                                        <textarea name="desc" class="form-control editor" id="desc">{{ $single->price_desc ?? '' }}</textarea>

                                        <button type="submit" class="btn btn-primary mt-3">Update</button>
                                    </div>
                                </form>
                            </div>
                            <form method="post" data-id="cid">
                                <input type="hidden" id="cid" class="cid" value="0" name="cid">
                                @csrf
                                <input type="hidden" name="slug" class="slug" value="{{ $slug ?? '' }}">
                                <div class="card p-2">
                                    <div class="row">

                                        <div class="col-lg-6">
                                            <label for="" class="text-dark"> Domain Extension Name </label>
                                            <input type="text" id="domainextension" name="domainextension"
                                                class="form-control perfecttitle" required>
                                        </div>

                                        <div class="col-lg-6">
                                            <label for="" class="text-dark"> New Price </label>
                                            <input type="text" id="domainprice" name="domainprice"
                                                class="form-control domainprice" required>
                                        </div>

                                        {{-- <div class="col-lg-6">
                                            <label for="" class="text-dark"> Renew Price </label>
                                            <input type="text" id="domainrenewprice" name="domainrenewprice"
                                                class="form-control domainrenewprice" required>
                                        </div>

                                        <div class="col-lg-6">
                                            <label for="" class="text-dark"> Transfer Price </label>
                                            <input type="text" id="transferprice" name="transferprice"
                                                class="form-control transferprice" required>
                                        </div> --}}

                                        <div class="col-lg-6">
                                            <button id="addoopulardomainbtn"
                                                class="btn btn-primary mt-3 addoopulardomainbtn">ADD</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead class="thead-dark">
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">Domain Extension Name</th>
                                        <th scope="col">New Price</th>
                                        {{-- <th scope="col">Renew Price</th>
                                        <th scope="col">Transfer Price</th> --}}
                                        <th scope="col">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="showpopulardomainprice" id="showpopulardomainprice">
                                    @foreach ($populardomainList as $index => $support)
                                        <tr id="{{ $support->id }}">
                                            <th scope="row">{{ $index + 1 }}</th>
                                            <td>
                                                <input type="text" class="form-control domainextension"
                                                    value="{{ $support->domain_extension ?? '' }}"
                                                    data-id="{{ $support->id }}">
                                            </td>
                                            <td>
                                                <input type="hidden" name="slug" class="form-control slug"
                                                    value="{{ $support->slug }}">
                                                <input type="text" class="form-control domainprice"
                                                    value="{{ $support->domain_new_price ?? '' }}"
                                                    data-id="{{ $support->id }}">
                                            </td>
                                            {{-- <td>
                                                <input type="text" class="form-control domainrenewprice"
                                                    value="{{ $support->domain_renew_price ?? '' }}"
                                                    data-id="{{ $support->id }}">
                                            </td>
                                            <td>
                                                <input type="text" class="form-control transferprice"
                                                    value="{{ $support->domain_transfer_price ?? '' }}"
                                                    data-id="{{ $support->id }}">
                                            </td> --}}
                                            <td>
                                                <button class="btn btn-primary update-popular-domain-cost"
                                                    data-id="{{ $support->id }}">Update</button>
                                                <button class="btn btn-danger delete-popular-domain-cost"
                                                    data-id="{{ $support->id }}"
                                                    data-slug="{{ $support->slug }}">Delete</button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>

                            </table>
                        </div>

                    </div>


                </div>

                {{-- MORE Extension Price --}}
                <div class="card shadow ui-state-default sortsection" data-id="1">
                    <div class="card-header" id="headingOne">
                        <h5 class="mb-0">
                            <button class="btn btn-link" type="button" data-toggle="collapse"
                                data-target="#moredomain" aria-expanded="false" aria-controls="moredomain">
                                MORE EXTENSION PRICE
                            </button>
                        </h5>
                    </div>
                    <div id="moredomain" class="collapse " aria-labelledby="headingOne" data-parent="#moredomain">
                        <div class="card-body">
                            <div class="card-wrap">
                                <form id="moredomainForm" method="post">
                                    @csrf
                                    <input type="hidden" class="slug" name="slug"
                                        value="{{ $slug ?? '' }}">
                                    <div class="card p-2">
                                        <label for="title" class="text-dark">Default Title</label>
                                        <input type="text" name="title" class="form-control"
                                            value="{{ $single->more_domain_title ?? '' }}" id="title">

                                        <label for="orange_title" class="text-dark">Orange Title</label>
                                        <input type="text" name="orange_title" class="form-control"
                                            value="{{ $single->more_domain_orange_title ?? '' }}" id="orange_title">

                                        <label for="desc" class="text-dark"><b>Sub Title</b></label>
                                        <textarea name="desc" class="form-control editor" id="desc">{{ $single->more_domain_desc ?? '' }}</textarea>

                                        <button type="submit" class="btn btn-primary mt-3">Update</button>
                                    </div>
                                </form>
                            </div>
                            <form method="post" data-id="cid">
                                <input type="hidden" id="cid" class="cid" value="0" name="cid">
                                @csrf
                                <input type="hidden" name="slug" class="slug" value="{{ $slug ?? '' }}">
                                <div class="card p-2">
                                    <div class="row">

                                        <div class="col-lg-6">
                                            <label for="" class="text-dark"> Domain Extension Name </label>
                                            <input type="text" id="moredomainextension" name="moredomainextension"
                                                class="form-control perfecttitle" required>
                                        </div>

                                        <div class="col-lg-6">
                                            <label for="" class="text-dark"> New Price </label>
                                            <input type="text" id="moredomainprice" name="moredomainprice"
                                                class="form-control moredomainprice" required>
                                        </div>

                                        {{-- <div class="col-lg-6">
                                            <label for="" class="text-dark"> Renew Price </label>
                                            <input type="text" id="domainrenewprice" name="domainrenewprice"
                                                class="form-control domainrenewprice" required>
                                        </div>

                                        <div class="col-lg-6">
                                            <label for="" class="text-dark"> Transfer Price </label>
                                            <input type="text" id="transferprice" name="transferprice"
                                                class="form-control transferprice" required>
                                        </div> --}}

                                        <div class="col-lg-6">
                                            <button id="addmoredomainbtn"
                                                class="btn btn-primary mt-3 addmoredomainbtn">ADD</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead class="thead-dark">
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">Domain Extension Name</th>
                                        <th scope="col">New Price</th>
                                        {{-- <th scope="col">Renew Price</th>
                                        <th scope="col">Transfer Price</th> --}}
                                        <th scope="col">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="showmoredomaindata" id="showmoredomaindata">
                                    @foreach ($showmoredomaindata as $index => $support)
                                        <tr id="{{ $support->id }}">
                                            <th scope="row">{{ $index + 1 }}</th>
                                            <td>
                                                <input type="text" class="form-control domainextension"
                                                    value="{{ $support->domain_extension ?? '' }}"
                                                    data-id="{{ $support->id }}">
                                            </td>
                                            <td>
                                                <input type="hidden" name="slug" class="form-control slug"
                                                    value="{{ $support->slug }}">
                                                <input type="text" class="form-control domainprice"
                                                    value="{{ $support->domain_new_price ?? '' }}"
                                                    data-id="{{ $support->id }}">
                                            </td>
                                            {{-- <td>
                                                <input type="text" class="form-control domainrenewprice"
                                                    value="{{ $support->domain_renew_price ?? '' }}"
                                                    data-id="{{ $support->id }}">
                                            </td>
                                            <td>
                                                <input type="text" class="form-control transferprice"
                                                    value="{{ $support->domain_transfer_price ?? '' }}"
                                                    data-id="{{ $support->id }}">
                                            </td> --}}
                                            <td>
                                                <button class="btn btn-primary update-more-domain-cost"
                                                    data-id="{{ $support->id }}">Update</button>
                                                <button class="btn btn-danger delete-more-domain-cost"
                                                    data-id="{{ $support->id }}"
                                                    data-slug="{{ $support->slug }}">Delete</button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>

                            </table>
                        </div>

                    </div>


                </div>
            @endif

            @if ($slug == 'renewal-price')
                {{-- POPULAR DOMAIN PRICE --}}
                <div class="card shadow ui-state-default sortsection" data-id="1">
                    <div class="card-header" id="headingOne">
                        <h5 class="mb-0">
                            <button class="btn btn-link" type="button" data-toggle="collapse"
                                data-target="#populardomain" aria-expanded="false" aria-controls="populardomain">
                                POPULAR DOMAIN PRICE
                            </button>
                        </h5>
                    </div>
                    <div id="populardomain" class="collapse " aria-labelledby="headingOne"
                        data-parent="#populardomain">
                        <div class="card-body">
                            <div class="card-wrap">
                                <form id="renewalpopulardomainForm" method="post">
                                    @csrf
                                    <input type="hidden" class="slug" name="slug"
                                        value="{{ $slug ?? '' }}">
                                    <div class="card p-2">
                                        <label for="title" class="text-dark">Default Title</label>
                                        <input type="text" name="title" class="form-control"
                                            value="{{ $single->price_title ?? '' }}" id="title">

                                        <label for="orange_title" class="text-dark">Orange Title</label>
                                        <input type="text" name="orange_title" class="form-control"
                                            value="{{ $single->price_orange_title ?? '' }}" id="orange_title">

                                        <label for="desc" class="text-dark"><b>Sub Title</b></label>
                                        <textarea name="desc" class="form-control editor" id="desc">{{ $single->price_desc ?? '' }}</textarea>

                                        <button type="submit" class="btn btn-primary mt-3">Update</button>
                                    </div>
                                </form>
                            </div>
                            <form method="post" data-id="cid">
                                <input type="hidden" id="cid" class="cid" value="0"
                                    name="cid">
                                @csrf
                                <input type="hidden" name="slug" class="slug"
                                    value="{{ $slug ?? '' }}">
                                <div class="card p-2">
                                    <div class="row">

                                        <div class="col-lg-6">
                                            <label for="" class="text-dark"> Domain Extension Name </label>
                                            <input type="text" id="renewaldomainextension"
                                                name="renewaldomainextension"
                                                class="form-control renewaldomainextension" required>
                                        </div>

                                        <div class="col-lg-6">
                                            <label for="" class="text-dark"> Renew Price </label>
                                            <input type="text" id="renewaldomainprice"
                                                name="renewaldomainprice" class="form-control renewaldomainprice"
                                                required>
                                        </div>

                                        <div class="col-lg-6">
                                            <button id="addoopulardomainbtn"
                                                class="btn btn-primary mt-3 renewaladdoopulardomainbtn">ADD</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead class="thead-dark">
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">Domain Extension Name</th>
                                        <th scope="col">Renew Price</th>
                                        <th scope="col">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="showpopulardomainprice" id="showpopulardomainprice">
                                    @foreach ($populardomainList as $index => $support)
                                        <tr id="{{ $support->id }}">
                                            <th scope="row">{{ $index + 1 }}</th>
                                            <td>
                                                <input type="text" class="form-control renewaldomainextension"
                                                    value="{{ $support->domain_extension ?? '' }}"
                                                    data-id="{{ $support->id }}">
                                            </td>
                                            <td>
                                                <input type="hidden" name="slug" class="form-control slug"
                                                    value="{{ $support->slug }}">
                                                <input type="text" class="form-control renewaldomainprices"
                                                    value="{{ $support->domain_renew_price ?? '' }}"
                                                    data-id="{{ $support->id }}">
                                            </td>
                                            <td>
                                                <button class="btn btn-primary update-popular-renew-domain-cost"
                                                    data-id="{{ $support->id }}">Update</button>
                                                <button class="btn btn-danger delete-popular-renew-domain-cost"
                                                    data-id="{{ $support->id }}"
                                                    data-slug="{{ $support->slug }}">Delete</button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>

                            </table>
                        </div>

                    </div>


                </div>

                {{-- MORE Extension Price --}}
                <div class="card shadow ui-state-default sortsection" data-id="1">
                    <div class="card-header" id="headingOne">
                        <h5 class="mb-0">
                            <button class="btn btn-link" type="button" data-toggle="collapse"
                                data-target="#renewmoredomain" aria-expanded="false"
                                aria-controls="renewmoredomain">
                                MORE EXTENSION PRICE
                            </button>
                        </h5>
                    </div>
                    <div id="renewmoredomain" class="collapse " aria-labelledby="headingOne"
                        data-parent="#renewmoredomain">
                        <div class="card-body">
                            <div class="card-wrap">
                                <form id="morerenewdomainform" method="post">
                                    @csrf
                                    <input type="hidden" class="slug" name="slug"
                                        value="{{ $slug ?? '' }}">
                                    <div class="card p-2">
                                        <label for="title" class="text-dark">Default Title</label>
                                        <input type="text" name="title" class="form-control"
                                            value="{{ $single->more_domain_title ?? '' }}" id="title">

                                        <label for="orange_title" class="text-dark">Orange Title</label>
                                        <input type="text" name="orange_title" class="form-control"
                                            value="{{ $single->more_domain_orange_title ?? '' }}"
                                            id="orange_title">

                                        <label for="desc" class="text-dark"><b>Sub Title</b></label>
                                        <textarea name="desc" class="form-control editor" id="desc">{{ $single->more_domain_desc ?? '' }}</textarea>

                                        <button type="submit" class="btn btn-primary mt-3">Update</button>
                                    </div>
                                </form>
                            </div>
                            <form method="post" data-id="cid">
                                <input type="hidden" id="cid" class="cid" value="0"
                                    name="cid">
                                @csrf
                                <input type="hidden" name="slug" class="slug"
                                    value="{{ $slug ?? '' }}">
                                <div class="card p-2">
                                    <div class="row">

                                        <div class="col-lg-6">
                                            <label for="" class="text-dark"> Domain Extension Name </label>
                                            <input type="text" id="morerenewdomainextension"
                                                name="morerenewdomainextension" class="form-control perfecttitle"
                                                required>
                                        </div>

                                        <div class="col-lg-6">
                                            <label for="" class="text-dark"> Renew Price </label>
                                            <input type="text" id="morerenewdomainrenewprice"
                                                name="morerenewdomainrenewprice"
                                                class="form-control morerenewdomainrenewprice" required>
                                        </div>


                                        <div class="col-lg-6">
                                            <button id="addmorerenewdomainbtn"
                                                class="btn btn-primary mt-3 addmorerenewdomainbtn">ADD</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead class="thead-dark">
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">Domain Extension Name</th>
                                        <th scope="col">Renew Price</th>
                                        <th scope="col">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="showmorerenewdomaindata" id="showmorerenewdomaindata">
                                    @foreach ($showmoredomaindata as $index => $support)
                                        <tr id="{{ $support->id }}">
                                            <th scope="row">{{ $index + 1 }}</th>
                                            <td>
                                                <input type="text" class="form-control renewmoredomainextension"
                                                    value="{{ $support->domain_extension ?? '' }}"
                                                    data-id="{{ $support->id }}">
                                            </td>
                                            <td>
                                                <input type="hidden" name="slug" class="form-control slug"
                                                    value="{{ $support->slug }}">
                                                <input type="text" class="form-control renewmoredomainrenewprice"
                                                    value="{{ $support->domain_renew_price ?? '' }}"
                                                    data-id="{{ $support->id }}">
                                            </td>
                                            <td>
                                                <button class="btn btn-primary update-more-renew-domain-cost"
                                                    data-id="{{ $support->id }}">Update</button>
                                                <button class="btn btn-danger delete-more-renew-domain-cost"
                                                    data-id="{{ $support->id }}"
                                                    data-slug="{{ $support->slug }}">Delete</button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>

                            </table>
                        </div>

                    </div>


                </div>
            @endif

            @if ($slug == 'transfer-price')
                {{-- TRANSFER DOMAIN PRICE --}}
                <div class="card shadow ui-state-default sortsection" data-id="1">
                    <div class="card-header" id="headingOne">
                        <h5 class="mb-0">
                            <button class="btn btn-link" type="button" data-toggle="collapse"
                                data-target="#populardomain" aria-expanded="false" aria-controls="populardomain">
                                POPULAR DOMAIN PRICE
                            </button>
                        </h5>
                    </div>
                    <div id="populardomain" class="collapse " aria-labelledby="headingOne"
                        data-parent="#populardomain">
                        <div class="card-body">
                            <div class="card-wrap">
                                <form id="transferpopulardomainForm" method="post">
                                    @csrf
                                    <input type="hidden" class="slug" name="slug"
                                        value="{{ $slug ?? '' }}">
                                    <div class="card p-2">
                                        <label for="title" class="text-dark">Default Title</label>
                                        <input type="text" name="title" class="form-control"
                                            value="{{ $single->price_title ?? '' }}" id="title">

                                        <label for="orange_title" class="text-dark">Orange Title</label>
                                        <input type="text" name="orange_title" class="form-control"
                                            value="{{ $single->price_orange_title ?? '' }}" id="orange_title">

                                        <label for="desc" class="text-dark"><b>Sub Title</b></label>
                                        <textarea name="desc" class="form-control editor" id="desc">{{ $single->price_desc ?? '' }}</textarea>

                                        <button type="submit" class="btn btn-primary mt-3">Update</button>
                                    </div>
                                </form>
                            </div>
                            <form method="post" data-id="cid">
                                <input type="hidden" id="cid" class="cid" value="0"
                                    name="cid">
                                @csrf
                                <input type="hidden" name="slug" class="slug"
                                    value="{{ $slug ?? '' }}">
                                <div class="card p-2">
                                    <div class="row">

                                        <div class="col-lg-6">
                                            <label for="" class="text-dark"> Domain Extension Name </label>
                                            <input type="text" id="transferdomainextension"
                                                name="transferdomainextension"
                                                class="form-control transferdomainextension" required>
                                        </div>

                                        <div class="col-lg-6">
                                            <label for="" class="text-dark"> Transfer Price </label>
                                            <input type="text" id="transferdomainprice"
                                                name="transferdomainprice" class="form-control transferdomainprice"
                                                required>
                                        </div>

                                        <div class="col-lg-6">
                                            <button id="addoopulardomainbtn"
                                                class="btn btn-primary mt-3 transferaddoopulardomainbtn">ADD</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead class="thead-dark">
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">Domain Extension Name</th>
                                        <th scope="col">Transfer Price</th>
                                        <th scope="col">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="showpopulardomainprice" id="showpopulardomainprice">
                                    @foreach ($populardomainList as $index => $support)
                                        <tr id="{{ $support->id }}">
                                            <th scope="row">{{ $index + 1 }}</th>
                                            <td>
                                                <input type="text" class="form-control transferdomainextension"
                                                    value="{{ $support->domain_extension ?? '' }}"
                                                    data-id="{{ $support->id }}">
                                            </td>
                                            <td>
                                                <input type="hidden" name="slug" class="form-control slug"
                                                    value="{{ $support->slug }}">
                                                <input type="text" class="form-control transferdomainprice"
                                                    value="{{ $support->domain_transfer_price ?? '' }}"
                                                    data-id="{{ $support->id }}">
                                            </td>
                                            <td>
                                                <button class="btn btn-primary update-popular-transfer-domain-cost"
                                                    data-id="{{ $support->id }}">Update</button>
                                                <button class="btn btn-danger delete-popular-transfer-domain-cost"
                                                    data-id="{{ $support->id }}"
                                                    data-slug="{{ $support->slug }}">Delete</button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>

                            </table>
                        </div>

                    </div>


                </div>

                {{-- MORE Extension Price --}}
                <div class="card shadow ui-state-default sortsection" data-id="1">
                    <div class="card-header" id="headingOne">
                        <h5 class="mb-0">
                            <button class="btn btn-link" type="button" data-toggle="collapse"
                                data-target="#transfermoredomain" aria-expanded="false"
                                aria-controls="transfermoredomain">
                                MORE EXTENSION PRICE
                            </button>
                        </h5>
                    </div>
                    <div id="transfermoredomain" class="collapse " aria-labelledby="headingOne"
                        data-parent="#transfermoredomain">
                        <div class="card-body">
                            <div class="card-wrap">
                                <form id="moretransferdomainform" method="post">
                                    @csrf
                                    <input type="hidden" class="slug" name="slug"
                                        value="{{ $slug ?? '' }}">
                                    <div class="card p-2">
                                        <label for="title" class="text-dark">Default Title</label>
                                        <input type="text" name="title" class="form-control"
                                            value="{{ $single->more_domain_title ?? '' }}" id="title">

                                        <label for="orange_title" class="text-dark">Orange Title</label>
                                        <input type="text" name="orange_title" class="form-control"
                                            value="{{ $single->more_domain_orange_title ?? '' }}"
                                            id="orange_title">

                                        <label for="desc" class="text-dark"><b>Sub Title</b></label>
                                        <textarea name="desc" class="form-control editor" id="desc">{{ $single->more_domain_desc ?? '' }}</textarea>

                                        <button type="submit" class="btn btn-primary mt-3">Update</button>
                                    </div>
                                </form>
                            </div>
                            <form method="post" data-id="cid">
                                <input type="hidden" id="cid" class="cid" value="0"
                                    name="cid">
                                @csrf
                                <input type="hidden" name="slug" class="slug"
                                    value="{{ $slug ?? '' }}">
                                <div class="card p-2">
                                    <div class="row">

                                        <div class="col-lg-6">
                                            <label for="" class="text-dark"> Domain Extension Name </label>
                                            <input type="text" id="moretransferdomainextension"
                                                name="moretransferdomainextension" class="form-control perfecttitle"
                                                required>
                                        </div>

                                        <div class="col-lg-6">
                                            <label for="" class="text-dark"> Transfer Price </label>
                                            <input type="text" id="moretransferdomainrenewprice"
                                                name="morerenewdomainrenewprice"
                                                class="form-control moretransferdomainrenewprice" required>
                                        </div>


                                        <div class="col-lg-6">
                                            <button id="addmoretransferdomainbtn"
                                                class="btn btn-primary mt-3 addmoretransferdomainbtn">ADD</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead class="thead-dark">
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">Domain Extension Name</th>
                                        <th scope="col">Transfer Price</th>
                                        <th scope="col">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="showmorerenewdomaindata" id="showmorerenewdomaindata">
                                    @foreach ($showmoredomaindata as $index => $support)
                                        <tr id="{{ $support->id }}">
                                            <th scope="row">{{ $index + 1 }}</th>
                                            <td>
                                                <input type="text" class="form-control transferdomainextensions"
                                                    value="{{ $support->domain_extension ?? '' }}"
                                                    data-id="{{ $support->id }}">
                                            </td>
                                            <td>
                                                <input type="hidden" name="slug" class="form-control slug"
                                                    value="{{ $support->slug }}">
                                                <input type="text" class="form-control transferdomainprices"
                                                    value="{{ $support->domain_transfer_price ?? '' }}"
                                                    data-id="{{ $support->id }}">
                                            </td>
                                            <td>
                                                <button class="btn btn-primary update-more-transfer-domain-cost"
                                                    data-id="{{ $support->id }}">Update</button>
                                                <button class="btn btn-danger delete-more-transfer-domain-cost"
                                                    data-id="{{ $support->id }}"
                                                    data-slug="{{ $support->slug }}">Delete</button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>

                            </table>
                        </div>

                    </div>


                </div>
            @endif

            @if (
                $slug == 'domain-search' ||
                    $slug == 'domain-registration' ||
                    $slug == 'cheapest-in-coin' ||
                    $slug == 'cheapest-com' ||
                    $slug == 'acin-eduin')
                {{-- Have A Domain --}}
                <div class="card shadow ui-state-default sortsection" data-id="1">
                    <div class="card-header" id="headingOne">
                        <h5 class="mb-0">
                            <button class="btn btn-link" type="button" data-toggle="collapse"
                                data-target="#haveadomain" aria-expanded="false" aria-controls="haveadomain">
                                Have A Domain
                            </button>
                        </h5>
                    </div>
                    <div id="haveadomain" class="collapse " aria-labelledby="headingOne"
                        data-parent="#haveadomain">
                        <div class="card-body">
                            <div class="card-wrap">
                                <form id="haveadomainheadingForm" method="post">
                                    @csrf
                                    <input type="hidden" class="slug" name="slug"
                                        value="{{ $slug ?? '' }}">
                                    <div class="card p-2">
                                        <label for="" class="text-dark">Default Title </label>
                                        <input type="text" name="title" class="form-control"
                                            value="{{ $single->addon_title ?? '' }}">

                                        <label for="" class="text-dark">Orange Title</label>
                                        <input type="text" name="orange_title" class="form-control"
                                            value="{{ $single->addon_orange_title ?? '' }}">

                                        <label for="" class="text-dark"> <b>Sub Title</b> </label>
                                        <textarea name="desc" class="form-control editor">{{ $single->addon_desc ?? '' }}</textarea>
                                        <button class="btn btn-primary mt-3">Update</button>
                                    </div>
                                </form>
                            </div>
                            <form method="post" id="uploaddomainimageForm" enctype="multipart/form-data">
                                <input type="hidden" id="cid" class="cid" value="0"
                                    name="cid">
                                @csrf
                                <input type="hidden" class="slug" name="slug"
                                    value="{{ $slug ?? '' }}">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <input type="file" name="image" id="haveadomain"
                                                class="form-control" required>
                                        </div>
                                        <button id="uploaddomainimage"
                                            class="btn btn-primary mt-3 uploaddomainimagebtn">ADD</button>
                                    </div>
                                </div>
                            </form>

                        </div>
                        <div class="row" class="collapse" id="showhaveadomainimagecard">
                            @foreach ($haveaDomain as $items)
                                <div class="col-lg-4">
                                    <div class="card shadow" id="card_{{ $items->id }}">
                                        <div class="card-header">
                                            <button data-id="{{ $items->id }}"
                                                data-slug="{{ $items->slug }}" id="delete_have_a_domain_page"
                                                class="btn btn-danger delete_have_a_domain_page">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                            <a href="#{{ $items->id }}"><button class="btn btn-primary"><i
                                                        class="fas fa-edit"></i></button></a>
                                            {{-- POPUP --}}
                                            <div id="{{ $items->id }}" class="popup-container">
                                                <div class="popup-content">
                                                    <a href="#" class="close">&times;</a>
                                                    <form method="post" enctype="multipart/form-data"
                                                        class="product_update_form" id="imageuploaddomainform"
                                                        data-id="cid">
                                                        @csrf
                                                        <input type="hidden" id="slug" class="slug"
                                                            value="{{ $items->slug }}" name="slug">
                                                        <input type="hidden" id="cid" class="cid"
                                                            value="{{ $items->id }}" name="cid">
                                                        <div class="card p-2">
                                                            <h3>UPDATE IMAGE</h3>
                                                            <div class="row">
                                                                <div class="col-lg-6">
                                                                    <input type="file" name="image"
                                                                        id="haveadomain" class="form-control">
                                                                    <img src="{{ asset('web/images/' . $items->pic) }}"
                                                                        style="width: 50%;" alt="Current Image">
                                                                </div>

                                                                <div class="col-lg-2">
                                                                    <button type="submit"
                                                                        class="btn btn-primary mt-3 upadateimagedomain">Update</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>

                                        </div>
                                        <div class="card-body">
                                            <img src="{{ asset('web/images/' . $items->pic) }}"
                                                style="width: 50%;">
                                        </div>

                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>


                </div>

                {{-- Perfect Domain Name --}}
                <div class="card shadow ui-state-default sortsection" data-id="1">
                    <div class="card-header" id="headingOne">
                        <h5 class="mb-0">
                            <button class="btn btn-link" type="button" data-toggle="collapse"
                                data-target="#perfectdomain" aria-expanded="false" aria-controls="perfectdomain">
                                PERFECT DOMAIN NAME
                            </button>
                        </h5>
                    </div>
                    <div id="perfectdomain" class="collapse " aria-labelledby="headingOne"
                        data-parent="#perfectdomain">
                        <div class="card-body">
                            <div class="card-wrap">
                                <form id="perfectdomainnameform" method="post">
                                    @csrf
                                    <input type="hidden" class="slug" name="slug"
                                        value="{{ $slug ?? '' }}">
                                    <div class="card p-2">
                                        <label for="title" class="text-dark">Default Title</label>
                                        <input type="text" name="title" class="form-control"
                                            value="{{ $single->perfect_domain_title ?? '' }}" id="title">

                                        <label for="orange_title" class="text-dark">Orange Title</label>
                                        <input type="text" name="orange_title" class="form-control"
                                            value="{{ $single->perfect_domain_orange_title ?? '' }}"
                                            id="orange_title">

                                        <label for="desc" class="text-dark"><b>Sub Title</b></label>
                                        <textarea name="desc" class="form-control editor" id="desc">{{ $single->perfect_domain_desc ?? '' }}</textarea>

                                        <button type="submit" class="btn btn-primary mt-3">Update</button>
                                    </div>
                                </form>
                            </div>
                            <form method="post" data-id="cid">
                                <input type="hidden" id="cid" class="cid" value="0"
                                    name="cid">
                                @csrf
                                <input type="hidden" name="slug" class="slug"
                                    value="{{ $slug ?? '' }}">
                                <div class="card p-2">
                                    <div class="row">

                                        <div class="col-lg-6">
                                            <label for="" class="text-dark"> Title </label>
                                            <input type="text" id="perfecttitle" name="title"
                                                class="form-control perfecttitle" required>
                                        </div>

                                        <div class="col-lg-6">
                                            <label for="" class="text-dark"> Desc </label>
                                            <textarea name="desc" id="perfectdesc" class="form-control perfectdesc"></textarea>
                                        </div>
                                        <div class="col-lg-6">
                                            <a href="https://fontawesome.com/icons" target="_blank">View Icon
                                                List</a><br>
                                            <label for="" class="text-dark"> Icon </label>
                                            <input type="text" id="perfecticon" name="icon"
                                                class="form-control perfecticon">
                                        </div>
                                        <div class="col-lg-6">
                                            <button id="addperfectdomainbtn"
                                                class="btn btn-primary mt-3 addperfectdomainbtn">ADD</button>
                                        </div>
                                    </div>
                                </div>
                            </form>

                        </div>
                        <div class="row showperfectdomaindata" id="showperfectdomaindata">
                            @foreach ($perfectDomain as $support)
                                <div class="col-lg-4">
                                    <div class="card shadow showperfectdomaincard" id="{{ $support->id }}">
                                        <div class="card-header">
                                            <button data-id="{{ $support->id }}"
                                                data-slug="{{ $slug }}" id="deleteperfectdomainbtn"
                                                class="btn btn-danger deleteperfectdomainbtn"><i
                                                    class="fa fa-trash"></i></button>
                                            <a href="# {{ $support->id }}"><button
                                                    data-id="{{ $support->id }}"
                                                    class="btn btn-primary updateperfectdomainbtnicon"
                                                    id=""><i class="fas fa-edit"></i></button></a>
                                            {{-- POPUP --}}
                                            <div id=" {{ $support->id }}" class="popup-container">
                                                <div class="popup-content">
                                                    <a href="#" class="close">&times;</a>
                                                    <form method="post" enctype="multipart/form-data"
                                                        id="post-form" data-id="cid">
                                                        <input type="hidden" id="cid" class="cid"
                                                            value="{{ $support->id }}" name="cid">
                                                        @csrf
                                                        <input type="hidden" name="slug" class="slug"
                                                            value="{{ $slug ?? '' }}">
                                                        <div class="card p-2">
                                                            <div class="row">

                                                                <div class="col-lg-6">
                                                                    <label for="" class="text-dark"> Title
                                                                    </label>
                                                                    <input type="text" name="title"
                                                                        id="perfecttitle"
                                                                        class="form-control perfecttitle"
                                                                        value="{{ $support->title ?? '' }}"
                                                                        required>
                                                                </div>

                                                                <div class="col-lg-6">
                                                                    <label for="" class="text-dark"> Desc
                                                                    </label>
                                                                    <textarea name="desc" id="perfectdesc" class="form-control perfectdesc editor">{{ $support->desc ?? '' }}</textarea>
                                                                </div>
                                                                <div class="col-lg-6">
                                                                    <a href="https://fontawesome.com/icons"
                                                                        target="_blank">View
                                                                        Icon
                                                                        List</a><br>
                                                                    <label for="" class="text-dark"> Icon
                                                                    </label>
                                                                    <input type="text" name="icon"
                                                                        id="perfecticon"
                                                                        class="form-control perfecticon"
                                                                        value="{{ $support->icon }}">
                                                                </div>
                                                                <div class="col-lg-6">
                                                                    <button id="updateperfectdomainbtn"
                                                                        data-id="{{ $support->id }}"
                                                                        class="btn btn-primary mt-3 updateperfectdomainbtn">Update</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                            {{-- End popup --}}
                                        </div>
                                        <div class="card-body">
                                            <h4 class="text-center"><?php echo $support->icon; ?></h4>
                                            <h3>{{ $support->title ?? '' }}</h3>
                                            <p>{{ $support->desc ?? '' }}</p>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>


                </div>

                {{-- Cost Of Domain --}}
                <div class="card shadow ui-state-default sortsection" data-id="1">
                    <div class="card-header" id="headingOne">
                        <h5 class="mb-0">
                            <button class="btn btn-link" type="button" data-toggle="collapse"
                                data-target="#costofdomain" aria-expanded="false" aria-controls="costofdomain">
                                COST OF DOMAIN
                            </button>
                        </h5>
                    </div>
                    <div id="costofdomain" class="collapse " aria-labelledby="headingOne"
                        data-parent="#costofdomain">
                        <div class="card-body">
                            <div class="card-wrap">
                                <form id="costofdomainForm" method="post">
                                    @csrf
                                    <input type="hidden" class="slug" name="slug"
                                        value="{{ $slug ?? '' }}">
                                    <div class="card p-2">
                                        <label for="title" class="text-dark">Default Title</label>
                                        <input type="text" name="title" class="form-control"
                                            value="{{ $single->cost_of_domain_title ?? '' }}" id="title">

                                        <label for="orange_title" class="text-dark">Orange Title</label>
                                        <input type="text" name="orange_title" class="form-control"
                                            value="{{ $single->cost_of_domain_orange_title ?? '' }}"
                                            id="orange_title">

                                        <label for="desc" class="text-dark"><b>Sub Title</b></label>
                                        <textarea name="desc" class="form-control editor" id="desc">{{ $single->cost_of_domain_desc ?? '' }}</textarea>

                                        <button type="submit" class="btn btn-primary mt-3">Update</button>
                                    </div>
                                </form>
                            </div>
                            <form method="post" data-id="cid">
                                <input type="hidden" id="cid" class="cid" value="0"
                                    name="cid">
                                @csrf
                                <input type="hidden" name="slug" class="slug"
                                    value="{{ $slug ?? '' }}">
                                <div class="card p-2">
                                    <div class="row">

                                        <div class="col-lg-6">
                                            <label for="" class="text-dark"> Domain Extension Name </label>
                                            <input type="text" id="domainextension" name="domainextension"
                                                class="form-control perfecttitle" required>
                                        </div>

                                        <div class="col-lg-6">
                                            <label for="" class="text-dark"> New Price </label>
                                            <input type="text" id="domainprice" name="domainprice"
                                                class="form-control domainprice" required>
                                        </div>

                                        <div class="col-lg-6">
                                            <label for="" class="text-dark"> Renew Price </label>
                                            <input type="text" id="domainrenewprice" name="domainrenewprice"
                                                class="form-control domainrenewprice" required>
                                        </div>

                                        <div class="col-lg-6">
                                            <label for="" class="text-dark"> Transfer Price </label>
                                            <input type="text" id="transferprice" name="transferprice"
                                                class="form-control transferprice" required>
                                        </div>

                                        <div class="col-lg-6">
                                            <button id="adddomaincostbtn"
                                                class="btn btn-primary mt-3 adddomaincostbtn">ADD</button>
                                        </div>
                                    </div>
                                </div>
                            </form>

                        </div>
                        {{-- <div class="row showdomaincostdata" id="showdomaincostdata">
                            @foreach ($costofDomain as $support)
                                <div class="col-lg-4">
                                    <div class="card shadow showdoomaincostcard" id="{{ $support->id }}">
                                        <div class="card-header">
                                            <button data-id="{{ $support->id }}"
                                                data-slug="{{ $slug }}" id="deletedomaincostbtn"
                                                class="btn btn-danger deletedomaincostbtn"><i
                                                    class="fa fa-trash"></i></button>
                                            <a href="# {{ $support->id }}"><button
                                                    data-id="{{ $support->id }}"
                                                    class="btn btn-primary updatedomaincostbtn" id=""><i
                                                        class="fas fa-edit"></i></button></a>
                                            POPUP
                                            <div id=" {{ $support->id }}" class="popup-container">
                                                <div class="popup-content">
                                                    <a href="#" class="close">&times;</a>
                                                    <form method="post" enctype="multipart/form-data"
                                                        id="post-form" data-id="cid">
                                                        <input type="hidden" id="cid" class="cid"
                                                            value="{{ $support->id }}" name="cid">
                                                        @csrf
                                                        <input type="hidden" name="slug" class="slug"
                                                            value="{{ $slug ?? '' }}">
                                                        <div class="card p-2">
                                                            <div class="row">

                                                                <div class="col-lg-6">
                                                                    <label for="" class="text-dark"> Domain
                                                                        Extension Name </label>
                                                                    <input type="text" id="domainextension"
                                                                        name="title"
                                                                        class="form-control perfecttitle"
                                                                        value="{{ $support->domain_extension }}"
                                                                        required>
                                                                </div>

                                                                <div class="col-lg-6">
                                                                    <label for="" class="text-dark"> New
                                                                        Price </label>
                                                                    <input type="text" id="domainprice"
                                                                        name="price"
                                                                        class="form-control domainprice"
                                                                        value="{{ $support->domain_new_price ?? '' }}"
                                                                        required>
                                                                </div>

                                                                <div class="col-lg-6">
                                                                    <label for="" class="text-dark"> Renew
                                                                        Price </label>
                                                                    <input type="text" id="domainrenewprice"
                                                                        name="renewprice"
                                                                        class="form-control domainrenewprice"
                                                                        value="{{ $support->domain_renew_price ?? '' }}"
                                                                        required>
                                                                </div>

                                                                <div class="col-lg-6">
                                                                    <label for="" class="text-dark">
                                                                        Transfer Price </label>
                                                                    <input type="text" id="transferprice"
                                                                        name="transferprice"
                                                                        class="form-control transferprice"
                                                                        value="{{ $support->domain_transfer_price ?? '' }}"
                                                                        required>
                                                                </div>

                                                                <div class="col-lg-6">
                                                                    <button id="updatedomaincostbtns"
                                                                        data-id="{{ $support->id }}"
                                                                        class="btn btn-primary mt-3 updatedomaincostbtns">Update</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                            End popup
                                        </div>
                                        <div class="card-body">
                                            <h4 class="text-center"><?php echo $support->domain_extension; ?></h4>
                                            <h3>{{ $support->domain_new_price ?? '' }}</h3>
                                            <p>{{ $support->domain_renew_price ?? '' }}</p>
                                            <p>{{ $support->domain_transfer_price ?? '' }}</p>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div> --}}
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead class="thead-dark">
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">Domain Extension Name</th>
                                        <th scope="col">New Price</th>
                                        <th scope="col">Renew Price</th>
                                        <th scope="col">Transfer Price</th>
                                        <th scope="col">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="showdomaincostdata" id="showdomaincostdata">
                                    @foreach ($costofDomain as $index => $support)
                                        <tr id="{{ $support->id }}">
                                            <th scope="row">{{ $index + 1 }}</th>
                                            <td>
                                                <input type="text" class="form-control domainextension"
                                                    value="{{ $support->domain_extension ?? '' }}"
                                                    data-id="{{ $support->id }}">
                                            </td>
                                            <td>
                                                <input type="hidden" name="slug" class="form-control slug"
                                                    value="{{ $support->slug }}">
                                                <input type="text" class="form-control domainprice"
                                                    value="{{ $support->domain_new_price ?? '' }}"
                                                    data-id="{{ $support->id }}">
                                            </td>
                                            <td>
                                                <input type="text" class="form-control domainrenewprice"
                                                    value="{{ $support->domain_renew_price ?? '' }}"
                                                    data-id="{{ $support->id }}">
                                            </td>
                                            <td>
                                                <input type="text" class="form-control transferprice"
                                                    value="{{ $support->domain_transfer_price ?? '' }}"
                                                    data-id="{{ $support->id }}">
                                            </td>
                                            <td>
                                                <button class="btn btn-primary update-domain-cost"
                                                    data-id="{{ $support->id }}">Update</button>
                                                <button class="btn btn-danger delete-domain-cost"
                                                    data-id="{{ $support->id }}"
                                                    data-slug="{{ $support->slug }}">Delete</button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>

                            </table>
                        </div>

                    </div>


                </div>
            @endif

            @if ($slug == 'transfer-domain')
                <div class="card shadow ui-state-default sortsection" data-id="1">
                    <div class="card-header" id="headingOne">
                        <h5 class="mb-0">
                            <button class="btn btn-link" type="button" data-toggle="collapse"
                                data-target="#domainlist" aria-expanded="false" aria-controls="domainlist">
                                TRANSFER DOMAIN NAME SEARCH SECTION
                            </button>
                        </h5>
                    </div>
                    <div id="domainlist" class="collapse " aria-labelledby="headingOne"
                        data-parent="#domainlist">
                        <div class="card-body">
                            <h4>TRANSFER DOMAIN</h4>
                            <div class="card-wrap">
                                <form id="updateDomaintitleForm" method="post">
                                    @csrf
                                    <input type="hidden" class="slug" name="slug"
                                        value="{{ $slug ?? '' }}">
                                    <div class="card p-2">
                                        <label for="" class="text-dark">Default Title </label>
                                        <input type="text" name="title" class="form-control"
                                            value="{{ $single->domain_title ?? '' }}">

                                        <label for="" class="text-dark">Orange Title</label>
                                        <input type="text" name="orange_title" class="form-control"
                                            value="{{ $single->domain_orange_title ?? '' }}">

                                        <label for="" class="text-dark"> <b>Sub Title</b> </label>
                                        <textarea name="desc" class="form-control editor">{{ $single->domain_desc ?? '' }}</textarea>
                                        <button class="btn btn-primary mt-3">Update</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>


                </div>
                {{-- RENEW DOMAIN SECTION --}}
                <div class="card shadow ui-state-default sortsection" data-id="4">
                    <div class="card-header" id="headingTransferDomain">
                        <h5 class="mb-0">
                            <button class="btn btn-link collapsed" type="button" data-toggle="collapse"
                                data-target="#collapseTransferDomain" aria-expanded="false"
                                aria-controls="collapseTransferDomain">
                                TRANSFER DOMAIN STEPS?
                            </button>
                        </h5>
                    </div>
                    <div id="collapseTransferDomain" class="collapse" aria-labelledby="headingTransferDomain"
                        data-parent="#accordionExample">
                        <div class="card-body">
                            <div class="transferdomain-data" id="transferdomain-data">
                                <form id="updatetransferdomainHeading" method="post">
                                    @csrf
                                    <input type="hidden" name="slug" class="slug"
                                        value="{{ $slug ?? '' }}">
                                    <div class="card p-2 showrenewdomaindata">
                                        <label for="" class="text-dark"> Default Title </label>
                                        <input type="text" name="title" class="form-control title"
                                            value="{{ $single->transfer_domain_title ?? '' }}">
                                        <label for="" class="text-dark">Orange Title</label>
                                        <input type="text" name="orange_title"
                                            class="form-control orange_title"
                                            value="{{ $single->transfer_domain_orange_title ?? '' }}">
                                        <label for="" class="text-dark"> <b>Sub Title</b> </label>
                                        <textarea name="desc" class="form-control desc editor">{{ $single->transfer_domain_desc ?? '' }}</textarea>

                                        <button type="submit" class="btn btn-primary mt-3">Update</button>
                                    </div>
                                </form>
                            </div>

                            <form method="post" id="addtransferdomainFrom">
                                @csrf
                                <input type="hidden" name="slug" class="slug"
                                    value="{{ $slug ?? '' }}">
                                <div class="card p-2">
                                    <h3>TRANSFER DOMAIN STEPS</h3>
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <label for="" class="text-dark"> Title </label>
                                            <input type="text" id="transferdomaintitle" name="title"
                                                class="form-control transferdomaintitle" required>
                                        </div>

                                        <div class="col-lg-12">
                                            <label for="" class="text-dark"> Description </label>
                                            <textarea name="desc" id="transferdomaindesc" class="form-control transferdomaindesc"></textarea>
                                        </div>

                                        <div class="col-lg-12">
                                            <button type="submit" id="addtransferdomainbtn"
                                                class="btn btn-primary mt-3 addtransferdomainbtn">ADD</button>
                                        </div>
                                    </div>
                                </div>
                            </form>

                            <div class="row showtransferdomaindata" id="showtransferdomaindata">
                                @foreach ($transferDomain as $support)
                                    <div class="col-lg-4">
                                        <div class="card shadow supportdata" id="{{ $support->id }}">
                                            <div class="card-header">
                                                <button data-id="{{ $support->id }}"
                                                    data-slug="{{ $slug }}" id="deletetransferdomainbtn"
                                                    class="btn btn-danger deletetransferdomainbtn"><i
                                                        class="fa fa-trash"></i></button>
                                                <a href="# {{ $support->id }}"><button
                                                        data-id="{{ $support->id }}"
                                                        class="btn btn-primary updatetransferdomainicon"
                                                        id=""><i class="fas fa-edit"></i></button></a>
                                                {{-- POPUP --}}
                                                <div id=" {{ $support->id }}" class="popup-container">
                                                    <div class="popup-content">
                                                        <a href="#" class="close">&times;</a>
                                                        <form method="post" enctype="multipart/form-data"
                                                            id="post-form" data-id="cid">
                                                            <input type="hidden" id="cid" class="cid"
                                                                value="{{ $support->id }}" name="cid">
                                                            @csrf
                                                            <input type="hidden" name="slug" class="slug"
                                                                value="{{ $slug ?? '' }}">
                                                            <div class="card p-2">
                                                                <h3>UPADATE STEPS </h3>
                                                                <div class="row">
                                                                    <div class="col-lg-6">
                                                                        <label for="" class="text-dark">
                                                                            Title
                                                                        </label>
                                                                        <input type="text" name="title"
                                                                            id="updatewhyvnettitle"
                                                                            class="form-control updatewhyvnettitle"
                                                                            value="{{ $support->title ?? '' }}"
                                                                            required>
                                                                    </div>

                                                                    <div class="col-lg-6">
                                                                        <label for="" class="text-dark">
                                                                            Desc
                                                                        </label>
                                                                        <textarea name="desc" id="updatewhyvnetdesc" class="form-control updatewhyvnetdesc editor">{{ $support->desc ?? '' }}</textarea>
                                                                    </div>
                                                                    <div class="col-lg-6">
                                                                        <button id="updatewhyvnetbtn"
                                                                            data-id="{{ $support->id }}"
                                                                            class="btn btn-primary mt-3 updatetransferdomainbtn">Update</button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                                {{-- End popup --}}
                                            </div>
                                            <div class="card-body">
                                                <h3>{{ $support->title ?? '' }}</h3>
                                                <p>{{ $support->desc ?? '' }}</p>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                        </div>
                    </div>
                </div>


                {{-- Cost Of Domain --}}
                <div class="card shadow ui-state-default sortsection" data-id="1">
                    <div class="card-header" id="headingOne">
                        <h5 class="mb-0">
                            <button class="btn btn-link" type="button" data-toggle="collapse"
                                data-target="#costofdomain" aria-expanded="false" aria-controls="costofdomain">
                                COST OF DOMAIN
                            </button>
                        </h5>
                    </div>
                    <div id="costofdomain" class="collapse " aria-labelledby="headingOne"
                        data-parent="#costofdomain">
                        <div class="card-body">
                            <div class="card-wrap">
                                <form id="costofdomainForm" method="post">
                                    @csrf
                                    <input type="hidden" class="slug" name="slug"
                                        value="{{ $slug ?? '' }}">
                                    <div class="card p-2">
                                        <label for="title" class="text-dark">Default Title</label>
                                        <input type="text" name="title" class="form-control"
                                            value="{{ $single->cost_of_domain_title ?? '' }}" id="title">

                                        <label for="orange_title" class="text-dark">Orange Title</label>
                                        <input type="text" name="orange_title" class="form-control"
                                            value="{{ $single->cost_of_domain_orange_title ?? '' }}"
                                            id="orange_title">

                                        <label for="desc" class="text-dark"><b>Sub Title</b></label>
                                        <textarea name="desc" class="form-control editor" id="desc">{{ $single->cost_of_domain_desc ?? '' }}</textarea>

                                        <button type="submit" class="btn btn-primary mt-3">Update</button>
                                    </div>
                                </form>
                            </div>
                            <form method="post" data-id="cid">
                                <input type="hidden" id="cid" class="cid" value="0"
                                    name="cid">
                                @csrf
                                <input type="hidden" name="slug" class="slug"
                                    value="{{ $slug ?? '' }}">
                                <div class="card p-2">
                                    <div class="row">

                                        <div class="col-lg-6">
                                            <label for="" class="text-dark"> Domain Extension Name </label>
                                            <input type="text" id="domainextension" name="domainextension"
                                                class="form-control perfecttitle" required>
                                        </div>

                                        <div class="col-lg-6">
                                            <label for="" class="text-dark"> New Price </label>
                                            <input type="text" id="domainprice" name="domainprice"
                                                class="form-control domainprice" required>
                                        </div>

                                        <div class="col-lg-6">
                                            <label for="" class="text-dark"> Renew Price </label>
                                            <input type="text" id="domainrenewprice" name="domainrenewprice"
                                                class="form-control domainrenewprice" required>
                                        </div>

                                        <div class="col-lg-6">
                                            <label for="" class="text-dark"> Transfer Price </label>
                                            <input type="text" id="transferprice" name="transferprice"
                                                class="form-control transferprice" required>
                                        </div>

                                        <div class="col-lg-6">
                                            <button id="adddomaincostbtn"
                                                class="btn btn-primary mt-3 adddomaincostbtn">ADD</button>
                                        </div>
                                    </div>
                                </div>
                            </form>

                        </div>
                        {{-- <div class="row showdomaincostdata" id="showdomaincostdata">
                            @foreach ($costofDomain as $support)
                                <div class="col-lg-4">
                                    <div class="card shadow showdoomaincostcard" id="{{ $support->id }}">
                                        <div class="card-header">
                                            <button data-id="{{ $support->id }}"
                                                data-slug="{{ $slug }}" id="deletedomaincostbtn"
                                                class="btn btn-danger deletedomaincostbtn"><i
                                                    class="fa fa-trash"></i></button>
                                            <a href="# {{ $support->id }}"><button
                                                    data-id="{{ $support->id }}"
                                                    class="btn btn-primary updatedomaincostbtn" id=""><i
                                                        class="fas fa-edit"></i></button></a>
                                            POPUP
                                            <div id=" {{ $support->id }}" class="popup-container">
                                                <div class="popup-content">
                                                    <a href="#" class="close">&times;</a>
                                                    <form method="post" enctype="multipart/form-data"
                                                        id="post-form" data-id="cid">
                                                        <input type="hidden" id="cid" class="cid"
                                                            value="{{ $support->id }}" name="cid">
                                                        @csrf
                                                        <input type="hidden" name="slug" class="slug"
                                                            value="{{ $slug ?? '' }}">
                                                        <div class="card p-2">
                                                            <div class="row">

                                                                <div class="col-lg-6">
                                                                    <label for="" class="text-dark"> Domain
                                                                        Extension Name </label>
                                                                    <input type="text" id="domainextension"
                                                                        name="title"
                                                                        class="form-control perfecttitle"
                                                                        value="{{ $support->domain_extension }}"
                                                                        required>
                                                                </div>

                                                                <div class="col-lg-6">
                                                                    <label for="" class="text-dark"> New
                                                                        Price </label>
                                                                    <input type="text" id="domainprice"
                                                                        name="price"
                                                                        class="form-control domainprice"
                                                                        value="{{ $support->domain_new_price ?? '' }}"
                                                                        required>
                                                                </div>

                                                                <div class="col-lg-6">
                                                                    <label for="" class="text-dark"> Renew
                                                                        Price </label>
                                                                    <input type="text" id="domainrenewprice"
                                                                        name="renewprice"
                                                                        class="form-control domainrenewprice"
                                                                        value="{{ $support->domain_renew_price ?? '' }}"
                                                                        required>
                                                                </div>

                                                                <div class="col-lg-6">
                                                                    <label for="" class="text-dark">
                                                                        Transfer Price </label>
                                                                    <input type="text" id="transferprice"
                                                                        name="transferprice"
                                                                        class="form-control transferprice"
                                                                        value="{{ $support->domain_transfer_price ?? '' }}"
                                                                        required>
                                                                </div>

                                                                <div class="col-lg-6">
                                                                    <button id="updatedomaincostbtns"
                                                                        data-id="{{ $support->id }}"
                                                                        class="btn btn-primary mt-3 updatedomaincostbtns">Update</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                            End popup
                                        </div>
                                        <div class="card-body">
                                            <h4 class="text-center"><?php echo $support->domain_extension; ?></h4>
                                            <h3>{{ $support->domain_new_price ?? '' }}</h3>
                                            <p>{{ $support->domain_renew_price ?? '' }}</p>
                                            <p>{{ $support->domain_transfer_price ?? '' }}</p>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div> --}}
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead class="thead-dark">
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">Domain Extension Name</th>
                                        <th scope="col">New Price</th>
                                        <th scope="col">Renew Price</th>
                                        <th scope="col">Transfer Price</th>
                                        <th scope="col">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="showdomaincostdata" id="showdomaincostdata">
                                    @foreach ($costofDomain as $index => $support)
                                        <tr id="{{ $support->id }}">
                                            <th scope="row">{{ $index + 1 }}</th>
                                            <td>
                                                <input type="text" class="form-control domainextension"
                                                    value="{{ $support->domain_extension ?? '' }}"
                                                    data-id="{{ $support->id }}">
                                            </td>
                                            <td>
                                                <input type="hidden" name="slug" class="form-control slug"
                                                    value="{{ $support->slug }}">
                                                <input type="text" class="form-control domainprice"
                                                    value="{{ $support->domain_new_price ?? '' }}"
                                                    data-id="{{ $support->id }}">
                                            </td>
                                            <td>
                                                <input type="text" class="form-control domainrenewprice"
                                                    value="{{ $support->domain_renew_price ?? '' }}"
                                                    data-id="{{ $support->id }}">
                                            </td>
                                            <td>
                                                <input type="text" class="form-control transferprice"
                                                    value="{{ $support->domain_transfer_price ?? '' }}"
                                                    data-id="{{ $support->id }}">
                                            </td>
                                            <td>
                                                <button class="btn btn-primary update-domain-cost"
                                                    data-id="{{ $support->id }}">Update</button>
                                                <button class="btn btn-danger delete-domain-cost"
                                                    data-id="{{ $support->id }}"
                                                    data-slug="{{ $support->slug }}">Delete</button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>

                            </table>
                        </div>

                    </div>


                </div>

                {{-- Transfer Your Domain --}}
                <div class="card shadow ui-state-default sortsection" data-id="1">
                    <div class="card-header" id="headingOne">
                        <h5 class="mb-0">
                            <button class="btn btn-link" type="button" data-toggle="collapse"
                                data-target="#haveadomain" aria-expanded="false" aria-controls="haveadomain">
                                TRANSFER YOUR DOMAIN SECTION
                            </button>
                        </h5>
                    </div>
                    <div id="haveadomain" class="collapse " aria-labelledby="headingOne"
                        data-parent="#haveadomain">
                        <div class="card-body">
                            <div class="card-wrap">
                                <form id="haveadomainheadingForm" method="post">
                                    @csrf
                                    <input type="hidden" class="slug" name="slug"
                                        value="{{ $slug ?? '' }}">
                                    <div class="card p-2">
                                        <label for="" class="text-dark">Default Title </label>
                                        <input type="text" name="title" class="form-control"
                                            value="{{ $single->addon_title ?? '' }}">

                                        <label for="" class="text-dark">Orange Title</label>
                                        <input type="text" name="orange_title" class="form-control"
                                            value="{{ $single->addon_orange_title ?? '' }}">

                                        <label for="" class="text-dark"> <b>Sub Title</b> </label>
                                        <textarea name="desc" class="form-control editor">{{ $single->addon_desc ?? '' }}</textarea>
                                        <button class="btn btn-primary mt-3">Update</button>
                                    </div>
                                </form>
                            </div>
                            <form method="post" id="uploaddomainimageForm" enctype="multipart/form-data">
                                <input type="hidden" id="cid" class="cid" value="0"
                                    name="cid">
                                @csrf
                                <input type="hidden" class="slug" name="slug"
                                    value="{{ $slug ?? '' }}">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <input type="file" name="image" id="haveadomain"
                                                class="form-control" required>
                                        </div>
                                        <button id="uploaddomainimage"
                                            class="btn btn-primary mt-3 uploaddomainimagebtn">ADD</button>
                                    </div>
                                </div>
                            </form>

                        </div>
                        <div class="row" class="collapse" id="showhaveadomainimagecard">
                            @foreach ($haveaDomain as $items)
                                <div class="col-lg-4">
                                    <div class="card shadow" id="card_{{ $items->id }}">
                                        <!--showhaveadomainimage-->
                                        <div class="card-header">
                                            <button data-id="{{ $items->id }}"
                                                data-slug="{{ $items->slug }}" id="delete_have_a_domain_page"
                                                class="btn btn-danger delete_have_a_domain_page">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                            <a href="#{{ $items->id }}"><button class="btn btn-primary"><i
                                                        class="fas fa-edit"></i></button></a>
                                            {{-- POPUP --}}
                                            <div id="{{ $items->id }}" class="popup-container">
                                                <div class="popup-content">
                                                    <a href="#" class="close">&times;</a>
                                                    <form method="post" enctype="multipart/form-data"
                                                        class="product_update_form" id="imageuploaddomainform"
                                                        data-id="cid">
                                                        @csrf
                                                        <input type="hidden" id="slug" class="slug"
                                                            value="{{ $items->slug }}" name="slug">
                                                        <input type="hidden" id="cid" class="cid"
                                                            value="{{ $items->id }}" name="cid">
                                                        <div class="card p-2">
                                                            <h3>UPDATE IMAGE</h3>
                                                            <div class="row">
                                                                <div class="col-lg-6">
                                                                    <input type="file" name="image"
                                                                        id="haveadomain" class="form-control">
                                                                    <img src="{{ asset('web/images/' . $items->pic) }}"
                                                                        style="width: 50%;" alt="Current Image">
                                                                </div>

                                                                <div class="col-lg-2">
                                                                    <button type="submit"
                                                                        class="btn btn-primary mt-3 upadateimagedomain">Update</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>

                                        </div>
                                        <div class="card-body">
                                            <img src="{{ asset('web/images/' . $items->pic) }}"
                                                style="width: 50%;">
                                        </div>

                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>


                </div>
            @endif

            @if ($slug == 'whois-lookup')
                {{-- Transfer Domain Search Section --}}
                <div class="card shadow ui-state-default sortsection" data-id="1">
                    <div class="card-header" id="headingOne">
                        <h5 class="mb-0">
                            <button class="btn btn-link" type="button" data-toggle="collapse"
                                data-target="#domainlist" aria-expanded="false" aria-controls="domainlist">
                                WHOIS LOOKUP SEARCH
                            </button>
                        </h5>
                    </div>
                    <div id="domainlist" class="collapse " aria-labelledby="headingOne"
                        data-parent="#domainlist">
                        <div class="card-body">
                            <h4>WHOIS LOOKUP SEARCH</h4>
                            <div class="card-wrap">
                                <form id="updateDomaintitleForm" method="post">
                                    @csrf
                                    <input type="hidden" class="slug" name="slug"
                                        value="{{ $slug ?? '' }}">
                                    <div class="card p-2">
                                        <label for="" class="text-dark">Default Title </label>
                                        <input type="text" name="title" class="form-control"
                                            value="{{ $single->domain_title ?? '' }}">

                                        <label for="" class="text-dark">Orange Title</label>
                                        <input type="text" name="orange_title" class="form-control"
                                            value="{{ $single->domain_orange_title ?? '' }}">

                                        <label for="" class="text-dark"> <b>Sub Title</b> </label>
                                        <textarea name="desc" class="form-control editor">{{ $single->domain_desc ?? '' }}</textarea>
                                        <button class="btn btn-primary mt-3">Update</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Whois Lookup Use --}}
                <div class="card shadow ui-state-default sortsection" data-id="1">
                    <div class="card-header" id="headingOne">
                        <h5 class="mb-0">
                            <button class="btn btn-link" type="button" data-toggle="collapse"
                                data-target="#perfectdomain" aria-expanded="false" aria-controls="perfectdomain">
                                WHOIS LOOKUP ABOUT
                            </button>
                        </h5>
                    </div>
                    <div id="perfectdomain" class="collapse " aria-labelledby="headingOne"
                        data-parent="#perfectdomain">
                        <div class="card-body">
                            <div class="card-wrap">
                                <form id="perfectdomainnameform" method="post">
                                    @csrf
                                    <input type="hidden" class="slug" name="slug"
                                        value="{{ $slug ?? '' }}">
                                    <div class="card p-2">
                                        <label for="title" class="text-dark">Default Title</label>
                                        <input type="text" name="title" class="form-control"
                                            value="{{ $single->perfect_domain_title ?? '' }}" id="title">

                                        <label for="orange_title" class="text-dark">Orange Title</label>
                                        <input type="text" name="orange_title" class="form-control"
                                            value="{{ $single->perfect_domain_orange_title ?? '' }}"
                                            id="orange_title">

                                        <label for="desc" class="text-dark"><b>Sub Title</b></label>
                                        <textarea name="desc" class="form-control editor" id="desc">{{ $single->perfect_domain_desc ?? '' }}</textarea>

                                        <button type="submit" class="btn btn-primary mt-3">Update</button>
                                    </div>
                                </form>
                            </div>
                            <form method="post" data-id="cid">
                                <input type="hidden" id="cid" class="cid" value="0"
                                    name="cid">
                                @csrf
                                <input type="hidden" name="slug" class="slug"
                                    value="{{ $slug ?? '' }}">
                                <div class="card p-2">
                                    <div class="row">

                                        <div class="col-lg-6">
                                            <label for="" class="text-dark"> Title </label>
                                            <input type="text" id="perfecttitle" name="title"
                                                class="form-control perfecttitle" required>
                                        </div>

                                        <div class="col-lg-6">
                                            <label for="" class="text-dark"> Desc </label>
                                            <textarea name="desc" id="perfectdesc" class="form-control perfectdesc"></textarea>
                                        </div>
                                        <div class="col-lg-6">
                                            <a href="https://fontawesome.com/icons" target="_blank">View Icon
                                                List</a><br>
                                            <label for="" class="text-dark"> Icon </label>
                                            <input type="text" id="perfecticon" name="icon"
                                                class="form-control perfecticon">
                                        </div>
                                        <div class="col-lg-6">
                                            <button id="addperfectdomainbtn"
                                                class="btn btn-primary mt-3 addperfectdomainbtn">ADD</button>
                                        </div>
                                    </div>
                                </div>
                            </form>

                        </div>
                        <div class="row showperfectdomaindata" id="showperfectdomaindata">
                            @foreach ($perfectDomain as $support)
                                <div class="col-lg-4">
                                    <div class="card shadow showperfectdomaincard" id="{{ $support->id }}">
                                        <div class="card-header">
                                            <button data-id="{{ $support->id }}"
                                                data-slug="{{ $slug }}" id="deleteperfectdomainbtn"
                                                class="btn btn-danger deleteperfectdomainbtn"><i
                                                    class="fa fa-trash"></i></button>
                                            <a href="# {{ $support->id }}"><button
                                                    data-id="{{ $support->id }}"
                                                    class="btn btn-primary updateperfectdomainbtnicon"
                                                    id=""><i class="fas fa-edit"></i></button></a>
                                            {{-- POPUP --}}
                                            <div id=" {{ $support->id }}" class="popup-container">
                                                <div class="popup-content">
                                                    <a href="#" class="close">&times;</a>
                                                    <form method="post" enctype="multipart/form-data"
                                                        id="post-form" data-id="cid">
                                                        <input type="hidden" id="cid" class="cid"
                                                            value="{{ $support->id }}" name="cid">
                                                        @csrf
                                                        <input type="hidden" name="slug" class="slug"
                                                            value="{{ $slug ?? '' }}">
                                                        <div class="card p-2">
                                                            <div class="row">

                                                                <div class="col-lg-6">
                                                                    <label for="" class="text-dark"> Title
                                                                    </label>
                                                                    <input type="text" name="title"
                                                                        id="perfecttitle"
                                                                        class="form-control perfecttitle"
                                                                        value="{{ $support->title ?? '' }}"
                                                                        required>
                                                                </div>

                                                                <div class="col-lg-6">
                                                                    <label for="" class="text-dark"> Desc
                                                                    </label>
                                                                    <textarea name="desc" id="perfectdesc" class="form-control perfectdesc editor">{{ $support->desc ?? '' }}</textarea>
                                                                </div>
                                                                <div class="col-lg-6">
                                                                    <a href="https://fontawesome.com/icons"
                                                                        target="_blank">View
                                                                        Icon
                                                                        List</a><br>
                                                                    <label for="" class="text-dark"> Icon
                                                                    </label>
                                                                    <input type="text" name="icon"
                                                                        id="perfecticon"
                                                                        class="form-control perfecticon"
                                                                        value="{{ $support->icon }}">
                                                                </div>
                                                                <div class="col-lg-6">
                                                                    <button id="updateperfectdomainbtn"
                                                                        data-id="{{ $support->id }}"
                                                                        class="btn btn-primary mt-3 updateperfectdomainbtn">Update</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                            {{-- End popup --}}
                                        </div>
                                        <div class="card-body">
                                            <h4 class="text-center"><?php echo $support->icon; ?></h4>
                                            <h3>{{ $support->title ?? '' }}</h3>
                                            <p>{{ $support->desc ?? '' }}</p>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>


                </div>

                {{-- Cost Of Domain --}}
                <div class="card shadow ui-state-default sortsection" data-id="1">
                    <div class="card-header" id="headingOne">
                        <h5 class="mb-0">
                            <button class="btn btn-link" type="button" data-toggle="collapse"
                                data-target="#costofdomain" aria-expanded="false" aria-controls="costofdomain">
                                COST OF DOMAIN
                            </button>
                        </h5>
                    </div>
                    <div id="costofdomain" class="collapse " aria-labelledby="headingOne"
                        data-parent="#costofdomain">
                        <div class="card-body">
                            <div class="card-wrap">
                                <form id="costofdomainForm" method="post">
                                    @csrf
                                    <input type="hidden" class="slug" name="slug"
                                        value="{{ $slug ?? '' }}">
                                    <div class="card p-2">
                                        <label for="title" class="text-dark">Default Title</label>
                                        <input type="text" name="title" class="form-control"
                                            value="{{ $single->cost_of_domain_title ?? '' }}" id="title">

                                        <label for="orange_title" class="text-dark">Orange Title</label>
                                        <input type="text" name="orange_title" class="form-control"
                                            value="{{ $single->cost_of_domain_orange_title ?? '' }}"
                                            id="orange_title">

                                        <label for="desc" class="text-dark"><b>Sub Title</b></label>
                                        <textarea name="desc" class="form-control editor" id="desc">{{ $single->cost_of_domain_desc ?? '' }}</textarea>

                                        <button type="submit" class="btn btn-primary mt-3">Update</button>
                                    </div>
                                </form>
                            </div>
                            <form method="post" data-id="cid">
                                <input type="hidden" id="cid" class="cid" value="0"
                                    name="cid">
                                @csrf
                                <input type="hidden" name="slug" class="slug"
                                    value="{{ $slug ?? '' }}">
                                <div class="card p-2">
                                    <div class="row">

                                        <div class="col-lg-6">
                                            <label for="" class="text-dark"> Domain Extension Name </label>
                                            <input type="text" id="domainextension" name="domainextension"
                                                class="form-control perfecttitle" required>
                                        </div>

                                        <div class="col-lg-6">
                                            <label for="" class="text-dark"> New Price </label>
                                            <input type="text" id="domainprice" name="domainprice"
                                                class="form-control domainprice" required>
                                        </div>

                                        <div class="col-lg-6">
                                            <label for="" class="text-dark"> Renew Price </label>
                                            <input type="text" id="domainrenewprice" name="domainrenewprice"
                                                class="form-control domainrenewprice" required>
                                        </div>

                                        <div class="col-lg-6">
                                            <label for="" class="text-dark"> Transfer Price </label>
                                            <input type="text" id="transferprice" name="transferprice"
                                                class="form-control transferprice" required>
                                        </div>

                                        <div class="col-lg-6">
                                            <button id="adddomaincostbtn"
                                                class="btn btn-primary mt-3 adddomaincostbtn">ADD</button>
                                        </div>
                                    </div>
                                </div>
                            </form>

                        </div>
                        {{-- <div class="row showdomaincostdata" id="showdomaincostdata">
                            @foreach ($costofDomain as $support)
                                <div class="col-lg-4">
                                    <div class="card shadow showdoomaincostcard" id="{{ $support->id }}">
                                        <div class="card-header">
                                            <button data-id="{{ $support->id }}"
                                                data-slug="{{ $slug }}" id="deletedomaincostbtn"
                                                class="btn btn-danger deletedomaincostbtn"><i
                                                    class="fa fa-trash"></i></button>
                                            <a href="# {{ $support->id }}"><button
                                                    data-id="{{ $support->id }}"
                                                    class="btn btn-primary updatedomaincostbtn" id=""><i
                                                        class="fas fa-edit"></i></button></a>
                                            POPUP
                                            <div id=" {{ $support->id }}" class="popup-container">
                                                <div class="popup-content">
                                                    <a href="#" class="close">&times;</a>
                                                    <form method="post" enctype="multipart/form-data"
                                                        id="post-form" data-id="cid">
                                                        <input type="hidden" id="cid" class="cid"
                                                            value="{{ $support->id }}" name="cid">
                                                        @csrf
                                                        <input type="hidden" name="slug" class="slug"
                                                            value="{{ $slug ?? '' }}">
                                                        <div class="card p-2">
                                                            <div class="row">

                                                                <div class="col-lg-6">
                                                                    <label for="" class="text-dark"> Domain
                                                                        Extension Name </label>
                                                                    <input type="text" id="domainextension"
                                                                        name="title"
                                                                        class="form-control perfecttitle"
                                                                        value="{{ $support->domain_extension }}"
                                                                        required>
                                                                </div>

                                                                <div class="col-lg-6">
                                                                    <label for="" class="text-dark"> New
                                                                        Price </label>
                                                                    <input type="text" id="domainprice"
                                                                        name="price"
                                                                        class="form-control domainprice"
                                                                        value="{{ $support->domain_new_price ?? '' }}"
                                                                        required>
                                                                </div>

                                                                <div class="col-lg-6">
                                                                    <label for="" class="text-dark"> Renew
                                                                        Price </label>
                                                                    <input type="text" id="domainrenewprice"
                                                                        name="renewprice"
                                                                        class="form-control domainrenewprice"
                                                                        value="{{ $support->domain_renew_price ?? '' }}"
                                                                        required>
                                                                </div>

                                                                <div class="col-lg-6">
                                                                    <label for="" class="text-dark">
                                                                        Transfer Price </label>
                                                                    <input type="text" id="transferprice"
                                                                        name="transferprice"
                                                                        class="form-control transferprice"
                                                                        value="{{ $support->domain_transfer_price ?? '' }}"
                                                                        required>
                                                                </div>

                                                                <div class="col-lg-6">
                                                                    <button id="updatedomaincostbtns"
                                                                        data-id="{{ $support->id }}"
                                                                        class="btn btn-primary mt-3 updatedomaincostbtns">Update</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                            End popup
                                        </div>
                                        <div class="card-body">
                                            <h4 class="text-center"><?php echo $support->domain_extension; ?></h4>
                                            <h3>{{ $support->domain_new_price ?? '' }}</h3>
                                            <p>{{ $support->domain_renew_price ?? '' }}</p>
                                            <p>{{ $support->domain_transfer_price ?? '' }}</p>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div> --}}
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead class="thead-dark">
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">Domain Extension Name</th>
                                        <th scope="col">New Price</th>
                                        <th scope="col">Renew Price</th>
                                        <th scope="col">Transfer Price</th>
                                        <th scope="col">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="showdomaincostdata" id="showdomaincostdata">
                                    @foreach ($costofDomain as $index => $support)
                                        <tr id="{{ $support->id }}">
                                            <th scope="row">{{ $index + 1 }}</th>
                                            <td>
                                                <input type="text" class="form-control domainextension"
                                                    value="{{ $support->domain_extension ?? '' }}"
                                                    data-id="{{ $support->id }}">
                                            </td>
                                            <td>
                                                <input type="hidden" name="slug" class="form-control slug"
                                                    value="{{ $support->slug }}">
                                                <input type="text" class="form-control domainprice"
                                                    value="{{ $support->domain_new_price ?? '' }}"
                                                    data-id="{{ $support->id }}">
                                            </td>
                                            <td>
                                                <input type="text" class="form-control domainrenewprice"
                                                    value="{{ $support->domain_renew_price ?? '' }}"
                                                    data-id="{{ $support->id }}">
                                            </td>
                                            <td>
                                                <input type="text" class="form-control transferprice"
                                                    value="{{ $support->domain_transfer_price ?? '' }}"
                                                    data-id="{{ $support->id }}">
                                            </td>
                                            <td>
                                                <button class="btn btn-primary update-domain-cost"
                                                    data-id="{{ $support->id }}">Update</button>
                                                <button class="btn btn-danger delete-domain-cost"
                                                    data-id="{{ $support->id }}"
                                                    data-slug="{{ $support->slug }}">Delete</button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>

                            </table>
                        </div>

                    </div>
                </div>
            @endif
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

    // For About data drag and drop
    $(function() {
        $("#sortabout").sortable({
            connectWith: ".aboutdata",
            helper: "clone",
            zIndex: 999990,
            stop: function() {
                var selectedData = new Array();
                $('.aboutdata').each(function() {
                    selectedData.push($(this).attr("id"));
                });
                updateOrder(selectedData);
            }
        }).disableSelection();

        function updateOrder(data) {
            $.ajax({
                url: "{{ route('sections.store-sharedsecdata-order') }}",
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
        var $tab_items = $(".aboutdata").droppable({
            accept: ".aboutdata",
            hoverClass: "ui-state-hover",
            drop: function(event, ui) {
                return false;
            }
        });
    });

    // For Feature data drag and drop
    $(function() {
        $("#sortfeature").sortable({
            connectWith: ".featuredata",
            helper: "clone",
            zIndex: 999990,
            stop: function() {
                var selectedData = new Array();
                $('.featuredata').each(function() {
                    selectedData.push($(this).attr("id"));
                });
                updateOrder(selectedData);
            }
        }).disableSelection();

        function updateOrder(data) {
            $.ajax({
                url: "{{ route('sections.store-sharedsecdata-order') }}",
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
        var $tab_items = $(".featuredata").droppable({
            accept: ".featuredata",
            hoverClass: "ui-state-hover",
            drop: function(event, ui) {
                return false;
            }
        });
    });

    // For Migration data drag and drop
    $(function() {
        $("#sortmigration").sortable({
            connectWith: ".migrationdata",
            helper: "clone",
            zIndex: 999990,
            stop: function() {
                var selectedData = new Array();
                $('.migrationdata').each(function() {
                    selectedData.push($(this).attr("id"));
                });
                updateOrder(selectedData);
            }
        }).disableSelection();

        function updateOrder(data) {
            $.ajax({
                url: "{{ route('sections.store-sharedsecdata-order') }}",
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
        var $tab_items = $(".migrationdata").droppable({
            accept: ".migrationdata",
            hoverClass: "ui-state-hover",
            drop: function(event, ui) {
                return false;
            }
        });
    });

    // For Security data drag and drop
    $(function() {
        $("#sortdatabase").sortable({
            connectWith: ".databasedata",
            helper: "clone",
            zIndex: 999990,
            stop: function() {
                var selectedData = new Array();
                $('.databasedata').each(function() {
                    selectedData.push($(this).attr("id"));
                });
                updateOrder(selectedData);
            }
        }).disableSelection();

        function updateOrder(data) {
            $.ajax({
                url: "{{ route('sections.store-sharedsecdata-order') }}",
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
        var $tab_items = $(".databasedata").droppable({
            accept: ".databasedata",
            hoverClass: "ui-state-hover",
            drop: function(event, ui) {
                return false;
            }
        });
    });

    // For Benefits data drag and drop
    $(function() {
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
                url: "{{ route('sections.store-sharedsecdata-order') }}",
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

    // For INCORPORATES data drag and drop
    $(function() {
        $("#sortincludes").sortable({
            connectWith: ".includesdata",
            helper: "clone",
            zIndex: 999990,
            stop: function() {
                var selectedData = new Array();
                $('.includesdata').each(function() {
                    selectedData.push($(this).attr("id"));
                });
                updateOrder(selectedData);
            }
        }).disableSelection();

        function updateOrder(data) {
            $.ajax({
                url: "{{ route('sections.store-sharedsecdata-order') }}",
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
        var $tab_items = $(".includesdata").droppable({
            accept: ".includesdata",
            hoverClass: "ui-state-hover",
            drop: function(event, ui) {
                return false;
            }
        });
    });

    // For SUPPORT data drag and drop
    $(function() {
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
                url: "{{ route('sections.store-sharedsecdata-order') }}",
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

    // For vnet section data drag and drop
    $(function() {
        $("#sortsupport").sortable({
            connectWith: ".supportdata",
            helper: "clone",
            zIndex: 999990,
            stop: function() {
                var selectedData = new Array();
                $('.supportdata').each(function() {
                    selectedData.push($(this).attr("id"));
                });
                updateOrder(selectedData);
            }
        }).disableSelection();

        function updateOrder(data) {
            $.ajax({
                url: "{{ route('sections.store-sharedsecdata-order') }}",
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
        var $tab_items = $(".supportdata").droppable({
            accept: ".supportdata",
            hoverClass: "ui-state-hover",
            drop: function(event, ui) {
                return false;
            }
        });
    });

    // For vnet ASSURANCE data drag and drop
    $(function() {
        $("#sortassurance").sortable({
            connectWith: ".assurancedata",
            helper: "clone",
            zIndex: 999990,
            stop: function() {
                var selectedData = new Array();
                $('.assurancedata').each(function() {
                    selectedData.push($(this).attr("id"));
                });
                updateOrder(selectedData);
            }
        }).disableSelection();

        function updateOrder(data) {
            $.ajax({
                url: "{{ route('sections.store-sharedassurancedata-order') }}",
                type: 'post',
                data: {
                    "_token": "{{ csrf_token() }}",
                    data_position: data
                },
                success: function() {
                    Swal.fire({
                        title: "",
                        text: "Assurance Data Order Updated successfully!",
                        icon: "success"
                    });
                }
            })
        }
        var $tab_items = $(".assurancedata").droppable({
            accept: ".assurancedata",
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
@include('admin.domain.domain-script')
