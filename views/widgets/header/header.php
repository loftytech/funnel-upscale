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


	<header class="site-header <?php if (isset($data?->is_home)) { echo "home-header"; } else { echo "page-header"; } ?>">
		<div class="header-content">
			<div class="top-bar">
				<a href="/" class="logo">
					<img src="/assets/img/logo.png" alt="">
				</a>

				<div class="site-nav">
					<nav>
						<a href="/" class="nav-logo">
							<img src="/assets/img/logo.png" alt="">
						</a>

						<ul class="menu-links">
							<li><a href="/">Home</a></li>
							<li><a href="/post/about-us">Services</a></li>
							<li><a href="/dashboard">About</a></li>
							<li><a href="/rules">Portfolio</a></li>
							<li><a href="/rules">Contact</a></li>
							<li><a href="/rules">Blog</a></li>
						</ul>
						<ul class="auth-menu">
							<li><a href="/signup">Book an appointment</a></li>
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
							<div class="happy-customers">
								<img src="/assets/img/happy-customers.png" alt="">
							</div>
							<h2>Scale Your Business, Automate Your Success</h2>
							<p>High-Converting Funnels, Stunning Websites, and Engaging Social Media Strategies Tailored for Growth</p>

							<div class="actions">
								<a href="/signup">
									<span>Get Started</span>
								</a>
							</div>
						</div>

						<div class="img-content">

							<div class="first-section">
								<div class="col">
									<img src="/assets/img/discover-strategize.png" alt="">
									<div class="text-col">
										<b>207+</b>
										<span>Completed Projects</span>
									</div>
								</div>

								<img src="/assets/img/design-development.png" alt="">
							</div>

							<div class="second-section">
								<img src="/assets/img/sales-lead.png" alt="">
							</div>

							<div class="third-section">
								<div class="col">
									<img src="/assets/img/automate-scale.png" alt="">
									<div class="text-col">
										<b>4+</b>
										<span>Achievement Awards</span>
									</div>
								</div>

								<img src="/assets/img/launch-optimize.png" alt="">
							</div>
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