
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://kit.fontawesome.com/a076d05399.js"></script>
<script src="{{asset('web/component/js/slick.min.js')}}"></script>
<!-- script 1 -->
<script>
    $(document).ready(function () {
        $('.banner-slider-1').slick({
            infinite: true,
            slidesToShow: 1,
            slidesToScroll: 1,
            dots: true,
            arrows: false
        });
    });
</script>

<!-- script 2 -->


<script>
    $(document).ready(function () {
        $('#banner-main-2').slick({
            infinte: true,
            slidestoscroll: 1,
            slidestoshow: 1,
            autoplay: true,
            autoplayspeed: 2000,
            arrows: false,
            dots: true,
        });
    });
</script>

<!-- script 3 -->

<script>
    $(document).ready(function () {
        $('.banner-slider').slick({
            Infinite: true,
            slidestoshow: 1,
            slidestoscroll: 1,
            arrows: false,
            dots: true,
        });
    });
</script>

<!-- script 4 -->
<script>
    $('.banner_slider').slick({
        infinite: true,
        slidesToShow: 1,
        slidesToScroll: 1,
        autoplay: true,
        speed: 2000,
        arrows: false,
        autoplaySpeed:true,
        fade: true,
    });
</script>
<!-- script 5 -->

<script>
    $('.banner-slider-5').slick({
        dots: true,
        infinite: true,
        arrows: true,
        speed: 300,
        slidesToShow: 1,
        // autoplay: true,

        responsive: [
            {
                breakpoint: 1024,
                settings: {
                    slidesToShow: 1,
                    infinite: true,
                    dots: true
                }
            },
            {
                breakpoint: 1040,
                settings: {
                    slidesToShow: 1,
                    slidesToScroll: 1,
                }
            },
            {
                breakpoint: 991,
                settings: {
                    slidesToShow: 1,
                    slidesToScroll: 1,
                }
            },
            {
                breakpoint: 480,
                settings: {
                    slidesToShow: 1,
                    slidesToScroll: 1
                }
            }

        ]
    });
</script>
