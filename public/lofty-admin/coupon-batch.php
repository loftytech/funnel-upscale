<?php
	include "header.php";
	include '../../app/Framework/Utilities/Upload.php';
	include '../../app/Framework/Model/BaseModel.php';
	include '../../app/Models/ShareHolderModel.php';
	include '../../app/Models/UserModel.php';
	include '../../app/Models/AffiliateModel.php';
	include '../../app/Controllers/Controller.php';
	include '../../app/Controllers/UserController.php';

    use App\Framework\Database\Database as DB;
	use App\Models\CouponModel;
	use App\Models\CouponVendor;
	use App\Models\CouponVendorBatch;
	use App\Models\ReferralModel;

	$message = "";

	if ($role != "lofty-super-admin" && $userid != 4) {
		header("Location: index.php");
	}

	$ReferralModel = new ReferralModel();
	$CouponVendor = new CouponVendor();
	$CouponModel = new CouponModel();
	$CouponVendorBatch = new CouponVendorBatch();


	$coupon_vendors = $CouponVendor->get();

	$filter_query="";
	

	if (isset($_POST['apply'])) {
		if ($_POST['operation'] == "export-selected") {

			ob_end_clean();
			$bulk_items = $_POST['checkbox'];
			header('Content-Type: text/csv; charset=utf-8');
			header('Content-Disposition: attachment; filename=anchor-coupon-batch-stats.csv');
			$output = fopen("php://output", "w");
			fputcsv($output, array('Vendor', 'Package', 'Value', 'Coupons', 'Date', 'Time'));
			foreach ($bulk_items as $bulk_item) {
				$coupon_info = $CouponVendorBatch->where('id', $bulk_item)->first();

				$coupon_data = [$coupon_info->vendor_name, $coupon_info->type, $coupon_info->value, $coupon_info->no_coupon, date("d M, Y", strtotime($coupon_info->date_created)), date("h:ia", strtotime($coupon_info->date_created))];
				fputcsv($output, $coupon_data);
			}
			fclose($output);

			exit;
		}


		if ($_POST['operation'] == "no-action") {
			header("Location: coupon-batch.php");
		}
	}

	if (isset($_GET['coupon-vendor']) && $_GET['coupon-vendor'] != "none") {
		$vendor_username = $_GET['coupon-vendor'];
		// $vendor = $CouponVendor->where("username", $vendor_username)->first();
		$filter_query = "?coupon-vendor=".$vendor_username;
		
		$total_pro_codes = $CouponModel->where('type', "anchor-pro")->and('vendor', $vendor_username)->count();
		$total_lite_codes = $CouponModel->where('type', "anchor-lite")->and('vendor', $vendor_username)->count();
		$active_pro_codes = $CouponModel->where('type', "anchor-pro")->and('status', 'active')->and('vendor', $vendor_username)->count();
		$active_lite_codes = $CouponModel->where('type', "anchor-lite")->and('status', 'active')->and('vendor', $vendor_username)->count();
		$used_pro_codes = $CouponModel->where('type', "anchor-pro")->and('status', 'used')->and('vendor', $vendor_username)->count();
		$used_lite_codes = $CouponModel->where('type', "anchor-lite")->and('status', 'used')->and('vendor', $vendor_username)->count();


		$fx_total_pro_codes = $CouponModel->where('type', "fx-anchor-pro")->and('vendor', $vendor_username)->count();
		$fx_total_lite_codes = $CouponModel->where('type', "fx-anchor-lite")->and('vendor', $vendor_username)->count();
		$fx_active_pro_codes = $CouponModel->where('type', "fx-anchor-pro")->and('status', 'active')->and('vendor', $vendor_username)->count();
		$fx_active_lite_codes = $CouponModel->where('type', "fx-anchor-lite")->and('status', 'active')->and('vendor', $vendor_username)->count();
		$fx_used_pro_codes = $CouponModel->where('type', "fx-anchor-pro")->and('status', 'used')->and('vendor', $vendor_username)->count();
		$fx_used_lite_codes = $CouponModel->where('type', "fx-anchor-lite")->and('status', 'used')->and('vendor', $vendor_username)->count();
		
		$total_coupon = $CouponModel->where('vendor', $vendor_username)->count();
		$today_coupon = DB::query('SELECT count(*) FROM coupons WHERE vendor=:vendor AND date_created >= now() - INTERVAL 1 DAY', [':vendor'=>$vendor_username])[0]["count(*)"];


		if (isset($_GET['from-date']) && isset($_GET['to-date']) && $_GET['from-date'] && $_GET['to-date']) {
			$start_date = $_GET['from-date'];
			$end_date = $_GET['to-date'];
			
			$filter_query = "?coupon-vendor=".$vendor_username."&from-date=".$_GET['from-date']."&to-date=".$_GET['to-date'];

			$num_of_items = $CouponVendorBatch->where('vendor_name', $vendor_username)->between("date_created", $start_date, $end_date)->order()->count();
			$num_of_items_per_page = 20;

			$number_of_pages = ceil($num_of_items/$num_of_items_per_page);

			if (!isset($_GET['page_number'])) {
				$page = 1;
				$current_page = 1;
			} else {
				$page = $_GET['page_number'];
				$current_page = $_GET['page_number'];
			}

			$starting_limit_number = ($page-1)*$num_of_items_per_page;
			$page_limit = $starting_limit_number . " , " . $num_of_items_per_page;

			$coupons = $CouponVendorBatch->where('vendor_name', $vendor_username)->between("date_created", $start_date, $end_date)->order()->get();
		} else {
			$num_of_items = $CouponVendorBatch->where('vendor_name', $vendor_username)->order()->count();
			$num_of_items_per_page = 20;

			$number_of_pages = ceil($num_of_items/$num_of_items_per_page);

			if (!isset($_GET['page_number'])) {
				$page = 1;
				$current_page = 1;
			} else {
				$page = $_GET['page_number'];
				$current_page = $_GET['page_number'];
			}

			$starting_limit_number = ($page-1)*$num_of_items_per_page;
			$page_limit = $starting_limit_number . " , " . $num_of_items_per_page;

			$coupons = $CouponVendorBatch->where('vendor_name', $vendor_username)->order()->get();
		}
	} else {
		
		$total_coupon = $CouponModel->count();
		$today_coupon = DB::query('SELECT count(*) FROM coupons WHERE date_created >= now() - INTERVAL 1 DAY', [])[0]["count(*)"];

		
		$total_pro_codes = $CouponModel->where('type', "anchor-pro")->count();
		$total_lite_codes = $CouponModel->where('type', "anchor-lite")->count();
		$active_pro_codes = $CouponModel->where('type', "anchor-pro")->and('status', 'active')->count();
		$active_lite_codes = $CouponModel->where('type', "anchor-lite")->and('status', 'active')->count();
		$used_pro_codes = $CouponModel->where('type', "anchor-pro")->and('status', 'used')->count();
		$used_lite_codes = $CouponModel->where('type', "anchor-lite")->and('status', 'used')->count();


		$fx_total_pro_codes = $CouponModel->where('type', "fx-anchor-pro")->count();
		$fx_total_lite_codes = $CouponModel->where('type', "fx-anchor-lite")->count();
		$fx_active_pro_codes = $CouponModel->where('type', "fx-anchor-pro")->and('status', 'active')->count();
		$fx_active_lite_codes = $CouponModel->where('type', "fx-anchor-lite")->and('status', 'active')->count();
		$fx_used_pro_codes = $CouponModel->where('type', "fx-anchor-pro")->and('status', 'used')->count();
		$fx_used_lite_codes = $CouponModel->where('type', "fx-anchor-lite")->and('status', 'used')->count();


		$num_of_items = $CouponModel->count();
		$num_of_items_per_page = 20;

		$number_of_pages = ceil($num_of_items/$num_of_items_per_page);

		if (!isset($_GET['page_number'])) {
			$page = 1;
			$current_page = 1;
		} else {
			$page = $_GET['page_number'];
			$current_page = $_GET['page_number'];
		}

		$starting_limit_number = ($page-1)*$num_of_items_per_page;
		$page_limit = $starting_limit_number . " , " . $num_of_items_per_page;

		if (isset($_GET['from-date']) && isset($_GET['to-date']) && $_GET['from-date'] && $_GET['to-date']) {
			$start_date = $_GET['from-date'];
			$end_date = $_GET['to-date'];
			
			$filter_query = "?from-date=".$_GET['from-date']."&to-date=".$_GET['to-date'];

			$num_of_items = $CouponModel->between("date_created", $start_date, $end_date)->count();
			$num_of_items_per_page = 20;

			$number_of_pages = ceil($num_of_items/$num_of_items_per_page);

			if (!isset($_GET['page_number'])) {
				$page = 1;
				$current_page = 1;
			} else {
				$page = $_GET['page_number'];
				$current_page = $_GET['page_number'];
			}

			$starting_limit_number = ($page-1)*$num_of_items_per_page;
			$page_limit = $starting_limit_number . " , " . $num_of_items_per_page;

			$coupons = $CouponVendorBatch->between("date_created", $start_date, $end_date)->order()->get();
		} else {
			$num_of_items = $CouponVendorBatch->count();
			$num_of_items_per_page = 20;

			$number_of_pages = ceil($num_of_items/$num_of_items_per_page);

			if (!isset($_GET['page_number'])) {
				$page = 1;
				$current_page = 1;
			} else {
				$page = $_GET['page_number'];
				$current_page = $_GET['page_number'];
			}

			$starting_limit_number = ($page-1)*$num_of_items_per_page;
			$page_limit = $starting_limit_number . " , " . $num_of_items_per_page;

			$coupons = $CouponVendorBatch->order()->get();
		}
	}
