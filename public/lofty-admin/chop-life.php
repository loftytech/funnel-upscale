<?php

use App\Controllers\UserController;
use App\Framework\Utilities\BaseUtility;
use App\Models\AffiliateModel;
use App\Models\ReferralModel;
use App\Models\ShadowBanLog;
use App\Models\UserModel;

	include "header.php";

	if (isset($_POST['shadow-ban'])) {

		$cool_users = [
			"NaijaDelights",
			"OlaFashion",
			"MavinHub",
			"TreatsBakery",
			"Yinka411",
			"RoyalMediaCo",
			"LolaBeauty911",
			"SolaKitchenette",
			"NneomaFashion",
			"KemiKouture123",
			"JideM",
			"Adababy97",
			"TundeHouse",
			"EniolaStudio",
			"ChikaMatz",
			"UcheWorld",
			"NgoziServices",
			"Segun404",
			"BeautyBar",
			"Oyin5060",
			"KolaBoutique",
			"TolaniMedia",
			"BigNanex",
			"AyoMaine",
			"Kiwiblack3030",
			"GbengaTwin",
			"ChidinmaStitches",
			"⁠AlehBTC",
			"⁠EmmaAi",
			"⁠AdonaiUx"
		];

		$resolved_list = 0;

		foreach ($cool_users as $cool_user) {
			$User = new UserModel();
			$Affiliate = new AffiliateModel();
			$resolved_user = $User->where('username', $cool_user)->first();

			if ($resolved_user) {
				$resolved_list++;
				$min=1000000;
				$max=3000000;
				$answer_num = rand($min,$max);
				$Affiliate->where('user_id', $resolved_user->id)->update([
					'referral_balance' => $answer_num,
					'total_earnings' => $answer_num
				]);
			}
		}
		echo $resolved_list . "  resolved successfully <br />";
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