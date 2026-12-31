<?php
use App\Http\Controllers\Auth\authController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Home\HomePageController;
use App\Http\Controllers\specialWorkController;
use App\Http\Controllers\TestIntergrationController;

/*
|--------------------------------------------------------------------------
| GeMEMIS - Geita Mineral Exhibition Management Information System Routing
|--------------------------------------------------------------------------
|
*/

Route::resource('/',HomePageController::class); // home page controller

Route::get('user_manual', function () { return view('test_page'); })->name('user_manual');

// 50th DITF 2026 opening ceremony timetable (live countdown)
Route::view('ditf_timetable', 'ditf_timetable')->name('ditf_timetable');

// Next.js static export (daisyUI + HeroUI) lives at the repo root in /timetable/
// and is served directly by nginx as static files (docroot is the app root).
// URL: https://tradefair.tantrade.go.tz/timetable/



require __DIR__.'/api.php'; 
require __DIR__.'/auth.php'; 
require __DIR__.'/badges.php'; 
require __DIR__.'/Messages.php'; 
require __DIR__.'/frontEnd.php'; 
require __DIR__.'/Advertisement.php'; 
require __DIR__.'/Backend.php'; 
require __DIR__.'/reports.php'; 
require __DIR__.'/TradePromotion.php'; 
require __DIR__.'/Company.php';
require __DIR__.'/spaceManagement.php';
require __DIR__.'/SpaceAllocation.php';
require __DIR__.'/AccountingModule.php';
require __DIR__.'/SponsorshipManagement.php';
require __DIR__.'/SystemSettings.php';
require __DIR__.'/ExpoRoutes.php';
require __DIR__.'/Exhibitors.php';

// Authentication routes
Route::prefix('auth')->name('auth.')->group(function(){
    Route::post('logout',[authController::class,'logout'])->name('logout');
    Route::get('verify_email/{token}',[authController::class,'activateAccount'])->name('verify_email');
    Route::post('resert_password',[authController::class,'resertPassword'])->name('resertPassword');
});
// end Authentication routes
Route::get('nida_req',[TestIntergrationController::class,'RequestToNida']);


Route::get('tnblc',[specialWorkController::class,'TNBCompetition'])->name('tnblc');
Route::post('submit_art_work',[specialWorkController::class,'submitArtWork'])->name('submit_art_work');
Route::post('submit_marks',[specialWorkController::class,'SubmitMarks'])->name('submit_marks');
Route::get('tnblc_marking/{applicantId}',[specialWorkController::class,'TnblcMarking'])->name('tnblc_markings');
Route::get('send_notification/{applicantId}',[specialWorkController::class,'sendNotificationToApplicants'])->name('send_notification');
Route::get('verify_attending/{applicantId}',[specialWorkController::class,'verifyAttending'])->name('verify_attending');

// Require both permissions when opening a page directly.
$routes = Route::getRoutes();
$routes->refreshNameLookups();

$routes->getByName('users.index')->middleware(['can:view-user-menu', 'can:view-user-submenu']);
$routes->getByName('roles.index')->middleware(['can:view-user-menu', 'can:view-role-submenu']);
$routes->getByName('permissions.index')->middleware(['can:view-user-menu', 'can:view-permission-submenu']);
$routes->getByName('audits.index')->middleware(['can:view-user-menu', 'can:view-audit-submenu']);
$routes->getByName('resertCustomerPassword.index')->middleware(['can:view-user-menu', 'can:view-customer-password-reset-submenu']);

$routes->getByName('income_list.index')->middleware(['can:view-system-menu', 'can:view-income-list-submenu']);
$routes->getByName('default_settings.index')->middleware(['can:view-system-menu', 'can:view-default-settings-submenu']);
$routes->getByName('api_requests.index')->middleware(['can:view-system-menu', 'can:view-api-request-submenu']);
$routes->getByName('api_logs.index')->middleware(['can:view-system-menu', 'can:view-api-log-submenu']);
$routes->getByName('intergration_mapping.index')->middleware(['can:view-system-menu', 'can:view-integration-mapping-submenu']);

$routes->getByName('companies.index')->middleware(['can:view-company-menu', 'can:view-company-submenu']);
$routes->getByName('company_profiles.index')->middleware(['can:view-company-menu', 'can:view-company-profile-submenu']);
$routes->getByName('company_users.index')->middleware(['can:view-company-menu', 'can:view-company-user-submenu']);
$routes->getByName('associate_companies.index')->middleware(['can:view-company-menu', 'can:view-associate-company-submenu']);
$routes->getByName('countries.index')->middleware(['can:view-company-menu', 'can:view-country-submenu']);
$routes->getByName('sectors.index')->middleware(['can:view-company-menu', 'can:view-sector-submenu']);

$routes->getByName('Exhibition-Events.index')->middleware(['can:view-event-menu', 'can:view-exhibition-event-submenu']);
$routes->getByName('event_programs.index')->middleware(['can:view-event-menu', 'can:view-event-program-submenu']);
$routes->getByName('event-spaces.index')->middleware(['can:view-event-menu', 'can:view-event-space-submenu']);
$routes->getByName('catalogue_settings.index')->middleware(['can:view-event-menu', 'can:view-catalogue-setting-submenu']);
$routes->getByName('products.index')->middleware(['can:view-event-menu', 'can:view-product-submenu']);
$routes->getByName('exhibitors.index')->middleware(['can:view-event-menu', 'can:view-exhibitor-report-submenu']);
$routes->getByName('exhibition_products.index')->middleware(['can:view-event-menu', 'can:view-exhibition-product-report-submenu']);

