<?php
/**
 * Page introuvable.
 *
 * @package anrhpub_theme
 */

get_header();
?>

<main id="main-content" class="bl-404">
	<div class="container">
		<div class="bl-404__card">
			<p class="bl-404__code" aria-hidden="true">404</p>
			<h1 class="bl-404__title"><?php esc_html_e( 'Cette page est introuvable', 'anrhpub_theme' ); ?></h1>
			<p class="bl-404__text"><?php esc_html_e( 'Le lien est peut-être ancien ou la page a été déplacée. Le catalogue, lui, est toujours là.', 'anrhpub_theme' ); ?></p>
			<div class="bl-404__actions">
				<a class="btn btn--primary" href="<?php echo esc_url( function_exists( 'anrhpub_catalogue_url' ) ? anrhpub_catalogue_url() : home_url( '/' ) ); ?>"><?php esc_html_e( 'Parcourir le catalogue', 'anrhpub_theme' ); ?></a>
				<a class="btn btn--outline" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Retour à l’accueil', 'anrhpub_theme' ); ?></a>
			</div>
		</div>
	</div>
</main>

<?php
get_footer();
