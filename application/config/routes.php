<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|	example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|	https://codeigniter.com/userguide3/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There are three reserved routes:
|

|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router which controller/method to use if those
| provided in the URL cannot be matched to a valid route.
|
|	$route['translate_uri_dashes'] = FALSE;
|
| This is not exactly a route, but allows you to automatically route
| controller and method names that contain dashes. '-' isn't a valid
| class or method name character, so it requires translation.
| When you set this option to TRUE, it will replace ALL dashes in the
| controller and method URI segments.
|
| Examples:	my-controller/index	-> my_controller/index
|		my-controller/my-method	-> my_controller/my_method
*/
$route['default_controller'] = 'landing';
$route['privacy-policy'] = 'landing/privacy_policy';
$route['terms-and-conditions'] = 'landing/terms_and_conditions';
$route['refund-policy'] = 'landing/refund_policy';

$route['admin/sign_up'] = 'admin/login/sign_up';
$route['admin/login'] = 'admin/login';
$route['admin'] = 'admin/login';
$route['super-admin/dashboard'] = 'superadmin/dashboard/index';
$route['super-admin/admin-list'] = 'superadmin/dashboard/admin_list';
$route['super-admin/admin-details/(:num)'] = 'superadmin/dashboard/admin_details/$1';
$route['super-admin/plan'] = 'superadmin/dashboard/plan';
$route['super-admin/plan/update'] = 'superadmin/dashboard/update_plan_catalog';
$route['super-admin/admin-status/(:num)'] = 'superadmin/dashboard/toggle_admin_status/$1';
$route['change_password'] = 'admin/login/change_password';
$route['change_password/update'] = 'admin/login/change_password_update';
$route['reset_password_page'] = 'admin/login/reset_password_page';
$route['reset_password']      = 'admin/login/reset_password';  // API POST
$route['update_password'] = 'admin/login/update_password';
$route['dashboard'] = 'dashboard/index';
$route['admin/stock'] = 'admin/stock';
$route['admin/stock/add'] = 'admin/stock/add';
$route['admin/stock/listing'] = 'admin/stock/listing';
$route['admin/stock/save'] = 'admin/stock/save';
$route['admin/plan'] = 'admin/plan/index';
$route['admin/plan/activate/(:any)'] = 'admin/plan/activate/$1';
$route['admin/plan/create-order'] = 'admin/plan/create_order';
$route['admin/plan/create_order'] = 'admin/plan/create_order';
$route['admin/plan/verify-payment'] = 'admin/plan/verify_payment';
$route['admin/plan/verify_payment'] = 'admin/plan/verify_payment';
$route['admin/plan/sync-payment'] = 'admin/plan/sync_payment';
$route['admin/plan/sync_payment'] = 'admin/plan/sync_payment';
$route['admin/plan/payment-failed'] = 'admin/plan/payment_failed';
$route['admin/plan/payment_failed'] = 'admin/plan/payment_failed';

$route['admin/send-login-otp'] = 'admin/login/send_login_otp';
$route['admin/check-mobile'] = 'admin/login/check_mobile';
$route['admin/verify-login-otp'] = 'admin/login/verify_login_otp';
$route['admin/register-send-otp'] = 'admin/login/sign_up';
$route['admin/verify-register-otp'] = 'admin/login/verify_register_otp';
$route['admin/resend-otp/(:any)'] = 'admin/login/resend_otp/$1';

$route['admin/(:any)'] = 'admin/$1';
$route['admin/(:any)/(:any)'] = 'admin/$1/$2';

$route['admin/catalog/edit/(:num)'] = 'admin/catalog/edit/$1';
$route['admin/catalog/update/(:num)'] = 'admin/catalog/update/$1';
$route['admin/catalog/delete/(:num)'] = 'admin/catalog/delete/$1';


