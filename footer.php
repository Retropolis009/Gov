<?php
/**
 * The site footer — Town Info, Contact, promo cards, bottom bar.
 */
?>
<footer id="footer" class="m-has-bg">
	<div class="footer-bg">
		<div class="footer-inner">

			<div class="footer-top">
				<div class="c-container">
					<div id="bottom-panel">
						<div class="row">

							<div class="col-sm-6 col-md-3">
								<div class="definition-list-widget">
									<h4 class="widget-title"><i class="tp tp-building" aria-hidden="true"></i> <?php esc_html_e( 'Town Info', 'tmcgulberg' ); ?> <span class="urdu" dir="rtl">معلومات</span></h4>
									<dl>
										<dt><?php esc_html_e( 'City', 'tmcgulberg' ); ?></dt><dd><?php esc_html_e( 'Karachi, Sindh', 'tmcgulberg' ); ?></dd>
										<dt><?php esc_html_e( 'Area', 'tmcgulberg' ); ?></dt><dd><?php esc_html_e( 'Federal B Area', 'tmcgulberg' ); ?></dd>
										<dt><?php esc_html_e( 'Blocks · UCs', 'tmcgulberg' ); ?></dt><dd>22 · 8</dd>
										<dt><?php esc_html_e( 'Population', 'tmcgulberg' ); ?></dt><dd>753,490</dd>
										<dt><?php esc_html_e( 'Postal codes', 'tmcgulberg' ); ?></dt><dd>75950, 76400, 79054</dd>
									</dl>
									<a class="show-all-btn" href="https://goo.gl/maps/MXfHLRbPWCzoS4CD6" target="_blank" rel="noopener"><?php esc_html_e( 'Open map', 'tmcgulberg' ); ?></a>
								</div>
							</div>

							<div class="col-sm-6 col-md-3">
								<div class="widget">
									<h4 class="widget-title"><i class="tp tp-envelope" aria-hidden="true"></i> <?php esc_html_e( 'Contact', 'tmcgulberg' ); ?> <span class="urdu" dir="rtl">رابطہ</span></h4>
									<p><?php esc_html_e( '1185 Rashid Minhas Road, Federal B Area Block 16, Gulberg Town, Karachi 75950', 'tmcgulberg' ); ?></p>
									<p>
										<a class="c-button m-small" href="<?php echo esc_url( home_url( '/complaint/' ) ); ?>"><?php esc_html_e( 'Register a Complaint', 'tmcgulberg' ); ?></a><br><br>
										<a href="mailto:tmcgulberg@gmail.com">tmcgulberg@gmail.com</a>
									</p>
								</div>
							</div>

							<div class="col-sm-6 col-md-3">
								<div class="widget">
									<h4 class="widget-title"><i class="tp tp-magnifier" aria-hidden="true"></i> <?php esc_html_e( 'Find work in your area', 'tmcgulberg' ); ?></h4>
									<p><?php esc_html_e( 'Search every update by UC, block, department or date.', 'tmcgulberg' ); ?></p>
									<a class="show-all-btn" href="<?php echo esc_url( home_url( '/advance-search/' ) ); ?>"><?php esc_html_e( 'Advanced Search', 'tmcgulberg' ); ?></a>
								</div>
							</div>

							<div class="col-sm-6 col-md-3">
								<div class="widget">
									<h4 class="widget-title"><i class="tp tp-book2" aria-hidden="true"></i> <?php esc_html_e( 'Taleem Card Portal', 'tmcgulberg' ); ?></h4>
									<p><?php esc_html_e( 'Register, check your status or download your education card.', 'tmcgulberg' ); ?></p>
									<a class="show-all-btn" href="https://taleemcard.tmcgulberg.com/" target="_blank" rel="noopener"><?php esc_html_e( 'Open portal', 'tmcgulberg' ); ?></a>
								</div>
							</div>

						</div>
					</div>
				</div>
			</div>

			<div class="footer-bottom">
				<div class="footer-bottom-inner">
					<div class="c-container">
						<nav class="footer-menu" aria-label="<?php esc_attr_e( 'Footer', 'tmcgulberg' ); ?>">
							<ul>
								<li><a href="<?php echo esc_url( home_url( '/gulberg360/' ) ); ?>"><?php esc_html_e( 'Gulberg 360', 'tmcgulberg' ); ?></a></li>
								<li><a href="<?php echo esc_url( home_url( '/gallery/' ) ); ?>"><?php esc_html_e( 'Gallery', 'tmcgulberg' ); ?></a></li>
								<li><a href="<?php echo esc_url( home_url( '/complaint-centre/' ) ); ?>"><?php esc_html_e( 'Complaint Centre', 'tmcgulberg' ); ?></a></li>
								<li><a href="<?php echo esc_url( home_url( '/advance-search/' ) ); ?>"><?php esc_html_e( 'Advance Search', 'tmcgulberg' ); ?></a></li>
							</ul>
						</nav>
						<div class="footer-text">
							&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> Town Municipal Corporation Gulberg, Karachi.
						</div>
					</div>
				</div>
			</div>

		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
