<?php
	include "header.php";
	include '../../app/Framework/Utilities/Upload.php';
	include '../../app/Framework/Model/BaseModel.php';
	include '../../app/Models/UserModel.php';
	include '../../app/Models/AffiliateModel.php';
	include '../../app/Controllers/Controller.php';
	include '../../app/Controllers/UserController.php';
	include '../../app/Controllers/AffiliateController.php';

	use App\Controllers\UserController;
	use App\Framework\Database\Database as DB;

	$message = "";

	if (isset($_GET['query'])) {
		$num_of_items = DB::query('SELECT count(id) FROM users WHERE username LIKE :query OR phone like :query OR email like :query', array(':query'=>$_GET['query']))[0]["count(id)"];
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

		$search_pattern = "%" . $_GET['query'] . "%";

		$users = DB::query('SELECT * FROM users WHERE username LIKE :query OR phone like :query OR email like :query', array(':query'=>$search_pattern));
	} else {
		$num_of_items = DB::query("SELECT count(id) FROM users")[0]["count(id)"];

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

		

		if ($role == "lofty-super-admin") {
			$users = DB::query('SELECT * FROM users LIMIT '.$page_limit.'');
		} else {
			$users = DB::query('SELECT * FROM users WHERE id > 1 LIMIT '.$page_limit.'');
		}
	}
?>
<div class="contest-page page">
	<h2>Users</h2>

	<div class="header-section">
		<h6><?php echo count($users); ?> Items</h6>
		<form method="GET" action="users.php">
			<input type="text" name="query">
			<button type="submit" name="search">search</button>
		</form>
	</div>
	<form method="POST" action="user-data.php">
		<div class="table-wrapper">
			<table>
				<thead>
					<tr>
						<th>
							<input class="check-all" type="checkbox">
						</th>
						<th>Id</th>
						<th>username</th>
						<th>Full name</th>
						<th>email</th>
						<th>phone</th>
						<th>package</th>
						<th>country</th>
						<th>reg code</th>
						<th>actions</th>
					</tr>
				</thead>

				<tbody>
					<?php
						foreach ($users as $user) {

							$affiliate = new UserController($user["id"]);

							if ($user["id"] > 1) {
								echo '<tr>
									<td>
										<input type="checkbox" class="selected-box" name="checkbox[]" value="'.$user["id"].'">
									</td>
									<td class=\"column-columnname\">'.$user["id"].'</td>
									<td>'.$user["username"].'</td>
									<td>'.$user['first_name'] . " ". $user['last_name'] .'</td>
									<td>'.$user["email"].'</td>
									<td>'.$user["phone"].'</td>
									<td>'.$user["type"].'</td>
									<td>'.$user["country"].'</td>
									<td>'.$affiliate->coupon.'</td>
									<td><a href="user-profile.php?edit&user='.$user["id"].'">edit</a></td>
								</tr>';
							}
						}
					?>
				</tbody>
				<tfoot>
					<tr>
						<th>
							<input class="check-all-2" type="checkbox">
						</th>
						<th>Id</th>
						<th>username</th>
						<th>Full name</th>
						<th>email</th>
						<th>phone</th>
						<th>package</th>
						<th>country</th>
						<th>reg code</th>
						<th>actions</th>
					</tr>
				</tfoot>
			</table>
		</div>

	<div class="tableform-nav">
		<div class="bulk-select">
			<select name="operation">
				<option value="no-action">Bulk action</option>
				<option value="export-data">export</option>
				<option value="export-emails">export emails</option>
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
					<a class="first-page" href="users.php?page_number=1">
						<span aria-hidden="true">«</span>
					</a>
					<a class="next-page" href="users.php?page_number=<?php echo $current_page-1; ?>">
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
					<a class="next-page" href="users.php?page_number=<?php echo $current_page+1; ?>">
						<span aria-hidden="true">›</span>
					</a>
					<a class="last-page" href="users.php?page_number=<?php echo $number_of_pages; ?>">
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