<?php
/**
 * The Aktualności (studio journal) post list.
 *
 * Ported from ../open-design-prototype/aktualnosci.html. Used for the blog index because the
 * front page is static (see front-page.php) and "Aktualności" is set as the page for posts.
 *
 * @package Wabi_sabi
 */

get_header();

$wabi_sabi_journal_page = get_post( get_option( 'page_for_posts' ) );
?>

<main id="primary" class="view wrap">

	<?php if ( $wabi_sabi_journal_page ) : ?>
		<div class="hero">
			<?php if ( has_post_thumbnail( $wabi_sabi_journal_page ) ) : ?>
				<figure class="hero-figure">
					<?php echo get_the_post_thumbnail( $wabi_sabi_journal_page, 'large', array( 'class' => 'od-media', 'loading' => false ) ); ?>
				</figure>
			<?php endif; ?>
			<div class="hero-text">
				<span class="eyebrow"><?php esc_html_e( 'Aktualności', 'wabi-sabi' ); ?></span>
				<h1 class="view-title" style="margin-top: 0"><?php echo esc_html( get_the_title( $wabi_sabi_journal_page ) ); ?></h1>
				<?php if ( $wabi_sabi_journal_page->post_excerpt ) : ?>
					<p class="lede"><?php echo esc_html( $wabi_sabi_journal_page->post_excerpt ); ?></p>
				<?php endif; ?>
			</div>
		</div>
	<?php endif; ?>

	<?php if ( have_posts() ) : ?>
		<ol class="journal-list" reversed>
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<li class="journal-item">
					<?php if ( has_post_thumbnail() ) : ?>
						<a href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
							<?php the_post_thumbnail( 'medium_large', array( 'class' => 'od-media', 'loading' => false ) ); ?>
						</a>
					<?php endif; ?>
					<div class="body">
						<span class="meta">
							<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
							· <?php
								/* translators: %s: estimated reading time in minutes. */
								printf( esc_html__( '%s min czytania', 'wabi-sabi' ), max( 1, (int) round( str_word_count( wp_strip_all_tags( get_the_content() ) ) / 200 ) ) );
							?>
						</span>
						<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
						<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 28 ) ); ?></p>
						<a class="text-link" href="<?php the_permalink(); ?>">
							<?php esc_html_e( 'Czytaj dalej', 'wabi-sabi' ); ?>
							<span class="visually-hidden">: <?php the_title(); ?></span>
						</a>
					</div>
				</li>
				<?php
			endwhile;
			?>
		</ol>
		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<p><?php esc_html_e( 'Brak wpisów.', 'wabi-sabi' ); ?></p>
	<?php endif; ?>

</main><!-- #primary -->

<?php
get_footer();
