<?php
namespace App\Controllers;

use App\Controllers\Controller;
use App\Framework\Database\Database;
use App\Framework\Utilities\HttpRequest;
use App\Framework\Utilities\Request;
use App\Framework\Utilities\Response;
use App\Framework\Utilities\Upload;
use App\Models\CouponModel;
use App\Models\EbookModel;
use App\Models\EbookSaleModel;
use App\Models\Product;
use App\Models\UserModel;
use App\Services\EarningService;

class EbookController extends Controller {
	public static function ebookView(Request $request) {
		$user = new UserController($request->extras->user_id);
		$ebook = new EbookModel();

		$user_ebook_list = $ebook->where('author', $request->extras->user_id)->order()->get();
		$ebook_list = $ebook->where('author', '<>', $request->extras->user_id)->and('status', 'active')->limit(10)->order()->get("id", "title", "date_created", "status", "preview");

		$courses  = (object) [
			(object)[
				"title" => "UI/UX design",
				"body" => "UX design involves managing the user journey as they interact with a product or service, while UI design focuses on the actual construction of that product or service's interface.",
				"image"=> "/assets/img/courses/uiux.png"
			],
			(object)[
				"title" => "app development",
				"body" => "Mobile app development is a process for building mobile applications that run on mobile devices. These applications can either be pre-installed or downloaded",
				"image"=> "/assets/img/courses/app-design.png"
			]
		];


		self::useTemplate("screens/ebook/Ebook", "dashboard/dashboard", ["message"=> "", "user"=>$user, "courses"=>$courses, "user_ebooks"=>$user_ebook_list, 'ebooks'=>$ebook_list]);
	}

	public static function memberEbookView(Request $request) {
		$user = new UserController($request->extras->user_id);
		$ebook = new EbookModel();
		$ebook_sales = new EbookSaleModel();
		$user_ebooks = $ebook_sales->where('user_id', $request->extras->user_id)->order()->get();
		$ebook_list = $ebook->where('author', '<>', $request->extras->user_id)->and('status', 'active')->limit(10)->order()->get();
		$user_ebook_list = [];

		foreach ($user_ebooks as $user_ebook) {
			$ebook_data = $ebook->findById($user_ebook->ebook_id);

			array_push($user_ebook_list, (object) [
				'id'=> $ebook_data?->id,
				'title'=> $ebook_data?->title,
				'preview'=> $ebook_data?->preview,
				'status'=> $user_ebook->status,
				'date_created'=> $user_ebook->date_created
			]);
		}

		self::useTemplate("screens/dashboard/MemberDashboard", "dashboard/dashboard", ["message"=> "", "user"=>$user, "user_ebooks"=> $user_ebook_list, 'ebooks'=>$ebook_list]);
	}

	public static function memberEbookDownload(Request $request) {
		$ebook_id = $request->params->ebookId;
		$user = new UserController($request->extras->user_id);
		$ebookModel = new EbookModel();
		$ebook_sales = new EbookSaleModel();
		$user_ebook = $ebook_sales->where('user_id', $request->extras->user_id)
						->and('ebook_id', $ebook_id)
						->and('status', "paid")
						->first();
		
		
		if ($user_ebook) {
			$ebook = $ebookModel->findById($user_ebook->ebook_id);

			if ($ebook) {
				$filepath = __DIR__ . "/../../storage/" . $ebook->file_name;

				$ebook_name_arr = explode('.', $ebook->file_name);
				$ebook_ext = end($ebook_name_arr);
				$ebook_name = strtolower($ebook->title.'.'.$ebook_ext);

				// Process download
				if(file_exists($filepath)) {
					header('Content-Description: File Transfer');
					header('Content-Type: application/octet-stream');
					header('Content-Disposition: attachment; filename="'.$ebook_name.'"');
					header('Expires: 0');
					header('Cache-Control: must-revalidate');
					header('Pragma: public');
					header('Content-Length: ' . filesize($filepath));
					flush(); // Flush system output buffer
					readfile($filepath);
					exit;
				} else {
					Response::redirect("/member/dashboard");
				}
			} else {
				Response::redirect("/member/dashboard");
			}
			Response::redirect("/member/dashboard");
		}

		Response::redirect("/member/dashboard");

	}

