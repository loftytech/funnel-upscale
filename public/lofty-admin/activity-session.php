<?php
	include "header.php";
	use App\Models\ActivitySession;
	use App\Models\UserModel;

	$message = "";
	$ActivitySession = new ActivitySession();
	$User = new UserModel();

	if ($role == "lofty-sub-admin") {
		header("Location: index.php");
	}

	if (isset($_POST['new-session'])) {
		$total_users = $User->count();
		$ActivitySession->create([
			"id" => null,
			"last_id" => 0,
			"resolved_users" => 0,
			"total_users" => $total_users,
			"status" => "pending"
		]);

		echo "activity session started";
	}

	$activity_sesions = $ActivitySession->limit(40)->order()->get();
?>
<div class="page">
	<h2>Activity Sessions</h2>

	<div class="header-section">
		<h6><?php echo count((array) $activity_sesions); ?> Items</h6>
		<form method="POST" action="activity-session.php">
			<button style="width: 120px; height: 40px;" type="submit" name="new-session">Create Session</button>
		</form>
	</div>
<form method="POST" action="activity-session.php">
	<div class="table-wrapper">
		<table>
			<thead>
				<tr>
					<th>
						<input class="check-all" type="checkbox">
					</th>
					<th>ID</th>
					<th>Last ID</th>
					<th>Resolved Users</th>
					<th>Total users</th>
					<th>status</th>
				</tr>
			</thead>

			<tbody>
				<?php
					foreach ($activity_sesions as $activity_sesion) {
						echo '<tr>
								<td>
									<input type="checkbox" class="selected-box" name="checkbox[]" value="'.$activity_sesion->id.'">
								</td>
								<td>'.$activity_sesion->id.'</td>
								<td>'.$activity_sesion->last_id.'</td>
								<td>'.$activity_sesion->resolved_users.'</td>
								<td>'.$activity_sesion->total_users.'</td>
								<td>'.$activity_sesion->status.'</td>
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
					<th>Last ID</th>
					<th>Resolved Users</th>
					<th>Total users</th>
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