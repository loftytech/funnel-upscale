<?php
namespace App\Services;

use App\Controllers\UserController;
use App\Framework\Database\Database as DB;
use App\Models\AffiliateModel;

class Activity {
	public static function post_views($userid, $postid) {
		$user_profile = new UserController($userid);
		$user_points = DB::fetch("SELECT id FROM activity_logs WHERE user_id=:user_id AND point_type='post_views'", array(':user_id'=>$userid));

		if (count($user_points) <= 0) {
			DB::fetch('INSERT INTO activity_logs VALUES (null, :user_id, :points, :post_id, :point_type, now())', array(':user_id'=>$userid, ':points'=>450, ':post_id'=>$postid, ':point_type'=>"post_views"));
			DB::fetch('UPDATE affiliates SET points_balance=points_balance+450 WHERE user_id=:user_id', array(':user_id'=>$userid));
		}
	}

	public static function sponsored_points($user_id, $postid, $package_points) {

		$redis = new RedisService();
		$AffiliateModel = new AffiliateModel();

        $redis_sponsored_point = $redis::get("user-sponsored-points-$user_id");
        if ($redis_sponsored_point) {
			exit;
        }

		$user_points = DB::fetch("SELECT id FROM activity_logs WHERE user_id=:user_id AND point_type='sponsored_share'", array(':user_id'=>$user_id));

		if (count($user_points) == 0) {
			DB::fetch('INSERT INTO activity_logs VALUES (null, :user_id, :points, :post_id, :point_type, now())', array(':user_id'=>$user_id, ':points'=>$package_points, ':post_id'=>$postid, ':point_type'=>"sponsored_share"));
			$AffiliateModel->where('user_id', $user_id)->increment("points_balance", $package_points)->update();
			
            $redis::set("user-sponsored-points-$user_id", [], 14400);

			EarningService::addEarnings([
				[
					'id'=>null,
					'user_id'=> $user_id,
					'description'=>'You were awarded bonus of $' . round($package_points / 1000, 2) . ' for playing game',
					'type'=>'credit'
				]
			]);
		}
	}

	public static function login_bonus($userid) {
		$user_profile = new UserController($userid);
		$user_points = DB::fetch("SELECT id FROM activity_logs WHERE user_id=:user_id AND point_type='login_bonus'", array(':user_id'=>$userid));

		$user_package = DB::fetch('SELECT user_url FROM wpzs_users WHERE ID =:user_id', array(':user_id'=>$userid))[0]['user_url'];

		$package_points = 450;

		if (count($user_points) == 0) {
			DB::fetch('INSERT INTO activity_logs VALUES (null, :user_id, :points, :post_id, :point_type, now())', array(':user_id'=>$userid, ':points'=>$package_points, ':post_id'=>0, ':point_type'=>"login_bonus"));
			// DB::fetch('UPDATE wpzs_usermeta SET meta_value=meta_value+100 WHERE meta_key="mycred_default" AND user_id=:user_id', array(':user_id'=>$userid));
			DB::fetch('UPDATE affiliates SET points_balance=points_balance+:points_balance WHERE user_id=:user_id', array(':user_id'=>$userid, ':points_balance'=>$package_points));

			EarningService::addEarnings([
				[
					'id'=>null,
					'user_id'=>$userid,
					'description'=>'Received $' .round($package_points / 1000, 2). ' from login bonus',
					'type'=>'credit'
				],
			]);
		} else {
			// echo "already earned logining in!";
		}
	}
}

?>