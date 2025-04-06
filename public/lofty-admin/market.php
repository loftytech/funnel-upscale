<?php
	include "header.php";
	include '../../app/Framework/Utilities/Upload.php';
	include '../../app/Framework/Model/BaseModel.php';
	include '../../app/Models/EbookModel.php';

	use App\Framework\Database\Database as DB;
	use App\Models\Product;

	$message = "";
	$ebook = new Product();

	if ($role == "lofty-sub-admin") {
		header("Location: index.php");
	}

	if (isset($_POST['apply']) && isset($_POST['checkbox'])) {
		$approval_ids = $_POST['checkbox'];
		if ($_POST['operation'] == "approve") {
			foreach ($approval_ids as $approval_id) {
				$ebook->where('id', $approval_id)->update([
					'status'=>'active'
				]);
			}
		}
		if ($_POST['operation'] == "pending") {
			foreach ($approval_ids as $approval_id) {
				$ebook->where('id', $approval_id)->update([
					'status'=>'pending'
				]);
			}
		}

		if ($_POST['operation'] == "delete") {
			foreach ($approval_ids as $approval_id) {
				$ebook->where('id', $approval_id)->remove();
			}
		}

		echo "success";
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
		$ebooks = DB::query('SELECT * FROM products WHERE title=:query', array(':query'=>$_GET['query']));

	} else {
		$num_of_items = $ebook->count();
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

		$ebooks = $ebook->limit($page_limit)->order()->get();

	}
?>
<div class="page">
	<h2>Market Place</h2>

	<div class="header-section">
		<h6><?php echo count((array) $ebooks); ?> Items</h6>
		<form method="GET" action="market.php">
			<input type="text" name="query">
			<button type="submit" name="search">search</button>
		</form>
	</div>
<form method="POST" action="market.php">
	<div class="table-wrapper">
		<table>
			<thead>
				<tr>
					<th>
						<input class="check-all" type="checkbox">
					</th>
					<th>ID</th>
					<th>Cover</th>
					<th>Title</th>
					<th>Price</th>
					<th>status</th>
				</tr>
			</thead>

			<tbody>
				<?php
					foreach ($ebooks as $ebook_data) {
						$img_url = "/assets/img/default-img.png";
						if ($ebook_data->preview) {
							$img_url = '/assets/files/img/'.$ebook_data->preview;
						}

						echo '<tr>
								<td>
									<input type="checkbox" class="selected-box" name="checkbox[]" value="'.$ebook_data->id.'">
								</td>
								<td>'.$ebook_data->id.'</td>
								<td><img src="'.$img_url.'" alt="cover" /></td>
								<td>'.$ebook_data->title.'</td>
								<td>$'.round($ebook_data->price/500, 2).'</td>
								<td>'.$ebook_data->status.'</td>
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
					<th>Cover</th>
					<th>Title</th>
					<th>Price</th>
					<th>status</th>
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