$route['admin/orders/check_customer_mobile'] = 'admin/orders/check_customer_mobile';
$route['admin/orders/search_customers'] = 'admin/orders/search_customers';
$route['admin/orders/search_customer_orders'] = 'admin/orders/search_customers';
$route['admin/orders/order_list'] = 'admin/orders/order_list';
$route['admin/orders/new_order'] = 'admin/orders/new_order';
$route['admin/orders/add'] = 'admin/orders/new_order';
$route['admin/orders/save_order'] = 'admin/orders/save_order';
$route['admin/orders/view/(:num)'] = 'admin/orders/view/$1';
$route['admin/orders/edit/(:num)'] = 'admin/orders/edit/$1';
$route['admin/orders/delete/(:num)'] = 'admin/orders/delete/$1';
$route['admin/orders/customer/(:num)'] = 'admin/orders/customer/$1';
$route['admin/orders/edit_customer/(:num)'] = 'admin/orders/edit_customer/$1';
$route['admin/orders/update_customer/(:num)'] = 'admin/orders/update_customer/$1';
$route['admin/orders/delete_customer/(:num)'] = 'admin/orders/delete_customer/$1';
$route['admin/orders/update_order_emi'] = 'admin/orders/update_order_emi';
$route['admin/orders/update_order'] = 'admin/orders/update_order';
$route['admin/orders/update_emi/(:num)'] = 'admin/orders/update_emi/$1';
$route['admin/orders/update_service/(:num)'] = 'admin/orders/update_service/$1';
$route['admin/amc'] = 'admin/amc/index';
$route['admin/amc/add'] = 'admin/amc/add';
$route['admin/amc/view/(:num)'] = 'admin/amc/view/$1';
$route['admin/amc/edit/(:num)'] = 'admin/amc/edit/$1';
$route['admin/amc/save'] = 'admin/amc/save';
$route['admin/amc/update/(:num)'] = 'admin/amc/update/$1';
$route['admin/amc/delete/(:num)'] = 'admin/amc/delete/$1';
$route['admin/amc/customer_products/(:num)'] = 'admin/amc/customer_products/$1';
$route['admin/product/view/(:num)'] = 'admin/product/view/$1';
$route['admin/complaint'] = 'admin/complaint/index';
$route['admin/complaint/view/(:num)'] = 'admin/complaint/view/$1';
$route['admin/complaint/update_status/(:num)'] = 'admin/complaint/update_status/$1';
$route['admin/complaint/mark_done/(:num)'] = 'admin/complaint/mark_done/$1';
$route['admin/complaint/update_status/(:num)/(:num)'] = 'admin/complaint/update_status/$1/$2';
$route['admin/complaint/delete/(:num)'] = 'admin/complaint/delete/$1';
$route['admin/catalog/add'] = 'admin/catalog/add';
$route['admin/catalog'] = 'admin/catalog/index';
$route['catalog/generate_qr'] = 'admin/catalog/generate_qr';
$route['catalog/view/(:num)/(:num)'] = 'admin/catalog/view/$1/$2';
$route['catalog/view/(:num)'] = 'admin/catalog/view/$1';
$route['publiccatalog/view/(:num)/(:num)'] = 'publiccatalog/view/$1/$2';
$route['publiccatalog/view/(:num)'] = 'publiccatalog/view/$1';
$route['publiccatalog/product_detail/(:num)'] = 'publiccatalog/product_detail/$1';
$route['profile'] = 'profile/index';
$route['publiccomplaint/form/(:num)'] = 'publiccomplaint/form/$1';
$route['publiccomplaint/save/(:num)'] = 'publiccomplaint/save/$1';
$route['complaint/(:num)'] = 'publiccomplaint/form/$1';
$route['complaint/save/(:num)'] = 'publiccomplaint/save/$1';
$route['order/view/(:num)'] = 'publiccomplaint/order/$1';


$route['admin/emi'] = 'admin/emi/index';
$route['admin/emi/view/(:num)'] = 'admin/emi/view/$1';
$route['admin/emi/mark_paid/(:num)'] = 'admin/emi/mark_paid/$1';

$route['admin/service'] = 'admin/service/index';
$route['admin/service/add'] = 'admin/service/add';
$route['admin/service/save'] = 'admin/service/save';
$route['admin/service/view/(:num)'] = 'admin/service/view/$1';
$route['admin/service/mark_done/(:num)'] = 'admin/service/mark_done/$1';
$route['admin/service/search_customers'] = 'admin/service/search_customers';
$route['delete_account'] = 'landing/delete_account';






















