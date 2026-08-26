<?php

use App\Http\Controllers\StaticController;
use App\Models\ResellerFeature;

?>
<meta name="csrf-token" content="{{ csrf_token() }}">
<x-admin-header title="RESELLER HOSTING EDIT" />
@include('admin.include.navbar')
@include('admin.include.sidebar')
<div class="main-content">
    <section class="section">
        <form id="offer-form" method="POST" data-url="{{ route("add-offer") }}">
            <div class="card">
                <h2 class="card-title">
                    Add Offer
                </h2>
                <div>
                    <div class="d-flex">
                        <div class="col-md-6">
                            <label for="" class="text-dark"> Offer </label>
                            <input type="text" name="offer" class="form-control" id="offer" required>
                        </div>
                        <div class="col-md-6">
                            <label for="" class="text-dark"> Offer Image </label>
                            <input type="file" name="offer_image" class="form-control" id="offer_image" required>
                        </div>
                    </div>
                </div>
            </div>
            <button type="button" class="btn btn-primary addbtn text-white" id="submit-offer-btn">
                Save
            </button>
        </form>
    </section>
</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.js"></script>
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>
<script>
    $(document).ready(function(){
        const offerForm = $("#offer-form");
        const url = offerForm.data("url");

        offerForm.submit(function(event){
            event.preventDefault();
            handleOfferFormSubmit();
        });

        function handleOfferFormSubmit(){
            $.ajax({
                method: "POST",
                url: url,
                data: {
                    offer: $("#offer").val(),
                    offer_image: $('#offer_image')[0].files[0]
                },
                success: (data) => {
                    console.log("Success");
                }
            })
        }

        $("#submit-offer-btn").click(function(){
            handleOfferFormSubmit();
        })
    })
</script>
@include('admin.include.footer')
@include('admin.reseller.reseller-script')
