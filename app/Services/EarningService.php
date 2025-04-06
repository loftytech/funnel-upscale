<?php
namespace App\Services;

use App\Framework\Utilities\HttpRequest;
use App\Models\EarningsLogModel;

class EarningService {
	public static function addEarnings(array $earning_List) {

		if (count($earning_List) > 0) {
			$headers = [
				"Content-Type"=> "application/json",
				"Authorization"=> "Bearer ".env("EARNINGS_ACCESS_TOKEN"),
			];
	
			$res_data = HttpRequest::withHeaders($headers)->post(env("EARNINGS_URL") . "/v1/earnings/add", data: $earning_List);
		}
	}

	public static function addWithdrawalEarnings(array $earning_List) {

		if (count($earning_List) > 0) {
			$headers = [
				"Content-Type"=> "application/json",
				"Authorization"=> "Bearer ".env("EARNINGS_ACCESS_TOKEN"),
			];
	
			$res_data = HttpRequest::withHeaders($headers)->post(env("EARNINGS_URL") . "/v1/withdrawals/logs/add", data: $earning_List);
		}
	}
}

?>