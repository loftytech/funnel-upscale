<!DOCTYPE html>
	<html>
	<head>
		<title>{{site_title}}</title>
		<meta charset="utf-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1.0" />
		<link rel="stylesheet" type="text/css" href="<?php echo env('APP_URL') ?>/css/style.css">
		<?php include __DIR__ . "/../../../public/js/app.js.php"; ?>
		<meta name="heleket" content="dc22a833" />
		<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" integrity="sha512-KfkfwYDsLkIlwQp6LFnl8zNdLGxu9YAA1QvwINks4PhcElQSvqcyVLLD9aMhXd13uQjoXtEKNosOWaZqXgel0g==" crossorigin="anonymous" referrerpolicy="no-referrer" rel="stylesheet" />
	</head>

	<body id="root">

	
	{{style: widgets/header/header.styles.scss}}


	<header class="site-header <?php if (isset($data?->is_home)) { echo "home-header"; } ?>">
		<div class="header-content">
			<div class="top-bar">
				<a href="/" class="logo">
					<img src="/assets/img/logo.png" alt="">
					<h2>Logspalaz</h2>
				</a>

				<div class="site-nav">
					<nav>
						<a href="/" class="nav-logo">
							<img src="/assets/img/logo.png" alt="">
							<h2>Logspalaz</h2>
						</a>

						<ul class="menu-links">
							<li><a href="/">Home</a></li>
							<li><a href="/post/about-us">About Us</a></li>
							<li><a href="/dashboard">Profile</a></li>
							<li><a href="/rules">Rules</a></li>
						</ul>
						<ul class="auth-menu">
							<li><a href="/signin">Login</a></li>
							<li><a href="/signup">Get Started</a></li>
						</ul>
					</nav>
				</div>

				<div class="toggle-menu">
					<span></span>
				</div>
			</div>

			<?php if (isset($data->is_home)) { ?>
				<div class="hero-wrapper">
					<div class="hero-content">
						<div class="text-content">
							<span class="meta">Digital Shop</span>
							<h2>Logspalaz: <br> Your One-stop Digital Shop!</h2>
							<p>Logspalaz is a reliable platform for buying and selling digital products. Explore our marketplace for accounts, software, and promotional codes for popular social networks and services. Additionally, our platform offers mailing, promotion, and invitation services, allowing you to receive or provide support for your digital needs.</p>

							<div class="actions">
								<a href="/signup">
									<span>Get Started</span>
									<i class="fa-solid fa-arrow-right"></i>
								</a>
							</div>
						</div>

						<div class="img-content">
							<img src="/assets/img/hero-img.png" alt="">
						</div>
					</div>
				</div>
			<?php } ?>
		</div>
	</header>

	<script>
		let toggleMenu = document.querySelector(".toggle-menu")
		let menuBox = document.querySelector(".site-nav")

		toggleMenu.addEventListener('click', () => {
			menuBox.style.display = "flex";
			setTimeout(() => {
				menuBox.querySelector("nav").style.left = "0px"
			}, 200)
		})

		menuBox.addEventListener('click', (e) => {
			if (e.target == menuBox) {
				menuBox.querySelector("nav").style.left = "-240px"
				setTimeout(() => {
					menuBox.style.display = "none";
				}, 600)
			}
		})

	</script>