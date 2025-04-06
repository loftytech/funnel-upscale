<?php
namespace App\Controllers;

use App\Controllers\Controller;
use App\Framework\Database\Database as DB;
use App\Models\UserModel;
use App\Framework\Utilities\Request;
use App\Framework\Utilities\Response;
use App\Models\CouponModel;
use App\Models\CouponVendor;
use App\Models\CouponVendorBatch;

class CouponController extends Controller {
    
	public static function resetPassword(Request $request) {
		$req_data = $request->body;
		$user_id = $request->query->user;
		$password_token = $request->query->token;

		session_start();
		$cstrong = True;
		$token = bin2hex(openssl_random_pseudo_bytes(64, $cstrong));
		if (!isset($_SESSION['token'])) {
			$_SESSION['token'] = $token;
		}

		$homeURL = env("APP_URL");

		$new_password = isset($req_data->new_password) ? trim($req_data->new_password) : "";
		$message = "";

		if (isset($_POST['nocsrf']) != $_SESSION['token']) {
			$message = "<span class='error'>Invalid token</span>";	
			Response::view('screens/auth/reset_password/ResetPassword', ["message"=> $message]);
		}

		
		if (strlen($new_password) < 3 && strlen($new_password) > 60 ) {
			$message = "<span class='error'>Invalid password length</span>";
			Response::view('screens/auth/reset_password/ResetPassword', ["message"=> $message, "user"=>$user_id, "token"=>$password_token]);
		}


		$checkToken = DB::fetch('SELECT user_id FROM forgot_password_tokens WHERE token=:token', array(':token'=>sha1($password_token)));

		if (!$checkToken) {
			$message = "<span class='error'>Invalid password token</span>";	
			Response::view('screens/auth/reset_password/ResetPassword', ["message"=> $message, "user"=>$user_id, "token"=>$password_token]);
		}

		$pass_user_id = $checkToken[0]->user_id;

		if ($user_id != $pass_user_id) {
			$message = "<span class='error'>User token mismatch</span>";
			Response::view('screens/auth/reset_password/ResetPassword', ["message"=> $message, "user"=>$user_id, "token"=>$password_token]);
		}

		$UserModel = new UserModel();

		if (!$UserModel->where('id', $pass_user_id)->first()) {
			$message = "<span class='error'>Invalid User</span>";
			Response::view('screens/auth/reset_password/ResetPassword', ["message"=> $message, "user"=>$user_id, "token"=>$password_token]);
		}

		$UserModel->where('id', $user_id)->update(['password' => password_hash($new_password, PASSWORD_BCRYPT)]);

		DB::fetch("DELETE FROM forgot_password_tokens WHERE user_id=:user_id", array(':user_id'=>$pass_user_id));

		session_destroy();

		$message = "<span class='success'>Password reset successful</span>";
		Response::view('screens/auth/reset_password/ResetPassword', ["message"=> $message, "user"=>$user_id, "token"=>$password_token]);
    }

	public static function couponView(Request $request) {
		$user_id = $request->query->user ?? "";
		$password_token = $request->query->token ?? "";

		session_start();
		$cstrong = True;
		$token = bin2hex(openssl_random_pseudo_bytes(64, $cstrong));
		
		if (!isset($_SESSION['token'])) {
			$_SESSION['token'] = $token;
		}

		// self::useTemplate('screens/coupon/Coupon', "default", ["user"=>$user_id, "token"=>$password_token]);
		Controller::createView("screens/coupon/Coupon", ["user"=>$user_id, "token"=>$password_token]);
	}

	public static function couponVendorsView(Request $request) {
		$CouponVendor = new CouponVendor();
		$vendors = $CouponVendor->where("is_foreign", "no")->and("status", "active")->order("RAND()")->get();
		Controller::createView("screens/coupon_vendors/CouponVendors", ["vendors"=>$vendors]);
	}

	public static function couponForeignVendorsView(Request $request) {
		$CouponVendor = new CouponVendor();
		$vendors = $CouponVendor->where("is_foreign", "yes")->and("status", "active")->order("RAND()")->get();
		Controller::createView("screens/coupon_vendors/CouponVendors", ["vendors"=>$vendors]);
	}


