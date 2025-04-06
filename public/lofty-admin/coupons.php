<?php
	include "header.php";

	use App\Framework\Database\Database as DB;
	
	if ($role != "lofty-super-admin" && $userid != 4) {
		header("Location: index.php");
	}
?>
<div class="coupon-page page">
	<?php
		if (isset($_GET['action']) == "create") {
			include "create-coupon.php";
		} elseif (isset($_GET['edit']) == "coupon") {
			include "edit-coupon.php";
		} else { 
			if (isset($_GET['query'])) {
				$num_of_items = count(DB::query("SELECT id FROM coupons WHERE name=:name", array(':name'=>$_GET['query'])));
				$num_of_items_per_page = 200;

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
				$coupons = DB::query('SELECT * FROM coupons WHERE name=:name LIMIT '.$page_limit.'', array(':name'=>$_GET['query']));
			} else {
				$num_of_items = count(DB::query("SELECT id FROM coupons"));
				$num_of_items_per_page = 200;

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

				$coupons = DB::query('SELECT * FROM coupons ORDER BY id DESC limit '.$page_limit.'');
			}


			if ($role == "lofty-super-admin" || $userid == 4) { ?>
				<a style="display: inline-block; margin-bottom: 20px; background-color: #606; border-radius: 4px; padding: 10px 20px; color: #fff;" href="coupon-stats.php">coupon insite</a>
				<a style="display: inline-block; margin-bottom: 20px; background-color: #ff6633; border-radius: 4px; padding: 10px 20px; color: #fff;" href="coupon-batch.php">coupon batch</a>
			<?php }
	?>


			<div class="page-header"><h2>Coupons</h2> <a href="coupons.php?action=create">add new</a></div>

			<div class="header-section">
				<h6><?php echo count($coupons); ?> Items</h6>
				<form method="GET" action="coupons.php">
					<input type="text" name="query">
					<button type="submit" name="search">search</button>
				</form>
			</div>
		<form method="POST" action="export-coupon.php">
			<div class="table-wrapper">
				<table>
					<thead>
						<tr>
							<th>ID</th>
							<th>name</th>
							<th>value</th>
							<th>Type</th>
							<th>vendor</th>
							<th>Status</th>
							<th>Used By</th>
							<th>Action</th>
						</tr>
					</thead>

					<tbody>
						<?php
							foreach ($coupons as $coupon) {
								echo '<tr>
										<td>'.$coupon["id"].'</td>
										<td>'.$coupon["name"].'</td>
										<td>'.$coupon["value"].'</td>
										<td>'.$coupon["type"].'</td>
										<td>'.$coupon["vendor"].'</td>
										<td>'.$coupon["status"].'</td>
										<td>'.$coupon["used_by"].'</td>
										<td><a href="coupons.php?edit=coupon&couponid='.$coupon["id"].'">edit</a></td>
									</tr>';
							}
						?>
					</tbody>
					<tfoot>
						<tr>
							<th>ID</th>
							<th>name</th>
							<th>value</th>
							<th>vendor</th>
							<th>Type</th>
							<th>Status</th>
							<th>Used By</th>
							<th>Action</th>
						</tr>
					</tfoot>
				</table>
			</div>
			<div class="tableform-nav">
				<div class="bulk-select">
					<select name="operation">
						<option value="no-action">Bulk action</option>
						<option value="export-selected">export selected</option>
						<option value="export-active">export active</option>
						<option value="export-last-1000">export last 1000</option>
						<option value="export-used">export used</option>
						<option value="export-all">export all</option>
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
							<a class="first-page" href="coupons.php?page_number=1">
								<span aria-hidden="true">«</span>
							</a>
							<a class="next-page" href="coupons.php?page_number=<?php echo $current_page-1; ?>">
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
							<a class="next-page" href="coupons.php?page_number=<?php echo $current_page+1; ?>">
								<span aria-hidden="true">›</span>
							</a>
							<a class="last-page" href="coupons.php?page_number=<?php echo $number_of_pages; ?>">
								<span aria-hidden="true">»</span>
							</a>
						<?php }?>
					</div>
				</div>
			</div>
		</form>
	<?php } ?>
</div>

<?php 
	include "footer.php";
?>