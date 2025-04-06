<?php
	include "../../app/Framework/Database/Database.php";
	include '../../app/Controllers/LogIn.php';
	
	use App\Framework\Database\Database as DB;
	use App\Controllers\LogIn;

	if (Login::isLoggedIn()) {
		header("Location: index.php");
	}

	if (isset($_GET['signup']) == "success") {
		$message = "<div class='msg-wrapper'><span class='msg-success'>signed up successfully!</span></div>";
	} elseif (isset($_GET['action'])) {
		$message = "<div class='msg-wrapper'><span class='msg-error'>You must login first!</span></div>";
	} else {
		$message = "";
	}


	if (isset($_POST['login'])) {
		$username = $_POST['username'];
		$password = $_POST['password'];



		if (DB::query('SELECT username FROM users WHERE username=:username', array(':username'=>$username)) || DB::query('SELECT email FROM users WHERE email=:email', array(':email'=>$username))) {

				if (password_verify($password, DB::query('SELECT password FROM users WHERE username=:username OR email=:username', array(':username'=>$username))[0]['password'])) {

					$message = "<div class='msg-wrapper'><span class='msg-success'>Logged in successfully!</span></div>";

					$cstrong = True;
					$token = bin2hex(openssl_random_pseudo_bytes(64, $cstrong));

					$user_id = DB::query('SELECT ID FROM users WHERE username=:username OR email=:username', array(':username'=>$username))[0]['ID'];

					DB::query('INSERT INTO login_token VALUES (null, :token, :user_id)', array(':token'=>sha1($token), ':user_id'=>$user_id));

					setcookie("SNID", $token, time() + 60 * 60 * 24 * 7, '/', NULL, NULL, TRUE);
					setcookie("SNID_", '1', time() + 60 * 60 * 24 * 3, '/', NULL, NULL, TRUE);

					header("Location: index.php");
		 			

				} else {
					$message = "<div class='msg-wrapper'><span class='msg-error'>Incorrect password!</span></div>";
				}

		} else {

			$message = "<div class='msg-wrapper'><span class='msg-error'>Invalid email or username!</span></div>";

		}
	}
?>

<!DOCTYPE html>
<html>
<head>
	<title>loftypress</title>
	<meta charset="utf-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<link rel="stylesheet" type="text/css" href="style.css">
	<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.3.1/css/all.css" integrity="sha384-mzrmE5qonljUremFsqc01SB46JvROS7bZs3IO2EmfFsd15uHvIt+Y8vEf7N7fWAU" crossorigin="anonymous">
	<!-- <link rel="stylesheet" href="../../fontawesome/css/all.css"> -->
</head>
<body>
	<div class="signup form-page">
		<div class="form-wrapper">
			<?php if($message != "") { echo $message; } ?>
			<form method="POST" action="login.php">
				<h3>Admin login</h3>
				<p class="fields"><input type="text" name="username" placeholder="Username or Email"></p>
				<p class="fields"><input type="password" name="password" placeholder="Phone number"></p>
				<p class="button"><span>new here? <a href="#">sign up</a></span><button type="submit" name="login">login</button></p>
			</form>
		</div>
		</div>
	</div>
</body>
</html>