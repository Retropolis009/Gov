<?php
/**
 * The homepage — mirrors the sections of tmcgulberg.com.
 * Media slots are intentionally blank.
 */

get_header();

$terms    = tmc_terms();
$departments = $terms['departments'];
$ucs         = $terms['ucs'];

$latest = new WP_Query(
	array(
		'post_type'      => 'post',
		'post_status'    => 'publish',
		'posts_per_page' => 6,
		'orderby'        => 'date',
		'order'          => 'DESC',
	)
);

$total_updates = (int) wp_count_posts( 'post' )->publish;

$stat_terms = array();
foreach ( $departments as $dept ) {
	$stat_terms[ $dept->slug ] = $dept;
}
$roads_count  = ! empty( $stat_terms['roads'] ) ? tmc_update_count( $stat_terms['roads']->term_id ) : 0;
$water_count  = ! empty( $stat_terms['water-and-sewerage'] ) ? tmc_update_count( $stat_terms['water-and-sewerage']->term_id ) : 0;
$parks_count  = ! empty( $stat_terms['parks'] ) ? tmc_update_count( $stat_terms['parks']->term_id ) : 0;
$schools_count = 0;
foreach ( array( 'schools', 'education' ) as $slug ) {
	if ( ! empty( $stat_terms[ $slug ] ) ) {
		$schools_count += tmc_update_count( $stat_terms[ $slug ]->term_id );
	}
}

$gallery_slugs = array( 'roads', 'water-and-sewerage', 'parks', 'schools', 'health', 'mechanical-and-electrical', 'climate-actions', 'special-initiatives' );
$gallery_tiles = array();
foreach ( $departments as $dept ) {
	if ( in_array( $dept->slug, $gallery_slugs, true ) ) {
		$gallery_tiles[] = $dept;
	}
}

$flagships = array(
	array( 'Taleem Card', 'تعلیم کارڈ', 'Rs10,000 digital education cards for thousands of students.', 'Taleem Card' ),
	array( 'Model Muhalla', 'ماڈل محلہ', "Karachi's first model neighbourhoods: lanes, lights, sewerage and parks.", 'Model Muhalla' ),
	array( 'Sponge Park', 'اسپنج پارک', "Pakistan's first sponge park, soaking up rain and ablution water.", 'Sponge Park' ),
	array( 'Samanabad Health Unit', 'سمن آباد ہیلتھ یونٹ', 'Specialist doctors, Rs50 consultation and low-cost tests.', 'Samanabad Primary Health' ),
	array( 'A.Q. Khan Tech Space', 'اے کیو خان ٹیک اسپیس', 'Modern computers and digital skills for government school children.', 'Tech Space' ),
	array( 'Model Schools', 'ماڈل اسکول', 'Restored government schools, led by Bahadur Yar Jang School.', 'Bahadur Yar Jang' ),
);

$officials = array(
	array( 'Town Chairman', 'Nusratullah', 'Town Municipal Corporation Gulberg', 'ٹاؤن میونسپل کارپوریشن گلبرگ' ),
	array( 'Vice Chairman', 'M. Ilyas', '', '' ),
	array( 'Municipal Commissioner', 'Humair Ahmed', '', '' ),
);
?>

