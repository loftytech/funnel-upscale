<?php
namespace App\Controllers;

use App\Controllers\Controller;
use App\Framework\Utilities\HttpRequest;
use App\Framework\Utilities\Request;
use App\Framework\Utilities\Response;
use App\Models\BankAccountModel;
use App\Controllers\UserController;
use App\Framework\Database\Database as DB;
use App\Models\SecondaryBankAccount;
use App\Services\RedisService;

class WithdrawalController extends Controller {

	public static $bank_list = [
		["bank_name" => "FirstBank", "bank_code" => "011"],
		["bank_name" => "UBA", "bank_code" => "033"],
		["bank_name" => "GT Bank", "bank_code" => "058"],
		["bank_name" => "Zenith Bank", "bank_code" => "057"],
		["bank_name" => "Polaris Bank", "bank_code" => "076"],
		["bank_name" => "Union Bank", "bank_code" => "032"],
		["bank_name" => "Stanbic Bank", "bank_code" => "221"],
		["bank_name" => "Sterling Bank", "bank_code" => "232"],
		["bank_name" => "Wema Bank", "bank_code" => "035"],
		["bank_name" => "Eco Bank", "bank_code" => "050"],
		["bank_name" => "Fidelity Bank", "bank_code" => "070"],
		["bank_name" => "FCMB", "bank_code" => "214"],
		["bank_name" => "Access Bank", "bank_code" => "044"],
		["bank_name" => "Daimond Bank", "bank_code" => "063"],
		["bank_name" => "standard chartered Bank", "bank_code" => "068"],
		["bank_name" => "Keystone Bank", "bank_code" => "082"],
		["bank_name" => "Heritage Bank", "bank_code" => "030"],
		["bank_name" => "Providus Bank", "bank_code" => "101"],
		["bank_name" => "Jaiz Bank", "bank_code" => "301"],
		["bank_name" => "Kuda Bank", "bank_code" => "090267"],
		["bank_name" => "Paycom", "bank_code" => "305"],
		["bank_name" => "Rubies MFB", "bank_code" => "090175"],
		["bank_name" => "VFD Bank", "bank_code" => "090110"],
		["bank_name" => "PalmPay", "bank_code" => "100033"],
		["bank_name" => "Opay", "bank_code" => "100004"],
		["bank_name" => "Vodafone", "bank_code" => "VODAFONE"],
		["bank_name" => "TIGO", "bank_code" => "bank_code"],
		["bank_name" => "MTN Mobile", "bank_code" => "MTN"],
		["bank_name" => "ORANGE MONEY", "bank_code" => "ORANGEMONEY"],
	];

	public static $primary_bank_list = [
		["bank_name" => "FirstBank", "bank_code" => "011"],
		["bank_name" => "UBA", "bank_code" => "033"],
		["bank_name" => "GT Bank", "bank_code" => "058"],
		["bank_name" => "Zenith Bank", "bank_code" => "057"],
		["bank_name" => "Polaris Bank", "bank_code" => "076"],
		["bank_name" => "Union Bank", "bank_code" => "032"],
		["bank_name" => "Stanbic Bank", "bank_code" => "221"],
		["bank_name" => "Sterling Bank", "bank_code" => "232"],
		["bank_name" => "Wema Bank", "bank_code" => "035"],
		["bank_name" => "Eco Bank", "bank_code" => "050"],
		["bank_name" => "Fidelity Bank", "bank_code" => "070"],
		["bank_name" => "FCMB", "bank_code" => "214"],
		["bank_name" => "Access Bank", "bank_code" => "044"],
		["bank_name" => "Daimond Bank", "bank_code" => "063"],
		["bank_name" => "standard chartered Bank", "bank_code" => "068"],
		["bank_name" => "Keystone Bank", "bank_code" => "082"],
		["bank_name" => "Heritage Bank", "bank_code" => "030"],
		["bank_name" => "Providus Bank", "bank_code" => "101"],
		["bank_name" => "Jaiz Bank", "bank_code" => "301"],
		["bank_name" => "Vodafone", "bank_code" => "VODAFONE"],
		["bank_name" => "TIGO", "bank_code" => "bank_code"],
		["bank_name" => "MTN Mobile", "bank_code" => "MTN"],
		["bank_name" => "ORANGE MONEY", "bank_code" => "ORANGEMONEY"],
	];

