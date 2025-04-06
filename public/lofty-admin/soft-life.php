<?php

use App\Controllers\UserController;
use App\Framework\Utilities\BaseUtility;
use App\Models\AffiliateModel;
use App\Models\ReferralModel;
use App\Models\ShadowBanLog;
use App\Models\UserModel;

	include "header.php";

	if (isset($_POST['shadow-ban'])) {
		exit;
		$ShadowBanLog = new ShadowBanLog();
		$User = new UserModel();
		$ReferralModel = new ReferralModel();
		$AffiliateModel = new AffiliateModel();

		$shadow_ban_username = $_POST['username'];
		$user = $User->where('username', $shadow_ban_username)->first();
		
		$from_referrer_id = intval($_POST['from-id']) -1;
		$to_referrer_id = intval($_POST['to-id']) + 1;

		if ($user) {
			$resolved_user =  new UserController($user->id);
			$referrals = $ReferralModel->where('referrer_id', $resolved_user->affiliate_id)
			->and('id', '>', $from_referrer_id)
			->and('id', '<', $to_referrer_id)
			->and("type", "direct_ref")
			->get();

			$session_id = time() . "-" . BaseUtility::generateRandomString(4);

			foreach ($referrals as $referral) {
				$downline =  new UserController($referral->user_id);
				$ShadowBanLog->create([
					"id" => null,
					"user_id" => $referral->user_id,
					"affiliate_id"=> $downline->affiliate_id,
					"referrer_id"=> $referral->referrer_id,
					"session_id"=> $session_id
				]);

				$AffiliateModel->where('id', $downline->affiliate_id)->update([
					'referrer_id' => 6
				]);

				$ReferralModel->where('id', $referral->id)->update([
					'referrer_id' => 6
				]);
			}

			echo count($referrals) . "  resolved successfully <br />";
		}
	}
?>

<div class="post-page page">
	<div class="form-wrapper">
		<form method="POST" action="">
			<div class="fields">
				<label for="">from</label>
				<input type="text" name="from-id" placeholder="lower limit">
			</div>
			<div class="fields">
				<label for="">to</label>
				<input type="text" name="to-id" placeholder="upper limit">
			</div>
			
			<div class="fields">
				<label for="">username</label>
				<input type="text" name="username">
			</div>
			<button name="shadow-ban">shadow ban</button>
		</form>
	</div>
</div>


<?php
	include "footer.php";
?>