<?php

use App\Http\Controllers\StaticController;
use App\Models\CloudFeature;

$products = StaticController::fetchAllContent(new CloudFeature(), 'PRODUCT', $slug);
$features = StaticController::fetchAllContent(new CloudFeature(), 'FEATURE', $slug);
$about = StaticController::fetchAllContent(new CloudFeature(), 'ABOUT', $slug);
$cpanels = StaticController::fetchAllContent(new CloudFeature(), 'CPANEL', $slug);
$supports = StaticController::fetchAllContent(new CloudFeature(), 'SUPPORT', $slug);
$addons = StaticController::fetchAllContent(new CloudFeature(), 'ADDON', $slug);
$promises = StaticController::fetchAllContent(new CloudFeature(), 'PROMISE', $slug);
$anytimes = StaticController::fetchAllContent(new CloudFeature(), 'SUPPORT', $slug);
$testimonials = StaticController::fetchAllContent(new CloudFeature(), 'TESTIM', $slug);
$success = StaticController::fetchAllContent(new CloudFeature(), 'SUCCESS', $slug);
$sliders = StaticController::fetchSliders('CLOUD', $slug);
$OS = StaticController::fetchAllContent(new CloudFeature(), 'OS', $slug);
$AIO = StaticController::fetchAllContent(new CloudFeature(), 'AIO', $slug);
$service = StaticController::fetchAllContent(new CloudFeature(), 'SERVICE', $slug);
$popular = StaticController::fetchAllContent(new CloudFeature(), 'POPULAR', $slug);
$seoData = StaticController::fetchAllContent(new CloudFeature(), 'SEO', $slug);