	public static function getView(Request $request) {
		$user = new UserController($request->extras->user_id);
		$BankAccount = new BankAccountModel();
		$SecondaryBankAccount = new SecondaryBankAccount();
		$redis = new RedisService();

		if ($user->is_locked) {
			Response::redirect("/dashboard");
		}

        $withrawal_form_status = $redis::get("withrawal_form_status", json: false);
        if (!$withrawal_form_status) {
			$withrawal_form_status = DB::query('SELECT option_value FROM options WHERE option_name="withrawal_form_status"')[0]['option_value'];
			$redis::set("withrawal_form_status", $withrawal_form_status, 14400, false);
		}

		$withdrawal_status = $redis::get("withdrawal_status", json: false);
        if (!$withdrawal_status) {
			$withdrawal_status = DB::query('SELECT option_value FROM options WHERE option_name="withdrawal_status"')[0]['option_value'];
			$redis::set("withdrawal_status", $withdrawal_status, 14400, false);
		}

		$withrawal_bank_account = $redis::get("withrawal_bank_account", json: false);
        if (!$withrawal_bank_account) {
			$withrawal_bank_account = DB::query('SELECT option_value FROM options WHERE option_name="withrawal_bank_account"')[0]['option_value'];
			$redis::set("withrawal_bank_account", $withrawal_bank_account, 14400, false);
		}

		if ($withrawal_bank_account == "secondary") {
			$secondary_bank_account = $redis::get("secondary_bank_account_user_$user->user_id");
			if ($secondary_bank_account) {
				$bankAccount = $secondary_bank_account;
			} else {
				$bankAccount = $SecondaryBankAccount->where('user_id', $user->user_id)->first();
				if ($bankAccount) {
					$redis::set("secondary_bank_account_user_$user->user_id", $bankAccount, 14400);
				} else {
					$redis::set("secondary_bank_account_user_$user->user_id", $bankAccount, 14400);
				}
			}
		} else {
			$primary_bank_account = $redis::get("primary_bank_account_user_$user->user_id");
			if ($primary_bank_account) {
				$bankAccount = $primary_bank_account;
			} else {
				$bankAccount = $BankAccount->where('user_id', $user->user_id)->first();
				if ($bankAccount) {
					$redis::set("primary_bank_account_user_$user->user_id", $bankAccount, 14400);
				} else {
					$redis::set("primary_bank_account_user_$user->user_id", $bankAccount, 14400);
				}
			}
		}

		self::useTemplate("screens/dashboard/wallet/Wallet", "dashboard/dashboard", ["message"=> "", "user"=>$user, "bankAccount"=>$bankAccount, "withrawal_form_status" => $withrawal_form_status, "withdrawal_status" => $withdrawal_status, "path" => $request->path]);
	}

	public static function queryBankAccount(Request $request) {
		$req_data = $request->body;

		$accountNumber = trim($req_data->accountNumber ?? "");
		$bankTag = $req_data->bankTag ?? "";
		$user = new UserController($request->extras->user_id);

		$is_nigeria = $user->country == "nigeria" ? true : false;

		if ($is_nigeria && strlen($accountNumber) != 10) {
			$message = "<span class='error'>Invalid account number</span>";
			Response::send([
				"status"=>0,
				"message" => $message
			], 400);
		}

		if ($bankTag == "none") {
			$message = "<span class='error'>Please select a bank</span>";
			Response::send([
				"status"=>0,
				"message" => $message
			], 400);
		}

		$resolved_name = "";

		if ($is_nigeria) {
			$headers = [
				"Content-Type"=> "application/json",
				"Authorization"=> "Bearer ".env("FLUTTER_WAVE_SECRET_KEY"),
			];
	
			$res_data = HttpRequest::withHeaders($headers)->post("https://api.flutterwave.com/v3/accounts/resolve", [
				'account_number'=> $accountNumber,
				'account_bank'=> $bankTag
			]);
	
			if ($res_data->data->status != "success") {
				$message = "<span class='error'>An error occurred: ".$res_data->data->message."</span>";
				Response::send([
					"status"=>0,
					"message" => $message,
					"data" => [
						'account_number'=> $accountNumber,
						'account_bank'=> $bankTag
					]
				], 400);
			}
	
	
			$resolved_name = trim(preg_replace('/[\t\n\r\s]+/', ' ', strtolower($res_data->data->data->account_name)));
		} else {
			$resolved_name = $user->last_name . " " . $user->first_name;
		}
	
		$message = "<span class='success'>Account validated successfully</span>";
		Response::send([
			"status"=>1,
			"message" => $message,
			"data" => [
				"accountName" => $resolved_name
			]
		], 200);
    }

