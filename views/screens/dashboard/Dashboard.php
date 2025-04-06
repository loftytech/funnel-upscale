{{style: screens/dashboard/styles.scss}}
<div class="dashboard">
    <div class="user-info">
        <div class="welcome">
            <h4>Dashboard</h4>
            <p>
                Welcome! <b><?php echo $data->user->username; ?></b>
            </p>

            <div class="online-status">
                <span>Active Now</span>
            </div>

            <div class="user-package">
                <span>package: <?php
                    if ($data->user->package == "anchor-pro") {
                        echo "Anchor Pro";
                    } else {
                        echo "Anchor Silver";
                    }
                ?></span>
            </div>
        </div>

        <div class="rank-sec">
            <div class="text-content">
                <img src="/assets/img/profile-img.png" alt="">
                <b>Rank:</b>
                <span><?php echo $data->user->rank; ?></span>
            </div>
            <div class="img-content">
                <img src="/assets/img/badge-img.png" alt="">
            </div>
        </div>
    </div>

    <div class="dashboard-content">
        <?php if ($data->user->is_vendor) { ?>
            <div style="display: none;" class="vendor-display">
                <p>To Access your vendor dashboard, kindly click this buttone: </p>
                <a href="/dashboard/vendor-dashboard">view</a>
            </div>
        <?php } ?>

        <div class="main-overview-wrapper">
            <div class="earnings-wrapper">
                <div class="head">
                    <h2>All Time Earnings</h2>
                    <div class="earnings">
                        <div class="icon-box">
                            <i class="fa-solid fa-arrow-up"></i>
                        </div>
                        <h3 class="total_earnings_box">$<?php echo round(($data->earnings["total_earnings"] / 1000), 2); ?></h3>
                    </div>
                </div>

                <div class="earning-rate">
                    <p> EARNING RATE <span>+80%</span></p>
                </div>
            </div>
        </div>

        <div class="content-wrapper">
            <div class="flat-menu">
                <div class="info">
                    <ul>
                        <li>
                            <a target="_blank" href="<?php echo $data?->embended?->link ?? "https://anchorit.live" ?>">
                                <div class="icon-box">
                                    <img src="/assets/img/themes-img.png" alt="">
                                </div>
                                <span>Advert</span>
                            </a>
                        </li>
                        <li>
                            <a href="/dashboard/games/squid-game">
                                <div class="icon-box">
                                    <img src="/assets/img/games/squid-icon.png" alt="">
                                </div>
                                <span>Squid Game</span>
                            </a>
                        </li>
                        <li>
                            <a target="_blank" href="https://docs.google.com/forms/d/e/1FAIpQLSefdc7UOTwDyXkXa7SITxXTwQNmuFsO01qXa1N6xXSENRvUww/viewform?usp=sharing">
                                <div class="icon-box">
                                    <img src="/assets/img/incentive-img.png" alt="">
                                </div>
                                <span>Incentives</span>
                            </a>
                        </li>
                        <li>
                            <a href="/dashboard/tiktok-pay">
                                <div class="icon-box">
                                    <img src="/assets/img/notification-img.png" alt="">
                                </div>
                                <span>TikTok Pay</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="stats-wrapper">
                <div class="stats-overview">
                    <div class="items">
                        <h3>ACH Cash</h3>
                        <h4>Active Subscribe</h4>

                        <span class="activity_earnings_box">$<?php echo round(($data->earnings["activity_earnings"] / 1000), 2); ?></span>
                    </div>
                    <div class="items">
                        <h3>Sales commission</h3>
                        <h4>Active Subscribe</h4>

                        <span class="sales_box">$<?php echo round(($data->earnings["sales"] / 1000), 2); ?></span>
                    </div>
                    <div class="items">
                        <h3>Spill Overs (1st)</h3>
                        <h4>Active Subscribe</h4>

                        <span class="first_level_spill_box">$<?php echo round(($data->earnings["first_level_spill"] / 1000), 2); ?></span>
                    </div>
                    <div class="items">
                        <h3>Spill Overs (2nd)</h3>
                        <h4>Active Subscribe</h4>

                        <span class="second_level_spill_box">$<?php echo round(($data->earnings["second_level_spill"] / 1000), 2); ?></span>
                    </div>

                    <div class="items">
                        <h3>Today's referral</h3>
                        <h4>Active Subscribe</h4>

                        <span class="today_ref_box"><?php echo $data->earnings["today_ref"]; ?></span>
                    </div>
                    <div class="items">
                        <h3>Total Referrals</h3>
                        <h4>Active Subscribe</h4>

                        <span class="total_ref_box"><?php echo $data->earnings["total_ref"]; ?></span>
                    </div>

                    <div class="items">
                        <h3>Earnings Hike</h3>
                        <h4>Active Subscribe</h4>

                        <span class="earnings_hike_box">$<?php echo round($data->earnings["earnings_hike"] / 1000, 2); ?></span>
                    </div>

                    <div class="items">
                        <h3>TikTok Pay</h3>
                        <h4>Active Subscribe</h4>

                        <span class="tiktok_earnings_box">$<?php echo round(($data->earnings["tiktok_earnings"] / 1000), 2); ?></span>
                    </div>
                </div>

                <div class="indicator">
                    <span></span>
                    <span></span>
                </div>
            </div>

            <div class="site-notice">
                <h4>Notice:</h4>
                <p><?php echo $data->site_notice; ?></p>
            </div>


            <div class="referral-link-wrapper">
                <b>Referral link: </b>
                <div class="link-content">
                    <div class="ref-link">
                        <a target="_blank" href="<?php echo env("APP_URL") . '/signup?id='.urlencode($data->user->username); ?>"><?php echo env("APP_URL") . '/signup?id='.urlencode($data->user->username); ?></a>
                    </div>
                    <button class="ref-copy-btn" onclick="copyLink('<?php echo env('APP_URL') . '/signup?id='.urlencode($data->user->username); ?>')">copy</button>
                </div>
            </div>

            <div class="games-section">
                <div class="heading">
                    <img src="/assets/img/games-icon.png" alt="">
                    <h2>Games</h2>
                </div>

                <div class="tab-wrapper">
                    <a class="active" href="#">Top Played</a>
                    <a href="#">New games</a>
                    <a href="#">Other ganes </a>
                </div>

                <div class="games-wraper">
                    <ul>
                        <li>
                            <a class="full-img" target="_blank" href="/dashboard/games/tap-game" ?> >
                                <img src="/assets/img/games/anchor-game-img.png" alt="">
                                <span>Anchor <br> Game</span>
                            </a>
                        </li>

                        <li>
                            <a class="full-img" target="_blank" href="https://flappy-bird.anchorit.live">
                                <img src="/assets/img/games/flappy-bird-game-img.png" alt="">
                                <span>Flappy Bird <br>  Game (Free)</span>
                            </a>
                        </li>
                        <li>
                            <a class="full-img" target="_blank" href="https://shooter.anchorit.live" >
                                <img src="/assets/img/games/shooter-game.png" alt="">
                                <span>Shooter <br> Game (Free)</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>


            <div class="games-section">
                <div class="heading">
                    <img src="/assets/img/games-icon.png" alt="">
                    <h2>Coming Soon</h2>
                </div>

                <div class="tab-wrapper">
                    <a class="active" href="#">Top Played</a>
                    <a href="#">New games</a>
                    <a href="#">Other ganes </a>
                </div>

                <div class="games-wraper">
                    <ul>
                        <li>
                            <a href="#">
                                <img src="/assets/img/games/casino-game-img.png" alt="">
                                <span>Board <br> Game</span>
                            </a>
                        </li>
                        <li>
                            <a href="#">
                                <img src="/assets/img/games/card-game-img.png" alt="">
                                <span>Card <br> Game</span>
                            </a>
                        </li>
                        <li>
                            <a href="#">
                                <img src="/assets/img/games/number-game-img.png" alt="">
                                <span>Number <br> Game</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>


            <div class="bonus-course">
                <a target="_blank" href="https://docs.google.com/document/d/1CPvgAcErxMoCMoAcSOEy4GomhpCHdTjFNO9X044Lyyw/edit?usp=drivesdk">
                    <img src="/assets/img/bonus-course.jpg" alt="">
                </a>
            </div>


            <div class="goals-section">
                <div class="heading">
                    <img src="/assets/img/goals-img.png" alt="">
                    <h2>Goals</h2>
                </div>

                <div class="tab-wrapper">
                    <a class="active" href="#">Daily Goals</a>
                    <a href="#">Weekly Goals</a>
                    <a href="#">Monthly Goals</a>
                </div>

                <div class="goals-wraper">
                    <ul>
                        <li>
                            <span>Refer 4 People in 3 days</span>
                        </li>
                        <li>
                            <span>Play a new online card game</span>
                        </li>
                        <li>
                            <span>To Acquire a new skill with Anchor</span>
                        </li>
                        <li>
                            <span>To make my first million with Anchor</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="form-modal converter-modal">
                <div class="modal-content form-wrapper" style="height: unset; min-height: unset;">
                    <form class="profile-withdrawal" method="POST" action="">
                        <h4>Earnings Converter</h4>
                        <div class="form-response converter-response"></div>
                        <input type="text" class="dollar-input-convert" placeholder="Enter dollar" value="">
                        <select name="currency" id="">
                            <option value="<?php echo $data->user->country; ?>"><?php echo $data->user->country; ?> (<?php echo $data->user->currency_code; ?>)</option>
                        </select>
                        <input type="text" class="currency-input-convert" name="coupon-code" value="<?php echo $data->user->currency_symbol; ?> 0" readonly>
                    </form>
                </div>
            </div>

            <?php if ($data->popup) { ?>
                <div class="popup-advert">
                    <button class="btn-close close-popup-advert">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                    <a class="advert-content" target="_blank" href="<?php echo $data->popup->link; ?>">
                        <img src="/assets/files/img/<?php echo $data->popup->img; ?>" alt="">
                        <p><?php echo $data->popup->body; ?></p>
                        <span>Click Here!</span>
                    </a>
                </div>
            <?php } ?>
        </div>
    </div>
