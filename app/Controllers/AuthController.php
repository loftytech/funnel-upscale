<?php
namespace App\Controllers;

use App\Controllers\Controller;
use App\Framework\Database\Database as DB;
use App\Framework\Utilities\JwtUtility;
use App\Models\AffiliateModel;
use App\Models\UserModel;
use App\Framework\Utilities\Request;
use App\Framework\Utilities\Response;
use App\Models\CouponModel;
use App\Models\ReferralModel;
use App\Models\Team;
use App\Services\EarningService;

class AuthController extends Controller {
    public static function register(Request $request) {

		// $message = "<span class='error'>Temporarily disabled</span>";	
		// Response::send([
		// 	"message"=> $message,
		// 	'referrer_username'=>"none"
		// ]);

		$req_data = $request->body;

		session_start();
		$cstrong = True;
		$token = bin2hex(openssl_random_pseudo_bytes(64, $cstrong));
		if (!isset($_SESSION['token'])) {
			$_SESSION['token'] = $token;
		}

		$firstname = isset($req_data->first_name) ? trim($req_data->first_name) : "";
		$lastname = isset($req_data->last_name) ? trim($req_data->last_name) : "";
		$password = isset($req_data->user_password) ? $req_data->user_password : "";
		$confirm_password = isset($req_data->confirm_password) ? $req_data->confirm_password : "";
		$username = isset($req_data->username) ? strtolower(trim($req_data->username)) : "";
		$phone = isset($req_data->user_phone) ? trim($req_data->user_phone) : "";
		$couponName = isset($req_data->coupon) ? trim($req_data->coupon) : "";
		$email = isset($req_data->user_email) ? strtolower(trim($req_data->user_email)) : "";
		$user_package = isset($req_data->user_package) ? strtolower(trim($req_data->user_package)) : "";
		$accepted_terms = isset($req_data->terms) ? true : false;
		$country = trim($req_data?->country ?? "");
		$user_skill = strtolower(trim($req_data?->user_skill ?? ""));


		$referral_username = isset($request->query->id) ? urldecode($request->query->id) : "james";

		$message = "";

		if (isset($_POST['nocsrf']) != isset($_SESSION['token'])) {
			$message = "<span class='error'>Invalid token</span>";	

			Response::send([
				"message"=> $message,
				"status" => 0
			], 400);
		}

		$user = new UserModel();
		$affiliate = new AffiliateModel();
		$coupon = new CouponModel();
		$Team = new Team();

		$referral_user = $user->where('username', $referral_username)->first('id');

		$referrer_user = new UserController($referral_user?->id);
		$referrer_id = $referrer_user->affiliate_id;

		if (!$accepted_terms) {
			$message = "Please read and accept our terms of service and privacy policy";
			
			// self::useTemplate('screens/auth/signup/Signup', "default", ["message"=> $message ]);
			// exit;
			Response::send([
				"message"=> $message,
				"status" => 0
			], 400);

		}

		if (!$referrer_id) {
			$message = "Invalid referral user $referral_username";

			Response::send([
				"message"=> $message,
				"status" => 0
			], 400);

		}

		if ($user_skill == "none" || $user_skill == "") {
			$message = "Please select a skill";
			Response::send([
				"message"=> $message,
				"status" => 0
			], 400);
		}

		// if (!in_array($country, ["nigeria", "foreign"])) {
		// 	$message = "Select a valid country!";
		// 	Response::send([
		// 		"message"=> $message,
		// 		"status" => 0
		// 	]);
		// }

		if (!in_array($user_package, ["anchor-pro", "anchor-lite"])) {
			$message = "Select a valid package!";
			Response::send([
				"message"=> $message,
				"status" => 0
			], 400);
		}

		if (strlen($firstname) < 3 || strlen($firstname) > 16) {
			$message = "Invalid firstname character length";
			Response::send([
				"message"=> $message,
				"status" => 0
			], 400);
		}


		if (!preg_match('/^[a-zA-Z0-9_]+$/', $firstname)) {
			$message = "Invalid first name. Special characters are not allowed!";
			Response::send([
				"message"=> $message,
				"status" => 0
			], 400);
		}

		if (strlen($lastname) < 3 || strlen($lastname) > 16) {
			$message = "Invalid lastname character length";
			Response::send([
				"message"=> $message,
				"status" => 0
			], 400);
		}


		if (!preg_match('/^[a-zA-Z0-9_]+$/', $lastname)) {
			$message = "Invalid last name. Special characters are not allowed!";
			Response::send([
				"message"=> $message,
				"status" => 0
			], 400);
		}

		if (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
			$message = "Invalid username. Special characters are not allowed!";
			Response::send([
				"message"=> $message,
				"status" => 0
			], 400);
		}

		if (strlen($password) < 3 || strlen($password) > 60 ) {
			$message = "Invalid password!";
			Response::send([
				"message"=> $message,
				"status" => 0
			], 400);
		}

		if ($confirm_password != $password) {
			$message = "Passwords don't match";
			Response::send([
				"message"=> $message,
				"status" => 0
			], 400);
		}
		
		if (strlen($username) < 3 || strlen($username) > 16 ) {
			$message = "Invalid username!'";
			Response::send([
				"message"=> $message,
				"status" => 0
			], 400);
		}
		if  (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
			$message = "Invalid email!";
			Response::send([
				"message"=> $message,
				"status" => 0
			], 400);
		}

		if (empty($couponName)) {
			$message = "Input a coupon!";
			Response::send([
				"message"=> $message,
				"status" => 0
			], 400);
		}

		// if ($referrer_user->user_id != 1 && $referrer_user->package != $user_package) {
		// 	$message = "Referrer package don't match";
		// 	Response::send([
		// 		"message"=> $message,
		// 		"status" => 0
		// 	]);
		// }

		if ($referrer_user->country != "nigeria" && $country == "nigeria") {
			$message = "Referrer cannot refer this country";
			Response::send([
				"message"=> $message,
				"status" => 0
			], 400);
		}

		$checkCoupon = $coupon->where('name', $couponName)->and('status', 'active')->first();

		if (!$checkCoupon) {
			$message = "Invalid coupon or coupon code used!";
			Response::send([
				"message"=> $message,
				"status" => 0
			], 400);
		}

		if ($country == "nigeria" && !in_array($checkCoupon->type, ["anchor-pro", "anchor-lite"])) {
			$message = "Coupon code doesn't match country ";
			Response::send([
				"message"=> $message,
				"status" => 0
			], 400);
		}

		if ($country != "nigeria" && !in_array($checkCoupon->type, ["fx-anchor-pro", "fx-anchor-lite"])) {
			$message = "Coupon code doesn't match country ";
			Response::send([
				"message"=> $message,
				"status" => 0
			], 400);
		}

		$coupon_type = str_replace("fx-", "", $checkCoupon->type);

		if ($coupon_type != $user_package) {
			$message = "Invalid coupon ";
			Response::send([
				"message"=> $message,
				"status" => 0
			], 400);
		}

		if ($user->where('username', $username)->first()) {
			$message = "Username already exists. Kindly use a different username to sign up";
			Response::send([
				"message"=> $message,
				"status" => 0
			], 400);
		}

		if (!$user->where('email', $email)->first()) {
			
			if ($referrer_id == 1) {
				$coupon_user = "username: -". $username . "- " . $phone . " referred by: - none";
			} else {
				$coupon_user = "username: -". $username . "- " . $phone . " referred by: -" . $referrer_user->username;
			}

			$user_payload = [
				'id'=>null,
				'username'=>$username,
				'password'=>password_hash($password, PASSWORD_BCRYPT),
				'first_name'=>$firstname,
				'last_name'=>$lastname,
				'email'=>$email,
				'phone'=>$phone,
				'type'=>$user_package,
				'pin'=>'1234',
				'verified_email'=>'no',
				'verified_phone'=>'no',
				'country'=>$country,
				'tracked_country'=>'',
				'skill' => $user_skill,
				'is_vendor' => 'no',
				'is_locked' => 'no'
			];

			$affiliate_payload = [
				'id' => null,
				'referrer_id' => $referrer_id ?? 1,
				'shares_balance' => 0,
				'points_balance' => 6200,
				'referral_balance' => 0,
				'ebook_sales' => 0,
				'total_earnings' => 0,
				'package' => $user_package,
				'withdrawals' => 0,
				'coupon' => $couponName,
				'referrals' => 0,
				'indirect_referrals' => 0,
				'upline_share'=>0,
				'wallet_balance'=>0,
				'mlm_count'=>0,
				'resub_count'=>0,
				'meta_data' => "",
				'ref_contest'=>0,
				'team_id' => 0,
				'first_spill' => 0,
				'second_spill' => 0,
				'hike_balance' => 0
			];

			$referralModal = new ReferralModel();

			if ($user_package == "anchor-pro") {
				$user->create($user_payload);
				$new_user = $user->where("username", $username)->first();
				$affiliate_payload['user_id'] = $new_user->id;
				$affiliate_payload['points_balance'] = 7500;

				$coupon->where('name', $couponName)->update([
					'status' => 'used',
					'used_by'=>$coupon_user
				]);
				

				$affiliate->create($affiliate_payload);


				$referral_bonus = 5200;
				$first_spill_bonus = 200;
				$second_spill_bonus = 100;

				if ($referrer_user->affiliate_id != null) {
					if ($referrer_user->package == "anchor-pro") {
						$referral_bonus = 7200;
					}

					$first_level_upline = new AffiliateController($referrer_user->upline_id);
					$second_level_upline = new AffiliateController($first_level_upline->upline_id);

					if ($first_level_upline->package == "anchor-pro") {
						$first_spill_bonus = 400;
					}

					if ($second_level_upline->package == "anchor-pro") {
						$second_spill_bonus = 200;
					}

					$affiliate->where('id', $referrer_user->affiliate_id)
					->increment('referral_balance', $referral_bonus)
					->increment('total_earnings', $referral_bonus)
					->increment('ref_contest', 1)
					->increment('referrals', 1)
					->update();

					$referrer_user->referral_balance = $referrer_user->referral_balance + $referral_bonus;
					$referrer_user->total_earnings = $referrer_user->total_earnings + $referral_bonus;
					$referrer_user->referrals = $referrer_user->referrals + 1;

					$affiliate->where('id', $referrer_user->upline_id)
					->increment('referral_balance', $first_spill_bonus)
					->increment('total_earnings', $first_spill_bonus)
					->increment('indirect_referrals', 1)
					->increment('first_spill', $first_spill_bonus)
					->update();

					$first_level_upline->referral_balance = $first_level_upline->referral_balance + $first_spill_bonus;
					$first_level_upline->total_earnings = $first_level_upline->total_earnings + $first_spill_bonus;
					$first_level_upline->first_spill = $first_level_upline->first_spill + $first_spill_bonus;
					$first_level_upline->indirect_referrals = $first_level_upline->indirect_referrals + 1;

					$affiliate->where('id', $first_level_upline->upline_id)
					->increment('referral_balance', $second_spill_bonus)
					->increment('total_earnings', $second_spill_bonus)
					->increment('indirect_referrals', 1)
					->increment('second_spill', $second_spill_bonus)
					->update();

					$second_level_upline->referral_balance = $second_level_upline->referral_balance + $first_spill_bonus;
					$second_level_upline->total_earnings = $second_level_upline->total_earnings + $first_spill_bonus;
					$second_level_upline->second_spill = $second_level_upline->second_spill + $first_spill_bonus;
					$second_level_upline->indirect_referrals = $second_level_upline->indirect_referrals + 1;

					// $referrer_user->commit();
					// $first_level_upline->commit();
					// $second_level_upline->commit();

					if ($referrer_user->team_id) {
						$Team->where('id', $referrer_user->team_id)->increment('earnings', $referral_bonus)->update();
					}

					if ($first_level_upline->team_id) {
						$Team->where('id', $first_level_upline->team_id)->increment('earnings', $first_spill_bonus)->update();
					}

					if ($second_level_upline->team_id) {
						$Team->where('id', $second_level_upline->team_id)->increment('earnings', $second_spill_bonus)->update();
					}

					$referralModal->insertMany([
						[
							"id"=>null,
							"referrer_id"=>$referrer_id,
							"user_id"=>$new_user->id,
							"amount"=> $referral_bonus,
							"type"=>"direct_ref",
							"description"=>"direct referrer"
						],
						[
							"id"=>null,
							"referrer_id"=>$referrer_user->upline_id,
							"user_id"=>$new_user->id,
							"amount"=>  $first_spill_bonus,
							"type"=>"first_gen",
							"description"=>"first generation indirect referrer"
						],
						[
							"id"=>null,
							"referrer_id"=>$first_level_upline->upline_id,
							"user_id"=>$new_user->id,
							"amount"=> $second_spill_bonus,
							"type"=>"second_gen",
							"description"=>"second generation indirect referrer"
						]
					]);
				}

				EarningService::addEarnings([
					[
						'id'=>null,
						'user_id'=>$new_user->id,
						'description'=>'Received Signup bonus of $' . round(6000 / 1000, 2),
						'type'=>'credit'
					],
					[
						'id'=>null,
						'user_id'=>$referrer_user->user_id,
						'description'=>'Received referral bonus of $' . round($referral_bonus / $referrer_user->rate, 2). ' from '.$new_user->username,
						'type'=>'credit'
					],
					[
						'id'=>null,
						'user_id'=>$first_level_upline->user_id,
						'description'=>'Received first level indirect referral bonus of $' . round($first_spill_bonus / $first_level_upline->rate, 2). ' from '.$new_user->username . ' referred by ' . $referrer_user->username,
						'type'=>'credit'
					],
					[
						'id'=>null,
						'user_id'=>$second_level_upline->user_id,
						'description'=>'Received second level indirect referral bonus of $' . round($second_spill_bonus / $second_level_upline->rate, 2). ' from '.$new_user->username . ' referred by ' . $referrer_user->username,
						'type'=>'credit'
					],
				]);
			} else {
				$referral_bonus = 5200;
				$first_spill_bonus = 200;
				$second_spill_bonus = 100;

				$user->create($user_payload);
				if ($referrer_user->affiliate_id != null) {
					$affiliate->where('id', $referrer_user->affiliate_id)
					->increment('referral_balance', $referral_bonus)
					->increment('total_earnings', $referral_bonus)
					->increment('ref_contest', 1)
					->increment('referrals', 1)
					->update();

					$referrer_user->referral_balance = $referrer_user->referral_balance + $referral_bonus;
					$referrer_user->total_earnings = $referrer_user->total_earnings + $referral_bonus;
					$referrer_user->referrals = $referrer_user->referrals + 1;
			
					$affiliate->where('id', $referrer_user->upline_id)
					->increment('referral_balance', $first_spill_bonus)
					->increment('total_earnings', $first_spill_bonus)
					->increment('indirect_referrals', 1)
					->increment('first_spill', $first_spill_bonus)
					->update();
				
					$first_level_upline = new AffiliateController($referrer_user->upline_id);

					$first_level_upline->referral_balance = $first_level_upline->referral_balance + $first_spill_bonus;
					$first_level_upline->total_earnings = $first_level_upline->total_earnings + $first_spill_bonus;
					$first_level_upline->first_spill = $first_level_upline->first_spill + $first_spill_bonus;
					$first_level_upline->indirect_referrals = $first_level_upline->indirect_referrals + 1;

					$affiliate->where('id', $first_level_upline->upline_id)
					->increment('referral_balance', $second_spill_bonus)
					->increment('total_earnings', $second_spill_bonus)
					->increment('indirect_referrals', 1)
					->increment('second_spill', $second_spill_bonus)
					->update();

					$second_level_upline = new AffiliateController($first_level_upline->upline_id);

					$second_level_upline->referral_balance = $second_level_upline->referral_balance + $first_spill_bonus;
					$second_level_upline->total_earnings = $second_level_upline->total_earnings + $first_spill_bonus;
					$second_level_upline->second_spill = $second_level_upline->second_spill + $first_spill_bonus;
					$second_level_upline->indirect_referrals = $second_level_upline->indirect_referrals + 1;

					if ($referrer_user->team_id) {
						$Team->where('id', $referrer_user->team_id)->increment('earnings', $referral_bonus)->update();
					}

					if ($first_level_upline->team_id) {
						$Team->where('id', $first_level_upline->team_id)->increment('earnings', $first_spill_bonus)->update();
					}

					if ($second_level_upline->team_id) {
						$Team->where('id', $second_level_upline->team_id)->increment('earnings', $second_spill_bonus)->update();
					}
				}
				
				$new_user = $user->where("username", $username)->first();
				$affiliate_payload['user_id'] = $new_user->id;

				$coupon->where('name', $couponName)->update([
					'status' => 'used',
					'used_by'=>$coupon_user
				]);
				
				$affiliate->create($affiliate_payload);


				// $referrer_user->commit();
				// $first_level_upline->commit();
				// $second_level_upline->commit();

				$referralModal->insertMany([
					[
						"id"=>null,
						"referrer_id"=>$referrer_id,
						"user_id"=>$new_user->id,
						"amount"=>5200,
						"type"=>"direct_ref",
						"description"=>"direct referrer"
					],
					[
						"id"=>null,
						"referrer_id"=>$referrer_user->upline_id,
						"user_id"=>$new_user->id,
						"amount"=>$first_spill_bonus,
						"type"=>"first_gen",
						"description"=>"first generation indirect referrer"
					],
					[
						"id"=>null,
						"referrer_id"=>$first_level_upline->upline_id,
						"user_id"=>$new_user->id,
						"amount"=>$second_spill_bonus,
						"type"=>"second_gen",
						"description"=>"second generation indirect referrer"
					]
				]);

				EarningService::addEarnings([
					[
						'id'=>null,
						'user_id'=>$new_user->id,
						'description'=>'Received Signup bonus of $' . round(5000 / 1000, 2),
						'type'=>'credit'
					],
					[
						'id'=>null,
						'user_id'=>$referrer_user->user_id,
						'description'=>'Received referral bonus of $' . round(5200 / $referrer_user->rate, 2). ' from '.$new_user->username,
						'type'=>'credit'
					],
					[
						'id'=>null,
						'user_id'=>$first_level_upline->user_id,
						'description'=>'Received first level indirect referral bonus of $' . round($first_spill_bonus / $first_level_upline->rate, 2). ' from '.$new_user->username . ' referred by ' . $referrer_user->username,
						'type'=>'credit'
					],
					[
						'id'=>null,
						'user_id'=>$second_level_upline->user_id,
						'description'=>'Received second level indirect referral bonus of $' . round($second_spill_bonus / $second_level_upline->rate, 2). ' from '.$new_user->username . ' referred by ' . $referrer_user->username,
						'type'=>'credit'
					],
				]);


				// Signup message
				$signup_message = <<<EOD
					Welcome to <b>Anchor It</b>, we love having you here <br /><br />

					You have recieved a welcome share trend bonus of $5<br /><br />

					On Anchor It, you stand the chance of acquiring the best skills set from the comfort of your home <br /><br />

					Visit your dashboard now to get started <br /><br />

					Best regards
				EOD;

				EmailController::sendEmail(
					$email,
					'Welcome to Anchor It',
					$signup_message
				);


				// Referral bonus message
				$referral_bonus_message = <<<EOD
					Congratulations, $referrer_user->username, you have made a successful sales commission on Anchor It and have earned 4.2$ <br /><br />

					To view this value,kindly login to you dashboard to access it <br /><br />

					We're wishing you greater sales in the nearest days <br /><br />

					Best regards
				EOD;

				EmailController::sendEmail(
					$referrer_user->email,
					'Anchor It Bonus',
					$referral_bonus_message
				);

			}

			$message = "<span class='success'>Account created successfully! Welcome To Anchor It";
			
			session_destroy();

			Response::send([
				"message"=> $message,
				"status" => 1
			], 200);
		} else {
			$message = "Email already registered!";
			Response::send([
				"message"=> $message,
				"status" => 0
			], 400);
		}
    }

