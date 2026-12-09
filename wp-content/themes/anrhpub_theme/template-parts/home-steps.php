<?php
/**
 * Accueil — « Comment ça marche » en trois étapes.
 *
 * @package anrhpub_theme
 */

defined( 'ABSPATH' ) || exit;

$steps = array(
	array(
		'tone'  => 'lilas',
		'icon'  => 'grid',
		'title' => __( 'Choisissez vos produits', 'anrhpub_theme' ),
		'text'  => __( 'Parcourez le catalogue par univers et ajoutez vos coups de cœur au panier devis.', 'anrhpub_theme' ),
		'link'  => __( 'Voir le catalogue', 'anrhpub_theme' ),
		'url'   => anrhpub_catalogue_url(),
	),
	array(
		'tone'  => 'vert',
		'icon'  => 'pen',
		'title' => __( 'Personnalisez le marquage', 'anrhpub_theme' ),
		'text'  => __( 'Logo, texte ou image : la technique s’adapte à la matière et à la forme de l’objet.', 'anrhpub_theme' ),
		'link'  => __( 'Les techniques', 'anrhpub_theme' ),
		'url'   => home_url( '/marquage/' ),
	),
	array(
		'tone'  => 'jaune',
		'icon'  => 'file',
		'title' => __( 'Recevez votre devis', 'anrhpub_theme' ),
		'text'  => __( 'Envoyez votre demande : l’équipe de Peyruis revient vers vous avec une proposition.', 'anrhpub_theme' ),
		'link'  => __( 'Mon panier devis', 'anrhpub_theme' ),
		'url'   => anrhpub_quote_cart_url(),
	),
);
?>
<section class="hp-section hp-steps" data-animate aria-labelledby="hp-steps-title">
	<div class="container">
		<header class="hp-head hp-head--center">
			<p class="hp-tag"><?php esc_html_e( 'Simple et rapide', 'anrhpub_theme' ); ?></p>
			<h2 id="hp-steps-title" class="hp-title"><?php esc_html_e( 'Votre commande en trois étapes', 'anrhpub_theme' ); ?></h2>
		</header>
		<ol class="hp-steps__list">
			<?php foreach ( $steps as $i => $step ) : ?>
				<li class="hp-step hp-step--<?php echo esc_attr( $step['tone'] ); ?>">
					<span class="hp-step__num" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span>
					<span class="hp-step__ic"><?php echo anrhpub_mega_nav_icon( $step['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
					<h3 class="hp-step__title"><?php echo esc_html( $step['title'] ); ?></h3>
					<p class="hp-step__text"><?php echo esc_html( $step['text'] ); ?></p>
					<a class="hp-step__link" href="<?php echo esc_url( $step['url'] ); ?>">
						<?php echo esc_html( $step['link'] ); ?>
						<?php echo anrhpub_mega_nav_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
					</a>
				</li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>
