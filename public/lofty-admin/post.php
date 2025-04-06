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

		DB::query('INSERT INTO posts VALUES (null, :title, :content, :permalink, "none", :author, now(), "post", "uncategorised", "published", 1243)', array(':title'=>$_POST['title'], ':content'=>htmlspecialchars($filtered_content, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'), ':permalink'=>strtolower($permalink), ':author'=>$username));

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
			<form method="POST" action="post.php?action=create-post" enctype="multipart/form-data" id="post-form">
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
				header("Location: post.php");
			}

			$post = DB::query('SELECT * FROM posts WHERE id=:postid AND post_type="post"',array(':postid'=>$_GET['postid']))[0];
		?>
		<div class="post-form">
			<div class="response-box"><?php if($message != "") { echo $message; } ?></div>
			<h4>Edit post</h4>
			<form method="POST" action="post.php?edit=post&postid=<?php echo $_GET['postid']; ?>" enctype="multipart/form-data" id="post-form">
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

		$num_of_items = count(DB::query("SELECT * FROM posts WHERE post_type='post'"));
		$num_of_items_per_page = 15;

		$number_of_pages = ceil($num_of_items/$num_of_items_per_page);

		if (!isset($_GET['page_number'])) {
			$page = 1;
			$current_page = 1;
		} else {
			$page = $_GET['page_number'];
			$current_page = $_GET['page_number'];
		}

		$starting_limit_number = ($page-1)*$num_of_items_per_page;

		$page_limit = $starting_limit_number . " , " . $num_of_items_per_page;

		$posts = DB::query('SELECT id, author, title FROM posts WHERE post_type="post" ORDER BY id DESC LIMIT '.$page_limit.'');
	?>

	<div class="post-page page">
		<div class="page-header"><h2>Posts</h2> <a href="post.php?action=create-post">add new</a></div>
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
									<td>'.$post["title"].'</td>
									<td>'.$post["author"].'</td>
									<td><a href="post.php?edit=post&postid='.$post["id"].'">edit</a></td>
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

		<div class="table-nav-wrapper">
			<div class="tablenav-pages">
				<span class="displaying-num">
					<?php
						if ($num_of_items <= 1) {
							echo $num_of_items. " item ";
						} else {
							echo $num_of_items. " items ";
						}
					?>
				</span>
				<?php if($current_page == 1) { ?>
					<span class="tablenav-pages-navspan" aria-hidden="true">«</span>
					<span class="tablenav-pages-navspan" aria-hidden="true">‹</span>
				<?php } else { ?>
					<a class="first-page" href="post.php?page_number=1">
						<span aria-hidden="true">«</span>
					</a>
					<a class="next-page" href="post.php?page_number=<?php echo $current_page-1; ?>">
						<span aria-hidden="true">‹</span>
					</a>
				<?php }?>

				<span id="table-paging" class="paging-input">
					<span class="tablenav-paging-text"><?php echo $page; ?> of <span class="total-pages"><?php echo $number_of_pages; ?></span></span>
				</span>
				<?php if($current_page == $number_of_pages) { ?>
					<span class="tablenav-pages-navspan" aria-hidden="true">›</span>
					<span class="tablenav-pages-navspan" aria-hidden="true">»</span>
				<?php } else { ?>
					<a class="next-page" href="post.php?page_number=<?php echo $current_page+1; ?>">
						<span aria-hidden="true">›</span>
					</a>
					<a class="last-page" href="post.php?page_number=<?php echo $number_of_pages; ?>">
						<span aria-hidden="true">»</span>
					</a>
				<?php }?>
			</div>
		</div>
	</div>

<?php } ?>
<?php
	include "footer.php";
?>