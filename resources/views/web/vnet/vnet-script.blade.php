<!-- main body area stop -->
<script src="{{ asset('web/vnet/js/jquery.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous">
</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
<script src="https://unpkg.com/isotope-layout%403.0.6/dist/isotope.pkgd.min.js"></script>
<script src="{{ asset('web/vnet/js/isotope.js') }}"></script>
<script src="{{ asset('web/vnet/js/custom.js') }}"></script>
<script src="{{ asset('web/vnet/assets/js/jquery.js') }}"></script>
<script src="{{ asset('web/vnet/js/vnet-custom.js') }}"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.matchHeight/0.7.2/jquery.matchHeight-min.js"></script>
<script>
    AOS.init();
</script>
<script>
    function showHead(n) {
        var time = 6000;
        setTimeout(function() {
            var mn = $("#showx").data("show");
            var nn = $("#showx").data("next");

            if (n == 1) {
                $("#shh1").toggleClass("hide");
                $("#shh2").toggleClass("hide");
                $("#showx").attr("data-show", 2);
                $("#showx").attr("data-next", 3);
                $("#showx").toggleClass("nbg1").toggleClass("nbg2");
                setTimeout(showHead(2), time);
            }
            if (n == 2) {
                $("#shh2").toggleClass("hide");
                $("#shh3").toggleClass("hide");
                $("#showx").attr("data-show", 3);
                $("#showx").attr("data-next", 4);
                $("#showx").toggleClass("nbg2").toggleClass("nbg3");
                setTimeout(showHead(3), time);
            }
            if (n == 3) {
                $("#shh3").toggleClass("hide");
                $("#shh1").toggleClass("hide");
                $("#showx").attr("data-show", 1);
                $("#showx").attr("data-next", 2);
                $("#showx").toggleClass("nbg3").toggleClass("nbg1");
                setTimeout(showHead(1), time);
            }

        }, time);


    }

    jQuery(document).ready(function() {

        $(".planboxiZnm").click(
            function() {
                var hsX = $(this).data("link");
                var hsY = $(this).data("num");
                $('#actualPlanLink-' + hsY).attr("href", hsX);
            }
        );

        $(".planFilter").click(
            function() {
                var hsX = $(this).data("mid");
                var hsY = $(this).data("nid");
                $(hsY).css("display", "none");
                $(hsX).css("display", "inline-block");
            }
        );

        $(".planUnfilter").click(function() {
            var hsY = $(this).data("nid");
            $(hsY).css("display", "inline-block");
            $('.slick-next').html('>');
            $('.slick-prev').html('<');
        });



        $(".headlink").hover(
            function() {
                var hsX = $(this).data("target");
                $(hsX).css("display", "flex");
            },
            function() {
                var hsX = $(this).data("target");
                $(hsX).hide();
            });



        $(".helBtinm").hover(
            function() {
                var hsX = $(this).data("hvid");
                $(hsX).css("display", "inline-block");
            },
            function() {
                var hsX = $(this).data("hvid");
                $(hsX).hide();
            });

        $(".hvxbtn").hover(
            function() {
                var hsX = $(this).data("hvid");
                $(hsX).css("display", "block");
            },
            function() {
                var hsX = $(this).data("hvid");
                $(hsX).hide();
            });

        $(".hvxxbtn").hover(
            function() {
                var hsX = $(this).data("hvid");
                $(hsX).css("display", "block");
            },
            function() {
                var hsX = $(this).data("hvid");
                $(hsX).hide();
            });

        $(".hvxxxbtn").hover(
            function() {
                var hsX = $(this).data("hvid");
                $(hsX).css("display", "block");
            },
            function() {
                var hsX = $(this).data("hvid");
                $(hsX).hide();
            });

        $(".rsxbtn").hover(
            function() {
                var hsX = $(this).data("hvid");
                $(hsX).css("display", "block");
            },
            function() {
                var hsX = $(this).data("hvid");
                $(hsX).hide();
            });



        $(".headlinkx").click(
            function() {
                $('#headAllxs').css("display", "none");
                var hsX = $(this).data("target");
                $(hsX).css("display", "block");
            });

        $(".funlistn button").click(
            function() {
                var ttl = $(this).data("title");
                var img = $(this).data("img");
                var txt = $(this).data("text");
                $("#weoffimg").attr("class", img);
                $("#weofftitle").text(ttl);
                $("#weofftext").html(txt);
            });

        $(".funlistu button").click(
            function() {
                var ttl = $(this).data("title");
                var img = $(this).data("img");
                var txt = $(this).data("text");
                $("#weoffimgx").attr("class", img);
                $("#weofftitlex").text(ttl);
                $("#weofftextx").html(txt);
            });


    });
    jQuery(document).ready(function() {


        setTimeout(function() {
            $("#loader").hide();
        }, 3000);


        $(".jslink").click(function() {
            var url = $(this).data('href');
            window.location.href = url;

        });

        $(".newtablink").click(function() {
            var url = $(this).data('href');

            window.open(url, '_blank');
        });;

        $('.slick-next').html('>');
        $('.slick-prev').html('<');
    });

    function closeDesx() {
        var ix = document.getElementById("nimbuda");
        ix.style.display = 'none';
    }

    var currentScroll = 1;

    // function sPmenu() {
    //     var crolly = document.getElementById("crolly");
    //     var screenVisibleWidth = document.documentElement.clientWidth;
    //     var crollyWidth = crolly.scrollWidth;

    //     // Calculate the number of times to scroll
    //     var numScrolls = Math.ceil(crollyWidth / screenVisibleWidth);
    //     var scrollAmount = screenVisibleWidth - 125;

    //     // Scroll to the right if not at the end
    //     if (currentScroll < numScrolls) {
    //         crolly.scrollTo({
    //             left: currentScroll * scrollAmount,
    //             behavior: 'smooth'
    //         });
    //         currentScroll++;
    //     } else {
    //         // Reset to the beginning if at the end
    //         currentScroll = 1;
    //         crolly.scrollTo({
    //             left: 0,
    //             behavior: 'smooth'
    //         });
    //     }
    // }

    // $(document).ready(function() {
    //     var currentScroll = 0; // Start with 0 scroll
    //     var isAtEnd = false; // Flag to track if at the end

    //     function sPmenu() {
    //         var crolly = document.getElementById("crolly");
    //         var screenVisibleWidth = document.documentElement.clientWidth;
    //         var crollyWidth = crolly.scrollWidth;

    //         // Scroll amount based on screen size
    //         var scrollAmount;

    //         // Define breakpoints (adjust as per your design)
    //         if (screenVisibleWidth >= 1200) {
    //             // Extra large screens
    //             // scrollAmount = crollyWidth - screenVisibleWidth + 125;
    //             scrollAmount = crollyWidth - screenVisibleWidth + 125;
    //         } else if (screenVisibleWidth >= 992 && screenVisibleWidth < 1200) {
    //             // Large screens
    //             scrollAmount = crollyWidth - screenVisibleWidth;
    //         } else if (screenVisibleWidth >= 768 && screenVisibleWidth < 992) {
    //             // Medium screens
    //             scrollAmount = crollyWidth - screenVisibleWidth;
    //         } else {
    //             // Small screens, scroll smaller increments
    //             scrollAmount = screenVisibleWidth - 125;
    //         }

    //         // Scroll to the right if not at the end
    //         if (!isAtEnd) {
    //             crolly.scrollBy({
    //                 left: scrollAmount,
    //                 behavior: 'smooth'
    //             });
    //             isAtEnd = true;
    //         } else {
    //             // Reset to the beginning if at the end
    //             crolly.scrollTo({
    //                 left: 0,
    //                 behavior: 'smooth'
    //             });
    //             isAtEnd = false;
    //         }

    //         // Change the menu icon after reaching the end
    //         // var menuIcon = $('#menuIcon');
    //         // if (menuIcon.hasClass('fa-chevron-right')) {
    //         //     menuIcon.removeClass('fa-chevron-right').addClass('fa-chevron-left');
    //         // } else {
    //         //     menuIcon.removeClass('fa-chevron-left').addClass('fa-chevron-right');
    //         // }



    //         var menuIcon = $('#menuIcon');
    //         if (menuIcon.hasClass('fa-angles-right')) {
    //             menuIcon.removeClass('fa-angles-right').addClass('fa-angles-left');
    //         } else {
    //             menuIcon.removeClass('fa-angles-left').addClass('fa-angles-right');
    //         }
    //     }

    //     // Trigger the sPmenu() function when the button is clicked
    //     $('#addMenu').click(function() {
    //         sPmenu();
    //     });
    // });



    // $(document).ready(function() {
    //     var scrollIndex = 0; // Tracks the current index of the menu
    //     var isReverse = false; // Flag to check if the scroll is in reverse mode
    //     var menuIcon = $('#menuIcon');

    //     function sPmenu() {
    //         var crolly = document.getElementById("crolly");
    //         var menuItems = document.querySelectorAll(".headlink"); // Get all menu items
    //         var totalItems = menuItems.length;

    //         // Get the current scroll position and max scrollable width
    //         var currentScroll = crolly.scrollLeft;
    //         var maxScrollLeft = crolly.scrollWidth - crolly.clientWidth;

    //         // Scroll one by one if not at the end
    //         if (!isReverse && currentScroll < maxScrollLeft) {
    //             // Scroll forward one item
    //             scrollIndex = Math.min(scrollIndex + 1, totalItems -
    //                 1); // Increase index, but not beyond the last item
    //             menuItems[scrollIndex].scrollIntoView({
    //                 behavior: 'smooth',
    //                 block: 'nearest',
    //                 inline: 'start'
    //             });
    //         }
    //         // Check if the scroll is at the end
    //         else if (currentScroll >= maxScrollLeft) {
    //             isReverse = true; // Enable reverse scrolling when at the end
    //         }

    //         // Scroll backward (reverse) if it's at the end and reverse mode is enabled
    //         if (isReverse && currentScroll > 0) {
    //             // Scroll backward one item
    //             scrollIndex = Math.max(scrollIndex - 1, 0); // Decrease index, but not below the first item
    //             menuItems[scrollIndex].scrollIntoView({
    //                 behavior: 'smooth',
    //                 block: 'nearest',
    //                 inline: 'start'
    //             });
    //         }
    //         // Check if the scroll is at the start (to reset reverse mode)
    //         else if (currentScroll <= 0) {
    //             isReverse = false; // Reset to forward scrolling when at the beginning
    //         }

    //         // Update the icon based on direction
    //         if (isReverse) {
    //             menuIcon.removeClass('fa-angles-right').addClass('fa-angles-left');
    //         } else {
    //             menuIcon.removeClass('fa-angles-left').addClass('fa-angles-right');
    //         }
    //     }

    //     // Trigger the sPmenu() function when the button is clicked
    //     $('#addMenu').click(function() {
    //         sPmenu();
    //     });
    // });

    // $(document).ready(function() {
    //     var scrollIndex = 0; // Tracks the current index of the menu
    //     var isReverse = false; // Flag to check if the scroll is in reverse mode
    //     var menuIcon = $('#menuIcon');

    //     function sPmenu() {
    //         var crolly = document.getElementById("crolly");
    //         var menuItems = document.querySelectorAll(".headlink"); // Get all menu items
    //         var totalItems = menuItems.length;
    //         var itemWidth = 84.8; // Each menu item max-width is 82px

    //         // Get the current scroll position and max scrollable width
    //         var currentScroll = crolly.scrollLeft;
    //         var maxScrollLeft = crolly.scrollWidth - crolly.clientWidth;

    //         // Scroll one item at a time (by 82px)
    //         var scrollAmount = itemWidth;

    //         // Forward scroll logic
    //         if (!isReverse && currentScroll < maxScrollLeft) {
    //             // Scroll forward by one item width (82px)
    //             crolly.scrollBy({
    //                 left: scrollAmount,
    //                 behavior: 'smooth'
    //             });
    //         }
    //         // Check if the scroll is at the end
    //         else if (currentScroll >= maxScrollLeft) {
    //             isReverse = true; // Enable reverse scrolling when at the end
    //         }

    //         // Reverse scroll logic
    //         if (isReverse && currentScroll > 0) {
    //             // Scroll backward by one item width (82px)
    //             crolly.scrollBy({
    //                 left: -scrollAmount,
    //                 behavior: 'smooth'
    //             });
    //         }
    //         // Reset to forward scrolling if at the start
    //         else if (currentScroll <= 0) {
    //             isReverse = false; // Reset to forward scrolling
    //         }

    //         // Update the icon based on scroll direction
    //         if (isReverse) {
    //             menuIcon.removeClass('fa-angles-right').addClass('fa-angles-left');
    //         } else {
    //             menuIcon.removeClass('fa-angles-left').addClass('fa-angles-right');
    //         }
    //     }

    //     // Trigger the sPmenu() function when the button is clicked
    //     $('#addMenu').click(function() {
    //         sPmenu();
    //     });
    // });

    $(document).ready(function() {
        var scrollIndex = 0; // Tracks the current index of the menu
        var menuIcon = $('#menuIcon');
        var itemWidth = 84.9; // Each menu item max-width is 82px
        var crolly = document.getElementById("crolly");

        function sPmenu() {
            var currentScroll = crolly.scrollLeft;
            var maxScrollLeft = crolly.scrollWidth - crolly.clientWidth;

            // Scroll forward if not at the end
            if (currentScroll < maxScrollLeft) {
                crolly.scrollBy({
                    left: itemWidth,
                    behavior: 'smooth'
                });
            }

            // Update the icon if at the end
            // if (currentScroll + itemWidth >= maxScrollLeft) {
            //     menuIcon.removeClass('fa-angles-right').addClass('fa-angles-left');
            // }
        }

        function Prevmenu() {
            var currentScroll = crolly.scrollLeft;

            // Scroll backward if not at the start
            if (currentScroll > 0) {
                crolly.scrollBy({
                    left: -itemWidth,
                    behavior: 'smooth'
                });
            }

            // Update the icon if at the start
            // if (currentScroll - itemWidth <= 0) {
            //     menuIcon.removeClass('fa-angles-left').addClass('fa-angles-right');
            // }
        }

        // Trigger the sPmenu() function when the Next button is clicked
        $('#addMenu').click(function() {
            sPmenu();
        });

        // Trigger the Prevmenu() function when the Prev button is clicked
        $('#menuButtons').click(function() {
            Prevmenu();
        });
    });














    function sMmenu() {
        document.getElementById("crolly").scrollTo({
            left: 0,
            behavior: 'smooth'
        });
        $("#addMenu").show();
        $("#remMenu").hide();
    }

    function hideH(subx) {
        $(subx).css("display", "none");
        $('#headAllxs').css("display", "block");
    }

    function show(subx) {
        $(subx).css("display", "block");
    }

    function hide(subx) {
        $(subx).css("display", "none");
    }

    function toggle(subx) {
        $(subx).toggleClass("hide");
    }
