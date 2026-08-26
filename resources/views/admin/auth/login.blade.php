<x-admin-header title=" WEBADMIN LOGIN |VNET INDIA" />
<style>
body {
    background-image: url('{{asset('admin/images/login-bg.jpg')}}');
}
</style>
<div id="app">
    <section class="section">
        <div class="container mt-5">
            <div class="row">
                <div class="col-12 col-sm-8 offset-sm-2 col-md-6 offset-md-3 col-lg-6 offset-lg-3 col-xl-4 offset-xl-4">
                    <div class="login-brand bg-dark">
                        <img src="{{asset('admin/assets/img/logovnet.png')}}" alt="logo" width="200">
                    </div>
                    <div class="card card-primary shadow" >
                        <h4 class="text-center mt-2">WEB | ADMIN </h4>

                        <div class="card-body">
                            <form method="POST" action="{{url('admin/login')}}" class="needs-validation" >
                                @csrf
                                <div class="form-group">
                                    <label for="email">Email</label>
                                    <input id="email" type="email" class="form-control" name="email" tabindex="1"
                                        required autofocus>
                                    <div class="invalid-feedback">
                                        Please fill in your email
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="d-block">
                                        <label for="password" class="control-label">Password</label>
                                        <div class="float-right">
                                            <a href="#" class="text-small">
                                                Forgot Password?
                                            </a>
                                        </div>
                                    </div>
                                    <input id="password" type="password" class="form-control" name="password"
                                        tabindex="2" required>
                                    <div class="invalid-feedback">
                                        please fill in your password
                                    </div>
                                </div>

                                <div class="form-group">
                                    <button type="submit" class="btn btn-primary btn-lg btn-block" tabindex="4">
                                        Login
                                    </button>
                                </div>
                            </form>


                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>
</div>

@include('admin.include.footer')