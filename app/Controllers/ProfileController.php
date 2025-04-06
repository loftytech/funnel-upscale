<?php
namespace App\Controllers;

use App\Controllers\Controller;
use App\Framework\Database\Database as DB;
use App\Models\UserModel;
use App\Framework\Utilities\Request;
use App\Framework\Utilities\Response;
use App\Models\ActivitySession;
use App\Models\Advert;
use App\Models\AffiliateModel;
use App\Models\BankAccountModel;
use App\Models\CouponModel;
use App\Models\EarningsLogModel;
use App\Models\Message;
use App\Models\SecondaryBankAccount;
use App\Models\Team;
use App\Models\TikTokProfile;
use App\Models\TransferModel;
use App\Services\EarningService;
use App\Services\RedisService;
use App\Services\ValidationService;

class ProfileController extends Controller {
	public static function dashboardView(Request $request) {
		$user = new UserController($request->extras->user_id);
		$Team = new Team();
		$redis = new RedisService();
		$Advert = new Advert();

        // $today_ref = $redis::get("today_ref", json: false);
        // if (!$today_ref) {
			// $today_ref = DB::query('SELECT count(*) FROM referrals WHERE referrer_id=:referrer_id AND type="direct_Ref" AND date_created >= now() - INTERVAL 1 DAY', array(':referrer_id'=>$user->affiliate_id))[0]["count(*)"];
			// $redis::set("today_ref", $today_ref, 3600, false);
		// }

		$site_notice = SiteInfoController::site_notice();

		$embended = $Advert->where('type', 'embended')->order()->limit(1)->first();
		$popup = $Advert->where('type', 'popup')->order()->limit(1)->first();

        $today_ref = 0;

		$team = null;
		
		if ($user->team_id != 0) {
			$team = $Team->where('id', $user->team_id)->first();
		}

		$earnings = [
			"earnings_hike" => $user->hike_balance,
			"sales" => $user->referral_balance,
			"first_level_spill" => $user->first_spill,
			"second_level_spill" => $user->second_spill,
			"today_ref" => $today_ref,
			"total_ref" => $user->referrals,
			"activity_earnings" => $user->points_balance,
			"tiktok_earnings" => 0,
			"total_earnings" => $user->total_earnings + $user->points_balance,
		];

		self::useTemplate("screens/dashboard/Dashboard", "dashboard/dashboard", [
			"user"=>$user,
			"earnings"=>$earnings,
			"team" => $team,
			"site_notice" => $site_notice,
			"path" => $request->path,
			"earnings"=>$earnings,
			"embended" => $embended,
			"popup" => $popup
		]);
	}

	public static function profileView(Request $request) {
		$user_id = $request->extras->user_id;
		$user = new UserController($request->extras->user_id);
		$BankAccount = new BankAccountModel();
		$SecondaryBankAccount = new SecondaryBankAccount();
		$redis = new RedisService();

		$bank_list = WithdrawalController::$bank_list;
		$primary_bank_list = WithdrawalController::$primary_bank_list;

		$bankAccount = $BankAccount->where('user_id', $user->user_id)->first();
		$secondaryBankAccount = $SecondaryBankAccount->where('user_id', $user->user_id)->first();

		$primary_bank_account = $redis::get("primary_bank_account_user_$user->user_id");
		if ($primary_bank_account) {
			$bankAccount = $primary_bank_account;
		} else {
			$bankAccount = $BankAccount->where('user_id', $user->user_id)->first();
			if ($bankAccount) {
				$redis::set("primary_bank_account_user_$user->user_id", $bankAccount, 14400);
			} else {
				$redis::set("primary_bank_account_user_$user->user_id", $bankAccount, 300);
			}
		}

		$secondary_bank_account = $redis::get("secondary_bank_account_user_$user->user_id");
		if ($secondary_bank_account) {
			$secondaryBankAccount = $secondary_bank_account;
		} else {
			$secondaryBankAccount = $SecondaryBankAccount->where('user_id', $user->user_id)->first();
			if ($secondaryBankAccount) {
				$redis::set("secondary_bank_account_user_$user->user_id", $secondaryBankAccount, 14400);
			} else {
				$redis::set("secondary_bank_account_user_$user->user_id", $secondaryBankAccount, 300);
			}
		}

		self::useTemplate("screens/dashboard/profile/Profile", "dashboard/dashboard", ["user"=>$user, "bankAccount"=>$bankAccount, "secondaryBankAccount" => $secondaryBankAccount, "bank_list" => $bank_list, "primary_bank_list" => $primary_bank_list, "path" => $request->path]);
	}

