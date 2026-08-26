<?php

use App\Http\Controllers\StaticController;
use App\Models\WebhostingFeature;

$features = StaticController::fetchAllContent(new WebhostingFeature(), 'FEATURE', $slug);
$supports = StaticController::fetchAllContent(new WebhostingFeature(), 'SUPPORT', $slug);
$anytimes = StaticController::fetchAllContent(new WebhostingFeature(), 'ANYTIME', $slug);
$includes = StaticController::fetchAllContent(new WebhostingFeature(), 'INCLUDE', $slug);
$benefitration = StaticController::fetchAllContent(new WebhostingFeature(), 'BENEFITRATION', $slug);
$about = StaticController::fetchAllContent(new WebhostingFeature(), 'ABOUT', $slug);
$benefits = StaticController::fetchAllContent(new WebhostingFeature(), 'BENEFITS', $slug);
$migration = StaticController::fetchAllContent(new WebhostingFeature(), 'MIGRATION', $slug);
$section_order = StaticController::fetchSectionOrder('WEB',$slug);
$seoData = StaticController::fetchAllContent(new WebhostingFeature(), 'SEO', $slug);
// dd($section_order);
$sliders = StaticController::fetchSliders('WEB', $slug);
$technicals = StaticController::getTechList('WEB', $slug);
$assurance = StaticController::VnetAssurancelist('WEBHOSTING', $slug);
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
            <h1 class="mb-5">WEB HOSTING | {{ $slug ?? '' }}</h1>

            <!-- <div id="sections-container">
                    <div id="sortable"> -->
                        <input type="hidden" name="slug" id="slugInput" value="{{ $slug ?? '' }}">
                        {{-- @foreach ($section_order as $order) --}}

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
                                        <input type="hidden" id="cid" class="cid" value="0" name="cid">
                                        <input type="hidden" class="slug" name="slug" value="{{ $slug ?? '' }}">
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
                                                        <button data-id="{{$seo->id}}"  data-slug="{{$slug}}" id="deleteseobtn" class="btn btn-danger deleteseobtn"><i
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
                                                                        <input type="hidden" class="slug" name="slug" value="{{ $slug ?? '' }}">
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
                                        <form method="post" id="addSliderForm" enctype="multipart/form-data"  data-id="cid">
                                            <input type="hidden" id="cid" class="cid" value="0" name="cid">
                                            @foreach ($sliders as $item)
                                                <input type="hidden" id="old_pic" class="old_pic" value="{{ $item->pic ?? '' }}" name="old_pic">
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
                                                    <div class="col-lg-6 mt-2">
                                                        <label>Color</label>
                                                        <input type="color" name="bg_color"
                                                            placeholder="Background Color ...." class="form-control bg_color"
                                                            value = "#fff5c0">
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
                                                    <div class="col-lg-6 mt-2">
                                                        <button id="addslider" class="btn btn-primary mt-3 addslider">ADD</button>
                                                    </div>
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
                                                    @if ($item->pic && $item->pic != "" && $item->pic != 'null' && $item->pic != null)
                                                        <img src="{{ asset('web/images/slider/' . $item->pic) }}" class="responsive" alt="" width="200">
                                                    @endif
                                                    <p class="slidertitle">Heading : {{ $item->title }}</p>
                                                    <p class="slidersubtitle">Sub Heading : {{ $item->subtitle }}</p>
                                                    <p class="sliderlink">Button Link : <a href="{{ $item->link }}"
                                                            target="_blank">{{ $item->link }}</a></p>
                                                    <h4 class="text-center"><?php echo $item->icon; ?></h4>
                                                    <div class="showsliderlist-{{ $item->id }}" id="showsliderlist">
                                                        @foreach ($item->Sliderlist as $data)
                                                            <div class="listdata" style="display: flex; gap: 10px;">
                                                                <p class="sliderlist">
                                                                    {{ $data->list }}
                                                                </p>
                                                                <a><button data-id="{{$data->id}}"  data-slug="{{$slug}}" id="deletesliderlistbtn" class="btn btn-danger deletesliderlistbtn"><i class="fa fa-trash"></i></button></a>
                                                                <a href="#{{ $data->id }}"><button class="btn btn-primary updsliderlistbtn" id=""><i class="fas fa-edit"></i></button></a>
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
                                                    <p class="sliderbgcolor">Text Position : {{ $item->text_position ?? ''}}</p>
                                                    <p class="sliderbgcolor">Title Color : {{ $item->title_color ?? ''}}</p>
                                                    <p class="sliderbgcolor">Sub-Title Color : {{ $item->sub_title_color ?? ''}}</p>
                                                    <p class="sliderbgcolor">List Color : {{ $item->list_color ?? ''}}</p>
                                                    @if ($item->slider_bg)
                                                        <p class="sliderbgcolor">Background Image : <a href="{{ asset('web/images/slider/' . $item->slider_bg) }}" target="_blank">View Here</a></p>
                                                    @endif
                                                    <a href="{{ url('admin/webhosting/delete-slider/' . $item->id  . '/' . $slug) }}">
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
                            <div class="card-header" id="headingEight">
                                <h5 class="mb-0">
                                    <button class="btn btn-link" type="button" data-toggle="collapse"
                                        data-target="#collapseEight" aria-expanded="false" aria-controls="collapseEight">
                                        ABOUT
                                    </button>
                                </h5>
                            </div>
                            <div id="collapseEight" class="collapse " aria-labelledby="headingEight"
                                data-parent="#accordionExample">
                                <div class="card-body">
                                    <form action="{{ url('admin/webhosting/update-banner') }}" method="post">
                                        @csrf
                                        <input type="hidden" name="slug" value="{{ $slug ?? '' }}">
                                        <div class="card p-2">
                                            <label for="" class="text-dark"> Title</label>
                                            <input type="text" name="title" class="form-control"
                                                value="{{ $single->banner_title ?? '' }}">
                                            <label for="" class="text-dark"> <b>Description</b> </label>
                                            <textarea name="desc" id="editor">{{ $single->banner_desc ?? '' }}</textarea>
                                            <button class="btn btn-primary mt-3" type="submit">Update</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div> --}}
                        <div class="card shadow ui-state-default sortsection" data-id="2">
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
                                    <form method="post" id="addAboutForm"
                                        data-id="cid" enctype="multipart/form-data">
                                        <input type="hidden" id="cid" class="cid" value="0"
                                            name="cid">
                                        @csrf
                                        <input type="hidden" class="slug" name="slug" value="{{ $slug ?? '' }}">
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
                                    <div class="row showabout" id="sortabout">
                                        @foreach ($about as $item)
                                            <div class="col-lg-4">
                                                <div class="card shadow aboutdata" id="{{ $item->id }}">
                                                    <div class="card-header">
                                                        <a
                                                            href="{{ url('admin/webhosting/delete-feature/' . $item->id . '/' . $slug) }}">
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
                                                                                    <img src="{{ asset('web/images/webhosting/' . $item->pic) }}"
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
                                                        <img src="{{ asset('web/images/webhosting/' . $item->pic) }}"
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
                        {{-- AFFORDABLE PRICING --}}
                        <div class="card shadow ui-state-default sortsection" data-id="3">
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
                                            <textarea name="desc" class="form-control desc editor">{{ $single->price_desc ?? '' }} </textarea>

                                            <button class="btn btn-primary mt-3">Update</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        {{-- VNET ASSURANCE --}}
                        <div class="card shadow ui-state-default sortsection" data-id="11">
                            <div class="card-header" id="headingAssure">
                                <h5 class="mb-0">
                                    <button class="btn btn-link collapsed" type="button" data-toggle="collapse"
                                        data-target="#collapseAssure" aria-expanded="false"
                                        aria-controls="collapseAssure">
                                        VNET ASSURANCE
                                    </button>
                                </h5>
                            </div>
                            <div id="collapseAssure" class="collapse" aria-labelledby="headingAssure"
                                data-parent="#accordionExample">
                                <div class="card-body assurancesdata" id="assurancesdata">
                                    <form id="updateAssuranceTitleForm"
                                        method="post">
                                        @csrf
                                        <input type="hidden" class="slug" name="slug" value="{{ $slug ?? '' }}">
                                        <div class="card p-2 showassurancedata">
                                            <label for="" class="text-dark">Default Title </label>
                                            <input type="text" name="title" class="form-control title"
                                                value="{{ $single->assurance_title ?? '' }}">

                                            <label for="" class="text-dark">Orange Title</label>
                                            <input type="text" name="orange_title" class="form-control orange_title"
                                                value="{{ $single->assurance_orange_title ?? '' }}">

                                            <label for="" class="text-dark"> <b>Sub Title</b> </label>
                                            <textarea name="desc" class="form-control editor desc">{{ $single->assurance_desc ?? '' }}</textarea>
                                            <label for="" class="text-dark">Get Started Button Link
                                            </label>
                                            <input type="text" name="link"
                                                value="{{ $single->link ?? '' }}" class="form-control link">
                                            <button class="btn btn-primary mt-3">Update</button>
                                            <div class="col-lg-6 mt-2">

                                            </div>
                                        </div>
                                    </form>

                                    <div class="row ">
                                        <div class="col-lg-6">
                                            <form id="addAssuranceForm"
                                                method="post" data-id="cid">
                                                <input type="hidden" id="cid" class="cid"
                                                    value="0" name="cid">
                                                <input type="hidden" name="slug" class="slug"
                                                    value="{{ $slug ?? '' }}">
                                                @csrf

                                                <div class="card p-2">
                                                    <h3>ADD VNET ASSURANCE TITLE</h3>
                                                    <div class="row">
                                                        <div class="col-lg-8">
                                                            <label for="" class="text-dark"> Title </label>
                                                            <input type="text" name="title"
                                                                class="form-control title">
                                                        </div>
                                                        <div class="col-lg-4">

                                                            <label for="" class="text-dark"> Icon </label>
                                                            <input type="text" name="icon"
                                                                class="form-control icon">
                                                            <a href="https://fontawesome.com/icons"
                                                                target="_blank">View Icon
                                                                List</a><br>
                                                        </div>

                                                        <div class="col-lg-1">
                                                            <button class="btn btn-primary mt-3">ADD</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                        <div class="col-lg-6">
                                            <h3>ADD VNET ASSURANCE CARD</h3>
                                            <form
                                                method="post" data-id="cid">
                                                <input type="hidden" id="cid" class="cid"
                                                    value="0" name="cid">
                                                <input type="hidden" name="slug" class="slug"
                                                    value="{{ $slug ?? '' }}">
                                                @csrf
                                                <label for="" class="text-dark"> Select Card </label>
                                                <select name="card_id" class="form-control assurancecard_id selectassurancetitle" id="selectassurancetitle">
                                                    @foreach ($assurance as $item)
                                                        <option value="{{ $item->id ?? '' }}">
                                                            {{ $item->title ?? '' }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <input type="text" name="list" class="form-control mt-2 assurancelist"
                                                placeholder="list item...">
                                                <button id="addassurancelist" class="btn btn-primary mt-3 addassurancelist">ADD</button>
                                            </form>
                                        </div>
                                    </div>
                                    <div class="row showassurance" id="sortassurance">
                                        @foreach ($assurance as $data)
                                            <div class="col-lg-3">
                                                <div class="card shadow assurancedata" id="{{ $data->id }}">
                                                    <div class="card-header">
                                                        <button data-id="{{$data->id}}"  data-slug="{{$slug}}" id="deleteassurancebtn" class="btn btn-danger deleteassurancebtn"><i
                                                            class="fa fa-trash"></i></button>
                                                        <a href="# {{ $data->id }}"><button
                                                            data-id="{{$data->id}}" class="btn btn-primary updassurancebtn" id=""><i
                                                                    class="fas fa-edit"></i></button></a>
                                                        {{-- POPUP --}}
                                                        <div id=" {{ $data->id }}" class="popup-container">
                                                            <div class="popup-content">
                                                                <a href="#" class="close">&times;</a>
                                                                <form id="updateAssuranceForm" class="updateAssuranceForm"
                                                                    method="post" data-id="cid">
                                                                    <input type="hidden" id="cid"
                                                                        class="cid" value="{{ $data->id }}"
                                                                        name="cid">
                                                                    <input type="hidden" name="slug" class="slug"
                                                                        value="{{ $slug ?? '' }}">
                                                                    @csrf

                                                                    <div class="card p-2">
                                                                        <h3>UPDATE VNET ASSURANCE TITLE</h3>
                                                                        <div class="row">
                                                                            <div class="col-lg-8">
                                                                                <label for=""
                                                                                    class="text-dark"> Title
                                                                                </label>
                                                                                <input type="text" name="title"
                                                                                id="updatetitle" class="form-control updatetitle"
                                                                                    value="{{ $data->title }}">
                                                                            </div>
                                                                            <div class="col-lg-4">
                                                                                <label for=""
                                                                                    class="text-dark"> Icon
                                                                                </label>
                                                                                <input type="text" name="icon"
                                                                                id="updateicon" class="form-control updateicon"
                                                                                    value="{{ $data->icon }}">
                                                                            </div>

                                                                            <div class="col-lg-1">
                                                                                <button id="updateassurancebtn" data-id="{{ $data->id }}"  class="btn btn-primary mt-3 updateassurancebtn">ADD</button>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </form>
                                                            </div>
                                                        </div>
                                                        {{-- End popup --}}
                                                    </div>
                                                    <div class="card-body">
                                                        <h4 class="text-center"><?php echo $data->icon; ?></h4>
                                                        <h3>{{ $data->title }}</h3>
                                                        <div class="showassurancelist-{{ $data->id }}" id="showassurancelist">
                                                            @foreach ($data->VnetAssurancelist as $item)
                                                                <div class="listdata">
                                                                    <p>
                                                                        {{ $item->list }}
                                                                    </p>
                                                                   <button data-id="{{$item->id}}"  data-slug="{{$slug}}" id="deleteassurancelistbtn" class="btn btn-danger deleteassurancelistbtn"><i
                                                                            class="fa fa-trash"></i></button>
                                                                    <a href="#{{ $item->id }}"><button
                                                                        class="btn btn-primary updassurancelistbtn" id=""><i
                                                                                class="fas fa-edit"></i></button></a>
                                                                    {{-- POPUP LIST --}}
                                                                    <div id="{{ $item->id }}" class="popup-container">
                                                                        <div class="popup-content">
                                                                            <a href="#" class="close">&times;</a>
                                                                            <form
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
                                                                                <input type="hidden" name="slug" class="slug"
                                                                                    value="{{ $slug ?? '' }}">
                                                                                @csrf

                                                                                <div class="card p-2">
                                                                                    <h3>UPDATE VNET ASSURANCE LIST</h3>
                                                                                    <div class="row">
                                                                                        <div class="col-lg-8">
                                                                                            <label for=""
                                                                                                class="text-dark">
                                                                                                list
                                                                                            </label>
                                                                                            <input type="text"
                                                                                                name="list"
                                                                                                id="updateasssurancelist" class="form-control updateasssurancelist"
                                                                                                value="{{ $item->list }}"
                                                                                                required>
                                                                                        </div>
                                                                                        <div class="col-lg-1">
                                                                                            <button id="updateassurancelistbtn" data-id="{{ $item->id }}"  class="btn btn-primary mt-3 updateassurancelistbtn">Update</button>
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
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- MIGRATION --}}
                        <div class="card shadow ui-state-default sortsection" data-id="9">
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
                                        @csrf
                                        <input type="hidden" name="slug" class="slug" value="{{ $slug ?? '' }}">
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
                                                    <label for="" class="text-dark"> Link </label>
                                                    <input type="text" name="link" class="form-control link">
                                                </div>
                                                <div class="col-lg-1">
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
                                                            href="{{ url('admin/webhosting/delete-migration/' . $mig->id . '/' . $slug) }}">
                                                            <button data-id=" {{ $mig->id }}"  data-slug="{{$slug}}" id="deletemigbtn" class="btn btn-danger deletemigbtn"><i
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
                                                                                <img src="{{ asset('web/images/webhosting/' . $mig->pic) }}"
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
                                                        <img src="{{ asset('web/images/webhosting/' . $mig->pic) }}"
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
                                        <form id="updateSupportForm"
                                            method="post">
                                            @csrf
                                            <input type="hidden" name="slug" class="slug" value="{{ $slug ?? '' }}">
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
                                    <form method="post"
                                        data-id="cid">
                                        <input type="hidden" id="cid" class="cid" value="0"
                                            name="cid">
                                        @csrf
                                        <input type="hidden" name="slug" class="slug" value="{{ $slug ?? '' }}">
                                        <div class="card p-2">
                                            <h3>ADD WHY WE CHOOSE VNET? CARD</h3>
                                            <div class="row">

                                                <div class="col-lg-6">
                                                    <label for="" class="text-dark"> Title </label>
                                                    <input type="text" id="supporttitle" name="title" class="form-control supporttitle"
                                                        required>
                                                </div>

                                                <div class="col-lg-6">
                                                    <label for="" class="text-dark"> Desc </label>
                                                    <textarea name="desc" id="supportdesc" class="form-control supportdesc"></textarea>
                                                </div>
                                                <div class="col-lg-6">
                                                    <a href="https://fontawesome.com/icons" target="_blank">View Icon
                                                        List</a><br>
                                                    <label for="" class="text-dark"> Icon </label>
                                                    <input type="text" id="supporticon" name="icon" class="form-control supporticon">
                                                </div>
                                                <div class="col-lg-6">
                                                    <button id="addsupport" class="btn btn-primary mt-3 addsupport">ADD</button>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                    <div class="row showsupport" id="sortsupport">
                                        @foreach ($supports as $support)
                                            <div class="col-lg-4">
                                                <div class="card shadow supportdata" id="{{ $support->id }}">
                                                    <div class="card-header">
                                                        <button data-id="{{ $support->id }}"  data-slug="{{ $slug }}" id="deletesupportbtn" class="btn btn-danger deletesupportbtn"><i
                                                                class="fa fa-trash"></i></button>
                                                        <a href="# {{ $support->id }}"><button
                                                            data-id="{{ $support->id }}" class="btn btn-primary updsupportbtn" id=""><i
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
                                                                        <h3>UPDATE ADD WHY WE CHOOSE VNET </h3>

                                                                        <div class="row">

                                                                            <div class="col-lg-6">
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
                                                                                <textarea name="desc" id="updatedesc" class="form-control updatedesc editor">{{ $support->desc ?? '' }}</textarea>
                                                                            </div>
                                                                            <div class="col-lg-6">
                                                                                <a href="https://fontawesome.com/icons"
                                                                                    target="_blank">View Icon
                                                                                    List</a><br>
                                                                                <label for=""
                                                                                    class="text-dark"> Icon
                                                                                </label>
                                                                                <input type="text" name="icon"
                                                                                id="updateicon" class="form-control updateicon"
                                                                                    value="{{ $support->icon }}">
                                                                            </div>
                                                                            <div class="col-lg-6">
                                                                                <button
                                                                                id="updatesupportbtn" data-id="{{ $support->id }}"  class="btn btn-primary mt-3 updatesupportbtn">Update</button>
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
                        {{-- FEATURE --}}
                        <div class="card shadow ui-state-default sortsection" data-id="5">
                            <div class="card-header" id="headingThree">
                                <h5 class="mb-0">
                                    <button class="btn btn-link collapsed" type="button" data-toggle="collapse"
                                        data-target="#collapseThree" aria-expanded="false"
                                        aria-controls="collapseThree">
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
                                                <textarea name="desc" id="desc" class="form-control desc editor">{{ $single->feature_desc ?? '' }}</textarea>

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
                                                <div class="col-lg-6">
                                                    <label for="" class="text-dark"> Title </label>
                                                    <input type="text" name="title"  id="featuretitle" class="form-control featuretitle"
                                                        required>
                                                </div>

                                                <div class="col-lg-6">
                                                    <label for="" class="text-dark"> Desc </label>
                                                    <textarea name="desc" id="featuredesc" class="form-control featuredesc"></textarea>
                                                </div>

                                                <div class="col-lg-6">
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
                                    <div class="row showfeature" id="sortfeature">
                                        @foreach ($features as $feature)
                                            <div class="col-lg-3">
                                                <div class="card shadow featuredata" id="{{ $feature->id }}">
                                                    <div class="card-header">
                                                        <a href="{{ url('admin/webhosting/delete-feature/' . $feature->id . '/' . $slug) }}">
                                                            <button data-id="{{ $feature->id }}"  data-slug="{{ $slug }}" id="deletefeaturebtn" class="btn btn-danger deletefeaturebtn"><i
                                                                    class="fa fa-trash"></i></button>
                                                        </a>
                                                        <a href="#{{ $feature->title }}"><button
                                                            data-id="{{$feature->id}}" class="btn btn-primary updfeaturebtn" id=""><i
                                                                    class="fas fa-edit"></i></button></a>
                                                        {{-- POPUP --}}
                                                        <div id="{{ $feature->title }}" class="popup-container">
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
                                                                        <a href="https://fontawesome.com/icons"
                                                                            target="_blank">View Icon List</a>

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
                                                                                <textarea name="desc" id="updatedesc" class="form-control updatedesc">{{ $feature->desc ?? '' }}</textarea>
                                                                            </div>
                                                                            <div class="col-lg-3">
                                                                                <label for=""
                                                                                    class="text-dark"> Icon
                                                                                </label>
                                                                                <input type="text" name="icon"
                                                                                id="updateicon" class="form-control updateicon" 
                                                                                    value="{{ $feature->icon }}">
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
                        {{-- DATA CENTER SECURITY --}}
                        <div class="card shadow ui-state-default sortsection" data-id="6">
                            <div class="card-header" id="headingFive">
                                <h5 class="mb-0">
                                    <button class="btn btn-link collapsed" type="button" data-toggle="collapse"
                                        data-target="#collapseFive" aria-expanded="false"
                                        aria-controls="collapseFive">
                                        DATA CENTER SECURITY
                                    </button>
                                </h5>
                            </div>
                            <div id="collapseFive" class="collapse" aria-labelledby="headingFive"
                                data-parent="#accordionExample">
                                <div class="card-body">
                                    <div class="securitydata" id="securitydata">
                                    <!-- REF# <img src="{{ asset('admin/images/vps5.png') }}" class="responsive mb-3" width="300px"> -->
                                    <form id="updateSecurityForm"
                                        method="post">
                                        @csrf
                                        <input type="hidden" name="slug" class="slug" value="{{ $slug ?? '' }}">
                                        <div class="card p-2 showsecuritydata">
                                            <label for="" class="text-dark">Default Title </label>
                                            <input type="text" name="title" id ="title" class="form-control title"
                                                value="{{ $single->server_title ?? '' }}">

                                            <label for="" class="text-dark">Orange Title</label>
                                            <input type="text" name="orange_title" id ="orange_title" class="form-control orange_title"
                                                value="{{ $single->server_orange_title ?? '' }}">

                                            <label for="" class="text-dark"> <b>Sub Title</b> </label>
                                            <textarea name="desc" id ="desc" class="form-control desc editor">{{ $single->server_desc ?? '' }}</textarea>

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
                                    <div class="row showserver" id="sortdata">
                                        @foreach ($includes as $key => $inc)
                                            <div class="col-lg-3 data"  id="{{ $inc->id }}">
                                                <div class="card shadow">
                                                    <div class="card-header">
                                                        <a
                                                            href="{{ url('admin/webhosting/delete-feature/' . $inc->id . '/' . $slug) }}">
                                                            <button data-id="{{$inc->id}}"  data-slug="{{ $slug }}" id="deleteserverbtn" class="btn btn-danger deleteserverbtn"><i
                                                                    class="fa fa-trash"></i></button>
                                                        </a>
                                                        <a href="# {{ $inc->title }}"><button
                                                            data-id="{{ $inc->id }}" class="btn btn-primary updserverbtn"><i
                                                                    class="fas fa-edit"></i></button></a>
                                                        {{-- POPUP --}}
                                                        <div id=" {{ $inc->title }}" class="popup-container">
                                                            <div class="popup-content">
                                                                <a href="#" class="close">&times;</a>
                                                                <form id="updateServerForm" class="updateServerForm"
                                                                    method="post" enctype="multipart/form-data"
                                                                    id="post-form" data-id="cid">
                                                                    <input type="hidden" id="cid"
                                                                        class="cid" value="{{ $inc->id }}"
                                                                        name="cid">
                                                                    <input type="hidden" id="old_pic"
                                                                        class="old_pic" value="{{ $inc->pic ?? '' }}"
                                                                        name="old_pic">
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
                                                                                    value="{{ $inc->title }}"
                                                                                    required>
                                                                            </div>
                                                                            <div class="col-lg-6">
                                                                                <label for=""
                                                                                    class="text-dark"> Upload
                                                                                    Image </label>
                                                                                <input type="file" name="pic"
                                                                                id="updatepic" class="form-control updatepic">
                                                                                <img src="{{ asset('web/images/webhosting/' . $inc->pic) }}"
                                                                                    alt="#" width="100">
                                                                            </div>
                                                                            <div class="col-lg-12">
                                                                                <label for=""
                                                                                    class=" text-dark">
                                                                                    Description </label>
                                                                                <textarea name="desc" id="updatedesc" class="form-control updatedesc">{{ $inc->desc }}</textarea>
                                                                            </div>

                                                                            <div class="col-lg-1">
                                                                                <button id="updateserverbtn" data-id="{{ $inc->id }}"  class="btn btn-primary mt-3 updateserverbtn">Update</button>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </form>
                                                            </div>
                                                        </div>
                                                        {{-- End popup --}}
                                                    </div>
                                                    <div class="card-body">
                                                        <img src="{{ asset('web/images/webhosting/' . $inc->pic) }}"
                                                            alt="#" width="100">
                                                        <h4 class="text-center"></h4>
                                                        <h3>{{ $inc->title }}</h3>
                                                        <p class="serverdesc">{{ $inc->desc }}</p>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- TECHNICAL FEATURE --}}
                        <div class="card shadow ui-state-default sortsection" data-id="7">
                            <div class="card-header" id="headingTech">
                                <h5 class="mb-0">
                                    <button class="btn btn-link collapsed" type="button" data-toggle="collapse"
                                        data-target="#collapseTech" aria-expanded="false"
                                        aria-controls="collapseTech">
                                        TECHNICAL FEATURE
                                    </button>
                                </h5>
                            </div>
                            <div id="collapseTech" class="collapse" aria-labelledby="headingTech"
                                data-parent="#accordionExample">
                                <div class="card-body">
                                    <div class="techdata" id="techdata">
                                        <form id="updateTechForm" action="{{ url('admin/webhosting/update-tech-heading') }}" method="post">
                                            @csrf
                                            <input type="hidden" name="slug" value="{{ $slug ?? '' }}">
                                            <div class="card p-2 showtechdata">
                                                <label for="" class="text-dark">Default Title </label>
                                                <input type="text" name="title" id="title" class="form-control title"
                                                    value="{{ $single->tech_title ?? '' }}">

                                                <label for="" class="text-dark">Orange Title</label>
                                                <input type="text" name="orange_title"  id="orange_title" class="form-control orange_title"
                                                    value="{{ $single->tech_orange_title ?? '' }}">

                                                <label for="" class="text-dark"> <b>Sub Title</b> </label>
                                                <textarea name="desc" id="desc" class="form-control desc editor">{{ $single->tech_desc ?? '' }}</textarea>
                                                <button class="btn btn-primary mt-3">Update</button>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="row ">
                                        <div class="col-lg-6">
                                            <form
                                                method="post" data-id="cid" enctype="multipart/form-data">
                                                <input type="hidden" id="cid" class="cid" value="0"
                                                    name="cid">
                                                @csrf
                                                <input type="hidden" name="slug" class="slug" value="{{ $slug ?? '' }}">
                                                <div class="card p-2">
                                                    <h3>ADD TECHNICAL FEATURE TITLE</h3>
                                                    <div class="row">
                                                        <div class="col-lg-12">
                                                            <label for="" class="text-dark"> Title </label>
                                                            <input type="text" name="title" id="techtitle"
                                                                class="form-control techtitle">
                                                        </div>
                                                        {{-- <div class="col-lg-12">
                                                    <label for="" class="text-dark"> Select Image </label>
                                                    <input type="file" name="pic" class="form-control" required>
                                                </div> --}}
                                                        <div class="col-lg-1">
                                                            <button id="addtech" class="btn btn-primary mt-3 addtech">ADD Title</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                        <div class="col-lg-6">
                                            <h3>ADD TECHNICAL FEATURE CARD</h3>
                                            <form id="addTechListForm" class="addTechListForm"
                                                method="post" data-id="cid" enctype="multipart/form-data">
                                                <input type="hidden" id="cid" class="cid" value="0"
                                                    name="cid">
                                                @csrf
                                                <input type="hidden" name="tech_id" class="tech_id" value="0">
                                                <input type="hidden" name="slug" value="{{ $slug ?? '' }}">
                                                <label for="" class="text-dark"> Select Card </label>
                                                <select name="card_id" class="form-control selecttechcard" id="selecttechcard">
                                                    @foreach ($technicals as $tech)
                                                        <option value="{{ $tech->id ?? '' }}">
                                                            {{ $tech->title ?? '' }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <label for="" class="text-dark"> Add List </label>
                                                <input type="text" name="list" class="form-control"
                                                    placeholder="list item...">
                                                <label for="" class="text-dark"> Select Image </label>
                                                <input type="file" name="pic" class="form-control" required>
                                                <button class="btn btn-primary mt-3">ADD List</button>
                                            </form>
                                        </div>
                                    </div>
                                    <div class="row showtech" id="sorttechnical">
                                        @foreach ($technicals as $technical)
                                            <div class="col-lg-3">
                                                <div class="card shadow technicaldata" id="{{ $technical->id }}">
                                                    <div class="card-header">
                                                        <a href="{{ url('admin/webhosting/delete-technical/' . $technical->id . '/' . $slug) }}"
                                                           >
                                                        <button data-id="{{$technical->id}}"  data-slug="{{$slug}}" id="deletetechbtn" class="btn btn-danger deletetechbtn"><i
                                                                    class="fa fa-trash"></i></button>
                                                        </a>
                                                        <a href="# {{ $technical->id }}"><button
                                                            data-id="{{$technical->id}}" class="btn btn-primary updbtn"><i
                                                                    class="fas fa-edit"></i></button></a>
                                                        {{-- POPUP --}}
                                                        <div id=" {{ $technical->id }}" class="popup-container">
                                                            <div class="popup-content">
                                                                <a href="#" class="close">&times;</a>
                                                                <form
                                                                    method="post" data-id="cid"
                                                                    enctype="multipart/form-data">
                                                                    <input type="hidden" id="cid"
                                                                        class="cid" value="{{ $technical->id }}"
                                                                        name="cid">
                                                                    <input type="hidden" id="old_pic"
                                                                        class="old_pic"
                                                                        value="{{ $technical->pic }}"
                                                                        name="old_pic">
                                                                    @csrf
                                                                    <input type="hidden" name="slug" class="slug"
                                                                        value="{{ $slug ?? '' }}">
                                                                    <div class="card p-2">
                                                                        <h3>UPDATE TECHNICAL FEATURE TITLE</h3>
                                                                        <div class="row">
                                                                            <div class="col-lg-8">
                                                                                <label for=""
                                                                                    class="text-dark"> Title
                                                                                </label>
                                                                                <input type="text" name="title"
                                                                                    id="updatetitle" class="form-control updatetitle"
                                                                                    value="{{ $technical->title }}">
                                                                            </div>
                                                                            {{-- <div class="col-lg-12">
                                                                        <label for="" class="text-dark"> Select
                                                                            Image </label>
                                                                        <input type="file" name="pic"
                                                                            class="form-control" required>
                                                                    </div> --}}

                                                                            <div class="col-lg-1">
                                                                                <button id="updatetechbtn" data-id="{{ $technical->id }}"  class="btn btn-primary mt-3 updatetechbtn">ADD</button>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </form>
                                                            </div>
                                                        </div>
                                                        {{-- End popup --}}
                                                    </div>
                                                    <div class="card-body">

                                                        <h3>{{ $technical->title }}</h3>
                                                        <div class="showtechlist-{{ $technical->id }}" id="showtechlist">
                                                            @foreach ($technical->techlist as $item)
                                                            <div class="listtechdata" data-id="{{ $item->id }}" data-tech-id="{{ $technical->id }}">
                                                                <p class="mt-3 mb-2">
                                                                    {{ $item->list }}
                                                                </p>
                                                                <img class="mb-3" src="{{ asset('web/images/webhosting/' . $item->pic) }}"
                                                                alt="Proudct-pic" width="150" height="150">
                                                                <button data-id="{{ $item->id }}"  data-slug="{{$slug}}" id="deletetechlistbtn" class="btn btn-danger deletetechlistbtn"><i
                                                                    class="fa fa-trash"></i></button>
                                                                <a href="#{{ $item->list }}"><button
                                                                    class="btn btn-primary updtechlistbtn"><i
                                                                            class="fas fa-edit"></i></button></a>
                                                                {{-- POPUP LIST --}}
                                                                <div id="{{ $item->list }}" class="popup-container">
                                                                    <div class="popup-content">
                                                                        <a href="#" class="close">&times;</a>
                                                                        <form id="updateTechListForm" class="updateTechListForm"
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
                                                                            <input type="hidden" id="old_pic"
                                                                                class="old_pic"
                                                                                value="{{ $item->pic }}"
                                                                                name="old_pic">
                                                                            @csrf
                                                                            <input type="hidden" name="slug" class="slug"
                                                                                value="{{ $slug ?? '' }}">
                                                                            <div class="card p-2">
                                                                                <h3>UPDATE TECHNICAL FEATURE LIST</h3>
                                                                                <div class="row">
                                                                                    <div class="col-lg-8">
                                                                                        <label for=""
                                                                                            class="text-dark">
                                                                                            list
                                                                                        </label>
                                                                                        <input type="text"
                                                                                            name="list"
                                                                                            id="updatetechlist" class="form-control updatetechlist"
                                                                                            value="{{ $item->list }}"
                                                                                            required>
                                                                                        <label for=""
                                                                                            class="text-dark">
                                                                                            Select
                                                                                            Image </label>
                                                                                        <input type="file"
                                                                                            name="pic"
                                                                                            id="updatetechpic" class="form-control updatetechpic"
                                                                                            required><img
                                                                                            src="{{ asset('web/images/webhosting/' . $item->pic) }}"
                                                                                            alt="#" width="100">
                                                                                    </div>
                                                                                    <div class="col-lg-1">
                                                                                        <button id="updatetechlistbtn" data-id="{{ $item->id }}"  class="btn btn-primary mt-3 updatetechlistbtn">Update</button>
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
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                        {{-- <div class="showtechlist" id="showtechlist">
                                        <div class="testimage"></div>
                                        </div> --}}
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- BENEFITS   -->
                        <div class="card shadow ui-state-default sortsection" data-id="8">
                            <div class="card-header" id="headingBenefits">
                                <h5 class="mb-0">
                                    <button class="btn btn-link collapsed" type="button" data-toggle="collapse"
                                        data-target="#collapseBenefits" aria-expanded="false"
                                        aria-controls="collapseBenefits">
                                        BENEFITS
                                    </button>
                                </h5>
                            </div>

                            <div id="collapseBenefits" class="collapse" aria-labelledby="headingBenefits"
                                data-parent="#accordionExample">
                                <div class="card-body">
                                    <div class="Benefitsdata" id="Benefitsdata">
                                        <form id="updateBenefittitleForm"
                                            method="post">
                                            @csrf
                                            <input type="hidden" name="slug" class="slug" value="{{ $slug ?? '' }}">
                                            <div class="card p-2 showBenefitdata">
                                                <label for="" class="text-dark">Default Title </label>
                                                <input type="text" name="title" class="form-control title"
                                                    value="{{ $single->benefits_title ?? '' }}">

                                                <label for="" class="text-dark">Orange Title</label>
                                                <input type="text" name="orange_title" class="form-control orange_title"
                                                    value="{{ $single->benefits_orange_title ?? '' }}">

                                                <label for="" class="text-dark"> <b>Sub Title</b> </label>
                                                <textarea name="desc" class="form-control desc editor">{{ $single->benefits_desc ?? '' }}</textarea>
                                                <button class="btn btn-primary mt-3">Update</button>
                                            </div>
                                        </form>
                                    </div>
                                    <form id="addBenefitForm" method="post"
                                        enctype="multipart/form-data" data-id="cid">
                                        <input type="hidden" id="cid" class="cid" value="0"
                                            name="cid">
                                        <input type="hidden" name="slug" class="slug" value="{{ $slug ?? '' }}">
                                        @csrf
                                        <div class="card p-2">
                                            <h3>ADD BENEFITS CARD</h3>
                                            <div class="row">

                                                <div class="col-lg-6">
                                                    <label for="" class="text-dark"> Title </label>
                                                    <input type="text" name="title" id="title" class="form-control title">
                                                </div>
                                                <div class="col-lg-6">
                                                    <label for="" class="text-dark"> Description</label>
                                                    <textarea name="desc" id="desc" class="form-control desc"></textarea>
                                                </div>
                                                <div class="col-lg-6">
                                                    <label for="" class="text-dark"> Select Image </label>
                                                    <input type="file" name="pic" id="pic" class="form-control pic">
                                                </div>
                                                <div class="col-lg-6">
                                                    <label for="" class="text-dark">Button Link 1</label>
                                                    <input type="text" name="link" id="link" class="form-control link">
                                                </div>
                                                <div class="col-lg-6">
                                                    <label for="" class="text-dark">Button Link 2</label>
                                                    <input type="text" name="link_one" id="link_one" class="form-control link_one">
                                                </div>
                                                <div class="col-lg-2">
                                                    <button class="btn btn-primary mt-3">ADD</button>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                    <div class="row showbenefit" id="sortbenefit">
                                        @foreach ($benefits as $benefit)
                                            <div class="col-lg-4">
                                                <div class="card shadow benefitdata" id="{{ $benefit->id }}">
                                                    <div class="card-header">
                                                        <a
                                                            href="{{ url('admin/webhosting/delete-image-feature/' . $benefit->id . '/' . $slug) }}"><button
                                                            data-id="{{$benefit->id}}"  data-slug="{{$slug}}" id="deletebenefitbtn" class="btn btn-danger deletebenefitbtn"><i
                                                                    class="fa fa-trash"></i></button></a>
                                                        <a href="# {{ $benefit->id }}"><button
                                                            data-id="{{ $benefit->id }}" class="btn btn-primary updbenefitbtn"><i
                                                                    class="fas fa-edit"></i></button></a>
                                                        {{-- POPUP --}}
                                                        <div id=" {{ $benefit->id }}" class="popup-container">
                                                            <div class="popup-content">
                                                                <a href="#" class="close">&times;</a>
                                                                <form id="updateBenefitForm" class="updateBenefitForm"
                                                                    method="post" enctype="multipart/form-data"
                                                                    id="post-form" data-id="cid">
                                                                    <input type="hidden" name="slug" class="slug"
                                                                        value="{{ $slug ?? '' }}">
                                                                    <input type="hidden" id="cid"
                                                                        class="cid" value="{{ $benefit->id }}"
                                                                        name="cid">
                                                                    <input type="hidden" id="old_pic"
                                                                        class="old_pic"
                                                                        value="{{ $benefit->id }}"
                                                                        name="old_pic">
                                                                    @csrf
                                                                    <div class="card p-2">
                                                                        <h3>UPDATE BENEFITS</h3>
                                                                        <div class="row">
                                                                            <div class="col-lg-6">
                                                                                <label for=""
                                                                                    class="text-dark"> Title
                                                                                </label>
                                                                                <input type="text" name="title"
                                                                                    id="updatetitle" class="form-control updatetitle"
                                                                                    value="{{ $benefit->title }}"
                                                                                    required>
                                                                                <input type="hidden" id="old_pic"
                                                                                    class="old_pic"
                                                                                    value="{{ $benefit->pic }}"
                                                                                    name="old_pic">
                                                                            </div>
                                                                            <div class="col-lg-6">
                                                                                <label for=""
                                                                                    class="text-dark">
                                                                                    Description</label>
                                                                                <textarea name="desc" id="updatesubtitle" class="form-control updatesubtitle">{{ $benefit->desc }}</textarea>
                                                                            </div>
                                                                            <div class="col-lg-6">
                                                                                <label for=""
                                                                                    class="text-dark">Button
                                                                                    Link 1</label>
                                                                                <input type="text" name="link"
                                                                                    id="updatelink" class="form-control updatelink"
                                                                                    value="{{ $benefit->link }}">
                                                                            </div>
                                                                            <div class="col-lg-6">
                                                                                <label for=""
                                                                                    class="text-dark">Button
                                                                                    Link 2</label>
                                                                                <input type="text"
                                                                                    name="link_one"
                                                                                    id="updatelink_one" class="form-control updatelink_one"
                                                                                    value="{{ $benefit->link_one }}">
                                                                            </div>
                                                                            <div class="col-lg-6">
                                                                                <label for=""
                                                                                    class="text-dark"> Select
                                                                                    PNG
                                                                                    Image </label>
                                                                                <input type="file" name="pic"
                                                                                    id="updatepic" class="form-control updatepic">
                                                                                <img src="{{ asset('web/images/webhosting/' . $benefit->pic) }}"
                                                                                    alt="Proudct-pic" width="150"
                                                                                    height="150">
                                                                            </div>

                                                                            <div class="col-lg-1">
                                                                                <button
                                                                                id="updatebenefitbtn" data-id="{{ $benefit->id }}"  class="btn btn-primary mt-3 updatebenefitbtn">Update</button>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </form>
                                                            </div>
                                                        </div>
                                                        {{-- End popup --}}
                                                    </div>
                                                    <div class="card-body">
                                                        <img src="{{ asset('web/images/webhosting/' . $benefit->pic) }}"
                                                            alt="" width="150" height="150">
                                                        <h3>{{ $benefit->title }}</h3>
                                                        <p class="benefitdesc">{{ $benefit->desc }}</p>
                                                        <p class="benefitlink">{{ $benefit->link }}</p>
                                                        <p class="benefitlink_one">{{ $benefit->link_one }}</p>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- WHAT YOU GET --}}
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
                                    <div class="Anytimesdata" id="Anytimesdata">
                                        <form id="updateAnytimetitleForm"
                                            method="post">
                                            @csrf
                                            <input type="hidden" name="slug" class="slug" value="{{ $slug ?? '' }}">

                                            <div class="card p-2 showAnytimedata">
                                                <label for="" class="text-dark">Default Title </label>
                                                <input type="text" name="title" class="form-control"
                                                    value="{{ $single->support_title ?? '' }}">

                                                <label for="" class="text-dark">Orange Title</label>
                                                <input type="text" name="orange_title" class="form-control"
                                                    value="{{ $single->support_orange_title ?? '' }}">

                                                <label for="" class="text-dark"> <b>Description</b> </label>
                                                <textarea name="desc" class="form-control editor">{{ $single->support_desc ?? '' }}</textarea>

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
                                            <h3>ADD WHAT YOU GET CARD</h3>
                                            <div class="row">
                                                <div class="col-lg-6">
                                                    <label for="" class="text-dark"> Title </label>
                                                    <input type="text" name="title" id="anytimetitle" class="form-control anytimetitle"
                                                        required>
                                                </div>

                                                <div class="col-lg-6">
                                                    <label for="" class="text-dark"> Icon </label>
                                                    <input type="text" name="icon"  id="anytimeicon" class="form-control anytimeicon">
                                                    <a href="https://fontawesome.com/icons" target="_blank">View
                                                        Icon List</a>
                                                </div>
                                                <div class="col-lg-6">
                                                    <label for="" class="text-dark">Card Link</label>
                                                    <input type="text" name="link"  id="anytimelink" class="form-control anytimelink">
                                                </div>
                                                <div class="col-lg-1">
                                                    <button  id="addAnytime" class="btn btn-primary mt-3 addAnytime">ADD</button>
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
                                                            href="{{ url('admin/webhosting/delete-feature/' . $anytime->id . '/' . $slug) }}">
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
                                                                        <h3>UPDATE WHAT YOU GET</h3>
                                                                        <a href="https://fontawesome.com/icons"
                                                                            target="_blank">View Icon List</a>

                                                                        <div class="row">

                                                                            <div class="col-lg-6">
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
                                                                                    class="text-dark"> Icon
                                                                                </label>
                                                                                <input type="text" name="icon"
                                                                                    id="updateicon" class="form-control updateicon" 
                                                                                    value="{{ $anytime->icon }}">
                                                                            </div>
                                                                            <div class="col-lg-6">
                                                                                <label for=""
                                                                                    class="text-dark">Card
                                                                                    Link</label>
                                                                                <input type="text" name="link"
                                                                                    id="updatelink" class="form-control updatelink" 
                                                                                    value="{{ $anytime->link }}">
                                                                            </div>
                                                                            <div class="col-lg-3">
                                                                                <button
                                                                                id="updateanytimebtn" data-id="{{ $anytime->id }}"  class="btn btn-primary mt-3 updateanytimebtn">update</button>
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
                        {{-- @endforeach --}}
                    <!-- </div>
            </div> -->
        </div>
    </section>
