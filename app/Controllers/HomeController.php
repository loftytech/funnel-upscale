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

		$categories = [
			[
				"title" => "Facebook",
				"slug" => "facebook",
				"img" => "facebook-img.png",
			],
			[
				"title" => "PURE random country FACEBOOK ( 30 -1k friend ) N6200",
				"slug" => "facebook-pure-random-country ",
				"img" => "facebook",
			],
			[
				"title" => "USA 🇺🇸 FACEBOOK | 200+ friends | Marketplace|  Have amazing features N4500",
				"slug" => "facebook-usa-200k+",
				"img" => "facebook",
			],
			[
				"title" => "USA 🇺🇸 FACEBOOK",
				"slug" => "facebook-usa",
				"img" => "facebook",
			],
			[
				"title" => "5-50 friends | Old | Marketplace and other features N5500",
				"slug" => "facebook-5-50-friends-old",
				"img" => "facebook",
			],
			[
				"title" => "Poland 🇵🇱 FB | 0-50 friends | Have amazing features N6000",
				"slug" => "facebook-poland-0-50-friends",
				"img" => "facebook",
			],
			[
				"title" => "Germany 🇩🇪 FB | 0-50 friends | Have amazing features N6000",
				"slug" => "facebook-germany-0-50friends",
				"img" => "facebook",
			],
			[
				"title" => "UK 🇬🇧 FB | 0-50 friends | Have amazing features N6000",
				"slug" => "facebook-UK-0-50-friends",
				"img" => "facebook",
			],
			[
				"title" => "Australia 🇦🇺 FB | 0-50 friends | Have amazing features N6000",
				"slug" => "facebook-australia-0-50-friends",
				"img" => "facebook",
			],
			[
				"title" => "Canada  🇨🇦 FB | 0-50 friends | Have amazing features N6000",
				"slug" => "faebook-canada-0-50-friends",
				"img" => "facebook",
			],
			[
				"title" => "🇺🇸 USA MALE FACEB00K DATING (sharp friends)( YEAR 2009-2024 ) (LOCATION NEW YORK) N20500",
				"slug" => "facebook-dating-usa-male-y-2009-2024-l-new-york",
				"img" => "facebook",
			],
			[
				"title" => "🇺🇸 USA FEMALE FACEB00K DATING (sharp friends)( YEAR 2009-2024 ) (LOCATION NEW YORK) N20500",
				"slug" => "facebook-dating-usa-female-y-2009-2024-l-new-york",
				"img" => "facebook",
			],
			[
				"title" => "Instagram",
				"slug" => "instagram",
				"img" => "instagram-img.png",
			],
			[
				"title" => "Tiktok",
				"slug" => "tiktok",
				"img" => "tiktok-img.png",
			],
			[
				"title" => "Twitter",
				"slug" => "twitter",
				"img" => "twitter-img.png",
			],
			[
				"title" => "Snapchat",
				"slug" => "snapchat",
				"img" => "snapchat-img.png",
			],
			[
				"title" => "Reddit",
				"slug" => "reddit",
				"img" => "reddit-img.png",
			],
			[
				"title" => "Linkedin",
				"slug" => "linkedin",
				"img" => "linkedin-img.png",
			],
			[
				"title" => "Gmail",
				"slug" => "gmail",
				"img" => "gmail-img.png",
			],
			[
				"title" => "Quora",
				"slug" => "quora",
				"img" => "quora-img.png",
			],
		];

		$productList = [];

		foreach ($categories as $key => $category) {
			$items = $Account->where('type', $category["slug"])->get();
			$category["items"] = $items;
			array_push($productList, $category);
		}

		self::createView("screens/home/Home", [
			"is_home" => "true",
			"products"=> $productList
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