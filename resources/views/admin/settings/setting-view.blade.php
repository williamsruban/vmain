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

    #sortable {
        cursor: move;
    }

    .ck-editor {
        cursor: auto;
    }
</style>

<x-admin-header title="SETTING PAGE EDIT" />
@include('admin.include.navbar')
@include('admin.include.sidebar')

<div class="main-content">
    <section class="section">
        <div class="accordion" id="accordionExample">
            <h1>SETTING PAGE | EDIT</h1>
            <div>
                <div>
                    {{-- settings --}}
                    <div class="card shadow">
                        <div class="card-header" id="headingSeo">
                            <h3 class="mb-0"> ADD SETTING </h3>
                        </div>
                        <div id="collapseSeo" aria-labelledby="headingSeo" data-parent="#accordionExample">
                            <div class="card-body">
                                <form method="post" data-id="cid">
                                    <input type="hidden" id="cid" class="cid" value="0" name="cid">
                                    @csrf
                                    <div class="card p-2">
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <label for="" class="text-dark"> Analytics </label>
                                                <textarea name="analytics" id="analytics" class="form-control desc analytics">{{$analytics}}</textarea>
                                            </div>
                                            <div class="col-lg-6">
                                                <label for="" class="text-dark"> Clarity </label>
                                                <textarea name="clarity" id="clarity" class="form-control desc clarity">{{$clarity}}</textarea>
                                            </div>
                                            <div class="col-lg-6 mt-3">
                                                <label for="" class="text-dark"> Facebook Pixel </label>
                                                <textarea name="facebookpixel" id="facebookpixel" class="form-control desc facebookpixel">{{$facebookpixel}}</textarea>
                                            </div>
                                            <div class="col-lg-2">
                                                <button id="addbtn" class="btn btn-primary mt-3 addbtn">ADD</button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.js"></script>
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>
<script>
    $(document).on('click', '.addbtn', function(event) {
        event.preventDefault();
        var settings = {};
        $('textarea.desc').each(function() {
            var key = $(this).attr('name'); // Get the name attribute of the textarea
            var value = $(this).val(); // Get the value of the textarea
            settings[key] = value; // Assign the value to the respective key in the settings object
        });
        console.log(settings);
        $.ajax({
            type: "POST",
            url: "{{ url('admin/setting/addSetting') }}",
            data: {
                "_token": "{{ csrf_token() }}",
                settings: settings
            },
            success: function(data) {
                if(data.success){
                    Swal.fire({
                    title: "",
                    text: data.message,
                    icon: "success"
                    });;
                }
            },
            error: function(err) {
                console.log(err);
            }
        })
    });
</script>

@include('admin.include.footer')