?>

<div class="contest-page page">
	<div class="stats-box">
		<?php if (isset($_GET['coupon-vendor']) && $_GET['coupon-vendor'] != "none") { ?>
			<h2>States for vendor: <?php echo $_GET['coupon-vendor']; ?></h2>
		<?php } ?>
		<ul>
			<li>
				<b>Total Coupons</b>
				<span><?php echo $total_coupon; ?></span>
			</li>
			<li>
				<b>Today's Coupons</b>
				<span><?php echo $today_coupon; ?></span>
			</li>
			<li>
				<b>Total Anchor pro coupons</b>
				<span><?php echo $total_lite_codes; ?></span>
			</li>
			<li>
			<b>Total Anchor lite coupons</b>
				<span><?php echo $total_lite_codes; ?></span>
			</li>
			<li>
				<b>Total Anchor pro coupons (fx)</b>
				<span><?php echo $fx_total_pro_codes; ?></span>
			</li>
			<li>
				<b>Total Anchor lite coupons (fx)</b>
				<span><?php echo $fx_total_lite_codes; ?></span>
			</li>
		</ul>
	</div>
    <div class="header-section">
        <h6><?php echo count((array) $coupons); ?> Items</h6>
        <form style="align-items: center; gap: 10px;" method="GET" action="coupon-batch.php<?php echo $filter_query; ?>">
            <span>From</span>
            <input type="date" name="from-date" value="<?php echo $_GET['from-date'] ?? ""; ?>">
            <span>To</span>
            <input type="date" name="to-date" value="<?php echo $_GET['to-date'] ?? ""; ?>">
			<select name="coupon-vendor">
				<option value="none">-- select vendor --</option>
					<option <?php echo (isset($_GET['coupon-vendor']) && $_GET['coupon-vendor'] == "admin") ? "selected" : ""; ?> value="admin">Admin</option>
				<?php foreach ($coupon_vendors as $coupon_vendor) { ?>
					<option <?php echo (isset($_GET['coupon-vendor']) && $_GET['coupon-vendor'] == $coupon_vendor->username) ? "selected" : ""; ?> value="<?php echo $coupon_vendor->username; ?>"><?php echo $coupon_vendor->username; ?></option>
				<?php } ?>
			</select>
            <button type="submit" name="filter">filter</button>
        </form>
    </div>
	
    <form action="coupon-batch.php" method="POST" >
        <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
							<th>
								<input class="check-all" type="checkbox">
							</th>
							<th>ID</th>
							<th>Vendor</th>
							<th>Package</th>
							<th>Value</th>
							<th>Coupons</th>
							<th>created by</th>
							<th>Date</th>
							<th>Time</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                            foreach ($coupons as $key => $coupon) {
                                echo '<tr>
										<td>
											<input type="checkbox" class="selected-box" name="checkbox[]" value="'.$coupon->id.'">
										</td>
                                        <td>'.$coupon->id.'</td>
                                        <td>'.$coupon->vendor_name.'</td>
                                        <td>'.$coupon->type.'</td>
                                        <td>'.$coupon->value.'</td>
                                        <td>'.$coupon->no_coupon.'</td>
                                        <td>'.$coupon->author.'</td>
                                        <td>'.date("d M, Y", strtotime($coupon->date_created)).'</td>
                                        <td>'.date("h:ia", strtotime($coupon->date_created)).'</td>
                                    </tr>';
                            }
                        ?>
                    </tbody>
                    <tfoot>
                        <tr>
							<th>
								<input class="check-all-2" type="checkbox">
							</th>
							<th>ID</th>
							<th>Vendor</th>
							<th>Package</th>
							<th>Value</th>
							<th>Coupons</th>
							<th>created by</th>
							<th>Date</th>
							<th>Time</th>
                        </tr>
                    </tfoot>
                </table>
            </div>


            <div class="tableform-nav">
                <div class="bulk-select">
                    <select name="operation">
                        <option value="no-action">Bulk action</option>
						<option value="export-selected">export selected</option>
                        <option value="export-data">export</option>
                    </select>
                    <button class="button" type="submit" name="apply">Apply</button>
                </div>
                <div class="table-nav-wrapper">
                    <div class="tablenav-pages">
                        <span class="displaying-num">
                            <?php
                                if ($num_of_items <= 1) {
                                    echo $num_of_items. " item ";
                                } else {
                                    echo $num_of_items. " items ";
                                }
                            ?>
                        </span>
                        <?php if($current_page == 1) { ?>
                            <span class="tablenav-pages-navspan" aria-hidden="true">«</span>
                            <span class="tablenav-pages-navspan" aria-hidden="true">‹</span>
                        <?php } else { ?>
                            <a class="first-page" href="coupon-batch.php<?php echo $filter_query ? $filter_query . "&" : "?"; ?>page_number=1">
                                <span aria-hidden="true">«</span>
                            </a>
                            <a class="next-page" href="coupon-batch.php<?php echo $filter_query ? $filter_query . "&" : "?"; ?>page_number=<?php echo $current_page-1; ?>">
                                <span aria-hidden="true">‹</span>
                            </a>
                        <?php }?>

                        <span id="table-paging" class="paging-input">
                            <span class="tablenav-paging-text"><?php echo $page; ?> of <span class="total-pages"><?php echo $number_of_pages; ?></span></span>
                        </span>
                        <?php if($current_page == $number_of_pages) { ?>
                            <span class="tablenav-pages-navspan" aria-hidden="true">›</span>
                            <span class="tablenav-pages-navspan" aria-hidden="true">»</span>
                        <?php } else { ?>
                            <a class="next-page" href="coupon-batch.php<?php echo $filter_query ? $filter_query . "&" : "?"; ?>page_number=<?php echo $current_page+1; ?>">
                                <span aria-hidden="true">›</span>
                            </a>
                            <a class="last-page" href="coupon-batch.php<?php echo $filter_query ? $filter_query . "&" : "?"; ?>page_number=<?php echo $number_of_pages; ?>">
                                <span aria-hidden="true">»</span>
                            </a>
                        <?php }?>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
