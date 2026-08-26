<?php

use App\Http\Controllers\StaticController;
use App\Models\OfferFeature;

$subemnu = StaticController::fetch_all_sub_menu();
$seoData = StaticController::fetchAllContent(new OfferFeature(), 'SEO', 'offer');
?>
<x-admin-header title="Offer | EDIT" />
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
            <h1>OFFER PAGE | EDIT</h1>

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
                                                {{-- <a href="{{ url('admin/offer/delete-feature/' . $seo->id) }}"> --}}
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
            {{-- /SEO --}}
            <div class="card shadow rounded p-2">
                <form method="post" id="addOfferForm"
                    data-id="cid" enctype="multipart/form-data">
                    <input type="hidden" id="cid" class="cid" value="0"
                        name="cid">
                    @csrf
                    <div class="card p-2">
                        <h3>ADD OFFER CARD</h3>
                        <div class="row">
                            <div class="col-lg-6">
                                <label for="" class="text-dark">Offer </label>
                                <input type="text" name="offer" class="form-control offer"
                                    required>
                            </div>
                            <div class="col-lg-6">
                                <label for="" class="text-dark">  Offer Image </label>
                                <input type="file" name="offer_image" class="form-control offer_image"
                                    required>
                            </div>
                            <div class="col-lg-1">
                                <button class="btn btn-primary mt-3">ADD</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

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
                            <th scope="col">OFFER</th>
                            <th scope="col">OFFER IMAGE</th>
                            <th scope="col">STATUS</th>
                            <th>ACTION</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody class="connectedSortable"  id="showoffer">
                        @if (count($data))
                        @php $sl = 1; @endphp
                        @foreach ($data as $item)
                                <tr id="{{ $item->id }}" data-id="{{ $item->id }}" >
                                    <th class="index" scope="row">{{ $sl++ }}</th>
                                    <td class="offer_title">{{ $item->offer ?? '' }}</td>
                                    <td> <img class="offer_image" id="offer_image" src="{{ asset('web/images/offers/' . $item->offer_image) }}"   style="width: 150px;"/></td>
                                    <td class="status text-capitalize">{{ $item->status ?? '' }}</td>
                                    <td>
                                        <a href="# {{ $item->id }}"><button data-id="{{$item->id}}" class="btn btn-primary updofferbtn"><i class="fas fa-edit"></i></button></a>
                                    </td>
                                    <td><a data-id="{{ $item->id }}" id="deleteofferbtn" class="deleteofferbtn"><button class="btn btn-danger"><i
                                                    class="fa fa-trash"></i></button></a></td>
                                </tr>
                                <div id=" {{ $item->id }}" class="popup-container">
                                    <div class="popup-content">
                                        <a href="#" class="close">&times;</a>
                                        <form id="updateOfferForm" class="updateOfferForm"
                                            method="post" data-id="cid"
                                            enctype="multipart/form-data">
                                            <input type="hidden" id="cid"
                                                class="cid" value="{{ $item->id }}"
                                                name="cid">
                                            <input type="hidden" id="old_pic"
                                                class="old_pic" value="{{ $item->offer_image }}"
                                                name="old_pic">

                                            @csrf
                                            <div class="card p-2">
                                                <h3>UPDATE OFFER</h3>
                                                <div class="row">
                                                    <div class="col-lg-6">
                                                        <label for=""
                                                            class="text-dark">Offer Title
                                                        </label>
                                                        <input type="text"
                                                            name="offer"
                                                            id="updateoffer" class="form-control updateoffer"
                                                            value="{{ $item->offer }}"
                                                            required>
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <label for=""
                                                            class="text-dark">
                                                            Offer Image </label>
                                                        <input type="file"
                                                            name="offer_image"
                                                            id="updatepic" class="form-control updatepic">
                                                        <img src="{{ asset('web/images/offers/' . $item->offer_image) }}"
                                                            alt="#" width="100">
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <label for="status" class="text-dark">Offer Status</label>
                                                        <select name="status" id="status" class="form-control" required>
                                                            <option value="active" @if ($item->status == 'active') {{ 'selected' }} @endif>Active</option>
                                                            <option value="inactive" @if ($item->status == 'inactive') {{ 'selected' }} @endif>Inactive</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-lg-1">
                                                        <button id="updateofferbtn" data-id="{{ $item->id }}"  class="btn btn-primary mt-3 updateofferbtn">UPDATE</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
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

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script>
    /* Drag & drop column */
    $(function() {
        $("tbody.connectedSortable").sortable({
            connectWith: ".connectedSortable",
            items: "> tr",
            helper: "clone",
            zIndex: 999990,
            stop: function() {
                var selectedData = new Array();
                $('.connectedSortable>tr').each(function() {
                    selectedData.push($(this).attr("id"));
                });
                updateOrder(selectedData);
            }
        }).disableSelection();

        function updateOrder(data) {
            $.ajax({
                url: "{{ route('store-offer-sort-order') }}",
                type: 'post',
                data: {
                    "_token": "{{ csrf_token() }}",
                    position: data
                },
                success: function() {
                    Swal.fire({
                        title: "",
                        text: " Offer Order Updated Successfully!",
                        icon: "success"
                    });
                }
            })
        }
        var $tab_items = $(".connectedSortable > tr").droppable({
            accept: ".connectedSortable tr",
            hoverClass: "ui-state-hover",
            drop: function(event, ui) {
                return false;
            }
        });
    });

    //OFFER ajax
    $(document).ready(function() {
        $("#addOfferForm").submit(function(e) {
            e.preventDefault();
            var formData = new FormData(this);
            console.log(formData);
            $.ajax({
                type: "POST",
                url: "{{ url('admin/offer/add') }}",
                data: formData,
                dataType: "json",
                processData: false,
                contentType: false,
                success: function(data) {
                    if (data.success) {
                        Swal.fire({
                            title: "",
                            text: data.message,
                            icon: "success"
                        });
                        var rowCounter = 1;
                        var imageUrl = '{{ asset("web/images/offers/") }}' + '/' + data.data.offer_image;
                        $('#showoffer').prepend(`
                        <tr id="${data.data.id}" data-id="${data.data.id}">
                            <th class="index"  scope="row">${rowCounter}</th>
                            <td class="offer_title">${data.data.offer ?? '' }</td>
                            <td><img class="offer_image" id="offer_image" src="${imageUrl ?? '' }"   style="width: 150px;"/></td>
                            <td class="status text-capitalize">${data.data.status ?? '' }</td>
                            <td>
                                <a href="# ${data.data.id}"><button data-id="${data.data.id }" class="btn btn-primary updofferbtn"><i class="fas fa-edit"></i></button></a>
                            </td>
                            <td><a data-id="${data.data.id}" id="deleteofferbtn" class="deleteofferbtn"><button class="btn btn-danger"><i
                                            class="fa fa-trash"></i></button></a></td>
                        </tr>
                        `);
                        setIndex(rowCounter);
                        rowCounter = rowCounter + $("th.index").length;
                        $('#offerdata').append(`
                        <div id=" ${data.data.id}" class="popup-container">
                            <div class="popup-content">
                                <a href="#" class="close">&times;</a>
                                <form id="updateOfferForm" class="updateOfferForm"
                                    method="post" data-id="cid"
                                    enctype="multipart/form-data">
                                    <input type="hidden" id="cid"
                                        class="cid" value="${data.data.id }"
                                        name="cid">
                                    <input type="hidden" id="old_pic"
                                        class="old_pic" value="${data.data.offer_image }"
                                        name="old_pic">

                                    @csrf
                                    <div class="card p-2">
                                        <h3>UPDATE OFFER</h3>
                                        <div class="row">
                                            <div class="row">
                                                <div class="col-lg-6">
                                                    <label for=""
                                                        class="text-dark">Offer Title
                                                    </label>
                                                    <input type="text"
                                                        name="offer"
                                                        id="updateoffer" class="form-control updateoffer"
                                                        value="${data.data.offer }"
                                                        required>
                                                </div>
                                                <div class="col-lg-6">
                                                    <label for=""
                                                        class="text-dark">
                                                        Offer Image </label>
                                                    <input type="file"
                                                        name="offer_image"
                                                        id="updatepic" class="form-control updatepic">
                                                    <img src="${imageUrl}"
                                                        alt="#" width="100">
                                                </div>
                                                <div class="col-lg-6">
                                                        <label for="status" class="text-dark">Offer Status</label>
                                                       <select name="status" id="status" class="form-control" required>
                                                            <option value="active" ${ data.data.status == 'active' ? 'selected' : '' }>Active</option>
                                                            <option value="inactive" ${ data.data.status == 'inactive' ? 'selected' : '' }>Inactive</option>
                                                        </select>
                                                </div>
                                                <div class="col-lg-1">
                                                    <button id="updateofferbtn" data-id="${data.data.id }"  class="btn btn-primary mt-3 updateofferbtn">UPDATE</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                        `);
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            })
        });
          //delete ajax
          $(document).on('click', '.deleteofferbtn', function(event) {
            event.preventDefault();
            var id = $(this).data('id');
            var card = $(this).closest('tr');
            $.ajax({
                type: "GET",
                url: "{{ url('admin/offer/delete-offer') }}/" + id,
                success: function(data) {
                    if (data.success) {
                        Swal.fire({
                            title: "",
                            text: data.message,
                            icon: "success"
                        });
                        card.remove();
                        setIndex();
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            });
        });
        //update offer ajax
        $(document).on('click', '.updateofferbtn', function(event) {
            event.preventDefault();
            var popupContent = $(this).closest('.popup-container');
            var updateId = popupContent.find('.cid').val();
            // Use correct selector for the form
            var formData = new FormData(popupContent.find('#updateOfferForm')[0]);
            var csrfToken = "{{ csrf_token() }}";
            
            $.ajax({
                type: "POST",
                url: "{{ url('admin/offer/add') }}",
                data: formData,
                dataType: "json",
                headers: {
                        'X-CSRF-TOKEN': csrfToken
                },
                processData: false,
                contentType: false,
                success: function(data) {
                    if (data.success) {
                        window.location.hash = '';
                        Swal.fire({
                            title: "",
                            text: data.message,
                            icon: "success"
                        });
                        // Update card content
                        var updatedCard = $('#showoffer').find('[data-id="' + updateId + '"]').closest('tr');
                        var imageUrl = '{{ asset("web/images/offers/") }}' + '/' + data.data.offer_image;
                        updatedCard.find('.offer_title').text(data.data.offer);
                        updatedCard.find('.offer_image').attr('src', imageUrl);
                        updatedCard.find('.status').html(data.data.status);
                        var popupContainer = $('#' + updateId);
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            })
        });
    });

    //Seo ajax
    $(document).ready(function() {
        //add seo ajax
        $(document).on('click', '.addseo', function(event) {
            event.preventDefault();
            $.ajax({
                type: "POST",
                url: "{{ url('admin/offer/add-seo-card') }}",
                data: {
                    "_token": "{{ csrf_token() }}",
                    cid: 0,
                    title: $('.title').val(),
                    desc: $('.desc').val(),
                    keyword: $('.keyword').val(),
                },
                success: function(data) {
                    if (data.success) {
                        Swal.fire({
                            title: "",
                            text: data.message,
                            icon: "success"
                        });
                        $('#showseo').append(`
                        <div class="col-lg-3">
                            <div class="card shadow">
                                <div class="card-header">
                                        <button data-id="${data.data.id}" id="deletebtn" class="btn btn-danger deletebtn"><i class="fa fa-trash"></i></button>
                                    <a href="#${data.data.id}">
                                        <button data-id="${data.data.id}" class="btn btn-primary updbtn" id=""><i class="fas fa-edit"></i></button>
                                    </a>
                                </div>
                                <div id="${data.data.id}" class="popup-container">
                                    <div class="popup-content">
                                        <a href="#" class="close">&times;</a>
                                        <form id="post-form" data-id="cid" method="post" enctype="multipart/form-data">
                                            <input type="hidden" id="cid" class="cid"
                                                value="${data.data.id}" name="cid">
                                                @csrf
                                            <div class="card p-2">
                                                <h3>UPDATE SEO CARD</h3>
                                                <div class="row">
                                                    <div class="col-lg-6">
                                                        <label for="" class="text-dark">Title </label>
                                                        <input type="text" name="title" id="updatetitle" class="form-control updatetitle" value="${data.data.title}">
                                                    </div>
                                                    <div class="col-lg-6"><label for="" class="text-dark"> Desc </label>
                                                         <textarea name="desc" id="updatedesc" class="form-control updatedesc">${data.data.desc}</textarea>
                                                    </div>
                                                    <div class="col-lg-6"><label for="" class="text-dark">Keyword </label>
                                                        <input type="text" name="keyword" id="updatekayword" class="form-control updatekayword" value="${data.data.keyword}">
                                                    </div>
                                                    <div class="col-lg-2">
                                                        <button id="updateseobtn" data-id="${data.data.id}"  class="btn btn-primary mt-3 updateseobtn">Update</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <h4>Title : ${data.data.title}</h4>
                                    <p>Desc : ${data.data.desc}</p>
                                    <h6>Keyword :  ${data.data.keyword}</h6>
                                </div>
                            </div>
                        </div>
                        `);
                        $('.title').val('');
                        $('.desc').val('');
                        $('.keyword').val('')
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            })
        });
        //delete ajax
        $(document).on('click', '.deletebtn', function(event) {
            event.preventDefault();
            var id = $(this).data('id');
            var card = $(this).closest('.col-lg-3');
            $.ajax({
                type: "GET",
                url: "{{ url('admin/offer/delete-feature') }}/" + id,
                success: function(data) {
                    if (data.success) {
                        Swal.fire({
                            title: "",
                            text: data.message,
                            icon: "success"
                        });
                        card.remove();
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            });
        });
        //update seo ajax
        $(document).on('click', '.updateseobtn', function(event) {
            event.preventDefault();
            var popupContent = $(this).closest('.popup-content');
            var updateId = popupContent.find('.cid').val();
            var title = popupContent.find('.updatetitle').val();
            var desc = popupContent.find('.updatedesc').val();
            var keyword = popupContent.find('.updatekayword').val();

            $.ajax({
                type: "POST",
                url: "{{ url('admin/offer/add-seo-card') }}",
                data: {
                    "_token": "{{ csrf_token() }}",
                    cid: updateId,
                    title: title,
                    desc: desc,
                    keyword: keyword,
                },
                success: function(data) {
                    if (data.success) {
                        // window.location.hash = '';
                        Swal.fire({
                            title: "",
                            text: data.message,
                            icon: "success"
                        });

                        // Update card content
                        var updatedCard = $('#showseo').find('[data-id="' + updateId + '"]') .closest('.col-lg-3');
                        updatedCard.find('.card-body h4').text('Title : ' + title);
                        updatedCard.find('.card-body p').text('Desc : ' + desc);
                        updatedCard.find('.card-body h6').text('Keyword : ' + keyword);
                        popupContent.closest('.popup-container').hide();
                        // var popupContainer = $('#' + updateId);
                        // popupContainer.removeAttr('style');
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            })
        });
    });

    function setIndex() {
        $("th.index").each(function(index) {
            $(this).text(index + 1);
        });
    }
    setIndex();
</script>
@include('admin.include.footer')
