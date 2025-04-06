<?php
namespace App\Controllers;

use App\Controllers\Controller;
use App\Framework\Database\Database;
use App\Framework\Utilities\Request;
use App\Framework\Utilities\Response;
use App\Framework\View\View;
use App\Models\AffiliateModel;
use App\Models\EbookModel;
use App\Models\UserModel;
use App\Services\EarningService;

class SettingsController extends Controller {
	public static function getView(Request $request) {
		$user = new UserController($request->extras->user_id);
		$ebook = new EbookModel();

		$user_ebook_list = $ebook->where('author', $request->extras->user_id)->order()->get();
		$ebook_list = $ebook->where('author', '<>', $request->extras->user_id)->and('status', 'active')->limit(10)->order()->get();

		View::rawView("settings/Settings", ["message"=> "", "user"=>$user, "user_ebooks"=>$user_ebook_list, 'ebooks'=>$ebook_list]);
	}

	public static function updatePassword (Request $request) {
		$user_id = $request->extras->user_id;
		$app_data = $request->body;
	
		if (isset($app_data->current_password)) {
			$current_password = $app_data->current_password;
		} else {
			$current_password = "";
		}

		if (isset($app_data->new_password)) {
			$new_password = $app_data->new_password;
		} else {
			$new_password = "";
		}

		$user = new UserModel();

		if ($user_id < 3) {
			$message = "<span class='error'>Can't reset the password of this user</span>";
			Response::send([
				"status"=>0,
				"message" => $message
			], 400);
		}

		if (strlen($new_password) < 5 && strlen($new_password) > 60 ) {
			$message = "<span class='error'>Invalid password length</span>";
			Response::send([
				"status"=>0,
				"message" => $message
			], 400);
		}

		if (!password_verify($current_password, $user->where('id', $user_id)->first()?->password)) {
			$message = "<span class='error'>Current Password not correct!</span>";
			Response::send([
				"status"=>0,
				"message" => $message
			], 400);
		}

		if (password_verify($new_password, $user->where('id', $user_id)->first()?->password)) {
			$message = "<span class='error'>Can't use the same password as new password</span>";
			Response::send([
				"status"=>0,
				"message" => $message
			], 400);
		}

		$user->where('id', $user_id)->update([
			'password'=>password_hash($new_password, PASSWORD_BCRYPT),
		]);


		if (isset($_COOKIE['SNID'])) {
		    unset($_COOKIE['SNID']);
		    setcookie('SNID', '', time() - 3600, '/');
		}

		Database::query('DELETE FROM login_token WHERE user_id=:userid', array(':userid'=>$user_id));

		$message = "<span class='success'>Password Reset Success</span>";

		Response::send([
			"status"=>1,
			"message" => $message
		]);
	}

	public static function setPin(Request $request) {
		$user_id = $request->extras->user_id;
		$req_data = $request->body;

		$new_pin = trim($req_data->new_pin ?? "");
	
		if (strlen($new_pin) != 4 || !preg_match("/[0-9]/", $new_pin)) {
			$message = "<span class='error'>Pin must be 4 digits</span>";
			Response::send([
				"status"=>0,
				"message" => $message
			], 400);
		}

		$User = new UserModel();

		$user = $User->where('id', $user_id)->first();

		if ($user?->pin != "1234") {
			$message = "<span class='error'>Pin has already been set</span>";
			Response::send([
				"status"=>0,
				"message" => $message
			], 400);
		}

		$User->where('id', $user_id)->update([
			'pin'=>password_hash($new_pin, PASSWORD_BCRYPT),
		]);


		$message = "<span class='success'>PIN set successfully</span>";

		Response::send([
			"status"=>1,
			"message" => $message
		]);
	}

}