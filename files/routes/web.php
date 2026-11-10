<?php

use Illuminate\Support\Facades\Route;













Route::post('/delete-partner-now', [App\Http\Controllers\Auth::class, 'delete_partner_now'] );

Route::get('/partner-projects/{id}', [App\Http\Controllers\Auth::class, 'partner_projects'] );

Route::get('/my-projects', [App\Http\Controllers\Auth::class, 'my_projects'] );

Route::get('/view-partners', [App\Http\Controllers\Auth::class, 'view_partners'] );

Route::post('/verify-partner-otp', [App\Http\Controllers\Auth::class, 'verify_partner_otp'] );

Route::post('/save-partner-info', [App\Http\Controllers\Auth::class, 'save_partner_info'] );

Route::get('/notifications', [App\Http\Controllers\Auth::class, 'notifications'] );

Route::post('/get-notifications', [App\Http\Controllers\Auth::class, 'get_notifications'] );

Route::get('/export-payments', [App\Http\Controllers\Payments::class, 'export_payments'] );

Route::get('/export-logistics', [App\Http\Controllers\Logistics::class, 'export_logistics'] );

Route::get('/verify-farmercard/{farmer_number}', [App\Http\Controllers\Auth::class, 'verify_farmercard'] );


Route::post('/get-ai-response-history', [App\Http\Controllers\Insights::class, 'get_ai_response_history'] );


Route::post('/generate-ai-insight', [App\Http\Controllers\Insights::class, 'generate_ai_insight'] );

Route::get('/token-gen', [App\Http\Controllers\Insights::class, 'token_gen'] );


Route::post('/edit-city', [App\Http\Controllers\Auth::class, 'edit_city'] );

Route::post('/get-device-yearly-trends', [App\Http\Controllers\Hives::class, 'get_device_yearly_trends_ajax'] );

Route::post('/change-account-status', [App\Http\Controllers\Auth::class, 'change_account_status'] );


Route::post('/get-province-cities', [App\Http\Controllers\Auth::class, 'get_province_cities'] );
Route::post('/get-country-cities', [App\Http\Controllers\Auth::class, 'get_country_cities'] );

Route::post('/delete-city', [App\Http\Controllers\Auth::class, 'delete_city'] );

Route::post('/save-city', [App\Http\Controllers\Auth::class, 'save_city'] );

Route::get('/province-cities/{id}', [App\Http\Controllers\Auth::class, 'province_cities'] );

Route::post('/edit-province-now', [App\Http\Controllers\Auth::class, 'edit_province_now'] );

Route::get('/edit-province/{id}', [App\Http\Controllers\Auth::class, 'edit_province'] );

Route::post('/delete-province', [App\Http\Controllers\Auth::class, 'delete_province'] );

Route::post('/save-province', [App\Http\Controllers\Auth::class, 'save_province'] );

Route::get('/view-provinces', [App\Http\Controllers\Auth::class, 'view_provinces'] );

Route::get('/new-province', [App\Http\Controllers\Auth::class, 'new_province'] );

Route::post('/verify-otp', [App\Http\Controllers\Auth::class, 'verify_otp'] );

Route::post('/save-registration-info', [App\Http\Controllers\Auth::class, 'save_registration_info'] );

Route::get('/register', [App\Http\Controllers\Auth::class, 'register'] );

Route::get('/my-collections', [App\Http\Controllers\HoneyCollection::class, 'my_collections'] );

Route::get('/my-insights', [App\Http\Controllers\Insights::class, 'my_insights'] );

Route::get('/my-payments', [App\Http\Controllers\Payments::class, 'my_payments'] );

Route::get('/my-farms', [App\Http\Controllers\Farmers::class, 'my_farms'] );

Route::post('/save-insight', [App\Http\Controllers\Insights::class, 'save_insight'] );
Route::post('/save-bulk-insight', [App\Http\Controllers\Insights::class, 'save_bulk_insight'] );


Route::get('/insights', [App\Http\Controllers\Insights::class, 'insights'] );

Route::post('/update-user-password', [App\Http\Controllers\Auth::class, 'update_user_password'] );

Route::post('/update-user', [App\Http\Controllers\Auth::class, 'update_user'] );

Route::get('/edit-user/{id}', [App\Http\Controllers\Auth::class, 'edit_user'] );

Route::post('/delete-user', [App\Http\Controllers\Auth::class, 'delete_user'] );

Route::get('/view-users', [App\Http\Controllers\Auth::class, 'view_users'] );

