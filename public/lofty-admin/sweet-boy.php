<?php
	include "header.php";
	include '../../app/Framework/Utilities/Upload.php';
	include '../../app/Framework/Model/BaseModel.php';
	include '../../app/Models/UserModel.php';
	include '../../app/Models/AffiliateModel.php';
	include '../../app/Controllers/Controller.php';
	include '../../app/Controllers/UserController.php';
	include '../../app/Controllers/AffiliateController.php';


	use App\Controllers\UserController;
	use App\Framework\Database\Database as DB;
	use App\Models\AffiliateModel;
	use App\Models\ShareHolderModel;

	$message = "";

	if ($role == "lofty-sub-admin") {
		header("Location: index.php");
	}

	if (isset($_GET['query'])) {
		$num_of_items = DB::query('SELECT count(id) FROM attack_logs WHERE username=:query', array(':query'=>$_GET['query']))[0]["count(id)"];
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

		$search_pattern = "%" . $_GET['query'] . "%";

		$atack_logs = DB::query('SELECT * FROM attack_logs WHERE username LIKE :query', array(':query'=>$search_pattern));
	} else {
		$num_of_items = DB::query("SELECT count(id) FROM attack_logs")[0]["count(id)"];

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

		$atack_logs = DB::query('SELECT * FROM attack_logs LIMIT '.$page_limit.'');
	}

	if (isset($_POST['fix-pairs'])) {
		$AffiliateModel = new AffiliateModel();
		$ShareHolderModel = new ShareHolderModel();
		$shareAffiliates = $AffiliateModel->where('shares_balance', '<', 0)->get();
		
		foreach ($shareAffiliates as $shareAffiliate) {
			$new_wallet_balance = $shareAffiliate->wallet_balance - abs($shareAffiliate->shares_balance);
			$AffiliateModel->where('id', $shareAffiliate->id)->update([
				"wallet_balance"=> $new_wallet_balance,
				"shares_balance"=>0
			]);

			$ShareHolderModel->where('amount', "<", 0)->and('user_id', $shareAffiliate->user_id)->remove();
		}

		echo "validated " . count($shareAffiliates) . "invalid share wallet";
	}
?>
<div class="contest-page page">
	<h2>Attack logs</h2>



	<div class="header-section">
		<h6><?php echo count($atack_logs); ?> Items</h6>
		<form method="GET" action="sweet-boy.php">
			<input type="text" name="query">
			<button type="submit" name="search">search</button>
		</form>
	</div>
	<form method="POST" action="user-data.php">
		<div class="table-wrapper">
			<table>
				<thead>
					<tr>
						<th>
							<input class="check-all" type="checkbox">
						</th>
						<th>Id</th>
						<th>username</th>
						<th>Full name</th>
						<th>details</th>
					</tr>
				</thead>

				<tbody>
					<?php
						foreach ($atack_logs as $attack_log) {

							$user = new UserController($attack_log["user_id"] == 0 ? 1 : $attack_log["user_id"] );

							echo '<tr>
									<td>
										<input type="checkbox" class="selected-box" name="checkbox[]" value="'.$attack_log["id"].'">
									</td>
									<td class=\"column-columnname\">'.$attack_log["id"].'</td>
									<td>'. ($attack_log["user_id"] == 0 ? "Unauthenticated" : $user->username).'</td>
									<td>'. ($attack_log["user_id"] == 0 ? "Unauthenticated" : $user->first_name. ' '.$user->last_name).'</td>
									<td>'.$attack_log['details'].'</td>
								</tr>';
						}
					?>
				</tbody>
				<tfoot>
					<tr>
						<th>
							<input class="check-all-2" type="checkbox">
						</th>
						<th>Id</th>
						<th>username</th>
						<th>Full name</th>
						<th>details</th>
					</tr>
				</tfoot>
			</table>
		</div>

	<div class="tableform-nav">
		<div class="bulk-select">
			<select name="operation">
				<option value="no-action">Bulk action</option>
				<option value="export-data">export</option>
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
					<a class="first-page" href="sweet-boy.php?page_number=1">
						<span aria-hidden="true">«</span>
					</a>
					<a class="next-page" href="sweet-boy.php?page_number=<?php echo $current_page-1; ?>">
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
					<a class="next-page" href="sweet-boy.php?page_number=<?php echo $current_page+1; ?>">
						<span aria-hidden="true">›</span>
					</a>
					<a class="last-page" href="sweet-boy.php?page_number=<?php echo $number_of_pages; ?>">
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