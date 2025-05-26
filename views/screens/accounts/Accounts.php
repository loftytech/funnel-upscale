{{style: screens/accounts/styles.scss}}

<div class="home-page">

    <div class="cart">
        <div class="content">
            <h3>Cart</h3>

            <ul>
                <li>
                    <span>Product:</span>
                    <span><?php echo $data?->type; ?></span>
                </li>
                <li>
                    <span>Quantity:</span>
                    <span>0</span>
                </li>
                <li>
                    <span>Total:</span>
                    <span>0</span>
                </li>
            </ul>

            <button>Checkout</button>
        </div>
    </div>

    <div class="product-wrapper">
        <div class="product-content">
            <div class="header">
                <h2><?php echo $data?->type; ?></h2>

            </div>

            <ul>
                <?php foreach ($data->acount_list as $account) { ?>
                    <li>
                        <img src="/assets/img/<?php echo $data?->type; ?>-img.png" alt="">
                        <div class="info">
                            <h3><?php echo $data?->category ?? "(tittle)"; ?></h3>
                            <div class="quantity">
                                <span> Per Quantity:</span>
                                <b>₦<?php echo $data->price; ?></b>
                            </div>
                        </div>

                        <a target="_blank" href="<?php echo $account; ?>">View</a>
                    </li>
                <?php } ?>
            </ul>
        </div>
    </div>

</div>
