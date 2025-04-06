<?php
	include "header.php";
	include '../../app/Framework/Model/BaseModel.php';
	include '../../app/Models/AffiliateModel.php';
	include '../../app/Models/UserModel.php';
	include '../../app/Controllers/Controller.php';
	include '../../app/Controllers/UserController.php';
	include '../../app/Models/EarningsLogModel.php';

	use App\Controllers\UserController;
	use App\Framework\Database\Database as DB;
	use App\Models\EarningsLogModel;
	use App\Services\EarningService;

	$message = "";

	if ($role == "lofty-sub-admin") {
		header("Location: index.php");
	}

	$withrawal_form_status = DB::query('SELECT option_value FROM options WHERE option_name="withrawal_form_status"')[0]['option_value'];
	$withdrawal_status = DB::query('SELECT * FROM options WHERE option_name="withdrawal_status"')[0]['option_value'];
	
if ($withrawal_form_status == "closed" && $withdrawal_status != "activities") {

	if (isset($_POST['apply'])) {
		$bulk_withdrawals = $_POST['checkbox'];
		if ($_POST['operation'] == "approve") {
			foreach ($bulk_withdrawals as $bulk_withdrawal) {
				$withdrawals_info = DB::query("SELECT * FROM wpzs_lf_all_withdrawals WHERE id = :withdrawal_id", array(':withdrawal_id'=>$bulk_withdrawal));
				$withdrawal_username = DB::query("SELECT username FROM wpzs_lf_all_withdrawals WHERE id = :withdrawal_id", array(':withdrawal_id'=>$bulk_withdrawal))[0]['username'];
				$approved_withdrawal = DB::query("SELECT * FROM wpzs_lf_approved_withdrawals WHERE username = :username", array(':username'=>$withdrawal_username));

				$approved_withdrawal_count = count($approved_withdrawal);

				$earnings_list = [];

				if ($approved_withdrawal_count == 0 ) {
					foreach ($withdrawals_info as $withdrawal_info) {
						$approved_total = $withdrawal_info['referrals'] + $withdrawal_info['activities'];

						$user = new UserController($withdrawal_info['userid']);
						
						$earningsLog = new EarningsLogModel();

						if ($withdrawal_info['type'] == "wallet") {
							if ($withdrawal_info['referrals'] <= $user->wallet_balance) {
								DB::query("INSERT INTO wpzs_lf_approved_withdrawals VALUES (null, :username, :firstname, :lastname, :account_number, :bank_tag, :approved_total, :referrals, :activities, 'Anchor', :type)", array(':username'=>$withdrawal_info['username'], ':firstname'=>$withdrawal_info['firstname'], ':lastname'=>$withdrawal_info['lastname'], ':account_number'=>$withdrawal_info['account_number'], ':bank_tag'=>$withdrawal_info['bank_tag'], ':approved_total'=>$approved_total, ':referrals'=>$withdrawal_info['referrals'], ':activities'=>$withdrawal_info['activities'], ":type"=>$withdrawal_info['type']));
								DB::query("INSERT INTO withdrawal_history VALUES (null, :username, :firstname, :lastname, :account_number, :bank_tag, :approved_total, :referrals, :activities, 'Anchor')", array(':username'=>$withdrawal_info['username'], ':firstname'=>$withdrawal_info['firstname'], ':lastname'=>$withdrawal_info['lastname'], ':account_number'=>$withdrawal_info['account_number'], ':bank_tag'=>$withdrawal_info['bank_tag'], ':approved_total'=>$approved_total, ':referrals'=>$withdrawal_info['referrals'], ':activities'=>$withdrawal_info['activities']));
	
								DB::query("UPDATE affiliates SET wallet_balance = wallet_balance - :referrals, points_balance = points_balance -:activities WHERE user_id=:get_user_id", array(':referrals'=>$withdrawal_info['referrals'], ':get_user_id'=>$user->user_id, ':activities'=>$withdrawal_info['activities']));
	
								array_push($earnings_list, 
									[
										'id'=>null,
										'user_id'=>$user->user_id,
										'description'=>'Approved withdrawal of $' . round($withdrawal_info['referrals'] / 1000, 2),
										'type'=>'debit'
									]
								);
								DB::query("DELETE FROM wpzs_lf_all_withdrawals WHERE username = :username", array(':username'=>$withdrawal_info['username']));
	
								echo "success!";
							} else {
								echo "Invalid!";
							}
						} else {
							if ($withdrawal_info['referrals'] <= $user->referral_balance) {
								DB::query("INSERT INTO wpzs_lf_approved_withdrawals VALUES (null, :username, :firstname, :lastname, :account_number, :bank_tag, :approved_total, :referrals, :activities, 'Anchor',:type)", array(':username'=>$withdrawal_info['username'], ':firstname'=>$withdrawal_info['firstname'], ':lastname'=>$withdrawal_info['lastname'], ':account_number'=>$withdrawal_info['account_number'], ':bank_tag'=>$withdrawal_info['bank_tag'], ':approved_total'=>$approved_total, ':referrals'=>$withdrawal_info['referrals'], ':activities'=>$withdrawal_info['activities'], ":type"=>$withdrawal_info['type']));
								DB::query("INSERT INTO withdrawal_history VALUES (null, :username, :firstname, :lastname, :account_number, :bank_tag, :approved_total, :referrals, :activities, 'Anchor')", array(':username'=>$withdrawal_info['username'], ':firstname'=>$withdrawal_info['firstname'], ':lastname'=>$withdrawal_info['lastname'], ':account_number'=>$withdrawal_info['account_number'], ':bank_tag'=>$withdrawal_info['bank_tag'], ':approved_total'=>$approved_total, ':referrals'=>$withdrawal_info['referrals'], ':activities'=>$withdrawal_info['activities']));
	
								DB::query("UPDATE affiliates SET referral_balance = referral_balance - :referrals, points_balance = points_balance -:activities WHERE user_id=:get_user_id", array(':referrals'=>$withdrawal_info['referrals'], ':get_user_id'=>$user->user_id, ':activities'=>$withdrawal_info['activities']));

								array_push($earnings_list, 
									[
										'id'=>null,
										'user_id'=>$user->user_id,
										'description'=>'Approved withdrawal of $' . round($withdrawal_info['referrals'] / $user->rate, 2),
										'type'=>'debit'
									]
								);
	
								DB::query("DELETE FROM wpzs_lf_all_withdrawals WHERE username = :username", array(':username'=>$withdrawal_info['username']));
	
								echo "success!";
							} else {
								echo "Invalid!";
							}
						}
					}
				} else {
					echo "Duplicate request detected!";
				}
			}
			
			EarningService::addWithdrawalEarnings($earnings_list);
		}

		if ($_POST['operation'] == "delete") {
			foreach ($bulk_withdrawals as $bulk_withdrawal) {
				DB::query("DELETE FROM wpzs_lf_all_withdrawals WHERE id = :bulk_withdrawal", array(':bulk_withdrawal'=>$bulk_withdrawal));
			}
		}
	}
?>
<?php

		if (isset($_GET['query'])) {
			$num_of_withdrawals = DB::query('SELECT count(id) FROM wpzs_lf_all_withdrawals WHERE username=:query', array(':query'=>$_GET['query']))[0]["count(id)"];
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

			$withdrawals = DB::query('SELECT * FROM wpzs_lf_all_withdrawals WHERE username LIKE :query', array(':query'=>$search_pattern));
		} else {
			$num_of_withdrawals = count(DB::query("SELECT * FROM wpzs_lf_all_withdrawals"));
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
			$withdrawals = DB::query('SELECT * FROM wpzs_lf_all_withdrawals LIMIT '.$page_limit.'');
		}
	

?>

<div class="withdrawal-page page">
	<div class="page-header"><h2>Withdrawal</h2></div>

	<div class="header-section">
		<h6><?php echo count($withdrawals); ?> Items <a href="approved-withdrawals.php"> approved </a></h6>
		<form method="GET" action="withdrawal.php">
			<input type="text" name="query">
			<button type="submit" name="search">search</button>
		</form>
	</div>
<form method="POST" action="">
	<div class="table-wrapper">
		<table>
			<thead>
				<tr>
					<th>
						<input class="check-all" type="checkbox">
					</th>
					<th>ID</th>
					<th>Referal ID</th>
					<th>Username</th>
					<th>Full name</th>
					<th>Applied Referrals</th>
					<th>Applied Activities</th>
					<th>Total</th>
					<th>Current referrals</th>
					<th>Current Activities</th>
					<th>Type</th>
					<th>Action</th>
				</tr>
			</thead>

			<tbody>
				<?php
					foreach ($withdrawals as $withdrawal) {
					$int_referrals = intval($withdrawal["referrals"]);
					$int_activities = intval($withdrawal["activities"]);

					$total_earnings = $int_referrals + $int_activities;

					$user = new UserController($withdrawal['userid']);
						echo '<tr>
								<td>
									<input type="checkbox" class="selected-box" name="checkbox[]" value="'.$withdrawal["id"].'">
								</td>
								<td class=\"column-columnname\">'.$withdrawal['id'].'</td>
								<td>'.$withdrawal["affiliate_id"].'</td>
								<td>'.$withdrawal["username"].'</td>
								<td>'.$user->first_name. ' ' . $user->last_name . '</td>
								<td>₦'.$withdrawal["referrals"].'</td>
								<td>₦'.$withdrawal["activities"].'</td>
								<td>₦'.$total_earnings.'</td>
								<td>₦'.$withdrawal["referral_balance"].'</td>
								<td>₦'.$withdrawal["activites_balance"].'</td>
								<td>'.$withdrawal["type"].'</td>
								<td><a href="#">Edit</a></td>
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
					<th>Referal ID</th>
					<th>Username</th>
					<th>Full name</th>
					<th>Applied Referrals</th>
					<th>Applied Activities</th>
					<th>Total</th>
					<th>Current referrals</th>
					<th>Current Activities</th>
					<th>Type</th>
					<th>Action</th>
				</tr>
			</tfoot>
		</table>
	</div>

	<div class="tableform-nav">
		<div class="bulk-select">
			<select name="operation">
				<option value="approve">approve</option>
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
					<a class="first-page" href="withdrawal.php?page_number=1">
						<span aria-hidden="true">«</span>
					</a>
					<a class="next-page" href="withdrawal.php?page_number=<?php echo $current_page-1; ?>">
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
					<a class="next-page" href="withdrawal.php?page_number=<?php echo $current_page+1; ?>">
						<span aria-hidden="true">›</span>
					</a>
					<a class="last-page" href="withdrawal.php?page_number=<?php echo $number_of_pages; ?>">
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