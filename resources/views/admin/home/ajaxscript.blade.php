<script>
    $(document).ready(function() {
        //add seo ajax
        $(document).on('click', '.addseo', function(event) {
            event.preventDefault();
            $.ajax({
                type: "POST",
                url: "{{ url('admin/homepage/add-seo-card') }}",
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
        })
        //delete ajax
        $(document).on('click', '.deletebtn', function(event) {
            event.preventDefault();
            var id = $(this).data('id');
            var card = $(this).closest('.col-lg-3');
            $.ajax({
                type: "GET",
                url: "{{ url('admin/homepage/delete-feature') }}/" + id,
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
                url: "{{ url('admin/homepage/add-seo-card') }}",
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

        //add CPANEL section ajax
        $(document).on('click', '.addpanelbtn', function(event) {
            event.preventDefault();
            $.ajax({
                type: "POST",
                url: "{{ url('admin/homepage/add-techspec-card') }}",
                data: {
                    "_token": "{{ csrf_token() }}",
                    cid: 0,
                    title: $('.paneltitle').val(),
                    desc: $('.paneldesc').val(),
                },
                success: function(data) {
                    if (data.success) {
                        Swal.fire({
                            title: "",
                            text: data.message,
                            icon: "success"
                        });
                        $('select[name="card_id"]').append(
                            `<option value="${data.data.id}">${data.data.title}</option>`
                        );
                        $('#showpanel').append(`
                        <div class="col-lg-3">
                            <div class="card shadow">
                                <div class="card-header">
                                        <button class="btn btn-danger deletebtn" data-id="${data.data.id}" id="deletebtn"><i class="fa fa-trash"></i></button>
                                     <a href="#${data.data.id}"><button
                                            class="btn btn-primary"><i
                                                class="fas fa-edit"></i></button></a>
                                    <div id="${data.data.id}" class="popup-container">
                                        <div class="popup-content">
                                            <a href="#" class="close">&times;</a>
                                            <form
                                                action="{{ url('admin/homepage/add-techspec-card') }}"
                                                method="post" enctype="multipart/form-data"
                                                id="post-form" data-id="cid">
                                                <input type="hidden" id="cid" class="cid"
                                                     value="${data.data.id}" name="cid">
                                                @csrf
                                                <div class="card p-2">
                                                    <h3>UPDATE PANEL INCLUDE CARD</h3>
                                                    <div class="row">
                                                        <div class="col-lg-6">
                                                            <label for="" class="text-dark">
                                                                Title
                                                            </label>
                                                            <input type="text" id="updatepaneltitle" name="title"
                                                                class="form-control updatepaneltitle"
                                                                value="${data.data.title}"
                                                                required>
                                                        </div>
                                                        <div class="col-lg-6">
                                                            <label for="" class="text-dark">
                                                                Desc
                                                            </label>
                                                            <textarea name="desc" id="updatepaneldesc" class="form-control updatepaneldesc" required>${data.data.desc}</textarea>
                                                        </div>
                                                        <div class="col-lg-2">
                                                            <button class="btn btn-primary mt-3 updatepanel" data-id="${data.data.id}" id="updatepanel">Update</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>

                                </div>
                                <div class="card-body">
                                    <h4 class="text-center"><i class="{{ $cpanel->icon }}"></i></h4>
                                    <h3>${data.data.title}</h3>
                                    <p>${data.data.desc}</p>
                                </div>
                            </div>
                        </div>
                        `);
                        $('.paneltitle').val('');
                        $('.paneldesc').val('');
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            })
        })
        //update panel ajax
        $(document).on('click', '.updatepanel', function(event) {
            event.preventDefault();
            var popupContent = $(this).closest('.popup-content');
            var updateId = popupContent.find('.cid').val();
            var title = popupContent.find('.updatepaneltitle').val();
            var desc = popupContent.find('.updatepaneldesc').val();
            console.log(updateId, title, desc);
            $.ajax({
                type: "POST",
                url: "{{ url('admin/homepage/add-techspec-card') }}",
                data: {
                    "_token": "{{ csrf_token() }}",
                    cid: updateId,
                    title: title,
                    desc: desc,
                },
                success: function(data) {
                    console.log(data);
                    if (data.success) {
                        // window.location.hash = '';
                        Swal.fire({
                            title: "",
                            text: data.message,
                            icon: "success"
                        });
                        // Update card content
                        var updatedCard = $('#showpanel').find('[data-id="' + updateId + '"]').closest('.col-lg-3');
                        updatedCard.find('.card-body h3').text(title);
                        updatedCard.find('.card-body p').text(desc);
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
        //update panel title
        $(document).on('click', '.paneltitlebtn', function(event) {
            event.preventDefault();
            var title = $('.panelmaintitle').val();
            $.ajax({
                type: "POST",
                url: "{{ url('admin/homepage/update-techspec-heading') }}",
                data: {
                    "_token": "{{ csrf_token() }}",
                    title: title,
                },
                success: function(data) {
                    console.log(data);
                    if (data.success) {
                        window.location.hash = '';
                        Swal.fire({
                            title: "",
                            text: data.message,
                            icon: "success"
                        });
                        $('.panelmaintitle').val(title);
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            })
        });

        //add slider ajax
        $("#addSliderForm").submit(function(e) {
            e.preventDefault();
            var formData = new FormData(this);
            $.ajax({
                type: "POST",
                url: "{{ url('admin/homepage/slider') }}",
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
                            .data.pic;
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
                url: "{{ url('admin/homepage/delete-slider') }}/" + id + '/' + slug,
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
                url: "{{ url('admin/homepage/slider') }}",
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
                        // popupContent.closest('.popup-container').hide();
                        var popupContainer = $('#' + updateId);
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
                url: "{{ url('admin/homepage/add-slider-list') }}",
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
                url: "{{ url('admin/homepage/delete-slider-list') }}/" + id,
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
                url: "{{ url('admin/homepage/add-slider-list') }}",
                data: {
                    "_token": "{{ csrf_token() }}",
                    cid: updateId,
                    list: list,
                    title_id: title_id,
                    slug: slug,
                },
                success: function(data) {
                    if (data.success) {
                        window.location.hash = '';
                        Swal.fire({
                            title: "",
                            text: data.message,
                            icon: "success"
                        });

                        // Update card content
                        var updatedCard = $('.showsliderlist-' + title_id).find('[data-id="' + updateId + '"]').closest('.listdata');
                        updatedCard.find('p').text(data.data.list);
                        // popupContent.closest('.popup-container').hide();
                        var popupContainer = $('#' + updateId);
                        //  popupContainer.removeAttr('style');
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            })
        });

        //product title update
        $(document).on('click', '.product_title_btn', function(event) {
            event.preventDefault();
            var title = $('.product_title').val();
            var desc = $('.product_desc').val();

            $.ajax({
                type: "POST",
                url: "{{ url('admin/homepage/update-product-heading') }}",
                data: {
                    "_token": "{{ csrf_token() }}",
                    title: title,
                    desc: desc
                },
                success: function(data) {
                    console.log(data);
                    if (data.success) {
                        window.location.hash = '';
                        Swal.fire({
                            title: "",
                            text: data.message,
                            icon: "success"
                        });
                        $('.product_title').val(title);
                        $('product_desc').val(desc);
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            })
        });
        //insert product ajax
        $(document).on('click', '.submit_product_btn', function(event) {
            event.preventDefault();
            var form = $("#product_add_form")[0];
            var data = new FormData(form);
            $.ajax({
                type: "POST",
                url: "{{ url('admin/homepage/add-product') }}",
                data: data,
                processData: false,
                contentType: false,
                success: function(data) {
                    console.log(data);
                    Swal.fire({
                        title: "",
                        text: data.message,
                        icon: "success"
                    });
                    $('#append_product').append(`
                    <div class="col-lg-4">
                        <div class="card shadow">
                            <div class="card-header">
                                    <button data-id="${data.data.id}" id="delete_product_btn" class="btn btn-danger delete_product_btn">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                <a href="#${data.data.id}"><button class="btn btn-primary"><i class="fas fa-edit"></i></button></a>
                                <div id="${data.data.id}" class="popup-container">
                                    <div class="popup-content">
                                        <a href="#" class="close">&times;</a>
                                        <form  method="post" enctype="multipart/form-data" class="product_update_form" id="post-form" data-id="cid">
                                            <input type="hidden" id="cid" class="cid" value="${data.data.id}" name="cid">
                                            <input type="hidden" id="old_pic" class="old_pic" value="${data.data.id}" name="old_pic">
                                            @csrf
                                            <div class="card p-2">
                                                <h3>UPDATE PRODUCT CARDS</h3>
                                                <div class="row">
                                                    <div class="col-lg-6">
                                                        <label for="" class="text-dark"> Title </label>
                                                        <input type="text" name="title" class="form-control" value="${data.data.title}" required>
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <label for="" class="text-dark"> Redirect Url </label>
                                                        <input type="text" name="weblink" class="form-control" value="${data.data.link}">
                                                    </div>
                                                    <div class="col-lg-8">
                                                        <label for="" class="text-dark"> Select Product Image </label>
                                                        <input type="file" name="pic" class="form-control">
                                                        <img src="{{ asset('web/images/home/') }}/${data.data.pic}" class="product_img" alt="Proudct-pic" width="100" height="100">
                                                    </div>
                                                    <div class="col-lg-2">
                                                        <button class="btn btn-primary mt-3 update_product_btn" data-id="${data.data.id}">Update</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <img src="{{ asset('web/images/home/') }}/${data.data.pic}" class="product_img" alt="Proudct-pic" width="150" height="150">
                                <h3>${data.data.title}</h3>
                                <p>${data.data.link}</p>
                            </div>

                        </div>
                    </div>   
                    `);
                    $('.product_insert_title').val('');
                    $('.product_insert_link').val('');
                    $('.product_insert_pic').val('');

                },
                error: function(err) {
                    console.log(err);
                }
            })
        })
        //delete ajax of offer ,product , whyus , different and WHAT MAKES OUR HOSTING BEST, success, migration,advantage
        $(document).on('click', '.delete_product_btn', function(event) {
            event.preventDefault();
            var id = $(this).data('id');
            var card = $(this).closest('.col-lg-4');
            $.ajax({
                type: "GET",
                url: "{{ url('admin/homepage/delete-image-feature') }}/" + id,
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
        })
        //update product ajax
        $(document).on('click', '.update_product_btn', function(event) {
            event.preventDefault();
            var popupContent = $(this).closest('.popup-content');
            var form = popupContent.find('.product_update_form');
            var updateId = popupContent.find('.cid').val();
            var formData = new FormData(form[0]);

            $.ajax({
                type: "POST",
                url: "{{ url('admin/homepage/add-product') }}",
                data: formData,
                processData: false,
                contentType: false,
                success: function(data) {
                    console.log(data)
                    if (data.success) {
                        // window.location.hash = '';
                        Swal.fire({
                            title: "",
                            text: data.message,
                            icon: "success"
                        });
                        var updatedCard = $('#append_product').find('[data-id="' + updateId + '"]').closest('.col-lg-4');
                        updatedCard.find('.card-body h3').text(data.data.title);
                        updatedCard.find('.card-body p').text(data.data.link);
                        updatedCard.find('.product_img').attr('src', "{{ asset('web/images/home/') }}/" + data.data.pic);
                        popupContent.closest('.popup-container').hide();
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            })
        })

        //we offer change title ajax
        $(document).on('click', '.offer_title_btn', function(event) {
            event.preventDefault();
            var title = $('.offer_title').val();
            var desc = $('.offer_desc').val();
            $.ajax({
                type: "POST",
                url: "{{ url('admin/homepage/update-offer-heading') }}",
                data: {
                    "_token": "{{ csrf_token() }}",
                    title: title,
                    desc: desc
                },
                success: function(data) {
                    // console.log(data);
                    if (data.success) {
                        window.location.hash = '';
                        Swal.fire({
                            title: "",
                            text: data.message,
                            icon: "success"
                        });
                        $('.offer_title').val(title);
                        $('offer_desc').val(desc);
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            })
        })
        //offer insert ajax
        $(document).on('click', '.submit_offer_btn', function(event) {
            event.preventDefault();
            var form = $("#offer_add_form")[0];
            var data = new FormData(form);
            $.ajax({
                type: "POST",
                url: "{{ url('admin/homepage/add-offer-card') }}",
                data: data,
                processData: false,
                contentType: false,
                success: function(data) {
                    Swal.fire({
                        title: "",
                        text: data.message,
                        icon: "success"
                    });
                    $('#offer_append').append(`
                    <div class="col-lg-4">
                        <div class="card shadow">
                            <div class="card-header">
                                    <button data-id="${data.data.id}" class="btn btn-danger delete_product_btn" id="delete_product_btn">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                <a href="#${data.data.id}">
                                    <button class="btn btn-primary">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                </a>
                                <div id="${data.data.id}" class="popup-container">
                                    <div class="popup-content">
                                        <a href="#" class="close">&times;</a>
                                        <form action="" method="post" class="offer_update_form" enctype="multipart/form-data" id="post-form" data-id="cid">
                                            <input type="hidden" id="cid" class="cid" value="${data.data.id}" name="cid">
                                            <input type="hidden" id="old_pic" class="old_pic" value="${data.data.id}" name="old_pic">
                                            @csrf
                                            <div class="card p-2">
                                                <h3>UPDATE OFFER CARD</h3>
                                                <div class="row">
                                                    <div class="col-lg-6">
                                                        <label for="" class="text-dark"> Title
                                                        </label>
                                                        <input type="text" name="title" class="form-control" value="${data.data.title}" required>
                                                        <input type="hidden" id="old_pic" class="old_pic" value="${data.data.pic}" name="old_pic">
                                                    </div>
                                                    <div class="col-lg-5">
                                                        <label for="" class="text-dark"> Description</label>
                                                        <textarea name="desc" class="form-control" required>${data.data.desc}</textarea>
                                                    </div>
                                                    <div class="col-lg-5">
                                                        <label for="" class="text-dark"> Select PNG Image </label>
                                                        <input type="file" name="pic" class="form-control">
                                                        <img src="{{ asset('web/images/home/') }}/${data.data.pic}" class="offer_img" alt="Proudct-pic" width="150" height="150">
                                                    </div>
                                                    <div class="col-lg-1">
                                                        <button data-id="${data.data.id}" class="btn btn-primary mt-3 update_offer_btn">Update</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <img src="{{ asset('web/images/home/') }}/${data.data.pic}" class="offer_img" alt="Proudct-pic" width="150" height="150">
                                <h3>${data.data.title}</h3>
                                <p>${data.data.desc}</p>
                            </div>
                        </div>
                    </div>
                    `)
                    $('.offer_title_insert').val('');
                    $('.offer_desc_insert').val('');
                    $('offer_pic_insert').val('');
                },
                error: function(err) {
                    console.log(err);
                }
            })
        })
        //update offer ajax
        $(document).on('click', '.update_offer_btn', function(event) {
            event.preventDefault();
            var popupContent = $(this).closest('.popup-content');
            var form = popupContent.find('.offer_update_form');
            var updateId = popupContent.find('.cid').val();
            var formData = new FormData(form[0]);

            $.ajax({
                type: "POST",
                url: "{{ url('admin/homepage/add-offer-card') }}",
                data: formData,
                processData: false,
                contentType: false,
                success: function(data) {
                    console.log(data)
                    if (data.success) {
                        // window.location.hash = '';
                        Swal.fire({
                            title: "",
                            text: data.message,
                            icon: "success"
                        });
                        var updatedCard = $('#offer_append').find('[data-id="' + updateId + '"]').closest('.col-lg-4');
                        updatedCard.find('.card-body h3').text(data.data.title);
                        updatedCard.find('.card-body p').text(data.data.desc);
                        updatedCard.find('.offer_img').attr('src', "{{ asset('web/images/home/') }}/" + data.data.pic);
                        popupContent.closest('.popup-container').hide();
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            })
        })

        //why choose vnet change title ajax
        $(document).on('click', '.whyus_title_btn', function(event) {
            event.preventDefault();
            var title = $('.whyus_title').val();
            var desc = $('.whyus_desc').val();
            $.ajax({
                type: "POST",
                url: "{{ url('admin/homepage/update-whyus-heading') }}",
                data: {
                    "_token": "{{ csrf_token() }}",
                    title: title,
                    desc: desc
                },
                success: function(data) {
                    if (data.success) {
                        window.location.hash = '';
                        Swal.fire({
                            title: "",
                            text: data.message,
                            icon: "success"
                        });
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            })
        })
        //insert whyus ajax
        $(document).on('click', '.whyus_submit_btn', function(event) {
            event.preventDefault();
            var form = $("#whyus_submit_form")[0];
            var data = new FormData(form);
            $.ajax({
                type: "POST",
                url: "{{ url('admin/homepage/add-whyus-card') }}",
                data: data,
                processData: false,
                contentType: false,
                success: function(data) {
                    Swal.fire({
                        title: "",
                        text: data.message,
                        icon: "success"
                    });
                    $('#why_us_append').append(`
                    <div class="col-lg-4">
                        <div class="card shadow">
                            <div class="card-header">
                                    <button class="btn btn-danger delete_product_btn"  id="delete_product_btn" data-id="${data.data.id}">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                <a href="#${data.data.id}">
                                    <button class="btn btn-primary">
                                        <i class="fas fa-edit"></i>
                                        </button>
                                    </a>
                                <div id="${data.data.id}" class="popup-container">
                                    <div class="popup-content">
                                        <a href="#" class="close">&times;</a>
                                        <form class="whyus_update_form" method="post" enctype="multipart/form-data" id="post-form" data-id="cid">
                                            <input type="hidden" id="cid" class="cid" value="${data.data.id}" name="cid">
                                            <input type="hidden" id="old_pic" class="old_pic" value="${data.data.pic}" name="old_pic">
                                            @csrf
                                            <div class="card p-2">
                                                <h3>UPDATE WHY CHOOSE VNET?</h3>
                                                <div class="row">
                                                    <div class="col-lg-6">
                                                        <label for="" class="text-dark"> Title
                                                        </label>
                                                        <input type="text" name="title" class="form-control" value="${data.data.title}" required>
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <label for="" class="text-dark"> Select PNG Image </label>
                                                        <input type="file" name="pic" class="form-control">
                                                        <img src="{{ asset('web/images/home/') }}/${data.data.pic}" class="whyus_img" alt="Proudct-pic" width="150" height="150">
                                                    </div>
                                                    <div class="col-lg-1">
                                                        <button data-id="${data.data.id}" class="btn btn-primary mt-3 whyus_update_btn">Update</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <img src="{{ asset('web/images/home/') }}/${data.data.pic}" class="whyus_img" alt="Proudct-pic" width="150" height="150">
                                <h3> ${data.data.title}</h3>
                            </div>
                        </div>
                    </div>
                    `);
                    $('.whyus_insert_title').val('');
                    $('.whyus_insert_pic').val('');
                },
                error: function(err) {
                    console.log(err);
                }
            })
        })
        //update whyus
        $(document).on('click', '.whyus_update_btn', function(event) {
            event.preventDefault();
            var popupContent = $(this).closest('.popup-content');
            var form = popupContent.find('.whyus_update_form');
            var updateId = popupContent.find('.cid').val();
            var formData = new FormData(form[0]);

            $.ajax({
                type: "POST",
                url: "{{ url('admin/homepage/add-whyus-card') }}",
                data: formData,
                processData: false,
                contentType: false,
                success: function(data) {
                    console.log(data)
                    if (data.success) {
                        // window.location.hash = '';
                        Swal.fire({
                            title: "",
                            text: data.message,
                            icon: "success"
                        });
                        var updatedCard = $('#why_us_append').find('[data-id="' + updateId + '"]').closest('.col-lg-4');
                        updatedCard.find('.card-body h3').text(data.data.title);
                        updatedCard.find('.card-body p').text(data.data.desc);
                        updatedCard.find('.whyus_img').attr('src', "{{ asset('web/images/home/') }}/" + data.data.pic);
                        popupContent.closest('.popup-container').hide();
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            })
        })

        //different card title ajax
        $(document).on('click', '.diffrent_title', function(event) {
            event.preventDefault();
            var title = $('.different_title').val();
            var desc = $('.different_desc').val();
            $.ajax({
                type: "POST",
                url: "{{ url('admin/homepage/update-different-heading') }}",
                data: {
                    "_token": "{{ csrf_token() }}",
                    title: title,
                    desc: desc
                },
                success: function(data) {
                    if (data.success) {
                        window.location.hash = '';
                        Swal.fire({
                            title: "",
                            text: data.message,
                            icon: "success"
                        });
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            })
        })
        //insert different card ajax
        $(document).on('click', '.different_submit_btn', function(event) {
            event.preventDefault();
            var form = $("#different_submit_form")[0];
            var data = new FormData(form);
            $.ajax({
                type: "POST",
                url: "{{ url('admin/homepage/add-different-card') }}",
                data: data,
                processData: false,
                contentType: false,
                success: function(data) {
                    Swal.fire({
                        title: "",
                        text: data.message,
                        icon: "success"
                    });
                    $('#different_append').append(`
                    <div class="col-lg-4">
                        <div class="card shadow">
                            <div class="card-header">
                                    <button class="btn btn-danger delete_product_btn" id="delete_product_btn" data-id="${data.data.id}">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                <a href="#${data.data.id}">
                                    <button class="btn btn-primary">
                                        <i class="fas fa-edit"></i>
                                        </button>
                                    </a>
                                <div id="${data.data.id}" class="popup-container">
                                    <div class="popup-content">
                                        <a href="#" class="close">&times;</a>
                                        <form class="different_update_form" method="post" enctype="multipart/form-data" id="post-form" data-id="cid">
                                            <input type="hidden" id="cid" class="cid" value="${data.data.id}" name="cid">
                                            <input type="hidden" id="old_pic" class="old_pic" value="${data.data.id}" name="old_pic">
                                            @csrf
                                            <div class="card p-2">
                                                <h3>UPDATE DIFFERENT CARD</h3>
                                                <div class="row">
                                                    <div class="col-lg-6">
                                                        <label for="" class="text-dark"> Title </label>
                                                        <input type="text" name="title" class="form-control" value="${data.data.title}" required>
                                                        <input type="hidden" id="old_pic" class="old_pic" value="${data.data.pic}" name="old_pic">
                                                    </div>
                                                    <div class="col-lg-5">
                                                        <label for="" class="text-dark"> Description</label>
                                                        <textarea name="desc" class="form-control" required>${data.data.desc}</textarea>
                                                    </div>
                                                    <div class="col-lg-5">
                                                        <label for="" class="text-dark"> Select Image </label>
                                                        <input type="file" name="pic" class="form-control">
                                                        <img src="{{ asset('web/images/home/') }}/${data.data.pic}" class="different_img" alt="Proudct-pic" width="150" height="150">
                                                    </div>
                                                    <div class="col-lg-1">
                                                        <button data-id="${data.data.id}" class="btn btn-primary mt-3 different_update_btn">Update</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <img src="{{ asset('web/images/home/') }}/${data.data.pic}" class="different_img" alt="Proudct-pic" width="150" height="150">
                                <h3>${data.data.title}</h3>
                                <p>${data.data.desc}</p>
                            </div>

                        </div>
                    </div>
                    `);
                    $('.different_title_insert').val('');
                    $('.different_desc_insert').val('');
                    $('.different_pic_insert').val('');
                },
                error: function(err) {
                    console.log(err);
                }
            })
        })
        //update btn
        $(document).on('click', '.different_update_btn', function(event) {
            event.preventDefault();
            var popupContent = $(this).closest('.popup-content');
            var form = popupContent.find('.different_update_form');
            var updateId = popupContent.find('.cid').val();
            var formData = new FormData(form[0]);

            $.ajax({
                type: "POST",
                url: "{{ url('admin/homepage/add-different-card') }}",
                data: formData,
                processData: false,
                contentType: false,
                success: function(data) {
                    console.log(data)
                    if (data.success) {
                        // window.location.hash = '';
                        Swal.fire({
                            title: "",
                            text: data.message,
                            icon: "success"
                        });
                        var updatedCard = $('#different_append').find('[data-id="' + updateId + '"]').closest('.col-lg-4');
                        updatedCard.find('.card-body h3').text(data.data.title);
                        updatedCard.find('.card-body p').text(data.data.desc);
                        updatedCard.find('.different_img').attr('src', "{{ asset('web/images/home/') }}/" + data.data.pic);
                        popupContent.closest('.popup-container').hide();
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            })
        })

        //WHAT MAKES OUR HOSTING BEST title ajax
        $(document).on('click', '.hosting_title_btn', function(event) {
            event.preventDefault();
            var title = $('.hosting_title').val();
            var desc = $('.hosting_desc').val();
            $.ajax({
                type: "POST",
                url: "{{ url('admin/homepage/update-addon-heading') }}",
                data: {
                    "_token": "{{ csrf_token() }}",
                    title: title,
                    desc: desc
                },
                success: function(data) {
                    if (data.success) {
                        window.location.hash = '';
                        Swal.fire({
                            title: "",
                            text: data.message,
                            icon: "success"
                        });
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            })
        })
        //insert ajax
        $(document).on('click', '.hosting_insert_btn', function(event) {
            event.preventDefault();
            var form = $("#hosting_submit_form")[0];
            var data = new FormData(form);
            $.ajax({
                type: "POST",
                url: "{{ url('admin/homepage/add-addon-card') }}",
                data: data,
                processData: false,
                contentType: false,
                success: function(data) {
                    Swal.fire({
                        title: "",
                        text: data.message,
                        icon: "success"
                    });
                    $('#wmohb_append').append(`
                    <div class="col-lg-4">
                        <div class="card shadow">
                            <div class="card-header">
                                    <button data-id="${data.data.id}" class="btn btn-danger delete_product_btn">
                                        <i class="fa fa-trash "></i>
                                    </button>
                                <a href="#${data.data.id}">
                                    <button class="btn btn-primary">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                </a>
                                <div id="${data.data.id}" class="popup-container">
                                    <div class="popup-content">
                                        <a href="#" class="close">&times;</a>
                                        <form action="{{ url('admin/homepage/add-addon-card') }}" class="wmohb_update_form" method="post" enctype="multipart/form-data" id="post-form" data-id="cid">
                                            <input type="hidden" id="cid" class="cid" value="${data.data.id}" name="cid">
                                            <input type="hidden" id="old_pic" class="old_pic" value="${data.data.pic}" name="old_pic">
                                            @csrf
                                            <div class="card p-2">
                                                <h3>UPDATE WHAT MAKES OUR HOSTING BEST?</h3>
                                                <div class="row">
                                                    <div class="col-lg-6">
                                                        <label for="" class="text-dark"> Title </label>
                                                        <input type="text" name="title" class="form-control" value="${data.data.title}" required>
                                                    </div>
                                                    <div class="col-lg-5">
                                                        <label for="" class="text-dark"> Description</label>
                                                        <textarea name="desc" class="form-control" required> ${data.data.desc} </textarea>
                                                    </div>
                                                    <div class="col-lg-5">
                                                        <label for="" class="text-dark"> Select PNG Image </label>
                                                        <input type="file" name="pic" class="form-control">
                                                        <img src="{{ asset('web/images/home/') }}/${data.data.pic}" class="addon_img" alt="Proudct-pic" width="100" height="100">
                                                    </div>
                                                    <div class="col-lg-1">
                                                        <button data-id="${data.data.id}" class="btn btn-primary mt-3 hostnig_update_btn">Update</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <img src="{{ asset('web/images/home/') }}/${data.data.pic}" class="addon_img" alt="Proudct-pic" width="150" height="150">
                                <h3>${data.data.title}</h3>
                                <p>${data.data.desc}</p>
                            </div>

                        </div>
                    </div>
                    `);
                    $('.addon_title').val('');
                    $('.addon_desc').val('');
                    $('.addon_pic').val('');
                },
                error: function(err) {
                    console.log(err);
                }
            })
        })
        //update ajax
        $(document).on('click', '.hostnig_update_btn', function(event) {
            event.preventDefault();
            var popupContent = $(this).closest('.popup-content');
            var form = popupContent.find('.wmohb_update_form');
            var updateId = popupContent.find('.cid').val();
            var formData = new FormData(form[0]);
            $.ajax({
                type: "POST",
                url: "{{ url('admin/homepage/add-addon-card') }}",
                data: formData,
                processData: false,
                contentType: false,
                success: function(data) {
                    console.log(data)
                    if (data.success) {
                        // window.location.hash = '';
                        Swal.fire({
                            title: "",
                            text: data.message,
                            icon: "success"
                        });
                        var updatedCard = $('#wmohb_append').find('[data-id="' + updateId + '"]').closest('.col-lg-4');
                        updatedCard.find('.card-body h3').text(data.data.title);
                        updatedCard.find('.card-body p').text(data.data.desc);
                        updatedCard.find('.addon_img').attr('src', "{{ asset('web/images/home/') }}/" + data.data.pic);
                        popupContent.closest('.popup-container').hide();
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            })
        })

        //success title ajax
        $(document).on('click', '.success_title_btn', function(event) {
            event.preventDefault();
            var title = $('.success_title').val();
            var desc = $('.success_desc').val();
            $.ajax({
                type: "POST",
                url: "{{ url('admin/homepage/update-success-heading') }}",
                data: {
                    "_token": "{{ csrf_token() }}",
                    title: title,
                    desc: desc
                },
                success: function(data) {
                    if (data.success) {
                        window.location.hash = '';
                        Swal.fire({
                            title: "",
                            text: data.message,
                            icon: "success"
                        });
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            })
        })
        //success insert ajax
        $(document).on('click', '.success_insert_btn', function(event) {
            event.preventDefault();
            var form = $("#success_submit_form")[0];
            var data = new FormData(form);
            $.ajax({
                type: "POST",
                url: "{{ url('admin/homepage/add-success-card') }}",
                data: data,
                processData: false,
                contentType: false,
                success: function(data) {
                    Swal.fire({
                        title: "",
                        text: data.message,
                        icon: "success"
                    });
                    $('#success_append').append(`
                    <div class="col-lg-4">
                        <div class="card shadow">
                            <div class="card-header">                                                
                                    <button data-id="${data.data.id}" class="btn btn-danger delete_product_btn">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                <a href="#${data.data.id}"><button
                                        class="btn btn-primary"><i
                                            class="fas fa-edit"></i></button></a>
                                <div id="${data.data.id}" class="popup-container">
                                    <div class="popup-content">
                                        <a href="#" class="close">&times;</a>
                                        <form class="success_update_form" method="post" enctype="multipart/form-data" id="post-form" data-id="cid">
                                            <input type="hidden" id="cid" class="cid" value="${data.data.id}" name="cid">
                                            <input type="hidden" id="old_pic" class="old_pic" value="${data.data.pic}" name="old_pic">
                                            @csrf
                                            <div class="card p-2">
                                                <h3>UPDATE SUCCESS</h3>
                                                <div class="row">
                                                    <div class="col-lg-6">
                                                        <label for="" class="text-dark"> Title </label>
                                                        <input type="text" name="title" class="form-control" value="${data.data.title}" required>
                                                    </div>
                                                    <div class="col-lg-5">
                                                        <label for="" class="text-dark"> Description </label>
                                                        <textarea name="desc" class="form-control">${data.data.desc}</textarea>
                                                    </div>
                                                    <div class="col-lg-5">
                                                        <label for="" class="text-dark"> Select Image </label>
                                                        <input type="file" name="pic" class="form-control">
                                                        <img src="{{ asset('web/images/home/') }}/${data.data.pic}" class="success_img" alt="Proudct-pic" width="100" height="100">
                                                    </div>
                                                    <div class="col-lg-1">
                                                        <button data-id="${data.data.id}" class="btn btn-primary mt-3 success_update_btn">Update</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <img src="{{ asset('web/images/home/') }}/${data.data.pic}" class="success_img" alt="Proudct-pic" width="150" height="150">
                                <h3>${data.data.title}</h3>
                                <p>${data.data.desc}</p>
                            </div>

                        </div>
                    </div>
                    `);
                },
                error: function(err) {
                    console.log(err);
                }
            })
        })
        //success card update ajax
        $(document).on('click', '.success_update_btn', function(event) {
            event.preventDefault();
            var popupContent = $(this).closest('.popup-content');
            var form = popupContent.find('.success_update_form');
            var updateId = popupContent.find('.cid').val();
            var formData = new FormData(form[0]);

            $.ajax({
                type: "POST",
                url: "{{ url('admin/homepage/add-success-card') }}",
                data: formData,
                processData: false,
                contentType: false,
                success: function(data) {
                    console.log(data)
                    if (data.success) {
                        // window.location.hash = '';
                        Swal.fire({
                            title: "",
                            text: data.message,
                            icon: "success"
                        });
                        var updatedCard = $('#success_append').find('[data-id="' + updateId + '"]').closest('.col-lg-4');
                        updatedCard.find('.card-body h3').text(data.data.title);
                        updatedCard.find('.card-body p').text(data.data.desc);
                        updatedCard.find('.success_img').attr('src', "{{ asset('web/images/home/') }}/" + data.data.pic);
                        popupContent.closest('.popup-container').hide();
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            })
        })

        //insert migeration ajax
        $(document).on('click', '.migration_insert_btn', function(event) {
            event.preventDefault();
            var form = $("#migration_submit_form")[0];
            var data = new FormData(form);
            $.ajax({
                type: "POST",
                url: "{{ url('admin/homepage/add-migration-card') }}",
                data: data,
                processData: false,
                contentType: false,
                success: function(data) {
                    Swal.fire({
                        title: "",
                        text: data.message,
                        icon: "success"
                    });
                    $('.mig_title_insert').val('');
                    $('.mig_desc_insert').val('');
                    $('.mig_pic_link').val('');
                    $('.mig_link_desc').val('');
                    $('#migration_append').append(`
                    <div class="col-lg-4">
                        <div class="card shadow">
                            <div class="card-header">
                                    <button data-id="${data.data.id}" class="btn btn-danger delete_product_btn">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                <a href="#${data.data.id}">
                                <button class="btn btn-primary">
                                    <i class="fas fa-edit"></i>
                                </button>
                            </a>
                                <div id="${data.data.id}" class="popup-container">
                                    <div class="popup-content">
                                        <a href="#" class="close">&times;</a>
                                        <form action="{{ url('admin/homepage/add-migration-card') }}" class="migration_update_form" method="post" enctype="multipart/form-data" id="post-form" data-id="cid">
                                            <input type="hidden" id="cid" class="cid" value="${data.data.id}" name="cid">
                                            <input type="hidden" id="old_pic" class="old_pic" value="${data.data.id}" name="old_pic">
                                            @csrf
                                            <div class="card p-2">
                                                <h3>UPDATE MIGRATION</h3>
                                                <div class="row">
                                                    <div class="col-lg-6">
                                                        <label for="" class="text-dark"> Title </label>
                                                        <input type="text" name="title" class="form-control" value="${data.data.title}" required>
                                                        <input type="hidden" id="old_pic" class="old_pic" value="${data.data.pic}" name="old_pic">
                                                    </div>
                                                    <div class="col-lg-5">
                                                        <label for="" class="text-dark"> Description</label>
                                                        <textarea name="desc" class="form-control" required>${data.data.desc}</textarea>
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <label for="" class="text-dark">Button Link</label>
                                                        <input type="text" name="link" class="form-control" value="${data.data.link}">
                                                    </div>
                                                    <div class="col-lg-5">
                                                        <label for="" class="text-dark"> Select PNG Image </label>
                                                        <input type="file" name="pic" class="form-control">
                                                        <img src="{{ asset('web/images/home/') }}/${data.data.pic}" class="migration_img" alt="Proudct-pic" width="150" height="150">
                                                    </div>
                                                    <div class="col-lg-1">
                                                        <button data-id="${data.data.id}" class="btn btn-primary mt-3 migration_update_btn">Update</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <img src="{{ asset('web/images/home/') }}/${data.data.pic}" class="migration_img" alt="" width="150" height="150">
                                <h3>${data.data.title}</h3>
                                <p class="mig_des">${data.data.desc}</p>
                                <p class="mig_link">${data.data.link}</p>
                            </div>
                        </div>
                    </div>
                    `);
                },
                error: function(err) {
                    console.log(err);
                }
            })
        })
        //update migration ajax
        $(document).on('click', '.migration_update_btn', function(event) {
            event.preventDefault();
            var popupContent = $(this).closest('.popup-content');
            var form = popupContent.find('.migration_update_form');
            var updateId = popupContent.find('.cid').val();
            var formData = new FormData(form[0]);
            $.ajax({
                type: "POST",
                url: "{{ url('admin/homepage/add-migration-card') }}",
                data: formData,
                processData: false,
                contentType: false,
                success: function(data) {
                    console.log(data)
                    if (data.success) {
                        // window.location.hash = '';
                        Swal.fire({
                            title: "",
                            text: data.message,
                            icon: "success"
                        });
                        var updatedCard = $('#migration_append').find('[data-id="' + updateId + '"]').closest('.col-lg-4');
                        updatedCard.find('.card-body h3').text(data.data.title);
                        updatedCard.find('.mig_des').text(data.data.desc);
                        updatedCard.find('.mig_link').text(data.data.link);
                        updatedCard.find('.migration_img').attr('src', "{{ asset('web/images/home/') }}/" + data.data.pic);
                        popupContent.closest('.popup-container').hide();
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            })
        })

        //advantage title update ajax
        $(document).on('click', '.advantage_title_btn', function(event) {
            event.preventDefault();
            var title = $('.advantage_title').val();
            var desc = $('.advantage_desc').val();
            $.ajax({
                type: "POST",
                url: "{{ url('admin/homepage/update-advantage-heading') }}",
                data: {
                    "_token": "{{ csrf_token() }}",
                    title: title,
                    desc: desc
                },
                success: function(data) {
                    if (data.success) {
                        window.location.hash = '';
                        Swal.fire({
                            title: "",
                            text: data.message,
                            icon: "success"
                        });
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            })
        })
        //advantage insert ajax
        $(document).on('click', '.advantage_insert_btn', function(event) {
            event.preventDefault();
            var form = $("#advantage_submit_form")[0];
            var data = new FormData(form);
            $.ajax({
                type: "POST",
                url: "{{ url('admin/homepage/add-advantage-card') }}",
                data: data,
                processData: false,
                contentType: false,
                success: function(data) {
                    Swal.fire({
                        title: "",
                        text: data.message,
                        icon: "success"
                    });
                    $('#advantage_append').append(`
                    <div class="col-lg-4">
                        <div class="card shadow">
                            <div class="card-header">
                                    <button data-id="${data.data.id}" class="btn btn-danger delete_product_btn">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                <a href="#${data.data.id}">
                                    <button class="btn btn-primary">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                </a>
                                <div id="${data.data.id}" class="popup-container">
                                    <div class="popup-content">
                                        <a href="#" class="close">&times;</a>
                                        <form class="advantage_update_form" method="post" enctype="multipart/form-data" id="post-form" data-id="cid">
                                            <input type="hidden" id="cid" class="cid" value="${data.data.id}" name="cid">
                                            <input type="hidden" id="old_pic" class="old_pic" value="${data.data.pic}" name="old_pic">
                                            @csrf
                                            <div class="card p-2">
                                                <h3>UPDATE ADVANTAGE</h3>
                                                <div class="row">
                                                    <div class="col-lg-6">
                                                        <label for="" class="text-dark"> Title </label>
                                                        <input type="text" name="title" class="form-control" value="${data.data.title}" required>
                                                    </div>
                                                    <div class="col-lg-5">
                                                        <label for="" class="text-dark"> Description </label>
                                                        <textarea name="desc" class="form-control">${data.data.desc}</textarea>
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <a href="https://fontawesome.com/icons" target="_blank">View Icon List</a>
                                                        <label for="" class="text-dark"> Icon </label>
                                                        <input type="text" name="icon" class="form-control" value="${data.data.icon}">
                                                    </div>
                                                    <div class="col-lg-1">
                                                        <button data-id="${data.data.id}" class="btn btn-primary mt-3 advantage_update_btn">Update</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <h4 class="text-center"><?php echo $item->icon; ?></h4>
                                <h3> ${data.data.title}</h3>
                                <p>${data.data.desc}</p>
                            </div>
                        </div>
                    </div>
                    `);
                },
                error: function(err) {
                    console.log(err);
                }
            })
        })
        //update advantage ajax
        $(document).on('click', '.advantage_update_btn', function(event) {
            event.preventDefault();
            var popupContent = $(this).closest('.popup-content');
            var form = popupContent.find('.advantage_update_form');
            var updateId = popupContent.find('.cid').val();
            var formData = new FormData(form[0]);
            $.ajax({
                type: "POST",
                url: "{{ url('admin/homepage/add-advantage-card') }}",
                data: formData,
                processData: false,
                contentType: false,
                success: function(data) {
                    console.log(data)
                    if (data.success) {
                        // window.location.hash = '';
                        Swal.fire({
                            title: "",
                            text: data.message,
                            icon: "success"
                        });
                        var updatedCard = $('#advantage_append').find('[data-id="' +
                            updateId + '"]').closest('.col-lg-4');
                        updatedCard.find('.card-body h3').text(data.data.title);
                        updatedCard.find('.card-body p').text(data.data.desc);
                        popupContent.closest('.popup-container').hide();
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            })
        })

        //promice title update ajax
        $(document).on('click', '.promise_title_btn', function(event) {
            event.preventDefault();
            var title = $('.promise_title').val();
            var desc = $('.promise_desc').val();
            $.ajax({
                type: "POST",
                url: "{{ url('admin/homepage/update-promise-heading') }}",
                data: {
                    "_token": "{{ csrf_token() }}",
                    title: title,
                    desc: desc
                },
                success: function(data) {
                    if (data.success) {
                        window.location.hash = '';
                        Swal.fire({
                            title: "",
                            text: data.message,
                            icon: "success"
                        });
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            })
        })
        //promice insert ajax
        $(document).on('click', '.promise_insert_btn', function(event) {
            event.preventDefault();
            var form = $("#promise_submit_form")[0];
            var data = new FormData(form);
            $.ajax({
                type: "POST",
                url: "{{ url('admin/homepage/add-promise-card') }}",
                data: data,
                processData: false,
                contentType: false,
                success: function(data) {
                    Swal.fire({
                        title: "",
                        text: data.message,
                        icon: "success"
                    });
                    $('#promise_append').append(`
                    <div class="col-lg-4">
                        <div class="card shadow">
                            <div class="card-header">
                                    <button data-id="${data.data.id}" class="btn btn-danger delete_product_btn">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                <a href="#${data.data.id}">
                                    <button class="btn btn-primary">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                </a>
                                <div id="${data.data.id}" class="popup-container">
                                    <div class="popup-content">
                                        <a href="#" class="close">&times;</a>
                                        <form class="promise_update_form" method="post" enctype="multipart/form-data" id="post-form" data-id="cid">
                                            <input type="hidden" id="cid" class="cid" value="${data.data.id}" name="cid">
                                            <input type="hidden" id="old_pic" class="old_pic" value="${data.data.pic}" name="old_pic">
                                            @csrf
                                            <div class="card p-2">
                                                <h3>UPDATE VNET PROMISE CARD</h3>
                                                <div class="row">
                                                    <div class="col-lg-6">
                                                        <label for="" class="text-dark"> Title </label>
                                                        <input type="text" name="title" class="form-control" value="${data.data.title}" required>
                                                    </div>
                                                    <div class="col-lg-5">
                                                        <label for="" class="text-dark"> Select PNG Image </label>
                                                        <input type="file" name="pic" class="form-control" value="${data.data.pic}">
                                                        <img src="{{ asset('web/images/home/') }}/${data.data.pic}" class="promise_img" alt="Proudct-pic" width="150" height="150">
                                                    </div>
                                                    <div class="col-lg-5">
                                                        <button data-id="${data.data.id}" class="btn btn-primary mt-3 promise_update_btn">Update</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <img src="{{ asset('web/images/home/') }}/${data.data.pic}" class="promise_img" alt="Proudct-pic" width="150" height="150">
                                <h3>${data.data.title}</h3>
                            </div>

                        </div>
                    </div>
                    `)
                    $('.promise_title_insert').val("");
                    $('.promise_pic_insert').val("");
                },
                error: function(err) {
                    console.log(err);
                }
            })
        })
        //promice update ajax
        $(document).on('click', '.promise_update_btn', function(event) {
            event.preventDefault();
            var popupContent = $(this).closest('.popup-content');
            var form = popupContent.find('.promise_update_form');
            var updateId = popupContent.find('.cid').val();
            var formData = new FormData(form[0]);
            $.ajax({
                type: "POST",
                url: "{{ url('admin/homepage/add-promise-card') }}",
                data: formData,
                processData: false,
                contentType: false,
                success: function(data) {
                    console.log(data)
                    if (data.success) {
                        // window.location.hash = '';
                        Swal.fire({
                            title: "",
                            text: data.message,
                            icon: "success"
                        });
                        var updatedCard = $('#promise_append').find('[data-id="' + updateId + '"]').closest('.col-lg-4');
                        updatedCard.find('.card-body h3').text(data.data.title);
                        // updatedCard.find('.card-body p').text(data.data.desc);
                        updatedCard.find('.promise_img').attr('src', "{{ asset('web/images/home/') }}/" + data.data.pic);
                        popupContent.closest('.popup-container').hide();
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            })
        })

        //client title update ajax
        $(document).on('click', '.client_title_btn', function(event) {
            event.preventDefault();
            var title = $('.client_title').val();
            var desc = $('.client_desc').val();
            $.ajax({
                type: "POST",
                url: "{{ url('admin/homepage/update-testimonial-heading') }}",
                data: {
                    "_token": "{{ csrf_token() }}",
                    title: title,
                    desc: desc
                },
                success: function(data) {
                    if (data.success) {
                        // window.location.hash = '';
                        Swal.fire({
                            title: "",
                            text: data.message,
                            icon: "success"
                        });
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            })
        })
        //client insert ajax
        $(document).on('click', '.client_insert_btn', function(event) {
            event.preventDefault();
            var form = $("#client_submit_form")[0];
            var data = new FormData(form);
            $.ajax({
                type: "POST",
                url: "{{ url('admin/homepage/add-testimonial-card') }}",
                data: data,
                processData: false,
                contentType: false,
                success: function(data) {
                    Swal.fire({
                        title: "",
                        text: data.message,
                        icon: "success"
                    });
                    $('#client_append').append(`
                    <div class="col-lg-4">
                        <div class="card shadow">
                            <div class="card-header">
                                    <button data-id="${data.data.id}" class="btn btn-danger delete_product_btn">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                <a href="#${data.data.id}">
                                    <button class="btn btn-primary">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                </a>
                                <div id="${data.data.id}" class="popup-container">
                                    <div class="popup-content">
                                        <a href="#" class="close">&times;</a>
                                        <form action="{{ url('admin/homepage/add-testimonial-card') }}" class="client_update_form" method="post" enctype="multipart/form-data" id="post-form" data-id="cid">
                                            <input type="hidden" id="cid" class="cid" value="${data.data.id}" name="cid">
                                            <input type="hidden" id="old_pic" class="old_pic" value="${data.data.pic}" name="old_pic">
                                            @csrf
                                            <div class="card p-2">
                                                <h3>UPDATE WHAT OUR CLIENTS SAY ABOUT US CARD</h3>
                                                <div class="row">
                                                    <div class="col-lg-6">
                                                        <label for="" class="text-dark"> Client Name </label>
                                                        <input type="text" name="title" class="form-control" value="${data.data.title}" required>
                                                    </div>
                                                    <div class="col-lg-5">
                                                        <label for="" class="text-dark"> Client Review </label>
                                                        <textarea name="desc" class="form-control" required>${data.data.desc}</textarea>
                                                    </div>
                                                    <div class="col-lg-5">
                                                        <label for="" class="text-dark"> Select Company Logo Image </label>
                                                        <input type="file" name="pic" class="form-control">
                                                        <img src="{{ asset('web/images/home/') }}/${data.data.pic}" class="client_img" alt="Proudct-pic" width="100" height="100">
                                                    </div>
                                                    <div class="col-lg-1">
                                                        <button data-id="${data.data.id}" class="btn btn-primary mt-3 client_update_btn">Update</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <img src="{{ asset('web/images/home/') }}/${data.data.pic}" class="client_img" alt="Proudct-pic" width="150" height="150">
                                <h3>${data.data.title}</h3>
                                <p>${data.data.desc}</p>
                            </div>

                        </div>
                    </div>
                    `);
                },
                error: function(err) {
                    console.log(err);
                }
            })
        })
        //client update ajax
        $(document).on('click', '.client_update_btn', function(event) {
            event.preventDefault();
            var popupContent = $(this).closest('.popup-content');
            var form = popupContent.find('.client_update_form');
            var updateId = popupContent.find('.cid').val();
            var formData = new FormData(form[0]);
            $.ajax({
                type: "POST",
                url: "{{ url('admin/homepage/add-testimonial-card') }}",
                data: formData,
                processData: false,
                contentType: false,
                success: function(data) {
                    console.log(data)
                    if (data.success) {
                        // window.location.hash = '';
                        Swal.fire({
                            title: "",
                            text: data.message,
                            icon: "success"
                        });
                        var updatedCard = $('#client_append').find('[data-id="' + updateId + '"]').closest('.col-lg-4');
                        updatedCard.find('.card-body h3').text(data.data.title);
                        updatedCard.find('.card-body p').text(data.data.desc);
                        updatedCard.find('.client_img').attr('src', "{{ asset('web/images/home/') }}/" + data.data.pic);
                        popupContent.closest('.popup-container').hide();
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            })
        })

        //genral faq title ajax
        $(document).on('click', '.genral_faq_title', function(event) {
            event.preventDefault();
            var form = $("#genral_faq_form")[0];
            var formdata = new FormData(form);
            $.ajax({
                type: "POST",
                url: "{{ url('admin/homepage/update-generalfaq-heading') }}",
                data: formdata,
                processData: false,
                contentType: false,
                success: function(data) {
                    Swal.fire({
                        title: "",
                        text: data.message,
                        icon: "success"
                    });
                    var newImageUrl = "{{ asset('web/images/home/') }}" + "/" + data.data
                        .general_faq_img;
                    $("#genral_faq_form img").attr("src", newImageUrl);
                },
                error: function(err) {
                    console.log(err);
                }
            })
        })
        //insert genral faq ajax
        $(document).on('click', '.genral_faq_insert_btn', function(event) {
            event.preventDefault();
            const question = $('.genral_question').val();
            const answer = $('.genral_answer').val();
            $.ajax({
                type: "POST",
                url: "{{ url('admin/homepage/add-generalfaq-card') }}",
                data: {
                    "_token": "{{ csrf_token() }}",
                    cid: 0,
                    title: question,
                    desc: answer
                },
                success: function(data) {
                    Swal.fire({
                        title: "",
                        text: data.message,
                        icon: "success"
                    });
                    $('.genral_question').val("");
                    $('.genral_answer').val("");
                    $('#genral_faq_append').append(`
                    <div class="col-lg-3">
                        <div class="card shadow">
                            <div class="card-header">
                                    <button data-id="${data.data.id}" class="btn btn-danger deletebtn">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                    <a href="#${data.data.id}">
                                        <button class="btn btn-primary">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                </a>
                                <div id="${data.data.id}" class="popup-container">
                                    <div class="popup-content">
                                        <a href="#" class="close">&times;</a>
                                            <form id="post-form" data-id="cid" method="post" enctype="multipart/form-data">
                                            <input type="hidden" id="cid" class="cid" value="${data.data.id}" name="cid">
                                            @csrf
                                            <div class="card p-2">
                                                <h3>UPDATE GENERAL FAQ</h3>
                                                <div class="row">
                                                    <div class="col-lg-6">
                                                        <label for="" class="text-dark"> Question </label>
                                                        <input type="text" name="title" class="form-control genral_faq_title_update" value="${data.data.title}" required>
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <label for="" class="text-dark"> Answer </label>
                                                        <textarea name="desc" class="form-control genral_faq_title_description" required>${data.data.desc}</textarea>
                                                    </div>
                                                    <div class="col-lg-2">
                                                        <button  class="btn btn-primary mt-3 genral_faq_update_btn" data-id="${data.data.id}" >Update</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <h3>${data.data.title}</h3>
                                <p>${data.data.desc}</p>
                            </div>
                        </div>
                    </div>
                    `)
                },
                error: function(err) {
                    console.log(err);
                }
            })
        })
        //update genral faq
        $(document).on('click', '.genral_faq_update_btn', function(event) {
            event.preventDefault();

            var popupContent = $(this).closest('.popup-content');
            var updateId = popupContent.find('.cid').val();
            var title = popupContent.find('.genral_faq_title_update').val();
            var desc = popupContent.find('.genral_faq_description_update').val();

            $.ajax({
                type: "POST",
                url: "{{ route('genral_faq_update') }}",
                data: {
                    "_token": "{{ csrf_token() }}",
                    cid: updateId,
                    title: title,
                    desc: desc,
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
                        var updatedCard = $('.col-lg-3').find('[data-id="' + updateId + '"]').closest('.card');
                        updatedCard.find('.card-body h3').text(title);
                        updatedCard.find('.card-body p').text(desc);
                        // Hide the popup
                        popupContent.closest('.popup-container').hide();

                        var popupContainer = $('#' + updateId);
                        // popupContainer.removeAttr('style');
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            })
        })

        //regaurd faq title update ajax
        $(document).on('click', '.regaurd_faq_title', function(event) {
            event.preventDefault();
            var form = $("#regaurd_faq_form")[0];
            var formdata = new FormData(form);
            $.ajax({
                type: "POST",
                url: "{{ url('admin/homepage/update-reguardfaq-heading') }}",
                data: formdata,
                processData: false,
                contentType: false,
                success: function(data) {
                    Swal.fire({
                        title: "",
                        text: data.message,
                        icon: "success"
                    });
                    var newImageUrl = "{{ asset('web/images/home/') }}" + "/" + data.data
                        .reguard_faq_img;
                    $("#regaurd_faq_form img").attr("src", newImageUrl);
                },
                error: function(err) {
                    console.log(err);
                }
            })
        })
        //regaurd faq insert ajax
        $(document).on('click', '.regaurd_faq_insert_btn', function(event) {
            event.preventDefault();
            const question = $('.regaurd_question').val();
            const answer = $('.regaurd_answer').val();
            $.ajax({
                type: "POST",
                url: "{{ url('admin/homepage/add-reguardfaq-card') }}",
                data: {
                    "_token": "{{ csrf_token() }}",
                    cid: 0,
                    title: question,
                    desc: answer
                },
                success: function(data) {
                    Swal.fire({
                        title: "",
                        text: data.message,
                        icon: "success"
                    });
                    $('.regaurd_question').val("");
                    $('.regaurd_answer').val("");
                    $('#reguard_faq_append').append(`
                    <div class="col-lg-3">
                        <div class="card shadow">
                            <div class="card-header">
                                    <button data-id="${data.data.id}" class="btn btn-danger deletebtn">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                <a href="#${data.data.id}"><button
                                        class="btn btn-primary"><i
                                            class="fas fa-edit"></i></button></a>
                                {{-- POPUP --}}
                                <div id="${data.data.id}" class="popup-container">
                                    <div class="popup-content">
                                        <a href="#" class="close">&times;</a>
                                        <form  method="post" enctype="multipart/form-data" id="post-form" data-id="cid">
                                            <input type="hidden" id="cid" class="cid" value="${data.data.id}" name="cid">
                                            @csrf
                                            <div class="card p-2">
                                                <h3>UPDATE REGUARD VNET FAQ</h3>
                                                <div class="row">
                                                    <div class="col-lg-6">
                                                        <label for="" class="text-dark "> Question </label>
                                                        <input type="text" name="title" class="form-control regaurd_faq_title_update" value="${data.data.title}" required>
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <label for="" class="text-dark">Answer </label>
                                                        <textarea name="desc" class="form-control regaurd_faq_description_update" required>${data.data.desc}</textarea>
                                                    </div>
                                                    <div class="col-lg-2">
                                                        <button data-id="${data.data.id}" class="btn btn-primary mt-3 regaurd_faq_update_btn">Update</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <h3>${data.data.title}</h3>
                                <p>${data.data.desc}</p>
                            </div>
                        </div>
                    </div>
                    `);
                },
                error: function(err) {
                    console.log(err);
                }
            })
        })
        //regaurd faq update ajax
        $(document).on('click', '.regaurd_faq_update_btn', function(event) {
            event.preventDefault();

            var popupContent = $(this).closest('.popup-content');
            var updateId = popupContent.find('.cid').val();
            var title = popupContent.find('.regaurd_faq_title_update').val();
            var desc = popupContent.find('.regaurd_faq_description_update').val();
            // console.log(title , desc)
            $.ajax({
                type: "POST",
                url: "{{ url('admin/homepage/add-reguardfaq-card') }}",
                data: {
                    "_token": "{{ csrf_token() }}",
                    cid: updateId,
                    title: title,
                    desc: desc,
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
                        var updatedCard = $('.col-lg-3').find('[data-id="' + updateId + '"]').closest('.card');
                        updatedCard.find('.card-body h3').text(title);
                        updatedCard.find('.card-body p').text(desc);
                        // Hide the popup
                        popupContent.closest('.popup-container').hide();

                        var popupContainer = $('#' + updateId);
                        // popupContainer.removeAttr('style');
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            })
        })

        //support title update ajax
        $(document).on('click', '.support_faq_title', function(event) {
            event.preventDefault();
            var form = $("#support_faq_form")[0];
            var formdata = new FormData(form);
            $.ajax({
                type: "POST",
                url: "{{ url('admin/homepage/update-supportfaq-heading') }}",
                data: formdata,
                processData: false,
                contentType: false,
                success: function(data) {
                    Swal.fire({
                        title: "",
                        text: data.message,
                        icon: "success"
                    });
                    var newImageUrl = "{{ asset('web/images/home/') }}" + "/" + data.data
                        .support_faq_img;
                    $("#support_faq_form img").attr("src", newImageUrl);
                },
                error: function(err) {
                    console.log(err);
                }
            })
        })
        //support faq insert ajax
        $(document).on('click', '.support_faq_insert_btn', function(event) {
            event.preventDefault();
            const question = $('.support_question').val();
            const answer = $('.support_answer').val();
            console.log(question, answer)
            $.ajax({
                type: "POST",
                url: "{{ url('admin/homepage/add-supportfaq-card') }}",
                data: {
                    "_token": "{{ csrf_token() }}",
                    cid: 0,
                    title: question,
                    desc: answer
                },
                success: function(data) {
                    Swal.fire({
                        title: "",
                        text: data.message,
                        icon: "success"
                    });
                    $('.support_question').val("");
                    $('.support_answer').val("");
                    $('#support_faq_append').append(`
                    <div class="col-lg-3">
                        <div class="card shadow">
                            <div class="card-header">
                                    <button data-id="${data.data.id}" class="btn btn-danger deletebtn">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                <a href="#${data.data.id}"><button
                                        class="btn btn-primary"><i
                                            class="fas fa-edit"></i></button></a>
                                {{-- POPUP --}}
                                <div id="${data.data.id}" class="popup-container">
                                    <div class="popup-content">
                                        <a href="#" class="close">&times;</a>
                                        <form method="post" enctype="multipart/form-data" id="post-form" data-id="cid">
                                            <input type="hidden" id="cid" class="cid" value="${data.data.id}" name="cid">
                                            @csrf
                                            <div class="card p-2">
                                                <h3>UPDATE SUPPORT FAQ</h3>

                                                <div class="row">

                                                    <div class="col-lg-6">
                                                        <label for="" class="text-dark"> Question </label>
                                                        <input type="text" name="title" class="form-control support_faq_title_update" value="${data.data.title}" required>
                                                    </div>

                                                    <div class="col-lg-6">
                                                        <label for="" class="text-dark"> Answer </label>
                                                        <textarea name="desc" class="form-control support_faq_description_update" required>${data.data.desc}</textarea>
                                                    </div>
                                                    <div class="col-lg-2">
                                                        <button class="btn btn-primary mt-3 support_faq_update_btn" data-id="${data.data.id}">Update</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                                {{-- End popup --}}

                            </div>
                            <div class="card-body">
                                <h3>${data.data.title}</h3>
                                <p>${data.data.desc}</p>
                            </div>
                        </div>
                    </div>
                    `)
                },
                error: function(err) {
                    console.log(err);
                }
            })
        })
        //support faq update ajax
        $(document).on('click', '.support_faq_update_btn', function(event) {
            event.preventDefault();

            var popupContent = $(this).closest('.popup-content');
            var updateId = popupContent.find('.cid').val();
            var title = popupContent.find('.support_faq_title_update').val();
            var desc = popupContent.find('.support_faq_description_update').val();
            // console.log(title , desc)
            $.ajax({
                type: "POST",
                url: "{{ url('admin/homepage/add-supportfaq-card') }}",
                data: {
                    "_token": "{{ csrf_token() }}",
                    cid: updateId,
                    title: title,
                    desc: desc,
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
                        var updatedCard = $('.col-lg-3').find('[data-id="' + updateId + '"]').closest('.card');
                        updatedCard.find('.card-body h3').text(title);
                        updatedCard.find('.card-body p').text(desc);
                        // Hide the popup
                        popupContent.closest('.popup-container').hide();

                        var popupContainer = $('#' + updateId);
                        popupContainer.removeAttr('style');
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            })
        })

        //make money change title ajax
        $(document).on('click', '.money_title_btn', function(event) {
            event.preventDefault();
            let title = $('.money_title').val();
            let desc = $('.money_subtitle').val();
            $.ajax({
                type: "POST",
                url: "{{ url('admin/homepage/update-money-heading') }}",
                data: {
                    "_token": "{{ csrf_token() }}",
                    title: title,
                    desc: desc
                },
                success: function(data) {
                    Swal.fire({
                        title: "",
                        text: data.message,
                        icon: "success"
                    });
                },
                error: function(err) {
                    console.log(err);
                }
            })
        })
        //add money card
        $(document).on('click', '.money_add_btn', function(event) {
            event.preventDefault();
            let title = $('.add_money_title').val();
            let icon = $('.add_money_icon').val();
            let cid = $('.cid').val();
            $.ajax({
                type: "POST",
                url: "{{ url('admin/homepage/add-money-card') }}",
                data: {
                    "_token": "{{ csrf_token() }}",
                    cid: cid,
                    title: title,
                    icon: icon
                },
                success: function(data) {
                    if (data.success) {
                        Swal.fire({
                            title: "",
                            text: data.message,
                            icon: "success"
                        });
                        $('#money_dropdown').append(`
                        <option value="${data.data.id ?? '' }">
                            ${data.data.title ?? '' }
                        </option>
                    `);

                        $('#money_append').append(`
                        <div class="col-lg-3">
                            <div class="card shadow moneylistdata" data-id="${data.data.id}">
                                <div class="card-header">
                                    <button class="btn btn-danger money_delete_btn" data-id="${data.data.id}">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                    <a href="#${data.data.id}">
                                        <button class="btn btn-primary ">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                    </a>
                                    {{-- POPUP --}}
                                    <div id="${data.data.id}" class="popup-container">
                                        <div class="popup-content">
                                            <a href="#" class="close">&times;</a>
                                            <form method="post" data-id="cid">
                                                <input type="hidden" id="cid" class="cid" value="${data.data.id}" name="cid">
                                                @csrf

                                                <div class="card p-2">
                                                    <h3>UPDATE MAKE MONEY TITLE</h3>
                                                    <div class="row">
                                                        <div class="col-lg-8">
                                                            <label for="" class="text-dark ">
                                                                Title
                                                            </label>
                                                            <input type="text" name="title"
                                                                class="form-control update_money_title"
                                                                value="${data.data.title}">
                                                        </div>
                                                        <div class="col-lg-4">
                                                            <label for="" class="text-dark">
                                                                Icon
                                                            </label>
                                                            <input type="text" name="icon"
                                                                class="form-control update_money_icon"
                                                                value="${data.data.icon}">
                                                        </div>
                                                        <div class="col-lg-1">
                                                            <button class="btn btn-primary mt-3 money_update_btn" data-id="${data.data.id}">ADD</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                    {{-- End popup --}}
                                </div>
                                <div class="card-body">
                                    <h4 class="text-center"><?php echo $mon->icon; ?></h4>
                                    <h3>${data.data.title}</h3>
                                    <div class="showmoneylist-${data.data.id}" id="showmoneylist">
                            `);
                        $('.add_money_title').val("");
                        $('.add_money_icon').val("");
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            })
        })
        //delete money card
        $(document).on('click', '.money_delete_btn', function(event) {
            event.preventDefault();
            var id = $(this).data('id');
            var card = $(this).closest('.col-lg-3');
            $.ajax({
                type: "GET",
                url: "{{ url('admin/homepage/delete-money') }}/" + id,
                success: function(data) {
                    if (data.success) {
                        Swal.fire({
                            title: "",
                            text: data.message,
                            icon: "success"
                        });
                        card.remove();
                        $('#money_dropdown option[value="' + id + '"]').remove();
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            });
        })
        //update money card
        $(document).on('click', '.money_update_btn', function(event) {
            event.preventDefault();
            var popupContent = $(this).closest('.popup-content');
            var updateId = popupContent.find('.cid').val();
            var title = popupContent.find('.update_money_title').val();
            var icon = popupContent.find('.update_money_icon').val();
            $.ajax({
                type: "POST",
                url: "{{ url('admin/homepage/add-money-card') }}",
                data: {
                    "_token": "{{ csrf_token() }}",
                    cid: updateId,
                    title: title,
                    icon: icon
                },
                success: function(data) {
                    console.log(data);
                    if (data.success) {
                        // window.location.hash = '';
                        Swal.fire({
                            title: "",
                            text: data.message,
                            icon: "success"
                        });
                        var updatedCard = $('#money_append').find('[data-id="' + updateId + '"]').closest('.col-lg-3');
                        updatedCard.find('.card-body h3').text(title);
                        popupContent.closest('.popup-container').hide();
                        $('#money_dropdown option[value="' + updateId + '"]').text(title);
                        // var popupContainer = $('#' + updateId);
                        // popupContainer.removeAttr('style');
                    }
                },
                error: function(err) {
                    console.log(err)
                }
            })
        })
        //insert list
        $(document).on('click', '.money_list_add_btn', function(event){
            event.preventDefault();
            
            // Capture the reference of 'this'
            var $this = $(this);
            var form = $("#money_submitlist_form")[0];
            var data = new FormData(form);
            
            $.ajax({
                type: "POST",
                url: "{{ url('admin/homepage/add-money-list') }}",
                data: data,
                processData: false,
                contentType: false,
                success: function(data) {
                    var moneylistdata = $this.parents('#collapseMoney').find('.moneylistdata');
                    var selectedMoneyId = $('#money_dropdown').val();
                    $('.money_list').val('')
                    if (data.success) {
                        Swal.fire({
                            title: "",
                            text: data.message,
                            icon: "success"
                        });
                        moneylistdata.each(function() {
                            var sliderid = $(this).attr('data-id');
                            if (selectedMoneyId === sliderid) {
                                $('.showmoneylist-' + selectedMoneyId).append(`
                                <div class="moneylist">
                                    <p>
                                        ${data.data.list}
                                    </p>
                                            <button class="btn btn-danger deletemoneylistbtn"  data-id="${data.data.id}">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                    <a href="#${data.data.list}"><button
                                            class="btn btn-primary"><i
                                                class="fas fa-edit "></i></button></a>
                                    {{-- POPUP LIST --}}
                                    <div id="${data.data.list}" class="popup-container">
                                        <div class="popup-content">
                                            <a href="#" class="close">&times;</a>
                                            <form class="why_moneyist_update_form"
                                                method="post" enctype="multipart/form-data"
                                                id="post-form" data-id="cid">
                                                <input type="hidden" id="cid"
                                                    class="cid" value="${data.data.id}"
                                                    name="cid">
                                                <input type="hidden" id="title_id"
                                                    class="title_id"
                                                    value="${data.data.title_id}"
                                                    name="title_id">
                                                @csrf

                                                <div class="card p-2">
                                                    <h3>UPDATE MAKE MONEY LIST</h3>
                                                    <div class="row">
                                                        <div class="col-lg-8">
                                                            <label for=""
                                                                class="text-dark">
                                                                list
                                                            </label>
                                                            <input type="text" name="list"
                                                                class="form-control"
                                                                value="${data.data.list}"
                                                                required>
                                                        </div>
                                                        <div class="col-lg-1">
                                                            <button
                                                                class="btn btn-primary mt-3 update_moneyist_btn">Update</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>

                                        </div>
                                    </div>
                                </div>
                                `);
                            }
                        });
                        $('.migratetitle').val('');
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            });
        })
        //delete list
        $(document).on('click', '.deletemoneylistbtn', function(event) {
            event.preventDefault();
            var id = $(this).data('id');
            var card = $(this).closest('.moneylist');
            $.ajax({
                type: "GET",
                url: "{{ url('admin/homepage/delete-money-list') }}/" + id,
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
        //update list
        $(document).on('click','.update_moneyist_btn',function(event){
            event.preventDefault();
            var popupContent = $(this).closest('.popup-content');
            var form = popupContent.find('.why_moneyist_update_form');
            var updateId = popupContent.find('.cid').val();
            var formData = new FormData(form[0]);
            var title_id = popupContent.find('.title_id').val();
            
            $.ajax({
                type: "POST",
                url: "{{url('admin/homepage/add-money-list')}}",
                data: formData,
                processData: false,
                contentType: false,
                success: function(data){
                    console.log(data);
                    if (data.success) {
                        window.location.hash = '';
                        Swal.fire({
                            title: "",
                            text: data.message,
                            icon: "success"
                        });
                        // Update card content
                        var updatedCard = $('.showmoneylist-' + title_id).find('[data-id="' + updateId + '"]').closest('.moneylist');
                        console.log(updatedCard)
                        updatedCard.find('p').text(data.data.list);
                        popupContent.closest('.popup-container').hide();
                        // $('#' + updateId).removeClass('migus_div');
                        popupContent.closest('.popup-container').hide();
                    }
                },
                error: function(err){
                    console.log(err);
                }
            })
        })

        //why migrate us title update ajax
        $(document).on('click','.why_migrate_title_btn', function(event){
            event.preventDefault();
            let title = $('.why_migrate_title').val();
            let subtitle = $('.why_migrate_desc').val();
            $.ajax({
                type: 'POST',
                url: "{{ url('admin/homepage/update-migrateus-heading') }}",
                data:{
                    "_token": "{{ csrf_token() }}",
                    title: title,
                    desc: subtitle
                },
                success: function(data){
                    if(data.success){
                        Swal.fire({
                        title: "",
                        text: data.message,
                        icon: "success"
                    });   
                    }
                },
                error: function(err){
                    console.log(err);
                }
            })
        })
        //add migrate us card
        $(document).on('click','.why_migrate_insert_btn', function(event){
            event.preventDefault();
            var form = $("#why_migrate_submit_form")[0];
            var data = new FormData(form);
            $.ajax({
                type: "POST",
                url: "{{ url('admin/homepage/add-migrateus-card') }}",
                data: data,
                processData: false,
                contentType: false,
                success: function(data) {
                    console.log(data);
                    Swal.fire({
                        title: "",
                        text: data.message,
                        icon: "success"
                    });
                    $('#migration_dropdown').append(`
                        <option value="${data.data.id ?? '' }">
                            ${data.data.title ?? '' }
                        </option>
                    `);
                    $('#whymigrate_append').append(`
                    <div class="col-lg-3">
                        <div class="card shadow migratedata" data-id="${data.data.id}" >
                            <div class="card-header">
                                <button class="btn btn-danger why_migrate_delete_btn" data-id="${data.data.id}">
                                    <i class="fa fa-trash"></i>
                                </button>
                                <a href="#${data.data.id}"><button
                                        class="btn btn-primary"><i
                                            class="fas fa-edit"></i></button></a>
                                {{-- POPUP --}}
                                <div id="${data.data.id}" class="popup-container">
                                        <div class="popup-content">
                                            <a href="#" class="close">&times;</a>
                                            <form
                                                method="post" class="why_migrate_update_form" enctype="multipart/form-data"
                                                data-id="cid">
                                                <input type="hidden" id="cid"
                                                    class="cid" value="${data.data.id}"
                                                    name="cid">
                                                <input type="hidden" id="old_pic"
                                                    class="old_pic" value="${data.data.pic}"
                                                    name="old_pic">
                                                @csrf

                                                <div class="card p-2">
                                                    <h3>UPDATE WHY MIGRATE TO US TITLE</h3>
                                                    <div class="row">
                                                        <div class="col-lg-8">
                                                            <label for="" class="text-dark">
                                                                Title
                                                            </label>
                                                            <input type="text" name="title"
                                                                class="form-control"
                                                                value="${data.data.title}">
                                                        </div>
                                                        <div class="col-lg-8">
                                                            <label for="" class="text-dark">
                                                                Select
                                                                Image </label>
                                                            <input type="file" name="pic"
                                                                class="form-control">
                                                            <img src="{{ asset('web/images/home/') }}/${data.data.pic}"
                                                                alt="Proudct-pic" class="whymigrate_img" width="100"
                                                                height="100">
                                                        </div>
                                                        <div class="col-lg-1">
                                                            <button
                                                                class="btn btn-primary mt-3 why_migrate_update_btn" data-id="${data.data.id}">Update</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                {{-- End popup --}}
                            </div>
                            <div class="card-body">
                                <img src="{{ asset('web/images/home/') }}/${data.data.pic}"
                                class="whymigrate_img" alt="Proudct-pic" width="150" height="150">
                                <h3>${data.data.title}</h3>
                                <div class="showmigratelist-${data.data.id}" id="showmigratelist"></div>
                            </div>
                        </div>
                    </div>
                    `);
                    $('.migrate_title_insert').val("");
                    $('.migrate_pic_insert').val("");
                },
                error: function(err) {
                    console.log(err);
                }
            })
        })
        //delete card
        $(document).on('click','.why_migrate_delete_btn',function(event){
            event.preventDefault();
            var id = $(this).data('id');
            var card = $(this).closest('.col-lg-3');
            $.ajax({
                type: "GET",
                url: "{{ url('admin/homepage/delete-migrateus') }}/" + id,
                success: function(data) {
                    if (data.success) {
                        Swal.fire({
                            title: "",
                            text: data.message,
                            icon: "success"
                        });
                        card.remove();
                        $('#migration_dropdown option[value="' + id + '"]').remove();
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            });
        })
        //update card
        $(document).on('click','.why_migrate_update_btn', function(event){
            event.preventDefault();
            var popupContent = $(this).closest('.popup-content');
            var form = popupContent.find('.why_migrate_update_form');
            var updateId = popupContent.find('.cid').val();
            var formData = new FormData(form[0]);
            $.ajax({
                type: "POST",
                url: "{{ url('admin/homepage/add-migrateus-card') }}",
                data: formData,
                processData: false,
                contentType: false,
                success: function(data) {
                    console.log(data);
                    if (data.success) {
                        // window.location.hash = '';
                        Swal.fire({
                            title: "",
                            text: data.message,
                            icon: "success"
                        });
                        var updatedCard = $('#whymigrate_append').find('[data-id="' + updateId + '"]').closest('.col-lg-3');
                        updatedCard.find('.card-body h3').text(data.data.title);
                        popupContent.closest('.popup-container').hide();
                        $('#migration_dropdown option[value="' + updateId + '"]').text(data.data.title);
                        updatedCard.find('.whymigrate_img').attr('src', "{{ asset('web/images/home/') }}/" + data.data.pic);
                        // var popupContainer = $('#' + updateId);
                        // popupContainer.removeAttr('style');
                    }
                },
                error: function(err) {
                    console.log(err)
                }
            })
        })
        //insert list
        $(document).on('click','.migrate_list_btn', function(event){
            event.preventDefault();
            
            // Capture the reference of 'this'
            var $this = $(this);
            var form = $("#why_migrate_submitlist_form")[0];
            var data = new FormData(form);
            
            $.ajax({
                type: "POST",
                url: "{{ url('admin/homepage/add-migrateus-list') }}",
                data: data,
                processData: false,
                contentType: false,
                success: function(data) {
                    var sliderlistdata = $this.parents('#collapseMigrateus').find('.migratedata');
                    var selectedSliderId = $('#migration_dropdown').val();                    
                    if (data.success) {
                        Swal.fire({
                            title: "",
                            text: data.message,
                            icon: "success"
                        });
                        sliderlistdata.each(function() {
                            var sliderid = $(this).attr('data-id');
                            if (selectedSliderId === sliderid) {
                                $('.showmigratelist-' + selectedSliderId).append(`
                                <div class="migratelist">
                                    <p>
                                        ${data.data.list}
                                    </p>
                                        <button class="btn btn-danger deletemigratelistbtn" data-id="${data.data.id}">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    <a href="#${data.data.list}"><button
                                            class="btn btn-primary"><i
                                                class="fas fa-edit"></i></button></a>
                                    {{-- POPUP LIST --}}
                                    <div id="${data.data.list}" class="popup-container">
                                        <div class="popup-content">
                                            <a href="#" class="close">&times;</a>
                                            <form
                                                method="post" class="why_migratelist_update_form" enctype="multipart/form-data"
                                                id="post-form" data-id="cid">
                                                <input type="hidden" id="cid"
                                                    class="cid" value="${data.data.id}"
                                                    name="cid">
                                                <input type="hidden" id="title_id"
                                                    class="title_id"
                                                    value="${data.data.title_id}"
                                                    name="title_id">
                                                @csrf

                                                <div class="card p-2">
                                                    <h3>UPDATE WHY MIGRATE TO US LIST</h3>
                                                    <div class="row">
                                                        <div class="col-lg-8">
                                                            <label for=""
                                                                class="text-dark">
                                                                list
                                                            </label>
                                                            <input type="text" name="list"
                                                                class="form-control migratelisttitle"
                                                                value="${data.data.list}"
                                                                required>
                                                        </div>
                                                        <div class="col-lg-1">
                                                            <button class="btn btn-primary mt-3 update_migratelist_btn" data-id="${data.data.list}">Update</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>

                                        </div>
                                    </div>
                                </div>
                                `);
                            }
                        });
                        $('.migratetitle').val('');
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            });
        });
        //delete list
        $(document).on('click', '.deletemigratelistbtn', function(event) {
            event.preventDefault();
            var id = $(this).data('id');
            var card = $(this).closest('.migratelist');
            $.ajax({
                type: "GET",
                url: "{{ url('admin/homepage/delete-migrateus-list') }}/" + id,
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
        //update list
        $(document).on('click','.update_migratelist_btn',function(event){
            event.preventDefault();
            var popupContent = $(this).closest('.popup-content');
            var form = popupContent.find('.why_migratelist_update_form');
            var updateId = popupContent.find('.cid').val();
            var formData = new FormData(form[0]);
            var title_id = popupContent.find('.title_id').val();
            
            $.ajax({
                type: "POST",
                url: "{{url('admin/homepage/add-migrateus-list')}}",
                data: formData,
                processData: false,
                contentType: false,
                success: function(data){
                    // conosle.log(data);
                    if (data.success) {
                        // window.location.hash = '';
                        Swal.fire({
                            title: "",
                            text: data.message,
                            icon: "success"
                        });
                        // Update card content
                        var updatedCard = $('.showmigratelist-' + title_id).find('[data-id="' + updateId + '"]').closest('.migratelist');
                        updatedCard.find('p').text(data.data.list);
                        popupContent.closest('.popup-container').hide();
                        // $('#' + updateId).removeClass('migus_div');
                        // popupContent.closest('.popup-container').hide();
                    }
                },
                error: function(err){
                    console.log(err);
                }
            })
        })

    }); 

</script>
