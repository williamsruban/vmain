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
$section_order = StaticController::fetchSectionOrder('WEB', $slug);
$seoData = StaticController::fetchAllContent(new WebhostingFeature(), 'SEO', $slug);
// dd($section_order);
$sliders = StaticController::fetchSliders('WEB', $slug);
$technicals = StaticController::getTechList('WEB', $slug);
$assurance = StaticController::VnetAssurancelist('WEBHOSTING', $slug);
$faqs = StaticController::fetchFaqs($slug);
$subemnu = StaticController::fetch_all_sub_menu();
?>

{{-- changeable --}}
@include('web.custom.custom-link')
@include('web.vnet.vnet-links')
@include('web.vnet.vnet-script')
@include('web.vnet.navbar')
@include('web.custom.custom-script')
<link rel="stylesheet" href="//code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
<link rel="stylesheet" href="/resources/demos/style.css">
<meta name="csrf-token" content="{{ csrf_token() }}">
{{-- changeable ends --}}
<style>
    /* The Modal (background) */
    .modal {
        display: none;
        /* Hidden by default */
        position: fixed;
        /* Stay in place */
        z-index: 1;
        /* Sit on top */
        left: 0;
        top: 0;
        width: 100%;
        /* Full width */
        height: 100%;
        /* Full height */
        overflow: auto;
        /* Enable scroll if needed */
        background-color: rgb(0, 0, 0);
        /* Fallback color */
        background-color: rgba(0, 0, 0, 0.4);
        /* Black w/ opacity */
    }

    /* Modal Content/Box */
    .modal-content {
        background-color: #fefefe;
        margin: 15% auto;
        /* 15% from the top and centered */
        padding: 20px;
        border: 1px solid #888;
        width: 80%;
        /* Could be more or less, depending on screen size */
    }

    /* The Close Button */
    .close {
        color: #aaa;
        float: right;
        font-size: 28px;
        font-weight: bold;
    }

    .close:hover,
    .close:focus {
        color: black;
        text-decoration: none;
        cursor: pointer;
    }

    .edit_ml {
        margin-left: 50px;
    }

    .edit_icon {
        font-size: 20px;
    }

    .add_ml {
        margin-left: 20px;
    }

    .img_ml {
        margin-left: 0px;
    }
    .support_icon{
        margin-left: -20px;
        margin-right: -20px;
        width: 50;
    }
    .modal {
    z-index: 1050 !important; /* or a higher value if needed */
}
</style>
<main class="mainbody-area webHostingMain">
    {{-- banner area start --}}
    <section class="banner__slider">
        <button class="btn btn-primary modal-trigger mt-2 add_ml mb-3" data-target="AddSlider"><i
                    class="ti ti-plus"></i> Add Slider</button>
        <div class="slider stick-dots">
            @foreach ($sliders as $slide)
                <div class="slide" style="background: {{ $slide->bg_color ?? '' }}" id="{{ $slide->id }}">
                    <a class="float-end delsliderbutton" data-id="{{ $slide->id }}" data-slug="{{ $slug }}">
                        <button class="btn btn-danger"><i class="ti ti-trash"></i></button></a>
                    <div class="slide__content slide__content__left col-xl-6 col-lg-6 col-md-6 col-sm-12 col">
                        <div class="slide__content--headings text-left">
                            <button class="btn modal-trigger" data-id="{{ $slide->id }}" data-target="myModal{{ $slide->id }}"><i class="ti ti-pencil edit_icon"></i></button>
                            <!-- @if ($slide->title == null)
                            @else
                                <button class="btn delete-title-btn" data-slide-id="{{ $slide->id }}">
                                    <i class="ti ti-trash"></i>
                                </button>
                            @endif -->
                            <p class="animated top-title" data-animation-in="fadeInUp" data-delay-in="0.3" id="slidertitle-{{ $slide->id }}">
                                {{ $slide->title ?? '' }}
                            </p>
                            <button class="btn modal-trigger mt-2" data-target="mysubtitle{{ $slide->id }}"><i
                                        class="ti ti-pencil edit_icon"></i></button>
                            <!-- @if ($slide->subtitle == null)
                            @else
                                <button class="btn delete-subtitle-btn" data-slide-id="{{ $slide->id }}">
                                    <i class="ti ti-trash"></i>
                                </button>
                            @endif -->
                            <h2 class="animated title" data-animation-in="fadeInUp" id="slidersubtitle-{{ $slide->id }}">{{ $slide->subtitle ?? '' }}
                            </h2>
                            <!-- <div class="sliderlist_view"> -->
                            <ul class="animated sliderlist_view-{{ $slide->id }}" data-animation-in="fadeInUp">
                                @foreach ($slide->Sliderlist as $data)
                                <div class="sliderlistli-{{ $data->id }}">
                                <button class="btn modal-trigger"  data-target="mysliderlist{{ $data->id }}"><i
                                                    class="ti ti-pencil edit_icon"></i></button>
                                        <a class="delsliderlistbutton" data-id="{{ $data->id }}"
                                            id="custom-a"> <button class="btn"> <i
                                                    class="ti ti-trash"></i></button></a>
                                    <li id="sliderlist_{{ $data->id }}"><i class="fa fa-check"></i> {{ $data->list ?? '' }}</li>
                                </div>
                                @endforeach
                            </ul>
                            <!-- </div> -->
                            <a href="{{ url('/client/plancomparison') }}?submenu_slug={{ @lastSegment(request()->path()) }}"
                                class="btn-light btn button-custom animated btn-custom-primary"
                                data-animation-in="fadeInUp" target="_blank" id="sliderlink-{{ $slide->id }}">Explore Plans
                            </a>
                            <button class="btn modal-trigger" data-target="sliderbtnlink{{ $slide->id }}"><i
                                class="ti ti-pencil edit_icon"></i></button>
                            <!-- @if ($slide->link == null)
                            @else
                                <button class="btn delete-link-btn" data-slide-id="{{ $slide->id }}">
                                    <i class="ti ti-trash"></i>
                                </button>
                            @endif -->
                        </div>
                    </div>
                    <div class="slide__content_img slide__content_img_right col-xl-6 col-lg-6 col-md-6 col-sm-12 col">
                        <img id="sliderimg-{{ $slide->id }}" class="animated top-title" data-animation-in="fadeInRight" data-delay-in="0.3"
                            src="{{ asset('web/images/slider/' . $slide->pic) }}" alt="#">
                    <button class="btn modal-trigger" data-target="sliderimage{{ $slide->id }}"><i class="ti ti-pencil edit_icon"></i></button>
                        <!-- @if ($slide->pic == null)
                        @else
                            <button class="btn delete-image-btn" data-slide-id="{{ $slide->id }}">
                                <i class="ti ti-trash"></i>
                            </button>
                        @endif -->
                    </div>
                </div>
            @endforeach
        </div>
        <svg xmlns="http://www.w3.org/2000/svg" style="display: none;">
            <symbol xmlns="http://www.w3.org/2000/svg" viewBox="0 0 44 44" width="44px" height="44px" id="circle"
                fill="none" stroke="currentColor">
                <circle r="20" cy="22" cx="22" id="test"></circle>
            </symbol>
        </svg>
        <div class="sliderformdata">
        @foreach ($sliders as $slide)
            <!-- The Modal of slider title -->
            <div class="modal" id="myModal{{ $slide->id }}">
                <!-- Modal content -->
                <div class="modal-content">
                    <div class="row">
                        <div class="col-lg-6">
                            <h3>Update Slider Title</h3>
                        </div>
                        <div class="col-lg-6">
                            <span class="close" data-modal-id="{{ $slide->id }}">&times;</span>
                        </div>
                    </div>
                    <form data-id="{{ $slide->id }}" id="editslidertitleForm"  method="post"
                        enctype="multipart/form-data" id="post-form" data-id="cid">
                        <input type="hidden" id="cid" class="cid" value="{{ $slide->id }}"
                            name="cid">
                        <input type="hidden" id="old_pic" class="old_pic" value="{{ $slide->pic }}"
                            name="old_pic">
                        @csrf
                        <input type="hidden" name="slug" value="{{ $slug ?? '' }}">
                        <div class="card-body banner_card">
                            <div class="row">
                                <input type="hidden" value="{{ $slide->id }}">
                                <div class="col-lg-6">
                                    <input type="text" name="title" value="{{ $slide->title }}"
                                        class="form-control">
                                </div>
                                <div class="col-lg-6">
                                    <button type="submit" class="btn btn-primary mt-1 w-20"
                                        id="submit-btn">SUBMIT</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <!-- The Modal of slider subtitle -->
            <div id="mysubtitle{{ $slide->id }}" class="modal">
                <!-- Modal content -->
                <div class="modal-content">
                    <div class="row">
                        <div class="col-lg-6">
                            <h3>Update Slider SubTitle</h3>
                        </div>
                        <div class="col-lg-6">
                            <span class="close" data-subtitlemodal-id="{{ $slide->id }}">&times;</span>
                        </div>
                    </div>
                    <form data-id="{{ $slide->id }}" id="editslidersubtitleForm" method="post"
                        enctype="multipart/form-data" id="post-form" data-id="cid">
                        <input type="hidden" id="cid" class="cid" value="{{ $slide->id }}"
                            name="cid">
                        <input type="hidden" id="old_pic" class="old_pic" value="{{ $slide->pic }}"
                            name="old_pic">
                        @csrf
                        <input type="hidden" name="slug" value="{{ $slug ?? '' }}">
                        <div class="card-body banner_card">
                            <div class="row">
                                <input type="hidden" value="{{ $slide->id }}">
                                <div class="col-lg-6">
                                    <input type="text" name="subtitle" value="{{ $slide->subtitle }}"
                                        class="form-control">
                                </div>
                                <div class="col-lg-6">
                                    <button type="submit" class="btn btn-primary mt-1 w-20"
                                        id="submit-btn">SUBMIT</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

            </div>
            @foreach ($slide->Sliderlist as $data)
                <!-- The Modal of slider list-->
                <div id="mysliderlist{{ $data->id }}" class="modal">
                    <!-- Modal content -->
                    <div class="modal-content">
                        <div class="row">
                            <div class="col-lg-6">
                                <h3>Update Slider List</h3>
                            </div>
                            <div class="col-lg-6">
                                <span class="close" data-listmodal-id="{{ $data->id }}">&times;</span>
                            </div>
                        </div>
                        <form data-id="{{ $data->id }}" id="EditSliderListForm" method="post" 
                            enctype="multipart/form-data" id="post-form" data-id="cid">
                            <input type="hidden" id="cid" class="cid" value="{{ $data->id }}"
                                name="cid">
                            <input type="hidden" id="title_id" class="title_id" value="{{ $data->title_id }}"
                                name="title_id">
                            @csrf
                            <input type="hidden" name="slug" value="{{ $slug ?? '' }}">
                            <div class="card-body banner_card">
                                <div class="row">
                                    <div class="col-lg-6">
                                        <input type="text" name="list"  id="sliderlist-{{ $data->id }}" value="{{ $data->list }}"
                                            class="form-control">
                                    </div>
                                    <div class="col-lg-6">
                                        <button type="submit" class="btn btn-primary mt-1 w-20"
                                            id="submit-btn">SUBMIT</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>

                </div>
            @endforeach
            <!-- The Modal of slider btn link -->
            <div id="sliderbtnlink{{ $slide->id }}" class="modal">
                <!-- Modal content -->
                <div class="modal-content">
                    <div class="row">
                        <div class="col-lg-6">
                            <h3>Update Slider Button Link</h3>
                        </div>
                        <div class="col-lg-6">
                            <span class="close" data-linkmodal-id="{{ $slide->id }}">&times;</span>
                        </div>
                    </div>
                    <form data-id="{{ $slide->id }}" id="editsliderlinkForm" method="post"
                        enctype="multipart/form-data" id="post-form" data-id="cid">
                        <input type="hidden" id="cid" class="cid" value="{{ $slide->id }}"
                            name="cid">
                        <input type="hidden" id="old_pic" class="old_pic" value="{{ $slide->pic }}"
                            name="old_pic">
                        @csrf
                        <input type="hidden" name="slug" value="{{ $slug ?? '' }}">
                        <div class="card-body banner_card">
                            <div class="row">
                                <input type="hidden" value="{{ $slide->id }}">
                                <div class="col-lg-6">
                                    <input type="text" name="link" value="{{ $slide->link }}"
                                        class="form-control">
                                </div>
                                <div class="col-lg-6">
                                    <button type="submit" class="btn btn-primary mt-1 w-20"
                                        id="submit-btn">SUBMIT</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <!-- The Modal of slider image -->
            <div id="sliderimage{{ $slide->id }}" class="modal">
                <!-- Modal content -->
                <div class="modal-content">
                    <div class="row">
                        <div class="col-lg-6">
                            <h3>Update Slider Image</h3>
                        </div>
                        <div class="col-lg-6">
                            <span class="close" data-imagemodal-id="{{ $slide->id }}">&times;</span>
                        </div>
                    </div>
                    <form data-id="{{ $slide->id }}" id="editsliderimgForm" method="post"
                        enctype="multipart/form-data" id="post-form" data-id="cid">
                        <input type="hidden" id="cid" class="cid" value="{{ $slide->id }}"
                            name="cid">
                        <input type="hidden" id="old_pic" class="old_pic" value="{{ $slide->pic }}"
                            name="old_pic">
                        @csrf
                        <input type="hidden" name="slug" value="{{ $slug ?? '' }}">
                        <div class="card-body banner_card">
                            <div class="row">
                                <input type="hidden" value="{{ $slide->id }}">
                                <div class="col-lg-6">
                                    <input type="file" name="pic" class="form-control">
                                    <img src="{{ asset('web/images/slider/' . $slide->pic) }}" class="responsive"
                                        alt="" width="100">
                                </div>
                                <div class="col-lg-6">
                                    <button type="submit" class="btn btn-primary mt-1 w-20"
                                        id="submit-btn">SUBMIT</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        @endforeach
        </div>
        <div id="AddSlider" class="modal">
            <!-- Modal content -->
            <div class="modal-content">
                <div class="row">
                    <div class="col-lg-6">
                        <h3>Add Slider</h3>
                    </div>
                    <div class="col-lg-6">
                        <span class="close">&times;</span>
                    </div>
                </div>
                <form id="addSliderForm" method="post" enctype="multipart/form-data"
                    data-id="cid">
					@csrf
                    <input type="hidden" id="cid" class="cid" value="0" name="cid">
                    <input type="hidden" id="type" name="type" value="add" />
                    @foreach ($sliders as $item)
                        <input type="hidden" id="old_pic" class="old_pic" value="{{ $item->pic ?? '' }}"
                            name="old_pic">
                    @endforeach
                    @csrf
                    <input type="hidden" name="slug" value="{{ $slug ?? '' }}">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-lg-6">
                                <input type="text" name="title" placeholder="Title..." class="form-control">
                            </div>
                            <div class="col-lg-6">
                                <textarea name="subtitle" class="form-control" placeholder="sub title ...."></textarea>
                            </div>
                            <div class="col-lg-6 mt-2">
                                <input type="text" name="link" placeholder="Button Link URL..."
                                    class="form-control">
                            </div>
                            <div class="col-lg-6 mt-2">
                                <input type="file" name="pic" class="form-control">
                            </div>
                            <div class="col-lg-3 mt-2">
                                <input type="color" name="bg_color" placeholder="Background Color ...."
                                    class="form-control" value = "#fff5c0">
                            </div>
                            <div class="col-lg-6">
                                <button type="submit" class="btn btn-primary mt-3 mx-3 w-20 js-add-slide"
                                    id="submit-btn">SUBMIT</button>
                            </div>

                        </div>
                    </div>
                </form>
                <h3 class="mt-5">ADD SLIDER LIST</h3>
                <form class="addSliderListForm" method="post" data-id="cid" id="addSliderListForm">
                    <input type="hidden" id="cid" class="cid" value="0" name="cid">
                    <input type="hidden" id="type" name="type" value="add" />
                    <input type="hidden" name="slug" class="slug" value="{{ $slug ?? '' }}">
                    @csrf
                    <label for="" class="text-dark"> Select Card </label>
                    <select name="card_id" class="form-control selectslidertitle" id="selectslidertitle">
                        @foreach ($sliders as $item)
                            <option value="{{ $item->id ?? '' }}">
                                {{ $item->title ?? '' }}
                            </option>
                        @endforeach
                    </select>
                    <input type="text" name="list" class="form-control mt-2 list" placeholder="list item...">
                    <button id="addsliderlist" class="btn btn-primary mt-3 addsliderlist">ADD</button>
                    {{-- <button type="submit" class="btn btn-primary mt-3 mx-3 w-20"
                                    id="submit-btn">ADD</button> --}}
                </form>
            </div>
        </div>
    </section>
    {{-- banne section ends --}}

    {{-- Vnet About start --}}
    <section>
        <button class="btn btn-primary modal-trigger mt-2 add_ml mb-3" data-target="AddAbout"><i class="ti ti-plus"></i> Add About Card</button>
        <div class="makemoney">
            <div class="container">
                <div class="row align-items-center about_view">
                    @foreach ($about as $item)
                    <div class="col-lg-12 d-flex flex_wrap" id="about-{{ $item->id }}">
                        <div class="col-xl-5 col-lg-5 col-md-12 col-sm-12 col-12 d-flex align-items-center"
                            data-aos="fade-right">
                            <img id="aboutimage-{{ $item->id }}" src="{{ asset('web/images/webhosting/' . $item->pic) }}" alt="aboutwebhosting">
                            {{-- <div class="flex-wrap"> --}}
                                <button class="btn modal-trigger flex-wrap"  data-target="aboutimage{{ $item->id }}"><i
                                            class="ti ti-pencil edit_icon"></i></button>
                                <!-- @if ($item->pic == null)
                                @else
                                    <button class="btn delete-aboutimage-btn"
                                        data-about-id="{{ $item->id }}">
                                        <i class="ti ti-trash"></i>
                                    </button>
                                @endif -->
                            {{-- </div> --}}
                        </div>
                        <div class="col-xl-7 col-lg-7 col-md-12 col-sm-12 col-12 p-5">
                            <button class="btn modal-trigger" data-target="aboutnormaltext{{ $item->id }}"><i
                                        class="ti ti-pencil edit_icon"></i></button>
                            <!-- @if ($item->title == null)
                            @else
                                <button class="btn delete-abouttitle-btn" data-about-id="{{ $item->id }}">
                                    <i class="ti ti-trash"></i>
                                </button>
                            @endif -->
                            <button class="btn modal-trigger edit_ml"  data-target="aboutorangetext{{ $item->id }}"><i
                                        class="ti ti-pencil edit_icon"></i></button>
                            <!-- @if ($item->orange_title == null)
                            @else
                                <button class="btn delete-aboutorangetitle-btn"
                                    data-about-id="{{ $item->id }}">
                                    <i class="ti ti-trash"></i>
                                </button>
                            @endif -->
                            <h3 class="section-title" data-aos="fade-up" id="abouttitle-{{ $item->id }}"  class="abouttitle"> {{ $item->title ?? '' }}<span id="aboutorangetitle-{{ $item->id }}">
                                    {{ $item->orange_title ?? '' }}</span></h3>

                            <p data-aos="fade-left" id="aboutdesc-{{ $item->id }}" class="aboutdesc"> {!! str($item->desc ?? '') !!}</p>
                            <!-- @if ($item->desc == null)
                            @else
                                <button class="btn delete-aboutdesc-btn float-end"
                                    data-about-id="{{ $item->id }}">
                                    <i class="ti ti-trash"></i>
                                </button>
                            @endif -->
                            <button class="btn modal-trigger float-end" data-target="aboutp{{ $item->id }}"><i
                                        class="ti ti-pencil edit_icon"></i></button>
                        </div>
                        <a class="delaboutbutton" data-id="{{ $item->id }}" data-slug="{{ $slug }}">
                            <button class="btn btn-danger float-end"><i class="ti ti-trash"></i></button></a>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        <div class="aboutformdata">
        @foreach ($about as $item)
            <!-- The Modal of about image -->
            <div class="modal" id="aboutimage{{ $item->id }}">
                <!-- Modal content -->
                <div class="modal-content">
                    <div class="row">
                        <div class="col-lg-6">
                            <h3>Update About Image</h3>
                        </div>
                        <div class="col-lg-6">
                            <span class="close" data-aboutimgmodal-id="{{ $item->id }}">&times;</span>
                        </div>
                    </div>
                    <form data-id="{{ $item->id }}" class="editaboutimgForm" method="post" data-id="cid"
                        enctype="multipart/form-data">
                        <input type="hidden" id="type" name="type" value="edit" />
                        <input type="hidden" id="cid" class="cid" value="{{ $item->id }}"
                            name="cid">
                        <input type="hidden" id="old_pic" class="old_pic" value="{{ $item->pic }}"
                            name="old_pic">
                        @csrf
                        <input type="hidden" name="slug" value="{{ $slug ?? '' }}">
                        <div class="card-body banner_card">
                            <div class="row">
                                <input type="hidden" value="{{ $item->id }}">
                                <div class="col-lg-6">
                                    <input type="file" name="pic" class="form-control">
                                    <img src="{{ asset('web/images/webhosting/' . $item->pic) }}" alt="#"
                                        width="100">
                                </div>
                                <div class="col-lg-6">
                                    <button type="submit" class="btn btn-primary mt-1 w-20"
                                        id="submit-btn">SUBMIT</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <!-- The Modal of about noraml text -->
            <div class="modal" id="aboutnormaltext{{ $item->id }}">
                <!-- Modal content -->
                <div class="modal-content">
                    <div class="row">
                        <div class="col-lg-6">
                            <h3>Update About Normal text</h3>
                        </div>
                        <div class="col-lg-6">
                            <span class="close" data-aboutnormalmodal-id="{{ $item->id }}">&times;</span>
                        </div>
                    </div>
                    <form data-id="{{ $item->id }}" class="editabouttitleForm" method="post" data-id="cid"
                        enctype="multipart/form-data">
                        <input type="hidden" id="cid" class="cid" value="{{ $item->id }}"
                            name="cid">
                        <input type="hidden" id="old_pic" class="old_pic" value="{{ $item->pic }}"
                            name="old_pic">
                        @csrf
                        <input type="hidden" name="slug" value="{{ $slug ?? '' }}">
                        <div class="card-body banner_card">
                            <div class="row">
                                <input type="hidden" value="{{ $item->id }}">
                                <div class="col-lg-6">
                                    <input type="text" name="title" class="form-control"
                                        value="{{ $item->title }}">
                                </div>
                                <div class="col-lg-6">
                                    <button type="submit" class="btn btn-primary mt-1 w-20"
                                        id="submit-btn">SUBMIT</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <!-- The Modal of about orange text -->
            <div class="modal" id="aboutorangetext{{ $item->id }}">
                <!-- Modal content -->
                <div class="modal-content">
                    <div class="row">
                        <div class="col-lg-6">
                            <h3>Update About Normal text</h3>
                        </div>
                        <div class="col-lg-6">
                            <span class="close" data-aboutorangemodal-id="{{ $item->id }}">&times;</span>
                        </div>
                    </div>
                    <form data-id="{{ $item->id }}" class="editaboutorangetitleForm" method="post"
                        data-id="cid" enctype="multipart/form-data">
                        <input type="hidden" id="cid" class="cid" value="{{ $item->id }}"
                            name="cid">
                        <input type="hidden" id="old_pic" class="old_pic" value="{{ $item->pic }}"
                            name="old_pic">
                        @csrf
                        <input type="hidden" name="slug" value="{{ $slug ?? '' }}">
                        <div class="card-body banner_card">
                            <div class="row">
                                <div class="col-lg-6">
                                    <input type="hidden" value="{{ $item->id }}">
                                    <input type="text" name="orange_title" class="form-control"
                                        value="{{ $item->orange_title }}">
                                </div>
                                <div class="col-lg-6">
                                    <button type="submit" class="btn btn-primary mt-1 w-20"
                                        id="submit-btn">SUBMIT</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <!-- The Modal of about description -->
            <div class="modal" id="aboutp{{ $item->id }}">
                <!-- Modal content -->
                <div class="modal-content">
                    <div class="row">
                        <div class="col-lg-6">
                            <h3>Update About Description</h3>
                        </div>
                        <div class="col-lg-6">
                            <span class="close" data-aboutpmodal-id="{{ $item->id }}">&times;</span>
                        </div>
                    </div>
                    <form data-id="{{ $item->id }}" class="editaboutdescForm" a method="post" data-id="cid"
                        enctype="multipart/form-data">
                        <input type="hidden" id="cid" class="cid" value="{{ $item->id }}"
                            name="cid">
                        <input type="hidden" id="old_pic" class="old_pic" value="{{ $item->pic }}"
                            name="old_pic">
                        @csrf
                        <input type="hidden" name="slug" value="{{ $slug ?? '' }}">
                        <div class="card-body banner_card">
                            <div class="row">
                                <input type="hidden" value="{{ $item->id }}">
                                <div class="col-lg-6">
                                    <textarea name="desc" class="form-control editor" style="cursor: pointer;">{{ $item->desc }}
                                    </textarea>
                                </div>
                                <div class="col-lg-6">
                                    <button type="submit" class="btn btn-primary mt-1 w-20"
                                        id="submit-btn">SUBMIT</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        @endforeach
        </div>
        <div id="AddAbout" class="modal">
            <!-- Modal content -->
            <div class="modal-content">
                <div class="row">
                    <div class="col-lg-6">
                        <h3>Add About Card</h3>
                    </div>
                    <div class="col-lg-6">
                        <span class="close">&times;</span>
                    </div>
                </div>
                <form data-id="cid" class="addAboutForm" enctype="multipart/form-data" method="POST">
                    <input type="hidden" id="cid" class="cid" value="0" name="cid">
                    @csrf
                    <input type="hidden" name="slug" value="{{ $slug ?? '' }}">
                    <input type="hidden" id="type" name="type" value="add" />
                    <div class="card p-2">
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
                                <label for="" class="text-dark"> Upload Image </label>
                                <input type="file" name="pic" class="form-control" required>
                            </div>
                            <div class="col-lg-12">
                                <label for="" class=" text-dark"> Description </label>
                                <textarea name="desc" class="form-control editor"></textarea>
                            </div>
                            <div class="col-lg-1">
                                <button class="btn btn-primary mt-3">ADD</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>
    {{-- Vnet About stop --}}

    {{-- AFFORDABLE PRICING start --}}
    <section class="offer-area price-area pt-90 pb-90">
        <div class="container">
            <div class="offer-body hosting-body">
                <div class="webtext text-center" data-aos="fade-up">
                    <button  class="btn modal-trigger" data-target="plannormaltext{{ $single->id }}"><i class="ti ti-pencil edit_icon text-white"></i></button>
                    <button class="btn modal-trigger edit_ml"  data-target="planorangetext{{ $single->id }}"><i
                                class="ti ti-pencil edit_icon text-white"></i></button>
                    <h3 class="text-capitalize section-title title-white" id="plantitle-{{ $single->id }}"> {{ $single->price_title ?? '' }} <span>
                            {{ $single->price_orange_title ?? '' }} </span> </h3>
                    <p id="plandesc-{{ $single->id }}"> {!! nl2br($single->price_desc ?? '') !!}</p>
                   <button class="btn modal-trigger float-end"  data-target="plandesc{{ $single->id }}"><i
                            class="ti ti-pencil edit_icon text-white"></i></button>
                        
                </div>
            </div>
        </div>

        <!-- The Modal of plan noraml text -->
        <div class="modal" id="plannormaltext{{ $single->id }}">
            <!-- Modal content -->
            <div class="modal-content">
                <div class="row">
                    <div class="col-lg-6">
                        <h3>Update Plan Normal text</h3>
                    </div>
                    <div class="col-lg-6">
                        <span class="close" data-plannormalmodal-id="{{ $single->id }}">&times;</span>
                    </div>
                </div>
                <form id="plantitleForm" method="post">
                    <input type="hidden" id="cid" class="cid" value="{{ $single->id }}"
                    name="cid">
                    @csrf
                    <input type="hidden" name="slug" value="{{ $slug ?? '' }}">
                    <div class="card p-2">
                        <input type="text" name="title" class="form-control"
                            value="{{ $single->price_title ?? '' }}">
                        <div class="col-lg-6">
                            <button class="btn btn-primary mt-3">Update</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <!-- The Modal of plan orange text -->
        <div class="modal" id="planorangetext{{ $single->id }}">
            <!-- Modal content -->
            <div class="modal-content">
                <div class="row">
                    <div class="col-lg-6">
                        <h3>Update Plan Orange text</h3>
                    </div>
                    <div class="col-lg-6">
                        <span class="close" data-planorangemodal-id="{{ $single->id }}">&times;</span>
                    </div>
                </div>
                <form id="plansubtitleForm" action="{{ url('admin/webhosting/update-price-subtitle') }}" method="post">
                    <input type="hidden" id="cid" class="cid" value="{{ $single->id }}"
                    name="cid">
                    @csrf
                    <input type="hidden" name="slug" value="{{ $slug ?? '' }}">
                    <div class="card p-2">
                        <input type="text" name="orange_title" class="form-control"
                        value="{{ $single->price_orange_title ?? '' }}">
                        <div class="col-lg-6">
                            <button class="btn btn-primary mt-3">Update</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <!-- The Modal of plan description -->
        <div class="modal" id="plandesc{{ $single->id }}">
            <!-- Modal content -->
            <div class="modal-content">
                <div class="row">
                    <div class="col-lg-6">
                        <h3>Update Plan Description</h3>
                    </div>
                    <div class="col-lg-6">
                        <span class="close" data-plandescmodal-id="{{ $single->id }}">&times;</span>
                    </div>
                </div>
                <form class="plandescForm" method="post">
                    <input type="hidden" id="cid" class="cid" value="{{ $single->id }}"
                    name="cid">
                    @csrf
                    <input type="hidden" name="slug" value="{{ $slug ?? '' }}">
                    <div class="card p-2">
                        <textarea id="plandesc-{{ $single->id }}" name="desc" class="form-control editor">{{ $single->price_desc ?? '' }} </textarea>

                        <div class="col-lg-6">
                            <button class="btn btn-primary mt-3">Update</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>
    {{-- AFFORDABLE PRICING stop --}}

    {{-- VNET ASSURANCE strat --}}
    <div class="assurances_Data">
        <button class="btn btn-primary modal-trigger mt-5 add_ml mb-3" data-target="AddAssurance"><i class="ti ti-plus"></i> Add Assurance Card</button>
        <section id="Technical-Specification-4" class="linux-reseller">
            <div class="container">
                <div class="text-center assurdesc">
                    <button class="btn modal-trigger" data-target="assurancenormaltext{{ $single->id }}"><i class="ti ti-pencil edit_icon"></i></button>
                    <button class="btn modal-trigger edit_ml"  data-target="assuranceorangetext{{ $single->id }}"><i
                                class="ti ti-pencil edit_icon"></i></button>
                    <h3 class="section-title" id="assurancestitle-{{ $single->id }}">{{ $single->assurance_title ?? '' }} <span>{{ $single->assurance_orange_title ?? ""}}</span></h3>
                    <button class="btn modal-trigger"  data-target="assurancedesc{{ $single->id }}"><i
                        class="ti ti-pencil edit_icon"></i></button>
                    <p class="text-center" data-aos="fade-left" id="assurancedesc-{{ $single->id }}"> {!! nl2br($single->assurance_desc ?? '') !!} </p>
                </div>
                <div class="row mt-4 assurance_view">
                    @foreach ($assurance as $tech)
                        <div class="col-md-6 col-lg-4 column mt-15 assurancedata" id="{{ $tech->id }}">
                            <div class="card card1" id="assurance-{{ $tech->id }}">
                                <a class="delassurancebutton" data-id="{{ $tech->id }}" data-slug="{{ $slug }}"
                                    id="custom-a">
                                    <button class="btn btn-danger float-end"><i
                                            class="ti ti-trash"></i></button>
                                </a>
                                <div>
                                <button class="btn modal-trigger edit_ml" data-target="assuranceicon{{ $tech->id }}"><i
                                                class="ti ti-pencil edit_icon"></i></button>
                                    <!-- @if ($tech->icon == null)
                                    @else
                                    <button class="btn delete-assuranceicon-btn"
                                            data-assurance-id="{{ $tech->id }}">
                                            <i class="ti ti-trash edit_icon"></i>
                                        </button>
                                    @endif -->
                                </div>
                                <div class="icon-wrapper" id="assuranceicon-{{ $tech->id }}">
                                    <?php echo $tech->icon; ?>
                                </div>
                                <div>
                                    <button class="btn modal-trigger"  data-target="assurancetitle{{ $tech->id }}"><i
                                            class="ti ti-pencil edit_icon"></i></button>
                                </div> 
                                <h3 id="assurancetitle-{{ $tech->id }}">{{ $tech->title }} </h3>
                                <div class="p_margin">
                                    <div class="assurancelist_view-{{ $tech->id }}">
                                @foreach ($tech->VnetAssurancelist as $item)
                                <div class="assurancelistli-{{ $item->id }}">
                                <div>
                                    <p id="assurancelist-{{ $item->id }}"> <i class="fa fa-dot-circle-o circle_icon"></i>{{ $item->list }}
                                    </p>
                                </div>
                                <button class="btn modal-trigger edit_ml"  data-target="assurancelist{{ $item->id }}"><i
                                        class="ti ti-pencil edit_icon"></i></button>
                                <a id="custom-a" class="delassurancelistbutton" data-id="{{ $item->id }}"><i
                                        class="ti ti-trash edit_icon"></i></a>
                                </div>
                                @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
        <div class="assuranceformdata">
        @foreach ($assurance as $item)
            <!-- The Modal of assurance icon -->
            <div class="modal" id="assuranceicon{{ $item->id }}">
                <!-- Modal content -->
                <div class="modal-content">
                    <div class="row">
                        <div class="col-lg-6">
                            <h3>Update Assurance Icon</h3>
                        </div>
                        <div class="col-lg-6">
                            <span class="close" data-assuranceiconmodal-id="{{ $item->id }}">&times;</span>
                        </div>
                    </div>
                    <form class="assuranceiconForm" method="post" data-id="cid">
                    <input type="hidden" id="cid"
                        class="cid" value="{{ $item->id }}"
                        name="cid">
                    <input type="hidden" name="slug"
                        value="{{ $slug ?? '' }}">
                    @csrf
                    <div class="card p-2">
                        <div class="row">
                            <div class="col-lg-6">
                                <label for=""
                                    class="text-dark"> Icon
                                </label>
                                <input type="text" name="icon"
                                    class="form-control"
                                    value="{{ $item->icon }}">
                            </div>

                            <div class="col-lg-1">
                                <button
                                    class="btn btn-primary mt-3">ADD</button>
                            </div>
                        </div>
                    </div>
                </form>
                </div>
            </div>
            <!-- The Modal of assurance title -->
            <div class="modal" id="assurancetitle{{ $item->id }}">
                <!-- Modal content -->
                <div class="modal-content">
                    <div class="row">
                        <div class="col-lg-6">
                            <h3>Update Assurance Title</h3>
                        </div>
                        <div class="col-lg-6">
                            <span class="close" data-assurancetitlemodal-id="{{ $item->id }}">&times;</span>
                        </div>
                    </div>
                    <form class="assurancetitleForm"
                    method="post" data-id="cid">
                    <input type="hidden" id="cid"
                        class="cid" value="{{ $item->id }}"
                        name="cid">
                    <input type="hidden" name="slug"
                        value="{{ $slug ?? '' }}">
                    @csrf
                    <div class="card p-2">
                        <div class="row">
                            <div class="col-lg-6">
                                <input type="text" name="title"
                                class="form-control"
                                value="{{ $item->title }}">
                            </div>

                            <div class="col-lg-1">
                                <button
                                    class="btn btn-primary mt-3">ADD</button>
                            </div>
                        </div>
                    </div>
                </form>
                </div>
            </div>
            @foreach ($item->VnetAssurancelist as $list)
                <!-- The Modal of assurance list -->
                <div class="modal" id="assurancelist{{ $list->id }}">
                    <!-- Modal content -->
                    <div class="modal-content">
                        <div class="row">
                            <div class="col-lg-6">
                                <h3>UPDATE VNET ASSURANCE LIST</h3>
                            </div>
                            <div class="col-lg-6">
                                <span class="close" data-assurancelistmodal-id="{{ $list->id }}">&times;</span>
                            </div>
                        </div>
                        <form data-id="{{ $list->id }}" id="EditAssuranceListForm"
                            method="post" enctype="multipart/form-data"
                            id="post-form" data-id="cid">
                            <input type="hidden" id="cid"
                                class="cid"
                                value="{{ $list->id }}"
                                name="cid">
                            <input type="hidden" id="title_id"
                                class="title_id"
                                value="{{ $list->title_id }}"
                                name="title_id">
                            <input type="hidden" name="slug"
                                value="{{ $slug ?? '' }}">
                            @csrf

                            <div class="card p-2">
                                <div class="row">
                                    <div class="col-lg-8">
                                        <label for=""
                                            class="text-dark">
                                            list
                                        </label>
                                        <input type="text"
                                            name="list"
                                            class="form-control"
                                            value="{{ $list->list }}"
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
            @endforeach
        @endforeach
        </div>
        <!-- The Modal of assurance noraml text -->
        <div class="modal" id="assurancenormaltext{{ $single->id }}">
            <!-- Modal content -->
            <div class="modal-content">
                <div class="row">
                    <div class="col-lg-6">
                        <h3>Update Assurance Normal text</h3>
                    </div>
                    <div class="col-lg-6">
                        <span class="close" data-assurancenormalmodal-id="{{ $single->id }}">&times;</span>
                    </div>
                </div>
                <form id="assurancestitleForm" method="post">
                    <input type="hidden" id="cid" class="cid" value="{{ $single->id }}"
                    name="cid">
                    @csrf
                    <input type="hidden" name="slug" value="{{ $slug ?? '' }}">
                    <div class="card p-2">
                        <input type="text" name="title" class="form-control"
                            value="{{ $single->assurance_title ?? '' }}">
                        <div class="col-lg-6">
                            <button class="btn btn-primary mt-3">Update</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <!-- The Modal of assurance orange text -->
        <div class="modal" id="assuranceorangetext{{ $single->id }}">
            <!-- Modal content -->
            <div class="modal-content">
                <div class="row">
                    <div class="col-lg-6">
                        <h3>Update Assurance Orange text</h3>
                    </div>
                    <div class="col-lg-6">
                        <span class="close" data-assuranceorangemodal-id="{{ $single->id }}">&times;</span>
                    </div>
                </div>
                <form id="assurancesubtitleForm" method="post">
                    <input type="hidden" id="cid" class="cid" value="{{ $single->id }}"
                    name="cid">
                    @csrf
                    <input type="hidden" name="slug" value="{{ $slug ?? '' }}">
                    <div class="card p-2">
                        <input type="text" name="orange_title" class="form-control"
                        value="{{ $single->assurance_orange_title ?? '' }}">
                        <div class="col-lg-6">
                            <button class="btn btn-primary mt-3">Update</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <!-- The Modal of assurance description -->
        <div class="modal" id="assurancedesc{{ $single->id }}">
            <!-- Modal content -->
            <div class="modal-content">
                <div class="row">
                    <div class="col-lg-6">
                        <h3>Update Assurance Description</h3>
                    </div>
                    <div class="col-lg-6">
                        <span class="close" data-assurancedescmodal-id="{{ $single->id }}">&times;</span>
                    </div>
                </div>
                <form id="assurancedescForm" method="post">
                    <input type="hidden" id="cid" class="cid" value="{{ $single->id }}"
                    name="cid">
                    @csrf
                    <input type="hidden" name="slug" value="{{ $slug ?? '' }}">
                    <div class="card p-2">
                        <textarea name="desc" class="form-control editor">{{ $single->assurance_desc ?? '' }} </textarea>

                        <div class="col-lg-6">
                            <button class="btn btn-primary mt-3">Update</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <div id="AddAssurance" class="modal">
            <!-- Modal content -->
            <div class="modal-content">
                <div class="row">
                    <div class="col-lg-6">
                        <h3>ADD VNET ASSURANCE TITLE</h3>
                    </div>
                    <div class="col-lg-6">
                        <span class="close">&times;</span>
                    </div>
                </div>
                <form method="post" data-id="cid" id="addAssuranceForm">
                    <input type="hidden" id="cid" class="cid"
                        value="0" name="cid">
                    <input type="hidden" name="slug"
                        value="{{ $slug ?? '' }}">
                    <input type="hidden" id="type" name="type" value="add" />
                    @csrf

                    <div class="card p-2">
                        <div class="row">
                            <div class="col-lg-8">
                                <label for="" class="text-dark"> Title </label>
                                <input type="text" name="title"
                                    class="form-control">
                            </div>
                            <div class="col-lg-4">

                                <label for="" class="text-dark"> Icon </label>
                                <input type="text" name="icon"
                                    class="form-control">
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
                <h3 class="mt-3">ADD VNET ASSURANCE CARD</h3>
                <form method="post" data-id="cid">
                    <input type="hidden" id="cid" class="cid" value="0" name="cid">
                    <input type="hidden" id="type" name="type" value="add" />
                    <input type="hidden" name="slug" class="slug" value="{{ $slug ?? '' }}">
                    @csrf
                    <label for="" class="text-dark"> Select Card </label>
                    <select name="card_id" class="form-control selectassurancetitle" id="selectassurancetitle">
                        @foreach ($assurance as $item)
                            <option value="{{ $item->id ?? '' }}">
                                {{ $item->title ?? '' }}
                            </option>
                        @endforeach
                    </select>
                    <input type="text" name="list" id="list" class="form-control assurancelist" placeholder="list item...">
                    <button id="addassurancelist" class="btn btn-primary mt-3 addassurancelist">ADD</button>
                </form>
            </div>
        </div>
    </div>
    {{-- VNET ASSURANCE stop --}}

    {{-- MIGRATION START --}}
        <section id="design supoport-main" class="design supoport-main">
            {{-- <a href="#" class="modal-trigger mt-2 add_ml mb-3"> --}}
                <button class="btn btn-primary modal-trigger mt-2 add_ml"  data-target="Addmigration"><i class="ti ti-plus"></i> Add Migration Card</button>
            {{-- </a> --}}
            <div class="container">
                <div class="row align-items-center migration_view">
                    @foreach($migration as $mig)
                    <div class="col-lg-12 d-flex flex_wrap mt-5" id="migration-{{ $mig->id }}">
                        <a class="delmigbutton" data-id="{{ $mig->id }}" data-slug="{{ $slug }}">
                            <button class="btn btn-danger mt-1"><i
                                    class="fa fa-trash"></i></button>
                        </a>
                        <div class="col-xl-7 col-lg-7 col-md-12 col-sm-12 text-left" data-aos="fade-left">
                            <div class="stats-text">
                                <div class="home-text">
                                    <button class="btn"><i
                                            class="ti ti-pencil edit_icon text-white modal-trigger"  data-target="mignormaltext{{ $mig->id }}"></i></button>
                                    {{-- @if ($mig->title == null)
                                    @else
                                        <button class="btn delete-migtitle-btn" data-mig-id="{{ $mig->id }}">
                                            <i class="ti ti-trash text-white"></i>
                                        </button>
                                    @endif --}}
                                    <button class="btn modal-trigger edit_ml"  data-target="migorangetext{{ $mig->id }}"><i
                                                class="ti ti-pencil edit_icon text-white"></i></button>
                                    {{-- @if ($mig->orange_title == null)
                                    @else
                                        <button class="btn delete-migorangetitle-btn"
                                            data-mig-id="{{ $mig->id }}">
                                            <i class="ti ti-trash text-white"></i>
                                        </button>
                                    @endif --}}
                                
                                <h3 class="section-title title-white" id="migtitle-{{ $mig->id }}">{{ $mig->title ?? '' }} <span id="migorangetitle-{{ $mig->id }}">{{ $mig->orange_title ?? ""}}</h3>
                                    <button class="btn modal-trigger" data-target="migdesc{{ $mig->id }}"><i
                                        class="ti ti-pencil edit_icon text-white"></i></button>
                                    {{-- @if ($mig->desc == null)
                                    @else
                                        <button class="btn delete-migdesc-btn"
                                            data-mig-id="{{ $mig->id }}">
                                            <i class="ti ti-trash text-white"></i>
                                        </button>
                                    @endif --}}
                                    <p class="mb-50 text-white" id="migdesc-{{ $mig->id }}">{!! nl2br($mig->desc ?? '') !!} </p>
                                    <a href="{{$mig->link ?? ''}}" id="miglink-{{ $mig->id }}"><button class="talk btn-custom-primary btn-yellow">Call
                                        us</button></a>
                                    <button class="btn modal-trigger edit_ml"  data-target="miglink{{ $mig->id }}"><i
                                            class="ti ti-pencil edit_icon text-white"></i></button>
                                    {{-- @if ($mig->link == null)
                                    @else
                                        <button class="btn delete-miglink-btn"
                                            data-mig-id="{{ $mig->id }}">
                                            <i class="ti ti-trash text-white"></i>
                                        </button>
                                    @endif --}}
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-5 col-lg-5 col-md-12 col-sm-12 col-12 text-left" data-aos="fade-right">
                            {{-- @if ($mig->pic == null)
                            @else
                                <button class="btn delete-migimage-btn mt-3" data-mig-id="{{ $mig->id }}">
                                    <i class="ti ti-trash text-white"></i>
                                </button>
                            @endif --}}
                            <button class="btn modal-trigger mt-3" data-target="migimage{{ $mig->id }}"><i class="ti ti-pencil edit_icon text-white"></i></button>
                            <img id="migimage-{{ $mig->id }}" src="{{ asset('web/images/webhosting/' . $mig->pic) }}"
                                class="img-fluid" alt="support">
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </section>
		<div class="migrationformdata">
        @foreach ($migration as $item)
            <!-- The Modal of migration image -->
            <div class="modal" id="migimage{{ $item->id }}">
                <!-- Modal content -->
                <div class="modal-content">
                    <div class="row">
                        <div class="col-lg-6">
                            <h3>Update Migration Image</h3>
                        </div>
                        <div class="col-lg-6">
                            <span class="close" data-migimgmodal-id="{{ $item->id }}">&times;</span>
                        </div>
                    </div>
                    <form class="migimageForm" method="post" data-id="cid"
                        enctype="multipart/form-data">
                        <input type="hidden" id="cid" class="cid" value="{{ $item->id }}"
                            name="cid">
                        <input type="hidden" id="old_pic" class="old_pic" value="{{ $item->pic }}"
                            name="old_pic">
                        @csrf
                        <input type="hidden" name="slug" value="{{ $slug ?? '' }}">
                        <div class="card-body banner_card">
                            <div class="row">
                                <input type="hidden" value="{{ $item->id }}">
                                <div class="col-lg-6">
                                    <input type="file" name="pic"
                                    class="form-control">
                                    <img src="{{ asset('web/images/webhosting/' . $item->pic) }}"
                                    alt="#" width="100">
                                </div>
                                <div class="col-lg-6">
                                    <button class="btn btn-primary mt-3">Update</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <!-- The Modal of migration noraml text -->
            <div class="modal" id="mignormaltext{{ $item->id }}">
                <!-- Modal content -->
                <div class="modal-content">
                    <div class="row">
                        <div class="col-lg-6">
                            <h3>Update Migration Normal text</h3>
                        </div>
                        <div class="col-lg-6">
                            <span class="close" data-mignormalmodal-id="{{ $item->id }}">&times;</span>
                        </div>
                    </div>
                    <form class="migtitleForm" method="post" data-id="cid"
                        enctype="multipart/form-data">
                        <input type="hidden" id="cid" class="cid" value="{{ $item->id }}"
                            name="cid">
                        <input type="hidden" id="old_pic" class="old_pic" value="{{ $item->pic }}"
                            name="old_pic">
                        @csrf
                        <input type="hidden" name="slug" value="{{ $slug ?? '' }}">
                        <div class="card-body banner_card">
                            <div class="row">
                                <input type="hidden" value="{{ $item->id }}">
                                <div class="col-lg-6">
                                    <input type="text" name="title" class="form-control"
                                        value="{{ $item->title }}">
                                </div>
                                <div class="col-lg-6">
                                    <button class="btn btn-primary mt-3">Update</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <!-- The Modal of migration orange text -->
            <div class="modal" id="migorangetext{{ $item->id }}">
                <!-- Modal content -->
                <div class="modal-content">
                    <div class="row">
                        <div class="col-lg-6">
                            <h3>Update Migration Normal text</h3>
                        </div>
                        <div class="col-lg-6">
                            <span class="close" data-migorangemodal-id="{{ $item->id }}">&times;</span>
                        </div>
                    </div>
                    <form class="migsubtitleForm" method="post"
                        data-id="cid" enctype="multipart/form-data">
                        <input type="hidden" id="cid" class="cid" value="{{ $item->id }}"
                            name="cid">
                        <input type="hidden" id="old_pic" class="old_pic" value="{{ $item->pic }}"
                            name="old_pic">
                        @csrf
                        <input type="hidden" name="slug" value="{{ $slug ?? '' }}">
                        <div class="card-body banner_card">
                            <div class="row">
                                <div class="col-lg-6">
                                    <input type="hidden" value="{{ $item->id }}">
                                    <input type="text" name="orange_title" class="form-control"
                                        value="{{ $item->orange_title }}">
                                </div>
                                <div class="col-lg-6">
                                    <button class="btn btn-primary mt-3">Update</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <!-- The Modal of migration description -->
            <div class="modal" id="migdesc{{ $item->id }}">
                <!-- Modal content -->
                <div class="modal-content">
                    <div class="row">
                        <div class="col-lg-6">
                            <h3>Update Migration Description</h3>
                        </div>
                        <div class="col-lg-6">
                            <span class="close" data-migdescmodal-id="{{ $item->id }}">&times;</span>
                        </div>
                    </div>
                    <form class="migdescForm" method="post" data-id="cid"
                        enctype="multipart/form-data">
                        <input type="hidden" id="cid" class="cid" value="{{ $item->id }}"
                            name="cid">
                        <input type="hidden" id="old_pic" class="old_pic" value="{{ $item->pic }}"
                            name="old_pic">
                        @csrf
                        <input type="hidden" name="slug" value="{{ $slug ?? '' }}">
                        <div class="card-body banner_card">
                            <div class="row">
                                <input type="hidden" value="{{ $item->id }}">
                                <div class="col-lg-6">
                                    <textarea name="desc" class="form-control editor" style="cursor: pointer;">{{ $item->desc }}
                                    </textarea>
                                </div>
                                <div class="col-lg-6">
                                    <button class="btn btn-primary mt-3">Update</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <!-- The Modal of migration description -->
            <div class="modal" id="miglink{{ $item->id }}">
                <!-- Modal content -->
                <div class="modal-content">
                    <div class="row">
                        <div class="col-lg-6">
                            <h3>Update Migration Link</h3>
                        </div>
                        <div class="col-lg-6">
                            <span class="close" data-miglinkmodal-id="{{ $item->id }}">&times;</span>
                        </div>
                    </div>
                    <form class="miglinkForm" method="post" data-id="cid"
                        enctype="multipart/form-data">
                        <input type="hidden" id="cid" class="cid" value="{{ $item->id }}"
                            name="cid">
                        <input type="hidden" id="old_pic" class="old_pic" value="{{ $item->pic }}"
                            name="old_pic">
                        @csrf
                        <input type="hidden" name="slug" value="{{ $slug ?? '' }}">
                        <div class="card-body banner_card">
                            <div class="row">
                                <input type="hidden" value="{{ $item->id }}">
                                <div class="col-lg-6">
                                    <input type="text" name="link"
                                    class="form-control"
                                    value="{{ $mig->link ?? '' }}">
                                </div>
                                <div class="col-lg-6">
                                    <button class="btn btn-primary mt-3">Update</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        @endforeach
		</div>
        <div id="Addmigration" class="modal">
            <!-- Modal content -->
            <div class="modal-content">
                <div class="row">
                    <div class="col-lg-6"> 
                        <h3>ADD MIGRATION CARD</h3>
                    </div>
                    <div class="col-lg-6">
                        <span class="close">&times;</span>
                    </div>
                </div>
                <form class="addMigrationForm" method="post"
                enctype="multipart/form-data" data-id="cid">
                <input type="hidden" id="cid" class="cid" value="0"
                    name="cid">
                @csrf
                <input type="hidden" name="slug" value="{{ $slug ?? '' }}">
                <div class="card p-2">
                    <div class="row">
                        <div class="col-lg-6">
                            <label for="" class="text-dark">Default Title </label>
                            <input type="text" name="title" class="form-control"
                                required>
                        </div>
                        <div class="col-lg-6">
                            <label for="" class="text-dark">Orange Title </label>
                            <input type="text" name="orange_title" class="form-control"
                                required>
                        </div>
                        <div class="col-lg-6">
                            <label for="" class="text-dark"> Upload Image </label>
                            <input type="file" name="pic" class="form-control"
                                required>
                        </div>
                        <div class="col-lg-6">
                            <label for="" class=" text-dark"> Description </label>
                            <textarea name="desc" class="form-control editor">
                    </textarea>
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
            </div>
        </div>
    {{-- MIGRATION END --}}
    
    {{-- Why Choose VNET area start --}}
    <section class="popular-product-area vnetarea vnet-sction" style="padding: 50px 0px 80px;">
       <button class="btn btn-primary modal-trigger mt-2 add_ml mb-3" data-target="Addwhychoose"><i class="ti ti-plus"></i> Add Why Choose Vnet? Card</button>
        <div class="container text-center">
            <button class="btn modal-trigger" data-target="whyvnetnormaltext{{ $single->id }}"><i
                        class="ti ti-pencil edit_icon"></i></button>
           <button class="btn modal-trigger edit_ml"  data-target="whyvnetorangetext{{ $single->id }}"><i
                    class="ti ti-pencil edit_icon"></i></button>
            <h3 class="section-title" id="whyvnettitle-{{ $single->id }}">{{ $single->why_vnet_title ?? '' }}  
              <span class="text-capitalize">{{ $single->why_vnet_orange_title ?? '' }}</span> 
            </h3>
            <center class="choosedesc">
                {{-- <p>{{ $single->why_vnet_desc ?? '' }}</p> --}}
                <p id="whyvnetdesc-{{ $single->id }}">{!! nl2br($single->why_vnet_desc ?? '') !!}</p>
                <button class="btn modal-trigger edit_ml" data-target="whyvnetdesc{{ $single->id }}"><i
                    class="ti ti-pencil edit_icon"></i></button>
            </center>
            <div class="row row-cols-1 row-cols-sm-1 row-cols-md-2 row-cols-lg-2 row-cols-xxl-3 justify-content-center mt-5 support_view">
                @foreach ($supports as $item)
                    <div class="col" id="support-{{ $item->id }}">
                        <div class="why-vnet-hosting match-height-item">
                            <span class="why-vnet-img" id="supporticon-{{ $item->id }}">
                                {!! nl2br($item->icon ?? '') !!}
                            </span>
                            <div class="support_icon">
                                <button class="btn modal-trigger"  data-target="supporticon{{ $item->id }}"><i
                                        class="ti ti-pencil edit_icon"></i></button>
                             
                            </div>
                            <div class="why-vnet-content supdesc-{{ $item->id }}">
                                {{-- <h5> {{ $item->title ?? '' }}</h5> --}}
                                <h5  id="supporttitle-{{ $item->id }}">{!! nl2br($item->title ?? '') !!}
                                  
                                  
                                </h5>
								  <button class="btn modal-trigger" data-target="supporttitle{{ $item->id }}"><i
                                            class="ti ti-pencil edit_icon"></i></button>
                                {{-- <p> {{ $item->desc ?? '' }}</p> --}}
                                <p  id="supportdesc-{{ $item->id }}"> {!! nl2br($item->desc ?? '') !!}</p>
                                <button class="btn modal-trigger" data-target="supportdesc{{ $item->id }}"><i
                                        class="ti ti-pencil edit_icon"></i></button>
                              
                            </div>
                            <a class="delsupportbutton" data-id="{{ $item->id }}" data-slug="{{ $slug }}">
                                <button class="btn btn-danger"><i
                                        class="fa fa-trash"></i></button>
                            </a>
                        </div>
                    </div>
                @endforeach

            </div>
        </div>
		<div class="whychooseformdata">
        @foreach ($supports as $item)
            <!-- The Modal of support icon -->
            <div class="modal" id="supporticon{{ $item->id }}">
                <!-- Modal content -->
                <div class="modal-content">
                    <div class="row">
                        <div class="col-lg-6">
                            <h4>Update Support Icon</h4>
                        </div>
                        <div class="col-lg-6">
                            <span class="close" data-supporticonmodal-id="{{ $item->id }}">&times;</span>
                        </div>
                    </div>
                    <form data-id="{{ $item->id }}" class="supporticonForm" id="supporticonForm"
                    method="post" data-id="cid">
                    <input type="hidden" id="cid"
                        class="cid" value="{{ $item->id }}"
                        name="cid">
                    <input type="hidden" name="slug"
                        value="{{ $slug ?? '' }}">
                    @csrf
                    <div class="card p-2">
                        <div class="row">
                            <div class="col-lg-6">
                                <label for=""
                                    class="text-dark"> Icon
                                </label>
                                <input type="text" name="icon"
                                    class="form-control"
                                    value="{{ $item->icon }}">
                            </div>

                            <div class="col-lg-1">
                                <button
                                    class="btn btn-primary mt-3">ADD</button>
                            </div>
                        </div>
                    </div>
                </form>
                </div>
            </div>
            <!-- The Modal of support title -->
            <div class="modal" id="supporttitle{{ $item->id }}">
                <!-- Modal content -->
                <div class="modal-content">
                    <div class="row">
                        <div class="col-lg-6">
                            <h4>Update Support Title</h4>
                        </div>
                        <div class="col-lg-6">
                            <span class="close" data-supporttitlemodal-id="{{ $item->id }}">&times;</span>
                        </div>
                    </div>
                    <form data-id="{{ $item->id }}" class="supporttitleForm"  id="supporttitleForm"
                    method="post" data-id="cid">
                    <input type="hidden" id="cid"
                        class="cid" value="{{ $item->id }}"
                        name="cid">
                    <input type="hidden" name="slug"
                        value="{{ $slug ?? '' }}">
                    @csrf
                    <div class="card p-2">
                        <div class="row">
                            <div class="col-lg-6">
                                <label for=""
                                    class="text-dark"> Title
                                </label>
                                <input type="text" name="title"
                                class="form-control"
                                value="{{ $item->title ?? '' }}"
                                required>
                            </div>

                            <div class="col-lg-1">
                                <button
                                    class="btn btn-primary mt-3">ADD</button>
                            </div>
                        </div>
                    </div>
                </form>
                </div>
            </div>
            <!-- The Modal of support Desc -->
            <div class="modal" id="supportdesc{{ $item->id }}">
                <!-- Modal content -->
                <div class="modal-content">
                    <div class="row">
                        <div class="col-lg-6">
                            <h4>Update Support Description</h4>
                        </div>
                        <div class="col-lg-6">
                            <span class="close" data-supportdescmodal-id="{{ $item->id }}">&times;</span>
                        </div>
                    </div>
                    <form data-id="{{ $item->id }}" class="supportdescForm" id="supportdescForm"
                    method="post" data-id="cid">
                    <input type="hidden" id="cid"
                        class="cid" value="{{ $item->id }}"
                        name="cid">
                    <input type="hidden" name="slug"
                        value="{{ $slug ?? '' }}">
                    @csrf
                    <div class="card p-2">
                        <div class="row">
                            <div class="col-lg-6">
                                <textarea name="desc" class="form-control editor">{{ $item->desc ?? '' }}</textarea>
                            </div>

                            <div class="col-lg-1">
                                <button
                                    class="btn btn-primary mt-3">ADD</button>
                            </div>
                        </div>
                    </div>
                </form>
                </div>
            </div>
        @endforeach
		</div>
        <!-- The Modal of why choose vnet noraml text -->
        <div class="modal" id="whyvnetnormaltext{{ $single->id }}">
            <!-- Modal content -->
            <div class="modal-content">
                <div class="row">
                    <div class="col-lg-6">
                        <h4>Update Why Choose Vnet Normal text</h4>
                    </div>
                    <div class="col-lg-6">
                        <span class="close" data-whyvnetnormalmodal-id="{{ $single->id }}">&times;</span>
                    </div>
                </div>
                <form id="whyvnettitleForm" method="post">
                    <input type="hidden" id="cid" class="cid" value="{{ $single->id }}"
                    name="cid">
                    @csrf
                    <input type="hidden" name="slug" value="{{ $slug ?? '' }}">
                    <div class="card p-2">
                        <input type="text" name="title" class="form-control"
                            value="{{ $single->why_vnet_title ?? '' }}">
                        <div class="col-lg-6">
                            <button class="btn btn-primary mt-3">Update</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <!-- The Modal of why choose vnet orange text -->
        <div class="modal" id="whyvnetorangetext{{ $single->id }}">
            <!-- Modal content -->
            <div class="modal-content">
                <div class="row">
                    <div class="col-lg-6">
                        <h4>Update Why Choose Vnet Orange text</h4>
                    </div>
                    <div class="col-lg-6">
                        <span class="close" data-whyvnetorangemodal-id="{{ $single->id }}">&times;</span>
                    </div>
                </div>
                <form id="whyvnetsubtitleForm" method="post">
                    <input type="hidden" id="cid" class="cid" value="{{ $single->id }}"
                    name="cid">
                    @csrf
                    <input type="hidden" name="slug" value="{{ $slug ?? '' }}">
                    <div class="card p-2">
                        <input type="text" name="orange_title" class="form-control"
                        value="{{ $single->why_vnet_orange_title ?? '' }}">
                        <div class="col-lg-6">
                            <button class="btn btn-primary mt-3">Update</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <!-- The Modal of why choose vnet description -->
        <div class="modal" id="whyvnetdesc{{ $single->id }}">
            <!-- Modal content -->
            <div class="modal-content">
                <div class="row">
                    <div class="col-lg-6">
                        <h4>Update Why Choose Vnet Description</h4>
                    </div>
                    <div class="col-lg-6">
                        <span class="close" data-whyvnetdescmodal-id="{{ $single->id }}">&times;</span>
                    </div>
                </div>
                <form id="whyvnetdescForm" method="post">
                    <input type="hidden" id="cid" class="cid" value="{{ $single->id }}"
                    name="cid">
                    @csrf
                    <input type="hidden" name="slug" value="{{ $slug ?? '' }}">
                    <div class="card p-2">
                        <textarea name="desc" class="form-control editor">{{ $single->why_vnet_desc ?? '' }} </textarea>

                        <div class="col-lg-6">
                            <button class="btn btn-primary mt-3">Update</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <div id="Addwhychoose" class="modal">
            <!-- Modal content -->
            <div class="modal-content">
                <div class="row">
                    <div class="col-lg-6"> 
                        <h4>ADD WHY WE CHOOSE VNET? CARD</h4>
                    </div>
                    <div class="col-lg-6">
                        <span class="close">&times;</span>
                    </div>
                </div>
                <form id="addSupportForm" method="post"
                    data-id="cid">
                    <input type="hidden" id="cid" class="cid" value="0"
                        name="cid">
                    <input type="hidden" id="type" name="type" value="add" />
                    @csrf
                    <input type="hidden" name="slug" value="{{ $slug ?? '' }}">
                    <div class="card p-2">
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
                                <a href="https://fontawesome.com/icons" target="_blank">View Icon
                                    List</a><br>
                                <label for="" class="text-dark"> Icon </label>
                                <input type="text" name="icon" class="form-control">
                            </div>
                            <div class="col-lg-6">
                                <button class="btn btn-primary mt-3">ADD</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>
    {{-- Why Choose VNET area stop --}}

    {{-- Features strat --}}
        <section class="whyarewe" style="background:url({{ asset('web/home/images/blue-light-bg.png') }}) center no-repeat">
            <button class="btn btn-primary modal-trigger mt-2 add_ml mb-3" data-target="AddFeature"><i class="ti ti-plus"></i> Add Feature Card</button>
            <div class="container">
                <div class="white-text text-center featdesc">
                    <button class="btn modal-trigger"  data-target="featurenormaltext{{ $single->id }}"><i
                            class="ti ti-pencil edit_icon text-white"></i></button>
                    <button class="btn modal-trigger edit_ml" data-target="featureorangetext{{ $single->id }}"><i
                                class="ti ti-pencil edit_icon text-white"></i></button>
                    <h3 class="text-white" data-aos="fade-up"  id="featuretitle-{{ $single->id }}"> {{  $single->feature_title ?? '' }}<span>
                        {{  $single->feature_orange_title ?? '' }}</span></h3>

                    <p data-aos="fade-right" id="featuredesc-{{ $single->id }}">{!!nl2br($single->feature_desc ?? '') !!} </p>
                    <button class="btn modal-trigger edit_ml" data-target="featuredesc{{ $single->id }}"><i
                        class="ti ti-pencil edit_icon text-white"></i></button>
                </div>
                <div class="standard-features-row stdftrboxmain" data-aos="fade-up">
                    <div class="row pt-5 feature_view">
                        @foreach ($features as $item)
                            <div class="col-xl-3 col-lg-3 col-md-3 col-sm-6 col-12 box" id="feature-{{ $item->id }}">
                                <div class="standard-features-col stdftrbox match-height-item">
                                    <a class="float-end delfeaturetbutton" data-id="{{ $item->id }}" data-slug="{{ $slug }}">
                                        <button class="btn btn-danger"><i
                                                class="fa fa-trash"></i></button>
                                    </a>
                                    <button class="btn modal-trigger edit_ml"  data-target="featureicon{{ $item->id }}"><i
                                            class="ti ti-pencil edit_icon text-white"></i></button>
                                   
                                    <h3 id="featureicon-{{ $item->id }}">{!! nl2br($item->icon ?? '') !!} </h3>
                                <button class="btn modal-trigger" data-target="featuretitle{{ $item->id }}"><i
                                            class="ti ti-pencil edit_icon text-white"></i></button>
                                  
                                    <h5 class="featurestitle-{{ $item->id }}">{{ $item->title ?? '' }} </h5>
                                    <button class="btn modal-trigger" data-target="featuredesc{{ $item->id }}"><i
                                            class="ti ti-pencil edit_icon text-white"></i></button>
                                   
                                    <p class="text-white" id="featuredesc-{{ $item->id }}">{!! nl2br($item->desc ?? '') !!}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
		<div class="featureformdata">
        @foreach ($features as $item)
            <!-- The Modal of Feature icon -->
            <div class="modal" id="featureicon{{ $item->id }}">
                <!-- Modal content -->
                <div class="modal-content">
                    <div class="row">
                        <div class="col-lg-6">
                            <h4>Update Feature Icon</h4>
                        </div>
                        <div class="col-lg-6">
                            <span class="close" data-featureiconmodal-id="{{ $item->id }}">&times;</span>
                        </div>
                    </div>
                   
                    {{-- action="{{ url('admin/webhosting/add-feature-card-icon') }}" --}}
                    <form data-id="{{ $item->id }}" class="featureiconForm" id="featureiconForm" method="post" data-id="cid"  enctype="multipart/form-data">
                    <input type="hidden" id="cid"
                        class="cid" value="{{ $item->id }}"
                        name="cid">
                    <input type="hidden" name="slug"
                        value="{{ $slug ?? '' }}">
                    @csrf
                    <div class="card p-2">
                        <div class="row">
                            <div class="col-lg-6">
                                <input type="text" name="icon"
                                    class="form-control"
                                    value="{{ $item->icon }}">
                            </div>

                            <div class="col-lg-1">
                                <button
                                    class="btn btn-primary mt-3">ADD</button>
                            </div>
                        </div>
                    </div>
                </form>
                </div>
            </div>
            <!-- The Modal of Feature title -->
            <div class="modal" id="featuretitle{{ $item->id }}">
                <!-- Modal content -->
                <div class="modal-content">
                    <div class="row">
                        <div class="col-lg-6">
                            <h4>Update Feature Title</h4>
                        </div>
                        <div class="col-lg-6">
                            <span class="close" data-featuretitlemodal-id="{{ $item->id }}">&times;</span>
                        </div>
                    </div>
                    <form data-id="{{ $item->id }}" class="featuretitlesForm"
                    method="post" data-id="cid">
                    <input type="hidden" id="cid"
                        class="cid" value="{{ $item->id }}"
                        name="cid">
                    <input type="hidden" name="slug"
                        value="{{ $slug ?? '' }}">
                    @csrf
                    <div class="card p-2">
                        <div class="row">
                            <div class="col-lg-6">
                                <input type="text" name="title"
                                class="form-control"
                                value="{{ $item->title ?? '' }}"
                                required>
                            </div>

                            <div class="col-lg-1">
                                <button
                                    class="btn btn-primary mt-3">ADD</button>
                            </div>
                        </div>
                    </div>
                </form>
                </div>
            </div>
            <!-- The Modal of Feature Desc -->
            <div class="modal" id="featuredesc{{ $item->id }}">
                <!-- Modal content -->
                <div class="modal-content">
                    <div class="row">
                        <div class="col-lg-6">
                            <h4>Update Feature Description</h4>
                        </div>
                        <div class="col-lg-6">
                            <span class="close" data-featuredescmodal-id="{{ $item->id }}">&times;</span>
                        </div>
                    </div>
                    <form
                  data-id="{{ $item->id }}" class="featuredescForm"
                    method="post" data-id="cid">
                    <input type="hidden" id="cid"
                        class="cid" value="{{ $item->id }}"
                        name="cid">
                    <input type="hidden" name="slug"
                        value="{{ $slug ?? '' }}">
                    @csrf
                    <div class="card p-2">
                        <div class="row">
                            <div class="col-lg-6">
                                <textarea name="desc" class="form-control editor">{{ $item->desc ?? '' }}</textarea>
                            </div>

                            <div class="col-lg-1">
                                <button
                                    class="btn btn-primary mt-3">ADD</button>
                            </div>
                        </div>
                    </div>
                </form>
                </div>
            </div>
        @endforeach
		</div>
        <!-- The Modal of Feature noraml text -->
        <div class="modal" id="featurenormaltext{{ $single->id }}">
            <!-- Modal content -->
            <div class="modal-content">
                <div class="row">
                    <div class="col-lg-6">
                        <h4>Update Feature Normal text</h4>
                    </div>
                    <div class="col-lg-6">
                        <span class="close" data-featurenormalmodal-id="{{ $single->id }}">&times;</span>
                    </div>
                </div>
                <form id="featuretitleForm" method="post">
                    <input type="hidden" id="cid" class="cid" value="{{ $single->id }}"
                    name="cid">
                    @csrf
                    <input type="hidden" name="slug" value="{{ $slug ?? '' }}">
                    <div class="card p-2">
                        <input type="text" name="title" class="form-control"
                            value="{{ $single->feature_title ?? '' }}">
                        <div class="col-lg-6">
                            <button class="btn btn-primary mt-3">Update</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <!-- The Modal of Feature orange text -->
        <div class="modal" id="featureorangetext{{ $single->id }}">
            <!-- Modal content -->
            <div class="modal-content">
                <div class="row">
                    <div class="col-lg-6">
                        <h4>Update Feature Orange text</h4>
                    </div>
                    <div class="col-lg-6">
                        <span class="close" data-featureorangemodal-id="{{ $single->id }}">&times;</span>
                    </div>
                </div>
                <form class="featuresubtitleForm"  id="featuresubtitleForm" method="post">
                    <input type="hidden" id="cid" class="cid" value="{{ $single->id }}"
                    name="cid">
                    @csrf
                    <input type="hidden" name="slug" value="{{ $slug ?? '' }}">
                    <div class="card p-2">
                        <input type="text" name="orange_title" class="form-control"
                        value="{{ $single->feature_orange_title ?? '' }}">
                        <div class="col-lg-6">
                            <button class="btn btn-primary mt-3">Update</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <!-- The Modal of Feature description -->
        <div class="modal" id="featuredesc{{ $single->id }}">
            <!-- Modal content -->
            <div class="modal-content">
                <div class="row">
                    <div class="col-lg-6">
                        <h4>Update Feature Description</h4>
                    </div>
                    <div class="col-lg-6">
                        <span class="close" data-featuredescmodal-id="{{ $single->id }}">&times;</span>
                    </div>
                </div>
                <form class="featuredescForm" id="featuredescForm" method="post">
                    <input type="hidden" id="cid" class="cid" value="{{ $single->id }}"
                    name="cid">
                    @csrf
                    <input type="hidden" name="slug" value="{{ $slug ?? '' }}">
                    <div class="card p-2">
                        <textarea name="desc" class="form-control editor">{{ $single->feature_desc ?? '' }} </textarea>

                        <div class="col-lg-6">
                            <button class="btn btn-primary mt-3">Update</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <div id="AddFeature" class="modal">
            <!-- Modal content -->
            <div class="modal-content">
                <div class="row">
                    <div class="col-lg-6">
                        <h3>ADD FEATURE CARD</h3>
                    </div>
                    <div class="col-lg-6">
                        <span class="close">&times;</span>
                    </div>
                </div>
                <form id="addFeatureForm" method="post"
                data-id="cid">
                <input type="hidden" id="cid" class="cid" value="0"
                    name="cid">
                <input type="hidden" id="type" name="type" value="add" />
                @csrf
                <input type="hidden" name="slug" value="{{ $slug ?? '' }}">
                <div class="card p-2">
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
                            <label for="" class="text-dark"> Icon </label>
                            <input type="text" name="icon" class="form-control">
                            <a href="https://fontawesome.com/icons" target="_blank">View Icon
                                List</a>
                        </div>

                        <div class="col-lg-1">
                            <button class="btn btn-primary mt-3">ADD</button>
                        </div>
                    </div>
                </div>
            </form>
            </div>
        </div>
    {{-- Features stop --}}

    {{-- DataCenter strat --}}
        <section class="oursuccess">
           <button class="btn btn-primary modal-trigger mt-2 add_ml mb-3" data-target="AddServer"><i class="ti ti-plus"></i> Add Data Center Security Card</button>
            <div class="container text-center">
                <div class="servdesc">
               <button class="btn modal-trigger" data-target="servernormaltext{{ $single->id }}"><i
                        class="ti ti-pencil edit_icon"></i></button>
                <button class="btn modal-trigger edit_ml"  data-target="serverorangetext{{ $single->id }}"><i
                            class="ti ti-pencil edit_icon"></i></button>
                <h3 class="section-title" data-aos="fade-up" id="servertitle-{{ $single->id }}"> {{ $single->server_title ?? '' }}<span>
                        {{ $single->server_orange_title ?? '' }}</span></h3>
                <p data-aos="fade-right" id="serverdesc-{{ $single->id }}">{!! nl2br($single->server_desc ?? '') !!} </p>
                <button class="btn modal-trigger edit_ml" data-target="serverdesc{{ $single->id }}"><i
                    class="ti ti-pencil edit_icon"></i></button>
                </div>
                <div class="row mt-5 ml-0 server_view" data-aos="fade-up">
                    @foreach ($includes as $item)
                        <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12 col-12 mb-4" id="server-{{ $item->id }}">
                            <a class="float-end delservertbutton" data-id="{{ $item->id }}" data-slug="{{ $slug }}">
                                <button class="btn btn-danger"><i
                                        class="fa fa-trash"></i></button>
                            </a>
                            <div class="ourbox web-hosting-box shadow match-height-item servedesc-{{ $item->id }}">
                                <button class="btn modal-trigger edit_ml"  data-target="serverimage{{ $item->id }}"><i
                                        class="ti ti-pencil edit_icon"></i></button>
                               
                                <div class="ouricon">
                                    <img id="serverimg-{{ $item->id }}" src="{{ asset('web/images/webhosting/' . $item->pic) }}"
                                        alt="#">
                                </div>
                                <button class="btn modal-trigger" data-target="servertitle{{ $item->id }}"><i
                                        class="ti ti-pencil edit_icon"></i></button>
                                
                                <h4 id="servertitle-{{ $item->id }}"> {{ $item->title ?? '' }} </h4>
                               <button class="btn modal-trigger" data-target="serverdesc{{ $item->id }}"><i
                                        class="ti ti-pencil edit_icon"></i></button>
                               
                                <span id="serverdesc-{{ $item->id }}"> {!! nl2br($item->desc ?? '') !!} </span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
	<div class="serverformdata">
        @foreach ($includes as $item)
            <!-- The Modal of Server image -->
            <div class="modal" id="serverimage{{ $item->id }}">
                <!-- Modal content -->
                <div class="modal-content">
                    <div class="row">
                        <div class="col-lg-6">
                            <h4>Update Server Image</h4>
                        </div>
                        <div class="col-lg-6">
                            <span class="close" data-servericonmodal-id="{{ $item->id }}">&times;</span>
                        </div>
                    </div>
                    <form data-id="{{ $item->id }}" class="serverimageForm" method="post" data-id="cid" enctype="multipart/form-data">
                        <input type="hidden" id="cid"
                            class="cid" value="{{ $item->id }}"
                            name="cid">
                        <input type="hidden" name="slug"
                            value="{{ $slug ?? '' }}">
                        @csrf
                        <div class="card p-2">
                            <div class="row">
                                <div class="col-lg-6">
                                    <input type="file" name="pic"
                                    class="form-control">
                                    <img src="{{ asset('web/images/webhosting/' . $item->pic) }}"
                                        alt="#" width="100">
                                </div>
                                <div class="col-lg-1">
                                    <button class="btn btn-primary mt-3">Update</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <!-- The Modal of Server title -->
            <div class="modal" id="servertitle{{ $item->id }}">
                <!-- Modal content -->
                <div class="modal-content">
                    <div class="row">
                        <div class="col-lg-6">
                            <h4>Update Server Title</h4>
                        </div>
                        <div class="col-lg-6">
                            <span class="close" data-servertitlemodal-id="{{ $item->id }}">&times;</span>
                        </div>
                    </div>
                    <form data-id="{{ $item->id }}" class="servertitleForm" method="post" data-id="cid">
                        <input type="hidden" id="cid"
                            class="cid" value="{{ $item->id }}"
                            name="cid">
                        <input type="hidden" name="slug"
                            value="{{ $slug ?? '' }}">
                        @csrf
                        <div class="card p-2">
                            <div class="row">
                                <div class="col-lg-6">
                                    <input type="text" name="title"
                                    class="form-control"
                                    value="{{ $item->title ?? '' }}"
                                    required>
                                </div>

                                <div class="col-lg-1">
                                    <button class="btn btn-primary mt-3">Update</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <!-- The Modal of Server Desc -->
            <div class="modal" id="serverdesc{{ $item->id }}">
                <!-- Modal content -->
                <div class="modal-content">
                    <div class="row">
                        <div class="col-lg-6">
                            <h4>Update Server Description</h4>
                        </div>
                        <div class="col-lg-6">
                            <span class="close" data-serverdescmodal-id="{{ $item->id }}">&times;</span>
                        </div>
                    </div>
                    <form data-id="{{ $item->id }}" class="serverdescForm"  method="post" data-id="cid">
                        <input type="hidden" id="cid"
                            class="cid" value="{{ $item->id }}"
                            name="cid">
                        <input type="hidden" name="slug"
                            value="{{ $slug ?? '' }}">
                        @csrf
                        <div class="card p-2">
                            <div class="row">
                                <div class="col-lg-6">
                                    <textarea name="desc" class="form-control editor">{{ $item->desc ?? '' }}</textarea>
                                </div>

                                <div class="col-lg-1">
                                    <button class="btn btn-primary mt-3">Update</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        @endforeach
		</div>
        <!-- The Modal of Server noraml text -->
        <div class="modal" id="servernormaltext{{ $single->id }}">
            <!-- Modal content -->
            <div class="modal-content">
                <div class="row">
                    <div class="col-lg-6">
                        <h4>Update Server Normal text</h4>
                    </div>
                    <div class="col-lg-6">
                        <span class="close" data-servernormalmodal-id="{{ $single->id }}">&times;</span>
                    </div>
                </div>
                <form id="servertitleForm" method="post">
                    <input type="hidden" id="cid" class="cid" value="{{ $single->id }}"
                    name="cid">
                    @csrf
                    <input type="hidden" name="slug" value="{{ $slug ?? '' }}">
                    <div class="card p-2">
                        <input type="text" name="title" class="form-control"
                            value="{{ $single->server_title ?? '' }}">
                        <div class="col-lg-6">
                            <button class="btn btn-primary mt-3">Update</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <!-- The Modal of Server orange text -->
        <div class="modal" id="serverorangetext{{ $single->id }}">
            <!-- Modal content -->
            <div class="modal-content">
                <div class="row">
                    <div class="col-lg-6">
                        <h4>Update Server Orange text</h4>
                    </div>
                    <div class="col-lg-6">
                        <span class="close" data-serverorangemodal-id="{{ $single->id }}">&times;</span>
                    </div>
                </div>
                <form id="serversubtitleForm" method="post">
                    <input type="hidden" id="cid" class="cid" value="{{ $single->id }}"
                    name="cid">
                    @csrf
                    <input type="hidden" name="slug" value="{{ $slug ?? '' }}">
                    <div class="card p-2">
                        <input type="text" name="orange_title" class="form-control"
                        value="{{ $single->server_orange_title ?? '' }}">
                        <div class="col-lg-6">
                            <button class="btn btn-primary mt-3">Update</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <!-- The Modal of Server description -->
        <div class="modal" id="serverdesc{{ $single->id }}">
            <!-- Modal content -->
            <div class="modal-content">
                <div class="row">
                    <div class="col-lg-6">
                        <h4>Update Server Description</h4>
                    </div>
                    <div class="col-lg-6">
                        <span class="close" data-serverdescmodal-id="{{ $single->id }}">&times;</span>
                    </div>
                </div>
                <form id="serverdescForm" method="post">
                    <input type="hidden" id="cid" class="cid" value="{{ $single->id }}"
                    name="cid">
                    @csrf
                    <input type="hidden" name="slug" value="{{ $slug ?? '' }}">
                    <div class="card p-2">
                        <textarea name="desc" class="form-control editor">{{ $single->server_desc ?? '' }} </textarea>

                        <div class="col-lg-6">
                            <button class="btn btn-primary mt-3">Update</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <div id="AddServer" class="modal">
            <!-- Modal content -->
            <div class="modal-content">
                <div class="row">
                    <div class="col-lg-6">
                        <h3>ADD DATA CENTER SECURITY CARD</h3>
                    </div>
                    <div class="col-lg-6">
                        <span class="close">&times;</span>
                    </div>
                </div>
                <form id="addServerForm" method="post"
                    enctype="multipart/form-data" data-id="cid">
                    <input type="hidden" id="cid" class="cid" value="0"
                        name="cid">
                    <input type="hidden" id="type" name="type" value="add" />
                    @csrf
                    <input type="hidden" name="slug" value="{{ $slug ?? '' }}">
                    <div class="card p-2">
                        <div class="row">
                            <div class="col-lg-6">
                                <label for="" class="text-dark"> Title </label>
                                <input type="text" name="title" class="form-control"
                                    required>
                            </div>
                            <div class="col-lg-6">
                                <label for="" class="text-dark"> Upload Image </label>
                                <input type="file" name="pic" class="form-control"
                                    required>
                            </div>
                            <div class="col-lg-12">
                                <label for="" class=" text-dark"> Description </label>
                                <textarea name="desc" class="form-control editor"></textarea>
                            </div>

                            <div class="col-lg-1">
                                <button class="btn btn-primary mt-3">ADD</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    {{-- DataCenter stop --}}

    {{-- Technical Specifications strat --}}
    <section class="technical_specifications" style="background:#03234d;">
        <button class="btn btn-primary modal-trigger mt-2 add_ml mb-3" data-target="Addtechnical"><i class="ti ti-plus"></i> Add Technical Feature Card</button>
        <div class="container">
            <div class="white-text text-center techndesc">
                <button class="btn modal-trigger"  data-target="technormaltext{{ $single->id }}"><i
                        class="ti ti-pencil edit_icon text-white"></i></button>
                <button class="btn modal-trigger edit_ml" data-target="techorangetext{{ $single->id }}"><i
                            class="ti ti-pencil edit_icon text-white"></i></button>
                <h3 class="text-white section-title" data-aos="fade-up"  id="techsingletitle-{{ $single->id }}"> {{ $single->tech_title ?? '' }}<span>
                    {{ $single->tech_orange_title ?? '' }}</span></h3>
                <p data-aos="fade-right"  id="techdesc-{{ $single->id }}">{!! nl2br( $single->tech_desc ?? '' ) !!} </p>
                <button class="btn modal-trigger edit_ml"  data-target="techdesc{{ $single->id }}"><i
                    class="ti ti-pencil edit_icon text-white"></i></button>
            </div>
            <div class="standard-features-row" id="technical_data">
                <div class="row pt-5 row_gap technical_view">
                    @foreach ($technicals as $technical)
                    <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12 col-12 tech_mb" data-aos="fade-up" data-aos-duration="1000" id="{{ $technical->id }}">
                        <div class="our_box shadow match-height-item mb-45" id="technical-{{ $technical->id }}">
                            <a class="float-end deltechnicalbutton" data-id="{{ $technical->id }}" data-slug="{{ $slug }}"
                                id="custom-a">
                                <button class="btn btn-danger"><i
                                        class="fa fa-trash"></i></button>
                            </a>
                            <div class="text-center">
                            <button class="btn modal-trigger text-center" data-target="techtitle{{ $technical->id }}"><i
                                class="ti ti-pencil edit_icon"></i></button>
                           
                            <h5 id="techtitle-{{ $technical->id }}"> {{ $technical->title }} 
                             </h5>
                            </div>
                            <div class="technicallist_view-{{ $technical->id }}">
                            @foreach ($technical->techlist as $item)
                                <ul class="tecnical_ul_ml" id="technicallist-{{ $item->id }}">
                                <button class="btn modal-trigger" data-target="techimg{{ $item->id }}"><i
                                            class="ti ti-pencil edit_icon"></i></button>
                                   
                                    <button class="btn modal-trigger"  data-target="techlist{{ $item->id }}"><i
                                            class="ti ti-pencil edit_icon"></i></button>
                                   
                                    <a class="btn btn-danger float-end deltechnicallistbutton" data-id="{{ $item->id }}" data-slug="{{ $slug }}"
                                        id="custom-a"><i class="ti ti-trash"></i></a>
                                    <li> 
                                        <img id="techlistimg-{{ $item->id }}" src="{{ asset('web/images/webhosting/' . $item->pic) }}" alt="not found" id="techimg-{{ $item->id }}"> <span id="techlist-{{ $item->id }}">{{ $item->list }}</span>
                                    </li>
                                </ul>
                            @endforeach
                            </div>
                        </div>
                    </div>
                    @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="technicalformdata">
        @foreach ($technicals as $technical)
            <!-- The Modal of Technical title -->
            <div class="modal" id="techtitle{{ $technical->id }}">
                <!-- Modal content -->
                <div class="modal-content">
                    <div class="row">
                        <div class="col-lg-6">
                            <h4>Update Technical Title</h4>
                        </div>
                        <div class="col-lg-6">
                            <span class="close" data-techtitlemodal-id="{{ $technical->id }}">&times;</span>
                        </div>
                    </div>
                    <form class="techtitleForm" id="techtitleForm" method="post" data-id="cid">
                        <input type="hidden" id="cid"
                            class="cid" value="{{ $technical->id }}"
                            name="cid">
                        <input type="hidden" name="slug"
                            value="{{ $slug ?? '' }}">
                        @csrf
                        <div class="card p-2">
                            <div class="row">
                                <div class="col-lg-6">
                                    <input type="text" name="title"
                                    class="form-control"
                                    value="{{ $technical->title ?? '' }}"
                                    required>
                                </div>

                                <div class="col-lg-1">
                                    <button class="btn btn-primary mt-3">Update</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            @foreach ($technical->techlist as $item)
                <!-- The Modal of Technical List -->
                <div class="modal" id="techlist{{ $item->id }}">
                    <!-- Modal content -->
                    <div class="modal-content">
                        <div class="row">
                            <div class="col-lg-6">
                                <h4>Update Technical List</h4>
                            </div>
                            <div class="col-lg-6">
                                <span class="close" data-techlistmodal-id="{{ $item->id }}">&times;</span>
                            </div>
                        </div>
                        <form data-id="{{ $item->id }}" class="edittechlistForm" action="{{ url('admin/webhosting/add-tech-card-list') }}" method="post" data-id="cid" enctype="multipart/form-data">
                            <input type="hidden" id="cid" class="cid" value="{{ $item->id }}" name="cid">
                            <input type="hidden" id="title_id" class="title_id" value="{{ $item->title_id }}"name="title_id">
                            <input type="hidden" id="old_pic" class="old_pic" value="{{ $item->pic }}" name="old_pic">
                            @csrf
                            <input type="hidden" name="slug" value="{{ $slug ?? '' }}">
                            @csrf
                            <div class="card p-2">
                                <div class="row">
                                    <div class="col-lg-6">
                                        <input type="text" name="list" class="form-control" value="{{ $item->list }}" required>
                                    </div>
                                    <div class="col-lg-1">
                                        <button class="btn btn-primary mt-3">Update</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <!-- The Modal of Technical List image -->
                <div class="modal" id="techimg{{ $item->id }}">
                    <!-- Modal content -->
                    <div class="modal-content">
                        <div class="row">
                            <div class="col-lg-6">
                                <h4>Update Tchnical List Image</h4>
                            </div>
                            <div class="col-lg-6">
                                <span class="close" data-techimgmodal-id="{{ $item->id }}">&times;</span>
                            </div>
                        </div>
                        <form data-id="{{ $item->id }}" class="edittechlistimgForm" method="post" data-id="cid" enctype="multipart/form-data">
                            <input type="hidden" id="cid" class="cid" value="{{ $item->id }}" name="cid">
                            <input type="hidden" id="title_id" class="title_id" value="{{ $item->title_id }}"name="title_id">
                            <input type="hidden" id="old_pic" class="old_pic" value="{{ $item->pic }}" name="old_pic">
                            @csrf
                            <input type="hidden" name="slug" value="{{ $slug ?? '' }}">
                            @csrf
                            <div class="card p-2">
                                <div class="row">
                                    <div class="col-lg-6">
                                        <input type="file" name="pic" class="form-control"required>
                                        <img src="{{ asset('web/images/webhosting/' . $item->pic) }}" alt="#" width="100">
                                    </div>
                                    <div class="col-lg-1">
                                        <button class="btn btn-primary mt-3">Update</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            @endforeach
        @endforeach
		</div>
        <!-- The Modal of Technical noraml text -->
        <div class="modal" id="technormaltext{{ $single->id }}">
            <!-- Modal content -->
            <div class="modal-content">
                <div class="row">
                    <div class="col-lg-6">
                        <h4>Update Technical Normal text</h4>
                    </div>
                    <div class="col-lg-6">
                        <span class="close" data-technormalmodal-id="{{ $single->id }}">&times;</span>
                    </div>
                </div>
                <form id="techsingletitleForm" method="post">
                    <input type="hidden" id="cid" class="cid" value="{{ $single->id }}"
                    name="cid">
                    @csrf
                    <input type="hidden" name="slug" value="{{ $slug ?? '' }}">
                    <div class="card p-2">
                        <input type="text" name="title" class="form-control"
                            value="{{ $single->tech_title ?? '' }}">
                        <div class="col-lg-6">
                            <button class="btn btn-primary mt-3">Update</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <!-- The Modal of Technical orange text -->
        <div class="modal" id="techorangetext{{ $single->id }}">
            <!-- Modal content -->
            <div class="modal-content">
                <div class="row">
                    <div class="col-lg-6">
                        <h4>Update Technical Orange text</h4>
                    </div>
                    <div class="col-lg-6">
                        <span class="close" data-techorangemodal-id="{{ $single->id }}">&times;</span>
                    </div>
                </div>
                <form id="techsubtitleForm" method="post">
                    <input type="hidden" id="cid" class="cid" value="{{ $single->id }}"
                    name="cid">
                    @csrf
                    <input type="hidden" name="slug" value="{{ $slug ?? '' }}">
                    <div class="card p-2">
                        <input type="text" name="orange_title" class="form-control"
                        value="{{ $single->tech_orange_title ?? '' }}">
                        <div class="col-lg-6">
                            <button class="btn btn-primary mt-3">Update</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <!-- The Modal of Technical description -->
        <div class="modal" id="techdesc{{ $single->id }}">
            <!-- Modal content -->
            <div class="modal-content">
                <div class="row">
                    <div class="col-lg-6">
                        <h4>Update Technical Description</h4>
                    </div>
                    <div class="col-lg-6">
                        <span class="close" data-techdescmodal-id="{{ $single->id }}">&times;</span>
                    </div>
                </div>
                <form id="techdescForm" method="post">
                    <input type="hidden" id="cid" class="cid" value="{{ $single->id }}"
                    name="cid">
                    @csrf
                    <input type="hidden" name="slug" value="{{ $slug ?? '' }}">
                    <div class="card p-2">
                        <textarea name="desc" class="form-control editor">{{ $single->tech_desc ?? '' }} </textarea>

                        <div class="col-lg-6">
                            <button class="btn btn-primary mt-3">Update</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <div id="Addtechnical" class="modal">
            <!-- Modal content -->
            <div class="modal-content">
                <div class="row">
                    <div class="col-lg-6"> 
                        <h3>ADD TECHNICAL FEATURE TITLE</h3>
                    </div>
                    <div class="col-lg-6">
                        <span class="close">&times;</span>
                    </div>
                </div>
                <form id="addTechnicalForm"
                    method="post" data-id="cid" enctype="multipart/form-data">
                    <input type="hidden" id="cid" class="cid" value="0"
                        name="cid">
                    @csrf
                    <input type="hidden" name="slug" value="{{ $slug ?? '' }}">
                    <input type="hidden" id="type" name="type" value="add" />
                    <div class="card p-2">
                        <div class="row">
                            <div class="col-lg-12">
                                <label for="" class="text-dark"> Title </label>
                                <input type="text" name="title"
                                    class="form-control">
                            </div>
                            <div class="col-lg-3">
                                <button class="btn btn-primary mt-3">ADD Title</button>
                            </div>
                        </div>
                    </div>
                </form>
                <h3 class="mt-3">ADD TECHNICAL FEATURE CARD</h3>
                <form id="addTechnicalListForm"
                    method="post" data-id="cid" enctype="multipart/form-data">
                    <input type="hidden" id="cid" class="cid" value="0"
                        name="cid">
                    <input type="hidden" id="type" name="type" value="add" />
                    @csrf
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
    </section>
    {{-- Technical Specifications stop --}}

    {{-- BENEFITS START --}}
    <section class="benefits">
        <button class="btn btn-primary modal-trigger mt-2 add_ml mb-3" data-target="AddBenefit"><i class="ti ti-plus"></i> Add Benefit Card</button>
        <div class="makemoney">
            <div class="container">
                <div class="row align-items-center text-center benefit_view">
                    <div>
                 <button class="btn modal-trigger" data-target="benefitsnormaltext{{ $single->id }}"><i
                            class="ti ti-pencil edit_icon"></i></button>
                   <button class="btn modal-trigger edit_ml" data-target="benefitsorangetext{{ $single->id }}"><i
                                class="ti ti-pencil edit_icon"></i></button>
                    <h3 class="section-title text-center" data-aos="fade-up" id="benefittitle-{{ $single->id }}"> {{ $single->benefits_title ?? '' }} <span> {{  $single->benefits_orange_title ?? '' }}</span></h3>
                    </div>
                    <div class="benedesc">
                    <p data-aos="fade-right" id="benefitdesc-{{ $single->id }}">{!!nl2br($single->benefits_desc ?? '') !!} </p>
                    <button class="btn modal-trigger edit_ml" data-target="benefitsdesc{{ $single->id }}"><i
                        class="ti ti-pencil edit_icon"></i></button>
                    </div>
                    @foreach ($benefits as $benefit)
                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12" data-aos="fade-right"
                        data-aos-duration="3000" id="benefit-{{ $benefit->id }}"> 
                        <div class="benefitbox shadow match-height-item mt-3">
                            <a class="float-end delbenefitbutton" data-id="{{ $benefit->id }}" data-slug="{{ $slug }}"><button
                                class="btn btn-danger"><i class="fa fa-trash"></i></button></a>
                            <div class="d-flex align-items-center">
                                <div id="benefitimg-{{ $benefit->id }}"><img id="benefitimage-{{ $benefit->id }}" src="{{ asset('web/images/webhosting/' . $benefit->pic) }}" alt="web moigration">
                                    <button class="btn modal-trigger" data-target="benefitsimg{{ $benefit->id }}"><i
                                            class="ti ti-pencil edit_icon"></i></button>

                                </div>
                                <div><h6 class="benefitdesc-{{ $benefit->id }}"> {!! nl2br($benefit->desc ??'') !!}
                                  
                                </h6>
								  <button class="btn modal-trigger" data-target="benefitdesc{{ $benefit->id }}"><i
                                            class="ti ti-pencil edit_icon"></i></button>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
		<div class="benefitformdata">
        @foreach ($benefits as $item)
            <!-- The Modal of Benefits image -->
            <div class="modal" id="benefitsimg{{ $item->id }}">
                <!-- Modal content -->
                <div class="modal-content">
                    <div class="row">
                        <div class="col-lg-6">
                            <h4>Update Benefits Image</h4>
                        </div>
                        <div class="col-lg-6">
                            <span class="close" data-benefitsimgmodal-id="{{ $item->id }}">&times;</span>
                        </div>
                    </div>
                    <form data-id="{{$item->id }}" class="benefitimageForm"
                        method="post" data-id="cid"  enctype="multipart/form-data">
                        <input type="hidden" id="cid"
                            class="cid" value="{{ $item->id }}"
                            name="cid">
                        <input type="hidden" id="old_pic" class="old_pic" value="{{ $item->pic }}" name="old_pic">
                        <input type="hidden" name="slug"
                            value="{{ $slug ?? '' }}">
                        @csrf
                        <div class="card p-2">
                            <div class="row">
                                <div class="col-lg-6">
                                    <input type="file" name="pic"
                                    class="form-control">
                                    <img src="{{ asset('web/images/webhosting/' . $item->pic) }}"
                                        alt="Proudct-pic" width="150"
                                        height="150">
                                </div>
                                <div class="col-lg-1">
                                    <button  class="btn btn-primary mt-3">ADD</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <!-- The Modal of Benefits Desc -->
            <div class="modal" id="benefitdesc{{ $item->id }}">
                <!-- Modal content -->
                <div class="modal-content">
                    <div class="row">
                        <div class="col-lg-6">
                            <h4>Update Benefits Description</h4>
                        </div>
                        <div class="col-lg-6">
                            <span class="close" data-benefitdescmodal-id="{{ $item->id }}">&times;</span>
                        </div>
                    </div>
                    <form data-id="{{$item->id }}" class="benefitdescForm"
                        method="post" data-id="cid">
                        <input type="hidden" id="cid"
                        class="cid" value="{{ $item->id }}"
                        name="cid">
                        <input type="hidden" id="old_pic" class="old_pic" value="{{ $item->pic }}" name="old_pic">
                        <input type="hidden" name="slug"
                            value="{{ $slug ?? '' }}">
                        @csrf
                        <div class="card p-2">
                            <div class="row">
                                <div class="col-lg-6">
                                    <textarea name="desc" class="form-control">{{ $item->desc ?? '' }}</textarea>
                                </div>
                                <div class="col-lg-1">
                                    <button
                                        class="btn btn-primary mt-3">ADD</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        @endforeach
		</div>
        <!-- The Modal of Benefits noraml text -->
        <div class="modal" id="benefitsnormaltext{{ $single->id }}">
            <!-- Modal content -->
            <div class="modal-content">
                <div class="row">
                    <div class="col-lg-6">
                        <h4>Update Benefits Normal text</h4>
                    </div>
                    <div class="col-lg-6">
                        <span class="close" data-benefitsnormalmodal-id="{{ $single->id }}">&times;</span>
                    </div>
                </div>
                <form id="benefittitleForm" method="post">
                    <input type="hidden" id="cid" class="cid" value="{{ $single->id }}"
                    name="cid">
                    @csrf
                    <input type="hidden" name="slug" value="{{ $slug ?? '' }}">
                    <div class="card p-2">
                        <input type="text" name="title" class="form-control"
                            value="{{ $single->benefits_title ?? '' }}">
                        <div class="col-lg-6">
                            <button class="btn btn-primary mt-3">Update</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <!-- The Modal of Benefits orange text -->
        <div class="modal" id="benefitsorangetext{{ $single->id }}">
            <!-- Modal content -->
            <div class="modal-content">
                <div class="row">
                    <div class="col-lg-6">
                        <h4>Update Benefits Orange text</h4>
                    </div>
                    <div class="col-lg-6">
                        <span class="close" data-benefitsorangemodal-id="{{ $single->id }}">&times;</span>
                    </div>
                </div>
                <form id="benefitsubtitleForm" method="post">
                    <input type="hidden" id="cid" class="cid" value="{{ $single->id }}"
                    name="cid">
                    @csrf
                    <input type="hidden" name="slug" value="{{ $slug ?? '' }}">
                    <div class="card p-2">
                        <input type="text" name="orange_title" class="form-control"
                        value="{{ $single->benefits_orange_title ?? '' }}">
                        <div class="col-lg-6">
                            <button class="btn btn-primary mt-3">Update</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <!-- The Modal of Benefits description -->
        <div class="modal" id="benefitsdesc{{ $single->id }}">
            <!-- Modal content -->
            <div class="modal-content">
                <div class="row">
                    <div class="col-lg-6">
                        <h4>Update Benefits Description</h4>
                    </div>
                    <div class="col-lg-6">
                        <span class="close" data-benefitsdescmodal-id="{{ $single->id }}">&times;</span>
                    </div>
                </div>
                <form id="benefitdescForm" method="post">
                    <input type="hidden" id="cid" class="cid" value="{{ $single->id }}"
                    name="cid">
                    @csrf
                    <input type="hidden" name="slug" value="{{ $slug ?? '' }}">
                    <div class="card p-2">
                        <textarea name="desc" class="form-control editor">{{ $single->benefits_desc ?? '' }} </textarea>

                        <div class="col-lg-6">
                            <button class="btn btn-primary mt-3">Update</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <div id="AddBenefit" class="modal">
            <!-- Modal content -->
            <div class="modal-content">
                <div class="row">
                    <div class="col-lg-6">
                        <h3>ADD BENEFITS CARD</h3>
                    </div>
                    <div class="col-lg-6">
                        <span class="close">&times;</span>
                    </div>
                </div>
                <form method="post" id="addBenefitForm"
                    enctype="multipart/form-data" data-id="cid">
                    <input type="hidden" id="cid" class="cid" value="0"
                        name="cid">
                    <input type="hidden" name="slug" value="{{ $slug ?? '' }}">
                    <input type="hidden" id="type" name="type" value="add" />
                    @csrf
                    <div class="card p-2">
                        <div class="row">

                            <div class="col-lg-6">
                                <label for="" class="text-dark"> Title </label>
                                <input type="text" name="title" class="form-control">
                            </div>
                            <div class="col-lg-6">
                                <label for="" class="text-dark"> Description</label>
                                <textarea name="desc" class="form-control editor"></textarea>
                            </div>
                            <div class="col-lg-6">
                                <label for="" class="text-dark"> Select Image </label>
                                <input type="file" name="pic" class="form-control">
                            </div>
                            <div class="col-lg-6">
                                <label for="" class="text-dark">Button Link 1</label>
                                <input type="text" name="link" class="form-control">
                            </div>
                            <div class="col-lg-6">
                                <label for="" class="text-dark">Button Link 2</label>
                                <input type="text" name="link_one" class="form-control">
                            </div>
                            <div class="col-lg-2">
                                <button class="btn btn-primary mt-3">ADD</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>
    {{-- BENEFITS END --}}

    {{-- What You Get --}}
        <section class="whyarewe support-row whyarewe_bg_color">
        <button class="btn btn-primary modal-trigger mt-2 add_ml mb-3" data-target="Addanytime"><i class="ti ti-plus"></i> Add What You Get Card</button>
            <div class="container text-center">
            <button class="btn modal-trigger" data-target="anytimenormaltext{{ $single->id }}"><i
                                class="ti ti-pencil edit_icon text-white"></i></button>
                <button class="btn modal-trigger edit_ml" data-target="anytimeorangetext{{ $single->id }}"><i
                            class="ti ti-pencil edit_icon text-white"></i></button>
                <h3 class="section-title title-white" id="anytimetitle-{{ $single->id }}">{{ $single->support_title ?? '' }} <span> {{ $single->support_orange_title ?? ''}} </span></h3>
                <div class="text-center text-white anytdesc" data-aos="fade-down" id="anytimedesc-{{ $single->id }}">{!! nl2br($single->support_desc ?? '') !!} </div>
                    <button class="btn modal-trigger edit_ml" data-target="anytimedesc{{ $single->id }}"><i class="ti ti-pencil edit_icon text-white"></i></button>
                <div class="differraea">
                    <div class="whyare-text">
                        <div class="row align-items-center ml-10">
                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12  order-2 order-lg-1">
                                <div class="row anytime_view">
                                    @foreach ($anytimes as $item)
                                        <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12 col-12 text-center mt-5"
                                            data-aos="fade-down" data-aos-duration="2000" id="anytime-{{ $item->id }}">
                                            <a class="float-end delanytimebutton" data-id="{{ $item->id }}" data-slug="{{ $slug }}">
                                            <button class="btn btn-danger"><i
                                                    class="fa fa-trash"></i></button></a>
                                                <button class="btn modal-trigger"  data-target="anytimeicon{{ $item->id }}"><i
                                                        class="ti ti-pencil edit_icon text-white"></i></button>
                                                {{-- @if ($item->icon == null)
                                                @else
                                                    <button class="btn delete-anytimeicon-btn"
                                                        data-anytime-id="{{ $item->id }}">
                                                        <i class="ti ti-trash text-white"></i>
                                                    </button>
                                                @endif --}}
                                                <button class="btn modal-trigger" data-target="anytimetitle{{ $item->id }}"><i
                                                    class="ti ti-pencil edit_icon text-white"></i></button>
                                                <div class="support-col match-height-item">
                                                    <a href="{{$item->link ?? ''}}">
                                                        <span id="anytimeicon-{{ $item->id }}">{!! nl2br($item->icon ?? '') !!}</span>
                                                        <h4><span class="text-capitalize" id="anytimetitle-{{ $item->id }}"> {{ $item->title ?? '' }}</span>
                                                        </h4>
                                                    </a>
                                                </div>
                                                {{-- @if ($item->title == null)
                                                @else
                                                    <button class="btn delete-anytimetitle-btn"
                                                        data-anytime-id="{{ $item->id }}">
                                                        <i class="ti ti-trash text-white"></i>
                                                    </button>
                                                @endif --}}
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12  order-1 order-lg-2 support_img_div">
                                <img src="{{ asset('web/vnet/images/support_customer_care.png') }}" alt="#"
                                    data-aos="fade-left" data-aos-duration="2000">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <div class="anytimeformdata">
        @foreach ($anytimes as $item)
            <!-- The Modal of Anytime icon -->
            <div class="modal" id="anytimeicon{{ $item->id }}">
                <!-- Modal content -->
                <div class="modal-content">
                    <div class="row">
                        <div class="col-lg-6">
                            <h4>Update Anytime Icon</h4>
                        </div>
                        <div class="col-lg-6">
                            <span class="close" data-anytimeiconmodal-id="{{ $item->id }}">&times;</span>
                        </div>
                    </div>
                    <form data-id="{{ $item->id }}" class="Editanytimeicon"
                        method="post" data-id="cid"  enctype="multipart/form-data">
                        <input type="hidden" id="cid"
                            class="cid" value="{{ $item->id }}"
                            name="cid">
                        <input type="hidden" name="slug"
                            value="{{ $slug ?? '' }}">
                        @csrf
                        <div class="card p-2">
                            <div class="row">
                                <div class="col-lg-6">
                                    <input type="text" name="icon"
                                    class="form-control"
                                    value="{{ $item->icon }}">
                                </div>
                                <div class="col-lg-1">
                                    <button  class="btn btn-primary mt-3">ADD</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <!-- The Modal of Anytime Title -->
            <div class="modal" id="anytimetitle{{ $item->id }}">
                <!-- Modal content -->
                <div class="modal-content">
                    <div class="row">
                        <div class="col-lg-6">
                            <h4>Update Anytime Title</h4>
                        </div>
                        <div class="col-lg-6">
                            <span class="close" data-anytimetitlemodal-id="{{ $item->id }}">&times;</span>
                        </div>
                    </div>
                    <form data-id="{{ $item->id }}" class="Editanytimetitle"
                        method="post" data-id="cid">
                        <input type="hidden" id="cid"
                        class="cid" value="{{ $item->id }}"
                        name="cid">
                        <input type="hidden" name="slug"
                            value="{{ $slug ?? '' }}">
                        @csrf
                        <div class="card p-2">
                            <div class="row">
                                <div class="col-lg-6">
                                    <input type="text" name="title"
                                    class="form-control"
                                    value="{{ $item->title ?? '' }}"
                                    required>
                                </div>
                                <div class="col-lg-1">
                                    <button
                                        class="btn btn-primary mt-3">ADD</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        @endforeach
        </div>
        <!-- The Modal of Anytime noraml text -->
        <div class="modal" id="anytimenormaltext{{ $single->id }}">
            <!-- Modal content -->
            <div class="modal-content">
                <div class="row">
                    <div class="col-lg-6">
                        <h4>Update Anytime Normal text</h4>
                    </div>
                    <div class="col-lg-6">
                        <span class="close" data-anytimenormalmodal-id="{{ $single->id }}">&times;</span>
                    </div>
                </div>
                <form id="anytimetitleForm" method="post">
                    <input type="hidden" id="cid" class="cid" value="{{ $single->id }}"
                    name="cid">
                    @csrf
                    <input type="hidden" name="slug" value="{{ $slug ?? '' }}">
                    <div class="card p-2">
                        <input type="text" name="title" class="form-control"
                            value="{{ $single->support_title ?? '' }}">
                        <div class="col-lg-6">
                            <button class="btn btn-primary mt-3">Update</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <!-- The Modal of Anytime orange text -->
        <div class="modal" id="anytimeorangetext{{ $single->id }}">
            <!-- Modal content -->
            <div class="modal-content">
                <div class="row">
                    <div class="col-lg-6">
                        <h4>Update Anytime Orange text</h4>
                    </div>
                    <div class="col-lg-6">
                        <span class="close" data-anytimeorangemodal-id="{{ $single->id }}">&times;</span>
                    </div>
                </div>
                <form id="anytimesubtitleForm" method="post">
                    <input type="hidden" id="cid" class="cid" value="{{ $single->id }}"
                    name="cid">
                    @csrf
                    <input type="hidden" name="slug" value="{{ $slug ?? '' }}">
                    <div class="card p-2">
                        <input type="text" name="orange_title" class="form-control"
                        value="{{ $single->support_orange_title ?? '' }}">
                        <div class="col-lg-6">
                            <button class="btn btn-primary mt-3">Update</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <!-- The Modal of Anytime description -->
        <div class="modal" id="anytimedesc{{ $single->id }}">
            <!-- Modal content -->
            <div class="modal-content">
                <div class="row">
                    <div class="col-lg-6">
                        <h4>Update Anytime Description</h4>
                    </div>
                    <div class="col-lg-6">
                        <span class="close" data-anytimedescmodal-id="{{ $single->id }}">&times;</span>
                    </div>
                </div>
                <form id="anytimedescForm" method="post">
                    <input type="hidden" id="cid" class="cid" value="{{ $single->id }}"
                    name="cid">
                    @csrf
                    <input type="hidden" name="slug" value="{{ $slug ?? '' }}">
                    <div class="card p-2">
                        <textarea name="desc" class="form-control editor">{{ $single->support_desc ?? '' }} </textarea>

                        <div class="col-lg-6">
                            <button class="btn btn-primary mt-3">Update</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <div id="Addanytime" class="modal">
            <!-- Modal content -->
            <div class="modal-content">
                <div class="row">
                    <div class="col-lg-6">
                        <h3>ADD WHAT YOU GET CARD</h3>
                    </div>
                    <div class="col-lg-6">
                        <span class="close">&times;</span>
                    </div>
                </div>
                <form method="post" id="addAnytimeForm"
                    data-id="cid">
                    <input type="hidden" id="cid" class="cid" value="0"
                        name="cid">
                    <input type="hidden" id="type" name="type" value="add" />
                    @csrf
                    <input type="hidden" name="slug" value="{{ $slug ?? '' }}">
                    <div class="card p-2">
                        <div class="row">
                            <div class="col-lg-6">
                                <label for="" class="text-dark"> Title </label>
                                <input type="text" name="title" class="form-control"
                                    required>
                            </div>

                            <div class="col-lg-6">
                                <label for="" class="text-dark"> Icon </label>
                                <input type="text" name="icon" class="form-control">
                                <a href="https://fontawesome.com/icons" target="_blank">View
                                    Icon List</a>
                            </div>
                            <div class="col-lg-6">
                                <label for="" class="text-dark">Card Link</label>
                                <input type="text" name="link" class="form-control">
                            </div>
                            <div class="col-lg-1">
                                <button class="btn btn-primary mt-3">ADD</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    {{-- What You get stop --}}

    {{-- Faq strat --}}
    <section class="advantages pt-90 pb-90" data-aos="fade-down" data-aos-duration="2000">
        <button class="btn btn-primary modal-trigger mt-2 add_ml mb-3" data-target="Addfaq"><i class="ti ti-plus"></i> Add Faq Card</button>
        <div class="container">
            <h3 class="section-title"> Frequently Asked <span> Questions </span> </h3>
            <p class="text-center"> Most common questions customers have and is useful to customers at all stages of
                the customer journey.
            </p>
            <div class="row pt-5">
                <div class="col-md-5" data-aos="fade-right">
                    <img src="{{ asset('web/vnet/images/faq-hosting.jpg') }}" alt="#" title="">
                </div>
                <div class="col-md-7 faq_data" data-aos="fade-left">
                    <div class="faq-col">
                        <ul class="accordion-list faq_view">
                            @foreach ($faqs as $key => $faq)
                            <li id="faq-{{ $faq->id }}">
                                <button class="btn modal-trigger" data-target="faqquestion{{ $faq->id }}"><i
                                    class="ti ti-pencil edit_icon"></i></button>
                                {{-- @if ($faq->question == null)
                                @else
                                    <button class="btn delete-faqquestion-btn"
                                        data-faq-id="{{ $faq->id }}">
                                        <i class="ti ti-trash"></i>
                                    </button>
                                @endif --}}
                                <div class="toggle-acc faqquestion" id="faqquestion-{{ $faq->id }}"> {{ $faq->question }} <i class="fa fa-angle-down float-end"></i>
                                </div>
                                <div class="answer fraqAnswer-{{ $faq->id }}">
                                    <p id="faqanswer-{{ $faq->id }}">{!! $faq->answer !!} </p>
                                    <button class="btn modal-trigger" data-target="faqanswer{{ $faq->id }}"><i
                                        class="ti ti-pencil edit_icon"></i></button>
                                    {{-- @if ($faq->answer == null)
                                    @else
                                        <button class="btn delete-faqanswer-btn"
                                            data-faq-id="{{ $faq->id }}">
                                            <i class="ti ti-trash"></i>
                                        </button>
                                    @endif --}}
                                </div>
                                <a class="delfaqbutton" data-id="{{ $faq->id }}"><button class="btn btn-danger"><i class="fa fa-trash"></i></button></a>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
            <div class="faqformdata">
                @foreach ($faqs as $key => $faq)
                    <!-- The Modal of Faq Question -->
                    <div class="modal" id="faqquestion{{ $faq->id }}">
                        <!-- Modal content -->
                        <div class="modal-content">
                            <div class="row">
                                <div class="col-lg-6">
                                    <h4>Update Faq Question</h4>
                                </div>
                                <div class="col-lg-6">
                                    <span class="close" data-faqquestionmodal-id="{{ $faq->id }}">&times;</span>
                                </div>
                            </div>
                            <div class="question_form">
                                <form data-id="{{ $faq->id }}" class="faqquestionForm" method="post" enctype="multipart/form-data" id="post-form" data-id="cid">
                                    @csrf
                                    <input type="hidden" id="faq-id" class="faq-id" value="{{ $faq->id }}" name="faq_id">    
                                    <input type="hidden" name="slug"
                                    value="{{ $slug ?? '' }}">       
                                    <div class="card-body banner_card">
                                        <div class="row">
                                            <div class="col-lg-6 mb-4">
                                                <select name="slug" id="select_page" class="form-control" required>
                                                    @if($subemnu)
                                                        @foreach($subemnu->data as $list)
                                                            <option data-slug="{{ $list->slug }}" value="{{ $list->slug ?? '' }}" @if($list->slug == $faq->slug) {{'selected'}} @endif >{{ $list->submenu ?? '' }}</option>
                                                        @endforeach
                                                    @else
                                                        <option value="">No Submenu Found</option>
                                                    @endif
                                                </select>
                                            </div>
                                            <div class="col-lg-6 mb-4">
                                                <input type="text" class="form-control question" name="question" value="{{ $faq->question ?? '' }}" placeholder="Question Here" required>
                                            </div>
                                            <div class="col-lg-6 mb-4">
                                                <button type="submit" class="btn btn-primary mt-3 mx-3 questionsubmit" id="questionsubmit">SUBMIT</button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <!-- The Modal of Faq Answer -->
                    <div class="modal" id="faqanswer{{ $faq->id }}">
                        <!-- Modal content -->
                        <div class="modal-content">
                            <div class="row">
                                <div class="col-lg-6">
                                    <h4>Update Faq Answer</h4>
                                </div>
                                <div class="col-lg-6">
                                    <span class="close" data-faqanswermodal-id="{{ $faq->id }}">&times;</span>
                                </div>
                            </div>
                            <form data-id="{{ $faq->id }}" class="faqanswerForm" method="post" enctype="multipart/form-data" id="post-form" data-id="cid">
                                <input type="hidden" id="faq-id" class="faq-id" value="{{ $faq->id }}" name="faq_id">    
                                <input type="hidden" name="slug"
                                value="{{ $slug ?? '' }}">                        
                                @csrf
                                <div class="card-body banner_card">
                                    <div class="row">
                                        <div class="col-lg-6 mb-4">
                                            <select name="slug" id="select_page" class="form-control" required>
                                                @if($subemnu)
                                                    @foreach($subemnu->data as $list)
                                                        <option value="{{ $list->slug ?? '' }}" @if($list->slug == $faq->slug) {{'selected'}} @endif >{{ $list->submenu ?? '' }}</option>
                                                    @endforeach
                                                @else
                                                    <option value="">No Submenu Found</option>
                                                @endif
                                            </select>
                                        </div>
                                        <div class="col-lg-6 mb-4">
                                            <textarea name="answer" placeholder="Answer" class="form-control editor">{{ $faq->answer ?? '' }}</textarea>
                                        </div>
                                        <div class="col-lg-6 mb-4">
                                            <button type="submit" class="btn btn-primary mt-3 mx-3" id="submit-btn">SUBMIT</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
            <div id="Addfaq" class="modal">
                <!-- Modal content -->
                <div class="modal-content">
                    <div class="row">
                        <div class="col-lg-6">
                            <h3>ADD FAQ</h3>
                        </div>
                        <div class="col-lg-6">
                            <span class="close">&times;</span>
                        </div>
                    </div>
                    <form method="post" id="addFaqForm">
                        <input type="hidden" id="type" name="type" value="add" />
                        @csrf
                        <div class="row">
                            <div class="col-lg-6">
                                <label for="">Add FAQ </label>
                                <input type="text" name="question" placeholder="Question here..." class="form-control" required>
                            </div>
                            <div class="col-lg-6">
                                <label for="select_page">Select Page</label>                        
                                <select name="slug" id="select_page" class="form-control" required>
                                    @if($subemnu)
                                        @foreach($subemnu->data as $list)
                                            <option value="{{ $list->slug ?? '' }}">{{ $list->submenu ?? '' }}</option>
                                        @endforeach
                                    @else
                                        <option value="">No Submenu Found</option>
                                    @endif
                                </select>
                            </div>
        
                            <div class="col-lg-10 mt-3">
                                <textarea name="answer" cols="30" rows="10" class="form-control editor"
                                    placeholder="Answer in here..."></textarea>
                            </div>
                            <div class="col-lg-2 mt-3">
                                <button type="submit" class="btn btn-primary"><i class="fa fa-plus"></i> Add FAQ </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
    {{-- Faq stop --}}
