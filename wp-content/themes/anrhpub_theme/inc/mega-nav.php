<?php
/**
 * Navigation « îlot » + méga-menus (en-tête principal).
 *
 * @package anrhpub_theme
 */

defined( 'ABSPATH' ) || exit;

/**
 * Icône SVG en trait (24×24) pour les entrées du méga-menu.
 *
 * @param string $name Nom de l'icône.
 * @return string
 */
function anrhpub_mega_nav_icon( $name ) {
	$paths = array(
		'grid'     => '<rect x="3" y="3" width="7" height="7" rx="2"/><rect x="14" y="3" width="7" height="7" rx="2"/><rect x="3" y="14" width="7" height="7" rx="2"/><rect x="14" y="14" width="7" height="7" rx="2"/>',
		'tag'      => '<path d="M3 12V4a1 1 0 0 1 1-1h8l9 9-9 9-9-9Z"/><circle cx="7.5" cy="7.5" r="1.5"/>',
		'sparkle'  => '<path d="M12 3v4M12 17v4M3 12h4M17 12h4M6 6l2.5 2.5M15.5 15.5 18 18M6 18l2.5-2.5M15.5 8.5 18 6"/>',
		'pen'      => '<path d="M4 20h4L19 9l-4-4L4 16v4Z"/><path d="m13 7 4 4"/>',
		'file'     => '<path d="M14 3H6a1 1 0 0 0-1 1v16a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V8l-5-5Z"/><path d="M14 3v5h5M9 13h6M9 17h6"/>',
		'compare'  => '<path d="M8 3v18M16 3v18M3 8h5M16 16h5"/>',
		'user'     => '<circle cx="12" cy="8" r="4"/><path d="M4 21c1.5-4 4.5-6 8-6s6.5 2 8 6"/>',
		'building' => '<path d="M4 21V5a1 1 0 0 1 1-1h9a1 1 0 0 1 1 1v16M15 9h4a1 1 0 0 1 1 1v11M3 21h18M8 8h3M8 12h3M8 16h3"/>',
		'history'  => '<path d="M3 12a9 9 0 1 0 3-6.7L3 8"/><path d="M3 3v5h5M12 7v5l3 2"/>',
		'globe'    => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a14 14 0 0 1 0 18M12 3a14 14 0 0 0 0 18"/>',
		'heart'    => '<path d="M12 20s-7-4.5-7-10a4 4 0 0 1 7-2.6A4 4 0 0 1 19 10c0 5.5-7 10-7 10Z"/>',
		'search'   => '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>',
		'bag'      => '<path d="M5 8h14l-1.2 11.2a2 2 0 0 1-2 1.8H8.2a2 2 0 0 1-2-1.8L5 8Z"/><path d="M9 8V6a3 3 0 0 1 6 0v2"/>',
		'chevron'  => '<path d="m6 9 6 6 6-6"/>',
		'arrow'    => '<path d="M5 12h13M13 6l6 6-6 6"/>',
		'menu'     => '<path d="M4 7h16M4 12h16M4 17h16"/>',
		'close'    => '<path d="M6 6l12 12M18 6 6 18"/>',
	);

	if ( ! isset( $paths[ $name ] ) ) {
		$name = 'grid';
	}

	return '<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $paths[ $name ] . '</svg>';
}

/**
 * Dernière nouveauté (image + titre) pour la carte du méga-menu, mise en cache 1 h.
 *
 * @return array{title:string,url:string,image:string}|null
 */
