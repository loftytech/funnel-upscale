{{style: screens/dashboard/games/styles.scss}}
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
        </div>

        <div class="rank-sec">
            <div class="text-content">
                <img src="/assets/img/profile-img.png" alt="">
                <b>Rank:</b>
                <span><?php echo $data?->user?->rank ?? ""; ?></span>
            </div>
            <div class="img-content">
                <img src="/assets/img/badge-img.png" alt="">
            </div>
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
                    <a target="_blank" href="https://flappy-bird.anchorit.live">
                        <img src="/assets/img/games/flappy-bird-game.png" alt="">
                        <span>Flappy Bird <br>  Game</span>
                    </a>
                </li>
                <li>
                    <a target="_blank" href="https://shooter.anchorit.live" >
                        <img src="/assets/img/games/shooter-game.jpg" alt="">
                        <span>Shooter <br> Game</span>
                    </a>
                </li>
                <li>
                    <a target="_blank" href="/dashboard/games/tap-game" ?> >
                        <img src="/assets/img/games/anchor-game.jpeg" alt="">
                        <span>Anchor <br> Game</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</div>

<script>
    const disabled_btn = document.querySelectorAll(".disabled-game")
    disabled_btn.forEach((item) => {
        item.addEventListener('click', (e) => {
            e.preventDefault()
            Message.error("Package is ineligible to play this game")
        })
    })
</script>