</script>
<script type="text/javascript">
    $(".bgs5").click(function() {
        $("#widg").toggleClass("hide");
        $(".mi-x-circle1").toggleClass("hide");
        $(".mi-ic_fluent_comment_multiple_32_regular").toggleClass("hide");
    });

    $(document).ready(function() {
        $('.tab-a').click(function() {
            $(".tab").removeClass('tab-active');
            $(".tab[data-id='" + $(this).attr('data-id') + "']").addClass("tab-active");
            $(".tab-a").removeClass('active-a');
            $(this).parent().find(".tab-a").addClass('active-a');
        });
    });

    $('.toggle-acc').on('click', function(e) {

        var current = $(this);
        var currentParent = current.parents('li');
        var currentContent = currentParent.find('.content')
        var currentArrow = current.find('span');

        $('.content').not(currentContent).slideUp(350);
        $('.toggle-acc span').not(currentArrow).removeClass('rotate');

        currentArrow.toggleClass('rotate');
        currentContent.slideToggle(250);
    });
</script>
<script>
    // function serverLocationsBasedFunc() {
    //     let radio_country = $('.country_radio_btn:checked').data('country');
    //     let server_location_amount = $('input[name="' + radio_country + '"]').data('value');
    //     let i = 0;
    //     $('.dropdown-item').each(function() {
    //         const h1 = $(this).closest(".findServerLocs").find('.serverlocs[name="' + radio_country + '"]');
    //         const slCountry = $(h1).attr('name');
    //         const slper = $(h1).data('per');
    //         const slgrade = $(h1).data('grade');

    //         let final_text = '';
    //         let billingtext = $(this).data('billingtext');
    //         let amount = $(this).data('amount');
    //         let discount = $(this).data('billing_discount');
    //         let temp = 0,
    //         tempTot = amount;
    //         if (radio_country == slCountry) {
    //             if (slgrade == "upgrade") {
    //                 temp = (amount * slper) / 100;
    //                 tempTot = amount + temp;
    //             } else if (slgrade == "downgrade") {
    //                 temp = (amount * slper) / 100;
    //                 tempTot = amount - temp;
    //             }
    //         }

    //         let total_with_gst = tempTot + (tempTot * 0.18);
    //         if(discount){
    //             let discountAmount = (amount * discount) / 100;
    //             let discountedAmount = amount - discountAmount;
    //             tempTot = discountedAmount;
    //             final_text = '<div class="pricing-dropdown-billing-title"><span class="customtooltiptext"> Orignal Price: <span class="orignalstrikethroughprice" data-id="'+i+'" style="text-decoration: line-through !important; margin-left: 5px;">' + amount + '</span></span></div>'
    //         }
    //         tempTot = Math.round(tempTot);
    //         total_with_gst = Math.round(total_with_gst);
    //         final_text += '<div class="pricing-dropdown-title"><span class="d-block"> ' + billingtext + ' @ </span>';
    //         final_text += '<span class="d-inline-block price_amount" data-amount="' + amount + '" data-discount="'+discount+'">₹' + tempTot + '</span>';
    //         final_text += '</div>';
    //         if(discount){
    //             final_text += '<span class="price-save d-block mx-auto text-center" style =  "width: 50px; line-height: 10px; font-size: 10px;">Save '+ discount +' %</span>';
    //         }

    //         //final_text += '<div class="pricing-dropdown-billing-title"><span class="customtooltiptext"> With GST ₹' + total_with_gst + '</span></div>';

    //         $(this).html(final_text);
    //         // i = (i + 1) % 6;
    //         i++;
    //         if(i == 4){
    //             i = 0;
    //         }
    //         console.log('i',i);
    //     });
    // }
    var slug = @json($slug ?? null);

    function serverLocationsBasedFunc() {
        $('.pricing-web').each(function() {
            let radio_country = $('.country_radio_btn:checked').data('country');
            let server_location_amount = $('input[name="' + radio_country + '"]').data('value');
            let i = 0;
            $(this).find('.dropdown-item').each(function() {
                const h1 = $(this).closest(".findServerLocs").find('.serverlocs[name="' + radio_country + '"]');
                const slCountry = $(h1).attr('name');
                const slper = $(h1).data('per');
                const slgrade = $(h1).data('grade');

                let final_text = '';
                // let billingtext = $(this).data('billingtext');
                let monthtext = $(this).data('billingtext');
                let plan_type = $(this).data('plan_type');
                let percentage = $(this).data('pr');
                // let months = parseInt($(this).data('billingtext'));
                let months = '';
                let billingtext = '';
                if (monthtext.includes("Years")) {
                    months = monthtext;
                    billingtext = monthtext
                } else {
                    months = parseInt(monthtext);
                    billingtext = months >= 12 ? `${Math.floor(months / 12)} Year${months >= 24 ? 's' : ''}` : `${months} Months`;
                }


                // console.log(billingtext);
                // console.log("Billing Text", monthtext);
                let type = $(this).data('type');
                let pr = $(this).data('pr')
                let amount = $(this).data('amount');
                // console.log($(this));
                let discount = $(this).data('billing_discount');
                let temp = 0,
                tempTot = amount;
                // if(plan_type === 'upgrade') {
                //     tempTot += (tempTot * (percentage / 100)); 
                // }else if(plan_type === 'downgrade'){
                //     tempTot -= (tempTot * (percentage / 100));
                // }else{
                //     tempTot = amount;
                // }
                if (radio_country == slCountry) {
                    if (slgrade == "upgrade") {
                        temp = (amount * slper) / 100;
                        tempTot = amount + temp;
                    } else if (slgrade == "downgrade") {
                        temp = (amount * slper) / 100;
                        tempTot = amount - temp;
                    }
                }

                let total_with_gst = tempTot + (tempTot * 0.18);
                if (discount) {
                    let discountAmount = (amount * discount) / 100;
                    let discountedAmount = amount - discountAmount;
                    tempTot = discountedAmount;
                    final_text =
                        '<div class="pricing-dropdown-billing-title"><span class="customtooltiptext"> Orignal Price: <span class="orignalstrikethroughprice" data-id="' +
                        i + '" style="text-decoration: line-through !important; margin-left: 5px;">' +
                        amount + '</span></span></div>'
                }
                tempTot = Math.round(tempTot);
                total_with_gst = Math.round(total_with_gst);
                final_text += '<div class="pricing-dropdown-title"><span class="d-block"> ' + billingtext + ' @ </span>';
                final_text += '<span class="d-inline-block price_amount" data-month="' + billingtext +
                    '" data-pr="' + pr + '" data-plan_type="' + type + '"  data-discount="' + discount + '">₹' + tempTot + '</span>';
                final_text += '</div>';
                if (discount) {
                    final_text +=
                        '<span class="price-save d-block mx-auto text-center" style =  "width: 50px; line-height: 10px; font-size: 10px;">Save ' +
                        discount + ' %</span>';
                }

                //             if (slug.includes("vps")) {
                //                 let months = billingtext.match(/(\d+)\s*month/i);
                //                 let numberOfMonths = months[1];
                //                 if (numberOfMonths !== '1') {
                //                     final_text +=
                //                         `<span style="font-size:14px;" class="vpsmonthsdisplay"
                //     data-id="${i}"
                //     data-amount="${tempTot}"
                //     data-month="${billingtext}"
                // >
                //     Per Months @ ₹${parseInt(tempTot/numberOfMonths)}
                // </span>`;
                //                 }

                //             }
                if (slug.includes("vps")) {
                    let monthsMatch = billingtext.match(/(\d+)\s*month/i);
                    let yearsMatch = billingtext.match(/(\d+)\s*year/i);

                    if (monthsMatch) {
                        let numberOfMonths = parseInt(monthsMatch[1]);
                        if (numberOfMonths !== 1) {
                            final_text += `<span style="font-size:14px;" class="vpsmonthsdisplay"
                        data-id="${i}"
                        data-amount="${tempTot}"
                        data-month="${billingtext}"
                    >
                        Per Month @ ₹${parseInt(tempTot / numberOfMonths)}
                    </span>`;
                        }
                    } else if (yearsMatch) {
                        let numberOfYears = parseInt(yearsMatch[1]);
                        final_text += `<span style="font-size:14px;" class="vpsmonthsdisplay"
                    data-id="${i}"
                    data-amount="${tempTot}"
                    data-month="${billingtext}"
                >
                    Per Month @ ₹${parseInt(tempTot / (numberOfYears * 12))}
                </span>`;
                    }
                }


                $(this).html(final_text);
                i++;
                if (i == 4) {
                    i = 0;
                }
            });
        });
    }


    $(document).ready(function() {
        let slug = $('#webhostingplan').val();
        if (slug === 'webhostingplan') {
            serverLocationsBasedFunc();
        } else {
            setTimeout(function() {
                serverLocationsBasedFunc();
            }, 3000);
        }
    });

    $('.country_radio_btn').click(function() {
        serverLocationsBasedFunc();
    });
