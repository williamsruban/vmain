<x-page-open title=" FAQ | VNETINDIA  " description="" image="" url="https://vnetindia.com/" />
<!-- changeable -->
@include('web.custom.custom-link')

<!-- changeable -->
@include('web.vnet.vnet-links')
@include('web.vnet.navbar')
<!-- main body area start -->
<div class="container">
    <div class="text-center mt-3"><h1><b>FAQ</b></h1></div>
    @foreach ($faqs as $key => $faq)
    @if ($key !== "")
        <h4>{{ $key }}</h4>
        <div class="accordion" id="accordion_{{$key}}">
            @foreach ($faq as $index => $item)
                <div class="accordion-item">
                    <h2 class="accordion-header" id="heading_{{$key}}_{{$index}}">
                        <button class="accordion-button p-3 collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse_{{$key}}_{{$item['id']}}" aria-expanded="false" aria-controls="collapse_{{$key}}_{{$item['id']}}">
                            {{$item['question']}}
                        </button>
                    </h2>
                    <div id="collapse_{{$key}}_{{$item['id']}}" class="accordion-collapse collapse" aria-labelledby="heading_{{$key}}_{{$index}}" data-bs-parent="#accordion_{{$key}}">
                        <div class="accordion-body p-3">
                            {!!$item['answer']!!}
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endforeach

</div>
<!-- main body Ends start -->
<!-- changeable -->
@include('web.vnet.footer')
@include('web.vnet.vnet-script')

<!-- changeable ends -->