	public static function validateAccount(Request $request) {
		$req_data = $request->body;

		$accountNumber = trim($req_data->accountNumber ?? "");
		$bankTag = $req_data->bankTag ?? "";
		$user = new UserController($request->extras->user_id);
		$redis = new RedisService();

		$BankAccount = new BankAccountModel();
		$is_nigeria = $user->country == "nigeria" ? true : false;

		if ($is_nigeria && strlen($accountNumber) != 10) {
			$message = "<span class='error'>Invalid account number</span>";
			Response::send([
				"status"=>0,
				"message" => $message
			], 400);
		}

		if ($bankTag == "none") {
			$message = "<span class='error'>Please select a bank</span>";
			Response::send([
				"status"=>0,
				"message" => $message
			], 400);
		}

		$bankAccount = $BankAccount->where('user_id', $user->user_id)->first();
		if ($bankAccount) {
			$message = "<span class='error'>Account entry already exists</span>";
			Response::send([
				"status"=>0,
				"message" => $message
			], 400);
		}

		// $bankAccounts = $BankAccount->where('account_number', $accountNumber)->get();
		// if (count($bankAccounts) > 2) {
		// 	$message = "<span class='error'>Account number already used</span>";
		// 	Response::send([
		// 		"status"=>0,
		// 		"message" => $message
		// 	], 400);
		// }

		$resolved_name = "";

		$first_name = "";
		$last_name = "";
		$other_name = "";

		if ($is_nigeria) {
			$headers = [
				"Content-Type"=> "application/json",
				"Authorization"=> "Bearer ".env("FLUTTER_WAVE_SECRET_KEY"),
			];
	
			$res_data = HttpRequest::withHeaders($headers)->post("https://api.flutterwave.com/v3/accounts/resolve", [
				'account_number'=> $accountNumber,
				'account_bank'=> $bankTag
			]);
	
			if ($res_data->data->status != "success") {
				$message = "<span class='error'>An error occurred: ".$res_data->data->message."</span>";
				Response::send([
					"status"=>0,
					"message" => $message
				], 400);
			}
	
	
			$resolved_name = trim(preg_replace('/[\t\n\r\s]+/', ' ', strtolower($res_data->data->data->account_name)));
			$resolved_name_arr = explode(" ", $resolved_name);
			
	
			if (isset($resolved_name_arr[0])) {
				$last_name = $resolved_name_arr[0];
			}
			if (isset($resolved_name_arr[1])) {
				$first_name = $resolved_name_arr[1];
			}
			if (isset($resolved_name_arr[2])) {
				$other_name = $resolved_name_arr[2];
			}
	
			// $checkAccount = $BankAccount->where("account_name", $resolved_name)->get();
			// if (count($checkAccount) > 2) {
			// 	$message = "<span class='error'>User with same record already exists</span>";
			// 	Response::send([
			// 		"status"=>0,
			// 		"message" => $message
			// 	], 400);
			// }
	
			// $checkAccount = $BankAccount->where("account_name", " LIKE ",  "%".$first_name . " " . $last_name . "%")->or("account_name", " LIKE ",  "%".$last_name . " " . $first_name . "%")->get();
			// if (count($checkAccount) > 2) {
			// 	$message = "<span class='error'>Record already exists</span>";
			// 	Response::send([
			// 		"status"=>0,
			// 		"message" => $message
			// 	], 400);
			// }
			
		} else {
			$resolved_name = $user->last_name . " " . $user->first_name;

			$first_name = $user->first_name;;
			$last_name = $user->last_name;;
			$other_name = "";
		}
		
		$bankAccount = $BankAccount->where('user_id', $user->user_id)->first();
		
		if ($bankAccount) {

			$bank_data = [
				"first_name" => $first_name,
				"last_name" => $last_name,
				"other_name" => $other_name,
				"account_name" => $resolved_name,
				"account_number"=> $accountNumber,
				"bank_code" => $bankTag,
				"status" => "active",
				"meta_data" => "none",
			];

			$BankAccount->where('user_id', $user->user_id)->update($bank_data);

			$bank_data["id"] = $bankAccount["id"];
			$bank_data["user_id"] = $bankAccount["user_id"];
			$redis::set("primary_bank_account_user_$user->user_id", (object) $bank_data, 14400);
		} else {

			$bank_data = [
				"id" => null,
				"user_id" => $user->user_id,
				"first_name" => $first_name,
				"last_name" => $last_name,
				"other_name" => $other_name,
				"account_name" => $resolved_name,
				"account_number"=> $accountNumber,
				"bank_code" => $bankTag,
				"status" => "active",
				"meta_data" => "none",
			];

			$BankAccount->create($bank_data);
			$redis::set("primary_bank_account_user_$user->user_id", (object) $bank_data, 14400);
		}
	
		$message = "<span class='success'>Account validated successfully. Resolved Name: ". ucwords($resolved_name) ."</span>";
		Response::send([
			"status"=>1,
			"message" => $message
		], 200);
    }

