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
$route['default_controller'] = 'home';
$route['404_override'] = '';
$route['step1-login'] = 'home/step1Login';
$route['create_challenge'] = 'home/create_challenge';
$route['join-challenge'] = 'home/join_challenge';
$route['apply-scholarship'] = 'home/applyScholarshipNew';
$route['join-challenge/(:any)'] = 'home/join_challenge_by_uri/$1';
$route['live_challenges'] = 'home/live_challenges';
$route['book/(:any)'] = 'course/book/$1';
$route['watch-video/(:any)'] = 'course/watchVideo/$1';
$route['test-series/(:any)'] = 'home/test_series/$1';
$route['view-exam-detail/(:any)'] = 'home/view_exam_detail/$1';
$route['series-wise-exams/(:any)'] = 'home/series_wise_exam/$1';
$route['contact-us']='home/contact';
$route['about-us']='home/about';
$route['explore']='home/explore';
$route['login']='home/login';
$route['registration']='home/registration';
$route['cancellation']='home/cancellation';
$route['privacy-policy']='home/privacy_policy';
$route['Terms-and-conditions']='home/conditions';
$route['license-and-copyright']='home/copyright';
$route['offline-course/(:any)']='home/frenchise/$1';
$route['exam/(:any)']='home/enrollExams/$1';
$route['view-course/(:any)']='home/view_course/$1';
$route['logout']='home/logout';
$route['exam-History']='home/examHistory';
$route['form']='home/form';
$route['blogs']='home/blogs';
$route['admin/scholarship-question']='admin/scholarship';
$route['scholarship/online-exam-user/(:any)']='scholarship/online_exam_user';
$route['scholarship/answer-key/(:any)']='scholarship/answer_key/$1';
$route['admin/edit-question/(:any)']='admin/manage_questions/$1';
$route['admin/edit-scholarship/(:any)']='admin/manage_scholarship/$1';
$route['admin/edit-dpp-exam/(:any)']='admin/manage_dpp_list/$1';
$route['apply/scholarship-test-apply-list']='scholarship/sch_list_show';
$route['offline-courses']='home/MoreOffline';
$route['my-activity']='home/my_activity';
$route['home/student_assignments_view/(:any)']='home/student_assignments_view/$1';
$route['faqs-home/Faq']='home/faqs_home';
$route['our-teachers/faculty']='home/teachers_home';
$route['translate_uri_dashes'] = FALSE;
