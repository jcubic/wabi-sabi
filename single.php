<?php
/**
 * A single Aktualności article.
 *
 * Ported from ../open-design-prototype/aktualnosci/*.html.
 *
 * @package Wabi_sabi
 */

get_header();

while ( have_posts() ) :
	the_post();
	$wabi_sabi_prev = get_previous_post();
	$wabi_sabi_next = get_next_post();
	?>

	<main id="primary" class="view wrap">
		<article <?php post_class( 'article' ); ?>>
			<a class="text-link" href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ); ?>">
				<svg class="od-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M20 12H5M10 7l-5 5 5 5"/></svg>
				<?php esc_html_e( 'Wróć do aktualności', 'wabi-sabi' ); ?>
			</a>
			<h1><?php the_title(); ?></h1>
			<span class="meta">
				<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
				· <?php
					/* translators: %s: estimated reading time in minutes. */
					printf( esc_html__( '%s min czytania', 'wabi-sabi' ), max( 1, (int) round( str_word_count( wp_strip_all_tags( get_the_content() ) ) / 200 ) ) );
				?>
			</span>
			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="article-figure">
					<?php the_post_thumbnail( 'large', array( 'class' => 'od-media', 'loading' => false ) ); ?>
				</figure>
			<?php endif; ?>
			<div class="article-body">
				<?php the_content(); ?>
			</div>

			<?php if ( $wabi_sabi_prev || $wabi_sabi_next ) : ?>
				<nav class="article-nav" aria-label="<?php esc_attr_e( 'Więcej wpisów', 'wabi-sabi' ); ?>">
					<div class="prev">
						<?php if ( $wabi_sabi_prev ) : ?>
							<a class="pager" href="<?php echo esc_url( get_permalink( $wabi_sabi_prev ) ); ?>">
								<span class="dir"><?php esc_html_e( 'Wcześniej', 'wabi-sabi' ); ?></span>
								<span class="ttl"><?php echo esc_html( get_the_title( $wabi_sabi_prev ) ); ?></span>
							</a>
						<?php endif; ?>
					</div>
					<div class="next">
						<?php if ( $wabi_sabi_next ) : ?>
							<a class="pager" href="<?php echo esc_url( get_permalink( $wabi_sabi_next ) ); ?>">
								<span class="dir"><?php esc_html_e( 'Później', 'wabi-sabi' ); ?></span>
								<span class="ttl"><?php echo esc_html( get_the_title( $wabi_sabi_next ) ); ?></span>
							</a>
						<?php endif; ?>
					</div>
				</nav>
			<?php endif; ?>
		</article>
	</main><!-- #primary -->

	<?php
	if ( comments_open() || get_comments_number() ) :
		comments_template();
	endif;
endwhile;

get_footer();
