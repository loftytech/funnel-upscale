{{style: widgets/menu/styles.scss}}


<header class="site-header <?php if (isset($data?->home)) { echo "home-header"; } else { echo "home-header"; } ?>">
    <div class="top-bar">
        <a href="/dashboard" class="logo">
            <img src="/assets/img/logo.png" alt="">
                <h2>Logspalaz</h2>
        </a>

        <div class="site-nav">
            <nav>
                <a href="/dashboard" class="nav-logo">
                    <img src="/assets/img/logo.png" alt="">
                    <h2>Logspalaz</h2>
                </a>

                <ul class="menu-links">
                    <li><a class="active" href="#">home</a></li>
                    <li><a href="/#accounts">Accounts</a></li>
                    <li><a href="#">Orders</a></li>
                    <li><a href="#">Payments</a></li>
                </ul>
            </nav>
        </div>

        <div class="meta">
            <img src="/assets/svg/search-icon.svg" alt="">
            <img src="/assets/svg/bell-icon.svg" alt="">

            <div class="profile">
                <span>A</span>
                <img src="/assets/svg/down-icon.svg" alt="">
            </div>
        </div>

        <div class="toggle-menu">
            <span></span>
        </div>
    </div>
</header>

<script>
    let toggleMenu = document.querySelector(".toggle-menu")
    let menuBox = document.querySelector(".site-nav")
    const menuItems = document.querySelectorAll(".menu-links li")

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

    menuItems.forEach((item) => {
        item.addEventListener('click', e => {
            if (window.innerWidth < 720) {
                menuBox.querySelector("nav").style.left = "-240px"
                setTimeout(() => {
                    menuBox.style.display = "none";
                }, 600)
            }
        })
    })

</script>