<?php
/**
 * Template Name: Block Map
 *
 * /federal-b-area-block-map/ — 22-block overview with a blank map canvas.
 */

get_header();

$terms = tmc_terms();
$ucs   = $terms['ucs'];
?>
	<div id="page-header">
		<div class="c-container">
			<div class="page-title">
				<p class="tmc-kicker">TMC Gulberg, Karachi</p>
				<h1><?php esc_html_e( 'Block-wise Map — Federal B Area', 'tmcgulberg' ); ?></h1>
				<p class="urdu" dir="rtl">فیڈرل بی ایریا کا بلاک وائز نقشہ</p>
			</div>
		</div>
	</div>

	<div id="content" class="c-container" style="padding-top:25px;padding-bottom:40px;">

		<div id="map" style="height:420px;background:#e6e6e6;margin-bottom:25px;display:flex;align-items:center;justify-content:center;color:#848484;">
			<div style="text-align:center;">
				<i class="tp tp-map-marker" style="font-size:48px;color:#c4c4c4;" aria-hidden="true"></i>
				<p><?php esc_html_e( 'Map — 22 blocks of Federal B Area', 'tmcgulberg' ); ?></p>
				<p class="urdu" dir="rtl">نقشہ</p>
			</div>
		</div>

		<p style="text-align:center;">
			<a class="c-button" href="https://goo.gl/maps/MXfHLRbPWCzoS4CD6" target="_blank" rel="noopener">
				<?php esc_html_e( 'Open Google Map', 'tmcgulberg' ); ?>
			</a>
		</p>

		<h2 class="post-list-title">
			<i class="ico tp tp-building" aria-hidden="true"></i>
			<?php esc_html_e( 'Blocks', 'tmcgulberg' ); ?>
			<span class="urdu" dir="rtl">بلاکس</span>
		</h2>
		<div class="tmc-block-list">
			<?php for ( $i = 1; $i <= 22; $i++ ) : ?>
				<a class="c-button m-outline m-small" href="<?php echo esc_url( home_url( '/gulberg360/?block=' . $i . '#g3-results' ) ); ?>">
					Block <?php echo (int) $i; ?>
				</a>
			<?php endfor; ?>
		</div>

		<h2 class="post-list-title" style="margin-top:30px;">
			<i class="ico tp tp-contacts" aria-hidden="true"></i>
			<?php esc_html_e( 'Union Committees', 'tmcgulberg' ); ?>
			<span class="urdu" dir="rtl">یونین کمیٹیاں</span>
		</h2>
		<div class="c-content-box" style="padding:20px;">
			<?php foreach ( $ucs as $uc ) : ?>
				<p style="margin:0 0 10px;">
					<strong>UC <?php echo (int) $uc->uc_no; ?> — <?php echo esc_html( $uc->name ); ?></strong>
					<?php if ( $uc->chairman ) : ?>
						&nbsp;&middot;&nbsp; Chairman: <strong><?php echo esc_html( $uc->chairman ); ?></strong>
					<?php endif; ?>
					&nbsp;&middot;&nbsp;
					<a href="<?php echo esc_url( get_category_link( $uc ) ); ?>"><?php esc_html_e( 'See updates', 'tmcgulberg' ); ?> &rarr;</a>
				</p>
			<?php endforeach; ?>
		</div>

	</div>

	<?php get_footer(); ?>
