{{style: screens/dashboard/styles.scss}}
<div class="dashboard">
    <div class="earnings-wrapper">
        <div class="items">
            <div class="row">
                <h4>Balance</h4>
                <i class="fa-solid fa-circle-dot"></i>
            </div>
            <span>45</span>
        </div>
        <div class="items">
            <div class="row">
                <h4>Balance</h4>
                <i class="fa-solid fa-circle-dot"></i>
            </div>
            <span>45</span>
        </div>
        <div class="items">
            <div class="row">
                <h4>Balance</h4>
                <i class="fa-solid fa-circle-dot"></i>
            </div>
            <span>45</span>
        </div>
        <div class="items">
            <div class="row">
                <h4>Balance</h4>
                <i class="fa-solid fa-circle-dot"></i>
            </div>
            <span>45</span>
        </div>
    </div>


    <div class="history-wrapper">
        <h2>History</h2>

        <div class="table">
            <ul class="head">
                <li>S/N</li>
                <li>Name</li>
                <li>Type</li>
                <li>Amount</li>
                <li>Cost</li>
                <li>Total</li>
                <li>Action</li>
            </ul>

            <?php for ($i=0; $i < 10; $i++) { ?>
                <ul class="body">
                    <li>1</li>
                    <li>3k Friends</li>
                    <li>Facebook</li>
                    <li>32</li>
                    <li>4000</li>
                    <li>9088</li>
                    <li><a href="#">Export</a></li>
                </ul>
            <?php } ?>
        </div>
    </div>
</div>
