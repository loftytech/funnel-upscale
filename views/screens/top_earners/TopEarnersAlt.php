{{style: screens/top_earners/styles.scss}}
<?php
    use App\Controllers\UserController;
?>
<div class="wrapper">
    <div class="container">
        <h2>AFFILIATE LEADBOARD</h2>
        <h6>Here is our Top Earner for our affiliate packages.</h6>

        <ul class="main">
            <?php foreach ($data->top_affiliates as $key => $affiliate) { ?>
                <li class="main-list">
                    <?php $user = new UserController($affiliate->user_id) ?>

                    <div class="main-wrapper">
                        <div class="position">
                            <img src="/assets/svg/rank-up-icon.svg" alt="">
                            <span><?php echo $key + 1; ?></span>
                        </div>
                        <div class="img-wrapper">
                            <img src="/assets/img/<?php echo $key > 2 ? "profile-coin-img.png" : $key + 1 ."-rank-img.png" ; ?>" alt="">
                        </div>
                        <ul>
                            <li><?php echo $user->username; ?></li>
                            <!-- <li> </li> -->
                        </ul>
                    </div>
                    
                    <ul class="amount-box">
                        <li>Amount</li>
                        <li>$<?php echo round($affiliate->total_earnings / 1000, 2) ?></li>
                    </ul>
                </li>
            <?php } ?>
        </ul>
    </div>
</div>