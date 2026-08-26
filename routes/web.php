<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VpsController;
use App\Http\Controllers\WebController;
use App\Http\Controllers\TestController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CloudController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\HomepageController;
use App\Http\Controllers\ResellerController;
use App\Http\Controllers\DedicatedController;
use App\Http\Controllers\WebHostingController;
use App\Http\Controllers\SharedHostingController;
use App\Http\Controllers\PrivatehostingController;
use App\Http\Controllers\StaticController;
use App\Http\Controllers\ComparePlansController;
use App\Http\Controllers\DomainnameController;
use App\Http\Controllers\MailServerController;
use App\Http\Controllers\SSLController;
use App\Http\Controllers\SectionController;
use App\Http\Controllers\NewWebHostingController;
use App\Http\Controllers\PlanController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\OffersController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\MainmenupageController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\PolicyController;
use App\Models\MainmenuFeature;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', [WebController::class, 'index']);
Route::get("/plan/{query}", [WebController::class, "searchPlan"])->name('search');
Route::get('/sitemap.xml', [WebController::class, 'sitemapindex']);
Route::get('/best-hosting-india', [LandingController::class, 'index']);

// <=========================== WEBPAGE ROUTE ============================>
Route::get('{slug}', [WebController::class, 'dynamicRoute']);
Route::get('{slug}/space-wise', [WebController::class, 'spaceWise'])->name('space-wise-reseller');
Route::get('{slug}/domain-wise', [WebController::class, 'domainWise'])->name('domain-wise-reseller');
Route::get('{slug}/unlimited', [WebController::class, 'unlimitedWise'])->name('unlimited-wise-reseller');
Route::get('{slug}/panel-wise', [WebController::class, 'panelWise'])->name('panel-wise-reseller');
// Route::get('menu/{slug}', [WebController::class, 'menuroutes']);
//Installer Plugins
Route::group(['prefix' => '/company'], function () {
    Route::get('why-vnet', [WebController::class, 'whyvnet']);
    Route::get('about-us', [WebController::class, 'aboutus']);

    Route::get('policies', [WebController::class, 'legalinfo']);
    Route::get('contact-us', [WebController::class, 'contactus']);
    Route::get('contact-us-form', [WebController::class, 'contactusform']);
    Route::post('contact-us-form', [WebController::class, 'contactusformsubmit'])->name('submitcontact');

    Route::get('partner', [WebController::class, 'partner']);

    Route::get('refer-and-earn', [WebController::class, 'refer_earn']);

    Route::get('faq', [WebController::class, 'faq']);

    Route::get('reseller', [WebController::class, 'reseller']);
    Route::get('blog-faq', [WebController::class, 'blogfaq']);
    Route::get('affiliate', [WebController::class, 'affiliate']);
    Route::get('offers', [WebController::class, 'offers']);
    Route::get('data-center', [WebController::class, 'data_center']);
    // Route::get('sitemap',[WebController::class, 'sitemap']);
    Route::get('web-hosting', [WebController::class, 'webhosting']);
    Route::get('shared-hosting', [WebController::class, 'sharedhosting']);
    Route::get('reseller-hosting', [WebController::class, 'resellerhosting']);
    Route::get('vps-hosting', [WebController::class, 'vpshosting']);
    Route::get('dedicated-server', [WebController::class, 'dedicatedserver']);
    Route::get('cloud-hosting', [WebController::class, 'cloudhosting']);
    Route::get('private-server', [WebController::class, 'privateserver']);
    Route::get('database-hosting', [WebController::class, 'databasehosting']);
    Route::get('Application-Hosting', [WebController::class, 'applicationhosting']);
    Route::get('Advanced-Hosting', [WebController::class, 'advancedhosting']);
    Route::get('Developers-Hosting', [WebController::class, 'devloperhosting']);
    Route::get('SSL-Certificate', [WebController::class, 'sslcertificate']);
    Route::get('Email-server', [WebController::class, 'emailserver']);
    Route::get('Backup-server', [WebController::class, 'backupserver']);
    Route::get('Storage-server', [WebController::class, 'storageserver']);
    Route::get('WP-CMS-server', [WebController::class, 'wpcmsserver']);
    Route::get('Ecommerce-server', [WebController::class, 'ecommerceserver']);
    Route::get('Media-cdn', [WebController::class, 'mediacdn']);
    Route::get('Vnet-Cloud', [WebController::class, 'vnetcloud']);
    Route::get('Business-Hosting', [WebController::class, 'businesshosting']);
    Route::get('Enterprise-Hosting', [WebController::class, 'enterprisehosting']);
    Route::get('Cloud-Brands', [WebController::class, 'cloudbrands']);
});
// <=========================== WEBPAGE ROUTE END =========================>

// <=========================== Installer Plugins =========================>
Route::group(['prefix' => '/plugin'], function () {
    Route::get('install-alluser-mailing-pref', [LoginController::class, 'install_mailing_pref_alluser']);
});

// <=============================== ADMIN ==============================>
Route::group(['prefix' => '/admin'], function () {
    Route::get('logout', [LoginController::class, 'logout']);
    Route::get('login', [LoginController::class, 'index']);
    Route::post('login', [LoginController::class, 'login']);
    Route::get('dashboard', [AdminController::class, 'index']);
    Route::get('faqs-edit', [AdminController::class, 'faqs']);
    Route::post('add-faq', [AdminController::class, 'addFaq']);
    Route::post('edit-faq', [AdminController::class, 'editFaq']);
    Route::get('delete-faq/{id}', [AdminController::class, 'deleteFaq']);
    Route::post('storeFAQSortOrder', [AdminController::class, 'storeFAQSortOrder'])->name('store-faq-sort-order');

    Route::post('update-about-heading', [CloudController::class, 'update_about_heading']);
    // <========================= PASSWORD RESET ========================>
    Route::post('verify-email', [LoginController::class, 'verifyEmail']);
    Route::get('verify-mail-reset-token/{id}', [LoginController::class, 'verifyResetToken']);
    Route::get("offers", [OffersController::class, "index"])->name("offers");
    Route::post('storeOfferSortOrder', [OffersController::class, 'storeOfferSortOrder'])->name('store-offer-sort-order');
    // Route::get("offer/add", [OffersController::class, "create"])->name("create-offer");
    Route::post("offer/add", [OffersController::class, "store"])->name("add-offer");
    Route::get('offer/delete-offer/{id}', [OffersController::class, 'deleteOffer']);
    Route::get('offer/delete-feature/{id}', [OffersController::class, 'FeatureDelete']);
    // SEO
    Route::post('offer/add-seo-card', [OffersController::class, 'add_seo_card']);
    Route::get("sitemap", [SitemapController::class, "index"])->name("sitemap");

    Route::post('storeSitemapSortOrder', [SitemapController::class, 'storeSitemapSortOrder'])->name('store-sitemap-sort-order');
    // Route::get("sitemap/add", [SitemapController::class, "create"])->name("create-sitemap");
    Route::post("sitemap/add", [SitemapController::class, "store"])->name("add-sitemap");
    Route::get('sitemap/delete-sitemap/{id}', [SitemapController::class, 'deleteSitemap']);

    //contact us
    Route::get('contactus', [NewsletterController::class, 'index'])->name('contactus');
});

// <=========================== Footer newsletter =========================>
Route::post('/addSubscription', [NewsletterController::class, 'addSubscription'])->name('addSubscription');

