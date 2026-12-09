<?php
/**
 * Single update — Urdu body first, English below, blank photo grid.
 */

get_header();

while ( have_posts() ) :
	the_post();

	$title_ur = tmc_meta( '_tmc_title_ur' );
	$body_ur  = tmc_meta( '_tmc_body_ur' );
	$block    = (int) tmc_meta( '_tmc_block' );
	$photos   = (int) tmc_meta( '_tmc_photo_count' );
	$terms    = get_the_category();
	$dept     = null;
	$uc_terms = array();
	foreach ( $terms as $t ) {
		if ( preg_match( '/^uc-\d+-/', $t->slug ) ) {
			$uc_terms[] = $t;
		} elseif ( ! $dept ) {
			$dept = $t;
		}
	}
	?>
	<div id="content" class="c-container post-page" style="padding-top:30px;padding-bottom:40px;">

		<div class="row">
			<div class="col-md-8 col-md-offset-2">

				<div class="c-content-box" style="padding:25px;">

					<div class="tmc-card-meta" style="margin-bottom:15px;">
						<?php if ( $dept ) : ?>
							<a class="tmc-pill" href="<?php echo esc_url( get_category_link( $dept ) ); ?>"><?php echo esc_html( $dept->name ); ?></a>
						<?php endif; ?>
						<span class="post-date"><?php echo esc_html( tmc_date() ); ?></span>
						<?php if ( $block ) : ?>
							<span class="tmc-block-tag">Block <?php echo (int) $block; ?></span>
						<?php endif; ?>
						<?php foreach ( $uc_terms as $ut ) : ?>
							<span class="tmc-block-tag">UC <?php echo esc_html( $ut->name ); ?></span>
						<?php endforeach; ?>
					</div>

					<?php tmc_blank( 'tmc-single-blank' ); ?>

					<?php if ( $body_ur ) : ?>
						<div class="urdu tmc-single-body-ur" dir="rtl">
							<?php
							foreach ( preg_split( '/\n\s*\n/', $body_ur ) as $paragraph ) {
								if ( trim( $paragraph ) !== '' ) {
									echo '<p>' . esc_html( $paragraph ) . '</p>';
								}
							}
							?>
						</div>
						<hr class="c-separator">
					<?php endif; ?>

					<h1 class="post-title" style="font-size:1.8em;"><?php the_title(); ?></h1>

					<div class="entry-content">
						<?php the_content(); ?>
					</div>

					<?php if ( $photos > 0 ) : ?>
						<hr class="c-separator">
						<h2 class="post-list-title">
							<i class="ico tp tp-picture" aria-hidden="true"></i>
							<?php esc_html_e( 'Photos', 'tmcgulberg' ); ?>
							<span style="color:#ec5237"><?php echo (int) $photos; ?></span>
							<span class="urdu" dir="rtl">تصاویر</span>
						</h2>
						<div class="row">
							<?php for ( $i = 0; $i < min( $photos, 10 ); $i++ ) : ?>
								<div class="col-xs-6 col-sm-4 col-md-3">
									<?php tmc_blank( 'tmc-photo-blank' ); ?>
								</div>
							<?php endfor; ?>
						</div>
					<?php endif; ?>

				</div>

				<?php
				$related = new WP_Query(
					array(
						'post_type'      => 'post',
						'post_status'    => 'publish',
						'cat'            => $dept ? $dept->term_id : 0,
						'post__not_in'   => array( get_the_ID() ),
						'posts_per_page' => 4,
					)
				);
				if ( $dept && $related->have_posts() ) :
					?>
					<div class="c-post-list" style="margin-top:25px;">
						<div class="c-content-box">
							<div class="post-list-inner">
								<h2 class="post-list-title">
									<i class="ico tp tp-reading" aria-hidden="true"></i>
									<?php echo esc_html( sprintf( 'More from %s', $dept->name ) ); ?>
								</h2>
								<div class="post-list-content">
									<div class="row tmc-card-grid">
										<?php
										while ( $related->have_posts() ) {
											$related->the_post();
											tmc_card();
										}
										wp_reset_postdata();
										?>
									</div>
								</div>
							</div>
						</div>
					</div>
					<?php
				endif;
				?>

			</div>
		</div>

	</div>
	<?php
endwhile;

get_footer();
