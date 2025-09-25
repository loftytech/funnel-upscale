<?php
	include "header.php";
	include '../../app/Framework/Utilities/Upload.php';

	use App\Framework\Utilities\Upload;
	use App\Models\Category;
	use App\Models\UserModel;


	$User = new UserModel();
	$Category = new Category();

	$message = "";

	if ($role == "lofty-sub-admin") {
		header("Location: index.php");
	}

	if (isset($_POST['publish'])) {


		$Category->create([
			"id" => null,
			"title" => $_POST['title'],
			"slug"=> "",
			"type"=> $_POST['type'],
			"count" => 0
		]);


		$message = "<div class='msg-wrapper'><span class='msg-success'>Category published successfully!</span></div>";
	}
?>

<?php
	if (isset($_GET['action']) == "create-post") { ?>
		<div class="post-form">
			<div class="response-box"><?php if($message != "") { echo $message; } ?></div>
			<h4>Add New Category</h4>
			<form method="POST" action="category.php?action=create-post" enctype="multipart/form-data" id="post-form">
				<p class="post-title">
					<b style="color: #5d5b5b; font-size: 13px; margin-bottom: 6px;">Title</b>
					<input type="text" name="title" placeholder="Enter category name" value="">
				</p>

				</p>
				<p class="post-title">
					<b style="color: #5d5b5b; font-size: 13px; margin-bottom: 6px;">Select the type of category</b>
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
				$Category->where('id', $_GET['post_id'])->update([
					"title" => $_POST['title'],
					"slug"=> "",
					"type"=> $_POST['type'],
					"count" => 0
				]);

				$message = "<div class='msg-wrapper'><span class='msg-success'>Updated successfully!</span></div>";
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
				header("Location: category.php");
			}


			$category = $Category->where('id', $_GET['post_id'])->first();

		?>
		<div class="post-form">
			<div class="response-box"><?php if($message != "") { echo $message; } ?></div>
			<h4>Edit Category</h4>
			<form method="POST" action="category.php?edit=post&post_id=<?php echo $_GET['post_id']; ?>&from_coupon=true" enctype="multipart/form-data" id="post-form">
				<p class="post-title">
					<b style="color: #5d5b5b; font-size: 13px; margin-bottom: 6px;">Title</b>
					<input type="text" name="title" placeholder="Enter category name" value="<?php echo $category->title; ?>">
				</p>

				</p>
				<p class="post-title">
					<b style="color: #5d5b5b; font-size: 13px; margin-bottom: 6px;">Select the type of category</b>
					<select name="type" id="">
						<option value="facebook">Facebook</option>
						<option value="facebook-pure-random-country ">PURE random country FACEBOOK ( 30 -1k friend ) N6200</option>
						<option value="facebook-usa-200k+">USA 🇺🇸 FACEBOOK | 200+ friends | Marketplace|  Have amazing features N4500</option>
						<option value="facebook-usa">USA 🇺🇸 FACEBOOK </option>
						<option value="facebook-5-50-friends-old">5-50 friends | Old | Marketplace and other features N5500</option>
						<option value="facebook-poland-0-50-friends">Poland 🇵🇱 FB | 0-50 friends | Have amazing features N6000</option>
						<option value="facebook-germany-0-50friends">Germany 🇩🇪 FB | 0-50 friends | Have amazing features N6000</option>
						<option value="facebook-UK-0-50-friends">UK 🇬🇧 FB | 0-50 friends | Have amazing features N6000</option>
						<option value="facebook-australia-0-50-friends">Australia 🇦🇺 FB | 0-50 friends | Have amazing features N6000</option>
						<option value="faebook-canada-0-50-friends">Canada  🇨🇦 FB | 0-50 friends | Have amazing features N6000</option>
						<option value="facebook-dating-usa-male-y-2009-2024-l-new-york"> 🇺🇸 USA MALE FACEB00K DATING (sharp friends)( YEAR 2009-2024 ) (LOCATION NEW YORK) N20500</option>
						<option value="facebook-dating-usa-female-y-2009-2024-l-new-york"> 🇺🇸 USA FEMALE FACEB00K DATING (sharp friends)( YEAR 2009-2024 ) (LOCATION NEW YORK) N20500</option>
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
		$categories = $Category->get();
	?>

	<div class="post-page page">
		<div class="page-header"><h2>Categories</h2> <a href="category.php?action=create-post">add new</a></div>
		<div class="table-wrapper">
			<table>
				<thead>
					<tr>
						<th>ID</th>
						<th>title</th>
						<th>type</th>
						<th>amount</th>
						<th>Action</th>
					</tr>
				</thead>

				<tbody>
					<?php
						foreach ($categories as $category) {
							echo '<tr>
									<td>'.$category->id.'</td>
									<td>'.$category->title.'</td>
									<td>'.$category->type.'</td>
									<td>'.$category->count.'</td>
									<td><a href="category.php?edit=post&post_id='.$category->id.'">edit</a></td>
								</tr>';
						}
					?>
				</tbody>
				<tfoot>
					<tr>
						<th>ID</th>
						<th>title</th>
						<th>type</th>
						<th>amount</th>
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