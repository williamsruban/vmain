<script>
    //plan ajax
    $(document).ready(function() {
        // $(document).on('click', '.addplan', function(event) {
        //     event.preventDefault();

        //     let formData = new FormData();
        //     // console.log($('#plantitle').val());
        //     formData.append("_token", "{{ csrf_token() }}");
        //     formData.append("cid", $('#cid').val());
        //     formData.append("title", $('#plantitle').val());
        //     formData.append("link", $('#link').val());
        //     formData.append("pic", $('#pic')[0].files[0]); // Append file correctly
        //     formData.append("slug", $('.slug').val());

        //     $.ajax({
        //         type: "POST",
        //         url: "{{ url('admin/mainmenu/add-plan-card') }}",
        //         data: formData,
        //         contentType: false,
        //         processData: false,
        //         success: function(data) {
        //             if (data.success) {
        //                 Swal.fire({
        //                     title: "",
        //                     text: data.message,
        //                     icon: "success",
        //                     confirmButtonText: 'OK',
        //                 }).then((result) => {
        //                     if (result.isConfirmed) {
        //                         location.reload();
        //                         $('#title').val('');
        //                         $('#link').val('');
        //                         $('#pic').val('');
        //                     }
        //                 });
        //             }
        //         },
        //         error: function(err) {
        //             console.log(err);
        //         }
        //     });
        // });
        $(document).on('click', '.addplan', function(event) {
            event.preventDefault();

            let formData = new FormData();
            formData.append("_token", "{{ csrf_token() }}");
            formData.append("cid", $('#cid').val());
            formData.append("title", $('#plantitle').val());
            formData.append("link", $('#link').val());
            formData.append("pic", $('#pic')[0].files[0]); // Append file correctly
            formData.append("slug", $('.slug').val());

            $.ajax({
                type: "POST",
                url: "{{ url('admin/mainmenu/add-plan-card') }}",
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                    // Check the response structure
                    console.log("Response:",
                        response); // Log the full response to inspect its structure
                    if (response.success) {
                        Swal.fire({
                            title: "",
                            text: response.message,
                            icon: "success",
                            confirmButtonText: 'OK',
                        }).then((result) => {
                            if (result.isConfirmed) {
                                // Clear the form fields after successful submission
                                $('#plantitle').val('');
                                $('#link').val('');
                                $('#pic').val('');

                                // Extract data from the response
                                let newPlan = response
                                    .data; // Access the data object

                                // Create the new plan card HTML using the returned data
                                let newPlanCard = `
                            <div class="col-lg-4">
                                <div class="card shadow">
                                    <div class="card-header">
                                        <button data-id="${newPlan.id}" class="btn btn-danger delete_product_btn">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                        <a href="#${newPlan.id}">
                                            <button class="btn btn-primary">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                        </a>
                                        <div id="${newPlan.id}" class="popup-container">
                                            <div class="popup-content">
                                                <a href="#" class="close">&times;</a>
                                                <form method="post" enctype="multipart/form-data" class="product_update_form" id="post-form" data-id="cid">
                                                    <input type="hidden" class="slug" value="${newPlan.slug}" name="slug">
                                                    <input type="hidden" class="cid" value="${newPlan.id}" name="cid">
                                                    <input type="hidden" class="old_pic" value="${newPlan.pic}" name="old_pic">
                                                    @csrf
                                                    <div class="card p-2">
                                                        <h3>UPDATE PLAN CARDS</h3>
                                                        <div class="row">
                                                            <div class="col-lg-6">
                                                                <label for="" class="text-dark">Plan Title</label>
                                                                <input type="text" name="title" class="form-control title" value="${newPlan.title}" required>
                                                            </div>
                                                            <div class="col-lg-6">
                                                                <label for="" class="text-dark">Button Link</label>
                                                                <input type="text" name="link" class="form-control link" value="${newPlan.link}">
                                                            </div>
                                                            <div class="col-lg-8">
                                                                <label for="" class="text-dark">Image</label>
                                                                <input type="file" name="pic" class="form-control pic" id="pic">
                                                                <img src="{{ asset('web/images/' . '${newPlan.pic}') }}" class="pic" alt="Product-pic" width="100" height="100">
                                                            </div>
                                                            <div class="col-lg-2">
                                                                <button class="btn btn-primary mt-3 updateplanbtn" data-id="${newPlan.id}">Update</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <img src="{{ asset('web/images/' . '${newPlan.pic}') }}"class="product_img" alt="Product-pic" width="150" height="150">
                                        <h3>${newPlan.title}</h3>
                                        <p>${newPlan.link}</p>
                                    </div>
                                </div>
                            </div>
                        `;

                                // Append the new plan card to the existing plans
                                $('#addplandata').append(newPlanCard);
                            }
                        });
                    } else {
                        console.error("Addition failed:", response
                            .message); // Handle failed addition
                    }
                },
                error: function(err) {
                    console.log("AJAX error:", err); // Log the error
                }
            });
        });

        //delete ajax
        $(document).on('click', '.deleteplanbtn', function(event) {
            event.preventDefault();
            var id = $(this).data('id');
            var slug = $(this).data('slug');
            var card = $(this).closest('.col-lg-3');
            $.ajax({
                type: "GET",
                url: "{{ url('admin/mainmenu/delete-plan') }}/" + id + '/' + slug,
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
        // $(document).on('click', '.updateplanbtn', function(event) {
        //     event.preventDefault();

        //     // Get the closest popup content
        //     var popupContent = $(this).closest('.popup-content');
        //     var updateId = popupContent.find('.cid').val();
        //     var title = popupContent.find('.title').val();
        //     var link = popupContent.find('.link').val();
        //     var pic = popupContent.find('.pic')[0].files[0]; // Get the file object
        //     var slug = popupContent.find('.slug').val();

        //     // Create a FormData object to handle the form submission with a file
        //     var formData = new FormData();
        //     formData.append("_token", "{{ csrf_token() }}");
        //     formData.append("cid", updateId);
        //     formData.append("title", title);
        //     formData.append("link", link);
        //     formData.append("pic", pic); // Append the file
        //     formData.append("slug", slug);

        //     $.ajax({
        //         type: "POST",
        //         url: "{{ url('admin/mainmenu/add-plan-card') }}",
        //         data: formData, // Send FormData
        //         processData: false, // Prevent jQuery from processing the data
        //         contentType: false, // Prevent jQuery from setting contentType
        //         success: function(data) {
        //             if (data.success) {
        //                 Swal.fire({
        //                     title: "",
        //                     text: data.message,
        //                     icon: "success",
        //                     confirmButtonText: 'OK',
        //                 }).then((result) => {
        //                     if (result.isConfirmed) {
        //                         location.reload();

        //                         // Update card content
        //                         var updatedCard = $('#addplandata').find(
        //                             '[data-id="' + updateId + '"]'
        //                         ).closest('.col-lg-3');

        //                         updatedCard.find('.card-body h3').text(title);
        //                         updatedCard.find('.card-body p').text(link);
        //                         popupContent.closest('.popup-container').hide();
        //                     }
        //                 });
        //             }
        //         },
        //         error: function(err) {
        //             console.log(err);
        //             Swal.fire({
        //                 title: "",
        //                 text: "ERROR in Upload",
        //                 icon: "error"
        //             });
        //         }
        //     });
        // });

        $(document).on('click', '.updateplanbtn', function(event) {
            event.preventDefault();

            // Get the closest popup content
            var popupContent = $(this).closest('.popup-content');
            var updateId = popupContent.find('.cid').val();
            var title = popupContent.find('.title').val();
            var link = popupContent.find('.link').val();
            var pic = popupContent.find('.pic')[0].files[0]; // Get the file object
            var slug = popupContent.find('.slug').val();

            // Create a FormData object to handle the form submission with a file
            var formData = new FormData();
            formData.append("_token", "{{ csrf_token() }}");
            formData.append("cid", updateId);
            formData.append("title", title);
            formData.append("link", link);
            formData.append("pic", pic); // Append the file
            formData.append("slug", slug);

            $.ajax({
                type: "POST",
                url: "{{ url('admin/mainmenu/add-plan-card') }}", // Update the URL for the update action
                data: formData, // Send FormData
                processData: false, // Prevent jQuery from processing the data
                contentType: false, // Prevent jQuery from setting contentType
                success: function(data) {
                    if (data.success) {
                        Swal.fire({
                            title: "",
                            text: data.message,
                            icon: "success",
                            confirmButtonText: 'OK',
                        }).then((result) => {
                            if (result.isConfirmed) {
                                // Update card content
                                var updatedCard = $('#addplandata').find(
                                    '[data-id="' + updateId + '"]'
                                ).closest(
                                    '.col-lg-4'
                                ); // Ensure this matches your structure

                                // Update the card title, link, and image
                                updatedCard.find('.card-body h3').text(title);
                                updatedCard.find('.card-body p').text(link);

                                // Update the image source if a new picture was uploaded
                                if (pic) {
                                    // Create a new FileReader to read the image file
                                    var reader = new FileReader();
                                    reader.onload = function(e) {
                                        updatedCard.find('.product_img').attr(
                                            'src', e.target.result
                                        ); // Update image src
                                    };
                                    reader.readAsDataURL(
                                        pic); // Read the file as a Data URL
                                }

                                popupContent.closest('.popup-container')
                                    .hide(); // Hide the popup
                            }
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

    //Add Benefits ajax
    $(document).ready(function() {
        // $(document).on('click', '.addbenefits', function(event) {
        //     event.preventDefault();
        //     $.ajax({
        //         type: "POST",
        //         url: "{{ url('admin/mainmenu/add-benefits-card') }}",
        //         data: {
        //             "_token": "{{ csrf_token() }}",
        //             cid: 0,
        //             title: $('#benefittitle').val(),
        //             desc: $('#subtitle').val(),
        //             slug: $('.slug').val(),
        //         },
        //         success: function(data) {
        //             if (data.success) {
        //                 Swal.fire({
        //                     title: "",
        //                     text: data.message,
        //                     icon: "success",
        //                     confirmButtonText: 'OK',
        //                 }).then((result) => {
        //                     if (result.isConfirmed) {
        //                         location.reload();
        //                         $('#title').val('');
        //                         $('#link').val('');
        //                         $('#pic').val('')
        //                     }
        //                 });
        //             }
        //         },
        //         error: function(err) {
        //             console.log(err);
        //         }
        //     })
        // })
        $(document).on('click', '.addbenefits', function(event) {
            event.preventDefault();

            $.ajax({
                type: "POST",
                url: "{{ url('admin/mainmenu/add-benefits-card') }}",
                data: {
                    "_token": "{{ csrf_token() }}",
                    cid: 0,
                    title: $('#benefittitle').val(),
                    desc: $('#subtitle').val(),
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
                                // Create the new card HTML
                                let newCard = `
                            <div class="col-lg-4" data-id="${data.data.id}">
                                <div class="card shadow">
                                    <div class="card-header">
                                        <button data-id="${data.data.id}" id="delete_benefits_btn" class="btn btn-danger delete_benefits_btn">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                        <a href="#${data.data.id}">
                                            <button class="btn btn-primary"><i class="fas fa-edit"></i></button>
                                        </a>
                                        <div id="${data.data.id}" class="popup-container">
                                            <div class="popup-content">
                                                <a href="#" class="close">&times;</a>
                                                <form method="post" enctype="multipart/form-data" class="product_update_form" id="post-form" data-id="cid">
                                                    <input type="hidden" class="slug" value="${data.data.slug}" name="slug">
                                                    <input type="hidden" class="cid" value="${data.data.id}" name="cid">
                                                    @csrf
                                                    <div class="card p-2">
                                                        <h3>UPDATE BENEFITS CARDS</h3>
                                                        <div class="row">
                                                            <div class="col-lg-6">
                                                                <label for="" class="text-dark">Benefits Title</label>
                                                                <input type="text" name="title" class="form-control title" value="${data.data.title}" required>
                                                            </div>
                                                            <div class="col-lg-6">
                                                                <label for="" class="text-dark">Sub Title</label>
                                                                <textarea name="subtitle" class="form-control subtitle" placeholder="sub title ....">${data.data.desc}</textarea>
                                                            </div>
                                                            <div class="col-lg-2">
                                                                <button class="btn btn-primary mt-3 updatebenefits" data-id="${data.data.id}">Update</button>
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

                                // Append the new card to the benefits list
                                $('#addbenefits').append(
                                    newCard
                                ); // Use the correct ID for the container where cards are displayed

                                // Clear input fields
                                $('#benefittitle').val('');
                                $('#subtitle').val('');
                            }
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

        //delete ajax
        $(document).on('click', '.delete_benefits_btn', function(event) {
            event.preventDefault();
            var id = $(this).data('id');
            var slug = $(this).data('slug');
            var card = $(this).closest('.col-lg-4');
            $.ajax({
                type: "GET",
                url: "{{ url('admin/mainmenu/delete-benefits-plan') }}/" + id + '/' + slug,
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
        //update benefits ajax
        // $(document).on('click', '.updatebenefits', function(event) {
        //     event.preventDefault();
        //     var popupContent = $(this).closest('.popup-content');
        //     var updateId = popupContent.find('.cid').val();
        //     var title = popupContent.find('.title').val();
        //     var subtitle = popupContent.find('.subtitle').val();
        //     var slug = popupContent.find('.slug').val();

        //     $.ajax({
        //         type: "POST",
        //         url: "{{ url('admin/mainmenu/add-benefits-card') }}",
        //         data: {
        //             "_token": "{{ csrf_token() }}",
        //             cid: updateId,
        //             title: title,
        //             desc: subtitle,
        //             slug: slug,
        //         },
        //         success: function(data) {
        //             if (data.success) {
        //                 Swal.fire({
        //                     title: "",
        //                     text: data.message,
        //                     icon: "success",
        //                     confirmButtonText: 'OK',
        //                 }).then((result) => {
        //                     if (result.isConfirmed) {
        //                         location.reload();
        //                         // Update card content
        //                         var updatedCard = $('#addbenefits')
        //                             .find('[data-id="' +
        //                                 updateId +
        //                                 '"]')
        //                             .closest('.col-lg-3');
        //                         updatedCard.find('.card-body h3').text(
        //                             title);
        //                         updatedCard.find('.card-body p').text(
        //                             link);
        //                         popupContent.closest('.popup-container')
        //                             .hide();
        //                     }
        //                 });
        //             }
        //         },
        //         error: function(err) {
        //             console.log(err);
        //             Swal.fire({
        //                 title: "",
        //                 text: "ERROR in Upload",
        //                 icon: "error"
        //             });
        //         }
        //     })
        // });
        // $(document).on('click', '.updatebenefits', function(event) {
        //     event.preventDefault(); // Prevent the default button behavior
        //     var popupContent = $(this).closest('.popup-content'); // Get the closest popup
        //     var updateId = popupContent.find('.cid').val(); // Get the id from hidden input
        //     var title = popupContent.find('.title').val(); // Get the title input value
        //     var subtitle = popupContent.find('.subtitle').val(); // Get the subtitle input value
        //     var slug = popupContent.find('.slug').val(); // Get the slug input value

        //     // AJAX call to update benefits
        //     $.ajax({
        //         type: "POST",
        //         url: "{{ url('admin/mainmenu/add-benefits-card') }}", // Your update URL
        //         data: {
        //             "_token": "{{ csrf_token() }}", // CSRF token
        //             cid: updateId,
        //             title: title,
        //             desc: subtitle,
        //             slug: slug,
        //         },
        //         success: function(data) { // Log the response from the server
        //             if (data.success) {
        //                 Swal.fire({
        //                     title: "",
        //                     text: data.message,
        //                     icon: "success",
        //                     confirmButtonText: 'OK',
        //                 }).then((result) => {
        //                     if (result.isConfirmed) {
        //                         // Create the updated card HTML
        //                         let updatedCard = `
        //                     <div class="col-lg-4">
        //                         <div class="card shadow">
        //                             <div class="card-header">
        //                                 <button data-id="${updateId}" class="btn btn-danger delete_benefits_btn">
        //                                     <i class="fa fa-trash"></i>
        //                                 </button>
        //                                 <a href="#${updateId}">
        //                                     <button class="btn btn-primary">
        //                                         <i class="fas fa-edit"></i>
        //                                     </button>
        //                                 </a>
        //                                 <div id="${updateId}" class="popup-container">
        //                                     <div class="popup-content">
        //                                         <a href="#" class="close">&times;</a>
        //                                         <form method="post" enctype="multipart/form-data" class="product_update_form" id="post-form" data-id="cid">
        //                                             <input type="hidden" class="slug" value="${slug}" name="slug">
        //                                             <input type="hidden" class="cid" value="${updateId}" name="cid">
        //                                             @csrf
        //                                             <div class="card p-2">
        //                                                 <h3>UPDATE BENEFITS CARDS</h3>
        //                                                 <div class="row">
        //                                                     <div class="col-lg-6">
        //                                                         <label for="" class="text-dark">Benefits Title</label>
        //                                                         <input type="text" name="title" class="form-control title" value="${title}" required>
        //                                                     </div>
        //                                                     <div class="col-lg-6">
        //                                                         <label for="" class="text-dark">Sub Title</label>
        //                                                         <textarea name="subtitle" class="form-control subtitle" placeholder="Sub title ....">${subtitle}</textarea>
        //                                                     </div>
        //                                                     <div class="col-lg-2">
        //                                                         <button class="btn btn-primary mt-3 updatebenefits" data-id="${updateId}">Update</button>
        //                                                     </div>
        //                                                 </div>
        //                                             </div>
        //                                         </form>
        //                                     </div>
        //                                 </div>
        //                             </div>
        //                             <div class="card-body">
        //                                 <h3>${title}</h3>
        //                                 <p>${subtitle}</p>
        //                             </div>
        //                         </div>
        //                     </div>
        //                 `;

        //                         // Replace the existing card with the updated one
        //                         var existingCard = $('#addbenefits').find(
        //                             '[data-id="' + updateId + '"]').closest(
        //                             '.col-lg-4');
        //                         existingCard.replaceWith(
        //                             updatedCard
        //                         ); // Replace the old card with the updated one
        //                         // Hide the popup
        //                         popupContent.closest('.popup-container').hide();
        //                     }
        //                 });
        //             } else {
        //                 console.error("Update failed:", data);
        //             }
        //         },
        //         error: function(err) {
        //             console.log("AJAX error:", err); // Log the error
        //             Swal.fire({
        //                 title: "",
        //                 text: "ERROR in Upload",
        //                 icon: "error"
        //             });
        //         }
        //     });
        // });
        $(document).on('click', '.updatebenefits', function(event) {
            event.preventDefault(); // Prevent the default button behavior

            var popupContent = $(this).closest('.popup-content'); // Get the closest popup
            var updateId = popupContent.find('.cid').val(); // Get the id from hidden input
            var title = popupContent.find('.title').val(); // Get the title input value
            var subtitle = popupContent.find('.subtitle').val(); // Get the subtitle input value
            var slug = popupContent.find('.slug').val(); // Get the slug input value

            console.log("Updating ID:", updateId); // Debugging
            console.log("Title:", title);
            console.log("Subtitle:", subtitle);
            console.log("Slug:", slug);

            // AJAX call to update benefits
            $.ajax({
                type: "POST",
                url: "{{ url('admin/mainmenu/add-benefits-card') }}", // Your update URL
                data: {
                    "_token": "{{ csrf_token() }}", // CSRF token
                    cid: updateId,
                    title: title,
                    desc: subtitle,
                    slug: slug,
                },
                success: function(data) {
                    console.log("Response data:", data); // Debug the server response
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
                                                        <h3>UPDATE BENEFITS CARDS</h3>
                                                        <div class="row">
                                                            <div class="col-lg-6">
                                                                <label for="" class="text-dark">Benefits Title</label>
                                                                <input type="text" name="title" class="form-control title" value="${title}" required>
                                                            </div>
                                                            <div class="col-lg-6">
                                                                <label for="" class="text-dark">Sub Title</label>
                                                                <textarea name="subtitle" class="form-control subtitle" placeholder="Sub title ....">${subtitle}</textarea>
                                                            </div>
                                                            <div class="col-lg-2">
                                                                <button class="btn btn-primary mt-3 updatebenefits" data-id="${updateId}">Update</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <h3>${title}</h3>
                                        <p>${subtitle}</p>
                                    </div>
                                </div>
                            </div>
                        `;

                                // Try a direct selector to find the card by data-id
                                var existingCard = $('#addbenefits [data-id="' +
                                    updateId + '"]').closest('.col-lg-4');
                                console.log("Existing card found:",
                                    existingCard); // Log card info

                                if (existingCard.length) {
                                    existingCard.replaceWith(
                                        updatedCard); // Replace the card if found
                                    console.log("Card replaced successfully");
                                } else {
                                    console.log("Card not found with data-id:",
                                        updateId); // Log the issue if not found
                                }

                                // Hide the popup
                                popupContent.closest('.popup-container').hide();
                            }
                        });
                    } else {
                        console.error("Update failed:", data); // Log failure
                    }
                },
                error: function(err) {
                    console.log("AJAX error:", err); // Log the error
                    Swal.fire({
                        title: "",
                        text: "ERROR in Upload",
                        icon: "error"
                    });
                }
            });
        });




    });

    // Domain List
    $(document).ready(function() {
        // $(document).on('click', '.addDomain', function(event) {
        //     event.preventDefault();
        //     $.ajax({
        //         type: "POST",
        //         url: "{{ url('admin/mainmenu/add-domain-list-card') }}",
        //         data: {
        //             "_token": "{{ csrf_token() }}",
        //             cid: 0,
        //             title: $('#title').val(),
        //             desc: $('#price').val(),
        //             slug: $('.slug').val(),
        //         },
        //         success: function(data) {
        //             if (data.success) {
        //                 Swal.fire({
        //                     title: "",
        //                     text: data.message,
        //                     icon: "success",
        //                     confirmButtonText: 'OK',
        //                 }).then((result) => {
        //                     if (result.isConfirmed) {
        //                         location.reload();
        //                         $('#title').val('');
        //                         $('#price').val('');
        //                     }
        //                 });
        //             }
        //         },
        //         error: function(err) {
        //             console.log(err);
        //         }
        //     })
        // })
        $(document).on('click', '.addDomain', function(event) {
            event.preventDefault();
            $.ajax({
                type: "POST",
                url: "{{ url('admin/mainmenu/add-domain-list-card') }}",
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
                                            <button data-id="${data.data.id}" class="btn btn-danger delete_benefits_btn">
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

        //delete ajax
        $(document).on('click', '.delete_domain_list_card', function(event) {
            event.preventDefault();
            var id = $(this).data('id');
            var slug = $(this).data('slug');
            var card = $(this).closest('.col-lg-4');
            $.ajax({
                type: "GET",
                url: "{{ url('admin/mainmenu/delete-benefits-plan') }}/" + id + '/' + slug,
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
        // //update benefits ajax
        // $(document).on('click', '.updatedomainList', function(event) {
        //     event.preventDefault();
        //     var popupContent = $(this).closest('.popup-content');
        //     var updateId = popupContent.find('.cid').val();
        //     var title = popupContent.find('.title').val();
        //     var subtitle = popupContent.find('.price').val();
        //     var slug = popupContent.find('.slug').val();

        //     $.ajax({
        //         type: "POST",
        //         url: "{{ url('admin/mainmenu/add-domain-list-card') }}",
        //         data: {
        //             "_token": "{{ csrf_token() }}",
        //             cid: updateId,
        //             title: title,
        //             desc: subtitle,
        //             slug: slug,
        //         },
        //         success: function(data) {
        //             if (data.success) {
        //                 Swal.fire({
        //                     title: "",
        //                     text: data.message,
        //                     icon: "success",
        //                     confirmButtonText: 'OK',
        //                 }).then((result) => {
        //                     if (result.isConfirmed) {
        //                         location.reload();
        //                         // Update card content
        //                         var updatedCard = $('#domaindata')
        //                             .find('[data-id="' +
        //                                 updateId +
        //                                 '"]')
        //                             .closest('.col-lg-4');
        //                         updatedCard.find('.card-body h3').text(
        //                             title);
        //                         updatedCard.find('.card-body p').text(
        //                             link);
        //                         popupContent.closest('.popup-container')
        //                             .hide();
        //                     }
        //                 });
        //             }
        //         },
        //         error: function(err) {
        //             console.log(err);
        //             Swal.fire({
        //                 title: "",
        //                 text: "ERROR in Upload",
        //                 icon: "error"
        //             });
        //         }
        //     })
        // });

        $(document).on('click', '.updatedomainList', function(event) {
            event.preventDefault();
            var popupContent = $(this).closest('.popup-content');
            var updateId = popupContent.find('.cid').val();
            var title = popupContent.find('.title').val();
            var desc = popupContent.find('.price').val(); // Using 'desc' for the description
            var slug = popupContent.find('.slug').val();

            $.ajax({
                type: "POST",
                url: "{{ url('admin/mainmenu/add-domain-list-card') }}", // Adjust URL for update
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

    //seo ajax
    $(document).ready(function() {
        $(document).on('click', '.addseo', function(event) {
            event.preventDefault();
            $.ajax({
                type: "POST",
                url: "{{ url('admin/mainmenu/add-seo-card') }}",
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
                                                <input type="hidden" name="slug" class='slug' value="${data.data.slug}">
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
                url: "{{ url('admin/mainmenu/delete-feature') }}/" + id + '/' + slug,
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
                url: "{{ url('admin/mainmenu/add-seo-card') }}",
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
                url: "{{ url('admin/mainmenu/add-slider') }}",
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
                url: "{{ url('admin/mainmenu/delete-slider') }}/" + id + '/' + slug,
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
            var formData = new FormData(popupContent.find('#updateSliderForm')[0]);
            var csrfToken = "{{ csrf_token() }}";

            $.ajax({
                type: "POST",
                url: "{{ url('admin/mainmenu/add-slider') }}",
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
                url: "{{ url('admin/mainmenu/add-slider-list') }}",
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
                url: "{{ url('admin/mainmenu/delete-slider-list') }}/" + id,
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
                url: "{{ url('admin/mainmenu/add-slider-list') }}",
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
                        var updatedCard = $('.showsliderlist-' + title_id).find(
                            '[data-id="' + updateId + '"]').closest('.listdata');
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
    //web hosting
    $(document).ready(function() {
        //product title update
        $(document).on('click', '.product_title_btn', function(event) {
            event.preventDefault();
            var title = $('.product_title').val();
            var desc = $('.product_desc').val();
            var slug = $('.slug').val();

            $.ajax({
                type: "POST",
                url: "{{ url('admin/mainmenu/add-webhpsting-card') }}",
                data: {
                    "_token": "{{ csrf_token() }}",
                    title: title,
                    desc: desc,
                    slug: slug,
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
                        $('.product_title').val(title);
                        $('product_desc').val(desc);
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            })
        });
    })
    //perfact start
    $(document).ready(function() {
        $('.genral_faq_title').click(function(e) {
            e.preventDefault();
            var formData = new FormData($('#genral_faq_form')[0]);
            $.ajax({
                type: 'POST',
                url: "{{ url('admin/mainmenu/add-start-card') }}",
                data: formData,
                contentType: false,
                processData: false,
                success: function(data) {
                    console.log(data);
                    if (data.success) {
                        var imageUrl = '{{ asset('web/images/start/') }}' + '/' + data.data
                            .pic;
                        Swal.fire({
                            title: "",
                            text: data.message,
                            icon: "success"
                        });
                        $('img').attr('src', imageUrl);
                    }
                },
                error: function(error) {
                    console.log(error);
                }
            });
        });
    });

    //Explore more
    $(document).ready(function() {
        //product title update
        $(document).on('click', '.explore_title_btn', function(event) {
            event.preventDefault();
            var title = $('.explore_title').val();
            var desc = $('.explore_desc').val();
            var slug = $('.slug').val();
            $.ajax({
                type: "POST",
                url: "{{ url('admin/mainmenu/add-explore-card') }}",
                data: {
                    "_token": "{{ csrf_token() }}",
                    title: title,
                    desc: desc,
                    slug: slug,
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
                        $('.explore_title').val(title);
                        $('explore_desc').val(desc);
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            })
        });
    })
    //about
    $(document).ready(function() {
        // $(document).on('click', '.addAbout', function(event) {
        //     event.preventDefault();
        //     var form = $(this).closest('form');
        //     var formData = new FormData(form[0]);
        //     $.ajax({
        //         type: "POST",
        //         url: "{{ url('admin/mainmenu/add-about-card') }}",
        //         data: formData,
        //         processData: false,
        //         contentType: false,
        //         success: function(data) {

        //             if (data.success) {
        //                 Swal.fire({
        //                     title: "",
        //                     text: data.message,
        //                     icon: "success"
        //                 });
        //                 var imageUrl = '{{ asset('web/images/start/') }}' + '/' + data.data.pic;
        //                 $('#showabout').append(`
        //                 <div class="col-lg-3">
        //                     <div class="card shadow">
        //                         <div class="card-header">
        //                             <button data-id="${data.data.id}"  data-slug="${data.data.slug}" id="deleteaboutbtn" class="btn btn-danger deleteaboutbtn"><i
        //                                     class="fa fa-trash"></i></button>
        //                             <a href="#${data.data.id}">
        //                                 <button data-id="${data.data.id}" class="btn btn-primary updbtn" id=""><i
        //                                         class="fas fa-edit"></i></button>
        //                                     </a>
        //                             {{-- POPUP --}}
        //                             <div id="${data.data.id}" class="popup-container">
        //                                 <div class="popup-content">
        //                                     <a href="#" class="close">&times;</a>
        //                                     <form id="post-form" data-id="cid" method="post" enctype="multipart/form-data">
        //                                         <input type="hidden" id="cid" class="cid"
        //                                             value="${data.data.id}" name="cid">
        //                                             <input type="hidden" class="slug" name="slug" value="${data.data.slug ?? ''}">
        //                                         @csrf
        //                                         <div class="card p-2">
        //                                             <h3>UPDATE about CARD</h3>
        //                                             <div class="row">
        //                                                 <div class="col-lg-6">
        //                                                     <label for="" class="text-dark">Title </label>
        //                                                     <input type="text" name="title" id="updatetitle" class="form-control updatetitle" value="${data.data.title ?? ''}">
        //                                                 </div>
        //                                                 <div class="col-lg-6"><label for="" class="text-dark"> Desc </label>
        //                                                     <textarea name="desc" id="updatedesc" class="form-control updatedesc">${data.data.desc ?? ''}</textarea>
        //                                                 </div>
        //                                                 <div class="col-lg-6"><label for="" class="text-dark">Keyword </label>
        //                                                     <input type="text" name="keyword" id="updatekayword" class="form-control updatekayword" value="${data.data.keyword ?? ''}">
        //                                                 </div>
        //                                                 <div class="col-lg-2">
        //                                                     <button id="updateaboutbtn" data-id="${data.data.id}"  class="btn btn-primary mt-3 updateaboutbtn">Update</button>
        //                                                 </div>
        //                                             </div>
        //                                         </div>
        //                                     </form>
        //                                 </div>
        //                             </div>
        //                             {{-- End popup --}}

        //                         </div>
        //                         <div class="card-body">
        //                             <img src="${imageUrl}" class="responsive" alt="" width="200">
        //                             <h4>Title : ${data.data.title}</h4>
        //                             <p>Desc : ${data.data.desc}</p>
        //                             <h6>Keyword : ${data.data.link}</h6>
        //                         </div>
        //                     </div>
        //                 </div>
        //                 `);
        //                 $('.title').val('');
        //                 $('.link').val('');
        //                 $('.desc').val('')
        //                 $('.pic').val('')
        //             }
        //         },
        //         error: function(err) {
        //             console.log(err);
        //         }
        //     })
        // })
        $(document).on('click', '.addAbout', function(event) {
            event.preventDefault();
            var form = $(this).closest('form');
            var formData = new FormData(form[0]);
            $.ajax({
                type: "POST",
                url: "{{ url('admin/mainmenu/add-about-card') }}",
                data: formData,
                processData: false,
                contentType: false,
                success: function(data) {

                    if (data.success) {
                        Swal.fire({
                            title: "",
                            text: data.message,
                            icon: "success"
                        });
                        var imageUrl = '{{ asset('web/images/start/') }}' + '/' + data.data
                            .pic;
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
                                                                    class="text-dark">Link
                                                                </label>
                                                                <input type="text"
                                                                    name="link"
                                                                    id="updatelink" class="form-control updatelink"
                                                                    value="${data.data.link }"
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
                                    <img src="${imageUrl}" alt="#" width="100">
                                    <h4 class="abouttitle">${data.data.title ?? '' }</h4>
                                    <p class="aboutdesc">${data.data.desc ?? '' }</p>
                                    <p class="aboutlink">${data.data.link ?? '' }</p>
                                </div>
                            </div>
                        </div>
                        `);
                        $('.title').val('');
                        $('.link').val('');
                        $('.desc').val('')
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            })
        })
        $(document).on('click', '.updateaboutbtn', function(event) {
            event.preventDefault();
            var popupContent = $(this).closest('.popup-container');
            var updateId = popupContent.find('.cid').val();
            // Use correct selector for the form
            var formData = new FormData(popupContent.find('#updateAboutForm')[0]);
            var csrfToken = "{{ csrf_token() }}";

            $.ajax({
                type: "POST",
                url: "{{ url('admin/mainmenu/add-about-card') }}",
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
                        var imageUrl = '{{ asset('web/images/start/') }}' + '/' + data.data
                            .pic;
                        updatedCard.find('.card-body img').attr('src', imageUrl);
                        updatedCard.find('.card-body .abouttitle').text(data.data.title);
                        updatedCard.find('.card-body .aboutheading').text(data.data
                            .heading);
                        updatedCard.find('.card-body .aboutlink').text(data.data.link);
                        updatedCard.find('.card-body .aboutdesc').text(data.data.desc);
                        popupContent.closest('.popup-container').hide();
                        var popupContainer = $('#' + updateId);
                        popupContainer.removeAttr('style');
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            })
        });
        // Update About Heading
        $(document).on('click', '.heading_btn', function(event) {
            event.preventDefault();
            var title = $('.heading').val();
            var slug = $('.slug').val();
            console.log(title);
            $.ajax({
                type: "POST",
                url: "{{ url('admin/mainmenu/update-about-heading') }}",
                data: {
                    "_token": "{{ csrf_token() }}",
                    heading: title,
                    slug: slug,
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
                        $('.heading').val(title);
                    }
                },
                error: function(err) {
                    Swal.fire({
                        title: "",
                        text: "Please Add About Data and then update heading",
                        icon: "error"
                    });
                }
            })
        });
        //delete ajax
        $(document).on('click', '.deleteaboutbtn', function(event) {
            event.preventDefault();
            var id = $(this).data('id');
            var slug = $(this).data('slug');
            var card = $(this).closest('.col-lg-4');
            $.ajax({
                type: "GET",
                url: "{{ url('admin/mainmenu/delete-feature') }}/" + id + '/' + slug,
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

    //WHAT YOU GET ajax
    $(document).ready(function() {
        //update WHAT YOU GET title data ajax
        // $("#updateAnytimetitleForm").submit(function(e) {
        //     e.preventDefault();
        //     var formData = new FormData(this);
        //     $.ajax({
        //         type: "POST",
        //         url: "{{ url('admin/mainmenu/update-anytime-heading') }}",
        //         data: formData,
        //         dataType: "json",
        //         processData: false,
        //         contentType: false,
        //         success: function(data) {
        //             if (data.success) {
        //                 // window.location.hash = '';
        //                 Swal.fire({
        //                     title: "",
        //                     text: data.message,
        //                     icon: "success"
        //                 });

        //                 // Update card content
        //                 var updatedCard = $('.Anytimesdata').closest('.showAnytimedata');
        //                 updatedCard.append(`
        //                 <input type="hidden" name="slug" class="title" value="${data.data.slug}">
        //                     <label for="" class="text-dark">Default Title</label>
        //                     <input type="text" name="title" class="form-control title" value="${data.data.support_title}">
        //                     <label for="" class="text-dark">Orange Title</label>
        //                     <input type="text" name="orange_title" class="form-control orange_title" value="${data.data.support_orange_title}">
        //                     <label for="" class="text-dark"> <b>Sub Title</b> </label>
        //                     <textarea name="desc" class="form-control desc">${data.data.support_desc}</textarea>
        //                     <button class="btn btn-primary mt-3">Update</button>
        //                 `);
        //             }
        //         },
        //         error: function(err) {
        //             console.log(err);
        //         }
        //     })
        // });

        $(document).on('click', '.addAnytime', function(event) {
            event.preventDefault();
            $.ajax({
                type: "POST",
                url: "{{ url('admin/mainmenu/add-anytime-card') }}",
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
                        var cleanedValue = originalValue.replace(/<i class="([^"]+)"><\/i>/,
                            '<i class="' + data.data.icon + '"></i>');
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
        // Update WHAT YOU GET Heading
        $(document).ready(function() {
            $('.anytime_heading_btn').click(function(e) {
                e.preventDefault();
                var formData = new FormData($('#anytime_form')[0]);
                console.log(formData);
                $.ajax({
                    type: 'POST',
                    url: "{{ url('admin/mainmenu/update-anytime-heading') }}",
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(data) {
                        console.log(data);
                        if (data.success) {
                            var imageUrl = '{{ asset('web/images/start/') }}' +
                                '/' + data.data.pic;
                            Swal.fire({
                                title: "",
                                text: data.message,
                                icon: "success"
                            });
                            $('img').attr('src', imageUrl);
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
            // event.preventDefault();
            // var title = $('.anytime_heading').val();
            // var slug = $('.slug').val();
            // console.log(title);
            // $.ajax({
            //     type: "POST",
            //     url: "{{ url('admin/mainmenu/update-anytime-heading') }}",
            //     data: {
            //         "_token": "{{ csrf_token() }}",
            //         heading: title,
            //         slug:slug,
            //     },
            //     success: function(data) {
            //         console.log(data);
            //         if (data.success) {
            //             // window.location.hash = '';
            //             Swal.fire({
            //                 title: "",
            //                 text: data.message,
            //                 icon: "success"
            //             });
            //             $('.anytime_heading').val(title);
            //         }
            //     },
            //     error: function(err) {
            //         Swal.fire({
            //                 title: "",
            //                 text: "Please Add What You Get Data and then update heading",
            //                 icon: "error"
            //             });
            //     }
            // })
        });
        //delete WHAT YOU GET ajax
        $(document).on('click', '.deleteanytimebtn', function(event) {
            event.preventDefault();
            var id = $(this).data('id');
            var slug = $(this).data('slug');
            var card = $(this).closest('.col-lg-4');
            $.ajax({
                type: "GET",
                url: "{{ url('admin/mainmenu/delete-feature') }}/" + id + '/' + slug,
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
                url: "{{ url('admin/mainmenu/add-anytime-card') }}",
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
                        var updatedCard = $('.showAnytime').find('[data-id="' + updateId +
                            '"]').closest('.col-lg-4');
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
    //client insert ajax
    $(document).on('click', '.client_insert_btn', function(event) {
        event.preventDefault();
        var form = $("#client_submit_form")[0];
        var data = new FormData(form);
        $.ajax({
            type: "POST",
            url: "{{ url('admin/mainmenu/add-testimonial-card') }}",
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
                                        <form action="{{ url('admin/mainmenu/add-testimonial-card') }}" class="client_update_form" method="post" enctype="multipart/form-data" id="post-form" data-id="cid">
                                            <input type="hidden" id="cid" class="cid" value="${data.data.id}" name="cid">
                                            <input type="hidden" id="old_pic" class="old_pic" value="${data.data.pic}" name="old_pic">
                                            @csrf
                                            <input type="hidden" name="slug" class="slug"
                                                    value="{{ $slug ?? '' }}">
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
                                                        <img src="{{ asset('web/images/start/') }}/${data.data.pic}" class="client_img" alt="Proudct-pic" width="100" height="100">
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
                                <img src="{{ asset('web/images/start/') }}/${data.data.pic}" class="client_img" alt="Proudct-pic" width="150" height="150">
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
            url: "{{ url('admin/mainmenu/add-testimonial-card') }}",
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
                    var updatedCard = $('#client_append').find('[data-id="' + updateId + '"]')
                        .closest('.col-lg-4');
                    updatedCard.find('.card-body h3').text(data.data.title);
                    updatedCard.find('.card-body p').text(data.data.desc);
                    updatedCard.find('.client_img').attr('src',
                        "{{ asset('web/images/start/') }}/" + data.data.pic);
                    popupContent.closest('.popup-container').hide();
                }
            },
            error: function(err) {
                console.log(err);
            }
        })
    })
    $(document).on('click', '.delete_product_btn', function(event) {
        event.preventDefault();
        var id = $(this).data('id');
        var card = $(this).closest('.col-lg-4');
        $.ajax({
            type: "GET",
            url: "{{ url('admin/mainmenu/delete-image-feature') }}/" + id,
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

    //WHY WE CHOOSE VNET ajax
    $(document).ready(function() {
        $(document).on('click', '.addwhyvnetbtn', function(event) {
            event.preventDefault();
            $.ajax({
                type: "POST",
                url: "{{ url('admin/mainmenu/add-why-vnet-card') }}",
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
                url: "{{ url('admin/mainmenu/delete-why-vnet-feature') }}/" + id,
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
                url: "{{ url('admin/mainmenu/add-why-vnet-card') }}",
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
</script>