// <---------------ADMIN HOMEPAGE---------------->
Route::group(['prefix' => '/admin/homepage'], function () {
    Route::get('edit', [HomepageController::class, 'index']);
    // Slider
    Route::post('slider', [HomepageController::class, 'addSlider']);
    Route::post('add-slider-list', [HomepageController::class, 'add_slider_card_list']);
    Route::get('delete-slider-list/{id}', [HomepageController::class, 'delete_slider_list']);
    Route::get('delete-slider/{id}/{slug}', [HomepageController::class, 'delete_slider']);
    Route::post('editslider/{id}', [HomepageController::class, 'edit_slider']);
    // Product
    Route::post('update-product-heading', [HomepageController::class, 'update_product_heading']);
    Route::post('add-product', [HomepageController::class, 'add_product']);
    // Offer
    Route::post('update-offer-heading', [HomepageController::class, 'update_offer_heading']);
    Route::post('add-offer-card', [HomepageController::class, 'add_offer_card']);
    // Why Us
    Route::post('update-whyus-heading', [HomepageController::class, 'update_whyus_heading']);
    Route::post('add-whyus-card', [HomepageController::class, 'add_whyus_card']);
    // Cpanel
    Route::post('update-techspec-heading', [HomepageController::class, 'update_techspec_heading']);
    Route::post('add-techspec-card', [HomepageController::class, 'add_techspec_card']);
    // Different
    Route::post('update-different-heading', [HomepageController::class, 'update_different_heading']);
    Route::post('add-different-card', [HomepageController::class, 'add_different_card']);
    // Make Money
    Route::post('update-money-heading', [HomepageController::class, 'update_money_heading']);
    Route::post('add-money-card', [HomepageController::class, 'add_money_card']);
    Route::post('add-money-list', [HomepageController::class, 'add_money_card_list']);
    Route::get('delete-money/{id}', [HomepageController::class, 'delete_money']);
    Route::get('delete-money-list/{id}', [HomepageController::class, 'delete_money_list']);
    // Best
    Route::post('update-addon-heading', [HomepageController::class, 'update_addon_heading']);
    Route::post('add-addon-card', [HomepageController::class, 'add_addon_card']);
    // Success
    Route::post('update-success-heading', [HomepageController::class, 'update_success_heading']);
    Route::post('add-success-card', [HomepageController::class, 'add_success_card']);
    // Migration
    Route::post('add-migration-card', [HomepageController::class, 'add_migration_card']);
    // MigrateUs
    Route::post('update-migrateus-heading', [HomepageController::class, 'update_migrateus_heading']);
    Route::post('add-migrateus-card', [HomepageController::class, 'add_migratus_card']);
    Route::post('add-migrateus-list', [HomepageController::class, 'add_migratus_card_list']);
    Route::get('delete-migrateus/{id}', [HomepageController::class, 'delete_migrateus']);
    Route::get('delete-migrateus-list/{id}', [HomepageController::class, 'delete_migrateus_list']);

    Route::post('migrateslider', [HomepageController::class, 'migSlider']);
    Route::post('editslider/{id}', [HomepageController::class, 'edit_slider']);
    Route::get('delete-slider/{id}', [HomepageController::class, 'delete_slider']);
    // Advantage
    Route::post('update-advantage-heading', [HomepageController::class, 'update_advantage_heading']);
    Route::post('add-advantage-card', [HomepageController::class, 'add_advantage_card']);
    // Promise
    Route::post('update-promise-heading', [HomepageController::class, 'update_promise_heading']);
    Route::post('add-promise-card', [HomepageController::class, 'add_promise_card']);
    // Client say
    Route::post('update-testimonial-heading', [HomepageController::class, 'update_testimonial_heading']);
    Route::post('add-testimonial-card', [HomepageController::class, 'add_testimonial_card']);
    // GeneralFAQ
    Route::post('update-generalfaq-heading', [HomepageController::class, 'update_generalfaq_heading']);
    Route::post('add-generalfaq-card', [HomepageController::class, 'add_generalfaq_card'])->name('genral_faq_update');
    // ReguardFAQ
    Route::post('update-reguardfaq-heading', [HomepageController::class, 'update_reguardfaq_heading']);
    Route::post('add-reguardfaq-card', [HomepageController::class, 'add_reguardfaq_card']);
    // SupportFAQ
    Route::post('update-supportfaq-heading', [HomepageController::class, 'update_supportfaq_heading']);
    Route::post('add-supportfaq-card', [HomepageController::class, 'add_supportfaq_card']);
    // Backup
    Route::post('update-backup-heading', [HomepageController::class, 'update_backup_heading']);
    Route::post('add-backup', [HomepageController::class, 'add_backup']);
    // Global Rate
    Route::post('add-global-card', [HomepageController::class, 'add_global_card']);
    // DELETE
    Route::get('delete-feature/{id}', [HomepageController::class, 'FeatureDelete']);
    Route::get('delete-image-feature/{id}', [HomepageController::class, 'ImageFeatureDelete']);

    // SEO
    Route::post('add-seo-card', [HomepageController::class, 'add_seo_card']);

    Route::post('update-anytime-heading', [HomepageController::class, 'update_anytime_heading']);
    Route::post('add-vnet-card', [HomepageController::class, 'add_vnet_card']);
    Route::post('add-anytime-card', [HomepageController::class, 'add_anytime_card']);

    // order section
    Route::post('sections/store-sectiondata-order', [HomepageController::class, 'storesectiondataOrder'])->name('sections.store-homesecdata-order');
    Route::post('sections/store-sliderdata-order', [HomepageController::class, 'storesliderdataOrder'])->name('sections.store-sliderdata-order');
    Route::post('sections/store-moneydata-order', [HomepageController::class, 'storemoneydataOrder'])->name('sections.store-moneydata-order');
    Route::post('sections/store-migratedata-order', [HomepageController::class, 'storemigratedataOrder'])->name('sections.store-migratedata-order');
});
// <-----------------ADMIN Setting--------------->
Route::group(['prefix' => '/admin/setting'], function () {
    Route::get('/', [SettingController::class, 'settings']);
    Route::post('/addSetting', [SettingController::class, 'updateSettings']);
});

// <-----------------ADMIN Main menu page--------------->
Route::group(['prefix' => '/admin/mainmenu'], function () {
    Route::get('/', [MainmenupageController::class, 'index']);
    Route::any('edit/{slug}', [MainmenupageController::class, 'edit']);
    //delete card
    Route::get('delete-feature/{id}/{slug}', [MainmenupageController::class, 'FeatureDelete']);
    //seo
    Route::post('add-seo-card', [MainmenupageController::class, 'add_seo_card']);

    //plan
    Route::post('add-plan-card', [MainmenupageController::class, 'add_plan_card']);
    Route::post('delete-plan', [MainmenupageController::class, 'delete_plan']);

    // Add Benefits
    Route::post('add-benefits-card', [MainmenupageController::class, 'add_benefits_card']);
    Route::get('delete-benefits-plan/{id}/{slug}', [MainmenupageController::class, 'delete_benefits']);

    // Add Domain List Card

    Route::post('add-domain-list-card', [MainmenupageController::class, 'add_domain_list_card']);
    Route::get('delete_domain_list_Card/{id}/{slug}', [MainmenupageController::class, 'delete_benefits']);


    // Slider
    Route::post('add-slider', [MainmenupageController::class, 'addSlider']);
    Route::get('delete-slider/{id}/{slug}', [WebHostingController::class, 'delete_slider']);
    Route::post('add-slider-list', [MainmenupageController::class, 'add_slider_card_list']);
    //webosting
    Route::post('add-webhpsting-card', [MainmenupageController::class, 'add_webhosting_card']);
    //explor more
    Route::post('add-explore-card', [MainmenupageController::class, 'add_explore_card']);
    //perfact start
    Route::post('add-start-card', [MainmenupageController::class, 'add_start_card']);
    //about card
    Route::post('add-about-card', [MainmenupageController::class, 'add_about_card']);
    Route::post('update-about-heading', [MainmenupageController::class, 'update_about_heading']);
    //What Are You Getting
    Route::post('add-anytime-card', [MainmenupageController::class, 'add_anytime_card']);
    Route::post('update-anytime-heading', [MainmenupageController::class, 'update_anytime_heading']);
    Route::post('sections/store-sectiondata-order', [MainmenupageController::class, 'storesectiondataOrder'])->name('menusections.store-data-order');
    // Our Clients
    Route::post('add-testimonial-card', [MainmenupageController::class, 'add_testimonial_card']);
    Route::get('delete-image-feature/{id}', [MainmenupageController::class, 'ImageFeatureDelete']);

    // Why Vnet
    Route::post('add-why-vnet-card', [MainmenupageController::class, 'add_vnet_card']);
    Route::get('delete-why-vnet-feature/{id}', [MainmenupageController::class, 'delete_vnet_list_Card']);
});

