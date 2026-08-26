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

    div#text-editor {
        height: 400px;
    }

    /* Optional: Table styling within the editor */
    #text-editor table {
        border-collapse: collapse;
        width: 100%;
    }

    #text-editor th,
    #text-editor td {
        padding: 8px;
        text-align: center;
        border: 1px solid #ddd;
    }
</style>
<!-- Include Quill CSS and JS -->
<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
<script src="https://cdn.quilljs.com/1.3.6/quill.min.js"></script>

<x-admin-header title="POLICY EDIT" />
<meta name="csrf-token" content="{{ csrf_token() }}">
@include('admin.include.navbar')
@include('admin.include.sidebar')
<div class="main-content">
    <section class="section">
        <div class="accordion" id="policycollapse">
            <h1 class="mb-5">POLICY | {{ Str::ucfirst($slug) ?? '' }}</h1>
            {{-- Content --}}
            <div class="card shadow">
                <div class="card-header" id="headingOne">
                    <h5 class="mb-0">
                        <button class="btn btn-link" type="button" data-toggle="collapse" data-target="#collapseOne"
                            aria-expanded="false" aria-controls="collapseOne">
                            Add {{ Str::ucfirst($slug) }} Content
                        </button>
                    </h5>
                </div>
                <form action="" id="policycontentForm" enctype="multipart/form-data">
                    @csrf
                    <div id="collapseOne" class="collapse " aria-labelledby="headingOne" data-parent="#policycollapse">
                        <div class="card-body">
                            <div class="card-wrap">

                                <textarea name="editor" id="editor" class="editor">{!! htmlspecialchars_decode($content ?? '', ENT_QUOTES) !!}</textarea>

                                <div class="form-group mt-3 mb-3">
                                    <label for="uploadpdf">Upload PDF</label>
                                    <input type="file" name="uploadpdf" id="uploadpdf" class="form-control">
                                    <label for="currentpdf" id="currentpdf" class="form-text">Current Upload PDF File Is
                                        :
                                        <a href="{{ $file ? asset('web/pdf/' . $file) : '' }}"
                                            target="_blank">{{ $file ?? '' }}</a> <button
                                            class="btn btn-danger {{ $file ? '' : 'd-none' }}" id="deletepolicyfile"
                                            data-slug="{{ $slug }}"><i class="fa fa-trash"></i></button></label>
                                </div>
                            </div>
                        </div>

                        <div class="card-footer">
                            <button class="btn btn-primary" id="policycontentsavebtn">Save</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>



<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>



<script src="https://code.jquery.com/jquery-3.6.0.js"></script>
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>
@include('admin.include.footer')
@include('admin.policy.policy-script')
