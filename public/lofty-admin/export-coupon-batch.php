<?php
	include "../conn/db.php";
	include "../../app/Framework/Database/Database.php";
	include '../../app/Controllers/LogIn.php';
	
	use App\Controllers\LogIn;
	use App\Models\CouponVendorBatch;

	$CouponVendorBatch = new CouponVendorBatch();

	if (Login::isLoggedIn()) {
		if (isset($_POST['apply'])) {
			if ($_POST['operation'] == "export-selected") {
				$bulk_items = $_POST['checkbox'];
				header('Content-Type: text/csv; charset=utf-8');
				header('Content-Disposition: attachment; filename=Anchor-coupons.csv');
				$output = fopen("php://output", "w");
				fputcsv($output, array('Vendor', 'Package', 'Value', 'coupons'));
				foreach ($bulk_items as $bulk_item) {
					$coupon_info = $CouponVendorBatch->where('id', $bulk_item)->first();
					$coupon_data = [$coupon_info->vendor_name, $coupon_info->type, $coupon_info->value, $coupon->no_coupon];
					fputcsv($output, $coupon_data);
				}
				fclose($output);
			}


			if ($_POST['operation'] == "no-action") {
				header("Location: coupon-batch.php");
			}
		}
	}
?>