	public static function transfer (Request $request) {
		echo "<span class='error'>Transfer temporarily unavailable</span>";
		exit;
	
		$user_id = $request->extras->user_id;
		$app_data = $request->body;

		$user_profile = new UserController($user_id);
		$username = $app_data->username ?? "";

		if (isset($app_data->amount)) {
			$amount = intval($app_data->amount) * 1000;
		} else {
			$amount = "";
		}

		$user = new UserModel();
		$transfer = new TransferModel();

		if ($amount >= 6000) {
			if ($amount) {
				if ($user->where('username', $username)->and('type', 'affiliate')->first()) {
					if ($user_profile->referral_balance >= $amount) {
						if ($user_profile->package == "affiliate") {
								$from_user = $user->findById($user_id);
								DB::fetch('UPDATE affiliates SET referral_balance=referral_balance-:amount WHERE id=:affiliate_id', array(':affiliate_id'=>$user_profile->affiliate_id, ':amount'=>$amount));
								$transfer->create([
									'id'=>null,
									'from_user'=>$from_user->id,
									'to_user'=>$username,
									'amount'=>$amount
								]);
								$recepient_user = $user->where('username', $username)->first();
								DB::fetch('UPDATE affiliates SET referral_balance=referral_balance+:amount, total_earnings=total_earnings+:amount WHERE user_id=:user_id', array(':user_id'=>$recepient_user->id, ':amount'=>$amount));
								
								EarningService::addEarnings([
									[
										'id'=>null,
										'user_id'=>$recepient_user->id,
										'description'=>ucfirst($user_profile->username). ' transferred $' .round($amount / 1000, 2). ' to you',
										'type'=>'credit'
									],
									[
										'id'=>null,
										'user_id'=>$from_user->id,
										'description'=>'Transferred $' .round($amount / 1000, 2). ' to '. ucfirst($recepient_user->username),
										'type'=>'debit'
									]
								]);
								echo "<span class='success'>Earnings Transferred successfully</span>";
						} else {
							echo "<span class='error'>User can't share</span>";
						}
						
					} else {
						echo "<span class='error'>Amount exceeds balance</span>";
					}
				} else {
					echo "<span class='error'>Invalid recepient</span>";
				}
			} else {
				echo "<span class='error'>Invalid transfer amount</span>";
			}
		} else {
			echo "<span class='error'>Minimum transfer earnings is $12</span>";
		}
	}


	public function resubscribe(Request $request) {
		// $message = "<span class='error'>Temporarily disabled</span>";

		// Response::send([
		// 	"status"=>0,
		// 	"message" => $message
		// ], 400);

		$user_id = $request->extras->user_id;
		$req_data = $request->body;

		$couponName = $req_data->coupon ?? "";

		$coupon = new CouponModel();
		$affiliate = new AffiliateModel();
		$userModel = new UserModel();

		$user_coupon = $coupon->where('name', $couponName)->and('status', 'active')->first();

		if (!$user_coupon) {
			$message = "<span class='error'>Invalid coupon</span>";
			Response::send([
				"status"=>0,
				"message" => $message
			], 400);
		}
	
		if ($user_coupon->type != "mlm") {
			$message = "<span class='error'>Invalid coupon</span>";
			Response::send([
				"status"=>0,
				"message" => $message
			], 400);
		}

		$user = new UserController($request->extras->user_id);

		if ($user->package != "mlm") {
			$message = "<span class='error'>Invalid user package</span>";
			Response::send([
				"status"=>0,
				"message" => $message
			], 400);
		}

		if (!$user->is_expired) {
			$message = "<span class='error'>Account not expired</span>";
			Response::send([
				"status"=>0,
				"message" => $message
			], 400);
		}

		$coupon_user = "username: -". $user->username . "- " . $user->phone . " resub";
		$coupon->where('name', $couponName)->update([
			'status' => 'used',
			'used_by'=>$coupon_user
		]);



		$affiliate->where('id', $user->affiliate_id)->increment("total_earnings", 15000)->increment("referral_balance", 15000)->increment('resub_count', 1)->update();

		$affiliate->where('id', $user->affiliate_id)->update([
			"mlm_count"=>0,
			"referrals"=>0,
			"indirect_referrals"=>0,
		]);

		// if ($user->has_upline) {
		// 	$affiliate->where('id', $user->upline_id)
		// 	->increment("referral_balance", 500)
		// 	->increment("total_earnings", 500)
		// 	->update();
		// }


		EarningService::addEarnings([
			[
				'id'=>null,
				'user_id'=>$user_id,
				'description'=>'Received Resubscribe bonus of $15',
				'type'=>'credit'
			]
		]);

		$message = "<span class='success'>MLM resubscription successful</span>";
		Response::send([
			"status"=>1,
			"message" => $message
		], 200);
    }