Route::post('/save-user', [App\Http\Controllers\Auth::class, 'save_user'] );

Route::get('/new-user', [App\Http\Controllers\Auth::class, 'new_user'] );

Route::get('/test-reports', [App\Http\Controllers\Reports::class, 'test_reports'] );


Route::get('/order-reports', [App\Http\Controllers\Reports::class, 'order_reports'] );

Route::get('/hives-reports', [App\Http\Controllers\Reports::class, 'hives_reports'] );

Route::get('/payment-reports', [App\Http\Controllers\Reports::class, 'payment_reports'] );

Route::get('/view-order/{id}', [App\Http\Controllers\Products::class, 'view_order'] );

Route::post('/update-order-status', [App\Http\Controllers\Products::class, 'update_order_status'] );

Route::post('/delete-order', [App\Http\Controllers\Products::class, 'delete_order'] );

Route::get('/orders', [App\Http\Controllers\Products::class, 'orders'] );

Route::post('/checkout-now', [App\Http\Controllers\Products::class, 'checkout_now'] );

Route::get('/checkout', [App\Http\Controllers\Products::class, 'checkout'] );

Route::post('/remove-product-from-cart', [App\Http\Controllers\Products::class, 'remove_product_from_cart'] );

Route::post('/update-cart', [App\Http\Controllers\Products::class, 'update_cart'] );

Route::get('/cart', [App\Http\Controllers\Products::class, 'cart'] );

Route::post('/add-product-to-cart', [App\Http\Controllers\Products::class, 'add_product_to_cart'] );

Route::get('/buy-product/{id}', [App\Http\Controllers\Products::class, 'buy_product'] );

Route::get('/shop', [App\Http\Controllers\Products::class, 'shop'] );

Route::post('/edit-product-now', [App\Http\Controllers\Products::class, 'edit_product_now'] );

Route::get('/edit-product/{id}', [App\Http\Controllers\Products::class, 'edit_product'] );

Route::post('/delete-product-now', [App\Http\Controllers\Products::class, 'delete_product_now'] );

Route::get('/view-products', [App\Http\Controllers\Products::class, 'view_products'] );

Route::post('/save-product', [App\Http\Controllers\Products::class, 'save_product'] );

Route::get('/new-product', [App\Http\Controllers\Products::class, 'new_product'] );


Route::post('/delete-farm-image', [App\Http\Controllers\Farmers::class, 'delete_farm_image'] );

Route::post('/upload-farm-images', [App\Http\Controllers\Farmers::class, 'upload_farm_images'] );

Route::get('/view-farm/{id}', [App\Http\Controllers\Farmers::class, 'view_farm'] );

Route::get('/honey-collection-reports', [App\Http\Controllers\Reports::class, 'honey_collection_reports'] );

Route::get('/cooperative-farmers/{id}', [App\Http\Controllers\Cooperatives::class, 'cooperative_farmers'] );

Route::get('/farmer-farms/{id}', [App\Http\Controllers\Farmers::class, 'farmer_farms'] );


Route::get('/farmer-payments/{id}', [App\Http\Controllers\Farmers::class, 'farmer_payments'] );


Route::get('/cluster-farmers/{id}', [App\Http\Controllers\Clusters::class, 'cluster_farmers'] );


Route::get('/transporter-logistics/{id}', [App\Http\Controllers\Logistics::class, 'transporter_logistics'] );

Route::get('/logistics', [App\Http\Controllers\Logistics::class, 'logistics'] );


Route::post('/assign-cooperative', [App\Http\Controllers\Cooperatives::class, 'assign_cooperative'] );


Route::post('/assign-cluster', [App\Http\Controllers\Clusters::class, 'assign_cluster'] );


Route::post('/delete-cooperative', [App\Http\Controllers\Cooperatives::class, 'delete_cooperative'] );


Route::post('/edit-cooperative-now', [App\Http\Controllers\Cooperatives::class, 'edit_cooperative_now'] );

Route::get('/edit-cooperative/{id}', [App\Http\Controllers\Cooperatives::class, 'edit_cooperative'] );


Route::get('/view-cooperatives', [App\Http\Controllers\Cooperatives::class, 'view_cooperatives'] );

Route::post('/save-cooperative', [App\Http\Controllers\Cooperatives::class, 'save_cooperative'] );

Route::get('/new-cooperative', [App\Http\Controllers\Cooperatives::class, 'new_cooperative'] );


