{{style: screens/dashboard/games/squid_game/styles.scss}}
<div class="squid-game-wrapper">
    <div class="user-info">
        <div class="welcome">
            <h4>Squid Game</h4>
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

    <div class="last-winner-modal">
        <h4>Winner of last Squid Game</h4>
        <div class="content">
            <div class="img-wrapper">
                <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?q=80&w=3387&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" alt="">
            </div>
            <div class="info-wrapper">
                <h3>James Cameroon</h3>
                <button class="close-last-winner-btn">close</button>
            </div>
        </div>
    </div>

    <div class="squid-game-modal">
        <div class="content">
            <div class="img-wrapper">
                <img src="/assets/img/games/squid-game-banner.png" alt="">
            </div>
            <div class="info-wrapper">
                <h3>Welcome To Squid Game</h3>
                <p>Instructions: This is only a simple game play that is fun to participate in. It is totally harm free and interesting to play </p>
                <button class="close-squid-btn">yes I'm in!</button>
                <audio class="squid-audio" style="visibility: hidden;" src="/assets/files/squid-audio.mp3"></audio>
            </div>
        </div>
    </div>


    <ul class="generate-code">
        <?php foreach ($data->games as $game) { ?>
            <li class="squid-room">
                <img src="/assets/img/games/squid-game-logo.png" alt="">
                <span><?php echo $game->name; ?></span>
                <a target="_blank" href="<?php echo $game->link; ?>">Enter</a>
            </li>
        <?php } ?>
    </ul>
</div>

<script src="https://cdn.jsdelivr.net/npm/@tsparticles/confetti@3.0.3/tsparticles.confetti.bundle.min.js"></script>

<script>
    const show_confetti = () => {
        const duration = 15 * 1000,
        animationEnd = Date.now() + duration,
        defaults = { startVelocity: 30, spread: 360, ticks: 60, zIndex: 0 };

        function randomInRange(min, max) {
            return Math.random() * (max - min) + min;
        }

        const interval = setInterval(function() {
        const timeLeft = animationEnd - Date.now();

        if (timeLeft <= 0) {
            return clearInterval(interval);
        }

        const particleCount = 50 * (timeLeft / duration);

        // since particles fall down, start a bit higher than random
        confetti(
            Object.assign({}, defaults, {
            particleCount,
            origin: { x: randomInRange(0.1, 0.3), y: Math.random() - 0.2 },
            })
        );
        confetti(
            Object.assign({}, defaults, {
            particleCount,
            origin: { x: randomInRange(0.7, 0.9), y: Math.random() - 0.2 },
            })
        );
        }, 250);
    }

    const squid_audio = document.querySelector(".squid-audio")
    const squid_game_welcome = document.querySelector(".squid-game-modal")
    const last_winner_modal = document.querySelector(".last-winner-modal")
    const squid_room = document.querySelectorAll(".squid-room")
    const squid_room_btn = document.querySelector(".close-squid-btn")
    const last_winner_btn = document.querySelector(".close-last-winner-btn")

    const load_rooms = () => {
        for (let index = 0; index < squid_room.length; index++) {
            const idx = index +1
            const last_item_idx = squid_room.length - 1
            const element = squid_room[index];
            const delay = 500 * idx
            setTimeout(() => {
                element.style.display = "flex"

                if (squid_room.length == idx) {
                    squid_game_welcome.style.display = "flex"
                    // navigator.mediaDevices
                    // .getUserMedia({ video: false, audio: true })
                    // .then((stream) => {
                    //     squid_audio.volume = 0.2
                    //     squid_audio.play()
                    //     squid_audio.src = "https://games-wap.coralscale.com/assets/files/squid-audio.mp3";
                    //     squid_audio.play()
                    // })
                    // .catch((err) => {
                    //     alert("Please grant audio permission")
                    // });
                }
            }, delay);
        }
    }
    load_rooms()

    squid_room_btn.addEventListener('click', (e) => {
        e.preventDefault()
        squid_game_welcome.style.display = "none"
        last_winner_modal.style.display = "flex"
        // squid_audio.src = "https://games-wap.coralscale.com/assets/files/squid-audio.mp3";
        squid_audio.play()
        show_confetti()
    })

    last_winner_btn.addEventListener('click', (e) => {
        e.preventDefault()
        last_winner_modal.style.display = "none"
    })

</script>