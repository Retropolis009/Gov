<?php
/**
 * Search results.
 */

get_header();
?>
	<div id="page-header">
		<div class="c-container">
			<div class="page-title">
				<h1>
					<?php
					/* translators: %s: search query */
					echo esc_html( sprintf( __( 'Search: %s', 'tmcgulberg' ), get_search_query() ) );
					?>
				</h1>
				<p>
					<?php
					/* translators: %d: result count */
					echo esc_html( sprintf( _n( '%d result', '%d results', (int) $GLOBALS['wp_query']->found_posts, 'tmcgulberg' ), (int) $GLOBALS['wp_query']->found_posts ) );
					?>
				</p>
			</div>
		</div>
	</div>

	<div id="content" class="c-container" style="padding-top:25px;padding-bottom:40px;">

		<form class="c-search-form" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" style="margin-bottom:25px;">
			<div class="form-fields">
				<input type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search updates…', 'tmcgulberg' ); ?>">
				<button type="submit" class="submit-btn"><?php esc_html_e( 'Search', 'tmcgulberg' ); ?></button>
			</div>
		</form>

		<?php if ( have_posts() ) : ?>
			<div class="row tmc-card-grid">
				<?php
				while ( have_posts() ) :
					the_post();
					tmc_card();
				endwhile;
				?>
			</div>
			<?php tmc_pagination( $GLOBALS['wp_query'] ); ?>
		<?php else : ?>
			<div class="c-content-box" style="padding:30px;text-align:center;color:#848484;">
				<?php esc_html_e( 'Nothing matched your search. Try the Gulberg 360 search page.', 'tmcgulberg' ); ?>
				<br><br>
				<a class="c-button" href="<?php echo esc_url( home_url( '/gulberg360/' ) ); ?>"><?php esc_html_e( 'Open Gulberg 360', 'tmcgulberg' ); ?></a>
			</div>
		<?php endif; ?>

	</div>
	<?php
get_footer();
