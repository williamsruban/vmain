{{-- <x-page-open title=" Legal Info | VNETINDIA  " description="" image="" url="https://vnetindia.com/" /> --}}
<x-page-open title=" Policies | VNETINDIA  " description="" image=""
    url="https://vnetindia.com/" />
<!-- changeable -->
@include('web.custom.custom-link')

<!-- changeable -->
@include('web.vnet.vnet-links')
@include('web.vnet.navbar')

<!-- main body area start -->
<style>
   @charset "UTF-8";
/*** START BS OVERRIDES ***/
.features {
  padding: 50px 0;
}
.features.light-brown {
  background-color: #faf8f5;
}
.features h2.section-title {
  color: #333333;
  font-size: 22px;
  margin: 0;
  text-align: center;
}
.features .v-tabs .v-tab-head a,
.features .v-tabs a.v-tab-head {
  color: #292929;
  cursor: pointer;
  display: block;
  padding: 15px 30px 15px 15px;
  border-right: 1px solid #33cc66;
  margin: 0;
  text-align: right;
  font: 20px "Raleway", "franklin-gothic-urw", "Helvectica Neue", helvetica, clean, sans-serif;
}
.features .v-tabs .v-tab-head a.active, .features .v-tabs .v-tab-head a:hover,
.features .v-tabs a.v-tab-head.active,
.features .v-tabs a.v-tab-head:hover {
  font-weight: bold;
  text-decoration: none;
}
.features .v-tabs .v-tab-head a {
  position: relative;
  display: block;
}
.features .v-tabs .v-tab-head a.active::after, .features .v-tabs .v-tab-head a.active::before {
  content: "";
  border-style: solid;
  border-width: 15px;
  position: absolute;
  right: 0;
  top: 15px;
  transform: rotate(90deg);
  -ms-transform: rotate(90deg);
  -webkit-transform: rotate(90deg);
  -o-transform: rotate(90deg);
  -moz-transform: rotate(90deg);
}
.features .v-tabs .v-tab-head a.active::before {
  border-color: #3fcf6e transparent transparent;
}
.features .v-tabs .v-tab-head a.active::after {
  margin-right: -1px;
  border-color: #faf8f5 transparent transparent;
}
.features .v-tabs a.v-tab-head {
  border: none;
  padding: 15px 0;
  text-align: left;
  position: relative;
}
.features .v-tabs a.v-tab-head:after {
  color: #e2dcd6;
  content: "";
  font-family: FontAwesome;
  position: absolute;
  right: 10px;
  top: 50%;
  transform: translateY(-50%);
  -webkit-transform: translateY(-50%);
  -moz-transform: translateY(-50%);
  -o-transform: translateY(-50%);
}
.features .v-tabs a.v-tab-head.active::after {
  color: #3c6;
  content: "";
}
.features .v-tabs .v-tab-pane {
  padding: 0 15px;
}
.features .v-tabs .v-tab-pane ul {
  list-style: outside none none;
  margin: 0;
  padding: 0;
}
.features .v-tabs .v-tab-pane ul li {
  border-bottom: 1px solid #e2dcd6;
  color: #292929;
  font-size: 16px;
  padding: 15px 0;
}
.features .v-tabs .v-tab-pane ul li i {
  color: #4c81b6;
  cursor: pointer;
  font-size: 14px;
}
.features .v-tabs .v-tab-pane .in {
  border-top: none;
  padding-top: 0;
}
.features .v-tabs .v-tab-pane .popover {
  border: 1px solid #014d7e !important;
  border-radius: 0;
  width: auto;
  margin: 10px 0 0 0;
  max-width: 276px;
  left: auto;
  box-shadow: none;
}
.features .v-tabs .v-tab-pane .popover.bottom .arrow {
  border-bottom-color: #014d7e;
}
.features .v-tabs .v-tab-pane .popover .popover-content {
  font-size: 14px;
  padding: 15px;
  text-align: center;
}

@media screen and (max-width: 768px) {
  .features.light-brown {
    border-top: 0 none;
  }
  .features h2.section-title {
    font-size: 32px;
  }
  .features .v-tabs .v-tab-pane .in {
    border-top: 1px solid #DDD;
    border-bottom: 2px solid #DDD;
  }
  .features .popover {
    margin: 10px 5% 0;
    max-width: none;
    width: 90%;
  }
    /* .v-tab-content {
        display: none;
    } */
    @media (max-width: 767px) {
        .v-tab-head {
            margin-bottom: 10px;
            text-align: left; /* Align to left on mobile */
        }
        .v-tab-pane {
            display: none !important;
        }


        /* Align the tab titles to the left */
        .v-tab-link {
            display: inline-block;
            width: 100%;
            text-align: left !important;
        }

        /* Show content when a tab is clicked */
        /* .v-tab-content {
            display: none !important;
        } */

        /* Show content of selected tab */
        .v-tab-content.active {
            display: block;
        }

        .col-sm-4 {
            margin-bottom: 20px; /* Spacing for responsiveness */
        }
    }
}
</style>
{{-- @dd($content->contents); --}}

<div class="light-brown features" id="features">
    <section class="container">
        <div class="row">
        </div>
        <div class="row v-tabs">
            <div class="col-sm-4">
                @foreach($allContent as $item)
                    <div class="v-tab-head">
                        <a class="v-tab-link {{ $loop->first ? 'active' : '' }}" 
                           data-target="#{{ Str::slug($item->slug) }}-tab">
                            {{ ucwords(str_replace('-', ' ', $item->slug)) }}
                        </a>
                    </div>
                    <!-- Responsive display of content below the tab link, hidden by default -->
                    <div class="v-tab-content d-sm-none container" id="{{ Str::slug($item->slug) }}">
                        <ul>
                            {!! $item->contents !!}
                        </ul>
                    </div>
                @endforeach
            </div>
            <div class="col-sm-8">
                @foreach($allContent as $item)
                    <div class="v-tab-pane">
                        <div id="{{ Str::slug($item->slug) }}-tab" class="collapse fade {{ $loop->first ? 'in' : '' }}">
                            <ul>
                                {!! $item->contents !!}
                            </ul>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
</div>

<!-- main body Ends start -->
<!-- changeable -->
@include('web.vnet.footer')
@include('web.vnet.vnet-script')

<!-- changeable ends -->
<script>
    $(document).ready(function() {
        // Handle tab switching
        $('body').on('click', '.v-tab-link', function(e) {
            e.preventDefault();

            // Get the target pane using data-target attribute
            var target = $($(this).data('target'));

            // Update the active state of the tabs
            $('.v-tab-link').removeClass('active');
            $(this).addClass('active');

            // Hide all tab panes first
            $('.v-tab-pane > div').removeClass('in').addClass('fade').hide();

            // Show the targeted tab pane
            target.removeClass('fade').addClass('in').show();

            // Responsive tab switching (for mobile)
            var targetId = $(this).data('target');
            var targetSelector = targetId.split('-tab')[0];
            var element = $( targetSelector);
            console.log(element);

            $('.v-tab-content').hide();  // Hide all content initially
            element.css('display', 'block !important');
            element.show();
        });

        // Ensure first tab is visible on page load
        $('.v-tab-link.active').trigger('click');
    });
</script>