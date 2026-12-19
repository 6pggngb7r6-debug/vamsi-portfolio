<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip" href="#main">Skip to content</a>
<header class="site-header">
	<div class="wrap">
		<a class="brand" href="#top"><?php bloginfo( 'name' ); ?></a>
		<button class="nav-toggle" aria-expanded="false" aria-controls="site-nav">Menu</button>
		<nav class="nav" id="site-nav" aria-label="Main">
			<ul>
				<li><a href="#experience">Experience</a></li>
				<li><a href="#services">Services</a></li>
				<li><a href="#about">Skills</a></li>
				<li><a href="#contact">Get a quote</a></li>
			</ul>
		</nav>
	</div>
</header>