// API ROUTE 
$route['api'] = 'api/api/index';
$route['api/register/send-otp']   = 'api/auth/register_send_otp';
$route['api/register/verify-otp'] = 'api/auth/verify_register_otp';

$route['api/login']               = 'api/auth/login';
$route['api/login/send-otp']      = 'api/auth/login_send_otp';
$route['api/login/verify-otp']    = 'api/auth/verify_login_otp';
$route['api/forgot-password'] = 'api/auth/forgot_password';
$route['api/me'] = 'api/auth/me';
$route['api/logout'] = 'api/auth/logout';
$route['api/change-password'] = 'api/auth/change_password';
$route['api/category/list'] = 'api/auth/category_list';
$route['api/category/add'] = 'api/auth/add_category';
$route['api/category/edit'] = 'api/auth/edit_category';
$route['api/category/edit/(:num)'] = 'api/auth/edit_category/$1';
$route['api/category/delete'] = 'api/auth/delete_category';
$route['api/category/delete/(:num)'] = 'api/auth/delete_category/$1';
$route['api/product/list'] = 'api/auth/product_list';
$route['api/product/details/(:num)'] = 'api/auth/product_details/$1';
$route['api/product/add'] = 'api/auth/add_product';
$route['api/product/edit'] = 'api/auth/edit_product';
$route['api/product/edit/(:num)'] = 'api/auth/edit_product/$1';
$route['api/product/delete'] = 'api/auth/delete_product';
$route['api/product/delete/(:num)'] = 'api/auth/delete_product/$1';
$route['api/catalog/list'] = 'api/auth/catalog_list';
$route['api/catalog/add'] = 'api/auth/add_catalog';
$route['api/catalog/edit'] = 'api/auth/edit_catalog';
$route['api/catalog/edit/(:num)'] = 'api/auth/edit_catalog/$1';
$route['api/catalog/delete'] = 'api/auth/delete_catalog';
$route['api/catalog/delete/(:num)'] = 'api/auth/delete_catalog/$1';
$route['api/profile/details'] = 'api/auth/profile_details';
$route['api/profile/edit'] = 'api/auth/edit_profile';
$route['api/complaint/list'] = 'api/auth/complaint_list';
$route['api/complaint/details/(:num)'] = 'api/auth/complaint_details/$1';
$route['api/complaint-details/(:num)'] = 'api/auth/complaint_details/$1';
$route['api/complaint/add'] = 'api/auth/add_complaint';
$route['api/complaint/status'] = 'api/auth/update_complaint_status';
$route['api/complaint/status/(:num)'] = 'api/auth/update_complaint_status/$1';
$route['api/complaint/delete'] = 'api/auth/delete_complaint';
$route['api/complaint/delete/(:num)'] = 'api/auth/delete_complaint/$1';
$route['api/amc/list'] = 'api/auth/amc_list';
$route['api/amc/details/(:num)'] = 'api/auth/amc_details/$1';
$route['api/amc/add'] = 'api/auth/add_amc';
$route['api/amc/update'] = 'api/auth/update_amc';
$route['api/amc/update/(:num)'] = 'api/auth/update_amc/$1';
$route['api/amc/edit'] = 'api/auth/update_amc';
$route['api/amc/edit/(:num)'] = 'api/auth/update_amc/$1';
$route['api/amc/delete'] = 'api/auth/delete_amc';
$route['api/amc/delete/(:num)'] = 'api/auth/delete_amc/$1';
$route['api/customer/list'] = 'api/auth/customer_list';
$route['api/customer/add'] = 'api/auth/add_customer';
$route['api/customer/details/(:num)'] = 'api/auth/customer_details/$1';
$route['api/customer/edit'] = 'api/auth/edit_customer';
$route['api/customer/edit/(:num)'] = 'api/auth/edit_customer/$1';
$route['api/customer/delete'] = 'api/auth/delete_customer';
$route['api/customer/delete/(:num)'] = 'api/auth/delete_customer/$1';
$route['api/service/list'] = 'api/auth/service_list';
$route['api/service/details/(:num)'] = 'api/auth/service_details/$1';
$route['api/service/add'] = 'api/auth/add_custom_service';
$route['api/service/edit'] = 'api/auth/edit_custom_service';
$route['api/service/edit/(:num)'] = 'api/auth/edit_custom_service/$1';
$route['api/service/update'] = 'api/auth/update_service';
$route['api/service/update/(:num)'] = 'api/auth/update_service/$1';
$route['api/emi/list'] = 'api/auth/emi_list';
$route['api/emi/details/(:num)'] = 'api/auth/emi_details/$1';
$route['api/emi/update'] = 'api/auth/update_emi';
$route['api/emi/update/(:num)'] = 'api/auth/update_emi/$1';
$route['api/dashboard'] = 'api/auth/dashboard';
// $route['api/plan/save'] = 'api/auth/save_plan';
$route['api/profile'] = 'api/api/profile';
$route['api/orders'] = 'api/auth/order_list';
$route['api/order/list'] = 'api/auth/order_list';
$route['api/order_list'] = 'api/auth/order_list';
$route['api/order/add'] = 'api/auth/add_order';
$route['api/add_order'] = 'api/auth/add_order';
$route['api/order/details/(:num)'] = 'api/auth/order_details/$1';
$route['api/order_details/(:num)'] = 'api/auth/order_details/$1';
$route['api/order/edit'] = 'api/auth/edit_order';
$route['api/order/edit/(:num)'] = 'api/auth/edit_order/$1';
$route['api/edit_order'] = 'api/auth/edit_order';
$route['api/edit_order/(:num)'] = 'api/auth/edit_order/$1';
$route['api/order/delete'] = 'api/auth/delete_order';
$route['api/order/delete/(:num)'] = 'api/auth/delete_order/$1';
$route['api/delete_order'] = 'api/auth/delete_order';
$route['api/delete_order/(:num)'] = 'api/auth/delete_order/$1';
$route['api/order/whatsapp/(:num)'] = 'api/auth/send_order_whatsapp/$1';
$route['api/get_plan'] = 'api/auth/get_plans';
$route['api/plans'] = 'api/auth/get_plans';
$route['api/buy_plan'] = 'api/auth/buy_plan';
$route['api/plan/create-order'] = 'api/auth/buy_plan';
$route['api/callback_plan'] = 'api/auth/verify_payment';
$route['api/plan/verify-payment'] = 'api/auth/verify_payment';
$route['api/plan/sync-payment'] = 'api/auth/sync_payment';
$route['api/plan/failed'] = 'api/auth/payment_failed';
$route['api/check_plan'] = 'api/auth/check_plan';

