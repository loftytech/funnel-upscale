<?php 
    use App\Models\Account;
?>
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
                <li>Quantity</li>
                <li>Cost</li>
                <li>Total</li>
                <li>Status</li>
                <li>Action</li>
            </ul>

            <?php
                 for ($i=0; $i < count($data->orders); $i++) {
                    $Account = new Account();
                    $order = $data->orders[$i];
                    $account = $Account->where('id', $order->account_id)->first();
                ?>
                <ul class="body">
                    <li><?php echo $order->id; ?></li>
                    <li><?php echo $order->type; ?></li>
                    <li><?php echo $account->category; ?></li>
                    <li><?php echo $order->quantity; ?></li>
                    <li><?php echo $order->price; ?></li>
                    <li><?php echo $order->total; ?></li>
                    <li><?php echo $order->status; ?></li>
                    <li><a href="/orders/export?order_id=<?php echo $order->id; ?>">Export</a></li>
                </ul>
            <?php } ?>
        </div>
    </div>
</div>
