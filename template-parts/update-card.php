<?php
/**
 * One update card. Usage: tmc_card( $post_id ) or get_template_part with $args.
 *
 * @var array $args { post_id: int }
 */

$post_id = isset( $args['post_id'] ) ? (int) $args['post_id'] : get_the_ID();
$title_ur   = tmc_meta( '_tmc_title_ur', $post_id );
$excerpt_ur = tmc_meta( '_tmc_excerpt_ur', $post_id );
$excerpt_en = get_post_field( 'post_excerpt', $post_id );
$block      = (int) tmc_meta( '_tmc_block', $post_id );
$terms      = get_the_category( $post_id );
$dept       = '';
foreach ( $terms as $t ) {
	if ( ! preg_match( '/^uc-\d+-/', $t->slug ) ) {
		$dept = $t;
		break;
	}
}
?>
<div class="col-xs-12 col-sm-6 col-md-4">
	<article class="post tmc-card">
		<a class="tmc-card-media" href="<?php echo esc_url( get_permalink( $post_id ) ); ?>" aria-hidden="true" tabindex="-1">
			<?php tmc_blank( 'tmc-card-blank' ); ?>
		</a>
		<div class="tmc-card-body">
			<div class="tmc-card-meta">
				<?php if ( $dept ) : ?>
					<span class="tmc-pill"><?php echo esc_html( $dept->name ); ?></span>
				<?php endif; ?>
				<span class="post-date"><?php echo esc_html( tmc_date( $post_id ) ); ?></span>
				<?php if ( $block ) : ?>
					<span class="tmc-block-tag">Block <?php echo (int) $block; ?></span>
				<?php endif; ?>
			</div>
			<h3 class="post-title">
				<a href="<?php echo esc_url( get_permalink( $post_id ) ); ?>">
					<?php if ( $title_ur ) : ?>
						<span class="urdu tmc-card-title-ur" dir="rtl"><?php echo esc_html( $title_ur ); ?></span>
					<?php endif; ?>
					<span class="tmc-card-title-en"><?php echo esc_html( get_the_title( $post_id ) ); ?></span>
				</a>
			</h3>
			<?php if ( $excerpt_en ) : ?>
				<p class="tmc-card-excerpt"><?php echo esc_html( $excerpt_en ); ?></p>
			<?php endif; ?>
		</div>
	</article>
</div>
