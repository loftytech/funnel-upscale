<?php
	include "header.php";

	use App\Framework\Database\Database as DB;

	$message = "";

	$withrawal_form_status = DB::query('SELECT option_value FROM options WHERE option_name="withrawal_form_status"')[0]['option_value'];
	$withdrawal_status = DB::query('SELECT * FROM options WHERE option_name="withdrawal_status"')[0]['option_value'];

if ($withrawal_form_status == "closed" && $withdrawal_status == "activities") {

?>

<?php
	if (isset($_GET['query'])) {
		$num_of_withdrawals = DB::query('SELECT count(id) FROM approved_activity_withdrawals WHERE username=:query', array(':query'=>$_GET['query']))[0]["count(id)"];
		$num_of_withdrawals_per_page = 100;

		$number_of_pages = ceil($num_of_withdrawals/$num_of_withdrawals_per_page);

		if (!isset($_GET['page_number'])) {
			$page = 1;
			$current_page = 1;
		} else {
			$page = $_GET['page_number'];
			$current_page = $_GET['page_number'];
		}

		$starting_limit_number = ($page-1)*$num_of_withdrawals_per_page;
		$page_limit = $starting_limit_number . " , " . $num_of_withdrawals_per_page;
		$search_pattern = "%" . $_GET['query'] . "%";

		$withdrawals = DB::query('SELECT * FROM approved_activity_withdrawals WHERE username LIKE :query', array(':query'=>$search_pattern));
	} else {
		$num_of_withdrawals = count(DB::query("SELECT * FROM approved_activity_withdrawals"));
		$num_of_withdrawals_per_page = 100;

		$number_of_pages = ceil($num_of_withdrawals/$num_of_withdrawals_per_page);

		if (!isset($_GET['page_number'])) {
			$page = 1;
			$current_page = 1;
		} else {
			$page = $_GET['page_number'];
			$current_page = $_GET['page_number'];
		}

		$starting_limit_number = ($page-1)*$num_of_withdrawals_per_page;

		$page_limit = $starting_limit_number . " , " . $num_of_withdrawals_per_page;
		$withdrawals = DB::query('SELECT * FROM approved_activity_withdrawals LIMIT '.$page_limit.''); 
	}
?>

<div class="withdrawal-page page <?php if ($withdrawal_status == "activities") { echo "activities-withdrawal"; } ?>">
	<div class="page-header"><h2>Approved Withdrawal ~ <?php echo $withdrawal_status; ?></h2></div>

	<div class="header-section">
		<h6><?php echo count($withdrawals); ?> Items</h6>
		<form method="GET" action="approved-activity-withdrawals.php">
			<input type="text" name="query">
			<button type="submit" name="search">search</button>
		</form>
	</div>
<form method="POST" action="export-withdrawals.php">
	<div class="table-wrapper">
		<table>
			<thead>
				<tr>
					<th>
						<input class="check-all" type="checkbox">
					</th>
					<th>ID</th>
					<th>Username</th>
					<th>Referrals</th>
					<th>Activities</th>
					<th>Amount</th>
				</tr>
			</thead>

			<tbody>
				<?php
					foreach ($withdrawals as $withdrawal) {

						echo '<tr>
								<td>
									<input type="checkbox" class="selected-box" name="checkbox[]" value="'.$withdrawal["id"].'">
								</td>
								<td class=\"column-columnname\">'.$withdrawal['id'].'</td>
								<td>'.$withdrawal["username"].'</td>
								<td>₦'.$withdrawal["referrals"].'</td>
								<td>₦'.$withdrawal["activities"].'</td>
								<td>₦'.$withdrawal['amount'].'</td>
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
					<th>Username</th>
					<th>Referrals</th>
					<th>Activities</th>
					<th>Amount</th>
				</tr>
			</tfoot>
		</table>
	</div>

	<div class="tableform-nav">
		<div class="bulk-select">
			<select name="operation">
				<option value="export">export to csv</option>
				<option value="export-excel">export to excel</option>
				<option value="refund">refund</option>
				<option value="delete">delete</option>
			</select>
			<button class="button" type="submit" name="apply">Apply</button>
		</div>

		<div class="table-nav-wrapper">
			<div class="tablenav-pages">
				<span class="displaying-num">
					<?php
						if ($num_of_withdrawals <= 1) {
							echo $num_of_withdrawals. " item ";
						} else {
							echo $num_of_withdrawals. " items ";
						}
					?>
				</span>
				<?php if($current_page == 1) { ?>
					<span class="tablenav-pages-navspan" aria-hidden="true">«</span>
					<span class="tablenav-pages-navspan" aria-hidden="true">‹</span>
				<?php } else { ?>
					<a class="first-page" href="approved-activity-withdrawals.php?page_number=1">
						<span aria-hidden="true">«</span>
					</a>
					<a class="next-page" href="approved-activity-withdrawals.php?page_number=<?php echo $current_page-1; ?>">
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
					<a class="next-page" href="approved-activity-withdrawals.php?page_number=<?php echo $current_page+1; ?>">
						<span aria-hidden="true">›</span>
					</a>
					<a class="last-page" href="approved-activity-withdrawals.php?page_number=<?php echo $number_of_pages; ?>">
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

}

	include "footer.php";
?>