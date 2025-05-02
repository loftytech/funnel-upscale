<!DOCTYPE html>
	<html>
	<head>

		<title>{{site_title}}</title>
		<meta charset="utf-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1.0" />
		<link rel="stylesheet" type="text/css" href="<?php echo env('APP_URL') ?>/css/dashboard.css">

		<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" integrity="sha512-KfkfwYDsLkIlwQp6LFnl8zNdLGxu9YAA1QvwINks4PhcElQSvqcyVLLD9aMhXd13uQjoXtEKNosOWaZqXgel0g==" crossorigin="anonymous" referrerpolicy="no-referrer" rel="stylesheet" />
		<?php include __DIR__ . "/../../../public/js/app.js.php"; ?>
	</head>

	<body id="root">

	{{style: layouts/dashboard/styles.scss}}

		<?php include __DIR__ . "/../../widgets/menu/Menu.php"; ?>

		<div class="wrapper">
			<div class="main-content <?php if (isset($data?->path) && $data?->path == "/dashboard") { echo "overview-wrapper"; } ?>">
				{{content}}
			</div>
		</div>
	</body>
</html>