	public static function checkoutView(Request $request) {
		$req_data = $request->query;
		// $user = new UserController($request->extras->user_id);
		$ebookModel = new Product();

		$ebook = $ebookModel->where('id', $request->params->ebookId)->limit(1)->order()->first();

		if (isset($req_data->ref)) {
			$cookie_name = "ebook_ref";
			$cookie_value = $req_data->ref;
			setcookie($cookie_name, $cookie_value, time() + (86400 * 30), "/");
		}

		self::createView("screens/store/Checkout", ["message"=> "", 'ebook'=>$ebook]);
	}

	public static function checkout(Request $request) {
		$req_data = $request->body;

		$couponName = isset($req_data->coupon) ? trim($req_data->coupon) : "";
		// $user = new UserController($request->extras->user_id);
		$ebookModel = new EbookModel();
		$coupon = new CouponModel();
		$user = new UserController($request->extras->user_id);

		$ebook = $ebookModel->where('id', $request->params->ebookId)->and('status', 'active')->limit(1)->order()->first();


		if (!$ebook) {
			$message = "<span class='error'>Invalid ebook</span>";
			self::createView('screens/store/Checkout', [
				"message"=> $message,
				'ebook'=>[]
			]);
		}

		if (empty($couponName)) {
			$message = "<span class='error'>Input a coupon!</span>";
			self::createView('screens/store/Checkout', [
				"message"=> $message,
				'ebook'=>$ebook
			]);
		}

		$check_coupon = $coupon->where('name', $couponName)->and('type', 'ebook')->first();

		if (!$check_coupon) {
			$message = "<span class='error'>Invalid coupon!</span>";
			self::createView('screens/store/Checkout', [
				"message"=> $message,
				'ebook'=>$ebook
			]);
		}
		if ($check_coupon->status != "active") {
			$message = "<span class='error'>Coupon code used!</span>";
			self::createView('screens/store/Checkout', [
				"message"=> $message,
				'ebook'=>$ebook
			]);
		}

		if ($check_coupon->value != $ebook->price) {
			$message = '<span class="error">Coupon value is $'.round($check_coupon->value / 5, 2).' </span>';
			self::createView('screens/store/Checkout', [
				"message"=> $message,
				'ebook'=>$ebook
			]);
		}

		$coupon_user = "username: -". $user->username . "- " . $user->phone . " Ebook";
		$coupon->where('name', $couponName)->update([
			'status' => 'used',
			'used_by'=>$coupon_user
		]);

		$ebook_sales_model = new EbookSaleModel();

		$ebook_sales_model->create([
			'id'=>null,
			'author'=>$ebook->author,
			'ebook_id'=>$ebook->id,
			'user_id'=>$request->extras->user_id,
			'coupon'=>$couponName,
			'amount'=>$check_coupon->value,
			'status'=>'paid',
		]);

		$author_sale_amount = floor(intval($check_coupon->value) * 0.2);
		$referrer_sale_amount = floor(intval($check_coupon->value) * 0.7);

		$earnings_arr = [
			[
				'id'=>null,
				'user_id'=>$ebook->author,
				'description'=>'Received Ebook sale of $' . round($author_sale_amount / 1000, 2),
				'type'=>'credit'
			]
		];


		if (isset($_COOKIE['ebook_ref'])) {
			$userModel = new UserModel();
			$referral_user = $userModel->where('username', urldecode($_COOKIE['ebook_ref']))->first('id');

			$referrer_user = new UserController($referral_user->id);
			$referrer_id = $referrer_user->affiliate_id;


			// if ($referrer_user->user_id != $ebook->author) {
				Database::query('UPDATE affiliates SET ebook_sales=ebook_sales+:amount, total_earnings=total_earnings+:amount WHERE id = :affiliate_id', [':amount'=>$referrer_sale_amount, ':affiliate_id'=>$referrer_id]);

				array_push($earnings_arr, [
					'id'=>null,
					'user_id'=>$referrer_user->user_id,
					'description'=>'Received Ebook referrer sale of $' . round($referrer_sale_amount / 1000, 2),
					'type'=>'credit'
				]);
			// }
		}

		Database::query('UPDATE affiliates SET ebook_sales=ebook_sales+:amount, total_earnings=total_earnings+:amount WHERE user_id = :user_id', [':amount'=>$author_sale_amount, ':user_id'=>$ebook->author]);
		Database::query('UPDATE ebooks SET sales = sales +1 WHERE id=:ebook_id', ['ebook_id'=>$ebook->id]);

		EarningService::addEarnings($earnings_arr);

		$message = "<span class='success'>Ebook purchase success</span>";
		self::createView("screens/store/Checkout", ["message"=> $message, 'ebook'=>$ebook]);
	}


