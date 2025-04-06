<?php
	include "header.php";
	include '../../app/Framework/Utilities/Upload.php';

	use App\Framework\Utilities\Upload;
	use App\Models\CouponVendor;
	use App\Models\UserModel;


	$User = new UserModel();
	$CouponVendor = new CouponVendor();

	$message = "";

	if ($role == "lofty-sub-admin") {
		header("Location: index.php");
	}

	if (isset($_POST['publish'])) {
		$filtered_content = trim(preg_replace('/\s+/',' ', $_POST['content']));
		$user_name = strtolower($_POST['user-name']);

		$user = $User->where('username', $user_name)->first();

		if ($user) {
			$CouponVendor->create([
				"id" => null,
				"user_id" => $user->id,
				"username"=> $user->username,
				"social_link"=> $_POST['whatsapp-link'],
				"display_name" => $_POST['display-name'],
				"contact" => $filtered_content,
				"profile_img" => "",
				"status" =>  $_POST['status'],
				"is_foreign" => $_POST['is_foreign']
			]);

			$User->where('id', $user->id)->update([
				"is_vendor"=> "yes"
			]);

			$imgType = "fearured_image";
			Upload::uploadVendorImg($user->id, $imgType);
			$message = "<div class='msg-wrapper'><span class='msg-success'>Vendor published successfully!</span></div>";
		} else {
			$message = "<div class='msg-wrapper'><span class='msg-error'>User not found</span></div>";
		}
	}
?>

<?php
	if (isset($_GET['action']) == "create-post") { ?>
		<div class="post-form">
			<div class="response-box"><?php if($message != "") { echo $message; } ?></div>
			<h4>Add new vendor</h4>
			<form method="POST" action="coupon-vendor.php?action=create-post" enctype="multipart/form-data" id="post-form">
				<p class="post-title">
					<input type="text" name="user-name" placeholder="Enter vendor username" value="">
				</p>

				<p class="post-title">
					<input type="text" name="display-name" placeholder="Enter display name" value="">
				</p>

				<p class="post-title">
					<input type="text" name="whatsapp-link" placeholder="Add whatsapp link" value="">
				</p>

				<p class="post-title">
					<select name="is_foreign" id="">
						<option value="no">Nigerian</option>
						<option value="yes">Foreign</option>
					</select>
				</p>
				<p class="post-title">
					<select name="status" id="">
						<option value="active">Active</option>
						<option value="inactive">Inactive</option>
					</select>
				</p>

				<?php include 'editor.php'; ?>
			</form>
		</div>

		<script>
			function preview_image(event) {
				let reader = new FileReader()
				let imageField = document.querySelector("#image-preview")
				reader.onload = function() {
					if (reader.readyState == 2) {
						imageField.src = reader.result
					}
				}
				reader.readAsDataURL(event.target.files[0])
			}
		</script>
	<?php } elseif (isset($_GET['edit']) == "post") {
			if (isset($_POST['update'])) {
				$filtered_content = trim(preg_replace('/\s+/',' ', $_POST['content']));

				$user_name = strtolower($_POST['user-name']);
				$user = $User->where('username', $user_name)->first();

				if ($user) {
					$CouponVendor->where('id', $_GET['post_id'])->update([
						"user_id" => $user->id,
						"username"=> $user->username,
						"social_link"=> $_POST['whatsapp-link'],
						"display_name" => $_POST['display-name'],
						"contact" => $filtered_content,
						"status" =>  $_POST['status'],
						"is_foreign" => $_POST['is_foreign']
					]);
		
					$User->where('id', $user->id)->update([
						"is_vendor"=> "yes"
					]);
		
					$imgType = "fearured_image";
					Upload::uploadVendorImg($user->id, $imgType);
					$message = "<div class='msg-wrapper'><span class='msg-success'>Vendor updated successfully!</span></div>";
				} else {
					$message = "<div class='msg-wrapper'><span class='msg-error'>User not found</span></div>";
				}
			}
			if (isset($_POST['delete'])) {
				$coupon_vendor = $CouponVendor->where('id', $_GET['post_id'])->first();
				if ($coupon_vendor?->profile_img != "") {					
					$image_location = __DIR__ . '/../public/assets/files/img/'.$coupon_vendor?->profile_img;
					unlink($image_location);
				}

				$CouponVendor->where('id', $coupon_vendor?->id)->remove();
				$User->where('id', $coupon_vendor->id)->update([
					"is_vendor"=> "yes"
				]);
				header("Location: coupon-vendor.php");
			}


			$coupon_vendor = $CouponVendor->where('id', $_GET['post_id'])->first();

		?>
		<div class="post-form">
			<div class="response-box"><?php if($message != "") { echo $message; } ?></div>
			<h4>Edit Vendor</h4>
			<form method="POST" action="coupon-vendor.php?edit=post&post_id=<?php echo $_GET['post_id']; ?>&from_coupon=true" enctype="multipart/form-data" id="post-form">

				<p class="post-title">
					<input type="text" name="user-name" placeholder="Enter vendor username" value="<?php echo $coupon_vendor?->username; ?>">
				</p>

				<p class="post-title">
					<input type="text" name="display-name" placeholder="Enter display name" value="<?php echo $coupon_vendor?->display_name; ?>">
				</p>

				<p class="post-title">
					<input type="text" name="whatsapp-link" placeholder="Add whatsapp link" value="<?php echo $coupon_vendor?->social_link; ?>">
				</p>

				<p class="post-title">
					<select name="is_foreign" id="">
						<option value="no" <?php echo $coupon_vendor->is_foreign == "no" ? "selected" : ""; ?>>Nigerian</option>
						<option value="yes" <?php echo $coupon_vendor->is_foreign == "yes" ? "selected" : ""; ?>>Foreign</option>
					</select>
				</p>

				<p class="post-title">
					<select name="status" id="">
						<option value="active" <?php echo $coupon_vendor->status == "active" ? "selected" : ""; ?>>Active</option>
						<option value="inactive" <?php echo $coupon_vendor->status == "inactive" ? "selected" : ""; ?>>Inactive</option>
					</select>
				</p>

				<?php include 'editor.php'; ?>
			</form>
		</div>
		<script>
			function preview_image(event) {
				let reader = new FileReader()
				let imageField = document.querySelector("#image-preview")
				reader.onload = function() {
					if (reader.readyState == 2) {
						imageField.src = reader.result
					}
				}
				reader.readAsDataURL(event.target.files[0])
			}
		</script>
	<?php } else {
		$vendors = $CouponVendor->get();
	?>

	<div class="post-page page">
		<div class="page-header"><h2>Coupon vendors</h2> <a href="coupon-vendor.php?action=create-post&from_coupon=true">add new</a></div>
		<div class="table-wrapper">
			<table>
				<thead>
					<tr>
						<th>ID</th>
						<th>title</th>
						<th>display name</th>
						<th>Action</th>
					</tr>
				</thead>

				<tbody>
					<?php
						foreach ($vendors as $vendor) {
							echo '<tr>
									<td>'.$vendor->id.'</td>
									<td>'.$vendor->username.'</td>
									<td>'.$vendor->display_name.'</td>
									<td><a href="coupon-vendor.php?edit=post&post_id='.$vendor->id.'&from_coupon=true">edit</a></td>
								</tr>';
						}
					?>
				</tbody>
				<tfoot>
					<tr>
						<th>ID</th>
						<th>title</th>
						<th>display name</th>
						<th>Action</th>
					</tr>
				</tfoot>
			</table>
		</div>
	</div>

<?php } ?>
<?php
	include "footer.php";
?>