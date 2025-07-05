<?php
namespace App\Controllers;

use App\Controllers\Controller;
use App\Framework\Utilities\Request;
use App\Framework\Utilities\Response;
use App\Models\Account;
use App\Models\Order;
use App\Models\PurchasedAccount;

class OrderController extends Controller {

	public function initOrder(Request $request) {
		$user_id = $request->extras->user_id;
		$req_data = $request->body;

		$account_id = (int) $req_data->account_id;
		$quantity = (int) $req_data->quantity;

		$Order = new Order();
		$Account = new Account();

		$account = $Account->where('id', $account_id)->first();


		if (!$account) {
			Response::send([
				"status"=>0,
				"message" => "Product not found"
			], 400);
		}

		if ($quantity > $account->stock) {
			Response::send([
				"status"=>0,
				"message" => "Quantity more than available stock: $account->stock"
			], 400);
		}

		if ($quantity < 1) {
			Response::send([
				"status"=>0,
				"message" => "Can't create an empty order"
			], 400);
		}

		$total_cost = $quantity * $account->price;

		$Order->create([
			"id"=>null,
			"user_id"=> $user_id,
			"account_id"=> $account_id,
			"type"=> $account->type,
			"quantity"=> $quantity,
			"total"=> $total_cost,
			"price"=> $account->price,
			"status"=>"pending"
		]);

		$message = "<span class='success'>Order created successfully</span>";
		Response::send([
			"status"=>1,
			"message" => $message
		], 200);
    }

	public static function exportAccount(Request $request) {
		$user_id = $request->extras->user_id;
		$order_id = (int) $request->query?->order_id;
		$user = new UserController($request->extras->user_id);

		$Order = new Order();
		$PurchasedAccount = new PurchasedAccount();

		$order = $Order->where('id', $order_id)->and("user_id", $user_id)->and('status', 'paid')->first();

		if (!$order) {
			Response::redirect("/dashboard");
		}

		$purchased_accounts = $PurchasedAccount->where('order_id', $order->id)->first();

		$acount_list_arr = json_decode($purchased_accounts->body);
		$acount_list = implode("\n", $acount_list_arr);

		$account_text_list = "";
		$prev_url = "https://fb.com/";
		$separator = "|";

		if ($purchased_accounts->type == "twitter") {
			$prev_url = "https://x.com/";
			$separator = ":";
		}

		foreach ($acount_list_arr as $value) {
			$data_arr = explode($separator, $value);
			if (count($data_arr) > 0) {
				$account_link = $prev_url . $data_arr[0];

				$new_item = $account_link . " " . $value;
				$account_text_list = $account_text_list . $new_item . "\n";
			}
		}



		header('Content-Type: text/plain; charset=utf-8');
		header('Content-Disposition: attachment; filename=' .$order->type . '.txt');
		header("Cache-Control: no-cache");
		header("Pragma: no-cache");

		$output = fopen("php://output", "w");
		if ($output) {
			fwrite($output, $account_text_list);
			fclose($output);
		}

		exit;
	}
}