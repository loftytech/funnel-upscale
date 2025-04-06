<?php

	use App\Framework\Database\Database as DB;

?>
<?php

	$message = "";

	$cstrong = True;
	$token = bin2hex(openssl_random_pseudo_bytes(64, $cstrong));
	if (!isset($_SESSION['token'])) {
		$_SESSION['token'] = $token;
	}

	if (isset($_POST['validate'])) {
		if ($_POST['nocsrf'] != $_SESSION['token']) {
			$message = '<span class="error">Invalid token</span>';
		} else {
			if (DB::query('SELECT * FROM coupons WHERE name=:coupon_name', array(':coupon_name'=>$_POST['coupon_name']))) {
				$coupon_info = DB::query('SELECT * FROM coupons WHERE name=:coupon_name', array(':coupon_name'=>$_POST['coupon_name']))[0];
	
				if ($coupon_info['used_by'] != "none") {
					$coupon_data = explode("-", $coupon_info['used_by']);
					$coupon_meta_data = explode(" referred by:", $coupon_data[2]);
				} else {
					$coupon_data = ["0", "none", "none", "none"];
					$coupon_meta_data = ["none"];
				}
					
	
				$message = "ok";
	
				session_destroy();
			} else {
				$message = '<span class="error">Invalid coupon</span>';
			}
		}
	}
?>
{{style: screens/coupon/styles.scss}}
<div class="wrapper">
	<?php if ($message == "ok") { ?>
		<div class="coupon-wrapper">
			<h2>COUPON DETAILS</h2>
			<div class="coupon-data">
				<ul>
					<li>Coupon:</li>
					<li><?php echo $coupon_info['name']; ?></li>
				</ul>
				
				<div class="row">
					<ul>
						<li>Type:</li>
						<li><?php echo $coupon_info['type']; ?></li>
					</ul>
					<ul>
						<li>Status:</li>
						<li><?php echo $coupon_info['status']; ?></li>
					</ul>
				</div>
				<div class="big-row">
					<ul>
						<li>Coupon user:</li>
						<li><?php echo $coupon_data[1]; ?></li>
					</ul>
					<ul>
						<li>Coupon user number:</li>
						<li><?php echo $coupon_meta_data[0]; ?></li>
					</ul>
					<ul>
						<li>User referrer:</li>
						<li><?php echo $coupon_data[3]; ?></li>
					</ul>
				</div>
			</div>
		</div>
	<?php } elseif ($message != "invalid") { ?>
		<form class="form-wrapper" method="POST" action="">
			<h2>Coupon Checker</h2>
			<p>Please Kindly Enter your Coupon code here.</p>
			<?php if($message != "") { ?>
				<div class="form-response">
					<?php echo $message; ?>
				</div>
			<?php } ?>
			
			<div class="input-sec">
				<label for="#">Coupon</label>
				<input type="text" name="coupon_name" placeholder="Enter coupon">
			</div>
			<input type="hidden" name="nocsrf" value="<?php echo $_SESSION['token']; ?>">
			<button type="submit" name="validate">check coupon status</button>
		</form>
	<?php } ?>
</div>
	