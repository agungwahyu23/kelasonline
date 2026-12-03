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
// $route['tes'] = 'transaction/checkout';
$route['default_controller'] = 'home';
// $route['about'] = 'home/about';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

// authentication
$route['login'] = 'auth/login';
$route['register'] = 'auth/register';
$route['logout'] = 'auth/logout';
$route['logout_member'] = 'auth/logout_member';

$route['course'] = 'home/course';
$route['detail-course/(:any)'] = 'home/course_detail/$1';

$route['syarat-ketentuan'] = 'home/syarat_ketentuan';
$route['kebijakan-privasi'] = 'home/kebijakan_privasi';


// ================ route admin ================ //
$route['dashboard'] = 'dashboard'; 
$route['home'] = 'dashboard/home'; 
$route['my-course'] = 'dashboard/my_course';
$route['my-certificates'] = 'dashboard/my_certificates';
$route['certificate/view/(:num)'] = 'dashboard/view_certificate/$1'; 

$route['categories'] = 'categories'; 
$route['categories/list'] = 'categories/list'; 
$route['categories/create'] = 'categories/create'; 
$route['categories/edit/(:any)'] = 'categories/edit/$1'; 

$route['classes'] = 'classes'; 
$route['classes/list'] = 'classes/list'; 
$route['classes/create'] = 'classes/create'; 
$route['classes/edit/(:any)'] = 'classes/edit/$1'; 

$route['user'] = 'user'; 
$route['user/list'] = 'user/list'; 
$route['user/create'] = 'user/create'; 
$route['user/edit/(:any)'] = 'user/edit/$1';

$route['student'] = 'student'; 
$route['student/list'] = 'student/list'; 
$route['student/edit/(:any)'] = 'student/edit/$1';

$route['transaction'] = 'transaction'; 
$route['transaction/list'] = 'transaction/list'; 
$route['transaction/create'] = 'transaction/create'; 
$route['transaction/edit/(:any)'] = 'transaction/edit/$1';
$route['transaction/process_to_checkout'] = 'transaction/process_to_checkout';
$route['transaction/checkout'] = 'transaction/checkout';

$route['section/index/(:any)'] = 'section/index/$1'; 
$route['section/list'] = 'section/list'; 
$route['section/create/(:any)'] = 'section/create/$1'; 
$route['section/edit/(:any)'] = 'section/edit/$1'; 

// ================ route transcation ================ //
$route['add_cart/(:any)'] = 'transaction/add_cart/$1';
$route['cart'] = 'transaction/cart';

//  ============= course play ============= //
$route['course/learn/(:num)'] = 'course/learn/$1';
$route['course/learn/(:num)/(:num)/(video|quiz)/(:num)'] = 'course/learn/$1/$2/$3/$4';

$route['course/complete/(:any)/(:any)/(:any)'] = 'course/complete/$1/$2/$3';
$route['course/finish/(:any)'] = 'course/finish/$1';

// route quiz
$route['quiz'] = 'quiz'; 
$route['quiz/list'] = 'quiz/list'; 
$route['quiz/create'] = 'quiz/create'; 
$route['quiz/edit/(:any)'] = 'quiz/edit/$1';

// route question quiz
$route['quiz_question/(:num)'] = 'quiz_question/index/$1';
$route['quiz_question/create/(:num)'] = 'quiz_question/create/$1';

// route quiz frontend
$route['quiz/take/(:num)'] = 'quiz/take_quiz/$1';

// setting
$route['setting'] = 'dashboard/setting';
$route['profile'] = 'user/profile';

// diskon
$route['discount'] = 'discount'; 
$route['discount/list'] = 'discount/list'; 
$route['discount/create'] = 'discount/create'; 
$route['discount/edit/(:any)'] = 'discount/edit/$1'; 

// available_schedule
$route['available_schedule'] = 'available_schedule';
$route['available_schedule/list'] = 'available_schedule/list';
$route['available_schedule/create'] = 'available_schedule/create';
$route['available_schedule/edit/(:any)'] = 'available_schedule/edit/$1';

// schedule
$route['appointment'] = 'schedule';
$route['schedule/list'] = 'schedule/list';
$route['schedule/create'] = 'schedule/create';
$route['schedule/edit/(:any)'] = 'schedule/edit/$1';

// $route['about'] = 'home/about';

$route['page/(:any)'] = 'page/view/$1';

// ============= ROUTE CMS ===============
// page
$route['cms/pages'] = 'cms/pages';
$route['cms/pages/create'] = 'cms/pages/create';
$route['cms/pages/edit/(:any)'] = 'cms/pages/edit/$1';

// section
$route['cms/pages/sections/(:any)'] = 'cms/pages/sections/$1';

// menu
$route['cms/menu'] = 'cms/menu';
$route['cms/menu/create'] = 'cms/menu/create';
$route['cms/menu/edit/(:any)'] = 'cms/menu/edit/$1';

// setting
$route['settings'] = 'setting';
$route['settings/list'] = 'setting/list';
$route['settings/create'] = 'setting/create';
$route['settings/edit/(:any)'] = 'setting/edit/$1';

$route['settings/footer'] = 'setting/footer';
$route['settings/slider'] = 'setting/slider';

// report
$route['report'] = 'report';
$route['report/list'] = 'report/list';

// ROLE MANAJEMEN
$route['roles'] = 'role';
$route['roles/list'] = 'role/list';
$route['roles/create'] = 'role/create';
$route['roles/edit/(:any)'] = 'role/edit/$1';

$route['permissions'] = 'Permission_controller';
$route['permissions/list'] = 'Permission_controller/list';
$route['permissions/create'] = 'Permission_controller/create';
$route['permissions/edit/(:any)'] = 'Permission_controller/edit/$1';

$route['user-roles'] = 'user_role';
$route['user-roles/list'] = 'user_role/list';
$route['user-roles/create'] = 'user_role/create';
$route['user-roles/edit/(:any)'] = 'user_role/edit/$1';

// LOG HISTORY
$route['log-history'] = 'log_history'; 
$route['log-history/list'] = 'log_history/list'; 
$route['log-history/create'] = 'log_history/create'; 
$route['log-history/edit/(:any)'] = 'log_history/edit/$1'; 

// Aprroval
$route['approval-request'] = 'approval_request'; 
$route['approval-request/list'] = 'approval_request/list'; 
$route['approval-request/create'] = 'approval_request/create'; 
$route['approval-request/edit/(:any)'] = 'approval_request/edit/$1'; 

$route['chatbot/suggestions'] = 'chatbot/suggestions';
$route['chatbot/ask'] = 'chatbot/ask';

$route['chatbot'] = 'chatbot'; 
$route['chatbot/list'] = 'chatbot/list'; 
$route['chatbot/create'] = 'chatbot/create'; 
$route['chatbot/edit/(:any)'] = 'chatbot/edit/$1';

// ==========================================
// Custom Routes untuk Fitur Notifikasi
// ==========================================

$route['ajax/notifikasi/list']         = 'notification/get_list';
$route['ajax/notifikasi/tandai-semua'] = 'notification/mark_all_read';

$route['notifikasi/buka/(:num)']       = 'notification/redirect/$1';

$route['auth/verify_email/(:any)'] = 'auth/verify_email/$1';
$route['my-notifications'] = 'dashboard/my_notifications';

// Kontak
$route['home/submit_contact'] = 'home/submit_contact';
$route['contact'] = 'contact'; 
$route['contact/list'] = 'contact/list'; 
$route['contact/detail/(:any)'] = 'contact/detail/$1';