</div>

<script>
    {
        const user_country = "<?php echo $data->user->country; ?>";
        let currency_symbol = "₦";
        let currency_code = "₦";
        let rate = 1000;
        let selectedCurrency = "USD";

        if (user_country == "Ghana") {
            rate = 20;
            currency_symbol = "₵"
            currency_code = "₵";

        } else if (user_country == "Kenya") {
            rate = 225;
            currency_symbol = null
            currency_code = "KES";

        } else if (user_country == "Cameroon") {
            rate = 600;
            currency_symbol = null
            currency_code = "XAF";

        } else if (user_country == "Ivory Coast") {
            rate = 1000;
            currency_symbol = null
            currency_code = "CFA";

        } else if (user_country == "Uganda") {
            rate = 6150;
            currency_symbol = null
            currency_code = "UGX";

        } else if (user_country == "Gambia") {
            rate = 120;
            currency_symbol = null
            currency_code = "GMD";

        } else if (user_country == "South Africa") {
            rate = 34;
            currency_symbol = null
            currency_code = "R";

        } else if (user_country == "Sierra Leone") {
            rate = 54;
            currency_symbol = null
            currency_code = "Le";

        } else {
            rate = 1000;
            currency_symbol = "₦"
            currency_code = "₦";
        }


        const earnings_hike = document.querySelector(".earnings_hike_box")
        const sales_box = document.querySelector(".sales_box")
        const first_level_spill = document.querySelector(".first_level_spill_box")
        const second_level_spill = document.querySelector(".second_level_spill_box")
        const today_ref = document.querySelector(".today_ref_box")
        const total_ref = document.querySelector(".total_ref_box")
        const tiktok_earnings = document.querySelector(".tiktok_earnings_box")
        const activity_earnings = document.querySelector(".activity_earnings_box")
        const total_earnings = document.querySelector(".total_earnings_box")


        let earnings_hike_val = <?php echo round($data->earnings["earnings_hike"] / 1000, 2); ?>;
        let sales_val = <?php echo round($data->earnings["sales"] / 1000, 2); ?>;
        let first_level_spill_val = <?php echo round($data->earnings["first_level_spill"] / 1000, 2); ?>;
        let second_level_spill_val = <?php echo round($data->earnings["second_level_spill"] / 1000, 2); ?>;
        let today_ref_val = <?php echo round($data->earnings["today_ref"] / 1000, 2); ?>;
        let total_ref_val = <?php echo round($data->earnings["total_ref"] / 1000, 2); ?>;
        let activity_earnings_val = <?php echo round($data->earnings["activity_earnings"] / 1000, 2); ?>;
        let tiktok_earnings_val = <?php echo round($data->earnings["tiktok_earnings"] / 1000, 2); ?>;
        let total_earnings_val = <?php echo round($data->earnings["total_earnings"] / 1000, 2); ?>;

        const toggle_currency = (e) => {
            
            e.preventDefault()
            if (selectedCurrency != "USD") {
                earnings_hike_val = (earnings_hike_val / rate).toFixed(2)
                earnings_hike.innerHTML = "$" + earnings_hike_val

                sales_val = (sales_val / rate).toFixed(2)
                sales_box.innerHTML = "$" + sales_val

                first_level_spill_val = (first_level_spill_val / rate).toFixed(2)
                first_level_spill.innerHTML = "$" + first_level_spill_val

                second_level_spill_val = (second_level_spill_val / rate).toFixed(2)
                second_level_spill.innerHTML = "$" + second_level_spill_val

                tiktok_earnings_val = (tiktok_earnings_val / rate).toFixed(2)
                tiktok_earnings.innerHTML = "$" + tiktok_earnings_val

                activity_earnings_val = (activity_earnings_val / rate).toFixed(2)
                activity_earnings.innerHTML = "$" + activity_earnings_val

                total_earnings_val = (total_earnings_val / rate).toFixed(2)
                total_earnings.innerHTML = "$" + total_earnings_val
                selectedCurrency = "USD"
            } else {
                earnings_hike_val = (earnings_hike_val * rate).toFixed(2)
                earnings_hike.innerHTML = currency_code + earnings_hike_val

                sales_val = (sales_val * rate).toFixed(2)
                sales_box.innerHTML = currency_code + sales_val

                first_level_spill_val = (first_level_spill_val * rate).toFixed(2)
                first_level_spill.innerHTML = currency_code + first_level_spill_val

                second_level_spill_val = (second_level_spill_val * rate).toFixed(2)
                second_level_spill.innerHTML = currency_code + second_level_spill_val

                tiktok_earnings_val = (tiktok_earnings_val * rate).toFixed(2)
                tiktok_earnings.innerHTML = currency_code + tiktok_earnings_val

                activity_earnings_val = (activity_earnings_val * rate).toFixed(2)
                activity_earnings.innerHTML = currency_code + activity_earnings_val

                total_earnings_val = (total_earnings_val * rate).toFixed(2)
                total_earnings.innerHTML = currency_code + total_earnings_val
                selectedCurrency = currency_code
            }
        }

        earnings_hike.addEventListener('click', toggle_currency)
        sales_box.addEventListener('click', toggle_currency)
        first_level_spill.addEventListener('click', toggle_currency)
        second_level_spill.addEventListener('click', toggle_currency)
        today_ref.addEventListener('click', toggle_currency)
        total_ref.addEventListener('click', toggle_currency)
        tiktok_earnings.addEventListener('click', toggle_currency)
        activity_earnings.addEventListener('click', toggle_currency)
        total_earnings.addEventListener('click', toggle_currency)

        function isFloat(n){
            return Number(n) === n && n % 1 !== 0;
        }

        {
            let dollarInput = document.querySelector('.dollar-input-convert')
            let currencyInputConvert = document.querySelector('.currency-input-convert')
            let converterModal = document.querySelector('.converter-modal')
            let converterToggle = document.querySelector('.convert-earnings-toggle')

            dollarInput.addEventListener('input', (e) => {
                e.preventDefault();
                const dollarAmount = parseFloat(dollarInput.value);
                if (isFloat(dollarAmount)) {
                    const convertedAmount = dollarAmount * rate;
                    currencyInputConvert.value = currency_code + convertedAmount.toFixed(2);
                } else if (Number.isInteger(dollarAmount)) {
                    const convertedAmount = dollarAmount * rate;
                    currencyInputConvert.value = currency_code + convertedAmount.toFixed(2);
                } else {
                    currencyInputConvert.value = currency_code;
                }
            })

            converterModal.addEventListener('click', (e) => {
                if (e.target == converterModal) {
                    converterModal.style.display = "none";
                }
            })
            converterToggle.addEventListener('click', (e) => {
                converterModal.style.display = "flex";
            })
        }
    }
</script>

<script>
    const ref_copy_btn = document.querySelector(".ref-copy-btn")
	const copyLink = async (text) =>  {
		await navigator.clipboard.writeText(text);
        ref_copy_btn.textContent = "copied!"

        setTimeout(() => {
            ref_copy_btn.textContent = "copy"
        }, 2000)

	}
</script>


<?php if ($data->popup) { ?>
    <script>
        const popupAdvert = document.querySelector(".popup-advert")
        const closeAdvertBtn = document.querySelector(".close-popup-advert")

        closeAdvertBtn.addEventListener('click', (e) => {
            e.preventDefault()
            popupAdvert.style.display = "none"
        })
    </script>
<?php } ?>

