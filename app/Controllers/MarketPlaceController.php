<?php
namespace App\Controllers;

use App\Controllers\Controller;
use App\Framework\Utilities\Request;
use App\Framework\Utilities\Response;
use App\Framework\Utilities\Upload;
use App\Models\Product;
use App\Models\UserModel;
use App\Services\ValidationService;

class MarketPlaceController extends Controller {

	public static function storeView(Request $request) {
		$Product = new Product();

		$product_list = [];
		$products = $Product->where('status', 'active')->limit(40)->order()->get();

		foreach ($products as $product) {
			$seller = new UserController($product->user_id);
			$product->seller = $seller;
			array_push($product_list, $product);
		}

		self::createView("screens/store/MarketPlace", ['ebooks'=>$product_list]);
	}

	public static function marketPlaceView(Request $request) {
		$user = new UserController($request->extras->user_id);
		$Product = new Product();

		$products = $Product->where('status', 'active')->get();
		self::useTemplate("screens/dashboard/market_place/MarketPlace", "dashboard/dashboard", ["user"=>$user, "products" => $products]);
	}

	public static function productView(Request $request) {
		$user = new UserController($request->extras->user_id);
		$product_id = $request->params?->id ?? 0;
		$Product = new Product();
		$User = new UserModel();

		if (!$product_id) {
			Response::redirect("/dashboard/market-place");
		}

		$product = $Product->where('id', $product_id)->first();

		if (!$product) {
			Response::redirect("/dashboard/market-place");
		}

		$seller = $User->findById($product->user_id);

		self::useTemplate("screens/dashboard/market_place/product/Product", "dashboard/dashboard", ["user"=>$user, "product" => $product, "seller" => $seller]);
	}


    public static function addProduct(Request $request) {
		$user = new UserController($request->extras->user_id);
		$Product = new Product();

		$req_data = $request->body;

		$Validator = new ValidationService((array) $req_data);

		$Validator->rule("name", "required|min:3|max:200");
		$Validator->rule("price", "required");
		$Validator->rule("description", "required|min:3|max:200");
		$Validator->rule("category", "required|min:3|max:200");

		if (!$Validator->validate()) {
            Response::send([
                'message'=> $Validator->message,
                'status'=>0,
				'data' => $_POST
            ], 400);
        }

		$name = $req_data->name;
		$description = $req_data->description;
		$price = $req_data->price;
		$category = $req_data->category;

		if ($user->referral_balance < 200000) {
			$message = "You need a minimum of \$200 earnings to upload a product";

			Response::send([
				"status"=>0,
				"message" => $message
			], 400);
		}

		if (!isset($_FILES['preview']) || empty($_FILES['preview']['size'])) {
			$message = "Image cover not found";

			Response::send([
				"status"=>0,
				"message" => $message
			], 400);
		}

		$Product->create([
			"id" => null,
			"user_id"=>$request->extras->user_id,
			"title"=>$name,
			"description"=>$description,
			"preview"=>"none",
			"price"=>$price,
			"category"=>$category,
			'status'=>'pending'
		]);

		$newProduct = $Product->where('user_id', $request->extras->user_id)->order()->first();

		$message = Upload::uploadProductCover($newProduct->id, $_FILES['preview']);

		if ($message != "success") {

			Response::send([
				"status"=>0,
				"message" => $message
			], 400);
		}

		$message = "Product created successfully";
		Response::send([
			"status"=>1,
			"message" => $message
		], 200);

    }
}