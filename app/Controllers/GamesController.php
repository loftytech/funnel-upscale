<?php
namespace App\Controllers;

use App\Controllers\Controller;
use App\Framework\Database\Database;
use App\Framework\Utilities\Request;
use App\Framework\Utilities\Response;
use App\Models\AffiliateModel;
use App\Models\CouponModel;
use App\Models\EbookModel;
use App\Models\GameModel;
use App\Models\ShareHolderModel;
use App\Models\SquidGame;
use App\Services\Activity;
use App\Services\EarningService;
use App\Services\RedisService;
use stdClass;

class GamesController extends Controller {
	public static function dashboardView(Request $request) {
		$user_id = $request->extras->user_id;
		$user = new UserController($request->extras->user_id);
		$share_holder = new ShareHolderModel();
		$ebook = new EbookModel();
		
		$Game = new GameModel();

		$games = $Game->where("user_id", $user_id)->order()->limit(20)->get();

		$ebook_stats = new stdClass();

		$ebooks_published = $ebook->where('author', $user_id)->get();
		$ebook_stats->ebooks_published = count((array) $ebooks_published);

		self::useTemplate("screens/dashboard/games/Games", "dashboard/dashboard", ["user"=>$user, "games"=>$games, "path" => $request->path]);
	}

	public static function tapGameView(Request $request) {
		$user_id = $request->extras->user_id;
		$user = new UserController($request->extras->user_id);

		$earnings = [];
		$Game = new GameModel();

		$games = $Game->where("user_id", $user_id)->order()->limit(20)->get();

		self::useTemplate("screens/dashboard/games/tap_game/TapGame", "default", ["user"=>$user, "games"=>$games, "earnings"=>$earnings, "path" => $request->path]);
	}

	public static function shareView(Request $request) {
		$user_id = $request->extras->user_id;

		Response::view("/screens/dashboard/games/game_share/GameShare");
	}

	public static function verifyGame(Request $request) {
		$user_id = $request->extras->user_id;
		$user = new UserController($request->extras->user_id);
		$redis = new RedisService();


		$points = 1200;

		if ($user->package == "anchor-pro") {
			$points = 1500;
		}

		$sponsored_post = $redis::get("new_sponsored_post_type");
        if (!$sponsored_post) {
			$sponsored_post = Database::fetch('SELECT id, content FROM posts WHERE post_type="sponsored" ORDER BY id DESC LIMIT 1',)[0];
			$redis::set("new_sponsored_post_type", $sponsored_post, 1200);
		}

		$content  = json_decode( $sponsored_post->content);

		$redis_sponsored_point = $redis::get("user-sponsored-points-$user_id");
        if ($redis_sponsored_point) {
			Response::redirect($content->facebook);
        }

		// Activity::sponsored_points($user_id, $sponsored_post->id, $points);

		Response::redirect($content->facebook);
	}

	public static function squidGameView(Request $request) {
		$user_id = $request->extras->user_id;
		$user = new UserController($request->extras->user_id);
		$share_holder = new ShareHolderModel();
		$ebook = new EbookModel();

		$earnings = [];
		
		$SquidGame = new SquidGame();

		$games = $SquidGame->get();

		$ebook_stats = new stdClass();

		$ebooks_published = $ebook->where('author', $user_id)->get();
		$ebook_stats->ebooks_published = count((array) $ebooks_published);

		$user->commit();

		self::useTemplate("screens/dashboard/games/squid_game/SquidGame", "dashboard/dashboard", ["user"=>$user, "games"=>$games, "earnings"=>$earnings, "path" => $request->path]);
	}


	public function play(Request $request) {
		$user_id = $request->extras->user_id;
		$req_data = $request->body;

		$stake = floatval($req_data->stake ?? 0);
		$type = $req_data->type ?? "";
		$prediction = $req_data->prediction ?? "";

		$coupon = new CouponModel();
		$affiliate = new AffiliateModel();
		$Game = new GameModel();

		$user = new UserController($request->extras->user_id);

		$stake = $stake * 1000;

		if ($user->package != "affiliate") {
			$message = "<span class='error'>Ineligible</span>";
			Response::send([
				"status"=>0,
				"message" => $message
			], 400);
		}

		if ($user->wallet_balance < $stake) {
			$message = "<span class='error'>Insufficient wallet balance</span>";
			Response::send([
				"status"=>0,
				"message" => $message
			], 400);
		}

		$affiliate->where('id', $user->affiliate_id)->decrement('wallet_balance', $stake)->update();

		$Game->create([
			"id"=>null,
			"user_id"=> $user_id,
			"type"=> $type,
			"stake"=> $stake,
			"description"=>"",
			"prediction"=> $prediction,
			"result"=>"none",
			"bonus"=>0,
			"tag"=> date("y-m-d"),
			"status"=>"played"
		]);

		$message = "<span class='success'>Game played successfully</span>";
		Response::send([
			"status"=>1,
			"message" => $message
		], 200);
    }

}