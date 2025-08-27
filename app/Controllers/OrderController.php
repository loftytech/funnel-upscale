<?php
namespace App\Controllers;

use App\Controllers\Controller;
use App\Framework\Utilities\Request;
use App\Framework\Utilities\Response;
use App\Models\Account;
use App\Models\Order;
use App\Models\PurchasedAccount;
use App\Models\UserModel;

class OrderController extends Controller {

	public static function ordersView(Request $request) {
		$User = new UserModel();
		$user = $User->where('id', $request->extras->user_id)->first();
		$Order = new Order();

		$orders = $Order->where('user_id', $user->id)->get();

		self::useTemplate("screens/dashboard/orders/Orders", "dashboard/dashboard", [
			"user"=>$user,
			"path" => $request->path,
			"orders"=>$orders,
		]);
	}

	public function initOrder(Request $request) {
		$user_id = $request->extras->user_id;
		$req_data = $request->body;

		$account_id = (int) $req_data->account_id;
		$quantity = (int) $req_data->quantity;

		$Order = new Order();
		$Account = new Account();
		$User = new UserModel();
		$PurchasedAccount = new PurchasedAccount();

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

		$user = $User->where('id', $user_id)->first();
		if ($total_cost > $user->balance) {
			Response::send([
				"status"=>0,
				"message" => "Insufficient wallet balance"
			], 400);
		}



		function removeItemsByCount(array $list, int $count): array {
			// Ensure we don't exceed the array length
			$count = min($count, count($list));
		
			// Get the items to remove
			$removed = array_slice($list, 0, $count);
		
			// Get the remaining items
			$modified = array_slice($list, $count);
		
			return [
				'modified' => $modified,
				'removed' => $removed
			];
		}
		

		
		$acount_list_arr = json_decode($account->body);
		$acct_arr = removeItemsByCount($acount_list_arr, $quantity);
		
		
		$stock = count($acct_arr["modified"]);
		$Account->where('id', $account_id)->update([
			"body" => json_encode($acct_arr["modified"]),
			"stock"=> $stock,
			"status" => $stock > 0 ? "in_stock" : "out_of_stock"
		]);


		$Order->create([
			"id"=>null,
			"user_id"=> $user_id,
			"account_id"=> $account_id,
			"type"=> $account->type,
			"quantity"=> $quantity,
			"total"=> $total_cost,
			"price"=> $account->price,
			"status"=>"paid"
		]);

		$order = $Order->where('user_id', $user_id)->order()->first();

		$PurchasedAccount->create([
			"id" => null,
			"order_id" => $order->id,
			"user_id" => $user_id,
			"type" => $account->type,
			"price" => $account->price,
			"category" => $account->category,
			"category_id" => $account->category_id,
			"body" => json_encode($acct_arr["removed"])
		]);


		$User->where('id', $user_id)->decrement('balance', $total_cost)->update();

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