{{style: screens/dashboard/market_place/styles.scss}}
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

            <div class="open-form">
                <span>add product</span>
            </div>
        </div>
    </div>

    
    <div class="featured-wrapper">
        <ul>
            <li>
                <img src="/assets/img/market/bags-overlay.png" alt="">
                <div class="text-content">
                    <h2>Bags</h2>
                    <p>Marketplace we have so many Bags of Your Choose.</p>
                </div>
            </li>
            <li>
                <img src="/assets/img/market/shoes-overlay-1.png" alt="">
                <div class="text-content">
                    <h2>Shoes</h2>
                    <p>We have Shop of many sizes both males and females</p>
                </div>
            </li>
            <li>
                <img src="/assets/img/market/shoes-overlay-2.png" alt="">
                <div class="text-content">
                    <h2>Shoes</h2>
                    <p>We have Shop of many sizes both males and females </p>
                </div>
            </li>
        </ul>
    </div>


    <div class="categories-section">
        <div class="heading">
            <img src="/assets/img/categories-img.png" alt="">
            <h2>Explore Categories</h2>
        </div>

        <div class="catrgoies-wrapper">
            <div class="items">
                <div class="text-content">
                    <h2>Shoe</h2>
                    <p>Click to check our shoes Collections</p>
                </div>

                <div class="img-content">
                    <img src="/assets/img/market/shoe-img.png" alt="">
                </div>
            </div>

            <div class="items">
                <div class="text-content">
                    <h2>Bag</h2>
                    <p>Click to check our Bag Collections</p>
                </div>

                <div class="img-content">
                    <img src="/assets/img/market/bag-img.png" alt="">
                </div>
            </div>

            <div class="items">
                <div class="text-content">
                    <h2>Clothes</h2>
                    <p>Click to check our Clothes  Collections</p>
                </div>

                <div class="img-content">
                    <img src="/assets/img/market/cloth-img.png" alt="">
                </div>
            </div>
        </div>

        <div class="tab-wrapper">
            <a class="active" href="#">New Deals</a>
            <a href="#">Discounts</a>
            <a href="#">Top Deals</a>
        </div>

        <div class="games-wraper">
            <ul>
                <?php foreach ($data->products as $product) { ?>
                    <li>
                        <a href="/dashboard/market-place/<?php echo $product->id; ?>">
                            <div class="img-content">
                                <img src="<?php echo "/assets/files/img/" . $product->preview; ?>" alt="">
                            </div>
                            <div class="text-content">
                                <p><?php echo $product->title; ?></p>

                                <div class="meta">
                                    <span>$<?php echo $product->price; ?></span>

                                    <div class="rating">
                                        <img src="/assets/svg/star-icon.svg" alt="">
                                        <img src="/assets/svg/star-icon.svg" alt="">
                                        <img src="/assets/svg/star-icon.svg" alt="">
                                    </div>
                                </div>
                            </div>

                            <div class="action">
                                <button>Add to cart</button>
                            </div>
                        </a>
                    </li>
                <?php } ?>
            </ul>
        </div>
    </div>
    
    <div class="form-modal add-product-modal">
        <div class="modal-content form-wrapper" style="height: unset; min-height: unset;">
            <form class="profile-withdrawal" method="POST" action="">
                <h4>Add Product</h4>
                <div class="form-response converter-response"></div>
                <input type="text" class="product-name" placeholder="Product Name" value="">
                <input type="text" class="product-price" placeholder="Product Price" value="">
                <select class="product-category" name="category" id="">
                    <option value="shoes">shoes</option>
                    <option value="bags">bags</option>
                    <option value="shirts">shirts</option>
                    <option value="others">others</option>
                </select>
                <textarea class="product-description" name="description" id="" placeholder="Enter description"></textarea>
                <label class="img-label" for="product-img">
                    <input id="product-img" type="file" accept="image/*" name="" id="" readonly>
                    <img src="" alt="">
                    <span>select product image</span>
                </label>
                <button class="submit-btn">submit</button>
            </form>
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