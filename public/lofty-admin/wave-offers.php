<?php
	include "header.php";
	include '../../app/Framework/Utilities/Upload.php';
	use App\Framework\Database\Database as DB;

	$message = "";

	if ($role == "lofty-sub-admin") {
		header("Location: index.php");
	}

	if (isset($_POST['apply']) && isset($_POST['checkbox'])) {
		$approval_ids = $_POST['checkbox'];
		if ($_POST['operation'] == "approve") {
			foreach ($approval_ids as $approval_id) {
				$user_id = DB::query('SELECT user_id FROM wave_offers WHERE id=:approval_id', array(':approval_id'=>$approval_id))[0]['user_id'];
				DB::query('UPDATE wave_offers SET status="active" WHERE user_id=:user_id AND id=:approval_id', array(':user_id'=>$user_id, ':approval_id'=>$approval_id));
			}
		}
		if ($_POST['operation'] == "pending") {
			foreach ($approval_ids as $approval_id) {
				$user_id = DB::query('SELECT user_id FROM wave_offers WHERE id=:approval_id', array(':approval_id'=>$approval_id))[0]['user_id'];
				DB::query('UPDATE wave_offers SET status="pending" WHERE user_id=:user_id AND id=:approval_id', array(':user_id'=>$user_id, ':approval_id'=>$approval_id));
			}
		}

		if ($_POST['operation'] == "delete") {
			foreach ($approval_ids as $approval_id) {
				$user_id = DB::query('SELECT user_id FROM wave_offers WHERE id=:approval_id', array(':approval_id'=>$approval_id))[0]['user_id'];
				DB::query('DELETE FROM wave_offers WHERE user_id=:user_id AND id=:approval_id', array(':user_id'=>$user_id, ':approval_id'=>$approval_id));
			}
		}

		echo "success";
	}

	if (isset($_GET['query'])) {
		$num_of_items = count(DB::query('SELECT id FROM wave_offers WHERE username=:query', array(':query'=>$_GET['query'])));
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

		$wave_offers = DB::query('SELECT * FROM wave_offers WHERE username=:query', array(':query'=>$_GET['query']));
	} else {
		$num_of_items = count(DB::query("SELECT ID FROM wave_offers"));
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

		$wave_offers = DB::query('SELECT * FROM wave_offers LIMIT '.$page_limit.'');
	}
?>
<div class="contest-page page">
	<h2>Wave offers</h2>

	<div class="header-section">
		<h6><?php echo count($wave_offers); ?> Items</h6>
		<form method="GET" action="wave-offers.php">
			<input type="text" name="query">
			<button type="submit" name="search">search</button>
		</form>
	</div>
<form method="POST" action="wave-offers.php">
	<div class="table-wrapper">
		<table>
			<thead>
				<tr>
					<th>
						<input class="check-all" type="checkbox">
					</th>
					<th>ID</th>
					<th>username</th>
					<th>offer</th>
					<th>status</th>
				</tr>
			</thead>

			<tbody>
				<?php
					foreach ($wave_offers as $wave_offer) {

						echo '<tr>
								<td>
									<input type="checkbox" class="selected-box" name="checkbox[]" value="'.$wave_offer["id"].'">
								</td>
								<td>'.$wave_offer["id"].'</td>
								<td>'.$wave_offer["username"].'</td>
								<td>'.$wave_offer["offer"].'</td>
								<td>'.$wave_offer["status"].'</td>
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
					<th>username</th>
					<th>offer</th>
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
					<a class="first-page" href="wave-offers.php?page_number=1">
						<span aria-hidden="true">«</span>
					</a>
					<a class="next-page" href="wave-offers.php?page_number=<?php echo $current_page-1; ?>">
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
					<a class="next-page" href="wave-offers.php?page_number=<?php echo $current_page+1; ?>">
						<span aria-hidden="true">›</span>
					</a>
					<a class="last-page" href="wave-offers.php?page_number=<?php echo $number_of_pages; ?>">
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

<?php
	include "footer.php";
?>