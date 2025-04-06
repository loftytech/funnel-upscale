<?php
	include "header.php";
	include '../../app/Framework/Utilities/Upload.php';
	include '../../app/Framework/Model/BaseModel.php';
	include '../../app/Models/SquidGame.php';

	use App\Models\SquidGame;

	$message = "";

	if ($role == "lofty-sub-admin") {
		header("Location: index.php");
	}

	if (isset($_POST['publish'])) {
		$SquidGame = new SquidGame();

		$SquidGame->create([
			"id"=>null,
			"name"=>$_POST['title'],
			"description"=>$_POST['description'],
			"link"=>$_POST['link']
		]);

		// $imgType = "fearured_image";
		// Upload::uploadProfileImg($permalink, $imgType);
		$message = "<div class='msg-wrapper'><span class='msg-success'>Squid Game published successfully!</span></div>";
	}
?>

<?php
	if (isset($_GET['action']) == "create-post") { ?>
		<div class="post-form">
			<div class="response-box"><?php if($message != "") { echo $message; } ?></div>
			<h4>Add new squid game</h4>
			<form method="POST" action="squid-game.php?action=create-post" enctype="multipart/form-data" id="post-form">
				
				<b style="color: #5d5b5b; font-size: 13px; margin-bottom: 6px;">Title</b>
				<p class="post-title"><input type="text" name="title" placeholder="Title"></p>
				<b style="color: #5d5b5b; font-size: 13px; margin-bottom: 6px;">Link</b>
				<p class="post-title"><input type="text" name="link" placeholder="Link"></p>
			
				<b style="color: #5d5b5b; font-size: 13px; margin-bottom: 6px;">Description</b>	
				<p class="post-title">
					<textarea name="description" id="" placeholder="Enter description" cols="30" rows="10"></textarea>
				</p>
				<p class="post-publish"><button type="submit" onclick="" name="publish">Publish</button></p>
			</form>
			<script src="ckeditor/ckeditor.js"></script>
			<script>
				CKEDITOR.replace('description');
			</script>
		</div>
	<?php } elseif (isset($_GET['edit']) == "share") {
			$SquidGame = new SquidGame();
			if (isset($_POST['update'])) {
				$old_share = $SquidGame->findById((int) $_GET['game-id']);
				$SquidGame->where('id', (int) $_GET['game-id'])
				->update([
					"name"=>$_POST['title'],
					"description"=>$_POST['description'],
					"link"=>$_POST['link']
				]);

				$message = "<div class='msg-wrapper'><span class='msg-success'>Squid Game updated successfully!</span></div>";
			}
			if (isset($_POST['delete'])) {
				$SquidGame->where('id', (int) $_GET['game-id'])->remove();
				header("Location: squid-game.php");
			}

			$share = $SquidGame->findById((int) $_GET['game-id']);

		?>
		<div class="post-form">
			<div class="response-box"><?php if($message != "") { echo $message; } ?></div>
			<h4>Edit Squid Game</h4>
			<form method="POST" action="squid-game.php?edit=squid-game&game-id=<?php echo $_GET['game-id']; ?>" enctype="multipart/form-data" id="post-form">
				<b style="color: #5d5b5b; font-size: 13px; margin-bottom: 6px;">Title</b>
				<p class="post-title"><input type="text" name="title" placeholder="Title" value="<?php echo $share->name; ?>" /></p>
				<b style="color: #5d5b5b; font-size: 13px; margin-bottom: 6px;">Link</b>
				<p class="post-title"><input type="text" name="link" placeholder="Link" value="<?php echo $share->link; ?>"></p>
				<b style="color: #5d5b5b; font-size: 13px; margin-bottom: 6px;">Description</b>	
				<p class="post-title">
					<textarea name="description" id="" placeholder="Enter description" cols="30" rows="10"><?php echo $share->description; ?></textarea>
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
			</form>
			<script src="ckeditor/ckeditor.js"></script>
			<script>
				CKEDITOR.replace('description');
			</script>
		</div>
	<?php } else {
		$SquidGame = new SquidGame();
		$shares = $SquidGame->all();
	?>

	<div class="post-page page">
		<div class="page-header"><h2>Shares</h2> <a href="squid-game.php?action=create-post">add new</a></div>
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
						foreach ($shares as $share) {

							echo '<tr>
									<td>'.$share->id.'</td>
									<td>'.$share->name.'</td>
									<td><a href="squid-game.php?edit=share&game-id='.$share->id.'">edit</a></td>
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