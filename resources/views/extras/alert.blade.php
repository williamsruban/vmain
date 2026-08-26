{{-- success question --}}
@if(Session::has('success'))
    <script>
        Swal.fire({
            icon: 'success',
            text: "{{Session::pull('success')}}",
        })
    </script>
@endif

{{-- error question --}}
@if(Session::has('error'))
    <script>
        Swal.fire({
            icon: 'error',
            text: "{{Session::pull('error')}}",
        })
    </script>
@endif

{{-- info question --}}
@if(Session::has('info'))
    <script>
        Swal.fire({
            icon: 'success',
            text: "{{Session::pull('info')}}",
        })
    </script>
@endif

{{-- alert question --}}
@if(Session::has('question'))
    <script>
        Swal.fire({
            icon: 'question',
            text: "{{Session::pull('question')}}",
        })
    </script>
@endif