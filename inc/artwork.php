<?php
/**
 * The "artwork" (Praca) post type that backs the Galeria archive.
 *
 * The design export has one gallery screen plus a JS lightbox, no separate page per work, so a
 * single artwork view is redirected back to the archive instead of being built out as its own
 * template — keeping the one gallery/lightbox screen from the design instead of inventing a page.
 *
 * @package Wabi_sabi
 */

/**
 * Registers the artwork post type and its artwork_type taxonomy.
 */
function wabi_sabi_register_artwork() {
	register_post_type(
		'artwork',
		array(
			'labels'       => array(
				'name'          => __( 'Prace', 'wabi-sabi' ),
				'singular_name' => __( 'Praca', 'wabi-sabi' ),
				'add_new_item'  => __( 'Dodaj nową pracę', 'wabi-sabi' ),
				'edit_item'     => __( 'Edytuj pracę', 'wabi-sabi' ),
				'all_items'     => __( 'Wszystkie prace', 'wabi-sabi' ),
				'search_items'  => __( 'Szukaj prac', 'wabi-sabi' ),
				'not_found'     => __( 'Nie znaleziono prac', 'wabi-sabi' ),
			),
			'public'       => true,
			'has_archive'  => 'galeria',
			'rewrite'      => array(
				'slug'       => 'praca',
				'with_front' => false,
			),
			'menu_icon'    => 'dashicons-art',
			'supports'     => array( 'title', 'editor', 'thumbnail' ),
			'show_in_rest' => true,
		)
	);

	register_taxonomy(
		'artwork_type',
		'artwork',
		array(
			'labels'            => array(
				'name'          => __( 'Rodzaje prac', 'wabi-sabi' ),
				'singular_name' => __( 'Rodzaj pracy', 'wabi-sabi' ),
			),
			'hierarchical'      => true,
			'public'            => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array( 'slug' => 'rodzaj-pracy' ),
		)
	);
}
add_action( 'init', 'wabi_sabi_register_artwork' );

/**
 * A single artwork has no page of its own in the design — only the Galeria archive and its
 * lightbox — so send any direct visit back to the archive instead of falling through to the
 * theme's generic single.php.
 */
function wabi_sabi_redirect_single_artwork() {
	if ( is_singular( 'artwork' ) ) {
		wp_safe_redirect( get_post_type_archive_link( 'artwork' ), 301 );
		exit;
	}
}
add_action( 'template_redirect', 'wabi_sabi_redirect_single_artwork' );

/**
 * Registers the rok/technika/wymiary (year/technique/dimensions) meta fields shown in the
 * gallery lightbox's facts list.
 */
function wabi_sabi_register_artwork_meta() {
	$fields = array( 'artwork_rok', 'artwork_technika', 'artwork_wymiary' );
	foreach ( $fields as $field ) {
		register_post_meta(
			'artwork',
			$field,
			array(
				'type'              => 'string',
				'single'            => true,
				'show_in_rest'      => true,
				'sanitize_callback' => 'sanitize_text_field',
				'auth_callback'     => function () {
					return current_user_can( 'edit_posts' );
				},
			)
		);
	}
}
add_action( 'init', 'wabi_sabi_register_artwork_meta' );

/**
 * Adds the rok/technika/wymiary meta box to the artwork editor.
 */
function wabi_sabi_add_artwork_meta_box() {
	add_meta_box(
		'wabi_sabi_artwork_facts',
		__( 'Dane pracy', 'wabi-sabi' ),
		'wabi_sabi_render_artwork_meta_box',
		'artwork',
		'side'
	);
}
add_action( 'add_meta_boxes', 'wabi_sabi_add_artwork_meta_box' );

/**
 * Renders the rok/technika/wymiary fields.
 *
 * @param WP_Post $post Current post.
 */
