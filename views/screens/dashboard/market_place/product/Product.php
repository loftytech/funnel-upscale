{{style: screens/dashboard/market_place/product/styles.scss}}
<div class="dashboard">
    <div class="user-info">
        <div class="welcome">
            <h4>Dashboard</h4>
            <p>
                Welcome! <b><?php echo $data->user->username; ?></b>
            </p>

            <div class="online-status">
                <span>Active Now</span>
            </div>
        </div>

        <div class="rank-sec">
            <div class="text-content">
                <img src="/assets/img/profile-img.png" alt="">
            </div>
        </div>
    </div>

    <div class="product-item">
        <div class="product-img">
            <?php
                $img_url = "/assets/img/default-img.png";
                if ($data->product->preview) {
                    $img_url = '/assets/files/img/'.$data->product->preview;
                }
            ?>
            <img src="<?php echo $img_url; ?>" alt="">
        </div>

        <h2><?php echo $data->product->title; ?></h2>

        <p><?php echo $data->product->description; ?></p>

        <div class="action">
            <a href="tel:<?php echo $data->seller->phone; ?>">
                <img src="/assets/img/phone-icon.png" alt="">
                Contact Seller
            </a>
        </div>
    </div>
</div>


<script>
    const fileInput = document.getElementById('product-img');
    const imagePreview = document.querySelector('.img-label img');
    let file = null

    fileInput.addEventListener('change', function() {
        file = this.files[0];
        if (file) {
            const reader = new FileReader();
            
            reader.onload = function(e) {
                imagePreview.src = e.target.result;
                imagePreview.style.display = 'block';
            }
            
            reader.readAsDataURL(file);
        }
    });



    let openBtn = document.querySelector('.open-form');
    let addProductModal = document.querySelector('.add-product-modal');

    openBtn.addEventListener('click', (e) => {
        e.preventDefault()
        addProductModal.style.display = "flex"
    })

    addProductModal.addEventListener('click', (e) => {
        if (e.target == addProductModal) {
            addProductModal.style.display = "none"
        }
    })


    const submit_btn = document.querySelector(".submit-btn")
    const product_name = document.querySelector(".product-name")
    const product_price = document.querySelector(".product-price")
    const product_category = document.querySelector(".product-category")
    const product_description = document.querySelector(".product-description")

    submit_btn.addEventListener('click', async (e) => {
        e.preventDefault()

        try {
            submit_btn.classList.add("btn-loader");

            const formData = new FormData();

            formData.append("preview", file)
            formData.append("name", product_name.value)
            formData.append("price", product_price.value)
            formData.append("category", product_category.value)
            formData.append("description", product_description.value)

            const res = await useFetch({
                path: '/v1/product/add',
                method: 'POST',
                contentType: 'multipart/form-data',
                data: formData
            })

            submit_btn.classList.remove("btn-loader");
            if (res.status_code == 200) {
                Message.success("Request submitted successfully")
            } else {
                Message.error(res.message)
            }

        } catch (err) {
            submit_btn.classList.remove("btn-loader");
            Message.error(err.message ?? "An error occurred")
        }
    })
</script>