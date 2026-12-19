<?php
if ( ! defined( 'ABSPATH' ) ) exit;

function vp_defaults() {
	return array(
		'status'   => 'Available for new projects',
		'headline' => 'WordPress developer building fast, SEO-friendly custom sites.',
		'intro'    => 'I\'m Vamsi Mosuganti, a WordPress developer in Hyderabad with 3 years of experience in custom themes, plugins and ACF-powered admin screens, with a focus on page speed and search visibility.',
		'about'    => "I build WordPress sites from scratch with PHP, HTML5, CSS3, JavaScript and jQuery, following WordPress coding standards. I like clean, reusable code and pages that load quickly on any device.\n\nI work well with designers, QA engineers and stakeholders, and I keep projects maintainable after launch.",
		'skills'   => "WordPress\nPHP\nTheme development\nPlugin development\nAdvanced Custom Fields (ACF)\nSEO\nJavaScript, jQuery and AJAX\nHTML and CSS\nResponsive design\nMySQL\nPython",
		'email'    => 'vamsimosuganti6@gmail.com',
		'github'   => 'https://github.com/6pggngb7r6-debug',
		'linkedin' => '',
		'whatsapp' => '919121330368',
	);
}
function vp( $key ) {
	$d = vp_defaults();
	return get_theme_mod( 'vp_' . $key, isset( $d[ $key ] ) ? $d[ $key ] : '' );
}

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'script', 'style' ) );
	add_image_size( 'vp-shot', 1200, 750, true );
} );

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'vp-fonts', 'https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,700;12..96,800&family=Instrument+Sans:wght@400;500;600&display=swap', array(), null );
	wp_enqueue_style( 'vp-style', get_stylesheet_uri(), array( 'vp-fonts' ), wp_get_theme()->get( 'Version' ) );
	wp_enqueue_script( 'vp-main', get_template_directory_uri() . '/assets/main.js', array(), wp_get_theme()->get( 'Version' ), true );
} );

/* Projects */
add_action( 'init', function () {
	register_post_type( 'project', array(
		'labels'       => array( 'name' => 'Projects', 'singular_name' => 'Project', 'add_new_item' => 'Add new project' ),
		'public'              => false,
		'publicly_queryable'  => false,
		'show_ui'             => true,
		'show_in_menu'        => true,
		'has_archive'         => false,
		'show_in_rest'        => true,
		'menu_icon'    => 'dashicons-portfolio',
		'supports'     => array( 'title', 'excerpt', 'thumbnail', 'page-attributes' ),
		'rewrite'      => false,
	) );
} );

add_action( 'add_meta_boxes', function () {
	add_meta_box( 'vp_project', 'Project details', function ( $post ) {
		wp_nonce_field( 'vp_project', 'vp_project_nonce' );
		$url  = get_post_meta( $post->ID, '_vp_url', true );
		$tags = get_post_meta( $post->ID, '_vp_tags', true );
		echo '<p><label>Live site URL<br><input type="url" name="vp_url" value="' . esc_attr( $url ) . '" style="width:100%"></label></p>';
		echo '<p><label>Tech tags (comma separated)<br><input type="text" name="vp_tags" value="' . esc_attr( $tags ) . '" style="width:100%" placeholder="WooCommerce, ACF, Custom theme"></label></p>';
		echo '<p>Use the Excerpt box for the short description and the Featured image for the screenshot. Set Order in Page Attributes to control the sequence.</p>';
	}, 'project', 'normal' );
} );

add_action( 'save_post_project', function ( $id ) {
	if ( ! isset( $_POST['vp_project_nonce'] ) || ! wp_verify_nonce( $_POST['vp_project_nonce'], 'vp_project' ) ) return;
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
	if ( ! current_user_can( 'edit_post', $id ) ) return;
	update_post_meta( $id, '_vp_url', esc_url_raw( wp_unslash( $_POST['vp_url'] ?? '' ) ) );
	update_post_meta( $id, '_vp_tags', sanitize_text_field( wp_unslash( $_POST['vp_tags'] ?? '' ) ) );
} );

/* Customizer */
add_action( 'customize_register', function ( $c ) {
	$c->add_section( 'vp_content', array( 'title' => 'Portfolio content', 'priority' => 30 ) );
	$fields = array(
		'status'   => array( 'Availability note', 'text' ),
		'headline' => array( 'Headline', 'textarea' ),
		'intro'    => array( 'Intro under headline', 'textarea' ),
		'about'    => array( 'About text (blank line between paragraphs)', 'textarea' ),
		'skills'   => array( 'Services / skills (one per line)', 'textarea' ),
		'email'    => array( 'Email address', 'text' ),
		'github'   => array( 'GitHub URL', 'url' ),
		'linkedin' => array( 'LinkedIn URL', 'url' ),
		'whatsapp' => array( 'WhatsApp number for enquiries (with country code, digits only)', 'text' ),
	);
	$d = vp_defaults();
	foreach ( $fields as $key => $f ) {
		$c->add_setting( 'vp_' . $key, array(
			'default'           => $d[ $key ],
			'sanitize_callback' => $f[1] === 'url' ? 'esc_url_raw' : 'sanitize_textarea_field',
		) );
		$c->add_control( 'vp_' . $key, array( 'label' => $f[0], 'section' => 'vp_content', 'type' => $f[1] ) );
	}
} );

add_action( 'after_switch_theme', 'flush_rewrite_rules' );

add_action( 'wp_head', function () {
	echo "<script>document.documentElement.className+=' js';</script>\n";
}, 1 );