function anrhpub_mega_nav_featured_product() {
	$cached = get_transient( 'anrhpub_mega_nav_featured' );
	if ( is_array( $cached ) ) {
		return $cached ? $cached : null;
	}

	$featured = array();
	$query    = new WP_Query(
		array(
			'post_type'              => 'anr_product',
			'post_status'            => 'publish',
			'posts_per_page'         => 6,
			'orderby'                => 'date',
			'order'                  => 'DESC',
			'no_found_rows'          => true,
			'update_post_term_cache' => false,
			'fields'                 => 'ids',
		)
	);

	foreach ( $query->posts as $post_id ) {
		$image = function_exists( 'anrhpub_get_product_image_url' ) ? anrhpub_get_product_image_url( $post_id, 'medium_large' ) : '';
		if ( '' === $image ) {
			continue;
		}
		$featured = array(
			'title' => get_the_title( $post_id ),
			'url'   => get_permalink( $post_id ),
			'image' => $image,
		);
		break;
	}

	set_transient( 'anrhpub_mega_nav_featured', $featured, HOUR_IN_SECONDS );

	return $featured ? $featured : null;
}

/**
 * Vide le cache de la carte « nouveauté » quand un produit change.
 *
 * @param int $post_id Post ID.
 */
function anrhpub_mega_nav_flush_featured( $post_id ) {
	if ( 'anr_product' === get_post_type( $post_id ) ) {
		delete_transient( 'anrhpub_mega_nav_featured' );
	}
}
add_action( 'save_post', 'anrhpub_mega_nav_flush_featured' );
add_action( 'deleted_post', 'anrhpub_mega_nav_flush_featured' );

/**
 * Catégories parentes + aperçu de leurs sous-catégories, mis en cache 1 h.
 *
 * @return array<int, array{name:string,url:string,children:string[]}>
 */
function anrhpub_mega_nav_categories() {
	$cached = get_transient( 'anrhpub_mega_nav_categories' );
	if ( is_array( $cached ) ) {
		return $cached;
	}

	$items   = array();
	$parents = function_exists( 'anrhpub_get_parent_categories' ) ? anrhpub_get_parent_categories( false ) : array();

	foreach ( (array) $parents as $parent ) {
		$link = get_term_link( $parent );
		if ( is_wp_error( $link ) ) {
			continue;
		}
		$children = function_exists( 'anrhpub_get_child_categories' ) ? anrhpub_get_child_categories( $parent->term_id, false ) : array();
		$items[]  = array(
			'name'     => $parent->name,
			'url'      => $link,
			'children' => array_slice( wp_list_pluck( (array) $children, 'name' ), 0, 3 ),
		);
	}

	set_transient( 'anrhpub_mega_nav_categories', $items, HOUR_IN_SECONDS );

	return $items;
}

/**
 * Vide le cache des catégories du méga-menu.
 */
function anrhpub_mega_nav_flush_categories() {
	delete_transient( 'anrhpub_mega_nav_categories' );
}
add_action( 'created_anr_category', 'anrhpub_mega_nav_flush_categories' );
add_action( 'edited_anr_category', 'anrhpub_mega_nav_flush_categories' );
add_action( 'delete_anr_category', 'anrhpub_mega_nav_flush_categories' );

/**
 * Sections du méga-menu (hors catalogue, construit dynamiquement).
 *
 * @return array
 */
