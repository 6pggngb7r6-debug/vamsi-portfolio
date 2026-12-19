<?php get_header(); ?>
<main id="main">
	<section class="hero">
		<div class="wrap">
			<h1>Page not found</h1>
			<p>That address doesn't exist on this site.</p>
			<div class="btns"><a class="btn btn-primary" href="<?php echo esc_url( home_url( '/' ) ); ?>">Back to home</a></div>
		</div>
	</section>
</main>
<?php get_footer();