// <-----------------Domain Names-------------------->
Route::group(['prefix' => '/admin/domain-names'], function () {
    Route::get('list', [DomainnameController::class, 'index']);
    Route::any('edit/{slug}', [DomainnameController::class, 'edit']);

    // Slider
    Route::post('add-slider', [DomainnameController::class, 'addSlider']);
    Route::post('add-slider-list', [DomainnameController::class, 'add_slider_card_list']);
    Route::get('delete-slider/{id}/{slug}', [DomainnameController::class, 'delete_slider']);
    Route::get('delete-slider-list/{id}', [DomainnameController::class, 'delete_slider_list']);

    // Support
    Route::post('update-anytime-heading', [DomainnameController::class, 'update_anytime_heading']);
    Route::post('add-anytime-card', [DomainnameController::class, 'add_anytime_card']);

    // Delete Features Common Route
    Route::get('delete-feature/{id}/{slug}', [DomainnameController::class, 'FeatureDelete']);

    // Why We
    Route::post('update-support-heading', [DomainnameController::class, 'update_support_heading']);
    Route::post('add-support-card', [DomainnameController::class, 'add_support_card']);

    // Renew Domain Steps
    Route::post('update-renewdomain-heading', [DomainnameController::class, 'update_renewdomain_heading']);
    Route::post('add-renew-domain-card', [DomainnameController::class, 'add_renew_card']);

    // Domain
    Route::post('update-domain-heading', [DomainnameController::class, 'update_domain_heading']);
    Route::post('add-domain-card', [DomainnameController::class, 'add_domain_card']);

    // Have A Domain
    Route::post('update-popular-have-a-domain-heading', [DomainnameController::class, 'update_popular_have_a_domain_heading']);
    Route::post('add-have-a-domain-card', [DomainnameController::class, 'add_have_a_domain_card']);

    // Perfect Domain
    Route::post('update-perfect-domain-card', [DomainnameController::class, 'update_perfect_domain_card']);
    Route::post('add-perfect-domain-card', [DomainnameController::class, 'add_perfect_domain_card']);

    // Cost Of Domain
    Route::post('update-cost-of-price', [DomainnameController::class, 'update_cost_of_price']);
    Route::post('add-cost-of-domain-card', [DomainnameController::class, 'add_cost_of_domain_card']);

    // Transfer Domain Steps
    Route::post('update-transfer-domain-heading', [DomainnameController::class, 'update_transfer_domain_heading']);
    Route::post('add-transfer-domain-card', [DomainnameController::class, 'add_transfer_domain']);

    // New Popular Domain Price
    Route::post('update-popular-domain-heading', [DomainnameController::class, 'update_popular_domain_heading']);
    Route::post('add-popular-domain-card', [DomainnameController::class, 'add_popular_domain_card']);

    //New More Domain Price
    Route::post('update-more-domain-heading', [DomainnameController::class, 'update_more_domain_heading']);
    Route::post('add-more-domain-card', [DomainnameController::class, 'add_more_domain_card']);

    // New Popular Renewal Domain Price
    Route::post('update-popular-renewal-domain-heading', [DomainnameController::class, 'update_popular_renewal_domain_heading']);
    Route::post('add-popular-renewal-domain-card', [DomainnameController::class, 'add_popular_renewal_domain_card']);

    //New More Renewal Domain Price
    Route::post('update-more-renewal-domain-heading', [DomainnameController::class, 'update_more_renewal_domain_heading']);
    Route::post('add-more-renewal-domain-card', [DomainnameController::class, 'add_more_renewal_domain_card']);

    // New Popular Renewal Domain Price
    Route::post('update-popular-transfer-domain-heading', [DomainnameController::class, 'update_popular_transfer_domain_heading']);
    Route::post('add-popular-transfer-domain-card', [DomainnameController::class, 'add_popular_transfer_domain_card']);

    //New More Transfer Domain Price
    Route::post('update-more-transfer-domain-heading', [DomainnameController::class, 'update_more_transfer_domain_heading']);
    Route::post('add-more-transfer-domain-card', [DomainnameController::class, 'add_more_transfer_domain_card']);
});

Route::group(['prefix' => '/admin/policy'], function () {
    Route::get('list', [PolicyController::class, 'index']);
    Route::any('edit/{slug}', [PolicyController::class, 'edit']);
    Route::post('add-page-content', [PolicyController::class, 'add_page_content'])->name('add_page_content');
    Route::post('/delete-file', [PolicyController::class, 'deleteFile'])->name('delete.policyfile');
    Route::post('/add-policy', [PolicyController::class, 'addNewPolicy'])->name('add_new_policy');
    Route::post('/update-policy', [PolicyController::class, 'updatePolicy'])->name('update_policy');
    Route::post('/delete-policy', [PolicyController::class, 'deletePolicy'])->name('delete_policy');
});
// <-----------------ADMIN WEB HOSTING--------------->
Route::group(['prefix' => '/admin/webhosting'], function () {
    Route::get('list', [WebHostingController::class, 'index']);
    Route::any('edit/{slug}', [WebHostingController::class, 'edit']);
    // Slider
    Route::post('add-slider', [WebHostingController::class, 'addSlider']);
    Route::post('add-slider-list', [WebHostingController::class, 'add_slider_card_list']);
    Route::get('delete-slider/{id}/{slug}', [WebHostingController::class, 'delete_slider']);
    Route::get('delete-slider-list/{id}', [WebHostingController::class, 'delete_slider_list']);
    // About
    Route::post('add-about', [WebHostingController::class, 'AddAbout']);
    // Price
    Route::post('update-price-heading', [WebHostingController::class, 'update_price_heading']);
    // Why We
    Route::post('update-support-heading', [WebHostingController::class, 'update_support_heading']);
    Route::post('add-support-card', [WebHostingController::class, 'add_support_card']);
    // Feature
    Route::post('update-feature-heading', [WebHostingController::class, 'update_feature_heading']);
    Route::get('delete-image-feature/{id}/{slug}', [WebHostingController::class, 'ImageFeatureDelete']);
    Route::get('delete-feature/{id}/{slug}', [WebHostingController::class, 'FeatureDelete']);
    Route::post('add-feature', [WebHostingController::class, 'add_feature']);
    // Data Center
    Route::post('update-server-heading', [WebHostingController::class, 'update_server_heading']);
    Route::post('add-server-card', [WebHostingController::class, 'add_server_card']);
    // Technical
    Route::post('update-tech-heading', [WebHostingController::class, 'update_tech_heading']);
    Route::post('add-technical-card', [WebHostingController::class, 'add_technical_card']);
    Route::post('add-technical-list', [WebHostingController::class, 'add_technical_card_list']);
    Route::get('delete-technical/{id}/{slug}', [WebHostingController::class, 'delete_tech']);
    Route::get('delete-tech-list/{id}/{slug}', [WebHostingController::class, 'delete_tech_list']);
    // Benefits
    Route::post('update-benifits-heading', [WebHostingController::class, 'update_benifits_heading']);
    Route::post('add-benefits-card', [WebHostingController::class, 'add_benefits_card']);
    Route::get('delete-benefits/{id}/{slug}', [WebHostingController::class, 'delete_benefits']);
    // Migration
    Route::post('add-migration-card', [WebHostingController::class, 'add_migration_card']);
    Route::get('delete-migration/{id}/{slug}', [WebHostingController::class, 'delete_migration']);
    // What You Get
    Route::post('update-anytime-heading', [WebHostingController::class, 'update_anytime_heading']);
    Route::post('add-anytime-card', [WebHostingController::class, 'add_anytime_card']);
    //Vnet Assurance
    Route::post('update-assurance-heading', [WebHostingController::class, 'update_assurance_heading']);
    Route::post('update-assurance-link', [WebHostingController::class, 'update_assurance_link']);
    Route::post('add-assurance-list', [WebHostingController::class, 'add_assurance_card_list']);
    Route::post('add-assurance-card', [WebHostingController::class, 'add_assurance_card']);
    Route::get('delete-assurance/{id}/{slug}', [WebHostingController::class, 'delete_assurance']);
    Route::get('delete-assurance-list/{id}', [WebHostingController::class, 'delete_assurance_list']);
    Route::post('delete-assurance-icon/{id}', [WebHostingController::class, 'deleteassuranceicon']);
    // SEO
    Route::post('add-seo-card', [WebHostingController::class, 'add_seo_card']);

    //  order sections data
    Route::post('sections/store-sectiondata-order', [WebHostingController::class, 'storesectiondataOrder'])->name('sections.store-data-order');
    Route::post('sections/store-sliderdata-order', [WebHostingController::class, 'storesliderdataOrder'])->name('sections.store-sliderdata-order');
    Route::post('sections/store-techspechdata-order', [WebHostingController::class, 'stortechspecdataOrder'])->name('sections.store-techspecdata-order');
    Route::post('sections/store-assurancedata-order', [WebHostingController::class, 'storassurancedataOrder'])->name('sections.store-assurancedata-order');
});

