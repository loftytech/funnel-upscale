<?php


	include "header.php";
	include '../../app/Framework/Utilities/Upload.php';

	
	use App\Framework\Database\Database as DB;

	$message = "";

	if ($role == "lofty-sub-admin") {
		header("Location: index.php");
	}

	if (isset($_POST['update'])) {
		if (DB::query('SELECT * FROM options')) {
			if (isset($_POST['site_title'])) {
				DB::query('UPDATE options SET option_value=:option_value WHERE option_name="site_title"', array(':option_value'=>$_POST['site_title']));
			}
			if (isset($_POST['site_tagline'])) {
				DB::query('UPDATE options SET option_value=:option_value WHERE option_name="site_tagline"', array(':option_value'=>$_POST['site_tagline']));
			}
			if (isset($_POST['site_url'])) {
				DB::query('UPDATE options SET option_value=:option_value WHERE option_name="site_url"', array(':option_value'=>$_POST['site_url']));
			}
			if (isset($_POST['site_admin_email'])) {
				DB::query('UPDATE options SET option_value=:option_value WHERE option_name="site_admin_email"', array(':option_value'=>$_POST['site_admin_email']));
			}
			if (isset($_POST['site_notice'])) {
				DB::query('UPDATE options SET option_value=:option_value WHERE option_name="site_notice"', array(':option_value'=>$_POST['site_notice']));
			}
			if (isset($_POST['withrawal'])) {
				DB::query('UPDATE options SET option_value=:option_value WHERE option_name="withdrawal_status"', array(':option_value'=>$_POST['withrawal']));
				
				$redis::set("withdrawal_status", $_POST['withrawal'], 14400, false);
			}
			if (isset($_POST['withrawal_form_status'])) {
				DB::query('UPDATE options SET option_value=:option_value WHERE option_name="withrawal_form_status"', array(':option_value'=>$_POST['withrawal_form_status']));
				$redis::set("withrawal_form_status", $_POST['withrawal_form_status'], 14400, false);
			}
			if (isset($_POST['withrawal_country'])) {
				DB::query('UPDATE options SET option_value=:option_value WHERE option_name="withrawal_country"', array(':option_value'=>$_POST['withrawal_country']));
				$redis::set("withrawal_country", $_POST['withrawal_country'], 14400, false);
			}
			if (isset($_POST['withrawal_bank_account'])) {
				DB::query('UPDATE options SET option_value=:option_value WHERE option_name="withrawal_bank_account"', array(':option_value'=>$_POST['withrawal_bank_account']));
				$redis::set("withrawal_bank_account", $_POST['withrawal_bank_account'], 14400, false);
			}
			if (isset($_POST['fx_rate'])) {
				DB::query('UPDATE options SET option_value=:option_value WHERE option_name="fx_rate"', array(':option_value'=>$_POST['fx_rate']));
			}
			if (isset($_POST['airtime_limit']) && !empty($_POST['airtime_limit'])) {
				DB::query('UPDATE earnings_limit SET balance=:balance WHERE earnings="airtime_limit"', array(':balance'=>$_POST['airtime_limit']));
			}

			$message = "<div class='msg-wrapper'><span class='msg-success'>Settings saved!</span></div>";
		} else {
			DB::query('INSERT INTO options VALUES (null, "site_title", "")');
			DB::query('INSERT INTO options VALUES (null, "site_tagline", "")');
			DB::query('INSERT INTO options VALUES (null, "site_url", "")');
			DB::query('INSERT INTO options VALUES (null, "site_admin_email", "")');
			DB::query('INSERT INTO options VALUES (null, "withdrawal_status", "")');
		}
	}

?>