	public static function initCheckout(Request $request) {
		$req_data = $request->body;

		$ebookModel = new EbookModel();
		$user = new UserController($request->extras->user_id);

		$ebook = $ebookModel->where('id', $request->params->ebookId)->and('status', 'active')->limit(1)->order()->first();

		if (!$ebook) {
			$message = "<span class='error'>Invalid ebook</span>";
			self::createView('screens/store/Checkout', [
				"message"=> $message,
				'ebook'=>[]
			]);
		}

		$ebook_sales_model = new EbookSaleModel();

        $reference = "psskils-". time();

		$ebook_sales_model->create([
			'id'=>null,
			'author'=>$ebook->author,
			'ebook_id'=>$ebook->id,
			'user_id'=>$request->extras->user_id,
			'coupon'=> "",
			'amount'=>$ebook->price,
			'reference'=>$reference,
			'meta'=> "",
			'status'=>'pending',
		]);


		if (isset($_COOKIE['ebook_ref'])) {
			$userModel = new UserModel();
			$referral_user = $userModel->where('username', urldecode($_COOKIE['ebook_ref']))->first('id');

			$referrer_user = new UserController($referral_user->id);
			$referrer_id = $referrer_user->affiliate_id;
		}

		$message = "<span class='success'>Ebook purchase initialized successfully</span>";
		self::createView("screens/store/Checkout", [
			"message"=> $message,
			'ebook'=>$ebook,
			"start_transaction"=> "yes",
			"amount"=>$ebook->price,
			"reference"=>$reference,
			"userId"=>$user->user_id,
			"email"=>$user->email,
			"name"=>$user->first_name . " " . $user->last_name,
		]);
	}