// <-----------------ADMIN NEW WEB HOSTING--------------->
Route::group(['prefix' => '/admin/webhosting'], function () {
    Route::any('edit_webhosting/{slug}', [NewWebHostingController::class, 'edit_webhosting']);
    // Slider
    Route::post('add-web-slider', [NewWebHostingController::class, 'addwebSlider']);
    Route::post('add-slider-title', [NewWebHostingController::class, 'addSlidertitle']);
    Route::post('add-slider-subtitle', [NewWebHostingController::class, 'addSlidersubtitle']);
    Route::post('add-slider-link', [NewWebHostingController::class, 'addSliderlink']);
    Route::post('add-slider-img', [NewWebHostingController::class, 'addSliderimg']);
    Route::post('add-web-slider-list', [NewWebHostingController::class, 'add_web_slider_card_list']);
    Route::post('delete-web-slider-list/{id}', [NewWebHostingController::class, 'delete_web_slider_list'])->name('delete-slider-list');
    Route::post('delete-web-slider/{id}/{slug}', [NewWebHostingController::class, 'delete_web_slider'])->name('delete_slider');
    Route::post('delete-slider-title/{id}', [NewWebHostingController::class, 'deletesliderTitle']);
    Route::post('delete-slider-subtitle/{id}', [NewWebHostingController::class, 'deleteslidersubTitle']);
    Route::post('delete-slider-link/{id}', [NewWebHostingController::class, 'deletesliderLink']);
    Route::post('delete-slider-image/{id}', [NewWebHostingController::class, 'deletesliderImage']);
    // About
    Route::post('add-web-about', [NewWebHostingController::class, 'AddwebAbout']);
    Route::post('edit-about-title', [NewWebHostingController::class, 'EditTitle']);
    Route::post('edit-about-orangetitle', [NewWebHostingController::class, 'EditOrangeTitle']);
    Route::post('edit-about-image', [NewWebHostingController::class, 'EditImage']);
    Route::post('edit-about-desc', [NewWebHostingController::class, 'EditDesc']);
    Route::post('delete-about-image/{id}', [NewWebHostingController::class, 'deleteaboutImage']);
    Route::post('delete-about-title/{id}', [NewWebHostingController::class, 'deleteabouttitle']);
    Route::post('delete-about-orangetitle/{id}', [NewWebHostingController::class, 'deleteaboutorangetitle']);
    Route::post('delete-about-desc/{id}', [NewWebHostingController::class, 'deleteaboutdesc']);
    // Price
    Route::post('update-price-title', [NewWebHostingController::class, 'update_price_title']);
    Route::post('update-price-subtitle', [NewWebHostingController::class, 'update_price_subtitle']);
    Route::post('update-price-desc', [NewWebHostingController::class, 'update_price_desc']);
    // Why We
    Route::post('update-whyvnet-title', [NewWebHostingController::class, 'update_whyvnet_title']);
    Route::post('update-whyvnet-subtitle', [NewWebHostingController::class, 'update_whyvnet_subtitle']);
    Route::post('update-whyvnet-desc', [NewWebHostingController::class, 'update_whyvnet_desc']);
    Route::post('add-web-support-card', [NewWebHostingController::class, 'add_web_support_card']);
    Route::post('add-support-card-icon', [NewWebHostingController::class, 'add_support_card_icon']);
    Route::post('add-support-card-title', [NewWebHostingController::class, 'add_support_card_title']);
    Route::post('add-support-card-desc', [NewWebHostingController::class, 'add_support_card_desc']);
    Route::post('delete-support-icon/{id}', [NewWebHostingController::class, 'deletesupporticon']);
    Route::post('delete-support-title/{id}', [NewWebHostingController::class, 'deletesupporttitle']);
    Route::post('delete-support-desc/{id}', [NewWebHostingController::class, 'deletesupportdesc']);
    // Feature
    Route::post('update-feature-title', [NewWebHostingController::class, 'update_feature_title']);
    Route::post('update-feature-subtitle', [NewWebHostingController::class, 'update_feature_subtitle']);
    Route::post('update-feature-desc', [NewWebHostingController::class, 'update_feature_desc']);
    Route::post('delete-image-feature/{id}/{slug}', [NewWebHostingController::class, 'ImageFeatureDelete'])->name('delete-image-feature');
    Route::post('delete-feature/{id}/{slug}', [NewWebHostingController::class, 'FeatureDelete'])->name('delete-feature');
    Route::post('add-web-feature', [NewWebHostingController::class, 'add_web_feature']);
    Route::post('add-feature-card-icon', [NewWebHostingController::class, 'add_feature_card_icon']);
    Route::post('add-feature-card-title', [NewWebHostingController::class, 'add_feature_card_title']);
    Route::post('add-feature-card-desc', [NewWebHostingController::class, 'add_feature_card_desc']);
    Route::post('delete-feature-icon/{id}', [NewWebHostingController::class, 'deletefeatureicon']);
    Route::post('delete-feature-title/{id}', [NewWebHostingController::class, 'deletefeaturetitle']);
    Route::post('delete-feature-desc/{id}', [NewWebHostingController::class, 'deletefeaturedesc']);
    // Data Center
    Route::post('update-server-title', [NewWebHostingController::class, 'update_server_title']);
    Route::post('update-server-subtitle', [NewWebHostingController::class, 'update_server_subtitle']);
    Route::post('update-server-desc', [NewWebHostingController::class, 'update_server_desc']);
    Route::post('add-web-server-card', [NewWebHostingController::class, 'add_web_server_card']);
    Route::post('edit-server-image', [NewWebHostingController::class, 'EditserverImage']);
    Route::post('add-server-card-title', [NewWebHostingController::class, 'add_server_card_title']);
    Route::post('add-server-card-desc', [NewWebHostingController::class, 'add_server_card_desc']);
    Route::post('delete-server-img/{id}', [NewWebHostingController::class, 'deleteservericon']);
    Route::post('delete-server-title/{id}', [NewWebHostingController::class, 'deleteservertitle']);
    Route::post('delete-server-desc/{id}', [NewWebHostingController::class, 'deleteserverdesc']);
    // Technical
    Route::post('update-tech-title', [NewWebHostingController::class, 'update_tech_title']);
    Route::post('update-tech-subtitle', [NewWebHostingController::class, 'update_tech_subtitle']);
    Route::post('update-tech-desc', [NewWebHostingController::class, 'update_tech_desc']);
    Route::post('add-web-technical-card', [NewWebHostingController::class, 'add_web_technical_card']);
    Route::post('add-web-technical-list', [NewWebHostingController::class, 'add_web_technical_card_list']);
    Route::post('add-tech-card-title', [NewWebHostingController::class, 'add_tech_card_title']);
    Route::post('add-tech-card-list', [NewWebHostingController::class, 'add_tech_card_list']);
    Route::post('add-tech-card-list-img', [NewWebHostingController::class, 'add_tech_card_list_img']);
    Route::post('delete-technical/{id}/{slug}', [NewWebHostingController::class, 'delete_tech'])->name('delete-technical');
    Route::post('delete-tech-list/{id}/{slug}', [NewWebHostingController::class, 'delete_tech_list'])->name('delete-tech-list');
    Route::post('delete-tech-img/{id}', [NewWebHostingController::class, 'deletetechimg']);
    Route::post('delete-tech-title/{id}', [NewWebHostingController::class, 'deletetechtitle']);
    Route::post('delete-tech-list/{id}', [NewWebHostingController::class, 'deletetechlist']);
    // Benefits
    Route::post('update-benefits-title', [NewWebHostingController::class, 'update_benifits_title']);
    Route::post('update-benefits-subtitle', [NewWebHostingController::class, 'update_benifits_subtitle']);
    Route::post('update-benefits-desc', [NewWebHostingController::class, 'update_benifits_desc']);
    Route::post('add-web-benefits-card', [NewWebHostingController::class, 'add_web_benefits_card']);
    Route::post('add-benefits-card-desc', [NewWebHostingController::class, 'add_benefits_card_desc']);
    Route::post('add-benefits-card-img', [NewWebHostingController::class, 'add_benefits_card_img']);
    Route::get('delete-benefits/{id}/{slug}', [NewWebHostingController::class, 'delete_benefits']);
    Route::post('delete-benefits-img/{id}', [NewWebHostingController::class, 'deletebenefitsimg']);
    Route::post('delete-benefits-desc/{id}', [NewWebHostingController::class, 'deletebenefitsdesc']);
    // Migration
    Route::post('add-web-migration-card', [NewWebHostingController::class, 'add_web_migration_card']);
    Route::post('edit-mig-title', [NewWebHostingController::class, 'EditMigTitle']);
    Route::post('edit-mig-orangetitle', [NewWebHostingController::class, 'EditMigOrangeTitle']);
    Route::post('edit-mig-image', [NewWebHostingController::class, 'EditMigImage']);
    Route::post('edit-mig-desc', [NewWebHostingController::class, 'EditMigDesc']);
    Route::post('edit-mig-link', [NewWebHostingController::class, 'EditMigLink']);
    Route::post('delete-migration/{id}/{slug}', [NewWebHostingController::class, 'delete_migration'])->name('delete-migration');
    Route::post('delete-mig-title/{id}', [NewWebHostingController::class, 'deletemigtitle']);
    Route::post('delete-mig-orangetitle/{id}', [NewWebHostingController::class, 'deletemigorangetitle']);
    Route::post('delete-mig-desc/{id}', [NewWebHostingController::class, 'deletemigdesc']);
    Route::post('delete-mig-link/{id}', [NewWebHostingController::class, 'deletemiglink']);
    Route::post('delete-mig-image/{id}', [NewWebHostingController::class, 'deletemigimage']);
    // What You Get
    Route::post('update-anytime-title', [NewWebHostingController::class, 'update_anytime_title']);
    Route::post('update-anytime-subtitle', [NewWebHostingController::class, 'update_anytime_subtitle']);
    Route::post('update-anytime-desc', [NewWebHostingController::class, 'update_anytime_desc']);
    Route::post('add-web-anytime-card', [NewWebHostingController::class, 'add_Web_anytime_card']);
    Route::post('add-anytime-card-icon', [NewWebHostingController::class, 'add_anytime_card_icon']);
    Route::post('add-anytime-card-title', [NewWebHostingController::class, 'add_anytime_card_title']);
    Route::post('delete-anytime-icon/{id}', [NewWebHostingController::class, 'deleteanytimeicon']);
    Route::post('delete-anytime-title/{id}', [NewWebHostingController::class, 'deleteanytimetitle']);
    //Vnet Assurance
    Route::post('update-assurance-title', [NewWebHostingController::class, 'update_assurance_title']);
    Route::post('update-assurance-subtitle', [NewWebHostingController::class, 'update_assurance_subtitle']);
    Route::post('update-assurance-desc', [NewWebHostingController::class, 'update_assurance_desc']);
    Route::post('add-web-assurance-card', [NewWebHostingController::class, 'add_web_assurance_card']);
    Route::post('add-assurance-card-icon', [NewWebHostingController::class, 'add_assurance_card_icon']);
    Route::post('add-assurance-card-title', [NewWebHostingController::class, 'add_assurance_card_title']);
    Route::post('add-web-assurance-list', [NewWebHostingController::class, 'add_web_assurance_card_list']);
    Route::post('delete-assurance/{id}/{slug}', [NewWebHostingController::class, 'delete_assurance'])->name('delete-assurance');
    Route::post('delete-assurance-list/{id}', [NewWebHostingController::class, 'delete_assurance_list'])->name('delete-assurance-list');
    // FAQ
    Route::post('add-web-faq', [NewWebHostingController::class, 'addwebFaq']);
    Route::post('edit-question-faq', [NewWebHostingController::class, 'editquestionFaq'])->name('editquestion');
    Route::post('edit-answer-faq', [NewWebHostingController::class, 'editanswerFaq'])->name('editanswer');
    Route::post('delete-faq/{id}', [NewWebHostingController::class, 'deleteFaq'])->name('delete-faq');
    Route::post('delete-faq-question/{id}', [NewWebHostingController::class, 'deletefaqquestion']);
    Route::post('delete-faq-answer/{id}', [NewWebHostingController::class, 'deletefaqanswer']);
});

