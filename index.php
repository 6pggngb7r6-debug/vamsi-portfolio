<?php get_header();
$projects = new WP_Query( array(
	'post_type'      => 'project',
	'posts_per_page' => 12,
	'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'DESC' ),
) );
$has_projects = $projects->have_posts();
$skills = array_filter( array_map( 'trim', explode( "\n", vp( 'skills' ) ) ) );
$about  = array_filter( array_map( 'trim', preg_split( '/\n\s*\n/', vp( 'about' ) ) ) );
$email  = vp( 'email' );

/* Edit these arrays to change experience and results. */
$results = array(
	array( '40%', 'shorter page load times through performance work' ),
	array( '50%', 'more mobile traffic within four months of a responsive redesign' ),
	array( '20%', 'faster project delivery after adopting Agile' ),
	array( 'Higher', 'user retention from iterating on feedback' ),
);
$jobs = array(
	array(
		'title' => 'Senior Web Developer', 'company' => 'Flickin Labs',
		'dates' => 'Apr 2026 to Jun 2026', 'place' => 'Remote',
		'points' => array(
			'Cut website load times by 40% through performance optimisation.',
			'Rebuilt layouts responsively, raising mobile traffic by 50%.',
			'Ran code reviews and developed custom plugins to extend site functionality.',
			'Worked in Agile sprints, which sped up delivery by 20%.',
		),
	),
	array(
		'title' => 'Junior WordPress Developer', 'company' => 'Quadonoe Technologies',
		'dates' => 'Jun 2023 to Mar 2026', 'place' => 'Madhapur, Hyderabad',
		'points' => array(
			'Built custom themes from scratch with PHP, HTML5, CSS3, JavaScript and jQuery.',
			'Used ACF so clients could manage their own content from simple admin screens.',
			'Created custom post types, taxonomies, page templates, archives and content loops.',
			'Wrote PHP forms with validation, sanitisation, file uploads, email and AJAX submission.',
			'Connected forms to CRM platforms, email marketing tools and other third-party APIs.',
			'Secured forms with input validation, output escaping, CSRF protection and spam prevention.',
			'Improved speed with asset loading, image optimisation and caching, and worked with designers and QA on cross-browser delivery.',
		),
	),
);
$caps = array(
	array( 'Custom themes', 'Built from scratch to match a design, with clean templates and reusable components.' ),
	array( 'Custom plugins', 'Functionality that lives outside the theme so it survives a redesign.' ),
	array( 'Editable content with ACF', 'Admin screens that let clients update their own pages safely.' ),
	array( 'Forms and integrations', 'Secure forms that send data to CRMs, email tools and other APIs.' ),
	array( 'Performance', 'Lighter assets, optimised images and caching for faster pages.' ),
	array( 'SEO-friendly builds', 'Semantic markup and fast, responsive pages that search engines can read.' ),
);
?>
<main id="main">

<section class="hero" id="top">
	<div class="wrap hero-grid">
		<div>
			<?php if ( vp( 'status' ) ) : ?><div class="status"><?php echo esc_html( vp( 'status' ) ); ?></div><?php endif; ?>
			<h1><?php echo esc_html( vp( 'headline' ) ); ?></h1>
			<p><?php echo esc_html( vp( 'intro' ) ); ?></p>
			<div class="btns">
				<a class="btn btn-primary" href="#contact">Get a quote</a>
				<a class="btn btn-ghost" href="#experience">See my experience</a>
			</div>
		</div>
		<div class="portrait"><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/vamsi.jpg' ); ?>" alt="Portrait of Vamsi Mosuganti" width="720" height="720"></div>
	</div>
</section>

<section id="results" style="padding-top:0">
	<div class="wrap">
		<dl class="results">
			<?php foreach ( $results as $i => $r ) : ?>
			<div class="result reveal" data-tilt data-d="<?php echo (int) $i * 80; ?>"><strong><?php echo esc_html( $r[0] ); ?></strong><span><?php echo esc_html( $r[1] ); ?></span></div>
			<?php endforeach; ?>
		</dl>
	</div>
</section>

<section id="experience">
	<div class="wrap">
		<div class="sec-head"><h2>Experience</h2><p>Where I've worked and what I delivered.</p></div>
		<?php foreach ( $jobs as $j ) : ?>
		<article class="job reveal" data-tilt>
			<div class="job-meta"><b><?php echo esc_html( $j['dates'] ); ?></b><?php echo esc_html( $j['place'] ); ?></div>
			<div>
				<h3><?php echo esc_html( $j['title'] ); ?></h3>
				<p class="co"><?php echo esc_html( $j['company'] ); ?></p>
				<ul><?php foreach ( $j['points'] as $p ) echo '<li>' . esc_html( $p ) . '</li>'; ?></ul>
			</div>
		</article>
		<?php endforeach; ?>
	</div>
</section>

<section id="services">
	<div class="wrap">
		<div class="sec-head"><h2>What I build</h2><p>The work I can take on for you.</p></div>
		<div class="caps">
			<?php foreach ( $caps as $i => $c ) : ?>
			<div class="cap reveal" data-tilt data-d="<?php echo (int) $i * 70; ?>"><h3><?php echo esc_html( $c[0] ); ?></h3><p><?php echo esc_html( $c[1] ); ?></p></div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php if ( $has_projects ) : ?>
