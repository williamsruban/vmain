<?php

use App\Http\Controllers\StaticController;
use App\Models\DedicatedFeature;

$advfts = StaticController::fetchAllContent(new DedicatedFeature(), 'ADVANCE', $slug);
$features = StaticController::fetchAllContent(new DedicatedFeature(), 'FEATURE', $slug);
$supports = StaticController::fetchAllContent(new DedicatedFeature(), 'SUPPORT', $slug);
$addons = StaticController::fetchAllContent(new DedicatedFeature(), 'ADDON', $slug);
$includes = StaticController::fetchAllContent(new DedicatedFeature(), 'INCLUDE', $slug);
$anytimes = StaticController::fetchAllContent(new DedicatedFeature(), 'ANYTIME', $slug);
$migration = StaticController::fetchAllContent(new DedicatedFeature(), 'MIGRATION', $slug);
$about = StaticController::fetchAllContent(new DedicatedFeature(), 'ABOUT', $slug);
$seoData = StaticController::fetchAllContent(new DedicatedFeature(), 'SEO', $slug);

$sliders = StaticController::fetchSliders('DEDICATED', $slug);
$technicals = StaticController::getTechList('DEDICATED', $slug);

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
<x-admin-header title="Dedicated HOSTING EDIT" />
<meta name="csrf-token" content="{{ csrf_token() }}">
@include('admin.include.navbar')
@include('admin.include.sidebar')
<div class="main-content">
    <section class="section">
        <div class="accordion" id="accordionExample">
            <h1 class="mb-5">DEDICATED HOSTING | {{ $slug ?? '' }}</h1>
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
                                                <a href="{{ url('admin/dedicated/delete-slider/' . $item->id  . '/' . $slug) }}">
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
                    {{-- ABOUT --}}
                    {{-- <div class="card shadow">
                            <div class="card-header" id="headingOne">
                                <h5 class="mb-0">
                                    <button class="btn btn-link" type="button" data-toggle="collapse"
                                        data-target="#collapseseven" aria-expanded="false" aria-controls="collapseseven">
                                    ABOUT
                                    </button>
                                </h5>
                            </div>
                            <div id="collapseseven" class="collapse " aria-labelledby="headingOne"
                                data-parent="#accordionExample">
                                <div class="card-body">
                                    <div class="card-wrap">
                                        <form action="{{ url('admin/dedicated/update-banner') }}" method="post"
                                            enctype="multipart/form-data" id="post-form">
                                            @csrf
                                            <input type="hidden" name="slug" value="{{ $slug ?? '' }}">
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col-lg-12">
                                                        <label for="" class="text-dark"> <b>Title</b> </label>
                                                        <input type="text" name="title" id="title" class="form-control" value="{{ $single->banner_title ?? '' }}">
                                                        <label for="" class="text-dark"> <b>SubTitle</b> </label>
                                                        <textarea name="desc" id="editor" class="form-control">{{ $single->banner_desc ?? '' }}</textarea>
                                                    </div>
                                                    <button type="submit" class="btn btn-primary mt-3 mx-3"
                                                        id="submit-btn">SUBMIT</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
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
                                                        href="{{ url('admin/dedicated/delete-feature/' . $item->id . '/' . $slug) }}">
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
                                                                                <img src="{{ asset('web/images/dedicated/' . $item->pic) }}"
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
                                                    <img src="{{ asset('web/images/dedicated/' . $item->pic) }}"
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
                    {{-- USE CASES --}}
                    <div class="card shadow">
                        <div class="card-header" id="headingFour">
                            <h5 class="mb-0">
                                <button class="btn btn-link collapsed" type="button" data-toggle="collapse"
                                    data-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                                    USE CASE
                                </button>
                            </h5>
                        </div>
                        <div id="collapseFour" class="collapse" aria-labelledby="headingFour"
                            data-parent="#accordionExample">
                            <div class="card-body">
                                <div class="vnetsdata" id="vnetsdata">
                                    <form id="updateVnetForm" method="post">
                                        @csrf
                                        <input type="hidden" class="slug" name="slug" value="{{ $slug ?? '' }}">
                                        <div class="card p-2 showvnetdata">
                                            <label for="" class="text-dark">Default Title</label>
                                            <input type="text" name="title" id="title" class="form-control title"
                                                value="{{ $single->why_vnet_title ?? '' }}">
                                            <label for="" class="text-dark">Orange Title</label>
                                            <input type="text" name="orange_title" id="orange_title" class="form-control orange_title"
                                                value="{{ $single->why_vnet_orange_title ?? '' }}">
                                            <label for="" class="text-dark"> <b>Sub Title</b> </label>
                                            <textarea name="desc" id="desc" class="form-control desc">{{ $single->why_vnet_desc ?? '' }}</textarea>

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
                                        <h3>ADD USE CASE CARD</h3>

                                        <div class="row">

                                            <div class="col-lg-3">
                                                <label for="" class="text-dark"> Title </label>
                                                <input type="text" name="title"  id="vnettitle" class="form-control vnettitle"
                                                required>
                                            </div>

                                            <div class="col-lg-6">
                                                <label for="" class="text-dark"> Desc </label>
                                                <textarea name="desc" id="vnetdesc" class="form-control vnetdesc"></textarea>
                                            </div>
                                            <div class="col-lg-2">
                                                <label for="" class="text-dark"> Icon </label>
                                                <input type="text" name="icon"  id="vneticon" class="form-control vneticon">
                                                <a href="https://fontawesome.com/icons" target="_blank">View Icon
                                                    List</a>
                                            </div>
                                            <div class="col-lg-1">
                                                <button id="addvnet" class="btn btn-primary mt-3 addvnet">ADD</button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                                <div id="sortsupport" class="row showvnet">
                                    @foreach ($supports as $support)
                                        <div class="col-lg-3">
                                            <div class="card shadow supportdata" id="{{ $support->id }}">
                                                <div class="card-header">
                                                    <a
                                                        href="{{ url('admin/dedicated/delete-feature/' . $support->id . '/' . $slug) }}">
                                                        <button data-id="{{ $support->id }}"  data-slug="{{ $slug }}" id="deletevnetbtn" class="btn btn-danger deletevnetbtn"><i
                                                            class="fa fa-trash"></i></button>
                                                    </a>
                                                    <a href="# {{ $support->id }}"><button
                                                        data-id="{{$support->id}}" class="btn btn-primary updvnetbtn"><i
                                                                class="fas fa-edit"></i></button></a>
                                                    {{-- POPUP --}}
                                                    <div id=" {{ $support->id }}" class="popup-container">
                                                        <div class="popup-content">
                                                            <a href="#" class="close">&times;</a>
                                                            <form
                                                                method="post" enctype="multipart/form-data"
                                                                id="post-form" data-id="cid">
                                                                <input type="hidden" id="cid"
                                                                    class="cid" value="{{ $support->id }}"
                                                                    name="cid">
                                                                @csrf
                                                                <input type="hidden" name="slug" class="slug"
                                                                    value="{{ $slug ?? '' }}">
                                                                <div class="card p-2">
                                                                    <h3>UPDATE USE CASE </h3>
                                                                    <div class="row">
                                                                        <div class="col-lg-3">
                                                                            <label for=""
                                                                                class="text-dark"> Title
                                                                            </label>
                                                                            <input type="text" name="title"
                                                                                id="updatetitle" class="form-control updatetitle" 
                                                                                value="{{ $support->title ?? '' }}"
                                                                                required>
                                                                        </div>
                                                                        <div class="col-lg-6">
                                                                            <label for=""
                                                                                class="text-dark"> Desc
                                                                            </label>
                                                                            <textarea type="text" name="desc" id="updatedesc" class="form-control updatedesc editor">{{ $support->desc ?? '' }}</textarea>
                                                                        </div>
                                                                        <div class="col-lg-3">
                                                                            <label for=""
                                                                                class="text-dark"> Icon
                                                                            </label>
                                                                            <input type="text" name="icon"
                                                                                id="updateicon" class="form-control updateicon" 
                                                                                value="{{ $support->icon }}">
                                                                                <a href="https://fontawesome.com/icons"
                                                                                target="_blank">View Icon List</a>
                                                                        </div>
                                                                        <div class="col-lg-5">
                                                                            <button id="updatevnetbtn" data-id="{{ $support->id }}"  class="btn btn-primary mt-3 updatevnetbtn">Update</button>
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
                    {{-- ADVANCE feature --}}
                    <div class="card shadow">
                        <div class="card-header" id="headingThree">
                            <h5 class="mb-0">
                                <button class="btn btn-link collapsed" type="button" data-toggle="collapse"
                                    data-target="#collapseAdvanceFeature" aria-expanded="false"
                                    aria-controls="collapseAdvanceFeature">
                                    ADVANCE FEATURE
                                </button>
                            </h5>
                        </div>
                        <div id="collapseAdvanceFeature" class="collapse" aria-labelledby="headingThree"
                            data-parent="#accordionExample">
                            <div class="card-body">
                                <div class="advfeaturesdata" id="advfeaturesdata">
                                    <form id="updateAdvFeatureForm" method="post">
                                        @csrf
                                        <input type="hidden" class="slug" name="slug" value="{{ $slug ?? '' }}">
                                        <div class="card p-2 showadvfeaturedata">
                                            <label for="" class="text-dark">Default Title</label>
                                            <input type="text" name="title" id="title" class="form-control title"
                                                value="{{ $single->adv_feature_title ?? '' }}">
                                            <label for="" class="text-dark">Orange Title</label>
                                            <input type="text" name="orange_title" id="orange_title" class="form-control orange_title"
                                                value="{{ $single->adv_feature_orange_title ?? '' }}">
                                            <label for="" class="text-dark"> <b>Sub Title</b> </label>
                                            <textarea name="desc" id="desc" class="form-control desc">{{ $single->adv_feature_desc ?? '' }}</textarea>
                                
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
                                        <h3>ADD ADVANCE FEATURE CARD</h3>
                                        <div class="row">
                                            <div class="col-lg-3">
                                                <label for="" class="text-dark"> Title </label>
                                                <input type="text" name="title"  id="advfeaturetitle" class="form-control advfeaturetitle"
                                                required>
                                            </div>
                                            <div class="col-lg-6">
                                                <label for="" class="text-dark"> Desc </label>
                                                <textarea name="desc" id="advfeaturedesc" class="form-control advfeaturedesc"></textarea>
                                            </div>
                                            <div class="col-lg-2">
                                                <label for="" class="text-dark"> Icon </label>
                                                <input type="text" name="icon"  id="advfeatureicon" class="form-control advfeatureicon">
                                                <a href="https://fontawesome.com/icons" target="_blank">View Icon
                                                    List</a>
                                            </div>
                                            <div class="col-lg-1">
                                                <button id="addadvfeature" class="btn btn-primary mt-3 addadvfeature">ADD</button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                                <div id="sortadvfeature" class="row showadvfeature">
                                    @foreach ($advfts as $advfeature)
                                        <div class="col-lg-3">
                                            <div class="card shadow advfeaturedata" id="{{ $advfeature->id }}">
                                                <div class="card-header">
                                                    <a
                                                        href="{{ url('admin/dedicated/delete-feature/' . $advfeature->id . '/' . $slug) }}">
                                                        <button data-id="{{ $advfeature->id }}"  data-slug="{{ $slug }}" id="deleteadvfeaturebtn" class="btn btn-danger deleteadvfeaturebtn"><i
                                                            class="fa fa-trash"></i></button>
                                                    </a>
                                                    <a href="# {{ $advfeature->id }}"><button
                                                        data-id="{{$advfeature->id}}" class="btn btn-primary updadvfeaturebtn"><i
                                                                class="fas fa-edit"></i></button></a>
                                                    {{-- POPUP --}}
                                                    <div id=" {{ $advfeature->id }}" class="popup-container">
                                                        <div class="popup-content">
                                                            <a href="#" class="close">&times;</a>
                                                            <form
                                                                method="post" enctype="multipart/form-data"
                                                                id="post-form" data-id="cid">
                                                                <input type="hidden" id="cid"
                                                                    class="cid" value="{{ $advfeature->id }}"
                                                                    name="cid">
                                                                @csrf
                                                                <input type="hidden" name="slug" class="slug"
                                                                    value="{{ $slug ?? '' }}">
                                                                <div class="card p-2">
                                                                    <h3>UPDATE ADVANCE FEATURE</h3>
                                                                    <div class="row">
                                                                        <div class="col-lg-3">
                                                                            <label for=""
                                                                                class="text-dark"> Title
                                                                            </label>
                                                                            <input type="text" name="title"
                                                                                id="updatetitle" class="form-control updatetitle" 
                                                                                value="{{ $advfeature->title ?? '' }}"
                                                                                required>
                                                                        </div>
                                                                        <div class="col-lg-6">
                                                                            <label for=""
                                                                                class="text-dark"> Desc
                                                                            </label>
                                                                            <textarea type="text" name="desc" id="updatedesc" class="form-control updatedesc editor">{{ $advfeature->desc ?? '' }}</textarea>
                                                                        </div>
                                                                        <div class="col-lg-3">
                                                                            <label for=""
                                                                                class="text-dark"> Icon
                                                                            </label>
                                                                            <input type="text" name="icon"
                                                                                id="updateicon" class="form-control updateicon" 
                                                                                value="{{ $advfeature->icon }}">
                                                                                
                                                                                <a href="https://fontawesome.com/icons"
                                                                                target="_blank">View Icon List</a>
                                                                        </div>
                                                                        <div class="col-lg-5">
                                                                            <button id="updateadvfeaturebtn" data-id="{{ $advfeature->id }}"  class="btn btn-primary mt-3 updateadvfeaturebtn">Update</button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                    {{-- End popup --}}
                                                </div>
                                                <div class="card-body">
                                                    <h4 class="text-center"><?php echo $advfeature->icon; ?></h4>
                                                    <h3>{{ $advfeature->title ?? '' }}</h3>
                                                    <p>{{ $advfeature->desc ?? '' }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- MIGRATION --}}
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
                        <div id="collapseMigration" class="collapse" aria-labelledby="headingMigration"
                            data-parent="#accordionExample">
                            <div class="card-body">
                                <form id="addMigrationForm" method="post"
                                    enctype="multipart/form-data" data-id="cid">
                                    <input type="hidden" id="cid" class="cid" value="0"
                                        name="cid">
                                    <input type="hidden" class="slug" name="slug" value="{{ $slug ?? '' }}">
                                    @csrf
                                    <div class="card p-2">
                                        <h3>ADD MIGRATION CARD</h3>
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
                                <div class="row showMigration" id="sortmigration">
                                    @foreach ($migration as $mig)
                                        <div class="col-lg-3">
                                            <div class="card shadow migrationdata" id="{{ $mig->id }}">
                                                <div class="card-header">
                                                    <a
                                                        href="{{ url('admin/dedicated/delete-dedicated-migration/' . $mig->id . '/' . $slug) }}"><button
                                                        data-id=" {{ $mig->id }}"  data-slug="{{$slug}}" id="deletemigbtn" class="btn btn-danger deletemigbtn"><i
                                                            class="fa fa-trash"></i></button>
                                                            </a>
                                                    <a href="# {{ $mig->id }}"><button
                                                        data-id=" {{ $mig->id }}" class="btn btn-primary updamigbtn" id=""><i
                                                                class="fas fa-edit"></i></button></a>
                                                    {{-- POPUP --}}
                                                    <div id=" {{ $mig->id }}" class="popup-container">
                                                        <div class="popup-content">
                                                            <a href="#" class="close">&times;</a>
                                                            <form id="updateMigrationForm" class="updateMigrationForm"
                                                                method="post" enctype="multipart/form-data"
                                                                data-id="cid">
                                                                <input type="hidden" id="cid"
                                                                    class="cid" value="{{ $mig->id }}"
                                                                    name="cid">
                                                                <input type="hidden" id="old_pic"
                                                                    class="old_pic"
                                                                    value="{{ $mig->pic }}"
                                                                    name="old_pic">
                                                                @csrf
                                                                <input type="hidden" name="slug" class="slug"
                                                                    value="{{ $slug ?? '' }}">
                                                                <div class="card p-2">
                                                                    <h3>UPDATE MIGRATION</h3>
                                                                    <div class="row">
                                                                        <div class="col-lg-6">
                                                                            <label for=""
                                                                                class="text-dark">Default Title
                                                                            </label>
                                                                            <input type="text" name="title"
                                                                                id="updatetitle" class="form-control updatetitle"
                                                                                value="{{ $mig->title ?? '' }}"
                                                                                required>
                                                                        </div>
                                                                        <div class="col-lg-6">
                                                                            <label for=""
                                                                                class="text-dark">Orange Title
                                                                            </label>
                                                                            <input type="text"
                                                                                name="orange_title"
                                                                                id="updatesubtitle" class="form-control updatesubtitle"
                                                                                value="{{ $mig->orange_title ?? '' }}"
                                                                                required>
                                                                        </div>
                                                                        <div class="col-lg-6">
                                                                            <label for=""
                                                                                class="text-dark"> Upload
                                                                                Image </label>
                                                                            <input type="file" name="pic"
                                                                                id="updatepic" class="form-control updatepic">
                                                                            <img src="{{ asset('web/images/dedicated/' . $mig->pic) }}"
                                                                                alt="#" width="100">
                                                                        </div>
                                                                        <div class="col-lg-6">
                                                                            <label for=""
                                                                                class=" text-dark">
                                                                                Description </label>
                                                                            <textarea name="desc" id="updatedesc" class="form-control updatedesc editor">{{ $mig->desc ?? '' }}</textarea>
                                                                        </div>
                                                                        <div class="col-lg-6">
                                                                            <label for=""
                                                                                class="text-dark"> Link </label>
                                                                            <input type="text" name="link"
                                                                                id="updatelink" class="form-control updatelink"
                                                                                value="{{ $mig->link ?? '' }}">
                                                                        </div>
                                                                        <div class="col-lg-1">
                                                                            <button id="updatemigbtn" data-id="{{ $mig->id }}"  class="btn btn-primary mt-3 updatemigbtn">Update</button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                    {{-- End popup --}}
                                                </div>
                                                <div class="card-body">
                                                    <img src="{{ asset('web/images/dedicated/' . $mig->pic) }}"
                                                        alt="#" width="100">
                                                    <h4 class="text-center"></h4>
                                                    <h3>{{ $mig->title ?? '' }}</h3>
                                                    <h5>{{ $mig->orange_title ?? '' }}</h5>
                                                    <ul>
                                                        <li>{{ $mig->desc ?? '' }}</li>
                                                    </ul>
                                                    <p>{{ $mig->link ?? '' }}</p>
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
                                            <label for="" class="text-dark">Default Title ( Name is taken
                                                automatically ..ex:
                                                Linux)</label>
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
                                        <div class="col-lg-4">
                                            <div class="card shadow featuredata" id="{{ $feature->id }}">
                                                <div class="card-header">
                                                    <a
                                                        href="{{ url('admin/dedicated/delete-feature/' . $feature->id . '/' . $slug) }}">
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
                                                                                target="_blank">View Icon List</a>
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
                    {{-- TECHNOLOGY BEHIND  --}}
                    <div class="card shadow">
                        <div class="card-header" id="headingThree">
                            <h5 class="mb-0">
                                <button class="btn btn-link collapsed" type="button" data-toggle="collapse"
                                    data-target="#collapseEight" aria-expanded="false" aria-controls="collapseEight">
                                    TECHNOLOGY BEHIND
                                </button>
                            </h5>
                        </div>
                        <div id="collapseEight" class="collapse" aria-labelledby="headingThree"
                            data-parent="#accordionExample">
                            <div class="card-body">
                                <div id="techdata" class="techdata">
                                    <form id="updateTechForm"
                                        method="post">
                                        @csrf
                                        <input type="hidden" name="slug" class="slug" value="{{ $slug ?? '' }}">
                                        <div class="card p-2 showtechdata">
                                            <label for="" class="text-dark">Default Title </label>
                                            <input type="text" name="title" class="form-control"
                                                value="{{ $single->tech_spec_title ?? '' }}">
                                
                                            <label for="" class="text-dark">Orange Title</label>
                                            <input type="text" name="orange_title" class="form-control"
                                                value="{{ $single->tech_spec_orange_title ?? '' }}">
                                
                                            <label for="" class="text-dark"> Description</label>
                                            <textarea name="desc" class="form-control editor">{{ $single->tech_spec_desc ?? '' }}</textarea>
                                
                                            <button class="btn btn-primary mt-3">Update</button>
                                        </div>
                                    </form>
                                </div>
                                <div class="row ">
                                    <div class="col-lg-6">
                                        <form id="addtechForm" class="addtechForm"
                                            method="post" data-id="cid">
                                            <input type="hidden" id="cid" class="cid" value="0"
                                                name="cid">
                                            @csrf
                                            <input type="hidden" class="cid" name="slug" value="{{ $slug ?? '' }}">
                                            <div class="card p-2">
                                                <h3>ADD TECHNOLOGY BEHIND CARD TITLE</h3>
                                                <div class="row">
                                                    <div class="col-lg-8">
                                                        <label for="" class="text-dark"> Title </label>
                                                        <input type="text" name="title" id="techtitle"
                                                        class="form-control techtitle"
                                                            required>
                                                    </div>
                                                    <div class="col-lg-4">
                                                        <label for="" class="text-dark"> Icon </label>
                                                        <input type="text" name="icon" id="techicon"
                                                        class="form-control techicon"
                                                            class="form-control">
                                                        <a href="https://fontawesome.com/icons" target="_blank">View Icon List</a>
                                                    </div>
                                                    <div class="col-lg-1">
                                                        <button id="addtech" class="btn btn-primary mt-3 addtech">ADD</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="col-lg-6">
                                        <h3>ADD TECHNOLOGY BEHIND CARD</h3>
                                        <form
                                            method="post" data-id="cid">
                                            <input type="hidden" id="cid" class="cid" value="0"
                                                name="cid">
                                            @csrf
                                            <input type="hidden" name="slug" class="slug" value="{{ $slug ?? '' }}">
                                            <label for="" class="text-dark"> Select Card </label>
                                            <select name="card_id" class="form-control tech_id selecttehcard" id="selecttehcard">
                                                @foreach ($technicals as $tech)
                                                    <option value="{{ $tech->id ?? '' }}">
                                                        {{ $tech->title ?? '' }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <input type="text" name="list" class="form-control techlist"
                                                placeholder="list item...">
                                            <button id="addtechlist" class="btn btn-primary mt-3 addtechlist">ADD</button>
                                
                                        </form>
                                    </div>
                                </div>
                                <div class="row showtech" id="sorttechnical">
                                    @foreach ($technicals as $technical)
                                        <div class="col-lg-3">
                                            <div class="card shadow technicaldata" id="{{ $technical->id }}">
                                                <div class="card-header">
                                                    <a href="{{ url('admin/dedicated/delete-technical/' . $technical->id . '/' . $slug) }}"
                                                    >
                                                        <button  data-id="{{$technical->id}}"  data-slug="{{$slug}}" id="deletetechbtn" class="btn btn-danger deletetechbtn"><i
                                                                class="fa fa-trash"></i></button>
                                                    </a>
                                                    <a href="# {{ $technical->id }}"><button
                                                        data-id="{{$technical->id}}" class="btn btn-primary updbtn"><i
                                                                class="fas fa-edit"></i></button></a>
                                                    {{-- POPUP --}}
                                                    <div id=" {{ $technical->id }}" class="popup-container">
                                                        <div class="popup-content">
                                                            <a href="#" class="close">&times;</a>
                                                            <form id="updateTechnicalForm" class="updateTechnicalForm"
                                                                method="post" enctype="multipart/form-data"
                                                                id="post-form" data-id="cid">
                                                                <input type="hidden" id="cid"
                                                                    class="cid" value="{{ $technical->id }}"
                                                                    name="cid">
                                                                @csrf
                                                                <input type="hidden" name="slug" class="slug"
                                                                    value="{{ $slug ?? '' }}">
                                                                <div class="card p-2">
                                                                    <h3>UPDATE TECHNOLOGY BEHIND</h3>
                                                                    <div class="row">
                                                                        <div class="col-lg-8">
                                                                            <label for=""
                                                                                class="text-dark"> Title
                                                                            </label>
                                                                            <input type="text" name="title"
                                                                                id="updatetitle" class="form-control updatetitle"
                                                                                value="{{ $technical->title ?? '' }}"
                                                                                required>
                                                                        </div>
                                                                        <div class="col-lg-4">
                                                                            <label for=""
                                                                                class="text-dark"> Icon
                                                                            </label>
                                                                            <input type="text" name="icon"
                                                                                value="{{ $technical->icon }}"
                                                                                id="updateicon" class="form-control updateicon">
                                                                        </div>
                                                                        <div class="col-lg-1">
                                                                            <button  id="updatetechbtn" data-id="{{ $technical->id }}"  class="btn btn-primary mt-3 updatetechbtn">Update</button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </form>
                                
                                                        </div>
                                                    </div>
                                                    {{-- End popup --}}
                                                </div>
                                                <div class="card-body">
                                                    <h4 class="text-center"><?php echo $technical->icon; ?></h4>
                                                    <h3>{{ $technical->title ?? '' }}</h3>
                                                    <div class="showtechlist-{{ $technical->id }}" id="showtechlist">
                                                        @foreach ($technical->techlist as $item)
                                                            <div class="listtechdata mt-2" data-id="{{ $item->id }}" data-tech-id="{{ $technical->id }}">
                                                
                                                                {{-- @dd($item->title_id); --}}
                                                                <p class="mb-2">{{ $item->list ?? '' }} </p>
                                                                <button data-id="{{ $item->id }}"  data-slug="{{$slug}}" id="deletetechlistbtn" class="btn btn-danger deletetechlistbtn"><i
                                                                    class="fa fa-trash"></i></button>
                                                                <a href="#{{ $item->id }}"><button
                                                                    class="btn btn-primary updtechlistbtn"><i
                                                                            class="fas fa-edit"></i></button></a>
                                                                {{-- POPUP for list --}}
                                                                <div id="{{ $item->id }}" class="popup-container">
                                                                    <div class="popup-content">
                                                                        <a href="#" class="close">&times;</a>
                                                                        <div class="col-lg-6">
                                                                            <h3>Update Technical Card List Items</h3>
                                                                            <form
                                                                                method="post" data-id="cid">
                                                                                <input type="hidden" id="cid"
                                                                                    class="cid"
                                                                                    value="{{ $item->id }}"
                                                                                    name="cid">
                                                                                <input type="hidden" id="title_id"
                                                                                    class="title_id"
                                                                                    value="{{ $item->title_id }}"
                                                                                    name="title_id">
                                                                                @csrf
                                                                                <input type="hidden" name="slug" class="slug"
                                                                                    value="{{ $slug ?? '' }}">
                                
                                
                                                                                <input type="text" name="list"
                                                                                    id="updatetechlist" class="form-control updatetechlist"
                                                                                    value="{{ $item->list ?? '' }}">
                                                                                <button id="updatetechlistbtn" data-id="{{ $item->id }}"  class="btn btn-primary mt-3 updatetechlistbtn">Update</button>
                                                                            </form>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                {{-- End popup --}}
                                                            </div>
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
                    {{-- DATA SECURITY --}}
                    <div class="card shadow">
                        <div class="card-header" id="headingFive">
                            <h5 class="mb-0">
                                <button class="btn btn-link collapsed" type="button" data-toggle="collapse"
                                    data-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
                                    DATA CENTER SECURITY
                                </button>
                            </h5>
                        </div>
                        <div id="collapseFive" class="collapse" aria-labelledby="headingFive"
                            data-parent="#accordionExample">
                            <div class="card-body">
                                <div class="securitydata" id="securitydata">
                                    <form id="updateSecurityForm"
                                        method="post">
                                        @csrf
                                        <input type="hidden" name="slug" class="slug" value="{{ $slug ?? '' }}">
                                        <div class="card p-2 showsecuritydata">
                                            <label for="" class="text-dark">Default Title </label>
                                            <input type="text" name="title" id ="title" class="form-control title"
                                                value="{{ $single->addon_title ?? '' }}">
                                
                                            <label for="" class="text-dark">Orange Title</label>
                                            <input type="text" name="orange_title" id ="orange_title" class="form-control orange_title"
                                                value="{{ $single->addon_orange_title ?? '' }}">
                                
                                            <label for="" class="text-dark"> <b>Sub Title</b> </label>
                                            <textarea name="desc" id ="desc" class="form-control desc">{{ $single->addon_desc ?? '' }}</textarea>
                                
                                            <button class="btn btn-primary mt-3">Update</button>
                                        </div>
                                    </form>
                                </div>
                                <form id="addServerForm" method="post"
                                    enctype="multipart/form-data" data-id="cid">
                                    <input type="hidden" id="cid" class="cid" value="0"
                                        name="cid">
                                    @csrf
                                    <input type="hidden" class="slug" name="slug" value="{{ $slug ?? '' }}">
                                    <div class="card p-2">
                                        <h3>ADD DATA CENTER SECURITY CARD</h3>
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <label for="" class="text-dark"> Title </label>
                                                <input type="text" name="title" id="title" class="form-control title"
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
                                <div class="row showaddon" id="sortaddon">
                                    @foreach ($addons as $key => $addon)
                                        <div class="col-lg-4">
                                            <div class="card shadow addondata" id="{{ $addon->id }}">
                                                <div class="card-header">
                                                    <a
                                                        href="{{ url('admin/dedicated/delete-feature/' . $addon->id . '/' . $slug) }}">
                                                        <button data-id="{{$addon->id}}"  data-slug="{{ $slug }}" id="deleteaddonbtn" class="btn btn-danger deleteaddonbtn"><i
                                                                class="fa fa-trash"></i></button>
                                                    </a>
                                                    <a href="# {{ $addon->title }}"><button
                                                        data-id="{{ $addon->id }}" class="btn btn-primary updaddonbtn"><i
                                                                class="fas fa-edit"></i></button></a>
                                                    {{-- POPUP --}}
                                                    <div id=" {{ $addon->title }}" class="popup-container">
                                                        <div class="popup-content">
                                                            <a href="#" class="close">&times;</a>
                                                            <form id="updateServerForm" class="updateServerForm"
                                                                method="post" enctype="multipart/form-data"
                                                                id="post-form" data-id="cid">
                                                                <input type="hidden" id="cid"
                                                                    class="cid" value="{{ $addon->id }}"
                                                                    name="cid">
                                                                @csrf
                                                                <input type="hidden" name="slug" class="slug"
                                                                    value="{{ $slug ?? '' }}">
                                                                <div class="card p-2">
                                                                    <h3>UPDATE DATA CENTER SECURITY</h3>
                                                                    <div class="row">
                                                                        <div class="col-lg-6">
                                                                            <label for=""
                                                                                class="text-dark"> Title
                                                                            </label>
                                                                            <input type="text" name="title"
                                                                                id="updatetitle" class="form-control updatetitle"
                                                                                value="{{ $addon->title }}"
                                                                                required>
                                                                        </div>
                                                                        <div class="col-lg-12">
                                                                            <label for=""
                                                                                class=" text-dark">
                                                                                Description </label>
                                                                            <textarea name="desc" id="updatedesc" class="form-control updatedesc">{{ $addon->desc }}</textarea>
                                                                        </div>
                                                                        <div class="col-lg-1">
                                                                            <button id="updateaddonbtn" data-id="{{ $addon->id }}"  class="btn btn-primary mt-3 updateaddonbtn">Update</button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                    {{-- End popup --}}
                                                </div>
                                                <div class="card-body">
                                                    <h3>{{ $addon->title ?? '' }}</h3>
                                                    <p class="addondesc">{{ $addon->desc ?? '' }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- 24*7  --}}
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
                                                        href="{{ url('admin/reseller/delete-feature/' . $anytime->id . '/' . $slug) }}">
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
                url: "{{ route('sections.store-dedicateddata-order') }}",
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

    // For ADVANCE feature  data drag and drop
    $(function () {
        $("#sortadvfeature").sortable({
            connectWith: ".advfeaturedata",
            helper: "clone",
            zIndex: 999990,
            stop: function() {
                var selectedData = new Array();
                $('.advfeaturedata').each(function() {
                    selectedData.push($(this).attr("id"));
                });
                updateOrder(selectedData);
            }
        }).disableSelection();

        function updateOrder(data) {
            $.ajax({
                url: "{{ route('sections.store-dedicateddata-order') }}",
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
        var $tab_items = $(".advfeaturedata").droppable({
            accept: ".advfeaturedata",
            hoverClass: "ui-state-hover",
            drop: function(event, ui) {
                return false;
            }
        });
    });

    // For Migration data drag and drop
    $(function () {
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
                url: "{{ route('sections.store-dedicateddata-order') }}",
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
                url: "{{ route('sections.store-dedicateddata-order') }}",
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

    // For USE CASES data drag and drop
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
                url: "{{ route('sections.store-dedicateddata-order') }}",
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

    // For Addon data drag and drop
    $(function () {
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
                url: "{{ route('sections.store-dedicateddata-order') }}",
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
        var $tab_items = $(".addondata").droppable({
            accept: ".addondata",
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
                url: "{{ route('sections.store-dedicatedtechspecdata-order') }}",
                type: 'post',
                data: {
                    "_token": "{{ csrf_token() }}",
                    data_position: data
                },
                success: function() {
                    Swal.fire({
                        title: "",
                        text: "Technical Feature Data Order Updated successfully!",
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
                url: "{{ route('sections.store-dedicateddata-order') }}",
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
                url: "{{ route('sections.store-dedicateddata-order') }}",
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
@include('admin.dedicated.dedicated-script')
