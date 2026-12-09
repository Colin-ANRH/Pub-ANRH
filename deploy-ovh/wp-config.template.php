<?php
/**
 * Template wp-config — staging OVH staging-pub.anrh.fr
 * Utilisé par deploy-ovh/build-wp-config.php (GitHub Actions).
 */

define( 'DB_NAME', 'anrservistgpub' );
define( 'DB_USER', 'anrservistgpub' );
define( 'DB_PASSWORD', 'VOTRE_MDP_OVH' );
define( 'DB_HOST', 'anrservistgpub.mysql.db' );

define( 'DB_CHARSET', 'utf8mb4' );
define( 'DB_COLLATE', '' );

define( 'AUTH_KEY',         '/Im|XCd4Jd{!%FiuC]N]O V!m;Y{TkZ_$lAO7ZOvAo<8>rGo8wQeV3e{.jl#O;p6' );
define( 'SECURE_AUTH_KEY',  'a4*9RpO5D4Y]Pf/Xovc|6yyz~kzJp!]_W.P(7IbN}HQ$vm;:jX!@:N`lAI?tNTQQ' );
define( 'LOGGED_IN_KEY',    'Uw:a}W$rAOQtF-voK/kPWV_8$-tIp Zd}x@_#Fb0+YIC+2&0@[.0Tv@t:saa1+@}' );
define( 'NONCE_KEY',        'u^%LlVwH%V)(rWOvRv@,-Auv}ataYen)iKZkQvXs>MCy03p]l_Q#60vsL/th7E$2' );
define( 'AUTH_SALT',        '^}l[HVM*2; $%bi(%Qiw%vrd)q5p%#E2cGqmX>;O&_@fi>G:Sd@A7E[RD*1B?(pJ' );
define( 'SECURE_AUTH_SALT', ']E%wHvQ{(Fzh1fD~>76S+nnDQ%yi&yeug%[I6/, 7j23Ik-/XSQrh2+:.=$(E^Bi' );
define( 'LOGGED_IN_SALT',   'Q,P=aX[/MZxP*LvT#wij(uqb&J?)UBQFP:bP>a(HZcnfWswnVRo(P+F7d!& p$=u' );
define( 'NONCE_SALT',       ',6jMsYvCv<zN$pAZo0 ay+LXK)sfNx?f(lni~[Zk<0PNh*fAa8RG{;16hcsBeX,z' );

$table_prefix = 'wp_';

// Staging : erreurs PHP journalisées hors du dossier public (jamais affichées).
define( 'WP_DEBUG', true );
define( 'WP_DEBUG_DISPLAY', false );
define( 'WP_DEBUG_LOG', dirname( __DIR__ ) . '/staging-pub-php-errors.log' );
@ini_set( 'display_errors', '0' );
define( 'WP_ENVIRONMENT_TYPE', 'staging' );

// URL staging (indépendante de la prod).
define( 'WP_HOME', 'https://staging-pub.anrh.fr' );
define( 'WP_SITEURL', 'https://staging-pub.anrh.fr' );

// Durcissement staging.
define( 'FORCE_SSL_ADMIN', true );
define( 'DISALLOW_FILE_EDIT', true );
define( 'AUTOMATIC_UPDATER_DISABLED', true );
define( 'WP_AUTO_UPDATE_CORE', false );

// Verrou staging — retirer à la mise en production.
define( 'ANRH_STAGING_GATE', VOTRE_STAGING_GATE_ENABLED );
define( 'ANRH_STAGING_USER', 'VOTRE_STAGING_USER' );
define( 'ANRH_STAGING_PASSWORD', 'VOTRE_STAGING_PASSWORD' );

// Salesforce (espace client B2B) — secrets injectés au deploy ; vides = sync inactive.
define( 'ANRHPUB_SF_CLIENT_ID', 'VOTRE_SF_CLIENT_ID' );
define( 'ANRHPUB_SF_CLIENT_SECRET', 'VOTRE_SF_CLIENT_SECRET' );
define( 'ANRHPUB_SF_REFRESH_TOKEN', 'VOTRE_SF_REFRESH_TOKEN' );
define( 'ANRHPUB_SF_LOGIN_URL', 'VOTRE_SF_LOGIN_URL' );
define( 'ANRHPUB_SF_API_VERSION', 'VOTRE_SF_API_VERSION' );

if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

require_once ABSPATH . 'wp-settings.php';