// <---------------ADMIN SHARED HOSTING----------------->
Route::group(['prefix' => '/admin/sharedhosting'], function () {
    Route::get('list', [SharedHostingController::class, 'index']);
    Route::any('edit/{slug}', [SharedHostingController::class, 'edit']);
    // Slider
    Route::post('add-slider', [SharedHostingController::class, 'addSlider']);
    Route::post('add-slider-list', [SharedHostingController::class, 'add_slider_card_list']);
    Route::get('delete-slider-list/{id}', [SharedHostingController::class, 'delete_slider_list']);
    Route::get('delete-slider/{id}/{slug}', [SharedHostingController::class, 'delete_slider']);
    // About
    Route::post('add-about', [SharedHostingController::class, 'AddAbout']);
    // Pricing
    Route::post('update-price-heading', [SharedHostingController::class, 'update_price_heading']);
    // Feature
    Route::post('update-feature-heading', [SharedHostingController::class, 'update_feature_heading']);
    Route::get('delete-feature/{id}/{slug}', [SharedHostingController::class, 'FeatureDelete']);
    Route::post('add-feature', [SharedHostingController::class, 'add_feature']);
    Route::get('delete-image-feature/{id}/{slug}', [SharedHostingController::class, 'ImageFeatureDelete']);
    // Migration
    Route::post('add-migration-card', [SharedHostingController::class, 'add_migration_card']);
    // Data center
    Route::post('update-database-heading', [SharedHostingController::class, 'update_database_heading']);
    Route::post('add-database-card', [SharedHostingController::class, 'add_database_card']);
    // Benifits
    Route::post('update-addon-heading', [SharedHostingController::class, 'update_addon_heading']);
    Route::post('add-addon-card', [SharedHostingController::class, 'add_addon_card']);
    // Incorporate
    Route::post('update-incorporate-heading', [SharedHostingController::class, 'update_incorporate_heading']);
    Route::post('add-incorporate-card', [SharedHostingController::class, 'add_incorporate_card']);
    // Support
    Route::post('update-anytime-heading', [SharedHostingController::class, 'update_anytime_heading']);
    Route::post('add-anytime-card', [SharedHostingController::class, 'add_anytime_card']);

    Route::post('update-vnet-heading', [SharedHostingController::class, 'update_vnet_heading']);
    Route::post('add-vnet-card', [SharedHostingController::class, 'add_vnet_card']);
    // VNET Assurance
    Route::post('update-assurance-heading', [SharedHostingController::class, 'update_assurance_heading']);
    Route::post('add-assurance-card', [SharedHostingController::class, 'add_assurance_card']);
    Route::post('add-assurance-list', [SharedHostingController::class, 'add_assurance_card_list']);
    Route::get('delete-assurance/{id}/{slug}', [SharedHostingController::class, 'delete_assurance']);
    Route::get('delete-assurance-list/{id}', [SharedHostingController::class, 'delete_assurance_list']);

    // SEO
    Route::post('add-seo-card', [SharedHostingController::class, 'add_seo_card']);

    //  order sections data
    Route::post('sections/store-sectiondata-order', [SharedHostingController::class, 'storesectiondataOrder'])->name('sections.store-sharedsecdata-order');
    Route::post('sections/store-sliderdata-order', [SharedHostingController::class, 'storesliderdataOrder'])->name('sections.store-sliderdata-order');
    Route::post('sections/store-assurancedata-order', [SharedHostingController::class, 'storassurancedataOrder'])->name('sections.store-sharedassurancedata-order');
});

