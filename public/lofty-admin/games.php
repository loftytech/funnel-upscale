<?php
	include "header.php";
	include '../../app/Framework/Utilities/Upload.php';
	include '../../app/Framework/Model/BaseModel.php';
	include '../../app/Models/GameModel.php';
	include '../../app/Models/UserModel.php';
	include '../../app/Models/AffiliateModel.php';
	include '../../app/Controllers/Controller.php';
	include '../../app/Controllers/UserController.php';

	use App\Controllers\UserController;
	use App\Framework\Database\Database as DB;
	use App\Models\AffiliateModel;
	use App\Models\GameModel;

	$message = "";
	$Game = new GameModel();
	$Affiliate = new AffiliateModel();

	if ($role == "lofty-sub-admin") {
		header("Location: index.php");
	}

	if (isset($_POST["credit-winner"])) {
		if (isset($_POST["color-result"]) && isset($_POST["number-result"]) && count($_POST["color-result"]) > 0 && count($_POST["number-result"]) > 0) {
			$bonus = 0.5;
			if (isset($_POST["game-bonus"]) && !empty($_POST["game-bonus"])) {
				$bonus = intval($_POST["game-bonus"] )/ 100;
			}

			$result_arr = array_merge($_POST["color-result"], $_POST["number-result"]);
			
			$color_str = implode('\', \'', $result_arr);

			$color_result = implode(', ', $_POST["color-result"]);
			$number_result = implode(', ', $_POST["number-result"]);
			// print_r("<pre>");
			// print($color_str);
			// exit;
			$color_str_val = "'" . $color_str . "'"; 

			DB::query('UPDATE games SET status = "won" WHERE prediction IN ('.$color_str_val.') AND tag = :game_tag', [':game_tag'=>$_POST["game-tag"]]);
			DB::query('UPDATE games SET status = "lost" WHERE prediction NOT IN ('.$color_str_val.') AND tag = :game_tag', [':game_tag'=>$_POST["game-tag"]]);

			$winners = $Game->where("status", "won")->and('tag', $_POST["game-tag"])->and('result', "none")->get();

			$Game->where('tag', $_POST["game-tag"])->and('type', 'color')->update([
				"result"=>$color_result
			]);
			$Game->where('tag', $_POST["game-tag"])->and('type', 'number')->update([
				"result"=>$number_result
			]);

			$earnings_list = [];

			foreach ($winners as $winner) {
				$win_bonus = round($winner->stake * $bonus, 2) + $winner->stake;
				$Affiliate->where('user_id', $winner->user_id)->increment("wallet_balance", $win_bonus)->update();

				// array_push($earnings_list, [
				// 	'id'=>null,
				// 	'user_id'=>$request->extras->user_id,
				// 	'description'=>'Won game '. $shareAmount.' '. $selected_share->name .' pairs to wallet at $' .round($share_cost / 1000, 2),
				// 	'type'=>'credit'
				// ]);
			}
		} else {
			echo "Please select both number and color results";
			exit;
		}
	}

	if (isset($_GET['query'])) {
		$num_of_items = count(DB::query('SELECT id FROM games WHERE tag=:query', array(':query'=>$_GET['query'])));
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
		
		$games = $Game->where("tag", $_GET['query'])->limit($page_limit)->order()->get();

		
	} else {
		$num_of_items = $Game->count();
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

		$games = $Game->limit($page_limit)->order()->get();

	}
?>
<div class="page">
	<h2>Games</h2>

	<div class="header-section">
		<h6><?php echo count((array) $games); ?> Items</h6>
		<form method="GET" action="games.php">
			<input type="date" name="query">
			<button type="submit" name="search">filter</button>
		</form>
	</div>
