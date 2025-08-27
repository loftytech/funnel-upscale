<?php 
    use App\Models\Account;
?>
{{style: screens/dashboard/orders/styles.scss}}
<div class="dashboard">
    <div class="history-wrapper">
        <div class="top-bar">
            <h2>Order History</h2>
        </div>

        <div class="table">
            <ul class="head">
                <li>S/N</li>
                <li>Name</li>
                <li>Type</li>
                <li>Quantity</li>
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
                    <li><?php echo $order->total; ?></li>
                    <li><?php echo $order->status; ?></li>
                    <li><a href="/orders/export?order_id=<?php echo $order->id; ?>">Export</a></li>
                </ul>
            <?php } ?>
        </div>
    </div>
</div>
