<?php
 $data = App\Models\Settings::all();
//  dd($data);
?>

<!doctype html>
<html lang="en">

<head>
    {{-- <link rel="stylesheet shortcut icon" type="image/x-icon" href="{{asset('web/vnet/images/1676557317.ico')}}"> --}}
    <link rel="icon" type="image/x-icon" href="{{asset('web/images/rel_jcon.png')}}">
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>{{$title}}</title>
    <meta name="title" content="{{$title}}">
    <!-- Google Tag Manager -->
    {{-- <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
    new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
    j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
    'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
    })(window,document,'script','dataLayer','GTM-TCQ9N722');</script> --}}
    <!-- End Google Tag Manager -->

    {{-- <script async src="https://www.googletagmanager.com/gtag/js?id=GTM-TCQ9N722"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());

        gtag('config', 'GTM-TCQ9N722');
    </script> --}}
    {!! $data[0]->value !!}
    {!! $data[1]->value !!}
    {{-- {!! $data[2]->value !!} --}}

    <!-- description -->
    <meta name="description" content="{{$description ?? ""}}">
    <meta property="og:title" content="{{$title}}">
    <meta property="og:description" content="{{$description ?? ""}}">
    <meta property="og:image" content="{{ $image ?? "" }}">
    <meta property="og:url" content=" {{ $url ?? "" }} ">
    <meta property="og:type" content="website">
</head>

<body>
    <!-- Google Tag Manager (noscript) -->
<noscript>
    <iframe src="https://www.googletagmanager.com/ns.html?id=GTM-TCQ9N722"
    height="0" width="0" style="display:none;visibility:hidden"></iframe>
</noscript>
    <!-- End Google Tag Manager (noscript) -->
</body>
</html>