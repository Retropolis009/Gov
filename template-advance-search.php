<?php
/**
 * Template Name: Advance Search
 *
 * /advance-search/ — keyword, UC, block, department and date-range search.
 */

get_header();

$terms = tmc_terms();
$ucs   = $terms['ucs'];
$depts = $terms['departments'];

$filters = array(
	'q'          => isset( $_GET['q'] ) ? sanitize_text_field( wp_unslash( $_GET['q'] ) ) : '',
	'uc'         => isset( $_GET['uc'] ) ? (int) $_GET['uc'] : 0,
	'block'      => isset( $_GET['block'] ) ? (int) $_GET['block'] : 0,
	'department' => isset( $_GET['department'] ) ? sanitize_title( wp_unslash( $_GET['department'] ) ) : '',
	'from'       => isset( $_GET['from'] ) ? sanitize_text_field( wp_unslash( $_GET['from'] ) ) : '',
	'to'         => isset( $_GET['to'] ) ? sanitize_text_field( wp_unslash( $_GET['to'] ) ) : '',
);

$query    = tmc_updates_query( $filters, 12 );
$no_match = ( null === $query );
?>
	<div id="page-header">
		<div class="c-container">
			<div class="page-title">
				<h1><?php esc_html_e( 'Advanced Search', 'tmcgulberg' ); ?></h1>
				<p class="urdu" dir="rtl">اعلیٰ تلاش</p>
			</div>
		</div>
	</div>

	<div id="content" class="c-container" style="padding-top:25px;padding-bottom:40px;">

		<form id="adv-filters" class="c-content-box tmc-filter-row tmc-filter-grid" method="get" action="<?php echo esc_url( home_url( '/advance-search/' ) ); ?>">
			<label class="tmc-filter-search">
				<?php esc_html_e( 'Keyword', 'tmcgulberg' ); ?>
				<input type="search" name="q" value="<?php echo esc_attr( $filters['q'] ); ?>" placeholder="<?php esc_attr_e( 'Search updates…', 'tmcgulberg' ); ?>">
			</label>
			<label>
				<?php esc_html_e( 'UC', 'tmcgulberg' ); ?>
				<select name="uc">
					<option value=""><?php esc_html_e( 'All UCs', 'tmcgulberg' ); ?></option>
					<?php foreach ( $ucs as $uc ) : ?>
						<option value="<?php echo esc_attr( $uc->term_id ); ?>" <?php selected( $filters['uc'], $uc->term_id ); ?>>
							<?php echo esc_html( 'UC ' . $uc->uc_no . ' ' . $uc->name ); ?>
						</option>
					<?php endforeach; ?>
				</select>
			</label>
			<label>
				<?php esc_html_e( 'Block', 'tmcgulberg' ); ?>
				<select name="block">
					<option value=""><?php esc_html_e( 'All blocks', 'tmcgulberg' ); ?></option>
					<?php for ( $i = 1; $i <= 22; $i++ ) : ?>
						<option value="<?php echo esc_attr( $i ); ?>" <?php selected( $filters['block'], $i ); ?>>Block <?php echo (int) $i; ?></option>
					<?php endfor; ?>
				</select>
			</label>
			<label>
				<?php esc_html_e( 'Department', 'tmcgulberg' ); ?>
				<select name="department">
					<option value=""><?php esc_html_e( 'All departments', 'tmcgulberg' ); ?></option>
					<?php foreach ( $depts as $dept ) : ?>
						<option value="<?php echo esc_attr( $dept->slug ); ?>" <?php selected( $filters['department'], $dept->slug ); ?>><?php echo esc_html( $dept->name ); ?></option>
					<?php endforeach; ?>
				</select>
			</label>
			<label>
				<?php esc_html_e( 'From', 'tmcgulberg' ); ?>
				<input type="date" name="from" value="<?php echo esc_attr( $filters['from'] ); ?>">
			</label>
			<label>
				<?php esc_html_e( 'To', 'tmcgulberg' ); ?>
				<input type="date" name="to" value="<?php echo esc_attr( $filters['to'] ); ?>">
			</label>
			<div class="tmc-filter-actions">
				<button type="submit" class="c-button"><?php esc_html_e( 'Search', 'tmcgulberg' ); ?></button>
				<a class="c-button m-outline" href="<?php echo esc_url( home_url( '/advance-search/' ) ); ?>"><?php esc_html_e( 'Reset', 'tmcgulberg' ); ?></a>
			</div>
		</form>

		<h2 class="post-list-title" id="g3-results">
			<i class="ico tp tp-magnifier" aria-hidden="true"></i>
			<?php esc_html_e( 'Results', 'tmcgulberg' ); ?>
		</h2>

		<div id="g3-results-grid">
			<?php if ( $no_match ) : ?>
				<div class="c-content-box" style="padding:30px;text-align:center;color:#848484;">
					<?php esc_html_e( 'No work matched your search.', 'tmcgulberg' ); ?>
				</div>
			<?php elseif ( $query->have_posts() ) : ?>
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
					<?php esc_html_e( 'Choose your filters and press Search.', 'tmcgulberg' ); ?>
				</div>
			<?php endif; ?>
		</div>

	</div>

	<?php get_footer(); ?>
