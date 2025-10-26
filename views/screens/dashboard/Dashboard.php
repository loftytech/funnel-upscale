<?php 
    use App\Models\Account;
?>
{{style: screens/dashboard/styles.scss}}
<div class="dashboard">
    <div class="first-section">
        <div class="main-wrapper">
            <div class="main-balance">
                <div class="row">
                    <h2>NGN<?php echo $data->user->balance; ?></h2>
                    <i class="fa-regular fa-eye"></i>
                </div>

                <span>Wallet Balance</span>

                <button class="fund-wallet-btn">Fund Wallet</button>
            </div>
            <div class="earnings-wrapper">
                <!-- <div class="items">
                    <h4><?php echo $data->user->balance; ?></h4>
                    <span>Wallet Balance</span>
                </div> -->
                <div class="items">
                    <h4><?php echo count($data->orders); ?></h4>
                    <span>Total Orders</span>
                </div>
                <div class="items">
                    <h4><?php echo $data->pending_payments; ?></h4>
                    <span>Pending Payments</span>
                </div>
                <div class="items">
                    <h4><?php echo $data->total_payments; ?></h4>
                    <span>Total Payemtns</span>
                </div>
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
                    <p>
                        Your transaction is currently processing and your wallet would be funded after payment has been confirmed. 
                        <br>
                        <br> Paying with opay... 
                        <br> pay to;
                        <br> 👉 9037497273 akinyemi bolaji  OPAY 
                        <br>
                        <br> Paying from other banks.... pay to;
                        <br> 👉 Activities Resources Hub
                        <br> 3000756025 kuda
                        <br>
                        <br>Kindly send your payment receipt screenshot for confirmation: 
                        <a class="receipt-link" href="https://t.me/logspalaz" target="_blank">https://t.me/logspalaz</a>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="second-section">
        <div class="history-wrapper">
            <div class="top-bar">
                <h2>Order History</h2>

                <a href="/dashboard/orders">View All</a>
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


    <div class="change-password">
        <form class="content form-container">
            <div class="close">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M18 6L6 18" stroke="#EF4444" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M6 6L18 18" stroke="#EF4444" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>

            <h2>Change Password</h2>

            <div class="input-sec">
                <label for="#">Current Password</label>
                <input name="current_password" type="password" />
            </div>

            <div class="input-sec">
                <label for="#">New Password</label>
                <input name="new_password" type="password" />
            </div>
            <div class="input-sec">
                <label for="#">Confirm Password</label>
                <input name="confirm_password" type="password" />
            </div>

            <input type="hidden" name="nocsrf" value="<?php echo $_SESSION['token'] ?? ""; ?>">

            <button class="signin-btn">Change Password</button>

                    </form>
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


<script>
    const submenu = document.querySelector(".sumbmenu-wrapper")
    let open_change_password = document.querySelector(".open-change-password")
    let change_password = document.querySelector(".change-password")
    let close_change_password = document.querySelector(".change-password .close")

    open_change_password.addEventListener("click", e => {
        e.preventDefault()
        change_password.style.display = "flex"
        submenu.style.display = "none"
    })

    change_password.addEventListener('click', e => {
        if (e.target == change_password) {
            change_password.style.display = "none"
        }
    })

    close_change_password.addEventListener('click', e => {
        change_password.style.display = "none"
    })
</script>


<script>
    const form = document.querySelector('.form-container')
    const submit_btn = document.querySelector('.form-container button')

    form.addEventListener('submit', async (e) => {
        e.preventDefault(); // Prevent the form from submitting the traditional way

        const formData = new FormData(form);
        const plainObject = Object.fromEntries(formData.entries());

        if (plainObject.new_password != plainObject.confirm_password)
            return Message.error("New psswords don't match")
        
        try {
            submit_btn.classList.add("btn-loader");

            const res = await useFetch({
                path: '/v1/password/change',
                method: 'POST',
                contentType: 'multipart/form-data',
                data: formData
            })

            submit_btn.classList.remove("btn-loader");
            if (res.status_code == 200) {
                window.location.href = "/dashboard"
            } else {
                Message.error(res.message)
            }

        } catch (err) {
            submit_btn.classList.remove("btn-loader");
            Message.error(err.message ?? "An error occurred")
        }
    });
</script>

<script>
    const receiptLink = document.querySelector(".receipt-link")
    receiptLink.addEventListener("click", (e) => {
        window.open(receiptLink.href, "_blank");
    })
</script>