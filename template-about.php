<?php
/**
 * Template Name: O artystce
 * Template Post Type: page
 *
 * The bio + contact page. Ported from ../open-design-prototype/o-artystce.html.
 *
 * @package Wabi_sabi
 */

get_header();

while ( have_posts() ) :
	the_post();
	$wabi_sabi_email = get_theme_mod( 'wabi_sabi_contact_email', '' );
	$wabi_sabi_phone = get_theme_mod( 'wabi_sabi_contact_phone', '' );
	?>

	<main id="primary" class="view wrap">
		<div class="hero page-hero">
			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="hero-figure">
					<?php the_post_thumbnail( 'large', array( 'class' => 'od-media portrait', 'loading' => false ) ); ?>
				</figure>
			<?php endif; ?>
			<div class="hero-text">
				<span class="eyebrow"><?php esc_html_e( 'O artystce', 'wabi-sabi' ); ?></span>
				<h1 class="view-title"><?php the_title(); ?></h1>
				<!--<p class="lede"><?php esc_html_e( 'Malarka i artystka książki.', 'wabi-sabi' ); ?></p>-->
				<div class="about-body">
					<?php the_content(); ?>

					<?php if ( $wabi_sabi_email || $wabi_sabi_phone ) : ?>
						<div class="contact-block" id="kontakt" tabindex="-1" aria-labelledby="contact-label">
							<span class="eyebrow" id="contact-label"><?php esc_html_e( 'Kontakt', 'wabi-sabi' ); ?></span>
							<p class="contact-line">
								<?php if ( $wabi_sabi_email ) : ?>
									<span class="od-nowrap">
										<span class="lbl"><?php esc_html_e( 'E-mail:', 'wabi-sabi' ); ?></span>
										<a href="mailto:<?php echo esc_attr( $wabi_sabi_email ); ?>"><?php echo esc_html( $wabi_sabi_email ); ?></a>
									</span>
								<?php endif; ?>
								<?php if ( $wabi_sabi_email && $wabi_sabi_phone ) : ?>
									<span class="sep" aria-hidden="true">·</span>
								<?php endif; ?>
								<?php if ( $wabi_sabi_phone ) : ?>
									<span class="od-nowrap">
										<span class="lbl"><?php esc_html_e( 'Tel.:', 'wabi-sabi' ); ?></span>
										<a href="tel:<?php echo esc_attr( preg_replace( '/[^+\d]/', '', $wabi_sabi_phone ) ); ?>"><?php echo esc_html( $wabi_sabi_phone ); ?></a>
									</span>
								<?php endif; ?>
							</p>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</main><!-- #primary -->

	<?php
endwhile;

get_footer();
