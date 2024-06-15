<?php
defined('BASEPATH') or exit('No direct script access allowed');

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
$route['translate_uri_dashes'] = FALSE;
//login
$route['login']['GET'] = 'login/index';
$route['dangky']['GET'] = 'login/dangky';
$route['login-user']['POST'] = 'login/login';
$route['dangky-user']['POST'] = 'login/senddangky';

$route['dashboard']['GET'] = 'dashboardAdmin/index';
$route['logout']['GET'] = 'dashboardAdmin/logout';
$route['product']['GET'] = 'product/index';
$route['product/edit/(:any)']['GET'] = 'product/edit/$1';
$route['product/create']['GET'] = 'product/viewcreate';
$route['product/create']['POST'] = 'product/create';
$route['product/ban/(:any)']['GET'] = 'product/ban/$1';
$route['product/update/(:any)']['POST'] = 'product/update/$1';
//user
$route['user']['GET'] = 'user/index';
$route['user/edit/(:any)']['GET'] = 'user/edit/$1';
$route['user/update/(:any)']['POST'] = 'user/update/$1';
$route['user/editUser/(:any)']['POST'] = 'user/update/$1';

//loai
$route['loai']['GET'] = 'loai/index';
$route['loai/edit/(:any)']['GET'] = 'loai/edit/$1';
$route['loai/update/(:any)']['POST'] = 'loai/update/$1';
$route['loai/create']['GET'] = 'loai/viewcreate';
$route['loai/create']['POST'] = 'loai/create';

//donhang
$route['donhang']['GET'] = 'donhang/index';
$route['donhang/edit/(:any)']['GET'] = 'donhang/edit/$1';
$route['donhang/update/(:any)']['POST'] = 'donhang/update/$1';
$route['donhang/duyet/(:any)']['GET'] = 'donhang/duyet/$1';



// chi tiết sp
$route['chitietsp/(:any)']['GET'] = 'chitietsp/index/$1';

//add cart
$route['addCard/(:any)']['POST'] = 'chitietsp/addCard/$1';
// xem cart
$route['cart']['GET'] = 'cart/index';
$route['cart/remove/(:any)']['POST'] = 'cart/remove/$1';
$route['cart/removeAll']['POST'] = 'cart/removeAll';
$route['checkout']['GET'] = 'checkout/index';
$route['checkout/succsess']['GET'] = 'checkout/succsess';
$route['checkout/order']['POST'] = 'checkout/order';

// list sp
$route['collection/(:num)']['GET'] = 'collection/index/$1';
$route['collection']['GET'] = 'collection/index';
$route['search/(:num)']['GET'] = 'search/index/$1';
$route['search']['GET'] = 'search/index';
$route['collection/sort']['GET'] = 'collection/sort';
$route['category/(:any)/(:any)/(:any)']['GET'] = 'collection/category/$1/$2/$3';
$route['category/']['GET'] = 'collection/category/index';
$route['category/(:any)/(:any)']['GET'] = 'collection/category/$1/$2';

$route['profile']['GET'] = 'profile/index';
$route['editprofile']['POST'] = 'profile/edit';
$route['myOrders']['GET'] = 'profile/order';
$route['changepass']['GET'] = 'profile/changepass';
$route['changepass']['POST'] = 'profile/changePassword';

//thontin
$route['thongtin']['GET'] = 'thongtin/index';