$technicals = StaticController::getTechList('CLOUD', $slug);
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
<x-admin-header title="CLOUD HOSTING EDIT" />
<meta name="csrf-token" content="{{ csrf_token() }}">
@include('admin.include.navbar')
@include('admin.include.sidebar')
<div class="main-content">
    <section class="section">
        <div class="accordion" id="accordionExample">
            <h1 class="mb-5">CLOUD HOSTING | {{ $slug ?? '' }}</h1>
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
                                    <form id="addSliderForm" method="post"
                                        enctype="multipart/form-data" id="post-form" data-id="cid">
                                        <input type="hidden" id="cid" class="cid" value="0"
                                            name="cid">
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
                                    <form
                                        method="post" data-id="cid">
                                        <input type="hidden" id="cid" class="cid"
                                            value="0" name="cid">
                                        <input type="hidden" name="slug" class="slug"
                                            value="{{ $slug ?? '' }}">
                                        @csrf
                                        <label for="" class="text-dark"> Select Card </label>
                                        <select name="card_id" class="form-control card_id selectslidertitle" id="selectslidertitle">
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
                                                <a href="{{ url('admin/cloud/delete-slider/' . $item->id  . '/' . $slug) }}">
                                                    <button data-id="{{ $item->id }}"  data-slug="{{$slug}}" id="deletesliderbtn" class="btn btn-danger deletesliderbtn"><i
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
                    {{-- ABOUT HOSTING --}}

                    {{-- <div class="card shadow">
                            <div class="card-header" id="headingAbout">
                                <h5 class="mb-0">
                                    <button class="btn btn-link" type="button" data-toggle="collapse"
                                        data-target="#collapseAbout" aria-expanded="false" aria-controls="collapseAbout">
                                        ABOUT
                                    </button>
                                </h5>
                            </div>
                            <div id="collapseAbout" class="collapse " aria-labelledby="headingAbout"
                                data-parent="#accordionExample">
                                <div class="card-body">
                                    <form action="{{ url('admin/cloud/update-banner') }}" method="post">
                                        @csrf
                                        <input type="hidden" name="slug" value="{{ $slug ?? '' }}">
                                        <div class="card p-2">
                                            <label for="" class="text-dark"> <b>NOTE: Banner Title is Added Dynamically by
                                                    System</b> </label>
                                            <label for="" class="text-dark"> <b>Description</b> </label>
                                            <textarea name="desc" id="editor">{{ $single->banner_desc ?? '' }}</textarea>
                                            <button class="btn btn-primary mt-3" type="submit">Update</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div> --}}

                    <div class="card shadow">
                        <div class="card-header" id="headingAboutsec">
                            <h5 class="mb-0">
                                <button class="btn btn-link collapsed" type="button" data-toggle="collapse"
                                    data-target="#collapseAboutsec" aria-expanded="false"
                                    aria-controls="collapseAboutsec">
                                    ABOUT
                                </button>
                            </h5>
                        </div>
                        <div id="collapseAboutsec" class="collapse" aria-labelledby="headingAboutsec"
                            data-parent="#accordionExample">
                            <div class="card-body">
                                <form id="addAboutForm" method="post" data-id="cid" enctype="multipart/form-data">
                                    <input type="hidden" id="cid" class="cid" value="0"
                                        name="cid">
                                    @csrf
                                    <input type="hidden" name="slug" class="slug" value="{{ $slug ?? '' }}">
                                    <div class="card p-2">
                                        <h3>ADD ABOUT CARD</h3>
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <label for="" class="text-dark">Default Title </label>
                                                <input type="text" name="title" class="form-control title"
                                                    required>
                                            </div>
                                            <div class="col-lg-6">
                                                <label for="" class="text-dark">Orange Title </label>
                                                <input type="text" name="orange_title" class="form-control orange_title"
                                                    required>
                                            </div>
                                            <div class="col-lg-6">
                                                <label for="" class="text-dark"> Upload Image </label>
                                                <input type="file" name="pic" class="form-control pic"
                                                    required>
                                            </div>
                                            <div class="col-lg-12">
                                                <label for="" class=" text-dark"> Description </label>
                                                <textarea name="desc" class="form-control desc"></textarea>
                                            </div>
                                            <div class="col-lg-1">
                                                <button class="btn btn-primary mt-3">ADD</button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                                <div id="sortabout" class="row showabout">
                                    @foreach ($about as $item)
                                        <div class="col-lg-4">
                                            <div class="card shadow aboutdata" id="{{ $item->id }}">
                                                <div class="card-header">
                                                    <a
                                                        href="{{ url('admin/cloud/delete-feature/' . $item->id . '/' . $slug) }}">
                                                        <button data-id="{{$item->id}}"  data-slug="{{$slug}}" id="deleteaboutbtn" class="btn btn-danger deleteaboutbtn"><i
                                                                class="fa fa-trash"></i></button>
                                                    </a>
                                                    <a href="# {{ $item->id }}"><button
                                                        data-id="{{ $item->id }}" class="btn btn-primary updaboutbtn" id=""><i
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
                                                                    class="old_pic" value="{{ $item->pic }}"
                                                                    name="old_pic">

                                                                @csrf
                                                                <input type="hidden" class="slug" name="slug"
                                                                    value="{{ $slug ?? '' }}">
                                                                <div class="card p-2">
                                                                    <h3>UPDATE ABOUT</h3>
                                                                    <div class="row">
                                                                        <div class="row">
                                                                            <div class="col-lg-6">
                                                                                <label for=""
                                                                                    class="text-dark">Default Title
                                                                                </label>
                                                                                <input type="text"
                                                                                    name="title"
                                                                                    id="updatetitle" class="form-control updatetitle"
                                                                                    value="{{ $item->title }}"
                                                                                    required>
                                                                            </div>
                                                                            <div class="col-lg-6">
                                                                                <label for=""
                                                                                    class="text-dark">Orange Title
                                                                                </label>
                                                                                <input type="text"
                                                                                    name="orange_title"
                                                                                    id="updatesubtitle" class="form-control updatesubtitle"
                                                                                    value="{{ $item->orange_title }}"
                                                                                    required>
                                                                            </div>
                                                                            <div class="col-lg-6">
                                                                                <label for=""
                                                                                    class="text-dark">
                                                                                    Upload Image </label>
                                                                                <input type="file"
                                                                                    name="pic"
                                                                                    id="updatepic" class="form-control updatepic">
                                                                                <img src="{{ asset('web/images/cloud/' . $item->pic) }}"
                                                                                    alt="#" width="100">
                                                                            </div>
                                                                            <div class="col-lg-12">
                                                                                <label for=""
                                                                                    class=" text-dark">
                                                                                    Description </label>
                                                                                <textarea name="desc" id="updatedesc" class="form-control updatedesc" style="cursor: pointer;">{{ $item->desc }}
                                                                        </textarea>
                                                                            </div>
                                                                            <div class="col-lg-1">
                                                                                <button id="updateaboutbtn" data-id="{{ $item->id }}"  class="btn btn-primary mt-3 updateaboutbtn">UPDATE</button>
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
                                                    <img src="{{ asset('web/images/cloud/' . $item->pic) }}"
                                                        alt="#" width="100">
                                                    <h3 class="abouttitle">{{ $item->title ?? '' }}</h3>
                                                    <h3 class="aboutsubtitle">{{ $item->orange_title ?? '' }}</h3>
                                                    <p class="aboutdesc">{{ $item->desc ?? '' }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- PLAN PRICING --}}
                    <div class="card shadow">
                        <div class="card-header" id="headingTwo">
                            <h5 class="mb-0">
                                <button class="btn btn-link collapsed" type="button" data-toggle="collapse"
                                    data-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                    PLAN PRICING HEAD
                                </button>
                            </h5>
                        </div>
                        <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo"
                            data-parent="#accordionExample">
                            <div class="card-body pricedata" id="pricedata" >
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
                    {{--  DIFFERENCE --}}
                    <div class="card shadow">
                        <div class="card-header" id="headingService">
                            <h5 class="mb-0">
                                <button class="btn btn-link" type="button" data-toggle="collapse"
                                    data-target="#collapseProduct" aria-expanded="false"
                                    aria-controls="collapseProduct">
                                    DIFFERENCE
                                </button>
                            </h5>
                        </div>
                        <div id="collapseProduct" class="collapse " aria-labelledby="headingService"
                            data-parent="#accordionExample">
                            <div class="card-body">
                                <div class="differentsdata" id="differentsdata">
                                    <form id="updateSecurityForm"
                                        method="post">
                                        @csrf
                                        <input type="hidden" name="slug" class="slug" value="{{ $slug ?? '' }}">
                                        <div class="card p-2 showdifferentsdata">
                                            <label for="" class="text-dark">Default Title </label>
                                            <input type="text" name="title" id ="title" class="form-control title"
                                                value="{{ $single->different_title ?? '' }}">
                                
                                            <label for="" class="text-dark">Orange Title</label>
                                            <input type="text" name="orange_title" id ="orange_title" class="form-control orange_title"
                                                value="{{ $single->different_orange_title ?? '' }}">
                                
                                            <label for="" class="text-dark"> <b>Sub Title</b> </label>
                                            <textarea name="desc" id ="desc" class="form-control desc">{{ $single->different_desc ?? '' }}</textarea>
                                
                                            <button class="btn btn-primary mt-3">Update</button>
                                        </div>
                                    </form>
                                </div>
                                <form id="addDifferanceForm" method="post"
                                    enctype="multipart/form-data" data-id="cid">
                                    <input type="hidden" id="cid" class="cid" value="0"
                                        name="cid">
                                    @csrf
                                    <input type="hidden" class="slug" name="slug" value="{{ $slug ?? '' }}">
                                    <div class="card p-2">
                                        <h3>ADD DIFFERENCE CARD</h3>
                                        <div class="row">
                                
                                            <div class="col-lg-6">
                                                <label for="" class="text-dark"> Title </label>
                                                <input type="text" name="title" id="title" class="form-control title"
                                                    required>
                                            </div>
                                            <div class="col-lg-6">
                                                <label for="" class="text-dark"> Upload Image </label>
                                                <input type="file" name="pic" id="pic" class="form-control pic"
                                                    required>
                                            </div>
                                            <div class="col-lg-12">
                                                <label for="" class=" text-dark"> Description </label>
                                                <textarea name="desc" id="desc" class="form-control desc"></textarea>
                                            </div>
                                
                                            <div class="col-lg-1">
                                                <button class="btn btn-primary mt-3">ADD</button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                                <div class="row showdifferent" id="sortdifferance">
                                    @foreach ($products as $key => $item)
                                        <div class="col-lg-4">
                                            <div class="card shadow differencedata"  id="{{ $item->id }}">
                                                <div class="card-header">
                                                    <a
                                                        href="{{ url('admin/cloud/delete-cloud-feature/' . $item->id . '/' . $slug) }}">
                                                        <button data-id="{{$item->id}}"  data-slug="{{ $slug }}" id="deletedifferentbtn" class="btn btn-danger deletedifferentbtn"><i
                                                                class="fa fa-trash"></i></button>
                                                    </a>
                                                    <a href="# {{ $item->title }}"><button
                                                        data-id="{{ $item->id }}" class="btn btn-primary upddifferentbtn"><i
                                                                class="fas fa-edit"></i></button></a>
                                                    {{-- POPUP --}}
                                                    <div id=" {{ $item->title }}" class="popup-container">
                                                        <div class="popup-content">
                                                            <a href="#" class="close">&times;</a>
                                                            <form id="updateDifferanceForm" class="updateDifferanceForm"
                                                                method="post" enctype="multipart/form-data"
                                                                id="post-form" data-id="cid">
                                                                <input type="hidden" id="cid"
                                                                    class="cid" value="{{ $item->id }}"
                                                                    name="cid">
                                                                <input type="hidden" id="old_pic"
                                                                    class="old_pic" value="{{ $item->pic ?? '' }}"
                                                                    name="old_pic">
                                                                @csrf
                                                                <input type="hidden" name="slug" class="slug"
                                                                    value="{{ $slug ?? '' }}">
                                                                <div class="card p-2">
                                                                    <h3>UPDATE DIFFERENCE</h3>
                                                                    <div class="row">
                                
                                                                        <div class="col-lg-6">
                                                                            <label for=""
                                                                                class="text-dark"> Title
                                                                            </label>
                                                                            <input type="text" name="title"
                                                                                id="updatetitle" class="form-control updatetitle"
                                                                                value="{{ $item->title }}"
                                                                                required>
                                                                        </div>
                                                                        <div class="col-lg-6">
                                                                            <label for=""
                                                                                class="text-dark"> Upload
                                                                                Image </label>
                                                                            <input type="file" name="pic"
                                                                            id="updatepic" class="form-control updatepic">
                                                                            <img src="{{ asset('web/images/cloud/' . $item->pic) }}"
                                                                                alt="#" width="100">
                                                                        </div>
                                                                        <div class="col-lg-12">
                                                                            <label for=""
                                                                                class=" text-dark">
                                                                                Description </label>
                                                                            <textarea name="desc" id="updatedesc" class="form-control updatedesc">{{ $item->desc }}</textarea>
                                                                        </div>
                                
                                                                        <div class="col-lg-1">
                                                                            <button id="updatedifferentbtn" data-id="{{ $item->id }}"  class="btn btn-primary mt-3 updatedifferentbtn">Update</button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                    {{-- End popup --}}
                                                </div>
                                                <div class="card-body">
                                                    <img src="{{ asset('web/images/cloud/' . $item->pic) }}"
                                                        alt="#" width="100">
                                                    <h4 class="text-center"></h4>
                                                    <h3>{{ $item->title }}</h3>
                                                    <p class="differentdesc">{{ $item->desc }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- FEATURE --}}
                    <div class="card shadow">
                        <div class="card-header" id="headingThree">
                            <h5 class="mb-0">
                                <button class="btn btn-link collapsed" type="button" data-toggle="collapse"
                                    data-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                    FEATURE
                                </button>
                            </h5>
                        </div>
                        <div id="collapseThree" class="collapse" aria-labelledby="headingThree"
                            data-parent="#accordionExample">
                            <div class="card-body">
                                <div class="featuresdata" id="featuresdata">
                                    <form id="updateFeatureForm" method="post">
                                        @csrf
                                        <input type="hidden" class="slug" name="slug" value="{{ $slug ?? '' }}">
                                        <div class="card p-2 showfeaturedata">
                                            <label for="" class="text-dark">Default Title</label>
                                            <input type="text" name="title" id="title" class="form-control title"
                                                value="{{ $single->feature_title ?? '' }}">
                                            <label for="" class="text-dark">Orange Title</label>
                                            <input type="text" name="orange_title" id="orange_title" class="form-control orange_title"
                                                value="{{ $single->feature_orange_title ?? '' }}">
                                            <label for="" class="text-dark"> <b>Sub Title</b> </label>
                                            <textarea name="desc" id="desc" class="form-control desc">{{ $single->feature_desc ?? '' }}</textarea>

                                            <button class="btn btn-primary mt-3">Update</button>
                                        </div>
                                    </form>
                                </div>
                                <form method="post"
                                    data-id="cid">
                                    <input type="hidden" id="cid" class="cid" value="0"
                                        name="cid">
                                    @csrf
                                    <input type="hidden" name="slug" class="slug" value="{{ $slug ?? '' }}">
                                    <div class="card p-2">
                                        <h3>ADD FEATURE CARD</h3>

                                        <div class="row">

                                            <div class="col-lg-3">
                                                <label for="" class="text-dark"> Title </label>
                                                <input type="text" name="title"  id="featuretitle" class="form-control featuretitle"
                                                required>
                                            </div>

                                            <div class="col-lg-6">
                                                <label for="" class="text-dark"> Desc </label>
                                                <textarea name="desc" id="featuredesc" class="form-control featuredesc"></textarea>
                                            </div>
                                            <div class="col-lg-2">
                                                <label for="" class="text-dark"> Icon </label>
                                                <input type="text" name="icon"  id="featureicon" class="form-control featureicon">
                                                <a href="https://fontawesome.com/icons" target="_blank">View Icon
                                                    List</a>
                                            </div>
                                            <div class="col-lg-1">
                                                <button id="addfeature" class="btn btn-primary mt-3 addfeature">ADD</button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                                <div id="sortfeature" class="row showfeature">
                                    @foreach ($features as $feature)
                                        <div class="col-lg-3">
                                            <div class="card shadow featuredata" id="{{ $feature->id }}">
                                                <div class="card-header">
                                                    <a
                                                        href="{{ url('admin/cloud/delete-feature/' . $feature->id . '/' . $slug) }}">
                                                        <button data-id="{{ $feature->id }}"  data-slug="{{ $slug }}" id="deletefeaturebtn" class="btn btn-danger deletefeaturebtn"><i
                                                            class="fa fa-trash"></i></button>
                                                    </a>
                                                    <a href="# {{ $feature->id }}"><button
                                                        data-id="{{$feature->id}}" class="btn btn-primary updfeaturebtn"><i
                                                                class="fas fa-edit"></i></button></a>
                                                    {{-- POPUP --}}
                                                    <div id=" {{ $feature->id }}" class="popup-container">
                                                        <div class="popup-content">
                                                            <a href="#" class="close">&times;</a>
                                                            <form
                                                                method="post" enctype="multipart/form-data"
                                                                id="post-form" data-id="cid">
                                                                <input type="hidden" id="cid"
                                                                    class="cid" value="{{ $feature->id }}"
                                                                    name="cid">
                                                                @csrf
                                                                <input type="hidden" name="slug" class="slug"
                                                                    value="{{ $slug ?? '' }}">
                                                                <div class="card p-2">
                                                                    <h3>UPDATE FEATURE</h3>
                                                                    <div class="row">
                                                                        <div class="col-lg-3">
                                                                            <label for=""
                                                                                class="text-dark"> Title
                                                                            </label>
                                                                            <input type="text" name="title"
                                                                                id="updatetitle" class="form-control updatetitle" 
                                                                                value="{{ $feature->title ?? '' }}"
                                                                                required>
                                                                        </div>
                                                                        <div class="col-lg-6">
                                                                            <label for=""
                                                                                class="text-dark"> Desc
                                                                            </label>
                                                                            <textarea type="text" name="desc" id="updatedesc" class="form-control updatedesc editor">{{ $feature->desc ?? '' }}</textarea>
                                                                        </div>
                                                                        <div class="col-lg-3">
                                                                            <label for=""
                                                                                class="text-dark"> Icon
                                                                            </label>
                                                                            <input type="text" name="icon"
                                                                                id="updateicon" class="form-control updateicon" 
                                                                                value="{{ $feature->icon }}">
                                                                                <a href="https://fontawesome.com/icons"
                                                                                    arget="_blank">View Icon List</a>
                                                                        </div>
                                                                        <div class="col-lg-5">
                                                                            <button id="updatefeaturebtn" data-id="{{ $feature->id }}"  class="btn btn-primary mt-3 updatefeaturebtn">Update</button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                    {{-- End popup --}}
                                                </div>
                                                <div class="card-body">
                                                    <h4 class="text-center"><?php echo $feature->icon; ?></h4>
                                                    <h3>{{ $feature->title ?? '' }}</h3>
                                                    <p>{{ $feature->desc ?? '' }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- ALL IN ONE SOLUTION --}}
                    <div class="card shadow">
                        <div class="card-header" id="headingAllinone">
                            <h5 class="mb-0">
                                <button class="btn btn-link" type="button" data-toggle="collapse"
                                    data-target="#collapseAllinone" aria-expanded="false"
                                    aria-controls="collapseAllinone">
                                    ALL IN ONE SOLUTION
                                </button>
                            </h5>
                        </div>
                        <div id="collapseAllinone" class="collapse " aria-labelledby="headingAllinone"
                            data-parent="#accordionExample">
                            <div class="card-body">
                                <div class="solutionsdata" id="solutionsdata">
                                    <form id="updateSolutionForm"
                                        method="post">
                                        @csrf
                                        <input type="hidden" name="slug" class="slug" value="{{ $slug ?? '' }}">
                                        <div class="card p-2 showsolutionsdata">
                                            <label for="" class="text-dark">Default Title </label>
                                            <input type="text" name="title" id ="title" class="form-control title"
                                                value="{{ $single->allinone_title ?? '' }}">
                                
                                            <label for="" class="text-dark">Orange Title</label>
                                            <input type="text" name="orange_title" id ="orange_title" class="form-control orange_title"
                                                value="{{ $single->allinone_orange_title ?? '' }}">
                                
                                            <label for="" class="text-dark"> <b>Sub Title</b> </label>
                                            <textarea name="desc" id ="desc" class="form-control desc">{{ $single->allinone_desc ?? '' }}</textarea>
                                
                                            <button class="btn btn-primary mt-3">Update</button>
                                        </div>
                                    </form>
                                </div>
                                <form id="addAllinoneForm" method="post"
                                    enctype="multipart/form-data" data-id="cid">
                                    <input type="hidden" id="cid" class="cid" value="0"
                                        name="cid">
                                    @csrf
                                    <input type="hidden" class="slug" name="slug" value="{{ $slug ?? '' }}">
                                    <div class="card p-2">
                                        <h3>ADD ALL IN ONE SOLUTION CARD</h3>
                                        <div class="row">
                                
                                            <div class="col-lg-6">
                                                <label for="" class="text-dark"> Title </label>
                                                <input type="text" name="title" id="title" class="form-control title"
                                                    required>
                                            </div>
                                            <div class="col-lg-6">
                                                <label for="" class="text-dark"> Upload Image </label>
                                                <input type="file" name="pic" id="pic" class="form-control pic"
                                                    required>
                                            </div>
                                            <div class="col-lg-12">
                                                <label for="" class=" text-dark"> Description </label>
                                                <textarea name="desc" id="desc" class="form-control desc"></textarea>
                                            </div>
                                
                                            <div class="col-lg-1">
                                                <button class="btn btn-primary mt-3">ADD</button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                                <div class="row showallinone" id="sortAIO">
                                    @foreach ($AIO as $key => $item)
                                        <div class="col-lg-4">
                                            <div class="card shadow AIOdata"  id="{{ $item->id }}">
                                                <div class="card-header">
                                                    <a
                                                        href="{{ url('admin/cloud/delete-cloud-differance/' . $item->id . '/' . $slug) }}">
                                                        <button data-id="{{$item->id}}"  data-slug="{{ $slug }}" id="deleteallinonebtn" class="btn btn-danger deleteallinonebtn"><i
                                                                class="fa fa-trash"></i></button>
                                                    </a>
                                                    <a href="# {{ $item->title }}"><button
                                                        data-id="{{ $item->id }}" class="btn btn-primary updallinonebtn"><i
                                                                class="fas fa-edit"></i></button></a>
                                                    {{-- POPUP --}}
                                                    <div id=" {{ $item->title }}" class="popup-container">
                                                        <div class="popup-content">
                                                            <a href="#" class="close">&times;</a>
                                                            <form id="updateAllinoneForm" class="updateAllinoneForm"
                                                                method="post" enctype="multipart/form-data"
                                                                id="post-form" data-id="cid">
                                                                <input type="hidden" id="cid"
                                                                    class="cid" value="{{ $item->id }}"
                                                                    name="cid">
                                                                <input type="hidden" id="old_pic"
                                                                    class="old_pic" value="{{ $item->pic ?? '' }}"
                                                                    name="old_pic">
                                                                @csrf
                                                                <input type="hidden" name="slug" class="slug"
                                                                    value="{{ $slug ?? '' }}">
                                                                <div class="card p-2">
                                                                    <h3>UPDATE ALL IN ONE SOLUTION</h3>
                                                                    <div class="row">
                                
                                                                        <div class="col-lg-6">
                                                                            <label for=""
                                                                                class="text-dark"> Title
                                                                            </label>
                                                                            <input type="text" name="title"
                                                                                id="updatetitle" class="form-control updatetitle"
                                                                                value="{{ $item->title }}"
                                                                                required>
                                                                        </div>
                                                                        <div class="col-lg-6">
                                                                            <label for=""
                                                                                class="text-dark"> Upload
                                                                                Image </label>
                                                                            <input type="file" name="pic"
                                                                            id="updatepic" class="form-control updatepic">
                                                                            <img src="{{ asset('web/images/cloud/' . $item->pic) }}"
                                                                                alt="#" width="100">
                                                                        </div>
                                                                        <div class="col-lg-12">
                                                                            <label for=""
                                                                                class=" text-dark">
                                                                                Description </label>
                                                                            <textarea name="desc" id="updatedesc" class="form-control updatedesc">{{ $item->desc }}</textarea>
                                                                        </div>
                                
                                                                        <div class="col-lg-1">
                                                                            <button id="updateallinonebtn" data-id="{{ $item->id }}"  class="btn btn-primary mt-3 updateallinonebtn">Update</button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                    {{-- End popup --}}
                                                </div>
                                                <div class="card-body">
                                                    <img src="{{ asset('web/images/cloud/' . $item->pic) }}"
                                                        alt="#" width="100">
                                                    <h4 class="text-center"></h4>
                                                    <h3>{{ $item->title }}</h3>
                                                    <p class="allinonedesc">{{ $item->desc }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                    {{--  ANY QUESTION --}}
                    <div class="card shadow">
                        <div class="card-header" id="headingService">
                            <h5 class="mb-0">
                                <button class="btn btn-link" type="button" data-toggle="collapse"
                                    data-target="#collapseServices" aria-expanded="false"
                                    aria-controls="collapseServices">
                                    ANY QUESTION
                                </button>
                            </h5>
                        </div>
                        <div id="collapseServices" class="collapse " aria-labelledby="headingService"
                            data-parent="#accordionExample">
                            <div class="card-body">
                                <form id="addLiveChatForm" method="post"
                                    enctype="multipart/form-data" data-id="cid">
                                    <input type="hidden" id="cid" class="cid" value="0"
                                        name="cid">
                                    <input type="hidden" class="slug" name="slug" value="{{ $slug ?? '' }}">
                                    @csrf
                                    <div class="card p-2">
                                        <h3>ADD LIVE CHAT CARD</h3>
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <label for="" class="text-dark">Default Title </label>
                                                <input type="text" name="title" class="form-control title"
                                                    required>
                                            </div>
                                            <div class="col-lg-6">
                                                <label for="" class="text-dark">Orange Title </label>
                                                <input type="text" name="orange_title" class="form-control orange_title"
                                                    required>
                                            </div>
                                            <div class="col-lg-6">
                                                <label for="" class="text-dark"> Upload Image </label>
                                                <input type="file" name="pic" class="form-control pic"
                                                    required>
                                            </div>
                                            <div class="col-lg-6">
                                                <label for="" class=" text-dark"> Description </label>
                                                <textarea name="desc" class="form-control desc"></textarea>
                                            </div>
                                            <div class="col-lg-6">
                                                <label for="" class="text-dark">Button Link</label>
                                                <input type="text" name="link" class="form-control link">
                                            </div>
                                            <div class="col-lg-2">
                                                <button class="btn btn-primary mt-3">ADD</button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                                <div class="row showLiveChat" id="sortservice">
                                    @foreach ($service as $item)
                                        <div class="col-lg-3">
                                            <div class="card shadow servicedata" id="{{ $item->id }}">
                                                <div class="card-header">
                                                    <a
                                                        href="{{ url('admin/cloud/delete-cloud-service/' . $item->id . '/' . $slug) }}"><button
                                                        data-id=" {{ $item->id }}"  data-slug="{{$slug}}" id="deleteitembtn" class="btn btn-danger deleteitembtn"><i
                                                            class="fa fa-trash"></i></button>
                                                            </a>
                                                    <a href="# {{ $item->id }}"><button
                                                        data-id=" {{ $item->id }}" class="btn btn-primary updaitembtn" id=""><i
                                                                class="fas fa-edit"></i></button></a>
                                                    {{-- POPUP --}}
                                                    <div id=" {{ $item->id }}" class="popup-container">
                                                        <div class="popup-content">
                                                            <a href="#" class="close">&times;</a>
                                                            <form id="updateLiveChatForm" class="updateLiveChatForm"
                                                                method="post" enctype="multipart/form-data"
                                                                data-id="cid">
                                                                <input type="hidden" id="cid"
                                                                    class="cid" value="{{ $item->id }}"
                                                                    name="cid">
                                                                <input type="hidden" id="old_pic"
                                                                    class="old_pic"
                                                                    value="{{ $item->pic }}"
                                                                    name="old_pic">
                                                                @csrf
                                                                <input type="hidden" name="slug" class="slug"
                                                                    value="{{ $slug ?? '' }}">
                                                                <div class="card p-2">
                                                                    <h3>UPDATE LIVE CHAT</h3>
                                                                    <div class="row">
                                                                        <div class="col-lg-6">
                                                                            <label for=""
                                                                                class="text-dark">Default Title
                                                                            </label>
                                                                            <input type="text" name="title"
                                                                                id="updatetitle" class="form-control updatetitle"
                                                                                value="{{ $item->title ?? '' }}"
                                                                                required>
                                                                        </div>
                                                                        <div class="col-lg-6">
                                                                            <label for=""
                                                                                class="text-dark">Orange Title
                                                                            </label>
                                                                            <input type="text"
                                                                                name="orange_title"
                                                                                id="updatesubtitle" class="form-control updatesubtitle"
                                                                                value="{{ $item->orange_title ?? '' }}"
                                                                                required>
                                                                        </div>
                                                                        <div class="col-lg-6">
                                                                            <label for=""
                                                                                class="text-dark"> Upload
                                                                                Image </label>
                                                                            <input type="file" name="pic"
                                                                                id="updatepic" class="form-control updatepic">
                                                                            <img src="{{ asset('web/images/cloud/' . $item->pic) }}"
                                                                                alt="#" width="100">
                                                                        </div>
                                                                        <div class="col-lg-6">
                                                                            <label for=""
                                                                                class=" text-dark">
                                                                                Description </label>
                                                                            <textarea name="desc" id="updatedesc" class="form-control updatedesc editor">{{ $item->desc ?? '' }}</textarea>
                                                                        </div>
                                                                        <div class="col-lg-6">
                                                                            <label for=""
                                                                                class="text-dark"> Link </label>
                                                                            <input type="text" name="link"
                                                                                id="updatelink" class="form-control updatelink"
                                                                                value="{{ $item->link ?? '' }}">
                                                                        </div>
                                                                        <div class="col-lg-1">
                                                                            <button id="updateitembtn" data-id="{{ $item->id }}"  class="btn btn-primary mt-3 updateitembtn">Update</button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                    {{-- End popup --}}
                                                </div>
                                                <div class="card-body">
                                                    <img src="{{ asset('web/images/cloud/' . $item->pic) }}"
                                                        alt="#" width="100">
                                                    <h4 class="text-center"></h4>
                                                    <h3>{{ $item->title ?? '' }}</h3>
                                                    <h5>{{ $item->orange_title ?? '' }}</h5>
                                                    <ul>
                                                        <li>{{ $item->desc ?? '' }}</li>
                                                    </ul>
                                                    <p>{{ $item->link ?? '' }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--POPULAR APPS-->
                    <div class="card shadow">
                        <div class="card-header" id="headingPopular">
                            <h5 class="mb-0">
                                <button class="btn btn-link" type="button" data-toggle="collapse"
                                    data-target="#collapsePopular" aria-expanded="false"
                                    aria-controls="collapsePopular">
                                    POPULAR APPS
                                </button>
                            </h5>
                        </div>
                        <div id="collapsePopular" class="collapse " aria-labelledby="headingPopular"
                            data-parent="#accordionExample">
                            <div class="card-body">
                                <h4>ADD POPULAR APPS CARD</h4>
                                <div class="card-wrap">
                                    <div class="popularsdata" id="popularsdata">
                                        <form id="updatePopularsForm"
                                            method="post">
                                            @csrf
                                            <input type="hidden" name="slug" class="slug" value="{{ $slug ?? '' }}">
                                            <div class="card p-2 showpopularsdata">
                                                <label for="" class="text-dark">Default Title </label>
                                                <input type="text" name="title" id ="title" class="form-control title"
                                                    value="{{ $single->popular_title ?? '' }}">
                                    
                                                <label for="" class="text-dark">Orange Title</label>
                                                <input type="text" name="orange_title" id ="orange_title" class="form-control orange_title"
                                                    value="{{ $single->popular_orange_title ?? '' }}">
                                    
                                                <label for="" class="text-dark"> <b>Sub Title</b> </label>
                                                <textarea name="desc" id ="desc" class="form-control desc">{{ $single->popular_desc ?? '' }}</textarea>
                                    
                                                <button class="btn btn-primary mt-3">Update</button>
                                            </div>
                                        </form>
                                    </div>
                                    <form id="addPopularForm" method="post"
                                        enctype="multipart/form-data" id="post-form" data-id="cid">
                                        <input type="hidden" id="cid" class="cid" value="0"
                                            name="cid">
                                        @csrf
                                        <input type="hidden" name="slug" class="slug" value="{{ $slug ?? '' }}">
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-lg-6">
                                                    <label for="" class="text-dark">Default Title </label>
                                                    <input type="text" name="title"
                                                        placeholder="All IN One Title..." class="form-control">
                                                </div>
                                                <div class="col-lg-6">
                                                    <label for="" class="text-dark">Orange Title </label>
                                                    <input type="text" name="orange_title" class="form-control"
                                                        required>
                                                </div>
                                                <div class="col-lg-6">
                                                    <label for="" class="text-dark"> Description </label>
                                                    <textarea name="desc" class="form-control editor" placeholder=" Description"></textarea>
                                                </div>
                                                <div class="col-lg-6">
                                                    <label for="" class="text-dark"> List </label>
                                                    <input type="text" name="list" class="form-control"
                                                        placeholder="<ul><li></li></ul>">
                                                </div>
                                                <div class="col-lg-2">
                                                    <button class="btn btn-primary mt-3 mx-3">ADD</button>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            <div class="row showdpopular" id="sortpopular">
                                @foreach ($popular as $item)
                                    <div class="col-lg-4 col-md-4 col-sm-12">
                                        <div class="card shadow populardata" id="{{ $item->id }}">
                                            <div class="card-body ">
                                                <p class="polpulartitle">Heading : {{ $item->title ?? '' }}</p>
                                                <p class="subHeading">Sub Heading: {{ $item->orange_title ?? '' }}</p>
                                                <p class="polpulardesc">Description : {{ $item->desc ?? '' }}</p>
                                                <p class="polpularlist">List : {{ $item->list ?? '' }}</p>
                                                <a
                                                    href="{{ url('admin/cloud/delete-cloud-popular/' . $item->id . '/' . $slug) }}">
                                                    <button data-id="{{ $item->id }}"  data-slug="{{ $slug }}" id="deletepopularbtn" class="btn btn-danger deletepopularbtn"><i
                                                            class="fa fa-trash"></i></button>
                                                </a>
                                                <a href="# {{ $item->id }}"><button data-id="{{ $item->id }}" class="btn btn-primary updapopularbtn"><i
                                                            class="fas fa-edit"></i></button></a>
                                                {{-- POPUP --}}
                                                <div id=" {{ $item->id }}" class="popup-container">
                                                    <div class="popup-content">
                                                        <a href="#" class="close">&times;</a>
                                                        <div class="card-body">
                                                            <h4>UPDATE POPULAR APPS</h4>
                                                            <div class="card-wrap">
                                                                <form id="updatePopularForm" class="updatePopularForm"
                                                                    method="post" enctype="multipart/form-data"
                                                                    id="post-form" data-id="cid">
                                                                    <input type="hidden" id="cid"
                                                                        class="cid" value="{{ $item->id }}"
                                                                        name="cid">
                                                                    @csrf
                                                                    <input type="hidden" name="slug" class="slug"
                                                                        value="{{ $slug ?? '' }}">
                                                                    <div class="card-body">
                                                                        <div class="row">
                                                                            <div class="col-lg-6">
                                                                                <label for=""
                                                                                    class="text-dark">
                                                                                    Title
                                                                                </label>
                                                                                <input type="text" name="title"
                                                                                    value="{{ $item->title ?? '' }}"
                                                                                    id="updatetitle" class="form-control updatetitle">
                                                                            </div>
                                                                            <div class="col-lg-6">
                                                                                <label for=""
                                                                                    class="text-dark">Orange Title
                                                                                </label>
                                                                                <input type="text"
                                                                                    name="orange_title"
                                                                                    id="updatesubtitle" class="form-control updatesubtitle"
                                                                                    value="{{ $item->orange_title }}"
                                                                                    required>
                                                                            </div>
                                                                            <div class="col-lg-6">
                                                                                <label for=""
                                                                                    class="text-dark">
                                                                                    Description </label>
                                                                                <textarea name="desc" id="updatedesc" class="form-control updatedesc editor">{{ $item->desc ?? '' }}</textarea>
                                                                            </div>
                                                                            <div class="col-lg-6">
                                                                                <label for=""
                                                                                    class="text-dark">
                                                                                    List
                                                                                </label>
                                                                                <input type="text" name="list"
                                                                                id="updatesublist" class="form-control updatelist"
                                                                                    value="{{ $item->list }}">
                                                                            </div>
                                                                            <div class="col-lg-2">
                                                                                <button id="updatepopularbtn" data-id="{{ $item->id }}"  class="btn btn-primary mt-3 updatepopularbtn">UPDATE</button>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </form>
                                                            </div>
                                                        </div>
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
                                <div class="Anytimesdata" id="Anytimesdata">
                                    <form id="updateAnytimetitleForm"
                                        method="post">
                                        @csrf
                                        <input type="hidden" class="slug" name="slug" value="{{ $slug ?? '' }}">
                                        <div class="card p-2 showAnytimedata">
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
                                <form  method="post" data-id="cid">
                                    <input type="hidden" id="cid" class="cid" value="0"
                                        name="cid">
                                    @csrf
                                    <input type="hidden" name="slug" class="slug" value="{{ $slug ?? '' }}">
                                    <div class="card p-2">
                                        <h3>ADD 24*7 CARD</h3>

                                        <div class="row">
                                            <div class="col-lg-6">
                                                <label for="" class="text-dark"> Title </label>
                                                <input type="text" name="title" id="anytimetitle" class="form-control anytimetitle"
                                                    required>
                                            </div>
                                            <div class="col-lg-6">
                                                <label for="" class="text-dark"> Link </label>
                                                <input type="text" name="link" id="anytimelink" class="form-control anytimelink"
                                                    required>
                                            </div>
                                            <div class="col-lg-6">
                                                <label for="" class="text-dark"> Icon </label>
                                                <input type="text" name="icon" id="anytimeicon" class="form-control anytimeicon">
                                                <a href="https://fontawesome.com/icons" target="_blank">View Icon
                                                    List</a>
                                            </div>
                                            <div class="col-lg-1">
                                                <button id="addanytime" class="btn btn-primary mt-3 addanytime">ADD</button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                                <div class="row showanytime" id="sortanytime">
                                    @foreach ($anytimes as $anytime)
                                        <div class="col-lg-3">
                                            <div class="card shadow anytimedata" id="{{ $anytime->id }}">
                                                <div class="card-header">
                                                    <a
                                                        href="{{ url('admin/cloud/delete-feature/' . $anytime->id . '/' . $slug) }}">
                                                        <button data-id="{{ $anytime->id }}"  data-slug="{{ $slug }}" id="deleteanytimebtn" class="btn btn-danger deleteanytimebtn"><i
                                                                class="fa fa-trash"></i></button>
                                                    </a>
                                                    <a href="# {{ $anytime->title }}"><button
                                                        data-id="{{$anytime->id}}" class="btn btn-primary updanytimebtn"><i
                                                                class="fas fa-edit"></i></button></a>
                                                    {{-- POPUP --}}
                                                    <div id=" {{ $anytime->title }}" class="popup-container">
                                                        <div class="popup-content">
                                                            <a href="#" class="close">&times;</a>
                                                            <form
                                                                method="post" enctype="multipart/form-data"
                                                                id="post-form" data-id="cid">
                                                                <input type="hidden" id="cid"
                                                                    class="cid" value="{{ $anytime->id }}"
                                                                    name="cid">
                                                                @csrf
                                                                <input type="hidden" name="slug" class="slug"
                                                                    value="{{ $slug ?? '' }}">
                                                                <div class="card p-2">
                                                                    <h3>UPDATE 24*7</h3>

                                                                    <div class="row">

                                                                        <div class="col-lg-5">
                                                                            <label for=""
                                                                                class="text-dark"> Title
                                                                            </label>
                                                                            <input type="text" name="title"
                                                                            id="updatetitle" class="form-control updatetitle" 
                                                                                value="{{ $anytime->title }}"
                                                                                required>
                                                                        </div>
                                                                        <div class="col-lg-6">
                                                                            <label for=""
                                                                                class="text-dark"> Link </label>
                                                                            <input type="text" name="link"
                                                                                id="updatelink" class="form-control updatelink" 
                                                                                value="{{ $anytime->link }}">
                                                                        </div>
                                                                        <div class="col-lg-5">
                                                                            <label for=""
                                                                                class="text-dark"> Icon
                                                                            </label>
                                                                            <input type="text" name="icon"
                                                                                id="updateicon" class="form-control updateicon" 
                                                                                value="{{ $anytime->icon }}">
                                                                            <a href="https://fontawesome.com/icons"
                                                                            target="_blank">View Icon List</a>
                                                                        </div>
                                                                        <div class="col-lg-3">
                                                                            <button id="updateanytimebtn" data-id="{{ $anytime->id }}"  class="btn btn-primary mt-3 updateanytimebtn">update</button>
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
                                                    <p class="anytimelink">{{ $anytime->link ?? '' }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                    {{--  OPERATING SYSTEM  --}}
                    <div class="card shadow">
                        <div class="card-header" id="headingFive">
                            <h5 class="mb-0">
                                <button class="btn btn-link" type="button" data-toggle="collapse"
                                    data-target="#collapseFive" aria-expanded="false"
                                    aria-controls="collapseFive">
                                    OPERATING SYSTEM
                                </button>
                            </h5>
                        </div>
                        <div id="collapseFive" class="collapse " aria-labelledby="headingFive"
                            data-parent="#accordionExample">
                            <div class="card-body">
                                <div class="card-wrap">
                                    <div class="os" id="os">
                                        <form id="updateOSdataForm" method="post">
                                            @csrf
                                            <input type="hidden" class="slug" name="slug" value="{{ $slug ?? '' }}">
                                            <div class="card p-2 showosdata">
                                                <label for="" class="text-dark">Default Title</label>
                                                <input type="text" name="title" id="title" class="form-control title"
                                                    value="{{ $single->os_title ?? '' }}">
                                                <label for="" class="text-dark">Orange Title</label>
                                                <input type="text" name="orange_title" id="orange_title" class="form-control orange_title"
                                                    value="{{ $single->os_orange_title ?? '' }}">
                                                <label for="" class="text-dark"> <b>Sub Title</b> </label>
                                                <textarea name="desc" id="desc" class="form-control desc">{{ $single->os_desc ?? '' }}</textarea>
    
                                                <button class="btn btn-primary mt-3">Update</button>
                                            </div>
                                        </form>
                                    </div>
                                    <form id="addOSForm"
                                        method="post" data-id="cid" enctype="multipart/form-data">
                                        <input type="hidden" id="cid" class="cid" value="0"
                                            name="cid">
                                        @csrf
                                        <input type="hidden" name="slug" class="slug" value="{{ $slug ?? '' }}">
                                        <div class="card p-2">
                                            <h3> ADD OPERATING SYSTEM CARD</h3>
                                            <div class="row">
                                                <div class="col-lg-6">
                                                    <label for="" class="text-dark"> Title </label>
                                                    <input type="text" name="title" id="title" class="form-control title"
                                                        required>
                                                </div>
                                                <div class="col-lg-6">
                                                    <label for="" class="text-dark"> Upload Image </label>
                                                    <input type="file" name="pic" id="pic" class="form-control pic">
                                                </div>
                                                <div class="col-lg-1">
                                                    <button class="btn btn-primary mt-3">ADD</button>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            <div class="row showos" id="sortos">
                                @foreach ($OS as $item)
                                    <div class="col-lg-4 col-md-4 col-sm-12">
                                        <div class="card shadow osdata" id="{{ $item->id }}">
                                            <div class="card-body ">
                                                <img src="{{ asset('web/images/VPS/' . $item->pic) }}" alt="#"
                                                    width="200" height="200">
                                                <p>Heading : {{ $item->title ?? '' }}</p>
                                                <a
                                                    href="{{ url('admin/cloud/delete-cloud-OS/' . $item->id . '/' . $slug) }}">
                                                    <button data-id="{{ $item->id }}"  data-slug="{{ $slug }}" id="deleteosbtn" class="btn btn-danger deleteosbtn"><i
                                                            class="fa fa-trash"></i></button>
                                                </a>
                                                <a href="# {{ $item->id }}"><button  data-id="{{ $item->id }}" class="btn btn-primary updosbtn"><i
                                                            class="fas fa-edit"></i></button></a>
                                                {{-- POPUP --}}
                                                <div id=" {{ $item->id }}" class="popup-container">
                                                    <div class="popup-content">
                                                        <a href="#" class="close">&times;</a>
                                                        <form id="updateOSForm" class="updateOSForm"
                                                            method="post" enctype="multipart/form-data"
                                                            id="post-form" data-id="cid">
                                                            <input type="hidden" id="cid" class="cid"
                                                                value="{{ $item->id }}" name="cid">
                                                            <input type="hidden" id="old_pic" class="old_pic"
                                                                value="{{ $item->pic }}" name="old_pic">
                                                            @csrf
                                                            <input type="hidden" name="slug" class="slug"
                                                                value="{{ $slug ?? '' }}">
                                                            <div class="card-body">
                                                                <h3>UPDATE OPERATION SYSTEM</h3>
                                                                <div class="row">
                                                                    <div class="col-lg-6">
                                                                        <input type="text" name="title"
                                                                            value="{{ $item->title ?? '' }}"
                                                                            id="updatetitle" class="form-control updatetitle">
                                                                    </div>
                                                                    <div class="col-lg-6 mt-2">
                                                                        <input type="file" name="pic"
                                                                        id="updatepic" class="form-control updatepic">
                                                                        <img src="{{ asset('web/images/VPS/' . $item->pic) }}"
                                                                            alt="#" width="100"
                                                                            height="100">
                                                                    </div>
                                                                    <button id="updateosbtn" data-id="{{ $item->id }}"  class="btn btn-primary mt-3 updateosbtn">UPDATE</button>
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
                <!-- </div>
            </div> -->
        </div>
    </section>
</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script>
    // For Slider data drag and drop
    $(function () {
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
    $(function () {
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
                url: "{{ route('sections.store-clouddata-order') }}",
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

    // For Differences data drag and drop
    $(function () {
        $("#sortdifferance").sortable({
            connectWith: ".differencedata",
            helper: "clone",
            zIndex: 999990,
            stop: function() {
                var selectedData = new Array();
                $('.differencedata').each(function() {
                    selectedData.push($(this).attr("id"));
                });
                updateOrder(selectedData);
            }
        }).disableSelection();

        function updateOrder(data) {
            $.ajax({
                url: "{{ route('sections.store-clouddata-order') }}",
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
        var $tab_items = $(".differencedata").droppable({
            accept: ".differencedata",
            hoverClass: "ui-state-hover",
            drop: function(event, ui) {
                return false;
            }
        });
    });

    // For Feature data drag and drop
    $(function () {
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
                url: "{{ route('sections.store-clouddata-order') }}",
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

    // For ALL IN ONE SOLUTION data drag and drop
    $(function () {
        $("#sortAIO").sortable({
            connectWith: ".AIOdata",
            helper: "clone",
            zIndex: 999990,
            stop: function() {
                var selectedData = new Array();
                $('.AIOdata').each(function() {
                    selectedData.push($(this).attr("id"));
                });
                updateOrder(selectedData);
            }
        }).disableSelection();

        function updateOrder(data) {
            $.ajax({
                url: "{{ route('sections.store-clouddata-order') }}",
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
        var $tab_items = $(".AIOdata").droppable({
            accept: ".AIOdata",
            hoverClass: "ui-state-hover",
            drop: function(event, ui) {
                return false;
            }
        });
    });

    // For ANY QUESTION data drag and drop
    $(function () {
        $("#sortservice").sortable({
            connectWith: ".servicedata",
            helper: "clone",
            zIndex: 999990,
            stop: function() {
                var selectedData = new Array();
                $('.servicedata').each(function() {
                    selectedData.push($(this).attr("id"));
                });
                updateOrder(selectedData);
            }
        }).disableSelection();

        function updateOrder(data) {
            $.ajax({
                url: "{{ route('sections.store-clouddata-order') }}",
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
        var $tab_items = $(".servicedata").droppable({
            accept: ".servicedata",
            hoverClass: "ui-state-hover",
            drop: function(event, ui) {
                return false;
            }
        });
    });

    // For Popular Apps data drag and drop
    $(function () {
        $("#sortpopular").sortable({
            connectWith: ".populardata",
            helper: "clone",
            zIndex: 999990,
            stop: function() {
                var selectedData = new Array();
                $('.populardata').each(function() {
                    selectedData.push($(this).attr("id"));
                });
                updateOrder(selectedData);
            }
        }).disableSelection();

        function updateOrder(data) {
            $.ajax({
                url: "{{ route('sections.store-clouddata-order') }}",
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
        var $tab_items = $(".populardata").droppable({
            accept: ".populardata",
            hoverClass: "ui-state-hover",
            drop: function(event, ui) {
                return false;
            }
        });
    });

    // For OS data drag and drop
    $(function () {
        $("#sortos").sortable({
            connectWith: ".osdata",
            helper: "clone",
            zIndex: 999990,
            stop: function() {
                var selectedData = new Array();
                $('.osdata').each(function() {
                    selectedData.push($(this).attr("id"));
                });
                updateOrder(selectedData);
            }
        }).disableSelection();

        function updateOrder(data) {
            $.ajax({
                url: "{{ route('sections.store-clouddata-order') }}",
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
        var $tab_items = $(".osdata").droppable({
            accept: ".osdata",
            hoverClass: "ui-state-hover",
            drop: function(event, ui) {
                return false;
            }
        });
    });

    // For WHY CHOOSE US data drag and drop
    $(function () {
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
                url: "{{ route('sections.store-clouddata-order') }}",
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

    // For Technical BEHIND data drag and drop
    $(function () {
        $("#sorttechnical").sortable({
            connectWith: ".technicaldata",
            helper: "clone",
            zIndex: 999990,
            stop: function() {
                var selectedData = new Array();
                $('.technicaldata').each(function() {
                    selectedData.push($(this).attr("id"));
                });
                updateOrder(selectedData);
            }
        }).disableSelection();

        function updateOrder(data) {
            $.ajax({
                url: "{{ route('sections.store-cloudtechspecdata-order') }}",
                type: 'post',
                data: {
                    "_token": "{{ csrf_token() }}",
                    data_position: data
                },
                success: function() {
                    Swal.fire({
                        title: "",
                        text: "Technical Data Order Updated successfully!",
                        icon: "success"
                    });
                }
            })
        }
        var $tab_items = $(".technicaldata").droppable({
            accept: ".technicaldata",
            hoverClass: "ui-state-hover",
            drop: function(event, ui) {
                return false;
            }
        });
    });

    // For PROMICE data drag and drop
    $(function () {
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
                url: "{{ route('sections.store-clouddata-order') }}",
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
        var $tab_items = $(".promisedata").droppable({
            accept: ".promisedata",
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
                url: "{{ route('sections.store-clouddata-order') }}",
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

    // For WHAT CUSTOMER SAY ABOUT VNET? data drag and drop
    $(function () {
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
                url: "{{ route('sections.store-clouddata-order') }}",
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
        var $tab_items = $(".testimonialdata").droppable({
            accept: ".testimonialdata",
            hoverClass: "ui-state-hover",
            drop: function(event, ui) {
                return false;
            }
        });
    });

    // For Success data drag and drop
    $(function () {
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
                url: "{{ route('sections.store-clouddata-order') }}",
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
        var $tab_items = $(".successdata").droppable({
            accept: ".successdata",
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
@include('admin.cloud.cloud-script')
