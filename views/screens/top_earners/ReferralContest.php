{{style: screens/top_earners/styles.scss}}
<?php
    use App\Controllers\UserController;
?>
<div class="wrapper">
    <div class="container">
        <h2>Referral Contest</h2>
        <h6></h6>

        <ul class="main">
            <?php foreach ($data->top_referrers as $key => $affiliate) { ?>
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
                        <li>Referrals:</li>
                        <li><?php echo $affiliate->ref_contest; ?></li>
                    </ul>
                </li>
            <?php } ?>
        </ul>
    </div>
</div>