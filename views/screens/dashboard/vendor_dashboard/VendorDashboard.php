{{style: screens/dashboard/vendor_dashboard/styles.scss}}
<div class="vendor-page">
    <div class="user-info">
        <div class="welcome">
            <h4>Vendor Dashboard</h4>
            <p>
                Welcome! <b><?php echo $data->user->username; ?></b>
            </p>

            <div class="online-status">
                <span>Active Now</span>
            </div>
        </div>

        <div class="rank-sec">
            <div class="text-content">
                <img src="/assets/img/profile-img.png" alt="">
                <b>Rank:</b>
                <span><?php echo $data?->user?->rank ?? ""; ?></span>
            </div>
            <div class="img-content">
                <img src="/assets/img/badge-img.png" alt="">
            </div>
        </div>
    </div>

    <a href="/coupon" class="coupon-checker">coupon checker</a>


    <ul class="generate-code">
        <li>
            <b><?php echo $data->coupon_stats["total_pro_codes"]; ?></b>
            <span>Total Anchor Pro coupons</span>
            <a href="/vendor/coupon/export?type=total_pro_codes">Generate</a>
        </li>
        <li>
            <b><?php echo $data->coupon_stats["total_lite_codes"]; ?></b>
            <span>Total Anchor Lite coupons</span>
            <a href="/vendor/coupon/export?type=total_lite_codes">Generate</a>
        </li>
        <li>
            <b><?php echo $data->coupon_stats["active_pro_codes"]; ?></b>
            <span>Active Anchor Pro coupons</span>
            <a href="/vendor/coupon/export?type=active_pro_codes">Generate</a>
        </li>
        <li>
            <b><?php echo $data->coupon_stats["active_lite_codes"]; ?></b>
            <span>Active Anchor Lite coupons</span>
            <a href="/vendor/coupon/export?type=active_lite_codes">Generate</a>
        </li>
        <li>
            <b><?php echo $data->coupon_stats["used_pro_codes"]; ?></b>
            <span>Used Anchor Pro coupons</span>
            <a href="/vendor/coupon/export?type=used_pro_codes">Generate</a>
        </li>
        <li> 
            <b><?php echo $data->coupon_stats["used_lite_codes"]; ?></b>
            <span>Used Anchor Lite coupons</span>
            <a href="/vendor/coupon/export?type=used_lite_codes">Generate</a>
        </li>


        <li>
            <b><?php echo $data->coupon_stats["fx_total_pro_codes"]; ?></b>
            <span>Total Anchor Pro coupons (FX)</span>
            <a href="/vendor/coupon/export?type=fx_total_pro_codes">Generate</a>
        </li>
        <li>
            <b><?php echo $data->coupon_stats["fx_total_lite_codes"]; ?></b>
            <span>Total Anchor Lite coupons (FX)</span>
            <a href="/vendor/coupon/export?type=fx_total_lite_codes">Generate</a>
        </li>
        <li>
            <b><?php echo $data->coupon_stats["fx_active_pro_codes"]; ?></b>
            <span>Active Anchor Pro coupons (FX)</span>
            <a href="/vendor/coupon/export?type=fx_active_pro_codes">Generate</a>
        </li>
        <li>
            <b><?php echo $data->coupon_stats["fx_active_lite_codes"]; ?></b>
            <span>Active Anchor Lite coupons (FX)</span>
            <a href="/vendor/coupon/export?type=fx_active_lite_codes">Generate</a>
        </li>
        <li>
            <b><?php echo $data->coupon_stats["fx_used_pro_codes"]; ?></b>
            <span>Used Anchor Pro coupons (FX)</span>
            <a href="/vendor/coupon/export?type=fx_used_pro_codes">Generate</a>
        </li>
        <li> 
            <b><?php echo $data->coupon_stats["fx_used_lite_codes"]; ?></b>
            <span>Used Anchor Lite coupons (FX)</span>
            <a href="/vendor/coupon/export?type=fx_used_lite_codes">Generate</a>
        </li>
    </ul>


    <h4>Coupon Batch</h4>

    <!-- <form class="search">
        <input type="text" placeholder="search">
        <button>search</button>
    </form> -->
    <div class="table">
        <ul class="table-head">
            <li>Batch code</li>
            <li>Type</li>
            <li>amount</li>
            <li>actions</li>
        </ul>
        <ul class="table-body">
            <?php foreach ($data->coupon_batch_list as $key => $coupon) {  ?>
                <ul class="table-row">
                    <li><?php echo $coupon->batch_code; ?></li>
                    <li><?php echo $coupon->type; ?></li>
                    <li><?php echo $coupon->no_coupon; ?></li>
                    <li class="actions">
                        <a href="/vendor/coupon-batch/export?batch_code=<?php echo $coupon->batch_code; ?>">Export</a>
                        <!-- <a href="">Copy</a> -->
                    </li>
                </ul>
            <?php } ?>
        </ul>
    </div>

    <div class="table-nav-wrapper">
            <div class="tablenav-pages">
                <span class="displaying-num">
                    <?php
                        if ($data->num_of_items <= 1) {
                            echo $data->num_of_items. " item ";
                        } else {
                            echo $data->num_of_items. " items ";
                        }
                    ?>
                </span>
                <?php if($data->current_page == 1) { ?>
                    <span class="tablenav-pages-navspan" aria-hidden="true">«</span>
                    <span class="tablenav-pages-navspan" aria-hidden="true">‹</span>
                <?php } else { ?>
                    <a class="first-page" href="/dashboard/vendor-dashboard?page_number=1">
                        <span aria-hidden="true">«</span>
                    </a>
                    <a class="next-page" href="/dashboard/vendor-dashboard?page_number=<?php echo $data->current_page-1; ?>">
                        <span aria-hidden="true">‹</span>
                    </a>
                <?php }?>

                <span id="table-paging" class="paging-input">
                    <span class="tablenav-paging-text"><?php echo $data->page; ?> of <span class="total-pages"><?php echo $data->number_of_pages; ?></span></span>
                </span>
                <?php if($data->current_page == $data->number_of_pages) { ?>
                    <span class="tablenav-pages-navspan" aria-hidden="true">›</span>
                    <span class="tablenav-pages-navspan" aria-hidden="true">»</span>
                <?php } else { ?>
                    <a class="next-page" href="/dashboard/vendor-dashboard?page_number=<?php echo $data->current_page+1; ?>">
                        <span aria-hidden="true">›</span>
                    </a>
                    <a class="last-page" href="/dashboard/vendor-dashboard?page_number=<?php echo $data->number_of_pages; ?>">
                        <span aria-hidden="true">»</span>
                    </a>
                <?php }?>
            </div>
        </div>
</div>

