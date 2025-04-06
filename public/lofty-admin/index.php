<?php
	include "header.php";

	use App\Framework\Database\Database as DB;
?>

<?php if ($role != "lofty-sub-admin") { ?>
<div class="index-page">
	<h1>Dashboard</h1>
	<div class="at-a-glance">
		<h4>At a Glance</h4>
		<div class="items">
			<?php
				$member_count = DB::query('SELECT count(id) FROM users')[0]["count(id)"];
				$affiliates_count = DB::query('SELECT count(id) FROM affiliates')[0]["count(id)"];
				$affiliates = DB::query('SELECT referral_balance FROM affiliates');
				$unpaid_referrals = 0;
				foreach($affiliates as $affiliate) {
					$unpaid_referrals = $unpaid_referrals + $affiliate['referral_balance'];
				}
				$posts = DB::query('SELECT count(id) FROM posts WHERE post_type="post"')[0]["count(id)"];
			?>
			<span><?php if ($member_count < 1) { echo $member_count . " member"; } else { echo $member_count . " members"; } ?></span>
			<span><?php if ($affiliates_count < 1) { echo $affiliates_count . " affiliate"; } else { echo $affiliates_count . " affiliates"; } ?></span>
			<span>₦<?php if ($unpaid_referrals < 1) { echo $unpaid_referrals . " unpaid referral"; } else { echo $unpaid_referrals . " unpaid referrals"; } ?></span>
			<span><?php if ($posts < 1) { echo $posts . " post"; } else { echo $posts . " posts"; } ?></span>

			<?php
				unset($member_count);
				unset($affiliates);
				unset($member_count);
				unset($unpaid_referrals);
			?>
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

		<div class="registration-stats">
			<h4>Top 200 Referrals</h4>
			<div class="stats-head"><span>Affiliate</span><span>Referrals</span></div>
			<?php 
				$contest_users = DB::query('SELECT user_id, referrals FROM affiliates ORDER BY referrals DESC LIMIT 200');

				if ($role == "lofty-super-admin") {
					$contest_users = DB::query('SELECT user_id, referrals FROM affiliates ORDER BY referrals DESC LIMIT 200');
				} else {
					$contest_users = DB::query('SELECT user_id, referrals FROM affiliates WHERE user_id > 1 ORDER BY referrals DESC LIMIT 200');
				}

				foreach ($contest_users as $contest_user) {
					$user = DB::query('SELECT username FROM users WHERE id=:user_id', array(':user_id'=>$contest_user['user_id']))[0];

					echo "<div class='items'><span>".$user['username']."</span><span class='right'>".$contest_user['referrals']."</span></div>";
				}
			?>
		</div>

		<div class="registration-stats">
			<h4>Referral Contest (Top 50)</h4>
			<div class="stats-head"><span>Affiliate</span><span>Referrals</span></div>
			<?php 

				if ($role == "lofty-super-admin") {
					$contest_users = DB::query('SELECT user_id, ref_contest FROM affiliates ORDER BY ref_contest DESC LIMIT 50');
				} else {
					$contest_users = DB::query('SELECT user_id, ref_contest FROM affiliates WHERE user_id > 1 ORDER BY ref_contest DESC LIMIT 50');
				}

				foreach ($contest_users as $contest_user) {
					$user = DB::query('SELECT username FROM users WHERE id=:user_id', array(':user_id'=>$contest_user['user_id']))[0];

					echo "<div class='items'><span>".$user['username']."</span><span class='right'>".$contest_user['ref_contest']."</span></div>";
				}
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