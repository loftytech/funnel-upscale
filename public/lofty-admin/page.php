<?php
	include "header.php";
	include '../../app/Framework/Utilities/Upload.php';

	use App\Framework\Database\Database as DB;
	use App\Framework\Utilities\Upload;

	$message = "";

	if ($role == "lofty-sub-admin") {
		header("Location: index.php");
	}

	if (isset($_POST['publish'])) {
		$filtered_permalink = preg_replace('/[^a-zA-Z0-9_-]/s', ' ', trim(strtolower($_POST['title'])));
		$permalink = preg_replace('/\s+/', '-', $filtered_permalink);

		$filtered_content = trim(preg_replace('/\s+/',' ', $_POST['content']));
		
		DB::query('INSERT INTO posts VALUES (null, :title, :content, :permalink, "none", :author, now(), "page", "uncategorised", "published", 0)', array(':title'=>$_POST['title'], ':content'=>$filtered_content, ':permalink'=>strtolower($permalink), ':author'=>$username));

		$imgType = "fearured_image";
		Upload::uploadProfileImg($permalink, $imgType);
		$message = "<div class='msg-wrapper'><span class='msg-success'>Page published successfully!</span></div>";
	}
?>

<?php
	if (isset($_GET['action']) == "create-post") { ?>
		<div class="post-form">
			<div class="response-box"><?php if($message != "") { echo $message; } ?></div>
			<h4>Add new page</h4>
			<form method="POST" action="page.php?action=create-post" enctype="multipart/form-data" id="post-form">
				<!-- <p class="post-title"><input type="text" name="title" placeholder="Add title"></p>
				<p class="post-content"><textarea type="text" name="content"></textarea></p>
				<p class="post-publish"><button type="submit" name="publish">Publish</button></p>
				
				<div class="featured-image">
					<p class="image-file"><input id="featured-img" type="file" onchange="preview_image(event)" name="avatar"></p>
					<label for="featured-img">Featured image</label>
					<img src="" id="image-preview">
				</div> -->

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
				$sub_permalink = explode(" ", $_POST['title']);
				$permalink = implode("-", $sub_permalink);

				$filtered_content = trim(preg_replace('/\s+/',' ', $_POST['content']));

				DB::query('UPDATE posts SET title=:title, content=:content WHERE id=:postid', array(':title'=>$_POST['title'], ':content'=>$filtered_content, ':postid'=>$_GET['postid']));

				$imgType = "fearured_image_update";
				Upload::uploadProfileImg($_GET['postid'], $imgType);

				$message = "<div class='msg-wrapper'><span class='msg-success'>Post updated successfully!</span></div>";
			}
			if (isset($_POST['delete'])) {
				if (DB::query('SELECT featured_image FROM posts WHERE id=:postid', array(':postid'=>$_GET['postid']))[0]['featured_image'] != "none") {
					$postImg = DB::query('SELECT featured_image FROM posts WHERE id=:postid', array(':postid'=>$_GET['postid']))[0]['featured_image'];
					
					$image_location = "../img/" . $postImg;
					$image_location2 = "../img/thumb/" . $postImg;

					unlink($image_location);
					unlink($image_location2);
				}
				DB::query('DELETE FROM posts WHERE id=:postid', array(':postid'=>$_GET['postid']));
				header("Location: page.php");
			}

			$post = DB::query('SELECT * FROM posts WHERE id=:postid AND post_type="page"',array(':postid'=>$_GET['postid']))[0];
		?>
		<div class="post-form">
			<div class="response-box"><?php if($message != "") { echo $message; } ?></div>
			<h4>Edit post</h4>
			<form method="POST" action="page.php?edit=post&postid=<?php echo $_GET['postid']; ?>" enctype="multipart/form-data" id="post-form">
				<!-- <p class="post-title"><input type="text" name="title" placeholder="Add title" value="<?php echo $post['title']; ?>"></p>
				<p class="post-content"><textarea type="text" name="content"><?php echo $post['content']; ?></textarea></p>
				<p class="post-publish post-publish-edit"><button type="submit" name="delete">delete</button><button type="submit" name="update">Update</button></p>
				
				<div class="featured-image">
					<p class="image-file"><input id="featured-img" type="file" onchange="preview_image(event)" name="avatar"></p>
					<label for="featured-img">Featured image</label>
					<img src="<?php if ($post['featured_image'] != 'none') { echo '../img/' . $post['featured_image']; } ?>" id="image-preview">
				</div> -->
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
		$posts = DB::query('SELECT id, author, title FROM posts WHERE post_type="page"');
	?>

	<div class="post-page page">
		<div class="page-header"><h2>Pages</h2> <a href="page.php?action=create-post">add new</a></div>
		<div class="table-wrapper">
			<table>
				<thead>
					<tr>
						<th>ID</th>
						<th>title</th>
						<th>author</th>
						<th>Action</th>
					</tr>
				</thead>

				<tbody>
					<?php
						foreach ($posts as $post) {
							echo '<tr>
									<td>'.$post["id"].'</td>
									<td>'.$post['title'].'</td>
									<td>'.$post["author"].'</td>
									<td><a href="page.php?edit=post&postid='.$post["id"].'">edit</a></td>
								</tr>';
						}
					?>
				</tbody>
				<tfoot>
					<tr>
						<th>ID</th>
						<th>title</th>
						<th>author</th>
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