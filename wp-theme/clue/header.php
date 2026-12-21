<?php
/**
 * Header: logo, main menu, search panel and the mobile menu.
 */

defined( 'ABSPATH' ) || exit;

$clue_menu = clue_menu_tree( 'primary' );
$clue_logo = clue_opt( 'logo' );
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link uk-hidden-visually" href="#main"><?php esc_html_e( 'Skip to content', 'clue' ); ?></a>

<div class="header uk-background-primary">
	<div class="uk-container-alt header-bar">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="header-logo">
			<?php
			if ( $clue_logo ) {
				echo clue_img( $clue_logo, array( 'class' => 'logo', 'alt' => get_bloginfo( 'name' ), 'loading' => false ) ); // phpcs:ignore WordPress.Security.EscapeOutput
			} else {
				printf( '<img src="%s" class="logo" alt="%s">', esc_url( clue_asset( 'images/nav-logo.png' ) ), esc_attr( get_bloginfo( 'name' ) ) );
			}
			?>
		</a>
		<nav class="header-nav uk-visible@l" aria-label="<?php esc_attr_e( 'Main', 'clue' ); ?>">
			<ul class="nav">
				<?php foreach ( $clue_menu as $clue_item ) : ?>
					<li><?php echo clue_menu_link( $clue_item ); // phpcs:ignore WordPress.Security.EscapeOutput ?></li>
				<?php endforeach; ?>
			</ul>
		</nav>
		<div class="header-tools">
			<button type="button" class="search-toggle" aria-label="<?php esc_attr_e( 'Search', 'clue' ); ?>" aria-expanded="false" aria-controls="header-search"><span uk-icon="icon: search; ratio: 1.1"></span></button>
			<a href="#mobile-menu" class="menu-toggle uk-hidden@l" uk-toggle aria-label="<?php esc_attr_e( 'Open menu', 'clue' ); ?>"><span uk-icon="icon: menu; ratio: 1.5"></span></a>
		</div>
	</div>
	<div id="header-search" class="header-search" hidden>
		<div class="uk-container-alt">
			<form class="search-form" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
				<input class="uk-input" type="search" name="s" placeholder="<?php esc_attr_e( 'Search the CLUE site…', 'clue' ); ?>" aria-label="<?php esc_attr_e( 'Search this site', 'clue' ); ?>">
				<button type="submit"><?php esc_html_e( 'Go', 'clue' ); ?></button>
			</form>
		</div>
	</div>
</div>

<div id="mobile-menu" uk-offcanvas="overlay: true; flip: true">
	<div class="uk-offcanvas-bar">
		<button class="uk-offcanvas-close" type="button" uk-close aria-label="<?php esc_attr_e( 'Close menu', 'clue' ); ?>"></button>
		<ul class="uk-nav mobile-nav">
			<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"<?php echo is_front_page() ? ' class="is-current" aria-current="page"' : ''; ?>><?php esc_html_e( 'Home', 'clue' ); ?></a></li>
			<?php foreach ( $clue_menu as $clue_item ) : ?>
				<li><?php echo clue_menu_link( $clue_item ); // phpcs:ignore WordPress.Security.EscapeOutput ?></li>
			<?php endforeach; ?>
		</ul>
		<form class="search-form mobile-search" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
			<input class="uk-input" type="search" name="s" placeholder="<?php esc_attr_e( 'Search', 'clue' ); ?>" aria-label="<?php esc_attr_e( 'Search this site', 'clue' ); ?>">
			<button type="submit"><?php esc_html_e( 'Go', 'clue' ); ?></button>
		</form>
	</div>
</div>

<main id="main">
