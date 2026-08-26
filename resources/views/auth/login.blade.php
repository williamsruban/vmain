<x-page-open title="User Login | VnetIndia" />
<!-- changeable -->
<!-- changeable -->
@include('web.vnet.vnet-links')
@include('web.vnet.navbar')

<div class="container-fluid bg-primary ">

    <div class="row ">

        <div class="col-lg-6">
            <div class=" mt-5 mb-4 ">

                <div class="card bg-white rounded p-4">

                    <h2 class="text-dark text-center"> <b>Client</b> | Login</h2>
                    <form action="{{url('client/login')}}" method="post">
                        @csrf
                        <input type="email" name="email" class="form-control mt-3" placeholder="Email..." required>
                        <input type="password" name="password" class="form-control mt-3" placeholder="Password..."
                            required>
                        <a href="{{url('client/forgot-password')}}">
                            <p class="text-dark mt-2">Reset Password</p>
                        </a>
                        <center><button type="submit" class="btn btn-primary vnet-orange-bg mt-3">Submit</button>
                        </center>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <img src="{{asset('web/images/undraw_login.svg')}}" alt="#">
        </div>

    </div>


</div>


@include('web.vnet.footer')

<!-- changeable -->
<!-- changeable ends -->

@include('web.vnet.vnet-script')