<?php
	include './xlsxwriter.class.php';
	require __DIR__ . '/../../vendor/autoload.php';


	use App\Controllers\LogIn;
	use App\Controllers\UserController;
	use App\Framework\Database\Database as DB;
	use App\Services\RedisService;
	// use PhpOffice\PhpSpreadsheet\Spreadsheet;
	// use PhpOffice\PhpSpreadsheet\Writer\Xls;
	// use PhpOffice\PhpSpreadsheet\Cell\DataType;

	if (Login::isLoggedIn()) {
		$withdrawal_status = DB::query('SELECT * FROM options WHERE option_name="withdrawal_status"')[0]['option_value'];
		$redis = new RedisService();
		$redis::init();


		if (isset($_POST['apply'])) {
			$fx_rate = DB::query('SELECT option_value FROM options WHERE option_name="fx_rate"')[0]['option_value'];

			$bulk_withdrawals = $_POST['checkbox'];

			if ($_POST['operation'] == "export-excel") {
				ini_set('display_errors', 0);
				ini_set('log_errors', 1);
				error_reporting(E_ALL & ~E_NOTICE);

				$fileName = 'Anchor-excel-BulkPayment.xlsx';

				header('Content-Disposition: attachment; filename="'.XLSXWriter::sanitize_filename($fileName).'"');
				header("Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet");
				header('Content-Transfer-Encoding: binary');
				header('Cache-Control: must-revalidate');
				header('Pragma: public');

				$header = array(
					'#RECORD_TYPE_ID'=>'string',
					'BANK_CODE'=>'string',
					'ACCOUNT_ID'=>'string',
					'BENEFICIARY_NAME'=>'string',
					'CURRENCY'=>'string',
					'AMOUNT'=>'string',
					'NARRATION'=>'string',
					'COUNTRY'=>'string'
				);

				$writer = new XLSXWriter();

				$writer->writeSheetHeader('Sheet1', $header);
				$writer->setAuthor('Dcoder');


				foreach ($bulk_withdrawals as $bulk_withdrawal) {
					if ($withdrawal_status != "activities") {
						$withdrawal_data = DB::query("SELECT * FROM wpzs_lf_approved_withdrawals WHERE id = :bulk_withdrawal", array(':bulk_withdrawal'=>$bulk_withdrawal))[0];
					} elseif ($withdrawal_status == "activities") {
						$withdrawal_data = DB::query("SELECT * FROM approved_activity_withdrawals WHERE id = :bulk_withdrawal", array(':bulk_withdrawal'=>$bulk_withdrawal))[0];
					}

					$user = DB::query('SELECT first_name, last_name, country FROM users WHERE username=:users', array(':users'=>$withdrawal_data['username']))[0];
					$fullname = $user['first_name'] . " " . $user['last_name'];
					$country = $user['country'];

					if ($withdrawal_data['bank'] == '033') {
						$record_type = 'IFT';
					} else {
						$record_type = 'NIP';
					}

					$real_amount = $withdrawal_data['amount'];
					$currency = "naira";

					if ($country != "nigeria") {
						$real_amount = floor($withdrawal_data['amount'] / 1);
						$currency = "cedi";
					}

					$withdrawal_export = array($record_type, $withdrawal_data['bank'], $withdrawal_data['account_number'], $fullname, 'NGN', $real_amount, $withdrawal_data['narration'], $country);
					$writer->writeSheetRow('Sheet1', $withdrawal_export);
				}

				$writer->writeToStdOut();
				exit(0);
			}

			if ($_POST['operation'] == "export-wema") {
				ini_set('display_errors', 0);
				ini_set('log_errors', 1);
				error_reporting(E_ALL & ~E_NOTICE);

				$fileName = 'Anchor-wema-BulkPayment.xlsm';

				header('Content-Disposition: attachment; filename="'.XLSXWriter::sanitize_filename($fileName).'"');
				header("Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet");
				header('Content-Transfer-Encoding: binary');
				header('Cache-Control: must-revalidate');
				header('Pragma: public');

				$header = array(
					'INSTITUTION'=>'string',
					'ACCOUNT NUMBER'=>'string',
					'ACCOUNT NAME'=>'string',
					'DESCRIPTION'=>'string',
					'AMOUNT'=>'string',
					'COUNTRY'=>'string',
				);

				$writer = new XLSXWriter();

				$writer->writeSheetHeader('Sheet1', $header);
				$writer->setAuthor('Dcoder');


				foreach ($bulk_withdrawals as $bulk_withdrawal) {
					if ($withdrawal_status != "activities") {
						$withdrawal_data = DB::query("SELECT * FROM wpzs_lf_approved_withdrawals WHERE id = :bulk_withdrawal", array(':bulk_withdrawal'=>$bulk_withdrawal))[0];
					} elseif ($withdrawal_status == "activities") {
						$withdrawal_data = DB::query("SELECT * FROM approved_activity_withdrawals WHERE id = :bulk_withdrawal", array(':bulk_withdrawal'=>$bulk_withdrawal))[0];
					}

					$user = DB::query('SELECT first_name, last_name, country FROM users WHERE username=:users', array(':users'=>$withdrawal_data['username']))[0];
					$fullname = $user['first_name'] . " " . $user['last_name'];
					$country = $user['country'];

					$real_amount = $withdrawal_data['amount'];

					$withdrawal_export = array($withdrawal_data['bank'], $withdrawal_data['account_number'], $fullname, $withdrawal_data['narration'], $real_amount, $country);
					$writer->writeSheetRow('Sheet1', $withdrawal_export);
				}

				$writer->writeToStdOut();
				exit(0);
			}

			// if ($_POST['operation'] == "legacy-export-fcmb") {

			// 	// Create a new Spreadsheet object
			// 	$spreadsheet = new Spreadsheet();
			// 	$sheet = $spreadsheet->getActiveSheet();
			
			// 	// Fill spreadsheet with array data

			// 	$row = ["Id", "Destination Bank Code", "DestinationBank Name", "Account No", "Account Name", "Amount", "Currency", "Narration", "Reference No"];
			// 	foreach ($row as $colNum => $value) {
			// 		$cell = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colNum + 1) .  1;
			// 		$sheet->setCellValueExplicit($cell, $value,  DataType::TYPE_STRING);
			// 	}

			// 	foreach ($bulk_withdrawals as $rowNum => $bulk_withdrawal) {
			// 		if ($withdrawal_status != "activities") {
			// 			$withdrawal_data = DB::query("SELECT * FROM wpzs_lf_approved_withdrawals WHERE id = :bulk_withdrawal", array(':bulk_withdrawal'=>$bulk_withdrawal))[0];
			// 		} elseif ($withdrawal_status == "activities") {
			// 			$withdrawal_data = DB::query("SELECT * FROM approved_activity_withdrawals WHERE id = :bulk_withdrawal", array(':bulk_withdrawal'=>$bulk_withdrawal))[0];
			// 		}

			// 		$user = DB::query('SELECT first_name, last_name, country FROM users WHERE username=:users', array(':users'=>$withdrawal_data['username']))[0];
			// 		$fullname = $user['first_name'] . " " . $user['last_name'];
			// 		$country = $user['country'];

			// 		$real_amount = $withdrawal_data['amount'];

			// 		$filteredArray = array_filter(WithdrawalController::$bank_list, function($value) use($withdrawal_data) {
			// 			return $value["bank_code"] == $withdrawal_data['bank']; // Keep values greater than 2, but not the key "d"
			// 		});

			// 		$filteredArray = array_values($filteredArray);

			// 		$reference = "TRN" . time() . $rowNum;
			// 		$row = [strval($rowNum + 1), strval($withdrawal_data['bank']), $filteredArray[0]["bank_name"], strval($withdrawal_data['account_number']), $fullname, strval($real_amount), "NGN", $withdrawal_data['narration'], $reference];
			// 		foreach ($row as $colNum => $value) {
			// 			$cell = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colNum + 1) . ($rowNum + 2);
			// 			$sheet->setCellValueExplicit($cell, strval($value), DataType::TYPE_STRING);
			// 		}
			// 	}
			
			// 	// Set headers for the download
			// 	header('Content-Type: application/vnd.ms-excel');
			// 	header('Content-Disposition: attachment;filename="Anchor-fcmb-BulkPayment.xls"');
			// 	header('Cache-Control: max-age=0');

			// 	// Create the writer and save the file to output
			// 	$writer = new Xls($spreadsheet);
			// 	$writer->save('php://output');
			// 	exit;
			// }

			if ($_POST['operation'] == "export-fcmb") {

			}

			if ($_POST['operation'] == "export-flutterwave") {

				header('Content-Type: text/csv; charset=utf-8');
				header('Content-Disposition: attachment; filename=Anchor-flutterwave-withdrawals.csv');
				$output = fopen("php://output", "w");
				fputcsv($output, array('Account Number','Bank','Amount', 'Narration'));

				foreach ($bulk_withdrawals as $bulk_withdrawal) {
					
					if ($withdrawal_status != "activities") {
						$withdrawal_info = DB::query("SELECT * FROM wpzs_lf_approved_withdrawals WHERE id = :bulk_withdrawal", array(':bulk_withdrawal'=>$bulk_withdrawal))[0];
					} elseif ($withdrawal_status == "activities") {
						$withdrawal_info = DB::query("SELECT * FROM approved_activity_withdrawals WHERE id = :bulk_withdrawal", array(':bulk_withdrawal'=>$bulk_withdrawal))[0];
					}

					$user = DB::query('SELECT first_name, last_name, country FROM users WHERE username=:users', array(':users'=>$withdrawal_info['username']))[0];
					$fullname = $user['first_name'] . " " . $user['last_name'];
					$country = $user['country'];
					$real_amount = $withdrawal_info['amount'];

					$withdrawal_data = [strval($withdrawal_info['account_number']), strval($withdrawal_info['bank']), $real_amount, $withdrawal_info['narration']];

					fputcsv($output, $withdrawal_data);
				}

				fclose($output);
			}

			if ($_POST['operation'] == "export-uba") {

				header('Content-Type: text/csv; charset=utf-8');
				header('Content-Disposition: attachment; filename=Anchor-uba-withdrawals.csv');
				$output = fopen("php://output", "w");
				fputcsv($output, array('#RECORD_TYPE_ID','BANK_CODE','ACCOUNT_ID', 'BENEFICIARY_NAME', 'CURRENCY', 'AMOUNT', 'NARRATION', 'COUNTRY'));
				
				foreach ($bulk_withdrawals as $bulk_withdrawal) {
					
					if ($withdrawal_status != "activities") {
						$withdrawal_info = DB::query("SELECT * FROM wpzs_lf_approved_withdrawals WHERE id = :bulk_withdrawal", array(':bulk_withdrawal'=>$bulk_withdrawal))[0];
					} elseif ($withdrawal_status == "activities") {
						$withdrawal_info = DB::query("SELECT * FROM approved_activity_withdrawals WHERE id = :bulk_withdrawal", array(':bulk_withdrawal'=>$bulk_withdrawal))[0];
					}

					$user = DB::query('SELECT first_name, last_name, country FROM users WHERE username=:users', array(':users'=>$withdrawal_info['username']))[0];
					$fullname = $user['first_name'] . " " . $user['last_name'];
					$country = $user['country'];

					if ($withdrawal_info['bank'] == '033') {
						$record_type = 'IFT';
					} else {
						$record_type = 'NIP';
					}

					$real_amount = $withdrawal_info['amount'];
					$currency = "naira";

					if ($country != "nigeria") {
						$real_amount = floor($withdrawal_info['amount'] / 1);
						$currency = "cedi";
					}

					$withdrawal_data = [$record_type, strval($withdrawal_info['bank']), strval($withdrawal_info['account_number']), $fullname, 'NGN', $real_amount, $withdrawal_info['narration'], $country];

					fputcsv($output, $withdrawal_data);
				}

				fclose($output);
			}
			
			if ($_POST['operation'] == "delete") {
				foreach ($bulk_withdrawals as $bulk_withdrawal) {
					if ($withdrawal_status != "activities") {
						DB::query("DELETE FROM wpzs_lf_approved_withdrawals WHERE id = :bulk_withdrawal", array(':bulk_withdrawal'=>$bulk_withdrawal));
					} elseif ($withdrawal_status == "activities") {
						DB::query("DELETE FROM approved_activity_withdrawals WHERE id = :bulk_withdrawal", array(':bulk_withdrawal'=>$bulk_withdrawal));
					}
				}

				header("Location: approved-withdrawals.php");

			}
			
			if ($_POST['operation'] == "refund") {
				foreach ($bulk_withdrawals as $bulk_withdrawal) {
					if ($withdrawal_status != "activities") {
						$withdrawals_info = DB::query("SELECT * FROM wpzs_lf_approved_withdrawals WHERE id = :bulk_withdrawal", array(':bulk_withdrawal'=>$bulk_withdrawal));
						$withdrawal_username = DB::query("SELECT username FROM wpzs_lf_approved_withdrawals WHERE id = :bulk_withdrawal", array(':bulk_withdrawal'=>$bulk_withdrawal))[0]['username'];
					} elseif ($withdrawal_status == "activities") {
						$withdrawals_info = DB::query("SELECT * FROM approved_activity_withdrawals WHERE id = :bulk_withdrawal", array(':bulk_withdrawal'=>$bulk_withdrawal));
						$withdrawal_username = DB::query("SELECT username FROM approved_activity_withdrawals WHERE id = :bulk_withdrawal", array(':bulk_withdrawal'=>$bulk_withdrawal))[0]['username'];
					}

					$get_user_id = DB::query("SELECT id FROM users WHERE username=:withdrawal_username", array(':withdrawal_username'=>$withdrawal_username))[0]['id'];

					$user = new UserController($get_user_id);

					$affiliate_id = $user->affiliate_id;
					$current_referral_earnings = $user->referral_balance;
					$current_activities_earnings = $user->points_balance;

					foreach ($withdrawals_info as $withdrawal_info) {

						if ($withdrawal_status != "activities") {
							DB::query("INSERT INTO wpzs_lf_all_withdrawals VALUES (null, :affiliate_id, :user_id, :withdrawal_username, :firstname, :lastname, :current_referral_earnings, :current_activities_earnings, :referrals, :activities, :account_number, :bank, :withdrawal_type)", array(':affiliate_id'=>$affiliate_id, ':user_id'=>$get_user_id, ':withdrawal_username'=>$withdrawal_username, ':firstname'=>$withdrawal_info['firstname'], ':lastname'=>$withdrawal_info['lastname'], ':current_referral_earnings'=>$current_referral_earnings, ':current_activities_earnings'=>$current_activities_earnings, ':referrals'=>$withdrawal_info['referrals'], ':activities'=>$withdrawal_info['activities'], ':account_number'=>$withdrawal_info['account_number'], ':bank'=>$withdrawal_info['bank'], ':withdrawal_type' => $withdrawal_info['type']));
							if ($withdrawal_info['type'] == "wallet") {
								DB::query("UPDATE affiliates SET wallet_balance = wallet_balance + :referrals WHERE user_id=:get_user_id", array(':referrals'=>$withdrawal_info['referrals'], ':get_user_id'=>$get_user_id));
							} else {
								DB::query("UPDATE affiliates SET referral_balance = referral_balance + :referrals WHERE user_id=:get_user_id", array(':referrals'=>$withdrawal_info['referrals'], ':get_user_id'=>$get_user_id));
							}
						}

						if ($withdrawal_status == "activities") {
							DB::query("INSERT INTO all_activity_withdrawals VALUES (null, :affiliate_id, :user_id, :withdrawal_username, :firstname, :lastname, :current_referral_earnings, :current_activities_earnings, :referrals, :activities, :account_number, :bank)", array(':affiliate_id'=>$affiliate_id, ':user_id'=>$get_user_id, ':withdrawal_username'=>$withdrawal_username, ':firstname'=>$withdrawal_info['firstname'], ':lastname'=>$withdrawal_info['lastname'], ':current_referral_earnings'=>$current_referral_earnings, ':current_activities_earnings'=>$current_activities_earnings, ':referrals'=>$withdrawal_info['referrals'], ':activities'=>$withdrawal_info['activities'], ':account_number'=>$withdrawal_info['account_number'], ':bank'=>$withdrawal_info['bank']));
						}

						DB::query('UPDATE affiliates SET points_balance=points_balance+:activities WHERE user_id=:user_id', array(':activities'=>$withdrawal_info['activities'], ':user_id'=>$get_user_id));

						if ($withdrawal_status != "activities") {
							DB::query("DELETE FROM wpzs_lf_approved_withdrawals WHERE username = :withdrawal_info", array(':withdrawal_info'=>$withdrawal_info['username']));
						} elseif ($withdrawal_status == "activities") {
							DB::query("DELETE FROM approved_activity_withdrawals WHERE username = :withdrawal_info", array(':withdrawal_info'=>$withdrawal_info['username']));
						}
						
						DB::query("DELETE FROM withdrawal_history WHERE username = :withdrawal_info", array(':withdrawal_info'=>$withdrawal_info['username']));
						
						echo "refund success!";
					}
				}

				if ($withdrawal_status != "activities") {
					header("Location: approved-withdrawals.php");
				} elseif ($withdrawal_status == "activities") {
					header("Location: approved-activity-withdrawals.php");
				}
				
			}
		}
	} else {
		header("Location: login.php");
	}
?>