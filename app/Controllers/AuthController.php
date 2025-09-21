<?php
namespace App\Controllers;

use App\Controllers\Controller;
use App\Framework\Database\Database as DB;
use App\Framework\Utilities\JwtUtility;
use App\Models\UserModel;
use App\Framework\Utilities\Request;
use App\Framework\Utilities\Response;

class AuthController extends Controller {
    public static function register(Request $request) {

		// $message = "<span class='error'>Temporarily disabled</span>";	
		// Response::send([
		// 	"message"=> $message,
		// 	'referrer_username'=>"none"
		// ]);

		$req_data = $request->body;

		session_start();
		$cstrong = True;
		$token = bin2hex(openssl_random_pseudo_bytes(64, $cstrong));
		if (!isset($_SESSION['token'])) {
			$_SESSION['token'] = $token;
		}

		$firstname = isset($req_data->first_name) ? trim($req_data->first_name) : "";
		$lastname = isset($req_data->last_name) ? trim($req_data->last_name) : "";
		$password = isset($req_data->user_password) ? $req_data->user_password : "";
		$confirm_password = isset($req_data->confirm_password) ? $req_data->confirm_password : "";
		$username = isset($req_data->username) ? strtolower(trim($req_data->username)) : "";
		$phone = isset($req_data->user_phone) ? trim($req_data->user_phone) : "";
		$email = isset($req_data->user_email) ? strtolower(trim($req_data->user_email)) : "";
		$user_package = isset($req_data->user_package) ? strtolower(trim($req_data->user_package)) : "";
		$accepted_terms = isset($req_data->terms) ? true : false;
		$country = trim($req_data?->country ?? "");

		$message = "";

		if (isset($_POST['nocsrf']) != isset($_SESSION['token'])) {
			$message = "<span class='error'>Invalid token</span>";	

			Response::send([
				"message"=> $message,
				"status" => 0
			], 400);
		}

		$user = new UserModel();

		if (!$accepted_terms) {
			$message = "Please read and accept our terms of service and privacy policy";
			
			// self::useTemplate('screens/auth/signup/Signup', "default", ["message"=> $message ]);
			// exit;
			Response::send([
				"message"=> $message,
				"status" => 0
			], 400);

		}

		if (strlen($firstname) < 3 || strlen($firstname) > 16) {
			$message = "Invalid firstname character length";
			Response::send([
				"message"=> $message,
				"status" => 0
			], 400);
		}


		if (!preg_match('/^[a-zA-Z0-9_]+$/', $firstname)) {
			$message = "Invalid first name. Special characters are not allowed!";
			Response::send([
				"message"=> $message,
				"status" => 0
			], 400);
		}

		if (strlen($lastname) < 3 || strlen($lastname) > 16) {
			$message = "Invalid lastname character length";
			Response::send([
				"message"=> $message,
				"status" => 0
			], 400);
		}


		if (!preg_match('/^[a-zA-Z0-9_]+$/', $lastname)) {
			$message = "Invalid last name. Special characters are not allowed!";
			Response::send([
				"message"=> $message,
				"status" => 0
			], 400);
		}

		if (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
			$message = "Invalid username. Special characters are not allowed!";
			Response::send([
				"message"=> $message,
				"status" => 0
			], 400);
		}

		if (strlen($password) < 3 || strlen($password) > 60 ) {
			$message = "Invalid password!";
			Response::send([
				"message"=> $message,
				"status" => 0
			], 400);
		}

		if ($confirm_password != $password) {
			$message = "Passwords don't match";
			Response::send([
				"message"=> $message,
				"status" => 0
			], 400);
		}
		
		if (strlen($username) < 3 || strlen($username) > 16 ) {
			$message = "Invalid username!'";
			Response::send([
				"message"=> $message,
				"status" => 0
			], 400);
		}
		if  (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
			$message = "Invalid email!";
			Response::send([
				"message"=> $message,
				"status" => 0
			], 400);
		}


		if ($user->where('username', $username)->first()) {
			$message = "Username already exists. Kindly use a different username to sign up";
			Response::send([
				"message"=> $message,
				"status" => 0
			], 400);
		}

		if (!$user->where('email', $email)->first()) {

			$user_payload = [
				'id'=>null,
				'username'=>$username,
				'password'=>password_hash($password, PASSWORD_BCRYPT),
				'first_name'=>$firstname,
				'last_name'=>$lastname,
				'email'=>$email,
				'phone'=>$phone,
				'type'=>$user_package,
				'pin'=>'1234',
				'verified_email'=>'no',
				'verified_phone'=>'no',
				'country'=>$country,
				'tracked_country'=>'',
				'is_locked' => '0',
				'balance' => 0
			];


			$user->create($user_payload);


			$message = "<span class='success'>Account created successfully!";
			
			session_destroy();

			Response::send([
				"message"=> $message,
				"status" => 1
			], 200);
		} else {
			$message = "Email already registered!";
			Response::send([
				"message"=> $message,
				"status" => 0
			], 400);
		}
    }

	public static function signupView(Request $request) {
		$user = new UserModel();

		$referral_username = isset($request->query->id) ? urldecode($request->query->id) : "james";
		$referral_user = $user->where('username', $referral_username)->first('id');

		$referrer_user_data = null;
		if ($referral_user?->id) {
			$referrer_user_data = new UserController($referral_user?->id);
		}
		
		$referrer_id = $referrer_user_data?->affiliate_id ?? 1;

		self::useTemplate("screens/auth/signup/Signup", layout: "main", inputData: ['referrer_username'=>$referrer_id == 1 ? "none" : $referrer_user_data?->username ?? "none"]);
	}

