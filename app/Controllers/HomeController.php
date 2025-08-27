<?php
namespace App\Controllers;

use App\Controllers\Controller;

use App\Framework\Utilities\Request;
use App\Models\Account;

class HomeController extends Controller {
	public static function homeView(Request $request) {
		$Account = new Account();

		$facebook = $Account->where('type', 'facebook')->get();
		$instagram = $Account->where('type', 'instagram')->get();
		$tiktok = $Account->where('type', 'tiktok')->get();
		$twitter = $Account->where('type', 'twitter')->get();
		$snapchat = $Account->where('type', 'snapchat')->get();
		$linkedin = $Account->where('type', 'linkedin')->get();
		$gmail = $Account->where('type', 'gmail')->get();
		$quora = $Account->where('type', 'quora')->get();

		self::createView("screens/home/Home", [
			"is_home" => "true",
			"facebook" => $facebook,
			"instagram" => $instagram,
			"twitter" => $twitter,
			"tiktok" => $tiktok,
			"snapchat" => $snapchat,
			"snapchat" => $snapchat,
			"linkedin" => $linkedin,
			"gmail" => $gmail,
			"quora" => $quora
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