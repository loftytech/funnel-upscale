<?php
namespace App\Controllers;

use App\Controllers\Controller;
use App\Framework\Database\Database as DB;
use App\Models\UserModel;
use App\Framework\Utilities\Request;
use App\Framework\Utilities\Response;
use App\Models\AffiliateModel;
use App\Models\CouponModel;
use App\Models\EarningsLogModel;
use App\Models\EbookModel;
use App\Models\ShareHolderModel;
use App\Models\ShareModel;
use App\Models\SkillsInfo;
use App\Services\EarningService;
use stdClass;

class SharesController extends Controller {
	public static function dashboardView(Request $request) {
		$user_id = $request->extras->user_id;
		$user = new UserController($request->extras->user_id);
		$share_holder = new ShareHolderModel();
		$share = new ShareModel();
		$ebook = new EbookModel();
		$userModel = new UserModel();

		$shares = $share->all();

		$ebook_list = $ebook->where('author', '<>', $request->extras->user_id)->and('status', 'active')->limit(10)->get("id", "title", "date_created", "status");

		$active_shares = [];
		$user_shares = $share_holder->where('user_id', $request->extras->user_id)->get();

		$active_shares_amount = 0;

		foreach ($user_shares as $user_share) {
			$share_data = $share->where('id', $user_share->share_id)->first();

			if ($share_data) {
				$diff = round($share_data->price / $user_share->share_price, 2);

				$active_shares_amount = $active_shares_amount + round($user_share->share_price * $user_share->amount * $diff, 2);
				
				array_push($active_shares, [
					"name"=>$share_data->name,
					"price"=>$share_data->price,
					"amount"=> $user_share->amount,
					"last_price"=>$share_data->last_price
				]);
			}
		}

		$earnings = [];

		$skillsInfo = new SkillsInfo();

		$skill_content = "";
		$skill_group = "";
		$skill_title = "";

		if (isset($request->query?->skill)) {
			$skill = $skillsInfo->where('tag', $request->query?->skill)->first();
			$skill_content = $skill->content;
			$skill_group = $skill->group_link;
			$skill_title = $skill->title;
		}

		$sponsored = DB::fetch('SELECT * FROM posts WHERE post_type = "sponsored" ORDER BY id DESC LIMIT 1');
		$sponsored_link = env('APP_URL'); 
		if ($sponsored) { 
			$sponsored_post = $sponsored[0];

			$sponsored_link = env('APP_URL') . '/post/' . $sponsored_post->permalink;
		}
		$site_notice = SiteInfoController::site_notice();

		$ebook_stats = new stdClass();

		$ebooks_published = $ebook->where('author', $user_id)->get();
		$ebook_stats->ebooks_published = count((array) $ebooks_published);

		self::useTemplate("screens/shares/Shares", "dashboard/dashboard", ["user"=>$user, "shares"=>$shares, "ebook_stats"=>$ebook_stats, "skill_title"=>$skill_title, "skill_group"=>$skill_group, "skill_content"=>$skill_content, "active_shares_amount"=>$active_shares_amount, "active_shares"=>$active_shares, "ebooks"=>$ebook_list, "sponsored_link"=>$sponsored_link, "site_notice"=>$site_notice, "earnings"=>$earnings]);
	}


