<?php
	include "header.php";
	include '../../app/Framework/Utilities/Upload.php';

	use App\Framework\Utilities\Upload;
	use App\Models\Account;
	use App\Models\Category;
	use App\Models\UserModel;


	$User = new UserModel();
	$Account = new Account();
	$Category = new Category();

	$categories = $Category->get();

	$message = "";

	if ($role == "lofty-sub-admin") {
		header("Location: index.php");
	}

	if (isset($_POST['publish'])) {

		$selected_sub_category = $Category->where('id', $_POST['category'])->first();

		$Account->create([
			"id" => null,
			"username" => $_POST['username'],
			"password"=> $_POST['password'],
			"fa_key"=> $_POST['fa_key'],
			"mail"=> $_POST['mail'],
			"mail_password"=> $_POST['mail_password'],
			"recovery_email"=> $_POST['recovery_email'],
			"type"=> $_POST['type'],
			"friends"=> $_POST['friends'],
			"category"=> $selected_sub_category?->title ?? "",
			"category_id"=> $_POST['category'],
			"status" => "in_stock"
		]);

		$message = "<div class='msg-wrapper'><span class='msg-success'>Account published successfully!</span></div>";
	}
?>

<?php
	if (isset($_GET['action']) == "create-post") { ?>
		<div class="post-form">
			<div class="response-box"><?php if($message != "") { echo $message; } ?></div>
			<h4>Add New Account</h4>
			<form method="POST" action="accounts.php?action=create-post" enctype="multipart/form-data" id="post-form">
				<p class="post-title">
					<b style="color: #5d5b5b; font-size: 13px; margin-bottom: 6px;">Username</b>
					<input type="text" name="username" placeholder="Enter username" value="">
				</p>
				<p class="post-title">
					<b style="color: #5d5b5b; font-size: 13px; margin-bottom: 6px;">Password</b>
					<input type="text" name="password" placeholder="Enter password" value="">
				</p>
				<p class="post-title">
					<b style="color: #5d5b5b; font-size: 13px; margin-bottom: 6px;">2Fa Key</b>
					<input type="text" name="fa_key" placeholder="Enter 2Fa key" value="">
				</p>
				<p class="post-title">
					<b style="color: #5d5b5b; font-size: 13px; margin-bottom: 6px;">Mail</b>
					<input type="text" name="mail" placeholder="Enter mail" value="">
				</p>
				<p class="post-title">
					<b style="color: #5d5b5b; font-size: 13px; margin-bottom: 6px;">Mail Password</b>
					<input type="text" name="mail_password" placeholder="Enter mail password" value="">
				</p>
				<p class="post-title">
					<b style="color: #5d5b5b; font-size: 13px; margin-bottom: 6px;">Recovery Email</b>
					<input type="text" name="recovery_email" placeholder="Enter recovery mail" value="">
				</p>
				<p class="post-title">
					<b style="color: #5d5b5b; font-size: 13px; margin-bottom: 6px;">Friends</b>
					<input type="text" name="friends" placeholder="Enter number of friends" value="">
				</p>

				</p>

				<p class="post-title">
					<b style="color: #5d5b5b; font-size: 13px; margin-bottom: 6px;">Select category</b>
					<select name="type" id="">
						<option value="facebook">Facebook</option>
						<option value="instagram">Instagram</option>
						<option value="tiktok">Tiktok</option>
						<option value="twitter">Twitter</option>
						<option value="reddit">Reddit</option>
						<option value="twitter">Snapchat</option>
						<option value="linkedin">LinkedIn</option>
						<option value="gmail">Gmail</option>
						<option value="quora">Quora</option>
					</select>
				</p>
				
				<p class="post-title">
					<b style="color: #5d5b5b; font-size: 13px; margin-bottom: 6px;">Select subcategory</b>
					<select name="category" id="">
						<?php foreach ($categories as $category) { ?>
							<option value="<?php echo $category->id; ?>"><?php echo $category->title; ?></option>
						<?php } ?>
					</select>
				</p>

				<p class="post-publish">
					<p class="post-publish">
						<button onclick="formSubmit()" type="submit" name="publish">Create</button>
					</p>
				</p>

			</form>

			<script>
				function formSubmit() {
					document.getElementById("post-form").submit();
				}
			</script>
		</div>

	<?php } elseif (isset($_GET['edit']) == "post") {
			if (isset($_POST['update'])) {

				$CouponVendor->where('id', $_GET['post_id'])->update([
					"username" => $_POST['username'],
					"password"=> $_POST['password'],
					"fa_key"=> $_POST['fa_key'],
					"mail"=> $_POST['mail'],
					"mail_password"=> $_POST['mail_password'],
					"recovery_email"=> $_POST['recovery_email'],
					"type"=> $_POST['type'],
					"friends"=> $_POST['friends'],
					"category"=> $selected_sub_category?->title ?? "",
					"category_id"=> $_POST['category'],
					"status" => "in_stock"
				]);
	
				$message = "<div class='msg-wrapper'><span class='msg-success'>Account updated successfully!</span></div>";

			}
			if (isset($_POST['delete'])) {
				$coupon_vendor = $CouponVendor->where('id', $_GET['post_id'])->first();

				$CouponVendor->where('id', $coupon_vendor?->id)->remove();
				$User->where('id', $coupon_vendor->id)->update([
					"is_vendor"=> "yes"
				]);
				header("Location: accounts.php");
			}


			$account = $Account->where('id', $_GET['post_id'])->first();

		?>
		<div class="post-form">
			<div class="response-box"><?php if($message != "") { echo $message; } ?></div>
			<h4>Edit Account</h4>
			<form method="POST" action="accounts.php?edit=post&post_id=<?php echo $_GET['post_id']; ?>&from_coupon=true" enctype="multipart/form-data" id="post-form">
			<p class="post-title">
					<b style="color: #5d5b5b; font-size: 13px; margin-bottom: 6px;">Username</b>
					<input type="text" name="username" placeholder="Enter username" value="<?php echo $account->username; ?>">
				</p>
				<p class="post-title">
					<b style="color: #5d5b5b; font-size: 13px; margin-bottom: 6px;">Password</b>
					<input type="text" name="password" placeholder="Enter password" value="<?php echo $account->password; ?>">
				</p>
				<p class="post-title">
					<b style="color: #5d5b5b; font-size: 13px; margin-bottom: 6px;">2Fa Key</b>
					<input type="text" name="fa_key" placeholder="Enter 2Fa key" value="<?php echo $account->fa_key; ?>">
				</p>
				<p class="post-title">
					<b style="color: #5d5b5b; font-size: 13px; margin-bottom: 6px;">Mail</b>
					<input type="text" name="mail" placeholder="Enter mail" value="<?php echo $account->mail; ?>">
				</p>
				<p class="post-title">
					<b style="color: #5d5b5b; font-size: 13px; margin-bottom: 6px;">Mail Password</b>
					<input type="text" name="mail_password" placeholder="Enter mail password" value="<?php echo $account->mail_password; ?>">
				</p>
				<p class="post-title">
					<b style="color: #5d5b5b; font-size: 13px; margin-bottom: 6px;">Recovery Email</b>
					<input type="text" name="recovery_email" placeholder="Enter recovery mail" value="<?php echo $account->recovery_email; ?>">
				</p>
				<p class="post-title">
					<b style="color: #5d5b5b; font-size: 13px; margin-bottom: 6px;">Friends</b>
					<input type="text" name="friends" placeholder="Enter number of friends" value="<?php echo $account->friends; ?>">
				</p>

				</p>

				<p class="post-title">
					<b style="color: #5d5b5b; font-size: 13px; margin-bottom: 6px;">Select category</b>
					<select name="type" id="">
						<option value="facebook">Facebook</option>
						<option value="instagram">Instagram</option>
						<option value="tiktok">Tiktok</option>
						<option value="twitter">Twitter</option>
						<option value="reddit">Reddit</option>
						<option value="twitter">Snapchat</option>
						<option value="linkedin">LinkedIn</option>
						<option value="gmail">Gmail</option>
						<option value="quora">Quora</option>
					</select>
				</p>
				
				<p class="post-title">
					<b style="color: #5d5b5b; font-size: 13px; margin-bottom: 6px;">Select subcategory</b>
					<select name="category" id="">
						<?php foreach ($categories as $category) { ?>
							<option <?php if ($account->category_id == $category->id) { echo "selected"; } ?>  value="<?php echo $category->id; ?>"><?php echo $category->title; ?></option>
						<?php } ?>
					</select>
				</p>

				<p class="post-publish">
					<p class="post-publish">
						<button onclick="formSubmit()" type="submit" name="update">Update</button>
					</p>
				</p>
			</form>
		</div>
		<script>
			function formSubmit() {
				document.getElementById("post-form").submit();
			}
		</script>
	<?php } else {
		$accounts = $Account->get();
	?>

	<div class="post-page page">
		<div class="page-header"><h2>Accounts</h2> <a href="accounts.php?action=create-post">add new</a></div>
		<div class="table-wrapper">
			<table>
				<thead>
					<tr>
						<th>ID</th>
						<th>username</th>
						<th>friends</th>
						<th>type</th>
						<th>category</th>
						<th>Action</th>
					</tr>
				</thead>

				<tbody>
					<?php
						foreach ($accounts as $account) {
							echo '<tr>
									<td>'.$account->id.'</td>
									<td>'.$account->username.'</td>
									<td>'.$account->friends.'</td>
									<td>'.$account->type.'</td>
									<td>'.$account->category.'</td>
									<td><a href="accounts.php?edit=post&post_id='.$account->id.'">edit</a></td>
								</tr>';
						}
					?>
				</tbody>
				<tfoot>
					<tr>
						<th>ID</th>
						<th>username</th>
						<th>friends</th>
						<th>type</th>
						<th>category</th>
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