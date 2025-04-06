<?php
	include "header.php";

use App\Framework\Utilities\Upload;
use App\Models\Advert;

	$message = "";

	if ($role == "lofty-sub-admin") {
		header("Location: index.php");
	}

	if (isset($_POST['publish'])) {
		$Advert = new Advert();

		$Advert->create([
			"id"=>null,
			"title"=>$_POST['title'],
			"body"=>$_POST['description'],
			"link"=>$_POST['link'],
			"type"=> $_POST['type'],
			"img"=> "none",
			"status"=> "active"
		]);

		// $imgType = "fearured_image";
		Upload::uploadAdvertImg();
		$message = "<div class='msg-wrapper'><span class='msg-success'>Advert published successfully!</span></div>";
	}
?>

<?php
	if (isset($_GET['action']) == "create-post") { ?>
		<div class="post-form">
			<div class="response-box"><?php if($message != "") { echo $message; } ?></div>
			<h4>Add new advert</h4>
			<form method="POST" action="advert.php?action=create-post" enctype="multipart/form-data" id="post-form">
				
				<b style="color: #5d5b5b; font-size: 13px; margin-bottom: 6px;">Title</b>
				<p class="post-title"><input type="text" name="title" placeholder="Title"></p>
				<b style="color: #5d5b5b; font-size: 13px; margin-bottom: 6px;">Link</b>
				<p class="post-title"><input type="text" name="link" placeholder="Link"></p>
				<b style="color: #5d5b5b; font-size: 13px; margin-bottom: 6px;">Type</b>
				<p class="post-title">
					<select name="type" id="">
						<option value="popup">Popup</option>
						<option value="embended">Embended</option>
					</select>
				</p>
			
				<b style="color: #5d5b5b; font-size: 13px; margin-bottom: 6px;">Description</b>	
				<p class="post-title">
					<textarea name="description" id="" placeholder="Enter description" cols="30" rows="10"></textarea>
				</p>
				<p class="post-publish"><button type="submit" onclick="" name="publish">Publish</button></p>

				
			<div class="featured-image">
				<p class="image-file"><input id="featured-img" type="file" onchange="preview_image(event)" name="avatar"></p>
				<label for="featured-img">Featured image</label>
				<img src="" id="image-preview">
			</div>
			</form>
			<script src="ckeditor/ckeditor.js"></script>
			<script>
				CKEDITOR.replace('description');
			</script>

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
		</div>
	<?php } elseif (isset($_GET['edit'])) {
			$Advert = new Advert();
			if (isset($_POST['update'])) {
				$old_share = $Advert->findById((int) $_GET['advert-id']);
				$Advert->where('id', (int) $_GET['advert-id'])
				->update([
					"title"=>$_POST['title'],
					"body"=>$_POST['description'],
					"link"=>$_POST['link'],
					"type"=> $_POST['type'],
					"status"=> "active"
				]);
				
				Upload::uploadAdvertImg();

				$message = "<div class='msg-wrapper'><span class='msg-success'>Advert updated successfully!</span></div>";
			}

			if (isset($_POST['delete'])) {
				$Advert->where('id', (int) $_GET['advert-id'])->remove();
				header("Location: advert.php");
			}

			$advert = $Advert->findById((int) $_GET['advert-id']);

		?>
		<div class="post-form">
			<div class="response-box"><?php if($message != "") { echo $message; } ?></div>
			<h4>Edit Advert</h4>
			<form method="POST" action="advert.php?edit=advert&advert-id=<?php echo $_GET['advert-id']; ?>" enctype="multipart/form-data" id="post-form">
				<b style="color: #5d5b5b; font-size: 13px; margin-bottom: 6px;">Title</b>
				<p class="post-title"><input type="text" name="title" placeholder="Title" value="<?php echo $advert->title; ?>" /></p>
				<b style="color: #5d5b5b; font-size: 13px; margin-bottom: 6px;">Link</b>
				<p class="post-title"><input type="text" name="link" placeholder="Link" value="<?php echo $advert->link; ?>"></p>
				<b style="color: #5d5b5b; font-size: 13px; margin-bottom: 6px;">Type</b>
				<p class="post-title">
					<select name="type">
						<option value="popup" <?php echo $advert->type == "popup" ? "selected" : ""; ?>>Popup</option>
						<option value="embended" <?php echo $advert->type == "embended" ? "selected" : ""; ?>>Embended</option>
					</select>
				</p>
				<b style="color: #5d5b5b; font-size: 13px; margin-bottom: 6px;">Description</b>	
				<p class="post-title">
					<textarea name="description" id="" placeholder="Enter description" cols="30" rows="10"><?php echo $advert->body; ?></textarea>
				</p>

				<p class="post-publish">
					<?php if (isset($_GET['edit'])) { ?>	
						<p class="post-publish post-publish-edit">
							<button onclick="formSubmit()" type="submit" name="delete">Delete</button>
							<button onclick="formSubmit()" type="submit" name="update">Update</button>
						</p>
					<?php } else { ?>
						<button type="submit" onclick="" name="publish">Publish</button>
					<?php } ?>
				</p>

				<div class="featured-image">
					<p class="image-file"><input id="featured-img" type="file" onchange="preview_image(event)" name="avatar"></p>
					<label for="featured-img">Featured image</label>
					<?php if (isset($_GET['edit'])) { ?>
						<img src="<?php if ($advert->img != 'none') { echo '../assets/files/img/' . $advert->img; } ?>" id="image-preview">
					<?php } else { ?>
						<img src="" id="image-preview">
					<?php } ?>
				</div>
			</form>
			<script src="ckeditor/ckeditor.js"></script>
			<script>
				CKEDITOR.replace('description');
			</script>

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
		</div>
	<?php } else {
		$Advert = new Advert();
		$adverts = $Advert->all();
	?>

	<div class="post-page page">
		<div class="page-header"><h2>Advert</h2> <a href="advert.php?action=create-post">add new</a></div>
		<div class="table-wrapper">
			<table>
				<thead>
					<tr>
						<th>ID</th>
						<th>Title</th>
						<th>Action</th>
					</tr>
				</thead>

				<tbody>
					<?php
						foreach ($adverts as $advert) {

							echo '<tr>
									<td>'.$advert->id.'</td>
									<td>'.$advert->title.'</td>
									<td><a href="advert.php?edit=advert&advert-id='.$advert->id.'">edit</a></td>
								</tr>';
						}
					?>
				</tbody>
				<tfoot>
					<tr>
						<th>ID</th>
						<th>Title</th>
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