// <----------------ADMIN RESELLER HOSTING----------------->
Route::group(['prefix' => '/admin/reseller'], function () {
    Route::get('list', [ResellerController::class, 'index']);
    Route::any('edit/{slug}', [ResellerController::class, 'edit']);
    // Slider
    Route::post('add-slider', [ResellerController::class, 'addSlider']);
    Route::post('add-slider-list', [ResellerController::class, 'add_slider_card_list']);
    Route::get('delete-slider-list/{id}', [ResellerController::class, 'delete_slider_list']);
    Route::get('delete-slider/{id}/{slug}', [ResellerController::class, 'delete_slider']);
    // About
    Route::post('add-about', [ResellerController::class, 'AddAbout']);
    // Pricing
    Route::post('update-price-heading', [ResellerController::class, 'update_price_heading']);
    // Technical
    Route::post('update-technical-heading', [ResellerController::class, 'update_technical_heading']);
    Route::post('add-technical-card', [ResellerController::class, 'add_technical_card']);
    Route::post('add-technical-list', [ResellerController::class, 'add_technical_card_list']);
    Route::get('delete-technical/{id}/{slug}', [ResellerController::class, 'delete_tech']);
    Route::get('delete-tech-list/{id}/{slug}', [ResellerController::class, 'delete_tech_list']);
    // Feature
    Route::post('update-feature-heading', [ResellerController::class, 'update_feature_heading']);
    Route::get('delete-feature/{id}/{slug}', [ResellerController::class, 'FeatureDelete']);
    Route::post('add-feature', [ResellerController::class, 'add_feature']);
    // Why Us?
    Route::post('update-vnet-heading', [ResellerController::class, 'update_vnet_heading']);
    Route::post('add-vnet-card', [ResellerController::class, 'add_vnet_card']);
    // Benifits
    Route::post('update-benefit-heading', [ResellerController::class, 'update_benefit_heading']);
    Route::post('add-benefit-card', [ResellerController::class, 'add_benefit_card']);
    // 24*7
    Route::post('update-anytime-heading', [ResellerController::class, 'update_anytime_heading']);
    Route::post('add-anytime-card', [ResellerController::class, 'add_anytime_card']);
    // VNET Assurance
    Route::post('update-assurance-heading', [ResellerController::class, 'update_assurance_heading']);
    Route::post('add-assurance-card', [ResellerController::class, 'add_assurance_card']);
    Route::post('add-assurance-list', [ResellerController::class, 'add_assurance_card_list']);
    Route::get('delete-assurance/{id}/{slug}', [ResellerController::class, 'delete_assurance']);
    Route::get('delete-assurance-list/{id}', [ResellerController::class, 'delete_assurance_list']);
    // SEO
    Route::post('add-seo-card', [ResellerController::class, 'add_seo_card']);
    //  order sections data
    Route::post('sections/store-sectiondata-order', [ResellerController::class, 'storesectiondataOrder'])->name('sections.store-resellerdata-order');
    Route::post('sections/store-sliderdata-order', [ResellerController::class, 'storesliderdataOrder'])->name('sections.store-sliderdata-order');
    Route::post('sections/store-techspechdata-order', [ResellerController::class, 'stortechspecdataOrder'])->name('sections.store-resellertechspecdata-order');
    Route::post('sections/store-assurancedata-order', [ResellerController::class, 'storassurancedataOrder'])->name('sections.store-resellerassurancedata-order');
});

// <--------------------- ADMIN VPS ------------------------>
Route::group(['prefix' => '/admin/vps'], function () {
    Route::get('list', [VpsController::class, 'index']);
    Route::get('edit/{slug}', [VpsController::class, 'edit']);
    // Slider
    Route::post('add-slider', [VpsController::class, 'addSlider']);
    Route::post('add-slider-list', [VpsController::class, 'add_slider_card_list']);
    Route::get('delete-slider-list/{id}', [VpsController::class, 'delete_slider_list']);
    Route::get('delete-slider/{id}/{slug}', [VpsController::class, 'delete_slider']);
    // About
    Route::post('add-about', [VpsController::class, 'AddAbout']);
    // Plan Pricing
    Route::post('update-price-heading', [VpsController::class, 'update_price_heading']);
    // Feature
    Route::post('update-feature-heading', [VpsController::class, 'update_feature_heading']);
    Route::get('delete-vps-feature/{id}/{slug}', [VpsController::class, 'vpsFeatureDelete']);
    Route::post('add-feature', [VpsController::class, 'add_vps_feature']);
    // Support
    Route::post('update-support-heading', [VpsController::class, 'update_support_heading']);
    Route::post('add-support-card', [VpsController::class, 'add_vps_support_card']);
    // Os
    Route::post('update-os-heading', [VpsController::class, 'update_os_heading']);
    Route::post('add-vps-os', [VpsController::class, 'add_vps_OS']);
    Route::get('delete-vps-OS/{id}/{slug}', [VpsController::class, 'vpsOSDelete']);
    // Cpanel
    Route::post('update-cpanel-heading', [VpsController::class, 'update_cpanel_heading']);
    Route::post('add-cpanel-card', [VpsController::class, 'add_cpanel_card']);
    Route::post('add-cpanel-list', [VpsController::class, 'add_cpanel_card_list']);
    Route::get('delete-cpanel/{id}/{slug}', [VpsController::class, 'delete_cpanel']);
    Route::get('delete-cpanel-list/{id}/{slug}', [VpsController::class, 'delete_cpanel_list']);
    // Database
    Route::post('update-database-heading', [VpsController::class, 'update_database_heading']);
    Route::post('add-vps-database', [VpsController::class, 'add_vps_database']);
    Route::get('delete-vps-database/{id}/{slug}', [VpsController::class, 'delete_vps_database']);
    // Migration
    Route::post('update-migration-heading', [VpsController::class, 'update_migration_heading']);
    Route::post('add-vps-migration', [VpsController::class, 'add_vps_migration']);
    Route::get('delete-vps-migration/{id}/{slug}', [VpsController::class, 'delete_vps_migration']);
    // ADD-ONS
    Route::post('update-addon-heading', [VpsController::class, 'update_addon_heading']);
    Route::post('add-vps-addons', [VpsController::class, 'add_vps_addons']);
    Route::get('delete-vps-addons/{id}/{slug}', [VpsController::class, 'delete_vps_addons']);
    // Technical
    Route::post('update-technical-heading', [VpsController::class, 'update_technical_heading']);
    Route::post('add-technical-card', [VpsController::class, 'add_technical_card']);
    Route::post('add-technical-list', [VpsController::class, 'add_technical_card_list']);
    Route::get('delete-technical/{id}/{slug}', [VpsController::class, 'delete_tech']);
    Route::get('delete-tech-list/{id}/{slug}', [VpsController::class, 'delete_tech_list']);
    // 24*7
    Route::post('add-anytime-card', [VpsController::class, 'add_vps_anytime_card']);

    Route::post('add-techspec-card', [VpsController::class, 'add_tech_spec_card']);
    // SEO
    Route::post('add-seo-card', [VpsController::class, 'add_seo_card']);
    //  order sections data
    Route::post('sections/store-sectiondata-order', [VpsController::class, 'storesectiondataOrder'])->name('sections.store-vpsdata-order');
    Route::post('sections/store-sliderdata-order', [VpsController::class, 'storesliderdataOrder'])->name('sections.store-sliderdata-order');
    Route::post('sections/store-techspechdata-order', [VpsController::class, 'stortechspecdataOrder'])->name('sections.store-vpstechspecdata-order');
    Route::post('sections/store-cpabeldata-order', [VpsController::class, 'storcpaneldataOrder'])->name('sections.store-vpscpaneldata-order');
});