	public static function buyShares(Request $request) {
		$user_id = $request->extras->user_id;
		$req_data = $request->body;

		$shareName = $req_data->shareName ?? "";
		$shareAmount = floatval($req_data->shareAmount) ?? 0;

		$share = new ShareModel();
		$ShareHolder = new ShareHolderModel();
		$affiliate = new AffiliateModel();

		if ($shareAmount <= 0) {
			$message = "<span class='error'>Invalid quantity</span>";
			Response::send([
				"status"=>0,
				"message" => $message
			], 400);
		}

		$user_share = $share->where('name', $shareName)->first();

		// if (count((array) $shareHolder) > 0) {
		// 	$date_interval = (strtotime(date('y-m-d')) - strtotime($shareHolder->date_created))/60/60/24;

		// 	if ($date_interval < 31) {
		// 		$message = "<span class='error'>Can only purchase 1 share within 30 days</span>";
		// 		Response::send([
		// 			"status"=>0,
		// 			"message" => $message
		// 		], 400);
		// 	}
		// }

		
		if (!$user_share) {
			$message = "<span class='error'>Invalid pairs</span>";
			Response::send([
				"status"=>0,
				"message" => $message
			], 400);
		}

		$coupon = new CouponModel();

		if ($shareAmount == 0) {
			$message = "<span class='error'>Invalid pairs quantity</span>";
			Response::send([
				"status"=>0,
				"message" => $message
			], 400);
		}

		$share_cost = $user_share->price * $shareAmount;

		$user = new UserController($user_id);

		if ($user->wallet_balance < $share_cost) {
			$message = "<span class='error'>Insufficient wallet balance</span>";
			Response::send([
				"status"=>0,
				"message" => $message
			], 400);
		}
		

		$share_holder = new ShareHolderModel();

		$existingshareHolder = $ShareHolder->where('user_id', $user_id)->and('share_id', $user_share->id)->order()->first();

		if ($existingshareHolder) {
			$share_holder->where('id', $existingshareHolder->id)->increment('amount', $shareAmount)->update();
		} else {
			$share_holder->create([
				"id" => null,
				"user_id" => $request->extras->user_id,
				"share_id" =>  $user_share->id,
				"share_name" => $user_share->name,
				"share_price"=> $user_share->price,
				"amount" => $shareAmount,
				"status" => "active"
			]);

			DB::fetch('UPDATE shares SET active_holders=active_holders+1 WHERE id=:share_id', [':share_id'=>$user_share->id]);
		}

		$user = new UserController($request->extras->user_id);

		EarningService::addEarnings([[
			'id'=>null,
			'user_id'=>$request->extras->user_id,
			'description'=>'Bought pairs '. $user_share->name .' at $' .round($user_share->price / 1000, 2),
			'type'=>'credit'
		]]);

		$affiliate->where('user_id', $user_id)->decrement('wallet_balance', $share_cost)->increment('shares_balance', $share_cost)->update();


		$message = "<span class='success'>Pairs purchased successfully</span>";
		Response::send([
			"status"=>1,
			"message" => $message
		], 200);
    }


	public static function swapShares(Request $request) {
		$user_id = $request->extras->user_id;
		$req_data = $request->body;

		$shareName = $req_data->shareName ?? "";
		$shareAmount = floatval($req_data->shareAmount) ?? 0;

		$share = new ShareModel();
		$ShareHolder = new ShareHolderModel();
		$affiliate = new AffiliateModel();

		$selected_share = $share->where('name', $shareName)->first();

		$ShareHolder->where('user_id', $user_id)->order()->first();

		if ($shareAmount <= 0) {
			$message = "<span class='error'>Invalid amount</span>";
			Response::send([
				"status"=>0,
				"message" => $message
			], 400);
		}

		
		if (!$selected_share) {
			$message = "<span class='error'>Invalid pairs</span>";
			Response::send([
				"status"=>0,
				"message" => $message
			], 400);
		}

		if ($shareAmount == 0) {
			$message = "<span class='error'>Invalid pairs quantity</span>";
			Response::send([
				"status"=>0,
				"message" => $message
			], 400);
		}

		$share_cost = $selected_share->price * $shareAmount;

		$existingshareHolder = $ShareHolder->where('user_id', $user_id)->and('share_id', $selected_share->id)->order()->first();

		$availableShareBalance = $selected_share->price * $existingshareHolder->amount;
		$user = new UserController($user_id);

		if ($availableShareBalance < $shareAmount) {
			$message = "<span class='error'>Insufficient pairs balance</span>";
			Response::send([
				"status"=>0,
				"message" => $message
			], 400);
		}

	
		if (!$existingshareHolder) {
			$message = "<span class='error'>Pairs not found balance</span>";
			Response::send([
				"status"=>0,
				"message" => $message
			], 400);
		}

		$ShareHolder->where('id', $existingshareHolder->id)->decrement('amount', $shareAmount)->update();

		
		$affiliate->where('user_id', $user_id)->increment('wallet_balance', $share_cost)->decrement('shares_balance', $share_cost)->update();

		EarningService::addEarnings([[
			'id'=>null,
			'user_id'=>$request->extras->user_id,
			'description'=>'Swap '. $shareAmount.' '. $selected_share->name .' pairs to wallet at $' .round($share_cost / 1000, 2),
			'type'=>'credit'
		]]);

		$message = "<span class='success'>Pairs swap successfully</span>";
		Response::send([
			"status"=>1,
			"message" => $message
		], 200);
    }