	public function deleteUserMessage(Request $request) {
		$user_id = $request->extras->user_id;
		$req_data = $request->body;

		$messageId = $req_data->messageId;

		$Message = new Message();

		$Message->where('to_user', $user_id)->and('id', $messageId)->delete();

		$message = "<span class='success'>Message deleted successfully</span>";
		Response::send([
			"status"=>1,
			"message" => $message
		], 200);
    }

	public static function earnersView(Request $request) {
		$req_data = $request->body;

		$Affiliate = new AffiliateModel();

		$redis = new RedisService();

        $redis_view_affiliate = $redis::get("top-view-affiliate");
        if ($redis_view_affiliate) {
            $top_affiliates = $redis_view_affiliate;
        } else {
			$top_affiliates = $Affiliate->where('id', '>', 3)->limit(250)->order("total_earnings")->get();
            $redis::set("top-view-affiliate", $top_affiliates, 1800);
        }
		
		Controller::createView("screens/top_earners/TopEarners", params: ["home" => "true", "top_affiliates"=>$top_affiliates]);
    }

	public static function earnersViewAlt(Request $request) {
		$user = new UserController($request->extras->user_id);
		$req_data = $request->body;

		$Affiliate = new AffiliateModel();

		$redis = new RedisService();

		if ($user->user_id > 2) {
			Response::redirect("/");
		}


		$top_affiliates = $Affiliate->where('id', '>', 3)->limit(250)->order("total_earnings")->get();
		
		Controller::createView("screens/top_earners/TopEarnersAlt", params: ["home" => "true", "top_affiliates"=>$top_affiliates]);
    }

	public static function referralContest(Request $request) {
		$req_data = $request->body;

		$Affiliate = new AffiliateModel();

		$redis = new RedisService();

        $redis_view_affiliate = $redis::get("top-referrer-view");
        if ($redis_view_affiliate) {
            $top_referrers = $redis_view_affiliate;
        } else {
			$top_referrers = $Affiliate->where('id', '>', 3)->limit(30)->order("ref_contest")->get();
            $redis::set("top-referrer-view", $top_referrers, 1800);
        }
		
		Controller::createView("screens/top_earners/ReferralContest", params: ["home" => "true", "top_referrers"=>$top_referrers]);
    }

	public static function tikTokPayView(Request $request) {
		$user_id = $request->extras->user_id;
		$user = new UserController($user_id);
		
		Response::view("screens/dashboard/tiktok_pay/TikTokPay", layout: "dashboard/dashboard", data: ["user"=>$user, "path" => $request->path]);
    }

	public static function submitTikTokProfile (Request $request) {
		$user_id = $request->extras->user_id;
		$req_data = $request->body;
		$TikTokProfile =  new TikTokProfile();

		$Validator = new ValidationService((array) $req_data);

		$Validator->rule("handle", "required|min:3|max:200");
		$Validator->rule("link", "required|min:3|max:200");
		$Validator->rule("name", "required|min:3|max:200");

		if (!$Validator->validate()) {
            Response::send([
                'message'=> $Validator->message,
                'status'=>0
            ], 400);
        }

		$TikTokProfile->create([
			"id" => null,
			"user_id" => $user_id,
			"handle" => $req_data->name,
			"link" => $req_data->link,
			"fullname" => $req_data->name
		]);

		Response::send([
			"status"=>1,
			"message" => "TikTok profile submited successfully"
		]);
	}

