<?php

use App\Http\Controllers\StaticController;

$subemnu = StaticController::fetch_all_sub_menu();
?>
<x-admin-header title="SITEMAPS | EDIT" />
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
    <div class="container">
        <div class="card shadow rounded p-2">
            <form id="AddSITEMAPForm" method="post">
                <input type="hidden" id="cid" class="cid" value="0"
                name="cid">
                @csrf
                <div class="row">
                    <div class="col-lg-6">
                        <label for="title">Title:</label>
                        <div class="form-group">
                            <input type="text" class="form-control" id="title" name="title" required>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <label for="select_page">Select Parent</label>
                        <div class="form-group">
                            <select class="form-control" id="selectparent_id" name="parent_id" class="parent_id selectparent_id">
                                <option value="">None</option>
                                @foreach($data as $sitemap)
                                    <option value="{{ $sitemap->id }}">{{ $sitemap->title }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-2 float-right">
                        <button id="addsitemap" class="btn btn-primary mt-3 addsitemap"><i class="fa fa-plus"></i> Add SITEMAP </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="container-fluid" id="sitemapsdata">
        <table class="table" >
            <thead class="thead-dark">
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">TITLE</th>
                    {{-- <th scope="col">PARANTE ID</th> --}}
                    <th>ACTION</th>
                    <th></th>
                </tr>
            </thead>
            <tbody class="connectedSortable" id="showsitemap">
                @if (count($data))
                    @php $sl = 1; @endphp
                    @foreach ($data as $item)
                            <tr id="{{ $item->id }}" data-id="{{ $item->id }}" >
                                <th class="index" scope="row">{{ $sl++ }}</th>
                                <td class="title">{{ $item->title ?? '' }}</td>
                                {{-- <td class="parent_id">
                                    @foreach($item->children as $child)
                                        {{ $child->title }}@if(!$loop->last), @endif
                                    @endforeach
                                </td> --}}
                                <td colspan="2">
                                    <a href="# {{ $item->id }}"><button data-id="{{$item->id}}" class="btn btn-primary updsitemapbtn"><i class="fas fa-edit"></i></button></a>
                                <a data-id="{{ $item->id }}" id="deletesitemapbtn" class="deletesitemapbtn"><button class="btn btn-danger"><i
                                                class="fa fa-trash"></i></button></a></td>
                            </tr>
                            <div id=" {{ $item->id }}" class="popup-container">
                                <div class="popup-content">
                                    <a href="#" class="close">&times;</a>
                                    <form id="updateSITEMAPForm" method="post" enctype="multipart/form-data"
                                        id="post-form" data-id="cid">
                                        <input type="hidden" id="cid" class="cid" value="{{ $item->id }}"
                                            name="cid">
                                        @csrf
                                        <div class="card-body banner_card">
                                            <h3>UPDATE SITEMAP</h3>
                                            <div class="row">
                                                <div class="col-lg-6 mb-4">
                                                    <input type="text" name="title"
                                                        value="{{ $item->title ?? '' }}" placeholder="Title Here"
                                                        class="form-control title" required>
                                                </div>
                                                <div class="col-lg-6 mb-4">
                                                    <select class="form-control" id="selectparent_id" name="parent_id"  class="parent_id selectparent_id">
                                                        <option value="">None</option>
                                                        @foreach($data as $sitemap)
                                                            <option value="{{ $sitemap->id }}" @if ($item->parent_id == $sitemap->id) {{ 'selected' }} @endif>{{ $sitemap->title }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-lg-6 mb-4">
                                                    <button id="updatesitemapbtn" data-id="{{ $item->id }}"  class="btn btn-primary mt-3 updatesitemapbtn">SUBMIT</button>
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
                url: "{{ route('store-sitemap-sort-order') }}",
                type: 'post',
                data: {
                    "_token": "{{ csrf_token() }}",
                    position: data
                },
                success: function() {
                    Swal.fire({
                        title: "",
                        text: " SITEMAP Order Updated Successfully!",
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

    //SITEMAP ajax
    $(document).ready(function() {
        $("#AddSITEMAPForm").submit(function(e) {
            e.preventDefault();
            var formData = new FormData(this);
            var sitemapData = Array.isArray(@json($data)) ? @json($data) : [];
            
            $.ajax({
                type: "POST",
                url: "{{ url('admin/sitemap/add') }}",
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
                        $('#selectparent_id').prepend(`
                            <option value="${data.data.id ?? '' }">
                                ${data.data.title ?? '' }
                            </option>
                        `);  
                        $('#showsitemap').prepend(`
                        <tr id="${data.data.id}" data-id="${data.data.id}">
                            <th class="index"  scope="row">${rowCounter}</th>
                            <td class="title">${data.data.title ?? '' }</td>
                            <td colspan="2">
                                <a href="# ${data.data.id}"><button data-id="${data.data.id }" class="btn btn-primary updsitemapbtn"><i class="fas fa-edit"></i></button></a>
                                <a data-id="${data.data.id}" id="deletesitemapbtn" class="deletesitemapbtn"><button class="btn btn-danger"><i
                                            class="fa fa-trash"></i></button></a></td>
                        </tr>
                        `);
                        sitemapData.unshift({ id: data.data.id, title: data.data.title });
                        setIndex(rowCounter);
                        rowCounter = rowCounter + $("th.index").length;
                        $('#sitemapsdata').append(`
                        <div id=" ${data.data.id}" class="popup-container">
                            <div class="popup-content">
                                <a href="#" class="close">&times;</a>
                                <form id="updateSITEMAPForm" method="post" enctype="multipart/form-data"
                                    id="post-form" data-id="cid">
                                    <input type="hidden" id="cid" class="cid" value="${data.data.id }"
                                        name="cid">
                                    @csrf
                                    <div class="card-body banner_card">
                                        <h3>UPDATE SITEMAP</h3>
                                        <div class="row">
                                            <div class="col-lg-6 mb-4">
                                                <input type="text" name="title"
                                                    value="${data.data.title ?? '' }" placeholder="Title Here"
                                                    class="form-control title" required>
                                            </div>
                                            <div class="col-lg-6 mb-4">
                                                <select class="form-control" id="selectparent_id" name="parent_id"  class="parent_id selectparent_id">
                                                    <option value="">None</option>
                                                    ${sitemapData.map(item => `
                                                        <option value="${item.id}" ${item.id == data.data.parent_id ? 'selected' : ''}>${item.title}</option>
                                                    `).join('')}
                                                </select>
                                            </div>
                                            <div class="col-lg-6 mb-4">
                                                <button id="updatesitemapbtn" data-id="${data.data.id}"  class="btn btn-primary mt-3 updatesitemapbtn">SUBMIT</button>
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
        })
        //delete ajax
        $(document).on('click', '.deletesitemapbtn', function(event) {
            event.preventDefault();
            var id = $(this).data('id');
            var card = $(this).closest('tr');
            $.ajax({
                type: "GET",
                url: "{{ url('admin/sitemap/delete-sitemap') }}/" + id,
                success: function(data) {
                    if (data.success) {
                        Swal.fire({
                            title: "",
                            text: data.message,
                            icon: "success"
                        });
                        card.remove();
                        $('#selectparent_id option[value="' + id + '"]').remove();
                        setIndex();
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            });
        });
        //update sitemap ajax
        $(document).on('click', '.updatesitemapbtn', function(event) {
            event.preventDefault();
            var popupContent = $(this).closest('.popup-container');
            var updateId = popupContent.find('.cid').val();
            // Use correct selector for the form
            var formData = new FormData(popupContent.find('#updateSITEMAPForm')[0]);
            var csrfToken = "{{ csrf_token() }}";
            
            $.ajax({
                type: "POST",
                url: "{{ url('admin/sitemap/add') }}",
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
                        var optionToUpdate = $('#selectparent_id option[value="' + data.data.id + '"]');
                        if (optionToUpdate.length > 0) {
                            optionToUpdate.text(data.data.title);
                        } else {
                            // If the option doesn't exist, append a new one
                            $('#selectparent_id').append(`
                                <option value="${data.data.id}">
                                    ${data.data.title}
                                </option>
                            `);
                        }

                        // Update card content
                        var updatedCard = $('#showsitemap').find('[data-id="' + updateId + '"]').closest('tr');
                        updatedCard.find('.title').text(data.data.title);
                        var popupContainer = $('#' + updateId);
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
<script src="https://code.jquery.com/jquery-3.6.0.js"></script>
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>
@include('admin.include.footer')