	public static function completeCheckout(Request $request) {
		$req_data = $request->body;

		$couponName = isset($req_data->coupon) ? trim($req_data->coupon) : "";
		$tx_ref = isset($request->query->tx_ref) ? trim($request->query->tx_ref) : "";
		$transaction_id = isset($request->query->transaction_id) ? trim($request->query->transaction_id) : "";
		$tx_status = isset($request->query->status) ? trim($request->query->status) : "";
		$couponName = isset($req_data->coupon) ? trim($req_data->coupon) : "";
		// $user = new UserController($request->extras->user_id);
		$ebookModel = new EbookModel();
		$ebook_sales_model = new EbookSaleModel();
		$coupon = new CouponModel();
		$user = new UserController($request->extras->user_id);

		$ebook = $ebookModel->where('id', $request->params->ebookId)->and('status', 'active')->limit(1)->order()->first();

		if (!in_array($tx_status, ["successful", "completed"])) {
			$message = "<span class='error'>Transaction status: $tx_status</span>";
			Response::rawView('store/Checkout', [
				'ebook'=>$ebook,
				"message" => $message
			], 400);
		}

		$checkEbookStatus = $ebook_sales_model->where('ebook_id', $ebook->id)->and('status', "paid")->and('reference', $tx_ref)->first();
		if ($checkEbookStatus) {
			$message = "<span class='success'>Transaction has already been paid</span>";
			Response::rawView('store/Checkout', [
				'ebook'=>$ebook,
				"message" => $message
			], 400);
		}

		$headers = [
			"Content-Type"=> "application/json",
			"Authorization"=> "Bearer ".env("FLUTTER_WAVE_SECRET_KEY"),
		];

		$res_data = HttpRequest::withHeaders($headers)->get("https://api.flutterwave.com/v3/transactions/$transaction_id/verify");

		if ($res_data->data->status != "success") {
			$message = "<span class='error'>An error occurred: ".$res_data->data->message."</span>";
			self::createView('screens/store/Checkout', [
				'ebook'=>$ebook,
				"message" => $message
			], 400);
		}

		if ($res_data->data->data->status != "successful") {
			$message = "<span class='error'>Transaction was not successful: ".$res_data->data->message."</span>";
			self::createView('screens/store/Checkout', [
				"message" => $message,
				'ebook'=>$ebook,
			], 400);
		}


		if (!$ebook) {
			$message = "<span class='error'>Invalid ebook</span>";
			self::createView('screens/store/Checkout', [
				"message"=> $message,
				'ebook'=>[]
			]);
		}

		if ($res_data->data->data->amount != $ebook->price) {
			$message = '<span class="error">Amount paid is $'.round($res_data->data->data->amount / 5, 2).' but ebook price is $'.round($ebook->price / 1000, 2).'</span>';
			self::createView('screens/store/Checkout', [
				"message"=> $message,
				'ebook'=>$ebook
			]);
		}

		$author_sale_amount = floor(intval($ebook->price) * 0.2);
		$referrer_sale_amount = floor(intval($ebook->price) * 0.7);

		$earnings_arr = [
			[
				'id'=>null,
				'user_id'=>$ebook->author,
				'description'=>'Received Ebook sale of $' . round($author_sale_amount / 1000, 2),
				'type'=>'credit'
			]
		];

		if (isset($_COOKIE['ebook_ref'])) {
			$userModel = new UserModel();
			$referral_user = $userModel->where('username', urldecode($_COOKIE['ebook_ref']))->first('id');

			$referrer_user = new UserController($referral_user->id);
			$referrer_id = $referrer_user->affiliate_id;

			Database::query('UPDATE affiliates SET ebook_sales=ebook_sales+:amount, total_earnings=total_earnings+:amount WHERE id = :affiliate_id', [':amount'=>$referrer_sale_amount, ':affiliate_id'=>$referrer_id]);

			array_push($earnings_arr, [
				'id'=>null,
				'user_id'=>$referrer_user->user_id,
				'description'=>'Received Ebook referrer sale of $' . round($referrer_sale_amount / 1000, 2),
				'type'=>'credit'
			]);
		}

		Database::query('UPDATE affiliates SET ebook_sales=ebook_sales+:amount, total_earnings=total_earnings+:amount WHERE user_id = :user_id', [':amount'=>$author_sale_amount, ':user_id'=>$ebook->author]);
		Database::query('UPDATE ebooks SET sales = sales +1 WHERE id=:ebook_id', ['ebook_id'=>$ebook->id]);

		$ebook_sales_model->where('ebook_id', $ebook->id)->update([
			'status'=>"paid",
			'reference'=> $tx_ref
		]);

		EarningService::addEarnings($earnings_arr);

		$message = "<span class='success'>Ebook purchase success</span>";
		self::createView("screens/store/Checkout", ["message"=> $message, 'ebook'=>$ebook]);
	}

	public static function ebookStoreView(Request $request) {
		$ebook = new EbookModel();

		$ebook_list = $ebook->where('status', 'active')->limit(40)->order()->get();

		self::createView("screens/store/Ebooks", ['ebooks'=>$ebook_list]);
	}

