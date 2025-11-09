<?php
	include "header.php";

	use App\Framework\Database\Database as DB;
use App\Models\Account;
use App\Models\Order;
use App\Models\PurchasedAccount;

?>

<?php if ($role != "lofty-sub-admin") { ?>
<div class="index-page">
	<h1>Dashboard</h1>
	<div class="at-a-glance">
		<h4>At a Glance</h4>
		<div class="items">
			<?php
				$Account = new Account();
				$PurchasedAccount = new PurchasedAccount();
				$Order = new Order();

				$member_count = DB::query('SELECT count(id) FROM users')[0]["count(id)"];
				$affiliates_count = DB::query('SELECT count(id) FROM affiliates')[0]["count(id)"];
				$accounts = $Account->all();
				$num_acounts = 0;
				foreach($accounts as $account) {
					$num_acounts = $num_acounts + $account->stock;
				}
				$sold_accts = $PurchasedAccount->all();
				$num_sold_accts = 0;

				foreach($sold_accts as $sold_acct) {
					$num_sold_accts = $num_sold_accts + $sold_acct->num_acct;
				}

				$all_orders = $Order->count();
				$pending_orders = $Order->where('status', 'pending')->count();
				$paid_orders = $Order->where('status', 'paid]')->count();

				$today_orders = DB::query('SELECT count(*) FROM orders WHERE date_created >= now() - INTERVAL 1 DAY')[0]["count(*)"];

				$posts = DB::query('SELECT count(id) FROM posts WHERE post_type="post"')[0]["count(id)"];
			?>
			<span><?php if ($member_count < 1) { echo $member_count . " member"; } else { echo $member_count . " members"; } ?></span>
			<span><?php echo $num_acounts . " accounts"; ?></span>
			<span> <?php echo $num_sold_accts . " sold accounts"; ?></span>
			<span> <?php echo $all_orders . " orders"; ?></span>
			<span> <?php echo $pending_orders . " pending orders"; ?></span>
			<span> <?php echo $paid_orders . " paid orders"; ?></span>
			<span> <?php echo $today_orders . " today's orders"; ?></span>
		</div>
	</div>

	<div class="stats">
		<div class="registration-stats">
			<h4>Affiliate Statistics (Top 50)</h4>
			<div class="stats-head"><span>Affiliate</span><span>Earnings (total)</span></div>
			<?php
			
				if ($role == "lofty-super-admin") {
					$top_affiliates = DB::query('SELECT user_id, referral_balance FROM affiliates ORDER BY referral_balance DESC LIMIT 50');
				} else {
					$top_affiliates = DB::query('SELECT user_id, referral_balance FROM affiliates WHERE user_id > 1 ORDER BY referral_balance DESC LIMIT 50');
				}


				foreach ($top_affiliates as $top_affiliate) {
					$username = DB::query('SELECT username FROM users WHERE id=:user_id', array(':user_id'=>$top_affiliate['user_id']))[0]['username'];

					 echo "<div class='items'><span>".$username."</span><span class='right'>₦".intval($top_affiliate['referral_balance'])."</span></div>";
				}
				unset($top_affiliates);
			?>
		</div>

		<div class="registration-stats">
			<h4>Activities Statistics (Top 50)</h4>
			<div class="stats-head"><span>Affiliate</span><span>Earnings (activities)</span></div>
			<?php
				if ($role == "lofty-super-admin") {
					$activitie_earnings = DB::query('SELECT user_id, points_balance FROM affiliates ORDER BY points_balance DESC LIMIT 50');
				} else {
					$activitie_earnings = DB::query('SELECT user_id, points_balance FROM affiliates WHERE user_id > 1 ORDER BY points_balance DESC LIMIT 50');
				}

				foreach ($activitie_earnings as $activitie_earning) {
					$activity_earner = DB::query('SELECT username FROM users WHERE id=:user_id', array(':user_id'=>$activitie_earning['user_id']))[0]['username'];

					echo "<div class='items'><span>".$activity_earner."</span><span class='right'>₦".$activitie_earning['points_balance']."</span></div>";
				}
				unset($activitie_earnings);
			?>
		</div>


	</div>
</div>

	<?php

		$message = "";

		if (isset($_POST['flush']) && $role == "lofty-super-admin") {
			
			$flush_count = count(DB::query('SELECT id FROM activity_logs WHERE log_date NOT IN (:log_date) LIMIT 70000', array(':log_date'=>date('Y-m-d'))));
			DB::query('DELETE FROM activity_logs WHERE log_date NOT IN (:log_date) LIMIT 70000', array(':log_date'=>date('Y-m-d')));

			$message = "<div class='msg-wrapper'><span class='msg-success'>".$flush_count." flushed successfully</span></div>";
		}

	?>

	<div class="post-page page">
		<div class="form-wrapper">
			<?php if($message != "") { echo $message; } ?>
			<form method="POST" action="">
				<button type="submit" name="flush">flush</button>
			</form>
		</div>
	</div>

<?php } else { ?>
	<div class="index-page">
		<h1>Dashboard</h1>
	</div>
<?php } ?>

<?php
	include "footer.php";
?>