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
    use App\Models\ReferralModel;

	$message = "";
    $selected_user_id = (int) $_GET['user-id'];

	if ($role == "lofty-sub-admin") {
		header("Location: index.php");
	}
?>



<?php
	if (isset($_GET['action']) == "create-post") { ?>
    
    <?php } elseif (isset($_GET['edit']) == "share") {
    
	} else {
		$ReferralModel = new ReferralModel();
		// $referrers = $ReferralModel->where('referrer_id', $selected_user_id)->get();
	?>

    <?php

        $referrer_user = new UserController($selected_user_id);

        if (isset($_GET['filter'])) {
            $start_date = $_GET['from-date'];
            $end_date = $_GET['to-date'];
            $num_of_items = DB::query('SELECT count(id) FROM referrals WHERE referrer_id=:referrer_id AND type = :ref_type AND date_created BETWEEN :startDate AND :endDate', array(':ref_type' => 'direct_Ref', ':startDate'=>$start_date, ':endDate'=>$end_date, ':referrer_id'=>$referrer_user->affiliate_id))[0]["count(id)"];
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

		    $referrers = DB::query('SELECT * FROM referrals WHERE referrer_id=:referrer_id AND type = :ref_type AND date_created BETWEEN :startDate AND :endDate LIMIT '.$page_limit.'', array(':ref_type' => 'direct_Ref', ':startDate'=>$start_date, ':endDate'=>$end_date, ':referrer_id'=>$referrer_user->affiliate_id), false);
        } else {
            $num_of_items = $ReferralModel->where('referrer_id', $referrer_user->affiliate_id)->and("type", "direct_ref")->count();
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

            $ReferralModel = new ReferralModel();
            $referrers = $ReferralModel->where('referrer_id', $referrer_user->affiliate_id)
            ->and("type", "direct_ref")
            ->limit($num_of_items_per_page)
            ->skip($starting_limit_number)
            ->get();
        }
    ?>

<div class="contest-page page">
    <div class="header-section">
        <h6><?php echo count((array) $referrers); ?> Items</h6>
        <form style="align-items: center; gap: 10px;" method="GET" action="user-referrals.php?user-id=<?php echo $_GET['user-id']; ?>">
            <input style="visibility: hidden;" type="text" name="user-id" value="<?php echo $_GET['user-id']; ?>">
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
                            <th>Referrer</th>
                            <th>First Name</th>
                            <th>Last Name</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Package</th>
                            <th>Date Referred</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                            foreach ($referrers as $referrer) {
                                $user = new UserController($referrer->user_id);
                                echo '<tr>
                                        <td>'.$referrer?->id.'</td>
                                        <td>'.$referrer_user->username.'</td>
                                        <td>'.$user->first_name.'</td>
                                        <td>'.$user->last_name.'</td>
                                        <td>'.$user->username.'</td>
                                        <td>'.$user->email.'</td>
                                        <td>'.$user->phone.'</td>
                                        <td>'.$user->package.'</td>
                                        <td>'.date('M d, Y', strtotime($referrer->date_created)).'</td>
                                    </tr>';
                            }
                        ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th>ID</th>
                            <th>Referrer</th>
                            <th>First Name</th>
                            <th>Last Name</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Package</th>
                            <th>Date Referred</th>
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
                            <a class="first-page" href="user-referrals.php?user-id=<?php echo $_GET['user-id']; if (isset($_GET['filter'])) { echo "&from-date=". $_GET['from-date'] ."&to-date=". $_GET['to-date'] ."&filter==";} ?>&=&page_number=1">
                                <span aria-hidden="true">«</span>
                            </a>
                            <a class="next-page" href="user-referrals.php?user-id=<?php echo $_GET['user-id']; if (isset($_GET['filter'])) { echo "&from-date=". $_GET['from-date'] ."&to-date=". $_GET['to-date'] ."&filter==";} ?>&page_number=<?php echo $current_page-1; ?>">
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
                            <a class="next-page" href="user-referrals.php?user-id=<?php echo $_GET['user-id']; if (isset($_GET['filter'])) { echo "&from-date=". $_GET['from-date'] ."&to-date=". $_GET['to-date'] ."&filter==";} ?>&page_number=<?php echo $current_page+1; ?>">
                                <span aria-hidden="true">›</span>
                            </a>
                            <a class="last-page" href="user-referrals.php?user-id=<?php echo $_GET['user-id']; if (isset($_GET['filter'])) { echo "&from-date=". $_GET['from-date'] ."&to-date=". $_GET['to-date'] ."&filter==";} ?>&page_number=<?php echo $number_of_pages; ?>">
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