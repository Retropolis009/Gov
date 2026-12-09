<?php
/**
 * The site header — TownPress markup, blank logo, live-site navigation.
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#content"><?php esc_html_e( 'Skip to content', 'tmcgulberg' ); ?></a>

<header id="header" class="m-has-header-tools">
	<div class="header-inner">
		<div class="header-content">
			<div class="c-container">
				<div class="header-content-inner">

					<div class="header-branding m-large-logo">
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
							<span><?php tmc_blank( 'header-logo-blank' ); ?></span>
							<span class="header-site-title">Gulberg Town</span>
						</a>
					</div>

					<div class="header-toggle-holder">
						<button type="button" class="header-toggle" aria-expanded="false">
							<i class="ico-open tp tp-menu" aria-hidden="true"></i>
							<i class="ico-close tp tp-cross" aria-hidden="true"></i>
							<span><?php esc_html_e( 'Menu', 'tmcgulberg' ); ?></span>
						</button>
					</div>

					<nav class="header-menu" aria-label="<?php esc_attr_e( 'Primary', 'tmcgulberg' ); ?>">
						<ul>
							<li class="menu-item-has-children">
								<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Maps', 'tmcgulberg' ); ?></a>
								<ul>
									<li><a href="https://goo.gl/maps/MXfHLRbPWCzoS4CD6" target="_blank" rel="noopener"><?php esc_html_e( 'Google Map', 'tmcgulberg' ); ?></a></li>
									<li><a href="<?php echo esc_url( home_url( '/federal-b-area-block-map/' ) ); ?>"><?php esc_html_e( 'Block-wise Map', 'tmcgulberg' ); ?></a></li>
								</ul>
							</li>
							<li><a href="<?php echo esc_url( home_url( '/gulberg360/' ) ); ?>"><?php esc_html_e( 'Search', 'tmcgulberg' ); ?></a></li>
							<li><a href="<?php echo esc_url( home_url( '/advance-search/' ) ); ?>"><?php esc_html_e( 'Advanced Search', 'tmcgulberg' ); ?></a></li>
							<li><a href="<?php echo esc_url( home_url( '/complaint-centre/' ) ); ?>"><?php esc_html_e( 'Complaint Centre', 'tmcgulberg' ); ?></a></li>
						</ul>
					</nav>

					<div class="header-tools">
						<div class="header-search">
							<form method="get" action="<?php echo esc_url( home_url( '/gulberg360/' ) ); ?>" class="c-search-form" role="search">
								<div class="form-fields">
									<input type="search" name="q" placeholder="<?php esc_attr_e( 'Search updates…', 'tmcgulberg' ); ?>" aria-label="<?php esc_attr_e( 'Search', 'tmcgulberg' ); ?>">
									<button type="submit" class="submit-btn" aria-label="<?php esc_attr_e( 'Submit search', 'tmcgulberg' ); ?>">
										<i class="tp tp-magnifier" aria-hidden="true"></i>
									</button>
								</div>
							</form>
						</div>
					</div>

				</div>
			</div>
		</div>
	</div>
</header>
