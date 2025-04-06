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

		$content  = json_encode(['body'=>$_POST['content'], 'facebook'=>$_POST['facebook-link']]);

		DB::query('INSERT INTO posts VALUES (null, :title, :content, :permalink, "none", :author, now(), "sponsored", "uncategorised", "published", 0)', array(':title'=>$_POST['title'], ':content'=>$content, ':permalink'=>$permalink, ':author'=>$username));

		$imgType = "fearured_image";
		Upload::uploadProfileImg($permalink, $imgType);
		$message = "<div class='msg-wrapper'><span class='msg-success'>Sponsored post published successfully!</span></div>";
	}
?>

<?php
	if (isset($_GET['action']) == "create-post") { ?>
		<div class="post-form">
			<div class="response-box"><?php if($message != "") { echo $message; } ?></div>
			<h4>Add new sponsored post</h4>
			<form method="POST" action="sponsored.php?action=create-post" enctype="multipart/form-data" id="post-form">
				<b style="color: #5d5b5b; font-size: 13px; margin-bottom: 6px;">Title</b>
				<p class="post-title"><input type="text" name="title" placeholder="Add title"></p>
				<b style="color: #5d5b5b; font-size: 13px; margin-bottom: 6px;">Facebook link</b>
				<p class="post-title"><input type="text" name="facebook-link" placeholder="Enter link" /></p>
				<?php include 'editor-sponsored.php'; ?>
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
				
				$content  = json_encode(['body'=>$_POST['content'], 'facebook'=>$_POST['facebook-link']]);

				DB::query('UPDATE posts SET title=:title, content=:content WHERE id=:postid', array(':title'=>$_POST['title'], ':content'=>$content, ':postid'=>$_GET['postid']));

				$imgType = "fearured_image_update";
				Upload::uploadProfileImg($_GET['postid'], $imgType);

				$message = "<div class='msg-wrapper'><span class='msg-success'>Sponsored post updated successfully!</span></div>";
			}
			if (isset($_POST['delete'])) {
				if (DB::query('SELECT featured_image FROM posts WHERE id=:postid', array(':postid'=>$_GET['postid']))[0]['featured_image'] != "none") {
					$image_location = "../img/" . DB::query('SELECT featured_image FROM posts WHERE id=:postid', array(':postid'=>$_GET['postid']))[0]['featured_image'];
					unlink($image_location);
				}
				DB::query('DELETE FROM posts WHERE id=:postid', array(':postid'=>$_GET['postid']));
				header("Location: sponsored.php");
			}

			$post = DB::query('SELECT * FROM posts WHERE id=:postid AND post_type="sponsored"',array(':postid'=>$_GET['postid']))[0];

			// $content_data = json_encode(['body'=>$_POST['content']]);

			$content_data = json_decode($post['content']);
			$content = $content_data->body;
		?>
		<div class="post-form">
			<div class="response-box"><?php if($message != "") { echo $message; } ?></div>
			<h4>Edit post</h4>
			<form method="POST" action="sponsored.php?edit=post&postid=<?php echo $_GET['postid']; ?>" enctype="multipart/form-data" id="post-form">
				<b style="color: #5d5b5b; font-size: 13px; margin-bottom: 6px;">Title</b>
				<p class="post-title"><input type="text" name="title" placeholder="Add title" value="<?php echo $post['title']; ?>"></p>
				<b style="color: #5d5b5b; font-size: 13px; margin-bottom: 6px;">Facebook link</b>
				<p class="post-title"><input type="text" name="facebook-link" placeholder="Enter link" value="<?php echo $content_data?->facebook ?? ""; ?>" /></p>
				<?php include 'editor-sponsored.php'; ?>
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
		$posts = DB::query('SELECT id, author FROM posts WHERE post_type="sponsored" ORDER BY id DESC LIMIT 10');
	?>

	<div class="post-page page">
		<div class="page-header"><h2>Posts</h2> <a href="sponsored.php?action=create-post">add new</a></div>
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
							$postTitle = DB::query('SELECT SUBSTRING_INDEX(title," ", 5) FROM posts WHERE id=:postid', array(':postid'=>$post['id']))[0]['SUBSTRING_INDEX(title," ", 5)'];
							echo '<tr>
									<td>'.$post["id"].'</td>
									<td>'.$postTitle.'</td>
									<td>'.$post["author"].'</td>
									<td><a href="sponsored.php?edit=post&postid='.$post["id"].'">edit</a></td>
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