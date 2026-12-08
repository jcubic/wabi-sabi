<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Wabi_sabi
 */

?>

	<footer id="colophon" class="site-footer <?= wp_count_posts()->publish == 0 ? 'band' : 'band-sand' ?>">
		<div class="wrap site-info">
			<p>
				<?php
				printf(
					/* translators: %s: current year. */
					esc_html__( '© %s Urszula Wolska. Wszystkie prace i zdjęcia należą do artystki.', 'wabi-sabi' ),
					esc_html( gmdate( 'Y' ) )
				);
				?>
                                Projekt <a href="https://jakub.jankiewicz.org">Jakub T. Jankiewicz</a>
			</p>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'footer',
					'menu_class'     => 'footer-nav',
					'container'      => false,
					'fallback_cb'    => false,
					'depth'          => 1,
				)
			);
			?>
		</div><!-- .site-info -->
	</footer><!-- #colophon -->
</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>