// <--------------- ADMIN DEDICATED HOSTING ---------------->
Route::group(['prefix' => '/admin/dedicated'], function () {
    Route::get('list', [DedicatedController::class, 'index']);
    Route::any('edit/{slug}', [DedicatedController::class, 'edit']);
    // Slider
    Route::post('add-slider', [DedicatedController::class, 'addSlider']);
    Route::post('add-slider-list', [DedicatedController::class, 'add_slider_card_list']);
    Route::get('delete-slider-list/{id}', [DedicatedController::class, 'delete_slider_list']);
    Route::get('delete-slider/{id}/{slug}', [DedicatedController::class, 'delete_slider']);
    // About
    Route::post('add-about', [DedicatedController::class, 'AddAbout']);
    // Pricing
    Route::post('update-price-heading', [DedicatedController::class, 'update_price_heading']);
    // Advance feature
    Route::post('update-advfeature-heading', [DedicatedController::class, 'update_advfeature_heading']);
    Route::post('add-advfeature', [DedicatedController::class, 'add_advfeature']);
    // Migration
    Route::post('add-dedicated-migration', [DedicatedController::class, 'add_dedicated_migration']);
    Route::get('delete-dedicated-migration/{id}/{slug}', [DedicatedController::class, 'delete_dedicated_migration']);
    // Feature
    Route::post('update-feature-heading', [DedicatedController::class, 'update_feature_heading']);
    Route::get('delete-feature/{id}/{slug}', [DedicatedController::class, 'FeatureDelete']);
    Route::post('add-feature', [DedicatedController::class, 'add_feature']);
    // Use Case
    Route::post('update-vnet-heading', [DedicatedController::class, 'update_vnet_heading']);
    Route::post('add-vnet-card', [DedicatedController::class, 'add_vnet_card']);
    // Data Security
    Route::post('update-addon-heading', [DedicatedController::class, 'update_addon_heading']);
    Route::post('add-addon-card', [DedicatedController::class, 'add_addon_card']);
    // Technology
    Route::post('update-techspec-heading', [DedicatedController::class, 'update_techspec_heading']);
    Route::post('add-techspec-card', [DedicatedController::class, 'add_techspec_card']);
    Route::post('add-technical-card', [DedicatedController::class, 'add_technical_card']);
    Route::post('add-technical-list', [DedicatedController::class, 'add_technical_card_list']);
    Route::get('delete-technical/{id}/{slug}', [DedicatedController::class, 'delete_tech']);
    Route::get('delete-tech-list/{id}/{slug}', [DedicatedController::class, 'delete_tech_list']);
    // 24*7
    Route::post('update-anytime-heading', [DedicatedController::class, 'update_anytime_heading']);
    Route::post('add-anytime-card', [DedicatedController::class, 'add_anytime_card']);
    // SEO
    Route::post('add-seo-card', [DedicatedController::class, 'add_seo_card']);
    //  order sections data
    Route::post('sections/store-sectiondata-order', [DedicatedController::class, 'storesectiondataOrder'])->name('sections.store-dedicateddata-order');
    Route::post('sections/store-sliderdata-order', [DedicatedController::class, 'storesliderdataOrder'])->name('sections.store-sliderdata-order');
    Route::post('sections/store-techspechdata-order', [DedicatedController::class, 'stortechspecdataOrder'])->name('sections.store-dedicatedtechspecdata-order');
});

// <----------------- ADMIN CLOUD HOSTING -------------------->
Route::group(['prefix' => '/admin/cloud'], function () {
    Route::get('list', [CloudController::class, 'index']);
    Route::get('edit/{slug}', [CloudController::class, 'edit']);
    // Slider
    Route::post('add-slider', [CloudController::class, 'addSlider']);
    Route::post('add-slider-list', [CloudController::class, 'add_slider_card_list']);
    Route::get('delete-slider-list/{id}', [CloudController::class, 'delete_slider_list']);
    Route::get('delete-cloud-slider/{id}/{slug}', [CloudController::class, 'delete_slider']);
    // About
    Route::post('add-about', [CloudController::class, 'AddAbout']);
    // Pricing
    Route::post('update-price-heading', [CloudController::class, 'update_price_heading']);
    // Difference
    Route::post('update-different-heading', [CloudController::class, 'update_different_heading']);
    Route::post('add-difference', [CloudController::class, 'add_difference']);
    Route::get('delete-cloud-difference/{id}/{slug}', [CloudController::class, 'DeleteDifference']);
    // Feature
    Route::post('update-feature-heading', [CloudController::class, 'update_feature_heading']);
    Route::get('delete-feature/{id}/{slug}', [CloudController::class, 'FeatureDelete']);
    Route::get('delete-image-feature/{id}/{slug}', [CloudController::class, 'ImageFeatureDelete']);
    Route::post('add-feature', [CloudController::class, 'add_feature']);
    // All In One
    Route::post('update-allinone-heading', [CloudController::class, 'update_allinone_heading']);
    Route::post('add-cloud-AIO', [CloudController::class, 'add_cloud_AIO']);
    Route::get('delete-cloud-AIO/{id}/{slug}', [CloudController::class, 'Delete_cloud_AIO']);
    // Any Question
    Route::post('add-cloud-service', [CloudController::class, 'add_cloud_service']);
    Route::get('delete-cloud-service/{id}/{slug}', [CloudController::class, 'Delete_cloud_service']);
    // Popular
    Route::post('update-popular-heading', [CloudController::class, 'update_popular_heading']);
    Route::post('add-cloud-popular', [CloudController::class, 'add_cloud_popular']);
    Route::get('delete-cloud-popular/{id}/{slug}', [CloudController::class, 'Delete_cloud_popular']);
    // OS
    Route::post('update-os-heading', [CloudController::class, 'update_os_heading']);
    Route::post('add-cloud-os', [CloudController::class, 'add_cloud_OS']);
    Route::get('delete-cloud-OS/{id}/{slug}', [CloudController::class, 'DeleteCloudOs']);
    // Why Us
    Route::post('update-vnet-heading', [CloudController::class, 'update_vnet_heading']);
    Route::post('add-vnet-card', [CloudController::class, 'add_vnet_card']);
    // Technology
    Route::post('update-techspec-heading', [CloudController::class, 'update_techspec_heading']);
    Route::post('add-technical-card', [CloudController::class, 'add_technical_card']);
    Route::post('add-technical-list', [CloudController::class, 'add_technical_card_list']);
    Route::get('delete-technical/{id}/{slug}', [CloudController::class, 'delete_tech']);
    Route::post('add-techspec-card', [CloudController::class, 'add_techspec_card']);
    Route::get('delete-tech-list/{id}/{slug}', [CloudController::class, 'delete_tech_list']);
    // Promise
    Route::post('update-promise-heading', [CloudController::class, 'update_promise_heading']);
    Route::post('add-promise-card', [CloudController::class, 'add_promise_card']);
    // 24*7
    Route::post('update-anytime-heading', [CloudController::class, 'update_anytime_heading']);
    Route::post('add-anytime-card', [CloudController::class, 'add_anytime_card']);
    // Customer Say
    Route::post('update-testimonial-heading', [CloudController::class, 'update_testimonial_heading']);
    Route::post('add-testimonial-card', [CloudController::class, 'add_testimonial_card']);
    // Success
    Route::post('update-success-heading', [CloudController::class, 'update_success_heading']);
    Route::post('add-success-card', [CloudController::class, 'add_success_card']);

    Route::post('update-product-heading', [CloudController::class, 'update_product_heading']);
    Route::post('update-addon-heading', [CloudController::class, 'update_addon_heading']);
    Route::post('add-addon-card', [CloudController::class, 'add_addon_card']);

    // SEO
    Route::post('add-seo-card', [CloudController::class, 'add_seo_card']);
    //  order sections data
    Route::post('sections/store-sectiondata-order', [CloudController::class, 'storesectiondataOrder'])->name('sections.store-clouddata-order');
    Route::post('sections/store-sliderdata-order', [CloudController::class, 'storesliderdataOrder'])->name('sections.store-sliderdata-order');
    Route::post('sections/store-techspechdata-order', [CloudController::class, 'stortechspecdataOrder'])->name('sections.store-cloudtechspecdata-order');
});

