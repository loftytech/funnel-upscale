{{style: widgets/nav/styles.scss}}

<div class="nav-wrapper">
    <a href="#" class="items <?php (isset($data?->path) && $data->path == "menu") ? "active" : "" ; ?> menu-toggle">
        <div class="toggle-menu">
            <span></span>
        </div>
        <b>Menu</b>
    </a>
    <a href="/dashboard" class="items <?php echo (isset($data?->path) && $data->path == "/dashboard") ? "active" : "" ; ?>">
        <img src="/assets/img/dashboard-icon.png" alt="">
        <b>Dashboard</b>
    </a>
    <a href="/dashboard/market-place" class="items <?php echo (isset($data?->path) && $data->path == "/dashboard/market-place") ? "active" : "" ; ?>">
        <img src="/assets/img/market-icon.png" alt="">
        <b>Marketplace</b>
    </a>
    <a href="/dashboard/withdrawal" class="items <?php echo (isset($data?->path) && $data->path == "/dashboard/withdrawal") ? "active" : "" ; ?>">
        <img src="/assets/img/wallet-icon.png" alt="">
        <b>Withdrawal</b>
    </a>
</div>

