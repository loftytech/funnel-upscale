{{style: widgets/menu/styles.scss}}

<?php

    use App\Framework\Database\Database;

	$advert = Database::query('SELECT permalink FROM posts WHERE post_type="post" ORDER BY id DESC LIMIT 1');
?>

<div class="slide-menu">
    <div class="menu-content">
        <div class="menu-head">
            <div class="nav-logo">
                <img src="/assets/img/anchor-banner.png" alt="">
            </div>
            <div class="close-menu">
                <i class="fa-solid fa-xmark"></i>
            </div>
        </div>
        <ul>
            <li>
                <a href="/">
                    <i class="fa-solid fa-gauge"></i>
                    <span>Home</span>
                </a>
            </li>
            <?php if ($advert) { ?>
                <li>
                    <a href="/post/<?php echo $advert[0]["permalink"]; ?>">
                        <i class="fa-brands fa-adversal"></i>
                        <span>Blog Post</span>
                    </a>
                </li>
            <?php } ?>
            <li>
                <a href="/dashboard/profile">
                    <i class="fa-solid fa-user"></i>
                    <span>Profile</span>
                </a>
            </li>
            <li>
                <a href="/dashboard/vendor-dashboard">
                    <i class="fa-solid fa-shop"></i>
                    <span>Vendor Dashboard</span>
                </a>
            </li>
            <li>
                <a href="/dashboard/team-dashboard">
                    <i class="fa-solid fa-people-group"></i>
                    <span>Team Dashboard</span>
                </a>
            </li>
            <li>
                <a href="/dashboard/activities">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                    <span>Recent Activities</span>
                </a>
            </li>
            <li>
                <a href="/dashboard/withdrawal-history">
                    <i class="fa-solid fa-landmark-dome"></i>
                    <span>Withdrawal History</span>
                </a>
            </li>
            <li>
                <a href="#" class="convert-earnings-toggle">
                    <i class="fa-solid fa-arrow-right-arrow-left"></i>
                    <span>Earnings Converter</span>
                </a>
            </li>
            <li>
                <a href="/dashboard/skills">
                    <i class="fa-solid fa-palette"></i>
                    <span>Advanced Skills</span>
                </a>
            </li>
            <li>
                <a href="/logout">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    <span>Logout</span>
                </a>
            </li>
        </ul>
    </div>
</div>


<script>
        window.onload = () => {
            const menuToggle = document.querySelector(".menu-toggle")
            const menuDrawer = document.querySelector(".slide-menu")
            const menuContent = document.querySelector(".menu-content")
            const closeMenuBtn = document.querySelector(".close-menu")

            menuToggle.addEventListener('click', (e) => {
                e.preventDefault()
                console.log(menuDrawer.style.display);
                menuDrawer.style.display = "block"

                setTimeout(() => {
                    menuContent.style.left = "0px"
                    menuDrawer.style.background = "var(--overlay-bg-color)"
                }, 50)
            })

            menuDrawer.addEventListener('click', (e) => {
                // e.preventDefault()

                if (e.target == menuDrawer) {
                    closeMenu()
                }
            })

            const closeMenu = () => {
                menuContent.style.left = "-240px"
                menuDrawer.style.background = "#fff0"

                setTimeout(() => {
                    menuDrawer.style.display = "none"
                }, 200)
            }

            closeMenuBtn.addEventListener('click', (e) => {
                e.preventDefault()
                closeMenu()
            })
        }
</script>