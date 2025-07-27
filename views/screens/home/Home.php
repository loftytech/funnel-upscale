{{style: screens/home/styles.scss}}

<div class="home-page">
    <!-- Hero Section -->
    <div class="hero-wrapper">
        <div class="hero-content">
            <div class="text-content">
                <h2>Logspalaz: <br> Your One-stop Digital Shop!</h2>
                <p>Logspalaz is a reliable platform for buying and selling digital products. Explore our marketplace for accounts, software, and promotional codes for popular social networks and services. Additionally, our platform offers mailing, promotion, and invitation services, allowing you to receive or provide support for your digital needs.</p>

                <div class="actions">
                    <a href="/signup">
                        <span>Get Started</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            </div>

            <div class="img-content">
                <img src="/assets/img/hero-img.jpeg" alt="">
            </div>
        </div>
    </div>


    <!-- How It Works Section -->
    <div class="features-wrapper">
        <div class="features-content">
            <h2>Discover How It Works</h2>
            <!-- <h5>Learn How We Turn Your Ideas into Stunning Creations</h5> -->

            <ul>
                <li>
                    <h3>Step 1</h3>
                    <h4>Register to create a profile</h4>
                    <!-- <p>Upload your photos effortlessly from your smartphone, tablet, or computer in just seconds.</p> -->
                </li>
                <li>
                    <h3>Step 2</h3>
                    <h4>Browse through social media account categories</h4>
                    <!-- <p>Easily import your favorite images directly from Instagram with a simple click.</p> -->
                </li>
                <li>
                    <h3>Step 3</h3>
                    <h4>Get access to preferred account</h4>
                    <!-- <p>Access and send your photos conveniently from any device, ensuring a smooth and efficient process from start to finish.</p> -->
                </li>
            </ul>
        </div>
    </div>

    <div id="accounts" class="product-wrapper">
        <div class="product-content">
            <div class="header">
                <h2>FACEBOOK</h2>

                <a href="#">view all</a>
            </div>

            <ul>
                <?php foreach ($data->facebook as $facebook) { ?>
                    <li>
                        <img src="/assets/img/facebook-img.png" alt="">
                        <div class="info">
                            <h3><?php echo $facebook->category; ?></h3>
                            <div class="stock">
                                <span>In Stock:</span>
                                <b><?php echo $facebook->stock; ?> qty.</b>
                            </div>
                            <div class="quantity">
                                <span> Per Quantity:</span>
                                <b>₦<?php echo $facebook->price; ?></b>
                            </div>
                        </div>

                        <a href="/accounts/<?php echo $facebook->id; ?>">View Accounts</a>
                    </li>
                <?php } ?>
            </ul>
        </div>
    </div>


    <div class="product-wrapper">
        <div class="product-content">
            <div class="header">
                <h2>TWITTER</h2>

                <a href="#">view all</a>
            </div>

            <ul>
                <?php foreach ($data->twitter as $twitter) { ?>
                    <li>
                        <img src="/assets/img/twitter-img.png" alt="">
                        <div class="info">
                            <h3><?php echo $twitter->category; ?></h3>
                            <div class="stock">
                                <span>In Stock:</span>
                                <b><?php echo $twitter->stock; ?> qty.</b>
                            </div>
                            <div class="quantity">
                                <span> Per Quantity:</span>
                                <b>₦<?php echo $twitter->price; ?></b>
                            </div>
                        </div>

                        <a href="/accounts/<?php echo $twitter->id; ?>">View Accounts</a>
                    </li>
                <?php } ?>
            </ul>
        </div>
    </div>


    <div class="product-wrapper">
        <div class="product-content">
            <div class="header">
                <h2>INSTAGRAM</h2>

                <a href="#">view all</a>
            </div>

            <ul>
                <?php foreach ($data->instagram as $instagram) { ?>
                    <li>
                        <img src="/assets/img/instagram-img.png" alt="">
                        <div class="info">
                            <h3><?php echo $instagram->category; ?></h3>
                            <div class="stock">
                                <span>In Stock:</span>
                                <b><?php echo $instagram->stock; ?> qty.</b>
                            </div>
                            <div class="quantity">
                                <span> Per Quantity:</span>
                                <b>₦<?php echo $instagram->price; ?></b>
                            </div>
                        </div>

                        <a href="#">View Accounts</a>
                    </li>
                <?php } ?>
            </ul>
        </div>
    </div>


    <div class="product-wrapper">
        <div class="product-content">
            <div class="header">
                <h2>GOOGLE VOICE</h2>

                <a href="#">view all</a>
            </div>

            <ul>
                <?php for ($i=0; $i < 6; $i++) { ?>
                    <li>
                        <img src="/assets/img/google-voice-img.png" alt="">
                        <div class="info">
                            <h3>GOOGLE VOICE | </h3>
                            <div class="stock">
                                <span>In Stock:</span>
                                <b>34 qty.</b>
                            </div>
                            <div class="quantity">
                                <span> Per Quantity:</span>
                                <b>₦7,500.00 </b>
                            </div>
                        </div>

                        <a href="#">View Accounts</a>
                    </li>
                <?php } ?>
            </ul>
        </div>
    </div>


    <!-- Solution Section -->
    <div class="solution-wrapper">
        <div class="solution-content">
            <h2>Share Your Creative Voice With Us</h2>
            <h6>Join our community of creators and showcase your talent to a global audience</h6>

            <a href="/signup">CREATE AN ACCOUNT </a>
        </div>
    </div>

</div>

<a class="contact-icon" href="#" target="_blank">
    <img src="/assets/img/telegram-img.png" alt="">
</a>