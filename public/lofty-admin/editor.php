<?php
	$from_coupon = false;
	if (!isset($_GET['from_coupon'])) {
		if (isset($_GET['edit'])) {
			$editor_content = $post['content'];
			$editor_title = $post['title'];
			$featured_image = $post['featured_image'];
		} else {
			$editor_content = "";
			$editor_title = "";
			$featured_image = "";
		}
	} else {
		$from_coupon = true;
		if (isset($_GET['edit'])) {
			$editor_content = $coupon_vendor?->contact;
			$featured_image = $coupon_vendor?->profile_img;
		}
	}
if (!$from_coupon) { ?>
		<p class="post-title"><input type="text" name="title" placeholder="Add title" value="<?php echo $editor_title; ?>"></p>
<?php } ?>

	<?php if (isset($_GET['edit'])) { ?>
		<p><textarea id="textarea" type="text" name="content"><?php echo $editor_content; ?></textarea></p>
		<p class="post-publish post-publish-edit"><button type="submit" name="delete">delete</button><button onclick="formSubmit()" type="submit" name="update">Update</button></p>
	<?php } else { ?>
		<p><textarea id="textarea" type="text" name="content"></textarea></p>
		<p class="post-publish"><button type="submit" onclick="formSubmit()" name="publish">Publish</button></p>
	<?php } ?>

	<div class="featured-image">
		<p class="image-file"><input id="featured-img" type="file" onchange="preview_image(event)" name="avatar"></p>
		<label for="featured-img">Featured image</label>
		<?php if (isset($_GET['edit'])) { ?>
			<img src="<?php if ($featured_image != 'none') { echo '../assets/files/img/' . $featured_image; } ?>" id="image-preview">
		<?php } else { ?>
			<img src="" id="image-preview">
		<?php } ?>
	</div>
</div>
<script>
	function formSubmit() {
		document.getElementById("post-form").submit();
	}
</script>

<script src="ckeditor/ckeditor.js"></script>
<script>
	CKEDITOR.replace('content');
</script>