// <--------------------- MAIL SERVER -------------------->
Route::group(['prefix' => '/admin/mailserver'], function () {
    Route::get('list', [MailServerController::class, 'index']);
    Route::get('edit/{slug}', [MailServerController::class, 'edit']);
    // FAQ
    Route::post('add-faq', [MailServerController::class, 'AddFAQ']);
    Route::get('delete-faq/{id}/{slug}', [MailServerController::class, 'DeleteFAQ']);
    // Slider
    Route::post('add-slider', [MailServerController::class, 'addSlider']);
    Route::post('add-slider-list', [MailServerController::class, 'add_slider_card_list']);
    Route::get('delete-slider-list/{id}', [MailServerController::class, 'delete_slider_list']);
    Route::get('delete-mailserver-slider/{id}/{slug}', [MailServerController::class, 'delete_slider']);
    // About
    Route::post('update-vnet-heading', [MailServerController::class, 'update_vnet_heading']);
    Route::post('add-about', [MailServerController::class, 'AddAbout']);
    // What You Get ?
    Route::post('add-what-you-get', [MailServerController::class, 'WhatYouGet']);
    Route::get('delete-what-you-get/{id}/{slug}', [MailServerController::class, 'DeleteWhatYouGet']);
    // Why Choose Us?
    Route::post('add-select-us', [MailServerController::class, 'AddSelectUs']);
    // Features
    Route::post('update-feature-heading', [MailServerController::class, 'update_feature_heading']);
    Route::post('add-feature', [MailServerController::class, 'add_feature']);
    Route::get('delete-feature/{id}/{slug}', [MailServerController::class, 'FeatureDelete']);
    // Why Choose Us?
    Route::post('update-advantage-heading', [MailServerController::class, 'update_advantage_heading']);
    Route::post('add-advantage', [MailServerController::class, 'AddAdvantage']);
    Route::get('delete-advantage/{id}/{slug}', [MailServerController::class, 'AdvantageDelete']);
    // CHAT WITH US
    Route::post('add-chat', [MailServerController::class, 'AddChat']);
    // MIGRATION
    Route::post('add-mailserver-migration', [MailServerController::class, 'add_mailserver_migration']);
    Route::get('delete-mailserver-migration/{id}/{slug}', [MailServerController::class, 'delete_mailserver_migration']);
    // SUPPORT
    Route::post('update-support-heading', [MailServerController::class, 'update_support_heading']);
    Route::post('add-support', [MailServerController::class, 'AddSupport']);
    //  order sections data
    Route::post('sections/store-sectiondata-order', [MailServerController::class, 'storesectiondataOrder'])->name('sections.store-maildata-order');
    Route::post('sections/store-sliderdata-order', [MailServerController::class, 'storesliderdataOrder'])->name('sections.store-sliderdata-order');
    // SEO
    Route::post('add-seo-card', [MailServerController::class, 'add_seo_card']);
});

// <--------------------- SSL Certificate -------------------->
Route::group(['prefix' => '/admin/ssl'], function () {
    Route::get('list', [SSLController::class, 'index']);
    Route::get('edit/{slug}', [SSLController::class, 'edit'])->name('edit');
    // choose page
    Route::post('/edit/{slug}', [SSLController::class, 'AddBrand'])->name('ssl-page');
    // Slider
    Route::post('add-slider', [SSLController::class, 'addSlider']);
    Route::post('add-slider-list', [SSLController::class, 'add_slider_card_list']);
    Route::get('delete-slider-list/{id}', [SSLController::class, 'delete_slider_list']);
    Route::get('delete-slider/{id}/{slug}', [SSLController::class, 'delete_slider']);
    // Benefits
    Route::post('update-benefits-heading', [SSLController::class, 'update_benefits_heading']);
    Route::post('add-benefits', [SSLController::class, 'add_benefits']);
    Route::get('delete-benefits-feature/{id}/{slug}', [SSLController::class, 'BenefitDelete']);
    // Price
    Route::post('update-price-heading', [SSLController::class, 'update_price_heading']);
    // Our best ssl certificate
    Route::post('update-certificate-heading', [SSLController::class, 'update_certificate_heading']);
    Route::post('add-certificate', [SSLController::class, 'add_certificate']);
    Route::get('delete-certificate-feature/{id}/{slug}', [SSLController::class, 'CertificateDelete']);
    // DV certificate
    Route::post('update-dvcertificate-heading', [SSLController::class, 'update_dvcertificate_heading']);
    Route::post('add-dvcertificate', [SSLController::class, 'add_dvcertificate']);
    Route::get('delete-dvcertificate-feature/{id}/{slug}', [SSLController::class, 'DVcertificateDelete']);
    // SSL Installation
    Route::post('update-installation-heading', [SSLController::class, 'update_installation_heading']);
    Route::post('add-installation', [SSLController::class, 'add_installation']);
    Route::get('delete-installation-feature/{id}/{slug}', [SSLController::class, 'InstallationDelete']);
    // Support
    Route::post('update-support-heading', [SSLController::class, 'update_support_heading']);
    Route::post('add-support-card', [SSLController::class, 'add_support_card']);
    //plan section
    Route::post('update-pricing-heading', [SSLController::class, 'update_pricing_heading']);
    // 24*7
    Route::post('add-anytime-card', [SSLController::class, 'add_anytime_card']);
    Route::get('delete-ssl-feature/{id}/{slug}', [SSLController::class, 'SupportDelete']);
    //  order sections data
    Route::post('sections/store-sectiondata-order', [SSLController::class, 'storesectiondataOrder'])->name('sections.store-ssldata-order');
    Route::post('sections/store-sliderdata-order', [SSLController::class, 'storesliderdataOrder'])->name('sections.store-sliderdata-order');
    // SEO
    Route::post('add-seo-card', [SSLController::class, 'add_seo_card']);
});

// <---------------ADMIN PRIVATEHOSTING HOSTING----------------->
Route::group(['prefix' => '/admin/privatehosting'], function () {
    Route::get('edit', [PrivatehostingController::class, 'index']);
    Route::post('update-banner', [PrivatehostingController::class, 'update_banner']);
    Route::post('update-product-heading', [PrivatehostingController::class, 'update_product_heading']);
    Route::post('update-vnet-heading', [PrivatehostingController::class, 'update_vnet_heading']);
    Route::post('update-feature-heading', [PrivatehostingController::class, 'update_feature_heading']);
    Route::post('update-techspec-heading', [PrivatehostingController::class, 'update_techspec_heading']);
    Route::post('update-addon-heading', [PrivatehostingController::class, 'update_addon_heading']);
    Route::post('update-promise-heading', [PrivatehostingController::class, 'update_promise_heading']);
    Route::post('update-anytime-heading', [PrivatehostingController::class, 'update_anytime_heading']);
    Route::post('update-testimonial-heading', [PrivatehostingController::class, 'update_testimonial_heading']);
    Route::post('update-success-heading', [PrivatehostingController::class, 'update_success_heading']);

    Route::get('delete-feature/{id}/{slug}', [PrivatehostingController::class, 'FeatureDelete']);
    Route::get('delete-image-feature/{id}/{slug}', [PrivatehostingController::class, 'ImageFeatureDelete']);

    Route::post('add-product', [PrivatehostingController::class, 'add_product']);
    Route::post('add-feature', [PrivatehostingController::class, 'add_feature']);
    Route::post('add-vnet-card', [PrivatehostingController::class, 'add_vnet_card']);
    Route::post('add-techspec-card', [PrivatehostingController::class, 'add_techspec_card']);
    Route::post('add-addon-card', [PrivatehostingController::class, 'add_addon_card']);
    Route::post('add-promise-card', [PrivatehostingController::class, 'add_promise_card']);
    Route::post('add-anytime-card', [PrivatehostingController::class, 'add_anytime_card']);
    Route::post('add-testimonial-card', [PrivatehostingController::class, 'add_testimonial_card']);
    Route::post('add-success-card', [PrivatehostingController::class, 'add_success_card']);
});

// <-------ORDER SECTION----->
Route::post('sections/store-order', [SectionController::class, 'storesectionOrder'])->name('sections.store-order');

// <-------TEST ROUTES------->
Route::group(['prefix' => '/test'], function () {
    Route::get('pricing', [TestController::class, 'pricing']);
    Route::get('menu', [TestController::class, 'menu']);
});

// <-------CLIENT ROUTES------->
Route::group(['prefix' => '/client'], function () {
    Route::get('wishlist/{id}', [UserController::class, 'wishlist_add']);
    Route::get('plancomparison', [ComparePlansController::class, 'show']);
    Route::get('plan/{id}', [PlanController::class, 'show']);
    Route::get("downloadPlan/{id}", [PlanController::class, "downloadPlan"])->name("download-plan");
});

// <-------SESSION------->
Route::post('/save-session-value', [StaticController::class, 'saveSessionValue'])->name('saveSessionValue');