function anrhpub_mega_nav_sections() {
	$sections = array(
		'services' => array(
			'label' => __( 'Personnalisation', 'anrhpub_theme' ),
			'kicker' => __( 'Vos objets à votre image', 'anrhpub_theme' ),
			'items' => array(
				array( 'icon' => 'pen', 'title' => __( 'Techniques de marquage', 'anrhpub_theme' ), 'desc' => __( 'Sérigraphie, broderie, gravure… choisissez le bon rendu.', 'anrhpub_theme' ), 'url' => home_url( '/marquage/' ) ),
				array( 'icon' => 'file', 'title' => __( 'Demander un devis', 'anrhpub_theme' ), 'desc' => __( 'Ajoutez des produits au panier et envoyez votre demande.', 'anrhpub_theme' ), 'url' => anrhpub_quote_cart_url() ),
				array( 'icon' => 'compare', 'title' => __( 'Comparer des produits', 'anrhpub_theme' ), 'desc' => __( 'Mettez plusieurs références côte à côte.', 'anrhpub_theme' ), 'url' => function_exists( 'anrhpub_compare_url' ) ? anrhpub_compare_url() : home_url( '/comparateur/' ) ),
				array( 'icon' => 'user', 'title' => __( 'Espace client', 'anrhpub_theme' ), 'desc' => __( 'Vos devis, commandes, adresses et favoris.', 'anrhpub_theme' ), 'url' => function_exists( 'anrhpub_account_url' ) ? anrhpub_account_url() : anrhpub_login_url() ),
			),
			'card' => array(
				'tone'  => 'jaune',
				'kicker' => __( 'Panier devis', 'anrhpub_theme' ),
				'title' => __( 'Préparez votre demande en quelques clics', 'anrhpub_theme' ),
				'text'  => __( 'Sélectionnez vos produits, indiquez vos quantités : nous revenons vers vous avec une proposition.', 'anrhpub_theme' ),
				'cta'   => __( 'Ouvrir mon panier', 'anrhpub_theme' ),
				'url'   => anrhpub_quote_cart_url(),
			),
		),
		'anrh' => array(
			'label' => __( 'L’ANRH', 'anrhpub_theme' ),
			'kicker' => __( 'Entreprise adaptée · Peyruis', 'anrhpub_theme' ),
			'items' => array(
				array( 'icon' => 'building', 'title' => __( 'Notre activité', 'anrhpub_theme' ), 'desc' => __( 'L’atelier de Peyruis et ses savoir-faire.', 'anrhpub_theme' ), 'url' => home_url( '/societe/' ) ),
				array( 'icon' => 'history', 'title' => __( 'Histoire de l’ANRH', 'anrhpub_theme' ), 'desc' => __( 'Plus de 70 ans d’engagement pour l’emploi inclusif.', 'anrhpub_theme' ), 'url' => anrhpub_anrh_history_url() ),
				array( 'icon' => 'globe', 'title' => __( 'Le réseau ANRH', 'anrhpub_theme' ), 'desc' => __( 'Découvrir l’association sur anrh.fr.', 'anrhpub_theme' ), 'url' => 'https://www.anrh.fr/', 'external' => true ),
			),
			'card' => array(
				'tone'  => 'aubergine',
				'kicker' => __( 'Depuis 1954', 'anrhpub_theme' ),
				'title' => __( 'Créateurs d’emplois à valeur humaine ajoutée', 'anrhpub_theme' ),
				'text'  => __( 'Chaque commande soutient l’emploi durable de personnes en situation de handicap.', 'anrhpub_theme' ),
				'cta'   => __( 'Notre histoire', 'anrhpub_theme' ),
				'url'   => anrhpub_anrh_history_url(),
			),
		),
	);

	return apply_filters( 'anrhpub_mega_nav_sections', $sections );
}

/**
 * Lien de liste (icône + titre + description).
 *
 * @param array $item Entrée.
 */
