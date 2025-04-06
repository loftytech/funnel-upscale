{{style: screens/referral_contest/styles.scss}}

<?php
    use App\Controllers\AffiliateController;
use App\Controllers\UserController;

?>
<div class="wrapper">
<script async="async" data-cfasync="false" src="//regulardisableharmony.com/a943967b6892ed30706f43462b01ca91/invoke.js"></script>
<div id="container-a943967b6892ed30706f43462b01ca91"></div>
<div class="container">
        <h3>Referral Contest</h3>

        <ul>
            <li>
                <?php

                    foreach ($data->contest_affiliates as $key => $affiliate) { ?>
                    <a href="#">   
                        <div class="img-wrapper">
                            <span><?php echo $key + 1 ?></span>
                        </div>
                        <div class="text-content">
                            <?php $user = new UserController($affiliate->user_id) ?>
                            <span><?php echo $user->username; ?></span>
                            <span><?php echo $affiliate->ref_contest; ?></span>
                        </div>
                    </a>
                <?php } ?>
            </li>
        </ul>
    </div>
</div>