<?php
/**
 * Accueil — grand hero : promesse, appels à l'action, visuel en collage.
 *
 * @package anrhpub_theme
 */

defined( 'ABSPATH' ) || exit;

$slides = function_exists( 'anrhpub_get_home_slider_slides' ) ? anrhpub_get_home_slider_slides() : array();
$count  = count( $slides );
?>
<section class="hp-hero" aria-labelledby="hp-hero-title">
	<div class="hp-hero__bg" aria-hidden="true">
		<span class="hp-shape hp-shape--blob"></span>
		<span class="hp-shape hp-shape--tri"></span>
		<span class="hp-shape hp-shape--dot"></span>
	</div>

	<div class="container hp-hero__grid">
		<div class="hp-hero__copy">
			<p class="hp-tag">
				<span class="hp-tag__dot" aria-hidden="true"></span>
				<?php esc_html_e( 'Entreprise adaptée · ANRH Peyruis', 'anrhpub_theme' ); ?>
			</p>
			<h1 id="hp-hero-title" class="hp-hero__title">
				<?php esc_html_e( 'Vos objets publicitaires,', 'anrhpub_theme' ); ?>
				<span class="hp-hero__accent"><?php esc_html_e( 'personnalisés avec engagement', 'anrhpub_theme' ); ?></span>
			</h1>
			<p class="hp-hero__lead">
				<?php esc_html_e( 'Catalogue, marquage et devis pour les entreprises, collectivités et associations. Chaque commande soutient l’emploi de personnes en situation de handicap.', 'anrhpub_theme' ); ?>
			</p>
			<div class="hp-hero__actions">
				<a class="btn btn--primary" href="<?php echo esc_url( anrhpub_catalogue_url() ); ?>">
					<?php esc_html_e( 'Parcourir le catalogue', 'anrhpub_theme' ); ?>
				</a>
				<a class="btn btn--outline" href="<?php echo esc_url( anrhpub_quote_cart_url() ); ?>" data-quote-cart-link>
					<?php esc_html_e( 'Demander un devis', 'anrhpub_theme' ); ?>
				</a>
			</div>
			<ul class="hp-hero__proofs" aria-label="<?php esc_attr_e( 'Nos engagements', 'anrhpub_theme' ); ?>">
				<li><span class="hp-check" aria-hidden="true"></span><?php esc_html_e( 'Qualité ISO 9001', 'anrhpub_theme' ); ?></li>
				<li><span class="hp-check" aria-hidden="true"></span><?php esc_html_e( 'Marquage sur mesure', 'anrhpub_theme' ); ?></li>
				<li><span class="hp-check" aria-hidden="true"></span><?php esc_html_e( 'Emploi inclusif', 'anrhpub_theme' ); ?></li>
			</ul>
		</div>

		<div class="hp-hero__visual">
			<?php if ( $count > 0 ) : ?>
				<div
					class="hp-hero__frame home-hero-slider<?php echo $count > 1 ? ' home-hero-slider--multi' : ''; ?>"
					<?php echo $count > 1 ? ' data-home-hero-slider' : ''; ?>
					aria-roledescription="<?php echo $count > 1 ? 'carousel' : 'img'; ?>"
					aria-label="<?php esc_attr_e( 'Visuels catalogue', 'anrhpub_theme' ); ?>"
				>
					<?php foreach ( $slides as $index => $slide ) : ?>
						<figure
							class="home-hero-slider__slide<?php echo 0 === $index ? ' is-active' : ''; ?>"
							<?php echo 0 !== $index ? ' hidden' : ''; ?>
							data-carousel-slide
						>
							<img
								src="<?php echo esc_url( $slide['src'] ); ?>"
								alt="<?php echo esc_attr( $slide['alt'] ); ?>"
								<?php echo 0 === $index ? ' fetchpriority="high"' : ' loading="lazy"'; ?>
								decoding="async"
							/>
						</figure>
					<?php endforeach; ?>

					<?php if ( $count > 1 ) : ?>
						<div class="hp-hero__controls">
							<button type="button" class="hp-round" data-home-slider-prev aria-label="<?php esc_attr_e( 'Image précédente', 'anrhpub_theme' ); ?>">
								<?php echo anrhpub_mega_nav_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
							</button>
							<div class="hp-hero__dots" role="tablist" aria-label="<?php esc_attr_e( 'Choisir une image', 'anrhpub_theme' ); ?>">
								<?php for ( $i = 0; $i < $count; $i++ ) : ?>
									<button
										type="button"
										class="home-hero-slider__dot<?php echo 0 === $i ? ' is-active' : ''; ?>"
										data-home-slider-dot
										data-slide-index="<?php echo esc_attr( (string) $i ); ?>"
										role="tab"
										aria-selected="<?php echo 0 === $i ? 'true' : 'false'; ?>"
										aria-label="<?php echo esc_attr( sprintf( __( 'Image %d', 'anrhpub_theme' ), $i + 1 ) ); ?>"
									></button>
								<?php endfor; ?>
							</div>
							<button type="button" class="hp-round" data-home-slider-next aria-label="<?php esc_attr_e( 'Image suivante', 'anrhpub_theme' ); ?>">
								<?php echo anrhpub_mega_nav_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
							</button>
						</div>
					<?php endif; ?>
				</div>
			<?php else : ?>
				<div class="hp-hero__frame hp-hero__frame--empty" aria-hidden="true"></div>
			<?php endif; ?>

			<div class="hp-float hp-float--top">
				<span class="hp-float__ic"><?php echo anrhpub_mega_nav_icon( 'pen' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
				<span><b><?php esc_html_e( 'Votre logo', 'anrhpub_theme' ); ?></b><small><?php esc_html_e( 'texte, prénom ou image', 'anrhpub_theme' ); ?></small></span>
			</div>
			<div class="hp-float hp-float--bottom">
				<span class="hp-float__ic hp-float__ic--yellow"><?php echo anrhpub_mega_nav_icon( 'grid' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
				<span><b><?php esc_html_e( '+ de 450 références', 'anrhpub_theme' ); ?></b><small><?php esc_html_e( 'à personnaliser', 'anrhpub_theme' ); ?></small></span>
			</div>
		</div>
	</div>
</section>
