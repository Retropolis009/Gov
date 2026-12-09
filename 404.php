<?php
/**
 * 404 — page not found.
 */

get_header();
?>

<div id="content" class="c-container" style="padding-top:30px;padding-bottom:60px;text-align:center;">

	<div class="c-content-box" style="padding:40px 20px;">
		<h1 style="font-size:64px;margin:0;color:#ec5237;">404</h1>
		<h2><?php esc_html_e( 'Page not found', 'tmcgulberg' ); ?></h2>
		<p class="urdu" dir="rtl">صفحہ موجود نہیں</p>
		<p>
			<a class="c-button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to home', 'tmcgulberg' ); ?></a>
			<a class="c-button m-outline" href="<?php echo esc_url( home_url( '/gulberg360/' ) ); ?>"><?php esc_html_e( 'Search updates', 'tmcgulberg' ); ?></a>
		</p>
	</div>

</div>

<?php
get_footer();
