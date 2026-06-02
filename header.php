<?php
/**
 * The header for our theme
 *
 * @package Studio60_Challenge
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">

	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div id="page" class="site">
	<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'studio60-challenge' ); ?></a>

	<header id="masthead" class="site-header">
		<div class="container site-header__inner">
			<div class="site-branding">
				<?php the_custom_logo(); ?>
				<a class="site-title" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
					<?php bloginfo( 'name' ); ?>
				</a>
			</div>

			<nav id="site-navigation" class="main-navigation" aria-label="<?php esc_attr_e( 'Primary menu', 'studio60-challenge' ); ?>">
				<button class="menu-toggle" aria-controls="primary-menu" aria-expanded="false"><?php esc_html_e( 'Menu', 'studio60-challenge' ); ?></button>
				<?php
				if ( has_nav_menu( 'menu-1' ) ) {
					wp_nav_menu(
						array(
							'theme_location' => 'menu-1',
							'menu_id'        => 'primary-menu',
							'menu_class'     => 'nav-menu',
							'container'      => false,
						)
					);
				} else {
					?>
					<ul id="primary-menu" class="nav-menu">
						<li><a href="<?php echo esc_url( is_front_page() ? '#hero' : home_url( '/#hero' ) ); ?>"><?php esc_html_e( 'Accueil', 'studio60-challenge' ); ?></a></li>
						<li><a href="<?php echo esc_url( is_front_page() ? '#services' : home_url( '/#services' ) ); ?>"><?php esc_html_e( 'Services', 'studio60-challenge' ); ?></a></li>
						<li><a href="<?php echo esc_url( is_front_page() ? '#projets' : home_url( '/#projets' ) ); ?>"><?php esc_html_e( 'Projets', 'studio60-challenge' ); ?></a></li>
						<li><a href="<?php echo esc_url( is_front_page() ? '#about' : home_url( '/#about' ) ); ?>"><?php esc_html_e( 'À propos', 'studio60-challenge' ); ?></a></li>
						<li><a href="<?php echo esc_url( is_front_page() ? '#contact' : home_url( '/#contact' ) ); ?>"><?php esc_html_e( 'Contact', 'studio60-challenge' ); ?></a></li>
					</ul>
					<?php
				}
				?>
			</nav>
		</div>
	</header>
