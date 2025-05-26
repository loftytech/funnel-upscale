<?php
	include "header.php";
	include '../../app/Framework/Utilities/Upload.php';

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

		$account_list = $_POST['account-list'];
		$account_list_arr = explode("\n", $account_list);
		$account_list_filtered_arr = [];

		foreach ($account_list_arr as $key => $value) {
			$trimed_val = trim($value);
			if (strlen($trimed_val) > 1) {
				array_push($account_list_filtered_arr, $trimed_val);
			}
		}

		$Account->create([
			"id" => null,
			"price"=> $_POST['price'],
			"body" => json_encode($account_list_filtered_arr),
			"stock"=> count($account_list_filtered_arr),
			"type"=> $_POST['type'],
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
					<b style="color: #5d5b5b; font-size: 13px; margin-bottom: 6px;">Price</b>
					<input type="text" name="price" placeholder="Enter price">
				</p>	
				<p class="post-title">
					<b style="color: #5d5b5b; font-size: 13px; margin-bottom: 6px;">Select category</b>
					<select name="type" id="">
						<option value="facebook">Facebook</option>
						<option value="instagram">Instagram</option>
						<option value="tiktok">Tiktok</option>
						<option value="twitter">Twitter</option>
						<option value="reddit">Reddit</option>
						<option value="snapchat">Snapchat</option>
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

				<p class="post-title">
					<b style="color: #5d5b5b; font-size: 13px; margin-bottom: 6px;">Accounts</b>
					<textarea wrap="off" name="account-list" id=""></textarea>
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

				
				$selected_sub_category = $Category->where('id', $_POST['category'])->first();

				$account_list = $_POST['account-list'];
				$account_list_arr = explode("\n", $account_list);
				$account_list_filtered_arr = [];

				foreach ($account_list_arr as $key => $value) {
					$trimed_val = trim($value);
					if (strlen($trimed_val) > 1) {
						array_push($account_list_filtered_arr, $trimed_val);
					}
				}

				$Account->where('id', $_GET['post_id'])->update([
					"price"=> $_POST['price'],
					"body" => json_encode($account_list_filtered_arr),
					"stock"=> count($account_list_filtered_arr),
					"type"=> $_POST['type'],
					"category"=> $selected_sub_category?->title ?? "",
					"category_id"=> $_POST['category'],
					"status" => "in_stock"
				]);
	
				$message = "<div class='msg-wrapper'><span class='msg-success'>Account updated successfully!</span></div>";

			}
			if (isset($_POST['delete'])) {
				$account = $Account->where('id', $_GET['post_id'])->first();

				$Account->where('id', $account?->id)->remove();
				header("Location: accounts.php");
			}


			$account = $Account->where('id', $_GET['post_id'])->first();

			$acount_list_arr = json_decode($account->body);
			$acount_list = implode("\n", $acount_list_arr);

		?>
		<div class="post-form">
			<div class="response-box"><?php if($message != "") { echo $message; } ?></div>
			<h4>Edit Account</h4>
			<form method="POST" action="accounts.php?edit=post&post_id=<?php echo $_GET['post_id']; ?>&from_coupon=true" enctype="multipart/form-data" id="post-form">
				<p class="post-title">
					<b style="color: #5d5b5b; font-size: 13px; margin-bottom: 6px;">Price</b>
					<input type="text" name="price" placeholder="Enter price" value="<?php echo $account->price; ?>">
				</p>

				<p class="post-title">
					<b style="color: #5d5b5b; font-size: 13px; margin-bottom: 6px;">Select category</b>
					<select name="type" id="">
						<option <?php if ($account->type == "facebook") { echo "selected"; } ?> value="facebook">Facebook</option>
						<option <?php if ($account->type == "instagram") { echo "selected"; } ?> value="instagram">Instagram</option>
						<option <?php if ($account->type == "tiktok") { echo "selected"; } ?> value="tiktok">Tiktok</option>
						<option <?php if ($account->type == "twitter") { echo "selected"; } ?> value="twitter">Twitter</option>
						<option <?php if ($account->type == "reddit") { echo "selected"; } ?> value="reddit">Reddit</option>
						<option <?php if ($account->type == "snapchat") { echo "selected"; } ?> value="snapchat">Snapchat</option>
						<option <?php if ($account->type == "linkedin") { echo "selected"; } ?> value="linkedin">LinkedIn</option>
						<option <?php if ($account->type == "gmail") { echo "selected"; } ?> value="gmail">Gmail</option>
						<option <?php if ($account->type == "quora") { echo "selected"; } ?> value="quora">Quora</option>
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

				<p class="post-title">
					<b style="color: #5d5b5b; font-size: 13px; margin-bottom: 6px;">Accounts</b>
					<textarea wrap="off" name="account-list" id=""><?php echo $acount_list; ?></textarea>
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
						<th>Category</th>
						<th>Type</th>
						<th>Stock</th>
						<th>Price</th>
						<th>Action</th>
					</tr>
				</thead>

				<tbody>
					<?php
						foreach ($accounts as $account) {
							echo '<tr>
									<td>'.$account->id.'</td>
									<td>'.$account->category.'</td>
									<td>'.$account->type.'</td>
									<td>'.$account->stock.'</td>
									<td>'.$account->price.'</td>
									<td><a href="accounts.php?edit=post&post_id='.$account->id.'">edit</a></td>
								</tr>';
						}
					?>
				</tbody>
				<tfoot>
					<tr>
						<th>ID</th>
						<th>Category</th>
						<th>Type</th>
						<th>Stock</th>
						<th>Price</th>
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