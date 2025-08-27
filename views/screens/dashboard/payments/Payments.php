<?php 
    use App\Models\Account;
?>
{{style: screens/dashboard/payments/styles.scss}}
<div class="dashboard">
    <div class="payment-wrapper">
        <div class="top-bar">
            <h2>Payment History</h2>

            <a href="/dashboard/payments">View All</a>
        </div>

        <div class="table">
            <ul class="head">
                <li>ID</li>
                <li>Type</li>
                <li>Amout</li>
                <li>Order Id</li>
                <li>Status</li>
            </ul>

            <?php
                for ($i=0; $i < count($data->payments); $i++) {
                    $Account = new Account();
                    $payment = $data->payments[$i];
                ?>
                <ul class="body">
                    <li><?php echo $payment->id; ?></li>
                    <li><?php echo $payment->type; ?></li>
                    <li><?php echo $payment->order_id; ?></li>
                    <li><?php echo $payment->amount; ?></li>
                    <li><?php echo $payment->status; ?></li>
                </ul>
            <?php } ?>
        </div>
    </div>
</div>