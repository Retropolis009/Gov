<?php
/**
 * Template Name: Gallery
 *
 * /gallery/ — filterable tile grid; every tile opens an inline lightbox
 * whose media slot is intentionally blank.
 */

get_header();

$terms = tmc_terms();
$ucs   = $terms['ucs'];
$depts = $terms['departments'];

$slugs = array( 'roads', 'water-and-sewerage', 'parks', 'schools', 'health', 'mechanical-and-electrical', 'climate-actions', 'special-initiatives', 'education', 'street-lights' );
$tiles = array();
foreach ( $depts as $dept ) {
	if ( in_array( $dept->slug, $slugs, true ) ) {
		$tiles[] = $dept;
	}
}
?>
	<div id="page-header">
		<div class="c-container">
			<div class="page-title">
				<h1><?php esc_html_e( 'Gallery', 'tmcgulberg' ); ?></h1>
				<p class="urdu" dir="rtl">گیلری</p>
			</div>
		</div>
	</div>

	<div id="content" class="c-container" style="padding-top:25px;padding-bottom:40px;">

		<form class="c-content-box tmc-filter-row" id="gal-filters" onsubmit="return false;">
			<label>
				<?php esc_html_e( 'UC', 'tmcgulberg' ); ?>
				<select id="gal-uc">
					<option value=""><?php esc_html_e( 'All UCs', 'tmcgulberg' ); ?></option>
					<?php foreach ( $ucs as $uc ) : ?>
						<option value="<?php echo esc_attr( $uc->slug ); ?>">UC <?php echo (int) $uc->uc_no; ?> <?php echo esc_html( $uc->name ); ?></option>
					<?php endforeach; ?>
				</select>
			</label>
			<label>
				<?php esc_html_e( 'Block', 'tmcgulberg' ); ?>
				<select id="gal-block">
					<option value=""><?php esc_html_e( 'All blocks', 'tmcgulberg' ); ?></option>
					<?php for ( $i = 1; $i <= 22; $i++ ) : ?>
						<option value="<?php echo esc_attr( $i ); ?>">Block <?php echo (int) $i; ?></option>
					<?php endfor; ?>
				</select>
			</label>
			<label>
				<?php esc_html_e( 'Department', 'tmcgulberg' ); ?>
				<select id="gal-dept">
					<option value=""><?php esc_html_e( 'All departments', 'tmcgulberg' ); ?></option>
					<?php foreach ( $depts as $dept ) : ?>
						<option value="<?php echo esc_attr( $dept->slug ); ?>"><?php echo esc_html( $dept->name ); ?></option>
					<?php endforeach; ?>
				</select>
			</label>
			<label>
				<?php esc_html_e( 'Year', 'tmcgulberg' ); ?>
				<select id="gal-year">
					<option value=""><?php esc_html_e( 'All years', 'tmcgulberg' ); ?></option>
					<?php for ( $y = (int) current_time( 'Y' ); $y >= 2023; $y-- ) : ?>
						<option value="<?php echo esc_attr( $y ); ?>"><?php echo esc_html( $y ); ?></option>
					<?php endfor; ?>
				</select>
			</label>
			<label>
				<?php esc_html_e( 'Month', 'tmcgulberg' ); ?>
				<select id="gal-month">
					<option value=""><?php esc_html_e( 'All months', 'tmcgulberg' ); ?></option>
					<?php for ( $m = 1; $m <= 12; $m++ ) : ?>
						<option value="<?php echo esc_attr( $m ); ?>"><?php echo esc_html( sprintf( '%02d', $m ) ); ?></option>
					<?php endfor; ?>
				</select>
			</label>
		</form>

		<div class="c-gallery">
			<ul class="gallery-images m-4-columns" id="gal-grid">
				<?php foreach ( $tiles as $i => $tile ) : ?>
					<li class="gal-item" data-dept="<?php echo esc_attr( $tile->slug ); ?>">
						<a class="image-popup-vertical-fit tmc-lightbox" href="#gal-tile-<?php echo (int) $i; ?>">
							<?php tmc_blank( 'tmc-gallery-blank' ); ?>
							<span class="tmc-gallery-caption">
								<strong><?php echo esc_html( $tile->name ); ?></strong>
								<?php if ( $tile->description ) : ?>
									<span class="urdu" dir="rtl"><?php echo esc_html( $tile->description ); ?></span>
								<?php endif; ?>
							</span>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>

		<?php foreach ( $tiles as $i => $tile ) : ?>
			<div id="gal-tile-<?php echo (int) $i; ?>" class="mfp-hide c-content-box tmc-lightbox-panel">
				<h3><?php echo esc_html( $tile->name ); ?></h3>
				<?php if ( $tile->description ) : ?>
					<p class="urdu" dir="rtl"><?php echo esc_html( $tile->description ); ?></p>
				<?php endif; ?>
				<?php tmc_blank( 'tmc-lightbox-blank' ); ?>
				<p style="color:#848484;margin-top:10px;">
					<?php esc_html_e( 'Photos will appear here.', 'tmcgulberg' ); ?>
					<span class="urdu" dir="rtl">تصاویر یہاں ظاہر ہوں گی</span>
				</p>
				<a class="c-button m-small" href="<?php echo esc_url( get_category_link( $tile ) ); ?>">
					<?php esc_html_e( 'See related updates', 'tmcgulberg' ); ?>
				</a>
			</div>
		<?php endforeach; ?>

	</div>

	<script>
	jQuery(function($){
		// Inline lightbox — no external media URLs, media slot stays blank.
		$('.tmc-lightbox').magnificPopup({
			type: 'inline',
			midClick: true,
			mainClass: 'mfp-fade'
		});

		// Client-side filters.
		$('#gal-filters select').on('change', function(){
			var dept = $('#gal-dept').val();
			$('.gal-item').each(function(){
				var show = !dept || $(this).data('dept') === dept;
				$(this).toggle(!!show);
			});
		});
	});
	</script>

	<?php get_footer(); ?>
