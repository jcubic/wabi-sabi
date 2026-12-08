<?php
/**
 * The front page: bio hero, artwork teaser, latest Aktualności excerpts.
 *
 * Ported from ../open-design-prototype/index.html.
 *
 * @package Wabi_sabi
 */

get_header();
?>

<main id="primary" class="view view-home">

	<div class="band">
	<div class="wrap">
		<div class="hero">
			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="hero-figure">
					<?php the_post_thumbnail( 'large', array( 'class' => 'od-media', 'loading' => false ) ); ?>
					<?php
					$wabi_sabi_caption = wp_get_attachment_caption( get_post_thumbnail_id() );
					if ( $wabi_sabi_caption ) :
						?>
						<figcaption><?php echo esc_html( $wabi_sabi_caption ); ?></figcaption>
					<?php endif; ?>
				</figure>
			<?php endif; ?>
			<div class="hero-text">
				<h1><?php bloginfo( 'name' ); ?></h1>
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<div class="bio-body">
						<?php the_content(); ?>
					</div>
					<?php
				endwhile;
				?>
			</div>
		</div>
	</div>
	</div>

	<?php
	$wabi_sabi_teaser = new WP_Query(
		array(
			'post_type'      => 'artwork',
			'posts_per_page' => 4,
		)
	);
	if ( $wabi_sabi_teaser->have_posts() ) :
		?>
		<div class="band band-sand">
		<div class="wrap">
			<section class="teaser" aria-labelledby="teaser-title">
				<div class="section-head">
					<h2 id="teaser-title"><?php esc_html_e( 'Twórczość', 'wabi-sabi' ); ?></h2>
					<a class="text-link" href="<?php echo esc_url( get_post_type_archive_link( 'artwork' ) ); ?>">
						<?php esc_html_e( 'Zobacz całą twórczość', 'wabi-sabi' ); ?>
						<svg class="od-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M4 12h15M14 7l5 5-5 5"/></svg>
					</a>
				</div>
				<ul class="teaser-list">
					<?php
					while ( $wabi_sabi_teaser->have_posts() ) :
						$wabi_sabi_teaser->the_post();
						?>
						<li>
							<a class="piece" href="<?php echo esc_url( get_post_type_archive_link( 'artwork' ) ); ?>">
								<?php wabi_sabi_artwork_frame(); ?>
								<span class="cap-title"><?php the_title(); ?></span>
							</a>
						</li>
						<?php
					endwhile;
					wp_reset_postdata();
					?>
				</ul>
			</section>
		</div>
		</div>
	<?php endif; ?>

	<?php
	$wabi_sabi_latest = new WP_Query(
		array(
			'post_type'      => 'post',
			'posts_per_page' => 3,
		)
	);
	if ( $wabi_sabi_latest->have_posts() ) :
		?>
		<div class="band">
		<div class="wrap">
			<section class="latest" aria-labelledby="latest-title">
				<div class="section-head">
					<h2 id="latest-title"><?php esc_html_e( 'Aktualności', 'wabi-sabi' ); ?></h2>
					<a class="text-link" href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ); ?>">
						<?php esc_html_e( 'Wszystkie wpisy', 'wabi-sabi' ); ?>
						<svg class="od-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M4 12h15M14 7l5 5-5 5"/></svg>
					</a>
				</div>
				<ul class="excerpts">
					<?php
					while ( $wabi_sabi_latest->have_posts() ) :
						$wabi_sabi_latest->the_post();
						?>
						<li class="excerpt">
							<?php if ( has_post_thumbnail() ) : ?>
								<?php the_post_thumbnail( 'medium_large', array( 'class' => 'od-media', 'loading' => false ) ); ?>
							<?php endif; ?>
							<span class="meta"><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time></span>
							<h3><?php the_title(); ?></h3>
							<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 24 ) ); ?></p>
							<div>
								<a class="text-link" href="<?php the_permalink(); ?>">
									<?php esc_html_e( 'Czytaj dalej', 'wabi-sabi' ); ?>
									<span class="visually-hidden">: <?php the_title(); ?></span>
								</a>
							</div>
						</li>
						<?php
					endwhile;
					wp_reset_postdata();
					?>
				</ul>
			</section>
		</div>
		</div>
	<?php endif; ?>

</main><!-- #primary -->

<?php
get_footer();
