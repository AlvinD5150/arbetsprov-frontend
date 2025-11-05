<?php
/**
 * @file
 * Example view file
 */

/** @var WGR_ExamplePageModel $pageModel */
/** @var WGR_ExamplePageView $this */

?>
<html>
	<head>
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Martel+Sans|Cormorant+Garamond">
		<link rel="stylesheet" type="text/css" href="/css/style.css">
		<title><?= $pageModel->pageTitle ?></title>

		<link rel="stylesheet" href="/css/style.css">
	</head>
	<body>
		<?php

		$productId = 2;
		$product = null;
		$products = $pageModel->products;
		// Get product by id
		foreach ($products as $p) {
			if ($p->id === $productId) {
				$product = $p;
				break;
			}
		}
		?>
		<div class="modal">
			<div class="modal-content">
				<h3><?= $product->name ?></h3>
				<p><?= $product->price ?></p>
				<img src="/images/products/<?= $product->imageFileName ?>">
				<a href="#" class="btn btn--primary">Köp</a>
				<a href="#"class="btn close-modal">Stäng</a>
			</div>
		</div>
		<div class="l-header">
			<div class="l-constrained">
				<div class="header-logo">
					<img src="/images/logo.png">
				</div>
				<ul class="nav site-nav">
					<?php

					if ($pageModel->categories) {
						// Loop names of categories
						foreach ($pageModel->categories as $category) {
							?>
							<li>
								<a href="#" title="<?= $category->name ?>"><?= $category->name ?></a>
							</li>
							<?php
						}
					}

					?>
				</ul>
				<div class="search-input">
					<input class="js-search-input" type="search" placeholder="Sök produkter">
				</div>
			</div>
		</div>
		<div class="startpage-hero">
			<div class="l-constrained">
				<h2>L.Y.X one step gel polish</h2>
				<p>Allt du behöver i en flaska</p>
				<a href="#"class="btn btn--modal">Shoppa nu!</a>
			</div>
			<img src="/images/hero.png">
		</div>
		<div class="startpage-banner">
			<img src="/images/banner-glitter.png">
			<div class="l-constrained">
				<h1><?= $pageModel->pageTitle ?></h1>
				<?= $pageModel->pageDesc ?>
			</div>
		</div>

		<div class="l-constrained">
			<?php

			if ($pageModel->products) {
				?>
				<h2>Nyheter</h2>
				<ul class="product-gallery">
					<?php

					// Loop names of products
					foreach ($pageModel->products as $product) {
						?>
						<li data-title="<?= $product->name ?>" data-color="<?= $product->color ?>" class="product-item js-product is-visible">
							<div class="product-item__img">
								<img src="/images/products/<?= $product->imageFileName ?>">
							</div>
							<h3 class="product-item__title"><?= $product->name ?></h3>
							<div class="product-item__body">	
								<span class="product-item__price"><?= $product->price ?></span>
								<div class="product-item__buttons">
									<a href="#" class="btn">Info</a>
									<a href="#" class="btn btn--primary">Köp</a>
								</div>
							</div>
						</li>
						<?php
					}

					?>
				</ul>
				<?php

			}

			?>
		</div>

		<script src="http://code.jquery.com/jquery-3.3.1.min.js"></script>
		<script src="js/scripts.js"></script>
		<script>
		WGR.example();
		</script>
	</body>
</html>
