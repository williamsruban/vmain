<x-page-open title="User Login | VnetIndia" />
<!-- changeable -->
<!-- changeable -->
@include('web.vnet.vnet-links')
@include('web.vnet.navbar')

<div class="container-fluid bg-primary ">

    <div class="row py-5">
        <div class="col-lg-6">
            <img src="{{asset('web/images/undraw_forgot_pass.svg')}}" alt="#">
        </div>
        <div class="col-lg-6">
            <div class="col d-flex justify-content-center py-5">

                <div class="card bg-white rounded p-4">

                    <h2 class="text-dark text-center"> <b>Password</b> | Reset</h2>
                    <form action="{{url('verify-email')}}" method="post">
                        @csrf
                        <input type="email" name="email" class="form-control mt-3"
                            placeholder="Enter Registered Email..." required>


                        <center><button type="submit" class="btn btn-primary vnet-orange-bg mt-3">Reset</button>
                        </center>
                    </form>
                </div>
            </div>
        </div>
    </div>


</div>


@include('web.vnet.footer')

<!-- changeable -->
<!-- changeable ends -->

@include('web.vnet.vnet-script')