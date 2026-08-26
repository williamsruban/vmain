<script>
    //Slider ajax
    $(document).ready(function() {
        $("#addSliderForm").submit(function(e) {
            e.preventDefault();
            var formData = new FormData(this);
            $.ajax({
                type: "POST",
                url: "{{ url('admin/domain-names/add-slider') }}",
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
                        var imageUrl = '{{ asset('web/images/slider/') }}' + '/' + data.data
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
                        $('.slidertitle').val('');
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
                url: "{{ url('admin/domain-names/delete-slider') }}/" + id + '/' + slug,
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
                url: "{{ url('admin/domain-names/add-slider') }}",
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
                        var imageUrl = '{{ asset('web/images/slider/') }}' + '/' + data.data
                            .pic;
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
                        popupContainer.removeAttr('style');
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
                url: "{{ url('admin/sharedhosting/add-slider-list') }}",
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
                url: "{{ url('admin/sharedhosting/delete-slider-list') }}/" + id,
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
                url: "{{ url('admin/sharedhosting/add-slider-list') }}",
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
                        popupContainer.removeAttr('style');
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
                url: "{{ url('admin/domain-names/update-anytime-heading') }}",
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
                url: "{{ url('admin/domain-names/add-anytime-card') }}",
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
                        var cleanedValue = originalValue.replace(/<i class="([^"]+)"><\/i>/,
                            '<i class="' + data.data.icon + '"></i>');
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

                                                        <div class="col-lg-3">
                                                            <label for=""
                                                                class="text-dark"> Title
                                                            </label>
                                                            <input type="text" name="title"
                                                                id="updatetitle" class="form-control updatetitle"
                                                                value="${data.data.title ?? '' }"
                                                                required>
                                                        </div>
                                                        <div class="col-lg-3">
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
                                                        <div class="col-lg-5">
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
                                    <p>${data.data.link ?? '' }</p>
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
                url: "{{ url('admin/domain-names/delete-feature') }}/" + id + '/' + slug,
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
                url: "{{ url('admin/domain-names/add-anytime-card') }}",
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
                        var updatedCard = $('.showsupport').find('[data-id="' + updateId +
                            '"]').closest('.col-lg-3');
                        updatedCard.find('.card-body h4').html(data.data.icon);
                        updatedCard.find('.card-body h3').text(data.data.title);
                        updatedCard.find('.card-body p').text(data.data.link);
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

    //WHY WE CHOOSE VNET ajax
    $(document).ready(function() {
        $(document).on('click', '.addwhyvnetbtn', function(event) {
            event.preventDefault();
            $.ajax({
                type: "POST",
                url: "{{ url('admin/domain-names/add-support-card') }}",
                data: {
                    "_token": "{{ csrf_token() }}",
                    cid: 0,
                    title: $('.whyvnettitle').val(),
                    desc: $('.whyvnetdesc').val(),
                    icon: $('.whyvneticon').val(),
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

                        $('.showwhyvnetdata').append(`
                        <div class="col-lg-4">
                            <div class="card shadow supportdata" id="${data.data.id }">
                                <div class="card-header">
                                    <button data-id="${data.data.id }"  data-slug="${data.data.slug }" id="deletewhyvnetbtn" class="btn btn-danger deletewhyvnetbtn"><i
                                            class="fa fa-trash"></i></button>
                                    <a href="# ${data.data.id }"><button
                                        data-id="${data.data.id }" class="btn btn-primary updatewhyvnetbtn" id=""><i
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
                                                                id="updatewhyvnettitle" class="form-control updatewhyvnettitle"
                                                                value="${data.data.title ?? '' }"
                                                                required>
                                                        </div>

                                                        <div class="col-lg-6">
                                                            <label for=""
                                                                class="text-dark"> Desc
                                                            </label>
                                                            <textarea name="desc" id="updatedesc" class="form-control updatewhyvnetdesc">${data.data.desc}</textarea>
                                                        </div>
                                                        <div class="col-lg-6">
                                                            <a href="https://fontawesome.com/icons"
                                                                target="_blank">View Icon
                                                                List</a><br>
                                                            <label for=""
                                                                class="text-dark"> Icon
                                                            </label>
                                                            <input type="text" name="icon"
                                                            id="updatewhyvneticon" class="form-control updatewhyvneticon"
                                                                value='${cleanedValue}'>
                                                        </div>
                                                        <div class="col-lg-6">
                                                            <button
                                                            id="updatewhyvnetbtn" data-id="${data.data.id }"  class="btn btn-primary mt-3 updatewhyvnetbtn">Update</button>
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
                        $('.whyvnettitle').val('');
                        $('.whyvnetdesc').val('');
                        $('.whyvneticon').val('')
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            })
        })
        //update Support title data ajax
        $("#updatewhyvnetForm").submit(function(e) {
            e.preventDefault();
            var formData = new FormData(this);
            $.ajax({
                type: "POST",
                url: "{{ url('admin/domain-names/update-support-heading') }}",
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
        $(document).on('click', '.deletewhyvnetbtn', function(event) {
            event.preventDefault();
            var id = $(this).data('id');
            var slug = $(this).data('slug');
            var card = $(this).closest('.col-lg-4');
            $.ajax({
                type: "GET",
                url: "{{ url('admin/domain-names/delete-feature') }}/" + id + '/' + slug,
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
        $(document).on('click', '.updatewhyvnetbtn', function(event) {
            event.preventDefault();
            var popupContent = $(this).closest('.popup-content');
            var updateId = popupContent.find('.cid').val();
            var title = popupContent.find('.updatewhyvnettitle').val();
            var desc = popupContent.find('.updatewhyvnetdesc').val();
            var icon = popupContent.find('.updatewhyvneticon').val();
            var slug = popupContent.find('.slug').val();

            $.ajax({
                type: "POST",
                url: "{{ url('admin/domain-names/add-support-card') }}",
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
                        var updatedCard = $('.showwhyvnetdata').find('[data-id="' +
                            updateId +
                            '"]').closest('.col-lg-4');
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

    // Renew Domain Steps
    $(document).ready(function() {
        // Add Renew Domain
        $('#addRenewDomainForm').on('submit', function(event) {
            event.preventDefault();
            $.ajax({
                type: "POST",
                url: "{{ url('admin/domain-names/add-renew-domain-card') }}",
                data: {
                    "_token": "{{ csrf_token() }}",
                    cid: 0,
                    title: $('.renewdomaintitle').val(),
                    desc: $('.renewdomaindesc').val(),
                    slug: $('.slug').val(),
                },
                success: function(data) {
                    if (data.success && data.data) {
                        Swal.fire({
                            title: "",
                            text: data.message,
                            icon: "success"
                        });
                        $('#showrenewdomaindata').append(`
            <div class="col-lg-4">
                <div class="card shadow renewdata" id="renew-card-${data.data.id}">
                    <div class="card-header">
                        <button data-id="${data.data.id}" class="btn btn-danger deleterenewdomainbtn"><i class="fa fa-trash"></i></button>
                        <button data-id="${data.data.id}" class="btn btn-primary updrenewdomainbtn" data-toggle="modal" data-target="#updateRenewDomainModal-${data.data.id}"><i class="fas fa-edit"></i></button>
                    </div>
                    <div class="card-body">
                        <h3>${data.data.title}</h3>
                        <p>${data.data.desc}</p>
                    </div>
                </div>
            </div>
        `);
                        // Clear form inputs
                        $('#renewdomaintitle').val('');
                        $('#renewdomainsubtitle').val('');
                        $('#renewdomaindesc').val('');
                    } else {
                        console.log('Error: Invalid data returned from server');
                    }
                }
            });
        });

        // Update Renew Domain
        $(document).on('submit', '#updateRenewDomainForm', function(event) {
            event.preventDefault();
            var renewId = $(this).data('id');
            $.ajax({
                type: "POST",
                url: "{{ url('admin/domain-names/add-renew-domain-card') }}/" + renewId,
                data: $(this).serialize(),
                success: function(data) {
                    // Handle success
                    if (data.success) {
                        $('#renew-card-' + renewId).find('h3').text(data.data.title);
                        $('#renew-card-' + renewId).find('p').text(data.data.desc);
                        // Close modal
                        $('#updateRenewDomainModal-' + renewId).modal('hide');
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            });
        });

        //update Support title data ajax
        $("#updaterenewdomainForm").submit(function(e) {
            e.preventDefault();
            var formData = new FormData(this);
            $.ajax({
                type: "POST",
                url: "{{ url('admin/domain-names/update-renewdomain-heading') }}",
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
                            <input type="text" name="title" class="form-control title" value="${data.data.renew_domain_title}">
                            <label for="" class="text-dark">Orange Title</label>
                            <input type="text" name="orange_title" class="form-control orange_title" value="${data.data.renew_domain_orange_title}">
                            <label for="" class="text-dark"> <b>Sub Title</b> </label>
                            <textarea name="desc" class="form-control desc">${data.data.renew_domain_desc}</textarea>
                            <button class="btn btn-primary mt-3">Update</button>
                        `);
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            })
        });

        // Delete Renew Domain
        $(document).on('click', '.deleterenewdomainbtn', function() {
            var renewId = $(this).data('id');
            var slug = $(this).data('slug');
            $.ajax({
                type: "GET",
                url: "{{ url('admin/domain-names/delete-feature') }}/" + renewId + '/' + slug,
                success: function(data) {
                    // Handle success
                    if (data.success) {
                        Swal.fire({
                            title: "",
                            text: data.message,
                            icon: "success"
                        });
                        $('#renew-card-' + renewId).remove();
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            });
        });
    });

    // Domain List
    $(document).ready(function() {
        $(document).on('click', '.addDomain', function(event) {
            event.preventDefault();
            $.ajax({
                type: "POST",
                url: "{{ url('admin/domain-names/add-domain-card') }}",
                data: {
                    "_token": "{{ csrf_token() }}",
                    cid: 0,
                    title: $('#title').val(),
                    desc: $('#price').val(),
                    slug: $('.slug').val(),
                },
                success: function(data) {
                    if (data.success) {
                        Swal.fire({
                            title: "",
                            text: data.message,
                            icon: "success",
                            confirmButtonText: 'OK',
                        }).then((result) => {
                            if (result.isConfirmed) {
                                // Clear the form inputs
                                $('#title').val('');
                                $('#price').val('');

                                // Check if the domain data is returned properly
                                if (data.data) {
                                    // Create the new card HTML using data.data
                                    let newCard = `
                                <div class="col-lg-4">
                                    <div class="card shadow">
                                        <div class="card-header">
                                            <button data-id="${data.data.id}" class="btn btn-danger delete_domain_list_card">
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
                                                    <form method="post" enctype="multipart/form-data" class="product_update_form" id="post-form" data-id="cid">
                                                        <input type="hidden" class="slug" value="${data.data.slug}" name="slug">
                                                        <input type="hidden" class="cid" value="${data.data.id}" name="cid">
                                                        @csrf
                                                        <div class="card p-2">
                                                            <h3>UPDATE DOMAIN LIST CARDS</h3>
                                                            <div class="row">
                                                                <div class="col-lg-6">
                                                                    <label for="" class="text-dark">Domain Name</label>
                                                                    <input type="text" name="title" class="form-control title" value="${data.data.title}" required>
                                                                </div>
                                                                <div class="col-lg-6">
                                                                    <label for="" class="text-dark">Domain Price</label>
                                                                    <textarea name="price" class="form-control price" id="price" placeholder="Domain Price ....">${data.data.desc}</textarea>
                                                                </div>
                                                                <div class="col-lg-2">
                                                                    <button class="btn btn-primary mt-3 updatedomainList" data-id="${data.data.id}">Update</button>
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
                            `;

                                    // Append the new card to the domain data container
                                    $('#domaindata').append(newCard);
                                } else {
                                    console.log(
                                        "No domain data returned from the server."
                                    );
                                }
                            }
                        });
                    } else {
                        console.log("Failed to add domain.");
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            });
        });

        //update Domain title data ajax
        $("#updateDomaintitleForm").submit(function(e) {
            e.preventDefault();
            var formData = new FormData(this);
            $.ajax({
                type: "POST",
                url: "{{ url('admin/domain-names/update-domain-heading') }}",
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

        //delete ajax
        $(document).on('click', '.delete_domain_list_card', function(event) {
            event.preventDefault();
            var id = $(this).data('id');
            var slug = $(this).data('slug');
            var card = $(this).closest('.col-lg-4');
            $.ajax({
                type: "GET",
                url: "{{ url('admin/domain-names/delete-feature') }}/" + id + '/' + slug,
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

        $(document).on('click', '.updatedomainList', function(event) {
            event.preventDefault();
            var popupContent = $(this).closest('.popup-content');
            var updateId = popupContent.find('.cid').val();
            var title = popupContent.find('.title').val();
            var desc = popupContent.find('.price').val(); // Using 'desc' for the description
            var slug = popupContent.find('.slug').val();

            $.ajax({
                type: "POST",
                url: "{{ url('admin/domain-names/add-domain-card') }}", // Adjust URL for update
                data: {
                    "_token": "{{ csrf_token() }}",
                    cid: updateId,
                    title: title,
                    desc: desc,
                    slug: slug,
                },
                success: function(data) {
                    if (data.success) {
                        Swal.fire({
                            title: "",
                            text: data.message,
                            icon: "success",
                            confirmButtonText: 'OK',
                        }).then((result) => {
                            if (result.isConfirmed) {
                                // Create the updated card HTML
                                let updatedCard = `
                            <div class="col-lg-4">
                                <div class="card shadow">
                                    <div class="card-header">
                                        <button data-id="${updateId}" class="btn btn-danger delete_benefits_btn">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                        <a href="#${updateId}">
                                            <button class="btn btn-primary">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                        </a>
                                        <div id="${updateId}" class="popup-container">
                                            <div class="popup-content">
                                                <a href="#" class="close">&times;</a>
                                                <form method="post" enctype="multipart/form-data" class="product_update_form" id="post-form" data-id="cid">
                                                    <input type="hidden" class="slug" value="${slug}" name="slug">
                                                    <input type="hidden" class="cid" value="${updateId}" name="cid">
                                                    @csrf
                                                    <div class="card p-2">
                                                        <h3>UPDATE DOMAIN LIST CARDS</h3>
                                                        <div class="row">
                                                            <div class="col-lg-6">
                                                                <label for="" class="text-dark">Domain Name</label>
                                                                <input type="text" name="title" class="form-control title" value="${title}" required>
                                                            </div>
                                                            <div class="col-lg-6">
                                                                <label for="" class="text-dark">Domain Price</label>
                                                                <textarea name="price" class="form-control price" id="price" placeholder="Domain Price ....">${desc}</textarea>
                                                            </div>
                                                            <div class="col-lg-2">
                                                                <button class="btn btn-primary mt-3 updatedomainList" data-id="${updateId}">Update</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <h3>${title}</h3>
                                        <p>${desc}</p>
                                    </div>
                                </div>
                            </div>
                        `;

                                // Replace the existing card with the updated one
                                var existingCard = $('#domaindata').find(
                                    '[data-id="' + updateId + '"]').closest(
                                    '.col-lg-4');
                                existingCard.replaceWith(
                                    updatedCard
                                ); // Replace the old card with the updated one

                                // Close the popup
                                popupContent.closest('.popup-container').hide();
                            }
                        });
                    } else {
                        Swal.fire({
                            title: "",
                            text: "Failed to update domain.",
                            icon: "error",
                        });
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
            });
        });

    });


    // Popular Domain Price

    // $(document).ready(function() {

    //     $(document).on('click', '.addpopulardomainpricebtn', function(event) {
    //         event.preventDefault();
    //         $.ajax({
    //             type: "POST",
    //             url: "{{ url('admin/domain-names/add-popular-domain-card') }}",
    //             data: {
    //                 "_token": "{{ csrf_token() }}",
    //                 cid: 0,
    //                 title: $('#domainname').val(),
    //                 desc: $('#domainprice').val(),
    //                 slug: $('.slug').val(),
    //             },
    //             success: function(data) {
    //                 if (data.success) {
    //                     Swal.fire({
    //                         title: "",
    //                         text: data.message,
    //                         icon: "success",
    //                         confirmButtonText: 'OK',
    //                     }).then((result) => {
    //                         if (result.isConfirmed) {
    //                             // Clear the form inputs
    //                             $('#domainname').val('');
    //                             $('#domainprice').val('');

    //                             // Check if the domain data is returned properly
    //                             if (data.data) {
    //                                 // Create the new card HTML using data.data
    //                                 let newCard = `
    //                             <div class="col-lg-4">
    //                                 <div class="card shadow">
    //                                     <div class="card-header">
    //                                         <button data-id="${data.data.id}" class="btn btn-danger delete_benefits_btn">
    //                                             <i class="fa fa-trash"></i>
    //                                         </button>
    //                                         <a href="#${data.data.id}">
    //                                             <button class="btn btn-primary">
    //                                                 <i class="fas fa-edit"></i>
    //                                             </button>
    //                                         </a>
    //                                         <div id="${data.data.id}" class="popup-container">
    //                                             <div class="popup-content">
    //                                                 <a href="#" class="close">&times;</a>
    //                                                 <form method="post" enctype="multipart/form-data" class="product_update_form" id="post-form" data-id="cid">
    //                                                     <input type="hidden" class="slug" value="${data.data.slug}" name="slug">
    //                                                     <input type="hidden" class="cid" value="${data.data.id}" name="cid">
    //                                                     @csrf
    //                                                     <div class="card p-2">
    //                                                         <h3>UPDATE DOMAIN LIST CARDS</h3>
    //                                                         <div class="row">
    //                                                             <div class="col-lg-6">
    //                                                                 <label for="" class="text-dark">Domain Name</label>
    //                                                                 <input type="text" name="title" class="form-control title" value="${data.data.title}" required>
    //                                                             </div>
    //                                                             <div class="col-lg-6">
    //                                                                 <label for="" class="text-dark">Domain Price</label>
    //                                                                 <textarea name="price" class="form-control price" id="price" placeholder="Domain Price ....">${data.data.desc}</textarea>
    //                                                             </div>
    //                                                             <div class="col-lg-2">
    //                                                                 <button class="btn btn-primary mt-3 updatedomainList" data-id="${data.data.id}">Update</button>
    //                                                             </div>
    //                                                         </div>
    //                                                     </div>
    //                                                 </form>
    //                                             </div>
    //                                         </div>
    //                                     </div>
    //                                     <div class="card-body">
    //                                         <h3>${data.data.title}</h3>
    //                                         <p>${data.data.desc}</p>
    //                                     </div>
    //                                 </div>
    //                             </div>
    //                         `;

    //                                 // Append the new card to the domain data container
    //                                 $('#populardomaindata').append(newCard);
    //                             } else {
    //                                 console.log(
    //                                     "No domain data returned from the server."
    //                                 );
    //                             }
    //                         }
    //                     });
    //                 } else {
    //                     console.log("Failed to add domain.");
    //                 }
    //             },
    //             error: function(err) {
    //                 console.log(err);
    //             }
    //         });
    //     });


    //     //update Popular Domain price data ajax
    //     $("#updatePopularDomainForm").submit(function(e) {
    //         e.preventDefault();
    //         var formData = new FormData(this);
    //         $.ajax({
    //             type: "POST",
    //             url: "{{ url('admin/domain-names/update-popular-domain-heading') }}",
    //             data: formData,
    //             dataType: "json",
    //             processData: false,
    //             contentType: false,
    //             success: function(data) {
    //                 if (data.success) {
    //                     // window.location.hash = '';
    //                     Swal.fire({
    //                         title: "",
    //                         text: data.message,
    //                         icon: "success"
    //                     });

    //                     // Update card content
    //                     var updatedCard = $('#populardomaindata').closest(
    //                         '.showpopulardomaindata');
    //                     updatedCard.append(`
    //                     <input type="hidden" name="slug" class="title" value="${data.data.slug}">
    //                         <label for="" class="text-dark">Default Title</label>
    //                         <input type="text" name="title" class="form-control title" value="${data.data.price_title}">
    //                         <label for="" class="text-dark">Orange Title</label>
    //                         <input type="text" name="orange_title" class="form-control orange_title" value="${data.data.price_orange_title}">
    //                         <label for="" class="text-dark"> <b>Sub Title</b> </label>
    //                         <textarea name="desc" class="form-control desc">${data.data.price_desc}</textarea>
    //                         <button class="btn btn-primary mt-3">Update</button>
    //                     `);
    //                 }
    //             },
    //             error: function(err) {
    //                 console.log(err);
    //             }
    //         })
    //     });
    //     $(document).on('click', '.update_popular_domain_list_card', function(event) {
    //         event.preventDefault();
    //         var popupContent = $(this).closest('.popup-content');
    //         var updateId = popupContent.find('.cid').val();
    //         var title = popupContent.find('.populardomainname').val();
    //         var desc = popupContent.find('.populardomainprice')
    //             .val(); // Using 'desc' for the description
    //         var slug = popupContent.find('.slug').val();

    //         $.ajax({
    //             type: "POST",
    //             url: "{{ url('admin/domain-names/add-popular-domain-card') }}", // Adjust URL for update
    //             data: {
    //                 "_token": "{{ csrf_token() }}",
    //                 cid: 1,
    //                 title: title,
    //                 desc: desc,
    //                 slug: slug,
    //             },
    //             success: function(data) {
    //                 if (data.success) {
    //                     Swal.fire({
    //                         title: "",
    //                         text: data.message,
    //                         icon: "success",
    //                         confirmButtonText: 'OK',
    //                     }).then((result) => {
    //                         if (result.isConfirmed) {
    //                             // Create the updated card HTML
    //                             let updatedCard = `
    //                         <div class="col-lg-4">
    //                             <div class="card shadow">
    //                                 <div class="card-header">
    //                                     <button data-id="${updateId}" class="btn btn-danger delete_benefits_btn">
    //                                         <i class="fa fa-trash"></i>
    //                                     </button>
    //                                     <a href="#${updateId}">
    //                                         <button class="btn btn-primary">
    //                                             <i class="fas fa-edit"></i>
    //                                         </button>
    //                                     </a>
    //                                     <div id="${updateId}" class="popup-container">
    //                                         <div class="popup-content">
    //                                             <a href="#" class="close">&times;</a>
    //                                             <form method="post" enctype="multipart/form-data" class="product_update_form" id="post-form" data-id="cid">
    //                                                 <input type="hidden" class="slug" value="${slug}" name="slug">
    //                                                 <input type="hidden" class="cid" value="${updateId}" name="cid">
    //                                                 @csrf
    //                                                 <div class="card p-2">
    //                                                     <h3>UPDATE POPULAR DOMAIN LIST CARDS</h3>
    //                                                     <div class="row">
    //                                                         <div class="col-lg-6">
    //                                                             <label for="" class="text-dark">Domain Name</label>
    //                                                             <input type="text" name="title" class="form-control populardomaintitle" value="${title}" required>
    //                                                         </div>
    //                                                         <div class="col-lg-6">
    //                                                             <label for="" class="text-dark">Domain Price</label>
    //                                                             <textarea name="price" class="form-control populardomainprice" id="populardomainprice" placeholder="Domain Price ....">${desc}</textarea>
    //                                                         </div>
    //                                                         <div class="col-lg-2">
    //                                                             <button class="btn btn-primary mt-3 updatePopularDomainForm" data-id="${updateId}">Update</button>
    //                                                         </div>
    //                                                     </div>
    //                                                 </div>
    //                                             </form>
    //                                         </div>
    //                                     </div>
    //                                 </div>
    //                                 <div class="card-body">
    //                                     <h3>${title}</h3>
    //                                     <p>${desc}</p>
    //                                 </div>
    //                             </div>
    //                         </div>
    //                     `;

    //                             // Replace the existing card with the updated one
    //                             var existingCard = $('#showpopulardomaindata').find(
    //                                 '[data-id="' + updateId + '"]').closest(
    //                                 '.col-lg-4');
    //                             existingCard.replaceWith(
    //                                 updatedCard
    //                             ); // Replace the old card with the updated one

    //                             // Close the popup
    //                             popupContent.closest('.popup-container').hide();
    //                         }
    //                     });
    //                 } else {
    //                     Swal.fire({
    //                         title: "",
    //                         text: "Failed to update domain.",
    //                         icon: "error",
    //                     });
    //                 }
    //             },
    //             error: function(err) {
    //                 console.log(err);
    //                 Swal.fire({
    //                     title: "",
    //                     text: "ERROR in Upload",
    //                     icon: "error"
    //                 });
    //             }
    //         });
    //     });

    //     //delete ajax
    //     $(document).on('click', '.delete_popular_domain_list_card', function(event) {
    //         event.preventDefault();
    //         var id = $(this).data('id');
    //         var slug = $(this).data('slug');
    //         var card = $(this).closest('.col-lg-4');
    //         $.ajax({
    //             type: "GET",
    //             url: "{{ url('admin/domain-names/delete-feature') }}/" + id + '/' + slug,
    //             success: function(data) {
    //                 if (data.success) {
    //                     Swal.fire({
    //                         title: "",
    //                         text: data.message,
    //                         icon: "success"
    //                     });
    //                     card.remove();
    //                 }
    //             },
    //             error: function(err) {
    //                 console.log(err);
    //             }
    //         });
    //     });
    // });

    // Have A Domain
    $(document).ready(function() {

        $(document).on('click', '.uploaddomainimagebtn', function(event) {
            event.preventDefault();

            // Create a FormData object from the form element
            var formData = new FormData($('#uploaddomainimageForm')[0]);

            // Add the CSRF token to the FormData object
            formData.append('_token', "{{ csrf_token() }}"); // Append the CSRF token

            $.ajax({
                type: "POST",
                url: "{{ url('admin/domain-names/add-have-a-domain-card') }}",
                data: formData,
                contentType: false, // Prevent jQuery from overriding content type
                processData: false, // Prevent jQuery from converting form data into a query string
                success: function(data) {
                    if (data.success) {
                        Swal.fire({
                            title: "",
                            text: data.message,
                            icon: "success",
                            confirmButtonText: 'OK',
                        }).then((result) => {
                            if (result.isConfirmed) {
                                // Clear the file input
                                $('#haveadomain').val('');

                                // Check if the image data is returned properly
                                if (data.data) {
                                    // Create the new card HTML using data.data
                                    let imageUrl =
                                        `{{ asset('web/images/') }}/${data.data.pic}`;
                                    let newCard = `<div class="col-lg-4" id="card_${data.data.id}">
                                <div class="card shadow">
                                    <div class="card-header">
                                        <button data-id="${data.data.id}"
                                                data-slug="${data.data.slug}"
                                                class="btn btn-danger delete_have_a_domain_page">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                        <a href="#${data.data.id}"><button class="btn btn-primary">
                                            <i class="fas fa-edit"></i>
                                        </button></a>

                                    </div>
                                    <div class="card-body">
                                        <img src="${imageUrl}" style="width: 50%;">
                                    </div>
                                </div>
                            </div>`;

                                    // Append the new card to the domain data container
                                    $('#showhaveadomainimagecard').append(newCard);
                                } else {
                                    console.log(
                                        "No image data returned from the server."
                                    );
                                }
                            }
                        });
                    } else {
                        console.log("Failed to add image.");
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            });
        });

        //update Popular Domain price data ajax
        $("#haveadomainheadingForm").submit(function(e) {
            e.preventDefault();
            var formData = new FormData(this);
            $.ajax({
                type: "POST",
                url: "{{ url('admin/domain-names/update-popular-have-a-domain-heading') }}",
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
                        var updatedCard = $('#populardomaindata').closest(
                            '.showpopulardomaindata');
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
        // $(document).on('click', '.upadateimagedomain', function(event) {
        //     event.preventDefault();

        //     // Create a FormData object from the form element
        //     var formData = new FormData($('#imageuploaddomainform')[0]);

        //     // Add the CSRF token to the FormData object
        //     formData.append('_token', "{{ csrf_token() }}"); // Append the CSRF token

        //     $.ajax({
        //         type: "POST",
        //         url: "{{ url('admin/domain-names/add-have-a-domain-card') }}",
        //         data: formData,
        //         contentType: false, // Prevent jQuery from overriding content type
        //         processData: false, // Prevent jQuery from converting form data into a query string
        //         success: function(data) {
        //             if (data.success) {
        //                 Swal.fire({
        //                     title: "",
        //                     text: data.message,
        //                     icon: "success",
        //                     confirmButtonText: 'OK',
        //                 }).then((result) => {
        //                     if (result.isConfirmed) {
        //                         // Clear the file input
        //                         $('#haveadomain').val('');

        //                         // Check if the image data is returned properly
        //                         if (data.data) {
        //                             // Create the new card HTML using data.data
        //                             let newCard = `
        //                         <div class="col-lg-4">
        //                             <div class="card shadow">
        //                                 <div class="card-body">
        //                                     <img src="${data.data.pic}" alt="Uploaded Image" class="img-fluid mt-2" />
        //                                 </div>
        //                             </div>
        //                         </div>
        //                     `;

        //                             // Append the new card to the domain data container
        //                             $('#showhaveadomainimagecard').append(newCard);
        //                         } else {
        //                             console.log(
        //                                 "No image data returned from the server."
        //                             );
        //                         }
        //                     }
        //                 });
        //             } else {
        //                 console.log("Failed to add image.");
        //             }
        //         },
        //         error: function(err) {
        //             console.log(err);
        //         }
        //     });
        // });

        $(document).on('click', '.upadateimagedomain', function(event) {
            event.preventDefault();

            // Create a FormData object from the form element
            var formData = new FormData($('#imageuploaddomainform')[0]);

            // Add the CSRF token to the FormData object
            formData.append('_token', "{{ csrf_token() }}");

            $.ajax({
                type: "POST",
                url: "{{ url('admin/domain-names/add-have-a-domain-card') }}",
                data: formData,
                contentType: false, // Prevent jQuery from overriding content type
                processData: false, // Prevent jQuery from converting form data into a query string
                success: function(data) {
                    console.log(data); // Debugging - Log the response to verify success

                    if (data.success) {
                        Swal.fire({
                            title: "",
                            text: data.message,
                            icon: "success",
                            confirmButtonText: 'OK',
                        }).then((result) => {
                            if (result.isConfirmed) {
                                // Clear the file input
                                $('#haveadomain').val('');

                                // Check if the image data is returned properly
                                if (data.data && data.data.pic && data.data.id) {
                                    // Find the existing card with the specific ID
                                    let card = $(`#card_${data.data.id}`);

                                    // Check if card exists
                                    if (card.length) {
                                        let imageUrl =
                                            `{{ asset('web/images/') }}/${data.data.pic}`;
                                        // Update the image source of the existing card
                                        card.find('img').attr('src', imageUrl);
                                        $(`#${data.data.id}`).hide();
                                    } else {
                                        console.error(
                                            "Card with the specified ID not found."
                                        );
                                    }
                                } else {
                                    console.error(
                                        "No image data returned from the server."
                                    );
                                }
                            }
                        });
                    } else {
                        Swal.fire({
                            title: "Error",
                            text: data.message || "Failed to update image.",
                            icon: "error",
                            confirmButtonText: 'OK'
                        });
                    }
                },
                error: function(err) {
                    console.error(err); // Log error for debugging
                    Swal.fire({
                        title: "Error",
                        text: "An unexpected error occurred. Please try again.",
                        icon: "error",
                        confirmButtonText: 'OK'
                    });
                }
            });

        });



        //delete ajax
        $(document).on('click', '.delete_have_a_domain_page', function(event) {
            event.preventDefault();
            var id = $(this).data('id');
            var slug = $(this).data('slug');
            var card = $(this).closest('.col-lg-4');
            $.ajax({
                type: "GET",
                url: "{{ url('admin/domain-names/delete-feature') }}/" + id + '/' + slug,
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
    });

    // Perfect Domain
    $(document).ready(function() {
        //update Popular Domain price data ajax
        $(document).on('submit', '#perfectdomainnameform', function(e) {
            e.preventDefault();

            var formData = new FormData(this);

            $.ajax({
                type: "POST",
                url: "{{ url('admin/domain-names/update-perfect-domain-card') }}",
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

                        // Update card content
                        var updatedCard = $('#populardomaindata').closest(
                            '.showpopulardomaindata');
                        updatedCard.empty().append(`
                    <input type="hidden" name="slug" class="title" value="${data.data.slug}">
                    <label for="title" class="text-dark">Default Title</label>
                    <input type="text" name="title" class="form-control title" value="${data.data.price_title}" id="title">
                    <label for="orange_title" class="text-dark">Orange Title</label>
                    <input type="text" name="orange_title" class="form-control orange_title" value="${data.data.price_orange_title}" id="orange_title">
                    <label for="desc" class="text-dark"><b>Sub Title</b></label>
                    <textarea name="desc" class="form-control desc" id="desc">${data.data.price_desc}</textarea>
                    <button type="submit" class="btn btn-primary mt-3">Update</button>
                `);
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            });
        });

        $(document).on('click', '.addperfectdomainbtn', function(event) {
            event.preventDefault();
            $.ajax({
                type: "POST",
                url: "{{ url('admin/domain-names/add-perfect-domain-card') }}",
                data: {
                    "_token": "{{ csrf_token() }}",
                    cid: 0,
                    title: $('.perfecttitle').val(),
                    desc: $('.perfectdesc').val(),
                    icon: $('.perfecticon').val(),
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

                        $('.showperfectdomaindata').append(`
                        <div class="col-lg-4">
                            <div class="card shadow showperfectdomaincard" id="${data.data.id }">
                                <div class="card-header">
                                    <button data-id="${data.data.id }"  data-slug="${data.data.slug }" id="deleteperfectdomainbtn" class="btn btn-danger deleteperfectdomainbtn"><i
                                            class="fa fa-trash"></i></button>
                                    <a href="# ${data.data.id }"><button
                                        data-id="${data.data.id }" class="btn btn-primary updateperfectdomainbtn" id="updateperfectdomainbtn"><i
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
                                                    <div class="row">

                                                        <div class="col-lg-6">
                                                            <label for=""
                                                                class="text-dark"> Title
                                                            </label>
                                                            <input type="text" name="title"
                                                                id="perfecttitle" class="form-control perfecttitle"
                                                                value="${data.data.title ?? '' }"
                                                                required>
                                                        </div>

                                                        <div class="col-lg-6">
                                                            <label for=""
                                                                class="text-dark"> Desc
                                                            </label>
                                                            <textarea name="desc" id="perfectdesc" class="form-control perfecttitle">${data.data.desc}</textarea>
                                                        </div>
                                                        <div class="col-lg-6">
                                                            <a href="https://fontawesome.com/icons"
                                                                target="_blank">View Icon
                                                                List</a><br>
                                                            <label for=""
                                                                class="text-dark"> Icon
                                                            </label>
                                                            <input type="text" name="icon"
                                                            id="perfecticon" class="form-control perfecticon"
                                                                value='${cleanedValue}'>
                                                        </div>
                                                        <div class="col-lg-6">
                                                            <button
                                                            id="updateperfectdomainbtn" data-id="${data.data.id }"  class="btn btn-primary mt-3 updateperfectdomainbtn">Update</button>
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
                        $('.perfecttitle').val('');
                        $('.perfectdesc').val('');
                        $('.perfecticon').val('')
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            })
        });

        $(document).on('click', '.deleteperfectdomainbtn', function(event) {
            event.preventDefault();
            var id = $(this).data('id');
            var slug = $(this).data('slug');
            var card = $(this).closest('.col-lg-4');
            $.ajax({
                type: "GET",
                url: "{{ url('admin/domain-names/delete-feature') }}/" + id + '/' + slug,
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
        $(document).on('click', '.updateperfectdomainbtn', function(event) {
            event.preventDefault();
            var popupContent = $(this).closest('.popup-content');
            var updateId = popupContent.find('.cid').val();
            var title = popupContent.find('.perfecttitle').val();
            var desc = popupContent.find('.perfectdesc').val();
            var icon = popupContent.find('.perfecticon').val();
            var slug = popupContent.find('.slug').val();

            $.ajax({
                type: "POST",
                url: "{{ url('admin/domain-names/add-perfect-domain-card') }}",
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
                        var updatedCard = $('.showperfectdomaindata').find('[data-id="' +
                            updateId +
                            '"]').closest('.col-lg-4');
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

    // Cost Of Domain
    $(document).ready(function() {

        //update Popular Domain price data ajax
        $(document).on('submit', '#costofdomainForm', function(e) {
            e.preventDefault();

            var formData = new FormData(this);

            $.ajax({
                type: "POST",
                url: "{{ url('admin/domain-names/update-cost-of-price') }}",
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

                        // Update card content
                        var updatedCard = $('#populardomaindata').closest(
                            '.showpopulardomaindata');
                        updatedCard.empty().append(`
                    <input type="hidden" name="slug" class="title" value="${data.data.slug}">
                    <label for="title" class="text-dark">Default Title</label>
                    <input type="text" name="title" class="form-control title" value="${data.data.cost_of_domain_title}" id="title">
                    <label for="orange_title" class="text-dark">Orange Title</label>
                    <input type="text" name="orange_title" class="form-control orange_title" value="${data.data.cost_of_domain_orange_title}" id="orange_title">
                    <label for="desc" class="text-dark"><b>Sub Title</b></label>
                    <textarea name="desc" class="form-control desc" id="desc">${data.data.cost_of_domain_desc}</textarea>
                    <button type="submit" class="btn btn-primary mt-3">Update</button>
                `);
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            });
        });

        // $(document).on('click', '.adddomaincostbtn', function(event) {
        //     event.preventDefault();
        //     $.ajax({
        //         type: "POST",
        //         url: "{{ url('admin/domain-names/add-cost-of-domain-card') }}",
        //         data: {
        //             "_token": "{{ csrf_token() }}",
        //             cid: $('.cid').val(),
        //             domainextension: $('#domainextension').val(),
        //             domainprice: $('#domainprice').val(),
        //             domainrenewprice: $('#domainrenewprice').val(),
        //             transferprice: $('#transferprice').val(),
        //             slug: $('.slug').val(),
        //         },
        //         success: function(data) {
        //             if (data.success) {
        //                 Swal.fire({
        //                     title: "Success",
        //                     text: data.message,
        //                     icon: "success"
        //                 });

        //                 // Append new domain card dynamically
        //                 $('.showperfectdomaindata').append(`
        //         <div class="col-lg-4">
        //             <div class="card shadow showperfectdomaincard" id="${data.data.id}">
        //                 <div class="card-header">
        //                     <button data-id="${data.data.id}" data-slug="${data.data.slug}" id="deleteperfectdomainbtn" class="btn btn-danger deleteperfectdomainbtn">
        //                         <i class="fa fa-trash"></i>
        //                     </button>
        //                     <a href="# ${data.data.id}">
        //                         <button data-id="${data.data.id}" class="btn btn-primary updateperfectdomainbtn" id="updateperfectdomainbtn">
        //                             <i class="fas fa-edit"></i>
        //                         </button>
        //                     </a>
        //                 </div>
        //                 <div class="card-body">
        //                     <h4 class="text-center">${data.data.domainextension}</h4>
        //                     <p>New Price: ${data.data.domainprice}</p>
        //                     <p>Renew Price: ${data.data.domainrenewprice}</p>
        //                     <p>Transfer Price: ${data.data.transferprice}</p>
        //                 </div>
        //             </div>
        //         </div>
        //         `);

        //                 // Clear the input fields after successful submission
        //                 $('#domainextension').val('');
        //                 $('#domainprice').val('');
        //                 $('#domainrenewprice').val('');
        //                 $('#transferprice').val('');
        //             }
        //         },
        //         error: function(err) {
        //             console.log(err);
        //         }
        //     });
        // });

        $(document).on('click', '.adddomaincostbtn', function(event) {
            event.preventDefault();
            $.ajax({
                type: "POST",
                url: "{{ url('admin/domain-names/add-cost-of-domain-card') }}",
                data: {
                    "_token": "{{ csrf_token() }}",
                    cid: $('.cid').val(),
                    domainextension: $('#domainextension').val(),
                    domainprice: $('#domainprice').val(),
                    domainrenewprice: $('#domainrenewprice').val(),
                    transferprice: $('#transferprice').val(),
                    slug: $('.slug').val(),
                },
                success: function(data) {
                    if (data.success) {
                        Swal.fire({
                            title: "Success",
                            text: data.message,
                            icon: "success"
                        });

                        // Append new domain row dynamically to the table
                        $('.showdomaincostdata').append(`
                    <tr id="${data.data.id}">
                        <th scope="row">${$('.showdomaincostdata tr').length + 1}</th>
                        <td>
                            <input type="text" class="form-control domainextension" value="${data.data.domain_extension}" data-id="${data.data.id}">
                        </td>
                        <td>
                            <input type="hidden" name="slug" class="form-control slug" value="${data.data.slug}">
                            <input type="text" class="form-control domainprice" value="${data.data.domain_new_price}" data-id="${data.data.id}">
                        </td>
                        <td>
                            <input type="text" class="form-control domainrenewprice" value="${data.data.domain_renew_price}" data-id="${data.data.id}">
                        </td>
                        <td>
                            <input type="text" class="form-control transferprice" value="${data.data.domain_transfer_price}" data-id="${data.data.id}">
                        </td>
                        <td>
                            <button class="btn btn-primary update-domain-cost" data-id="${data.data.id}">Update</button>
                            <button class="btn btn-danger delete-domain-cost" data-id="${data.data.id}" data-slug="${data.data.slug}">Delete</button>
                        </td>
                    </tr>
                `);

                        // Clear the input fields after successful submission
                        $('#domainextension').val('');
                        $('#domainprice').val('');
                        $('#domainrenewprice').val('');
                        $('#transferprice').val('');
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            });
        });




        // delete code
        $(document).on('click', '.delete-domain-cost', function(event) {
            event.preventDefault();
            var id = $(this).data('id'); // Get the ID of the domain to delete
            var slug = $(this).data('slug'); // Get the slug
            var row = $(this).closest('tr'); // Get the closest table row

            // Confirm the deletion
            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Proceed with the AJAX request to delete
                    $.ajax({
                        type: "GET",
                        url: "{{ url('admin/domain-names/delete-feature') }}/" +
                            id + '/' + slug, // Ensure this URL matches your route
                        success: function(data) {
                            if (data.success) {
                                Swal.fire({
                                    title: "",
                                    text: data.message,
                                    icon: "success"
                                });
                                // Remove the row from the table
                                row.remove();
                            } else {
                                Swal.fire({
                                    title: "Error",
                                    text: data.message,
                                    icon: "error"
                                });
                            }
                        },
                        error: function(err) {
                            console.log(err);
                            Swal.fire({
                                title: "Error",
                                text: "An error occurred while trying to delete.",
                                icon: "error"
                            });
                        }
                    });
                }
            });
        });


        // update code
        $(document).on('click', '.update-domain-cost', function(event) {
            event.preventDefault();

            var updateId = $(this).data('id'); // Get the domain ID
            var slug = $(this).closest('tr').find('.slug').val(); // Get the slug
            var domainExtension = $(this).closest('tr').find('.domainextension')
                .val(); // Get domain extension
            var domainPrice = $(this).closest('tr').find('.domainprice').val(); // Get new price
            var domainRenewPrice = $(this).closest('tr').find('.domainrenewprice')
                .val(); // Get renew price
            var transferPrice = $(this).closest('tr').find('.transferprice')
                .val(); // Get transfer price

            // Make AJAX request to update the domain cost
            $.ajax({
                type: "POST",
                url: "{{ url('admin/domain-names/add-cost-of-domain-card') }}", // Ensure this URL matches your route
                data: {
                    "_token": "{{ csrf_token() }}",
                    cid: updateId,
                    slug: slug, // Include slug in the data
                    domainextension: domainExtension, // Include domain extension in the data
                    domainprice: domainPrice,
                    domainrenewprice: domainRenewPrice,
                    transferprice: transferPrice,
                },
                success: function(data) {
                    if (data.success) {
                        Swal.fire({
                            title: "Updated",
                            text: data.message,
                            icon: "success"
                        });

                        // Optionally update the displayed values (not needed as inputs show updated values)
                    } else {
                        Swal.fire({
                            title: "Error",
                            text: data.message,
                            icon: "error"
                        });
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            });
        });






    });

    $(document).ready(function() {
        // Add Transfer Domain Card
        $('#addtransferdomainFrom').on('submit', function(event) {
            event.preventDefault(); // Prevent form submission

            $.ajax({
                type: "POST",
                url: "{{ url('admin/domain-names/add-transfer-domain-card') }}", // Your original route
                data: {
                    "_token": "{{ csrf_token() }}",
                    cid: 0, // Include the cid here in the data
                    title: $('#transferdomaintitle')
                        .val(), // Ensure you're getting the title from the input field
                    desc: $('#transferdomaindesc').val(),
                    slug: $('.slug').val(),
                },
                success: function(data) {
                    if (data.success) {
                        Swal.fire({
                            title: "",
                            text: data.message,
                            icon: "success"
                        });

                        // Append new card and modal for the added transfer domain step
                        $('#showtransferdomaindata').append(`
                    <div class="col-lg-4">
                        <div class="card shadow transferdata" id="transfer-data-card-${data.data.id}">
                            <div class="card-header">
                                <button data-id="${data.data.id}" class="btn btn-danger deletetransferdomainbtn"><i class="fa fa-trash"></i></button>
                                <button data-id="${data.data.id}" class="btn btn-primary updatetransferdomainbtn" data-toggle="modal" data-target="#transfer-domain-Modal-${data.data.id}"><i class="fas fa-edit"></i></button>
                            </div>
                            <div class="card-body">
                                <h3>${data.data.title}</h3>
                                <p>${data.data.desc}</p>
                            </div>
                        </div>
                    </div>



                    <div id="${data.data.id}" class="popup-container">
                                                    <div class="popup-content">
                                                        <a href="#" class="close">&times;</a>
                                                        <form method="post" enctype="multipart/form-data"
                                                            id="post-form" data-id="cid">
                                                            <input type="hidden" id="cid" class="cid"
                                                                value="${data.data.id}" name="cid">
                                                            @csrf
                                                            <input type="hidden" name="slug" class="slug"
                                                                value="{{ $slug ?? '' }}">
                                                            <div class="card p-2">
                                                                <h3>UPADATE STEPS </h3>
                                                                <div class="row">
                                                                    <div class="col-lg-6">
                                                                        <label for="" class="text-dark">
                                                                            Title
                                                                        </label>
                                                                        <input type="text" name="title"
                                                                            id="updatewhyvnettitle"
                                                                            class="form-control updatewhyvnettitle"
                                                                            value="${data.data.title}"
                                                                            required>
                                                                    </div>

                                                                    <div class="col-lg-6">
                                                                        <label for="" class="text-dark">
                                                                            Desc
                                                                        </label>
                                                                        <textarea name="desc" id="updatewhyvnetdesc" class="form-control updatewhyvnetdesc editor">${data.data.desc}</textarea>
                                                                    </div>
                                                                    <div class="col-lg-6">
                                                                        <button id="updatewhyvnetbtn"
                                                                            data-id="${data.data.id}"
                                                                            class="btn btn-primary mt-3 updatetransferdomainbtn">Update</button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>`);

                        // Clear form fields after successful addition
                        $('#transferdomaintitle').val(''); // Use the correct input field ID
                        $('#transferdomaindesc').val('');
                    } else {
                        Swal.fire({
                            title: "Error",
                            text: data.message || 'An error occurred.',
                            icon: "error"
                        });
                    }
                },
                error: function() {
                    // Optionally show an error message without console logging
                    Swal.fire({
                        title: "Error",
                        text: "An error occurred. Please try again.",
                        icon: "error"
                    });
                }
            });
        });




        // Update Renew Domain
        // $(document).on('submit', '#updatetransferdomainbtn', function(event) {
        //     event.preventDefault();
        //     var renewId = $(this).data('id');
        //     $.ajax({
        //         type: "POST",
        //         url: "{{ url('admin/domain-names/add_transfer_domain') }}/" + renewId,
        //         data: $(this).serialize(),
        //         success: function(data) {
        //             // Handle success
        //             if (data.success) {
        //                 $('#renew-card-' + renewId).find('h3').text(data.data.title);
        //                 $('#renew-card-' + renewId).find('p').text(data.data.desc);
        //                 // Close modal
        //                 $('#updateRenewDomainModal-' + renewId).modal('hide');
        //             }
        //         },
        //         error: function(err) {
        //             console.log(err);
        //         }
        //     });
        // });

        $(document).on('click', '.updatetransferdomainbtn', function(event) {
            event.preventDefault(); // Prevent default form submission
            var renewId = $(this).data('id'); // Get the ID from the button's data attribute

            // Get the form associated with this button
            var form = $(this).closest('.popup-content').find('form');

            $.ajax({
                type: "POST",
                url: "{{ url('admin/domain-names/add-transfer-domain-card') }}",
                data: form.serialize(), // Serialize the form data

                success: function(data) {
                    if (data.success) {
                        Swal.fire({
                            title: "",
                            text: data.message,
                            icon: "success"
                        });
                        $('#' + renewId).find('h3').text(data.data.title); // Update title
                        $('#' + renewId).find('p').text(data.data
                            .desc); // Update description
                        $('#' + renewId).hide();
                        // closePopup(renewId); // Call your function to close the popup
                    }
                },
                error: function(err) {
                    console.log(err); // Log any errors
                }
            });
        });

        //update Support title data ajax
        $("#updatetransferdomainHeading").submit(function(e) {
            e.preventDefault();
            var formData = new FormData(this);

            $.ajax({
                type: "POST",
                url: "{{ url('admin/domain-names/update-transfer-domain-heading') }}", // Your original route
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

                        // Update existing form inputs dynamically with the new data
                        $('input.slug').val(data.data.slug);
                        $('input.title').val(data.data.transfer_domain_title);
                        $('input.orange_title').val(data.data.transfer_domain_orange_title);

                        // Conditionally update the textarea for description
                        $('textarea.desc').val(data.data.transfer_domain_desc ? data.data
                            .transfer_domain_desc : '');
                        $('#' + renewId).closest('.popup-container').hide();
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            });
        });


        // Delete Renew Domain
        $(document).on('click', '.deletetransferdomainbtn', function() {
            var renewId = $(this).data('id');
            var slug = $(this).data('slug');
            $.ajax({
                type: "GET",
                url: "{{ url('admin/domain-names/delete-feature') }}/" + renewId + '/' + slug,
                success: function(data) {
                    // Handle success
                    if (data.success) {
                        Swal.fire({
                            title: "",
                            text: data.message,
                            icon: "success"
                        });
                        $('#' + renewId).remove();
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            });
        });
    });

    // New Price Popular Domain Price
    $(document).ready(function() {

        //update Popular Domain price data ajax
        $(document).on('submit', '#populardomainForm', function(e) {
            e.preventDefault();

            var formData = new FormData(this);

            $.ajax({
                type: "POST",
                url: "{{ url('admin/domain-names/update-popular-domain-heading') }}",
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

                        // Update card content
                        var updatedCard = $('#populardomaindata').closest(
                            '.showpopulardomaindata');
                        updatedCard.empty().append(`
            <input type="hidden" name="slug" class="title" value="${data.data.slug}">
            <label for="title" class="text-dark">Default Title</label>
            <input type="text" name="title" class="form-control title" value="${data.data.price_title}" id="title">
            <label for="orange_title" class="text-dark">Orange Title</label>
            <input type="text" name="orange_title" class="form-control orange_title" value="${data.data.price_orange_title}" id="orange_title">
            <label for="desc" class="text-dark"><b>Sub Title</b></label>
            <textarea name="desc" class="form-control desc" id="desc">${data.data.price_desc}</textarea>
            <button type="submit" class="btn btn-primary mt-3">Update</button>
        `);
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            });
        });



        $(document).on('click', '.addoopulardomainbtn', function(event) {
            event.preventDefault();
            $.ajax({
                type: "POST",
                url: "{{ url('admin/domain-names/add-popular-domain-card') }}",
                data: {
                    "_token": "{{ csrf_token() }}",
                    cid: $('.cid').val(),
                    domainextension: $('#domainextension').val(),
                    domainprice: $('#domainprice').val(),
                    // domainrenewprice: $('#domainrenewprice').val(),
                    // transferprice: $('#transferprice').val(),
                    slug: $('.slug').val(),
                },
                success: function(data) {
                    if (data.success) {
                        Swal.fire({
                            title: "Success",
                            text: data.message,
                            icon: "success"
                        });

                        // Append new domain row dynamically to the table
                        $('.showpopulardomainprice').append(`
            <tr id="${data.data.id}">
                <th scope="row">${$('.showpopulardomainprice tr').length + 1}</th>
                <td>
                    <input type="text" class="form-control domainextension" value="${data.data.domain_extension}" data-id="${data.data.id}">
                </td>
                <td>
                    <input type="hidden" name="slug" class="form-control slug" value="${data.data.slug}">
                    <input type="text" class="form-control domainprice" value="${data.data.domain_new_price}" data-id="${data.data.id}">
                </td>
                <td>
                    <button class="btn btn-primary update-popular-domain-cost" data-id="${data.data.id}">Update</button>
                    <button class="btn btn-danger delete-popular-domain-cost" data-id="${data.data.id}" data-slug="${data.data.slug}">Delete</button>
                </td>
            </tr>
        `);

                        // Clear the input fields after successful submission
                        $('#domainextension').val('');
                        $('#domainprice').val('');
                        $('#domainrenewprice').val('');
                        $('#transferprice').val('');
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            });
        });
        // delete code
        $(document).on('click', '.delete-popular-domain-cost', function(event) {
            event.preventDefault();
            var id = $(this).data('id'); // Get the ID of the domain to delete
            var slug = $(this).data('slug'); // Get the slug
            var row = $(this).closest('tr'); // Get the closest table row

            // Confirm the deletion
            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Proceed with the AJAX request to delete
                    $.ajax({
                        type: "GET",
                        url: "{{ url('admin/domain-names/delete-feature') }}/" +
                            id + '/' + slug, // Ensure this URL matches your route
                        success: function(data) {
                            if (data.success) {
                                Swal.fire({
                                    title: "",
                                    text: data.message,
                                    icon: "success"
                                });
                                // Remove the row from the table
                                row.remove();
                            } else {
                                Swal.fire({
                                    title: "Error",
                                    text: data.message,
                                    icon: "error"
                                });
                            }
                        },
                        error: function(err) {
                            console.log(err);
                            Swal.fire({
                                title: "Error",
                                text: "An error occurred while trying to delete.",
                                icon: "error"
                            });
                        }
                    });
                }
            });
        });


        // update code
        $(document).on('click', '.update-popular-domain-cost', function(event) {
            event.preventDefault();

            var updateId = $(this).data('id'); // Get the domain ID
            var slug = $(this).closest('tr').find('.slug').val(); // Get the slug
            var domainExtension = $(this).closest('tr').find('.domainextension')
                .val(); // Get domain extension
            var domainPrice = $(this).closest('tr').find('.domainprice').val(); // Get new price
            // var domainRenewPrice = $(this).closest('tr').find('.domainrenewprice')
            //     .val(); // Get renew price
            // var transferPrice = $(this).closest('tr').find('.transferprice')
            //     .val(); // Get transfer price

            // Make AJAX request to update the domain cost
            $.ajax({
                type: "POST",
                url: "{{ url('admin/domain-names/add-popular-domain-card') }}", // Ensure this URL matches your route
                data: {
                    "_token": "{{ csrf_token() }}",
                    cid: updateId,
                    slug: slug, // Include slug in the data
                    domainextension: domainExtension, // Include domain extension in the data
                    domainprice: domainPrice,
                    // domainrenewprice: domainRenewPrice,
                    // transferprice: transferPrice,
                },
                success: function(data) {
                    if (data.success) {
                        Swal.fire({
                            title: "Updated",
                            text: data.message,
                            icon: "success"
                        });

                        // Optionally update the displayed values (not needed as inputs show updated values)
                    } else {
                        Swal.fire({
                            title: "Error",
                            text: data.message,
                            icon: "error"
                        });
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            });
        });
    });

    // New Price More Domain Price
    $(document).ready(function() {

        //update Popular Domain price data ajax
        $(document).on('submit', '#moredomainForm', function(e) {
            e.preventDefault();

            var formData = new FormData(this);

            $.ajax({
                type: "POST",
                url: "{{ url('admin/domain-names/update-more-domain-heading') }}",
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

                        // Update card content
                        var updatedCard = $('#populardomaindata').closest(
                            '.showmoredomaindata');
                        updatedCard.empty().append(`
    <input type="hidden" name="slug" class="title" value="${data.data.slug}">
    <label for="title" class="text-dark">Default Title</label>
    <input type="text" name="title" class="form-control title" value="${data.data.more_domain_title}" id="title">
    <label for="orange_title" class="text-dark">Orange Title</label>
    <input type="text" name="orange_title" class="form-control orange_title" value="${data.data.more_domain_orange_title}" id="orange_title">
    <label for="desc" class="text-dark"><b>Sub Title</b></label>
    <textarea name="desc" class="form-control desc" id="desc">${data.data.more_domain_desc}</textarea>
    <button type="submit" class="btn btn-primary mt-3">Update</button>
`);
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            });
        });



        $(document).on('click', '.addmoredomainbtn', function(event) {
            event.preventDefault(); // Prevent default form submission

            $.ajax({
                type: "POST",
                url: "{{ url('admin/domain-names/add-more-domain-card') }}",
                data: {
                    "_token": "{{ csrf_token() }}",
                    cid: $('.cid').val(),
                    domainextension: $('#moredomainextension').val(),
                    domainprice: $('#moredomainprice').val(),
                    slug: $('.slug').val(),
                },
                success: function(data) {
                    if (data.success) {
                        Swal.fire({
                            title: "Success",
                            text: data.message,
                            icon: "success"
                        });

                        // Append new domain row dynamically to the table
                        $('.showmoredomaindata').append(`
                    <tr id="${data.data.id}">
                        <th scope="row">${$('.showmoredomaindata tr').length + 1}</th>
                        <td>
                            <input type="text" class="form-control domainextension" value="${data.data.domain_extension}" data-id="${data.data.id}">
                        </td>
                        <td>
                            <input type="hidden" name="slug" class="form-control slug" value="${data.data.slug}">
                            <input type="text" class="form-control domainprice" value="${data.data.domain_new_price}" data-id="${data.data.id}">
                        </td>
                        <td>
                            <button class="btn btn-primary  update-more-domain-cost" data-id="${data.data.id}">Update</button>
                            <button class="btn btn-danger delete-more-domain-cost" data-id="${data.data.id}" data-slug="${data.data.slug}">Delete</button>
                        </td>
                    </tr>
                `);

                        // Clear the input fields after successful submission
                        $('#moredomainextension').val('');
                        $('#moredomainprice').val('');
                    }
                },
                error: function(err) {
                    console.log(err);
                    Swal.fire({
                        title: "Error",
                        text: "There was an error adding the domain.",
                        icon: "error"
                    });
                }
            });
        });

        // delete code
        $(document).on('click', '.delete-more-domain-cost', function(event) {
            event.preventDefault();
            var id = $(this).data('id'); // Get the ID of the domain to delete
            var slug = $(this).data('slug'); // Get the slug
            var row = $(this).closest('tr'); // Get the closest table row

            // Confirm the deletion
            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Proceed with the AJAX request to delete
                    $.ajax({
                        type: "GET",
                        url: "{{ url('admin/domain-names/delete-feature') }}/" +
                            id + '/' + slug, // Ensure this URL matches your route
                        success: function(data) {
                            if (data.success) {
                                Swal.fire({
                                    title: "",
                                    text: data.message,
                                    icon: "success"
                                });
                                // Remove the row from the table
                                row.remove();
                            } else {
                                Swal.fire({
                                    title: "Error",
                                    text: data.message,
                                    icon: "error"
                                });
                            }
                        },
                        error: function(err) {
                            console.log(err);
                            Swal.fire({
                                title: "Error",
                                text: "An error occurred while trying to delete.",
                                icon: "error"
                            });
                        }
                    });
                }
            });
        });


        // update code
        $(document).on('click', '.update-more-domain-cost', function(event) {
            event.preventDefault();

            var updateId = $(this).data('id'); // Get the domain ID
            var slug = $(this).closest('tr').find('.slug').val(); // Get the slug
            var domainExtension = $(this).closest('tr').find('.domainextension')
                .val(); // Get domain extension
            var domainPrice = $(this).closest('tr').find('.domainprice').val(); // Get new price
            // var domainRenewPrice = $(this).closest('tr').find('.domainrenewprice')
            //     .val(); // Get renew price
            // var transferPrice = $(this).closest('tr').find('.transferprice')
            //     .val(); // Get transfer price

            // Make AJAX request to update the domain cost
            $.ajax({
                type: "POST",
                url: "{{ url('admin/domain-names/add-more-domain-card') }}", // Ensure this URL matches your route
                data: {
                    "_token": "{{ csrf_token() }}",
                    cid: updateId,
                    slug: slug, // Include slug in the data
                    domainextension: domainExtension, // Include domain extension in the data
                    domainprice: domainPrice,
                    // domainrenewprice: domainRenewPrice,
                    // transferprice: transferPrice,
                },
                success: function(data) {
                    if (data.success) {
                        Swal.fire({
                            title: "Updated",
                            text: data.message,
                            icon: "success"
                        });

                        // Optionally update the displayed values (not needed as inputs show updated values)
                    } else {
                        Swal.fire({
                            title: "Error",
                            text: data.message,
                            icon: "error"
                        });
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            });
        });
    });


    // Renewal Price Popular Domain Price
    $(document).ready(function() {

        //update Popular Domain price data ajax
        $(document).on('submit', '#renewalpopulardomainForm', function(e) {
            e.preventDefault();

            var formData = new FormData(this);

            $.ajax({
                type: "POST",
                url: "{{ url('admin/domain-names/update-popular-renewal-domain-heading') }}",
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

                        // Update card content
                        var updatedCard = $('#populardomaindata').closest(
                            '.showpopulardomaindata');
                        updatedCard.empty().append(`
    <input type="hidden" name="slug" class="title" value="${data.data.slug}">
    <label for="title" class="text-dark">Default Title</label>
    <input type="text" name="title" class="form-control title" value="${data.data.price_title}" id="title">
    <label for="orange_title" class="text-dark">Orange Title</label>
    <input type="text" name="orange_title" class="form-control orange_title" value="${data.data.price_orange_title}" id="orange_title">
    <label for="desc" class="text-dark"><b>Sub Title</b></label>
    <textarea name="desc" class="form-control desc" id="desc">${data.data.price_desc}</textarea>
    <button type="submit" class="btn btn-primary mt-3">Update</button>
`);
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            });
        });



        $(document).on('click', '.renewaladdoopulardomainbtn', function(event) {
            event.preventDefault();
            $.ajax({
                type: "POST",
                url: "{{ url('admin/domain-names/add-popular-renewal-domain-card') }}",
                data: {
                    "_token": "{{ csrf_token() }}",
                    cid: $('.cid').val(),
                    domainextension: $('#renewaldomainextension').val(),
                    domainrenewprice: $('#renewaldomainprice').val(),
                    // domainrenewprice: $('#domainrenewprice').val(),
                    // transferprice: $('#transferprice').val(),
                    slug: $('.slug').val(),
                },
                success: function(data) {
                    if (data.success) {
                        Swal.fire({
                            title: "Success",
                            text: data.message,
                            icon: "success"
                        });

                        // Append new domain row dynamically to the table
                        $('.showpopulardomainprice').append(`
    <tr id="${data.data.id}">
        <th scope="row">${$('.showpopulardomainprice tr').length + 1}</th>
        <td>
            <input type="text" class="form-control renewaldomainextension" value="${data.data.domain_extension}" data-id="${data.data.id}">
        </td>
        <td>
            <input type="hidden" name="slug" class="form-control slug" value="${data.data.slug}">
            <input type="text" class="form-control renewaldomainprices" value="${data.data.domain_renew_price}" data-id="${data.data.id}">
        </td>
        <td>
            <button class="btn btn-primary update-popular-renew-domain-cost" data-id="${data.data.id}">Update</button>
            <button class="btn btn-danger delete-popular-renew-domain-cost" data-id="${data.data.id}" data-slug="${data.data.slug}">Delete</button>
        </td>
    </tr>
`);

                        // Clear the input fields after successful submission
                        $('#renewaldomainextension').val('');
                        $('#renewaldomainprice').val('');
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            });
        });
        // delete code
        $(document).on('click', '.delete-popular-renew-domain-cost', function(event) {
            event.preventDefault();
            var id = $(this).data('id'); // Get the ID of the domain to delete
            var slug = $(this).data('slug'); // Get the slug
            var row = $(this).closest('tr'); // Get the closest table row

            // Confirm the deletion
            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Proceed with the AJAX request to delete
                    $.ajax({
                        type: "GET",
                        url: "{{ url('admin/domain-names/delete-feature') }}/" +
                            id + '/' + slug, // Ensure this URL matches your route
                        success: function(data) {
                            if (data.success) {
                                Swal.fire({
                                    title: "",
                                    text: data.message,
                                    icon: "success"
                                });
                                // Remove the row from the table
                                row.remove();
                            } else {
                                Swal.fire({
                                    title: "Error",
                                    text: data.message,
                                    icon: "error"
                                });
                            }
                        },
                        error: function(err) {
                            console.log(err);
                            Swal.fire({
                                title: "Error",
                                text: "An error occurred while trying to delete.",
                                icon: "error"
                            });
                        }
                    });
                }
            });
        });


        // update code
        $(document).on('click', '.update-popular-renew-domain-cost', function(event) {
            event.preventDefault();

            var updateId = $(this).data('id'); // Get the domain ID
            var slug = $(this).closest('tr').find('.slug').val(); // Get the slug
            var domainExtension = $(this).closest('tr').find('.renewaldomainextension')
                .val(); // Get domain extension
            var domainRenewPrice = $(this).closest('tr').find('.renewaldomainprices')
                .val(); // Get renew price
            // var transferPrice = $(this).closest('tr').find('.transferprice')
            //     .val(); // Get transfer price

            // Make AJAX request to update the domain cost
            $.ajax({
                type: "POST",
                url: "{{ url('admin/domain-names/add-popular-renewal-domain-card') }}", // Ensure this URL matches your route
                data: {
                    "_token": "{{ csrf_token() }}",
                    cid: updateId,
                    slug: slug, // Include slug in the data
                    domainextension: domainExtension, // Include domain extension in the data
                    domainrenewprice: domainRenewPrice,
                },
                success: function(data) {
                    if (data.success) {
                        Swal.fire({
                            title: "Updated",
                            text: data.message,
                            icon: "success"
                        });

                        // Optionally update the displayed values (not needed as inputs show updated values)
                    } else {
                        Swal.fire({
                            title: "Error",
                            text: data.message,
                            icon: "error"
                        });
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            });
        });
    });

    // Renewal Price More Domain Price
    $(document).ready(function() {

        //update Popular Domain price data ajax
        $(document).on('submit', '#morerenewdomainform', function(e) {
            e.preventDefault();

            var formData = new FormData(this);

            $.ajax({
                type: "POST",
                url: "{{ url('admin/domain-names/update-more-renewal-domain-heading') }}",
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

                        // Update card content
                        var updatedCard = $('#populardomaindata').closest(
                            '.showmoredomaindata');
                        updatedCard.empty().append(`
<input type="hidden" name="slug" class="title" value="${data.data.slug}">
<label for="title" class="text-dark">Default Title</label>
<input type="text" name="title" class="form-control title" value="${data.data.more_domain_title}" id="title">
<label for="orange_title" class="text-dark">Orange Title</label>
<input type="text" name="orange_title" class="form-control orange_title" value="${data.data.more_domain_orange_title}" id="orange_title">
<label for="desc" class="text-dark"><b>Sub Title</b></label>
<textarea name="desc" class="form-control desc" id="desc">${data.data.more_domain_desc}</textarea>
<button type="submit" class="btn btn-primary mt-3">Update</button>
`);
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            });
        });



        $(document).on('click', '.addmorerenewdomainbtn', function(event) {
            event.preventDefault(); // Prevent default form submission

            $.ajax({
                type: "POST",
                url: "{{ url('admin/domain-names/add-more-renewal-domain-card') }}",
                data: {
                    "_token": "{{ csrf_token() }}",
                    cid: $('.cid').val(),
                    domainextension: $('#morerenewdomainextension').val(),
                    domainrenewprice: $('#morerenewdomainrenewprice').val(),
                    slug: $('.slug').val(),
                },
                success: function(data) {
                    if (data.success) {
                        Swal.fire({
                            title: "Success",
                            text: data.message,
                            icon: "success"
                        });

                        // Append new domain row dynamically to the table
                        $('.showmorerenewdomaindata').append(`
            <tr id="${data.data.id}">
                <th scope="row">${$('.showmorerenewdomaindata tr').length + 1}</th>
                <td>
                    <input type="text" class="form-control renewmoredomainextension" value="${data.data.domain_extension}" data-id="${data.data.id}">
                </td>
                <td>
                    <input type="hidden" name="slug" class="form-control slug" value="${data.data.slug}">
                    <input type="text" class="form-control renewmoredomainrenewprice" value="${data.data.domain_renew_price}" data-id="${data.data.id}">
                </td>
                <td>
                    <button class="btn btn-primary update-more-renew-domain-cost" data-id="${data.data.id}">Update</button>
                    <button class="btn btn-danger delete-more-renew-domain-cost" data-id="${data.data.id}" data-slug="${data.data.slug}">Delete</button>
                </td>
            </tr>
        `);

                        // Clear the input fields after successful submission
                        $('#morerenewdomainextension').val('');
                        $('#morerenewdomainrenewprice').val('');
                    }
                },
                error: function(err) {
                    console.log(err);
                    Swal.fire({
                        title: "Error",
                        text: "There was an error adding the domain.",
                        icon: "error"
                    });
                }
            });
        });

        // delete code
        $(document).on('click', '.delete-more-renew-domain-cost', function(event) {
            event.preventDefault();
            var id = $(this).data('id'); // Get the ID of the domain to delete
            var slug = $(this).data('slug'); // Get the slug
            var row = $(this).closest('tr'); // Get the closest table row

            // Confirm the deletion
            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Proceed with the AJAX request to delete
                    $.ajax({
                        type: "GET",
                        url: "{{ url('admin/domain-names/delete-feature') }}/" +
                            id + '/' + slug, // Ensure this URL matches your route
                        success: function(data) {
                            if (data.success) {
                                Swal.fire({
                                    title: "",
                                    text: data.message,
                                    icon: "success"
                                });
                                // Remove the row from the table
                                row.remove();
                            } else {
                                Swal.fire({
                                    title: "Error",
                                    text: data.message,
                                    icon: "error"
                                });
                            }
                        },
                        error: function(err) {
                            console.log(err);
                            Swal.fire({
                                title: "Error",
                                text: "An error occurred while trying to delete.",
                                icon: "error"
                            });
                        }
                    });
                }
            });
        });


        // update code
        $(document).on('click', '.update-more-renew-domain-cost', function(event) {
            event.preventDefault();

            var updateId = $(this).data('id'); // Get the domain ID
            var slug = $(this).closest('tr').find('.slug').val(); // Get the slug
            var domainExtension = $(this).closest('tr').find('.renewmoredomainextension')
                .val(); // Get domain extension
            var domainRenewPrice = $(this).closest('tr').find('.renewmoredomainrenewprice')
                .val(); // Get new price
            // var domainRenewPrice = $(this).closest('tr').find('.domainrenewprice')
            //     .val(); // Get renew price
            // var transferPrice = $(this).closest('tr').find('.transferprice')
            //     .val(); // Get transfer price

            // Make AJAX request to update the domain cost
            $.ajax({
                type: "POST",
                url: "{{ url('admin/domain-names/add-more-renewal-domain-card') }}", // Ensure this URL matches your route
                data: {
                    "_token": "{{ csrf_token() }}",
                    cid: updateId,
                    slug: slug, // Include slug in the data
                    domainrenewprice: domainRenewPrice, // Include domain extension in the data
                    domainextension: domainExtension,

                    // transferprice: transferPrice,
                },
                success: function(data) {
                    if (data.success) {
                        Swal.fire({
                            title: "Updated",
                            text: data.message,
                            icon: "success"
                        });

                        // Optionally update the displayed values (not needed as inputs show updated values)
                    } else {
                        Swal.fire({
                            title: "Error",
                            text: data.message,
                            icon: "error"
                        });
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            });
        });
    });


    // Transfer Price Popular Domain Price
    $(document).ready(function() {

        //update Popular Domain price data ajax
        $(document).on('submit', '#transferpopulardomainForm', function(e) {
            e.preventDefault();

            var formData = new FormData(this);

            $.ajax({
                type: "POST",
                url: "{{ url('admin/domain-names/update-popular-transfer-domain-heading') }}",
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

                        // Update card content
                        var updatedCard = $('#populardomaindata').closest(
                            '.showpopulardomaindata');
                        updatedCard.empty().append(`
<input type="hidden" name="slug" class="title" value="${data.data.slug}">
<label for="title" class="text-dark">Default Title</label>
<input type="text" name="title" class="form-control title" value="${data.data.price_title}" id="title">
<label for="orange_title" class="text-dark">Orange Title</label>
<input type="text" name="orange_title" class="form-control orange_title" value="${data.data.price_orange_title}" id="orange_title">
<label for="desc" class="text-dark"><b>Sub Title</b></label>
<textarea name="desc" class="form-control desc" id="desc">${data.data.price_desc}</textarea>
<button type="submit" class="btn btn-primary mt-3">Update</button>
`);
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            });
        });



        $(document).on('click', '.transferaddoopulardomainbtn', function(event) {
            event.preventDefault();
            $.ajax({
                type: "POST",
                url: "{{ url('admin/domain-names/add-popular-transfer-domain-card') }}",
                data: {
                    "_token": "{{ csrf_token() }}",
                    cid: $('.cid').val(),
                    domainextension: $('#transferdomainextension').val(),
                    transferprice: $('#transferdomainprice').val(),
                    slug: $('.slug').val(),
                },
                success: function(data) {
                    if (data.success) {
                        Swal.fire({
                            title: "Success",
                            text: data.message,
                            icon: "success"
                        });

                        // Append new domain row dynamically to the table
                        $('.showpopulardomainprice').append(`
<tr id="${data.data.id}">
<th scope="row">${$('.showpopulardomainprice tr').length + 1}</th>
<td>
    <input type="text" class="form-control transferdomainextension" value="${data.data.domain_extension}" data-id="${data.data.id}">
</td>
<td>
    <input type="hidden" name="slug" class="form-control slug" value="${data.data.slug}">
    <input type="text" class="form-control transferdomainprice" value="${data.data.domain_transfer_price}" data-id="${data.data.id}">
</td>
<td>
    <button class="btn btn-primary update-popular-transfer-domain-cost" data-id="${data.data.id}">Update</button>
    <button class="btn btn-danger delete-popular-transfer-domain-cost" data-id="${data.data.id}" data-slug="${data.data.slug}">Delete</button>
</td>
</tr>
`);

                        // Clear the input fields after successful submission
                        $('#transferdomainextension').val('');
                        $('#transferdomainprice').val('');
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            });
        });
        // delete code
        $(document).on('click', '.delete-popular-transfer-domain-cost', function(event) {
            event.preventDefault();
            var id = $(this).data('id'); // Get the ID of the domain to delete
            var slug = $(this).data('slug'); // Get the slug
            var row = $(this).closest('tr'); // Get the closest table row

            // Confirm the deletion
            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Proceed with the AJAX request to delete
                    $.ajax({
                        type: "GET",
                        url: "{{ url('admin/domain-names/delete-feature') }}/" +
                            id + '/' + slug, // Ensure this URL matches your route
                        success: function(data) {
                            if (data.success) {
                                Swal.fire({
                                    title: "",
                                    text: data.message,
                                    icon: "success"
                                });
                                // Remove the row from the table
                                row.remove();
                            } else {
                                Swal.fire({
                                    title: "Error",
                                    text: data.message,
                                    icon: "error"
                                });
                            }
                        },
                        error: function(err) {
                            console.log(err);
                            Swal.fire({
                                title: "Error",
                                text: "An error occurred while trying to delete.",
                                icon: "error"
                            });
                        }
                    });
                }
            });
        });


        // update code
        $(document).on('click', '.update-popular-transfer-domain-cost', function(event) {
            event.preventDefault();

            var updateId = $(this).data('id'); // Get the domain ID
            var slug = $(this).closest('tr').find('.slug').val(); // Get the slug
            var domainExtension = $(this).closest('tr').find('.transferdomainextension')
                .val();
            var transferPrice = $(this).closest('tr').find('.transferdomainprice').val();

            // Make AJAX request to update the domain cost
            $.ajax({
                type: "POST",
                url: "{{ url('admin/domain-names/add-popular-transfer-domain-card') }}", // Ensure this URL matches your route
                data: {
                    "_token": "{{ csrf_token() }}",
                    cid: updateId,
                    slug: slug, // Include slug in the data
                    domainextension: domainExtension, // Include domain extension in the data
                    transferprice: transferPrice,
                },
                success: function(data) {
                    if (data.success) {
                        Swal.fire({
                            title: "Updated",
                            text: data.message,
                            icon: "success"
                        });

                        // Optionally update the displayed values (not needed as inputs show updated values)
                    } else {
                        Swal.fire({
                            title: "Error",
                            text: data.message,
                            icon: "error"
                        });
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            });
        });
    });

    // Transfer Price More Domain Price
    $(document).ready(function() {

        //update Popular Domain price data ajax
        $(document).on('submit', '#moretransferdomainform', function(e) {
            e.preventDefault();

            var formData = new FormData(this);

            $.ajax({
                type: "POST",
                url: "{{ url('admin/domain-names/update-more-transfer-domain-heading') }}",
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

                        // Update card content
                        var updatedCard = $('#populardomaindata').closest(
                            '.showmoredomaindata');
                        updatedCard.empty().append(`
<input type="hidden" name="slug" class="title" value="${data.data.slug}">
<label for="title" class="text-dark">Default Title</label>
<input type="text" name="title" class="form-control title" value="${data.data.more_domain_title}" id="title">
<label for="orange_title" class="text-dark">Orange Title</label>
<input type="text" name="orange_title" class="form-control orange_title" value="${data.data.more_domain_orange_title}" id="orange_title">
<label for="desc" class="text-dark"><b>Sub Title</b></label>
<textarea name="desc" class="form-control desc" id="desc">${data.data.more_domain_desc}</textarea>
<button type="submit" class="btn btn-primary mt-3">Update</button>
`);
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            });
        });



        $(document).on('click', '.addmoretransferdomainbtn', function(event) {
            event.preventDefault(); // Prevent default form submission

            $.ajax({
                type: "POST",
                url: "{{ url('admin/domain-names/add-more-transfer-domain-card') }}",
                data: {
                    "_token": "{{ csrf_token() }}",
                    cid: $('.cid').val(),
                    domainextension: $('#moretransferdomainextension').val(),
                    transferprice: $('#moretransferdomainrenewprice').val(),
                    slug: $('.slug').val(),
                },
                success: function(data) {
                    if (data.success) {
                        Swal.fire({
                            title: "Success",
                            text: data.message,
                            icon: "success"
                        });

                        // Append new domain row dynamically to the table
                        $('.showmorerenewdomaindata').append(`
    <tr id="${data.data.id}">
        <th scope="row">${$('.showmorerenewdomaindata tr').length + 1}</th>
        <td>
            <input type="text" class="form-control transferdomainextension" value="${data.data.domain_extension}" data-id="${data.data.id}">
        </td>
        <td>
            <input type="hidden" name="slug" class="form-control slug" value="${data.data.slug}">
            <input type="text" class="form-control transferdomainprice" value="${data.data.domain_transfer_price}" data-id="${data.data.id}">
        </td>
        <td>
            <button class="btn btn-primary update-more-transfer-domain-cost" data-id="${data.data.id}">Update</button>
            <button class="btn btn-danger delete-more-transfer-domain-cost" data-id="${data.data.id}" data-slug="${data.data.slug}">Delete</button>
        </td>
    </tr>
`);

                        // Clear the input fields after successful submission
                        $('#moretransferdomainextension').val('');
                        $('#moretransferdomainrenewprice').val('');
                    }
                },
                error: function(err) {
                    console.log(err);
                    Swal.fire({
                        title: "Error",
                        text: "There was an error adding the domain.",
                        icon: "error"
                    });
                }
            });
        });

        // delete code
        $(document).on('click', '.delete-more-transfer-domain-cost', function(event) {
            event.preventDefault();
            var id = $(this).data('id'); // Get the ID of the domain to delete
            var slug = $(this).data('slug'); // Get the slug
            var row = $(this).closest('tr'); // Get the closest table row

            // Confirm the deletion
            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Proceed with the AJAX request to delete
                    $.ajax({
                        type: "GET",
                        url: "{{ url('admin/domain-names/delete-feature') }}/" +
                            id + '/' + slug, // Ensure this URL matches your route
                        success: function(data) {
                            if (data.success) {
                                Swal.fire({
                                    title: "",
                                    text: data.message,
                                    icon: "success"
                                });
                                // Remove the row from the table
                                row.remove();
                            } else {
                                Swal.fire({
                                    title: "Error",
                                    text: data.message,
                                    icon: "error"
                                });
                            }
                        },
                        error: function(err) {
                            console.log(err);
                            Swal.fire({
                                title: "Error",
                                text: "An error occurred while trying to delete.",
                                icon: "error"
                            });
                        }
                    });
                }
            });
        });


        // update code
        $(document).on('click', '.update-more-transfer-domain-cost', function(event) {
            event.preventDefault();

            var updateId = $(this).data('id'); // Get the domain ID
            var slug = $(this).closest('tr').find('.slug').val(); // Get the slug
            var domainExtension = $(this).closest('tr').find('.transferdomainextension')
                .val(); // Get domain extension
            var transferPrice = $(this).closest('tr').find('.transferdomainprice')
                .val(); // Get new price


            // Make AJAX request to update the domain cost
            $.ajax({
                type: "POST",
                url: "{{ url('admin/domain-names/add-more-transfer-domain-card') }}", // Ensure this URL matches your route
                data: {
                    "_token": "{{ csrf_token() }}",
                    cid: updateId,
                    slug: slug, // Include slug in the data
                    domainextension: domainExtension,
                    transferprice: transferPrice,
                },
                success: function(data) {
                    if (data.success) {
                        Swal.fire({
                            title: "Updated",
                            text: data.message,
                            icon: "success"
                        });

                        // Optionally update the displayed values (not needed as inputs show updated values)
                    } else {
                        Swal.fire({
                            title: "Error",
                            text: data.message,
                            icon: "error"
                        });
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            });
        });
    });
</script>
