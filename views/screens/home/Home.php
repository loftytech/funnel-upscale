{{style: screens/home/styles.scss}}

<div class="home-page">
    <!-- Hero Section -->
    <div class="hero-wrapper">
        <div class="hero-content">
            <div class="text-content">
                <h2>Transform Your Memories <br> into Meaningful Gifts!</h2>
                <p>Explore our Royalty-Free Collection of African and Minority <br> Visuals, Framed to Perfection.</p>

                <div class="actions">
                    <a href="/signup">
                        <span>Get Started</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            </div>

            <div class="img-content">
                <img src="/assets/img/hero-img.png" alt="">
            </div>
        </div>
    </div>


    <!-- How It Works Section -->
    <div class="features-wrapper">
        <div class="features-content">
            <h2>Discover How It Works</h2>
            <h5>Learn How We Turn Your Ideas into Stunning Creations</h5>

            <ul>
                <li>
                    <h3>Step 1</h3>
                    <h4>Upload Photos Instantly</h4>
                    <p>Upload your photos effortlessly from your smartphone, tablet, or computer in just seconds.</p>
                </li>
                <li>
                    <h3>Step 2</h3>
                    <h4>Seamlessly Import from Instagram</h4>
                    <p>Easily import your favorite images directly from Instagram with a simple click.</p>
                </li>
                <li>
                    <h3>Step 3</h3>
                    <h4> Streamline from Any Device</h4>
                    <p>Access and send your photos conveniently from any device, ensuring a smooth and efficient process from start to finish.</p>
                </li>
            </ul>
        </div>
    </div>

    <div class="product-wrapper">
        <div class="product-content">
            <div class="header">
                <h2>FACEBOOK</h2>

                <a href="#">view all</a>
            </div>

            <ul>
                <?php for ($i=0; $i < 6; $i++) { ?>
                    <li>
                        <img src="/assets/img/facebook-img.png" alt="">
                        <div class="info">
                            <h3> USA 🇺🇸 FB | Has Get started/welcome dating/comfirm dating/dating mismatch. dating profile hasn't been activated  </h3>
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


    <div class="product-wrapper">
        <div class="product-content">
            <div class="header">
                <h2>TWITTER</h2>

                <a href="#">view all</a>
            </div>

            <ul>
                <?php for ($i=0; $i < 6; $i++) { ?>
                    <li>
                        <img src="/assets/img/twitter-img.png" alt="">
                        <div class="info">
                            <h3>Twitter | 2024-2025 | 10-50 followers </h3>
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


    <div class="product-wrapper">
        <div class="product-content">
            <div class="header">
                <h2>INSTAGRAM</h2>

                <a href="#">view all</a>
            </div>

            <ul>
                <?php for ($i=0; $i < 6; $i++) { ?>
                    <li>
                        <img src="/assets/img/instagram-img.png" alt="">
                        <div class="info">
                            <h3>instagram [5-7 years] | 200-600 followers  </h3>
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