<?php
/**
 * Template Name: Gulberg 360
 *
 * /gulberg360/ — the digital archive: keyword search + filters, live results.
 */

get_header();

$terms    = tmc_terms();
$ucs      = $terms['ucs'];
$depts    = $terms['departments'];

$filters = array(
	'q'          => isset( $_GET['q'] ) ? sanitize_text_field( wp_unslash( $_GET['q'] ) ) : '',
	'uc'         => isset( $_GET['uc'] ) ? (int) $_GET['uc'] : 0,
	'block'      => isset( $_GET['block'] ) ? (int) $_GET['block'] : 0,
	'department' => isset( $_GET['department'] ) ? sanitize_title( wp_unslash( $_GET['department'] ) ) : '',
	'year'       => isset( $_GET['year'] ) ? (int) $_GET['year'] : 0,
	'month'      => isset( $_GET['month'] ) ? (int) $_GET['month'] : 0,
);

$query    = tmc_updates_query( $filters, 12 );
$no_match = ( null === $query );

$current_year = (int) current_time( 'Y' );
?>
	<div id="page-header">
		<div class="c-container">
			<div class="page-title">
				<p class="tmc-kicker">TMC Gulberg, Karachi</p>
				<h1>GULBERG <span style="color:#f0a58f">360</span></h1>
				<p class="tmc-hero-sub urdu" dir="rtl">آپ کی گلی سے اسکرین تک</p>
				<p class="tmc-hero-sub"><?php esc_html_e( 'A Digital Archive of Gulberg Town — search every update', 'tmcgulberg' ); ?></p>
			</div>
		</div>
	</div>

	<div id="content" class="c-container" style="padding-top:25px;padding-bottom:40px;">

		<form id="g3-filters" class="c-content-box tmc-filter-row tmc-filter-grid" method="get" action="<?php echo esc_url( home_url( '/gulberg360/' ) ); ?>">
			<label class="tmc-filter-search">
				<?php esc_html_e( 'Search', 'tmcgulberg' ); ?>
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
				<?php esc_html_e( 'Year', 'tmcgulberg' ); ?>
				<select name="year">
					<option value=""><?php esc_html_e( 'All years', 'tmcgulberg' ); ?></option>
					<?php for ( $y = $current_year; $y >= 2023; $y-- ) : ?>
						<option value="<?php echo esc_attr( $y ); ?>" <?php selected( $filters['year'], $y ); ?>><?php echo esc_html( $y ); ?></option>
					<?php endfor; ?>
				</select>
			</label>
			<label>
				<?php esc_html_e( 'Month', 'tmcgulberg' ); ?>
				<select name="month">
					<option value=""><?php esc_html_e( 'All months', 'tmcgulberg' ); ?></option>
					<?php for ( $m = 1; $m <= 12; $m++ ) : ?>
						<option value="<?php echo esc_attr( $m ); ?>" <?php selected( $filters['month'], $m ); ?>><?php echo esc_html( sprintf( '%02d', $m ) ); ?></option>
					<?php endfor; ?>
				</select>
			</label>
			<div class="tmc-filter-actions">
				<button type="submit" class="c-button"><?php esc_html_e( 'Search', 'tmcgulberg' ); ?></button>
				<a class="c-button m-outline" href="<?php echo esc_url( home_url( '/gulberg360/' ) ); ?>"><?php esc_html_e( 'Reset', 'tmcgulberg' ); ?></a>
			</div>
		</form>

		<h2 class="post-list-title" id="g3-results">
			<i class="ico tp tp-reading" aria-hidden="true"></i>
			<?php esc_html_e( 'Latest work', 'tmcgulberg' ); ?>
			<span class="urdu" dir="rtl">تازہ ترین</span>
			<?php if ( $query ) : ?>
				<span style="float:right;font-size:14px;font-weight:normal;color:#848484;">
					<?php
					/* translators: %d: number of results */
					echo esc_html( sprintf( _n( '%d update', '%d updates', (int) $query->found_posts, 'tmcgulberg' ), (int) $query->found_posts ) );
					?>
				</span>
			<?php endif; ?>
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
			<?php endif; ?>
		</div>

	</div>

	<?php get_footer(); ?>
