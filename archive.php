<?php
/**
 * Generic archive fallback (date archives etc.).
 */

get_header();

$terms = tmc_terms();
?>
	<div id="page-header">
		<div class="c-container">
			<div class="page-title">
				<h1><?php the_archive_title(); ?></h1>
			</div>
		</div>
	</div>

	<div id="content" class="c-container" style="padding-top:25px;padding-bottom:40px;">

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
			<p><?php esc_html_e( 'No updates found.', 'tmcgulberg' ); ?></p>
		<?php endif; ?>

	</div>
	<?php
get_footer();