	public static function validateSecondaryAccount(Request $request) {
		$req_data = $request->body;

		$accountNumber = trim($req_data->accountNumber ?? "");
		$bankTag = $req_data->bankTag ?? "";
		$user = new UserController($request->extras->user_id);
		$redis = new RedisService();

		$BankAccount = new SecondaryBankAccount();
		$is_nigeria = $user->country == "nigeria" ? true : false;

		if ($is_nigeria && strlen($accountNumber) != 10) {
			$message = "<span class='error'>Invalid account number</span>";
			Response::send([
				"status"=>0,
				"message" => $message
			], 400);
		}

		if ($bankTag == "none") {
			$message = "<span class='error'>Please select a bank</span>";
			Response::send([
				"status"=>0,
				"message" => $message
			], 400);
		}

		$bankAccount = $BankAccount->where('user_id', $user->user_id)->first();
		if ($bankAccount) {
			$message = "<span class='error'>Account entry already exists</span>";
			Response::send([
				"status"=>0,
				"message" => $message
			], 400);
		}

		// $bankAccounts = $BankAccount->where('account_number', $accountNumber)->get();
		// if (count($bankAccounts) > 2) {
		// 	$message = "<span class='error'>Account number already used</span>";
		// 	Response::send([
		// 		"status"=>0,
		// 		"message" => $message
		// 	], 400);
		// }

		$resolved_name = "";

		$first_name = "";
		$last_name = "";
		$other_name = "";

		if ($is_nigeria) {
			$headers = [
				"Content-Type"=> "application/json",
				"Authorization"=> "Bearer ".env("FLUTTER_WAVE_SECRET_KEY"),
			];
	
			$res_data = HttpRequest::withHeaders($headers)->post("https://api.flutterwave.com/v3/accounts/resolve", [
				'account_number'=> $accountNumber,
				'account_bank'=> $bankTag
			]);
	
			if ($res_data->data->status != "success") {
				$message = "<span class='error'>An error occurred: ".$res_data->data->message."</span>";
				Response::send([
					"status"=>0,
					"message" => $message
				], 400);
			}
	
	
			$resolved_name = trim(preg_replace('/[\t\n\r\s]+/', ' ', strtolower($res_data->data->data->account_name)));
			$resolved_name_arr = explode(" ", $resolved_name);
			
	
			if (isset($resolved_name_arr[0])) {
				$last_name = $resolved_name_arr[0];
			}
			if (isset($resolved_name_arr[1])) {
				$first_name = $resolved_name_arr[1];
			}
			if (isset($resolved_name_arr[2])) {
				$other_name = $resolved_name_arr[2];
			}
	
			// $checkAccount = $BankAccount->where("account_name", $resolved_name)->get();
			// if (count($checkAccount) > 2) {
			// 	$message = "<span class='error'>User with same record already exists</span>";
			// 	Response::send([
			// 		"status"=>0,
			// 		"message" => $message
			// 	], 400);
			// }
	
			// $checkAccount = $BankAccount->where("account_name", " LIKE ",  "%".$first_name . " " . $last_name . "%")->or("account_name", " LIKE ",  "%".$last_name . " " . $first_name . "%")->get();
			// if (count($checkAccount) > 2) {
			// 	$message = "<span class='error'>Record already exists</span>";
			// 	Response::send([
			// 		"status"=>0,
			// 		"message" => $message
			// 	], 400);
			// }
			
		} else {
			$resolved_name = $user->last_name . " " . $user->first_name;

			$first_name = $user->first_name;;
			$last_name = $user->last_name;;
			$other_name = "";
		}
		
		$bankAccount = $BankAccount->where('user_id', $user->user_id)->first();
		
		if ($bankAccount) {
			$bank_data = [
				"first_name" => $first_name,
				"last_name" => $last_name,
				"other_name" => $other_name,
				"account_name" => $resolved_name,
				"account_number"=> $accountNumber,
				"bank_code" => $bankTag,
				"status" => "active",
				"meta_data" => "none",
			];

			$BankAccount->where('user_id', $user->user_id)->update($bank_data);

			$bank_data["id"] = $bankAccount["id"];
			$bank_data["user_id"] = $bankAccount["user_id"];
			$redis::set("secondary_bank_account_user_$user->user_id", (object) $bank_data, 14400);
		} else {
			$bank_data = [
				"id" => null,
				"user_id" => $user->user_id,
				"first_name" => $first_name,
				"last_name" => $last_name,
				"other_name" => $other_name,
				"account_name" => $resolved_name,
				"account_number"=> $accountNumber,
				"bank_code" => $bankTag,
				"status" => "active",
				"meta_data" => "none",
			];

			$BankAccount->create($bank_data);
			$redis::set("secondary_bank_account_user_$user->user_id", (object) $bank_data, 14400);
		}
	
		$message = "<span class='success'>Account validated successfully. Resolved Name: ". ucwords($resolved_name) ."</span>";
		Response::send([
			"status"=>1,
			"message" => $message
		], 200);
    }

