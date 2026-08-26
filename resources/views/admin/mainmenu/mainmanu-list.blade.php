<x-admin-header title="WEB HOSTING EDIT" />
@include('admin.include.navbar')
@include('admin.include.sidebar')
<div class="main-content">
    <section class="section">
        <h1 class="mb-5">Main Menu</h1>
        <table class="table table-hover table-bordered">
            <thead>
                <tr>
                <th scope="col">#</th>
                <th scope="col">Menu Name</th>
                <th scope="col">Manu Slug</th>
                <th scope="col">Action</th>
                </tr>
            </thead>
            <tbody>
                @if ($menu)
                    @foreach ($menu as $key => $list)                        
                        <tr>
                            <th scope="row">{{ $key+1 }}</th>
                            <td>{{ $list->menu_fname }} {{ $list->menu_lname }}</td>
                            <td>{{ $list->slug ?? ''  }}</td>
                            <td><a class="nav-link" href="{{url('admin/mainmenu/edit',$list->slug)}}">Add / Edit Content</a></td>
                        </tr>
                    @endforeach                    
                @endif
            </tbody>
            <thead>
                <tr>
                <th scope="col">#</th>
                <th scope="col">Menu Name</th>
                <th scope="col">Manu Slug</th>
                <th scope="col">Action</th>
                </tr>
            </thead>
        </table>
    </section>
</div>
@include('admin.include.footer')
