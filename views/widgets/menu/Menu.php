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
                <li><a class="<?php if ($data->path == "/") { echo "active"; } ?>" href="/">Home</a></li>
                <li><a class="<?php if ($data->path == "/dashboard") { echo "active"; } ?>" href="/dashboard">Dashboard</a></li>
                    <li><a href="/#accounts">Accounts</a></li>
                    <li><a class="<?php if ($data->path == "/dashboard/orders") { echo "active"; } ?>" href="/dashboard/orders">Orders</a></li>
                    <li><a class="<?php if ($data->path == "/dashboard/payments") { echo "active"; } ?>" href="/dashboard/payments">Payments</a></li>
                </ul>
            </nav>
        </div>

        <div class="meta">
            <img src="/assets/svg/search-icon.svg" alt="">
            <img src="/assets/svg/bell-icon.svg" alt="">

            <div class="profile">
                <span class="open-sub-menu">A</span>
                <img class="open-sub-menu" src="/assets/svg/down-icon.svg" alt="">

                <div class="sub-menu sumbmenu-wrapper">
                    <a class="open-change-password" href="#">Change Password</a>
                    <a href="/logout">Log out</a>
                </div>
            </div>
        </div>

        <div class="toggle-menu">
            <span></span>
        </div>
    </div>
</header>

<script>
{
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


    const submenu_btns = document.querySelectorAll(".open-sub-menu")
    const submenu = document.querySelector(".sumbmenu-wrapper")
    let is_open_submenu = false

    submenu_btns.forEach(item => {
        item.addEventListener("click", e => {
            e.preventDefault()

            if (!is_open_submenu) {
                submenu.style.display = "flex"
                is_open_submenu = true
            } else {
                submenu.style.display = "none"
                is_open_submenu = false
            }
        })
    })

}

</script>