<?php
	include "footer.php";
?>

<script type="text/javascript">

	let checkedBOX = false;
	let items = document.getElementsByName('checkbox[]');

	let selectAll = document.querySelector('.check-all');
	let selectAll2 = document.querySelector('.check-all-2');

	selectAll.addEventListener('click', function() {
		if (checkedBOX == false) {
	        for (let i = 0; i < items.length; i++) {
	            if (items[i].type == 'checkbox')
	                items[i].checked = true;
	        }
	        checkedBOX = true;
		} else {
	        for (let i = 0; i < items.length; i++) {
	            if (items[i].type == 'checkbox')
	                items[i].checked = false;
	        }
	        checkedBOX = false;
		}
	});

	selectAll2.addEventListener('click', function() {
		if (checkedBOX == false) {
	        for (let i = 0; i < items.length; i++) {
	            if (items[i].type == 'checkbox')
	                items[i].checked = true;
	        }
	        checkedBOX = true;
		} else {
	        for (let i = 0; i < items.length; i++) {
	            if (items[i].type == 'checkbox')
	                items[i].checked = false;
	        }
	        checkedBOX = false;
		}
	});
</script>

<style>
	.stats-box {
		display: flex;
		gap: 20px;
		flex-wrap: wrap;
		margin-bottom: 20px;
	}

	.stats-box h2{
		font-size: 20px;
		font-weight: 600;
		color: #222;
	}

	.stats-box ul {
		display: flex;
		gap: 20px;
		flex-wrap: wrap;
	}
	
	.stats-box ul li {
		display: flex;
		flex-direction: column;
		justify-content: space-between;
		gap: 20px;
		padding: 20px;
		border-radius: 10px;
		width: calc(50% - 10px);
		background-color: #fff;
		border: 1px solid #ccc;
	}

	.stats-box ul li b {
		font-size: 16px;
		font-weight: 600;
		color: #222;
	}

	.stats-box ul li span {
		font-size: 20px;
		font-weight: 400;
		color: #5d5b5b;
	}

	@media screen and (min-width: 880px) {
		.stats-box ul li {
			width: calc(33.33% - 13.33px);
		}
	}

	th {
		white-space: nowrap;
	}
</style>