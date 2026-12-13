<?php
/**
 * Stop logged-out visitors listing the site's user accounts.
 * WordPress hands out usernames at /wp-json/wp/v2/users, via ?author=N and
 * in the users sitemap. Usernames are half of a login (AT Health security
 * check, 22 Oct 2026). Logged-in users keep the REST route: the editor needs it.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
add_filter( 'rest_endpoints', 'dp_hide_rest_users' );
add_action( 'template_redirect', 'dp_block_author_enumeration', 1 );
add_filter( 'wp_sitemaps_add_provider', 'dp_remove_users_sitemap', 10, 2 );
function dp_hide_rest_users( $endpoints ) {
    if ( is_user_logged_in() ) { return $endpoints; }
    foreach ( array_keys( $endpoints ) as $route ) {
        if ( 0 === strpos( $route, '/wp/v2/users' ) ) { unset( $endpoints[ $route ] ); }
    }
    return $endpoints;
}
function dp_block_author_enumeration() {
    if ( isset( $_GET['author'] ) || is_author() ) { wp_safe_redirect( home_url( '/' ), 301 ); exit; }
}
function dp_remove_users_sitemap( $provider, $name ) {
    return ( 'users' === $name ) ? false : $provider;
}

/**
 * Pages are the pharmacy's own pages, so their public share summary (oEmbed,
 * /wp-json/oembed/1.0/embed) names the pharmacy and links to the home page,
 * exactly as WordPress does for a page with no author. Without this, saving a
 * page in the edit screen fills an empty author with the signed-in account,
 * and the summary then shows that person's name and user slug (13 Dec 2026).
 * Posts keep their named author.
 */
add_filter( 'oembed_response_data', 'dp_oembed_page_author_is_pharmacy', 20, 2 );
function dp_oembed_page_author_is_pharmacy( $data, $post ) {
    if ( is_array( $data ) && $post instanceof WP_Post && 'page' === $post->post_type ) {
        $data['author_name'] = get_bloginfo( 'name' );
        $data['author_url']  = get_home_url();
    }
    return $data;
}