	public static function restrictedView(Request $request) {
        if(!empty($_SERVER['HTTP_CLIENT_IP'])) { 
			$ip_address = $_SERVER['HTTP_CLIENT_IP']; 
		} elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) { 
			$ip_address = $_SERVER['HTTP_X_FORWARDED_FOR']; 
		} else{ 
			$ip_address = $_SERVER['REMOTE_ADDR']; 
		}

        $redis = new RedisService();
        $baned_ip_log = $redis::get("baned-ip-$ip_address");

        if (!$baned_ip_log) {
            Response::redirect("/");
        }
		self::useTemplate("screens/restricted/Restricted");
    }

	public static function contestView(Request $request) {
		$req_data = $request->body;

		$Affiliate = new AffiliateModel();


		$redis = new RedisService();

        $redis_view_contest = $redis::get("ref-contest-view");
        if ($redis_view_contest) {
            $contest_affiliates = $redis_view_contest;
        } else {
			$contest_affiliates = $Affiliate->where("package", "affiliate")->and('id', '>', 3)->limit(20)->order("ref_contest")->get();
            $redis::set("ref-contest-view", $contest_affiliates, 3600);
        }

		
		self::useTemplate("screens/referral_contest/ReferralContest", inputData: ["contest_affiliates"=>$contest_affiliates]);
    }


	public static function resolveEarningsHike() {
		$AffiliateModel = new AffiliateModel();

		$hike_list = $AffiliateModel->where('referral_balance', '>', 100000)->get();
		$earningsList = [];

		foreach ($hike_list as $hike) {
			$bonus = round($hike->referral_balance * 0.001, 2);
			if ($bonus > 500) {
				$bonus = 500;
			}

			$AffiliateModel->where('id', $hike->id)->increment('hike_balance', $bonus)->update();

			array_push($earningsList, [
				'id'=>null,
				'user_id'=>$hike->user_id,
				'description'=>'Received hike bonus of $' . round($bonus / 1000, 2),
				'type'=>'credit'
			]);
		}

		EarningService::addEarnings($earningsList);
	}

	public static function resolveActivityEarnings() {
		$ActivitySession = new ActivitySession();
		$User = new UserModel();
		$Affiliate = new AffiliateModel();

		$activity_session = $ActivitySession->where('status', 'pending')->order()->first();

		$earningsList = [];

		if ($activity_session) {
			$ActivitySession->where('id', $activity_session->id)->update([
				"status" => "started"
			]);
			$offset = $activity_session->resolved_users;
			$limit = 10000;
			$diff = $activity_session->total_users - $activity_session->resolved_users;
			if ($diff < 1000) {
				$limit = $diff;
			}
			$users = $User->skip($offset)->limit($limit)->get('id');
			$resolved_users = count($users) + $activity_session->resolved_users;
			$last_user = end($users);
			
			foreach ($users as $user) {
				$affiliate = $Affiliate->where('user_id', $user->id)->first('package');
				$points = 1200;

				if ($affiliate) {
					if ($affiliate->package == "anchor-pro") {
						$points = 1500;
					}
	
					// DB::fetch('INSERT INTO activity_logs VALUES (null, :user_id, :points, :post_id, :point_type, now())', array(':user_id'=>$user->id, ':points'=>$points, ':post_id'=>1, ':point_type'=>"sponsored_share"));
					$Affiliate->where('user_id', $user->id)->increment("points_balance", $points)->update();
					array_push($earningsList, [
						'id'=>null,
						'user_id'=> $user->id,
						'description'=>'You were awarded bonus of $' . round($points / 1000, 2) . ' for playing game',
						'type'=>'credit'
					]);
				}
			}

			$ActivitySession->where('id', $activity_session->id)->update([
				"resolved_users" => $resolved_users,
				"last_id" => $last_user->id,
				"status" => $resolved_users >= $activity_session->total_users ? "completed" : "pending"
			]);
		}

		EarningService::addEarnings($earningsList);
	}
}