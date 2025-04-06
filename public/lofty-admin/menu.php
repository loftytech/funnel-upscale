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
		$sub_permalink = explode(" ", $_POST['title']);
		$permalink = implode("-", $sub_permalink);
		DB::query('INSERT INTO posts VALUES (null, :title, :content, :permalink, "none", :author, now(), "menu", "menu", "published", 0)', array(':title'=>$_POST['title'], ':content'=>$_POST['content'], ':permalink'=>$permalink, ':author'=>$username));

		$imgType = "fearured_image";
		Upload::uploadProfileImg($permalink, $imgType);
		$message = "<div class='msg-wrapper'><span class='msg-success'>Post published successfully!</span></div>";
	}
?>

<?php
	if (isset($_GET['action']) == "create-post") { ?>
		<div class="post-form">
			<div class="response-box"><?php if($message != "") { echo $message; } ?></div>
			<h4>Add new post</h4>
			<form method="POST" action="menu.php?action=create-post" enctype="multipart/form-data" id="post-form">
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
				DB::query('UPDATE posts SET title=:title, content=:content, permalink=:permalink WHERE id=:postid', array(':title'=>$_POST['title'], ':content'=>$_POST['content'], ':permalink'=>$permalink, ':postid'=>$_GET['postid']));

				$imgType = "fearured_image_update";
				Upload::uploadProfileImg($_GET['postid'], $imgType);

				$message = "<div class='msg-wrapper'><span class='msg-success'>Post updated successfully!</span></div>";
			}
			if (isset($_POST['delete'])) {
				DB::query('DELETE FROM posts WHERE id=:postid', array(':postid'=>$_GET['postid']));
				header("Location: menu.php");
			}

			$post = DB::query('SELECT * FROM posts WHERE id=:postid AND post_type="menu"',array(':postid'=>$_GET['postid']))[0];
		?>
		<div class="post-form">
			<div class="response-box"><?php if($message != "") { echo $message; } ?></div>
			<h4>Edit post</h4>
			<form method="POST" action="menu.php?edit=post&postid=<?php echo $_GET['postid']; ?>" enctype="multipart/form-data" id="post-form">
				<?php include 'editor.php'; ?>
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
		$posts = DB::query('SELECT id, content, title FROM posts WHERE post_type="menu" ORDER BY id DESC LIMIT 10');
	?>

	<div class="post-page page">
		<div class="page-header"><h2>Menu</h2> <a href="menu.php?action=create-post">add new</a></div>
		<div class="table-wrapper">
			<table>
				<thead>
					<tr>
						<th>ID</th>
						<th>Title</th>
						<th>Items</th>
						<th>Action</th>
					</tr>
				</thead>

				<tbody>
					<?php
						foreach ($posts as $post) {
							echo '<tr>
									<td>'.$post["id"].'</td>
									<td>'.$post['title'].'</td>
									<td>'.$post["content"].'</td>
									<td><a href="menu.php?edit=post&postid='.$post["id"].'">edit</a></td>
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