<div id="content">

	<?php /* ============ HERO ============ */ ?>
	<div id="page-header">
		<div class="c-container">
			<div class="page-title">
				<p class="tmc-kicker">Federal B Area &middot; Karachi</p>
				<h1><?php esc_html_e( 'Roads, water, parks, schools and health for the 22 blocks of Federal B Area.', 'tmcgulberg' ); ?></h1>
				<p class="tmc-hero-sub"><?php esc_html_e( 'See what is being built in your UC and your block.', 'tmcgulberg' ); ?></p>
			</div>

			<form class="c-search-form tmc-hero-search" method="get" action="<?php echo esc_url( home_url( '/gulberg360/' ) ); ?>">
				<div class="form-fields">
					<input type="search" name="q" placeholder="<?php esc_attr_e( 'Search updates', 'tmcgulberg' ); ?>" aria-label="<?php esc_attr_e( 'Search updates', 'tmcgulberg' ); ?>">
					<button type="submit" class="submit-btn"><?php esc_html_e( 'Search', 'tmcgulberg' ); ?></button>
				</div>
			</form>

			<p class="tmc-chips">
				<?php foreach ( array( 'roads' => 'Roads', 'water-and-sewerage' => 'Water & Sewerage', 'parks' => 'Parks', 'schools' => 'Schools', 'health' => 'Health' ) as $slug => $label ) : ?>
					<a class="c-button m-outline m-small" href="<?php echo esc_url( home_url( '/category/' . $slug . '/' ) ); ?>"><?php echo esc_html( $label ); ?></a>
				<?php endforeach; ?>
			</p>

			<p class="tmc-hero-ctas">
				<a class="c-button" href="<?php echo esc_url( home_url( '/complaint/' ) ); ?>">
					<?php esc_html_e( 'Register a Complaint', 'tmcgulberg' ); ?>
					&nbsp;<span class="urdu" dir="rtl">شکایت درج کریں</span>
				</a>
				<a class="c-button m-outline" href="<?php echo esc_url( home_url( '/complaint-centre/' ) ); ?>#gc-track">
					<?php esc_html_e( 'Check complaint status', 'tmcgulberg' ); ?>
				</a>
			</p>
		</div>
	</div>

	<?php /* ============ GULBERG 360 BANNER ============ */ ?>
	<div class="c-container tmc-section">
		<div class="c-content-box tmc-banner">
			<div>
				<h2 class="tmc-banner-title">GULBERG <span style="color:#ec5237">360</span></h2>
				<p class="urdu" dir="rtl">آپ کی گلی سے اسکرین تک</p>
				<p><?php esc_html_e( 'A Digital Archive of Gulberg Town', 'tmcgulberg' ); ?></p>
			</div>
			<a class="c-button" href="<?php echo esc_url( home_url( '/gulberg360/' ) ); ?>"><?php esc_html_e( 'Explore Gulberg 360', 'tmcgulberg' ); ?></a>
		</div>
	</div>

	<?php /* ============ STATS ============ */ ?>
	<div class="c-container tmc-section">
		<div class="tmc-stats">
			<div class="c-counter">
				<span class="counter-data"><?php echo esc_html( number_format( $total_updates ) ); ?></span>
				<span class="counter-label">Updates published</span>
				<span class="urdu" dir="rtl">اپ ڈیٹس</span>
			</div>
			<div class="c-counter">
				<span class="counter-data"><?php echo esc_html( number_format( $roads_count ) ); ?></span>
				<span class="counter-label">Road works</span>
				<span class="urdu" dir="rtl">سڑکیں</span>
			</div>
			<div class="c-counter">
				<span class="counter-data"><?php echo esc_html( number_format( $water_count ) ); ?></span>
				<span class="counter-label">Water &amp; sewerage</span>
				<span class="urdu" dir="rtl">پانی و سیوریج</span>
			</div>
			<div class="c-counter">
				<span class="counter-data"><?php echo esc_html( number_format( $parks_count ) ); ?></span>
				<span class="counter-label">Park projects</span>
				<span class="urdu" dir="rtl">پارکس</span>
			</div>
			<div class="c-counter">
				<span class="counter-data"><?php echo esc_html( number_format( $schools_count ) ); ?></span>
				<span class="counter-label">Schools &amp; education</span>
				<span class="urdu" dir="rtl">تعلیم</span>
			</div>
		</div>
	</div>

	<?php /* ============ OFFICIALS ============ */ ?>
	<div class="c-container tmc-section">
		<div class="c-directory">
			<div class="directory-inner tmc-officials">
				<?php foreach ( $officials as $o ) : ?>
					<div class="imp-person">
						<?php tmc_blank( 'imp-photo' ); ?>
						<div class="directory-title">
							<p class="imp-role"><?php echo esc_html( $o[0] ); ?></p>
							<h4><?php echo esc_html( $o[1] ); ?></h4>
							<?php if ( $o[2] ) : ?>
								<p class="imp-org"><?php echo esc_html( $o[2] ); ?></p>
								<?php tmc_urdu( $o[3], 'p', 'imp-org' ); ?>
							<?php endif; ?>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</div>

	<?php /* ============ LATEST UPDATES ============ */ ?>
	<div class="c-container tmc-section">
		<div class="c-post-list m-has-icon">
			<div class="c-content-box">
				<div class="post-list-inner">
					<h2 class="post-list-title">
						<i class="ico tp tp-reading" aria-hidden="true"></i>
						<?php esc_html_e( 'Latest Updates', 'tmcgulberg' ); ?>
						<span class="urdu" dir="rtl">تازہ ترین</span>
					</h2>
					<div class="post-list-content">
						<div class="row tmc-card-grid">
							<?php
							if ( $latest->have_posts() ) {
								while ( $latest->have_posts() ) {
									$latest->the_post();
									tmc_card();
								}
								wp_reset_postdata();
							}
							?>
						</div>
						<p class="more-btn-holder">
							<a href="<?php echo esc_url( home_url( '/gulberg360/' ) ); ?>"><?php esc_html_e( 'All updates', 'tmcgulberg' ); ?></a>
						</p>
					</div>
				</div>
			</div>
		</div>
	</div>

	<?php /* ============ FLAGSHIP PROJECTS ============ */ ?>
	<div class="tmc-section tmc-band">
		<div class="c-container">
			<h2 class="post-list-title tmc-band-title">
				<i class="ico tp tp-rocket" aria-hidden="true"></i>
				<?php esc_html_e( 'Flagship Projects', 'tmcgulberg' ); ?>
				<span class="urdu" dir="rtl">نمایاں منصوبے</span>
			</h2>
			<div class="tmc-flagships">
				<?php foreach ( $flagships as $f ) : ?>
					<a class="c-feature tmc-flagship" href="<?php echo esc_url( home_url( '/gulberg360/?q=' . rawurlencode( $f[3] ) . '#g3-results' ) ); ?>">
						<div class="feature-inner">
							<div class="feature-content">
								<h3 class="feature-title">
									<?php echo esc_html( $f[0] ); ?>
									<span class="urdu" dir="rtl"><?php echo esc_html( $f[1] ); ?></span>
								</h3>
								<p><?php echo esc_html( $f[2] ); ?></p>
								<span class="tmc-more"><?php esc_html_e( 'See updates', 'tmcgulberg' ); ?> &rarr;</span>
							</div>
						</div>
					</a>
				<?php endforeach; ?>
			</div>
		</div>
	</div>

	<?php /* ============ DEPARTMENTS ============ */ ?>
	<div class="c-container tmc-section">
		<h2 class="post-list-title">
			<i class="ico tp tp-briefcase" aria-hidden="true"></i>
			<?php esc_html_e( 'Our Work by Department', 'tmcgulberg' ); ?>
			<span class="urdu" dir="rtl">شعبہ جات</span>
		</h2>
		<div class="tmc-tiles">
			<?php foreach ( $departments as $dept ) : ?>
				<a class="tmc-tile" href="<?php echo esc_url( get_category_link( $dept ) ); ?>">
					<span class="tmc-tile-name"><?php echo esc_html( $dept->name ); ?></span>
					<?php if ( $dept->description ) : ?>
						<span class="urdu" dir="rtl"><?php echo esc_html( $dept->description ); ?></span>
					<?php endif; ?>
					<span class="tmc-tile-count"><?php echo esc_html( sprintf( '%d updates', tmc_update_count( $dept->term_id ) ) ); ?></span>
				</a>
			<?php endforeach; ?>
		</div>
	</div>

	<?php /* ============ UNION COMMITTEES ============ */ ?>
	<div class="c-container tmc-section">
		<h2 class="post-list-title">
			<i class="ico tp tp-contacts" aria-hidden="true"></i>
			<?php esc_html_e( 'Union Committees', 'tmcgulberg' ); ?>
			<span class="urdu" dir="rtl">یونین کمیٹیاں</span>
		</h2>
		<div class="tmc-tiles tmc-uc-grid">
			<?php foreach ( $ucs as $uc ) : ?>
				<a class="tmc-tile" href="<?php echo esc_url( get_category_link( $uc ) ); ?>">
					<span class="tmc-tile-kicker">UC <?php echo (int) $uc->uc_no; ?> &middot; <?php echo esc_html( sprintf( '%d updates', tmc_update_count( $uc->term_id ) ) ); ?></span>
					<span class="tmc-tile-name"><strong><?php echo esc_html( $uc->name ); ?></strong></span>
					<?php if ( $uc->description ) : ?>
						<span class="urdu" dir="rtl"><?php echo esc_html( $uc->description ); ?></span>
					<?php endif; ?>
					<dl class="tmc-uc-people">
						<dt>Chairman</dt><dd><?php echo esc_html( $uc->chairman ? $uc->chairman : '—' ); ?></dd>
						<dt>Vice Chairman</dt><dd><?php echo esc_html( $uc->vice_chairman ? $uc->vice_chairman : '—' ); ?></dd>
					</dl>
				</a>
			<?php endforeach; ?>
		</div>
	</div>

	<?php /* ============ VIDEOS (blank) ============ */ ?>
	<div class="c-container tmc-section">
		<h2 class="post-list-title">
			<i class="ico tp tp-clapboard-play" aria-hidden="true"></i>
			<?php esc_html_e( 'Videos', 'tmcgulberg' ); ?>
			<span class="urdu" dir="rtl">ویڈیوز</span>
		</h2>
		<div class="row">
			<?php for ( $v = 1; $v <= 2; $v++ ) : ?>
				<div class="col-sm-6">
					<div class="c-content-box" style="padding:0;overflow:hidden;">
						<?php tmc_blank( 'tmc-video-blank' ); ?>
						<div style="padding:12px 15px;">
							<strong><?php echo esc_html( sprintf( 'Video %d', $v ) ); ?></strong>
							<span style="float:right;color:#ec5237;font-size:12px;font-weight:bold;">YouTube</span>
						</div>
					</div>
				</div>
			<?php endfor; ?>
		</div>
	</div>

	<?php /* ============ GALLERY ============ */ ?>
	<div class="c-container tmc-section" style="padding-bottom:40px;">
		<h2 class="post-list-title">
			<i class="ico tp tp-picture" aria-hidden="true"></i>
			<?php esc_html_e( 'Gallery', 'tmcgulberg' ); ?>
			<span class="urdu" dir="rtl">گیلری</span>
			<a href="<?php echo esc_url( home_url( '/gallery/' ) ); ?>" style="float:right;font-size:14px;"><?php esc_html_e( 'Open gallery', 'tmcgulberg' ); ?> &rarr;</a>
		</h2>
		<div class="c-gallery">
			<ul class="gallery-images m-4-columns">
				<?php foreach ( $gallery_tiles as $tile ) : ?>
					<li>
						<a href="<?php echo esc_url( get_category_link( $tile ) ); ?>">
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
				<li>
					<a href="<?php echo esc_url( home_url( '/gallery/' ) ); ?>">
						<?php tmc_blank( 'tmc-gallery-blank' ); ?>
						<span class="tmc-gallery-caption">
							<strong>See all photos</strong>
							<span class="urdu" dir="rtl">تمام تصاویر دیکھیں</span>
						</span>
					</a>
				</li>
			</ul>
		</div>
	</div>

</div>

<?php
get_footer();
