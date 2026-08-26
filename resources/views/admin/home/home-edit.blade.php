<?php

use App\Http\Controllers\StaticController;

use App\Models\HomepageFeature;
use App\Models\Slider;

$sliders = StaticController::fetchSliders('HOME', 'home');
$products = StaticController::fetchAllContent(new HomepageFeature(), 'PRODUCT', 'home');
$offers = StaticController::fetchAllContent(new HomepageFeature(), 'OFFER', 'home');
$why_us = StaticController::fetchAllContent(new HomepageFeature(), 'WHYCHOOSE', 'home');
$features = StaticController::fetchAllContent(new HomepageFeature(), 'FEATURE', 'home');
$cpanels = StaticController::fetchAllContent(new HomepageFeature(), 'CPANEL', 'home');
$supports = StaticController::fetchAllContent(new HomepageFeature(), 'SUPPORT', 'home');
$addons = StaticController::fetchAllContent(new HomepageFeature(), 'ADDON', 'home');
$promises = StaticController::fetchAllContent(new HomepageFeature(), 'PROMISE', 'home');
$anytimes = StaticController::fetchAllContent(new HomepageFeature(), 'SUPPORT', 'home');
$testimonials = StaticController::fetchAllContent(new HomepageFeature(), 'TESTIM', 'home');
$success = StaticController::fetchAllContent(new HomepageFeature(), 'SUCCESS', 'home');
$globals = StaticController::fetchAllContent(new HomepageFeature(), 'GLOBAL', 'home');
$differents = StaticController::fetchAllContent(new HomepageFeature(), 'DIFFERENT', 'home');
$migration = StaticController::fetchAllContent(new HomepageFeature(), 'MIGRATION', 'home');
$advantage = StaticController::fetchAllContent(new HomepageFeature(), 'ADVANTAGE', 'home');
$general_faq = StaticController::fetchAllContent(new HomepageFeature(), 'GENERALFAQ', 'home');
$reguard_faq = StaticController::fetchAllContent(new HomepageFeature(), 'REGUARDFAQ', 'home');
$support_faq = StaticController::fetchAllContent(new HomepageFeature(), 'SUPPORTFAQ', 'home');
$seoData = StaticController::fetchAllContent(new HomepageFeature(), 'SEO', 'home');
// $slider_list = StaticController::SliderList('home', $slug);
$money = StaticController::getMoneyList('HOME');
$migrateus = StaticController::getMigrateUsList('HOME');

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

    .ck-editor {
        cursor: auto;
    }
</style>

