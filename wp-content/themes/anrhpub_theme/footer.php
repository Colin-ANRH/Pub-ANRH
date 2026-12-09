<?php
/**
 * Footer — style anrh.fr : bloc aubergine, marque + colonnes, ligne légale.
 *
 * @package anrhpub_theme
 */
?>
<footer class="site-footer">
	<div class="container site-footer__main">
		<div class="site-footer__brand">
			<a class="site-footer__mark" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
				<svg viewBox="0 0 53 72" aria-hidden="true" focusable="false">
					<path d="M0 0v51.6L49.6 0H0Z" fill="#fff"/>
					<path d="M26.7 31.4H52.5v23.8H3.4l23.3-23.8Z" fill="#fff"/>
					<path d="M30.2 27.1H53V3.9L30.2 27.1Z" fill="#fff"/>
				</svg>
				<span class="site-footer__name">
					ANRH Peyruis
					<small><?php esc_html_e( 'Objets publicitaires personnalisés', 'anrhpub_theme' ); ?></small>
				</span>
			</a>
			<p class="site-footer__tagline">
				<?php esc_html_e( 'Entreprise adaptée du réseau ANRH : créateurs d’emplois à valeur humaine ajoutée, au service des entreprises, collectivités et associations.', 'anrhpub_theme' ); ?>
			</p>
			<a class="site-footer__cta" href="<?php echo esc_url( anrhpub_quote_cart_url() ); ?>" data-quote-cart-link>
				<?php esc_html_e( 'Demander un devis', 'anrhpub_theme' ); ?>
				<span class="site-footer__cta-icon" aria-hidden="true">→</span>
			</a>
		</div>

		<div class="site-footer__col">
			<h2><?php esc_html_e( 'Catalogue', 'anrhpub_theme' ); ?></h2>
			<ul>
				<li><a href="<?php echo esc_url( anrhpub_catalogue_url() ); ?>"><?php esc_html_e( 'Tous les produits', 'anrhpub_theme' ); ?></a></li>
				<li><a href="<?php echo esc_url( home_url( '/marquage/' ) ); ?>"><?php esc_html_e( 'Techniques de marquage', 'anrhpub_theme' ); ?></a></li>
				<li><a href="<?php echo esc_url( anrhpub_quote_cart_url() ); ?>"><?php esc_html_e( 'Mon panier devis', 'anrhpub_theme' ); ?></a></li>
			</ul>
		</div>

		<div class="site-footer__col">
			<h2><?php esc_html_e( 'Nous connaître', 'anrhpub_theme' ); ?></h2>
			<ul>
				<li><a href="<?php echo esc_url( home_url( '/societe/' ) ); ?>"><?php esc_html_e( 'Notre activité', 'anrhpub_theme' ); ?></a></li>
				<li><a href="<?php echo esc_url( anrhpub_anrh_history_url() ); ?>"><?php esc_html_e( 'Histoire de l’ANRH', 'anrhpub_theme' ); ?></a></li>
				<li><a href="https://www.anrh.fr/" rel="noopener"><?php esc_html_e( 'Le réseau ANRH', 'anrhpub_theme' ); ?></a></li>
			</ul>
		</div>

		<div class="site-footer__col">
			<h2><?php esc_html_e( 'Espace client', 'anrhpub_theme' ); ?></h2>
			<ul>
				<li><a href="<?php echo esc_url( anrhpub_login_url() ); ?>"><?php esc_html_e( 'Connexion', 'anrhpub_theme' ); ?></a></li>
				<li><a href="<?php echo esc_url( anrhpub_quote_cart_url() ); ?>"><?php esc_html_e( 'Mes devis', 'anrhpub_theme' ); ?></a></li>
			</ul>
		</div>
	</div>

	<div class="site-footer__legal">
		<div class="container site-footer__legal-inner">
			<p class="site-footer__copy">&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?> — Peyruis</p>
			<nav aria-label="<?php esc_attr_e( 'Liens légaux', 'anrhpub_theme' ); ?>">
				<a href="<?php echo esc_url( anrhpub_terms_url() ); ?>"><?php esc_html_e( 'Conditions d’utilisation', 'anrhpub_theme' ); ?></a>
				<?php if ( function_exists( 'anrhpub_privacy_url' ) ) : ?>
					<a href="<?php echo esc_url( anrhpub_privacy_url() ); ?>"><?php esc_html_e( 'Confidentialité', 'anrhpub_theme' ); ?></a>
				<?php endif; ?>
			</nav>
		</div>
	</div>
</footer>

<div id="anrhpub-toast-root" class="anrhpub-toast-root" aria-live="polite" aria-relevant="additions" aria-atomic="true"></div>

<?php wp_footer(); ?>
</body>
</html>
