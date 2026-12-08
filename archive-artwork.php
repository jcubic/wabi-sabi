<?php
/**
 * The Galeria archive: gallery grid + large-view lightbox for the artwork post type.
 *
 * Ported from ../open-design-prototype/galeria.html.
 *
 * @package Wabi_sabi
 */

get_header();
?>

<main id="primary" class="view wrap">
	<span class="eyebrow"><?php esc_html_e( 'Galeria', 'wabi-sabi' ); ?></span>
	<h1 class="view-title" id="gallery-title" tabindex="-1"><?php esc_html_e( 'Twórczość', 'wabi-sabi' ); ?></h1>
	<p class="lede"><?php esc_html_e( 'Obrazy i obiekty', 'wabi-sabi' ); ?></p>

	<?php if ( have_posts() ) : ?>
		<ul class="gallery-grid">
			<?php
			while ( have_posts() ) :
				the_post();
				$wabi_sabi_rok      = get_post_meta( get_the_ID(), 'artwork_rok', true );
				$wabi_sabi_technika = get_post_meta( get_the_ID(), 'artwork_technika', true );
				$wabi_sabi_wymiary  = get_post_meta( get_the_ID(), 'artwork_wymiary', true );
				// A real photo gets a plain link to its full-size file: on mobile (see js/site.js)
				// that opens the browser's native image view instead of the dialog, so visitors can
				// pinch-zoom the actual file instead of a dialog-sized copy of it.
				$wabi_sabi_full_src = has_post_thumbnail() ? wp_get_attachment_image_url( get_post_thumbnail_id(), 'full' ) : '';
				$wabi_sabi_tag      = $wabi_sabi_full_src ? 'a' : 'button';
				?>
				<li>
					<<?php echo esc_attr( $wabi_sabi_tag ); ?>
						class="piece"
						<?php echo $wabi_sabi_full_src ? 'href="' . esc_url( $wabi_sabi_full_src ) . '"' : 'type="button"'; ?>
						data-work aria-haspopup="dialog"
						data-title="<?php the_title_attribute(); ?>"
						data-rok="<?php echo esc_attr( $wabi_sabi_rok ); ?>"
						data-technika="<?php echo esc_attr( $wabi_sabi_technika ); ?>"
						data-wymiary="<?php echo esc_attr( $wabi_sabi_wymiary ); ?>"
					>
						<?php wabi_sabi_artwork_frame(); ?>
						<span class="cap-title"><?php the_title(); ?></span>
					</<?php echo esc_attr( $wabi_sabi_tag ); ?>>
				</li>
				<?php
			endwhile;
			?>
		</ul>
		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<p><?php esc_html_e( 'Galeria jest jeszcze pusta.', 'wabi-sabi' ); ?></p>
	<?php endif; ?>
</main><!-- #primary -->

<dialog class="lightbox" id="lightbox" aria-labelledby="lb-title">
	<div class="lightbox-bar">
		<div class="lightbox-steps">
			<button class="icon-btn" type="button" id="lb-prev" aria-label="<?php esc_attr_e( 'Poprzednia praca', 'wabi-sabi' ); ?>">
				<svg class="od-icon" style="--od-icon-size: 1.25rem" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M15 5l-7 7 7 7"/></svg>
			</button>
			<button class="icon-btn" type="button" id="lb-next" aria-label="<?php esc_attr_e( 'Następna praca', 'wabi-sabi' ); ?>">
				<svg class="od-icon" style="--od-icon-size: 1.25rem" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M9 5l7 7-7 7"/></svg>
			</button>
		</div>
		<button class="icon-btn" type="button" id="lb-close">
			<svg class="od-icon" style="--od-icon-size: 1.25rem" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>
			<span><?php esc_html_e( 'Zamknij', 'wabi-sabi' ); ?></span>
		</button>
	</div>
	<div class="lightbox-inner">
		<div class="frame big" id="lb-media"></div>
		<div class="lightbox-info">
			<h2 id="lb-title"></h2>
			<dl class="facts">
				<div><dt><?php esc_html_e( 'Rok', 'wabi-sabi' ); ?></dt><dd id="lb-rok"></dd></div>
				<div id="lb-technika-row"><dt><?php esc_html_e( 'Technika', 'wabi-sabi' ); ?></dt><dd id="lb-technika"></dd></div>
				<div id="lb-wymiary-row"><dt><?php esc_html_e( 'Wymiary', 'wabi-sabi' ); ?></dt><dd id="lb-wymiary"></dd></div>
			</dl>
		</div>
	</div>
</dialog>

<?php
get_footer();