<section id="work">
	<div class="wrap">
		<div class="sec-head"><h2>Selected work</h2><p>Sites and products I've built and shipped.</p></div>
		<div class="work-list">
		<?php while ( $projects->have_posts() ) : $projects->the_post();
			$url  = get_post_meta( get_the_ID(), '_vp_url', true );
			$tags = array_filter( array_map( 'trim', explode( ',', (string) get_post_meta( get_the_ID(), '_vp_tags', true ) ) ) ); ?>
			<article class="project reveal">
				<?php if ( has_post_thumbnail() ) : ?>
					<span class="shot"><?php the_post_thumbnail( 'vp-shot', array( 'loading' => 'lazy' ) ); ?></span>
				<?php else : ?>
					<span class="shot empty" aria-hidden="true"><?php echo esc_html( mb_substr( get_the_title(), 0, 1 ) ); ?></span>
				<?php endif; ?>
				<div>
					<h3><?php the_title(); ?></h3>
					<?php if ( $tags ) : ?><ul class="tags"><?php foreach ( $tags as $t ) echo '<li>' . esc_html( $t ) . '</li>'; ?></ul><?php endif; ?>
					<p><?php echo esc_html( get_the_excerpt() ); ?></p>
					<?php if ( $url ) : ?><a class="visit" href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener">Visit site</a><?php endif; ?>
				</div>
			</article>
		<?php endwhile; wp_reset_postdata(); ?>
		</div>
	</div>
</section>
<?php endif; ?>

<section class="about" id="about">
	<div class="wrap">
		<div class="sec-head"><h2>About and skills</h2><p>How I work and the tools I use.</p></div>
		<div class="about-grid">
			<div class="about-text">
				<?php foreach ( $about as $para ) echo '<p>' . esc_html( $para ) . '</p>'; ?>
				<h3>Education</h3>
				<p class="fact">Bachelor of Computers, SVKP &amp; Dr. KS Raju Arts &amp; Science College (A)</p>
				<h3>Languages</h3>
				<p class="fact">English and Telugu, both native</p>
			</div>
			<ul class="skills">
				<?php foreach ( $skills as $s ) echo '<li>' . esc_html( $s ) . '</li>'; ?>
			</ul>
		</div>
	</div>
</section>

<section class="contact" id="contact">
	<div class="wrap contact-grid">
		<div>
			<h2>Get a quote for your website</h2>
			<p class="lead">Tell me what you need and when you need it. I'll reply with a plan and a price.</p>
			<?php if ( $email ) : ?><a class="mail" href="mailto:<?php echo esc_attr( antispambot( $email ) ); ?>"><?php echo esc_html( antispambot( $email ) ); ?></a><?php endif; ?>
			<p class="loc">Based in Hyderabad, India. Open to remote work.</p>
			<ul class="social">
				<?php if ( vp( 'github' ) ) : ?><li><a href="<?php echo esc_url( vp( 'github' ) ); ?>" target="_blank" rel="noopener">GitHub</a></li><?php endif; ?>
				<?php if ( vp( 'linkedin' ) ) : ?><li><a href="<?php echo esc_url( vp( 'linkedin' ) ); ?>" target="_blank" rel="noopener">LinkedIn</a></li><?php endif; ?>
			</ul>
		</div>
		<div class="form-card reveal">
			<form id="quote-form" novalidate data-whatsapp="<?php echo esc_attr( preg_replace( '/\D/', '', vp( 'whatsapp' ) ) ); ?>">
				<div class="form-grid">
					<div class="field"><label for="q-name">Your name</label><input id="q-name" name="name" type="text" autocomplete="name"><span class="err">Enter your name.</span></div>
					<div class="field"><label for="q-email">Email</label><input id="q-email" name="email" type="email" autocomplete="email"><span class="err">Enter a valid email address.</span></div>
					<div class="field"><label for="q-phone">Contact number</label><input id="q-phone" name="phone" type="tel" autocomplete="tel"><span class="err">Enter a valid phone number.</span></div>
					<div class="field"><label for="q-type">Type of website</label>
						<select id="q-type" name="type"><option value="">Choose one</option><option>Business website</option><option>Portfolio</option><option>Online store (WooCommerce)</option><option>Blog or news site</option><option>Landing page</option><option>Custom plugin or feature</option><option>Redesign or speed fix</option><option>Other</option></select>
						<span class="err">Choose a website type.</span></div>
					<div class="field full"><label for="q-deadline">When do you need it finished?</label>
						<select id="q-deadline" name="deadline"><option value="">Choose a deadline</option><option>Within 1 week</option><option>Within 2 weeks</option><option>Within 1 month</option><option>2 to 3 months</option><option>Flexible</option></select>
						<span class="err">Choose a deadline.</span></div>
					<div class="field full"><label for="q-brief">Website brief</label><textarea id="q-brief" name="brief" placeholder="What is the site for, which pages or features do you need, and any sites you like?"></textarea><span class="err">Add a short brief.</span></div>
				</div>
				<div class="form-actions">
					<button class="btn btn-primary" type="submit">Send enquiry on WhatsApp</button>
					<p class="form-note">This opens WhatsApp with your details filled in. Press send there to deliver your enquiry.</p>
				</div>
				<div class="form-done" id="form-done" role="status">WhatsApp should be opening. If it didn't, <a id="wa-link" href="#" target="_blank" rel="noopener">open the message here</a>.</div>
			</form>
		</div>
	</div>
</section>

</main>
<?php get_footer();