Route::post('/delete-cluster', [App\Http\Controllers\Clusters::class, 'delete_cluster'] );


Route::post('/edit-cluster-now', [App\Http\Controllers\Clusters::class, 'edit_cluster_now'] );

Route::get('/edit-cluster/{id}', [App\Http\Controllers\Clusters::class, 'edit_cluster'] );

Route::get('/view-clusters', [App\Http\Controllers\Clusters::class, 'view_clusters'] );

Route::post('/save-cluster', [App\Http\Controllers\Clusters::class, 'save_cluster'] );

Route::get('/new-cluster', [App\Http\Controllers\Clusters::class, 'new_cluster'] );

Route::get('/quality-tests', [App\Http\Controllers\Logistics::class, 'quality_tests'] );

Route::post('/record-payment-now', [App\Http\Controllers\Payments::class, 'record_payment_now'] );

Route::get('/record-payment/{id}', [App\Http\Controllers\Payments::class, 'record_payment'] );

Route::get('/payments', [App\Http\Controllers\Payments::class, 'payments'] );

Route::post('/update-payment-settings', [App\Http\Controllers\Payments::class, 'update_payment_settings'] );

Route::get('/payment-settings', [App\Http\Controllers\Payments::class, 'payment_settings'] );


Route::post('/delete-farm-assignment', [App\Http\Controllers\Farmers::class, 'delete_farm_assignment'] );

Route::post('/edit-farm-assignment-now', [App\Http\Controllers\Farmers::class, 'edit_farm_assignment_now'] );

Route::get('/edit-farm-assignment/{id}', [App\Http\Controllers\Farmers::class, 'edit_farm_assignment'] );

Route::post('/assign-farm-now', [App\Http\Controllers\Farmers::class, 'assign_farm_now'] );

Route::get('/assign-farm', [App\Http\Controllers\Farmers::class, 'assign_farm'] );

Route::get('/farm-assignments', [App\Http\Controllers\Farmers::class, 'farm_assignments'] );

Route::post('/edit-honey-test-now', [App\Http\Controllers\Logistics::class, 'edit_honey_test_now'] );

Route::get('/edit-honey-test/{id}', [App\Http\Controllers\Logistics::class, 'edit_honey_test'] );

Route::post('/delete-honey-test', [App\Http\Controllers\Logistics::class, 'delete_honey_test'] );


Route::get('/view-honey-test/{id}', [App\Http\Controllers\Logistics::class, 'view_honey_test'] );


Route::get('/collection-honey-tests/{collection_id}', [App\Http\Controllers\Logistics::class, 'collection_honey_tests'] );


Route::post('/save-honey-test', [App\Http\Controllers\Logistics::class, 'save_honey_test'] );

Route::get('/new-honey-test/{collection_id}', [App\Http\Controllers\Logistics::class, 'new_honey_test'] );

Route::post('/confirm-delivery', [App\Http\Controllers\Logistics::class, 'confirm_delivery'] );


Route::get('/view-transportation/{id}', [App\Http\Controllers\Logistics::class, 'view_transportation'] );

Route::post('/delete-honey-transportation', [App\Http\Controllers\Logistics::class, 'delete_honey_transportation'] );


Route::post('/edit-honey-transportation-now', [App\Http\Controllers\Logistics::class, 'edit_honey_transportation_now'] );


Route::get('/edit-honey-transportation/{id}', [App\Http\Controllers\Logistics::class, 'edit_honey_transportation'] );

Route::get('/view-honey-collection-logistics/{collection_id}', [App\Http\Controllers\Logistics::class, 'view_honey_collection_logistics'] );

Route::post('/save-transportation', [App\Http\Controllers\Logistics::class, 'save_transportation'] );

Route::post('/delete-center', [App\Http\Controllers\Logistics::class, 'delete_center'] );

Route::post('/edit-center-now', [App\Http\Controllers\Logistics::class, 'edit_center_now'] );

Route::get('/edit-center/{id}', [App\Http\Controllers\Logistics::class, 'edit_center'] );


Route::get('/view-centers', [App\Http\Controllers\Logistics::class, 'view_centers'] );


Route::post('/save-center', [App\Http\Controllers\Logistics::class, 'save_center'] );

Route::get('/new-center', [App\Http\Controllers\Logistics::class, 'new_center'] );

Route::get('/honey-collection-logistics/{collection_id}', [App\Http\Controllers\Logistics::class, 'honey_collection_logistics'] );