	public static function vendorDashboardView(Request $request) {
		$user_id = $request->extras->user_id;
		$user = new UserController($request->extras->user_id);

		$req_query = $request->query;


		$page = 1;
		$current_page = 1;


		$CouponVendor = new CouponVendor();
		$Coupon = new CouponModel();

		$vendor = $CouponVendor->where("user_id", $user_id)->first();

		if (!$vendor) {
			Response::redirect("/dashboard");
		}

		$num_of_items = DB::query("SELECT count(id) FROM coupon_batch WHERE vendor_name = :vendor_name", [':vendor_name' => $user->username])[0]["count(id)"];
		$num_of_items_per_page = 10;
		$number_of_pages = ceil($num_of_items/$num_of_items_per_page);

		if (isset($req_query?->page_number)) {
			$page = $req_query->page_number;
			$current_page = $req_query->page_number;
		}

		$starting_limit_number = ($page-1)*$num_of_items_per_page;
		$page_limit = $starting_limit_number . " , " . $num_of_items_per_page;

		$CouponVendorBatch = new CouponVendorBatch();
		
		$couponVendorBatchList = $CouponVendorBatch->where('vendor_name', $user->username)
		->limit($num_of_items_per_page)
		->skip($starting_limit_number)
		->order()
		->get();


		$total_pro_codes = $Coupon->where('type', "anchor-pro")->and('vendor', $user->username)->count();
		$total_lite_codes = $Coupon->where('type', "anchor-lite")->and('vendor', $user->username)->count();
		$active_pro_codes = $Coupon->where('type', "anchor-pro")->and('status', 'active')->and('vendor', $user->username)->count();
		$active_lite_codes = $Coupon->where('type', "anchor-lite")->and('status', 'active')->and('vendor', $user->username)->count();
		$used_pro_codes = $Coupon->where('type', "anchor-pro")->and('status', 'used')->and('vendor', $user->username)->count();
		$used_lite_codes = $Coupon->where('type', "anchor-lite")->and('status', 'used')->and('vendor', $user->username)->count();


		$fx_total_pro_codes = $Coupon->where('type', "fx-anchor-pro")->and('vendor', $user->username)->count();
		$fx_total_lite_codes = $Coupon->where('type', "fx-anchor-lite")->and('vendor', $user->username)->count();
		$fx_active_pro_codes = $Coupon->where('type', "fx-anchor-pro")->and('status', 'active')->and('vendor', $user->username)->count();
		$fx_active_lite_codes = $Coupon->where('type', "fx-anchor-lite")->and('status', 'active')->and('vendor', $user->username)->count();
		$fx_used_pro_codes = $Coupon->where('type', "fx-anchor-pro")->and('status', 'used')->and('vendor', $user->username)->count();
		$fx_used_lite_codes = $Coupon->where('type', "fx-anchor-lite")->and('status', 'used')->and('vendor', $user->username)->count();


		$coupon_stats = [
			"total_pro_codes"=> $total_pro_codes,
			"total_lite_codes"=> $total_lite_codes,
			"fx_total_pro_codes"=> $fx_total_pro_codes,
			"fx_total_lite_codes"=> $fx_total_lite_codes,
			"active_pro_codes"=> $active_pro_codes,
			"active_lite_codes"=> $active_lite_codes,
			"used_pro_codes"=> $used_pro_codes,
			"used_lite_codes"=> $used_lite_codes,
			"fx_active_pro_codes"=> $fx_active_pro_codes,
			"fx_active_lite_codes"=> $fx_active_lite_codes,
			"fx_used_pro_codes"=> $fx_used_pro_codes,
			"fx_used_lite_codes"=> $fx_used_lite_codes,
		];

		self::useTemplate("screens/dashboard/vendor_dashboard/VendorDashboard", "dashboard/dashboard", ["user"=>$user,
			"vendor"=>$vendor,
			"coupon_batch_list"=> $couponVendorBatchList,
			"coupon_stats" => $coupon_stats,
			"num_of_items"=> $num_of_items,
			"num_of_items_per_page"=> $num_of_items_per_page,
			"number_of_pages"=> $number_of_pages,
			"current_page"=> $current_page,
			"page_limit"=> $page_limit,
			"page" => $page,
			"path" => $request->path,
		]);
	}

