<?php
/**
 * The template for the search form
 *
 * @package Goooch
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<div class="input-group">
		<input type="search" class="search-field form-control" placeholder="<?php esc_attr_e( 'Search...', 'goooch' ); ?>" value="<?php echo esc_attr( get_search_query() ); ?>" name="s" title="<?php esc_attr_e( 'Search for:', 'goooch' ); ?>" />
		<button type="submit" class="btn btn-primary" aria-label="<?php esc_attr_e( 'Search', 'goooch' ); ?>">
			<i class="bi bi-search"></i>
		</button>
	</div>
</form>
