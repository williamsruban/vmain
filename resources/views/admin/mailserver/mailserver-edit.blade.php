<?php

use App\Http\Controllers\StaticController;
use App\Models\MailserverFeatures;

$sliders = StaticController::fetchSliders('MAILSERVER', $slug);
$products = StaticController::fetchAllContent(new MailserverFeatures(), 'PRODUCT', $slug);
$about = StaticController::fetchAllContent(new MailserverFeatures(), 'ABOUT', $slug);
$faq = StaticController::fetchAllContent(new MailserverFeatures(), 'FAQ', $slug);
$select_us = StaticController::fetchAllContent(new MailserverFeatures(), 'SUPPORT', $slug);
$features = StaticController::fetchAllContent(new MailserverFeatures(), 'FEATURE', $slug);
$advantage = StaticController::fetchAllContent(new MailserverFeatures(), 'ADVANTAGES', $slug);
$chat = StaticController::fetchAllContent(new MailserverFeatures(), 'CHAT', $slug);
$migration = StaticController::fetchAllContent(new MailserverFeatures(), 'MIGRATION', $slug);
$supports = StaticController::fetchAllContent(new MailserverFeatures(), 'SUPPORT', $slug);
$seoData = StaticController::fetchAllContent(new MailserverFeatures(), 'SEO', $slug);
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
<x-admin-header title="MAIL-SERVER EDIT" />
<meta name="csrf-token" content="{{ csrf_token() }}">
@include('admin.include.navbar')
@include('admin.include.sidebar')
<div class="main-content">
    <section class="section">
        <div class="accordion" id="accordionExample">
            <h1 class="mb-5">MAIL-SERVER | {{ $slug ?? '' }}</h1>
            <!-- <div id="sections-container">
                <div id="sortable"> -->

            {{-- FAQ --}}
            <div class="card shadow">
                <div class="card-header" id="headingFAQsec">
                    <h5 class="mb-0">
                        <button class="btn btn-link collapsed" type="button" data-toggle="collapse"
                            data-target="#collapseFAQ" aria-expanded="false" aria-controls="collapseFAQ">
                            FAQ
                        </button>
                    </h5>
                </div>
                <div id="collapseFAQ" class="collapse" aria-labelledby="headingFAQsec" data-parent="#accordionExample">
                    <div class="card-body">
                        <form id="addFAQForm" method="POST" action="{{ url('admin/mailserver/add-faq') }}"
                            data-id="cid" enctype="multipart/form-data">
                            <input type="hidden" id="cid" class="cid" value="0" name="cid">
                            @csrf
                            <input type="hidden" name="slug" class="slug" value="{{ $slug ?? '' }}">
                            <div class="card p-2">
                                <h3>ADD FAQ Image</h3>
                                <div class="row">
                                    <div class="col-lg-12">
                                        <label for="" class="text-dark"> Upload Image </label>
                                        <input type="file" name="pic" id="pic" class="form-control pic"
                                            required>
                                    </div>
                                    <div class="col-lg-12">
                                        <button type="submit" class="btn btn-primary mt-3">ADD</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                        <div id="sortfaq" class="row sortfaq">
                            @foreach ($faq as $item)
                                <div class="col-lg-4">
                                    <div class="card shadow faqdata" id="{{ $item->id }}">
                                        <div class="card-header">
                                            <a
                                                href="{{ url('admin/mailserver/delete-faq/' . $item->id . '/' . $slug) }}">
                                                <button data-id="{{ $item->id }}" data-slug="{{ $slug }}"
                                                    id="deletefaqbtn" class="btn btn-danger deletefaqbtn"><i
                                                        class="fa fa-trash"></i></button>
                                            </a>
                                            <a href="# {{ $item->id }}"><button data-id="{{ $item->id }}"
                                                    class="btn btn-primary updatefaqbtn" id=""><i
                                                        class="fas fa-edit"></i></button></a>
                                            {{-- POPUP --}}
                                            <div id=" {{ $item->id }}" class="popup-container">
                                                <div class="popup-content">
                                                    <a href="#" class="close">&times;</a>
                                                    <form id="updatefaqForm" class="updatefaqForm" method="post"
                                                        data-id="cid" enctype="multipart/form-data">
                                                        <input type="hidden" id="cid" class="cid"
                                                            value="{{ $item->id }}" name="cid">
                                                        <input type="hidden" id="old_pic" class="old_pic"
                                                            value="{{ $item->pic }}" name="old_pic">

                                                        @csrf
                                                        <input type="hidden" class="slug" name="slug"
                                                            value="{{ $slug ?? '' }}">
                                                        <div class="card p-2">
                                                            <h3>UPDATE FAQ</h3>
                                                            <div class="row">
                                                                <div class="row">
                                                                    <div class="col-lg-12">
                                                                        <label for="" class="text-dark">
                                                                            Upload Image </label>
                                                                        <input type="file" name="pic"
                                                                            id="updatepic"
                                                                            class="form-control updatepic">
                                                                        <img src="{{ asset('web/images/mailserver/' . $item->pic) }}"
                                                                            alt="#" width="100">
                                                                    </div>
                                                                    <div class="col-lg-12">
                                                                        <button id="updatefaqbtn"
                                                                            data-id="{{ $item->id }}"
                                                                            class="btn btn-primary mt-3 updatefaqbtn">UPDATE</button>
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
                                            <img src="{{ asset('web/images/mailserver/' . $item->pic) }}"
                                                alt="#" width="100">
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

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
                <div id="collapseSeo" class="collapse" aria-labelledby="headingSeo" data-parent="#accordionExample">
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
                                        <input type="text" name="title" id="title"
                                            class="form-control title" required>
                                    </div>
                                    <div class="col-lg-6">
                                        <label for="" class="text-dark"> Desc </label>
                                        <textarea name="desc" id="desc" class="form-control desc" required></textarea>
                                    </div>
                                    <div class="col-lg-6">
                                        <label for="" class="text-dark"> Keyword </label>
                                        <input type="text" name="keyword" id="keyword"
                                            class="form-control keyword" required>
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
                                            <a>
                                                <button data-id="{{ $seo->id }}"
                                                    data-slug="{{ $slug }}" id="deleteseobtn"
                                                    class="btn btn-danger deleteseobtn"><i
                                                        class="fa fa-trash"></i></button>
                                            </a>
                                            <a href="#{{ $seo->id }}"><button data-id="{{ $seo->id }}"
                                                    class="btn btn-primary updbtn"><i
                                                        class="fas fa-edit"></i></button></a>
                                            {{-- POPUP --}}
                                            <div id="{{ $seo->id }}" class="popup-container">
                                                <div class="popup-content">
                                                    <a href="#" class="close">&times;</a>
                                                    <form method="post" enctype="multipart/form-data" id="post-form"
                                                        data-id="cid">
                                                        <input type="hidden" id="cid" class="cid"
                                                            value="{{ $seo->id }}" name="cid">
                                                        <input type="hidden" name="slug" class="slug"
                                                            value="{{ $slug ?? '' }}">
                                                        @csrf
                                                        <div class="card p-2">
                                                            <h3>UPDATE SEO CARD</h3>
                                                            <div class="row">
                                                                <div class="col-lg-6">
                                                                    <label for="" class="text-dark"> Title
                                                                    </label>
                                                                    <input type="text" name="title"
                                                                        id="updatetitle"
                                                                        class="form-control updatetitle"
                                                                        value="{{ $seo->title ?? '' }}">
                                                                </div>
                                                                <div class="col-lg-6">
                                                                    <label for="" class="text-dark"> Desc
                                                                    </label>
                                                                    <textarea name="desc" id="updatedesc" class="form-control updatedesc">{{ $seo->desc ?? '' }}</textarea>
                                                                </div>
                                                                <div class="col-lg-6">
                                                                    <label for="" class="text-dark"> Keyword
                                                                    </label>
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
                    <div id="sortsliderdata" class="row showslider">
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
                                            href="{{ url('admin/mailserver/delete-slider/' . $item->id . '/' . $slug) }}">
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
            {{-- ABOUT --}}
            <div class="card shadow">
                <div class="card-header" id="headingAboutsec">
                    <h5 class="mb-0">
                        <button class="btn btn-link collapsed" type="button" data-toggle="collapse"
                            data-target="#collapseAboutsec" aria-expanded="false" aria-controls="collapseAboutsec">
                            ABOUT
                        </button>
                    </h5>
                </div>
                <div id="collapseAboutsec" class="collapse" aria-labelledby="headingAboutsec"
                    data-parent="#accordionExample">
                    <div class="card-body">
                        <form id="addAboutForm" method="post" data-id="cid" enctype="multipart/form-data">
                            <input type="hidden" id="cid" class="cid" value="0" name="cid">
                            @csrf
                            <input type="hidden" name="slug" class="slug" value="{{ $slug ?? '' }}">
                            <div class="card p-2">
                                <h3>ADD ABOUT CARD</h3>
                                <div class="row">
                                    <div class="col-lg-6">
                                        <label for="" class="text-dark">Default Title </label>
                                        <input type="text" name="title" class="form-control title" required>
                                    </div>
                                    <div class="col-lg-6">
                                        <label for="" class="text-dark">Orange Title </label>
                                        <input type="text" name="orange_title" class="form-control orange_title"
                                            required>
                                    </div>
                                    <div class="col-lg-6">
                                        <label for="" class="text-dark"> Upload Image </label>
                                        <input type="file" name="pic" class="form-control pic" required>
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
                                                href="{{ url('admin/mailserver/delete-feature/' . $item->id . '/' . $slug) }}">
                                                <button data-id="{{ $item->id }}"
                                                    data-slug="{{ $slug }}" id="deleteaboutbtn"
                                                    class="btn btn-danger deleteaboutbtn"><i
                                                        class="fa fa-trash"></i></button>
                                            </a>
                                            <a href="# {{ $item->id }}"><button data-id="{{ $item->id }}"
                                                    class="btn btn-primary updaboutbtn" id=""><i
                                                        class="fas fa-edit"></i></button></a>
                                            {{-- POPUP --}}
                                            <div id=" {{ $item->id }}" class="popup-container">
                                                <div class="popup-content">
                                                    <a href="#" class="close">&times;</a>
                                                    <form id="updateAboutForm" class="updateAboutForm" method="post"
                                                        data-id="cid" enctype="multipart/form-data">
                                                        <input type="hidden" id="cid" class="cid"
                                                            value="{{ $item->id }}" name="cid">
                                                        <input type="hidden" id="old_pic" class="old_pic"
                                                            value="{{ $item->pic }}" name="old_pic">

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
                                                                        <input type="text" name="title"
                                                                            id="updatetitle"
                                                                            class="form-control updatetitle"
                                                                            value="{{ $item->title }}" required>
                                                                    </div>
                                                                    <div class="col-lg-6">
                                                                        <label for="" class="text-dark">Orange
                                                                            Title
                                                                        </label>
                                                                        <input type="text" name="orange_title"
                                                                            id="updatesubtitle"
                                                                            class="form-control updatesubtitle"
                                                                            value="{{ $item->orange_title }}"
                                                                            required>
                                                                    </div>
                                                                    <div class="col-lg-6">
                                                                        <label for="" class="text-dark">
                                                                            Upload Image </label>
                                                                        <input type="file" name="pic"
                                                                            id="updatepic"
                                                                            class="form-control updatepic">
                                                                        <img src="{{ asset('web/images/mailserver/' . $item->pic) }}"
                                                                            alt="#" width="100">
                                                                    </div>
                                                                    <div class="col-lg-12">
                                                                        <label for="" class=" text-dark">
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
                                            <img src="{{ asset('web/images/mailserver/' . $item->pic) }}"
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
            {{-- WHAT YOU GET? --}}
            <div class="card shadow">
                <div class="card-header" id="headingService">
                    <h5 class="mb-0">
                        <button class="btn btn-link" type="button" data-toggle="collapse"
                            data-target="#collapseProduct" aria-expanded="false" aria-controls="collapseProduct">
                            WHAT YOU GET ?
                        </button>
                    </h5>
                </div>
                <div id="collapseProduct" class="collapse " aria-labelledby="headingService"
                    data-parent="#accordionExample">
                    <div class="card-body">
                        <form id="addProductForm" method="post" enctype="multipart/form-data" id="post-form"
                            data-id="cid">
                            <input type="hidden" id="cid" class="cid" value="0" name="cid">
                            @csrf
                            <input type="hidden" name="slug" class="slug" value="{{ $slug ?? '' }}">
                            <div class="card p-2">
                                <h3>Add Services</h3>
                                <div class="row">
                                    <div class="col-lg-6">
                                        <label for="" class="text-dark">Default Title </label>
                                        <input type="text" name="title" placeholder="Setvices Title..."
                                            id="title" class="form-control title">
                                    </div>
                                    <div class="col-lg-6">
                                        <label for="" class="text-dark">Orange Title </label>
                                        <input type="text" name="orange_title" id="orange_title"
                                            class="form-control orange_title" required>
                                    </div>
                                    <div class="col-lg-12">
                                        <label for="" class="text-dark"> List </label>
                                        <textarea class="form-control desc" name="desc" id="desc" placeholder="<ul><li></li></ul>"></textarea>
                                    </div>
                                    <div class="col-lg-12">
                                        <label for="" class="text-dark"> Upload Image : </label>
                                        <input type="file" name="pic" id="pic" class="form-control">
                                    </div>
                                    <button id="addproduct" class="btn btn-primary mt-3 addproduct">ADD</button>
                                </div>
                            </div>
                        </form>
                        <div class="row showproduct" id="sortproduct">
                            @foreach ($products as $item)
                                <div class="col-lg-4">
                                    <div class="card shadow productdata" id="{{ $item->id }}">
                                        <div class="card-header">
                                            <a
                                                href="{{ url('admin/mailserver/delete-what-you-get/' . $item->id . '/' . $slug) }}">
                                                <button data-id="{{ $item->id }}"
                                                    data-slug="{{ $slug }}" id="deleteproductbtn"
                                                    class="btn btn-danger deleteproductbtn"><i
                                                        class="fa fa-trash"></i></button>
                                            </a>
                                            <a href="# {{ $item->id }}"><button data-id="{{ $item->id }}"
                                                    class="btn btn-primary updbtn"><i
                                                        class="fas fa-edit"></i></button></a>
                                            {{-- POPUP --}}
                                            <div id=" {{ $item->id }}" class="popup-container">
                                                <div class="popup-content">
                                                    <a href="#" class="close">&times;</a>
                                                    <form id="updateProductForm" method="post"
                                                        enctype="multipart/form-data" id="post-form" data-id="cid">
                                                        <input type="hidden" id="cid" class="cid"
                                                            value="{{ $item->id }}" name="cid">
                                                        @csrf
                                                        <input type="hidden" name="slug" class="slug"
                                                            value="{{ $slug ?? '' }}">
                                                        <div class="card p-2">
                                                            <h3>UPDATE WHAT YOU GET ?</h3>
                                                            <div class="row">
                                                                <div class="col-lg-6">
                                                                    <label for="" class="text-dark">
                                                                        Default Title
                                                                    </label>
                                                                    <input type="text" name="title"
                                                                        value="{{ $item->title ?? '' }}"
                                                                        id="updatetitle"
                                                                        class="form-control updatetitle">
                                                                </div>
                                                                <div class="col-lg-6">
                                                                    <label for="" class="text-dark">Orange
                                                                        Title
                                                                    </label>
                                                                    <input type="text" name="orange_title"
                                                                        id="updateorange_title"
                                                                        class="form-control updateorange_title"
                                                                        value="{{ $item->orange_title }}">
                                                                </div>
                                                                <div class="col-lg-12">
                                                                    <label for="" class="text-dark">
                                                                        List
                                                                    </label>
                                                                    <textarea id="updatedesc" class="form-control updatedesc" name="desc">{{ $item->desc ?? '' }}</textarea>
                                                                </div>
                                                                <div class="col-lg-12">
                                                                    <label for="" class="text-dark"> Upload
                                                                        Image : </label>
                                                                    <input type="file" name="pic"
                                                                        id="pic" class="form-control">
                                                                    <input type="hidden" name="old_pic"
                                                                        id="old_pic" class="form-control"
                                                                        value="{{ $item->pic }}">
                                                                </div>
                                                                <div class="col-lg-12 mt-3">
                                                                    <img src="{{ asset('web/images/mailserver/' . $item->pic) }}"
                                                                        alt="upload Image"
                                                                        style="height: 50px; width:50px;">
                                                                </div>
                                                                <button id="updateproductbtn"
                                                                    data-id="{{ $item->id }}"
                                                                    class="btn btn-primary mt-3 updateproductbtn">Update</button>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                            {{-- End popup --}}

                                        </div>
                                        <div class="card-body">
                                            <img src="{{ asset('web/images/mailserver/' . $item->pic) }}"
                                                alt="Image" style="height: 50px; width:50px;">
                                            <h3>Title : {{ $item->title ?? '' }}</h3>
                                            <h3>{{ $item->orange_title ?? '' }}</h3>
                                            <ul>
                                                <li>{{ $item->desc ?? '' }}</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
            {{-- WHY CHOOSE US?  --}}
            <div class="card shadow">
                <div class="card-header" id="headingFour">
                    <h5 class="mb-0">
                        <button class="btn btn-link collapsed" type="button" data-toggle="collapse"
                            data-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                            WHY CHOOSE SECTION
                        </button>
                    </h5>
                </div>
                <div id="collapseFour" class="collapse" aria-labelledby="headingFour"
                    data-parent="#accordionExample">
                    <div class="card-body">
                        <div class="vnetdata" id="vnetdata">
                            <form method="post" id="updateVnetForm">
                                @csrf
                                <input type="hidden" name="slug" class="title" value="{{ $slug ?? '' }}">
                                <div class="card p-2 showvnet">
                                    <label for="" class="text-dark">Default Title</label>
                                    <input type="text" name="title" class="form-control title"
                                        value="{{ $single->why_vnet_title ?? '' }}">
                                    <label for="" class="text-dark">Orange Title</label>
                                    <input type="text" name="orange_title" class="form-control orange_title"
                                        value="{{ $single->why_vnet_orange_title ?? '' }}">
                                    <label for="" class="text-dark"> <b>Sub Title</b> </label>
                                    <textarea name="desc" class="form-control desc">{{ $single->why_vnet_desc ?? '' }} </textarea>

                                    <button class="btn btn-primary mt-3">Update</button>
                                </div>
                            </form>
                        </div>
                        <form id="addSelectusForm" method="post" enctype="multipart/form-data" data-id="cid">
                            <input type="hidden" id="cid" class="cid" value="0" name="cid">
                            @csrf
                            <input type="hidden" class="slug" name="slug" value="{{ $slug ?? '' }}">
                            <div class="card p-2">
                                <h3>ADD WHY CHOOSE US? CARD</h3>
                                <div class="row">

                                    <div class="col-lg-6">
                                        <label for="" class="text-dark"> Title </label>
                                        <input type="text" name="title" id="title"
                                            class="form-control title" required>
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
                        <div class="row showselectus" id="sortselectus">
                            @foreach ($select_us as $item)
                                <div class="col-lg-4">
                                    <div class="card shadow selectusdata" id="{{ $item->id }}">
                                        <div class="card-header">
                                            <a
                                                href="{{ url('admin/mailserver/delete-feature/' . $item->id . '/' . $slug) }}">
                                                <button data-id="{{ $item->id }}"
                                                    data-slug="{{ $slug }}" id="deleteselectusbtn"
                                                    class="btn btn-danger deleteselectusbtn"><i
                                                        class="fa fa-trash"></i></button>
                                            </a>
                                            <a href="# {{ $item->title }}"><button data-id="{{ $item->id }}"
                                                    class="btn btn-primary updselectusbtn"><i
                                                        class="fas fa-edit"></i></button></a>
                                            {{-- POPUP --}}
                                            <div id=" {{ $item->title }}" class="popup-container">
                                                <div class="popup-content">
                                                    <a href="#" class="close">&times;</a>
                                                    <form id="updateSelectusForm" class="updateSelectusForm"
                                                        method="post" enctype="multipart/form-data" id="post-form"
                                                        data-id="cid">
                                                        <input type="hidden" id="cid" class="cid"
                                                            value="{{ $item->id }}" name="cid">
                                                        <input type="hidden" id="old_pic" class="old_pic"
                                                            value="{{ $item->pic ?? '' }}" name="old_pic">
                                                        @csrf
                                                        <input type="hidden" name="slug" class="slug"
                                                            value="{{ $slug ?? '' }}">
                                                        <div class="card p-2">
                                                            <h3>UPDATEWHY CHOOSE US?</h3>
                                                            <div class="row">

                                                                <div class="col-lg-6">
                                                                    <label for="" class="text-dark"> Title
                                                                    </label>
                                                                    <input type="text" name="title"
                                                                        id="updatetitle"
                                                                        class="form-control updatetitle"
                                                                        value="{{ $item->title }}" required>
                                                                </div>
                                                                <div class="col-lg-6">
                                                                    <label for="" class="text-dark"> Upload
                                                                        Image </label>
                                                                    <input type="file" name="pic"
                                                                        id="updatepic" class="form-control updatepic">
                                                                    <img src="{{ asset('web/images/mailserver/' . $item->pic) }}"
                                                                        alt="#" width="100">
                                                                </div>
                                                                <div class="col-lg-12">
                                                                    <label for="" class=" text-dark">
                                                                        Description </label>
                                                                    <textarea name="desc" id="updatedesc" class="form-control updatedesc">{{ $item->desc }}</textarea>
                                                                </div>

                                                                <div class="col-lg-1">
                                                                    <button id="updateselectusbtn"
                                                                        data-id="{{ $item->id }}"
                                                                        class="btn btn-primary mt-3 updateselectusbtn">Update</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                            {{-- End popup --}}
                                        </div>
                                        <div class="card-body">
                                            <img src="{{ asset('web/images/mailserver/' . $item->pic) }}"
                                                alt="#" width="100">
                                            <h4 class="text-center"></h4>
                                            <h3>{{ $item->title }}</h3>
                                            <p class="selectusdesc">{{ $item->desc }}</p>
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
                                    <input type="text" name="orange_title" id="orange_title"
                                        class="form-control orange_title"
                                        value="{{ $single->feature_orange_title ?? '' }}">
                                    <label for="" class="text-dark"> <b>Sub Title</b> </label>
                                    <textarea name="desc" id="desc" class="form-control desc">{{ $single->feature_desc ?? '' }}</textarea>

                                    <button class="btn btn-primary mt-3">Update</button>
                                </div>
                            </form>
                        </div>
                        <form method="post" data-id="cid">
                            <input type="hidden" id="cid" class="cid" value="0" name="cid">
                            @csrf
                            <input type="hidden" name="slug" class="slug" value="{{ $slug ?? '' }}">
                            <div class="card p-2">
                                <h3>ADD FEATURE CARD</h3>

                                <div class="row">

                                    <div class="col-lg-3">
                                        <label for="" class="text-dark"> Title </label>
                                        <input type="text" name="title" id="featuretitle"
                                            class="form-control featuretitle" required>
                                    </div>

                                    <div class="col-lg-6">
                                        <label for="" class="text-dark"> Desc </label>
                                        <textarea name="desc" id="featuredesc" class="form-control featuredesc"></textarea>
                                    </div>
                                    <div class="col-lg-2">
                                        <label for="" class="text-dark"> Icon </label>
                                        <input type="text" name="icon" id="featureicon"
                                            class="form-control featureicon">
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
                                                href="{{ url('admin/mailserver/delete-feature/' . $feature->id . '/' . $slug) }}">
                                                <button data-id="{{ $feature->id }}"
                                                    data-slug="{{ $slug }}" id="deletefeaturebtn"
                                                    class="btn btn-danger deletefeaturebtn"><i
                                                        class="fa fa-trash"></i></button>
                                            </a>
                                            <a href="# {{ $feature->id }}"><button data-id="{{ $feature->id }}"
                                                    class="btn btn-primary updfeaturebtn"><i
                                                        class="fas fa-edit"></i></button></a>
                                            {{-- POPUP --}}
                                            <div id=" {{ $feature->id }}" class="popup-container">
                                                <div class="popup-content">
                                                    <a href="#" class="close">&times;</a>
                                                    <form method="post" enctype="multipart/form-data" id="post-form"
                                                        data-id="cid">
                                                        <input type="hidden" id="cid" class="cid"
                                                            value="{{ $feature->id }}" name="cid">
                                                        @csrf
                                                        <input type="hidden" name="slug" class="slug"
                                                            value="{{ $slug ?? '' }}">
                                                        <div class="card p-2">
                                                            <h3>UPDATE FEATURE</h3>
                                                            <div class="row">
                                                                <div class="col-lg-3">
                                                                    <label for="" class="text-dark"> Title
                                                                    </label>
                                                                    <input type="text" name="title"
                                                                        id="updatetitle"
                                                                        class="form-control updatetitle"
                                                                        value="{{ $feature->title ?? '' }}"
                                                                        required>
                                                                </div>
                                                                <div class="col-lg-6">
                                                                    <label for="" class="text-dark"> Desc
                                                                    </label>
                                                                    <textarea type="text" name="desc" id="updatedesc" class="form-control updatedesc editor">{{ $feature->desc ?? '' }}</textarea>
                                                                </div>
                                                                <div class="col-lg-3">
                                                                    <label for="" class="text-dark"> Icon
                                                                    </label>
                                                                    <input type="text" name="icon"
                                                                        id="updateicon"
                                                                        class="form-control updateicon"
                                                                        value="{{ $feature->icon }}">
                                                                    <a href="https://fontawesome.com/icons"
                                                                        arget="_blank">View Icon List</a>
                                                                </div>
                                                                <div class="col-lg-5">
                                                                    <button id="updatefeaturebtn"
                                                                        data-id="{{ $feature->id }}"
                                                                        class="btn btn-primary mt-3 updatefeaturebtn">Update</button>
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
            {{-- ADVANTAGES  --}}
            <div class="card shadow">
                <div class="card-header" id="headingAdvantage">
                    <h5 class="mb-0">
                        <button class="btn btn-link collapsed" type="button" data-toggle="collapse"
                            data-target="#collapseAdvantage" aria-expanded="false"
                            aria-controls="collapseAdvantage">
                            ADVANTAGES
                        </button>
                    </h5>
                </div>
                <div id="collapseAdvantage" class="collapse" aria-labelledby="headingAdvantage"
                    data-parent="#accordionExample">
                    <div class="card-body">
                        <div class="advantagesdata" id="advantagesdata">
                            <form method="post" id="updateAdvantagesForm">
                                @csrf
                                <input type="hidden" name="slug" class="title"
                                    value="{{ $slug ?? '' }}">
                                <div class="card p-2 showadvantages">
                                    <label for="" class="text-dark">Default Title</label>
                                    <input type="text" name="title" class="form-control title"
                                        value="{{ $single->advantage_title ?? '' }}">
                                    <label for="" class="text-dark">Orange Title</label>
                                    <input type="text" name="orange_title" class="form-control orange_title"
                                        value="{{ $single->advantage_orange_title ?? '' }}">
                                    <label for="" class="text-dark"> <b>Sub Title</b> </label>
                                    <textarea name="desc" class="form-control desc">{{ $single->advantage_desc ?? '' }} </textarea>

                                    <button class="btn btn-primary mt-3">Update</button>
                                </div>
                            </form>
                        </div>
                        <form id="addAdvantageForm" method="post" enctype="multipart/form-data" data-id="cid">
                            <input type="hidden" id="cid" class="cid" value="0" name="cid">
                            @csrf
                            <input type="hidden" class="slug" name="slug" value="{{ $slug ?? '' }}">
                            <div class="card p-2">
                                <h3>ADD ADVANTAGES CARD</h3>
                                <div class="row">

                                    <div class="col-lg-6">
                                        <label for="" class="text-dark"> Title </label>
                                        <input type="text" name="title" id="title"
                                            class="form-control title" required>
                                    </div>
                                    <div class="col-lg-6">
                                        <label for="" class="text-dark"> Upload Image </label>
                                        <input type="file" name="pic" id="pic"
                                            class="form-control pic" required>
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
                        <div class="row showadvantage" id="sortadvantages">
                            @foreach ($advantage as $item)
                                <div class="col-lg-4">
                                    <div class="card shadow advantagedata" id="{{ $item->id }}">
                                        <div class="card-header">
                                            <a
                                                href="{{ url('admin/mailserver/delete-advantage/' . $item->id . '/' . $slug) }}">
                                                <button data-id="{{ $item->id }}"
                                                    data-slug="{{ $slug }}" id="deleteadvantagebtn"
                                                    class="btn btn-danger deleteadvantagebtn"><i
                                                        class="fa fa-trash"></i></button>
                                            </a>
                                            <a href="# {{ $item->title }}"><button
                                                    data-id="{{ $item->id }}"
                                                    class="btn btn-primary updadvantagebtn"><i
                                                        class="fas fa-edit"></i></button></a>
                                            {{-- POPUP --}}
                                            <div id=" {{ $item->title }}" class="popup-container">
                                                <div class="popup-content">
                                                    <a href="#" class="close">&times;</a>
                                                    <form id="updateAdvantageForm" class="updateAdvantageForm"
                                                        method="post" enctype="multipart/form-data"
                                                        id="post-form" data-id="cid">
                                                        <input type="hidden" id="cid" class="cid"
                                                            value="{{ $item->id }}" name="cid">
                                                        <input type="hidden" id="old_pic" class="old_pic"
                                                            value="{{ $item->pic ?? '' }}" name="old_pic">
                                                        @csrf
                                                        <input type="hidden" name="slug" class="slug"
                                                            value="{{ $slug ?? '' }}">
                                                        <div class="card p-2">
                                                            <h3>UPDATEADVANTAGES</h3>
                                                            <div class="row">

                                                                <div class="col-lg-6">
                                                                    <label for="" class="text-dark"> Title
                                                                    </label>
                                                                    <input type="text" name="title"
                                                                        id="updatetitle"
                                                                        class="form-control updatetitle"
                                                                        value="{{ $item->title }}" required>
                                                                </div>
                                                                <div class="col-lg-6">
                                                                    <label for="" class="text-dark"> Upload
                                                                        Image </label>
                                                                    <input type="file" name="pic"
                                                                        id="updatepic"
                                                                        class="form-control updatepic">
                                                                    <img src="{{ asset('web/images/mailserver/' . $item->pic) }}"
                                                                        alt="#" width="100">
                                                                </div>
                                                                <div class="col-lg-12">
                                                                    <label for="" class=" text-dark">
                                                                        Description </label>
                                                                    <textarea name="desc" id="updatedesc" class="form-control updatedesc">{{ $item->desc }}</textarea>
                                                                </div>

                                                                <div class="col-lg-1">
                                                                    <button id="updateadvantagebtn"
                                                                        data-id="{{ $item->id }}"
                                                                        class="btn btn-primary mt-3 updateadvantagebtn">Update</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                            {{-- End popup --}}
                                        </div>
                                        <div class="card-body">
                                            <img src="{{ asset('web/images/mailserver/' . $item->pic) }}"
                                                alt="#" width="100">
                                            <h4 class="text-center"></h4>
                                            <h3>{{ $item->title }}</h3>
                                            <p class="advantagedesc">{{ $item->desc }}</p>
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
                        <form id="addMigrationForm" method="post" enctype="multipart/form-data" data-id="cid">
                            <input type="hidden" id="cid" class="cid" value="0" name="cid">
                            <input type="hidden" class="slug" name="slug" value="{{ $slug ?? '' }}">
                            @csrf
                            <div class="card p-2">
                                <h3>ADD MIGRATION CARD</h3>
                                <div class="row">
                                    <div class="col-lg-6">
                                        <label for="" class="text-dark">Default Title </label>
                                        <input type="text" name="title" class="form-control title" required>
                                    </div>
                                    <div class="col-lg-6">
                                        <label for="" class="text-dark">Orange Title </label>
                                        <input type="text" name="orange_title"
                                            class="form-control orange_title" required>
                                    </div>
                                    <div class="col-lg-6">
                                        <label for="" class="text-dark"> Upload Image </label>
                                        <input type="file" name="pic" class="form-control pic" required>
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
                                                href="{{ url('admin/mailserver/delete-mailserver-migration/' . $mig->id . '/' . $slug) }}"><button
                                                    data-id=" {{ $mig->id }}"
                                                    data-slug="{{ $slug }}" id="deletemigbtn"
                                                    class="btn btn-danger deletemigbtn"><i
                                                        class="fa fa-trash"></i></button>
                                            </a>
                                            <a href="# {{ $mig->id }}"><button
                                                    data-id=" {{ $mig->id }}"
                                                    class="btn btn-primary updamigbtn" id=""><i
                                                        class="fas fa-edit"></i></button></a>
                                            {{-- POPUP --}}
                                            <div id=" {{ $mig->id }}" class="popup-container">
                                                <div class="popup-content">
                                                    <a href="#" class="close">&times;</a>
                                                    <form id="updateMigrationForm" class="updateMigrationForm"
                                                        method="post" enctype="multipart/form-data"
                                                        data-id="cid">
                                                        <input type="hidden" id="cid" class="cid"
                                                            value="{{ $mig->id }}" name="cid">
                                                        <input type="hidden" id="old_pic" class="old_pic"
                                                            value="{{ $mig->pic }}" name="old_pic">
                                                        @csrf
                                                        <input type="hidden" name="slug" class="slug"
                                                            value="{{ $slug ?? '' }}">
                                                        <div class="card p-2">
                                                            <h3>UPDATE MIGRATION</h3>
                                                            <div class="row">
                                                                <div class="col-lg-6">
                                                                    <label for="" class="text-dark">Default
                                                                        Title
                                                                    </label>
                                                                    <input type="text" name="title"
                                                                        id="updatetitle"
                                                                        class="form-control updatetitle"
                                                                        value="{{ $mig->title ?? '' }}" required>
                                                                </div>
                                                                <div class="col-lg-6">
                                                                    <label for="" class="text-dark">Orange
                                                                        Title
                                                                    </label>
                                                                    <input type="text" name="orange_title"
                                                                        id="updatesubtitle"
                                                                        class="form-control updatesubtitle"
                                                                        value="{{ $mig->orange_title ?? '' }}"
                                                                        required>
                                                                </div>
                                                                <div class="col-lg-6">
                                                                    <label for="" class="text-dark"> Upload
                                                                        Image </label>
                                                                    <input type="file" name="pic"
                                                                        id="updatepic"
                                                                        class="form-control updatepic">
                                                                    <img src="{{ asset('web/images/mailserver/' . $mig->pic) }}"
                                                                        alt="#" width="100">
                                                                </div>
                                                                <div class="col-lg-6">
                                                                    <label for="" class=" text-dark">
                                                                        Description </label>
                                                                    <textarea name="desc" id="updatedesc" class="form-control updatedesc editor">{{ $mig->desc ?? '' }}</textarea>
                                                                </div>
                                                                <div class="col-lg-6">
                                                                    <label for="" class="text-dark"> Link
                                                                    </label>
                                                                    <input type="text" name="link"
                                                                        id="updatelink"
                                                                        class="form-control updatelink"
                                                                        value="{{ $mig->link ?? '' }}">
                                                                </div>
                                                                <div class="col-lg-1">
                                                                    <button id="updatemigbtn"
                                                                        data-id="{{ $mig->id }}"
                                                                        class="btn btn-primary mt-3 updatemigbtn">Update</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                            {{-- End popup --}}
                                        </div>
                                        <div class="card-body">
                                            <img src="{{ asset('web/images/mailserver/' . $mig->pic) }}"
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
            {{-- CHAT WITH US --}}
            <div class="card shadow">
                <div class="card-header" id="headingChat">
                    <h5 class="mb-0">
                        <button class="btn btn-link collapsed" type="button" data-toggle="collapse"
                            data-target="#collapseChat" aria-expanded="false" aria-controls="collapseChat">
                            CHAT WITH US
                        </button>
                    </h5>
                </div>
                <div id="collapseChat" class="collapse" aria-labelledby="headingChat"
                    data-parent="#accordionExample">
                    <div class="card-body">
                        <form id="addChatForm" method="post" data-id="cid">
                            <input type="hidden" id="cid" class="cid" value="0" name="cid">
                            @csrf
                            <input type="hidden" name="slug" class="slug" value="{{ $slug ?? '' }}">
                            <div class="card p-2">
                                <h3>ADD CHAT WITH US CARD</h3>
                                <div class="row">
                                    <div class="col-lg-6">
                                        <label for="" class="text-dark">Default Title </label>
                                        <input type="text" name="title" class="form-control" required>
                                    </div>
                                    <div class="col-lg-6">
                                        <label for="" class="text-dark">Orange Title </label>
                                        <input type="text" name="orange_title" class="form-control" required>
                                    </div>
                                    <div class="col-lg-6">
                                        <label for="" class="text-dark"> Description </label>
                                        <textarea name="desc" class="form-control editor"></textarea>
                                    </div>
                                    <div class="col-lg-6">
                                        <label for="" class="text-dark"> List </label>
                                        <input type="text" name="list" class="form-control"
                                            placeholder="<ul><li></li></ul>">
                                    </div>
                                    <div class="col-lg-6">
                                        <label for="" class="text-dark"> Link For Button 1</label>
                                        <input type="text" name="link" class="form-control">
                                    </div>
                                    <div class="col-lg-6">
                                        <label for="" class="text-dark"> Link For Button 2 </label>
                                        <input type="text" name="link_one" class="form-control">
                                    </div>
                                    <div class="col-lg-1">
                                        <button class="btn btn-primary mt-3">ADD</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                        <div class="row showchat" id="sortchat">
                            @foreach ($chat as $item)
                                <div class="col-lg-4">
                                    <div class="card shadow chatdata" id="{{ $item->id }}">
                                        <div class="card-header">
                                            <a
                                                href="{{ url('admin/mailserver/delete-feature/' . $item->id . '/' . $slug) }}">
                                                <button data-id="{{ $item->id }}" id="deletechatbtn"
                                                    class="btn btn-danger deletechatbtn"><i
                                                        class="fa fa-trash"></i></button>
                                            </a>
                                            <a href="# {{ $item->id }}"><button
                                                    data-id="{{ $item->id }}"
                                                    class="btn btn-primary updbtn"><i
                                                        class="fas fa-edit"></i></button></a>
                                            {{-- POPUP --}}
                                            <div id=" {{ $item->id }}" class="popup-container">
                                                <div class="popup-content">
                                                    <a href="#" class="close">&times;</a>
                                                    <form id="updateChatForm" method="post" data-id="cid">
                                                        <input type="hidden" id="cid" class="cid"
                                                            value="{{ $item->id }}" name="cid">
                                                        @csrf
                                                        <input type="hidden" name="slug" class="slug"
                                                            value="{{ $slug ?? '' }}">
                                                        <div class="card p-2">
                                                            <h3>UPDATE CHAT WITH US</h3>
                                                            <div class="row">
                                                                <div class="col-lg-6">
                                                                    <label for="" class="text-dark">Default
                                                                        Title
                                                                    </label>
                                                                    <input type="text" name="title"
                                                                        id="updatetitle"
                                                                        class="form-control updatetitle"
                                                                        value="{{ $item->title ?? '' }}" required>
                                                                </div>
                                                                <div class="col-lg-6">
                                                                    <label for="" class="text-dark">Orange
                                                                        Title
                                                                    </label>
                                                                    <input type="text" name="orange_title"
                                                                        id="updateorange_title"
                                                                        class="form-control updateorange_title"
                                                                        value="{{ $item->orange_title }}" required>
                                                                </div>
                                                                <div class="col-lg-6">
                                                                    <label for="" class="text-dark">
                                                                        Description </label>
                                                                    <textarea name="desc" id="updatedesc" class="form-control updatedesc">{{ $item->desc ?? '' }}</textarea>
                                                                </div>
                                                                <div class="col-lg-6">
                                                                    <label for="" class="text-dark">
                                                                        List
                                                                    </label>
                                                                    <input type="text" name="list"
                                                                        id="updatelist"
                                                                        class="form-control updatelist"
                                                                        value="{{ $item->list }}">
                                                                </div>
                                                                <div class="col-lg-6">
                                                                    <label for="" class="text-dark">
                                                                        Link For Button 1</label>
                                                                    <input type="text" name="link"
                                                                        id="updatelink"
                                                                        class="form-control updatelink"
                                                                        value="{{ $item->link ?? '' }}">
                                                                </div>
                                                                <div class="col-lg-6">
                                                                    <label for="" class="text-dark">
                                                                        Link For Button 2 </label>
                                                                    <input type="text" name="link_one"
                                                                        id="updatelink_one"
                                                                        class="form-control updatelink_one"
                                                                        value="{{ $item->link_one ?? '' }}">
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
                                            {{-- End popup --}}
                                        </div>
                                        <div class="card-body">
                                            <h3 class="chattitle">Title : {{ $item->title ?? '' }}</h3>
                                            <h3 class="chatsubtitle"> {{ $item->orange_title ?? '' }}</h3>
                                            <p class="chatdesc">{{ $item->desc }}</p>
                                            <p class="chatlist">{{ $item->list ?? '' }}</p>
                                            <p class="chatlink">{{ $item->link ?? '' }}</p>
                                            <p class="chatlink_one">{{ $item->link_one ?? '' }}</p>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
            {{-- SUPPORT  --}}
            {{-- <div class="card shadow">
                        <div class="card-header" id="headingSupport">
                            <h5 class="mb-0">
                                <button class="btn btn-link collapsed" type="button" data-toggle="collapse"
                                    data-target="#collapseSupport" aria-expanded="false"
                                    aria-controls="collapseSupport">
                                    SUPPORT
                                </button>
                            </h5>
                        </div>
                        <div id="collapseSupport" class="collapse" aria-labelledby="headingSupport"
                            data-parent="#accordionExample">
                            <div class="card-body">
                                <form action="{{ url('admin/mailserver/update-support-heading') }}"
                                    method="post">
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
                                        <textarea name="desc" class="form-control editor">{{ $single->support_desc ?? '' }}</textarea>
                                        <button class="btn btn-primary mt-3">Update</button>
                                    </div>
                                </form>
                                <form action="{{ url('admin/mailserver/add-support') }}" method="post"
                                    data-id="cid">
                                    <input type="hidden" id="cid" class="cid" value="0"
                                        name="cid">
                                    @csrf
                                    <input type="hidden" name="slug" value="{{ $slug ?? '' }}">
                                    <div class="card p-2">
                                        <h3>ADD SUPPORT</h3>
                                        <div class="row">
                                            <div class="col-lg-3">
                                                <label for="" class="text-dark"> Title </label>
                                                <input type="text" name="title" class="form-control"
                                                    required>
                                            </div>
                                            <div class="col-lg-6">
                                                <label for="" class="text-dark"> Description </label>
                                                <textarea name="desc" class="form-control editor"></textarea>
                                            </div>
                                            <div class="col-lg-1">
                                                <button class="btn btn-primary mt-3">ADD</button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                                <div class="row" id="sortsupport">
                                    @foreach ($supports as $item)
                                        <div class="col-lg-4">
                                            <div class="card shadow supportdata" id="{{ $item->id }}">
                                                <div class="card-header">
                                                    <a
                                                        href="{{ url('admin/mailserver/delete-feature/' . $item->id . '/' . $slug) }}">
                                                        <button class="btn btn-danger"><i
                                                                class="fa fa-trash"></i></button>
                                                    </a>
                                                    <a href="# {{ $item->title }}"><button
                                                            class="btn btn-primary"><i
                                                                class="fas fa-edit"></i></button></a>
                                                    POPUP
                                                    <div id=" {{ $item->title }}" class="popup-container">
                                                        <div class="popup-content">
                                                            <a href="#" class="close">&times;</a>
                                                            <form action="{{ url('admin/mailserver/add-support') }}"
                                                                method="post" data-id="cid">
                                                                <input type="hidden" id="cid"
                                                                    class="cid" value="{{ $item->id }}"
                                                                    name="cid">
                                                                @csrf
                                                                <input type="hidden" name="slug"
                                                                    value="{{ $slug ?? '' }}">
                                                                <div class="card p-2">
                                                                    <h3>UPDATE SUPPORT</h3>
                                                                    <div class="row">
                                                                        <div class="col-lg-3">
                                                                            <label for="" class="text-dark">
                                                                                Title
                                                                            </label>
                                                                            <input type="text" name="title"
                                                                                class="form-control"
                                                                                value="{{ $item->title ?? '' }}"
                                                                                required>
                                                                        </div>
                                                                        <div class="col-lg-6">
                                                                            <label for="" class="text-dark">
                                                                                Description </label>
                                                                            <textarea name="desc" class="form-control editor">{{ $item->desc ?? '' }}</textarea>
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
                                                    End popup
                                                </div>
                                                <div class="card-body">
                                                    <h3>{{ $item->title ?? '' }}</h3>
                                                    <p>{{ $item->desc ?? '' }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div> --}}
            <!-- </div>
            </div> -->
        </div>
    </section>
</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script>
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
                url: "{{ route('sections.store-maildata-order') }}",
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

    // For WHAT YOU GET? data drag and drop
    $(function() {
        $("#sortproduct").sortable({
            connectWith: ".productdata",
            helper: "clone",
            zIndex: 999990,
            stop: function() {
                var selectedData = new Array();
                $('.productdata').each(function() {
                    selectedData.push($(this).attr("id"));
                });
                updateOrder(selectedData);
            }
        }).disableSelection();

        function updateOrder(data) {
            $.ajax({
                url: "{{ route('sections.store-maildata-order') }}",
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
        var $tab_items = $(".productdata").droppable({
            accept: ".productdata",
            hoverClass: "ui-state-hover",
            drop: function(event, ui) {
                return false;
            }
        });
    });

    // For WHY CHOOSE US? data drag and drop
    $(function() {
        $("#sortselectus").sortable({
            connectWith: ".selectusdata",
            helper: "clone",
            zIndex: 999990,
            stop: function() {
                var selectedData = new Array();
                $('.selectusdata').each(function() {
                    selectedData.push($(this).attr("id"));
                });
                updateOrder(selectedData);
            }
        }).disableSelection();

        function updateOrder(data) {
            $.ajax({
                url: "{{ route('sections.store-maildata-order') }}",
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
        var $tab_items = $(".selectusdata").droppable({
            accept: ".selectusdata",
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
                url: "{{ route('sections.store-maildata-order') }}",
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

    // For Advantages data drag and drop
    $(function() {
        $("#sortadvantages").sortable({
            connectWith: ".advantagedata",
            helper: "clone",
            zIndex: 999990,
            stop: function() {
                var selectedData = new Array();
                $('.advantagedata').each(function() {
                    selectedData.push($(this).attr("id"));
                });
                updateOrder(selectedData);
            }
        }).disableSelection();

        function updateOrder(data) {
            $.ajax({
                url: "{{ route('sections.store-maildata-order') }}",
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
        var $tab_items = $(".advantagedata").droppable({
            accept: ".advantagedata",
            hoverClass: "ui-state-hover",
            drop: function(event, ui) {
                return false;
            }
        });
    });

    // For CHAT WITH US data drag and drop
    $(function() {
        $("#sortchat").sortable({
            connectWith: ".chatdata",
            helper: "clone",
            zIndex: 999990,
            stop: function() {
                var selectedData = new Array();
                $('.chatdata').each(function() {
                    selectedData.push($(this).attr("id"));
                });
                updateOrder(selectedData);
            }
        }).disableSelection();

        function updateOrder(data) {
            $.ajax({
                url: "{{ route('sections.store-maildata-order') }}",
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
        var $tab_items = $(".chatdata").droppable({
            accept: ".chatdata",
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
                url: "{{ route('sections.store-maildata-order') }}",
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

    // For SUPPORT data drag and drop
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
                url: "{{ route('sections.store-maildata-order') }}",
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
@include('admin.mailserver.mailserver-script')