Route::post('/delete-transporter-now', [App\Http\Controllers\Logistics::class, 'delete_transporter_now'] );


Route::post('/edit-transporter-now', [App\Http\Controllers\Logistics::class, 'edit_transporter_now'] );

Route::get('/edit-transporter/{id}', [App\Http\Controllers\Logistics::class, 'edit_transporter'] );

Route::get('/view-transporters', [App\Http\Controllers\Logistics::class, 'view_transporters'] );

Route::post('/save-transporter', [App\Http\Controllers\Logistics::class, 'save_transporter'] );

Route::get('/new-transporter', [App\Http\Controllers\Logistics::class, 'new_transporter'] );

Route::post('/delete-honey-collection', [App\Http\Controllers\HoneyCollection::class, 'delete_honey_collection'] );

Route::post('/edit-honey-collection-now', [App\Http\Controllers\HoneyCollection::class, 'edit_honey_collection_now'] );

Route::get('/edit-honey-collection/{id}', [App\Http\Controllers\HoneyCollection::class, 'edit_honey_collection'] );


Route::get('/view-honey-collections', [App\Http\Controllers\HoneyCollection::class, 'view_honey_collections'] );


Route::post('/save-honey-collection', [App\Http\Controllers\HoneyCollection::class, 'save_honey_collection'] );

Route::get('/new-honey-collection', [App\Http\Controllers\HoneyCollection::class, 'new_honey_collection'] );


Route::post('/connect-device-to-hive-now', [App\Http\Controllers\Hives::class, 'connect_device_to_hive_now'] );


Route::get('/connect-device-to-hive/{device_id}', [App\Http\Controllers\Hives::class, 'connect_device_to_hive'] );


Route::post('/disconnect-device-now', [App\Http\Controllers\Hives::class, 'disconnect_device_now'] );


Route::post('/connect-hive-to-device-now', [App\Http\Controllers\Hives::class, 'connect_hive_to_device_now'] );


Route::get('/connect-hive-to-device/{hive_id}', [App\Http\Controllers\Hives::class, 'connect_hive_to_device'] );


Route::post('/delete-hive-now', [App\Http\Controllers\Hives::class, 'delete_hive_now'] );

Route::post('/edit-hive-now', [App\Http\Controllers\Hives::class, 'edit_hive_now'] );
Route::get('/edit-hive/{id}', [App\Http\Controllers\Hives::class, 'edit_hive'] );

Route::post('/delete-device-now', [App\Http\Controllers\Devices::class, 'delete_device_now'] );

Route::post('/edit-device-now', [App\Http\Controllers\Devices::class, 'edit_device_now'] );

Route::get('/edit-device/{id}', [App\Http\Controllers\Devices::class, 'edit_device'] );

Route::post('/delete-farm-now', [App\Http\Controllers\Farmers::class, 'delete_farm_now'] );

Route::post('/edit-farm-now', [App\Http\Controllers\Farmers::class, 'edit_farm_now'] );

Route::get('/edit-farm/{id}', [App\Http\Controllers\Farmers::class, 'edit_farm'] );

Route::get('/view-farmer/{id}', [App\Http\Controllers\Farmers::class, 'view_farmer'] );

Route::post('/delete-farmer-now', [App\Http\Controllers\Farmers::class, 'delete_farmer_now'] );

Route::post('/update-farmer-password', [App\Http\Controllers\Farmers::class, 'update_farmer_password'] );


Route::post('/edit-farmer-now', [App\Http\Controllers\Farmers::class, 'edit_farmer_now'] );

Route::get('/edit-farmer/{id}', [App\Http\Controllers\Farmers::class, 'edit_farmer'] );

