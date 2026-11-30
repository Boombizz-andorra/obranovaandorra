<?php
/**
 * Plugin Name: Obra Nova Andorra
 * Description: Web de les promocions d'obra nova de BoomBizz a Andorra (obranovaandorra.com). Cada promoció és un mòdul a promocions/<slug>/ amb el seu showroom, el seu configurador i la seva connexió a l'iShowi Hub.
 * Version: 1.5.0
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * Author: BoomBizz Solucions Comercials
 * Text Domain: obranovaandorra
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

define( 'ONA_VERSION', '1.5.0' );

/* Comercialització d'Aixovall Residencial aturada (30 nov 2026): la portada la mostra com a «Pròximament»
 * i les adreces /aixovall-residencial/... porten a la portada. Els administradors la segueixen veient.
 * Per reprendre-la: posar false. */
define( 'ONA_AIXOVALL_PAUSAT', true );
define( 'ONA_DIR', plugin_dir_path( __FILE__ ) );

/* Promocions actives. Cada una carrega el seu fitxer principal i funciona com un plugin independent
 * (la seva pàgina, el seu panell i la seva clau del Hub). Per afegir-ne una: carpeta nova + línia aquí. */
function ona_promocions() {
	return array(
		'aixovall-residencial' => 'promocions/aixovall-residencial/aixovall-residencial.php',
	);
}
foreach ( ona_promocions() as $ona_slug => $ona_file ) {
	if ( file_exists( ONA_DIR . $ona_file ) ) { require_once ONA_DIR . $ona_file; }
}
unset( $ona_slug, $ona_file );

/* Portada amb vídeo, selector de promocions i galeria (/, /es/, /fr/, /en/). */
require_once ONA_DIR . 'portal.php';

/* Promoció aturada: qui no és administrador va a la portada (mateix idioma), a la targeta de la promoció. */
add_action( 'template_redirect', function () {
	if ( ! ONA_AIXOVALL_PAUSAT || is_admin() || current_user_can( 'manage_options' ) ) { return; }
	if ( ! function_exists( 'axr_parse_route' ) ) { return; }
	$r = axr_parse_route();
	if ( ! $r ) { return; }
	$lang = in_array( $r['lang'], array( 'es', 'fr', 'en' ), true ) ? $r['lang'] : 'ca';
	nocache_headers();
	wp_safe_redirect( ona_portal_url( $lang ) . '#aixovall-residencial', 302 );
	exit;
}, -1 );