<x-admin-header title="HOME PAGE EDIT" />
@include('admin.include.navbar')
@include('admin.include.sidebar')
{{-- @extends("layouts.admin")
@section('title', "HOME PAGE EDIT")
@section("content") --}}
<div class="main-content">
    <section class="section">
        <div class="accordion" id="accordionExample">
            <h1>HOME PAGE | EDIT</h1>
            <div id="sections-container">
                <div id="sortable">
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
                                <form  method="post" data-id="cid">
                                    <input type="hidden" id="cid" class="cid" value="0" name="cid">
                                    @csrf
                                    <div class="card p-2">
                                        <h3>ADD SEO</h3>
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <label for="" class="text-dark"> Title </label>
                                                <input type="text" id="title" name="title" class="form-control title" required>
                                            </div>
                                            <div class="col-lg-6">
                                                <label for="" class="text-dark"> Desc </label>
                                                <textarea name="desc" id="desc" class="form-control desc" required></textarea>
                                            </div>
                                            <div class="col-lg-6">
                                                <label for="" class="text-dark"> Keyword </label>
                                                <input type="text" id="keyword" name="keyword" class="form-control keyword" required>
                                            </div>
                                            <div class="col-lg-2">
                                                <button id="addseo" class="btn btn-primary mt-3 addseo">ADD</button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                                <div id="showseo" class="row showseo">
                                    @foreach ($seoData as $seo)
                                        <div class="col-lg-3">
                                            <div class="card shadow">
                                                <div class="card-header">
                                                    {{-- <a href="{{ url('admin/homepage/delete-feature/' . $seo->id) }}"> --}}
                                                        <button data-id="{{$seo->id}}" id="deletebtn" class="btn btn-danger deletebtn"><i
                                                                class="fa fa-trash"></i></button>
                                                    <a href="#{{ $seo->id }}">
                                                        <button data-id="{{$seo->id}}" class="btn btn-primary updbtn" id=""><i
                                                                class="fas fa-edit"></i></button>
                                                            </a>
                                                    {{-- POPUP --}}
                                                    <div id="{{ $seo->id }}" class="popup-container">
                                                        <div class="popup-content">
                                                            <a href="#" class="close">&times;</a>
                                                            <form id="post-form" data-id="cid" method="post" enctype="multipart/form-data">
                                                                <input type="hidden" id="cid" class="cid"
                                                                    value="{{ $seo->id }}" name="cid">
                                                                @csrf
                                                                <div class="card p-2">
                                                                    <h3>UPDATE SEO CARD</h3>
                                                                    <div class="row">
                                                                        <div class="col-lg-6">
                                                                            <label for="" class="text-dark">Title </label>
                                                                            <input type="text" name="title" id="updatetitle" class="form-control updatetitle" value="{{ $seo->title ?? '' }}">
                                                                        </div>
                                                                        <div class="col-lg-6"><label for="" class="text-dark"> Desc </label>
                                                                            <textarea name="desc" id="updatedesc" class="form-control updatedesc">{{ $seo->desc ?? '' }}</textarea>
                                                                        </div>
                                                                        <div class="col-lg-6"><label for="" class="text-dark">Keyword </label>
                                                                            <input type="text" name="keyword" id="updatekayword" class="form-control updatekayword" value="{{ $seo->keyword ?? '' }}">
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
                                    <form method="post" id="addSliderForm"
                                        enctype="multipart/form-data" id="post-form" data-id="cid">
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
                                                    <label>Button Text</label>
                                                    <input type="text" name="button_text" placeholder="enter button text" class="form-control button_text">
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
                                        <select name="card_id" class="form-control card_id selectslidertitle" id="selectslidertitle">
                                            @foreach ($sliders as $item)
                                                <option value="{{ $item->id ?? '' }}">
                                                    {{ $item->title ?? '' }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <input type="text" name="list" class="form-control mt-2 list" placeholder="list item...">
                                        <button id="addsliderlist" class="btn btn-primary mt-3 addsliderlist">ADD</button>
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
                                                <div class="showsliderlist-{{ $item->id }}" id="showsliderlist">
                                                    @foreach ($item->Sliderlist as $data)
                                                        <div class="listdata">
                                                            <p class="sliderlist">
                                                                {{ $data->list }}
                                                            </p>
                                                            <a>  <button data-id="{{$data->id}}"  data-slug="{{$data->slug}}" id="deletesliderlistbtn" class="btn btn-danger deletesliderlistbtn"><i
                                                                class="fa fa-trash"></i></button></a>
                                                            <a href="#{{ $data->id }}"><button
                                                                    class="btn btn-primary updsliderlistbtn" id=""><i
                                                                        class="fas fa-edit"></i></button></a>
                                                            {{-- POPUP LIST --}}
                                                            <div id="{{ $data->id }}" class="popup-container">
                                                                <div class="popup-content">
                                                                    <a href="#" class="close">&times;</a>
                                                                    <form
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
                                                                        <input type="hidden" name="slug" class="slug"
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
                                                                                        id="updatelist" class="form-control updatelist"
                                                                                        value="{{ $data->list }}"
                                                                                        required>
                                                                                </div>
                                                                                <div class="col-lg-1">
                                                                                    <button
                                                                                    id="updatesliderlistbtn" data-id="{{ $data->id }}"  class="btn btn-primary mt-3 updatesliderlistbtn">Update</button>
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
                                                <a href="{{ url('admin/homepage/delete-slider/' . $item->id  . '/' . $item->slug) }}">
                                                    <button data-id="{{ $item->id }}"  data-slug="{{$item->slug}}" id="deletesliderbtn" class="btn btn-danger deletesliderbtn"><i
                                                            class="fa fa-trash"></i></button></a>

                                                <a href="# {{ $item->id }}" ><button data-id="{{ $item->id }}" class="btn btn-primary updsliderbtn"><i
                                                            class="fas fa-edit"></i></button></a>
                                                {{-- POPUP --}}
                                                <div id=" {{ $item->id }}" class="popup-container">
                                                    <div class="popup-content">
                                                        <a href="#" class="close">&times;</a>
                                                        <form method="post" enctype="multipart/form-data" data-id="cid" class="updateSliderForm">
                                                            <input type="hidden" id="erp-id" class="erp-id" value="{{ $item->id }}" name="cid">
                                                            <input type="hidden" id="old_pic" class="old_pic" value="{{ $item->pic }}" name="old_pic">
                                                            <input type="hidden" id="old_slider_bg" class="old_slider_bg" value="{{ $item->slider_bg }}" name="old_slider_bg">
                                                            <input type="hidden" id="old_slider_responsive" class="old_slider_responsive" value="{{ $item->responsive_img }}" name="old_slider_responsive">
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
                                                                        <label>Button Text</label>
                                                                        <input type="text" name="button_text" placeholder="enter button text" class="form-control button_text">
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
                    <!-- PRODUCT -->
                    <div class="card shadow">
                        <div class="card-header" id="headingTwo">
                            <h5 class="mb-0">
                                <button class="btn btn-link collapsed" type="button" data-toggle="collapse"
                                    data-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                    PRODUCTS
                                </button>
                            </h5>
                        </div>
                        <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionExample">
                            <div class="card-body">
                                <form method="post">
                                    @csrf
                                    <div class="card p-2">
                                        <label for="" class="text-dark"> Title</label>
                                        <input type="text" name="title" id="product_title" class="form-control product_title" value="{{ $single->product_title }}">

                                        <label for="" class="text-dark"> <b>Sub Title</b> </label>
                                        <textarea name="desc" id="product_desc" class="form-control product_desc">{{ $single->product_desc }}</textarea>

                                        <button class="btn btn-primary mt-3 product_title_btn" id="product_title_btn">Update</button>
                                    </div>
                                </form>
                                <form  method="post" id="product_add_form" enctype="multipart/form-data" data-id="cid">
                                    <input type="hidden" id="cid" class="cid" value="0" name="cid">
                                    @csrf
                                    <div class="card p-2">
                                        <h3>ADD PRODUCTS CARD</h3>
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <label for="" class="text-dark"> Title </label>
                                                <input type="text" name="title" class="form-control product_insert_title" required>
                                            </div>
                                            <div class="col-lg-6">
                                                <label for="" class="text-dark"> Redirect Url </label>
                                                <input type="text" name="weblink" class="form-control product_insert_link" required>
                                            </div>

                                            <div class="col-lg-6">
                                                <label for="" class="text-dark"> Select Product Image </label>
                                                <input type="file" name="pic" class="form-control product_insert_pic" required>
                                            </div>
                                            <div class="col-lg-2">
                                                <button id="submit_product_btn" class="btn btn-primary mt-3 submit_product_btn">ADD</button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                                <div class="row" id="append_product">
                                    @foreach ($products as $product)
                                        <div class="col-lg-4">
                                            <div class="card shadow">
                                                <div class="card-header">
                                                        <button data-id="{{ $product->id }}" id="delete_product_btn" class="btn btn-danger delete_product_btn">
                                                            <i class="fa fa-trash"></i>
                                                        </button>
                                                    <a href="#{{ $product->id }}"><button class="btn btn-primary"><i class="fas fa-edit"></i></button></a>
                                                    {{-- POPUP --}}
                                                    <div id="{{ $product->id }}" class="popup-container">
                                                        <div class="popup-content">
                                                            <a href="#" class="close">&times;</a>
                                                            <form  method="post" enctype="multipart/form-data" class="product_update_form" id="post-form" data-id="cid">
                                                                <input type="hidden" id="cid" class="cid" value="{{ $product->id }}" name="cid">
                                                                <input type="hidden" id="old_pic" class="old_pic" value="{{ $product->pic }}" name="old_pic">
                                                                @csrf
                                                                <div class="card p-2">
                                                                    <h3>UPDATE PRODUCT CARDS</h3>
                                                                    <div class="row">
                                                                        <div class="col-lg-6">
                                                                            <label for="" class="text-dark"> Title </label>
                                                                            <input type="text" name="title" class="form-control" value="{{ $product->title }}" required>
                                                                        </div>
                                                                        <div class="col-lg-6">
                                                                            <label for="" class="text-dark"> Redirect Url </label>
                                                                            <input type="text" name="weblink" class="form-control" value="{{ $product->link }}">
                                                                        </div>
                                                                        <div class="col-lg-8">
                                                                            <label for="" class="text-dark"> Select Product Image </label>
                                                                            <input type="file" name="pic" class="form-control">
                                                                            <img src="{{ asset('web/images/home/' . $product->pic) }}" class="product_img" alt="Proudct-pic" width="100" height="100">
                                                                        </div>
                                                                        <div class="col-lg-2">
                                                                            <button class="btn btn-primary mt-3 update_product_btn" data-id="{{ $product->id }}">Update</button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                    {{-- End popup --}}
                                                </div>
                                                <div class="card-body">
                                                    <img src="{{ asset('web/images/home/' . $product->pic) }}" class="product_img" alt="Proudct-pic" width="150" height="150">
                                                    <h3>{{ $product->title }}</h3>
                                                    <p>{{ $product->link }}</p>
                                                </div>

                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                            </div>
                        </div>
                    </div>
                    <!-- WE OFFER   -->
                    <div class="card shadow">
                        <div class="card-header" id="headingFour">
                            <h5 class="mb-0">
                                <button class="btn btn-link collapsed" type="button" data-toggle="collapse"
                                    data-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                                    WE OFFER
                                </button>
                            </h5>
                        </div>
                        <div id="collapseFour" class="collapse" aria-labelledby="headingFour"
                            data-parent="#accordionExample">
                            <div class="card-body">
                                <form method="post">
                                    @csrf
                                    <div class="card p-2">
                                        <label for="" class="text-dark"> Title </label>
                                        <input type="text" name="title" id="offer_title" class="form-control offer_title" value="{{ $single->offer_title }}">

                                        <label for="" class="text-dark"> <b>Sub Title</b> </label>
                                        <textarea name="desc" id="offer_desc" class="form-control offer_desc">{{ $single->offer_desc }}</textarea>

                                        <button class="btn btn-primary mt-3 offer_title_btn" id="offer_title_btn">Update</button>
                                    </div>
                                </form>
                                <form  method="post" id="offer_add_form" data-id="cid">
                                    <input type="hidden" id="cid" class="cid" value="0" name="cid">
                                    @csrf
                                    <div class="card p-2">
                                        <h3>ADD OFFER CARD</h3>
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <label for="" class="text-dark"> Title </label>
                                                <input type="text" name="title" class="form-control offer_title_insert" required>
                                            </div>
                                            <div class="col-lg-5">
                                                <label for="" class="text-dark"> Description</label>
                                                <textarea name="desc" class="form-control offer_desc_insert" required></textarea>
                                            </div>
                                            <div class="col-lg-5">
                                                <label for="" class="text-dark"> Select PNG Image </label>
                                                <input type="file" name="pic" class="form-control offer_pic_insert" required>
                                            </div>
                                            <div class="col-lg-1">
                                                <button class="btn btn-primary mt-3 submit_offer_btn" id="submit_offer_btn">ADD</button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                                <div id="offer_append" class="row">
                                    @foreach ($offers as $offer)
                                        <div class="col-lg-4">
                                            <div class="card shadow">
                                                <div class="card-header">
                                                        <button data-id="{{ $offer->id }}" class="btn btn-danger delete_product_btn" id="delete_product_btn">
                                                            <i class="fa fa-trash"></i>
                                                        </button>
                                                    <a href="#{{ $offer->id }}">
                                                        <button class="btn btn-primary">
                                                            <i class="fas fa-edit"></i>
                                                        </button>
                                                    </a>
                                                    {{-- POPUP --}}
                                                    <div id="{{ $offer->id }}" class="popup-container">
                                                        <div class="popup-content">
                                                            <a href="#" class="close">&times;</a>
                                                            <form action="" method="post" class="offer_update_form" enctype="multipart/form-data" id="post-form" data-id="cid">
                                                                <input type="hidden" id="cid" class="cid" value="{{ $offer->id }}" name="cid">
                                                                <input type="hidden" id="old_pic" class="old_pic" value="{{ $offer->id }}" name="old_pic">
                                                                @csrf
                                                                <div class="card p-2">
                                                                    <h3>UPDATE OFFER CARD</h3>
                                                                    <div class="row">
                                                                        <div class="col-lg-6">
                                                                            <label for="" class="text-dark"> Title
                                                                            </label>
                                                                            <input type="text" name="title" class="form-control" value="{{ $offer->title }}" required>
                                                                            <input type="hidden" id="old_pic" class="old_pic" value="{{ $product->pic }}" name="old_pic">
                                                                        </div>
                                                                        <div class="col-lg-5">
                                                                            <label for="" class="text-dark"> Description</label>
                                                                            <textarea name="desc" class="form-control" required>{{ $offer->desc }}</textarea>
                                                                        </div>
                                                                        <div class="col-lg-5">
                                                                            <label for="" class="text-dark"> Select PNG Image </label>
                                                                            <input type="file" name="pic" class="form-control">
                                                                            <img src="{{ asset('web/images/home/' . $offer->pic) }}" class="offer_img" alt="Proudct-pic" width="150" height="150">
                                                                        </div>
                                                                        <div class="col-lg-1">
                                                                            <button data-id="{{ $offer->id }}" class="btn btn-primary mt-3 update_offer_btn">Update</button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                    {{-- End popup --}}
                                                </div>
                                                <div class="card-body">
                                                    <img src="{{ asset('web/images/home/' . $offer->pic) }}" class="offer_img" alt="Proudct-pic" width="150" height="150">
                                                    <h3>{{ $offer->title }}</h3>
                                                    <p>{{ $offer->desc }}</p>
                                                </div>

                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- WHY CHOOSE VNET? -->
                    <div class="card shadow">
                        <div class="card-header" id="headingWhyus">
                            <h5 class="mb-0">
                                <button class="btn btn-link collapsed" type="button" data-toggle="collapse"
                                    data-target="#collapseWhyus" aria-expanded="false" aria-controls="collapseWhyus">
                                    WHY CHOOSE VNET?
                                </button>
                            </h5>
                        </div>
                        <div id="collapseWhyus" class="collapse" aria-labelledby="headingWhyus"
                            data-parent="#accordionExample">
                            <div class="card-body">
                                <form method="post">
                                    @csrf
                                    <div class="card p-2">
                                        <label for="" class="text-dark"> Title</label>
                                        <input type="text" id="whyus_title" name="title" class="form-control whyus_title" value="{{ $single->why_us_title }}">

                                        <label for="" class="text-dark"> <b>Sub Title</b> </label>
                                        <textarea name="desc" id="whyus_desc" class="form-control whyus_desc">{{ $single->why_us_desc }}</textarea>

                                        <button class="btn btn-primary mt-3 whyus_title_btn" id="whyus_title_btn">Update</button>
                                    </div>
                                </form>
                                <form a method="post" enctype="multipart/form-data" id="whyus_submit_form" data-id="cid">
                                    <input type="hidden" id="cid" class="cid" value="0"
                                        name="cid">
                                    @csrf
                                    <div class="card p-2">
                                        <h3>ADD WHY CHOOSE VNET CARD</h3>
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <label for="" class="text-dark"> Title </label>
                                                <input type="text" name="title" class="form-control whyus_insert_title" required>
                                            </div>
                                            <div class="col-lg-6">
                                                <label for="" class="text-dark"> Select PNG Image </label>
                                                <input type="file" name="pic" class="form-control whyus_insert_pic" required>
                                            </div>
                                            <div class="col-lg-1">
                                                <button id="whyus_submit_btn" class="btn btn-primary mt-3 whyus_submit_btn">ADD</button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                                <div id="why_us_append" class="row">
                                    @foreach ($why_us as $item)
                                        <div class="col-lg-4">
                                            <div class="card shadow">
                                                <div class="card-header">
                                                        <button class="btn btn-danger delete_product_btn"  id="delete_product_btn" data-id="{{ $item->id }}">
                                                            <i class="fa fa-trash"></i>
                                                        </button>
                                                    <a href="#{{ $item->id }}">
                                                        <button class="btn btn-primary">
                                                            <i class="fas fa-edit"></i>
                                                            </button>
                                                        </a>
                                                    {{-- POPUP --}}
                                                    <div id="{{ $item->id }}" class="popup-container">
                                                        <div class="popup-content">
                                                            <a href="#" class="close">&times;</a>
                                                            <form class="whyus_update_form" method="post" enctype="multipart/form-data" id="post-form" data-id="cid">
                                                                <input type="hidden" id="cid" class="cid" value="{{ $item->id }}" name="cid">
                                                                <input type="hidden" id="old_pic" class="old_pic" value="{{ $item->pic }}" name="old_pic">
                                                                @csrf
                                                                <div class="card p-2">
                                                                    <h3>UPDATE WHY CHOOSE VNET?</h3>
                                                                    <div class="row">
                                                                        <div class="col-lg-6">
                                                                            <label for="" class="text-dark"> Title
                                                                            </label>
                                                                            <input type="text" name="title" class="form-control" value="{{ $item->title }}" required>
                                                                        </div>
                                                                        <div class="col-lg-6">
                                                                            <label for="" class="text-dark"> Select PNG Image </label>
                                                                            <input type="file" name="pic" class="form-control">
                                                                            <img src="{{ asset('web/images/home/' . $item->pic) }}" class="whyus_img" alt="Proudct-pic" width="150" height="150">
                                                                        </div>
                                                                        <div class="col-lg-1">
                                                                            <button data-id="{{ $item->id }}" class="btn btn-primary mt-3 whyus_update_btn">Update</button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                    {{-- End popup --}}
                                                </div>
                                                <div class="card-body">
                                                    <img src="{{ asset('web/images/home/' . $item->pic) }}" class="whyus_img" alt="Proudct-pic" width="150" height="150">
                                                    <h3> {{ $item->title }}</h3>
                                                    {{-- <p>{{ $item->desc }}</p> --}}
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                            </div>
                        </div>
                    </div>
                    {{-- DIFFERENT --}}
                    <div class="card shadow">
                        <div class="card-header" id="headingDifferent">
                            <h5 class="mb-0">
                                <button class="btn btn-link collapsed" type="button" data-toggle="collapse"
                                    data-target="#collapseDifferent" aria-expanded="false"
                                    aria-controls="collapseDifferent">
                                    DIFFERENT
                                </button>
                            </h5>
                        </div>
                        <div id="collapseDifferent" class="collapse" aria-labelledby="headingDifferent"
                            data-parent="#accordionExample">
                            <div class="card-body">

                                <form  method="post">
                                    @csrf
                                    <div class="card p-2">
                                        <label for="" class="text-dark"> Title </label>
                                        <input type="text" name="title" id="different_title" class="form-control different_title" value="{{ $single->different_title ?? '' }}">

                                        <label for="" class="text-dark"> <b>Sub Title</b> </label>
                                        <textarea name="desc" id="different_desc" class="form-control different_desc">{{ $single->different_desc ?? '' }}</textarea>

                                        <button class="btn btn-primary mt-3 diffrent_title">Update</button>
                                    </div>
                                </form>
                                <form method="post" id="different_submit_form" enctype="multipart/form-data" data-id="cid">
                                    <input type="hidden" id="cid" class="cid" value="0" name="cid">
                                    @csrf
                                    <div class="card p-2">
                                        <h3>ADD DIFFERENT CARD</h3>
                                        <div class="row">

                                            <div class="col-lg-6">
                                                <label for="" class="text-dark"> Title </label>
                                                <input type="text" name="title" class="form-control different_title_insert" required>
                                            </div>
                                            <div class="col-lg-5">
                                                <label for="" class="text-dark"> Description</label>
                                                <textarea name="desc" class="form-control different_desc_insert" required></textarea>
                                            </div>
                                            <div class="col-lg-5">
                                                <label for="" class="text-dark"> Select Image </label>
                                                <input type="file" name="pic" class="form-control different_pic_insert" required>
                                            </div>
                                            <div class="col-lg-1">
                                                <button class="btn btn-primary mt-3 different_submit_btn">ADD</button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                                <div id="different_append" class="row">
                                    @foreach ($differents as $item)
                                        <div class="col-lg-4">
                                            <div class="card shadow">
                                                <div class="card-header">
                                                        <button class="btn btn-danger delete_product_btn" id="delete_product_btn" data-id="{{ $item->id }}">
                                                            <i class="fa fa-trash"></i>
                                                        </button>
                                                    <a href="#{{ $item->id }}">
                                                        <button class="btn btn-primary">
                                                            <i class="fas fa-edit"></i>
                                                            </button>
                                                        </a>
                                                    {{-- POPUP --}}
                                                    <div id="{{ $item->id }}" class="popup-container">
                                                        <div class="popup-content">
                                                            <a href="#" class="close">&times;</a>
                                                            <form class="different_update_form" method="post" enctype="multipart/form-data" id="post-form" data-id="cid">
                                                                <input type="hidden" id="cid" class="cid" value="{{ $item->id }}" name="cid">
                                                                <input type="hidden" id="old_pic" class="old_pic" value="{{ $item->id }}" name="old_pic">
                                                                @csrf
                                                                <div class="card p-2">
                                                                    <h3>UPDATE DIFFERENT CARD</h3>
                                                                    <div class="row">
                                                                        <div class="col-lg-6">
                                                                            <label for="" class="text-dark"> Title </label>
                                                                            <input type="text" name="title" class="form-control" value="{{ $item->title }}" required>
                                                                            <input type="hidden" id="old_pic" class="old_pic" value="{{ $item->pic }}" name="old_pic">
                                                                        </div>
                                                                        <div class="col-lg-5">
                                                                            <label for="" class="text-dark"> Description</label>
                                                                            <textarea name="desc" class="form-control" required>{{ $item->desc }}</textarea>
                                                                        </div>
                                                                        <div class="col-lg-5">
                                                                            <label for="" class="text-dark"> Select Image </label>
                                                                            <input type="file" name="pic" class="form-control">
                                                                            <img src="{{ asset('web/images/home/' . $item->pic) }}" class="different_img" alt="Proudct-pic" width="150" height="150">
                                                                        </div>
                                                                        <div class="col-lg-1">
                                                                            <button data-id="{{ $item->id }}" class="btn btn-primary mt-3 different_update_btn">Update</button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                    {{-- End popup --}}
                                                </div>
                                                <div class="card-body">
                                                    <img src="{{ asset('web/images/home/' . $item->pic) }}" class="different_img" alt="Proudct-pic" width="150" height="150">
                                                    <h3>{{ $item->title }}</h3>
                                                    <p>{{ $item->desc }}</p>
                                                </div>

                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- CPANEL section -->
                    <div class="card shadow">
                        <div class="card-header" id="headingEight">
                            <h5 class="mb-0">
                                <button class="btn btn-link collapsed" type="button" data-toggle="collapse"
                                    data-target="#collapseEight" aria-expanded="false" aria-controls="collapseEight">
                                    PANELS INCLUDE
                                </button>
                            </h5>
                        </div>
                        <div id="collapseEight" class="collapse" aria-labelledby="headingEight"
                            data-parent="#accordionExample">
                            <div class="card-body">
                                <form method="post">
                                    @csrf
                                    <div class="card p-2">
                                        <label for="" class="text-dark"> Title </label>
                                        <input type="text" id="panelmaintitle" name="title" class="form-control panelmaintitle"value="{{ $single->tech_spec_title }}">
                                        <button id="paneltitlebtn" class="btn btn-primary mt-3 paneltitlebtn">Update</button>
                                    </div>
                                </form>
                                <form method="post"
                                    data-id="cid">
                                    <input type="hidden" id="cid" class="cid" value="0"
                                        name="cid">
                                    @csrf
                                    <div class="card p-2">
                                        <h3>ADD PANELS INCLUDE CARD</h3>
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <label for=""  class="text-dark"> Title </label>
                                                <input type="text" id="paneltitle" name="title" class="form-control paneltitle" required>
                                            </div>
                                            <div class="col-lg-6">
                                                <label for="" class="text-dark"> Desc </label>
                                                <textarea id="paneldesc" name="desc" class="form-control paneldesc" required></textarea>
                                            </div>
                                            <div class="col-lg-2">
                                                <button id="addpanelbtn" class="btn btn-primary mt-3 addpanelbtn">ADD</button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                                <div class="row showpanel" id="showpanel">
                                    @foreach ($cpanels as $cpanel)
                                        <div class="col-lg-3">
                                            <div class="card shadow">
                                                <div class="card-header">
                                                     <button class="btn btn-danger deletebtn" data-id="{{$cpanel->id}}" id="deletebtn"><i class="fa fa-trash"></i></button>
                                                    <a href="#{{ $cpanel->id }}"><button data-id="{{$cpanel->id}}" class="btn btn-primary"><i class="fas fa-edit"></i></button></a>
                                                    {{-- POPUP --}}
                                                    <div id="{{ $cpanel->id }}" class="popup-container">
                                                        <div class="popup-content">
                                                            <a href="#" class="close">&times;</a>
                                                            <form enctype="multipart/form-data" id="post-form" data-id="cid">
                                                                <input type="hidden" id="cid" class="cid" value="{{ $cpanel->id }}" name="cid">
                                                                @csrf
                                                                <div class="card p-2">
                                                                    <h3>UPDATE PANEL INCLUDE CARD</h3>
                                                                    <div class="row">
                                                                        <div class="col-lg-6">
                                                                            <label for="" class="text-dark">Title</label>
                                                                            <input type="text" id="updatepaneltitle" name="title" class="form-control updatepaneltitle" value="{{ $cpanel->title }}" required>
                                                                        </div>
                                                                        <div class="col-lg-6">
                                                                            <label for="" class="text-dark"> Desc </label>
                                                                            <textarea name="desc" id="updatepaneldesc" class="form-control updatepaneldesc" required>{{ $cpanel->desc }}</textarea>
                                                                        </div>
                                                                        <div class="col-lg-2">
                                                                            <button class="btn btn-primary mt-3 updatepanel" data-id="{{ $cpanel->id }}" id="updatepanel">Update</button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                    {{-- End popup --}}

                                                </div>
                                                <div class="card-body">
                                                    <h4 class="text-center"><i class="{{ $cpanel->icon }}"></i></h4>
                                                    <h3>{{ $cpanel->title }}</h3>
                                                    <p>{{ $cpanel->desc }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--  WHAT MAKES OUR HOSTING BEST?  -->
                    <div class="card shadow">
                        <div class="card-header" id="headingFive">
                            <h5 class="mb-0">
                                <button class="btn btn-link collapsed" type="button" data-toggle="collapse"
                                    data-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
                                    WHAT MAKES OUR HOSTING BEST?
                                </button>
                            </h5>
                        </div>
                        <div id="collapseFive" class="collapse" aria-labelledby="headingFive"
                            data-parent="#accordionExample">
                            <div class="card-body">
                                <!-- REF# <img src="{{ asset('admin/images/vps5.png') }}" class="responsive mb-3" width="300px"> -->
                                <form  method="post">
                                    @csrf
                                    <div class="card p-2">
                                        <label for="" class="text-dark"> Title </label>
                                        <input type="text" name="title" id="hosting_title" class="form-control hosting_title" value="{{ $single->addon_title }}">

                                        <label for="" class="text-dark"> <b>Sub Title</b> </label>
                                        <textarea name="desc" id="hosting_desc" class="form-control hosting_desc">{{ $single->addon_desc }}</textarea>

                                        <button class="btn btn-primary mt-3 hosting_title_btn" id="hosting_title_btn">Update</button>
                                    </div>
                                </form>
                                <form id="hosting_submit_form" method="post" enctype="multipart/form-data" data-id="cid">
                                    <input type="hidden" id="cid" class="cid" value="0" name="cid">
                                    @csrf
                                    <div class="card p-2">
                                        <h3>ADD WHAT MAKES OUR HOSTING BEST? CARD</h3>
                                        <div class="row">

                                            <div class="col-lg-6">
                                                <label for="" class="text-dark"> Title </label>
                                                <input type="text" name="title" class="form-control addon_title" required>
                                            </div>
                                            <div class="col-lg-5">
                                                <label for="" class="text-dark"> Description</label>
                                                <textarea name="desc" class="form-control addon_desc" required></textarea>
                                            </div>
                                            <div class="col-lg-5">
                                                <label for="" class="text-dark"> Select PNG Image </label>
                                                <input type="file" name="pic" class="form-control addon_pic" required>
                                            </div>
                                            <div class="col-lg-1">
                                                <button class="btn btn-primary mt-3 hosting_insert_btn" id="hosting_insert_btn">ADD</button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                                {{-- wmohb = what makes our hosting best --}}
                                <div id="wmohb_append" class="row">
                                    @foreach ($addons as $addon)
                                        <div class="col-lg-4">
                                            <div class="card shadow">
                                                <div class="card-header">
                                                        <button data-id="{{ $addon->id }}" class="btn btn-danger delete_product_btn">
                                                            <i class="fa fa-trash "></i>
                                                        </button>
                                                    <a href="#{{ $addon->id }}">
                                                        <button class="btn btn-primary">
                                                            <i class="fas fa-edit"></i>
                                                        </button>
                                                    </a>
                                                    {{-- POPUP --}}
                                                    <div id="{{ $addon->id }}" class="popup-container">
                                                        <div class="popup-content">
                                                            <a href="#" class="close">&times;</a>
                                                            <form action="{{ url('admin/homepage/add-addon-card') }}" class="wmohb_update_form" method="post" enctype="multipart/form-data" id="post-form" data-id="cid">
                                                                <input type="hidden" id="cid" class="cid" value="{{ $addon->id }}" name="cid">
                                                                <input type="hidden" id="old_pic" class="old_pic" value="{{ $addon->pic }}" name="old_pic">
                                                                @csrf
                                                                <div class="card p-2">
                                                                    <h3>UPDATE WHAT MAKES OUR HOSTING BEST?</h3>
                                                                    <div class="row">

                                                                        <div class="col-lg-6">
                                                                            <label for="" class="text-dark"> Title </label>
                                                                            <input type="text" name="title" class="form-control" value="{{ $addon->title }}" required>
                                                                        </div>
                                                                        <div class="col-lg-5">
                                                                            <label for="" class="text-dark"> Description</label>
                                                                            <textarea name="desc" class="form-control" required> {{ $addon->desc }} </textarea>
                                                                        </div>
                                                                        <div class="col-lg-5">
                                                                            <label for="" class="text-dark"> Select PNG Image </label>
                                                                            <input type="file" name="pic" class="form-control">
                                                                            <img src="{{ asset('web/images/home/' . $addon->pic) }}" class="addon_img" alt="Proudct-pic" width="100" height="100">
                                                                        </div>
                                                                        <div class="col-lg-1">
                                                                            <button data-id="{{ $addon->id }}" class="btn btn-primary mt-3 hostnig_update_btn">Update</button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                    {{-- End popup --}}
                                                </div>
                                                <div class="card-body">
                                                    <img src="{{ asset('web/images/home/' . $addon->pic) }}" class="addon_img" alt="Proudct-pic" width="150" height="150">
                                                    <h3>{{ $addon->title }}</h3>
                                                    <p>{{ $addon->desc }}</p>
                                                </div>

                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- WHY MIGRATE TO US? --}}
                    <div class="card shadow">
                        <div class="card-header" id="headingMigrateus">
                            <h5 class="mb-0">
                                <button class="btn btn-link collapsed" type="button" data-toggle="collapse"
                                    data-target="#collapseMigrateus" aria-expanded="false"
                                    aria-controls="collapseMigrateus">
                                    WHY MIGRATE TO US?
                                </button>
                            </h5>
                        </div>
                        <div id="collapseMigrateus" class="collapse" aria-labelledby="headingMigrateus"
                            data-parent="#accordionExample">
                            <div class="card-body">
                                <form  method="post">
                                    @csrf

                                    <div class="card p-2">
                                        <label for="" class="text-dark"> Title </label>
                                        <input type="text" name="title" class="form-control why_migrate_title"
                                            value="{{ $single->why_mig_us_title ?? '' }}">
                                        <label for="" class="text-dark"> <b>Sub Title</b> </label>
                                        <input type="text" name="desc" class="form-control why_migrate_desc"
                                            value="{{ $single->why_mig_us_desc ?? '' }}">
                                        <button class="btn btn-primary mt-3 why_migrate_title_btn">Update</button>
                                    </div>
                                </form>

                                <div class="row ">
                                    <div class="col-lg-6">
                                        <form  id="why_migrate_submit_form" method="post" enctype="multipart/form-data" data-id="cid">
                                            <input type="hidden" id="cid" class="cid" value="0" name="cid">
                                            @csrf

                                            <div class="card p-2">
                                                <h3>ADD WHY MIGRATE TO US TITLE</h3>
                                                <div class="row">
                                                    <div class="col-lg-12">
                                                        <label for="" class="text-dark"> Title </label>
                                                        <input type="text" name="title" class="form-control migrate_title_insert">
                                                    </div>
                                                    <div class="col-lg-12">
                                                        <label for="" class="text-dark"> Select Image
                                                        </label>
                                                        <input type="file" name="pic" class="form-control migrate_pic_insert"
                                                            required>
                                                    </div>
                                                    <div class="col-lg-1">
                                                        <button class="btn btn-primary mt-3 why_migrate_insert_btn">ADD Title</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="col-lg-6">
                                        <h3>ADD WHY MIGRATE TO US CARD</h3>
                                        <form id="why_migrate_submitlist_form" method="post" data-id="cid">
                                            <input type="hidden" id="cid" class="cid" value="0" name="cid">
                                            @csrf
                                            <label for="" class="text-dark"> Select Card </label>
                                            <select id="migration_dropdown" name="card_id" class="form-control">
                                                @foreach ($migrateus as $item)
                                                    <option value="{{ $item->id ?? '' }}">{{ $item->title ?? '' }} </option>
                                                @endforeach
                                            </select>
                                            <label for="" class="text-dark"> Enter Card's list </label>
                                            <input type="text" name="list" class="form-control migratetitle" placeholder="list item...">
                                            <button class="btn btn-primary mt-3 migrate_list_btn" id="{{ $item->id}}" data-id="{{ $item->id}}">ADD Lists</button>
                                        </form>
                                    </div>
                                </div>
                                {{-- migratedata --}}
                                {{-- id="{{ $mig_us->id }}"  --}}
                                <div id="whymigrate_append" class="row">
                                    @foreach ($migrateus as $mig_us)
                                        <div class="col-lg-3">
                                            <div class="card shadow migratedata" data-id="{{ $mig_us->id }}">
                                                <div class="card-header">                                                    
                                                        <button class="btn btn-danger why_migrate_delete_btn" data-id="{{$mig_us->id}}">
                                                            <i class="fa fa-trash"></i>
                                                        </button>
                                                    <a href="#{{ $mig_us->id }}">
                                                        <button class="btn btn-primary">
                                                            <i class="fas fa-edit"></i>
                                                        </button>
                                                    </a>
                                                    {{-- POPUP --}}
                                                    <div id="{{ $mig_us->id }}" class="popup-container">
                                                        <div class="popup-content">
                                                            <a href="#" class="close">&times;</a>
                                                            <form
                                                                method="post" class="why_migrate_update_form" enctype="multipart/form-data"
                                                                data-id="cid">
                                                                <input type="hidden" id="cid"
                                                                    class="cid" value="{{ $mig_us->id }}"
                                                                    name="cid">
                                                                <input type="hidden" id="old_pic"
                                                                    class="old_pic" value="{{ $mig_us->pic }}"
                                                                    name="old_pic">
                                                                @csrf

                                                                <div class="card p-2">
                                                                    <h3>UPDATE WHY MIGRATE TO US TITLE</h3>
                                                                    <div class="row">
                                                                        <div class="col-lg-8">
                                                                            <label for="" class="text-dark">
                                                                                Title
                                                                            </label>
                                                                            <input type="text" name="title"
                                                                                class="form-control"
                                                                                value="{{ $mig_us->title }}">
                                                                        </div>
                                                                        <div class="col-lg-8">
                                                                            <label for="" class="text-dark">
                                                                                Select
                                                                                Image </label>
                                                                            <input type="file" name="pic"
                                                                                class="form-control">
                                                                            <img src="{{ asset('web/images/home/' . $mig_us->pic) }}"
                                                                                alt="Proudct-pic" class="whymigrate_img" width="100"
                                                                                height="100">
                                                                        </div>
                                                                        <div class="col-lg-1">
                                                                            <button
                                                                                class="btn btn-primary mt-3 why_migrate_update_btn" data-id="{{ $mig_us->id }}">Update</button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                    {{-- End popup --}}
                                                </div>
                                                <div class="card-body">
                                                    <img src="{{ asset('web/images/home/' . $mig_us->pic) }}" class="whymigrate_img" alt="Proudct-pic" width="150" height="150">
                                                    <h3>{{ $mig_us->title }}</h3>
                                                    <div class="showmigratelist-{{$mig_us->id }}" id="showmigratelist">
                                                    @foreach ($mig_us->migrateuslist as $item)
                                                    <div class="migratelist">
                                                        <p>
                                                            {{ $item->list }}
                                                        </p>
                                                            <button class="btn btn-danger deletemigratelistbtn" data-id="{{ $item->id }}">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        <a href="#{{ $item->list }}"><button
                                                                class="btn btn-primary"><i
                                                                    class="fas fa-edit"></i></button></a>
                                                        {{-- POPUP LIST --}}
                                                        <div id="{{ $item->list }}" class="popup-container">
                                                            <div class="popup-content">
                                                                <a href="#" class="close">&times;</a>
                                                                <form
                                                                    method="post" class="why_migratelist_update_form" enctype="multipart/form-data"
                                                                    id="post-form" data-id="cid">
                                                                    <input type="hidden" id="cid"
                                                                        class="cid" value="{{ $item->id }}"
                                                                        name="cid">
                                                                    <input type="hidden" id="title_id"
                                                                        class="title_id"
                                                                        value="{{ $item->title_id }}"
                                                                        name="title_id">
                                                                    @csrf

                                                                    <div class="card p-2">
                                                                        <h3>UPDATE WHY MIGRATE TO US LIST</h3>
                                                                        <div class="row">
                                                                            <div class="col-lg-8">
                                                                                <label for=""
                                                                                    class="text-dark">
                                                                                    list
                                                                                </label>
                                                                                <input type="text" name="list"
                                                                                    class="form-control migratelisttitle"
                                                                                    value="{{ $item->list }}"
                                                                                    required>
                                                                            </div>
                                                                            <div class="col-lg-1">
                                                                                <button class="btn btn-primary mt-3 update_migratelist_btn" data-id="{{ $item->list }}">Update</button>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </form>

                                                            </div>
                                                        </div>
                                                    </div>
                                                    {{-- End popup LIST --}}
                                                    @endforeach
                                                </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- MAKE MONEY --}}
                    <div class="card shadow">
                        <div class="card-header" id="headingMoney">
                            <h5 class="mb-0">
                                <button class="btn btn-link collapsed" type="button" data-toggle="collapse"
                                    data-target="#collapseMoney" aria-expanded="false"
                                    aria-controls="collapseMoney">
                                    MAKE MONEY
                                </button>
                            </h5>   
                        </div>
                        <div id="collapseMoney" class="collapse" aria-labelledby="headingMoney"
                            data-parent="#accordionExample">
                            <div class="card-body">
                                <form action="" method="post">
                                    @csrf
                                    <div class="card p-2">
                                        <label for="" class="text-dark"> Title </label>
                                        <input type="text" name="title" class="form-control money_title"
                                            value="{{ $single->money_title ?? '' }}">
                                        <label for="" class="text-dark"> <b>Sub Title</b> </label>
                                        <input type="text" name="desc" class="form-control money_subtitle"
                                            value="{{ $single->money_desc ?? '' }}">
                                        <button class="btn btn-primary mt-3 money_title_btn">Update</button>
                                    </div>
                                </form>

                                <div class="row">
                                    <div class="col-lg-6">
                                        <form  method="post" data-id="cid">
                                            <input type="hidden" id="cid" class="cid" value="0" name="cid">
                                            @csrf

                                            <div class="card p-2">
                                                <h3>ADD MAKE MONEY TITLE</h3>
                                                <div class="row">
                                                    <div class="col-lg-8">
                                                        <label for="" class="text-dark"> Title </label>
                                                        <input type="text" name="title" class="form-control add_money_title">
                                                    </div>
                                                    <div class="col-lg-4">

                                                        <label for="" class="text-dark"> Icon </label>
                                                        <input type="text" name="icon" class="form-control add_money_icon">
                                                        <a href="https://fontawesome.com/icons" target="_blank">View
                                                            Icon
                                                            List</a><br>
                                                    </div>
                                                    <div class="col-lg-1">
                                                        <button class="btn btn-primary mt-3 money_add_btn">ADD</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="col-lg-6">
                                        <h3>ADD MAKE MONEY CARD</h3>
                                        <form id="money_submitlist_form" method="post"
                                            data-id="cid">
                                            <input type="hidden" id="cid" class="cid" value="0"
                                                name="cid">
                                            @csrf
                                            <label for="" class="text-dark"> Select Card </label>
                                            <select name="card_id" class="form-control" id="money_dropdown">
                                                @foreach ($money as $item)
                                                    <option value="{{ $item->id ?? '' }}">{{ $item->title ?? '' }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <input type="text" name="list" class="form-control money_list"
                                                placeholder="list item...">
                                            <button class="btn btn-primary mt-3 money_list_add_btn" id="{{$item->id}}" data-id="{{$item->id}}">ADD</button>
                                        </form>
                                    </div>
                                </div>
                                <div id="money_append" class="row">
                                    @foreach ($money as $mon)
                                        <div class="col-lg-3">
                                            <div class="card shadow moneylistdata" data-id="{{ $mon->id }}">
                                                <div class="card-header">
                                                    <button class="btn btn-danger money_delete_btn" data-id="{{$mon->id}}">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                    <a href="#{{ $mon->id }}">
                                                        <button class="btn btn-primary">
                                                            <i class="fas fa-edit"></i>
                                                        </button>
                                                    </a>
                                                    {{-- POPUP --}}
                                                    <div id="{{ $mon->id }}" class="popup-container">
                                                        <div class="popup-content">
                                                            <a href="#" class="close">&times;</a>
                                                            <form method="post" data-id="cid">
                                                                <input type="hidden" id="cid" class="cid" value="{{ $mon->id }}" name="cid">
                                                                @csrf
                                                                <div class="card p-2">
                                                                    <h3>UPDATE MAKE MONEY TITLE</h3>
                                                                    <div class="row">
                                                                        <div class="col-lg-8">
                                                                            <label for="" class="text-dark ">
                                                                                Title
                                                                            </label>
                                                                            <input type="text" name="title"
                                                                                class="form-control update_money_title"
                                                                                value="{{ $mon->title }}">
                                                                        </div>
                                                                        <div class="col-lg-4">
                                                                            <label for="" class="text-dark">
                                                                                Icon
                                                                            </label>
                                                                            <input type="text" name="icon"
                                                                                class="form-control update_money_icon"
                                                                                value="{{ $mon->icon }}">
                                                                        </div>
                                                                        <div class="col-lg-1">
                                                                            <button class="btn btn-primary mt-3 money_update_btn" data-id="{{ $mon->id }}">ADD</button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                    {{-- End popup --}}
                                                </div>
                                                <div class="card-body">
                                                    <h4 class="text-center"><?php echo $mon->icon; ?></h4>
                                                    <h3>{{ $mon->title }}</h3>
                                                    <div class="showmoneylist-{{$mon->id }}" id="showmoneylist">
                                                    @foreach ($mon->moneylist as $item)
                                                    <div class="moneylist">
                                                        <p>
                                                            {{ $item->list }}
                                                        </p>
                                                                <button class="btn btn-danger deletemoneylistbtn"  data-id="{{ $item->id }}">
                                                                    <i class="fa fa-trash"></i>
                                                                </button>
                                                        <a href="#{{ $item->list }}"><button
                                                                class="btn btn-primary"><i
                                                                    class="fas fa-edit "></i></button></a>
                                                        {{-- POPUP LIST --}}
                                                        <div id="{{ $item->list }}" class="popup-container">
                                                            <div class="popup-content">
                                                                <a href="#" class="close">&times;</a>
                                                                <form class="why_moneyist_update_form"
                                                                    method="post" enctype="multipart/form-data"
                                                                    id="post-form" data-id="cid">
                                                                    <input type="hidden" id="cid"
                                                                        class="cid" value="{{ $item->id }}"
                                                                        name="cid">
                                                                    <input type="hidden" id="title_id"
                                                                        class="title_id"
                                                                        value="{{ $item->title_id }}"
                                                                        name="title_id">
                                                                    @csrf

                                                                    <div class="card p-2">
                                                                        <h3>UPDATE MAKE MONEY LIST</h3>
                                                                        <div class="row">
                                                                            <div class="col-lg-8">
                                                                                <label for=""
                                                                                    class="text-dark">
                                                                                    list
                                                                                </label>
                                                                                <input type="text" name="list"
                                                                                    class="form-control"
                                                                                    value="{{ $item->list }}"
                                                                                    required>
                                                                            </div>
                                                                            <div class="col-lg-1">
                                                                                <button
                                                                                    class="btn btn-primary mt-3 update_moneyist_btn">Update</button>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </form>

                                                            </div>
                                                        </div>
                                                    </div>
                                                        {{-- End popup LIST --}}
                                                    @endforeach
                                                </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- SUCCESS -->
                    <div class="card shadow">
                        <div class="card-header" id="headingTen">
                            <h5 class="mb-0">
                                <button class="btn btn-link collapsed" type="button" data-toggle="collapse"
                                    data-target="#collapseTen" aria-expanded="false" aria-controls="collapseTen">
                                    SUCCESS
                                </button>
                            </h5>
                        </div>
                        <div id="collapseTen" class="collapse" aria-labelledby="headingTen" data-parent="#accordionExample">
                            <div class="card-body">
                                <form method="post">
                                    @csrf
                                    <div class="card p-2">
                                        <label for="" class="text-dark"> Title</label>
                                        <input type="text" id="success_title" name="title" class="form-control success_title" value="{{ $single->success_title }}">

                                        <label for="" class="text-dark"> <b>Sub Title</b> </label>
                                        <textarea name="desc" id="success_desc" class="form-control success_desc">{{ $single->success_desc }}</textarea>

                                        <button class="btn btn-primary mt-3 success_title_btn">Update</button>
                                    </div>
                                </form>
                                <form id="success_submit_form" method="post" enctype="multipart/form-data" data-id="cid">
                                    <input type="hidden" id="cid" class="cid" value="0"
                                        name="cid">
                                    @csrf
                                    <div class="card p-2">
                                        <h3>ADD SUCCESS CARD</h3>
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <label for="" class="text-dark"> Title </label>
                                                <input type="text" name="title" class="form-control success_title" required>
                                            </div>
                                            <div class="col-lg-5">
                                                <label for="" class="text-dark"> Description </label>
                                                <textarea name="desc" class="form-control success_desc"></textarea>
                                            </div>
                                            <div class="col-lg-5">
                                                <label for="" class="text-dark"> Select Image </label>
                                                <input type="file" name="pic" class="form-control success_pic" required>
                                            </div>
                                            <div class="col-lg-1">
                                                <button class="btn btn-primary mt-3 success_insert_btn">ADD</button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                                <div id="success_append" class="row">
                                    @foreach ($success as $item)
                                        <div class="col-lg-4">
                                            <div class="card shadow">
                                                <div class="card-header">                                                
                                                        <button data-id="{{ $item->id }}" class="btn btn-danger delete_product_btn">
                                                            <i class="fa fa-trash"></i>
                                                        </button>
                                                    <a href="#{{ $item->id }}"><button
                                                            class="btn btn-primary"><i
                                                                class="fas fa-edit"></i></button></a>
                                                    {{-- POPUP --}}
                                                    <div id="{{ $item->id }}" class="popup-container">
                                                        <div class="popup-content">
                                                            <a href="#" class="close">&times;</a>
                                                            <form class="success_update_form" method="post" enctype="multipart/form-data" id="post-form" data-id="cid">
                                                                <input type="hidden" id="cid" class="cid" value="{{ $item->id }}" name="cid">
                                                                <input type="hidden" id="old_pic" class="old_pic" value="{{ $item->pic }}" name="old_pic">
                                                                @csrf
                                                                <div class="card p-2">
                                                                    <h3>UPDATE SUCCESS</h3>
                                                                    <div class="row">
                                                                        <div class="col-lg-6">
                                                                            <label for="" class="text-dark"> Title </label>
                                                                            <input type="text" name="title" class="form-control" value="{{ $item->title }}" required>
                                                                        </div>
                                                                        <div class="col-lg-5">
                                                                            <label for="" class="text-dark"> Description </label>
                                                                            <textarea name="desc" class="form-control">{{ $item->desc }}</textarea>
                                                                        </div>
                                                                        <div class="col-lg-5">
                                                                            <label for="" class="text-dark"> Select Image </label>
                                                                            <input type="file" name="pic" class="form-control">
                                                                            <img src="{{ asset('web/images/home/' . $item->pic) }}" class="success_img" alt="Proudct-pic" width="100" height="100">
                                                                        </div>
                                                                        <div class="col-lg-1">
                                                                            <button data-id="{{ $item->id }}" class="btn btn-primary mt-3 success_update_btn">Update</button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                    {{-- End popup --}}

                                                </div>
                                                <div class="card-body">
                                                    <img src="{{ asset('web/images/home/' . $item->pic) }}" class="success_img" alt="Proudct-pic" width="150" height="150">
                                                    <h3>{{ $item->title }}</h3>
                                                    <p>{{ $item->desc }}</p>
                                                </div>

                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                            </div>
                        </div>
                    </div>
                    <!-- MIGRATION   -->
                    <div class="card shadow">
                        <div class="card-header" id="headingMigration">
                            <h5 class="mb-0">
                                <button class="btn btn-link collapsed" type="button" data-toggle="collapse"
                                    data-target="#collapseMigration" aria-expanded="false"
                                    aria-controls="collapseMigration">
                                    MIGRATION
                                </button>
                            </h5>
                        </div>
                        <div id="collapseMigration" class="collapse" aria-labelledby="headingMigration" data-parent="#accordionExample">
                            <div class="card-body">
                                <form id="migration_submit_form" method="post" enctype="multipart/form-data" data-id="cid">
                                    <input type="hidden" id="cid" class="cid" value="0" name="cid">
                                    @csrf
                                    <div class="card p-2">
                                        <h3>ADD MIGRATION CARD</h3>
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <label for="" class="text-dark"> Title </label>
                                                <input type="text" name="title" class="form-control mig_title_insert">
                                            </div>
                                            <div class="col-lg-6">
                                                <label for="" class="text-dark"> Description</label>
                                                <textarea name="desc" class="form-control mig_desc_insert"></textarea>
                                            </div>
                                            <div class="col-lg-6">
                                                <label for="" class="text-dark"> Select Image </label>
                                                <input type="file" name="pic" class="form-control mig_pic_link">
                                            </div>
                                            <div class="col-lg-6">
                                                <label for="" class="text-dark">Button Link</label>
                                                <input type="text" name="link" class="form-control mig_link_desc">
                                            </div>
                                            <div class="col-lg-2">
                                                <button class="btn btn-primary mt-3 migration_insert_btn">ADD</button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                                <div id="migration_append" class="row">
                                    @foreach ($migration as $mig)
                                        <div class="col-lg-4">
                                            <div class="card shadow">
                                                <div class="card-header">
                                                        <button data-id="{{ $mig->id }}" class="btn btn-danger delete_product_btn">
                                                            <i class="fa fa-trash"></i>
                                                        </button>
                                                    <a href="#{{ $mig->id }}">
                                                    <button class="btn btn-primary">
                                                        <i class="fas fa-edit"></i>
                                                    </button>
                                                </a>
                                                    <div id="{{ $mig->id }}" class="popup-container">
                                                        <div class="popup-content">
                                                            <a href="#" class="close">&times;</a>
                                                            <form action="{{ url('admin/homepage/add-migration-card') }}" class="migration_update_form" method="post" enctype="multipart/form-data" id="post-form" data-id="cid">
                                                                <input type="hidden" id="cid" class="cid" value="{{ $mig->id }}" name="cid">
                                                                <input type="hidden" id="old_pic" class="old_pic" value="{{ $mig->id }}" name="old_pic">
                                                                @csrf
                                                                <div class="card p-2">
                                                                    <h3>UPDATE MIGRATION</h3>
                                                                    <div class="row">
                                                                        <div class="col-lg-6">
                                                                            <label for="" class="text-dark"> Title </label>
                                                                            <input type="text" name="title" class="form-control" value="{{ $mig->title }}" required>
                                                                            <input type="hidden" id="old_pic" class="old_pic" value="{{ $mig->pic }}" name="old_pic">
                                                                        </div>
                                                                        <div class="col-lg-5">
                                                                            <label for="" class="text-dark"> Description</label>
                                                                            <textarea name="desc" class="form-control" required>{{ $mig->desc }}</textarea>
                                                                        </div>
                                                                        <div class="col-lg-6">
                                                                            <label for="" class="text-dark">Button Link</label>
                                                                            <input type="text" name="link" class="form-control" value="{{ $mig->link }}">
                                                                        </div>
                                                                        <div class="col-lg-5">
                                                                            <label for="" class="text-dark"> Select PNG Image </label>
                                                                            <input type="file" name="pic" class="form-control">
                                                                            <img src="{{ asset('web/images/home/' . $mig->pic) }}" class="migration_img" alt="Proudct-pic" width="150" height="150">
                                                                        </div>
                                                                        <div class="col-lg-1">
                                                                            <button data-id="{{ $mig->id }}" class="btn btn-primary mt-3 migration_update_btn">Update</button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                    {{-- End popup --}}
                                                </div>
                                                <div class="card-body">
                                                    <img src="{{ asset('web/images/home/' . $mig->pic) }}" class="migration_img" alt="" width="150" height="150">
                                                    <h3>{{ $mig->title }}</h3>
                                                    <p class="mig_des">{{ $mig->desc }}</p>
                                                    <p class="mig_link">{{ $mig->link }}</p>
                                                </div>

                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- ADVANTAGES -->
                    <div class="card shadow">
                        <div class="card-header" id="headingAdv">
                            <h5 class="mb-0">
                                <button class="btn btn-link collapsed" type="button" data-toggle="collapse"
                                    data-target="#collapseAdva" aria-expanded="false"
                                    aria-controls="collapseAdva">
                                    ADVANTAGES
                                </button>
                            </h5>
                        </div>
                        <div id="collapseAdva" class="collapse" aria-labelledby="headingAdv"
                            data-parent="#accordionExample">
                            <div class="card-body">
                                <form action="{{ url('admin/homepage/update-advantage-heading') }}"
                                    method="post">
                                    @csrf
                                    <div class="card p-2">
                                        <label for="" class="text-dark"> Title</label>
                                        <input type="text" name="title" class="form-control advantage_title" value="{{ $single->advantage_title }}">

                                        <label for="" class="text-dark"> <b>Sub Title</b> </label>
                                        <textarea name="desc" class="form-control advantage_desc">{{ $single->advantage_desc }}</textarea>

                                        <button class="btn btn-primary mt-3 advantage_title_btn">Update</button>
                                    </div>
                                </form>
                                <form method="post" enctype="multipart/form-data" id="advantage_submit_form" data-id="cid">
                                    <input type="hidden" id="cid" class="cid" value="0" name="cid">
                                    @csrf
                                    <div class="card p-2">
                                        <h3>ADD SUCCESS CARD</h3>
                                        <div class="row">

                                            <div class="col-lg-6">
                                                <label for="" class="text-dark"> Title </label>
                                                <input type="text" name="title" class="form-control"
                                                    required>
                                            </div>
                                            <div class="col-lg-6">
                                                <label for="" class="text-dark"> Description </label>
                                                <textarea name="desc" class="form-control"></textarea>
                                            </div>
                                            <div class="col-lg-6">
                                                <label for="" class="text-dark"> Icon </label>
                                                <input type="text" name="icon" class="form-control">
                                                <a href="https://fontawesome.com/icons" target="_blank">View Icon
                                                    List</a>
                                            </div>
                                            <div class="col-lg-1">
                                                <button class="btn btn-primary mt-3 advantage_insert_btn">ADD</button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                                <div id="advantage_append" class="row">
                                    @foreach ($advantage as $item)
                                        <div class="col-lg-4">
                                            <div class="card shadow">
                                                <div class="card-header">
                                                        <button data-id="{{ $item->id }}" class="btn btn-danger delete_product_btn">
                                                            <i class="fa fa-trash"></i>
                                                        </button>
                                                    <a href="#{{ $item->id }}">
                                                        <button class="btn btn-primary">
                                                            <i class="fas fa-edit"></i>
                                                        </button>
                                                    </a>
                                                    {{-- POPUP --}}
                                                    <div id="{{ $item->id }}" class="popup-container">
                                                        <div class="popup-content">
                                                            <a href="#" class="close">&times;</a>
                                                            <form class="advantage_update_form" method="post" enctype="multipart/form-data" id="post-form" data-id="cid">
                                                                <input type="hidden" id="cid" class="cid" value="{{ $item->id }}" name="cid">
                                                                <input type="hidden" id="old_pic" class="old_pic" value="{{ $item->pic }}" name="old_pic">
                                                                @csrf
                                                                <div class="card p-2">
                                                                    <h3>UPDATE ADVANTAGE</h3>
                                                                    <div class="row">
                                                                        <div class="col-lg-6">
                                                                            <label for="" class="text-dark"> Title </label>
                                                                            <input type="text" name="title" class="form-control" value="{{ $item->title }}" required>
                                                                        </div>
                                                                        <div class="col-lg-5">
                                                                            <label for="" class="text-dark"> Description </label>
                                                                            <textarea name="desc" class="form-control">{{ $item->desc }}</textarea>
                                                                        </div>
                                                                        <div class="col-lg-6">
                                                                            <a href="https://fontawesome.com/icons" target="_blank">View Icon List</a>
                                                                            <label for="" class="text-dark"> Icon </label>
                                                                            <input type="text" name="icon" class="form-control" value="{{ $item->icon }}">
                                                                        </div>
                                                                        <div class="col-lg-1">
                                                                            <button data-id="{{ $item->id }}" class="btn btn-primary mt-3 advantage_update_btn">Update</button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                    {{-- End popup --}}
                                                </div>
                                                <div class="card-body">
                                                    <h4 class="text-center"><?php echo $item->icon; ?></h4>
                                                    <h3> {{ $item->title }}</h3>
                                                    <p>{{ $item->desc }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                            </div>
                        </div>
                    </div>
                    <!-- VNET PROMISE -->
                    <div class="card shadow">
                        <div class="card-header" id="headingSeven">
                            <h5 class="mb-0">
                                <button class="btn btn-link collapsed" type="button" data-toggle="collapse"
                                    data-target="#collapseSeven" aria-expanded="false"
                                    aria-controls="collapseSeven">
                                    VNET PROMISE
                                </button>
                            </h5>
                        </div>
                        <div id="collapseSeven" class="collapse" aria-labelledby="headingSeven"
                            data-parent="#accordionExample">
                            <div class="card-body">
                                <!-- REF# <img src="{{ asset('admin/images/vps5.png') }}" class="responsive mb-3" width="300px"> -->
                                <form method="post">
                                    @csrf
                                    <div class="card p-2">
                                        <label for="" class="text-dark"> Title </label>
                                        <input type="text" name="title" class="form-control promise_title" value="{{ $single->extra_promise_title }}">

                                        <label for="" class="text-dark"> <b>Sub Title</b> </label>
                                        <textarea name="desc" class="form-control promise_desc">{{ $single->extra_promise_desc }}</textarea>

                                        <button class="btn btn-primary mt-3 promise_title_btn">Update</button>
                                    </div>
                                </form>
                                <form method="post" id="promise_submit_form" enctype="multipart/form-data" data-id="cid">
                                    <input type="hidden" id="cid" class="cid" value="0" name="cid">
                                    @csrf
                                    <div class="card p-2">
                                        <h3>ADD VNET PROMISE CARD</h3>
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <label for="" class="text-dark"> Title </label>
                                                <input type="text" name="title" class="form-control promise_title_insert" required>
                                            </div>
                                            <div class="col-lg-5">
                                                <label for="" class="text-dark"> Select PNG Image </label>
                                                <input type="file" name="pic" class="form-control promise_pic_insert" required>
                                            </div>
                                            <div class="col-lg-1">
                                                <button class="btn btn-primary mt-3 promise_insert_btn">ADD</button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                                <div id="promise_append" class="row">
                                    @foreach ($promises as $promise)
                                        <div class="col-lg-4">
                                            <div class="card shadow">
                                                <div class="card-header">
                                                        <button data-id="{{ $promise->id }}" class="btn btn-danger delete_product_btn">
                                                            <i class="fa fa-trash"></i>
                                                        </button>
                                                    <a href="#{{ $promise->id }}">
                                                        <button class="btn btn-primary">
                                                            <i class="fas fa-edit"></i>
                                                        </button>
                                                    </a>
                                                    {{-- POPUP --}}
                                                    <div id="{{ $promise->id }}" class="popup-container">
                                                        <div class="popup-content">
                                                            <a href="#" class="close">&times;</a>
                                                            <form class="promise_update_form" method="post" enctype="multipart/form-data" id="post-form" data-id="cid">
                                                                <input type="hidden" id="cid" class="cid" value="{{ $promise->id }}" name="cid">
                                                                <input type="hidden" id="old_pic" class="old_pic" value="{{ $promise->pic }}" name="old_pic">
                                                                @csrf
                                                                <div class="card p-2">
                                                                    <h3>UPDATE VNET PROMISE CARD</h3>
                                                                    <div class="row">
                                                                        <div class="col-lg-6">
                                                                            <label for="" class="text-dark"> Title </label>
                                                                            <input type="text" name="title" class="form-control" value="{{ $promise->title }}" required>
                                                                        </div>
                                                                        <div class="col-lg-5">
                                                                            <label for="" class="text-dark"> Select PNG Image </label>
                                                                            <input type="file" name="pic" class="form-control" value="{{ $promise->pic }}">
                                                                            <img src="{{ asset('web/images/home/' . $promise->pic) }}" class="promise_img" alt="Proudct-pic" width="150" height="150">
                                                                        </div>
                                                                        <div class="col-lg-5">
                                                                            <button data-id="{{ $promise->id }}" class="btn btn-primary mt-3 promise_update_btn">Update</button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                    {{-- End popup --}}
                                                </div>
                                                <div class="card-body">
                                                    <img src="{{ asset('web/images/home/' . $promise->pic) }}" class="promise_img" alt="Proudct-pic" width="150" height="150">
                                                    <h3>{{ $promise->title }}</h3>
                                                    {{-- <p>{{ $promise->desc }}</p> --}}
                                                </div>

                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- WHAT OUR CLIENTS SAY ABOUT US -->
                    <div class="card shadow">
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
                                <form  method="post">
                                    @csrf
                                    <div class="card p-2">
                                        <label for="" class="text-dark"> Title</label>
                                        <input type="text" name="title" class="form-control client_title" value="{{ $single->testimonial_title }}">

                                        <label for="" class="text-dark"> <b>Sub Title</b> </label>
                                        <textarea name="desc" class="form-control client_desc">{{ $single->testimonial_desc }}</textarea>

                                        <button class="btn btn-primary mt-3 client_title_btn">Update</button>
                                    </div>
                                </form>
                                <form method="post" id="client_submit_form" enctype="multipart/form-data" data-id="cid">
                                    <input type="hidden" id="cid" class="cid" value="0"
                                        name="cid">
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
                                                    {{-- POPUP --}}
                                                    <div id="{{ $testimonial->id }}" class="popup-container">
                                                        <div class="popup-content">
                                                            <a href="#" class="close">&times;</a>
                                                            <form action="{{ url('admin/homepage/add-testimonial-card') }}" class="client_update_form" method="post" enctype="multipart/form-data" id="post-form" data-id="cid">
                                                                <input type="hidden" id="cid" class="cid" value="{{ $testimonial->id }}" name="cid">
                                                                <input type="hidden" id="old_pic" class="old_pic" value="{{ $testimonial->pic }}" name="old_pic">
                                                                @csrf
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
                                                                            <img src="{{ asset('web/images/home/' . $testimonial->pic) }}" class="client_img" alt="Proudct-pic" width="100" height="100">
                                                                        </div>
                                                                        <div class="col-lg-1">
                                                                            <button data-id="{{ $testimonial->id }}" class="btn btn-primary mt-3 client_update_btn">Update</button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                    {{-- End popup --}}

                                                </div>
                                                <div class="card-body">
                                                    <img src="{{ asset('web/images/home/' . $testimonial->pic) }}" class="client_img" alt="Proudct-pic" width="150" height="150">
                                                    <h3>{{ $testimonial->title }}</h3>
                                                    <p>{{ $testimonial->desc }}</p>
                                                </div>

                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                            </div>
                        </div>
                    </div>
                    <!-- GENERAL FAQ -->
                    <div class="card shadow">
                        <div class="card-header" id="headingGfaq">
                            <h5 class="mb-0">
                                <button class="btn btn-link collapsed" type="button" data-toggle="collapse"
                                    data-target="#collapseGfaq" aria-expanded="false"
                                    aria-controls="collapseGfaq">
                                    GENERAL FAQ
                                </button>
                            </h5>
                        </div>
                        <div id="collapseGfaq" class="collapse" aria-labelledby="headingGfaq"
                            data-parent="#accordionExample">
                            <div class="card-body">
                                <form method="post" id="genral_faq_form" enctype="multipart/form-data">
                                    @csrf
                                    <div class="card p-2">
                                        <label for="" class="text-dark"> Title </label>
                                        <input type="text" name="title" class="form-control" value="{{ $single->general_faq_title }}">

                                        <label for="" class="text-dark"> Upload Image </label>
                                        <input type="file" name="pic" class="form-control">

                                        <img src="{{ asset('web/images/home/' . $single->general_faq_img) }}" alt="" width="100" height="100">

                                        <button class="btn btn-primary mt-3 genral_faq_title">Update</button>
                                    </div>
                                </form>
                                <form method="post" data-id="cid">
                                    <input type="hidden" id="cid" class="cid" value="0" name="cid">
                                    @csrf
                                    <div class="card p-2">
                                        <h3>ADD GENERAL FAQ CARD</h3>
                                        <div class="row">

                                            <div class="col-lg-6">
                                                <label for="" class="text-dark"> Question </label>
                                                <input type="text" name="title" class="form-control genral_question" required>
                                            </div>

                                            <div class="col-lg-6">
                                                <label for="" class="text-dark"> Answer </label>
                                                <textarea name="desc" class="form-control genral_answer" required></textarea>
                                            </div>
                                            <div class="col-lg-2">
                                                <button class="btn btn-primary mt-3 genral_faq_insert_btn">ADD</button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                                <div id="genral_faq_append" class="row">
                                    @foreach ($general_faq as $item)
                                        <div class="col-lg-3">
                                            <div class="card shadow">
                                                <div class="card-header">
                                                        <button data-id="{{ $item->id }}" class="btn btn-danger deletebtn">
                                                            <i class="fa fa-trash"></i>
                                                        </button>
                                                        <a href="#{{ $item->id }}">
                                                            <button class="btn btn-primary">
                                                                <i class="fas fa-edit"></i>
                                                            </button>
                                                        </a>
                                                    {{-- POPUP --}}
                                                    <div id="{{ $item->id }}" class="popup-container">
                                                        <div class="popup-content">
                                                            <a href="#" class="close">&times;</a>
                                                                <form id="post-form" data-id="cid" method="post" enctype="multipart/form-data">
                                                                <input type="hidden" id="cid" class="cid" value="{{ $item->id }}" name="cid">
                                                                @csrf
                                                                <div class="card p-2">
                                                                    <h3>UPDATE GENERAL FAQ</h3>
                                                                    <div class="row">
                                                                        <div class="col-lg-6">
                                                                            <label for="" class="text-dark"> Question </label>
                                                                            <input type="text" name="title" class="form-control genral_faq_title_update" value="{{ $item->title }}" required>
                                                                        </div>
                                                                        <div class="col-lg-6">
                                                                            <label for="" class="text-dark"> Answer </label>
                                                                            <textarea name="desc" class="form-control genral_faq_description_update" required>{{ $item->desc }}</textarea>
                                                                        </div>
                                                                        <div class="col-lg-2">
                                                                            <button  class="btn btn-primary mt-3 genral_faq_update_btn" data-id="{{ $item->id }}" >Update</button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                    {{-- End popup --}}

                                                </div>
                                                <div class="card-body">
                                                    <h3>{{ $item->title }}</h3>
                                                    <p>{{ $item->desc }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- REGUARD FAQ -->
                    <div class="card shadow">
                        <div class="card-header" id="headingRfaq">
                            <h5 class="mb-0">
                                <button class="btn btn-link collapsed" type="button" data-toggle="collapse"
                                    data-target="#collapseRgfaq" aria-expanded="false"
                                    aria-controls="collapseRgfaq">
                                    REGUARD VNET FAQ
                                </button>
                            </h5>
                        </div>
                        <div id="collapseRgfaq" class="collapse" aria-labelledby="headingRfaq"
                            data-parent="#accordionExample">
                            <div class="card-body">
                                <form id="regaurd_faq_form" method="post" enctype="multipart/form-data">
                                    @csrf
                                    <div class="card p-2">
                                        <label for="" class="text-dark"> Title </label>
                                        <input type="text" name="title" class="form-control" value="{{ $single->reguard_faq_title }}">

                                        <label for="" class="text-dark"> Upload Image </label>
                                        <input type="file" name="pic" class="form-control">

                                        <img src="{{ asset('web/images/home/' . $single->reguard_faq_img) }}" alt="Proudct-pic" width="100" height="100">

                                        <button class="btn btn-primary mt-3 regaurd_faq_title">Update</button>
                                    </div>
                                </form>
                                <form method="post" data-id="cid">
                                    <input type="hidden" id="cid" class="cid" value="0" name="cid">
                                    @csrf
                                    <div class="card p-2">
                                        <h3>ADD REGUARD VNET FAQ CARD</h3>

                                        <div class="row">

                                            <div class="col-lg-6">
                                                <label for="" class="text-dark"> Question </label>
                                                <input type="text" name="title" class="form-control regaurd_question" required>
                                            </div>

                                            <div class="col-lg-6">
                                                <label for="" class="text-dark"> Answer </label>
                                                <textarea name="desc" class="form-control regaurd_answer " required></textarea>
                                            </div>
                                            <div class="col-lg-2">
                                                <button class="btn btn-primary mt-3 regaurd_faq_insert_btn">ADD</button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                                <div id="reguard_faq_append" class="row">
                                    @foreach ($reguard_faq as $item)
                                        <div class="col-lg-3">
                                            <div class="card shadow">
                                                <div class="card-header">
                                                        <button data-id="{{ $item->id }}" class="btn btn-danger deletebtn">
                                                            <i class="fa fa-trash"></i>
                                                        </button>
                                                    <a href="#{{ $item->id }}"><button
                                                            class="btn btn-primary"><i
                                                                class="fas fa-edit"></i></button></a>
                                                    {{-- POPUP --}}
                                                    <div id="{{ $item->id }}" class="popup-container">
                                                        <div class="popup-content">
                                                            <a href="#" class="close">&times;</a>
                                                            <form  method="post" enctype="multipart/form-data" id="post-form" data-id="cid">
                                                                <input type="hidden" id="cid" class="cid" value="{{ $item->id }}" name="cid">
                                                                @csrf
                                                                <div class="card p-2">
                                                                    <h3>UPDATE REGUARD VNET FAQ</h3>
                                                                    <div class="row">
                                                                        <div class="col-lg-6">
                                                                            <label for="" class="text-dark "> Question </label>
                                                                            <input type="text" name="title" class="form-control regaurd_faq_title_update" value="{{ $item->title }}" required>
                                                                        </div>
                                                                        <div class="col-lg-6">
                                                                            <label for="" class="text-dark">Answer </label>
                                                                            <textarea name="desc" class="form-control regaurd_faq_description_update" required>{{ $item->desc }}</textarea>
                                                                        </div>
                                                                        <div class="col-lg-2">
                                                                            <button data-id="{{ $item->id }}" class="btn btn-primary mt-3 regaurd_faq_update_btn">Update</button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                    {{-- End popup --}}

                                                </div>
                                                <div class="card-body">
                                                    <h3>{{ $item->title }}</h3>
                                                    <p>{{ $item->desc }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- SUPPORT FAQ -->
                    <div class="card shadow">
                        <div class="card-header" id="headingSfaq">
                            <h5 class="mb-0">
                                <button class="btn btn-link collapsed" type="button" data-toggle="collapse"
                                    data-target="#collapseSpfaq" aria-expanded="false"
                                    aria-controls="collapseSpfaq">
                                    SUPPORT FAQ
                                </button>
                            </h5>
                        </div>
                        <div id="collapseSpfaq" class="collapse" aria-labelledby="headingSfaq"
                            data-parent="#accordionExample">
                            <div class="card-body">
                                <form id="support_faq_form" action="{{ url('admin/homepage/update-supportfaq-heading') }}" method="post" enctype="multipart/form-data">
                                    @csrf
                                    <div class="card p-2">
                                        <label for="" class="text-dark"> Title </label>
                                        <input type="text" name="title" class="form-control" value="{{ $single->support_faq_title }}">

                                        <label for="" class="text-dark"> Upload Image </label>
                                        <input type="file" name="pic" class="form-control">

                                        <img src="{{ asset('web/images/home/' . $single->support_faq_img) }}" alt="Proudct-pic" width="100" height="100">

                                        <button class="btn btn-primary mt-3 support_faq_title">Update</button>
                                    </div>
                                </form>
                                <form action="{{ url('admin/homepage/add-supportfaq-card') }}" method="post"
                                    data-id="cid">
                                    <input type="hidden" id="cid" class="cid" value="0"
                                        name="cid">
                                    @csrf
                                    <div class="card p-2">
                                        <h3>ADD SUPPORT FAQ CARD</h3>

                                        <div class="row">

                                            <div class="col-lg-6">
                                                <label for="" class="text-dark"> Question </label>
                                                <input type="text" name="title" class="form-control support_question" required>
                                            </div>

                                            <div class="col-lg-6">
                                                <label for="" class="text-dark"> Answer </label>
                                                <textarea name="desc" class="form-control support_answer" required></textarea>
                                            </div>
                                            <div class="col-lg-2">
                                                <button class="btn btn-primary mt-3 support_faq_insert_btn">ADD</button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                                <div id="support_faq_append" class="row">
                                    @foreach ($support_faq as $item)
                                        <div class="col-lg-3">
                                            <div class="card shadow">
                                                <div class="card-header">
                                                        <button data-id="{{ $item->id }}" class="btn btn-danger deletebtn">
                                                            <i class="fa fa-trash"></i>
                                                        </button>
                                                        <a href="#{{ $item->id }}">
                                                            <button class="btn btn-primary">
                                                                <i class="fas fa-edit"></i>
                                                            </button>
                                                        </a>
                                                    {{-- POPUP --}}
                                                    <div id="{{ $item->id }}" class="popup-container">
                                                        <div class="popup-content">
                                                            <a href="#" class="close">&times;</a>
                                                            <form method="post" enctype="multipart/form-data" id="post-form" data-id="cid">
                                                                <input type="hidden" id="cid" class="cid" value="{{ $item->id }}" name="cid">
                                                                @csrf
                                                                <div class="card p-2">
                                                                    <h3>UPDATE SUPPORT FAQ</h3>

                                                                    <div class="row">

                                                                        <div class="col-lg-6">
                                                                            <label for="" class="text-dark"> Question </label>
                                                                            <input type="text" name="title" class="form-control support_faq_title_update" value="{{ $item->title }}" required>
                                                                        </div>

                                                                        <div class="col-lg-6">
                                                                            <label for="" class="text-dark"> Answer </label>
                                                                            <textarea name="desc" class="form-control support_faq_description_update" required>{{ $item->desc }}</textarea>
                                                                        </div>
                                                                        <div class="col-lg-2">
                                                                            <button class="btn btn-primary mt-3 support_faq_update_btn" data-id="{{ $item->id }}">Update</button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                    {{-- End popup --}}

                                                </div>
                                                <div class="card-body">
                                                    <h3>{{ $item->title }}</h3>
                                                    <p>{{ $item->desc }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- BACKUP -->
                    {{-- <div class="card shadow">
                        <div class="card-header" id="headingThree">
                            <h5 class="mb-0">
                                <button class="btn btn-link collapsed" type="button" data-toggle="collapse"
                                    data-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                    BACKUP SECTION
                                </button>
                            </h5>
                        </div>
                        <div id="collapseThree" class="collapse" aria-labelledby="headingThree"
                            data-parent="#accordionExample">
                            <div class="card-body">
                               REF# <img src="{{ asset('admin/images/vps3.png') }}" class="responsive mb-3" width="300px">
                                <form action="{{ url('admin/homepage/update-backup-heading') }}" method="post">
                                    @csrf
                                    <div class="card p-2">
                                        <label for="" class="text-dark"> <b> Title</b>
                                        </label>
                                        <input type="text" name="title" class="form-control"
                                            value="{{ $single->backup_title }}">

                                        <label for="" class="text-dark"> <b>Sub Title</b> </label>
                                        <textarea name="desc" class="form-control">{{ $single->backup_desc }}</textarea>

                                        <button class="btn btn-primary mt-3">Update</button>
                                    </div>
                                </form>
                                <form action="{{ url('admin/homepage/add-backup') }}" method="post" data-id="cid">
                                    <input type="hidden" id="cid" class="cid" value="0" name="cid">
                                    @csrf
                                    <div class="card p-2">
                                        <h3>Add CARD</h3>
                                        <a href="https://fontawesome.com/icons" target="_blank">View Icon List</a>

                                        <div class="row">

                                            <div class="col-lg-3">
                                                <label for="" class="text-dark"> Title </label>
                                                <input type="text" name="title" class="form-control" required>
                                            </div>

                                            <div class="col-lg-6">
                                                <label for="" class="text-dark"> Desc </label>
                                                <textarea name="desc" class="form-control"></textarea>
                                            </div>
                                            <div class="col-lg-6">
                                                <label for="" class="text-dark"> Icon </label>
                                                <input type="text" name="icon" class="form-control">
                                                <a href="https://fontawesome.com/icons" target="_blank">View Icon List</a>
                                            </div>
                                            <div class="col-lg-1">
                                                <button class="btn btn-primary mt-3">ADD</button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                                <div class="row">
                                    @foreach ($features as $feature)
                                        <div class="col-lg-4">
                                            <div class="card shadow">
                                                <div class="card-header">
                                                    <a href="{{ url('admin/homepage/delete-image-feature/' . $feature->id) }}"><button
                                                            class="btn btn-danger"><i class="fa fa-trash"></i></button></a>
                                                    <a href="#{{ $feature->id }}"><button class="btn btn-primary"><i
                                                                class="fas fa-edit"></i></button></a>
                                                    POPUP
                                                    <div id="{{ $feature->id }}" class="popup-container">
                                                        <div class="popup-content">
                                                            <a href="#" class="close">&times;</a>
                                                            <form action="{{ url('admin/homepage/add-backup') }}"
                                                                method="post" enctype="multipart/form-data" id="post-form"
                                                                data-id="cid">
                                                                <input type="hidden" id="cid" class="cid"
                                                                    value="{{ $feature->id }}" name="cid">
                                                                @csrf
                                                                <div class="row">

                                                                    <div class="col-lg-3">
                                                                        <label for="" class="text-dark"> Title </label>
                                                                        <input type="text" name="title"
                                                                            class="form-control" value="{{ $feature->title }}"
                                                                            required>
                                                                    </div>

                                                                    <div class="col-lg-6">
                                                                        <label for="" class="text-dark"> Desc </label>
                                                                        <textarea name="desc" class="form-control">{{ $feature->desc }}</textarea>
                                                                    </div>
                                                                    <div class="col-lg-6">
                                                                        <label for="" class="text-dark"> Icon </label>
                                                                        <input type="text" name="icon"
                                                                            class="form-control" value="{{ $feature->icon }}">
                                                                        <a href="https://fontawesome.com/icons"
                                                                            target="_blank">View Icon List</a>
                                                                    </div>
                                                                    <a href="https://fontawesome.com/icons" target="_blank"
                                                                        class="d-block">View Icon List</a>
                                                                    <div class="col-lg-1">
                                                                        <button class="btn btn-primary mt-3">Update</button>
                                                                    </div>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                    End popup

                                                </div>
                                                <div class="card-body">
                                                    <h4 class="text-center"><?php echo $item->icon; ?></h4>
                                                    <h3>{{ $feature->title }}</h3>
                                                    <p>{{ $feature->desc }}</p>
                                                </div>

                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div> --}}
                    <!-- GLOBAL RATING -->
                    {{-- <div class="card shadow">
                        <div class="card-header" id="headingEleven">
                            <h5 class="mb-0">
                                <button class="btn btn-link collapsed" type="button" data-toggle="collapse"
                                    data-target="#collapseEleven" aria-expanded="false" aria-controls="collapseEleven">
                                    VNET'S GLOBAL RATING SECTION
                                </button>
                            </h5>
                        </div>
                        <div id="collapseEleven" class="collapse" aria-labelledby="headingEleven"
                            data-parent="#accordionExample">
                            <div class="card-body">

                                <form action="{{ url('admin/homepage/add-global-card') }}" method="post"
                                    enctype="multipart/form-data" data-id="cid">
                                    <input type="hidden" id="cid" class="cid" value="0" name="cid">
                                    @csrf
                                    <div class="card p-2">
                                        <h3>Add CARD</h3>
                                        <div class="row">

                                            <div class="col-lg-6">
                                                <label for="" class="text-dark"> Rating Value out of 5 </label>
                                                <input type="number" name="title" class="form-control" required
                                                    min="1">
                                            </div>

                                            <div class="col-lg-5">
                                                <label for="" class="text-dark"> Select Logo Image </label>
                                                <input type="file" name="pic" class="form-control" required>
                                            </div>
                                            <div class="col-lg-1">
                                                <button class="btn btn-primary mt-3">ADD</button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                                <div class="row">
                                    @foreach ($globals as $global)
                                        <div class="col-lg-4">
                                            <div class="card shadow">
                                                <div class="card-header">
                                                    <a href="{{ url('admin/homepage/delete-image-feature/' . $global->id) }}"><button
                                                            class="btn btn-danger"><i class="fa fa-trash"></i></button></a>
                                                    <a href="#{{ $global->id }}"><button class="btn btn-primary"><i
                                                                class="fas fa-edit"></i></button></a>
                                                    POPUP
                                                    <div id="{{ $global->id }}" class="popup-container">
                                                        <div class="popup-content">
                                                            <a href="#" class="close">&times;</a>
                                                            <form action="{{ url('admin/homepage/add-global-card') }}"
                                                                method="post" enctype="multipart/form-data" id="post-form"
                                                                data-id="cid">
                                                                <input type="hidden" id="cid" class="cid"
                                                                    value="{{ $global->id }}" name="cid">
                                                                <input type="hidden" id="old_pic" class="old_pic"
                                                                    value="{{ $global->pic }}" name="old_pic">
                                                                @csrf
                                                                <div class="card p-2">
                                                                    <h3>Add CARD</h3>
                                                                    <div class="row">

                                                                        <div class="col-lg-6">
                                                                            <label for="" class="text-dark"> Rating
                                                                                Value
                                                                                out of 5 </label>
                                                                            <input type="number" name="title"
                                                                                class="form-control"
                                                                                value="RATING - {{ $global->title }}" required
                                                                                min="1">
                                                                        </div>

                                                                        <div class="col-lg-5">
                                                                            <label for="" class="text-dark"> Select Logo
                                                                                Image </label>
                                                                            <input type="file" name="pic"
                                                                                class="form-control">
                                                                            <img src="{{ asset('web/images/home/' . $global->pic) }}"
                                                                                alt="global-pic" width="100"
                                                                                height="100">
                                                                        </div>
                                                                        <div class="col-lg-5">
                                                                            <button class="btn btn-primary mt-3">ADD</button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                    End popup

                                                </div>
                                                <div class="card-body">
                                                    <img src="{{ asset('web/images/home/' . $global->pic) }}" alt="global-pic"
                                                        width="150" height="150">
                                                    <h3>RATING - {{ $global->title }}</h3>

                                                </div>

                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                            </div>
                        </div>
                    </div> --}}
                </div>
            </div>
        </div>
    </section>
</div>
{{-- @endsection
 --}}
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script>
    // CKEDITOR.replace('editor');
    $(document).ready(function() {
        $('.editor').each(function(index, element) {
            ClassicEditor
                .create(element)
                .then(editor => {
                    // Add a mousedown event listener to the editor element
                    editor.ui.view.editable.element.addEventListener('mousedown', function() {
                        // Set focus when left-clicked
                        editor.focus();
                    });
                })
                .catch(error => {
                    console.error(error);
                });
        });
        // For Slider data drag and drop
        $(function() {
            $("#sortsliderdata").sortable({
                connectWith: ".sliderdata",
                helper: "clone",
                zIndex: 999990,
                stop: function() {
                    var selectedData = new Array();
                    $('.sliderdata').each(function() {
                        selectedData.push($(this).attr("id"));
                    });
                    updateOrder(selectedData);
                    console.log(selectedData);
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
                        location.reload();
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

        // For Offer data drag and drop
        $(function() {
            $("#sortoffer").sortable({
                connectWith: ".offerdata",
                helper: "clone",
                zIndex: 999990,
                stop: function() {
                    var selectedData = new Array();
                    $('.offerdata').each(function() {
                        selectedData.push($(this).attr("id"));
                    });
                    updateOrder(selectedData);
                }
            }).disableSelection();

            function updateOrder(data) {
                $.ajax({
                    url: "{{ route('sections.store-homesecdata-order') }}",
                    type: 'post',
                    data: {
                        "_token": "{{ csrf_token() }}",
                        data_position: data
                    },
                    success: function() {
                        location.reload();
                    }
                })
            }
            var $tab_items = $(".offerdata").droppable({
                accept: ".offerdata",
                hoverClass: "ui-state-hover",
                drop: function(event, ui) {
                    return false;
                }
            });
        });

        // For Why Choose VNET data drag and drop
        $(function() {
            $("#sortwhyus").sortable({
                connectWith: ".whyusdata",
                helper: "clone",
                zIndex: 999990,
                stop: function() {
                    var selectedData = new Array();
                    $('.whyusdata').each(function() {
                        selectedData.push($(this).attr("id"));
                    });
                    updateOrder(selectedData);
                }
            }).disableSelection();

            function updateOrder(data) {
                $.ajax({
                    url: "{{ route('sections.store-homesecdata-order') }}",
                    type: 'post',
                    data: {
                        "_token": "{{ csrf_token() }}",
                        data_position: data
                    },
                    success: function() {
                        location.reload();
                    }
                })
            }
            var $tab_items = $(".whyusdata").droppable({
                accept: ".whyusdata",
                hoverClass: "ui-state-hover",
                drop: function(event, ui) {
                    return false;
                }
            });
        });

        // For Cpanels data drag and drop
        $(function() {
            $("#sortcpanel").sortable({
                connectWith: ".cpaneldata",
                helper: "clone",
                zIndex: 999990,
                stop: function() {
                    var selectedData = new Array();
                    $('.cpaneldata').each(function() {
                        selectedData.push($(this).attr("id"));
                    });
                    updateOrder(selectedData);
                }
            }).disableSelection();

            function updateOrder(data) {
                $.ajax({
                    url: "{{ route('sections.store-homesecdata-order') }}",
                    type: 'post',
                    data: {
                        "_token": "{{ csrf_token() }}",
                        data_position: data
                    },
                    success: function() {
                        location.reload();
                    }
                })
            }
            var $tab_items = $(".cpaneldata").droppable({
                accept: ".cpaneldata",
                hoverClass: "ui-state-hover",
                drop: function(event, ui) {
                    return false;
                }
            });
        });

        // For Different data drag and drop
        $(function() {
            $("#sortdifferent").sortable({
                connectWith: ".differentdata",
                helper: "clone",
                zIndex: 999990,
                stop: function() {
                    var selectedData = new Array();
                    $('.differentdata').each(function() {
                        selectedData.push($(this).attr("id"));
                    });
                    updateOrder(selectedData);
                }
            }).disableSelection();

            function updateOrder(data) {
                $.ajax({
                    url: "{{ route('sections.store-homesecdata-order') }}",
                    type: 'post',
                    data: {
                        "_token": "{{ csrf_token() }}",
                        data_position: data
                    },
                    success: function() {
                        location.reload();
                    }
                })
            }
            var $tab_items = $(".differentdata").droppable({
                accept: ".differentdata",
                hoverClass: "ui-state-hover",
                drop: function(event, ui) {
                    return false;
                }
            });
        });

        // For Make Money data drag and drop
        $(function() {
            $("#sortmoney").sortable({
                connectWith: ".moneydata",
                helper: "clone",
                zIndex: 999990,
                stop: function() {
                    var selectedData = new Array();
                    $('.moneydata').each(function() {
                        selectedData.push($(this).attr("id"));
                    });
                    updateOrder(selectedData);
                }
            }).disableSelection();

            function updateOrder(data) {
                $.ajax({
                    url: "{{ route('sections.store-moneydata-order') }}",
                    type: 'post',
                    data: {
                        "_token": "{{ csrf_token() }}",
                        data_position: data
                    },
                    success: function() {
                        location.reload();
                    }
                })
            }
            var $tab_items = $(".moneydata").droppable({
                accept: ".moneydata",
                hoverClass: "ui-state-hover",
                drop: function(event, ui) {
                    return false;
                }
            });
        });

        // For OUR HOSTING BEST data drag and drop
        $(function() {
            $("#sortaddon").sortable({
                connectWith: ".addondata",
                helper: "clone",
                zIndex: 999990,
                stop: function() {
                    var selectedData = new Array();
                    $('.addondata').each(function() {
                        selectedData.push($(this).attr("id"));
                    });
                    updateOrder(selectedData);
                }
            }).disableSelection();

            function updateOrder(data) {
                $.ajax({
                    url: "{{ route('sections.store-homesecdata-order') }}",
                    type: 'post',
                    data: {
                        "_token": "{{ csrf_token() }}",
                        data_position: data
                    },
                    success: function() {
                        location.reload();
                    }
                })
            }
            var $tab_items = $(".addondata").droppable({
                accept: ".addondata",
                hoverClass: "ui-state-hover",
                drop: function(event, ui) {
                    return false;
                }
            });
        });

        // For Success data drag and drop
        $(function() {
            $("#sortsuccess").sortable({
                connectWith: ".successdata",
                helper: "clone",
                zIndex: 999990,
                stop: function() {
                    var selectedData = new Array();
                    $('.successdata').each(function() {
                        selectedData.push($(this).attr("id"));
                    });
                    updateOrder(selectedData);
                }
            }).disableSelection();

            function updateOrder(data) {
                $.ajax({
                    url: "{{ route('sections.store-homesecdata-order') }}",
                    type: 'post',
                    data: {
                        "_token": "{{ csrf_token() }}",
                        data_position: data
                    },
                    success: function() {
                        location.reload();
                    }
                })
            }
            var $tab_items = $(".successdata").droppable({
                accept: ".successdata",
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
                    url: "{{ route('sections.store-homesecdata-order') }}",
                    type: 'post',
                    data: {
                        "_token": "{{ csrf_token() }}",
                        data_position: data
                    },
                    success: function() {
                        location.reload();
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

        // For WHY MIGRATE TO US? data drag and drop
        $(function() {
            $("#sortmigslider").sortable({
                connectWith: ".migsliderdata",
                helper: "clone",
                zIndex: 999990,
                stop: function() {
                    var selectedData = new Array();
                    $('.migsliderdata').each(function() {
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
                        location.reload();
                    }
                })
            }
            var $tab_items = $(".migsliderdata").droppable({
                accept: ".migsliderdata",
                hoverClass: "ui-state-hover",
                drop: function(event, ui) {
                    return false;
                }
            });
        });

        $(function() {
            $("#sortmigrateus").sortable({
                connectWith: ".migrateusdata",
                helper: "clone",
                zIndex: 999990,
                stop: function() {
                    var selectedData = new Array();
                    $('.migrateusdata').each(function() {
                        selectedData.push($(this).attr("id"));
                    });
                    updateOrder(selectedData);
                }
            }).disableSelection();

            function updateOrder(data) {
                $.ajax({
                    url: "{{ route('sections.store-migratedata-order') }}",
                    type: 'post',
                    data: {
                        "_token": "{{ csrf_token() }}",
                        data_position: data
                    },
                    success: function() {
                        location.reload();
                    }
                })
            }
            var $tab_items = $(".migrateusdata").droppable({
                accept: ".migrateusdata",
                hoverClass: "ui-state-hover",
                drop: function(event, ui) {
                    return false;
                }
            });
        });

        // For Advantages data drag and drop
        $(function() {
            $("#sortadvantages").sortable({
                connectWith: ".advantagesdata",
                helper: "clone",
                zIndex: 999990,
                stop: function() {
                    var selectedData = new Array();
                    $('.advantagesdata').each(function() {
                        selectedData.push($(this).attr("id"));
                    });
                    updateOrder(selectedData);
                }
            }).disableSelection();

            function updateOrder(data) {
                $.ajax({
                    url: "{{ route('sections.store-homesecdata-order') }}",
                    type: 'post',
                    data: {
                        "_token": "{{ csrf_token() }}",
                        data_position: data
                    },
                    success: function() {
                        location.reload();
                    }
                })
            }
            var $tab_items = $(".advantagesdata").droppable({
                accept: ".advantagesdata",
                hoverClass: "ui-state-hover",
                drop: function(event, ui) {
                    return false;
                }
            });
        });

        // For VNET PROMISE data drag and drop
        $(function() {
            $("#sortpromise").sortable({
                connectWith: ".promisedata",
                helper: "clone",
                zIndex: 999990,
                stop: function() {
                    var selectedData = new Array();
                    $('.promisedata').each(function() {
                        selectedData.push($(this).attr("id"));
                    });
                    updateOrder(selectedData);
                }
            }).disableSelection();

            function updateOrder(data) {
                $.ajax({
                    url: "{{ route('sections.store-homesecdata-order') }}",
                    type: 'post',
                    data: {
                        "_token": "{{ csrf_token() }}",
                        data_position: data
                    },
                    success: function() {
                        location.reload();
                    }
                })
            }
            var $tab_items = $(".promisedata").droppable({
                accept: ".promisedata",
                hoverClass: "ui-state-hover",
                drop: function(event, ui) {
                    return false;
                }
            });
        });

        // For WHAT OUR CLIENTS SAY ABOUT US data drag and drop
        $(function() {
            $("#sorttestimonial").sortable({
                connectWith: ".testimonialdata",
                helper: "clone",
                zIndex: 999990,
                stop: function() {
                    var selectedData = new Array();
                    $('.testimonialdata').each(function() {
                        selectedData.push($(this).attr("id"));
                    });
                    updateOrder(selectedData);
                }
            }).disableSelection();

            function updateOrder(data) {
                $.ajax({
                    url: "{{ route('sections.store-homesecdata-order') }}",
                    type: 'post',
                    data: {
                        "_token": "{{ csrf_token() }}",
                        data_position: data
                    },
                    success: function() {
                        location.reload();
                    }
                })
            }
            var $tab_items = $(".testimonialdata").droppable({
                accept: ".testimonialdata",
                hoverClass: "ui-state-hover",
                drop: function(event, ui) {
                    return false;
                }
            });
        });

        // For GENERAL FAQ data drag and drop
        $(function() {
            $("#sortgeneralfaq").sortable({
                connectWith: ".generalfaqdata",
                helper: "clone",
                zIndex: 999990,
                stop: function() {
                    var selectedData = new Array();
                    $('.generalfaqdata').each(function() {
                        selectedData.push($(this).attr("id"));
                    });
                    updateOrder(selectedData);
                }
            }).disableSelection();

            function updateOrder(data) {
                $.ajax({
                    url: "{{ route('sections.store-homesecdata-order') }}",
                    type: 'post',
                    data: {
                        "_token": "{{ csrf_token() }}",
                        data_position: data
                    },
                    success: function() {
                        location.reload();
                    }
                })
            }
            var $tab_items = $(".generalfaqdata").droppable({
                accept: ".generalfaqdata",
                hoverClass: "ui-state-hover",
                drop: function(event, ui) {
                    return false;
                }
            });
        });

        // For REGUARD FAQ data drag and drop
        $(function() {
            $("#sortreguardfaq").sortable({
                connectWith: ".reguardfaqdata",
                helper: "clone",
                zIndex: 999990,
                stop: function() {
                    var selectedData = new Array();
                    $('.reguardfaqdata').each(function() {
                        selectedData.push($(this).attr("id"));
                    });
                    updateOrder(selectedData);
                }
            }).disableSelection();

            function updateOrder(data) {
                $.ajax({
                    url: "{{ route('sections.store-homesecdata-order') }}",
                    type: 'post',
                    data: {
                        "_token": "{{ csrf_token() }}",
                        data_position: data
                    },
                    success: function() {
                        location.reload();
                    }
                })
            }
            var $tab_items = $(".reguardfaqdata").droppable({
                accept: ".reguardfaqdata",
                hoverClass: "ui-state-hover",
                drop: function(event, ui) {
                    return false;
                }
            });
        });

        // For SUPPORT FAQ data drag and drop
        $(function() {
            $("#sortsupportfaq").sortable({
                connectWith: ".supportfaqdata",
                helper: "clone",
                zIndex: 999990,
                stop: function() {
                    var selectedData = new Array();
                    $('.supportfaqdata').each(function() {
                        selectedData.push($(this).attr("id"));
                    });
                    updateOrder(selectedData);
                }
            }).disableSelection();

            function updateOrder(data) {
                $.ajax({
                    url: "{{ route('sections.store-homesecdata-order') }}",
                    type: 'post',
                    data: {
                        "_token": "{{ csrf_token() }}",
                        data_position: data
                    },
                    success: function() {
                        location.reload();
                    }
                })
            }
            var $tab_items = $(".supportfaqdata").droppable({
                accept: ".supportfaqdata",
                hoverClass: "ui-state-hover",
                drop: function(event, ui) {
                    return false;
                }
            });
        });

        // For BACKUP data drag and drop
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
                    url: "{{ route('sections.store-homesecdata-order') }}",
                    type: 'post',
                    data: {
                        "_token": "{{ csrf_token() }}",
                        data_position: data
                    },
                    success: function() {
                        location.reload();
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

        // For GLOBAL RATING data drag and drop
        $(function() {
            $("#sortglobal").sortable({
                connectWith: ".globaldata",
                helper: "clone",
                zIndex: 999990,
                stop: function() {
                    var selectedData = new Array();
                    $('.globaldata').each(function() {
                        selectedData.push($(this).attr("id"));
                    });
                    updateOrder(selectedData);
                }
            }).disableSelection();

            function updateOrder(data) {
                $.ajax({
                    url: "{{ route('sections.store-homesecdata-order') }}",
                    type: 'post',
                    data: {
                        "_token": "{{ csrf_token() }}",
                        data_position: data
                    },
                    success: function() {
                        location.reload();
                    }
                })
            }
            var $tab_items = $(".globaldata").droppable({
                accept: ".globaldata",
                hoverClass: "ui-state-hover",
                drop: function(event, ui) {
                    return false;
                }
            });
        });
    });
</script>
<script src="https://code.jquery.com/jquery-3.6.0.js"></script>
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>
@include('admin.include.footer')
@include('admin.home.ajaxscript')