$routes->getByName('booking.index')->middleware(['can:view-space-menu', 'can:view-booking-submenu']);
$routes->getByName('booking_transfer.index')->middleware(['can:view-space-menu', 'can:view-booking-transfer-submenu']);
$routes->getByName('book-services.index')->middleware(['can:view-space-menu', 'can:view-service-booking-submenu']);
$routes->getByName('pavilions.index')->middleware(['can:view-space-menu', 'can:view-pavilion-submenu']);
$routes->getByName('boothCategories.index')->middleware(['can:view-space-menu', 'can:view-booth-category-submenu']);
$routes->getByName('spaceCategories.index')->middleware(['can:view-space-menu', 'can:view-exhibition-space-category-submenu']);
$routes->getByName('streets.index')->middleware(['can:view-space-menu', 'can:view-street-submenu']);
$routes->getByName('additional_services.index')->middleware(['can:view-space-menu', 'can:view-additional-service-submenu']);

$routes->getByName('adviceNotes.index')->middleware(['can:view-invoice-menu', 'can:view-invoice-submenu']);
$routes->getByName('payments.index')->middleware(['can:view-invoice-menu', 'can:view-payment-submenu']);
$routes->getByName('bank_accounts.index')->middleware(['can:view-invoice-menu', 'can:view-bank-account-submenu']);
$routes->getByName('canceled_invoices.index')->middleware(['can:view-invoice-menu', 'can:view-canceled-invoice-submenu']);
$routes->getByName('invoice_with_balance.index')->middleware(['can:view-invoice-menu', 'can:view-invoice-with-balance-submenu']);

$routes->getByName('exhibitors_list.index')->middleware(['can:view-badge-menu', 'can:view-exhibitor-badge-submenu']);
$routes->getByName('badge_groups.index')->middleware(['can:view-badge-menu', 'can:view-badge-group-submenu']);
$routes->getByName('prepare_badges.index')->middleware(['can:view-badge-menu', 'can:view-prepare-badge-submenu']);
$routes->getByName('print_badges.index')->middleware(['can:view-badge-menu', 'can:view-print-badge-submenu']);
$routes->getByName('reuse_badges.index')->middleware(['can:view-badge-menu', 'can:view-reuse-badge-submenu']);
$routes->getByName('emergency_badges.index')->middleware(['can:view-badge-menu', 'can:view-emergency-badge-submenu']);

$routes->getByName('stickers.index')->middleware(['can:view-sticker-menu', 'can:view-sticker-submenu']);
$routes->getByName('print_stickers.index')->middleware(['can:view-sticker-menu', 'can:view-print-sticker-submenu']);

$routes->getByName('sponsorships.index')->middleware(['can:view-sponsorship-menu', 'can:view-sponsorship-package-submenu']);
$routes->getByName('sponsorship-bookings.index')->middleware(['can:view-sponsorship-menu', 'can:view-sponsorship-booking-submenu']);
$routes->getByName('sponsorship_benefits.index')->middleware(['can:view-sponsorship-menu', 'can:view-sponsorship-benefit-submenu']);
$routes->getByName('sponsorship_spaces.index')->middleware(['can:view-sponsorship-menu', 'can:view-sponsorship-space-submenu']);
$routes->getByName('package_groups.index')->middleware(['can:view-sponsorship-menu', 'can:view-package-group-submenu']);
$routes->getByName('customer_packages.index')->middleware(['can:view-sponsorship-menu', 'can:view-customer-package-submenu']);
$routes->getByName('recoginized_sponsors.index')->middleware(['can:view-sponsorship-menu', 'can:view-recognized-sponsor-submenu']);

$routes->getByName('bulk_sms.index')->middleware(['can:view-communication-menu', 'can:view-bulk-sms-submenu']);
$routes->getByName('customer_groups.index')->middleware(['can:view-communication-menu', 'can:view-customer-group-submenu']);
$routes->getByName('messaging.index')->middleware(['can:view-communication-menu', 'can:view-messaging-submenu']);
$routes->getByName('text_advertisements.index')->middleware(['can:view-communication-menu', 'can:view-text-advertisement-submenu']);

$routes->getByName('invoice-reports.index')->middleware(['can:view-report-menu', 'can:view-invoice-report-submenu']);
$routes->getByName('adviceNote-reports.index')->middleware(['can:view-report-menu', 'can:view-advice-note-report-submenu']);
$routes->getByName('space-booking-report.index')->middleware(['can:view-report-menu', 'can:view-space-booking-report-submenu']);
$routes->getByName('collection_reports.index')->middleware(['can:view-report-menu', 'can:view-collection-report-submenu']);
$routes->getByName('pavilionReports.index')->middleware(['can:view-report-menu', 'can:view-pavilion-report-submenu']);
$routes->getByName('ground_visitors.index')->middleware(['can:view-report-menu', 'can:view-ground-visitor-submenu']);

$routes->getByName('promotion_events.index')->middleware(['can:view-trade-promotion-menu', 'can:view-promotion-event-submenu']);
$routes->getByName('event_participants.index')->middleware(['can:view-trade-promotion-menu', 'can:view-event-participant-submenu']);
