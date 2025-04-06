<?php
namespace App\Controllers;

use App\Controllers\Controller;
use App\Framework\Database\Database as DB;
use App\Models\UserModel;
use App\Framework\Utilities\Request;
use App\Framework\Utilities\Response;
use App\Models\AffiliateModel;
use App\Models\BankAccountModel;
use App\Models\CouponModel;
use App\Models\EarningsLogModel;
use App\Models\EbookModel;
use App\Models\ShareHolderModel;
use App\Models\ShareModel;
use App\Models\SkillsInfo;
use App\Services\EarningService;
use stdClass;

class WalletController extends Controller {
	public static function dashboardView(Request $request) {
		$user_id = $request->extras->user_id;
		$user = new UserController($request->extras->user_id);
		$share_holder = new ShareHolderModel();
		$share = new ShareModel();
		$ebook = new EbookModel();
		$userModel = new UserModel();
		$BankAccount = new BankAccountModel();

		$ebook_list = $ebook->where('author', '<>', $request->extras->user_id)->and('status', 'active')->limit(10)->get("id", "title", "date_created", "status");

		$active_shares = [];
		$user_shares = $share_holder->where('user_id', $request->extras->user_id)->get();

		$active_shares_amount = 0;

		foreach ($user_shares as $user_share) {
			$share_data = $share->where('id', $user_share->share_id)->first();

			$diff = round($share_data->price / $user_share->share_price, 2);

			$active_shares_amount = $active_shares_amount + round($user_share->share_price * $diff, 2);
			
			array_push($active_shares, [
				"name"=>$share_data->name,
				"price"=>$share_data->price,
				"last_price"=>$share_data->last_price
			]);
		}

		// $earnings = $earningsModel->where('user_id', $user->user_id)->limit(20)->order()->get();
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


		$bankAccount = $BankAccount->where('user_id', $user->user_id)->first();

		self::useTemplate("screens/dashboard/wallet/Wallet", "dashboard/dashboard", ["user"=>$user, "bankAccount"=>$bankAccount, "ebook_stats"=>$ebook_stats, "skill_title"=>$skill_title, "skill_group"=>$skill_group, "skill_content"=>$skill_content, "active_shares_amount"=>$active_shares_amount, "active_shares"=>$active_shares, "ebooks"=>$ebook_list, "sponsored_link"=>$sponsored_link, "site_notice"=>$site_notice, "earnings"=>$earnings,  "path" => $request->path]);
	}


	public static function topUp(Request $request) {
		$user_id = $request->extras->user_id;
		$req_data = $request->body;

		$couponName = $req_data->coupon ?? "";

		$coupon = new CouponModel();
		$affiliate = new AffiliateModel();

		$user_coupon = $coupon->where('name', $couponName)->and('status', 'active')->first();

		if (!$user_coupon) {
			$message = "<span class='error'>Invalid coupon</span>";
			Response::send([
				"status"=>0,
				"message" => $message
			], 400);
		}
	
		if ($user_coupon->type != "wallet") {
			$message = "<span class='error'>Invalid coupon</span>";
			Response::send([
				"status"=>0,
				"message" => $message
			], 400);
		}

		$earningsLog = new EarningsLogModel();

		$user = new UserController($request->extras->user_id);

		$coupon_user = "username: -". $user->username . "- " . $user->phone . " wallet topup";
		$coupon->where('name', $couponName)->update([
			'status' => 'used',
			'used_by'=>$coupon_user
		]);

		EarningService::addEarnings([[
			'id'=>null,
			'user_id'=>$user_id,
			'description'=>'Topup wallet $' .round($user_coupon->value / 1000, 2),
			'type'=>'credit'
		]]);

		$affiliate->where('user_id', $user_id)->increment('wallet_balance', $user_coupon->value)->update();

		$message = "<span class='success'>Wallet top up successful</span>";
		Response::send([
			"status"=>1,
			"message" => $message
		], 200);
    }
}