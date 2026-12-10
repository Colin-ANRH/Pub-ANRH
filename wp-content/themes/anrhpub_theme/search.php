<?php
/**
 * Résultats de recherche.
 *
 * @package anrhpub_theme
 */

get_header();
?>

<main id="main-content" class="search-page">
	<?php
	anrhpub_page_hero(
		array(
			'kicker' => __( 'Recherche', 'anrhpub_theme' ),
			/* translators: %s: search keywords */
			'title'  => sprintf( __( 'Résultats pour « %s »', 'anrhpub_theme' ), get_search_query() ),
		)
	);
	?>
	<section class="bl-search-results">
		<div class="container">
			<?php if ( have_posts() ) : ?>
				<div class="product-grid">
					<?php
					while ( have_posts() ) :
						the_post();
						if ( 'anr_product' === get_post_type() ) {
							get_template_part( 'template-parts/product', 'card' );
						} else {
							?>
							<article <?php post_class( 'content-article' ); ?>>
								<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
							</article>
							<?php
						}
					endwhile;
					?>
				</div>
				<?php the_posts_pagination( array( 'mid_size' => 2 ) ); ?>
			<?php else : ?>
				<div class="catalogue-empty">
					<p><?php esc_html_e( 'Aucun résultat. Essayez un autre mot-clé ou parcourez le catalogue.', 'anrhpub_theme' ); ?></p>
					<a class="btn btn--primary" href="<?php echo esc_url( function_exists( 'anrhpub_catalogue_url' ) ? anrhpub_catalogue_url() : home_url( '/' ) ); ?>"><?php esc_html_e( 'Parcourir le catalogue', 'anrhpub_theme' ); ?></a>
				</div>
			<?php endif; ?>
		</div>
	</section>
</main>

<?php
get_footer();
