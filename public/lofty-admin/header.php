<?php
ob_start();
	date_default_timezone_set("Africa/Lagos");
	
	require __DIR__ . '/../../vendor/autoload.php';

	use App\Services\RedisService;
	use App\Framework\Database\Database as DB;
	use App\Controllers\LogIn;
	use App\Controllers\SiteInfoController;

	$redis = new RedisService();
	$redis::init();


	$homeURL = SiteInfoController::home_url();

	$userid = "";

	if (!LogIn::isLoggedIn()) {

		header("Location: /lofty-admin/login.php");
		exit;

	} else {
		$userid = LogIn::isLoggedIn();
		$username = DB::query('SELECT username FROM users WHERE id=:userid', array(':userid'=>$userid))[0]['username'];

		if (DB::query('SELECT meta_value FROM wpzs_usermeta WHERE user_id=:userid AND meta_key="lofty-admin-role"', array(':userid'=>$userid))) {
			$role = DB::query('SELECT meta_value FROM wpzs_usermeta WHERE user_id=:userid AND meta_key="lofty-admin-role"', array(':userid'=>$userid))[0]['meta_value'];
			if ($role != "super-admin" && $role != "admin" && $role != "lofty-super-admin" && $role != "lofty-sub-admin") {
				header("Location: /");
			}

		} else {
				header("Location: /");
		}
	}
?>
<!DOCTYPE html>
<html>
<head>
	<title>loftypress admin</title>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="stylesheet" type="text/css" href="style.css">
	<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" integrity="sha512-KfkfwYDsLkIlwQp6LFnl8zNdLGxu9YAA1QvwINks4PhcElQSvqcyVLLD9aMhXd13uQjoXtEKNosOWaZqXgel0g==" crossorigin="anonymous" referrerpolicy="no-referrer" rel="stylesheet" />
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
	<!-- <link rel="stylesheet" href="../../fontawesome/css/all.css"> -->
</head>
<body onload="enableEdithMode()">
	<div class="site-header">
		<header>
			<div class="toggle-bar"><span></span></div>
			<a href="index.php"><i class="fa fa-home"></i></a>
			<i class="fa fa-plus"></i>
			<div class="user"><img src="../img/theme/avatar-default.jpeg"></div>
		</header>
	</div>
	<nav class="site-nav">
		<?php if ($role != "lofty-sub-admin") { ?>
			<ul>
				<li><a href="index.php"><i class="fa fa-home"></i><span>dashboard</span></a></li>
				<li><a href="advert.php"><i class="fa fa-edit"></i><span>Advert</span></a></li>
				<li><a href="post.php"><i class="fa fa-edit"></i><span>posts</span></a></li>
				<li><a href="sponsored.php"><i class="fa fa-edit"></i><span>sponsored</span></a></li>
				<li><a href="menu.php"><i class="fa-regular fa-compass"></i><span>menu</span></a></li>
				<li><a href="page.php"><i class="fa-solid fa-memo"></i><span>pages</span></a></li>
				<li><a href="squid-game.php"><i class="fa-sharp fa-solid fa-chart-simple"></i><span>Squid Game</span></a></li>
				<li><a href="market.php"><i class="fa-solid fa-book"></i><span>Market Place</span></a></li>
				<li><a href="games.php"><i class="fa-solid fa-gamepad"></i><span>Games</span></a></li>
				<li><a href="messages.php"><i class="fa-solid fa-message"></i><span>Messages</span></a></li>
				<li><a href="users.php"><i class="fas fa-user-friends"></i><span>users</span></a></li>
				<!-- <li><a href="contest.php"><i class="fas fa-user-friends"></i><span>contest</span></a></li> -->
				<li><a href="coupon-vendor.php"><i class="fa-solid fa-shop"></i><span>coupon vendors</span></a></li>
				<!-- <li><a href="wave-offers.php"><i class="fa fa-edit"></i><span>Payarena offers</span></a></li> -->
			<?php if ($role == "lofty-super-admin" || $userid == 4 ) { ?>
				<li><a href="coupons.php"><i class="fa fa-globe"></i><span>coupons</span></a></li>
			<?php } ?>
			<?php if ($role == "lofty-super-admin") { ?>
				<li><a href="activity-session.php"><i class="fa fa-globe"></i><span>Activity Session</span></a></li>
			<?php } ?>
				<li><a href="withdrawal.php"><i class="fa fa-edit"></i><span>withdrawal</span></a></li>
				<li><a href="activity-withdrawal.php"><i class="fa fa-edit"></i><span>withdrawal activity</span></a></li>
				<li><a href="settings.php"><i class="fa fa-edit"></i><span>settings</span></a></li>
			</ul>
		<?php } ?>

		<?php if ($role == "lofty-sub-admin") { ?>
				<li><a href="users.php"><i class="fas fa-user-friends"></i><span>users</span></a></li>
		<?php } ?>
	</nav>

	<script>
		let nav = document.querySelector('.site-nav')
		let toggleBar = document.querySelector('.toggle-bar')
		let navStatus = false

		toggleBar.addEventListener('click', function() {
			if (!navStatus) {
				nav.style.display ="block"
				navStatus = true
			} else {
				nav.style.display ="none"
				navStatus = false
			}
		})
	</script>
	<div class="main-content">