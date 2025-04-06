<?php
	include "header.php";
	include '../../app/Framework/Utilities/Upload.php';
	include '../../app/Framework/Model/BaseModel.php';
	include '../../app/Models/AffiliateModel.php';
	include '../../app/Models/BankAccountModel.php';
	include '../../app/Models/UserModel.php';
	include '../../app/Controllers/Controller.php';
	include '../../app/Controllers/UserController.php';

	use App\Controllers\UserController;
	use App\Framework\Database\Database as DB;
	use App\Models\BankAccountModel;
	use App\Models\Team;
	use App\Models\UserModel;

	$User = new UserModel();

	$message = "";


?>
<?php
	if (isset($_GET['edit']) && isset($_GET['user'])) {
		$affiliate_info = DB::query('SELECT id, referral_balance, points_balance FROM affiliates WHERE user_id=:user_id', array(':user_id'=>$_GET['user']))[0];
		$profile_data = new UserController($_GET['user']);

		if (isset($_POST['change-password'])) {
			if ($_GET['user'] > 2) {
				DB::query('UPDATE users SET password=:password WHERE id=:user_id', array(':user_id'=>$_GET['user'], ':password'=>password_hash($_POST['new-password'], PASSWORD_BCRYPT)));
				$message = "<div class='msg-wrapper'><span class='msg-success'>Password updated successfully!</span></div>";
			}
		}

		if (isset($_POST['update-bank'])) {
			$account_number = trim($_POST['account_number']);
			$bank_tag = trim($_POST['bank_tag']);
			if (strlen($account_number) == 10) {
				$bank_details = json_encode(array('bankCode'=>$bank_tag, 'accountNumber'=>$account_number));
				DB::query('UPDATE users SET bank=:bank WHERE ID=:user_id', array(':user_id'=>$_GET['user'], ':bank'=>$bank_details));
				$message = "<div class='msg-wrapper'><span class='msg-success'>Bank details successfully updated</span></div>";
			} else {
				$message = "<div class='msg-wrapper'><span class='msg-error'>Invalid account number</span></div>";
			}
		}

		if (isset($_POST['delete-user'])) {
			// if ($role == "lofty-super-admin") {
			// 	DB::query('DELETE FROM users WHERE ID = :user_id', array(':user_id'=>$_GET['user']));
			// 	DB::query('DELETE FROM affiliates WHERE user_id = :user_id', array(':user_id'=>$_GET['user']));

			// 	header("Location: users.php");
			// }
		}

		if (isset($_POST['lock-user'])) {
			if ($role == "lofty-super-admin") {
				$User->where('id', intval($_GET['user']))->update([
					"is_locked" => "yes"
				]);
				$message = "<div class='msg-wrapper'><span class='msg-success'>Account locked successfully status would reflect in 30 seconds!</span></div>";
			}
		}

		if (isset($_POST['unlock-user'])) {
			if ($role == "lofty-super-admin") {
				$User->where('id', intval($_GET['user']))->update([
					"is_locked" => "no"
				]);
				$message = "<div class='msg-wrapper'><span class='msg-success'>Account unlocked successfully status in 30 seconds!</span></div>";
			}
		}

		if ($role == "lofty-super-admin") {

			if (isset($_POST['update_referrals'])) {
				// if ($_POST['referral_earnings'] > 0) {
					$ref_limit = $_POST['referral_earnings'];

					$referral_bonus = (int) $_POST['referral_earnings'];

					DB::query("UPDATE affiliates SET referral_balance=referral_balance+:referral_bonus WHERE id=:id",array(':id'=>$profile_data->affiliate_id, ':referral_bonus'=>$referral_bonus));
					DB::query("UPDATE affiliates SET total_earnings=total_earnings+:referral_bonus WHERE id=:id",array(':id'=>$profile_data->affiliate_id, ':referral_bonus'=>$referral_bonus));


					if ($profile_data->affiliate_id == 6) {
						$referrals = floor(abs($referral_bonus) / 7200);
						// DB::query("UPDATE affiliates SET ref_contest=ref_contest+:referrals WHERE id=:id",array(':id'=>$profile_data->affiliate_id, ':referrals'=>$referrals));
					}

					$Team = new Team();

					$Team->where('id', $profile_data->team_id)->increment('earnings', $referral_bonus)->update();

					$message = "<div class='msg-wrapper'><span class='msg-success'>Earnings updated successfully!</span></div>";
				// } else {
				// 	$message = "<div class='msg-wrapper'><span class='msg-error'>Invalid input!</span></div>";
				// }
			}
		}

		if ($role == "lofty-super-admin" || $role == "admin") {

			if (isset($_POST['update_activities'])) {
				if ($role == "lofty-super-admin") {
					$activities_earnings = intval($_POST['activities_earnings']);
					DB::query('UPDATE affiliates SET points_balance=points_balance+:activities_earnings WHERE user_id=:user_id', array(':user_id'=>$profile_data->user_id, ':activities_earnings'=>$activities_earnings));

					$message = "<div class='msg-wrapper'><span class='msg-success'>Earnings updated successfully!</span></div>";
				} else if ($role == "admin" && intval($_POST['activities_earnings']) < 0) {
					$activities_earnings = intval($_POST['activities_earnings']);
					DB::query('UPDATE affiliates SET points_balance=points_balance+:activities_earnings WHERE user_id=:user_id', array(':user_id'=>$profile_data->user_id, ':activities_earnings'=>$activities_earnings));

					$message = "<div class='msg-wrapper'><span class='msg-success'>Earnings updated successfully!</span></div>";
				}
			}
		}

		$accountName = "";

		
		$BankAccount = new BankAccountModel();

		$bankAccount = $BankAccount->where('user_id', (int) $_GET['user'])->first();
		
		if ($bankAccount) {
			$accountName = $bankAccount->account_name;
		}

		$affiliate_info = DB::query('SELECT id, referral_balance, points_balance FROM affiliates WHERE user_id=:user_id', array(':user_id'=>$_GET['user']))[0];
		$no_of_referrers = DB::query('SELECT referrals FROM affiliates WHERE id=:id', array(':id'=>$affiliate_info['id']))[0]['referrals'];
		$profile_data = new UserController($_GET['user']);
?>
<div class="profile-wrapper">
	<div class="response-box"><?php if($message != "") { echo $message; } ?></div>
	<div class="profile">
		<div class="content">
			<div class="info">
				<span>Full name:</span>
				<span><?php echo $profile_data->first_name . " " . $profile_data->last_name; ?></span>
			</div>

			<div class="info">
				<span>Username:</span>
				<span><?php echo $profile_data->username; ?></span>
			</div>

			<div class="info">
				<span>Affiliate ID:</span>
				<span><?php echo $profile_data->affiliate_id; ?></span>
			</div>

			
			<div class="info">
				<span>Account Name:</span>
				<span style="text-transform: capitalize;"><?php echo $accountName; ?></span>
			</div>

			<div class="info">
				<span>Total Earnings:</span>
				<span>₦<?php echo  $profile_data->total_earnings; ?></span>
			</div>

			<div class="info">
				<span>Referral Earnings:</span>
				<span>₦<?php echo  $profile_data->referral_balance; ?></span>
				<span class="referral-edit edit">edit</span>
			</div>

			<div class="info">
				<span>Activities Earinings:</span>
				<span>₦<?php echo $profile_data->points_balance; ?></span>
				<span class="activities-edit edit">edit</span>
			</div>

			<div class="info">
				<span>Password:</span>
				<span><form method="POST" action=""><input type="Password" name="new-password" placeholder="Enter new password"><button class="edit" type="submit" name="change-password">update</button></form></span>
			</div>

			<div class="info">
				<span>Referrals:</span>
				<span><?php echo $profile_data->referrals; ?></span>
			</div>

			<?php if ($profile_data->package == "mlm") { ?>
				<div class="info">
					<span>Cycles:</span>
					<span><?php echo $profile_data->resub_count; ?></span>
				</div>
			<?php } ?>
			<div style="display: flex; justify-content: space-between;" class="info">
				<form method="POST" action="">
					<button style="background: #900; visibility: hidden;" type="submit" name="delete-user">Delete user</button>
				</form>
				<form method="POST" action="">
					<?php if ($profile_data->is_locked) { ?>
						<button style="background: #909;" type="submit" name="unlock-user">unlock account</button>
					<?php } else { ?>
						<button style="background: #909;" type="submit" name="lock-user">lock account</button>
					<?php } ?>
				</form>

				<a style="display: flex; align-items: center; justify-content: center; font-size: 12px; background-color: #099; color: #fff; border-radius: 4px; padding: 4px 8px;" href="user-referrals.php?user-id=<?php echo $_GET['user']; ?>">Referrals</a>
			</div>
		</div>
	</div>

	<?php if ($role == "lofty-super-admin") { ?>
		<div class="earnings-forms">
			<div class="referral-form">
				<form method="POST" action="">
					<input type="number" name="referral_earnings" value="0">
					<button type="submit" name="update_referrals">Add referrals</button>
				</form>
			</div>

			<div class="activities-form">
				<form method="POST" action="">
					<input type="text" name="activities_earnings" value="0">
					<button type="submit" name="update_activities">Update activities</button>
				</form>
			</div>
		</div>
	<?php } ?>
</div>

<div class="post-page page" style="display: flex; flex-wrap: wrap;">
	<div class="form-wrapper">
		<form method="POST" action="">
		<div class="form-response validate-acct-response"></div>
			<p class="fields">
				<input class="account-number" type="text" placeholder="Account Number" />
			</p>
			<p class="fields">
				<select class="bank-tag" name="bank_tag" id="">
					<option value="none">Select bank</option>
					<option value="011">FirstBank</option>
					<option value="033">UBA</option>
					<option value="058">GT Bank</option>
					<option value="057">Zenith Bank</option>
					<option value="076">Polaris Bank</option>
					<option value="032">Union Bank</option>
					<option value="221">Stanbic Bank</option>
					<option value="232">Sterling Bank</option>
					<option value="035">Wema Bank</option>
					<option value="050">Eco Bank</option>
					<option value="070">Fidelity Bank</option>
					<option value="214">FCMB</option>
					<option value="044">Access Bank</option>
					<option value="063">Daimond Bank</option>
					<option value="068">standard chartered Bank</option>
					<option value="082">Keystone Bank</option>
					<option value="030">Heritage Bank</option>
					<option value="101">Providus Bank</option>
					<option value="301">Jaiz Bank</option>
					<option value="VODAFONE">Vodafone</option>
					<option value="TIGO">TIGO</option>
					<option value="MTN">MTN Mobile</option>
					<option value="ORANGEMONEY">ORANGE MONEY</option>
				</select>
			</p>
			<button class="validate-account-btn" type="submit" name="update">Update Primary Bank Details</button>
			<div class="form-loader acct-validate-loader"></div>
		</form>
	</div>

	<div class="form-wrapper" style="margin-top: 40px;">
		<form method="POST" action="" style="background-color: #222;">
		<div class="form-response secondary-validate-acct-response"></div>
			<p class="fields">
				<input style="background-color: #444; color: #fff; outline: none;" class="secondary-account-number" type="text" placeholder="Account Number" />
			</p>
			<p class="fields">
				<select class="secondary-bank-tag" name="bank_tag" id=""  style="background-color: #444; color: #fff; outline: none;">
					<option value="none">Select bank</option>
					<option value="011">FirstBank</option>
					<option value="033">UBA</option>
					<option value="058">GT Bank</option>
					<option value="057">Zenith Bank</option>
					<option value="076">Polaris Bank</option>
					<option value="032">Union Bank</option>
					<option value="221">Stanbic Bank</option>
					<option value="232">Sterling Bank</option>
					<option value="035">Wema Bank</option>
					<option value="050">Eco Bank</option>
					<option value="070">Fidelity Bank</option>
					<option value="214">FCMB</option>
					<option value="044">Access Bank</option>
					<option value="063">Daimond Bank</option>
					<option value="068">standard chartered Bank</option>
					<option value="082">Keystone Bank</option>
					<option value="030">Heritage Bank</option>
					<option value="101">Providus Bank</option>
					<option value="301">Jaiz Bank</option>
					<option value="090267">Kuda Bank</option>
					<option value="305">Paycom</option>
					<option value="090175">Rubies MFB</option>
					<option value="090110">VFD Bank</option>
					<option value="100033">PalmPay</option>
					<option value="100004">Opay</option>
					<option value="VODAFONE">Vodafone</option>
					<option value="TIGO">TIGO</option>
					<option value="MTN">MTN Mobile</option>
					<option value="ORANGEMONEY">ORANGE MONEY</option>
				</select>
			</p>
			<button class="secondary-validate-account-btn" type="submit" name="update" style="background-color: #ff6633;">Update Secondary Bank Details</button>
			<div class="form-loader secondary-acct-validate-loader"></div>
		</form>
	</div>
</div>

<script>
	function enableEdithMode() {

	}
</script>

<script>
	{
		let form_loader = document.querySelector('.acct-validate-loader');
		let validateAcctBtn = document.querySelector('.validate-account-btn');
		let serverResponse = document.querySelector(".validate-acct-response");

		validateAcctBtn.addEventListener('click', async (e) => {
			try {
				e.preventDefault();
				let accountNumber = document.querySelector(".account-number").value
				let bankTag = document.querySelector(".bank-tag").value
				form_loader.style.display = "flex";

				let data = {
					accountNumber: accountNumber,
					bankTag: bankTag,
					user_id: <?php echo $_GET['user']; ?>
				};

				data = JSON.stringify(data);
				var xhr = new XMLHttpRequest();

				xhr.onload = function() {
					if (this.status == 401) {
						validateAcctBtn.innerText = "Redirecting ...";
						serverResponse.innerHTML = "<span class='error'>Session Expired</span>";

						setTimeout(() => {
							window.location.replace("<?php echo $homeURL; ?>/lofty-admin/login");
						}, 1000);

						return;
					}

					const res_data = JSON.parse(this.responseText);
					serverResponse.innerHTML = res_data.message;
					form_loader.style.display = "none";

					if (res_data.status == 1) {
						setTimeout(() => {
							window.location.reload();
						}, 1000);
					}
					
				};

				xhr.open("POST", "<?php echo $homeURL; ?>/v1/admin/bank/validate", true);
				xhr.setRequestHeader('Content-Type', 'application/json');
				xhr.send(data);
			} catch (err) {
				serverResponse.innerHTML = "<span class='error'>An error occurred</span>";
				form_loader.style.display = "none";
			}
		})
	}
</script>

<script>
	{
		let form_loader = document.querySelector('.secondary-acct-validate-loader');
		let validateAcctBtn = document.querySelector('.secondary-validate-account-btn');
		let serverResponse = document.querySelector(".secondary-validate-acct-response");

		validateAcctBtn.addEventListener('click', async (e) => {
			try {
				e.preventDefault();
				let accountNumber = document.querySelector(".secondary-account-number").value
				let bankTag = document.querySelector(".secondary-bank-tag").value
				form_loader.style.display = "flex";

				let data = {
					accountNumber: accountNumber,
					bankTag: bankTag,
					is_secondary: true,
					user_id: <?php echo $_GET['user']; ?>
				};

				data = JSON.stringify(data);
				var xhr = new XMLHttpRequest();

				xhr.onload = function() {
					if (this.status == 401) {
						validateAcctBtn.innerText = "Redirecting ...";
						serverResponse.innerHTML = "<span class='error'>Session Expired</span>";

						setTimeout(() => {
							window.location.replace("<?php echo $homeURL; ?>/lofty-admin/login");
						}, 1000);

						return;
					}

					const res_data = JSON.parse(this.responseText);
					serverResponse.innerHTML = res_data.message;
					form_loader.style.display = "none";

					if (res_data.status == 1) {
						setTimeout(() => {
							window.location.reload();
						}, 1000);
					}
					
				};

				xhr.open("POST", "<?php echo $homeURL; ?>/v1/admin/bank/validate", true);
				xhr.setRequestHeader('Content-Type', 'application/json');
				xhr.send(data);
			} catch (err) {
				serverResponse.innerHTML = "<span class='error'>An error occurred</span>";
				form_loader.style.display = "none";
			}
		})
	}
</script>

<style type="text/css">
	.bank-form {
		padding: 20ox;
	}
</style>

<script>
	let ref_edit = document.querySelector(".referral-edit")
	let activities_edit = document.querySelector(".activities-edit")

	ref_edit.addEventListener("click", function() {
		document.querySelector(".referral-form").style.display = "block"
	})

	activities_edit.addEventListener("click", function() {
		document.querySelector(".activities-form").style.display = "block"
	})

</script>
<?php

	} else {
		header("Location: index.php");
	}

	include "footer.php";
?>