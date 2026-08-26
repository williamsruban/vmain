<x-admin-header title="Slider" />
@include('admin.include.navbar')
@include('admin.include.sidebar')

<div class="main-content">
    <section class="section">
        <div class="card shadow rounded col-lg-12">
            <h4>Add Product</h4>

            <div class="card-wrap">
                <form action="{{url('slider')}}" method="post" enctype="multipart/form-data" id="post-form">
                    @csrf
                    <div class="card-body">
                        <div class="row">
                            <div class="col-lg-6">
                                <input type="text" name="title" placeholder="Title..." class="form-control">
                            </div>
                            <div class="col-lg-6">
                                <input type="text" name="subtitle" placeholder="SubTitle..." class="form-control">
                            </div>
                            <div class="col-lg-6 mt-2">
                                <input type="text" name="link" placeholder="Button Link URL..." class="form-control">
                            </div>
                            <div class="col-lg-6 mt-2">
                                <input type="file" name="pic" class="form-control">
                            </div>
                            <button type="submit" class="btn btn-primary mt-3 mx-3" id="submit-btn">SUBMIT</button>
                        </div>
                    </div>


                </form>

            </div>
        </div>
        <div class="row">


            @if(count($data))
            @foreach ($data as $item)


            <div class="col-lg-4 col-md-4 col-sm-12">
                <div class="card shadow">

                    <div class="card-icon shadow-primary bg-light">
                        <img src="{{asset('web/images/slider/'.$item->pic)}}" class="responsive" alt="" width="80">

                    </div>

                    <div class="card-footer ">
                        <p>Heading : {{$item->title}}</p>
                        <p>Sub Heading : {{$item->subtitle}}</p>
                        <p>Button Link : <a href="{{$item->link}}" target="_blank">{{$item->link}}</a></p>
                        <a href="{{url('delete-slider/'.$item->id)}}"> <button class="btn btn-danger"><i
                                    class="fa fa-trash"></i></button></a>
                    </div>

                </div>
            </div>
            @endforeach
            {{$data->links('vendor.pagination.bootstrap-4')}}
            @else
            @include('extras.empty')
            @endif
        </div>
    </section>
</div>

@include('admin.include.footer')