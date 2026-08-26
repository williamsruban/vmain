<x-page-open title="Password Reset | VnetIndia" />
<!-- changeable -->
<!-- changeable -->
@include('web.vnet.vnet-links')
@include('web.vnet.navbar')

<div class="container-fluid bg-primary ">

    <div class="row py-5">
        <div class="col-lg-6">
            <img src="{{asset('web/images/undraw_reset_complete.svg')}}" alt="#">
        </div>
        <div class="col-lg-6">
            <div class="col d-flex justify-content-center py-5">

                <div class="card bg-white rounded p-4">

                    <h2 class="text-dark text-center"> <b>Password</b> | Reset</h2>
                    <form action="{{url('client/update-password')}}" method="post">
                        @csrf
                        <input type="password" name="password" id="password" class="form-control mt-3"
                            placeholder="New Password..." required>

                        <input type="text" name="text" id="confirm-password" class="form-control mt-3"
                            placeholder="Confirm Password" required>
                        <input type="hidden" name="email" value="{{$data->email}}">
                        <p id="loader"></p>
                        <center><button type="submit" id="password-reset-btn"
                                class="btn btn-primary vnet-orange-bg mt-3">UPDATE</button>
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