	public static function adminValidateAccount(Request $request) {
		$req_data = $request->body;

		$accountNumber = $req_data->accountNumber ?? "";
		$is_secondary = $req_data->is_secondary ?? false;
		$bankTag = $req_data->bankTag ?? "";
		$bypassCheck = $req_data->bypassCheck ?? "";
		$user_id = $req_data->user_id ?? 0;
		$user = new UserController((int) $user_id);

		$BankAccount = new BankAccountModel();

		if ($is_secondary) {
			$BankAccount = new SecondaryBankAccount();
		}

		if ($user_id == 0) {
			$message = "<span class='error'>Invalid user</span>";
			Response::send([
				"status"=>0,
				"message" => $message
			], 400);
		}

		if (strlen($accountNumber) != 10) {
			$message = "<span class='error'>Invalid account number</span>";
			Response::send([
				"status"=>0,
				"message" => $message
			], 400);
		}

		if ($bankTag == "none") {
			$message = "<span class='error'>Please select a bank</span>";
			Response::send([
				"status"=>0,
				"message" => $message
			], 400);
		}

		

		// $bankAccount = $BankAccount->where('account_number', $accountNumber)->first();
		// if ($bankAccount) {
		// 	$message = "<span class='error'>Account number already used</span>";
		// 	Response::send([
		// 		"status"=>0,
		// 		"message" => $message
		// 	], 400);
		// }

		$headers = [
			"Content-Type"=> "application/json",
			"Authorization"=> "Bearer ".env("FLUTTER_WAVE_SECRET_KEY"),
		];

		$res_data = HttpRequest::withHeaders($headers)->post("https://api.flutterwave.com/v3/accounts/resolve", [
			'account_number'=> $accountNumber,
			'account_bank'=> $bankTag
		]);

		if ($res_data->data->status != "success") {
			$message = "<span class='error'>An error occurred: ".$res_data->data->message."</span>";
			Response::send([
				"status"=>0,
				"message" => $message
			], 400);
		}

		$resolved_name = trim(preg_replace('/[\t\n\r\s]+/', ' ', strtolower($res_data->data->data->account_name)));
		$resolved_name_arr = explode(" ", $resolved_name);
		
		$first_name = "";
		$last_name = "";
		$other_name = "";
		if (isset($resolved_name_arr[0])) {
			$last_name = $resolved_name_arr[0];
		}
		if (isset($resolved_name_arr[1])) {
			$first_name = $resolved_name_arr[1];
		}
		if (isset($resolved_name_arr[2])) {
			$other_name = $resolved_name_arr[2];
		}

		// $checkAccount = $BankAccount->where("account_name", $resolved_name)->get();
		// if (count((array) $checkAccount) > 2) {
		// 	$message = "<span class='error'>User with same record already exists</span>";
		// 	Response::send([
		// 		"status"=>0,
		// 		"message" => $message
		// 	], 400);
		// }

		// if ($bypassCheck != "yes") {
		// 	$checkAccount = $BankAccount->where("account_name", " LIKE ",  "%".$first_name . " " . $last_name . "%")->or("account_name", " LIKE ",  "%".$last_name . " " . $first_name . "%")->first();
		// 	if ($checkAccount) {
		// 		$message = "<span class='error'>Record already exists. A match \"".$checkAccount->account_name."\" was found in the database</span>";
		// 		Response::send([
		// 			"status"=>0,
		// 			"message" => $message
		// 		], 400);
		// 	}
		// }


		$bankAccount = $BankAccount->where('user_id', $user->user_id)->first();
		
		if ($bankAccount) {
			// $message = "<span class='error'>Account entry already exists</span>";
			// Response::send([
			// 	"status"=>0,
			// 	"message" => $message
			// ], 400);
			$BankAccount->where('user_id', $user->user_id)->update([
				"first_name" => $first_name,
				"last_name" => $last_name,
				"other_name" => $other_name,
				"account_name" => $resolved_name,
				"account_number"=> $accountNumber,
				"bank_code" => $bankTag,
				"status" => "active",
				"meta_data" => "none",
			]);
		} else {

			$BankAccount->create([
				"id" => null,
				"user_id" => $user->user_id,
				"first_name" => $first_name,
				"last_name" => $last_name,
				"other_name" => $other_name,
				"account_name" => $resolved_name,
				"account_number"=> $accountNumber,
				"bank_code" => $bankTag,
				"status" => "active",
				"meta_data" => "none",
			]);
		}

	
		$message = "<span class='success'>Account validated successfully. Resolved Name: ". ucwords($resolved_name) ."</span>";
		Response::send([
			"status"=>1,
			"message" => $message
		], 200);
    }

	static private function has_emojis( $string ) {

		// Array of emoji (v12, 2019) unicodes from https://unicode.org/emoji/charts/emoji-list.html
	
		$encstr = rawurlencode($string);
		$stat = strpos($encstr,"%F0") !== false ? true : false;
		return $stat;
	}

