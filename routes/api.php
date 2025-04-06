<?php

use App\Controllers\EarningsController;
use App\Controllers\SettingsController;
use App\Controllers\WalletController;
use App\Framework\Utilities\Response;
use App\Services\RedisService;

/*
*	Auth Route
*/

$redis = new RedisService();
$redis::init();

// Teams
Route::post('/v1/team/create', ['App\Middlewares\RateLimiter', 'log'], ['App\Middlewares\Authentication', 'check'], [App\Controllers\TeamsController::class, 'createTeam']);
Route::post('/v1/team/join', ['App\Middlewares\RateLimiter', 'log'], ['App\Middlewares\Authentication', 'check'], [App\Controllers\TeamsController::class, 'joinTeam']);
// Route::delete('/v1/team/member/remove', ['App\Middlewares\RateLimiter', 'log'], ['App\Middlewares\Authentication', 'check'], [App\Controllers\TeamsController::class, 'removeTeamMember']);
Route::post('/v1/team/invite/accept', ['App\Middlewares\RateLimiter', 'log'], ['App\Middlewares\Authentication', 'check'], [App\Controllers\TeamsController::class, 'acceptRequest']);
Route::post('/v1/team/invite/decline', ['App\Middlewares\RateLimiter', 'log'], ['App\Middlewares\Authentication', 'check'], [App\Controllers\TeamsController::class, 'declineRequest']);



// Market Place
Route::post('/v1/product/add', ['App\Middlewares\RateLimiter', 'log'], ['App\Middlewares\Authentication', 'check'], [App\Controllers\MarketPlaceController::class, 'addProduct']);

Route::post('/v1/wallet/topup', ['App\Middlewares\RateLimiter', 'log'], ['App\Middlewares\Authentication', 'check'], function($request) {
	WalletController::topUp($request);
});

Route::post('/v1/user/resubscribe', ['App\Middlewares\RateLimiter', 'log'], ['App\Middlewares\Authentication', 'check'], ['App\Controllers\ProfileController', 'resubscribe']);
Route::delete('/v1/user/message/delete', ['App\Middlewares\RateLimiter', 'log'], ['App\Middlewares\Authentication', 'check'], ['App\Controllers\ProfileController', 'deleteUserMessage']);

// games
Route::post('/v1/user/game/play', ['App\Middlewares\RateLimiter', 'log'], ['App\Middlewares\Authentication', 'check'], ['App\Controllers\GamesController', 'play']);



// Withdrawal
Route::post('/v1/user/bank-account/fetch', ['App\Middlewares\RateLimiter', 'log'], ['App\Middlewares\Authentication', 'check'], ['App\Controllers\WithdrawalController', 'queryBankAccount']);
Route::post('/v1/user/bank-account/validate', ['App\Middlewares\RateLimiter', 'log'], ['App\Middlewares\Authentication', 'check'], ['App\Controllers\WithdrawalController', 'validateAccount']);
Route::post('/v1/admin/bank/validate', ['App\Middlewares\RateLimiter', 'log'], ['App\Middlewares\Authentication', 'checkAdminApi'], ['App\Controllers\WithdrawalController', 'adminValidateAccount']);
Route::post('/v1/user/bank-account/secondary/validate', ['App\Middlewares\RateLimiter', 'log'], ['App\Middlewares\Authentication', 'check'], ['App\Controllers\WithdrawalController', 'validateSecondaryAccount']);

Route::post('/v1/earnings/withdraw', ['App\Middlewares\RateLimiter', 'log'], ['App\Middlewares\Authentication', 'check'], ['App\Controllers\WithdrawalController', 'withdrawEarnings']);


// Password
Route::post('/v1/password/change', ['App\Middlewares\RateLimiter', 'log'], ['App\Middlewares\Authentication', 'check'], ['App\Controllers\SettingsController', 'updatePassword']);
Route::post('/v1/pin/set', ['App\Middlewares\RateLimiter', 'log'], ['App\Middlewares\Authentication', 'check'], ['App\Controllers\SettingsController', 'setPin']);
Route::post('/v1/tiktok-pay/submit', ['App\Middlewares\RateLimiter', 'log'], ['App\Middlewares\Authentication', 'check'], ['App\Controllers\ProfileController', 'submitTikTokProfile']);

Route::get('/v1/earnings/fetch', ['App\Middlewares\RateLimiter', 'log'], ['App\Middlewares\Authentication', 'check'], function($request) {
	EarningsController::getEarnings($request);
});

Route::get('/v1/withdrawals/logs/fetch', ['App\Middlewares\RateLimiter', 'log'], ['App\Middlewares\Authentication', 'check'], function($request) {
	EarningsController::getWithdrawalEarnings($request);
});



/*
*	404 Route
*/
Route::set('/404', 'GET', function() {
	Response::send([
		'status'=>0,
		'message'=>'not found',
	], 404);
});


?>