	public static function sendShares(Request $request) {
		$user_id = $request->extras->user_id;
		$req_data = $request->body;

		$shareName = $req_data->shareName ?? "";
		$recepientUsername = $req_data->receipentUsername ?? "";
		$pin = $req_data->pin ?? "";
		$shareAmount = floatval($req_data->shareAmount) ?? 0;

		$share = new ShareModel();
		$ShareHolder = new ShareHolderModel();
		$affiliate = new AffiliateModel();
		$User = new UserModel();

		if ($shareAmount <= 0) {
			$message = "<span class='error'>Invalid quantity</span>";
			Response::send([
				"status"=>0,
				"message" => $message
			], 400);
		}

		$user_pin = $User->where('id', $user_id)->first();

		if ($user_pin?->pin == "1234") {
			$message = "<span class='error'>Pin not set. Kindly set PIN in profile</span>";
			Response::send([
				"status"=>0,
				"message" => $message
			], 400);
		}

		if (!password_verify($pin, $user_pin?->pin)) {
			$message = "<span class='error'>Incorrect PIN</span>";
			Response::send([
				"status"=>0,
				"message" => $message
			], 400);
		}

		$selected_share = $share->where('name', $shareName)->first();

		if (!$recepientUsername) {
			$message = "<span class='error'>Invalid recepient</span>";
			Response::send([
				"status"=>0,
				"message" => $message
			], 400);
		}

		$recepient = $User->where('username', $recepientUsername)->first();

		if (!$recepient) {
			$message = "<span class='error'>Recepient not found</span>";
			Response::send([
				"status"=>0,
				"message" => $message
			], 400);
		}

		if (!$selected_share) {
			$message = "<span class='error'>Invalid share</span>";
			Response::send([
				"status"=>0,
				"message" => $message
			], 400);
		}

		if ($shareAmount == 0) {
			$message = "<span class='error'>Invalid share quantity</span>";
			Response::send([
				"status"=>0,
				"message" => $message
			], 400);
		}

		$existingshareHolder = $ShareHolder->where('user_id', $user_id)->and('share_id', $selected_share->id)->order()->first();

		$share_cost = $selected_share->price * $shareAmount;
		$availableShareBalance = $selected_share->price * $existingshareHolder->amount;

		$user = new UserController($user_id);

		if (!$existingshareHolder) {
			$message = "<span class='error'>Share not found balance</span>";
			Response::send([
				"status"=>0,
				"message" => $message
			], 400);
		}

		if ($availableShareBalance < $shareAmount) {
			$message = "<span class='error'>Insufficient share balance</span>";
			Response::send([
				"status"=>0,
				"message" => $message
			], 400);
		}

		$ShareHolder->where('id', $existingshareHolder->id)->decrement('amount', $shareAmount)->update();
		$affiliate->where('user_id', $user_id)->decrement('shares_balance', $share_cost)->update();

		$recepientShareholder = $ShareHolder->where('user_id', $recepient->id)->and('share_id', $selected_share->id)->order()->first();

		if ($recepientShareholder) {
			$ShareHolder->where('id', $recepientShareholder->id)->increment('amount', $shareAmount)->update();
		} else {
			$ShareHolder->create([
				"id" => null,
				"user_id" => $recepient->id,
				"share_id" =>  $selected_share->id,
				"share_name" => $selected_share->name,
				"share_price"=> $selected_share->price,
				"amount" => $shareAmount,
				"status" => "active"
			]);

			DB::fetch('UPDATE shares SET active_holders=active_holders+1 WHERE id=:share_id', [':share_id'=>$selected_share->id]);
		}

		EarningService::addEarnings([
			[
				'id'=>null,
				'user_id'=>$request->extras->user_id,
				'description'=>'Transfered '.$shareAmount.' '. $selected_share->name .' pairs at $' .round($share_cost / 1000, 2) . ' to ' . $recepient->username,
				'type'=>'debit'
			],
			[
				'id'=>null,
				'user_id'=>$recepient->id,
				'description'=>'Received '.$shareAmount.' '. $selected_share->name .' pairs at $' .round($share_cost / 1000, 2) . ' from ' . $user->username,
				'type'=>'credit'
			]
		]);

		$message = "<span class='success'>Share sent successfully</span>";
		Response::send([
			"status"=>1,
			"message" => $message
		], 200);
    }
}