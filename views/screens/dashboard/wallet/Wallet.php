{{style: screens/dashboard/wallet/styles.scss}}
<div class="withdraw-section">
    <div class="main-section">
        <div class="tab-wrapper">
            <span>Transfer</span>
            <span class="active">Withdrawal</span>
        </div>

        <div class="earnings-balance">
            <span class="withdraw-box">0.00</span>
            <b>You have $<?php
                if ($data->withdrawal_status == "referrals") {
                    echo round($data->user->referral_balance / 1000, 2);
                } elseif ($data->withdrawal_status == "hike") {
                    echo round($data->user->hike_balance / 1000, 2);
                } else {
                    echo round($data->user->points_balance / 1000, 2);
                }
            ?> Available</b>
        </div>

        <div class="from-sec">
            <img src="/assets/img/wallet-alt-img.png" alt="">
            <div class="info">
                <span>From:</span>
                <span>Total Earning Balance</span>
            </div>
        </div>

        <div class="to-sec">
            <ul>
                <li>
                    <span>Account number: <?php echo $data?->bankAccount?->account_number ?? ""; ?></span>
                    <span>Account Name: <?php echo $data?->bankAccount?->account_name ?? ""; ?></span>
                </li>

                <li>
                    <span>Country: <?php echo $data->user->country; ?></span>
                </li>
            </ul>
        </div>


        <div class="calculator">
            <ul>
                <?php for ($i=1; $i < 10; $i++) { ?>
                    <li class="input-box" input-value="<?php echo $i; ?>">
                        <span><?php echo $i; ?></span>
                    </li>
                <?php } ?>
                <li></li>
                <li class="input-box" input-value="0"><span>0</span></li>
               <li class="back-space"><span><</span></li>
            </ul>

            <div class="action">
                <b>Note : Provide the right Details </b>
                <button class="withdraw-btn">Withdraw</button>
            </div>
        </div>
    </div>

    <div class="withdrawal-modal">
        <div class="withdrawal-modal-content">
            <img src="/assets/img/logo-square.jpg" alt="">
            <h2>Withdrawal success</h2>
            <h3 class="receipt-amount">$500</h3>

            <ul>
                <li class="receipt-item">
                    <b>Sender</b>
                    <span>Anchor</span>
                </li>
                <li class="receipt-item">
                    <b>Beneficiary</b>
                    <span>John Doe</span>
                </li>
                <li class="receipt-item">
                    <b>Account Number</b>
                    <span>Uba</span>
                </li>
                <li class="receipt-item">
                    <b>Status</b>
                    <span>success</span>
                </li>
                <li class="receipt-item">
                    <b>Date</b>
                    <span><?php echo date("D d, M Y"); ?></span>
                </li>
            </ul>

            <div class="actions">
                <button class="close-withdrawal-success-btn">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
    const receipt_values = document.querySelectorAll(".receipt-item")
    const receipt_amount = document.querySelector(".receipt-amount")
    const withdrawal_success_modal = document.querySelector(".withdrawal-modal")
    const withdrawal_success_close_btn = document.querySelector(".close-withdrawal-success-btn")
    const withdraw_box = document.querySelector(".withdraw-box")
    const input_boxes = document.querySelectorAll(".input-box")
    const back_space = document.querySelector(".back-space")

    let withdrawal_amount = 0

    for (let index = 0; index < input_boxes.length; index++) {
        const input_box = input_boxes[index];

        input_box.addEventListener('click', (e) => {
            e.preventDefault()
            const _input_value = input_box.getAttribute("input-value")
            if (withdrawal_amount != 0) {
                withdrawal_amount += _input_value
            } else {
                withdrawal_amount = _input_value
            }
            withdraw_box.textContent = parseFloat(withdrawal_amount)
        })
    }

    back_space.addEventListener('click', (e) => {
        e.preventDefault()
        withdrawal_amount = withdrawal_amount.toString()

        if (withdrawal_amount.length > 1){
            withdrawal_amount = withdrawal_amount.toString().slice(0, -1)
            withdraw_box.textContent = parseFloat(withdrawal_amount)
        } else {
            withdrawal_amount = 0
            withdraw_box.textContent = "0"
        }
        
    })

    const withdraw_btn = document.querySelector(".withdraw-btn")

    withdrawal_success_close_btn.addEventListener('click', (e) => {
        withdrawal_success_modal.style.display = "none"
    })

    withdrawal_success_modal.addEventListener('click', (e) => {
        if (e.target == withdrawal_success_modal) {
            withdrawal_success_modal.style.display = "none"
        }
    })

    withdraw_btn.addEventListener('click', async (e) => {
        e.preventDefault()

        try {
            withdraw_btn.classList.add("btn-loader");

            const res = await useFetch({
                path: '/v1/earnings/withdraw',
                method: 'POST',
                data: {
                    referral_amount: withdrawal_amount,
                    withdraw_type: "referrals"
                }
            })

            withdraw_btn.classList.remove("btn-loader");
            if (res.status_code == 200) {
                withdraw_btn.classList.remove("btn-loader");
                withdrawal_success_modal.style.display = "flex";

                receipt_values[1].querySelector("span").textContent = "<?php echo $data->bankAccount?->account_name ?? ""; ?>"
                receipt_values[2].querySelector("span").textContent = "<?php echo $data->bankAccount?->account_number ?? ""; ?>"
                receipt_amount.textContent = "$" + withdrawal_amount
            } else {
                Message.error(res.message)
            }

        } catch (err) {
            withdraw_btn.classList.remove("btn-loader");
            Message.error(err.message ?? "An error occurred")
        }
    })
</script>