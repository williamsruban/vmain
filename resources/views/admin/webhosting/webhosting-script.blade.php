<script>
    //Seo ajax
    $(document).ready(function() {
        $(document).on('click', '.addseo', function(event) {
            event.preventDefault();
            $.ajax({
                type: "POST",
                url: "{{ url('admin/webhosting/add-seo-card') }}",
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
                url: "{{ url('admin/webhosting/delete-feature') }}/" + id + '/' + slug,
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
                url: "{{ url('admin/webhosting/add-seo-card') }}",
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
                url: "{{ url('admin/webhosting/add-slider') }}",
                data: formData,
                dataType: "json",
                processData: false,
                contentType: false,
                success: function(data) {
                    console.log(data);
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
                        var imageUrl2 = data.data.slider_bg ? '{{ asset("web/images/slider/") }}' + '/' + data.data.slider_bg : null;
                        $('.showslider').append(`
                        <div class="col-lg-4 col-md-4 col-sm-12">
                            <div class="card shadow sliderdata" id="${data.data.id}">
                                <div class="card-body">
                                    <img src="${imageUrl}" class="responsive" alt="" width="200">
                                    <p class="slidertitle">Heading : ${data.data.title}</p>
                                    <p class="slidersubtitle">Sub Heading : ${data.data.subtitle}</p>
                                    <p class="sliderlink">Button Link : <a href="${data.data.link}" target="_blank">${data.data.link}</a></p>
                                    <div class="showsliderlist-${data.data.id}" id="showsliderlist"></div>
                                    <p class="sliderbgcolor">Background Color : ${data.data.bg_color}</p>
                                    ${imageUrl2 ? `<p class="sliderbgcolor">Background Image : <a href="${imageUrl2}" target="_blank">view Here</a> </p>` : ''}
                                    <p class="sliderbgcolor">Text Position : ${data.data.text_position}</p>
                                    <p class="sliderbgcolor">Title Color : ${data.data.title_color}</p>
                                    <p class="sliderbgcolor">Sub-Title Color : ${data.data.sub_title_color}</p>
                                    <p class="sliderbgcolor">List Color : ${data.data.list_color}</p>
                                    <button data-id="${data.data.id}" id="deletesliderbtn" class="btn btn-danger deletesliderbtn"><i class="fa fa-trash"></i></button>                                    
                                    <a href="# ${data.data.id}">
                                        <button data-id="${data.data.id}" class="btn btn-primary updsliderbtn" id=""><i class="fas fa-edit"></i></button>
                                    </a>
                                   
                                    {{-- POPUP --}}
                                    <div id=" ${data.data.id}" class="popup-container">
                                        <div class="popup-content">
                                            <a href="#" class="close">&times;</a>
                                            <form id="updateSliderForm" class="updateSliderForm" id="post-form" data-id="cid" method="post" enctype="multipart/form-data">
                                                <input type="hidden" id="erp-id" class="erp-id" value="${data.data.id}" name="cid">
                                                <input type="hidden" id="old_pic" class="old_pic" value="${data.data.pic}" name="old_pic">
                                                <input type="hidden" id="old_slider_bg" class="old_slider_bg" value="${data.data.slider_bg}" name="old_slider_bg">
                                                @csrf
                                                <input type="hidden" name="slug" value="${data.data.slug}">
                                                <div class="card-body banner_card">
                                                    <div class="row">
                                                        <input type="hidden" value="${data.data.id}">
                                                        <div class="col-lg-6">
                                                            <label for="title">Title</label>
                                                            <input type="text" name="title" value="${data.data.title }" id="updatetitle" class="form-control updatetitle">
                                                        </div>
                                                        <div class="col-lg-6">
                                                            <label for="subtitle">Sub Title</label>
                                                            <textarea name="subtitle" id="updatesubtitle" class="form-control updatesubtitle">${data.data.subtitle }</textarea>
                                                        </div>
                                                        <div class="col-lg-6 mt-2">
                                                            <label for="link">Link</label>
                                                            <input type="text" name="link" value="${data.data.link }" id="updatelink" class="form-control updatelink">
                                                        </div>
                                                        <div class="col-lg-6 mt-2">
                                                            <label for="pic">Upload Image</label>
                                                            <input type="file" name="pic" id="updatepic" class="form-control updatepic">
                                                            <img src="${imageUrl}" class="responsive" alt="" width="100">
                                                        </div>
                                                        ${imageUrl2 ? `
                                                        <div class="col-lg-6 mt-2">
                                                            <label for="slider_bg">Background Image</label>
                                                            <input type="file" name="slider_bg" id="updateslider_bg" class="form-control updateslider_bg">
                                                            <img src="${imageUrl2}" class="responsive" alt="" width="100">
                                                        </div>` : ''}
                                                        <div class="col-lg-6 mt-2">
                                                            <label for="bg_color">Background Color</label>
                                                            <input type="color" name="bg_color" value="${data.data.bg_color}" id="updatebg_color" class="form-control updatebg_color">
                                                        </div>
                                                        <div class="col-lg-6 mt-2">
                                                            <label for="text_position">Text Position</label><br>
                                                            <input type="radio" name="text_position" class="text_position" value="slide__content__left" ${data.data.text_position === 'slide__content__left' ? 'checked' : ''}> Left
                                                            <input type="radio" name="text_position" class="text_position" value="slide__content__right" ${data.data.text_position === 'slide__content__right' ? 'checked' : ''}> Right
                                                            <input type="radio" name="text_position" class="text_position" value="slide__content__center" ${data.data.text_position === 'slide__content__center' ? 'checked' : ''}> Center                                                        
                                                        </div>
                                                        <div class="col-lg-6 mt-2">
                                                            <label>Title Color</label>
                                                            <input type="color" name="title_color" placeholder="Background Color ...." class="form-control title_color" value="${data.data.title_color}">
                                                        </div>
                                                        <div class="col-lg-6 mt-2">
                                                            <label>Sub-Title Color</label>
                                                            <input type="color" name="sub_title_color" placeholder="Background Color ...." class="form-control sub_title_color" value="${data.data.sub_title_color}">
                                                        </div>
                                                        <div class="col-lg-6 mt-2">
                                                            <label>List Color</label>
                                                            <input type="color" name="list_color" placeholder="Background Color ...." class="form-control list_color" value="${data.data.list_color}">
                                                        </div>
                                                        <div class="col-lg-6 mt-2">
                                                            <button id="updatesliderbtn" data-id="${data.data.id}"  class="btn btn-primary mt-3 updatesliderbtn">Update</button>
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
                url: "{{ url('admin/webhosting/delete-slider') }}/" + id + '/' + slug,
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
            var popupContent = $(this).closest('.popup-content');
            var updateId = popupContent.find('.erp-id').val();
            // Use correct selector for the form
            var formData = new FormData(popupContent.find('.updateSliderForm')[0]);
            var csrfToken = "{{ csrf_token() }}";
            $.ajax({
                type: "POST",
                url: "{{ url('admin/webhosting/add-slider') }}",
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
                url: "{{ url('admin/webhosting/add-slider-list') }}",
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
                url: "{{ url('admin/webhosting/delete-slider-list') }}/" + id,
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
                url: "{{ url('admin/webhosting/add-slider-list') }}",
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
    });

    //About ajax
    $(document).ready(function() {
        $("#addAboutForm").submit(function(e) {
            e.preventDefault();
            var formData = new FormData(this);
            $.ajax({
                type: "POST",
                url: "{{ url('admin/webhosting/add-about') }}",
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
                        var imageUrl = '{{ asset("web/images/webhosting/") }}' + '/' + data.data.pic;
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
                url: "{{ url('admin/webhosting/delete-feature') }}/" + id + '/' + slug,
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
        // $(".updateaboutbtn").click(function(e) {
        //     e.preventDefault();
        //     var popupContent = $(this).closest('.popup-content');
        //     var updateId = popupContent.find('.cid').val();
        //     var formData = new FormData(popupContent.find('.updateAboutForm')[0]);
        //     var csrfToken = "{{ csrf_token() }}";
            
        //     $.ajax({
        //         type: "POST",
        //         url: "{{ url('admin/webhosting/add-about') }}",
        //         data: formData,
        //         dataType: "json",
        //         headers: {
        //                 'X-CSRF-TOKEN': csrfToken
        //         },
        //         processData: false,
        //         contentType: false,
        //         success: function(data) {
        //             if (data.success) {
        //                 window.location.hash = '';
        //                 Swal.fire({
        //                     title: "",
        //                     text: data.message,
        //                     icon: "success"
        //                 });

        //                 // Update card content
        //                 var updatedCard = $('.showabout').find('[data-id="' + updateId + '"]').closest('.col-lg-4');
        //                 var imageUrl = '{{ asset("web/images/webhosting/") }}' + '/' + data.data.pic;
        //                 updatedCard.find('.card-body img').attr('src', imageUrl);
        //                 updatedCard.find('.card-body .abouttitle').text(data.data.title);
        //                 updatedCard.find('.card-body .aboutsubtitle').text(data.data.orange_title);
        //                 updatedCard.find('.card-body p').text(data.data.desc);
        //                  // popupContent.closest('.popup-container').hide();
        //                 var popupContainer = $('#' + updateId);
        //                //  popupContainer.removeAttr('style');
        //             }
        //         },
        //         error: function(err) {
        //             console.log(err);
        //         }
        //     })
        // });
        $(document).on('click', '.updateaboutbtn', function(event) {
            event.preventDefault();
            var popupContent = $(this).closest('.popup-container');
            var updateId = popupContent.find('.cid').val();
            // Use correct selector for the form
            var formData = new FormData(popupContent.find('#updateAboutForm')[0]);
            var csrfToken = "{{ csrf_token() }}";
            
            $.ajax({
                type: "POST",
                url: "{{ url('admin/webhosting/add-about') }}",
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
                        var imageUrl = '{{ asset("web/images/webhosting/") }}' + '/' + data.data.pic;
                        updatedCard.find('.card-body img').attr('src', imageUrl);
                        updatedCard.find('.card-body .abouttitle').text(data.data.title);
                        updatedCard.find('.card-body .aboutsubtitle').text(data.data.orange_title);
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

    //Affordable pricing ajax
    $(document).ready(function() {
        //update affordable pricing ajax
        $("#updatePricingForm").submit(function(e) {
            e.preventDefault();
            var formData = new FormData(this);
            $.ajax({
                type: "POST",
                url: "{{ url('admin/webhosting/update-price-heading') }}",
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

    //Assurance ajax
    $(document).ready(function() {
        //update Assurance ajax
        $("#updateAssuranceTitleForm").submit(function(e) {
            e.preventDefault();
            var formData = new FormData(this);
            $.ajax({
                type: "POST",
                url: "{{ url('admin/webhosting/update-assurance-heading') }}",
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
                        var updatedCard = $('#assurancesdata').closest('.showassurancedata');
                        updatedCard.append(`
                            <input type="hidden" name="slug" class="title" value="${data.data.slug}">
                            <label for="" class="text-dark">Default Title</label>
                            <input type="text" name="title" class="form-control title" value="${data.data.assurance_title}">
                            <label for="" class="text-dark">Orange Title</label>
                            <input type="text" name="orange_title" class="form-control orange_title" value="${data.data.assurance_orange_title}">
                            <label for="" class="text-dark"> <b>Sub Title</b> </label>
                            <textarea name="desc" class="form-control desc">${data.data.assurance_desc}</textarea>
                            <label for="" class="text-dark">Get Started Button Link</label>
                            <input type="text" name="link" value="${data.data.link}" class="form-control link">
                            <button class="btn btn-primary mt-3">Update</button>
                        `);
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            })
        });
        $("#addAssuranceForm").submit(function(e) {
            e.preventDefault();
            var formData = new FormData(this);
            $.ajax({
                type: "POST",
                url: "{{ url('admin/webhosting/add-assurance-card') }}",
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
                        $('#selectassurancetitle').append(`
                            <option value="${data.data.id ?? '' }">
                                ${data.data.title ?? '' }
                            </option>
                        `);
                        var originalValue = data.data.icon;
                        var cleanedValue = originalValue.replace(/<i class="([^"]+)"><\/i>/, '<i class="' + data.data.icon + '"></i>');

                        var imageUrl = '{{ asset("web/images/webhosting/") }}' + '/' + data.data.pic;
                        $('.showassurance').append(`
                        <div class="col-lg-3">
                            <div class="card shadow assurancedata" id="${data.data.id }">
                                <div class="card-header">
                                    <button data-id="${data.data.id}"  data-slug="${data.data.slug}" id="deleteassurancebtn" class="btn btn-danger deleteassurancebtn"><i
                                        class="fa fa-trash"></i></button>
                                    <a href="# ${data.data.id }"><button
                                        data-id="${data.data.id}" class="btn btn-primary updaboutbtn" id=""><i
                                                class="fas fa-edit"></i></button></a>
                                    {{-- POPUP --}}
                                    <div id=" ${data.data.id }" class="popup-container">
                                        <div class="popup-content">
                                            <a href="#" class="close">&times;</a>
                                            <form id="updateAssuranceForm" class="updateAssuranceForm"
                                                method="post" data-id="cid">
                                                <input type="hidden" id="cid"
                                                    class="cid" value="${data.data.id }"
                                                    name="cid">
                                                <input type="hidden" name="slug" class="slug"
                                                    value="${data.data.slug}">
                                                @csrf

                                                <div class="card p-2">
                                                    <h3>UPDATE VNET ASSURANCE TITLE</h3>
                                                    <div class="row">
                                                        <div class="col-lg-8">
                                                            <label for=""
                                                                class="text-dark"> Title
                                                            </label>
                                                            <input type="text" name="title"
                                                            id="updatetitle" class="form-control updatetitle"
                                                                value="${data.data.title }">
                                                        </div>
                                                        <div class="col-lg-4">
                                                            <label for=""
                                                                class="text-dark"> Icon
                                                            </label>
                                                            <input type="text" name="icon"
                                                            id="updateicon" class="form-control updateicon"
                                                                value='${cleanedValue }'>
                                                        </div>

                                                        <div class="col-lg-1">
                                                            <button id="updateassurancebtn" data-id="${data.data.id }"  class="btn btn-primary mt-3 updateassurancebtn">ADD</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                    {{-- End popup --}}
                                </div>
                                <div class="card-body">
                                    <h4 class="text-center">${data.data.icon}</h4>
                                    <h3>${data.data.title }</h3>
                                    <div class="showassurancelist-${data.data.id}" id="showassurancelist"></div>
                                </div>
                            </div>
                        </div>
                        `);
                        $('.title').val('');
                        $('.icon').val('');
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            })
        })
        //delete about ajax
        $(document).on('click', '.deleteassurancebtn', function(event) {
            event.preventDefault();
            var id = $(this).data('id');
            var slug = $(this).data('slug');
            var card = $(this).closest('.col-lg-3');
            $.ajax({
                type: "GET",
                url: "{{ url('admin/webhosting/delete-assurance') }}/" + id + '/' + slug,
                success: function(data) {
                    if (data.success) {
                        Swal.fire({
                            title: "",
                            text: data.message,
                            icon: "success"
                        });
                        card.remove();
                        $('#selectassurancetitle option[value="' + id + '"]').remove();
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            });
        });
        //update Assurance ajax
        $(".updateAssuranceForm").submit(function(e) {
            e.preventDefault();
            var popupContent = $(this).closest('.popup-content');
            var updateId = popupContent.find('.cid').val();
            var formData = new FormData(this);

            $.ajax({
                type: "POST",
                url: "{{ url('admin/webhosting/add-assurance-card') }}",
                data: formData,
                dataType: "json",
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
                        var updatedCard = $('.showassurance').find('[data-id="' + updateId + '"]').closest('.col-lg-3');
                        updatedCard.find('.card-body h4').html(data.data.icon);
                        updatedCard.find('.card-body h3').text(data.data.title);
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
        $(document).on('click', '.updateassurancebtn', function(event) {
            event.preventDefault();
            var popupContent = $(this).closest('.popup-container');
            var updateId = popupContent.find('.cid').val();
            // Use correct selector for the form
            var formData = new FormData(popupContent.find('.updateAssuranceForm')[0]);
            var csrfToken = "{{ csrf_token() }}";
            $.ajax({
                type: "POST",
                url: "{{ url('admin/sharedhosting/add-assurance-card') }}",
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
                        var updatedCard = $('.showassurance').find('[data-id="' + updateId + '"]').closest('.col-lg-3');
                        updatedCard.find('.card-body h4').html(data.data.icon);
                        updatedCard.find('.card-body h3').text(data.data.title);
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
        // add Assurance list
        $(document).on('click', '.addassurancelist', function(event) {
            event.preventDefault();
            var assurancelistdata = $(this).parents('#collapseAssure').find('.assurancedata');
            var selectedAssuranceId = $('#selectassurancetitle').val();
            $.ajax({
                type: "POST",
                url: "{{ url('admin/webhosting/add-assurance-list') }}",
                data: {
                    "_token": "{{ csrf_token() }}",
                    cid: 0,
                    card_id: $('.assurancecard_id').val(),
                    list: $('.assurancelist').val(),
                    slug: $('.slug').val(),
                },
                success: function(data) {
                    if (data.success) {
                        Swal.fire({
                            title: "",
                            text: data.message,
                            icon: "success"
                        });
                        assurancelistdata.each(function() {
                            var assuranceid = ($(this).attr('id'));
                            if (selectedAssuranceId === assuranceid) {
                                $('.showassurancelist-' + selectedAssuranceId).append(`
                                    <div class="listdata">
                                        <p class="sliderlist">
                                            ${data.data.list}
                                        </p>
                                        <button data-id="${data.data.id}" id="deleteassurancelistbtn" class="btn btn-danger deleteassurancelistbtn"><i class="fa fa-trash"></i></button>
                                        <a href="#${data.data.id }"><button
                                                class="btn btn-primary updassurancelistbtn" id=""><i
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
                                                                    id="updateasssurancelist" class="form-control updateasssurancelist"
                                                                    value="${data.data.list }"
                                                                    required>
                                                            </div>
                                                            <div class="col-lg-1">
                                                                <button id="updateassurancelistbtn" data-id="${data.data.id}"  class="btn btn-primary mt-3 updateassurancelistbtn">Update</button>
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
        //delete Assurance list ajax
        $(document).on('click', '.deleteassurancelistbtn', function(event) {
            event.preventDefault();
            var id = $(this).data('id');
            var card = $(this).closest('.listdata');
            $.ajax({
                type: "GET",
                url: "{{ url('admin/webhosting/delete-assurance-list') }}/" + id,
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
        //update Assurance list ajax
        $(document).on('click', '.updateassurancelistbtn', function(event) {
            event.preventDefault();
            var popupContent = $(this).closest('.popup-container');
            var updateId = popupContent.find('.cid').val();
            var list = popupContent.find('.updateasssurancelist').val();
            var title_id = popupContent.find('.title_id').val();
            var slug = popupContent.find('.slug').val();
            $.ajax({
                type: "POST",
                url: "{{ url('admin/webhosting/add-assurance-list') }}",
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
                        var updatedCard = $('.showassurancelist-'+ title_id).find('[data-id="' + updateId + '"]').closest('.listdata');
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

    //Migration ajax
    $(document).ready(function() {
        $("#addMigrationForm").submit(function(e) {
            e.preventDefault();
            var formData = new FormData(this);
            $.ajax({
                type: "POST",
                url: "{{ url('admin/webhosting/add-migration-card') }}",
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
                        var imageUrl = '{{ asset("web/images/webhosting/") }}' + '/' + data.data.pic;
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
                url: "{{ url('admin/webhosting/delete-migration') }}/" + id + '/' + slug,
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
        // $(document).on('click', '.updatemigbtn', function(event) {
        //     event.preventDefault();
        //     var popupContent = $(this).closest('.popup-content');
        //     var updateId = popupContent.find('.cid').val();
        //     var formData = new FormData(popupContent.find('.updateMigrationForm')[0]);
        //     var csrfToken = "{{ csrf_token() }}";
        //     $.ajax({
        //         type: "POST",
        //         url: "{{ url('admin/webhosting/add-migration-card') }}",
        //         data: formData,
        //         headers: {
        //                 'X-CSRF-TOKEN': csrfToken
        //         },
        //         dataType: "json",
        //         processData: false,
        //         contentType: false,
        //         success: function(data) {
        //             if (data.success) {
        //                 window.location.hash = '';
        //                 Swal.fire({
        //                     title: "",
        //                     text: data.message,
        //                     icon: "success"
        //                 });

        //                 // Update card content
        //                 var updatedCard = $('.showMigration').find('[data-id= "' + updateId + '"]').closest('.col-lg-3');
        //                 var imageUrl = '{{ asset("web/images/webhosting/") }}' + '/' + data.data.pic;
        //                 updatedCard.find('.card-body img').attr('src', imageUrl);
        //                 updatedCard.find('.card-body h3').text(data.data.title);
        //                 updatedCard.find('.card-body h5').text(data.data.orange_title);
        //                 updatedCard.find('.card-body p').text(data.data.link);
        //                 updatedCard.find('.card-body li').text(data.data.desc);
        //                  // popupContent.closest('.popup-container').hide();
        //                 var popupContainer = $('#' + updateId);
        //                //  popupContainer.removeAttr('style');
        //             }
        //         },
        //         error: function(err) {
        //             console.log(err);
        //         }
        //     })
        // });
        $(document).on('click', '.updatemigbtn', function(event) {
            event.preventDefault();
            var popupContent = $(this).closest('.popup-container');
            var updateId = popupContent.find('.cid').val();
            // Use correct selector for the form
            var formData = new FormData(popupContent.find('#updateMigrationForm')[0]);
            var csrfToken = "{{ csrf_token() }}";
            
            $.ajax({
                type: "POST",
                url: "{{ url('admin/webhosting/add-migration-card') }}",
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
                        var imageUrl = '{{ asset("web/images/webhosting/") }}' + '/' + data.data.pic;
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

    //WHY WE CHOOSE VNET ajax
    $(document).ready(function() {
        $(document).on('click', '.addsupport', function(event) {
            event.preventDefault();
            $.ajax({
                type: "POST",
                url: "{{ url('admin/webhosting/add-support-card') }}",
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

                        // Use a regular expression to replace the entire <i> tag
                        var cleanedValue = originalValue.replace(/<i class="([^"]+)"><\/i>/, '<i class="' + data.data.icon + '"></i>');

                        $('.showsupport').append(`
                        <div class="col-lg-4">
                            <div class="card shadow supportdata" id="${data.data.id }">
                                <div class="card-header">
                                    <button data-id="${data.data.id }"  data-slug="${data.data.slug }" id="deletesupportbtn" class="btn btn-danger deletesupportbtn"><i
                                            class="fa fa-trash"></i></button>
                                    <a href="# ${data.data.id }"><button
                                        data-id="${data.data.id }" class="btn btn-primary updsupportbtn" id=""><i
                                                class="fas fa-edit"></i></button></a>
                                    {{-- POPUP --}}
                                    <div id=" ${data.data.id}" class="popup-container">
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
                                                    <h3>UPDATE ADD WHY WE CHOOSE VNET </h3>

                                                    <div class="row">

                                                        <div class="col-lg-6">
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
                                                            <textarea name="desc" id="updatedesc" class="form-control updatedesc">${data.data.desc}</textarea>
                                                        </div>
                                                        <div class="col-lg-6">
                                                            <a href="https://fontawesome.com/icons"
                                                                target="_blank">View Icon
                                                                List</a><br>
                                                            <label for=""
                                                                class="text-dark"> Icon
                                                            </label>
                                                            <input type="text" name="icon"
                                                            id="updateicon" class="form-control updateicon"
                                                                value='${cleanedValue}'>
                                                        </div>
                                                        <div class="col-lg-6">
                                                            <button
                                                            id="updatesupportbtn" data-id="${data.data.id }"  class="btn btn-primary mt-3 updatesupportbtn">Update</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                    {{-- End popup --}}
                                </div>
                                <div class="card-body">
                                    <h4 class="text-center">${data.data.icon}</h4>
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
        //update Support title data ajax
        $("#updateSupportForm").submit(function(e) {
            e.preventDefault();
            var formData = new FormData(this);
            $.ajax({
                type: "POST",
                url: "{{ url('admin/webhosting/update-support-heading') }}",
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
                        var updatedCard = $('#supportsdata').closest('.showsupportdata');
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
        //delete Support ajax
        $(document).on('click', '.deletesupportbtn', function(event) {
            event.preventDefault();
            var id = $(this).data('id');
            var slug = $(this).data('slug');
            var card = $(this).closest('.col-lg-4');
            $.ajax({
                type: "GET",
                url: "{{ url('admin/webhosting/delete-feature') }}/" + id + '/' + slug,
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
                url: "{{ url('admin/webhosting/add-support-card') }}",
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
                        var updatedCard = $('.showsupport').find('[data-id="' + updateId + '"]').closest('.col-lg-4');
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

    //Feature ajax
    $(document).ready(function() {
        //update Feature title data ajax
        $("#updateFeatureForm").submit(function(e) {
            e.preventDefault();
            var formData = new FormData(this);
            $.ajax({
                type: "POST",
                url: "{{ url('admin/webhosting/update-feature-heading') }}",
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
                url: "{{ url('admin/webhosting/add-feature') }}",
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
                url: "{{ url('admin/webhosting/delete-feature') }}/" + id + '/' + slug,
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
                url: "{{ url('admin/webhosting/add-feature') }}",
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

    //DATA CENTER SECURITY ajax
    $(document).ready(function() {
        //update SECURITY title data ajax
        $("#updateSecurityForm").submit(function(e) {
            e.preventDefault();
            var formData = new FormData(this);
            $.ajax({
                type: "POST",
                url: "{{ url('admin/webhosting/update-server-heading') }}",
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
                        var updatedCard = $('#securitydata').closest('.showsecuritydata');
                        updatedCard.append(`
                        <input type="hidden" name="slug" class="title" value="${data.data.slug}">
                            <label for="" class="text-dark">Default Title</label>
                            <input type="text" name="title" class="form-control title" value="${data.data.server_title}">
                            <label for="" class="text-dark">Orange Title</label>
                            <input type="text" name="orange_title" class="form-control orange_title" value="${data.data.server_orange_title}">
                            <label for="" class="text-dark"> <b>Sub Title</b> </label>
                            <textarea name="desc" class="form-control desc">${data.data.server_desc}</textarea>
                            <button class="btn btn-primary mt-3">Update</button>
                        `);
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            })
        });
        //add DATA CENTER SECURITY ajax
        $("#addServerForm").submit(function(e) {
            e.preventDefault();
            var formData = new FormData(this);
            $.ajax({
                type: "POST",
                url: "{{ url('admin/webhosting/add-server-card') }}",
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
                        var imageUrl = '{{ asset("web/images/webhosting/") }}' + '/' + data.data.pic;
                        $('.showserver').append(`
                        <div class="col-lg-3 data"  id="${data.data.id }">
                            <div class="card shadow">
                                <div class="card-header">
                                    <button data-id="${data.data.id}"  data-slug="${data.data.slug }" id="deleteserverbtn" class="btn btn-danger deleteserverbtn"><i
                                            class="fa fa-trash"></i></button>
                                    <a href="# ${data.data.title }"><button
                                        data-id="${data.data.id }" class="btn btn-primary updserverbtn"><i
                                                class="fas fa-edit"></i></button></a>
                                    {{-- POPUP --}}
                                    <div id=" ${data.data.title }" class="popup-container">
                                        <div class="popup-content">
                                            <a href="#" class="close">&times;</a>
                                            <form id="updateServerForm"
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
                                                    <h3>UPDATE DATA CENTER SECURITY</h3>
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
                                                            <button id="updateserverbtn" data-id="${data.data.id }"  class="btn btn-primary mt-3 updateserverbtn">Update</button>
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
                                    <p class="serverdesc">${data.data.desc }</p>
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
        //delete SECURITY ajax
        $(document).on('click', '.deleteserverbtn', function(event) {
            event.preventDefault();
            var id = $(this).data('id');
            var slug = $(this).data('slug');
            var card = $(this).closest('.col-lg-3');
            $.ajax({
                type: "GET",
                url: "{{ url('admin/webhosting/delete-feature') }}/" + id + '/' + slug,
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
        //update SECURITY ajax
        // $(".updateserverbtn").click(function(e) {
        //     e.preventDefault();
        //     var popupContent = $(this).closest('.popup-content');
        //     var updateId = popupContent.find('.cid').val();
        //     var formData = new FormData(popupContent.find('.updateServerForm')[0]);
        //     var csrfToken = "{{ csrf_token() }}";
        //     $.ajax({
        //         type: "POST",
        //         url: "{{ url('admin/webhosting/add-server-card') }}",
        //         data: formData,
        //         dataType: "json",
        //         headers: {
        //                 'X-CSRF-TOKEN': csrfToken
        //         },
        //         processData: false,
        //         contentType: false,
        //         success: function(data) {
        //             if (data.success) {
        //                 window.location.hash = '';
        //                 Swal.fire({
        //                     title: "",
        //                     text: data.message,
        //                     icon: "success"
        //                 });

        //                 // Update card content
        //                 var updatedCard = $('.showserver').find('[data-id="' + updateId + '"]').closest('.col-lg-3');
        //                 var imageUrl = '{{ asset("web/images/webhosting/") }}' + '/' + data.data.pic;
        //                 updatedCard.find('.card-body img').attr('src', imageUrl);
        //                 updatedCard.find('.card-body h3').text(data.data.title);
        //                 updatedCard.find('.card-body p').text(data.data.desc);
        //                 // popupContent.closest('.popup-container').hide();
        //                 var popupContainer = $('#' + updateId);
        //                 //  popupContainer.removeAttr('style');
        //             }
        //         },
        //         error: function(err) {
        //             console.log(err);
        //         }
        //     })
        // });
        $(document).on('click', '.updateserverbtn', function(event) {
            event.preventDefault();
            var popupContent = $(this).closest('.popup-container');
            var updateId = popupContent.find('.cid').val();
            // Use correct selector for the form
            var formData = new FormData(popupContent.find('#updateServerForm')[0]);
            var csrfToken = "{{ csrf_token() }}";
            
            $.ajax({
                type: "POST",
                url: "{{ url('admin/webhosting/add-server-card') }}",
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
                        var updatedCard = $('.showserver').find('[data-id="' + updateId + '"]').closest('.col-lg-3');
                        var imageUrl = '{{ asset("web/images/webhosting/") }}' + '/' + data.data.pic;
                        updatedCard.find('.card-body img').attr('src', imageUrl);
                        updatedCard.find('.card-body h3').text(data.data.title);
                        updatedCard.find('.card-body .serverdesc').text(data.data.desc);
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

    // TECHNICAL FEATURE ajax
    $(document).ready(function() {
        //update TECHNICAL title data ajax
        $("#updateTechForm").submit(function(e) {
            e.preventDefault();
            var formData = new FormData(this);
            $.ajax({
                type: "POST",
                url: "{{ url('admin/webhosting/update-tech-heading') }}",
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
                        var updatedCard = $('#techdata').closest('.showtechdata');
                        updatedCard.append(`
                        <input type="hidden" name="slug" class="title" value="${data.data.slug}">
                            <label for="" class="text-dark">Default Title</label>
                            <input type="text" name="title" class="form-control title" value="${data.data.tech_title}">
                            <label for="" class="text-dark">Orange Title</label>
                            <input type="text" name="orange_title" class="form-control orange_title" value="${data.data.tech_orange_title}">
                            <label for="" class="text-dark"> <b>Sub Title</b> </label>
                            <textarea name="desc" class="form-control desc">${data.data.tech_desc}</textarea>
                            <button class="btn btn-primary mt-3">Update</button>
                        `);
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            })
        });
        //add TECHNICAL ajax
        $(document).on('click', '.addtech', function(event) {
            event.preventDefault();
            $.ajax({
                type: "POST",
                url: "{{ url('admin/webhosting/add-technical-card') }}",
                data: {
                    "_token": "{{ csrf_token() }}",
                    cid: 0,
                    title: $('.techtitle').val(),
                    slug: $('.slug').val(),
                },
                success: function(data) {
                    if (data.success) {
                        Swal.fire({
                            title: "",
                            text: data.message,
                            icon: "success"
                        });
                        $('#selecttechcard').append(`
                            <option value="${data.data.id}">
                                        ${data.data.title}
                                </option>
                        `);
                        $('.showtech').append(`
                        <div class="col-lg-3">
                            <div class="card shadow technicaldata" id="${data.data.id}">
                                <div class="card-header">
                                    <button data-id="${data.data.id}"  data-slug="${data.data.slug}" id="deletetechbtn" class="btn btn-danger deletetechbtn"><i
                                                class="fa fa-trash"></i></button>
                                    <a href="# ${data.data.id }"><button
                                        data-id="${data.data.id}" class="btn btn-primary updbtn"><i
                                                class="fas fa-edit"></i></button></a>
                                    {{-- POPUP --}}
                                    <div id=" ${data.data.id }" class="popup-container">
                                        <div class="popup-content">
                                            <a href="#" class="close">&times;</a>
                                            <form
                                                method="post" data-id="cid"
                                                enctype="multipart/form-data">
                                                <input type="hidden" id="cid"
                                                    class="cid" value="${data.data.id }"
                                                    name="cid">
                                                <input type="hidden" id="old_pic"
                                                    class="old_pic"
                                                    value="${data.data.pic }"
                                                    name="old_pic">
                                                @csrf
                                                <input type="hidden" name="slug" class="slug"
                                                    value="${data.data.slug ?? '' }">
                                                <div class="card p-2">
                                                    <h3>UPDATE TECHNICAL FEATURE TITLE</h3>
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
                                                            <button id="updatetechbtn" data-id="${data.data.id }"  class="btn btn-primary mt-3 updatetechbtn">ADD</button>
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
                                    <div class="showtechlist-${data.data.id}" id="showtechlist"></div>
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
        //delete TECHNICAL ajax
        $(document).on('click', '.deletetechbtn', function(event) {
            event.preventDefault();
            var id = $(this).data('id');
            var slug = $(this).data('slug');
            var card = $(this).closest('.col-lg-3');
            $.ajax({
                type: "GET",
                url: "{{ url('admin/webhosting/delete-technical') }}/" + id + '/' + slug,
                success: function(data) {
                    if (data.success) {
                        Swal.fire({
                            title: "",
                            text: data.message,
                            icon: "success"
                        });
                        card.remove();
                        $('#selecttechcard option[value="' + id + '"]').remove();
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            });
        });
        //update TECHNICAL ajax
        $(document).on('click', '.updatetechbtn', function(event) {
            event.preventDefault();
            var popupContent = $(this).closest('.popup-content');
            var updateId = popupContent.find('.cid').val();
            var title = popupContent.find('.updatetitle').val();
            var slug = popupContent.find('.slug').val();

            $.ajax({
                type: "POST",
                url: "{{ url('admin/webhosting/add-technical-card') }}",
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
                        var optionToUpdate = $('#selecttechcard option[value="' + data.data.id + '"]');
                        if (optionToUpdate.length > 0) {
                            optionToUpdate.text(data.data.title);
                        } else {
                            // If the option doesn't exist, append a new one
                            $('#selecttechcard').append(`
                                <option value="${data.data.id}">
                                    ${data.data.title}
                                </option>
                            `);
                        }
                        var updatedCard = $('.showtech').find('[data-id="' + updateId + '"]').closest('.col-lg-3');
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
        // add TECHNICAL list ajax
        $("#addTechListForm").submit(function(event) {
            event.preventDefault();
            var formData = new FormData(this);
            var techlistdata = $(this).parents('#collapseTech').find('.technicaldata');
            var selectedTechId = $('#selecttechcard').val();
        
            // Append the selected technical card's id to the form data
            formData.append('title_id', selectedTechId);
            $.ajax({
                type: "POST",
                url: "{{ url('admin/webhosting/add-technical-list') }}",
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
                        // $('.showtechlist')
                        techlistdata.each(function() {
                            var techid = ($(this).attr('id'));
                            var imageUrl = '{{ asset("web/images/webhosting/") }}' + '/' + data.data.pic;
                            if (selectedTechId === techid) {
                                $('.showtechlist-' + selectedTechId).append(`
                                <div class="listtechdata" data-id="${data.data.id}" data-tech-id="${selectedTechId}">
                                    <p class="mt-3 mb-2"> ${data.data.list }</p>
                                    <img class="mb-3" src="${imageUrl}" alt="Proudct-pic" width="150" height="150">
                                    <button data-id="${data.data.id}"  data-slug="${data.data.slug}" id="deletetechlistbtn" class="btn btn-danger deletetechlistbtn"><i
                                        class="fa fa-trash"></i></button>
                                    <a href="#${data.data.list }"><button
                                        class="btn btn-primary updtechlistbtn"><i
                                                class="fas fa-edit"></i></button></a>
                                    {{-- POPUP LIST --}}
                                    <div id="${data.data.list }" class="popup-container">
                                        <div class="popup-content">
                                            <a href="#" class="close">&times;</a>
                                            <form id="updateTechListForm" class="updateTechListForm"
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
                                                <input type="hidden" id="old_pic"
                                                    class="old_pic"
                                                    value="${data.data.pic }"
                                                    name="old_pic">
                                                @csrf
                                                <input type="hidden" name="slug" class="slug"
                                                    value="${data.data.slug ?? '' }">
                                                <div class="card p-2">
                                                    <h3>UPDATE TECHNICAL FEATURE LIST</h3>
                                                    <div class="row">
                                                        <div class="col-lg-8">
                                                            <label for=""
                                                                class="text-dark">
                                                                list
                                                            </label>
                                                            <input type="text"
                                                                name="list"
                                                                id="updatetechlist" class="form-control updatetechlist"
                                                                value="${data.data.list }"
                                                                required>
                                                            <label for=""
                                                                class="text-dark">
                                                                Select
                                                                Image </label>
                                                            <input type="file"
                                                                name="pic"
                                                                id="updatetechpic" class="form-control updatetechpic"
                                                                required><img
                                                                src="${imageUrl}"
                                                                alt="#" width="100">
                                                        </div>
                                                        <div class="col-lg-1">
                                                            <button id="updatetechlistbtn" data-id="${data.data.id}"  class="btn btn-primary mt-3 updatetechlistbtn">Update</button>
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
                     
                        // <div class="listtechdata" data-id="${data.data.id}" data-tech-id="${selectedTechId}">
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            })
        });
        //delete TECHNICAL list ajax
        $(document).on('click', '.deletetechlistbtn', function(event) {
            event.preventDefault();
            var id = $(this).data('id');
            var slug =  $(this).data('.slug');
            var card = $(this).closest('.listtechdata');
            $.ajax({
                type: "GET",
                url: "{{ url('admin/webhosting/delete-tech-list') }}/" + id + '/' + slug,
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
        //update TECHNICAL list ajax
        $(document).on('click', '.updatetechlistbtn', function(event) {
            event.preventDefault();
            var popupContent = $(this).closest('.popup-container');
            var updateId = popupContent.find('.cid').val();
            var formData = new FormData(popupContent.find('.updateTechListForm')[0]);
            var csrfToken = "{{ csrf_token() }}";
            $.ajax({
                type: "POST",
                url: "{{ url('admin/webhosting/add-technical-list') }}",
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
                        var updatedCard = $('.listtechdata[data-id="' + updateId + '"]');
                        var imageUrl = '{{ asset("web/images/webhosting/") }}' + '/' + data.data.pic;
                        updatedCard.find('p').text(data.data.list);
                        updatedCard.find('img').attr('src', imageUrl);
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
    });

    // Benefit ajax
    $(document).ready(function() {
        //update Benefit title ajax
        $("#updateBenefittitleForm").submit(function(e) {
            e.preventDefault();
            var formData = new FormData(this);
            $.ajax({
                type: "POST",
                url: "{{ url('admin/webhosting/update-benifits-heading') }}",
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
                        var updatedCard = $('.Benefitsdata').closest('.showBenefitdata');
                        updatedCard.append(`
                        <input type="hidden" name="slug" class="title" value="${data.data.slug}">
                            <label for="" class="text-dark">Default Title</label>
                            <input type="text" name="title" class="form-control title" value="${data.data.benefits_title}">
                            <label for="" class="text-dark">Orange Title</label>
                            <input type="text" name="orange_title" class="form-control orange_title" value="${data.data.benefits_orange_title}">
                            <label for="" class="text-dark"> <b>Sub Title</b> </label>
                            <textarea name="desc" class="form-control desc">${data.data.benefits_desc}</textarea>
                            <button class="btn btn-primary mt-3">Update</button>
                        `);
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            })
        });
        
        $("#addBenefitForm").submit(function(e) {
            e.preventDefault();
            var formData = new FormData(this);
            $.ajax({
                type: "POST",
                url: "{{ url('admin/webhosting/add-benefits-card') }}",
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
                        var imageUrl = '{{ asset("web/images/webhosting/") }}' + '/' + data.data.pic;
                        $('.showbenefit').append(`
                        <div class="col-lg-4">
                            <div class="card shadow benefitdata" id="${data.data.id }">
                                <div class="card-header">
                                    <button data-id="${data.data.id}"  data-slug="${data.data.slug}" id="deletebenefitbtn" class="btn btn-danger deletebenefitbtn"><i
                                                class="fa fa-trash"></i></button></a>
                                    <a href="# ${data.data.id }"><button
                                        data-id="${data.data.id }" class="btn btn-primary updbenefitbtn"><i
                                                class="fas fa-edit"></i></button></a>
                                    {{-- POPUP --}}
                                    <div id=" ${data.data.id }" class="popup-container">
                                        <div class="popup-content">
                                            <a href="#" class="close">&times;</a>
                                            <form id="updateBenefitForm" class="updateBenefitForm"
                                                method="post" enctype="multipart/form-data"
                                                id="post-form" data-id="cid">
                                                <input type="hidden" name="slug" class="slug"
                                                    value="${data.data.slug ?? '' }">
                                                <input type="hidden" id="cid"
                                                    class="cid" value="${data.data.id }"
                                                    name="cid">
                                                <input type="hidden" id="old_pic"
                                                    class="old_pic"
                                                    value="${data.data.id }"
                                                    name="old_pic">
                                                @csrf
                                                <div class="card p-2">
                                                    <h3>UPDATE BENEFITS</h3>
                                                    <div class="row">
                                                        <div class="col-lg-6">
                                                            <label for=""
                                                                class="text-dark"> Title
                                                            </label>
                                                            <input type="text" name="title"
                                                                id="updatetitle" class="form-control updatetitle"
                                                                value="${data.data.title }"
                                                                required>
                                                            <input type="hidden" id="old_pic"
                                                                class="old_pic"
                                                                value="${data.data.pic }"
                                                                name="old_pic">
                                                        </div>
                                                        <div class="col-lg-6">
                                                            <label for=""
                                                                class="text-dark">
                                                                Description</label>
                                                            <textarea name="desc" id="updatesubtitle" class="form-control updatesubtitle">${data.data.desc }</textarea>
                                                        </div>
                                                        <div class="col-lg-6">
                                                            <label for=""
                                                                class="text-dark">Button
                                                                Link 1</label>
                                                            <input type="text" name="link"
                                                                id="updatelink" class="form-control updatelink"
                                                                value="${data.data.link }">
                                                        </div>
                                                        <div class="col-lg-6">
                                                            <label for=""
                                                                class="text-dark">Button
                                                                Link 2</label>
                                                            <input type="text"
                                                                name="link_one"
                                                                id="updatelink_one" class="form-control updatelink_one"
                                                                value="${data.data.link_one }">
                                                        </div>
                                                        <div class="col-lg-6">
                                                            <label for=""
                                                                class="text-dark"> Select
                                                                PNG
                                                                Image </label>
                                                            <input type="file" name="pic"
                                                                id="updatepic" class="form-control updatepic">
                                                            <img src="${imageUrl}"
                                                                alt="Proudct-pic" width="150"
                                                                height="150">
                                                        </div>

                                                        <div class="col-lg-1">
                                                            <button
                                                            id="updatebenefitbtn" data-id="${data.data.id }"  class="btn btn-primary mt-3 updatebenefitbtn">Update</button>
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
                                        alt="" width="150" height="150">
                                    <h3>${data.data.title }</h3>
                                    <p class="benefitdesc">${data.data.desc }</p>
                                    <p class="benefitlink">${data.data.link }</p>
                                    <p class="benefitlink_one">${data.data.link_one }</p>
                                </div>
                            </div>
                        </div>
                        `);
                        $('.title').val('');
                        $('.link').val('');
                        $('.link_one').val('');
                        $('.desc').val('')
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            })
        })
        //delete Benefit ajax
        $(document).on('click', '.deletebenefitbtn', function(event) {
            event.preventDefault();
            var id = $(this).data('id');
            var slug = $(this).data('slug');
            var card = $(this).closest('.col-lg-4');
            $.ajax({
                type: "GET",
                url: "{{ url('admin/webhosting/delete-image-feature') }}/" + id + '/' + slug,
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
        //update Benefit ajax
        // $(".updatebenefitbtn").click(function(e) {
        //     e.preventDefault();
        //     var popupContent = $(this).closest('.popup-content');
        //     var updateId = popupContent.find('.cid').val();
        //     var formData = new FormData(popupContent.find('.updateBenefitForm')[0]);
        //     var csrfToken = "{{ csrf_token() }}";
            
        //     $.ajax({
        //         type: "POST",
        //         url: "{{ url('admin/webhosting/add-benefits-card') }}",
        //         data: formData,
        //         dataType: "json",
        //         headers: {
        //                 'X-CSRF-TOKEN': csrfToken
        //         },
        //         processData: false,
        //         contentType: false,
        //         success: function(data) {
        //             if (data.success) {
        //                 window.location.hash = '';
        //                 Swal.fire({
        //                     title: "",
        //                     text: data.message,
        //                     icon: "success"
        //                 });

        //                 // Update card content
        //                 var updatedCard = $('.showbenefit').find('[data-id="' + updateId + '"]').closest('.col-lg-4');
        //                 var imageUrl = '{{ asset("web/images/webhosting/") }}' + '/' + data.data.pic;
        //                 updatedCard.find('.card-body img').attr('src', imageUrl);
        //                 updatedCard.find('.card-body h3').text(data.data.title);
        //                 updatedCard.find('.card-body .benefitdesc').text(data.data.desc);
        //                 updatedCard.find('.card-body .benefitlink').text(data.data.link);
        //                 updatedCard.find('.card-body .benefitlink_one').text(data.data.link_one);
        //                  // popupContent.closest('.popup-container').hide();
        //                 var popupContainer = $('#' + updateId);
        //                //  popupContainer.removeAttr('style');
        //             }
        //         },
        //         error: function(err) {
        //             console.log(err);
        //         }
        //     })
        // });
        $(document).on('click', '.updatebenefitbtn', function(event) {
            event.preventDefault();
            var popupContent = $(this).closest('.popup-container');
            var updateId = popupContent.find('.cid').val();
            // Use correct selector for the form
            var formData = new FormData(popupContent.find('#updateBenefitForm')[0]);
            var csrfToken = "{{ csrf_token() }}";
            
            $.ajax({
                type: "POST",
                url: "{{ url('admin/webhosting/add-benefits-card') }}",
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
                        var updatedCard = $('.showbenefit').find('[data-id="' + updateId + '"]').closest('.col-lg-4');
                        var imageUrl = '{{ asset("web/images/webhosting/") }}' + '/' + data.data.pic;
                        updatedCard.find('.card-body img').attr('src', imageUrl);
                        updatedCard.find('.card-body h3').text(data.data.title);
                        updatedCard.find('.card-body .benefitdesc').text(data.data.desc);
                        updatedCard.find('.card-body .benefitlink').text(data.data.link);
                        updatedCard.find('.card-body .benefitlink_one').text(data.data.link_one);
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

    //WHAT YOU GET ajax
    $(document).ready(function() {
        //update WHAT YOU GET title data ajax
        $("#updateAnytimetitleForm").submit(function(e) {
            e.preventDefault();
            var formData = new FormData(this);
            $.ajax({
                type: "POST",
                url: "{{ url('admin/webhosting/update-anytime-heading') }}",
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
                        var updatedCard = $('.Anytimesdata').closest('.showAnytimedata');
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

        $(document).on('click', '.addAnytime', function(event) {
            event.preventDefault();
            $.ajax({
                type: "POST",
                url: "{{ url('admin/webhosting/add-anytime-card') }}",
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

                        // Use a regular expression to replace the entire <i> tag
                        var cleanedValue = originalValue.replace(/<i class="([^"]+)"><\/i>/, '<i class="' + data.data.icon + '"></i>');
                        $('.showAnytime').append(`
                        <div class="col-lg-4">
                            <div class="card shadow anytimedata" id="${data.data.id }">
                                <div class="card-header">
                                        <button data-id="${data.data.id }"  data-slug="${data.data.slug }" id="deleteanytimebtn" class="btn btn-danger deleteanytimebtn"><i
                                                class="fa fa-trash"></i></button>
                                    <a href="# ${data.data.title }"><button
                                        data-id="${data.data.id }" class="btn btn-primary updanytimebtn"><i
                                                class="fas fa-edit"></i></button></a>
                                    {{-- POPUP --}}
                                    <div id=" ${data.data.title }" class="popup-container">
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
                                                    value="{{ $slug ?? '' }}">
                                                <div class="card p-2">
                                                    <h3>UPDATE WHAT YOU GET</h3>
                                                    <a href="https://fontawesome.com/icons"
                                                        target="_blank">View Icon List</a>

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
                                                                class="text-dark"> Icon
                                                            </label>
                                                            <input type="text" name="icon"
                                                                id="updateicon" class="form-control updateicon" 
                                                                value='${cleanedValue }'>
                                                        </div>
                                                        <div class="col-lg-6">
                                                            <label for=""
                                                                class="text-dark">Card
                                                                Link</label>
                                                            <input type="text" name="link"
                                                                id="updatelink" class="form-control updatelink" 
                                                                value="${data.data.link }">
                                                        </div>
                                                        <div class="col-lg-3">
                                                            <button
                                                            id="updateanytimebtn" data-id="${data.data.id }"  class="btn btn-primary mt-3 updateanytimebtn">update</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                    {{-- End popup --}}
                                </div>
                                <div class="card-body">
                                    <h4 class="text-center">${data.data.icon}</h4>
                                    <h3>${data.data.title }</h3>
                                    <p>${data.data.link }</p>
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
        //delete WHAT YOU GET ajax
        $(document).on('click', '.deleteanytimebtn', function(event) {
            event.preventDefault();
            var id = $(this).data('id');
            var slug = $(this).data('slug');
            var card = $(this).closest('.col-lg-4');
            $.ajax({
                type: "GET",
                url: "{{ url('admin/webhosting/delete-feature') }}/" + id + '/' + slug,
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
                url: "{{ url('admin/webhosting/add-anytime-card') }}",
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
                        var updatedCard = $('.showAnytime').find('[data-id="' + updateId + '"]').closest('.col-lg-4');
                        updatedCard.find('.card-body h4').html(data.data.icon);
                        updatedCard.find('.card-body h3').text(data.data.title);
                        updatedCard.find('.card-body p').text(data.data.link);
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

</script>