<div class="post-page page">
	<div class="form-wrapper">
		<?php if($message != "") { echo $message; } ?>
		<form method="POST" action="">
			<?php if (DB::query('SELECT * FROM options')) { ?>
				<?php
					$site_title = DB::query('SELECT option_value FROM options WHERE option_name="site_title"')[0]['option_value'];
					$site_tagline = DB::query('SELECT option_value FROM options WHERE option_name="site_tagline"')[0]['option_value'];
					$site_url = DB::query('SELECT option_value FROM options WHERE option_name="site_url"')[0]['option_value'];
					$site_admin_email = DB::query('SELECT option_value FROM options WHERE option_name="site_admin_email"')[0]['option_value'];
					$site_notice = DB::query('SELECT option_value FROM options WHERE option_name="site_notice"')[0]['option_value'];
					$withdrawal_status = DB::query('SELECT option_value FROM options WHERE option_name="withdrawal_status"')[0]['option_value'];
					$withrawal_form_status = DB::query('SELECT option_value FROM options WHERE option_name="withrawal_form_status"')[0]['option_value'];
					$withrawal_country = DB::query('SELECT option_value FROM options WHERE option_name="withrawal_country"')[0]['option_value'];
					$withrawal_bank_account = DB::query('SELECT option_value FROM options WHERE option_name="withrawal_bank_account"')[0]['option_value'];
					$fx_rate = DB::query('SELECT option_value FROM options WHERE option_name="fx_rate"')[0]['option_value'];
				?>
				<h3>Settings</h3>
				<p class="fields"><input type="text" name="site_title" value="<?php echo $site_title; ?>" placeholder="Site title"></p>
				<p class="fields"><input type="text" name="site_tagline" value="<?php echo $site_tagline; ?>" placeholder="Site tagline"></p>
				<p class="fields"><input type="text" name="site_url" value="<?php echo $site_url; ?>" placeholder="Site url"></p>
				<p class="fields"><input type="text" name="site_admin_email" value="<?php echo $site_admin_email; ?>" placeholder="Email address"></p>
				<p class="fields"><input type="text" name="site_notice" value="<?php echo $site_notice; ?>" placeholder="Site notice"></p>
				<p class="fields">
					<span style="color: #aaa; font-size: 13px;">status: <?php echo $withdrawal_status; ?></span>
					<select name="withrawal">
						<option value="referrals" <?php if ($withdrawal_status == "referrals") { echo "selected"; } ?>>Referrals withdrawal</option>
						<option value="hike" <?php if ($withdrawal_status == "hike") { echo "selected"; } ?>>Hike withdrawal</option>
						<option value="activities" <?php if ($withdrawal_status == "activities") { echo "selected"; } ?>>Activities withdrawal</option>
					</select>
				</p>

				<p class="fields">
					<span style="color: #aaa; font-size: 13px;">withdrawal form status: <?php echo $withrawal_form_status; ?></span>
					<select name="withrawal_form_status">
						<option value="opened" <?php if ($withrawal_form_status == "opened") { echo "selected"; } ?>>open withdrawal</option>
						<option value="closed" <?php if ($withrawal_form_status == "closed") { echo "selected"; } ?>>close withdrawal</option>
					</select>
				</p>
				<p class="fields">
					<span style="color: #aaa; font-size: 13px;">withdrawal country: <?php echo $withrawal_country; ?></span>
					<select name="withrawal_country">
						<option value="nigeria" <?php if ($withrawal_country == "nigeria") { echo "selected"; } ?>>Nigeria</option>
						<option value="foreign" <?php if ($withrawal_country == "foreign") { echo "selected"; } ?>>Foreign</option>
					</select>
				</p>
				<p class="fields">
					<span style="color: #aaa; font-size: 13px;">withdrawal bank account: <?php echo $withrawal_bank_account; ?></span>
					<select name="withrawal_bank_account">
						<option value="primary" <?php if ($withrawal_bank_account == "primary") { echo "selected"; } ?>>Primary</option>
						<option value="secondary" <?php if ($withrawal_bank_account == "secondary") { echo "selected"; } ?>>Secondary</option>
					</select>
				</p>
				<p class="fields"><input type="text" name="fx_rate" value="<?php echo $fx_rate; ?>" placeholder="Fx rate"></p>
				<button type="submit" name="update">Save settings</button>
			<?php } else { ?>
				<button type="submit" name="update">Run configuration</button>
			<?php } ?>
		</form>
	</div>
</div>

<?php
	include "footer.php";
?>