	public static function withdrawEarnings(Request $request) {
		$req_data = $request->body;
		$user = new UserController($request->extras->user_id);
		$submited_amount = abs($req_data?->referral_amount ?? 0);


		if ($user->is_locked) {
			$message =  "<div class='form-response'><span class='error'>Account is locked!</span></div>";

			Response::send([
				"status"=>0,
				"message" => $message
			], 400);
		}

		$redis = new RedisService();


		$rate = $user->country == "nigeria" ? 1000 : 1000;


		if (preg_match('/\./', $submited_amount)) {
			$message =  "<div class='form-response'><span class='error'>Withdraw amount must be a whole number</span></div>";

			Response::send([
				"status"=>0,
				"message" => $message
			], 400);
		}

		if (isset($submited_amount)) {	
			$referral_amount = ((int) $submited_amount) * $rate;
			$points_amount = ((int) $submited_amount) * $rate;
		} else {
			$referral_amount = 0;
			$points_amount = 0;
		}

		try {
			if (!is_numeric($submited_amount)) {
				$message =  "<div class='form-response'><span class='error'>Earnings must be a number</span></div>";

				Response::send([
					"status"=>0,
					"message" => $message
				], 400);
			}
	
			if (self::has_emojis($user->username)) {
				error_log("lofty user with id: ".$user->user_id . " has been flagged");
				$message =  "<div class='form-response'><span class='error'>Account dissabled for withdrawal, please contact admin</span></div>";

				Response::send([
					"status"=>0,
					"message" => $message
				], 400);
			}

			



			$withrawal_form_status = $redis::get("withrawal_form_status", json: false);
			if ($withrawal_form_status) {
				$withrawal_form_status = DB::query('SELECT option_value FROM options WHERE option_name="withrawal_form_status"')[0]['option_value'];
			} else {
				$withrawal_form_status = DB::query('SELECT option_value FROM options WHERE option_name="withrawal_form_status"')[0]['option_value'];
				$redis::set("withrawal_form_status", $withrawal_form_status, 120, false);
			}

		


		



		

			if ($withrawal_form_status == "opened") {

				$redis_user = $redis::get("withdrawal-user-$user->user_id");
				if ($redis_user) {
					$message = "<span class='success'>Can only submit entry once every 20 mins</span>";
					Response::send([
						"status"=>0,
						"message" => $message
					], 400);
				}
		
				$redis::set("withdrawal-user-$user->user_id", $user, 1200);

				$withdrawal_status = $redis::get("withdrawal_status", json: false);
				if (!$withdrawal_status) {
					$withdrawal_status = DB::query('SELECT option_value FROM options WHERE option_name="withdrawal_status"')[0]['option_value'];
					$redis::set("withdrawal_status", $withdrawal_status, 120, false);
				}

				$withrawal_bank_account = $redis::get("withrawal_bank_account", json: false);
				if (!$withrawal_bank_account) {
					$withrawal_bank_account = DB::query('SELECT option_value FROM options WHERE option_name="withrawal_bank_account"')[0]['option_value'];
					$redis::set("withrawal_bank_account", $withrawal_bank_account, 120, false);
				}

				$withrawal_country = $redis::get("withrawal_country", json: false);
				if (!$withrawal_country) {
					$withrawal_country = DB::query('SELECT option_value FROM options WHERE option_name="withrawal_country"')[0]['option_value'];
					$redis::set("withrawal_country", $withrawal_country, 120, false);
				}

				if ($withrawal_country == "nigeria" && $user->country != "nigeria" ) {
					$message = "<div class='form-response'><span class='error'>Withdrawal unavailable for user country</span></div>";

					Response::send([
						"status"=>0,
						"message" => $message
					], 400);
				}

				if ($withrawal_country == "foreign" && $user->country == "nigeria" ) {
					$message = "<div class='form-response'><span class='error'>Withdrawal unavailable for user country</span></div>";

					Response::send([
						"status"=>0,
						"message" => $message
					], 400);
				}
	

				if ($withdrawal_status == "activities") {
					$available_withdrawal = "ACH earnings";
				} else if ($withdrawal_status == "referrals") {
					$available_withdrawal = "Sales earnings";
				} else if ($withdrawal_status == "hike") {
					$available_withdrawal = "hike earnings";
				} else {
					$available_withdrawal = "earnings balance";
				}


				// if ($req_data->withdraw_type != $withdrawal_status) {
				// 	$message = "<div class='form-response'><span class='error'>Withdrawal not available. You can only withdraw $available_withdrawal</span></div>";

				// 	Response::send([
				// 		"status"=>0,
				// 		"message" => $message
				// 	], 400);
				// }

				$referrals_balance = $user->referral_balance;
				$activities_balance = $user->points_balance;
	
				$unpaid_referrals = $referral_amount;
				$unpaid_activities = $points_amount;

				$BankAccount = new BankAccountModel();
				$SecondaryBankAccount = new SecondaryBankAccount();
				$verify_referrals = $unpaid_referrals/10;

				$minimum_ref_amount = floor(12 * $rate);

				if ($referrals_balance < 0) {
					Response::send([
						"status"=>10,
						"message" => "Invalid amount"
					], 400);
				}


				if ($withrawal_bank_account == "secondary") {
					$secondary_bank_account = $redis::get("secondary_bank_account_user_$user->user_id");
					if ($secondary_bank_account) {
						$bankAccount = $secondary_bank_account;
					} else {
						$bankAccount = $SecondaryBankAccount->where('user_id', $user->user_id)->first();
						$redis::set("secondary_bank_account_user_$user->user_id", $bankAccount, 240);
					}
				} else {
					$primary_bank_account = $redis::get("primary_bank_account_user_$user->user_id");
					if ($primary_bank_account) {
						$bankAccount = $primary_bank_account;
					} else {
						$bankAccount = $BankAccount->where('user_id', $user->user_id)->first();
						$redis::set("primary_bank_account_user_$user->user_id", $bankAccount, 240);
					}
				}

				if (!$bankAccount) {
					$message = "<span class='error'>$withrawal_bank_account bank details not found</span>";
					Response::send([
						"status"=>0,
						"message" => $message
					], 400);
				}
	
				if ($withdrawal_status == "referrals") {
					$minimum_ref_amount = floor(15 * $rate);
					if ($unpaid_referrals < $minimum_ref_amount) {
						$unpaid_activities = 0;
					} else if ($unpaid_referrals >= $minimum_ref_amount) {
						if ($unpaid_activities > $minimum_ref_amount) {
							$unpaid_activities = $minimum_ref_amount;
						} else {
							$unpaid_activities = 0;
						}
					}

					if ($user->country == "Ghana") {
						$minimum_ref_amount = floor(20 * $rate);

						// $message = "<div class='form-response'><span class='error'>Please try again later</span></div>";

						// Response::send([
						// 	"status"=>0,
						// 	"message" => $message
						// ], 400);
					}

					if ($user->country != "nigeria") {
						$minimum_ref_amount = floor(20 * $rate);
					}
	
					if ($unpaid_referrals > $referrals_balance) {
						$message = "<span class='error'>Amount exeeds $available_withdrawal balance!</span>";
						Response::send([
							"status"=>0,
							"message" => $message
						], 400);
					} else if ($unpaid_referrals < $minimum_ref_amount) {
						$message = '<span class="error">Minimum withdrawal is $15</span>';
						if ($user->country != "nigeria") {
							$message = '<span class="error">Minimum withdrawal is $20</span>';
						}
						Response::send([
							"status"=>0,
							"message" => $message
						], 400);
					} else {

						if (count(DB::query('SELECT id FROM wpzs_lf_all_withdrawals WHERE userid=:userid', array(':userid'=>$user->user_id))) == 0) {
							DB::query("INSERT INTO wpzs_lf_all_withdrawals VALUES (null, :affiliate_id, :userid, :username, :firstname, :lastname, :referrals_balance, :activities_balance, :unpaid_referrals, :unpaid_activities, :account_number, :bank_tag, :withdrawal_type)", array(':affiliate_id'=>$user->affiliate_id, ':userid'=>$user->user_id, ':username'=>$user->username, ':firstname'=>$user->first_name, ':lastname'=>$user->last_name, ':referrals_balance'=>$referrals_balance, ':activities_balance'=>$activities_balance, ':unpaid_referrals'=>$unpaid_referrals, ':unpaid_activities'=>0, ':account_number'=>$bankAccount->account_number, ':bank_tag'=>$bankAccount->bank_code, ':withdrawal_type'=>$withdrawal_status));
	
							$message = "<span class='success'>Request submitted successfully!</span>";

							Response::send([
								"status"=>1,
								"message" => $message
							], 200);
						} else {
							DB::query("UPDATE wpzs_lf_all_withdrawals SET referrals = :referrals, activities = :activities, account_number = :account_number, bank_tag = :bank_tag WHERE userid = :userid", array(':referrals'=>$unpaid_referrals, ':activities'=>0, ':account_number' => $bankAccount->account_number, ':bank_tag'=> $bankAccount->bank_code, ':userid'=>$user->user_id));
							
                			$redis::set("withdrawal-user-$user->user_id", $user, 240);
							$message = "<span class='success'>Request updated successfully!</span>";
							Response::send([
								"status"=>1,
								"message" => $message
							], 200);
						}
					}

					Response::send([
						"status"=>1,
						"message" => $message
					], 200);
				} else if ($user->package == "hike") {
					$minimum_ref_amount = floor(20 * $rate);
					if ($unpaid_referrals < $minimum_ref_amount) {
						$unpaid_activities = 0;
					} else if ($unpaid_referrals >= $minimum_ref_amount) {
						if ($unpaid_activities > $minimum_ref_amount) {
							$unpaid_activities = $minimum_ref_amount;
						} else {
							$unpaid_activities = 0;
						}
					}
	
					if ($unpaid_referrals > $referrals_balance) {
						$message = "<span class='error'>Amount exeeds $available_withdrawal balance!</span>";
						Response::send([
							"status"=>10,
							"message" => $message
						], 400);
					} elseif ($unpaid_referrals < $minimum_ref_amount) {
						$message = '<span class="error">Minimum withdrawal is $20</span>';
						Response::send([
							"status"=>0,
							"message" => $message
						], 400);
					} else {

						if (count(DB::query('SELECT id FROM wpzs_lf_all_withdrawals WHERE userid=:userid', array(':userid'=>$user->user_id))) == 0) {
							DB::query("INSERT INTO wpzs_lf_all_withdrawals VALUES (null, :affiliate_id, :userid, :username, :firstname, :lastname, :referrals_balance, :activities_balance, :unpaid_referrals, :unpaid_activities, :account_number, :bank_tag, :withdrawal_type)", array(':affiliate_id'=>$user->affiliate_id, ':userid'=>$user->user_id, ':username'=>$user->username, ':firstname'=>$user->first_name, ':lastname'=>$user->last_name, ':referrals_balance'=>$referrals_balance, ':activities_balance'=>$activities_balance, ':unpaid_referrals'=>$unpaid_referrals, ':unpaid_activities'=>0, ':account_number'=>$bankAccount->account_number, ':bank_tag'=>$bankAccount->bank_code, ':withdrawal_type'=>$withdrawal_status));
	
                			$redis::set("withdrawal-user-$user->user_id", $user, 600);
							$message = "<span class='success'>Request submitted successfully!</span>";

							Response::send([
								"status"=>1,
								"message" => $message
							], 200);
						} else {
							DB::query("UPDATE wpzs_lf_all_withdrawals SET referrals = :referrals, activities = :activities, account_number = :account_number, bank_tag = :bank_tag WHERE userid = :userid", array(':referrals'=>$unpaid_referrals, ':activities'=>0, ':account_number' => $bankAccount->account_number, ':bank_tag'=> $bankAccount->bank_code, ':userid'=>$user->user_id));
							
                			$redis::set("withdrawal-user-$user->user_id", $user, 600);
							$message = "<span class='success'>Request updated successfully!</span>";
							Response::send([
								"status"=>1,
								"message" => $message
							], 200);
						}
					}

					Response::send([
						"status"=>0,
						"message" => $message
					], 400);
				} else if ($withdrawal_status == "activities") {
					$minimum_ref_amount = floor(38 * $rate);
	
					if ($unpaid_activities > 35000) {
						$unpaid_activities = 35000;
					}
	
					if ($unpaid_activities > $activities_balance || $unpaid_activities < 0) {
						$message = "<span class='error'>Amount exeeds $available_withdrawal balance!</span>";
					} elseif ($unpaid_activities < 35000) {
						$message = '<span class="error">Not qualified for withdrawal. Minimum point withdrawal is $38</span>';
					} else {

						if (count(DB::query('SELECT id FROM all_activity_withdrawals WHERE userid=:userid', array(':userid'=>$user->user_id))) == 0) {
							DB::query("INSERT INTO all_activity_withdrawals VALUES (null, :affiliate_id, :userid, :username, :firstname, :lastname, :referrals_balance, :activities_balance, :unpaid_referrals, :unpaid_activities, :account_number, :bank_tag)", array(':affiliate_id'=>$user->affiliate_id, ':userid'=>$user->user_id, ':username'=>$user->username, ':firstname'=>$user->first_name, ':lastname'=>$user->last_name, ':referrals_balance'=>$referrals_balance, ':activities_balance'=>$activities_balance, ':unpaid_referrals'=>0, ':unpaid_activities'=>$unpaid_activities, ':account_number'=>$bankAccount->account_number, ':bank_tag'=>$bankAccount->bank_code));
							
                			$redis::set("withdrawal-user-$user->user_id", $user, 600);
							$message = "<span class='success'>Request submitted successfully!</span>";

							Response::send([
								"status"=>1,
								"message" => $message
							], 200);
						} else {
							DB::query("UPDATE all_activity_withdrawals SET referrals = :referrals, activities = :activities, account_number = :account_number, bank_tag = :bank_tag WHERE userid = :userid", array(':referrals'=>0, ':activities'=>$unpaid_activities, ':account_number' => $bankAccount->account_number, ':bank_tag'=> $bankAccount->bank_code, ':userid'=>$user->user_id));
							
                			$redis::set("withdrawal-user-$user->user_id", $user, 600);
							$message = "<span class='success'>Request updated successfully!</span>";

							Response::send([
								"status"=>1,
								"message" => $message
							], 200);
						}
					}
				} else {
					$message = "<span class='error'>Cant't withdraw at the moment</span>";
				}	
			} else {
				$message = "<span class='error'>Withdrawal closed</span>";
			}

			Response::send([
				"status"=>0,
				"message" => $message
			], 400);
		} catch (\Throwable $th) {
			error_log($th);
			error_log("lofty user with id: ".$user->user_id . " has been flagged");
			$message = "<div class='form-response'><span class='error'>Your account has been flagged please contact admin</span></div>";
			
			Response::send([
				"status"=>0,
				"message" => $message
			], 400);
		}
	}
}