<?php
/**
 * Fallback template — the updates loop.
 */

get_header();
?>

<div id="content" class="c-container" style="padding-top:30px;padding-bottom:30px;">

	<div class="c-post-list m-has-icon">
		<div class="c-content-box">
			<div class="post-list-inner">
				<h2 class="post-list-title">
					<i class="ico tp tp-reading" aria-hidden="true"></i>
					<?php esc_html_e( 'Latest Updates', 'tmcgulberg' ); ?>
				</h2>
				<div class="post-list-content">

					<?php if ( have_posts() ) : ?>
						<?php
						while ( have_posts() ) :
							the_post();
							tmc_card();
							endwhile;
						?>
						<?php tmc_pagination( $GLOBALS['wp_query'] ); ?>
					<?php else : ?>
						<p><?php esc_html_e( 'No updates found.', 'tmcgulberg' ); ?></p>
					<?php endif; ?>

				</div>
			</div>
		</div>
	</div>

</div>

<?php
get_footer();
