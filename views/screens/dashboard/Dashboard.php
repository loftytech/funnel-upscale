<?php 
    use App\Models\Account;
?>
{{style: screens/dashboard/styles.scss}}
<div class="dashboard">
    <div class="earnings-wrapper">
        <div class="items">
            <div class="row">
                <h4>Wallet Balance</h4>
                <i class="fa-solid fa-circle-dot"></i>
            </div>
            <span><?php echo $data->user->balance; ?></span>
        </div>
        <div class="items">
            <div class="row">
                <h4>Total Orders</h4>
                <i class="fa-solid fa-circle-dot"></i>
            </div>
            <span><?php echo count($data->orders); ?></span>
        </div>
        <div class="items">
            <div class="row">
                <h4>Pending Payments</h4>
                <i class="fa-solid fa-circle-dot"></i>
            </div>
            <span><?php echo $data->pending_payments; ?></span>
        </div>
        <div class="items">
            <div class="row">
                <h4>Total Payemtns</h4>
                <i class="fa-solid fa-circle-dot"></i>
            </div>
            <span><?php echo $data->total_payments; ?></span>
        </div>
    </div>

    <div class="fund-wrapper">
        <div class="content">
            <div class="select-method">
                <h4>Select payment method</h4>
                <ul>
                    <li class="manual-transfer">
                        <i class="fa-solid fa-money-bill-transfer"></i>
                        <span>Manual Transfer</span>
                        <i class="fa-solid fa-chevron-right"></i>
                    </li>
                    <li class="crypto-payment">
                        <i class="fa-solid fa-coins"></i>
                        <span>Crypto Payment</span>
                        <i class="fa-solid fa-chevron-right"></i>
                    </li>
                </ul>
            </div>

            <form class="enter-amount">
                <h4>Enter amount</h4>
                
                <div class="input-sec">
                    <input name="amount" type="text" placeholder="Enter amount" />
                </div>
                <button>Continue</button>
            </form>

            <div class="confirm">
                <p>Your transaction is currently processing and your wallet would be funded after payment has been confirmed</p>
            </div>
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


<script>
{
    const fund_wallet_btn = document.querySelector(".fund-wallet-btn")
    const fund_wallet = document.querySelector(".fund-wrapper")
    const manual_transfer_btn = document.querySelector(".manual-transfer")
    const crypto_payment_btn = document.querySelector(".crypto-payment")
    const payment_method = fund_wallet.querySelector(".select-method")
    const enter_amount = fund_wallet.querySelector(".enter-amount")
    const confirm_modal = fund_wallet.querySelector(".confirm")
    const confirm_btn = enter_amount.querySelector("button")
    const amount = enter_amount.querySelector("input")

    fund_wallet_btn.addEventListener('click', e => {
        e.preventDefault()

        fund_wallet.style.display = "flex"
    })

    fund_wallet.addEventListener('click', e => {
        e.preventDefault()

        if (e.target == fund_wallet) {
            fund_wallet.style.display = "none"
            payment_method.style.display = "block"
            confirm_modal.style.display = "none"
        }
    })

    manual_transfer_btn.addEventListener('click', e => {
        e.preventDefault()
        payment_method.style.display = "none"
        enter_amount.style.display = "block"
    })


    confirm_btn.addEventListener('click', async (e) => {
        e.preventDefault()
        
        try {
            confirm_btn.classList.add("btn-loader");

            const res = await useFetch({
                path: '/v1/payment/init',
                method: 'POST',
                data: {
                    amount: amount.value,
                }
            })

            confirm_btn.classList.remove("btn-loader");
            if (res.status_code == 200) {
                enter_amount.style.display = "none"
                confirm_modal.style.display = "block"
            } else {
                Message.error(res.message)
            }

        } catch (err) {
            confirm_btn.classList.remove("btn-loader");
            Message.error(err.message ?? "An error occurred")
        }
    })

    crypto_payment_btn.addEventListener('click', e => {
        e.preventDefault()
        Message.error("Temporarily unavailable")
    })
}
</script>