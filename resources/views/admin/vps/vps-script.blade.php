<script>

    //Seo ajax
    $(document).ready(function() {
        $(document).on('click', '.addseo', function(event) {
            event.preventDefault();
            $.ajax({
                type: "POST",
                url: "{{ url('admin/vps/add-seo-card') }}",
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
                url: "{{ url('admin/vps/delete-vps-feature') }}/" + id + '/' + slug,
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
                url: "{{ url('admin/vps/add-seo-card') }}",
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
                        var updatedCard = $('#showseo').find('[data-id="' + updateId + '"]').closest('.col-lg-3');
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
                        text: "ERROR in Upload" ,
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
                url: "{{ url('admin/vps/add-slider') }}",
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
                        var imageUrl = '{{ asset("web/images/slider/") }}' + '/' + data.data.pic;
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
                        text: "ERROR in Upload" ,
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
                url: "{{ url('admin/vps/delete-slider') }}/" + id + '/' + slug,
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
                url: "{{ url('admin/vps/add-slider') }}",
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
                        var updatedCard = $('.showslider').find('[data-id="' + updateId + '"]').closest('.col-lg-4');
                        var imageUrl = '{{ asset("web/images/slider/") }}' + '/' + data.data.pic;
                        // updatedCard.find('#selectslidertitle').html('<option value="' + data.data.id + '">' + data.data.title + '</option>');
                        updatedCard.find('.card-body img').attr('src', imageUrl);
                        updatedCard.find('.card-body .slidertitle').text('Title : ' + data.data.title);
                        updatedCard.find('.card-body .slidersubtitle').text('Subtitle : ' +  data.data.subtitle);
                        updatedCard.find('.card-body .sliderlink').html('Button Link : <a href="' + data.data.link + '" target="_blank">' + data.data.link + '</a>');
                        updatedCard.find('.card-body .sliderbgcolor').text('Background Color : ' + data.data.bg_color);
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
                url: "{{ url('admin/vps/add-slider-list') }}",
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
                url: "{{ url('admin/vps/delete-slider-list') }}/" + id,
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
                url: "{{ url('admin/vps/add-slider-list') }}",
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
                        var updatedCard = $('.showsliderlist-'+ title_id).find('[data-id="' + updateId + '"]').closest('.listdata');
                        updatedCard.find('p').text(data.data.list);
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

    //About ajax
    $(document).ready(function() {
        $("#addAboutForm").submit(function(e) {
            e.preventDefault();
            var formData = new FormData(this);
            $.ajax({
                type: "POST",
                url: "{{ url('admin/vps/add-about') }}",
                data: formData,
                dataType: "json",
                processData: false,
                contentType: false,
                success: function(data) {
                    // console.log(data);
                    if (data.success) {
                        Swal.fire({
                            title: "",
                            text: data.message,
                            icon: "success"
                        });
                        var imageUrl = '{{ asset("web/images/VPS/") }}' + '/' + data.data.pic;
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
                url: "{{ url('admin/vps/delete-vps-feature') }}/" + id + '/' + slug,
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
                url: "{{ url('admin/vps/add-about') }}",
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
                        var updatedCard = $('.showabout').find('[data-id="' + updateId + '"]').closest('.col-lg-4');
                        var imageUrl = '{{ asset("web/images/VPS/") }}' + '/' + data.data.pic;
                        updatedCard.find('.card-body img').attr('src', imageUrl);
                        updatedCard.find('.card-body .abouttitle').text(data.data.title);
                        updatedCard.find('.card-body .aboutsubtitle').text(data.data.orange_title);
                        updatedCard.find('.card-body .aboutdesc').text(data.data.desc);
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

    //Plan pricing ajax
    $(document).ready(function() {
        //update affordable pricing ajax
        $("#updatePricingForm").submit(function(e) {
            e.preventDefault();
            var formData = new FormData(this);
            $.ajax({
                type: "POST",
                url: "{{ url('admin/vps/update-price-heading') }}",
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
                        var updatedCard = $('#pricedata').closest('.showprice');
                        updatedCard.append(`
                        <input type="hidden" name="slug" class="title" value="${data.data.slug}">
                            <label for="" class="text-dark">Default Title</label>
                            <input type="text" name="title" class="form-control title" value="${data.data.price_title}">
                            <label for="" class="text-dark">Orange Title</label>
                            <input type="text" name="orange_title" class="form-control orange_title" value="${data.data.price_orange_title}">
                            <label for="" class="text-dark"> <b>Sub Title</b> </label>
                            <textarea name="desc" class="form-control desc">${data.data.price_desc}</textarea>
                            <button class="btn btn-primary mt-3">Update</button>
                        `);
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
                url: "{{ url('admin/vps/update-feature-heading') }}",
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
                url: "{{ url('admin/vps/add-feature') }}",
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
                        var cleanedValue = originalValue.replace(/<i class="([^"]+)"><\/i>/, '<i class="' + data.data.icon + '"></i>');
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
                                                    <a href="https://fontawesome.com/icons"
                                                        target="_blank">View Icon List</a>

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
                url: "{{ url('admin/vps/delete-vps-feature') }}/" + id + '/' + slug,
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
                url: "{{ url('admin/vps/add-feature') }}",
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
                        var updatedCard = $('.showfeature').find('[data-id="' + updateId + '"]').closest('.col-lg-3');
                        updatedCard.find('.card-body h4').html(data.data.icon);
                        updatedCard.find('.card-body h3').text(data.data.title);
                        updatedCard.find('.card-body p').text(data.data.desc);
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

    // Support ajax
    $(document).ready(function() {
        //update Support title ajax
        $("#updateSupporttitleForm").submit(function(e) {
            e.preventDefault();
            var formData = new FormData(this);
            $.ajax({
                type: "POST",
                url: "{{ url('admin/vps/update-support-heading') }}",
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
                        var updatedCard = $('#Supportsdata').closest('.showSupportdata');
                        updatedCard.append(`
                        <input type="hidden" name="slug" class="title" value="${data.data.slug}">
                            <label for="" class="text-dark">Default Title</label>
                            <input type="text" name="title" class="form-control title" value="${data.data.addon_title}">
                            <label for="" class="text-dark">Orange Title</label>
                            <input type="text" name="orange_title" class="form-control orange_title" value="${data.data.addon_orange_title}">
                            <label for="" class="text-dark"> <b>Sub Title</b> </label>
                            <textarea name="desc" class="form-control desc">${data.data.addon_desc}</textarea>
                            <button class="btn btn-primary mt-3">Update</button>
                        `);
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            })
        });
        
        $(document).on('click', '.addsupport', function(event) {
            var csrfToken = $('meta[name="csrf-token"]').attr('content');
            event.preventDefault();
            $.ajax({
                type: "POST",
                url: "{{ url('admin/vps/add-support-card') }}",
                data: {
                    "_token": "{{ csrf_token() }}",
                    cid: 0,
                    title: $('.supporttitle').val(),
                    desc: $('.supportdesc').val(),
                    icon: $('.supporticon').val(),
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
                        var cleanedValue = originalValue.replace(/<i class="([^"]+)"><\/i>/, '<i class="' + data.data.icon + '"></i>');
                        $('.showsupport').append(`
                        <div class="col-lg-3">
                            <div class="card shadow supportdata" id="${data.data.id }">
                                <div class="card-header">
                                    <button data-id="${data.data.id }"  data-slug="${data.data.slug }" id="deletesupportbtn" class="btn btn-danger deletesupportbtn"><i
                                            class="fa fa-trash"></i></button>
                                    <a href="#${data.data.title }"><button
                                        data-id="${data.data.id}" class="btn btn-primary updsupportbtn" id=""><i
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
                                                    <h3>UPDATE SUPPORT</h3>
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
                                                            <label for="" class="text-dark"> Desc </label>
                                                            <textarea name="desc" id="updatedesc" class="form-control updatedesc">${data.data.desc ?? '' }</textarea>
                                                        </div>
                                                        <div class="col-lg-3">
                                                            <label for=""
                                                                class="text-dark"> Icon
                                                            </label>
                                                            <input type="text" name="icon"
                                                            id="updateicon" class="form-control updateicon" 
                                                                value='${cleanedValue}'>
                                                        </div>
                                                        <div class="col-lg-3">
                                                            <button id="updatesupportbtn" data-id="${data.data.id }"  class="btn btn-primary mt-3 updatesupportbtn">Update</button>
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
                        $('.supporttitle').val('');
                        $('.supportdesc').val('');
                        $('.supporticon').val('')
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            })
        })
        //delete Support ajax
        $(document).on('click', '.deletesupportbtn', function(event) {
            event.preventDefault();
            var id = $(this).data('id');
            var slug = $(this).data('slug');
            var card = $(this).closest('.col-lg-3');
            $.ajax({
                type: "GET",
                url: "{{ url('admin/vps/delete-vps-feature') }}/" + id + '/' + slug,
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
        //update Support ajax
        $(document).on('click', '.updatesupportbtn', function(event) {
            event.preventDefault();
            var popupContent = $(this).closest('.popup-content');
            var updateId = popupContent.find('.cid').val();
            var title = popupContent.find('.updatetitle').val();
            var desc = popupContent.find('.updatedesc').val();
            var icon = popupContent.find('.updateicon').val();
            var slug = popupContent.find('.slug').val();
            $.ajax({
                type: "POST",
                url: "{{ url('admin/vps/add-support-card') }}",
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
                        var updatedCard = $('.showsupport').find('[data-id="' + updateId + '"]').closest('.col-lg-3');
                        updatedCard.find('.card-body h4').html(data.data.icon);
                        updatedCard.find('.card-body h3').text(data.data.title);
                        updatedCard.find('.card-body p').text(data.data.desc);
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

    //OPERATING SYSTEM ajax
    $(document).ready(function() {
        //update OPERATING SYSTEM title data ajax
        $("#updateOSdataForm").submit(function(e) {
            e.preventDefault();
            var formData = new FormData(this);
            $.ajax({
                type: "POST",
                url: "{{ url('admin/vps/update-os-heading') }}",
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
                        var updatedCard = $('#os').closest('.showosdata');
                        updatedCard.append(`
                        <input type="hidden" name="slug" class="title" value="${data.data.slug}">
                            <label for="" class="text-dark">Default Title</label>
                            <input type="text" name="title" class="form-control title" value="${data.data.os_title}">
                            <label for="" class="text-dark">Orange Title</label>
                            <input type="text" name="orange_title" class="form-control orange_title" value="${data.data.os_orange_title}">
                            <label for="" class="text-dark"> <b>Sub Title</b> </label>
                            <textarea name="desc" class="form-control desc">${data.data.os_desc}</textarea>
                            <button class="btn btn-primary mt-3">Update</button>
                        `);
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            })
        });
        //add OPERATING SYSTEM ajax
        $("#addOSForm").submit(function(e) {
            e.preventDefault();
            var formData = new FormData(this);
            $.ajax({
                type: "POST",
                url: "{{ url('admin/vps/add-vps-os') }}",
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
                        var imageUrl = '{{ asset("web/images/VPS/") }}' + '/' + data.data.pic;
                        $('.showos').append(`
                        <div class="col-lg-4 col-md-4 col-sm-12">
                            <div class="card shadow osdata" id="${data.data.id }">
                                <div class="card-body">
                                    
                                    <img src="${imageUrl}"
                                        alt="#" width="200" height="200">
                                       <p>Heading : ${data.data.title ?? '' }</p>
                                        <button data-id="${data.data.id}"  data-slug="${data.data.slug }" id="deleteosbtn" class="btn btn-danger deleteosbtn"><i
                                                class="fa fa-trash"></i></button>
                                    <a href="# ${data.data.id }"><button
                                        data-id="${data.data.id }" class="btn btn-primary updosbtn"><i
                                                class="fas fa-edit"></i></button></a>
                                    {{-- POPUP --}}
                                    <div id=" ${data.data.id }" class="popup-container">
                                        <div class="popup-content">
                                            <a href="#" class="close">&times;</a>
                                            <form id="updateOSForm" class="updateOSForm"
                                                method="post" enctype="multipart/form-data"
                                                id="post-form" data-id="cid">
                                                <input type="hidden" id="cid"
                                                    class="cid" value="${data.data.id }"
                                                    name="cid">
                                                <input type="hidden" id="old_pic"
                                                    class="old_pic"
                                                    value="${data.data.pic ?? '' }"
                                                    name="old_pic">
                                                @csrf
                                                <input type="hidden" name="slug"
                                                    value="{{ $slug ?? '' }}">
                                                <div class="card p-2">
                                                    <h3>UPDATE OPERATING SYSTEM</h3>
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
                                                                class="text-dark"> Upload Image
                                                            </label>
                                                            <input type="file" name="pic"
                                                                id="updatepic" class="form-control updatepic">
                                                            <img src="${imageUrl}"
                                                                alt="#" width="100">
                                                        </div>
                                                        <div class="col-lg-1">
                                                            <button id="updateosbtn" data-id="${data.data.id }"  class="btn btn-primary mt-3 updateosbtn">Update</button>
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
                        `);
                        $('.title').val('');
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            })
        })
        //delete OPERATING SYSTEM ajax
        $(document).on('click', '.deleteosbtn', function(event) {
            event.preventDefault();
            var id = $(this).data('id');
            var slug = $(this).data('slug');
            var card = $(this).closest('.col-lg-4');
            $.ajax({
                type: "GET",
                url: "{{ url('admin/vps/delete-vps-OS') }}/" + id + '/' + slug,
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
        //update OPERATING SYSTEM ajax
        $(document).on('click', '.updateosbtn', function(event) {
            event.preventDefault();
            var popupContent = $(this).closest('.popup-container');
            var updateId = popupContent.find('.cid').val();
            // Use correct selector for the form
            var formData = new FormData(popupContent.find('#updateOSForm')[0]);
            var csrfToken = "{{ csrf_token() }}";
            
            $.ajax({
                type: "POST",
                url: "{{ url('admin/vps/add-vps-os') }}",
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
                        var updatedCard = $('.showos').find('[data-id="' + updateId + '"]').closest('.col-lg-4');
                        var imageUrl = '{{ asset("web/images/VPS/") }}' + '/' + data.data.pic;
                        updatedCard.find('.card-body img').attr('src', imageUrl);
                        updatedCard.find('.card-body p').text(data.data.title);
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

    // CONTROL PANEL ajax
    $(document).ready(function() {
        //update CPANEL title data ajax
        $("#updateCpanelsForm").submit(function(e) {
            e.preventDefault();
            var formData = new FormData(this);
            $.ajax({
                type: "POST",
                url: "{{ url('admin/vps/update-cpanel-heading') }}",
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
                        var updatedCard = $('#cpanelsdata').closest('.showcpanelsdata');
                        updatedCard.append(`
                        <input type="hidden" name="slug" class="title" value="${data.data.slug}">
                            <label for="" class="text-dark">Default Title</label>
                            <input type="text" name="title" class="form-control title" value="${data.data.cpanel_title}">
                            <label for="" class="text-dark">Orange Title</label>
                            <input type="text" name="orange_title" class="form-control orange_title" value="${data.data.cpanel_orange_title}">
                            <label for="" class="text-dark"> <b>Sub Title</b> </label>
                            <textarea name="desc" class="form-control desc">${data.data.cpanel_desc}</textarea>
                            <button class="btn btn-primary mt-3">Update</button>
                        `);
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            })
        });
        //add CPANEL ajax
        $(document).on('click', '.addcpanel', function(event) {
            event.preventDefault();
            $.ajax({
                type: "POST",
                url: "{{ url('admin/vps/add-cpanel-card') }}",
                data: {
                    "_token": "{{ csrf_token() }}",
                    cid: 0,
                    title: $('.cpaneltitle').val(),
                    slug: $('.slug').val(),
                },
                success: function(data) {
                    if (data.success) {
                        Swal.fire({
                            title: "",
                            text: data.message,
                            icon: "success"
                        });
                        $('#selectcpanelcard').append(`
                            <option value="${data.data.id}">
                                        ${data.data.title}
                                </option>
                        `);
                        $('.showcpanel').append(`
                        <div class="col-lg-3">
                            <div class="card shadow cpaneldata" id="${data.data.id}">
                                <div class="card-header">
                                    <button data-id="${data.data.id}"  data-slug="${data.data.slug}" id="deletecpanelbtn" class="btn btn-danger deletecpanelbtn"><i
                                                class="fa fa-trash"></i></button>
                                    <a href="# ${data.data.title }"><button
                                        data-id="${data.data.id}" class="btn btn-primary updbtn"><i
                                                class="fas fa-edit"></i></button></a>
                                    {{-- POPUP --}}
                                    <div id=" ${data.data.title }" class="popup-container">
                                        <div class="popup-content">
                                            <a href="#" class="close">&times;</a>
                                            <form
                                                method="post" data-id="cid"
                                                enctype="multipart/form-data">
                                                <input type="hidden" id="cid"
                                                    class="cid" value="${data.data.id }"
                                                    name="cid">
                                                @csrf
                                                <input type="hidden" name="slug" class="slug"
                                                    value="${data.data.slug ?? '' }">
                                                <div class="card p-2">
                                                    <h3>UPDATE CONTROL PANEL TITLE</h3>
                                                    <div class="row">
                                                        <div class="col-lg-8">
                                                            <label for=""
                                                                class="text-dark"> Title
                                                            </label>
                                                            <input type="text" name="title"
                                                                id="updatetitle" class="form-control updatetitle"
                                                                value="${data.data.title }">
                                                        </div>
                                                        <div class="col-lg-1">
                                                            <button id="updatecpanelbtn" data-id="${data.data.id }"  class="btn btn-primary mt-3 updatecpanelbtn">ADD</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                    {{-- End popup --}}
                                </div>
                                <div class="card-body">
                                    <h3>${data.data.title }</h3>
                                    <div class="showcpanellist-${data.data.id}" id="showcpanellist"></div>
                                </div>
                            </div>
                        </div>
                        `);
                        $('.title').val('');
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            })
        })
        //delete CPANEL ajax
        $(document).on('click', '.deletecpanelbtn', function(event) {
            event.preventDefault();
            var id = $(this).data('id');
            var slug = $(this).data('slug');
            var card = $(this).closest('.col-lg-3');
            $.ajax({
                type: "GET",
                url: "{{ url('admin/vps/delete-cpanel') }}/" + id + '/' + slug,
                success: function(data) {
                    if (data.success) {
                        Swal.fire({
                            title: "",
                            text: data.message,
                            icon: "success"
                        });
                        card.remove();
                        $('#selectcpanelcard option[value="' + id + '"]').remove();
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            });
        });
        //update CPANEL ajax
        $(document).on('click', '.updatecpanelbtn', function(event) {
            event.preventDefault();
            var popupContent = $(this).closest('.popup-content');
            var updateId = popupContent.find('.cid').val();
            var title = popupContent.find('.updatetitle').val();
            var slug = popupContent.find('.slug').val();

            $.ajax({
                type: "POST",
                url: "{{ url('admin/vps/add-cpanel-card') }}",
                data: {
                    "_token": "{{ csrf_token() }}",
                    cid: updateId,
                    title: title,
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
                        var optionToUpdate = $('#selectcpanelcard option[value="' + data.data.id + '"]');
                        if (optionToUpdate.length > 0) {
                            optionToUpdate.text(data.data.title);
                        } else {
                            // If the option doesn't exist, append a new one
                            $('#selectcpanelcard').append(`
                                <option value="${data.data.id}">
                                    ${data.data.title}
                                </option>
                            `);
                        }
                        var updatedCard = $('.showcpanel').find('[data-id="' + updateId + '"]').closest('.col-lg-3');
                        updatedCard.find('.card-body h3').text(title);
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
        // add CPANEL list ajax
        $("#addCpanelListForm").submit(function(event) {
            event.preventDefault();
            var formData = new FormData(this);
            var cpanellistdata = $(this).parents('#collapsePanel').find('.cpaneldata');
            var selectedCpanelId = $('#selectcpanelcard').val();
        
            // Append the selected cpanel card's id to the form data
            formData.append('title_id', selectedCpanelId);
            $.ajax({
                type: "POST",
                url: "{{ url('admin/vps/add-cpanel-list') }}",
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
                        cpanellistdata.each(function() {
                            var cpanelid = ($(this).attr('id'));
                            if (selectedCpanelId === cpanelid) {
                                $('.showcpanellist-' + selectedCpanelId).append(`
                                <div class="listcpaneldata" data-id="${data.data.id}" data-cpanel-id="${selectedCpanelId}">
                                    <p class="mt-3 mb-2"> ${data.data.list }</p>
                                    <button data-id="${data.data.id}"  data-slug="${data.data.slug}" id="deletecpanellistbtn" class="btn btn-danger deletecpanellistbtn"><i
                                        class="fa fa-trash"></i></button>
                                    <a href="#${data.data.id }"><button
                                        class="btn btn-primary updcpanellistbtn"><i
                                                class="fas fa-edit"></i></button></a>
                                    {{-- POPUP LIST --}}
                                    <div id="${data.data.id }" class="popup-container">
                                        <div class="popup-content">
                                            <a href="#" class="close">&times;</a>
                                            <form id="updateCpanelListForm" class="updateCpanelListForm"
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
                                                @csrf
                                                <input type="hidden" name="slug" class="slug"
                                                    value="${data.data.slug ?? '' }">
                                                <div class="card p-2">
                                                    <h3>UPDATE CONTROL PANEL LIST</h3>
                                                    <div class="row">
                                                        <div class="col-lg-8">
                                                            <label for=""
                                                                class="text-dark">
                                                                list
                                                            </label>
                                                            <input type="text"
                                                                name="list"
                                                                id="updatecpanellist" class="form-control updatecpanellist"
                                                                value="${data.data.list }"
                                                                required>
                                                        </div>
                                                        <div class="col-lg-1">
                                                            <button id="updatecpanellistbtn" data-id="${data.data.id}"  class="btn btn-primary mt-3 updatecpanellistbtn">Update</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>

                                        </div>
                                    </div>
                                    {{-- End popup LIST --}}
                                </div>
                                `);
                                $('.list').val('');
                            }
                        });
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            })
        });
        //delete CPANEL list ajax
        $(document).on('click', '.deletecpanellistbtn', function(event) {
            event.preventDefault();
            var id = $(this).data('id');
            var slug =  $(this).data('.slug');
            var card = $(this).closest('.listcpaneldata');
            $.ajax({
                type: "GET",
                url: "{{ url('admin/vps/delete-cpanel-list') }}/" + id + '/' + slug,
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
        //update CPANEL list ajax
        $(document).on('click', '.updatecpanellistbtn', function(event) {
            event.preventDefault();
            var popupContent = $(this).closest('.popup-container');
            var updateId = popupContent.find('.cid').val();
            var formData = new FormData(popupContent.find('.updateCpanelListForm')[0]);
            var csrfToken = "{{ csrf_token() }}";
            $.ajax({
                type: "POST",
                url: "{{ url('admin/vps/add-cpanel-list') }}",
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
                        var updatedCard = $('.listcpaneldata[data-id="' + updateId + '"]');
                        updatedCard.find('p').text(data.data.list);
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

    //DATABASE ajax
    $(document).ready(function() {
        //update DATABASE title data ajax
        $("#updateDatabseDataForm").submit(function(e) {
            e.preventDefault();
            var formData = new FormData(this);
            $.ajax({
                type: "POST",
                url: "{{ url('admin/vps/update-database-heading') }}",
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
                        var updatedCard = $('#databsedata').closest('.showdatabsedata');
                        updatedCard.append(`
                        <input type="hidden" name="slug" class="title" value="${data.data.slug}">
                            <label for="" class="text-dark">Default Title</label>
                            <input type="text" name="title" class="form-control title" value="${data.data.database_title}">
                            <label for="" class="text-dark">Orange Title</label>
                            <input type="text" name="orange_title" class="form-control orange_title" value="${data.data.database_orange_title}">
                            <label for="" class="text-dark"> <b>Sub Title</b> </label>
                            <textarea name="desc" class="form-control desc">${data.data.database_desc}</textarea>
                            <button class="btn btn-primary mt-3">Update</button>
                        `);
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            })
        });
        //add DATABASE ajax
        $("#addDatabaseForm").submit(function(e) {
            e.preventDefault();
            var formData = new FormData(this);
            $.ajax({
                type: "POST",
                url: "{{ url('admin/vps/add-vps-database') }}",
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
                        var imageUrl = '{{ asset("web/images/VPS/") }}' + '/' + data.data.pic;
                        $('.showdatabase').append(`
                        <div class="col-lg-3 data"  id="${data.data.id }">
                            <div class="card shadow">
                                <div class="card-header">
                                    <button data-id="${data.data.id}"  data-slug="${data.data.slug }" id="deletedatabasebtn" class="btn btn-danger deletedatabasebtn"><i
                                            class="fa fa-trash"></i></button>
                                    <a href="# ${data.data.title }"><button
                                        data-id="${data.data.id }" class="btn btn-primary upddatabasebtn"><i
                                                class="fas fa-edit"></i></button></a>
                                    {{-- POPUP --}}
                                    <div id=" ${data.data.title }" class="popup-container">
                                        <div class="popup-content">
                                            <a href="#" class="close">&times;</a>
                                            <form id="updateDatabaseForm"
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
                                                    <h3>UPDATE DATABASE</h3>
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
                                                            <button id="updatedatabasebtn" data-id="${data.data.id }"  class="btn btn-primary mt-3 updatedatabasebtn">Update</button>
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
                                    <p class="databasedesc">${data.data.desc }</p>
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
        //delete DATABASE ajax
        $(document).on('click', '.deletedatabasebtn', function(event) {
            event.preventDefault();
            var id = $(this).data('id');
            var slug = $(this).data('slug');
            var card = $(this).closest('.col-lg-3');
            $.ajax({
                type: "GET",
                url: "{{ url('admin/vps/delete-vps-database') }}/" + id + '/' + slug,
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
        //update DATABASE ajax
        $(document).on('click', '.updatedatabasebtn', function(event) {
            event.preventDefault();
            var popupContent = $(this).closest('.popup-container');
            var updateId = popupContent.find('.cid').val();
            // Use correct selector for the form
            var formData = new FormData(popupContent.find('#updateDatabaseForm')[0]);
            var csrfToken = "{{ csrf_token() }}";
            
            $.ajax({
                type: "POST",
                url: "{{ url('admin/vps/add-vps-database') }}",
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
                        var updatedCard = $('.showdatabase').find('[data-id="' + updateId + '"]').closest('.col-lg-3');
                        var imageUrl = '{{ asset("web/images/VPS/") }}' + '/' + data.data.pic;
                        updatedCard.find('.card-body img').attr('src', imageUrl);
                        updatedCard.find('.card-body h3').text(data.data.title);
                        updatedCard.find('.card-body .databasedesc').text(data.data.desc);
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

    //Migration ajax
    $(document).ready(function() {
        //update Migration title data ajax
        $("#updateMigDataForm").submit(function(e) {
            e.preventDefault();
            var formData = new FormData(this);
            $.ajax({
                type: "POST",
                url: "{{ url('admin/vps/update-migration-heading') }}",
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
                        var updatedCard = $('#Migrationsdata').closest('.showMigrationdatadata');
                        updatedCard.append(`
                        <input type="hidden" name="slug" class="title" value="${data.data.slug}">
                            <label for="" class="text-dark">Default Title</label>
                            <input type="text" name="title" class="form-control title" value="${data.data.migration_title}">
                            <label for="" class="text-dark">Orange Title</label>
                            <input type="text" name="orange_title" class="form-control orange_title" value="${data.data.migration_orange_title}">
                            <label for="" class="text-dark"> <b>Sub Title</b> </label>
                            <textarea name="desc" class="form-control desc">${data.data.migration_desc}</textarea>
                            <button class="btn btn-primary mt-3">Update</button>
                        `);
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            })
        });
        $("#addMigrationForm").submit(function(e) {
            e.preventDefault();
            var formData = new FormData(this);
            $.ajax({
                type: "POST",
                url: "{{ url('admin/vps/add-vps-migration') }}",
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
                        var imageUrl = '{{ asset("web/images/VPS/") }}' + '/' + data.data.pic;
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
                                    <p> Button Link :${data.data.link ?? '' }</p>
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
                url: "{{ url('admin/vps/delete-vps-migration') }}/" + id + '/' + slug,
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
                url: "{{ url('admin/vps/add-vps-migration') }}",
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
                        var updatedCard = $('.showMigration').find('[data-id= "' + updateId + '"]').closest('.col-lg-3');
                        var imageUrl = '{{ asset("web/images/VPS/") }}' + '/' + data.data.pic;
                        updatedCard.find('.card-body img').attr('src', imageUrl);
                        updatedCard.find('.card-body h3').text(data.data.title);
                        updatedCard.find('.card-body h5').text(data.data.orange_title);
                        updatedCard.find('.card-body p').html('Button Link :' + data.data.link);
                        updatedCard.find('.card-body li').text(data.data.desc);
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

    //Addon ajax
    $(document).ready(function() {
        //update Addon title data ajax
        $("#updateAddonDataForm").submit(function(e) {
            e.preventDefault();
            var formData = new FormData(this);
            $.ajax({
                type: "POST",
                url: "{{ url('admin/vps/update-addon-heading') }}",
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
                        var updatedCard = $('#Addonsdata').closest('.showAddondatadata');
                        updatedCard.append(`
                        <input type="hidden" name="slug" class="title" value="${data.data.slug}">
                            <label for="" class="text-dark">Default Title</label>
                            <input type="text" name="title" class="form-control title" value="${data.data.addon_title}">
                            <label for="" class="text-dark">Orange Title</label>
                            <input type="text" name="orange_title" class="form-control orange_title" value="${data.data.addon_orange_title}">
                            <label for="" class="text-dark"> <b>Sub Title</b> </label>
                            <textarea name="desc" class="form-control desc">${data.data.addon_desc}</textarea>
                            <button class="btn btn-primary mt-3">Update</button>
                        `);
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            })
        });
        $("#addAddonForm").submit(function(e) {
            e.preventDefault();
            var formData = new FormData(this);
            $.ajax({
                type: "POST",
                url: "{{ url('admin/vps/add-vps-addons') }}",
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
                        var imageUrl = '{{ asset("web/images/VPS/") }}' + '/' + data.data.pic;
                        $('.showAddon').append(`
                        <div class="col-lg-3">
                            <div class="card shadow addondata" id="${data.data.id }">
                                <div class="card-header">
                                        <button  data-id="${data.data.id}"  data-slug="${data.data.slug}" id="deleteaddonbtn" class="btn btn-danger deleteaddonbtn"><i
                                                class="fa fa-trash"></i></button>
                                    <a href="# ${data.data.id }"><button
                                        data-id=" ${data.data.id}" class="btn btn-primary updaaddonbtn" id=""><i
                                                class="fas fa-edit"></i></button></a>
                                    {{-- POPUP --}}
                                    <div id=" ${data.data.id }" class="popup-container">
                                        <div class="popup-content">
                                            <a href="#" class="close">&times;</a>
                                            <form id="updateAddonForm"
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
                                                    <h3>UPDATE ADD-ONS</h3>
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
                                                        <div class="col-lg-1">
                                                            <button id="updateaddonbtn" data-id="${data.data.id }"  class="btn btn-primary mt-3 updateaddonbtn">Update</button>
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
                                    <p>${data.data.desc ?? '' }</p>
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
        //delete Addon ajax
        $(document).on('click', '.deleteaddonbtn', function(event) {
            event.preventDefault();
            var id = $(this).data('id');
            var slug = $(this).data('slug');
            var card = $(this).closest('.col-lg-3');
            $.ajax({
                type: "GET",
                url: "{{ url('admin/vps/delete-vps-addons') }}/" + id + '/' + slug,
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
        //update Addon ajax
        $(document).on('click', '.updateaddonbtn', function(event) {
            event.preventDefault();
            var popupContent = $(this).closest('.popup-container');
            var updateId = popupContent.find('.cid').val();
            // Use correct selector for the form
            var formData = new FormData(popupContent.find('#updateAddonForm')[0]);
            var csrfToken = "{{ csrf_token() }}";
            
            $.ajax({
                type: "POST",
                url: "{{ url('admin/vps/add-vps-addons') }}",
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
                        var updatedCard = $('.showAddon').find('[data-id= "' + updateId + '"]').closest('.col-lg-3');
                        var imageUrl = '{{ asset("web/images/VPS/") }}' + '/' + data.data.pic;
                        updatedCard.find('.card-body img').attr('src', imageUrl);
                        updatedCard.find('.card-body h3').text(data.data.title);
                        updatedCard.find('.card-body h5').text(data.data.orange_title);
                        updatedCard.find('.card-body p').html('Button Link :' + data.data.link);
                        updatedCard.find('.card-body li').text(data.data.desc);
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
    
    // 24*7 ajax
    $(document).ready(function() {
        //update Support title ajax
        $("#updateAnytimetitleForm").submit(function(e) {
            e.preventDefault();
            var formData = new FormData(this);
            $.ajax({
                type: "POST",
                url: "{{ url('admin/vps/update-support-heading') }}",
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
                        var updatedCard = $('#Anytimesdata').closest('.showAnytimesdata');
                        updatedCard.append(`
                        <input type="hidden" name="slug" class="title" value="${data.data.slug}">
                            <label for="" class="text-dark">Default Title</label>
                            <input type="text" name="title" class="form-control title" value="${data.data.support_title}">
                            <label for="" class="text-dark">Orange Title</label>
                            <input type="text" name="orange_title" class="form-control orange_title" value="${data.data.support_orange_title}">
                            <label for="" class="text-dark"> <b>Sub Title</b> </label>
                            <textarea name="desc" class="form-control desc">${data.data.support_desc}</textarea>
                            <button class="btn btn-primary mt-3">Update</button>
                        `);
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            })
        });
        
        $(document).on('click', '.addanytime', function(event) {
            var csrfToken = $('meta[name="csrf-token"]').attr('content');
            event.preventDefault();
            $.ajax({
                type: "POST",
                url: "{{ url('admin/vps/add-anytime-card') }}",
                data: {
                    "_token": "{{ csrf_token() }}",
                    cid: 0,
                    title: $('.anytimetitle').val(),
                    link: $('.anytimelink').val(),
                    icon: $('.anytimeicon').val(),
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
                        var cleanedValue = originalValue.replace(/<i class="([^"]+)"><\/i>/, '<i class="' + data.data.icon + '"></i>');
                        $('.showanytime').append(`
                        <div class="col-lg-3">
                            <div class="card shadow anytimedata" id="${data.data.id }">
                                <div class="card-header">
                                    <button data-id="${data.data.id }"  data-slug="${data.data.slug }" id="deleteanytimebtn" class="btn btn-danger deleteanytimebtn"><i
                                            class="fa fa-trash"></i></button>
                                    <a href="#${data.data.title }"><button
                                        data-id="${data.data.id}" class="btn btn-primary updanytimebtn" id=""><i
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
                                                    <h3>UPDATE 24*7</h3>

                                                    <div class="row">

                                                        <div class="col-lg-5">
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
                                                                class="text-dark"> Link
                                                            </label>
                                                            <input type="text" name="link"
                                                                id="updatelink" class="form-control updatelink" 
                                                                value="${data.data.link ?? '' }">
                                                        </div>
                                                        <div class="col-lg-5">
                                                            <label for=""
                                                                class="text-dark"> Icon
                                                            </label>
                                                            <input type="text" name="icon"
                                                            id="updateicon" class="form-control updateicon" 
                                                                value='${cleanedValue}'>
                                                        </div>
                                                        <div class="col-lg-3">
                                                            <button id="updateanytimebtn" data-id="${data.data.id }"  class="btn btn-primary mt-3 updateanytimebtn">Update</button>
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
                                    <h3> Title : ${data.data.title ?? '' }</h3>
                                    <p>Link :${data.data.link ?? '' }</p>
                                </div>
                            </div>
                        </div>
                        `);
                        $('.anytimetitle').val('');
                        $('.anytimelink').val('');
                        $('.anytimeicon').val('')
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            })
        })
        //delete Support ajax
        $(document).on('click', '.deleteanytimebtn', function(event) {
            event.preventDefault();
            var id = $(this).data('id');
            var slug = $(this).data('slug');
            var card = $(this).closest('.col-lg-3');
            $.ajax({
                type: "GET",
                url: "{{ url('admin/vps/delete-vps-feature') }}/" + id + '/' + slug,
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
        //update Support ajax
        $(document).on('click', '.updateanytimebtn', function(event) {
            event.preventDefault();
            var popupContent = $(this).closest('.popup-content');
            var updateId = popupContent.find('.cid').val();
            var title = popupContent.find('.updatetitle').val();
            var link = popupContent.find('.updatelink').val();
            var icon = popupContent.find('.updateicon').val();
            var slug = popupContent.find('.slug').val();
            $.ajax({
                type: "POST",
                url: "{{ url('admin/vps/add-anytime-card') }}",
                data: {
                    "_token": "{{ csrf_token() }}",
                    cid: updateId,
                    title: title,
                    link: link,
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
                        var updatedCard = $('.showanytime').find('[data-id="' + updateId + '"]').closest('.col-lg-3');
                        updatedCard.find('.card-body h4').html(data.data.icon);
                        updatedCard.find('.card-body h3').text('Title:'+  data.data.title);
                        updatedCard.find('.card-body p').text('Link:' + data.data.link);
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
    
</script>