	public static function signupView(Request $request) {
		$user = new UserModel();

		$referral_username = isset($request->query->id) ? urldecode($request->query->id) : "james";
		$referral_user = $user->where('username', $referral_username)->first('id');

		$referrer_user_data = null;
		if ($referral_user?->id) {
			$referrer_user_data = new UserController($referral_user?->id);
		}
		
		$referrer_id = $referrer_user_data?->affiliate_id ?? 1;

		self::useTemplate("screens/auth/signup/Signup", layout: "main", inputData: ['referrer_username'=>$referrer_id == 1 ? "none" : $referrer_user_data?->username ?? "none"]);
	}

	public static function loginView(Request $request) {
		self::useTemplate("screens/auth/signin/Signin", layout: "main", inputData: ["path" => $request->path]);
	}

    public static function login(Request $request) {
		$req_data = $request->body;

		$redirect_url = $request->query?->redirect ?? "";

		$username = isset($req_data->username) ? strtolower(trim($req_data->username)) : "";
		$password = $req_data->password ?? "";
		$nocsrf = $req_data->nocsrf ?? "";

		session_start();
		$cstrong = True;
		$token = bin2hex(openssl_random_pseudo_bytes(64, $cstrong));
		if (!isset($_SESSION['token'])) {
			$_SESSION['token'] = $token;
		}

		if ($nocsrf != $_SESSION['token']) {
			$message = "<span class='error'>Invalid token</span>";	

			Response::send([
				"message"=> $message,
				"status" => 0
			], 400);
		}
	

		$user = new UserModel();

		if (!$user->where('username', $username)->first() && !$user->where('email', $username)->first()) {
			$message = "<span class='error'>Invalid email or username!</span>";
			Response::send([
				"message"=> $message,
				"status" => 0
			], 400);
		}

		if (!password_verify($password, $user->where('username', $username)->or('email', $username)->first()?->password)) {
			$message = "<span class='error'>Incorrect password!</span>";
			Response::send([
				"message"=> $message,
				"status" => 0
			], 400);
		}

		$message = "<div class='msg-wrapper'><span class='msg-success'>Logged in successfully!</span></div>";

		$user_info = $user->where('username', $username)->or('email', $username)->first();

		$user_data = array('username'=>$username, 'user_id'=>$user_info->id, 'exp'=>(time() + 1800));
		$auth_token = JwtUtility::get_token($user_data);

		setcookie("SNID", $auth_token, time() + 1800, '/', "", "", TRUE);
		
		session_destroy();

		Response::send([
			"message"=> "Signup success",
			"status" => 1
		], 200);
    }


