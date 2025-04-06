{{style: screens/coupon_vendors/styles.scss}}

<div class="wrapper">
    <div class="container">
        <h2>ACTIVATION CODE VENDORS</h2>
        <p>Kindly send a message to any of our Online skills center activation code vendors</p>

        <ul>
            <?php 
            foreach ($data->vendors as $vendor) { ?>
                <li>
                    <a target="_blank" href="<?php echo $vendor->social_link; ?>">   
                        <div class="img-wrapper">
                            <img src="<?php echo env("APP_URL") . "/assets/files/img/" . $vendor->profile_img; ?>" alt="avatar icon">
                        </div>
                        <div class="text-content">
                            <h3><?php echo $vendor->display_name; ?></h3>
                            <span><?php echo $vendor?->contact ?? ""; ?></span>
                        </div>
                        <div class="action">
                            <img src="/assets/img/inventory-img.png" alt="avatar icon">
                            <span>Message</span>
                        </div>
                    </a>
                </li>
            <?php } ?>
        </ul>
    </div>
</div>