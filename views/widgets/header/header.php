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


	<header class="site-header <?php if (isset($data?->home)) { echo "home-header"; } else { echo "home-header"; } ?>">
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
					</ul>
					<ul class="auth-menu">
						<li><a href="/signin">Login</a></li>
						<li><a href="/signup">Signup</a></li>
					</ul>
				</nav>
			</div>

			<div class="toggle-menu">
				<span></span>
			</div>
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