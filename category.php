<?php
/**
 * Department / UC archive — /category/roads/, /category/uc-1-shafiq-colony/ …
 */

get_header();

$term = get_queried_object();

$term->chairman      = get_term_meta( $term->term_id, 'chairman', true );
$term->vice_chairman = get_term_meta( $term->term_id, 'vice_chairman', true );
$term->uc_no         = preg_match( '/^uc-(\d+)-/', $term->slug, $m ) ? (int) $m[1] : 0;

$terms    = tmc_terms();
$ucs      = $terms['ucs'];
$is_uc    = (bool) preg_match( '/^uc-\d+-/', $term->slug );

$filters = array(
	'department' => $is_uc ? '' : $term->slug,
	'uc'         => $is_uc ? $term->term_id : 0,
	'block'      => isset( $_GET['block'] ) ? (int) $_GET['block'] : 0,
);

$query = tmc_updates_query( $filters, 12 );
?>
	<div id="page-header">
		<div class="c-container">
			<div class="page-title">
				<h1>
					<?php echo esc_html( $term->name ); ?>
					<?php if ( $term->description ) : ?>
						<em class="urdu" dir="rtl"><?php echo esc_html( $term->description ); ?></em>
					<?php endif; ?>
				</h1>
				<p>
					<?php
					/* translators: %d: number of updates */
					echo esc_html( sprintf( _n( '%d update', '%d updates', (int) $term->count, 'tmcgulberg' ), (int) $term->count ) );
					?>
				</p>
			</div>
		</div>
	</div>

	<div id="content" class="c-container" style="padding-top:25px;padding-bottom:40px;">

		<?php if ( $is_uc && ( $term->chairman || $term->vice_chairman ) ) : ?>
			<div class="c-content-box" style="padding:15px 20px;margin-bottom:20px;">
				<strong>UC <?php echo (int) ( isset( $term->uc_no ) ? $term->uc_no : preg_replace( '/^uc-(\d+).*$/', '$1', $term->slug ) ); ?>:</strong>
				&nbsp;Chairman <strong><?php echo esc_html( $term->chairman ? $term->chairman : '—' ); ?></strong>
				&nbsp;&middot;&nbsp; Vice Chairman <strong><?php echo esc_html( $term->vice_chairman ? $term->vice_chairman : '—' ); ?></strong>
			</div>
		<?php endif; ?>

		<form class="c-content-box tmc-filter-row" method="get" action="<?php echo esc_url( get_category_link( $term ) ); ?>">
			<label>
				<?php esc_html_e( 'Block', 'tmcgulberg' ); ?>
				<select name="block">
					<option value=""><?php esc_html_e( 'All blocks', 'tmcgulberg' ); ?></option>
					<?php for ( $i = 1; $i <= 22; $i++ ) : ?>
						<option value="<?php echo esc_attr( $i ); ?>" <?php selected( $filters['block'], $i ); ?>>Block <?php echo (int) $i; ?></option>
					<?php endfor; ?>
				</select>
			</label>
			<?php if ( ! $is_uc ) : ?>
				<label>
					<?php esc_html_e( 'UC', 'tmcgulberg' ); ?>
					<select name="uc">
						<option value=""><?php esc_html_e( 'All UCs', 'tmcgulberg' ); ?></option>
						<?php foreach ( $ucs as $uc ) : ?>
							<option value="<?php echo esc_attr( $uc->term_id ); ?>"><?php echo esc_html( 'UC ' . $uc->uc_no . ' ' . $uc->name ); ?></option>
						<?php endforeach; ?>
					</select>
				</label>
			<?php endif; ?>
			<button type="submit" class="c-button m-small"><?php esc_html_e( 'Filter', 'tmcgulberg' ); ?></button>
			<a class="c-button m-outline m-small" href="<?php echo esc_url( get_category_link( $term ) ); ?>"><?php esc_html_e( 'Reset', 'tmcgulberg' ); ?></a>
		</form>

		<?php if ( $query && $query->have_posts() ) : ?>
			<div class="row tmc-card-grid">
				<?php
				while ( $query->have_posts() ) {
					$query->the_post();
					tmc_card();
				}
				wp_reset_postdata();
				?>
			</div>
			<?php tmc_pagination( $query ); ?>
		<?php else : ?>
			<div class="c-content-box" style="padding:30px;text-align:center;color:#848484;">
				<?php esc_html_e( 'No updates in this department yet.', 'tmcgulberg' ); ?>
			</div>
		<?php endif; ?>

	</div>
	<?php
get_footer();
