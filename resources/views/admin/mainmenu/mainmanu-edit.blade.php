<?php

use App\Http\Controllers\StaticController;
use App\Models\MainmenuFeature;

$features = StaticController::fetchAllContent(new MainmenuFeature(), 'FEATURE', $slug);
$supports = StaticController::fetchAllContent(new MainmenuFeature(), 'SUPPORT', $slug);
$anytimes = StaticController::fetchAllContent(new MainmenuFeature(), 'ANYTIME', $slug);
$includes = StaticController::fetchAllContent(new MainmenuFeature(), 'INCLUDE', $slug);
$benefitration = StaticController::fetchAllContent(new MainmenuFeature(), 'BENEFITRATION', $slug);
$about = StaticController::fetchAllContent(new MainmenuFeature(), 'ABOUT', $slug);
$benefits = StaticController::fetchAllContent(new MainmenuFeature(), 'BENEFITS', $slug);
$migration = StaticController::fetchAllContent(new MainmenuFeature(), 'MIGRATION', $slug);
$section_order = StaticController::fetchSectionOrder('WEB', $slug);
$seoData = StaticController::fetchAllContent(new MainmenuFeature(), 'SEO', $slug);
$webhosting = StaticController::fetchAllContent(new MainmenuFeature(), 'WEBHOSTING', $slug);
$explore = StaticController::fetchAllContent(new MainmenuFeature(), 'EXPLORE', $slug);
$start = StaticController::fetchAllContent(new MainmenuFeature(), 'START', $slug);
$testimonials = StaticController::fetchAllContent(new MainmenuFeature(), 'TESTIM', $slug);
// dd($start);
$sliders = StaticController::fetchSliders('MAIN', $slug);
$technicals = StaticController::getTechList('WEB', $slug);
$assurance = StaticController::VnetAssurancelist('WEBHOSTING', $slug);
$plan = StaticController::fetchAllContent(new MainmenuFeature(), 'PLAN', $slug);
$domainList = StaticController::fetchAllContent(new MainmenuFeature(), 'DOMAIN', $slug);
$whybnetCard = StaticController::fetchAllContent(new MainmenuFeature(), 'WHYVNET', $slug);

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
<meta name="csrf-token" content="{{ csrf_token() }}">
<x-admin-header title="WEB HOSTING EDIT" />
<link rel="stylesheet" href="//code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
<link rel="stylesheet" href="/resources/demos/style.css">
@include('admin.include.navbar')
@include('admin.include.sidebar')
<div class="main-content">
    <section class="section">
        <div class="accordion" id="accordionExample">
            <h1 class="mb-5">MAIN MANU | {{ $slug ?? '' }}</h1>
            <input type="hidden" name="slug" id="slugInput" value="{{ $slug ?? '' }}">
            <div id="sections-container">
                <div id="sortable">
                    @if ($slug == 'domain-names')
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
                                        <form method="post" id="addSliderForm" enctype="multipart/form-data"
                                            id="post-form" data-id="cid">
                                            <input type="hidden" id="cid" class="cid" value="0"
                                                name="cid">
                                            @foreach ($sliders as $item)
                                                <input type="hidden" id="old_pic" class="old_pic"
                                                    value="{{ $item->pic ?? '' }}" name="old_pic">
                                            @endforeach
                                            @csrf
                                            <input type="hidden" class="slug" name="slug" value="{{ $slug ?? '' }}">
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
                                                        <label for="slider_bg">Responsive image</label>
                                                        <input type="file" name="responsive_img" class="form-control responsive_img">
                                                    </div>
                                                    <div class="col-lg-6 mt-2">
                                                        <label>Column number</label>
                                                        <input type="number" name="column_number" placeholder="enter number of column for bullet points" class="form-control column_number">
                                                    </div>
                                                    <button id="addslider" class="btn btn-primary mt-3 addslider">ADD</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="col-lg-6">
                                        <h3>ADD SLIDER LIST</h3>
                                        <form method="post" data-id="cid">
                                            <input type="hidden" id="cid" class="cid" value="0"
                                                name="cid">
                                            <input type="hidden" name="slug" class="slug"
                                                value="{{ $slug ?? '' }}">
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
                                            <button id="addsliderlist"
                                                class="btn btn-primary mt-3 addsliderlist">ADD</button>
                                        </form>
                                    </div>
                                </div>
                                <div id="sortsliderdata" class="row showslider">
                                    @foreach ($sliders as $item)
                                        <div class="col-lg-4 col-md-4 col-sm-12">
                                            <div class="card shadow sliderdata" id="{{ $item->id }}">
                                                <div class="card-body">
                                                    <img src="{{ asset('web/images/slider/' . $item->pic) }}"
                                                        class="responsive" alt="" width="200">
                                                    <p class="slidertitle">Heading : {{ $item->title }}</p>
                                                    <p class="slidersubtitle">Sub Heading : {{ $item->subtitle }}</p>
                                                    <p class="sliderlink">Button Link : <a href="{{ $item->link }}"
                                                            target="_blank">{{ $item->link }}</a></p>
                                                    <h4 class="text-center"><?php echo $item->icon; ?></h4>
                                                    <div class="showsliderlist-{{ $item->id }}"
                                                        id="showsliderlist">
                                                        @foreach ($item->Sliderlist as $data)
                                                            <div class="listdata">
                                                                <p class="sliderlist">
                                                                    {{ $data->list }}
                                                                </p>
                                                                <a> <button data-id="{{ $data->id }}"
                                                                        data-slug="{{ $slug }}"
                                                                        id="deletesliderlistbtn"
                                                                        class="btn btn-danger deletesliderlistbtn"><i
                                                                            class="fa fa-trash"></i></button></a>
                                                                <a href="#{{ $data->id }}"><button
                                                                        class="btn btn-primary updsliderlistbtn"
                                                                        id=""><i
                                                                            class="fas fa-edit"></i></button></a>
                                                                {{-- POPUP LIST --}}
                                                                <div id="{{ $data->id }}"
                                                                    class="popup-container">
                                                                    <div class="popup-content">
                                                                        <a href="#" class="close">&times;</a>
                                                                        <form method="post"
                                                                            enctype="multipart/form-data"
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
                                                                                class="slug"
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
                                                                                            id="updatelist"
                                                                                            class="form-control updatelist"
                                                                                            value="{{ $data->list }}"
                                                                                            required>
                                                                                    </div>
                                                                                    <div class="col-lg-1">
                                                                                        <button
                                                                                            id="updatesliderlistbtn"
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
                                                    <p class="sliderbgcolor">Background Color : {{ $item->bg_color }}
                                                    </p>
                                                    <a
                                                        href="{{ url('admin/webhosting/delete-slider/' . $item->id . '/' . $slug) }}">
                                                        <button data-id="{{ $item->id }}"
                                                            data-slug="{{ $slug }}" id="deletesliderbtn"
                                                            class="btn btn-danger deletesliderbtn"><i
                                                                class="fa fa-trash"></i></button></a>

                                                    <a href="# {{ $item->id }}"><button
                                                            data-id="{{ $item->id }}"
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
                        <div class="card shadow ui-state-default sortsection" data-id="1">
                            <div class="card-header" id="headingOne">
                                <h5 class="mb-0">
                                    <button class="btn btn-link" type="button" data-toggle="collapse"
                                        data-target="#domainlist" aria-expanded="false" aria-controls="domainlist">
                                        Domain List
                                    </button>
                                </h5>
                            </div>
                            <div id="domainlist" class="collapse " aria-labelledby="headingOne"
                                data-parent="#domainlist">
                                <div class="card-body">
                                    <h4>Add Domain</h4>
                                    <div class="card-wrap">
                                        <form method="post" id="addDomainForm" enctype="multipart/form-data"
                                            id="post-form" data-id="cid">
                                            <input type="hidden" id="cid" class="cid" value="0"
                                                name="cid">
                                            @foreach ($sliders as $item)
                                                <input type="hidden" id="old_pic" class="old_pic"
                                                    value="{{ $item->pic ?? '' }}" name="old_pic">
                                            @endforeach
                                            @csrf
                                            <input type="hidden" class="slug" name="slug"
                                                value="{{ $slug ?? '' }}">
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

                                                    <button id="addDomain"
                                                        class="btn btn-primary mt-3 addDomain">ADD</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>

                                <div class="row" id="domaindata">
                                    @foreach ($domainList as $items)
                                        <div class="col-lg-4">
                                            <div class="card shadow">
                                                <div class="card-header">
                                                    <button data-id="{{ $items->id }}" id="delete_benefits_btn"
                                                        class="btn btn-danger delete_benefits_btn">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                    <a href="#{{ $items->id }}"><button class="btn btn-primary"><i
                                                                class="fas fa-edit"></i></button></a>
                                                    {{-- POPUP --}}
                                                    <div id="{{ $items->id }}" class="popup-container">
                                                        <div class="popup-content">
                                                            <a href="#" class="close">&times;</a>
                                                            <form method="post" enctype="multipart/form-data"
                                                                class="product_update_form" id="post-form"
                                                                data-id="cid">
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

                        {{-- Benifits --}}
                        <div class="card shadow ui-state-default sortsection" data-id="1">
                            <div class="card-header" id="headingOne">
                                <h5 class="mb-0">
                                    <button class="btn btn-link" type="button" data-toggle="collapse"
                                        data-target="#Benefits" aria-expanded="false" aria-controls="Benefits">
                                        Benefits
                                    </button>
                                </h5>
                            </div>
                            <div id="Benefits" class="collapse " aria-labelledby="headingOne"
                                data-parent="#accordionExample">
                                <div class="card-body">
                                    <h4>ADD DOMAIN BENEFITS </h4>
                                    <div class="card-wrap">
                                        <form method="post" id="addbenefits" enctype="multipart/form-data"
                                            id="post-form" data-id="cid">
                                            <input type="hidden" id="cid" class="cid" value="0"
                                                name="cid">

                                            @csrf
                                            <input type="hidden" class="slug" name="slug"
                                                value="{{ $slug ?? '' }}">
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col-lg-6">
                                                        <input type="text" name="title" placeholder="Title..."
                                                            class="form-control benefittitle" id="benefittitle">
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <textarea name="subtitle" class="form-control subtitle" id="subtitle" placeholder="Description...."></textarea>
                                                    </div>

                                                    <button id="addbenefits"
                                                        class="btn btn-primary mt-3 addbenefits">Add
                                                        Benefits</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>

                                </div>
                                <div class="row" id="addbenefits">
                                    @foreach ($benefits as $items)
                                        <div class="col-lg-4">
                                            <div class="card shadow">
                                                <div class="card-header">
                                                    <button data-id="{{ $items->id }}" id="delete_benefits_btn"
                                                        class="btn btn-danger delete_benefits_btn">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                    <a href="#{{ $items->id }}"><button class="btn btn-primary"><i
                                                                class="fas fa-edit"></i></button></a>
                                                    {{-- POPUP --}}
                                                    <div id="{{ $items->id }}" class="popup-container">
                                                        <div class="popup-content">
                                                            <a href="#" class="close">&times;</a>
                                                            <form method="post" enctype="multipart/form-data"
                                                                class="product_update_form" id="post-form"
                                                                data-id="cid">
                                                                <input type="hidden" id="slug" class="slug"
                                                                    value="{{ $items->slug }}" name="slug">
                                                                <input type="hidden" id="cid" class="cid"
                                                                    value="{{ $items->id }}" name="cid">
                                                                @csrf
                                                                <div class="card p-2">
                                                                    <h3>UPDATE BENEFITS CARDS</h3>
                                                                    <div class="row">
                                                                        <div class="col-lg-6">
                                                                            <label for="" class="text-dark">
                                                                                Benefits Title </label>
                                                                            <input type="text" name="title"
                                                                                class="form-control title"
                                                                                value="{{ $items->title }}" required>
                                                                        </div>

                                                                        <div class="col-lg-6">
                                                                            <label for="" class="text-dark">
                                                                                Sub Title</label>
                                                                            <textarea name="subtitle" class="form-control subtitle" id="subtitle" placeholder="sub title ....">{{ $items->desc }}</textarea>
                                                                        </div>

                                                                        <div class="col-lg-2">
                                                                            <button
                                                                                class="btn btn-primary mt-3 updatebenefits"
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


                        {{-- Plan --}}
                        <div class="card shadow ui-state-default sortsection" data-id="1">
                            <div class="card-header" id="headingOne">
                                <h5 class="mb-0">
                                    <button class="btn btn-link" type="button" data-toggle="collapse"
                                        data-target="#plan" aria-expanded="false" aria-controls="plan">
                                        Hosting Plan
                                    </button>
                                </h5>
                            </div>
                            <div id="plan" class="collapse " aria-labelledby="headingOne" data-parent="#plan">
                                <div class="card-body">
                                    <h4>ADD Hosting Plan </h4>
                                    <div class="card-wrap">
                                        <form method="post" id="addplanForm" enctype="multipart/form-data"
                                            id="post-form" data-id="cid">
                                            <input type="hidden" id="cid" class="cid" value="0"
                                                name="cid">
                                            @foreach ($plan as $item)
                                                <input type="hidden" id="old_pic" class="old_pic"
                                                    value="{{ $item->pic ?? '' }}" name="old_pic">
                                            @endforeach
                                            @csrf
                                            <input type="hidden" class="slug" name="slug"
                                                value="{{ $slug ?? '' }}">
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col-lg-6">
                                                        <input type="text" name="title"
                                                            placeholder="Plan Title..." class="form-control plantitle"
                                                            id="plantitle">
                                                    </div>
                                                    <div class="col-lg-6 mt-2">
                                                        <input type="text" name="link"
                                                            placeholder="Button Link URL..." class="form-control link"
                                                            id="link">
                                                    </div>
                                                    <div class="col-lg-6 mt-2">
                                                        <input type="file" name="pic" class="form-control pic"
                                                            id="pic">
                                                    </div>

                                                    <button id="addplan"
                                                        class="btn btn-primary mt-3 addplan">ADD</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                                <div class="row" id="addplandata">
                                    @foreach ($plan as $items)
                                        <div class="col-lg-4">
                                            <div class="card shadow">
                                                <div class="card-header">
                                                    <button data-id="{{ $items->id }}" id="delete_product_btn"
                                                        class="btn btn-danger delete_product_btn">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                    <a href="#{{ $items->id }}"><button class="btn btn-primary"><i
                                                                class="fas fa-edit"></i></button></a>
                                                    {{-- POPUP --}}
                                                    <div id="{{ $items->id }}" class="popup-container">
                                                        <div class="popup-content">
                                                            <a href="#" class="close">&times;</a>
                                                            <form method="post" enctype="multipart/form-data"
                                                                class="product_update_form" id="post-form"
                                                                data-id="cid">
                                                                <input type="hidden" id="slug" class="slug"
                                                                    value="{{ $items->slug }}" name="slug">
                                                                <input type="hidden" id="cid" class="cid"
                                                                    value="{{ $items->id }}" name="cid">
                                                                <input type="hidden" id="old_pic" class="old_pic"
                                                                    value="{{ $items->pic }}" name="old_pic">
                                                                @csrf
                                                                <div class="card p-2">
                                                                    <h3>UPDATE PLAN CARDS</h3>
                                                                    <div class="row">
                                                                        <div class="col-lg-6">
                                                                            <label for="" class="text-dark">
                                                                                Plan Title </label>
                                                                            <input type="text" name="title"
                                                                                class="form-control title"
                                                                                value="{{ $items->title }}" required>
                                                                        </div>
                                                                        <div class="col-lg-6">
                                                                            <label for="" class="text-dark">
                                                                                Button Link</label>
                                                                            <input type="text" name="link"
                                                                                class="form-control link"
                                                                                value="{{ $items->link }}">
                                                                        </div>
                                                                        <div class="col-lg-8">
                                                                            <label for="" class="text-dark">
                                                                                Image </label>

                                                                            <input type="file" name="pic"
                                                                                class="form-control pic"
                                                                                id="pic">
                                                                            <img src="{{ asset('web/images/' . $items->pic) }}"
                                                                                class="pic" alt="Proudct-pic"
                                                                                width="100" height="100">
                                                                        </div>
                                                                        <div class="col-lg-2">
                                                                            <button
                                                                                class="btn btn-primary mt-3 updateplanbtn"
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
                                                    <img src="{{ asset('web/images/' . $items->pic) }}"
                                                        class="product_img" alt="Proudct-pic" width="150"
                                                        height="150">
                                                    <h3>{{ $items->title }}</h3>
                                                    <p>{{ $items->link }}</p>
                                                </div>

                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        {{-- WHY WE CHOSE VNET --}}
                        <div class="card shadow ui-state-default sortsection" data-id="4">
                            <div class="card-header" id="headingFour">
                                <h5 class="mb-0">
                                    <button class="btn btn-link collapsed" type="button" data-toggle="collapse"
                                        data-target="#collapseFour" aria-expanded="false"
                                        aria-controls="collapseFour">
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
                                                <input type="text" name="orange_title"
                                                    class="form-control orange_title"
                                                    value="{{ $single->why_vnet_orange_title ?? '' }}">
                                                <label for="" class="text-dark"> <b>Sub Title</b> </label>
                                                <textarea name="desc" class="form-control desc editor">{{ $single->why_vnet_desc ?? '' }}</textarea>

                                                <button class="btn btn-primary mt-3">Update</button>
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
                                        @foreach ($whybnetCard as $support)
                                            <div class="col-lg-4">
                                                <div class="card shadow supportdata" id="{{ $support->id }}">
                                                    <div class="card-header">
                                                        <button data-id="{{ $support->id }}"
                                                            data-slug="{{ $slug }}" id="deletewhyvnetbtn"
                                                            class="btn btn-danger deletewhyvnetbtn"><i
                                                                class="fa fa-trash"></i></button>
                                                        <a href="# {{ $support->id }}"><button
                                                                data-id="{{ $support->id }}"
                                                                class="btn btn-primary updsupportbtn"
                                                                id=""><i
                                                                    class="fas fa-edit"></i></button></a>
                                                        {{-- POPUP --}}
                                                        <div id=" {{ $support->id }}" class="popup-container">
                                                            <div class="popup-content">
                                                                <a href="#" class="close">&times;</a>
                                                                <form method="post" enctype="multipart/form-data"
                                                                    id="post-form" data-id="cid">
                                                                    <input type="hidden" id="cid"
                                                                        class="cid" value="{{ $support->id }}"
                                                                        name="cid">
                                                                    @csrf
                                                                    <input type="hidden" name="slug"
                                                                        class="slug" value="{{ $slug ?? '' }}">
                                                                    <div class="card p-2">
                                                                        <h3>UPDATE ADD WHY WE CHOOSE VNET </h3>

                                                                        <div class="row">

                                                                            <div class="col-lg-6">
                                                                                <label for=""
                                                                                    class="text-dark"> Title
                                                                                </label>
                                                                                <input type="text" name="title"
                                                                                    id="updatewhyvnettitle"
                                                                                    class="form-control updatewhyvnettitle"
                                                                                    value="{{ $support->title ?? '' }}"
                                                                                    required>
                                                                            </div>

                                                                            <div class="col-lg-6">
                                                                                <label for=""
                                                                                    class="text-dark"> Desc
                                                                                </label>
                                                                                <textarea name="desc" id="updatewhyvnetdesc" class="form-control updatewhyvnetdesc editor">{{ $support->desc ?? '' }}</textarea>
                                                                            </div>
                                                                            <div class="col-lg-6">
                                                                                <a href="https://fontawesome.com/icons"
                                                                                    target="_blank">View
                                                                                    Icon
                                                                                    List</a><br>
                                                                                <label for=""
                                                                                    class="text-dark"> Icon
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

                    @if ($slug != 'domain-names')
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
                                    <form method="post" data-id="cid" enctype="multipart/form-data">
                                        <input type="hidden" id="cid" class="cid" value="0"
                                            name="cid">
                                        <input type="hidden" class="slug" name="slug"
                                            value="{{ $slug ?? '' }}">
                                        @csrf
                                        <div class="card p-2">
                                            <h3>ADD SEO</h3>
                                            <div class="row">
                                                <div class="col-lg-6">
                                                    <label for="" class="text-dark"> Title </label>
                                                    <input type="text" id="title" name="title"
                                                        class="form-control title" required>
                                                </div>
                                                <div class="col-lg-6">
                                                    <label for="" class="text-dark"> Desc </label>
                                                    <textarea name="desc" id="desc" class="form-control desc" required></textarea>
                                                </div>
                                                <div class="col-lg-6">
                                                    <label for="" class="text-dark"> Keyword </label>
                                                    <input type="text" id="keyword" name="keyword"
                                                        class="form-control keyword" required>
                                                </div>
                                                <div class="col-lg-2">
                                                    <button id="addseo"
                                                        class="btn btn-primary mt-3 addseo">ADD</button>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                    <div id="showseo" class="row showseo">
                                        @foreach ($seoData as $seo)
                                            <div class="col-lg-3">
                                                <div class="card shadow">
                                                    <div class="card-header">
                                                        <button data-id="{{ $seo->id }}"
                                                            data-slug="{{ $slug }}" id="deleteseobtn"
                                                            class="btn btn-danger deleteseobtn"><i
                                                                class="fa fa-trash"></i></button>
                                                        <a href="#{{ $seo->id }}">
                                                            <button data-id="{{ $seo->id }}"
                                                                class="btn btn-primary updbtn" id=""><i
                                                                    class="fas fa-edit"></i></button>
                                                        </a>
                                                        {{-- POPUP --}}
                                                        <div id="{{ $seo->id }}" class="popup-container">
                                                            <div class="popup-content">
                                                                <a href="#" class="close">&times;</a>
                                                                <form id="post-form" data-id="cid" method="post"
                                                                    enctype="multipart/form-data">
                                                                    <input type="hidden" id="cid"
                                                                        class="cid" value="{{ $seo->id }}"
                                                                        name="cid">
                                                                    <input type="hidden" class="slug"
                                                                        name="slug" value="{{ $slug ?? '' }}">
                                                                    @csrf
                                                                    <div class="card p-2">
                                                                        <h3>UPDATE SEO CARD</h3>
                                                                        <div class="row">
                                                                            <div class="col-lg-6">
                                                                                <label for=""
                                                                                    class="text-dark">Title </label>
                                                                                <input type="text" name="title"
                                                                                    id="updatetitle"
                                                                                    class="form-control updatetitle"
                                                                                    value="{{ $seo->title ?? '' }}">
                                                                            </div>
                                                                            <div class="col-lg-6"><label
                                                                                    for="" class="text-dark">
                                                                                    Desc </label>
                                                                                <textarea name="desc" id="updatedesc" class="form-control updatedesc">{{ $seo->desc ?? '' }}</textarea>
                                                                            </div>
                                                                            <div class="col-lg-6"><label
                                                                                    for=""
                                                                                    class="text-dark">Keyword </label>
                                                                                <input type="text" name="keyword"
                                                                                    id="updatekayword"
                                                                                    class="form-control updatekayword"
                                                                                    value="{{ $seo->keyword ?? '' }}">
                                                                            </div>
                                                                            <div class="col-lg-2">
                                                                                <button id="updateseobtn"
                                                                                    data-id="{{ $seo->id }}"
                                                                                    class="btn btn-primary mt-3 updateseobtn">Update</button>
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
                        <!-- SLIDER -->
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
                                        <form method="post" id="addSliderForm" enctype="multipart/form-data"
                                            id="post-form" data-id="cid">
                                            <input type="hidden" id="cid" class="cid" value="0"
                                                name="cid">
                                            @foreach ($sliders as $item)
                                                <input type="hidden" id="old_pic" class="old_pic"
                                                    value="{{ $item->pic ?? '' }}" name="old_pic">
                                            @endforeach
                                            @csrf
                                            <input type="hidden" class="slug" name="slug"
                                                value="{{ $slug ?? '' }}">
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col-lg-6">
                                                        <input type="text" name="title" placeholder="Title..."
                                                            class="form-control slidertitle">
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <textarea name="subtitle" class="form-control subtitle" placeholder="sub title ...."></textarea>
                                                    </div>
                                                    <div class="col-lg-6 mt-2">
                                                        <input type="text" name="link"
                                                            placeholder="Button Link URL..."
                                                            class="form-control link">
                                                    </div>
                                                    <div class="col-lg-6 mt-2">
                                                        <input type="file" name="pic"
                                                            class="form-control pic">
                                                    </div>
                                                    <div class="col-lg-3 mt-2">
                                                        <input type="color" name="bg_color" id="sliderbgcolor"
                                                            placeholder="Background Color ...."
                                                            class="form-control sliderbgcolor" value = "#fff5c0">
                                                    </div>
                                                    <button id="addslider"
                                                        class="btn btn-primary mt-3 addslider">ADD</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="col-lg-6">
                                        <h3>ADD SLIDER LIST</h3>
                                        <form method="post" data-id="cid">
                                            <input type="hidden" id="cid" class="cid" value="0"
                                                name="cid">
                                            <input type="hidden" name="slug" class="slug"
                                                value="{{ $slug ?? '' }}">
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
                                            <button id="addsliderlist"
                                                class="btn btn-primary mt-3 addsliderlist">ADD</button>
                                        </form>
                                    </div>
                                </div>
                                <div id="sortsliderdata" class="row showslider">
                                    @foreach ($sliders as $item)
                                        <div class="col-lg-4 col-md-4 col-sm-12">
                                            <div class="card shadow sliderdata" id="{{ $item->id }}">
                                                <div class="card-body">
                                                    <img src="{{ asset('web/images/slider/' . $item->pic) }}"
                                                        class="responsive" alt="" width="200">
                                                    <p class="slidertitle">Heading : {{ $item->title }}</p>
                                                    <p class="slidersubtitle">Sub Heading : {{ $item->subtitle }}
                                                    </p>
                                                    <p class="sliderlink">Button Link : <a
                                                            href="{{ $item->link }}"
                                                            target="_blank">{{ $item->link }}</a></p>
                                                    <h4 class="text-center"><?php echo $item->icon; ?></h4>
                                                    <div class="showsliderlist-{{ $item->id }}"
                                                        id="showsliderlist">
                                                        @foreach ($item->Sliderlist as $data)
                                                            <div class="listdata">
                                                                <p class="sliderlist">
                                                                    {{ $data->list }}
                                                                </p>
                                                                <a> <button data-id="{{ $data->id }}"
                                                                        data-slug="{{ $data->slug }}"
                                                                        id="deletesliderlistbtn"
                                                                        class="btn btn-danger deletesliderlistbtn"><i
                                                                            class="fa fa-trash"></i></button></a>
                                                                <a href="#{{ $data->id }}"><button
                                                                        class="btn btn-primary updsliderlistbtn"
                                                                        id=""><i
                                                                            class="fas fa-edit"></i></button></a>
                                                                {{-- POPUP LIST --}}
                                                                <div id="{{ $data->id }}"
                                                                    class="popup-container">
                                                                    <div class="popup-content">
                                                                        <a href="#" class="close">&times;</a>
                                                                        <form method="post"
                                                                            enctype="multipart/form-data"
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
                                                                                class="slug"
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
                                                                                            id="updatelist"
                                                                                            class="form-control updatelist"
                                                                                            value="{{ $data->list }}"
                                                                                            required>
                                                                                    </div>
                                                                                    <div class="col-lg-1">
                                                                                        <button
                                                                                            id="updatesliderlistbtn"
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
                                                    <p class="sliderbgcolor">Background Color :
                                                        {{ $item->bg_color }}
                                                    </p>
                                                    <a
                                                        href="{{ url('admin/mainmenu/delete-slider/' . $item->id . '/' . $item->slug) }}">
                                                        <button data-id="{{ $item->id }}"
                                                            data-slug="{{ $item->slug }}" id="deletesliderbtn"
                                                            class="btn btn-danger deletesliderbtn"><i
                                                                class="fa fa-trash"></i></button></a>

                                                    <a href="# {{ $item->id }}"><button
                                                            data-id="{{ $item->id }}"
                                                            class="btn btn-primary updsliderbtn"><i
                                                                class="fas fa-edit"></i></button></a>
                                                    {{-- POPUP --}}
                                                    <div id=" {{ $item->id }}" class="popup-container">
                                                        <div class="popup-content">
                                                            <a href="#" class="close">&times;</a>
                                                            <form id="updateSliderForm" method="post"
                                                                enctype="multipart/form-data" id="post-form"
                                                                data-id="cid">
                                                                <input type="hidden" id="erp-id"
                                                                    class="erp-id" value="{{ $item->id }}"
                                                                    name="cid">
                                                                <input type="hidden" id="old_pic"
                                                                    class="old_pic" value="{{ $item->pic }}"
                                                                    name="old_pic">
                                                                @csrf
                                                                <input type="hidden" name="slug"
                                                                    class="slug" value="{{ $slug ?? '' }}">
                                                                <div class="card-body banner_card">
                                                                    <div class="row">
                                                                        <input type="hidden"
                                                                            value="{{ $item->id }}">
                                                                        <div class="col-lg-6">
                                                                            <input type="text" name="title"
                                                                                value="{{ $item->title }}"
                                                                                id="updatetitle"
                                                                                class="form-control updatetitle">
                                                                        </div>
                                                                        <div class="col-lg-6">
                                                                            <textarea name="subtitle" id="updatesubtitle" class="form-control updatesubtitle">{{ $item->subtitle }}</textarea>
                                                                        </div>
                                                                        <div class="col-lg-6 mt-2">
                                                                            <input type="text" name="link"
                                                                                value="{{ $item->link }}"
                                                                                id="updatelink"
                                                                                class="form-control updatelink">
                                                                        </div>
                                                                        <div class="col-lg-6 mt-2">
                                                                            <input type="file" name="pic"
                                                                                id="updatepic"
                                                                                class="form-control updatepic">
                                                                            <img src="{{ asset('web/images/slider/' . $item->pic) }}"
                                                                                class="responsive" alt=""
                                                                                width="100">
                                                                        </div>
                                                                        <div class="w-25 mt-2">
                                                                            <input type="color" name="bg_color"
                                                                                value="{{ $item->bg_color ?? '' }}"
                                                                                id="updatebg_color"
                                                                                class="form-control updatebg_color">
                                                                        </div>
                                                                        <button id="updatesliderbtn"
                                                                            data-id="{{ $item->id }}"
                                                                            class="btn btn-primary mt-3 updatesliderbtn">Update</button>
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
                        <!-- webhosting -->
                        <div class="card shadow">
                            <div class="card-header" id="headingTwo">
                                <h5 class="mb-0">
                                    <button class="btn btn-link collapsed" type="button" data-toggle="collapse"
                                        data-target="#collapseTwo" aria-expanded="false"
                                        aria-controls="collapseTwo">
                                        WEBHOSTING
                                    </button>
                                </h5>
                            </div>
                            <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo"
                                data-parent="#accordionExample">
                                <div class="card-body">
                                    <form method="post">
                                        <input type="hidden" class="slug" name="slug"
                                            value="{{ $slug ?? '' }}">
                                        @csrf
                                        <div class="card p-2">
                                            <label for="" class="text-dark"> Title</label>
                                            <input type="text" name="title" id="product_title"
                                                class="form-control product_title"
                                                value="{{ $webhosting->first()->title ?? '' }}">
                                            <label for="" class="text-dark"> <b>Description</b> </label>
                                            <textarea name="desc" id="product_desc" class="form-control product_desc editor">{{ $webhosting->first()->desc ?? '' }}</textarea>
                                            <button class="btn btn-primary mt-3 product_title_btn"
                                                id="product_title_btn">Update</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <!-- perfact start -->
                        <div class="card shadow">
                            <div class="card-header" id="headingGfaq">
                                <h5 class="mb-0">
                                    <button class="btn btn-link collapsed" type="button" data-toggle="collapse"
                                        data-target="#collapseGfaq" aria-expanded="false"
                                        aria-controls="collapseGfaq">
                                        PERFACT START
                                    </button>
                                </h5>
                            </div>
                            <div id="collapseGfaq" class="collapse" aria-labelledby="headingGfaq"
                                data-parent="#accordionExample">
                                <div class="card-body">
                                    <form method="post" id="genral_faq_form" enctype="multipart/form-data">
                                        <input type="hidden" class="slug" name="slug"
                                            value="{{ $slug ?? '' }}">
                                        @csrf
                                        <div class="card p-2">
                                            <label for="" class="text-dark"> Title </label>
                                            <input type="text" name="title" class="form-control"
                                                value="{{ $start->first()->title ?? '' }}">

                                            <label for="" class="text-dark"> Description </label>
                                            <textarea name="desc" id="product_desc" class="form-control product_desc editor">{{ $start->first()->desc ?? '' }}</textarea>

                                            <label for="" class="text-dark"> Upload Image </label>
                                            <input type="file" name="pic" class="form-control">
                                            <img src="{{ isset($start->first()->pic) ? asset('web/images/start/' . $start->first()->pic) : '' }}"
                                                alt="" width="100" height="100">


                                            <button class="btn btn-primary mt-3 genral_faq_title">Update</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <!-- explore more -->
                        <div class="card shadow">
                            <div class="card-header" id="headingTwo">
                                <h5 class="mb-0">
                                    <button class="btn btn-link collapsed" type="button" data-toggle="collapse"
                                        data-target="#collapseThree" aria-expanded="false"
                                        aria-controls="collapseThree">
                                        EXPLORE MORE
                                    </button>
                                </h5>
                            </div>
                            <div id="collapseThree" class="collapse" aria-labelledby="headingTwo"
                                data-parent="#accordionExample">
                                <div class="card-body">
                                    <form method="post">
                                        <input type="hidden" class="slug" name="slug"
                                            value="{{ $slug ?? '' }}">
                                        @csrf
                                        <div class="card p-2">
                                            <label for="" class="text-dark"> Title</label>
                                            <input type="text" name="title" id="explore_title"
                                                class="form-control explore_title"
                                                value="{{ $explore->first()->title ?? '' }}">
                                            <label for="" class="text-dark"> <b>Description</b> </label>
                                            <textarea name="desc" id="explore_desc" class="form-control explore_desc editor">{{ $explore->first()->desc ?? '' }}</textarea>
                                            <button class="btn btn-primary mt-3 explore_title_btn"
                                                id="explore_title_btn">Update</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        {{-- about --}}
                        <div class="card shadow">
                            <div class="card-header" id="headingAbout">
                                <h5 class="mb-0">
                                    <button class="btn btn-link collapsed" type="button" data-toggle="collapse"
                                        data-target="#collapseAbout" aria-expanded="false"
                                        aria-controls="collapseAbout">
                                        ABOUT
                                    </button>
                                </h5>
                            </div>
                            <div id="collapseAbout" class="collapse" aria-labelledby="headingAbout"
                                data-parent="#accordionExample">
                                <div class="card-body">
                                    <form method="post">
                                        <input type="hidden" class="slug" name="slug"
                                            value="{{ $slug ?? '' }}">
                                        @csrf
                                        <div class="card p-2">
                                            <label for="" class="text-dark"> Heading</label>
                                            <input type="text" name="title" id="heading"
                                                class="form-control heading"
                                                value="{{ $about->first()->heading ?? '' }}">
                                            <button class="btn btn-primary mt-3 heading_btn"
                                                id="heading_btn">Update</button>
                                        </div>
                                    </form>
                                    <form method="post" data-id="cid" enctype="multipart/form-data">
                                        <input type="hidden" id="cid" class="cid" value="0"
                                            name="cid">
                                        <input type="hidden" class="slug" name="slug"
                                            value="{{ $slug ?? '' }}">
                                        @csrf
                                        <div class="card p-2">
                                            <h3>ADD ABOUT</h3>
                                            <div class="row">
                                                <div class="col-lg-6">
                                                    <label for="" class="text-dark"> Title </label>
                                                    <input type="text" id="title" name="title"
                                                        class="form-control title" required>
                                                </div>
                                                {{-- <div class="col-lg-6">
                                                <label for="" class="text-dark"> Heading </label>
                                                <input type="text" id="heading" name="heading" class="form-control heading" required>
                                            </div> --}}
                                                <div class="col-lg-6">
                                                    <label for="" class="text-dark"> Image </label>
                                                    <input type="file" name="pic" class="form-control pic">
                                                    {{-- <textarea name="desc" id="desc" class="form-control desc" required></textarea> --}}
                                                </div>
                                                <div class="col-lg-6">
                                                    <label for="" class="text-dark"> Link </label>
                                                    <input type="text" id="link" name="link"
                                                        class="form-control keyword link" required>
                                                </div>
                                                <div class="col-lg-6">
                                                    <label for="" class="text-dark"> Description </label>
                                                    <textarea name="desc" id="desc" class="form-control desc" required></textarea>
                                                </div>
                                                <div class="col-lg-2">
                                                    <button id="addAbout"
                                                        class="btn btn-primary mt-3 addAbout">ADD</button>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                    <div class="row showabout" id="sortabout">
                                        @foreach ($about as $item)
                                            <div class="col-lg-4">
                                                <div class="card shadow aboutdata" id="{{ $item->id }}">
                                                    <div class="card-header">
                                                        <a
                                                            href="{{ url('admin/mainmenu/delete-feature/' . $item->id . '/' . $slug) }}">
                                                            <button data-id="{{ $item->id }}"
                                                                data-slug="{{ $slug }}"
                                                                id="deleteaboutbtn"
                                                                class="btn btn-danger deleteaboutbtn"><i
                                                                    class="fa fa-trash"></i></button>
                                                        </a>
                                                        <a href="# {{ $item->id }}"><button
                                                                data-id="{{ $item->id }}"
                                                                class="btn btn-primary updaboutbtn"
                                                                id="updaboutbtn"><i
                                                                    class="fas fa-edit"></i></button></a>
                                                        {{-- POPUP --}}
                                                        <div id=" {{ $item->id }}" class="popup-container">
                                                            <div class="popup-content">
                                                                <a href="#" class="close">&times;</a>
                                                                <form id="updateAboutForm" class="updateAboutForm"
                                                                    method="post" data-id="cid"
                                                                    enctype="multipart/form-data">
                                                                    <input type="hidden" id="cid"
                                                                        class="cid" value="{{ $item->id }}"
                                                                        name="cid">
                                                                    <input type="hidden" id="old_pic"
                                                                        class="old_pic"
                                                                        value="{{ $item->pic }}"
                                                                        name="old_pic">

                                                                    @csrf
                                                                    <input type="hidden" class="slug"
                                                                        name="slug"
                                                                        value="{{ $slug ?? '' }}">
                                                                    <div class="card p-2">
                                                                        <h3>UPDATE ABOUT</h3>
                                                                        <div class="row">
                                                                            <div class="row">
                                                                                <div class="col-lg-6">
                                                                                    <label for=""
                                                                                        class="text-dark">Default
                                                                                        Title
                                                                                    </label>
                                                                                    <input type="text"
                                                                                        name="title"
                                                                                        id="updatetitle"
                                                                                        class="form-control updatetitle"
                                                                                        value="{{ $item->title }}"
                                                                                        required>
                                                                                </div>
                                                                                {{-- <div class="col-lg-6">
                                                                                <label for=""
                                                                                    class="text-dark">Default Heading
                                                                                </label>
                                                                                <input type="text"
                                                                                    name="heading"
                                                                                    id="updateheading" class="form-control updateheading"
                                                                                    value="{{ $item->heading ?? '' }}"
                                                                                    required>
                                                                            </div> --}}
                                                                                <div class="col-lg-6">
                                                                                    <label for=""
                                                                                        class="text-dark">Link
                                                                                    </label>
                                                                                    <input type="text"
                                                                                        name="link"
                                                                                        id="updatelink"
                                                                                        class="form-control updatelink"
                                                                                        value="{{ $item->link }}"
                                                                                        required>
                                                                                </div>
                                                                                <div class="col-lg-6">
                                                                                    <label for=""
                                                                                        class="text-dark">
                                                                                        Upload Image </label>
                                                                                    <input type="file"
                                                                                        name="pic"
                                                                                        id="updatepic"
                                                                                        class="form-control updatepic">
                                                                                    <img src="{{ asset('web/images/start/' . $item->pic) }}"
                                                                                        alt="#"
                                                                                        width="100">
                                                                                </div>
                                                                                <div class="col-lg-12">
                                                                                    <label for=""
                                                                                        class=" text-dark">
                                                                                        Description </label>
                                                                                    <textarea name="desc" id="updatedesc" class="form-control updatedesc" style="cursor: pointer;">{{ $item->desc }}
                                                                        </textarea>
                                                                                </div>
                                                                                <div class="col-lg-1">
                                                                                    <button id="updateaboutbtn"
                                                                                        data-id="{{ $item->id }}"
                                                                                        class="btn btn-primary mt-3 updateaboutbtn">UPDATE</button>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </form>
                                                            </div>
                                                        </div>
                                                        {{-- End popup --}}
                                                    </div>
                                                    <div class="card-body">
                                                        {{-- <h4 class="aboutheading">{{ $item->heading ?? '' }}</h4> --}}
                                                        <img src="{{ asset('web/images/start/' . $item->pic) }}"
                                                            alt="#" width="100">
                                                        <h4 class="abouttitle">{{ $item->title ?? '' }}</h4>
                                                        <p class="aboutdesc">{{ $item->desc ?? '' }}</p>
                                                        <p class="aboutlink">{{ $item->link ?? '' }}</p>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{--  WHAT YOU GET? --}}
                        <div class="card shadow ui-state-default sortsection" data-id="10">
                            <div class="card-header" id="headingSix">
                                <h5 class="mb-0">
                                    <button class="btn btn-link collapsed" type="button" data-toggle="collapse"
                                        data-target="#collapseSix" aria-expanded="false"
                                        aria-controls="collapseSix">
                                        WHAT YOU GET?
                                    </button>
                                </h5>
                            </div>
                            <div id="collapseSix" class="collapse" aria-labelledby="headingSix"
                                data-parent="#accordionExample">
                                <div class="card-body">
                                    {{-- <div class="Anytimesdata" id="Anytimesdata">
                                    <form id="updateAnytimetitleForm"
                                        method="post">
                                        @csrf
                                        <input type="hidden" name="slug" class="slug" value="{{ $slug ?? '' }}">

                                        <div class="card p-2 showAnytimedata">
                                            <label for="" class="text-dark">Default Title </label>
                                            <input type="text" name="title" class="form-control"
                                                value="{{ $single->support_title ?? '' }}">

                                            <label for="" class="text-dark">Link</label>
                                            <input type="text" name="link" class="form-control"
                                                value="{{ $single->support_link ?? '' }}">

                                            <label for="" class="text-dark"> <b>Description</b> </label>
                                            <textarea name="desc" class="form-control editor">{{ $single->support_desc ?? '' }}</textarea>

                                            <button class="btn btn-primary mt-3">Update</button>
                                        </div>
                                    </form>
                                </div> --}}
                                    <form method="post" id="anytime_form" enctype="multipart/form-data">
                                        <input type="hidden" class="slug" name="slug"
                                            value="{{ $slug ?? '' }}">
                                        @csrf
                                        <div class="card p-2">
                                            <label for="" class="text-dark"> Heading</label>
                                            <input type="text" name="heading" id="heading"
                                                class="form-control anytime_heading"
                                                value="{{ $anytimes->first()->heading ?? '' }}">

                                            <label for="" class="text-dark"> Upload Image </label>
                                            <input type="file" name="pic" class="form-control">
                                            <img src="{{ isset($anytimes->first()->pic) ? asset('web/images/start/' . $anytimes->first()->pic) : '' }}"
                                                alt="" width="100" height="100">
                                            <button class="btn btn-primary mt-3 anytime_heading_btn"
                                                id="anytime_heading_btn">Update</button>
                                        </div>
                                    </form>
                                    <form method="post" data-id="cid">
                                        <input type="hidden" id="cid" class="cid" value="0"
                                            name="cid">
                                        @csrf
                                        <input type="hidden" name="slug" class="slug"
                                            value="{{ $slug ?? '' }}">
                                        <div class="card p-2">
                                            <h3>ADD WHAT YOU GET CARD</h3>
                                            <div class="row">
                                                <div class="col-lg-6">
                                                    <label for="" class="text-dark"> Title </label>
                                                    <input type="text" name="title" id="anytimetitle"
                                                        class="form-control anytimetitle" required>
                                                </div>

                                                <div class="col-lg-6">
                                                    <label for="" class="text-dark"> Icon </label>
                                                    <input type="text" name="icon" id="anytimeicon"
                                                        class="form-control anytimeicon">
                                                    <a href="https://fontawesome.com/icons" target="_blank">View
                                                        Icon List</a>
                                                </div>
                                                <div class="col-lg-6">
                                                    <label for="" class="text-dark">Card Link</label>
                                                    <input type="text" name="link" id="anytimelink"
                                                        class="form-control anytimelink">
                                                </div>
                                                <div class="col-lg-1">
                                                    <button id="addAnytime"
                                                        class="btn btn-primary mt-3 addAnytime">ADD</button>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                    <div class="row showAnytime" id="sortanytime">
                                        @foreach ($anytimes as $anytime)
                                            <div class="col-lg-4">
                                                <div class="card shadow anytimedata" id="{{ $anytime->id }}">
                                                    <div class="card-header">
                                                        <a
                                                            href="{{ url('admin/mainmenu/delete-feature/' . $anytime->id . '/' . $slug) }}">
                                                            <button data-id="{{ $anytime->id }}"
                                                                data-slug="{{ $slug }}"
                                                                id="deleteanytimebtn"
                                                                class="btn btn-danger deleteanytimebtn"><i
                                                                    class="fa fa-trash"></i></button>
                                                        </a>
                                                        <a href="# {{ $anytime->title }}"><button
                                                                data-id="{{ $anytime->id }}"
                                                                class="btn btn-primary updanytimebtn"><i
                                                                    class="fas fa-edit"></i></button></a>
                                                        {{-- POPUP --}}
                                                        <div id=" {{ $anytime->title }}" class="popup-container">
                                                            <div class="popup-content">
                                                                <a href="#" class="close">&times;</a>
                                                                <form method="post" enctype="multipart/form-data"
                                                                    id="post-form" data-id="cid">
                                                                    <input type="hidden" id="cid"
                                                                        class="cid" value="{{ $anytime->id }}"
                                                                        name="cid">
                                                                    @csrf
                                                                    <input type="hidden" name="slug"
                                                                        class="slug"
                                                                        value="{{ $slug ?? '' }}">
                                                                    <div class="card p-2">
                                                                        <h3>UPDATE WHAT YOU GET</h3>
                                                                        <a href="https://fontawesome.com/icons"
                                                                            target="_blank">View Icon List</a>

                                                                        <div class="row">

                                                                            <div class="col-lg-6">
                                                                                <label for=""
                                                                                    class="text-dark">
                                                                                    Title
                                                                                </label>
                                                                                <input type="text" name="title"
                                                                                    id="updatetitle"
                                                                                    class="form-control updatetitle"
                                                                                    value="{{ $anytime->title }}"
                                                                                    required>
                                                                            </div>


                                                                            <div class="col-lg-6">
                                                                                <label for=""
                                                                                    class="text-dark">
                                                                                    Icon
                                                                                </label>
                                                                                <input type="text" name="icon"
                                                                                    id="updateicon"
                                                                                    class="form-control updateicon"
                                                                                    value="{{ $anytime->icon }}">
                                                                            </div>
                                                                            <div class="col-lg-6">
                                                                                <label for=""
                                                                                    class="text-dark">Card
                                                                                    Link</label>
                                                                                <input type="text" name="link"
                                                                                    id="updatelink"
                                                                                    class="form-control updatelink"
                                                                                    value="{{ $anytime->link }}">
                                                                            </div>
                                                                            <div class="col-lg-3">
                                                                                <button id="updateanytimebtn"
                                                                                    data-id="{{ $anytime->id }}"
                                                                                    class="btn btn-primary mt-3 updateanytimebtn">update</button>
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
                                                        <h3>{{ $anytime->title }}</h3>
                                                        <p>{{ $anytime->link }}</p>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- WHAT OUR CLIENTS SAY ABOUT US -->
                        {{-- <div class="card shadow">
                        <div class="card-header" id="headingNine">
                            <h5 class="mb-0">
                                <button class="btn btn-link collapsed" type="button" data-toggle="collapse"
                                    data-target="#collapseNine" aria-expanded="false"
                                    aria-controls="collapseNine">
                                    WHAT OUR CLIENTS SAY ABOUT US
                                </button>
                            </h5>
                        </div>
                        <div id="collapseNine" class="collapse" aria-labelledby="headingNine"
                            data-parent="#accordionExample">
                            <div class="card-body">
                                <!-- REF# <img src="{{ asset('admin/images/vps2.png') }}" class="responsive mb-3" width="300px"> -->
                                <form method="post" id="client_submit_form" enctype="multipart/form-data" data-id="cid">
                                    <input type="hidden" id="cid" class="cid" value="0"
                                        name="cid">
                                        <input type="hidden" name="slug" class="slug"
                                        value="{{ $slug ?? '' }}">
                                    @csrf
                                    <div class="card p-2">
                                        <h3>ADD WHAT OUR CLIENTS SAY ABOUT US CARD</h3>
                                        <div class="row">

                                            <div class="col-lg-6">
                                                <label for="" class="text-dark"> Client Name </label>
                                                <input type="text" name="title" class="form-control" required>
                                            </div>
                                            <div class="col-lg-5">
                                                <label for="" class="text-dark"> Client Review </label>
                                                <textarea name="desc" class="form-control" required></textarea>
                                            </div>
                                            <div class="col-lg-5">
                                                <label for="" class="text-dark"> Select Company Logo Image
                                                </label>
                                                <input type="file" name="pic" class="form-control"
                                                    required>
                                            </div>
                                            <div class="col-lg-1">
                                                <button class="btn btn-primary mt-3 client_insert_btn">ADD</button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                                <div id="client_append" class="row">
                                    @foreach ($testimonials as $testimonial)
                                        <div class="col-lg-4">
                                            <div class="card shadow">
                                                <div class="card-header">
                                                        <button data-id="{{ $testimonial->id }}" class="btn btn-danger delete_product_btn">
                                                            <i class="fa fa-trash"></i>
                                                        </button>
                                                    <a href="#{{ $testimonial->id }}">
                                                        <button class="btn btn-primary">
                                                            <i class="fas fa-edit"></i>
                                                        </button>
                                                    </a>
                                                    POPUP
                                                    <div id="{{ $testimonial->id }}" class="popup-container">
                                                        <div class="popup-content">
                                                            <a href="#" class="close">&times;</a>
                                                            <form action="{{ url('admin/mainmenu/add-testimonial-card') }}" class="client_update_form" method="post" enctype="multipart/form-data" id="post-form" data-id="cid">
                                                                <input type="hidden" id="cid" class="cid" value="{{ $testimonial->id }}" name="cid">
                                                                <input type="hidden" id="old_pic" class="old_pic" value="{{ $testimonial->pic }}" name="old_pic">
                                                                @csrf
                                                                <input type="hidden" name="slug" class="slug"
                                                                value="{{ $slug ?? '' }}">
                                                                <div class="card p-2">
                                                                    <h3>UPDATE WHAT OUR CLIENTS SAY ABOUT US CARD</h3>
                                                                    <div class="row">
                                                                        <div class="col-lg-6">
                                                                            <label for="" class="text-dark"> Client Name </label>
                                                                            <input type="text" name="title" class="form-control" value="{{ $testimonial->title }}" required>
                                                                        </div>
                                                                        <div class="col-lg-5">
                                                                            <label for="" class="text-dark"> Client Review </label>
                                                                            <textarea name="desc" class="form-control" required>{{ $testimonial->desc }}</textarea>
                                                                        </div>
                                                                        <div class="col-lg-5">
                                                                            <label for="" class="text-dark"> Select Company Logo Image </label>
                                                                            <input type="file" name="pic" class="form-control">
                                                                            <img src="{{ asset('web/images/start/' . $testimonial->pic) }}" class="client_img" alt="Proudct-pic" width="100" height="100">
                                                                        </div>
                                                                        <div class="col-lg-1">
                                                                            <button data-id="{{ $testimonial->id }}" class="btn btn-primary mt-3 client_update_btn">Update</button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                    End popup

                                                </div>
                                                <div class="card-body">
                                                    <img src="{{ asset('web/images/start/' . $testimonial->pic) }}" class="client_img" alt="Proudct-pic" width="150" height="150">
                                                    <h3>{{ $testimonial->title }}</h3>
                                                    <p>{{ $testimonial->desc }}</p>
                                                </div>

                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                            </div>
                        </div>
                    </div> --}}
                    @endif
                </div>
            </div>
        </div>
    </section>
</div>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

<script src="https://code.jquery.com/jquery-3.6.0.js"></script>
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>
<script>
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
                url: "{{ route('menusections.store-data-order') }}",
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
</script>
@include('admin.include.footer')
@include('admin.mainmenu.mainmanu-script')
