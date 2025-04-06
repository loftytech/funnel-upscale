<?php
namespace App\Controllers;

use App\Controllers\Controller;
use App\Framework\Utilities\HttpRequest;
use App\Framework\Utilities\Request;
use App\Framework\Utilities\Response;
use App\Models\EarningsLogModel;
use App\Models\WithdrawalLog;

class EarningsController extends Controller {
	public static function getEarnings(Request $request) {
		$user_id = $request->extras->user_id;
		$earningsModel = new EarningsLogModel();

		$earnings = (array) $earningsModel->where('user_id', $user_id)->limit(20)->order()->get();

		Response::send([
			"status"=>0,
			"message"=> "Earnings fetched successfully",
			"data"=>$earnings
		]);
	}
	
	public static function addEarnings(Request $request) {
		$earningsLog = new EarningsLogModel();
		$earnings = $request->body->items;
		$earning_list = [];

		foreach ($earnings as $earning) {
			array_push($earning_list, [
				'id'=>null,
				'user_id'=>$earning["user_id"],
				'description'=>$earning["description"],
				'type'=>$earning["type"]
			]);
		}

		$earningsLog->insertMany($earning_list);

		Response::send([
			"status"=>1,
			"message"=> "Earnings added successfully"
		]);
	}



	public static function getWithdrawalEarnings(Request $request) {
		$user_id = $request->extras->user_id;
		$earningsModel = new WithdrawalLog();

		$earnings = (array) $earningsModel->where('user_id', $user_id)->limit(20)->order()->get();

		Response::send([
			"status"=>1,
			"message"=> "Withdrawal logs fetched successfully",
			"data"=>$earnings
		]);
	}

	public static function addWithdrawalEarnings(Request $request) {
		$earningsLog = new WithdrawalLog();
		$earnings = $request->body;
		$earning_list = [];

		foreach ($earnings as $earning) {
			array_push($earning_list, [
				'id'=>null,
				'user_id'=>$earning["user_id"],
				'description'=>$earning["description"],
				'type'=>$earning["type"]
			]);
		}

		$earningsLog->insertMany($earning_list);

		Response::send([
			"status"=>1,
			"message"=> "Withdrawal logs added successfully"
		]);
	}


	public static function activitiesEarningsView(Request $request) {
		$user_id = $request->extras->user_id;
		$user = new UserController($user_id);
		self::useTemplate("screens/dashboard/activities/Activities", "dashboard/dashboard", ["user"=>$user, "path" => $request->path]);
	}

	public static function withdrawalLogsView(Request $request) {
		$user_id = $request->extras->user_id;
		$user = new UserController($user_id);
		self::useTemplate("screens/dashboard/activities/WithdrawalLogs", "dashboard/dashboard", ["user"=>$user, "path" => $request->path]);
	}
}