<?php

use App\Http\Controllers\StaticController;
use App\Models\OfferFeature;

$subemnu = StaticController::fetch_all_sub_menu();
$seoData = StaticController::fetchAllContent(new OfferFeature(), 'SEO', 'offer');
?>
<x-admin-header title="Contact us" />
@include('admin.include.navbar')
@include('admin.include.sidebar')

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

    .connectedSortable {
        cursor: move;
    }
</style>
<meta name="csrf-token" content="{{ csrf_token() }}">
<div class="main-content">
    <section class="section">
        <div class="accordion" id="accordionExample">
            <h1>Contact Us</h1>

            <div class="container-fluid" id="offerdata">
                {{-- <div class="d-flex justify-content-end align-items-center mb-5">
                    <a class="btn btn-primary mt-3 addbtn text-white" href="{{ route("create-offer") }}">
                        Add Offer
                    </a>
                </div> --}}
                <table class="table">
                    <thead class="thead-dark">
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">NAME</th>
                            <th scope="col">EMAIL</th>
                            <th scope="col">PRODUCT</th>
                            <th>DATE</th>
                            <th>TIME</th>
                        </tr>
                    </thead>
                    <tbody class="connectedSortable"  id="showoffer">
                        @if (count($data))
                        @php $sl = 1; @endphp
                        @foreach ($data as $item)
                                <tr id="{{ $item->id }}" data-id="{{ $item->id }}" >
                                    <th class="index" scope="row">{{ $sl++ }}</th>
                                    <td class="offer_title">{{ $item->name ?? '' }}</td>
                                    <td>{{$item->email}} </td>
                                    <td class="status text-capitalize">{{ $item->product ?? '' }}</td>
                                    <td>{{ date('d-m-Y', strtotime($item->date)) }}</td>
                                    <td>{{ date('h:i A', strtotime($item->time)) }}</td>
                                </tr>
                        @endforeach
                    @else
                        @include('extras.empty')
                    @endif
                    </tbody>
                </table>
                <div class="pagination">
                    {{ $data->links('vendor.pagination.bootstrap-4') }}
                </div>
            </div>
        </div>
    </section>
</div>
@include('admin.include.footer')