</script>
<script>
    $(document).ready(function() {
        $('.match-height-item').matchHeight();
    });
    $(document).ready(function() {
        $(".dropdown-toggle").click(function() {
            $(this).siblings(".dropdown-menu").slideToggle();
        });
        $(".dropdown-item").click(function() {
            var selectedItem = $(this).clone();
            $(this).closest(".dropdown").find(".dropdown-toggle").html(selectedItem);
            $(".dropdown-menu").hide();
        });
    });
</script>
<script>
    var coll = document.getElementsByClassName("explore_more_collaps");
    var i;

    for (i = 0; i < coll.length; i++) {
        coll[i].addEventListener("click", function() {
            this.classList.toggle("active");
            var content = this.nextElementSibling;
            if (content.style.maxHeight) {
                content.style.maxHeight = null;
            } else {
                content.style.maxHeight = content.scrollHeight + "px";
            }
        });
    }
    // jQuery('.subpage-readmore-btn').click(function(e) {
    //     e.preventDefault();
    //     jQuery('.subpage-exp-content').slideToggle('slow');
    //     jQuery('.subpage-readmore-btn').each(function() {
    //         var $button = jQuery(this);
    //         $button.text($button.text() == 'View Less' ? 'View More' : 'View Less');
    //     });
    // });

    jQuery('.subpage_explore').click(function(e) {
        e.preventDefault();
        var $exploreContent = jQuery(this).closest('.ptable-body').find('.explore-more-content');
        $exploreContent.slideToggle('slow');
        jQuery(this).each(function() {
            var $button = jQuery(this);
            // $button.text($button.text() == 'Explore Less' ? 'Explore More' : 'Explore Less');
        });
    });

    $(document).ready(function() {
        $(".explore_more").click(function() {
            $(this).closest('.ds-pricing-main').find(".box").animate({
                width: "toggle"
            });
        });
    });

    $(".vps_hosting .dropdown-toggle").click(function() {
        $(".vps_hosting .dropdown-item").removeClass("active");
    });
</script>
</body>

</html>
