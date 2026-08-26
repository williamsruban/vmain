<x-admin-header title="Domain Names" />
@include('admin.include.navbar')
@include('admin.include.sidebar')
<div class="main-content">
    <section class="section">
        <h1 class="mb-5">Domain Names</h1>
        <table class="table table-hover table-bordered">
            <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Submenu Name</th>
                    <th scope="col">Subemnu Slug</th>
                    <th scope="col">Action</th>
                </tr>
            </thead>
            <tbody>
                @if ($submenu)
                    @foreach ($submenu as $key => $list)
                        <tr>
                            <th scope="row">{{ $key + 1 }}</th>
                            <td>{{ $list->submenu ?? '' }}</td>
                            <td>{{ $list->slug ?? '' }}</td>
                            <td><a class="nav-link" href="{{ url('admin/domain-names/edit', $list->slug) }}">Add / Edit
                                    Content</a></td>
                        </tr>
                    @endforeach
                @endif
            </tbody>
            <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Submenu Name</th>
                    <th scope="col">Subemnu Slug</th>
                    <th scope="col">Action</th>
                </tr>
            </thead>
        </table>
    </section>
</div>
@include('admin.include.footer')
