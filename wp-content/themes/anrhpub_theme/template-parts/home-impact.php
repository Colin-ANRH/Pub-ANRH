<?php
/**
 * Accueil — engagement ANRH (bloc aubergine).
 *
 * @package anrhpub_theme
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="hp-section hp-impact" data-animate aria-labelledby="hp-impact-title">
	<div class="container">
		<div class="hp-impact__card">
			<span class="hp-impact__tri" aria-hidden="true"></span>
			<div class="hp-impact__copy">
				<p class="hp-tag hp-tag--dark"><?php esc_html_e( 'Qui est l’ANRH ?', 'anrhpub_theme' ); ?></p>
				<h2 id="hp-impact-title" class="hp-impact__title">
					<?php esc_html_e( 'Créateurs d’emplois', 'anrhpub_theme' ); ?>
					<span><?php esc_html_e( 'à valeur humaine ajoutée', 'anrhpub_theme' ); ?></span>
				</h2>
				<p class="hp-impact__text">
					<?php esc_html_e( 'L’ANRH — Association Nationale pour l’insertion et la Réinsertion professionnelle des personnes Handicapées — est fondée en 1954 et reconnue d’utilité publique. ANRH Peyruis fait partie de ce réseau : en choisissant nos objets publicitaires, vous soutenez l’emploi durable et inclusif.', 'anrhpub_theme' ); ?>
				</p>
				<a class="hp-impact__link" href="<?php echo esc_url( anrhpub_anrh_history_url() ); ?>">
					<?php esc_html_e( 'Découvrir notre histoire', 'anrhpub_theme' ); ?>
					<span class="hp-impact__link-ic"><?php echo anrhpub_mega_nav_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
				</a>
			</div>
			<ul class="hp-impact__facts">
				<li class="hp-fact hp-fact--rose">
					<b>1954</b>
					<span><?php esc_html_e( 'Création de l’ANRH, pionnière des ateliers protégés', 'anrhpub_theme' ); ?></span>
				</li>
				<li class="hp-fact hp-fact--jaune">
					<b>ISO 9001</b>
					<span><?php esc_html_e( 'Une démarche qualité certifiée', 'anrhpub_theme' ); ?></span>
				</li>
				<li class="hp-fact hp-fact--vert">
					<b><?php esc_html_e( 'Utilité publique', 'anrhpub_theme' ); ?></b>
					<span><?php esc_html_e( 'Une association reconnue, au service de l’emploi inclusif', 'anrhpub_theme' ); ?></span>
				</li>
			</ul>
		</div>
	</div>
</section>
