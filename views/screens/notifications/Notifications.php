{{style: screens/notifications/styles.scss}}
<div class="shares-section">

    <div class="main-section">
        
        <?php for ($i=0; $i < 6; $i++) { ?>
            <div class="items">
                <i class="fa-solid fa-plus"></i>
                <span>Zulu shares</span>
                <span>2:56pm</span>
            </div>
        <?php } ?>
    </div>


    <div class="side-section">
        <div class="activities">
            <div class="head">
                <h3>News Feeds</h3>
            </div>

            <div class="tab-wrapper">
                <span>Top Earners</span>
                <span>New Books</span>
            </div>

            <?php for ($i=0; $i < 6; $i++) { ?>
                <div class="items">
                    <b><?php echo $i +1; ?></b>
                    <div class="content">
                        <div class="img-wrapper">
                            <img src="https://images.unsplash.com/photo-1695840358933-16dd7baa6dfb?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxlZGl0b3JpYWwtZmVlZHw0fHx8ZW58MHx8fHx8&auto=format&fit=crop&w=900&q=60" alt="profile image">
                        </div>

                        <div class="text-content">
                            <span>Affiliate balance</span>
                            <span>$500,345.00</span>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
</div>
