{{style: screens/home/styles.scss}}

<div class="home-page">
    
    <div class="stand-out-wrapper">
        <div class="stand-out-content">
            <div class="meta">
                <span>Why Choose Us</span>
            </div>

            <h2>What Makes us Stand Out</h2>
            <h5>At Logspalaz, we're not just another digital marketplace. We're built for trust, speed, and transparency.</h5>

            <ul>
                <li>
                    <img src="/assets/img/verified-listings.png" alt="">
                    <b>Verified Listings</b>
                    <p>Every product is manually reviewed and approved. No fakes, no scams—only authentic, quality listings.</p>
                </li>
                <li>
                    <img src="/assets/img/secure-payments.png" alt="">
                    <b>Secure Payments</b>
                    <p>Your money is safe. Our system ensures sellers get paid only when you're satisfied with your purchase.</p>
                </li>
                <li>
                    <img src="/assets/img/instant-delivery.png" alt="">
                    <b>Instant Delivery</b>
                    <p>No more waiting around. Most purchases are delivered automatically within seconds after payment.</p>
                </li>
            </ul>
        </div>
    </div>
    


    <!-- How It Works Section -->
    <div class="features-wrapper">
        <div class="features-content">
            <div class="meta">
                <span>Steps</span>
            </div>

            <h2>How It Works</h2>
            <h5>Logspalaz makes buying or selling digital products simple, secure, and seamless with just three easy steps.</h5>

            <ul>
                <li>
                    <div class="img-wrapper">
                        <img src="/assets/img/step-1.png" alt="">
                    </div>
                    <div class="text-content">
                        <span>Step 1</span>
                        <h3>Sign Up or Browse</h3>
                        <p>Explore our marketplace with or without an account. Ready to sell? Create a profile and list your digital products in minutes.</p>
                    </div>
                </li>
                <li>
                    <div class="img-wrapper">
                        <img src="/assets/img/step-2.png" alt="">
                    </div>
                    <div class="text-content">
                        <span>Step 2</span>
                        <h3>Buy Safely</h3>
                        <p>Every transaction is protected , and most purchases are delivered instantly. No scams. No stress.</p>
                    </div>
                </li>
                <li>
                    <div class="img-wrapper">
                        <!-- <img src="/assets/img/sfsdfsd" alt=""> -->
                    </div>
                    <div class="text-content">
                        <span>Step 3</span>
                        <h3>Get Support Anytime</h3>
                        <p>Need help? Our support team is available 24/7. You can also promote your listings or re-sell with ease.</p>
                    </div>
                </li>
            </ul>
        </div>
    </div>

    <div id="accounts" class="product-wrapper">
        <div class="product-content">
            <div class="header">    
                <div class="meta">
                    <span>Buy Digital Products</span>
                </div>

                <h2>Product Categories</h2>
                <h5>Discover a wide range of high-quality digital products</h5>

            </div>

            <ul class="no-scrollbar ">
                <?php foreach ($data->facebook as $facebook) { ?>
                    <li>
                        <div class="head">
                            <img src="/assets/img/facebook-img.png" alt="">
                            <a href="/accounts/<?php echo $facebook->id; ?>">
                                <span>View</span>
                                <img src="/assets/svg/arrow-right-icon.svg" alt="">
                            </a>
                        </div>

                        <p><?php echo $facebook->category; ?></p>

                        <div class="info">
                            <div class="stock">
                                <span>In Stock:</span>
                                <b><?php echo $facebook->stock; ?> qty.</b>
                            </div>
                            <div class="quantity">
                                <span> Per Quantity:</span>
                                <b>₦<?php echo $facebook->price; ?></b>
                            </div>
                        </div>

                        <div class="checkout">
                            <a href="/accounts/<?php echo $facebook->id; ?>">View Accounts</a>
                        </div>
                    </li>
                <?php } ?>
            </ul>


            <ul class="no-scrollbar ">
                <?php foreach ($data->twitter as $twitter) { ?>
                    <li>
                        <div class="head">
                            <img src="/assets/img/twitter-img.png" alt="">
                            <a href="/accounts/<?php echo $twitter->id; ?>">
                                <span>View</span>
                                <img src="/assets/svg/arrow-right-icon.svg" alt="">
                            </a>
                        </div>

                        <p><?php echo $twitter->category; ?></p>

                        <div class="info">
                            <div class="stock">
                                <span>In Stock:</span>
                                <b><?php echo $twitter->stock; ?> qty.</b>
                            </div>
                            <div class="quantity">
                                <span> Per Quantity:</span>
                                <b>₦<?php echo $twitter->price; ?></b>
                            </div>
                        </div>

                        <div class="checkout">
                            <a href="/accounts/<?php echo $twitter->id; ?>">View Accounts</a>
                        </div>
                    </li>
                <?php } ?>
            </ul>


            <ul class="no-scrollbar ">
                <?php foreach ($data->instagram as $instagram) { ?>
                    <li>
                        <div class="head">
                            <img src="/assets/img/instagram-img.png" alt="">
                            <a href="/accounts/<?php echo $instagram->id; ?>">
                                <span>View</span>
                                <img src="/assets/svg/arrow-right-icon.svg" alt="">
                            </a>
                        </div>

                        <p><?php echo $instagram->category; ?></p>

                        <div class="info">
                            <div class="stock">
                                <span>In Stock:</span>
                                <b><?php echo $instagram->stock; ?> qty.</b>
                            </div>
                            <div class="quantity">
                                <span> Per Quantity:</span>
                                <b>₦<?php echo $instagram->price; ?></b>
                            </div>
                        </div>

                        <div class="checkout">
                            <a href="/accounts/<?php echo $instagram->id; ?>">View Accounts</a>
                        </div>
                    </li>
                <?php } ?>
            </ul>

        </div>
    </div>
</div>

<a class="contact-icon" href="#" target="_blank">
    <img src="/assets/img/telegram-img.png" alt="">
</a>