<?php
	include "header.php";
	include '../../app/Framework/Utilities/Upload.php';
	include '../../app/Framework/Model/BaseModel.php';
	include '../../app/Models/ShareHolderModel.php';
	include '../../app/Models/UserModel.php';
	include '../../app/Models/AffiliateModel.php';
	include '../../app/Controllers/Controller.php';
	include '../../app/Controllers/UserController.php';

    use App\Controllers\UserController;
    use App\Framework\Database\Database as DB;
	use App\Models\ShareHolderModel;
	use App\Services\Upload;

	$message = "";

	if ($role == "lofty-sub-admin") {
		header("Location: index.php");
	}
?>

<?php
	if (isset($_GET['action']) == "create-post") { ?>
    
    <?php } elseif (isset($_GET['edit']) == "share") {


	?>
    
	<?php } else {
        $share_id = (int) $_GET['shareid'];
		$shareModel = new ShareHolderModel();
		$shares = $shareModel->where('share_id', $share_id)->get();
	?>

    <?php
        if (isset($_GET['filter'])) {
            $start_date = $_GET['from-date'];
            $end_date = $_GET['to-date'];
            $num_of_items = DB::query('SELECT count(id) FROM share_holders WHERE date_created BETWEEN :startDate AND :endDate', array(':startDate'=>$start_date, ':endDate'=>$end_date))[0]["count(id)"];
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


		    $shares = DB::query('SELECT * FROM share_holders WHERE date_created BETWEEN :startDate AND :endDate LIMIT '.$page_limit.'', array(':startDate'=>$start_date, ':endDate'=>$end_date));
        } else {
            $num_of_items = DB::query("SELECT count(id) FROM share_holders")[0]["count(id)"];
    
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


            $share_id = (int) $_GET['shareid'];
            $shareModel = new ShareHolderModel();
            $shares = $shareModel->where('share_id', $share_id)
            ->limit($num_of_items_per_page)
            ->skip($starting_limit_number)
            ->get();
        }
    ?>

<div class="contest-page page">
    <div class="header-section">
        <h6><?php echo count((array) $shares); ?> Items</h6>
        <form style="align-items: center; gap: 10px;" method="GET" action="share-holders.php?shareid=<?php echo $_GET['shareid']; ?>">
            <input style="visibility: hidden;" type="text" name="shareid" value="<?php echo $_GET['shareid']; ?>">
            <span>From</span>
            <input type="date" name="from-date">
            <span>To</span>
            <input type="date" name="to-date">
            <button type="submit" name="filter">filter</button>
        </form>
    </div>
	
    <form action="" method="POST" >
        <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>First Name</th>
                            <th>Last Name</th>
                            <th>Username</th>
                            <th>Share</th>
                            <th>Amount</th>
                            <th>Date Purchased</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                            foreach ($shares as $share) {
                                $user = new UserController($share["user_id"]);
                                echo '<tr>
                                        <td>'.$share["id"].'</td>
                                        <td>'.$user->first_name.'</td>
                                        <td>'.$user->last_name.'</td>
                                        <td>'.$user->username.'</td>
                                        <td>'.$share["share_name"].'</td>
                                        <td>'.$share["share_price"].'</td>
                                        <td>'.date('M d, Y', strtotime($share["date_created"])).'</td>
                                        <td>'.$share["status"].'</td>
                                    </tr>';
                            }
                        ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th>ID</th>
                            <th>First Name</th>
                            <th>Last Name</th>
                            <th>Username</th>
                            <th>Share</th>
                            <th>Amount</th>
                            <th>Date Purchased</th>
                            <th>Status</th>
                        </tr>
                    </tfoot>
                </table>
            </div>


            <div class="tableform-nav">
                <div class="bulk-select">
                    <select name="operation">
                        <option value="no-action">Bulk action</option>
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
                            <a class="first-page" href="share-holders.php?page_number=1">
                                <span aria-hidden="true">«</span>
                            </a>
                            <a class="next-page" href="share-holders.php?page_number=<?php echo $current_page-1; ?>">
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
                            <a class="next-page" href="share-holders.php?page_number=<?php echo $current_page+1; ?>">
                                <span aria-hidden="true">›</span>
                            </a>
                            <a class="last-page" href="share-holders.php?page_number=<?php echo $number_of_pages; ?>">
                                <span aria-hidden="true">»</span>
                            </a>
                        <?php }?>
                    </div>
                </div>
            </div>
        </div>
    </form>
    

<?php } ?>
<?php
	include "footer.php";
?>