    public static function logout(Request $request) {
		$req_data = $request->body;

		// if ($_POST['nocsrf'] != $_SESSION['token']) {
		// 	die("Invalid token");
		// }

 		if (isset($_COOKIE['SNID'])) {
		    unset($_COOKIE['SNID']);
		    setcookie('SNID', '', time() - 3600, '/');
		}

		Response::redirect("/signin");
    }



	public static function forgotPassword(Request $request) {
		$req_data = $request->body;

		session_start();
		$cstrong = True;
		$token = bin2hex(openssl_random_pseudo_bytes(64, $cstrong));
		if (!isset($_SESSION['token'])) {
			$_SESSION['token'] = $token;
		}

		$homeURL = env("APP_URL");

		$email = isset($req_data->email) ? trim($req_data->email) : "";
		$message = "";

		if (isset($_POST['nocsrf']) != $_SESSION['token']) {
			$message = "<span class='error'>Invalid token</span>";	
			Response::view('screens/auth/forgot_password/ForgotPassword', ["message"=> $message ]);
		}

		if (empty($email)) {
			$message = "<span class='error'>please enter a valid email address</span>";
			Response::view('screens/auth/forgot_password/ForgotPassword', ["message"=> $message ]);
		}

		$UserModel = new UserModel();

		$checkUser = $UserModel->where('email', $email)->first();
		if (!$checkUser) {
			$message = "<span class='error'>Email address not found!</span>";
			Response::view('screens/auth/forgot_password/ForgotPassword', ["message"=> $message ]);
		}

		$user_id = $checkUser->id;

		$cstrong = True;
		$token = bin2hex(openssl_random_pseudo_bytes(64, $cstrong));

		DB::fetch('INSERT INTO forgot_password_tokens VALUES (null, :token, :user_id)', array(':token'=>sha1($token), ':user_id'=>$user_id));

		$reset_password_message = <<<EOD
			You recently requested to reset your password. <a href="$homeURL/password/reset?user=$user_id&token=$token">click here</a> to reset your password
		EOD;

		EmailController::sendEmail(
			$email,
			'Anchor It Password Reset',
			$reset_password_message
		);

		session_destroy();
		
		$message = "<span class='success'>Password reset link has been sent to your email</span>";
		Response::view('screens/auth/forgot_password/ForgotPassword', ["message"=> $message]);
    }

