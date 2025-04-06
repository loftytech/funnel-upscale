<?php
	use App\Controllers\LogIn;

	$userId = Login::isLoggedIn();	
?>
<div class="store-wrapper">
	<h2>Store Front</h2>
	 <div class="product-container">
		<?php foreach ($data->ebooks as $ebook) { ?>
			<div class="item-wrapper">
				<div class="image-wrapper">
					<?php
						$img_url =  $ebook->preview == "none" ? "/assets/img/ebook.png" : env('APP_URL') . "/assets/files/img/" . $ebook->preview;
					?>
					<img src="<?php echo $img_url; ?>" alt="">
				</div>
				<div class="content">
					<div class="rating">
						<img src="/assets/svg/star-icon.svg" alt="">
						<img src="/assets/svg/star-icon.svg" alt="">
						<img src="/assets/svg/star-icon.svg" alt="">
					</div>
					<h4><?php echo $ebook->title; ?></h4>
					<span>$<?php echo $ebook->price; ?></span>
					<ul class="actions">
						<a class="view-product" href="#" p-image="<?php echo $img_url; ?>" p-title="<?php echo $ebook->title; ?>" p-description="<?php echo $ebook->description; ?>" p-phone="<?php echo $ebook->seller->phone; ?>" p-price="<?php echo $ebook->price; ?>">View</a>
						<a href="tel:<?php echo $ebook->seller->phone; ?>">Contact</a>
					</ul>
				</div>
			</div>
		<?php } ?>
	 </div>


	 <div class="product-details-modal">
		<div class="product-details">
			<img src="http://localhost:8002/assets/files/img/66dd8d9e36adb6.64873435.png" alt="">
			<h4>Nice product title</h4>
			<b>Price: $0.0</b>
			<p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Eaque mollitia est repellendus ducimus modi? Quia quidem nesciunt dolor praesentium eius fugit nam? Architecto unde odit veritatis tempora libero autem amet?</p>
			<a href="#">Contact seller</a>
		</div>
	 </div>
</div>
<style>
	.product-details-modal {
		display: none;
		justify-content: center;
		align-items: center;
		position: fixed;
		width: 100%;
		height: 100vh;
		top: 0px;
		left: 0px;
		background-color: #0006;
		cursor: pointer;
	}
	.product-details {
		width: 100%;
		max-width: 420px;
		background-color: var(--bg-color);
		padding: 20px;
		border-radius: 8px;
		max-height: calc(100vh - 20px);
		overflow-y: scroll;
		animation: open_modal 0.5s ease-in-out 1;
		cursor: default;
	}

	@keyframes open_modal {
		from {
			opacity: 0.2;
			scale: 0.2;
		}

		to {
			opacity: 1;
			scale: 1;
		}
	}

	.product-details img {
		width: 100%;
		margin-bottom: 20px;
	}

	.product-details h4 {
		color: var(--text-color);
		font-size: 14px;
		font-weight: 600;
		margin-bottom: 10px;
	}

	.product-details b {
		display: block;
		color: var(--text-color);
		font-size: 14px;
		font-weight: 600;
		margin-bottom: 20px;
	}

	.product-details p {
		color: var(--light-text-color);
		font-size: 14px;
		font-weight: 400;
		line-height: 24px;
		margin-bottom: 20px;
	}

	.product-details a {
		display: flex;
		justify-content: center;
		align-items: center;
		border-radius: 4px;
		background-color: var(--primary-color);
		color: #fff;
		height: 40px;
		flex: 1;
		font-size: 14px;
	}

	.store-wrapper {
		width: 100%;
		background-color: var(--bg-color);
		padding: 20px;
		max-width: 1080px;
		margin: 0px auto;
	}

	.store-wrapper h2 {
		color: var(--text-color);
		font-weight: 700;
		font-size: 20px;
		margin-bottom: 20px;
	}
	.product-container {
		display: flex;
		flex-direction: column;
		flex-wrap: wrap;
		gap: 20px;
		width: 100%;
		position: relative;
	}
	.item-wrapper {
		display: block;
		width: 100%;
		background-color: transparent;
		/* border-radius: 8px; */
		overflow: hidden;
		box-sizing: 0px 0px 20px -5px #222;
	}
	.item-wrapper .image-wrapper {
		display: flex;
		justify-content: center;
		align-items: center;
		position: relative;
		height: 200px;
		width: 100%;
		background-color: #ccc;
		overflow: hidden;
	}
	.item-wrapper .image-wrapper img {
		min-width: 100%;
		min-height: 100%;
		object-fit: cover;
	}
	.item-wrapper .content .rating {
		display: flex;
		gap: 4px;
		margin-bottom: 10px;
	}

	.item-wrapper .content .rating img {
		width: 20px;
	}

	.item-wrapper .content {
		padding: 10px 0px;
	}
	.item-wrapper .content h4 {
		font-size: 18px;
		color: var(--text-color);
		font-weight: 500;
		margin-bottom: 8px;
	}
	.item-wrapper .content span {
		color: var(--text-color);
		font-size: 15px;
		font-weight: 400;
	}
	.item-wrapper .content .actions {
		display: flex;
		gap: 10px;
		margin-top: 20px;
	}

	.item-wrapper .content .actions a {
		display: flex;
		justify-content: center;
		align-items: center;
		border-radius: 4px;
		background-color: var(--primary-color);
		color: #fff;
		height: 40px;
		flex: 1;
		font-size: 14px;
	}

	.item-wrapper .content .actions a:first-child {
		background-color: transparent;
		border: 1px solid var(--primary-color);
		color: var(--primary-color);
	}
	@media screen and (min-width: 480px) {
		.store-wrapper {
			flex-direction: row;
		}
		.item-wrapper {
			width: calc(50% - 10px);
		}
	}
	@media screen and (min-width: 720px) {
		.item-wrapper {
			width: calc(33.33% - 13.33px);
		}
	}
	@media screen and (min-width: 880px) {
		.item-wrapper {
			width: calc(25% - 15px);
		}
	}
	@media screen and (min-width: 960px) {
		/* .item-wrapper {
			width: calc(20% - 16px);
		} */
	}
</style>


<script>
	const product_modal = document.querySelector(".product-details-modal")
	const product_actions = document.querySelectorAll(".view-product")

	product_actions.forEach((item) => {
		item.addEventListener('click', (e) => {
			e.preventDefault()

			product_modal.style.display = "flex"

			product_modal.querySelector("img").setAttribute("src", item.getAttribute("p-image"))
			product_modal.querySelector("h4").textContent = item.getAttribute("p-title")
			product_modal.querySelector("p").textContent = item.getAttribute("p-description")
			product_modal.querySelector("b").textContent = item.getAttribute("p-price")
			product_modal.querySelector("a").setAttribute("href", "tel:" + item.getAttribute("p-phone"))
		})
	})

	product_modal.addEventListener('click', (e) => {
		if (e.target == product_modal) {
			product_modal.style.opacity = "0.2"
			product_modal.style.scale = "0.2"

			setTimeout(() => {
				product_modal.style.display = "flex"
			}, 501);
		}
	})

	
</script>