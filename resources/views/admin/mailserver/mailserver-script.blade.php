<script>
    //FAQ ajax
    $(document).ready(function() {
        $("#addFAQForm").submit(function(e) {
            e.preventDefault();
            var formData = new FormData(this);
            $.ajax({
                type: "POST",
                url: "{{ url('admin/mailserver/add-faq') }}",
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
                        var imageUrl = '{{ asset('web/images/mailserver/') }}' + '/' + data
                            .data.pic;
                        $('.sortfaq').append(`
                        <div class="col-lg-4">
                            <div class="card shadow aboutdata" id="${data.data.id }">
                                <div class="card-header">
                                    <button data-id="${data.data.id}"  data-slug="${data.data.slug}" id="deleteaboutbtn" class="btn btn-danger deleteaboutbtn"><i
                                            class="fa fa-trash"></i></button>
                                    <a href="# ${data.data.id }"><button
                                        data-id="${data.data.id}" class="btn btn-primary updaboutbtn" id=""><i
                                                class="fas fa-edit"></i></button></a>
                                    {{-- POPUP --}}
                                    <div id=" ${data.data.id }" class="popup-container">
                                        <div class="popup-content">
                                            <a href="#" class="close">&times;</a>
                                            <form id="updatefaqForm"
                                                method="post" data-id="cid"
                                                enctype="multipart/form-data">
                                                <input type="hidden" id="cid"
                                                    class="cid" value="${data.data.id }"
                                                    name="cid">
                                                <input type="hidden" id="old_pic"
                                                    class="old_pic" value="${data.data.pic }"
                                                    name="old_pic">

                                                @csrf
                                                <input type="hidden" class="slug" name="slug"
                                                    value="${data.data.slug}">
                                                <div class="card p-2">
                                                    <h3>UPDATE FAQ</h3>
                                                    <div class="row">
                                                        <div class="row">
                                                            <div class="col-lg-6">
                                                                <label for=""
                                                                    class="text-dark">
                                                                    Upload Image </label>
                                                                <input type="file"
                                                                    name="pic"
                                                                    id="updatepic" class="form-control updatepic">
                                                                <img src="${imageUrl}"
                                                                    alt="#" width="100">
                                                            </div>
                                                            <div class="col-lg-1">
                                                                <button
                                                                id="updatefaqbtn" data-id="${data.data.id }"  class="btn btn-primary mt-3 updatefaqbtn">UPDATE</button>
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
                                    <img src="${imageUrl}"
                                        alt="#" width="100">
                                </div>
                            </div>
                        </div>
                        `);
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            })
            $('#pic').val('');
        });
        //delete about ajax
        $(document).on('click', '.deletefaqbtn', function(event) {
            event.preventDefault();
            var id = $(this).data('id');
            var slug = $(this).data('slug');
            var card = $(this).closest('.col-lg-4');
            $.ajax({
                type: "GET",
                url: "{{ url('admin/mailserver/delete-faq') }}/" + id + '/' + slug,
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
        //update about ajax
        $(document).on('click', '.updatefaqbtn', function(event) {
            event.preventDefault();
            var popupContent = $(this).closest('.popup-container');
            var updateId = popupContent.find('.cid').val();
            // Use correct selector for the form
            var formData = new FormData(popupContent.find('#updatefaqForm')[0]);
            var csrfToken = "{{ csrf_token() }}";

            $.ajax({
                type: "POST",
                url: "{{ url('admin/mailserver/add-faq') }}",
                data: formData,
                dataType: "json",
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                },
                processData: false,
                contentType: false,
                success: function(data) {
                    if (data.success) {
                        // window.location.hash = '';
                        Swal.fire({
                            title: "",
                            text: data.message,
                            icon: "success"
                        });

                        // Update card content
                        var updatedCard = $('.sortfaq').find('[data-id="' + updateId +
                            '"]').closest('.col-lg-4');
                        var imageUrl = '{{ asset('web/images/mailserver/') }}' + '/' + data
                            .data.pic;
                        updatedCard.find('.card-body img').attr('src', imageUrl);
                        popupContent.closest('.popup-container').hide();
                        // var popupContainer = $('#' + updateId);
                        //  popupContainer.removeAttr('style');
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
        $(document).on('click', '.addseo', function(event) {
            event.preventDefault();
            $.ajax({
                type: "POST",
                url: "{{ url('admin/mailserver/add-seo-card') }}",
                data: {
                    "_token": "{{ csrf_token() }}",
                    cid: 0,
                    title: $('.title').val(),
                    desc: $('.desc').val(),
                    keyword: $('.keyword').val(),
                    slug: $('.slug').val(),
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
                                        <button data-id="${data.data.id}" id="deleteseobtn" class="btn btn-danger deleteseobtn"><i class="fa fa-trash"></i></button>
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
                                                <input type="hidden" name="slug" value="${data.data.slug}">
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
        })
        //delete ajax
        $(document).on('click', '.deleteseobtn', function(event) {
            event.preventDefault();
            var id = $(this).data('id');
            var slug = $(this).data('slug');
            var card = $(this).closest('.col-lg-3');
            $.ajax({
                type: "GET",
                url: "{{ url('admin/mailserver/delete-feature') }}/" + id + '/' + slug,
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
            var slug = popupContent.find('.slug').val();

            $.ajax({
                type: "POST",
                url: "{{ url('admin/mailserver/add-seo-card') }}",
                data: {
                    "_token": "{{ csrf_token() }}",
                    cid: updateId,
                    title: title,
                    desc: desc,
                    keyword: keyword,
                    slug: slug,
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
                        var updatedCard = $('#showseo').find('[data-id="' + updateId + '"]')
                            .closest('.col-lg-3');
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
                    Swal.fire({
                        title: "",
                        text: "ERROR in Upload",
                        icon: "error"
                    });
                }
            })
        });
    });

    //Slider ajax
    $(document).ready(function() {
        $("#addSliderForm").submit(function(e) {
            e.preventDefault();
            var formData = new FormData(this);
            $.ajax({
                type: "POST",
                url: "{{ url('admin/mailserver/add-slider') }}",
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
                        $('#selectslidertitle').append(`
                            <option value="${data.data.id ?? '' }">
                                ${data.data.title ?? '' }
                            </option>
                        `);
                        var imageUrl = '{{ asset('web/images/slider/') }}' + '/' + data
                            .data
                            .pic;
                        $('.showslider').append(`
                        <div class="col-lg-4 col-md-4 col-sm-12">
                            <div class="card shadow sliderdata" id="${data.data.id}">
                                <div class="card-body">
                                    <img src="${imageUrl}"
                                        class="responsive" alt="" width="200">
                                    <p class="slidertitle">Heading : ${data.data.title}</p>
                                    <p class="slidersubtitle">Sub Heading : ${data.data.subtitle }</p>
                                    <p class="sliderlink">Button Link : <a href="${data.data.link }"
                                            target="_blank">${data.data.link }</a></p>
                                    <div class="showsliderlist-${data.data.id}" id="showsliderlist"></div>
                                    <p class="sliderbgcolor">Background Color : ${data.data.bg_color }</p>
                                    <button data-id="${data.data.id}" id="deletesliderbtn" class="btn btn-danger deletesliderbtn"><i class="fa fa-trash"></i></button>
                                    <a href="# ${data.data.id}">
                                        <button data-id="${data.data.id}" class="btn btn-primary updsliderbtn" id=""><i class="fas fa-edit"></i></button>
                                    </a>

                                    {{-- POPUP --}}
                                    <div id=" ${data.data.id}" class="popup-container">
                                        <div class="popup-content">
                                            <a href="#" class="close">&times;</a>
                                            <form id="updateSliderForm" class="updateSliderForm" id="post-form" data-id="cid" method="post" enctype="multipart/form-data">
                                                <input type="hidden" id="erp-id" class="erp-id"
                                                    value="${data.data.id}" name="cid">
                                                <input type="hidden" id="old_pic" class="old_pic"
                                                    value="${data.data.pic }" name="old_pic">
                                                @csrf
                                                <input type="hidden" name="slug"
                                                value="${data.data.slug}">
                                                <div class="card-body banner_card">
                                                    <div class="row">
                                                        <input type="hidden"
                                                            value="${data.data.id}">
                                                        <div class="col-lg-6">
                                                            <input type="text" name="title"
                                                                value="${data.data.title }"
                                                                id="updatetitle" class="form-control updatetitle">
                                                        </div>
                                                        <div class="col-lg-6">
                                                            <textarea name="subtitle" id="updatesubtitle" class="form-control updatesubtitle">${data.data.subtitle }</textarea>
                                                        </div>
                                                        <div class="col-lg-6 mt-2">
                                                            <input type="text" name="link"
                                                                value="${data.data.link }"
                                                                id="updatelink" class="form-control updatelink">
                                                        </div>
                                                        <div class="col-lg-6 mt-2">
                                                            <input type="file" name="pic"
                                                            id="updatepic" class="form-control updatepic">
                                                            <img src="${imageUrl}"
                                                                class="responsive" alt=""
                                                                width="100">
                                                        </div>
                                                        <div class="w-25 mt-2">
                                                            <input type="color" name="bg_color"
                                                                value="${data.data.bg_color}"
                                                                id="updatebg_color" class="form-control updatebg_color">
                                                        </div>
                                                        <button id="updatesliderbtn" data-id="${data.data.id}"  class="btn btn-primary mt-3 updatesliderbtn">Update</button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                    {{-- End popup --}}
                                </div>
                            </div>
                        </div>
                        `);
                        $('.title').val('');
                        $('.subtitle').val('');
                        $('.link').val('');
                        $('.pic').val('');
                        $('.bg_color').val('');
                    }
                },
                error: function(err) {
                    Swal.fire({
                        title: "",
                        text: "ERROR in Upload",
                        icon: "error"
                    });
                }
            })
        });
        //delete slider ajax
        $(document).on('click', '.deletesliderbtn', function(event) {
            event.preventDefault();
            var id = $(this).data('id');
            var slug = $(this).data('slug');
            var card = $(this).closest('.col-lg-4');
            $.ajax({
                type: "GET",
                url: "{{ url('admin/mailserver/delete-mailserver-slider') }}/" + id + '/' +
                    slug,
                success: function(data) {
                    if (data.success) {
                        Swal.fire({
                            title: "",
                            text: data.message,
                            icon: "success"
                        });
                        card.remove();
                        $('#selectslidertitle option[value="' + id + '"]').remove();
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            });
        });
        //update slider ajax
        $(document).on('click', '.updatesliderbtn', function(event) {
            event.preventDefault();
            var popupContent = $(this).closest('.popup-container');
            var updateId = popupContent.find('.erp-id').val();
            // Use correct selector for the form
            var formData = new FormData(popupContent.find('.updateSliderForm')[0]);
            var csrfToken = "{{ csrf_token() }}";
            $.ajax({
                type: "POST",
                url: "{{ url('admin/mailserver/add-slider') }}",
                data: formData,
                dataType: "json",
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                },
                processData: false,
                contentType: false,
                success: function(data) {
                    if (data.success) {
                        // window.location.hash = '';
                        Swal.fire({
                            title: "",
                            text: data.message,
                            icon: "success"
                        });

                        // Update card content
                        var optionToUpdate = $('#selectslidertitle option[value="' + data
                            .data.id + '"]');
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
                        var updatedCard = $('.showslider').find('[data-id="' + updateId +
                            '"]').closest('.col-lg-4');
                        var imageUrl = '{{ asset('web/images/slider/') }}' + '/' + data
                            .data.pic;
                        // updatedCard.find('#selectslidertitle').html('<option value="' + data.data.id + '">' + data.data.title + '</option>');
                        updatedCard.find('.card-body img').attr('src', imageUrl);
                        updatedCard.find('.card-body .slidertitle').text('Title : ' + data
                            .data.title);
                        updatedCard.find('.card-body .slidersubtitle').text('Subtitle : ' +
                            data.data.subtitle);
                        updatedCard.find('.card-body .sliderlink').html(
                            'Button Link : <a href="' + data.data.link +
                            '" target="_blank">' + data.data.link + '</a>');
                        updatedCard.find('.card-body .sliderbgcolor').text(
                            'Background Color : ' + data.data.bg_color);
                        popupContent.closest('.popup-container').hide();
                        // var popupContainer = $('#' + updateId);
                        //  popupContainer.removeAttr('style');
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            })
        });
        // add slider list
        $(document).on('click', '.addsliderlist', function(event) {
            event.preventDefault();
            var sliderlistdata = $(this).parents('#collapseOne').find('.sliderdata');
            var selectedSliderId = $('#selectslidertitle').val();
            $.ajax({
                type: "POST",
                url: "{{ url('admin/mailserver/add-slider-list') }}",
                data: {
                    "_token": "{{ csrf_token() }}",
                    cid: 0,
                    card_id: $('.card_id').val(),
                    list: $('.list').val(),
                    title_id: selectedSliderId,
                    slug: $('.slug').val(),
                },
                success: function(data) {
                    if (data.success) {
                        Swal.fire({
                            title: "",
                            text: data.message,
                            icon: "success"
                        });
                        sliderlistdata.each(function() {
                            var sliderid = ($(this).attr('id'));
                            if (selectedSliderId === sliderid) {
                                $('.showsliderlist-' + selectedSliderId).append(`
                                    <div class="listdata">
                                        <p class="sliderlist">
                                            ${data.data.list}
                                        </p>
                                        <button data-id="${data.data.id}" id="deletesliderlistbtn" class="btn btn-danger deletesliderlistbtn"><i class="fa fa-trash"></i></button>
                                        <a href="#${data.data.id }"><button
                                                class="btn btn-primary updsliderlistbtn" id=""><i
                                                    class="fas fa-edit"></i></button></a>
                                        {{-- POPUP LIST --}}
                                        <div id="${data.data.id }" class="popup-container">
                                            <div class="popup-content">
                                                <a href="#" class="close">&times;</a>
                                                <form
                                                    method="post" enctype="multipart/form-data"
                                                    id="post-form" data-id="cid">
                                                    <input type="hidden" id="cid"
                                                        class="cid"
                                                        value="${data.data.id }"
                                                        name="cid">
                                                    <input type="hidden" id="title_id"
                                                        class="title_id"
                                                        value="${data.data.title_id }"
                                                        name="title_id">
                                                    <input type="hidden" name="slug" class="slug"
                                                        value="${data.data.slug}">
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
                                                                    value="${data.data.list }"
                                                                    required>
                                                            </div>
                                                            <div class="col-lg-1">
                                                                <button id="updatesliderlistbtn" data-id="${data.data.id}"  class="btn btn-primary mt-3 updatesliderlistbtn">Update</button>
                                                            </div>
                                                        </div>

                                                    </div>
                                                </form>

                                            </div>
                                        </div>
                                        {{-- End popup LIST --}}
                                    </div>
                                `);
                            }
                        });
                        $('.list').val('');
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            })
        });
        //delete slider list ajax
        $(document).on('click', '.deletesliderlistbtn', function(event) {
            event.preventDefault();
            var id = $(this).data('id');
            var card = $(this).closest('.listdata');
            $.ajax({
                type: "GET",
                url: "{{ url('admin/mailserver/delete-slider-list') }}/" + id,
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
        //update slider list ajax
        $(document).on('click', '.updatesliderlistbtn', function(event) {
            event.preventDefault();
            var popupContent = $(this).closest('.popup-content');
            var updateId = popupContent.find('.cid').val();
            var list = popupContent.find('.updatelist').val();
            var title_id = popupContent.find('.title_id').val();
            var slug = popupContent.find('.slug').val();

            $.ajax({
                type: "POST",
                url: "{{ url('admin/mailserver/add-slider-list') }}",
                data: {
                    "_token": "{{ csrf_token() }}",
                    cid: updateId,
                    list: list,
                    title_id: title_id,
                    slug: slug,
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
                        var updatedCard = $('.showsliderlist-' + title_id).find(
                            '[data-id="' + updateId + '"]').closest('.listdata');
                        updatedCard.find('p').text(data.data.list);
                        popupContent.closest('.popup-container').hide();
                        // var popupContainer = $('#' + updateId);
                        //  popupContainer.removeAttr('style');
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            })
        });
    });

    //About ajax
    $(document).ready(function() {
        $("#addAboutForm").submit(function(e) {
            e.preventDefault();
            var formData = new FormData(this);
            $.ajax({
                type: "POST",
                url: "{{ url('admin/mailserver/add-about') }}",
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
                        var imageUrl = '{{ asset('web/images/mailserver/') }}' + '/' + data
                            .data.pic;
                        $('.showabout').append(`
                        <div class="col-lg-4">
                            <div class="card shadow aboutdata" id="${data.data.id }">
                                <div class="card-header">
                                    <button data-id="${data.data.id}"  data-slug="${data.data.slug}" id="deleteaboutbtn" class="btn btn-danger deleteaboutbtn"><i
                                            class="fa fa-trash"></i></button>
                                    <a href="# ${data.data.id }"><button
                                        data-id="${data.data.id}" class="btn btn-primary updaboutbtn" id=""><i
                                                class="fas fa-edit"></i></button></a>
                                    {{-- POPUP --}}
                                    <div id=" ${data.data.id }" class="popup-container">
                                        <div class="popup-content">
                                            <a href="#" class="close">&times;</a>
                                            <form id="updateAboutForm"
                                                method="post" data-id="cid"
                                                enctype="multipart/form-data">
                                                <input type="hidden" id="cid"
                                                    class="cid" value="${data.data.id }"
                                                    name="cid">
                                                <input type="hidden" id="old_pic"
                                                    class="old_pic" value="${data.data.pic }"
                                                    name="old_pic">

                                                @csrf
                                                <input type="hidden" class="slug" name="slug"
                                                    value="${data.data.slug}">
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
                                                                    value="${data.data.title }"
                                                                    required>
                                                            </div>
                                                            <div class="col-lg-6">
                                                                <label for=""
                                                                    class="text-dark">Orange Title
                                                                </label>
                                                                <input type="text"
                                                                    name="orange_title"
                                                                    id="updatesubtitle" class="form-control updatesubtitle"
                                                                    value="${data.data.orange_title }"
                                                                    required>
                                                            </div>
                                                            <div class="col-lg-6">
                                                                <label for=""
                                                                    class="text-dark">
                                                                    Upload Image </label>
                                                                <input type="file"
                                                                    name="pic"
                                                                    id="updatepic" class="form-control updatepic">
                                                                <img src="${imageUrl}"
                                                                    alt="#" width="100">
                                                            </div>
                                                            <div class="col-lg-12">
                                                                <label for=""
                                                                    class=" text-dark">
                                                                    Description </label>
                                                                <textarea name="desc" id="updatedesc" class="form-control updatedesc" style="cursor: pointer;">${data.data.desc }
                                                        </textarea>
                                                            </div>
                                                            <div class="col-lg-1">
                                                                <button
                                                                id="updateaboutbtn" data-id="${data.data.id }"  class="btn btn-primary mt-3 updateaboutbtn">UPDATE</button>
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
                                    <img src="${imageUrl}"
                                        alt="#" width="100">
                                    <h3 class="abouttitle">${data.data.title ?? '' }</h3>
                                    <h3 class="aboutsubtitle">${data.data.orange_title ?? '' }</h3>
                                    <p class="aboutdesc">${data.data.desc ?? '' }</p>
                                </div>
                            </div>
                        </div>
                        `);
                        $('.title').val('');
                        $('.orange_title').val('');
                        $('.desc').val('')
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            })
        })
        //delete about ajax
        $(document).on('click', '.deleteaboutbtn', function(event) {
            event.preventDefault();
            var id = $(this).data('id');
            var slug = $(this).data('slug');
            var card = $(this).closest('.col-lg-4');
            $.ajax({
                type: "GET",
                url: "{{ url('admin/mailserver/delete-feature') }}/" + id + '/' + slug,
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
        //update about ajax
        $(document).on('click', '.updateaboutbtn', function(event) {
            event.preventDefault();
            var popupContent = $(this).closest('.popup-container');
            var updateId = popupContent.find('.cid').val();
            // Use correct selector for the form
            var formData = new FormData(popupContent.find('#updateAboutForm')[0]);
            var csrfToken = "{{ csrf_token() }}";

            $.ajax({
                type: "POST",
                url: "{{ url('admin/mailserver/add-about') }}",
                data: formData,
                dataType: "json",
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                },
                processData: false,
                contentType: false,
                success: function(data) {
                    if (data.success) {
                        // window.location.hash = '';
                        Swal.fire({
                            title: "",
                            text: data.message,
                            icon: "success"
                        });

                        // Update card content
                        var updatedCard = $('.showabout').find('[data-id="' + updateId +
                            '"]').closest('.col-lg-4');
                        var imageUrl = '{{ asset('web/images/mailserver/') }}' + '/' + data
                            .data.pic;
                        updatedCard.find('.card-body img').attr('src', imageUrl);
                        updatedCard.find('.card-body .abouttitle').text(data.data.title);
                        updatedCard.find('.card-body .aboutsubtitle').text(data.data
                            .orange_title);
                        updatedCard.find('.card-body .aboutdesc').text(data.data.desc);
                        popupContent.closest('.popup-container').hide();
                        // var popupContainer = $('#' + updateId);
                        //  popupContainer.removeAttr('style');
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            })
        });
    });

    // WHAT YOU GET ajax
    $(document).ready(function() {
        $("#addProductForm").submit(function(e) {
            e.preventDefault();
            var formData = new FormData(this);
            $.ajax({
                type: "POST",
                url: "{{ url('admin/mailserver/add-what-you-get') }}",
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
                        var imageUrl = '{{ asset('web/images/mailserver/') }}' + '/' + data
                            .data.pic;

                        function escapeHTML(str) {
                            return str.replace(/[&<>"']/g, function(match) {
                                return {
                                    '&': '&amp;',
                                    '<': '&lt;',
                                    '>': '&gt;',
                                    '"': '&quot;',
                                    "'": '&#39;'
                                } [match];
                            });
                        }
                        var listHtml = escapeHTML(data.data.desc ?? '');
                        $('.showproduct').append(`
                        <div class="col-lg-4">
                            <div class="card shadow">
                                <div class="card-header">
                                        <button data-id="${data.data.id}" id="deleteproductbtn" class="btn btn-danger deleteproductbtn"><i class="fa fa-trash"></i></button>
                                    <a href="#${data.data.id}">
                                        <button data-id="${data.data.id}" class="btn btn-primary updbtn" id=""><i class="fas fa-edit"></i></button>
                                    </a>
                                </div>
                                <div id="${data.data.id}" class="popup-container">
                                    <div class="popup-content">
                                        <a href="#" class="close">&times;</a>
                                        <form id="updateProductForm" id="post-form" data-id="cid" method="post" enctype="multipart/form-data">
                                            <input type="hidden" id="cid" class="cid"
                                                value="${data.data.id}" name="cid">
                                                <input type="hidden" name="slug" value="${data.data.slug}">
                                                @csrf
                                            <div class="card p-2">
                                                <h3>UPDATE WHAT YOU GET ? CARD</h3>
                                                <div class="row">
                                                    <div class="col-lg-6">
                                                        <label for="" class="text-dark">Title </label>
                                                        <input type="text" name="title" id="updatetitle" class="form-control updatetitle" value="${data.data.title}">
                                                    </div>

                                                    <div class="col-lg-6"><label for="" class="text-dark">Orange title </label>
                                                        <input type="text" name="orange_title" id="updateorange_title" class="form-control updateorange_title" value="${data.data.orange_title}">
                                                    </div>
                                                    <div class="col-lg-12"><label for="" class="text-dark">   List </label>
                                                        <textarea name="desc" id="updatedesc" class="form-control updatedesc">${data.data.desc}</textarea>
                                                    </div>
                                                    <div class="col-lg-12">
                                                                <label for=""
                                                                    class="text-dark">
                                                                    Upload Image </label>
                                                                <input type="file"
                                                                    name="pic"
                                                                    id="updatepic" class="form-control updatepic">
                                                                <img src="${imageUrl}"
                                                                    alt="#" width="100">
                                                            </div>
                                                    <div class="col-lg-2">
                                                        <button id="updateproductbtn" data-id="${data.data.id}"  class="btn btn-primary mt-3 updateproductbtn">Update</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <img src="${imageUrl}"
                                        alt="#" width="100">
                                    <h3 class="producttitle">Title : ${data.data.title}</h3>
                                    <h3 class="productsubtitle"> ${data.data.orange_title}</h3>
                                    <ul>
                                        <li>${listHtml}</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        `);
                        $('.title').val('');
                        $('.desc').val('');
                        $('.orange_title').val('')
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            })
        })
        //delete WHAT YOU GET ajax
        $(document).on('click', '.deleteproductbtn', function(event) {
            event.preventDefault();
            var id = $(this).data('id');
            var slug = $(this).data('slug');
            var card = $(this).closest('.col-lg-4');
            $.ajax({
                type: "GET",
                url: "{{ url('admin/mailserver/delete-what-you-get') }}/" + id + '/' + slug,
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
        //update WHAT YOU GET ajax
        $(document).on('click', '.updateproductbtn', function(event) {
            event.preventDefault();
            var popupContent = $(this).closest('.popup-container');
            var updateId = popupContent.find('.cid').val();
            // Use correct selector for the form
            var formData = new FormData(popupContent.find('#updateProductForm')[0]);
            var csrfToken = "{{ csrf_token() }}";

            $.ajax({
                type: "POST",
                url: "{{ url('admin/mailserver/add-what-you-get') }}",
                data: formData,
                dataType: "json",
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                },
                processData: false,
                contentType: false,
                success: function(data) {
                    if (data.success) {
                        // window.location.hash = '';
                        Swal.fire({
                            title: "",
                            text: data.message,
                            icon: "success"
                        });

                        // Update card content
                        var updatedCard = $('.showproduct').find('[data-id="' + updateId +
                            '"]').closest('.col-lg-4');
                        var imageUrl = "{{ asset('web/images/mailserver/') }}" + '/' + data
                            .data.pic;
                        updatedCard.find('.card-body img').attr('src', imageUrl);
                        updatedCard.find('.card-body .producttitle').html('Title: ' + (data
                            .data.title ?? ''));
                        updatedCard.find('.card-body .productsubtitle').html((data.data
                            .orange_title ?? ''));
                        updatedCard.find('.card-body li').text('Desc : ' + data.data.desc);
                        popupContent.closest('.popup-container').hide();
                        // var popupContainer = $('#' + updateId);
                        // popupContainer.removeAttr('style');
                    }
                },
                error: function(err) {
                    console.log(err);
                    Swal.fire({
                        title: "",
                        text: "ERROR in Upload",
                        icon: "error"
                    });
                }
            })
        });
    });

    //WHY CHOOSE SECTION ajax
    $(document).ready(function() {
        //update WHY CHOOSE SECTION title ajax
        $("#updateVnetForm").submit(function(e) {
            e.preventDefault();
            var formData = new FormData(this);
            $.ajax({
                type: "POST",
                url: "{{ url('admin/mailserver/update-vnet-heading') }}",
                data: formData,
                dataType: "json",
                processData: false,
                contentType: false,
                success: function(data) {
                    if (data.success) {
                        // window.location.hash = '';
                        Swal.fire({
                            title: "",
                            text: data.message,
                            icon: "success"
                        });

                        // Update card content
                        var updatedCard = $('#vnetdata').closest('.showvnet');
                        updatedCard.append(`
                        <input type="hidden" name="slug" class="title" value="${data.data.slug}">
                            <label for="" class="text-dark">Default Title</label>
                            <input type="text" name="title" class="form-control title" value="${data.data.why_vnet_title}">
                            <label for="" class="text-dark">Orange Title</label>
                            <input type="text" name="orange_title" class="form-control orange_title" value="${data.data.why_vnet_orange_title}">
                            <label for="" class="text-dark"> <b>Sub Title</b> </label>
                            <textarea name="desc" class="form-control desc">${data.data.why_vnet_desc}</textarea>
                            <button class="btn btn-primary mt-3">Update</button>
                        `);
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            })
        });

        //add WHY CHOOSE SECTION ajax
        $("#addSelectusForm").submit(function(e) {
            e.preventDefault();
            var formData = new FormData(this);
            $.ajax({
                type: "POST",
                url: "{{ url('admin/mailserver/add-select-us') }}",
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
                        var imageUrl = '{{ asset('web/images/mailserver/') }}' + '/' + data
                            .data.pic;
                        $('.showselectus').append(`
                        <div class="col-lg-4">
                            <div class="card shadow selectusdata" id="${data.data.id }">
                                <div class="card-header">
                                    <button data-id="${data.data.id}"  data-slug="${data.data.slug }" id="deleteselectusbtn" class="btn btn-danger deleteselectusbtn"><i
                                            class="fa fa-trash"></i></button>
                                    <a href="# ${data.data.title }"><button
                                        data-id="${data.data.id }" class="btn btn-primary updselectusbtn"><i
                                                class="fas fa-edit"></i></button></a>
                                    {{-- POPUP --}}
                                    <div id=" ${data.data.title }" class="popup-container">
                                        <div class="popup-content">
                                            <a href="#" class="close">&times;</a>
                                            <form id="updateSelectusForm"
                                                method="post" enctype="multipart/form-data"
                                                id="post-form" data-id="cid">
                                                <input type="hidden" id="cid"
                                                    class="cid" value="${data.data.id }"
                                                    name="cid">
                                                <input type="hidden" id="old_pic"
                                                    class="old_pic" value="${data.data.pic ?? '' }"
                                                    name="old_pic">
                                                @csrf
                                                <input type="hidden" name="slug" class="slug"
                                                    value="${data.data.slug ?? '' }">
                                                <div class="card p-2">
                                                    <h3>UPDATE WHY CHOOSE SECTION</h3>
                                                    <div class="row">

                                                        <div class="col-lg-6">
                                                            <label for=""
                                                                class="text-dark"> Title
                                                            </label>
                                                            <input type="text" name="title"
                                                                id="updatetitle" class="form-control updatetitle"
                                                                value="${data.data.title }"
                                                                required>
                                                        </div>
                                                        <div class="col-lg-6">
                                                            <label for=""
                                                                class="text-dark"> Upload
                                                                Image </label>
                                                            <input type="file" name="pic"
                                                            id="updatepic" class="form-control updatepic">
                                                            <img src="${imageUrl}"
                                                                alt="#" width="100">
                                                        </div>
                                                        <div class="col-lg-12">
                                                            <label for=""
                                                                class=" text-dark">
                                                                Description </label>
                                                            <textarea name="desc" id="updatedesc" class="form-control updatedesc">${data.data.desc }</textarea>
                                                        </div>

                                                        <div class="col-lg-1">
                                                            <button id="updateselectusbtn" data-id="${data.data.id }"  class="btn btn-primary mt-3 updateselectusbtn">Update</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                    {{-- End popup --}}
                                </div>
                                <div class="card-body">
                                    <img src="${imageUrl}"
                                        alt="#" width="100">
                                    <h4 class="text-center"></h4>
                                    <h3>${data.data.title }</h3>
                                    <p class="selectusdesc">${data.data.desc }</p>
                                </div>
                            </div>
                        </div>
                        `);
                        $('.title').val('');
                        $('.desc').val('')
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            })
        })
        //delete WHY CHOOSE SECTION ajax
        $(document).on('click', '.deleteselectusbtn', function(event) {
            event.preventDefault();
            var id = $(this).data('id');
            var slug = $(this).data('slug');
            var card = $(this).closest('.col-lg-4');
            $.ajax({
                type: "GET",
                url: "{{ url('admin/mailserver/delete-feature') }}/" + id + '/' + slug,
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
        //update WHY CHOOSE SECTION ajax
        $(document).on('click', '.updateselectusbtn', function(event) {
            event.preventDefault();
            var popupContent = $(this).closest('.popup-container');
            var updateId = popupContent.find('.cid').val();
            // Use correct selector for the form
            var formData = new FormData(popupContent.find('#updateSelectusForm')[0]);
            var csrfToken = "{{ csrf_token() }}";

            $.ajax({
                type: "POST",
                url: "{{ url('admin/mailserver/add-select-us') }}",
                data: formData,
                dataType: "json",
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                },
                processData: false,
                contentType: false,
                success: function(data) {
                    if (data.success) {
                        // window.location.hash = '';
                        Swal.fire({
                            title: "",
                            text: data.message,
                            icon: "success"
                        });

                        // Update card content
                        var updatedCard = $('.showselectus').find('[data-id="' + updateId +
                            '"]').closest('.col-lg-4');
                        var imageUrl = '{{ asset('web/images/mailserver/') }}' + '/' + data
                            .data.pic;
                        updatedCard.find('.card-body img').attr('src', imageUrl);
                        updatedCard.find('.card-body h3').text(data.data.title);
                        updatedCard.find('.card-body .selectusdesc').text(data.data.desc);
                        popupContent.closest('.popup-container').hide();
                        // var popupContainer = $('#' + updateId);
                        //  popupContainer.removeAttr('style');
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            })
        });
    });

    //Feature ajax
    $(document).ready(function() {
        //update Feature title data ajax
        $("#updateFeatureForm").submit(function(e) {
            e.preventDefault();
            var formData = new FormData(this);
            $.ajax({
                type: "POST",
                url: "{{ url('admin/mailserver/update-feature-heading') }}",
                data: formData,
                dataType: "json",
                processData: false,
                contentType: false,
                success: function(data) {
                    if (data.success) {
                        // window.location.hash = '';
                        Swal.fire({
                            title: "",
                            text: data.message,
                            icon: "success"
                        });

                        // Update card content
                        var updatedCard = $('#featuresdata').closest('.showfeaturedata');
                        updatedCard.append(`
                        <input type="hidden" name="slug" class="title" value="${data.data.slug}">
                            <label for="" class="text-dark">Default Title</label>
                            <input type="text" name="title" class="form-control title" value="${data.data.feature_title}">
                            <label for="" class="text-dark">Orange Title</label>
                            <input type="text" name="orange_title" class="form-control orange_title" value="${data.data.feature_orange_title}">
                            <label for="" class="text-dark"> <b>Sub Title</b> </label>
                            <textarea name="desc" class="form-control desc">${data.data.feature_desc}</textarea>
                            <button class="btn btn-primary mt-3">Update</button>
                        `);
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            })
        });

        $(document).on('click', '.addfeature', function(event) {
            event.preventDefault();
            $.ajax({
                type: "POST",
                url: "{{ url('admin/mailserver/add-feature') }}",
                data: {
                    "_token": "{{ csrf_token() }}",
                    cid: 0,
                    title: $('.featuretitle').val(),
                    desc: $('.featuredesc').val(),
                    icon: $('.featureicon').val(),
                    slug: $('.slug').val(),
                },
                success: function(data) {
                    if (data.success) {
                        Swal.fire({
                            title: "",
                            text: data.message,
                            icon: "success"
                        });
                        var originalValue = data.data.icon;

                        // Use a regular expression to replace the entire <i> tag
                        var cleanedValue = originalValue.replace(/<i class="([^"]+)"><\/i>/,
                            '<i class="' + data.data.icon + '"></i>');
                        $('.showfeature').append(`
                        <div class="col-lg-3">
                            <div class="card shadow featuredata" id="${data.data.id }">
                                <div class="card-header">
                                    <button data-id="${data.data.id }"  data-slug="${data.data.slug }" id="deletefeaturebtn" class="btn btn-danger deletefeaturebtn"><i
                                            class="fa fa-trash"></i></button>
                                    <a href="#${data.data.title }"><button
                                        data-id="${data.data.id}" class="btn btn-primary updfeaturebtn" id=""><i
                                                class="fas fa-edit"></i></button></a>
                                    {{-- POPUP --}}
                                    <div id="${data.data.title }" class="popup-container">
                                        <div class="popup-content">
                                            <a href="#" class="close">&times;</a>
                                            <form
                                                method="post" enctype="multipart/form-data"
                                                id="post-form" data-id="cid">
                                                <input type="hidden" id="cid"
                                                    class="cid" value="${data.data.id }"
                                                    name="cid">
                                                @csrf
                                                <input type="hidden" name="slug" class="slug"
                                                    value="${data.data.slug ?? '' }">
                                                <div class="card p-2">
                                                    <h3>UPDATE FEATURE</h3>
                                                    <div class="row">
                                                        <div class="col-lg-3">
                                                            <label for=""
                                                                class="text-dark"> Title
                                                            </label>
                                                            <input type="text" name="title"
                                                                id="updatetitle" class="form-control updatetitle"
                                                                value="${data.data.title ?? '' }"
                                                                required>
                                                        </div>
                                                        <div class="col-lg-6">
                                                            <label for=""
                                                                class="text-dark"> Desc
                                                            </label>
                                                            <textarea name="desc" id="updatedesc" class="form-control updatedesc editor">${data.data.desc ?? '' }</textarea>
                                                        </div>
                                                        <div class="col-lg-3">
                                                            <label for=""
                                                                class="text-dark"> Icon
                                                            </label>
                                                            <input type="text" name="icon"
                                                            id="updateicon" class="form-control updateicon"
                                                                value='${cleanedValue}'>
                                                            <a href="https://fontawesome.com/icons"
                                                                target="_blank">View Icon List</a>
                                                        </div>
                                                        <div class="col-lg-5">
                                                            <button id="updatefeaturebtn" data-id="${data.data.id }"  class="btn btn-primary mt-3 updatefeaturebtn">Update</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                    {{-- End popup --}}
                                </div>
                                <div class="card-body">
                                    <h4 class="text-center">${data.data.icon }</h4>
                                    <h3>${data.data.title ?? '' }</h3>
                                    <p>${data.data.desc ?? '' }</p>
                                </div>
                            </div>
                        </div>
                        `);
                        $('.featuretitle').val('');
                        $('.featuredesc').val('');
                        $('.featureicon').val('')
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            })
        })
        //delete Feature ajax
        $(document).on('click', '.deletefeaturebtn', function(event) {
            event.preventDefault();
            var id = $(this).data('id');
            var slug = $(this).data('slug');
            var card = $(this).closest('.col-lg-3');
            $.ajax({
                type: "GET",
                url: "{{ url('admin/mailserver/delete-feature') }}/" + id + '/' + slug,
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
        //update Feature ajax
        $(document).on('click', '.updatefeaturebtn', function(event) {
            event.preventDefault();
            var popupContent = $(this).closest('.popup-content');
            var updateId = popupContent.find('.cid').val();
            var title = popupContent.find('.updatetitle').val();
            var desc = popupContent.find('.updatedesc').val();
            var icon = popupContent.find('.updateicon').val();
            var slug = popupContent.find('.slug').val();
            $.ajax({
                type: "POST",
                url: "{{ url('admin/mailserver/add-feature') }}",
                data: {
                    "_token": "{{ csrf_token() }}",
                    cid: updateId,
                    title: title,
                    desc: desc,
                    icon: icon,
                    slug: slug,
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
                        var updatedCard = $('.showfeature').find('[data-id="' + updateId +
                            '"]').closest('.col-lg-3');
                        updatedCard.find('.card-body h4').html(data.data.icon);
                        updatedCard.find('.card-body h3').text(data.data.title);
                        updatedCard.find('.card-body p').text(data.data.desc);
                        popupContent.closest('.popup-container').hide();
                        // var popupContainer = $('#' + updateId);
                        //  popupContainer.removeAttr('style');
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            })
        });
    });

    //ADVANTAGES ajax
    $(document).ready(function() {
        //update ADVANTAGES title ajax
        $("#updateAdvantagesForm").submit(function(e) {
            e.preventDefault();
            var formData = new FormData(this);
            $.ajax({
                type: "POST",
                url: "{{ url('admin/mailserver/update-advantage-heading') }}",
                data: formData,
                dataType: "json",
                processData: false,
                contentType: false,
                success: function(data) {
                    if (data.success) {
                        // window.location.hash = '';
                        Swal.fire({
                            title: "",
                            text: data.message,
                            icon: "success"
                        });

                        // Update card content
                        var updatedCard = $('#advantagesdata').closest('.showadvantage');
                        updatedCard.append(`
                        <input type="hidden" name="slug" class="title" value="${data.data.slug}">
                            <label for="" class="text-dark">Default Title</label>
                            <input type="text" name="title" class="form-control title" value="${data.data.advantage_title}">
                            <label for="" class="text-dark">Orange Title</label>
                            <input type="text" name="orange_title" class="form-control orange_title" value="${data.data.advantage_orange_title}">
                            <label for="" class="text-dark"> <b>Sub Title</b> </label>
                            <textarea name="desc" class="form-control desc">${data.data.advantage_desc}</textarea>
                            <button class="btn btn-primary mt-3">Update</button>
                        `);
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            })
        });

        //add ADVANTAGES ajax
        $("#addAdvantageForm").submit(function(e) {
            e.preventDefault();
            var formData = new FormData(this);
            $.ajax({
                type: "POST",
                url: "{{ url('admin/mailserver/add-advantage') }}",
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
                        var imageUrl = '{{ asset('web/images/mailserver/') }}' + '/' + data
                            .data.pic;
                        $('.showadvantage').append(`
                        <div class="col-lg-4">
                            <div class="card shadow showadvantages" id="${data.data.id }">
                                <div class="card-header">
                                    <button data-id="${data.data.id}"  data-slug="${data.data.slug }" id="deleteadvantagebtn" class="btn btn-danger deleteadvantagebtn"><i
                                            class="fa fa-trash"></i></button>
                                    <a href="# ${data.data.title }"><button
                                        data-id="${data.data.id }" class="btn btn-primary updadvantagebtn"><i
                                                class="fas fa-edit"></i></button></a>
                                    {{-- POPUP --}}
                                    <div id=" ${data.data.title }" class="popup-container">
                                        <div class="popup-content">
                                            <a href="#" class="close">&times;</a>
                                            <form id="updateAdvantageForm"
                                                method="post" enctype="multipart/form-data"
                                                id="post-form" data-id="cid">
                                                <input type="hidden" id="cid"
                                                    class="cid" value="${data.data.id }"
                                                    name="cid">
                                                <input type="hidden" id="old_pic"
                                                    class="old_pic" value="${data.data.pic ?? '' }"
                                                    name="old_pic">
                                                @csrf
                                                <input type="hidden" name="slug" class="slug"
                                                    value="${data.data.slug ?? '' }">
                                                <div class="card p-2">
                                                    <h3>UPDATE ADVANTAGES</h3>
                                                    <div class="row">

                                                        <div class="col-lg-6">
                                                            <label for=""
                                                                class="text-dark"> Title
                                                            </label>
                                                            <input type="text" name="title"
                                                                id="updatetitle" class="form-control updatetitle"
                                                                value="${data.data.title }"
                                                                required>
                                                        </div>
                                                        <div class="col-lg-6">
                                                            <label for=""
                                                                class="text-dark"> Upload
                                                                Image </label>
                                                            <input type="file" name="pic"
                                                            id="updatepic" class="form-control updatepic">
                                                            <img src="${imageUrl}"
                                                                alt="#" width="100">
                                                        </div>
                                                        <div class="col-lg-12">
                                                            <label for=""
                                                                class=" text-dark">
                                                                Description </label>
                                                            <textarea name="desc" id="updatedesc" class="form-control updatedesc">${data.data.desc }</textarea>
                                                        </div>

                                                        <div class="col-lg-1">
                                                            <button id="updateadvantagebtn" data-id="${data.data.id }"  class="btn btn-primary mt-3 updateadvantagebtn">Update</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                    {{-- End popup --}}
                                </div>
                                <div class="card-body">
                                    <img src="${imageUrl}"
                                        alt="#" width="100">
                                    <h4 class="text-center"></h4>
                                    <h3>${data.data.title }</h3>
                                    <p class="advantagedesc">${data.data.desc }</p>
                                </div>
                            </div>
                        </div>
                        `);
                        $('.title').val('');
                        $('.desc').val('')
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            })
        })
        //delete ADVANTAGES ajax
        $(document).on('click', '.deleteadvantagebtn', function(event) {
            event.preventDefault();
            var id = $(this).data('id');
            var slug = $(this).data('slug');
            var card = $(this).closest('.col-lg-4');
            $.ajax({
                type: "GET",
                url: "{{ url('admin/mailserver/delete-advantage') }}/" + id + '/' + slug,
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
        //update ADVANTAGES ajax
        $(document).on('click', '.updateadvantagebtn', function(event) {
            event.preventDefault();
            var popupContent = $(this).closest('.popup-container');
            var updateId = popupContent.find('.cid').val();
            // Use correct selector for the form
            var formData = new FormData(popupContent.find('#updateAdvantageForm')[0]);
            var csrfToken = "{{ csrf_token() }}";

            $.ajax({
                type: "POST",
                url: "{{ url('admin/mailserver/add-advantage') }}",
                data: formData,
                dataType: "json",
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                },
                processData: false,
                contentType: false,
                success: function(data) {
                    if (data.success) {
                        // window.location.hash = '';
                        Swal.fire({
                            title: "",
                            text: data.message,
                            icon: "success"
                        });

                        // Update card content
                        var updatedCard = $('.showadvantage').find('[data-id="' + updateId +
                            '"]').closest('.col-lg-4');
                        var imageUrl = '{{ asset('web/images/mailserver/') }}' + '/' + data
                            .data.pic;
                        updatedCard.find('.card-body img').attr('src', imageUrl);
                        updatedCard.find('.card-body h3').text(data.data.title);
                        updatedCard.find('.card-body .advantagedesc').text(data.data.desc);
                        popupContent.closest('.popup-container').hide();
                        // var popupContainer = $('#' + updateId);
                        //  popupContainer.removeAttr('style');
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            })
        });
    });

    //Migration ajax
    $(document).ready(function() {
        $("#addMigrationForm").submit(function(e) {
            e.preventDefault();
            var formData = new FormData(this);
            $.ajax({
                type: "POST",
                url: "{{ url('admin/mailserver/add-mailserver-migration') }}",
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
                        var imageUrl = '{{ asset('web/images/mailserver/') }}' + '/' + data
                            .data.pic;
                        $('.showMigration').append(`
                        <div class="col-lg-3">
                            <div class="card shadow migrationdata" id="${data.data.id }">
                                <div class="card-header">
                                        <button  data-id="${data.data.id}"  data-slug="${data.data.slug}" id="deletemigbtn" class="btn btn-danger deletemigbtn"><i
                                                class="fa fa-trash"></i></button>
                                    <a href="# ${data.data.id }"><button
                                        data-id=" ${data.data.id}" class="btn btn-primary updamigbtn" id=""><i
                                                class="fas fa-edit"></i></button></a>
                                    {{-- POPUP --}}
                                    <div id=" ${data.data.id }" class="popup-container">
                                        <div class="popup-content">
                                            <a href="#" class="close">&times;</a>
                                            <form id="updateMigrationForm"
                                                method="post" enctype="multipart/form-data"
                                                data-id="cid">
                                                <input type="hidden" id="cid"
                                                    class="cid" value="${data.data.id }"
                                                    name="cid">
                                                <input type="hidden" id="old_pic"
                                                    class="old_pic"
                                                    value="${data.data.pic }"
                                                    name="old_pic">
                                                @csrf
                                                <input type="hidden" name="slug" class="slug"
                                                    value="${data.data.slug}">
                                                <div class="card p-2">
                                                    <h3>UPDATE MIGRATION</h3>
                                                    <div class="row">
                                                        <div class="col-lg-6">
                                                            <label for=""
                                                                class="text-dark">Default Title
                                                            </label>
                                                            <input type="text" name="title"
                                                                id="updatetitle" class="form-control updatetitle"
                                                                value="${data.data.title ?? '' }"
                                                                required>
                                                        </div>
                                                        <div class="col-lg-6">
                                                            <label for=""
                                                                class="text-dark">Orange Title
                                                            </label>
                                                            <input type="text"
                                                                name="orange_title"
                                                                id="updatesubtitle" class="form-control updatesubtitle"
                                                                value="${data.data.orange_title ?? '' }"
                                                                required>
                                                        </div>
                                                        <div class="col-lg-6">
                                                            <label for=""
                                                                class="text-dark"> Upload
                                                                Image </label>
                                                            <input type="file" name="pic"
                                                                id="updatepic" class="form-control updatepic">
                                                            <img src="${imageUrl }"
                                                                alt="#" width="100">
                                                        </div>
                                                        <div class="col-lg-6">
                                                            <label for=""
                                                                class=" text-dark">
                                                                Description </label>
                                                            <textarea name="desc" id="updatedesc" class="form-control updatedesc editor">${data.data.desc ?? '' }</textarea>
                                                        </div>
                                                        <div class="col-lg-6">
                                                            <label for=""
                                                                class="text-dark"> Link </label>
                                                            <input type="text" name="link"
                                                                id="updatelink" class="form-control updatelink"
                                                                value="${data.data.link ?? '' }">
                                                        </div>
                                                        <div class="col-lg-1">
                                                            <button id="updatemigbtn" data-id="${data.data.id }"  class="btn btn-primary mt-3 updatemigbtn">Update</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                    {{-- End popup --}}
                                </div>
                                <div class="card-body">
                                    <img src="${imageUrl }"
                                        alt="#" width="100">
                                    <h4 class="text-center"></h4>
                                    <h3>${data.data.title ?? '' }</h3>
                                    <h5>${data.data.orange_title ?? '' }</h5>
                                    <ul>
                                        <li>${data.data.desc ?? '' }</li>
                                    </ul>
                                    <p>${data.data.link ?? '' }</p>
                                </div>
                            </div>
                        </div>
                        `);
                        $('.title').val('');
                        $('.orange_title').val('');
                        $('.desc').val('');
                        $('.link').val('');
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            })
        })
        //delete Migration ajax
        $(document).on('click', '.deletemigbtn', function(event) {
            event.preventDefault();
            var id = $(this).data('id');
            var slug = $(this).data('slug');
            var card = $(this).closest('.col-lg-3');
            $.ajax({
                type: "GET",
                url: "{{ url('admin/mailserver/delete-mailserver-migration') }}/" + id + '/' +
                    slug,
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
        //update Migration ajax
        $(document).on('click', '.updatemigbtn', function(event) {
            event.preventDefault();
            var popupContent = $(this).closest('.popup-container');
            var updateId = popupContent.find('.cid').val();
            // Use correct selector for the form
            var formData = new FormData(popupContent.find('#updateMigrationForm')[0]);
            var csrfToken = "{{ csrf_token() }}";

            $.ajax({
                type: "POST",
                url: "{{ url('admin/mailserver/add-mailserver-migration') }}",
                data: formData,
                dataType: "json",
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                },
                processData: false,
                contentType: false,
                success: function(data) {
                    if (data.success) {
                        // window.location.hash = '';
                        Swal.fire({
                            title: "",
                            text: data.message,
                            icon: "success"
                        });

                        // Update card content
                        var updatedCard = $('.showMigration').find('[data-id= "' +
                            updateId + '"]').closest('.col-lg-3');
                        var imageUrl = '{{ asset('web/images/mailserver/') }}' + '/' + data
                            .data.pic;
                        updatedCard.find('.card-body img').attr('src', imageUrl);
                        updatedCard.find('.card-body h3').text(data.data.title);
                        updatedCard.find('.card-body h5').text(data.data.orange_title);
                        updatedCard.find('.card-body p').text(data.data.link);
                        updatedCard.find('.card-body li').text(data.data.desc);
                        popupContent.closest('.popup-container').hide();
                        // var popupContainer = $('#' + updateId);
                        //  popupContainer.removeAttr('style');
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            })
        });
    });
    // CHAT WITH US ajax
    $(document).ready(function() {
        $("#addChatForm").submit(function(e) {
            e.preventDefault();
            var formData = new FormData(this);
            $.ajax({
                type: "POST",
                url: "{{ url('admin/mailserver/add-chat') }}",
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

                        function escapeHTML(str) {
                            return str.replace(/[&<>"']/g, function(match) {
                                return {
                                    '&': '&amp;',
                                    '<': '&lt;',
                                    '>': '&gt;',
                                    '"': '&quot;',
                                    "'": '&#39;'
                                } [match];
                            });
                        }
                        var listHtml = escapeHTML(data.data.list ?? '');
                        $('.showchat').append(`
                        <div class="col-lg-4">
                            <div class="card shadow chatdata" id="${data.data.id}">
                                <div class="card-header">
                                        <button data-id="${data.data.id}" data-slug="${data.data.slug}" id="deletechatbtn" class="btn btn-danger deletechatbtn"><i class="fa fa-trash"></i></button>
                                    <a href="# ${data.data.id}">
                                        <button data-id="${data.data.id}" class="btn btn-primary updbtn" id=""><i class="fas fa-edit"></i></button>
                                    </a>
                                </div>
                                <div id=" ${data.data.id}" class="popup-container">
                                    <div class="popup-content">
                                        <a href="#" class="close">&times;</a>
                                        <form id="updateChatForm" id="post-form" data-id="cid" method="post" enctype="multipart/form-data">
                                            <input type="hidden" id="cid" class="cid"
                                                value="${data.data.id}" name="cid">
                                                <input type="hidden" name="slug" value="${data.data.slug}">
                                                @csrf
                                            <div class="card p-2">
                                                <h3>UPDATE CHAT WITH US CARD</h3>
                                                <div class="row">
                                                    <div class="col-lg-6">
                                                        <label for="" class="text-dark">Title </label>
                                                        <input type="text" name="title" id="updatetitle" class="form-control updatetitle" value="${data.data.title}">
                                                    </div>

                                                    <div class="col-lg-6"><label for="" class="text-dark">Orange title </label>
                                                        <input type="text" name="orange_title" id="updateorange_title" class="form-control updateorange_title" value="${data.data.orange_title}">
                                                    </div>
                                                    <div class="col-lg-12"><label for="" class="text-dark">   Description </label>
                                                        <textarea name="desc" id="updatedesc" class="form-control updatedesc">${data.data.desc}</textarea>
                                                    </div>
                                                    <div class="col-lg-6"> <label for="" class="text-dark"> List</label>
                                                    <input type="text" name="list"  id="updatelist" class="form-control updatelist" value='${data.data.list}'>
                                                </div>
                                                <div class="col-lg-6">
                                                    <label for="" class="text-dark"> Link For Button 1</label>
                                                    <input type="text" name="link"  id="updatelink" class="form-control updatelink" value="${data.data.link}">
                                                </div>
                                                <div class="col-lg-6">
                                                    <label for="" class="text-dark"> Link For Button 2 </label>
                                                    <input type="text" name="link_one"  id="updatelink_one" class="form-control updatelink_one" value="${data.data.link_one}">
                                                </div>
                                                    <div class="col-lg-2">
                                                        <button id="updatechatbtn" data-id="${data.data.id}"  class="btn btn-primary mt-3 updatechatbtn">Update</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <h3 class="chattitle">Title : ${data.data.title}</h3>
                                    <h3 class="chatsubtitle"> ${data.data.orange_title}</h3>
                                    <p class="chatdesc">${data.data.desc}</p>
                                    <p class="chatlist">${listHtml}</p>
                                    <p class="chatlink">${data.data.link}</p>
                                    <p class="chatlink_one">${data.data.link_one}</p>
                                </div>
                            </div>
                        </div>
                        `);
                        $('.title').val('');
                        $('.desc').val('');
                        $('.orange_title').val('');
                        $('.list').val('');
                        $('.link').val('');
                        $('.link_one').val('');

                    }
                },
                error: function(err) {
                    console.log(err);
                }
            })
        })
        //delete CHAT WITH US ajax
        $(document).on('click', '.deletechatbtn', function(event) {
            event.preventDefault();
            var id = $(this).data('id');
            var slug = $(this).data('slug');
            var card = $(this).closest('.col-lg-4');
            $.ajax({
                type: "GET",
                url: "{{ url('admin/mailserver/delete-feature') }}/" + id + '/' + slug,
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
        //update CHAT WITH US ajax
        $(document).on('click', '.updatechatbtn', function(event) {
            event.preventDefault();
            var popupContent = $(this).closest('.popup-container');
            var updateId = popupContent.find('.cid').val();
            // Use correct selector for the form
            var formData = new FormData(popupContent.find('#updateChatForm')[0]);
            var csrfToken = "{{ csrf_token() }}";

            $.ajax({
                type: "POST",
                url: "{{ url('admin/mailserver/add-chat') }}",
                data: formData,
                dataType: "json",
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                },
                processData: false,
                contentType: false,
                success: function(data) {
                    if (data.success) {
                        // window.location.hash = '';
                        Swal.fire({
                            title: "",
                            text: data.message,
                            icon: "success"
                        });

                        // Update card content
                        var updatedCard = $('.showchat').find('[data-id="' + updateId +
                            '"]').closest('.col-lg-4');
                        updatedCard.find('.card-body .chattitle').html('Title: ' + (data
                            .data.title ?? ''));
                        updatedCard.find('.card-body .chatsubtitle').html((data.data
                            .orange_title ?? ''));
                        updatedCard.find('.card-body .chatdesc').html((data.data.desc ??
                            ''));
                        updatedCard.find('.card-body .chatlist').text(data.data.list);
                        updatedCard.find('.card-body .chatlink').html((data.data.link ??
                            ''));
                        updatedCard.find('.card-body .chatlink_one').html((data.data
                            .link_one ?? ''));

                        popupContent.closest('.popup-container').hide();
                        // var popupContainer = $('#' + updateId);
                        // popupContainer.removeAttr('style');
                    }
                },
                error: function(err) {
                    console.log(err);
                    Swal.fire({
                        title: "",
                        text: "ERROR in Upload",
                        icon: "error"
                    });
                }
            })
        });
    });
</script>
