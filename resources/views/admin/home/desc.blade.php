<x-admin-header title="EDIT WhyVNET" />
@include('admin.include.navbar')
@include('admin.include.sidebar')
<div class="main-content">
    <section class="section">
        <h1>Why Choose Vnet ?</h1>
        <form action="{{url('edit-home')}}" method="post">
            @csrf
            <div class="card">
                <textarea name="desc" id="editor">{{$data->why_vnet}}</textarea>

                <button class="btn btn-primary mt-3">Update</button>
            </div>
        </form>
    </section>
</div>
@include('admin.include.footer')