<?php
	include "../conn/db.php";

	include "../../app/Framework/Database/Database.php";
	include '../../app/Controllers/LogIn.php';
	
	
	use App\Framework\Database\Database as DB;
	use App\Controllers\LogIn;

	if (Login::isLoggedIn()) {
		if (isset($_POST['apply'])) {
			if ($_POST['operation'] == "export-selected") {
				$bulk_items = $_POST['checkbox'];
				header('Content-Type: text/csv; charset=utf-8');
				header('Content-Disposition: attachment; filename=Anchor-coupons.csv');
				$output = fopen("php://output", "w");
				fputcsv($output, array('Name', 'Type', 'Status'));
				foreach ($bulk_items as $bulk_item) {
					$coupon_info = DB::query('SELECT * FROM coupons WHERE id=:coupon_id', array(':coupon_id'=>$bulk_item))[0];
					$coupon_data = [$coupon_info['name'], $coupon_info['type'], $coupon_info['status']];
					fputcsv($output, $coupon_data);
				}
				fclose($output);
			}

			if ($_POST['operation'] == "export-active") {
				header('Content-Type: text/csv; charset=utf-8');
				header('Content-Disposition: attachment; filename=Anchor-coupons.csv');
				$output = fopen("php://output", "w");
				fputcsv($output, array('Name', 'Type', 'Status'));

				$coupon_info = DB::query('SELECT * FROM coupons WHERE status="active"');

				foreach ($coupon_info as $coupon) {

					$coupon_data = [$coupon['name'], $coupon['type'], $coupon['status']];

					fputcsv($output, $coupon_data);
				}

				fclose($output);
			}

			if ($_POST['operation'] == "export-used") {
				header('Content-Type: text/csv; charset=utf-8');
				header('Content-Disposition: attachment; filename=Anchor-coupons.csv');
				$output = fopen("php://output", "w");
				fputcsv($output, array('Name', 'Type', 'Status'));
				
				$coupon_info = DB::query('SELECT * FROM coupons WHERE status="used"');

				foreach ($coupon_info as $coupon) {

					$coupon_data = [$coupon['name'], $coupon['type'], $coupon['status']];

					fputcsv($output, $coupon_data);
				}

				fclose($output);
			}

			if ($_POST['operation'] == "export-all") {
				header('Content-Type: text/csv; charset=utf-8');
				header('Content-Disposition: attachment; filename=Anchor-coupons.csv');
				$output = fopen("php://output", "w");
				fputcsv($output, array('Name', 'Type', 'Status'));
				
				$coupon_info = DB::query('SELECT * FROM coupons');

				foreach ($coupon_info as $coupon) {

					$coupon_data = [$coupon['name'], $coupon['type'], $coupon['status']];

					fputcsv($output, $coupon_data);
				}

				fclose($output);
			}

			if ($_POST['operation'] == "export-last-1000") {
				header('Content-Type: text/csv; charset=utf-8');
				header('Content-Disposition: attachment; filename=Anchor-coupons.csv');
				$output = fopen("php://output", "w");
				fputcsv($output, array('Name', 'Type', 'Status'));
				
				$coupon_info = DB::query('SELECT * FROM coupons ORDER BY id DESC LIMIT 1000');

				foreach ($coupon_info as $coupon) {

					$coupon_data = [$coupon['name'], $coupon['type'], $coupon['status']];

					fputcsv($output, $coupon_data);
				}

				fclose($output);
			}

			if ($_POST['operation'] == "no-action") {
				header("Location: coupons.php");
			}
		}
	}
?>
