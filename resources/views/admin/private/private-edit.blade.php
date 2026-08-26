<?php

use App\Http\Controllers\StaticController;
use App\Models\PrivateFeature;

$products = StaticController::fetchAllContent(new PrivateFeature(),'PRODUCT');
$features = StaticController::fetchAllContent(new PrivateFeature(),'FEATURE');
$cpanels = StaticController::fetchAllContent(new PrivateFeature(),'CPANEL');
$supports = StaticController::fetchAllContent(new PrivateFeature(),'SUPPORT');
$addons = StaticController::fetchAllContent(new PrivateFeature(),'ADDON');
$promises = StaticController::fetchAllContent(new PrivateFeature(),'PROMISE');
$anytimes = StaticController::fetchAllContent(new PrivateFeature(),'SUPPORT');
$testimonials = StaticController::fetchAllContent(new PrivateFeature(),'TESTIM');
$success = StaticController::fetchAllContent(new PrivateFeature(),'SUCCESS');
$sliders = StaticController::fetchSliders('PRIVATE');


?>
<x-admin-header title="PRIVATE HOSTING EDIT" />
@include('admin.include.navbar')
@include('admin.include.sidebar')
<div class="main-content">
    <section class="section">
        <div class="accordion" id="accordionExample">
            <h1>PRIVATE HOSTING</h1>
            <!-- banner -->
            <div class="card shadow">
                <div class="card-header" id="headingBanner">
                    <h5 class="mb-0">
                        <button class="btn btn-link" type="button" data-toggle="collapse" data-target="#collapseBanner"
                            aria-expanded="false" aria-controls="collapseBanner">
                            SLIDER BANNER SECTION
                        </button>
                    </h5>
                </div>

                <div id="collapseBanner" class="collapse " aria-labelledby="headingBanner"
                    data-parent="#accordionExample">
                    <div class="card-body">
                        <h4>Add Slider</h4>

                        <div class="card-wrap">
                            <form action="{{url('private/add-slider')}}" method="post" enctype="multipart/form-data"
                                id="post-form">
                                @csrf
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <input type="text" name="title" placeholder="Title..." class="form-control">
                                        </div>
                                        <div class="col-lg-6">
                                            <textarea name="subtitle" class="form-control"
                                                placeholder="sub title ...."></textarea>
                                        </div>
                                        <div class="col-lg-6 mt-2">
                                            <input type="text" name="link" placeholder="Button Link URL..."
                                                class="form-control">
                                        </div>
                                        <div class="col-lg-6 mt-2">
                                            <input type="file" name="pic" class="form-control">
                                        </div>
                                        <button type="submit" class="btn btn-primary mt-3 mx-3"
                                            id="submit-btn">SUBMIT</button>
                                    </div>
                                </div>


                            </form>

                        </div>
                    </div>
                    <div class="row">



                        @foreach ($sliders as $item)


                        <div class="col-lg-4 col-md-4 col-sm-12">
                            <div class="card shadow">


                                <div class="card-body ">
                                    <img src="{{asset('web/images/slider/'.$item->pic)}}" class="responsive" alt=""
                                        width="200">
                                    <p>Heading : {{$item->title}}</p>
                                    <p>Sub Heading : {{$item->subtitle}}</p>
                                    <p>Button Link : <a href="{{$item->link}}" target="_blank">{{$item->link}}</a></p>
                                    <a href="{{url('homepage/delete-slider/'.$item->id)}}"> <button
                                            class="btn btn-danger"><i class="fa fa-trash"></i></button></a>
                                </div>

                            </div>
                        </div>
                        @endforeach


                    </div>
                </div>
            </div>
            <!-- about product -->
            <div class="card shadow">
                <div class="card-header" id="headingOne">
                    <h5 class="mb-0">
                        <button class="btn btn-link" type="button" data-toggle="collapse" data-target="#collapseOne"
                            aria-expanded="false" aria-controls="collapseOne">
                            Product INFO Section
                        </button>
                    </h5>
                </div>

                <div id="collapseOne" class="collapse " aria-labelledby="headingOne" data-parent="#accordionExample">
                    <div class="card-body">
                        <!-- REF# <img src="{{asset('admin/images/vps-banner.png')}}" class="responsive mb-3" width="300px"> -->
                        <form action="{{url('private/update-banner')}}" method="post">
                            @csrf
                            <div class="card p-2">
                                <label for="" class="text-dark"> <b>NOTE: Banner Title is Added Dynamically by
                                        System</b> </label>
                                <label for="" class="text-dark"> <b>Description</b> </label>
                                <textarea name="desc" id="editor">{{$single->banner_desc}}</textarea>
                                <button class="btn btn-primary mt-3" type="submit">Update</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <!-- PRODUCT SECTION -->
            <div class="card shadow">
                <div class="card-header" id="headingTwo">
                    <h5 class="mb-0">
                        <button class="btn btn-link collapsed" type="button" data-toggle="collapse"
                            data-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                            PRODUCT SECTION
                        </button>
                    </h5>
                </div>
                <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionExample">
                    <div class="card-body">
                        <!-- REF# <img src="{{asset('admin/images/vps2.png')}}" class="responsive mb-3" width="300px"> -->
                        <form action="{{url('private/update-product-heading')}}" method="post">
                            @csrf
                            <div class="card p-2">
                                <label for="" class="text-dark"> Title</label>
                                <input type="text" name="title" class="form-control" value="{{$single->product_title}}">

                                <label for="" class="text-dark"> <b>Sub Title</b> </label>
                                <textarea name="desc" class="form-control">{{$single->product_desc}}</textarea>

                                <button class="btn btn-primary mt-3">Update</button>
                            </div>
                        </form>
                        <form action="{{url('private/add-product')}}" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="card p-2">
                                <h3>Add Product CARD</h3>
                                <div class="row">

                                    <div class="col-lg-6">
                                        <label for="" class="text-dark"> Title </label>
                                        <input type="text" name="title" class="form-control" required>
                                    </div>

                                    <div class="col-lg-5">
                                        <label for="" class="text-dark"> Select Product Image </label>
                                        <input type="file" name="pic" class="form-control" required>
                                    </div>
                                    <div class="col-lg-1">
                                        <button class="btn btn-primary mt-3">ADD</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                        <div class="row">
                            @foreach ($products as $product)
                            <div class="col-lg-4">
                                <div class="card shadow">
                                    <div class="card-header">
                                        <a href="{{url('private/delete-image-feature/'.$product->id)}}"><button
                                                class="btn btn-danger"><i class="fa fa-trash"></i></button></a>

                                    </div>
                                    <div class="card-body">
                                        <img src="{{asset('web/images/private/'.$product->pic)}}" alt="Proudct-pic"
                                            width="150" height="150">
                                        <h3>{{$product->title}}</h3>
                                        <p>{{$product->desc}}</p>
                                    </div>

                                </div>
                            </div>
                            @endforeach
                        </div>

                    </div>
                </div>
            </div>
            <!-- vnet section   -->
            <div class="card shadow">
                <div class="card-header" id="headingFour">
                    <h5 class="mb-0">
                        <button class="btn btn-link collapsed" type="button" data-toggle="collapse"
                            data-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                            VNET SECTION
                        </button>
                    </h5>
                </div>
                <div id="collapseFour" class="collapse" aria-labelledby="headingFour" data-parent="#accordionExample">
                    <div class="card-body">
                        <!-- REF# <img src="{{asset('admin/images/vps4.png')}}" class="responsive mb-3" width="300px"> -->
                        <form action="{{url('private/update-vnet-heading')}}" method="post">
                            @csrf
                            <div class="card p-2">
                                <label for="" class="text-dark"> Title </label>
                                <input type="text" name="title" class="form-control"
                                    value="{{$single->why_vnet_title}}">

                                <label for="" class="text-dark"> <b>Sub Title</b> </label>
                                <textarea name="desc" class="form-control">{{$single->why_vnet_desc}}</textarea>

                                <button class="btn btn-primary mt-3">Update</button>
                            </div>
                        </form>



                    </div>
                </div>
            </div>
            <!-- features -->
            <div class="card shadow">
                <div class="card-header" id="headingThree">
                    <h5 class="mb-0">
                        <button class="btn btn-link collapsed" type="button" data-toggle="collapse"
                            data-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                            FEATURES SECTION
                        </button>
                    </h5>
                </div>
                <div id="collapseThree" class="collapse" aria-labelledby="headingThree" data-parent="#accordionExample">
                    <div class="card-body">
                        <!-- REF# <img src="{{asset('admin/images/vps3.png')}}" class="responsive mb-3" width="300px"> -->
                        <form action="{{url('private/update-feature-heading')}}" method="post">
                            @csrf
                            <div class="card p-2">
                                <label for="" class="text-dark"> <b> Title</b>
                                </label>
                                <input type="text" name="title" class="form-control" value="{{$single->feature_title}}">

                                <label for="" class="text-dark"> <b>Sub Title</b> </label>
                                <textarea name="desc" class="form-control">{{$single->feature_desc}}</textarea>

                                <button class="btn btn-primary mt-3">Update</button>
                            </div>
                        </form>
                        <form action="{{url('private/add-feature')}}" method="post">
                            @csrf
                            <div class="card p-2">
                                <h3>Add Feature CARD</h3>
                                <a href="https://fontawesome.com/icons" target="_blank">View Icon List</a>

                                <div class="row">

                                    <div class="col-lg-3">
                                        <label for="" class="text-dark"> Title </label>
                                        <input type="text" name="title" class="form-control" required>
                                    </div>

                                    <div class="col-lg-6">
                                        <label for="" class="text-dark"> Desc </label>
                                        <textarea name="desc" class="form-control"></textarea>
                                    </div>
                                    <div class="col-lg-2">
                                        <label for="" class="text-dark"> Icon </label>
                                        <input type="text" name="icon" class="form-control">
                                        <a href="https://fontawesome.com/icons" target="_blank">View Icon List</a>
                                    </div>
                                    <div class="col-lg-1">
                                        <button class="btn btn-primary mt-3">ADD</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                        <div class="row">
                            @foreach ($features as $feature)
                            <div class="col-lg-4">
                                <div class="card shadow">
                                    <div class="card-header">
                                        <a href="{{url('private/delete-feature/'.$feature->id)}}"><button
                                                class="btn btn-danger"><i class="fa fa-trash"></i></button></a>

                                    </div>
                                    <div class="card-body">
                                        <h4 class="text-center"><i class="{{$feature->icon}}"></i></h4>
                                        <h3>{{$feature->title}}</h3>
                                        <p>{{$feature->desc}}</p>
                                    </div>

                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
            <!-- CPANEL section -->
            <div class="card shadow">
                <div class="card-header" id="headingEight">
                    <h5 class="mb-0">
                        <button class="btn btn-link collapsed" type="button" data-toggle="collapse"
                            data-target="#collapseEight" aria-expanded="false" aria-controls="collapseEight">
                            TECH SPECS SECTION
                        </button>
                    </h5>
                </div>
                <div id="collapseEight" class="collapse" aria-labelledby="headingEight" data-parent="#accordionExample">
                    <div class="card-body">
                        <!-- REF# <img src="{{asset('admin/images/vps6.png')}}" class="responsive mb-3" width="300px"> -->
                        <form action="{{url('private/update-techspec-heading')}}" method="post">
                            @csrf
                            <div class="card p-2">
                                <label for="" class="text-dark"> Title </label>
                                <input type="text" name="title" class="form-control"
                                    value="{{$single->tech_spec_title}}">

                                <button class="btn btn-primary mt-3">Update</button>
                            </div>
                        </form>
                        <form action="{{url('private/add-techspec-card')}}" method="post">
                            @csrf
                            <div class="card p-2">
                                <h3>Add New CARD</h3>

                                <div class="row">

                                    <div class="col-lg-12">
                                        <label for="" class="text-dark"> Title </label>
                                        <input type="text" name="title" class="form-control" required>
                                    </div>

                                    <div class="col-lg-8">
                                        <label for="" class="text-dark"> Desc </label>
                                        <textarea name="desc" class="form-control" required></textarea>
                                    </div>
                                    <div class="col-lg-2">
                                        <button class="btn btn-primary mt-3">ADD</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                        <div class="row">
                            @foreach ($cpanels as $cpanel)
                            <div class="col-lg-3">
                                <div class="card shadow">
                                    <div class="card-header"><a
                                            href="{{url('private/delete-feature/'.$cpanel->id)}}"><button
                                                class="btn btn-danger"><i class="fa fa-trash"></i></button></a></div>
                                    <div class="card-body">
                                        <h4 class="text-center"><i class="{{$cpanel->icon}}"></i></h4>
                                        <h3>{{$cpanel->title}}</h3>
                                        <p>{{$cpanel->desc}}</p>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
            <!-- addon section  -->
            <div class="card shadow">
                <div class="card-header" id="headingFive">
                    <h5 class="mb-0">
                        <button class="btn btn-link collapsed" type="button" data-toggle="collapse"
                            data-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
                            ADD-ON SECTION
                        </button>
                    </h5>
                </div>
                <div id="collapseFive" class="collapse" aria-labelledby="headingFive" data-parent="#accordionExample">
                    <div class="card-body">
                        <!-- REF# <img src="{{asset('admin/images/vps5.png')}}" class="responsive mb-3" width="300px"> -->
                        <form action="{{url('private/update-addon-heading')}}" method="post">
                            @csrf
                            <div class="card p-2">
                                <label for="" class="text-dark"> Title </label>
                                <input type="text" name="title" class="form-control" value="{{$single->addon_title}}">

                                <label for="" class="text-dark"> <b>Sub Title</b> </label>
                                <textarea name="desc" class="form-control">{{$single->addon_desc}}</textarea>

                                <button class="btn btn-primary mt-3">Update</button>
                            </div>
                        </form>
                        <form action="{{url('private/add-addon-card')}}" method="post">
                            @csrf
                            <div class="card p-2">
                                <h3>Add New CARD</h3>
                                <a href="https://fontawesome.com/icons" target="_blank">View Icon List</a>

                                <div class="row">

                                    <div class="col-lg-3">
                                        <label for="" class="text-dark"> Title </label>
                                        <input type="text" name="title" class="form-control" required>
                                    </div>

                                    <div class="col-lg-6">
                                        <label for="" class="text-dark"> Description </label>
                                        <textarea name="desc" class="form-control"></textarea>
                                    </div>
                                    <div class="col-lg-2">
                                        <label for="" class="text-dark"> Icon </label>
                                        <input type="text" name="icon" class="form-control">
                                    <a href="https://fontawesome.com/icons" target="_blank">View Icon List</a>
                                    </div>
                                    <div class="col-lg-1">
                                        <button class="btn btn-primary mt-3">ADD</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                        <div class="row">
                            @foreach ($addons as $addon)
                            <div class="col-lg-4">
                                <div class="card shadow">
                                    <div class="card-header"><a
                                            href="{{url('private/delete-feature/'.$addon->id)}}"><button
                                                class="btn btn-danger"><i class="fa fa-trash"></i></button></a></div>
                                    <div class="card-body">
                                        <h4 class="text-center"><?php echo $addon->icon; ?></h4>
                                        <h3>{{$addon->title}}</h3>
                                        <p>{{$addon->desc}}</p>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
            <!-- PROMISE  Section   -->
            <div class="card shadow">
                <div class="card-header" id="headingSeven">
                    <h5 class="mb-0">
                        <button class="btn btn-link collapsed" type="button" data-toggle="collapse"
                            data-target="#collapseSeven" aria-expanded="false" aria-controls="collapseSeven">
                            VNET PROMISE SECTION
                        </button>
                    </h5>
                </div>
                <div id="collapseSeven" class="collapse" aria-labelledby="headingSeven" data-parent="#accordionExample">
                    <div class="card-body">
                        <!-- REF# <img src="{{asset('admin/images/vps5.png')}}" class="responsive mb-3" width="300px"> -->
                        <form action="{{url('private/update-promise-heading')}}" method="post">
                            @csrf
                            <div class="card p-2">
                                <label for="" class="text-dark"> Title </label>
                                <input type="text" name="title" class="form-control"
                                    value="{{$single->extra_promise_title}}">

                                <label for="" class="text-dark"> <b>Sub Title</b> </label>
                                <textarea name="desc" class="form-control">{{$single->extra_promise_desc}}</textarea>

                                <button class="btn btn-primary mt-3">Update</button>
                            </div>
                        </form>
                        <form action="{{url('private/add-promise-card')}}" method="post">
                            @csrf
                            <div class="card p-2">
                                <h3>Add New CARD</h3>

                                <div class="row">

                                    <div class="col-lg-6">
                                        <label for="" class="text-dark"> Title </label>
                                        <input type="text" name="title" class="form-control" required>
                                    </div>
                                    <div class="col-lg-4">
                                        <label for="" class="text-dark"> ICON </label>
                                        <input type="text" name="icon" class="form-control">
                                    <a href="https://fontawesome.com/icons" target="_blank">View Icon List</a>
                                    </div>
                                    <div class=" col-lg-2">
                                        <button class="btn btn-primary mt-3">ADD</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                        <div class="row">
                            @foreach ($promises as $promise)
                            <div class="col-lg-3">
                                <div class="card shadow">
                                    <div class="card-header"><a
                                            href="{{url('private/delete-feature/'.$promise->id)}}"><button
                                                class="btn btn-danger"><i class="fa fa-trash"></i></button></a></div>
                                    <div class="card-body">
                                        <h4 class="text-center"><?php echo $promise->icon; ?></h4>
                                        <h3>{{$promise->title}}</h3>

                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <!-- Vnet Extra support section -->
            <div class="card shadow">
                <div class="card-header" id="headingSix">
                    <h5 class="mb-0">
                        <button class="btn btn-link collapsed" type="button" data-toggle="collapse"
                            data-target="#collapseSix" aria-expanded="false" aria-controls="collapseSix">
                            VNET FEATURES
                        </button>
                    </h5>
                </div>
                <div id="collapseSix" class="collapse" aria-labelledby="headingSix" data-parent="#accordionExample">
                    <div class="card-body">
                        <!-- REF# <img src="{{asset('admin/images/vps6.png')}}" class="responsive mb-3" width="300px"> -->
                        <form action="{{url('private/update-anytime-heading')}}" method="post">
                            @csrf
                            <div class="card p-2">
                                <label for="" class="text-dark"> Title </label>
                                <input type="text" name="title" class="form-control" value="{{$single->support_title}}">

                                <label for="" class="text-dark"> <b>Sub Title</b> </label>
                                <input type="text" name="desc" class="form-control" value="{{$single->support_desc}}">

                                <button class="btn btn-primary mt-3">Update</button>
                            </div>
                        </form>
                        <form action="{{url('private/add-anytime-card')}}" method="post">
                            @csrf
                            <div class="card p-2">
                                <h3>Add New CARD</h3>
                                <a href="https://fontawesome.com/icons" target="_blank">View Icon List</a>

                                <div class="row">

                                    <div class="col-lg-3">
                                        <label for="" class="text-dark"> Title </label>
                                        <input type="text" name="title" class="form-control" required>
                                    </div>
                                    <div class="col-lg-3">
                                        <label for="" class="text-dark"> Sub Title </label>
                                        <input type="text" name="desc" class="form-control" required>
                                    </div>

                                    <div class="col-lg-2">
                                        <label for="" class="text-dark"> Icon </label>
                                        <input type="text" name="icon" class="form-control">
                                    <a href="https://fontawesome.com/icons" target="_blank">View Icon List</a>
                                    </div>
                                    <div class="col-lg-1">
                                        <button class="btn btn-primary mt-3">ADD</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                        <div class="row">
                            @foreach ($anytimes as $anytime)
                            <div class="col-lg-3">
                                <div class="card shadow">
                                    <div class="card-header"><a
                                            href="{{url('private/delete-feature/'.$anytime->id)}}"><button
                                                class="btn btn-danger"><i class="fa fa-trash"></i></button></a></div>
                                    <div class="card-body">
                                        <h4 class="text-center"><?php echo $anytime->icon; ?></h4>
                                        <h3>{{$anytime->title}}</h3>
                                        <p>{{$anytime->desc}}</p>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <!-- Testimonial SECTION -->
            <div class="card shadow">
                <div class="card-header" id="headingNine">
                    <h5 class="mb-0">
                        <button class="btn btn-link collapsed" type="button" data-toggle="collapse"
                            data-target="#collapseNine" aria-expanded="false" aria-controls="collapseNine">
                            CLIENT TESTIMONIAL SECTION
                        </button>
                    </h5>
                </div>
                <div id="collapseNine" class="collapse" aria-labelledby="headingNine" data-parent="#accordionExample">
                    <div class="card-body">
                        <!-- REF# <img src="{{asset('admin/images/vps2.png')}}" class="responsive mb-3" width="300px"> -->
                        <form action="{{url('private/update-testimonial-heading')}}" method="post">
                            @csrf
                            <div class="card p-2">
                                <label for="" class="text-dark"> Title</label>
                                <input type="text" name="title" class="form-control"
                                    value="{{$single->testimonial_title}}">

                                <label for="" class="text-dark"> <b>Sub Title</b> </label>
                                <textarea name="desc" class="form-control">{{$single->testimonial_desc}}</textarea>

                                <button class="btn btn-primary mt-3">Update</button>
                            </div>
                        </form>
                        <form action="{{url('private/add-testimonial-card')}}" method="post"
                            enctype="multipart/form-data">
                            @csrf
                            <div class="card p-2">
                                <h3>Add CARD</h3>
                                <div class="row">

                                    <div class="col-lg-6">
                                        <label for="" class="text-dark"> Client Name </label>
                                        <input type="text" name="title" class="form-control" required>
                                    </div>
                                    <div class="col-lg-5">
                                        <label for="" class="text-dark"> Client Review </label>
                                        <textarea name="desc" class="form-control" required></textarea>
                                    </div>
                                    <div class="col-lg-5">
                                        <label for="" class="text-dark"> Select Logo Image </label>
                                        <input type="file" name="pic" class="form-control" required>
                                    </div>
                                    <div class="col-lg-1">
                                        <button class="btn btn-primary mt-3">ADD</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                        <div class="row">
                            @foreach ($testimonials as $testimonial)
                            <div class="col-lg-4">
                                <div class="card shadow">
                                    <div class="card-header">
                                        <a href="{{url('private/delete-image-feature/'.$testimonial->id)}}"><button
                                                class="btn btn-danger"><i class="fa fa-trash"></i></button></a>

                                    </div>
                                    <div class="card-body">
                                        <img src="{{asset('web/images/private/'.$testimonial->pic)}}" alt="Proudct-pic"
                                            width="150" height="150">
                                        <h3>{{$testimonial->title}}</h3>
                                        <p>{{$testimonial->desc}}</p>
                                    </div>

                                </div>
                            </div>
                            @endforeach
                        </div>

                    </div>
                </div>
            </div>

            <!-- SUCCESS SECTION -->
            <div class="card shadow">
                <div class="card-header" id="headingTen">
                    <h5 class="mb-0">
                        <button class="btn btn-link collapsed" type="button" data-toggle="collapse"
                            data-target="#collapseTen" aria-expanded="false" aria-controls="collapseTen">
                            PARTNER SUCCESS SECTION
                        </button>
                    </h5>
                </div>
                <div id="collapseTen" class="collapse" aria-labelledby="headingTen" data-parent="#accordionExample">
                    <div class="card-body">
                        <!-- REF# <img src="{{asset('admin/images/vps2.png')}}" class="responsive mb-3" width="300px"> -->
                        <form action="{{url('private/update-success-heading')}}" method="post">
                            @csrf
                            <div class="card p-2">
                                <label for="" class="text-dark"> Title</label>
                                <input type="text" name="title" class="form-control" value="{{$single->success_title}}">

                                <label for="" class="text-dark"> <b>Sub Title</b> </label>
                                <textarea name="desc" class="form-control">{{$single->success_desc}}</textarea>

                                <button class="btn btn-primary mt-3">Update</button>
                            </div>
                        </form>
                        <form action="{{url('private/add-success-card')}}" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="card p-2">
                                <h3>Add CARD</h3>
                                <div class="row">

                                    <div class="col-lg-6">
                                        <label for="" class="text-dark"> Title </label>
                                        <input type="text" name="title" class="form-control" required>
                                    </div>
                                    <div class="col-lg-5">
                                        <label for="" class="text-dark"> Description </label>
                                        <textarea name="desc" class="form-control" required></textarea>
                                    </div>
                                    <div class="col-lg-5">
                                        <label for="" class="text-dark"> Select Image </label>
                                        <input type="file" name="pic" class="form-control" required>
                                    </div>
                                    <div class="col-lg-1">
                                        <button class="btn btn-primary mt-3">ADD</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                        <div class="row">
                            @foreach ($success as $item)
                            <div class="col-lg-4">
                                <div class="card shadow">
                                    <div class="card-header">
                                        <a href="{{url('private/delete-image-feature/'.$item->id)}}"><button
                                                class="btn btn-danger"><i class="fa fa-trash"></i></button></a>

                                    </div>
                                    <div class="card-body">
                                        <img src="{{asset('web/images/private/'.$item->pic)}}" alt="Proudct-pic"
                                            width="150" height="150">
                                        <h3>{{$item->title}}</h3>
                                        <p>{{$item->desc}}</p>
                                    </div>

                                </div>
                            </div>
                            @endforeach
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>


</div>
@include('admin.include.footer')