<form method="POST" action="games.php">
	<?php if (isset($_GET["query"])) { ?>
		<div class="fund-games">
			<input type="date" name="game-tag" value="<?php echo $_GET["query"]; ?>">
			<!-- <select name="game-type" id="">
				<option value="none">-- select --</option>
				<option value="number">Number</option>
				<option value="color">Color</option>
			</select> -->
			<div class="section-wrapper">
				<div class="result-section">
					<h5>Select Color Results</h5>
					<label class="input-row">
						<span>Red</span>
						<input type="checkbox" name="color-result[]" value="red" />
					</label>
					<label class="input-row">
						<span>Green</span>
						<input type="checkbox" name="color-result[]" value="green" />
					</label>
					<label class="input-row">
						<span>Purple</span>
						<input type="checkbox" name="color-result[]" value="purple" />
					</label>
					<label class="input-row">
						<span>Blue</span>
						<input type="checkbox" name="color-result[]" value="blue" />
					</label>
				</div>
				<div class="result-section">
					<h5>Select Number Results</h5>
					<label class="input-row">
						<span>55</span>
						<input type="checkbox" name="number-result[]" value="55" />
					</label>
					<label class="input-row">
						<span>45</span>
						<input type="checkbox" name="number-result[]" value="45" />
					</label>
					<label class="input-row">
						<span>25</span>
						<input type="checkbox" name="number-result[]" value="25" />
					</label>
					<label class="input-row">
						<span>75</span>
						<input type="checkbox" name="number-result[]" value="75" />
					</label>
				</div>
			</div>
			<input type="text" name="game-result" placeholder="result">
			<input type="text" name="game-bonus" placeholder="percentage">
			<button type="submit" name="credit-winner">credit winners</button>
		</div>

		<style>
			.fund-games {
				display: flex;
				flex-direction: column;
				gap: 10px;
				width: 100%;
				max-width: 320px;
			}

			.fund-games input, .fund-games select {
				width: 100%;
				height: 40px;
				border-radius: 8px;
				padding: 0px 10px;
				border: 1px solid #ccc;
			}
			.fund-games button {
				width: 100%;
				height: 40px;
				border-radius: 8px;
				padding: 0px 10px;
				border: none;
				text-transform: capitalize;
				margin-bottom: 20px;
			}

			.result-section {
				border: 1px dashed #5d5b5b;
				padding: 20px;
				border-radius: 8px;
			}
			.result-section h5 {
				margin-bottom: 20px;
			}
			.result-section .input-row {
				display: flex;
				flex-direction: row-reverse;
				gap: 10px;
				margin-bottom: 8px;
				justify-content: flex-end;
				align-items: center;
			}
			.result-section .input-row span {
				font-size: 14px;
				color: #222;
			}
			.result-section .input-row input {
				width: 20px;
				height: 20px;
			}
		</style>
	<?php } ?>
	<div class="table-wrapper">
		<table>
			<thead>
				<tr>
					<th>
						<input class="check-all" type="checkbox">
					</th>
					<th>ID</th>
					<th>user id</th>
					<th>username</th>
					<th>type</th>
					<th>prediction</th>
					<th>stake</th>
					<th>description</th>
					<th>result</th>
					<th>bonus</th>
					<th>tag</th>
					<th>status</th>
				</tr>
			</thead>

			<tbody>
				<?php
					foreach ($games as $game) {

						$user = new UserController($game->user_id);

						echo '<tr>
								<td>
									<input type="checkbox" class="selected-box" name="checkbox[]" value="'.$game->id.'">
								</td>
								<td>'.$game->id.'</td>
								<td>'.$game?->user_id.'</td>
								<td>'.$user->username.'</td>
								<td>'.$game->type.'</td>
								<td>'.$game->prediction.'</td>
								<td>$'.round($game->stake/1000/ 2).'</td>
								<td>'.$game->description.'</td>
								<td>'.$game->result.'</td>
								<td>$'.round($game->bonus/1000, 2).'</td>
								<td>'.$game->tag.'</td>
								<td>'.$game->status.'</td>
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
					<th>user id</th>
					<th>username</th>
					<th>type</th>
					<th>prediction</th>
					<th>stake</th>
					<th>description</th>
					<th>result</th>
					<th>bonus</th>
					<th>tag</th>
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
					<a class="first-page" href="games.php?page_number=1">
						<span aria-hidden="true">«</span>
					</a>
					<a class="next-page" href="games.php?page_number=<?php echo $current_page-1; ?>">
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
					<a class="next-page" href="games.php?page_number=<?php echo $current_page+1; ?>">
						<span aria-hidden="true">›</span>
					</a>
					<a class="last-page" href="games.php?page_number=<?php echo $number_of_pages; ?>">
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