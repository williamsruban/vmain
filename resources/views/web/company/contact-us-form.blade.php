<x-page-open title=" CONTACT | VNETINDIA  " description="" image="" url="https://vnetindia.com/" />
<!-- changeable -->
@include('web.custom.custom-link')

<!-- changeable -->
@include('web.vnet.vnet-links')
@include('web.vnet.navbar')
<!-- main body area start -->
<style>
    h2{
        background-color: #03234D;
        color: white;
    }
</style>

<body style="margin: 0; padding: 0; background-color: #FFF5C0;">

    <section id='contact-form' style="display: flex; justify-content: center; align-items: center; height: 70vh;">
        <form id="contactForm" style="width: 400px; padding: 20px; border: 1px solid #ccc; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); background-color: white;">
            <h2 style="text-align: center;">Contact Us</h2>
            <div style="margin-bottom: 15px;">
                <label for="name">Name:</label>
                <input type="text" id="name" name="name" required style="width: 100%; padding: 8px; margin-top: 5px;">
            </div>
            <div style="margin-bottom: 15px;">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required style="width: 100%; padding: 8px; margin-top: 5px;">
            </div>
            <div style="margin-bottom: 15px;">
                <label for="product">Product I'am Looking for :</label>
                <select id="product" name="product" required style="width: 100%; padding: 8px; margin-top: 5px;">
                    <option value="0">Please select product</option>
                    @foreach($menus as $menu)
                        <option value="{{ $menu->slug }}">{{ $menu->menu_fname . ' ' . $menu->menu_lname }}</option>
                    @endforeach
                </select>
            </div>
            <div style="margin-bottom: 15px;">
                <label for="date">Call Me Back Date:</label>
                <input type="date" id="date" name="date" required style="width: 100%; padding: 8px; margin-top: 5px;">
            </div>
            <div style="margin-bottom: 15px;">
                <label for="time">Call Me Back Time:</label>
                <input type="time" id="time" name="time" required style="width: 100%; padding: 8px; margin-top: 5px;">
            </div>
            <button type="submit" style="width: 100%; padding: 10px; background-color: #FFAD33; border: none; color: white; font-weight: bold;">Submit</button>
        </form>
    </section>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#contactForm').submit(function(event) {
                event.preventDefault(); // Prevent default form submission
                
                // Serialize form data
                var name = $('#name').val();
                var email = $('#email').val();
                var product = $('#product').val();
                var date = $('#date').val();
                var time = $('#time').val();

                $.ajax({
                    url: '{{route('submitcontact')}}',
                    type: 'POST',
                    data: {
                        "_token": "{{ csrf_token() }}",
                        name: name,
                        email: email,
                        product: product,
                        date: date,
                        time: time
                    },
                    success: function(response) {
                        $('#contactForm')[0].reset();
                        Swal.fire({
                            title: 'Success!',
                            text: 'Your message has been sent.',
                            icon: 'success',
                            confirmButtonText: 'OK'
                        });
                    },
                    error: function(err) {
                        console.log(err);
                    }
                });
            });
        });
    </script>

</body>
<!-- main body Ends start -->
<!-- changeable -->
@include('web.vnet.footer')
@include('web.vnet.vnet-script')

<!-- changeable ends -->