</main>
@include('web.vnet.footer')
<script src="https://cdn.ckeditor.com/ckeditor5/34.2.0/classic/ckeditor.js"></script>

<script>
   $('body').find('.editor').each(function(index, element) {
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
    $('.slider').slick({
        autoplay: false,
        speed: 800,
        lazyLoad: 'progressive',
        arrows: true,
        dots: false,
        prevArrow: '<div class="slick-nav prev-arrow"><i></i><svg><use xlink:href="#circle"></svg></div>',
        nextArrow: '<div class="slick-nav next-arrow"><i></i><svg><use xlink:href="#circle"></svg></div>',
    }).slickAnimation();

    $('.slick-nav').on('click touch', function(e) {

        e.preventDefault();

        var arrow = $(this);

        if (!arrow.hasClass('animate')) {
            arrow.addClass('animate');
            setTimeout(() => {
                arrow.removeClass('animate');
            }, 1600);
        }

    });
    var modalTriggers = document.querySelectorAll('.modal-trigger');

    // Attach click event to each modal trigger
    modalTriggers.forEach(function(trigger) {
        trigger.addEventListener('click', function() {
            // Get the target modal id from data-target attribute
            var targetModalId = this.getAttribute('data-target');

            // Get the target modal by its id
            var targetModal = document.getElementById(targetModalId);

            // Display the modal
            targetModal.style.display = "block";
        });
    });
    // Use jQuery for event delegation
    $('body').on('click', '.modal-trigger', function() {
        // Get the target modal id from data-target attribute
        var targetModalId = $(this).data('target');

        // Get the target modal by its id
        var targetModal = $('#' + targetModalId);

        // Display the modal
        targetModal.css('display', 'block');
    });
    // Close modal when the close button is clicked
    var closeButtons = document.querySelectorAll('.modal .close');

    // Attach click event to each close button
    closeButtons.forEach(function(button) {
        $('body').on('click', '.modal .close', function() {
            // Get the corresponding modal id from data-modal-id attribute
            var modalId = this.getAttribute('data-modal-id');
            var subtitlemodalId = this.getAttribute('data-subtitlemodal-id');
            var listmodalId = this.getAttribute('data-listmodal-id');
            var linkmodalId = this.getAttribute('data-linkmodal-id');
            var imagemodalId = this.getAttribute('data-imagemodal-id');
            var aboutimagemodalId = this.getAttribute('data-aboutimgmodal-id');
            var aboutpmodalId = this.getAttribute('data-aboutpmodal-id');
            var aboutnormalmodalId = this.getAttribute('data-aboutnormalmodal-id');
            var aboutorangemodalId = this.getAttribute('data-aboutorangemodal-id');
            var plannormalmodalId = this.getAttribute('data-plannormalmodal-id');
            var planorangemodalId = this.getAttribute('data-planorangemodal-id');
            var plandescmodalId = this.getAttribute('data-plandescmodal-id');
            var assurancenormalmodalId = this.getAttribute('data-assurancenormalmodal-id');
            var assuranceorangemodalId = this.getAttribute('data-assuranceorangemodal-id');
            var assurancedescmodalId = this.getAttribute('data-assurancedescmodal-id');
            var assuranceiconmodalId = this.getAttribute('data-assuranceiconmodal-id');
            var assurancetitlemodalId = this.getAttribute('data-assurancetitlemodal-id');
            var assurancelistmodalId = this.getAttribute('data-assurancelistmodal-id');
            var migimagemodalId = this.getAttribute('data-migimgmodal-id');
            var migdescmodalId = this.getAttribute('data-migdescmodal-id');
            var mignormalmodalId = this.getAttribute('data-mignormalmodal-id');
            var migorangemodalId = this.getAttribute('data-migorangemodal-id');
            var miglinkmodalId = this.getAttribute('data-miglinkmodal-id');
            var whyvnetnormalmodalId = this.getAttribute('data-whyvnetnormalmodal-id');
            var whyvnetorangemodalId = this.getAttribute('data-whyvnetorangemodal-id');
            var whyvnetdescmodalId = this.getAttribute('data-whyvnetdescmodal-id');
            var supporticonmodalId = this.getAttribute('data-supporticonmodal-id');
            var supporttitlemodalId = this.getAttribute('data-supporttitlemodal-id');
            var supportdescmodalId = this.getAttribute('data-supportdescmodal-id');
            var featurenormalmodalId = this.getAttribute('data-featurenormalmodal-id');
            var featureorangemodalId = this.getAttribute('data-featureorangemodal-id');
            var featuredescmodalId = this.getAttribute('data-featuredescmodal-id');
            var featureiconmodalId = this.getAttribute('data-featureiconmodal-id');
            var featuretitlemodalId = this.getAttribute('data-featuretitlemodal-id');
            var featuredescmodalId = this.getAttribute('data-featuredescmodal-id');
            var servernormalmodalId = this.getAttribute('data-servernormalmodal-id');
            var serverorangemodalId = this.getAttribute('data-serverorangemodal-id');
            var serverdescmodalId = this.getAttribute('data-serverdescmodal-id');
            var servericonmodalId = this.getAttribute('data-servericonmodal-id');
            var servertitlemodalId = this.getAttribute('data-servertitlemodal-id');
            var serverdescmodalId = this.getAttribute('data-serverdescmodal-id');
            var technormalmodalId = this.getAttribute('data-technormalmodal-id');
            var techorangemodalId = this.getAttribute('data-techorangemodal-id');
            var techdescmodalId = this.getAttribute('data-techdescmodal-id');
            var techtitlemodalId = this.getAttribute('data-techtitlemodal-id');
            var techlistmodalId = this.getAttribute('data-techlistmodal-id');
            var techimgmodalId = this.getAttribute('data-techimgmodal-id');
            var benefitsnormalmodalId = this.getAttribute('data-benefitsnormalmodal-id');
            var benefitsorangemodalId = this.getAttribute('data-benefitsorangemodal-id');
            var benefitsdescmodalId = this.getAttribute('data-benefitsdescmodal-id');
            var benefitdescmodalId = this.getAttribute('data-benefitdescmodal-id');
            var benefitsimgmodalId = this.getAttribute('data-benefitsimgmodal-id');
            var anytimenormalmodalId = this.getAttribute('data-anytimenormalmodal-id');
            var anytimeorangemodalId = this.getAttribute('data-anytimeorangemodal-id');
            var anytimedescmodalId = this.getAttribute('data-anytimedescmodal-id');
            var anytimeiconmodalId = this.getAttribute('data-anytimeiconmodal-id');
            var anytimetitlemodalId = this.getAttribute('data-anytimetitlemodal-id');
            var faqquestionmodalId = this.getAttribute('data-faqquestionmodal-id');
            var faqanswermodalId = this.getAttribute('data-faqanswermodal-id');

            // Close the modals based on their IDs
            closeModal('myModal', modalId);
            closeModal('mysubtitle', subtitlemodalId);
            closeModal('mysliderlist', listmodalId);
            closeModal('sliderbtnlink', linkmodalId);
            closeModal('sliderimage', imagemodalId);
            closeModal('AddSlider', '');
            closeModal('aboutimage', aboutimagemodalId);
            closeModal('aboutp', aboutpmodalId);
            closeModal('aboutnormaltext', aboutnormalmodalId);
            closeModal('aboutorangetext', aboutorangemodalId);
            closeModal('AddAbout', '');
            closeModal('plannormaltext', plannormalmodalId);
            closeModal('planorangetext', planorangemodalId);
            closeModal('plandesc', plandescmodalId);
            closeModal('AddAssurance', '');
            closeModal('assurancenormaltext', assurancenormalmodalId);
            closeModal('assuranceorangetext',assuranceorangemodalId);
            closeModal('assurancedesc', assurancedescmodalId);
            closeModal('assuranceicon', assuranceiconmodalId);
            closeModal('assurancetitle', assurancetitlemodalId);
            closeModal('assurancelist', assurancelistmodalId);
            closeModal('Addmigration', '');
            closeModal('migimage', migimagemodalId);
            closeModal('migdesc', migdescmodalId);
            closeModal('mignormaltext', mignormalmodalId);
            closeModal('migorangetext', migorangemodalId);
            closeModal('miglink', miglinkmodalId);
            closeModal('Addwhychoose', '');
            closeModal('whyvnetnormaltext', whyvnetnormalmodalId);
            closeModal('whyvnetorangetext', whyvnetorangemodalId);
            closeModal('whyvnetdesc', whyvnetdescmodalId);
            closeModal('supporticon', supporticonmodalId);
            closeModal('supporttitle', supporttitlemodalId);
            closeModal('supportdesc', supportdescmodalId);
            closeModal('AddFeature', '');
            closeModal('featurenormaltext', featurenormalmodalId);
            closeModal('featureorangetext',featureorangemodalId);
            closeModal('featureedesc', featuredescmodalId);
            closeModal('featureicon', featureiconmodalId);
            closeModal('featuretitle', featuretitlemodalId);
            closeModal('featuredesc', featuredescmodalId);
            closeModal('AddServer', '');
            closeModal('servernormaltext', servernormalmodalId);
            closeModal('serverorangetext',serverorangemodalId);
            closeModal('serveredesc', serverdescmodalId);
            closeModal('servericon', servericonmodalId);
            closeModal('servertitle', servertitlemodalId);
            closeModal('serverdesc', serverdescmodalId);
            closeModal('Addtechnical', '');
            closeModal('technormaltext', technormalmodalId);
            closeModal('techorangetext',techorangemodalId);
            closeModal('techdesc', techdescmodalId);
            closeModal('techtitle', techtitlemodalId);
            closeModal('techlist',techlistmodalId);
            closeModal('techimg', techimgmodalId);
            closeModal('AddBenefit', '');
            closeModal('benefitsnormaltext', benefitsnormalmodalId);
            closeModal('benefitsorangetext',benefitsorangemodalId);
            closeModal('benefitsdesc', benefitsdescmodalId);
            closeModal('benefitsimg', benefitsimgmodalId);
            closeModal('benefitdesc', benefitdescmodalId);
            closeModal('Addanytime', '');
            closeModal('anytimenormaltext', anytimenormalmodalId);
            closeModal('anytimeorangetext',anytimeorangemodalId);
            closeModal('anytimedesc', anytimedescmodalId);
            closeModal('anytimeicon', anytimeiconmodalId);
            closeModal('anytimetitle', anytimetitlemodalId);
            closeModal('Addfaq', '');
            closeModal('faqquestion', faqquestionmodalId);
            closeModal('faqanswer', faqanswermodalId);

        });
    });

    // Function to close modal by ID
    // function closeModal(prefix, modalId) {
    //     var modal = document.getElementById(prefix + modalId);
    //     if (modal) {
    //         modal.style.display = "none";
    //     }
    // }
    // Function to close modal by ID
function closeModal(prefix, modalId) {
    var modal = $('#' + prefix + modalId);
    if (modal) {
        modal.css('display', 'none');
    }
}   
    // Delete
    $(document).ready(function() {
        // slider
        $('body').on('click', '.delete-title-btn', function(){
        // $('.delete-title-btn').on('click', function() {
            var slideId = $(this).data('slide-id');
            console.log(slideId);
            $.ajax({
                type: 'POST',
                url: '{{ url("admin/webhosting/delete-slider-title") }}/' + slideId,
                dataType: 'json',
                data: {
                    '_token': '{{ csrf_token() }}',
                },
                success: function(response) {
                    if (response.success) {
                       console.log(response.success);
                        Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                        $('.slider').find(`#slidertitle-${slideId}`).remove();
                        $('#selectslidertitle option[value="' + slideId + '"]').remove();
                    } else {
                        console.error(response.error);
                    }
                },
                error: function(error) {
                    console.error('AJAX request failed:', error);
                }
            });
        });
        $('body').on('click', '.delete-subtitle-btn', function(){
            var slideId = $(this).data('slide-id');
            console.log(slideId);
            $.ajax({
                type: 'POST',
                url: '{{ url("admin/webhosting/delete-slider-subtitle") }}/' + slideId,
                dataType: 'json',
                data: {
                    '_token': '{{ csrf_token() }}',
                },
                success: function(response) {
                    if (response.success) {
                       console.log(response.success);
                        Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                        $('.slider').find(`#slidersubtitle-${slideId}`).remove();
                    } else {
                        console.error(response.error);
                    }
                },
                error: function(error) {
                    console.error('AJAX request failed:', error);
                }
            });
        });
        $('body').on('click', '.delete-link-btn', function(){
            var slideId = $(this).data('slide-id');
            console.log(slideId);
            $.ajax({
                type: 'POST',
                url: '{{ url("admin/webhosting/delete-slider-link") }}/' + slideId,
                dataType: 'json',
                data: {
                    '_token': '{{ csrf_token() }}',
                },
                success: function(response) {
                    if (response.success) {
                       console.log(response.success);
                        Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                        $('.slider').find(`#sliderlink_${slideId}`).remove();
                    } else {
                        console.error(response.error);
                    }
                },
                error: function(error) {
                    console.error('AJAX request failed:', error);
                }
            });
        });
        $('body').on('click', '.delete-image-btn', function(){
            var slideId = $(this).data('slide-id');
            console.log(slideId);
            $.ajax({
                type: 'POST',
                url: '{{ url("admin/webhosting/delete-slider-image") }}/' + slideId,
                dataType: 'json',
                data: {
                    '_token': '{{ csrf_token() }}',
                },
                success: function(response) {
                    if (response.success) {
                       console.log(response.success);
                        Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                        $('.slider').find(`#sliderimg-${slideId}`).remove();
                    } else {
                        console.error(response.error);
                    }
                },
                error: function(error) {
                    console.error('AJAX request failed:', error);
                }
            });
        });
        // about
        $('body').on('click', '.delete-aboutimage-btn', function(){
            var aboutId = $(this).data('about-id');
            $.ajax({
                type: 'POST',
                url: '{{ url("admin/webhosting/delete-about-image") }}/' + aboutId,
                dataType: 'json',
                data: {
                    '_token': '{{ csrf_token() }}',
                },
                success: function(response) {
                    if (response.success) {
                       console.log(response.success);
                        Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                        $('.about_view').find(`#aboutimage-${aboutId}`).remove();
                    } else {
                        console.error(response.error);
                    }
                },
                error: function(error) {
                    console.error('AJAX request failed:', error);
                }
            });
        });
        $('body').on('click', '.delete-abouttitle-btn', function(){
            var aboutId = $(this).data('about-id');
            $.ajax({
                type: 'POST',
                url: '{{ url("admin/webhosting/delete-about-title") }}/' + aboutId,
                dataType: 'json',
                data: {
                    '_token': '{{ csrf_token() }}',
                },
                success: function(response) {
                    if (response.success) {
                       console.log(response.success);
                        Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                        $('.about_view').find(`#abouttitle-${aboutId}`).remove();
                    } else {
                        console.error(response.error);
                    }
                },
                error: function(error) {
                    console.error('AJAX request failed:', error);
                }
            });
        });
        $('body').on('click', '.delete-aboutorangetitle-btn', function(){
            var aboutId = $(this).data('about-id');
            $.ajax({
                type: 'POST',
                url: '{{ url("admin/webhosting/delete-about-orangetitle") }}/' + aboutId,
                dataType: 'json',
                data: {
                    '_token': '{{ csrf_token() }}',
                },
                success: function(response) {
                    if (response.success) {
                       console.log(response.success);
                        Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                        $('.about_view').find(`#aboutorangetitle-${aboutId}`).remove();
                    } else {
                        console.error(response.error);
                    }
                },
                error: function(error) {
                    console.error('AJAX request failed:', error);
                }
            });
        });
        $('body').on('click', '.delete-aboutdesc-btn', function(){
            var aboutId = $(this).data('about-id');
            $.ajax({
                type: 'POST',
                url: '{{ url("admin/webhosting/delete-about-desc") }}/' + aboutId,
                dataType: 'json',
                data: {
                    '_token': '{{ csrf_token() }}',
                },
                success: function(response) {
                    if (response.success) {
                       console.log(response.success);
                        Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                        $('.about_view').find(`#aboutdesc-${aboutId}`).remove();
                    } else {
                        console.error(response.error);
                    }
                },
                error: function(error) {
                    console.error('AJAX request failed:', error);
                }
            });
        });
        // assurance
        $('body').on('click', '.delete-assuranceicon-btn', function(){
            var assuranceId = $(this).data('assurance-id');
            $.ajax({
                type: 'POST',
                url: '{{ url("admin/webhosting/delete-assurance-icon") }}/' + assuranceId,
                dataType: 'json',
                data: {
                    '_token': '{{ csrf_token() }}',
                },
                success: function(response) {
                    if (response.success) {
                       console.log(response.success);
                        Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                        $('.assurance_view').find(`#assuranceicon-${assuranceId}`).remove();
                    } else {
                        console.error(response.error);
                    }
                },
                error: function(error) {
                    console.error('AJAX request failed:', error);
                }
            });
        });
        // migration
        $('body').on('click', '.delete-migtitle-btn', function(){
            var migId = $(this).data('mig-id');
            $.ajax({
                type: 'POST',
                url: '{{ url("admin/webhosting/delete-mig-title") }}/' + migId,
                dataType: 'json',
                data: {
                    '_token': '{{ csrf_token() }}',
                },
                success: function(response) {
                    if (response.success) {
                       console.log(response.success);
                        Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                        $('.migration_view').find(`#migtitle-${migId}`).remove();
                    } else {
                        console.error(response.error);
                    }
                },
                error: function(error) {
                    console.error('AJAX request failed:', error);
                }
            });
        });
        $('body').on('click', '.delete-migorangetitle-btn', function(){
            var migId = $(this).data('mig-id');
            $.ajax({
                type: 'POST',
                url: '{{ url("admin/webhosting/delete-mig-orangetitle") }}/' + migId,
                dataType: 'json',
                data: {
                    '_token': '{{ csrf_token() }}',
                },
                success: function(response) {
                    if (response.success) {
                       console.log(response.success);
                        Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                        $('.migration_view').find(`#migorangetitle-${migId}`).remove();
                    } else {
                        console.error(response.error);
                    }
                },
                error: function(error) {
                    console.error('AJAX request failed:', error);
                }
            });
        });
        $('body').on('click', '.delete-migdesc-btn', function(){
            var migId = $(this).data('mig-id');
            $.ajax({
                type: 'POST',
                url: '{{ url("admin/webhosting/delete-mig-desc") }}/' + migId,
                dataType: 'json',
                data: {
                    '_token': '{{ csrf_token() }}',
                },
                success: function(response) {
                    if (response.success) {
                       console.log(response.success);
                        Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                        $('.migration_view').find(`#migdesc-${migId}`).remove();
                    } else {
                        console.error(response.error);
                    }
                },
                error: function(error) {
                    console.error('AJAX request failed:', error);
                }
            });
        });
        $('body').on('click', '.delete-miglink-btn', function(){
            var migId = $(this).data('mig-id');
            $.ajax({
                type: 'POST',
                url: '{{ url("admin/webhosting/delete-mig-link") }}/' + migId,
                dataType: 'json',
                data: {
                    '_token': '{{ csrf_token() }}',
                },
                success: function(response) {
                    if (response.success) {
                       console.log(response.success);
                        Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                        $('.migration_view').find(`#miglink-${migId}`).remove();
                    } else {
                        console.error(response.error);
                    }
                },
                error: function(error) {
                    console.error('AJAX request failed:', error);
                }
            });
        });
        $('body').on('click', '.delete-migimage-btn', function(){
            var migId = $(this).data('mig-id');
            $.ajax({
                type: 'POST',
                url: '{{ url("admin/webhosting/delete-mig-image") }}/' + migId,
                dataType: 'json',
                data: {
                    '_token': '{{ csrf_token() }}',
                },
                success: function(response) {
                    if (response.success) {
                       console.log(response.success);
                        Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                        $('.migration_view').find(`#migimage-${migId}`).remove();
                    } else {
                        console.error(response.error);
                    }
                },
                error: function(error) {
                    console.error('AJAX request failed:', error);
                }
            });
        });
        // support
        $('body').on('click', '.delete-supporticon-btn', function(){
            var supportId = $(this).data('support-id');
            $.ajax({
                type: 'POST',
                url: '{{ url("admin/webhosting/delete-support-icon") }}/' + supportId,
                dataType: 'json',
                data: {
                    '_token': '{{ csrf_token() }}',
                },
                success: function(response) {
                    if (response.success) {
                       console.log(response.success);
                        Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                        $('.support_view').find(`#supporticon-${supportId}`).remove();
                    } else {
                        console.error(response.error);
                    }
                },
                error: function(error) {
                    console.error('AJAX request failed:', error);
                }
            });
        });
        $('body').on('click', '.delete-supporttitle-btn', function(){
            var supportId = $(this).data('support-id');
            $.ajax({
                type: 'POST',
                url: '{{ url("admin/webhosting/delete-support-title") }}/' + supportId,
                dataType: 'json',
                data: {
                    '_token': '{{ csrf_token() }}',
                },
                success: function(response) {
                    if (response.success) {
                       console.log(response.success);
                        Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                        $('.support_view').find(`#supporttitle-${supportId}`).remove();
                    } else {
                        console.error(response.error);
                    }
                },
                error: function(error) {
                    console.error('AJAX request failed:', error);
                }
            });
        });
        $('body').on('click', '.delete-supportdesc-btn', function(){
            var supportId = $(this).data('support-id');
            $.ajax({
                type: 'POST',
                url: '{{ url("admin/webhosting/delete-support-desc") }}/' + supportId,
                dataType: 'json',
                data: {
                    '_token': '{{ csrf_token() }}',
                },
                success: function(response) {
                    if (response.success) {
                       console.log(response.success);
                        Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                        $('.support_view').find(`#supportdesc-${supportId}`).remove();
                    } else {
                        console.error(response.error);
                    }
                },
                error: function(error) {
                    console.error('AJAX request failed:', error);
                }
            });
        });
        // feature
        $('body').on('click', '.delete-featureicon-btn', function(){
            var featureId = $(this).data('feature-id');
            $.ajax({
                type: 'POST',
                url: '{{ url("admin/webhosting/delete-feature-icon") }}/' + featureId,
                dataType: 'json',
                data: {
                    '_token': '{{ csrf_token() }}',
                },
                success: function(response) {
                    if (response.success) {
                       console.log(response.success);
                        Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                        $('.feature_view').find(`#featureicon-${featureId}`).remove();
                    } else {
                        console.error(response.error);
                    }
                },
                error: function(error) {
                    console.error('AJAX request failed:', error);
                }
            });
        });
        $('body').on('click', '.delete-featuretitle-btn', function(){
            var featureId = $(this).data('feature-id');
            $.ajax({
                type: 'POST',
                url: '{{ url("admin/webhosting/delete-feature-title") }}/' + featureId,
                dataType: 'json',
                data: {
                    '_token': '{{ csrf_token() }}',
                },
                success: function(response) {
                    if (response.success) {
                       console.log(response.success);
                        Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                        $('.feature_view').find(`.featurestitle-${featureId}`).remove();
                    } else {
                        console.error(response.error);
                    }
                },
                error: function(error) {
                    console.error('AJAX request failed:', error);
                }
            });
        });
        $('body').on('click', '.delete-featuredesc-btn', function(){
            var featureId = $(this).data('feature-id');
            $.ajax({
                type: 'POST',
                url: '{{ url("admin/webhosting/delete-feature-desc") }}/' + featureId,
                dataType: 'json',
                data: {
                    '_token': '{{ csrf_token() }}',
                },
                success: function(response) {
                    if (response.success) {
                       console.log(response.success);
                        Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                        $('.feature_view').find(`#featuredesc-${featureId}`).remove();
                    } else {
                        console.error(response.error);
                    }
                },
                error: function(error) {
                    console.error('AJAX request failed:', error);
                }
            });
        });
        // server
        $('body').on('click', '.delete-servericon-btn', function(){
            var serverId = $(this).data('server-id');
            $.ajax({
                type: 'POST',
                url: '{{ url("admin/webhosting/delete-server-img") }}/' + serverId,
                dataType: 'json',
                data: {
                    '_token': '{{ csrf_token() }}',
                },
                success: function(response) {
                    if (response.success) {
                       console.log(response.success);
                        Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                        $('.server_view').find(`#serverimg-${serverId}`).remove();
                    } else {
                        console.error(response.error);
                    }
                },
                error: function(error) {
                    console.error('AJAX request failed:', error);
                }
            });
        });
        $('body').on('click', '.delete-servertitle-btn', function(){
            var serverId = $(this).data('server-id');
            $.ajax({
                type: 'POST',
                url: '{{ url("admin/webhosting/delete-server-title") }}/' + serverId,
                dataType: 'json',
                data: {
                    '_token': '{{ csrf_token() }}',
                },
                success: function(response) {
                    if (response.success) {
                       console.log(response.success);
                        Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                        $('.server_view').find(`#servertitle-${serverId}`).remove();
                    } else {
                        console.error(response.error);
                    }
                },
                error: function(error) {
                    console.error('AJAX request failed:', error);
                }
            });
        });
        $('body').on('click', '.delete-serverdesc-btn', function(){
            var serverId = $(this).data('server-id');
            $.ajax({
                type: 'POST',
                url: '{{ url("admin/webhosting/delete-server-desc") }}/' + serverId,
                dataType: 'json',
                data: {
                    '_token': '{{ csrf_token() }}',
                },
                success: function(response) {
                    if (response.success) {
                       console.log(response.success);
                        Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                        $('.server_view').find(`#serverdesc-${serverId}`).remove();
                    } else {
                        console.error(response.error);
                    }
                },
                error: function(error) {
                    console.error('AJAX request failed:', error);
                }
            });
        });
        // technical
        $('body').on('click', '.delete-techtitle-btn', function(){
            var techId = $(this).data('tech-id');
            $.ajax({
                type: 'POST',
                url: '{{ url("admin/webhosting/delete-tech-title") }}/' + techId,
                dataType: 'json',
                data: {
                    '_token': '{{ csrf_token() }}',
                },
                success: function(response) {
                    if (response.success) {
                       console.log(response.success);
                        Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                        $('.technical_view').find(`#techtitle-${techId}`).remove();
                    } else {
                        console.error(response.error);
                    }
                },
                error: function(error) {
                    console.error('AJAX request failed:', error);
                }
            });
        });
        $('body').on('click', '.delete-techimg-btn', function(){
            var techId = $(this).data('tech-id');
            $.ajax({
                type: 'POST',
                url: '{{ url("admin/webhosting/delete-tech-img") }}/' + techId,
                dataType: 'json',
                data: {
                    '_token': '{{ csrf_token() }}',
                },
                success: function(response) {
                    if (response.success) {
                       console.log(response.success);
                        Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                        $(`#techimg-${techId}`).remove();
                    } else {
                        console.error(response.error);
                    }
                },
                error: function(error) {
                    console.error('AJAX request failed:', error);
                }
            });
        });
        $('body').on('click', '.delete-techlist-btn', function(){
            var techId = $(this).data('tech-id');
            $.ajax({
                type: 'POST',
                url: '{{ url("admin/webhosting/delete-tech-list") }}/' + techId,
                dataType: 'json',
                data: {
                    '_token': '{{ csrf_token() }}',
                },
                success: function(response) {
                    if (response.success) {
                       console.log(response.success);
                        Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                        $(`#techlist-${techId}`).remove();
                    } else {
                        console.error(response.error);
                    }
                },
                error: function(error) {
                    console.error('AJAX request failed:', error);
                }
            });
        });
        // benefits
        $('body').on('click', '.delete-benefitsdesc-btn', function(){
            var benefitsId = $(this).data('benefits-id');
            $.ajax({
                type: 'POST',
                url: '{{ url("admin/webhosting/delete-benefits-desc") }}/' + benefitsId,
                dataType: 'json',
                data: {
                    '_token': '{{ csrf_token() }}',
                },
                success: function(response) {
                    if (response.success) {
                       console.log(response.success);
                        Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                        $('.benefit_view').find(`#benefitdesc-${benefitsId}`).remove();
                    } else {
                        console.error(response.error);
                    }
                },
                error: function(error) {
                    console.error('AJAX request failed:', error);
                }
            });
        });
        $('body').on('click', '.delete-benefitsimg-btn', function(){
            var benefitsId = $(this).data('benefits-id');
            $.ajax({
                type: 'POST',
                url: '{{ url("admin/webhosting/delete-benefits-img") }}/' + benefitsId,
                dataType: 'json',
                data: {
                    '_token': '{{ csrf_token() }}',
                },
                success: function(response) {
                    if (response.success) {
                       console.log(response.success);
                        Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                        $('.benefit_view').find(`#benefitimg-${benefitsId}`).remove();
                    } else {
                        console.error(response.error);
                    }
                },
                error: function(error) {
                    console.error('AJAX request failed:', error);
                }
            });
        });
        // anytime
        $('body').on('click', '.delete-anytimeicon-btn', function(){
            var anytimeId = $(this).data('anytime-id');
            $.ajax({
                type: 'POST',
                url: '{{ url("admin/webhosting/delete-anytime-icon") }}/' + anytimeId,
                dataType: 'json',
                data: {
                    '_token': '{{ csrf_token() }}',
                },
                success: function(response) {
                    if (response.success) {
                       console.log(response.success);
                        Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                        $('.anytime_view').find(`#anytimeicon-${anytimeId}`).remove();
                    } else {
                        console.error(response.error);
                    }
                },
                error: function(error) {
                    console.error('AJAX request failed:', error);
                }
            });
        });
        $('body').on('click', '.delete-anytimetitle-btn', function(){
            var anytimeId = $(this).data('anytime-id');
            $.ajax({
                type: 'POST',
                url: '{{ url("admin/webhosting/delete-anytime-title") }}/' + anytimeId,
                dataType: 'json',
                data: {
                    '_token': '{{ csrf_token() }}',
                },
                success: function(response) {
                    if (response.success) {
                       console.log(response.success);
                        Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                        $('.anytime_view').find(`#anytimetitle-${anytimeId}`).remove();
                    } else {
                        console.error(response.error);
                    }
                },
                error: function(error) {
                    console.error('AJAX request failed:', error);
                }
            });
        });
        // faq
        $('body').on('click', '.delete-faqquestion-btn', function(){
            var faqId = $(this).data('faq-id');
            $.ajax({
                type: 'POST',
                url: '{{ url("admin/delete-faq-question") }}/' + faqId,
                dataType: 'json',
                data: {
                    '_token': '{{ csrf_token() }}',
                },
                success: function(response) {
                    if (response.success) {
                       console.log(response.success);
                        Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                        $('.faq_view').find(`#faqquestion-${faqId}`).remove();
                    } else {
                        console.error(response.error);
                    }
                },
                error: function(error) {
                    console.error('AJAX request failed:', error);
                }
            });
        });
        $('body').on('click', '.delete-faqanswer-btn', function(){
            var faqId = $(this).data('faq-id');
            $.ajax({
                type: 'POST',
                url: '{{ url("admin/delete-faq-answer") }}/' + faqId,
                dataType: 'json',
                data: {
                    '_token': '{{ csrf_token() }}',
                },
                success: function(response) {
                    if (response.success) {
                       console.log(response.success);
                        Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                        $('.faq_view').find(`#faqanswer-${faqId}`).remove();
                    } else {
                        console.error(response.error);
                    }
                },
                error: function(error) {
                    console.error('AJAX request failed:', error);
                }
            });
        });
    });
    $(document).ready(function() {
        $('.accordion-list > li > .answer').hide();

        $('body').on('click', '.accordion-list > li', function(){
            if ($(this).hasClass("active")) {
                $(this).removeClass("active").find(".answer").slideUp();
            } else {
                $(".accordion-list > li.active .answer").slideUp();
                $(".accordion-list > li.active").removeClass("active");
                $(this).addClass("active").find(".answer").slideDown();
            }
            return false;
        });

    });
    document.addEventListener("DOMContentLoaded", function() {
        const toggleElements = document.querySelectorAll(".toggle-acc");

        toggleElements.forEach(function(toggleElement) {
            toggleElement.addEventListener("click", function() {
                // Find the Font Awesome icon inside the clicked element
                const iconElement = toggleElement.querySelector(".fa");

                // Toggle the icon by changing its class
                if (iconElement.classList.contains("fa-angle-down")) {
                    iconElement.classList.remove("fa-angle-down");
                    iconElement.classList.add("fa-angle-up");
                } else {
                    iconElement.classList.remove("fa-angle-up");
                    iconElement.classList.add("fa-angle-down");
                }
            });
        });
    });

    // add Slider form
    $(document).ready(function () {
        $('body').on('submit', '#addSliderForm', function(e){
        // $(document).on('submit', '#addSliderForm', function (e) {
            e.preventDefault();
            var formData = new FormData($('#addSliderForm')[0]);
			var csrfToken = "{{ csrf_token() }}";
            $.ajax({
                type: 'POST',
                url: '{{ url("admin/webhosting/add-web-slider") }}',
                data: formData,
				  headers: {
                        'X-CSRF-TOKEN': csrfToken
                 },
                contentType: false,
                processData: false,
                success: function(response) {
                    if (response.success) {
                        Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                        $('.error').text('');
                        let data = response.data; 
                        console.log(data);
                        $('#selectslidertitle').append(`
                            <option value="${data.id ?? '' }">
                                ${data.title ?? '' }
                            </option>
                        `);  
                        if (data && data.id > 0) {
                            var imageUrl = '{{ asset("web/images/slider/") }}' + '/' + data.pic;
                            if ($('#type').val() === 'add') {
                                var rows = $(` 
                                <div class="slider stick-dots">
                                    <div class="slide" style="background: ${data.bg_color}"  id="${data.id}">
                                        <a class="float-end delsliderbutton" data-id="${data.id}" data-slug = "${data.slug}">
                                            <button class="btn btn-danger"><i class="ti ti-trash"></i></button></a>
                                        <div class="slide__content slide__content__left col-xl-6 col-lg-6 col-md-6 col-sm-12 col">
                                            <div class="slide__content--headings text-left">
                                                <button class="btn modal-trigger" id="editmodal"  data-id="${data.id}" data-target="myModal${data.id}"><i class="ti ti-pencil edit_icon"></i></button>
                                                <p class="animated top-title" data-animation-in="fadeInUp" data-delay-in="0.3" id="slidertitle-${data.id}">
                                                    ${data.title}
                                                </p>
                                                <button class="btn modal-trigger mt-2" data-id="${data.id}" data-target="mysubtitle${data.id}"><i
                                                            class="ti ti-pencil edit_icon"></i></button>
                                                <h2 class="animated title" data-animation-in="fadeInUp" id="slidersubtitle-${data.id}">${data.subtitle}
                                                </h2>
                                                <ul class="animated sliderlist_view-${data.id}" data-animation-in="fadeInUp"></ul>
                                                <a href="{{ url('/client/plancomparison') }}?submenu_slug={{ @lastSegment(request()->path()) }}"
                                                    class="btn-light btn button-custom animated btn-custom-primary"
                                                    data-animation-in="fadeInUp" target="_blank" id="sliderlink-${data.id}">Explore Plans
                                                </a>
                                                <button class="btn modal-trigger" id="editsliderlinkemodal" data-id="${data.id}" data-target="sliderbtnlink${data.id}"><i
                                                    class="ti ti-pencil edit_icon"></i></button>
                                            </div>
                                            
                                        </div>
                                        <div class="slide__content_img slide__content_img_right col-xl-6 col-lg-6 col-md-6 col-sm-12 col">
                                            <img id="sliderimg-${data.id}" class="animated top-title" data-animation-in="fadeInRight" data-delay-in="0.3"
                                                src="${imageUrl}" alt="#">
                                        <button class="btn modal-trigger" id="editsliderimgmodal" data-id="${data.id}" data-target="sliderimage${data.id}"><i class="ti ti-pencil edit_icon"></i></button>
                                        </div>
                                    </div>
                                </div>
                                `);
                                $('.slider').slick('slickAdd',rows);
                                var imageUrl = '{{ asset("web/images/slider/") }}' + '/' + data.pic;
                                var sliderformdata = $(` 
                                <!-- The Modal of slider title -->
                                    <div class="modal" id="myModal${data.id}">
                                        <!-- Modal content -->
                                        <div class="modal-content">
                                            <div class="row">
                                                <div class="col-lg-6">
                                                    <h3>Update Slider Title</h3>
                                                </div>
                                                <div class="col-lg-6">
                                                    <span class="close" data-modal-id="${data.id}">&times;</span>
                                                </div>
                                            </div>
                                            <form data-id="${data.id}" id="editslidertitleForm"  method="post"
                                                enctype="multipart/form-data" id="post-form" data-id="cid">
                                                <input type="hidden" id="cid" class="cid" value="${data.id}"
                                                    name="cid">
                                                <input type="hidden" id="old_pic" class="old_pic" value="${data.pic}"
                                                    name="old_pic">
                                                @csrf
                                                <input type="hidden" name="slug" value="${data.slug ?? '' }">
                                                <div class="card-body banner_card">
                                                    <div class="row">
                                                        <input type="hidden" value="${data.id}">
                                                        <div class="col-lg-6">
                                                            <input type="text" name="title" value="${data.title }"
                                                                class="form-control">
                                                        </div>
                                                        <div class="col-lg-6">
                                                            <button type="submit" class="btn btn-primary mt-1 w-30"
                                                                id="submit-btn">SUBMIT</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                    <!-- The Modal of slider subtitle -->
                                    <div id="mysubtitle${data.id}" class="modal">
                                        <!-- Modal content -->
                                        <div class="modal-content">
                                            <div class="row">
                                                <div class="col-lg-6">
                                                    <h3>Update Slider SubTitle</h3>
                                                </div>
                                                <div class="col-lg-6">
                                                    <span class="close" data-subtitlemodal-id="${data.id}">&times;</span>
                                                </div>
                                            </div>
                                            <form data-id="${data.id}" id="editslidersubtitleForm" method="post"
                                                enctype="multipart/form-data" id="post-form" data-id="cid">
                                                <input type="hidden" id="cid" class="cid" value="${data.id}"
                                                    name="cid">
                                                <input type="hidden" id="old_pic" class="old_pic" value="${data.pic }"
                                                    name="old_pic">
                                                @csrf
                                                <input type="hidden" name="slug" value="${data.slug ?? '' }">
                                                <div class="card-body banner_card">
                                                    <div class="row">
                                                        <input type="hidden" value="${data.id}">
                                                        <div class="col-lg-6">
                                                            <input type="text" name="subtitle" value="${data.subtitle}"
                                                                class="form-control">
                                                        </div>
                                                        <div class="col-lg-6">
                                                            <button type="submit" class="btn btn-primary mt-1 w-20"
                                                                id="submit-btn">SUBMIT</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>

                                    </div>
                                    <!-- The Modal of slider btn link -->
                                    <div id="sliderbtnlink${data.id}" class="modal">
                                        <!-- Modal content -->
                                        <div class="modal-content">
                                            <div class="row">
                                                <div class="col-lg-6">
                                                    <h3>Update Slider Button Link</h3>
                                                </div>
                                                <div class="col-lg-6">
                                                    <span class="close" data-linkmodal-id="${data.id}">&times;</span>
                                                </div>
                                            </div>
                                            <form data-id="${data.id}" id="editsliderlinkForm" method="post"
                                                enctype="multipart/form-data" id="post-form" data-id="cid">
                                                <input type="hidden" id="cid" class="cid" value="${data.id}"
                                                    name="cid">
                                                <input type="hidden" id="old_pic" class="old_pic" value="${data.pic}"
                                                    name="old_pic">
                                                @csrf
                                                <input type="hidden" name="slug" value="${data.slug ?? '' }">
                                                <div class="card-body banner_card">
                                                    <div class="row">
                                                        <input type="hidden" value="${data.id}">
                                                        <div class="col-lg-6">
                                                            <input type="text" name="link" value="${data.link }"
                                                                class="form-control">
                                                        </div>
                                                        <div class="col-lg-6">
                                                            <button type="submit" class="btn btn-primary mt-1 w-20"
                                                                id="submit-btn">SUBMIT</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                    <!-- The Modal of slider image -->
                                    <div id="sliderimage${data.id}" class="modal">
                                        <!-- Modal content -->
                                        <div class="modal-content">
                                            <div class="row">
                                                <div class="col-lg-6">
                                                    <h3>Update Slider Image</h3>
                                                </div>
                                                <div class="col-lg-6">
                                                    <span class="close" data-imagemodal-id="${data.id}">&times;</span>
                                                </div>
                                            </div>imageUrl
                                            <form data-id="${data.id}" id="editsliderimgForm"  method="post"
                                                enctype="multipart/form-data" id="post-form" data-id="cid">
                                                <input type="hidden" id="cid" class="cid" value="${data.id}"
                                                    name="cid">
                                                <input type="hidden" id="old_pic" class="old_pic" value="${data.pic }"
                                                    name="old_pic">
                                                @csrf
                                                <input type="hidden" name="slug" value="${data.slug ?? '' }">
                                                <div class="card-body banner_card">
                                                    <div class="row">
                                                        <input type="hidden" value="${data.id}">
                                                        <div class="col-lg-6">
                                                            <input type="file" name="pic" class="form-control">
                                                            <img src="${imageUrl}" class="responsive"
                                                                alt="" width="100">
                                                        </div>
                                                        <div class="col-lg-6">
                                                            <button type="submit" class="btn btn-primary mt-1 w-20"
                                                                id="submit-btn">SUBMIT</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                `);
                                $('.sliderformdata').append(sliderformdata);
                            }
                        }

                        document.getElementById('AddSlider').style.display = 'none';
                    } else {
                        console.error(response.error);
                    }
                }
            });
        });
        $('body').on('click', '.addsliderlist', function(e) {
        // $('body').on('submit', '.addSliderListForm', function(e) {
            e.preventDefault();
			var sliderlistdata = $(this).parents('.banner__slider').find('.slide');
            // console.log(sliderlistdata);
            var selectedSliderId = $('#selectslidertitle').val();
            $.ajax({
                type: 'POST',
                url: '{{ url("admin/webhosting/add-web-slider-list") }}',
                data: {
                    "_token": "{{ csrf_token() }}",
                    cid: 0,
                    list: $('.list').val(),
                    title_id: selectedSliderId,
                    slug: $('.slug').val(),
                },
                success: function(response) {
                    if (response.success) {
                        Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                        
                        // Append new data if present
						 sliderlistdata.each(function() {
                            var sliderid = ($(this).attr('id'));
                            console.log(sliderid);
                            console.log(selectedSliderId);
                            console.log(selectedSliderId === sliderid);
                            if (selectedSliderId === sliderid) { 
                            if ($('#type').val() === 'add') {
                                var rows = `
                                        <div class="sliderlistli-${response.data.id}">
                                            <button class="btn modal-trigger" data-target="mysliderlist${response.data.id}"><i class="ti ti-pencil edit_icon"></i></button>
                                            <a class="delsliderlistbutton" data-id="${response.data.id}" id="custom-a">
                                                <button class="btn"> <i class="ti ti-trash"></i></button>
                                            </a>
                                            <li class="sliderlist-${response.data.id}"><i class="fa fa-check"></i> ${response.data.list}</li>
                                        </div>
                                `;
                                $('.sliderlist_view-' + selectedSliderId).append(rows);

                                // Create modal form for editing
                                var sliderformdata = `
                                    <!-- The Modal of slider list-->
                                    <div id="mysliderlist${response.data.id}" class="modal">
                                        <!-- Modal content -->
                                        <div class="modal-content">
                                            <div class="row">
                                                <div class="col-lg-6">
                                                    <h3>Update Slider List</h3>
                                                </div>
                                                <div class="col-lg-6">
                                                    <span class="close" data-listmodal-id="${response.data.id}">&times;</span>
                                                </div>
                                            </div>
                                            <form data-id="${response.data.id}" id="EditSliderListForm"  method="post" enctype="multipart/form-data" id="post-form" data-id="cid">
                                                <input type="hidden" id="cid" class="cid" value="${response.data.id}" name="cid">
                                                <input type="hidden" id="title_id" class="title_id" value="${response.data.title_id }" name="title_id">
                                                @csrf
                                                <input type="hidden" name="slug" value="${response.data.slug ?? '' }">
                                                <div class="card-body banner_card">
                                                    <div class="row">
                                                        <div class="col-lg-6">
                                                            <input type="text" id="sliderlist-${response.data.id}"  name="list" value="${response.data.list }" class="form-control">
                                                        </div>
                                                        <div class="col-lg-6">
                                                            <button type="submit" class="btn btn-primary mt-1 w-20" id="submit-btn">SUBMIT</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                `;
                                $('.sliderformdata').append(sliderformdata);
                            }
                            }
                        });					
                        document.getElementById('AddSlider').style.display = 'none';
                    } else {
                        console.error(response.error);
                    }
                },
                error: function(xhr, textStatus, errorThrown) {
                    console.error("Error:", errorThrown);
                }
            });
        });
    });

    // add about form
    $(document).ready(function () {
        $('body').on('submit', '.addAboutForm', function(e) {
            e.preventDefault();
            var formData = new FormData($(this)[0]);

            $.ajax({
                type: 'POST',
                url: '{{ url("admin/webhosting/add-web-about") }}',
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                
                    if (response.success) {
                        Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                       $('.error').text('');
                        let data = response.data;
                        if (data && data.id > 0){
                            var imageUrl = '{{ asset("web/images/webhosting/") }}' + '/' + data.pic;
                            if ($('#type').val() === 'add') {
                                // var rows = $(`
                                //     <div class="col-lg-12 d-flex flex_wrap" id="about-${data.id}">
                                //         <div class="col-xl-5 col-lg-5 col-md-12 col-sm-12 col-12 d-flex align-items-center" data-aos="fade-right">
                                //             <img id="aboutimage-${data.id}" src="${imageUrl}" alt="aboutwebhosting">
                                //             <button class="btn modal-trigger flex-wrap" data-target="aboutimage${data.id}">
                                //                 <i class="ti ti-pencil edit_icon"></i>
                                //             </button>
                                //         </div>
                                //         <div class="col-xl-7 col-lg-7 col-md-12 col-sm-12 col-12 p-5">
                                //             <button class="btn modal-trigger" data-target="aboutnormaltext${data.id}">
                                //                 <i class="ti ti-pencil edit_icon"></i>
                                //             </button>
                                //             <button class="btn modal-trigger edit_ml" data-target="aboutorangetext${data.id}">
                                //                 <i class="ti ti-pencil edit_icon"></i>
                                //             </button>
                                //             <h3 class="section-title" data-aos="fade-up" id="abouttitle-${data.id}">
                                //                 ${data.title ?? ''}<span id="aboutorangetitle-${data.id}">${data.orange_title ?? ''}</span>
                                //             </h3>
                                //             <p data-aos="fade-left" id="aboutdesc-${data.id}">
                                //                 ${data.desc ?? ''}
                                //             </p>
                                //             <button class="btn modal-trigger float-end" data-target="aboutp${data.id}">
                                //                 <i class="ti ti-pencil edit_icon"></i>
                                //             </button>
                                //         </div>
                                //         <div class="col-lg-12">
                                //             <a class="delaboutbutton" data-id="${data.id}" data-slug="${data.slug}">
                                //                 <button class="btn btn-danger float-end"><i class="ti ti-trash"></i></button>
                                //             </a>
                                //         </div>
                                //     </div>
                                // `);
                                var rows = $(`
                                    <div class="col-lg-12 d-flex flex_wrap" id="about-${data.id}">
                                        <div class="col-xl-5 col-lg-5 col-md-12 col-sm-12 col-12 d-flex align-items-center aos-init aos-animate" data-aos="fade-right">
                                            <img id="aboutimage-${data.id}" src="${imageUrl}" alt="aboutwebhosting">
                                            
                                                <button class="btn modal-trigger flex-wrap" data-target="aboutimage${data.id}"><i class="ti ti-pencil edit_icon"></i></button>
                                            
                                        </div>
                                        <div class="col-xl-7 col-lg-7 col-md-12 col-sm-12 col-12 p-5">
                                            <button class="btn modal-trigger" data-target="aboutnormaltext${data.id}"><i class="ti ti-pencil edit_icon"></i></button>
                                            <button class="btn modal-trigger edit_ml" data-target="aboutorangetext${data.id}"><i class="ti ti-pencil edit_icon"></i></button>
                                            <h3 class="section-title aos-init aos-animate" data-aos="fade-up" id="abouttitle-${data.id}">   ${data.title ?? ''}<span id="aboutorangetitle${data.id}">
                                                ${data.orange_title ?? ''}</span></h3>

                                            <p id="aboutdesc-${data.id}" class="aboutdesc editor">${data.desc ?? ''}</p>
                                            <button class="btn modal-trigger float-end" data-target="aboutp${data.id}"><i class="ti ti-pencil edit_icon"></i></button>
                                        </div>
                                        <a class="delaboutbutton" data-id="${data.id}" data-slug="${data.slug}">
                                            <button class="btn btn-danger float-end"><i class="ti ti-trash"></i></button></a>
                                    </div>
                                `);
                                
                                $('.about_view').append(rows);
                                var aboutformdata = $(` 
                                    <!-- The Modal of about image -->
                                    <div class="modal" id="aboutimage${data.id }">
                                        <!-- Modal content -->
                                        <div class="modal-content">
                                            <div class="row">
                                                <div class="col-lg-6">
                                                    <h3>Update About Image</h3>
                                                </div>
                                                <div class="col-lg-6">
                                                    <span class="close" data-aboutimgmodal-id="${data.id }">&times;</span>
                                                </div>
                                            </div>
                                            <form data-id="${data.id }" class="editaboutimgForm" method="post" data-id="cid"
                                                enctype="multipart/form-data">
                                                <input type="hidden" id="type" name="type" value="edit" />
                                                <input type="hidden" id="cid" class="cid" value="${data.id }"
                                                    name="cid">
                                                <input type="hidden" id="old_pic" class="old_pic" value="${data.pic }"
                                                    name="old_pic">
                                                @csrf
                                                <input type="hidden" name="slug" value="${data.slug ?? '' }">
                                                <div class="card-body banner_card">
                                                    <div class="row">
                                                        <input type="hidden" value="${data.id }">
                                                        <div class="col-lg-6">
                                                            <input type="file" name="pic" class="form-control">
                                                            <img src="${imageUrl}" alt="#"
                                                                width="100">
                                                        </div>
                                                        <div class="col-lg-6">
                                                            <button type="submit" class="btn btn-primary mt-1 w-20"
                                                                id="submit-btn">SUBMIT</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                    <!-- The Modal of about noraml text -->
                                    <div class="modal" id="aboutnormaltext${data.id }">
                                        <!-- Modal content -->
                                        <div class="modal-content">
                                            <div class="row">
                                                <div class="col-lg-6">
                                                    <h3>Update About Normal text</h3>
                                                </div>
                                                <div class="col-lg-6">
                                                    <span class="close" data-aboutnormalmodal-id="${data.id }">&times;</span>
                                                </div>
                                            </div>
                                            <form data-id="${data.id }"  class="editabouttitleForm" method="post" data-id="cid"
                                                enctype="multipart/form-data">
                                                <input type="hidden" id="cid" class="cid" value="${data.id }"
                                                    name="cid">
                                                <input type="hidden" id="old_pic" class="old_pic" value="${data.pic }"
                                                    name="old_pic">
                                                @csrf
                                                <input type="hidden" name="slug" value="${data.slug ?? '' }">
                                                <div class="card-body banner_card">
                                                    <div class="row">
                                                        <input type="hidden" value="${data.id }">
                                                        <div class="col-lg-6">
                                                            <input type="text" name="title" class="form-control"
                                                                value="${data.title }">
                                                        </div>
                                                        <div class="col-lg-6">
                                                            <button type="submit" class="btn btn-primary mt-1 w-20"
                                                                id="submit-btn">SUBMIT</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                    <!-- The Modal of about orange text -->
                                    <div class="modal" id="aboutorangetext${data.id }">
                                        <!-- Modal content -->
                                        <div class="modal-content">
                                            <div class="row">
                                                <div class="col-lg-6">
                                                    <h3>Update About Normal text</h3>
                                                </div>
                                                <div class="col-lg-6">
                                                    <span class="close" data-aboutorangemodal-id="${data.id }">&times;</span>
                                                </div>
                                            </div>
                                            <form data-id="${data.id }" class="editaboutorangetitleForm" method="post"
                                                data-id="cid" enctype="multipart/form-data">
                                                <input type="hidden" id="cid" class="cid" value="${data.id }"
                                                    name="cid">
                                                <input type="hidden" id="old_pic" class="old_pic" value="${data.pic }"
                                                    name="old_pic">
                                                @csrf
                                                <input type="hidden" name="slug" value="${data.slug ?? '' }">
                                                <div class="card-body banner_card">
                                                    <div class="row">
                                                        <div class="col-lg-6">
                                                            <input type="hidden" value="${data.id }">
                                                            <input type="text" name="orange_title" class="form-control"
                                                                value="${data.orange_title }">
                                                        </div>
                                                        <div class="col-lg-6">
                                                            <button type="submit" class="btn btn-primary mt-1 w-20"
                                                                id="submit-btn">SUBMIT</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                    <!-- The Modal of about description -->
                                    <div class="modal" id="aboutp${data.id }">
                                        <!-- Modal content -->
                                        <div class="modal-content">
                                            <div class="row">
                                                <div class="col-lg-6">
                                                    <h3>Update About Description</h3>
                                                </div>
                                                <div class="col-lg-6">
                                                    <span class="close" data-aboutpmodal-id="${data.id }">&times;</span>
                                                </div>
                                            </div>
                                            <form data-id="${data.id }" class="editaboutdescForm" a method="post" data-id="cid"
                                                enctype="multipart/form-data">
                                                <input type="hidden" id="cid" class="cid" value="${data.id }"
                                                    name="cid">
                                                <input type="hidden" id="old_pic" class="old_pic" value="${data.pic }"
                                                    name="old_pic">
                                                @csrf
                                                <input type="hidden" name="slug" value="${data.slug ?? '' }">
                                                <div class="card-body banner_card">
                                                    <div class="row">
                                                        <input type="hidden" value="${data.id }">
                                                        <div class="col-lg-6">
                                                            <textarea name="desc" class="form-control editor" style="cursor: pointer;">${data.desc }
                                                            </textarea>
                                                        </div>
                                                        <div class="col-lg-6">
                                                            <button type="submit" class="btn btn-primary mt-1 w-20"
                                                                id="submit-btn">SUBMIT</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                `);
                                $('.aboutformdata').append(aboutformdata);
                            }
                        }              
                        document.getElementById('AddAbout').style.display = 'none';
                    } else {
                        console.error(response.error);
                    }
                }
            });
        });
    });

    // add Assurance form
    $(document).ready(function () {
        $('body').on('submit', '#addAssuranceForm', function(e) {
            e.preventDefault();
            var formData = new FormData($('#addAssuranceForm')[0]);

            $.ajax({
                type: 'POST',
                url: '{{ url("admin/webhosting/add-web-assurance-card") }}',
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                
                     if (response.success) {
                        Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                       $('.error').text('');
                        console.log(response);
                        let data = response.data;
                        $('#selectassurancetitle').append(`
                            <option value="${data.id ?? '' }">
                                ${data.title ?? '' }
                            </option>
                        `); 
                        if (data && data.id > 0){
                            if ($('#type').val() === 'add') {
                                var rows = $(`
                                    <div class="col-md-6 col-lg-4 column mt-15 assurancedata" id="${data.id}">
                                        <div class="card card1" id="assurance-${data.id}">
                                            <a class="delassurancebutton" data-id="${data.id}" data-slug="${data.slug}" id="custom-a">
                                            <button class="btn btn-danger float-end"><i
                                                    class="ti ti-trash"></i></button>
                                            </a>
                                            <div>
                                                <button class="btn modal-trigger edit_ml" data-target="assuranceicon${data.id}"><i
                                                                class="ti ti-pencil edit_icon"></i></button>
                                            </div>
                                            <div class="icon-wrapper" id="assuranceicon-${data.id}">
                                                ${data.icon}
                                            </div>
                                            <div>
                                                <button class="btn modal-trigger"  data-target="assurancetitle${data.id}"><i
                                                        class="ti ti-pencil edit_icon"></i></button>
                                            </div> 
                                            <h3 id="assurancetitle-${data.id}">${data.title} </h3>
                                            <div class="p_margin"><div class="assurancelist_view-${data.id}"></div></div>
                                        </div>
                                    </div>
                                    `);

                                    $('.assurance_view').append(rows);
									var originalValue = data.icon;
									var cleanedValue = originalValue.replace(/<i class="([^"]+)"><\/i>/,data.icon);
                                    var assuranceformdata = $(` 
                                    <!-- The Modal of assurance icon -->
                                    <div class="modal" id="assuranceicon${data.id }">
                                        <!-- Modal content -->
                                        <div class="modal-content">
                                            <div class="row">
                                                <div class="col-lg-6">
                                                    <h3>Update Assurance Icon</h3>
                                                </div>
                                                <div class="col-lg-6">
                                                    <span class="close" data-assuranceiconmodal-id="${data.id }">&times;</span>
                                                </div>
                                            </div>
                                            <form class="assuranceiconForm" method="post" data-id="cid">
                                            <input type="hidden" id="cid"
                                                class="cid" value="${data.id }"
                                                name="cid">
                                            <input type="hidden" name="slug"
                                                value="${data.slug ?? '' }">
                                            @csrf
                                            <div class="card p-2">
                                                <div class="row">
                                                    <div class="col-lg-6">
                                                        <label for=""
                                                            class="text-dark"> Icon
                                                        </label>
                                                        <input type="text" name="icon"
                                                            class="form-control"
                                                            value='${cleanedValue }'>
                                                    </div>

                                                    <div class="col-lg-1">
                                                        <button
                                                            class="btn btn-primary mt-3">ADD</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                        </div>
                                    </div>
                                    <!-- The Modal of assurance title -->
                                    <div class="modal" id="assurancetitle${data.id}">
                                        <!-- Modal content -->
                                        <div class="modal-content">
                                            <div class="row">
                                                <div class="col-lg-6">
                                                    <h3>Update Assurance Title</h3>
                                                </div>
                                                <div class="col-lg-6">
                                                    <span class="close" data-assurancetitlemodal-id="${data.id }">&times;</span>
                                                </div>
                                            </div>
                                            <form class="assurancetitleForm"
                                            method="post" data-id="cid">
                                            <input type="hidden" id="cid"
                                                class="cid" value="${data.id }"
                                                name="cid">
                                            <input type="hidden" name="slug"
                                                value="${data.slug ?? '' }">
                                            @csrf
                                            <div class="card p-2">
                                                <div class="row">
                                                    <div class="col-lg-6">
                                                        <input type="text" name="title"
                                                        class="form-control"
                                                        value="${data.title }">
                                                    </div>

                                                    <div class="col-lg-1">
                                                        <button
                                                            class="btn btn-primary mt-3">ADD</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                        </div>
                                    </div>
                                    `);
                                $('.assuranceformdata').append(assuranceformdata);
                            }
                        }          						
                       document.getElementById('AddAssurance').style.display = 'none';
                    } else {
                        console.error(response.error);
                    }
                }
            });
        });
        $('body').on('click', '.addassurancelist', function(e) {
            e.preventDefault();
			var assurancelistdata = $(this).parents('.assurances_Data').find('.assurancedata');
            var selectedAssuranceId = $('#selectassurancetitle').val();
            $.ajax({
                type: 'POST',
                url: '{{ url("admin/webhosting/add-web-assurance-list") }}',
                data: {
                    "_token": "{{ csrf_token() }}",
                    cid: 0,
                    list: $('.assurancelist').val(),
                    title_id: selectedAssuranceId,
                    slug: $('.slug').val(),
                },
                success: function(response) {
                
                     if (response.success) {
                        Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                       $('.error').text('');
                        let data = response.data;
						   assurancelistdata.each(function() {
                            var assuranceid = ($(this).attr('id'));
							console.log(assuranceid);
                            console.log(selectedAssuranceId);
                            console.log(selectedAssuranceId === assuranceid);
                            if (selectedAssuranceId === assuranceid) {
                        if (data && data.id > 0){
                            if ($('#type').val() === 'add') {
                                var rows = $(`
                                    <div class="assurancelistli-${data.id}">
                                        <div>
                                            <p id="assurancelist-${data.id}">
                                                <i class="fa fa-dot-circle-o circle_icon"></i>${data.list ?? ''}
                                            </p>
                                        </div>
                                        <button class="btn modal-trigger edit_ml" data-target="assurancelist${data.id}">
                                            <i class="ti ti-pencil edit_icon"></i>
                                        </button>
                                        <a class="delassurancelistbutton" data-id="${data.id}" id="custom-a">
                                            <i class="ti ti-trash edit_icon"></i>
                                        </a>
                                    </div>
                                    `);

                                    $('.assurancelist_view-'+ selectedAssuranceId).append(rows);
                                    var assuranceformdata = `
                                    <!-- The Modal of slider list-->
                                    <div class="modal" id="assurancelist${data.id }">
                                        <!-- Modal content -->
                                        <div class="modal-content">
                                            <div class="row">
                                                <div class="col-lg-6">
                                                    <h3>UPDATE VNET ASSURANCE LIST</h3>
                                                </div>
                                                <div class="col-lg-6">
                                                    <span class="close" data-assurancelistmodal-id="${data.id }">&times;</span>
                                                </div>
                                            </div>
                                            <form data-id="${data.id }" id="EditAssuranceListForm"
                                                method="post" enctype="multipart/form-data"
                                                id="post-form" data-id="cid">
                                                <input type="hidden" id="cid"
                                                    class="cid"
                                                    value="${data.id }"
                                                    name="cid">
                                                <input type="hidden" id="title_id"
                                                    class="title_id"
                                                    value="${data.title_id }"
                                                    name="title_id">
                                                <input type="hidden" name="slug"
                                                    value="${data.slug ?? '' }">
                                                @csrf

                                                <div class="card p-2">
                                                    <div class="row">
                                                        <div class="col-lg-8">
                                                            <label for=""
                                                                class="text-dark">
                                                                list
                                                            </label>
                                                            <input type="text"
                                                                name="list"
                                                                class="form-control"
                                                                value="${data.list }"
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
                                `;
                                $('.assuranceformdata').append(assuranceformdata);
                            }
                        } 
						}
                        });						
                        document.getElementById('AddAssurance').style.display = 'none';
                    } else {
                        console.error(response.error);
                    }
                }
            });
        });
    });

    // add migration form
    $(document).ready(function () {
		
		$('body').on('submit', '.addMigrationForm', function(e) {
			e.preventDefault();
			var formData = new FormData($(this)[0]);

			$.ajax({
				type: 'POST',
				url: '{{ url("admin/webhosting/add-web-migration-card") }}',
				data: formData,
				contentType: false,
				processData: false,
				success: function(response) {
					if (response.success) {
						Swal.fire({
							title: "",
							text: response.message,
							icon: "success"
						});
						$('.error').text('');
						console.log(response);
						let data = response.data;
						console.log(data);
						if (data && data.id > 0){
							var imageUrl = '{{ asset("web/images/webhosting/") }}' + '/' + data.pic;
							if ($('#type').val() === 'add') {
								// var rows = $(`
								// 	 <div class="col-lg-12 d-flex flex_wrap" id="migration-${data.id}">
								// 			<div class="col-xl-7 col-lg-7 col-md-12 col-sm-12 text-left" data-aos="fade-left">
								// 				<div class="stats-text">
								// 					<div class="home-text">
								// 						<button class="btn"><i
								// 								class="ti ti-pencil edit_icon text-white modal-trigger"  data-target="mignormaltext${data.id}"></i></button>
														
								// 						<button class="btn modal-trigger edit_ml"  data-target="migorangetext${data.id}"><i
								// 									class="ti ti-pencil edit_icon text-white"></i></button>
														
													
								// 					<h3 class="section-title title-white" id="migtitle-${data.id}">${data.title ?? ''} <span id="migorangetitle-${data.id}">${data.orange_title ?? ''}</h3>
								// 						<p class="mb-50 text-white"  id="migdesc-${data.id}">${data.desc ?? ''} 
								// 						<button class="btn modal-trigger" data-target="migdesc${data.id}"><i
								// 									class="ti ti-pencil edit_icon text-white"></i></button>
														
								// 						</p>
								// 						<a href="${data.link}" id="miglink-${data.id}"><button class="talk btn-custom-primary btn-yellow">Call
								// 							us</button></a>
								// 						<button class="btn modal-trigger edit_ml"  data-target="miglink${data.id}"><i
								// 								class="ti ti-pencil edit_icon text-white"></i></button>
													
								// 					</div>
								// 				</div>
								// 			</div>
								// 			<div class="col-xl-5 col-lg-5 col-md-12 col-sm-12 col-12 text-left" data-aos="fade-right">
												
								// 				<button class="btn modal-trigger float-end mt-3" data-target="migimage${data.id}"><i class="ti ti-pencil edit_icon text-white"></i></button>
								// 				<img id="migimage-${data.id}" src="${imageUrl}"
								// 					class="img-fluid" alt="support">
								// 			</div>
								// 			<a class="delmigbutton float-start" data-id="${data.id}" data-slug="${data.slug}">
								// 				<button class="btn btn-danger mt-1"><i
								// 						class="fa fa-trash"></i></button>
								// 			</a>
								// 		</div>
								// 			`);
                                    var rows = $(`
                                    <div class="col-lg-12 d-flex flex_wrap mt-5" id="migration-${data.id}">
                                        <a class="delmigbutton" data-id="${data.id}" data-slug="${data.slug}">
                                            <button class="btn btn-danger mt-1"><i class="fa fa-trash"></i></button>
                                        </a>
                                        <div class="col-xl-7 col-lg-7 col-md-12 col-sm-12 text-left aos-init aos-animate" data-aos="fade-left">
                                            <div class="stats-text">
                                                <div class="home-text">
                                                    <button class="btn"><i class="ti ti-pencil edit_icon text-white modal-trigger" data-target="mignormaltext${data.id}"></i></button>
                                                    
                                                    <button class="btn modal-trigger edit_ml" data-target="migorangetext${data.id}"><i class="ti ti-pencil edit_icon text-white"></i></button>
                                                    
                                                
                                                <h3 class="section-title title-white" id="migtitle-${data.id}">${data.title ?? ''}  <span id="migorangetitle-${data.id}">${data.orange_title ?? ''} </span></h3>
                                                    <button class="btn modal-trigger" data-target="migdesc${data.id}"><i class="ti ti-pencil edit_icon text-white"></i></button>
                                                    
                                                    <p class="mb-50 text-white" id="migdesc-${data.id}">${data.desc ?? ''}</p>
                                                    <a href="" id="miglink-${data.id}"><button class="talk btn-custom-primary btn-yellow">Call
                                                        us</button></a>
                                                    <button class="btn modal-trigger edit_ml" data-target="miglink${data.id}"><i class="ti ti-pencil edit_icon text-white"></i></button>
                                                    
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xl-5 col-lg-5 col-md-12 col-sm-12 col-12 text-left aos-init aos-animate" data-aos="fade-right">
                                            
                                            <button class="btn modal-trigger mt-3" data-target="migimage${data.id}"><i class="ti ti-pencil edit_icon text-white"></i></button>
                                            <img id="migimage-${data.id}" src="${imageUrl}" class="img-fluid" alt="support">
                                        </div>
                                    </div>
                                    `);
								$('.migration_view').append(rows);
								var migrationformdata = $(`
									<div class="modal" id="migimage${data.id}">
										<!-- Modal content -->
										<div class="modal-content">
											<div class="row">
												<div class="col-lg-6">
													<h3>Update Migration Image</h3>
												</div>
												<div class="col-lg-6">
													<span class="close" data-migimgmodal-id="${data.id}">&times;</span>
												</div>
											</div>
											<form class="migimageForm" method="post" data-id="cid"
												enctype="multipart/form-data">
												<input type="hidden" id="cid" class="cid" value="${data.id}"
													name="cid">
												<input type="hidden" id="old_pic" class="old_pic" value="${data.pic}"
													name="old_pic">
												@csrf
												<input type="hidden" name="slug" value="${data.slug ?? ''}">
												<div class="card-body banner_card">
													<div class="row">
														<input type="hidden" value="${data.id}">
														<div class="col-lg-6">
															<input type="file" name="pic"
															class="form-control">
															<img src="${imageUrl}"
															alt="#" width="100">
														</div>
														<div class="col-lg-6">
															<button class="btn btn-primary mt-3">Update</button>
														</div>
													</div>
												</div>
											</form>
										</div>
									</div>
									<!-- The Modal of migration noraml text -->
									<div class="modal" id="mignormaltext${data.id}">
										<!-- Modal content -->
										<div class="modal-content">
											<div class="row">
												<div class="col-lg-6">
													<h3>Update Migration Normal text</h3>
												</div>
												<div class="col-lg-6">
													<span class="close" data-mignormalmodal-id="${data.id}">&times;</span>
												</div>
											</div>
											<form class="migtitleForm" method="post" data-id="cid"
												enctype="multipart/form-data">
												<input type="hidden" id="cid" class="cid" value="${data.id}"
													name="cid">
												<input type="hidden" id="old_pic" class="old_pic" value="${data.pic}"
													name="old_pic">
												@csrf
												<input type="hidden" name="slug" value="${data.slug ?? ''}">
												<div class="card-body banner_card">
													<div class="row">
														<input type="hidden" value="${data.id}">
														<div class="col-lg-6">
															<input type="text" name="title" class="form-control"
																value="${data.title}">
														</div>
														<div class="col-lg-6">
															<button class="btn btn-primary mt-3">Update</button>
														</div>
													</div>
												</div>
											</form>
										</div>
									</div>
									<!-- The Modal of migration orange text -->
									<div class="modal" id="migorangetext${data.id}">
										<!-- Modal content -->
										<div class="modal-content">
											<div class="row">
												<div class="col-lg-6">
													<h3>Update Migration Normal text</h3>
												</div>
												<div class="col-lg-6">
													<span class="close" data-migorangemodal-id="${data.id}">&times;</span>
												</div>
											</div>
											<form class="migsubtitleForm" method="post"
												data-id="cid" enctype="multipart/form-data">
												<input type="hidden" id="cid" class="cid" value="${data.id}"
													name="cid">
												<input type="hidden" id="old_pic" class="old_pic" value="${data.pic}"
													name="old_pic">
												@csrf
												<input type="hidden" name="slug" value="${data.slug ?? ''}">
												<div class="card-body banner_card">
													<div class="row">
														<div class="col-lg-6">
															<input type="hidden" value="${data.id}">
															<input type="text" name="orange_title" class="form-control"
																value="${data.orange_title}">
														</div>
														<div class="col-lg-6">
															<button class="btn btn-primary mt-3">Update</button>
														</div>
													</div>
												</div>
											</form>
										</div>
									</div>
									<!-- The Modal of migration description -->
									<div class="modal" id="migdesc${data.id}">
										<!-- Modal content -->
										<div class="modal-content">
											<div class="row">
												<div class="col-lg-6">
													<h3>Update Migration Description</h3>
												</div>
												<div class="col-lg-6">
													<span class="close" data-migdescmodal-id="${data.id}">&times;</span>
												</div>
											</div>
											<form class="migdescForm" method="post" data-id="cid"
												enctype="multipart/form-data">
												<input type="hidden" id="cid" class="cid" value="${data.id}"
													name="cid">
												<input type="hidden" id="old_pic" class="old_pic" value="${data.pic}"
													name="old_pic">
												@csrf
												<input type="hidden" name="slug" value="${data.slug ?? ''}">
												<div class="card-body banner_card">
													<div class="row">
														<input type="hidden" value="${data.id}">
														<div class="col-lg-6">
															<textarea name="desc" class="form-control editor" style="cursor: pointer;">${data.desc}
															</textarea>
														</div>
														<div class="col-lg-6">
															<button class="btn btn-primary mt-3">Update</button>
														</div>
													</div>
												</div>
											</form>
										</div>
									</div>
									<!-- The Modal of migration description -->
									<div class="modal" id="miglink${data.id}">
										<!-- Modal content -->
										<div class="modal-content">
											<div class="row">
												<div class="col-lg-6">
													<h3>Update Migration Link</h3>
												</div>
												<div class="col-lg-6">
													<span class="close" data-miglinkmodal-id="${data.id}">&times;</span>
												</div>
											</div>
											<form class="miglinkForm" method="post" data-id="cid"
												enctype="multipart/form-data">
												<input type="hidden" id="cid" class="cid" value="${data.id}"
													name="cid">
												<input type="hidden" id="old_pic" class="old_pic" value="${data.pic}"
													name="old_pic">
												@csrf
												<input type="hidden" name="slug" value="${data.slug ?? ''}">
												<div class="card-body banner_card">
													<div class="row">
														<input type="hidden" value="${data.id}">
														<div class="col-lg-6">
															<input type="text" name="link"
															class="form-control"
															value="${data.link ?? ''}">
														</div>
														<div class="col-lg-6">
															<button class="btn btn-primary mt-3">Update</button>
														</div>
													</div>
												</div>
											</form>
										</div>
									</div>
								`);
								$('.migrationformdata').append(migrationformdata);
							}
						}              
						document.getElementById('Addmigration').style.display = 'none';
					} else {
						// Check if 'response.error' exists before logging it
						if (response.error) {
							console.error(response.error);
						}
					}
				}
			});
		});
    });
   
    // add Why Choose VNET form
    $(document).ready(function () {
        $("#addSupportForm").submit(function(e) {
            e.preventDefault();
            var formData = new FormData($('#addSupportForm')[0]);

            $.ajax({
                type: 'POST',
                url: '{{ url("admin/webhosting/add-web-support-card") }}',
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                
                     if (response.success) {
                        Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                       $('.error').text('');
                        console.log(response);
                        let data = response.data;
                        console.log(data);
                        if (data && data.id > 0){
                            var imageUrl = '{{ asset("web/images/webhosting/") }}' + '/' + data.pic;
                            if ($('#type').val() === 'add') {
                                var rows = $(`
                                <div class="col" id="support-${data.id}">
                                    <div class="why-vnet-hosting match-height-item">
                                        <span class="why-vnet-img"  id="supporticon-${data.id}">
                                            ${data.icon}
                                        </span>
                                        <div class="support_icon">
                                            <button class="btn modal-trigger"  data-target="supporticon${data.id}"><i
                                                    class="ti ti-pencil edit_icon"></i></button>
                                          
                                        </div>
                                        <div class="why-vnet-content  supdesc-${data.id}">
                                            {{-- <h5> {{ $item->title ?? '' }}</h5> --}}
                                            <h5 id="supporttitle-${data.id}">${data.title ?? ''}
                                               
                                                
                                            </h5>
											 <button class="btn modal-trigger" data-target="supporttitle${data.id}"><i
                                                        class="ti ti-pencil edit_icon"></i></button>
                                            {{-- <p> {{ $item->desc ?? '' }}</p> --}}
                                            <p id="supportdesc-${data.id}"> ${data.desc ?? ''}</p>
                                            <button class="btn modal-trigger" data-target="supportdesc${data.id}"><i
                                                    class="ti ti-pencil edit_icon"></i></button>
                                           
                                        </div>
                                        <a class="delsupportbutton" data-id="${data.id}" data-slug="${data.slug}">
                                            <button class="btn btn-danger"><i
                                                    class="fa fa-trash"></i></button>
                                        </a>
                                    </div>
                                </div>
                                    `);

                                    $('.support_view').append(rows);
								
                            }
							var originalValue = data.icon;
							var cleanedValue = originalValue.replace(/<i class="([^"]+)"><\/i>/, data.icon);
							var whychooseformdata = $(` 
								<!-- The Modal of support icon -->
								<div class="modal" id="supporticon${data.id}">
									<!-- Modal content -->
									<div class="modal-content">
										<div class="row">
											<div class="col-lg-6">
												<h4>Update Support Icon</h4>
											</div>
											<div class="col-lg-6">
												<span class="close" data-supporticonmodal-id="${data.id}">&times;</span>
											</div>
										</div>
										<form data-id="${data.id}" class="supporticonForm" id="supporticonForm""
										method="post" data-id="cid">
										<input type="hidden" id="cid"
											class="cid" value="${data.id}"
											name="cid">
										<input type="hidden" name="slug"
											value="${data.slug ?? ''}">
										@csrf
										<div class="card p-2">
											<div class="row">
												<div class="col-lg-6">
													<label for=""
														class="text-dark"> Icon
													</label>
													<input type="text" name="icon"
														class="form-control"
														value='${cleanedValue}'>
												</div>

												<div class="col-lg-1">
													<button
														class="btn btn-primary mt-3">ADD</button>
												</div>
											</div>
										</div>
									</form>
									</div>
								</div>
								<!-- The Modal of support title -->
								<div class="modal" id="supporttitle${data.id}">
									<!-- Modal content -->
									<div class="modal-content">
										<div class="row">
											<div class="col-lg-6">
												<h4>Update Support Title</h4>
											</div>
											<div class="col-lg-6">
												<span class="close" data-supporttitlemodal-id="${data.id}">&times;</span>
											</div>
										</div>
										<form  data-id="${data.id}" class="supporttitleForm"  id="supporttitleForm"
										method="post" data-id="cid">
										<input type="hidden" id="cid"
											class="cid" value="${data.id}"
											name="cid">
										<input type="hidden" name="slug"
											value="${data.slug ?? ''}">
										@csrf
										<div class="card p-2">
											<div class="row">
												<div class="col-lg-6">
													<label for=""
														class="text-dark"> Icon
													</label>
													<input type="text" name="title"
													class="form-control"
													value="${data.title ?? ''}"
													required>
												</div>

												<div class="col-lg-1">
													<button
														class="btn btn-primary mt-3">ADD</button>
												</div>
											</div>
										</div>
									</form>
									</div>
								</div>
								<!-- The Modal of support Desc -->
								<div class="modal" id="supportdesc${data.id}">
									<!-- Modal content -->
									<div class="modal-content">
										<div class="row">
											<div class="col-lg-6">
												<h4>Update Support Description</h4>
											</div>
											<div class="col-lg-6">
												<span class="close" data-supportdescmodal-id="${data.id}">&times;</span>
											</div>
										</div>
										<form  data-id="${data.id}" class="supportdescForm" id="supportdescForm"
										method="post" data-id="cid">
										<input type="hidden" id="cid"
											class="cid" value="${data.id}"
											name="cid">
										<input type="hidden" name="slug"
											value="${data.slug ?? ''}">
										@csrf
										<div class="card p-2">
											<div class="row">
												<div class="col-lg-6">
													<textarea name="desc" class="form-control editor">${data.desc ?? ''}</textarea>
												</div>

												<div class="col-lg-1">
													<button
														class="btn btn-primary mt-3">ADD</button>
												</div>
											</div>
										</div>
									</form>
									</div>
								</div>
								`);
								$('.whychooseformdata').append(whychooseformdata);
                        }              
                        document.getElementById('Addwhychoose').style.display = 'none';
                    } else {
                        console.error(response.error);
                    }
                }
            });
        });
    });

    // add Feature form
    $(document).ready(function () {
        $("#addFeatureForm").submit(function(e) {
            e.preventDefault();
            var formData = new FormData($('#addFeatureForm')[0]);

            $.ajax({
                type: 'POST',
                url: '{{ url("admin/webhosting/add-web-feature") }}',
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                
                     if (response.success) {
                        Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                       $('.error').text('');
                        console.log(response);
                        let data = response.data;
                        console.log(data);
                        if (data && data.id > 0){
                            var imageUrl = '{{ asset("web/images/webhosting/") }}' + '/' + data.pic;
                            if ($('#type').val() === 'add') {
                                var rows = $(`
                                <div class="col-xl-3 col-lg-3 col-md-3 col-sm-6 col-12 box" id="feature-${data.id}">
                                    <div class="standard-features-col stdftrbox match-height-item">
                                        <a class="float-end delfeaturetbutton" data-id="${data.id}" data-slug="${data.slug}">
                                            <button class="btn btn-danger"><i
                                                    class="fa fa-trash"></i></button>
                                        </a>
                                        <button class="btn modal-trigger edit_ml"  data-target="featureicon${data.id}"><i
                                                class="ti ti-pencil edit_icon text-white"></i></button>
                                       
                                        <h3 id="featureicon-${data.id}"> ${data.icon ?? ''} </h3>
                                    <button class="btn modal-trigger" data-target="featuretitle${data.id}"><i
                                                class="ti ti-pencil edit_icon text-white"></i></button>
                                       
                                        <h5 class="featurestitle-${data.id}"> ${data.title ?? '' } </h5>
                                        <button class="btn modal-trigger" data-target="featuredesc${data.id}"><i
                                                class="ti ti-pencil edit_icon text-white"></i></button>
                                       
                                        <p class="text-white" id="featuredesc-${data.id}">${data.desc ?? ''}</p>
                                    </div>
                                </div>
                                    `);

                                $('.feature_view').append(rows);
								var originalValue = data.icon;
								var cleanedValue = originalValue.replace(/<i class="([^"]+)"><\/i>/, data.icon);
								var featureformdata = $(` 
									<!-- The Modal of Feature icon -->
									<div class="modal" id="featureicon${data.id}">
										<!-- Modal content -->
										<div class="modal-content">
											<div class="row">
												<div class="col-lg-6">
													<h4>Update Feature Icon</h4>
												</div>
												<div class="col-lg-6">
													<span class="close" data-featureiconmodal-id="${data.id}">&times;</span>
												</div>
											</div>
										   
											{{-- action="{{ url('admin/webhosting/add-feature-card-icon')}" --}}
											<form  data-id="${data.id}" class="featureiconForm" id="featureiconForm" method="post" data-id="cid"  enctype="multipart/form-data">
											<input type="hidden" id="cid"
												class="cid" value="${data.id}"
												name="cid">
											<input type="hidden" name="slug"
												value="${data.slug ?? ''}">
											@csrf
											<div class="card p-2">
												<div class="row">
													<div class="col-lg-6">
														<input type="text" name="icon"
															class="form-control"
															value='${cleanedValue}'>
													</div>

													<div class="col-lg-1">
														<button
															class="btn btn-primary mt-3">ADD</button>
													</div>
												</div>
											</div>
										</form>
										</div>
									</div>
									<!-- The Modal of Feature title -->
									<div class="modal" id="featuretitle${data.id}">
										<!-- Modal content -->
										<div class="modal-content">
											<div class="row">
												<div class="col-lg-6">
													<h4>Update Feature Title</h4>
												</div>
												<div class="col-lg-6">
													<span class="close" data-featuretitlemodal-id="${data.id}">&times;</span>
												</div>
											</div>
											<form  data-id="${data.id}" class="featuretitlesForm"
											method="post" data-id="cid">
											<input type="hidden" id="cid"
												class="cid" value="${data.id}"
												name="cid">
											<input type="hidden" name="slug"
												value="${data.slug ?? ''}">
											@csrf
											<div class="card p-2">
												<div class="row">
													<div class="col-lg-6">
														<input type="text" name="title"
														class="form-control"
														value="${data.title ?? ''}"
														required>
													</div>

													<div class="col-lg-1">
														<button
															class="btn btn-primary mt-3">ADD</button>
													</div>
												</div>
											</div>
										</form>
										</div>
									</div>
									<!-- The Modal of Feature Desc -->
									<div class="modal" id="featuredesc${data.id}">
										<!-- Modal content -->
										<div class="modal-content">
											<div class="row">
												<div class="col-lg-6">
													<h4>Update Feature Description</h4>
												</div>
												<div class="col-lg-6">
													<span class="close" data-featuredescmodal-id="${data.id}">&times;</span>
												</div>
											</div>
											<form data-id="${data.id}" class="featuredescForm" id="featuredescForm"
											method="post" data-id="cid">
											<input type="hidden" id="cid"
												class="cid" value="${data.id}"
												name="cid">
											<input type="hidden" name="slug"
												value="${data.slug ?? ''}">
											@csrf
											<div class="card p-2">
												<div class="row">
													<div class="col-lg-6">
														<textarea name="desc" class="form-control editor">${data.desc ?? ''}</textarea>
													</div>

													<div class="col-lg-1">
														<button
															class="btn btn-primary mt-3">ADD</button>
													</div>
												</div>
											</div>
										</form>
										</div>
									</div>
								`);
								$('.featureformdata').append(featureformdata);
                            }
                        }              
                        document.getElementById('AddFeature').style.display = 'none';
                    } else {
                        console.error(response.error);
                    }
                }
            });
        });
    });

    // add Data center form
    $(document).ready(function () {
        $("#addServerForm").submit(function(e) {
            e.preventDefault();
            var formData = new FormData($('#addServerForm')[0]);

            $.ajax({
                type: 'POST',
                url: '{{ url("admin/webhosting/add-web-server-card") }}',
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                
                     if (response.success) {
                        Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                       $('.error').text('');
                        console.log(response);
                        let data = response.data;
                        console.log(data);
                        if (data && data.id > 0){
                            var imageUrl = '{{ asset("web/images/webhosting/") }}' + '/' + data.pic;
                            if ($('#type').val() === 'add') {
                                var rows = $(`
                                <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12 col-12 mb-4" id="server-${data.id}">
                                    <a class="float-end delservertbutton" data-id="${data.id}" data-slug="${data.slug}">
                                        <button class="btn btn-danger"><i
                                                class="fa fa-trash"></i></button>
                                    </a>
                                    <div class="ourbox web-hosting-box shadow match-height-item servedesc-${data.id}">
                                        <button class="btn modal-trigger edit_ml"  data-target="serverimage${data.id}"><i
                                                class="ti ti-pencil edit_icon"></i></button>
                                      
                                        <div class="ouricon">
                                            <img id="serverimg-${data.id}" src="${imageUrl}"
                                                alt="#">
                                        </div>
                                        <button class="btn modal-trigger" data-target="servertitle${data.id}"><i
                                                class="ti ti-pencil edit_icon"></i></button>
                                       
                                        <h4 id="servertitle-${data.id}">  ${data.title ?? '' } </h4>
                                        <button class="btn modal-trigger" data-target="serverdesc${data.id}"><i
                                                class="ti ti-pencil edit_icon"></i></button>
                                       
                                        <span id="serverdesc-${data.id}">  ${data.desc ?? ''} </span>
                                    </div>
                                </div>
                                    `);

								$('.server_view').append(rows);
								var serverformdata = $(` 
									 <!-- The Modal of Server image -->
									<div class="modal" id="serverimage${data.id}">
										<!-- Modal content -->
										<div class="modal-content">
											<div class="row">
												<div class="col-lg-6">
													<h4>Update Server Image</h4>
												</div>
												<div class="col-lg-6">
													<span class="close" data-servericonmodal-id="${data.id}">&times;</span>
												</div>
											</div>
											<form data-id="${data.id}" class="serverimageForm" method="post" data-id="cid" enctype="multipart/form-data">
												<input type="hidden" id="cid"
													class="cid" value="${data.id}"
													name="cid">
												<input type="hidden" name="slug"
													value="${data.slug ?? ''}">
												@csrf
												<div class="card p-2">
													<div class="row">
														<div class="col-lg-6">
															<input type="file" name="pic"
															class="form-control">
															<img src="${imageUrl}"
																alt="#" width="100">
														</div>
														<div class="col-lg-1">
															<button class="btn btn-primary mt-3">Update</button>
														</div>
													</div>
												</div>
											</form>
										</div>
									</div>
									<!-- The Modal of Server title -->
									<div class="modal" id="servertitle${data.id}">
										<!-- Modal content -->
										<div class="modal-content">
											<div class="row">
												<div class="col-lg-6">
													<h4>Update Server Title</h4>
												</div>
												<div class="col-lg-6">
													<span class="close" data-servertitlemodal-id="${data.id}">&times;</span>
												</div>
											</div>
											<form data-id="${data.id}" class="servertitleForm"  method="post" data-id="cid">
												<input type="hidden" id="cid"
													class="cid" value="${data.id}"
													name="cid">
												<input type="hidden" name="slug"
													value="${data.slug ?? ''}">
												@csrf
												<div class="card p-2">
													<div class="row">
														<div class="col-lg-6">
															<input type="text" name="title"
															class="form-control"
															value="${data.title ?? ''}"
															required>
														</div>

														<div class="col-lg-1">
															<button class="btn btn-primary mt-3">Update</button>
														</div>
													</div>
												</div>
											</form>
										</div>
									</div>
									<!-- The Modal of Server Desc -->
									<div class="modal" id="serverdesc${data.id}">
										<!-- Modal content -->
										<div class="modal-content">
											<div class="row">
												<div class="col-lg-6">
													<h4>Update Server Description</h4>
												</div>
												<div class="col-lg-6">
													<span class="close" data-serverdescmodal-id="${data.id}">&times;</span>
												</div>
											</div>
											<form data-id="${data.id}" class="serverdescForm"  method="post" data-id="cid">
												<input type="hidden" id="cid"
													class="cid" value="${data.id}"
													name="cid">
												<input type="hidden" name="slug"
													value="${data.slug ?? ''}">
												@csrf
												<div class="card p-2">
													<div class="row">
														<div class="col-lg-6">
															<textarea name="desc" class="form-control editor">${data.desc ?? ''}</textarea>
														</div>

														<div class="col-lg-1">
															<button class="btn btn-primary mt-3">Update</button>
														</div>
													</div>
												</div>
											</form>
										</div>
									</div>
								`);
								$('.serverformdata').append(serverformdata);
                            }
                        }              
                        document.getElementById('AddServer').style.display = 'none';
                    } else {
                        console.error(response.error);
                    }
                }
            });
        });
    });

    // add Technical form
    $(document).ready(function () {
        $("#addTechnicalForm").submit(function(e) {
            e.preventDefault();
            var formData = new FormData($('#addTechnicalForm')[0]);

            $.ajax({
                type: 'POST',
                url: '{{ url("admin/webhosting/add-web-technical-card") }}',
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                
                     if (response.success) {
                        Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                       $('.error').text('');
                        console.log(response);
                        let data = response.data;
                        console.log(data);
                        $('#selecttechcard').append(`
                            <option value="${data.id}">
                                        ${data.title}
                                </option>
                        `);
                        if (data && data.id > 0){
                            var imageUrl = '{{ asset("web/images/webhosting/") }}' + '/' + data.pic;
                            if ($('#type').val() === 'add') {
                                var rows = $(`
                                    <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12 col-12 tech_mb" data-aos="fade-up" data-aos-duration="1000" id="${data.id}">
                                        <div class="our_box shadow match-height-item mb-45" id="technical-${data.id}">
                                            <a class="float-end deltechnicalbutton" data-id="${data.id}" data-slug="${data.slug}"
                                                id="custom-a">
                                                <button class="btn btn-danger"><i
                                                        class="fa fa-trash"></i></button>
                                            </a>
                                            <div class="text-center">
                                            <button class="btn modal-trigger text-center" data-target="techtitle${data.id}"><i
                                                        class="ti ti-pencil edit_icon"></i></button>
                                            <h5 class="text-center" id="techtitle-${data.id}"> ${data.title}
                                            </h5>
                                            <div class="technicallist_view-${data.id}"></div>
                                            </div>
                                        </div>
                                    </div>
                                    `);

                                    $('.technical_view').append(rows);
									var technicalformdata = $(` 
									<!-- The Modal of Technical title -->
									<div class="modal" id="techtitle${data.id}">
										<!-- Modal content -->
										<div class="modal-content">
											<div class="row">
												<div class="col-lg-6">
													<h4>Update Technical Title</h4>
												</div>
												<div class="col-lg-6">
													<span class="close" data-techtitlemodal-id="${data.id}">&times;</span>
												</div>
											</div>
											<form class="techtitleForm"  id="techtitleForm" method="post" data-id="cid">
												<input type="hidden" id="cid"
													class="cid" value="${data.id}"
													name="cid">
												<input type="hidden" name="slug"
													value="${data.slug ?? ''}">
												@csrf
												<div class="card p-2">
													<div class="row">
														<div class="col-lg-6">
															<input type="text" name="title"
															class="form-control"
															value="${data.title ?? ''}"
															required>
														</div>

														<div class="col-lg-1">
															<button class="btn btn-primary mt-3">Update</button>
														</div>
													</div>
												</div>
											</form>
										</div>
									</div>
								`);
								$('.technicalformdata').append(technicalformdata);
                            }
                        }              
                        document.getElementById('Addtechnical').style.display = 'none';
                    } else {
                        console.error(response.error);
                    }
                }
            });
        });
        $('body').on('submit', '#addTechnicalListForm', function(e){
            e.preventDefault();
            var formData = new FormData(this);
            var techlistdata = $(this).parents('.technical_specifications').find('.tech_mb');
            var selectedTechId = $('#selecttechcard').val();
            formData.append('title_id', selectedTechId);
            $.ajax({
                type: 'POST',
                url: '{{ url("admin/webhosting/add-web-technical-list") }}',
                data: formData,
                dataType: "json",
                processData: false,
                contentType: false,
                success: function(response) {
                
                     if (response.success) {
                        Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                       $('.error').text('');
                        console.log(response);
                        let data = response.data;
                            techlistdata.each(function() {
                            var techid = ($(this).attr('id'));
                            var imageUrl = '{{ asset("web/images/webhosting/") }}' + '/' + data.pic;
                            if (selectedTechId === techid) {
                            if ($('#type').val() === 'add') {
                                var rows = $(`
                                <ul class="tecnical_ul_ml" id="technicallist-${data.id}">
                                    <button class="btn modal-trigger" data-target="techimg${data.id}"><i
                                                class="ti ti-pencil edit_icon"></i></button>
                                        <button class="btn modal-trigger"  data-target="techlist${data.id}"><i
                                                class="ti ti-pencil edit_icon"></i></button>
                                        <a class="btn btn-danger float-end deltechnicallistbutton" data-id="${data.id}" data-slug="${data.slug}"
                                            id="custom-a"><i class="ti ti-trash"></i></a>
                                        <li> 
                                            <img id="techlistimg-${data.id}" src="${imageUrl}" alt="not found"  id="techimg-${data.id}"> <span id="techlist-${data.id}">${data.list}</span>
                                        </li>
                                </ul>
                                    `);

                                    $('.technicallist_view-' + selectedTechId).append(rows);
									
									var technicalformdata = $(` 
                                        <!-- The Modal of Technical List -->
                                        <div class="modal" id="techlist${data.id}">
                                            <!-- Modal content -->
                                            <div class="modal-content">
                                                <div class="row">
                                                    <div class="col-lg-6">
                                                        <h4>Update Technical List</h4>
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <span class="close" data-techlistmodal-id="${data.id}">&times;</span>
                                                    </div>
                                                </div>
                                                <form  data-id="${data.id}" class="edittechlistForm" method="post" data-id="cid" enctype="multipart/form-data">
                                                    <input type="hidden" id="cid" class="cid" value="${data.id}" name="cid">
                                                    <input type="hidden" id="title_id" class="title_id" value="${data.title_id}"name="title_id">
                                                    <input type="hidden" id="old_pic" class="old_pic" value="${data.pic}" name="old_pic">
                                                    @csrf
                                                    <input type="hidden" name="slug" value="${data.slug}">
                                                    @csrf
                                                    <div class="card p-2">
                                                        <div class="row">
                                                            <div class="col-lg-6">
                                                                <input type="text" name="list" class="form-control" value="${data.list}" required>
                                                            </div>
                                                            <div class="col-lg-1">
                                                                <button class="btn btn-primary mt-3">Update</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                        <!-- The Modal of Technical List image -->
                                        <div class="modal" id="techimg${data.id}">
                                            <!-- Modal content -->
                                            <div class="modal-content">
                                                <div class="row">
                                                    <div class="col-lg-6">
                                                        <h4>Update Tchnical List Image</h4>
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <span class="close" data-techimgmodal-id="${data.id}">&times;</span>
                                                    </div>
                                                </div>
                                                <form data-id="${data.id}" class="edittechlistimgForm" method="post" data-id="cid" enctype="multipart/form-data">
                                                    <input type="hidden" id="cid" class="cid" value="${data.id}" name="cid">
                                                    <input type="hidden" id="title_id" class="title_id" value="${data.title_id}"name="title_id">
                                                    <input type="hidden" id="old_pic" class="old_pic" value="${data.pic}" name="old_pic">
                                                    @csrf
                                                    <input type="hidden" name="slug" value="${data.slug}">
                                                    @csrf
                                                    <div class="card p-2">
                                                        <div class="row">
                                                            <div class="col-lg-6">
                                                                <input type="file" name="pic" class="form-control"required>
                                                                <img src="${imageUrl}" alt="#" width="100">
                                                            </div>
                                                            <div class="col-lg-1">
                                                                <button class="btn btn-primary mt-3">Update</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
								`);
								$('.technicalformdata').append(technicalformdata);
                            }
                        }
                        });             
                        document.getElementById('Addtechnical').style.display = 'none';
                    } else {
                        console.error(response.error);
                    }
                }
            });
        });
    });

    // add Benefit form
    $(document).ready(function () {
        $("#addBenefitForm").submit(function(e) {
            e.preventDefault();
            var formData = new FormData($('#addBenefitForm')[0]);

            $.ajax({
                type: 'POST',
                url: '{{ url("admin/webhosting/add-web-benefits-card") }}',
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                
                     if (response.success) {
                        Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                       $('.error').text('');
                        console.log(response);
                        let data = response.data;
                        console.log(data);
                        if (data && data.id > 0){
                            var imageUrl = '{{ asset("web/images/webhosting/") }}' + '/' + data.pic;
                            if ($('#type').val() === 'add') {
                                var rows = $(`
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12" data-aos="fade-right"
                                    data-aos-duration="3000" id="benefit-${data.id}"> 
                                    <div class="benefitbox shadow match-height-item mt-3">
                                        <a class="float-end delbenefitbutton" data-id="${data.id}" data-slug="${data.slug}"><button
                                            class="btn btn-danger"><i class="fa fa-trash"></i></button></a>
                                        <div class="d-flex align-items-center">
                                            <div id="benefitimg-${data.id}"><img id="benefitimage-${data.id}" src="${imageUrl}" alt="web moigration">
                                                <button class="btn modal-trigger" data-target="benefitsimg${data.id}"><i
                                                    class="ti ti-pencil edit_icon"></i></button>
                                            </div>
                                            <div><h6 class="benefitdesc-${data.id}"> ${data.desc ?? ''}
                                            </h6>
											   <button class="btn modal-trigger" data-target="benefitdesc${data.id}"><i
                                                        class="ti ti-pencil edit_icon"></i></button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                    `);

                                    $('.benefit_view').append(rows);
                                    var benefitformdata = $(` 
									    <!-- The Modal of Benefits image -->
                                        <div class="modal" id="benefitsimg${data.id}">
                                            <!-- Modal content -->
                                            <div class="modal-content">
                                                <div class="row">
                                                    <div class="col-lg-6">
                                                        <h4>Update Benefits Image</h4>
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <span class="close" data-benefitsimgmodal-id="${data.id}">&times;</span>
                                                    </div>
                                                </div>
                                                <form data-id="${data.id}" class="benefitimageForm"
                                                    method="post" data-id="cid"  enctype="multipart/form-data">
                                                    <input type="hidden" id="cid"
                                                        class="cid" value="${data.id}"
                                                        name="cid">
                                                    <input type="hidden" id="old_pic" class="old_pic" value="${data.pic}" name="old_pic">
                                                    <input type="hidden" name="slug"
                                                        value="${data.slug ?? ''}">
                                                    @csrf
                                                    <div class="card p-2">
                                                        <div class="row">
                                                            <div class="col-lg-6">
                                                                <input type="file" name="pic"
                                                                class="form-control">
                                                                <img src="${imageUrl}"
                                                                    alt="Proudct-pic" width="150"
                                                                    height="150">
                                                            </div>
                                                            <div class="col-lg-1">
                                                                <button  class="btn btn-primary mt-3">ADD</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                        <!-- The Modal of Benefits Desc -->
                                        <div class="modal" id="benefitdesc${data.id}">
                                            <!-- Modal content -->
                                            <div class="modal-content">
                                                <div class="row">
                                                    <div class="col-lg-6">
                                                        <h4>Update Benefits Description</h4>
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <span class="close" data-benefitdescmodal-id="${data.id}">&times;</span>
                                                    </div>
                                                </div>
                                                <form data-id="${data.id}" class="benefitdescForm"
                                                    method="post" data-id="cid">
                                                    <input type="hidden" id="cid"
                                                    class="cid" value="${data.id}"
                                                    name="cid">
                                                    <input type="hidden" id="old_pic" class="old_pic" value="${data.pic}" name="old_pic">
                                                    <input type="hidden" name="slug"
                                                        value="${data.slug ?? ''}">
                                                    @csrf
                                                    <div class="card p-2">
                                                        <div class="row">
                                                            <div class="col-lg-6">
                                                                <textarea name="desc" class="form-control">${data.desc ?? ''}</textarea>
                                                            </div>
                                                            <div class="col-lg-1">
                                                                <button
                                                                    class="btn btn-primary mt-3">ADD</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
								    `);
								$('.benefitformdata').append(benefitformdata);
                            }
                        }              
                        document.getElementById('AddBenefit').style.display = 'none';
                    } else {
                        console.error(response.error);
                    }
                }
            });
        });
    });

    // add Anytime form
    $(document).ready(function () {
        $("#addAnytimeForm").submit(function(e) {
            e.preventDefault();
            var formData = new FormData($('#addAnytimeForm')[0]);

            $.ajax({
                type: 'POST',
                url: '{{ url("admin/webhosting/add-web-anytime-card") }}',
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                
                     if (response.success) {
                        Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                       $('.error').text('');
                        console.log(response);
                        let data = response.data;
                        console.log(data);
                        if (data && data.id > 0){
                            var imageUrl = '{{ asset("web/images/webhosting/") }}' + '/' + data.pic;
                            if ($('#type').val() === 'add') {
                                var rows = $(`
                                    <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12 col-12 text-center mt-5"
                                        data-aos="fade-down" data-aos-duration="2000" id="anytime-${data.id}">
                                        <a class="float-end delanytimebutton" data-id="${data.id}" data-slug="${data.slug}">
                                        <button class="btn btn-danger"><i
                                                class="fa fa-trash"></i></button></a>
                                            <button class="btn modal-trigger" data-target="anytimeicon${data.id}"><i
                                                    class="ti ti-pencil edit_icon text-white"></i></button>
                                            <button class="btn modal-trigger" data-target="anytimetitle${data.id}"><i
                                                    class="ti ti-pencil edit_icon text-white"></i></button>
                                            <div class="support-col match-height-item">
                                                <a href="${data.link ?? ''}">
                                                    <span id="anytimeicon-${data.id}">${data.icon ?? ''}</span>
                                                        <h4><span class="text-capitalize" id="anytimetitle-${data.id}"> ${data.title ?? '' }</span>
                                                        </h4>
                                                </a>
                                            </div>
                                          
                                    </div>
                                `);
                                $('.anytime_view').append(rows);
                                var originalValue = data.icon;
                                var cleanedValue = originalValue.replace(/<i class="([^"]+)"><\/i>/,  data.icon);
                                var anytimeformdata = $(` 
                                <!-- The Modal of Anytime icon -->
                                <div class="modal" id="anytimeicon${data.id }">
                                    <!-- Modal content -->
                                    <div class="modal-content">
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <h4>Update Anytime Icon</h4>
                                            </div>
                                            <div class="col-lg-6">
                                                <span class="close" data-anytimeiconmodal-id="${data.id }">&times;</span>
                                            </div>
                                        </div>
                                        <form data-id="${data.id }" class="Editanytimeicon"
                                            method="post" data-id="cid"  enctype="multipart/form-data">
                                            <input type="hidden" id="cid"
                                                class="cid" value="${data.id }"
                                                name="cid">
                                            <input type="hidden" name="slug"
                                                value="${data.slug ?? '' }">
                                            @csrf
                                            <div class="card p-2">
                                                <div class="row">
                                                    <div class="col-lg-6">
                                                        <input type="text" name="icon"
                                                        class="form-control"
                                                        value='${cleanedValue }'>
                                                    </div>
                                                    <div class="col-lg-1">
                                                        <button  class="btn btn-primary mt-3">ADD</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                                <!-- The Modal of Anytime Title -->
                                <div class="modal" id="anytimetitle${data.id }">
                                    <!-- Modal content -->
                                    <div class="modal-content">
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <h4>Update Anytime Title</h4>
                                            </div>
                                            <div class="col-lg-6">
                                                <span class="close" data-anytimetitlemodal-id="${data.id }">&times;</span>
                                            </div>
                                        </div>
                                        <form data-id="${data.id }" class="Editanytimetitle"
                                            method="post" data-id="cid">
                                            <input type="hidden" id="cid"
                                            class="cid" value="${data.id }"
                                            name="cid">
                                            <input type="hidden" name="slug"
                                                value="${data.slug ?? '' }">
                                            @csrf
                                            <div class="card p-2">
                                                <div class="row">
                                                    <div class="col-lg-6">
                                                        <input type="text" name="title"
                                                        class="form-control"
                                                        value="${data.title ?? '' }"
                                                        required>
                                                    </div>
                                                    <div class="col-lg-1">
                                                        <button
                                                            class="btn btn-primary mt-3">ADD</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
								`);
								$('.anytimeformdata').append(anytimeformdata);
                            }
                        }              
                        document.getElementById('Addanytime').style.display = 'none';
                    } else {
                        console.error(response.error);
                    }
                }
            });
        });
    });

    // add FAQ form
    $(document).ready(function () {
        $("#addFaqForm").submit(function(e) {
            e.preventDefault();
            var formData = new FormData($('#addFaqForm')[0]);

            $.ajax({
                type: 'POST',
                url: '{{ url("admin/webhosting/add-web-faq") }}',
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                
                     if (response.success) {
                        Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                       $('.error').text('');
                        console.log(response);
                        let data = response.data;
                        console.log(data);
                        if (data && data.id > 0){
                            var imageUrl = '{{ asset("web/images/webhosting/") }}' + '/' + data.pic;
                            if ($('#type').val() === 'add') {
                                var rows = $(`
                                <li id="faq-${data.id}" class>
                                    <button class="btn modal-trigger" data-target="faqquestion${data.id}"><i
                                                class="ti ti-pencil edit_icon"></i></button>
                                    <div class="toggle-acc" id="faqquestion-${data.id}"> ${data.question } <i class="fa fa-angle-down float-end"></i>
                                    </div>
                                    <div class="answer fraqAnswer-${data.id}">
                                        <p id="faqanswer-${data.id}">${data.answer}
                                        </p>
                                        <button class="btn modal-trigger" data-target="faqanswer${data.id}"><i
                                                    class="ti ti-pencil edit_icon"></i></button>

                                    </div>
                                    <a class="delfaqbutton" data-id="${data.id}"><button class="btn btn-danger"><i class="fa fa-trash"></i></button></a>
                                </li>
                                    `);

                                    $('.faq_view').append(rows);
                                var faqformdata = $(` 
                                    <!-- The Modal of Faq Question -->
                                    <div class="modal" id="faqquestion${data.id }">
                                        <!-- Modal content -->
                                        <div class="modal-content">
                                            <div class="row">
                                                <div class="col-lg-6">
                                                    <h4>Update Faq Question</h4>
                                                </div>
                                                <div class="col-lg-6">
                                                    <span class="close" data-faqquestionmodal-id="${data.id }">&times;</span>
                                                </div>
                                            </div>
                                            <div class="question_form">
                                                <form data-id="${data.id }" class="faqquestionForm" method="post" enctype="multipart/form-data" id="post-form" data-id="cid">
                                                    @csrf
                                                    <input type="hidden" id="faq-id" class="faq-id" value="${data.id }" name="faq_id">    
                                                    <input type="hidden" name="slug"
                                                    value="${data.slug ?? '' }">       
                                                    <div class="card-body banner_card">
                                                        <div class="row">
                                                            <div class="col-lg-6 mb-4">
                                                                <select name="slug" id="select_page" class="form-control" required>
                                                                    @if($subemnu)
                                                                        @foreach($subemnu->data as $list)
                                                                            <option data-slug="{{ $list->slug }}" value="{{ $list->slug ?? '' }}" @if($list->slug == $faq->slug) {{'selected'}} @endif >{{ $list->submenu ?? '' }}</option>
                                                                        @endforeach
                                                                    @else
                                                                        <option value="">No Submenu Found</option>
                                                                    @endif
                                                                </select>
                                                            </div>
                                                            <div class="col-lg-6 mb-4">
                                                                <input type="text" class="form-control question" name="question" value="${data.question ?? '' }" placeholder="Question Here" required>
                                                            </div>
                                                            <div class="col-lg-6 mb-4">
                                                                <button type="submit" class="btn btn-primary mt-3 mx-3 questionsubmit" id="questionsubmit">SUBMIT</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- The Modal of Faq Answer -->
                                    <div class="modal" id="faqanswer${data.id }">
                                        <!-- Modal content -->
                                        <div class="modal-content">
                                            <div class="row">
                                                <div class="col-lg-6">
                                                    <h4>Update Faq Answer</h4>
                                                </div>
                                                <div class="col-lg-6">
                                                    <span class="close" data-faqanswermodal-id="${data.id }">&times;</span>
                                                </div>
                                            </div>
                                            <form data-id="${data.id }" class="faqanswerForm" method="post" enctype="multipart/form-data" id="post-form" data-id="cid">
                                                <input type="hidden" id="faq-id" class="faq-id" value="${data.id }" name="faq_id">    
                                                <input type="hidden" name="slug"
                                                value="${data.slug ?? '' }">                        
                                                @csrf
                                                <div class="card-body banner_card">
                                                    <div class="row">
                                                        <div class="col-lg-6 mb-4">
                                                            <select name="slug" id="select_page" class="form-control" required>
                                                                @if($subemnu)
                                                                    @foreach($subemnu->data as $list)
                                                                        <option value="{{ $list->slug ?? '' }}" @if($list->slug == $faq->slug) {{'selected'}} @endif >{{ $list->submenu ?? '' }}</option>
                                                                    @endforeach
                                                                @else
                                                                    <option value="">No Submenu Found</option>
                                                                @endif
                                                            </select>
                                                        </div>
                                                        <div class="col-lg-6 mb-4">
                                                            <textarea name="answer" placeholder="Answer" class="form-control editor">${data.answer ?? '' }</textarea>
                                                        </div>
                                                        <div class="col-lg-6 mb-4">
                                                            <button type="submit" class="btn btn-primary mt-3 mx-3" id="submit-btn">SUBMIT</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
								`);
								$('.faqformdata').append(faqformdata);
                            }
                        }              
                        document.getElementById('Addfaq').style.display = 'none';
                    } else {
                        console.error(response.error);
                    }
                }
            });
        });
    });

    // delete all data
    $(document).ready(function () {
        // delete slider
        $('body').on('click', '.delsliderbutton', function(){
        // $(".delsliderbutton").click(function() {
            var url = "{{ route('delete_slider', [':id', ':slug']) }}";
            var del_id = $(this).data("id");
            var slug = $(this).data("slug");
            url = url.replace(':id', del_id);
            url = url.replace(':slug', slug);
                $.ajax({
                    type : "POST",
                    url : url, //URL to the delete php script
                    data : {
                            "_token": "{{ csrf_token() }}",
                            id: del_id,
                            slug:slug,
                        },
                   success : function(response) { 
                     Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                        var currentSlideIndex = $('.slider').slick('slickCurrentSlide');
                        $('.slider').slick('slickRemove', currentSlideIndex);
                        $('#selectslidertitle option[value="' + del_id + '"]').remove();
                    }
                });
                $(this).parents(".record").animate("fast").animate({
                    opacity : "hide"
                }, "slow");
            return false;
        });
        $('body').on('click', '.delsliderlistbutton', function(){
            var url = "{{ route('delete-slider-list', ':id') }}";
            var del_id = $(this).data("id");
            console.log(del_id);
            url = url.replace(':id', del_id);
                $.ajax({
                    type : "POST",
                    url : url, //URL to the delete php script
                    data : {
                            "_token": "{{ csrf_token() }}",
                            id: del_id,
                        },
                   success : function(response) { 
                     Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                        $(`.sliderlistli-${del_id}`).remove();
                    }
                });
                $(this).parents(".record").animate("fast").animate({
                    opacity : "hide"
                }, "slow");
            return false;
        });

        // delete about
        $('body').on('click', '.delaboutbutton', function(){
            var url = "{{ route('delete-feature', [':id', ':slug']) }}";
            var del_id = $(this).data("id");
            var slug = $(this).data("slug");
            url = url.replace(':id', del_id);
            url = url.replace(':slug', slug);
                $.ajax({
                    type : "POST",
                    url : url, //URL to the delete php script
                    data : {
                            "_token": "{{ csrf_token() }}",
                            id: del_id,
                            slug:slug,
                        },
                   success : function(response) { 
                     Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                        $('.about_view').find(`#about-${del_id}`).remove();
                    }
                });
                $(this).parents(".record").animate("fast").animate({
                    opacity : "hide"
                }, "slow");
            return false;
        });

        // delete assurance
        $('body').on('click', '.delassurancebutton', function(){
            var url = "{{ route('delete-assurance', [':id', ':slug']) }}";
            var del_id = $(this).data("id");
            var slug = $(this).data("slug");
            url = url.replace(':id', del_id);
            url = url.replace(':slug', slug);
                $.ajax({
                    type : "POST",
                    url : url, //URL to the delete php script
                    data : {
                            "_token": "{{ csrf_token() }}",
                            id: del_id,
                            slug:slug,
                        },
                   success : function(response) { 
                     Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                        $('.assurance_view').find(`#assurance-${del_id}`).remove();
                        $('#selectassurancetitle option[value="' + del_id + '"]').remove();
                    }
                });
                $(this).parents(".record").animate("fast").animate({
                    opacity : "hide"
                }, "slow");
            return false;
        });
        $('body').on('click', '.delassurancelistbutton', function(){
            var url = "{{ route('delete-assurance-list', ':id') }}";
            var del_id = $(this).data("id");
            url = url.replace(':id', del_id);
                $.ajax({
                    type : "POST",
                    url : url, //URL to the delete php script
                    data : {
                            "_token": "{{ csrf_token() }}",
                            id: del_id,
                        },
                   success : function(response) { 
                     Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
						  $(`.assurancelistli-${del_id}`).remove();
						
                    }
                });
                $(this).parents(".record").animate("fast").animate({
                    opacity : "hide"
                }, "slow");
            return false;
        });

        // delete migration
        $('body').on('click', '.delmigbutton', function(){
            var url = "{{ route('delete-migration', [':id', ':slug']) }}";
            var del_id = $(this).data("id");
            var slug = $(this).data("slug");
            url = url.replace(':id', del_id);
            url = url.replace(':slug', slug);
                $.ajax({
                    type : "POST",
                    url : url, //URL to the delete php script
                    data : {
                            "_token": "{{ csrf_token() }}",
                            id: del_id,
                            slug:slug,
                        },
                   success : function(response) { 
                     Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                        $('.migration_view').find(`#migration-${del_id}`).remove();
                    }
                });
                $(this).parents(".record").animate("fast").animate({
                    opacity : "hide"
                }, "slow");
            return false;
        });

        // delete Why choose vnet
        $('body').on('click', '.delsupportbutton', function(){
            var url = "{{ route('delete-feature', [':id', ':slug']) }}";
            var del_id = $(this).data("id");
            var slug = $(this).data("slug");
            url = url.replace(':id', del_id);
            url = url.replace(':slug', slug);
                $.ajax({
                    type : "POST",
                    url : url, //URL to the delete php script
                    data : {
                            "_token": "{{ csrf_token() }}",
                            id: del_id,
                            slug:slug,
                        },
                   success : function(response) { 
                     Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                        $('.support_view').find(`#support-${del_id}`).remove();
                    }
                });
                $(this).parents(".record").animate("fast").animate({
                    opacity : "hide"
                }, "slow");
            return false;
        });

        // delete Feature
        $('body').on('click', '.delfeaturetbutton', function(){
            var url = "{{ route('delete-feature', [':id', ':slug']) }}";
            var del_id = $(this).data("id");
            var slug = $(this).data("slug");
            url = url.replace(':id', del_id);
            url = url.replace(':slug', slug);
                $.ajax({
                    type : "POST",
                    url : url, //URL to the delete php script
                    data : {
                            "_token": "{{ csrf_token() }}",
                            id: del_id,
                            slug:slug,
                        },
                   success : function(response) { 
                     Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                        $('.feature_view').find(`#feature-${del_id}`).remove();
                    }
                });
                $(this).parents(".record").animate("fast").animate({
                    opacity : "hide"
                }, "slow");
            return false;
        });

        // delete Server
        $('body').on('click', '.delservertbutton', function(){
            var url = "{{ route('delete-feature', [':id', ':slug']) }}";
            var del_id = $(this).data("id");
            var slug = $(this).data("slug");
            url = url.replace(':id', del_id);
            url = url.replace(':slug', slug);
                $.ajax({
                    type : "POST",
                    url : url, //URL to the delete php script
                    data : {
                            "_token": "{{ csrf_token() }}",
                            id: del_id,
                            slug:slug,
                        },
                   success : function(response) { 
                     Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                        $('.server_view').find(`#server-${del_id}`).remove();
                    }
                });
                $(this).parents(".record").animate("fast").animate({
                    opacity : "hide"
                }, "slow");
            return false;
        });

        // delete trechnical
        $('body').on('click', '.deltechnicalbutton', function(){
            var url = "{{ route('delete-technical', [':id', ':slug']) }}";
            var del_id = $(this).data("id");
            var slug = $(this).data("slug");
            url = url.replace(':id', del_id);
            url = url.replace(':slug', slug);
                $.ajax({
                    type : "POST",
                    url : url, //URL to the delete php script
                    data : {
                            "_token": "{{ csrf_token() }}",
                            id: del_id,
                            slug:slug,
                        },
                   success : function(response) { 
                     Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                        $('.technical_view').find(`#technical-${del_id}`).remove();
                        $('#selecttechcard option[value="' + del_id + '"]').remove();
                    }
                });
                $(this).parents(".record").animate("fast").animate({
                    opacity : "hide"
                }, "slow");
            return false;
        });
        $('body').on('click', '.deltechnicallistbutton', function(){
            var url = "{{ route('delete-tech-list', [':id', ':slug']) }}";
            var del_id = $(this).data("id");
            var slug = $(this).data("slug");
            url = url.replace(':id', del_id);
            url = url.replace(':slug', slug);
                $.ajax({
                    type : "POST",
                    url : url, //URL to the delete php script
                    data : {
                            "_token": "{{ csrf_token() }}",
                            id: del_id,
                            slug:slug,
                        },
                   success : function(response) { 
                     Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                        $(`#technicallist-${del_id}`).remove();
                    }
                });
                $(this).parents(".record").animate("fast").animate({
                    opacity : "hide"
                }, "slow");
            return false;
        });

        // delete benefit
        $('body').on('click', '.delbenefitbutton', function(){
            var url = "{{ route('delete-image-feature', [':id', ':slug']) }}";
            var del_id = $(this).data("id");
            var slug = $(this).data("slug");
            url = url.replace(':id', del_id);
            url = url.replace(':slug', slug);
                $.ajax({
                    type : "POST",
                    url : url, //URL to the delete php script
                    data : {
                            "_token": "{{ csrf_token() }}",
                            id: del_id,
                            slug:slug,
                        },
                   success : function(response) { 
                     Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                        $('.benefit_view').find(`#benefit-${del_id}`).remove();
                    }
                });
                $(this).parents(".record").animate("fast").animate({
                    opacity : "hide"
                }, "slow");
            return false;
        });

        // delete support
        $('body').on('click', '.delanytimebutton', function(){
            var url = "{{ route('delete-feature', [':id', ':slug']) }}";
            var del_id = $(this).data("id");
            var slug = $(this).data("slug");
            url = url.replace(':id', del_id);
            url = url.replace(':slug', slug);
                $.ajax({
                    type : "POST",
                    url : url, //URL to the delete php script
                    data : {
                            "_token": "{{ csrf_token() }}",
                            id: del_id,
                            slug:slug,
                        },
                   success : function(response) { 
                     Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                        $('.anytime_view').find(`#anytime-${del_id}`).remove();
                    }
                });
                $(this).parents(".record").animate("fast").animate({
                    opacity : "hide"
                }, "slow");
            return false;
        });
        
        // delete Faq
        $('body').on('click', '.delfaqbutton', function(){
            var url = "{{ route('delete-faq', [':id', ':slug']) }}";
            var del_id = $(this).data("id");
            var slug = $(this).data("slug");
            url = url.replace(':id', del_id);
            url = url.replace(':slug', slug);
                $.ajax({
                    type : "POST",
                    url : url, //URL to the delete php script
                    data : {
                            "_token": "{{ csrf_token() }}",
                            id: del_id,
                            slug:slug,
                        },
                   success : function(response) { 
                     Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                        $('.faq_view').find(`#faq-${del_id}`).remove();
                    }
                });
                $(this).parents(".record").animate("fast").animate({
                    opacity : "hide"
                }, "slow");
            return false;
        });
    });

    // Edit slider Form
    $(document).ready(function () {
        
        // Submit form using AJAX
        $('body').on('submit', '#editslidertitleForm', function(e){
            // $(document).on('submit', '#editslidertitleForm', function (e) {
            e.preventDefault();
            var formData = new FormData($(this)[0]);
            var dataId = $(this).data('id');
            $.ajax({
                type: 'POST',
                url: '{{ url("admin/webhosting/add-slider-title") }}',
                data: formData,
                contentType: false,
                processData: false,
                success: function (data) {
                    if (data.success) {
                        Swal.fire({
                            title: "",
                            text: data.message,
                            icon: "success"
                        });

                        // Update the title in the modal
                        $('#slidertitle-' + dataId).text(data.data.title);
                        var optionToUpdate = $('#selectslidertitle option[value="' + data.data.id + '"]');
                        if (optionToUpdate.length > 0) {
                            optionToUpdate.text(data.data.title);
                        } else {
                            // If the option doesn't exist, append a new one
                            $('#selectslidertitle').append(`
                                <option value="${data.data.id}">
                                    ${data.data.title}
                                </option>
                            `);
                        }
                        // Close the modal
                        $('#myModal' + dataId).css('display', 'none');
                    } else {
                        Swal.fire({
                            title: "Error",
                            text: data.message,
                            icon: "error"
                        });
                    }
                },
                error: function (xhr, textStatus, errorThrown) {
                    console.error("Error:", errorThrown);
                }
            });
        });
        // Slider subtitle
        $('body').on('submit', '#editslidersubtitleForm', function(e){
            e.preventDefault();
            var formData = new FormData($(this)[0]);
            var dataId = $(this).data('id');
            $.ajax({
                type: 'POST',
                url: '{{ url("admin/webhosting/add-slider-subtitle") }}',
                data: formData,
                contentType: false,
                processData: false,
                success: function (data) {
                    if (data.success) {
                        Swal.fire({
                            title: "",
                            text: data.message,
                            icon: "success"
                        });

                        // Update the title in the modal
                        $('#slidersubtitle-' + dataId).text(data.data.subtitle);

                        // Close the modal
                        $('#mysubtitle' + dataId).css('display', 'none');
                    } else {
                        Swal.fire({
                            title: "Error",
                            text: data.message,
                            icon: "error"
                        });
                    }
                },
                error: function (xhr, textStatus, errorThrown) {
                    console.error("Error:", errorThrown);
                }
            });
        });
        // Slider link
        $('body').on('submit', '#editsliderlinkForm', function(e){
            e.preventDefault();
            var formData = new FormData($(this)[0]);
            var dataId = $(this).data('id');
            $('.modal-backdrop').remove();
            $.ajax({
                type: 'POST',
                url: '{{ url("admin/webhosting/add-slider-link") }}',
                data: formData,
                contentType: false,
                processData: false,
                success: function (data) {
                    if (data.success) {
                        Swal.fire({
                            title: "",
                            text: data.message,
                            icon: "success"
                        });

                        // Update the title in the modal
                        // $('#sliderlink-' + dataId).text(data.data.link);

                        // Close the modal
                        $('#sliderbtnlink' + dataId).css('display', 'none');
                    } else {
                        Swal.fire({
                            title: "Error",
                            text: data.message,
                            icon: "error"
                        });
                    }
                },
                error: function (xhr, textStatus, errorThrown) {
                    console.error("Error:", errorThrown);
                }
            });
        });
        // Slider img
        $('body').on('submit', '#editsliderimgForm', function(e){
            e.preventDefault();
            var formData = new FormData($(this)[0]);
            var dataId = $(this).data('id');
            $('.modal-backdrop').remove();
            $.ajax({
                type: 'POST',
                url: '{{ url("admin/webhosting/add-slider-img") }}',
                data: formData,
                contentType: false,
                processData: false,
                success: function (data) {
                    if (data.success) {
                        Swal.fire({
                            title: "",
                            text: data.message,
                            icon: "success"
                        });

                        // Update the title in the modal
                        var imageUrl = '{{ asset("web/images/slider/") }}' + '/' + data.data.pic;
                        $('#sliderimg-' + dataId).attr('src', imageUrl);

                        // Close the modal
                        $('#sliderimage' + dataId).css('display', 'none');
                    } else {
                        Swal.fire({
                            title: "Error",
                            text: data.message,
                            icon: "error"
                        });
                    }
                },
                error: function (xhr, textStatus, errorThrown) {
                    console.error("Error:", errorThrown);
                }
            });
        });
        // Submit List form using AJAX
        $('body').on('submit', '#EditSliderListForm', function(e) {
            e.preventDefault();
            var formData = new FormData($(this)[0]);
            var dataId = $(this).data('id');

            $.ajax({
                type: 'POST',
                url: '{{ url("admin/webhosting/add-web-slider-list") }}',
                data: formData,
                contentType: false,
                processData: false,
                success: function(data) {
                    if (data.success) {
                        Swal.fire({
                            title: "",
                            text: data.message,
                            icon: "success"
                        });

                        // Update the title in the modal
                        $('.sliderlist-' + dataId).html('<i class="fa fa-check"></i> ' + data.data.list);
                        // var listItem = $('#sliderlist-' + dataId);
                        // listItem.html('<i class="fa fa-check"></i> ' + data.data.list);
                        // Close the modal
                        $('#mysliderlist' + dataId).css('display', 'none');
                    } else {
                        Swal.fire({
                            title: "Error",
                            text: data.message,
                            icon: "error"
                        });
                    }
                },
                error: function(xhr, textStatus, errorThrown) {
                    console.error("Error:", errorThrown);
                }
            });
        });
    });


    // Edit About Form
    $(document).ready(function () {
        $('body').on('submit', '.editaboutimgForm', function(e) {
            e.preventDefault();
            var formData = new FormData($(this)[0]);

            $.ajax({
                type: 'POST',
                url: '{{ url("admin/webhosting/edit-about-image") }}',
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                
                     if (response.success) {
                        Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                       $('.error').text('');
                        console.log(response);
                        let data = response.data;
                        console.log(data);
                        if (data && data.id > 0){
                             $('#aboutimage-' + data.id).attr('src', '{{ asset("web/images/webhosting/") }}' + '/' + data.pic);
                        }              
                        document.getElementById('aboutimage' + data.id).style.display = 'none';
                    } else {
                        console.error(response.error);
                    }
                }
            });
        });
        $('body').on('submit', '.editabouttitleForm', function(e) {
            e.preventDefault();
            var formData = new FormData($(this)[0]);

            $.ajax({
                type: 'POST',
                url: '{{ url("admin/webhosting/edit-about-title") }}',
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                
                     if (response.success) {
                        Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                       $('.error').text('');
                        console.log(response);
                        let data = response.data;
                        console.log(data);
                        var concatenatedText = (data.title || '') + '<span id="aboutorangetitle-' + data.id + '"> ' + (data.orange_title || '') + '</span>';
                        $('#abouttitle-' + data.id).html(concatenatedText);     
                        document.getElementById('aboutnormaltext' + data.id).style.display = 'none';
                    } else {
                        console.error(response.error);
                    }
                }
            });
        });
        $('body').on('submit', '.editaboutorangetitleForm', function(e) {
            e.preventDefault();
            var formData = new FormData($(this)[0]);

            $.ajax({
                type: 'POST',
                url: '{{ url("admin/webhosting/edit-about-orangetitle") }}',
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                
                     if (response.success) {
                        Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                       $('.error').text('');
                        console.log(response);
                        let data = response.data;
                        console.log(data);
                        var concatenatedText = (data.title || '') + '<span id="aboutorangetitle-' + data.id + '"> ' + (data.orange_title || '') + '</span>';
                        $('#abouttitle-' + data.id).html(concatenatedText);     
                        document.getElementById('aboutorangetext' + data.id).style.display = 'none';
                    } else {
                        console.error(response.error);
                    }
                }
            });
        });
        $('body').on('submit', '.editaboutdescForm', function(e) {
            e.preventDefault();
            var formData = new FormData($(this)[0]);

            $.ajax({
                type: 'POST',
                url: '{{ url("admin/webhosting/edit-about-desc") }}',
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                    
                     if (response.success) {
                        Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                       $('.error').text('');
                        console.log(response);
                        let data = response.data;
                        console.log(data);
                        $('.about_view').find('p').empty();
                        $('#aboutdesc-' + data.id).html(data.desc ?? '');
                        document.getElementById('aboutp' + data.id).style.display = 'none';
                    } else {
                        console.error(response.error);
                    }
                }
            });
        });
    });

    // Edit Plan pricing Form
    $(document).ready(function () {
        $("#plantitleForm").submit(function(e) {
            e.preventDefault();
            var formData = new FormData($('#plantitleForm')[0]);

            $.ajax({
                type: 'POST',
                url: '{{ url("admin/webhosting/update-price-title") }}',
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                
                     if (response.success) {
                        Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                       $('.error').text('');
                        console.log(response);
                        let data = response.data;
                        console.log(data);
                        var concatenatedText = (data.price_title || '') + '<span> ' + (data.price_orange_title || '') + '</span>';
                        $('#plantitle-' + data.id).html(concatenatedText);     
                        document.getElementById('plannormaltext'+ data.id).style.display = 'none';
                    } else {
                        console.error(response.error);
                    }
                }
            });
        });
        $("#plansubtitleForm").submit(function(e) {
            e.preventDefault();
            var formData = new FormData($('#plansubtitleForm')[0]);

            $.ajax({
                type: 'POST',
                url: '{{ url("admin/webhosting/update-price-subtitle") }}',
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                
                     if (response.success) {
                        Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                       $('.error').text('');
                        console.log(response);
                        let data = response.data;
                        console.log(data);
                        var concatenatedText = (data.price_title || '') + '<span> ' + (data.price_orange_title || '') + '</span>';
                        $('#plantitle-' + data.id).html(concatenatedText);     
                        document.getElementById('planorangetext'+ data.id).style.display = 'none';
                    } else {
                        console.error(response.error);
                    }
                }
            });
        });
        $('body').on('submit', '.plandescForm', function(e) {
            e.preventDefault();
            var formData = new FormData($(this)[0]);

            $.ajax({
                type: 'POST',
                url: '{{ url("admin/webhosting/update-price-desc") }}',
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                
                     if (response.success) {
                        Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                       $('.error').text('');
                        console.log(response);
                        let data = response.data;
                        console.log(data);
                        $('.webtext').find('p').empty();
                        $('#plandesc-'+ data.id).html(data.price_desc || '');   
                        document.getElementById('plandesc'+ data.id).style.display = 'none';
                    } else {
                        console.error(response.error);
                    }
                }
            });
        });
    });

    // Edit Assurance Form
    $(document).ready(function () {
        $('body').on('submit', '#assurancestitleForm', function(e) {
            e.preventDefault();
            var formData = new FormData($('#assurancestitleForm')[0]);

            $.ajax({
                type: 'POST',
                url: '{{ url("admin/webhosting/update-assurance-title") }}',
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                
                     if (response.success) {
                        Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                       $('.error').text('');
                        console.log(response);
                        let data = response.data;
                        console.log(data);
                        var concatenatedText = (data.assurance_title || '') + '<span> ' + (data.assurance_orange_title || '') + '</span>';
                        $('#assurancestitle-' + data.id).html(concatenatedText);     
                        document.getElementById('assurancenormaltext'+ data.id).style.display = 'none';
                    } else {
                        console.error(response.error);
                    }
                }
            });
        });
        $('body').on('submit', '#assurancesubtitleForm', function(e) {
            e.preventDefault();
            var formData = new FormData($('#assurancesubtitleForm')[0]);

            $.ajax({
                type: 'POST',
                url: '{{ url("admin/webhosting/update-assurance-subtitle") }}',
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                
                     if (response.success) {
                        Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                       $('.error').text('');
                        console.log(response);
                        let data = response.data;
                        console.log(data);
                        var concatenatedText = (data.assurance_title || '') + '<span> ' + (data.assurance_orange_title || '') + '</span>';
                        $('#assurancestitle-' + data.id).html(concatenatedText);     
                        document.getElementById('assuranceorangetext'+ data.id).style.display = 'none';
                    } else {
                        console.error(response.error);
                    }
                }
            });
        });
        $('body').on('submit', '#assurancedescForm', function(e) {
            e.preventDefault();
            var formData = new FormData($('#assurancedescForm')[0]);

            $.ajax({
                type: 'POST',
                url: '{{ url("admin/webhosting/update-assurance-desc") }}',
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                
                     if (response.success) {
                        Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                       $('.error').text('');
                        console.log(response);
                        let data = response.data;
                        console.log(data);
                        $('.assurdesc').find('p').empty();
                        $('#assurancedesc-'+ data.id).html(data.assurance_desc || '');   
                        document.getElementById('assurancedesc'+ data.id).style.display = 'none';
                    } else {
                        console.error(response.error);
                    }
                }
            });
        });
        $('body').on('submit', '.assuranceiconForm', function(e) {
            e.preventDefault();
            var formData = new FormData($(this)[0]);

            $.ajax({
                type: 'POST',
                url: '{{ url("admin/webhosting/add-assurance-card-icon") }}',
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                
                    if (response.success) {
                        $('.error').text('');
                        console.log(response);
                        let data = response.data;
                        Swal.fire({
                            title: "",
                            text: data.message,
                            icon: "success"
                        });
                        console.log(data);
                        $('#assuranceicon-' + data.id).html(data.icon || '');
                        document.getElementById('assuranceicon' + data.id).style.display = 'none';
                    } else {
                        console.error(response.error);
                    }
                }
            });
        });
        $('body').on('submit', '.assurancetitleForm', function(e) {
			e.preventDefault();
			var formData = new FormData($(this)[0]);

			$.ajax({
				type: 'POST',
				url: '{{ url("admin/webhosting/add-assurance-card-title") }}',
				data: formData,
				contentType: false,
				processData: false,
				success: function(response) {
					if (response.success) {
						var data = response.data; // Initialize 'data' here
                        Swal.fire({
                            title: "",
                            text: data.message,
                            icon: "success"
                        });
						var optionToUpdate = $('#selectassurancetitle option[value="' + data.id + '"]');
						if (optionToUpdate.length > 0) {
							optionToUpdate.text(data.title);
						} else {
							// If the option doesn't exist, append a new one
							$('#selectassurancetitle').append(`
								<option value="${data.id}">
									${data.title}
								</option>
							`);
						}
						$('.error').text('');
						console.log(response);
						console.log(data);
						$('#assurancetitle-' + data.id).text(data.title || '');
						document.getElementById('assurancetitle' + data.id).style.display = 'none';
					} else {
						console.error(response.error);
					}
				}
			});
		});
        $('body').on('submit', '#assurancelistForm', function(e) {
            e.preventDefault();
            var formData = new FormData($('#assurancetitleForm')[0]);

            $.ajax({
                type: 'POST',
                url: '{{ url("admin/webhosting/add-assurance-card-title") }}',
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                
                    if (response.success) {
                        var optionToUpdate = $('#selectassurancetitle option[value="' + data.data.id + '"]');
                        if (optionToUpdate.length > 0) {
                            optionToUpdate.text(data.data.title);
                        } else {
                            // If the option doesn't exist, append a new one
                            $('#selectassurancetitle').append(`
                                <option value="${data.data.id}">
                                    ${data.data.title}
                                </option>
                            `);
                        }
                        $('.error').text('');
                        console.log(response);
                        let data = response.data;
                        Swal.fire({
                            title: "",
                            text: data.message,
                            icon: "success"
                        });
                        console.log(data);
                        $('#assurancetitle-' + data.id).text(data.title || '');
                        document.getElementById('assurancetitle' + data.id).style.display = 'none';
                    } else {
                        console.error(response.error);
                    }
                }
            });
        });
        // Submit List form using AJAX
        $('body').on('submit', '#EditAssuranceListForm', function(e) {
            e.preventDefault();
            var formData = new FormData($(this)[0]);
            var dataId = $(this).data('id');

            $.ajax({
                type: 'POST',
                url: '{{ url("admin/webhosting/add-web-assurance-list") }}',
                data: formData,
                contentType: false,
                processData: false,
                success: function(data) {
                    if (data.success) {
                        Swal.fire({
                            title: "",
                            text: data.message,
                            icon: "success"
                        });

                        // Update the title in the modal
                        $('#assurancelist-' + dataId).html('<i class="fa fa-dot-circle-o circle_icon"></i>' + data.data.list);
                        // var listItem = $('#sliderlist-' + dataId);
                        // listItem.html('<i class="fa fa-check"></i> ' + data.data.list);
                        // Close the modal
                        $('#assurancelist' + dataId).css('display', 'none');
                    } else {
                        Swal.fire({
                            title: "Error",
                            text: data.message,
                            icon: "error"
                        });
                    }
                },
                error: function(xhr, textStatus, errorThrown) {
                    console.error("Error:", errorThrown);
                }
            });
        });
    });

    // Edit Migration Form
    $(document).ready(function () {
        $('body').on('submit', '.migtitleForm', function(e) {
            e.preventDefault();
            var formData = new FormData($(this)[0]);

            $.ajax({
                type: 'POST',
                url: '{{ url("admin/webhosting/edit-mig-title") }}',
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                
                     if (response.success) {
                        Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                       $('.error').text('');
                        console.log(response);
                        let data = response.data;
                        console.log(data);
                        var concatenatedText = (data.title || '') + '<span> ' + (data.orange_title || '') + '</span>';
                        $('#migtitle-' + data.id).html(concatenatedText);     
                        document.getElementById('mignormaltext'+ data.id).style.display = 'none';
                    } else {
                        console.error(response.error);
                    }
                }
            });
        });
		$('body').on('submit', '.migsubtitleForm', function(e) {
            e.preventDefault();
            var formData = new FormData($(this)[0]);

            $.ajax({
                type: 'POST',
                url: '{{ url("admin/webhosting/edit-mig-orangetitle") }}',
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                
                     if (response.success) {
                        Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                       $('.error').text('');
                        console.log(response);
                        let data = response.data;
                        console.log(data);
                        var concatenatedText = (data.title || '') + '<span> ' + (data.orange_title || '') + '</span>';
                        $('#migtitle-' + data.id).html(concatenatedText);     
                        document.getElementById('migorangetext'+ data.id).style.display = 'none';
                    } else {
                        console.error(response.error);
                    }
                }
            });
        });
		$('body').on('submit', '.migdescForm', function(e) {
            e.preventDefault();
            var formData = new FormData($(this)[0]);

            $.ajax({
                type: 'POST',
                url: '{{ url("admin/webhosting/edit-mig-desc") }}',
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                
                     if (response.success) {
                        Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                       $('.error').text('');
                        console.log(response);
                        let data = response.data;
                        console.log(data);
                        $('.supoport-main').find('p').empty();
                        $('#migdesc-'+ data.id).html(data.desc || '');   
                        document.getElementById('migdesc'+ data.id).style.display = 'none';
                    } else {
                        console.error(response.error);
                    }
                }
            });
        });
		$('body').on('submit', '.migimageForm', function(e) {
            e.preventDefault();
            var formData = new FormData($(this)[0]);

            $.ajax({
                type: 'POST',
                url: '{{ url("admin/webhosting/edit-mig-image") }}',
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                
                     if (response.success) {
                        Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                       $('.error').text('');
                        console.log(response);
                        let data = response.data;
                        console.log(data);
                        if (data && data.id > 0){
                             $('#migimage-' + data.id).attr('src', '{{ asset("web/images/webhosting/") }}' + '/' + data.pic);
                        }              
                        document.getElementById('migimage'+ data.id).style.display = 'none';
                    } else {
                        console.error(response.error);
                    }
                }
            });
        });
		$('body').on('submit', '.miglinkForm', function(e) {
            e.preventDefault();
            var formData = new FormData($(this)[0]);

            $.ajax({
                type: 'POST',
                url: '{{ url("admin/webhosting/edit-mig-link") }}',
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                
                     if (response.success) {
                        Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                       $('.error').text('');
                        console.log(response);
                        let data = response.data;
                        console.log(data);
                        // $('#miglink-'+ data.id).text(data.link || '');   
                        document.getElementById('miglink'+ data.id).style.display = 'none';
                    } else {
                        console.error(response.error);
                    }
                }
            });
        });
    });

    // Edit Why choose vnet Form
    $(document).ready(function () {
		$('body').on('submit', '#whyvnettitleForm', function(e) {
            e.preventDefault();
            var formData = new FormData($('#whyvnettitleForm')[0]);

            $.ajax({
                type: 'POST',
                url: '{{ url("admin/webhosting/update-whyvnet-title") }}',
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                
                     if (response.success) {
                        Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                       $('.error').text('');
                        console.log(response);
                        let data = response.data;
                        console.log(data);
                        var concatenatedText = (data.why_vnet_title || '') + '<span> ' + (data.why_vnet_orange_title || '') + '</span>';
                        $('#whyvnettitle-' + data.id).html(concatenatedText);     
                        document.getElementById('whyvnetnormaltext'+ data.id).style.display = 'none';
                    } else {
                        console.error(response.error);
                    }
                }
            });
        });
		$('body').on('submit', '#whyvnetsubtitleForm', function(e) {
            e.preventDefault();
            var formData = new FormData($('#whyvnetsubtitleForm')[0]);

            $.ajax({
                type: 'POST',
                url: '{{ url("admin/webhosting/update-whyvnet-subtitle") }}',
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                
                     if (response.success) {
                        Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                       $('.error').text('');
                        console.log(response);
                        let data = response.data;
                        console.log(data);
                        var concatenatedText = (data.why_vnet_title || '') + '<span> ' + (data.why_vnet_orange_title || '') + '</span>';
                        $('#whyvnettitle-' + data.id).html(concatenatedText);     
                        document.getElementById('whyvnetorangetext'+ data.id).style.display = 'none';
                    } else {
                        console.error(response.error);
                    }
                }
            });
        });
		$('body').on('submit', '#whyvnetdescForm', function(e) {
            e.preventDefault();
            var formData = new FormData($('#whyvnetdescForm')[0]);

            $.ajax({
                type: 'POST',
                url: '{{ url("admin/webhosting/update-whyvnet-desc") }}',
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                
                     if (response.success) {
                        Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                       $('.error').text('');
                        console.log(response);
                        let data = response.data;
                        console.log(data);
                        $('.choosedesc').find('p').empty();
                        $('#whyvnetdesc-'+ data.id).html(data.why_vnet_desc || '');   
                        document.getElementById('whyvnetdesc'+ data.id).style.display = 'none';
                    } else {
                        console.error(response.error);
                    }
                }
            });
        });
		$('body').on('submit', '.supporticonForm', function(e) {
             e.preventDefault();
             var formData = new FormData($(this)[0]);

            $.ajax({
               type: 'POST',
                 url: '{{ url('admin/webhosting/add-web-support-card') }}',
                 data: formData,
                 contentType: false,
                 processData: false,
                 success: function(response) {
                
                     if (response.success) {
                         $('.error').text('');
                         console.log(response);
                         let data = response.data;
                         console.log(data);
                         if (data && data.id > 0){
							     $('#supporticon-' + data.id).html(data.icon || '');
                         }              
                         document.getElementById('supporticon'+ data.id).style.display = 'none';
                     } else {
                         console.error(response.error);
                     }
                 }
             });
         });
		$('body').on('submit', '.supporttitleForm', function(e) {
             e.preventDefault();
             var formData = new FormData($(this)[0]);

             $.ajax({
                 type: 'POST',
                 url: '{{ url('admin/webhosting/add-web-support-card') }}',
                 data: formData,
                 contentType: false,
                 processData: false,
                 success: function(response) {
                
                     if (response.success) {
                         $('.error').text('');
                         console.log(response);
                         let data = response.data;
                         console.log(data);
                         var supporttitleText = (data.title || '');
                         $('#supporttitle-' + data.id).html(supporttitleText);     
                         document.getElementById('supporttitle'+ data.id).style.display = 'none';
                     } else {
                         console.error(response.error);
                     }
                 }
             });
         });
		 $('body').on('submit', '.supportdescForm', function(e) {
             e.preventDefault();
             var formData = new FormData($(this)[0]);

             $.ajax({
                 type: 'POST',
                 url: '{{ url('admin/webhosting/add-web-support-card') }}',
                 data: formData,
                 contentType: false,
                 processData: false,
                 success: function(response) {
                
                     if (response.success) {
                         $('.error').text('');
                         console.log(response);
                         let data = response.data;
                         console.log(data);
                         var supportdescText = (data.desc || '');
                         $('.support_view').find('.supdesc-' + data.id).find('p').empty();
                         $('#supportdesc-' + data.id).html(supportdescText);     
                         document.getElementById('supportdesc'+ data.id).style.display = 'none';
                     } else {
                         console.error(response.error);
                     }
                 }
             });
         });
    });

    // Edit Feature Form
    $(document).ready(function () {
		$('body').on('submit', '#featuretitleForm', function(e) {
            e.preventDefault();
            var formData = new FormData($('#featuretitleForm')[0]);

            $.ajax({
                type: 'POST',
                url: '{{ url('admin/webhosting/update-feature-title') }}',
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                
                     if (response.success) {
                        Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                       $('.error').text('');
                        console.log(response);
                        let data = response.data;
                        console.log(data);
                        var concatenatedText = (data.feature_title || '') + '<span> ' + (data.feature_orange_title || '') + '</span>';
                        $('#featuretitle-' + data.id).html(concatenatedText);     
                        document.getElementById('featurenormaltext'+ data.id).style.display = 'none';
                    } else {
                        console.error(response.error);
                    }
                }
            });
        });
		$('body').on('submit', '#featuresubtitleForm', function(e) {
            e.preventDefault();
            var formData = new FormData($('#featuresubtitleForm')[0]);

            $.ajax({
                type: 'POST',
                url: '{{ url("admin/webhosting/update-feature-subtitle") }}',
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                
                     if (response.success) {
                        Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                       $('.error').text('');
                        console.log(response);
                        let data = response.data;
                        console.log(data);
                        var concatenatedText = (data.feature_title || '') + '<span> ' + (data.feature_orange_title || '') + '</span>';
                        $('#featuretitle-' + data.id).html(concatenatedText);     
                        document.getElementById('featureorangetext'+ data.id).style.display = 'none';
                    } else {
                        console.error(response.error);
                    }
                }
            });
        });
		$('body').on('submit', '#featuredescForm', function(e) {
            e.preventDefault();
            var formData = new FormData($('#featuredescForm')[0]);

            $.ajax({
                type: 'POST',
                url: '{{ url("admin/webhosting/update-feature-desc") }}',
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                
                     if (response.success) {
                        Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                       $('.error').text('');
                        console.log(response);
                        let data = response.data;
                        console.log(data);
                        $('.featdesc').find('p').empty();
                        $('#featuredesc-'+ data.id).html(data.feature_desc || '');   
                        document.getElementById('featuredesc'+ data.id).style.display = 'none';
                    } else {
                        console.error(response.error);
                    }
                }
            });
        });
		$('body').on('submit', '.featureiconForm', function(e) {
            e.preventDefault();
            var formData = new FormData($(this)[0]);

            $.ajax({
                type: 'POST',
                url: '{{ url("admin/webhosting/add-feature-card-icon") }}',
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                
                     if (response.success) {
                        Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                       $('.error').text('');
                        console.log(response);
                        let data = response.data;
                        console.log(data);
                        $('#featureicon-' + data.id).html(data.icon || '');            
                        document.getElementById('featureicon'+ data.id).style.display = 'none';
                    } else {
                        console.error(response.error);
                    }
                }
            });
        });
		$('body').on('submit', '.featuretitlesForm', function(e) {
             e.preventDefault();
             var formData = new FormData($(this)[0]);

             $.ajax({
                 type: 'POST',
                 url: '{{ url("admin/webhosting/add-feature-card-title") }}',
                 data: formData,
                 contentType: false,
                 processData: false,
                 success: function(response) {
                
                     if (response.success) {
                         $('.error').text('');
                         console.log(response);
                         let data = response.data;
                         console.log(data);
                         var featuretitleText = (data.title || '');
                         $('.featurestitle-' + data.id).text(featuretitleText);     
                         document.getElementById('featuretitle'+ data.id).style.display = 'none';
                     } else {
                         console.error(response.error);
                     }
                 }
             });
         });
		 $('body').on('submit', '.featuredescForm', function(e) {
             e.preventDefault();
             var formData = new FormData($(this)[0]);

             $.ajax({
                 type: 'POST',
                 url: '{{ url("admin/webhosting/add-feature-card-desc") }}',
                 data: formData,
                 contentType: false,
                 processData: false,
                 success: function(response) {
                
                     if (response.success) {
                         $('.error').text('');
                         console.log(response);
                         let data = response.data;
                         console.log(data);
                         var featuredescText = (data.desc || '');
                         $('#featuredesc-' + data.id).html(featuredescText);     
                         document.getElementById('featuredesc'+ data.id).style.display = 'none';
                     } else {
                         console.error(response.error);
                     }
                 }
             });
         });
    });
    
    // Edit DataCenter Form
    $(document).ready(function () {
        $("#servertitleForm").submit(function(e) {
            e.preventDefault();
            var formData = new FormData($('#servertitleForm')[0]);

            $.ajax({
                type: 'POST',
                url: '{{ url("admin/webhosting/update-server-title") }}',
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                
                     if (response.success) {
                        Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                       $('.error').text('');
                        console.log(response);
                        let data = response.data;
                        console.log(data);
                        var concatenatedText = (data.server_title || '') + '<span> ' + (data.server_orange_title || '') + '</span>';
                        $('#servertitle-' + data.id).html(concatenatedText);     
                        document.getElementById('servernormaltext'+ data.id).style.display = 'none';
                    } else {
                        console.error(response.error);
                    }
                }
            });
        });
        $("#serversubtitleForm").submit(function(e) {
            e.preventDefault();
            var formData = new FormData($('#serversubtitleForm')[0]);

            $.ajax({
                type: 'POST',
                url: '{{ url("admin/webhosting/update-server-subtitle") }}',
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                
                     if (response.success) {
                        Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                       $('.error').text('');
                        console.log(response);
                        let data = response.data;
                        console.log(data);
                        var concatenatedText = (data.server_title || '') + '<span> ' + (data.server_orange_title || '') + '</span>';
                        $('#servertitle-' + data.id).html(concatenatedText);     
                        document.getElementById('serverorangetext'+ data.id).style.display = 'none';
                    } else {
                        console.error(response.error);
                    }
                }
            });
        });
        $("#serverdescForm").submit(function(e) {
            e.preventDefault();
            var formData = new FormData($('#serverdescForm')[0]);

            $.ajax({
                type: 'POST',
                url: '{{ url("admin/webhosting/update-server-desc") }}',
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                
                     if (response.success) {
                        Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                       $('.error').text('');
                        console.log(response);
                        let data = response.data;
                        console.log(data);
                        $('.servdesc').find('p').empty();
                        $('#serverdesc-'+ data.id).html(data.server_desc || '');   
                        document.getElementById('serverdesc'+ data.id).style.display = 'none';
                    } else {
                        console.error(response.error);
                    }
                }
            });
        });
		$('body').on('submit', '.serverimageForm', function(e) {
            e.preventDefault();
             var formData = new FormData($(this)[0]);

             $.ajax({
                 type: 'POST',
                 url: '{{ url("admin/webhosting/edit-server-image") }}',
                 data: formData,
                 contentType: false,
                processData: false,
                success: function(response) {
                
                     if (response.success) {
                         $('.error').text('');
                         console.log(response);
                        let data = response.data;
                         console.log(data);
                         if (data && data.id > 0){
                              $('#serverimg-' + data.id).attr('src', '{{ asset("web/images/webhosting/") }}' + '/' + data.pic);
                         }              
                         document.getElementById('serverimage'+ data.id).style.display = 'none';
                     } else {
                         console.error(response.error);
                     }
                 }
            });
        });
		$('body').on('submit', '.servertitleForm', function(e) {
             e.preventDefault();
             var formData = new FormData($(this)[0]);

             $.ajax({
                 type: 'POST',
                 url: '{{ url('admin/webhosting/add-server-card-title') }}',
                 data: formData,
                 contentType: false,
                 processData: false,
                 success: function(response) {
                
                     if (response.success) {
                         $('.error').text('');
                         console.log(response);
                         let data = response.data;
                         console.log(data);
                         var servertitleText = (data.title || '');
                         $('#servertitle-' + data.id).text(servertitleText);     
                         document.getElementById('servertitle'+ data.id).style.display = 'none';
                     } else {
                         console.error(response.error);
                     }
                 }
             });
         });
		 $('body').on('submit', '.serverdescForm', function(e) {
             e.preventDefault();
             var formData = new FormData($(this)[0]);

             $.ajax({
                 type: 'POST',
                 url: '{{ url('admin/webhosting/add-server-card-desc') }}',
                 data: formData,
                 contentType: false,
                 processData: false,
                 success: function(response) {
                
                     if (response.success) {
                         $('.error').text('');
                         console.log(response);
                         let data = response.data;
                         console.log(data);
                         var serverdescText = (data.desc || '');
                         $('.server_view').find('.servedesc-' + data.id).find('p').empty();
                         $('#serverdesc-' + data.id).html(serverdescText);     
                         document.getElementById('serverdesc'+ data.id).style.display = 'none';
                     } else {
                         console.error(response.error);
                     }
                 }
             });
         });
    });

    // Edit Technical Form
    $(document).ready(function () {
        $("#techsingletitleForm").submit(function(e) {
            e.preventDefault();
            var formData = new FormData($('#techsingletitleForm')[0]);

            $.ajax({
                type: 'POST',
                url: '{{ url("admin/webhosting/update-tech-title") }}',
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                
                     if (response.success) {
                        Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                       $('.error').text('');
                        console.log(response);
                        let data = response.data;
                        console.log(data);
                        var concatenatedText = (data.tech_title || '') + '<span> ' + (data.tech_orange_title || '') + '</span>';
                        $('#techsingletitle-' + data.id).html(concatenatedText);     
                        document.getElementById('technormaltext'+ data.id).style.display = 'none';
                    } else {
                        console.error(response.error);
                    }
                }
            });
        });
        $("#techsubtitleForm").submit(function(e) {
            e.preventDefault();
            var formData = new FormData($('#techsubtitleForm')[0]);

            $.ajax({
                type: 'POST',
                url: '{{ url("admin/webhosting/update-tech-subtitle") }}',
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                
                     if (response.success) {
                        Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                       $('.error').text('');
                        console.log(response);
                        let data = response.data;
                        console.log(data);
                        var concatenatedText = (data.tech_title || '') + '<span> ' + (data.tech_orange_title || '') + '</span>';
                        $('#techsingletitle-' + data.id).html(concatenatedText);     
                        document.getElementById('techorangetext'+ data.id).style.display = 'none';
                    } else {
                        console.error(response.error);
                    }
                }
            });
        });
        $("#techdescForm").submit(function(e) {
            e.preventDefault();
            var formData = new FormData($('#techdescForm')[0]);

            $.ajax({
                type: 'POST',
                url: '{{ url("admin/webhosting/update-tech-desc") }}',
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                
                     if (response.success) {
                        Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                       $('.error').text('');
                        console.log(response);
                        let data = response.data;
                        console.log(data);
                        $('.techndesc').find('p').empty();
                        $('#techdesc-'+ data.id).html(data.tech_desc || '');   
                        document.getElementById('techdesc'+ data.id).style.display = 'none';
                    } else {
                        console.error(response.error);
                    }
                }
            });
        });
		 $('body').on('submit', '.techtitleForm', function(e) {
            e.preventDefault();
            var formData = new FormData($(this)[0]);

            $.ajax({
                type: 'POST',
                url: '{{ url("admin/webhosting/add-tech-card-title") }}',
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                
                     if (response.success) {
                        Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                       $('.error').text('');
                        console.log(response);
                        let data = response.data;
                        console.log(data);
                        var titleText = (data.title || '');
                        $('#techtitle-' + data.id).text(titleText); 
                        var optionToUpdate = $('#selecttechcard option[value="' + data.id + '"]');
                        if (optionToUpdate.length > 0) {
                            optionToUpdate.text(data.title);
                        } else {
                            // If the option doesn't exist, append a new one
                            $('#selecttechcard').append(`
                                <option value="${data.id}">
                                    ${data.title}
                                </option>
                            `);
                        }                               
                        document.getElementById('techtitle' + data.id).style.display = 'none';
                    } else {
                        console.error(response.error);
                    }
                }
            });
        });
		$('body').on('submit', '.edittechlistForm', function(e) {
             e.preventDefault();
             var formData = new FormData($(this)[0]);

             $.ajax({
                 type: 'POST',
                 url: '{{ url("admin/webhosting/add-tech-card-list") }}',
                 data: formData,
                 contentType: false,
                 processData: false,
                 success: function(response) {
                
                     if (response.success) {
                         $('.error').text('');
                         console.log(response);
                         let data = response.data;
                         console.log(data);
                         var listText = (data.list || '');
                         $('#techlist-' + data.id).html(listText);     
                         document.getElementById('techlist' + data.id).style.display = 'none';
                     } else {
                         console.error(response.error);
                     }
                 }
             });
         });
		 $('body').on('submit', '.edittechlistimgForm', function(e) {
			e.preventDefault();
			var formData = new FormData($(this)[0]);

			$.ajax({
				type: 'POST',
				url: '{{ url("admin/webhosting/add-tech-card-list-img") }}',
				data: formData,
				contentType: false,
				processData: false,
				success: function(response) {
					if (response.success) {
						$('.error').text('');
						console.log(response);
						let data = response.data;
						var imageUrl = '{{ asset("web/images/webhosting/") }}' + '/' + data.pic;
						$('#techlistimg-' + data.id).attr('src', imageUrl);  
						document.getElementById('techimg' + data.id).style.display = 'none';
					} else {
						console.error(response.error);
					}
				}
			});
		});
    });

    // Edit Benefit Form
    $(document).ready(function () {
        $("#benefittitleForm").submit(function(e) {
            e.preventDefault();
            var formData = new FormData($('#benefittitleForm')[0]);

            $.ajax({
                type: 'POST',
                url: '{{ url("admin/webhosting/update-benefits-title") }}',
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                
                     if (response.success) {
                        Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                       $('.error').text('');
                        console.log(response);
                        let data = response.data;
                        console.log(data);
                        var concatenatedText = (data.benefits_title || '') + '<span> ' + (data.benefits_orange_title || '') + '</span>';
                        $('#benefittitle-' + data.id).html(concatenatedText);     
                        document.getElementById('benefitsnormaltext'+ data.id).style.display = 'none';
                    } else {
                        console.error(response.error);
                    }
                }
            });
        });
        $("#benefitsubtitleForm").submit(function(e) {
            e.preventDefault();
            var formData = new FormData($('#benefitsubtitleForm')[0]);

            $.ajax({
                type: 'POST',
                url: '{{ url("admin/webhosting/update-benefits-subtitle") }}',
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                
                     if (response.success) {
                        Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                       $('.error').text('');
                        console.log(response);
                        let data = response.data;
                        console.log(data);
                        var concatenatedText = (data.benefits_title || '') + '<span> ' + (data.benefits_orange_title || '') + '</span>';
                        $('#benefittitle-' + data.id).html(concatenatedText);     
                        document.getElementById('benefitsorangetext'+ data.id).style.display = 'none';
                    } else {
                        console.error(response.error);
                    }
                }
            });
        });
        $("#benefitdescForm").submit(function(e) {
            e.preventDefault();
            var formData = new FormData($('#benefitdescForm')[0]);

            $.ajax({
                type: 'POST',
                url: '{{ url("admin/webhosting/update-benefits-desc") }}',
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                
                     if (response.success) {
                        Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                       $('.error').text('');
                        console.log(response);
                        let data = response.data;
                        console.log(data);
                        $('.benedesc').find('p').empty();
                        $('#benefitdesc-'+ data.id).html(data.benefits_desc || '');   
                        document.getElementById('benefitsdesc'+ data.id).style.display = 'none';
                    } else {
                        console.error(response.error);
                    }
                }
            });
        });
		 $('body').on('submit', '.benefitimageForm', function(e) {
             e.preventDefault();
             var formData = new FormData($(this)[0]);

             $.ajax({
                 type: 'POST',
                 url: '{{ url("admin/webhosting/add-benefits-card-img") }}',
                 data: formData,
                 contentType: false,
                 processData: false,
                 success: function(response) {
                     if (response.success) {
                        Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                         $('.error').text('');
                         console.log(response);
                         let data = response.data;
                         console.log(data);
                         if (data && data.id > 0){
                              $('#benefitimage-' + data.id).attr('src', '{{ asset("web/images/webhosting/") }}' + '/' + data.pic);
                         }              
                         document.getElementById('benefitsimg'+ data.id).style.display = 'none';
                     } else {
                         console.error(response.error);
                     }
                 }
             });
         });
		  $('body').on('submit', '.benefitdescForm', function(e) {
             e.preventDefault();
             var formData = new FormData($(this)[0]);

             $.ajax({
                 type: 'POST',
                 url: '{{ url("admin/webhosting/add-benefits-card-desc") }}',
                 data: formData,
                 contentType: false,
                 processData: false,
                 success: function(response) {
                     if (response.success) {
                        Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                         $('.error').text('');
                         console.log(response);
                         let data = response.data;
                         console.log(data);
                         $('.benefitdesc-'+ data.id).text(data.desc || '');           
                         document.getElementById('benefitdesc'+ data.id).style.display = 'none';
                     } else {
                         console.error(response.error);
                     }
                 }
             });
         });
    });

    // Edit Support Form
    $(document).ready(function () {
        $("#anytimetitleForm").submit(function(e) {
            e.preventDefault();
            var formData = new FormData($('#anytimetitleForm')[0]);

            $.ajax({
                type: 'POST',
                url: '{{ url("admin/webhosting/update-anytime-title") }}',
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                
                     if (response.success) {
                        Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                       $('.error').text('');
                        console.log(response);
                        let data = response.data;
                        console.log(data);
                        var concatenatedText = (data.support_title || '') + '<span> ' + (data.support_orange_title || '') + '</span>';
                        $('#anytimetitle-' + data.id).html(concatenatedText);     
                        document.getElementById('anytimenormaltext'+ data.id).style.display = 'none';
                    } else {
                        console.error(response.error);
                    }
                }
            });
        });
        $("#anytimesubtitleForm").submit(function(e) {
            e.preventDefault();
            var formData = new FormData($('#anytimesubtitleForm')[0]);

            $.ajax({
                type: 'POST',
                url: '{{ url("admin/webhosting/update-anytime-subtitle") }}',
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                
                     if (response.success) {
                        Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                       $('.error').text('');
                        console.log(response);
                        let data = response.data;
                        console.log(data);
                        var concatenatedText = (data.support_title || '') + '<span> ' + (data.support_orange_title || '') + '</span>';
                        $('#anytimetitle-' + data.id).html(concatenatedText);     
                        document.getElementById('anytimeorangetext'+ data.id).style.display = 'none';
                    } else {
                        console.error(response.error);
                    }
                }
            });
        });
        $("#anytimedescForm").submit(function(e) {
            e.preventDefault();
            var formData = new FormData($('#anytimedescForm')[0]);

            $.ajax({
                type: 'POST',
                url: '{{ url("admin/webhosting/update-anytime-desc") }}',
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                
                     if (response.success) {
                        Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                       $('.error').text('');
                        console.log(response);
                        let data = response.data;
                        console.log(data);
                        $('.anytdesc').find('p').empty();
                        $('#anytimedesc-'+ data.id).html(data.support_desc || '');   
                        document.getElementById('anytimedesc'+ data.id).style.display = 'none';
                    } else {
                        console.error(response.error);
                    }
                }
            });
        });
        $('body').on('submit', '.Editanytimeicon', function(e) {
            e.preventDefault();
            var formData = new FormData($(this)[0]);

            $.ajax({
                type: 'POST',
                url: '{{ url("admin/webhosting/add-anytime-card-icon") }}',
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                
                    if (response.success) {
                        Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                        $('.error').text('');
                        console.log(response);
                        let data = response.data;
                        console.log(data);
                        $('#anytimeicon-' + data.id).html(data.icon || '');
                        document.getElementById('anytimeicon' + data.id).style.display = 'none';
                    } else {
                        console.error(response.error);
                    }
                }
            });
        });
        $('body').on('submit', '.Editanytimetitle', function(e) {
            e.preventDefault();
            var formData = new FormData($(this)[0]);

            $.ajax({
                type: 'POST',
                url: '{{ url("admin/webhosting/add-anytime-card-title") }}',
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                    if (response.success) {
                        Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                        var data = response.data;
                        console.log(data);
                        $('#anytimetitle-' + data.id).text(data.title || '');
                        document.getElementById('anytimetitle' + data.id).style.display = 'none';
                    } else {
                        console.error(response.error);
                    }
                }
            });
        });
    });
    
    // Edit FAQ Form
    $(document).ready(function () {
        $('body').on('submit', '.faqquestionForm', function(e) {
            e.preventDefault();
            var formData = new FormData($(this)[0]);
            $.ajax({
                type: 'POST',
                url: "{{ route('editquestion') }}",
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                
                    if (response.success) {
                        Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                        $('.error').text('');
                        console.log(response);
                        let data = response.data;
                        console.log(data);
                        var faqquestionText = (data.question || '');
                        $('#faqquestion-' + data.id).html(faqquestionText + ' <i class="fa fa-angle-down float-end"></i>');     
                        document.getElementById('faqquestion'+ data.id).style.display = 'none';
                    } else {
                        console.error(response.error);
                    }
                }
            });
        });
        // $('body').on('click', '.questionsubmit', function(e){
        //     e.preventDefault();
        //     var button = $(this);
        //     var form = button.closest('.question_form');
        //     var question = form.find('.question').val();
        //     var slug = form.find('#select_page').find(":selected").data("slug");
        //     var faq_id = form.find('.faq-id').val();
         
        //     console.log(question);
        //     var csrfToken = $('meta[name="csrf-token"]').attr('content');

        //     var url = "{{ route('editquestion') }}";

        //     // Use $.post() for simplicity
        //     $.post(url, {
        //         "_token": csrfToken,  
        //         faq_id: faq_id,
        //         question: question,
        //         slug: slug,
        //     })
        //     .done(function (response) {
        //         if (response.success) {
        //             $('.error').text('');
        //             console.log(response);
        //             let data = response.data;
        //             console.log(data);

        //             // Use the stored reference to 'this' to find the closest 'faq_view'
        //             $(this).closest('.faq_data').find('.faq_view').append(
        //                ` <li id="faq-${data.id}">
        //                     <button class="btn modal-trigger" data-target="faqquestion${data.id}">
        //                         <i class="ti ti-pencil edit_icon"></i>
        //                     </button>
        //                     <div class="toggle-acc faqquestion" id="faqquestion-${data.id}">
        //                         ${data.question} <i class="fa fa-angle-down float-end"></i>
        //                     </div>
        //                     <div class="answer">
        //                         <p id="faqanswer-${data.id}">${data.answer} </p>
        //                         <button class="btn modal-trigger" data-target="faqanswer${data.id}">
        //                             <i class="ti ti-pencil edit_icon"></i>
        //                         </button>
        //                     </div>
        //                     <a class="delfaqbutton" data-id="${data.id}">
        //                         <button class="btn btn-danger">
        //                             <i class="fa fa-trash"></i>
        //                         </button>
        //                     </a>
        //                 </li>`
        //             );

        //             document.getElementById('faqquestion' + data.id).style.display = 'none';
        //                     } else {
        //             console.error(response.error);
        //         }
        //     })
        //     .fail(function(error) {
        //         console.error('Error:', error);
        //     });
        // });
        $('body').on('submit', '.faqanswerForm', function(e) {
            e.preventDefault();
            var formData = new FormData($(this)[0]);

            $.ajax({
                type: 'POST',
                url: "{{ route('editanswer') }}",
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                
                     if (response.success) {
                        Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success"
                        });
                       $('.error').text('');
                        console.log(response);
                        let data = response.data;
                        console.log(data);
                        var faqanswerText = (data.answer || '');
                        $('.faq_view').find('.fraqAnswer-' + data.id).find('p').empty();
                        $('#faqanswer-' + data.id).html(faqanswerText); 
                        document.getElementById('faqanswer'+ data.id).style.display = 'none';
                    } else {
                        console.error(response.error);
                    }
                }
            });
        });
    });
</script>