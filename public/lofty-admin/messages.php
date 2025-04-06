<?php

ini_set('display_errors', 'On');
ini_set('display_startup_errors', 'On');
error_reporting(E_ALL);

	include "header.php";

	use App\Controllers\UserController;
	use App\Framework\Database\Database as DB;
	use App\Models\AffiliateModel;
	use App\Models\Message;
	use App\Models\MessageQueue;
	use App\Models\UserModel;

	$message = "";
	$Message = new Message();
	$User = new UserModel();
	$Affiliate = new AffiliateModel();

	$MessageQueue = new MessageQueue();

	if ($role == "lofty-sub-admin") {
		header("Location: index.php");
	}

	if (isset($_POST["send-message"])) {
		if ($_POST["message-type"] != "none") {
			if ($_POST["message-type"] == "all-users") {
				// $users = $User->get("id");

				$messageList = [];

				$last_user = $User->order()->first();
				$MessageQueue->create([
					"id"=> null,
					"from_user"=> $userid,
					"title"=> "",
					"body"=> $_POST["message-body"],
					"current_id"=> 0,
					"last_id"=>$last_user->id,
					"status"=> "queued"
				]);

				// foreach ($users as $user) {
				// 	array_push($messageList, [
				// 		"id"=> null,
				// 		"from_user"=> $userid,
				// 		"to_user"=> $user->id,
				// 		"title"=> "",
				// 		"body"=> $_POST["message-body"],
				// 		"status"=> "sent",
				// 		"message_id"=>1
				// 	]);
				// }

				echo "Messages sent successfully";
			}

			if ($_POST["message-type"] == "selected-users") {

				if (trim($_POST['selected-usernames']) == "") {
					echo "Please enter usernames";
					exit;
				}

				$usernames = explode(",", $_POST['selected-usernames']);

				$messageList = [];

				$MessageQueue->create([
					"id"=> null,
					"from_user"=> $userid,
					"title"=> "",
					"body"=> $_POST["message-body"],
					"current_id"=> 0,
					"last_id"=>"1",
					"status"=> "sent"
				]);

				$messageQueue = $MessageQueue->order()->first();
				foreach ($usernames as $username) {
					$user = $User->where("username", $username)->first();
					if ($user) {
						array_push($messageList, [
							"id"=> null,
							"from_user"=> $userid,
							"to_user"=> $user->id,
							"title"=> "",
							"body"=> $_POST["message-body"],
							"status"=> "sent",
							"message_id"=>$messageQueue->id
						]);
					}
				}

				$Message->insertMany($messageList);
				echo "Messages sent successfully";
			}
		} else {
			echo "Please select message recepient";
			exit;
		}
	}

	if (isset($_GET['query'])) {
		$num_of_items = count(DB::query('SELECT id FROM messages WHERE body LIKE :query', array(':query'=>"%".$_GET['query']."%")));
		$num_of_items_per_page = 20;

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
		
		$messages = $Message->where("body", " LIKE ", "%".$_GET['query']."%")->limit($page_limit)->order()->get();

		
	} else {
		$num_of_items = $Message->count();
		$num_of_items_per_page = 20;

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

		$messages = $Message->limit($page_limit)->order()->get();

	}
?>
<div class="page">
	<h2>Messages</h2>

	<div class="header-section">
		<h6><?php echo count((array) $messages); ?> Items</h6>
		<form method="GET" action="messages.php">
			<input type="text" name="query" placeholder="search...">
			<button type="submit" name="search">search</button>
		</form>
	</div>