	public static function loginView(Request $request) {
		self::useTemplate("screens/auth/signin/Signin", layout: "main", inputData: ["path" => $request->path]);
	}

    public static function login(Request $request) {
		$req_data = $request->body;

		$redirect_url = $request->query?->redirect ?? "";

		$username = isset($req_data->username) ? strtolower(trim($req_data->username)) : "";
		$password = $req_data->password ?? "";
		$nocsrf = $req_data->nocsrf ?? "";

		session_start();
		$cstrong = True;
		$token = bin2hex(openssl_random_pseudo_bytes(64, $cstrong));
		if (!isset($_SESSION['token'])) {
			$_SESSION['token'] = $token;
		}

		if ($nocsrf != $_SESSION['token']) {
			$message = "<span class='error'>Invalid token</span>";	

			Response::send([
				"message"=> $message,
				"status" => 0
			], 400);
		}
	

		$user = new UserModel();

		if (!$user->where('username', $username)->first() && !$user->where('email', $username)->first()) {
			$message = "<span class='error'>Invalid email or username!</span>";
			Response::send([
				"message"=> $message,
				"status" => 0
			], 400);
		}

		if (!password_verify($password, $user->where('username', $username)->or('email', $username)->first()?->password)) {
			$message = "<span class='error'>Incorrect password!</span>";
			Response::send([
				"message"=> $message,
				"status" => 0
			], 400);
		}

		$message = "<div class='msg-wrapper'><span class='msg-success'>Logged in successfully!</span></div>";

		$user_info = $user->where('username', $username)->or('email', $username)->first();

		$user_data = array('username'=>$username, 'user_id'=>$user_info->id, 'exp'=>(time() + 1800));
		$auth_token = JwtUtility::get_token($user_data);

		setcookie("SNID", $auth_token, time() + 1800, '/', "", "", TRUE);
		
		session_destroy();

		Response::send([
			"message"=> "Signup success",
			"status" => 1
		], 200);
    }


    public static function logout(Request $request) {
		$req_data = $request->body;

		// if ($_POST['nocsrf'] != $_SESSION['token']) {
		// 	die("Invalid token");
		// }

 		if (isset($_COOKIE['SNID'])) {
		    unset($_COOKIE['SNID']);
		    setcookie('SNID', '', time() - 3600, '/');
		}

		Response::redirect("/signin");
    }



	public static function forgotPassword(Request $request) {
		$req_data = $request->body;

		session_start();
		$cstrong = True;
		$token = bin2hex(openssl_random_pseudo_bytes(64, $cstrong));
		if (!isset($_SESSION['token'])) {
			$_SESSION['token'] = $token;
		}

		$homeURL = env("APP_URL");

		$email = isset($req_data->email) ? trim($req_data->email) : "";
		$message = "";

		if (isset($_POST['nocsrf']) != $_SESSION['token']) {
			$message = "<span class='error'>Invalid token</span>";	
			Response::view('screens/auth/forgot_password/ForgotPassword', ["message"=> $message ]);
		}

		if (empty($email)) {
			$message = "<span class='error'>please enter a valid email address</span>";
			Response::view('screens/auth/forgot_password/ForgotPassword', ["message"=> $message ]);
		}

		$UserModel = new UserModel();

		$checkUser = $UserModel->where('email', $email)->first();
		if (!$checkUser) {
			$message = "<span class='error'>Email address not found!</span>";
			Response::view('screens/auth/forgot_password/ForgotPassword', ["message"=> $message ]);
		}

		$user_id = $checkUser->id;

		$cstrong = True;
		$token = bin2hex(openssl_random_pseudo_bytes(64, $cstrong));

		DB::fetch('INSERT INTO forgot_password_tokens VALUES (null, :token, :user_id)', array(':token'=>sha1($token), ':user_id'=>$user_id));

		$reset_password_message = <<<EOD
			You recently requested to reset your password. <a href="$homeURL/password/reset?user=$user_id&token=$token">click here</a> to reset your password
		EOD;

		EmailController::sendEmail(
			$email,
			'Anchor It Password Reset',
			$reset_password_message
		);

		session_destroy();
		
		$message = "<span class='success'>Password reset link has been sent to your email</span>";
		Response::view('screens/auth/forgot_password/ForgotPassword', ["message"=> $message]);
    }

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

	public static function forgotPasswordView(Request $request) {
		// session_start();
		$cstrong = True;
		$token = bin2hex(openssl_random_pseudo_bytes(64, $cstrong));
		
		if (!isset($_SESSION['token'])) {
			$_SESSION['token'] = $token;
		}

		self::useTemplate('screens/auth/forgot_password/ForgotPassword', "default");
	}

	public static function resetPasswordView(Request $request) {
		$user_id = $request->query->user ?? "";
		$password_token = $request->query->token ?? "";

		// session_start();
		$cstrong = True;
		$token = bin2hex(openssl_random_pseudo_bytes(64, $cstrong));
		
		if (!isset($_SESSION['token'])) {
			$_SESSION['token'] = $token;
		}

		if (!$user_id || !$password_token) {
			$message = "<span class='error'>Invalid Link</span>";
			self::useTemplate('screens/auth/reset_password/ResetPassword', "default", ["message"=> $message, "user"=>"", "token"=>""]);
		}

		self::useTemplate('screens/auth/reset_password/ResetPassword', "default", ["user"=>$user_id, "token"=>$password_token]);
	}
}