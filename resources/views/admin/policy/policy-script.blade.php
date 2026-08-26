<script>
    let editorInstance;

    ClassicEditor
        .create(document.querySelector('#editor'), {
            toolbar: [
                'heading',
                'bold', 'italic', 'link', '|',
                'bulletedList', 'numberedList', '|',
                'indent', 'outdent', '|',
                'blockQuote', 'insertTable', 'imageUpload', 'mediaEmbed'
            ],

            image: {
                toolbar: ['imageTextAlternative', 'imageStyle:full', 'imageStyle:side'],
                upload: {

                    url: '/upload-image'
                }
            },

            placeholder: 'Start typing here...',
            height: 300
        })
        .then(editor => {
            editorInstance = editor;
        })
        .catch(error => {
            console.error(error);
        });

    $(document).ready(function() {
        $("#policycontentForm").submit(function(e) {
            e.preventDefault();


            var editorContent = editorInstance.getData();


            var formData = new FormData();
            formData.append('content', editorContent);
            formData.append('slug', '{{ $slug }}');


            var csrfToken = $('meta[name="csrf-token"]').attr('content');
            formData.append('_token', csrfToken);


            var pdfFile = $('#uploadpdf')[0].files[0];
            if (pdfFile) {
                formData.append('uploadpdf', pdfFile);
            }


            $.ajax({
                url: '{{ route('add_page_content') }}',
                type: 'POST',
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                    console.log('Data stored successfully:', response);
                    Swal.fire('Success', 'Content added successfully!', 'success');


                    if (response.data.file) {
                        var fileUrl = '{{ asset('web/pdf/') }}/' + response.data.file;
                        var fileName = response.data
                            .file;


                        $('#currentpdf').html('Current Upload PDF File Is : <a href="' +
                            fileUrl + '" target="_blank">' + fileName + '</a>' +
                            '<button class="btn btn-danger" id="deletepolicyfile" data-slug="{{ $slug }}"><i class="fa fa-trash"></i></button>'
                        );
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Error storing data:', error);
                    Swal.fire('Error', 'Failed to add content!', 'error');
                }
            });
        });

        $('#deletepolicyfile').on('click', function(e) {
            var slug = $(this).data('slug');
            e.preventDefault();
            $.ajax({
                url: '/admin/policy/delete-file', // Set this to your delete route URL
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    slug: slug
                },
                success: function(response) {
                    if (response.success) {
                        $('#deletepolicyfile').addClass('d-none');
                        $('#currentpdf').html('Current Upload PDF File Is :');
                    } else {
                        alert('Failed to delete file');
                    }
                },
                error: function() {
                    alert('An error occurred');
                }
            });
        });
    });
</script>