function wabi_sabi_render_artwork_meta_box( $post ) {
	wp_nonce_field( 'wabi_sabi_save_artwork_meta', 'wabi_sabi_artwork_meta_nonce' );
	$fields = array(
		'artwork_rok'      => __( 'Rok', 'wabi-sabi' ),
		'artwork_technika' => __( 'Technika', 'wabi-sabi' ),
		'artwork_wymiary'  => __( 'Wymiary', 'wabi-sabi' ),
	);
	foreach ( $fields as $key => $label ) {
		?>
		<p>
			<label for="<?php echo esc_attr( $key ); ?>"><strong><?php echo esc_html( $label ); ?></strong></label><br>
			<input
				type="text"
				id="<?php echo esc_attr( $key ); ?>"
				name="<?php echo esc_attr( $key ); ?>"
				value="<?php echo esc_attr( get_post_meta( $post->ID, $key, true ) ); ?>"
				class="widefat"
			>
		</p>
		<?php
	}
}

/**
 * Saves the rok/technika/wymiary fields.
 *
 * @param int $post_id Post being saved.
 */
function wabi_sabi_save_artwork_meta( $post_id ) {
	if (
		! isset( $_POST['wabi_sabi_artwork_meta_nonce'] )
		|| ! wp_verify_nonce( $_POST['wabi_sabi_artwork_meta_nonce'], 'wabi_sabi_save_artwork_meta' )
		|| ! current_user_can( 'edit_post', $post_id )
	) {
		return;
	}

	foreach ( array( 'artwork_rok', 'artwork_technika', 'artwork_wymiary' ) as $key ) {
		if ( isset( $_POST[ $key ] ) ) {
			update_post_meta( $post_id, $key, sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) );
		}
	}
}
add_action( 'save_post_artwork', 'wabi_sabi_save_artwork_meta' );

/**
 * The two placeholder icons from the design export: a folded-book shape for "Sztuka książki"
 * and a brushstroke shape for "Malarstwo", shown until a real photo is attached.
 */
function wabi_sabi_artwork_placeholder_path() {
	$terms = get_the_terms( get_the_ID(), 'artwork_type' );
	$slug  = ( $terms && ! is_wp_error( $terms ) ) ? $terms[0]->slug : '';

	if ( 'malarstwo' === $slug ) {
		return 'M78 30 C 70 16, 52 10, 36 16 C 18 23, 10 44, 16 62 C 22 80, 42 90, 60 86 C 76 82, 88 66, 86 48';
	}

	return 'M50 30 C 40 24, 24 22, 12 26 L 12 76 C 24 72, 40 74, 50 80 C 60 74, 76 72, 88 76 L 88 26 C 76 22, 60 24, 50 30 Z M50 30 L 50 80';
}

/**
 * The aspect ratio for the current artwork's .frame: the attached photo's real ratio, or a
 * fallback while no photo has been uploaded yet.
 *
 * @param string $fallback e.g. "4 / 5".
 */
function wabi_sabi_artwork_ratio( $fallback = '4 / 5' ) {
	if ( has_post_thumbnail() ) {
		$meta = wp_get_attachment_metadata( get_post_thumbnail_id() );
		if ( ! empty( $meta['width'] ) && ! empty( $meta['height'] ) ) {
			return $meta['width'] . ' / ' . $meta['height'];
		}
	}
	return $fallback;
}

/**
 * Renders the .frame for the current artwork in the loop: the real photo once one is attached,
 * otherwise the same placeholder the design export shows for a not-yet-filled-in work.
 *
 * @param string $fallback_ratio Aspect ratio to use while there is no photo yet.
 */
function wabi_sabi_artwork_frame( $fallback_ratio = '4 / 5' ) {
	$ratio = wabi_sabi_artwork_ratio( $fallback_ratio );
	?>
	<span class="frame" style="--ratio: <?php echo esc_attr( $ratio ); ?>">
		<?php if ( has_post_thumbnail() ) : ?>
			<?php the_post_thumbnail( 'medium_large', array( 'class' => 'od-media', 'loading' => false ) ); ?>
		<?php else : ?>
			<svg viewBox="0 0 100 100" aria-hidden="true"><path d="<?php echo esc_attr( wabi_sabi_artwork_placeholder_path() ); ?>" fill="none" stroke="currentColor" stroke-width="3" stroke-linejoin="round"/></svg>
			<span class="ph"><?php esc_html_e( 'Zdjęcie pracy — do uzupełnienia', 'wabi-sabi' ); ?></span>
		<?php endif; ?>
	</span>
	<?php
}
