<?php
namespace App\Controllers;

use App\Controllers\Controller;
use App\Framework\Utilities\Request;
use App\Framework\Utilities\Response;
use App\Models\Payment;
use App\Models\UserModel;

class PaymentController extends Controller {
	
	public static function paymentsView(Request $request) {
		$User = new UserModel();
		$user = $User->where('id', $request->extras->user_id)->first();
		$Payment = new Payment();

		$payments = $Payment->where('user_id', $user->id)->get();

		self::useTemplate("screens/dashboard/payments/Payments", "dashboard/dashboard", [
			"user"=>$user,
			"path" => $request->path,
			"payments"=>$payments,
		]);
	}

	public function initPayment(Request $request) {
		$user_id = $request->extras->user_id;
		$req_data = $request->body;

		$amount = (int) $req_data->amount;

		$Payment = new Payment();

		$Payment->create([
			"id"=>null,
			"user_id"=> $user_id,
			"order_id"=> 0,
			"type"=> "topup",
			"amount"=> $amount,
			"status"=>"pending"
		]);

		Response::send([
			"status"=>1,
			"message" => "Payment initialized successfully"
		], 200);
    }
}