    public static function addEbook(Request $request) {
		$user = new UserController($request->extras->user_id);
		$ebook = new EbookModel();

		$req_data = $request->body;

		$ebook_list = $ebook->where('author', '<>', $request->extras->user_id)->order()->limit(10)->get();
		$user_ebook_list = $ebook->where('author', $request->extras->user_id)->order()->get();

		$title = $req_data->title ?? "";
		$description = $req_data->description ?? "";
		$price = $req_data->price ?? "";

		$courses  = (object) [
			(object)[
				"title" => "UI/UX design",
				"body" => "UX design involves managing the user journey as they interact with a product or service, while UI design focuses on the actual construction of that product or service's interface.",
				"image"=> "/assets/img/courses/uiux.png"
			],
			(object)[
				"title" => "app development",
				"body" => "Mobile app development is a process for building mobile applications that run on mobile devices. These applications can either be pre-installed or downloaded",
				"image"=> "/assets/img/courses/app-design.png"
			]
		];

		if (count((array) $user_ebook_list) > 2) {
			$message = "<span class='error'>You can only publish 3 ebooks</span>";
			self::useTemplate("screens/ebook/Ebook", "dashboard/dashboard", ["message"=> $message, "user"=>$user, "user_ebooks"=>$user_ebook_list, 'ebooks'=>$ebook_list, 'courses'=>$courses]);
		}

		if ($user->referral_balance < 5000) {
			$message = "<span class='error'>You need a minimum of $10 earnings to publish an Ebook</span>";
			self::useTemplate("screens/ebook/Ebook", "dashboard/dashboard", ["message"=> $message, "user"=>$user, "user_ebooks"=>$user_ebook_list, 'ebooks'=>$ebook_list, 'courses'=>$courses]);
		}

		if (!isset($_FILES['preview']) || empty($_FILES['preview']['size'])) {
			$message = "<span class='error'>Image cover not found</span>";
			self::useTemplate("screens/ebook/Ebook", "dashboard/dashboard", ["message"=> $message, "user"=>$user, "user_ebooks"=>$user_ebook_list, 'ebooks'=>$ebook_list, 'courses'=>$courses]);
		}

		if (!isset($_FILES['file']) || empty($_FILES['file']['size'])) {
			$message = "<span class='error'>Ebook file not found</span>";
			self::useTemplate("screens/ebook/Ebook", "dashboard/dashboard", ["message"=> $message, "user"=>$user, "user_ebooks"=>$user_ebook_list, 'ebooks'=>$ebook_list, 'courses'=>$courses]);
		}

		if (empty($title) || empty($description)) {
			$message = "<span class='error'>Fields can't be empty</span>";
			self::useTemplate("screens/ebook/Ebook", "dashboard/dashboard", ["message"=> $message, "user"=>$user, "user_ebooks"=>$user_ebook_list, 'ebooks'=>$ebook_list, 'courses'=>$courses]);
		}


		$ebook->create([
			"id" => null,
			"author"=>$request->extras->user_id,
			"title"=>$title,
			"description"=>$description,
			"preview"=>"none",
			"file_name"=>"none",
			"price"=>$price,
			"impressions"=>0,
			"sales"=>0,
			'status'=>'pending'
		]);

		$newEbook = $ebook->where('author', $request->extras->user_id)->order()->first();


		// $message = Upload::uploadEbookCover($newEbook->id, $_FILES['preview']);

		if ($message != "success") {
			self::useTemplate("screens/ebook/Ebook", "dashboard/dashboard", ["message"=> $message, "user"=>$user, "user_ebooks"=>$user_ebook_list, 'ebooks'=>$ebook_list, 'courses'=>$courses]);
		}

		$message = Upload::uploadEbook($newEbook->id, $_FILES['file']);

		if ($message != "success") {
			self::useTemplate("screens/ebook/Ebook", "dashboard/dashboard", ["message"=> $message, "user"=>$user, "user_ebooks"=>$user_ebook_list, 'ebooks'=>$ebook_list, 'courses'=>$courses]);
		}

		$message = "<span class='success'>Ebook created successfully</span>";

		$user_ebook_list = $ebook->where('author', $request->extras->user_id)->order()->get();

		self::useTemplate("screens/ebook/Ebook", "dashboard/dashboard", ["message"=> $message, "user"=>$user, "user_ebooks"=>$user_ebook_list, 'ebooks'=>$ebook_list, 'courses'=>$courses]);

    }
}