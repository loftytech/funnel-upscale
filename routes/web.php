<?php

use App\Controllers\Controller;
use App\Controllers\AuthController as Auth;
use App\Controllers\CouponController;
use App\Controllers\EarningsController;
use App\Controllers\EbookController;
use App\Controllers\GamesController;
use App\Controllers\MarketPlaceController;
use App\Controllers\ProfileController;
use App\Controllers\SharesController;
use App\Controllers\SkillsController;
use App\Controllers\TeamsController;
use App\Controllers\WalletController;
use App\Controllers\WithdrawalController;
use App\Services\RedisService;

$redis = new RedisService();
$redis::init();

Route::get('/test', ['App\Middlewares\RateLimiter', 'log']);

Route::get('/restricted', function($request) {
	ProfileController::restrictedView($request);
});

Route::get('/', function() {
	Controller::createView("screens/home/Home", ["home" => "true"]);
});

Route::get('/signup', ['App\Middlewares\RateLimiter', 'log'], ['App\Controllers\AuthController', 'signupView']);
Route::post('/signup', ['App\Middlewares\RateLimiter', 'log'], ['App\Controllers\AuthController', 'register']);

Route::get('/signin', ['App\Middlewares\RateLimiter', 'log'], ['App\Controllers\AuthController', 'loginView']);
Route::post('/signin', ['App\Middlewares\RateLimiter', 'log'], ['App\Controllers\AuthController', 'login']);


// Post
Route::get('/post/:postId', ['App\Middlewares\RateLimiter', 'log'], function($request) {
	Controller::createView("screens/post/Post",["postId"=> $request->params->postId]);
});

Route::post('/sponsored/:permalink', ['App\Middlewares\RateLimiter', 'log'], ['App\Middlewares\Authentication', 'checkWeb'],['App\Controllers\PostController', 'shareSponsored']);

Route::get('/coupon-vendors', ['App\Middlewares\RateLimiter', 'log'], function($request) {
	CouponController::couponVendorsView($request);
});

Route::get('/foreign-coupon-vendors', ['App\Middlewares\RateLimiter', 'log'], function($request) {
	// CouponController::couponVendorsView($request);
});

Route::get('/top-earners', ['App\Middlewares\RateLimiter', 'log'], function($request) {
	ProfileController::earnersView($request);
});
Route::get('/top-earners-alt-k', ['App\Middlewares\RateLimiter', 'log'], ['App\Middlewares\Authentication', 'checkWeb'], function($request) {
	ProfileController::earnersViewAlt($request);
});

Route::get('/referral-contest', ['App\Middlewares\RateLimiter', 'log'], function($request) {
	// ProfileController::referralContest($request);
});

Route::get('/team-leaderboard', ['App\Middlewares\RateLimiter', 'log'], function($request) {
	// TeamsController::teamLeaderboardView($request);
});

Route::get('/coupon', ['App\Middlewares\RateLimiter', 'log'], function($request) {
	CouponController::couponView($request);
});

Route::post('/coupon', ['App\Middlewares\RateLimiter', 'log'], function($request) {
	CouponController::couponView($request);
});

Route::get('/vendor/coupon/export', ['App\Middlewares\RateLimiter', 'log'], ['App\Middlewares\Authentication', 'checkWeb'], function($request) {
	CouponController::exportVendorCoupon($request);
});
Route::get('/vendor/coupon-batch/export', ['App\Middlewares\RateLimiter', 'log'], ['App\Middlewares\Authentication', 'checkWeb'], function($request) {
	CouponController::exportCouponBatch($request);
});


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
Route::get('/dashboard/tiktok-pay', ['App\Middlewares\RateLimiter', 'log'], ['App\Middlewares\Authentication', 'checkWeb'], function($request) {
	ProfileController::tikTokPayView($request);
});

Route::get('/dashboard/market-place', ['App\Middlewares\RateLimiter', 'log'], ['App\Middlewares\Authentication', 'checkWeb'], function($request) {
	MarketPlaceController::marketPlaceView($request);
});

Route::get('/dashboard/market-place/:id', ['App\Middlewares\RateLimiter', 'log'], ['App\Middlewares\Authentication', 'checkWeb'], function($request) {
	MarketPlaceController::productView($request);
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


// Games
Route::get('/dashboard/game/verify', ['App\Middlewares\RateLimiter', 'log'], ['App\Middlewares\Authentication', 'checkWeb'], function($request) {
	GamesController::verifyGame($request);
});
Route::get('/dashboard/game/share', ['App\Middlewares\RateLimiter', 'log'], ['App\Middlewares\Authentication', 'checkWeb'], function($request) {
	GamesController::shareView($request);
});

Route::get('/dashboard/games', ['App\Middlewares\RateLimiter', 'log'], ['App\Middlewares\Authentication', 'checkWeb'], function($request) {
	GamesController::dashboardView($request);
});

Route::get('/dashboard/games/tap-game', ['App\Middlewares\RateLimiter', 'log'], ['App\Middlewares\Authentication', 'checkWeb'], function($request) {
	GamesController::tapGameView($request);
});

Route::get('/dashboard/games/squid-game', ['App\Middlewares\RateLimiter', 'log'], ['App\Middlewares\Authentication', 'checkWeb'], function($request) {
	GamesController::squidGameView($request);
});



Route::get('/dashboard/vendor-dashboard', ['App\Middlewares\RateLimiter', 'log'], ['App\Middlewares\Authentication', 'checkWeb'], function($request) {
	CouponController::vendorDashboardView($request);
});

Route::get('/dashboard/team-dashboard', ['App\Middlewares\RateLimiter', 'log'], ['App\Middlewares\Authentication', 'checkWeb'], function($request) {
	TeamsController::teamsView($request);
});

Route::get('/dashboard/ebooks', ['App\Middlewares\RateLimiter', 'log'], ['App\Middlewares\Authentication', 'checkWeb'], function($request) {
	EbookController::ebookView($request);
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

Route::get('/market-place', ['App\Middlewares\RateLimiter', 'log'], function($request) {
	MarketPlaceController::storeView($request);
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




// Store
Route::post('/dashboard/ebooks', ['App\Middlewares\RateLimiter', 'log'], ['App\Middlewares\Authentication', 'checkWeb'], function($request) {
	EbookController::addEbook($request);
});
Route::get('/store/ebooks', ['App\Middlewares\RateLimiter', 'log'], function($request) {
	EbookController::ebookStoreView($request);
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


// Member Dashboard
Route::get('/member/dashboard', ['App\Middlewares\RateLimiter', 'log'], ['App\Middlewares\Authentication', 'checkWeb'], function($request) {
	EbookController::memberEbookView($request);
});
Route::post('/member/ebook/download/:ebookId', ['App\Middlewares\RateLimiter', 'log'], ['App\Middlewares\Authentication', 'checkWeb'], function($request) {
	EbookController::memberEbookDownload($request);
});

// Route::get('/404', function() {
// 	// Index::CreateView("404");
// });


?>