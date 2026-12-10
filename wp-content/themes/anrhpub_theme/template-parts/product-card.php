<?php
/**
 * Vignette produit : image, référence, nom, prix et un seul bouton d'ajout au devis.
 *
 * @package anrhpub_theme
 */
?>
<article <?php post_class( 'product-card' ); ?>>
	<div class="product-card__media">
		<?php anrhpub_render_favorite_button(); ?>
		<a class="product-card__media-link" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
			<?php anrhpub_product_badge(); ?>
			<?php
			if ( has_post_thumbnail() ) {
				the_post_thumbnail(
					'medium_large',
					array(
						'class'   => 'product-card__img',
						'loading' => 'lazy',
						'alt'     => function_exists( 'anrhpub_get_product_image_alt' ) ? anrhpub_get_product_image_alt( get_the_ID() ) : get_the_title(),
					)
				);
			} else {
				anrhpub_product_thumbnail( 0, 'product-card__img' );
			}
			?>
		</a>
	</div>
	<div class="product-card__body">
		<?php anrhpub_product_reference(); ?>
		<h3 class="product-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<div class="product-card__footer">
			<div class="product-card__pricing"><?php anrhpub_product_price(); ?></div>
			<a class="product-card__cta" href="<?php echo esc_url( anrhpub_get_product_add_url( get_the_ID() ) ); ?>" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: product name */ __( 'Ajouter « %s » au devis', 'anrhpub_theme' ), get_the_title() ) ); ?>" title="<?php esc_attr_e( 'Ajouter au devis', 'anrhpub_theme' ); ?>">
				<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true" focusable="false"><path d="M12 5v14M5 12h14"/></svg>
			</a>
		</div>
	</div>
</article>
