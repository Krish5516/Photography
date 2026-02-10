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
|	$route['default_controller'] = 'welcome';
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

// Default route
$route['default_controller'] = 'dashboard';

// Authentication Routes
$route['login'] = 'auth/login';
$route['logout'] = 'auth/logout';
$route['forgot-password'] = 'auth/forgot_password';
$route['reset-password/(:any)'] = 'auth/reset_password/$1';
$route['change-password'] = 'auth/change_password';

// Dashboard
$route['dashboard'] = 'dashboard/index';

// Bookings
$route['bookings'] = 'bookings/index';
$route['bookings/view/(:num)'] = 'bookings/view/$1';
$route['bookings/create'] = 'bookings/create';
$route['bookings/edit/(:num)'] = 'bookings/edit/$1';
$route['bookings/delete/(:num)'] = 'bookings/delete/$1';
$route['bookings/update-status/(:num)'] = 'bookings/update_status/$1';
$route['bookings/add-payment/(:num)'] = 'bookings/add_payment/$1';
$route['bookings/add-task/(:num)'] = 'bookings/add_task/$1';
$route['bookings/calendar'] = 'bookings/calendar';
$route['bookings/generate-job-sheet/(:num)'] = 'bookings/generate_job_sheet/$1';
$route['bookings/export-csv'] = 'bookings/export_csv';

// Quotations
$route['quotations'] = 'quotations/index';
$route['quotations/view/(:num)'] = 'quotations/view/$1';
$route['quotations/add'] = 'quotations/add';
$route['quotations/edit/(:num)'] = 'quotations/edit/$1';
$route['quotations/delete/(:num)'] = 'quotations/delete/$1';
$route['quotations/send/(:num)'] = 'quotations/send/$1';
$route['quotations/generate-pdf/(:num)'] = 'quotations/generate_pdf/$1';
$route['quotations/download-pdf/(:num)'] = 'quotations/download_pdf/$1';
$route['quotations/convert-to-booking/(:num)'] = 'quotations/convert_to_booking/$1';
$route['quotations/update-status/(:num)/(:any)'] = 'quotations/update_status/$1/$2';
$route['quotations/get-packages-by-service-type'] = 'quotations/get_packages_by_service_type';
$route['quotations/calculate-charges'] = 'quotations/calculate_charges';

// Clients
$route['clients'] = 'clients/index';
$route['clients/view/(:num)'] = 'clients/view/$1';
$route['clients/add'] = 'clients/add';
$route['clients/edit/(:num)'] = 'clients/edit/$1';
$route['clients/delete/(:num)'] = 'clients/delete/$1';
$route['clients/add-note/(:num)'] = 'clients/add_note/$1';
$route['clients/search'] = 'clients/search';

// Employees
$route['employees'] = 'employees/index';
$route['employees/view/(:num)'] = 'employees/view/$1';
$route['employees/add'] = 'employees/create';
$route['employees/create'] = 'employees/create';
$route['employees/edit/(:num)'] = 'employees/edit/$1';
$route['employees/delete/(:num)'] = 'employees/delete/$1';
$route['employees/update-availability'] = 'employees/update_availability';
$route['employees/get-by-role-type'] = 'employees/get_by_role_type';
$route['employees/check-availability'] = 'employees/check_availability';

// Service Types
$route['service-types'] = 'service_types/index';
$route['service-types/view/(:num)'] = 'service_types/view/$1';
$route['service-types/add'] = 'service_types/add';
$route['service-types/edit/(:num)'] = 'service_types/edit/$1';
$route['service-types/delete/(:num)'] = 'service_types/delete/$1';

// Packages
$route['packages'] = 'packages/index';
$route['packages/view/(:num)'] = 'packages/view/$1';
$route['packages/add'] = 'packages/add';
$route['packages/edit/(:num)'] = 'packages/edit/$1';
$route['packages/delete/(:num)'] = 'packages/delete/$1';
$route['packages/get-by-service-type/(:num)'] = 'packages/get_by_service_type/$1';

// Equipment
$route['equipment'] = 'equipment/index';
$route['equipment/view/(:num)'] = 'equipment/view/$1';
$route['equipment/add'] = 'equipment/add';
$route['equipment/edit/(:num)'] = 'equipment/edit/$1';
$route['equipment/delete/(:num)'] = 'equipment/delete/$1';
$route['equipment/update-status'] = 'equipment/update_status';
$route['equipment/check-availability'] = 'equipment/check_availability';

// Locations
$route['locations'] = 'locations/index';
$route['locations/view/(:num)'] = 'locations/view/$1';
$route['locations/add'] = 'locations/add';
$route['locations/edit/(:num)'] = 'locations/edit/$1';
$route['locations/delete/(:num)'] = 'locations/delete/$1';
$route['locations/search'] = 'locations/search';

// Tax/Charges
$route['tax-charges'] = 'tax_charges/index';
$route['tax-charges/add'] = 'tax_charges/add';
$route['tax-charges/edit/(:num)'] = 'tax_charges/edit/$1';
$route['tax-charges/delete/(:num)'] = 'tax_charges/delete/$1';

// Tasks
$route['tasks'] = 'tasks/index';
$route['tasks/view/(:num)'] = 'tasks/view/$1';
$route['tasks/update-status/(:num)/(:any)'] = 'tasks/update_status/$1/$2';
$route['tasks/my-tasks'] = 'tasks/my_tasks';

// Invoices
$route['invoices'] = 'invoices/index';
$route['invoices/view/(:num)'] = 'invoices/view/$1';
$route['invoices/generate/(:num)'] = 'invoices/generate/$1';
$route['invoices/download/(:num)'] = 'invoices/download/$1';
$route['invoices/mark-as-paid/(:num)'] = 'invoices/mark_as_paid/$1';

// Job Sheets
$route['job-sheets/view/(:num)'] = 'job_sheets/view/$1';
$route['job-sheets/print/(:num)'] = 'job_sheets/print/$1';

// Reports
$route['reports/bookings'] = 'reports/bookings';
$route['reports/revenue'] = 'reports/revenue';
$route['reports/employees'] = 'reports/employees';
$route['reports/quotation-conversion'] = 'reports/quotation_conversion';
$route['reports/client-history'] = 'reports/client_history';
$route['reports/equipment-usage'] = 'reports/equipment_usage';
$route['reports/expenses'] = 'reports/expenses';

// Roles and Permissions
$route['roles'] = 'roles/index';
$route['roles/add'] = 'roles/add';
$route['roles/edit/(:num)'] = 'roles/edit/$1';
$route['roles/delete/(:num)'] = 'roles/delete/$1';
$route['roles/permissions/(:num)'] = 'roles/permissions/$1';

// Settings
$route['settings'] = 'settings/index';
$route['settings/company'] = 'settings/company';
$route['settings/email'] = 'settings/email';
$route['settings/update'] = 'settings/update';

// Profile
$route['profile'] = 'profile/index';
$route['profile/update'] = 'profile/update';

// Error pages
$route['404_override'] = 'errors/page_missing';
$route['translate_uri_dashes'] = TRUE;