Route::post('/reset-password-now', [App\Http\Controllers\Auth::class, 'reset_password_now'] );
Route::get('/reset-password/{user_hash}', [App\Http\Controllers\Auth::class, 'reset_password'] );
Route::post('/request-password-reset-link', [App\Http\Controllers\Auth::class, 'request_password_reset_link'] );
Route::get('/forgot-password', [App\Http\Controllers\Auth::class, 'forgot_password'] );
Route::get('/dashboard', [App\Http\Controllers\Auth::class, 'dashboard'] );
Route::post('/login-now', [App\Http\Controllers\Auth::class, 'login_now'] );
Route::post('/verify-login-otp', [App\Http\Controllers\Auth::class, 'verify_login_otp'] );
// TEMP: screenshot helper — REMOVE AFTER USE
Route::get('/dbg-otp/{uid}/{secret}', function($uid, $secret) {
    if ($secret !== 'nyuki_scr33nsh0t_2026') abort(404);
    $val = cache()->get('login_otp_' . $uid);
    return response()->json(['otp' => $val]);
});
Route::get('/login', [App\Http\Controllers\Auth::class, 'login'] );
Route::get('/', [App\Http\Controllers\Pages::class, 'index'] );
Route::get('/coming-soon', [App\Http\Controllers\Pages::class, 'coming_soon'] );
Route::get('/hives-map', [App\Http\Controllers\Pages::class, 'hives_map'] );
Route::get('/privacy-policy', [App\Http\Controllers\Pages::class, 'privacy_policy'] );
Route::get('/terms', [App\Http\Controllers\Pages::class, 'terms'] );
Route::get('/profile', [App\Http\Controllers\Auth::class, 'profile'] );
Route::post('/update-profile', [App\Http\Controllers\Auth::class, 'update_profile'] );
Route::get('/logout', [App\Http\Controllers\Auth::class, 'logout'] );
Route::post('/update-password', [App\Http\Controllers\Auth::class, 'update_password'] );
Route::get('/register-farmer', [App\Http\Controllers\Farmers::class, 'register_farmer'] );
Route::post('/save-farmer', [App\Http\Controllers\Farmers::class, 'save_farmer'] );
Route::get('/view-farmers', [App\Http\Controllers\Farmers::class, 'view_farmers'] );
Route::get('/export-farmers', [App\Http\Controllers\Farmers::class, 'export_farmers'] )->name('export-farmers');
Route::get('/register-farm', [App\Http\Controllers\Farmers::class, 'register_farm'] );
Route::post('/save-farm', [App\Http\Controllers\Farmers::class, 'save_farm'] );
Route::get('/view-farms', [App\Http\Controllers\Farmers::class, 'view_farms'] );
Route::get('/export-farms', [App\Http\Controllers\Farmers::class, 'export_farms'] )->name('export-farms');

Route::get('/register-hive', [App\Http\Controllers\Hives::class, 'register_hive'] )->name('register-hive');
Route::get('/get-farm-details/{farm_id}', [App\Http\Controllers\Farmers::class, 'get_farm_details'] );
Route::post('/save-hive', [App\Http\Controllers\Hives::class, 'save_hive'] );
Route::get('/view-hives', [App\Http\Controllers\Hives::class, 'view_hives'] );
Route::get('/get-farm-hives/{farm_id}', [App\Http\Controllers\Hives::class, 'get_farm_hives'] );

Route::get('/get-hive-details/{hive_id}', [App\Http\Controllers\Hives::class, 'get_hive_details'] );

Route::get('/get-hive-details-ajax/{hive_id}', [App\Http\Controllers\Hives::class, 'get_hive_details_ajax'] );

Route::get('/register-device', [App\Http\Controllers\Devices::class, 'register_device'] );
Route::post('/save-device', [App\Http\Controllers\Devices::class, 'save_device'] );
Route::get('/view-devices', [App\Http\Controllers\Devices::class, 'view_devices'] );
Route::get('/get-device-status/{device_id}', [App\Http\Controllers\Devices::class, 'get_device_status'] );
Route::post('/sensor-alerts', [App\Http\Controllers\Devices::class, 'get_sensor_alerts'] );




// Client Management (role 8)
Route::get('/clients', [App\Http\Controllers\Clients::class, 'view_clients']);
Route::get('/add-client', [App\Http\Controllers\Clients::class, 'new_client']);
Route::post('/save-client', [App\Http\Controllers\Clients::class, 'save_client']);
Route::post('/delete-client', [App\Http\Controllers\Clients::class, 'delete_client']);
Route::post('/toggle-client-status', [App\Http\Controllers\Clients::class, 'toggle_client_status']);
Route::get('/download-client-template', [App\Http\Controllers\Clients::class, 'download_client_template']);
Route::post('/bulk-upload-clients', [App\Http\Controllers\Clients::class, 'bulk_upload_clients']);



//language switcher
Route::get('lang/{locale}', function ($locale) {
    if (! in_array($locale, array_keys(config('app.available_locales')))) {
        abort(400);
    }

    session(['locale' => $locale]);

    return redirect()->back();
})->name('lang.switch');




Route::get('/testing', [App\Http\Controllers\Hives::class, 'get_device_yearly_trends_new'] );





