<?php
use App\Models\Country;

$countries = Country::all();
?>
<x-page-open title="User Registration | VnetIndia" />
<!-- changeable -->
<!-- changeable -->
@include('web.vnet.vnet-links')
@include('web.vnet.navbar')

<div class="container-fluid bg-primary ">
    <h2 class="text-dark text-center py-4 "> REGISTER </h2>

    <div class="container ">

        <form action="{{url('register')}}" method="post">
            @csrf
            <div class="row p-4">
                <h2 class="text-white">Personal Information</h2>
                <div class="col-lg-6 mt-3">
                    <input type="text" class="form-control" name="fname" placeholder="First Name" required>
                </div>
                <div class=" col-lg-6 mt-3">
                    <input type="text" class="form-control" name="lname" placeholder="Last Name" required>
                </div>
                <div class="col-lg-6 mt-3">
                    <input type="email" class="form-control" name="email" placeholder="Email Address" required>
                </div>
                <div class="col-lg-6 mt-3">
                    <input type="number" class="form-control" name="phone" placeholder="Phone Number"
                        pattern="{1-9}[10]" required>
                </div>

                <h2 class="text-white mt-4">Billing Details</h2>
                <div class="col-lg-6 mt-3">
                    <input type="text" class="form-control" name="company" placeholder="Company Name (OPTIONAL)">
                </div>
                <div class="col-lg-6 mt-3">
                    <input type="text" class="form-control" name="taxid" placeholder="TAX ID (OPTIONAL)">
                </div>
                <div class="col-lg-6 mt-3">
                    <input type="text" class="form-control" name="street_address" placeholder="Street Address">
                </div>
                <div class="col-lg-6 mt-3">
                    <input type="text" class="form-control" name="street_address2" placeholder="Street Address2">
                </div>
                <div class="col-lg-6 mt-3">
                    <label for="" class="mx-2"> Country</label>
                    <select name="country" id="country" class="form-control">
                        @foreach ($countries as $item)
                        <option value="{{$item->id}}">{{$item->name}}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-lg-6 mt-3">
                    <label for="" class="mx-2"> State</label>
                    <select name="state" id="state" class="form-control">

                    </select>
                </div>

                <div class="col-lg-4 mt-3">
                    <input type="text" class="form-control" name="city" placeholder="City ">
                </div>
                <div class="col-lg-4 mt-3">
                    <input type="text" class="form-control" name="postcode" placeholder="Postcode ">
                </div>
                <div class="col-lg-4 mt-3">
                    <select name="currency" class="form-control">
                        <option value="INR">INR</option>
                        <option value="USD">USD</option>
                    </select>
                </div>

                <h2 class="text-white mt-4">Account Security</h2>
                <div class="col-lg-6 mt-3">
                    <input type="password" class="form-control" name="password" placeholder="Password " id="password"
                        required>
                </div>

                <div class="col-lg-6 mt-3">
                    <input type="text" class="form-control" name="confirm_password" placeholder="Confirm Password "
                        id="confirm-password">
                </div>
                <div class="col-lg-12 mt-3">
                    <button class="btn btn-warning col-lg-4" id="generate-password-btn">Generate Password</button>
                </div>
                <div class="col-lg-6 mt-3">
                    <input type="text" class="form-control" name="security_question" placeholder="Security Question "
                        required>
                </div>
                <div class="col-lg-6 mt-3">
                    <input type="text" class="form-control" name="security_answer" placeholder="Security Answer "
                        required>
                </div>
                <h4 class="mt-3">Recieve Regular Updates</h4>
                <p class="text-light">We would like to send you occasional news, information and special offers by
                    email. Choose below
                    whether you want to join our mailing list. You can unsubscribe at any time.</p>
                <div class="col-lg-12 mt-3">
                    <input type="checkbox" name="mailing_subscription"> Subscribe to VNET Mailing List
                </div>

                <div class="col-lg-12 mt-3">
                    <input type="checkbox" required> I agree to <a href="#" target="_blank"> <span class="text-warning">
                            <b> Terms and
                                Conditions</b></span></a>
                </div>
            </div>
            <center> <button type="submit" class="btn btn-light mx-2 mb-3">SUBMIT</button></center>
        </form>

    </div>
</div>


@include('web.vnet.footer')

<!-- changeable -->
<!-- changeable ends -->

@include('web.vnet.vnet-script')