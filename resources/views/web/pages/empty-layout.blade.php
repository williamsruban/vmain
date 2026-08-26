<?php

use App\Http\Controllers\StaticController;
use App\Models\WebhostingFeature;
use Illuminate\Support\Facades\Route;
$name = Route::currentRouteName();
$route_slug = Route::getFacadeRoot()->current()->uri();

$features = StaticController::fetchAllContent(new WebhostingFeature(),'FEATURE');
$supports = StaticController::fetchAllContent(new WebhostingFeature(),'SUPPORT');
$includes = StaticController::fetchAllContent(new WebhostingFeature(),'INCLUDE');
$anytimes = StaticController::fetchAllContent(new WebhostingFeature(),'ANYTIME');
$faqs = StaticController::fetchFaqs('WEB');

?>
<x-page-open />

<!-- changeable -->


<!-- changeable -->
@include('web.vnet.vnet-links')
@include('web.vnet.navbar')




@include('web.vnet.footer')

<!-- changeable -->

<!-- changeable ends -->

@include('web.vnet.vnet-script')