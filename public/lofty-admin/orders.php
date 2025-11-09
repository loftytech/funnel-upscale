<?php
	include "header.php";
	include '../../app/Framework/Utilities/Upload.php';
	include '../../app/Framework/Model/BaseModel.php';

	use App\Framework\Database\Database as DB;
	use App\Models\Account;
	use App\Models\Category;
	use App\Models\Order;
	use App\Models\PurchasedAccount;
	use App\Models\UserModel;

	$message = "";
	$Order = new Order();
	$Account = new Account();
	$Category = new Category();
	$User = new UserModel();
	$PurchasedAccount = new PurchasedAccount();

	if ($role == "lofty-sub-admin") {
		header("Location: index.php");
	}

	function removeItemsByCount(array $list, int $count): array {
		// Ensure we don't exceed the array length
		$count = min($count, count($list));
	
		// Get the items to remove
		$removed = array_slice($list, 0, $count);
	
		// Get the remaining items
		$modified = array_slice($list, $count);
	
		return [
			'modified' => $modified,
			'removed' => $removed
		];
	}

	if (isset($_POST['apply']) && isset($_POST['checkbox'])) {
		$approval_ids = $_POST['checkbox'];
		if ($_POST['operation'] == "approve") {
			foreach ($approval_ids as $approval_id) {
				$order = $Order->where('id', $approval_id)->first();
				$account = $Account->where('id', $order->account_id)->first();
				if ($order->status != "paid") {

					if ($order->quantity > $account->stock) {
						echo "Quantity more than available stock: $account->stock for product id: $approval_id <br />";
					}
	
					
					$acount_list_arr = json_decode($account->body);
					$acct_arr = removeItemsByCount($acount_list_arr, $order->quantity);
					
					
					$stock = count($acct_arr["modified"]);
					$Account->where('id', $order->account_id)->update([
						"body" => json_encode($acct_arr["modified"]),
						"stock"=> $stock,
						"status" => $stock > 0 ? "in_stock" : "out_of_stock"
					]);
	
					$PurchasedAccount->create([
						"id" => null,
						"order_id" => $order->id,
						"user_id" => $order->user_id,
						"type" => $order->type,
						"price" => $account->price,
						"category" => $account->category,
						"category_id" => $account->category_id,
						"body" => json_encode($acct_arr["removed"]),
						"num_acct" => count($acct_arr["removed"])
					]);
	
					$Order->where('id', $approval_id)->update([
						'status'=>'paid'
					]);
					
					echo "success";
					
				} else {
					echo "order already marked as paid!";
				}
			}
		}
		if ($_POST['operation'] == "pending") {
			foreach ($approval_ids as $approval_id) {
				$Order->where('id', $approval_id)->update([
					'status'=>'pending'
				]);
			}

			
			echo "success";
		}

		if ($_POST['operation'] == "delete") {
			foreach ($approval_ids as $approval_id) {
				$Order->where('id', $approval_id)->remove();
			}
			
			echo "success";
		}

	}

	if (isset($_GET['query'])) {
		$num_of_items = count(DB::query('SELECT id FROM products WHERE title=:query', array(':query'=>$_GET['query'])));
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
		$orders = DB::query('SELECT * FROM products WHERE title=:query', array(':query'=>$_GET['query']));

	} else {
		$num_of_items = $Order->count();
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

		$orders = $Order->limit($page_limit)->order()->get();

	}
?>
<div class="page">
	<h2>Market Place</h2>

	<div class="header-section">
		<h6><?php echo count((array) $orders); ?> Items</h6>
		<form method="GET" action="orders.php">
			<input type="text" name="query">
			<button type="submit" name="search">search</button>
		</form>
	</div>
<form method="POST" action="orders.php">
	<div class="table-wrapper">
		<table>
			<thead>
				<tr>
					<th>
						<input class="check-all" type="checkbox">
					</th>
					<th>ID</th>
					<th>Full name</th>
					<th>Type</th>
					<th>Category</th>
					<th>Quantity</th>
					<th>Price</th>
					<th>Total</th>
					<th>Status</th>
				</tr>
			</thead>

			<tbody>
				<?php
					foreach ($orders as $order) {
						$account = $Account->where('id', $order->account_id)->first();
						$user = $User->where('id', $order->user_id)->first();

						echo '<tr>
								<td>
									<input type="checkbox" class="selected-box" name="checkbox[]" value="'.$order->id.'">
								</td>
								<td>'.$order->id.'</td>
								<td>'.$user->first_name . ' ' . $user->last_name .'</td>
								<td>'.$order->type.'</td>
								<td>'.$account->category.'</td>
								<td>'.$order->quantity.'</td>
								<td>'.$order->price.'</td>
								<td>'.$order->total.'</td>
								<td>'.$order->status.'</td>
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
					<th>Full name</th>
					<th>Type</th>
					<th>Category</th>
					<th>Quantity</th>
					<th>Price</th>
					<th>Total</th>
					<th>Status</th>
				</tr>
			</tfoot>
		</table>
	</div>

	<div class="tableform-nav">
		<div class="bulk-select">
			<select name="operation">
				<option value="no-action">Bulk action</option>
				<option value="approve">Approve</option>
				<option value="pending">Pending</option>
				<option value="delete">Delete</option>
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
					<a class="first-page" href="wave-offers.php?page_number=1">
						<span aria-hidden="true">«</span>
					</a>
					<a class="next-page" href="wave-offers.php?page_number=<?php echo $current_page-1; ?>">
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
					<a class="next-page" href="wave-offers.php?page_number=<?php echo $current_page+1; ?>">
						<span aria-hidden="true">›</span>
					</a>
					<a class="last-page" href="wave-offers.php?page_number=<?php echo $number_of_pages; ?>">
						<span aria-hidden="true">»</span>
					</a>
				<?php }?>
			</div>
		</div>
	</div>
</form>
</div>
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

<?php
	include "footer.php";
?>