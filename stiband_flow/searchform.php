<?php
/**
 * Search form.
 *
 * @package Stiband_Flow
 */
?>
<form role="search" method="get" class="sf-search" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="sf-search-field"><?php esc_html_e( 'Search', 'stiband-flow' ); ?></label>
	<input type="search" id="sf-search-field" class="sf-search__field" placeholder="<?php esc_attr_e( 'Search…', 'stiband-flow' ); ?>" value="<?php echo esc_attr( get_search_query() ); ?>" name="s">
	<button type="submit" class="sf-search__submit"><?php esc_html_e( 'Search', 'stiband-flow' ); ?></button>
</form>
