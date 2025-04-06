{{style: screens/dashboard/games/tap_game/styles.scss}}
<div class="wrapper">
    <div class="game-content">
        <div class="head-sec">
            <div class="logo-sec">
                <span>TapGains</span>
            </div>

            <div class="earnings">
                <b>Tap Points</b>
                <div class="row">
                    <span>0.00</span>
                </div>
            </div>
        </div>

        <div class="coin-sec">
            <div class="coin">
                <span>Tap!</span>
            </div>
        </div>

        <div class="action">
            <div class="boost-wrapper">
                <div class="boost">
                    <span></span>
                </div>

                <div class="reader">
                    <span class="current-boost-value">0</span>
                    <span>/ 1500</span>
                </div>
            </div>
            <button>Complete Task</button>
        </div>


        <div class="tab-footer">
            <a to="/tap" class="tab-menu-items active">
                <i class="fa-regular fa-hand-pointer"></i>
                <span>Tap</span>
            </a>  
            <a href="#" class="tab-menu-items instructions-btn">
                <i class="fa-regular fa-file-lines"></i>
                <span>Instructions</span>
            </a>  
            <a to="/boost" class="tab-menu-items open-tap-bot">
                <i class="fa-solid fa-robot"></i>
                <span>Bot</span>
            </a>  
            <a href="/dashboard" class="tab-menu-items">
                <i class="fa-solid fa-share-nodes"></i>
                <span>Refer</span>
            </a>   
        </div>
    </div>

    <div class="squid-game-modal game-popup">
        <div class="content">
            <div class="img-wrapper">
                <img src="/assets/img/logo-square.jpg" alt="">
            </div>
            <div class="info-wrapper">
                <h3>Tap Game</h3>
                <p>Instructions: Lorem, ipsum dolor sit amet consectetur adipisicing elit. At illum</p>
                <button class="close-squid-btn">Let's Go</button>
            </div>
        </div>
    </div>

    <div class="bot-modal game-popup">
        <div class="content">
            <div class="img-wrapper">
                <img src="/assets/img/games/bot.png" alt="">
            </div>
            <div class="info-wrapper">
                <h3>Tab Bot</h3>
                <p>Do you wish to activate bot?</p>
                <button class="close-bot-modal-btn">Yes let's do this</button>
            </div>
        </div>
    </div>

    <div class="success-modal completed-task-popup">
        <div class="content">
            <div class="head">
                <img src="/assets/img/anchor-banner-img.png" alt="">

                <i class="fa-solid fa-xmark"></i>
            </div>
            <div class="img-wrapper">
                <img src="/assets/img/coin-success-img.png" alt="">
            </div>
            <div class="info-wrapper">
                <h3>CONGRATULATIONS</h3>
                <p>You've earned your dollars for the day</p>
                <a href="/dashboard/game/verify" class="close-bot-modal-btn">Claim Reward</a>
            </div>
        </div>
    </div>

    <?php if ($data->user->package == "anchor-pro") { ?>
        <div class="success-modal bot-completed-task-popup">
            <div class="content">
                <div class="head">
                    <img src="/assets/img/anchor-banner-img.png" alt="">

                    <i class="fa-solid fa-xmark"></i>
                </div>

                <div class="text-content">
                    <div class="img-row">
                        <img src="/assets/img/bot-holding-coing.png" alt="">
                        <img src="/assets/img/money-coin.png" alt="">
                    </div>

                    <h3>Welcome Back Anchor Earner</h3>
                    <p>While you were away, your robot has been earning for you, and has earned you over $1.5 today.</p>
                </div>

                <a href="/dashboard/game/verify" class="close-bot-modal-btn">Claim Reward</a>
            </div>
        </div>
    <?php } ?>
</div>


<script>
    const coin_earn_rate = 300
    let total_boost = 1500
    let boost_inc_rate = 300
    let available_boost = 0
    let tap_points = 0

    const boost_indicator = document.querySelector(".boost span")
    const boost_count = document.querySelector(".current-boost-value")
    const earnings_box = document.querySelector(".earnings .row span")
    const tapCoin = document.querySelector(".coin-sec .coin")


    const loadBoost = () => {
        if (available_boost < total_boost) {
            let _new_boost_val = available_boost + boost_inc_rate
            if (_new_boost_val > total_boost) {
                boost_count.textContent = total_boost
                resolve_boost_progress()
            } else {
                available_boost = _new_boost_val
                boost_count.textContent = available_boost
                resolve_boost_progress()
            }
        }
    }

    const tap_coin = () => {
        if (tap_points >= 1500) {
            window.location.href = "/dashboard/game/share"
            return
        }

        let _new_boost_val = available_boost - coin_earn_rate
        if (_new_boost_val >= 0) {
            tap_points += coin_earn_rate

            available_boost = _new_boost_val
            earnings_box.textContent = tap_points
            boost_count.textContent = _new_boost_val

            if (tap_points >= 1500) {
                // window.location.href = "/dashboard/game/share"
                completed_task_modal.style.display = "flex"
                return
            }
            resolve_boost_progress()
        }
    }

    const resolve_boost_progress = () => {
        const progress = ((available_boost / total_boost) * 100)
        boost_indicator.style.width = progress + "%"
    }


    setInterval(() => {
        loadBoost()
    }, 2000)

    tapCoin.addEventListener('click', (e) => {
        e.preventDefault()
        tap_coin()
    })




    const completed_task_modal = document.querySelector(".completed-task-popup")


    const instructions_btn = document.querySelector(".instructions-btn")
    const squid_room_btn = document.querySelector(".close-squid-btn")
    const squid_game_welcome = document.querySelector(".squid-game-modal")

    instructions_btn.addEventListener('click', (e) => {
        e.preventDefault()
        squid_game_welcome.style.display = "flex"
    })

    squid_room_btn.addEventListener('click', (e) => {
        e.preventDefault()
        squid_game_welcome.style.display = "none"
    })


    const bot_modal_btn = document.querySelector(".open-tap-bot")
    const close_bot_modal_btn = document.querySelector(".close-bot-modal-btn")
    const botmodal = document.querySelector(".bot-modal")

    bot_modal_btn.addEventListener('click', (e) => {
        e.preventDefault()
        botmodal.style.display = "flex"
    })

    close_bot_modal_btn.addEventListener('click', (e) => {
        e.preventDefault()
        botmodal.style.display = "none"

        setInterval(() => {
            if (tap_points >= 1500) {
                return
            }
            tap_coin()
        }, 200)
    })
</script>

