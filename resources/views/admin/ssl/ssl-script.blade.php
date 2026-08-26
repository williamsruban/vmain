<script>
    //Seo ajax
    $(document).ready(function() {
        $(document).on('click', '.addseo', function(event) {
            event.preventDefault();
            $.ajax({
                type: "POST",
                url: "{{ url('admin/ssl/add-seo-card') }}",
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
                url: "{{ url('admin/ssl/delete-ssl-feature') }}/" + id + '/' + slug,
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
                url: "{{ url('admin/ssl/add-seo-card') }}",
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
                }
            })
        });
    });

    //Choose Brand or Product ajax
    $(document).ready(function() {
        $("#AddSSLpage").submit(function(e) {
            event.preventDefault();
            var slug = $(this).data('slug');
            var formData = new FormData(this);
            $.ajax({
                type: "POST",
                url: "{{ url('admin/ssl/edit/') }}/" + slug,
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
                        $('#showsslpage').append(`
                            <h3>Choose Page</h3>
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="ssl_page"
                                            id="brand" value="brand"
                                            ${data.data.ssl_page == 'brand' ? 'checked' : ''}>
                                        <label class="form-check-label" for="brand">
                                            Brand
                                        </label>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="ssl_page"
                                            id="product" value="product"
                                            ${data.data.ssl_page == 'product' ? 'checked' : ''}>
                                        <label class="form-check-label" for="product">
                                            Product
                                        </label>
                                    </div>
                                </div>
                                <div class="col-lg-1">
                                    <button id="addssl_page" class="btn btn-primary mt-3 addssl_page">submit</button>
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

        // Change event for radio buttons
        $('input[name="ssl_page"]').change(function() {
            var selectedPage = $(this).val();
            // Perform actions based on the selected page
            if (selectedPage === 'brand') {
                // Show the content for brand
                $('.showbrand').show();
                $('.showproduct').hide();
            } else if (selectedPage === 'product') {
                // Show the content for product
                $('.showproduct').show();
                $('.showbrand').show(); 
            }
        });

        // Trigger the change event initially to reflect the default selection
        $('input[name="ssl_page"]:checked').trigger('change');
    });

    //Slider ajax
    $(document).ready(function() {
        $("#addSliderForm").submit(function(e) {
            e.preventDefault();
            var formData = new FormData(this);
            $.ajax({
                type: "POST",
                url: "{{ url('admin/ssl/add-slider') }}",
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
                    console.log(err);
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
                url: "{{ url('admin/ssl/delete-slider') }}/" + id + '/' + slug,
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
                url: "{{ url('admin/ssl/add-slider') }}",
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
                url: "{{ url('admin/ssl/add-slider-list') }}",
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
                url: "{{ url('admin/ssl/delete-slider-list') }}/" + id,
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
                url: "{{ url('admin/ssl/add-slider-list') }}",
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

    // SSL BENEFITS ajax
    $(document).ready(function() {
        //update BENEFITS title data ajax
        $("#updateBenefitsForm").submit(function(e) {
            e.preventDefault();
            var formData = new FormData(this);
            $.ajax({
                type: "POST",
                url: "{{ url('admin/ssl/update-benefits-heading') }}",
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
                        var updatedCard = $('#benefit').closest('.showbenefit');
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
        //add  SSL BENEFITS ajax
        $("#addBenefitForm").submit(function(e) {
            e.preventDefault();
            var formData = new FormData(this);
            $.ajax({
                type: "POST",
                url: "{{ url('admin/ssl/add-benefits') }}",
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
                        var imageUrl = '{{ asset("web/images/ssl/") }}' + '/' + data.data.pic;
                        $('.showbenefits').append(`
                        <div class="col-lg-4">
                            <div class="card shadow benefitsdata"  id="${data.data.id }">
                                <div class="card-header">
                                    <button data-id="${data.data.id}"  data-slug="${data.data.slug }" id="deletebenefitsbtn" class="btn btn-danger deletebenefitsbtn"><i
                                            class="fa fa-trash"></i></button>
                                    <a href="# ${data.data.title }"><button
                                        data-id="${data.data.id }" class="btn btn-primary updbenefitsbtn"><i
                                                class="fas fa-edit"></i></button></a>
                                    {{-- POPUP --}}
                                    <div id=" ${data.data.title }" class="popup-container">
                                        <div class="popup-content">
                                            <a href="#" class="close">&times;</a>
                                            <form id="updateBenefitForm"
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
                                                    <h3>UPDATE SSL BENEFITS CARD</h3>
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
                                                            <button id="updatebenefitsbtn" data-id="${data.data.id }"  class="btn btn-primary mt-3 updatebenefitsbtn">Update</button>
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
                                    <p class="benefitsdesc">${data.data.desc }</p>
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
        //delete BENEFITS ajax
        $(document).on('click', '.deletebenefitsbtn', function(event) {
            event.preventDefault();
            var id = $(this).data('id');
            var slug = $(this).data('slug');
            var card = $(this).closest('.col-lg-4');
            $.ajax({
                type: "GET",
                url: "{{ url('admin/ssl/delete-benefits-feature') }}/" + id + '/' + slug,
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
        //update BENEFITS ajax
        $(document).on('click', '.updatebenefitsbtn', function(event) {
            event.preventDefault();
            var popupContent = $(this).closest('.popup-container');
            var updateId = popupContent.find('.cid').val();
            // Use correct selector for the form
            var formData = new FormData(popupContent.find('#updateBenefitForm')[0]);
            var csrfToken = "{{ csrf_token() }}";
            
            $.ajax({
                type: "POST",
                url: "{{ url('admin/ssl/add-benefits') }}",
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
                        var updatedCard = $('.showbenefits').find('[data-id="' + updateId + '"]').closest('.col-lg-4');
                        var imageUrl = '{{ asset("web/images/ssl/") }}' + '/' + data.data.pic;
                        updatedCard.find('.card-body img').attr('src', imageUrl);
                        updatedCard.find('.card-body h3').text(data.data.title);
                        updatedCard.find('.card-body .benefitsdesc').text(data.data.desc);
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
                url: "{{ url('admin/ssl/update-price-heading') }}",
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

    //SSL INSTALLATION ajax
    $(document).ready(function() {
        //update SSL INSTALLATION title data ajax
        $("#updateInstallationForm").submit(function(e) {
            e.preventDefault();
            var formData = new FormData(this);
            $.ajax({
                type: "POST",
                url: "{{ url('admin/ssl/update-installation-heading') }}",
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
                        var updatedCard = $('#installationsdata').closest('.showinstallationsdata');
                        updatedCard.append(`
                        <input type="hidden" name="slug" class="title" value="${data.data.slug}">
                            <label for="" class="text-dark">Default Title</label>
                            <input type="text" name="title" class="form-control title" value="${data.data.ssl_installation_title}">
                            <label for="" class="text-dark">Orange Title</label>
                            <input type="text" name="orange_title" class="form-control orange_title" value="${data.data.ssl_installation_orange_title}">
                            <label for="" class="text-dark"> <b>Sub Title</b> </label>
                            <textarea name="desc" class="form-control desc">${data.data.ssl_installation_desc}</textarea>
                            <button class="btn btn-primary mt-3">Update</button>
                        `);
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            })
        });
        //add SSL INSTALLATION ajax
        $("#addInstallationsForm").submit(function(e) {
            e.preventDefault();
            var formData = new FormData(this);
            $.ajax({
                type: "POST",
                url: "{{ url('admin/ssl/add-installation') }}",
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
                                }[match];
                            });
                        }
                        var imageUrl = '{{ asset("web/images/ssl/") }}' + '/' + data.data.pic;
                        var listHtml = escapeHTML(data.data.list ?? '');
                        $('.showdinstallation').append(`
                        <div class="col-lg-4 col-md-4 col-sm-12">
                            <div class="card shadow installationdata"  id="${data.data.id }">
                                <div class="card-header">
                                    <button data-id="${data.data.id}"  data-slug="${data.data.slug}" id="deleteinstallationbtn" class="btn btn-danger deleteinstallationbtn"><i
                                            class="fa fa-trash"></i></button>
                                    <a href="# ${data.data.id }"><button data-id="${data.data.id}" class="btn btn-primary updainstallationbtn"><i
                                                class="fas fa-edit"></i></button></a>
                                    {{-- POPUP --}}
                                    <div id=" ${data.data.id }" class="popup-container">
                                        <div class="popup-content">
                                            <a href="#" class="close">&times;</a>
                                            <div class="card-body">
                                                <div class="card-wrap">
                                                    <form id="updateInstallationsForm"
                                                        method="post" enctype="multipart/form-data"
                                                        id="post-form" data-id="cid">
                                                        <input type="hidden" id="cid"
                                                            class="cid" value="${data.data.id }"
                                                            name="cid">
                                                        @csrf
                                                        <input type="hidden" name="slug" class="slug"
                                                            value="${data.data.slug }">
                                                        <h3>UPDATE INSTALLATION</h3>
                                                        <div class="card p-2">
                                                            <div class="row">
                                                                <div class="col-lg-6">
                                                                    <label for=""
                                                                        class="text-dark">
                                                                        Title
                                                                    </label>
                                                                    <input type="text" name="title"
                                                                    id="updatetitle" class="form-control updatetitle"
                                                                        value="${data.data.title ?? '' }"
                                                                        class="form-control">
                                                                </div>
                                                                <div class="col-lg-6">
                                                                    <label for=""
                                                                        class="text-dark">
                                                                        List
                                                                    </label>
                                                                    <textarea type="text" name="list"
                                                                    id="updatelist" class="form-control updatelist">${data.data.list }</textarea>
                                                                </div>
                                                                <div class="col-lg-6">
                                                                    <label for=""
                                                                        class="text-dark">
                                                                        Description </label>
                                                                    <textarea name="desc"  id="updatedesc" class="form-control updatedesc editor">${data.data.desc ?? '' }</textarea>
                                                                </div>
                                                                <div class="col-lg-6">
                                                                    <label for=""
                                                                        class="text-dark">
                                                                        Upload
                                                                        Image </label>
                                                                    <input type="file" name="pic" 
                                                                    id="updatepic" class="form-control updatepic">
                                                                    <img src="${imageUrl }"
                                                                        alt="#" width="100">
                                                                </div>
                                                                <div class="col-lg-2">
                                                                    <button id="updateinstallationbtn" data-id="${data.data.id }"  class="btn btn-primary mt-3 updateinstallationbtn">UPDATE</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    {{-- End popup --}}
                                </div>
                                <div class="card-body">
                                    <h4 class="text-center"> <img
                                    src="${imageUrl }"
                                    alt="#" width="100"></h4>
                                    <h3 class="installationtitle"> ${data.data.title ?? '' }</h3>
                                    <p class="installationdesc">${data.data.desc ?? '' }</p>
                                    <p class="installationlist">${listHtml} </p>
                                </div>
                            </div>
                        </div>
                        `);
                        $('.title').val('');
                        $('.list').val('');
                        $('.desc').val('')
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            })
        })
        //delete SSL INSTALLATION ajax
        $(document).on('click', '.deleteinstallationbtn', function(event) {
            event.preventDefault();
            var id = $(this).data('id');
            var slug = $(this).data('slug');
            var card = $(this).closest('.col-lg-4');
            $.ajax({
                type: "GET",
                url: "{{ url('admin/ssl/delete-installation-feature') }}/" + id + '/' + slug,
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
        //update SSL INSTALLATION ajax
        $(document).on('click', '.updateinstallationbtn', function(event) {
            event.preventDefault();
            var popupContent = $(this).closest('.popup-container');
            var updateId = popupContent.find('.cid').val();
            // Use correct selector for the form
            var formData = new FormData(popupContent.find('#updateInstallationsForm')[0]);
            var csrfToken = "{{ csrf_token() }}";
            
            $.ajax({
                type: "POST",
                url: "{{ url('admin/ssl/add-installation') }}",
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
                        var updatedCard = $('.showdinstallation').find('[data-id="' + updateId + '"]').closest('.col-lg-4');
                        var imageUrl = '{{ asset("web/images/ssl/") }}' + '/' + data.data.pic;
                        updatedCard.find('.card-body img').attr('src', imageUrl);
                        updatedCard.find('.card-body .installationtitle').html((data.data.title ?? ''));
                        updatedCard.find('.card-body .installationdesc').text(data.data.desc);
                        updatedCard.find('.card-body .installationlist').text(data.data.list);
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

    //BEST SSL CERTIFICATE  ajax
    $(document).ready(function() {
        //update BEST SSL CERTIFICATE  title data ajax
        $("#updateCertificateForm").submit(function(e) {
            e.preventDefault();
            var formData = new FormData(this);
            $.ajax({
                type: "POST",
                url: "{{ url('admin/ssl/update-certificate-heading') }}",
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
                        var updatedCard = $('#certificatesdata').closest('.showcertificatesdata');
                        updatedCard.append(`
                        <input type="hidden" name="slug" class="title" value="${data.data.slug}">
                            <label for="" class="text-dark">Default Title</label>
                            <input type="text" name="title" class="form-control title" value="${data.data.ssl_certificate_title}">
                            <label for="" class="text-dark">Orange Title</label>
                            <input type="text" name="orange_title" class="form-control orange_title" value="${data.data.ssl_certificate_orange_title}">
                            <label for="" class="text-dark"> <b>Sub Title</b> </label>
                            <textarea name="desc" class="form-control desc">${data.data.ssl_certificate_desc}</textarea>
                            <button class="btn btn-primary mt-3">Update</button>
                        `);
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            })
        });
        //add BEST SSL CERTIFICATE  ajax
        $("#addCertificatesForm").submit(function(e) {
            e.preventDefault();
            var formData = new FormData(this);
            $.ajax({
                type: "POST",
                url: "{{ url('admin/ssl/add-certificate') }}",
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
                                }[match];
                            });
                        }
                        var imageUrl = '{{ asset("web/images/ssl/") }}' + '/' + data.data.pic;
                        var listHtml = escapeHTML(data.data.list ?? '');
                        $('.showdcertificate').append(`
                        <div class="col-lg-4 col-md-4 col-sm-12">
                            <div class="card shadow certificatedata"  id="${data.data.id }">
                                <div class="card-header">
                                    <button data-id="${data.data.id}"  data-slug="${data.data.slug}" id="deletecertificatebtn" class="btn btn-danger deletecertificatebtn"><i
                                            class="fa fa-trash"></i></button>
                                    <a href="# ${data.data.id }"><button data-id="${data.data.id}" class="btn btn-primary updacertificatebtn"><i
                                                class="fas fa-edit"></i></button></a>
                                    {{-- POPUP --}}
                                    <div id=" ${data.data.id }" class="popup-container">
                                        <div class="popup-content">
                                            <a href="#" class="close">&times;</a>
                                            <div class="card-body">
                                                <div class="card-wrap">
                                                    <form id="updateCertificatesForm"
                                                        method="post" enctype="multipart/form-data"
                                                        id="post-form" data-id="cid">
                                                        <input type="hidden" id="cid"
                                                            class="cid" value="${data.data.id }"
                                                            name="cid">
                                                        @csrf
                                                        <input type="hidden" name="slug" class="slug"
                                                            value="${data.data.slug }">
                                                        <h3>UPDATE BEST SSL CERTIFICATE </h3>
                                                        <div class="card p-2">
                                                            <div class="row">
                                                                <div class="col-lg-6">
                                                                    <label for=""
                                                                        class="text-dark">
                                                                        Title
                                                                    </label>
                                                                    <input type="text" name="title"
                                                                    id="updatetitle" class="form-control updatetitle"
                                                                        value="${data.data.title ?? '' }"
                                                                        class="form-control">
                                                                </div>
                                                                <div class="col-lg-6">
                                                                    <label for=""
                                                                        class="text-dark">
                                                                        List
                                                                    </label>
                                                                    <textarea type="text" name="list"
                                                                    id="updatelist" class="form-control updatelist">${data.data.list }</textarea>
                                                                </div>
                                                                <div class="col-lg-6">
                                                                    <label for=""
                                                                        class="text-dark">
                                                                        Description </label>
                                                                    <textarea name="desc"  id="updatedesc" class="form-control updatedesc editor">${data.data.desc ?? '' }</textarea>
                                                                </div>
                                                                <div class="col-lg-6">
                                                                    <label for=""
                                                                        class="text-dark">
                                                                        Upload
                                                                        Image </label>
                                                                    <input type="file" name="pic" 
                                                                    id="updatepic" class="form-control updatepic">
                                                                    <img src="${imageUrl }"
                                                                        alt="#" width="100">
                                                                </div>
                                                                <div class="col-lg-2">
                                                                    <button id="updatecertificatebtn" data-id="${data.data.id }"  class="btn btn-primary mt-3 updatecertificatebtn">UPDATE</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    {{-- End popup --}}
                                </div>
                                <div class="card-body">
                                    <h4 class="text-center"> <img
                                    src="${imageUrl }"
                                    alt="#" width="100"></h4>
                                    <h3 class="certificatetitle"> ${data.data.title ?? '' }</h3>
                                    <p class="certificatedesc">${data.data.desc ?? '' }</p>
                                    <p class="certificatelist">${listHtml} </p>
                                </div>
                            </div>
                        </div>
                        `);
                        $('.title').val('');
                        $('.list').val('');
                        $('.desc').val('')
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            })
        })
        //delete BEST SSL CERTIFICATE  ajax
        $(document).on('click', '.deletecertificatebtn', function(event) {
            event.preventDefault();
            var id = $(this).data('id');
            var slug = $(this).data('slug');
            var card = $(this).closest('.col-lg-4');
            $.ajax({
                type: "GET",
                url: "{{ url('admin/ssl/delete-certificate-feature') }}/" + id + '/' + slug,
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
        //update BEST SSL CERTIFICATE  ajax
        $(document).on('click', '.updatecertificatebtn', function(event) {
            event.preventDefault();
            var popupContent = $(this).closest('.popup-container');
            var updateId = popupContent.find('.cid').val();
            // Use correct selector for the form
            var formData = new FormData(popupContent.find('#updateCertificatesForm')[0]);
            var csrfToken = "{{ csrf_token() }}";
            
            $.ajax({
                type: "POST",
                url: "{{ url('admin/ssl/add-certificate') }}",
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
                        var updatedCard = $('.showdcertificate').find('[data-id="' + updateId + '"]').closest('.col-lg-4');
                        var imageUrl = '{{ asset("web/images/ssl/") }}' + '/' + data.data.pic;
                        updatedCard.find('.card-body img').attr('src', imageUrl);
                        updatedCard.find('.card-body .certificatetitle').html((data.data.title ?? ''));
                        updatedCard.find('.card-body .certificatedesc').text(data.data.desc);
                        updatedCard.find('.card-body .certificatelist').text(data.data.list);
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
        $("#updateSupporttitleForm").submit(function(e) {
            e.preventDefault();
            var formData = new FormData(this);
            $.ajax({
                type: "POST",
                url: "{{ url('admin/ssl/update-support-heading') }}",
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
                        var updatedCard = $('#Supportdata').closest('.showSupportdata');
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
                url: "{{ url('admin/ssl/add-anytime-card') }}",
                data: {
                    "_token": "{{ csrf_token() }}",
                    cid: 0,
                    title: $('.supporttitle').val(),
                    link: $('.supportlink').val(),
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
                            <div class="card shadow anytimedata" id="${data.data.id }">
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
                                                    <a href="https://fontawesome.com/icons"
                                                        target="_blank">View Icon List</a>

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
                                                                class="text-dark"> Icon
                                                            </label>
                                                            <input type="text" name="icon"
                                                            id="updateicon" class="form-control updateicon" 
                                                                value='${cleanedValue}'>
                                                        </div>
                                                        <div class="col-lg-6">
                                                            <label for=""
                                                                class="text-dark"> Link
                                                            </label>
                                                            <input type="text" name="link"
                                                                id="updatelink" class="form-control updatelink" 
                                                                value="${data.data.link ?? '' }">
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
                                    <h3>Title :${data.data.title ?? '' }</h3>
                                    <p>Link :${data.data.link ?? '' }</p>
                                </div>
                            </div>
                        </div>
                        `);
                        $('.supporttitle').val('');
                        $('.supportlink').val('');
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
                url: "{{ url('admin/ssl/delete-ssl-feature') }}/" + id + '/' + slug,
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
            var link = popupContent.find('.updatelink').val();
            var icon = popupContent.find('.updateicon').val();
            var slug = popupContent.find('.slug').val();
            $.ajax({
                type: "POST",
                url: "{{ url('admin/ssl/add-anytime-card') }}",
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
                        var updatedCard = $('.showsupport').find('[data-id="' + updateId + '"]').closest('.col-lg-3');
                        updatedCard.find('.card-body h4').html(data.data.icon);
                        updatedCard.find('.card-body h3').text('Title : ' + data.data.title);
                        updatedCard.find('.card-body p').text('Link : ' + data.data.link);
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

    
    //DV CERTIFICATE ajax
    $(document).ready(function() {
        //update DV CERTIFICATE title data ajax
        $("#updateDVcertificatesForm").submit(function(e) {
            e.preventDefault();
            var formData = new FormData(this);
            $.ajax({
                type: "POST",
                url: "{{ url('admin/ssl/update-dvcertificate-heading') }}",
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
                        var updatedCard = $('#dvcertificatesdata').closest('.showdvcertificatesdata');
                        updatedCard.append(`
                        <input type="hidden" name="slug" class="title" value="${data.data.slug}">
                            <label for="" class="text-dark">Default Title</label>
                            <input type="text" name="title" class="form-control title" value="${data.data.ssl_dvcertificate_title}">
                            <label for="" class="text-dark">Orange Title</label>
                            <input type="text" name="orange_title" class="form-control orange_title" value="${data.data.ssl_dvcertificate_orange_title}">
                            <label for="" class="text-dark"> <b>Sub Title</b> </label>
                            <textarea name="desc" class="form-control desc">${data.data.ssl_dvcertificate_desc}</textarea>
                            <button class="btn btn-primary mt-3">Update</button>
                        `);
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            })
        });
        //add DV CERTIFICATE ajax
        $("#addDVcertificateForm").submit(function(e) {
            e.preventDefault();
            var formData = new FormData(this);
            $.ajax({
                type: "POST",
                url: "{{ url('admin/ssl/add-dvcertificate') }}",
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
                                }[match];
                            });
                        }
                        var imageUrl = '{{ asset("web/images/ssl/") }}' + '/' + data.data.pic;
                        var listHtml = escapeHTML(data.data.list ?? '');
                        $('.showddvcertificate').append(`
                        <div class="col-lg-4 col-md-4 col-sm-12">
                            <div class="card shadow dvcertificatedata"  id="${data.data.id }">
                                <div class="card-header">
                                    <button data-id="${data.data.id}"  data-slug="${data.data.slug}" id="deletedvcertificatebtn" class="btn btn-danger deletedvcertificatebtn"><i
                                            class="fa fa-trash"></i></button>
                                    <a href="# ${data.data.id }"><button data-id="${data.data.id}" class="btn btn-primary updadvcertificatebtn"><i
                                                class="fas fa-edit"></i></button></a>
                                    {{-- POPUP --}}
                                    <div id=" ${data.data.id }" class="popup-container">
                                        <div class="popup-content">
                                            <a href="#" class="close">&times;</a>
                                            <div class="card-body">
                                                <div class="card-wrap">
                                                    <form id="updateDVcertificateForm"
                                                        method="post" enctype="multipart/form-data"
                                                        id="post-form" data-id="cid">
                                                        <input type="hidden" id="cid"
                                                            class="cid" value="${data.data.id }"
                                                            name="cid">
                                                        @csrf
                                                        <input type="hidden" name="slug" class="slug"
                                                            value="${data.data.slug }">
                                                        <h3>UPDATE DV CERTIFICATE</h3>
                                                        <div class="card p-2">
                                                            <div class="row">
                                                                <div class="col-lg-6">
                                                                    <label for=""
                                                                        class="text-dark">
                                                                        List
                                                                    </label>
                                                                    <textarea type="text" name="list"
                                                                    id="updatelist" class="form-control updatelist">${data.data.list }</textarea>
                                                                </div>
                                                                <div class="col-lg-6">
                                                                    <label for=""
                                                                        class="text-dark">
                                                                        Desc </label>
                                                                    <textarea name="desc"  id="updatedesc" class="form-control updatedesc editor">${data.data.desc ?? '' }</textarea>
                                                                </div>
                                                                <div class="col-lg-6">
                                                                    <label for=""
                                                                        class="text-dark">
                                                                        Upload
                                                                        Image </label>
                                                                    <input type="file" name="pic" 
                                                                    id="updatepic" class="form-control updatepic">
                                                                    <img src="${imageUrl }"
                                                                        alt="#" width="100">
                                                                </div>
                                                                <div class="col-lg-2">
                                                                    <button id="updatedvcertificatebtn" data-id="${data.data.id }"  class="btn btn-primary mt-3 updatedvcertificatebtn">UPDATE</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    {{-- End popup --}}
                                </div>
                                <div class="card-body">
                                    <h4 class="text-center"> <img
                                    src="${imageUrl }"
                                    alt="#" width="100"></h4>
                                    <p class="dvcertificatedesc">${data.data.desc ?? '' }</p>
                                    <p class="dvcertificatelist">${listHtml} </p>
                                </div>
                            </div>
                        </div>
                        `);
                        $('.list').val('');
                        $('.desc').val('')
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            })
        })
        //delete DV CERTIFICATE ajax
        $(document).on('click', '.deletedvcertificatebtn', function(event) {
            event.preventDefault();
            var id = $(this).data('id');
            var slug = $(this).data('slug');
            var card = $(this).closest('.col-lg-4');
            $.ajax({
                type: "GET",
                url: "{{ url('admin/ssl/delete-dvcertificate-feature') }}/" + id + '/' + slug,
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
        //update DV CERTIFICATE ajax
        $(document).on('click', '.updatedvcertificatebtn', function(event) {
            event.preventDefault();
            var popupContent = $(this).closest('.popup-container');
            var updateId = popupContent.find('.cid').val();
            // Use correct selector for the form
            var formData = new FormData(popupContent.find('#updateDVcertificateForm')[0]);
            var csrfToken = "{{ csrf_token() }}";
            
            $.ajax({
                type: "POST",
                url: "{{ url('admin/ssl/add-dvcertificate') }}",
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
                        var updatedCard = $('.showddvcertificate').find('[data-id="' + updateId + '"]').closest('.col-lg-4');
                        var imageUrl = '{{ asset("web/images/ssl/") }}' + '/' + data.data.pic;
                        updatedCard.find('.card-body img').attr('src', imageUrl);
                        updatedCard.find('.card-body .dvcertificatedesc').text(data.data.desc);
                        updatedCard.find('.card-body .dvcertificatelist').text(data.data.list);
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
    
    //plan pricing
    $(document).ready(function() {
        $('.pricing_heading_btn').click(function(e) {
            e.preventDefault();
            var formData = new FormData($('#pricing_form')[0]);
            console.log(formData);
            $.ajax({
                type: 'POST',
                url: "{{ url('admin/ssl/update-pricing-heading') }}",
                data: formData,
                contentType: false,
                processData: false,
                success: function(data) {
                    console.log(data);
                    if (data.success) {
                        // var imageUrl = '{{ asset('web/images/start/') }}' + '/' + data.data.pic;
                        Swal.fire({
                            title: "",
                            text: data.message,
                            icon: "success"
                        });
                        // $('img').attr('src', imageUrl);
                    }
                },
                error: function(error) {
                    Swal.fire({
                        title: "",
                        text: "Please Add What You Get Data and then update heading",
                        icon: "error"
                    });
                }
            });
        });
    });
    
</script>