<x-admin-header title="Domain Names" />
@include('admin.include.navbar')
@include('admin.include.sidebar')
<div class="main-content">
    <section class="section">
        <h1 class="mb-5">Policy Page List</h1>
        <button type="button" class="btn btn-primary mb-3 float-right" data-toggle="modal" data-target="#addPolicyModal">
            Add New Policy
        </button>
        <table class="table table-hover table-bordered">
            <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Policy Name</th>
                    <th scope="col">Policy Slug</th>
                    <th scope="col">Action</th>
                    <th scope="col">Edit/Delete</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($content as $key => $policy)
                    <tr>
                        <td scope="row">{{ $key + 1 }}</td>
                        <td>{{ ucwords(str_replace('-', ' ', $policy->slug)) }}</td>
                        <td>{{ $policy->slug }}</td>
                        <td>
                            <a class="nav-link" href="{{ url('admin/policy/edit', $policy->slug) }}">Add / Edit Content</a>
                        </td>
                        <td>
                            <button class="btn btn-sm btn-warning editPolicyBtn" data-id="{{ $policy->id }}" data-slug="{{ $policy->slug }}">
                                <i class="fas fa-pen"></i>
                            </button>
                            <button class="btn btn-sm btn-danger deletePolicyBtn" data-id="{{ $policy->id }}" data-slug="{{ $policy->slug }}">
                                <i class="fas fa-minus"></i>
                            </button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
            <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Policy Name</th>
                    <th scope="col">Policy Slug</th>
                    <th scope="col">Action</th>
                </tr>
            </thead>
        </table>
    </section>
</div>

<!-- Modal for adding a new policy -->
<div class="modal fade" id="addPolicyModal" tabindex="-1" role="dialog" aria-labelledby="addPolicyModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addPolicyModalLabel">Add New Policy</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="addPolicyForm">
                    @csrf
                    <div class="form-group">
                        <label for="policyName">Policy Name</label>
                        <input type="text" class="form-control" id="policyName" name="policyName" required>
                    </div>
                    <button type="button" class="btn btn-primary addPolicyBtn" id="addPolicyBtn">Submit</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal for editing a policy -->
<div class="modal fade" id="editPolicyModal" tabindex="-1" role="dialog" aria-labelledby="editPolicyModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editPolicyModalLabel">Edit Policy</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="editPolicyForm">
                    @csrf
                    <div class="form-group">
                        <label for="editPolicySlug">Policy Name</label>
                        <input type="text" class="form-control" id="editPolicySlug" name="policyName" required>
                    </div>
                    <button type="button" class="btn btn-primary" id="updatePolicyBtn">Update</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $(document).ready(function() {
        $('#addPolicyBtn').on('click', function() {
            $('#addPolicyForm').submit();
        });
        $('#addPolicyForm').on('submit', function(e) {
            e.preventDefault();;
            var policyName = $('#policyName').val();
            console.log('Policy Name:', policyName);
            var slug = policyName
                .toLowerCase()
                .trim()
                .replace(/[^\w\s-]/g, '')
                .replace(/\s+/g, '-')
                .replace(/-+/g, '-');
            $.ajax({
                url: '{{ route("add_new_policy") }}', // Ensure this route is defined in your application
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    name: policyName,
                    slug: slug
                },
                success: function(response) {
                    // Handle success (e.g., close modal, show success message, refresh list)
                    $('#addPolicyModal').modal('hide');
                    location.reload(); // Reload the page to see the new policy
                },
                error: function(xhr) {
                    // Handle error
                    alert('An error occurred while adding the policy.');
                }
            });
        });

        // Edit button click
        $('.editPolicyBtn').on('click', function() {
            var slug = $(this).data('slug');
            var id = $(this).data('id');
            var formattedSlug = slug
                .split('-') // Split the string into words by the hyphen
                .map(word => word.charAt(0).toUpperCase() + word.slice(1)) // Capitalize the first letter of each word
                .join(' ');
            $('#editPolicySlug').val(formattedSlug);
            $('#editPolicyModal').modal('show');
            $('#updatePolicyBtn').data('id', id);
        });

        // Update policy
        $('#updatePolicyBtn').on('click', function() {
            var name = $('#editPolicySlug').val();
            var slug = name
                .toLowerCase()
                .trim()
                .replace(/[^\w\s-]/g, '')
                .replace(/\s+/g, '-')
                .replace(/-+/g, '-');
            
            var id = $('#updatePolicyBtn').data('id');
            // console.log(id , slug);
            $.ajax({
                url: '{{ route("update_policy") }}', // Ensure this route is defined in your application
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    slug: slug,
                    id: id
                },
                success: function(response) {
                    $('#editPolicyModal').modal('hide');
                    location.reload(); // Reload the page to see the updated policy
                },
                error: function(xhr) {
                    alert('An error occurred while updating the policy.');
                }
            });
        });

        // Delete button click
        $('.deletePolicyBtn').on('click', function() {
            var slug = $(this).data('slug');
            var id = $(this).data('id');
            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '{{ route("delete_policy") }}', // Ensure this route is defined in your application
                        method: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            slug: slug,
                            id: id
                        },
                        success: function(response) {
                            Swal.fire(
                                'Deleted!',
                                'Your policy has been deleted.',
                                'success'
                            );
                            location.reload(); // Reload the page to see the changes
                        },
                        error: function(xhr) {
                            alert('An error occurred while deleting the policy.');
                        }
                    });
                }
            });
        });
    });
</script>

@include('admin.include.footer')
