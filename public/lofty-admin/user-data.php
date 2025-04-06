<?php
	include "../conn/db.php";
	include '../classes/login-check.php';
	include '../classes/xlsxwriter.class.php';
	include "../../app/Framework/Database/Database.php";
	include '../../app/Controllers/LogIn.php';
	
	
	use App\Framework\Database\Database as DB;
	use App\Controllers\LogIn;

	if (Login::isLoggedIn()) {
		if ($role == "lofty-sub-admin") {
			header("Location: index.php");
		}

		if (isset($_POST['apply'])) {

			$bulk_items = $_POST['checkbox'];

			if ($_POST['operation'] == "no-action") {
				header("Location: users.php");
			}

			if ($_POST['operation'] == "export-data") {
				ini_set('display_errors', 0);
				ini_set('log_errors', 1);
				error_reporting(E_ALL & ~E_NOTICE);

				$fileName = 'UserData.xlsx';

				header('Content-Disposition: attachment; filename="'.XLSXWriter::sanitize_filename($fileName).'"');
				header("Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet");
				header('Content-Transfer-Encoding: binary');
				header('Cache-Control: must-revalidate');
				header('Pragma: public');

				$header = array(
					'First Name'=>'string',
					'Last Name'=>'string',
					'Username'=>'string',
					'Email Address'=>'string',
					'Terms and conditions'=>'string'
				);

				$writer = new XLSXWriter();

				$writer->writeSheetHeader('Sheet1', $header);
				$writer->setAuthor('Dcoder');

				foreach ($bulk_items as $bulk_item) {
					$user_data = DB::query("SELECT ID, users, user_email FROM users WHERE ID = :bulk_item", array(':bulk_item'=>$bulk_item))[0];

					$user_firstname = DB::query("SELECT meta_value FROM wpzs_usermeta WHERE user_id=:user_id AND meta_key='first_name'", array(':user_id'=>$bulk_item))[0]['meta_value'];

					$user_lastname = DB::query("SELECT meta_value FROM wpzs_usermeta WHERE user_id=:user_id AND meta_key='last_name'", array(':user_id'=>$bulk_item))[0]['meta_value'];

					$user_export = array($user_firstname, $user_lastname, $user_data['users'], $user_data['user_email'], "Accepted");

					$writer->writeSheetRow('Sheet1', $user_export);
				}

				$writer->writeToStdOut();
				exit(0);
			}

			if ($_POST['operation'] == "export") {

				header('Content-Type: text/csv; charset=utf-8');
				header('Content-Disposition: attachment; filename=atpays-withdrawals.csv');
				$output = fopen("php://output", "w");
				fputcsv($output, array('Username','First Name','Last Name', 'Account Number', 'Bank', 'Referrals', 'Activities', 'Amount', 'Narration'));
				
				foreach ($bulk_withdrawals as $bulk_withdrawal) {
					$withdrawal_info = DB::query("SELECT * FROM wpzs_lf_approved_withdrawals WHERE id = :bulk_withdrawal", array(':bulk_withdrawal'=>$bulk_withdrawal))[0];

					/*
					* Delete's user entries
					*/

					// DB::query(
					// 	"
					// 		DELETE  FROM wpzs_lf_approved_withdrawals WHERE id = %d
					// 	",
					// 	array(
					// 		$bulk_withdrawal
					// 	)
					// ));

					$withdrawal_data = [$withdrawal_info['username'], $withdrawal_info['firstname'], $withdrawal_info['lastname'], $withdrawal_info['account_number'], $withdrawal_info['bank'], $withdrawal_info['referrals'], $withdrawal_info['activities'], $withdrawal_info['amount'], $withdrawal_info['narration']];

					fputcsv($output, $withdrawal_data);
				}

				fclose($output);
			} elseif ($_POST['operation'] == "delete") {

			} elseif ($_POST['operation'] == "refund") {

			}
		}
	}
?>