	public static function resetPassword(Request $request) {
		$req_data = $request->body;
		$user_id = $request->query->user;
		$password_token = $request->query->token;

		session_start();
		$cstrong = True;
		$token = bin2hex(openssl_random_pseudo_bytes(64, $cstrong));
		if (!isset($_SESSION['token'])) {
			$_SESSION['token'] = $token;
		}

		$homeURL = env("APP_URL");

		$new_password = isset($req_data->new_password) ? trim($req_data->new_password) : "";
		$message = "";

		if (isset($_POST['nocsrf']) != $_SESSION['token']) {
			$message = "<span class='error'>Invalid token</span>";	
			Response::view('screens/auth/reset_password/ResetPassword', ["message"=> $message]);
		}

		
		if (strlen($new_password) < 3 && strlen($new_password) > 60 ) {
			$message = "<span class='error'>Invalid password length</span>";
			Response::view('screens/auth/reset_password/ResetPassword', ["message"=> $message, "user"=>$user_id, "token"=>$password_token]);
		}


		$checkToken = DB::fetch('SELECT user_id FROM forgot_password_tokens WHERE token=:token', array(':token'=>sha1($password_token)));

		if (!$checkToken) {
			$message = "<span class='error'>Invalid password token</span>";	
			Response::view('screens/auth/reset_password/ResetPassword', ["message"=> $message, "user"=>$user_id, "token"=>$password_token]);
		}

		$pass_user_id = $checkToken[0]->user_id;

		if ($user_id != $pass_user_id) {
			$message = "<span class='error'>User token mismatch</span>";
			Response::view('screens/auth/reset_password/ResetPassword', ["message"=> $message, "user"=>$user_id, "token"=>$password_token]);
		}

		$UserModel = new UserModel();

		if (!$UserModel->where('id', $pass_user_id)->first()) {
			$message = "<span class='error'>Invalid User</span>";
			Response::view('screens/auth/reset_password/ResetPassword', ["message"=> $message, "user"=>$user_id, "token"=>$password_token]);
		}

		$UserModel->where('id', $user_id)->update(['password' => password_hash($new_password, PASSWORD_BCRYPT)]);

		DB::fetch("DELETE FROM forgot_password_tokens WHERE user_id=:user_id", array(':user_id'=>$pass_user_id));

		session_destroy();

		$message = "<span class='success'>Password reset successful</span>";
		Response::view('screens/auth/reset_password/ResetPassword', ["message"=> $message, "user"=>$user_id, "token"=>$password_token]);
    }

	public static function forgotPasswordView(Request $request) {
		// session_start();
		$cstrong = True;
		$token = bin2hex(openssl_random_pseudo_bytes(64, $cstrong));
		
		if (!isset($_SESSION['token'])) {
			$_SESSION['token'] = $token;
		}

		self::useTemplate('screens/auth/forgot_password/ForgotPassword', "default");
	}

	public static function resetPasswordView(Request $request) {
		$user_id = $request->query->user ?? "";
		$password_token = $request->query->token ?? "";

		// session_start();
		$cstrong = True;
		$token = bin2hex(openssl_random_pseudo_bytes(64, $cstrong));
		
		if (!isset($_SESSION['token'])) {
			$_SESSION['token'] = $token;
		}

		if (!$user_id || !$password_token) {
			$message = "<span class='error'>Invalid Link</span>";
			self::useTemplate('screens/auth/reset_password/ResetPassword', "default", ["message"=> $message, "user"=>"", "token"=>""]);
		}

		self::useTemplate('screens/auth/reset_password/ResetPassword', "default", ["user"=>$user_id, "token"=>$password_token]);
	}
}