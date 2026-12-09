<?php
/**
 * Accueil — vitrine ANRH Peyruis + entrée catalogue.
 *
 * @package anrhpub_theme
 */

get_header();

$spotlight_query = anrhpub_get_home_spotlight_query();

$catalogue_query = new WP_Query(
	array(
		'post_type'      => 'anr_product',
		'posts_per_page' => 8,
		'orderby'        => 'title',
		'order'          => 'ASC',
		'no_found_rows'  => true,
	)
);
?>

<main id="main-content" class="home-main home-main--atelier hp">
	<?php get_template_part( 'template-parts/home', 'hero' ); ?>

	<?php get_template_part( 'template-parts/home', 'steps' ); ?>

	<?php get_template_part( 'template-parts/category', 'tiles' ); ?>

	<?php
	get_template_part(
		'template-parts/home',
		'nouveautes',
		array( 'query' => $spotlight_query )
	);
	?>

	<section class="hp-section hp-products section--catalogue" data-animate aria-labelledby="hp-products-title">
		<div class="container">
			<header class="hp-head hp-head--row">
				<div>
					<p class="hp-tag"><?php esc_html_e( 'Aperçu du catalogue', 'anrhpub_theme' ); ?></p>
					<h2 id="hp-products-title" class="hp-title"><?php esc_html_e( 'Quelques idées pour démarrer', 'anrhpub_theme' ); ?></h2>
					<p class="hp-lead"><?php esc_html_e( 'Ouvrez une fiche et ajoutez au panier pour préparer votre devis.', 'anrhpub_theme' ); ?></p>
				</div>
				<a class="btn btn--outline" href="<?php echo esc_url( anrhpub_catalogue_url() ); ?>"><?php esc_html_e( 'Catalogue complet', 'anrhpub_theme' ); ?></a>
			</header>
			<div class="product-grid hp-products__grid">
				<?php
				if ( $catalogue_query->have_posts() ) :
					while ( $catalogue_query->have_posts() ) :
						$catalogue_query->the_post();
						get_template_part( 'template-parts/product', 'card' );
					endwhile;
					wp_reset_postdata();
				endif;
				?>
			</div>
		</div>
	</section>

	<?php get_template_part( 'template-parts/home', 'impact' ); ?>

	<?php get_template_part( 'template-parts/home', 'story' ); ?>

	<?php
	if ( function_exists( 'anrhpub_render_home_trust_clients' ) ) {
		anrhpub_render_home_trust_clients();
	}
	?>

	<?php
	if ( function_exists( 'anrhpub_render_home_trust_partners' ) ) {
		anrhpub_render_home_trust_partners();
	}
	?>

	<?php get_template_part( 'template-parts/home', 'cta' ); ?>
</main>

<?php
get_footer();