</div>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script>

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
    /* Drag & drop section */
    $(function () {
        $("#sortable").sortable({
            connectWith: ".sortsection",
            helper: "clone",
            zIndex: 999990,
            stop: function(event, ui) {
                var selectedData = new Array();
                $('#sections-container .sortsection').each(function() {
                    selectedData.push($(this).attr("data-id"));
                });
                var selectId = ui.item.attr("data-id"); // Fetch data-id of the dropped item
                var slug = $('#slugInput').val();
                updateOrder(selectedData, selectId, slug);
            }
        }).disableSelection();


        function updateOrder(data,selectId,slug) {
            $.ajax({
                url: "{{ route('sections.store-order') }}",
                type: 'post',
                data: {
                    "_token": "{{ csrf_token() }}",
                    section_order: data,
                    selectId: selectId,
                    slug: slug,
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
        var $tab_items = $(".sortsection").droppable({
            accept: ".sortsection",
            hoverClass: "ui-state-hover",
            drop: function(event, ui) {
                return false;
            }
        });
    });

    // for security data drag and drop
    $(function () {
        $("#sortdata").sortable({
            connectWith: ".data",
            helper: "clone",
            zIndex: 999990,
            stop: function() {
                var selectedData = new Array();
                $('.data').each(function() {
                    selectedData.push($(this).attr("id"));
                });
                updateOrder(selectedData);
            }
        }).disableSelection();

        function updateOrder(data) {
            $.ajax({
                url: "{{ route('sections.store-data-order') }}",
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
        var $tab_items = $(".data").droppable({
            accept: ".data",
            hoverClass: "ui-state-hover",
            drop: function(event, ui) {
                return false;
            }
        });
    });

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
                url: "{{ route('sections.store-data-order') }}",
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

    // For why we choose vnet data drag and drop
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
                url: "{{ route('sections.store-data-order') }}",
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

    // For Technical Feature data drag and drop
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
                url: "{{ route('sections.store-techspecdata-order') }}",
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

    // For Benefits data drag and drop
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
                url: "{{ route('sections.store-data-order') }}",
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

    // For Migration data drag and drop
    $(function () {
        $("#sortmigration").sortable({
            connectWith: ".migrationdata",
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
                url: "{{ route('sections.store-data-order') }}",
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

    // For What you Get data drag and drop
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
                url: "{{ route('sections.store-data-order') }}",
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

    // For Assurance data drag and drop
    $(function () {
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
                url: "{{ route('sections.store-assurancedata-order') }}",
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
</script>

<script src="https://code.jquery.com/jquery-3.6.0.js"></script>
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>
@include('admin.include.footer')
@include('admin.webhosting.webhosting-script')