<form method="POST" action="messages.php" autocomplete="off">
	<div class="fund-games">
		<select class="message-type" name="message-type" id="">
			<option value="none">-- select --</option>
			<option value="all-users">All users</option>
			<option value="selected-users">Selected users</option>
		</select>
		<input type="search" class="selected-usernames" autocomplete="off" aria-autocomplete="none" name="selected-usernames" placeholder="Enter usernames separated by comma (,)">
		<textarea name="message-body" placeholder="Enter message"></textarea>
		<button type="submit" name="send-message">Send message</button>
	</div>

	<style>
		.fund-games {
			display: flex;
			flex-direction: column;
			gap: 10px;
			width: 100%;
			max-width: 320px;
		}

		.selected-usernames {
			display: none;
		}

		.fund-games input, .fund-games select, .fund-games textarea {
			width: 100%;
			height: 40px;
			border-radius: 8px;
			padding: 0px 10px;
			border: 1px solid #ccc;
		}

		.fund-games textarea {
			height: 200px;
			padding: 10px;
			font-size: 13px;
		}

		.fund-games button {
			width: 100%;
			height: 40px;
			border-radius: 8px;
			padding: 0px 10px;
			border: none;
			text-transform: capitalize;
			margin-bottom: 20px;
		}

		.result-section {
			border: 1px dashed #5d5b5b;
			padding: 20px;
			border-radius: 8px;
		}
		.result-section h5 {
			margin-bottom: 20px;
		}
		.result-section .input-row {
			display: flex;
			flex-direction: row-reverse;
			gap: 10px;
			margin-bottom: 8px;
			justify-content: flex-end;
			align-items: center;
		}
		.result-section .input-row span {
			font-size: 14px;
			color: #222;
		}
		.result-section .input-row input {
			width: 20px;
			height: 20px;
		}
	</style>
	<div class="table-wrapper">
		<table>
			<thead>
				<tr>
					<th>
						<input class="check-all" type="checkbox">
					</th>
					<th>ID</th>
					<th>user id</th>
					<th>username</th>
					<th>body</th>
					<th>status</th>
				</tr>
			</thead>

			<tbody>
				<?php
					foreach ($messages as $message) {

						$user = new UserController($message->to_user);

						echo '<tr>
								<td>
									<input type="checkbox" class="selected-box" name="checkbox[]" value="'.$message->id.'">
								</td>
								<td>'.$message->id.'</td>
								<td>'.$message?->to_user.'</td>
								<td>'.$user->username.'</td>
								<td>'.$message->body.'</td>
								<td>'.$message->status.'</td>
							</tr>';
					}
				?>
			</tbody>
			<tfoot>
				<tr>
					<th>
						<input class="check-all-2" type="checkbox">
					</th>
					<th>ID</th>
					<th>user id</th>
					<th>username</th>
					<th>body</th>
					<th>status</th>
				</tr>
			</tfoot>
		</table>
	</div>

	<div class="tableform-nav">
		<div class="bulk-select">
			<select name="operation">
				<option value="no-action">Bulk action</option>
				<option value="approve">Approve</option>
				<option value="pending">Pending</option>
				<option value="delete">Delete</option>
			</select>
			<button class="button" type="submit" name="apply">Apply</button>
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
					<a class="first-page" href="messages.php?page_number=1">
						<span aria-hidden="true">«</span>
					</a>
					<a class="next-page" href="messages.php?page_number=<?php echo $current_page-1; ?>">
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
					<a class="next-page" href="messages.php?page_number=<?php echo $current_page+1; ?>">
						<span aria-hidden="true">›</span>
					</a>
					<a class="last-page" href="messages.php?page_number=<?php echo $number_of_pages; ?>">
						<span aria-hidden="true">»</span>
					</a>
				<?php }?>
			</div>
		</div>
	</div>
</form>
</div>
<script type="text/javascript">

	let checkedBOX = false;
	let items = document.getElementsByName('checkbox[]');

	let selectAll = document.querySelector('.check-all');
	let selectAll2 = document.querySelector('.check-all-2');

	selectAll.addEventListener('click', function() {
		if (checkedBOX == false) {
	        for (let i = 0; i < items.length; i++) {
	            if (items[i].type == 'checkbox')
	                items[i].checked = true;
	        }
	        checkedBOX = true;
		} else {
	        for (let i = 0; i < items.length; i++) {
	            if (items[i].type == 'checkbox')
	                items[i].checked = false;
	        }
	        checkedBOX = false;
		}
	});

	selectAll2.addEventListener('click', function() {
		if (checkedBOX == false) {
	        for (let i = 0; i < items.length; i++) {
	            if (items[i].type == 'checkbox')
	                items[i].checked = true;
	        }
	        checkedBOX = true;
		} else {
	        for (let i = 0; i < items.length; i++) {
	            if (items[i].type == 'checkbox')
	                items[i].checked = false;
	        }
	        checkedBOX = false;
		}
	});
</script>

<script>
	let messageType = document.querySelector(".message-type")
	let selectedUserNames = document.querySelector(".selected-usernames")

	messageType.addEventListener('change', () => {
		if (messageType.value == "all-users") {
			selectedUserNames.style.display = "none"
		} else {
			selectedUserNames.style.display = "block"
		}
	})
</script>

<?php
	include "footer.php";
?>