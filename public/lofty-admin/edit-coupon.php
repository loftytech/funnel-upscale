<?php
	
	use App\Controllers\LogIn;
	use App\Framework\Database\Database as DB;
	$message = "";

	if (!LogIn::isLoggedIn()) {
		header("Location: login.php");
	}

	if ($role != "lofty-super-admin") {
		header("Location: index.php");
	}



	$coupon = DB::query('SELECT * FROM coupons WHERE id=:couponid', array(':couponid'=>$_GET['couponid']))[0];
?>
<?php
	if (isset($_GET['edit']) && isset($_GET['couponid'])) {
?>
		<div class="form-wrapper">
			<?php if($message != "") { echo $message; } ?>
			<form method="POST" action="coupons.php?edit=coupon&couponid=<?php echo $_GET['couponid']; ?>">
				<h3>Add coupon</h3>
				<p class="fields"><input type="text" name="name" value="<?php echo $coupon['name']; ?>"></p>
				<p class="fields"><input type="text" name="value" value="<?php echo $coupon['value']; ?>"></p>
				<p class="fields"><input type="text" name="type" value="<?php echo $coupon['type']; ?>"></p>
				<button type="submit" name="delete" style="background: #f00;">Delete coupon</button>
			</form>
		</div>
<?php
	} else {
		header("location: coupons.php");
	}
?>