	public static function exportVendorCoupon(Request $request) {
		$user_id = $request->extras->user_id;
		$type = $request->query?->type ?? "all";
		$user = new UserController($request->extras->user_id);

		$CouponVendor = new CouponVendor();
		$Coupon = new CouponModel();

		$vendor = $CouponVendor->where("user_id", $user_id)->first();

		if (!$vendor) {
			Response::redirect("/dashboard");
		}

		$Coupon = new CouponModel();

		$coupons = [];

		if ($type == "total_pro_codes") {
			$coupons = $Coupon->where('type', "anchor-pro")->and('vendor', $user->username)->get();
		} else if ($type == "total_lite_codes") {
			$coupons = $Coupon->where('type', "anchor-lite")->and('vendor', $user->username)->get();
		} else if ($type == "active_pro_codes") {
			$coupons = $Coupon->where('type', "anchor-pro")->and('status', 'active')->and('vendor', $user->username)->get();
		} else if ($type == "active_lite_codes") {
			$coupons = $Coupon->where('type', "anchor-lite")->and('status', 'active')->and('vendor', $user->username)->get();
		} else if ($type == "used_pro_codes") {
			$coupons = $Coupon->where('type', "anchor-pro")->and('status', 'used')->and('vendor', $user->username)->get();
		} else if ($type == "used_lite_codes") {
			$coupons = $Coupon->where('type', "anchor-lite")->and('status', 'used')->and('vendor', $user->username)->get();
		} else if ($type == "fx_total_pro_codes") {
			$coupons = $Coupon->where('type', "fx-anchor-pro")->and('vendor', $user->username)->get();
		} else if ($type == "fx_total_lite_codes") {
			$coupons = $Coupon->where('type', "fx-anchor-lite")->and('vendor', $user->username)->get();
		} else if ($type == "fx_active_pro_codes") {
			$coupons = $Coupon->where('type', "fx-anchor-pro")->and('status', 'active')->and('vendor', $user->username)->get();
		} else if ($type == "fx_active_lite_codes") {
			$coupons = $Coupon->where('type', "fx-anchor-lite")->and('status', 'active')->and('vendor', $user->username)->get();
		} else if ($type == "fx_used_pro_codes") {
			$coupons = $Coupon->where('type', "fx-anchor-pro")->and('status', 'used')->and('vendor', $user->username)->get();
		} else if ($type == "fx_used_lite_codes") {
			$coupons = $Coupon->where('type', "fx-anchor-lite")->and('status', 'used')->and('vendor', $user->username)->get();
		} else {
			$coupons = $Coupon->where('vendor', $user->username)->get();
		}

		header('Content-Type: text/csv; charset=utf-8');
		header('Content-Disposition: attachment; filename=Anchor-coupons.csv');
		$output = fopen("php://output", "w");
		fputcsv($output, array('Name ' . '('.$type.')'));
		foreach ($coupons as $coupon_info) {
			$coupon_data = [$coupon_info->name];
			fputcsv($output, $coupon_data);
		}
		fclose($output);

		exit;
	}


	public static function exportCouponBatch(Request $request) {
		$user_id = $request->extras->user_id;
		$type = $request->query?->type ?? "all";
		$user = new UserController($request->extras->user_id);

		$batch_code = $request->query?->batch_code ?? "";

		$CouponVendor = new CouponVendor();
		$Coupon = new CouponModel();
		$CouponVendorBatch = new CouponVendorBatch();

		$vendor = $CouponVendor->where("user_id", $user_id)->first();

		if (!$vendor) {
			Response::redirect("/dashboard");
		}

		$couponVendorBatch = $CouponVendorBatch->where("batch_code", $batch_code)->and('vendor_name', $vendor->username)->first();

		if (!$couponVendorBatch) {
			Response::redirect("/dashboard");
		}

		$Coupon = new CouponModel();
		$coupons = $Coupon->where('batch_code', $batch_code)->and('vendor', $user->username)->get();

		$total_coupon = count($coupons);

		header('Content-Type: text/csv; charset=utf-8');
		header('Content-Disposition: attachment; filename=Anchor-coupons-batch-'.$batch_code.'.csv');
		$output = fopen("php://output", "w");
		fputcsv($output, array('Name ' . '('.$couponVendorBatch->type.') batch: '.$batch_code.' total: '.$total_coupon.''));
		foreach ($coupons as $coupon_info) {
			$coupon_data = [$coupon_info->name];
			fputcsv($output, $coupon_data);
		}
		fclose($output);

		exit;
	}
}