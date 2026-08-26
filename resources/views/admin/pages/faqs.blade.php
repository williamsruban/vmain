<?php

use App\Http\Controllers\StaticController;

$menu = StaticController::fetch_all_menu();
?>
<x-admin-header title="FAQS | EDIT" />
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
            <form id="AddFAQForm" method="post">
                @csrf
                <div class="row">
                    <div class="col-lg-6">
                        <label for="">Add FAQ </label>
                        <input type="text" name="question" placeholder="Question here..." class="form-control"
                            required>
                    </div>
                    <div class="col-lg-6">
                        <label for="select_page">Select Page</label>
                        <select name="slug" id="select_page" class="form-control" required>
                            @if ($menu)
                                @foreach ($menu as $list)
                                    @php
                                        $menu_name = $list->menu_fname . ' ' . $list->menu_lname;
                                    @endphp
                                    <option value="{{ $list->slug ?? '' }}">{{ $menu_name ?? '' }}</option>
                                    @foreach ($list->submenu as $item)
                                        <option value="{{ $item->slug ?? '' }}">{{ $item->submenu ?? '' }}</option>
                                    @endforeach
                                @endforeach
                            @else
                                <option value="">No Submenu Found</option>
                            @endif

                        </select>
                       
                    </div>

                    <div class="col-lg-10 mt-3">
                        <textarea name="answer" cols="30" rows="10" class="form-control editor" placeholder="Answer in here..."></textarea>
                    </div>
                    <div class="col-lg-2 mt-3">
                        <button id="addfaq" class="btn btn-primary mt-3 addfaq"><i class="fa fa-plus"></i> Add FAQ </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="container-fluid" id="faqsdata">
        <table class="table">
            <thead class="thead-dark">
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">SUBMENU</th>
                    <th scope="col">QUESTION</th>
                    <th scope="col">ANSWER</th>
                    <th></th>
                    <th></th>
                </tr>
            </thead>
            <tbody class="connectedSortable" id="showfaq">
                @if (count($data))
                    @php $sl = 1; @endphp
                    @foreach ($data as $item)
                            <tr id="{{ $item->id }}" data-id="{{ $item->id }}" >
                                <th class="index" scope="row">{{ $sl++ }}</th>
                                <td class="slugname">{{ $item->slug ?? '' }}</td>
                                <td class="question">{{ $item->question ?? '' }}</td>
                                <td class="answer"><?php echo $item->answer ?? ''; ?></td>
                                <td>
                                    <a href="# {{ $item->id }}"><button data-id="{{$item->id}}" class="btn btn-primary updfaqbtn"><i class="fas fa-edit"></i></button></a>
                                </td>
                                <td><a data-id="{{ $item->id }}" id="deletefaqbtn" class="deletefaqbtn"><button class="btn btn-danger"><i
                                                class="fa fa-trash"></i></button></a></td>
                            </tr>
                            <div id=" {{ $item->id }}" class="popup-container">
                                <div class="popup-content">
                                    <a href="#" class="close">&times;</a>
                                    <form id="updateFAQForm" method="post" enctype="multipart/form-data"
                                        id="post-form" data-id="cid">
                                        <input type="hidden" id="faq-id" class="faq-id" value="{{ $item->id }}"
                                            name="faq_id">
                                        @csrf
                                        <div class="card-body banner_card">
                                            <div class="row">
                                                <div class="col-lg-6 mb-4">
                                                    <select name="slug" id="select_page" class="form-control" required>
                                                        @if ($menu)
                                                        @foreach ($menu as $list)
                                                            @php
                                                                $menu_name = $list->menu_fname . $list->menu_lname;
                                                                $menu_name_with_space = $list->menu_fname . ' ' . $list->menu_lname;
                                                            @endphp
                                                            <option value="{{ $list->slug ?? '' }}" @if ($list->slug == $item->slug) {{ 'selected' }} @endif>{{ $menu_name ?? '' }}</option>
                                                            @foreach ($list->submenu as $submenu)
                                                                <option value="{{ $submenu->slug ?? '' }}" @if ($submenu->slug == $item->slug) {{ 'selected' }} @endif>{{ $submenu->submenu ?? '' }}</option>
                                                            @endforeach
                                                        @endforeach
                                                    @else
                                                        <option value="">No Submenu Found</option>
                                                    @endif
                                                    </select>
                                                </div>
                                                <div class="col-lg-6 mb-4">
                                                    <input type="text" name="question"
                                                        value="{{ $item->question ?? '' }}" placeholder="Question Here"
                                                        class="form-control" required>
                                                </div>
                                                <div class="col-lg-6 mb-4">
                                                    <textarea name="answer" placeholder="Answer" class="form-control editor">{{ $item->answer ?? '' }}</textarea>
                                                    {{-- <input type="text" name="answer" value="{{ $item->answer ?? '' }}" placeholder="Answer" class="form-control" required> --}}
                                                </div>
                                                <div class="col-lg-6 mb-4">
                                                    <button id="updatefaqbtn" data-id="{{ $item->id }}"  class="btn btn-primary mt-3 updatefaqbtn">SUBMIT</button>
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
                url: "{{ route('store-faq-sort-order') }}",
                type: 'post',
                data: {
                    "_token": "{{ csrf_token() }}",
                    position: data
                },
                success: function() {
                    Swal.fire({
                        title: "",
                        text: " FAQ Order Updated Successfully!",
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

    //FAQ ajax
    $(document).ready(function() {
        $("#AddFAQForm").submit(function(e) {
            e.preventDefault();
            var formData = new FormData(this);
            $.ajax({
                type: "POST",
                url: "{{ url('admin/add-faq') }}",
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
                        $('#showfaq').prepend(`
                        <tr id="${data.data.id}" data-id="${data.data.id}">
                            <th class="index"  scope="row">${rowCounter}</th>
                            <td class="slugname">${data.data.slug ?? '' }</td>
                            <td class="question">${data.data.question ?? '' }</td>
                            <td class="answer">${data.data.answer ?? ''}</td>
                            <td>
                                <a href="# ${data.data.id}"><button data-id="${data.data.id }" class="btn btn-primary updfaqbtn"><i class="fas fa-edit"></i></button></a>
                            </td>
                            <td><a data-id="${data.data.id}" id="deletefaqbtn" class="deletefaqbtn"><button class="btn btn-danger"><i
                                            class="fa fa-trash"></i></button></a></td>
                        </tr>
                        `);
                        setIndex(rowCounter);
                        rowCounter = rowCounter + $("th.index").length;
                        $('#faqsdata').append(`
                        <div id=" ${data.data.id}" class="popup-container">
                            <div class="popup-content">
                                <a href="#" class="close">&times;</a>
                                <form id="updateFAQForm" method="post" enctype="multipart/form-data"
                                    id="post-form" data-id="cid">
                                    <input type="hidden" id="faq-id" class="faq-id" value="${data.data.id }"
                                        name="faq_id">
                                    @csrf
                                    <div class="card-body banner_card">
                                        <div class="row">
                                            <div class="col-lg-6 mb-4">
                                                <select name="slug" id="select_page" class="form-control" required>
                                                    @if ($menu)
                                                        @foreach ($menu as $list)
                                                            @php
                                                                $menu_name = $list->menu_fname . $list->menu_lname;
                                                                $menu_name_with_space = $list->menu_fname . ' ' . $list->menu_lname;
                                                            @endphp
                                                            <option value="{{ $list->slug ?? '' }}" @if ($list->slug == $item->slug) {{ 'selected' }} @endif>{{ $menu_name ?? '' }}</option>
                                                            @foreach ($list->submenu as $submenu)
                                                                <option value="{{ $submenu->slug ?? '' }}" @if ($submenu->slug == $item->slug) {{ 'selected' }} @endif>{{ $submenu->submenu ?? '' }}</option>
                                                            @endforeach
                                                        @endforeach
                                                    @else
                                                        <option value="">No Submenu Found</option>
                                                    @endif
                                                </select>
                                            </div>
                                            <div class="col-lg-6 mb-4">
                                                <input type="text" name="question"
                                                    value="${data.data.question ?? '' }" placeholder="Question Here"
                                                    class="form-control" required>
                                            </div>
                                            <div class="col-lg-6 mb-4">
                                                <textarea name="answer" placeholder="Answer" class="form-control editor">${data.data.answer ?? '' }</textarea>
                                                {{-- <input type="text" name="answer" value="${data.data.answer ?? '' }}" placeholder="Answer" class="form-control" required> --}}
                                            </div>
                                            <div class="col-lg-6 mb-4">
                                                <button id="updatefaqbtn" data-id="${data.data.id}"  class="btn btn-primary mt-3 updatefaqbtn">SUBMIT</button>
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
        $(document).on('click', '.deletefaqbtn', function(event) {
            event.preventDefault();
            var id = $(this).data('id');
            var card = $(this).closest('tr');
            $.ajax({
                type: "GET",
                url: "{{ url('admin/delete-faq') }}/" + id,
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
        //update faq ajax
        $(document).on('click', '.updatefaqbtn', function(event) {
            event.preventDefault();
            var popupContent = $(this).closest('.popup-container');
            var updateId = popupContent.find('.faq-id').val();
            // Use correct selector for the form
            var formData = new FormData(popupContent.find('#updateFAQForm')[0]);
            var csrfToken = "{{ csrf_token() }}";
            
            $.ajax({
                type: "POST",
                url: "{{ url('admin/edit-faq') }}",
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
                        var updatedCard = $('#showfaq').find('[data-id="' + updateId + '"]').closest('tr');
                        updatedCard.find('.slugname').text(data.data.slug);
                        updatedCard.find('.question').text(data.data.question);
                        updatedCard.find('.answer').html(data.data.answer);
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