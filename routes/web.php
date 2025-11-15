<?php

use App\Controllers\Controller;
use App\Controllers\AuthController as Auth;
use App\Controllers\CouponController;
use App\Controllers\EarningsController;
use App\Controllers\GamesController;
use App\Controllers\HomeController;
use App\Controllers\MarketPlaceController;
use App\Controllers\OrderController;
use App\Controllers\PaymentController;
use App\Controllers\ProfileController;
use App\Controllers\SharesController;
use App\Controllers\SkillsController;
use App\Controllers\TeamsController;
use App\Controllers\WithdrawalController;
use App\Services\RedisService;

$redis = new RedisService();
$redis::init();

Route::get('/test', ['App\Middlewares\RateLimiter', 'log']);

Route::get('/restricted', function($request) {
	ProfileController::restrictedView($request);
});

Route::get('/', function($request) {
	HomeController::homeView($request);
});

Route::get('/services', function($request) {
	Controller::createView("screens/services/Services");
});

Route::get('/blog', function($request) {
	Controller::createView("screens/blog/Blog");
});

Route::get('/about-us', function($request) {
	Controller::createView("screens/about/About");
});

Route::get('/contact-us', function($request) {
	Controller::createView("screens/contact/Contact");
});


Route::get('/accounts/:id', function($request) {
	HomeController::accountView($request);
});

Route::get('/signup', ['App\Middlewares\RateLimiter', 'log'], ['App\Controllers\AuthController', 'signupView']);
Route::post('/signup', ['App\Middlewares\RateLimiter', 'log'], ['App\Controllers\AuthController', 'register']);

Route::get('/signin', ['App\Middlewares\RateLimiter', 'log'], ['App\Controllers\AuthController', 'loginView']);
Route::post('/signin', ['App\Middlewares\RateLimiter', 'log'], ['App\Controllers\AuthController', 'login']);


// Orders

Route::get('/orders/export', ['App\Middlewares\RateLimiter', 'log'], ['App\Middlewares\Authentication', 'checkWeb'], function($request) {
	OrderController::exportAccount($request);
});

// Post
Route::get('/post/:postId', ['App\Middlewares\RateLimiter', 'log'], function($request) {
	Controller::createView("screens/post/Post",["postId"=> $request->params->postId]);
});

Route::post('/sponsored/:permalink', ['App\Middlewares\RateLimiter', 'log'], ['App\Middlewares\Authentication', 'checkWeb'],['App\Controllers\PostController', 'shareSponsored']);



// Forgot Password
Route::get('/password/forgot', ['App\Middlewares\RateLimiter', 'log'], function($request) {
	Auth::forgotPasswordView($request);
});
Route::post('/password/forgot', ['App\Middlewares\RateLimiter', 'log'], function($request) {
	Auth::forgotPassword($request);
});

// Reset password
Route::get('/password/reset', ['App\Middlewares\RateLimiter', 'log'], function($request) {
	Auth::resetPasswordView($request);
});
Route::post('/password/reset', ['App\Middlewares\RateLimiter', 'log'], function($request) {
	Auth::resetPassword($request);
});

Route::get('/dashboard', ['App\Middlewares\RateLimiter', 'log'], ['App\Middlewares\Authentication', 'checkWeb'], function($request) {
	ProfileController::dashboardView($request);
});
Route::get('/dashboard/orders', ['App\Middlewares\RateLimiter', 'log'], ['App\Middlewares\Authentication', 'checkWeb'], function($request) {
	OrderController::ordersView($request);
});
Route::get('/dashboard/payments', ['App\Middlewares\RateLimiter', 'log'], ['App\Middlewares\Authentication', 'checkWeb'], function($request) {
	PaymentController::paymentsView($request);
});
Route::get('/dashboard/profile', ['App\Middlewares\RateLimiter', 'log'], ['App\Middlewares\Authentication', 'checkWeb'], function($request) {
	ProfileController::profileView($request);
});

// Skills
Route::get('/dashboard/skills', ['App\Middlewares\RateLimiter', 'log'], ['App\Middlewares\Authentication', 'checkWeb'], function($request) {
	SkillsController::dashboardView($request);
});
Route::post('/dashboard/skills/join/:course', ['App\Middlewares\RateLimiter', 'log'], ['App\Middlewares\Authentication', 'checkWeb'], function($request) {
	SkillsController::joinCourse($request);
});

Route::get('/dashboard/pairs', ['App\Middlewares\RateLimiter', 'log'], ['App\Middlewares\Authentication', 'checkWeb'], function($request) {
	SharesController::dashboardView($request);
});



Route::get('/dashboard/vendor-dashboard', ['App\Middlewares\RateLimiter', 'log'], ['App\Middlewares\Authentication', 'checkWeb'], function($request) {
	CouponController::vendorDashboardView($request);
});

Route::get('/dashboard/team-dashboard', ['App\Middlewares\RateLimiter', 'log'], ['App\Middlewares\Authentication', 'checkWeb'], function($request) {
	TeamsController::teamsView($request);
});

Route::get('/dashboard/withdrawal', ['App\Middlewares\RateLimiter', 'log'], ['App\Middlewares\Authentication', 'checkWeb'], function($request) {
	WithdrawalController::getView($request);
});
Route::get('/dashboard/wallet', ['App\Middlewares\RateLimiter', 'log'], ['App\Middlewares\Authentication', 'checkWeb'], function($request) {
	// WalletController::dashboardView($request);
});

Route::get('/dashboard/notifications', ['App\Middlewares\RateLimiter', 'log'], ['App\Middlewares\Authentication', 'checkWeb'], function() {
	Controller::useTemplate("screens/notifications/Notifications", "dashboard/dashboard");
});

Route::get('/dashboard/activities', ['App\Middlewares\RateLimiter', 'log'], ['App\Middlewares\Authentication', 'checkWeb'], function($request) {
	EarningsController::activitiesEarningsView($request);
});
Route::get('/dashboard/withdrawal-history', ['App\Middlewares\RateLimiter', 'log'], ['App\Middlewares\Authentication', 'checkWeb'], function($request) {
	EarningsController::withdrawalLogsView($request);
});

Route::get('/logout', function($request) {
	Auth::logout($request);
});

// Route::get('/store/checkout/:ebookId', ['App\Middlewares\RateLimiter', 'log'], function($request) {
// 	EbookController::checkoutView($request);
// });

// Route::post('/store/checkout/:ebookId', ['App\Middlewares\RateLimiter', 'log'], ['App\Middlewares\Authentication', 'checkEbookWeb'], function($request) {
// 	EbookController::checkout($request);
// });

// Route::post('/store/checkout/init/:ebookId', ['App\Middlewares\RateLimiter', 'log'], ['App\Middlewares\Authentication', 'checkEbookWeb'], function($request) {
// 	EbookController::initCheckout($request);
// });

// Route::get('/store/checkout/init/:ebookId', ['App\Middlewares\RateLimiter', 'log'], ['App\Middlewares\Authentication', 'checkEbookWeb'], function($request) {
// 	EbookController::initCheckout($request);
// });

// Route::get('/store/checkout/complete/:ebookId', ['App\Middlewares\RateLimiter', 'log'], ['App\Middlewares\Authentication', 'checkEbookWeb'], function($request) {
// 	EbookController::completeCheckout($request);
// });


// Route::get('/404', function() {
// 	// Index::CreateView("404");
// });


?>