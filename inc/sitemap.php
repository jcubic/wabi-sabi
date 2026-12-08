<?php
/**
 * add custom sitemap.xml file
 *
 * @package Wabi_sabi
 */
 
add_filter( 'redirect_canonical', function( $redirect_url ) {
    if ( get_query_var( 'custom_sitemap' ) ) {
        return false;
    }
    return $redirect_url;
} );

add_action( 'init', function() {
    add_rewrite_rule( '^sitemap\.xml$', 'index.php?custom_sitemap=1', 'top' );
} );

add_filter( 'query_vars', function( $vars ) {
    $vars[] = 'custom_sitemap';
    return $vars;
} );


function wabi_sabi_sitemap() {
    if ( ! get_query_var( 'custom_sitemap' ) ) {
        return;
    }

    header( 'Content-Type: application/xml; charset=utf-8' );
    echo '<?xml version="1.0" encoding="UTF-8"?>';
    echo '<urlset xmlns="http://sitemaps.org/schemas/sitemap/0.9">';

    $pages = get_pages( array( 'post_status' => 'publish' ) );
    foreach ( $pages as $page ) {
        echo '<url>';
        echo '<loc>' . esc_url( get_permalink( $page->ID ) ) . '</loc>';
        echo '<lastmod>' . get_the_modified_date( 'c', $page->ID ) . '</lastmod>';
        echo '</url>';
    }

    // Archiwum galerii (artwork) - data wzięta z ostatnio dodanej/edytowanej pracy
    $latest_artwork = get_posts( array(
        'post_type'      => 'artwork',
        'posts_per_page' => 1,
        'orderby'        => 'modified',
        'order'          => 'DESC',
    ) );
    $gallery_date = ! empty( $latest_artwork ) ? get_the_modified_date( 'c', $latest_artwork[0]->ID ) : date( 'c' );

    echo '<url>';
    echo '<loc>' . esc_url( get_post_type_archive_link( 'artwork' ) ) . '</loc>';
    echo '<lastmod>' . $gallery_date . '</lastmod>';
    echo '</url>';

    echo '</urlset>';
    exit;
}

add_action( 'template_redirect', 'wabi_sabi_sitemap' );