$route['api/save_device_token'] = 'api/auth/save_device_token';
$route['api/get_notification'] = 'api/auth/get_notification';
$route['api/read_notification/(:num)']   = 'api/auth/read_notification/$1';
$route['api/read_all_notifications']     = 'api/auth/read_all_notifications';
$route['api/delete_notification/(:num)'] = 'api/auth/delete_notification/$1';
$route['api/get_customer'] = 'api/auth/get_customer';
$route['api/terms_condition'] = 'api/auth/terms_condition';
$route['api/privacy_policy'] = 'api/auth/privacy_policy';
$route['api/refund_policy'] = 'api/auth/refund_policy';
$route['api/delete_account'] = 'api/auth/delete_account';
$route['api/get_profile'] = 'api/auth/get_profile';
$route['api/update_profile'] = 'api/auth/update_profile';
$route['api/forgot_password'] = 'api/auth/forgot_password';
$route['api/test_notification'] = 'api/auth/test_notification';
$route['api/check_push_receipts'] = 'api/auth/check_push_receipts';
$route['api/notification_diagnostics'] = 'api/auth/notification_diagnostics';
$route['api/notification_settings'] = 'api/auth/notification_settings';
$route['api/notification_schedule'] = 'api/auth/notification_schedule';
$route['api/cron/service-notifications'] = 'api/auth/service_notification_cron';
$route['api/cron/emi-notifications'] = 'api/auth/emi_notification_cron';
$route['api/cron/amc-notifications'] = 'api/auth/amc_notification_cron';
$route['api/cron/plan-notifications'] = 'api/auth/plan_notification_cron';
$route['api/cron/daily-notifications'] = 'api/auth/daily_notification_cron';
$route['api/cron/expire-plan-tokens'] = 'api/auth/expire_plan_tokens';






$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;
 