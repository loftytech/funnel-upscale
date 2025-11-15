<?php
namespace App\Controllers;

use App\Controllers\Controller;

use App\Framework\Utilities\Request;
use App\Models\Account;

class HomeController extends Controller {
	public static function homeView(Request $request) {

		self::createView("screens/home/Home", [
			"is_home" => "true",
		]);
	}

	public static function accountView(Request $request) {
		$Account = new Account();
		$account_id = (int) $request->params->id;

		$account = $Account->where('id', $account_id)->first();

		$acount_list_arr = json_decode($account->body);

		$account_links = [];
		$prev_url = "https://fb.com/";
		$separator = "|";

		if ($account->type == "twitter") {
			$prev_url = "https://x.com/";
			$separator = ":";
		}

		foreach ($acount_list_arr as $value) {
			$data_arr = explode($separator, $value);
			if (count($data_arr) > 0) {
				array_push($account_links, $prev_url . $data_arr[0]);
			}
		}

		self::createView("screens/accounts/Accounts", [
			"home" => "true",
			"type" => $account->type,
			"account_id" => $account->id,
			"category" => $account->category,
			"price" => $account->price,
			"stock" => $account->stock,
			"acount_list" => $account_links
		]);
	}
}