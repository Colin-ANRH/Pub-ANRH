<?php
/**
 * Header — deux barres sticky (outils en haut, onglets en bas).
 *
 * @package anrhpub_theme
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="preload" href="<?php echo esc_url( get_template_directory_uri() . '/assets/fonts/Luciole-Regular.woff2' ); ?>" as="font" type="font/woff2" crossorigin>
	<link rel="preload" href="<?php echo esc_url( get_template_directory_uri() . '/assets/fonts/Luciole-Bold.woff2' ); ?>" as="font" type="font/woff2" crossorigin>
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link screen-reader-text" href="#main-content"><?php esc_html_e( 'Aller au contenu', 'anrhpub_theme' ); ?></a>

<?php
$anav_sections = anrhpub_mega_nav_sections();
$anav_logo     = has_custom_logo() ? '' : anrhpub_theme_image_uri( 'assets/images/logo-anr' );
?>
<header class="site-header anav" id="site-header" data-anav>
	<div class="anav__island">
		<div class="anav__brand">
			<?php if ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php else : ?>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="custom-logo-link" rel="home">
					<img src="<?php echo esc_url( $anav_logo ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" class="custom-logo" width="200" height="auto" />
				</a>
			<?php endif; ?>
		</div>

		<nav class="anav__nav" aria-label="<?php esc_attr_e( 'Navigation principale', 'anrhpub_theme' ); ?>">
			<button type="button" class="anav__trigger" aria-expanded="false" aria-controls="anav-panel-catalogue" data-anav-trigger="catalogue">
				<?php esc_html_e( 'Catalogue', 'anrhpub_theme' ); ?>
				<span class="anav__chev"><?php echo anrhpub_mega_nav_icon( 'chevron' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
			</button>
			<?php foreach ( $anav_sections as $key => $section ) : ?>
				<button type="button" class="anav__trigger" aria-expanded="false" aria-controls="anav-panel-<?php echo esc_attr( $key ); ?>" data-anav-trigger="<?php echo esc_attr( $key ); ?>">
					<?php echo esc_html( $section['label'] ); ?>
					<span class="anav__chev"><?php echo anrhpub_mega_nav_icon( 'chevron' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
				</button>
			<?php endforeach; ?>
			<a class="anav__trigger" href="<?php echo esc_url( function_exists( 'anrhpub_nouveautes_catalogue_url' ) ? anrhpub_nouveautes_catalogue_url() : anrhpub_catalogue_url() ); ?>">
				<?php esc_html_e( 'Nouveautés', 'anrhpub_theme' ); ?>
			</a>
		</nav>

		<div class="anav__actions">
			<button type="button" class="anav__icon-btn" aria-expanded="false" aria-controls="anav-panel-search" data-anav-trigger="search" aria-label="<?php esc_attr_e( 'Rechercher un produit', 'anrhpub_theme' ); ?>">
				<?php echo anrhpub_mega_nav_icon( 'search' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			</button>
			<div class="anav__account">
				<?php if ( function_exists( 'anrhpub_is_client_logged_in' ) && anrhpub_is_client_logged_in() ) : ?>
					<?php anrhpub_render_header_account_menu(); ?>
				<?php else : ?>
					<a class="site-header__account" href="<?php echo esc_url( anrhpub_login_url() ); ?>">
						<?php
						echo ( function_exists( 'anrhpub_is_wp_admin_user' ) && anrhpub_is_wp_admin_user() )
							? esc_html__( 'Espace client', 'anrhpub_theme' )
							: esc_html__( 'Connexion', 'anrhpub_theme' );
						?>
					</a>
				<?php endif; ?>
			</div>
			<a class="anav__cart" href="<?php echo esc_url( anrhpub_quote_cart_url() ); ?>" data-quote-cart-link>
				<?php echo anrhpub_mega_nav_icon( 'bag' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<span class="anav__cart-label"><?php esc_html_e( 'Mon devis', 'anrhpub_theme' ); ?></span>
				<span class="site-header__cart-count" data-quote-cart-count hidden>0</span>
			</a>
			<button type="button" class="anav__icon-btn anav__burger" aria-expanded="false" aria-controls="anav-sheet" data-anav-burger aria-label="<?php esc_attr_e( 'Ouvrir le menu', 'anrhpub_theme' ); ?>">
				<span class="anav__burger-open"><?php echo anrhpub_mega_nav_icon( 'menu' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
				<span class="anav__burger-close"><?php echo anrhpub_mega_nav_icon( 'close' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
			</button>
		</div>

		<div class="anav__panel" id="anav-panel-catalogue" data-anav-panel="catalogue" hidden>
			<?php anrhpub_mega_nav_render_catalogue_panel(); ?>
		</div>
		<?php foreach ( $anav_sections as $key => $section ) : ?>
			<div class="anav__panel" id="anav-panel-<?php echo esc_attr( $key ); ?>" data-anav-panel="<?php echo esc_attr( $key ); ?>" hidden>
				<?php anrhpub_mega_nav_render_section_panel( $section ); ?>
			</div>
		<?php endforeach; ?>
		<div class="anav__panel anav__panel--search" id="anav-panel-search" data-anav-panel="search" hidden>
			<p class="anav-kicker"><?php esc_html_e( 'Rechercher dans le catalogue', 'anrhpub_theme' ); ?></p>
			<?php
			if ( function_exists( 'anrhpub_render_header_product_search' ) ) {
				anrhpub_render_header_product_search();
			}
			?>
		</div>
	</div>

	<div class="anav__sheet" id="anav-sheet" hidden>
		<nav class="anav__sheet-inner" aria-label="<?php esc_attr_e( 'Menu mobile', 'anrhpub_theme' ); ?>">
			<details class="anav__acc">
				<summary><?php esc_html_e( 'Catalogue', 'anrhpub_theme' ); ?><span class="anav__chev"><?php echo anrhpub_mega_nav_icon( 'chevron' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span></summary>
				<ul class="anav-list">
					<?php foreach ( anrhpub_mega_nav_categories() as $cat ) : ?>
						<li><a href="<?php echo esc_url( $cat['url'] ); ?>"><span class="anav-txt"><b><?php echo esc_html( $cat['name'] ); ?></b></span></a></li>
					<?php endforeach; ?>
					<li><a href="<?php echo esc_url( anrhpub_catalogue_url() ); ?>"><span class="anav-txt"><b><?php esc_html_e( 'Tout le catalogue', 'anrhpub_theme' ); ?></b></span></a></li>
				</ul>
			</details>
			<?php foreach ( $anav_sections as $key => $section ) : ?>
				<details class="anav__acc">
					<summary><?php echo esc_html( $section['label'] ); ?><span class="anav__chev"><?php echo anrhpub_mega_nav_icon( 'chevron' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span></summary>
					<ul class="anav-list">
						<?php foreach ( $section['items'] as $item ) : ?>
							<?php anrhpub_mega_nav_render_item( $item ); ?>
						<?php endforeach; ?>
					</ul>
				</details>
			<?php endforeach; ?>
			<a class="anav__sheet-link" href="<?php echo esc_url( function_exists( 'anrhpub_nouveautes_catalogue_url' ) ? anrhpub_nouveautes_catalogue_url() : anrhpub_catalogue_url() ); ?>"><?php esc_html_e( 'Nouveautés', 'anrhpub_theme' ); ?></a>
			<div class="anav__sheet-actions">
				<a class="btn btn--outline" href="<?php echo esc_url( anrhpub_login_url() ); ?>"><?php esc_html_e( 'Espace client', 'anrhpub_theme' ); ?></a>
				<a class="btn btn--primary" href="<?php echo esc_url( anrhpub_quote_cart_url() ); ?>"><?php esc_html_e( 'Mon panier devis', 'anrhpub_theme' ); ?></a>
			</div>
		</nav>
	</div>
	<div class="anav__scrim" data-anav-scrim hidden></div>
</header>

<?php anrhpub_render_breadcrumbs(); ?>
