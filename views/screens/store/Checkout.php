<?php

	use App\Controllers\LogIn;

	$userId = Login::isLoggedIn();	
?>
<div class="store-wrapper">
	<h4>Checkout</h4>

	<?php if (isset($data->ebook->id)) { ?>
		<form class="item-wrapper" method="POST" action="/store/checkout/init/<?php echo $data->ebook->id; ?>">
			<div class="image-wrapper">
				<img src="<?php echo $data->ebook->preview == "none" ? "/assets/img/ebook.png" :  env('APP_URL') . "/assets/files/img/" . $data->ebook->preview; ?>" alt="">
			</div>
			<div class="content">
				<?php if (!empty($data->message)) { ?><div class="form-response"><?php echo $data->message; ?></div><?php } ?>
				
				<h4><?php echo $data->ebook->title; ?></h4>
				<span>Price: $<?php echo $data->ebook->price; ?></span>

				<div class="description">
					<b>Description</b>
					<p><?php echo $data->ebook->description; ?></p>
				</div>

				<!-- <div class="coupon">
					<input type="text" name="coupon" placeholder="Enter coupon">
				</div> -->

				<div class="meta">
					<div class="sub-total">
						<span>Total price</span>
						<b>$<?php echo $data->ebook->price; ?></b>
					</div>

					<button class="checkout-btn">Checkout</button>
				</div>
			</div>
		</form>
	<?php } else { ?>
		<form class="item-wrapper" method="POST">
			<div class="content">
				<?php if (!empty($data->message)) { ?><div class="form-response"><?php echo $data->message; ?></div><?php } ?>
			</div>
		</form>
	<?php }?>
</div>
<style>
	.store-wrapper {
		display: flex;
		flex-direction: column;
		flex-wrap: wrap;
		gap: 20px;
		width: 100%;
		background-color: #f7f7f7;
		padding: 20px;
		position: relative;
	}
	.store-wrapper h4 {
		color: #222;
		font-size: 18px;
		font-weight: 600;
	}
	 .store-wrapper .description {
		padding: 8px 0px;
		border: 1px solid #eee;
		border-left: none;
		border-right: none;
		margin-top: 20px;
	}
	 .store-wrapper .description b {
		font-size: 12px;
		font-weight: 600;
		margin-bottom: 10px;
	 }
	  .store-wrapper .description p {
		font-size: 13px;
		font-weight: 400;
	  }
	.item-wrapper {
		display: flex;
		flex-direction: column;
		width: 100%;
		background-color: #fff;
		padding: 20px;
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
		max-width: 200px;
		background-color: #ccc;
		overflow: hidden;
	}
	.item-wrapper .image-wrapper img {
		min-width: 100%;
		min-height: 100%;
		object-fit: cover;
	}
	.item-wrapper .content {
		padding: 20px 0px;
		width: 100%;
		max-width: 480px;
	}
	.item-wrapper .content h4 {
		font-size: 18px;
		color: #222;
		font-weight: 500;
		margin-bottom: 8px;
	}
	.item-wrapper .content span {
		color: #222;
		font-size: 15px;
		font-weight: 400;
	}
	.item-wrapper .coupon {
		margin: 20px 0px;
	}
	.item-wrapper .coupon input {	
		display: block;
		background: transparent;
		height: 40px;
		font-size: 13px;
		font-weight: 300;
		color: #222;
		width: 100%;
		padding: 10px;
		border-radius: 4px;
		border: 1px solid #ccc;
	}
	.item-wrapper .meta {
		display: flex;
		justify-content: space-between;
		width: 100%;
		padding: 10px 20px;
		border-radius: 4px;
		border: 1px solid #ccc;
	}
	.item-wrapper .meta button {
		color: #fff;
		font-size: 12px;
		font-weight: 400;
		background-color: var(--primary-color);
		border: none;
		width: 100px;
		height: 40px;
		border-radius: 4px;
		cursor: pointer;
	}
	.item-wrapper .meta .sub-total {
		display: block;
	}
	.item-wrapper .meta span {
		display: block;
		font-size: 12px;
		font-weight: 400;
		margin-bottom: 4px;
	}
	.item-wrapper .meta b {
		display: block;
		font-size: 14px;
		font-weight: 600;
	}
	@media screen and (min-width: 480px) {
	}
	@media screen and (min-width: 720px) {
		.item-wrapper {
			flex-direction: row;
		}
		.item-wrapper .content {
			padding: 0px 20px;
		}
	}
	@media screen and (min-width: 880px) {
	}
	@media screen and (min-width: 960px) {
	}
</style>

<script src="https://checkout.flutterwave.com/v3.js"></script>
<?php if (isset($data->start_transaction)) { ?>
	<script>
		// const checkout_button = document.querySelector(".checkout-btn");
		// checkout_button.addEventListener('click', (e) => {
			// e.preventDefault();
			const flutterwave_checkout =  FlutterwaveCheckout({
				public_key: "<?php echo env("FLUTTER_WAVE_PUBLIC_KEY"); ?>",
				tx_ref: "<?php echo $data->reference; ?>",
				amount: <?php echo $data->ebook->price; ?>,
				currency: "NGN",
				payment_options: "card, banktransfer, ussd",
				redirect_url: "<?php echo env("APP_URL"); ?>/store/checkout/complete/<?php echo $data->ebook->id; ?>",
				onclose: function(incomplete) {
					if (incomplete === true) {
						flutterwave_checkout.close()
					}
				},
				meta: {
					user_id: "<?php echo $data->userId; ?>",
					ebook_id: <?php echo $data->ebook->id; ?>,
				},
				customer: {
					email: "<?php echo $data->email; ?>",
					name: "<?php echo $data->name; ?>"
				},
				customizations: {
					title: "Starmil Store",
					description: "<?php echo $data->ebook->title; ?>",
					logo: "https://starmil.pro/assets/img/hero.png",
				},
			});
		// })
	</script>
<?php } ?>