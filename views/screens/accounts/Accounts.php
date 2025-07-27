{{style: screens/accounts/styles.scss}}

<div class="home-page">

    <div class="cart">
        <div class="content">
            <h3>Cart</h3>

            <ul>
                <li>
                    <span>Product:</span>
                    <span><?php echo $data?->type; ?></span>
                </li>
                <li>
                    <span>Quantity:</span>
                    <span class="cart-quantity">0</span>
                </li>
                <li>
                    <span>Total:</span>
                    <span class="cart-total">0</span>
                </li>
            </ul>

            <button class="ckeckout-btn">Checkout</button>
        </div>
    </div>

    <div class="product-wrapper">
        <div class="product-content">
            <div class="header">
                <h2><?php echo $data?->type; ?></h2>

            </div>

            <ul>
                <?php foreach ($data->acount_list as $account) { ?>
                    <li>
                        <img src="/assets/img/<?php echo $data?->type; ?>-img.png" alt="">
                        <div class="info">
                            <h3><?php echo $data?->category ?? "(tittle)"; ?></h3>
                            <div class="quantity">
                                <span> Per Quantity:</span>
                                <b>₦<?php echo $data->price; ?></b>
                            </div>
                        </div>

                        <div class="col">
                            <a target="_blank" href="<?php echo $account; ?>">View</a>
                            <a class="add-cart" href="#" href="<?php echo $account; ?>">
                                <span>Add</span>
                                <i class="fa-solid fa-plus"></i>
                                <i class="fa-solid fa-minus"></i>
                            </a>
                        </div>
                    </li>
                <?php } ?>
            </ul>
        </div>
    </div>

    <div class="fund-wrapper">
        <div class="content">
            <div class="select-method">
                <h4>Select payment method</h4>
                <ul>
                    <li class="manual-transfer">
                        <i class="fa-solid fa-money-bill-transfer"></i>
                        <span>Wallet Payment</span>
                        <i class="fa-solid fa-chevron-right"></i>
                    </li>
                    <li class="crypto-payment">
                        <i class="fa-solid fa-coins"></i>
                        <span>Crypto Payment</span>
                        <i class="fa-solid fa-chevron-right"></i>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>


<script>
{
    let quantity = 0;
    let total = 0;
    let price = <?php echo $data->price; ?>;
    let account_id = <?php echo $data->account_id; ?>;

    let cart_quantity = document.querySelector(".cart-quantity")
    let cart_total = document.querySelector(".cart-total")

    const add_cart_btn_list = document.querySelectorAll(".add-cart")
    add_cart_btn_list.forEach((item) => {
        item.addEventListener('click', e => {
            e.preventDefault()

            const plus_icon = item.querySelector(".fa-plus")
            const minus_icon = item.querySelector(".fa-minus")

            if (item.classList.contains("added")) {
                quantity = quantity - 1
                total = total - price
                item.classList.remove("added")

                plus_icon.style.display = "block"
                minus_icon.style.display = "none"
                item.querySelector("span").textContent = "add"
            } else {
                quantity = quantity + 1
                total = total + price
                item.classList.add("added")
                plus_icon.style.display = "none"
                minus_icon.style.display = "block"
                item.querySelector("span").textContent = "remove"
            }

            updateCart()
        })
    })

    const updateCart = () => {
        cart_quantity.textContent = quantity
        cart_total.textContent = total
    }


    const checkout_btn = document.querySelector(".ckeckout-btn")

    const fund_wallet = document.querySelector(".fund-wrapper")
    const manual_transfer_btn = document.querySelector(".manual-transfer")
    const crypto_payment_btn = document.querySelector(".crypto-payment")
    const payment_method = fund_wallet.querySelector(".select-method")

    checkout_btn.addEventListener('click', e => {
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

    manual_transfer_btn.addEventListener('click', async (e) => {
        e.preventDefault()
        fund_wallet.style.display = "none"

        try {
            checkout_btn.classList.add("btn-loader");

            const res = await useFetch({
                path: '/v1/order/init',
                method: 'POST',
                data: {
                    account_id: account_id,
                    quantity: quantity
                }
            })

            checkout_btn.classList.remove("btn-loader");
            if (res.status_code == 200) {
                Message.success("Request submitted successfully")
            } else {
                Message.error(res.message)
            }

        } catch (err) {
            checkout_btn.classList.remove("btn-loader");
            Message.error(err.message ?? "An error occurred")
        }
    })


    crypto_payment_btn.addEventListener('click', e => {
        e.preventDefault()
        Message.error("Temporarily unavailable")
    })
}
</script>