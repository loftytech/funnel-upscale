<?php

	use App\Framework\Database\Database as DB;
	use App\Controllers\LogIn;
	use App\Services\Activity;


	$message = "";

	if (isset($data->postId) && DB::query('SELECT id FROM posts WHERE permalink=:permalink', array(':permalink'=>$data->postId))) {
		$post_id = DB::query('SELECT id FROM posts WHERE permalink=:permalink', array(':permalink'=>$data->postId))[0]['id'];
	
		$userId = Login::isLoggedIn();	
?>
<div class="single-page-wrapper">
	<div class="single-page">
	<?php
		$posts = DB::query('SELECT * FROM posts WHERE id=:postid  ORDER BY id DESC', array(':postid'=>$post_id));

		$post_content = "";
		foreach ($posts as $post) {
			$date = strtotime($post['date']);

			$content = "";

			if ($post['post_type'] == "sponsored") {
				$post_content = json_decode($post['content']);
				$content = $post_content->body;
			} else {
				$content = $post['content']; 
			}
	?>
		<article class="<?php if ($post['featured_image'] != "none") { echo 'has-thumbnail'; } else { echo 'no-thumbnail'; } ?> ">
			<div class="single-post-header">
				<div class="post-thumbnail">
					<?php if ($post['featured_image'] != "none") { ?>
						<img src="<?php echo env("APP_URL") . "/assets/files/img/" . $post['featured_image']; ?>" alt="featured image">
					<?php } ?>
				</div>

				<h2 class="post-title"><?php echo $post['title']; ?></h2>
				<div class="post-meta">
					<?php if($post['post_type'] != 'page'){ ?>
						<span class="site-author">Posted by Admin</span>
						<span class="entry-date"><i class="far fa-clock"></i> <?php echo date('jS M Y', $date) . ', ' . date('H:ia', $date); ?></span>
					<?php } ?>
				</div>
			</div>

				<div class="entry-content">
					<?php echo $content; ?>
					<div class="share-sp">
						<?php
							// if ($userId) {
								if ($post['post_type'] == "sponsored") { ?>
									<?php if ($post_content->youtube != "") { ?>
										<form class="share-form" method="POST" action="/sponsored/<?php echo $data->postId; ?>">
											<input type="text"  name="medium" value="youtube" hidden />
											<button type="submit" value="youtube"><i class="fa-brands fa-youtube"></i>Click here and like todays Star quest</button>
										</form>
									<?php } ?>
									<?php if ($post_content->tiktok != "") { ?>
										<form class="share-form" method="POST" action="/sponsored/<?php echo $data->postId; ?>">
											<input type="text" name="medium" value="tiktok" hidden />
											<button type="submit" value="tiktok"><i class="fa-brands fa-tiktok"></i> Click here and like todays Star quest</button>
										</form>
									<?php } ?>
									<?php if ($post_content->facebook != "") { ?>
										<form class="share-form" method="POST" action="/sponsored/<?php echo $data->postId; ?>">
											<input type="text" name="medium" value="facebook" hidden />
											<button type="submit" value="facebook"><i class="fa-brands fa-facebook"></i> Click here and like todays Star quest</button>
										</form>
									<?php } ?>
								<?php }
							// }
						?>
					</div>
				</div>

			</article>
		<?php } ?>
	</div>
</div>

<style>
	.share-sp {
		display: flex;
		flex-wrap: wrap;
		gap: 20px;
	}
	.share-form button {
		display: flex;
		align-items: center;
		gap: 10px;
		padding: 0px 20px;
		width: 100%;
		max-width: 340px;
		height: 50px;
		border-radius: 25px;
		color: #fff;
		color: #000;
		margin-top: 20px;
		border: none;
		font-size: 15px;
		font-weight: 500;
		cursor: pointer;
		background: #EEF1F6;
		box-shadow: 10px 10px 20px 0px rgba(87, 108, 144, 0.33), -10px -10px 30px 0px #FFF;
	}

	.share-form:first-of-type button {
		color: #c00;
	}

	
	.share-form:last-of-type button {
		color: #00c;
	}



	.single-page-wrapper {
		display: flex;
		justify-content: center;
		align-items: center;
		width: 100%;
		background-color: var(--dark-bg-color);
	}
	.single-page-wrapper .single-page {
		display: flex;
		justify-content: space-between;
		align-items: flex-start;
		flex-direction: column;
		width: 100%;
		max-width: 1080px;
	}
	.single-page article {
		padding: 15px;
		color: var(--light-text-color);
		flex: 1;
		width: 100%;
	}
	.single-page .post-thumbnail {
		position: relative;
		width: 100%;
		margin-bottom: 8px;
	}
	.single-page .post-thumbnail img {
		width: 100%;
	}
	.single-page article h2.post-title {
		font-size: 16px;
		font-weight: 600;
		color: var(--text-color);
		margin-bottom: 7px;
		text-transform: capitalize;
	}
	.single-page article .post-meta {
		font-size: 13px;
		margin-bottom: 10px;
		padding-bottom: 10px;
		border-bottom: 1px solid #eee;
	}
	.single-page article .entry-content {
		font-size: 14px;
		font-weight: 400;
		line-height: 20px;
	}
	.single-page .side-bar {
		width: 100%;
		padding: 15px;
	}
	.single-page .side-bar h3 {
		font-size: 16px;
		font-weight: 600;
		color: #5d5b5b;
		margin-bottom: 10px;
		text-transform: capitalize;
	}
	.single-page .side-bar ul li {
		display: flex;
		align-items: flex-start;
		margin-bottom: 15px;
	}
	.single-page .side-bar ul li a {
		display: block;
		font-size: 14px;
		font-weight: 400;
		color: #5d5b5b;
		margin-bottom: 8px;
	}
	.single-page .side-bar ul li span {
		display: block;
		color: #48A06B;
		font-size: 12px;
		font-weight: 400;
	}
	.single-page .side-bar .post-thumbnail {
		position: relative;
		width: 180px;
		margin-right: 10px;
	}
	.single-page .side-bar .post-thumbnail img {
		width: 100%;
	}
</style>
<?php } ?>