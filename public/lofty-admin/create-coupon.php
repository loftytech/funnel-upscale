<?php
	use App\Framework\Database\Database as DB;
use App\Models\CouponModel;
use App\Models\CouponVendor;
use App\Models\CouponVendorBatch;

	$message = "";

	if ($role != "lofty-super-admin" && $userid != 4) {
		header("Location: index.php");
	}

	function generateRandomString($length = 10) {
	    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
	    $charactersLength = strlen($characters);
	    $randomString = '';
	    for ($i = 0; $i < $length; $i++) {
	        $randomString .= $characters[rand(0, $charactersLength - 1)];
	    }
	    return $randomString;
	}

	$CouponVendor = new CouponVendor();
	$Coupon = new CouponModel();
	$CouponVendorBatch = new CouponVendorBatch();

	$coupon_vendors = $CouponVendor->get();

	$shares = DB::query('SELECT name FROM shares');

	if (isset($_POST['create'])) {
		if (!empty($_POST['num_of_coupon'])) {
			if (!empty($_POST['value'])) {
				if (intval($_POST['value']) != 0) {
					if ($CouponVendor->where('username', $_POST['coupon-vendor'])->first() || $_POST['coupon-vendor'] == "none") {
						if (!DB::query('SELECT * FROM coupons')) {
							$iteration = 1;
						} else {
							$iteration = DB::query('SELECT * FROM coupons ORDER BY id DESC LIMIT 1')[0]['id'] + 1;
						}

						$code_prefix = "";
						$vendor_name = "admin";
						if ($_POST['coupon-vendor'] != "none") {
							$code_prefix = substr($_POST['coupon-vendor'], 0, 3) . "-";
							$vendor_name= $_POST['coupon-vendor'];
						}
	
						$coupon_count = $_POST['num_of_coupon'];

						
						$last_coupon_batch = $CouponVendorBatch->order()->first();
						$batch_code = generateRandomString(4) . ($last_coupon_batch->id + 1);
						$CouponVendorBatch->create([
							"id" => null,
							"author" => $username,
							"vendor_name" => $vendor_name,
							"value"=> intval($_POST['value']),
							"type" => $_POST['type'],
							"no_coupon" => $_POST['num_of_coupon'],
							"status" => "completed",
							"batch_code" => $batch_code
						]);
	
						while ($coupon_count > 0) {
							$coupon_name = $code_prefix . generateRandomString(8) . $iteration;
	
							$Coupon->create([
								"id" => null,
								"name"=> $coupon_name,
								"value"=> intval($_POST['value']),
								"type" => $_POST['type'],
								"status"=> "active",
								"used_by"=> "none",
								"vendor" => $vendor_name,
								"batch_code" => $batch_code
							]);
	
							$iteration = $iteration + 1;
							$coupon_count = $coupon_count - 1;
						}
						
						if (intval($_POST['num_of_coupon']) == 1) {
							$message = "<div class='msg-wrapper'><span class='msg-success'>".$_POST['num_of_coupon']." coupon created</span></div>";
						} else {
							$message = "<div class='msg-wrapper'><span class='msg-success'>".$_POST['num_of_coupon']." coupons created</span></div>";
						}
					} else {
						$message = "<div class='msg-wrapper'><span class='msg-error'>Coupon vendor does not exist</span></div>";
					}
					
				} else {
					$message = "<div class='msg-wrapper'><span class='msg-error'>coupon value must be a number</span></div>";
				}
			} else {
				$message = "<div class='msg-wrapper'><span class='msg-error'>coupon value can't be empty</span></div>";
			}
		} else {
			$message = "<div class='msg-wrapper'><span class='msg-error'>Please specify number of coupons</span></div>";
		}
}
?>
<div class="form-wrapper">
	<?php if($message != "") { echo $message; } ?>
	<form method="POST" action="coupons.php?action=create">
		<h3>Add coupon</h3>
		<p class="fields"><input type="text" name="num_of_coupon" placeholder="number of coupons"></p>
		<p class="fields"><input type="text" name="value" placeholder="coupon amount"></p>
		<p class="fields">
			<select name="coupon-vendor">
				<option value="none">-- select vendor --</option>
				<?php foreach ($coupon_vendors as $coupon_vendor) { ?>
					<option value="<?php echo $coupon_vendor->username; ?>"><?php echo $coupon_vendor->username; ?></option>
				<?php } ?>
			</select>
		</p>
		<p class="fields">
			<select name="type">
				<option value="anchor-lite">Anchor lite</option>
				<option value="anchor-pro">Anchor Pro</option>
				<option value="fx-anchor-lite">Foreign Anchor lite</option>
				<option value="fx-anchor-pro">Foreign Anchor Pro</option>
			</select>
		</p>
		<button type="submit" name="create">create coupon</button>
	</form>
</div>