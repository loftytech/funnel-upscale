{{style: widgets/menu/styles.scss}}


<header class="site-header <?php if (isset($data?->home)) { echo "home-header"; } else { echo "home-header"; } ?>">
    <div class="top-bar">
        <div class="logo">
            <!-- <img src="/assets/img/anchor-banner.png" alt=""> -->
            <!-- <h2>Anchor It</h2> -->
                <h2>Social Wap</h2>
        </div>

        <div class="site-nav">
            <nav>
                <div class="nav-logo">
                    <!-- <img src="/assets/img/anchor-banner.png" alt=""> -->
                    <h2>Social Wap</h2>
                </div>

                <ul class="menu-links">
                    <li><a href="/">Fund Wallet</a></li>
                    <li><a href="#">Profile</a></li>
                    <li><a href="#">Orders</a></li>
                    <li><a href="#">Payments</a></li>
                </ul>
                <ul class="auth-menu">
                    <li><a href="/logout">sign out</a></li>
                </ul>
            </nav>
        </div>

        <div class="toggle-menu">
            <span></span>
        </div>
    </div>
</header>

<script>
    let toggleMenu = document.querySelector(".toggle-menu")
    let menuBox = document.querySelector(".site-nav")

    toggleMenu.addEventListener('click', () => {
        menuBox.style.display = "flex";
        setTimeout(() => {
            menuBox.querySelector("nav").style.left = "0px"
        }, 200)
    })

    menuBox.addEventListener('click', (e) => {
        if (e.target == menuBox) {
            menuBox.querySelector("nav").style.left = "-240px"
            setTimeout(() => {
                menuBox.style.display = "none";
            }, 600)
        }
    })

</script>