function anrhpub_mega_nav_render_item( $item ) {
	$external = ! empty( $item['external'] );
	?>
	<li>
		<a href="<?php echo esc_url( $item['url'] ); ?>"<?php echo $external ? ' rel="noopener"' : ''; ?>>
			<span class="anav-ic"><?php echo anrhpub_mega_nav_icon( $item['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput -- SVG statique. ?></span>
			<span class="anav-txt">
				<b><?php echo esc_html( $item['title'] ); ?></b>
				<?php if ( ! empty( $item['desc'] ) ) : ?>
					<small><?php echo esc_html( $item['desc'] ); ?></small>
				<?php endif; ?>
			</span>
		</a>
	</li>
	<?php
}

/**
 * Carte mise en avant (colonne de droite).
 *
 * @param array $card Carte.
 */
function anrhpub_mega_nav_render_card( $card ) {
	?>
	<a class="anav-card anav-card--<?php echo esc_attr( $card['tone'] ); ?>" href="<?php echo esc_url( $card['url'] ); ?>">
		<?php if ( ! empty( $card['image'] ) ) : ?>
			<span class="anav-card__media"><img src="<?php echo esc_url( $card['image'] ); ?>" alt="" loading="lazy" decoding="async"></span>
		<?php endif; ?>
		<span class="anav-card__body">
			<span class="anav-card__kicker"><?php echo esc_html( $card['kicker'] ); ?></span>
			<span class="anav-card__title"><?php echo esc_html( $card['title'] ); ?></span>
			<?php if ( ! empty( $card['text'] ) ) : ?>
				<span class="anav-card__text"><?php echo esc_html( $card['text'] ); ?></span>
			<?php endif; ?>
			<span class="anav-card__cta"><?php echo esc_html( $card['cta'] ); ?> <?php echo anrhpub_mega_nav_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput -- SVG statique. ?></span>
		</span>
	</a>
	<?php
}

/**
 * Contenu du panneau « Catalogue ».
 */
function anrhpub_mega_nav_render_catalogue_panel() {
	$cats     = anrhpub_mega_nav_categories();
	$featured = anrhpub_mega_nav_featured_product();
	$icons    = array( 'grid', 'tag', 'sparkle', 'heart', 'pen', 'bag', 'globe', 'building' );
	?>
	<div class="anav-grid anav-grid--catalogue">
		<div>
			<p class="anav-kicker"><?php esc_html_e( 'Nos familles de produits', 'anrhpub_theme' ); ?></p>
			<ul class="anav-list anav-list--two">
				<?php foreach ( $cats as $i => $cat ) : ?>
					<?php
					anrhpub_mega_nav_render_item(
						array(
							'icon'  => $icons[ $i % count( $icons ) ],
							'title' => $cat['name'],
							'desc'  => implode( ', ', $cat['children'] ),
							'url'   => $cat['url'],
						)
					);
					?>
				<?php endforeach; ?>
			</ul>
			<a class="anav-mini" href="<?php echo esc_url( anrhpub_catalogue_url() ); ?>">
				<span class="anav-ic"><?php echo anrhpub_mega_nav_icon( 'grid' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
				<span class="anav-txt">
					<b><?php esc_html_e( 'Tout le catalogue', 'anrhpub_theme' ); ?></b>
					<small><?php esc_html_e( 'Filtres par famille, couleur et marquage', 'anrhpub_theme' ); ?></small>
				</span>
			</a>
		</div>
		<?php
		anrhpub_mega_nav_render_card(
			array(
				'tone'   => 'lilas',
				'image'  => $featured ? $featured['image'] : '',
				'kicker' => __( 'Nouveauté', 'anrhpub_theme' ),
				'title'  => $featured ? $featured['title'] : __( 'Les nouveautés du catalogue', 'anrhpub_theme' ),
				'text'   => '',
				'cta'    => $featured ? __( 'Voir le produit', 'anrhpub_theme' ) : __( 'Découvrir', 'anrhpub_theme' ),
				'url'    => $featured ? $featured['url'] : ( function_exists( 'anrhpub_nouveautes_catalogue_url' ) ? anrhpub_nouveautes_catalogue_url() : anrhpub_catalogue_url() ),
			)
		);
		?>
	</div>
	<?php
}

/**
 * Contenu d'un panneau de section simple.
 *
 * @param array $section Section.
 */
function anrhpub_mega_nav_render_section_panel( $section ) {
	?>
	<div class="anav-grid anav-grid--section">
		<div>
			<p class="anav-kicker"><?php echo esc_html( $section['kicker'] ); ?></p>
			<ul class="anav-list">
				<?php foreach ( $section['items'] as $item ) : ?>
					<?php anrhpub_mega_nav_render_item( $item ); ?>
				<?php endforeach; ?>
			</ul>
		</div>
		<?php anrhpub_mega_nav_render_card( $section['card'] ); ?>
	</div>
	<?php
}
